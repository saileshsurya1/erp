<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    require_once('../../../new_header.php');
?> 
    <title> Cheques Cancel/Return Approval List : Suryam Group</title>
<?php
    $menulink_url = 'finance/cheque_Processing/mng_chqCncl_Rtrn/cheque_cnclRtrn_Apvr_List.php';
    $menuid       = getMenuById($con,$menulink_url);// provide menu id
    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $pdate        = date('Y-m-d');  //--current date

    $val_tab_list = $_GET['tab_list'];
    if($val_tab_list !=''){
        if($val_tab_list == 'pending_tab')$acive_class1 = 'active';
        else $acive_class1 = '';
        if($val_tab_list == 'hold_tab')$acive_class2 = 'active';
        else $acive_class2 = '';
    }else{
        $acive_class = 'active';
    }
    
    //------ pending count -------------
    $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
    $res = mysqli_query($con, $sql);
    $stage_details = mysqli_fetch_object($res);
    $stage_no = $stage_details->stage_no;
    $prllel_id = $stage_details->is_parallel;
    $min_amnt = $stage_details->min_amt;
    $max_amnt = $stage_details->max_amt;
    $totalapprovalstage =  getTotalapprovalstage($con, $menuid,$min_amnt,$max_amnt);

    if ($stage_no == 0) {
    
    if($prllel_id == '1'){
        $stagevalue = $totalapprovalstage - 1;
        $conditionData .=" AND x.`canclRetrn_aproval_stats` IN ('0','2') AND (x.canclRetrn_stage_no = '" . $stagevalue . "' OR x.canclRetrn_stage_no < '" . $stagevalue . "')";
    }else{
        $conditionData .=" AND x.`canclRetrn_aproval_stats` IN ('0','2') ";
    }

    
    } else {  
        if($prllel_id == '1'){
            $stagevalue = $stage_no - 1;
            $stageval = $totalapprovalstage - 1;
            // $conditionData .=" AND x.`approvestatus` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no = '" . $stageval . "')";
            $conditionData .=" AND x.`canclRetrn_aproval_stats` IN ('0','2') ";
        }else{
            
            $conditionData .=" AND x.`canclRetrn_aproval_stats` IN ('0','2') ";
        }       
    }
    $wherecon1 .=" AND x.`chq_cncl_rtrn_typeReq`='1' $conditionData AND x.id NOT IN (SELECT chqno FROM fin_payment_entry_chq)";

    $test = "SELECT x.*,x.organisation AS orgId,y.`chquniqnm`, p.pay_approval_stat,q.payent_id, q.chqno AS finPaymntEntyChq, CASE 
        WHEN x.prps_typ = 0 THEN x.party_other_nm ELSE s.supplier_name  END AS party_name FROM `chqissueentry` x 
                LEFT JOIN `fin_payment_entry_chq` q ON x.id = q.chqno 
                LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id 
                INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id`  
                LEFT JOIN `prj_supplier` s ON x.party_rl_nm = s.id AND s.status = '1' 
                WHERE x.`status`='1' AND x.`approvestatus`='1' $wherecon1";
    $result1 = mysqli_query($con, $test);
    $pend_cunt = 0;
    while ($fetch = mysqli_fetch_object($result1)) {
        $main_id       = $fetch->id;
        $amount        = $fetch->amount;
        $orgId         = $fetch->orgId;
        $prj_id        = $fetch->prj_id;
        $subprj_id     = $fetch->subprj_id;

        //--cheque retuen or cancle approve
        $canclRetrn_aproval_stats = $fetch->canclRetrn_aproval_stats;  
        $canclRetrn_stage_no      = $fetch->canclRetrn_stage_no;  //- stage no of return/cancel 
        $chq_cncl_rtrn_typeReq    = $fetch->chq_cncl_rtrn_typeReq;  //- 1-Return/Cancel Type Request, 0 or null- not requested
        
        //-cheque return aur cancle type  1-Return Type Request, 2- Cancel Type Request
        $chequ_cncl_retrnType     = $fetch->chequ_cncl_retrnType;
        $cncl_rtrn_raisedby       = $fetch->cncl_rtrn_raisedby; //-cancel return raised by id
        $cncl_rtrn_raisedDt       = ($fetch->cncl_rtrn_raisedDt != '') ? date('d-m-Y H:i:s', strtotime($fetch->cncl_rtrn_raisedDt)) : '';
        $deptid                   = getdeptid($con, $cncl_rtrn_raisedby); //- department id 

        //- status with
        $main_id_name      = "id";
        $histrytable       = "chq_issue_cnclrtrn_history"; //- history table 
        $history_fornid    = "chq_issue_id";
        $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
        $histry_act_status = 'aprvr_status'; //= history table where aproval_status status store
        $histry_remrk      = "remarks"; //history table 
        $stagenocol        = "history_stage_no"; //- history table stage no

        //---get pending ---
        $approver_dtls = checkbutton($con, $menuid, $canclRetrn_stage_no, $canclRetrn_aproval_stats, $prj_id, $subprj_id, $deptid, $amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $cncl_rtrn_raisedby, $stagenocol,$orgId);
        $approvers_array = explode(",", $approver_dtls);
        if(in_array($sessionid, $approvers_array)){ 
            $pend_cunt++;
        }
    }
    //------ hold count -------------
    $queryData = "SELECT x.id FROM `chqissueentry` x LEFT JOIN `fin_payment_entry_chq` q ON x.id = q.chqno LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id  INNER JOIN `chq_rqentry` y ON x.`reqno` = y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank` = z.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno` = c.`id` WHERE x.`status` = '1' ";

    $hold   = mysqli_query($con, $queryData . " AND x.`approvestatus`='1' AND x.`canclRetrn_aprovBy` = '$sessionid' AND x.`canclRetrn_aproval_stats`='4' AND x.id NOT IN (SELECT chqno FROM fin_payment_entry_chq)");
    
    $tot_hold      = mysqli_num_rows($hold);
  ?>

    <style type="text/css">
        .table-responsive {
            max-height: calc(100vh - 250px); 
            overflow-x: auto;
            overflow-y: auto;
            width: 100%;
            position: relative;
        }
    
        /* Show both horizontal and vertical scrollbars */
        .table-responsive::-webkit-scrollbar {
            height: 8px; /* Horizontal scrollbar */
            width: 8px;  /* Vertical scrollbar */
            background: #f1f1f1;
        }
    
        .table-responsive::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
    
        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    
        /* Sticky header for table */
        .table-responsive thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background-color: #e1e0e0;
        }
    
        #listing_tab {
            width: 100%;
            table-layout: auto;
        }
    
        .table td, .table th {
            padding: 8px;
            text-align: center;
        }
    
        @media (max-width: 768px) {
            #listing_tab {
                display: table;
            }
    
            #listing_tab th, #listing_tab td {
                display: table-cell;
            }
        }
    
        @media (max-width: 480px) {
            .table-responsive {
                overflow-x: auto;
            }
        }
    
        .side {
            display: flex; 
            justify-content: flex-end;
        }
    
        .toggles {
            display: flex;
            flex-direction: column;
            position: absolute;
            background: #efefef;
            min-width: 200px;
            padding: 10px 20px;
            border-radius: 10px;
            right: 0;
            box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
            max-height: 287px;
            overflow: auto;
        }
    
        .table_column_filter {
            right: 0;
            padding: 0;
            box-shadow: unset;
            border: unset;
            top: 60px;
            position: absolute;
            z-index: 9999;
            display: none;
        }
    
        .table_column_filter.open {
            display: block;
        }
    </style>


    <div id="page-wrapper">
        <section class="top-sec" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                    <h4 class="alert-success my-1 p-1 text-center">Cheque Cancel/Return Approval List Details</h4>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                                <ul class="nav nav-tabs" id="tab">
                                    <li class="<?=$acive_class ?>">
                                        <a href="cheque_cnclRtrn_Apvr_List.php" aria-expanded="true">Pending <span class="badge"><?php echo $pend_cunt; ?></span></a>
                                    </li>
                                    <li class="<?=$acive_class2?>">
                                        <a href="cheque_cnclRtrn_Apvr_List.php?tab_list=<?php echo 'hold_tab';?>" aria-expanded="false">Hold <span class="badge"><?php echo $tot_hold; ?></span></a>
                                    </li>
                                </ul>
                                <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>"> <!--menu-->
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_pdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excel(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excel(3)" data-original-title="Download All Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </div>
                            </div>
                        </div>
                        <!--...... table.... --> 
                        <div class="panel-body p-0">
                            <div class="tab-content">
                                <div class="panel-heading">
                                    <div class="row">
                                        <!-- <form class="" name="search" method="get" action=""> -->
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <div class="input-group date">
                                                            <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date" onblur="load_data('',0)">                    
                                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <div class="input-group date">
                                                            <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="reqNo" id="reqNo" class="form-control select2" onchange="load_data('',0)">
                                                            <?php
                                                            $getreqNo = mysqli_query($con, "SELECT x.reqno,y.id,y.`chquniqnm` FROM `chqissueentry` x INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` WHERE x.`status`='1' AND x.`approvestatus`='1' GROUP BY x.reqno ORDER BY CAST(SUBSTRING_INDEX(y.`chquniqnm`, '-', -1) AS UNSIGNED) ASC");
                                                            echo "<option value=''>--Cheque Request No--</option>";
                                                            if($getreqNo->num_rows > 0){
                                                                while ($ftch_reqNo = $getreqNo->fetch_object()) {
                                                                    echo "<option value='".$ftch_reqNo->id."'>".$ftch_reqNo->chquniqnm."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="chequeNo" id="chequeNo" class="form-control select2" onchange="load_data('',0)">
                                                            <?php
                                                            $getchqNo = mysqli_query($con, "SELECT x.`chqno`,c.`id`,c.`no_ofchq` FROM `chqissueentry` x INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` WHERE x.`status`='1' AND x.`approvestatus`='1' GROUP BY x.`chqno` ORDER BY c.`no_ofchq` ASC");
                                                            echo "<option value=''>--Cheque No--</option>";
                                                            if($getchqNo->num_rows > 0){
                                                                while ($ftch_chqNo = $getchqNo->fetch_object()) {
                                                                    echo "<option value='".$ftch_chqNo->id."'>".$ftch_chqNo->no_ofchq."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="amnt" id="amnt" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Amount--</option>
                                                            <?php
                                                            $getamt = mysqli_query($con, "SELECT x.id,x.amount FROM `chqissueentry` x INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` WHERE x.`status`='1' AND x.`approvestatus`='1' GROUP BY `amount` ORDER BY `amount` ASC");
                                                            if($getamt->num_rows > 0){
                                                                while ($ftch_amt = $getamt->fetch_object()) {
                                                                    echo "<option value='".$ftch_amt->amount."'>".$ftch_amt->amount."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="chqTyp" id="chqTyp" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Cheque Type--</option>
                                                            <option value='1'>Security Deposit</option>
                                                            <option value='2'>Current Cheque</option>
                                                            <option value='3'>PDC Cheque</option>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="orgId" id="orgId" required class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Organisation--</option>
                                                            <?php
                                                            $getOrg = mysqli_query($con,"SELECT o.`id`,o.organisation FROM `chqissueentry` x LEFT JOIN `prj_organisation` o ON x.organisation=o.id WHERE x.`status` = '1' AND x.`approvestatus`='1'AND x.organisation!='' GROUP BY o.`id` ORDER BY o.`organisation` ASC");
                                                            if($getOrg->num_rows > 0){
                                                                while ($ftch_Org = mysqli_fetch_object($getOrg)) {
                                                                    echo "<option value='" . $ftch_Org->id . "'>" . $ftch_Org->organisation . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="prjId" id="prjId" required class="form-control select2" onchange="getSubProject(),load_data('',0);">
                                                            <option value=''>--Project--</option>
                                                            <?php
                                                            $getprj = mysqli_query($con, "SELECT x.prj_id,y.id, y.pname FROM chqissueentry x LEFT JOIN prj_project y ON x.prj_id=y.id  WHERE x.status = '1' AND x.`approvestatus`='1' AND x.prj_id>0 GROUP BY x.prj_id ORDER BY y.pname ASC ");

                                                            if ($getprj->num_rows > 0) {
                                                                while ($ftch_prj = mysqli_fetch_object($getprj)) {
                                                                    echo "<option value='" . $ftch_prj->prj_id . "'>" . $ftch_prj->pname . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="subPrjId" id="subPrjId" required class="form-control select2" onchange="load_data('',0);">
                                                            
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="deptmntId" id="deptmntId" required class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Department--</option>
                                                            <?php
                                                            $getdpt = mysqli_query($con,"SELECT x.`dprtmnt`,a.id,a.`dept_name` FROM `chqissueentry` x INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` WHERE x.`status`='1' AND x.`approvestatus`='1' GROUP BY a.`id` ORDER BY a.`dept_name` ASC");
                                                            if($getdpt->num_rows > 0){
                                                                while ($ftch_dtp = mysqli_fetch_object($getdpt)) {
                                                                    echo "<option value='" . $ftch_dtp->id . "'>" . $ftch_dtp->dept_name . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="purposId" id="purposId" class="form-control select2" onchange="load_data('',0)">
                                                            <?php
                                                            $getprpsData = mysqli_query($con, "SELECT DISTINCT 
                                                            CASE 
                                                                WHEN x.`prps_rl_nm` = 1 THEN 'SUPPLY'
                                                                WHEN x.`prps_rl_nm` = 0 THEN 'OTHERS(SPECIFY DETAILS)'
                                                                WHEN x.`prps_rl_nm` = 2 THEN 'Insurance'
                                                                WHEN x.`prps_rl_nm` = 3 THEN 'Finance'
                                                                WHEN x.`prps_rl_nm` = 4 THEN 'New account Opening'
                                                                WHEN x.`prps_rl_nm` = 5 THEN 'For Unsecured Loan'
                                                                WHEN x.`prps_rl_nm` = 6 THEN 'DD'
                                                                WHEN x.`prps_rl_nm` = 7 THEN 'FD'
                                                                WHEN x.`prps_rl_nm` = 8 THEN 'Vendor'
                                                                WHEN x.`prps_rl_nm` = 9 THEN 'Transporter'
                                                                WHEN x.`prps_rl_nm` = 10 THEN 'Employee'
                                                                ELSE 'Unknown'
                                                            END AS `purpose`, prps_rl_nm AS `purpose_value` FROM `chqissueentry` x WHERE x.`status`='1' AND x.`approvestatus`='1' ORDER BY `purpose` ASC"); 
                                                            
                                                            echo "<option value=''>--Purpose--</option>";
                                                            
                                                            if ($getprpsData->num_rows > 0) {
                                                                while ($ftch_getprpsData = $getprpsData->fetch_object()) {
                                                                    echo "<option value='".$ftch_getprpsData->purpose_value."'>".$ftch_getprpsData->purpose."</option>";
                                                                }
                                                            }
                                                        
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="prtyNmId" id="prtyNmId" class="form-control select2" onchange="load_data('',0);">
                                                            <?php
                                                            $getprtyId = mysqli_query($con, "SELECT 
                                                                                                    CASE  
                                                                                                        WHEN x.`prps_typ` = '0' THEN x.`party_other_nm` 
                                                                                                        ELSE s.`supplier_name` 
                                                                                                    END AS `party_name`
                                                                                                FROM `chqissueentry` x 
                                                                                                LEFT JOIN `prj_supplier` s ON x.`party_rl_nm` = s.`id` AND s.`status` = '1' 
                                                                                                WHERE x.`status` = '1' AND x.`approvestatus`='1'
                                                                                                AND (CASE  
                                                                                                        WHEN x.`prps_typ` = '0' THEN x.`party_other_nm` 
                                                                                                        ELSE s.`supplier_name` 
                                                                                                    END IS NOT NULL AND 
                                                                                                    CASE  
                                                                                                        WHEN x.`prps_typ` = '0' THEN x.`party_other_nm` 
                                                                                                        ELSE s.`supplier_name` 
                                                                                                    END != '')  
                                                                                                GROUP BY party_name 
                                                                                                ORDER BY party_name ASC");
                                                            echo "<option value=''>--Party Name--</option>";
                                                            if ($getprtyId->num_rows > 0) {
                                                                while ($ftch_prtyId = $getprtyId->fetch_object()) {
                                                                    echo "<option value='" . $ftch_prtyId->party_name . "'>" . $ftch_prtyId->party_name . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>     
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="createdId" id="createdId" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Cheque Entry By--</option>
                                                            <?php
                                                            $getempId = mysqli_query($con, "SELECT x.`created_by`,m.`id`,m.`fullname` AS `createdNam` FROM `chqissueentry` x LEFT JOIN `mstr_emp` m ON x.created_by=m.id WHERE x.`status` = '1' AND x.`approvestatus`='1' GROUP BY x.`created_by` ORDER BY m.`fullname` ASC");
                                                            if($getempId->num_rows > 0){
                                                                while ($ftch_empId = $getempId->fetch_object()) {
                                                                    $empDetailText = getAllemployeedetails($con, $ftch_empId->id);
                                                                    echo "<option value='".$ftch_empId->id."'>".$empDetailText."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="issueById" id="issueById" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Issued By--</option>
                                                            <?php
                                                            $getempId = mysqli_query($con, "SELECT x.`chq_issueById`,m.`id`,m.`fullname` AS `createdNam` FROM `chqissueentry` x LEFT JOIN `mstr_emp` m ON x.chq_issueById=m.id WHERE x.`status` = '1' GROUP BY x.`chq_issueById` ORDER BY m.`fullname` ASC");
                                                            if($getempId->num_rows > 0){
                                                                while ($ftch_empId = $getempId->fetch_object()) {
                                                                    $empDetailText = getAllemployeedetails($con, $ftch_empId->id);
                                                                    echo "<option value='".$ftch_empId->id."'>".$empDetailText."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="recivedId" id="recivedId" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Acceptance Status--</option>
                                                            <?php
                                                            $getrecvId = mysqli_query($con, "SELECT x.`rcvdby`,m.`id`,CASE WHEN x.rcvdby = 0 THEN '' ELSE m.fullname END AS rcvdby_name FROM `chqissueentry` x LEFT JOIN `mstr_emp` m ON x.rcvdby=m.id WHERE x.`status` = '1' AND x.`approvestatus`='1' AND x.`rcvdby`>0 GROUP BY x.`rcvdby` ORDER BY m.`fullname` ASC");
                                                            if($getrecvId->num_rows > 0){
                                                                while ($ftch_recvId = $getrecvId->fetch_object()) {
                                                                    $rcbDetailsText = getAllemployeedetails($con, $ftch_recvId->id);
                                                                    echo "<option value='".$ftch_recvId->id."'>".$rcbDetailsText."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="recive_sts" class="form-control select2" id="recive_sts" onchange="load_data('',0);">
                                                            <option value=''>---Received Status---</option>
                                                            <option value='1'>Issue</option>
                                                            <option value='2'>Accepted</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="sts" class="form-control select2" id="sts" onchange="load_data('',0);">
                                                            <option value=''>---Cheque Status---</option>
                                                            <option value='1'>Active</option>
                                                            <option value='2'>Expired</option>
                                                            <option value='3'>Completed</option>
                                                            <option value='4'>Returned</option>
                                                            <option value='5'>Cancelled</option>
                                                            <option value='6'>Return Initiated</option>
                                                            <option value='7'>Cancel Initiated</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="cncl_rtn_raisedId" id="cncl_rtn_raisedId" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Requested By--</option>
                                                            <?php
                                                            $getempId = mysqli_query($con, "SELECT x.`cncl_rtrn_raisedby`,m.`id`,m.`fullname` AS `createdNam` FROM `chqissueentry` x LEFT JOIN `mstr_emp` m ON x.cncl_rtrn_raisedby=m.id WHERE x.`status` = '1' AND x.`approvestatus`='1' AND x.`cncl_rtrn_raisedby`>0 GROUP BY x.`cncl_rtrn_raisedby` ORDER BY m.`fullname` ASC");
                                                            if($getempId->num_rows > 0){
                                                                while ($ftch_empId = $getempId->fetch_object()) {
                                                                    $reqstByText = getAllemployeedetails($con, $ftch_empId->id);
                                                                    echo "<option value='".$ftch_empId->id."'>".$reqstByText."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="apvl_sts" class="form-control select2" id="apvl_sts" onchange="load_data('',0);">
                                                            <option value=''>---Approval Status---</option>
                                                            <option value='0'>Pending</option>
                                                            <option value='4'>Hold</option>
                                                            <option value='1'>Returned Approved</option>
                                                            <option value='2'>Cancelled Approved</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                                    <div class="input-group mb-1 custom-search-form">
                                                        <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary" type="button">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1">
                                                        <select class="form-control " name="state" id="maxRows" onChange="load_data('',0);">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                            <option value="500"> All (Max 500) </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <?php 
                                                $colspan = "col-lg-4 col-0";
                                                ?>
                                                <div class="<?php echo $colspan;?>"></div>
                                                <div class="col-lg-2 col-0">
                                                    <div class="pull-right">
                                                        <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                        <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                        </span>
                                                        <div class="table_column_filter">
                                                            <div class="toggles">
                                                                <label>
                                                                <input type="checkbox" value="all" >
                                                                <span>All</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <!-- </form> -->
                                    </div>
                                </div>
                                <div class="panel-body p-0" id="resultDetails">
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="tab-info-1">
                                            <div class="table-responsive">
                                                <table class="table table-bordered w-100" id="listing_tab">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="text-center">Sl. No.</th>
                                                            <th id="x.reqno" class="text-center sorting">Cheque Request Number</th>
                                                            <th id="c.no_ofchq" class="text-center sorting">Cheque Number</th>
                                                            <th id="x.amount" class="text-center sorting">Amount</th>
                                                            <th id="x.issuedate" class="text-center sorting">Issue Date</th>
                                                            <th id="x.validupto" class="text-center sorting">Cheque Valid Upto Date</th>
                                                            <th id="x.chqtyp" class="text-center sorting">Cheque Type</th>
                                                            <th id="o.organisation" class="text-center sorting">Organisation </th>
                                                            <th id="project_name" class="text-center sorting">Project</th>
                                                            <th id="subproject_name" class="text-center sorting">Sub Project</th>
                                                            <th id="a.dept_name" class="text-center sorting">Department</th>
                                                            <th id="purpose_Detls" class="text-center sorting">Purpose</th>
                                                            <th id="party_name" class="text-center sorting">Party/Client Name</th>
                                                            <th id="m.fullname" class="text-center sorting">Cheque Entry By</th>
                                                            <th id="x.created_on" class="text-center sorting">Cheque Entry Date</th>
                                                            <th id="x.id" class="text-center sorting">Cheque Status</th>
                                                            <th id="receiveStatus" class="text-center sorting">Received Status</th>
                                                            <th id="x.recvd_Date" class="text-center sorting">Received Date</th>
                                                            <th id="IssuedByNm" class="text-center sorting">Issued By</th>
                                                            <th id="x.id" class="text-center sorting">Acceptance Status</th>
                                                            <th id="mstremp.fullname" class="text-center sorting">Requested By</th>
                                                            <th id="x.cncl_rtrn_raisedDt" class="text-center sorting">Requested Date</th>
                                                            <th id="x.id" class="text-center sorting">Approval Status</th>
                                                            <th id="x.id" class="text-center sorting">Approval Status Details</th>
                                                            <th id="x.id" class="text-center sorting">Stage Remark</th>
                                                            <th>Operation</th>
                                                            <input type="hidden" id="col" name="col" value="">
                                                            <input type="hidden" id="ord" name="ord" value="desc">
                                                        </tr>
                                                    </thead>
                                                    <tbody> 
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div id="rows_count"></div>
                                        </div>
                                    </div>
                                </div>
                           </div>
                       </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../../new_footer.php'); ?>
    <script>
        //tooltip mouseover PDF / xsl
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        });

        // Table column filter dynamic 
        $(document).ready(function () {
            //GET ALL COLUMN NAMES
            let th = $('#listing_tab th').map(function () {
                return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO FILTER
            $('.table_column_filter .toggles').append(
                $.map(th, function (ele) {
                    return `<label>
                                <input type="checkbox" value="${ele}">
                                <span>${ele}</span>
                            </label>`;
                }).join('')
            );
            // CHECK ALL CHECKBOXES WHEN PAGE LOAD
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
          
            let $form = $('.table_column_filter .toggles :checkbox');
            function toggleColumn(event) {
                let value = event.target.value;
                let status = event.target.checked;
                // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
                if (value == 'all') {
                    if (status){
                        $('#listing_tab td, #listing_tab th').show();
                        $('.table_column_filter .toggles :checkbox').prop('checked', true);
                    } else {
                        $('#listing_tab td, #listing_tab th').hide();
                        $('.table_column_filter .toggles :checkbox').prop('checked', false);
                    }
                    $('#listing_tab td, #listing_tab th').toggle(status);
                } else {
                    $('#listing_tab td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tab th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
      
        $(".table_filtericon").click("on", function(){
            $(".table_column_filter").toggleClass("open");
        });
        $(document).on('click',function(e){
            // $(".table_column_filter").removeClass("open");
        });     
    </script>
    <script>
        $('.date').datetimepicker({
            allowInputToggle: true,
            showClose: true,
            showClear: true,
            showTodayButton: true,
            format:'DD/MM/YYYY',
            icons: {
                time:'fa-sharp fa-solid fa-alarm-clock',
                date:'fa-duotone fa-trash-can',
                up:'fa fa-chevron-up',
                down:'fa fa-chevron-down',
                previous:'fa fa-chevron-left',
                next:'fa fa-chevron-right',
                today:'fa fa-chevron-up',
                clear:'fa fa-trash',
                close:'fa fa-close'
            },
        });
    </script>
    <script>

        $('#listing_tab th.sorting').on("click", function(){
            var col = $('#col').val();
            var ord = $('#ord').val();
            if (col == "") {
                // Reset sorting classes for all headers
                $('#listing_tab th').removeClass('desc asc');
                // Add ascending class to the clicked header
                $(this).addClass('asc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "asc";
                $('#col').val(col);
                $('#ord').val(ord);
            } else {
                if ($(this).hasClass('asc')) {
                    // Reset sorting classes for all headers
                    $('#listing_tab th').removeClass('desc asc');
                    // Add descending class to the clicked header
                    $(this).addClass('desc');
                    // Set column and order values
                    var col = $(this).attr("id");
                    var ord = "desc";
                    $('#col').val(col);
                    $('#ord').val(ord);
                } else {
                    // Reset sorting classes for all headers
                    $('#listing_tab th').removeClass('desc asc');
                    // Add ascending class to the clicked header
                    $(this).addClass('asc');
                    // Set column and order values
                    var col = $(this).attr("id");
                    var ord = "asc";
                    $('#col').val(col);
                    $('#ord').val(ord);
                }
            }
            load_data(); 
        });


        function load_data(current, start) {
            var limit       = $('#maxRows').val();
            var reqNo       = $('#reqNo').val();
            var chequeNo    = $('#chequeNo').val();
            var orgId       = $('#orgId').val();
            var prjId       = $('#prjId').val();
            var subPrjId    = $('#subPrjId').val();
            var deptmntId   = $('#deptmntId').val(); 
            var purposId    = $('#purposId').val();
            var prtyNmId    = $('#prtyNmId').val();
            var chqTyp      = $('#chqTyp').val();
            var amnt        = $('#amnt').val();
            var createdId   = $('#createdId').val();
            var issueById   = $('#issueById').val();
            var recivedId   = $('#recivedId').val();
            var recive_sts  = $('#recive_sts').val();  
            var sts         = $('#sts').val();
            var cncl_rtn_raisedId= $('#cncl_rtn_raisedId').val();
            var apvl_sts    = $('#apvl_sts').val();
            var col         = $('#col').val();
            var ord         = $('#ord').val();
            var searchall   =  $('#search_input_all').val();
            var tab_listdata= "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo '';}?>";
            var menuid = $('#menuid').val();
            var from_dt = $('#from_date').val().replace(/-/g, '/');
            if (from_dt) {
                var parts = from_dt.split('/');
                from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }

            var to_dt = $('#to_date').val().replace(/-/g, '/');
            if (to_dt) {
                var parts = to_dt.split('/');
                to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }
            $.ajax({
                url: "cheque_cnclRtrn_Apvr_List_ajax.php", 
                method: "POST",    
                data: {
                    action: "list_dtls",
                    page: current,
                    limit: limit,
                    start: start,
                    col: col,
                    ord: ord,
                    from_dt: from_dt,
                    to_dt:to_dt,
                    reqNo:reqNo,
                    chequeNo:chequeNo,
                    orgId:orgId,
                    deptmntId:deptmntId,
                    purposId:purposId,
                    prtyNmId:prtyNmId,
                    chqTyp:chqTyp,
                    amnt:amnt,
                    createdId:createdId,
                    recivedId:recivedId,
                    recive_sts:recive_sts,
                    sts:sts,
                    searchall:searchall,
                    tab_listdata:tab_listdata,
                    menuid:menuid,
                    prjId:prjId,
                    subPrjId:subPrjId,
                    cncl_rtn_raisedId:cncl_rtn_raisedId,
                    apvl_sts:apvl_sts,
                    issueById:issueById
                }, 
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },               
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('#listing_tab tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);     
                }
            });
        }

        function navPage(current) {
            $('li.page-item').removeClass('active');    
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current);
        }

        $(document).ready(function(){
            load_data(); 
            //$('#listing_tab th').addClass('sorting');            
       
        });  
    </script> 
    <script>
        $(document).ready(function(){
            getSubProject();
        });
        //- get dynamic sub project 
        function getSubProject() {
            var prjId = $("#prjId").val();
            $("#subPrjId").val('');
            $.ajax({
                url: "getSubproject_ajax.php", 
                method: "POST",
                data: { p_id:prjId},
                dataType: "html",
                success: function (data) {
                    $("#subPrjId").html(data);
                }
            });
        }

    </script>
    <script>
        //----PDF-----
        function download_pdf(option) {
            var reqNo       = $('#reqNo').val();
            var chequeNo    = $('#chequeNo').val();
            var orgId       = $('#orgId').val();
            var prjId       = $('#prjId').val();
            var subPrjId    = $('#subPrjId').val();
            var deptmntId   = $('#deptmntId').val(); 
            var purposId    = $('#purposId').val();
            var prtyNmId    = $('#prtyNmId').val();
            var chqTyp      = $('#chqTyp').val();
            var amnt        = $('#amnt').val();
            var createdId   = $('#createdId').val();
            var issueById   = $('#issueById').val();
            var recivedId   = $('#recivedId').val();
            var recive_sts  = $('#recive_sts').val();  
            var sts         = $('#sts').val();
            var cncl_rtn_raisedId= $('#cncl_rtn_raisedId').val();
            var apvl_sts    = $('#apvl_sts').val();
            var col         = $('#col').val();
            var ord         = $('#ord').val();
            var searchall   =  $('#search_input_all').val();
            var tab_listdata= "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo '';}?>";
            var menuid = $('#menuid').val();
            var from_dt = $('#from_date').val().replace(/-/g, '/');
            if (from_dt) {
                var parts = from_dt.split('/');
                from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }

            var to_dt = $('#to_date').val().replace(/-/g, '/');
            if (to_dt) {
                var parts = to_dt.split('/');
                to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }
            if(option == 1){
                var list_dtls = 'list_dtls';
                window.location.replace("cheque_cnclRtrn_Apvr_List_pdf.php?action=" + list_dtls + "&reqNo=" + reqNo + "&orgId=" + orgId + "&purposId=" + purposId + "&prtyNmId=" + prtyNmId + "&chqTyp=" + chqTyp +  "&amnt=" + amnt + "&createdId=" + createdId + "&sts=" + sts + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid + "&chequeNo=" + chequeNo + "&deptmntId=" + deptmntId + "&recivedId=" + recivedId + "&recive_sts=" + recive_sts + "&prjId=" + prjId + "&subPrjId=" + subPrjId  + "&cncl_rtn_raisedId=" + cncl_rtn_raisedId + "&apvl_sts=" + apvl_sts + "&issueById=" + issueById);
            }
        }
        //----Excel-----
        function download_excel(option) {
            var reqNo       = $('#reqNo').val();
            var chequeNo    = $('#chequeNo').val();
            var orgId       = $('#orgId').val();
            var prjId       = $('#prjId').val();
            var subPrjId    = $('#subPrjId').val();
            var deptmntId   = $('#deptmntId').val(); 
            var purposId    = $('#purposId').val();
            var prtyNmId    = $('#prtyNmId').val();
            var chqTyp      = $('#chqTyp').val();
            var amnt        = $('#amnt').val();
            var createdId   = $('#createdId').val();
            var issueById   = $('#issueById').val();
            var recivedId   = $('#recivedId').val();
            var recive_sts  = $('#recive_sts').val();  
            var sts         = $('#sts').val();
            var cncl_rtn_raisedId= $('#cncl_rtn_raisedId').val();
            var apvl_sts    = $('#apvl_sts').val();
            var col         = $('#col').val();
            var ord         = $('#ord').val();
            var searchall   =  $('#search_input_all').val();
            var tab_listdata= "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo '';}?>";
            var menuid = $('#menuid').val();
            var from_dt = $('#from_date').val().replace(/-/g, '/');
            if (from_dt) {
                var parts = from_dt.split('/');
                from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }

            var to_dt = $('#to_date').val().replace(/-/g, '/');
            if (to_dt) {
                var parts = to_dt.split('/');
                to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
            }
            if(option == 2){
                 var list_dtls = 'list_dtls';
                $.ajax({
                    url: "cheque_cnclRtrn_Apvr_List_excel.php",
                    method: "POST",
                    data: {
                        action: "list_dtls",col: col, ord: ord, from_dt: from_dt, to_dt:to_dt, reqNo:reqNo, orgId:orgId, purposId:purposId, prtyNmId:prtyNmId, chqTyp:chqTyp, amnt:amnt, createdId:createdId, sts:sts, searchall:searchall, tab_listdata:tab_listdata, menuid:menuid,chequeNo:chequeNo,deptmntId:deptmntId,recivedId:recivedId,recive_sts:recive_sts,prjId:prjId,subPrjId:subPrjId,cncl_rtn_raisedId:cncl_rtn_raisedId,apvl_sts:apvl_sts,issueById:issueById
                    },
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'text/csv'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'cheque_Return_cancleApval_List.csv';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                })
            }
            if(option == 3){
                 var list_dtls = 'list_dtls';
                $.ajax({
                    url: "cheque_cnclRtrn_Apvr_List_All_excel.php",
                    method: "POST",
                    data: {
                        action: "list_dtls",col: col, ord: ord, from_dt: from_dt, to_dt:to_dt, reqNo:reqNo, orgId:orgId, purposId:purposId, prtyNmId:prtyNmId, chqTyp:chqTyp, amnt:amnt, createdId:createdId, sts:sts, searchall:searchall, tab_listdata:tab_listdata, menuid:menuid,chequeNo:chequeNo,deptmntId:deptmntId,recivedId:recivedId,recive_sts:recive_sts,prjId:prjId,subPrjId:subPrjId,cncl_rtn_raisedId:cncl_rtn_raisedId,apvl_sts:apvl_sts,issueById:issueById
                    },
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'text/csv'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'cheque_Return_cancleApval_All_List.csv';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                })
            }
            
        }
    </script> 
    
   
   






