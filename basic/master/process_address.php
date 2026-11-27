<?php
require_once('../auth.php');
require_once('../config.php');
include_once('../workflownotif.php');
include_once('../approvalmatrixfunction.php');
include_once "../erp_reports/all_activity/function.php";

date_default_timezone_set('Asia/Kolkata');

// -------------------- INSERT (New Address) --------------------
if (isset($_POST['usrsbmt'])) {
    // echo "Inside Insert";
    // exit;
    $org_id = $_POST['org_id'];

    // function generateUniqueId($con)
    // {
    //     // 1️⃣ Get last number from database
    //     $query = "SELECT MAX(id) AS maxnum FROM pur_address";
    //     $result = mysqli_query($con, $query);
    //     $row = mysqli_fetch_assoc($result);

    //     $nextNumber = ($row['maxnum'] ? $row['maxnum'] + 1 : 1);

    //     // 2️⃣ Generate random 4-letter prefix
    //     $prefix = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 4));

    //     // 3️⃣ Format number part (6 digits)
    //     $numPart = str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

    //     // 4️⃣ Combine
    //     $uniqueId = $prefix . $numPart;

    //     return [$uniqueId, $nextNumber];
    // }

    $addrss_type = mysqli_real_escape_string($con, $_POST['addrss_type']);
    $sid = $_POST['sid'];
    $did = $_POST['did'];
    $addrs_1 = mysqli_real_escape_string($con, $_POST['addrs_1']);
    $addrs_2 = mysqli_real_escape_string($con, $_POST['addrs_2']);
    $addrs_3 = mysqli_real_escape_string($con, $_POST['addrs_3']);
    $pin_code = mysqli_real_escape_string($con, $_POST['pin_code']);
    $gst_no = mysqli_real_escape_string($con, $_POST['gst_no']);
    $remark = mysqli_real_escape_string($con, $_POST['remarks']);
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $approval_status = 0;
    $stage = 0;

    function generateUniqueId($con)
    {
        // 1️⃣ Get last number from database 
        $query = "SELECT MAX(id) AS maxnum FROM pur_address";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($result);

        $nextNumber = ($row['maxnum'] ? $row['maxnum'] + 1 : 1);

        // 2️⃣ Use fixed prefix ADRS
        $prefix = 'ADRS';

        // 3️⃣ Format number part (6 digits)
        $numPart = str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

        // 4️⃣ Combine
        $uniqueId = $prefix . $numPart;

        return $uniqueId;
    }

    // ✅ Usage
    $uniqueid = generateUniqueId($con);
    // echo $uniqueid;
    // echo

    // echo $uniqueid; 
    // exit;

    $get_emp_ser_regt_data = mysqli_fetch_assoc(mysqli_query(
        $con,
        "SELECT prj_id AS project_id, subprj_id AS subproject_id 
        FROM hr_employee_service_register 
        WHERE emp_name = '$sessionid'"
    ));


    $prj_id = (int) $get_emp_ser_regt_data['project_id'];
    $subprj_id = (int) $get_emp_ser_regt_data['subproject_id'];


    $insquery = "INSERT INTO `pur_address`
      (`org_id`,`addrss_type`,`sid`,`did`,`addrs_1`,`addrs_2`,`addrs_3`,
       `pin_code`,`gst_no`,`created_on`,`status`,`created_by`,
       `final_approval`,`approval_stage`,`remarks`,`unique_id`,`prj_id`,`subprj_id`) 
      VALUES 
      ('$org_id','$addrss_type','$sid','$did','$addrs_1','$addrs_2','$addrs_3',
       '$pin_code','$gst_no','$created_on','0','$sessionid',
       '$approval_status','$stage','$remark','$uniqueid' , '$prj_id','$subprj_id')";

    if (!mysqli_query($con, $insquery)) {
        echo "Insert failed: " . mysqli_error($con);
        exit;
    }

    $last_id = mysqli_insert_id($con);

    // Insert into history
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $approve_by = $sessionid;
    $approve_dt = date('Y-m-d H:i:s');
    $apvl_stage = 0;
    $rej_message = '';
    $remark_val = 'Request Raised';

    $history_insert = "INSERT INTO `pur_address_approval_history` 
        (`rel_id`,`approve_by`,`approve_dt`,`rej_message`,`dtlmsg`,
         `remark`,`apvl_stage`,`ip_address`,`status` , `group_id`)
        VALUES ('$last_id','$approve_by','$approve_dt','$rej_message','$remark',
                '$remark_val','$apvl_stage','$ip_address','0' , 1)";

    if (!mysqli_query($con, $history_insert)) {
        echo "History insert failed: " . mysqli_error($con);
        exit;
    }


    $module = "Master data";
    $sub_module = "Purchase";
    $sts_dtls = "Raised"; // put action status details
    $module_dtls = "master/viewaddrss_details.php?id=" . $last_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, "Manage Address", "");


    // Notification
    $page_url = "master/approve_mngaddress.php";
    $menuid = getMenuById($con, $page_url);
    $deptid = getdeptid($con, $sessionid);
    $employeeid = getapprover(
        $con,
        $menuid,
        0,
        0,
        $prj_id,
        $subprj_id,
        $deptid,
        "",
        $sessionid,
        "pur_address_approval_history",
        "rel_id",
        $last_id,
        "status",
        "apvl_stage",
        "approve_by",
        $org_id,
        "group_id",
        1
    );

    $notificationmsg = "$addrss_type WITH PINCODE $pin_code AND GST NO $gst_no IS REQUESTED BY " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Waiting for 1st Stage Approval.";

    saveNotice(
        $con,
        $last_id,
        "$addrss_type WITH PINCODE $pin_code AND GST NO $gst_no",
        '',
        $page_url,
        '',
        $notificationmsg,
        $employeeid,
        $sessionid,
        $created_on
    );



    echo "Address Added successfully";
    exit;
}

// -------------------- UPDATE (Existing Address) --------------------
elseif (isset($_POST['upusrsbmt'])) {
    $id = $_POST['id'];
    $org_id = $_POST['org_id'];
    $addrss_type = mysqli_real_escape_string($con, $_POST['addrss_type']);
    $sid = $_POST['sid'];
    $did = $_POST['did'];
    $addrs_1 = mysqli_real_escape_string($con, $_POST['addrs_1']);
    $addrs_2 = mysqli_real_escape_string($con, $_POST['addrs_2']);
    $addrs_3 = mysqli_real_escape_string($con, $_POST['addrs_3']);
    $pin_code = mysqli_real_escape_string($con, $_POST['pin_code']);
    $gst_no = mysqli_real_escape_string($con, $_POST['gst_no']);
    $remark = mysqli_real_escape_string($con, $_POST['remarks']);
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $approval_status = 0;
    $stage = 0;


    $get_emp_ser_regt_data = mysqli_fetch_assoc(mysqli_query(
        $con,
        "SELECT prj_id AS project_id, subprj_id AS subproject_id 
        FROM hr_employee_service_register 
        WHERE emp_name = '$sessionid'"
    ));


    $prj_id = (int) $get_emp_ser_regt_data['project_id'];
    $subprj_id = (int) $get_emp_ser_regt_data['subproject_id'];



    $updqry = "UPDATE `pur_address` SET 
        `org_id`='$org_id',`addrss_type`='$addrss_type',`sid`='$sid',`did`='$did',
        `addrs_1`='$addrs_1',`addrs_2`='$addrs_2',`addrs_3`='$addrs_3',
        `pin_code`='$pin_code',`gst_no`='$gst_no',`created_by`='$sessionid',
        `final_approval`='$approval_status',`approval_stage`='$stage',`remarks`='$remark' , `approved_by` = NULL 
        WHERE `id`='$id'";

    if (!mysqli_query($con, $updqry)) {
        echo "Update failed: " . mysqli_error($con);
        exit;
    }

    if (!mysqli_query($con, "UPDATE pur_address_approval_history SET status ='94'  WHERE rel_id = '$id'")) {
        throw new Exception("Update History Status failed: " . mysqli_error($con));
    }

    // Insert history
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $approve_by = $sessionid;
    $approve_dt = date('Y-m-d H:i:s');
    $apvl_stage = 0;
    $rej_message = '';
    $remark_val = 'Updated';

    $history_insert = "INSERT INTO `pur_address_approval_history` 
        (`rel_id`,`approve_by`,`approve_dt`,`rej_message`,`dtlmsg`,`remark`,`apvl_stage`,`ip_address`,`status`)
        VALUES ('$id','$approve_by','$approve_dt','$rej_message','$remark','$remark_val','$apvl_stage','$ip_address','0')";

    if (!mysqli_query($con, $history_insert)) {
        echo "Update succeeded but history insert failed: " . mysqli_error($con);
        exit;
    }

    $module = "Master data";
    $sub_module = "Purchase";
    $sts_dtls = "Updated"; // put action status details
    $module_dtls = "master/viewaddrss_details.php?id=" . $id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid , "Manage Address" ,"");

    $page_url = "master/approve_mngaddress.php";
    $menuid = getMenuById($con, $page_url);
    $deptid = getdeptid($con, $sessionid);


    $employeeid = getapprover(
        $con,
        $menuid,
        0,
        0,
        $prj_id,
        $subprj_id,
        $deptid,
        "",
        $sessionid,
        "pur_address_approval_history",
        "rel_id",
        $last_id,
        "status",
        "apvl_stage",
        "approve_by",
        $org_id,
        "group_id",
        1
    );


    $notificationmsg = "UPDATED $addrss_type WITH PINCODE $pin_code AND GST NO $gst_no IS REQUESTED BY " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Waiting for 1st Stage Approval.";

    saveNotice(
        $con,
        $last_id,
        "$addrss_type WITH PINCODE $pin_code AND GST NO $gst_no",
        '',
        $page_url,
        '',
        $notificationmsg,
        $employeeid,
        $sessionid,
        $created_on
    );

    echo "Address updated successfully";
    exit;
}

// -------------------- Invalid Request --------------------
echo "Invalid request";
exit;
