<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php
$sid=$_POST['su_id'];
$str=$_POST['str'];
?>
<?php if ($str=='edit'){ ?>
<?php
$sql="SELECT x.*,y.*,z.attachment FROM `crmmed_product_details` x,crmmed_price_list_details y,crmmed_price_list z WHERE y.`price_request_id` = '$sid' and x.id=y.material_id and y.price_request_id=z.id";
$result=mysqli_query($con,$sql);
$i=1;
 while($fetch=mysqli_fetch_object($result))
              {

         if($attachment!=$fetch->attachment and $fetch->attachment!='')
            {
              ?>

                <tr>
                  <td colspan="8" class="text-right"><a href="download_attachment.php?id=<?php echo $fetch->id; ?>&download_file=<?php echo $fetch->attachment;?>" target="_blank">Attachment</a></td>
                </tr>
              <?php
              $attachment=$fetch->attachment;
               } ?>
                   <tr> 
                        <td><?php echo $i; ?>
                        <input type="hidden" name="product_id[]" value="<?php echo $fetch->id; ?>" class="form-control">
                        	
                        </td> 
                        <td><?php echo $fetch->model_name; ?></td>
                        <td><?php //echo $fetch->features; ?>
                        <input type="text" name="specification[]" value="<?php echo $fetch->specification; ?>"  class="form-control">
                        	
                        </td>
                        <td><input type="text" name="uom[]" value="<?php echo $fetch->uom; ?>" class="form-control"></td> 
                        <td><input type="text" name="min_rate[]" value="<?php echo $fetch->min_rate; ?>" class="form-control"></td> 
                        <td><input type="text" name="max_rate[]" value="<?php echo $fetch->max_rate; ?>" class="form-control"></td> 
                        <td><?php echo @$fetch->lp_min; ?></td> 
                        <td><?php echo @$fetch->lp_max; ?></td> 
                    </tr> 
                  


<?php $i++; } ?>
<tr>
	<td colspan="8" class="text-center">
			<input type="hidden" name="id" value="<?php echo $sid;?>">
			<button type="submit" name="update" class="btn btn-success">Update</button>
       <a href="view_price_list.php?id=<?php echo $sid; ?>"><button type="button" name="back" class="btn btn-warning">Back</button></a>
			
		
	
	</td>
</tr>
<?php 
}
else if ($str=='view'){
?>
<?php
$sql23="SELECT * FROM crmmed_price_list WHERE id ='$sid' ";
  $result23=mysqli_query($con,$sql23);
  $fetch23=mysqli_fetch_object($result23);

$sql="SELECT x.model_name,y.*,z.attachment FROM `crmmed_product_details` x,crmmed_price_list_details y,crmmed_price_list z WHERE y.`price_request_id` = '$sid' and x.id=y.material_id and y.price_request_id=z.id"; 
$result=mysqli_query($con,$sql);
$i=1;
 while($fetch=mysqli_fetch_object($result))
              {


         if($attachment!=$fetch->attachment and $fetch->attachment!='')
            {
              ?>

                <tr>
                  <td colspan="8" class="text-right"><a href="download_attachment.php?id=<?php echo $fetch->id; ?>&download_file=<?php echo $fetch->attachment;?>" target="_blank">Attachment</a></td>
                </tr>
              <?php
              $attachment=$fetch->attachment;
               } ?>
                   <tr> 
                        <td><?php echo $i; ?>
                        <input type="hidden" name="product_id[]" value="<?php echo $fetch->id; ?>" class="form-control">
                        	
                        </td> 
                        <td><?php echo $fetch->model_name; ?></td>
                        <td><?php echo $fetch->specification; ?>
                        	
                        </td>
                        <td><?php echo $fetch->uom; ?></td> 
                        <td><?php echo $fetch->min_rate; ?></td> 
                        <td><?php echo $fetch->max_rate; ?></td> 
                        <td><?php echo @$fetch->lp_min; ?></td> 
                        <td><?php echo @$fetch->lp_max; ?></td> 
                    </tr> 
                  


<?php $i++; }

 ?>
<tr>
	<td colspan="8" class="text-center">
		<?php if($fetch23->request_status=='1')
    { ?>
			<a href="approval_pricelist.php?price_apprv=<?php echo $sid; ?>"><button type="button" name="submit" class="btn btn-success" onClick="return confirm('Are You Sure To Approve?');">Approve</button></a>
			<a href="edit_price_list.php?id=<?php echo $sid; ?>"><button type="button" name="edit" class="btn btn-success">Edit</button></a>
			<a href="approval_pricelist.php?price_cancl=<?php echo $sid; ?>"><button type="button" name="cancel" class="btn btn-danger" onClick="return confirm('Are You Sure To Reject?');">Reject</button></a>
    <?php } ?>
      <a href="approval_pricelist.php" ><button type="button" name="back" class="btn btn-warning">Back</button></a>
			
		
	
	</td>
</tr>
<?php
}
else if ($str=='report'){
	$from_date=$_POST['from_date'];
	$to_date=$_POST['to_date'];
  $p_name=$_POST['p_name'];
?>
<?php
$cond='';
if($from_date!='' and $to_date!=''){
	$cond.="AND z.request_date between '$from_date' and '$to_date'";
}
if($p_name!=''){
  $cond.="AND x.model_name like '%$p_name%'";
}
 $sql="SELECT x.model_name,x.id as pid,y.*,z.attachment,z.approved_date FROM `crmmed_product_details` x,crmmed_price_list_details y,crmmed_price_list z WHERE z.`category_id` = '$sid' and x.id=y.material_id and y.price_request_id=z.id and z.request_status='3' and z.status='1' $cond order by y.id desc"; 
$result=mysqli_query($con,$sql);
$i=1;
$attachment='';
 while($fetch=mysqli_fetch_object($result))
              {


		if($attachment!=$fetch->attachment and $fetch->attachment!='')
		{
        ?>

        <tr>
        	<td colspan="8" class="text-right"><a href="download_attachment.php?id=<?php echo $fetch->id; ?>&download_file=<?php echo $fetch->attachment;?>" target="_blank">Attachment</a></td>
        </tr>
    	<?php
      $attachment=$fetch->attachment;
       } ?>
                   <tr> 
                        <td><?php echo $i; ?>
                        <input type="hidden" name="product_id[]" value="<?php echo $fetch->id; ?>" class="form-control">
                        	
                        </td>
                         <td><?php echo $fetch->approved_date; ?></td> 
                        <td><?php echo $fetch->model_name; ?></td>
                        <td><?php echo $fetch->specification; ?>
                        	
                        </td>
                        <td><?php echo $fetch->uom; ?></td> 
                        <td><?php echo $fetch->valid_upto; ?></td> 
                        <td><?php echo $fetch->min_rate; ?></td> 
                        <td><?php echo $fetch->max_rate; ?></td> 
                        <td><?php echo @$fetch->lp_min; ?></td> 
                        <td><?php echo @$fetch->lp_max; ?></td> 
                    </tr> 
                  


<?php $i++; }

}
else if ($str=='expiry_report'){
  $from_date=$_POST['from_date'];
  $to_date=$_POST['to_date'];
  $p_name=$_POST['p_name'];
?>
<?php
$cond='';
if($from_date!='' and $to_date!=''){
  $cond.="AND y.valid_upto between '$from_date' and '$to_date'";
}
if($p_name!=''){
  $cond.="AND x.model_name like '%$p_name%'";
}
 $sql="SELECT x.model_name,x.id as pid,y.*,z.attachment,z.approved_date FROM `crmmed_product_details` x,crmmed_price_list_details y,crmmed_price_list z WHERE z.`category_id` = '$sid' and x.id=y.material_id and y.price_request_id=z.id and z.request_status='3' and z.status='1' $cond order by y.id desc"; 
$result=mysqli_query($con,$sql);
$i=1;
$attachment='';
 while($fetch=mysqli_fetch_object($result))
              {


    if($attachment!=$fetch->attachment and $fetch->attachment!='')
    {
        ?>

        <tr>
          <td colspan="8" class="text-right"><a href="download_attachment.php?id=<?php echo $fetch->id; ?>&download_file=<?php echo $fetch->attachment;?>" target="_blank">Attachment</a></td>
        </tr>
      <?php
      $attachment=$fetch->attachment;
       } ?>
                   <tr> 
                        <td><?php echo $i; ?>
                        <input type="hidden" name="product_id[]" value="<?php echo $fetch->id; ?>" class="form-control">
                          
                        </td>
                         <td><?php echo $fetch->approved_date; ?></td> 
                        <td><?php echo $fetch->model_name; ?></td>
                        <td><?php echo $fetch->specification; ?>
                          
                        </td>
                        <td><?php echo $fetch->uom; ?></td> 
                        <td><?php echo $fetch->valid_upto; ?></td> 
                        <td><?php echo $fetch->min_rate; ?></td> 
                        <td><?php echo $fetch->max_rate; ?></td> 
                        <td><?php echo @$fetch->lp_min; ?></td> 
                        <td><?php echo @$fetch->lp_max; ?></td> 
                    </tr> 
                  


<?php $i++; }

}
else{
 ?>
<?php
$sql="SELECT x.*,y.features FROM `crmmed_product_details` x,crmmed_product_features y WHERE x.`sub_prdct_id` = '$sid' and x.unique_id=y.unique_id group by x.unique_id";
$result=mysqli_query($con,$sql);
$i=1;
$numchk=mysqli_num_rows($result);
if($numchk>0){
 while($fetch=mysqli_fetch_object($result))
              {

$sql3="SELECT y.min_rate as lp_min,y.max_rate as lp_max FROM crmmed_price_list_details y WHERE y.`material_id` = '$fetch->id'  order by y.id desc LIMIT 1 "; 
  $result3=mysqli_query($con,$sql3);
  $fetch3=mysqli_fetch_object($result3);

        ?>
                   <tr> 
                        <td><?php echo $i; ?>
                        <input type="hidden" name="product_id[]" value="<?php echo $fetch->id; ?>" class="form-control">
                        	
                        </td> 
                        <td><?php echo $fetch->model_name; ?></td>
                        <td><?php //echo $fetch->features; ?>
                        <input type="text" name="specification[]"  class="form-control">
                        	
                        </td>
                        <td><input type="text" name="uom[]"  class="form-control"></td> 
                        <td><input type="text" name="valid_upto[]"  class="form-control datetimepicker2"></td> 
                        <td><input type="text" name="min_rate[]"  class="form-control"></td> 
                        <td><input type="text" name="max_rate[]"  class="form-control"></td> 
                        <td><?php echo @$fetch3->lp_min; ?></td> 
                        <td><?php echo @$fetch3->lp_max; ?></td> 
                    </tr> 
                  


<?php $i++; } ?>
<tr>
	<td colspan="8" class="text-center">
		
		<button type="submit" name="submit" class="btn btn-success">Submit</button>
	
	</td>
</tr>
<?php } } ?>