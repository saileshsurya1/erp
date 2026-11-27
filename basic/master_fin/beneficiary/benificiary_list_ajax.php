<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php'); /// dynamic approval 

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
    
require_once('comman_function.php');
date_default_timezone_set("Asia/Calcutta");
$sessionid=$_SESSION['ERP_SESS_ID'];
$action=$_REQUEST['action'];


//==========APPROVAL LIST DETAILS OF Beneficiary Account List ===

if($action=="benificiary_acunt_listdtls"){
    //print_r($_POST); exit;
    $tab_list = $_POST['tab_list'];
    $subtyp_id = $_POST['subtyp_id'];
    $benificry_id = $_POST['benificry_id'];
    $accunt_type = $_POST['accunt_type'];
    $bnk_nm = $_POST['bnk_nm'];
    $branch_nm = $_POST['branch_nm'];
    $menuid = $_POST['menuid'];
    
    $peding_stg = '';
    $table_data = '';
    $where_con = '';
    //===
    $maintable = "fin_beneficiary_accuntdtls";
    $histrytable = "fin_beneficiary_accunt_apvl";
    $mainstatus = "apvl_status"; //= main table
    $mainstage = "stage_no"; //= main table
    $maincreated_by = "created_by";

    $pending_count = gettotal_pendingcount($con, $maintable, $mainstatus, $mainstage, $menuid, '', $maincreated_by, $histrytable);
    
    //===
    if($subtyp_id =='' || $subtyp_id =='NULL'){
        $where_con .= "";
    }else{
        if($benificry_id =='' || $benificry_id =='NULL'){
        $where_con .= "";
        }else{
            $where_con .= " AND x.beneficiary_nm='".$benificry_id."'";
        }
        $where_con .= " AND x.subtype='".$subtyp_id."'";
    }
    /*if($benificry_id =='' || $benificry_id =='NULL'){
        $where_con .= "";
    }else{
        $where_con .= " AND x.beneficiary_nm='".$benificry_id."'";
    }*/
    if($accunt_type =='' || $accunt_type =='NULL'){
        $where_con .= "";
    }else{
        $where_con .= " AND x.accunt_type='".$accunt_type."'";
    }

    if($bnk_nm =='' || $bnk_nm =='NULL'){
        $where_con .= "";
    }else{
        //$where_con .= " AND x.banknm LIKE '%".$bnk_nm."%'";
        $where_con .= " AND x.banknm='".$bnk_nm."'";
    }
    if($branch_nm =='' || $branch_nm =='NULL'){
        $where_con .= "";
    }else{
        //$where_con .= " AND x.branchnam LIKE '%".$branch_nm."%'";
        $where_con .= " AND x.branchnam='".$branch_nm."'";
    }

    $result1 = mysqli_query($con,"SELECT x.id FROM `fin_beneficiary_accuntdtls` x WHERE x.entry_stats ='1' ".$where_con." ");
    $count_num = mysqli_num_rows($result1);
    //== get pending
    if ($pending_count[0] > 0) {

      $count_num2 = $pending_count[0];

      $peding_stg = " AND (x.`apvl_status`= '0' OR x.`apvl_status`= '2') ";
    }else{
       $count_num2 = 0; 
    }
    //== get approval
    $result1 = mysqli_query($con,"SELECT x.id FROM `fin_beneficiary_accuntdtls` x WHERE x.entry_stats='1' AND x.`apvl_status`='1' ".$where_con." ");
    $count_num3 = mysqli_num_rows($result1);

    //== get recheck
    $result1 = mysqli_query($con,"SELECT x.id FROM `fin_beneficiary_accuntdtls` x WHERE x.entry_stats='1' AND x.created_by='$sessionid' AND x.`apvl_status` IN ('3') ".$where_con." ");
    $count_num4 = mysqli_num_rows($result1);
    //== get reject
    $result1 = mysqli_query($con,"SELECT x.id FROM `fin_beneficiary_accuntdtls` x WHERE x.entry_stats='1' AND x.`apvl_status` IN ('6') ".$where_con." ");
    $count_num5 = mysqli_num_rows($result1);

    if($tab_list =="all_tab"){
        
        $result = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
            LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id
            LEFT JOIN `mstr_emp` z ON x.created_by=z.id
            WHERE x.entry_stats='1' ".$where_con." ORDER BY x.id DESC");
    }
    if($tab_list =="pending_tab"){
        
        $result = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
            LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id
            LEFT JOIN `mstr_emp` z ON x.created_by=z.id
            WHERE x.entry_stats='1' ".$peding_stg." ".$where_con." ORDER BY x.id DESC");   
        
    }
    if($tab_list =="approval_tab"){
        
        $result = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
            LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id
            LEFT JOIN `mstr_emp` z ON x.created_by=z.id
            WHERE x.entry_stats='1' AND x.apvl_status IN ('1') ".$where_con." ORDER BY x.id DESC");
        
    }
    if($tab_list =="recheck_tab"){
        $result = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
            LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id
            LEFT JOIN `mstr_emp` z ON x.created_by=z.id
            WHERE x.entry_stats='1' AND x.created_by='$sessionid' AND x.apvl_status IN ('3') ".$where_con." ORDER BY x.id DESC");
        
    }
    if($tab_list =="reject_tab"){

        $result = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
            LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id
            LEFT JOIN `mstr_emp` z ON x.created_by=z.id
            WHERE x.entry_stats='1' AND x.apvl_status IN ('6') ".$where_con." ORDER BY x.id DESC");
        
    }
    $table_data .='<div class="tab-pane fade in active" id="'.$tab_list.'">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover w-100" id="listing_reqtab">
                                <thead class="bg-dark">
                                    <tr> 
                                        <th>Sl.No.</th>
                                        <th>Beneficiary Name</th>
                                        <th>Employee Code</th>
                                        <th>SubType</th>
                                        <th>Account Type</th>
                                        <th>Account Number</th>
                                        <th>Bank Name</th>
                                        <th>IFSC/SWIFT Code</th>
                                        <th>Branch Name</th>
                                        <th>Benecode</th>
                                        <th>From Where</th>
                                        <th>Api Status</th>
                                        <th>Bulk Import</th>
                                        <th>Upload Unique ID</th>
                                        <th>Import id</th>
                                        <th>Status</th>
                                        <th>Pending With</th>
                                        <th>View</th>
                                    </tr>
                                </thead>
                                <tbody>';
                                    
                                    if($result->num_rows > 0 ){
                                        // -- get duplicate account no. --
                                        $account_count = []; // 
                                        while($tmp = mysqli_fetch_object($result)){
                                            $accno = trim($tmp->account_no); 
                                            if ($accno != '') {
                                                $account_count[$accno] = isset($account_count[$accno]) ? $account_count[$accno] + 1 : 1;
                                            }
                                        }
                                        
                                        // reset pointer to use same data
                                        mysqli_data_seek($result, 0);
                                        
                                        $i= 0;
                                        $x = 1;
                                        while($ftch_dtls = $result->fetch_object()){
                                            $i++;
                                            $id = $ftch_dtls->id; 
                                            $subtype = $ftch_dtls->subtype; 
                                            $beneficiary_nmid = $ftch_dtls->beneficiary_nm;
                                            if($ftch_dtls->import_type == '1'){
                                                $import_type = 'Yes';
                                                
                                            }else{
                                                $import_type = 'No';
                                            }
                                            $beneficiary_un_id = $ftch_dtls->bulk_beneficiary_nm_un ? $ftch_dtls->bulk_beneficiary_nm_un : "Not Available";
                                            $subtype_name = $ftch_dtls->subtypenm;
                                            $account_type = $ftch_dtls->accunt_type;
                                            $account_no = $ftch_dtls->account_no;
                                            $banknm = $ftch_dtls->banknm;
                                            $branchnam = $ftch_dtls->branchnam;
                                            $apvl_status = $ftch_dtls->apvl_status;
                                            $stage_no = $ftch_dtls->stage_no;
                                            $created_by = $ftch_dtls->created_by;
                                            $creation_on = $ftch_dtls->creation_on;
                                            $deptid = getdeptid($con, $created_by);
                                            // --- color for duplicate account ---
                                            $color_data = (isset($account_count[$account_no]) && $account_count[$account_no] > 1) ? "style='color:red;font-weight:bold;cursor:pointer;' title='Duplicate Account No'" : "";

                                            //$benecode = $ftch_dtls->benecode ? $ftch_dtls->benecode : 'Not Available';
                                            $apistatus = $ftch_dtls->api_message ? $ftch_dtls->api_message : 'Not Available';

                                            //---check from where 
                                            $from_where_data = $ftch_dtls->from_where;
                                            if ($from_where_data == '1') {
                                                $check_from = 'Operator';
                                            } else if ($from_where_data == '2') {
                                                $check_from = 'Supplier';
                                            } else if ($from_where_data == '4') {
                                                $check_from = 'Vendor';
                                            } else if ($from_where_data == '5') {
                                                $check_from = 'Transporter';
                                            } else if ($from_where_data == '6') {
                                                $check_from = 'Hr';
                                            } else if ($from_where_data == '7') {
                                                $check_from = 'Customer';
                                            } else if ($from_where_data == '8') {
                                                $check_from = 'Others';
                                            } else {
                                                $check_from = 'Direct Request';
                                            }

                                            //== Benificiary name
                                            $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
                                            $res = mysqli_fetch_object($sql);
                                            $lnkwith=$res->lnkwith;
                                            $col_nm=$res->col_nm;
                                            if ($lnkwith == 'Indivisual') {
                                                $col_nm = 'trnscto';
                                                $lnkwith = "fin_payment_entry";// replace with actual column name
                                            }
                                            
                                            $vendor_type = '';
                                            if($lnkwith=='prj_vendor'){
                                                $vendor_type_res = mysqli_fetch_object(mysqli_query($con, "SELECT vendor_type FROM $lnkwith WHERE `id`='$beneficiary_nmid'"));
                                                $vendor_types = $vendor_type_res->vendor_type;
                                                if($vendor_types=='Chnl_prtnr'){
                                                    $vendor_type = "<br><span style='color:red;'>(Channel Partner)</span>";
                                                }else{
                                                    $vendor_type = "";
                                                }
                                            }
                                            
                                            if($lnkwith == 'mstr_emp'){
                                                $sqlEmp = "SELECT x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id WHERE x.ref_id = 0 AND y.id = '" . $beneficiary_nmid . "' UNION  SELECT x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id WHERE x.ref_id <> 0 AND y.id = '" . $beneficiary_nmid . "'";
                                                $empRes = mysqli_query($con, $sqlEmp);
                                                if ($empData = mysqli_fetch_object($empRes)) {
                                                    $employee_code = !empty($empData->employee_id) ? $empData->employee_id : 'NA';
                                                } else {
                                                    $employee_code = "Not Available";
                                                }
                                            }else if($lnkwith == 'prj_supplier'){
                                                $employee_code = 'ErpSup_'.$beneficiary_nmid;
                                            }else if($lnkwith == 'prj_vendor'){
                                                $employee_code = 'ErpVen_'.$beneficiary_nmid;
                                            }else if($lnkwith == 'prj_transport'){
                                                $employee_code = 'ErpTra_'.$beneficiary_nmid;
                                            }else if($lnkwith == 'fin_customers'){
                                                $employee_code = 'ERPCUS_'.$beneficiary_nmid;
                                            }else if($lnkwith == 'prj_creditor'){
                                                $employee_code = 'ErpOth_'.$beneficiary_nmid;
                                            }else{
                                                $employee_code = "Not Available";
                                            }
                                            $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
                                            $fthbnficiary = mysqli_fetch_object($gtbnficiary);
                                            $benificiary_name = $fthbnficiary->$col_nm;
                                            //==IFSC/Swift Code
                                            if($ftch_dtls->accunt_type == 'Domestic')$code = $ftch_dtls->domtic_ifsc;
                                            if($ftch_dtls->accunt_type == 'International')$code = $ftch_dtls->swift_code;
                                            // function to generate 
                                            $benecode_BatchIndsnd = ''; 
                                            //---Check if IndusInd batch details exist for this row
                                            $get_beneqry = mysqli_query($con, "SELECT `id`,`bene_req_id` FROM `fin_beneficiary_bencode_details` WHERE `bene_req_id`='$id'");
                                            if ($get_beneqry && mysqli_num_rows($get_beneqry) == 0 && $apvl_status=='1') {
                                                $benecode_BatchIndsnd = '<a class="btn btn-info mr-1" onclick="generateBene_batchindusind(\''.$beneficiary_nmid.'\', \''.$account_no.'\', \''.$code.'\', \''.$banknm.'\', \''.$subtype.'\', \''.$id.'\')" style="cursor:pointer; font-size:12px">Generate (IndusInd Batch)</a>';
                                            }
                                            //-----New 18.08.2026
                                            //display based on benecode and session
                                            if (empty($ftch_dtls->benecode)) {
                                                if ($sessionid == '520') {
                                                    $benecode = '<a class="btn btn-primary mr-1" onclick="generateBene(\''.$account_no.'\', \''.$code.'\', \''.$banknm.'\', \''.$beneficiary_nmid.'\', \''.$subtype.'\')" style="cursor:pointer; font-size:12px">Generate</a>' . $benecode_BatchIndsnd;
                                                } else {
                                                    $benecode = "Not Available";
                                                }
                                            } else {
                                                $benecode = $ftch_dtls->benecode;
                                                if ($sessionid == '520') { 
                                                    $benecode .= ' ' . $benecode_BatchIndsnd; 
                                                }
                                            }
                                            //------Old 
                                            /*if($ftch_dtls->benecode == '' && $sessionid == '520'){
                                                $benecode = '<a class="btn btn-primary mr-1" onclick="generateBene(\''.$account_no.'\', \''.$code.'\', \''.$banknm.'\', \''.$beneficiary_nmid.'\', \''.$subtype.'\')" style="cursor:pointer; font-size:12px">Generate</a>';
                                            }else if($ftch_dtls->benecode == ''){
                                                $benecode = "Not Available";
                                            }else{
                                                $benecode = $ftch_dtls->benecode;
                                            }*/
                                            //=pending with======
                                            $history_fornid = 'benficary_acunt_id'; //= history table foran id
                                            $histry_apvlid = 'aprvl_id'; //= history table
                                            $histry_act_status = 'act_status'; //= history table
                                            $histry_remrk = "remarks"; //history table 

                                            if ($apvl_status == 0 || $apvl_status == 2) {
                                                //$data =  payliststatuswith($con, $menuid, $stage_no, $apvl_status, '', '', $deptid, '', $created_by);
                                                $data =  payliststatuswith($con, $menuid, $stage_no, $apvl_status, $project_id = '',  $subproj_id = '', $deptid, $request_amount = '', $created_by, $histrytable, $history_fornid, $dtlsapprovercol = "aprvl_id", $histry_act_status, $tblid = "id", $id, $stageColumnHistory = 'aprvl_stage');
                                                $color = 'color:Orange';
                                            } else {
                                                $data = statuswithother($con, $histrytable, $history_fornid, $id, $apvl_status, $histry_apvlid);
                                                if($apvl_status == 1)$color = 'color:Green';
                                                if($apvl_status == 3)$color = 'color:blue';
                                                if($apvl_status == 6)$color = 'color:red';
                                            }
                                            //= status
                                            if($apvl_status == '0'){
                                                $stat = 'Request Raised';
                                                $color = 'color:Orange';
                                            }else{
                                                $stat =  getstatus($con,$histrytable,$history_fornid,$id,$histry_remrk,$histry_act_status);
                                                if($apvl_status == 1)$color = 'color:Green';
                                                if($apvl_status == 2)$color = 'color:Orange';
                                                if($apvl_status == 3)$color = 'color:blue';
                                                if($apvl_status == 6)$color = 'color:red';
                                            }
                                            if($tab_list =="recheck_tab"){
                                                if($apvl_status == '3' && ($created_by==$sessionid)){
                                                    $rechhtml = '<a href="addbeneficiary_accunt.php?id='.$id.'&menuid='.$menuid.' " class="text-decoration-none"><button type="button" class="btn btn-warning mb-1 mr-1"><i class="fa fa-eye"></i> Edit</button></a>';
                                                }else{
                                                    $rechhtml='';
                                                }
                                            }
                                            if(($apvl_status == '0' || $apvl_status == '3') && ($created_by==$sessionid || $sessionid =='520' || $sessionid == '20' || $sessionid == '87')){
                                                $edithtml = '<a href="addbeneficiary_accunt.php?id='.$id.'&menuid='.$menuid.' " class="text-decoration-none">
                                                <button type="button" class="btn btn-warning mb-1 mr-1"><i class="fa fa-eye"></i> Edit</button></a>';
                                            }else{ 
                                                $edithtml = ''; 

                                                if($id == '5032' && in_array($sessionid, ['520','20'])){
                                                    $edithtml = '<a href="addbeneficiary_accunt.php?id='.$id.'&menuid='.$menuid.'" class="text-decoration-none">
                                                    <button type="button" class="btn btn-warning mb-1 mr-1">
                                                    <i class="fa fa-eye"></i> Edit</button></a>';
                                                }
                                            }
                                            $action_html = '<a href="view_beneficiary_accunt.php?id='.$id.'&menu_id='.$menuid.' " class="text-decoration-none" target="_blank">
                                                <button type="button" class="btn btn-primary mb-1 mr-1"><i class="fa fa-eye"></i> View</button></a>';
                                            $all_action = $action_html .''.$edithtml;
                                            //Active inactive code
                                            if ($lnkwith == 'mstr_emp') {
                                                $gtbnficiary = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$beneficiary_nmid' AND status = '0'");
                                                $gtbnficiary1 = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$beneficiary_nmid'");
                                                $rslt_gtbnficiary = mysqli_fetch_object($gtbnficiary1);
                                                $empIds = $rslt_gtbnficiary->id;
                                                $sqlEmp1 = "SELECT x.id AS empID, x.position AS desig, y.fullname AS name,d.dept_name, x.employee_id, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.id = '" . $empIds . "' UNION  SELECT x.id AS empID,x.position AS desig, x.emp_name AS name,d.dept_name,x.employee_id,y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '" . $empIds . "'";
                                                $empRes1 = mysqli_query($con, $sqlEmp1);
                                                $empData1 = mysqli_fetch_object($empRes1);
                                                if (mysqli_num_rows($empRes1)) {
                                                    $mstr_emp = "(" . (!empty($empData1->dept_name) ? $empData1->dept_name : 'NA') . ", " . (!empty($empData1->desig) ? $empData1->desig : 'NA') . ", " . (!empty($empData1->employee_id) ? $empData1->employee_id : 'NA') . ")";
                                                } else {
                                                    $mstr_emp = "(Not Available)";
                                                }
                                                if (mysqli_num_rows($gtbnficiary) > 0) {
                                                    $active_status = $mstr_emp . '(Resigned)';
                                                } else {
                                                    $active_status = $mstr_emp . '(Active)';
                                                }
                                            } else {
                                                $active_status = '';
                                            }

                                            

                                            //- all tab 
                                            if($tab_list =="all_tab" || $tab_list =="approval_tab" || $tab_list =="recheck_tab" || $tab_list =="reject_tab"){
                                                $table_data .='
                                                <tr>
                                                    <td>'.$i.'</td>
                                                    <td>'.$benificiary_name.' '.$active_status.'</td>
                                                    <td>'.$employee_code.'</td>
                                                    <td>'.$subtype_name.$vendor_type.'</td>
                                                    <td>'.$account_type.'</td>
                                                    <td '.$color_data.'>'.$account_no.'</td>
                                                    <td>'.$banknm.'</td>
                                                    <td>'.$code.'</td>
                                                    <td>'.$branchnam.'</td>
                                                    <td>'.$benecode.'</td>
                                                    <td>
                                                        <span style="color:green;">' . $check_from . '</span>
                                                    </td>
                                                    <td>'.$apistatus.'</td>
                                                    <td>'.$import_type.'</td>
                                                    <td>'.$beneficiary_un_id.'</td><td>'.$ftch_dtls->import_id.'</td>
                                                    <td>
                                                        <span style="'.$color.'"><b>'.$stat.'</b></span>
                                                    </td>
                                                    <td>
                                                        <span style="'.$color.'"><b>'.$data.'</b></span>
                                                    </td>
                                                    <td>'.$all_action.''.$rechhtml.'</td>
                                                </tr>';
                                            }
                                            //-Only for pending tab
                                            if($tab_list =="pending_tab"){

                                                //$approver =  checkbutton($con, $menuid, $stage_no, $apvl_status, '', '', $deptid, "", $histrytable='', $history_fornid='', $id='', $histry_apvlid='', $histry_act_status='', $created_by);
                                                //$appr_arr = explode(",", $approver);
                                                $appr_arr = pendingcount($con,$stage_no,$apvl_status,$creation_on,$menuid,$created_by);
                                                if(in_array($sessionid,$appr_arr) && ($apvl_status == 0 || $apvl_status == 2)){
                                                    $table_data .='
                                                    <tr>
                                                        <td>'.$x.'</td>
                                                        <td>'.$benificiary_name.'</td>
                                                        <td>'.$employee_code.'</td>
                                                        <td>'.$subtype_name.$vendor_type.'</td>
                                                        <td>'.$account_type.'</td>
                                                        <td>'.$account_no.'</td>
                                                        <td>'.$banknm.'</td>
                                                        <td>'.$code.'</td>
                                                        <td>'.$branchnam.'</td>
                                                        <td>'.$benecode.'</td>
                                                        <td>
                                                            <span style="color:green;">' . $check_from . '</span>
                                                        </td>
                                                        <td>'.$apistatus.'</td>
                                                        <td>'.$import_type.'</td><td>'.$beneficiary_un_id.'</td><td>'.$ftch_dtls->import_id.'</td>
                                                        <td>
                                                            <span style="'.$color.'"><b>'.$stat.'</b></span>
                                                        </td>
                                                        <td>
                                                            <span style="'.$color.'"><b>'.$data.'</b></span>
                                                        </td>
                                                        <td>'.$all_action.'</td>
                                                    </tr>';
                                                    $x++;
                                                }

                                            }
                                        }
                                    }
                 $table_data .='</tbody>
                           </table>
                        </div>
                    </div>';
                                
    echo $table_data."*".$count_num ."*".$count_num2."*".$count_num3."*".$count_num4."*".$count_num5;
    //echo $table_data;
    //echo $count_num ;
}

//== beneficiary list ===
if($action =="beneficiary_all_list"){
    //print_r($_POST);

    $limit = $_POST['limit'];
    $page = 1;
    if($_POST['page']){
        if($_POST['page'] > 1)
        {
          $start = (($_POST['page'] - 1) * $limit);
          $page = $_POST['page'];
        }else{
          $start = 0;
        }
    } else if(isset($_SESSION['pgNum'])){
        if($_POST['start']==0){
            $start = 0;
        }else{
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
        }
    }else{
        $start = 0;
    }

    $response = array();
    $query = $_POST['query'];
    $pageName = $_POST['pageName'];

    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;

    $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

    $statement = mysqli_query($con, $query);
    //$statement->execute(); 
    $total_data = mysqli_num_rows($statement);

    $statement = mysqli_query($con, $filter_query);
    //$statement->execute();

    $total_filter_data = mysqli_num_rows($statement);

    $output ="";
    $output1 ="";
    //From here changes start as per requirment
    if($total_data > 0){ 
        $i = $start + 1;
        while($result = mysqli_fetch_object($statement)){
            $id = $result->id; 
            $subtype = $result->subtype; 
            $beneficiary_nmid = $result->beneficiary_nm; 
            $subtype_name = $result->subtypenm;
            $account_type = $result->accunt_type;
            $account_no = $result->account_no;
            $banknm = $result->banknm;
            $branchnam = $result->branchnam;
            if($result->status == '1'){
                $status = 'Active';
            }elseif($result->status == '0'){
                $status = 'InActive';
            }
            if($result->primry_ac_stus == '1'){
                $primaryacc = 'Primary Account';
                $prcolor = 'Blue';
            }else{
                $primaryacc = 'Not Primary Account';
                $prcolor = '';
            }
            

            //== Benificiary name
            $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
            $res = $sql->fetch_object();
            $lnkwith=$res->lnkwith;
            $col_nm=$res->col_nm;
            
            $vendor_type = '';
            if($lnkwith=='prj_vendor'){
                $vendor_type_res = mysqli_fetch_object(mysqli_query($con, "SELECT vendor_type FROM $lnkwith WHERE `id`='$beneficiary_nmid'"));
                $vendor_types = $vendor_type_res->vendor_type;
                if($vendor_types=='Chnl_prtnr'){
                    $vendor_type = "<br><span style='color:red;'>(Channel Partner)</span>";
                }else{
                    $vendor_type = "";
                }
            }

            $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
            $fthbnficiary = $gtbnficiary->fetch_object();
            $benificiary_name = $fthbnficiary->$col_nm;

            //==IFSC/Swift Code
            if($result->accunt_type == 'Domestic')$code = $result->domtic_ifsc;
            if($result->accunt_type == 'International')$code =$result->swift_code;
            if($lnkwith == 'mstr_emp'){
                $sqlEmp = "SELECT x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id WHERE x.ref_id = 0 AND y.id = '" . $beneficiary_nmid . "' UNION  SELECT x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id WHERE x.ref_id <> 0 AND y.id = '" . $beneficiary_nmid . "'";
                $empRes = mysqli_query($con, $sqlEmp);
                if ($empData = mysqli_fetch_object($empRes)) {
                    $employee_code = !empty($empData->employee_id) ? $empData->employee_id : 'NA';
                } else {
                    $employee_code = "Not Available";
                }
            }else if($lnkwith == 'prj_supplier'){
                $employee_code = 'ErpSup_'.$beneficiary_nmid;
            }else if($lnkwith == 'prj_vendor'){
                $employee_code = 'ErpVen_'.$beneficiary_nmid;
            }else if($lnkwith == 'prj_transport'){
                $employee_code = 'ErpTra_'.$beneficiary_nmid;
            }else if($lnkwith == 'fin_customers'){
                $employee_code = 'ERPCUS_'.$beneficiary_nmid;
            }else if($lnkwith == 'prj_creditor'){
                $employee_code = 'ErpOth_'.$beneficiary_nmid;
            }else{
                $employee_code = "Not Available";
            }
            $action_html = '<a href="beneficiary_listdtls.php?btyp_id='.$subtype.'&bnm_id='.$beneficiary_nmid.' " style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';

            $output .= '<tr>
                <td>'.$i.'</td>
                <td>'.$benificiary_name.$vendor_type.'</td>
                <td>'.$employee_code.'</td>
                <td>'.$subtype_name.'</td>
                <td>'.$account_type.'</td>
                <td>'.$account_no.'</td>
                <td>'.$banknm.'</td>
                <td>'.$code.'</td>
                <td>'.$branchnam.'</td>
                <td>'. $status.'</td> 
                <td style="color:'.$prcolor.';font-weight: 800;">'.$primaryacc.'</td> 
                <td>'.$action_html.'</td> 
            </tr>';  
            $i++;
        }
    }else{
        $output .='<tr><td colspan="9"><center>NO Records Found</center></td></tr>';
    }
    //changes end here 

    $end = $limit * $page;
    $string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";

    $output1 .= '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
        <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
            <div class="pagination-container">
                <nav>
                    <ul class="pagination">';

                        $total_links = ceil($total_data/$limit);
                        $previous_link = '';
                        $next_link = '';
                        $page_link = '';

                        //echo $total_links;

                        if($total_links > 4)
                        {
                            if($page < 5)
                            {
                                for($count = 1; $count <= 5; $count++)
                                {
                                    $page_array[] = $count;
                                }
                                $page_array[] = '...';
                                $page_array[] = $total_links;
                            }
                            else
                            {
                                $end_limit = $total_links - 5;
                                if($page > $end_limit)
                                {
                                    $page_array[] = 1;
                                    $page_array[] = '...';
                                    for($count = $end_limit; $count <= $total_links; $count++)
                                    {
                                        $page_array[] = $count;
                                    }
                                }else{
                                    $page_array[] = 1;
                                    $page_array[] = '...';
                                    for($count = $page - 1; $count <= $page + 1; $count++)
                                    {
                                        $page_array[] = $count;
                                    }
                                    $page_array[] = '...';
                                    $page_array[] = $total_links;
                                }
                            }
                        }
                        else
                        {  
                            for($count = 1; $count <= $total_links; $count++)
                            {
                                $page_array[] = $count;
                            }
                        }

                        for($count = 0; $count < count($page_array); $count++)
                        { 
                            if($page == $page_array[$count])
                            {
                                $page_link .= '
                                <li class="page-item active">
                                  <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
                                </li>';

                                $previous_id = $page_array[$count] - 1;
                                if($previous_id > 0)
                                {
                                    $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
                                }else{
                                    $previous_link = '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">Previous</a>
                                    </li>
                                  ';
                                }
                                $next_id = $page_array[$count] + 1;
                                if($next_id >= $total_links)
                                {
                                    $next_link = '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">Next</a>
                                    </li>';
                                }
                                else
                                {
                                    $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
                                }
                            }else{
                                if($page_array[$count] == '...')
                                {
                                    $page_link .= '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">...</a>
                                    </li>';
                                }
                                else
                                {
                                    $page_link .= '
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>';
                                }
                            }  
                        }

                        $output1 .= $previous_link . $page_link . $next_link;
                        $output1 .= '
                    </ul>
                </nav>
            </div>
        </div>';

    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);

}
?>
