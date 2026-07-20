# Shopora

E-commerce store built with **PHP**, **MySQL/MariaDB**, **Bootstrap**, and **jQuery/AJAX**.  
Customers can browse products, buy, and track orders; admins manage categories, products, and order status.

**Local URL:** `http://localhost/phpecom/`  
**Admin:** `http://localhost/phpecom/admin/`

---

## Tech stack

| Layer | Technology |
|-------|------------|
| Backend | PHP 8.x |
| Database | MySQL / MariaDB (mysqli) |
| Frontend | HTML, CSS, Bootstrap 5, Bootstrap Icons |
| Interactivity | jQuery, AJAX, AlertifyJS |
| Server | Apache (XAMPP) |

---

## Project structure

```
phpecom/
├── admin/                 # Admin panel
│   ├── add-category.php
│   ├── add-products.php
│   ├── all-categories.php
│   ├── all-products.php
│   ├── code.php           # Admin CRUD logic
│   ├── index.php          # Dashboard
│   ├── orders.php
│   ├── order-history.php
│   ├── view-order.php
│   ├── assets/
│   └── includes/
├── assets/                # Frontend CSS / JS
├── config/
│   └── dbcon.php          # Database connection
├── functions/             # Auth, cart, wishlist, orders, search
├── includes/              # header, navbar, footer
├── middleware/
│   └── adminMiddleware.php
├── uploads/               # Category & product images
├── index.php
├── categories.php
├── products.php
├── product-view.php
├── cart.php
├── wishlist.php
├── checkout.php
├── my-orders.php
├── view-order.php
├── login.php
├── register.php
└── logout.php
```

---

## Setup (XAMPP)

1. Place the project in:
   ```
   C:\xampp\htdocs\phpecom
   ```
   (or your XAMPP `htdocs` path)
2. Start **Apache** and **MySQL** from XAMPP Control Panel.
3. Create database `phpecom1` in phpMyAdmin and import your tables/data.
4. Configure `config/dbcon.php`:

   ```php
   $host     = "localhost";
   $username = "root";
   $password = "";
   $database = "phpecom1";
   $port     = 3306;   // match your MySQL port
   ```

5. Open: [http://localhost/phpecom/](http://localhost/phpecom/)

---

## Database

**Name:** `phpecom1`

| Table | Description |
|-------|-------------|
| `users` | Customers and admins |
| `categories` | Product categories |
| `products` | Products |
| `carts` | User cart |
| `wishlist` | Wishlist |
| `orders` | Orders |
| `order_items` | Line items per order |

### User roles (`users.role_as`)

| Value | Role |
|-------|------|
| `0` | Customer |
| `1` | Admin |

### Order status (`orders.status`)

| Value | Meaning |
|-------|---------|
| `0` | Under Process |
| `1` | Completed |
| `2` | Cancelled |

### Category / product visibility

| Value | Meaning |
|-------|---------|
| `0` | Visible / Active |
| `1` | Hidden |

---

## Features

### Authentication
- Register with name, email, phone, password
- Unique email check and password confirmation
- Passwords hashed with `password_hash()` / verified with `password_verify()`
- Login redirects admins to dashboard, customers to homepage
- Logout clears session
- Admin routes protected by `middleware/adminMiddleware.php`

### Storefront
- Hero section with CTAs
- Shop by category (active categories)
- Trending products (`trending = 1`)
- Sticky navbar with brand, live search, cart/wishlist badges

### Categories & products
- Collections list
- Products by category slug
- Product detail page with related products
- Stock (`qty`) checks

### Live search
- AJAX search from navbar
- Matches name and description (up to 6 results)

### Cart
- Add to cart (login required, AJAX)
- Prevent duplicates
- Update quantity against max stock
- Remove items
- Cart badge in navbar

### Wishlist
- Add / remove (login required, AJAX)
- Prevent duplicates
- Wishlist badge in navbar

### Checkout & orders
- Checkout form: name, email, phone, postal code, address, payment mode
- Auto-generated tracking number
- Saves order + order items, decreases stock, clears cart
- My Orders and order detail by tracking number

### Admin panel
| Module | Function |
|--------|----------|
| Dashboard | Overview cards |
| Add / All Categories | Create, edit, delete with image upload |
| Add / All Products | Create, edit, delete with prices, qty, trending |
| Orders | Active orders |
| Orders History | Completed / cancelled |
| View Order | Details + update status |

Image formats: JPG, PNG, GIF, WEBP → stored in `uploads/`.

---

## Main pages

| URL | Description |
|-----|-------------|
| `/phpecom/` | Homepage |
| `/phpecom/categories.php` | Collections |
| `/phpecom/products.php?category=...` | Category products |
| `/phpecom/product-view.php?product=...` | Product detail |
| `/phpecom/cart.php` | Cart |
| `/phpecom/wishlist.php` | Wishlist |
| `/phpecom/checkout.php` | Checkout |
| `/phpecom/my-orders.php` | My orders |
| `/phpecom/login.php` | Login |
| `/phpecom/register.php` | Register |
| `/phpecom/admin/` | Admin dashboard |

---

## Requirements

- XAMPP (Apache + MySQL/MariaDB + PHP 8+)
- PHP extensions: `mysqli`, `session`
- Modern browser with JavaScript enabled

---

## License

Student / personal project — use freely for learning.
