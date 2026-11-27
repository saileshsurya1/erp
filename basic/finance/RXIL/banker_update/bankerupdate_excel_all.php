<?php 
$filename = "Banker Update.csv";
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
    if ($_GET["financer"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.finacer_id = '".$_GET["financer"]."' ";
    }
    if ($_GET["banker"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.bank_id = '".$_GET["banker"]."' ";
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
    if ($_GET["reqno"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND x.request_no = '".$_GET["reqno"]."' ";
    }
    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="  AND DATE(x.created_on) BETWEEN '$date1' AND '$date2' ";
        //echo "$wherecon";exit;
    }

    if (!empty($search_input_all)) {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d'];
        $is_date = false;

        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $search_input_all);
            if ($date !== false && !array_sum($date::getLastErrors())) {
                $search_input_all1 = $date->format('Y-m-d');
                $query .= " AND (DATE(x.created_on) = '" . $search_input_all1 . "' 
                         OR DATE(x.date_of_aprve) = '" . $search_input_all1 . "' 
                         OR DATE(x.due_date) = '" . $search_input_all1 . "')";
                $is_date = true;
                break; // Exit loop once a valid date is found
            }
        }

        if (!$is_date) {
            $query .= " AND (y.bankname LIKE '%" . $search_input_all . "%' 
                         OR a.companynm LIKE '%" . $search_input_all . "%' 
                         OR b.fullname LIKE '%" . $search_input_all . "%' 
                         OR x.status LIKE '%" . $search_input_all . "%' 
                         OR x.credit_days LIKE '%" . $search_input_all . "%' 
                         OR c.discount_req_no LIKE '%" . $search_input_all . "%' 
                         OR x.rate_of_interest LIKE '%" . $search_input_all . "%')";
        }
    }


    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);
    $filename = "Banker Update.csv";

    $file = fopen($filename,"w");
    $lineData = array("sl no.","Created By","Created On","Request No","Discount Request No","Financer","Bank","Request Amount","Limit","Limit Used","Limit In Process","Limit Available","Date Of Approval","Credit Days","Due Date","Rate of interest","Interest Amount","Message", "Status","Status By");
    fputcsv($file,$lineData);

    $sl=1;
    $created_by = $_SESSION['ERP_SESS_ID'];
    $i = 1;
    while($fetch = mysqli_fetch_object($result)){ 
        $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
        $qry = mysqli_query($con,"SELECT discount_req_no FROM fin_rxil_discounting WHERE id=$fetch->request_no");
        $qry_fetch = mysqli_fetch_object($qry);
        $disc_req = $qry_fetch->discount_req_no;
        $totalLimit = 0;
        $totalLimit1 = 0;
        $qry = mysqli_query($con, "SELECT value FROM fin_rxil_bankerupdate WHERE financer_id=$fetch->financer_id AND status IN(0,2)");
         if ($qry) {
                while ($row = mysqli_fetch_object($qry)) {
                    $totalLimit += $row->value;
                }
                $limit_process = $totalLimit;
            } else {
                $limit_process = '0.00';
         }
         $qry1 = mysqli_query($con, "SELECT limit_used FROM fin_rxil_bankerupdate WHERE financer_id=$fetch->financer_id AND status=1");
         if ($qry) {
             while ($row1 = mysqli_fetch_object($qry1)) {
                 $totalLimit1 += $row1->limit_used;
             }
             $limit_used = $totalLimit1;
            } else {
                $limit_used = '0.00';
         }
         $limit = $fetch->limit;
         $limit_available = $limit - ($limit_used + $limit_process);

         $limit_1 = number_format($limit,2);
         $limit_used_1 = number_format($limit_used,2);
         $limit_process_1 = number_format($limit_process,2);
         $limit_available_1 = number_format($limit_available,2);
        if($tabId == '0') {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = 'finance/RXIL/banker_update/pending_bnk_update.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->stage;
            $stat = $fetch->status;
            $createddate = $fetch->created_on;
            $created_by=$fetch->created_by;
            $requestamt = $fetch->value;
            $prj_id = '';
            $subprj_id = '';
            $table = 'fin_rxil_bankerupdate_histry';
            $fieldname = 'bankerupdate_id';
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
                $fullname = $fetch->fullname;
                $create = $create; 
                $companynm = $fetch->companynm;
                $bnkname = $fetch->bankname;
                $req_amount = number_format($fetch->value, 2);
                $doa = date('d-m-Y', strtotime($fetch->date_of_aprve));
                $credit_days = $fetch->credit_days;
                $due_date = date('d-m-Y', strtotime($fetch->due_date));
                $roi = $fetch->rate_of_interest;
                $interest_amount = number_format($fetch->interest_amount, 2);
                $message = $fetch->message;

                $empid     = $fetch->created_by;
                $deptid    = getdeptid($con, $empid);
                $stage_no  = $fetch->stage;
                $stat      = $fetch->status;
                $project_id = '';
                $subproj_id = '';
                $request_amount = $fetch->value;
                $getfield_id = "approved_by";
                $statuscol = "app_status";
                $tblid     = 'id';
                $url       = 'finance/RXIL/banker_update/pending_bnk_update.php';
                $menuid    = getMenuById($con, $url); // provide menu id
                $table     = "fin_rxil_bankerupdate_histry"; // details table name
                $fieldname = "bankerupdate_id"; // parent id column name in details table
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
                    $data = statuswithother($con, 'fin_rxil_bankerupdate_histry', 'bankerupdate_id', $refid, $stat, 'approved_by');
                }

                $lineData = array($slno,$fullname,$create,$fetch->discount_req_no,$disc_req,$companynm,$bnkname,$req_amount,$limit_1,$limit_used_1,$limit_process_1,$limit_available_1,$doa,$credit_days,$due_date,$roi,$interest_amount,$message,$status,$data);
                fputcsv($file,$lineData);
                    $i++;
                }
            } else{
                $slno = $i;
                $fullname = $fetch->fullname;
                $create = $create; 
                $companynm = $fetch->companynm;
                $bnkname = $fetch->bankname;
                $req_amount = number_format($fetch->value, 2);
                $doa = date('d-m-Y', strtotime($fetch->date_of_aprve));
                $credit_days = $fetch->credit_days;
                $due_date = date('d-m-Y', strtotime($fetch->due_date));
                $roi = $fetch->rate_of_interest;
                $interest_amount = number_format($fetch->interest_amount, 2);
                $message = $fetch->message;

                $stage_no  = $fetch->stage;
                $stat      = $fetch->status;
                $url       = 'finance/RXIL/banker_update/pending_bnk_update.php';
                $menuid    = getMenuById($con,$url);// provide menu id
                $table     = "fin_rxil_bankerupdate_histry";//details table name
                $fieldname = "bankerupdate_id";// parent id coulmn name in details table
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
                $request_amount = $fetch->value;
                $getfield_id = "approved_by";
                $statuscol = "app_status";
                $tblid     = 'id';
                $url       = 'finance/RXIL/banker_update/pending_bnk_update.php';
                $menuid    = getMenuById($con, $url); // provide menu id
                $table     = "fin_rxil_bankerupdate_histry"; // details table name
                $fieldname = "bankerupdate_id"; // parent id column name in details table
                $refid     = $fetch->xid; // parent id of main table
                $refcolmn  = "app_status";
                $getfield  = "stage_remark"; // to fetch approved by id from details table
                $stageColumnHistory = "stage_no";
                 //echo "<pre>";print_r($fetch);

                if ($stat == 0 || $stat == 2) {
                     
                     $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid,$request_amount, $empid,$table,$fieldname,$getfield_id,$statuscol,$tblid,$refid,$stageColumnHistory);
                     $color = 'color:Red';
                } else {
                     $data = statuswithother($con, 'fin_rxil_bankerupdate_histry', 'bankerupdate_id', $fetch->xid, $stat, 'approved_by');
                     $color = 'color:Green';
                } 

                // $lineData = array($slno,$fullname,$create,$companynm,$bnkname,$inv_amount,$doa.$credit_days,$due_date,$roi,$interest_amount,$message,$status,$data);
                $lineData = array($slno,$fullname,$create,$fetch->discount_req_no,$disc_req,$companynm,$bnkname,$req_amount,$limit_1,$limit_used_1,$limit_process_1,$limit_available_1,$doa,$credit_days,$due_date,$roi,$interest_amount,$message,$status,$data);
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