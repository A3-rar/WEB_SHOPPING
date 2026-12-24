# Local setup

These steps use XAMPP. Other PHP/MySQL setups work too.

1. Copy the project to `C:\xampp\htdocs\bmw_shop`.
2. Start Apache and MySQL in XAMPP.
3. Open `config.php` and set your site name and database details.
4. In phpMyAdmin, create the database named in `config.php`, select it, then
   import `create_db.sql`.

   From a terminal, run this from the project folder instead:

   ```bash
   mysql -u root -p bmw_shop < create_db.sql
   ```

   Replace `bmw_shop` with the database name from `config.php`.
5. Visit `http://localhost/bmw_shop/` and register an account. Register a seller
   account to add products.

`config.php` holds the site name, store name, tagline, currency symbol, and
database host, port, name, username, and password. Environment variables can
override those values.

Product images are saved in `icons/`, so the web server needs permission to
write to that folder.
