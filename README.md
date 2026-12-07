# 🛍️ Modern E-Commerce Store & Inventory Management System

A full-stack Web Engineering project architected in clean PHP (MVC Pattern) and relational MySQL (3NF). Designed for high-performance apparel retail with dynamic catalog browsing, session-persisted shopping cart, transactional ACID order checkout, real-time asynchronous JSON Web API endpoints, and a secure Role-Based Access Control (RBAC) administrative inventory portal.

---

## 📌 Project Overview

This project simulates a complete, modern apparel e-commerce enterprise platform with segregated operational zones for:

- 🏬 **Public Storefront:** Dynamic hero showcases, deal-of-the-day countdown, category filtering, and review carousels.
- 🛒 **Shopping Cart & Checkout:** Asynchronous AJAX Fetch additions, server-side session persistence, and shipping/tax calculations.
- 💳 **Order Processing Engine:** Atomic database transactions ensuring zero inventory race conditions upon purchase.
- 🔐 **Authentication & Security:** OWASP Top 10 defense, password hashing with BCrypt, CSRF tokens, and session hardening.
- ⚙️ **Administrative Portal:** Inventory stock monitoring, real-time low-stock alerting, product CRUD, and order fulfillment tracking.

---

## 🏗️ System Architecture & MVC Data Flow

```text
                               🌍 Client Browser (Desktop / Mobile)
                                                |
                                    [ HTTP / HTTPS Requests ]
                                                v
                              🌐 Apache Web Server (XAMPP / Port 80)
                                                |
                                                v
                           ⚡ Front Controller & Router (index.php)
                                                |
                     +--------------------------+--------------------------+
                     |                          |                          |
                     v                          v                          v
             [ Storefront ]               [ Cart & Orders ]          [ Admin Portal ]
            HomeController.php            CartController.php        AdminController.php
           ProductController.php          OrderController.php       ApiController.php
                     |                          |                          |
                     +--------------------------+--------------------------+
                                                |
                                    [ Queries & Updates ]
                                                v
                                 📦 Models Layer (PDO Engine)
                              Database.php (Singleton Connection)
                              User.php | Product.php | Order.php
                                                |
                                    [ Prepared SQL / ACID ]
                                                v
                                 🗄️ MySQL Database (3NF)
                         users <---> orders <---> order_items <---> products
```

---

## ⚙️ Main Components & Entity Breakdown

| Component | Architecture Role | Key Responsibilities |
| :--- | :--- | :--- |
| **`index.php`** | Front Controller & Router | Central application gateway; dispatches query routes to controllers. |
| **`models/Database.php`** | Singleton DB Wrapper | Maintains a single PDO connection with native prepared statements. |
| **`models/Product.php`** | Catalog & Stock Entity | Queries catalog items, filters by category, decrements stock atomically. |
| **`models/Order.php`** | Transactional Order Entity | Executes atomic multi-table inserts (`orders`, `order_items`) using transactions. |
| **`models/User.php`** | Identity & RBAC Entity | Handles BCrypt password hashing (`password_hash`), verification, and session state. |
| **`controllers/ApiController.php`** | REST-like JSON API | Serves asynchronous Fetch requests for live cart updates and stock checks. |
| **`controllers/AdminController.php`** | RBAC Admin Gateway | Restricts access exclusively to administrators; manages inventory CRUD and orders. |
| **`js/app.js`** | Asynchronous Fetch Client | Modern ES6+ JavaScript client handling toasts, cart badges, and live API calls. |
| **`database/schema.sql`** | 3NF Relational Schema | Defines tables, foreign keys (`ON DELETE CASCADE`), indexes, and initial seeds. |

---

## 🔑 Key Features

* **Dynamic Catalog Browsing:** Filter products by category (Men, Women) or live keyword search without page reloads.
* **Asynchronous AJAX Shopping Cart:** Live cart additions and quantity modifications via the modern JavaScript Fetch API.
* **ACID Transactional Checkout:** Employs database row locking (`FOR UPDATE`) and transactions (`BEGIN TRANSACTION`, `COMMIT`, `ROLLBACK`) to prevent overselling.
* **Role-Based Access Control (RBAC):** Strict segregation between Customer and Administrator accounts.
* **Inventory Stock Monitoring:** Real-time stock status pills with automatic low-stock alerts when inventory drops to 5 units or below.
* **Printable Tax Invoices:** Order confirmation page includes printable customer receipts and order tracking numbers.
* **Responsive Dark/Light Mode:** Seamless theme toggling with high-contrast accessibility compliance.

---

## 👨‍💻 My Contribution

As the lead developer and architect, I designed, developed, integrated, tested, and documented the entire full-stack platform:

### Key Responsibilities Included:
* **Architecture:** Formulated and implemented the custom PHP Model-View-Controller (MVC) architectural pattern.
* **Database Engineering:** Designed and normalized the MySQL relational schema into Third Normal Form (3NF) across 4 related tables (`users`, `products`, `orders`, `order_items`).
* **Frontend Integration:** Integrated semantic HTML5 layouts, modern CSS3 styling, and responsive Swiper carousels into reusable PHP views.
* **API Development:** Built RESTful JSON API endpoints (`api/index.php`) and wrote the client-side Fetch API asynchronous event handlers.
* **Security Engineering:** Enforced parameterized prepared statements against SQLi, output escaping against XSS, and configured session security cookies (`HttpOnly`, `SameSite`).
* **Admin Inventory Portal:** Built full CRUD functionalities for product inventory management and customer order status dispatching.
* **Testing & Quality Assurance:** Conducted end-to-end integration testing covering cart management, order placement, and user privilege escalation prevention.
* **Academic Reporting:** Compiled the comprehensive 9-part technical assignment report ([`ASSIGNMENT_REPORT.md`](ASSIGNMENT_REPORT.md)).

---

## 🧪 Testing & Verification

The application was tested across unit, integration, and security boundaries:

### 1. Database & Server Health Check
Execute the automated database verification test:
```bash
php -r "new PDO('mysql:host=127.0.0.1;port=3306;dbname=ecommerce_db', 'root', ''); echo 'DB OK';"
```

### 2. Web API Endpoint Test
Query the asynchronous stock check API:
```bash
curl -s "http://localhost/Web%20Project/index.php?page=api&action=check_stock&product_id=1"
```

### 3. Evaluation Credentials

| Account Role | Email Address | Plaintext Password | Primary Access Scope |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@ecommerce.test` | `AdminPassword123!` | Inventory CRUD, Stock Alerts, Order Management |
| **Customer** | `customer@ecommerce.test` | `CustomerPassword123!` | Catalog Browsing, Shopping Cart, Checkout, Order History |

---

## 🔐 Security Considerations

Because this platform processes customer transactions and user credentials, strict security layers were engineered into every layer:

* **SQL Injection Mitigation:** 100% of database queries execute through PDO prepared statements with native driver preparation (`PDO::ATTR_EMULATE_PREPARES => false`).
* **Cross-Site Scripting (XSS) Defense:** All dynamic browser outputs are sanitized via `htmlspecialchars($val, ENT_QUOTES, 'UTF-8')`.
* **Session Hardening:** Configured with `session.cookie_httponly = 1`, `session.cookie_samesite = 'Lax'`, and `session.use_only_cookies = 1`.
* **Session Fixation Prevention:** Session IDs are destroyed and regenerated (`session_regenerate_id(true)`) immediately upon authentication.
* **Cross-Site Request Forgery (CSRF):** Form submissions and admin actions are guarded with cryptographic session tokens.
* **Password Storage:** Encrypted using the standard OpenBSD BCrypt hashing algorithm (`PASSWORD_BCRYPT`).

---

## 🚀 Future Improvements

* **Stripe & bKash Merchant Gateway Integration:** Direct payment gateway integration via official webhooks.
* **Redis Caching Layer:** In-memory caching for product catalog queries to support tens of thousands of concurrent users.
* **Automated Email Notifications:** Transactional emails dispatching PDF invoices to customers via PHPMailer / SMTP.
* **Customer Product Reviews:** Allowing verified buyers to post star ratings and photo reviews directly onto product pages.

---

## 🛠️ Technologies Used

* **Back-End:** PHP 8.x (Custom MVC Architecture, PDO Driver)
* **Database:** MySQL 8.0 / MariaDB (InnoDB Storage Engine, 3NF Normalization)
* **Front-End:** Semantic HTML5, CSS3 (Variables, Flexbox, Grid), JavaScript (ES6+ Fetch API)
* **Libraries:** Swiper.js (Touch Product Sliders), Font Awesome 5.15.3 (Vector Icons)
* **Server Environment:** Apache HTTP Server 2.4 (XAMPP / WAMP)
* **Security Protocols:** OpenSSL, BCrypt Cryptographic Hashing, CSRF Defense Tokens

---

## 📂 Project Structure

```text
📁 Web-Project-Ecommerce
│
├── 📁 config/              # Global environment & PDO connection settings
│   ├── config.php
│   └── database.php
│
├── 📁 controllers/         # Application controllers (MVC)
│   ├── AdminController.php
│   ├── ApiController.php
│   ├── AuthController.php
│   ├── CartController.php
│   ├── HomeController.php
│   ├── OrderController.php
│   └── ProductController.php
│
├── 📁 database/            # Relational SQL schema & initial seed data
│   └── schema.sql
│
├── 📁 helpers/             # Global security guards & validation functions
│   └── functions.php
│
├── 📁 models/              # Data models & ACID transactions
│   ├── Database.php
│   ├── Order.php
│   ├── Product.php
│   └── User.php
│
├── 📁 views/               # Presentation templates (MVC)
│   ├── 📁 admin/           # Inventory dashboard & order fulfillment
│   ├── 📁 auth/            # Sign in & registration views
│   ├── 📁 cart/            # Shopping cart table & summary
│   ├── 📁 checkout/        # Address verification & payment selection
│   ├── 📁 home/            # Storefront catalog & product sliders
│   ├── 📁 layouts/         # Header, footer, and flash messages
│   ├── 📁 orders/          # Customer order history & invoices
│   └── 📁 product/         # Detailed product view & stock check
│
├── 📁 css/                 # Stylesheets (style.css & custom.css)
├── 📁 js/                  # JavaScript clients (script.js & app.js)
├── 📁 images/              # Apparel product assets & banner graphics
├── 📄 index.php            # Front Controller & Application Router
├── 📄 setup.php            # 1-Click Browser Database Migration Runner
├── 📄 ASSIGNMENT_REPORT.md # Complete Academic Coursework Report (Q1-Q9)
└── 📄 README.md            # Project Overview & Architecture Guide
```

---

## 🎓 Academic Project Information

* **Course Code:** CIS324 — Web Engineering
* **Department:** Department of Computing and Information System (CIS)
* **Faculty:** Faculty of Science and Information Technology (FSIT)
* **University:** Daffodil International University (DIU)
* **Semester Assignment:** E-Commerce Store with Cart, Orders, and Inventory Management

---

## 👤 Author & Contributor

**MD Sabbir Sikder Redwan**  
* **Student ID:** 241-16-043  
* **Institutional Email:** [redwan241-16-043@diu.edu.bd](mailto:redwan241-16-043@diu.edu.bd)  
* **Contact Phone:** +8801905088840  
* **Location:** Dhaka, Bangladesh  
* **Department:** Computing and Information System, Daffodil International University  

---

## 📜 License

This project was developed strictly for academic evaluation and educational coursework under the Department of Computing and Information System at Daffodil International University.
