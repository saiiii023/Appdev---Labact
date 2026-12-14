# Store Inventory System

Domain: Store / Product Inventory Tracker
Database: store_db (table: products)

## Members and roles
- Cyreen: UPDATE and database connection
- [Name]: DELETE
- [Name]: READ page, UI, documentation and testing

## Setup
1. Copy the folder to C:\xampp\htdocs\store-inventory
2. Start Apache and MySQL in XAMPP
3. Import database/project.sql in phpMyAdmin
4. Open http://localhost/store-inventory/index.php

## How records are identified
Each product has a primary key, id. The Edit link passes it in the URL,
and the edit and delete forms send it by POST. PHP checks that it is a
positive whole number, and UPDATE and DELETE use WHERE id = :id, so only
that record changes.

## How prepared statements are used
The SQL is prepared with placeholders such as :id and :name. The values
are sent separately through execute(), so user input is never treated as
SQL code. This protects against SQL injection.
