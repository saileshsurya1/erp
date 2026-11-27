<?php 
$filename = "top_punchers_excel.csv";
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
$lineData = ["SL.NO", "MONTH/YEAR", "EMP NAME", "DEPARTMENT", "DEPARTMENT HEAD", "NO OF IN TIMES", "NO OF OUT TIMES", "NO OF TIMES"];
 fputcsv($file,$lineData);

if(isset($_GET['query'])) {
      $sessionid = $_SESSION['ERP_SESS_ID'];
      $year = $_GET["year"];
      $month = $_GET["month"];
      $emp_name = $_GET["emp_name"]; 
      $dept_head = $_GET["dept_head"];
      $dept =$_GET["dept"];
      $search_input_all=$_GET["search_input_all"];
      $query =$_GET["query"];

        // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
        // exit();

        if($month!='') {
        $query .= " AND MONTH(x.pdate)='".$month."' ";
        } 
        if($year!='') {
        $query .="  AND YEAR(x.pdate)='".$year."' ";
        } 
        if($emp_name!='') {
        $query .= " AND x.`mstr_emp_id`='".$emp_name."'";
        } 
        if($dept!='') {
            $query .= " AND x.`dept`='".$dept."'";
        }
        if($dept_head!='') {
            $query .= " AND k.`dept_head`='".$dept_head."'";
        }

        if ($search_input_all !== '') {
          $query .= " AND (y.fullname LIKE '%" . $search_input_all . "%' OR dept_name LIKE '%" . $search_input_all . "%' OR d.`fullname` LIKE '%" . $search_input_all . "%')";
        }
      $query .= " GROUP BY y.fullname) as a ORDER BY (a.outmecunt + a.intmecunt) DESC";
      $result = mysqli_query($con, $query);
          $i=1;
          $sumf=""; 
          while ($fetch = mysqli_fetch_object($result)) {
            $sumf = $fetch->intmecunt + $fetch->outmecunt;

            $pdate = $fetch->pdate;
            $intmecunt = $fetch->intmecunt;
            $outmecunt = $fetch->outmecunt;
            $requestmnthyr = date('F-Y',strtotime($pdate));

            $emp_name = $fetch->fullname;
            $slno =  $i++;
            $dep =  $fetch->dept_name;
            $dh_name =  $fetch->dh_name;
                     
            $lineData = array($slno,$requestmnthyr,$emp_name,$dep,$dh_name,$intmecunt,$outmecunt,$sumf);
            fputcsv($file,$lineData);
           }
}
fclose($file); 
 readfile($filename);
 // deleting file
 unlink($filename);
 exit();
?>