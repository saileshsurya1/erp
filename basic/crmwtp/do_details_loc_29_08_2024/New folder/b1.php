<?php 
  require_once('../../auth.php');
  require_once('../../config.php'); 

  $po_no=$_POST['po_no'];
  $customer=$_POST['customer'];
  $id=$_POST['id'];
?>

<?php
    $result = mysqli_query($con,"SELECT x.*,c.*,c.id as c_id,m.`model_name` FROM `crmwtp_po_details` x,crmwtp_po_items c,crmwtp_product_details m WHERE  x.`po_no`='$po_no' AND  customer='$customer' AND x.`status`='1'  AND c.`po_id`=x.`id` AND c.`material_id`=m.`id` ORDER BY x.`id` DESC ");

      $result1 = mysqli_query($con, "SELECT * FROM crmwtp_soitems WHERE so_id ='$id' ORDER BY id DESC");
      echo "SELECT x.*,c.*,c.id as c_id,m.`model_name` FROM `crmwtp_po_details` x,crmwtp_po_items c,crmwtp_product_details m WHERE  x.`po_no`='$po_no' AND  customer='$customer' AND x.`status`='1'  AND c.`po_id`=x.`id` AND c.`material_id`=m.`id` ORDER BY x.`id` DESC ";
      exit();
      $data = [];
      while ($row3 = mysqli_fetch_object($result1)) {
          $data[] = [
              'id' => $row3->id,
              'material_id' => $row3->material_id,
              'so_issue' => $row3->so_issue,
              'qty_pend' => $row3->qty_pend,
              'qty_apprv' => $row3->qty_apprv,
              'qty_balance' => $row3->qty_balance,
          ];
      }
       print_r($data);

    $i=1;
      while ($row=mysqli_fetch_object($result)) {
        $matid=$row->material_id;

        if (isset($_POST['id'])) {
         $sql2 = "SELECT SUM(x.qty_apprv) as total_issue FROM `crmwtp_soitems` x, crmwtp_solist y  WHERE y.`po_no`='$po_no' and x.material_id='$matid' and y.customer_id='$customer' and x.so_id=y.id and y.so_status!='6' and y.id!=$id ";
        } else {
          $sql2 = "SELECT SUM(x.qty_apprv) as total_issue FROM `crmwtp_soitems` x, crmwtp_solist y  WHERE y.`po_no`='$po_no' and x.material_id='$matid' and y.customer_id='$customer' and x.so_id=y.id and y.so_status!='6'";
        }

        $res2 = mysqli_query($con, $sql2);
        $row2 = mysqli_fetch_object($res2);
?>
<?php  $qty_pend= $row->qty-$row2->total_issue; ?> 
<tr>
    <td>
      <?php 
        if ($qty_pend > 0) { 
          $matid = $row->material_id;
          $item_id=$row->c_id;
          echo $item_id;
          $isChecked = false;

          if (!empty($data)) {
            foreach ($data as $item) {
              if ($matid == $item['material_id'] && $item_id == $item['id']) {
                $isChecked = true;
                break;
              }
            }
          }
      ?>
          <input type="checkbox" name="material[]" class="checkbtntt" value="<?php echo $matid; ?>" <?php echo $isChecked ? 'checked' : ''; ?>>
      <?php 
        } else { 
      ?>   
          <input type="checkbox" name="material[]" class="checkbtntt cursor" disabled value="<?php echo $matid; ?>">
      <?php 
        } 
      ?>
    </td>
    <td><?php echo $i; ?></td>
    <td><?php echo $row->model_name ?></td>
    <td><?php echo $row->uom ?></td>
    <td><?php echo $row->hsn ?></td>
    <td>
      <?php echo $row->qty ?>
      <input type="hidden" name="qty_ord[]" id="qty_ord" class="form-control qtt" disabled value="<?php echo $row->qty ?>">
    </td>
    <td>
      <?php echo $row2->total_issue ?>
      <input type="hidden" name="qty_issue[]" id="qty_issue" disabled class="form-control qtt" style="width: 100px;" value="<?php echo $row2->total_issue ?>">
    </td>
    <td>
      <?php echo $qty_pend; ?>
      <input type="hidden" name="qty_pend[]" id="qty_pend<?php echo $i;?>" class="form-control qtt" disabled value="<?php echo $qty_pend; ?>">
    </td>
<td>
  <?php 
    if ($qty_pend > 0) { 
      $matid = $row->material_id;
      $item_id=$row->c_id;
      $isChecked = false;
      $req = '';

      if (!empty($data)) {
        foreach ($data as $item) {
          if ($matid == $item['material_id'] && $item_id == $item['id']) {
            $req1 = explode('.', $item['qty_apprv']);
            $req = $req1[0];
            $isChecked = true;
            break;
          }
        }
      }
  ?>
      <input type="text" name="qty_appv[]" id="qty_appv<?php echo $i;?>" class="form-control qtt" style="width: 100px;" onkeyup="getbalance(<?php echo $i;?>)" onkeypress="ValidateNumberOnly();" value="<?php echo $isChecked ? $req : ''; ?>" <?php echo $isChecked ? '' : 'disabled'; ?>>
  <?php 
    } else { 
  ?>   
      <input type="text" name="qty_appv[]" id="qty_appv<?php echo $i;?>" class="form-control qtt" style="width: 100px;" onkeyup="getbalance(<?php echo $i;?>)" onkeypress="ValidateNumberOnly();" disabled>
  <?php 
    } 
  ?>
</td>

    <td id="bal<?php echo $i;?>"><?php echo $qty_pend; ?></td>
</tr>
<script type="text/javascript">
  getbalance(<?php echo $i;?>);
</script>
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