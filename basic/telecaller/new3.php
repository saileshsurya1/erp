<?php require_once('../config.php'); ?>
<?php
 
 $level_data = $_POST['level_for_name'];
 ?>


<?php
 if($level_data = 'Block'){
        $level_data = $_POST['level_for_name'];
        $position_data = $_POST['position_for_name'];
        $state_data = $_POST['state_for_name'];
        $dist_data = $_POST['dist_for_name'];
        $block_data = $_POST['block_for_name'];

$dist_data3 = mysqli_query($con,"SELECT y.name,y.email, y.contact, y.alt_contact FROM main_add_official_contacts_history y,main_add_official_contacts x WHERE
 x.id=y.contact_h_id AND y.status='1' AND x.position_id='$position_data' AND x.level='$level_data' AND x.state_id='$state_data' AND x.dist_id='$dist_data' AND x.block_id='$block_data'");
 echo "SELECT y.name,y.email, y.contact, y.alt_contact FROM main_add_official_contacts_history y,main_add_official_contacts x WHERE
  x.id=y.contact_h_id AND y.status='1' AND x.position_id='$position_data' AND x.level='$level_data' AND x.state_id='$state_data'AND x.dist_id='$dist_data'AND x.block_id='$block_data'";

 while ($dist3 = mysqli_fetch_array(
         $dist_data3,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $dist3["name"];
 ?>"><?php echo $dist3['name']?></option>

<?php 
 endwhile; 
}?>
