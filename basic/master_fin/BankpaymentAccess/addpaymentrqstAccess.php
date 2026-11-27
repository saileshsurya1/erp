<?php 
    require_once('../../auth.php'); 
    require_once('../../config.php');
    include('../../workflownotif.php');   
    include "Rentfunctions.php";
    include('../../approvalmatrixfunction.php');
    require_once '../../new_header.php'; 
    $msg = ''; 
?>
<script>
    $(document).ready(function() {
        startclock();
        initializeFormForEdit();
    });
    function initializeFormForEdit() {
    var urlParams = new URLSearchParams(window.location.search);
    var id = urlParams.get("id");   
    if (id) {
            $.ajax({
                type: "GET",
                url: "<?php echo SITE_URL; ?>/basic/master_fin/paymentAccess/fetch_paymentrqst_data.php?id=" + id,
                success: function(data) { 
                var paymentData = JSON.parse(data);
                console.log (paymentData);
                $el = $('<option></option>').val(paymentData.first_approver).html(paymentData.first_approver);
                $el = $el.attr("selected", "selected");
                $el = $('<option></option>').val(paymentData.sec_approver).html(paymentData.sec_approver);
                $el = $el.attr("selected", "selected");
                $el = $('<option></option>').val(paymentData.third_approver).html(paymentData.third_approver);
                $el = $el.attr("selected", "selected");
                $el = $('<option></option>').val(paymentData.repayment_apprv).html(paymentData.repayment_apprv);
                $el = $el.attr("selected", "selected");
                var selectedEmployees1 = paymentData.first_approver.split(',').map(Number);
                var selectedEmployees = paymentData.sec_approver.split(',').map(Number);
                var selectedEmployees2 = paymentData.third_approver.split(',').map(Number);
                var repayment_apprv = paymentData.repayment_apprv.split(',').map(Number);
                $("#employees1").val(selectedEmployees1);
                $("#employees").val(selectedEmployees);
                $("#employees2").val(selectedEmployees2);
                $("#rep_employees").val(repayment_apprv);
                $("#first_approver, #employees1").trigger("change");
                $("#sec_approver, #employees").trigger("change");
                $("#third_approver, #employees2").trigger("change");
                $("#rep_employees, #rep_employees").trigger("change");
                },
                error: function(xhr, status, error) {
                    console.log("AJAX request failed with status " + status + ": " + error);
                }
            });
        }
    }
    function editvalidatefunction() {
        $(".error-message").text("");
        var employees1 = $("#employees1").val();
        var employees = $("#employees").val();
        var employees2 = $("#employees2").val();
        var rep_employees = $("#rep_employees").val();
        var urlParams = new URLSearchParams(window.location.search);       
        var id = urlParams.get("id"); 
        if (employees1 === '') {
            $("#payment_idmsg").html("Please enter Payment.");
            $("#errorpayment_id").show().delay(6000).fadeOut();
            $('#payment').css("border", "1px solid #ec1313");
            $('#payment').focus();
            $("#payment").delay(5000).css("border", "1px solid #ccc");
            return false;
        } else {
            var formData = new FormData(document.getElementById("userForm"));
            var url = "<?php echo SITE_URL; ?>/basic/master_fin/paymentAccess/update_paymentrqst.php?id=" + id;
            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {    
                    if (data == 1) {
                        alert("Payment access updated successfully");
                        window.location.href = 'mngpaymentrqst.php';
                    }else if(data == 2) {
                        alert("Error updating payment access. Please try again.");
                    }
                },
                error: function(xhr, status, error) {
                    console.log("AJAX request failed with status " + status + ": " + error);
                }
            });
        }
    }
    function validatefunction() {
        $(".error-message").text("");
        var employees1 = $("#employees1").val();
        var employees = $("#employees").val();
        var employees2 = $("#employees2").val();
        var rep_employees = $("#rep_employees").val();
        if (!employees1 || employees1.length === 0) {
            $("#employees1_idmsg").html("Please, Select at least one Employee");
            $("#erroremployees1_id").show().delay(6000).fadeOut();
            $('#employees1').css("border", "1px solid #ec1313");
            $('#employees1').focus();
            $("#employees1").delay(5000).css("border", "1px solid #ccc");
            return false;
        }else if (!employees || employees.length === 0) {
            $("#emp_idmsg").html("Please, Select at least one Employee");
            $("#erroremployees_id").show().delay(6000).fadeOut();
            $("#employees").css("border", "1px solid #ec1313");
            $("#employees").focus();
            $("#employees").delay(5000).css("border", "1px solid #ccc");
            return false;
        }else if (!employees2 || employees2.length === 0) {
            $("#emp_idmsg2").html("Please, Select at least one Employee");
            $("#erroremployees2_id").show().delay(6000).fadeOut();
            $("#employees2").css("border", "1px solid #ec1313");
            $("#employees2").focus();
            $("#employees2").delay(5000).css("border", "1px solid #ccc");
            return false;
        }else if (!rep_employees || rep_employees.length === 0) {
            $("#rep_employeesmsg").html("Please, Select at least one Employee");
            $("#erroremployees_id").show().delay(6000).fadeOut();
            $("#rep_employees").css("border", "1px solid #ec1313");
            $("#rep_employees").focus();
            $("#rep_employees").delay(5000).css("border", "1px solid #ccc");
            return false;
        }else {
            var formData = new FormData(document.getElementById("userForm"));
            $.ajax({
                type: "POST",
                url: "<?php echo SITE_URL; ?>/basic/master_fin/paymentAccess/insert_payment_request.php",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data == 1) {
                        alert("Payment Request Added Successfully");
                        window.location.href = 'mngpaymentrqst.php';
                    } else if (data == 2) {
                        alert("Duplicate payment access! Please try new payment");
                        window.location.href = 'addpaymentAccess.php';
                    } else if (data == 3) {
                        alert("Data is Not inserted !please try again");
                        window.location.href = 'addpaymentAccess.php';
                    }
                },
                error: function(xhr, status, error) {
                    console.log("Something went wrong: " + error);
                }
            });
        }
    }
</script>
<div id="page-wrapper">
    <section class="top-sec">
      <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <h4 class="m-1"><?php if(isset($_GET['id'])) { echo "Update Payment Request:"; } else { echo "Add Payment Request" ;} ?></h4>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="list_icon text-right mt-1">
            <a href="mngpaymentrqst.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
          </div>
        </div>
      </div>
      <div><?php echo $msg; ?></div>     
      <div class="row"> 
      <!-- Body Starts Here -->
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel panel-default">
          <div class="panel-body p-1">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div id="message">
                  <?php
                      if (!empty($msg)) {
                          echo "<p style='color: " . ($sql ? 'green' : 'red') . ";'><strong>$msg</strong></p>";
                      }
                  ?>
                </div>
                <form name="form" id="userForm" class="forms-sample" enctype="multipart/form-data">
              
                    <!-- START OF DEPARTMENT DETAILS -->
                    <fieldset style="margin-left: 10px;">
                        <legend><h5><b style="color: #752c2c;">&nbsp;</b></h5></legend>
                        <div class="col-lg-12">
                            <div class="col-lg-4 col-md-6 col-sm-4">
                                <div class="form-group">
                                    <input type="hidden" id="action" name="action" value="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "usrsbmt";} ?>">
                                    <div class="form-group">
                                        <label for="payment">First Aprover</label>
                                        <select name="employees1[]" class="form-control select2" id="employees1" multiple="multiple">
                                          <option value="">--Select--</option>
                                          <?php
                                            $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                            $efq = mysqli_query($con, $eq);
                                            while ($egq = mysqli_fetch_object($efq)) {
                                            ?>
                                               <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                            <?php } ?>
                                        </select>
                                        <span id="employees1-error" class="error-message" style="color: red;"></span>
                                        <div class="col-md-12" id="erroremployees1_id" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="employees1_idmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-4" id="emp">
                                <div class="form-group">
                                  <label for="payment">Second Approver</label>
                                        <select name="employees[]" class="form-control select2" id="employees" multiple="multiple">
                                           <?php
                                        $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                        $efq = mysqli_query($con, $eq);
                                        while ($egq = mysqli_fetch_object($efq)) {
                                        ?>
                                           <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                        <?php } ?>
                                       </select>
                                    <span id="emp_id-error" class="error-message" style="color: red;"></span>
                                    <strong style="color:red;font-size: 12px;" id="emp_idmsg"></strong>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-4" id="emp">
                                <div class="form-group">
                                  <label for="payment">Third Approver</label>
                                        <select name="employees2[]" class="form-control select2" id="employees2" multiple="multiple">
                                           <?php
                                        $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                        $efq = mysqli_query($con, $eq);
                                        while ($egq = mysqli_fetch_object($efq)) {
                                        ?>
                                           <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                        <?php } ?>
                                       </select>
                                    <span id="emp_id-error2" class="error-message" style="color: red;"></span>
                                    <strong style="color:red;font-size: 12px;" id="emp_idmsg2"></strong>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-4" id="emp">
                                <div class="form-group">
                                  <label for="payment">Repayment Approver</label>
                                        <select name="rep_employees[]" class="form-control select2" id="rep_employees" multiple="multiple">
                                           <?php
                                            $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                            $efq = mysqli_query($con, $eq);
                                            while ($egq = mysqli_fetch_object($efq)) {
                                            ?>
                                               <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                            <?php } ?>
                                       </select>
                                    <span id="rep_employees-error" class="error-message" style="color: red;"></span>
                                    <strong style="color:red;font-size: 12px;" id="rep_employeesmsg"></strong>
                                </div>
                            </div>
                        </div>                    
                        <?php
                          if(isset($_GET['id'])){
                              echo '<input type="button" class="btn btn-success mr-2" value="UPDATE" style="float:right;" onclick="editvalidatefunction();">';
                          } else {
                              echo '<input type="button" class="btn btn-success mr-2" value="ADD" style="float:right;" onclick="validatefunction();">';
                          }
                        ?>
                   </fieldset>                                                        
                    <!-- END OF DEPARTMENT DETAILS -->
                </form>
                </div>
          </div>
        </div>
      </div>
    <p style="padding-top:20px;">&nbsp;</p>
    </div>
  </section>
</div>
<?php
  require_once('../../new_footer.php');
?>



        
   
    