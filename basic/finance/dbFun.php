<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: dbFunctions.php
# About Page: This page is used for DB and Ledger Functions.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2021-10-12
# Modification By: Sandeep Kumar Jena
# Modification Date: 2022-01-12
# Linked Page(s): credit_note_list.php, util.php, util2.php, etc
# Database Tables: credit_notes, credit_notes_items, etc
//======================================================================================

ob_start();
//require_once 'encryptfile.php'; 
//error_reporting(E_ALL);
//ini_set('display_errors', 1);	//Do not show error messages if set to 0
error_reporting(0); //Supress error messages
date_default_timezone_set("Asia/Kolkata");

//==========enc==========
$enc_ciphering = "AES-128-CTR";
$enc_options = 0;
$enc_iv = '36807291011121';
$enc_key = "qTRyshkFighvZodks";
//==========enc==========

class Dbfun
{
    public $mysqli;
    public function __construct($con)
    {
        //=======local========
        // $localhost = 'localhost';
        // $root = 'root';
        // $password = '';
        // $dbname = 'erp';			
        //=======local========
        //$this->mysqli = new mysqli($localhost,$root,$password,$dbname) or die(mysqli_error());

        $this->mysqli = $con;
    }
    //Select Records from database
    public function  getRecordsfromDatabase($fields, $table, $where = '', $orderby = '', $limit = '')
    {
        if ($where != '') $where = " WHERE $where";
        if ($orderby != '') $orderby = " ORDER BY $orderby";
        if ($limit != '') $limit = " LIMIT $limit";
        $recordSet = $this->mysqli->query("SELECT $fields FROM $table" . $where . $orderby . $limit);
        if (!$recordSet) return "Record Set Error";
        else return $recordSet;
    }
    public function noofRecordcheck($fields, $table, $where = '', $limit = '')
    {
        if ($where != '') $where = " WHERE $where";
        if ($limit != '') $limit = " LIMIT $limit";
        $sql = "SELECT $fields FROM $table " . $where . " " . $limit;
        $result = $this->mysqli->query($sql);
        if ($result->num_rows > 0) return $result->num_rows;
        else return false;
    }

    public function addRecordtoDatabase($post, $tablename)
    {
        $fields = $this->buildFields($post, ", "); // take the post array and break it into a string.
        $insertid = $this->insertrecords($tablename, $fields);
        if ($insertid) return $insertid;
        else return false;
    }

    public function buildFields($post, $sep = " ")
    {
        $i = 0;
        $fields = "";
        foreach ($post as $key => $value) {
            if ($i == 0) $fields .= "$key='$value'";
            else $fields .= $sep . "$key='$value'";
            $i++;
        }
        return $fields; // Return the string, $fields.
    }

    public function insertrecords($table, $fields, $where = '')
    {
        if ($where != '') $where = " WHERE $where";
        $query = $this->mysqli->query("INSERT INTO $table SET $fields" . $where);
        if ($query) {
            return $this->mysqli->insert_id;
        } else return false;
    }

    public function updaterecord($post, $table, $where = '')
    {
        $fields = $this->buildFields($post, ", ");
        if ($where != '') $where = " WHERE $where";
        $query = $this->mysqli->query("UPDATE $table SET $fields" . $where);
        if ($query) return true;
        else return false;
    }
    public function deleterecords($table, $where)
    {
        $query = $this->mysqli->query("DELETE FROM " . $table . " WHERE " . $where);
        if ($query) return true;
        else return false;
    }
    public function selectrecords($fields, $table, $where = '', $orderby = '', $limit = '')
    {
        if ($where != '') $where = " WHERE $where";
        if ($orderby != '') $orderby = " ORDER BY $orderby";
        if ($limit != '') $limit = " LIMIT $limit";
        $qry = "SELECT $fields FROM $table" . $where . $orderby . $limit;
        $recordSet = $this->mysqli->query($qry) or die(mysqli_connect_errno() . "Data cannot be fetched");
        return $recordSet;
    }
    public function getRecordById($field, $table, $where)
    {
        $rset = $this->selectrecords($field, $table, $where);
        return $rset;
    }
    public function shownamefromidAlt($fieldname, $table, $where)
    {
        $qry = " SELECT $fieldname FROM $table WHERE $where ";
        $result = $this->mysqli->query($qry);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $fieldname = $row[$fieldname];
            }
            return $fieldname;
        }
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
            return $formattedAmount . $decimalPart;
        }
    }
    public function getStsandStsdtlsStyle($status)
    {
        if ($status == 0) {
            $ststyle = 'penstyles';
            $stsbatch = 'badgepending';
            $detststyle = 'pensdatasts';
        } else if ($status == 2) {
            $ststyle = 'initialstyle';
            $stsbatch = 'badgereview';
            $detststyle = 'initialdatasts';
        } else if ($status == 6) {
            $ststyle = 'canstyle';
            $detststyle = 'candatasts';
            $stsbatch = 'badgecancelled';
        } else if ($status == 1) {
            $ststyle = 'appstyle';
            $detststyle = 'appdatasts';
            $stsbatch = 'badgeapproved';
        } else if ($status == 3) {
            $ststyle = 'rchkstyles';
            $detststyle = 'rchksdatasts';
            $stsbatch = 'badgepending';
        } else if ($status == 4) {
            $ststyle = 'hldstyles';
            $detststyle = 'hldsdatasts';
            $stsbatch = 'badgereview';
        } else if ($status == 101) { //form not submited sts (for specific need)
            $ststyle = 'notststyles';
            $stsbatch = 'badgepending';
            $detststyle = 'notsdatasts';
        }
        return array(
            "ststyle" => $ststyle,
            "stsbatch" => $stsbatch,
            "detststyle" => $detststyle,
        );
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
            0 => '',
            1 => 'One',
            2 => 'Two',
            3 => 'Three',
            4 => 'Four',
            5 => 'Five',
            6 => 'Six',
            7 => 'Seven',
            8 => 'Eight',
            9 => 'Nine',
            10 => 'Ten',
            11 => 'Eleven',
            12 => 'Twelve',
            13 => 'Thirteen',
            14 => 'Fourteen',
            15 => 'Fifteen',
            16 => 'Sixteen',
            17 => 'Seventeen',
            18 => 'Eighteen',
            19 => 'Nineteen',
            20 => 'Twenty',
            30 => 'Thirty',
            40 => 'Forty',
            50 => 'Fifty',
            60 => 'Sixty',
            70 => 'Seventy',
            80 => 'Eighty',
            90 => 'Ninety'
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
                $string[] = ($amount < 21) ? $change_words[$amount] . ' ' . $here_digits[$counter] . $add_plural . ' ' . $amt_hundred : $change_words[floor($amount / 10) * 10] . ' ' . $change_words[$amount % 10] . ' ' . $here_digits[$counter] . $add_plural . ' ' . $amt_hundred;
            } else $string[] = null;
        }
        $implode_to_Rupees = implode('', array_reverse($string));

        // ✅ Fixed paise conversion
        if ($amount_after_decimal > 0) {
            if ($amount_after_decimal < 21) {
                $get_paise = "And " . $change_words[$amount_after_decimal] . ' Paise';
            } else {
                $get_paise = "And " . $change_words[floor($amount_after_decimal / 10) * 10] . ' ' . $change_words[$amount_after_decimal % 10] . ' Paise';
            }
        } else {
            $get_paise = '';
        }

        return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;
    }

    public function getEmployeeDetails($sessionid)
    {
        $result = [
            'prj_co_id'       => 'NA',
            'prj_co_name'     => 'NA',
            'dept_head_id'    => 'NA',
            'dept_head_name'  => 'NA',
            'emp_type'        => 'NA',
            'addemptype'      => 'NA',
        ];

        $query = "SELECT prj_co, dept_head, emp_type FROM mstr_emp_type WHERE emp_id = '$sessionid' AND status = '1'";
        $res = $this->mysqli->query($query);

        if ($res && $res->num_rows > 0) {
            $row = $res->fetch_object();

            $result['emp_type'] = $row->emp_type;
            $result['addemptype'] = ($row->emp_type == '0') ? "Site Employee" : "Office Employee";

            if ($row->prj_co != 0) {
                $result['prj_co_id'] = $row->prj_co;
                $result['prj_co_name'] = $this->shownamefromidAlt("fullname", "mstr_emp", "id='$row->prj_co'");
            }

            if ($row->dept_head != 0) {
                $result['dept_head_id'] = $row->dept_head;
                $result['dept_head_name'] = $this->shownamefromidAlt("fullname", "mstr_emp", "id='$row->dept_head'");
            }
        }

        return $result;
    }
}
