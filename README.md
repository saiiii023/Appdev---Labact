# Store Inventory System (CCS112 - Prelim Lab 1)

**Domain:** Store / Product Inventory Tracker
**Database name:** store_db
**Table:** products
**Scope:** CREATE and READ only

## Members and Roles
- Member 1: Database and Connection (project.sql, db.php, README)
- Member 2: CREATE (create.php)
- Member 3: READ and UI (index.php, style.css, testing)

## Setup
1. Install and start XAMPP (Apache and MySQL).
2. Copy the `store-inventory` folder to `C:\xampp\htdocs\`.
3. Open http://localhost/phpmyadmin, click Import, and choose `database/project.sql`.
4. If your MySQL has a password, edit it in `db.php`.

## Run
- Product list: http://localhost/store-inventory/index.php
- Add product: http://localhost/store-inventory/create.php

## Files
- index.php - READ: shows saved products
- create.php - CREATE: form, validation, prepared INSERT
- db.php - PDO database connection
- assets/css/style.css - custom CSS (Bootstrap 5 via CDN)
- database/project.sql - table structure and sample data
