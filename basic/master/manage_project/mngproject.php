<?php 
    require_once('../../auth.php');
    //require_once('../authadmin.php'); // Set This Page For Only Admin Accessible 
    require_once('../../config.php'); 
    include_once('../../approvalmatrixfunction.php'); /// dynamic approval
    require_once('../../new_header.php'); //- new header 
    include_once("../../erp_reports/all_activity/function.php");
//     error_reporting(E_ALL);
//   ini_set('display_errors', 1);
?>
    <title>Manage Project : Suryam Group</title>
    <!-- 
    ::Page Nomenclature::
    # Module Name: Master Module
    # Page Name: mngproject.php <self page name>
    # About Page: This page is used for listing Project details.
    # Creation By: Jyoti Rani Panda
    # Creation Date: 
    # Modification By:Puja Verma
    # Modification Date: 02-01-2024
    # Linked Page(s): 
    # Database Table: prj_project.sql
    # Database Table Link : 
    -->
<?php
    $menulink_url = 'master/manage_project/mngproject.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID'];
    if(isset($_GET['id'])) // Delete query
    {
        $id = $_GET['id'];
        $del="UPDATE `prj_project` SET `status`='0' WHERE `id`=".$id;
        $delsql = mysqli_query($con , $del);
        if($delsql) { $delmsg="Project Name Deleted Successfully."; }
    }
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
            top: 50px;
            z-index: 999;
            background: #f9f9f9;
        }
        #listing_dtls .table-responsive {
            overflow-x: unset;
        }
         .d_sm_block{
            display:  block;
        }
       .d_sm_none{
            display:  none;
       }
        @media screen and (max-width: 768px) {
            .d_none{
                display:  none !important;
            }
            .d_block{
            display:  block !important;
            } 
            .text_smStart{
                margin-top: .875rem !important;
                font-size: 12px !important;
                text-align: left !important;
            }
        }
    </style>

<script>
$(document).ready(function() {  
  startclock ();
  $('#proid').DataTable();
})
</script>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                    <div class="panel tabbed-panel panel-info">
                        <!-- <form method="POST" id="exportForm"> -->
                        <div class="panel-heading clearfix p-0 bg-info">
                            <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 pull-left px-2">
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
                                }else{
                                    $acive_class = 'active';
                                }
                                
                                ////-all-///
                                $all_cunt = mysqli_query($con,"SELECT id FROM `prj_project` WHERE `status` !='11' ");
                                //-approval-//
                                $apvl_cunt = mysqli_query($con,"SELECT id FROM `prj_project` WHERE `status` = '1' ");
                                ///-rechek-///
                                $rechk_cunt = mysqli_query($con,"SELECT id FROM `prj_project` WHERE `status`='3' AND created_by='$sessionid' ");/////-reject-///
                                $rejct_cunt = mysqli_query($con,"SELECT id FROM `prj_project` WHERE `status`='6' ");
                                ////-pending -////
                              //  $total =  gettotal_pendingcount($con,'prj_project','status','stage_no',$menuid,'','created_by','prj_project_apvl_histry');
                                 /* ── column / variable mapping ── */
                                    $main_id_name        = "id";
                                    $maintable           = 'prj_project';
                                    $main_tbl_apvlstatus = 'status';
                                    $main_tbl_stage      = 'stage_no';
                                    $sub_prjvar          = '';
                                    $created_by          = "created_by";
                                    $amntfield           = "";
                                    $histrytable         = "prj_project_apvl_histry";
                                    $history_fornid      = "prj_id";
                                    $histry_apvlid       = "apvl_id";
                                    $histry_act_status   = 'approve_status';
                                    $stagenocol          = "apvl_stage";
                                    $typefield           = '';
                                    $typevalue           = '';
                                    $orgId               = '';
                                    $group_id_name       = '';
                                
                                    $pending_count = gettotal_pendingcount(
                                        $con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage,
                                        $menuid, $sub_prjvar, $created_by, $histrytable,
                                        $typefield, $typevalue, $histrytable, $history_fornid,
                                        $histry_apvlid, $histry_act_status, $main_id_name,
                                        $amntfield, $stagenocol, $orgId, $group_id_name
                                    );
                                    $pend_cunt = ($pending_count[0] > 0) ? $pending_count[0] : 0;
                                ?>
                                <ul class="nav nav-tabs">
                                    <li class="<?=$acive_class ?>">
                                        <a href="mngproject.php">ALL <span id="all_tab" class="badge badge-light"><?= $all_cunt->num_rows; ?></span></a>
                                    </li>
                                    <li class="<?=$acive_class1?>">
                                        <a href="mngproject.php?tab_list=<?php echo 'pending_tab';?>" >Pending <span id="mypending_tab" class="badge badge-light"><?=$pend_cunt; ?></span></a>
                                    </li>
                                    <li class="<?=$acive_class2?>">
                                        <a href="mngproject.php?tab_list=<?php echo 'approval_tab';?>">Approved <span id="approval_tab" class="badge badge-light"><?=$apvl_cunt->num_rows;?></span></a>
                                    </li>

                                    <li class="<?=$acive_class3?>">
                                        <a href="mngproject.php?tab_list=<?php echo 'recheck_tab';?>">Recheck <span id="recheck_tab" class="badge badge-light"><?=$rechk_cunt->num_rows;?></span></a>
                                    </li>

                                    <li class="<?=$acive_class4?>">
                                        <a href="mngproject.php?tab_list=<?php echo 'reject_tab';?>">Reject <span id="reject_tab" class="badge badge-light"><?=$rejct_cunt->num_rows;?></span></a>
                                    </li>
                                </ul>
                                <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>">
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                <h5 class="fw-bolder m-0 pt-1 text-center text_smStart">PROJECT LIST </h5>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="get_excelpdf(1);" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(2);" target="_blank"></i></a>
                                    <a href="addproject.php?menuid=<?php echo $menuid;?>" class="btn btn-primary btn-xs fw-bolder">Add Project</a>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="form-row">
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="prj_id"><b>Project Name/Project ID :</b></label>
                                                <input type="text" name="prj_id" id="prj_id" class="form-control" placeholder="Project Name/Project ID" onkeyup="load_data('', 0);" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="type"><b>Type:</b></label>
                                                <select name="type" id="type" class="form-control select2" onchange="load_data('', 0);">
                                                    <?php
                                                    $gettyp = mysqli_query($con, "SELECT ptype FROM `prj_project` WHERE `status`!='0' AND ptype!='' GROUP BY ptype ORDER BY ptype ASC");
                                                    echo "<option value=''>--Select Type--</option>";
                                                    if($gettyp->num_rows > 0){
                                                        while ($ftch_typ = $gettyp->fetch_object()) {
                                                            echo "<option value='".$ftch_typ->ptype."'>".$ftch_typ->ptype."</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="org_id"><b>Organization:</b></label>
                                                <select name="org_id" id="org_id" class="form-control select2" onchange="load_data('', 0);">
                                                    <?php
                                                    $getorg = mysqli_query($con, "SELECT x.ptype_org,y.id,y.organisation FROM `prj_project` x LEFT JOIN `prj_organisation` y ON x.ptype_org=y.id  WHERE x.`status`!='0' AND x.ptype_org!='' GROUP BY x.ptype_org ORDER BY x.ptype_org ASC");
                                                    echo '<option class="w3-opacity" value="">--Select Organization--</option>';
                                                    if($getorg->num_rows > 0){
                                                        while ($ftch_org = $getorg->fetch_object()) {
                                                            echo "<option value='".$ftch_org->id."'>".$ftch_org->organisation."</option>";
                                                        }
                                                    }
                                                    ?>
                                                  
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="branch_nm"><b>Status :</b></label>
                                                <select name="status" id="status" class="form-control" onchange="load_data('', 0);">
                                                  <option selected="selected" value="">All Status</option>
                                                  <option value="0">Pending</option>
                                                  <option value="1">Approved</option>
                                                  <option value="3">Recheck</option>
                                                  <option value="6">Rejected</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-3 col-sm-4 col-xs-6 mt-2">
                                            <div class="form-group mb-1">
                                                <div class="input-group">
                                                    <input type="text" name="formdate" class="form-control" id="formdate" value="" placeholder="Date From" onblur="load_data('', 0);">
                                                    <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-3 col-sm-4 col-xs-6 mt-2">
                                            <div class="form-group mb-1">
                                                <div class="input-group">
                                                    <input type="text" name="tdate" class="form-control" id="tdate" value="" placeholder="Date To" onblur="load_data('', 0);">
                                                    <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="align-items-center col-lg-1 col-md-1 col-sm-4 col-xs-4 d-flex mt-2">
                                            <div class="form-group mb-1 mr-1">
                                                <div class="text-center">
                                                  <a href="mngproject.php" type="button" class="btn btn-info"><span class="glyphicon glyphicon-refresh"></span></a>
                                                </div>
                                            </div>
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
                                        
                                        <div class="col-xs-8 d_block d_sm_none"></div>
                                        <div class="col-lg-1 col-md-2 col-sm-3 col-xs-4 mt-1">
                                            <div class="num_rows">
                                                <!--Show Numbers Of Rows -->
                                                <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                    <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                    <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                    <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                    <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                    <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-9 col-0  d_none d_sm_block"></div>
                                        <div class="col-lg-2 col-md-3 col-sm-4 col-xs-8 mt-1">
                                            <div class="input-group">
                                                  <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- </form> -->
                        <!-----search table data start------->
                        <div class="panel-body p-0">
                            <!-- <div class="tab-content" id="all_list"> -->
                            <div class="tab-content" id="listing_dtls">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="pro_id">
                                        <thead> 
                                            <tr class="bg-dark"> 
                                                <th>SlNO</th>
                                                <th id="x.pname" class="sorting">Project Name</th>
                                                <th id="x.id" class="sorting">Project ID</th>
                                                <th id="x.ptype" class="sorting">Type</th>
                                                <th id="x.ptype_org" class="sorting">Organization</th>
                                                <th id="x.id" class="sorting">Created On</th>
                                                <th id="x.id" class="sorting">Status</th>
                                                <th id="x.id" class="sorting">Status Details</th>
                                                <th>Operations</th>
                                                <input type="hidden" id="col" name="col" value="">
                                                <input type="hidden" id="ord" name="ord" value="desc">
                                            </tr>
                                        </thead> 
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div><!-- /.table-responsive -->
                                <div id="rows_count"></div>
                            </div>
                        </div>
                        <!-----search table data end------->
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../new_footer.php'); ?>
    <script>
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        });
    </script>
    <script>
        $('#formdate,#tdate').datetimepicker({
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
    </script>
    <script>
        $('#pro_id th').on("click", function(){
            var col = $('#col').val();
            var ord = $('#ord').val();
            if (col==""){
                $('#pro_id th').removeClass('desc');
                $('#pro_id th').removeClass('asc');
                $(this).addClass('asc');
                var col = $(this).attr("id");

                var ord = "asc";              
                $('#col').val(col);
                $('#ord').val(ord);
              
            }else{
                if (col!="" && $(this).hasClass('asc')){
                    $('#pro_id th').removeClass('desc');
                    $('#pro_id th').removeClass('asc');
                    $(this).addClass('desc');
                    var col = $(this).attr("id") ;
                   
                    var ord = "desc"  ;              
                    $('#col').val(col)  ;
                    $('#ord').val(ord) ;
                }else{
                    $('#pro_id th').removeClass('desc');
                    $('#pro_id th').removeClass('asc');
                    $(this).addClass('asc');
                    var col = $(this).attr("id") ;
                    var ord = "asc"  ;              
                    $('#col').val(col)  ;
                    $('#ord').val(ord) ;
                }
            }
            load_data(); 
        });

        function load_data(current, start){ 
            var limit = $('#maxRows').val();
            $('#pro_id td, #pro_id th').show();
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
            
            //if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
            var tab_listdata= "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo '';}?>";
            //alert(tab_listdata);
            var prj_id = $('#prj_id').val().trim();
            var type = $('#type').val();
            var org_id = $('#org_id').val();
            var status = $('#status').val();
            var formdate = $('#formdate').val();
            var tdate = $('#tdate').val();
            var menuid = $('#menuid').val();
            var search_input_all = $('#search_input_all').val().trim();
            var col = $('#col').val();
            var ord = $('#ord').val();
            if( (formdate=='' && tdate=='') || (formdate!='' && tdate!='') ){
                $.ajax({
                  url:"project_list_tab_ajax.php", 
                  method:"POST", 
                  data:{action:"proj_list_tabdata",page:current,limit:limit,start:start,prj_id:prj_id,type:type,org_id:org_id,status:status,formdate:formdate,tdate:tdate,tab_listdata:tab_listdata,menuid:menuid,col:col,ord:ord,search_input_all:search_input_all},                  

                  beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                  },                 
                  success:function(data)
                  {
                    //console.log(data);
                    var obj = jQuery.parseJSON(data);
                    $('tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);
                  }
                })
            }else{
                alert('! Please enter from Date and To Date');
            }
        }
        function navPage(current){
            $('li.page-item').removeClass('active');
            
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current);
        }       

        $(document).ready(function(){
            load_data(); 
            //$('#pro_id th').addClass('sorting');            
        });
    </script>
     <script type="text/javascript">
    var module = "Master Project";
    var sub_module = "Manage Project";
    var sts_dtls = "Download Excel/PDF";
    var module_dtls = "master/manage_project/mngproject.php";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

        function get_excelpdf(opt){
            var tab_listdata= "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo '';}?>";
            var prj_id = $('#prj_id').val().trim();
            var type = $('#type').val();
            var org_id = $('#org_id').val();
            var status = $('#status').val();
            var formdate = $('#formdate').val();
            var tdate = $('#tdate').val();
            var menuid = $('#menuid').val();
            var search_input_all = $('#search_input_all').val().trim();
            if(opt==1){
                var prj_list = 'prj_list';
                window.location.replace("project_list_pdf.php?action=" + prj_list + "&prj_id=" + prj_id + "&type=" + type + "&org_id=" + org_id + "&status=" + status + "&formdate=" + formdate + "&tdate=" + tdate +"&menuid=" + menuid + "&tab_listdata=" + tab_listdata+ "&search_input_all=" + search_input_all);
                allActivity('PDF Data');
            }
            if(opt==2){
                var prj_list = 'prj_list';
                window.location.replace("project_list_excel.php?action=" + prj_list + "&prj_id=" + prj_id + "&type=" + type + "&org_id=" + org_id + "&status=" + status + "&formdate=" + formdate + "&tdate=" + tdate + "&menuid=" + menuid + "&tab_listdata=" + tab_listdata+ "&search_input_all=" + search_input_all);
                allActivity('Excel Data');
            }
           
        }
         // AJAX function to all activity
    function allActivity(action) {
        $.ajax({
            url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
            method: 'POST',
            data: {
                module: module,
                sub_module: sub_module,
                sts_dtls: action,
                module_dtls: module_dtls,
                ip_address: ip_address,
                sessionid: sessionid
            },
            success: function(response) {
                console.log('All Activity:', response);
            },
            error: function(xhr, status, error) {
                console.error('Error in All Activity AJAX request:', error);
            }
        });
    }
    </script>
    <script>
        /*$(document).ready(function(){
            load_data();
            $('#search_input_all').on('keyup', function() {
                var value = $(this).val().toLowerCase().trim();
                $('#pro_id tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });*/
    </script>
      