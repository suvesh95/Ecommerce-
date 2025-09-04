# 💳 Ecommerce Payment App

A simple multi-step payment web application built with **PHP + MySQL**.
# Ecommerce Payment App
A simple multi-step payment web application built with PHP + MySQL.
**Live Repository:** [GitHub Link] (https://github.com/suvesh95/Ecommerce-)

## 🚀 Features
- User Signup (username, email, password, confirm password)
- User Login (secure with `password_hash`)
- QR Code Page
- Payment Details Form (Full Name, Amount, Transaction ID)
- Payment Success Page (displays last transaction)
- Logout
- Payments linked to logged-in user (username saved with payment)

## 🛠️ Setup Instructions
1. Import the provided `database.sql` into MySQL.
   - Database: `ecommerce`
   - Tables: `users`, `payments`

2. Update `db.php` with your MySQL credentials:
   ```php
   $host = "localhost";
   $user = "root";  // change if needed
   $pass = "";      // change if needed
   $dbname = "ecommerce";
   ```

3. Start a PHP server (XAMPP/WAMP/LAMP).
4. Open `login.php` in your browser.
5. Signup → Login → Scan QR → Submit payment → See success details.

## 📂 Project Structure
```
ecommerce_payment_app/
│-- db.php
│-- login.php
│-- signup.php
│-- qrcode.php
│-- details.php
│-- success.php
│-- logout.php
│-- database.sql
│-- style.css
│-- qrcode.jpg
│-- README.md
```

## 👨‍💻 Author
**Suvesh Kumar**
