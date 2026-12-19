# Docker-Based E-Commerce System

## 1. Project Overview

This project implements a containerised e-commerce system using Docker and Docker Compose.

The system provides a customer-facing website and an administration website. HAProxy distributes customer requests across three web servers. Flask APIs handle application logic, MySQL stores product information, and Redis provides caching.

GitHub Repository: https://github.com/matheshyogeswaran/ecommerce-docker

## 2. Technologies Used

- Docker and Docker Compose
- HAProxy
- PHP 8.2 and Apache
- Python 3 and Flask
- MySQL 8.4
- Redis 7
- HTML

## 3. System Architecture

The application consists of nine containers:

1. HAProxy – Load balancer and request routing.
2. Customer Web 1 – PHP Apache server.
3. Customer Web 2 – PHP Apache server.
4. Customer Web 3 – PHP Apache server.
5. Admin Web – PHP Apache server.
6. Customer API – Read-only product API.
7. Admin API – Product management API.
8. MySQL – Product database.
9. Redis – Product data cache.

## 4. Docker Networks

Three Docker networks are used:

- **frontend:** Connects HAProxy and web servers.
- **application:** Connects web servers and Flask APIs.
- **data:** Connects Flask APIs, MySQL and Redis.

Only HAProxy exposes a port to the host machine.

## 5. Main Features

### Customer Website
- Displays product names, quantities and prices.
- Displays the hostname of the responding web server.
- Retrieves product information through the Customer API.
- Uses Redis caching.

### Admin Website
- Displays existing products.
- Allows administrators to add products.
- Allows administrators to update product quantities.

### Customer API
- Retrieves product information from MySQL.
- Uses read-only database permissions.
- Returns product information in JSON format.
- Uses Redis to cache query results.

### Admin API
- Retrieves product information.
- Supports adding products and updating existing product quantities.
- Validates submitted data.
- Invalidates the Redis cache after database changes.

### Load Balancing
- HAProxy distributes customer requests using round-robin.
- Routes `/admin` requests to the administration website.
- Continues serving requests when one customer web server is unavailable.

## 6. How to Run the Project

Open a terminal in the project directory and execute:

```bash
docker compose up -d --build
```

Check the containers:

```bash
docker compose ps
```

To stop the application:

```bash
docker compose down
```

## 7. Accessing the Websites

- Customer Website: http://localhost
- Admin Website: http://localhost/admin

## 8. Testing

The following tests were performed:

- Verified all nine Docker containers.
- Verified MySQL health.
- Verified customer website access.
- Verified admin website access.
- Verified product retrieval.
- Verified adding and updating products.
- Verified customer database read-only permissions.
- Verified Redis product caching.
- Verified HAProxy round-robin distribution.
- Verified load balancer failover when one customer web server was stopped.
- Verified all three customer web servers recovered after restarting.

## 9. Project Structure

```text
ecommerce-docker/
├── docker-compose.yml
├── README.md
├── haproxy/
├── customer-web/
├── admin-web/
├── customer-api/
├── admin-api/
└── database/
```

## Docker Hub Deployment (Without Building Images)

The application is published on Docker Hub. You can run the complete application using the pre-built Docker images without building the application images locally.

### Prerequisites

- Docker Desktop installed and running.
- Docker Compose available.
- Internet connection.

### Docker Hub Images

The following application images are publicly available on Docker Hub:

| Component           | Docker Hub Image                      |
| ------------------- | ------------------------------------- |
| Customer Web Server | `matheshy/ecommerce-customer-web:1.0` |
| Admin Web Server    | `matheshy/ecommerce-admin-web:1.0`    |
| Customer API        | `matheshy/ecommerce-customer-api:1.0` |
| Admin API           | `matheshy/ecommerce-admin-api:1.0`    |

MySQL, Redis and HAProxy use their official Docker images.

### Run the Application

1. Download or clone the project repository.
2. Open a terminal inside the project root directory.
3. Pull the required Docker images:

```bash
docker compose -f docker-compose.hub.yml pull
```

4. Start the complete application:

```bash
docker compose -f docker-compose.hub.yml up -d
```

5. Check the running containers:

```bash
docker compose -f docker-compose.hub.yml ps
```

### Access the Application

- Customer Website: [http://localhost](http://localhost)
- Admin Website: [http://localhost/admin](http://localhost/admin)

### Stop the Application

```bash
docker compose -f docker-compose.hub.yml down
```

**Note:** The Docker if in&#x20;
