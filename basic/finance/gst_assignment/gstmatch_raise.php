<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../approvalmatrixfunction.php');
include_once "../../erp_reports/all_activity/function.php";
include('../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");


//require_once('PHPMailer/PHPMailer_v5.1/class.phpmailer.php');

$id = $_GET['id'];
$gstexcel_id = $_GET['gstexcel_id'];
$module = "Finance";
$sub_module = "Gst Manual Assignment";
$sub_sub_module = "N/A";
$sub_sub_module2 = "N/A";
$sessionid = $_SESSION['ERP_SESS_ID'];
$ip_address = $_SERVER['REMOTE_ADDR'];

// Edit Mode
$id = isset($_GET['id']) ? intval($_GET['id']) : 0; 
$editMode = ($id > 0);

$editData = null;
if ($editMode) {
    $res = mysqli_query($con, "SELECT * FROM fin_manual_erpgst WHERE id='$id'");
    $editData = mysqli_fetch_assoc($res);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    mysqli_begin_transaction($con);

    // 1. Capture and Sanitize Basic Info
    $bulk_excel_gstid = mysqli_real_escape_string($con, $_POST['bulk_excel_gstid']); 
    $erp_gst_num      = mysqli_real_escape_string($con, $_POST['erp_gst_num']);
    $bill_type        = mysqli_real_escape_string($con, $_POST['bill_type']);
    $party_id         = mysqli_real_escape_string($con, $_POST['selected_party_id']);
    $party_name       = mysqli_real_escape_string($con, $_POST['selected_party_name']); 
    
    $invoice_number   = mysqli_real_escape_string($con, $_POST['erp_gst_inv_num']);
    $invoice_date     = mysqli_real_escape_string($con, $_POST['erp_inv_date']);
    $invoice_value    = mysqli_real_escape_string($con, $_POST['erp_inv_value']); // Using matched value
    $place_of_supply  = mysqli_real_escape_string($con, $_POST['erp_pos']);
    
    // 2. Capture and Sanitize Financials
    $taxable_value    = mysqli_real_escape_string($con, $_POST['erp_taxable_value']);
    $igst             = mysqli_real_escape_string($con, $_POST['erp_igst']);
    $cgst             = mysqli_real_escape_string($con, $_POST['erp_cgst']);
    $sgst             = mysqli_real_escape_string($con, $_POST['erp_sgst']);
    $cess             = mysqli_real_escape_string($con, $_POST['erp_cess']);
    $org_id           = mysqli_real_escape_string($con, $_POST['erp_party_org']);
    $project_id       = mysqli_real_escape_string($con, $_POST['erp_party_prj']);
    $sub_proj         = mysqli_real_escape_string($con, $_POST['erp_party_subprj']);
    
    $remark           = mysqli_real_escape_string($con, $_POST['remark']);
    $created_by       = $_SESSION['ERP_SESS_ID'];
    $created_on       = date('Y-m-d H:i:s');

   
    // Insert Mode
    if (!$editMode) {
      try{

      $sql_main = "INSERT INTO fin_manual_erpgst  
            (bulk_excel_gstid, erp_gst_num, bill_type, party_id, party_name,
            erp_invoice_number, erp_invoice_date, erp_invoice_value, erp_pos,
            erp_taxable_value, erp_igst, erp_cgst, erp_sgst, erp_cess, created_on, created_by,org_id,project_id,subproject_id,remark)
            VALUES
            ('$bulk_excel_gstid', '$erp_gst_num', '$bill_type', '$party_id', '$party_name',
            '$invoice_number', '$invoice_date', '$invoice_value', '$place_of_supply',
            '$taxable_value', '$igst', '$cgst', '$sgst', '$cess', '$created_on', '$created_by','$org_id', '$project_id', '$sub_proj', '$remark')";
        if (!mysqli_query($con, $sql_main)) {
            throw new Exception("Main table insert failed: " . mysqli_error($con));
        }
        $main_id = mysqli_insert_id($con); 

        // ...  .................................//
        $req_no = 'GSTM' . str_pad($main_id, 4, '0', STR_PAD_LEFT);
        $update_sql = "UPDATE fin_manual_erpgst  
                    SET req_no = '$req_no' 
                    WHERE id = '$main_id'";

        if (!mysqli_query($con, $update_sql)) {
            throw new Exception("req_no code update failed: " . mysqli_error($con));
        }

        ///////////////////////////////////
        $created_on      = date('Y-m-d H:i:s');
        $page_url        = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
        $menuid          = getMenuById($con,$page_url);
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = 0;
        $stage_no        = 0;
        $datefomat       = getdateformat($con); //D-M-Y
        //  $dts = date($datefomat, strtotime($dt));
        $table           = "fin_manual_erpgst";
        $fieldname       = "gst_manual_id";
        $refid           = $main_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $created_by;
        $deptid          = getdeptid($con, $empid);       
        $approver_array  = array();
        $project_id      = $project_id;
        $subproj_id      = $sub_proj;
        $organization_id = $org_id;
        $request_amount  = '';
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        
        $group_id_nm = "group_id";
        $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid   = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                        
        $notificationmsg = "Gst Manual Assignment Upload( Request For (Request Number: ".$req_no.") Created By  ".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side."; 
        $message        = $remark;
        $ip_address     = $_SERVER['REMOTE_ADDR']; //-ip address

        mysqli_query($con, "UPDATE `fin_manual_erpgst` SET `manual_gst_stageno` = '0',`manual_gst_appr_status`='0' WHERE `id`='$main_id'");
        mysqli_query($con, "INSERT INTO `fin_manual_erpgst_histry`(`gst_manual_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`group_id`) VALUES ('$main_id','$sessionid','0','0','$message','Raised','$created_on','$ip_address','1')");  
                  
        saveNotice($con, $main_id, "Gst Manual Assignment Upload Details", '',"finance/gst_assignment/all_gstmanual_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

        $sts_dtls = "Raised"; 
        $module_dtls = "finance/gst_assignment/gstmanual_view.php?id=" . $main_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        /////////////////////
        mysqli_commit($con);

        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Success!',
                text: 'Gst Manual Assignment Inserted Successfully!',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => { window.location.href='all_gstmanual_list.php?lo_type=my'; });
        </script>";
        exit;
      } catch (Exception $e) {
        mysqli_rollback($con);
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Error!',
                text: '".addslashes($e->getMessage())."',
                icon: 'error',
                confirmButtonText: 'Go Back'
            }).then(() => { history.back(); });
        </script>";
        exit;
      }
    }else {
      try {

            ///=====================================================================
          $updateMain = "UPDATE fin_manual_erpgst  SET
                bill_type          = '$bill_type',
                party_id           = '$party_id',
                party_name         = '$party_name',
                erp_invoice_number = '$invoice_number',
                erp_invoice_date   = '$invoice_date',
                erp_invoice_value  = '$invoice_value',
                erp_pos            = '$place_of_supply',
                erp_taxable_value  = '$taxable_value',
                erp_igst           = '$igst',
                erp_cgst           = '$cgst',
                erp_sgst           = '$sgst',
                erp_cess           = '$cess',
                org_id             = '$org_id',
                project_id         = '$project_id',
                subproject_id      = '$sub_proj',
                remark             = '$remark'
            WHERE id = '$id'";

        
          if (!mysqli_query($con, $updateMain)) {
              throw new Exception("Update failed: " . mysqli_error($con));
          }
           $last_id =$id;

          ////////////////////////
            $created_on      = date('Y-m-d H:i:s');
            $page_url        = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
            $menuid          = getMenuById($con,$page_url);
            $sessionid       = $_SESSION['ERP_SESS_ID'];
            $stat            = 0;
            $stage_no        = 0;
            $datefomat       = getdateformat($con); //D-M-Y
            //  $dts = date($datefomat, strtotime($dt));
            $table           = "fin_manual_erpgst";
            $fieldname       = "gst_manual_id";
            $refid           = $main_id;
            $refcolmn        = "appr_status";
            $getfield        = "stage_remark";
            $empid           = $created_by;
            $deptid          = getdeptid($con, $empid);       
            $approver_array  = array();
            $project_id      = $project_id;
            $subproj_id      = $sub_proj;
            $organization_id = $org_id;
            $request_amount  = '';
            $hstg_nm         = "stage_no";
            $dtlsapprovercol = "act_prsn";

            $group_id_nm = "group_id";
            $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
            $group_id = getDbResult($con, $group_id_nm, $table, $where);

        
          $employeeid   = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                  
          $notificationmsg = "Gst Manual Assignment For (Request Number: ".$req_no.")Updated By".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side."; 
          $message         = $remark;
          $ip_address      = $_SERVER['REMOTE_ADDR']; 

          mysqli_query($con, "UPDATE fin_manual_erpgst_histry SET `appr_status`='94' WHERE `gst_manual_id`='$id' AND (`appr_status` = 2 OR `appr_status` = 99)");          
          mysqli_query($con, "UPDATE fin_manual_erpgst SET manual_gst_stageno = '0',manual_gst_appr_status='0',manual_gst_approveby='' WHERE id='$last_id'");

          $stage_remark =  'Updated';
                  
          mysqli_query($con, "INSERT INTO `fin_manual_erpgst_histry`(`gst_manual_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`group_id`) VALUES ('$last_id','$sessionid','0','0','$message','$stage_remark','$created_on','$ip_address','1')");  
   
          saveNotice($con, $last_id, "Gst Manual Assignment Upload  Details", '',"finance/gst_input_output/all_gst_inout_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

          $sts_dtls = "Updated"; 
          $module_dtls = "finance/gst_assignment/gstmanual_view.php?id=" . $last_id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        // /////////////////////////

        mysqli_commit($con);
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Success!',
                text: 'Gst Input Output Upload Details Updated successfully!',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {  window.location.href='all_gstmanual_list.php?lo_type=my'; });
        </script>";
        exit;
      } catch (Exception $e) {
        mysqli_rollback($con);
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Error!',
                text: '".addslashes($e->getMessage())."',
                icon: 'error',
                confirmButtonText: 'Go Back'
            }).then(() => { history.back(); });
        </script>";
        exit;
      }
    }
  }catch (Exception $e) {
    // Outer catch for any unexpected errors in the POST request
    mysqli_rollback($con);
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            title: 'Critical Error!',
            text: '".addslashes($e->getMessage())."',
            icon: 'error',
            confirmButtonText: 'Go Back'
        }).then(() => { history.back(); });
    </script>";
    exit;
  }
}

?>

<!-- <link rel="stylesheet" type="text/css" href="patty.css" > -->
<title>Gst Assignment: Suryam</title>
<link rel="stylesheet" type="text/css" href="form.css">
<div id="page-wrapper" class="container-fluid mt-1">
    <form name="form" id="formsubmit" method="post">

        <div class="col-lg-12 text-center rounded bg-success p-1 mb-2">
            <h4 class="form-header-title text-white">
                <?php echo $editMode ? 'Edit GST Manual Assignment Form' : 'GST Manual Assignment Form'; ?>
                <a href="#" onclick="location.href = document.referrer; return false;"
                    aria-label="Go back to previous page" class="back-btn"> <i
                        class="fa-duotone fa-square-left fa-2x"></i></a>

            </h4>
        </div>

        <div class="card mb-4">
            <div class="card-header section-upload text-center">
                <h5 class="mb-0">GST UPLOAD DATA</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th rowspan="2">GSTIN of supplier</th>
                        <th rowspan="2">Trade/Legal name</th>
                        <th colspan="4">Invoice Details</th>
                        <th rowspan="2">Place of supply</th>
                    </tr>
                    <tr>
                        <th>Invoice number</th>
                        <th>Invoice type</th>
                        <th>Invoice Date</th>
                        <th>Invoice Value(₹)</th>
                    </tr>
                    <tr>
                        <td><textarea name="gstin_supplier" id="gstin_supplier" class="form-control bg-yellow-input"
                                rows="1" readonly></textarea></td>
                        <td><textarea name="trade_name" id="trade_name" class="form-control" rows="2"
                                readonly></textarea></td>
                        <td><textarea type="text" name="inv_no" id="invoice_number" class="form-control"
                                readonly></textarea>
                        <td><input type="text" name="invoice_type" id="invoice_type" class="form-control" readonly>
                        </td>
                        <td><input type="date" name="inv_date" id="invoice_date" class="form-control" readonly></td>
                        <td><input type="number" name="inv_value" id="invoice_value" class="form-control" readonly></td>
                        <td><input type="text" name="pos" id="place_of_supply" class="form-control" readonly></td>
                    </tr>

                    <!----------------->
                    <tr>
                        <th rowspan="2">Supply Attract Reverse Charge</th>
                        <th rowspan="2">Taxable Value (₹)</th>
                        <th colspan="4" class="text-center">Tax Amount</th>
                        <th rowspan="2">GSTR-1/1A/IFF/GSTR-5 Period</th>
                    </tr>
                    <tr>
                        <th>Integrated Tax (₹)</th>
                        <th>Central Tax (₹)</th>
                        <th>State/UT Tax (₹)</th>
                        <th>Cess (₹)</th>
                    </tr>
                    <tr>
                        <td><input type="text" name="reverse_charge" id="reverse_charge"
                                class="form-control bg-yellow-input" readonly></td>
                        <td><input type="text" name="taxable_value" id="taxable_value" class="form-control" readonly>
                        </td>
                        <td><input type="text" name="igst" id="igst" class="form-control" readonly></td>
                        <td><input type="number" name="cgst" id="cgst" class="form-control" readonly></td>
                        <td><input type="number" name="sgst" id="sgst" class="form-control" readonly></td>
                        <td><input type="number" name="cess" id="cess" class="form-control" readonly></td>
                        <td><input type="text" name="return_period" id="return_period" class="form-control" readonly>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-----------------ERP Data------------->
        <div class="card mb-4">
            <div class="card-header section-upload text-center">
                <h5 class="mb-0">ERP DATA</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th rowspan="2">Gst Number</th>
                        <th rowspan="2">Bill type</th>
                        <th colspan="4">Invoice Details</th>
                        <th rowspan="2">Place of supply</th>
                    </tr>
                    <tr>
                        <th>Party name</th>
                        <th>Invoice number</th>
                        <th>Invoice Date</th>
                        <th>Invoice Value(₹)</th>
                    </tr>
                    <tr>
                        <td><input type="text" name="erp_gst_num" id="erp_gst_num" class="form-control" readonly></td>
                        <td>
                            <select name="bill_type" id="bill_type" class="form-control">
                                <option value="">Select Bill Type</option>

                            </select>
                        </td>
                        <td>
                            <select name="erp_party_name" id="erp_party_name" class="form-control">
                                <option value="">Select Party Name</option>
                            </select>
                        </td>

                        <td><select name="erp_gst_inv_num" id="erp_gst_inv_num" class="form-control">
                                <option value="">Select Invoice</option>
                            </select></td>
                        <td><input type="date" name="erp_inv_date" id="erp_inv_date" class="form-control" readonly></td>
                        <td><input type="number" name="erp_inv_value" id="erp_inv_value" class="form-control" readonly>
                        </td>
                        <td><input type="text" name="erp_pos" id="erp_pos" class="form-control" readonly></td>
                    </tr>

                    <!----------------->
                    <tr>
                        <th rowspan="2">Taxable Value (₹)</th>
                        <th colspan="4" class="text-center">Tax Amount</th>
                        <th rowspan="2" colspan="2">Remark</th>
                    </tr>
                    <tr>
                        <th>Integrated Tax (₹)</th>
                        <th>Central Tax (₹)</th>
                        <th>State/UT Tax (₹)</th>
                        <th>Cess (₹)</th>
                    </tr>
                    <tr>
                        <td><input type="text" name="erp_taxable_value" id="erp_taxable" class="form-control" readonly></td>
                        <td><input type="text" name="erp_igst" id="erp_igst" class="form-control" readonly></td>
                        <td><input type="number" name="erp_cgst" id="erp_cgst" class="form-control" readonly></td>
                        <td><input type="number" name="erp_sgst" id="erp_sgst" class="form-control" readonly></td>
                        <td><input type="number" name="erp_cess" id="erp_cess" class="form-control" readonly></td>
                        <td colspan="2">
                            <textarea name="remark" id="remark" class="form-control" rows="2" placeholder="Enter remark..."></textarea>
                        </td>
                    </tr>
                    <!----------------------->
                </table>
            </div>
        </div>

        <input type="hidden" name="bulk_excel_gstid" value="<?php echo $gstexcel_id; ?>">
        <input type="hidden" name="selected_party_id" id="selected_party_id">
        <input type="hidden" name="selected_party_name" id="selected_party_name">
        <input type="hidden" name="erp_party_org" id="erp_party_org">
        <input type="hidden" name="erp_party_prj" id="erp_party_prj">
        <input type="hidden" name="erp_party_subprj" id="erp_party_subprj">

        <!--  Submit Button -->
        <div class="text-right mb-4">
            <button type="submit" id="imprtsbmt" class="btn btn-success">
                <?php echo $editMode ? 'Update' : 'Submit'; ?>
            </button>
        </div>
    </form>
</div>

<!------------------------------>

<!-------------------------->
<?php require_once('../../new_footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="gst_fun.js"></script>
<script>
$('.select2').select2({
    width: '100%'
});
var editMode = <?php echo $editMode ? 'true' : 'false'; ?>;
var initialEditLoad = true;

var editData = {
    bill_type: "<?php echo $editData['bill_type']; ?>",
    party_id: "<?php echo $editData['party_id']; ?>",
    invoice_no: "<?php echo $editData['erp_invoice_number']; ?>"
};
</script>
<script>
    $('#bill_type').on('change', function () {
        if (!initialEditLoad) {
            $('#erp_party_name').html('<option value="">Select Party Name</option>');
            $('#erp_gst_inv_num').html('<option value="">Select Invoice</option>');
            $('#erp_inv_date').val('');
            $('#erp_inv_value').val('');
            $('#erp_pos').val('');
            $('#erp_taxable').val('');
            $('#erp_igst').val('');
            $('#erp_cgst').val('');
            $('#erp_sgst').val('');
            $('#erp_cess').val('');
            $('#selected_party_id').val('');
            $('#selected_party_name').val('');
        }

        let gst_no = $('#erp_gst_num').val();
        let bill_type = $(this).val();

        if (gst_no && bill_type) {
            getPartyByType(gst_no, bill_type);
        }
    });
    // get invoice number
    $(document).on('change', '#erp_party_name', function () {

        let partyId = $(this).val();
        let partyName = $("#erp_party_name option:selected").text();
        
        $('#selected_party_id').val(partyId);
        $('#selected_party_name').val(partyName);

        let gst_no = $('#erp_gst_num').val();
        let bill_type = $('#bill_type').val();
        let party_id = $(this).val();


        if (gst_no && bill_type && party_id) {
            getInvoiceList(gst_no, bill_type, party_id);
        }
    });
    if (!initialEditLoad) {

        $('#erp_gst_inv_num').html('<option value="">Select Invoice</option>');

        $('#erp_inv_date').val('');
        $('#erp_inv_value').val('');
        $('#erp_pos').val('');

        $('#erp_taxable').val('');
        $('#erp_igst').val('');
        $('#erp_cgst').val('');
        $('#erp_sgst').val('');
        $('#erp_cess').val('');
    }
    //get invoice full Details
    $(document).on('change', '#erp_gst_inv_num', function () {

        let selectedOption = $(this).find(':selected');
        let org_id   = selectedOption.data('org');
        let prj_id   = selectedOption.data('prj');
        let subprj_id = selectedOption.data('subprj');

        $('#erp_party_org').val(org_id);
        $('#erp_party_prj').val(prj_id);
        $('#erp_party_subprj').val(subprj_id);
        //console.log("ORG:", org_id, "PRJ:", prj_id, "SUBPRJ:", subprj_id);

        let gst_no = $('#erp_gst_num').val();
        let bill_type = $('#bill_type').val();
        let party_id = $('#erp_party_name').val();
        let invoice_number = $(this).val();

        //console.log("Invoice Selected:", invoice_number);

        if (gst_no && bill_type && party_id && invoice_number) {
            getInvoiceDetails(gst_no, bill_type, party_id, invoice_number);
        }
    });

    $(document).ready(function () {
        var gstexcel_id = "<?php echo $gstexcel_id; ?>";
        //alert(gstexcel_id);
        //console.log("ID:", id); 
        if (gstexcel_id !== '') {
            $.ajax({
                url: 'get_gst_data.php',
                type: 'POST',
                data: { gstexcel_id: gstexcel_id },
                success: function (response) {
                    //alert("RESPONSE:", response); 
                    try {
                        var data = JSON.parse(response);
                        $('#gstin_supplier').val(data.gstin);
                        $('#erp_gst_num').val(data.gstin);
                        $('#invoice_type').val(data.invoice_type);
                        $('#invoice_date').val(data.invoice_date);
                        $('#invoice_number').val(data.invoice_number);
                        $('#invoice_value').val(data.invoice_value);
                        $('#place_of_supply').val(data.place_of_supply);
                        $('#reverse_charge').val(data.reverse_charge);
                        $('#taxable_value').val(data.taxable_value);
                        $('#igst').val(data.igst);
                        $('#cgst').val(data.cgst);
                        $('#sgst').val(data.sgst);
                        $('#cess').val(data.cess);
                        $('#trade_name').val(data.trade_name);
                        $('#return_period').val(data.return_period);
                        getBillType(data.gstin);
                        //validateInvoiceDifference();

                    } catch (e) {
                        console.log("JSON ERROR:", e);
                    }
                },

                error: function (xhr, error) {
                    console.log("AJAX ERROR:", error);
                    console.log("RESPONSE TEXT:", xhr.responseText);
                }
            });
        } else {
            console.log("gstexcel_id is empty");
        }
    });
    function validateGSTForm() {
        let isValid = true;
        let missingFields = [];
        $('.is-invalid').removeClass('is-invalid');

        function invalidate(el, fieldName) {
            if (el.prop('readonly') || el.prop('disabled')) return;

            if (el.hasClass('select2')) {
                el.next('.select2-container')
                    .find('.select2-selection')
                    .addClass('is-invalid');
            } else {
                el.addClass('is-invalid');
            }

            missingFields.push(fieldName);
            isValid = false;
        }

        /* =========================
           PHASE 1: REQUIRED FIELDS
           ========================= */

        let bill_type = $('#bill_type').val();
        let party = $('#erp_party_name').val();
        let invoice = $('#erp_gst_inv_num').val();
        let remark = $('#remark').val().trim();

        if (!bill_type) invalidate($('#bill_type'), 'Bill Type');
        if (!party) invalidate($('#erp_party_name'), 'Party Name');
        if (!invoice) invalidate($('#erp_gst_inv_num'), 'Invoice Number');
        if (!remark) invalidate($('#remark'), 'Remark');
        

        //  If missing → show list
        if (!isValid) {
            let fieldList = missingFields
                .map(field => `<li>${field} is required</li>`)
                .join('');
            Swal.fire({
                title: 'Validation Error',
                icon: 'warning',
                html: `<div style="text-align:left;">
                    <p>Please fix the following:</p>
                    <ul style="color:red;">${fieldList}</ul>
                </div>`,
                confirmButtonColor: "#35551b",
                customClass: {
                    title: 'swal-title-lg',
                    htmlContainer: 'swal-text-lg',
                    confirmButton: 'swal-btn-lg'
                }
            });

            return false;
        }

        /* =========================
        PHASE 3: INVOICE number FORMAT VALIDATION
        ========================= */

        function normalizeInvoice(val) {
            return val
                .toUpperCase()
                .replace(/[\s\/-]/g, '') // remove space / -
                .replace(/^0+/, ''); // remove leading zeros
        }

        let gstInvoice = $('#invoice_number').val().trim();
        let erpInvoice = $('#erp_gst_inv_num').val().trim();

        let normalizedGST = normalizeInvoice(gstInvoice);
        let normalizedERP = normalizeInvoice(erpInvoice);

        if (normalizedGST !== normalizedERP) {

            invalidate($('#erp_gst_inv_num'), 'Invoice Number Mismatch');

            Swal.fire({
                icon: 'error',
                title: 'Invoice Number Mismatch',
                html: `
                    <div style="font-size:16px;">
                        ERP invoice number does not match GST invoice.<br><br>
                        <b>GST Invoice:</b> ${gstInvoice}<br>
                        <b>ERP Invoice:</b> ${erpInvoice}<br><br>
                    </div>
                `,
                confirmButtonColor: "#35551b"
            });

            return false;
        }

        /* =========================
        PHASE 2: INVOICE DATE VALIDATION
        ========================= */

        let gstInvoiceDate = $('#invoice_date').val();
        let erpInvoiceDate = $('#erp_inv_date').val();

        if (gstInvoiceDate !== erpInvoiceDate) {

            invalidate($('#erp_inv_date'), 'Invoice Date Mismatch');

            Swal.fire({
                icon: 'error',
                title: 'Invoice Date Mismatch',
                html: `
                    <div style="font-size:16px;">
                        ERP invoice date does not match GST invoice date.<br><br>

                        <b>GST Invoice Date:</b> ${gstInvoiceDate}<br>
                        <b>ERP Invoice Date:</b> ${erpInvoiceDate}
                    </div>
                `,
                confirmButtonColor: "#35551b"
            });

            return false;
        }
        

        /* =========================
           PHASE 2: VALUE MATCH CHECK
           ========================= */

        let gst_value = parseFloat($('#invoice_value').val()) || 0;
        let erp_value = parseFloat($('#erp_inv_value').val()) || 0;

        let diff = Math.abs(gst_value - erp_value);

        if (diff > 1) {
            invalidate($('#erp_inv_value'), 'Invoice Value Mismatch');

            Swal.fire({
                icon: 'warning',
                title: 'Mismatch Error',
                html: `
                <div style="font-size:18px;">
                    Invoice values do not match.<br><br>

                    <b style="font-size:13px;">GST Value:</b> ₹${gst_value}<br>
                    <b style="font-size:13px;">ERP Value:</b> ₹${erp_value}<br>
                    <b style="font-size:13px;">Difference:</b> ₹${diff.toFixed(2)}<br><br>

                    <span style="font-size:17px; color:#d33;">
                        Allowed difference is only ₹1.
                    </span>
                </div>
            `,
                confirmButtonColor: "#35551b",
                customClass: {
                    title: 'swal-title-lg'
                }
            });

            return false;
        }

        /* =========================
        PHASE 4: IGST VALIDATION
        ========================= */

        let gstIGST = parseFloat($('#igst').val()) || 0;
        let erpIGST = parseFloat($('#erp_igst').val()) || 0;

        if (gstIGST !== erpIGST) {

            invalidate($('#erp_igst'), 'Integrated Tax Mismatch');

            Swal.fire({
                icon: 'error',
                title: 'Integrated Tax Mismatch',
                html: `
                    <div style="font-size:16px;">
                        ERP IGST does not match GST IGST.<br><br>

                        <b>GST IGST:</b> ₹${gstIGST}<br>
                        <b>ERP IGST:</b> ₹${erpIGST}
                    </div>
                `,
                confirmButtonColor: "#35551b"
            });

            return false;
        }

        /* =========================
        PHASE 5: CGST VALIDATION
        ========================= */

        let gstCGST = parseFloat($('#cgst').val()) || 0;
        let erpCGST = parseFloat($('#erp_cgst').val()) || 0;

        if (gstCGST !== erpCGST) {

            invalidate($('#erp_cgst'), 'Central Tax Mismatch');

            Swal.fire({
                icon: 'error',
                title: 'Central Tax Mismatch',
                html: `
                    <div style="font-size:16px;">
                        ERP CGST does not match GST CGST.<br><br>

                        <b>GST CGST:</b> ₹${gstCGST}<br>
                        <b>ERP CGST:</b> ₹${erpCGST}
                    </div>
                `,
                confirmButtonColor: "#35551b"
            });

            return false;
        }

        /* =========================
        PHASE 6: SGST VALIDATION
        ========================= */

        let gstSGST = parseFloat($('#sgst').val()) || 0;
        let erpSGST = parseFloat($('#erp_sgst').val()) || 0;

        if (gstSGST !== erpSGST) {

            invalidate($('#erp_sgst'), 'State/UT Tax Mismatch');

            Swal.fire({
                icon: 'error',
                title: 'State/UT Tax Mismatch',
                html: `
                    <div style="font-size:16px;">
                        ERP SGST does not match GST SGST.<br><br>

                        <b>GST SGST:</b> ₹${gstSGST}<br>
                        <b>ERP SGST:</b> ₹${erpSGST}
                    </div>
                `,
                confirmButtonColor: "#35551b"
            });

            return false;
        }

        /* =========================
        PHASE 7: CESS VALIDATION
        ========================= */

        let gstCESS = parseFloat($('#cess').val()) || 0;
        let erpCESS = parseFloat($('#erp_cess').val()) || 0;
        if (gstCESS !== erpCESS) {
            invalidate($('#erp_cess'), 'Cess Tax Mismatch');
            Swal.fire({
                icon: 'error',
                title: 'Cess Tax Mismatch',
                html: `
                    <div style="font-size:16px;">
                        ERP CESS does not match GST CESS.<br><br>
                        <b>GST CESS:</b> ₹${gstCESS}<br>
                        <b>ERP CESS:</b> ₹${erpCESS}
                    </div>
                `,
                confirmButtonColor: "#35551b"
            });

            return false;
        }
        return true;
    }

    //remove border #
    $('#bill_type, #erp_party_name, #erp_gst_inv_num').on('change', function () {
        $(this).removeClass('is-invalid');
        $(this).next('.select2-container')
            .find('.select2-selection')
            .removeClass('is-invalid');
    });
    $('#remark').on('input', function () {
        $(this).removeClass('is-invalid');
    });

    $('#formsubmit').on('submit', function (e) {
        e.preventDefault();
        if (!validateGSTForm()) {
            return false;
        }
        let actionText = editMode ? 'Update' : 'Submit';
        Swal.fire({
            title: 'Are you sure?',
            text: `Do you want to ${actionText} the GST Manual Assignment?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#35551b',
            cancelButtonColor: '#d33',
            confirmButtonText: `Yes, ${actionText}`,
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {                             
                $('#formsubmit')[0].submit();
            }
        });
    });
</script>
