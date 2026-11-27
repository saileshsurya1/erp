<?php
session_start();
 require_once('../config.php'); 
//print_r($_POST);exit();
if($_SESSION['token']=='')
{
  $unique_id=date('Ymdhis');
  $_SESSION['token']=$unique_id;
}
else{
  $unique_id=$_SESSION['token'];
}

  	 $return_id = $_POST['return_id'];


     $doc_type = $_POST['doc_type'];
  	 $nm = count($_POST['material']);
      
    
      for ($i=0; $i <$nm ; $i++) {

        $material = $_POST['material'][$i];
       
        $uom = $_POST["uom"][$i];
        $hsn_code = $_POST["hsn"][$i];
        $qty = $_POST["qty_ord"][$i];
        $qty_issue = $_POST["qty_issue"][$i];
        $qty_appv = $_POST["qty_appv"][$i];
        $pend_qty = $_POST["qty_pend"][$i];
        
        if($qty_appv!='')
        {
          /*$qury=mysqli_query($con,"SELECT * FROM `crmwtp_dispatch_item_temp` ORDER BY `unique_id` ASC");
          $numchk=mysqli_num_rows($qury);
          if($numchk>0)
          {
             $quote_qry = mysqli_query($con,"UPDATE `crmwtp_dispatch_item_temp` SET `disp_qty`='$dispatch' where token=");
          }
          else{*/
            $quote_qry = mysqli_query($con,"INSERT INTO `crmwtp_dispatch_item_temp`(`unique_id`,`return_id`,`material_id`, `uom`,`hsn`,`qty`,`total_dispatch`,`disp_qty`,`pend_qty`,`status`) VALUES ('$unique_id','$return_id','$material','$uom','$hsn_code','$qty','$qty_issue','$qty_appv','$pend_qty', '1')");
        
          //}
        }
      }

?>

<table  class="table table-bordered" >
  <thead> 

    <tr> 
        <th>SL NO</th>
        <th>MATERIAL</th>
        <th>UOM</th>
        <th>HSN</th>
        <th>QTY </th>
        <th>RATE</th>
        <th>AMOUNT</th>
        <?php if($doc_type==1) { ?>
        <th>IGST</th>
        <th>CGST</th>
        <th>SGST</th>
        <th>TOTAL
        </th>
      <?php } ?>
    </tr> 

    

</thead> 


<tbody>
  <?php
 $result = mysqli_query($con,"SELECT x.*,m.`model_name` FROM `crmwtp_dispatch_item_temp` x,crmwtp_product_details m WHERE  x.`unique_id`='$unique_id'  AND x.`status`='1'  AND x.`material_id`=m.`id` GROUP BY x.material_id,x.unique_id ORDER BY x.`id` DESC ");
$i=1;
 while ($row=mysqli_fetch_object($result)) {

$matid=$row->material_id;

$qury=mysqli_query($con,"SELECT SUM(disp_qty) as total_disp FROM `crmwtp_dispatch_item_temp` where material_id='$matid' and unique_id='$unique_id' ORDER BY `id` ASC");
$row3=mysqli_fetch_object($qury);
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
     <td><?php echo $row3->total_disp ?>
     <input type="hidden" name="qty_ord[]" id="qty_ord<?php echo $i;?>" class="form-control qtt"  value="<?php echo $row3->total_disp ?>" onkeyup="return getValues();">
   </td>
   <td><input type="text" name="rate[]" id="rate"  class="form-control qtt" style="width: 100px;" onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td>
    
    <td>
        <input type="text" name="amount[]" id="amount<?php echo $i;?>" class="form-control " style="width: 100px;"  onkeypress="ValidateNumberOnly();" readonly="" >
   
    </td>
    <?php if($doc_type==1) { ?>
    <td>
      <select class="form-control igst" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;">
        <option value="">--select--</option>
         <?php
            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and  `status`='1'");
            while ($fthplc = mysqli_fetch_object($plcqr)) {
               $select='';
              
              echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
            }
          ?>
        
      </select>
       <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >
    </td>
    <td>
      <select class="form-control gst" name="cgst[]" id="cgst" onchange="return getValues();" style="width: 80px;">
        <option value="">--select--</option>
         <?php
            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and `status`='1'");
            while ($fthplc = mysqli_fetch_object($plcqr)) {
               $select='';
              
              echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
            }
          ?>
        
      </select>
       <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value=""  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();" >
    </td>
    <td>
      <select class="form-control gst" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;">
        <option value="">--select--</option>
         <?php
            $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and  `status`='1'");
            while ($fthplc = mysqli_fetch_object($plcqr)) {
               $select='';
              
              echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
            }
          ?>
        
      </select>
       <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value=""  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >
    </td>
     <td>
      <input type="hidden" name="total_gst[]" id="total_gst"  value=""  class="form-control total_gst"  autocomplete="off" onkeyup="return getValues();" readonly="">
     <input type="text" name="total_amount[]" id="total_amount<?php echo $i;?>" class="form-control qtt" style="width: 100px;"  onkeypress="ValidateNumberOnly();" readonly="" >
     <input type="hidden" name="return_id" value="<?php echo $return_id; ?>">
     <input type="hidden" name="unique_id" value="<?php echo $unique_id; ?>">
    </td>
  <?php } ?>
</tr>

<?php $i++; } ?>
</tbody>
</table>
 