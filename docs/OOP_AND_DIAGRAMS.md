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
    erDiagram
    SUPPLIERS ||--o{ BATCHES : "supplies"
    MEDICINES ||--o{ BATCHES : "has"
    BATCHES ||--o{ STOCK_MOVEMENTS : "tracked by"
    BATCHES ||--o{ SALE_ITEMS : "sold as"
    USERS ||--o{ STOCK_MOVEMENTS : "records"
    USERS ||--o{ SALES : "processes"
    USERS ||--o{ AUDIT_LOGS : "performs"
    SALES ||--o{ SALE_ITEMS : "contains"
    SALES ||--o| PAYMENTS : "paid by"

    SUPPLIERS {
        bigint id PK
        varchar(255) name
        varchar(50) contact_number
        varchar(255) address
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    MEDICINES {
        bigint id PK
        varchar(255) name
        varchar(255) generic_name
        varchar(100) category
        decimal unit_price "10,2"
        int reorder_level
        boolean requires_prescription
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    BATCHES {
        bigint id PK
        bigint medicine_id FK
        bigint supplier_id FK
        varchar(100) batch_number
        date expiry_date
        int quantity
        decimal cost_price "10,2"
        date received_date
        timestamp created_at
        timestamp updated_at
    }

    STOCK_MOVEMENTS {
        bigint id PK
        bigint batch_id FK
        bigint user_id FK
        varchar(32) type
        int quantity_change
        varchar(255) reference "nullable"
        timestamp created_at
    }

    USERS {
        bigint id PK
        varchar(255) name
        varchar(255) email UK
        timestamp email_verified_at "nullable"
        varchar(255) password
        varchar(100) remember_token "nullable"
        varchar(32) role
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        varchar(100) action
        varchar(100) entity_type
        bigint entity_id
        json changes "nullable"
        timestamp created_at
    }

    SALES {
        bigint id PK
        bigint user_id FK
        varchar(64) sale_number UK
        varchar(32) status
        varchar(32) discount_type "nullable"
        decimal discount_value "10,2"
        decimal subtotal "10,2"
        decimal total "10,2"
        varchar(100) prescription_number "nullable"
        timestamp completed_at "nullable"
        timestamp cancelled_at "nullable"
        timestamp created_at
        timestamp updated_at
    }

    SALE_ITEMS {
        bigint id PK
        bigint sale_id FK
        bigint batch_id FK
        int quantity
        decimal unit_price "10,2"
        decimal subtotal "10,2"
        timestamp created_at
        timestamp updated_at
    }

    PAYMENTS {
        bigint id PK
        bigint sale_id FK, UK
        varchar(32) method
        decimal amount_tendered "10,2"
        decimal change_amount "10,2"
        varchar(100) reference "nullable"
        timestamp paid_at
        timestamp created_at
        timestamp updated_at
    }
```

## 3. Core Business-Rule Test Cases
- **TC-01 (Encapsulation):** `Batch::decreaseStock()` rejects `qty <= 0`, expired batches, and `qty > available`.
- **TC-02 (Inheritance):** `PercentageDiscount` and `FixedDiscount` inherit `Discount` and bound totals at `>= 0`.
- **TC-03 (Polymorphism & Abstraction):** `CashPayment` and `EWalletPayment` implement `PaymentMethodInterface::processPayment()`.
- **TC-04 (FEFO & Transaction Atomicity):** `SaleService::createSale()` skips expired batches, deducts earliest valid expiry batch first, snapshots `unit_price`, and rolls back completely if stock is insufficient.
- **TC-05 (Prescription Rule):** Sale containing an Rx medicine fails without `prescription_number` and succeeds when supplied.
- **TC-06 (Controlled Cancellation):** `SaleService::cancelSale()` marks status `cancelled`, restores stock, writes `cancel` stock movement, and blocks double cancellation.
- **TC-07 (Reports & RBAC):** `SalesReport` & `ExpiringStockReport` implement `ReportGeneratorInterface`; Pharmacist is denied admin routes (`403`); inactive users cannot authenticate.
