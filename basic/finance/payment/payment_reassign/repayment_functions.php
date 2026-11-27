<?php

require_once('../../../config.php');

// Function to convert amount into Indian currency words
function convertToIndianCurrency($number)
{
    $decimal = round($number - floor($number), 2) * 100;
    $no = floor($number);
    $hundred = null;
    $digits_1 = strlen($no);
    $i = 0;
    $str = [];
    $words = [
        0 => '', 1 => 'One', 2 => 'Two',
        3 => 'Three', 4 => 'Four', 5 => 'Five',
        6 => 'Six', 7 => 'Seven', 8 => 'Eight',
        9 => 'Nine', 10 => 'Ten', 11 => 'Eleven',
        12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
        15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen',
        18 => 'Eighteen', 19 => 'Nineteen', 20 => 'Twenty',
        30 => 'Thirty', 40 => 'Forty', 50 => 'Fifty',
        60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty',
        90 => 'Ninety'
    ];
    $digits = ['', 'Hundred', 'Thousand', 'Lakh', 'Crore'];
    while ($i < $digits_1) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += ($divider == 10) ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str[] = ($number < 21) ? $words[$number] .
                " " . $digits[$counter] . $plural . " " . $hundred :
                $words[floor($number / 10) * 10] . " " .
                $words[$number % 10] . " " .
                $digits[$counter] . $plural . " " . $hundred;
        } else {
            $str[] = null;
        }
    }
    $str = array_reverse($str);
    $result = implode('', $str);
    if ($decimal) {
        $result .= "and " . $words[floor($decimal / 10) * 10] . " " . $words[$decimal % 10] . " Paise";
    }
    return $result;
}

// Function to get single value from a table
function getDtls($con, $column, $table, $wherecol, $whereval)
{
    $query = "SELECT $column FROM $table WHERE $wherecol = '$whereval' LIMIT 1";
    $result = mysqli_query($con, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row[$column];
    }
    return "Not Available";
}

function getSubtypeIds($con, $lnkwith)
{
    $id = '';
    // Prepare and execute the query
    $stmt = $con->prepare("SELECT id FROM fin_grouping_subtype WHERE lnkwith LIKE ?");
    $stmt->bind_param("s", $lnkwith);
    $stmt->execute();
    $stmt->bind_result($id);

    // Collect subtype IDs
    $subtypeIds = [];
    while ($stmt->fetch()) {
        $subtypeIds[] = $id;
    }
    $stmt->close();

    // Convert the array of IDs to a comma-separated string
    return implode(',', $subtypeIds);
}

function getBeneficiaryDetails($con, $subtypes, $bene_id)
{
    // Query to fetch beneficiary details
    $query = "SELECT x.`account_no`,x.`accunt_type`,x.`swift_code`, x.`beneficiary_nm`, x.`banknm`, x.`branchnam`,x.`domtic_ifsc`, x.`subtype`,x.`accunt_type`, x.`benecode` FROM `fin_beneficiary_accuntdtls` x WHERE x.`subtype` IN ($subtypes) AND `beneficiary_nm` = '" . $bene_id . "' AND x.`primry_ac_stus` = '1' AND x.`apvl_status` = '1'";
    $beneficiarydetails = mysqli_query($con, $query);
    $benedeatils = mysqli_fetch_object($beneficiarydetails);

    // Assign default values if fields are null or unavailable
    $emp_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
    $bankname = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
    if ($benedeatils->accunt_type === 'Domestic') {
        $ifsccode = isset($benedeatils->domtic_ifsc) ? $benedeatils->domtic_ifsc : 'Not Available';
    } elseif ($benedeatils->accunt_type === 'International') {
        $ifsccode = isset($benedeatils->swift_code) ? $benedeatils->swift_code : 'Not Available';
    } else {
        $ifsccode = 'Not Available';
    }

    $branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
    $accunt_type = $benedeatils->accunt_type ? $benedeatils->accunt_type : 'Not Available';
    // Fetch subtype name
    $sql1 = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE id='" . $benedeatils->subtype . "'");
    $res1 = $sql1->fetch_object();
    $subtyname = $res1->subtypenm ? $res1->subtypenm : 'Not Available';

    // Determine beneficiary name
    if (!empty($benedeatils->beneficiary_nm)) {
        $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='" . $benedeatils->subtype . "'");
        $res = $sql->fetch_object();
        $lnkwith = $res->lnkwith;
        $col_nm = $res->col_nm;

        $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='" . $benedeatils->beneficiary_nm . "'");
        $fthbnficiary = $gtbnficiary->fetch_object();
        $beneficiary_name = $fthbnficiary->$col_nm ? $fthbnficiary->$col_nm : 'Not Available';
    } else {
        $beneficiary_name = 'Not Available';
    }

    return [
        'account_no' => $emp_account_no,
        'bankname' => $bankname,
        'ifsccode' => $ifsccode,
        'branchname' => $branchname,
        'subtype_name' => $subtyname,
        'beneficiary_name' => $beneficiary_name,
        'accunt_type' => $accunt_type
    ];
}
?>