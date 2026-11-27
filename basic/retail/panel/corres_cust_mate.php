<?php include("../../config.php"); ?>


<?php 

if(isset($_POST['d_cust'])) {

  echo "<option value=''>---select---</option>"; 

   
      $sql = "SELECT x.* , x.id as `xid`, y.so_no, z.so_no as `zso`, z.material_id FROM `crmwtp_product_details` x ,`rtl_dispatch_details` y, `rtl_dispatch_items` z WHERE x.`status` = '1' AND y.`dispatch_status`='1' and y.so_no = z.so_no and z.material_id= x.id and y.customer='".$_POST['d_cust']."' group by zso  ";


        $res = mysqli_query($con, $sql);
          //if(mysqli_num_rows($res) > 0) {
            while($row = mysqli_fetch_object($res)) {

              echo "<option value='".$row->xid."'>".$row->model_name."</option>"; 
              //echo  json_encode(array('dispatch_qty' => $row->total_qty));

            }
        //} 
  }
  ?>