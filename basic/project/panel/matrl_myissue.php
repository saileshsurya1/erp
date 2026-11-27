<?php require_once('../../auth.php'); ?>
<!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>
<?php
   if(isset($_GET['rid'])) // Delete query
   
   {
   
   $id = $_GET['rid'];
   
   $del = "DELETE FROM `prj_mtrl_issue` WHERE `id`=".$id;
   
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
      <title>View Material My Issue Pending Details: Suryam Group</title>
      <link rel="shortcut icon" href="images/favicon.png" />
      <!-- Bootstrap Core CSS -->
     <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
     <!-- MetisMenu CSS -->
     <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
     <!-- Timeline CSS -->
     <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
     <!-- Custom CSS -->
     <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
       <!-- Social Buttons CSS -->
     <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap-social.css" rel="stylesheet">
     <!-- Morris Charts CSS -->
     <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
     <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
     <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    
      <script>
         $(document).ready(function() { 
         
           startclock ();
         
         })
         
      </script>
      <script>
         $(document).ready(function() { 
         
           startclock ();
         
           $('#proid').DataTable();
         
         })
         
      </script>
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
                  <h3 class="fw-bolder">MATERIAL MY ISSUE PENDING DETAILS</h3>
               </div>
            </div>
            <div class="row">
               <!-- Body Starts Here -->    
               <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-info">
                      <div class="panel-heading">
                         <span> 
                           <a href="matrl_myissue.php" class="btn btn-default btn-xs active fw-bolder my-1">Issue Pendings</a>  
                           <a href="vw_material_issue_complete.php" class="btn btn-primary btn-xs fw-bolder my-1">Issue Closed</a> 
                           <a href="mtrl_issue_dtls.php" class="btn btn-success btn-xs fw-bolder my-1">Material Issue Details</a>
                           <a href="mtrl_accep_dtls.php" class="btn btn-warning btn-xs fw-bolder my-1">Material Acceptance Details</a>
                        </span>
                        <span style="float:right;">
                           <!-- <form name='search' method='get'>
                              <input type='text' name='search_by' placeholder='Search Name' autocomplete='off' style="width:95px;" required>
                              
                              <input type='submit' value='Search' class="btn btn-success btn-xs">
                              
                              </form> -->
                        </span>
                      </div>
                      <div class="panel-body p-1">
                        <div class="table-responsive">
                           <table class="table table-striped" id="proid">
                              <thead class="bg-dark">
                                 <tr>
                                    <th>Sl. No</th>
                                    <th>Req No</th>
                                    <th>Req Date</th>
                                    <th>Project Name</th>
                                    <th>Sub Project</th>
                                    <th>Billing Milestone</th>
                                    <th>Requested By</th>
                                    <th>Vendor</th>
                                    <th>Godown</th>
                                    <th>Mat. Status</th>
                                    <th>App. Status</th>
                                    <th>Operations</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                    $pms = $_SESSION['ERP_SESS_ID']; //216
                                    // AND f.`godown_incharge` = '$pms'
                                    
                                    
                                    $test = "SELECT x.`id`, x.`req_no`,x.`date_req`, y.`pname`,z.`spname`, c.`sub_bms`, d.`fullname`, e.`vendor_name`, f.`inventory_name`, f.`godown_incharge`, f.`godown_mngr`, f.`godown_keeper`, x.`first_stage_aprrove` FROM `prj_material_rqst` x, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c, `mstr_emp` d, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`bms` = c.`id` AND x.`sp_id` = z.`id` AND x.`req_by` = d.`id` AND x.`vndr_id` = e.`id` AND x.`godown` = f.`id` AND x.`first_stage_aprrove`='1' ORDER BY x.`created_on` DESC";
                                    
                                    $result = mysqli_query($con,$test); 
                                    
                                    $i=1; 
                                    
                                    while($fetchp=mysqli_fetch_object($result))
                                    
                                    {
                                        if($pms == $fetchp->godown_incharge ||$pms == $fetchp->godown_mngr ||$pms == $fetchp->godown_keeper ||$pms == 74){
                                    
                                        $reqt = mysqli_query($con,"SELECT SUM(y.`reqd_qty`) as req_total FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`req_no` = $fetchp->req_no AND x.`unique_id` = y.`unique_id` ");
                                    
                                            $freqt = mysqli_fetch_object($reqt);
                                    
                                            $smt = $freqt->req_total;
                                    
                                    
                                    
                                            $isst = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as ist FROM prj_mtrl_issue x,prj_mtrl_issue_details y WHERE y.`reqno` = $fetchp->req_no and x.`unique_id`=y.`unique_id` AND  x.`first_stage_aprrove`!=3 ");
                                    
                                            $fisst = mysqli_fetch_object($isst);
                                    
                                            $imt = $fisst->ist;
                                    
                                    
                                    
                                            if($imt == 0){
                                    
                                                
                                    
                                                $val= "<b style='color:red'>Pending</b>";
                                    
                                            }
                                            else if($smt == $imt){
                                    
                                               
                                    
                                                $val= "<b style='color:green'>Completed</b>";
                                    
                                            } else{
                                    
                                                $val= "<b style='color:orange'>In Progress</b>";
                                    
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
                                       <a href="vw_mtrl_rqst.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs">
                                       <b>View</b>
                                       </a>
                                       <!-- <a href="edit_receipt.php?id=<?php //echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                                       <!-- <a href="vw_material_issue.php?rid=<?php echo $i; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a> -->
                                       <?php if($smt != $imt){ ?>
                                       <a href="material_issue.php?req_id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs">
                                       <b>Material Issue</b>
                                       </a>
                                       <?php } ?>
                                    </td>
                                 </tr>
                                 <?php $i++; } } ?>
                                 <?php // Error Message For Record Not Found.
                                    if(isset($Error_message))
                                    
                                      {
                                    
                                    echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
                                    
                                      }
                                    
                                    ?>
                              </tbody>
                           </table>
                        </div>
                      </div>
                  </div>
               </div>
            </div>
         </section>
      </div>
         <!-- /#page-wrapper -->
         <center> <?php require_once('../../footer.php'); ?> </center>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
   </body>
</html>