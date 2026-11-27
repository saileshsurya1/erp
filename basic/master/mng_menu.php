<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
include_once('../approvalmatrixfunction.php');
require_once ('../new_header.php');

?>  
<title>Menu Access List : Suryam Group</title>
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

   table th.sorting:after,
   table th.sorting.asc:after,
   table th.sorting.desc:after {
      float: none;
      font-family: "Font Awesome 6 Pro";
      color: rgba(50, 50, 50, .5);
      margin-left: 0.5em;
   }

   table th.sorting:after {
      content: "\f0dc";
   }

   table th.sorting.asc:after {
      content: "\f0de";
   }

   table th.sorting.desc:after {
      content: "\f0dd";
   }

   table th.actv,
   table td.actv {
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

   

      /*table sticky Deenabandhu*/
   table thead{
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
   }
   .table-responsive {
      overflow-x: unset;
      }
     @media (min-width: 320px) and (max-width: 767px){
        table thead{
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
       }
    }
     /*table sticky End*/
     td span:last-child {
    display: none;
}
</style>
<image src="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png"  class="hide"/>

            
        <div id="page-wrapper">
            <section class="top-sec">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                  <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 pull-left px-2">
                  </div>
                  
                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 panel-title p-0">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Employee wise Menu Access</h5>
                            
                        </div>
                        <div class=" col-lg-5 col-md-5 col-sm-6 col-xs-12 pull-right p-0">
                            <div class="list_icon text-right mr-1" id="currentstatus">
                                <a onclick="downloadexcel(<?php echo $sessionid; ?>)" class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></a>
                           <a onclick="downloadpdf(<?php echo $sessionid; ?>)" class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>
               </div>
               </div>
               </div>
                
                    
                       <div class="panel-body p-0">                          
                                             
                            <div class="p-1 panel-heading">                           
                                 <div class="form-row"> 
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="raised_by" id="raised_by" class="form-control select2" onChange="getDataWithSelectEntries();">
                                          <option value="">--Select Employee--</option>       
                                            <?php $fetchemp = mysqli_query($con,"SELECT emp_data.`name`,emp_data.`fullname`,x.`position`, x.`employee_id`, d.dept_name  FROM `hr_employee_service_register` x JOIN (SELECT x.`id`,y.`status`,y.`fullname`,y.`id` as name FROM  `hr_employee_service_register` x JOIN `mstr_emp` y  ON ((x.`ref_id` = 0 AND x.`emp_name` = y.`id`) OR (x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id`))) emp_data ON emp_data.`id` = x.`id` JOIN hr_department d ON x.department_id = d.id WHERE emp_data.`status`='1'");
                                                 
                                                   while($fetchemprs = mysqli_fetch_object($fetchemp))
                                                   { ?>
                                                <option value="<?php echo $fetchemprs->name; ?>"><?php echo $fetchemprs->fullname.' ('.$fetchemprs->dept_name.','.$fetchemprs->position.', '.$fetchemprs->employee_id.')'; ?></option>
                                                <?php } ?>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group mb-1">                              
                              <select class="form-control select2" name="module" id="module" onChange="getDataWithSelectEntries();">
                                 <option value="">--Select Menu--</option>
                                 <?php
                                 $module1 = mysqli_query($con, "SELECT * FROM `master_menu` WHERE `url` = '1' AND `active_status` = '1'  ORDER BY `menu_nme`");
                                 while ($rowmodule = mysqli_fetch_object($module1)) {
                                    
                                    echo '<option value="' . $rowmodule->id . '">' . createOptionView($rowmodule->parent_id, $con). ' ' . $rowmodule->menu_nme . '</option>';
                                 }
                                 ?>
                              </select>
                              
                           </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="input-group mb-1 custom-search-form">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="getDataWithSelectEntries();">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button" onClick="getDataWithSelectEntries()"><i class="fa fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                    <!--<div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                       <div class="text-center">
                                          <input type="button" name="srcbtn" value="Search"
                                             class="btn btn-success form-control" onClick="getDataWithSelectEntries()">
                                       </div>
                                    </div>-->
                                    
                                    
                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                       <div class="pull-right">
                                          <a class="btn btn-bitbucket mr-2 pull-left" href="mng_menu.php"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                          <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-filter btn btn-success form-control"
                                             aria-hidden="true"></i></span>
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
                       </form>
                                      
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade in active" id="tab_default1"> 
                                <div class="table-responsive w-100">
                                    <table class="table table-striped table-bordered" id='pro_id1'>
                                        <thead> 
                                            <tr class="bg-dark">                                                        
                                                <th id="sl_no" class="sorting">SL.NO</th> 
                                                <th id="menu_name">Menu</th>
                                                <th id="access_type">Access Type</th>
                                                <th id="empl" class="sorting"> Employee Name</th>
                                                
                                                <th id="dept" class="sorting">Department</th>
                                                <th id="loc" class="sorting">Location</th>
                                                <th id="position" class="sorting">Position</th>
                                                <th id="user_type" class="sorting">User Type</th>
                                                
                                                <th id="doj" class="sorting">Date of Joining</th>
                                                
                                            </tr>
                                        </thead>
                                         <tbody id="homePageView1">
                                          
                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                              </div>
                           </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div> 
               </div>                         
                 <!-- //Body Ends Here -->      
            </div>
            </section>
                <!-- /.row -->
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
<?php require_once('../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/js/pagination_fn.js"></script>       


<script>  
$(document).ready(function() {
//GET ALL COLUMN NAMES
        let th = $('#pro_id1 th').map(function() {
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
                    $('#pro_id1 td, #pro_id1 th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#pro_id1 td, #pro_id1 th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#pro_id1 td, #pro_id1 th').toggle(status);
            } else {
                $('#pro_id1 td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id1 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
   function allFinalFn(n) {
      var pageVls = localStorage.getItem('pageVls');
      var tbodyId = localStorage.getItem(pageVls + '_tbodyId_' + n);
      var num = localStorage.getItem(pageVls + '_nums_' + n);
      var getRows = $('#getRowsList' + num).val();

      var getRow = $('#numOfClm_' + num).val();
      var limit = $('#checkRowsList' + num).val();
           
      var pgNm = "mstr_menu_pro";
      $('#pro_id1 td, #pro_id1 th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);
      var menu_id =  $('#module').val();
      var empId = $("#raised_by").val(); 
      var query ='';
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
         url: "get_all_emp_menu_tracker_table_data_pro.php",
         method: "POST",         
         data: { empID: empId,  pageName: pgNm, query: query,
                menuID:menu_id },
         beforeSend: function () {
            $('#' + tbodyId).html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
         },
         success: function (data) {           
            var obj = jQuery.parseJSON(data);
                      
            
            $('#' + tbodyId).html(obj['tbl']);
            
           
         }
      })
   }
  
      addPageVls();
      divAdd();
      getDataWithSelectEntries(); 
      $('table th').addClass('text-center text-uppercase');
      
      $('table th').on("click", function () {
      if ($(this).hasClass("desc")) {
         $('table th').removeClass('desc');
         $('table th').removeClass('asc');
         $(this).addClass('asc');
      } else {
         $('table th').removeClass('desc');
         $('table th').removeClass('asc');
         $(this).addClass('desc');
      }
      /*var n = $('#tab-pane').val();
      var getRow = $('#numOfClm_'+n).val();
      var limit = $('#checkRowsList'+n).val();

      var limitsdata = limit.split("|");

      var start = (getRow - 1) * limitsdata[1];*/

      getDataWithSelectEntries();
   });
     
 </script>
 <script>
   function downloadpdf(n) {
      var empId = $("#raised_by").val();
      var menu_id =  $('#module').val();
      var query = '';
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
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/menu_access_pdf.php?raise_by=" + empId+"&menuid=" + menu_id + "&query=" + query);
         //allActivity('PDF Data');
   }
   function downloadexcel(n) {

      var empId = $("#raised_by").val();
      var menu_id =  $('#module').val();
      var query = '';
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
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/menu_access_excel.php?raise_by=" + empId+"&menuid=" + menu_id + "&query=" + query);
         //allActivity('PDF Data');
   }
    var module = "Menu Access";
    var sub_module = "Employee Wise Menu ";
    var sts_dtls = "Download Excel/PDF";
    var module_dtls = "basic/master/mng_menu.php";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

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
 
