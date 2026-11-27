<?php require_once('../auth.php'); ?>
<?php //require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Employee Service: Suryam Group</title>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
           <!----Deenabandhu----->
      <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
       <!----End Deenabandhu----->
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- // -->
      <link href="../css/startmin.css" rel="stylesheet">
      <script src="../js/bootstrap.min.js"></script>
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         if ( window.history.replaceState ) {
                window.history.replaceState( null, null, window.location.href );
            }
      </script>
      <script>
         $(document).ready(function() { 
          		startclock ();
         });
      </script>
      <script>
         $(document).ready(function() { 
            	startclock ();
            	$('#proid').DataTable();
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
                     <h4 class="alert-success p-3 fw-bolder">Manage New Employee Service Register
                        <span class="float-right list_icon mt-1">
                            <a href="mngempsrvc.php"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                        </span>
                     </h4>
                  </div>
                   
                 <div class="col-lg-12 col-md-12 col-sm-12">
                    <form method="post" class="form-inline" action="download_detailsreport.php"> 
                    <input type="submit" name="srvcnew_report" value="Download Excel" class="btn btn-warning btn-xs pull-right mb-2"> 
                    </form> 
                 </div>
               </div>
               <div class="row">
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>  
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <!-- panel heading ends-->
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-striped" id="proid">
                                 <thead class="bg-dark">
                                    <tr>
                                       <th style="width:20px;">#</th>
                                       <th>Employee Name</th>
                                       <th>Employee ID</th>
                                       <th>JD No</th>
                                       <th>Department Name</th>
                                       <th>Position</th>
                                       <th>Location</th>
                                       <th>Username</th>
                                       <th>Operations</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                        // $result = mysqli_query($con,"SELECT w.*, w.employee_id AS empcode, h.acceptance_status, j.jd_no, j.emp_srvc_reg, x.lname, z.dept_name, e.fullname, m.uname FROM `hr_onboarding_raise_offerltr` h, `hr_employee_service_register` w, `hr_location` x, `hr_department` z, mstr_emp e, mstr_emp m, hr_onboarding_cvshortlisting_walkin_merge j WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`dept_head` = e.`id` AND w.`ref_id` = j.`id` AND w.`status`='1' AND w.`old_or_new` = 'new' AND j.`id` = h.`row_id` AND `addnl_lst_wrking_dt`='0000-00-00' AND  w.ref_id = m.mstr_ref_id ORDER BY w.employee_id DESC");

                                    $result = mysqli_query($con,"SELECT x.ref_id,x.employee_id as empcode,x.position,y.id,y.fullname as name,y.uname,a.dept_name,z.lname FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a WHERE ref_id = 0 AND x.emp_name = y.id AND x.addnl_lst_wrking_dt='0000-00-00' AND a.id = x.department_id AND z.id = x.location_id UNION SELECT x.ref_id,x.employee_id as empcode,x.position,y.id,x.emp_name as name,y.uname,a.dept_name,z.lname FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.addnl_lst_wrking_dt='0000-00-00' AND a.id = x.department_id AND z.id = x.location_id");
                                        $i=1;
                                        while($fetch = mysqli_fetch_object($result))
                                        {
                                        	//echo "<pre>";
                                        	//print_r($fetch);
                                    ?>
                                    <tr>
                                       <td><?php echo $i;?></td>
                                       <td><?php echo $fetch->name; ?></td>
                                       <td class="text-success"><?php echo $fetch->empcode; ?></td>
                                       <td><?php echo $fetch->jd_no; ?></td>
                                       <td><?php echo $fetch->dept_name; ?></td>
                                       <td><?php echo $fetch->position; ?></td>
                                       <td><?php echo $fetch->lname; ?></td>
                                       <td style="background-color: #cecacb;width: 10px;"><?php echo $fetch->uname; ?></td>
                                       <td>
                                          <?php //if($fetch->emp_srvc_reg == '1' && $fetch->acceptance_status == 'Accepted') { ?>
                                          <!--<a href="empreg_newemp.php?id=<?php echo $fetch->ref_id; ?>" class="btn btn-warning btn-xs my-1"><i class="fa-solid fa-pen-to-square fa-sm"></i> Edit</a>-->
                                          <a href="viewempsvc_new.php?id=<?php echo $fetch->ref_id; ?>" class="btn btn-primary btn-xs my-1" ><i class="fa-solid fa-eye fa-sm"></i> View</a>
                                          <?php //} else { ?>
                                          <!--<a href="empreg_newemp.php?id2=<?php //echo $fetch->ref_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Add Details</b></a>-->
                                          <?php //} ?>
                                       </td>
                                    </tr>
                                    <?php 
                                       $i++; 
                                       }
                                    ?>
                                 </tbody>
                              </table>
                           </div>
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
      <script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>