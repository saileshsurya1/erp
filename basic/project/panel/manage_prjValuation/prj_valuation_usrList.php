<?php
    require_once('../../../auth.php'); 
    require_once('../../../config.php'); 
    require_once('../../../new_header.php'); //-  for header 
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
?>
    <title>Project Valuation Request List Details</title>
    <?php
        $menulink_url = 'project/panel/manage_prjValuation/prj_valuation_apvrList.php';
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
        /*#pro_id thead{
            position: sticky;
            top: 50px;
            z-index: 999;
            background: #f9f9f9;
            }
        .table-responsive {
            overflow-x: unset;
        }
        table.table-bordered tbody td {
            border-left-width: 0;
            border-bottom-width: 0;
            max-width: 100px;
            overflow: hidden;
            text-overflow: ellipsis;
        }*/
        .table-responsive{ max-height: calc(100vh - 316px); overflow: scroll;  }
        table thead tr th{ position:sticky!important;  background-color:#e1e0e0;  top:0; }
        .h-7{
                height: 28px;
            }
    </style>

    <div id="page-wrapper">
        <section class="top-sec" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success my-1 p-1 text-center">Project Valuation Request List </h4>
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
                                $all_cunt = mysqli_query($con,"SELECT x.id FROM `prj_valuation` x INNER JOIN `prj_project` p ON x.`project_id` = p.`id` INNER JOIN `prj_subproject` s ON x.`subprj_id` = s.`id` WHERE x.`status`='1' AND x.`created_by`='$sessionid'");
                                ///-pending-///
                                $pend_cunt = mysqli_query($con,"SELECT id FROM `prj_valuation` WHERE `status`='1' AND `approve_status` IN ('0','2') AND `created_by`='$sessionid'");
                                //-approval-//
                                $apvl_cunt = mysqli_query($con,"SELECT x.id FROM `prj_valuation` x INNER JOIN `prj_project` p ON x.`project_id` = p.`id` INNER JOIN `prj_subproject` s ON x.`subprj_id` = s.`id` WHERE x.`status`='1' AND x.`approve_status`='1' AND x.`created_by`='$sessionid'");
                                ///-rechek-///
                                $rechk_cunt = mysqli_query($con,"SELECT id FROM `prj_valuation` WHERE `status`='1' AND `approve_status`='3' AND `created_by`='$sessionid'");
                                /////-reject-///
                                $rejct_cunt = mysqli_query($con,"SELECT id FROM `prj_valuation` WHERE `status`='1' AND `approve_status`='6' AND `created_by`='$sessionid'");
                                /////-Hold-///
                                $hold_cunt = mysqli_query($con,"SELECT id FROM `prj_valuation` WHERE `status`='1' AND `approve_status`='4' AND `created_by`='$sessionid' ");
                                
                               ?>
                                <ul class="nav nav-tabs">
                                    <li class="<?=$acive_class ?>">
                                        <a href="prj_valuation_usrList.php">ALL <span id="all_tab" class="badge badge-light"><?= $all_cunt->num_rows; ?></span></a>
                                    </li>
                                    <li class="<?=$acive_class1?>">
                                        <a href="prj_valuation_usrList.php?tab_list=<?php echo 'pending_tab';?>">Pending <span id="pending_tab" class="badge badge-light"><?=$pend_cunt->num_rows;?></span></a>
                                    </li>
                                    <li class="<?=$acive_class2?>">
                                        <a href="prj_valuation_usrList.php?tab_list=<?php echo 'approval_tab';?>">Approved <span id="approval_tab" class="badge badge-light"><?=$apvl_cunt->num_rows;?></span></a>
                                    </li>
                                    <li class="<?=$acive_class3?>">
                                        <a href="prj_valuation_usrList.php?tab_list=<?php echo 'recheck_tab';?>">Recheck <span id="recheck_tab" class="badge badge-light"><?=$rechk_cunt->num_rows;?></span></a>
                                    </li>
                                    <li class="<?=$acive_class5?>">
                                        <a href="prj_valuation_usrList.php?tab_list=<?php echo 'hold_tab';?>">Hold <span id="hold_tab" class="badge badge-light"><?=$hold_cunt->num_rows;?></span></a>
                                    </li>
                                    <li class="<?=$acive_class4?>">
                                        <a href="prj_valuation_usrList.php?tab_list=<?php echo 'reject_tab';?>">Reject <span id="reject_tab" class="badge badge-light"><?=$rejct_cunt->num_rows;?></span></a>
                                    </li>
                                </ul>
                                <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>"> <!--menu-->
               
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                    <span>
                                        <button onclick="javascript:location.href='check_valuation.php'" class="btn btn-success btn-xs" style="font-weight: bold;">ADD Project Valuation</button>

                                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                        
                                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                        <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel All"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                                    </span> 
                                </div>
                            </div>
                        </div>
                        <div class="tab-content">
                            <div class="panel-heading clearfix p-0">
                                <div class="form-row">
                                    <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="p_id" id="p_id" class="form-control select2" onchange="load_data('',0),getSubProject();">
                                                <?php
                                                $getprj = mysqli_query($con, "SELECT x.project_id, y.id,y.pname FROM `prj_valuation` x LEFT JOIN `prj_project` y ON x.project_id=y.id WHERE x.status='1' AND y.pname!='' GROUP BY y.id ORDER BY y.pname ASC");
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
                                    <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="sub_id" id="sub_id" class="form-control select2" onchange="load_data('',0);">
                                                
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="created_id" id="created_id" class="form-control select2" onchange="load_data('',0);">
                                                <?php
                                                $getemp = mysqli_query($con, "SELECT x.created_by, m.id,m.fullname FROM `prj_valuation` x LEFT JOIN `mstr_emp` m ON x.created_by=m.id  WHERE x.status='1' AND x.created_by NOT IN ('0','') GROUP BY m.id ORDER BY m.fullname ASC");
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
                                                <th id="p.pname" class="text-center sorting">Project Name</th>
                                                <th id="s.spname" class="text-center sorting">Sub Project Name</th>
                                                <th id="x.id" class="text-center sorting">Project Value</th>
                                                <th id="x.id" class="text-center sorting">LOA Date </th>
                                                <th id="x.id" class="text-center sorting">Order Closing Date </th>
                                                <th id="x.id" class="text-center sorting">Maintenance Cost</th>
                                                <th id="x.id" class="text-center sorting">DB Cost</th>
                                                <th id="x.id" class="text-center sorting">Supply Cost</th>
                                                <th id="x.id" class="text-center sorting">Trial Run Cost</th>
                                                <th id="x.id" class="text-center sorting">Commissioning Cost</th>
                                                <th id="x.id" class="text-center sorting">Maintenance Period</th>
                                                <th id="m.fullname" class="text-center sorting">Created By</th>
                                                <th id="x.id" class="text-center sorting">Created Date</th>
                                                <th id="x.id" class="text-center sorting">status</th>
                                                <th id="x.id" class="text-center sorting">status with</th>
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
        </section>
    </div>
   
   <!-- /#page-wrapper -->
   <?php require_once('../../../new_footer.php'); ?>
   
    <script>
        $('#from_date,#to_date').datetimepicker({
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
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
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
            var p_id = $('#p_id').val();
            var sub_id = $('#sub_id').val();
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
                url: "prj_valuation_usrList_ajax.php", 
                method: "POST",                   
                data: {
                    action: "usr_list_dtls",
                    page: current,
                    limit: limit,
                    start: start,
                    sts: sts,
                    p_id: p_id,
                    sub_id: sub_id,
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

    </script>
    <script>
        function download_excelpdf(option) {
            var org_id = $('#org_id').val();
            var p_id = $('#p_id').val();
            var sub_id = $('#sub_id').val();
            var created_id = $('#created_id').val();
            var contact_prsn = $('#contact_prsn').val();
            var reco_pr_no = $('#reco_pr_no').val();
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
                var all_list_dtls = 'all_list_dtls';
                window.location.replace("prj_valuation_usrList_pdf.php?action=" + all_list_dtls + "&p_id=" + p_id + "&sub_id=" + sub_id +  "&created_id=" + created_id + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid);
            }
            if(option == 2){
                var all_list_dtls = 'all_list_dtls';
                window.location.replace("prj_valuation_usrList_excel.php?action=" + all_list_dtls + "&p_id=" + p_id + "&sub_id=" + sub_id +  "&created_id=" + created_id + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid);
            }
            
        }
    </script>
    <script>
    // Success message
    <?php if(isset($_SESSION['msg'])): ?>
        swal({
            title: "Success",
            text: "<?php echo $_SESSION['msg']; ?>",
            icon: "success",
            button: "OK",
        }).then(() => {
            <?php unset($_SESSION['msg']); ?> 
        });
    <?php endif; ?>

    // Error message
    <?php if(isset($_SESSION['existmsg'])): ?>
        swal({
            title: "Error",
            text: "<?php echo $_SESSION['existmsg']; ?>",
            icon: "error",
            button: "OK",
        }).then(() => {
            <?php unset($_SESSION['existmsg']); ?>
        });
    <?php endif; ?>
</script>