<?php 
$filename = "Transporter Payrequest.csv";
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
    $query = $_GET['query'];
    $search_input_all = $_GET['search_input_all'];
    $sortby =  " ORDER BY a.`id` DESC";
    $wherecon = "";
    if ($_GET["req_no"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND a.pr_num = '".$_GET["req_no"]."' ";
    }
    if ($_GET["organisation"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND a.organisation_id = '".$_GET["organisation"]."' ";
    }
    if ($_GET["reqby"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND a.payreq_by_id = '".$_GET["reqby"]."' ";
    }
    if ($_GET["partynm"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND a.party_name = '".$_GET["partynm"]."' ";
    }
    if ($_GET["project"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND a.project_id = '".$_GET["project"]."' ";
    }
    if ($_GET["subproj"] == '') {
        $wherecon .= "";
    } else {
         $wherecon .=" AND a.sub_prj = '".$_GET["subproj"]."' ";
    }
    
    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .= " AND DATE(a.payreq_dt) BETWEEN '" . $fdate . "' AND '" . $tdate . "'";
    }

    if (!empty($search_input_all)) {
    $possible_formats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d'];
    $is_date = false;

    foreach ($possible_formats as $format) {
        $date = DateTime::createFromFormat($format, $search_input_all);
        if ($date !== false && !array_sum($date::getLastErrors())) {
            $search_input_all1 = $date->format('Y-m-d');
            $query .= " AND (DATE(a.payreq_dt) = '" . $search_input_all1 . "')";

            $is_date = true;
            break; // Exit loop once a valid date is found
        }
    }

    if (!$is_date) {
        $query .= " AND (e.organisation LIKE '%" . $search_input_all . "%' 
        OR d.fullname LIKE '%" . $search_input_all . "%' 
        OR a.payreq_amt LIKE '%" . $search_input_all . "%' 
        OR b.pname LIKE '%" . $search_input_all . "%' 
        OR c.spname LIKE '%" . $search_input_all . "%' 
        OR a.order_num LIKE '%" . $search_input_all . "%' 
        OR a.pr_num LIKE '%" . $search_input_all . "%' 
        OR f.transport_name LIKE '%" . $search_input_all . "%' 
        OR a.amt_type LIKE '%" . $search_input_all . "%')";

    }
}
    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);
    $file = fopen($filename,"w");
    $lineData = array("sl no.","Request No","Organisation","Request By","Request Date","Request Amount","Amount Type","Party Name","Project Name","Sub-Project Name","Status","Status Details");

    fputcsv($file,$lineData);

    $sl=1;
    $i = 1;
    while($fetch = mysqli_fetch_object($result)){ 
        $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
        $sessionid = $_SESSION['ERP_SESS_ID'];

        $slno = $i;
        $pay_request_id = $fetch->pay_request_id;
        $amt_type = $fetch->amt_type;
        $id = $fetch->id;
        $organqry = mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id=$fetch->organisation_id");
        $organ = mysqli_fetch_object($organqry);
        $date_format = getDateFormat($con);
        $payreq_dt = date($date_format, strtotime($fetch->payreq_dt));

        $trnsqr = mysqli_query($con, "SELECT transport_name FROM `prj_transport` WHERE `id`='$fetch->party_name'");
        $trnsnm = mysqli_fetch_object($trnsqr);
        $cre_to = $trnsnm->transport_name;

        $fullname = getemployeedetails($con,$fetch->payreq_by_id);

        $getpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$fetch->project_id'");
        $pnm = mysqli_fetch_object($getpnm);
        $prj = $pnm->pname;

        $getspnm = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`=' $fetch->sub_prj'");
        $spnm = mysqli_fetch_object($getspnm);
        $sub_prj = $spnm->spname;
        if($tabId == '10') {
            $url = "finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php";
            $menuid = getMenuById($con, $url);
            $stage_no=$fetch->current_aprvl_stage;
            $stat = $fetch->payreq_status;
            $created_by=$fetch->payreq_by_id;
            $requestamt = $fetch->payreq_amt;
            $prj_id = $fetch->project_id;
            $subprj_id = $fetch->sub_prj;
            $table = 'fin_payreq_aprvl_msg';
            $fieldname = 'payreqid';
            $refid = $fetch->pay_request_id;
            $refcolmn = 'payreq_status';
            $stage_nm = 'reqaprvstg';
            $getfield_id ="stat_msg_by";
            $dept_id=getdeptid($con,$created_by);
            $orgn_id = $fetch->organisation_id;
            $group_id_nm = "group_id";
            $allpayreqid = "allpayreqid";
            $where = "$allpayreqid = '$refdata1' ORDER BY id DESC LIMIT 1";
            $group_id = getDbResult($con, $group_id_nm, $table, $where);
            $approver_array = [];
            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by,$table,$fieldname,$refid,$refcolmn,$stage_nm,$getfield_id,$orgn_id, $group_id_nm, $group_id);

            $approver_array[] = $approvar;
            $approver_values = explode(',', $approver_array[0]);
           
            if (in_array($sessionid, $approver_values)) {
                  $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $fetch->id, 'stage_remark', 'payreq_status');

                  $tblid = "id";
                  $stageColumnHistory = "reqaprvstg";
                  $dtlstable = "fin_payreq_aprvl_msg";
                  $dtlsrefidcol = "payreqid";
                  $refid = $fetch->pay_request_id;
                  $dtlsstatuscol = "payreq_status";
                  $getfield_id ="stat_msg_by";
                  $project_id = $fetch->project_id;
                  $subproj_id = $fetch->sub_prj;
                  $statusdetail = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id,$subproj_id, $dept_id,$requestamt, $created_by,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id, $group_id_nm , $group_id , 'fin_all_pay_request', 'payreq_status', 'current_aprvl_stage');

                $lineData = array($slno,$fetch->pr_num,$organ->organisation,$fullname,$payreq_dt,$fetch->payreq_amt,$amt_type,$cre_to,$prj,$sub_prj,$status,$statusdetail);

                fputcsv($file,$lineData);
                    $i++;
                }
            } else{
                $slno = $i;
                $table = "fin_payreq_aprvl_msg";
                $fieldname = "allpayreqid";
                $refid = $fetch->id;
                $stage_no = $fetch->current_aprvl_stage;
                $stat = $fetch->payreq_status;
                $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $fetch->id, 'stage_remark', 'payreq_status');
                        $statusdetail = statuswithother($con, $table, $fieldname, $refid, $stat, 'stat_msg_by');

                $lineData = array($slno,$fetch->pr_num,$organ->organisation,$fullname,$payreq_dt,$fetch->payreq_amt,$amt_type,$cre_to,$prj,$sub_prj,$status,$statusdetail);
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