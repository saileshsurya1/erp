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
    $lineData = array("sl no.","Request No","Organisation","Request By","Request Date","Request Amount(words)","Amount Type","Party Name","Project Name","Sub-Project Name","Status","Status Details","request for","created_on","Transporter name","credit limit","debit/credit balance","Billing Milestone","PO Number","Place From","Place To","Distance","Material","Material Weight","Service Type","Lorry Model","Dala Type","Carrying Capacity","Total Amount","Rate Per KM","Rate Per KG","Advance Percentage","Advance Amount","Final Amount","Message","Beneficiary Name","Sub Type","Account Type","Account Number","Bank Name","IFSC/SWIFT Code","Branch Name");

    fputcsv($file,$lineData);

    $sl=1;
    $i = 1;
    while($fetch = mysqli_fetch_object($result)){ 
        $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
        $sessionid = $_SESSION['ERP_SESS_ID'];

        $slno = $i;
        $pay_request_id = $fetch->pay_request_id;
        $amt_type = $fetch->amt_type;
        $refdata1 = $fetch->id;
        $orgnm = getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->organisation_id);
        $cre_to = getDtls($con, 'transport_name', 'prj_transport', 'id', $fetch->party_name);
        $prj = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
        $sub_prj = getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->sub_prj);
        $date_format = getDateFormat($con);
        $payreq_dt = date($date_format, strtotime($fetch->payreq_dt));
        $fullname = getemployeedetails($con,$fetch->payreq_by_id);
        $bms = getDtls($con, 'sub_bms', 'prj_sub_bms', 'id', $fetch->bms);
       
        $created = mysqli_query($con,"SELECT created_on FROM fin_payment_request WHERE id='$fetch->pay_request_id'");
        $created_fetch = mysqli_fetch_object($created);
        $created_on = date('d-m-Y H:i:s',strtotime($created_fetch->created_on));
        
        $details = mysqli_query($con,"SELECT * FROM fin_payment_request_transporter WHERE payreq_id=$pay_request_id");
        $details_fetch = mysqli_fetch_object($details);

        $amount = preg_replace("/[^0-9.]/", "", $fetch->payreq_amt);
        $amountinwords = convertToIndianCurrency((float)$amount);
        $reqamount =  $fetch->payreq_amt . " (" . $amountinwords . " Only /-) ";

        $id = $details_fetch->trnsprtnm;
        $partynm = 'transport_name';
        $pancol = 'pan';
        $tancol = 'tsnprt_tan';
        $lnkwith = 'prj_transport';
        $cre_to = getDebtorTypeDetails($con, $id,$partynm, $pancol, $tancol, $lnkwith, '');

        $bene_id = $details_fetch->trnsprtnm;
        $lnkwith = 'prj_transport';
        $subtypes = getSubtypeIds($con, $lnkwith);
        $details = getBeneficiaryDetails($con, $subtypes, $bene_id);
        $benenm = $details['beneficiary_name'];
        $subnm = $details['subtype_name'];
        $accty = $details['accunt_type'];
        $accnm = $details['account_no'];
        $bnknm = $details['bankname'];
        $ifsc = $details['ifsccode'];
        $branch = $details['branchname'];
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
            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by,$table,$fieldname,$refid,$refcolmn,$stage_nm,$getfield_id, $orgn_id, $group_id_nm, $group_id);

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

                $lineData = array($slno,$fetch->pr_num,$orgnm,$fullname,$payreq_dt,$reqamount,$amt_type,$cre_to,$prj,$sub_prj,$status,$statusdetail,$fetch->request_for,$created_on,$cre_to,$details_fetch->cr_lmt,$details_fetch->dt_cr_bal,$bms,$details_fetch->po_no,$details_fetch->plc_from,$details_fetch->place_to,$details_fetch->distance,$details_fetch->material,$details_fetch->mat_weight,$details_fetch->srvc_typ,$details_fetch->lorry_model,$details_fetch->dala_type,$details_fetch->carry_cap,$details_fetch->amount,$details_fetch->rate_per_km,$details_fetch->rate_per_kg,$details_fetch->adv_cent,$details_fetch->adv_amnt,$details_fetch->final_amnt,$details_fetch->reqmsg,$benenm,$subnm,$accty,$accnm,$bnknm,$ifsc,$branch);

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

                $lineData = array($slno,$fetch->pr_num,$orgnm,$fullname,$payreq_dt,$reqamount,$amt_type,$cre_to,$prj,$sub_prj,$status,$statusdetail,$fetch->request_for,$created_on,$cre_to,$details_fetch->cr_lmt,$details_fetch->dt_cr_bal,$bms,$details_fetch->po_no,$details_fetch->plc_from,$details_fetch->place_to,$details_fetch->distance,$details_fetch->material,$details_fetch->mat_weight,$details_fetch->srvc_typ,$details_fetch->lorry_model,$details_fetch->dala_type,$details_fetch->carry_cap,$details_fetch->amount,$details_fetch->rate_per_km,$details_fetch->rate_per_kg,$details_fetch->adv_cent,$details_fetch->adv_amnt,$details_fetch->final_amnt,$details_fetch->reqmsg,$benenm,$subnm,$accty,$accnm,$bnknm,$ifsc,$branch);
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
<?php
// for details of pan,department of party name
function getDebtorTypeDetails($con, $id,$partyColumn, $panColumn, $tanColumn, $lnkwith, $dbtrtype='') {
    $table = mysqli_real_escape_string($con, $lnkwith);

    $query_str = "SELECT id, `$partyColumn`, `$panColumn`, `$tanColumn`, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt FROM `$table` WHERE `status`='1' AND `id` = $id";

    if ($dbtrtype) {
        $query_str .= " AND group_subtype='" . mysqli_real_escape_string($con, $dbtrtype) . "'";
    }

    $query = mysqli_query($con, $query_str);

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $pan = '';
            if ($row['pan_or_tan_prefer'] == 0) {
                $pan = $row[$panColumn];
            } elseif ($row['pan_or_tan_prefer'] == 1) {
                $pan = $row[$tanColumn];
            }

            // Get state name
            $state = '';
            $getstate = mysqli_query($con, "SELECT sname FROM prj_state WHERE id='" . mysqli_real_escape_string($con, $row['supplyplace']) . "'");
            if ($statede = $getstate->fetch_object()) {
                $state = $statede->sname;
            }

            $phone = htmlspecialchars($row['bilphone']);
            $depart = htmlspecialchars($row['dprtmnt']);
            $partyName = htmlspecialchars($row[$partyColumn]);

            $employeedetails = $partyName."(".$pan.",".$state.",".$phone. "," . $depart . ")";
            return $employeedetails;
        }
    }
}

function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
  {
      $sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
       while ($fetchs = mysqli_fetch_object($sqlqry)) 
       {
             $returnfld = $fetchs->$scrchfld;
       }
       return $returnfld;
  }
?>