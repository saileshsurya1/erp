<?php 
   require_once('../../auth.php'); 
    require_once('../../config.php'); 
    
    if(isset($_POST['statChanger'])){
   
     $sql1="UPDATE `prj_str_dispatch_req_svp` SET `dispatchReq_stat`='".$_POST['status']."' WHERE `dispatchReq_id`='".$_POST['reqNo']."'";
     $query1 = mysqli_query($con , $sql1);
   
     if($query1) { 
       $id=time();
       $created_at = date('Y-m-d H:i:s');
       $sql2="INSERT INTO `prj_str_dispatch_req_stat_svp`(`dispReqStat_id`, `dispReqStat_reqNo`, `dispReqStat_by`, `dispReqStat_stat`, `dispReqStat_msg`, `created_at`)
       VALUES ('$id','".$_POST['reqNo']."','".$_SESSION['ERP_SESS_ID']."','".$_POST['status']."','".$_POST['message']."','$created_at')";
       $query2 = mysqli_query($con , $sql2);
     }
   
     if($query2) { 
       echo '
       <script type="text/javascript">
         alert("Request Status Updated Successfully");
         window.location.href = "mtrl_str_dsptch_my_req.php";
       </script>
       ';
     }
   
    }
    
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Store to Store MY Request Details: Suryam Group</title>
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
      <!-- Social Buttons CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap-social.css" rel="stylesheet">
       <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <!-- ----------------------DataTables CSS Deenabandhu-------------------->
      <link rel="stylesheet" href="<?php echo SITE_URL; ?>/basic/css/bootstrap-datetimepicker.min.css">
      <link href="<?php echo SITE_URL; ?>/basic/css/dataTables/dataTables.bootstrap.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/dataTables/dataTables.responsive.css" rel="stylesheet">
      <!-- -----------------End DataTables CSS Deenabandhu----------------------->
      <!-- DATETIMEPICKER CDNs -->
         <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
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
      <script>
         $(function () {
         $('#datetimepicker1').datetimepicker({
             format:'YYYY-MM-DD',
             widgetPositioning:{
                 horizontal: 'auto',
                 vertical: 'bottom'
             }
         });
         });
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">       
            <?php require_once('../../header.php'); // include Header Portion ?>       
            <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h3 class="alert-success p-3">STORE TO STORE MY REQUEST DETAILS</h3>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <span>
                           <button onclick="javascript:location.href='str_to_str_dsptch.php'" class="btn btn-info btn-xs fw-bolder">RAISE REQUEST</button>
                           <a href="mtrl_str_dsptch_my_req.php" class="btn btn-info btn-xs fw-bolder"><b>My requests</b></a>  
                           <a href="mtrl_str_dsptch_my_req_closed.php" class="btn btn-success btn-xs"><b> Closed</b></a> 
                           <a href="mtrl_str_dsptch_my_req_reject.php" class="btn btn-default btn-md active"><b>Rejected</b></a>
                           </span>
                        </div>
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-striped" id="proid">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th>Sl. No</th>
                                       <th>Req No</th>
                                       <th>Date</th>
                                       <th>Req By</th>
                                       <th>From Store</th>
                                       <th>To Store</th>
                                       <th>Mat. Status</th>
                                       <th>App. Status</th>
                                       <th>Operations</th>
                                    </tr>
                                 </thead>

                                 <tbody>
                                    <?php
                                       $sql ="SELECT prj_str_dispatch_req_svp.*,mstr_emp.fullname, A.inventory_name as FromStore, B.inventory_name as ToStore FROM prj_str_dispatch_req_svp 
                                       INNER JOIN mstr_emp ON prj_str_dispatch_req_svp.dispatchReq_by = mstr_emp.id
                                       INNER JOIN prj_inventory A ON prj_str_dispatch_req_svp.dispatchReq_fromStr = A.id
                                       INNER JOIN prj_inventory B ON prj_str_dispatch_req_svp.dispatchReq_toStr = B.id
                                       WHERE prj_str_dispatch_req_svp.dispatchReq_by = '".$_SESSION['ERP_SESS_ID']."'  AND prj_str_dispatch_req_svp.dispatchReq_stat='3'";
                                       
                                       $res = mysqli_query($con,$sql);
                                       $i = 0;
                                       while($row = mysqli_fetch_assoc($res)){ $i++;
                                       ?>
                                    <tr>
                                       <td><?= $i ?></td>
                                       <td><?=$row['dispatchReq_id']?></td>
                                       <td><?=$row['dispatchReq_date']?></td>
                                       <td><?=$row['fullname']?></td>
                                       <td><?=$row['FromStore']?></td>
                                       <td><?=$row['ToStore']?></td>
                                       <td> Pending </td>
                                       <td>
                                          <?php 
                                             if($row['dispatchReq_stat'] == 1) {echo "Approved";}
                                             else if($row['dispatchReq_stat'] == 0) {echo "Pending";}
                                             else if($row['dispatchReq_stat'] == 3) {echo "rejected";}
                                             else {echo "In-Progress";}
                                             ?>
                                       </td>
                                       <td>
                                          <button type="button" class="btn btn-info"  onclick="javascript:location.href = 'vw_str_disp_req.php?reqNo=<?=$row['dispatchReq_id']?>';">View</button> 
                                          <?php 
                                             $firstStageAppr = array("605");
                                             $finalStageAppr = array("2","605");
                                             // if($row['dispatchReq_stat'] == 0) {echo ' <button class="btn btn-warning">Edit</button> ';}
                                             if($row['dispatchReq_stat'] == 0 && in_array($_SESSION['ERP_SESS_ID'], $finalStageAppr)) {
                                             ?>
                                          <button type="button" class="btn btn-success" data-toggle="modal" data-target="#statModal<?=$row['dispatchReq_id']?>_final">
                                          Action
                                          </button>
                                          <?php } if($row['dispatchReq_stat'] == 2 && in_array($_SESSION['ERP_SESS_ID'], $finalStageAppr)) { ?>
                                          <?php } ?>
                                       </td>
                                    </tr>
                                    <!-- The Modal -->
                                    <div class="modal fade" id="statModal<?=$row['dispatchReq_id']?>_final">
                                       <div class="modal-dialog">
                                          <div class="modal-content">
                                             <!-- Modal Header -->
                                             <div class="modal-header">
                                                <h4 class="modal-title">Update Request Status</h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                             </div>
                                             <!-- Modal body -->
                                             <div class="modal-body">
                                                <form method="post">
                                                   <input type="hidden" value="<?=$row['dispatchReq_id']?>" name="reqNo">
                                                   <div class = "form-group">
                                                      <label for = "exampleInputEmail1">Status</label>
                                                      <select class= "form-control" name="status">
                                                         <option value="1">Approve</option>
                                                         <option value="3">Reject</option>
                                                      </select>
                                                   </div>
                                                   <div class = "form-group">
                                                      <label for = "exampleInputEmail1">Message</label>
                                                      <textarea class = "form-control" name="message" required></textarea>
                                                   </div>
                                                   <button type = "submit" class = "btn btn-primary" name="statChanger">Sign In</button>
                                                </form>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <?php } ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                        <!-- /.panel-body -->
                     </div>
                  </div>    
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
      <script src="<?php echo SITE_URL;?>/basic/js/dataTables/jquery.dataTables.min.js"></script>
      <script src="<?php echo SITE_URL;?>/basic/js/dataTables/dataTables.bootstrap.min.js"></script>
   </body>
</html>