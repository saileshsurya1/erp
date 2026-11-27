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
$sql="SELECT x.*,y.*,y.id as pid FROM `crmwtp_product_details` x,crmwtp_discount_list_details y,crmwtp_discount_list z WHERE y.`discount_request_id` = '$sid' and x.id=y.material_id and y.discount_request_id=z.id";
$result=mysqli_query($con,$sql);
$i=1;
 while($fetch=mysqli_fetch_object($result))
              {

          ?>
                   <tr> 
                         <td width="20%"><?php echo $i; ?>
                        <input type="hidden" name="product_id[]" value="<?php echo $fetch->pid; ?>" class="form-control">
                          
                        </td> 
                        <td><p style="width: 200px;"><?php echo $fetch->model_name; ?></p></td>
                        
                        <td><input type="text" name="uom[]" id="uom"  class="form-control" value="<?php echo $fetch->uom; ?>" style="width: 50px;"></td> 
                        <td><input type="text" name="qty[]"  class="form-control" value="<?php echo $fetch->qty; ?>" onkeyup="getValues();" style="width: 50px;"></td> 

                        <td><input type="text" name="rate[]" id="rate"  class="form-control" onkeyup="getValues();" style="width: 97px;" value="<?php echo $fetch->rate ?>"></td> 
                        <td><input type="text" name="discount[]"  class="form-control inc" onkeyup="getValues();" readonly="" style="width: 60px;"  value="<?php echo $fetch->discount; ?>"></td> 
                        <td><input type="text" name="discount_rate[]"  class="form-control" style="width: 97px;" readonly  value="<?php echo $fetch->discount_rate; ?>"></td> 
                        <td ><input type="text" name="before_discount_wogst[]"  class="form-control" readonly="" style="width: 97px;"  value="<?php echo $fetch->before_discount_wog; ?>"></td> 
                        <td ><input type="text" name="after_discount_wogst[]"  class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch->after_discount_wog; ?>"></td>

                        <td><input type="text" name="total_discount_wogst[]"  class="form-control" onkeyup="getValues();" style="width: 97px;" readonly value="<?php echo $fetch->total_discount_wog; ?>" ></td>
                        <td>
                          <select class="form-control gst" name="gst[]" id="gst" onchange="return getValues();" style="width: 120px;" >
                              <option value="">--select--</option>
                              <option value="5" <?php if($fetch->gst=='5'){ echo 'selected';} ?>>GST 5%</option>
                              <option value="12" <?php if($fetch->gst=='12'){ echo 'selected';} ?>>GST 12%</option>
                              <option value="18" <?php if($fetch->gst=='18'){ echo 'selected';} ?>>GST 18%</option>
                              <option value="28" <?php if($fetch->gst=='28'){ echo 'selected';} ?>>GST 28%</option>
                              
                              
                            </select>
                        <td><input type="text" name="before_discount_wgst[]"  class="form-control" onkeyup="getValues();" style="width: 97px;" readonly value="<?php echo $fetch->before_discount_wg; ?>" ></td>
                        <td><input type="text" name="after_discount_wgst[]"  class="form-control" onkeyup="getValues();" style="width: 97px;" readonly value="<?php echo $fetch->after_discount_wg; ?>" ></td>
                        
                        <td><input type="text" name="total_discount_wgst[]"  class="form-control" onkeyup="getValues();" style="width: 97px;" readonly value="<?php echo $fetch->total_discount_wg; ?>" ></td>
                    </tr> 
                  


<?php $i++; } ?>
<tr>
	<td colspan="21" class="text-center">
			<input type="hidden" name="id" value="<?php echo $sid;?>">
			<button type="submit" name="update" class="btn btn-success">Update</button>
       <a href="view_discount_list.php?id=<?php echo $sid; ?>"><button type="button" name="back" class="btn btn-warning">Back</button></a>
			
		
	
	</td>
</tr>
<?php 
}
else if ($str=='view'){
?>
<?php
$sql23="SELECT * FROM crmwtp_discount_list WHERE id ='$sid' ";
  $result23=mysqli_query($con,$sql23);
  $fetch23=mysqli_fetch_object($result23);

$sql="SELECT x.model_name,y.* FROM `crmwtp_product_details` x,crmwtp_discount_list_details y,crmwtp_discount_list z WHERE y.`discount_request_id` = '$sid' and x.id=y.material_id and y.discount_request_id=z.id"; 
$result=mysqli_query($con,$sql);
$i=1;
 while($fetch=mysqli_fetch_object($result))
              {

         ?>
                   <tr> 
                        <td><?php echo $i; ?>
                        <input type="hidden" name="product_id[]" value="<?php echo $fetch->id; ?>" class="form-control">
                        	
                        </td> 
                        <td><p style="width: 200px;"><?php echo $fetch->model_name; ?></p></td>
                        <td><?php echo $fetch->uom; ?></td> 
                        <td><?php echo $fetch->qty; ?></td> 
                        <td><?php echo $fetch->rate; ?></td> 
                        <td><?php echo $fetch->discount; ?></td> 
                        <td><?php echo @$fetch->discount_rate; ?></td> 
                        <td><?php echo @$fetch->before_discount_wog; ?></td> 
                        <td><?php echo @$fetch->after_discount_wog; ?></td> 
                        <td><?php echo @$fetch->total_discount_wog; ?></td> 
                        <td><?php echo @$fetch->gst; ?></td> 
                        <td><?php echo @$fetch->before_discount_wg; ?></td> 
                        <td><?php echo @$fetch->after_discount_wg; ?></td> 
                        <td><?php echo @$fetch->total_discount_wg; ?></td> 
                        
                    </tr> 
                  


<?php $i++; }

 ?>
<tr>
	<td colspan="21" class="text-center">
		<?php 
    $apprv_id = array("1","12","2","219","6","276","215","316","74");
    if((in_array($_SESSION['ERP_SESS_ID'], $apprv_id)) && $fetch23->request_status  == "1" ){
          ?>
			<a href="approval_discountlist.php?discount_apprv=<?php echo $sid; ?>"><button type="button" name="submit" class="btn btn-success" onClick="return confirm('Are You Sure To Approve?');">Approve</button></a>
			
			<a href="approval_discountlist.php?discount_cancl=<?php echo $sid; ?>"><button type="button" name="cancel" class="btn btn-danger" onClick="return confirm('Are You Sure To Reject?');">Reject</button></a>
    <?php }
     if($fetch23->request_status  == "1" ){
     ?>
    <a href="edit_discount_list.php?id=<?php echo $sid; ?>"><button type="button" name="edit" class="btn btn-success">Edit</button></a>
  <?php } ?>
      <a href="approval_discountlist.php" ><button type="button" name="back" class="btn btn-warning">Back</button></a>
			
		
	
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
 $sql="SELECT x.model_name,x.id as pid,y.*,z.approved_date FROM `crmwtp_product_details` x,crmwtp_discount_list_details y,crmwtp_discount_list z WHERE z.`category_id` = '$sid' and x.id=y.material_id and y.discount_request_id=z.id and z.request_status='3' and z.status='1' $cond order by y.id desc"; 
$result=mysqli_query($con,$sql);
$i=1;
$attachment='';
 while($fetch=mysqli_fetch_object($result))
              {

		 ?>
                   <tr> 
                        <td><?php echo $i; ?>
                        <input type="hidden" name="product_id[]" value="<?php echo $fetch->id; ?>" class="form-control">
                          
                        </td> 
                        <td><p style="width: 200px;"><?php echo $fetch->model_name; ?></p></td>
                          
                        </td>
                        <td><?php echo $fetch->uom; ?></td> 
                        <td><?php echo $fetch->rate; ?></td> 
                        <td><?php echo $fetch->vary_by; ?></td> 
                        <td><?php echo @$fetch->crate; ?></td> 
                        <td><?php echo @$fetch->offer_rate; ?></td> 
                        <td><?php echo @$fetch->offer_hike; ?></td> 
                        <td><?php echo @$fetch->transport_1st; ?></td> 
                        <td><?php echo @$fetch->transport_2nd; ?></td> 
                        <td><?php echo @$fetch->transport_3rd; ?></td> 
                        <td><?php echo @$fetch->transport_4th; ?></td> 
                        <td><?php echo @$fetch->for_rate1st_transport; ?></td> 
                        <td><?php echo @$fetch->for_rate2nd_transport; ?></td> 
                        <td><?php echo @$fetch->for_rate3rd_transport; ?></td> 
                        <td><?php echo @$fetch->for_rate4th_transport; ?></td> 
                        <td><?php echo @$fetch->offer_rate1st_transport; ?></td> 
                        <td><?php echo @$fetch->offer_rate2nd_transport; ?></td> 
                        <td><?php echo @$fetch->offer_rate3rd_transport; ?></td> 
                        <td><?php echo @$fetch->offer_rate4th_transport; ?></td> 
                    </tr> 
                  


<?php $i++; }

}

else{
 ?>
<?php
$sql="SELECT x.* FROM `crmwtp_product_details` x WHERE x.`sub_prdct_id` = '$sid'  group by x.unique_id";
$result=mysqli_query($con,$sql);
$i=1;
$numchk=mysqli_num_rows($result);
if($numchk>0){
 while($fetch=mysqli_fetch_object($result))
              {

$sql3="SELECT y.min_rate as lp_min,y.max_rate as lp_max,y.crate  FROM crmwtp_price_list_details y WHERE y.`material_id` = '$fetch->id'  order by y.id desc LIMIT 1 "; 
  $result3=mysqli_query($con,$sql3);
  $fetch3=mysqli_fetch_object($result3);

        ?>
                   <tr id="append"> 
                        <td><input type="checkbox" name="check[]" class="checkbtn matsel" value="<?php echo $fetch->id; ?>"></td> 
                        <td><?php echo $i; ?> 
                        <input type="hidden" name="product_id[]" value="<?php echo $fetch->id; ?>" class="form-control">
                        	
                        </td> 
                        <td><p style="width: 200px;"><?php echo $fetch->model_name; ?></p></td>
                        
                        <td><input type="text" name="uom[]" id="uom"  class="form-control" value="<?php echo $fetch->uom; ?>" style="width: 50px;" readonly></td> 
                        <td><input type="text" name="qty[]"  class="form-control" value="<?php echo $fetch->qty; ?>" onkeyup="getValues();" style="width: 50px;"></td> 

                        <td><input type="text" name="rate[]" id="rate"  class="form-control" onkeyup="getValues();" style="width: 97px;" value="<?php //echo $fetch3->crate ?>"></td> 
                        <td><input type="text" name="discount[]"  class="form-control inc" onkeyup="getValues();" readonly="" style="width: 60px;"></td> 
                        <td><input type="text" name="discount_rate[]"  class="form-control" style="width: 97px;" readonly></td> 
                        <td ><input type="text" name="before_discount_wogst[]"  class="form-control" readonly="" style="width: 97px;"></td> 
                        <td ><input type="text" name="after_discount_wogst[]"  class="form-control" readonly="" style="width: 97px;"></td>

                        <td><input type="text" name="total_discount_wogst[]"  class="form-control" onkeyup="getValues();" style="width: 97px;" readonly ></td>
                        <td>
                          <select class="form-control gst" name="gst[]" id="gst" onchange="return getValues();" style="width: 120px;" >
                              <option value="">--select--</option>
                              <option value="5" <?php if($res23->gst_rate=='5'){ echo 'selected';} ?>>GST 5%</option>
                              <option value="12" <?php if($res23->gst_rate=='12'){ echo 'selected';} ?>>GST 12%</option>
                              <option value="18" <?php if($res23->gst_rate=='18'){ echo 'selected';} ?>>GST 18%</option>
                              <option value="28" <?php if($res23->gst_rate=='28'){ echo 'selected';} ?>>GST 28%</option>
                              
                              
                            </select>
                        <td><input type="text" name="before_discount_wgst[]"  class="form-control" onkeyup="getValues();" style="width: 97px;" readonly ></td>
                        <td><input type="text" name="after_discount_wgst[]"  class="form-control" onkeyup="getValues();" style="width: 97px;" readonly ></td>
                        
                        <td><input type="text" name="total_discount_wgst[]"  class="form-control" onkeyup="getValues();" style="width: 97px;" readonly ></td>

                        
                    </tr> 
                  


<?php $i++; } ?>
<tr>
	<td colspan="21" class="text-center">
		
		<button type="submit" name="submit" class="btn btn-success">Submit</button>
	
	</td>
</tr>
<?php } } ?>