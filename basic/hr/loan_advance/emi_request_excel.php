<?php 
$filename = "emi_request_excel.csv";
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
$lineData = array("SL.NO","DATE","YEAR","MONTH","AMOUNT");
 fputcsv($file,$lineData);

if(isset($_GET['lo_type'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $created_by = $_SESSION['ERP_SESS_ID'];
    $fromDate = $_GET["fromDate"];
    $toDate = $_GET["toDate"];
    $query =$_GET["query"];
    $year =$_GET["year"];
    $month =$_GET["month"];
   
    if ($fromDate != '' && $toDate != '') {
        $query .="  AND DATE(update_on) BETWEEN '$fromDate' AND '$toDate' "; 
    }
    if ($month != '') {
        $query .="  AND RIGHT(my_details, 2) ='$month' ";
    }
   
    if ($year != '') {
        $query .= " AND LEFT(my_details, 4) = '$year' ";
    }
    
    $short_by =" GROUP BY my_details ORDER BY update_on DESC";
    $query .= $short_by;
    // echo $query;exit(); 
    $result = mysqli_query($con, $query);
        $i=1;    
        while ($fetch = mysqli_fetch_object($result)) {
          $slno=$i++;
          $loan_date=date('d-m-Y H:i:s', strtotime($fetch->update_on));
          $year=date('Y', strtotime($fetch->my_details));
          $months=date('F', strtotime($fetch->my_details));
          $amount = $fetch->amount;
            $lineData = array($slno,$loan_date,$year,$months,$amount);
              fputcsv($file,$lineData);
           }
}
fclose($file); 
 readfile($filename);
 // deleting file
 unlink($filename);
 exit();
?>