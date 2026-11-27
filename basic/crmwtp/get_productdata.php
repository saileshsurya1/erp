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
$sql="SELECT x.*,y.*,z.attachment,y.id as pid FROM `crmwtp_product_details` x,crmwtp_price_list_details y,crmwtp_price_list z WHERE y.`price_request_id` = '$sid' and x.id=y.material_id and y.price_request_id=z.id";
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
                         <td width="20%"><?php echo $i; ?>
                        <input type="hidden" name="product_id[]" value="<?php echo $fetch->pid; ?>" class="form-control">
                          
                        </td> 
                        <td><p style="width: 200px;"><?php echo $fetch->model_name; ?></p></td>
                        
                        <td><input type="text" name="uom[]"  class="form-control" value="<?php echo $fetch->uom; ?>" style="width: 50px;"></td> 
                        <td><input type="text" name="rate[]"  class="form-control" onkeyup="getValues();" style="width: 97px;" value="<?php echo $fetch->rate; ?>"></td> 
                        <td><input type="text" name="vary_by[]"  class="form-control inc" onkeyup="getValues();" readonly="" style="width: 50px;" value="<?php echo $fetch->vary_by; ?>"></td> 
                        <td><input type="text" name="crate[]"  class="form-control" style="width: 97px;" value="<?php echo $fetch->crate; ?>"></td> 
                        <td ><input type="text" name="offer_rate[]"  class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch->offer_rate; ?>"></td> 
                        <td ><input type="text" name="offer_hike[]"  class="form-control" readonly="" style="width: 50px;" value="<?php echo $fetch->offer_hike; ?>"></td>

                        <td><input type="text" name="firsttransport[]"  class="form-control" onkeyup="getValues();" style="width: 50px;" value="<?php echo $fetch->transport_1st; ?>"></td>
                        <td><input type="text" name="secondtransport[]"  class="form-control" onkeyup="getValues();" style="width: 50px;" value="<?php echo $fetch->transport_2nd; ?>"></td>
                        <td><input type="text" name="thirdtransport[]"  class="form-control" onkeyup="getValues();" style="width: 50px;" value="<?php echo $fetch->transport_3rd; ?>"></td>
                        <td><input type="text" name="fourthtransport[]"  class="form-control" onkeyup="getValues();" style="width: 50px;" value="<?php echo $fetch->transport_4th; ?>"></td>
                        
                        <td><input type="text" name="forratefirsttransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch->for_rate1st_transport; ?>"></td>
                        <td><input type="text" name="forratesecondtransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch->for_rate2nd_transport; ?>"></td>
                        <td><input type="text" name="forratethirdtransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch->for_rate3rd_transport; ?>"></td>
                        <td><input type="text" name="forratefourthtransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch->for_rate4th_transport; ?>"></td>

                        <td><input type="text" name="offratefirsttransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch->offer_rate1st_transport; ?>"></td>
                        <td><input type="text" name="offratesecondtransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch->offer_rate2nd_transport; ?>"></td>
                        <td><input type="text" name="offratethirdtransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch->offer_rate3rd_transport; ?>"></td>
                        <td><input type="text" name="offratefourthtransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch->offer_rate4th_transport; ?>"></td> 
                    </tr> 
                  


<?php $i++; } ?>
<tr>
	<td colspan="21" class="text-center">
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
$sql23="SELECT * FROM crmwtp_price_list WHERE id ='$sid' ";
  $result23=mysqli_query($con,$sql23);
  $fetch23=mysqli_fetch_object($result23);

$sql="SELECT x.model_name,y.*,z.attachment FROM `crmwtp_product_details` x,crmwtp_price_list_details y,crmwtp_price_list z WHERE y.`price_request_id` = '$sid' and x.id=y.material_id and y.price_request_id=z.id"; 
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

 ?>
<tr>
	<td colspan="21" class="text-center">
		<?php 
    $apprv_id = array("1","12","2","219","6","276","215","316","74");
    if((in_array($_SESSION['ERP_SESS_ID'], $apprv_id)) && $fetch23->request_status  == "1" ){
          ?>
			<a href="approval_pricelist.php?price_apprv=<?php echo $sid; ?>"><button type="button" name="submit" class="btn btn-success" onClick="return confirm('Are You Sure To Approve?');">Approve</button></a>
			
			<a href="approval_pricelist.php?price_cancl=<?php echo $sid; ?>"><button type="button" name="cancel" class="btn btn-danger" onClick="return confirm('Are You Sure To Reject?');">Reject</button></a>
    <?php }
     if($fetch23->request_status  == "1" ){
     ?>
    <a href="edit_price_list.php?id=<?php echo $sid; ?>"><button type="button" name="edit" class="btn btn-success">Edit</button></a>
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
 $sql="SELECT x.model_name,x.id as pid,y.*,z.attachment,z.approved_date FROM `crmwtp_product_details` x,crmwtp_price_list_details y,crmwtp_price_list z WHERE z.`category_id` = '$sid' and x.id=y.material_id and y.price_request_id=z.id and z.request_status='3' and z.status='1' $cond order by y.id desc"; 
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
 $sql="SELECT x.model_name,x.id as pid,y.*,z.attachment,z.approved_date FROM `crmwtp_product_details` x,crmwtp_price_list_details y,crmwtp_price_list z WHERE z.`category_id` = '$sid' and x.id=y.material_id and y.price_request_id=z.id and z.request_status='3' and z.status='1' $cond order by y.id desc"; 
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
else if ($str=='revise'){
 ?>
<?php
$sql="SELECT x.* FROM `crmwtp_product_details` x WHERE x.`sub_prdct_id` = '$sid'  group by x.unique_id";
$result=mysqli_query($con,$sql);
$i=1;
$numchk=mysqli_num_rows($result);
if($numchk>0){
 while($fetch=mysqli_fetch_object($result))
              {

$sql3="SELECT y.*  FROM crmwtp_price_list_details y WHERE y.`material_id` = '$fetch->id'  order by y.id desc LIMIT 1 "; 
  $result3=mysqli_query($con,$sql3);
  $fetch3=mysqli_fetch_object($result3);

        ?>
                   <tr> 
                        <td><?php echo $i; ?>
                        <input type="hidden" name="product_id[]" value="<?php echo $fetch->id; ?>" class="form-control">
                          
                        </td> 
                        <td><p style="width: 200px;"><?php echo $fetch->model_name; ?></p></td>
                        
                        <td><input type="text" name="uom[]"  class="form-control" value="<?php echo $fetch->uom; ?>" style="width: 50px;"></td> 
                        <td><input type="text" name="rate[]"  class="form-control" onkeyup="getValues();" style="width: 97px;" value="<?php echo $fetch3->crate ?>"></td> 
                        <td><input type="text" name="vary_by[]"  class="form-control inc" onkeyup="getValues();" readonly="" style="width: 50px;" value="<?php echo $fetch3->vary_by; ?>"></td> 
                        <td><input type="text" name="crate[]"  class="form-control" style="width: 97px;" value="<?php echo $fetch3->crate; ?>"></td> 
                        <td ><input type="text" name="offer_rate[]"  class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch3->offer_rate; ?>"></td> 
                        <td ><input type="text" name="offer_hike[]"  class="form-control" readonly="" style="width: 50px;" value="<?php echo $fetch3->offer_hike; ?>"></td>

                        <td><input type="text" name="firsttransport[]"  class="form-control" onkeyup="getValues();" style="width: 50px;" value="<?php echo $fetch3->transport_1st; ?>"></td>
                        <td><input type="text" name="secondtransport[]"  class="form-control" onkeyup="getValues();" style="width: 50px;" value="<?php echo $fetch3->transport_2nd; ?>"></td>
                        <td><input type="text" name="thirdtransport[]"  class="form-control" onkeyup="getValues();" style="width: 50px;" value="<?php echo $fetch3->transport_3rd; ?>"></td>
                        <td><input type="text" name="fourthtransport[]"  class="form-control" onkeyup="getValues();" style="width: 50px;" value="<?php echo $fetch3->transport_4th; ?>"></td>
                        
                        <td><input type="text" name="forratefirsttransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch3->for_rate1st_transport; ?>"></td>
                        <td><input type="text" name="forratesecondtransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch3->for_rate2nd_transport; ?>"></td>
                        <td><input type="text" name="forratethirdtransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch3->for_rate3rd_transport; ?>"></td>
                        <td><input type="text" name="forratefourthtransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch3->for_rate4th_transport; ?>"></td>

                        <td><input type="text" name="offratefirsttransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch3->offer_rate1st_transport; ?>"></td>
                        <td><input type="text" name="offratesecondtransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch3->offer_rate2nd_transport; ?>"></td>
                        <td><input type="text" name="offratethirdtransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch3->offer_rate3rd_transport; ?>"></td>
                        <td><input type="text" name="offratefourthtransport[]" class="form-control" readonly="" style="width: 97px;" value="<?php echo $fetch3->offer_rate4th_transport; ?>"></td> 
                    </tr> 
                  


<?php $i++; } ?>
<tr>
  <td colspan="21" class="text-center">
    
    <button type="submit" name="submit" class="btn btn-success">Submit</button>
  
  </td>
</tr>
<?php } }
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
                   <tr> 
                        <td><?php echo $i; ?>
                        <input type="hidden" name="product_id[]" value="<?php echo $fetch->id; ?>" class="form-control">
                        	
                        </td> 
                        <td><p style="width: 200px;"><?php echo $fetch->model_name; ?></p></td>
                        
                        <td><input type="text" name="uom[]"  class="form-control" value="<?php echo $fetch->uom; ?>" style="width: 50px;"></td> 
                        <td><input type="text" name="rate[]"  class="form-control" onkeyup="getValues();" style="width: 97px;" value="<?php echo $fetch3->crate ?>"></td> 
                        <td><input type="text" name="vary_by[]"  class="form-control inc" onkeyup="getValues();" readonly="" style="width: 50px;"></td> 
                        <td><input type="text" name="crate[]"  class="form-control" style="width: 97px;"></td> 
                        <td ><input type="text" name="offer_rate[]"  class="form-control" readonly="" style="width: 97px;"></td> 
                        <td ><input type="text" name="offer_hike[]"  class="form-control" readonly="" style="width: 50px;"></td>

                        <td><input type="text" name="firsttransport[]"  class="form-control" onkeyup="getValues();" style="width: 50px;"></td>
                        <td><input type="text" name="secondtransport[]"  class="form-control" onkeyup="getValues();" style="width: 50px;"></td>
                        <td><input type="text" name="thirdtransport[]"  class="form-control" onkeyup="getValues();" style="width: 50px;"></td>
                        <td><input type="text" name="fourthtransport[]"  class="form-control" onkeyup="getValues();" style="width: 50px;"></td>
                        
                        <td><input type="text" name="forratefirsttransport[]" class="form-control" readonly="" style="width: 97px;"></td>
                        <td><input type="text" name="forratesecondtransport[]" class="form-control" readonly="" style="width: 97px;"></td>
                        <td><input type="text" name="forratethirdtransport[]" class="form-control" readonly="" style="width: 97px;"></td>
                        <td><input type="text" name="forratefourthtransport[]" class="form-control" readonly="" style="width: 97px;"></td>

                        <td><input type="text" name="offratefirsttransport[]" class="form-control" readonly="" style="width: 97px;"></td>
                        <td><input type="text" name="offratesecondtransport[]" class="form-control" readonly="" style="width: 97px;"></td>
                        <td><input type="text" name="offratethirdtransport[]" class="form-control" readonly="" style="width: 97px;"></td>
                        <td><input type="text" name="offratefourthtransport[]" class="form-control" readonly="" style="width: 97px;"></td>
                    </tr> 
                  


<?php $i++; } ?>
<tr>
	<td colspan="21" class="text-center">
		
		<button type="submit" name="submit" class="btn btn-success">Submit</button>
	
	</td>
</tr>
<?php } } ?>