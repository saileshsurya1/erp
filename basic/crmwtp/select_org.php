<?php 
require_once('../auth.php');
include("../config.php"); ?>
<?php 

if(isset($_POST['d_cust_challan'])) {

  echo "<option value=''>---select---</option>"; 


     // $sql = "SELECT x.*, y.organisation, z.id as 'orgid', z.organisation as 'z_org' from  rtl_dispatch_details x, rtl_add_so y , prj_organisation z where y.organisation  = z.id and x.so_no= y.ref_id and x.customer='".$_POST['d_cust_challan']."'  group by x.so_no  ";

  echo $sql = "SELECT x.*, y.organisation, z.id as 'orgid', z.organisation as 'z_org' from  crmwtp_dispatch_details x, crmwtp_po_details y , prj_organisation z where y.organisation  = z.id and x.so_no= y.ref_id and x.customer='".$_POST['d_cust_challan']."'  group by z_org";

        $res = mysqli_query($con, $sql);
          //if(mysqli_num_rows($res) > 0) {
            while($row = mysqli_fetch_object($res)) {

              echo "<option value='".$row->orgid."'>".$row->z_org."</option>"; 
              //echo  json_encode(array('dispatch_qty' => $row->total_qty));

            }
        } 
 ?>