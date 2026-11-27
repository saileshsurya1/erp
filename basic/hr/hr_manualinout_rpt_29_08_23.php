<?php 
   require_once('../auth.php');
   require_once('../config.php');
   error_reporting(E_ERROR | E_PARSE);
   ?>

<?php require_once('../new_header.php');?>
<title>Manual Punching Report</title>
      <!--CDN for dynamic download report-->
      <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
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

    #listing_tableID th.actv,
    #listing_tableID td.actv {
        display: table-cell;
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

 
        <?php function ftchname($con,$id){
                 $ftchname = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$id'");
                 $ftchnamers = mysqli_fetch_object($ftchname);

                 return $ftchnamers->fullname;
               }
         ?>
  

    
         <div id="page-wrapper">
            <section class="top-sec animatePageIn" id="pageContent">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                     <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                              <!--<ul class="nav nav-tabs">
                                 <li class="active"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true">Request</a></li>
                                 <li class=""><a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false">Revise</a></li>
                                 <li class=""><a href="#tab-info-3" data-toggle="tab" aria-expanded="false">Approval</a></li>
                                 <li class=""><a href="#tab-info-4" data-toggle="tab" aria-expanded="false">Price list</a></li>
                                 </ul>-->
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <h5 class="fw-bolder m-0 pt-1 text-center">Manual Puncher's Report</h5>
                              <marquee>
                                 <p class="mb-0 text-danger">Manual Puncher's Report</p>
                              </marquee>
                           </div>
                           <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                              <div class="list_icon text-right mr-1">
                                 <a href="download_manualpunch_pdf.php" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" ><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                  
                                   <!--Download Excel with all field-->
                                 <a href="download_manualpunch_allexcl.php" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                  <!--Download Excel-->
                                 <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" id="exceldwnld"></i></a>
                                 <!--<a href="new_form.php" class="btn btn-primary btn-xs fw-bolder">Form page</a>-->
                                 <!-- <a href="new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>-->
                              </div>
                           </div>
                        </div>
                        <div class="panel-body p-0">
                           <div class="tab-content">
                              <div class="tab-pane fade active in" id="listing_reqtab">
                                 <div class="panel-heading">
                                    <div class="row">
                                      
                                         <div class="form-row">
                                             <form action="hr_manualinout_rpt.php" method="post">
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <!-- <label for="pname">Form Date</label> -->
                                                   <div class="input-group">
                                                      <input type="text" name="fdt" class="form-control" id="id_0" value="" placeholder="From Date">
                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <!-- <label for="pname">To Date</label> -->
                                                   <div class="input-group">
                                                      <input type="text" name="tdt" class="form-control" id="id_1" value="" placeholder="To Date">
                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <!-- <label for="pname">Assigned By</label> -->
                                                   <select name="emp_name" class="form-control selectto">
                                                      <option value="" selected="selected">Select Employee</option>
                                                      <?php $fetchemp = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' "); 
                                                            while($fetchemprs = mysqli_fetch_object($fetchemp))
                                                            { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>" selected="selected"><?php echo $fetchemprs->fullname; ?></option>
                                                            
                                                           <?php } ?>
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <!-- <label for="pname">Assigned To</label> -->
                                                   <select name="dept" class="form-control selectized">
                                                      <option value="" selected="selected">Select Department</option>
                                                       <?php $fetchdept = mysqli_query($con,"SELECT `id`,`dept_name` FROM `hr_department` WHERE `status`='1' "); 
                                                            while($fetchdeptrs = mysqli_fetch_object($fetchdept))
                                                            { ?>
                                                            <option value="<?php echo $fetchdeptrs->id; ?>" ><?php echo $fetchdeptrs->dept_name; ?></option>
                                                            
                                                           <?php } ?>
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <!-- <label for="pname">Assigned To</label> -->
                                                   <select name="dept_head" class="form-control selectized">
                                                      <option value="" selected="selected">Department Head</option>
                                                       <?php $fetchdept_name = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' "); 
                                                            while($fetchdept_namers = mysqli_fetch_object($fetchdept_name))
                                                            { ?>
                                                            <option value="<?php echo $fetchdept_namers->id; ?>" ><?php echo $fetchdept_namers->fullname; ?></option>
                                                            
                                                           <?php } ?>
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <!-- <label for="pname">Assigned To</label> -->
                                                   <select name="stype" class="form-control selectized">
                                                      <option value="" selected="selected">Select Type</option>
                                                      <option value="in" >IN</option>
                                                      <option value="out" >OUT</option>
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                <div class="text-center">
                                                   <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control">
                                                </div>
                                                 
                                             </div>
                                             <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                 <a href="task_list.php" type="button" class="btn btn-info"><span class="glyphicon glyphicon-refresh"></span></a>
                                             </div>
                                             </form>
                                        </div>
                                        <div class="form-row py-2">
                                                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                <div class="num_rows">
                                                   <!--Show Numbers Of Rows -->
                                                   <select class="form-control" name="state" id="maxRows">
                                                      <option value="10">10</option>
                                                      <option value="25">25</option>
                                                      <option value="50">50</option>
                                                      <option value="100">100</option>
                                                      <option value="200">200</option>
                                                      <option value="5000">Show ALL Rows</option>
                                                   </select>
                                                </div>
                                             </div>
                                                <div class="col-lg-7"></div>
                                                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                    <div class="form-group input-group">
                                                       <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                                       <span class="input-group-btn">
                                                       <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                       </button>
                                                       </span>
                                                    </div>
                                                 </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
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
                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                       <thead class="bg-dark">
                                          <tr>
                                             <th class="sorting"style="width: 40px;">SL NO</th>
                                             <th class="text-center sorting">REQUEST DATE</th>
                                             <th class="text-center sorting">NAME</th>
                                             <th class="text-center sorting">DEPT.</th>
                                             <th class="text-center sorting">DEPT. HEAD</th>
                                             <th class="text-center sorting">APPLIED FOR DATE</th>
                                             <th class="text-center sorting">TYPE</th>
                                             <th class="text-center sorting">IN/OUT TIME</th>
                                             <th class="text-center sorting">AGEING</th>
                                             <th class="text-center sorting">STATUS</th>
                                             <th class="text-center sorting">OPERATION</th>
                                           
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                          // Search panel section..............
                                             if((isset($_POST['fdt']) && $_POST['fdt']!='') && (isset($_POST['tdt']) && $_POST['tdt']!='')){
                                                 $fdt = $_POST['fdt'];
                                                 $tdt = $_POST['tdt'];
                                                 $cond1 = "x.pdate BETWEEN '$fdt' AND '$tdt'";
                                                }
                                             else if((isset($_POST['fdt']) && $_POST['fdt']!='')){
                                                 $fdt = $_POST['fdt'];
                                                 $cond1 = "x.pdate = '$fdt'";
                                                 
                                             }
                                             else if((isset($_POST['tdt']) && $_POST['tdt']!='')){
                                                 $tdt = $_POST['fdt'];
                                                 $cond1 = "x.pdate = '$tdt'";
                                             }
                                             else{
                                                 $cond1 = "1=1";
                                                }
                                                
                                             if(isset($_POST['emp_name']) && $_POST['emp_name']!=''){
                                                 $emp_name = $_POST['emp_name'];
                                                 $cond3 = "x.mstr_emp_id='$emp_name'";
                                                }
                                             else{
                                                 $cond3 = "1=1";
                                                }
                                                
                                             if(isset($_POST['dept']) && $_POST['dept']!=''){
                                                 $dept = $_POST['dept'];
                                                 $cond4 = "x.dept='$dept'";
                                                }
                                             else{
                                                 $cond4 = "1=1";
                                                }
                                                
                                             if(isset($_POST['dept_head']) && $_POST['dept_head'] !=''){
                                                 $dept_head = $_POST['dept_head'];
                                                 $cond5 = "a.dept_head='$dept_head'";
                                                }
                                             else
                                                { $cond5 = "2=2"; }
                                                
                                             if(isset($_POST['type']) && $_POST['type']!=''){
                                                 $type = $_POST['type'];
                                                 if($type == 'in'){
                                                     $cond6 = "(x.`in_status`='2')";
                                                 }
                                                 else if($type == 'out'){
                                                     $cond6 = "(x.`out_status`='2')";
                                                 }
                                                 else{
                                                     $cond6 = "x.`in_status`='2' OR x.`out_status`='2'";
                                                 }
                                                   
                                                }
                                             else{
                                                  $cond6 = "x.`in_status`='2' OR x.`out_status`='2'";
                                                }
                                          //Search panel section ends here.......... 
                                             
                                               $res = "SELECT x.*,y.`fullname`, z.`dept_name` FROM `hr_attendance_mstr` x, `mstr_emp` y, `hr_department` z, `hr_employee_service_register` a WHERE x.`mstr_emp_id`= y.`id` AND x.`dept`= z.`id` AND x.`srvc_reg_id`=a.`id` AND ($cond1) AND ($cond3) AND ($cond4) AND ($cond5) AND ($cond6) ORDER BY x.created_on DESC";
                                             
                                              $result = mysqli_query($con,$res);
                                              $k=1;
                                              while($sitedetails =mysqli_fetch_object($result))
                                               {
                                                if($sitedetails->in_status == '2' )
                                                {
                                             ?>   
                                          <tr>
                                             <td><?php echo $k;?></td>
                                             <!-- Request Date -->
                                             <td><?php if($sitedetails->in_status == '2' && $sitedetails->min_entry_time != '0000-00-00 00:00:00'){ $indttime = $sitedetails->min_entry_time; echo $requestdt = date('Y-m-d', strtotime($indttime)); 
                                                }else{ echo '0000-00-00 00:00:00'; } ?></td>
                                               
                                             <!-- Full Name -->
                                             <td><?php echo $sitedetails->fullname; ?></td>
                                             <!-- Department Name -->
                                             <td><?php echo $sitedetails->dept_name; ?></td>
                                             <!-- Department Head Name -->
                                             <td><?php 
                                                $namecl = ftchname($con,$sitedetails->r_authority);
                                                
                                                echo $namecl;?></td>
                                             <!-- Applied for date -->
                                             <td><?php echo $sitedetails->pdate; ?></td>
                                             <!-- Type -->
                                             <td><?php echo 'IN'; ?></td>
                                             <!-- IN/OUT Time -->
                                             <td><?php if($sitedetails->in_status == '2'){ echo $sitedetails->m_in_time; }else if($sitedetails->out_status == '2'){ echo $outtime = date('H:i:s', strtotime($sitedetails->m_out_time)); }?></td>
                                             <!-- Ageing -->
                                             <td><?php //date difference of applied date and final approval date
                                                if((isset($fnlapprdt) && $fnlapprdt != '0000-00-00 00:00:00') && (isset($requestdt) && $requestdt !='0000-00-00' )){
                                                 $fnlapprdtt = date('Y-m-d', strtotime($fnlapprdt));
                                                 $origin = new DateTime($fnlapprdtt);
                                                 $target = new DateTime($requestdt);
                                                 $interval = $origin->diff($target);
                                                 echo $interval->format('%R%a days');
                                                   
                                                // echo $days  = (strtotime($fnlapprdt) - strtotime($requestdt))
                                                }
                                                else
                                                { echo '0 days'; }
                                                ?></td>
                                             <!-- Status -->
                                             <td><?php 
                                                if($sitedetails->in_status == '2'){ 
                                                    if($sitedetails->in_app_status == '0'){ echo 'Pending at '.$namecl; }
                                                    else if($sitedetails->in_app_status == '2'){ echo 'Pending at Babita Singh'; }
                                                    else if($sitedetails->in_app_status == '3'){ echo 'Approved'; }
                                                    else if($sitedetails->in_app_status == '4'){ $nameclrin = ftchname($con,$sitedetails->dept_appr_by_in);
                                                     echo 'Rejected by '.$nameclrin; }
                                                    else if($sitedetails>in_app_status == '5'){ $nameclrin = ftchname($con,$sitedetails->hr_appr_by_in);
                                                     echo 'Rejected by '.$nameclrin; }
                                                   }
                                                  ?>
                                             </td>
                                             <td class="text-center"><a href="viewdetailpunchreport.php?emp_id=<?php echo $sitedetails->mstr_emp_id; ?>&datep=<?php echo $sitedetails->pdate;?>&type=in" style="text-decoration:none;"  ><button class="btn btn-success btn-xs"><b>VIEW</b></button></a></td>
                                          </tr>
                                          <?php 
                                             }
                                             if($sitedetails->out_status == '2'){
                                             
                                             ?>
                                          <tr>
                                             <td><?php if($sitedetails->in_status == '2'){$j= $k+1; echo $j; $k=$j; }else{echo $k;}?></td>
                                             <!-- Request Date -->
                                             <td><?php if($sitedetails->out_status == '2' && $sitedetails->mout_entry_time != '0000-00-00 00:00:00'){ $outdttime = $sitedetails->mout_entry_time; echo $requestdt = date('Y-m-d', strtotime($outdttime)); 
                                                }else{ echo '0000-00-00 00:00:00'; } ?></td>
                                                
                                             <!-- Full Name -->
                                             <td><?php echo $sitedetails->fullname; ?></td>
                                             <!-- Department Name -->
                                             <td><?php echo $sitedetails->dept_name; ?></td>
                                             <!-- Department Head Name -->
                                             <td><?php 
                                                $namecl = ftchname($con,$sitedetails->r_authority);
                                                
                                                echo $namecl;?></td>
                                             <!-- Applied for date -->
                                             <td><?php echo $sitedetails->pdate; ?></td>
                                             <!-- Type -->
                                             <td><?php echo 'OUT'; ?></td>
                                             <!-- IN/OUT Time -->
                                             <td><?php if($sitedetails->out_status == '2'){ echo $outtime = date('H:i:s', strtotime($sitedetails->m_out_time)); }else{ echo '00:00:00'; } ?></td>
                                             <!-- Ageing -->
                                             <td><?php //date difference of applied date and final approval date
                                                if((isset($fnlapprdt) && $fnlapprdt != '0000-00-00 00:00:00') && (isset($requestdt) && $requestdt !='0000-00-00' )){
                                                 $fnlapprdtt = date('Y-m-d', strtotime($fnlapprdt));
                                                 $origin = new DateTime($fnlapprdtt);
                                                 $target = new DateTime($requestdt);
                                                 $interval = $origin->diff($target);
                                                 echo $interval->format('%R%a days');
                                                   
                                                // echo $days  = (strtotime($fnlapprdt) - strtotime($requestdt))
                                                }
                                                else
                                                { echo '0 days';}
                                                ?></td>
                                             <!-- Status -->
                                             <td><?php  if($sitedetails->out_status == '2'){ 
                                                if($sitedetails->out_app_status == '0'){ echo 'Pending at '.$namecl; }
                                                else if($sitedetails->out_app_status == '2'){ echo 'Pending at Babita Singh'; }
                                                else if($sitedetails->out_app_status == '3'){ echo 'Approved'; }
                                                else if($sitedetails->out_app_status == '4'){ $nameclrout = ftchname($con,$sitedetails->dept_appr_by_out);
                                                 echo 'Rejected by '.$nameclrout; }
                                                else if($sitedetails>out_app_status == '5'){ $nameclrout = ftchname($con,$sitedetails->hr_appr_by_out);
                                                 echo 'Rejected by '.$nameclrout; }
                                                } ?>
                                             </td>
                                             <td class="text-center"><a href="viewdetailpunchreport.php?emp_id=<?php echo $sitedetails->mstr_emp_id; ?>&datep=<?php echo $sitedetails->pdate;?>&type=out" style="text-decoration:none;"><button class="btn btn-success btn-xs"><b>VIEW</b></button></a></td>
                                          </tr>
                                          <?php 
                                             }
                                             $k++;
                                             } ?>
                                       </tbody>
                                    </table>
                                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                       <div class="rows_count"></div>
                                    </div>
                                    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                                       <div class='pagination-container'>
                                          <nav>
                                             <ul class="pagination">
                                             <!-- <li class="page-item disabled">
                                                   <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                                                  </li>
                                                  <li class="page-item  active"><a class="page-link" href="#">1</a></li>
                                                  <li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>
                                                  <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                  <li class="page-item"><a class="page-link" href="#">Next</a></li> -->
                                             </ul>
                                             <ul class="pagination1"></ul>
                                          </nav>
                                       </div>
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
      </div>
      <?php require_once('../new_footer.php'); ?>

<script>
    //tooltip mouseover PDF / xsl
     $(function () {
         $('[data-toggle="tooltip"]').tooltip()
      });

   // Table column filter dynamic 
     $(document).ready(function () {
     //GET ALL COLUMN NAMES
     let th = $('#listing_tableID th').map(function () {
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
           $('#listing_tableID td, #listing_tableID th').show();
           $('.table_column_filter .toggles :checkbox').prop('checked', true);
         } else {
           $('#listing_tableID td, #listing_tableID th').hide();
           $('.table_column_filter .toggles :checkbox').prop('checked', false);
         }
         $('#listing_tableID td, #listing_tableID th').toggle(status);
       } else {
         $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
       }
     }
     $form.on('change', toggleColumn);
   });

     $(".table_filtericon").click("on", function(){
       $(".table_column_filter").toggleClass("open");
   });
    
    //Script for dynamic excel download report...
     $('#exceldwnld').click(function(){
         $("#listing_tableID").table2excel({
            filename: "additional_invoice_excel",
            extend: 'csv'
         });
      });
</script>
<script>
function month_found(){
    var year = $('#year').val();
    var year = $('#year').val();
    var year = $('#year').val();
    var year = $('#year').val();
    var year = $('#year').val();
$.ajax({
  url:"<?php echo SITE_URL; ?>/basic/hr/arrear/total_day_ajax.php",
  data:{year : year },
  type:'POST',
  success:function(response) {
      var resp = $.trim(response);
    $("#month").html(resp);
  }
  
});
}
</script>
<?php 
   //======================================================================================
   # Module Name: HR Module
   # Page Name: hr_manualinout_rpt.php
   # About Page: This page is used for manual attendance Reports.
   # Creation By: Sradha Suman Behera
   # Creation Date: 09-03-2023
   # Modification By: Sradha Suman Behera
   # Modification Date: 31-03-2023
   # Linked Page(s): 
   //======================================================================================
   ?>
