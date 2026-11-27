<?php 
require_once('../auth.php');
include("../config.php"); ?>
<?php 

if(isset($_POST['id_material'])) {

$invoiceid=$_POST['invoiceid'];

      $sql = "SELECT y.material_id, y.dispatch_qty as ydispatch, z.hsn as zhsn, z.uom as zuom  from crmwtp_dispatch_items y ,crmwtp_product_details z  where  y.material_id=z.id   and y.dispatch_id='$invoiceid' and y.material_id='".$_POST['id_material']."'";
       $res = mysqli_query($con, $sql);
       $row = mysqli_fetch_object($res);

 $sum = mysqli_query($con,"SELECT sum(y.qty) as som,x.return_status from crmwtp_return_inward_items y,crmwtp_return_inward x where y.invoice_number='$invoiceid' and x.return_status!='2' and y.return_id = x.id");

 $row2=mysqli_fetch_object($sum);
  $counts = mysqli_num_rows($sum);

 if($counts>0)
 {
     $qty_pend=$row->ydispatch-$row2->som;

 }else{
       $qty_pend=$row->ydispatch;

 }

    //if(mysqli_num_rows($res) > 0) {
            	
		echo  json_encode(array('uom'=>$row->zuom ,'hsn_code' => $row->zhsn,'dispatched_qty'=>$row->ydispatch, 'qty_pend'=>$qty_pend));
        } 
 ?>




