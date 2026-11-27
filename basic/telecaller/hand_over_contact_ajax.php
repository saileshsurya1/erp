<?php require_once('../config.php'); ?>

<?php
  
  $contact_hv1 = $_POST['contact_hv1'];
  $data_project_ass = mysqli_query($con,"SELECT * FROM main_contact_assign_project WHERE `id`='$contact_hv1' AND staus = 1");
  while($row1=mysqli_fetch_array($data_project_ass)){
      $contact_id_c = $row1['contact_id'];
      
  }

  $state_data = mysqli_query($con,"select * from `main_officer_contact` where id != '$contact_id_c' and status='1' GROUP by add_officer_contact_id");
  
  while ($state = mysqli_fetch_array(
          $state_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $state["id"];
  ?>"><?php echo $state['name']?></option>

<?php 
  endwhile; 

?>