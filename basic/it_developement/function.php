<?php
require_once('../auth.php');
require_once('../config.php');
date_default_timezone_set("Asia/Calcutta");
// Add task
if (isset($_POST["submit"])) {
    $countId        = mysqli_query($con, "SELECT * FROM it_dev_task_create ORDER BY id DESC LIMIT 1");
    $getTaskId      = mysqli_fetch_object($countId);
    if(mysqli_num_rows($countId) > 0) {
        $taskId     = $getTaskId->task_id;
        $idd        = str_replace("TAS", "", $taskId);
        $id         = str_pad($idd + 1, 7, 0, STR_PAD_LEFT);
        $auto_task_id = 'TAS'.$id;
        
    } else {
    $auto_task_id = "TAS0000001";
    }
    $task_id        = $auto_task_id;
    $title        = $_POST['title'];
    $description    = $_POST['description'];
    $url            = $_POST['url'];
    $assigned_by    = $_POST['assigned_by'];
    $assigned_to    = $_POST['assigned_to'];
    $reporter       = $_POST['reporter'];
    $task_type      = $_POST['task_type'];
    $status         = '0';
    $exp_start_date = $_POST['exp_start_date'];
    $exp_end_date   = $_POST['exp_end_date'];
    $created_on     = date('Y-m-d H:i:s');

    $file           = pathinfo($_FILES['attachment']['name'], PATHINFO_FILENAME);
    $extension      = pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION);
    if($_FILES['attachment']['name']=='') {
        $attachment =  '';
        } else {
        $attachment = $file.'-'.time().'.'.$extension;
        }
    $target         = "attachment/";
    $target         = $target . $attachment;
    $pic            = ($_FILES['attachment']['name']);

    $insert_query   = mysqli_query($con, "INSERT INTO `it_dev_task_create` (`task_id`, `title`, `description`,`attachment`,`url`,`assigned_by`,`assigned_to`,`reporter`,`task_type`,`status`,`created_on`,`exp_start_date`,`exp_end_date`) VALUES ('$task_id','$title', '$description','$attachment','$url','$assigned_by','$assigned_to','$reporter','$task_type','$status','$created_on','$exp_start_date','$exp_end_date')");

    if ($insert_query) {
        move_uploaded_file($_FILES['attachment']['tmp_name'], $target);
        $msg = "Task added Successfully";
        echo '<script> window.location = "task_list.php?msg='.$msg.'";
        </script>';
    } else {
        $msg = "Unsuccessful in entering field...retry again";
        echo '<script> window.location = "add_task.php?msg='.$msg.'";
        </script>';
    }
}
// Add Update Task
if (isset($_POST["updateTask"])) {
    //echo "<pre>";print_r($_POST);exit;
    $table = '';
    $id           = $_POST['taskid'];
    $assigned_by  = $_SESSION['ERP_SESS_ID'];
    $update_task  = $_POST['updateTask'];
    $updated_on   = date('Y-m-d H:i:s');
    

    //$update     = mysqli_query($con, "UPDATE `it_dev_task_create` SET `assigned_by`='$assigned_by',`updated_on`='$updated_on' WHERE id = '$id'");

    $editId     = mysqli_query($con, "SELECT id FROM it_dev_task_activities WHERE id = '".$_POST["editTaskId"]."'");

    if (mysqli_num_rows($editId) > 0) {
        $insert  = mysqli_query($con, "UPDATE `it_dev_task_activities` SET `update_task`='$update_task',`updated_on`='$updated_on',`updated_by`='$assigned_by' WHERE id = '".$_POST["editTaskId"]."'");
    } else {
        $insert     = mysqli_query($con, "INSERT INTO `it_dev_task_activities`(`task_id`, `update_task`, `created_by`) VALUES ('$id','$update_task','$assigned_by')");
    }
    if ($insert) {
        $selectData = mysqli_query($con, "SELECT a.*, em.fullname as createdby, emp.fullname as updatedby FROM it_dev_task_activities as a LEFT JOIN mstr_emp AS em ON em.id = a.created_by LEFT JOIN mstr_emp AS emp ON emp.id = a.updated_by WHERE a.task_id = '$id' ORDER BY a.id DESC");
        $i = 1;
        while($res  = mysqli_fetch_object($selectData)) {
            $date   = date('d-m-Y h:i A',strtotime($res->date));

            if ($res->createdby == $assigned_by) {
                $nameclr = '';
            } else {
                $nameclr = 'orange';
            }
            
            if(empty($res->updated_on) || $res->updated_on == '0000-00-00 00:00:00') {
                $updated_on = '';
            } else {
                $updated_on   = date('d-m-Y h:i A',strtotime($res->updated_on));
            }
            $table .='<tr>
                    <td>
                        <div class="row">
                            <div class="col-md-11">
                                <p align="justify"><b style="color:'.$nameclr.'">'.$res->createdby.'</b> created on <strong style="color:blue;">Date : '.$date.'</strong></p> 
                                <p>'.$res->update_task.'</p>
                            </div>
                            // <div class="col-md-1" align="right"><input type="button" value="Edit" class="btn btn-default btn-xs taskEdit" data-id="'.$res->id.'"></div>
                        </div>
                    </td>
                </tr>';
        }
    }
    $response   = (array("status" => $insert,"data" => $table));
    echo json_encode($response);
}
// Add Update Task
if (isset($_POST["updateTaskEdit"])) {
    $query = mysqli_query($con, "SELECT update_task FROM it_dev_task_activities WHERE id = '".$_POST["updateTaskId"]."'");
    $getUpdateTask = mysqli_fetch_object($query);
    $response = (array("status" => '1',"data" => $getUpdateTask));
    echo json_encode($response);
}
// Update Task Description
if (isset($_POST["descriptionSubmit"])) {
    $id           = $_POST['taskid'];
    $assigned_by  = $_SESSION['ERP_SESS_ID'];
    $taskDescription  = $_POST['taskDescription'];
    $updated_on   = date('Y-m-d H:i:s');

    $prev_value = mysqli_query($con, "SELECT `description` FROM it_dev_task_create WHERE id = '$id' ORDER BY id DESC LIMIT 1");
    $res_prev_value = mysqli_fetch_object($prev_value);
    $prev_desc_task = $res_prev_value->description;

    $update  = mysqli_query($con, "UPDATE `it_dev_task_create` SET `description`='$taskDescription',`updated_on`='$updated_on' WHERE id = '$id'");

    if ($update) {
        $insert = mysqli_query($con, "INSERT INTO `it_dev_task_history_new`(`task_id`, `field`, `previous_value`, `current_value`, modify_by, `date`) VALUES ('$id','Description','$prev_desc_task','$taskDescription','$assigned_by','$updated_on')");
        if ($insert) {
            $lastId = mysqli_insert_id($con);
            $row = mysqli_query($con, "SELECT * FROM it_dev_task_history_new WHERE task_id = $id");
            $row_count = mysqli_num_rows($row);

            $updated_field = mysqli_query($con, "SELECT h.*,em.fullname as modifiedby FROM it_dev_task_history_new as h LEFT JOIN mstr_emp AS em ON em.id = h.modify_by WHERE h.id = '$lastId'");
            $res_updated_field = mysqli_fetch_object($updated_field);
            $date = date('d-m-Y h:i A',strtotime($res_updated_field->date));
        }
    }
    $response = (array("status" => 1,"data" => $res_updated_field, "serialno" => $row_count, "date" => $date));
    echo json_encode($response);
}

// Update Task Title
if (isset($_POST["titleSubmit"])) {
    $id           = $_POST['taskid'];
    $assigned_by  = $_SESSION['ERP_SESS_ID'];
    $taskTitle  = $_POST['taskTitle'];
    $updated_on   = date('Y-m-d H:i:s');

    $prev_value = mysqli_query($con, "SELECT `title` FROM it_dev_task_create WHERE id = '$id' ORDER BY id DESC LIMIT 1");
    $res_prev_value = mysqli_fetch_object($prev_value);
    $prev_desc_task = $res_prev_value->title;

    $update  = mysqli_query($con, "UPDATE `it_dev_task_create` SET `title`='$taskTitle',`updated_on`='$updated_on' WHERE id = '$id'");

    if ($update) {
        $insert = mysqli_query($con, "INSERT INTO `it_dev_task_history_new`(`task_id`, `field`, `previous_value`, `current_value`, modify_by, `date`) VALUES ('$id','Title','$prev_desc_task','$taskTitle','$assigned_by','$updated_on')");
        if ($insert) {
            $lastId = mysqli_insert_id($con);
            $row = mysqli_query($con, "SELECT * FROM it_dev_task_history_new WHERE task_id = $id");
            $row_count = mysqli_num_rows($row);

            $updated_field = mysqli_query($con, "SELECT h.*,em.fullname as modifiedby FROM it_dev_task_history_new as h LEFT JOIN mstr_emp AS em ON em.id = h.modify_by WHERE h.id = '$lastId'");
            $res_updated_field = mysqli_fetch_object($updated_field);
            $date = date('d-m-Y h:i A',strtotime($res_updated_field->date));
        }
    }
    $response = (array("status" => 1,"data" => $res_updated_field, "serialno" => $row_count, "date" => $date));
    echo json_encode($response);
}

// Update Task URL
if (isset($_POST["urlSubmit"])) {
    $id           = $_POST['taskid'];
    $assigned_by  = $_SESSION['ERP_SESS_ID'];
    $taskUrl  = $_POST['taskUrl'];
    $updated_on   = date('Y-m-d H:i:s');

    $prev_value = mysqli_query($con, "SELECT `url` FROM it_dev_task_create WHERE id = '$id' ORDER BY id DESC LIMIT 1");
    $res_prev_value = mysqli_fetch_object($prev_value);
    $prev_url_task = $res_prev_value->url;

    $update  = mysqli_query($con, "UPDATE `it_dev_task_create` SET `url`='$taskUrl',`updated_on`='$updated_on' WHERE id = '$id'");

    $updated_url_create = mysqli_query($con, "SELECT `url` FROM it_dev_task_create WHERE id = '$id'");
    $res = mysqli_fetch_object($updated_url_create);
    if ($update) {
        $insert = mysqli_query($con, "INSERT INTO `it_dev_task_history_new`(`task_id`, `field`, `previous_value`, `current_value`, modify_by, `date`) VALUES ('$id','URL','$prev_url_task','$taskUrl','$assigned_by','$updated_on')");
        if ($insert) {
            $lastId = mysqli_insert_id($con);
            $row = mysqli_query($con, "SELECT * FROM it_dev_task_history_new WHERE task_id = $id");
            $row_count = mysqli_num_rows($row);

            $updated_field = mysqli_query($con, "SELECT h.*,em.fullname as modifiedby FROM it_dev_task_history_new as h LEFT JOIN mstr_emp AS em ON em.id = h.modify_by WHERE h.id = '$lastId'");
            $res_updated_field = mysqli_fetch_object($updated_field);
            $date = date('d-m-Y h:i A',strtotime($res_updated_field->date));
        }
    }
    $response = (array("status" => 1,"data" => $res_updated_field, "serialno" => $row_count, "date" => $date));
    echo json_encode($response);
}

// Update Task Assignee
if (isset($_POST["assignSubmit"])) {
    $id             = $_POST['taskid'];
    $assigned_by    = $_SESSION['ERP_SESS_ID'];
    $taskAssignee   = $_POST['taskAssignee'];
    $date           = date('Y-m-d H:i:s');

    $prev_value = mysqli_query($con, "SELECT a.assigned_to,e.fullname FROM it_dev_task_create as a LEFT JOIN mstr_emp AS e ON e.id = a.assigned_to WHERE a.id = '$id' ORDER BY a.id DESC LIMIT 1");
    $res_prev_value = mysqli_fetch_object($prev_value);
    $prev_assigned_task = $res_prev_value->fullname;

    $current_value = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$taskAssignee'");
    $res_current_value = mysqli_fetch_object($current_value);
    $current_assigned_task = $res_current_value->fullname;

    $update  = mysqli_query($con, "UPDATE `it_dev_task_create` SET `assigned_to`='$taskAssignee',`updated_on`='$date' WHERE id = '$id'");

    if ($update) {
        $insert = mysqli_query($con, "INSERT INTO `it_dev_task_history_new`(`task_id`, `field`, `previous_value`, `current_value`, modify_by, `date`) VALUES ('$id','Assignee','$prev_assigned_task','$current_assigned_task','$assigned_by','$date')");
        if ($insert) {
            $lastId = mysqli_insert_id($con);
            $row = mysqli_query($con, "SELECT * FROM it_dev_task_history_new WHERE task_id = $id");
            $row_count = mysqli_num_rows($row);

            $update_assignee = mysqli_query($con, "SELECT a.*,em.fullname as modifiedby
            FROM it_dev_task_history_new AS a
            LEFT JOIN mstr_emp AS em ON em.id = a.modify_by 
            WHERE a.task_id = '$id' AND a.id = '$lastId'");
            $res_update_assignee = mysqli_fetch_object($update_assignee);
            $dateFormat = date('d-m-Y h:i A',strtotime($res_update_assignee->date));
        }
    }
    $response = (array("status" => 1,"data" => $res_update_assignee, "serialno" => $row_count, "date" => $dateFormat));
    echo json_encode($response);
}

// Update Task Reporter
if (isset($_POST["reportSubmit"])) {
    $id             = $_POST['taskid'];
    $assigned_by    = $_SESSION['ERP_SESS_ID'];
    $taskReporter   = $_POST['taskReporter'];
    $date           = date('Y-m-d H:i:s');

    $prev_value = mysqli_query($con, "SELECT a.reporter,e.fullname FROM it_dev_task_create as a LEFT JOIN mstr_emp AS e ON e.id = a.reporter WHERE a.id = '$id' ORDER BY a.id DESC LIMIT 1");
    $res_prev_value = mysqli_fetch_object($prev_value);
    $prev_reporter_task = $res_prev_value->fullname;

    $current_value = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$taskReporter'");
    $res_current_value = mysqli_fetch_object($current_value);
    $current_reporter_task = $res_current_value->fullname;

    $update  = mysqli_query($con, "UPDATE `it_dev_task_create` SET `reporter`='$taskReporter',`updated_on`='$date' WHERE id = '$id'");

    if ($update) {
        $insert = mysqli_query($con, "INSERT INTO `it_dev_task_history_new`(`task_id`, `field`, `previous_value`, `current_value`, modify_by, `date`) VALUES ('$id','Reporter','$prev_reporter_task','$current_reporter_task','$assigned_by','$date')");
        if ($insert) {
            $lastId = mysqli_insert_id($con);
            $row = mysqli_query($con, "SELECT * FROM it_dev_task_history_new WHERE task_id = $id");
            $row_count = mysqli_num_rows($row);

            $update_reporter = mysqli_query($con, "SELECT a.*,emp.fullname as reporter
            FROM it_dev_task_history_new AS a
            LEFT JOIN mstr_emp AS emp ON emp.id = a.reporter
            WHERE a.task_id = '$id' AND a.id = '$lastId'");
            $res_update_reporter = mysqli_fetch_object($update_reporter);
            $dateFormat = date('d-m-Y h:i A',strtotime($res_update_reporter->date));
        }
    }
    $response = (array("status" => 1,"data" => $res_update_reporter, "serialno" => $row_count, "date" => $dateFormat));
    echo json_encode($response);
}

// Update Task Exp Start Date
if (isset($_POST["expStartdateSubmit"])) {
$id                 = $_POST['taskid'];
    $assigned_by    = $_SESSION['ERP_SESS_ID'];
    $taskExpStartdate  = $_POST['taskExpStartdate'];
    $date           = date('Y-m-d H:i:s');

    $prev_value = mysqli_query($con, "SELECT `exp_start_date` FROM it_dev_task_create WHERE id = '$id' ORDER BY id DESC LIMIT 1");
    $res_prev_value = mysqli_fetch_object($prev_value);
    $prev_exp_start_date_task = $res_prev_value->exp_start_date;

    $update  = mysqli_query($con, "UPDATE `it_dev_task_create` SET `exp_start_date`='$taskExpStartdate',`updated_on`='$date' WHERE id = '$id'");

    if ($update) {
        $insert = mysqli_query($con, "INSERT INTO `it_dev_task_history_new`(`task_id`, `field`, `previous_value`, `current_value`, modify_by, `date`) VALUES ('$id','Exp Start Date','$prev_exp_start_date_task','$taskExpStartdate','$assigned_by','$date')");
        if ($insert) {
            $lastId = mysqli_insert_id($con);
            $row = mysqli_query($con, "SELECT * FROM it_dev_task_history_new WHERE task_id = $id");
            $row_count = mysqli_num_rows($row);

            $updated_field = mysqli_query($con, "SELECT h.*,em.fullname as modifiedby FROM it_dev_task_history_new as h LEFT JOIN mstr_emp AS em ON em.id = h.modify_by WHERE h.id = '$lastId'");
            $res_updated_field = mysqli_fetch_object($updated_field);
            $dateFormat = date('d-m-Y h:i A',strtotime($res_updated_field->date));
        }
    }
    $response = (array("status" => 1,"data" => $res_updated_field, "serialno" => $row_count, "date" => $dateFormat));
    echo json_encode($response);
}

// Update Task Exp End Date
if (isset($_POST["expEnddateSubmit"])) {
    $id             = $_POST['taskid'];
    $assigned_by    = $_SESSION['ERP_SESS_ID'];
    $taskExpEndDate    = $_POST['taskExpEnddate'];
    $date           = date('Y-m-d H:i:s');

    $prev_value     = mysqli_query($con, "SELECT `exp_end_date` FROM it_dev_task_create WHERE id = '$id' ORDER BY id DESC LIMIT 1");
    $res_prev_value = mysqli_fetch_object($prev_value);
    $prev_exp_end_date_task = $res_prev_value->exp_end_date;

    $update  = mysqli_query($con, "UPDATE `it_dev_task_create` SET `exp_end_date`='$taskExpEndDate',`updated_on`='$date' WHERE id = '$id'");

    if ($update) {
        $insert = mysqli_query($con, "INSERT INTO `it_dev_task_history_new`(`task_id`, `field`, `previous_value`, `current_value`, modify_by, `date`) VALUES ('$id','Exp End Date','$prev_exp_end_date_task','$taskExpEndDate','$assigned_by','$date')");
        if ($insert) {
            $lastId = mysqli_insert_id($con);
            $row = mysqli_query($con, "SELECT * FROM it_dev_task_history_new WHERE task_id = $id");
            $row_count = mysqli_num_rows($row);

            $updated_field = mysqli_query($con, "SELECT h.*,em.fullname as modifiedby FROM it_dev_task_history_new as h LEFT JOIN mstr_emp AS em ON em.id = h.modify_by WHERE h.id = '$lastId'");
            $res_updated_field = mysqli_fetch_object($updated_field);
            $dateFormat = date('d-m-Y h:i A',strtotime($res_updated_field->date));
        }
    }
    $response = (array("status" => 1,"data" => $res_updated_field, "serialno" => $row_count, "date" => $dateFormat));
    echo json_encode($response);
}
// Update Task Status
if (isset($_POST["statusSubmit"])) {
    $id             = $_POST['taskid'];
    $assigned_by    = $_SESSION['ERP_SESS_ID'];
    $taskStatus     = $_POST['taskStatus'];
    $date           = date('Y-m-d H:i:s');

    $prev_value = mysqli_query($con, "SELECT `status` FROM it_dev_task_create WHERE id = '$id'");
    $res_prev_value = mysqli_fetch_object($prev_value);
    
    if($res_prev_value->status == '0') {
        $prev_status_task = "TO DO";
    } elseif ($res_prev_value->status == '1') {
        $prev_status_task = "Completed";
    } elseif ($res_prev_value->status == '2') {
        $prev_status_task = "Inprogress";
    } elseif ($res_prev_value->status == '3') {
        $prev_status_task = "Hold";
    } elseif ($res_prev_value->status == '4') {
        $prev_status_task = "Confirmation Pending";
    }

    if($taskStatus == '0') {
        $current_status_task = "TO DO";
    } elseif ($taskStatus == '1') {
        $current_status_task = "Completed";
    } elseif ($taskStatus == '2') {
        $current_status_task = "Inprogress";
    } elseif ($taskStatus == '3') {
        $current_status_task = "Hold";
    } elseif ($taskStatus == '4') {
        $current_status_task = "Confirmation Pending";
    }

    if ($taskStatus == "2" && $res_prev_value->status == '0') {
        $update_start_date_inprogess = mysqli_query($con, "UPDATE `it_dev_task_create` SET `start_date`='$date' WHERE id = '$id'");
    }

    if ($taskStatus == "1") {
        $update_end_date_completed = mysqli_query($con, "UPDATE `it_dev_task_create` SET `end_date`='$date' WHERE id = '$id'");
    }

    $update  = mysqli_query($con, "UPDATE `it_dev_task_create` SET `status`='$taskStatus',`updated_on`='$date' WHERE id = '$id'");

    if ($update) {
        $insert = mysqli_query($con, "INSERT INTO `it_dev_task_history_new`(`task_id`, `field`, `previous_value`, `current_value`, modify_by, `date`) VALUES ('$id','Status','$prev_status_task','$current_status_task','$assigned_by','$date')");
        if ($insert) {
            $lastId = mysqli_insert_id($con);
            $row = mysqli_query($con, "SELECT * FROM it_dev_task_history_new WHERE task_id = $id");
            $row_count = mysqli_num_rows($row);

            $updated_field = mysqli_query($con, "SELECT h.*,em.fullname as modifiedby FROM it_dev_task_history_new as h LEFT JOIN mstr_emp AS em ON em.id = h.modify_by WHERE h.id = '$lastId'");
            $res_updated_field = mysqli_fetch_object($updated_field);
            $dateFormat = date('d-m-Y h:i A',strtotime($res_updated_field->date));
        }
    }
    $response = (array("status" => 1,"data" => $res_updated_field, "serialno" => $row_count, "date" => $dateFormat));
    echo json_encode($response);
}

// Update Task Attachment
if (isset($_POST["attachmentSubmit"])) {
    $response = [];
    $tid            = $_POST['taskid'];
    $assigned_by    = $_SESSION['ERP_SESS_ID'];
    $updated_on     = date('Y-m-d H:i:s');

    $file           = pathinfo($_FILES['attachment']['name'], PATHINFO_FILENAME);
    $extension      = pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION);
    if($_FILES['attachment']['name']=='') {
        $attachment =  '';
        } else {
        $attachment = $file.'-'.time().'.'.$extension;
        }
    $target         = "attachment/";
    $target         = $target . $attachment;
    $pic            = ($_FILES['attachment']['name']);

    $prev_value     = mysqli_query($con, "SELECT `attachment` FROM it_dev_task_create WHERE id = '$tid'");
    $res_prev_value = mysqli_fetch_object($prev_value);
    $prev_attachment = $res_prev_value->attachment;

    $update         = mysqli_query($con, "UPDATE `it_dev_task_create` SET `attachment`='$attachment',`updated_on`='$updated_on' WHERE id = '$tid'");
    if ($update) {
        move_uploaded_file($_FILES['attachment']['tmp_name'], $target);
        $insert     = mysqli_query($con, "INSERT INTO `it_dev_task_history_new`(`task_id`, `field`, `previous_value`, `current_value`, modify_by, `date`) VALUES ('$tid','Attachment','$prev_attachment','$attachment','$assigned_by','$updated_on')");
        if ($insert) {
            $lastId = mysqli_insert_id($con);
            $row    = mysqli_query($con, "SELECT * FROM it_dev_task_history_new WHERE task_id = $id");
            $row_count = mysqli_num_rows($row);

            $updated_field = mysqli_query($con, "SELECT h.*,em.fullname as modifiedby FROM it_dev_task_history_new as h LEFT JOIN mstr_emp AS em ON em.id = h.modify_by WHERE h.id = '$lastId'");
            $res_updated_field = mysqli_fetch_object($updated_field);
            $dateFormat = date('d-m-Y h:i A',strtotime($res_updated_field->date));
        }
    }
    $response = (array("status" => 1,"data" => $res_updated_field, "msg" => $msg, "serialno" => $row_count, "date" => $dateFormat));
    echo json_encode($response);
}
// Insert Task Admin changes
if (isset($_POST["updateAdminTask"])) {
    $task_id        = $_POST['taskId'];
    $modify_by      = $_SESSION['ERP_SESS_ID'];
    $assigned_to    = $_POST['assigned_to'];
    $reporter       = $_POST['reporter'];
    $start_date     = $_POST['start_date'];
    $exp_end_date       = $_POST['exp_end_date'];
    $status         = $_POST['status'];
    $updated_on     = date('Y-m-d H:i:s');

    $update_admin_changes = mysqli_query($con, "UPDATE `it_dev_task_create` SET `assigned_to`='$assigned_to',`reporter`='$reporter',`start_date`='$start_date',`exp_end_date`='$exp_end_date',`status`='$status', `updated_on`='$updated_on' WHERE id = '$task_id'");

    $insert_history = mysqli_query($con, "INSERT INTO `it_dev_task_history`(`task_id`, `assigned_to`, `reporter`, `start_date`, `exp_end_date`, `status`, `modify_by`) VALUES ('$task_id','$assigned_to','$reporter','$start_date','$exp_end_date','$status','$modify_by')");

    if ($insert_history) {
        echo '<script> window.location = "view_task.php?id='.$task_id.'";
        </script>';
    }
}
// Add Admin
if (isset($_POST["addAdminSubmit"])) {
    $emp_id  = $_POST['emp_id'];
    $check   = mysqli_query($con, "SELECT emp_id FROM it_dev_task_admin_master");
    $res     = mysqli_fetch_object($check);
    if ($res->emp_id == $emp_id) {
        $msg = "This employee already exist";
        echo '<script> window.location = "add_task_admin_master.php?msg='.$msg.'";
        </script>';
    } else {
        $insert_admin = mysqli_query($con, "INSERT INTO `it_dev_task_admin_master` (`emp_id`) VALUES ('$emp_id')");
    }

    if ($insert_admin) {
        $msg = "Admin added successfully";
        echo '<script> window.location = "task_admin_master_list.php?msg='.$msg.'";
        </script>';
    } else {
        echo "<script>
        alert('Unsuccessfull in entering field...retry again');
        window.location.href='add_task_admin_master.php';
        </script>";
    }
}

// Delete Admin
if (isset($_POST["adminDelete"])) {
   $id = $_POST['id'];
   $delete = mysqli_query($con, "DELETE FROM `it_dev_task_admin_master` WHERE id='$id'");
   echo $delete;
}
// Add Reporter
if (isset($_POST["addReporterSubmit"])) {
    $emp_id  = $_POST['emp_id'];
    $check   = mysqli_query($con, "SELECT emp_id FROM it_dev_task_reporter_master");
    $res     = mysqli_fetch_object($check);
    if ($res->emp_id == $emp_id) {
        $msg = "This employee already exist";
        echo '<script> window.location = "add_task_reporter_master.php?msg='.$msg.'";
        </script>';
    } else {
        $insert_admin = mysqli_query($con, "INSERT INTO `it_dev_task_reporter_master` (`emp_id`) VALUES ('$emp_id')");
    }

    if ($insert_admin) {
        $msg = "Admin added successfully";
        echo '<script> window.location = "task_reporter_master_list.php?msg='.$msg.'";
        </script>';
    } else {
        echo "<script>
        alert('Unsuccessfull in entering field...retry again');
        window.location.href='add_task_reporter_master.php';
        </script>";
    }
}

// Delete Admin
if (isset($_POST["reporterDelete"])) {
   $id      = $_POST['id'];
   $delete  = mysqli_query($con, "DELETE FROM `it_dev_task_reporter_master` WHERE id='$id'");
   echo $delete;
}

// Update status on Task list
if (isset($_POST["valueSelectedStatus"])) {
    $status_id          = $_POST["valueSelectedStatus"];
    $id                 = $_POST["task_id"];
    $updated_on         = date('Y-m-d H:i:s');
    $update             = mysqli_query($con, "UPDATE `it_dev_task_create` SET `status`='$status_id',`updated_on`='$updated_on' WHERE id = '$id'");
    $getUpdatedStatus   = mysqli_query($con, "SELECT * FROM it_dev_task_create WHERE id = '$id'");
    $res = mysqli_fetch_object($getUpdatedStatus);
    print_r($res->status);
}

// Filter Task List
if (isset($_POST["intValue"])) {
    $table      = '';
    $tabId      = $_POST["intValue"];
    $fromDate   = $_POST["fromDate"];
    $toDate     = $_POST["toDate"];
    $assignee   = $_POST["assignee"];
    $reporter   = $_POST["reporter"];
    $task_type  = $_POST["task_type"];

    $wherecon="";
    if ($assignee == 'null') {
        $wherecon .= "";
    } else {
        $searchData = explode(",", $assignee);
        $searchValues = "'" . implode("', '", $searchData) . "'";
        $wherecon .=" AND i.assigned_to IN (".$searchValues.") ";
    }

    if ($reporter == 'null') {
        $wherecon .= "";
    } else {
    $reportData = explode(",", $reporter);
    $reportValues = "'" . implode("', '", $reportData) . "'";
    $wherecon .=" AND i.reporter IN (".$reportValues.") ";
    }
    
    if ($task_type) {
        $wherecon .=" AND i.task_type='".$task_type."' ";
    }

    if ($fromDate && $toDate) {
        $date1 = date("Y-m-d", strtotime($fromDate));
        $date2 = date("Y-m-d", strtotime($toDate));
        $wherecon .="  AND DATE(i.start_date) BETWEEN '$date1' AND '$date2' ";
    }

    if ($tabId == '12') {
        if ($fromDate != '' || $toDate != '' || ($assignee != '' && $assignee != 'null') || ($reporter != '' && $reporter != 'null') || $task_type != '') {
            $query  = mysqli_query($con, "SELECT i.*,m.fullname,e.fullname as assigned 
            FROM it_dev_task_create as i 
            LEFT JOIN mstr_emp as m on i.assigned_to = m.id 
            LEFT JOIN mstr_emp as e on i.reporter = e.id
            WHERE i.status <> '' ".$wherecon." ORDER BY i.id DESC");
        } else {
            $query  = mysqli_query($con, "SELECT i.*,m.fullname,e.fullname as assigned FROM it_dev_task_create as i LEFT JOIN mstr_emp as m on i.assigned_to = m.id LEFT JOIN mstr_emp as e on i.reporter = e.id ORDER BY i.id DESC");
        } 
    } elseif ($tabId == '11') {    
        if ($fromDate != '' || $toDate != '' || ($assignee != '' && $assignee != 'null') || ($reporter != '' && $reporter != 'null') || $task_type != '') {
            $query  = mysqli_query($con, "SELECT i.*,m.fullname,e.fullname as assigned 
            FROM it_dev_task_create as i 
            LEFT JOIN mstr_emp as m on i.assigned_to = m.id 
            LEFT JOIN mstr_emp as e on i.reporter = e.id
            WHERE i.assigned_by = '".$_SESSION['ERP_SESS_ID']."' AND i.status='0' ".$wherecon." ORDER BY i.id DESC");
        } else {
            $query  = mysqli_query($con, "SELECT i.*,m.fullname,e.fullname as assigned FROM it_dev_task_create as i LEFT JOIN mstr_emp as m on i.assigned_to = m.id LEFT JOIN mstr_emp as e on i.reporter = e.id WHERE i.assigned_to = '".$_SESSION['ERP_SESS_ID']."' AND i.status='0' ORDER BY i.id DESC");
        }         
    } else {
        if ($fromDate != '' || $toDate != '' || $assignee != '' || $reporter != '' || $task_type != '') {
            $query  = mysqli_query($con, "SELECT i.*,m.fullname,e.fullname as assigned 
            FROM it_dev_task_create as i 
            LEFT JOIN mstr_emp as m on i.assigned_to = m.id 
            LEFT JOIN mstr_emp as e on i.reporter = e.id
            WHERE i.status='".$tabId."' ".$wherecon." ORDER BY i.id DESC");
        } else {
            $query  = mysqli_query($con, "SELECT i.*,m.fullname,e.fullname as assigned  FROM it_dev_task_create as i LEFT JOIN mstr_emp as m on i.assigned_to = m.id LEFT JOIN mstr_emp as e on i.reporter = e.id WHERE i.status='".$tabId."' ORDER BY i.id DESC");
        }
    }
    
    $table.='<div id="tab'.$tabId.'" class="tab-pane fade in active">
    <div class="col-12 table-responsive">
        <table class="table table-striped table-bordered table-hover" id="taskTable'.$tabId.'">
            <thead class="bg-dark">
            <tr class="bg-dark">
                <th>#</th>
                <th>Task ID</th>
                <th>Type</th>
                <th>Title</th>
                <th>Status</th>
                <th>Assignee</th>
                <th>Exp Start Date</th>
                <th>Exp End Date</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Reporter</th>
            </tr>
            </thead><tbody>';
    $i = 1;
    $today = date('d-m-Y');
    $taskType = '';
    while ($res  = mysqli_fetch_object($query)) {

        $fetch_status       = mysqli_query($con, "SELECT * FROM it_dev_task_status WHERE status_no = '".$res->status."'");
        while ($res_fetch_status   = mysqli_fetch_object($fetch_status)) {

        if($res->task_type == '1') {
            $taskType = "New";
        } elseif ($res->task_type == '2') {
            $taskType = "Modification";
        } elseif ($res->task_type == '3') {
            $taskType = "Rectification";
        }

        if($res->status == '0') {
            $statusfetch = "To do";
        } elseif ($res->status == '1') {
            $statusfetch = "Done";
        } elseif ($res->status == '2') {
            $statusfetch = "Inprogress";
        } elseif ($res->status == '3') {
            $statusfetch = "Hold";
        } elseif ($res->status == '4') {
            $statusfetch = "Confirmation Pending";
        }
        
        if($res->exp_start_date == '0000-00-00') {
            $expStartDate = '';
        } else {
            $expStartDate = date("d-m-Y", strtotime($res->exp_start_date));
        }

        if(empty($res->exp_end_date) || $res->exp_end_date == '0000-00-00') {
            $expEndDate = '';
        } else {
            $expEndDate = date("d-m-Y", strtotime($res->exp_end_date));
        }
        if(empty($res->start_date) || $res->start_date == '0000-00-00') {
            $startDate = '';
        } else {
            $startDate = date("d-m-Y", strtotime($res->start_date));
        }
        if(empty($res->end_date) || $res->end_date == '0000-00-00') {
            $endDate = '';
        } else {
            $endDate = date("d-m-Y", strtotime($res->end_date));
        }

        
       $expDate =  date_create($expEndDate);
       $todayDate = date_create($today);
         
        if ($res->status == '2' || $res->status == '3') {
            if($expDate < $todayDate) {
                $clr = 'red';
            } else {
                $clr = '';
            }
        } else {
            $clr = '';
        }

    $table .='<tr>
        <td>'.$i++.'</td>
        <td><a href="view_task.php?id='.$res->id.'">'.$res->task_id.'</a></td>
        <td>'.$taskType.'</td>
        <td>'.$res->title.'</td>
        <td style="color: '.$res_fetch_status->color.';"><b class="changeStatus">'.$statusfetch.'</b></td>
        <td>'.$res->fullname.'</td>
        <td>'.$expStartDate.'</td>
        <td style="color: '.$clr.';">'.$expEndDate.'</td>
        <td>'.$startDate.'</td>
        <td>'.$endDate.'</td>
        <td>'.$res->assigned.'</td>
    </tr>';
        }
    }
    $table .='</tbody></table></div></div>';
    echo $table;
}
?>