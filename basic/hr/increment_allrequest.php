<?php require_once('../auth.php'); 
require_once('../config.php');?>

<?php require_once '../new_header.php' ?> 
<title>Assign Dept & Sal: Suryam Group</title>  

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
                #pro_id th,
                #pro_id td {
                    white-space: nowrap;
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
        </style>
        <script type="text/javascript">
            if(window.history.replaceState){
                history.replaceState(null, null, window.location.href);
            }
        </script>
        <script>
            function showMsg(){
            	alert("No action has been taken on your generated request! Further request can be generated after some actions on this pending request from approving authority. Thank you...");
            }
        </script>
        
        <div id="page-wrapper">
            <section class="top-sec" id="pageContent">
                <div class="row">
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <h4 class="alert-success p-3"><?php if(isset($_GET['apprv'])){ echo "PTI Approval";} else{echo "PTI Assignment";}?></h4>

                   </div>
                </div> 
                <div class="row">
                    <!-- Body Starts Here -->
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-heading clearfix"> 
                              <div class="form-row">
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                           <select name="emp_name" id="emp_name" class="form-control select2">
                                              <option value="">Select Employee</option>
                                                      <?php $fetchemp = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'"); 
                                                            while($fetchemprs = mysqli_fetch_object($fetchemp))
                                                            { ?>
                                                            <option value="<?php echo $fetchemprs->fullname; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                           <?php } ?>
                                           </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                           <input type="text" name="position" id="position" class="form-control" placeholder="Enter Position" />
                                        </div>
                                     </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                           <select name="dept" id="dept" class="form-control select2">
                                              <option value="">Select Department</option>
                                                       <?php $fetchdept = mysqli_query($con,"SELECT `dept_name` FROM `hr_department` WHERE `status`='1'"); 
                                                            while($fetchdeptrs = mysqli_fetch_object($fetchdept))
                                                            { ?>
                                                            <option value="<?php echo $fetchdeptrs->dept_name; ?>" ><?php echo $fetchdeptrs->dept_name; ?></option>
                                                           <?php } ?>
                                           </select>
                                        </div>
                                     </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                           <select name="location" id="location" class="form-control">
                                              <option value="">Select Location</option>
                                                       <?php $fetchloc = mysqli_query($con,"SELECT `lname` FROM `hr_location` WHERE `status`='1'"); 
                                                            while($fetchlocrs = mysqli_fetch_object($fetchloc))
                                                            { ?>
                                                            <option value="<?php echo $fetchlocrs->lname; ?>" ><?php echo $fetchlocrs->lname; ?></option>
                                                           <?php } ?>
                                           </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                           <select name="consolidated" id="consolidated" class="form-control">
                                               <option value="">All Consolidate</option>
                                              <option value="No">No</option>
                                              <option value="Yes">Yes</option>
                                           </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                           <select name="pf" id="pf" class="form-control">
                                              <option value="">All PF</option>
                                              <option value="Yes">Yes</option>
                                              <option value="No">No</option>
                                           </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                           <select name="esi" id="esi" class="form-control">
                                              <option value="">All ESI</option>
                                              <option value="No">No</option>
                                              <option value="Yes">Yes</option>
                                           </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                           <select name="status" id="status" class="form-control">
                                               <option value="">All Status</option>
                                               <option value="0">Pending</option>
                                               <option value="1">Approved</option>
                                               <option value="6">Rejected</option>
                                           </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                           <div class="input-group">
                                              <input type="text" name="fdate" class="form-control" id="id_0" value="" placeholder="Date From">
                                              <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                           <div class="input-group">
                                              <input type="text" name="edate" class="form-control" id="id_1" value="" placeholder="Date To">
                                              <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                        <div class="text-center">
                                           <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                        </div>
                                     </div>
                              </div>
                           </div>
                            <div class="panel-heading clearfix p-0">
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                                    <?php if(!isset($_GET['apprv'])){?>                                                          
                                    <a href="increment_allrequest.php" class="btn btn-warning btn-md active">CURRENT EMPLOYEE</a>
                                    <a href="increment_allrequest.php?emp_type=old" class="btn btn-success btn-md">EX EMPLOYEE</a>
                                <?php }?>
                                </div>
                                <div class=" col-lg-8 col-md-8 col-sm-6 col-xs-12 mt-1">
                                    <div class="panel-title">
                                        <form class="" name="search" method="get" action="">
                                               <div class="form-row">
                                                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-3"></div>
                                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-3">
                                                        <div class="num_rows">
                                                            <!--Show Numbers Of Rows -->
                                                            <select class="form-control" name="state" id="maxRows" onChange="load_data()"
>
                                                               <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                               <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                               <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                               <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                               <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                               
                                                            </select>
                                                      </div>
                                                 </div>
                                                 
                                                 <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3">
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
                                        </form>
                                    </div>
                                </div>  
                                <strong class="text-success p-3"><?php if(isset($_GET['msg'])) { echo $_GET['msg']; } ?></strong>                     
                            </div>                        
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped w-100" id='pro_id'>
                                        <thead> 
                                            <tr> 
                                                <th>Sl.No</th>
                                                <th id="emp_nm">EMP. Name</th>
                                                <th id="position">Position</th>
                                                <th id="dept">Department</th>
                                                <th id="loc">Location</th>
                                                <th id="consol">Consolidated</th>
                                                <th id="pf">PF</th>
            									<th id="esi">ESI</th>
                                                <th id="ctc">CTC</th> 
            									<th id="gross">Gross</th> 
                                                <th id="deduction">Deduction</th> 
                                                <th id="net">Net Payable</th>
                                                <th id="status">Status</th> 
                                                <th id="pend_with">Pending With</th>
                                                <th id="app_frm">Applicable From</th>
                                                <th id="last_update">Last Update Date</th>                     
            									<th>Operation</th>
                                            </tr> 
                                        </thead> 
                                        <?php                                            
                                        if(isset($_GET['apprv'])){
                                           
                                           
                                           $result1 = "SELECT * FROM (SELECT w.*, x.`lname`, z.`dept_name`, v.`fullname` FROM `hr_assignment_promotion_archive_new` w, `hr_location` x, `hr_department` z, `hr_employee_service_register` y, `mstr_emp` v  WHERE z.`id` = w.`department` AND x.`id` = w.`location` AND y.`addnl_lst_wrking_dt`='0000-00-00' AND w.`row_id` = y.`id` AND IF(w.`promo_new_emp_id` = 0,v.`id`=w.`employee_name`,v.`mstr_ref_id`=w.`promo_new_emp_id`) AND w.`inc_present_ctc`<>'0') t1 INNER JOIN (SELECT `row_id`, MAX(`from_dt`) AS MAXDATE FROM `hr_assignment_promotion_archive_new` WHERE `status`='1' AND `status_action` = '0' GROUP BY `row_id`) t2 ON t1.`row_id` = t2.`row_id` AND t1.`from_dt` = t2.MAXDATE";
                                      
                                            
                                                                                         
                                            } else if(isset($_GET['emp_type'])){
                                                
                                            $result1 = "SELECT * FROM (SELECT w.*, x.`lname`, z.`dept_name`, v.`fullname` FROM `hr_assignment_promotion_archive_new` w, `hr_location` x, `hr_department` z, `hr_employee_service_register` y, `mstr_emp` v WHERE z.`id` = w.`department` AND x.`id` = w.`location` AND y.`addnl_lst_wrking_dt`<>'0000-00-00' AND w.`row_id` = y.`id` AND IF(w.`promo_new_emp_id` = 0,v.`id`=w.`employee_name`,v.`mstr_ref_id`=w.`promo_new_emp_id`) AND w.`inc_present_ctc`<>'0') t1 INNER JOIN (SELECT `row_id`, MAX(`id`) AS MAXDATE FROM `hr_assignment_promotion_archive_new` WHERE `status`='1' AND (`status_action` <> '6' OR `status_action` <> '') GROUP BY `row_id`) t2 ON t1.`row_id` = t2.`row_id` AND t1.`id` = t2.MAXDATE";
                                        
                                            
                                            } else{
                                                
                                            $result1 = "SELECT * FROM (SELECT w.`id`, w.`row_id`, w.`designation`, w.`consolidated_or_not`, w.`pf`, w.`esi`, w.`inc_present_ctc`, w.`gross`, w.`tot_ded`, w.`net_sal`, w.`stage_no`, w.`created_by`, w.`from_dt`, w.`created_on`, w.`promo_new_emp_id`, w.`employee_name`, w.`status_action`, x.`lname`, z.`dept_name`, v.`fullname` FROM `hr_assignment_promotion_archive_new` w, `hr_location` x, `hr_department` z, `hr_employee_service_register` y, `mstr_emp` v WHERE z.`id` = w.`department` AND x.`id` = w.`location` AND y.`addnl_lst_wrking_dt`='0000-00-00' AND w.`row_id` = y.`id` AND IF(w.`promo_new_emp_id` = 0,v.`id`=w.`employee_name`,v.`mstr_ref_id`=w.`promo_new_emp_id`) AND w.`inc_present_ctc`<>'0') t1 INNER JOIN (SELECT `row_id`, MAX(`id`) AS MAXDATE FROM `hr_assignment_promotion_archive_new` WHERE `status`='1' AND (`status_action` <> '6' OR `status_action` <> '') GROUP BY `row_id`) t2 ON t1.`row_id` = t2.`row_id` AND t1.`id` = t2.MAXDATE";

                                                //$result1 = "SELECT * FROM (SELECT w.*, x.`lname`, z.`dept_name`, v.`fullname` FROM `hr_assignment_promotion_archive_new` w, `hr_location` x, `hr_department` z, `hr_employee_service_register` y, `mstr_emp` v WHERE z.`id` = w.`department` AND x.`id` = w.`location` AND y.`addnl_lst_wrking_dt`='0000-00-00' AND w.`row_id` = y.`id` AND IF(w.`promo_new_emp_id` = 0,v.`id`=w.`employee_name`,v.`mstr_ref_id`=w.`promo_new_emp_id`)) t1 INNER JOIN (SELECT `row_id`, MAX(`id`) AS MAXDATE FROM `hr_assignment_promotion_archive_new` WHERE `status`='1' AND (`status_action` <> '6' OR `status_action` <> '') GROUP BY `row_id`) t2 ON t1.`row_id` = t2.`row_id` AND t1.`id` = t2.MAXDATE";
                                            
                                           } ?>
                                         <tbody>
                                             
                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                                <div id="rows_count"></div>
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!--panel panel-default-->
                   </div>                          
                   <!--col-lg-12 col-md-12 --> 
                </div>
            </section>     
        </div>

            <?php require_once('../new_footer.php'); ?>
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

        function load_data(current, start){ 
                var limit = $('#maxRows').val();
                               
                $('#pro_id td, #pro_id th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
                 
                <?php if(isset($_GET['apprv'])){?>
                var pgNm = "PTI Apprv"; 
                <?php } else{?>
                 var pgNm = "PTI";   
                <?php }?>
                
                if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
                    var query = "<?php echo $result1;?>";
                
                // Search panel section..............
                var fdt = $('#id_0').val();
                var tdt = $('#id_1').val();
                var emp_name = $('#emp_name').val();
                var dept = $('#dept').val();
                var position = $('#position').val();
                var consol = $('#consolidated').val();
                var location = $('#location').val();
                var pf = $('#pf').val();
                var esi = $('#esi').val();
                var status = $('#status').val();
                
               if(fdt!='' && tdt!=''){
                   query += " AND t1.`from_dt` BETWEEN '"+fdt+"' AND '"+tdt+"'";
               } else if(fdt!=''){
                  query += " AND t1.`from_dt` = '"+fdt+"'";
               } else if(tdt!=''){
                  query += " AND t1.`from_dt` = '"+tdt+"'";
               }
                if(emp_name!=''){
                  query += " AND t1.`fullname`='"+emp_name+"'";
               } 
               if(dept!=''){
                query += " AND t1.`dept_name` LIKE '%"+dept+"%'";
               }
               if(position!=''){
                  query += " AND t1.`designation` LIKE '%"+position+"%'";
               }
               if(location!=''){
                query += " AND t1.`lname` LIKE '%"+location+"%'";
               }
               if(consol=='No'){
                  query += " AND t1.`consolidated_or_not` IN ('No', 'n/a')";
               }else if(consol=='Yes'){
                   query += " AND t1.`consolidated_or_not` IN ('Yes')";
               }
               if(status!=''){
                  query += " AND t1.`status_action`='"+status+"'";
               }
               if(pf=='No'){
                  query += " AND t1.`pf` IN ('No', 'n/a')";
               }else if(pf=='Yes'){
                   query += " AND t1.`pf` IN ('Yes')";
               }
               if(esi=='No'){
                  query += " AND t1.`esi` IN ('No', 'n/a')";
               }else if(esi=='Yes'){
                   query += " AND t1.`esi` IN ('Yes')";
               }

               var ascsortfield, ascsortfield, sortby, field = '';
               ascsortfield = $(".asc").attr('id');
               descsortfield = $(".desc").attr('id');
               
               if(ascsortfield){
                sortby = " ASC";
                field = ascsortfield;
               } else if(descsortfield){
                sortby =  " DESC";
                field = descsortfield;
               } else{
                sortby = " ORDER BY t1.`id` ASC";
               }

               if(field=='emp_nm'){
                  query += " ORDER BY t1.`fullname`";
               } 
               if(field=='dept'){
                query += " ORDER BY t1.`dept_name`";
               }
               if(field=='position'){
                  query += " ORDER BY t1.`designation`";
               }
               if(field=='loc'){
                query += " ORDER BY t1.`lname`";
               }
               if(field=='consol'){
                  query += " ORDER BY t1.`consolidated_or_not`";
               }
               if(field=='status'){
                  query += " ORDER BY t1.`status_action`";
               }
               if(field=='pf'){
                  query += " ORDER BY t1.`pf`";
               }if(field=='esi'){
                   query += " ORDER BY t1.`esi`";
               }
               if(field=='ctc'){
                  query += " ORDER BY t1.`inc_present_ctc`";
               }if(field=='gross'){
                   query += " ORDER BY t1.`gross`"; 

               }if(field=='deduction'){
                query += " ORDER BY t1.`tot_ded`";
               }
               if(field=='net'){
                  query += " ORDER BY t1.`net_sal`";
               }
               if(field=='pend_with'){
                  query += " ORDER BY t1.`stage_no`";
               }
               if(field=='app_frm'){
                  query += " ORDER BY t1.`from_dt`";
               }if(field=='last_update'){
                   query += " ORDER BY t1.`created_on`";
               }
               
               query += sortby;
               
                
                $.ajax({
                    url:"get_table_data.php",
                    method:"POST",                   
                    data:{query:query,page:current,limit:limit,pageName:pgNm,start:start},                    
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                  
                    success:function(data)
                    {
                        var obj = jQuery.parseJSON(data);
                        //var obj = JSON.stringify(data);
                        //console.log(obj['tbl']);
                        $('tbody').html(obj['tbl']);
                        $('#rows_count').html(obj['pgHtml']);
                    }
                })
            }
            
            function navPage(current){
              $('li.page-item').removeClass('active');
              
              $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current);
         }        
        
        $(document).ready(function(){
            load_data(); 
            $('#pro_id th').addClass('sorting');            

        });  

        $('#pro_id th').on("click", function(){                 
                if ($(this).hasClass("desc")){
                   $('#pro_id th').removeClass('desc');
                   $('#pro_id th').removeClass('asc');
                    $(this).addClass('asc');
                    
                } else{
                    $('#pro_id th').removeClass('desc');
                    $('#pro_id th').removeClass('asc');
                    $(this).addClass('desc');

                   
                }
                load_data(); 
            });      
        </script>
