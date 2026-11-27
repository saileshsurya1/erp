<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!-- Script for DateTimepickers -->
<script>
   $(function () {
    $('#datetimepicker1').datetimepicker({
      format:'YYYY',
       
    });
       
    $('#datetimepicker2').datetimepicker({
      format:'M',
      
    });
   });
    
    
    $(document).ready(function(){
   //var monthnm = ["January","February","March","April","May","June","July","August","September","October","November","December"];
   
   var d = new Date();
   
   var cmonth = d.getMonth()+1;
   var currentMonth = d.toLocaleString('default', { month: 'long' });
   var pmonth = d.setMonth(d.getMonth()-1);
   var previousMonth = d.toLocaleString('default', { month: 'long' });
   
   var cy = d.getFullYear();
        
   var py = d.getFullYear()-1;
       //  $("#monthid").val(previousMonth); 
        $("#yearid").val(py);
        
   /*if (cmonth == '1')
    {
        $("#yearid").val(py);
        $("#monthid").val(previousMonth);
        //alert('hi');
        
    }
   else
   {
        $("#yearid").val(cy);
        $("#monthid").val(currentMonth); 
    }*/
   
    });
</script>
<!-- End of Script for DateTimepickers -->
<script>
   function getVal()
   {
   
   var yr = document.getElementById("yearid").value;
   var mnth = document.getElementById("monthid").value;
       alert()''
       //alert(name);
   if(name)
   {
   //alert(name);
   $.ajax({
   type: "post",
   url: "get_empdata_resign.php",
   data: {
   user_name:name,
   },
      dataType: "json",
   success: function (echo) {
   //We get the element having id of display_info and put the response inside it
     $('#srvc_reg_id').val(echo.srvcreg_id);
     //alert(echo.doj);
     $('#joindt').val(echo.doj);
   $('#dept_id').val(echo.dept_id);
     
   $('#loc_id').val(echo.loc_id);
   $('#department').val(echo.department);
   $('#location').val(echo.location);
   }
   });
   } 
   else
   {
   $( '#display_info' ).html("Please Enter Some Words");
   }            
     
       
   }
</script>
<div class="row">
   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <h4 class="fw-bolder">Manage Attendance Processing</h4>
   </div>
</div>
<?php
   $slid = $_SESSION['ERP_SESS_ID'];
   
   $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");
   
   $res = mysqli_fetch_object($qry);
   $m_ref = $res->mstr_ref_id;
   if($m_ref == 0){
   
   $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,y.hierarchy_level,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$slid'");
                  
   
   } else {
   
   $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,y.hierarchy_level,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id AND y.ref_id='$m_ref'");
                      
   }
   $afmstrdata =mysqli_fetch_object($ftchmstrdata);
                         
   $depts = $afmstrdata->department_id;
   $h_levels = $afmstrdata->hierarchy_level;
   ?>
<!-- Body Starts Here -->
   <div class="panel tabbed-panel panel-info">
       <div class="panel-heading clearfix">
           <div class="pull-left">
               <ul class="nav nav-tabs">
                     <!-- panel Navigation-->
                     <?php if($depts != '9'){?>
                     <li class="active"><a href="#pending" data-toggle="tab"><b>PENDING</b></a>
                     </li>
                     <?php } ?>
                     <?php if($depts == '9' && $h_levels == '1'){?>
                     <li class="active"><a href="#recheck" data-toggle="tab"><b>RECHECK</b></a>
                     </li>
                     <?php }?>
               </ul>
           </div>
           <div class="panel-titlepull-right"></div>
       </div>
       <div class="panel-body p-0">
           <div class="tab-content p-0">
                 <!-- Tab content of 1st pannel -->
            <!----------------Starting of Pending table panel ----------------->  
            <?php if($depts != '9'){?>
            <div class="tab-pane fade in active" id="pending">
               <div class="table-responsive">
                  <table class="table table-striped" id="pendingtbl">
                     <thead class="bg-dark">
                        <tr>
                           <th># </th>
                           <th>YEAR</th>
                           <th>MONTH</th>
                           <th>LOCATION</th>
                           <th>LOCATION TYPE</th>
                           <th>ATD STATUS</th>
                           <th>STATUS BY</th>
                           <th>DT &amp; TM</th>
                           <th>ACTION</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php
                           $sesid = array("1","42","12");
                           // Condition for Commertial. 
                           /*if($depts == '9' && $h_levels == '1')
                           {
                           $result = mysqli_query($con,"select * from (select MAX(id) from hr_attendance_appr_details WHERE (hr_actn='2' OR f_actn='2' OR m_actn='2') order by hamd_req_id,id desc LIMIT 1) x group by hamd_req_id");
                           
                           }*/
                           //Condition for HR.
                           if($depts == 11 && $h_levels == 1)
                           {
                           $result = mysqli_query($con,"select MAX(id),fyear,fmonth,l_id,l_type,hr_actn,f_actn,m_actn,hr_msg,f_msg,m_msg,hrmsg_on,fmsg_on,mmsg_on,hrmsg_by,fmsg_by,mmsg_by from hr_attendance_appr_details WHERE (hr_actn='0' AND f_actn='0' AND m_actn='0') GROUP BY hamd_req_id order by id desc LIMIT 1");
                           //echo mysqli_error($con);
                           }   
                           //Condition for Finance.      
                           else if($depts == 2 && $h_levels == 1)
                           {
                           
                           //$result = mysqli_query($con,"select * from (select MAX(id) from hr_attendance_appr_details WHERE (hr_actn='1' OR f_actn='0' OR m_actn='0') order by hamd_req_id,id desc LIMIT 1) x group by hamd_req_id");
                           $result = mysqli_query($con,"select MAX(id),fyear,fmonth,l_id,l_type,hr_actn,f_actn,m_actn,hr_msg,f_msg,m_msg,hrmsg_on,fmsg_on,mmsg_on,hrmsg_by,fmsg_by,mmsg_by from hr_attendance_appr_details WHERE (hr_actn='1' AND f_actn='0' AND m_actn='0') GROUP BY hamd_req_id order by id desc LIMIT 1");
                           }
                           //Condition for Super Admin.
                           
                           else if(in_array($_SESSION['ERP_SESS_ID'], $sesid))
                           {
                           //$result = mysqli_query($con,"select * from (select MAX(id) from hr_attendance_appr_details WHERE (hr_actn='1' OR f_actn='1' OR m_actn='0') order by hamd_req_id,id desc LIMIT 1) x group by hamd_req_id");
                           $result = mysqli_query($con,"select MAX(id),fyear,fmonth,l_id,l_type,hr_actn,f_actn,m_actn,hr_msg,f_msg,m_msg,hrmsg_on,fmsg_on,mmsg_on,hrmsg_by,fmsg_by,mmsg_by from hr_attendance_appr_details WHERE (hr_actn='1' AND f_actn='1' AND m_actn='0') GROUP BY hamd_req_id ");
                           }
                                                                            
                           
                            $b = 1;
                           
                           while($fetch=mysqli_fetch_object($result))
                           
                            {
                           
                           ?>
                        <tr>
                           <td><?php echo $b; ?></td>
                           <td><?php echo $fetch->fyear; ?></td>
                           <td><?php $m = $fetch->fmonth;
                              $val2 = DateTime::createFromFormat('!m', $m);
                              $month_name = $val2->format('F');
                              echo $month_name;
                              
                              ?></td>
                           <td><?php $loc = $fetch->l_id;
                              $ftchloc = mysqli_query($con,"SELECT lname FROM hr_location where id='$loc'");
                              $ftchlocrs = mysqli_fetch_object($ftchloc);
                              echo $ftchlocrs->lname;
                              ?></td>
                           <td><?php echo $fetch->l_type; ?></td>
                           <td><?php if($fetch->hr_actn == '0' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
                              { echo 'Pending';}
                              else if($fetch->hr_actn == '1' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
                              {
                                  echo 'Raised';
                              }
                              else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '0')
                              {
                                  echo 'Passed';
                              }
                              else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '1')
                              {
                                  echo 'Approved';
                              }
                              else if($fetch->hr_actn == '1' && $fetch->f_actn == '2' && $fetch->m_actn == '0')
                              {
                                  echo 'Recheck';
                              }
                              else if($fetch->hr_actn == '2' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
                              {
                                  echo 'Recheck';
                              }
                              else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '2')
                              {
                                  echo 'Recheck';
                              }
                              ?></td>
                           <td><?php 
                              if($fetch->mmsg_by)
                              {
                                  $uid2 = $fetch->mmsg_by;
                              }
                              else if($fetch->fmsg_by)
                              {
                                  $uid2 = $fetch->fmsg_by;
                              }
                              else if($fetch->hrmsg_by)  
                              {
                                  $uid2 = $fetch->hrmsg_by;
                              }   
                              else
                              {
                                  $uid2 = 0;
                              }
                                 $ufullname2 = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$uid2'");
                                 $ufullnamers2 = mysqli_fetch_object($ufullname2);
                                 
                                 if($uid2!=0)
                                 {
                                    echo $ufullnamers2->fullname; 
                                 }
                                 
                              
                               
                              ?></td>
                           <td><?php 
                              if($fetch->mmsg_on && $fetch->mmsg_on != '0000-00-00 00:00:00'){ echo $fetch->mmsg_on;}
                              else if($fetch->fmsg_on && $fetch->fmsg_on != '0000-00-00 00:00:00'){ echo $fetch->fmsg_on;}
                              else if($fetch->hrmsg_on && $fetch->hrmsg_on != '0000-00-00 00:00:00')
                              { echo $fetch->hrmsg_on; } 
                              
                              ?></td>
                           <td>
                              <a href="../hr/view_attendance_processing.php?year=<?php echo $fetch->fyear;?>&month=<?php echo $fetch->fmonth; ?>&loc_id=<?php echo $fetch->l_id; ?>&loc_type=<?php echo $fetch->l_type; ?>&tab_id=pen&pgid=pndapp" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                           </td>
                        </tr>
                        <?php $b++; } ?>
                     </tbody>
                  </table>
               </div>
            </div>
            <!-- Tab Content of pending panel Ends-->
            <!------------Ending of Pending table panel----------------------->  
            <?php } ?>
            <?php if($depts == '9' && $h_levels == '1'){?>
            <!--------------Starting of Recheck table panel------------------>  
            <!--Pending Request Table Panel start-->     
            <div class="tab-pane fade in active" id="recheck">
               <div class="table-responsive">
                  <table class="table table-striped" id="rechecktbl">
                     <thead class="bg-dark">
                        <tr>
                           <th>#</th>
                           <th>YEAR</th>
                           <th>MONTH</th>
                           <th>LOCATION</th>
                           <th>LOCATION TYPE</th>
                           <th>ATD STATUS</th>
                           <th>STATUS BY</th>
                           <th>DT &amp; TM</th>
                           <th>VIEW</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php
                           $result = mysqli_query($con,"SELECT MAX(id) AS id, hr_attendance_appr_details.* FROM hr_attendance_appr_details GROUP BY hamd_req_id ORDER BY id DESC");
                                                                                
                           
                           
                           $c=1;
                                                                      
                           
                           while($fetch=mysqli_fetch_object($result))
                           
                           {
                            if($fetch->hr_actn == '2' || $fetch->f_actn == '2' || $fetch->m_actn == '2')
                             {
                           ?>
                        <tr>
                           <td><?php echo $b; ?></td>
                           <td><?php echo $fetch->fyear; ?></td>
                           <td><?php $mnthnm = $fetch->fmonth;
                              $val3 = DateTime::createFromFormat('!m', $mnthnm);
                              $monthfname = $val3->format('F');
                              echo $monthfname;
                              
                              ?></td>
                           <td><?php $loc = $fetch->l_id;
                              $ftchloc = mysqli_query($con,"SELECT lname FROM hr_location where id='$loc'");
                              $ftchlocrs = mysqli_fetch_object($ftchloc);
                              echo $ftchlocrs->lname;
                              ?></td>
                           <td><?php echo $fetch->l_type; ?></td>
                           <td><?php if($fetch->hr_actn == '0' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
                              { echo 'Pending';}
                              else if($fetch->hr_actn == '1' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
                              {
                                  echo 'Raised';
                              }
                              else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '0')
                              {
                                  echo 'Passed';
                              }
                              else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '1')
                              {
                                  echo 'Approved';
                              }
                              else if($fetch->hr_actn == '1' && $fetch->f_actn == '2' && $fetch->m_actn == '0')
                              {
                                  echo 'Recheck';
                              }
                              else if($fetch->hr_actn == '2' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
                              {
                                  echo 'Recheck';
                              }
                              else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '2')
                              {
                                  echo 'Recheck';
                              }
                              ?></td>
                           <td><?php 
                              if($fetch->mmsg_by)
                              {
                                  $uid3 = $fetch->mmsg_by;
                              }
                              else if($fetch->fmsg_by)
                              {
                                  $uid3 = $fetch->fmsg_by;
                              }
                              else if($fetch->hrmsg_by)  
                              {
                                  $uid3 = $fetch->hrmsg_by;
                              }   
                              else
                              {
                                  $uid3 = 0;
                              }
                                 $ufullname3 = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$uid3'");
                                 $ufullnamers3 = mysqli_fetch_object($ufullname3);
                                 //echo $ufullnamers->fullname;
                                 
                                if($uid3 != 0)
                                 {
                                    echo $ufullnamers3->fullname; 
                                 }
                                 
                               
                              ?></td>
                           <td><?php 
                              if($fetch->mmsg_on && $fetch->mmsg_on != '0000-00-00 00:00:00'){ echo $fetch->mmsg_on;}
                              else if($fetch->fmsg_on && $fetch->fmsg_on != '0000-00-00 00:00:00'){ echo $fetch->fmsg_on;}
                              else if($fetch->hrmsg_on && $fetch->hrmsg_on != '0000-00-00 00:00:00')
                              { echo $fetch->hrmsg_on; } 
                              
                              ?></td>
                           <td>
                              <a href="<?php echo SITE_URL; ?>/basic/hr/view_attendance_processing.php?year=<?php echo $fetch->fyear;?>& month=<?php echo $fetch->fmonth; ?>&loc_id=<?php echo $fetch->l_id; ?>&loc_type=<?php echo $fetch->l_type; ?>&tab_id=recheck&pgid=pndapp" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                           </td>
                        </tr>
                        <?php 
                          $c++;
                            }
                           } 
                           ?>
                     </tbody>
                  </table>
               </div>
            </div>
            <!-- Tab Contentof 3rd panel Ends-->
            <?php }?>
           </div>
       </div>
   </div>
<!-----Script for Data Tables------->
<script>
   $(document).ready(function() {
       $('#alltbl').DataTable();
       $('#pendingtbl').DataTable();
       $('#rechecktbl').DataTable();
   } );
</script>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: HR
   # Page Name: mngattendanceprocessing.php
   # About Page: This page is used for list view and management of monthly attendance processing details.
   
   # Creation By: Sradha Suman Behera
   # Creation Date: 2021-02-17 
   
   # Modification By: 
   # Modification Date: 
   
   # Linked Page(s): attendanceprocessing.php
   # Database Tables: mstr_emp,hr_employee_service_register,hr_department,hr_location,hr_attendance_mstr,hr_attendance_monthly_details,hr_attendance_appr_details
   -->