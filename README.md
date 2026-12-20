# Wildflower-Soaps

Wildflower-Soaps is a custom-built e-commerce web application for botanical, handmade vegan artisan soaps. It is implemented using HTML, CSS, PHP, and JavaScript.

## Features

- **Product Catalog**: Browse our collection of handcrafted artisan soaps.
- **Dynamic Product Pages**: View detailed information about specific products fetched dynamically from the database.
- **Shopping Cart**: Add products to your cart, adjust quantities, or remove items. The cart persists across sessions using PHP sessions and dynamically updates using AJAX.
- **Checkout Process**: Review items and proceed to checkout.
- **User Authentication**: Login and signup pages for customers and administration.
- **Client Showcase**: View client information dynamically sourced from the database.
- **Promo Code**: The banner's `rizzler` code takes 10% off in the bag, at checkout and on the order confirmation.
- **Responsive Design**: Sage-and-moss look with frosted glass panels. On phones the site switches to a bottom tab bar, a full-screen menu, and sticky "add to bag" and "checkout" bars.

## Tech Stack

- **Frontend**: HTML5, CSS3, Vanilla JavaScript.
- **Backend**: PHP (Session management, Database interactions).
- **Database**: MySQL.

## Prerequisites

- [XAMPP](https://www.apachefriends.org/download_success.html) (or any similar AMP stack such as WAMP or MAMP).

## Installation & Setup

1. **Clone the Repository**:
   Clone this project to your local machine.

2. **Move to Web Server Directory**:
   Move the project folder into your XAMPP `htdocs` directory:
   - **Windows**: `C:\xampp\htdocs\`
   - **macOS**: `/Applications/XAMPP/xamppfiles/htdocs/`
   - **Linux**: `/opt/lampp/htdocs/`

3. **Database Configuration**:
   - Start **Apache** and **MySQL** in your XAMPP Control Panel.
   - Ensure the MySQL port is set to `3306`.
   - Open phpMyAdmin (usually `http://localhost/phpmyadmin/`) and create a database named `soapinfo`.
   - Import or create the required SQL tables (such as `soapinfo`, `client`, and `admin`) into the database.
   - *Note:* The database connection in `server_connection.php` uses `localhost`, username `root`, and an empty password by default. Adjust these if your local setup is different.

4. **Run the Application**:
   - Open your web browser and navigate to the application, for example: `http://localhost/Wildflower-Soaps/WildFlowerSoap/home.php` (adjust the URL path depending on where you placed it inside `htdocs`).

## Project Structure

- `WildFlowerSoap/` - Main application directory.
  - `home.php` - The landing page of the application, featuring featured collections.
  - `shop.php` - The main catalog page to browse products.
  - `cart-page.php` - The user's shopping cart.
  - `checkoutpage.php` - The checkout and order placement page.
  - `login.php`, `signup.html` - User authentication forms and logic.
  - `template-product.php` - One soap, with quantity and "add to bag".
  - `checkout-confirmation.php`, `confirmation.php` - Order and enquiry confirmations.
  - `head.inc`, `header.inc`, `footer.inc` - Reusable layout components (fonts and shared styles, banner and header with the phone menu, footer with the phone tab bar).
  - `soap_helpers.php` - Shared helpers: escaping, prices, the bag totals and the soap card.
  - `server_connection.php` - Centralized MySQL database connection setup.
  - `base.css` - Colour tokens, type, buttons, form fields and the soap card used on every page.
  - `*.css` - One stylesheet per page on top of `base.css`.
  - `images/` - Directory storing static assets and product photos.
