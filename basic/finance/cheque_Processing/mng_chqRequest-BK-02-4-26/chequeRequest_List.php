<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    require_once('../../../new_header.php');
?> 
    <title>Cheque Request List : Suryam Group</title>
<?php
    $menulink_url = 'finance/cheque_Processing/mng_chqRequest/chequeRequest_apvr_List.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID'];
   

    $val_tab_list = $_GET['tab_list'];
    if($val_tab_list !=''){
        if($val_tab_list == 'pending_tab')$acive_class1 = 'active';
        else $acive_class1 = '';
        if($val_tab_list == 'approval_tab')$acive_class2 = 'active';
        else $acive_class2 = '';
        if($val_tab_list == 'recheck_tab')$acive_class3 = 'active';
        else $acive_class3 = '';
        if($val_tab_list == 'reject_tab')$acive_class4 = 'active';
        else $acive_class4 = '';
        if($val_tab_list == 'hold_tab')$acive_class5 = 'active';
        else $acive_class5 = '';
    }else{
        $acive_class = 'active';
    }
    

    $all= mysqli_query($con, "SELECT id FROM `chq_rqentry` WHERE `status`='1' AND created_by='$sessionid' ");
    $approve= mysqli_query($con, "SELECT id FROM `chq_rqentry` WHERE `status`='1' AND `aprvl_status`='1' AND created_by='$sessionid' ");
    $pending= mysqli_query($con, "SELECT id FROM `chq_rqentry` WHERE `status`='1' AND `aprvl_status`IN ( '0','2') AND created_by='$sessionid' ");
    $hold= mysqli_query($con, "SELECT id FROM `chq_rqentry` WHERE `status`='1' AND `aprvl_status`='4' AND created_by='$sessionid' ");
    $reject= mysqli_query($con, "SELECT id FROM `chq_rqentry` WHERE `status`='1' AND `aprvl_status`='6' AND created_by='$sessionid' ");
    $recheck= mysqli_query($con, "SELECT id FROM `chq_rqentry` WHERE `status`='1' AND `aprvl_status`='3' AND created_by='$sessionid' ");

    $tot_all = mysqli_num_rows($all);
    $tot_approve = mysqli_num_rows($approve);
    $tot_pending = mysqli_num_rows($pending);
    $tot_hold = mysqli_num_rows($hold);
    $tot_reject = mysqli_num_rows($reject);
    $tot_recheck = mysqli_num_rows($recheck);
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
                    <h4 class="alert-success my-1 p-1 text-center">Cheque Request List Details</h4>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                                <ul class="nav nav-tabs" id="tab">
                                    <li class="<?=$acive_class ?>">
                                        <a href="chequeRequest_List.php" aria-expanded="true">All <span class="badge"><?php echo $tot_all; ?></span></a>
                                    </li>
                                     <li class="<?=$acive_class1?>">
                                        <a href="chequeRequest_List.php?tab_list=<?php echo 'pending_tab';?>" aria-expanded="true">Pending <span class="badge"><?php echo $tot_pending; ?></span></a>
                                    </li>
                                    <li class="<?=$acive_class5?>">
                                        <a href="chequeRequest_List.php?tab_list=<?php echo 'hold_tab';?>" aria-expanded="false">Hold <span class="badge"><?php echo $tot_hold; ?></span></a>
                                    </li>
                                    <li class="<?=$acive_class4?>">
                                        <a href="chequeRequest_List.php?tab_list=<?php echo 'reject_tab';?>" aria-expanded="true">Reject<span class="badge"><?php echo $tot_reject; ?></span></a>
                                    </li>
                                    <li class="<?=$acive_class3?>">
                                        <a href="chequeRequest_List.php?tab_list=<?php echo 'recheck_tab';?>" aria-expanded="true">Recheck<span class="badge"><?php echo $tot_recheck; ?></span></a>
                                    </li>
                                    <li class="<?=$acive_class2?>">
                                        <a href="chequeRequest_List.php?tab_list=<?php echo 'approval_tab';?>" aria-expanded="true">Approved<span class="badge"><?php echo $tot_approve; ?></span></a>
                                    </li>
                                </ul>
                                <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>"> <!--menu-->
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_pdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excel(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excel(3)" data-original-title="Download All Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a href="chequeRequest_add.php" class="btn btn-primary btn-xs" style="font-weight: bold;">Raise</a>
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
                                                            $getreqNo = mysqli_query($con, "SELECT id,chquniqnm FROM `chq_rqentry` WHERE `status`='1' ORDER BY `chquniqnm` DESC");
                                                            echo "<option value=''>--Cheques Request No--</option>";
                                                            if($getreqNo->num_rows > 0){
                                                                while ($ftch_reqNo = $getreqNo->fetch_object()) {
                                                                    echo "<option value='".$ftch_reqNo->chquniqnm."'>".$ftch_reqNo->chquniqnm."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="orgId" id="orgId" required class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Organisation--</option>
                                                            <?php
                                                            $getOrg = mysqli_query($con,"SELECT o.`id`,o.organisation FROM `chq_rqentry` x LEFT JOIN `prj_organisation` o ON x.organisation=o.id WHERE x.`status` = '1' AND x.organisation!='' GROUP BY o.`id` ORDER BY o.`organisation` DESC");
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
                                                        <select name="prjId" id="prjId" required class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Project--</option>
                                                            <?php
                                                            $getOrg = mysqli_query($con, "SELECT project AS prj_id,GROUP_CONCAT(DISTINCT pname ORDER BY pname ASC SEPARATOR ', ') AS project_names FROM (SELECT x.prjct AS project, y.pname FROM chq_rqentry x LEFT JOIN prj_project y ON y.id = x.prjct WHERE x.status = '1'
                                                            UNION ALL
                                                            SELECT a.project, y.pname FROM chq_rqentry_apnd a JOIN prj_project y ON y.id = a.project JOIN chq_rqentry x ON x.id = a.chq_rqentryid WHERE x.status = '1') AS combined_projects GROUP BY project ORDER BY project_names ASC ");

                                                            if ($getOrg->num_rows > 0) {
                                                                while ($ftch_Org = mysqli_fetch_object($getOrg)) {
                                                                    echo "<option value='" . $ftch_Org->prj_id . "'>" . $ftch_Org->project_names . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="subPrjId" id="subPrjId" required class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Sub Project--</option>
                                                            <?php
                                                            $getsbp = mysqli_query($con, "SELECT subprjId AS subprj_id,GROUP_CONCAT(DISTINCT spname ORDER BY spname ASC SEPARATOR ', ') AS subproject_names FROM (SELECT x.subprjct AS subprjId, y.spname FROM chq_rqentry x LEFT JOIN prj_subproject y ON y.id = x.subprjct WHERE x.status = '1' AND x.subprjct IS NOT NULL AND x.subprjct <> 0
                                                            UNION ALL
                                                            SELECT a.subprjId, y.spname FROM chq_rqentry_apnd a JOIN prj_subproject y ON y.id = a.subprjId JOIN chq_rqentry x ON x.id = a.chq_rqentryid WHERE x.status = '1' AND a.subprjId IS NOT NULL AND a.subprjId <> 0) AS combined_subprojects GROUP BY subprjId ORDER BY subproject_names ASC ");

                                                            if ($getsbp->num_rows > 0) {
                                                                while ($ftch_sbp = mysqli_fetch_object($getsbp)) {
                                                                    echo "<option value='" . $ftch_sbp->subprj_id . "'>" . $ftch_sbp->subproject_names . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="po_noId" id="po_noId" required class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Po No.--</option>
                                                            <?php
                                                            $getpo = mysqli_query($con, "SELECT DISTINCT a.pono FROM chq_rqentry_apnd a JOIN chq_rqentry x ON a.chq_rqentryid = x.id WHERE x.propstyp = '1' AND a.pono IS NOT NULL AND a.pono != '' ORDER BY CAST(SUBSTRING_INDEX(a.pono, '/', -1) AS UNSIGNED) ASC");
                                                        
                                                            if ($getpo->num_rows > 0) {
                                                                while ($ftch_po = mysqli_fetch_object($getpo)) {
                                                                    echo "<option value='" . $ftch_po->pono . "'>" . $ftch_po->pono . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="deparmntId" id="deparmntId" required class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Department--</option>
                                                            <?php
                                                            $getdpt = mysqli_query($con,"SELECT x.`dprtmnt`,dpt.`id`,dpt.`dept_name` FROM `chq_rqentry` x LEFT JOIN `hr_department` dpt ON x.`dprtmnt` = dpt.`id` WHERE x.`status` = '1' GROUP BY dpt.`id` ORDER BY dpt.`dept_name` DESC");
                                                            if($getdpt->num_rows > 0){
                                                                while ($ftch_dpt = mysqli_fetch_object($getdpt)) {
                                                                    echo "<option value='" . $ftch_dpt->id . "'>" . $ftch_dpt->dept_name . "</option>";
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
                                                                WHEN x.`propstyp` = '1' THEN 'SUPPLY'
                                                                WHEN x.`prpsnm` = 0 THEN 'OTHERS(SPECIFY DETAILS)'
                                                                WHEN x.`prpsnm` = 2 THEN 'Insurance'
                                                                WHEN x.`prpsnm` = 3 THEN 'Finance'
                                                                WHEN x.`prpsnm` = 4 THEN 'New account Opening'
                                                                WHEN x.`prpsnm` = 5 THEN 'For Unsecured Loan'
                                                                WHEN x.`prpsnm` = 6 THEN 'DD'
                                                                WHEN x.`prpsnm` = 7 THEN 'FD'
                                                                WHEN x.`prpsnm` = 8 THEN 'Vendor'
                                                                WHEN x.`prpsnm` = 9 THEN 'Transporter'
                                                                WHEN x.`prpsnm` = 10 THEN 'Employee'
                                                                ELSE 'Unknown'
                                                            END AS `purpose`,
                                                            CASE 
                                                                WHEN x.`propstyp` = '1' THEN x.`propstyp`
                                                                ELSE x.`prpsnm`
                                                            END AS `purpose_value` FROM `chq_rqentry` x WHERE x.`status`='1' ORDER BY `purpose` ASC"); 
                                                            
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
                                                            // $getprtyId = mysqli_query($con, "SELECT CASE  WHEN x.`propstyp` != '1' THEN x.`prtyother` ELSE s.`supplier_name` END AS `party_name`,CASE  WHEN x.`propstyp` != '1' THEN 2  ELSE 1 END AS priority FROM `chq_rqentry` x LEFT JOIN `prj_supplier` s ON x.`prtynm` = s.`id` AND s.`status` = '1' WHERE x.`status` = '1' GROUP BY CASE WHEN x.`propstyp` != '1' THEN x.`prtyother` ELSE s.`supplier_name` END ORDER BY party_name ASC ");
                                                            $getprtyId = mysqli_query($con, "SELECT 
                                                                                                    CASE  
                                                                                                        WHEN x.`propstyp` != '1' THEN x.`prtyother` 
                                                                                                        ELSE s.`supplier_name` 
                                                                                                    END AS `party_name`
                                                                                                FROM `chq_rqentry` x 
                                                                                                LEFT JOIN `prj_supplier` s ON x.`prtynm` = s.`id` AND s.`status` = '1' 
                                                                                                WHERE x.`status` = '1' 
                                                                                                AND (CASE  
                                                                                                        WHEN x.`propstyp` != '1' THEN x.`prtyother` 
                                                                                                        ELSE s.`supplier_name` 
                                                                                                    END IS NOT NULL AND 
                                                                                                    CASE  
                                                                                                        WHEN x.`propstyp` != '1' THEN x.`prtyother` 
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
                                                        <select name="amnt" id="amnt" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Amount--</option>
                                                            <?php
                                                            $getamt = mysqli_query($con, "SELECT id,amount FROM `chq_rqentry` WHERE `status`='1' GROUP BY `amount` ORDER BY `amount` ASC");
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
                                                        <select name="createdId" id="createdId" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Created By--</option>
                                                            <?php
                                                            $getempId = mysqli_query($con, "SELECT x.`created_by`,m.`id`,m.`fullname` AS `createdNam` FROM `chq_rqentry` x LEFT JOIN `mstr_emp` m ON x.created_by=m.id WHERE x.`status` = '1' GROUP BY x.`created_by` ORDER BY m.`fullname` ASC");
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
                                                            <option value=''>---STATUS---</option>
                                                            <option value='0'>Pending</option>
                                                            <option value='1'>Approved</option>
                                                            <option value='4'>Hold</option>
                                                            <option value='6'>Reject</option>
                                                            <option value='3'>Recheck</option>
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
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-0"></div>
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
                                                            <th class="text-center">SN</th>
                                                            <th id="x.entrydate" class="text-center sorting">Request Date</th>
                                                            <th id="x.chquniqnm" class="text-center sorting">Cheques Request Number</th>
                                                            <th id="o.organisation" class="text-center sorting">Organisation </th>
                                                            <th id="x.id" class="text-center sorting">Purpose</th>
                                                            <th id="x.id" class="text-center sorting">Project</th>
                                                            <th id="x.id" class="text-center sorting">Sub Project</th>
                                                            <th id="x.id" class="text-center sorting">PO No.</th>
                                                            <th id="dpt.dept_name" class="text-center sorting">Department</th>
                                                            <th id="party_name" class="text-center sorting">Party Name</th>
                                                            <th id="x.chqtyp" class="text-center sorting">Cheque Type</th>
                                                            <th id="x.amount" class="text-center sorting">Amount</th>
                                                            <th id="m.fullname" class="text-center sorting">Created By</th>
                                                            <th id="x.id" class="text-center sorting">Created Date</th>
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
            var limit     = $('#maxRows').val();
            var reqNo    = $('#reqNo').val();
            var orgId    = $('#orgId').val();
            var prjId    = $('#prjId').val();
            var subPrjId = $('#subPrjId').val();
            var po_noId    = $('#po_noId').val();
            var deparmntId = $('#deparmntId').val();
            var purposId = $('#purposId').val();
            var prtyNmId = $('#prtyNmId').val();
            var chqTyp   = $('#chqTyp').val();
            var amnt     = $('#amnt').val();
            var createdId= $('#createdId').val();
            var sts      = $('#sts').val();
            var col      = $('#col').val();
            var ord      = $('#ord').val();
            var searchall=  $('#search_input_all').val();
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
                url: "chequeRequest_List_ajax.php", 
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
                    orgId:orgId,
                    purposId:purposId,
                    prtyNmId:prtyNmId,
                    chqTyp:chqTyp,
                    amnt:amnt,
                    createdId:createdId,
                    sts:sts,
                    searchall:searchall,
                    tab_listdata:tab_listdata,
                    menuid:menuid,
                    prjId:prjId,
                    subPrjId:subPrjId,
                    po_noId:po_noId,
                    deparmntId:deparmntId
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
            var reqNo    = $('#reqNo').val();
            var orgId    = $('#orgId').val();
            var prjId    = $('#prjId').val();
            var subPrjId = $('#subPrjId').val();
            var po_noId    = $('#po_noId').val();
            var deparmntId = $('#deparmntId').val();
            var purposId = $('#purposId').val();
            var prtyNmId = $('#prtyNmId').val();
            var chqTyp   = $('#chqTyp').val();
            var amnt     = $('#amnt').val();
            var createdId= $('#createdId').val();
            var sts      = $('#sts').val();
            var col      = $('#col').val();
            var ord      = $('#ord').val();
            var searchall=  $('#search_input_all').val();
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
                window.location.replace("chequeRequest_List_pdf.php?action=" + list_dtls + "&reqNo=" + reqNo + "&orgId=" + orgId + "&purposId=" + purposId + "&prtyNmId=" + prtyNmId + "&chqTyp=" + chqTyp +  "&amnt=" + amnt + "&createdId=" + createdId + "&sts=" + sts + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid + "&prjId=" + prjId + "&subPrjId=" + subPrjId + "&po_noId=" + po_noId + "&deparmntId=" + deparmntId);
            }
        }
        //----Excel-----
        function download_excel(option) {
            var reqNo    = $('#reqNo').val();
            var orgId    = $('#orgId').val();
            var prjId    = $('#prjId').val();
            var subPrjId = $('#subPrjId').val();
            var po_noId    = $('#po_noId').val();
            var deparmntId = $('#deparmntId').val();
            var purposId = $('#purposId').val();
            var prtyNmId = $('#prtyNmId').val();
            var chqTyp   = $('#chqTyp').val();
            var amnt     = $('#amnt').val();
            var createdId= $('#createdId').val();
            var sts      = $('#sts').val();
            var col      = $('#col').val();
            var ord      = $('#ord').val();
            var searchall=  $('#search_input_all').val();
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
            var list_dtls = 'list_dtls';
            if(option==2){
                $.ajax({
                    url: "chequeRequest_List_excel.php",
                    method: "POST",
                    data: {
                        action: "list_dtls",col: col, ord: ord, from_dt: from_dt, to_dt:to_dt, reqNo:reqNo, orgId:orgId, purposId:purposId, prtyNmId:prtyNmId, chqTyp:chqTyp, amnt:amnt, createdId:createdId, sts:sts, searchall:searchall, tab_listdata:tab_listdata, menuid:menuid,prjId:prjId,subPrjId:subPrjId,po_noId:po_noId,deparmntId:deparmntId
                    },
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'text/csv'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'ChequeRequest_List.csv';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                })
            }
            if(option==3){
                $.ajax({
                    url: "chequeRequest_List_allData_excel.php",
                    method: "POST",
                    data: {
                        action: "list_dtls",col: col, ord: ord, from_dt: from_dt, to_dt:to_dt, reqNo:reqNo, orgId:orgId, purposId:purposId, prtyNmId:prtyNmId, chqTyp:chqTyp, amnt:amnt, createdId:createdId, sts:sts, searchall:searchall, tab_listdata:tab_listdata, menuid:menuid,prjId:prjId,subPrjId:subPrjId,po_noId:po_noId,deparmntId:deparmntId
                    },
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'text/csv'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'ChequeRequest_List_AllData.csv';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                })
            }
            
        }
    </script> 
    <script>
        // function download_excelpdf(option) {
        //     var reqNo = $('#reqNo').val();
        //     var orgId = $('#orgId').val();
        //     var purposId = $('#purposId').val();
        //     var prtyNmId = $('#prtyNmId').val();
        //     var chqTyp = $('#chqTyp').val();
        //     var amnt = $('#amnt').val();
        //     var createdId = $('#createdId').val();
        //     var sts = $('#sts').val();
        //     var col = $('#col').val();
        //     var ord = $('#ord').val();
        //     var searchall =  $('#search_input_all').val();
        //     var tab_listdata= "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo '';}?>";
        //     var menuid = $('#menuid').val();
        //     var from_dt = $('#from_date').val().replace(/-/g, '/');
        //     if (from_dt) {
        //         var parts = from_dt.split('/');
        //         from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        //     }

        //     var to_dt = $('#to_date').val().replace(/-/g, '/');
        //     if (to_dt) {
        //         var parts = to_dt.split('/');
        //         to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        //     }
        //     alert(option)
        //     if(option == 1){
        //         $.ajax({
        //             url: "chequeRequest_List_pdf.php",
        //             type: "POST",
        //             data: { action: "list_dtls",col: col, ord: ord, from_dt: from_dt, to_dt:to_dt, reqNo:reqNo, orgId:orgId, purposId:purposId, prtyNmId:prtyNmId,chqTyp:chqTyp,
        //                 amnt:amnt, createdId:createdId, sts:sts, searchall:searchall, tab_listdata:tab_listdata, menuid:menuid
        //             },    
        //             xhrFields: {
        //                 responseType: 'blob' 
        //             },
        //             success: function (response, status, xhr) {
        //                 var blob = new Blob([response], { type: "application/pdf" });
        //                 var link = document.createElement('a');
        //                 link.href = window.URL.createObjectURL(blob);
        //                 link.download = "Report.pdf";
        //                 document.body.appendChild(link);
        //                 link.click();
        //                 document.body.removeChild(link);
        //             },
        //             error: function () {
        //                 alert("Error generating PDF");
        //             }
        //         });
        //     }
           
        // }
        //=================================================================================
        // function download_excelpdf(option) {
        //     if (option !== 1) return;

        //     var requestData = {
        //         action: "list_dtls",
        //         reqNo: $('#reqNo').val(),
        //         orgId: $('#orgId').val(),
        //         purposId: $('#purposId').val(),
        //         prtyNmId: $('#prtyNmId').val(),
        //         chqTyp: $('#chqTyp').val(),
        //         amnt: $('#amnt').val(),
        //         createdId: $('#createdId').val(),
        //         sts: $('#sts').val(),
        //         col: $('#col').val(),
        //         ord: $('#ord').val(),
        //         searchall: $('#search_input_all').val(),
        //         menuid: $('#menuid').val(),
        //         from_dt: formatDate($('#from_date').val()),
        //         to_dt: formatDate($('#to_date').val())
        //     };

        //     $.ajax({
        //         url: "chequeRequest_List_pdf.php",
        //         type: "POST",
        //         data: requestData,
        //         xhrFields: { responseType: 'blob' },  // Set response type to blob (binary data)
        //         success: function (response, status, xhr) {
        //             var contentType = xhr.getResponseHeader("Content-Type");

        //             if (contentType && contentType.includes("application/pdf")) {
        //                 var blob = new Blob([response], { type: "application/pdf" });
        //                 var link = document.createElement('a');
        //                 link.href = window.URL.createObjectURL(blob);
        //                 link.download = "Cheque_Report.pdf";
        //                 document.body.appendChild(link);
        //                 link.click();
        //                 document.body.removeChild(link);
        //             } else {
        //                 // If the response is not a PDF, read it as text and display an error message
        //                 var reader = new FileReader();
        //                 reader.onload = function () {
        //                     alert("Error: " + reader.result);
        //                 };
        //                 reader.readAsText(response);
        //             }
        //         },
        //         error: function (xhr, status, error) {
        //             alert("Error generating PDF. Please check server logs.");
        //         }
        //     });
        // }

        // function formatDate(dateString) {
        //     if (!dateString) return '';
        //     var parts = dateString.split('-');
        //     return parts[2] + '-' + parts[1].padStart(2, '0') + '-' + parts[0].padStart(2, '0');
        // }

    </script>
    <!-- <script>
        function download_excelpdf(option) {
            var data = {
                reqNo: $('#reqNo').val(),
                orgId: $('#orgId').val(),
                purposId: $('#purposId').val(),
                chqTyp: $('#chqTyp').val(),
                amnt: $('#amnt').val(),
                createdId: $('#createdId').val(),
                sts: $('#sts').val(),
                col: $('#col').val(),
                ord: $('#ord').val(),
                searchall: $('#search_input_all').val(),
                menuid: $('#menuid').val(),
                from_dt: $('#from_date').val().replace(/-/g, '/'),
                to_dt: $('#to_date').val().replace(/-/g, '/'),
                list_dtls: option == 1 ? 'list_dtls' : ''
            };

            $.ajax({
                url: "generate_pdf.php", // Server-side script that generates PDF
                type: "POST",
                data: data,
                xhrFields: {
                    responseType: 'blob' // Expecting a file response
                },
                success: function (response, status, xhr) {
                    var blob = new Blob([response], { type: "application/pdf" });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = "Report.pdf";
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                },
                error: function () {
                    alert("Error generating PDF");
                }
            });
        }
    </script> -->
   
   






