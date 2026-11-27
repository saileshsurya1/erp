<?php 
   require_once('../../auth.php'); 
   require_once('../../authadmin.php');
   require_once('../../config.php');
   include_once('../../approvalmatrixfunction.php');
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Payment Request : Suryam Group</title>

      <!-- Bootstrap Core CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->

      <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- Custom CSS -->
       <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <!--Clock-->
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script>
         $(document).ready(function() {
           $('#payReqs').DataTable({
             pagingType: "full_numbers",
             stateSave: true
           }); 
         });
      </script>
   </head>

   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h4 class="page-header alert-success p-3 mb-2">My Payment Requests</h4><!-- D -->
                  </div>
               </div>
               <!-- /.row -->
               <div class="row">
                  <!-- Body Starts Here -->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default tabbed-panel">
                        <div class="clearfix panel-heading">
                           <div class="panel-title pull-left">
                              <button onClick='javascript:location.href="<?php echo SITE_URL; ?>/basic/finance/addpayrequest.php"' class="btn btn-success fw-bolder">ADD PAYMENT REQUEST</button>
                           </div>
                           <div class="pull-right pt-1">
                              <button class="btn btn-secondary active fw-bolder">My Requests</button>
                              <a href="mngpayrequest.php" class="btn btn-danger btn-xs">All Requests</a>
                           </div>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body ppanel">
                           <div class="table-responsive p-1">
                              <table class="table table-striped table-bordered" id="payReqs">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th>#</th>
                                       <th>Request Number</th>
                                       <th>Request Date</th>
                                       <th>Request For</th>
                                       <th>Request Amount</th>
                                       <th>Request By</th>
                                       <th>Creditor Name</th>
                                       <th>Project Name</th>
                                       <th>Status</th>
                                       <th>Status Details</th>
                                       <th>Operations</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $result = mysqli_query($con,"SELECT x.*, x.id as reqid, y.fullname, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`reqbyid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' ORDER BY x.`id` DESC");
                                       
                                       $i = 1;
                                       while($fetch=mysqli_fetch_object($result))
                                       {?>
                                    <?php if ($fetch->payreqfor == "Others") {?>
                                       <tr class="bg-org">
                                       <?php }else{?>
                                           <tr>
                                       <?php }?>
                                       <td style="vertical-align: middle;"><?php echo $i; ?></td>
                                       <td style="vertical-align: middle;">
                                          <?php 
                                             if ($fetch->is_multiple_prnum == 0) {
                                               echo $fetch->pr_num;
                                             }
                                             else {
                                               $prnums = explode('#', $fetch->pr_num);
                                               // foreach ($prnums as $key => $value) {
                                               //   echo "<li>".$value."</li>";
                                               // }
                                               echo $prnums[0].' - '.end($prnums);
                                             }?>
                                       </td>
                                       <td style="vertical-align: middle;"><?php echo $fetch->payreqdt; ?></td>
                                       <td style="vertical-align: middle;"><?php echo $fetch->payreqfor; ?></td>
                                       <td style="vertical-align: middle;">
                                          <?php 
                                             // if ($fetch->payreqfor == "Vendor") {
                                             //   $prid = $fetch->id;
                                             //   // $reqnm = $fetch->reqnum;
                                             //   $vndrqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_vendor` WHERE `payreq_id`='$prid'");
                                             //   $fchvndr = mysqli_fetch_object($vndrqr);
                                             //   $vndrid = $fchvndr->id;
                                             //   $fnlamtqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_vendor_subprj` WHERE `vndr_req_id`='$vndrid'");
                                             //   $fchfamt = mysqli_fetch_object($fnlamtqr);
                                             //   echo "&#8377; ".$fchfamt->req_amt;
                                             // }
                                             ?>
                                          <?php echo "&#8377; ".$fetch->payreq_amt; ?>
                                       </td>
                                       <td style="vertical-align: middle;"><?php echo $fetch->fullname; ?></td>
                                       <?php 
                                          if ($fetch->payreqfor == "Supplier") {
                                            $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                            $fthsplr = mysqli_fetch_object($splrqr);
                                          
                                            $cre_to = $fthsplr->supplier_name;
                                            $prjname = $fthsplr->pname;
                                          
                                          }elseif ($fetch->payreqfor == "Vendor") {
                                            //Get job order type 
                                              $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$fetch->order_num'");
                                              $jobdtls = mysqli_fetch_object($jobreqdtls);
                                              $job_type = $jobdtls->joborder_type;
                                              if($job_type == 1){
                                                $bmstable = 'prj_sub_bms';
                                              }elseif($job_type == 2 || $job_type == 3){
                                                $bmstable = 'prj_sub_bms_rate';
                                              }
                                            // end 
                                            $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                              $fthvndrs = mysqli_fetch_object($vnqr);
                                          
                                            $cre_to = $fthvndrs->vendor_name;
                                            $prjname = $fthvndrs->pname;
                                          }elseif ($fetch->payreqfor == "Transporter") {
                                            $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                  $fthtrns = mysqli_fetch_object($tnsprtqr);
                                                  $cre_to = $fthtrns->transport_name;
                                                  $prjname = $fthtrns->pname;
                                          
                                          }elseif ($fetch->payreqfor == "GST") {
                                            
                                            $cre_to = "Not Available";
                                            $prjname = "Not Available";
                                          
                                          }elseif ($fetch->payreqfor == "Withdraw") {
                                            $cre_to = "Not Available";
                                            $prjname = "Not Available";
                                          
                                          }elseif ($fetch->payreqfor == "Collection") {
                                            $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                            $fthcln = mysqli_fetch_object($clnqr);
                                            $cre_to = $fthcln->companynm;
                                            $prjname = "Not Available";
                                          
                                          }elseif ($fetch->payreqfor == "Rent") {
                                            $cre_to = "Show In View Section";
                                            $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                            $fthtrns = mysqli_fetch_object($rentprtqr);
                                            $prjname = $fthtrns->pname;
                                          }
                                          
                                          # Coded by Amit Mishra on 22-08-2022
                                          elseif ($fetch->payreqfor=="Operator")
                                          {
                                            $cre_to = "Operator";
                                            $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                                            $fthtrns = mysqli_fetch_object($prjqry);
                                            $prjname = $fthtrns->spname;
                                          }
                                          
                                          elseif ($fetch->payreqfor == "Others") {
                                          /*$othrqr = mysqli_query($con, "SELECT x.*, y.subtypenm FROM `fin_payment_request_others` x, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id` AND x.`payreq_id`='$fetch->pay_request_id'");*/
                                          $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                          $fthothr = mysqli_fetch_object($othrqr);
                                              if ($fthothr->prtclr != 0) {
                                                $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                                                $res = mysqli_fetch_object($sql);
                                                $lnkwith=$res->lnkwith;
                                                $col_nm=$res->col_nm;
                                          
                                                $prclrid = $fthothr->prtclr;
                                                $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                                                $fthprtclr = mysqli_fetch_object($gtprtclr);
                                               $cre_to = $fthprtclr->$col_nm;
                                              }
                                              else {
                                                $cre_to = "Not Available";
                                              }
                                          
                                            $prjname = $fthothr->pname ? $fthothr->pname : "Not Available";
                                          
                                          }
                                          ?>
                                       <td style="vertical-align: middle;"> <?php echo $cre_to; ?> </td>
                                       <td style="vertical-align: middle;"> <?php echo $prjname; ?> </td>
                                       <td style="font-weight: bolder; vertical-align: middle;">
                                         <?php 
                                             $stat = $fetch->payreq_status;
                                             $request = $fetch->payreqfor;
                                             payliststatus($con,$request, $stat);
                                             ?>
                                       </td>
                                       <td>
                                           <?php 
                                           $stat = $fetch->payreq_status;
                                           $request = $fetch->payreqfor;
                                           payliststatuswith($con, $request, $stat);
                                           ?>
                                       </td>
                                       <td nowrap style="vertical-align: middle;">
                                          <?php 
                                             if ($fetch->payreq_status == 1)
                                             {?>
                                          <a href="addpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                          <?php 
                                             } 
                                             
                                             if($fetch->payreqfor=='Operator'){
                                               echo "<a href='viewoptrpayrequest.php?id=$fetch->reqid' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>";
                                             }
                                             else{?>
                                          <a href="vwpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                          <?php
                                             }
                                             ?>
                                          <!-- <a href="vwpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a> -->
                                       </td>
                                    </tr>
                                    <?php 
                                       $i++; 
                                       } ?>
                                 </tbody>
                              </table>
                           </div>
                           <!-- /.table-responsive -->
                        </div>
                        <!-- /.panel-body -->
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

      <!-- Metis Menu Plugin JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script> 
   </body>
</html>