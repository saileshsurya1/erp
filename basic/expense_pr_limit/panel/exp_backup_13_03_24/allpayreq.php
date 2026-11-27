<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>All Payment Request : Suryam Group</title>
      
      <!-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
       <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">

      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../../images/favicon.png" />
      <!-- Data tables-->
      <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
      <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
         
           startclock ();
         
         })
         
      </script>
      <script>
         $(document).ready(function () {
           //Pagination numbers
           $('#dlrtbl').DataTable({
             "pagingType": "simple_numbers"
           });
         });
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <h4 class="page-header alert-success p-3">All Payment Request</h4>
                  </div>
               </div>
             
               <div class ="row">
                  <div class="col-lg-12 col-md-12">
                     <div class="panel panel-default">
                        <div class="panel-heading p-3">
                        </div>
                        <div class="panel-body p-2">
                           <div class="table-responsive">
                              <table id="dlrtbl" class="table table-striped table-bordered">
                                 <thead class="bg-info">
                                    <tr>
                                       <?php
                                          $session_id =$_SESSION['ERP_SESS_ID']; ?>
                                       <th>Sl. No.</th>
                                       <th>Request No.</th>
                                       <th>Request By</th>
                                       <th>Request for</th>
                                       <th>Total Amount</th>
                                       <th>Purpose</th>
                                       <th>Request Date</th>
                                       <th>Status</th>
                                       <th>Status Details</th>
                                       <th>Operations</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php            
                                       $enteredid=$_SESSION['ERP_SESS_ID'];
                                       //$result = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,  a.`fullname`,    b.`pname` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id`  AND x.`status`='1' order by x.`id` desc");
                                       $result = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,x.`amt_range_id`,x.`nxt_aprvl_stage`,  a.`fullname`,    b.`pname` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id`  AND x.`status`='1' order by x.`id` desc");
                                       $total_results = mysqli_num_rows($result); 
                                       $st=1;
                                       while($fetch=mysqli_fetch_object($result))  
                                       { ?>
                                    <tr>
                                       <td><?php echo $st; ?></td>
                                       <td><?php echo $fetch->req_no; ?></td>
                                       <?php
                                          $requestno=$fetch->req_no;
                                          $sqlqwerty=mysqli_query($con,"SELECT x.fullname from `mstr_emp` x ,`exp_payment_request` y where x.id=y.req_by and y.req_no='$requestno' and x.status='1'");
                                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          ?>
                                       <td><?php  echo $fetchqwerty->fullname; ?></td>
                                       <td><?php echo $fetch->fullname; ?></td>
                                       <!-- <td><?php // if($fetch->req_for_emp_code==0){ echo "NA";}else{ echo $fetch->req_for_emp_code;} ?></td>  -->
                                       <td>&#x20B9; <?php echo $fetch->total_amount; ?></td>
                                       <td><?php echo $fetch->purpose; ?></td>
                                       <td><?php echo date("Y-m-d",strtotime($fetch->created_on)); ?></td>
                                       <!-- <td><?php echo $fetch->d_rcr_balnc; ?></td> -->
                                       <td><?php if ($fetch->is_approve_show == 1) { echo "<span style='color: #0f6d69;'>Request Raised</span>"; } if ($fetch->is_approve_show == 2) { echo "<span style='color: #305837bf;'>Awaiting Approval</span>"; }if ($fetch->is_approve_show == 3) { echo "<span style='color: #10e034f7;'>Approved</span>"; }if ($fetch->is_approve_show == 4) { echo "<span style='color: #9da706;'>Hold</span>"; }if ($fetch->is_approve_show == 5) { echo "<span style='color: #af750b;'>Object</span>"; }if ($fetch->is_approve_show == 6) { echo "<span style='color: #ff0000f7;'>Reject</span>"; } ?>
                                       </td>
                                      <td>
                                        <?php
                                          $expenditure = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `exp_pyrq_aprvl_rcrd` x,`mstr_emp` y WHERE exp_pyrq_id='$fetch->id'  and x.`aprvr_id`=y.`id` ORDER BY x.`id` DESC LIMIT 1");
                                          $apprvrcd=mysqli_fetch_object($expenditure);

                                        if ($fetch->is_approve_show == 1 || $fetch->is_approve_show == 2) {
                                          $apprvchk = mysqli_query($con,"SELECT GROUP_CONCAT(x.fullname) AS frstemp ,y.* from `mstr_emp` x ,`exp_pyrq_payaprv_emp` y where x.id IN(y.pyrq_empnm) AND `pyrq_amtid`='$fetch->amt_range_id' AND `pyrq_stage`='$fetch->nxt_aprvl_stage'");
                                          $apprvdata=mysqli_fetch_object($apprvchk);
                                          echo "<span style='color: #0f6d69;'>Pending With ".$apprvdata->frstemp."</span>";

                                        }if($fetch->is_approve_show == 3){
                                          echo "<span style='color: #0f6d69;'>Approved by ".$apprvrcd->fullname."</span>";
                                        }if($fetch->is_approve_show == 4){
                                          echo "<span style='color: #0f6d69;'>Hold by ".$apprvrcd->fullname."</span>";
                                        }if($fetch->is_approve_show == 5){  
                                          echo "<span style='color: #0f6d69;'>Object by ".$apprvrcd->fullname."</span>";
                                        }if($fetch->is_approve_show == 6){
                                          echo "<span style='color: #0f6d69;'>Reject by ".$apprvrcd->fullname."</span>";
                                        }
                                        ?>
                                      </td>
                                       <th class="text-center">
                                          <a href="viewpayreq.php?id=<?php echo $fetch->id; ?>" class="text-decoration-none">
                                             <button type="button" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> View</button>
                                          </a>
                                       </th>
                                     
                                    </tr>
                                    <?php 
                                       $st++;
                                       }
                                       // Error Message For Record Not Found.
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
         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->     
      <script src="../../js/startmin.js"></script>
   </body>
</html>