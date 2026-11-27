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
 ?>
<?php
  $query = ("SELECT y.name FROM 
  main_add_official_contacts_history y,main_add_official_contacts x WHERE 
  x.id=y.contact_h_id AND y.status='1' AND y.status_list = 0");
  if('$dist_data'){
     $query.='AND x.state_id='.$state_data.'AND x.dist_id='.$dist_data.'AND x.position_id='.$position_data.'AND x.level='.$level_data;
     $data = mysqli_query($con,$query);
  }
  else if($vill_data)
  {
  $query.='AND x.state_id=$state_data AND x.dist_id=$dist_data 
  AND x.block_id = $block_data AND x.gp_id = $gp_data AND x.vill_id = $vill_data AND x.position_id=$position_data AND x.level=$level_data';
   $data = mysqli_query($con,$query);
  }
 
  else
  {
   $data = mysqli_query($con,$query);
  }
  while ($name = mysqli_fetch_array(
    $data,MYSQLI_ASSOC)):;
  ?>
<option value="<?php echo $name["name"];
 ?>"><?php echo $name['name']?></option>

<?php 
 endwhile; 
?>





