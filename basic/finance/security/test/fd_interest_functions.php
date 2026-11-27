<?php
/**
 * FD Interest Tracking and Payment Assignment Functions
 * 
 * This file contains functions for:
 * - Recording interest received during FD cancellation/encashment
 * - Matching payments against FD principal and interest
 * - Reconciling expected vs actual interest
 * - Generating FD interest reports
 */

/**
 * Record FD Interest Received
 * 
 * @param mysqli $con Database connection
 * @param int $fd_id FD record ID
 * @param float $interest_amount Interest amount received
 * @param string $payment_reference Payment/Cheque reference
 * @param int $received_by Employee ID
 * @param string $notes Additional notes
 * @return array Result array with status and message
 */
function recordFDInterest($con, $fd_id, $interest_amount, $payment_reference = '', $received_by = 0, $notes = '') {
    try {
        // Validate inputs
        if (empty($fd_id) || !is_numeric($fd_id)) {
            return array('status' => 'error', 'message' => 'Invalid FD ID');
        }
        
        if ($interest_amount < 0 || !is_numeric($interest_amount)) {
            return array('status' => 'error', 'message' => 'Invalid interest amount');
        }

        // Check if FD exists
        $fd_check = mysqli_query($con, "SELECT id FROM fin_fddtls WHERE id = '$fd_id'");
        if (mysqli_num_rows($fd_check) == 0) {
            return array('status' => 'error', 'message' => 'FD record not found');
        }

        // Escape strings
        $payment_reference = mysqli_real_escape_string($con, $payment_reference);
        $notes = mysqli_real_escape_string($con, $notes);

        // Insert interest record
        $insert_query = "INSERT INTO fin_fd_interest_received 
                        (fd_id, interest_amount, payment_reference, received_date, received_by, notes, status)
                        VALUES 
                        ('$fd_id', '$interest_amount', '$payment_reference', CURDATE(), '$received_by', '$notes', 1)";
        
        if (mysqli_query($con, $insert_query)) {
            $interest_id = mysqli_insert_id($con);
            
            // Update FD details
            $update_query = "UPDATE fin_fddtls 
                           SET cancellation_interest = cancellation_interest + '$interest_amount',
                               interest_received_date = NOW(),
                               payment_reference = '$payment_reference'
                           WHERE id = '$fd_id'";
            mysqli_query($con, $update_query);
            
            return array(
                'status' => 'success',
                'message' => 'Interest recorded successfully',
                'interest_id' => $interest_id
            );
        } else {
            return array('status' => 'error', 'message' => 'Failed to record interest: ' . mysqli_error($con));
        }
    } catch (Exception $e) {
        return array('status' => 'error', 'message' => 'Exception: ' . $e->getMessage());
    }
}

/**
 * Assign FD Payment (Match against Principal and Interest)
 * 
 * @param mysqli $con Database connection
 * @param int $fd_id FD record ID
 * @param float $principal_amount Amount to assign to principal
 * @param float $interest_amount Amount to assign to interest
 * @param string $payment_mode Payment mode (Bank Transfer, Cheque, etc.)
 * @param string $payment_reference Payment reference
 * @param int $assigned_by Employee ID
 * @param int $matched_expense_id Expense/Payment request ID if matching
 * @param string $matched_type Type of document matched
 * @return array Result array
 */
function assignFDPayment($con, $fd_id, $principal_amount, $interest_amount, $payment_mode = '', $payment_reference = '', $assigned_by = 0, $matched_expense_id = 0, $matched_type = '') {
    try {
        // Validate inputs
        if (empty($fd_id) || !is_numeric($fd_id)) {
            return array('status' => 'error', 'message' => 'Invalid FD ID');
        }
        
        if ($principal_amount < 0 || $interest_amount < 0) {
            return array('status' => 'error', 'message' => 'Invalid amounts. Amounts must be positive.');
        }

        $total_assigned = $principal_amount + $interest_amount;
        if ($total_assigned <= 0) {
            return array('status' => 'error', 'message' => 'Total assigned amount must be greater than 0');
        }

        // Check FD exists and get details
        $fd_query = mysqli_query($con, "SELECT fd_amt, cancellation_interest FROM fin_fddtls WHERE id = '$fd_id'");
        if (mysqli_num_rows($fd_query) == 0) {
            return array('status' => 'error', 'message' => 'FD record not found');
        }
        
        $fd_data = mysqli_fetch_assoc($fd_query);
        
        // Validate assignment amounts
        if ($principal_amount > $fd_data['fd_amt']) {
            return array('status' => 'error', 'message' => 'Principal assignment exceeds FD amount');
        }
        
        if ($interest_amount > $fd_data['cancellation_interest']) {
            return array('status' => 'error', 'message' => 'Interest assignment exceeds received interest');
        }

        // Escape strings
        $payment_mode = mysqli_real_escape_string($con, $payment_mode);
        $payment_reference = mysqli_real_escape_string($con, $payment_reference);
        $matched_type = mysqli_real_escape_string($con, $matched_type);

        // Determine assignment type
        $assignment_type = 'Combined';
        if ($principal_amount > 0 && $interest_amount == 0) {
            $assignment_type = 'Principal';
        } elseif ($principal_amount == 0 && $interest_amount > 0) {
            $assignment_type = 'Interest';
        }

        // Insert assignment record
        $insert_query = "INSERT INTO fin_fd_payment_assignment 
                        (fd_id, assignment_type, principal_amount, interest_amount, total_assigned, 
                         payment_mode, payment_reference, payment_date, matched_to_expense, 
                         matched_type, assigned_by, status)
                        VALUES 
                        ('$fd_id', '$assignment_type', '$principal_amount', '$interest_amount', '$total_assigned',
                         '$payment_mode', '$payment_reference', CURDATE(), '$matched_expense_id', 
                         '$matched_type', '$assigned_by', 1)";
        
        if (mysqli_query($con, $insert_query)) {
            $assignment_id = mysqli_insert_id($con);
            return array(
                'status' => 'success',
                'message' => 'Payment assignment recorded successfully',
                'assignment_id' => $assignment_id,
                'details' => array(
                    'principal_assigned' => $principal_amount,
                    'interest_assigned' => $interest_amount,
                    'total_assigned' => $total_assigned
                )
            );
        } else {
            return array('status' => 'error', 'message' => 'Failed to assign payment: ' . mysqli_error($con));
        }
    } catch (Exception $e) {
        return array('status' => 'error', 'message' => 'Exception: ' . $e->getMessage());
    }
}

/**
 * Get FD Interest Summary
 * 
 * @param mysqli $con Database connection
 * @param int $fd_id FD record ID
 * @return array FD interest details
 */
function getFDInterestSummary($con, $fd_id) {
    try {
        $fd_id = mysqli_real_escape_string($con, $fd_id);
        
        $query = "SELECT 
                    f.id,
                    f.fd_no,
                    f.fd_amt AS principal,
                    COALESCE(f.cancellation_interest, 0) AS interest_received,
                    (f.fd_amt + COALESCE(f.cancellation_interest, 0)) AS total_amount,
                    f.status,
                    f.fd_date,
                    f.fdexpr_date,
                    f.matr_amt,
                    COALESCE((SELECT SUM(principal_amount) FROM fin_fd_payment_assignment WHERE fd_id = f.id AND status = 1), 0) AS principal_assigned,
                    COALESCE((SELECT SUM(interest_amount) FROM fin_fd_payment_assignment WHERE fd_id = f.id AND status = 1), 0) AS interest_assigned,
                    COALESCE((SELECT SUM(total_assigned) FROM fin_fd_payment_assignment WHERE fd_id = f.id AND status = 1), 0) AS total_assigned
                FROM fin_fddtls f
                WHERE f.id = '$fd_id'";
        
        $result = mysqli_query($con, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        }
        return array('status' => 'error', 'message' => 'FD record not found');
    } catch (Exception $e) {
        return array('status' => 'error', 'message' => 'Exception: ' . $e->getMessage());
    }
}

/**
 * Get Interest Reconciliation Details
 * 
 * @param mysqli $con Database connection
 * @param int $fd_id FD record ID
 * @return array Reconciliation details
 */
function getFDInterestReconciliation($con, $fd_id) {
    try {
        $fd_id = mysqli_real_escape_string($con, $fd_id);
        
        $query = "SELECT 
                    f.id,
                    f.fd_no,
                    f.fd_amt AS principal,
                    f.matr_amt AS maturity_amount,
                    (f.matr_amt - f.fd_amt) AS calculated_interest,
                    COALESCE(f.cancellation_interest, 0) AS actual_interest,
                    ((f.matr_amt - f.fd_amt) - COALESCE(f.cancellation_interest, 0)) AS interest_variance,
                    f.status,
                    COUNT(fr.id) AS total_interest_records,
                    MAX(fr.received_date) AS last_interest_date
                FROM fin_fddtls f
                LEFT JOIN fin_fd_interest_received fr ON f.id = fr.fd_id
                WHERE f.id = '$fd_id'
                GROUP BY f.id";
        
        $result = mysqli_query($con, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        }
        return array('status' => 'error', 'message' => 'FD record not found');
    } catch (Exception $e) {
        return array('status' => 'error', 'message' => 'Exception: ' . $e->getMessage());
    }
}

/**
 * Get Payment Assignments for FD
 * 
 * @param mysqli $con Database connection
 * @param int $fd_id FD record ID
 * @return array Array of payment assignments
 */
function getFDPaymentAssignments($con, $fd_id) {
    try {
        $fd_id = mysqli_real_escape_string($con, $fd_id);
        
        $query = "SELECT 
                    pa.id,
                    pa.assignment_type,
                    pa.principal_amount,
                    pa.interest_amount,
                    pa.total_assigned,
                    pa.payment_mode,
                    pa.payment_reference,
                    pa.payment_date,
                    pa.matched_type,
                    pa.status,
                    pa.created_on,
                    emp.fullname AS assigned_by_name
                FROM fin_fd_payment_assignment pa
                LEFT JOIN mstr_emp emp ON pa.assigned_by = emp.id
                WHERE pa.fd_id = '$fd_id'
                ORDER BY pa.created_on DESC";
        
        $result = mysqli_query($con, $query);
        $assignments = array();
        
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $assignments[] = $row;
            }
        }
        
        return $assignments;
    } catch (Exception $e) {
        return array('error' => $e->getMessage());
    }
}

/**
 * Generate FD Interest Report
 * 
 * @param mysqli $con Database connection
 * @param string $from_date Start date (YYYY-MM-DD)
 * @param string $to_date End date (YYYY-MM-DD)
 * @return array Report data
 */
function generateFDInterestReport($con, $from_date, $to_date) {
    try {
        $from_date = mysqli_real_escape_string($con, $from_date);
        $to_date = mysqli_real_escape_string($con, $to_date);
        
        $query = "SELECT 
                    f.fd_no,
                    f.fd_amt,
                    f.matr_amt,
                    (f.matr_amt - f.fd_amt) AS expected_interest,
                    COALESCE(f.cancellation_interest, 0) AS actual_interest,
                    f.status,
                    f.fd_date,
                    f.fdexpr_date,
                    COUNT(fr.id) AS interest_records,
                    SUM(pa.total_assigned) AS total_assigned,
                    f.created_on
                FROM fin_fddtls f
                LEFT JOIN fin_fd_interest_received fr ON f.id = fr.fd_id
                LEFT JOIN fin_fd_payment_assignment pa ON f.id = pa.fd_id AND pa.status = 1
                WHERE f.interest_received_date BETWEEN '$from_date' AND '$to_date'
                   OR (f.created_on BETWEEN '$from_date' AND '$to_date' AND f.cancellation_interest > 0)
                GROUP BY f.id
                ORDER BY f.created_on DESC";
        
        $result = mysqli_query($con, $query);
        $report = array();
        
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $report[] = $row;
            }
        }
        
        return $report;
    } catch (Exception $e) {
        return array('error' => $e->getMessage());
    }
}

/**
 * Validate Interest Amount
 * Checks if interest received matches expected interest
 * 
 * @param mysqli $con Database connection
 * @param int $fd_id FD record ID
 * @return array Validation result
 */
function validateFDInterest($con, $fd_id) {
    try {
        $fd_id = mysqli_real_escape_string($con, $fd_id);
        
        $query = "SELECT 
                    f.fd_no,
                    f.fd_amt,
                    f.matr_amt,
                    (f.matr_amt - f.fd_amt) AS expected_interest,
                    COALESCE(f.cancellation_interest, 0) AS actual_interest,
                    ((f.matr_amt - f.fd_amt) - COALESCE(f.cancellation_interest, 0)) AS variance,
                    CASE 
                        WHEN COALESCE(f.cancellation_interest, 0) = (f.matr_amt - f.fd_amt) THEN 'Matched'
                        WHEN COALESCE(f.cancellation_interest, 0) < (f.matr_amt - f.fd_amt) THEN 'Less Received'
                        ELSE 'More Received'
                    END AS variance_status
                FROM fin_fddtls f
                WHERE f.id = '$fd_id'";
        
        $result = mysqli_query($con, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        }
        return array('error' => 'FD record not found');
    } catch (Exception $e) {
        return array('error' => $e->getMessage());
    }
}

?>
