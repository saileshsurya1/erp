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
                url: "<?php echo SITE_URL; ?>/basic/master_fin/paymentAccess/fetch_payment_data.php?id=" + id,
                success: function(data) { 
                var paymentData = JSON.parse(data);
                console.log (paymentData);
                $el = $('<option></option>').val(paymentData.payment).html(paymentData.payment);
                $el = $el.attr("selected", "selected");
                $('#payment').append($el);
                var selectedEmployees = paymentData.employees.split(',').map(Number);
                $("#employees").val(selectedEmployees);
                $("#payment, #employees").trigger("change");
                },
                error: function(xhr, status, error) {
                    console.log("AJAX request failed with status " + status + ": " + error);
                }
            });
        }
    }
    function editvalidatefunction() {
        $(".error-message").text("");
        var payment = $("#payment").val();
        var employees = $("#employees").val();
        var urlParams = new URLSearchParams(window.location.search);       
        var id = urlParams.get("id"); 
        if (payment === '') {
            $("#payment_idmsg").html("Please enter Payment.");
            $("#errorpayment_id").show().delay(6000).fadeOut();
            $('#payment').css("border", "1px solid #ec1313");
            $('#payment').focus();
            $("#payment").delay(5000).css("border", "1px solid #ccc");
            return false;
        } else {
            var formData = new FormData(document.getElementById("userForm"));
            var url = "<?php echo SITE_URL; ?>/basic/master_fin/paymentAccess/update_payment.php?id=" + id;
            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {    
                    if (data == 1) {
                        alert("Payment access updated successfully");
                        window.location.href = 'mngpaymentdtls.php';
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
        var payment = $("#payment").val();
        var employees = $("#employees").val();
        if (payment == '') {
            $("#payment_idmsg").html("Please, Enter Payment.");
            $("#errorpayment_id").show().delay(6000).fadeOut();
            $('#payment').css("border", "1px solid #ec1313");
            $('#payment').focus();
            $("#payment").delay(5000).css("border", "1px solid #ccc");
            return false;
            }else if (!employees || employees.length === 0) {
            $("#emp_idmsg").html("Please, Select at least one Employee");
            $("#erroremployees_id").show().delay(6000).fadeOut();
            $("#employees").css("border", "1px solid #ec1313");
            $("#employees").focus();
            $("#employees").delay(5000).css("border", "1px solid #ccc");
            return false;
            }else {
            var formData = new FormData(document.getElementById("userForm"));
            $.ajax({
                type: "POST",
                url: "<?php echo SITE_URL; ?>/basic/master_fin/paymentAccess/insert_payment.php",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data == 1) {
                        alert("Payment Request Added Successfully");
                        window.location.href = 'mngpaymentdtls.php';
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
          <h4 class="m-1"><?php if(isset($_GET['id'])) { echo "Update Payment Access:"; } else { echo "Add Payment" ;} ?></h4>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="list_icon text-right mt-1">
            <a href="mngpaymentdtls.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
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
                            <label for="payment">Payment Request Access</label>
                            <select name="payment" class="form-control select2" id="payment">
                                <option value="">--Select--</option>                                
                                <?php
                                $orgn = mysqli_query($con, "SELECT * FROM `master_type_dtls` WHERE `status` = '1' AND `parent_id` = 26 ORDER BY `mstr_type_value` DESC");
                                while ($roworg = mysqli_fetch_object($orgn)) {
                                $checkQuery = "SELECT `id` FROM `fin_payment_access` WHERE `payment` = '$roworg->mstr_type_value' AND `status` = '0'";
                                $checkResult = mysqli_query($con, $checkQuery);

                                if (!$checkResult) {                               
                                echo "Error checking duplicate payment: " . mysqli_error($con);
                                exit;
                                }
                                $rowcount = mysqli_num_rows($checkResult);
                                if ($rowcount == 0) {
                                echo "<option value='" . $roworg->mstr_type_value . "'>" . $roworg->mstr_type_value . "</option>";
                                }
                                }
                                ?>
                            </select>
                            <span id="payment-error" class="error-message" style="color: red;"></span>
                            <div class="col-md-12" id="errorpayment_id"         style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="payment_idmsg"></strong>
                            </div>
                            </div>
                        </div>
                    </div>
                        <div class="col-lg-4 col-md-6 col-sm-4" id="emp" style="display">
                            <div class="form-group">
                              <label for="payment">Employees</label>
                                    <select name="employees[]" class="form-control select2" id="employees" multiple="multiple">
                                      
                                      <option value="">--Select--</option>
                                      <?php
                                                $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                                $efq = mysqli_query($con, $eq);
                                                while ($egq = mysqli_fetch_object($efq)) {
                                                ?>
                                                   <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                                <?php } ?>
                                   </select>
                                <span id="cin_no-error" class="error-message" style="color: red;"></span>
                                <div class="col-md-12" id="erroremployees_id" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="emp_idmsg"></strong>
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



        
   
    