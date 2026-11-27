<?php require_once('../config.php'); ?>

<?php
  
  $level_id = $_POST['level_id'];
  $level_data = mysqli_query($con,"SELECT x.*,y.*,x.id AS l_id 
  FROM main_position_master x,main_add_official_contacts y WHERE y.level = '$level_id' AND x.id=y.position_id GROUP BY y.position_id");
  
  while ($level = mysqli_fetch_array(
          $level_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $level["l_id"];
  ?>"><?php echo $level['position_name']?></option>

<?php 
  endwhile; 

?>
<?php
 
  $level = $_POST['level'];
  $position_name = $_POST['position_id'];
  $state_data = mysqli_query($con,"SELECT x.*,y.*,x.id AS s_id FROM prj_state x,main_add_official_contacts y WHERE
   y.level = '$level' AND x.id=y.state_id AND y.position_id = '$position_name' GROUP BY y.state_id");
  
  while ($state = mysqli_fetch_array(
          $state_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $state["s_id"];
  ?>"><?php echo $state['sname']?></option>

<?php 
  endwhile; 
  
?>
<?php
 
 $level_name = $_POST['level_name'];
 $position = $_POST['position'];
 $state_id = $_POST['state_id'];
 $dist_data = mysqli_query($con,"SELECT x.*,y.*,x.id AS d_id FROM prj_district x,main_add_official_contacts y WHERE
  y.level = '$level_name' AND x.id=y.dist_id AND y.position_id = '$position' AND y.state_id = '$state_id' GROUP BY y.dist_id");
 
 while ($dist = mysqli_fetch_array(
         $dist_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $dist["d_id"];
 ?>"><?php echo $dist['distname']?></option>

<?php 
 endwhile; 
 
?>
<?php
 
 $level_dis = $_POST['level_dis'];
 $position_dis = $_POST['position_dis'];
 $state_dis = $_POST['state_dis'];
 $dist_id = $_POST['dist_id'];
 $block_data = mysqli_query($con,"SELECT x.*,y.*,x.id AS b_id FROM prj_block x,main_add_official_contacts y WHERE
  y.level = '$level_dis' AND x.id=y.block_id AND y.position_id = '$position_dis' AND y.state_id = '$state_dis'
  AND y.dist_id = '$dist_id' GROUP BY y.block_id");
 
 while ($block = mysqli_fetch_array(
         $block_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $block["b_id"];
 ?>"><?php echo $block['blockname']?></option>

<?php 
 endwhile; 
 
?>
<?php
 
 $level_block = $_POST['level_block'];
 $position_block = $_POST['position_block'];
 $state_block = $_POST['state_block'];
 $dist_block = $_POST['dist_block'];
 $block_id = $_POST['block_id'];
 $gp_data = mysqli_query($con,"SELECT x.*,y.*,x.id AS g_id FROM prj_gpanchayat x,main_add_official_contacts y WHERE
  y.level = '$level_block' AND x.id=y.gp_id AND y.position_id = '$position_block' AND y.state_id = '$state_block'
  AND y.dist_id = '$dist_block' AND y.block_id = '$block_id' GROUP BY y.gp_id");
 
 while ($gp = mysqli_fetch_array(
         $gp_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $gp["g_id"];
 ?>"><?php echo $gp['gpname']?></option>

<?php 
 endwhile; 
 
?>
<?php
 
 $level_gp = $_POST['level_gp'];
 $position_gp = $_POST['position_gp'];
 $state_gp = $_POST['state_gp'];
 $dist_gp = $_POST['dist_gp'];
 $block_gp = $_POST['block_gp'];
 $gp_id = $_POST['gp_id'];
 $vill_data = mysqli_query($con,"SELECT x.*,y.*,x.id AS v_id FROM prj_village x,main_add_official_contacts y WHERE
  y.level = '$level_gp' AND x.id=y.vill_id AND y.position_id = '$position_gp' AND y.state_id = '$state_gp' AND y.dist_id = '$dist_gp' 
  AND y.block_id = '$block_gp' AND y.gp_id = '$gp_id' GROUP BY y.vill_id");
 
 while ($vill = mysqli_fetch_array(
         $vill_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $vill["v_id"];
 ?>"><?php echo $vill['villagename']?></option>

<?php 
 endwhile; 
 
?>
<?php
 
 $level_vill = $_POST['level_vill'];
 $position_vill = $_POST['position_vill'];
 $state_vill = $_POST['state_vill'];
 $dist_vill = $_POST['dist_vill'];
 $block_vill = $_POST['block_vill'];
 $block_vill = $_POST['block_vill'];
 $gp_vill = $_POST['gp_vill'];
 $vill_id = $_POST['vill_id'];
 $hb_data = mysqli_query($con,"SELECT x.*,y.*,x.id AS h_id FROM prj_habitat x,main_add_official_contacts y WHERE
  y.level = '$level_vill' AND x.id=y.habitat AND y.position_id = '$position_vill' AND y.state_id = '$state_vill'
  AND y.dist_id = '$dist_vill' AND y.block_id = '$block_vill' AND y.gp_id = '$gp_vill' AND y.vill_id = '$vill_id' GROUP BY y.habitat");
 
 while ($hb = mysqli_fetch_array(
         $hb_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $hb["h_id"];
 ?>"><?php echo $hb['habitatname']?></option>

<?php 
 endwhile; 
 
?>

