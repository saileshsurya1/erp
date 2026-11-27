<?php require_once('../config.php'); 

$do_no=$_POST['do_no'];
?>




<?php
 $result = mysqli_query($con,"SELECT x.*,c.*,m.`model_name` FROM `crmwtp_dispatch_warranty` x,crmwtp_dispatch_warranty_items c,crmwtp_product_details m WHERE  x.`id`='$do_no' AND x.`status`='1'  AND c.`dispatch_warranty_id`=x.`id` AND c.`material_id`=m.`id` ORDER BY x.`id` DESC ");
$i=1;
 while ($row=mysqli_fetch_object($result)) {

$matid=$row->material_id;
 $return_id=$row->return_id;
  $sql2 = "SELECT x.* FROM `crmwtp_return_inward_return_item` x ,crmwtp_return_inward y  WHERE y.`id`='$return_id' and x.`material_id`='$matid' and x.`return_id`=y.`id`   ";
    $res2 = mysqli_query($con, $sql2);
    $row2 = mysqli_fetch_object($res2);

   $sql3 = "SELECT SUM(x.dispatch_qty) as dispatch_qty FROM `crmwtp_return_dispatch_items` x ,crmwtp_return_dispatch_details y  WHERE x.`do_id`='".$do_no."' and x.`material_id`='$matid' and x.`dispatch_id`=y.`id` and y.dispatch_status!='2'  ";
    $res3 = mysqli_query($con, $sql3);
    $row3 = mysqli_fetch_object($res3);
    $num3=mysqli_num_rows($res3);
    if($num3>0){
    $dispatch_qty=$row3->dispatch_qty;
    }
    else
    {
    $dispatch_qty='';
    }

?>
<?php $qty_pend= $row->qty-$dispatch_qty; ?> 


<tr>
    <td>
        <?php if($qty_pend>0){ ?>
        <input type="checkbox" name="material[]" class="checkbtntt" value="<?php echo $matid; ?>">
        <?php }else{ ?>
            <input type="checkbox" name="material[]" class="checkbtntt cursor" disabled="" value="<?php echo $matid; ?>">
         <?php } ?>
    </td>
    <td><?php echo $i; ?></td>

     <td> 
      <?php echo $row->model_name ?>
     </td>
     
     <td><?php echo $row2->uom ?></td>
     <td><?php echo $row2->hsn ?></td>
     <td><?php echo $row->qty ?><input type="hidden" name="qty_ord[]" id="qty_ord" disabled="" class="form-control qtt" value=""></td>
     <td>
     <input type="hidden" name="qty_pend[]" id="qty_pend<?php echo $i;?>" class="form-control qtt" disabled="" value="<?php echo $qty_pend; ?>">
        <?php if($qty_pend>0){ ?>
        <input type="text" name="qty_disp[]" id="qty_appv<?php echo $i;?>" class="form-control  qtt" style="width: 100px;" onkeyup="getbalance(<?php echo $i;?>)" onkeypress="ValidateNumberOnly();"  disabled>
    <?php }else{ ?>
         <input type="text" name="qty_disp[]" id="qty_appv<?php echo $i;?>" class="form-control qtt" style="width: 100px;" onkeyup="getbalance(<?php echo $i;?>)" onkeypress="ValidateNumberOnly();" disabled>
    <?php } ?>
    </td>

    <td id="bal<?php echo $i;?>"><?php echo $qty_pend; ?></td>
</tr>
<?php $i++; } ?>
<script type="text/javascript">
     $(document).ready(function () {
           
            $(".checkbtntt").click(function () {
                if($(this).prop('checked')==true){
                    var read=false;
                }
                else{
                    var read=true;
                } 
              $(this).closest('tr').find("input[name='qty_disp[]']").val('');
               $(this).closest('tr').find('.qtt').attr('disabled', read).attr('required',$(this).prop('checked'));

            });
            
          });
</script>