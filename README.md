# ShopSphere – E-Commerce Web Application

A full-stack e-commerce web application developed using Laravel, PHP, MySQL, HTML, and CSS. ShopSphere provides a complete online shopping experience with customer accounts, product management, order processing, and an administrative dashboard.

## 🚀 Features

### Customer Features
- Customer registration, login, and logout
- Browse and search products
- Filter products by category
- Sort products by price and ratings
- Product details with images
- Shopping cart with quantity and stock validation
- Checkout and order placement
- Automatic stock reduction after checkout
- Product reviews and ratings
- Wishlist management
- Customer profile management
- Order history and order tracking

### Admin Features
- Admin authentication
- Admin dashboard and sales analytics
- Add, edit, and delete products
- Manage customer orders
- Update order statuses
- Customer management
- Customer order history
- Low-stock alerts
- Update product stock
- Best-selling product reports

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend programming |
| Laravel | Backend framework |
| MySQL | Database |
| HTML | Page structure |
| CSS | Styling |
| Blade | Laravel templating |
| Git & GitHub | Version control |

## 📁 Project Structure

```text
ShopSphere/
│
├── README.md
│
└── backend/
    ├── app/
    ├── bootstrap/
    ├── config/
    ├── database/
    ├── public/
    ├── resources/
    ├── routes/
    ├── storage/
    ├── tests/
    ├── .env.example
    └── artisan
```

## ⚙️ Installation and Setup

### 1. Clone the repository

```bash
git clone https://github.com/chummu18/ShopSphere.git
```

### 2. Open the backend folder

```bash
cd ShopSphere/backend
```

### 3. Install dependencies

```bash
composer install
```

### 4. Create the environment file

```bash
copy .env.example .env
```

### 5. Generate the application key

```bash
php artisan key:generate
```

### 6. Configure the database

Open the `.env` file and configure your local MySQL database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shopsphere
DB_USERNAME=root
DB_PASSWORD=your_password
```

Use your own local database credentials.

### 7. Run database migrations

```bash
php artisan migrate
```

### 8. Create the storage link

```bash
php artisan storage:link
```

### 9. Start the development server

```bash
php artisan serve
```

Open the application at:

http://127.0.0.1:8000

## 📸 Screenshots

Screenshots of the following application pages will be added:

- Customer Homepage
- Product Details
- Shopping Cart
- Checkout
- Customer Dashboard
- Admin Dashboard
- Admin Product Management

## 👨‍💻 Developer

**Sumanth Anand**

GitHub: [chummu18](https://github.com/chummu18)

Project Repository: [ShopSphere](https://github.com/chummu18/ShopSphere)

## 📌 Project Status

Core e-commerce features implemented. Preparing for deployment and portfolio presentation.