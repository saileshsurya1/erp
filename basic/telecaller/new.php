<?php require_once('../config.php'); ?>
<?php
 
 $level_data = $_POST['level_for_name'];
 ?>
<?php
 if($level_data = "Habitat"){
        $level_data = $_POST['level_for_name'];
        $position_data = $_POST['position_for_name'];
        $state_data = $_POST['state_for_name'];
        $dist_data = $_POST['dist_for_name'];
        $block_data = $_POST['block_for_name'];
        $gp_data = $_POST['gp_for_name'];
        $vill_data = $_POST['vill_for_name'];
        $habitat_data = $_POST['habi_for_name'];

$dist_data1 = mysqli_query($con,"SELECT y.name,y.email, y.contact,y.alt_contact,y.contact_h_id FROM main_add_official_contacts_history y,main_add_official_contacts x WHERE
x.id=y.contact_h_id AND y.status='1' AND x.position_id='$position_data' AND x.level='$level_data' AND x.state_id='$state_data'AND x.dist_id='$dist_data'AND x.block_id='$block_data' AND x.gp_id = '$gp_data' AND x.vill_id = '$vill_data' AND x.habitat = '$habitat_data';");
 
 echo "SELECT y.name,y.email, y.contact,y.alt_contact,y.contact_h_id FROM main_add_official_contacts_history y,main_add_official_contacts x WHERE
 x.id=y.contact_h_id AND y.status='1' AND x.position_id='$position_data' AND x.level='$level_data' AND x.state_id='$state_data'AND x.dist_id='$dist_data'AND x.block_id='$block_data' AND x.gp_id = $gp_data AND x.vill_id = $vill_data AND x.habitat = $habitat_data;";
 while ($dist1 = mysqli_fetch_array(
         $dist_data1,MYSQLI_ASSOC)):; 
?>

<option value="<?php echo $dist1["name"];
 ?>"><?php echo $dist1['name']?></option>

<?php 
 endwhile; 
}?>


 

