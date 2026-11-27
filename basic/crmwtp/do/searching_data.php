<?php require_once('../../auth.php');
include("../../config.php"); ?>

<?php
  if(isset($_POST['socustmr_id'])) {
    echo'<option value="">Select</option>';
     $sql = "SELECT x.* FROM `crmwtp_po_details` x WHERE x.`status` = '1' AND x.`po_status`='1' and customer='".$_POST['socustmr_id']."'  ";
     $res = mysqli_query($con, $sql);
     $sql1 = mysqli_query($con,"SELECT po_no FROM crmwtp_solist WHERE id='".$_POST['id']."' ");
     $fetch = mysqli_fetch_object($sql1);
     $selected_po = $fetch->po_no;
    if(mysqli_num_rows($res) > 0) {
      while($row = mysqli_fetch_object($res)) {
        $selected = ($row->po_no == $selected_po) ? 'selected' : '';
        echo "<option value='".$row->po_no."' $selected>".$row->ref_id."</option>"; 
      }
    } 
  }


  if(isset($_POST['factory'])) {
    $factory = $_POST['factory'];
      $sql = "SELECT x.* FROM `crmwtp_factory` x WHERE x.`status` = '1' AND x.`id`='$factory'   ";
    $res = mysqli_query($con, $sql);
    $row = mysqli_fetch_object($res);
    echo  json_encode(array('factory_contact' => $row->contact_person,'factory_cell'=>$row->cell ));
    
  }

  if(isset($_POST['po_no'])) {
    $po_no = $_POST['po_no'];
    $customer = $_POST['customer'];
      $sql = "SELECT x.* FROM `crmwtp_po_details` x WHERE x.`status` = '1' AND x.`po_status`='1' AND x.`po_no`='$po_no' AND x.`customer`='$customer'   ";
    $res = mysqli_query($con, $sql);
    $row = mysqli_fetch_object($res);
    $po_org=getCompanyName($con,$row->organisation);
    echo json_encode(array('po_contact' => $row->shipping_contperson,'po_cell'=>$row->shipping_phone,'po_org'=>$po_org ,'po_id'=>$row->id));
    
  }
  function getCompanyName($con,$comid){
    $splyqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$comid'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->organisation;
  }
?>