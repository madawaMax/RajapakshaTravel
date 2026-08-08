# Rajapaksha Travel – Travel Package Booking Web Application

A full-stack web application for browsing and booking travel packages, developed as a university project. It includes customer-facing package browsing/booking with cart & checkout, and a full admin panel for managing packages, orders, and customers.

## Features

**Customer side**
- User registration, sign in / sign out
- Forgot password with email verification code (Gmail SMTP)
- Browse travel packages, view single package details
- Add to cart, remove from cart, buy now
- Checkout with Stripe payment integration
- Invoice generation
- Profile management (update details, profile picture)
- Order history

**Admin side**
- Separate admin login
- Admin dashboard
- Package management (add, update, delete packages)
- Order management (view & update order status)
- Customer management

## Tech Stack

- **Frontend:** HTML, CSS, JavaScript, Bootstrap
- **Backend:** PHP (procedural, mysqli)
- **Database:** MySQL
- **Other libraries:** PHPMailer (email), Stripe PHP SDK (payments), Composer
- **Local environment:** XAMPP (Apache + MySQL)

## Project Structure

```
RajapakshaTravel/
├── Resources/              # Package images, logo, profile pictures, backgrounds, carousel
├── vendor/                 # Composer dependencies (not in repo — run composer install)
├── connection.php          # Database connection class
├── config.example.php      # Template for local configuration (copy to config.php)
├── config.php              # Your local DB/email credentials (NOT committed – see setup)
├── index.php, header.php, footer.php   # Shared layout
├── home.php, product.php, singlepackage.php   # Package browsing
├── cart.php, addtocartProcess.php, buyNowProcess.php  # Cart & checkout
├── invoice.php, invoice.css            # Invoice generation
├── admindashbord.php, productmanagement.php, order.php, customer.php  # Admin panel
├── composer.json, composer.lock        # PHP dependencies
└── script.js, signin.js                # Client-side behavior
```

## Setup Instructions (XAMPP)

1. **Clone the repository** into your `htdocs` folder:
   ```
   git clone https://github.com/madawaMax/RajapakshaTravel.git
   ```
2. **Install Composer dependencies** (required for Stripe & PHPMailer):
   ```
   cd RajapakshaTravel
   composer install
   ```
3. **Start Apache and MySQL** from the XAMPP control panel.
4. **Create the database** in phpMyAdmin, named `rajapaksha_travel`, and import the project's SQL file (see note below).
5. **Set up your local configuration:**
   - Copy `config.example.php` to `config.php`
   - Open `config.php` and fill in your own database credentials and Gmail App Password:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'rajapaksha_travel');

     define('SMTP_USERNAME', 'your_email@gmail.com');
     define('SMTP_PASSWORD', 'your_app_password');
     ```
   > `config.php` is git-ignored and will never be pushed to GitHub, so your credentials stay private.
6. **Open the project** in your browser:
   ```
   http://localhost/RajapakshaTravel/index.php
   ```

> **Note on the database:** this repository currently does not include a `.sql` export. Export your local database from phpMyAdmin (Export → SQL) and add it as `database/rajapaksha_travel.sql` so others can set up the project from scratch.

## Screenshots

### Home Page
![Home Page](screenshots/home.png)

### Cart Page
![Cart Page](screenshots/cart.png)

### About Page
![About Page](screenshots/about.png)

### Contact Page
![Contact Page](screenshots/contact.png)

### Invoice Page
![Invoice Page](screenshots/invoice.png)

### My Profile Page
![My Profile Page](screenshots/myProfile.png)

### Payment
![Payment](screenshots/payment.png)

### Sign In Page
![Sign In Page](screenshots/signIn.png)

### Sign Up Page
![Sign Up Page](screenshots/signUp.png)

### Admin Page
![Admin Page](screenshots/adminPanel.png)

## Author

Developed by Madawa Vishwajith as a university coursework project.
