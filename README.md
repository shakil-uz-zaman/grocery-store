# Groco - Online Grocery Store

A full-featured e-commerce grocery store application built with PHP, MySQL, and JavaScript. Users can browse products, add items to cart, place orders, and manage their profiles. Admins can manage products, users, orders, and view analytics.

## 🚀 Features

### User Features
- ✅ User Registration & Login
- ✅ Browse Products by Category
- ✅ Search Products
- ✅ Add to Cart
- ✅ Add to Wishlist
- ✅ Checkout & Place Orders
- ✅ View Order History
- ✅ Download Invoice (PDF)
- ✅ User Profile Management
- ✅ View Product Details

### Admin Features
- ✅ Admin Dashboard with Analytics
- ✅ Manage Products (Add, Edit, Delete)
- ✅ Manage Users
- ✅ View Orders
- ✅ Manage Customer Messages
- ✅ View Sales Analytics
- ✅ 3NF Database Analytics

### Special Features
- ✅ Currency Display (Bangladeshi Taka ৳)
- ✅ Order Invoice Generation
- ✅ User Profile Picture Upload
- ✅ Responsive Design
- ✅ PDO Database Security
- ✅ Session Management

---

## 🏗️ System Architecture

```
┌─────────────────────────────────────────────────────────┐
│                   CLIENT LAYER                          │
│              (Web Browser - User Interface)             │
└────────────┬────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────┐
│               PRESENTATION LAYER                        │
│          (HTML, CSS, JavaScript, Forms)                 │
│  • header.php - Navigation & User Menu                 │
│  • footer.php - Footer Links                           │
│  • login.php - User Login                              │
│  • register.php - User Registration                    │
│  • shop.php - Product Listing                          │
│  • cart.php - Shopping Cart                            │
│  • checkout.php - Order Checkout                       │
│  • orders.php - User Orders                            │
│  • admin_page.php - Admin Dashboard                    │
└────────────┬────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────┐
│              BUSINESS LOGIC LAYER                       │
│           (PHP Controllers & Logic)                     │
│  • POST request handlers                               │
│  • Input validation                                    │
│  • Session management                                  │
│  • Image upload processing                             │
│  • Invoice generation                                  │
└────────────┬────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────┐
│              DATA ACCESS LAYER                          │
│               (config.php - PDO)                        │
│  • Database connection                                 │
│  • Query execution                                     │
│  • Prepared statements                                 │
│  • Error handling                                      │
└────────────┬────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────┐
│              DATABASE LAYER                             │
│            (MySQL/MariaDB - shop_db)                    │
│  • users - User accounts                               │
│  • products - Product catalog                          │
│  • cart - Shopping carts                               │
│  • orders - Order history                              │
│  • wishlist - Saved items                              │
│  • message - Contact messages                          │
└─────────────────────────────────────────────────────────┘
```

---

## 🗄️ Database Schema

### Database: `shop_db`
Database Engine: MySQL/MariaDB | Character Set: utf8mb4

---

### 📊 Table: `users`
Stores user account information and authentication details

| Column | Type | Key | Constraints | Description |
|--------|------|-----|-------------|-------------|
| `id` | INT(100) | PRIMARY | AUTO_INCREMENT | Unique user identifier |
| `name` | VARCHAR(100) | | NOT NULL | User full name |
| `email` | VARCHAR(100) | | NOT NULL | User email address |
| `password` | VARCHAR(100) | | NOT NULL | Hashed password |
| `user_type` | VARCHAR(20) | | DEFAULT 'user' | 'user' or 'admin' |
| `image` | VARCHAR(100) | | NOT NULL | Profile picture filename |

**Sample Data:**
```
id: 1, name: 'John Doe', email: 'john@example.com', user_type: 'user'
id: 2, name: 'Admin', email: 'admin@example.com', user_type: 'admin'
```

---

### 📦 Table: `products`
Contains all product information and catalog details

| Column | Type | Key | Constraints | Description |
|--------|------|-----|-------------|-------------|
| `id` | INT(100) | PRIMARY | AUTO_INCREMENT | Unique product identifier |
| `name` | VARCHAR(100) | | NOT NULL | Product name |
| `category` | VARCHAR(20) | | NOT NULL | Product category |
| `details` | VARCHAR(500) | | NOT NULL | Product description |
| `price` | INT(100) | | NOT NULL | Product price in Taka (৳) |
| `image` | VARCHAR(100) | | NOT NULL | Product image filename |

**Sample Data:**
```
id: 1, name: 'Fresh Apple', category: 'fruits', price: 150
id: 2, name: 'Tomato', category: 'vegetables', price: 80
```

---

### 🛒 Table: `cart`
Tracks items in user shopping carts

| Column | Type | Key | Constraints | Description |
|--------|------|-----|-------------|-------------|
| `id` | INT(100) | PRIMARY | AUTO_INCREMENT | Cart item identifier |
| `user_id` | INT(100) | | NOT NULL | Reference to users table |
| `pid` | INT(100) | | NOT NULL | Product ID |
| `name` | VARCHAR(100) | | NOT NULL | Product name (denormalized) |
| `price` | INT(100) | | NOT NULL | Item price (denormalized) |
| `quantity` | INT(100) | | NOT NULL | Quantity in cart |
| `image` | VARCHAR(100) | | NOT NULL | Product image (denormalized) |

**Relationships:**
- `user_id` → users.id
- `pid` → products.id

---

### 📋 Table: `orders`
Stores completed order information

| Column | Type | Key | Constraints | Description |
|--------|------|-----|-------------|-------------|
| `id` | INT(100) | PRIMARY | AUTO_INCREMENT | Order identifier |
| `user_id` | INT(100) | | NOT NULL | Reference to users table |
| `name` | VARCHAR(100) | | NOT NULL | Customer name |
| `number` | VARCHAR(12) | | NOT NULL | Customer phone |
| `email` | VARCHAR(100) | | NOT NULL | Customer email |
| `method` | VARCHAR(50) | | NOT NULL | Payment method |
| `address` | VARCHAR(500) | | NOT NULL | Delivery address |
| `total_products` | VARCHAR(1000) | | NOT NULL | Product list (denormalized) |
| `total_price` | INT(100) | | NOT NULL | Total order amount in Taka |
| `placed_on` | VARCHAR(50) | | NOT NULL | Order date/time |
| `payment_status` | VARCHAR(20) | | DEFAULT 'pending' | 'pending', 'completed', etc. |

**Relationships:**
- `user_id` → users.id

---

### ❤️ Table: `wishlist`
Stores user saved items/favorites

| Column | Type | Key | Constraints | Description |
|--------|------|-----|-------------|-------------|
| `id` | INT(100) | PRIMARY | AUTO_INCREMENT | Wishlist item identifier |
| `user_id` | INT(100) | | NOT NULL | Reference to users table |
| `pid` | INT(100) | | NOT NULL | Product ID |
| `name` | VARCHAR(100) | | NOT NULL | Product name (denormalized) |
| `price` | INT(100) | | NOT NULL | Product price (denormalized) |
| `image` | VARCHAR(100) | | NOT NULL | Product image (denormalized) |

**Relationships:**
- `user_id` → users.id
- `pid` → products.id

---

### 💬 Table: `message`
Stores customer contact/inquiry messages

| Column | Type | Key | Constraints | Description |
|--------|------|-----|-------------|-------------|
| `id` | INT(100) | PRIMARY | AUTO_INCREMENT | Message identifier |
| `user_id` | INT(100) | | NOT NULL | Reference to users table |
| `name` | VARCHAR(100) | | NOT NULL | Sender name |
| `email` | VARCHAR(100) | | NOT NULL | Sender email |
| `number` | VARCHAR(12) | | NOT NULL | Sender phone |
| `message` | VARCHAR(500) | | NOT NULL | Message content |

**Relationships:**
- `user_id` → users.id

---

## 🔗 Database Relationships

```
users (1) ──────→ (M) cart
users (1) ──────→ (M) orders
users (1) ──────→ (M) wishlist
users (1) ──────→ (M) message

products (1) ──────→ (M) cart
products (1) ──────→ (M) wishlist
```

**Legend:**
- (1) = One
- (M) = Many

---

## 📁 File Structure

```
grocery store/
├── index.php                  # Home page entry point
├── home.php                   # Home page content
├── shop.php                   # Product listing page
├── category.php               # Category filtering
├── view_page.php              # Product detail view
├── search_page.php            # Product search results
├── cart.php                   # Shopping cart page
├── checkout.php               # Checkout page
├── orders.php                 # User orders page
├── login.php                  # User login page
├── register.php               # User registration page
├── user_profile_update.php    # Profile update
├── logout.php                 # User logout
├── contact.php                # Contact form
├── about.php                  # About page
├── download_invoice.php       # Invoice download
│
├── admin_page.php             # Admin dashboard (analytics)
├── admin_products.php         # Manage products
├── admin_update_product.php   # Edit product
├── admin_orders.php           # View orders
├── admin_users.php            # Manage users
├── admin_contacts.php         # View messages
├── admin_3nf_analytics.php    # 3NF analytics
├── create_admin.php           # Create admin account
│
├── header.php                 # Navigation header (reusable)
├── footer.php                 # Footer (reusable)
├── admin_header.php           # Admin header
├── config.php                 # Database configuration
├── setup.php                  # Database setup script
│
├── css/
│   ├── style.css              # Main stylesheet
│   ├── admin_style.css        # Admin panel styles
│   ├── components.css         # Component styles
│   └── admin_style_backup.css # Backup
│
├── js/
│   └── script.js              # Client-side JavaScript
│
├── images/                    # Static images
├── uploaded_img/              # User uploaded images
├── project images/            # Project screenshots
│
├── shop_db.sql                # Database backup/setup file
└── README.md                  # This file
```

---

## 🛠️ Installation & Setup

### Prerequisites
- PHP 7.4+ or PHP 8.x
- MySQL/MariaDB 5.7+
- Composer (optional)

### Steps to Install

1. **Clone or Download the Project**
   ```bash
   git clone <repository-url>
   cd grocery-store
   ```

2. **Set up Database**
   ```bash
   # Create database
   mysql -u root -p < shop_db.sql
   ```
   Or use phpMyAdmin to import `shop_db.sql`

3. **Configure Database Connection**
   Edit `config.php`:
   ```php
   $db_name = "mysql:host=localhost;dbname=shop_db";
   $username = "root";
   $password = "";
   ```

4. **Start PHP Server**
   ```bash
   php -S localhost:8000
   ```

5. **Access the Application**
   - User Site: http://localhost:8000/
   - Admin Panel: http://localhost:8000/admin_page.php

### Default Admin Credentials
- **Email:** admin@example.com
- **Password:** admin123

---

## 🔐 Security Features

- ✅ **PDO Prepared Statements** - Protection against SQL injection
- ✅ **Password Hashing** - Secure password storage
- ✅ **Session Management** - User authentication via sessions
- ✅ **File Upload Validation** - Secure image upload handling
- ✅ **Input Validation** - Data sanitization before database operations

---

## 💰 Currency

All prices are displayed in **Bangladeshi Taka (৳)**

---

## 🏪 How It Works

### User Journey
1. **Register/Login** → Create account or sign in
2. **Browse** → View products by category or search
3. **Select** → Add items to cart or wishlist
4. **Checkout** → Enter delivery details
5. **Order** → Complete purchase
6. **Track** → View order history and download invoices

### Admin Journey
1. **Login** → Access admin panel
2. **Manage Products** → Add, edit, delete items
3. **Manage Users** → View user accounts
4. **View Orders** → Track customer orders
5. **Analytics** → Monitor sales and statistics

---

## 📞 Contact Form

Located at `contact.php`, allows users to send messages stored in the `message` table.

---

## 📊 Database Normalization Status

**Current Level:** 1NF (First Normal Form)

### Normalization Issues
- **2NF Violation:** Category stored as string in products table
- **3NF Violation:** Product details (name, price, image) denormalized in cart, orders, wishlist

### For 3NF Implementation
Refer to `admin_3nf_analytics.php` for example normalized queries using JOINs.

---

## 🎯 Key Technologies

| Technology | Purpose |
|------------|---------|
| **PHP 8.x** | Server-side logic |
| **MySQL/MariaDB** | Database management |
| **PDO** | Database abstraction layer |
| **HTML5** | Structure |
| **CSS3** | Styling & layout |
| **JavaScript** | Client-side interactivity |
| **Font Awesome 6.1.1** | Icons |

---

## 🚀 Performance Tips

- Use image optimization for uploaded products
- Implement caching for frequently accessed pages
- Add database indexes on frequently queried columns
- Minimize CSS/JS files in production

---

## 🐛 Troubleshooting

### Common Issues

**1. "Failed to open stream: No such file or directory"**
- Check file paths in config.php
- Ensure all included files exist

**2. Database Connection Error**
- Verify database credentials in config.php
- Ensure MySQL/MariaDB is running
- Check database exists: `shop_db`

**3. Images Not Displaying**
- Verify `uploaded_img/` folder exists and is writable
- Check file permissions (755 recommended)
- Ensure image files are properly uploaded

**4. Login Not Working**
- Verify user exists in database
- Check password correctness (case-sensitive)
- Ensure sessions are enabled in PHP

---

## 📝 Notes

- All prices are in Bangladeshi Taka (৳)
- User images stored in `/uploaded_img/` directory
- Product images from `/uploaded_img/` directory
- Session timeout after browser close
- Admin features require `user_type = 'admin'`

---

## 📄 License

This project is for educational purposes.

---

## 👨‍💻 Author

**Developed for:** Online Grocery Store Project

**Last Updated:** April 9, 2026

---

## 📧 Support

For issues or questions, contact: shakilzaman.0001@gmail.com

---

**Happy Shopping! 🛒** 🎉
