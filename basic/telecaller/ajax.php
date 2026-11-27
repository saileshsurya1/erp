<?php require_once('../config.php'); ?>

<?php
  
  $state = $_POST['state_id'];
  $state_data = mysqli_query($con,"SELECT * FROM prj_district WHERE sid = $state AND `status` = '1'");
  
  while ($state = mysqli_fetch_array(
          $state_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $state["id"];
  ?>"><?php echo $state['distname']?></option>

<?php 
  endwhile; 

?>
<?php
  
  $dist = $_POST['dist_id'];
  $dist_data = mysqli_query($con,"SELECT * FROM prj_block WHERE did = $dist AND status = '1'");
  
  while ($dist = mysqli_fetch_array(
          $dist_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $dist["id"];
  ?>"><?php echo $dist['blockname']?></option>

<?php 
  endwhile; 

?>    
<?php
  
  $block = $_POST['block_id'];
  $block_data = mysqli_query($con,"SELECT * FROM prj_gpanchayat WHERE bid = $block AND status = '1'");
  
  while ($block = mysqli_fetch_array(
          $block_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $block["id"];
  ?>"><?php echo $block['gpname']?></option>

<?php 
  endwhile; 

?>    
<?php
  
  $gp = $_POST['gp_id'];
  $gp_data = mysqli_query($con,"SELECT * FROM prj_village WHERE gid = $gp AND status = '1'");
  
  while ($gp = mysqli_fetch_array(
          $gp_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $gp["id"];
  ?>"><?php echo $gp['villagename']?></option>

<?php 
  endwhile; 

?>    
<?php
  
  $vill = $_POST['vill_id'];
  $vill_data = mysqli_query($con,"SELECT * FROM prj_habitat WHERE vid = $vill AND status = '1'");
  
  while ($vill = mysqli_fetch_array(
          $vill_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $vill["id"];
  ?>"><?php echo $vill['habitatname']?></option>

<?php 
  endwhile; 

?>    