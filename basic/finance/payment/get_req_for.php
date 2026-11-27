<?php 
require_once('../../auth.php');
require_once('../../config.php');
include('payfunction.php');
if (isset($_GET['type'])) {
    $type = $_GET['type'];
    echo "<option value=''>--- Select Payment Request For ---</option>";
    $supplier = getDtlsMc($con, 'employees', 'fin_payment_access', "payment='Supplier' AND type='$type'"); // get supplier id
    $str = str_replace(' ', '', $supplier);
    $array = explode(',', $str);
    $supID = array_map('trim', $array);

    $vender = getDtlsMc($con, 'employees', 'fin_payment_access', "payment = 'Vendor' AND type='$type'"); // get Vendor id
    $vstr = str_replace(' ', '', $vender);
    $varray = explode(',', $vstr);
    $venID = array_map('trim', $varray);

    $Test_transport = getDtlsMc($con, 'employees', 'fin_payment_access', "payment = 'Transporter' AND type='$type'"); // get transport id
    $tstr_dtls = str_replace(' ', '', $Test_transport);
    $tarray_dtls = explode(',', $tstr_dtls);
    $Test_transportID = array_map('trim', $tarray_dtls);
    
    $transport = getDtlsMc($con, 'employees', 'fin_payment_access', "payment = 'Transporter' AND type='$type'"); // get transport id
    $tstr = str_replace(' ', '', $transport);
    $tarray = explode(',', $tstr);
    $transportID = array_map('trim', $tarray);

    $gst = getDtlsMc($con, 'employees', 'fin_payment_access', "payment = 'GST' AND type='$type'"); // get gst id
    $gstr = str_replace(' ', '', $gst);
    $garray = explode(',', $gstr);
    $gstID = array_map('trim', $garray);

    $withdraw = getDtlsMc($con, 'employees', 'fin_payment_access', "payment = 'Withdraw' AND type='$type'"); // get Withdraw id
    $wstr = str_replace(' ', '', $withdraw);
    $warray = explode(',', $wstr);
    $withdrawID = array_map('trim', $warray);

    $collection = getDtlsMc($con, 'employees', 'fin_payment_access', "payment = 'Collection' AND type='$type'"); // get gst id
    $collectionr = str_replace(' ', '', $collection);
    $colarray = explode(',', $collectionr);
    $collectionID = array_map('trim', $colarray);

    $rent = getDtlsMc($con, 'employees', 'fin_payment_access', "payment = 'Rent' AND type='$type'"); // get gst id
    $rentr = str_replace(' ', '', $rent);
    $rarray = explode(',', $rentr);
    $rentID = array_map('trim', $rarray);

    $others = getDtlsMc($con, 'employees', 'fin_payment_access', "payment = 'Others' AND type='$type'"); // get gst id
    $othersr = str_replace(' ', '', $others);
    $oarray = explode(',', $othersr);
    $otherID = array_map('trim', $oarray);

    $optrpy = getDtlsMc($con, 'employees', 'fin_payment_access', "payment = 'optrpy' AND type='$type'"); // get gst id
    $optr = str_replace(' ', '', $optrpy);
    $oparray = explode(',', $optr);
    $op = array_map('trim', $oparray);

    $charity = getDtlsMc($con, 'employees', 'fin_payment_access', "payment = 'charity' AND type='$type'"); // get gst id
    $charityr = str_replace(' ', '', $charity);
    $charray = explode(',', $charityr);
    $chID = array_map('trim', $charray);
    $testvenID = array('520', '664', '74');
    $testsplrID = array('520', '664', '74');
    if (in_array($_SESSION['ERP_SESS_ID'], $supID)) {
         echo "<option value='Supplier'>Supplier</option>";
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $venID)) {
         echo "<option value='tVendor'>Old Vendor</option>";
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $testvenID)) {
         echo "<option value='Vendor'>Test Vendor</option>";
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $Test_transportID)) {
         echo "<option value='Transporter'>Transporter</option>";
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $transportID)) {
         echo "<option value='oldTransporter'>oldTransporter</option>";
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $gstID)) {
         echo "<option value='GST'>GST</option>";
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $withdrawID)) {
         echo "<option value='Withdraw'>Withdraw</option>";
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $collectionID)) {
         echo "<option value='Collection'>Collection</option>";
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $rentID)) {
         echo "<option value='Rent'>Rent</option>";
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $otherID)) {
         echo "<option value='Others'>Others</option>";
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $op)) {
         echo "<option value='optrpy'>Operator</option>";
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $chID)) {
         echo "<option value='charity'>Charity</option>";
    }

}
?>
