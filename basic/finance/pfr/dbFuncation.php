<?php
ob_start();
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
date_default_timezone_set("Asia/Kolkata");
//======================================================================================
# Module Name: Finance Module
# Page Name: dbFunctions.php
# About Page: This page is used for DB  Functions.
# Creation By: Sreedhar Panigrahi
# Creation Date: 16-08-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 16-08-2023
# Linked Page(s): pfrrport.php
# Database Tables: fin_all_pay_request, fin_payment_request,fin_payment_request_other, etc
//======================================================================================
//==========enc==========
$enc_ciphering = "AES-128-CTR";
$enc_options = 0;
$enc_iv = '36807291011121';
$enc_key = "qTRyshkFighvZodks";
//==========enc==========

class dbFuncation
{
    public $mysqli;
    public function __construct($con)
    {
        $this->mysqli = $con;
    }

    // Select Records from database
    public function  getRecordsfromDatabase($fields = '', $join = '', $where = '')
    {
        if ($where != '') $where = "$where";
        if ($join != '') $join = "$join";
        if ($fields != '') {
            $fields = " $fields ";
        } else {
            $fields = "a.pay_request_id,a.payreq_dt,a.organisation_id,a.payreq_amt,a.payreq_by_id,a.pr_num,b.prjid,b.subprj_id,b.pfr_comp_time,b.res_person,b.id as otherid,b.othrhead,b.prtclr,b.attachments";
        }
        $recordSet = $this->mysqli->query("SELECT $fields  FROM fin_all_pay_request a LEFT JOIN fin_payment_request_others b ON (b.payreq_id = a.pay_request_id) $join WHERE a.payreq_status='1' AND a.request_for='Others' $where");
        if (!$recordSet) return "Record Set Error";
        else return $recordSet;
    }
    public function FatchData($table, $where)
    {
        $data = $this->mysqli->query("SELECT * FROM $table WHERE $where");
        if (!$data) return "Record Set Error";
        else return $data;
    }
    public function ShowNamefromid($fieldname, $table, $where)
    {
        $qry = "SELECT $fieldname FROM $table WHERE $where";
        $result = $this->mysqli->query($qry);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $fieldnameValue = $row[$fieldname];
            $result->free(); // Free the result set
            return $fieldnameValue;
        }
        return false;
    }

    public function getFullName($table, $where)
    {
        $values = $this->ShowNamefromid('fullname', $table, $where);
        return $values;
    }



    public function Update_status($pfr_id, $approve_culumn, $main_table, $history_table, $cust_status, $stage_no, $sessionid, $msg, $remarks)
    {
        $entry_date = date('Y-m-d H:i:s');

        if ($main_table != "" && $approve_culumn != "") {
            if ($cust_status == 1 || $cust_status == 2) {
                $statusvalue = $cust_status;
            } else if ($cust_status == 6) {
                $statusvalue = $cust_status;
            }
            $querydt = "UPDATE `$main_table` SET `$approve_culumn`='$statusvalue',`current_aprvl_stage`='$stage_no' WHERE id = " . $pfr_id . "";
            $result = $this->mysqli->query($querydt);
            if ($result) {
                $query1 = "INSERT INTO `$history_table` (`pfr_id`,`message`,`created_at`,`created_by`,`remarks`,`stage_no`,`act_status`)VALUES('$pfr_id', '$msg', '$entry_date',  '$sessionid', '$remarks', '$stage_no','$cust_status')";
                $result1 = $this->mysqli->query($query1);
                if ($result1) {
                    return 1;
                } else {
                    return 2;
                }
            }
        }
    }
    public function allcount($table, $where)
    {
        $query = $this->mysqli->query("SELECT COUNT(id) as count FROM $table WHERE $where");

        if ($query) {
            $result = $query->fetch_assoc(); // Fetch the row as an associative array
            $count = $result['count']; // Access the count value from the associative array
            return $count;
        } else {
            return false;
        }
    }

    public function AmountInWords($amount)
    {
        $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
        // Check if there is any number after decimal
        $amt_hundred = null;
        $count_length = strlen($num);
        $x = 0;
        $string = array();
        $change_words = array(
            0 => '', 1 => 'One', 2 => 'Two',
            3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
            7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
            10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
            13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
            16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
            19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
            40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
            70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
        );
        $here_digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
        while ($x < $count_length) {
            $get_divider = ($x == 2) ? 10 : 100;
            $amount = floor($num % $get_divider);
            $num = floor($num / $get_divider);
            $x += $get_divider == 10 ? 1 : 2;
            if ($amount) {
                $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;
                $amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;
                $string[] = ($amount < 21) ? $change_words[$amount] . ' ' . $here_digits[$counter] . $add_plural . ' 
         ' . $amt_hundred : $change_words[floor($amount / 10) * 10] . ' ' . $change_words[$amount % 10] . ' 
        ' . $here_digits[$counter] . $add_plural . ' ' . $amt_hundred;
            } else $string[] = null;
        }
        $implode_to_Rupees = implode('', array_reverse($string));
        $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 
    " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';
        return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;
    }

    public function formatIndianCurrencySP($amount, $style)
	{
		$amount = number_format($amount, 2, '.', '');

		// Split into the whole number and decimal parts
		$parts = explode('.', $amount);
		$wholeNumber = $parts[0];
		$decimalPart = isset($parts[1]) ? '.' . $parts[1] : '';

		// Format the digits according to Indian grouping system
		$lastThreeDigits = substr($wholeNumber, -3);
		$remainingDigits = substr($wholeNumber, 0, -3);

		if ($remainingDigits != '') {
			$remainingDigits = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remainingDigits);
			$formattedAmount = $remainingDigits . ',' . $lastThreeDigits;
		} else {
			$formattedAmount = $lastThreeDigits;
		}
		if ($style == '1') {
			return '₹ ' . $formattedAmount . $decimalPart;
		} else {
			return 'sree';
		}
	}
}

