<p align="center">
    <img src="https://laravel.com/img/logomark.svg" alt="Sales CRM Logo" width="100">
</p>

<h1 align="center">Sales CRM</h1>

<p align="center">
    A comprehensive Customer Relationship Management (CRM) system built with Laravel 11.
</p>

<p align="center">
    <img src="https://img.shields.io/badge/Laravel-11.x-orange.svg" alt="Laravel Version">
    <img src="https://img.shields.io/badge/PHP-8.2+-blue.svg" alt="PHP Version">
    <img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License">
</p>

---

## 📋 Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Installation](#installation)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [Usage](#usage)
- [API Routes](#api-routes)
- [Contributing](#contributing)
- [License](#license)

---

## ✨ Features

### Product Management
- Create, edit, and delete products
- Track product inventory across multiple branches
- Low stock alerts

### Branch Management
- Manage multiple business branches
- Track inventory per branch
- Branch-specific stock controls

### Employee Management
- Employee registration with user accounts
- Track employee performance
- KPI logging and tracking

### Customer Management
- Customer registration and profiles
- Customer assignment to employees
- Track lost customers (inactive 90+ days)
- Customer purchase history

### Sales Management
- Create new sales with multiple products
- Real-time inventory checking
- Multiple payment methods (Cash, Card, bKash, Nagad, Rocket)
- Payment status tracking (Paid, Partial, Pending)
- Automatic inventory deduction
- Transaction and invoice generation

### CRM Features
- Assign customers to employees
- Track customer assignments
- Identify and manage lost customers
- Re-activate lost customers through sales

### KPI & Performance
- Employee KPI logging
- Track points for customer revivals
- Performance monitoring

### Marketing
- Send promotions to lost customers
- Promotion history tracking
- Email marketing campaigns

---

## 🛠 Tech Stack

- **Framework:** Laravel 11.x
- **PHP:** 8.2+
- **Database:** MySQL / MariaDB
- **Frontend:** Bootstrap 5, AdminLTE 4
- **JavaScript:** jQuery, DataTables, Tabulator
- **Icons:** Bootstrap Icons

---

## 📦 Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL/MariaDB
- Web Server (Apache/Nginx)

### Steps

1. **Clone the repository**
```bash
git clone https://github.com/your-repo/sales-crm.git
cd sales-crm
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install Node.js dependencies**
```bash
npm install
```

4. **Environment setup**
```bash
cp .env.example .env
```

5. **Configure your database**
Edit `.env` file and set your database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sales_crm
DB_USERNAME=root
DB_PASSWORD=your_password
```

6. **Generate application key**
```bash
php artisan key:generate
```

7. **Run migrations**
```bash
php artisan migrate
```

8. **Seed the database (optional)**
```bash
php artisan db:seed
```

9. **Build assets**
```bash
npm run build
```

10. **Start the development server**
```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

---

## 📂 Project Structure

```
sales-crm/
├── app/
│   ├── Console/
│   ├── Exceptions/
│   ├── Http/
│   │   ├── Controllers/      # Application controllers
│   │   ├── Requests/        # Form request validation
│   │   └── Middleware/
│   ├── Models/              # Eloquent models
│   ├── Providers/
│   └── Services/           # Business logic services
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       └── admin/          # Admin panel views
├── routes/
│   └── web.php             # Web routes
├── storage/
└── tests/
```

---

## 🗄 Database Schema

### Core Models

| Model | Description |
|-------|-------------|
| `Product` | Products with SKU, price, and status |
| `Branch` | Business branches/locations |
| `Employee` | Staff members linked to users |
| `Customer` | Customer profiles with purchase history |
| `Sale` | Sales transactions |
| `SaleItem` | Individual items in a sale |
| `Transaction` | Payment transactions |
| `Invoice` | Generated invoices |
| `BranchInventory` | Stock levels per branch |
| `CustomerAssignment` | Customer-employee assignments |
| `KpiLog` | Employee performance logs |
| `Promotion` | Marketing promotions |

---

## 🚀 Usage

### Dashboard
Access the main dashboard to view overview statistics and quick actions.

### Managing Products
1. Go to **Manage Product** → **Add Product**
2. Fill in product details (name, SKU, price, status)
3. Save the product

### Managing Inventory
1. Go to **Manage Inventory** → **Add Inventory**
2. Select branch and product
3. Set quantity and minimum stock level

### Creating a Sale
1. Go to **Manage Sale** → **Add Sale**
2. Select customer, employee, and branch
3. Choose products and quantities
4. System will check stock availability
5. Complete the sale

### Customer Assignments
1. Go to **Manage CRM** → **New Assignment**
2. Select a customer and employee
3. Save the assignment

### Sending Promotions
1. Go to **Manage Marketing** → **Send Promotion**
2. Select lost customers to target
3. Enter promotion title and message
4. Send the promotion

---

## 🌐 API Routes

| Method | Route | Description |
|--------|-------|-------------|
| GET | `/product` | Product list |
| GET | `/product/create` | Product create form |
| POST | `/product` | Store product |
| GET | `/product/{id}/edit` | Product edit form |
| PUT | `/product/{id}` | Update product |
| DELETE | `/product/{id}` | Delete product |
| GET | `/branch` | Branch list |
| GET | `/employee` | Employee list |
| GET | `/customer` | Customer list |
| GET | `/inventory` | Inventory list |
| GET | `/sale` | Sale list |
| GET | `/sale/create` | Sale create form |
| POST | `/sale` | Store sale |
| GET | `/sale/{id}` | Sale details |
| GET | `/crm/assignments` | Customer assignments |
| POST | `/crm/assignments` | Create assignment |
| GET | `/crm/lost-customers` | Lost customers list |
| GET | `/kpi` | KPI logs |
| GET | `/promotion` | Promotion list |
| GET | `/promotion/create` | Promotion create form |
| POST | `/promotion` | Store promotion |
| GET | `/check-stock` | Check product stock |

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📄 License

This project is licensed under the [MIT License](LICENSE).

---

<p align="center">Made with ❤️ by SinodTech</p>
