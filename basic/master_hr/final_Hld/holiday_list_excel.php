<?php 
$filename = "Final_Holiday_Details_Excel.csv";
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
$lineData = ["Slno", "Location", "YEAR", "No.of common days", "No.of additional days", "Status"];
 fputcsv($file,$lineData);

if(isset($_GET['lo_type'])) {
      $sessionid = $_SESSION['ERP_SESS_ID'];
      $lname = $_GET["lname"]; 
      $loc_type = $_GET["loc_type"];
      $status = $_GET["status"];
      $lo_type =$_GET["lo_type"];
      $query =$_GET["query"];
      $search_input_all=$_GET["search_input_all"];
    // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
    // exit();

    if ($lname != '') {
        $query .="  AND x.office ='$lname' ";
    }
    if ($loc_type != '') {
        $query .="  AND x.year ='$loc_type' ";
    }

    if ($search_input_all != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;

        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $search_input_all);
            if ($date !== false) {
                $search_input_all1 = $date->format('Y-m-d');
                $query .= " AND DATE(x.comm_created_on) = '" . $search_input_all1 . "'";
                $is_date = true;
                break;
            }
        }

        if (!$is_date) {
            $query .= " AND (x.year LIKE '%" . $search_input_all . "%' OR x.id LIKE '%" . $search_input_all . "%' OR y.lname LIKE '%" . $search_input_all . "%' OR z.`fullname` LIKE '%" . $search_input_all . "%')";
        }
    }

      $short_by =" ORDER BY x.id DESC";
      $query .= $short_by;
      $result = mysqli_query($con, $query);
           $i=1;
          while ($fetch = mysqli_fetch_object($result)) {

              $resul_common = mysqli_query($con, "SELECT `id`,`unique_id` FROM `hr_common_holidays` WHERE `unique_id` = '$fetch->unique_id' AND status=1");
                $total_common_hld = mysqli_num_rows($resul_common);

                $resul_additional = mysqli_query($con, "SELECT `holiday_id` FROM `hr_addional_holidays` WHERE `unique_id` = '$fetch->unique_id' AND status=1 ");
                $total_additional_hld = mysqli_num_rows($resul_additional);
                
                  $slno       =  $i++;
                  $loc_name   =  $fetch->lname;
                  $year       =  $fetch->year;
                  $total_common_hld =$total_common_hld;
                  $total_additional_hld=$total_additional_hld;
                  $status     = "Approved";
                  $stg        =  $data;
                  
                  $lineData = array($slno,$loc_name,$year,$total_common_hld,$total_additional_hld,$status);
                  fputcsv($file,$lineData);
              
           }
}
fclose($file); 
 readfile($filename);
 // deleting file
 unlink($filename);
 exit();
?>