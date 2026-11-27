<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php'); ?>
<?php
error_reporting(0);
include_once "../erp_reports/all_activity/function.php";
$module     = "Maintenance";
$sub_module = "Maintenance DPR";

$new_val = isset($_GET["value"]) ? $_GET["value"] : '';

function compressAndMoveImage($sourcePath, $destinationPath) {
    $info = getimagesize($sourcePath);
    if (isset($info['mime'])) {
        $img = null;
        if ($info['mime'] == "image/jpeg") { $img = imagecreatefromjpeg($sourcePath); }
        elseif ($info['mime'] == "image/png")  { $img = imagecreatefrompng($sourcePath); }
        if (isset($img)) { imagejpeg($img, $destinationPath, 20); return true; }
    }
}

// ============================================================
//  YES SECTION - SERVER SIDE
// ============================================================
if ($new_val == "YES" && isset($_POST['usrsbmt'])) {

    if ($_SESSION['ChkGPS'] == 0 && $_SESSION['ChkInter'] == 0 && $_SESSION['ChkStop'] == 0) {

        $empid    = $_SESSION['ERP_SESS_ID'];
        $ip       = $_SERVER['REMOTE_ADDR'];
        $pdate    = trim(isset($_POST['pdate']) ? $_POST['pdate'] : '');
        $allowed_ids     = ['554'];
        $is_allowed_user = in_array($empid, $allowed_ids);

        $validation_errors = [];

        // 1. Date required
        if (empty($pdate)) {
            $validation_errors[] = "DPR Date is required.";
        } else {
            $selected_date = new DateTime($pdate);
            $today = new DateTime(); $today->setTime(0,0,0);

            // 2. Future date
            if ($selected_date > $today) {
                $validation_errors[] = "DPR Date cannot be in the future.";
            }

            // 3. 5-day restriction
            if (!$is_allowed_user) {
                $five_days_ago = new DateTime(); $five_days_ago->setTime(0,0,0);
                $five_days_ago->modify('-5 days');
                if ($selected_date < $five_days_ago) {
                    $validation_errors[] = "DPR Date cannot be older than 5 days.";
                }
            }

            // 4. DOJ check
            $doj_chk = mysqli_query($con, "SELECT date_of_joining FROM hr_employee_service_register WHERE emp_name='$empid' OR ref_id=(SELECT mstr_ref_id FROM mstr_emp WHERE id='$empid') ORDER BY id DESC LIMIT 1");
            if ($doj_chk && $doj_data = mysqli_fetch_object($doj_chk)) {
                if ($doj_data->date_of_joining == '0000-00-00' || empty($doj_data->date_of_joining)) {
                    $validation_errors[] = "You don't have a Joining Date in ERP. Please contact with HR.";
                } else {
                    $doj_date = new DateTime($doj_data->date_of_joining);
                    if ($selected_date < $doj_date) {
                        $validation_errors[] = "DPR Date cannot be before your joining date (" . $doj_data->date_of_joining . ").";
                    }
                }
            }

            // 5. Duplicate date check
            $dup = mysqli_query($con, "SELECT COUNT(*) as cnt FROM (
                SELECT pdate FROM main_dpr WHERE created_by='$empid' AND status!='3' AND pdate='$pdate'
                UNION ALL SELECT dpr_date FROM coll_dpr WHERE created_by='$empid' AND status!='3' AND dpr_date='$pdate'
                UNION ALL SELECT dpr_date FROM prj_dpr WHERE created_by='$empid' AND status!='3' AND status!='5' AND dpr_date='$pdate'
                UNION ALL SELECT pdate FROM special_case_dpr WHERE created_by='$empid' AND status!='3' AND pdate='$pdate'
                UNION ALL SELECT rdate FROM resco_dpr WHERE adminId='$empid' AND status!='3' AND rdate='$pdate'
                UNION ALL SELECT pdate FROM additional_dpr WHERE created_by='$empid' AND status!='3' AND pdate='$pdate'
            ) t");
            if ($dup && mysqli_fetch_object($dup)->cnt > 0) {
                $validation_errors[] = "A DPR for date $pdate already exists.";
            }

            // 6. Last approved attendance month
            $curmonth     = date('m');
            $lastmonth    = date('m', strtotime('-1 month'));
            $current_year = ($curmonth == '01') ? date('Y') - 1 : date('Y');
            $att_chk = mysqli_query($con, "SELECT x.fyear,x.fmonth FROM hr_attendance_appr_details x,hr_attendance_monthly_details y WHERE y.pyear='$current_year' AND y.pmonth='$lastmonth' AND y.pyear=x.fyear AND y.pmonth=x.fmonth AND y.mstr_id='$empid' AND x.hamd_req_id=y.unique_id AND (x.hr_actn='0' OR x.hr_actn='1') AND (x.f_actn='0' OR x.f_actn='1') AND (x.m_actn='0' OR x.m_actn='1') ORDER BY x.id DESC LIMIT 1");
            if ($att_chk && mysqli_num_rows($att_chk) > 0) {
                $ar = mysqli_fetch_object($att_chk);
                $lm = new DateTime($ar->fyear . '-' . str_pad($ar->fmonth, 2, '0', STR_PAD_LEFT));
                $lm->modify('last day of this month');
                if ($selected_date <= $lm) {
                    $validation_errors[] = "DPR Date must be after your last approved attendance month (" . $lm->format('Y-m-d') . ").";
                }
            } else {
                if ($selected_date <= new DateTime('2020-12-31')) {
                    $validation_errors[] = "Attendance not yet approved. Please wait before submitting DPR.";
                }
            }
        }

        // 7. Project required
        if (empty($_POST['project'][0])) { $validation_errors[] = "Please select a Project."; }

        // 8. Sub Project required
        if (empty($_POST['sub_proj'][0])) { $validation_errors[] = "Please select a Sub Project."; }

        // 9. State required
        if (empty($_POST['sid'][0])) { $validation_errors[] = "Please select a State."; }

        // 10. District required
        if (empty($_POST['did'][0])) { $validation_errors[] = "Please select a District."; }

        // 11. Block required
        if (empty($_POST['bid'][0])) { $validation_errors[] = "Please select a Block."; }

        // 12. Gram Panchayat required
        if (empty($_POST['gid'][0])) { $validation_errors[] = "Please select a Gram Panchayat."; }

        // 13. Village required
        if (empty($_POST['vid'][0])) { $validation_errors[] = "Please select a Village."; }

        // 14. Work details required
        if (empty(trim(isset($_POST['workdtls'][0]) ? $_POST['workdtls'][0] : ''))) { $validation_errors[] = "Work Details are required."; }

        // 15. Before work photo
        if (empty($_FILES['bfrwrkpic']['name'][0])) {
            $validation_errors[] = "Before Work Photo is required.";
        } else {
            $ext = strtolower(pathinfo($_FILES['bfrwrkpic']['name'][0], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png'])) { $validation_errors[] = "Only JPG/PNG allowed for Before Work Photo."; }
        }

        // 16. After work photo
        if (empty($_FILES['aftrwrkpic']['name'][0])) {
            $validation_errors[] = "After Work Photo is required.";
        } else {
            $ext = strtolower(pathinfo($_FILES['aftrwrkpic']['name'][0], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png'])) { $validation_errors[] = "Only JPG/PNG allowed for After Work Photo."; }
        }

        // Show errors or proceed
        if (!empty($validation_errors)) {
            echo '<script>document.addEventListener("DOMContentLoaded",function(){Swal.fire({icon:"error",title:"Validation Failed",html:"<ul style=\'text-align:left;\'>';
            foreach ($validation_errors as $e) { echo '<li>' . addslashes($e) . '</li>'; }
            echo '</ul>",confirmButtonColor:"#d33"});});</script>';
        } else {
            $uniquecd = date("YmdHmis");
            $total    = count($_POST['project']);

            for ($i = 0; $i < $total; $i++) {
                $project      = $_POST['project'][$i];
                $sub_project  = $_POST['sub_proj'][$i];
                $sid          = mysqli_real_escape_string($con, $_POST['sid'][$i]);
                $did          = mysqli_real_escape_string($con, $_POST['did'][$i]);
                $bid          = mysqli_real_escape_string($con, $_POST['bid'][$i]);
                $gid          = mysqli_real_escape_string($con, $_POST['gid'][$i]);
                $vid          = mysqli_real_escape_string($con, $_POST['vid'][$i]);
                $workdtls     = mysqli_real_escape_string($con, $_POST['workdtls'][$i]);
                $prjproblemss = mysqli_real_escape_string($con, isset($_POST['prjproblemss'][$i]) ? $_POST['prjproblemss'][$i] : '');
                $created_on   = date('Y-m-d H:i:s');
                $newFileName  = '';
                $newFileNamess = '';
                $newFileNamesst = '';

                try {
                    if (!empty($_FILES['bfrwrkpic']['name'][$i])) {
                        $newFileName = $uniquecd . '.' . $_FILES['bfrwrkpic']['name'][$i];
                        compressAndMoveImage($_FILES['bfrwrkpic']['tmp_name'][$i], 'images/dpr/' . $newFileName);
                    }
                } catch (Exception $e) { echo "Error: " . $e->getMessage(); }

                try {
                    if (!empty($_FILES['aftrwrkpic']['name'][$i])) {
                        $newFileNamess = $uniquecd . '.' . $_FILES['aftrwrkpic']['name'][$i];
                        compressAndMoveImage($_FILES['aftrwrkpic']['tmp_name'][$i], 'images/dpr/' . $newFileNamess);
                    }
                } catch (Exception $e) { echo "Error: " . $e->getMessage(); }

                $asset_no     = isset($_POST['asset_no']) ? $_POST['asset_no'] : '';
                $asset_name   = isset($_POST['vechilename']) ? $_POST['vechilename'] : '';
                $vechileno    = isset($_POST['vechileno']) ? $_POST['vechileno'] : '';
                $project_site = isset($_POST['projectst']) ? $_POST['projectst'] : '';
                $date_v       = isset($_POST['date']) ? $_POST['date'] : '';
                $preading     = isset($_POST['pr_reading']) ? $_POST['pr_reading'] : '';
                $reading      = isset($_POST['reading']) ? $_POST['reading'] : '';
                $id           = isset($_POST['asset_id']) ? $_POST['asset_id'] : '';
                $updated_by   = $empid;
                $created_time = date('Y-m-d H:i:s');

                try {
                    if (!empty($_FILES['today_image']['name'])) {
                        $newFileNamesst = $uniquecd . '.' . $_FILES['today_image']['name'];
                        compressAndMoveImage($_FILES['today_image']['tmp_name'], 'images/dpraset/' . $newFileNamesst);
                    }
                } catch (Exception $e) { echo "Error: " . $e->getMessage(); }

                $insquery = "INSERT INTO `main_dpr` (`pdate`,`projectID`,`subprojectID`,`sid`,`did`,`bid`,`gid`,`vid`,`workdtls`,`prjproblemss`,`bfrwrkpic`,`aftrwrkpic`,`created_by`,`created_on`,`user_ip_address`) VALUES ('$pdate','$project','$sub_project','$sid','$did','$bid','$gid','$vid','$workdtls','$prjproblemss','$newFileName','$newFileNamess','$empid','$created_on','$ip')";
                $sql      = mysqli_query($con, $insquery);
                $last_id  = mysqli_insert_id($con);

                if ($prjproblemss != '') {
                    $created_date = date('Y-m-d H:i:s');
                    mysqli_query($con, "INSERT INTO main_dpr_problem (`dpr_id`,`raised_by`,`created_on`,`status`) VALUES ('$last_id','$empid','$created_date','0')");
                }

                if (!empty($preading)) {
                    mysqli_query($con, "INSERT INTO aset_vehicle_report (`aset_no`,`vname`,`vserial`,`date`,`location`,`pr_reading`,`reading`,`updated_by`,`asset_id`,`status`,`created_time`,`today_image`) VALUES ('$asset_no','$asset_name','$vechileno','$date_v','$project_site','$preading','$reading','$updated_by','$id','1','$created_time','$newFileNamesst')");
                }
            }

            if ($sql) {
                $eq       = mysqli_query($con, "SELECT pname FROM prj_project WHERE id=$project");
                $eq_obj = mysqli_fetch_object($eq);
                $prj_name = ($eq_obj && isset($eq_obj->pname)) ? $eq_obj->pname : '';
                $ftchmstrdata = mysqli_query($con, "SELECT y.id as empID FROM hr_employee_service_register x,mstr_emp y,hr_location z WHERE x.ref_id=0 AND x.emp_name=y.id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID FROM hr_employee_service_register x,mstr_emp y,hr_location z WHERE x.ref_id<>0 AND y.mstr_ref_id=x.ref_id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='office')");
                $get_data = [];
                while ($rows = mysqli_fetch_object($ftchmstrdata)) { $get_data[] = $rows->empID; }
                $frstapprvr = implode(",", $get_data);
                $notmsg     = "New DPR Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " for Project " . $prj_name;
                sendWfnotification($con, $notmsg, $last_id, "CMC Add DPR", $project, "", $frstapprvr, "maintenance/alldpr.php", $empid);
                $module_dtls = "maintenance/dpr_approve.php?id=$last_id&pdate=$pdate&created_by=$empid";
                storeAllActivity($con, $module, $sub_module, $module_dtls, "Raised", $ip, $empid);
                if (!empty($prjproblemss)) {
                    sendWfnotification($con, "A new DPR Problem Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " for Project " . $prj_name, $last_id, "MAINTENANCE DPR PROBLEMS", $project, "", $frstapprvr, "maintenance/view_problem_dpr.php", $empid);
                }
                echo '<script>location.href="alldpr.php"</script>';
            } else {
                echo '<script>document.addEventListener("DOMContentLoaded",function(){Swal.fire({icon:"error",title:"Error",text:"Daily Progress Report could not be submitted. Please try again.",confirmButtonColor:"#d33"});});</script>';
            }
        }

    } else {
        echo '<script>alert("Please Give the GPS/Internet off and Unplanned Stoppage Details First");location.href="adddpr.php?value=YES"</script>';
    }
}

// ============================================================
//  NO SECTION - SERVER SIDE
// ============================================================
if ($new_val == "NO" && isset($_POST['usrsbmt'])) {

    if ($_SESSION['ChkGPS'] == 0 && $_SESSION['ChkInter'] == 0 && $_SESSION['ChkStop'] == 0) {

        $empid    = $_SESSION['ERP_SESS_ID'];
        $ip       = $_SERVER['REMOTE_ADDR'];
        $pdate    = trim(isset($_POST['pdate']) ? $_POST['pdate'] : '');
        $allowed_ids     = ['554'];
        $is_allowed_user = in_array($empid, $allowed_ids);

        $validation_errors = [];

        // 1. Date required
        if (empty($pdate)) {
            $validation_errors[] = "DPR Date is required.";
        } else {
            $selected_date = new DateTime($pdate);
            $today = new DateTime(); $today->setTime(0,0,0);

            // 2. Future date
            if ($selected_date > $today) { $validation_errors[] = "DPR Date cannot be in the future."; }

            // 3. 5-day restriction
            if (!$is_allowed_user) {
                $five_days_ago = new DateTime(); $five_days_ago->setTime(0,0,0);
                $five_days_ago->modify('-5 days');
                if ($selected_date < $five_days_ago) { $validation_errors[] = "DPR Date cannot be older than 5 days."; }
            }

            // 4. DOJ check
            $doj_chk = mysqli_query($con, "SELECT date_of_joining FROM hr_employee_service_register WHERE emp_name='$empid' OR ref_id=(SELECT mstr_ref_id FROM mstr_emp WHERE id='$empid') ORDER BY id DESC LIMIT 1");
            if ($doj_chk && $doj_data = mysqli_fetch_object($doj_chk)) {
                if ($doj_data->date_of_joining == '0000-00-00' || empty($doj_data->date_of_joining)) {
                    $validation_errors[] = "You don't have a Joining Date in ERP. Please contact with HR.";
                } else {
                    $doj_date = new DateTime($doj_data->date_of_joining);
                    if ($selected_date < $doj_date) { $validation_errors[] = "DPR Date cannot be before your joining date (" . $doj_data->date_of_joining . ")."; }
                }
            }

            // 5. Duplicate date check
            $dup = mysqli_query($con, "SELECT COUNT(*) as cnt FROM (
                SELECT pdate FROM main_dpr WHERE created_by='$empid' AND status!='3' AND pdate='$pdate'
                UNION ALL SELECT dpr_date FROM coll_dpr WHERE created_by='$empid' AND status!='3' AND dpr_date='$pdate'
                UNION ALL SELECT dpr_date FROM prj_dpr WHERE created_by='$empid' AND status!='3' AND status!='5' AND dpr_date='$pdate'
                UNION ALL SELECT pdate FROM special_case_dpr WHERE created_by='$empid' AND status!='3' AND pdate='$pdate'
                UNION ALL SELECT rdate FROM resco_dpr WHERE adminId='$empid' AND status!='3' AND rdate='$pdate'
                UNION ALL SELECT pdate FROM additional_dpr WHERE created_by='$empid' AND status!='3' AND pdate='$pdate'
            ) t");
            if ($dup && mysqli_fetch_object($dup)->cnt > 0) { $validation_errors[] = "A DPR for date $pdate already exists."; }

            // 6. Last approved attendance month
            $curmonth     = date('m');
            $lastmonth    = date('m', strtotime('-1 month'));
            $current_year = ($curmonth == '01') ? date('Y') - 1 : date('Y');
            $att_chk = mysqli_query($con, "SELECT x.fyear,x.fmonth FROM hr_attendance_appr_details x,hr_attendance_monthly_details y WHERE y.pyear='$current_year' AND y.pmonth='$lastmonth' AND y.pyear=x.fyear AND y.pmonth=x.fmonth AND y.mstr_id='$empid' AND x.hamd_req_id=y.unique_id AND (x.hr_actn='0' OR x.hr_actn='1') AND (x.f_actn='0' OR x.f_actn='1') AND (x.m_actn='0' OR x.m_actn='1') ORDER BY x.id DESC LIMIT 1");
            if ($att_chk && mysqli_num_rows($att_chk) > 0) {
                $ar = mysqli_fetch_object($att_chk);
                $lm = new DateTime($ar->fyear . '-' . str_pad($ar->fmonth, 2, '0', STR_PAD_LEFT));
                $lm->modify('last day of this month');
                if ($selected_date <= $lm) { $validation_errors[] = "DPR Date must be after your last approved attendance month (" . $lm->format('Y-m-d') . ")."; }
            }
        }

        // 7. Reason (workdtls) required
        if (empty(trim(isset($_POST['workdtls']) ? $_POST['workdtls'] : ''))) { $validation_errors[] = "Please enter a Reason."; }

        if (!empty($validation_errors)) {
            echo '<script>document.addEventListener("DOMContentLoaded",function(){Swal.fire({icon:"error",title:"Validation Failed",html:"<ul style=\'text-align:left;\'>';
            foreach ($validation_errors as $e) { echo '<li>' . addslashes($e) . '</li>'; }
            echo '</ul>",confirmButtonColor:"#d33"});});</script>';
        } else {
            $workdtls  = mysqli_real_escape_string($con, $_POST['workdtls']);
            $created_on = date('Y-m-d H:i:s');
            $sql = mysqli_query($con, "INSERT INTO `main_dpr` (`pdate`,`workdtls`,`created_by`,`created_on`,`user_ip_address`) VALUES ('$pdate','$workdtls','$empid','$created_on','$ip')");
            $last_id = mysqli_insert_id($con);

            if ($sql) {
                $ftchmstrdata = mysqli_query($con, "SELECT y.id as empID FROM hr_employee_service_register x,mstr_emp y,hr_location z WHERE x.ref_id=0 AND x.emp_name=y.id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID FROM hr_employee_service_register x,mstr_emp y,hr_location z WHERE x.ref_id<>0 AND y.mstr_ref_id=x.ref_id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='office')");
                $get_data = [];
                while ($rows = mysqli_fetch_object($ftchmstrdata)) { $get_data[] = $rows->empID; }
                $frstapprvr = implode(",", $get_data);
                sendWfnotification($con, "New DPR Added By " . $_SESSION['ERP_SESS_FULLNAME'], $last_id, "CMC Add DPR", '', "", $frstapprvr, "maintenance/alldpr.php", $empid);
                echo '<script>location.href="alldpr.php"</script>';
            } else {
                echo '<script>document.addEventListener("DOMContentLoaded",function(){Swal.fire({icon:"error",title:"Error",text:"Daily Progress Report could not be submitted. Please try again.",confirmButtonColor:"#d33"});});</script>';
            }
        }

    } else {
        echo '<script>alert("Please Give the GPS/Internet off and Unplanned Stoppage Details First");location.href="adddpr.php?value=NO"</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add DPR : Suryam Group</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <link href="../css/timeline.css" rel="stylesheet">
    <link href="../css/startmin.css" rel="stylesheet">
    <link href="../css/morris.css" rel="stylesheet">
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../js/jquery.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- SweetAlert2 only (removed old sweetalert v1 conflict) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <link rel="shortcut icon" href="../images/favicon.png" />
    <script src="../js/clock.js" type="text/javascript"></script>

    <script>
    $(document).ready(function() {
        startclock();
        $("#prjproblems").click(function() {
            if ($(this).is(":checked")) { $("#prjproble").show(); }
            else { $("#prjproble").hide(); }
        });
    });
    </script>

<script>
function sum(selectedDate) {
    if (!selectedDate || selectedDate === '') return;
    $.ajax({
        url: "daily_travel.php",
        data: { s_d: selectedDate },
        type: 'POST',
        success: function(data) {
            var trimmed = $.trim(data);
            $("#vn2").html(trimmed !== '' ? trimmed : '');
        },
        error: function(xhr) {
            console.log("daily_travel.php error:", xhr.status, xhr.responseText);
        }
    });
}
</script>
    <!-- Cascade dropdowns -->
    <script>
    $(document).ready(function() {
        $("#project").change(function() {
            var project = $(this).val();
            if (project != "") {
                $.ajax({ url:"dpr_subprj.php", data:{s_id:project}, type:'POST',
                    success:function(r){ $("#sub_proj").html($.trim(r)); }
                });
            } else { $("#sub_proj").html("<option value=''>--SELECT SUB PROJECT--</option>"); }
        });
        $("#sub_proj").change(function() {
            var s = $(this).val(), p = $("#project").val();
            if (s != "") { $.ajax({ url:"state.php", data:{sub_proj:s,s_id:p}, type:'POST', success:function(r){ $("#sid").html($.trim(r)); } }); }
            else { $("#sid").html("<option value=''>Select A Sub Project First</option>"); }
        });
        $("#sid").change(function() {
            var st = $(this).val(), s = $("#sub_proj").val(), p = $("#project").val();
            if (st != "") { $.ajax({ url:"district.php", data:{sid:st,s_id:p,sub_proj:s}, type:'POST', success:function(r){ $("#did").html($.trim(r)); } }); }
            else { $("#did").html("<option value=''>Select A State First</option>"); }
        });
        $("#did").change(function() {
            var d = $(this).val(), s = $("#sub_proj").val(), p = $("#project").val();
            if (d != "") { $.ajax({ url:"block.php", data:{did:d,s_id:p,sub_proj:s}, type:'POST', success:function(r){ $("#bid").html($.trim(r)); } }); }
            else { $("#bid").html("<option value=''>Select A District First</option>"); }
        });
        $("#bid").change(function() {
            var b = $(this).val(), s = $("#sub_proj").val(), p = $("#project").val();
            if (b != "") { $.ajax({ url:"gp.php", data:{bid:b,s_id:p,sub_proj:s}, type:'POST', success:function(r){ $("#gid").html($.trim(r)); } }); }
            else { $("#gid").html("<option value=''>Select A Block First</option>"); }
        });
        $("#gid").change(function() {
            var g = $(this).val(), s = $("#sub_proj").val(), p = $("#project").val();
            if (g != "") { $.ajax({ url:"village.php", data:{gid:g,s_id:p,sub_proj:s}, type:'POST', success:function(r){ $("#vid").html($.trim(r)); } }); }
            else { $("#vid").html("<option value=''>Select A Gram Panchayat First</option>"); }
        });
    });
    </script>

    <!-- Dynamic add rows -->
    <script type="text/javascript">
    $(document).ready(function() {
        var maxfields = 15, wrapper = $(".addMaterial"), addbtn = $(".Add"), i = 1, z = 2;
        $(addbtn).click(function(e) {
            e.preventDefault();
            if (i < maxfields) {
                i++;
                $(wrapper).append(
                    '<div class="col-lg-12" id="append" style="margin-top:20px;">' +
                    '<div class="col-lg-4"><div class="form-group"><label>Select Project</label>' +
                    '<select name="project[]" id="project'+i+'" data-id="'+i+'" class="form-control project">' +
                    '<option value="">------ SELECT ------</option>' +
                    '<?php $efq=mysqli_query($con,"SELECT id,pname FROM prj_project WHERE status='1' AND ptype='EPC'"); while($getqry=mysqli_fetch_object($efq)){ echo "<option value=".$getqry->id.">".addslashes($getqry->pname)."</option>"; } ?>' +
                    '</select></div></div>' +
                    '<div class="col-lg-4"><div class="form-group"><label>Sub Project</label><select name="sub_proj[]" id="sub_proj'+i+'" data-id="'+i+'" class="form-control"><option value="">--No Data--</option></select></div></div>' +
                    '<div class="col-lg-3"><div class="form-group"><label>State</label><select name="sid[]" id="sid'+i+'" data-id="'+i+'" class="form-control"><option value="">--No Data--</option></select></div></div>' +
                    '<label>Action</label><br><button class="btn btn-danger remove_material">X</button>' +
                    '<div class="col-lg-3"><div class="form-group"><label>District</label><select name="did[]" id="did'+i+'" data-id="'+i+'" class="form-control"><option value="">--No Data--</option></select></div></div>' +
                    '<div class="col-lg-3"><div class="form-group"><label>Block</label><select name="bid[]" id="bid'+i+'" data-id="'+i+'" class="form-control"><option value="">--No Data--</option></select></div></div>' +
                    '<div class="col-lg-3"><div class="form-group"><label>Gram Panchayat</label><select name="gid[]" id="gid'+i+'" data-id="'+i+'" class="form-control"><option value="">--No Data--</option></select></div></div>' +
                    '<div class="col-lg-3"><div class="form-group"><label>Village</label><select name="vid[]" id="vid'+i+'" data-id="'+i+'" class="form-control"><option value="">--No Data--</option></select></div></div>' +
                    '<div class="col-lg-6"><div class="form-group"><label>Work Details</label><textarea class="form-control" name="workdtls[]" rows="3" style="resize:none;"></textarea></div></div>' +
                    '<div class="col-lg-3"><div class="form-group"><label>Before Work Photo</label><input type="file" name="bfrwrkpic[]" class="form-control"></div></div>' +
                    '<div class="col-lg-3"><div class="form-group"><label>After Work Photo</label><input type="file" name="aftrwrkpic[]" class="form-control"></div></div>' +
                    '<div class="col-lg-12" style="color:red;"><label>Having any problems (If Yes):</label><input type="checkbox" class="form-check-input" id="prjproblems'+i+'" data-id="'+i+'" name="prjproblems[]"></div>' +
                    '<div class="col-lg-12" id="prjproble'+i+'" style="display:none;"><div class="form-group"><textarea name="prjproblemss[]" rows="3" placeholder="Enter Problems" class="form-control"></textarea></div></div>' +
                    '</div>'
                );

                // Cascade for dynamic rows
                $("#project"+z).change(function() { var dId=$(this).attr("data-id"),p=$(this).val(); if(p){$.ajax({url:"dpr_subprj.php",data:{s_id:p},type:'POST',success:function(r){$("#sub_proj"+dId).html($.trim(r));}});} });
                $("#sub_proj"+z).change(function() { var dId=$(this).attr("data-id"),s=$(this).val(),p=$("#project"+dId).val(); if(s){$.ajax({url:"state.php",data:{sub_proj:s,s_id:p},type:'POST',success:function(r){$("#sid"+dId).html($.trim(r));}});} });
                $("#sid"+z).change(function() { var dId=$(this).attr("data-id"),st=$(this).val(),s=$("#sub_proj"+dId).val(),p=$("#project"+dId).val(); if(st){$.ajax({url:"district.php",data:{sid:st,s_id:p,sub_proj:s},type:'POST',success:function(r){$("#did"+dId).html($.trim(r));}});} });
                $("#did"+z).change(function() { var dId=$(this).attr("data-id"),d=$(this).val(),s=$("#sub_proj"+dId).val(),p=$("#project"+dId).val(); if(d){$.ajax({url:"block.php",data:{did:d,s_id:p,sub_proj:s},type:'POST',success:function(r){$("#bid"+dId).html($.trim(r));}});} });
                $("#bid"+z).change(function() { var dId=$(this).attr("data-id"),b=$(this).val(),s=$("#sub_proj"+dId).val(),p=$("#project"+dId).val(); if(b){$.ajax({url:"gp.php",data:{bid:b,s_id:p,sub_proj:s},type:'POST',success:function(r){$("#gid"+dId).html($.trim(r));}});} });
                $("#gid"+z).change(function() { var dId=$(this).attr("data-id"),g=$(this).val(),s=$("#sub_proj"+dId).val(),p=$("#project"+dId).val(); if(g){$.ajax({url:"village.php",data:{gid:g,s_id:p,sub_proj:s},type:'POST',success:function(r){$("#vid"+dId).html($.trim(r));}});} });
                $("#prjproblems"+z).click(function() { var c=$(this).attr("data-id"); if($(this).is(":checked")){$("#prjproble"+c).show();}else{$("#prjproble"+c).hide();} });
                z++;
            }
        });
        $(wrapper).on("click",".remove_material",function(e){ e.preventDefault(); $(this).parent('#append').remove(); i--; });
    });
    </script>

    <script type="text/javascript">
    $(document).ready(function() {
        $("#wsmt").hide();
        $("#vechilenameed").change(function() {
            var name = $(this).val();
            if (name != '1') {
                $.ajax({ url:"vechilereportdata.php", data:{s_id:name}, type:'POST',
                    success:function(data){ $("#used_details_data").html($.trim(data)); $("#wsmt").show(); }
                });
            } else { $("#used_details_data").html(''); $("#wsmt").hide(); }
        });
    });
    </script>
</head>
<body>
<div id="wrapper">
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../header.php'); ?>
        <?php require_once('../menu.php'); ?>
    </nav>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="page-header" style="font-weight:bolder;color:#7c8788;text-align:center;">ADD MAINTENANCE DPR</h3>
            </div>
        </div>
        <div class="row">
            <span style="float:right;">
                <a href="alldpr.php" class="btn btn-danger btn-xs" style="font-weight:bold;">Back</a>
            </span>
            <?php if (isset($msg)) { echo "<i style='color:#33D15B;'>" . $msg . "</i>"; } ?>
            <form name="form" id="form1" method="post" class="forms-sample" enctype="multipart/form-data">

            <?php
            $new = isset($_GET["value"]) ? $_GET["value"] : '';

            // ============================================================
            //  YES SECTION HTML
            // ============================================================
            if ($new == "YES"):
                $slid  = $_SESSION['ERP_SESS_ID'];
                $qry   = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");
                $res   = mysqli_fetch_object($qry);
                $m_ref = $res->mstr_ref_id;

                if ($m_ref == 0) {
                    $ftchmstrdata = mysqli_query($con, "SELECT x.id,x.fullname,y.id as srvcid,y.date_of_joining,y.total_ctc,y.org_nm,y.department_id,y.location_id,y.hierarchy_level,y.access_type,y.reporting_person,l.organisation,k.loc_type,z.dept_name FROM mstr_emp x,hr_employee_service_register y,hr_department z,hr_location k,prj_organisation l WHERE x.id=y.emp_name AND y.department_id=z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$slid'");
                } else {
                    $ftchmstrdata = mysqli_query($con, "SELECT x.id,x.fullname,y.id as srvcid,y.date_of_joining,y.total_ctc,y.org_nm,y.department_id,y.location_id,y.hierarchy_level,y.access_type,y.reporting_person,l.organisation,k.loc_type,z.dept_name FROM mstr_emp x,hr_employee_service_register y,hr_department z,hr_location k,prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id=z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'");
                }
                $afmstrdata    = mysqli_fetch_object($ftchmstrdata);
                $doj           = $afmstrdata->date_of_joining;
                $curmonth      = date('m');
                $lastmonth     = date('m', strtotime('-1 month'));
                $current_year  = ($curmonth == '01') ? date('Y') - 1 : date('Y');

                $ftchatdmonth   = mysqli_query($con, "SELECT x.id,x.fyear,x.fmonth,y.unique_id FROM hr_attendance_appr_details x,hr_attendance_monthly_details y WHERE y.pyear='$current_year' AND y.pmonth='$lastmonth' AND y.pyear=x.fyear AND y.pmonth=x.fmonth AND y.mstr_id='$_SESSION[ERP_SESS_ID]' AND x.hamd_req_id=y.unique_id AND (x.hr_actn='0' OR x.hr_actn='1') AND (x.f_actn='0' OR x.f_actn='1') AND (x.m_actn='0' OR x.m_actn='1') ORDER BY x.id DESC LIMIT 1");
                $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);

                if ($ftchatdmonthrw > 0 && $ftchatdmonthrs->id != null) {
                    $dtobj = new DateTime($ftchatdmonthrs->fyear . '-' . $ftchatdmonthrs->fmonth);
                    $dtobj->modify('last day of this month');
                    $ldt = $dtobj->format('Y-m-d');
                } else { $ldt = '2020-12-31'; }

                $att_date = []; $disable_date = []; $resultarr = [];
                $link_attendance = mysqli_query($con, "SELECT pdate FROM hr_attendance_mstr WHERE mstr_emp_id='$_SESSION[ERP_SESS_ID]' AND loc_type='office'");
                while ($r = mysqli_fetch_object($link_attendance)) { $att_date[] = $r->pdate; }

                $sql_disble_date = mysqli_query($con, "SELECT pdate FROM main_dpr WHERE created_by='$_SESSION[ERP_SESS_ID]' AND status!='3' GROUP BY pdate UNION SELECT dpr_date as pdate FROM coll_dpr WHERE created_by='$_SESSION[ERP_SESS_ID]' AND status!='3' GROUP BY dpr_date UNION SELECT dpr_date as pdate FROM prj_dpr WHERE created_by='$_SESSION[ERP_SESS_ID]' AND status!='3' AND status!='5' GROUP BY dpr_date UNION SELECT pdate FROM special_case_dpr WHERE created_by='$_SESSION[ERP_SESS_ID]' AND status!='3' GROUP BY pdate UNION SELECT rdate FROM resco_dpr WHERE adminId='$_SESSION[ERP_SESS_ID]' AND status!='3' GROUP BY rdate UNION SELECT pdate FROM additional_dpr WHERE created_by='$_SESSION[ERP_SESS_ID]' AND status!='3' GROUP BY pdate ORDER BY pdate");

                $allowed_ids     = ['554'];
                $is_allowed_user = in_array($_SESSION['ERP_SESS_ID'], $allowed_ids);
                while ($r = mysqli_fetch_object($sql_disble_date)) { $disable_date[] = $r->pdate; }
                $resultarr = array_merge($att_date, $disable_date);
            ?>

            <!-- YES: Unified datetimepicker script -->
            <script>
            $(document).ready(function(){
                var disabledDates   = <?php echo json_encode($resultarr); ?>;
                var doj             = <?php echo ($doj != '0000-00-00' && !empty($doj)) ? '"'.$doj.'"' : 'null'; ?>;
                var isAllowedUser   = <?php echo $is_allowed_user ? 'true' : 'false'; ?>;
                var lastApprovedDate = new Date('<?php echo $ldt; ?>');

                var minDate1 = doj !== null ? new Date(doj) : new Date('2020-01-01');
                minDate1.setDate(minDate1.getDate() - 1);

                var minDate;
                if (isAllowedUser) {
                    minDate = new Date(Math.max(minDate1, lastApprovedDate));
                } else {
                    var minDate2 = new Date(); minDate2.setDate(minDate2.getDate() - 5);
                    minDate = new Date(Math.max(minDate1, minDate2, lastApprovedDate));
                }

                $('.date1').datetimepicker({
                    format:'YYYY-MM-DD', disabledDates:disabledDates,
                    minDate:minDate, maxDate:new Date(), useCurrent:false
                });
                $('.date1 input').on('keydown', function(e){ e.preventDefault(); this.blur(); return false; });

                // Validate on date pick
                $('.date1').on('dp.change', function(e) {
                    if (!e.date) return;
                    var sd = e.date.format('YYYY-MM-DD');
                    sum(sd);

                    if (disabledDates.indexOf(sd) !== -1) {
                        Swal.fire({icon:'error',title:'Invalid Date',text:'This date is already used or not available.',confirmButtonColor:'#d33'});
                        $('#datepicker').val(''); return false;
                    }
                    if (!isAllowedUser) {
                        var fda = new Date(); fda.setDate(fda.getDate()-5); fda.setHours(0,0,0,0);
                        if (new Date(sd) < fda) {
                            Swal.fire({icon:'error',title:'Invalid Date',text:'Cannot select a date older than 5 days.',confirmButtonColor:'#d33'});
                            $('#datepicker').val(''); return false;
                        }
                    }
                    if (doj !== null) {
                        var dojD = new Date(doj); dojD.setHours(0,0,0,0);
                        if (new Date(sd) < dojD) {
                            Swal.fire({icon:'error',title:'Invalid Date',text:'Cannot select a date before your joining date.',confirmButtonColor:'#d33'});
                            $('#datepicker').val(''); return false;
                        }
                    }
                    var la = new Date(lastApprovedDate); la.setHours(0,0,0,0);
                    if (new Date(sd) <= la) {
                        Swal.fire({icon:'error',title:'Invalid Date',text:'Attendance for this period not yet approved.',confirmButtonColor:'#d33'});
                        $('#datepicker').val(''); return false;
                    }
                });
            });
            </script>

            <?php
                // PHP blocking conditions for YES
                $today      = date('Y-m-d');
                $twoDaysAgo = date('Y-m-d', strtotime('-2 days'));
                $mrn_block       = mysqli_query($con, "SELECT id,arrival_dte FROM prj_mrn WHERE status='1' AND rspnb_prsn_id='$_SESSION[ERP_SESS_ID]' AND ((mrn_status='0' AND arrival_dte<'$twoDaysAgo') OR mrn_status='1')");
                $mrn_block_count = mysqli_num_rows($mrn_block);
                $get_data_total  = mysqli_query($con, "SELECT * FROM mstr_au_hi_pfr WHERE responsible_person='$_SESSION[ERP_SESS_ID]' AND status='0' AND req_Due_dt<=CURDATE() ORDER BY req_Due_dt ASC");
                $get_data_count  = mysqli_num_rows($get_data_total);

                if ($doj == '0000-00-00' || empty($doj)):
            ?>
                <div class="col-lg-12">
                    <div class="bg-danger border form-group mb-0 mt-1 p-1">
                        <h5><p class="fw-bolder text-danger"><i>You don't Have Joining Date in ERP, Please contact with HR</i></p></h5>
                        <input type="hidden" id="datepicker" name="pdate" class="form-control">
                    </div>
                </div>
            <?php elseif ($mrn_block_count == 0 && $get_data_count == 0): ?>
                <div class="container-fluid"><div class="row">
                    <div class="col-lg-3 alert-success p-3" style="background-color:#cce2e7;">
                        <div class="form-group">
                            <label>DPR Date:</label>
                            <div class='input-group date1'>
                                <input type="text" id="datepicker" name="pdate" class="form-control" required autocomplete="off" placeholder="DPR Date">
                                <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                            </div>
                        </div>
                    </div>
                </div></div>
            <?php elseif ($mrn_block_count > 0):
                $mrndate = mysqli_fetch_object($mrn_block);
            ?>
                <div class="col-lg-12"><div class="bg-danger border form-group mb-0 mt-1 p-1">
                    <h5><p class="fw-bolder text-danger"><i>You have not submitted the MRN, pending since <?php echo htmlspecialchars($mrndate->arrival_dte); ?>. Provide all pending MRNs to submit your DPR.</i></p></h5>
                    <input type="hidden" id="datepicker" name="pdate" class="form-control">
                </div></div>
            <?php elseif ($get_data_count > 0): ?>
                <div class="bg-danger border form-group mb-2 mt-1 p-3" style="border-radius:5px;">
                    <div class="bg-danger border form-group mb-0 mt-1 p-3">
                        <h4><p class="fw-bolder text-danger mb-3"><i>Your DPR DATE is Blocked.</i></p></h4>
                        <h5><p class="fw-bolder text-danger mb-3"><i>Please complete all pending items listed below before submitting your DPR:</i></p></h5>
                        <div class="table-responsive" <?php if($get_data_count>10): ?>style="max-height:500px;overflow-y:auto;"<?php endif; ?>>
                            <table class="table table-bordered table-hover bg-white">
                                <thead class="thead-dark">
                                    <tr><th>Sl No</th><th>Request Type</th><th>Request No</th><th>Created Date</th><th>Due Date</th><th>Action</th></tr>
                                </thead>
                                <tbody>
                                <?php
                                mysqli_data_seek($get_data_total,0); $serial_no=1;
                                while ($data_dtls = mysqli_fetch_object($get_data_total)):
                                    $rt  = $data_dtls->request_type;
                                    $rno = $data_dtls->request_No;
                                    $link = '../audit/manage_audit/all_audit_list.php?lo_type=my_reply_pending';
                                    if ($rt=='PFR')    { $link = '../finance/pfr/mypfrreport.php'; }
                                    if ($rt=='HITOMI') { $link = '../hitomi/pending_assigned_tome.php'; }
                                    if ($rt=='CMC Complaint') { $link = 'manage_complaints/sitereport/add_sitereport.php'; }
                                ?>
                                <tr>
                                    <td><?php echo $serial_no++; ?></td>
                                    <td><span class="badge badge-warning"><?php echo htmlspecialchars($rt); ?></span></td>
                                    <td><?php echo htmlspecialchars($rno); ?></td>
                                    <td><?php echo date('d-M-Y',strtotime($data_dtls->req_Created_dt)); ?></td>
                                    <td><span class="text-danger fw-bold"><?php echo date('d-M-Y',strtotime($data_dtls->req_Due_dt)); ?></span></td>
                                    <td><a href="<?php echo htmlspecialchars($link); ?>" target="_blank" class="btn btn-sm" style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:white;padding:8px 20px;border-radius:25px;"><i class="fa fa-arrow-circle-right"></i> View Details</a></td>
                                </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="datepicker" name="pdate" class="form-control">
            <?php endif; ?>

            <!-- YES: Site Details -->
            <div class="col-lg-12" style="border:3px double #22c12e;border-radius:15px 30px;">
                <div class="panel-heading"><h4><i><b>Site Details</b></i></h4></div>
                <div class="addMaterial">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Project <span>*</span></label>
                                <select name="project[]" id="project" class="form-control select2">
                                    <option value=''>--SELECT PROJECT--</option>
                                    <?php $efq=mysqli_query($con,"SELECT id,pname FROM prj_project WHERE status='1' AND ptype='EPC'"); while($egq=mysqli_fetch_object($efq)){ echo '<option value="'.htmlspecialchars($egq->id).'">'.htmlspecialchars($egq->pname).'</option>'; } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Sub Project</label>
                                <select name="sub_proj[]" id="sub_proj" class="form-control select2"><option value="">--No Data--</option></select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>State</label>
                                <select name="sid[]" id="sid" class="form-control select2"><option value="">--No Data--</option></select>
                            </div>
                        </div>
                        <div class="col-lg-1">
                            <div class="form-group"><label>Add</label>
                                <div><a href="javascript:void(0)" class="btn btn-primary Add">+</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3"><div class="form-group"><label>District</label><select name="did[]" id="did" class="form-control select2"><option value="">--No Data--</option></select></div></div>
                        <div class="col-lg-3"><div class="form-group"><label>Block</label><select name="bid[]" id="bid" class="form-control select2"><option value="">--No Data--</option></select></div></div>
                        <div class="col-lg-3"><div class="form-group"><label>Gram Panchayat</label><select name="gid[]" id="gid" class="form-control select2"><option value="">--No Data--</option></select></div></div>
                        <div class="col-lg-3"><div class="form-group"><label>Village</label><select name="vid[]" id="vid" class="form-control select2"><option value="">--No Data--</option></select></div></div>
                    </div>
                    <div class="col-lg-6"><div class="form-group"><label>Work Details</label><textarea class="form-control" name="workdtls[]" id="workdtls" rows="3" autocomplete="off" placeholder="Mention the work details in brief" style="resize:none;"></textarea></div></div>
                    <div class="col-lg-3"><div class="form-group"><label>Before Work Photo</label><input type="file" name="bfrwrkpic[]" id="bfrwrkpic" class="form-control"></div></div>
                    <div class="col-lg-3"><div class="form-group"><label>After Work Photo</label><input type="file" name="aftrwrkpic[]" id="aftrwrkpic" class="form-control"></div></div>
                    <div class="col-lg-12" style="color:red;">
                        <label>Having any payment related issue or material issue or any other problems (If Yes):</label>
                        <input type="checkbox" class="form-check-input" id="prjproblems" name="prjproblems">
                    </div>
                    <div class="col-lg-12" id="prjproble" style="display:none;">
                        <div class="form-group"><textarea name="prjproblemss[]" rows="3" id="prjproblemss" placeholder="Enter Problems" class="form-control"></textarea></div>
                    </div>
                </div>

                <!-- Asset Performance -->
                <div class="row"><div class="col-lg-12">
                    <legend><h5><b style="color:#752c2c;">Asset Performance:</b></h5></legend>
                    <fieldset>
                    <?php
                    $user_id = $_SESSION['ERP_SESS_ID'];
                    $qasset  = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,y.description as ydesc,z.*,w.km_reading FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z,aset_km_reading w WHERE x.assaign_to='$user_id' AND x.status='1' AND x.asset_no=y.auto_serial AND y.item_name=z.id AND x.id=w.asset_no_id AND z.sub_type='6' ORDER BY x.id");
                    if (mysqli_num_rows($qasset) > 0):
                    ?>
                    <div class="row"><div class="col-lg-4"><div class="form-group">
                        <label>Vehicle Name:</label>
                        <select name="vechilenameed" id="vechilenameed" class="form-control">
                            <option value="1">--SELECT--</option>
                            <?php
                            $abs = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,y.description as ydesc,z.*,w.km_reading FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z,aset_km_reading w WHERE x.assaign_to='$user_id' AND x.status='1' AND x.asset_no=y.auto_serial AND y.item_name=z.id AND x.id=w.asset_no_id AND z.sub_type='6' GROUP BY x.id ORDER BY x.id");
                            while ($ftab = mysqli_fetch_object($abs)) {
                                $q1 = mysqli_query($con,"SELECT * FROM aset_stock_assaignment WHERE asset_no='".$ftab->auto_serial."' ORDER BY id DESC LIMIT 1");
                                while ($fid = mysqli_fetch_object($q1)) {
                                    if ($user_id == $fid->assaign_to) { echo "<option value='".$ftab->auto_serial."'>".htmlspecialchars($ftab->ydesc)."</option>"; }
                                }
                            }
                            ?>
                        </select>
                    </div></div></div>
                    <div id="used_details_data"></div>
                    <?php else: ?>
                        <i style="color:#D71313;">NO VEHICLE ALLOTTED</i>
                    <?php endif; ?>
                    </fieldset>
                </div></div>
            </div>
            <div id="vn2" class="col-lg-12" style="margin-top:15px;"></div>
 
            <?php
            endif; // end YES HTML

            // ============================================================
            //  NO SECTION HTML
            // ============================================================
            if ($new == "NO"):
                $slid  = $_SESSION['ERP_SESS_ID'];
                $qry   = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");
                $res   = mysqli_fetch_object($qry);
                $m_ref = $res->mstr_ref_id;

                if ($m_ref == 0) {
                    $ftchmstrdata = mysqli_query($con, "SELECT x.id,x.fullname,y.id as srvcid,y.date_of_joining,y.total_ctc,y.org_nm,y.department_id,y.location_id,y.hierarchy_level,y.access_type,y.reporting_person,l.organisation,k.loc_type,z.dept_name FROM mstr_emp x,hr_employee_service_register y,hr_department z,hr_location k,prj_organisation l WHERE x.id=y.emp_name AND y.department_id=z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$slid'");
                } else {
                    $ftchmstrdata = mysqli_query($con, "SELECT x.id,x.fullname,y.id as srvcid,y.date_of_joining,y.total_ctc,y.org_nm,y.department_id,y.location_id,y.hierarchy_level,y.access_type,y.reporting_person,l.organisation,k.loc_type,z.dept_name FROM mstr_emp x,hr_employee_service_register y,hr_department z,hr_location k,prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id=z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'");
                }
                $afmstrdata    = mysqli_fetch_object($ftchmstrdata);
                $doj           = $afmstrdata->date_of_joining;
                $curmonth      = date('m');
                $lastmonth     = date('m', strtotime('-1 month'));
                $current_year  = ($curmonth == '01') ? date('Y') - 1 : date('Y');

                $ftchatdmonth   = mysqli_query($con, "SELECT x.id,x.fyear,x.fmonth,y.unique_id FROM hr_attendance_appr_details x,hr_attendance_monthly_details y WHERE y.pyear='$current_year' AND y.pmonth='$lastmonth' AND y.pyear=x.fyear AND y.pmonth=x.fmonth AND y.mstr_id='$_SESSION[ERP_SESS_ID]' AND x.hamd_req_id=y.unique_id AND (x.hr_actn='0' OR x.hr_actn='1') AND (x.f_actn='0' OR x.f_actn='1') AND (x.m_actn='0' OR x.m_actn='1') ORDER BY x.id DESC LIMIT 1");
                $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);

                if ($ftchatdmonthrw > 0 && $ftchatdmonthrs->id != null) {
                    $dtobj = new DateTime($ftchatdmonthrs->fyear . '-' . $ftchatdmonthrs->fmonth);
                    $dtobj->modify('last day of this month');
                    $ldt = $dtobj->format('Y-m-d');
                } else { $ldt = '2020-12-31'; }

                $att_date = []; $disable_date = []; $resultarr = [];
                $link_attendance = mysqli_query($con, "SELECT pdate FROM hr_attendance_mstr WHERE mstr_emp_id='$_SESSION[ERP_SESS_ID]' AND loc_type='office'");
                while ($r = mysqli_fetch_object($link_attendance)) { $att_date[] = $r->pdate; }

                $sql_disble_date = mysqli_query($con, "SELECT pdate FROM main_dpr WHERE created_by='$_SESSION[ERP_SESS_ID]' AND status!='3' GROUP BY pdate UNION SELECT dpr_date as pdate FROM coll_dpr WHERE created_by='$_SESSION[ERP_SESS_ID]' AND status!='3' GROUP BY dpr_date UNION SELECT dpr_date as pdate FROM prj_dpr WHERE created_by='$_SESSION[ERP_SESS_ID]' AND status!='3' AND status!='5' GROUP BY dpr_date UNION SELECT pdate FROM special_case_dpr WHERE created_by='$_SESSION[ERP_SESS_ID]' AND status!='3' GROUP BY pdate UNION SELECT rdate FROM resco_dpr WHERE adminId='$_SESSION[ERP_SESS_ID]' AND status!='3' GROUP BY rdate UNION SELECT pdate FROM additional_dpr WHERE created_by='$_SESSION[ERP_SESS_ID]' AND status!='3' GROUP BY pdate ORDER BY pdate");

                $allowed_ids     = ['554'];
                $is_allowed_user = in_array($_SESSION['ERP_SESS_ID'], $allowed_ids);
                while ($r = mysqli_fetch_object($sql_disble_date)) { $disable_date[] = $r->pdate; }
                $resultarr = array_merge($att_date, $disable_date);
            ?>

            <!-- NO: Unified datetimepicker script (uses date2 class to avoid conflict with YES) -->
            <script>
            $(document).ready(function(){
                var disabledDatesNo   = <?php echo json_encode($resultarr); ?>;
                var dojNo             = <?php echo ($doj != '0000-00-00' && !empty($doj)) ? '"'.$doj.'"' : 'null'; ?>;
                var isAllowedUserNo   = <?php echo $is_allowed_user ? 'true' : 'false'; ?>;
                var lastApprovedDateNo = new Date('<?php echo $ldt; ?>');

                var minDate1No = dojNo !== null ? new Date(dojNo) : new Date('2020-01-01');
                minDate1No.setDate(minDate1No.getDate() - 1);

                var minDateNo;
                if (isAllowedUserNo) {
                    minDateNo = new Date(Math.max(minDate1No, lastApprovedDateNo));
                } else {
                    var minDate2No = new Date(); minDate2No.setDate(minDate2No.getDate() - 5);
                    minDateNo = new Date(Math.max(minDate1No, minDate2No, lastApprovedDateNo));
                }

                $('.date2').datetimepicker({
                    format:'YYYY-MM-DD', disabledDates:disabledDatesNo,
                    minDate:minDateNo, maxDate:new Date(), useCurrent:false
                });
                $('.date2 input').on('keydown', function(e){ e.preventDefault(); this.blur(); return false; });

                $('.date2').on('dp.change', function(e) {
                    if (!e.date) return;
                    var sd = e.date.format('YYYY-MM-DD');
                    sum(sd);

                    if (disabledDatesNo.indexOf(sd) !== -1) {
                        Swal.fire({icon:'error',title:'Invalid Date',text:'This date is already used or not available.',confirmButtonColor:'#d33'});
                        $('#datepicker_no').val(''); return false;
                    }
                    if (!isAllowedUserNo) {
                        var fda = new Date(); fda.setDate(fda.getDate()-5); fda.setHours(0,0,0,0);
                        if (new Date(sd) < fda) {
                            Swal.fire({icon:'error',title:'Invalid Date',text:'Cannot select a date older than 5 days.',confirmButtonColor:'#d33'});
                            $('#datepicker_no').val(''); return false;
                        }
                    }
                    if (dojNo !== null) {
                        var dojD = new Date(dojNo); dojD.setHours(0,0,0,0);
                        if (new Date(sd) < dojD) {
                            Swal.fire({icon:'error',title:'Invalid Date',text:'Cannot select a date before your joining date.',confirmButtonColor:'#d33'});
                            $('#datepicker_no').val(''); return false;
                        }
                    }
                    var la = new Date(lastApprovedDateNo); la.setHours(0,0,0,0);
                    if (new Date(sd) <= la) {
                        Swal.fire({icon:'error',title:'Invalid Date',text:'Attendance for this period not yet approved.',confirmButtonColor:'#d33'});
                        $('#datepicker_no').val(''); return false;
                    }
                });
            });
            </script>

            <div class="col-lg-12" style="border:3px double darkgrey;padding:10px;border-radius:15px 30px;">
            <?php
                $today      = date('Y-m-d');
                $twoDaysAgo = date('Y-m-d', strtotime('-2 days'));
                $mrn_block       = mysqli_query($con, "SELECT id,arrival_dte FROM prj_mrn WHERE status='1' AND rspnb_prsn_id='$_SESSION[ERP_SESS_ID]' AND ((mrn_status='0' AND arrival_dte<'$twoDaysAgo') OR mrn_status='1')");
                $mrn_block_count = mysqli_num_rows($mrn_block);
                $get_data_total  = mysqli_query($con, "SELECT * FROM mstr_au_hi_pfr WHERE responsible_person='$_SESSION[ERP_SESS_ID]' AND status='0' AND req_Due_dt<=CURDATE() ORDER BY req_Due_dt ASC");
                $get_data_count  = mysqli_num_rows($get_data_total);

                if ($doj == '0000-00-00' || empty($doj)):
            ?>
                <div class="col-lg-12"><div class="bg-danger border form-group mb-0 mt-1 p-1">
                    <h5><p class="fw-bolder text-danger"><i>You don't Have Joining Date in ERP, Please contact with HR</i></p></h5>
                    <input type="hidden" id="datepicker_no" name="pdate" class="form-control">
                </div></div>
            <?php elseif ($mrn_block_count == 0 && $get_data_count == 0): ?>
                <div class="container"><div class="row">
                    <div class="col-lg-4 alert-success p-3">
                        <div class="form-group">
                            <label>DPR Date:</label>
                            <div class='input-group date2'>
                                <input type="text" id="datepicker_no" name="pdate" class="form-control" autocomplete="off" placeholder="Enter Date">
                                <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                            </div>
                        </div>
                    </div>
                </div></div>
        
            <?php elseif ($mrn_block_count > 0):
                $mrndate = mysqli_fetch_object($mrn_block);
            ?>
                <div class="col-lg-12"><div class="bg-danger border form-group mb-0 mt-1 p-1">
                    <h5><p class="fw-bolder text-danger"><i>You have not submitted the MRN, pending since <?php echo htmlspecialchars($mrndate->arrival_dte); ?>. Provide all pending MRNs to submit your DPR.</i></p></h5>
                    <input type="hidden" id="datepicker_no" name="pdate" class="form-control">
                </div></div>
            <?php elseif ($get_data_count > 0): ?>
                <div class="bg-danger border form-group mb-2 mt-1 p-3" style="border-radius:5px;">
                    <div class="bg-danger border form-group mb-0 mt-1 p-3">
                        <h4><p class="fw-bolder text-danger mb-3"><i>Your DPR DATE is Blocked.</i></p></h4>
                        <h5><p class="fw-bolder text-danger mb-3"><i>Please complete all pending items listed below before submitting your DPR:</i></p></h5>
                        <div class="table-responsive" <?php if($get_data_count>10): ?>style="max-height:500px;overflow-y:auto;"<?php endif; ?>>
                            <table class="table table-bordered table-hover bg-white">
                                <thead class="thead-dark">
                                    <tr><th>Sl No</th><th>Request Type</th><th>Request No</th><th>Created Date</th><th>Due Date</th><th>Action</th></tr>
                                </thead>
                                <tbody>
                                <?php
                                mysqli_data_seek($get_data_total,0); $serial_no=1;
                                while ($data_dtls = mysqli_fetch_object($get_data_total)):
                                    $rt  = $data_dtls->request_type;
                                    $rno = $data_dtls->request_No;
                                    $link = '../audit/manage_audit/all_audit_list.php?lo_type=my_reply_pending';
                                    if ($rt=='PFR')    { $link = '../finance/pfr/mypfrreport.php'; }
                                    if ($rt=='HITOMI') { $link = '../hitomi/pending_assigned_tome.php'; }
                                    if ($rt=='CMC Complaint') { $link = 'manage_complaints/sitereport/add_sitereport.php'; }
                                ?>
                                <tr>
                                    <td><?php echo $serial_no++; ?></td>
                                    <td><span class="badge badge-warning"><?php echo htmlspecialchars($rt); ?></span></td>
                                    <td><?php echo htmlspecialchars($rno); ?></td>
                                    <td><?php echo date('d-M-Y',strtotime($data_dtls->req_Created_dt)); ?></td>
                                    <td><span class="text-danger fw-bold"><?php echo date('d-M-Y',strtotime($data_dtls->req_Due_dt)); ?></span></td>
                                    <td><a href="<?php echo htmlspecialchars($link); ?>" target="_blank" class="btn btn-sm" style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:white;padding:8px 20px;border-radius:25px;"><i class="fa fa-arrow-circle-right"></i> View Details</a></td>
                                </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="datepicker_no" name="pdate" class="form-control">
            <?php endif; ?>

                <!-- NO: Reason field -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="reason">Enter Reason <span style="color:red;">*</span></label>
                            <textarea name="workdtls" id="reason" placeholder="Enter Reason" class="form-control" style="width:500px;"></textarea>
                        </div>
                    </div>
                </div>
            </div>
       <div id="vn2" class="col-lg-12" style="margin-top:15px;"></div>
            <?php endif; // end NO HTML ?>
                <div class="col-lg-12">
                    <input type="submit" name="usrsbmt" id="usrsbmt" value="ADD" class="btn btn-success mr-2" style="float:right;">
                </div>
            </form>
        </div>
        <p style="padding-top:20px;">&nbsp;</p>
    </div>
    <?php require_once('../footer.php'); ?>
</div>

<script src="../js/metisMenu.min.js"></script>
<script src="../js/startmin.js"></script>
<script>$(document).ready(function(){ $('.select2').select2(); });</script>

<script>
function validateImageType(filename) {
    var allowedExtensions = ['jpg','jpeg','png'];
    return allowedExtensions.indexOf(filename.split('.').pop().toLowerCase()) !== -1;
}
</script>

<!-- ============================================================
     CLIENT-SIDE FORM VALIDATION - YES and NO handled separately
     ============================================================ -->
<script>
$(document).ready(function(){
    var pageMode = '<?php echo htmlspecialchars(isset($_GET["value"]) ? $_GET["value"] : ''); ?>';

    $("#usrsbmt").click(function(e){

        // ---- YES section validation ----
        if (pageMode === 'YES') {
            var date       = $("#datepicker").val();
            var project    = $("#project").val();
            var sub_proj   = $("#sub_proj").val();
            var sid        = $("#sid").val();
            var did        = $("#did").val();
            var bid        = $("#bid").val();
            var gid        = $("#gid").val();
            var vid        = $("#vid").val();
            var workdtls   = $("#workdtls").val();
            var bfrwrkpic  = $("#bfrwrkpic").val();
            var aftrwrkpic = $("#aftrwrkpic").val();

            if (date === '') {
                Swal.fire({icon:'error',title:'Validation Error',text:'Please select a DPR Date.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
            if (!/^\d{4}-\d{2}-\d{2}$/.test(date)) {
                Swal.fire({icon:'error',title:'Invalid Date',text:'Please select a valid date.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
            if (project === '') {
                Swal.fire({icon:'error',title:'Validation Error',text:'Please select a Project.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
            if (sub_proj === '') {
                Swal.fire({icon:'error',title:'Validation Error',text:'Please select a Sub Project.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
            if (sid === '') {
                Swal.fire({icon:'error',title:'Validation Error',text:'Please select a State.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
            if (did === '') {
                Swal.fire({icon:'error',title:'Validation Error',text:'Please select a District.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
            if (bid === '') {
                Swal.fire({icon:'error',title:'Validation Error',text:'Please select a Block.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
            if (gid === '') {
                Swal.fire({icon:'error',title:'Validation Error',text:'Please select a Gram Panchayat.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
            if (vid === '') {
                Swal.fire({icon:'error',title:'Validation Error',text:'Please select a Village.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
            if (workdtls === '') {
                Swal.fire({icon:'error',title:'Validation Error',text:'Please provide the Work Details.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
            if (bfrwrkpic === '') {
                Swal.fire({icon:'error',title:'Validation Error',text:'Please upload a Before Work Photo.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
            if (!validateImageType(bfrwrkpic)) {
                Swal.fire({icon:'error',title:'Invalid File',text:'Only JPG or PNG allowed for Before Work Photo.',confirmButtonColor:'#d33'});
                $('#bfrwrkpic').val(''); e.preventDefault(); return false;
            }
            if (aftrwrkpic === '') {
                Swal.fire({icon:'error',title:'Validation Error',text:'Please upload an After Work Photo.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
            if (!validateImageType(aftrwrkpic)) {
                Swal.fire({icon:'error',title:'Invalid File',text:'Only JPG or PNG allowed for After Work Photo.',confirmButtonColor:'#d33'});
                $('#aftrwrkpic').val(''); e.preventDefault(); return false;
            }
            if ($('#vechilenameed').length && $('#vechilenameed').val() == '1') {
                Swal.fire({icon:'error',title:'Validation Error',text:'Please select and provide the vehicle details.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
        }

        // ---- NO section validation ----
        if (pageMode === 'NO') {
            var dateNo = $("#datepicker_no").val();
            var reason = $("#reason").val();

            if (dateNo === '') {
                Swal.fire({icon:'error',title:'Validation Error',text:'Please select a DPR Date.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
            if (!/^\d{4}-\d{2}-\d{2}$/.test(dateNo)) {
                Swal.fire({icon:'error',title:'Invalid Date',text:'Please select a valid date.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
            if (reason === '') {
                Swal.fire({icon:'error',title:'Validation Error',text:'Please enter a Reason.',confirmButtonColor:'#d33'});
                e.preventDefault(); return false;
            }
        }

        return true;
    });
});
</script>

</body>
</html>
