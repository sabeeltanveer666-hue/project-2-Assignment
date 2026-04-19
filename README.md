# Simple Inventory Tracker

Student Name: Sabeel Tanveer  
Student ID: CC204531

## Project Idea

This is a simple PHP, MySQL, JavaScript, and XML project made for Project II. It is a small inventory tracker where the user can add products, see product stock, refresh the inventory list, and import or export inventory data in XML format.

## Tools Used

- PHP
- MySQL
- JavaScript
- HTML
- CSS
- XML
- Git and GitHub

## Main Features

- Add products using a simple form
- Save products in a MySQL database
- Show all products in a live inventory table
- Show low stock items
- Export products as XML
- Import products from XML
- Refresh inventory data without reloading the full page

## How to Run

1. Install XAMPP.
2. Copy this folder into the `htdocs` folder inside XAMPP.
3. Start Apache and MySQL from the XAMPP Control Panel.
4. Open `phpMyAdmin`.
5. Create a database named `simple_inventory_tracker`.
6. Import the `setup.sql` file.
7. Open this link in your browser:

   `http://localhost/SabeelTanveerCC204531ProjectII/`

## Files

- `index.php` - main page
- `add_product.php` - handles adding products
- `inventory.php` - shows the live inventory table
- `api_products.php` - shows products in JSON format
- `export_xml.php` - exports products as XML
- `import_xml.php` - imports products from XML
- `db.php` - database connection
- `setup.sql` - database table and sample data
- `sample_inventory.xml` - sample XML file for testing
- `script.js` - refreshes inventory
- `style.css` - page styling

## GitHub

After creating your GitHub repository, run these commands in the project folder:

```bash
git init
git add .
git commit -m "created inventory tracker project"
git branch -M main
git remote add origin YOUR_REPOSITORY_LINK
git push -u origin main
```

## Notes

This project is kept simple on purpose. The design and code are basic so it looks like a student project and is easy to explain.
