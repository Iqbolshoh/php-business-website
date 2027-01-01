# 🏢 PHP Business Website

A business website with an admin panel, written in plain **PHP** and **MySQL**. It has five public pages (home, about, services, products, contact), and the admin panel edits everything on them: banners, texts, statistics, skill bars, services, product categories, products with image galleries, contact details and the messages sent through the contact form.

![Home page](./screenshots/home-desktop.webp)

## 📋 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [Getting Started](#-getting-started)
- [Admin Panel](#-admin-panel)
- [Security](#-security)
- [Project Structure](#-project-structure)
- [Database](#-database)
- [Tech Stack](#-tech-stack)
- [Contributing](#-contributing)
- [License](#-license)
- [Connect with Me](#-connect-with-me)

## ✨ Features

### 🌍 Public site

- 🏠 **Home**: a banner carousel, three feature cards, an about block and a services grid.
- ℹ️ **About Us**: an about block with a checklist, plus animated counters.
- 🛠 **Services**: an intro with a picture, animated skill bars and the services grid.
- 🛍 **Products**: a product grid you can filter by category (Isotope). Each product has a detail page with an image slider, the category, the price and a description. An unknown product id returns a 404 page.
- ✉️ **Contact**: address, phone and email cards, a Google map of the saved address and a contact form. The form sends over AJAX, checks the email address and saves the message for the admin.
- 📱 **Responsive** layout with a mobile menu, built on Bootstrap 5.

### 🔑 Admin panel (`/admin`)

- 📊 **Dashboard** with live counts of products, categories, unread messages and banners.
- 🖼 **Banners**: add (image, title, text, button) and delete.
- ⭐ **Features**, **About Us**, **Statistics**, **Services** and **Our Services** (intro + skill bars): edit the texts and replace the pictures.
- 🗂 **Product categories**: add, rename and delete (deleting a category removes its products and their image files).
- 🛍 **Products**: add with up to 10 images each, or delete.
- 📇 **Contact information**: social handles and the address/phone/email cards shown in the header, footer and contact page.
- 📬 **Messages**: read what visitors sent, mark messages as read or delete them. The navbar badge shows the unread count.
- 👤 **User settings**: change the admin name, username and password.

## 📸 Screenshots

All screenshots were taken from the running site (demo data from `database.sql`) in a headless Chrome browser.

### 💻 Desktop

| 🛠 Services | ✉️ Contact |
| :---: | :---: |
| ![Services page](./screenshots/services-desktop.webp) | ![Contact page](./screenshots/contact-desktop.webp) |

**🛍 Products**

![Products page](./screenshots/products-desktop.webp)

| 📊 Admin dashboard | 🛍 Admin: products |
| :---: | :---: |
| ![Admin dashboard](./screenshots/admin-dashboard-desktop.webp) | ![Admin product list](./screenshots/admin-products-desktop.webp) |

### 📱 Mobile

| Home | Products | Admin dashboard |
| :---: | :---: | :---: |
| <img src="./screenshots/home-mobile.webp" alt="Home page on a phone" width="240"> | <img src="./screenshots/products-mobile.webp" alt="Products page on a phone" width="240"> | <img src="./screenshots/admin-dashboard-mobile.webp" alt="Admin dashboard on a phone" width="240"> |

## 🚀 Getting Started

### ✅ Requirements

- PHP 8.0 or newer with the `mysqli` and `fileinfo` extensions (tested with PHP 8.5)
- MySQL or MariaDB (tested with MySQL 8.4)
- Apache, Nginx or PHP's built-in server

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/php-business-website.git
cd php-business-website
```

### 2️⃣ Create the database

`database.sql` creates the `business_website` database, its tables and the demo content:

```bash
mysql -u root -p < database.sql
```

### 3️⃣ Set the database connection

The defaults are `localhost`, user `root`, an empty password and database `business_website`. To change them, set the `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME` environment variables, or create a `config.local.php` next to `config.php` (it is git-ignored):

```php
<?php
return [
    'DB_HOST' => 'localhost',
    'DB_USER' => 'business',
    'DB_PASS' => 'your-password',
    'DB_NAME' => 'business_website',
];
```

### 4️⃣ Create an admin account

No admin account is seeded. Create one from the command line:

```bash
php bin/create-admin.php admin "Your Name"
```

The script prints a random 16-character password. To choose the password yourself, set `ADMIN_PASSWORD` (at least 8 characters):

```bash
ADMIN_PASSWORD='choose-a-strong-one' php bin/create-admin.php admin "Your Name"
```

Running it again with an existing username resets that account's password.

### 5️⃣ Run it

```bash
php -S localhost:8000
```

Open `http://localhost:8000` for the site and `http://localhost:8000/admin/` for the admin panel. On Apache or Nginx, point the document root (or a subfolder) at the project and make `assets/img/`, `assets/img/banners/` and `assets/img/product/` writable by the web server so uploads work.

## 🔑 Admin Panel

Log in at `/admin/login/` with the account from step 4. Every admin page checks the session. Requests that change data must carry the session's CSRF token; the forms and jQuery AJAX calls add it automatically.

Uploaded images must be JPEG, PNG, GIF or WebP, at most 5 MB each. They are checked by their content and saved under random file names.

## 🔒 Security

- Passwords are stored with `password_hash()`. Accounts created by older versions of this project (HMAC-SHA256 hashes) are upgraded the first time they log in.
- Every query that takes request data uses a prepared statement.
- Every database value is HTML-escaped on output.
- CSRF tokens protect all admin changes. The session cookie is HttpOnly and SameSite=Lax, and the session id changes at login.
- Uploads are limited to real images with server-chosen names, so no script can be uploaded.
- Database errors are written to the PHP error log, never shown to visitors.
- There are no credentials in the code: the database connection comes from env vars or `config.local.php`, and the admin account from `bin/create-admin.php`.

## 📁 Project Structure

```
php-business-website/
├── index.php              # Home: banners, features, about, services
├── about.php              # About block + animated statistics
├── services.php           # Services intro, skill bars, services grid
├── products.php           # Product grid with category filter
├── product-details.php    # One product: image slider and details
├── contact.php            # Contact cards, map and AJAX contact form
├── send_message.php       # JSON endpoint that stores contact messages
├── config.php             # Database class + helpers (escaping, CSRF, uploads)
├── database.sql           # Schema and demo content
├── includes/              # Public header and footer
├── admin/
│   ├── check.php          # Session, login and CSRF guard for admin pages
│   ├── session.php        # Hardened session start
│   ├── login/, logout/    # Sign in and out
│   ├── includes/          # Admin layout: sidebar, CSS, JS (CSRF helper)
│   └── *.php              # One page per section (banner, products, messages, ...)
├── bin/create-admin.php   # CLI: create or reset an admin account
├── assets/                # CSS, JS, vendor libraries and images
├── screenshots/           # README screenshots (WebP)
├── LICENSE
└── README.md
```

## 🗄 Database

| Table | What it stores |
| --- | --- |
| `users` | Admin accounts (name, username, password hash) |
| `banners` | Home carousel slides |
| `features` | The three cards under the carousel |
| `about`, `about_ul_items` | About block and its checklist |
| `statistics` | Counters on the About page |
| `services` | Services grid |
| `bioServices`, `ourServices` | Services intro and skill bars |
| `category`, `products`, `product_images` | Product catalogue (deleting a category or product cascades) |
| `contact`, `contact_box` | Social handles and the address/phone/email cards |
| `messages` | Contact form messages with a read/unread status |

## 🛠 Tech Stack

- **PHP 8** (no framework) with **MySQLi** prepared statements
- **MySQL / MariaDB**
- **Bootstrap 5.3**, AOS, Swiper, GLightbox, Isotope and PureCounter on the public site
- **AdminLTE 3** (Bootstrap 4), jQuery, SweetAlert2 and Font Awesome in the admin panel

## 🤝 Contributing

Contributions are welcome. Fork the repository, create a branch, make your change and open a pull request.

## 📜 License

This project is released under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
