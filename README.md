# st20327879_SEN4002_PORT1
Canteen Ordering System


A straightforward web application to oversee food orders for the campus canteen.

1) Requirements

PHP 8+
MySQL or MariaDB
Local server (XAMPP, MAMP, WAMP)

2) Setup Steps

Clone or download the project and place it in the server root (example: htdocs/canteen).
Create a database named canteen_ordering_system.
Import canteen_ordering_system.sql via phpMyAdmin (Import option) or using the MySQL command-line.
Update database settings in config.php:

DB_HOST = localhost
DB_NAME = canteen_ordering_system
DB_USER = root
DB_PASS = (your password, if you have one)

Start Apache and MySQL then open the project in your browser at http://localhost/canteen.

3) Features

User roles: student, staff, admin
Browse the menu by categories
Order food and select time slots for pickup
Admin manages items, orders, slots

4) Troubleshooting

If the SQL import fails, check that the database was created first.
If you see a blank page, enable PHP error reporting.


Make sure to update the DB credentials if your MySQL install does not use the default root account.
