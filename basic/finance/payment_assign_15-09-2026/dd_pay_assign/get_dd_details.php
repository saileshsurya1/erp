<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
if (isset($_GET['ddno'])) {
    $ddno = $_GET['ddno'];
    $org_id = $_GET['org_id'];
    // Fetch dd details
    $response = array();
    $sql = mysqli_query($con, "SELECT dd_amt,purpose_dd,benfry_dd,pbranch_dd,dd_accntno,dd_banknm,dd_bnkifsc,dd_ciforcrno,dd_attch,orgns_dd FROM `fin_ddtls` WHERE `id`='$ddno' AND `orgns_dd` = '$org_id'");
    $ddDetails = mysqli_fetch_object($sql);
     if (!empty($ddDetails->dd_attch)) {
        $attachment = $ddDetails->dd_attch;
        $file_path = SITE_URL . "/basic/finance/images/dd_attchm/" . $attachment;
        $file_ext = strtolower(pathinfo($attachment, PATHINFO_EXTENSION));

        if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            $img = '<img src="' . $file_path . '" alt="Uploaded Image" 
                        style="width: 100px; height: 100px; border: 1px solid #ccc; padding: 5px;">';
        } elseif ($file_ext == 'pdf') {
            $img = '<a href="' . $file_path . '" target="_blank">
                        <i class="fa-solid fa-file-pdf fa-lg text-danger me-1"></i> View PDF
                    </a>';
        } elseif (in_array($file_ext, ['xls', 'xlsx', 'csv'])) {
            $img = '<a href="' . $file_path . '" target="_blank">
                        <i class="fa-solid fa-file-excel fa-lg text-success me-1"></i> Download Excel
                    </a>';
        } else {
            $img = '<a href="' . $file_path . '" target="_blank">
                        <i class="fa-solid fa-file fa-lg me-1"></i> Download File
                    </a>';
        }
    }
    $org_qry = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` WHERE `status`='1' AND id ='$ddDetails->orgns_dd'");
    $orgnm = mysqli_fetch_object($org_qry);
    $org_nm = "<option value='".$orgnm->id."'>".$orgnm->organisation."</option>";
    // Prepare response
    $response = array(
        "d_amt" => $ddDetails->dd_amt,
        "purpose" => $ddDetails->purpose_dd,
        "benfry_nm" => $ddDetails->benfry_dd,
        "branch" => $ddDetails->pbranch_dd,
        "account_no" => $ddDetails->dd_accntno,
        "bank_nm" => $ddDetails->dd_banknm,
        "ifsc" => $ddDetails->dd_bnkifsc,
        "cifo" => $ddDetails->dd_ciforcrno,
        "attachment" => $img,
        "org_nm" => $org_nm
    );
    
    // Return JSON response
    echo json_encode($response);
}
?>
