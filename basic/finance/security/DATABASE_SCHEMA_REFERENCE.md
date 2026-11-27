# FD Interest Tracking - Database Schema & Queries Reference

## Database Schema Overview

### 1. Enhanced fin_fddtls Table

**New Columns Added**:

```sql
-- Column 1: Interest amount received during cancellation/encashment
ALTER TABLE `fin_fddtls` ADD COLUMN `cancellation_interest` DECIMAL(15,2) DEFAULT 0;

-- Column 2: Date when interest was received
ALTER TABLE `fin_fddtls` ADD COLUMN `interest_received_date` DATETIME DEFAULT NULL;

-- Column 3: Bank reference or cheque number for tracking
ALTER TABLE `fin_fddtls` ADD COLUMN `payment_reference` VARCHAR(255) DEFAULT NULL;
```

**Column Details**:
| Column | Type | Details |
|--------|------|---------|
| cancellation_interest | DECIMAL(15,2) | Total interest received (2 decimal places) |
| interest_received_date | DATETIME | Timestamp when interest was recorded |
| payment_reference | VARCHAR(255) | Cheque/Bank transfer reference for audit |

---

### 2. New Table: fin_fd_interest_received

**Purpose**: Track all interest received for each FD

**Schema**:
```sql
CREATE TABLE `fin_fd_interest_received` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `fd_id` INT NOT NULL,
  `interest_amount` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `payment_reference` VARCHAR(255),
  `received_date` DATE NOT NULL,
  `received_by` INT,
  `created_on` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_on` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `notes` TEXT,
  `status` TINYINT DEFAULT 1,
  FOREIGN KEY (`fd_id`) REFERENCES `fin_fddtls`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`received_by`) REFERENCES `mstr_emp`(`id`) ON DELETE SET NULL,
  INDEX `idx_fd_id` (`fd_id`),
  INDEX `idx_received_date` (`received_date`),
  INDEX `idx_interest_amount` (`interest_amount`)
);
```

**Column Details**:
| Column | Type | Purpose |
|--------|------|---------|
| id | INT | Primary key |
| fd_id | INT | Reference to FD record |
| interest_amount | DECIMAL(15,2) | Amount of interest received |
| payment_reference | VARCHAR(255) | Cheque/Bank reference |
| received_date | DATE | Date interest was received |
| received_by | INT | Employee ID who recorded it |
| created_on | DATETIME | Record creation timestamp |
| updated_on | DATETIME | Last update timestamp |
| notes | TEXT | Additional notes or remarks |
| status | TINYINT | 1=Active, 0=Inactive |

---

### 3. New Table: fin_fd_payment_assignment

**Purpose**: Track how payments are split between principal and interest

**Schema**:
```sql
CREATE TABLE `fin_fd_payment_assignment` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `fd_id` INT NOT NULL,
  `assignment_type` VARCHAR(50),
  `principal_amount` DECIMAL(15,2) DEFAULT 0,
  `interest_amount` DECIMAL(15,2) DEFAULT 0,
  `total_assigned` DECIMAL(15,2) DEFAULT 0,
  `payment_mode` VARCHAR(100),
  `payment_reference` VARCHAR(255),
  `payment_date` DATE,
  `matched_to_expense` INT,
  `matched_type` VARCHAR(100),
  `assigned_by` INT,
  `created_on` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_on` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `remarks` TEXT,
  `status` TINYINT DEFAULT 1,
  FOREIGN KEY (`fd_id`) REFERENCES `fin_fddtls`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`assigned_by`) REFERENCES `mstr_emp`(`id`) ON DELETE SET NULL,
  INDEX `idx_fd_id` (`fd_id`),
  INDEX `idx_payment_date` (`payment_date`),
  INDEX `idx_assignment_type` (`assignment_type`)
);
```

**Column Details**:
| Column | Type | Purpose |
|--------|------|---------|
| id | INT | Primary key |
| fd_id | INT | Reference to FD |
| assignment_type | VARCHAR(50) | 'Principal', 'Interest', or 'Combined' |
| principal_amount | DECIMAL(15,2) | Amount assigned to principal |
| interest_amount | DECIMAL(15,2) | Amount assigned to interest |
| total_assigned | DECIMAL(15,2) | principal_amount + interest_amount |
| payment_mode | VARCHAR(100) | 'Bank Transfer', 'Cheque', 'Cash', etc. |
| payment_reference | VARCHAR(255) | Transaction reference number |
| payment_date | DATE | Date of payment |
| matched_to_expense | INT | Link to expense record if applicable |
| matched_type | VARCHAR(100) | Type of matched document |
| assigned_by | INT | Employee ID who made assignment |
| status | TINYINT | 1=Active, 0=Cancelled |

---

### 4. New Table: fin_fd_interest_reconciliation

**Purpose**: Track reconciliation between expected and actual interest

**Schema**:
```sql
CREATE TABLE `fin_fd_interest_reconciliation` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `fd_id` INT NOT NULL,
  `expected_interest` DECIMAL(15,2),
  `actual_interest_received` DECIMAL(15,2) DEFAULT 0,
  `difference` DECIMAL(15,2),
  `variance_reason` TEXT,
  `reconciliation_date` DATE,
  `reconciled_by` INT,
  `created_on` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_on` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` VARCHAR(50) DEFAULT 'Pending',
  FOREIGN KEY (`fd_id`) REFERENCES `fin_fddtls`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`reconciled_by`) REFERENCES `mstr_emp`(`id`) ON DELETE SET NULL,
  INDEX `idx_fd_id` (`fd_id`),
  INDEX `idx_status` (`status`)
);
```

**Column Details**:
| Column | Type | Purpose |
|--------|------|---------|
| id | INT | Primary key |
| fd_id | INT | Reference to FD |
| expected_interest | DECIMAL(15,2) | Calculated from maturity - principal |
| actual_interest_received | DECIMAL(15,2) | Actually received amount |
| difference | DECIMAL(15,2) | expected - actual |
| variance_reason | TEXT | Reason for any variance |
| reconciliation_date | DATE | Date reconciliation was done |
| reconciled_by | INT | Employee ID who reconciled |
| status | VARCHAR(50) | 'Pending', 'Reconciled', 'Variance' |

---

## Useful Queries

### Query 1: Get FD with Interest Summary

```sql
SELECT 
    f.fd_no,
    f.fd_amt AS principal,
    f.matr_amt AS maturity_amount,
    (f.matr_amt - f.fd_amt) AS expected_interest,
    COALESCE(f.cancellation_interest, 0) AS actual_interest,
    f.status,
    f.fd_date,
    f.fdexpr_date,
    f.payment_reference
FROM fin_fddtls f
WHERE f.fd_no LIKE '%FD-001%'
ORDER BY f.created_on DESC;
```

### Query 2: Get Interest Received by Date Range

```sql
SELECT 
    f.fd_no,
    fir.interest_amount,
    fir.payment_reference,
    fir.received_date,
    e.fullname AS received_by,
    fir.notes
FROM fin_fd_interest_received fir
INNER JOIN fin_fddtls f ON fir.fd_id = f.id
LEFT JOIN mstr_emp e ON fir.received_by = e.id
WHERE fir.received_date BETWEEN '2026-01-01' AND '2026-12-31'
ORDER BY fir.received_date DESC;
```

### Query 3: Payment Assignments for Each FD

```sql
SELECT 
    f.fd_no,
    fpa.assignment_type,
    fpa.principal_amount,
    fpa.interest_amount,
    fpa.total_assigned,
    fpa.payment_mode,
    fpa.payment_reference,
    fpa.payment_date,
    e.fullname AS assigned_by
FROM fin_fd_payment_assignment fpa
INNER JOIN fin_fddtls f ON fpa.fd_id = f.id
LEFT JOIN mstr_emp e ON fpa.assigned_by = e.id
WHERE fpa.status = 1
ORDER BY f.fd_no, fpa.created_on;
```

### Query 4: Interest Reconciliation Report

```sql
SELECT 
    f.fd_no,
    f.fd_amt AS principal,
    f.matr_amt,
    (f.matr_amt - f.fd_amt) AS expected_interest,
    COALESCE(f.cancellation_interest, 0) AS actual_interest,
    ((f.matr_amt - f.fd_amt) - COALESCE(f.cancellation_interest, 0)) AS variance,
    CASE 
        WHEN COALESCE(f.cancellation_interest, 0) = (f.matr_amt - f.fd_amt) THEN 'Matched'
        WHEN COALESCE(f.cancellation_interest, 0) < (f.matr_amt - f.fd_amt) THEN 'Less'
        ELSE 'More'
    END AS status,
    f.status AS fd_status
FROM fin_fddtls f
WHERE f.status IN (5, 9)  -- 5=Encashed, 9=Cancelled
ORDER BY f.fd_date DESC;
```

### Query 5: Total Interest Received by Employee

```sql
SELECT 
    e.fullname,
    COUNT(fir.id) AS total_records,
    SUM(fir.interest_amount) AS total_interest,
    MIN(fir.received_date) AS first_receipt,
    MAX(fir.received_date) AS last_receipt
FROM fin_fd_interest_received fir
LEFT JOIN mstr_emp e ON fir.received_by = e.id
WHERE fir.status = 1
GROUP BY fir.received_by
ORDER BY total_interest DESC;
```

### Query 6: FD Interest by Status

```sql
SELECT 
    f.status,
    CASE 
        WHEN f.status = 1 THEN 'Active'
        WHEN f.status = 5 THEN 'Encashed'
        WHEN f.status = 9 THEN 'Cancelled'
        ELSE 'Other'
    END AS status_name,
    COUNT(f.id) AS fd_count,
    SUM(f.fd_amt) AS total_principal,
    SUM(f.cancellation_interest) AS total_interest,
    SUM(f.fd_amt + COALESCE(f.cancellation_interest, 0)) AS total_amount
FROM fin_fddtls f
GROUP BY f.status
ORDER BY f.status;
```

### Query 7: Principal vs Interest Assignment Analysis

```sql
SELECT 
    f.fd_no,
    f.fd_amt AS principal_amount,
    f.cancellation_interest AS interest_amount,
    COALESCE(SUM(fpa.principal_amount), 0) AS principal_assigned,
    COALESCE(SUM(fpa.interest_amount), 0) AS interest_assigned,
    (f.fd_amt - COALESCE(SUM(fpa.principal_amount), 0)) AS principal_pending,
    (f.cancellation_interest - COALESCE(SUM(fpa.interest_amount), 0)) AS interest_pending
FROM fin_fddtls f
LEFT JOIN fin_fd_payment_assignment fpa ON f.id = fpa.fd_id AND fpa.status = 1
WHERE f.status IN (5, 9)
GROUP BY f.id
ORDER BY principal_pending DESC, interest_pending DESC;
```

### Query 8: Interest Variance Analysis

```sql
SELECT 
    f.fd_no,
    f.fd_amt,
    f.matr_amt,
    (f.matr_amt - f.fd_amt) AS expected_interest,
    f.cancellation_interest AS actual_interest,
    ((f.matr_amt - f.fd_amt) - f.cancellation_interest) AS variance,
    ABS((f.matr_amt - f.fd_amt) - f.cancellation_interest) AS abs_variance,
    ROUND((((f.matr_amt - f.fd_amt) - f.cancellation_interest) / (f.matr_amt - f.fd_amt) * 100), 2) AS variance_pct
FROM fin_fddtls f
WHERE f.status IN (5, 9) 
  AND f.cancellation_interest > 0
  AND ABS((f.matr_amt - f.fd_amt) - f.cancellation_interest) > 0
ORDER BY abs_variance DESC;
```

### Query 9: Interest Collection Efficiency

```sql
SELECT 
    DATE_FORMAT(fir.received_date, '%Y-%m') AS month,
    COUNT(fir.id) AS total_receipts,
    SUM(fir.interest_amount) AS total_interest,
    AVG(fir.interest_amount) AS avg_interest,
    MIN(fir.interest_amount) AS min_interest,
    MAX(fir.interest_amount) AS max_interest
FROM fin_fd_interest_received fir
WHERE fir.status = 1
GROUP BY DATE_FORMAT(fir.received_date, '%Y-%m')
ORDER BY month DESC;
```

### Query 10: Pending Interest & Assignments

```sql
SELECT 
    f.fd_no,
    f.fd_amt AS principal,
    f.cancellation_interest AS interest_received,
    (f.fd_amt + f.cancellation_interest) AS total,
    COALESCE(SUM(fpa.total_assigned), 0) AS assigned,
    ((f.fd_amt + f.cancellation_interest) - COALESCE(SUM(fpa.total_assigned), 0)) AS pending
FROM fin_fddtls f
LEFT JOIN fin_fd_payment_assignment fpa ON f.id = fpa.fd_id AND fpa.status = 1
WHERE f.status IN (5, 9)
GROUP BY f.id
HAVING pending > 0
ORDER BY pending DESC;
```

---

## View: vw_fd_interest_summary

```sql
CREATE OR REPLACE VIEW `vw_fd_interest_summary` AS
SELECT 
    f.id,
    f.fd_no,
    f.fd_amt AS principal_amount,
    COALESCE(f.cancellation_interest, 0) AS interest_received,
    (f.fd_amt + COALESCE(f.cancellation_interest, 0)) AS total_amount,
    f.status,
    f.fd_date,
    f.fdexpr_date,
    GROUP_CONCAT(fr.interest_amount) AS interest_amounts,
    MAX(fr.received_date) AS last_interest_date,
    COUNT(fr.id) AS interest_count
FROM fin_fddtls f
LEFT JOIN fin_fd_interest_received fr ON f.id = fr.fd_id
GROUP BY f.id;
```

**Usage**:
```sql
SELECT * FROM vw_fd_interest_summary WHERE status IN (5, 9);
```

---

## Key Relationships

```
fin_fddtls (Parent)
    ├── fin_fd_interest_received (Child)
    │   └── References: fd_id → fin_fddtls.id
    │
    ├── fin_fd_payment_assignment (Child)
    │   └── References: fd_id → fin_fddtls.id
    │
    └── fin_fd_interest_reconciliation (Child)
        └── References: fd_id → fin_fddtls.id
```

---

## Indexes for Performance

Key indexes created:
- `fin_fd_interest_received.idx_fd_id`: Foreign key index
- `fin_fd_interest_received.idx_received_date`: Date range queries
- `fin_fd_interest_received.idx_interest_amount`: Amount aggregations
- `fin_fd_payment_assignment.idx_fd_id`: Foreign key index
- `fin_fd_payment_assignment.idx_payment_date`: Date range queries
- `fin_fd_interest_reconciliation.idx_fd_id`: Foreign key index
- `fin_fd_interest_reconciliation.idx_status`: Status filtering

---

## Data Integrity Checks

### Check 1: Interest >= 0
```sql
SELECT * FROM fin_fd_interest_received WHERE interest_amount < 0;
```

### Check 2: Assignment totals <= FD amount
```sql
SELECT 
    f.id,
    SUM(fpa.total_assigned) AS total_assigned,
    (f.fd_amt + f.cancellation_interest) AS available
FROM fin_fd_payment_assignment fpa
INNER JOIN fin_fddtls f ON fpa.fd_id = f.id
WHERE fpa.status = 1
GROUP BY f.id
HAVING total_assigned > (f.fd_amt + f.cancellation_interest);
```

### Check 3: Orphaned records
```sql
SELECT * FROM fin_fd_interest_received WHERE fd_id NOT IN (SELECT id FROM fin_fddtls);
SELECT * FROM fin_fd_payment_assignment WHERE fd_id NOT IN (SELECT id FROM fin_fddtls);
```

---

## Backup & Recovery

### Backup Commands
```bash
# Backup entire database
mysqldump -u username -p database_name > backup.sql

# Backup specific tables
mysqldump -u username -p database_name fin_fd_interest_received fin_fd_payment_assignment fin_fd_interest_reconciliation > fd_interest_backup.sql
```

### Recovery Commands
```bash
# Restore database
mysql -u username -p database_name < backup.sql
```

---

**Database Reference Complete!**
