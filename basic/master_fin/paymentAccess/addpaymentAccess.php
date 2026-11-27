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
        <?php 
            if(isset($_GET['id'])){ ?>
                initializeFormForEdit();
        <?php } ?>   
        <?php if(!isset($_GET['id'])){ ?>
            $("#type").change(function () {
                var selectedValue = $(this).val();
                $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/master_fin/paymentAccess/payment_request_access.php",
                type: 'GET',
                data: { type: selectedValue }, // Fix data format
                success: function (response) {
                    var res = $.trim(response);
                    $("#payment").html(res);
                },
                error: function () {
                    alert("Failed to fetch data");
                }
                });
            });
        <?php } ?>
       
        
    });
    function initializeFormForEdit() {
        var urlParams = new URLSearchParams(window.location.search);
        var id = urlParams.get("id");   
        if(id){
            $.ajax({
                type: "GET",
                url: "<?php echo SITE_URL; ?>/basic/master_fin/paymentAccess/fetch_payment_data.php?id=" + id,
                success: function(data) { 
                var paymentData = JSON.parse(data);
                console.log (paymentData);
                $el = $('<option></option>').val(paymentData.payment).html(paymentData.payment);
                $el = $el.attr("selected", "selected");
                //$('#payment').append($el);
                $('#type').val(paymentData.type).trigger('change');
                var selectedEmployees = paymentData.employees.split(',').map(Number);
                $("#employees").val(selectedEmployees);
                $("#employees").trigger("change");
                },
                error: function(xhr, status, error) {
                    console.log("AJAX request failed with status " + status + ": " + error);
                }
            });
        }
    }
    function editvalidatefunction() {
        $(".error-message").text("");
        var type = $("#type_value").val();
        var payment = $("#payment_value").val();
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
        var type = $("#type").val();
        if (payment == '') {
            $("#payment_idmsg").html("Please, Enter Payment.");
            $("#errorpayment_id").show().delay(6000).fadeOut();
            var $paymentSelect = $("#payment").siblings(".select2-container").find(".select2-selection");
            $paymentSelect.css("border", "1px solid #ec1313").focus();
            setTimeout(function() {
                $paymentSelect.css("border", "1px solid #ccc");
            }, 6000);
            return false;
        }else if (!employees || employees.length === 0) {
            $("#emp_idmsg").html("Please, Select at least one Employee");
            $("#erroremployees_id").show().delay(6000).fadeOut();
            var $employeeSelect = $("#employees").siblings(".select2-container").find(".select2-selection");
            $employeeSelect.css("border", "1px solid #ec1313").focus();
            setTimeout(function() {
                $employeeSelect.css("border", "1px solid #ccc");
            }, 6000);
            return false;
        }else if (!type) {
            $("#type_idmsg").html("Please, Select type");
            $("#errortype_id").show().delay(6000).fadeOut();
            var $typeSelect = $("#type").siblings(".select2-container").find(".select2-selection");
            $typeSelect.css("border", "1px solid #ec1313").focus();
            setTimeout(function() {
                $typeSelect.css("border", "1px solid #ccc");
            }, 6000);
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
                            <div class="col-lg-3 col-md-3 col-sm-4">
                                <div class="form-group">
                                   <label for="type">Type</label>
                                   <select name="type" class="form-control select2" id="type" <?php echo isset($_GET['id']) ? 'disabled' : ''; ?> >
                                   <option value="">--Select--</option>
                                        <option value="0">Normal</option>
                                        <option value="1">Urgent</option>
                                    </select>
                                    <span id="cin_no-error" class="error-message" style="color: red;"></span>
                                    <div class="col-md-12" id="errortype_id" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 12px;" id="type_idmsg"></strong>
                                    </div>
                                </div>
                            </div> 
                            <div class="col-lg-3 col-md-3 col-sm-4">
                                <div class="form-group">
                                    <input type="hidden" id="action" name="action" value="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "usrsbmt";} ?>">
                                    <div class="form-group">
                                    <label for="payment">Payment Request Access</label>
                                    <select name="payment" class="form-control select2" id="payment" <?php echo isset($_GET['id']) ? 'disabled' : ''; ?>>
                                        <?php
                                        if(isset($_GET['id'])){
                                            $id = $_GET['id'];
                                            $checkQuery = "SELECT `payment`,`type` FROM `fin_payment_access` WHERE `id` = '$id'";
                                            $checkResult = mysqli_query($con, $checkQuery);
                                            $result = mysqli_fetch_object($checkResult);
                                            echo "<option value='" . $result->payment . "'>" . $result->payment . "</option>";
                                        }else{
                                            echo "<option value=''>--Select--</option>"; 
                                        }
                                        ?>
                                    </select>
                                    <?php
                                    if(isset($_GET['id'])){ ?>
                                        <input type="hidden" name="payment_value" id="payment_value" value="<?php echo $result->payment ?>">
                                        <input type="hidden" name="type_value" id="type_value" value="<?php echo $result->type ?>">
                                    <?php } ?>
                                    <span id="payment-error" class="error-message" style="color: red;"></span>
                                    <div class="col-md-12" id="errorpayment_id"         style="display:none;" align="center">
                                    <strong style="color:red;font-size: 12px;" id="payment_idmsg"></strong>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-4" id="emp" style="display">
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



        
   
    