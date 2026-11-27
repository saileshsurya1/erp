<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: HR
   # Page Name: hr_daily_attendancereport.php
   # About Page: This page is used for view report OF daily attendance.
   
   # Creation By: Sradha Suman Behera
   # Creation Date: 2021-10-18 
   
   # Modification By: Sradha Suman Behera
   # Modification Date: 2022-04-29,2022-08-03
   
   # Linked Page(s): 
   # Database Tables: hr_attendance_mstr
   -->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Daily Attendance Report : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
           <!-- DataTables CSS -->
      <link href="../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">
      <!-- DataTables Responsive CSS -->
      <link href="../css/dataTables/dataTables.responsive.css" rel="stylesheet">
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href=
         "https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!-- selectize CDNs -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <!-- selectize CDNs -->

      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
         
           startclock ();
         
         })
         
      </script>
      <script>
         $(function () {
           $('#datepicker1').datetimepicker({
             format:'YYYY-MM-DD',
           });
             $('#datepicker2').datetimepicker({
             format:'YYYY-MM',
           });
         });
      </script>
      <script>
         $(function () {
                 $("#cltrackselect").change(function () {
                     if ($(this).val() !== "") {
                         document.getElementById("submitdt").style.position = "absolute";
                     } 
                 });
             });
      </script>

   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3">
                        Daily Attendance Report &nbsp;<?php if(isset($_GET['attdate']) && $_GET['attdate']==''){echo "<b>(Date: ".date("Y/m/d (l)").")</b>";}else if(isset($_GET['attdate'])){$date=$_GET['attdate'];$date2=date("Y/m/d (l)",strtotime($date)); echo "<b>(Date: ".$date2.")<b>";}else{echo "<b>(Date: ".date("Y/m/d (l)").")</b>"; } ?>
                     </h4>
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0"> 
                   <form method="post" action="download_dattendance_report2.php">
                     <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                        <div class="input-group date form-group" id='datepicker2'>                                                 
                             <input type="text" name="month" id="frmdate" placeholder="Date" class="form-control" autocomplete="off"  placeholder="From Date">
                           <span class="input-group-addon">
                             <i class="fa fa-calendar" aria-hidden="true"></i>
                           </span>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group" id=''>
                           <select name="location" class="form-control" id="location">
                              <option value="">--Location--</option>
                              <?php 
                                 $ftchloc = mysqli_query($con,"SELECT * FROM hr_location Where status='1'");
                                 while($ftchlocrs = mysqli_fetch_object($ftchloc))
                                 {
                                     ?>
                              <option value="<?php echo $ftchlocrs->id; ?>"><?php echo $ftchlocrs->lname; ?></option>
                              <?php 
                                 }
                                 
                                 ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group" id=''>      
                           <input type="submit" name="attendance_report2" value="Download" class="btn btn-warning btn-xs"> 
                        </div>
                     </div>
                  </form>

                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading clearfix">
                        
                           <form name='search' action="" method='get'>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <select name='loc_type' class="form-control" id="cltrackselect">
                                       <option value="">Location Type</option>
                                       <option value="office">Office</option>
                                       <option value="project">Project</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <select name='loc' class="form-control" id="cltrackselect">
                                       <option value="">Location --</option>
                                       <?php $loc_ftch=mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'");
                                          while($loc_ftchrs=mysqli_fetch_object($loc_ftch))
                                          {
                                          ?>
                                       <option value="<?php echo $loc_ftchrs->id; ?>"><?php echo $loc_ftchrs->lname; ?></option>
                                       <?php }?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <select name='dept' class="form-control" id="cltrackselect">
                                       <option value="">Department</option>
                                       <?php $dept_ftch=mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'");
                                          while($dept_ftchrs=mysqli_fetch_object($dept_ftch))
                                          {
                                          ?>
                                       <option value="<?php echo $dept_ftchrs->id; ?>"><?php echo $dept_ftchrs->dept_name; ?></option>
                                       <?php }?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12" id="">
                                 <div class="form-group">
                                   <!--<input type='text' name='fname' id="fname" class="form-control" placeholder='Name' autocomplete='off'>-->
                                   <select name="fname" id="fname" class="form-control"   style="height:100%">
                                        <option value=''>Select Name</option>
                                            <?php
                                               //Fetching full name and id for entry  of reporting person.
                                               $qry = "SELECT x.* FROM `mstr_emp` x order by x.`fullname` ASC";

                                                $fqry = mysqli_query($con, $qry);
                                                while ($getqry = mysqli_fetch_object($fqry)) {
                                                    echo '<option value="'. $getqry->id . '">' . $getqry->fullname .'</option>';
                                                         }
                                                       ?>
                                  </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <div class='input-group date' id='datepicker1'>																	
                                       <input type="text" name="attdate" id="frmdate" placeholder="Date" class="form-control" autocomplete="off"  placeholder="From Date">
                                       <span class="input-group-addon">
                                         <i class="fa fa-calendar" aria-hidden="true"></i>
                                       </span>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <select name='status' class="form-control" id="cltrackselect">
                                       <option value="">Status</option>
                                       <option value="0">Absent</option>
                                       <option value="1">Auto </option>
                                       <option value="2">Manual</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
                                 <input name="submitdt" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs"/>
                              </div>
                           </form>
                           <div class="col-lg-1 col-md-6 col-sm-6 col-xs-1">
                              <?php if(isset($_GET['loc_type']) || isset($_GET['loc']) || isset($_GET['dept']) || isset($_GET['fname']) || isset($_GET['attdate']) || isset($_GET['status']))	{ ?>
                              <span style="margin-bottom:150px;">
                              <button onClick='javascript:location.href="hr_daily_attendancereport.php"' class="btn btn-primary btn-xs">Refresh</button>
                              </span>
                              <?php } ?>
                           </div>
                           
                        </div>
                        <!-- panel heading ends-->
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-striped" id="att_report">
                                 <thead>
                                    <tr>
                                       <th>#</th>
                                       <th>EMP CODE</th>
                                       <th>EMP NAME</th>
                                       <th>LOC</th>
                                       <th>LOC TYPE</th>
                                       <th>R. AUTHORITY</th>
                                       <th>F IN TIME</th>
                                       <th>P IN TIME</th>
                                       <th>M IN TIME</th>
                                       <th>IN STATUS</th>
                                       <th>F OUT TIME</th>
                                       <th>P OUT TIME</th>
                                       <th>M OUT TIME</th>
                                       <th>OUT STATUS</th>
                                       <th>DURATION</th>
                                       <th>MOBILE</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php 
                                       // pagination
                                     /*
                                       $date = date("Y-m-d");
                                       $query = mysqli_query($con , "SELECT COUNT(*) As `num` FROM `hr_attendance_mstr` x, `hr_employee_service_register` y, `mstr_emp` z, `hr_location` a WHERE x.`srvc_reg_id` = y.`id` AND x.`r_authority` = z.`id` AND x.`loc_id` = a.`id` AND x.`pdate`= '$date' ");
                                       
                                       $pages = mysqli_fetch_array($query);
                                       
                                       $pages = $pages['num'];
                                       
                                       $limit = 30;
                                       
                                       
                                        if (isset($_GET['page']))
                                       
                                         {
                                       
                                         	$page = $_GET['page'];
                                       
                                         } else {
                                       
                                         	$page = 0;
                                       
                                         }
                                       
                                         if($page) 
                                       
                                               $start = ($page - 1) * $limit;
                                       
                                           else
                                       
                                               $start = 0;
                                       
                                           if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
                                       
                                           $prev = $page - 1;                          // Previous page is page - 1
                                       
                                       	
                                       
                                       	$first_number = $prev+1;                    // Mid Portion 
                                       
                                       	$showing_limit = $first_number+2;           // Pagination
                                       
                                       	
                                       
                                           $next = $showing_limit + 1;            		// Next page is page + 1
                                       
                                       	
                                       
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
                                       
                                             }*/
                                       	
                                       	
                                       				 if(isset($_GET['submitdt'])) // For Search
                                                       {
                                       	        
                                       			        if(isset($_GET['loc_type'])) { $loc_typea = mysqli_real_escape_string($con,$_GET['loc_type']); } // Prevent SQL-Injection
                                       					if(isset($_GET['loc'])) { $loca  = mysqli_real_escape_string($con,$_GET['loc']);} // Prevent SQL-Injection
                                                            if(isset($_GET['dept'])) {$depta = $_GET['dept']; } // Prevent SQL-Injection
                                       					if(isset($_GET['fname'])) {$emp_name  = mysqli_real_escape_string($con,$_GET['fname']); } // Prevent SQL-Injection
                                       					
                                                           if(isset($_GET['attdate'])) {$todate   = $_GET['attdate']; }
                                                            if(isset($_GET['status'])) {$status  = mysqli_real_escape_string($con,$_GET['status']); } // Prevent SQL-Injection
                                       			    
                                       				$whr="";
                                       			  		if(isset($loc_typea) && $loc_typea!== "")
                                       					{
                                       						$whr .= "AND x.`loc_type`='$loc_typea' "; 
                                                               
                                       					}
                                                            if(isset($loca) && $loca!== "")
                                       					{
                                       						$whr .= "AND x.`loc_id` ='$loca' "; 
                                       					}
                                                            if(isset($depta) && $depta!== "")
                                       					{
                                       						$whr .= "AND x.`dept` ='$depta' "; 
                                       					}
                                                            if(isset($emp_name) && $emp_name!== "")
                                       					{
                                       						$whr .= "AND z.`id` ='$emp_name' "; 
                                       					}
                                                            if(isset($todate) && $todate!== "")
                                       					{
                                       						$whr .= "AND x.`pdate`='$todate' "; 
                                       					}
                                                           else{
                                                                $todate = date('Y-m-d');
                                                                $whr .= "AND x.`pdate` ='$todate' "; 
                                                            }
                                                            if(isset($status) && $status!== "")
                                       					{
                                       						$whr .= "AND x.`in_status` LIKE '%$status%' OR x.`out_status` LIKE '%$status%'"; 
                                       					}
                                                            
                                                        
                                       				$result = mysqli_query($con,"SELECT x.*, a.lname,z.fullname  FROM `hr_attendance_mstr` x, `hr_employee_service_register` y, `mstr_emp` z, `hr_location` a WHERE x.`srvc_reg_id` = y.`id` AND x.`mstr_emp_id` = z.`id` AND x.`loc_id` = a.`id`". $whr ." ");		
                                       				
                                       				}
                                       				 else 
                                       
                                       
                                       				  {
                                                          $curentd = date('Y-m-d');
                                       				$result = mysqli_query($con,"SELECT x.*, a.lname,z.fullname  FROM `hr_attendance_mstr` x, `hr_employee_service_register` y, `mstr_emp` z, `hr_location` a WHERE x.`srvc_reg_id` = y.`id` AND x.`mstr_emp_id` = z.`id` AND x.`loc_id` = a.`id` AND x.`pdate`= '$curentd' ORDER BY id ASC");
                                                   
                                       				  } 
                                       
                                       				  
                                       
                                       					/*$total_results = mysqli_num_rows($result);
                                       
                                       		
                                       
                                       					if($total_results == 0) // Set For Record Not Found 
                                       
                                       						{
                                       
                                       							$Error_message="NO RECORDS FOUND.";
                                       
                                       						}
                                                      */
                                       
                                       
                                       						$i=1;
                                                                                    
                                       
                                       				    while($fetch=mysqli_fetch_object($result))
                                       
                                       					    {
                                       
                                       				?>
                                    <tr>
                                       <td><?php echo $i;?></td>
                                       <td><?php echo $fetch->emp_code; ?></td>
                                       <td><?php echo $fetch->fullname; ?></td>
                                       <td>
                                          <?php echo $fetch->lname; ?>
                                       </td>
                                       <td>
                                          <?php echo $fetch->loc_type; ?>
                                       </td>
                                       <!----Reporting Authority----->
                                       <td><?php 
                                          $ftchnm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->r_authority'");
                                          $ftchnmrs= mysqli_fetch_object($ftchnm);
                                          
                                          
                                          echo $ftchnmrs->fullname; ?></td>
                                       <!----Field sence in time----->
                                       <td><?php 
                                          if($fetch->f_in_time != '0000-00-00 00:00:00')
                                          
                                          { $ftm = date('H:i:s', strtotime($fetch->f_in_time));
                                              echo $ftm;}
                                          
                                          ?></td>
                                       <!----Punch in time----->
                                       <td><?php 
                                          if($fetch->p_in_time != '00:00:00')
                                          
                                          {echo $fetch->p_in_time;}
                                          
                                          ?></td>
                                       <!----Manual Punch in time----->
                                       <td><?php 
                                          if($fetch->m_in_time != '00:00:00')
                                          
                                                {echo $fetch->m_in_time;}?></td>
                                       <!----In Status----->
                                       <td><?php if($fetch->in_app_status == 0)
                                          { ?>
                                          <button class="btn btn-danger" value="absent"></button>  
                                          <?php }
                                             elseif($fetch->in_app_status == 1)
                                             {?>
                                          <button class="btn btn-success" value="present"></button>  
                                          <?php }
                                             elseif($fetch->in_app_status == 2)
                                             {?>
                                          <button class="btn btn-warning" value="waiting"></button>  
                                          <?php }elseif($fetch->in_app_status == 3)
                                             {?>
                                          <button class="btn btn-success" value="present"></button>  
                                          <?php }elseif($fetch->in_app_status == 4)
                                             {$in_status='present';?>
                                          <button class="btn btn-danger" value="cancel"></button>  
                                          <?php } ?>
                                       </td>
                                       <!----Field sence out time----->
                                       <td><?php 
                                          if($fetch->f_out_time != '0000-00-00 00:00:00')
                                          
                                          { $fotm = date('H:i:s', strtotime($fetch->f_out_time));
                                              echo $fotm;}
                                          
                                          ?></td>
                                       <!----Punch out time----->
                                       <td> <?php 
                                          if($fetch->in_app_status==1 || $fetch->in_app_status==2 || $fetch->in_app_status==3)
                                          {
                                          if($fetch->p_out_time != '00:00:00'){
                                          echo $fetch->p_out_time;
                                          }}?></td>
                                       <!----Manual Punch out time----->
                                       <td> <?php 
                                          if($fetch->in_app_status==1 || $fetch->in_app_status==2 || $fetch->in_app_status==3)
                                          {
                                          if($fetch->m_out_time != '0000-00-00 00:00:00'){
                                           $manual_out = $fetch->m_out_time;
                                           $manual_outp= date('h:i:s A',strtotime($manual_out));
                                          echo $manual_outp;}} ?></td>
                                       <!----Status out----->
                                       <td><?php if($fetch->out_app_status == 0)
                                          { ?>
                                          <button class="btn btn-danger" value="absent"></button>  
                                          <?php }
                                             elseif($fetch->out_app_status == 1)
                                             {?>
                                          <button class="btn btn-success" value="present"></button>  
                                          <?php }
                                             elseif($fetch->out_app_status == 2)
                                             {?>
                                          <button class="btn btn-warning" value="waiting"></button>  
                                          <?php }elseif($fetch->out_app_status == 3)
                                             {?>
                                          <button class="btn btn-success" value="present"></button>  
                                          <?php }elseif($fetch->out_app_status == 4)
                                             {$in_status='present';?>
                                          <button class="btn btn-danger" value="cancel"></button>  
                                          <?php } ?>
                                       </td>
                                       <td><?php
                                          echo $fetch->duration;
                                          
                                          
                                          
                                          ?>
                                       </td>
                                       <td></td>
                                    </tr>
                                    <?php $i++; } ?>
                                    <?php // Error Message For Record Not Found.
                                       /* if(isset($Error_message))
                                       
                                          {
                                       
                                        echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";
                                       
                                          }*/
                                       
                                       ?>
                                 </tbody>
                              </table>
                           </div>
                           <!-- /.table-responsive -->
                        </div>
                        <!-- panel body ends-->
                     </div>
                  </div>
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
      <!-- Custom Theme JavaScript -->
      <!-- DataTables JavaScript -->
      <script src="../js/dataTables/jquery.dataTables.min.js"></script>
      <script src="../js/dataTables/dataTables.bootstrap.min.js"></script>
      <!-- All Request Tables - call -->
      <script>
         $(document).ready(function() {
         $('#fname').selectize();
         $('#att_report').DataTable();
         })
      </script>
      
   </body>
</html>