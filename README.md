# MVC Product Management App

A simple PHP MVC application for managing products with CRUD operations.

## Features

- List products
- Add a product
- Edit a product
- Delete a product

## Requirements

- PHP 8+
- MySQL or MariaDB
- Apache/Nginx web server

## Installation

1. Create a MySQL database named `ecommerce`.
2. Create a `produit` table with columns similar to:

```sql
CREATE TABLE produit (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(255) NOT NULL,
  prix DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL
);
```

3. Update the database settings in `config/App.php` if needed.
4. Place the project in your web server root and open `index.php`.

## Project Structure

- `app/controler/` contains the controller logic
- `app/model/` contains the database and model logic
- `app/view/` contains the UI pages
- `config/` contains configuration settings
