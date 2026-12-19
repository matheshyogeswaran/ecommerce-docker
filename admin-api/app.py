
import os
from decimal import Decimal, InvalidOperation

from flask import Flask, jsonify, request
import pymysql
import redis

app = Flask(__name__)

db_config = {
    "host": os.getenv("DB_HOST", "mysql"),
    "user": os.getenv("DB_USER", "admin_user"),
    "password": os.getenv("DB_PASSWORD", "admin123"),
    "database": "ecommerce",
    "cursorclass": pymysql.cursors.DictCursor
}

cache = redis.Redis(
    host=os.getenv("REDIS_HOST", "redis"),
    port=6379,
    decode_responses=True
)


@app.route("/health")
def health():
    return jsonify({"status": "Admin API is running"})


@app.route("/products", methods=["GET"])
def get_products():
    try:
        connection = pymysql.connect(**db_config)

        try:
            with connection.cursor() as cursor:
                cursor.execute(
                    "SELECT id, name, quantity, price FROM products"
                )
                products = cursor.fetchall()
        finally:
            connection.close()

        for product in products:
            product["price"] = float(product["price"])

        return jsonify({"products": products})

    except Exception:
        app.logger.exception("Unable to retrieve products")
        return jsonify({"error": "Unable to retrieve products"}), 500


@app.route("/products", methods=["POST"])
def save_product():
    data = request.get_json(silent=True)

    if not isinstance(data, dict):
        return jsonify({"error": "Invalid JSON data"}), 400

    name = data.get("name")
    quantity = data.get("quantity")
    price = data.get("price")

    # Validate product name
    if not isinstance(name, str) or not name.strip():
        return jsonify({"error": "Product name is required"}), 400

    name = name.strip()

    if len(name) > 150:
        return jsonify({"error": "Product name is too long"}), 400

    # Validate quantity
    if isinstance(quantity, bool) or not isinstance(quantity, int):
        return jsonify({"error": "Quantity must be a whole number"}), 400

    if quantity < 0:
        return jsonify({"error": "Quantity cannot be negative"}), 400

    # Validate price
    try:
        if isinstance(price, bool) or price is None:
            raise InvalidOperation

        price = Decimal(str(price))

        if not price.is_finite() or price < 0 or price > Decimal("99999999.99"):
            raise InvalidOperation

        if price.as_tuple().exponent < -2:
            raise InvalidOperation

    except (InvalidOperation, ValueError):
        return jsonify({"error": "Enter a valid price with up to two decimal places"}), 400

    try:
        connection = pymysql.connect(**db_config)

        try:
            with connection.cursor() as cursor:
                # Insert a new product or update existing quantity
                cursor.execute(
                    """
                    INSERT INTO products (name, quantity, price)
                    VALUES (%s, %s, %s)
                    ON DUPLICATE KEY UPDATE quantity = VALUES(quantity)
                    """,
                    (name, quantity, price)
                )

            connection.commit()
        finally:
            connection.close()

        # Invalidate the customer product cache
        cache.delete("products:all")

        return jsonify({
            "message": "Product saved successfully",
            "name": name,
            "quantity": quantity
        }), 200

    except Exception:
        app.logger.exception("Unable to save product")
        return jsonify({"error": "Unable to save product"}), 500


if __name__ == "__main__":
    app.run(host="0.0.0.0", port=5000)

