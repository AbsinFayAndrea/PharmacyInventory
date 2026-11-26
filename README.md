# PharmaCare — Pharmacy Inventory & POS System (Group 14)

**Course:** CS06: Object-Oriented Programming  
**Group 14 Members:**
- ABSIN, Fay Andrea Jane Celestial
- CORNELIO, Kobe Julius

## Overview
PharmaCare is a database-driven Pharmacy Inventory and Point-of-Sale (POS) web application built with **Laravel 13**, **MySQL/MariaDB**, **Blade**, **Tailwind CSS (Valex UI)**, **Alpine.js**, and **Pest**. It enforces pharmacy-specific business rules inside domain and service classes while demonstrating all four core OOP principles in executed application logic.

## Core Modules
1. **User Management (`admin` only):** Create/edit users, assign roles (`admin`, `pharmacist`), activate/deactivate accounts.
2. **Master Data (Medicines & Suppliers):** CRUD, search, category/Rx filtering, pagination, and low-stock monitoring.
3. **Inventory & Batch Control:** Receive stock in batches, stock adjustments, expiry classification (Expired / Expiring Soon / Sellable), and append-only `stock_movements` ledger.
4. **POS / Sales & Cancellations:** Automatic **FEFO** (First-Expired, First-Out) batch allocation inside `DB::transaction()`, Rx prescription number enforcement, polymorphic discounts & payments, printable receipts, and stock-restoring cancellations (records are never deleted).
5. **Operational Reports:** Date-filtered, printable **Sales by Period** and **Expiring & Low-Stock** reports via `ReportGeneratorInterface`.
6. **Audit Trail (`admin` only):** Immutable log of user, inventory, and transaction actions with JSON change payloads.

## OOP Mapping
| Principle | Exact File / Class / Method | Purpose |
|---|---|---|
| **Encapsulation** | `app/Models/Batch.php` — `Batch::decreaseStock()`, `Batch::increaseStock()`, `Batch::isExpired()`, `Batch::isSellable()`<br>`app/Models/Sale.php` — `Sale::addItem()`, `Sale::complete()`, `Sale::cancel()`<br>`app/Models/User.php` — `User::activate()`, `User::deactivate()`, `User::hasRole()` | Protects stock & state invariants; rejects negative/insufficient/expired deductions and invalid transitions. |
| **Inheritance** | `app/Domain/Discounts/Discount.php` (`abstract class`) extended by `PercentageDiscount.php` & `FixedDiscount.php` | Shares protected `$value` validation and discount contract across concrete discount types. |
| **Polymorphism** | `app/Domain/Payments/CashPayment.php` & `EWalletPayment.php` implementing `PaymentMethodInterface::processPayment()`<br>`app/Domain/Reports/SalesReport.php` & `ExpiringStockReport.php` implementing `ReportGeneratorInterface::generate()` | `SaleService` and `ReportController` execute concrete implementations interchangeably behind interfaces. |
| **Abstraction** | `app/Domain/Payments/PaymentMethodInterface.php`<br>`app/Domain/Reports/ReportGeneratorInterface.php`<br>`app/Domain/Discounts/Discount.php` | Hides payment, discount, and reporting computation details behind clean contracts. |

## Local Installation (Laragon / XAMPP)
1. Ensure MySQL (or MariaDB) is running and create a database named `pharmacy_inventory`.
2. Copy `.env.example` to `.env` and configure `DB_*` credentials.
3. Install dependencies and build assets (if not already present):
   ```bash
   composer install
   npm install && npm run build
   ```
4. Generate app key, run migrations, and seed sample data:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```
5. Run automated tests:
   ```bash
   php artisan test
   ```
6. Serve locally:
   ```bash
   php artisan serve
   ```

## Seeded Demo Accounts
- **Admin:** `admin@pharmacy.local` / `password`
- **Pharmacist / Cashier:** `pharmacist@pharmacy.local` / `password`
