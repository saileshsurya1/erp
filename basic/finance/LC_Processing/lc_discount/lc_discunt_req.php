<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    require_once('../../../approvalmatrixfunction.php');
    require_once('../../../new_header.php');
?>  
    <title>LC Discounting : Suryam Group</title>
    <?php
    $menulink_url = 'finance/LC_Processing/lc_discount/lc_discunt_list_apvl.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID'];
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

        #pro_id {
            width: 100%;
            table-layout: auto; 
        }

        .table td, .table th {
            /*white-space: nowrap;*/ 
        }

        @media (max-width: 768px) {
            #pro_id {
                display: table;
            }
            #pro_id th, #pro_id td {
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
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success my-1 p-1 text-center">LC Discounting</h4>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                                <?php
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
                                ////-all-///
                                $all_cunt = mysqli_query($con,"SELECT `id` FROM `fin_lc_discunt` WHERE `status`='1' AND `created_by`='$sessionid' ");
                                ///-pending-///
                                $pend_cunt = mysqli_query($con,"SELECT `id` FROM `fin_lc_discunt` WHERE `status`='1' AND `created_by`='$sessionid' AND aproval_status IN ('0','2')");
                                //-approval-//
                                $apvl_cunt = mysqli_query($con,"SELECT `id` FROM `fin_lc_discunt` WHERE `status`='1' AND `created_by`='$sessionid' AND aproval_status='1' ");
                                ///-rechek-///
                                $rechk_cunt = mysqli_query($con,"SELECT `id` FROM `fin_lc_discunt` WHERE `status`='1' AND `created_by`='$sessionid' AND aproval_status='3' ");
                                /////-reject-///
                                $rejct_cunt = mysqli_query($con,"SELECT `id` FROM `fin_lc_discunt` WHERE `status`='1' AND `created_by`='$sessionid' AND aproval_status='6' ");
                                /////-Hold-///
                                $hold_cunt = mysqli_query($con,"SELECT `id` FROM `fin_lc_discunt` WHERE `status`='1' AND `created_by`='$sessionid' AND aproval_status='4' ");
 
                                ?>
                                <ul class="nav nav-tabs">
                                    <li class="<?=$acive_class ?>">
                                        <a href="lc_discunt_req.php">ALL <span id="all_tab" class="badge badge-light"><?= $all_cunt->num_rows; ?></span></a>
                                    </li>
                                    <li class="<?=$acive_class1?>">
                                        <a href="lc_discunt_req.php?tab_list=<?php echo 'pending_tab';?>">Pending <span id="pending_tab" class="badge badge-light"><?=$pend_cunt->num_rows;?></span></a>
                                    </li>
                                    <li class="<?=$acive_class2?>">
                                        <a href="lc_discunt_req.php?tab_list=<?php echo 'approval_tab';?>">Approved <span id="approval_tab" class="badge badge-light"><?=$apvl_cunt->num_rows;?></span></a>
                                    </li>
                                    <li class="<?=$acive_class3?>">
                                        <a href="lc_discunt_req.php?tab_list=<?php echo 'recheck_tab';?>">Recheck <span id="recheck_tab" class="badge badge-light"><?=$rechk_cunt->num_rows;?></span></a>
                                    </li>
                                    <li class="<?=$acive_class5?>">
                                        <a href="lc_discunt_req.php?tab_list=<?php echo 'hold_tab';?>">Hold <span id="hold_tab" class="badge badge-light"><?=$hold_cunt->num_rows;?></span></a>
                                    </li>
                                    <li class="<?=$acive_class4?>">
                                        <a href="lc_discunt_req.php?tab_list=<?php echo 'reject_tab';?>">Reject <span id="reject_tab" class="badge badge-light"><?=$rejct_cunt->num_rows;?></span></a>
                                    </li>
                                </ul>
                                <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>"> <!--menu-->
                            </div>
                            <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                                <div class="list_icon text-right mr-1">
                                    <span>
                                        <button onClick='javascript:location.href="add_lc_discunt.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Add LC Discount</button> 
                                    
                                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                        
                                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                        <a class="btn btn-social-icon" id="excelbtn" data-toggle="tooltip" data-placement="top" onclick="download_excelpdf(3)" title="" data-original-title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    </span> 
                                </div>
                            </div>
                        </div>
                        <!--...... table.... --> 
                        <div class="panel-body p-0">
                            <div class="tab-content">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="lcD_No" id="lcD_No" class="form-control select2" onchange="callFunc(11);">
                                                        <?php
                                                        $getlcD = mysqli_query($con, "SELECT id,lcd_uniqueId FROM `fin_lc_discunt` WHERE status='1' ORDER BY id ASC");
                                                        echo "<option value='' >--Select LC Discountin No--</option>";
                                                        if($getlcD->num_rows > 0){
                                                            while ($ftch_lcD = $getlcD->fetch_object()) {
                                                                echo "<option value='".$ftch_lcD->id."'>".$ftch_lcD->lcd_uniqueId."</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                               </div>
                                            </div>
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="org_id" id="org_id" class="form-control select2" onchange="callFunc(1);">
                                                        <?php
                                                        $getorg = mysqli_query($con, "SELECT x.org_id, y.id,y.organisation FROM `fin_lc_discunt` x LEFT JOIN `prj_organisation` y ON x.org_id=y.id  WHERE x.status='1' GROUP BY x.org_id ORDER BY y.organisation ASC");
                                                        echo "<option value='' >--Select Organisation--</option>";
                                                        if($getorg->num_rows > 0){
                                                            while ($ftch_org = $getorg->fetch_object()) {
                                                                echo "<option value='".$ftch_org->id."'>".$ftch_org->organisation."</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                               </div>
                                            </div>
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="p_id" id="p_id" class="form-control select2" onchange="callFunc(2);">
                                                        <?php
                                                        $getprj = mysqli_query($con, "SELECT x.prj_id, y.id,y.pname FROM `fin_lc_discunt` x LEFT JOIN `prj_project` y ON x.prj_id=y.id  WHERE x.status='1' AND x.prj_id>0 GROUP BY x.prj_id ORDER BY y.pname ASC");
                                                        echo "<option value='' >--Select Project--</option>";
                                                        if($getprj->num_rows > 0){
                                                            while ($ftch_prj = $getprj->fetch_object()) {
                                                                echo "<option value='".$ftch_prj->id."'>".$ftch_prj->pname."</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                               </div>
                                            </div>
                                            <!-- <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="sub_id" id="sub_id" class="form-control select2" onchange="callFunc(2);">
                                                        
                                                    </select>
                                                </div>
                                            </div> -->
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="boe_no" id="boe_no" class="form-control select2" onchange="callFunc(3);">
                                                        <option value="">--Select BOE Number--</option>
                                                        <?php
                                                        $getboe = mysqli_query($con, "SELECT id,boe_no FROM `fin_lc_discunt` WHERE status='1' GROUP BY boe_no ORDER BY boe_no ASC");
                                                        if($getboe->num_rows > 0){
                                                            while ($ftch_boe = $getboe->fetch_object()) {
                                                                echo "<option value='".$ftch_boe->boe_no."'>".$ftch_boe->boe_no."</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="lc_no_id" id="lc_no_id" class="form-control select2" onchange="callFunc(4);">
                                                        <option value="">--Select LC Number--</option>
                                                        <?php
                                                        $getlcno = mysqli_query($con, "SELECT x.lc_no_id,y.id,y.lcnum FROM `fin_lc_discunt` x LEFT JOIN `fin_lce` y ON x.lc_no_id=y.id GROUP BY x.lc_no_id ORDER BY y.lcnum ASC");
                                                        if($getlcno->num_rows > 0){
                                                            while ($ftch_lcno = $getlcno->fetch_object()) {
                                                                echo "<option value='".$ftch_lcno->id."'>".$ftch_lcno->lcnum."</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <input type="text" name="lc_amnt_disc" id="lc_amnt_disc" class="form-control" placeholder="LC Amount/Discount amount" onkeyup="callFunc(5);">
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="creator_id" id="creator_id" class="form-control select2" onchange="callFunc(6);">
                                                        <option value="">--Select Created By--</option>
                                                        <?php
                                                        $getemp = mysqli_query($con, "SELECT x.created_by,y.id,y.fullname FROM `fin_lc_discunt` x LEFT JOIN `mstr_emp` y ON x.created_by=y.id WHERE x.created_by>0 GROUP BY x.created_by ORDER BY y.fullname ASC");
                                                        if($getemp->num_rows > 0){
                                                            while ($ftch_emp = $getemp->fetch_object()) {
                                                                echo "<option value='".$ftch_emp->id."'>".$ftch_emp->fullname."</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="sts" id="sts" class="form-control select2" onchange="callFunc(7);">
                                                        <option value="">All Status</option>
                                                        <option value="0">Pending</option>
                                                        <option value="1">Approved</option>
                                                        <option value="6">Rejected</option>
                                                        <option value="3">Recheck</option>
                                                        <option value="4">Hold</option>
                                                    </select>
                                                </div>
                                            </div>                                    
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="input-group">
                                                        <input type="text" name="from_date" class="form-control" id="from_date" value="" placeholder="From Date" onblur="callFunc(8)"  autocomplete="off">

                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="input-group">
                                                        <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="callFunc(9)">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="input-group mb-1 custom-search-form">
                                                    <input type="text" class="form-control" id="search_input_all" onkeyup="callFunc(10)" placeholder="Search..." autocomplete="off">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button">
                                                         <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <!-- <div class="col-lg-3 col-0"></div> -->                    
                                            <!--<div class="col-lg-1 col-md-1 col-sm-2 col-xs-2">
                                                <a type="button" class="btn btn-info mr-2 pull-left" onClick="history.go(0);"><span class="glyphicon glyphicon-refresh"></span></a>
                                            </div>
                                            <div class="col-lg-1 col-md-1 col-sm-2 col-xs-2">
                                                <div class="num_rows pull-right">
                                                    <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                        <option value="200">200</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-1 col-sm-2 col-xs-2">
                                                <div class="dropdown">
                                                    <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                            </div>-->
                                            <div class="col-lg-1 col-0">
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
                                            <div class="col-lg-1 col-0">
                                                <div class="pull-right">
                                                    <a class="btn btn-bitbucket mr-1 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                    </div>
                                </div>
                                <div class="panel-body p-0" id="resultDetails">
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="tab-info-1">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover w-100" id="pro_id">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="text-center">SL.NO</th>
                                                            <th id="x.id" class="text-center sorting">LC Discounting No</th>
                                                            <th id="o.organisation" class="text-center sorting">Organisation</th>
                                                            <th id="p.pname" class="text-center sorting">Project</th>
                                                            <th id="x.id" class="text-center sorting">Sub Project</th>
                                                            <th id="x.boe_no" class="text-center sorting">BOE NO.</th>
                                                            <th id="x.boe_dt" class="text-center sorting">BOE DT.</th>
                                                            <th id="x.lc_no_id" class="text-center sorting">LC No.</th>
                                                            <th id="x.lc_amnt" class="text-center sorting">LC Amount</th>
                                                            <th id="x.totl_amt_discunt" class="text-center sorting">Discount amount</th>
                                                            <th id="m.fullname" class="text-center sorting">Created By </th>
                                                            <th id="x.id" class="text-center sorting">Created Date</th>
                                                            <th id="x.id" class="text-center sorting">Status</th>
                                                            <th id="x.id" class="text-center sorting">Pending with</th> 
                                                            <th id="x.id" class="text-center sorting">Stage Remark</th>
                                                            <th>Action</th>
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
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        });                     
    </script>
    <script>
        
        $('#from_date,#to_date').datetimepicker({
            allowInputToggle: true,
            showClose: true,
            showClear: true,
            showTodayButton: true,
            format: "DD/MM/YYYY",
            //format: "DD/MM/YYYY hh:mm:ss A",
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

        function callFunc(opt){
            if(opt == 1){
                var org_id = $('#org_id').val();
                /*getSubProject(p_id);  
                load_data('', 0);*/
            }
            if(opt == 2){
                var p_id = $('#p_id').val();
                load_data('', 0);
            }
            if(opt == 3){
                var boe_no = $('#boe_no').val();
                load_data('', 0);
            }
            if(opt == 4){
                var lc_no_id = $('#lc_no_id').val();
                load_data('', 0);
            }
            if(opt == 5){
                var lc_amnt_disc = $('#lc_amnt_disc').val();
                load_data('', 0);
            }
            if(opt == 6){
                var creator_id = $('#creator_id').val();
                load_data('', 0);
            }
            if(opt == 7){
                var sts = $('#sts').val();
                load_data('', 0);
            }
            if(opt == 8){
                var from_dt = $('#from_date').val();
                load_data('', 0);
            }
            if(opt == 9){
                var to_dt = $('#to_date').val();
                load_data('', 0);
            }
            if(opt == 10){
                var searchall = $('#search_input_all').val();
                load_data('', 0);
            }
            if(opt == 11){
                var lcD_No = $('#lcD_No').val();
                load_data('', 0);
            }
        }
    </script>
    <script>

        // Table column filter dynamic 
        $(document).ready(function () {
            //GET ALL COLUMN NAMES
            let th = $('#pro_id th').map(function () {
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
                        $('#pro_id td, #pro_id th').show();
                        $('.table_column_filter .toggles :checkbox').prop('checked', true);
                    } else {
                        $('#pro_id td, #pro_id th').hide();
                        $('.table_column_filter .toggles :checkbox').prop('checked', false);
                    }
                    $('#pro_id td, #pro_id th').toggle(status);
                } else {
                    $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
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

        $('#pro_id th.sorting').on("click", function(){
            var col = $('#col').val();
            var ord = $('#ord').val();
            if (col == "") {
                // Reset sorting classes for all headers
                $('#pro_id th').removeClass('desc asc');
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
                    $('#pro_id th').removeClass('desc asc');
                    // Add descending class to the clicked header
                    $(this).addClass('desc');
                    // Set column and order values
                    var col = $(this).attr("id");
                    var ord = "desc";
                    $('#col').val(col);
                    $('#ord').val(ord);
                } else {
                    // Reset sorting classes for all headers
                    $('#pro_id th').removeClass('desc asc');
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
            var limit = $('#maxRows').val();
            var tab_listdata= "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo '';}?>";
            var lcD_No = $('#lcD_No').val();
            var org_id = $('#org_id').val();
            var p_id = $('#p_id').val();
            //var sub_id = $('#sub_id').val();
            var boe_no = $('#boe_no').val();
            var lc_no_id = $('#lc_no_id').val();
            var lc_amnt_disc = $('#lc_amnt_disc').val();
            var creator_id = $('#creator_id').val();
            var sts = $('#sts').val();
            var searchall =  $('#search_input_all').val().trim();
            var col = $('#col').val();
            var ord = $('#ord').val();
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
                url: "lc_discunt_req_list_ajax.php", 
                method: "POST",                   
                data: {
                    action: "Lc_Discunt_dtls",
                    page: current,
                    limit: limit,
                    start: start,
                    org_id: org_id,
                    p_id: p_id,
                    boe_no: boe_no,
                    lc_no_id: lc_no_id,
                    lc_amnt_disc: lc_amnt_disc,
                    creator_id: creator_id,
                    sts: sts,
                    col: col,
                    ord: ord,
                    searchall:searchall,
                    from_dt: from_dt,
                    to_dt:to_dt,
                    tab_listdata:tab_listdata,
                    menuid:menuid,
                    lcD_No:lcD_No
                }, 
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('#pro_id tbody').html(obj['tbl']);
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
            //$('#pro_id th').addClass('sorting');            
       
        });  
    </script>
    <!-- <script>
        $(document).ready(function(){
            getSubProject();
        });
        //- get dynamic sub project 
        function getSubProject() {
            var p_id = $("#p_id").val();
            $("#sub_id").val('');
            $.ajax({
                url: "getSubproject_ajax.php", 
                method: "POST",
                data: { p_id:p_id},
                dataType: "html",
                success: function (data) {
                    $("#sub_id").html(data);
                }
            });
        }

    </script> -->
    <script>
        function download_excelpdf(option) {
            var lcD_No = $('#lcD_No').val();
            var org_id = $('#org_id').val();
            var p_id = $('#p_id').val();
            var sub_id = $('#sub_id').val();
            var boe_no = $('#boe_no').val();
            var lc_no_id = $('#lc_no_id').val();
            var creator_id = $('#creator_id').val();
            var sts = $('#sts').val();
            var searchall =  $('#search_input_all').val().trim();
            var menuid = $('#menuid').val();
            var tab_listdata= "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo '';}?>";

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
                var Lc_Discunt_dtlsajx = 'Lc_Discunt_dtlsajx';
                window.location.replace("lc_discunt_req_list_ajax_pdf.php?action=" + Lc_Discunt_dtlsajx + "&p_id=" + p_id + "&sub_id=" + sub_id +  "&boe_no=" + boe_no + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid +"&org_id=" + org_id + "&lc_no_id=" + lc_no_id + "&creator_id=" + creator_id + "&lcD_No=" + lcD_No);
            }
            if(option == 2){
                var Lc_Discunt_dtlsajx = 'Lc_Discunt_dtlsajx';
                window.location.replace("lc_discunt_req_list_ajax_excel.php?action=" + Lc_Discunt_dtlsajx + "&p_id=" + p_id + "&sub_id=" + sub_id +  "&boe_no=" + boe_no + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid +"&org_id=" + org_id + "&lc_no_id=" + lc_no_id + "&creator_id=" + creator_id + "&lcD_No=" + lcD_No);
            }
            if(option == 3){
                var Lc_Discunt_dtlsajx = 'Lc_Discunt_dtlsajx';
                window.location.replace("lc_discunt_req_list_ajax_excel_all.php?action=" + Lc_Discunt_dtlsajx + "&p_id=" + p_id + "&sub_id=" + sub_id +  "&boe_no=" + boe_no + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid +"&org_id=" + org_id + "&lc_no_id=" + lc_no_id + "&creator_id=" + creator_id + "&lcD_No=" + lcD_No);
            }
            
        }
    </script>