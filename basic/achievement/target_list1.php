   <?php 
   require_once('../auth.php');
   require_once('../config.php'); 
   include "dbFun.php";
   $db = new Dbfun($con);
   //======================================================================================
   # Module Name: Achievement Module
   # Page Name: target_list.php
   # About Page: This page is used by management team and employee for viewing List of Targets.
   # Creation By: Chinmayee majhi
   # Creation Date: 2023-04-05
   # Modification By: Sandeep Kumar Jena
   # Modification Date: 2023-04-08
   # Linked Page(s): add_target.php
   # Database Tables: target, target_dtls
   //======================================================================================

   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Achievement : Suryam Group</title>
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

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->		
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>          
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <link rel="shortcut icon" href="images/favicon.png" />
     
      <!-- Calendar -->
      <script type="text/javascript" src="../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
      <!-- //Calendar -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->

      <style type="text/css">
         .form-control { padding: 5px 5px; }
      </style>
    
      <script>
         $(document).ready(function() { 
           startclock ();
         });			
      </script>
      <script>
         if ( window.history.replaceState ) {
               window.history.replaceState( null, null, window.location.href );
           }
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php');  ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row pt-2">
                  <div class="col-lg-10">
                     <h4 class="float-left"><b>Target List</b></h4>
                  </div>
                  <div class="col-lg-2">
                     <a class="btn btn-primary float-right" href="add_target.php">Add Target</a>
                  </div>
               </div><!-- /.row -->
               <div class="row">
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead> 
                                    <tr> 
                                        <th>Employee Name</th>
                                        <th>Target Type</th>
                                        <th>Level 1 Supervisor</th>
                                        <th>Level 2 Supervisor</th> 
                                        <th>Desg.</th>
                                        <th>Position</th> 
                                        <th>Grade</th> 
                                        <th>Cost Center</th> 
                                        <th>State</th>
                                        <th>Target Description </th>
                                        <th>Target QTY/Amount</th> 
                                        <th>Weightage%</th> 
                                        <th>TGT Start Time</th> 
                                        <th>Operation</th> 
                                    </tr> 
                                </thead> 
                                <tbody> 
                                 <?php 
                                    $sql = "SELECT * FROM `target` ";
                                    $result = $con->query($sql);

                                    if($result->num_rows>0){

                                       while ($row = $result->fetch_assoc()) {

                                           $emp_id=$row['emp_id'];
                                           $grade_id=$row['grade_id'];
                                           $state=$row['state'];
                                            $cost_cent=$row['cost_cent'];
                                            $tar_cat=$row['tar_cat'];

                                          $result2=mysqli_query($con, "SELECT * FROM mstr_emp WHERE id='$emp_id'");
                                          $row2=mysqli_fetch_assoc($result2);

                                          $position=$row['id'];
                                          $result3=mysqli_query($con,"SELECT b.designation,b.fullname, a.department_id, a.position, a.location_id, c.dept_name,d.lname FROM hr_employee_service_register a, mstr_emp b, hr_department c, hr_location d WHERE (a.ref_id=0 AND a.emp_name='$emp_id' AND b.id='$emp_id' AND a.department_id=c.id AND a.location_id=d.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id AND b.id='$emp_id')");
                                          $row3=mysqli_fetch_assoc($result3);

                                         
                                          $result4=mysqli_query($con,"SELECT * FROM target_mstr_grade WHERE id='$grade_id'");
                                          $row4=mysqli_fetch_assoc($result4);

                                          $result5=mysqli_query($con,"SELECT * FROM target_mstr_state WHERE id='$state'");
                                          $row5=mysqli_fetch_assoc($result5);

                                          $result6=mysqli_query($con, "SELECT * FROM  target_mstr_center WHERE id='$cost_cent'");
                                          $row6=mysqli_fetch_assoc($result6);

                                          $result7=mysqli_query($con, "SELECT * FROM target_dtls WHERE id='$emp_id'");
                                          $row7=mysqli_fetch_assoc($result7);

                                          $result8=mysqli_query($con, "SELECT * FROM target_dtls WHERE id='$tar_cat'");
                                          $row8=mysqli_fetch_assoc($result8);


                                          
                                 ?>
                                          <tr>
                                             <td><?php echo $row2['fullname']; ?></td>
                                             <td><?php echo $row8['descptn']; ?></td>
                                             <td><?php echo $row['supervisor']; ?></td>
                                             <td><?php echo $row['supervisor']; ?></td>
                                             <td><?php echo $row2['designation']; ?></td>
                                             <td><?php echo $row3['position']; ?></td>
                                             <td><?php echo $row4['name']; ?></td>
                                             <td><?php echo $row6['name']; ?></td>
                                             <td><?php echo $row5['name']; ?></td>
                                             <td><?php echo $row['']; ?></td>
                                             <td><?php echo $row['']; ?></td>
                                             <td><?php echo $row7['weight_cent']; ?></td>
                                             <td><?php echo $row8['start_time']; ?></td>
                                             <!--<td>
                                                <a class="btn btn-info" href="?id=<?php echo $row['id']; ?>">Edit</a>
                                                <a class="btn btn-warning" href="?id=<?php echo $row['id'];?>">Delete</a>
                                             </td>-->
                                          </tr>
                                          <?php
                                       }
                                    }
                                    ?>
                                </tbody>
                            </table>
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
   </body>
</html>


