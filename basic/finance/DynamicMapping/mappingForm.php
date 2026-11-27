<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../workflownotif.php'); ?>
<?php require_once '../../new_header.php'; ?>
<?php include('../../approvalmatrixfunction.php'); ?>
<title>Dynamic Mapping </title>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<style type="text/css">
    .iti {
        position: relative;
        display: block;
    }
</style>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
date_default_timezone_set('Asia/Kolkata');
$datetime = date('Y-m-d H:i:s');
ini_set('display_errors', 1);
error_reporting(E_ALL);
$sq = mysqli_query($con, "select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
while ($rrs = mysqli_fetch_array($sq)) {
    $cnnn = $rrs['fullname'];
}
?>
<?php
if (isset($_POST['submit'])) {

// print_r($_POST); die();
    mysqli_begin_transaction($con);
    try
    {
        $type_name = mysqli_escape_string($con, $_POST['orgnm']); 
        $typeto_name = mysqli_escape_string($con, $_POST['bank']);
        $ac_no =  $_POST['typeno'];
        $descp = mysqli_escape_string($con, $_POST['descp']);
        $date = date("Y-m-d H:i:s"); 
        $creator =  $sessionid; 
        $status = 1;
        // Multiple Employee
        $employee_ids = "";
        if (!empty($_POST['employee'])) {
            $employee_ids = implode(",", $_POST['employee']);
        }
        $checkssql2 = mysqli_query($con, "SELECT COUNT(ID) as count FROM `fin_dyanamic_maping` WHERE  map_to = 'Bank' AND ac_no = '".$ac_no."'");
        $result = mysqli_fetch_object($checkssql2);
        $count = $result->count;
        if($count > 0){
            throw new Exception("This Account Number already Existed !");
        }
        $sql=mysqli_query($con, "INSERT INTO fin_dyanamic_maping (map_with, map_to, type_name, typeto_name, ac_no, employee_id, `date`, crateor, `status`) VALUES ('Organisation', 'Bank', '$type_name', '$typeto_name', '$ac_no', '$employee_ids', '$date', '$creator', '$status')");
        if(!$sql)
        {
            throw new Exception("Unable to store data into fin_dyanamic_maping table");
        }
        $last_insert_id = mysqli_insert_id($con);
        if (!empty($_POST['payment_modes'])) 
        {
            foreach ($_POST['payment_modes'] as $index => $modeId) {
                $maxAmt = $_POST['max_amount'][$index];
                $minAmt = $_POST['min_amount'][$index];
                $sql3 = mysqli_query($con, "INSERT INTO `fin_dyanamic_maping_paymode`(`parent_id`, `mode_id`,`max_amt`, `min_amt`, `status`) VALUES ('$last_insert_id','$modeId','$maxAmt','$minAmt','1')");
                if(!$sql3)
                {
                    throw new Exception("Unable to store data into fin_dyanamic_maping_paymode table");
                }
            }
        }


        //database column name change
        // $sql2 = mysqli_query($con, "INSERT INTO `fin_dyanamic_maping_his`(`parent_id`, `descp`,`remark`, `created_by`, `date`, `ip_address`) VALUES ('$last_insert_id','$descp','Created Newly','$creator','$date','$user_ip')");
        $sql2 = mysqli_query($con, "INSERT INTO fin_dyanamic_maping_his (parent_id, descp, remark, group_id, stage_name, approved_by, status, message, check_status, stage_no, hold_days, created_by, date, ip_address) VALUES ('$last_insert_id', '$descp', 'Created Newly', '1', '0', '$creator', '0', 'Dynamic Mapping Added Successfully', '0', '0', '0', '$creator', '$date', '$user_ip')");

       if (!$sql2) {
            throw new Exception("Unable to store data into fin_dyanamic_maping_his table");
        }  
     /******** Workflow Notification ********/
          $menuurl = "finance/DynamicMapping/DynamicMapping.php";
          $menuid = getMenuById($con,$menuurl);
          $empid = $_SESSION['ERP_SESS_ID'];
          $dept_id = getdeptid($con,$empid);
          $stage_no = '0';
          $status = '0';
          $reqamount = 0;
          $rate = 0;
          $project_id=0;
          $subproj_id=0;
          $employeeid = getapprover($con,$menuid,$stage_no,$status,$project_id,$subproj_id,$dept_id,$reqamount,$empid);
          $status_type = "Added";
          $last_id = '0';
          $notmsg = "Dynamic Mapping ID: ".$last_insert_id." Added By ".$_SESSION['ERP_SESS_FULLNAME']." Pending For Approval In First Stage";
          //   sendWfnotification($con,$notmsg,$last_id,"RENT",'0',$rate,$employeeid,$menuurl,$empid);
          saveNotice($con, $last_id, "Dynamic Mapping", '0', $menuurl, $rate, $notmsg, $employeeid, $_SESSION['ERP_SESS_ID'], $datetime);
          $module = "Dynamic Mapping";
          $sub_module = "Dynamic Mapping Approval";
          $sub_sub_module = "";
          $sub_sub_sub_module = "";
          $sts_dtls = "Raised"; // put action status details 
          $ipaddress = $_SERVER['REMOTE_ADDR'];
          $reqbyid = $_SESSION['ERP_SESS_ID'];
          $module_dtls = "finance/DynamicMapping/DynamicMapping.php?id=" . $last_insert_id;
          //   storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
          mysqli_commit($con);
          $_SESSION['msg'] = "Dynamic Mapping Approval Added Successfully";

        echo "<script>
                alert('Mapping Added Successfully');
                window.location='DynamicMapping.php';
              </script>";
        exit;

    } catch (Exception $e) {

        mysqli_rollback($con);

        echo "<script>
                alert('" . $e->getMessage() . "');
                window.location='mappingForm.php';
              </script>";
        exit;
    }
}
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2" style="margin: auto;">
                <div class="list_icon text-right mt-1">
                    <a href="DynamicMapping.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                </div>
            </div>
        </div>
        <div class="row">
            <form name="form" method="post" id="myForm" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="m-0">Dynamic Mapping </h4>
                        </div>
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="orgdetils">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group ">
                                        <label for="acnu">Organization</label>
                                        <select class="form-control select2" id="orgnm" name="orgnm">
                                        <option value="">---Select Organization---</option>
                                        <?php
                                           $sql = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE `status` ='1'");
                                           while($result = mysqli_fetch_object($sql)){
                                            echo "<option value='$result->id'>".$result->organisation."</option>";
                                           }
                                        ?>
                                        </select>
                                        <div class="col-md-12" id="errormapdivorg" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="errormapmsgorg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group ">
                                        <label for="acnu">Account Name</label>
                                        <select class="form-control select2" id="bank" name="bank">
                                          <option value="">---Select Account Name---</option>
                                        </select>
                                        <div class="col-md-12" id="errormapdivbank" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="errormapmsgbank"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="typnoe">
                                    <div class="form-group ">
                                        <label for="acnu">Account Number</label>
                                        <input type="text" class="form-control" id="accno" name="typeno" readonly>
                                        <div class="col-md-12" id="errormapdivaccno" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="errormapmsgaccno"></strong>
                                        </div>                                        
                                    </div>
                                </div>
                            <!-- Added Shiva  -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="branch_name">Branch Name</label>
                                        <input type="text" class="form-control" id="branch_name" name="branch_name" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="ifsc_code">IFSC Code</label>
                                        <input type="text" class="form-control" id="ifsc_code" name="ifsc_code" readonly>
                                    </div>
                                </div>
                            <!-- End Shiva  -->

                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="bank_name">Bank Nick Name</label>
                                        <input type="text" class="form-control" id="bank_name" name="bank_name" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="bank_name">Main Bank Name</label>
                                        <input type="text" class="form-control" id="main_bank_name" name="main_bank_name" readonly>
                                    </div>
                                </div>
                                <!-- added shiva Employee detaiss -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Name of Employee <span style="color:red">*</span></label>
                                        <select class="form-control select2" id="employee" name="employee[]" multiple style="width:100%;">
                                            <?php
                                            $sql = mysqli_query($con,"SELECT id, fullname FROM mstr_emp WHERE status='1' ORDER BY fullname ASC ");
                                            while($row = mysqli_fetch_object($sql)){
                                            ?>
                                                <option value="<?php echo $row->id; ?>">
                                                    <?php echo $row->fullname; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                        <div class="col-md-12" id="erroremployeediv" style="display:none;" align="center">
                                            <strong id="erroremployeemsg" style="color:red;font-size:10px;"></strong>
                                        </div>
                                    </div>
                                </div>
                                <!-- end -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group" id="reloadpay">
                                        <label for="payment_mode">Mode of Payment</label>
                                        <select id="payment_mode" name="payment_mode" class="form-control">
                                            <option value="">---Select Payment Mode---</option>
                                            <?php
                                               $sql1 = mysqli_query($con,"SELECT * FROM `fin_dyanamic_payment_mode` WHERE `status`='1'");
                                               while($result1 = mysqli_fetch_object($sql1))
                                               {
                                                echo "<option value='$result1->id' data-name='$result1->mode_name'>".$result1->mode_name."</option>";
                                               }
                                            ?>
                                        </select>
                                        <div class="col-md-12" id="errormapdivmode" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="errormapmsgmode"></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Selected Payment Mode</th>
                                                <th>Minimum Amount</th>
                                                <th>Maximum Amount</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="selected_modes"> 
                                            <!-- PHP-generated table rows will be inserted here -->
                                        </tbody>
                                    </table>
                                </div>
                                <div id="mofpay"></div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="sub">
                                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
                                    <div class="form-group">
                                        <textarea class="form-control" name="descp" id="descp"></textarea>
                                        <div class="col-md-12" id="errordescpdiv" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="errordescpmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-danger" name="submit" id="submit" style="margin:2rem 0 0 auto;display:block">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>
</div>


<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).on("change", "#mapwith", function() {
        $("#orgdetils").css('display', 'block')      
    });
    $(document).on("change", "#orgnm", function() {
        var org_id = $(this).val();
        var type = 'bank';
        if(org_id !='')
        {
            $.ajax({
                url: "get_data.php",
                type: 'POST',
                data: { org_id:org_id,type:type},
                success: function(response) {
                    $("#bank").html(response); // Populate account number dropdown
                    $(".select2").select2(); // Initialize select2 if used
                }
            });  
        }
        $("#bank").html("<option value=''>---Select Account Name---</option>");
        $("#accno").val(''); // reset account number 
        $("#bank_name").val(''); // reset Set bank name in input field
        $("#main_bank_name").val(''); // reset Set main bank name in input field
        // $("#typnoe").hide(); 
        $("#mofpay").html('');
    });
</script>
<script>
    $(document).ready(function() {
        $(document).on("change", "#bank", function() {
        var bank_nm = $(this).val();
        var org_id = $("#orgnm").val();
        
        if (bank_nm != '') {
            $.ajax({
                url: "get_accnum.php",
                type: 'POST',
                data: { bank_nm: bank_nm, orgid: org_id },
                dataType: 'json', // Expect JSON response
                success: function(response) {
                    if (response.status == 'success') {
                        $("#accno").val(response.acc_number); // Populate account number dropdown
                        $("#bank_name").val(response.bank_name); // Set bank name in input field
                        $("#branch_name").val(response.branch); // Set bank name in input field
                        $("#ifsc_code").val(response.ifsc); // Set bank name in input field
                        $("#main_bank_name").val(response.main_bank_name); // Set main bank name in input field
                        $("#typnoe").show(); // Show the account number field
                        $(".select2").select2(); // Reinitialize select2
                    } else {
                        $("#accno").html('<option value="">No Account Number Found</option>');
                        $("#bank_name").val('');
                    }
                }
            });
        } else {
            $("#accno").val(''); // reset account number 
            $("#bank_name").val(''); // reset Set bank name in input field
            $("#ifsc_code").val(''); // reset Set bank name in input field
            $("#branch_name").val(''); // reset Set bank name in input field
            $("#main_bank_name").val(''); // reset Set main bank name in input field
        }
    });
    $(document).ready(function() {
        $("#payment_mode").change(function() {
            var selectedModeId = $(this).val();
            if (selectedModeId !== '') {
                // Check if the mode is already added
                if ($("#payment_details_" + selectedModeId).length) {
                    alert("This payment mode is already added!");
                    return;
                }

                $.ajax({
                    url: "dynamic_field.php",
                    type: 'POST',
                    data: { modeid: selectedModeId },
                    success: function(response) {
                        $("#selected_modes").append(response);

                        // Remove the selected option from the dropdown
                        $("#payment_mode option[value='" + selectedModeId + "']").remove();
                        
                        // Reset dropdown to default option
                        $("#payment_mode").val("");
                    }
                });
            }
        });

        // Remove added payment mode and restore it in the select dropdown
        $(document).on("click", ".remove-mode", function() {
            var modeId = $(this).data("mode-id");
            var modeName = $(this).data("mode-name"); // Retrieve mode name from button attribute

            // Remove the selected mode from the list
            $("#payment_details_" + modeId).remove();

            // Restore the option back into the select field
            $("#payment_mode").append('<option value="' + modeId + '">' + modeName + '</option>');
        });
    });

});
</script>
<script>
    $(document).ready(function() {
        $("#submit").on('click', function() {
            if ($("#orgnm").length) {
                var inputInDynamicDiv = $("#orgnm").val();
                if (inputInDynamicDiv === '') {
                    $("#errormapmsgorg").html("! Select Organisation");
                    $("#errormapdivorg").show().delay(6000).fadeOut();
                    $("#orgnm").siblings(".select2-container").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                    $("#orgnm").siblings(".select2-container").find(".select2-selection").focus();
                    setTimeout(function() {
                        $("#orgnm").siblings(".select2-container").css("border", ""); // Reset border color
                    }, 4000);
                    return false;
                }
            }
            if ($("#bank").length) {
                var inputInDynamicDiv = $("#bank").val();
                if (inputInDynamicDiv === '') {
                    $("#errormapmsgbank").html("! Select bank name");
                    $("#errormapdivbank").show().delay(6000).fadeOut();
                    $("#bank").siblings(".select2-container").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                    $("#bank").siblings(".select2-container").find(".select2-selection").focus();
                    setTimeout(function() {
                        $("#bank").siblings(".select2-container").css("border", ""); // Reset border color
                    }, 4000);
                    return false;
                }
            }
            if ($("#accno").length) {
                var inputInDynamicDiv = $("#accno").val();
                if (inputInDynamicDiv === '') {
                    $("#errormapmsgaccno").html("! Select account number");
                    $("#errormapdivaccno").show().delay(6000).fadeOut();
                    $("#accno").siblings(".select2-container").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                    $("#accno").siblings(".select2-container").find(".select2-selection").focus();
                    setTimeout(function() {
                        $("#accno").siblings(".select2-container").css("border", ""); // Reset border color
                    }, 4000);
                    return false;
                }
            }
            // Employee Validation
            if ($("#employee").length) {

                var employee = $("#employee").val();

                if (employee == null || employee.length == 0) {

                    $("#erroremployeemsg").html("! Select Employee");
                    $("#erroremployeediv").show().delay(6000).fadeOut();

                    $("#employee").siblings(".select2-container")
                        .css("border", "1px solid #ec1313");

                    $("#employee").siblings(".select2-container")
                        .find(".select2-selection")
                        .focus();

                    setTimeout(function () {
                        $("#employee").siblings(".select2-container")
                            .css("border", "");
                    }, 4000);

                    return false;
                }
            }
            if ($("tr[id^='payment_details_']").length === 0) {
                if ($("#payment_mode").length) {
                    var inputInDynamicDiv = $("#payment_mode").val();
                    if (inputInDynamicDiv === '') {
                        $("#errormapmsgmode").html("! Select account number");
                        $("#errormapdivmode").show().delay(6000).fadeOut();
                        $("#payment_mode").siblings(".select2-container").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                        $("#payment_mode").siblings(".select2-container").find(".select2-selection").focus();
                        setTimeout(function() {
                            $("#payment_mode").siblings(".select2-container").css("border", ""); // Reset border color
                        }, 4000);
                        return false;
                    }
                }
            }
            $("tr[id^='payment_details_']").each(function () 
            {
                let rowId = $(this).attr("id").replace("payment_details_", "");
                let maxAmount = $("#max_amount_" + rowId).val().trim();
                let minAmount = $("#min_amount_" + rowId).val().trim();

                $("#max_amount_" + rowId).val(maxAmount);
                $("#min_amount_" + rowId).val(minAmount);

                if (maxAmount === "") 
                {
                    alert("Maximum amounts cannot be empty!");
                    $("#max_amount_" + rowId).css("border", "1px solid #ec1313");
                    $("#max_amount_" + rowId).focus();
                    setTimeout(function() {
                        $("#max_amount_" + rowId).css("border", ""); // Reset border color
                    }, 4000);
                    return false;
                } 
                else if (minAmount === "") 
                {
                    alert("Minimum amounts cannot be empty!");
                    $("#min_amount_" + rowId).css("border", "1px solid #ec1313");
                    $("#min_amount_" + rowId).focus();
                    setTimeout(function() {
                        $("#min_amount_" + rowId).css("border", ""); // Reset border color
                    }, 4000);
                    return false;
                }
            });
            var descp = $("#descp").val();
            if (descp.trim() === '') {
                $("#errordescpmsg").html("! Description is required");
                $("#errordescpdiv").show().delay(6000).fadeOut();
                $("#descp").css("border", "1px solid #ec1313");
                $("#descp").focus();
                setTimeout(function() {
                    $("#descp").css("border", ""); // Reset border color
                }, 4000);
                return false;
            }
            return true;

        })
    })

// added shiva for employee
    $(document).ready(function () {
    $("#employee").select2({
        placeholder: "---Select Employee---",
        allowClear: true,
        width: "100%"
    });
});
</script>