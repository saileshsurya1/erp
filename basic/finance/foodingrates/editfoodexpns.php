<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');

$foodid = $_REQUEST['id'];
$result = mysqli_query($con, "SELECT * FROM `fin_food_expense_details` WHERE id = " . $foodid . "");
$all_fetch = mysqli_fetch_object($result);
?>
<!--
   ::Page Nomenclature::
   # Module Name: Finance Module
   # Page Name: editfoodexpns.php
   # About Page: This page is used for submitting food expense.
   # Creation By: Jyotsnamayee Nayak
   # Creation Date: 23/02/2023
   # Modification By:
   # Modification Date:
   # Linked Page(s):
   # Database Tables:
   -->
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title><?php echo "Edit Food Expense"; ?> : Suryam Group</title>
   <!-- Bootstrap Core CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
   <!-- MetisMenu CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
   <!-- Timeline CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
   <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
   <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
   <!-- Custom CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
   <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
   <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
   <!-- Morris Charts CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
   <!-- Custom Fonts -->
   <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
   <!-- jQuery -->
   <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
   <!-- Bootstrap Core JavaScript -->
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
   <!-- DATETIMEPICKER CDNs -->
   <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
   <!-- DATETIMEPICKER CDNs -->
   <link rel="shortcut icon" href="../images/favicon.png" />
   <!--Clock-->
   <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
   <!--//Clock-->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
   <!-- Sweet alert -->
   <link rel='stylesheet' href='https://cdn.rawgit.com/t4t5/sweetalert/v0.2.0/lib/sweet-alert.css'>
   <script src='https://cdn.rawgit.com/t4t5/sweetalert/v0.2.0/lib/sweet-alert.min.js'></script>
   <!-- Sweet alert -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.2/css/bootstrap-select.min.css">
   <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.2/js/bootstrap-select.min.js"></script>
   <script>
      $(document).ready(function() {
         startclock();
      })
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
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h3 class="page-header alert-success p-3 mb-2 text-center fw-bolder text-uppercase" style="color: #900c09;"><?php echo "Edit Food Expense Rate"; ?></h3>
               </div>
               <div class="col-lg-12 col-md-12 col-sm-12">
                  <div class="text-right">
                     <button onClick="<?php if (isset($msg)) {
                                          echo 'javascript:history.go(-2)';
                                       } else {
                                          echo 'javascript:history.go(-1)';
                                       } ?>" class="btn btn-warning fw-bolder">Back</button>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <?php if (isset($msg)) {
                     echo "<i style=color:#33D15B;>" . $msg . "</i>";
                  } ?>
                  <div id="response"></div>
                  <form name="form" method="post" class="forms-sample" id="submit_form">
                     <?php
                     $dte  = date('Y-m-d');
                     ?>
                     <fieldset>
                        <legend>
                           <h5 class="fw-bolder text-danger">Details:</h5>
                           <?php if (!isset($_GET['id'])) { ?>
                              <span style="font-size: 11px; font-weight: bolder; color: #8e7038;">*Store food expense details</span>
                           <?php } ?>
                        </legend>
                        <div class="row">
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="empcode">Organization</label>
                                 <select class="form-control" name="organization" id="organization">
                                    <?php
                                       $orgid = $all_fetch->organization;
                                       $eqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id` = '$orgid'");
                                       $fdeptnm = mysqli_fetch_object($eqr);
                                       echo '<option value="' . $fdeptnm->id . '">' . $fdeptnm->organisation . '</option> ';
                                    ?>
                                 </select>
                                 <div id="errorfoodexp" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="foodexpmsg"></strong>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="payreqdt">Location</label>
                                 <select class="form-control" name="location" id="location">
                                    <?php
                                    $locid =  $all_fetch->location;
                                    $dept_qry = mysqli_query($con, "SELECT * FROM hr_location WHERE  `id` = '" . $locid . "'");
                                    while ($dept_ftch = mysqli_fetch_object($dept_qry)) {
                                       echo '<option value="' . $dept_ftch->id . '" >' . $dept_ftch->lname . '</option> ';
                                    }
                                    ?>
                                 </select>
                              </div>
                              <div id="errorloc" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" id="loc"></strong>
                              </div>
                           </div>
                        </div>
                        <div id="showForm" class="table-responsive">
                           <table class="table  table-bordered table-condensed">
                              <thead>
                                 <tr class="bg-primary">
                                    <!-- <th class="text-center">All
                                       <input type="checkbox" name="allchk" id="allchk" value="All">
                                    </th> -->
                                    <th class="text-center">Slno</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Designation</th>
                                    <th class="text-center">Organization</th>
                                    <th class="text-center">Location</th>
                                    <th class="text-center">Previous Rate</th>
                                    <th class="text-center">Rate/day</th>
                                    <th class="text-center">Applicable from</th>
                                 </tr>
                              </thead>
                              <tbody id="tbodydata">
                                 <?php
                                    $sl = 0;
                                    $fid = $_REQUEST['id'];
                                    $resultdtls = mysqli_query($con, "SELECT x.*,a.`fullname`,z.position FROM `fin_food_expense_details_prev` x, `mstr_emp` a , hr_employee_service_register z WHERE z.ref_id = 0 AND z.emp_name = a.id AND x.`emp_id`= a.`id` AND x.food_rate_id = '$fid' UNION (SELECT x.*,a.`fullname`,z.position FROM `fin_food_expense_details_prev` x, `mstr_emp` a , hr_employee_service_register z WHERE z.ref_id <> 0 AND a.mstr_ref_id = z.ref_id AND x.`emp_id`= a.`id` AND x.food_rate_id = '$fid')" );
                                    while ($fetch_empdtls = mysqli_fetch_object($resultdtls)) {
                                    $sl++;
                                 ?>
                                    <tr>
                                       <td class="current_rate"><?php echo $sl; ?></td>
                                       <td>
                                          <?php echo $fetch_empdtls->fullname; ?>
                                          <input type="hidden" name="emp_id[]" data-emp_id="<?php echo $fetch_empdtls->empID; ?>" id="emp_id<?php echo $sl; ?>" value="<?php echo $fetch_empdtls->emp_id; ?>">
                                       </td>
                                       <td>
                                          <?php echo $fetch_empdtls->position; ?>
                                       </td>
                                       <td>
                                          <?php
                                             $orgid = $all_fetch->organization;
                                             $eqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id` = '$orgid'");
                                             $fdeptnm = mysqli_fetch_object($eqr);
                                             echo  $fdeptnm->organisation ;
                                          ?>
                                       </td>
                                       <td>
                                          <?php
                                             $locid =  $all_fetch->location;
                                             $dept_qry = mysqli_query($con, "SELECT * FROM hr_location WHERE  `id` = '" . $locid . "'");
                                             $dept_ftch = mysqli_fetch_object($dept_qry);
                                             echo  $dept_ftch->lname ;
                                          ?>
                                       </td>
                                       <td>
                                          <?php echo $fetch_empdtls->prev_rate; ?>
                                          <input type="hidden" name="prev_rate[]" data-prev_rate="<?php echo $fetch_empdtls->prev_rate; ?>" id="prev_rate<?php echo $sl; ?>" value="<?php echo $fetch_empdtls->prev_rate; ?>">
                                       </td>
                                       <td>
                                          <input type="text"  name="current_rate[]"  id="rate_validation<?php echo $sl;?>" value="<?php echo $fetch_empdtls->current_rate; ?>">
                                          <div id="errorrate<?php echo $sl;?>" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 14px;" id="locrate<?php echo $sl;?>"></strong>
                                          </div>
                                       </td>
                                       <td>
                                          <?php
                                             $applicable_date = '';
                                             if ($fetch_empdtls->applicable_date) {
                                                $applicable_date = date("Y-m-d", strtotime($fetch_empdtls->applicable_date));
                                             }
                                          ?>
                                          <input type="date" data-role="applicable_date" data-applicable_date="<?php echo $applicable_date; ?>" id="applicable_date<?php echo $j; ?>" name="applicable_date[]" value="<?php  echo $applicable_date; ?>">
                                       </td>
                                    </tr>
                                 <?php } ?>
                              </tbody>
                           </table>
                        </div>
                        <div class="row">
                           <div class="col-lg-12">
                              <div class="form-group">
                                 <input type="button" name="paysbmt" id="paysbmt" value="Update" class="btn btn-success mr-2" style="margin-top: 15px; float: right;"> <input type="hidden" name="hidden_id" id="hidden_id" value="<?php echo $_REQUEST['id']; ?>" />
                              </div>
                           </div>
                        </div>
                     </fieldset>
                  </form>
                  <!-- //Body Ends Here -->
               </div>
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
   <script type="text/javascript">
      $(document).ready(function() {
         $('#organization').selectize({
            sortField: 'text'
         });
         $('#location').selectize({
            sortField: 'text'
         });

         $('#paysbmt').click(function(){
         // alert($('.pl:checked').length);
         var org = $('#organization').val();
         var location = $('#location').val();
         var hidden_id = $('#hidden_id').val();
         var total = ($(".current_rate").length);
         
         if(org =='') {
               $("#foodexpmsg").html("! Please Select Organization");
               $("#errorfoodexp").show().delay(2000).fadeOut();
               $('#organization-selectized').css("border","1px solid #ec1313");
               $('#org').focus();
               return false;
             }else if(location ==''){
               $("#loc").html("! Please Select Location");
               $("#errorloc").show().delay(2000).fadeOut();
                $('#location').css("border","1px solid #ec1313");
               $('#location').focus();
               return false;
             }else if(total > 0){
               for (let i = 1; i <= total; i++) {
              if ($("#rate_validation"+i).val()== '') {
                $("#rate_validation"+i).css("border", "2px solid #ec1313");
                $('#locrate'+i).html("Rate Not be Blank");
                $('#errorrate'+i).show().delay(6000).fadeOut();
                return false;
              }
               else{
                 
                  $.ajax({
                  url:"food_expns_rate_update.php",
                  method:"POST",
                  data:$('#submit_form').serialize(),
                  success:function(data){
                        if (data == 1) {
                          swal("Data Updated successfully");
                          window.location.href = 'mngfoodexpense.php';

                        }
                     }
                  });
             }
               }
             }
            
            
      });

      });
   </script>
   <script type="text/javascript">
      $(function() {
         var dtToday = new Date();
         var month = dtToday.getMonth() + 1;
         var day = dtToday.getDate();
         var year = dtToday.getFullYear();
         if (month < 10)
            month = '0' + month.toString();
         if (day < 10)
            day = '0' + day.toString();
         var maxDate = year + '-' + month + '-' + day;
         $('#from_date').attr('min', maxDate);
      });
   </script>
</body>

</html>