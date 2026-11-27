# FD Interest Tracking and Payment Assignment Enhancement

## Overview

This enhancement adds comprehensive interest tracking and payment assignment functionality to the FD (Fixed Deposit) management system. It allows users to:

1. Record interest received during FD cancellation/encashment
2. Match payments against both FD principal and interest amounts
3. Reconcile expected vs actual interest received
4. Generate detailed interest reports

## Features Added

### 1. Interest Recording During Cancellation/Encashment

**Location**: `vwregstfd.php`

#### Changes Made:
- Added **Interest Received** field to cancellation form
- Added **Interest Received** field to encashment form
- Added **Payment Reference** field (for bank cheque/transaction number)
- Added **Total Amount** calculation (Principal + Interest)
- Added visual breakdown of payment components

#### Form Fields:
```
Cancellation Form:
├── FD Principal Amount (Read-only)
├── Interest Received (Required, decimal input)
├── Total Cancellation Amount (Auto-calculated, Read-only)
├── Payment Reference (Optional - Cheque/Bank Ref)
└── Cancellation Reason (Required, textarea)

Encashment Form:
├── FD Principal Amount (Read-only)
├── Interest Received (Required, decimal input)
├── Total Encashment Amount (Auto-calculated, Read-only)
├── Payment Reference (Optional - Cheque/Bank Ref)
└── Encashment Reason (Required, textarea)
```

### 2. Database Enhancement

**File**: `fd_interest_tracking_migration.sql`

#### New Tables Created:

1. **fin_fd_interest_received**
   - Tracks all interest received for each FD
   - Records payment reference and received date
   - Stores who recorded the interest and additional notes

2. **fin_fd_payment_assignment**
   - Records how payments are matched/assigned
   - Splits payment between principal and interest
   - Tracks payment mode and references
   - Links to matched expenses/payment requests

3. **fin_fd_interest_reconciliation**
   - Compares expected vs actual interest
   - Records variance and reconciliation details
   - Maintains audit trail

#### Columns Added to fin_fddtls:
```
- cancellation_interest (DECIMAL): Interest amount received
- interest_received_date (DATETIME): When interest was received
- payment_reference (VARCHAR): Bank/Cheque reference for tracking
```

### 3. Backend Functions

**File**: `fd_interest_functions.php`

#### Key Functions:

1. **recordFDInterest()**
   - Records interest received
   - Updates FD record with interest details
   - Parameters:
     - `fd_id`: FD record ID
     - `interest_amount`: Amount received
     - `payment_reference`: Cheque/Bank reference
     - `received_by`: Employee ID
     - `notes`: Additional notes

2. **assignFDPayment()**
   - Assigns payment to principal and/or interest
   - Validates amounts against available balances
   - Parameters:
     - `fd_id`: FD record ID
     - `principal_amount`: Amount for principal
     - `interest_amount`: Amount for interest
     - `payment_mode`: Bank Transfer, Cheque, Cash, etc.
     - `payment_reference`: Reference number
     - `matched_expense_id`: Optional link to expense
     - `matched_type`: Type of matched document

3. **getFDInterestSummary()**
   - Retrieves complete interest summary for FD
   - Shows principal, interest received, and totals
   - Returns assignment details

4. **getFDInterestReconciliation()**
   - Compares expected vs actual interest
   - Calculates variance
   - Returns reconciliation status

5. **getFDPaymentAssignments()**
   - Retrieves all payment assignments for an FD
   - Shows assignment history and details

6. **generateFDInterestReport()**
   - Generates report for date range
   - Summarizes interest received and assignments

7. **validateFDInterest()**
   - Validates if interest matches expected amount
   - Returns variance status

### 4. UI Enhancements

#### Styling Added:
- Color-coded panels (Green for success operations)
- Enhanced form layout with better spacing
- Read-only fields styling
- Focus indicators for better UX
- Interest breakdown visualization

#### JavaScript Functions:
- `calculateCancellationTotal()`: Auto-calculates total from principal + interest
- `calculateEncashmentTotal()`: Auto-calculates total from principal + interest
- Auto-formatting of decimal inputs to 2 places
- Real-time validation

## Database Setup

### Step 1: Apply Migration
Run the SQL migration script:
```sql
-- From MySQL client or PhpMyAdmin
source /path/to/fd_interest_tracking_migration.sql;
```

Or manually execute the queries in `fd_interest_tracking_migration.sql`

### Step 2: Verify Tables Created
```sql
SHOW TABLES LIKE 'fin_fd_%';

-- Should show:
-- fin_fd_interest_received
-- fin_fd_payment_assignment
-- fin_fd_interest_reconciliation
-- fin_fddtls (updated with new columns)
```

## Usage Examples

### Example 1: Recording Interest on Cancellation

User fills the cancellation form:
```
Principal Amount: ₹100,000.00
Interest Received: ₹5,000.00
Total Amount: ₹105,000.00
Payment Ref: CHQ-2026-001234
Reason: Early maturity due to project completion
```

System records:
- Interest of ₹5,000 in `fin_fd_interest_received`
- Updates FD status to cancelled
- Sends notification with principal + interest breakdown

### Example 2: Assigning Payment

To assign a payment against an FD:
```php
require_once 'fd_interest_functions.php';

$result = assignFDPayment(
    $con,
    $fd_id = 5,
    $principal_amount = 100000,
    $interest_amount = 5000,
    $payment_mode = 'Bank Transfer',
    $payment_reference = 'TXN-2026-99999',
    $assigned_by = 43
);

// Returns:
// {
//   "status": "success",
//   "message": "Payment assignment recorded successfully",
//   "assignment_id": 12,
//   "details": {
//     "principal_assigned": 100000,
//     "interest_assigned": 5000,
//     "total_assigned": 105000
//   }
// }
```

### Example 3: Reconciliation Check

```php
require_once 'fd_interest_functions.php';

$reconciliation = validateFDInterest($con, $fd_id = 5);

// Returns:
// {
//   "fd_no": "FD-001",
//   "fd_amt": 100000,
//   "matr_amt": 105000,
//   "expected_interest": 5000,
//   "actual_interest": 5000,
//   "variance": 0,
//   "variance_status": "Matched"
// }
```

## Integration with Payment Module

The FD interest system integrates with the payment assignment process:

1. **Payment Creation**: When creating a payment request, users can select to use FD proceeds
2. **Interest Split**: System automatically suggests principal vs interest split based on amounts
3. **Matching**: Payments are matched to FD records for reconciliation
4. **Reporting**: All FD-linked payments are tracked and reported

## Reports Available

### 1. FD Interest Summary Report
- Lists all FDs with interest received
- Shows principal, interest, and totals
- Displays reconciliation status

### 2. Payment Assignment Report
- Shows how payments are allocated to principal/interest
- Tracks payment references and dates
- Links to matched documents

### 3. Interest Variance Report
- Identifies differences between expected and actual interest
- Shows reason for variances
- Useful for audit trail

### 4. Date Range Report
- Generates interest report for specific period
- Useful for quarterly/annual reporting

## Validation Rules

### Interest Recording:
- Interest amount must be ≥ 0
- Cannot record negative interest
- Payment reference is optional but recommended
- Reason is mandatory

### Payment Assignment:
- Principal amount cannot exceed FD amount
- Interest amount cannot exceed recorded interest
- Total assigned must be > 0
- Both principal and interest together cannot exceed total FD + interest

### Reconciliation:
- Expected interest = Maturity Amount - Principal
- Actual interest = Recorded interest amount
- Variance = Expected - Actual
- Status: Matched (0 variance), Less Received, More Received

## API Endpoints (if creating REST API)

```
POST /api/fd/interest/record
{
  "fd_id": 5,
  "interest_amount": 5000,
  "payment_reference": "CHQ-001",
  "received_by": 43,
  "notes": "Interest on maturity"
}

POST /api/fd/payment/assign
{
  "fd_id": 5,
  "principal_amount": 100000,
  "interest_amount": 5000,
  "payment_mode": "Bank Transfer",
  "payment_reference": "TXN-001"
}

GET /api/fd/5/interest-summary
GET /api/fd/5/assignments
GET /api/fd/5/reconciliation
GET /api/fd/interest-report?from_date=2026-01-01&to_date=2026-12-31
```

## Security Considerations

1. **Access Control**: Only authorized users (e.g., ID 43) can record/assign interest
2. **Input Validation**: All inputs are validated and escaped
3. **Audit Trail**: All changes logged with user ID and timestamp
4. **Concurrency**: Database locks prevent simultaneous updates
5. **Data Integrity**: Foreign keys ensure referential integrity

## Troubleshooting

### Issue: Tables not found after migration
- Solution: Verify SQL script executed successfully
- Check database user has CREATE TABLE privileges
- Review MySQL error logs

### Issue: Interest not updating in notifications
- Solution: Verify `sendWfnotification()` function exists
- Check notification configuration
- Verify employee records exist

### Issue: Payment assignment fails
- Solution: Verify amounts don't exceed available balances
- Check FD record status (should be 5 for encashed)
- Verify employee ID exists

## Future Enhancements

1. **Multi-interest Recording**: Support recording interest in multiple tranches
2. **TDS Calculation**: Auto-calculate TDS on interest
3. **Integration with GL**: Auto GL entries for interest
4. **Mobile App**: Mobile interface for interest recording
5. **Email Alerts**: Automatic alerts for interest discrepancies
6. **Batch Processing**: Bulk interest recording for multiple FDs

## Support & Documentation

For additional help:
1. Review function comments in `fd_interest_functions.php`
2. Check SQL migration comments
3. Test with sample data first
4. Review notification logs for errors

## Version Information

- **Version**: 1.0
- **Created**: 2026-06-24
- **Compatibility**: PHP 7.0+, MySQL 5.6+
- **Dependencies**: 
  - fin_fddtls table
  - mstr_emp table
  - securityfunctions class
  - workflownotif functions
