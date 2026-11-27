<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    require_once('../../../new_header.php');
?> 
    <title>Reject Cheque List : Suryam Group</title>
<?php
    $menulink_url = 'finance/cheque_Processing/mng_rejectCheque/reject_chq_Apvr_list.php';
    $menuid   = getMenuById($con,$menulink_url);// provide menu id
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
    

    
    $queryData = "SELECT id FROM `chq_rejectdtls` WHERE `status`='1'";

    $all     = mysqli_query($con, $queryData . " AND `createdby` = '$sessionid'");
    $approve = mysqli_query($con, $queryData . " AND `apvlstatus`='1' AND createdby='$sessionid' ");
    $pending = mysqli_query($con, $queryData . " AND `apvlstatus`IN ( '0','2') AND createdby='$sessionid' ");
    $hold    = mysqli_query($con, $queryData . " AND `apvlstatus`='4' AND createdby='$sessionid' ");
    $reject  = mysqli_query($con, $queryData . " AND `apvlstatus`='6' AND createdby='$sessionid' ");
    $recheck = mysqli_query($con, $queryData . " AND `apvlstatus`='3' AND createdby='$sessionid' ");

    $tot_all     = mysqli_num_rows($all);
    $tot_approve = mysqli_num_rows($approve);
    $tot_pending = mysqli_num_rows($pending);
    $tot_hold    = mysqli_num_rows($hold);
    $tot_reject  = mysqli_num_rows($reject);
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
                    <h4 class="alert-success my-1 p-1 text-center">Reject Cheque List Details</h4>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                                <ul class="nav nav-tabs" id="tab">
                                    <li class="<?=$acive_class ?>">
                                        <a href="reject_chq_Req_list.php" aria-expanded="true">All <span class="badge"><?php echo $tot_all; ?></span></a>
                                    </li>
                                     <li class="<?=$acive_class1?>">
                                        <a href="reject_chq_Req_list.php?tab_list=<?php echo 'pending_tab';?>" aria-expanded="true">Pending <span class="badge"><?php echo $tot_pending; ?></span></a>
                                    </li>
                                    <li class="<?=$acive_class5?>">
                                        <a href="reject_chq_Req_list.php?tab_list=<?php echo 'hold_tab';?>" aria-expanded="false">Hold <span class="badge"><?php echo $tot_hold; ?></span></a>
                                    </li>
                                    <li class="<?=$acive_class4?>">
                                        <a href="reject_chq_Req_list.php?tab_list=<?php echo 'reject_tab';?>" aria-expanded="true">Reject<span class="badge"><?php echo $tot_reject; ?></span></a>
                                    </li>
                                    <li class="<?=$acive_class3?>">
                                        <a href="reject_chq_Req_list.php?tab_list=<?php echo 'recheck_tab';?>" aria-expanded="true">Recheck<span class="badge"><?php echo $tot_recheck; ?></span></a>
                                    </li>
                                    <li class="<?=$acive_class2?>">
                                        <a href="reject_chq_Req_list.php?tab_list=<?php echo 'approval_tab';?>" aria-expanded="true">Approved<span class="badge"><?php echo $tot_approve; ?></span></a>
                                    </li>
                                </ul>
                                <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>"> <!--menu-->
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_pdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excel(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a href="add_reject_chq.php" class="btn btn-primary btn-xs" style="font-weight: bold;">Raise</a>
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
                                                            $getOrg = mysqli_query($con,"SELECT o.`id`,o.organisation FROM `chq_rejectdtls` x LEFT JOIN `prj_organisation` o ON x.orgnm=o.id WHERE x.`status` = '1' AND x.orgnm!='' GROUP BY o.`id` ORDER BY o.`organisation` ASC");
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
                                                            $getbnkid = mysqli_query($con, "SELECT x.bankname AS bnkId,y.id,y.`bankname` FROM `chq_rejectdtls` x INNER JOIN `fin_bankname` y ON x.`bankname`=y.`id` WHERE x.`status`='1' GROUP BY x.bankname ORDER BY y.bankname ASC");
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
                                                            $getacntN = mysqli_query($con, "SELECT x.`bank_acno`,c.`id`,c.`accnum` FROM `chq_rejectdtls` x INNER JOIN `fin_bank` c ON x.`bank_acno`=c.`id` WHERE x.`status`='1' GROUP BY x.`bank_acno` ORDER BY c.`accnum` ASC");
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
                                                            $getchqbkn = mysqli_query($con, "SELECT x.`chqbk_no`,y.`id`,y.`chkbk_no` FROM `chq_rejectdtls` x LEFT JOIN `chq_bkentry` y ON x.`chqbk_no`=y.`id` WHERE x.`status`='1' GROUP BY x.`chqbk_no` ORDER BY CAST(y.`chkbk_no` AS UNSIGNED) ASC");
                                                            if($getchqbkn->num_rows > 0){
                                                                while ($ftch_chqbkn = $getchqbkn->fetch_object()) {
                                                                    echo "<option value='".$ftch_chqbkn->id."'>".$ftch_chqbkn->chkbk_no."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="chqNo" id="chqNo" class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Cheque Number--</option>
                                                            <?php
                                                            $getchqN = mysqli_query($con, "SELECT x.`chq_no`,y.`id`,y.`no_ofchq` FROM `chq_rejectdtls` x LEFT JOIN `chq_bkno_list` y ON x.`chq_no`=y.`id` WHERE x.`status`='1' GROUP BY x.`chq_no` ORDER BY CAST(y.`no_ofchq` AS UNSIGNED) ASC");
                                                            if($getchqN->num_rows > 0){
                                                                while ($ftch_chqN = $getchqN->fetch_object()) {
                                                                    echo "<option value='".$ftch_chqN->id."'>".$ftch_chqN->no_ofchq."</option>";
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
                                                            $gettotlchq = mysqli_query($con, "SELECT x.`leaf_no` FROM `chq_rejectdtls` x WHERE x.`status`='1' GROUP BY x.`leaf_no` ORDER BY CAST(x.`leaf_no` AS UNSIGNED) ASC");
                                                            if($gettotlchq->num_rows > 0){
                                                                while ($ftch_totlchq = $gettotlchq->fetch_object()) {
                                                                    echo "<option value='".$ftch_totlchq->leaf_no."'>".$ftch_totlchq->leaf_no."</option>";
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
                                                            $getfstchqN = mysqli_query($con, "SELECT x.id, x.chqkno_1st FROM chq_rejectdtls x WHERE x.status = '1' GROUP BY x.chqkno_1st ORDER BY LENGTH(chqkno_1st) = LENGTH(CAST(chqkno_1st AS UNSIGNED)) DESC, CAST(chqkno_1st AS UNSIGNED) ASC ");

                                                            if ($getfstchqN->num_rows > 0) {
                                                                while ($ftch_fstchqN = mysqli_fetch_object($getfstchqN)) {
                                                                    echo "<option value='" . $ftch_fstchqN->chqkno_1st . "'>" . $ftch_fstchqN->chqkno_1st . "</option>";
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
                                                            $getlstchqN = mysqli_query($con, "SELECT x.`lstchqno` FROM `chq_rejectdtls` x WHERE x.`status`='1' GROUP BY x.`lstchqno` ORDER BY CAST(x.`lstchqno` AS UNSIGNED) ASC");
                                                            if($getlstchqN->num_rows > 0){
                                                                while ($ftch_lstchqN = $getlstchqN->fetch_object()) {
                                                                    echo "<option value='".$ftch_lstchqN->lstchqno."'>".$ftch_lstchqN->lstchqno."</option>";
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
                                                            $getempId = mysqli_query($con, "SELECT x.`createdby`,m.`id`,m.`fullname` AS `createdNam` FROM `chq_rejectdtls` x LEFT JOIN `mstr_emp` m ON x.createdby=m.id WHERE x.`status` = '1' GROUP BY x.`createdby` ORDER BY m.`fullname` ASC");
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
                                                        <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);" autocomplete="off">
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
                                                            <option value="500"> All (Max 500) </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-0"></div>
                                                <div class="col-lg-2 col-0">
                                                    <div class="pull-right">
                                                        <!--<a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>-->
                                                        <a class="btn btn-bitbucket mr-2 pull-left" href="reject_chq_Req_list.php"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                                            <th id="x.issudate" class="text-center sorting">Issue Date</th>
                                                            <th id="chq_Numbr" class="text-center sorting">Cheque Number</th>
                                                            <th id="totl_Chq" class="text-center sorting">Total Cheque</th>
                                                            <th id="first_ChqNo" class="text-center sorting">1st Cheque No.</th>
                                                            <th id="Last_ChqNo" class="text-center sorting">Last Cheque No.</th>
                                                            <th id="m.fullname" class="text-center sorting">Created By</th>
                                                            <th id="x.create_on" class="text-center sorting">Created Date</th>
                                                            <th id="statusData" class="text-center sorting">Status</th>
                                                            <th id="statusData_Dtls" class="text-center sorting">Approval Status Details</th>
                                                            <th id="x.id" class="text-center sorting">Stage Remark</th>
                                                            <!-- 23.09.2026 start Puja-->
                                                            <?php 
                                                                $histrytable   = "chq_rejectdtls_history";
                                                                $history_stage = "history_stage_no";
                                                                echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
                                                            ?>
                                                            <!-- 23.09.2026 end Puja -->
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
            var chqNo     = $('#chqNo').val();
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
                url: "reject_chq_Req_list_ajax.php", 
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
                    chqNo:chqNo,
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
            var chqNo     = $('#chqNo').val();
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
               window.location.replace("reject_chq_Req_list_pdf.php?action=" + user_list_dtls +"&orgId=" + encodeURIComponent(orgId) + "&bnkId=" + encodeURIComponent(bnkId) + "&acuntNo=" + encodeURIComponent(acuntNo) + "&chq_bkNo=" + encodeURIComponent(chq_bkNo) + "&total_chq=" + encodeURIComponent(total_chq) + "&first_chq=" + encodeURIComponent(first_chq) + "&lst_chqNo=" + encodeURIComponent(lst_chqNo) + "&createdId=" + encodeURIComponent(createdId) + "&sts=" + encodeURIComponent(sts) + "&searchall=" + encodeURIComponent(searchall) + "&tab_listdata=" + encodeURIComponent(tab_listdata) + "&menuid=" + encodeURIComponent(menuid) + "&from_dt=" + encodeURIComponent(from_dt) + "&to_dt=" + encodeURIComponent(to_dt) + "&chqNo=" + encodeURIComponent(chqNo));
               allActivity("PDF Data");
            }
        }
        //----Excel-----
        function download_excel(option) {
            var orgId     = $('#orgId').val();
            var bnkId     = $('#bnkId').val();
            var acuntNo   = $('#acuntNo').val();
            var chq_bkNo  = $('#chq_bkNo').val();
            var chqNo     = $('#chqNo').val();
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
                    url: "reject_chq_Req_list_excel.php",
                    method: "POST",
                    data: {
                        action: "user_list_dtls",col: col, ord: ord, from_dt: from_dt, to_dt:to_dt,orgId:orgId, bnkId:bnkId, acuntNo:acuntNo, chq_bkNo:chq_bkNo, total_chq:total_chq,first_chq:first_chq,lst_chqNo:lst_chqNo, createdId:createdId, sts:sts, searchall:searchall, tab_listdata:tab_listdata, menuid:menuid,chqNo:chqNo
                    },
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'text/csv'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'Reject_Cheque_Request_List.csv';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                        allActivity("Excel Data");
                    }
                });
            }
            if(option == '3'){
                var user_list_dtls = 'user_list_dtls';
                $.ajax({
                    url: "reject_chq_Req_list_All_excel.php",
                    method: "POST",
                    data: {
                        action: "user_list_dtls",col: col, ord: ord, from_dt: from_dt, to_dt:to_dt,orgId:orgId, bnkId:bnkId, acuntNo:acuntNo, chq_bkNo:chq_bkNo, total_chq:total_chq,first_chq:first_chq,lst_chqNo:lst_chqNo, createdId:createdId, sts:sts, searchall:searchall, tab_listdata:tab_listdata, menuid:menuid,chqNo:chqNo
                    },
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'text/csv'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'Cheque_BookEntry_All_List.csv';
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
        var sub_sub_module = "Reject Cheque";
        var sub_sub_module2 = "Reject Cheque Req";
        var module_dtls = "finance/cheque_Processing/mng_rejectCheque/reject_chq_Req_list.php";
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
    
   
   






