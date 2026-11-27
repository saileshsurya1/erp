<?php require_once('../../auth.php'); ?>
<!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>
<?php
   if(isset($_GET['rid'])) // Delete query
   {
   $id = $_GET['rid'];
   $del = "DELETE FROM `prj_material_rqst` WHERE `id`=".$id;
   $delsql = mysqli_query($con , $del);
   
   if($delsql) { $delmsg="Record Deleted Successfully."; }
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>View Material Pending Details: Suryam Group</title>
      <link rel="shortcut icon" href="images/favicon.png" />
      <!-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">
      <link href="../../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../../css/morris.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
      <!-- Social Buttons CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <!-- ----------------------DataTables CSS Deenabandhu-------------------->
      <link rel="stylesheet" href="<?php echo SITE_URL; ?>/basic/css/bootstrap-datetimepicker.min.css">

   <!--<link href="<?php echo SITE_URL; ?>/basic/css/dataTables/dataTables.bootstrap.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/dataTables/dataTables.responsive.css" rel="stylesheet"> -->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- -----------------End DataTables CSS Deenabandhu----------------------->
      <!-- select2 CDN-->
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <!--End select2 CDN-->
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <style type="text/css">
         table.dataTable thead>tr>th.sorting {
               cursor: pointer;
               position: relative;
               padding: 1px 6px 10px 3px;
            }
      </style>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h3 class="alert-success p-3">MATERIAL PENDING DETAILS</h3>
                  </div>
               </div>
               <div class="row">
                  <!-- Body Starts Here -->    
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?> 
                  <?php if(isset($_GET['msg'])) { echo "<i style=color:#D71313;>".$_GET['msg']."</i>"; } ?>   
                  <div class="col-lg-12">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <span></span>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-striped" id="proid">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th>Sl. No</th>
                                       <th>Req No</th>
                                       <th>Req Date</th>
                                       <th>Project Name</th>
                                       <th>Sub Project</th>
                                       <th>Billing Milestone</th>
                                       <th>Requested By</th>
                                       <th>Vendor</th>
                                       <th>Godown</th>
                                       <th>Type</th>
                                       <th>Mat. Status</th>
                                       <th>App.Status</th>
                                       <th>Operations</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $entryemp=array();
                                         $slq2=mysqli_query($con,"SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y , hr_location z WHERE ref_id = 0 AND x.emp_name = y.id AND x.`location_id`=z.`id` AND y.status='1' AND (x.department_id='6' OR x.department_id='10') AND z.`loc_type`='office'  UNION (SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.`location_id`=z.`id` AND y.status='1' AND (x.department_id='6' OR x.department_id='10') AND z.`loc_type`='office')");
                                         if(mysqli_num_rows($slq2)>0)
                                         {
                                             while($rows=mysqli_fetch_assoc($slq2)){
                                              $entryemp[]  = $rows['empID'];
                                              }
                                         }
                                         array_push($entryemp,"826");
                                       
                                      if (in_array($_SESSION['ERP_SESS_ID'], $entryemp)) 
                                        {
                                          //$search_by = mysqli_real_escape_string($con,$_GET['search_by']);
                                          $pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection
                                          $result = mysqli_query($con,"SELECT x.`id`, x.`req_no`,x.`date_req`, y.`pname`,z.`spname`, c.`sub_bms`, d.`fullname`, e.`vendor_name`, f.`inventory_name`,x.`created_on`,x.`first_stage_aprrove`,x.`matrl_status` FROM `prj_material_rqst` x, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c, `mstr_emp` d, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`bms` = c.`id` AND x.`sp_id` = z.`id` AND x.`req_by` = d.`id` AND x.`vndr_id` = e.`id` AND x.`godown` = f.`id` AND x.`first_stage_aprrove`='0' ORDER BY x.`created_on`");
                              
                                        }
                                          
                                       $i=1; 
                                           while($fetchp=mysqli_fetch_object($result))
                                             {
                                               $reqt = mysqli_query($con,"SELECT SUM(y.`reqd_qty`) as req_total FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`req_no` = $fetchp->req_no AND x.`unique_id` = y.`unique_id` ");
                                                   $freqt = mysqli_fetch_object($reqt);
                                                   $smt = $freqt->req_total;
                                       
                                                   $isst = mysqli_query($con,"SELECT SUM(issued_qty) as ist FROM prj_mtrl_issue_details WHERE reqno = $fetchp->req_no ");
                                                   $fisst = mysqli_fetch_object($isst);
                                                   $imt = $fisst->ist;
                                       
                                                   if($smt == $imt){
                                                       //continue;
                                                       $val= "<b style='color:green'>Completed</b>";
                                                   } else{
                                                       if($fetchp->first_stage_aprrove == '1'){
                                                           $val= "<b style='color:orange'>In Progress</b>";
                                                        }
                                                        
                                                        else if($fetchp->first_stage_aprrove == '3'){
                                                           
                                                           $val= "<b style='color:red'>Rejected</b>";
                                                        }
                                                        else{
                                       
                                                           $val= "<b style='color:orange'>Pending</b>";
                                                        }
                                                   }
                                       ?>
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><?php echo $fetchp->req_no; ?></td>
                                       <td><?php echo $fetchp->date_req; ?></td>
                                       <td><?php echo $fetchp->pname; ?></td>
                                       <td><?php echo $fetchp->spname; ?></td>
                                       <td><?php echo $fetchp->sub_bms; ?></td>
                                       <td><?php echo $fetchp->fullname; ?></td>
                                       <td><?php echo $fetchp->vendor_name; ?></td>
                                       <td><?php echo $fetchp->inventory_name; ?></td>
                                       <td><?php 
                                              if($fetchp->matrl_status == '0'){
                                                 echo "<b style='color:green;'>Normal</b>";
                                                }if($fetchp->matrl_status == '1'){
                                                echo "<b style='color:red;'>Additional</b>";
                                                 }?>
                                        </td>
                                       <td>
                                          <?php
                                             echo $val;
                                             ?>
                                       </td>
                                       <td><?php 
                                          if($fetchp->first_stage_aprrove == '1'){
                                                     echo "<b style='color:green;'>Approved</b>";
                                                   }
                                                     if($fetchp->first_stage_aprrove == '2'){
                                                     echo "<b style='color:orange;'>Recheck</b>";
                                                   }
                                                   if($fetchp->first_stage_aprrove == '0'){
                                                     echo "<b style='color:orange;'>Pending</b>";
                                                   }
                                                    
                                                   if($fetchp->first_stage_aprrove == '3'){
                                                     echo "<b style='color:red;'>Rejected </b>";
                                                   } 
                                          ?></td>
                                       <td nowrap>
                                          <a href="vw_mtrl_rqst.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                          <!-- <a href="edit_receipt.php?id=<?php //echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                                          <!-- <a href="vw_material_request.php?rid=<?php echo $i; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a> -->
                                       </td>
                                    </tr>
                                    <?php $i++; } ?>
                                    <?php // Error Message For Record Not Found.
                                       if(isset($Error_message))
                                         {
                                       echo "<tr align='center'><td colspan='10'> $Error_message </td></tr>";
                                         }
                                       ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <!-- /.panel -->
                  </div>
                  <!-- //Body Ends Here -->      
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->

         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
       <script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
      <!--------------Script for Date timepicker------------------------------->
        <script src="<?php echo SITE_URL;?>/basic/js/moment-with-locales.min.js"></script>
        <script src="<?php echo SITE_URL;?>/basic/js/bootstrap-datetimepicker.min.js"></script>
        <script src="<?php echo SITE_URL;?>/basic/js/main.js"></script>
     <!-----------End Script for Date timepicker------------------------------->
      <!-- DataTables JavaScript -->
   <!--<script src="<?php echo SITE_URL;?>/basic/js/dataTables/jquery.dataTables.min.js"></script>
      <script src="<?php echo SITE_URL;?>/basic/js/dataTables/dataTables.bootstrap.min.js"></script> -->

       <script>
         $(document).ready(function() { 
              startclock ();
              $('#proid').DataTable();
         })
      </script>
   </body>
</html>