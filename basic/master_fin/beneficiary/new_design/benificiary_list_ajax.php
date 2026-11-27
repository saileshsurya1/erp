<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
require_once('comman_function.php');
date_default_timezone_set("Asia/Calcutta");
$sessionid=$_SESSION['ERP_SESS_ID'];
$action=$_REQUEST['action'];

//////////////////////////////////////////////////////
if($action=="beneficiary_all_list1"){
    //print_r($_POST); exit;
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
    //$query = $_POST['query'];
    $pageName = $_POST['pageName'];

    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;

    $tab_list = $_POST['tab_data1'];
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
    if ($pending_count[0] > 0) {
      $peding_stg1 = $pending_count[0];
      $peding_stg = " AND x.`stage_no`= '$pending_count[1]' AND (x.`apvl_status`= '0' OR x.`apvl_status`= '2') ";
    } else {
      $peding_stg1=0;
      $peding_stg = " AND x.created_by='$sessionid' AND x.`apvl_status` IN ('0','2') ";
    }
    //===
    if($subtyp_id =='' || $subtyp_id =='NULL'){
        $where_con .= "";
    }else{
        $where_con .= " AND x.subtype='".$subtyp_id."'";
    }
    if($benificry_id =='' || $benificry_id =='NULL'){
        $where_con .= "";
    }else{
        $where_con .= " AND x.beneficiary_nm='".$benificry_id."'";
    }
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
    //$result1 = mysqli_query($con,"SELECT x.id FROM `fin_beneficiary_accuntdtls` x WHERE x.entry_stats='1' ".$peding_stg." ".$where_con." ");
    //if($peding_stg!='')$count_num2 = mysqli_num_rows($result1);
    //else $count_num2 = 0;
    $count_num2 = $peding_stg1;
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
            WHERE x.entry_stats='1' ".$where_con." ORDER BY x.id DESC LIMIT ".$start.", ".$limit." ");
    }
    if($tab_list =="pending_tab"){
        $result = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
            LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id
            LEFT JOIN `mstr_emp` z ON x.created_by=z.id
            WHERE x.entry_stats='1' ".$peding_stg." ".$where_con." ORDER BY x.id DESC LIMIT ".$start.", ".$limit."");
        
    }
    if($tab_list =="approval_tab"){
        
        $result = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
            LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id
            LEFT JOIN `mstr_emp` z ON x.created_by=z.id
            WHERE x.entry_stats='1' AND x.apvl_status IN ('1') ".$where_con." ORDER BY x.id DESC LIMIT ".$start.", ".$limit."");
        
    }
    if($tab_list =="recheck_tab"){
        $result = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
            LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id
            LEFT JOIN `mstr_emp` z ON x.created_by=z.id
            WHERE x.entry_stats='1' AND x.created_by='$sessionid' AND x.apvl_status IN ('3') ".$where_con." ORDER BY x.id DESC LIMIT ".$start.", ".$limit."");
        
    }
    if($tab_list =="reject_tab"){

        $result = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
            LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id
            LEFT JOIN `mstr_emp` z ON x.created_by=z.id
            WHERE x.entry_stats='1' AND x.apvl_status IN ('6') ".$where_con." ORDER BY x.id DESC LIMIT ".$start.", ".$limit."");
        
    }
    /*$table_data .='<div class="tab-pane fade in active" id="'.$tab_list.'">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover w-100" id="listing_reqtab">
                                <thead class="bg-dark">
                                    <tr> 
                                        <th>Sl.No.</th>
                                        <th>Beneficiary Name</th>
                                        <th>SubType</th>
                                        <th>Account Type</th>
                                        <th>Account Number</th>
                                        <th>Bank Name</th>
                                        <th>IFSC/SWIFT Code</th>
                                        <th>Branch Name</th>
                                        <th>Status</th>
                                        <th>Pending With</th>
                                        <th>View</th>
                                    </tr>
                                </thead>
                                <tbody>';*/
                                    $i= $start + 1;
                                    while($ftch_dtls = $result->fetch_object()){
                                        
                                        $id = $ftch_dtls->id; 
                                        $subtype = $ftch_dtls->subtype; 
                                        $beneficiary_nmid = $ftch_dtls->beneficiary_nm;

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

                                        //== Benificiary name
                                        $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
                                        $res = $sql->fetch_object();
                                        $lnkwith=$res->lnkwith;
                                        $col_nm=$res->col_nm;

                                        $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
                                        $fthbnficiary = $gtbnficiary->fetch_object();
                                        $benificiary_name = $fthbnficiary->$col_nm;

                                        //==IFSC/Swift Code
                                        if($ftch_dtls->accunt_type == 'Domestic')$code = $ftch_dtls->domtic_ifsc;
                                        if($ftch_dtls->accunt_type == 'International')$code =$ftch_dtls->swift_code;
                                        //=pending with======
                                        $history_fornid = 'benficary_acunt_id'; //= history table foran id
                                        $histry_apvlid = 'aprvl_id'; //= history table
                                        $histry_act_status = 'act_status'; //= history table
                                        $histry_remrk = "remarks"; //history table 

                                        if ($apvl_status == 0 || $apvl_status == 2) {
                                            $data =  payliststatuswith($con, $menuid, $stage_no, $apvl_status, '', '', $deptid, '', $created_by);
                                            $color = 'color:Red';
                                        } else {
                                            $data = statuswithother($con, $histrytable, $history_fornid, $id, $apvl_status, $histry_apvlid);
                                            $color = 'color:Green';
                                        }
                                        //= status
                                        if($apvl_status == '0'){
                                            $stat = 'Request Raised';
                                            $color = 'color:Orange';
                                        }else{
                                            $stat =  getstatus($con,$histrytable,$history_fornid,$id,$histry_remrk,$histry_act_status);
                                            $color = 'color:blue';
                                        }
                                        if($apvl_status == '0' && $created_by==$sessionid){
                                            $edithtml = '<a href="addbeneficiary_accunt.php?id='.$id.'&menuid='.$menuid.' " class="text-decoration-none">
                                            <button type="button" class="btn btn-warning mb-1 mr-1"><i class="fa fa-eye"></i> Edit</button></a>';
                                        }else{
                                           $edithtml = ''; 
                                        }
                                        $action_html = '<a href="view_beneficiary_accunt.php?id='.$id.'&menu_id='.$menuid.' " class="text-decoration-none">
                                            <button type="button" class="btn btn-primary mb-1 mr-1"><i class="fa fa-eye"></i> View</button></a>';
                                        $all_action = $action_html .''.$edithtml;
                                        //- all tab 
                                        if($tab_list =="all_tab" || $tab_list =="approval_tab" || $tab_list =="recheck_tab" || $tab_list =="reject_tab"){
                                            $output .='
                                            <tr>
                                                <td>'.$i.'</td>
                                                <td>'.$benificiary_name.'</td>
                                                <td>'.$subtype_name.'</td>
                                                <td>'.$account_type.'</td>
                                                <td>'.$account_no.'</td>
                                                <td>'.$banknm.'</td>
                                                <td>'.$code.'</td>
                                                <td>'.$branchnam.'</td>
                                                <td>
                                                    <span style="'.$color.'"><b>'.$stat.'</b></span>
                                                </td>
                                                <td>
                                                    <span style="'.$color.'"><b>'.$data.'</b></span>
                                                </td>
                                                <td>'.$all_action.'</td>
                                            </tr>';
                                        }
                                        //-Only for pending tab
                                        if($tab_list =="pending_tab"){
                                            $appr_arr = pendingcount($con,$stage_no,$apvl_status,$creation_on,$menuid,$created_by);
                                            if(in_array($sessionid,$appr_arr)){
                                                $output .='
                                                <tr>
                                                    <td>'.$i.'</td>
                                                    <td>'.$benificiary_name.'</td>
                                                    <td>'.$subtype_name.'</td>
                                                    <td>'.$account_type.'</td>
                                                    <td>'.$account_no.'</td>
                                                    <td>'.$banknm.'</td>
                                                    <td>'.$code.'</td>
                                                    <td>'.$branchnam.'</td>
                                                    <td>
                                                        <span style="'.$color.'"><b>'.$stat.'</b></span>
                                                    </td>
                                                    <td>
                                                        <span style="'.$color.'"><b>'.$data.'</b></span>
                                                    </td>
                                                    <td>'.$all_action.'</td>
                                                </tr>';
                                            }

                                        }
                                        $i++;
                                    }
                 /*$table_data .='</tbody>
                           </table>
                        </div>
                    </div>';*/
                                
    //echo $table_data."*".$count_num ."*".$count_num2."*".$count_num3."*".$count_num4."*".$count_num5;
    //echo $table_data;
    //echo $count_num ;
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
/////////////////////////////////////////////////////////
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
    if ($pending_count[0] > 0) {
      $peding_stg1 = $pending_count[0];
      $peding_stg = " AND x.`stage_no`= '$pending_count[1]' AND (x.`apvl_status`= '0' OR x.`apvl_status`= '2') ";
    } else {
      $peding_stg1=0;
      $peding_stg = " AND x.created_by='$sessionid' AND x.`apvl_status` IN ('0','2') ";
    }
    //===
    if($subtyp_id =='' || $subtyp_id =='NULL'){
        $where_con .= "";
    }else{
        $where_con .= " AND x.subtype='".$subtyp_id."'";
    }
    if($benificry_id =='' || $benificry_id =='NULL'){
        $where_con .= "";
    }else{
        $where_con .= " AND x.beneficiary_nm='".$benificry_id."'";
    }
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
    //$result1 = mysqli_query($con,"SELECT x.id FROM `fin_beneficiary_accuntdtls` x WHERE x.entry_stats='1' ".$peding_stg." ".$where_con." ");
    //if($peding_stg!='')$count_num2 = mysqli_num_rows($result1);
    //else $count_num2 = 0;
    $count_num2 = $peding_stg1;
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
                                        <th>SubType</th>
                                        <th>Account Type</th>
                                        <th>Account Number</th>
                                        <th>Bank Name</th>
                                        <th>IFSC/SWIFT Code</th>
                                        <th>Branch Name</th>
                                        <th>Status</th>
                                        <th>Pending With</th>
                                        <th>View</th>
                                    </tr>
                                </thead>
                                <tbody>';
                                    $i= 0;
                                    while($ftch_dtls = $result->fetch_object()){
                                        $i++;
                                        $id = $ftch_dtls->id; 
                                        $subtype = $ftch_dtls->subtype; 
                                        $beneficiary_nmid = $ftch_dtls->beneficiary_nm;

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

                                        //== Benificiary name
                                        $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
                                        $res = $sql->fetch_object();
                                        $lnkwith=$res->lnkwith;
                                        $col_nm=$res->col_nm;

                                        $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
                                        $fthbnficiary = $gtbnficiary->fetch_object();
                                        $benificiary_name = $fthbnficiary->$col_nm;

                                        //==IFSC/Swift Code
                                        if($ftch_dtls->accunt_type == 'Domestic')$code = $ftch_dtls->domtic_ifsc;
                                        if($ftch_dtls->accunt_type == 'International')$code =$ftch_dtls->swift_code;
                                        //=pending with======
                                        $history_fornid = 'benficary_acunt_id'; //= history table foran id
                                        $histry_apvlid = 'aprvl_id'; //= history table
                                        $histry_act_status = 'act_status'; //= history table
                                        $histry_remrk = "remarks"; //history table 

                                        if ($apvl_status == 0 || $apvl_status == 2) {
                                            $data =  payliststatuswith($con, $menuid, $stage_no, $apvl_status, '', '', $deptid, '', $created_by);
                                            $color = 'color:Red';
                                        } else {
                                            $data = statuswithother($con, $histrytable, $history_fornid, $id, $apvl_status, $histry_apvlid);
                                            $color = 'color:Green';
                                        }
                                        //= status
                                        if($apvl_status == '0'){
                                            $stat = 'Request Raised';
                                            $color = 'color:Orange';
                                        }else{
                                            $stat =  getstatus($con,$histrytable,$history_fornid,$id,$histry_remrk,$histry_act_status);
                                            $color = 'color:blue';
                                        }
                                        if($apvl_status == '0' && $created_by==$sessionid){
                                            $edithtml = '<a href="addbeneficiary_accunt.php?id='.$id.'&menuid='.$menuid.' " class="text-decoration-none">
                                            <button type="button" class="btn btn-warning mb-1 mr-1"><i class="fa fa-eye"></i> Edit</button></a>';
                                        }else{
                                           $edithtml = ''; 
                                        }
                                        $action_html = '<a href="view_beneficiary_accunt.php?id='.$id.'&menu_id='.$menuid.' " class="text-decoration-none">
                                            <button type="button" class="btn btn-primary mb-1 mr-1"><i class="fa fa-eye"></i> View</button></a>';
                                        $all_action = $action_html .''.$edithtml;
                                        //- all tab 
                                        if($tab_list =="all_tab" || $tab_list =="approval_tab" || $tab_list =="recheck_tab" || $tab_list =="reject_tab"){
                                            $table_data .='
                                            <tr>
                                                <td>'.$i.'</td>
                                                <td>'.$benificiary_name.'</td>
                                                <td>'.$subtype_name.'</td>
                                                <td>'.$account_type.'</td>
                                                <td>'.$account_no.'</td>
                                                <td>'.$banknm.'</td>
                                                <td>'.$code.'</td>
                                                <td>'.$branchnam.'</td>
                                                <td>
                                                    <span style="'.$color.'"><b>'.$stat.'</b></span>
                                                </td>
                                                <td>
                                                    <span style="'.$color.'"><b>'.$data.'</b></span>
                                                </td>
                                                <td>'.$all_action.'</td>
                                            </tr>';
                                        }
                                        //-Only for pending tab
                                        if($tab_list =="pending_tab"){
                                            $appr_arr = pendingcount($con,$stage_no,$apvl_status,$creation_on,$menuid,$created_by);
                                            if(in_array($sessionid,$appr_arr)){
                                                $table_data .='
                                                <tr>
                                                    <td>'.$i.'</td>
                                                    <td>'.$benificiary_name.'</td>
                                                    <td>'.$subtype_name.'</td>
                                                    <td>'.$account_type.'</td>
                                                    <td>'.$account_no.'</td>
                                                    <td>'.$banknm.'</td>
                                                    <td>'.$code.'</td>
                                                    <td>'.$branchnam.'</td>
                                                    <td>
                                                        <span style="'.$color.'"><b>'.$stat.'</b></span>
                                                    </td>
                                                    <td>
                                                        <span style="'.$color.'"><b>'.$data.'</b></span>
                                                    </td>
                                                    <td>'.$all_action.'</td>
                                                </tr>';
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

            //== Benificiary name
            $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
            $res = $sql->fetch_object();
            $lnkwith=$res->lnkwith;
            $col_nm=$res->col_nm;

            $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
            $fthbnficiary = $gtbnficiary->fetch_object();
            $benificiary_name = $fthbnficiary->$col_nm;

            //==IFSC/Swift Code
            if($result->accunt_type == 'Domestic')$code = $result->domtic_ifsc;
            if($result->accunt_type == 'International')$code =$result->swift_code;
            
            $action_html = '<a href="beneficiary_listdtls.php?btyp_id='.$subtype.'&bnm_id='.$beneficiary_nmid.' " style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';

            $output .= '<tr>
                <td>'.$i.'</td>
                <td>'.$benificiary_name.'</td>
                <td>'.$subtype_name.'</td>
                <td>'.$account_type.'</td>
                <td>'.$account_no.'</td>
                <td>'.$banknm.'</td>
                <td>'.$code.'</td>
                <td>'.$branchnam.'</td> 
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
