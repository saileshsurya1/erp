<?php
require_once('../auth.php');
require_once('../config.php');

$filename = "salary_advance_statement.csv";

$file = fopen($filename, "w");
$lineData = array("Sl No", "Organisation Name", "Req ID", "ESA ID", "ESA Date", "Name of Employee", "Advance Taken", "Advance Collected", "Advance Due");
fputcsv($file, $lineData);

$res= "SELECT DISTINCT x.`early_sal_req_id`, x.`esadv_id`, x.`esadv_date`, x.`org_id`, y.`fullname`, z.`esalapproved_amount` FROM  `hr_earlysalary_request` x, `mstr_emp` y, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = y.`id` AND (x.`org_id` <> 0 OR x.`org_id` != '') AND x.`esadv_id` != '' ORDER BY x.id ASC";
$result = mysqli_query($con,$res);

        $i=1;

    while ($fetch = mysqli_fetch_object($result)) 
    {
        $slno = $i; 

        $org_qry = "SELECT id,organisation FROM `prj_organisation` WHERE `id`='$fetch->org_id'";
        $org_result = mysqli_query($con,$org_qry);
        $org_data = mysqli_fetch_object($org_result);
        $org_name = $org_data->organisation;

        $req_id = $fetch->early_sal_req_id;
        $loan_id = $fetch->esadv_id;

        $year = $fetch->esadv_date;
        $date = date('Y-m-d', strtotime($year)); 
        $emp_name = $fetch->fullname;
        $approved_amount = $fetch->esalapproved_amount; 

        $esreq_id=$fetch->early_sal_req_id;
        $esadv_id=$fetch->esadv_id;

        $check_esadvid = mysqli_query($con,"SELECT `early_sal_req_id`, `esadv_id` FROM `hr_earlysalary_emi_details` WHERE `early_sal_req_id`='$esreq_id' AND `esadv_id` = '$esadv_id' ");
        $checkesadvid_result =mysqli_fetch_object($check_esadvid);

        if($checkesadvid_result){
            //---------------------------------Fetching total adv collected.
            $fetch_esadvcollected = mysqli_query($con,"SELECT SUM(amount_paid) as adv_collected FROM `hr_earlysalary_emi_details` WHERE `early_sal_req_id`='$esreq_id' AND `esadv_id` = '$esadv_id' ");
            $fetchesadvcollected_result =mysqli_fetch_object($fetch_esadvcollected);
                if($fetchesadvcollected_result){
                  $adv_collected = $fetchesadvcollected_result->adv_collected;
                }
                else{ $adv_collected = '0'; }
        }else{$adv_collected = '0';}


        if($fetchesadvcollected_result->adv_collected)
        {
            $adv=$fetch->esalapproved_amount;
            $adv_col=$fetchesadvcollected_result->adv_collected;
            $due = $adv - $adv_col;
            $adv_due = $due;
            if($due > 0){
             $adv_due = $due;}
            else{$adv_due = '0';}
        }
        else{
            $adv1=$fetch->esalapproved_amount;
            $due= $adv1-0;
            $adv_due = $due;
        }

        $lineData = array($slno, $org_name, $req_id, $loan_id, $date, $emp_name, $approved_amount, $adv_collected, $adv_due);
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