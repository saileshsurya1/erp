<?php
    require_once('../../../auth.php'); 
    require_once('../../../config.php'); 
    require_once('../../../new_header.php'); //-  for header 
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
?>
    <title>Supplier Overall Credit Limit</title>
<?php
    $menulink_url = 'finance/Supplier_CreditLimit/Supplier_Cr_Limit/suplr_overall_apvrlist.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id 
   
    $sessionid=$_SESSION['ERP_SESS_ID'];
?>
    <style type="text/css">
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
        #pro_id th{
            cursor: pointer;
        }
        #pro_id th.sorting:after, #pro_id th.sorting.asc:after, #pro_id th.sorting.desc:after {                 
            float: none;
            margin-left: 0.5em;
            font-family: "Font Awesome 6 Pro";
            color: rgba(50,50,50,.5);
        }
        #pro_id th.sorting:after{
            content: "\f0dc"; 
        }
        #pro_id th.sorting.asc:after {
            content: "\f0de";
        }
        #pro_id th.sorting.desc:after {
            content: "\f0dd";
        }
        #pro_id th.actv,
        #pro_id td.actv {
            display: table-cell; white-space: nowrap;
        }
        /**.table_column_filter */
        .table_column_filter .toggles input {
            margin: 0;
            margin-right: 10px;
        }
        .table_column_filter .toggles span {
            font-size: 12px;
        }
        /*Deenabandhu*/
        .dropdown-filter-dropdown {
            position:relative;
            display:inline-block;
        }
        .dropdown-filter-icon:hover {
            cursor:pointer;
        }
        .checkbox-container {
            max-height: 400px;
            overflow-y: scroll;
        }
        .dropdown-filter-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            padding-bottom:5px;
            padding-top:5px;
            padding-right:5px;
            padding-left:5px;
            top: 26px;
        }
        .dropdown-filter-content div {
            margin-top:5px;
            margin-left:5px;
            margin-right:5px;
            margin-bottom:5px;
        }
        .dropdown-filter-content div.dropdown-filter-search {
            margin-bottom:10px;
            margin-top:10px;
        }
        .dropdown-filter-content div.dropdown-filter-sort {
            padding-top:5px;
            padding-bottom:5px;
        }
        .dropdown-filter-content div.dropdown-filter-sort:hover {
            background-color:#e1e5e7;
            cursor:pointer;
        }
        .dropdown-filter-content div.dropdown-filter-sort span {
            margin-right:5px;
            margin-left:5px;
            margin-top:5px;
            margin-bottom:5px;
            color:#000000;
        }
        .pagination > li {
            float:left;
            list-style-type: none;
            cursor: pointer;
        }
        #pro_id thead{
            position: sticky;
            top:50px;
            z-index: 999;
            background: #f9f9f9;
            }
        .table-responsive {
            overflow-x: unset;
        }
    </style>

    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center">Supplier Overall Credit Limit List Details</h4>
            </div>
        </div>
        <div class="row"> 
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
      
            <div class="col-lg-12 col-md-12">
                <div class="panel tabbed-panel panel-info mt-1">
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
                            $all_cunt = mysqli_query($con,"SELECT id FROM `prj_credit_lmt_suplr` WHERE `status`='1' AND `credit_type`='Overalllimt' AND `created_by`='$sessionid' ");
                            ///-pending-///
                            $pend_cunt = mysqli_query($con,"SELECT id FROM `prj_credit_lmt_suplr` WHERE `status`='1' AND `credit_type`='Overalllimt' AND `approve_status` IN ('0','2') AND `created_by`='$sessionid' ");
                            //-approval-//
                            $apvl_cunt = mysqli_query($con,"SELECT id FROM `prj_credit_lmt_suplr` WHERE `status`='1' AND `credit_type`='Overalllimt' AND `approve_status`='1' AND `created_by`='$sessionid' ");
                            ///-rechek-///
                            $rechk_cunt = mysqli_query($con,"SELECT id FROM `prj_credit_lmt_suplr` WHERE `status`='1' AND `credit_type`='Overalllimt' AND `approve_status`='3' AND `created_by`='$sessionid' ");
                            /////-reject-///
                            $rejct_cunt = mysqli_query($con,"SELECT id FROM `prj_credit_lmt_suplr` WHERE `status`='1' AND `credit_type`='Overalllimt' AND `approve_status`='6' AND `created_by`='$sessionid' ");
                            /////-Hold-///
                            $hold_cunt = mysqli_query($con,"SELECT id FROM `prj_credit_lmt_suplr` WHERE `status`='1' AND `credit_type`='Overalllimt' AND `approve_status`='4' AND `created_by`='$sessionid' ");
                            
                           ?>
                            <ul class="nav nav-tabs">
                                <li class="<?=$acive_class ?>">
                                    <a href="suplr_overall_reqlist.php">ALL <span id="all_tab" class="badge badge-light"><?= $all_cunt->num_rows; ?></span></a>
                                </li>
                                <li class="<?=$acive_class1?>">
                                    <a href="suplr_overall_reqlist.php?tab_list=<?php echo 'pending_tab';?>">All Pending <span id="pending_tab" class="badge badge-light"><?=$pend_cunt->num_rows;?></span></a>
                                </li>
                                <li class="<?=$acive_class2?>">
                                    <a href="suplr_overall_reqlist.php?tab_list=<?php echo 'approval_tab';?>">All Approved <span id="approval_tab" class="badge badge-light"><?=$apvl_cunt->num_rows;?></span></a>
                                </li>
                                <li class="<?=$acive_class3?>">
                                    <a href="suplr_overall_reqlist.php?tab_list=<?php echo 'recheck_tab';?>">All Recheck <span id="recheck_tab" class="badge badge-light"><?=$rechk_cunt->num_rows;?></span></a>
                                </li>
                                <li class="<?=$acive_class5?>">
                                    <a href="suplr_overall_reqlist.php?tab_list=<?php echo 'hold_tab';?>">All Hold <span id="hold_tab" class="badge badge-light"><?=$hold_cunt->num_rows;?></span></a>
                                </li>
                                <li class="<?=$acive_class4?>">
                                    <a href="suplr_overall_reqlist.php?tab_list=<?php echo 'reject_tab';?>">All Reject <span id="reject_tab" class="badge badge-light"><?=$rejct_cunt->num_rows;?></span></a>
                                </li>
                            </ul>
                            <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>"> <!--menu-->
           
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <span>
                                    <button onClick='javascript:location.href="suplr_overallReq_add.php"' class="btn btn-primary btn-xs" style="font-weight: bold;">RAISE</button> 
                                
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </span> 
                            </div>
                        </div>
                    </div>
                    <div class="tab-content">
                        <div class="panel-heading clearfix p-0">
                            <div class="form-row">
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="supplier_id" id="supplier_id" class="form-control select2" onchange="load_data('',0);">
                                            <option value="">--Select Supplier Names--</option>
                                            <?php
                                            $getsplr = mysqli_query($con, "SELECT x.suplr_id, y.id,y.supplier_name ,y.pan_or_tan_prefer,y.supplier_pan,y.supplier_tan,y.supplyplace,y.bilphone FROM `prj_credit_lmt_suplr` x LEFT JOIN `prj_supplier` y ON x.suplr_id=y.id  WHERE x.status='1' AND x.credit_type='Overalllimt' GROUP BY y.id ORDER BY y.supplier_name ASC");
                                            if($getsplr->num_rows > 0){
                                                while ($ftch_splr = $getsplr->fetch_object()) {
                                                    $suplr_nm = $ftch_splr->supplier_name;
                                                    if($ftch_splr->pan_or_tan_prefer == '0'){
                                                            $pan = $ftch_splr->supplier_pan;
                                                        }else if($ftch_splr->pan_or_tan_prefer == '1'){
                                                            $pan = $ftch_splr->supplier_tan;
                                                        }
                                                        $phone = $ftch_splr->bilphone;
                                                        $getstate = mysqli_query($con,"SELECT `sname`  FROM `prj_state` WHERE `id`= '".$ftch_splr->supplyplace."'");
                                                         $statedeta = $getstate->fetch_object();
                                                        $state = $statedeta->sname;
                                             $suppliervalue = $suplr_nm." (".$pan.",".$phone.",".$state.")";           
                                                    echo "<option value='".$ftch_splr->id."'>".$suppliervalue."</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="created_id" id="created_id" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                            $getemp = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp`  WHERE status='1' GROUP BY id ORDER BY fullname ASC");
                                            echo "<option value='' >--Select Created By--</option>";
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
                                        <input type="text" name="suplr_amnt" id="suplr_amnt" class="form-control" autocomplete="off" placeholder="Search Amount" onkeyup="load_data('',0);">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="sts" id="sts" class="form-control" onchange="load_data('',0);">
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
                                            <input type="text" name="from_date" class="form-control" id="from_date" value="" placeholder="From Date" onblur="load_data('',0)"  autocomplete="off">

                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group">
                                            <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                            </span>
                                       </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="input-group mb-1 custom-search-form">
                                        <input type="text" class="form-control" id="search_input_all" onkeyup="load_data('',0)" placeholder="Search..." autocomplete="off">
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary" type="button">
                                             <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-7 col-0">
                                </div>                     
                                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-2">
                                    <a type="button" class="btn btn-info mr-2 pull-left" onClick="history.go(0);"><span class="glyphicon glyphicon-refresh"></span></a>
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-2">
                                    <div class="num_rows pull-right">
                                        <!-- Show Numbers Of Rows -->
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
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content" id="">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover w-100" id='pro_id'>
                                    <thead>
                                        <tr class="bg-dark">
                                            <th>Sl.no</th>
                                            <th id="s.supplier_name" class="text-center sorting">Supplier Name</th>
                                            <th id="x.fromdt" class="text-center sorting">From Date</th>
                                            <th id="x.todt_Expdt" class="text-center sorting">To Date (Expiry Date)</th>
                                            <th id="x.suplr_amount" class="text-center sorting">Amount</th>
                                            <th id="m.fullname" class="text-center sorting">Created By</th>
                                            <th id="x.id" class="sorting" class="text-center">Created Date</th>
                                            <th id="x.id" class="sorting" class="text-center">status</th>
                                            <th id="x.id" class="sorting" class="text-center">status with</th>
                                            <th>Operations</th>
                                            <input type="hidden" id="col" name="col" value="">
                                            <input type="hidden" id="ord" name="ord" value="desc">
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                             </div>
                        </div>
                        <div id="rows_count"></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
            </div>
        </div>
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
        // Table column filter dynamic             
        $(document).ready(function () {        
            //GET ALL COLUMN NAMES
            let th = $('#pro_id th').map(function () {
                return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO filterR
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
            var supplier_id = $('#supplier_id').val();
            var suplr_amnt = $('#suplr_amnt').val();
            var created_id = $('#created_id').val();
            var sts = $('#sts').val();
            var col = $('#col').val();
            var ord = $('#ord').val();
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
                url: "suplr_overall_reqlist_ajax.php", 
                method: "POST",                   
                data: {
                    action: "usr_list_dtls",
                    page: current,
                    limit: limit,
                    start: start,
                    sts: sts,
                    suplr_amnt: suplr_amnt,
                    supplier_id: supplier_id,
                    created_id: created_id,
                    col: col,
                    ord: ord,
                    searchall:searchall,
                    from_dt: from_dt,
                    to_dt:to_dt,
                    tab_listdata:tab_listdata,
                    menuid:menuid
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
    <script>
        function download_excelpdf(option) {
            var supplier_id = $('#supplier_id').val();
            var suplr_amnt = $('#suplr_amnt').val();
            var created_id = $('#created_id').val();
            var searchall =  $('#search_input_all').val();
            var menuid = $('#menuid').val();
            var sts = $('#sts').val();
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
                var usr_list_dtls = 'usr_list_dtls';
                window.location.replace("suplr_overall_reqlist_pdf.php?action=" + usr_list_dtls + "&suplr_amnt=" + suplr_amnt +  "&supplier_id=" + supplier_id + "&created_id=" + created_id + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid);
            }
            if(option == 2){
                var usr_list_dtls = 'usr_list_dtls';
                window.location.replace("suplr_overall_reqlist_excel.php?action=" + usr_list_dtls + "&suplr_amnt=" + suplr_amnt +  "&supplier_id=" + supplier_id + "&created_id=" + created_id + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid);
            }
            
        }
    </script>