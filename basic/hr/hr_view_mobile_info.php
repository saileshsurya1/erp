<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>View Mobile Number Details: Suryam Group</title>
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
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!-- Data tables start-->
      <!-- jQuery Data Table CDN -->
      <link href="../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">
      <!-- DataTables Responsive CSS -->
      <link href="../css/dataTables/dataTables.responsive.css" rel="stylesheet">
      <!-- DataTables JavaScript -->
      <script src="../js/dataTables/jquery.dataTables.min.js"></script>
      <script src="../js/dataTables/dataTables.bootstrap.min.js"></script>
      <!--  Data tables end// -->
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
         
           startclock ();
         
         })
         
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
                     <h4 class="alert-success p-3">View Mobile Number Details</h4>
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel tabbed-panel panel-default">
                        <div class="panel-heading clearfix">
                           <div class="panel-title pull-left">
                               <?php $mob_id = $_GET['id'];
                                 //echo $mob_id;
                                    //$mob_id = $_GET['id'];
                                 //echo $mob_id;
                                   $fetchmob = mysqli_query($con,"SELECT MAX(x.id) as id,y.mob_no,y.plan FROM hr_mobile_user_planhistory x, hr_mobile_entry_update y WHERE x.mobileid=y.mob_id AND x.plan_id=y.id AND mob_id='$mob_id'");
                                        $fetchmobrs = mysqli_fetch_object($fetchmob);
                                          //echo $fetchmobrows->plan;
                                        $fetchmobrows = mysqli_num_rows($fetchmob);
                                 //echo $fetchmobrows;
                                  
                                 ?>
                                 <div class="d-flex">
                                    <h5 class="fw-bolder">Mobile Number: </h5>
                                    <h5 class="mx-2"><?php if($fetchmobrows>0){echo $fetchmobrs->mob_no;}?></h5>
                                    <h5 class="fw-bolder">Plan:</h5>
                                    <h5 class="ml-1"><?php if($fetchmobrows>0){echo $fetchmobrs->plan;}?></h5>
                                 </div>  
                           </div>
                           <div class="pull-right">
                            <button onClick='javascript:location.href="hr_contact_info.php"' class="btn btn-warning btn-xs">Back</button>
                           </div>
                        </div>

                    
                        <!-- panel heading ends-->
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover dataTable no-footer" id="mobdetails">
                                 <thead>
                                    <tr>
                                       <th>#</th>
                                       <th>Used By</th>
                                       <th>From</th>
                                       <th>To</th>
                                       <th>Plan</th>
                                       <th>Service Provider</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php 
                                       $mob_id = $_GET['id'];
                                       
                                       $result = mysqli_query($con,"SELECT * FROM hr_mobile_assignrecovry WHERE mob_id='$mob_id'");
                                       
                                       //}
                                       
                                          $total_results = mysqli_num_rows($result);
                                       
                                          /*if($total_results == 0) // Set For Record Not Found 
                                       
                                             {
                                       
                                                $Error_message="NO RECORDS FOUND.";
                                       
                                             }*/
                                       
                                             $i=1;
                                       
                                           while($fetch=mysqli_fetch_object($result))
                                       
                                              {
                                                                            
                                                      $mid=$fetch->mob_id;
                                                      $uid=$fetch->used_by;
                                                          if($fetch->assign_dt == '0000-00-00')
                                                          {
                                                              $adate=date('Y-m-d');
                                                          } else{
                                                              $adate=$fetch->assign_dt;
                                                          }
                                                         if($fetch->recovery_dt == '0000-00-00')
                                                          {
                                                              $rdate=date('Y-m-d');
                                                          } else{
                                                              $rdate=$fetch->recovery_dt;
                                                          }
                                       
                                                   //echo $mid;
                                                   //echo "SELECT a.*,x.psrvc_provider_id, x.pactive_from, x.pinactive_dt, x.plan, y.srvc_provider FROM hr_mobile_assignrecovry a,hr_mobile_entry_update x, hr_mstr_srvcprov y WHERE a.mob_id=x.mob_id AND x.mob_id='$mid' AND x.psrvc_provider_id=y.id AND x.pactive_from BETWEEN '$adate' AND '$rdate'";
                                                   
                                                   
                                                   $qry2 = mysqli_query($con,"SELECT z.pactive_from, z.pinactive_dt, z.plan, a.srvc_provider FROM hr_mobile_assignrecovry x,hr_mobile_user_planhistory y, hr_mobile_entry_update z, hr_mstr_srvcprov a WHERE x.mob_id=y.mobileid AND x.used_by=y.used_by AND x.mob_id='$mid' AND x.used_by='$uid' AND y.plan_id=z.id AND y.mobileid=z.mob_id AND y.assin_dt BETWEEN '$adate' AND '$rdate' AND z.psrvc_provider_id=a.id");
                                                   
                                                                               // echo mysqli_error($con);
                                                                                
                                                                         $qry2rw = mysqli_num_rows($qry2);
                                                   
                                                                       $j=0;
                                                              while($qry2rs = mysqli_fetch_object($qry2)){
                                                        ?>
                                    <tr>
                                       <td><?php 
                                          if($i=='1'){echo $k=$i+$j;}
                                          else{ echo $k+1;}?>
                                       </td>
                                       <!-------User Name       ------>
                                       <td><?php $user_id = $fetch->used_by; 
                                          $ftchnm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$user_id'");
                                           $ftchnmrs=mysqli_fetch_object($ftchnm);
                                            echo $ftchnmrs->fullname;
                                           //echo $fetch->used_by;
                                          ?>
                                       </td>
                                       <!-------Assign Date--------->   
                                       <td><?php 
                                          if($j=='0'){
                                          if($fetch->assign_dt == '0000-00-00')
                                           {
                                               
                                              echo 'Not Assigned';
                                           } else {
                                              echo $fetch->assign_dt;
                                          }
                                          }else {
                                               echo $qry2rs->pactive_from;
                                            }
                                          ?>
                                       </td>
                                       <!-------Recover Date--------->  
                                       <td><?php 
                                          if($fetch->recovery_dt != '0000-00-00'){
                                          echo $fetch->recovery_dt;
                                          
                                          }
                                          else{
                                            if($qry2rs->pinactive_dt == '0000-00-00')
                                          {
                                           echo 'Not Assigned';
                                          }else{
                                            echo $qry2rs->pinactive_dt;}
                                           }
                                               
                                          ?>
                                       </td>
                                       <!-------Plan--------->
                                       <td><?php
                                          if($qry2rw>0){
                                              echo $qry2rs->plan;
                                          }
                                          else{
                                              echo 'Not Assigned';
                                          }?></td>
                                       <!-------Service Provider---------> 
                                       <td><?php
                                          if($qry2rw>0){
                                              echo $qry2rs->srvc_provider;
                                          }
                                          else{
                                              echo 'Not Assigned';
                                          }?>
                                       </td>
                                    </tr>
                                    <?php $j++; }//end of else.
                                       $i++; }//end of while. ?>
                                    <?php // Error Message For Record Not Found.
                                       /* if(isset($Error_message))
                                       
                                          {
                                       
                                        echo "<tr align='center'><td colspan='7'> $Error_message </td></tr>";
                                       
                                          }
                                       */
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
      <!-- All Request Tables - call -->
      <script>
         $(document).ready(function() {
         
         $('#mobdetails').DataTable();
         
         })
      </script>
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>