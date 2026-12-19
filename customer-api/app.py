
import os
import json
from flask import Flask, jsonify
import pymysql
import redis

app = Flask(__name__)

# MySQL connection settings
db_config = {
    "host": os.getenv("DB_HOST", "mysql"),
    "user": os.getenv("DB_USER", "customer_user"),
    "password": os.getenv("DB_PASSWORD", "customer123"),
    "database": "ecommerce",
    "cursorclass": pymysql.cursors.DictCursor
}

# Redis connection
cache = redis.Redis(
    host=os.getenv("REDIS_HOST", "redis"),
    port=6379,
    decode_responses=True
)

@app.route("/health")
def health():
    return jsonify({"status": "Customer API is running"})

@app.route("/products")
def get_products():
    try:
        # 1. Check Redis cache
        cached_data = cache.get("products:all")

        if cached_data:
            return jsonify({
                "source": "Redis Cache",
                "products": json.loads(cached_data)
            })

        # 2. Cache miss: query MySQL
        connection = pymysql.connect(**db_config)

        try:
            with connection.cursor() as cursor:
                cursor.execute(
                    "SELECT id, name, quantity, price FROM products"
                )
                products = cursor.fetchall()
        finally:
            connection.close()

        # Convert Decimal prices to JSON-compatible numbers
        for product in products:
            product["price"] = float(product["price"])

        # 3. Store results in Redis for 60 seconds
        cache.setex(
            "products:all",
            60,
            json.dumps(products)
        )

        return jsonify({
            "source": "MySQL Database",
            "products": products
        })

    except Exception as error:
        app.logger.exception("Unable to retrieve products")
        return jsonify({"error": "Unable to retrieve products"}), 500

if __name__ == "__main__":
    app.run(host="0.0.0.0", port=5000)

