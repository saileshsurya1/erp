<?php
require_once "../auth.php";
require_once "../config.php";
include_once('../workflownotif.php');  // Workflow Notification 
include_once('../approvalmatrixfunction.php'); /// dynamic approval
require_once "../new_header.php"; ?>
<?php error_reporting(0); ?>

<?php
$id = isset($_GET["id"]) ? $_GET["id"] : "";
$history = "-1"; // Variable set for History back to just 1 recent page.
if (isset($_POST['usrsbmt'])) // Add query
{
  if ($_SESSION['ChkGPS'] == 0 && $_SESSION['ChkInter'] == 0 && $_SESSION['ChkStop'] == 0) {
    function compressAndMoveImage($sourcePath, $destinationPath)
    {
      $info = getimagesize($sourcePath);

      if (isset($info['mime'])) {
        $img = null;

        if ($info['mime'] == "image/jpeg") {
          $img = imagecreatefromjpeg($sourcePath);
        } elseif ($info['mime'] == "image/png") {
          $img = imagecreatefrompng($sourcePath);
        }
        if (isset($img)) {
          imagejpeg($img, $destinationPath, 20);

          // Move the compressed image to the destination folder
          return true;
        }
      }
    }
    $menulink_url = 'DPR_special_case/approval_dpr.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
     $empid = $_SESSION['ERP_SESS_ID'];
    // $prsnid = $_SESSION['ERP_SESS_ID']; //- session id 
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
   $deptid = getdeptid($con, $empid); //- department id
    $ip = $_SERVER['REMOTE_ADDR'];
    $pdate = $_POST['pdate'];
    $uniquecd = date("YmdHmis");
    $prjproblemss = mysqli_real_escape_string($con, $_POST['prjproblemss']);
    $workdtls = mysqli_real_escape_string($con, $_POST['workdtls']);
    $comment = $_POST['comments'];
   
    $created_on = date('Y-m-d H:i:s');
    try {
      if ($_FILES['bfrwrkpic']['name'] != '') {
        $bflnm = pathinfo($_FILES['bfrwrkpic']['name'], PATHINFO_FILENAME);
        $bextn = pathinfo($_FILES['bfrwrkpic']['name'], PATHINFO_EXTENSION);
        $bdocs = $_FILES['bfrwrkpic']['name'];
        $newFileName = $uniquecd . '.' . $bdocs;
        $output_path = 'images/dpr/' . $newFileName;
        // Process and compress the "before work" image
        $compressedBeforeWorkImage = compressAndMoveImage($_FILES["bfrwrkpic"]["tmp_name"], $output_path);
      }

      // Additional code for handling other image uploads and database insertions...

    } catch (Exception $e) {
      echo "Error: " . $e->getMessage();
      // You may want to redirect the user, display an error message, or handle it accordingly.
    }

    try {
      if ($_FILES['aftrwrkpic']['name'] != '') {
        $aflnm = pathinfo($_FILES['aftrwrkpic']['name'], PATHINFO_FILENAME);
        $aextn = pathinfo($_FILES['aftrwrkpic']['name'], PATHINFO_EXTENSION);
        $adocs = $_FILES['aftrwrkpic']['name'];
        $newFileNamess = $uniquecd . '.' . $adocs;
        $output_path = 'images/dpr/' . $newFileNamess;

        // Process and compress the "after work" image
        $compressedAfterWorkImage = compressAndMoveImage($_FILES["aftrwrkpic"]["tmp_name"], $output_path);
      }

      // Additional code for handling other image uploads and database insertions...

    } catch (Exception $e) {
      echo "Error: " . $e->getMessage();
      // You may want to redirect the user, display an error message, or handle it accordingly.
    }
    $asset_no = $_POST['asset_no'];
    $asset_name = $_POST['vechilename'];
    $vechileno = $_POST['vechileno'];
    $project_site = $_POST['projectst'];
    $date = $_POST['date'];
    $preading = $_POST['pr_reading'];
    $reading = $_POST['reading'];
    $asset_id = $_POST['asset_id'];
   
    //$updated_by = $_SESSION['ERP_SESS_ID'];
    $created_time = date('Y-m-d H:i:s');
    $message_his = "Special Case DPR Added Successfully";
    $remark = 'Request Raised';
    $approve_status = '0';
    $apprv_stage = '0';
    try {
      if ($_FILES['today_image']['name'] != '') {
        $bflnm = pathinfo($_FILES['today_image']['name'], PATHINFO_FILENAME);
        $bextn = pathinfo($_FILES['today_image']['name'], PATHINFO_EXTENSION);
        $bdocsss = $_FILES['today_image']['name'];
        $newFileNamesst = $uniquecd . '.' . $bdocsss;
        $output_path = 'images/dpraset/' . $newFileNamesst;
        // Process and compress the "before work" image
        $compressedBeforeWorkImage = compressAndMoveImage($_FILES["today_image"]["tmp_name"], $output_path);
      }

      // Additional code for handling other image uploads and database insertions...

    } catch (Exception $e) {
      echo "Error: " . $e->getMessage();
      // You may want to redirect the user, display an error message, or handle it accordingly.
    }
    $insquery = "INSERT INTO `special_case_dpr` (`pdate`, `workdtls`,`prjproblemss`, `bfrwrkpic`, `aftrwrkpic`, `created_by`, `created_on`,`user_ip_address`) VALUES ('$pdate', '$workdtls','$prjproblemss', '$newFileName', '$newFileNamess', '$empid', '$created_on','$ip')";
    $sql = mysqli_query($con, $insquery);

    $last_id = mysqli_insert_id($con);

    $squeryl = mysqli_query($con, "INSERT INTO `special_case_dpr_history`(`spcldpr_ref_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`,hold_days,hold_end_date) VALUES ('$last_id','$comment','$empid','$created_on','$approve_status','$remark','$apprv_stage','$ip_address','','')");

    if ($_POST['pr_reading'] != '') {
      $sql34 = "INSERT INTO aset_vehicle_report (`aset_no`,`vname`, `vserial`,`date`,`location`,`pr_reading`,`reading`,`updated_by`, `asset_id`,`status`,`created_time`,`today_image`) VALUES ('$asset_no', '$asset_name','$vechileno', '$date', '$project_site', '$preading', '$reading','$empid','$asset_id', '1','$created_time','$newFileNamesst')";
      $sql43 = mysqli_query($con, $sql34);
    }
    if ($prjproblemss != '') {
      //$last_id = mysqli_insert_id($con);
      $created_date = date('Y-m-d H:i:s');
      //$raised_by = $_SESSION['ERP_SESS_ID'];
      $sql3 = "INSERT INTO special_case_dpr_problem (`dpr_id`,`raised_by`, `created_on`,`status`) VALUES ('$last_id','$empid', '$created_date', '0')";
      $sql4 = mysqli_query($con, $sql3);
    }
    if ($sql) {
        $notificationmsg = "New Special Case DPR : is Added By  " . $_SESSION['ERP_SESS_FULLNAME'] . " And is Pending for Approval from your Side";
        $histrytable = "special_case_dpr_history"; //- history table 
        $history_fornid = "spcldpr_ref_id";
        $main_id_name = 'id'; // - main table id
        $histry_apvlid = "approve_by"; //= history table approve_status by id
        $histry_act_status = 'status'; //= history table where approve_status status store
        $histry_remrk = "remark"; //history table 
        $stagenocol = "apvl_stage"; //- history table stage no
      $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status,'','', $deptid, '', $empid,$histrytable,$history_fornid,$last_id,$histry_act_status,$stagenocol,$histry_apvlid);
      $approver_ids = explode(',', $employeeid);
      foreach ($approver_ids as $approver_id) {
        saveNotice($con, $last_id, "Special Case DPR", "", $menulink_url, "", $notificationmsg, $approver_id, $empid, $created_on);
      }

      $msg = "Special Case DPR Inserted Successfully.";
      echo '<script>  alert("Special case DPR submitted successfully .!");
      location.href="user_dpr.php" </script>';
      $_SESSION['msg'] = $msg;
      $history = "-2";
    } else {
      $existmsg = "Special Case DPR Not Inserted.";
      $_SESSION['existmsg'] = $existmsg;
    }
  }else{
     echo '<script>
 alert("Please Give the GPS/Internet off and Unplanned Stoppage Details First");
     </script>'; 
      }
  }
?>
<?php
if (isset($_POST['update_dpr'])) // Update query
{
  if ($_SESSION['ChkGPS'] == 0 && $_SESSION['ChkInter'] == 0 && $_SESSION['ChkStop'] == 0) {
    function compressAndMoveImage($sourcePath, $destinationPath)
    {
      $info = getimagesize($sourcePath);

      if (isset($info['mime'])) {
        $img = null;

        if ($info['mime'] == "image/jpeg") {
          $img = imagecreatefromjpeg($sourcePath);
        } elseif ($info['mime'] == "image/png") {
          $img = imagecreatefrompng($sourcePath);
        }
        if (isset($img)) {
          imagejpeg($img, $destinationPath, 20);

          // Move the compressed image to the destination folder
          return true;
        }
      }
    }
    $menulink_url = 'DPR_special_case/approval_dpr.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    // $prsnid = $_SESSION['ERP_SESS_ID']; //- session id 
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    // $deptid = getdeptid($con, $prsnid); //- department id
    $ip = $_SERVER['REMOTE_ADDR'];
    $pdate = $_POST['pdate'];
    $uniquecd = date("YmdHmis");
    $prjproblemss = mysqli_real_escape_string($con, $_POST['prjproblemss']);
    $workdtls = mysqli_real_escape_string($con, $_POST['workdtls']);
    $comment =  $_POST['comments'];
    $empid = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    try {
      if ($_FILES['bfrwrkpic']['name'] != '') {
        $bflnm = pathinfo($_FILES['bfrwrkpic']['name'], PATHINFO_FILENAME);
        $bextn = pathinfo($_FILES['bfrwrkpic']['name'], PATHINFO_EXTENSION);
        $bdocs = $_FILES['bfrwrkpic']['name'];
        $newFileName = $uniquecd . '.' . $bdocs;
        $output_path = 'images/dpr/' . $newFileName;
        // Process and compress the "before work" image
        $compressedBeforeWorkImage = compressAndMoveImage($_FILES["bfrwrkpic"]["tmp_name"], $output_path);
      }

      // Additional code for handling other image uploads and database insertions...

    } catch (Exception $e) {
      echo "Error: " . $e->getMessage();
      // You may want to redirect the user, display an error message, or handle it accordingly.
    }

    try {
      if ($_FILES['aftrwrkpic']['name'] != '') {
        $aflnm = pathinfo($_FILES['aftrwrkpic']['name'], PATHINFO_FILENAME);
        $aextn = pathinfo($_FILES['aftrwrkpic']['name'], PATHINFO_EXTENSION);
        $adocs = $_FILES['aftrwrkpic']['name'];
        $newFileNamess = $uniquecd . '.' . $adocs;
        $output_path = 'images/dpr/' . $newFileNamess;

        // Process and compress the "after work" image
        $compressedAfterWorkImage = compressAndMoveImage($_FILES["aftrwrkpic"]["tmp_name"], $output_path);
      }

      // Additional code for handling other image uploads and database insertions...

    } catch (Exception $e) {
      echo "Error: " . $e->getMessage();
      // You may want to redirect the user, display an error message, or handle it accordingly.
    }
    $asset_no = $_POST['asset_no'];
    $asset_name = $_POST['vechilename'];
    $vechileno = $_POST['vechileno'];
    $project_site = $_POST['projectst'];
    $date = $_POST['date'];
    $preading = $_POST['pr_reading'];
    $reading = $_POST['reading'];
    $asset_id = $_POST['asset_id'];
   
    //$updated_by = $_SESSION['ERP_SESS_ID'];
    $created_time = date('Y-m-d H:i:s');
    $message_his = "Special Case DPR Update Successfully";
    $remark = 'Request Raised';
    $approve_status = '0';
    $apprv_stage = '0';
    try {
      if ($_FILES['today_image']['name'] != '') {
        $bflnm = pathinfo($_FILES['today_image']['name'], PATHINFO_FILENAME);
        $bextn = pathinfo($_FILES['today_image']['name'], PATHINFO_EXTENSION);
        $bdocsss = $_FILES['today_image']['name'];
        $newFileNamesst = $uniquecd . '.' . $bdocsss;
        $output_path = 'images/dpraset/' . $newFileNamesst;
        // Process and compress the "before work" image
        $compressedBeforeWorkImage = compressAndMoveImage($_FILES["today_image"]["tmp_name"], $output_path);
      }

      // Additional code for handling other image uploads and database insertions...

    } catch (Exception $e) {
      echo "Error: " . $e->getMessage();
      // You may want to redirect the user, display an error message, or handle it accordingly.
    }
    if ($newFileName != '') {
      $insquery = "UPDATE `special_case_dpr` SET `pdate`='$pdate',`workdtls`='$workdtls',`prjproblemss`='$prjproblemss', `bfrwrkpic` = '$newFileName',  `created_by` = '$empid', `approve_status`='$approve_status',`stage_no`='$apprv_stage', `created_on` = '$created_on',  `user_ip_address` = '$ip' WHERE id ='$id' ";
    } elseif ($newFileNamess != '') {
      $insquery = "UPDATE `special_case_dpr` SET `pdate`='$pdate',`workdtls`='$workdtls',`prjproblemss`='$prjproblemss', `aftrwrkpic` = '$newFileNamess',  `created_by` = '$empid', `approve_status`='$approve_status',`stage_no`='$apprv_stage', `created_on` = '$created_on',  `user_ip_address` = '$ip' WHERE id ='$id' ";
    } else {
      $insquery = "UPDATE `special_case_dpr` SET `pdate`='$pdate',`workdtls`='$workdtls',`prjproblemss`='$prjproblemss', `created_by` = '$empid',  `approve_status`='$approve_status',`stage_no`='$apprv_stage' ,`created_on` = '$created_on',  `user_ip_address` = '$ip' WHERE id ='$id' ";
    }


    $upsql = mysqli_query($con, $insquery);


    if ($upsql) {
      //- for approval statust change---
      $ordmsg_sql =  "UPDATE `special_case_dpr_history` SET status='98'  WHERE id = '" . $id . "' AND (status = 2 || status = 99)";
      $sqlmsg = mysqli_query($con, $ordmsg_sql);

      $squeryl = mysqli_query($con, "INSERT INTO `special_case_dpr_history`(`spcldpr_ref_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`,hold_days,hold_end_date) VALUES ('$last_id','$comment','$empid','$created_on','$approve_status','$remark','$apprv_stage','$ip_address','','')");

      $notificationmsg = "New Special Case DPR : is Updated By  " . $_SESSION['ERP_SESS_FULLNAME'] . " And is Pending for Approval from your Side";
 $histrytable = "special_case_dpr_history"; //- history table 
        $history_fornid = "spcldpr_ref_id";
        $main_id_name = 'id'; // - main table id
        $histry_apvlid = "approve_by"; //= history table approve_status by id
        $histry_act_status = 'status'; //= history table where approve_status status store
        $histry_remrk = "remark"; //history table 
        $stagenocol = "apvl_stage"; //- history table stage no
      $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status,'','', $deptid, '',$empid,$histrytable,$history_fornid,$id,$histry_act_status,$stagenocol,$histry_apvlid);
      $approver_ids = explode(',', $employeeid);
      foreach ($approver_ids as $approver_id) {
        saveNotice($con, $id, "Special Case DPR", "", $menulink_url, "", $notificationmsg, $approver_id,$empid, $created_on);
      }

      $msg = "Special Case DPR Updated Successfully.";
      $_SESSION['msg'] = $msg;
      $history = "-2";
    } else {
      $existmsg = "Special Case DPR Not Updated.";
      $_SESSION['existmsg'] = $existmsg;
    }
    if ($prjproblemss != '') {
      $created_date = date('Y-m-d H:i:s');
      //$raised_by = $_SESSION['ERP_SESS_ID'];
      $sql3 = "UPDATE `special_case_dpr_problem` SET `dpr_id`='$id',`raised_by`='$empid',`created_on`='$created_date',`status`='0' WHERE id ='$id' ";
      $sql4 = mysqli_query($con, $sql3);
    }
    if ($upsql) {
      $msg = "<p style='color:#1578a5;'><strong>Daily Progress Report has been submitted</strong></p>";
      echo '<script>location.href="user_dpr.php"</script>';
    } else {
      $msg = "<p style='color:#1578a5;'><strong>Daily Progress Report can't be submitted</strong></p>";
    }
    if ($prjproblemss != '') {
      $notmsg = "A new DPR Problem " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
      sendWfnotification($con, $notmsg, $last_id, "Special Case DPR PROBLEM", '', "", "1", "DPR_special_case/view_problem_dpr.php", $empid);
    }
  } else {
    echo '<script>location.href="user_dpr.php"
alert("Please Give the GPS/Internet off and Unplanned Stoppage Details First");
   </script>';
  }
}
if (isset($_GET['id'])) { // Fetch query w.r.t `id` 

  $id = $_GET['id'];

  $fetch = mysqli_query($con, "SELECT x.*,y.fullname,s.dtlmsg  FROM `special_case_dpr` x JOIN mstr_emp y ON x.created_by=y.id JOIN special_case_dpr_history s ON x.id=s.spcldpr_ref_id WHERE  x.id IN  ( SELECT MAX(id) FROM special_case_dpr GROUP BY pdate,created_by) AND x.`id`='$id'");

  $row = mysqli_fetch_object($fetch);
}  ?>


<!DOCTYPE html>
<html lang="en">

<head>
 
  <script>
    $(document).ready(function() {
      $("#prjproblems").click(function() {
        if ($("#prjproblems").is(":checked")) {
          $("#prjproble").show();
        } else {
          $("#prjproble").hide();
        }
      });
    });
  </script>
  <script>
    function sum() {
      var from_date = document.getElementById('datepicker').value;
      if (from_date != '') {
        $.ajax({
          url: "daily_travel.php",
          data: {
            s_d: from_date
          },
          type: 'POST',
          success: function(data) {
            var sd = $.trim(data);
            $("#vn2").html(sd);
          }
        });
      }
    }
  </script>
  <script type="text/javascript">
    $(document).ready(function() {
      $("#wsmt").hide();
      $("#vechilenameed").change(function() {
        var name = $("#vechilenameed").val();
        console.log(name);
        if (name != '1') {
          $.ajax({
            url: "vechilereportdata.php",
            data: {
              s_id: name
            },
            type: 'POST',
            success: function(data) {
              var sd = $.trim(data);
              $("#used_details_data").html(sd);
              $("#wsmt").show();
            }
          });
        } else {
          $("#used_details_data").html('');
          $("#wsmt").hide();
        }
      });
    });
  </script>
  <?php

  $slid = $_SESSION['ERP_SESS_ID'];

  $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");

  $res = mysqli_fetch_object($qry);

  $m_ref = $res->mstr_ref_id;

  if ($m_ref == 0) {

    $ftchmstrdata = mysqli_query($con, "SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$slid'");
  } else {

    $ftchmstrdata = mysqli_query($con, "SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'");
  }

  $afmstrdata = mysqli_fetch_object($ftchmstrdata);

  $loc_id = $afmstrdata->location_id;

  $dept_id = $afmstrdata->department_id;

  $location_type = $afmstrdata->loc_type;

  $doj = $afmstrdata->date_of_joining;

  $curmonth = date('m');

  $lastmonth = date('m', strtotime('-1 month'));

  if ($curmonth == '01') {
    $current_year = date('Y') - 1;
  } else {
    $current_year = date('Y');
  }
  $ftchatdmonth = mysqli_query($con, "SELECT x.id, x.fyear, x.fmonth,y.unique_id FROM hr_attendance_appr_details x, hr_attendance_monthly_details y WHERE y.pyear='$current_year' AND y.pmonth='$lastmonth' AND y.pyear=x.fyear AND y.pmonth=x.fmonth AND y.mstr_id='$_SESSION[ERP_SESS_ID]' AND x.hamd_req_id=y.unique_id AND (x.hr_actn='0' OR x.hr_actn='1') AND (x.f_actn='0' OR x.f_actn='1') AND (x.m_actn='0' OR x.m_actn='1') ORDER BY x.id DESC LIMIT 1");
  // $unique_id= $dept_id.'-'.$location_type.'-'.$current_year.'-'.$lastmonth;

  // $ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE hamd_req_id='$unique_id' AND (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");

  $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);

  $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);

  if ($ftchatdmonthrw > 0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth != NULL) {

    $month = $ftchatdmonthrs->fyear . '-' . $ftchatdmonthrs->fmonth;

    $month;

    $date = new DateTime($month);

    $date->modify('last day of this month');

    $ldt1 = $date->format('Y-m-d');

    $ldt = $ldt1;
  } else {

    $ldt = '2020-12-31';
  }

  $disable_date = array();

  $att_date = array();

  $resultarr = array();
  //SELECT x.created_by,y.pdate FROM additional_dpr x,hr_attendance_mstr y WHERE y.mstr_emp_id='$_SESSION[ERP_SESS_ID]' AND y.mstr_emp_id=x.created_by AND y.loc_type='office'
  $link_attendance = mysqli_query($con, "SELECT pdate FROM hr_attendance_mstr WHERE mstr_emp_id='$_SESSION[ERP_SESS_ID]' AND loc_type='office'");

  while ($fetch_link_attendance = mysqli_fetch_object($link_attendance)) {

    $att_date[] = $fetch_link_attendance->pdate;
  }

  $sql_disble_date = mysqli_query($con, "SELECT pdate 
                                                FROM main_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND status != '3'
                                                GROUP BY pdate
                                                UNION
                                                SELECT dpr_date as pdate
                                                FROM coll_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND status != '3'
                                                GROUP BY dpr_date
                                                UNION
                                                SELECT dpr_date as pdate
                                                FROM prj_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND status != '3' AND status!='5'
                                                GROUP BY dpr_date
                                                UNION
                                                SELECT pdate 
                                                FROM special_case_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND approve_status != '6'
                                                GROUP BY pdate
                                                UNION
                                                SELECT rdate 
                                                FROM resco_dpr 
                                                WHERE adminId = '$_SESSION[ERP_SESS_ID]' AND status != '3'
                                                GROUP BY rdate
                                                UNION
                                                SELECT pdate 
                                                FROM additional_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND status != '3' 
                                                GROUP BY pdate
                                                ORDER BY pdate");
  $allowed_ids = ['109','144'];
  if ((mysqli_num_rows($sql_disble_date) >= 0) && !in_array($_SESSION['ERP_SESS_ID'], $allowed_ids)) {
    while ($fetch_disble_date = mysqli_fetch_object($sql_disble_date)) {

      $disable_date[] = $fetch_disble_date->pdate;
    }

    $resultarr = array_merge($att_date, $disable_date);

  ?>

    <script>
      $(document).ready(function() {

        var dates = <?php echo json_encode($resultarr); ?>;

        var doj = new Date("<?php echo $doj; ?>");
        var dojTimestamp = doj.getTime();
        // Calculate minDate as one day before the joining date
        var minDate1 = new Date(dojTimestamp);
        minDate1.setDate(minDate1.getDate() - 1);

        // Calculate minDate as 5 days before the current date
        var currentDate = new Date();
        var minDate2 = new Date(currentDate);
        minDate2.setDate(currentDate.getDate() - 5);

        // Choose the larger of the two minDates
        var minDate = new Date(Math.max(minDate1, minDate2, new Date('<?php echo $ldt; ?>')));

        $('.date1').datetimepicker({
          format: 'YYYY-MM-DD',
          disabledDates: dates,
          minDate: minDate,
          maxDate: new Date(),
          useCurrent: false
        });
        $('.date1 input').on('keydown', function(event) {
          event.preventDefault();
          this.blur(); // Remove focus from the input
          return false;
        });
      });
    </script>

  <?php

  } elseif (in_array($_SESSION['ERP_SESS_ID'], $allowed_ids)) {

    while ($fetch_disble_date = mysqli_fetch_object($sql_disble_date)) {

      $disable_date[] = $fetch_disble_date->pdate;
    }

    $resultarr = array_merge($att_date, $disable_date);
  ?>
    <script>
      $(document).ready(function() {

        var dates = <?php echo json_encode($resultarr); ?>;

        var doj = new Date("<?php echo $doj; ?>");
        var dojTimestamp = doj.getTime();
        // Calculate minDate as one day before the joining date
        var minDate1 = new Date(dojTimestamp);
        minDate1.setDate(minDate1.getDate() - 1);

        // Calculate minDate as 5 days before the current date
        // var currentDate = new Date();
        // var minDate2 = new Date(currentDate);
        // minDate2.setDate(currentDate.getDate() - 5);

        // Choose the larger of the two minDates
        var minDate = new Date(Math.max(minDate1, new Date('<?php echo $ldt; ?>')));

        $('.date1').datetimepicker({
          format: 'YYYY-MM-DD',
          disabledDates: dates,
          minDate: minDate,
          maxDate: new Date(),
          useCurrent: false
        });
        $('.date1 input').on('keydown', function(event) {
          event.preventDefault();
          this.blur(); // Remove focus from the input
          return false;
        });
      });
    </script>
  <?php
  } else {

    $resultarr[] = '';

  ?>

    <script>
      $(document).ready(function() {

        var doj = new Date("<?php echo $doj; ?>");
        var dojTimestamp = doj.getTime();
        // Calculate minDate as one day before the joining date
        // Calculate minDate as one day before the joining date
        var minDate1 = new Date(dojTimestamp);
        minDate1.setDate(minDate1.getDate() - 1);
        var currentDate = new Date();
        var minDate2 = new Date(currentDate);
        minDate2.setDate(currentDate.getDate() - 5);
        minDate = new Date(Math.max(minDate1, minDate2, new Date('<?php echo $ldt; ?>')));

        $('.date1').datetimepicker({
          format: 'YYYY-MM-DD',
          minDate: minDate,
          maxDate: new Date(),
          useCurrent: false
        });
        $('.date1 input').on('keydown', function(event) {
          event.preventDefault();
          this.blur(); // Remove focus from the input
          return false;
        });
      });
    </script>

    <script>
      $(function() {

        $("#datepicker").datepicker({
          format: 'mm-dd-yyyy',

          endDate: '+0d',

          autoclose: true
        });

      });
    </script>

  <?php

  }

  ?>
  <script>
    function validateImageType(filename) {
      var allowedExtensions = ['jpg', 'jpeg', 'png'];
      var fileExtension = filename.split('.').pop().toLowerCase();
      return allowedExtensions.indexOf(fileExtension) !== -1;
    }
  </script>

  <script>
    // Form Validation

    $(document).ready(function() {

      $("#usrsbmt").click(function() {

        var date = $("#datepicker").val();

        var workdtls = $("#workdtls").val();

        // Checking for Blank Fields.

        if (date == '') {

          $('#datepicker').css("border", "2px solid #ec1313");

          alert("Enter DPR Date");

          $('#datepicker').focus();

          return false;

        } else if (workdtls == '') {

          $('#datepicker').css("border", "1px solid #D3D3D3");

          $('#workdtls').css("border", "2px solid #ec1313");

          alert("Provide The Work Details In Brief");

          $('#workdtls').focus();

          return false;

        } else if (bfrwrkpic == '') {

          $('#workdtls').css("border", "1px solid #D3D3D3");

          $('#bfrwrkpic').css("border", "2px solid #ec1313");

          alert("Provide The Before Work Picture");

          $('#bfrwrkpic').focus();

          return false;

        } else if (!validateImageType($('#bfrwrkpic').val())) {
          $('#bfrwrkpic').css("border", "1px solid #D3D3D3");
          $('#bfrwrkpic').css("border", "2px solid #ec1313");
          alert("Only JPG or PNG images are allowed for Before Work Image");
          $('#bfrwrkpic').val(''); // Clear the file input
          $('#bfrwrkpic').focus();
          return false;
        } else if (aftrwrkpic == '') {

          $('#bfrwrkpic').css("border", "1px solid #D3D3D3");

          $('#aftrwrkpic').css("border", "2px solid #ec1313");

          alert("Provide The After Work Picture");

          $('#aftrwrkpic').focus();

          return false;

        } else if (!validateImageType($('#aftrwrkpic').val())) {
          $('#aftrwrkpic').css("border", "1px solid #D3D3D3");
          $('#aftrwrkpic').css("border", "2px solid #ec1313");
          alert("Only JPG or PNG images are allowed for After Work Image");
          $('#aftrwrkpic').val(''); // Clear the file input
          $('#aftrwrkpic').focus();
          return false;
        } else if ($('#vechilenameed').val() == '1') {
          $('#vechilenameed').css("border", "1px solid #D3D3D3");
          alert("Please give the vehicle details");
          $('#vechilenameed').focus();
          return false;
        } else {

          return true;

        }

      });

    });
  </script>


</head>

<body>

  <div id="wrapper">

    <!-- Navigation -->
    <div id="page-wrapper">

      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <h4 class="alert-success p-3 fw-bolder text-center">
            ADD DPR
            <span class="float-right list_icon mt-1">
              <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
            </span>
          </h4>
        </div>
      </div>

      <div class="row">

        <div class="col-lg-12" style="border: 4px double #07e5e1a3;border-radius: 15px 30px;">


          <?php if (isset($msg)) {
            echo "<i style=color:#33D15B;>" . $msg . "</i>";
          } ?>

          <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

            <div class="panel-heading">

              <h4><i><b>Work Details</b></i></h4>

            </div>

            <?php
            $today = date('Y-m-d');
            $twoDaysAgo = date('Y-m-d', strtotime('-2 days', strtotime($today)));

            // Fetch MRNs
            $mrn_block = mysqli_query($con, "SELECT id, arrival_dte FROM prj_mrn WHERE status='1' AND rspnb_prsn_id='$_SESSION[ERP_SESS_ID]' AND ((mrn_status= '0' AND arrival_dte < '$twoDaysAgo') OR mrn_status= '1')");
            $mrn_block_count = mysqli_num_rows($mrn_block);
            if ($doj == '0000-00-00') { ?>
              <div class="col-lg-12">
                <div class="bg-danger border form-group mb-0 mt-1 p-1">
                  <h5>
                    <p class="fw-bolder text-danger"><i>You don't Have Joining Date in ERP,Please contact with HR</i></p>
                  </h5>

                  <input type="hidden" id="datepicker" name="pdate" class="form-control" placeholder="DPR Date" onblur="sum()">
                </div>
              </div>
            <?php } elseif ($mrn_block_count == '0') {
              // Allow DPR submission
            ?>
              <div class="container-fluid">
                <div class="row">
                  <div class="col-lg-3 alert-success p-3" style="background-color:#cce2e7;">
                    <div class="form-group">
                      <label>DPR Date:</label>
                      <div class='input-group date1'>
                        <input type="text" id="datepicker" name="pdate" class="form-control" placeholder="DPR Date" autocomplete="off"
                          onblur="sum()"
                          value="<?php if ($_GET['id']) {
                                    echo date('Y-m-d', strtotime($row->pdate));
                                  } ?>"
                          <?php if ($_GET['id']) {
                            echo 'readonly';
                          } ?>>
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php } elseif ($mrn_block_count > 0) {
              $mrndate = mysqli_fetch_object($mrn_block);
              $mrndate_count = $mrndate->arrival_dte;
            ?>
              <!-- Display error message -->
              <div class="col-lg-12">
                <div class="bg-danger border form-group mb-0 mt-1 p-1">
                  <h5>
                    <p class="fw-bolder text-danger"><i>You have not submitted the MRN and It's Pending with you since <?php echo $mrndate->arrival_dte; ?>. Provide all pending MRN then You Will be able to Submit Your DPR</i></p>
                  </h5>
                  <input type="hidden" id="datepicker" name="pdate" class="form-control" placeholder="DPR Date" onblur="sum()">
                </div>
              </div>

            <?php } ?>

            <div class="addMaterial">

              <div class="col-lg-6">

                <div class="form-group">

                  <label for="workdtls">Work Details</label>

                  <textarea class="form-control" name="workdtls" id="workdtls" rows="3" autocomplete="off" placeholder="Mention the work details in brief" style="resize: none;"><?php if ($_GET["id"]) {echo $row->workdtls; } ?> <?php echo ($workdtls); ?></textarea>
                </div>
                <div class="form-group">
                  <label for="comments">Comment</label>
                 
                  <textarea class="form-control" name="comments" id="comments"  autocomplete="off"  placeholder="Enter Comment here" style="resize: none;"><?php if ($_GET["id"]) {echo $row->dtlmsg; } ?> <?php echo ($comment); ?> </textarea>
                  
                </div>

              </div>

              <div class="col-lg-3">

                <div class="form-group">

                  <label for="bfrwrkpic">Before Work Photo</label>
                  <a href="images/dpr/<?= $row->bfrwrkpic ?>" class="fw-bolder text-success" target="_blank"><?= $row->bfrwrkpic ?></a>

                  <input type="file" name="bfrwrkpic" id="bfrwrkpic" class="form-control" 
                  value="<?php if ($_GET["id"]) { echo $row->bfrwrkpic;} ?>">
                </div>

              </div>

              <div class="col-lg-3">

                <div class="form-group">

                  <label for="aftrwrkpic">After Work Photo</label>
                  <a href="images/dpr/<?= $row->aftrwrkpic ?>" class="fw-bolder text-success" target="_blank"><?= $row->aftrwrkpic ?></a>

                  <input type="file" name="aftrwrkpic" id="aftrwrkpic" class="form-control" 
                  value="<?php if ($_GET["id"]) {echo $row->aftrwrkpic;} ?>">
                </div>

              </div>

              <div class="col-lg-12" style="color: red;">
                <label for="prjproblems">
                  Having any payment-related issue or material issue or any other problems (If Yes):
                </label>
                <input type="checkbox" class="form-check-input" id="prjproblems" name="prjproblems"
                  <?php if ($_GET["id"] && !empty($row->prjproblemss)) {
                    echo "checked";
                  } ?>>
              </div>

              <div class="col-lg-12" id="prjproble" style="display: <?php echo ($_GET["id"] && !empty($row->prjproblemss)) ? 'block' : 'none'; ?>;">
                <div class="form-group">
                  <label for="prjproblemss"></label>
                  <textarea name="prjproblemss" rows="3" autocomplete="off" id="prjproblemss" placeholder="Enter Problems" class="form-control"><?php if ($_GET["id"]) { echo $row->prjproblemss;} ?></textarea>
                </div>
              </div>

              <script>
                document.getElementById("prjproblems").addEventListener("change", function() {
                  let problemDiv = document.getElementById("prjproble");
                  problemDiv.style.display = this.checked ? "block" : "none";
                });
              </script>


              <div class="row">

                <div class="col-lg-12">

                  <legend>
                    <h5><b style="color: #752c2c;">Asset Performance:</b></h5>
                  </legend>

                  <fieldset>

                    <?php

                    $user_id =  $_SESSION['ERP_SESS_ID'];

                    $query = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,y.description as ydesc,z.*,w.km_reading  FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z,aset_km_reading w WHERE x.assaign_to =  '$user_id' AND x.status = '1' AND x.asset_no = y.auto_serial AND y.item_name = z.id  AND x.id = w.asset_no_id AND z.sub_type = '6'GROUP BY x.id ORDER BY x.id ");

                    if (mysqli_num_rows($query) > 0) {

                    ?>

                      <div class="row">

                        <div class="col-lg-4">

                          <div class="form-group">

                            <label for="vechilename">Vehicle Name:</label>

                            <select name="vechilenameed" id="vechilenameed" class="form-control">

                              <option value="1">--SELECT--</option>

                              <?php

                              $abs = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,y.description as ydesc,z.*,w.km_reading  FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z,aset_km_reading w WHERE x.assaign_to =  '$user_id' AND x.status = '1' AND x.asset_no = y.auto_serial AND y.item_name = z.id  AND x.id = w.asset_no_id AND z.sub_type = '6' ORDER BY x.id");

                              while ($ftab = mysqli_fetch_object($abs)) {

                                $auto_serial = $ftab->auto_serial;

                                $query1 = mysqli_query($con, "SELECT * FROM `aset_stock_assaignment` WHERE  `asset_no` = '$auto_serial' ORDER BY `id`DESC LIMIT 1");

                                while ($fetch_id = mysqli_fetch_object($query1)) {

                                  if ($user_id == $fetch_id->assaign_to) {

                                    echo "<option value='" . $ftab->auto_serial . "'>" . $ftab->ydesc . "</option>";
                                  }
                                }
                              }

                              ?>

                            </select>

                          </div>

                        </div>

                      </div>

                      <div id="used_details_data"></div>

                    <?php

                    } else {

                      echo "<i style=color:#D71313;>NO VEHICLE ALLOTTED</i>";
                    }

                    ?>

                  </fieldset>

                </div>

              </div>

            </div>

        </div>

      </div>

      <div id="vn2">

      </div>

      <div class="col-lg-12">


        <?php if (isset($_GET["id"])) { ?>
          <input type="submit" name="update_dpr" id="update_dpr" value="UPDATE" class="btn btn-success mr-2" style="float:right;">
        <?php } else { ?>
          <input type="submit" name="usrsbmt" id="usrsbmt" value="ADD" class="btn btn-success mr-2" style="float:right;">
        <?php } ?>

      </div>

      </form>

    </div>

  </div>

  <p style="padding-top:20px;">&nbsp;</p>

  <!-- //Body Ends Here -->

  </div>

  <!-- /.row -->

  </div>

  <!-- /#page-wrapper -->

  <?php require_once('../new_footer.php'); ?>

  </div>

  <!-- /#wrapper -->
  <!-- Metis Menu Plugin JavaScript -->

  <script src="../js/metisMenu.min.js"></script>

  <!-- Custom Theme JavaScript -->

  <script src="../js/startmin.js"></script>

</body>

</html>