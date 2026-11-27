<?php
/**
 * FD Interest Tracking System - Database Setup Helper
 * 
 * This file helps set up the necessary database tables and columns
 * for the FD Interest Tracking functionality.
 * 
 * Usage: Access this file in browser or run from command line:
 * php fd_interest_setup.php
 */

// Database configuration - adjust as needed
require_once '../../config.php';

// Function to check if column exists
function columnExists($con, $table, $column) {
    $result = mysqli_query($con, "SHOW COLUMNS FROM `$table` LIKE '$column'");
    return mysqli_num_rows($result) > 0;
}

// Function to check if table exists
function tableExists($con, $table) {
    $result = mysqli_query($con, "SHOW TABLES LIKE '$table'");
    return mysqli_num_rows($result) > 0;
}

// Function to execute SQL safely
function executeSql($con, $sql, $description) {
    echo "Executing: $description...<br>";
    if (mysqli_query($con, $sql)) {
        echo "<span style='color: green;'>✓ $description - SUCCESS</span><br><br>";
        return true;
    } else {
        echo "<span style='color: red;'>✗ $description - FAILED: " . mysqli_error($con) . "</span><br><br>";
        return false;
    }
}

// Start setup process
echo "<h2>FD Interest Tracking System - Database Setup</h2>";
echo "<hr>";

$total_steps = 0;
$completed_steps = 0;

// Step 1: Add columns to fin_fddtls if they don't exist
echo "<h3>Step 1: Adding columns to fin_fddtls table</h3>";
if (tableExists($con, 'fin_fddtls')) {
    $total_steps++;
    
    if (!columnExists($con, 'fin_fddtls', 'cancellation_interest')) {
        if (executeSql($con, 
            "ALTER TABLE `fin_fddtls` ADD COLUMN `cancellation_interest` DECIMAL(15,2) DEFAULT 0 COMMENT 'Interest received during cancellation/encashment'",
            "Add cancellation_interest column")) {
            $completed_steps++;
        }
    } else {
        echo "Column 'cancellation_interest' already exists<br><br>";
        $completed_steps++;
    }
    
    if (!columnExists($con, 'fin_fddtls', 'interest_received_date')) {
        if (executeSql($con,
            "ALTER TABLE `fin_fddtls` ADD COLUMN `interest_received_date` DATETIME DEFAULT NULL COMMENT 'Date interest was received'",
            "Add interest_received_date column")) {
            $completed_steps++;
        }
    } else {
        echo "Column 'interest_received_date' already exists<br><br>";
        $completed_steps++;
    }
    
    if (!columnExists($con, 'fin_fddtls', 'payment_reference')) {
        if (executeSql($con,
            "ALTER TABLE `fin_fddtls` ADD COLUMN `payment_reference` VARCHAR(255) DEFAULT NULL COMMENT 'Bank reference or cheque number for payment'",
            "Add payment_reference column")) {
            $completed_steps++;
        }
    } else {
        echo "Column 'payment_reference' already exists<br><br>";
        $completed_steps++;
    }
    $total_steps += 2;
} else {
    echo "<span style='color: red;'>✗ Table fin_fddtls does not exist</span><br>";
}

// Step 2: Create fin_fd_interest_received table
echo "<h3>Step 2: Creating fin_fd_interest_received table</h3>";
$total_steps++;
if (!tableExists($con, 'fin_fd_interest_received')) {
    $sql = "CREATE TABLE IF NOT EXISTS `fin_fd_interest_received` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `fd_id` INT NOT NULL COMMENT 'Reference to fin_fddtls.id',
      `interest_amount` DECIMAL(15,2) NOT NULL DEFAULT 0 COMMENT 'Interest amount received',
      `payment_reference` VARCHAR(255) COMMENT 'Bank reference/Cheque number',
      `received_date` DATE NOT NULL COMMENT 'Date interest was received',
      `received_by` INT COMMENT 'Employee ID who recorded the interest',
      `created_on` DATETIME DEFAULT CURRENT_TIMESTAMP,
      `updated_on` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      `notes` TEXT COMMENT 'Additional notes',
      `status` TINYINT DEFAULT 1 COMMENT '1=Active, 0=Inactive',
      FOREIGN KEY (`fd_id`) REFERENCES `fin_fddtls`(`id`) ON DELETE CASCADE,
      FOREIGN KEY (`received_by`) REFERENCES `mstr_emp`(`id`) ON DELETE SET NULL,
      INDEX `idx_fd_id` (`fd_id`),
      INDEX `idx_received_date` (`received_date`),
      INDEX `idx_interest_amount` (`interest_amount`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Track interest amounts received during FD cancellation/encashment'";
    
    if (executeSql($con, $sql, "Create fin_fd_interest_received table")) {
        $completed_steps++;
    }
} else {
    echo "Table 'fin_fd_interest_received' already exists<br><br>";
    $completed_steps++;
}

// Step 3: Create fin_fd_payment_assignment table
echo "<h3>Step 3: Creating fin_fd_payment_assignment table</h3>";
$total_steps++;
if (!tableExists($con, 'fin_fd_payment_assignment')) {
    $sql = "CREATE TABLE IF NOT EXISTS `fin_fd_payment_assignment` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `fd_id` INT NOT NULL COMMENT 'Reference to fin_fddtls.id',
      `assignment_type` VARCHAR(50) COMMENT 'Type: Principal, Interest, Combined',
      `principal_amount` DECIMAL(15,2) DEFAULT 0 COMMENT 'Amount assigned to principal',
      `interest_amount` DECIMAL(15,2) DEFAULT 0 COMMENT 'Amount assigned to interest',
      `total_assigned` DECIMAL(15,2) DEFAULT 0 COMMENT 'Total amount assigned',
      `payment_mode` VARCHAR(100) COMMENT 'Payment mode: Bank Transfer, Cheque, Cash, etc.',
      `payment_reference` VARCHAR(255) COMMENT 'Payment reference/Cheque number',
      `payment_date` DATE,
      `matched_to_expense` INT COMMENT 'Reference to expense/payment request if matched',
      `matched_type` VARCHAR(100) COMMENT 'Type of document matched: Expense, Payment Request, etc.',
      `assigned_by` INT COMMENT 'Employee ID who made the assignment',
      `created_on` DATETIME DEFAULT CURRENT_TIMESTAMP,
      `updated_on` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      `remarks` TEXT,
      `status` TINYINT DEFAULT 1 COMMENT '1=Active, 0=Cancelled',
      FOREIGN KEY (`fd_id`) REFERENCES `fin_fddtls`(`id`) ON DELETE CASCADE,
      FOREIGN KEY (`assigned_by`) REFERENCES `mstr_emp`(`id`) ON DELETE SET NULL,
      INDEX `idx_fd_id` (`fd_id`),
      INDEX `idx_payment_date` (`payment_date`),
      INDEX `idx_assignment_type` (`assignment_type`),
      INDEX `idx_matched_reference` (`matched_to_expense`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Track payment assignment against FD principal and interest'";
    
    if (executeSql($con, $sql, "Create fin_fd_payment_assignment table")) {
        $completed_steps++;
    }
} else {
    echo "Table 'fin_fd_payment_assignment' already exists<br><br>";
    $completed_steps++;
}

// Step 4: Create fin_fd_interest_reconciliation table
echo "<h3>Step 4: Creating fin_fd_interest_reconciliation table</h3>";
$total_steps++;
if (!tableExists($con, 'fin_fd_interest_reconciliation')) {
    $sql = "CREATE TABLE IF NOT EXISTS `fin_fd_interest_reconciliation` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `fd_id` INT NOT NULL COMMENT 'Reference to fin_fddtls.id',
      `expected_interest` DECIMAL(15,2) COMMENT 'Interest calculated/expected from maturity amount',
      `actual_interest_received` DECIMAL(15,2) DEFAULT 0 COMMENT 'Actual interest received',
      `difference` DECIMAL(15,2) COMMENT 'Difference between expected and actual',
      `variance_reason` TEXT COMMENT 'Reason for variance if any',
      `reconciliation_date` DATE,
      `reconciled_by` INT COMMENT 'Employee ID who performed reconciliation',
      `created_on` DATETIME DEFAULT CURRENT_TIMESTAMP,
      `updated_on` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      `status` VARCHAR(50) DEFAULT 'Pending' COMMENT 'Status: Pending, Reconciled, Variance',
      FOREIGN KEY (`fd_id`) REFERENCES `fin_fddtls`(`id`) ON DELETE CASCADE,
      FOREIGN KEY (`reconciled_by`) REFERENCES `mstr_emp`(`id`) ON DELETE SET NULL,
      INDEX `idx_fd_id` (`fd_id`),
      INDEX `idx_reconciliation_date` (`reconciliation_date`),
      INDEX `idx_status` (`status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Track FD interest reconciliation between expected and received amounts'";
    
    if (executeSql($con, $sql, "Create fin_fd_interest_reconciliation table")) {
        $completed_steps++;
    }
} else {
    echo "Table 'fin_fd_interest_reconciliation' already exists<br><br>";
    $completed_steps++;
}

// Final summary
echo "<hr>";
echo "<h3>Setup Summary</h3>";
echo "Completed: $completed_steps / $total_steps steps<br>";

if ($completed_steps == $total_steps) {
    echo "<span style='color: green; font-weight: bold;'>✓ All setup steps completed successfully!</span><br>";
    echo "You can now use the FD Interest Tracking functionality.<br>";
    echo "<br><a href='vwregstfd.php?id=1'>Test with a sample FD record</a>";
} else {
    echo "<span style='color: orange;'>⚠ Some steps were skipped or failed.</span><br>";
    echo "Please check the errors above.<br>";
}

echo "<hr>";
echo "<p><small>Setup completed at: " . date('Y-m-d H:i:s') . "</small></p>";
?>
