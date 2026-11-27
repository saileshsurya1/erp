<?php include("../config.php"); ?>

<?php
  if(isset($_POST['socustmr_id'])) {
    $comp=$_POST['company'];
    echo'<option value="">Select</option>';
      $sql = "SELECT x.* FROM `crmwtp_return_inward` x, crmwtp_return_inward_return_item y WHERE x.`status` = '1' AND x.`return_status`='1' and x.`customer_id`='".$_POST['socustmr_id']."' and x.stock_qlty='2' and y.organisation_id='$comp' and y.return_id=x.id group by y.`return_id`  ";
        $res = mysqli_query($con, $sql);
          if(mysqli_num_rows($res) > 0) {
            while($row = mysqli_fetch_object($res)) {

              $matid=$row->material_id;
              $rin_no=$row->id;
               $sql2 = "SELECT SUM(x.disp_qty) as total_issue FROM `crmwtp_dispatch_item_invoice` x, crmwtp_dispatch_warranty y  WHERE x.`return_id`='$rin_no'  and x.disp_warranty_id=y.id and y.dispatch_status!='2' ";
                $res2 = mysqli_query($con, $sql2);
                $row2 = mysqli_fetch_object($res2);
                $total_issue=$row2->total_issue;

                $sql_ret="SELECT SUM(qty) as total_retn FROM crmwtp_return_inward_items where return_id='$rin_no' and status='1'";
                $res_ret = mysqli_query($con, $sql_ret);
                $row_ret = mysqli_fetch_object($res_ret);
                $total_retun=$row_ret->total_retn;
                $pend=$total_retun-$total_issue;
                if($pend!=0)
                {
              echo "<option value='".$row->id."'>".$row->return_inward_no."</option>"; 
                }

            }
        } 
  }
?>