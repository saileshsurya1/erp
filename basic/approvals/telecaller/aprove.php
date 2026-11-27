<?php require_once('../../config.php'); ?>
 <?php 
  $approve_id = $_POST['approve_data'];
  $reject_id = $_POST['reject_data'];
  $approve_by = $_POST['user_id'];
if($approve_id != ''){
$data_approve = mysqli_query($con,"SELECT name,email,contact,alt_contact,created_on FROM main_add_official_contacts WHERE `id`='$approve_id'");
          while($row1=mysqli_fetch_array($data_approve)){
              $name_old = $row1['name'];
              $email_old = $row1['email'];
              $contact_old = $row1['contact'];
              $alt_contact_old = $row1['alt_contact'];
              $created_on = $row1['created_on']; 
          }
          

$query2_update_list="UPDATE `main_add_official_contacts_history` SET `status_list` = '1'  WHERE `contact_h_id`='$approve_id'";

$sql2 = mysqli_query($con , $query2_update_list);

$query2_update="UPDATE `main_add_official_contacts_history` SET `status` = '1',`status_list` = 0 WHERE `name`='$name_old' AND `email` = '$email_old' AND `contact` = '$contact_old' AND `alt_contact` = '$alt_contact_old'
          AND `contact_h_id`='$approve_id'";

$sql2 = mysqli_query($con , $query2_update);

$query3="UPDATE `main_add_official_contacts` SET `approve_by`='$approve_by',`status` = 1 WHERE `id`='$approve_id'";

$sql3 = mysqli_query($con , $query3);
if($sql3) {
$msg="Approved Successfully.";

}
}
if($reject_id != ''){
    $approve_id = $_POST['reject_data'];
	$approve_by = $_POST['user_id'];
    $update_on = date('Y-m-d H:i:s');
	$data_reject = mysqli_query($con,"SELECT name,email,contact,alt_contact,created_on FROM main_add_official_contacts WHERE `id`='$approve_id'");
	while($row1=mysqli_fetch_array($data_reject)){
		$name_old = $row1['name'];
		$email_old = $row1['email'];
		$contact_old = $row1['contact'];
		$alt_contact_old = $row1['alt_contact'];
		$created_on = $row1['created_on']; 
	}
	$query2_reject="UPDATE `main_add_official_contacts_history` SET `status` = '3',`end_date` = '$update_on'  WHERE `name`='$name_old' AND `email` = '$email_old' AND `contact` = '$contact_old' AND `alt_contact` = '$alt_contact_old'
	AND `contact_h_id`='$approve_id'";

$sql2 = mysqli_query($con , $query2_reject);


	$query4="UPDATE `main_add_official_contacts` SET `approve_by`='$approve_by',`status` = 3 WHERE `id`='$approve_id'";
$sql4 = mysqli_query($con , $query4);
if($sql4) {
  $msg="Reject Successfully."; 
  
  }

}
 ?>