<?php 
$filename = "Loan_monthly_statement.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php'); 
include_once('../../approvalmatrixfunction.php'); 
?>
<?php 
error_reporting(E_ALL);
  $file = fopen($filename,"w");
  $lineData = array("SL.NO","REQUEST ID","LOAN ID","NAME","ORGANISATION","LOCATION","EMI AMOUNT","STATUS");
 fputcsv($file,$lineData);

if(isset($_GET['view_id'])) {

  $my_details =$_GET["view_id"];
    $result = mysqli_query($con, "SELECT x.req_id,x.loan_id,x.emi_amount,x.pay_status,y.fullname,k.organisation,l.lname FROM `hr_advloan_emi_month_details` x,`mstr_emp` y, `hr_advanceloan_request` z ,`prj_organisation` k ,`hr_location` l WHERE z.org_id=k.id AND z.location_id=l.id AND x.loan_id=z.loan_id AND z.fullname_id=y.id AND x.my_details = '$my_details' AND x.pay_status='1' ORDER BY x.id DESC");

        $i=1;  

        while ($fetch = mysqli_fetch_object($result)) {

            //for data fetching...
            $slno=$i++;
            $req_id=$fetch->req_id;
            $loan_id=$fetch->loan_id;
            $created_by = $fetch->fullname;
            $loc_name = $fetch->lname;
            $org = $fetch->organisation;
            $emi_amount = $fetch->emi_amount;

             if($fetch->pay_status == '0'){$status = 'PENDING';}
             elseif($fetch->pay_status == '1'){$status = 'PASSED';}
             elseif($fetch->pay_status == '2'){$status = 'CANCELLED';}
             elseif($fetch->pay_status == '3'){$status = 'PAID';}
             else{$status = 'N/A';}

            $lineData = array($slno,$req_id,$loan_id,$created_by,$org,$loc_name,$emi_amount,$status);
              fputcsv($file,$lineData);
           }
}
fclose($file); 
 readfile($filename);
 // deleting file
 unlink($filename);
 exit();
?>