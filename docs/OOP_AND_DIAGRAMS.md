# Group 14 — UML Class Diagram, ERD, and Test Plan

## 1. UML Class Diagram (Mermaid)

```mermaid
classDiagram
    direction LR
    class User {
        -int id
        -string role
        -bool is_active
        +activate() void
        +deactivate() void
        +hasRole(string role) bool
    }
    class Medicine {
        -string name
        -decimal unit_price
        -bool requires_prescription
        +isPrescriptionRequired() bool
        +totalSellableStock() int
        +isLowStock() bool
    }
    class Batch {
        -string batch_number
        -date expiry_date
        -int quantity
        +isExpired() bool
        +isSellable() bool
        +decreaseStock(int qty) void
        +increaseStock(int qty) void
    }
    class Sale {
        -string status
        -decimal total
        +addItem(Batch batch, int qty) SaleItem
        +complete() void
        +cancel() void
    }
    class SaleItem {
        -int quantity
        -decimal unit_price
        -decimal subtotal
    }
    class Discount {
        <<abstract>>
        #float value
        +getType()* string
        +calculateDiscount(float amount)* float
        +apply(float amount)* float
    }
    class PercentageDiscount {
        +getType() string
        +calculateDiscount(float amount) float
        +apply(float amount) float
    }
    class FixedDiscount {
        +getType() string
        +calculateDiscount(float amount) float
        +apply(float amount) float
    }
    class PaymentMethodInterface {
        <<interface>>
        +processPayment(float amount) bool
    }
    class CashPayment {
        +processPayment(float amount) bool
    }
    class EWalletPayment {
        +processPayment(float amount) bool
    }
    class InventoryService {
        +receiveStock(Medicine, Supplier, array, User) Batch
        +adjustStock(Batch, int, string, User) Batch
        +getSellableBatchesFEFO(Medicine) Collection
    }
    class SaleService {
        +createSale(User, array, Discount, PaymentMethodInterface, string) Sale
        +cancelSale(Sale, User, string) Sale
    }
    class ReportGeneratorInterface {
        <<interface>>
        +generate(CarbonInterface from, CarbonInterface to) array
    }
    class SalesReport {
        +generate(CarbonInterface from, CarbonInterface to) array
    }
    class ExpiringStockReport {
        +generate(CarbonInterface from, CarbonInterface to) array
    }

    User "1" --> "*" Sale : creates
    Sale "1" *-- "*" SaleItem
    SaleItem "*" --> "1" Batch
    Batch "*" --> "1" Medicine
    Sale "1" --> "0..1" Discount
    Sale "1" --> "1" PaymentMethodInterface
    Discount <|-- PercentageDiscount
    Discount <|-- FixedDiscount
    PaymentMethodInterface <|.. CashPayment
    PaymentMethodInterface <|.. EWalletPayment
    SaleService ..> InventoryService
    SaleService ..> Sale
    ReportGeneratorInterface <|.. SalesReport
    ReportGeneratorInterface <|.. ExpiringStockReport
```

## 2. Entity Relationship Diagram (Mermaid)

```mermaid
erDiagram
    USERS ||--o{ SALES : "processes"
    USERS ||--o{ AUDIT_LOGS : "performs"
    USERS ||--o{ STOCK_MOVEMENTS : "records"
    SUPPLIERS ||--o{ BATCHES : "supplies"
    MEDICINES ||--o{ BATCHES : "has"
    BATCHES ||--o{ SALE_ITEMS : "sold in"
    BATCHES ||--o{ STOCK_MOVEMENTS : "tracked by"
    SALES ||--|{ SALE_ITEMS : "contains"
    SALES ||--o| PAYMENTS : "settled by"
```

## 3. Core Business-Rule Test Cases
- **TC-01 (Encapsulation):** `Batch::decreaseStock()` rejects `qty <= 0`, expired batches, and `qty > available`.
- **TC-02 (Inheritance):** `PercentageDiscount` and `FixedDiscount` inherit `Discount` and bound totals at `>= 0`.
- **TC-03 (Polymorphism & Abstraction):** `CashPayment` and `EWalletPayment` implement `PaymentMethodInterface::processPayment()`.
- **TC-04 (FEFO & Transaction Atomicity):** `SaleService::createSale()` skips expired batches, deducts earliest valid expiry batch first, snapshots `unit_price`, and rolls back completely if stock is insufficient.
- **TC-05 (Prescription Rule):** Sale containing an Rx medicine fails without `prescription_number` and succeeds when supplied.
- **TC-06 (Controlled Cancellation):** `SaleService::cancelSale()` marks status `cancelled`, restores stock, writes `cancel` stock movement, and blocks double cancellation.
- **TC-07 (Reports & RBAC):** `SalesReport` & `ExpiringStockReport` implement `ReportGeneratorInterface`; Pharmacist is denied admin routes (`403`); inactive users cannot authenticate.
