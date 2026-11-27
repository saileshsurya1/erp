<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php');
require_once '../../new_header.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo "<script>alert('Invalid ID'); window.location='DynamicMapping.php';</script>";
    exit;
}
$getMapping = mysqli_query($con, "SELECT * FROM fin_dyanamic_maping WHERE id='$id' LIMIT 1");
if (!$getMapping || mysqli_num_rows($getMapping) == 0) {
    echo "<script>alert('Mapping Not Found'); window.location='DynamicMapping.php';</script>";
    exit;
}
    $mapping = mysqli_fetch_assoc($getMapping);
    $org_id       = $mapping['type_name'];
    $bank_acc_id  = $mapping['typeto_name'];
    $ac_no        = $mapping['ac_no'];
    $employee_ids = !empty($mapping['employee_id']) ? explode(',', $mapping['employee_id']) : array();
    $acc_number = "";
    $bank_name = "";
    $branch = "";
    $ifsc = "";
    $main_bank_name = "";

$getAccount = mysqli_query($con, "SELECT c.accnm,c.accntnum,c.bnkname,fb.bnkname,fb.branch,fb.ifsc,fb.nickname,fbn.bankname AS main_bank_name FROM fin_bankaccount c LEFT JOIN fin_bank fb ON c.bnkname=fb.id LEFT JOIN fin_bankname fbn ON fb.nickname=fbn.id WHERE c.id='$bank_acc_id' LIMIT 1");
    if ($getAccount && mysqli_num_rows($getAccount) > 0) {
        $account = mysqli_fetch_assoc($getAccount);
        $acc_number    = $account['accntnum'];
        $bank_name     = $account['bnkname'];
        $branch        = $account['branch'];
        $ifsc          = $account['ifsc'];
        $main_bank_name = $account['main_bank_name'];
    }
    $descp = "";
$getHistory = mysqli_query($con, "SELECT descp FROM fin_dyanamic_maping_his WHERE parent_id='$id' ORDER BY id ASC LIMIT 1");
if ($getHistory && mysqli_num_rows($getHistory) > 0) {
    $history = mysqli_fetch_assoc($getHistory);
    $descp = $history['descp'];
}
if (isset($_POST['update'])) {
    mysqli_begin_transaction($con);
    try {
        $type_name = mysqli_real_escape_string($con, $_POST['orgnm']);
        $typeto_name = mysqli_real_escape_string($con, $_POST['bank']);
        $ac_no = mysqli_real_escape_string($con, $_POST['typeno']);
        $descp = mysqli_real_escape_string($con, $_POST['descp']);
        $date = date("Y-m-d H:i:s");
        $creator = $_SESSION['ERP_SESS_ID'];
        $user_ip = $_SERVER['REMOTE_ADDR'];
        $employee_ids_update = "";
        if (!empty($_POST['employee'])) {
            $employee_ids_update = implode(",", $_POST['employee']);
        }
        $check = mysqli_query($con, "SELECT COUNT(id) AS cnt FROM fin_dyanamic_maping WHERE map_to='Bank' AND ac_no='$ac_no' AND id != '$id'");
        if (!$check) {
            throw new Exception(mysqli_error($con));
        }
        $checkRow = mysqli_fetch_assoc($check);
        if ((int)$checkRow['cnt'] > 0) {
            throw new Exception("This Account Number already Existed !");
        }
        $update = mysqli_query($con, "UPDATE fin_dyanamic_maping SET type_name='$type_name', typeto_name='$typeto_name', ac_no='$ac_no', employee_id='$employee_ids_update', date='$date' WHERE id='$id'");

        if (!$update) {
            throw new Exception("Unable to update fin_dyanamic_maping table");
        }
        $deleteMode = mysqli_query($con, "DELETE FROM fin_dyanamic_maping_paymode WHERE parent_id='$id'");
        if (!$deleteMode) {
            throw new Exception("Unable to delete old payment modes");
        }

        if (!empty($_POST['payment_modes'])) {
            foreach ($_POST['payment_modes'] as $index => $modeId) {
                $modeId = mysqli_real_escape_string($con, $modeId);
                $maxAmt = mysqli_real_escape_string($con, $_POST['max_amount'][$index]);
                $minAmt = mysqli_real_escape_string($con, $_POST['min_amount'][$index]);
                $insertMode = mysqli_query($con, "INSERT INTO fin_dyanamic_maping_paymode (parent_id,mode_id,max_amt,min_amt,status) VALUES ('$id','$modeId','$maxAmt','$minAmt','1')");
                if (!$insertMode) {
                    throw new Exception("Unable to insert payment mode");
                }
            }
        }
        $historyInsert = mysqli_query($con, "INSERT INTO fin_dyanamic_maping_his (parent_id,descp,remark,group_id,stage_name,approved_by,status,message,check_status,stage_no,hold_days,created_by,date,ip_address) VALUES ('$id','$descp','Updated','1','0','$creator','0','Dynamic Mapping Updated Successfully','0','0','0','$creator','$date','$user_ip')");
        if (!$historyInsert) {
            throw new Exception("Unable to insert history");
        }
        mysqli_commit($con);
        $_SESSION['msg'] = "Dynamic Mapping Updated Successfully";
        echo "<script>
                alert('Dynamic Mapping Updated Successfully');
                window.location='DynamicMapping.php';
              </script>";
        exit;
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo "<script>
                alert('" . addslashes($e->getMessage()) . "');
                window.location='edit_form.php?id=" . $id . "';
              </script>";
        exit;
    }
}
?>
<title>Edit Dynamic Mapping</title>
<div id="page-wrapper">
<section class="top-sec">
<div class="row">
<div class="col-lg-12">
<div class="list_icon text-right mt-1">
<a href="DynamicMapping.php">
<i class="fa-solid fa-square-left fa-2xl"></i>
</a>
</div>
</div>
</div>
<form method="post" id="editForm">
  <div class="panel panel-default">
        <div class="panel-heading">
        <h4 class="m-0">Edit Dynamic Mapping</h4>
        </div>
     <div class="panel-body">
            <!-- Organization -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label>Organization</label>
                    <select class="form-control select2" id="orgnm"  name="orgnm">
                        <option value="">---Select Organization---</option>
                        <?php
                        $sqlOrg = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE status='1'");
                        while ($org = mysqli_fetch_assoc($sqlOrg)) {
                            $selected = ($org['id'] == $org_id) ? "selected" : "";
                            echo "<option value='" . $org['id'] . "' $selected>" . htmlspecialchars($org['organisation']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            <!-- Account -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label>Account Name</label>
                    <select class="form-control select2" id="bank" name="bank">
                            <option value="">---Select Account Name---</option>
                            <?php
                            $sqlAcc = mysqli_query($con, "SELECT id,accnm FROM fin_bankaccount WHERE orgid='$org_id' AND status='1' ORDER BY accnm ASC");
                            while ($acc = mysqli_fetch_assoc($sqlAcc)) {
                                $selected = ($acc['id'] == $bank_acc_id) ? "selected" : "";
                                echo "<option value='" . $acc['id'] . "' $selected>" . htmlspecialchars($acc['accnm']) . "</option>";
                            }
                            ?>
                    </select>
                </div>
            </div>
            <!-- Account Number -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label>Account Number</label>
                    <input type="text"class="form-control" id="accno"  name="typeno" value="<?php echo htmlspecialchars($acc_number); ?>" readonly>
                </div>
            </div>
            <!-- Bank Name -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label>Bank Name</label>
                    <input type="text" class="form-control" id="bank_name" value="<?php echo htmlspecialchars($bank_name); ?>" readonly>
                </div>
            </div>
            <!-- Branch -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label>Branch Name</label>
                    <input type="text" class="form-control" id="branch" value="<?php echo htmlspecialchars($branch); ?>" readonly>
                </div>
            </div>
            <!-- IFSC -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label>IFSC Code</label>
                    <input type="text" class="form-control" id="ifsccode" value="<?php echo htmlspecialchars($ifsc); ?>" readonly>
                </div>
            </div>
            <!-- Main Bank -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label>Main Bank Name</label>
                    <input type="text" class="form-control" id="main_bank_name" value="<?php echo htmlspecialchars($main_bank_name); ?>" readonly>
                </div>
            </div>
            <!-- Employee -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label>Name of Employee</label>
                    <select class="form-control select2" id="employee" name="employee[]" multiple="multiple" style="width:100%;">
                    <?php
                    $sqlEmp = mysqli_query($con, "SELECT id,fullname FROM mstr_emp WHERE status='1' ORDER BY fullname ASC");
                    while ($emp = mysqli_fetch_assoc($sqlEmp)) {
                        $selected = in_array($emp['id'], $employee_ids) ? "selected" : "";
                        echo "<option value='" . $emp['id'] . "' $selected>" . htmlspecialchars($emp['fullname']) . "</option>";
                    }
                    ?>
                    </select>
                </div>
            </div>
            <!-- Payment Mode -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label>Mode of Payment</label>
                    <select id="payment_mode" class="form-control select2">
                    <option value="">---Select Payment Mode---</option>
                    <?php
                    $sqlMode = mysqli_query($con, "SELECT id,mode_name FROM fin_dyanamic_payment_mode WHERE status='1'");
                    while ($mode = mysqli_fetch_assoc($sqlMode)) {
                        echo "<option value='" . $mode['id'] . "'>" . htmlspecialchars($mode['mode_name']) . "</option>";
                    }
                    ?>
                    </select>
                </div>
            </div>
            <!-- Payment Modes -->
            <div class="col-lg-12">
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
                            <?php
                            $sqlPay = mysqli_query($con, "SELECT p.*,m.mode_name FROM fin_dyanamic_maping_paymode p LEFT JOIN fin_dyanamic_payment_mode m ON p.mode_id=m.id WHERE p.parent_id='$id' AND p.status='1'");
                            while ($pay = mysqli_fetch_assoc($sqlPay)) {
                            ?>
                            <tr id="payment_details_<?php echo $pay['mode_id']; ?>">
                                <td>
                                    <?php echo htmlspecialchars($pay['mode_name']); ?>
                                    <input type="hidden" name="payment_modes[]" value="<?php echo $pay['mode_id']; ?>">
                                </td>
                                <td>
                                   <input type="text" class="form-control" name="min_amount[]" id="min_amount_<?php echo $pay['mode_id']; ?>" value="<?php echo htmlspecialchars($pay['min_amt']); ?>">
                                </td>
                                <td>
                                  <input type="text" class="form-control" name="max_amount[]" id="max_amount_<?php echo $pay['mode_id']; ?>" value="<?php echo htmlspecialchars($pay['max_amt']); ?>">
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-xs remove-mode" data-mode-id="<?php echo $pay['mode_id']; ?>" data-mode-name="<?php echo htmlspecialchars($pay['mode_name']); ?>">
                                    <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php
                            }
                            ?>
                      </tbody>
                </table>
            </div>
        <!-- Description -->
        <div class="col-lg-10">
            <div class="form-group">
                <label>Description</label>
                <textarea class="form-control" name="descp"  id="descp"><?php echo htmlspecialchars($descp); ?></textarea>
            </div>
        </div>
        <!-- Submit -->
        <div class="col-lg-2">
            <div class="form-group">
                <button type="submit" name="update" id="update" class="btn btn-primary" style="margin-top:25px;">
                    Update
                </button>
            </div>
        </div>
     </div>
    </div>
</form>
</section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
$(document).ready(function(){
    $(".select2").select2();
    /* =========================
       Organization Change
    ========================= */
    $("#orgnm").on("change", function(){
        var org_id = $(this).val();
        $("#bank").html("<option value=''>---Select Account Name---</option>");
        $("#accno").val("");
        $("#bank_name").val("");
        $("#branch").val("");
        $("#ifsccode").val("");
        $("#main_bank_name").val("");
        if(org_id != ""){
            $.ajax({
                url: "get_data.php",
                type: "POST",

                data: {
                    org_id: org_id,
                    type: "bank"
                },
                success: function(response){
                    $("#bank").html(response);
                    $("#bank").trigger("change");
                }

            });
        }
    });
    /* =========================
       Account Change
    ========================= */
    $("#bank").on("change", function(){
        var bank_nm = $(this).val();
        var org_id = $("#orgnm").val();
        $("#accno").val("");
        $("#bank_name").val("");
        $("#branch").val("");
        $("#ifsccode").val("");
        $("#main_bank_name").val("");
        if(bank_nm != ""){
            $.ajax({
                url: "get_accnum.php",
                type: "POST",
                dataType: "json",
                data: {
                    bank_nm: bank_nm,
                    orgid: org_id
                },
                success: function(response){
                    if(response.status == "success"){
                        $("#accno").val(response.acc_number);
                        $("#bank_name").val(response.bank_name);
                        $("#branch").val(response.branch);
                        $("#ifsccode").val(response.ifsc);
                        $("#main_bank_name").val(response.main_bank_name);
                    }else{
                        alert(response.message);
                    }
                },
                error: function(xhr){
                    console.log(xhr.responseText);
                    alert("Unable to fetch account details.");
                }
            });
        }
    });
    /* =========================
       Add Payment Mode
    ========================= */

    $("#payment_mode").on("change", function(){
        var selectedModeId = $(this).val();
        if(selectedModeId == ""){
            return;
        }
        if($("#payment_details_" + selectedModeId).length){
            alert("This payment mode is already added!");
            $("#payment_mode").val("").trigger("change");
            return;

        }

        $.ajax({
            url: "dynamic_field.php",
            type: "POST",
            data: {
                modeid: selectedModeId
            },
            success: function(response){
                $("#selected_modes").append(response);
                $("#payment_mode option[value='" + selectedModeId + "']").remove();
                $("#payment_mode").val("").trigger("change");
            }
        });
    });

    /* =========================
       Remove Payment Mode
    ========================= */

    $(document).on("click", ".remove-mode", function(){
        var modeId = $(this).data("mode-id");
        var modeName = $(this).data("mode-name");
        $("#payment_details_" + modeId).remove();
        $("#payment_mode").append(
            '<option value="' + modeId + '">' + modeName + '</option>'
        );
    });
});
</script>