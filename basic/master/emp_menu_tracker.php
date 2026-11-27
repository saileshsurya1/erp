<?php require_once('../auth.php');
require_once('../config.php');
require_once('../new_header.php');
include_once('../approvalmatrixfunction.php');
?>
<title>Menu wise Access : Suryam Group</title>
<image src="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png"  class="hide"/>
<!-- SELECT 2 link -->
<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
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

    

    #pro_id th.sorting:after,
    #pro_id th.sorting.asc:after,
    #pro_id th.sorting.desc:after {
        float: none;
        margin-left: 0.5em;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50, 50, 50, .5);
    }

    #pro_id th.sorting:after {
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
        display: table-cell;
        white-space: nowrap;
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
        position: relative;
        display: inline-block;
    }

    .dropdown-filter-icon:hover {
        cursor: pointer;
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
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 1;
        padding-bottom: 5px;
        padding-top: 5px;
        padding-right: 5px;
        padding-left: 5px;
        top: 26px;
    }

    .dropdown-filter-content div {
        margin-top: 5px;
        margin-left: 5px;
        margin-right: 5px;
        margin-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-search {
        margin-bottom: 10px;
        margin-top: 10px;
    }

    .dropdown-filter-content div.dropdown-filter-sort {
        padding-top: 5px;
        padding-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-sort:hover {
        background-color: #e1e5e7;
        cursor: pointer;
    }

    .dropdown-filter-content div.dropdown-filter-sort span {
        margin-right: 5px;
        margin-left: 5px;
        margin-top: 5px;
        margin-bottom: 5px;
        color: #000000;
    }

    .pagination>li {
        float: left;
        list-style-type: none;
        cursor: pointer;
    }
    /*table sticky Deenabandhu*/
    @media (min-width: 320px) and (max-width: 767px){
        #pro_id thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
         #pro_id thead{
            position: sticky;
           top: 50px;
            z-index: 999;
            background: #f9f9f9;
         }
         .table-responsive {
            overflow-x: unset;
         }
         .form-check-input + label {cursor:pointer;margin-left:5px;}
         .form-check-input {
           
            display: inline-block;
        cursor: pointer;
        font-family: "Font Awesome 6 Pro";
        font-size: 14px;
         -webkit-appearance: none; /* For Webkit browsers like Chrome, Safari */
        -moz-appearance: none;    /* For Mozilla Firefox */
        appearance: none;         /* Standard property */
        }
         .form-check-input:focus {
             outline: none!important; /* Removes the focus outline */
         }

     input[type=checkbox]:before{
        
         
        content:'\f0c8';
         /*color:#008000;
         font-weight: 700;*/
     }
    

   input[type=checkbox].checked:before {
        /*color: #FF0000;*/
        content:'\f14a';
        

   }

        
       

    
 
    
</style>
<div id="page-wrapper">
    
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                                
                        </div>                        
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title p-0">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Menu wise Access</h5>
                            <!--<marquee behavior="alternate">
                                <p class="mb-0 text-danger">Bulk wise Employeee to Given Permission to Access a Particular Menu</p>
                            </marquee>-->
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-right p-0">
                            <div class="list_icon text-right mr-1">
                            <a onclick="downloadexcel()" class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></a>
                                <a onclick="downloadpdf()" class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>
                              
                                <!--<a onclick="downloadexcel()" class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></a>
                                <a onclick="downloadpdf()" class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>
                                -->
                            </div>
                        </div>
                    </div>
                    <form id="general" method="post" action="set_access_check.php">
                    <div class="panel-body p-0">                        
                                <div class="panel-heading">                                    
                                        <div class="form-row" id="show_menu"> 
                                        
                              
                                            
                                            <!--<div class="col-lg-1 col-md-1 col-sm-1 col-xs-4 mb-1">
                                                <div class="num_rows">
                                                    <!--Show Numbers Of Rows --
                                                    <select class="form-control" name="nofrw" id="maxRows" onChange="load_data('1', 0)">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                        <option value="200">200</option>
                                                        <option value="10000">All</option>
                                                    </select>
                                                </div>
                                            </div>-->
                                            
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group mb-1">                              
                              <select class="form-control select2" name="module" id="module" onChange="load_data(this.value,'1', 0);">
                                 <option value="">--Select Menu--</option>
                                 <?php
                                 $module1 = mysqli_query($con, "SELECT * FROM `master_menu` WHERE `url` = '1' AND `active_status` = '1'  ORDER BY `menu_nme`");
                                 while ($rowmodule = mysqli_fetch_object($module1)) {
                                    //echo "<option value='" . $rowmodule->id . "'>" . $rowmodule->menu_nme . "</option>";
                                    echo '<option value="' . $rowmodule->id . '">' . createOptionView($rowmodule->parent_id, $con). ' ' . $rowmodule->menu_nme . '</option>';
                                 }
                                 ?>
                              </select>
                              
                           </div>
                        </div>                    
                                        <!-- module --
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group mb-1">                              
                              <select class="form-control select2" name="module" id="module">
                                 <option value="">--Select--</option>
                                 <?php
                                 /*$module1 = mysqli_query($con, "SELECT * FROM `master_menu` WHERE `parent_id` = '0' AND `active_status` = '1' AND `is_approval` = '1' ORDER BY `menu_nme`");
                                 while ($rowmodule = mysqli_fetch_object($module1)) {
                                    echo "<option value='" . $rowmodule->id . "'>" . $rowmodule->menu_nme . "</option>";
                                 }*/
                                 ?>
                              </select>
                              
                           </div>
                        </div>
                        <!-- sub_module -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" style="display:none;">
                           <div class="form-group mb-1">                              
                              <select class="form-control select2" name="sub_module" id="sub_module">
                                 <option value="">--Select--</option>
                              </select>
                              <div class="col-md-12" id="errorsub_module" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="sub_modulemsg"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- 2s_sub_module -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" style="display:none;" id="ssubmodule">
                           <div class="form-group mb-1">                              
                              <select class="form-control select2" name="s_sub_module" id="s_sub_module">
                                 <option value="">--Select--</option>
                              </select>
                              <div class="col-md-12" id="errorssubmodule" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="ssubmodulemsg"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- 3s_sub_module -->
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="display:none;" id="3submodule">
                           <div class="form-group mb-1">                              
                              <select class="form-control select2" name="3s_sub_module" id="3s_sub_module">
                                 <option value="">---Select---</option>
                              </select>
                              <div class="col-md-12" id="error3submodule" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="3submodulemsg"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- 4s_sub_module -->
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="display:none;" id="4submodule">
                           <div class="form-group mb-1">                              
                              <select class="form-control mb-1" name="4s_sub_module" id="4s_sub_module">
                                 <option value="">--Select--</option>
                              </select>
                              <div class="col-md-12" id="error4submodule" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="4submodulemsg"></strong>
                              </div>
                           </div>
                        </div>
                        <!--<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="fullname" id="fullname" class="form-control select2" onChange="load_data('1', 0)">
                                                        <?php //echo getallEmployeeselectOption($con); ?>
                                                    </select>
                                                </div>
                                            </div> --  
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">                                  
                                 <select name="loc" class="form-control select2" id="loc">
                                    <option value="">---Select Location---</option>
                                    <?php /*$result = mysqli_query($con,"SELECT * FROM `hr_location` WHERE `status`='1' ORDER BY `lname`"); 
                                       while($fetch=mysqli_fetch_object($result))
                                       
                                        {*/?>
                                    <option value="<?php //echo $fetch->id; ?>"><?php //echo $fetch->lname; ?></option>
                                    <?php  
                                      // } ?>  
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                               <div class="form-group mb-1">
                                    <select name="dept_id" class="form-control select2" id="dept_id">
                                       <option value="">--Select Department--</option>
                                        <?php /*$resultdp = mysqli_query($con,"SELECT * FROM `hr_department` WHERE `status`='1' ORDER BY `dept_name`"); 
                                 while($fetchdp=mysqli_fetch_object($resultdp))
                                          {*/?>
                                           <option value="<?php //echo $fetchdp->id; ?>"><?php //echo $fetchdp->dept_name; ?></option><?php 
                      //} ?>  
                                     </select>
                           </div>
                        </div>--
                           <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                       <div class="text-center">
                                          <input type="button" name="srcbtn" value="Search"
                                             class="btn btn-success form-control" onClick="load_data('1', 0);">
                                       </div>
                                    </div> -->                                        
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="input-group mb-1 custom-search-form">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data(document.getElementById('module').value,'1', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button" onClick="load_data(document.getElementById('module').value,'1', 0)"><i class="fa fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                        <div class="col-lg-2 col-md-2 col-sm-8 col-xs-6 mb-1" style="flex:1;">
                                                <div class=" pull-right">
                                                    <a class="btn btn-info mr-1 pull-left hide" id="addEmp" data-toggle="modal" data-target="#modaladdempl" onClick="openmodal(this.getAttribute('data-menu'))"><i class="fa fa-sharp fa-plus "></i> ADD</a>
                                                    
                                                    <input type="button" name="sbmt" id="sbmt" value="SAVE REMOVE" class="btn btn-success mr-1 pull-left hide">
                                                    
                                                    
                                                    <a class="btn btn-bitbucket mr-1 pull-left" href="emp_menu_tracker.php"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                    <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                    </span>
                                                    <div class="table_column_filter">
                                                        <div class="toggles">
                                                            <label>
                                                                <input type="checkbox" value="all">
                                                                <span>All</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if ($_GET['msg'] == '1')
                  {
                      echo '<strong class="text-danger p-1">Menu Access is removed.</strong>';
                  }
                  if ($_GET['msg'] == '2')
                  {
                      echo '<strong class="text-success p-1">Menu Access is set.</strong>';
                  }
                   ?>
                                <div class="panel-body p-0">
                                <div class="tab-content">
                                <div class="tab-pane fade active in" id="alltab">
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead>
                                            <tr class="bg-dark">                                                
                                                <th id="sl_no" class="sorting">Sl. No.</th>
                                                <th><input type="checkbox" class="form-check-input" id="selectAll"> Remove</th>
                                                <th id="empl" class="sorting"> Employee Name</th>
                                                <th id="dept" class="sorting">Department</th>
                                                <th id="loc" class="sorting">Location</th>
                                                <th id="position" class="sorting">Position</th>
                                                <th id="user_type" class="sorting">User Type</th>
                                                <th id="access_type">Access Type</th>
                                                <th id="doj" class="sorting">Date of Joining</th> 
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                              
                                            
                                                 //$result1 = "SELECT pt.*, l.`lname`, d.`dept_name`, a.`access_type` FROM (SELECT x.*,y.`id` as name, y.`fullname` FROM `hr_employee_service_register` x,  UNION (SELECT x.*,y.`id` as name, y.`fullname` FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id`)) AS pt LEFT JOIN `hr_location` l ON pt.`location_id`=l.`id` LEFT JOIN `hr_department` d ON pt.`department_id` = d.`id` LEFT JOIN `hr_mstr_accesstype` a ON a.`id` = pt.`access_type` WHERE (pt.`addnl_lst_wrking_dt`='0000-00-00') AND pt.`date_of_joining`< '$last_date' AND pt.`emp_srvc_reg_update` = '1'"; 

                                            
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div id="rows_count"></div>
                            </div>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </section>
</div>
 <?php

         function createOptionView($menu, $con)

         {                         

                     $query = mysqli_query($con, "SELECT * FROM `master_menu` WHERE `id`=" . $menu);

                     $sql = mysqli_fetch_object($query);

                     $j = 1;

                     if ($sql->parent_id==0)

                     {

                          $html = $sql->menu_nme.' &nbsp;&gt;&gt;&nbsp; ';                         

                     }

                     else

                     {

                         $html = $sql->menu_nme.' &nbsp;&gt;&gt;&nbsp; ';         

                     } 



                     if (!$sql->id==0)

                            {  

                            $html1 = createOptionView($sql->parent_id, $con);     

                           $html1 .= $html;

                            }

             return $html1;

         }

         ?>
<!-- /#page-wrapper -->
<div class="modal fade" id="modaladdempl" tabindex="-1" role="dialog">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h5 class="modal-title">Add New Employee to Assign this Menu</h5>
               </div>
               <div class="modal-body">
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
               </div>
            </div>
            <!-- /.modal-content -->
         </div>
         <!-- /.modal-dialog -->
      </div>
<?php require_once('../new_footer.php'); ?>
<script>
function allowAccess(ele){ 
    $(ele).toggleClass("checked");
    if (!$(ele).prop("checked")) {
            $("#selectAll").prop("checked", false);
            $("#selectAll").removeClass("checked");
        } else {
            // Check if all individual checkboxes are now checked.
            // If so, check the "Select All" checkbox.
            if ($('#general .form-check-input:checked').length == $("#general td .form-check-input").length) {
                $("#selectAll").prop("checked", true);
                $("#selectAll").addClass("checked");
            }
            
        }
        
    
}

function openmodal(menuid){ 
            $.ajax({
                 type: 'POST',
                 url: "get_all_empl_menu.php",
                 data: { menuId : menuid },
                 cache: false,
                 success: function(html){
                   $("#modaladdempl").find(".modal-body").empty();
                   $("#modaladdempl").find(".modal-body").append(html);
               }
             });
         }
    $(document).ready(function() {
        $("#selectAll").click(function() { 
            if ($(this).is(":checked")) {
            $("#general .form-check-input").each(function() {
                $(this).prop('checked',true);
                $(this).addClass('checked');
                
            });
           
    $(this).addClass("checked");
        } else {
            $("#general .form-check-input").each(function() {
                $(this).prop('checked',false);
                $(this).removeClass('checked');
            });
    
    $(this).removeClass("checked");
        }
        });

        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function() {
            return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO FILTER
        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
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
                if (status) {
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
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });


    function handleDateSelection() {
        var startDate = document.getElementById("from_date").value;
        var endDate = document.getElementById("to_date").value;
        load_data('1', 0);
    }

    function load_data(menu_id, current, start) {
        //var limit = $('#maxRows').val();

        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "emp_menu_tracker";
        
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var sub_module = $('#sub_module').val();
        var s_sub_module = $('#s_sub_module').val();
        var ss_sub_module = $('#3s_sub_module').val();
        var menuId ='';
        if (ss_sub_module != '') {
            menuId = ss_sub_module;
        }else if(ss_sub_module == '' && s_sub_module!=''){
            menuId = s_sub_module;
        }else if(ss_sub_module == '' && s_sub_module=='' && sub_module!=''){
            menuId = sub_module;
        }
        
                                                 
        var query ='';
        // Search panel section..............
        
        
      /*  var loc = $('#loc').val();
var dept_id = $('#dept_id').val();

        
        //var fullname = $('#fullname').val();
        
          
        
        if (loc != '') {
            query += " AND pt.`location_id` ='" + loc + "' ";
        }
        if (dept_id != '') {
            query += " AND pt.`department_id` = '" + dept_id + "' ";
        }
        
        
        if (fullname != '') {
            query += " AND pt.`name` = '" + fullname + "'";
        }*/
        var altbsurch = $('#altbsurch').val().trim();
        if (altbsurch != '') {
            query += " AND ("; 
            query += " DATE_FORMAT(pt.`date_of_joining`, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' ";
            query += "OR l.`lname` LIKE '%" + altbsurch + "%' ";
            query += "OR d.`dept_name` LIKE '%" + altbsurch + "%' ";            
            query += "OR pt.`fullname` LIKE '%" + altbsurch + "%' ";
            query += "OR pt.`position` LIKE '%" + altbsurch + "%' ";
            query += "OR a.`access_type` LIKE '%" + altbsurch + "%' ";
            
            query += ")";
        }

        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {            
                //sortby = " ORDER BY d.`dept_name` ASC";
                sortby = "";
        }

        if (field == 'sl_no') {
            query += " ORDER BY pt.`id` ";
        }
        
        if (field == 'loc') {
            query += " ORDER BY l.`lname` ";
        }
        if (field == 'dept') {
            query += " ORDER BY d.`dept_name` ";
        }
        if (field == 'position') {
            query += " ORDER BY pt.`position` ";
        } 
        if (field == 'empl') {
            query += " ORDER BY pt.`fullname` ";
        } 
        if (field == 'doj') {
            query += " ORDER BY pt.`date_of_joining` ";
        }
        if (field == 'user_type') {
            query += " ORDER BY a.`access_type` ";
        }       
        query += sortby;
      
        $.ajax({
            url: "get_all_emp_menu_tracker_table_data.php",
            method: "POST",
            data: {
                query: query,
                //page: current,                
                //limit: limit,
                menuID:menu_id,                
                pageName: pgNm,
                start: start
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                //console.log(data);
                var obj = jQuery.parseJSON(data);
                $('tbody').html(obj['tbl']);
                //$('#rows_count').html(obj['pgHtml']); 
                $('#sbmt').removeClass('hide');
                $('#addEmp').removeClass('hide');
                $('#menuId').val(menuId);
                
            }
        });
        $.ajax({
            url: "get_all_parent_menu.php",
            method: "POST",
            data: {
                menuID:menu_id
            },
            success: function(data) { 
                console.log(data);
                $('.mnu2').remove();
                $('#show_menu').prepend(data);
                $('#addEmp').attr('data-menu',menu_id);
                
            }
        });
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $(document).ready(function() {
        //load_data('1', 0);
        $('#pro_id th').addClass('text-uppercase');
         
        
        
    });
    $('#sbmt').on('click', function (event) {
        var menu_id =  $('#module').val();
        var aprform = $('#general');
         $.ajax({
            url: "set_access_check.php",
            data: aprform.serialize(),
            type: 'POST',
                    success: function (data) {
                        load_data(menu_id,'1', 0);
                       if (data == 1) {
                           //$('#general .form-check-input.checked').closest('tr:not(.bg-dark)').fadeOut(500);
                          swal({
                             title: 'Menu wise Access',
                             text: 'Successfully Removed !',
                             type: 'success',
                             confirmButtonColor: '#DD6B55'
                          });
                       }
                    }
                 });
            });
      
    $('#pro_id th.sorting').on("click", function() {
        var menu_id =  $('#module').val();
        if ($(this).hasClass("desc")) {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('asc');

        } else {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data(menu_id, 1, 0);
    });/*
    $("#module").on('change', function() {
            var module = $(this).val();
            $.ajax({
               url: "../master_module_approval/apprsub_module_data.php",
               data: {
                  module: module,
                  parameter: "module"
               },
               type: 'POST',
               success: function(data) {
                  if (data == 1) {
                     $("#sub_module").html("<option value=''>---Sub Module Not Available---</option>");
                  } else {
                     $('#sub_module').html(data);
                  }
               }
            });
         });
         // Using Module name get <<  sub-sub-menu_name  >>
         $("#sub_module").on('change', function() {
            var module = $("#module").val();
            var submodule = $(this).val();
            if (submodule != '0') {
               $.ajax({
                  url: "../master_module_approval/apprsub_module_data.php",
                  data: {
                     module: module,
                     submodule: submodule,
                     parameter: "submodule"
                  },
                  type: 'POST',
                  success: function(data) {
                     if (data == 1) {
                        $("#ssubmodule").hide();
                     } else {
                        $("#ssubmodule").show();
                        $('#s_sub_module').html(data);
                     }
                  }
               });
            } else {
               $("#s_sub_module").hide();
            }
         });
         // Using Module name get <<  sub-sub-sub-menu_name  >>
         $("#s_sub_module").on('change', function() {
            var module = $("#module").val();
            var submodule = $("#sub_module").val();
            var s_sub_module = $(this).val();
            if (s_sub_module != '0') {
               jQuery.ajax({
                  url: "../master_module_approval/apprsub_module_data.php",
                  data: {
                     s_sub_module: s_sub_module,
                     module: module,
                     submodule: submodule,
                     parameter: "subsubmodule"
                  },
                  type: 'POST',
                  success: function(data) {
                     if (data == 1) {
                        $("#3submodule").hide();
                     } else {
                        $("#3submodule").show();
                        $('#3s_sub_module').html(data);
                     }
                  }
               });
            } else {
               $("#3s_sub_module").hide();
            }
         });
         // Using Module name get <<  sub-sub-sub-sub-menu_name  >>
         $("#3s_sub_module").on('change', function() {
            var module = $("#module").val();
            var submodule = $("#sub_module").val();
            var s_sub_module = $("#3s_sub_module").val();
            var sss_sub_module = $(this).val();
            if (sss_sub_module != '0') {
               $.ajax({
                  url: "../master_module_approval/sub_module_data.php",
                  data: {
                     sss_sub_module: sss_sub_module,
                     s_sub_module: s_sub_module,
                     module: module,
                     submodule: submodule,
                     parameter: "subsubsubmodule"
                  },
                  type: 'POST',
                  success: function(data) {
                     if (data == 1) {
                        $("#4submodule").hide();
                     } else {
                        $("#4submodule").show();
                        $('#4s_sub_module').html(data);
                        $("#others_name").hide();
                     }
                  }
               });
            } else {
               $("#4submodule").hide();
            }
         });*/
</script>
<!--<script>
    function downloadexcel() {
        var pgNm = "emp_menu_tracker";        
        var query = "<?php //echo $result1; ?>";
        // Search panel section..............        
        var loc = $('#loc').val();
        var dept_id = $('#dept_id').val();
        var fullname = $('#fullname').val();

        if (loc != '') {
            query += " AND pt.`location_id` ='" + loc + "' ";
        }
        if (dept_id != '') {
            query += " AND pt.`department_id` = '" + dept_id + "' ";
        }
        
        if (fullname != '') {
            query += " AND pt.`name` = '" + fullname + "'";
        }        

        if (altbsurch != '') {
            query += " AND (";  
            query += "OR DATE_FORMAT(pt.`date_of_joining`, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' ";
            query += "OR AND l.`lname` LIKE '%" + altbsurch + "%' ";
            query += "OR d.`dept_name` LIKE '%" + altbsurch + "%' ";            
            query += "OR pt.`fullname` LIKE '%" + altbsurch + "%' ";
            query += ")";
        }

        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {            
                sortby = " ORDER BY e.`id` DESC";            
        }

        if (field == 'sl_no') {
            query += " ORDER BY pt.`id` ";
        }
        
        if (field == 'loc') {
            query += " ORDER BY l.`lname` ";
        }
        if (field == 'dept') {
            query += " ORDER BY d.`dept_name` ";
        }        
        
        if (field == 'empl') {
            query += " ORDER BY pt.`fullname` ";
        }        
        query += sortby;
        $.ajax({
            url: "all_emp_menu_tracker_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm               
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'all_emp_menu_tracker_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }

    function downloadexcel_all() {
        var pgNm = "emp_menu_tracker";        
        var query = "<?php //echo $result1; ?>";
        // Search panel section..............        
        var loc = $('#loc').val();
        var dept_id = $('#dept_id').val();
        var fullname = $('#fullname').val();        
        var altbsurch = $('#altbsurch').val().trim();       

        
        if (loc != '') {
            query += " AND pt.`location_id` ='" + loc + "' ";
        }
        if (dept_id != '') {
            query += " AND pt.`department_id` = '" + dept_id + "' ";
        }
        
        if (fullname != '') {
            query += " AND pt.`name` = '" + fullname + "'";
        }        

        if (altbsurch != '') {
            query += " AND (";
            
             query += "OR DATE_FORMAT(pt.`date_of_joining`, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' ";
            query += "OR AND l.`lname` LIKE '%" + altbsurch + "%' ";
            query += "OR d.`dept_name` LIKE '%" + altbsurch + "%' ";            
            query += "OR pt.`fullname` LIKE '%" + altbsurch + "%' ";
            query += ")";
        }

        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } 

        if (field == 'sl_no') {
            query += " ORDER BY pt.`id` ";
        }
        
        if (field == 'loc') {
            query += " ORDER BY l.`lname` ";
        }
        if (field == 'dept') {
            query += " ORDER BY d.`dept_name` ";
        }
        
        
        if (field == 'empl') {
            query += " ORDER BY pt.`fullname` ";
        }
        
        query += sortby;
        $.ajax({
            url: "all_emp_menu_tracker_Allexcel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'all_po_cancl_reqst_Allexcel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }

    function downloadpdf(empid) {
        
        var loc = $('#loc').val();
        var dept_id = $('#dept_id').val();
        var fullname = $('#fullname').val();        
        var altbsurch = $('#altbsurch').val().trim(); // Get master search value (trim to remove spaces)  

        window.location.replace("<?php echo SITE_URL; ?>/basic/purchase/panel/emp_menu_tracker_list_pdf_report.php?altbsurch=" + altbsurch + "&loc=" + loc + "&dept_id=" + dept_id + "&fullname=" + fullname + "&empid=" + empid);
    }
</script>-->
<script>
    function downloadexcel() {
        var query = '';
        var menu_id =  $('#module').val();
        var altbsurch = $('#altbsurch').val().trim();
        if (altbsurch != '') {
            query += " AND ("; 
            query += " DATE_FORMAT(pt.`date_of_joining`, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' ";
            query += "OR l.`lname` LIKE '%" + altbsurch + "%' ";
            query += "OR d.`dept_name` LIKE '%" + altbsurch + "%' ";            
            query += "OR pt.`fullname` LIKE '%" + altbsurch + "%' ";
            query += "OR pt.`position` LIKE '%" + altbsurch + "%' ";
            query += "OR a.`access_type` LIKE '%" + altbsurch + "%' ";
            
            query += ")";
        }
        $.ajax({
            url: "menu_wise_empl_access_excel.php",
            method: "POST",
            data: {
                query: query,
                menuID:menu_id,
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'menu_wise_empl_access_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
         
    }

    

    function downloadpdf() {
        var query = '';
        var menu_id =  $('#module').val();
        var altbsurch = $('#altbsurch').val().trim();
        

        window.location.replace("<?php echo SITE_URL; ?>/basic/master/menu_wise_empl_access_pdf_report.php?menuid=" + menu_id + "&altbsurch=" + altbsurch);
         
    }
    </script>