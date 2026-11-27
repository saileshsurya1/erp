<?php 
require_once('../auth.php');
include("../config.php"); ?>
<?php 

if(isset($_POST['dispatched_cust'])) {

  echo "<option value=''>---select---</option>"; 
 
   $org_id= $_POST['org_id'];


     $sql = "SELECT x.*, y.organisation from  crmwtp_dispatch_details x, crmwtp_po_details y where x.so_no= y.ref_id and x.customer='".$_POST['dispatched_cust']."' and y.organisation='$org_id' and x.`dispatch_status`='3'";

     // $sql = "SELECT *  from  rtl_dispatch_details where customer='".$_POST['d_cust_challan']."'   ";


        $res = mysqli_query($con, $sql);
          //if(mysqli_num_rows($res) > 0) {
            while($row = mysqli_fetch_object($res)) {

              echo "<option value='".$row->id."'>".$row->invoice_no."</option>"; 
              //echo  json_encode(array('dispatch_qty' => $row->total_qty));

            }
        //} 

            //SELECT x.id, y.po_id,y.material_id, z.model_name, z.id from `rtl_add_so` x,`rtl_so_items` y, `crmwtp_product_details`z where x.id=y.po_id and y.material_id=z.id and x.customer=66 
  }
  ?>
  