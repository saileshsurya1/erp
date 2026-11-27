<?php require_once('../config.php'); ?>
<?php
 
 $level_data = $_POST['level_for_name'];
 $position_data = $_POST['position_for_name'];
 $state_data = $_POST['state_for_name'];
 $dist_data = $_POST['dist_for_name'];
 $block_data = $_POST['block_for_name'];
 $gp_data = $_POST['gp_for_name'];
 $vill_data = $_POST['vill_for_name'];
 $habitat_data = $_POST['habitat_for_name'];
 $name_id = $_POST['name_id'];
 ?>
 <?php
 if($level_data = 'Habitat'){
 $dist_data = mysqli_query($con,"SELECT y.name,y.email, y.contact, y.alt_contact FROM 
 main_add_official_contacts_history y,main_add_official_contacts x WHERE
  x.id=y.contact_h_id AND y.status='1' AND x.position_id='$position_data' AND x.level='$level_data' AND x.state_id='$state_data'AND x.dist_id='$dist_data'AND x.block_id='$block_data'
  AND x.gp_id =  $gp_data AND x.vill_id = $vill_data AND x.habitat = $habitat_data AND y.name = '$name_id'");
 
 while ($dist = mysqli_fetch_array(
         $dist_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $dist["contact"];
 ?>"><?php echo $dist['contact']?></option>

<?php 
 endwhile; 
}?>
 <?php
 if($level_data = 'Village'){
//  $dist_data = mysqli_query($con,"SELECT y.name,y.email, y.contact, y.alt_contact FROM 
//  main_add_official_contacts_history y WHERE y.id= 
//  (SELECT MAX(z.id) FROM main_add_official_contacts x, main_add_official_contacts_history z WHERE 
//   x.id=z.contact_h_id AND z.status='1' AND x.position_id='$position_data' AND x.level='$level_data' AND x.state_id='$state_data'AND x.dist_id='$dist_data'AND x.block_id='$block_data'
//   AND x.gp_id =  $gp_data AND x.vill_id = $vill_data
//   GROUP by z.contact_h_id ORDER BY z.id)");

$dist_data = mysqli_query($con,"SELECT y.name,y.email, y.contact, y.alt_contact FROM 
main_add_official_contacts_history y,main_add_official_contacts x WHERE
 x.id=y.contact_h_id AND y.status='1' AND x.position_id='$position_data' AND x.level='$level_data' AND x.state_id='$state_data'AND x.dist_id='$dist_data'AND x.block_id='$block_data'
 AND x.gp_id =  $gp_data AND x.vill_id = $vill_data AND y.name = '$name_id'");
 
 while ($dist = mysqli_fetch_array(
         $dist_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $dist["contact"];
 ?>"><?php echo $dist['contact']?></option>

<?php 
 endwhile; 
}?>
 <?php
 if($level_data = 'Gram panchayat'){
 $dist_data = mysqli_query($con,"SELECT y.name,y.email, y.contact, y.alt_contact FROM 
 main_add_official_contacts_history y,main_add_official_contacts x WHERE 
  x.id=y.contact_h_id AND y.status='1' AND x.position_id='$position_data' AND x.level='$level_data' AND x.state_id='$state_data'AND x.dist_id='$dist_data'AND x.block_id='$block_data'
  AND x.gp_id =  $gp_data AND y.name = '$name_id'");
 
 while ($dist = mysqli_fetch_array(
         $dist_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $dist["contact"];
 ?>"><?php echo $dist['contact']?></option>

<?php 
 endwhile; 
}?>
<?php
 if($level_data = 'Block'){
 $dist_data = mysqli_query($con,"SELECT y.name,y.email, y.contact, y.alt_contact FROM 
 main_add_official_contacts_history y,main_add_official_contacts x WHERE
  x.id=y.contact_h_id AND y.status='1' AND x.position_id='$position_data' AND x.level='$level_data' AND x.state_id='$state_data'AND x.dist_id='$dist_data'AND x.block_id='$block_data'AND y.name = '$name_id'");
 
 while ($dist = mysqli_fetch_array(
         $dist_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $dist["contact"];
 ?>"><?php echo $dist['contact']?></option>

<?php 
 endwhile; 
}?>
 <?php
 if($level_data = 'District'){
        $level_data = $_POST['level_for_name'];
        $position_data = $_POST['position_for_name'];
        $state_data = $_POST['state_for_name'];
        $dist_data = $_POST['dist_for_name'];
        $name_id = $_POST['name_id'];
//  $dist_data = mysqli_query($con,"SELECT y.name,y.email, y.contact, y.alt_contact FROM 
//  main_add_official_contacts_history y WHERE y.id= 
//  (SELECT MAX(z.id) FROM main_add_official_contacts x, main_add_official_contacts_history z WHERE 
//   x.id=z.contact_h_id AND z.status='1' AND x.position_id='$position_data' AND x.level='$level_data' AND x.state_id='$state_data' AND x.dist_id='$dist_data' 
//   GROUP by z.contact_h_id ORDER BY z.id)");

$dist_data = mysqli_query($con,"SELECT y.name,y.email, y.contact, y.alt_contact FROM 
 main_add_official_contacts_history y,main_add_official_contacts x WHERE 
  x.id=y.contact_h_id AND y.status='1' AND x.position_id='$position_data' AND x.level='$level_data' AND x.state_id='$state_data' AND x.dist_id='$dist_data'
  AND y.name = '$name_id'");
 
 while ($dist = mysqli_fetch_array(
         $dist_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $dist["contact"];
 ?>"><?php echo $dist['contact']?></option>

<?php 
 endwhile; 
}
?>
 <?php
 if($level_data = 'State'){
 $dist_data = mysqli_query($con,"SELECT y.name,y.email, y.contact, y.alt_contact FROM 
 main_add_official_contacts_history y,main_add_official_contacts x WHERE
  x.id=y.contact_h_id AND y.status='1' AND x.position_id='$position_data' AND x.level='$level_data' AND x.state_id='$state_data'AND y.name = '$name_id'");
 
 while ($dist = mysqli_fetch_array(
         $dist_data,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $dist["contact"];
 ?>"><?php echo $dist['contact']?></option>

<?php 
 endwhile; 
}
?>


 

