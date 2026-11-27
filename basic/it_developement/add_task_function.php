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
    if(move_uploaded_file($_FILES['attachment']['tmp_name'], $target)) {
        echo "The file ". basename( $_FILES['attachment']['name']). " has been uploaded, and your information has been added to the directory";
    }
    //  else {
    //     echo "Sorry, there was a problem uploading your file.";
    // }

    $insert_query   = mysqli_query($con, "INSERT INTO `it_dev_task_create` (`task_id`, `title`, `description`,`attachment`,`url`,`assigned_by`,`assigned_to`,`reporter`,`task_type`,`status`,`created_on`,`exp_start_date`,`exp_end_date`) VALUES ('$task_id','$title', '$description','$attachment','$url','$assigned_by','$assigned_to','$reporter','$task_type','$status','$created_on','$exp_start_date','$exp_end_date')");

    if ($insert_query) {
        $msg = "Task added Successfully";
        echo '<script> window.location = "task_list.php?msg='.$msg.'";
        </script>';
    } else {
        $msg = "Unsuccessful in entering field...retry again";
        echo '<script> window.location = "add_task.php?msg='.$msg.'";
        </script>';
    }
}
?>