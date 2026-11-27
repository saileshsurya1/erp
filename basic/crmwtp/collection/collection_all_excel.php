<?php 
$filename = "Collection_Excel_all.csv";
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
$lineData = ["SL.NO","COLLETION DATE","CUSTOMER","FACTORY","COLLETION AMOUNT","PROCESSED BY","STATUS","CREATED ON","STAGE","DATE","UTR No","ATTACHMENT"];
 fputcsv($file,$lineData);

if(isset($_GET['query'])) {

      $sessionid = $_SESSION['ERP_SESS_ID'];
      $pg_type =$_GET["pg_type"];
      $fromDate = $_GET["fromDate"];
      $toDate = $_GET["toDate"];
      $Processed_by = $_GET["Processed_by"];
      $status = $_GET["status"];
      $search_input_all=$_GET["search_input_all"];
      $query =$_GET["query"];
      $customer = $_GET["customer"];
      $factory =$_GET["factory"];

        // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
        // exit();

        if ($fromDate != '' && $toDate != '') {
            $query .= " AND DATE(x.created_at) BETWEEN '" . $fromDate . "' AND '" . $toDate . "' ";
        }
        if ($customer != '') {
            $query .= " AND x.customer_id ='" . $customer . "' ";
        }
        if ($factory != '') {
            $query .= " AND x.factory ='" . $factory . "' ";
        }

        if ($Processed_by != '') {
            $query .= " AND x.created_by ='" . $Processed_by . "' ";
        }
        if ($status != '') {
            $query .= " AND x.`finance_status` IN (". $status .") ";
        }

    if ($search_input_all != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;

        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $search_input_all);
            if ($date !== false) {
                $search_input_all1 = $date->format('Y-m-d');
                $query .= " AND (DATE(x.created_at) = '" . $search_input_all1 . "' OR DATE(x.coll_date) = '" . $search_input_all1 . "')";
                $is_date = true;
                break;
            }
        }

        if (!$is_date) {
            $query .= " AND (fullname LIKE '%" . $search_input_all . "%' OR factory_name LIKE '%" . $search_input_all . "%' OR companynm LIKE '%" . $search_input_all . "%' OR collected_amount LIKE '%" . $search_input_all . "%') AND (fullname LIKE '%" . $search_input_all . "%' OR factory_name LIKE '%" . $search_input_all . "%' OR companynm LIKE '%" . $search_input_all . "%' OR collected_amount LIKE '%" . $search_input_all . "%')";
        }
    }

      $short_by =" GROUP BY unique_code ORDER BY x.id DESC";
      $query .= $short_by; 
      $result = mysqli_query($con, $query);
          $i=1;
          $j=1;
           $url = "crmwtp/collection/pending_collection.php?lo_type=pending";
           $menuid = getMenuById($con, $url);
          while ($fetch = mysqli_fetch_object($result)) {
            $ucode=$fetch->unique_code;
            $qry_soentry = mysqli_query($con, "SELECT SUM(x.collected_amount) as total_amount FROM `crmwtp_collection_list` x where  x.unique_code = '$ucode'");
            $fch_soentry = mysqli_fetch_object($qry_soentry);

            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $fetch->finance_status;
            $stage_no = $fetch->stage;
            $dt = $fetch->created_at;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $table = "crmwtp_collection_list_history";
            $fieldname = "co_id";
            $refid = $fetch->id;
            $refcolmn = "app_status";
            $getfield = "stage_remark";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $approver_array = array();
            $project_id = '';
            $subproj_id = '';
            $request_amount ='';
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            $approver_array[] = $employeeid;
            //for status...                            
              if ($stat == '0') {
                  $status = 'Raised';
              } else {
                  $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
              }
            //for stage...
               if ($stat == 0 || $stat == 2) {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                } else {
                    $data = statuswithother($con,'crmwtp_collection_list_history','co_id',$fetch->id, $stat, 'action_by');
                }
            //for data fetching...
                $coll_date = date('d-m-Y', strtotime($fetch->coll_date));
                // $total_amount = $fch_soentry->total_amount;
                $total_amount = $fetch->collected_amount;
                $customer = $fetch->companynm;
                $factory = $fetch->factory_name;
                $createdby =$fetch->fullname;
                $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_at));
                $date = date('d-m-Y', strtotime($fetch->date)); 
                $utr =$fetch->utr_no;
                $attachment =$fetch->attachment;
            
            if ($pg_type == 'pending'){
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values) ) {
                  
                  $sl_no = $i++;
                  $lineData = array($sl_no, $coll_date,$customer, $factory, $total_amount, $createdby, $status, $created_on,$data,$date,$utr,$attachment);
                  fputcsv($file,$lineData);

                }
              }else{
                   
                  $sl_no = $i++;
                   $lineData = array($sl_no, $coll_date,$customer, $factory, $total_amount, $createdby, $status, $created_on,$data,$date,$utr,$attachment);
                  fputcsv($file,$lineData);

              }
           }
}
fclose($file); 
 readfile($filename);
 // deleting file
 unlink($filename);
 exit();
?>