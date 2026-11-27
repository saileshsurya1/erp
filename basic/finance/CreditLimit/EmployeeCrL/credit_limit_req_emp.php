<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
?>
<?php
if (isset($_POST['crdtsbmt'])) // Add query
{
  $created_on = date('Y-m-d H:i:s');
  $random = date("Ymdhis");
  $created_by = $_SESSION['ERP_SESS_ID'];
  $mymsg =  $_POST['mymsg'];
  $num_results = count($_POST['service_period']);
  for ($i = 0; $i < $num_results; $i++) {
    $service_period = $_POST['service_period'][$i];
    $sp = $_POST['sp'][$i];

    $main_query = mysqli_query($con, "INSERT INTO `prj_credit_lmt_empl` (`created_by`,`unique_id`,`s_period`,`s_age`,`mymsg`,`created_on`,`status`,`apv_status`,`stage_no`) VALUES ('$created_by','$random','$service_period','$sp','$mymsg','$created_on','1','0','0') ");

    if ($main_query) {
      $last_id = mysqli_insert_id($con);
      $req_no = "EMPCRl_" . $last_id;
      mysqli_query($con, "UPDATE `prj_credit_lmt_empl` SET `req_no`='$req_no' WHERE `id`='$last_id'");
      // History Table Data Insert Santosh 11/07/2025
      $stage_name = 0;
      $message = "Employee Credit Limit No: $req_no Has Been Added Successfully";
      $status = 0;
      $stage_no = 0;
      $hold_days = 0;
      $remark   =  "Request Raised";
      $hold_end_date = "0000-00-00";
      $group_id = 1;
      $ip_address = $_SERVER['REMOTE_ADDR'];

      $history_sql = mysqli_query($con, "INSERT INTO `prj_credit_lmt_empl_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`status`,`approve_date`,`stage_name`,`stage_no`,`hold_days`,`remark`,`hold_end_date`,`group_id`,`ip_address`) VALUES ('$last_id','$message','$created_by','$status','$created_on','$stage_name','$hold_days','$stage_no','$remark','$hold_end_date','$group_id','$ip_address')");

      if ($history_sql) {
        $menuurl = "finance/CreditLimit/EmployeeCrL/employeecrlist.php";
        $menuid = getMenuById($con, $menuurl);
        $dept_id = getdeptid($con, $created_by);
        $stage_no = '0';
        $status = '0';
        $reqamount = $sp;
        //   Get Approver Santosh 11/07/2025
        $employeeid = getapprover($con,$menuid,$stage_no,$status,'','',$dept_id,$reqamount,$created_by);
        //   After Getting Approver Santosh 11/07/2025
        $status_type = "Added";
        $notmsg = "Employee Credit Limit Request No:" . $req_no . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval In First Stage";
        saveNotice($con, $last_id, "Employee Credit Limit", '0', $menuurl, $reqamount, $notmsg, $employeeid, $created_by, $created_on);
        echo '<script>
                  alert("Employee Credit Limit Generated Successfully.");
                  window.location.href = "employeecrlist.php";
              </script>';
      }
    }
  }
}
?>

<?php 
    // Santosh 14/07/2025
  // if(isset($_POST['upopnbalsbmt'])) // Update query
  // {
  //   $id = $_GET['id'];
  //   $orgnsn = mysqli_real_escape_string($con, $_POST['orgnsn']);
  //   $prjctnm = mysqli_real_escape_string($con, $_POST['prjctnm']);
  //   $sbprjctnm = mysqli_real_escape_string($con, $_POST['sbprjctnm']);
  //   $opnbalfor = mysqli_real_escape_string($con, $_POST['opnbalfor']);
  //   $seltypname = mysqli_real_escape_string($con, $_POST['seltypname']);
  //   $amt_type = mysqli_real_escape_string($con, $_POST['amt_type']);
  //   if ($amt_type == "Debit") {
  //     $opnbalamt = "-".mysqli_real_escape_string($con, $_POST['opnbalamt']);
  //   }
  //   else {
  //     $opnbalamt = mysqli_real_escape_string($con, $_POST['opnbalamt']);
  //   }
  //   $opnbal_date = mysqli_real_escape_string($con, $_POST['opnbal_date']);
  //   $apv_status = 0;
  //   $stage_no = 0;

  //   $stmt = $con->prepare("UPDATE fin_opening_balance SET orgnsn=?, prj_name=?, sprj_name=?, opnbalfor=?, seltypname=?, amt_type=?,opnbalamt=?, opnbal_date=?, apv_status=?, stage_no=? WHERE id=?");
  //   $stmt->bind_param("iiiiisdsiii", $orgnsn, $prjctnm, $sbprjctnm, $opnbalfor, $seltypname, $amt_type, $opnbalamt, $opnbal_date, $apv_status, $stage_no, $id);

  //   $succes = $stmt->execute();

  //   // $update_query = mysqli_query($con, "UPDATE fin_opening_balance SET orgnsn='$orgnsn', prj_name = '$prjctnm', sprj_name = '$sbprjctnm', opnbalfor = '$opnbalfor',  seltypname = '$seltypname', amt_type = '$amt_type', opnbalamt = '$opnbalamt' , opnbal_date = '$opnbal_date', apv_status = '$apv_status', stage_no = '$stage_no' WHERE id = '$id'");
  //   // print_r($update_query);exit;
    
  //   if($succes) {
  //       echo '<script>
  //                   swal({
  //                   title: "Success!",
  //                   text: "Opening Balance Details Updated Successfully",
  //                   icon: "success",
  //                   confirmButtonColor: "#2d1dbbff"
  //                   }, function() {
  //                   window.location.href = "raisedopening_balance.php";
  //                   });
  //       </script>'; 
  //   }
  // }
?>


<?php

if (isset($_GET['id'])) 
{
  $id = $_GET['id'];
  $fetchupd = mysqli_query($con, "SELECT x.*,x.id as orid, y.* FROM `prj_order` x, `prj_order_details` y WHERE x.`id`=$id AND x.unique_id = y.unique_id");

  $rowupd = mysqli_fetch_array($fetchupd);
}

?>
<title><?php if (isset($_GET['id'])) {
          echo "Update Credit Limit Request :";
        } else {
          echo "Credit Limit Request :";
        } ?> : Suryam Group</title>
<style>
  @keyframes blink {
    0% {
      opacity: 1;
    }

    50% {
      opacity: 0;
    }

    100% {
      opacity: 1;
    }
  }

  .span {
    color: red;
  }
</style>
<div id="wrapper">
  <div id="page-wrapper">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
        <h4 class="alert-success p-3 fw-bolder text-center">
          <?php if (isset($_GET['id'])) {
            echo "Update Employee Credit Limit Request Details :";
          } else {
            echo "Employee Credit Limit Request Details:";
          } ?>
          <span class="float-right list_icon mt-1">
            <a href="employeecrlist.php" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
          </span>
        </h4>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel panel-default">
          <div class="panel-body p-1">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <form name="form" method="post" class="forms-sample">
                <div class="form-group">
                  <label class="pl-2" style="animation: blink 1.5s infinite; color: #9c1111;">
                    <strong><i>Kindly don't refresh the page while submitting the credit limit request form.</i></strong>
                  </label>
                </div>
                <legend>
                  <h3><b>Employee Credit Limit</b></h3>
                </legend>
                <div class="addProblem">
                  <div class="col-lg-12 ">
                    <div class="col-lg-3">
                      <div class="form-group">
                        <label for="name">Service Period UpTo (In Years)</label>
                        <input type="text" name="srv_prd" onKeyPress="return validateNumber(event)" placeholder="Enter Service Period " class="form-control service_period" required autocomplete="off" id="service_period">
                      </div>
                    </div>
                    <div class="col-lg-3">
                      <div class="form-group">
                        <label for="amount">Salary Percentage (In Times)</label>
                        <input type="text" name="sal_pr" onKeyPress="return validateNumber(event)" placeholder="Salary  Percentage" class="form-control sp" required autocomplete="off" id="sp">
                      </div>
                    </div>
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label>Add More </label>
                        <div id="AddPrblm">
                          <button class="btn btn-primary AddPrblm" id="addprblm">+</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="amount">Message</label>
                    <textarea name="mymsg" placeholder="Enter Message" class="form-control" id="mymsg" autocomplete="off"></textarea>
                    <div id="Errormsg" style="display:none;" align="center">
                      <strong style="color:red;font-size: 12px;" id="errorMsg"></strong>
                    </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                echo "upcrdtsbmt";
                                              } else {
                                                echo "crdtsbmt";
                                              } ?>" id="crdtsbmt" value="<?php if (isset($_GET['id'])) {
                                                                            echo "UPDATE";
                                                                          } else {
                                                                            echo "SUBMIT";
                                                                          } ?>" class="btn btn-success mr-2" style="float:right;">
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields = 100;
    var wrapper = $(".addProblem");
    var add_button = $(".AddPrblm");
    var x = 1;

    $(add_button).click(function(e) {
      e.preventDefault();
      if (x < max_fields) {
        x++;

        $(wrapper).append(`
        <div class="col-lg-12">
          <div class="col-lg-3">
            <div class="form-group">
              <label>Service Period UpTo (In Years)</label>
              <input type="text" name="service_period[]" onKeyPress="return validateNumber(event)" placeholder="Enter Service Period" class="form-control service_period" required autocomplete="off">
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label>Salary Percentage (In Times)</label>
              <input type="text" name="sp[]" onKeyPress="return validateNumber(event)" placeholder="Salary Percentage" class="form-control sp" autocomplete="off" id="sp">
            </div>
          </div>
          <label>Action</label><br>
          <button class="btn btn-danger remove_problem" style="margin-top:5px;">X</button>
        </div>
      `);
      }
    });

    $(wrapper).on("click", ".remove_problem", function(e) {
      e.preventDefault();
      $(this).closest(".col-lg-12").remove();
      x--;
    });
  });
</script>
<script>
  $(document).ready(function() {
    $("#crdtsbmt").click(function() {
      let isValid = true;
      $(".error").remove();
      $(".service_period, .sp, #mymsg").css("border", "");

      const periods = $(".service_period");
      const salaries = $(".sp");

      periods.each(function(i) {
        const period = $(this);
        const salary = $(salaries[i]);

        // Validate Service Period
        if (period.val().trim() === "") {
          period.css("border", "1px solid #ec1313");
          period.after('<div class="error" style="color:red;font-size:12px;">Enter Service Period!</div>');
          period.focus();
          isValid = false;
          return false;
        }

        if (salary.val().trim() === "") {
          salary.css("border", "1px solid #ec1313");
          salary.after('<div class="error" style="color:red;font-size:12px;">Enter Salary Percentage!</div>');
          salary.focus();
          isValid = false;
          return false;
        }
      });

      if (isValid) {
        const msg = $("#mymsg").val().trim();
        if (msg === "") {
          $("#errorMsg").text("Enter Message");
          $("#Errormsg").show().delay(6000).fadeOut();
          $("#mymsg").css("border", "1px solid #ec1313").focus();
          isValid = false;
        }
      }
      return isValid;
    });
  });
</script>

<script type="text/javascript">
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
</script>
<script type="text/javascript">
  $('#service_period').keypress(function(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode == 8 || charCode == 37) {
      return true;
    } else if (charCode == 46 && $(this).val().indexOf('.') != -1) {
      return false;
    } else if (charCode > 31 && charCode != 46 && (charCode < 48 || charCode > 57)) {
      return false;
    }
    return true;
  });
</script>
<script type="text/javascript">
  $('#sp').keypress(function(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode == 8 || charCode == 37) {
      return true;
    } else if (charCode == 46 && $(this).val().indexOf('.') != -1) {
      return false;
    } else if (charCode > 31 && charCode != 46 && (charCode < 48 || charCode > 57)) {
      return false;
    }
    return true;
  });
</script>
<script>
  $(document).ready(function() {
    $("#suplr_id").change(function() {
      var suplr_id = $(this).val();
      if (suplr_id != "") {
        $.ajax({
          url: "getjo_no.php",
          data: {
            s_id: suplr_id
          },
          type: 'POST',
          success: function(response) {
            var resp = $.trim(response);
            $("#po_no").html(resp);
          }
        });
      }
    });

    $("#po_no").change(function() {
      var po_no = $(this).val();
      if (po_no != "") {
        $.ajax({
          url: "getjo_vlu.php",
          data: {
            po: po_no
          },
          type: 'POST',
          success: function(response) {
            var resp = $.trim(response);
            $("#po_value").val(resp);
          }
        });
      }
    });
  });
</script>
<script>
  $(function() {
    $("#datepicker").datepicker({
      changeMonth: true,
      changeYear: true,
      yearRange: "-100:+0",
      dateFormat: "dd MM yy"
    });
  });
</script>