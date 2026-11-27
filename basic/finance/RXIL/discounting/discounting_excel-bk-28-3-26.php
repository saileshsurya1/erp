<?php 
$filename = "Discounting.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php'); 
?>
 <?php
 if (isset($_GET['tabValue'])){
    $tabId = $_GET["tabValue"];
    $query = base64_decode($_GET['query']);
    $search_input_all = $_GET['search_input_all'];
    $sortby =  " ORDER BY x.`id` DESC";
    $wherecon = "";
    if ($_GET["reqno"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.id = '".$_GET["reqno"]."' ";
    }
    if ($_GET["reqamount"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.id = '".$_GET["reqamount"]."' ";
    }
    if ($_GET["organisation"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.organ_id = '".$_GET["organisation"]."' ";
    }
    if ($_GET["financer"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.finacer_id = '".$_GET["financer"]."' ";
    }
    if ($_GET["creatby"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND x.created_by = '".$_GET["creatby"]."' ";
    }
    if ($_GET["status"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND x.status = '".$_GET["status"]."' ";
    }
    
    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="  AND DATE(x.created_on) BETWEEN '$date1' AND '$date2' ";
    }

    if ($search_input_all != '') {
            $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $search_input_all);
                if ($date !== false && !array_sum($date::getLastErrors())) {
                    $search_input_all1 = $date->format('Y-m-d');
                    $query .= " AND DATE(x.created_on) = '" . $search_input_all1 . "'";
                    $is_date = true;
                    // break;
                }
            }
            if (!$is_date) {
                $query .= " AND (x.discount_req_no LIKE '%" . $search_input_all . "%' OR y.organisation LIKE '%" . $search_input_all . "%' OR a.companynm LIKE '%" . $search_input_all . "%' OR b.fullname LIKE '%" . $search_input_all . "%' OR x.status LIKE '%" . $search_input_all . "%' OR x.request_amount LIKE '%" . $search_input_all . "%')";

            }
        }


    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);
    $filename = "Discounting.csv";

    $file = fopen($filename,"w");
    $lineData = array("sl no.","Request No.","Created By","Created On","Organisation","Financer","Request Amount", "Status","Status By");
    fputcsv($file,$lineData);

    $sl=1;
    $created_by = $_SESSION['ERP_SESS_ID'];
    $i = 1;
    while($fetch = mysqli_fetch_object($result)){ 
        $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
        if($tabId == '0') {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = 'finance/RXIL/discounting/pending_discounting.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->stage;
            $stat = $fetch->status;
            $createddate = $fetch->created_on;
            $created_by=$fetch->created_by;
            $requestamt = $fetch->request_amount;
            $prj_id = '';
            $subprj_id = '';
            $table = 'fin_rxil_discounting_history';
            $fieldname = 'discounting_id';
            $refid = $fetch->xid;
            $refcolmn = 'app_status';
            $stage_nm = 'stage_no';
            $getfield_id = 'approved_by';
            $dept_id=getdeptid($con,$created_by);
            $approver_array = [];
            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by,$table,$fieldname,$refid,$refcolmn,$stage_nm,$getfield_id);
            $approver_array[] = $approvar;
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                $slno = $i;
                $reqno = $fetch->discount_req_no;
                $organ = $fetch->organisation; 
                $companynm = $fetch->companynm;
                $req_amount = number_format($fetch->request_amount, 2);
                $fullname = $fetch->fullname;

                $empid     = $fetch->created_by;
                $deptid    = getdeptid($con, $empid);
                $stage_no  = $fetch->stage;
                $stat      = $fetch->status;
                $project_id = '';
                $subproj_id = '';
                $request_amount = $fetch->request_amount;
                $getfield_id = "approved_by";
                $statuscol = "app_status";
                $tblid     = 'id';
                $url       = 'finance/RXIL/discounting/pending_discounting.php';
                $menuid    = getMenuById($con, $url); // provide menu id
                $table     = "fin_rxil_discounting_history"; // details table name
                $fieldname = "discounting_id"; // parent id column name in details table
                $refid     = $fetch->xid; // parent id of main table
                $refcolmn  = "app_status";
                $getfield  = "stage_remark"; // to fetch approved by id from details table
                $stageColumnHistory = "stage_no";

                if ($stat == '0') {
                    $status = 'Raised';
                } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  
                }

                if ($stat == 0 || $stat == 2 ) {
                     $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid,$request_amount, $empid,$table,$fieldname,$getfield_id,$statuscol,$tblid,$refid,$stageColumnHistory);
                }else {
                    $data = statuswithother($con, 'fin_rxil_discounting_history', 'discounting_id', $refid, $stat, 'approved_by');
                }

                $lineData = array($slno,$reqno,$fullname,$create,$organ,$companynm,$req_amount,$status,$data);
                fputcsv($file,$lineData);
                    $i++;
                }
            } else{
                $slno = $i;
                $reqno = $fetch->discount_req_no;
                $organ = $fetch->organisation; 
                $companynm = $fetch->companynm;
                $req_amount = number_format($fetch->request_amount, 2);
                $fullname = $fetch->fullname;

                $stage_no  = $fetch->stage;
                $stat      = $fetch->status;
                $url       = 'finance/RXIL/discounting/pending_discounting.php';
                $menuid    = getMenuById($con,$url);// provide menu id
                $table     = "fin_rxil_discounting_history";//details table name
                $fieldname = "discounting_id";// parent id coulmn name in details table
                $refid     = $fetch->xid;//parent id of main table
                $refcolmn  = "app_status";
                $getfield  ="stage_remark";//to fetch approved by id from details table
                if ($stat == '0') {
                  $status = 'Request Raised';
                  $color = 'color:Orange';
                } else {
                  $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                  $color = 'color:green';
                }


                $empid     = $fetch->created_by;
                $deptid    = getdeptid($con, $empid);
                $stage_no  = $fetch->stage;
                $stat      = $fetch->status;
                $project_id = '';
                $subproj_id = '';
                $request_amount = $fetch->request_amount;
                $getfield_id = "approved_by";
                $statuscol = "app_status";
                $tblid     = 'id';
                $url       = 'finance/RXIL/discounting/pending_discounting.php';
                $menuid    = getMenuById($con, $url); // provide menu id
                $table     = "fin_rxil_discounting_history"; // details table name
                $fieldname = "discounting_id"; // parent id column name in details table
                $refid     = $fetch->xid; // parent id of main table
                $refcolmn  = "app_status";
                $getfield  = "stage_remark"; // to fetch approved by id from details table
                $stageColumnHistory = "stage_no";
                 //echo "<pre>";print_r($fetch);

                if ($stat == 0 || $stat == 2) {
                     
                     $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid,$request_amount, $empid,$table,$fieldname,$getfield_id,$statuscol,$tblid,$refid,$stageColumnHistory);
                     $color = 'color:Red';
                } else {
                     $data = statuswithother($con, 'fin_rxil_discounting_history', 'discounting_id', $fetch->xid, $stat, 'approved_by');
                     $color = 'color:Green';
                } 

                $lineData = array($slno,$reqno,$fullname,$create,$organ,$companynm,$req_amount,$status,$data);
                fputcsv($file,$lineData);
                    $i++;
                }
            }
        }
fclose($file); 
readfile($filename);
   
   // deleting file
unlink($filename);
exit();
?>