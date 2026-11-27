<?php require_once('../../config.php'); 

$po_no=$_POST['po_no'];
$customer=$_POST['customer'];
?>




<?php
 $result = mysqli_query($con,"SELECT x.*,c.*,m.`model_name` FROM `rtl_add_so` x,rtl_so_items c,crmwtp_product_details m WHERE  x.`po_no`='$po_no' AND  customer='$customer' AND x.`status`='1'  AND c.`po_id`=x.`id` AND c.`material_id`=m.`id` ORDER BY x.`id` DESC ");
$i=1;
 while ($row=mysqli_fetch_object($result)) {

$matid=$row->material_id;
  $sql2 = "SELECT SUM(x.qty_apprv) as total_issue FROM `rtl_doitems` x, rtl_dolist y  WHERE y.`po_no`='$po_no' and x.material_id='$matid' and y.customer_id='$customer' and x.so_id=y.id and y.so_status!='2' ";
    $res2 = mysqli_query($con, $sql2);
    $row2 = mysqli_fetch_object($res2);

  

?>
<?php  $qty_pend= $row->qty-$row2->total_issue; ?> 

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
     
     <td><?php echo $row->uom ?></td>
     <td><?php echo $row->hsn ?></td>

     <td><?php echo $row->qty ?><input type="hidden" name="qty_ord[]" id="qty_ord" class="form-control qtt" disabled value="<?php echo $row->qty ?>"></td>

    <td><?php echo $row2->total_issue ?><input type="hidden" name="qty_issue[]" id="qty_issue" disabled class="form-control qtt" style="width: 100px;" value="<?php echo $row2->total_issue ?>"></td>
   
    <td>
      <?php echo $qty_pend; ?>
    <input type="hidden" name="qty_pend[]" id="qty_pend<?php echo $i;?>" class="form-control qtt" disabled value="<?php echo $qty_pend; ?>"></td>

    <td>
        <?php if($qty_pend>0){ ?>
        <input type="text" name="qty_appv[]" id="qty_appv<?php echo $i;?>" class="form-control qtt" style="width: 100px;" onkeyup="getbalance(<?php echo $i;?>)" onkeypress="ValidateNumberOnly();" disabled autocomplete="off">
    <?php }else{ ?>
         <input type="text" name="qty_appv[]" id="qty_appv<?php echo $i;?>" class="form-control qtt" style="width: 100px;" onkeyup="getbalance(<?php echo $i;?>)" onkeypress="ValidateNumberOnly();" disabled autocomplete="off">
    <?php } ?>
    </td>

    <td id="bal<?php echo $i;?>"><?php echo $qty_pend; ?></td>
</tr>
<!-- <tr>
    <td>
        <form>
          <textarea name="remark_msg" id="remark_msg<?php echo $row->id; ?>"  required ></textarea>
          <input type="submit" name="sbmtremark" id="sbmtremark<?php echo $row->id; ?>" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
        </form>
  </td>
</tr> -->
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
                  $(this).closest('tr').find("input[name='qty_appv[]']").val('');
               $(this).closest('tr').find('.qtt').attr('disabled', read).attr('required',$(this).prop('checked'));

            });
            
          });
</script>