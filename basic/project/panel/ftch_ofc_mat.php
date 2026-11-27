<?php include("../../config.php"); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: ftch_ofc_mat.php <self page name>
# About Page: This page is used to fetch material details from temporary tables.
        
# Creation By: Prabhat Pani 
# Creation Date: 2021-08-15

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-18

# Linked Page(s): office_material.php
# Database Tables: 

-->

<div class="col-lg-12" style="border:3px double darkseagreen;border-radius: 0px 40px;">
	
<legend><h5><b>Assigned Material Details</b></h5></legend>

<?php
$unq = $_POST['unqi'];
$sql_fet = mysqli_query($con,"SELECT x.*,y.`sub_bms` as bmw, y.`id` as sbid FROM `prj_bom_ofc_temp` x, `prj_sub_bms` y WHERE x.`unique_id` = $unq AND x.`bms_supply` = y.`id` GROUP BY y.`sub_bms`"); 

while($ftnw = mysqli_fetch_object($sql_fet)){
?>

<table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>BMS</th>
        <th>Sl. No</th>
        <th>Material Name</th>
        <th>UOM</th>
      </tr>
    </thead>

	<tbody>
        
    <?php
        $sql12 = mysqli_query($con,"SELECT * FROM `prj_bom_ofc_temp`  WHERE `unique_id` = $unq AND bms_supply = '$ftnw->bms_supply' ");
        $cntu = mysqli_num_rows($sql12);
    ?>
    <td rowspan="<?php echo $cntu+1; ?>" style="background: lightgreen;">
        <?php echo "<b>" .$ftnw->bmw."</b>"; ?>
    </td>
        
    <?php
        $sql_fetchs = mysqli_query($con,"SELECT x.*, z.`id` as matid, z.`material_name` FROM `prj_bom_ofc_temp` x, `prj_material` z  WHERE `unique_id` = $unq AND bms_supply = '$ftnw->bms_supply' AND x.`mat_name` = z.`id` ");

        $i=1;
        
        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
    ?>
    <tr>
        <td><?php echo $i; ?></td>
        <td>
            <?php echo $fetchs->material_name; ?>
        	<input type="hidden" name="mat_id[]" id="mat_id" class="form-control" value="<?php echo $fetchs->matid; ?>" readonly>
        	<input type="hidden" name="bms_work_upd[]" id="bms_work_upd" value="<?php echo $fetchs->bms_work; ?>">
            <input type="hidden" name="bms_supply_upd[]" id="bms_supply_upd" value="<?php echo $fetchs->bms_supply; ?>">
        </td>
        <td>
        	<input type="text" name="uom_upd[]" id="uom_upd" class="form-control" value="<?php echo $fetchs->uom; ?>" readonly>
        </td>
    </tr>

    <?php
        $i++; 
        } 
    ?>
        
    </tbody>
</table>
<?php } ?>
</div>
	