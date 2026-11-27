<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
include_once('../approvalmatrixfunction.php');
require_once ('../new_header.php');

?>  
<title>Employee wise Menu Access List : Suryam Group</title>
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
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                  </div>
                  
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title p-0">
                            <h5 class="fw-bolder m-0 p-1 text-center">Employee wise Menu Access</h5>
                            
                        </div>
                        
               </div>
                
                    <form id="general" method="post" action="set_access_check.php">
                       <div class="panel-body p-0">                          
                                             
                            <div class="p-1 panel-heading">                           
                                 <div class="form-row"> 
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="raised_by" id="raised_by" class="form-control select2" onChange="load_data(this.value,'1', 0);">
                                          <option value="">--Select Employee--</option>       
                                            <?php $fetchemp = mysqli_query($con,"SELECT emp_data.`name`,emp_data.`fullname`,x.`position`, x.`employee_id`, d.dept_name  FROM `hr_employee_service_register` x JOIN (SELECT x.`id`,y.`status`,y.`fullname`,y.`id` as name FROM  `hr_employee_service_register` x JOIN `mstr_emp` y  ON ((x.`ref_id` = 0 AND x.`emp_name` = y.`id`) OR (x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id`))) emp_data ON emp_data.`id` = x.`id` JOIN hr_department d ON x.department_id = d.id WHERE emp_data.`status`='1'");
                                                 
                                                   while($fetchemprs = mysqli_fetch_object($fetchemp))
                                                   { ?>
                                                <option value="<?php echo $fetchemprs->name; ?>"><?php echo $fetchemprs->fullname.' ('.$fetchemprs->dept_name.','.$fetchemprs->position.', '.$fetchemprs->employee_id.')'; ?></option>
                                                <?php } ?>
                                             </select>
                                          </div>
                                       </div>
                                       
                        
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="input-group mb-1 custom-search-form">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data(document.getElementById('raised_by').value,'1', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button" onClick="load_data(document.getElementById('raised_by').value,'1', 0)"><i class="fa fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                   
                                    
                                    
                                    
                                    <div class="col-lg-2 col-md-2 col-sm-8 col-xs-6 mb-1" style="flex:1;">
                                                <div class=" pull-right">
                                                    <a class="btn btn-info mr-1 pull-left hide" id="addEmp" data-toggle="modal" data-target="#modaladdmenu" onClick="openmodal(this.getAttribute('data-emp'))"><i class="fa fa-sharp fa-plus "></i> ADD</a>
                                                    
                                                    <input type="button" name="sbmt" id="sbmt" value="SAVE REMOVE" class="btn btn-success mr-1 pull-left hide">
                                                    
                                                    
                                                    <a class="btn btn-bitbucket mr-1 pull-left" href="emp_wise_menu_traker.php"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                       </form>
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
                            <div class="tab-pane fade in active" id="alltab"> 
                                <div class="table-responsive w-100" id="listing_reqtab">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead> 
                                            <tr class="bg-dark">                                                        
                                                <th id="sl_no" class="sorting">SL.NO</th>
                                                <th><input type="checkbox" class="form-check-input" id="selectAll"> Remove</th>
                                                <th id="menu_name">Menu</th>
                                                <th id="empl"> Employee Name</th>
                                                <th id="dept">Department</th>
                                                <th id="loc">Location</th>
                                                <th id="position">Position</th>
                                                <th id="user_type">User Type</th>
                                                <th id="access_type">Access Type</th>
                                                
                                                
                                                
                                                
                                            </tr>
                                        </thead>
                                         <tbody>
                                          
                                        </tbody>
                                    </table>
                                </div>
                                <div id="rows_count"></div>
                                <!-- /.table-responsive -->
                              </div>
                           </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div> 
                    </form>
               </div>                         
                 <!-- //Body Ends Here -->      
            </div>
            </section>
                <!-- /.row -->
      </div>
      
                <!-- /#page-wrapper -->
                <div class="modal fade" id="modaladdmenu" tabindex="-1" role="dialog">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h5 class="modal-title">Add New Menu to Access this Employee</h5>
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
<script src="<?php echo SITE_URL; ?>/basic/js/pagination_fn.js"></script>       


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

function openmodal(empid){ 
            $.ajax({
                 type: 'POST',
                 url: "get_all_empl_menu.php",
                 data: { emplId : empid },
                 cache: false,
                 success: function(html){
                   $("#modaladdmenu").find(".modal-body").empty();
                   $("#modaladdmenu").find(".modal-body").append(html);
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
     
           
      var pgNm = "emp_wise_menu_tracker";
      $('#pro_id td, #pro_id th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);
      
      var empId = $("#raised_by").val(); 
      var query ='';
      var altbsurch = $('#altbsurch').val().trim();
        if (altbsurch != '') {
            query += " AND ("; 
            
            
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
        
              
        query += sortby;
      
      $.ajax({
         url: "get_all_emp_menu_tracker_table_data_pro.php",
         method: "POST",         
         data: { empID: empId,  pageName: pgNm, query: query,
                menuID:menu_id },
         beforeSend: function () {
            $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
         },
         success: function (data) {           
            var obj = jQuery.parseJSON(data);
                      
            
            $('tbody').html(obj['tbl']);
            $('#sbmt').removeClass('hide');
            $('#addMenu').removeClass('hide');
            $('#menuId').val(menu_id);
            
           
         }
      })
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

    
</script>
 
