<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  ?>
<?php require_once('../../new_header.php'); ?>
<?php include('../../approvalmatrixfunction.php');
include_once "../../erp_reports/all_activity/function.php"; ?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<title>JO Crdit Limit</title>
<?php
$empid = $_SESSION['ERP_SESS_ID'];
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;

if (isset($_POST['crdtsbmt'])) {
      $created_on = date('Y-m-d H:i:s');
      $random = date("Ymdhis");
      $vndr_id = $_POST['vndr_id'];
      $jo_no = $_POST['jo_no'];
      $job_value = $_POST['job_value'];
      $vendor_credit_prcnt = $_POST['vendor_credit_prcnt'];
      $fromdt = $_POST['stdate'];
      $todt_Expdt = $_POST['endate'];
      $gst_amount = $_POST['gst_amount'];
      $v_amount = $_POST['v_amount'];
      $created_by = $_SESSION['ERP_SESS_ID'];
      $mymsg = $_POST['mymsg'];
      $user_ip = $_SERVER['REMOTE_ADDR']; // assuming this is where you get IP
      $empid = $_SESSION['ERP_SESS_ID'];  // assuming employee ID comes from session

      if ($jo_no != '' && floatval($gst_amount) <= floatval($job_value)) {

            // Start Transaction
            mysqli_begin_transaction($con);

            try {
                  // Insert into main credit limit table
                  $qryvndr = mysqli_query($con, "INSERT INTO `prj_credit_lmt_vndr` 
                (`credit_type`,`unique_id`,`vndr_id`,`jo_no`,`job_value`,`vendor_credit_prcnt`,
                `gst_amount`,`fromdt`, `todt_Expdt`,`stage`,`created_on`,`status`,`created_by`) 
                VALUES 
                ('Joborder','$random','$vndr_id','$jo_no','$job_value','$vendor_credit_prcnt',
                '$gst_amount','$fromdt','$todt_Expdt','0','$created_on','0','$created_by')");

                  if (!$qryvndr) {
                        throw new Exception("Error in main credit limit insert");
                  }

                  $last_id = mysqli_insert_id($con);

                  // Insert into approval table
                  $squeryl = mysqli_query($con, "INSERT INTO `prj_credit_lmt_vndr_approve`
                (`prjm_id`,`dtlmsg`,`approve_by`,`status`,`stage`,`approve_date`,`appv_ip`) 
                VALUES 
                ('$last_id','$mymsg','$created_by','0','0','$created_on', '$user_ip')");

                  if (!$squeryl) {
                        throw new Exception("Error in approval insert");
                  }

                  // Get vendor name
                  $fetch1 = mysqli_query($con, "SELECT vendor_name FROM `prj_vendor` WHERE `id`=" . intval($vndr_id));
                  $get_res1 = mysqli_fetch_object($fetch1);
                  $res = $get_res1->vendor_name;

                  // Send notifications
                  $url = "finance/CreditLimit/vw_credit_limit_req_overall.php";
                  $menuid = getMenuById($con, $url);
                  $deptid = getdeptid($con, $empid);
                  $approver = getapprover($con, $menuid, 0, 0, '', '', $deptid, '', $empid);

                  $approverarray = strpos($approver, ',') !== false ? array_map('trim', explode(',', $approver)) : [trim($approver)];

                  foreach ($approverarray as $approverValue) {
                        $notmsg = " Credit Limit For Vendor " . $res . " Job Order Number " . $jo_no . " Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending For First Stage Approval ";
                        sendWfnotification($con, $notmsg, $last_id, "Credit Limit", $res, "", $approverValue, "finance/CreditLimit/vw_credit_limit_req.php", $created_by);
                  }

                  // All Activity Details
                  $module = "Finance";
                  $sub_module = "Credit Limit";
                  $sub_sub_module = "JO Credit Limit";
                  $sub_sub_module2 = "Job Order Credit Limit Request";
                  $sts_dtls = "Raised"; // put action status details
                  $module_dtls = "finance/CreditLimit/vw_limit_req.php?id=" . $last_id;
                  storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $created_by, $sub_sub_module, $sub_sub_module2);
                  // If all queries successful, commit
                  mysqli_commit($con);

                  echo "<script>alert('Generated Successfully')</script>";
                  echo '<script>location.href="vw_credit_limit_req.php"</script>';
            } catch (Exception $e) {
                  // If error occurs, rollback
                  mysqli_rollback($con);
                  echo "<script>alert('Transaction failed: " . $e->getMessage() . "')</script>";
                  echo '<script>location.href="vw_credit_limit_req.php"</script>';
            }
      }
}

?>
<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
      $id = $_GET['id'];
      $fetchupd = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_vndr`  WHERE `id`=$id ");
      $rowupd = mysqli_fetch_array($fetchupd);
}
?>

<style type="text/css">
      .iti {
            position: relative;
            display: block;
      }
</style>
<div id="page-wrapper">
      <section class="top-sec">
            <div class="panel panel-default mt-2">
                  <div class="panel-heading" style="background-color: #fdf8f3;">
                        <div class="row">
                              <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11">
                                    <h4 class="m-0" style="color:chocolate;font-weight:bold">Job Order Credit Limit Request :</h4>
                              </div>
                              <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" style="padding-left:2px">
                                    <div class="list_icon text-right mt-1">
                                          <a href="vw_credit_limit_req.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                                    </div>
                              </div>
                        </div>
                  </div>
                  <div class="panel-body p-1">
                        <form id="creditForm" class="form-row" method="post">
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                                <label for="name">Vendor Name</label>
                                                <?php
                                                $ven = "SELECT id,vendor_name FROM `prj_vendor` WHERE `status`= '1'";
                                                $ftchmat = mysqli_query($con, $ven);
                                                ?>
                                                <select name="vndr_id" id="vndr_id" class="form-control select2">
                                                      <option value="">Select Vendor</option>
                                                      <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
                                                            <?php echo "<option value='" . $rowm->id . "'>" . $rowm->vendor_name . "</option>"; ?>
                                                      <?php } ?>
                                                </select>
                                                <strong style="color:red;font-size: 10px;" id="vnderror"></strong>
                                                <div class="col-md-12" id="vendmsgdiv" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 10px;" id="vendmsg"></strong>
                                                </div>
                                          </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                                <label for="jo_no">Job Order No</label>
                                                <select name="jo_no" id="jo_no" class="form-control select2">
                                                      <option>Select Job Order No</option>
                                                </select>
                                                <div class="col-md-12" id="jobmsgdiv" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 10px;" id="jobmsg"></strong>
                                                </div>
                                          </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                                <label for="jo_no">Job Order Value</label>
                                                <div class="input-group">
                                                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                      <input type="text" id="job_value" name="job_value" placeholder="Choose JO Number" class="form-control" autocomplete="off" value="" readonly>
                                                </div>
                                          </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                                <label for="jo_no">Credit Percentage (%)</label>
                                                <div class="input-group">
                                                      <span class="input-group-addon"><i class="fa-solid fa-percent"></i></span>
                                                      <input type="hidden" name="credit_prcnt" id="credit_prcnt" value="100" onKeyPress="return validateNumber(event)" class="form-control" autocomplete="off">
                                                      <input type="text" name="vendor_credit_prcnt" id="vendor_credit_prcnt" onKeyPress="return validateNumber(event)" placeholder="Enter Credit %" class="form-control" autocomplete="off">
                                                </div>
                                                <div class="col-md-12" id="jobpmsgdiv" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 10px;" id="jobpmsg"></strong>
                                                </div>
                                          </div>
                                    </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                                <label for="amount">Credit Amount</label>
                                                <div class="input-group">
                                                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                      <input type="text" name="gst_amount" onKeyPress="return validateNumber(event)" id="gst_amount" placeholder="Enter Amount" class="form-control" autocomplete="off" readonly>
                                                </div>
                                                <div class="col-md-12" id="gst_amt_msgdiv" style="display:none;" align="center">
                                                      <strong style="color:red;font-size: 10px;" id="jobamtmsg"></strong>
                                                </div>
                                          </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                                <label for="amount">From Date</label>
                                                <input type="date" name="stdate" id="stdate" class="form-control" autocomplete="off" min="<?php echo date('Y-m-d'); ?>">
                                                <strong style="color:red;font-size: 10px;" id="stdateError"></strong>
                                          </div>
                                    </div>

                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                                <label for="amount">To Date (Expiry Date)</label>
                                                <input type="date" name="endate" id="endate" class="form-control" autocomplete="off" min="<?php echo date('Y-m-d'); ?>">
                                                <strong style="color:red;font-size: 10px;" id="endateError"></strong>
                                          </div>
                                    </div>

                              </div>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                          <div class="form-group">
                                                <label for="amount">Message</label>
                                                <textarea name="mymsg" id="mymsg" placeholder="Enter Message" class="form-control" autocomplete="off"></textarea>
                                                <strong style="color:red;font-size: 10px;" id="mymsgError"></strong>
                                          </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                          <div class="form-group text-right" style="margin-top:39px!important">
                                                <input type="submit" name="crdtsbmt" id="crdtsbmt" value="SUBMIT" class="btn btn-success">
                                          </div>
                                    </div>
                              </div>
                        </form>
                  </div>
            </div>


            <!-- </section> -->
      </section>
</div>

<script type="text/javascript">
      $(document).ready(function() {
            $("#crdtsbmt").click(function() {
                  var vndr_id = $("#vndr_id").val();
                  var jo_no = $("#jo_no").val();
                  var vendor_credit_prcnt = $("#vendor_credit_prcnt").val();
                  var stdate = $("#stdate").val();
                  var endate = $("#endate").val();
                  var mymsg = $("#mymsg").val();
                  var job_val = $("#job_value").val();
                  var gst_amt = $("#gst_amount").val();
                  if (vndr_id == '') {
                        $('#vndr_id').next('.select2-container').css("border", "1px solid #ec1313");
                        $("#vendmsg").html("! Select A Vendor Name");
                        $("#vendmsgdiv").show().delay(4000).fadeOut();
                        $('#vndr_id').select2('open');
                        return false;
                  } else {
                        $('#vndr_id').next('.select2-container').css("border", "1px solid green");
                  }
                  if (jo_no == '') {
                        $('#jo_no').next('.select2-container').css("border", "1px solid #ec1313");
                        $("#jobmsg").html("! Select A Job Order Number");
                        $("#jobmsgdiv").show().delay(4000).fadeOut();
                        $('#jo_no').select2('open');
                        return false;
                  } else {
                        $('#jo_no').next('.select2-container').css("border", "1px solid green");
                  }
                  if (vendor_credit_prcnt == '') {
                        $('#vendor_credit_prcnt').css("border", "1px solid red");
                        $("#jobpmsg").html("! Give Valid Percentage without % symbol");
                        $("#jobpmsgdiv").show().delay(4000).fadeOut();
                        return false;
                  } else {
                        $('#vendor_credit_prcnt').css("border", "1px solid green");
                  }
                  if (gst_amt == '' || gst_amt == 0) {
                        $('#gst_amount').css("border", "1px solid red");
                        $("#jobamtmsg").html("! Credit Amount Can't Be Zero.");
                        $("#gst_amt_msgdiv").show().delay(4000).fadeOut();
                        return false;
                  } else {
                        $('#gst_amount').css("border", "1px solid green");
                  }
                  if (parseFloat(gst_amt) > parseFloat(job_val)) {
                        $('#gst_amount').css("border", "1px solid red");
                        $("#jobamtmsg").html("! Credit Amount Can't Be More Than JO Value");
                        $("#gst_amt_msgdiv").show().delay(6000).fadeOut();
                        return false;
                  } else {
                        $('#gst_amount').css("border", "1px solid green");
                  }
                  if (stdate == '') {
                        $('#stdate').css("border", "1px solid red");
                        return false;
                  } else {
                        $('#stdate').css("border", "1px solid green");
                  }
                  if (endate == '') {
                        $('#endate').css("border", "1px solid red");
                        return false;
                  } else {
                        $('#endate').css("border", "1px solid green");
                  }
                  if (mymsg == '') {

                        $('#mymsg').css("border", "1px solid red");
                        return false
                  } else {
                        $('#mymsg').css("border", "1px solid green");
                  }
                  return true;
            });
            $("#vndr_id").change(function() {
                  var vndr_id = $("#vndr_id").val();
                  if (vndr_id != "") {
                        $.ajax({
                              url: "GetValueAll.php",
                              data: {
                                    v_id: vndr_id
                              },
                              type: 'POST',
                              success: function(response) {
                                    var resp = $.trim(response);
                                    $("#jo_no").html(resp);
                              }
                        });
                  }
            });
            $("#jo_no").change(function() {
                  var jo_no = $(this).val();
                  if (jo_no != "") {
                        $("#gst_amount").val('');
                        $.ajax({
                              url: "GetValueAll.php",
                              data: {
                                    jo: jo_no
                              },
                              type: 'POST',
                              success: function(response) {
                                    var resp = $.trim(response);
                                    $("#job_value").val(resp);
                              }
                        });
                  }
            });
            $("#vendor_credit_prcnt").keyup(function() {
                  var unit = parseFloat($("#job_value").val());
                  var gst = parseFloat($("#vendor_credit_prcnt").val());
                  var basic = parseFloat((unit * gst) / (100)).toFixed(2);
                  $("#gst_amount").val(basic);
            });
            $("#vendor_credit_prcnt").keyup(function() {
                  var gst = parseInt($("#vendor_credit_prcnt").val());
                  var total = parseInt($("#credit_prcnt").val());
                  if (gst > total) {
                        alert("Credit Amount Can't Be More Than JO Value");
                        $("#vendor_credit_prcnt").val(" ");
                        $("#gst_amount").val(" ");
                        return false;
                  }
            });

      });

      function validateNumber(event) {
            var key = window.event ? event.keyCode : event.which;
            if (event.keyCode === 8 || event.keyCode === 46) {
                  return true;
            } else if (key < 48 || key > 57) {
                  return false;
            } else {
                  return true;
            }
      };
      $(function() {
            $('#datetimepicker1,#datetimepicker2').datetimepicker({
                  format: 'YYYY-MM-DD'
            });
      });
</script>
<?php require_once('../../new_footer.php'); ?>