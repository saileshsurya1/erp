<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 

$billing_id=$_POST['wrk_id'];
$type=$_POST['type'];
if($billing_id)
{
 ?>


	    <?php 
	    $bmwid = $fetchs->id;
	    $bmw_billing = mysqli_query($con,"SELECT * FROM prj_bms_billing WHERE bmsid='".$billing_id."' AND type='$type' ");
	    ?>
	    <table class="table table-bordered">
	        <thead>
	            <th>Sub billing name</th>
	            <th>Billing Percentage</th>
	            <th>Rate</th>
	        </thead>
	        <tbody>
	            <?php 
	            while ($fetchw_bill = mysqli_fetch_object($bmw_billing)) 
	            { 
	            ?>
	            <tr>
	                <td><?= $fetchw_bill->billing_nam ?></td>
	                <td><?= $fetchw_bill->billing_per ?></td>
	                <td><input type="text" name="rate[]" class="form-control" required="" style="width: 30%;" onKeyPress="return isNumberKey(event)" value="<?= $fetchw_bill->rate ?>"> 
	                	<input type="hidden" name="bill_mill_Sid[]" value="<?= $fetchw_bill->id ?>"></td>
	            </tr>
	            <?php 
	            }
	            ?>
	        </tbody>
	    </table>

                        

<?php } ?>
