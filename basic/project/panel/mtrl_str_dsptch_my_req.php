<?php require_once('../../auth.php'); ?>
<?php require_once('../../new_header.php'); ?>
<?php
   // require_once('../../config.php'); 

    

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



      <title>Store to Store MY Request Details: Suryam Group</title>

      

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

                           <a href="mtrl_str_dsptch_my_req.php" class="btn btn-default btn-md active"><b>My Requests</b></a>  

                           <a href="mtrl_str_dsptch_my_req_closed.php" class="btn btn-success btn-xs"><b> Closed</b></a> 

                           <a href="mtrl_str_dsptch_my_req_reject.php" class="btn btn-danger btn-xs"><b>Rejected</b></a>

                           </span>

                        </div>

                        <div class="panel-body">

                           <div class="table-responsive">

                              <table class="table table-striped" id="proid">

                                 <thead class="bg-dark">

                                    <tr>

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

                                       WHERE prj_str_dispatch_req_svp.dispatchReq_by = '".$_SESSION['ERP_SESS_ID']."'";

                                       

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

                     </div>

                     <!-- /.panel -->

                  </div>

                  <!-- //Body Ends Here -->      

               </div>

            </section>

         </div>

         <?php require_once('../../new_footer.php'); ?>

      