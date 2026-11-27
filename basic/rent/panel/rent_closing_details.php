<?php
require_once('../../config.php');

if (isset($_POST['submit'])) {
    $rent_details_id = $_POST['rentid'];
    //echo "<script>alert('$rent_details_id');</script>";
    //exit();
    $message = $_POST['message'];
    $created_by = $_POST['created_by'];
    $closed_date = date('Y-m-d H:i:s');
    $status = 3;
    $result = mysqli_query($con, "UPDATE `rent_entry_details` SET `status`='3' WHERE `id` = '$rent_details_id'");

    if ($result) {     
        $qry = mysqli_query($con, "INSERT INTO `rent_details_approval_history`(`rent_details_id`, `created_by`, `message`, `closed_date`, `status`) VALUES ('$rent_details_id','$created_by','$message','$closed_date','$status')");
        if($qry){
            header('location:mng_renw_rent_report.php');
        }
    } else {
        echo "error";
    }
}
?>
