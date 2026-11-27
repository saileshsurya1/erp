<?php
require_once "../../../auth.php";
require_once "../../../config.php";
require_once "../../../new_header.php";
include "../../../approvalmatrixfunction.php";
include_once "../../../workflownotif.php";
?>
<title>
    <?php if (isset($_GET["id"])) {
    echo "Update Vendor Assessment Form :";
} else {
    echo "Vendor Assessment Form :";
} ?> : Suryam Group
</title>

<style>
    .form-group.mp {
        display: flex;
        justify-content: space-around; 
    }
</style>

<?php
    $sessionid = $_SESSION["ERP_SESS_ID"];
    $ip_address = $_SERVER["REMOTE_ADDR"];
    // for device id
    ob_start();
    system("ipconfig /all");
    $mycomsys = ob_get_contents();
    ob_clean();
    $find_mac = "Physical";
    $pmac = strpos($mycomsys, $find_mac);
    $macaddress = substr($mycomsys, $pmac + 36, 17);
    $id = isset($_GET["id"]) ? $_GET["id"] : "";

    // Check if the form is submitted
    if (isset($_POST['submit_assessment'])) {
        $company_name = htmlspecialchars(trim($_POST["company_name"]));
        $company_type = htmlspecialchars(trim($_POST["company_type"]));
        $incorporation_date = date('Y-m-d',strtotime(htmlspecialchars(str_replace('/', '-', $_POST["incorporation_date"]))));
        $contact_person = htmlspecialchars(trim($_POST["contact_person"]));
        $contact_number = htmlspecialchars(trim($_POST["contact_number"]));
        $email = htmlspecialchars(trim($_POST["email"]));
        $website = htmlspecialchars(trim($_POST["website"]));
        $contact_person_deg = htmlspecialchars(trim($_POST["contact_person_deg"]));
        $adhar_number = htmlspecialchars(trim($_POST["adhar_number"]));
        $contact_pan = htmlspecialchars(trim($_POST["contact_pan"]));
        $company_address = htmlspecialchars(trim($_POST["company_address"]));
        $registration_number = htmlspecialchars(trim($_POST["registration_number"]));
        $tax_id = htmlspecialchars(trim($_POST["tax_id"]));
        $certifications = htmlspecialchars(trim($_POST["certifications"]));
        $industry_membership = htmlspecialchars(trim($_POST["industry_membership"]));
        $contractor_license_number = htmlspecialchars(trim($_POST["contract"]));
        $pan_no = htmlspecialchars(trim($_POST["pan_no"]));
        $gst_no = htmlspecialchars(trim($_POST["gst_no"]));
        $annual_revenue = htmlspecialchars(trim($_POST["annual_revenue"]));
        $working_capital = htmlspecialchars(trim($_POST["working_capital"]));
        $bank_references = htmlspecialchars(trim($_POST["bank_references"]));
        if (!empty($_FILES["financial_statements"]["name"])) {
            $ext = pathinfo($_FILES["financial_statements"]["name"], PATHINFO_EXTENSION);
            $financial_statements = time() . rand(1000, 9999) . "." . $ext;
            $upl = move_uploaded_file($_FILES["financial_statements"]["tmp_name"], "fin_attach/" . $financial_statements);
        }
        $cibil_score = htmlspecialchars(trim($_POST["cibil_score"]));
        // SQL query to insert data
        $sql = "INSERT INTO pur_vendor_assessment (company_name, company_type, incorporation_date, contact_person, contact_number, email, website, contact_person_deg, adhar_number, contact_pan, company_address, registration_number, tax_id, certifications, industry_membership, contractor_license_number, pan_no, gst_no, annual_revenue, working_capital, bank_references, financial_statements, cibil_score, approval_status, approval_stage, created_by, action_by) VALUES ('$company_name', '$company_type', '$incorporation_date', '$contact_person', '$contact_number', '$email', '$website', '$contact_person_deg', '$adhar_number', '$contact_pan', '$company_address', '$registration_number', '$tax_id', '$certifications', '$industry_membership', '$contractor_license_number', '$pan_no', '$gst_no', '$annual_revenue', '$working_capital', '$bank_references', '$financial_statements', '$cibil_score', '0', '0', '$sessionid', '0')";
        $res_vendor_details = mysqli_query($con, $sql);
        $vendor_id = mysqli_insert_id($con);
        if ($res_vendor_details) {
            $years_in_business = $_POST["years_in_business"];
            $previous_clients = $_POST["previous_clients"];
            $previous_projects = $_POST["previous_projects"];
            $work_orders_last_year = $_POST["work_orders_last_year"];
            $total_work_order_value = $_POST["total_work_order_value"];
            $largest_work_order_value = $_POST["largest_work_order_value"];
            $work_completed_on_time = $_POST["work_completed_on_time"];
            $core_competencies = $_POST["core_competencies"];
            $geographic_service_area = $_POST["geographic_service_area"];
            $total_manpower = $_POST["total_manpower"];
            $manpower_details = implode(", ", $_POST["manpower_details"]);
            $equipment_details = $_POST["equipment_details"];
            $unique_selling_points = $_POST["unique_selling_points"];
            $legal_disciplinary_issues = $_POST["legal_disciplinary_issues"];
            $assessment_date = date('Y-m-d',strtotime(htmlspecialchars(str_replace('/', '-', $_POST["assessment_date"]))));

            if (!empty($_FILES["vendor_signature"]["name"])) {
                $ext = pathinfo($_FILES["vendor_signature"]["name"], PATHINFO_EXTENSION);
                $vendor_signature = time() . rand(1000, 9999) . "." . $ext;
                $upl = move_uploaded_file($_FILES["vendor_signature"]["tmp_name"], "sign_attach/" . $vendor_signature);
            }
            $sql_info = "INSERT INTO pur_vendor_assessments_info (main_assess_id, years_in_business, previous_clients, previous_projects, work_orders_last_year, total_work_order_value, largest_work_order_value, work_completed_on_time, core_competencies, geographic_service_area, total_manpower, manpower_details, equipment_details, unique_selling_points, legal_disciplinary_issues, assessment_date, vendor_signature) VALUES ('$vendor_id','$years_in_business','$previous_clients','$previous_projects','$work_orders_last_year','$total_work_order_value','$largest_work_order_value','$work_completed_on_time','$core_competencies','$geographic_service_area','$total_manpower','$manpower_details','$equipment_details','$unique_selling_points','$legal_disciplinary_issues','$assessment_date','$vendor_signature')";
            $res_vendor_info = mysqli_query($con, $sql_info);
            if ($res_vendor_info) {
                if (!empty($_POST["client_name"])) {
                    $clients = count($_POST["client_name"]);
                    for ($i = 0;$i < $clients;$i++) {
                        $client_name = mysqli_real_escape_string($con, $_POST["client_name"][$i]);
                        $client_info = mysqli_real_escape_string($con, $_POST["client_info"][$i]);
                        $client_relationship = mysqli_real_escape_string($con, $_POST["client_relationship"][$i]);
                        $project_details = mysqli_real_escape_string($con, $_POST["project_details"][$i]);
                        $sql_ref = "INSERT INTO pur_vendor_assessment_references (main_ref_id, client_name, client_info, client_relationship, project_details) VALUES ('$vendor_id','$client_name','$client_info','$client_relationship','$project_details')";
                        $res_vendor_ref = mysqli_query($con, $sql_ref);
                    }
                    if ($res_vendor_ref) {
                        $hstry_query = "INSERT INTO `pur_vendor_assessments_history` (`vendor_main_id`, `action_by`, `message`, `stage_remark`, `approve_status`, `approve_stage`, `ip_address`, `device_id`) VALUES ('$vendor_id','$sessionid', 'Raised', 'Request Raised', '0', '0', '$ip_address', '$macaddress')";
                        $hstry_sql = mysqli_query($con, $hstry_query);
                        if ($hstry_sql) {
                            $created_on = date("Y-m-d H:i:s");
                            $sessionid = $_SESSION["ERP_SESS_ID"];
                            $url = "purchase/panel/vendor_assessment/pending_vendor_assessments.php";
                            $menuid = getMenuById($con, $url);
                            $stage_no = 0;
                            $status = 0;
                            $qry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`= '$sessionid'");
                            $fetch = mysqli_fetch_object($qry);
                            $created_by = $fetch->fullname;
                            $deptid = getdeptid($con, $sessionid);
                            $reciever = getapprover($con, $menuid, $stage_no, $status, "", "", $deptid, "", $sessionid);
                            $notificationmsg = "New Vendor Assessment is Created  by :  " . $created_by . " and pending for Approval in your side. ";
                            //notification msg
                            saveNotice($con, $vendor_id, "Vendor Assessment", "", "purchase/panel/vendor_assessment/pending_vendor_assessments.php", "", $notificationmsg, $reciever, $sessionid, $created_on);
                            $msg = "Vendor Assessment Details Added Successfully.";
                            echo '<script type="text/javascript">location.href="my_vendor_assessments.php?msg=' . $msg . '"</script>';
                        } else {
                            echo "<script language='javascript'>alert('Database error: " . addslashes(mysqli_error($con)) . "');</script>";
                        }
                    }
                }
            }
        }
    }

    // Check if the form is updated
    if (isset($_POST['update_assessment'])) {
        $company_name = htmlspecialchars(trim($_POST["company_name"]));
        $company_type = htmlspecialchars(trim($_POST["company_type"]));
        $incorporation_date = date('Y-m-d',strtotime(htmlspecialchars(str_replace('/', '-', $_POST["incorporation_date"]))));
        $contact_person = htmlspecialchars(trim($_POST["contact_person"]));
        $contact_number = htmlspecialchars(trim($_POST["contact_number"]));
        $email = htmlspecialchars(trim($_POST["email"]));
        $website = htmlspecialchars(trim($_POST["website"]));
        $contact_person_deg = htmlspecialchars(trim($_POST["contact_person_deg"]));
        $adhar_number = htmlspecialchars(trim($_POST["adhar_number"]));
        $contact_pan = htmlspecialchars(trim($_POST["contact_pan"]));
        $company_address = htmlspecialchars(trim($_POST["company_address"]));
        $registration_number = htmlspecialchars(trim($_POST["registration_number"]));
        $tax_id = htmlspecialchars(trim($_POST["tax_id"]));
        $certifications = htmlspecialchars(trim($_POST["certifications"]));
        $industry_membership = htmlspecialchars(trim($_POST["industry_membership"]));
        $contractor_license_number = htmlspecialchars(trim($_POST["contract"]));
        $pan_no = htmlspecialchars(trim($_POST["pan_no"]));
        $gst_no = htmlspecialchars(trim($_POST["gst_no"]));
        $annual_revenue = htmlspecialchars(trim($_POST["annual_revenue"]));
        $working_capital = htmlspecialchars(trim($_POST["working_capital"]));
        $bank_references = htmlspecialchars(trim($_POST["bank_references"]));
        $cibil_score = htmlspecialchars(trim($_POST["cibil_score"]));
    
        // Handling file upload for financial statements
        if (!empty($_FILES["financial_statements"]["name"])) {
            $ext = pathinfo($_FILES["financial_statements"]["name"], PATHINFO_EXTENSION);
            $financial_statements = time() . rand(1000, 9999) . "." . $ext;
            move_uploaded_file($_FILES["financial_statements"]["tmp_name"], "fin_attach/" . $financial_statements);
            $up_qry = mysqli_query($con, "UPDATE `pur_vendor_assessment` SET  `financial_statements` = '$financial_statements' WHERE `id`=" . $id);
        }
    
        // Update main vendor assessment
        $sql = "UPDATE pur_vendor_assessment SET  company_name = '$company_name', company_type = '$company_type', incorporation_date = '$incorporation_date', contact_person = '$contact_person', contact_number = '$contact_number', email = '$email', website = '$website', contact_person_deg = '$contact_person_deg', adhar_number = '$adhar_number', contact_pan = '$contact_pan', company_address = '$company_address', registration_number = '$registration_number', tax_id = '$tax_id', certifications = '$certifications', industry_membership = '$industry_membership', contractor_license_number = '$contractor_license_number', pan_no = '$pan_no', gst_no = '$gst_no', annual_revenue = '$annual_revenue', working_capital = '$working_capital', bank_references = '$bank_references', cibil_score = '$cibil_score', approval_status = 0, approval_stage = 0, action_by = '$sessionid' WHERE id = '$id'";
        $res_vendor_update = mysqli_query($con, $sql);
    
        if ($res_vendor_update) {
            // Update vendor additional information
            $years_in_business = $_POST["years_in_business"];
            $previous_clients = $_POST["previous_clients"];
            $previous_projects = $_POST["previous_projects"];
            $work_orders_last_year = $_POST["work_orders_last_year"];
            $total_work_order_value = $_POST["total_work_order_value"];
            $largest_work_order_value = $_POST["largest_work_order_value"];
            $work_completed_on_time = $_POST["work_completed_on_time"];
            $core_competencies = $_POST["core_competencies"];
            $geographic_service_area = $_POST["geographic_service_area"];
            $total_manpower = $_POST["total_manpower"];
            $manpower_details = implode(", ", $_POST["manpower_details"]);
            $equipment_details = $_POST["equipment_details"];
            $unique_selling_points = $_POST["unique_selling_points"];
            $legal_disciplinary_issues = $_POST["legal_disciplinary_issues"];
            $assessment_date = date('Y-m-d',strtotime(htmlspecialchars(str_replace('/', '-', $_POST["assessment_date"]))));
    
            // Handling file upload for vendor signature
            if (!empty($_FILES["vendor_signature"]["name"])) {
                $ext = pathinfo($_FILES["vendor_signature"]["name"], PATHINFO_EXTENSION);
                $vendor_signature = time() . rand(1000, 9999) . "." . $ext;
                move_uploaded_file($_FILES["vendor_signature"]["tmp_name"], "sign_attach/" . $vendor_signature);
                $up_qry = mysqli_query($con, "UPDATE `pur_vendor_assessments_info` SET  `vendor_signature` = '$vendor_signature' WHERE `main_assess_id`=" . $id);
            }
    
            $sql_info = "UPDATE pur_vendor_assessments_info SET years_in_business = '$years_in_business',previous_clients = '$previous_clients',previous_projects = '$previous_projects',work_orders_last_year = '$work_orders_last_year',total_work_order_value = '$total_work_order_value',largest_work_order_value = '$largest_work_order_value',work_completed_on_time = '$work_completed_on_time',core_competencies = '$core_competencies',geographic_service_area = '$geographic_service_area',total_manpower = '$total_manpower',manpower_details = '$manpower_details',equipment_details = '$equipment_details',unique_selling_points = '$unique_selling_points',legal_disciplinary_issues = '$legal_disciplinary_issues',assessment_date = '$assessment_date' WHERE main_assess_id = '$id'";
            $res_vendor_info_update = mysqli_query($con, $sql_info);

            if ($res_vendor_info_update) {
                // Update or insert client references
                if (!empty($_POST["client_name"])) {
                    mysqli_query($con, "DELETE FROM pur_vendor_assessment_references WHERE main_ref_id = '$id'"); // Clear old references
                    $clients = count($_POST["client_name"]);
                    for ($i = 0; $i < $clients; $i++) {
                        $client_name = mysqli_real_escape_string($con, $_POST["client_name"][$i]);
                        $client_info = mysqli_real_escape_string($con, $_POST["client_info"][$i]);
                        $client_relationship = mysqli_real_escape_string($con, $_POST["client_relationship"][$i]);
                        $project_details = mysqli_real_escape_string($con, $_POST["project_details"][$i]);
    
                        $sql_ref = "INSERT INTO pur_vendor_assessment_references (main_ref_id, client_name, client_info, client_relationship, project_details) VALUES ('$id', '$client_name', '$client_info', '$client_relationship', '$project_details')";
                        mysqli_query($con, $sql_ref);
                    }
                }
    
                // Add history entry
                $hstry_query = "INSERT INTO pur_vendor_assessments_history (vendor_main_id, action_by, message, stage_remark, approve_status, approve_stage, ip_address, device_id) VALUES ('$id', '$sessionid', 'Updated', 'Verified', '0', '0', '$ip_address', '$macaddress')";
                $hstry_sql = mysqli_query($con, $hstry_query);
                if ($hstry_sql) {
                    $created_on = date("Y-m-d H:i:s");
                    $sessionid = $_SESSION["ERP_SESS_ID"];
                    $url = "purchase/panel/vendor_assessment/pending_vendor_assessments.php";
                    $menuid = getMenuById($con, $url);
                    $stage_no = 0;
                    $status = 0;
                    $qry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`= '$sessionid'");
                    $fetch = mysqli_fetch_object($qry);
                    $created_by = $fetch->fullname;
                    $deptid = getdeptid($con, $sessionid);
                    $reciever = getapprover($con, $menuid, $stage_no, $status, "", "", $deptid, "", $sessionid);
                    $notificationmsg = "Vendor Assessment is Updated by :  " . $created_by . " and pending for Approval in your side. ";
                    //notification msg
                    saveNotice($con, $vendor_id, "Vendor Assessment", "", "purchase/panel/vendor_assessment/pending_vendor_assessments.php", "", $notificationmsg, $reciever, $sessionid, $created_on);
                    $msg = "Vendor Assessment Details Updated Successfully.";
                    echo '<script type="text/javascript">location.href="my_vendor_assessments.php?msg=' . $msg . '"</script>';
                } else {
                    echo "<script language='javascript'>alert('Database error: " . addslashes(mysqli_error($con)) . "');</script>";
                }
                echo '<script type="text/javascript">alert("Vendor Assessment Updated Successfully!"); location.href="my_vendor_assessments.php";</script>';
            } else {
                echo "<script>alert('Error updating vendor additional info: " . mysqli_error($con) . "');</script>";
            }
        } else {
            echo "<script>alert('Error updating vendor details: " . mysqli_error($con) . "');</script>";
        }
    }
    
?>


<?php 
    if (isset($_GET["id"])) {
        // Fetch query w.r.t `id`
        $fetch = mysqli_query($con, "SELECT x.*,y.*,z.* FROM pur_vendor_assessment x LEFT JOIN pur_vendor_assessments_info y ON x.id = y.main_assess_id LEFT JOIN pur_vendor_assessment_references z ON x.id = z.main_ref_id WHERE x.id = '$id'");
        $row = mysqli_fetch_object($fetch);
    } 
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    VENDOR ASSESSMENT FORM
                    <span class="float-right list_icon mt-1">
                        <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="form-row" enctype="multipart/form-data">
                            <?php $isRequired = !isset($_GET['action']) ? 'required' : ''; ?>
                            <?php $spanReq = !isset($_GET['action']); ?>
                            <!-- <fieldset> -->
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <h3 class="fw-bolder text-primary">GENERAL INFORMATION</h3>
                                    <hr>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="company_name">Company Name <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="company_name" placeholder="Enter Company Name" id="company_name" class="form-control" value="<?php if ($_GET["action"]) { echo $row->company_name;} ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <label for="company_type">Company Type <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label><br>
                                        <div class="form-group mp">
                                            <span><input type="radio" name="company_type" value="Proprietorship" <?php if (isset($_GET["action"]) && $row->company_type == "Proprietorship") { echo "checked";} ?> <?= $isRequired; ?>> Proprietorship</span>
                                            <span><input type="radio" name="company_type" value="Partnership/LLP" <?php if (isset($_GET["action"]) && $row->company_type == "Partnership/LLP") { echo "checked";} ?> <?= $isRequired; ?>> Partnership/LLP</span>
                                            <span><input type="radio" name="company_type" value="Private Limited" <?php if (isset($_GET["action"]) && $row->company_type == "Private Limited") { echo "checked";} ?> <?= $isRequired; ?>> Private Limited</span>
                                            <span><input type="radio" name="company_type" value="Public Limited" <?php if (isset($_GET["action"]) && $row->company_type == "Public Limited") { echo "checked";} ?> <?= $isRequired; ?>> Public Limited</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="incorporation_date">Date of Incorporation <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <div class="input-group date" id="datetimepicker1">
                                                <input type="text" name="incorporation_date" class="form-control timepkr" placeholder="Enter Date of Incorporation" value="<?php if ($_GET["action"]) { echo date('d/m/Y',strtotime($row->incorporation_date));} ?>" <?= $isRequired; ?>>
                                                <span class="input-group-addon">
                                                <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="contact_person">Contact Person <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="contact_person" id="contact_person" class="form-control" placeholder="Enter Contact Person" value="<?php if (isset($_GET['action'])) { echo $row->contact_person; } ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="contact_number">Contact Number <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" class="form-control" name="contact_number" id="contact_number" placeholder="Enter Contact No" value="<?php if (isset($_GET["action"])) { echo $row->contact_number;} ?>" oninput="this.value = this.value.replace(/[^0-9]/g, '');" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="email">Email Address <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="email" name="email" class="form-control" placeholder="Enter Email Address" value="<?php if (isset($_GET["action"])) { echo $row->email;} ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="website">Website <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="url" name="website" class="form-control" placeholder="Enter Website URL" value="<?php if (isset($_GET["action"])) { echo $row->website;} ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="contact_person_deg">Contact Person Deg. <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="contact_person_deg" class="form-control" placeholder="Contact Person Deg" value="<?php if (isset($_GET["action"])) { echo $row->contact_person_deg;} ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="adhar_number">Adhar Number (Contact Person) <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" class="form-control" name="adhar_number" id="adhar_number" placeholder="Enter Adhar Number" value="<?php if (isset($_GET["action"])) { echo $row->adhar_number;} ?>" oninput="this.value = this.value.replace(/[^0-9]/g, '');" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="contact_pan">PAN No (Contact Person) <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="contact_pan" class="form-control" placeholder="Enter PAN No." value="<?php if (isset($_GET["action"])) { echo $row->contact_pan;} ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                        <div class="form-group">
                                            <label for="company_address">Company Address <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                            <textarea name="company_address" class="form-control" placeholder="Enter Company Address" <?= $isRequired; ?>><?php if (isset($_GET['action'])) { echo $row->company_address; } ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            <!-- </fieldset> -->

                            <!-- <fieldset> -->
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <h3 class="fw-bolder text-primary">BUSINESS CREDENTIALS</h3><hr>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="registration_number">Registration Number <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                            <input type="text" name="registration_number" class="form-control" placeholder="Enter Registration Number" value="<?php if (isset($_GET["action"])) { echo $row->registration_number;} ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="tax_id">TAX ID/VAT Number <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                            <input type="text" class="form-control" name="tax_id" id="tax_id" placeholder="Enter TAX ID/VAT Number" value="<?php if (isset($_GET["action"])) { echo $row->tax_id;} ?>" oninput="this.value = this.value.replace(/[^0-9]/g, '');" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <label for="certifications">Certifications (e.g., ISO, OSHA) <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label><br>
                                        <div class="form-group mp">
                                            <span><input type="radio" name="certifications" value="Yes" <?php if (isset($_GET["action"]) && $row->certifications == "Yes") { echo "checked";} ?> <?= $isRequired; ?>> Yes</span>
                                            <span><input type="radio" name="certifications" value="No" <?php if (isset($_GET["action"]) && $row->certifications == "No") { echo "checked";} ?> <?= $isRequired; ?>> No</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="industry_membership">Industry Membership <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                            <input type="text" name="industry_membership" class="form-control" placeholder="Enter Industry Membership" id="industry_membership" value="<?php if (isset($_GET["action"])) { echo $row->industry_membership;} ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="contract">Contractor License Number <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                            <input type="text" name="contract" class="form-control" placeholder="Enter Contractor License Number" value="<?php if (isset($_GET["action"])) { echo $row->contractor_license_number;} ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="pan_no">PAN Number: <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                            <input type="text" name="pan_no" class="form-control" placeholder="Enter PAN Number" value="<?php if (isset($_GET["action"])) { echo $row->pan_no;} ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="gst_no">GST Number: <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="gst_no" class="form-control" placeholder="Enter GST Number" value="<?php if (isset($_GET["action"])) { echo $row->gst_no;} ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                </div>
                            <!-- </fieldset> -->

                            <!-- <fieldset> -->
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <h3 class="fw-bolder text-primary">FINANCIAL STABILITY</h3><hr>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="annual_revenue">Annual Revenue: <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="annual_revenue" id="annual_revenue" class="form-control" placeholder="Enter Annual Revenue" value="<?php if (isset($_GET["action"])) { echo $row->annual_revenue;} ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="working_capital">Working Capital: <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="working_capital" id="working_capital" class="form-control" placeholder="Enter Working Capital" value="<?php if (isset($_GET["action"])) { echo $row->working_capital;} ?>" oninput="this.value = this.value.replace(/[^0-9]/g, '');" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="bank_references">Bank References: <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="bank_references" id="bank_references" class="form-control" placeholder="Enter Bank References" value="<?php if (isset($_GET["action"])) { echo $row->bank_references;} ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="financial_statements">Financial Statements (Minimum Last Six Months): <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <a href="fin_attach/<?= $row->financial_statements ?>" class="fw-bolder text-success" target="_blank"><?= $row->financial_statements ?></a> 
                                            <input type="file" name="financial_statements" id="financial_statements" class="form-control" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="cibil_score">CIBIL Score: <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="cibil_score" id="cibil_score" class="form-control" placeholder="Enter CIBIL Score" value="<?php if (isset($_GET["action"])) { echo $row->cibil_score;} ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                </div>
                            <!-- </fieldset> -->

                            <!-- <fieldset> -->
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <h3 class="fw-bolder text-primary">EXPERIENCE AND CAPABILITY</h3><hr>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="years_in_business">Years in Business: <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="years_in_business" placeholder="Enter Years in Business" id="years_in_business" class="form-control" value="<?php echo isset($row->years_in_business) ? htmlspecialchars($row->years_in_business) : ""; ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="previous_clients">Previous Clients: <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="previous_clients" placeholder="Enter Previous Clients" id="previous_clients" class="form-control" value="<?php echo isset($row->previous_clients) ? htmlspecialchars($row->previous_clients) : ""; ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="previous_projects">Previous Projects: <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="previous_projects" placeholder="Enter Previous Projects" id="previous_projects" class="form-control" value="<?php echo isset($row->previous_projects) ? htmlspecialchars($row->previous_projects) : ""; ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="work_orders_last_year">No. Of Work Order (Last 1 year): <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="work_orders_last_year" placeholder="Enter Number of Work Orders" id="work_orders_last_year" class="form-control" value="<?php echo isset($row->work_orders_last_year) ? htmlspecialchars($row->work_orders_last_year) : ""; ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="total_work_order_value">Total Work Order Value: <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="total_work_order_value" placeholder="Enter Total Work Order Value" id="total_work_order_value" class="form-control" value="<?php echo isset($row->total_work_order_value) ? htmlspecialchars($row->total_work_order_value) : ""; ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="largest_work_order_value">Largest Work Order Value <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="largest_work_order_value" placeholder="Enter Largest Work Order Value" id="largest_work_order_value" class="form-control" value="<?php echo isset($row->largest_work_order_value) ? htmlspecialchars($row->largest_work_order_value) : ""; ?>">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="work_completed_on_time">No of Work Completed on Time <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <input type="text" name="work_completed_on_time" placeholder="Enter Number of Work Completed on Time" id="work_completed_on_time" class="form-control" value="<?php echo isset($row->work_completed_on_time) ? htmlspecialchars($row->work_completed_on_time) : ""; ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="core_competencies">Core Competencies: (Describe the main services or products offered) <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <textarea name="core_competencies" class="form-control"
                                                placeholder="Enter Core Competencies" id="core_competencies" <?= $isRequired; ?>><?php echo isset($row->core_competencies) ? htmlspecialchars($row->core_competencies) : ""; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                        <label for="geographic_service_area">Geographic Service Area <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                        <input type="text" name="geographic_service_area" placeholder="Enter Geographic Service Area" id="geographic_service_area" class="form-control" value="<?php echo isset($row->geographic_service_area) ? htmlspecialchars($row->geographic_service_area) : ""; ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="total_manpower">Total Manpower <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                            <input type="text" name="total_manpower" placeholder="Enter Total Manpower" id="total_manpower" class="form-control" value="<?php echo isset($row->total_manpower) ? htmlspecialchars($row->total_manpower) : ""; ?>" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <label for="manpower_details">Manpower Details <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label><br>
                                        <div class="form-group mp">
                                            <span><input type="checkbox" name="manpower_details[]" value="Skilled" <?php echo isset($row->manpower_details) && strpos($row->manpower_details, "Skilled") !== false ? "checked" : ""; ?>> Skilled</span>
                                            <span><input type="checkbox" name="manpower_details[]" value="Semi-Skilled" <?php echo isset($row->manpower_details) && strpos($row->manpower_details, "Semi-Skilled") !== false ? "checked" : ""; ?>> Semi-Skilled</span>
                                            <span><input type="checkbox" name="manpower_details[]" value="Unskilled" <?php echo isset($row->manpower_details) && strpos($row->manpower_details, "Unskilled") !== false ? "checked" : ""; ?>>Unskilled</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="equipment_details">Equipment Details <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                        <textarea name="equipment_details" class="form-control" placeholder="Enter Equipment Details" id="equipment_details" <?= $isRequired; ?>><?php echo isset($row->equipment_details) ? htmlspecialchars($row->equipment_details) : ""; ?></textarea>
                                    </div>
                                    </div>
                                </div>
                            <!-- </fieldset> -->

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <h3 class="fw-bolder text-primary">REFERENCES
                                <?php if(isset($_GET["action"])) { ?><button id="addMatBtn" class="btn btn-primary btn-md">+</button> <?php } ?></h3>
                              <hr>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="table-responsive">
                                  <table class="table table-striped table-bordered table-hover w-100">
                                    <thead class="bg-dark">
                                      <tr>
                                        <th>Client Reference</th>
                                        <th>Name</th>
                                        <th>Contact Info</th>
                                        <th>Relationship</th>
                                        <th>Project Details</th>
                                        <th>Action</th>
                                      </tr>
                                    </thead>
                                    <tbody class="addRef" align="center">
                                      <?php
                                        $i = 1;
                                        $ref_fetch = mysqli_query($con, "SELECT * FROM pur_vendor_assessment_references WHERE main_ref_id = '$id'");
                                        while ($res = mysqli_fetch_assoc($ref_fetch)) {
                                          $client_name = $res["client_name"];
                                          $client_info = $res["client_info"];
                                          $client_relationship = $res["client_relationship"];
                                          $project_details = $res["project_details"];
                                      ?>
                                      <tr>
                                        <td>
                                            <span><?=$i++?></span>
                                        </td>
                                        <td>
                                          <input type="text" name="client_name[]" placeholder="Enter Client Name" value="<?php echo htmlspecialchars($client_name); ?>" class="form-control">
                                        </td>
                                        <td>
                                          <input type="text" name="client_info[]" placeholder="Enter Contact Info" value="<?php echo htmlspecialchars($client_info); ?>" class="form-control">
                                        </td>
                                        <td>
                                          <input type="text" name="client_relationship[]" placeholder="Enter Relationship" value="<?php echo htmlspecialchars($client_relationship); ?>" class="form-control">
                                        </td>
                                        <td>
                                          <textarea name="project_details[]" class="form-control" placeholder="Enter Project Details"><?php echo htmlspecialchars($project_details); ?></textarea>
                                        </td>
                                        <td><button class="btn btn-danger btn-md removeRow">-</button></td>
                                      </tr>
                                      <?php } if ($spanReq) { ?>
                                      <tr>
                                        <td>
                                            <span><?=$i?></span>
                                        </td>
                                        <td>
                                            <input type="text" name="client_name[]" placeholder="Enter Client Name" id="client_name" class="form-control" <?= $isRequired; ?>>
                                        </td>
                                        <td>
                                          <input type="text" name="client_info[]" placeholder="Enter Contact Info" id="client_info" class="form-control" <?= $isRequired; ?>>
                                        </td>
                                        <td>
                                          <input type="text" name="client_relationship[]" placeholder="Enter Relationship" id="client_relationship" class="form-control" <?= $isRequired; ?>>
                                        </td>
                                        <td>
                                          <textarea name="project_details[]" class="form-control" placeholder="Enter Project Details" id="project_details" <?= $isRequired; ?>></textarea>
                                        </td>
                                        <td>
                                            <button id="addMatBtn" class="btn btn-primary btn-md">+</button>
                                        </td>
                                      </tr>
                                      <?php } ?>
                                    </tbody>
                                  </table>
                                </div>
                              </div>
                            </div>

                            <!-- <fieldset> -->
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <h3 class="fw-bolder text-primary">ADDITIONAL INFORMATION</h3>
                                    <hr>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="form-group">
                                        <label for="unique_selling_points">Unique Selling Points: (What differentiates you from competitors?) <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                        <textarea name="unique_selling_points" id="unique_selling_points" class="form-control" placeholder="Enter Unique Selling Points" <?= $isRequired; ?>><?php if (isset($_GET["action"])) { echo $row->unique_selling_points;} ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="form-group">
                                        <label for="legal_disciplinary_issues">Any Legal or Disciplinary Issues: (Include any significant legal disputes or compliance issues) <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                        <textarea name="legal_disciplinary_issues" id="legal_disciplinary_issues" class="form-control" placeholder="Enter Legal or Disciplinary Issues" <?= $isRequired; ?>><?php if (isset($_GET["action"])) { echo $row->legal_disciplinary_issues; } ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2" style="border: 1px solid; border-bottom: none;">
                                        <span class="form-group">Vendor/Supplier Should allow SIEPL/MoneyMela for verification of CIBIL Score</span>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2" style="border: 1px solid;">
                                        <span class="form-group">
                                            If Order Value is more than 10 lakh, the vendor should provide three blank
                                            cheques. If Order Value is less than 10 lakh, the vendor should provide a
                                            security cheque of 10% of the total work value.
                                        </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="assessment_date">Date of Assessment (DD/MM/YYYY) <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                        <?php endif; ?></label>
                                            <div class="input-group date" id="datetimepicker1">
                                                <input type="text" name="assessment_date" id="assessment_date" class="form-control timepkr" placeholder="Enter Date of Assessment" value="<?php if (isset($_GET["action"])) { echo date('d/m/Y',strtotime($row->assessment_date));} ?>" <?= $isRequired; ?>>
                                                <span class="input-group-addon">
                                                <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="vendor_signature">Vendor Signature <?php if ($spanReq): ?>
                                            <span class="text-danger fw-bolder">*</span>
                                            <?php endif; ?></label>
                                            <a href="sign_attach/<?= $row->vendor_signature ?>" class="fw-bolder text-success" target="_blank"><?= $row->vendor_signature ?></a> 
                                            <input type="file" name="vendor_signature" id="vendor_signature" class="form-control" <?= $isRequired; ?>>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 text-right">
                                        <div class="form-group">
                                            <?php if(isset($_GET["action"])){ ?>
                                                <input type="submit" name="update_assessment" id="update_assessment" value="UPDATE ASSESSMENT" class="btn btn-success mt-3">
                                            <?php } else { ?>
                                                <input type="submit" name="submit_assessment" id="submit_assessment" value="SUBMIT ASSESSMENT" class="btn btn-success mt-3">
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            <!-- </fieldset> -->
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once "../../../new_footer.php"; ?>
<script>
$(document).ready(function() {
    $("#addMatBtn").click(function(e) {
        e.preventDefault();
        let newRow = `
            <tr>
                <td>
                    <span></span>
                </td>
                <td>
                    <input type="text" name="client_name[]" placeholder="Enter Client Name" class="form-control" required>
                </td>
                <td>
                    <input type="text" name="client_info[]" placeholder="Enter Contact Info" class="form-control" required>
                </td>
                <td>
                    <input type="text" name="client_relationship[]" placeholder="Enter Relationship" class="form-control" required>
                </td>
                <td>
                    <textarea name="project_details[]" class="form-control" placeholder="Enter Project Details" required></textarea>
                </td>
                <td><button class="btn btn-danger btn-md removeRow">-</button></td>
            </tr>
        `;

        $(".addRef").append(newRow);
        updateRowNumbers();
    });

    // Remove row 
    $(document).on("click", ".removeRow", function() {
        $(this).closest("tr").remove();
        updateRowNumbers();
    });

    // Update row numbers after adding/removing rows
    function updateRowNumbers() {
        $(".addRef tr").each(function(index) {
            $(this).find("span").text(index + 1); // Set row number
        });
    }
});
</script>