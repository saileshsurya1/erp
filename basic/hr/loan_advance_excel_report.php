<?php
require_once('../auth.php');
require_once('../config.php');

$filename = "loan_advance_statement.csv";

$file = fopen($filename, "w");

$lineData = array("Sl No", "Organisation Name", "Req ID", "Loan ID", "Loan Date", "Name of Employee", "Approved Amount", "Advance Taken", "Advance Collected", "Advance Due");
fputcsv($file, $lineData);

$res= "SELECT x.`req_id`, x.`loan_id`, x.`loan_date`, x.`org_id`, y.`fullname`, z.`approved_amount` FROM  `hr_advanceloan_request` x, `mstr_emp` y, `hr_advanceloan_cheque_details` z WHERE x.`req_id` = z.`req_id` AND (x.`org_id` <> 0 OR x.`org_id` != '') AND x.`fullname_id` = y.`id` AND x.`loan_id` != '' ORDER BY x.id ASC";
$result = mysqli_query($con,$res);

        $i=1;

    while ($fetch = mysqli_fetch_object($result)) 
    {
        $slno = $i; 

        $org_qry = "SELECT id,organisation FROM `prj_organisation` WHERE `id`='$fetch->org_id'";
        $org_result = mysqli_query($con,$org_qry);
        $org_data = mysqli_fetch_object($org_result);
        $org_name = $org_data->organisation;

        $req_id = $fetch->req_id;
        $loan_id = $fetch->loan_id;

        $year = $fetch->loan_date;
        $date = date('Y-m-d', strtotime($year)); 
        $emp_name = $fetch->fullname;
        $approved_amount = $fetch->approved_amount; 

        $disbursamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as disburseamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");

        $disbursamtrw = mysqli_num_rows($disbursamt);
        $disbursamtrs = mysqli_fetch_object($disbursamt);
        $disbursamount = $disbursamtrs->disburseamount;

        if($disbursamtrw>0 && $disbursamount !== NULL){
            $adv_taken =  $disbursamount;
        }
        else{
            $disbursamount = 0;
            $adv_taken =  $disbursamount;
        }

        $req_id1=$fetch->req_id;
        $loan_id1=$fetch->loan_id;
         //-----------------------------Checking loan id present in table or not
        // Fetching sum of total credit amount.
         $creditamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as creditamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
         $creditamtrw = mysqli_num_rows($creditamt);
         $creditamtrs = mysqli_fetch_object($creditamt);
         $creditamount = $creditamtrs->creditamount;

        // Fetching sum of total paid amount from monthly EMI payment.
         $emipaidamt = mysqli_query($con,"SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_advloan_emi_month_details` WHERE `loan_id`='$fetch->loan_id' AND `pay_status`='3'");
         $emipaidamtrw = mysqli_num_rows($emipaidamt);
         $emipaidamtrs = mysqli_fetch_object($emipaidamt);
         $emipaidamount = $emipaidamtrs->emipaidamount;

        if($creditamtrw>0){
            $creditamount = $creditamount;
        }
        else{
            $creditamount =0;
        }

        if($emipaidamtrw>0){
            $emipaidamount = $emipaidamount;
        }
        else{
            $emipaidamount =0;
        }

        $paidamount = $creditamount + $emipaidamount;                 

        $balance = $disbursamount-$paidamount;

        $lineData = array($slno, $org_name, $req_id, $loan_id, $date, $emp_name, $approved_amount, $adv_taken, $paidamount, $balance);
        fputcsv($file, $lineData);
        $i++; 
    }

fclose($file);

// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Pragma: no-cache");
header("Expires: 0");

readfile($filename);

// Deleting file after download
unlink($filename);
exit();
?>