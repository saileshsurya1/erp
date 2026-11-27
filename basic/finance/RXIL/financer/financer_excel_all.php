<?php 
$filename = "Financer_all_dtls.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php'); 
include "financer_common_function.php";
?>
 <?php
 if (isset($_GET['tabValue'])){
    $tabId = $_GET["tabValue"];
    $status = $_GET["status"];
    $query = base64_decode($_GET['query']);
    $search_input_all = $_GET['search_input_all'];
    $sortby =  " ORDER BY x.`id` DESC";
    $wherecon = "";
    if ($_GET["req_no"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.id = '".$_GET["req_no"]."' ";
    }
    if ($_GET["organisation"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.orgnz_id = '".$_GET["organisation"]."' ";
    }
    if ($_GET["financer"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.financer_id = '".$_GET["financer"]."' ";
    }
    if ($_GET["total_amount"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.id = '".$_GET["total_amount"]."' ";
    }
    if ($_GET["creatby"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND x.created_by = '".$_GET["creatby"]."' ";
    }
    if ($_GET["status"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND x.status IN ($status) ";
    }

    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .= " AND DATE(x.created_dt) BETWEEN '" . $fromDate . "' AND '" . $toDate . "'";


        //echo "$wherecon";exit;
    }

    if (!empty($search_input_all)) {
    $possible_formats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d'];
    $is_date = false;

    foreach ($possible_formats as $format) {
        $date = DateTime::createFromFormat($format, $search_input_all);
        if ($date !== false && !array_sum($date::getLastErrors())) {
            $search_input_all1 = $date->format('Y-m-d');
            $query .= " AND (DATE(x.created_dt) = '" . $search_input_all1 . "' OR DATE(x.valid_dt) = '" . $search_input_all1 . "' OR DATE(x.valid_upto) = '" . $search_input_all1 . "')";

            $is_date = true;
            break; // Exit loop once a valid date is found
        }
    }

    if (!$is_date) {
        $query .= " AND (c.organisation LIKE '%" . $search_input_all . "%' OR y.companynm LIKE '%" . $search_input_all . "%' OR x.total_amount LIKE '%" . $search_input_all . "%' OR b.fullname LIKE '%" . $search_input_all . "%')";

    }
}

    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);
    $filename = "Bank Limit.csv";

    $file = fopen($filename,"w");
   
    $lineData = array("sl no.","Created By","Created On","Financer Req No","Organisation","Financer","Valid From","Valid Upto","Status","Status By","Bank Name","Limit","Total Amount","Amount in words");

    fputcsv($file,$lineData);

    $sl=1;
    $created_by = $_SESSION['ERP_SESS_ID'];
    $i = 1;
    while($fetch = mysqli_fetch_object($result)){ 
        $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
        if($tabId == '0') {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = 'finance/RXIL/financer/mng_financer.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->stage_no;
            $stat = $fetch->status;
            $createddate = $fetch->created_dt;
            $created_by=$fetch->created_by;
            $requestamt = $fetch->total_amount;
            $prj_id = '';
            $subprj_id = '';
            $table = 'fin_rxil_financer_histry';
            $fieldname = 'financer_id';
            $refid = $fetch->xid;
            $refcolmn = 'app_status';
            $stage_nm = 'stage_no';
            $getfield_id ="approved_by";
            $dept_id=getdeptid($con,$created_by);
            $approver_array = [];
            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by,$table,$fieldname,$refid,$refcolmn,$stage_nm,$getfield_id);
            $approver_array[] = $approvar;
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                $slno = $i;
                $organ = $fetch->organisation;
                $financer = $fetch->companynm;
                $req_amount = number_format($fetch->total_amount, 2);
                $valid_from = date('d-m-Y', strtotime($fetch->valid_dt));
                $valid_upto = date('d-m-Y', strtotime($fetch->valid_upto));
                $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_dt));
                $fullname = $fetch->fullname;
                $req_no = "Financer Req No ".$fetch->xid;

                $empid     = $fetch->created_by;
                $deptid    = getdeptid($con, $empid);
                $stage_no  = $fetch->stage_no;
                $stat      = $fetch->status;
                $project_id = '';
                $subproj_id = '';
                $request_amount = $fetch->total_amount;
                $getfield_id = "approved_by";
                $statuscol = "app_status";
                $tblid     = 'id';
                $url       = 'finance/RXIL/financer/mng_financer.php';
                $menuid    = getMenuById($con, $url); // provide menu id
                $table     = "fin_rxil_financer_histry"; // details table name
                $fieldname = "financer_id"; // parent id column name in details table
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
                    $data = statuswithother($con, 'fin_rxil_financer_histry', 'financer_id', $refid, $stat, 'approved_by');
                }
                $qry = mysqli_query($con, "SELECT d.bank_id, d.limit_val, b.bankname 
                           FROM fin_rxil_financer_dtls d 
                           JOIN fin_bankname b ON d.bank_id = b.id 
                           WHERE d.financer_id = $fetch->xid");

                $totalLimit = 0; 

                while ($row = mysqli_fetch_object($qry)) {
                    $bankname = htmlspecialchars($row->bankname);
                    $limit = $row->limit_val;
                    $totalLimit += $limit; 
                

                $limit_words = convert_number_to_words($totalLimit);


                $lineData = array($slno,$fullname,$created_on,$req_no,$organ,$financer,$req_amount,$valid_from,$valid_upto,$status,$data,$bankname,$limit,$req_amount,$limit_words);
                fputcsv($file,$lineData);
                }
                $i++;
            }
            } else{
                $slno = $i;
                $organ = $fetch->organisation;
                $financer = $fetch->companynm;
                $req_amount = number_format($fetch->total_amount, 2);
                $valid_from = date('d-m-Y', strtotime($fetch->valid_dt));
                $valid_upto = date('d-m-Y', strtotime($fetch->valid_upto));
                $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_dt));
                $fullname = $fetch->fullname;
                $req_no = "Financer Req No ".$fetch->xid;

                $stat = $fetch->status;
                $url = 'finance/RXIL/financer/mng_financer.php';
                $menuid = getMenuById($con, $url);
                $table = "fin_rxil_financer_histry";
                $fieldname = "financer_id";
                $refid = $fetch->xid;
                $refcolmn = "app_status";
                $getfield = "stage_remark";

                if ($stat == '0') {
                    $status = 'Request Raised';
                    $color = 'color:Orange';
                } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    $color = 'color:green';
                }

                $empid = $fetch->created_by;
                $deptid = getdeptid($con, $empid);
                $request_amount = $fetch->total_amount;
                $getfield_id = "approved_by";
                $statuscol = "app_status";
                $tblid = 'id';
                $stageColumnHistory = "stage_no";

                if ($stat == 0 || $stat == 2) {
                    $data = payliststatuswith($con, $menuid, $fetch->stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stageColumnHistory);
                    $color = 'color:Red';
                } else {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, 'approved_by');
                    $color = 'color:Green';
                }

                 $qry = mysqli_query($con, "SELECT d.bank_id, d.limit_val, b.bankname 
                           FROM fin_rxil_financer_dtls d 
                           JOIN fin_bankname b ON d.bank_id = b.id 
                           WHERE d.financer_id = $fetch->xid");

                $totalLimit = 0; 

                while ($row = mysqli_fetch_object($qry)) {
                    $bankname = htmlspecialchars($row->bankname);
                    $limit = $row->limit_val;
                    $totalLimit += $limit; 
                

                $limit_words = convert_number_to_words($totalLimit);

                    $lineData = array($slno,$fullname,$created_on,$req_no,$organ,$financer,$valid_from,$valid_upto,$status,$data,$bankname,$limit,$req_amount,$limit_words);
                    fputcsv($file, $lineData);
                }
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