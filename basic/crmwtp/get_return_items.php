<?php require_once('../config.php'); 

$rin_no=$_POST['rin_no'];
$customer=$_POST['customer'];
?>




<?php
 $result = mysqli_query($con,"SELECT x.*,c.*,m.`model_name` FROM `crmwtp_return_inward` x,crmwtp_return_inward_items c,crmwtp_product_details m WHERE  x.`id`='$rin_no'  AND x.`status`='1'  AND c.`return_id`=x.`id` AND c.`material_id`=m.`id` ORDER BY x.`id` DESC ");
$i=1;
 while ($row=mysqli_fetch_object($result)) {

$matid=$row->material_id;
   $sql2 = "SELECT SUM(x.disp_qty) as total_issue FROM `crmwtp_dispatch_item_invoice` x, crmwtp_dispatch_warranty y  WHERE x.`return_id`='$rin_no' and x.material_id='$matid'  and x.disp_warranty_id=y.id and y.dispatch_status!='2' ";
    $res2 = mysqli_query($con, $sql2);
    $row2 = mysqli_fetch_object($res2);

$qty_pend=$row->qty-$row2->total_issue;
?>

<tr>
    
    <td><?php echo $i; ?></td>

     <td> 
      <?php echo $row->model_name ?>
      <input type="hidden" name="material[]" class="checkbtntt"  value="<?php echo $matid; ?>">
     </td>
     
     <td><?php echo $row->uom ?>
     <input type="hidden" name="uom[]" class="checkbtntt"  value="<?php echo $row->uom; ?>">
       
     </td>
     <td><?php echo $row->hsn ?>
       <input type="hidden" name="hsn[]" class="checkbtntt"  value="<?php echo $row->hsn; ?>">
     </td>
     <td><?php echo $row->qty ?>
     <input type="hidden" name="qty_ord[]" id="qty_ord<?php echo $i;?>" class="form-control qtt"  value="<?php echo $row->qty ?>">
     <input type="hidden" name="qty_pend[]" id="qty_pend<?php echo $i;?>" class="form-control qtt"  value="<?php echo $qty_pend ?>">
   </td>
   <td><?php echo $row2->total_issue ?><input type="hidden" name="qty_issue[]" id="qty_issue"  class="form-control qtt" style="width: 100px;" value="<?php echo $row2->total_issue ?>"></td>
    
    <td>
        <input type="text" name="qty_appv[]" id="qty_appv<?php echo $i;?>" class="form-control qtt" style="width: 100px;" onkeyup="getbalance(<?php echo $i;?>)" onkeypress="ValidateNumberOnly();" >
        <input type="hidden" name="return_id" value="<?php echo $rin_no; ?>">
   
    </td>
     <td id="bal<?php echo $i;?>">
      <?php echo $qty_pend; ?>
      
    </td>
</tr>

<?php $i++; } ?>
