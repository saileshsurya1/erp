<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_REQUEST['sp_id']) || isset($_REQUEST['proj_id']))
{
	$sub_prj_id = $_REQUEST['sp_id'];
	$prj_id = $_REQUEST['proj_id'];

	$check=mysqli_query($con,"SELECT * from prj_manpower_tow where project_id='$project_id' and sproject_id='$sub_prj_id'");
    $checkrows=mysqli_num_rows($check);
    if($checkrows>0){
        $fetch_tow=mysqli_fetch_object($check);
        $bms_unique_id=$fetch_tow->unique_id;

            $sql_supply_mstr=mysqli_query($con,"SELECT * from prj_bms_supply_mstr where unique_id='$bms_unique_id' AND supply_bill='1'");
            $supply_mstrrows=mysqli_num_rows($sql_supply_mstr);
    }else{
        $supply_mstrrows=0;
    }
    if($supply_mstrrows>0){
    ?>
        <option value="">Select Bill Against</option>

        <option value="1" >Work</option>

        <option value="2">Supply</option>

        <option value="3">Trial run</option>
    <?php
    }else{
    ?>
        <option value="">Select Bill Against</option>

        <option value="1" >Work</option>
        <option value="2">Supply</option>
        <option value="3">Trial run</option>
    <?php
    }
    

}
?>