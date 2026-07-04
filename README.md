# 📦 Inventory Management System

A complete, production-quality Inventory Management System built with **PHP 8+**, **MySQL**, **HTML5**, **CSS3**, and **Vanilla JavaScript**. No frameworks or libraries used.

---

## ✨ Features

- **🔐 Authentication** — Secure login/logout with session management
- **📊 Dashboard** — Summary cards and recent stock activity
- **📁 Categories** — Full CRUD with search and duplicate protection
- **🚚 Suppliers** — Full CRUD with contact details
- **🏷️ Products** — Full CRUD with image upload, category filter, pagination
- **📈 Stock Management** — Stock In / Stock Out with quantity validation
- **📋 Reports** — Current stock, low stock, stock in/out history with date filtering
- **👤 Profile** — Update profile info and change password
- **🔍 Live Search** — Filter tables in real-time
- **📱 Responsive** — Mobile-friendly layout with collapsible sidebar
- **🛡️ Security** — Prepared statements, XSS prevention, password hashing

---

## 📁 Folder Structure

```
inventory-system/
├── assets/
│   ├── css/style.css          # Global stylesheet
│   ├── js/app.js              # JavaScript (sidebar, forms, modals)
│   ├── images/                # Static images
│   └── uploads/               # Product image uploads
├── config/
│   └── database.php           # MySQL PDO connection
├── includes/
│   ├── auth.php               # Authentication guard
│   ├── header.php             # HTML head section
│   ├── sidebar.php            # Sidebar navigation
│   ├── navbar.php             # Top navigation bar
│   └── footer.php             # Footer with JS include
├── auth/
│   ├── login.php              # Login page
│   └── logout.php             # Logout handler
├── dashboard/
│   └── index.php              # Dashboard with statistics
├── categories/
│   ├── index.php              # List categories
│   ├── create.php             # Add category
│   ├── edit.php               # Edit category
│   └── delete.php             # Delete category
├── suppliers/
│   ├── index.php              # List suppliers
│   ├── create.php             # Add supplier
│   ├── edit.php               # Edit supplier
│   └── delete.php             # Delete supplier
├── products/
│   ├── index.php              # List products (paginated)
│   ├── create.php             # Add product
│   ├── edit.php               # Edit product
│   ├── view.php               # View product details
│   └── delete.php             # Delete product
├── stock/
│   ├── index.php              # Stock history
│   ├── stock_in.php           # Add stock
│   └── stock_out.php          # Remove stock
├── reports/
│   ├── index.php              # Reports navigation
│   ├── current_stock.php      # Current stock levels
│   ├── low_stock.php          # Low stock items
│   ├── stock_in_history.php   # Stock in history
│   └── stock_out_history.php  # Stock out history
├── profile/
│   ├── index.php              # View/edit profile
│   └── change_password.php    # Change password
├── database/
│   └── inventory.sql          # Complete SQL schema + seed data
├── setup.php                  # First-time setup script
├── index.php                  # Entry point (redirect)
└── README.md                  # This file
```

---

## 🚀 Installation Steps

### Prerequisites
- **XAMPP** (or any local server with Apache + PHP 8+ + MySQL)
- A web browser

### Step-by-Step Setup

1. **Download/Clone** the project into your XAMPP `htdocs` directory:
   ```
   C:\xampp\htdocs\inventory-system\
   ```

2. **Start XAMPP** — Make sure **Apache** and **MySQL** are running.

3. **Import the Database:**

   **Option A — Using phpMyAdmin:**
   - Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
   - Click **"Import"** tab
   - Choose the file: `database/inventory.sql`
   - Click **"Go"** to import

   **Option B — Using MySQL CLI:**
   ```bash
   mysql -u root < database/inventory.sql
   ```

4. **Run Setup Script** (generates proper password hash):
   - Open [http://localhost/inventory-system/setup.php](http://localhost/inventory-system/setup.php)
   - This creates the admin user with a properly hashed password
   - **Delete setup.php after running it**

5. **Configure Database** (if needed):
   - Edit `config/database.php` if your MySQL credentials differ from default XAMPP settings
   - Default: host=`localhost`, user=`root`, password=`(empty)`

6. **Access the System:**
   - Open [http://localhost/inventory-system/](http://localhost/inventory-system/)
   - You'll be redirected to the login page

---

## 🔑 Default Login Credentials

| Field    | Value             |
|----------|-------------------|
| Email    | admin@admin.com   |
| Password | admin123          |

> ⚠️ **Change the default password** after first login via Profile → Change Password.

---

## 📸 Screenshots

| Page | Description |
|------|-------------|
| Login | Modern gradient login card |
| Dashboard | Summary cards + recent activity |
| Products | Paginated list with search & filter |
| Stock | Stock in/out with quantity validation |
| Reports | Date-filtered transaction history |

---

## 🛡️ Security Features

| Feature | Implementation |
|---------|---------------|
| SQL Injection | PDO prepared statements |
| XSS Prevention | `htmlspecialchars()` on all output |
| Password Security | `password_hash()` / `password_verify()` |
| Session Auth | `auth.php` guard on all protected pages |
| File Upload | Type, size, extension validation |
| Input Validation | Server-side + client-side validation |

---

## 🛠️ Technologies Used

- **PHP 8+** — Server-side logic
- **MySQL** — Database management
- **HTML5** — Page structure
- **CSS3** — Custom responsive design (no frameworks)
- **JavaScript** — Client-side interactivity (vanilla)
- **PDO** — Secure database access

---

## 📝 License

This project is open-source and available for educational purposes.


🚀 To Run It:
Copy d:\web\inventory-system\ to C:\xampp\htdocs\
Start Apache and MySQL in XAMPP
Import database/inventory.sql via phpMyAdmin
Visit http://localhost/inventory-system/setup.php to generate the admin password hash
Login with 

admin@admin.com
 / admin123
Delete setup.php after first login
---

Built with ❤️ for learning and demonstration.
