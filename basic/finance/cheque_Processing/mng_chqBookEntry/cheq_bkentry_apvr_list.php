<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    require_once('../../../new_header.php');
?> 
    <title>Cheque Book Entry Approval List : Suryam Group</title>
<?php
    $menulink_url = 'finance/cheque_Processing/mng_chqBookEntry/cheq_bkentry_apvr_list.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID'];
   

    $val_tab_list = $_GET['tab_list'];
    if($val_tab_list !=''){
        if($val_tab_list == 'hold_tab')$acive_class1 = 'active';
        else $acive_class1 = '';
    }else{
        $acive_class = 'active';
    }
    
    //---pending count 
    $main_id_name        = "id"; //- main table primary id name
    $maintable           = 'chq_bkentry'; //- main table name
    $main_tbl_apvlstatus = 'apvl_status'; //- main table approval status 
    $main_tbl_stage      = 'stage_no'; //- main table stage no 
    $sub_prjvar          = ''; //-main table subproject name
    $created_by          = "createdby"; //- main table created by 
    $amntfield           = "";  //-amount column in maintable 
    $histrytable         = "chq_bkentry_history"; //- history table 
    $history_fornid      = "chq_bkentry_id"; //-history table foreign id
    $histry_apvlid       = "aprvr_id"; //= history table approved by id
    $histry_act_status   = 'approval_status'; //= history table where aproval_status status store
    $stagenocol          = "history_stage_no"; //- history table stage no
    $typefield           = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue           = '';
    $orgId               = 'orgs'; //- main table orgnisation column name
    $group_id_nm         = '';

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status,$main_id_name,$amntfield,$stagenocol,$orgId,$group_id_nm);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }


    /* $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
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
        $wherecon1 .=" AND x.`apvl_status` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no < '" . $stagevalue . "')";
    }else{
        $wherecon1 .=" AND x.`apvl_status` IN ('0','2') ";
    }

    
    } else {  
        if($prllel_id == '1'){
            $stagevalue = $stage_no - 1;
            $stageval = $totalapprovalstage - 1;
            // $wherecon1 .=" AND x.`approvestatus` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no = '" . $stageval . "')";
            $wherecon1 .=" AND x.`apvl_status` IN ('0','2') ";
        }else{
            
            $wherecon1 .=" AND x.`apvl_status` IN ('0','2') ";
        }       
    }
    $test = "SELECT x.`id`, x.`orgs`, x.`createdby`, x.`apvl_status`, x.`stage_no` FROM `chq_bkentry` x WHERE x.`status`='1' $wherecon1 ORDER BY x.`id` DESC";
    $result1 = mysqli_query($con, $test);
    $pend_cunt = 0;
    while ($fetch = mysqli_fetch_object($result1)) {
        $main_id       = $fetch->id;
        $orgId         = $fetch->orgs;
        $createdby     = $fetch->createdby;
        $apvl_status   = $fetch->apvl_status;
        $stage_no      = $fetch->stage_no;
        
        $prj_id        = '';
        $subprj_id     = '';
        $reqamount     = '';
        $deptid        = getdeptid($con, $createdby); //- department id 

        //- status with
        $main_id_name      = "id";
        $histrytable       = "chq_bkentry_history"; //- history table 
        $history_fornid    = "chq_bkentry_id";
        $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
        $histry_act_status = 'approval_status'; //= history table where aproval_status status store
        $histry_remrk      = "remarks"; //history table 
        $stagenocol        = "history_stage_no"; //- history table stage no
        
        //---get pending ---
        $approver_dtls = checkbutton($con, $menuid, $stage_no, $apvl_status, $prj_id, $subprj_id, $deptid, $reqamount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $createdby, $stagenocol,$orgId);
        $approvers_array = explode(",", $approver_dtls);
        if(in_array($sessionid, $approvers_array)){
            $pend_cunt++; 
        }
    } */

    //--for hold
    $queryData = "SELECT id FROM `chq_bkentry` WHERE `status`='1'";
    $hold    = mysqli_query($con, $queryData . " AND `apvl_status`='4' AND aprovl_by='$sessionid' ");

    $tot_hold    = mysqli_num_rows($hold);
    
?>

    <style type="text/css">
        .table-responsive {
            max-height: calc(100vh - 150px); 
            overflow-x: auto;
            overflow-y: auto;
            width: 100%;
            position: relative;
        }

        .table-responsive::-webkit-scrollbar {
            height: 8px;
            background: #f1f1f1; 
        }
        .table-responsive::-webkit-scrollbar-thumb {
            background: #888; 
            border-radius: 4px; 
        }
        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #555; 
        }
        .table-responsive::-webkit-scrollbar:vertical {
            width: 0;
        }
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
            /*white-space: nowrap;*/ 
        }

        @media (max-width: 768px) {
            #listing_tab {
                display: table;
            }
            #listing_tab th, #listing_tab td {
                display: table-cell; 
                /*white-space: nowrap; */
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
          .table_column_filter{
          right: 0;
          padding: 0;
          box-shadow: unset;
          border: unset;
          top: 60px;
          position: absolute;
          z-index: 9999;
          display: none;
          }
          .table_column_filter.open{
          display:block;
          }
    </style>

    <div id="page-wrapper">
        <section class="top-sec" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                    <h4 class="alert-success my-1 p-1 text-center">Cheque Book Entry Approval List Details</h4>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                                <ul class="nav nav-tabs" id="tab">
                                    <li class="<?=$acive_class ?>">
                                        <a href="cheq_bkentry_apvr_list.php" aria-expanded="true">Pending <span class="badge"><?php echo $pend_cunt; ?></span></a>
                                    </li>
                                     <li class="<?=$acive_class1?>">
                                        <a href="cheq_bkentry_apvr_list.php?tab_list=<?php echo 'hold_tab';?>" aria-expanded="true">Hold <span class="badge"><?php echo $tot_hold; ?></span></a>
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
                                                        <select name="orgId" id="orgId" required class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Organisation--</option>
                                                            <?php
                                                            $getOrg = mysqli_query($con,"SELECT o.`id`,o.organisation FROM `chq_bkentry` x LEFT JOIN `prj_organisation` o ON x.orgs=o.id WHERE x.`status` = '1' AND x.orgs!='' GROUP BY o.`id` ORDER BY o.`organisation` ASC");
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
                                                        <select name="bnkId" id="bnkId" class="form-control select2" onchange="load_data('',0)">
                                                            <?php
                                                            $getbnkid = mysqli_query($con, "SELECT x.banknm,y.id,y.`bankname` FROM `chq_bkentry` x INNER JOIN `fin_bankname` y ON x.`banknm`=y.`id` WHERE x.`status`='1' GROUP BY x.banknm ORDER BY y.bankname ASC");
                                                            echo "<option value=''>--Bank Name--</option>";
                                                            if($getbnkid->num_rows > 0){
                                                                while ($ftch_bnkid = $getbnkid->fetch_object()) {
                                                                    echo "<option value='".$ftch_bnkid->id."'>".$ftch_bnkid->bankname."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="acuntNo" id="acuntNo" class="form-control select2" onchange="load_data('',0)">
                                                            <?php
                                                            $getacntN = mysqli_query($con, "SELECT x.`bankacno`,c.`id`,c.`accnum` FROM `chq_bkentry` x INNER JOIN `fin_bank` c ON x.`bankacno`=c.`id` WHERE x.`status`='1' GROUP BY x.`bankacno` ORDER BY c.`accnum` ASC");
                                                            echo "<option value=''>--Account Number--</option>";
                                                            if($getacntN->num_rows > 0){
                                                                while ($ftch_acntN = $getacntN->fetch_object()) {
                                                                    echo "<option value='".$ftch_acntN->id."'>".$ftch_acntN->accnum."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="chq_bkNo" id="chq_bkNo" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Cheque Book Number--</option>
                                                            <?php
                                                            $getchqbkn = mysqli_query($con, "SELECT x.`chkbk_no` FROM `chq_bkentry` x WHERE x.`status`='1' GROUP BY x.`chkbk_no` ORDER BY CAST(x.`chkbk_no` AS UNSIGNED) ASC");
                                                            if($getchqbkn->num_rows > 0){
                                                                while ($ftch_chqbkn = $getchqbkn->fetch_object()) {
                                                                    echo "<option value='".$ftch_chqbkn->chkbk_no."'>".$ftch_chqbkn->chkbk_no."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="total_chq" id="total_chq" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Total Cheque--</option>
                                                            <?php
                                                            $gettotlchq = mysqli_query($con, "SELECT x.`no_of_leaf` FROM `chq_bkentry` x WHERE x.`status`='1' GROUP BY x.`no_of_leaf` ORDER BY CAST(x.`no_of_leaf` AS UNSIGNED) ASC");
                                                            if($gettotlchq->num_rows > 0){
                                                                while ($ftch_totlchq = $gettotlchq->fetch_object()) {
                                                                    echo "<option value='".$ftch_totlchq->no_of_leaf."'>".$ftch_totlchq->no_of_leaf."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="first_chq" id="first_chq" required class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--1st Cheque No.--</option>
                                                            <?php
                                                            $getfstchqN = mysqli_query($con, "SELECT x.id, x.fst_chqkno FROM chq_bkentry x WHERE x.status = '1' GROUP BY x.fst_chqkno ORDER BY LENGTH(fst_chqkno) = LENGTH(CAST(fst_chqkno AS UNSIGNED)) DESC, CAST(fst_chqkno AS UNSIGNED) ASC ");

                                                            if ($getfstchqN->num_rows > 0) {
                                                                while ($ftch_fstchqN = mysqli_fetch_object($getfstchqN)) {
                                                                    echo "<option value='" . $ftch_fstchqN->fst_chqkno . "'>" . $ftch_fstchqN->fst_chqkno . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="lst_chqNo" id="lst_chqNo" required class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Last Cheque No.--</option>
                                                            <?php
                                                            $getlstchqN = mysqli_query($con, "SELECT x.`lst_chkbkno` FROM `chq_bkentry` x WHERE x.`status`='1' GROUP BY x.`lst_chkbkno` ORDER BY CAST(x.`lst_chkbkno` AS UNSIGNED) ASC");
                                                            if($getlstchqN->num_rows > 0){
                                                                while ($ftch_lstchqN = $getlstchqN->fetch_object()) {
                                                                    echo "<option value='".$ftch_lstchqN->lst_chkbkno."'>".$ftch_lstchqN->lst_chkbkno."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="createdId" id="createdId" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Created By--</option>
                                                            <?php
                                                            $getempId = mysqli_query($con, "SELECT x.`createdby`,m.`id`,m.`fullname` AS `createdNam` FROM `chq_bkentry` x LEFT JOIN `mstr_emp` m ON x.createdby=m.id WHERE x.`status` = '1' GROUP BY x.`createdby` ORDER BY m.`fullname` ASC");
                                                            if($getempId->num_rows > 0){
                                                                while ($ftch_empId = $getempId->fetch_object()) {
                                                                    echo "<option value='".$ftch_empId->id."'>".$ftch_empId->createdNam."</option>";
                                                                }
                                                            } 
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="sts" class="form-control select2" id="sts" onchange="load_data('',0);">
                                                            <option value=''>---Status---</option>
                                                            <option value='0'>Pending</option>
                                                            <option value='4'>Hold</option>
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
                                                        <select class="form-control select2" name="state" id="maxRows" onChange="load_data('',0);">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                            <option value="500">All (Max 500)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-8 col-0"></div>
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
                                                            <th id="o.organisation" class="text-center sorting">Organisation</th>
                                                            <th id="a.bankname" class="text-center sorting">Bank Name</th>
                                                            <th id="accnum" class="text-center sorting">Account Number</th>
                                                            <th id="cheque_bookNo" class="text-center sorting">Cheque Book Number</th>
                                                            <th id="x.issudt" class="text-center sorting">Issue  Date</th>
                                                            <th id="no_of_leaf" class="text-center sorting">Total Cheque</th>
                                                            <th id="fst_chqkno" class="text-center sorting">1st Cheque No.</th>
                                                            <th id="lst_chkbkno" class="text-center sorting">Last Cheque No.</th>
                                                            <th id="m.fullname" class="text-center sorting">Created By</th>
                                                            <th id="x.created_on" class="text-center sorting">Created Date</th>
                                                            <th id="statusData" class="text-center sorting">Status</th>
                                                            <th id="statusData_Dtls" class="text-center sorting">Approval Status Details</th>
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
            var limit     = $('#maxRows').val();
            var orgId     = $('#orgId').val();
            var bnkId     = $('#bnkId').val();
            var acuntNo   = $('#acuntNo').val();
            var chq_bkNo  = $('#chq_bkNo').val();
            var total_chq = $('#total_chq').val();
            var first_chq = $('#first_chq').val();
            var subfirst_chq  = $('#subfirst_chq').val();
            var lst_chqNo = $('#lst_chqNo').val(); 
            var createdId = $('#createdId').val();
            var sts       = $('#sts').val();
            var col       = $('#col').val();
            var ord       = $('#ord').val();
            var searchall =  $('#search_input_all').val();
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
                url: "cheq_bkentry_apvr_list_ajax.php", 
                method: "POST",    
                data: {
                    action: "user_list_dtls",
                    page: current,
                    limit: limit,
                    start: start,
                    col: col,
                    ord: ord,
                    from_dt: from_dt,
                    to_dt:to_dt,
                    orgId:orgId,
                    bnkId:bnkId,
                    acuntNo:acuntNo,
                    chq_bkNo:chq_bkNo,
                    total_chq:total_chq,
                    first_chq:first_chq,
                    lst_chqNo:lst_chqNo,
                    createdId:createdId,
                    sts:sts,
                    searchall:searchall,
                    tab_listdata:tab_listdata,
                    menuid:menuid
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
        //----PDF-----
        function download_pdf(option) {
            var orgId     = $('#orgId').val();
            var bnkId     = $('#bnkId').val();
            var acuntNo   = $('#acuntNo').val();
            var chq_bkNo  = $('#chq_bkNo').val();
            var total_chq = $('#total_chq').val();
            var first_chq = $('#first_chq').val();
            var lst_chqNo = $('#lst_chqNo').val(); 
            var createdId = $('#createdId').val();
            var sts       = $('#sts').val();
            var col       = $('#col').val();
            var ord       = $('#ord').val();
            var searchall =  $('#search_input_all').val();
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
                var user_list_dtls = 'user_list_dtls';
               window.location.replace("cheq_bkentry_apvr_list_pdf.php?action=" + user_list_dtls +"&orgId=" + encodeURIComponent(orgId) + "&bnkId=" + encodeURIComponent(bnkId) + "&acuntNo=" + encodeURIComponent(acuntNo) + "&chq_bkNo=" + encodeURIComponent(chq_bkNo) + "&total_chq=" + encodeURIComponent(total_chq) + "&first_chq=" + encodeURIComponent(first_chq) + "&lst_chqNo=" + encodeURIComponent(lst_chqNo) + "&createdId=" + encodeURIComponent(createdId) + "&sts=" + encodeURIComponent(sts) + "&searchall=" + encodeURIComponent(searchall) + "&tab_listdata=" + encodeURIComponent(tab_listdata) + "&menuid=" + encodeURIComponent(menuid) + "&from_dt=" + encodeURIComponent(from_dt) + "&to_dt=" + encodeURIComponent(to_dt));
               allActivity("PDF Data");
            }
        }
        //----Excel-----
        function download_excel(option) {
            var orgId     = $('#orgId').val();
            var bnkId     = $('#bnkId').val();
            var acuntNo   = $('#acuntNo').val();
            var chq_bkNo  = $('#chq_bkNo').val();
            var total_chq = $('#total_chq').val();
            var first_chq = $('#first_chq').val();
            var lst_chqNo = $('#lst_chqNo').val(); 
            var createdId = $('#createdId').val();
            var sts       = $('#sts').val();
            var col       = $('#col').val();
            var ord       = $('#ord').val();
            var searchall =  $('#search_input_all').val();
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
            
            if(option == '2'){
                var user_list_dtls = 'user_list_dtls';
                $.ajax({
                    url: "cheq_bkentry_apvr_list_excel.php",
                    method: "POST",
                    data: {
                        action: "user_list_dtls",col: col, ord: ord, from_dt: from_dt, to_dt:to_dt,orgId:orgId, bnkId:bnkId, acuntNo:acuntNo, chq_bkNo:chq_bkNo, total_chq:total_chq,first_chq:first_chq,lst_chqNo:lst_chqNo, createdId:createdId, sts:sts, searchall:searchall, tab_listdata:tab_listdata, menuid:menuid
                    },
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'text/csv'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'Cheque_BookEntry_Approval_List.csv';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                        allActivity("Excel Data");
                    }
                });
            }
            if(option == '3'){
                var list_dtls = 'list_dtls';
                $.ajax({
                    url: "cheq_bkentry_apvr_list_All_excel.php",
                    method: "POST",
                    data: {
                        action: "list_dtls",col: col, ord: ord, from_dt: from_dt, to_dt:to_dt,orgId:orgId, bnkId:bnkId, acuntNo:acuntNo, chq_bkNo:chq_bkNo, total_chq:total_chq,first_chq:first_chq,lst_chqNo:lst_chqNo, createdId:createdId, sts:sts, searchall:searchall, tab_listdata:tab_listdata, menuid:menuid
                    },
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'text/csv'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'Cheque_BookEntry_Approval_All_List.csv';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                        allActivity("All Excel Data");
                    }
                });
            }
            
        }
    </script> 
    <script>
        // === All activity start
        var module = "Finance";
        var sub_module = "Cheque Processing";
        var sub_sub_module = "Cheque Book Entry";
        var sub_sub_module2 = "Cheque Book Approval";
        var module_dtls = "finance/cheque_Processing/mng_chqBookEntry/cheq_bkentry_apvr_list.php";
        var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
        var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
        var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";

        function allActivity(action) {
            $.ajax({
                url: activity_url,
                method: "POST",
                data: {
                    module: module,
                    sub_module: sub_module,
                    sub_sub_module: sub_sub_module,
                    sub_sub_module2: sub_sub_module2,
                    sts_dtls: action,
                    module_dtls: module_dtls,
                    ip_address: ip_address,
                    sessionid: sessionid,
                },
                success: function(response) {
                    console.log("All Activity:", response);
                },
                error: function(xhr, status, error) {
                    console.error("Error in All Activity AJAX request:", error);
                },
            });
        }
    </script>
    
   
   






