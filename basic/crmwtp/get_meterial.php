<?php 
require_once('../auth.php');
include("../config.php"); ?>


<?php 

if(isset($_POST['invoiceid'])) {

  echo "<option value=''>---select---</option>"; 

   
      $sql = "SELECT x.* , y.*, y.material_id as yid ,z.model_name as mdl_name from crmwtp_dispatch_details x, crmwtp_dispatch_items y ,crmwtp_product_details z where x.id='".$_POST['invoiceid']."' and x.id=y.dispatch_id and z.id=y.material_id   ";


        $res = mysqli_query($con, $sql);
          //if(mysqli_num_rows($res) > 0) {
            while($row = mysqli_fetch_object($res)) {

              echo "<option value='".$row->yid."'>".$row->mdl_name."</option>"; 
              //echo  json_encode(array('dispatch_qty' => $row->total_qty));

            }
        //} 

            //SELECT x.id, y.po_id,y.material_id, z.model_name, z.id from `rtl_add_so` x,`rtl_so_items` y, `crmwtp_product_details`z where x.id=y.po_id and y.material_id=z.id and x.customer=66 
  }
  ?>