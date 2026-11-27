<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php'); ?>
<?php include_once('../../approvalmatrixfunction.php'); ?>
<!--
::Page Nomenclature::
# Module Name: Finance Module
# Page Name: mngfoodexpense.php
# About Page: This page is used to show  fooding expense rate details.
# Creation By: Jyotsnamayee Nayak
# Creation Date: 2023-02-04
# Modification By:
# Modification Date:
# Linked Page(s): mngfoodexpense.php
# Database Tables: fin_food_expense_details ,fin_food_expense_details_prev
-->
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url = 'finance/foodingrates/mngfoodexpense.php';
$menuid = getMenuById($con,$url);// provide menu id

if(isset($_GET['types'])){
   $pendingtypes = $_GET['types'];
}else{
   $pendingtypes = '';
}
$result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname`
FROM `fin_food_expense_details` x
LEFT JOIN `hr_location` y ON x.`location`=y.`id`
LEFT JOIN `prj_organisation` z ON x.`organization`=z.`id`
LEFT JOIN `mstr_emp` a ON x.`created_by`=a.`id`
WHERE x.`id`='" . $_GET['id'] . "'");
$all_fetch = mysqli_fetch_object($result);
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Food Expenses : Suryam Group</title>
   <!-- Bootstrap Core CSS -->
   <link href="../../css/bootstrap.min.css" rel="stylesheet">
   <!-- MetisMenu CSS -->
   <link href="../../css/metisMenu.min.css" rel="stylesheet">
   <!-- Timeline CSS -->
   <link href="../../css/timeline.css" rel="stylesheet">
   <!-- Custom CSS -->
   <link href="../../css/startmin.css" rel="stylesheet">
   <!-- Morris Charts CSS -->
   <link href="../../css/morris.css" rel="stylesheet">
   <!-- Custom Fonts -->
   <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
   <!-- jQuery -->
   <script src="../../js/jquery.min.js"></script>
   <!-- Bootstrap Core JavaScript -->
   <script src="../../js/bootstrap.min.js"></script>
   <link rel="shortcut icon" href="images/favicon.png" />
   <!--Clock-->
   <script src="../../js/clock.js" type="text/javascript"></script>
   <link href="../../css/custom-menu.css" rel="stylesheet">
   <script src="https://unpkg.com/sweetalert2@7.8.2/dist/sweetalert2.all.js"></script>

   <!--//Clock-->
   <script>
      $(document).ready(function() {
         startclock();
         $('.approve').on('click', function(event) {
            $('#approveform').toggle('show');
            $('#recheckform').hide();
            $('#cancelrateform').hide();
         });
         $('.recheck').on('click', function(event) {
            $('#recheckform').toggle('show');
            $('#approveform').hide();
            $('#cancelrateform').hide();
         });
         $('.cancelrate').on('click', function(event) {
            $('#cancelrateform').toggle('show');
            $('#recheckform').hide();
            $('#approveform').hide();
         });
         $('#approvesubmit').click(function() {
            var msg = $('#message').val();
            var apprdate = $('#apprv_date').val();
            var foodid = $('#foodid').val();
            var menu_id = $('#menu_id').val();
            var aprform = $('#approveformdata');
            if (msg == '') {
               $('#message').css("border", "2px solid #ec1313");
               $('#message').focus();
               $('#emessage').html(" Enter Message !");
               $('#errormessage').show().delay(6000).fadeOut();
               return false;
            }
            if (apprdate == '') {
               $('#apprv_date').css("border", "2px solid #ec1313");
               $('#apprv_date').focus();
               $('#edate').html(" Select Date !");
               $('#errordate').show().delay(6000).fadeOut();
               return false;
            } else {
               $.ajax({
                  url: "ajax_foodingratelist.php",
                  //   data: {
                  //     'msg': msg,'apprdate': apprdate,'foodid' : foodid,'menu_id':menu_id,'action': 'approve'
                  //   },
                  data: aprform.serialize() + "&action=approve",
                  type: 'POST',
                  success: function(data) {
                     if (data == 1) {
                        swal({
                           title: 'FOOD RATE!',
                           text: 'Successfully Approved !',
                           type: 'success',
                           confirmButtonColor: '#27934b',
                           confirmButtonText: 'Ok'
                        }).then((result) => {
                           if (result.value == true) {
                              <?php  if(isset($_GET['types'])){ ?>
                              window.location.href = '../../approvals/pendingapprovals.php';
                                 <?php } else { ?>
                              window.location.href = 'mngfoodexpense.php';
                              <?php } ?>
                           }
                        });
                     }
                  }
               });
            }
         });
         $('#cancelapprove').on('click', function(event) {
            $('#approveform').hide();
         });
         $('#rechecksubmit').click(function() {
            var msg = $('#rchkmessage').val();
            var foodid = $('#rcfoodid').val();
            // var remark = $('#rcremark').val();
            var stageno = $('#rcstageno').val();
            if (msg == '') {
               $('#rchkmessage').css("border", "2px solid #ec1313");
               $('#rchkmessage').focus();
               $('#ercmessage').html(" Enter Message !");
               $('#errorrcmessage').show().delay(6000).fadeOut();
               return false;
            } else {
               $.ajax({
                  url: "ajax_foodingratelist.php",
                  data: {
                     'msg': msg,
                     'foodid': foodid,
                     'action': 'recheck',
                     // 'remark' : remark,
                     'stageno':stageno
                  },
                  type: 'POST',
                  success: function(data) {
                     alert(data);
                     if (data == 1) {
                        swal({
                           title: 'FOOD RATE!',
                           text: 'Successfully Updated !',
                           type: 'success',
                           confirmButtonColor: '#27934b',
                           confirmButtonText: 'Ok'
                        }).then((result) => {
                           if (result.value == true) {
                              <?php  if(isset($_GET['types'])){ ?>
                              window.location.href = '../../approvals/pendingapprovals.php';
                                 <?php } else { ?>
                              window.location.href = 'mngfoodexpense.php';
                              <?php } ?>
                           }
                        });
                     }
                  }
               });
            }
         });
         $('#cancelrecheck').on('click', function(event) {
            $('#recheckform').hide();
         });

         $('#cancelratesubmit').click(function() {
            var msg = $('#canmessage').val();
            var foodid = $('#canfoodid').val();
            // var remark = $('#canremark').val();
            var stageno = $('#canstageno').val();
            if (msg == '') {
               $('#canmessage').css("border", "2px solid #ec1313");
               $('#canmessage').focus();
               $('#ecanmessage').html(" Enter Message !");
               $('#errorcanmessage').show().delay(6000).fadeOut();
               return false;
            } else {
               $.ajax({
                  url: "ajax_foodingratelist.php",
                  data: {
                     'msg': msg,
                     'foodid': foodid,
                     'action': 'cancel',
                     // 'remark' : remark,
                     'stageno':stageno
                  },
                  type: 'POST',
                  success: function(data) {
                     if (data == 1) {
                        swal({
                           title: 'FOOD RATE!',
                           text: 'Successfully cancelled !',
                           type: 'success',
                           confirmButtonColor: '#27934b',
                           confirmButtonText: 'Ok'
                        }).then((result) => {
                           if (result.value == true) {
                              // $('#cancelrateform').hide();
                              // window.location.reload();
                              <?php  if(isset($_GET['types'])){ ?>
                              window.location.href = '../../approvals/pendingapprovals.php';
                                 <?php } else { ?>
                              window.location.href = 'mngfoodexpense.php';
                              <?php } ?>
                           }
                        });
                     }
                  }
               });
            }
         });
         $('#cancelcancelrate').on('click', function(event) {
            $('#cancelrateform').hide();
         });
      });
   </script>
</head>

<body>
   <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
         <?php require_once('../../header.php'); // include Header Portion
         ?>
         <?php require_once('../../menu.php'); // include Menu Portion
         ?>
      </nav>
      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12">
                  <h4 class="page-header alert-success p-3">View Details</h4>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-10">
                  <h4 class="float-left"><b>Basic Info :-</b></h4>
               </div>
               <div class="col-lg-2">
                  <div class="float-right">
                     <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                  </div>
               </div>
            </div>
            <div class="row">
               <?php if (isset($msg)) {
                  echo "<i style=color:#33D15B;>" . $msg . "</i>";
               } ?>
               <div class="col-lg-12 col-md-12 col-sm-12">
                  <div class="panel-body">
                     <div class="table-responsive">
                        <div class="col-lg-12">
                           <!-- <h5 class="ps-3 border-bottom mb-2 fw-bolder py-2"></h5> -->
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Location :</label>
                                 <?= $all_fetch->lname; ?>
                              </div>
                           </div>
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>No.of Person :</label>
                                 <?= $all_fetch->no_of_person; ?>
                              </div>
                           </div>
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Organization :</label>
                                 <?= $all_fetch->organisation; ?>
                              </div>
                           </div>
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Total Amount :</label>
                                 <?= $all_fetch->total_rate; ?>
                              </div>
                           </div>
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Raised By :</label>
                                 <?= $all_fetch->fullname; ?>
                              </div>
                           </div>
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Raised On :</label>
                                 <?= $all_fetch->created_date; ?>
                              </div>
                           </div>
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label>Status :</label>
                                 <?php  $stat = $all_fetch->status;
                                    if($stat == '0'){
                                      $status = 'Request Raised';
                                      $color = 'color:Orange';
                                    }else{
                                      $table = "fin_food_expense_approval_details";//details table name
                                      $fieldname = "food_rate_id";// parent id coulmn name in details table
                                      $refid = $all_fetch->id;//parent id of main table
                                      $getfield ="remark";//to fetch approved by id from details table
                                      $refcolmn = "approved_status";
                                      $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);
                                      if($stat == 1){
                                        $color = 'color:green';
                                      }
                                      if($stat == 2){
                                        $color = 'color:#14c7a4';
                                      }
                                      if($stat == 3){
                                        $color = 'color:purple';
                                      }
                                      if($stat == 6){
                                        $color = 'color:red';
                                      }
                                    }
                                    echo "<span style=".$color."><b>" . $status . "</b></span>";
                                 ?>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-12 col-md-12">
                        <h5><b>Employee Record Details: </b></h5>
                        <div class="table-responsive">
                           <table class="table table-bordered">
                              <thead>
                                 <tr>
                                    <th>Sl NO</th>
                                    <th>Employee Name</th>
                                    <th>Previous Rate </th>
                                    <th>Current Rate</th>
                                    <th>Applicable date</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                    $sl = 0;
                                    $resultdtls = mysqli_query($con, "SELECT x.*,a.`fullname` FROM `fin_food_expense_details_prev` x  JOIN `mstr_emp` a ON x.`emp_id`=a.`id` WHERE food_rate_id = '" . $_GET['id'] . "'");
                                    while ($fetch_empdtls = mysqli_fetch_object($resultdtls)) {
                                    $sl++;
                                 ?>
                                 <tr>
                                    <td><?= $sl; ?></td>
                                    <td><?= $fetch_empdtls->fullname; ?></td>
                                    <td><?= $fetch_empdtls->prev_rate; ?></td>
                                    <td><?= $fetch_empdtls->current_rate; ?></td>
                                    <td><?= $fetch_empdtls->applicable_date; ?></td>
                                 </tr>
                                 <?php } ?>
                                 <!-- <tr>
                                    <td colspan='4'>No Records Found</td>
                                 </tr> -->
                              </tbody>
                           </table>
                        </div>
                     </div>
                     <?php
                        $emptype =  '';
                        $foodid =  $_GET['id'] ;
                        $stage_no =  $all_fetch->currentapprovalstage;
                        $status = $all_fetch->status;
                        $createdby = $all_fetch->created_by;
                        $deptid = getdeptid($con,$createdby);
                        // $getcol = 'id';
                        $gettable = 'fin_food_expense_approval_details';
                        $colfield1 = 'food_rate_id';
                        $colfield2 = 'approved_by';
                        $colfield3 = 'approved_status';
                        $refdata1 = $foodid;
                        // $refdata2 = $sessionid;
                        $request_amount= $all_fetch->total_rate;

                        // $employeeid = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
                        $employeeid = checkbutton($con, $menuid,$stage_no,$status,$project_id='',$subproj_id='',$deptid,$request_amount,$gettable,$colfield1,$refdata1,$colfield2,$colfield3,$createdby);
                        $emparray = explode(',', $employeeid);
                        if (in_array($sessionid, $emparray)) {
                           // $getcol = 'id';
                           // $gettable = 'fin_food_expense_approval_details';
                           // $colfield1 = 'food_rate_id';
                           // $colfield2 = 'approved_by';
                           // $colfield3 = 'approved_status';
                           // $refdata1 = $foodid;
                           // $refdata2 = $sessionid;
                           // $apcount = getapcount($con, $gettable,$colfield1,$colfield2,$colfield3, $refdata1 ,$refdata2 ,$getcol);
                           // if ($apcount == 0) {
                     ?>
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="pull-right">
                           <input type="submit" name="approve" id="<?= $fetch->hi_id; ?>" value="Approve" class="btn btn-primary mr-2 approve">
                           <input type="submit" name="recheck" id="<?= $fetch->hi_id; ?>" value="Recheck" class="btn btn-warning mr-2 recheck">
                           <input type="submit" name="cancelrate" id="<?= $fetch->hi_id; ?>" value="Cancel" class="btn btn-danger mr-2 cancelrate">
                        </div>
                     </div>
                     <?php }  //} ?>

                     <div class="row" id="approveform" style="display:none;">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="approveformdata">
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="Review">Message</label>
                                    <textarea class="form-control" name="message" id="message" style="resize: none;" required placeholder="Mention Your  message Here"></textarea>
                                    <div class="col-md-12  mt-2" id="errormessage" style="display:none;" align="center">
                                       <strong style="color:red;font-size: 14px;" id="emessage"></strong>
                                    </div>
                                 </div>
                              </div>
                              <!-- <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="Review">Approval date </label>
                                    <input type="date" class="form-control" name="apprv_date" id="apprv_date" required>
                                    <div class="col-md-12  mt-2" id="errordate" style="display:none;" align="center">
                                       <strong style="color:red;font-size: 14px;" id="edate"></strong>
                                    </div>
                                 </div>
                              </div> -->
                              <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 mt-4">
                                 <div class="form-group">
                                    <button type="button" name="approvesubmit" id="approvesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">SUBMIT</button>
                                    <input type="hidden" name="foodid" value="<?= $_GET['id']; ?>" id="foodid">
                                    <input type="hidden" name="menu_id" value="<?= $_REQUEST['menuid']; ?>" id="menu_id">
                                    <input type="hidden" name="custage" value="<?= $all_fetch->currentapprovalstage; ?>" id="menu_id">
                                    <input type="hidden" name="apprv_date" value="<?= date("Y-m-d h:i:s"); ?>" id="">
                                    <input type="hidden" name="status" value="<?= $all_fetch->status; ?>" id="menu_id">
                                    <input type="hidden" name="creator" value="<?= $all_fetch->created_by; ?>" id="menu_id">
                                    <!-- <input type="hidden" name="remark" value="<?= $remarks; ?>" id="apremark"> -->
                                    <button type="button" name="cancelapprove" id="cancelapprove" value="CANCEL " class="btn btn-danger mr-2 fw-bolder">CLOSE</button>
                                 </div>
                              </div>
                           </form>
                        </div>
                     </div>
                     <div class="row" id="recheckform" style="display:none;">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <form method="post" enctype="multipart/form-data" id="">
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="Review">Message</label>
                                    <textarea class="form-control" name="rchkmessage" id="rchkmessage" style="resize: none;" required placeholder="Mention Your  message Here"></textarea>
                                    <div class="col-md-12  mt-2" id="errorrcmessage" style="display:none;" align="center">
                                       <strong style="color:red;font-size: 14px;" id="ercmessage"></strong>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 mt-4">
                                 <div class="form-group">
                                    <button type="button" name="rechecksubmit" id="rechecksubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">SUBMIT</button>
                                    <input type="hidden" name="rcfoodid" value="<?= $_GET['id']; ?>" id="rcfoodid">
                                    <!-- <input type="hidden" name="remark" value="<?= $remarks; ?>" id="rcremark"> -->
                                    <input type="hidden" name="stageno" value="<?= $all_fetch->currentapprovalstage; ?>" id="rcstageno">
                                    <button type="button" name="cancelrecheck" id="cancelrecheck" value="CANCEL " class="btn btn-danger mr-2 fw-bolder">CLOSE</button>
                                 </div>
                              </div>
                           </form>
                        </div>
                     </div>
                     <div class="row" id="cancelrateform" style="display:none;">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <form method="post" enctype="multipart/form-data" id="">
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="Review">Reason </label>
                                    <textarea class="form-control" name="canmessage" id="canmessage" style="resize: none;" required placeholder="Mention Reason Of  Here"></textarea>
                                    <div class="col-md-12  mt-2" id="errorcanmessage" style="display:none;" align="center">
                                       <strong style="color:red;font-size: 14px;" id="ecanmessage"></strong>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 mt-4">
                                 <div class="form-group">
                                    <button type="button" name="cancelratesubmit" id="cancelratesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">SUBMIT</button>
                                    <input type="hidden" name="canfoodid" value="<?= $_GET['id']; ?>" id="canfoodid">
                                    <!-- <input type="hidden" name="remark" value="<?= $remarks; ?>" id="canremark"> -->
                                    <input type="hidden" name="stageno" value="<?= $all_fetch->currentapprovalstage; ?>" id="canstageno">
                                    <button type="button" name="cancelcancelrate" id="cancelcancelrate" value="CANCEL " class="btn btn-danger mr-2 fw-bolder">CLOSE</button>
                                 </div>
                              </div>
                           </form>
                        </div>
                     </div>

                     <?php
                        $apprvcount = mysqli_query($con, "SELECT * FROM `fin_food_expense_approval_details` WHERE food_rate_id = '" . $_GET['id'] . "'");
                        $apcount = mysqli_num_rows($apprvcount);
                        if ($apcount > 0) {
                     ?>
                        <div class="col-lg-12 col-md-12">
                           <h5><b>Approval Details: </b></h5>
                           <div class="table-responsive">
                              <table class="table table-bordered">
                                 <thead>
                                    <tr>
                                       <th>Sl NO</th>
                                       <th>Status</th>
                                       <th>Message</th>
                                       <th>Approved On </th>
                                       <th>Approved By</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $sl = 0;
                                       $apprvdtls = mysqli_query($con, "SELECT x.*,a.`fullname` FROM `fin_food_expense_approval_details` x  JOIN `mstr_emp` a ON x.`approved_by`=a.`id` WHERE food_rate_id = '" . $_GET['id'] . "'");
                                       while ($fetch_apprvdtls = mysqli_fetch_object($apprvdtls)) {
                                       $sl++;
                                    ?>
                                    <tr>
                                       <td><?= $sl; ?></td>
                                       <td><?= $fetch_apprvdtls->remark; ?></td>
                                       <td><?= $fetch_apprvdtls->message; ?></td>
                                       <td><?= $fetch_apprvdtls->approval_date; ?></td>
                                       <td><?= $fetch_apprvdtls->fullname; ?></td>
                                    </tr>
                                    <?php } ?>
                                    <!-- <tr>
                                    <td colspan='4'>No Records Found</td>
                                    </tr> -->
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     <?php } ?>
                  </div>

                  <!-- /.table-responsive -->
               </div>
               <!-- /.panel-body --><!--  -->
            </div>

            <!-- /.panel -->
         </section>
      </div>
      <!-- //Body Ends Here -->
   </div>
   <!-- /.row -->
   </div>
   <!-- /#page-wrapper -->
   <?php require_once('../../footer.php'); ?>
   </div>
   <!-- /#wrapper -->
   <!-- #################################################### -->
   <script type="text/javascript">
   </script>
   <!-- Metis Menu Plugin JavaScript -->
   <script src="../../js/metisMenu.min.js"></script>
   <!-- Custom Theme JavaScript -->
   <script src="../../js/startmin.js"></script>
</body>

</html>