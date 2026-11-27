<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once '../new_header.php' ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: HR
   # Page Name: hr_contact_info.php
   # About Page: This page is list page of contact information of employee.
   
   # Creation By: Sradha Suman Behera
   # Creation Date: 2021-11-15 
   
   # Modification By: Sradha Suman Behera
   # Modification Date:2021-12-24 
   
   # Linked Page(s): 
   # Database Tables: hr_mobile_entry
   -->
 
         <!--Page Wrapper start-->
        <div id="page-wrapper">
            <?php 
               $con_session_id = $_SESSION['ERP_SESS_ID'];
               //---------Fetching data from service register with mst_emp ID.
               $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$con_session_id'");
               $res = mysqli_fetch_object($qry);
               $a = $res->mstr_ref_id;
               if($a == 0){
               
               $ftchfrmdata = mysqli_query($con, "SELECT y.department_id, y.hierarchy_level, z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z WHERE x.id=y.emp_name AND y.department_id = z.id AND x.id='$con_session_id'");
                 
               } else {
               $ftchfrmdata = mysqli_query($con, "SELECT y.department_id, y.hierarchy_level, z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z WHERE x.mstr_ref_id=y.ref_id AND y.department_id = z.id AND y.ref_id='$a'");
               }
               
               //query to fetch master data
                    $mstrdata = mysqli_fetch_object($ftchfrmdata);
                    $dept_id = $mstrdata->department_id; 
                    $dept_name = $mstrdata->dept_name; 
                    $h_level = $mstrdata->hierarchy_level; 
                                                 
                    ?>
            <section class="top-sec">
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <h4 class="alert-success p-3"> <?php //$id = $_SESSION['ERP_SESS_ID'];
                     if($dept_id == '11'){echo 'Contact Information(Email)';}else{echo 'Contact Information(Mobile)';}?></h4>
                  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                  </div>
               </div>
               <!--Panel Row-->
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <!--Panel Default start-->
                     <div class="panel tabbed-panel panel-default">
                        <div class="panel-heading clearfix">
                            <div class="panel-title pull-left">
                                <?php if($dept_id == '11'){?>
                                <span>
                                    <button class="btn btn-success">Add Email Id</button>
                                 </span>
                                 <?php }
                                 else{?>
                                 <span>
                                    <button onClick='javascript:location.href="hr_mobileentry.php"' class="btn btn-success btn-xs fw-bolder">ADD MOBILE NO </button>
                                 </span>
                                 <?php } ?>
                            </div>
                            <div class="pull-right">
                               <?php  if($dept_id == '11'){ ?>    
                                <ul class="nav nav-tabs">
                                      <li class="active"><a href="#email_active" data-toggle="tab">Active</a></li>
                                      <li><a href="#email_inactive" data-toggle="tab">Inactive</a></li>
                                </ul>
                            <?php }else{ ?>
                                <ul class="nav nav-tabs">
                                          <!------------------Section for panel navigation----------->
                                      <li class="active" ><a href="#mob_active" data-toggle="tab" >Active</a></li>
                                      <li ><a href="#mob_inactive" data-toggle="tab">Inactive</a></li>
                                </ul>
                            <?php } ?>
                            </div>
                        </div>
                        <!-- panel heading ends-->

                        <!-- panel body starts-->
                        <div class="panel-body">                                                                  
                           <!-- Tab content -->
                           <div class="tab-content">
                                <?php  if($dept_id == '11'){ ?>   
                                  <!-- Pending Table Panel start--> 
                                  <div class="tab-pane fade in active" id="email_active">
                                     <div class="table-responsive">
                                        <table class="table table-striped" id="emailactive">
                                           <thead>
                                              <tr>
                                                 <th>#</th>
                                                 <th>Email</th>
                                                 <th>Employee Name</th>
                                                 <th>From Date</th>
                                                 <th>To Date</th>
                                                 <th>Actions</th>
                                              </tr>
                                           </thead>
                                           <tbody>
                                              <?php 
                                                 /*     $pndngquery = mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE dept='$dept_id' AND ((in_status='2' AND in_app_status='0') OR ((out_status='2' AND out_app_status='0') AND (in_app_status='1' OR in_app_status='3')))");
                                                              
                                                 $total_results = mysqli_num_rows($pndngquery);
                                                 
                                                 
                                                 
                                                    $i=1;
                                                 
                                                    while($fetchpndngtab=mysqli_fetch_object($pndngquery))
                                                 
                                                     {*/
                                                                   
                                                    ?>
                                              <tr>
                                                 <td></td>
                                                 <td></td>
                                                 <td></td>
                                                 <td></td>
                                                 <td></td>
                                                 <td >
                                                 </td>
                                              </tr>
                                              <?php // $i++; } ?>
                                              <?php /* Error Message For Record Not Found.
                                                 if(isset($Error_message2))
                                                 
                                                   {
                                                 
                                                 echo "<tr align='center'> $Error_message2 </tr>";
                                                 
                                                   }
                                                 */
                                                 ?>
                                           </tbody>
                                        </table>
                                     </div>
                                  </div>
                                  <!-- Ending of Pending Table Panel -->

                                  <!-- Complete Table Panel start-->
                                  <div class="tab-pane fade" id="email_inactive">
                                     <div class="table-responsive">
                                        <table class="table table-striped" id="emailinactive">
                                           <thead>
                                              <tr>
                                                 <th>#</th>
                                                 <th>Email</th>
                                                 <th>Employee Name</th>
                                                 <th>From Date</th>
                                                 <th>To Date</th>
                                                 <th>Actions</th>
                                              </tr>
                                           </thead>
                                           <tbody>
                                              <?php 
                                                 /*     $compquery = mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE dept='$dept_id' AND (in_app_status IN (2,3,4,5) OR out_app_status IN (2,3,4,5))");
                                                 
                                                 //---------------------------------------------
                                                    
                                                        
                                                 $i=1;
                                                     while($fetchcomtab=mysqli_fetch_object($compquery))
                                                 
                                                        {
                                                                     if(in_array($fetchcomtab->in_app_status, array('2','3','4','5')))
                                                                     {
                                                 */
                                                 ?>
                                              <tr>
                                                 <td></td>
                                                 <td></td>
                                                 <td></td>
                                                 <td></td>
                                                 <td></td>
                                                 <td >
                                                 </td>
                                              </tr>
                                              <?php //$i++; } ?>
                                           </tbody>
                                        </table>
                                     </div>
                                  </div>
                                  <!-- Ending of Complete Table Panel -->
                                <?php }else{?>

                                    <!-- Pending Table Panel start--> 
                                  <div class="tab-pane fade in active" id="mob_active">
                                     <!-- Pending Table_responsive-->
                                     <div class="table-responsive">
                                         <div class="row">
                                             <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 my-1">
                                                <form name='search' method='get'>
                                        
                                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                      <select name='colname' class="form-control" id="cltrackselect">
                                                        <option value="">--Select--</option>
                                                        <option value="x.mob_no">Mob No.</option>
                                                        <!--<option value="x.srvc_provider_id">Service Provider</option>
                                                           <option value="x.plan">Plan</option>-->
                                                        <option value="y.used_by">Used By</option>
                                                      </select>
                                                    </div>
                                                  </div>
                                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="cltrckfname" style="display:none;">
                                                     <input type='text' name='fname' id="fname"  class="form-control" placeholder='Mobile No' autocomplete='off'>
                                                  </div>
                                                  <!-- Used For Auto Typing Search -->              
                                                  <script type="text/javascript">
                                                     $(document).ready(function () {
                                                     $('#fname2').selectize({
                                                      sortField: 'text'
                                                     });
                                                      });
                                                  </script> 
                                                      <!-- //Used For Auto Typing Search -->
                                                      <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" id="cltrckfnameid" style="display:none;">
                                                        <div class="form-group">
                                                          <select name='fname2' class="form-control" id="fname2">
                                                           <option value="">Select Name</option>
                                                            <?php $ftch = mysqli_query($con,"SELECT id, fullname FROM mstr_emp WHERE status='1'");
                                                                   while($ftchrs = mysqli_fetch_object($ftch)){?>
                                                                <option value="<?php echo $ftchrs->id;?>"><?php echo $ftchrs->fullname;?></option>
                                                                <?php } ?>
                                                          </select>
                                                        </div>
                                                      </div>
                                    
                                                      <div class="col-lg-2 col-md-3 col-sm-3 col-xs-12 mt-1">
                                                         <input name="submitdt" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs"/>
                                                            <?php if(isset($_GET['colname']) || isset($_GET['fname']) || isset($_GET['frmdate']) || isset($_GET['todate']))   { ?>
                                                            <a href='hr_contact_info.php' class="btn btn-primary btn-xs">Refresh</a>
                                                          <?php } ?>

                                                      </div>
                                                   
                                               </form>
                                             </div>

                                             <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 my-1">
                                                <div class="text-right px-2">
                                                   <form method="post" class="form-inline" action="download_mob_detailsreport.php"> 
                                                      <input type="submit" name="mobiledetails_report" value="Download" class="btn btn-warning btn-xs"> 
                                                   </form>
                                                </div>
                                             </div>
                                          </div>

                                        <table class="table table-striped" id="mobactive">
                                           <thead>
                                              <tr>
                                                 <th>#</th>
                                                 <th>MOBILE NO</th>
                                                 <th>SERVICE PROVIDER</th>
                                                 <th>PLAN</th>
                                                 <th>USED BY</th>
                                                 <th>FROM</th>
                                                 <th>TO</th>
                                                 <th>ACTIONS</th>
                                              </tr>
                                           </thead>
                                           <tbody>
                                              <?php // pagination
                                                 $query = mysqli_query($con , "SELECT COUNT(*) as num FROM `hr_mstr_srvcprov` y, `hr_mobile_entry` x LEFT JOIN (SELECT id, mob_id, used_by, assign_dt, recovery_dt, recovery_status FROM hr_mobile_assignrecovry where id IN (SELECT max(id) from hr_mobile_assignrecovry GROUP BY mob_id ORDER BY mob_id)) as z ON x.id = z.mob_id WHERE x.`srvc_provider_id`=y.`id` AND x.`status`='1'");
                                                 $pages = mysqli_fetch_array($query);
                                                 $pages = $pages['num'];
                                                 
                                                 $limit = 10;
                                                 
                                                 
                                                 
                                                 if (isset($_GET['page']))
                                                 
                                                 {
                                                 
                                                 $page = $_GET['page'];
                                                 
                                                 } else {
                                                 
                                                 $page = 1;
                                                 
                                                 }
                                                 
                                                 if($page) 
                                                 
                                                      $start = ($page - 1) * $limit;
                                                 
                                                  else
                                                 
                                                      $start = 1;
                                                 
                                                  if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
                                                 
                                                  $prev = $page - 1;                          // Previous page is page - 1
                                                 
                                                 
                                                 
                                                 $first_number = $prev+1;                    // Mid Portion 
                                                 
                                                 $showing_limit = $first_number+2;           // Pagination
                                                 
                                                 
                                                 
                                                  $next = $showing_limit + 1;                   // Next page is page + 1
                                                 
                                                 
                                                 
                                                  $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
                                                 
                                                  $last_number = $lastpage-2;
                                                 
                                                 
                                                 
                                                  $pagination = "";
                                                 
                                                 
                                                 
                                                  if($lastpage > 1)
                                                 
                                                  {   
                                                 
                                                    $pagination .= "<div class=\"pagination\">";
                                                 
                                                 // Previous button
                                                 
                                                    if ($page > 1) 
                                                 
                                                 {
                                                 
                                                 $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                                                 
                                                 $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
                                                 
                                                 }
                                                 
                                                    else
                                                 
                                                 {
                                                    $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
                                                 
                                                    $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 

                                                 }
                                                 
                                                 if ($page > $last_number)
                                                 
                                                     {
                                                 
                                                      for($i = $last_number; $i <= $last_number+2; $i++)

                                                        {
                                                    
                                                            $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                                 
                                                     }
                                                 
                                                        }
                                                 
                                                 else
                                                 
                                                  {
                                                 
                                                         for($i = $first_number; $i <= $showing_limit; $i++)
                                                 
                                                           
                                                 
                                                            {
                                                 
                                                               $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                                 
                                                     }
                                                 
                                                  }
                                                    // Next button
                                                 
                                                    if ($page < $last_number)
                                                 
                                                     {
                                                 
                                                    $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
                                                 
                                                    $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
                                                 
                                                     }
                                                 
                                                      else
                                                   {
                                                 
                                                        $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                                                 
                                                    $pagination.= "<span class=\"disabled\">Last »|</span>";
                                                 
                                                   }
                                                 
                                                  $pagination.= "</div>\n";       
                                                 
                                                  } 
                                                 if(isset($_GET['submitdt'])) // For Search 
                                                      {  if(isset($_GET['colname'])) { $select = mysqli_real_escape_string($con,$_GET['colname']); } // Prevent SQL-Injection                   
                                                                if(isset($_GET['fname'])) { $field_name  = mysqli_real_escape_string($con,$_GET['fname']); } // Prevent SQL-Injection           
                                                                if(isset($_GET['fname2'])) { $field_name2  = mysqli_real_escape_string($con,$_GET['fname2']); } // Prevent SQL-Injection    
                                                                //if(isset($_GET['fname3'])) { $field_name3  = mysqli_real_escape_string($con,$_GET['fname3']); } // Prevent SQL-Injection      
                                                                //if(isset($_GET['frmdate'])) { $frmdate   = $_GET['frmdate']; }                    
                                                                //if(isset($_GET['todate'])) { $todate   = $_GET['todate']; }   
                                                                $whr="";                    
                                                                if(isset($select) && $select!= "" && isset($field_name) && $field_name!= ""){$whr .= "AND $select='$field_name' ";}
                                                                if(isset($select) && $select!= "" && isset($field_name2) && $field_name2!= ""){$whr .= "$select='$field_name2' ";}
                                                                 //if(isset($select) && $select!= "" && isset($field_name3) && $field_name3!= ""){$whr .= "AND $select='$field_name3' ";}
                                                                //if(isset($frmdate) && $frmdate!= "" && isset($todate) && $todate!= ""){$whr .= "AND x.`created_on` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                                                                //}
                                                       if(isset($select) && $select!= "" && isset($field_name2) && $field_name2!= "")
                                                       {
                                                           $result = mysqli_query($con,"SELECT x.id,x.mob_no,x.plan, y.used_by, y.assign_dt, y.recovery_dt, y.recovery_status,z.srvc_provider FROM hr_mobile_entry x, hr_mobile_assignrecovry y, hr_mstr_srvcprov z where  x.srvc_provider_id=z.id AND x.id=y.mob_id AND ".$whr);
                                                           /*echo 'SELECT x.mob_no,x.plan,y.id, y.used_by, y.assign_dt, y.recovery_dt, y.recovery_status,z.srvc_provider FROM hr_mobile_entry x, hr_mobile_assignrecovry y, hr_mstr_srvcprov z where y.used_by='84' AND y.id IN (SELECT max(id) from hr_mobile_assignrecovry GROUP BY mob_id ORDER BY mob_id)';*/
                                                       }
                                                       else{
                                                           $result = mysqli_query($con,"SELECT x.id,x.mob_no, x.plan, y.srvc_provider,z.used_by,z.assign_dt, z.recovery_dt, z.recovery_status FROM `hr_mstr_srvcprov` y, `hr_mobile_entry` x LEFT JOIN (SELECT id, mob_id, used_by, assign_dt, recovery_dt, recovery_status FROM hr_mobile_assignrecovry where id IN (SELECT max(id) from hr_mobile_assignrecovry GROUP BY mob_id ORDER BY mob_id)) as z ON x.id = z.mob_id WHERE x.`srvc_provider_id`=y.`id` AND x.`status`='1'".$whr." order by z.id ");
                                                           //echo "SELECT x.id,x.mob_no, x.plan, y.srvc_provider,z.used_by,z.assign_dt, z.recovery_dt, z.recovery_status FROM `hr_mstr_srvcprov` y, `hr_mobile_entry` x LEFT JOIN (SELECT id, mob_id, used_by, assign_dt, recovery_dt, recovery_status FROM hr_mobile_assignrecovry where id IN (SELECT max(id) from hr_mobile_assignrecovry GROUP BY mob_id ORDER BY mob_id)) as z ON x.id = z.mob_id WHERE x.`srvc_provider_id`=y.`id` AND x.`status`='1'".$whr." order by z.id ";
                                                       }
                                                     
                                                            }else // For Normal               
                                                                {   $result = mysqli_query($con,"SELECT x.id,x.mob_no, x.plan, y.srvc_provider,z.used_by,z.assign_dt, z.recovery_dt, z.recovery_status FROM `hr_mstr_srvcprov` y, `hr_mobile_entry` x LEFT JOIN (SELECT id, mob_id, used_by, assign_dt, recovery_dt, recovery_status FROM hr_mobile_assignrecovry where id IN (SELECT max(id) from hr_mobile_assignrecovry GROUP BY mob_id ORDER BY mob_id)) as z ON x.id = z.mob_id WHERE x.`srvc_provider_id`=y.`id` AND x.`status`='1' order by z.id DESC limit $start,$limit");
                                                                } 
                                                                $total_results = mysqli_num_rows($result);                          
                                                                if($total_results == 0) // Set For Record Not Found                         
                                                                {   $Error_message="NO RECORDS FOUND.";                     }           
                                                                $i=$start;                  
                                                                while($ftchmobdetailsrs=mysqli_fetch_object($result))                       {
                                                 
                                                       /* $ftchmobdetails = mysqli_query($con,"SELECT x.id,x.mob_no, x.plan, y.srvc_provider,z.used_by,z.assign_dt, z.recovery_dt, z.recovery_status FROM `hr_mstr_srvcprov` y, `hr_mobile_entry` x LEFT JOIN (SELECT id, mob_id, used_by, assign_dt, recovery_dt, recovery_status FROM hr_mobile_assignrecovry where id IN (SELECT max(id) from hr_mobile_assignrecovry GROUP BY mob_id ORDER BY mob_id)) as z ON x.id = z.mob_id WHERE x.`srvc_provider_id`=y.`id` AND x.`status`='1' order by z.id DESC");
                                                  //echo mysqli_error($con);
                                                            $i=1;
                                                 
                                                        while($ftchmobdetailsrs=mysqli_fetch_object($ftchmobdetails))
                                                 
                                                            {*/
                                                                   
                                                                          ?>
                                              <tr>
                                                 <td><?php echo $i;?></td>
                                                 <td><?php echo $ftchmobdetailsrs->mob_no; ?></td>
                                                 <td><?php echo $ftchmobdetailsrs->srvc_provider; ?></td>
                                                 <td><?php echo $ftchmobdetailsrs->plan; ?></td>
                                                 <?php $ftchname = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$ftchmobdetailsrs->used_by'");
                                                    $ftchnamers = mysqli_fetch_object($ftchname);
                                                    $ftchnamerow = mysqli_fetch_row($ftchname);?>
                                                 <td><?php if($ftchmobdetailsrs->used_by){echo $ftchnamers->fullname; }else{ echo 'Not Assigned';}?></td>
                                                 <td><?php if($ftchmobdetailsrs->assign_dt){echo $ftchmobdetailsrs->assign_dt; }else{ echo 'Not Assigned';}?></td>
                                                 <td><?php if($ftchmobdetailsrs->recovery_dt){echo $ftchmobdetailsrs->recovery_dt; }else{ echo 'Not Assigned';}?></td>
                                                 <td>
                                                    <a href="hr_view_mobile_info.php?id=<?php echo $ftchmobdetailsrs->id; ?>&mob_no=<?php echo $ftchmobdetailsrs->mob_no; ?>$used_by=<?php echo $ftchmobdetailsrs->used_by; ?>" class="btn btn-primary fw-bolder mb-1">View</a>
                                                    <?php 
                                                       if($ftchmobdetailsrs->recovery_status == NULL){?>
                                                    <button class="btn btn-success mb-1 assign<?php echo $i;?>" data-toggle="modal" data-pg-id="assign1" data-mob-id="<?php echo $ftchmobdetailsrs->id; ?>" data-mob-no="<?php echo $ftchmobdetailsrs->mob_no; ?>" data-target="assign_modal">Assign</button>
                                                    <?php } 
                                                       else if($ftchmobdetailsrs->recovery_status == '1'){?>
                                                    <button class="btn btn-danger mb-1 recover<?php echo $i;?>" data-toggle="modal"  data-mob-id="<?php echo $ftchmobdetailsrs->id; ?>" data-mob-no="<?php echo $ftchmobdetailsrs->mob_no; ?>" data-used-by="<?php echo $ftchmobdetailsrs->used_by; ?>" data-target="recover_modal">Recover</button>
                                                    <?php }else if($ftchmobdetailsrs->recovery_status == '2'){?>
                                                    <button class="btn btn-warning mb mb-1 assign<?php echo $i;?>" data-toggle="modal"  data-mob-id="<?php echo $ftchmobdetailsrs->id; ?>" data-mob-no="<?php echo $ftchmobdetailsrs->mob_no; ?>"  data-target="assign_modal">Re-assign</button>
                                                    <?php }
                                                       ?>
                                                    <button class="btn btn-info mb-1 update<?php echo $i;?>" data-toggle="modal" data-mob-id="<?php echo $ftchmobdetailsrs->id; ?>" data-mob-no="<?php echo $ftchmobdetailsrs->mob_no; ?>" data-target="update_modal">Update</button>
                                                 </td>
                                              </tr>
                                              <script>//Code for date time picker in Assign Form. 
                                                 $(function () {
                                                  $('#assigndate<?php echo $i;?>').datetimepicker({
                                                    format:'YYYY-MM-DD',
                                                     
                                                  });
                                                 });
                                              </script>
                                              <script>//Code for date time picker in Recovery Form. 
                                                 $(function () {
                                                  $('.returndate<?php echo $i;?>').datetimepicker({
                                                    format:'YYYY-MM-DD',
                                                  });
                                                 });
                                              </script>
                                              <script>//Code for date time picker in Re-assign Form. 
                                                 $(function () {
                                                  $('#reassigndate<?php echo $i;?>').datetimepicker({
                                                    format:'YYYY-MM-DD',
                                                  });
                                                 });
                                              </script>
                                              <script>//Code for date time picker in Update Form. 
                                                 $(function () {
                                                  $('#passigndt<?php echo $i;?>').datetimepicker({
                                                    format:'YYYY-MM-DD',
                                                  });
                                                 });
                                              </script>
                                              <!-----------calling modal through jquery and ajax(Assign & Re-assign Modal)------------>
                                              <script>
                                                 $(document).ready(function(){
                                                 $('.assign<?php echo $i;?>').on('click',function () {
                                                     
                                                 
                                                 var mob_id = $(this).attr('data-mob-id');
                                                 var mob_no = $(this).attr('data-mob-no');
                                                    
                                                 
                                                 $('#assign_modal<?php echo $i;?>').modal('show');
                                                 /*$('.pageid').html(ids);*/
                                                 $('.mobid').val(mob_id);
                                                 $('.mobno').val(mob_no);
                                                  });
                                                     });
                                              </script>
                                              <!-------calling modal through jquery and ajax(Assign & Re-assign Modal)------------------>
                                              <!--------- Modal for Assign & Re-assign Mobile No. ----->
                                              <div class="modal fade assign_mod" id="assign_modal<?php echo $i;?>"  role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-backdrop="false" style="width: auto !important;">
                                                 <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                       <!--------- Modal Head. ----->
                                                       <div class="modal-header" style="background-color:#2e5f77;">
                                                          <div class="row">
                                                             <div class="col-lg-12">
                                                                <a class="navbar-brand" href="<?php echo SITE_URL; ?>/basic/index.php" style="color: #fff;">ERP [Suryam]</a>
                                                                <!-- <button type="button" class="btn btn-primary btn-square-md mt-auto" data-dismiss="modal" aria-label="Minimize" id="minimize">
                                                                   <span aria-hidden="true" style="margin-bottom:5px;">&minus;</span>
                                                                   </button>
                                                                               <button type="button" class="btn btn-primary btn-square-md mt-auto" data-dismiss="modal" aria-label="Close" >
                                                                   <span aria-hidden="true" style="margin-bottom:5px;">&#128470;</span>
                                                                   </button>-->
                                                                <button type="button" class="btn btn-danger btn-square-md mt-auto" data-dismiss="modal" aria-label="Close" style="float:right;">
                                                                <span aria-hidden="true" style="margin-bottom:5px;">&times;</span>
                                                                </button>
                                                             </div>
                                                          </div>
                                                       </div>
                                                       <!--------- Modal Head. ----->
                                                       <!--------- Modal Body. ----->
                                                       <div class="modal-body" >
                                                          <div class="container-fluid" >
                                                             <div class="row">
                                                                <p><span style="font-size:20px;"><?php if($ftchmobdetailsrs->recovery_status == NULL){echo 'Assign';}else if($ftchmobdetailsrs->recovery_status == '2'){echo 'Re-assign';}?>&nbsp;Mobile Number</span></p>
                                                                <hr>
                                                             </div>
                                                             <?php if($ftchmobdetailsrs->recovery_status == NULL){?>
                                                             <!----------- Assign Form -------->
                                                             <form action="hr_contact_info.php" name="assignform" method="post">
                                                                <div class="row">
                                                                   <div class="col-lg-12" >
                                                                      <div class="col-sm-5" >
                                                                         <div class="form-group"> 
                                                                            <label for="mob_no">Mobile No</label>
                                                                            <input type="text" name="mob_no" id="mob_no<?php echo $i;?>"  class="form-control mobno" value="" placeholder="Mobile No" readonly>
                                                                            <input type="hidden" style="width:350px;" class="form-control mobid" name="mob_id">
                                                                         </div>
                                                                      </div>
                                                                      <!-- Used For Auto Typing Search -->              
                                                                      <script type="text/javascript">
                                                                         $(document).ready(function () {
                                                                            $('#assignperson<?php echo $i;?>').selectize({
                                                                               sortField: 'text'
                                                                            });
                                                                           });
                                                                      </script> 
                                                                      <!-- //Used For Auto Typing Search -->    
                                                                      <div class="col-sm-6" >
                                                                         <div class="form-group">
                                                                            <label for="assign_to">Assign To</label>
                                                                            <select name="assign_to" id="assignperson<?php echo $i;?>" class="form-control">
                                                                               <?php/*
                                                                                  if(isset($_GET['id'])) { // Only for Update Purpose
                                                                                  
                                                                                   $enameqry=mysqli_query($con,"SELECT x.fullname,y.emp FROM `mstr_emp` x, `fin_fnf` y WHERE x.`id`= y.`emp` AND x.`status`='1' AND y.`id`=".$_GET['id']." AND x.`id`!= ".$_SESSION['ERP_SESS_ID']);
                                                                                  
                                                                                   $getename = mysqli_fetch_object($enameqry);
                                                                                  
                                                                                    echo '<option value="'. $getename->id . '">' . $getename->fullname .'</option>';
                                                                                    }*/
                                                                                  ?>
                                                                               <option value=''>Type to Select Name</option>
                                                                               <?php
                                                                                  $data_ftch = mysqli_query($con,"SELECT id,ref_id,emp_name FROM hr_employee_service_register WHERE status='1'");
                                                                                   while($data_ftch_rs = mysqli_fetch_object($data_ftch))
                                                                                   {
                                                                                       if($data_ftch_rs->ref_id == 0)
                                                                                       {
                                                                                           $data_ftch1 = mysqli_query($con,"SELECT x.id, x.fullname FROM mstr_emp x, hr_employee_service_register y WHERE y.emp_name=x.id AND y.emp_name='$data_ftch_rs->emp_name' order by x.fullname ASC");
                                                                                          
                                                                                       }
                                                                                       else{
                                                                                          $data_ftch1 = mysqli_query($con,"SELECT x.id, x.fullname FROM mstr_emp x, hr_employee_service_register y WHERE y.ref_id=x.mstr_ref_id  AND y.ref_id='$data_ftch_rs->ref_id' order by x.fullname ASC"); 
                                                                                           
                                                                                           
                                                                                       }
                                                                                  
                                                                                          $getqry = mysqli_fetch_object($data_ftch1);
                                                                                          echo '<option value="'. $getqry->id . '">' . $getqry->fullname .'</option>';
                                                                                       }
                                                                                  ?>
                                                                            </select>
                                                                         </div>
                                                                      </div>
                                                                   </div>
                                                                   <div class="col-lg-12">
                                                                      <div class="col-sm-4">
                                                                         <div class="form-group">
                                                                            <label for="assign_date">Form Date</label>
                                                                            <div class='input-group' id='assigndate<?php echo $i;?>'>   
                                                                               <input type="text" name="assign_date" id="dateforassign<?php echo $i;?>"  class="form-control assign_dt" value="" placeholder="manual">
                                                                               <span class="input-group-addon">
                                                                               <span class="glyphicon glyphicon-calendar"></span>
                                                                               </span>
                                                                            </div>
                                                                         </div>
                                                                      </div>
                                                                   </div>
                                                                   <div class="col-lg-12">
                                                                      <div class="col-sm-9">
                                                                      </div>
                                                                      <div class="col-sm-1">
                                                                         <div class="form-group">
                                                                            <label for="assign_button"></label>
                                                                            <input type="submit" name="subassign" id="addassign" value="Assign" class="btn btn-primary"> 
                                                                         </div>
                                                                      </div>
                                                                      <div class="col-sm-2">
                                                                      </div>
                                                                   </div>
                                                                   <!--col-12 for form ends here--->
                                                                </div>
                                                                <!--div row for form ends here--->
                                                             </form>
                                                             <!----------- End of Assign Form------->
                                                             <?php } else if($ftchmobdetailsrs->recovery_status == '2'){?>
                                                             <!----------- Re-Assign Form -------->
                                                             <form action="hr_contact_info.php" name="reassignform" method="post">
                                                                <div class="row">
                                                                   <div class="col-lg-12" >
                                                                      <div class="col-sm-5" >
                                                                         <div class="form-group"> 
                                                                            <label for="mob_no">Mobile No</label>
                                                                            <input type="text" name="mob_no3" id="ramob_no<?php echo $i;?>"  class="form-control mobno" value="" placeholder="Mobile No" readonly>
                                                                            <input type="hidden" style="width:350px;" class="form-control mobid" name="mobid3">
                                                                         </div>
                                                                      </div>
                                                                      <!-- Used For Auto Typing Search -->              
                                                                      <script type="text/javascript">
                                                                         $(document).ready(function () {
                                                                            $('#reassignname<?php echo $i;?>').selectize({
                                                                               sortField: 'text'
                                                                            });
                                                                           });
                                                                      </script> 
                                                                      <!-- //Used For Auto Typing Search -->    
                                                                      <div class="col-sm-6" >
                                                                         <div class="form-group">
                                                                            <label for="assign_to">Assign To</label>
                                                                            <select name="reassign_to" id="reassignname<?php echo $i;?>" class="form-control">
                                                                               <!--<?php
                                                                                  /*  if(isset($_GET['id'])) { // Only for Update Purpose
                                                                                  
                                                                                     $enameqry=mysqli_query($con,"SELECT x.fullname,y.emp FROM `mstr_emp` x, `fin_fnf` y WHERE x.`id`= y.`emp` AND x.`status`='1' AND y.`id`=".$_GET['id']." AND x.`id`!= ".$_SESSION['ERP_SESS_ID']);
                                                                                  
                                                                                     $getename = mysqli_fetch_object($enameqry);
                                                                                  
                                                                                      echo '<option value="'. $getename->id . '">' . $getename->fullname .'</option>';
                                                                                      }*/
                                                                                  ?>-->
                                                                               <option value=''>Type to Select Name</option>
                                                                               <?php
                                                                                  $data_ftch = mysqli_query($con,"SELECT id,ref_id,emp_name FROM hr_employee_service_register WHERE status='1'");
                                                                                   while($data_ftch_rs = mysqli_fetch_object($data_ftch))
                                                                                   {
                                                                                       if($data_ftch_rs->ref_id == 0)
                                                                                       {
                                                                                           $data_ftch1 = mysqli_query($con,"SELECT x.id, x.fullname FROM mstr_emp x, hr_employee_service_register y WHERE y.emp_name=x.id AND y.emp_name='$data_ftch_rs->emp_name' order by x.fullname ASC");
                                                                                          
                                                                                       }
                                                                                       else{
                                                                                          $data_ftch1 = mysqli_query($con,"SELECT x.id, x.fullname FROM mstr_emp x, hr_employee_service_register y WHERE y.ref_id=x.mstr_ref_id  AND y.ref_id='$data_ftch_rs->ref_id' order by x.fullname ASC"); 
                                                                                           
                                                                                           
                                                                                       }
                                                                                  
                                                                                          $getqry = mysqli_fetch_object($data_ftch1);
                                                                                          echo '<option value="'. $getqry->id . '">' . $getqry->fullname .'</option>';
                                                                                       }
                                                                                  ?>
                                                                            </select>
                                                                         </div>
                                                                      </div>
                                                                   </div>
                                                                   <div class="col-lg-12">
                                                                      <div class="col-sm-4">
                                                                         <div class="form-group">
                                                                            <label for="assign_date">Form Date</label>
                                                                            <div class='input-group' id='reassigndate<?php echo $i;?>'>   
                                                                               <input type="text" name="reassign_date" id="dateforreassign<?php echo $i;?>"  class="form-control dateforassign" value="" >
                                                                               <span class="input-group-addon">
                                                                               <span class="glyphicon glyphicon-calendar"></span>
                                                                               </span>
                                                                            </div>
                                                                         </div>
                                                                      </div>
                                                                   </div>
                                                                   <div class="col-lg-12">
                                                                      <div class="col-sm-9">
                                                                      </div>
                                                                      <div class="col-sm-1">
                                                                         <div class="form-group">
                                                                            <label for="assign_button"></label>
                                                                            <input type="submit" name="subreassign" id="addreassign<?php echo $i;?>" value="Re-Assign" class="btn btn-primary"> 
                                                                         </div>
                                                                      </div>
                                                                      <div class="col-sm-2">
                                                                      </div>
                                                                   </div>
                                                                   <!--col-12 for form ends here--->
                                                                </div>
                                                                <!--div row for form ends here--->
                                                             </form>
                                                             <!----------- End of Re-Assign Form------->
                                                             <?php }?>
                                                          </div>
                                                       </div>
                                                       <!--------- Modal Body. ----->
                                                       <!--<div class="modal-footer justify-content-center">
                                                          <button type="button" class="btn btn-secondary" >Close</button>
                                                          <button type="button" class="btn btn-primary">Save changes</button>
                                                           
                                                          </div>-->
                                                    </div>
                                                 </div>
                                              </div>
                                              <!--------- Modal for Assign & Re-assign Ends Here. ----->
                                              <!------- calling modal through jquery and ajax(Recover) ----------------->
                                              <script>
                                                 $(document).ready(function(){
                                                 $('.recover<?php echo $i;?>').on('click',function () {
                                                     
                                                 var mobile_id = $(this).attr('data-mob-id');
                                                 var mobile_no = $(this).attr('data-mob-no');
                                                 var used_by = $(this).attr('data-used-by');
                                                    
                                                     //alert(mobile_id);
                                                 
                                                     
                                                 //alert(used_by);
                                                 $('#recover_modal<?php echo $i;?>').modal('show');
                                                 
                                                 $('.mobile_norcvr').val(mobile_no);
                                                 $('.used_byrcvr').val(used_by);
                                                  });
                                                     });
                                              </script>
                                              <!----------- calling modal through jquery and ajax(Recover) ------------------->
                                              <!--------- Modal for Recover Mobile No. ----->
                                              <div class="modal fade recover_mod" id="recover_modal<?php echo $i;?>"  role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-backdrop="false" style="width: auto !important;">
                                                 <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                       <!--------- Modal Head. ----->
                                                       <div class="modal-header" style="background-color:#2e5f77;">
                                                          <div class="row">
                                                             <div class="col-lg-12">
                                                                <a class="navbar-brand" href="<?php echo SITE_URL; ?>/basic/index.php" style="color: #fff;">ERP [Suryam]</a>
                                                                <!-- <button type="button" class="btn btn-primary btn-square-md mt-auto" data-dismiss="modal" aria-label="Minimize" id="minimize">
                                                                   <span aria-hidden="true" style="margin-bottom:5px;">&minus;</span>
                                                                   </button>
                                                                               <button type="button" class="btn btn-primary btn-square-md mt-auto" data-dismiss="modal" aria-label="Close" >
                                                                   <span aria-hidden="true" style="margin-bottom:5px;">&#128470;</span>
                                                                   </button>-->
                                                                <button type="button" class="btn btn-danger btn-square-md mt-auto" data-dismiss="modal" aria-label="Close" style="float:right;">
                                                                <span aria-hidden="true" style="margin-bottom:5px;">&times;</span>
                                                                </button>
                                                             </div>
                                                          </div>
                                                       </div>
                                                       <!--------- Modal Head. ----->
                                                       <!--------- Modal Body. ----->
                                                       <div class="modal-body" >
                                                          <div class="container-fluid" >
                                                             <div class="row">
                                                                <p><span style="font-size:20px;">Rcover Mobile Number</span></p>
                                                                <hr>
                                                             </div>
                                                             <!----------- Recovery Form -------->
                                                             <form action="hr_contact_info.php" name="recoveryform" method="post">
                                                                <div class="row">
                                                                   <div class="col-lg-12" >
                                                                      <div class="col-sm-5" >
                                                                         <div class="form-group"> 
                                                                            <label for="mob">Mobile No</label>
                                                                            <input type="text" name="mob_norcvr" id="mno<?php echo $i;?>"  class="form-control mobile_norcvr" value="" placeholder="Mobile No" readonly>
                                                                            <input type="hidden" style="width:350px;" class="form-control mob_idrcvr" name="mob_idrcvr" value="<?php echo $ftchmobdetailsrs->id;?>">
                                                                         </div>
                                                                      </div>
                                                                      <?php $id = $ftchmobdetailsrs->used_by;
                                                                         $ftchnm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$id'");
                                                                         $ftchnmrs = mysqli_fetch_object($ftchnm);?>
                                                                      <div class="col-sm-6" >
                                                                         <div class="form-group">
                                                                            <label for="assign_to">Used By</label>
                                                                            <input type="text" name="xyz" id="used<?php echo $i;?>"class="form-control" value="<?php echo $ftchnamers->fullname; ?>" placeholder="Used By" readonly>
                                                                            <input type="hidden" name="used_byrcvr2" id="usedp<?php echo $i;?>"  class="form-control used_byrcvr" >
                                                                         </div>
                                                                      </div>
                                                                   </div>
                                                                   <div class="col-lg-12">
                                                                      <div class="col-sm-4">
                                                                         <div class="form-group">
                                                                            <label for="recover_date">Date</label>
                                                                            <div class='input-group returndate<?php echo $i;?>' >   
                                                                               <input type="text" name="recover_datercvr" id="<?php echo $i;?>"  class="form-control dateforrecover">
                                                                               <span class="input-group-addon">
                                                                               <span class="glyphicon glyphicon-calendar"></span>
                                                                               </span>
                                                                            </div>
                                                                         </div>
                                                                      </div>
                                                                      <div class="col-sm-5" >
                                                                         <div class="form-group"> 
                                                                            <label for="recover_rsn">Reason</label>
                                                                            <textarea type="text" name="recover_rsnrcvr" id="input1<?php echo $i;?>"  class="form-control returnreason" ></textarea>
                                                                         </div>
                                                                      </div>
                                                                   </div>
                                                                   <div class="col-lg-12">
                                                                      <div class="col-sm-9">
                                                                      </div>
                                                                      <div class="col-sm-1">
                                                                         <div class="form-group">
                                                                            <label for="assign_button"></label>
                                                                            <input type="submit" name="recovery" id="submit<?php echo $i;?>" value="Recover" class="btn btn-primary recoverbtn"> 
                                                                         </div>
                                                                      </div>
                                                                      <div class="col-sm-2">
                                                                      </div>
                                                                   </div>
                                                                   <!--col-12 for form ends here--->
                                                                </div>
                                                                <!--div row for form ends here--->
                                                             </form>
                                                             <!----------- End of Assign Form------->
                                                          </div>
                                                       </div>
                                                    </div>
                                                 </div>
                                              </div>
                                              <!--------- Modal for Recover Mobile Number Ends Here. ----->
                                              <!--------- calling modal through jquery and ajax(Update)------>
                                              <script>
                                                 $(document).ready(function(){
                                                 $('.update<?php echo $i;?>').on('click',function () {
                                                     
                                                 var mob_id = $(this).attr('data-mob-id');
                                                 var mob_no = $(this).attr('data-mob-no');
                                                    
                                                 
                                                 $('#update_modal<?php echo $i;?>').modal('show');
                                                 $('.mobidup').val(mob_id);
                                                 $('.mobnoup').val(mob_no);
                                                  });
                                                     });
                                              </script>
                                              <!------------ calling modal through jquery and ajax(Update) --------->
                                              <!--------- Modal for Update Mobile No. ----->
                                              <div class="modal fade recover_mod" id="update_modal<?php echo $i;?>"  role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-backdrop="false" style="width: auto !important;">
                                                 <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                       <!--------- Modal Head. ----->
                                                       <div class="modal-header" style="background-color:#2e5f77;">
                                                          <div class="row">
                                                             <div class="col-lg-12">
                                                                <a class="navbar-brand" href="<?php echo SITE_URL; ?>/basic/index.php" style="color: #fff;">ERP [Suryam]</a>
                                                                <!-- <button type="button" class="btn btn-primary btn-square-md mt-auto" data-dismiss="modal" aria-label="Minimize" id="minimize">
                                                                   <span aria-hidden="true" style="margin-bottom:5px;">&minus;</span>
                                                                   </button>
                                                                               <button type="button" class="btn btn-primary btn-square-md mt-auto" data-dismiss="modal" aria-label="Close" >
                                                                   <span aria-hidden="true" style="margin-bottom:5px;">&#128470;</span>
                                                                   </button>-->
                                                                <button type="button" class="btn btn-danger btn-square-md mt-auto" data-dismiss="modal" aria-label="Close" style="float:right;">
                                                                <span aria-hidden="true" style="margin-bottom:5px;">&times;</span>
                                                                </button>
                                                             </div>
                                                          </div>
                                                       </div>
                                                       <!--------- Modal Head. ----->
                                                       <!--------- Modal Body. ----->
                                                       <div class="modal-body" >
                                                          <div class="container-fluid" >
                                                             <div class="row">
                                                                <p><span style="font-size:20px;">Update Mobile Number</span></p>
                                                                <hr>
                                                             </div>
                                                             <!----------- Update Form -------->
                                                             <form action="hr_contact_info.php" name="updateform" method="post">
                                                                <div class="row">
                                                                   <div class="col-lg-12" >
                                                                      <div class="col-sm-4" >
                                                                         <div class="form-group"> 
                                                                            <label for="mobile no">Mobile No</label>
                                                                            <input type="text" name="mobno4" id="upmobno<?php echo $i;?>"  class="form-control mobnoup" value="" placeholder="Mobile No" readonly>
                                                                            <input type="hidden" style="width:350px;" class="form-control mobidup" name="mobid4">
                                                                         </div>
                                                                      </div>
                                                                      <?php 
                                                                         $m_id=$ftchmobdetailsrs->id;
                                                                         //echo $m_id;
                                                                         $ftchdatafrup=mysqli_query($con,"SELECT x.psrvc_provider_id, x.plan,x.features, y.srvc_provider FROM hr_mobile_entry_update x, hr_mstr_srvcprov y WHERE x.mob_id='$m_id' AND x.psrvc_provider_id=y.id AND x.id IN (SELECT max(id) from hr_mobile_entry_update GROUP BY mob_id)");
                                                                         //echo mysqli_error($con);
                                                                         $ftchdatafruprs = mysqli_fetch_object($ftchdatafrup);
                                                                             ?>
                                                                      <!-- Used For Auto Typing Search -->              
                                                                      <script type="text/javascript">
                                                                         $(document).ready(function () {
                                                                            $('.assign_to').selectize({
                                                                               sortField: 'text'
                                                                            });
                                                                           });
                                                                      </script> 
                                                                      <!-- //Used For Auto Typing Search -->    
                                                                      <div class="col-sm-4" >
                                                                         <div class="form-group">
                                                                            <label for="service provider">Service Provider</label>
                                                                            <select name="srvc_provider2" id="upsrvc_provider<?php echo $i;?>" class="form-control">
                                                                               <?php
                                                                                  /*if(isset($_GET['id'])) { // Only for Update Purpose
                                                                                   $srvcprvid = $_GET['id'];
                                                                                   $ftchsrvcprovup = mysqli_query($con,"SELECT x.subtype_id, y.subtypenm FROM `hr_mstr_deductions` x, `fin_grouping_subtype` y WHERE x.`id` = '$idp' AND x.subtype_id = y.id ");
                                                                                   $getunitprj = mysqli_fetch_object($unitprj);
                                                                                  
                                                                                   echo '<option value="'. $getunitprj->subtype_id . '">' . $getunitprj->subtypenm .'</option>';
                                                                                   }*/
                                                                                  ?>
                                                                               <option value="<?php echo $ftchdatafruprs->psrvc_provider_id;?>"><?php echo $ftchdatafruprs->srvc_provider;?></option>
                                                                               <option value="">Select Service Provider Name</option>
                                                                               <?php 
                                                                                  $ftchsp = "SELECT * from hr_mstr_srvcprov WHERE status= '1' ORDER BY `id` ASC  ";
                                                                                  $ftchspres = mysqli_query($con,$ftchsp); 
                                                                                  while ($ftchsprw = mysqli_fetch_array($ftchspres)) { 
                                                                                  echo "<option value='" . $ftchsprw['id'] ."'>" . $ftchsprw['srvc_provider']."</option>";
                                                                                  } ?>
                                                                            </select>
                                                                         </div>
                                                                      </div>
                                                                      <div class="col-sm-4" >
                                                                         <div class="form-group"> 
                                                                            <label for="plan">Plan</label>
                                                                            <input type="text" name="plan2" id="upplan<?php echo $i;?>" value="<?php echo $ftchdatafruprs->plan;?>" class="form-control mobid" value="" placeholder="Plan" >
                                                                         </div>
                                                                      </div>
                                                                   </div>
                                                                   <div class="col-lg-12">
                                                                      <div class="col-sm-4" >
                                                                         <div class="form-group">
                                                                            <label for="status">Status</label>
                                                                            <select name="status" id="upstatus<?php echo $i;?>" class="form-control status">
                                                                               <option value="1">Active</option>
                                                                               <option value="0">Inactive</option>
                                                                            </select>
                                                                         </div>
                                                                      </div>
                                                                      <div class="col-sm-4">
                                                                         <div class="form-group">
                                                                            <label for="plan assign date">Form Date</label>
                                                                            <div class='input-group' id='passigndt<?php echo $i;?>'>   
                                                                               <input type="text" name="planassigndt" id="updateforplanassign<?php echo $i;?>"  value="<?php date_default_timezone_set('Asia/Kolkata'); echo date('Y-m-d H:i:s');?>" class="form-control dateforplanassign">
                                                                               <span class="input-group-addon">
                                                                               <span class="glyphicon glyphicon-calendar"></span>
                                                                               </span>
                                                                            </div>
                                                                         </div>
                                                                      </div>
                                                                      <div class="col-sm-4" >
                                                                         <div class="form-group"> 
                                                                            <label for="plan">Feature</label>
                                                                            <textarea type="text" name="features" id="ufeature<?php echo $i;?>" class="form-control mobid" value="" placeholder="Feature" ><?php echo $ftchdatafruprs->features;?></textarea>
                                                                         </div>
                                                                      </div>
                                                                   </div>
                                                                   <div class="col-lg-12">
                                                                      <div class="col-sm-9">
                                                                      </div>
                                                                      <div class="col-sm-1">
                                                                         <div class="form-group">
                                                                            <label for="assign_button"></label>
                                                                            <input type="submit" name="updatemob" id="updatemob<?php echo $i;?>" value="Update" class="btn btn-primary"> 
                                                                         </div>
                                                                      </div>
                                                                      <div class="col-sm-2">
                                                                      </div>
                                                                   </div>
                                                                   <!--col-12 for form ends here--->
                                                                </div>
                                                                <!--div row for form ends here--->
                                                             </form>
                                                             <!----------- End of Assign Form------->
                                                          </div>
                                                       </div>
                                                       <!--------- Modal Body. ----->
                                                       <!--<div class="modal-footer justify-content-center">
                                                          <button type="button" class="btn btn-secondary" >Close</button>
                                                          <button type="button" class="btn btn-primary">Save changes</button>
                                                           
                                                          </div>-->
                                                    </div>
                                                 </div>
                                              </div>
                                              <!--------- Modal for Update Mobile Number Ends Here. ----->
                                              <?php $i++; } ?>
                                              <?php //Error Message For Record Not Found.  
                                                 if(isset($Error_message))    {  
                                                                 echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";    
                                                             }?>    
                                           </tbody>
                                        </table>
                                        <?php //Displaying Pagination. 
                                           if(!isset($_GET['fname']) && !isset($_GET['frmdate']))    {
                                                        echo $pagination;    
                                                    }?>                                      
                                     </div>
                                     <!-- Ending of Table_responsive -->
                                  </div>
                                  <!-- Ending of Table Panel -->

                                  <!--Inactive Mobile Table Panel start-->
                                  <div class="tab-pane fade" id="mob_inactive">
                                      <form method="post" class="form-inline mb-1 text-right" action="download_mob_detailsreport.php"> 
                                        <input type="submit" name="mobiledetails_reportia" value="Download" class="btn btn-warning btn-xs"> 
                                      </form>
                                     <div class="table-responsive">
                                        <table class="table table-striped w-100" id="mobinactive">
                                           <thead>
                                              <tr>
                                                 <th>#</th>
                                                 <th>MOBILE NO</th>
                                                 <th>SERVICE PROVIDER</th>
                                                 <th>PLAN</th>
                                                 <th>USED BY</th>
                                                 <th>FROM</th>
                                                 <th>TO</th>
                                                 <th>ACTIONS</th>
                                              </tr>
                                           </thead>
                                           <tbody>
                                              <?php 
                                                 //--------Complete Table Search Coding for Departmental Approval.--------------------                                            
                                                                           
                                                         
                                                         //query to fetch master data
                                                                         
                                                                $ftchiamobdetails = mysqli_query($con,"SELECT x.id,x.mob_no, x.plan, y.srvc_provider,z.used_by,z.assign_dt, z.recovery_dt, z.recovery_status FROM `hr_mstr_srvcprov` y, `hr_mobile_entry` x LEFT JOIN (SELECT id, mob_id, used_by, assign_dt, recovery_dt, recovery_status FROM hr_mobile_assignrecovry where id IN (SELECT max(id) from hr_mobile_assignrecovry GROUP BY mob_id ORDER BY mob_id)) as z ON x.id = z.mob_id WHERE x.`srvc_provider_id`=y.`id` AND x.`status`='0' order by z.id DESC");
                                                     
                                                 //-------------------
                                                                    
                                                                        
                                                 $i=1;
                                                        while($fetchcomtab2=mysqli_fetch_object($ftchiamobdetails))
                                                 
                                                        {

                                                        ?>
                                              <tr>
                                                 <td><?php echo $i;?></td>
                                                 <td><?php echo $fetchcomtab2->mob_no; ?></td>
                                                 <td><?php echo $fetchcomtab2->srvc_provider; ?></td>
                                                 <td><?php echo $fetchcomtab2->plan; ?></td>
                                                 <?php $ftchname2 = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetchcomtab2->used_by'");
                                                    $ftchnamers2 = mysqli_fetch_object($ftchname2);
                                                    $ftchnamerow2 = mysqli_fetch_row($ftchname2);?>
                                                 <td><?php if($fetchcomtab2->used_by){echo $ftchnamers2->fullname; }else{ echo 'Not Assigned';}?></td>
                                                 <td><?php if($fetchcomtab2->assign_dt){echo $fetchcomtab2->assign_dt; }else{ echo 'Not Assigned';}?></td>
                                                 <td><?php if($fetchcomtab2->recovery_dt){echo $fetchcomtab2->recovery_dt; }else{ echo 'Not Assigned';}?></td>
                                                 <td>
                                                    <a href="hr_view_mobile_info.php?id=<?php echo $fetchcomtab2->id; ?>& mob_no=<?php echo $fetchcomtab2->mob_no; ?>" style="text-decoration:none;" class="btn btn-primary"><b>View</b></a>
                                                 </td>
                                              </tr>
                                              <?php $i++; } ?>
                                           </tbody>
                                        </table>
                                     </div>
                                     <!-- Ending of Complete Table_responsive -->
                                  </div>
                                  <!-- Ending of Inactive Mobile Table Panel -->

                                 <?php } ?>
                           </div>
                           <!-- Tab Content Ends-->
                        </div>
                        <!-- panel body ends-->
                     </div>
                     <!--Panel Default Ends-->  
                  </div>
               </div>
               <!--Panel Row-->
            </section>
        </div>
        <?php require_once '../new_footer.php' ?>
         