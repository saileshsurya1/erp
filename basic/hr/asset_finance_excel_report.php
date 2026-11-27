<?php
require_once('../auth.php');
require_once('../config.php');

$filename = "asset_finance_statement.csv";

$file = fopen($filename, "w");
$lineData = array("Sl No", "Organisation Name", "Req ID", "ASTFIN ID", "ASTFIN Date", "Name of Employee", "Advance Taken", "Advance Collected", "Advance Due");
fputcsv($file, $lineData);

$res= "SELECT x.`af_req_id`, x.`astfinl_id`, x.`astfinl_date`, x.`org_id`, y.`fullname`, z.`payble_amount` FROM  `hr_assetfinance_request` x, `mstr_emp` y, `hr_assetfinance_cheque_details` z WHERE x.`af_req_id` = z.`af_req_id` AND x.`name_id` = y.`id` AND (x.`org_id` <> 0 OR x.`org_id` != '') AND x.`astfinl_id` != '' ORDER BY x.`id` ASC";
$result = mysqli_query($con,$res);

        $i=1;

    while ($fetch = mysqli_fetch_object($result)) 
    {
        $slno = $i; 

        $org_qry = "SELECT id,organisation FROM `prj_organisation` WHERE `id`='$fetch->org_id'";
        $org_result = mysqli_query($con,$org_qry);
        $org_data = mysqli_fetch_object($org_result);
        $org_name = $org_data->organisation;

        $req_id = $fetch->af_req_id;
        $loan_id = $fetch->astfinl_id;

        $year = $fetch->astfinl_date;
        $date = date('Y-m-d', strtotime($year)); 
        $emp_name = $fetch->fullname;
        $approved_amount = $fetch->payble_amount; 

        $req_id3=$fetch->af_req_id;
        $loan_id3=$fetch->astfinl_id;

        $check_loanid_af = mysqli_query($con,"SELECT `af_req_id`, `astfinl_id` FROM `hr_assetfinance_emi_month_details` WHERE `af_req_id`='$req_id3' AND `astfinl_id` = '$loan_id3' ");
        $checkloanidaf_result =mysqli_fetch_object($check_loanid_af);

        if($checkloanidaf_result){
            //---------------------------------Fetching total adv collected.
            $fetch_advcollectedaf = mysqli_query($con,"SELECT SUM(amount_paid) as adv_collected FROM `hr_assetfinance_emi_month_details` WHERE `af_req_id`='$req_id3' AND `astfinl_id` = '$loan_id3' ");
            $fetchadvcollectedaf_result =mysqli_fetch_object($fetch_advcollectedaf);
                if($fetchadvcollectedaf_result){
                  $adv_collect = $fetchadvcollectedaf_result->adv_collected;
                }
                else{ $adv_collect = '0'; }
        }else{$adv_collect = '0';}

        $fetch_advcollectedaf2 = mysqli_query($con,"SELECT SUM(amount_paid) as adv_collected FROM `hr_assetfinance_emi_month_details` WHERE `af_req_id`='$req_id3' AND `astfinl_id` = '$loan_id3' ");
        $fetchadvcollectedaf_result2 =mysqli_fetch_object($fetch_advcollectedaf2);
        $adv_collected=$fetchadvcollectedaf_result2->adv_collected;
        if($adv_collected)
        {
            $adv=$fetch->payble_amount;
            
            $due = $adv - $adv_collected;
            $adv_due = $due;
            if($due > 0){
             $adv_due = $due;}
            else{$adv_due = '0';}
        }
        else{
            $adv1=$fetch->payble_amount;
            $due= $adv1-0;
            $adv_due = $due;
        }

        $lineData = array($slno, $org_name, $req_id, $loan_id, $date, $emp_name, $approved_amount, $adv_collect, $adv_due);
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