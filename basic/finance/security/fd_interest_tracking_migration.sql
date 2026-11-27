-- =====================================================
-- FD Interest Tracking System Migration
-- Tables for tracking interest received during FD cancellation/encashment
-- =====================================================

-- Add interest tracking column to fin_fddtls if not exists
ALTER TABLE `fin_fddtls` ADD COLUMN `cancellation_interest` DECIMAL(15,2) DEFAULT 0 COMMENT 'Interest received during cancellation/encashment';
ALTER TABLE `fin_fddtls` ADD COLUMN `interest_received_date` DATETIME DEFAULT NULL COMMENT 'Date interest was received';
ALTER TABLE `fin_fddtls` ADD COLUMN `payment_reference` VARCHAR(255) DEFAULT NULL COMMENT 'Bank reference or cheque number for payment';

-- Create table for tracking interest received
CREATE TABLE IF NOT EXISTS `fin_fd_interest_received` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Track interest amounts received during FD cancellation/encashment';

-- Create table for FD payment assignment/matching
CREATE TABLE IF NOT EXISTS `fin_fd_payment_assignment` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Track payment assignment against FD principal and interest';

-- Create table for FD interest reconciliation
CREATE TABLE IF NOT EXISTS `fin_fd_interest_reconciliation` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Track FD interest reconciliation between expected and received amounts';

-- Create view for FD summary with interest details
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
FROM 
    fin_fddtls f
LEFT JOIN 
    fin_fd_interest_received fr ON f.id = fr.fd_id
GROUP BY 
    f.id, f.fd_no, f.fd_amt, f.cancellation_interest, f.status, f.fd_date, f.fdexpr_date;

-- Grant permissions (adjust user as needed)
-- GRANT ALL PRIVILEGES ON `erp`.`fin_fd_interest_received` TO 'erp_user'@'localhost';
-- GRANT ALL PRIVILEGES ON `erp`.`fin_fd_payment_assignment` TO 'erp_user'@'localhost';
-- GRANT ALL PRIVILEGES ON `erp`.`fin_fd_interest_reconciliation` TO 'erp_user'@'localhost';

-- =====================================================
-- Insert sample procedures for interest tracking (optional)
-- =====================================================

-- Procedure to record interest received
DELIMITER //

CREATE PROCEDURE IF NOT EXISTS `sp_record_fd_interest` (
    IN p_fd_id INT,
    IN p_interest_amount DECIMAL(15,2),
    IN p_payment_reference VARCHAR(255),
    IN p_received_by INT,
    IN p_notes TEXT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SELECT 'ERROR: Failed to record interest' AS result;
    END;

    START TRANSACTION;
    
    -- Insert interest record
    INSERT INTO fin_fd_interest_received 
    (fd_id, interest_amount, payment_reference, received_date, received_by, notes)
    VALUES 
    (p_fd_id, p_interest_amount, p_payment_reference, CURDATE(), p_received_by, p_notes);
    
    -- Update FD details table
    UPDATE fin_fddtls 
    SET cancellation_interest = p_interest_amount,
        interest_received_date = NOW(),
        payment_reference = p_payment_reference
    WHERE id = p_fd_id;
    
    COMMIT;
    SELECT 'SUCCESS: Interest recorded successfully' AS result;
END //

DELIMITER ;

-- =====================================================
-- End of Migration Script
-- =====================================================
