<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if( isset($_POST['type']) && $_POST['type']==1)
{
$orgn_id=$_POST['orgn_val'];
$sql1="SELECT  y.id,y.companynm 
				FROM coll_cmc_billprint AS x
				LEFT JOIN `fin_customers` AS y ON x.`client_id` = y.`id`
				WHERE x.orgn = '".$orgn_id."' GROUP BY x.`client_id`";
$sql_client = mysqli_query($con,$sql1);

?>
<option>---Select Client---</option>
<?php 
while($fetch_client = mysqli_fetch_object($sql_client)){
?>
<option value="<?php echo $fetch_client->id;?>"><?php echo $fetch_client->companynm?></option>
<?php 
}
?>
<?php
}
?>