<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['s_nm'])) {

$nm = $_POST['s_nm'];

  $sql = "SELECT * from fin_local_supplier where id='$nm' and status='1'";

  $res = mysqli_query($con, $sql);
//######## date  created on #########################
  if(mysqli_num_rows($res) > 0) 
  {
		$row = mysqli_fetch_object($res);
  
    $date=$row->created_on; 
    $mail=$row->cusmail;
    $contactnumber=$row->mobileno;
    $gstno=$row->gstin;
    $bilcntry=$row->bilcntry;
    $biladd=$row->biladd;
    $bilcity=$row->bilcity;
    $bilstate=$row->bilstate;
    $bilzip=$row->bilzip;
    $prmcontnm=$row->prmcontnm;
  }else{
    $date="NA";
    $mail="NA";
    $contactnumber="NA";
    $gstno="NA";
    $bilcntry="NA";
    $biladd="NA";
    $bilcity="NA";
    $bilstate="NA";
    $bilzip="NA";
    $prmcontnm="NA";
  }
  echo $date.'*'.$mail.'*'.$contactnumber.'*'.$gstno.'*'."$biladd ,$bilcity ,$bilstate , $bilcntry, $bilzip".'*'.$prmcontnm;
}



if(isset($_POST['orgid'])) {
  $nm = $_POST['orgid'];
  $sql = "SELECT y.* from pur_address x, prj_state y where x.`org_id`=".$nm." and x.`sid`=y.`id` and x.`addrss_type`='Billing Address'";
$res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0){ ?>
     <option value=''>--Select State--</option>
   <?php while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->sname."</option>";
    }
  }else{ ?>
    <option value=''> No Records Found </option>
 <?php
  }
}



if(isset($_POST['sid'])) {
$nm = $_POST['sid'];

  $sql = "SELECT gst_no from pur_address where sid='$nm' and status='1'";

  $res = mysqli_query($con, $sql);
//######## date  created on #######      ######## ##
  if(mysqli_num_rows($res) > 0) 
  {
    $row = mysqli_fetch_object($res);
  
    $gstin=$row->gst_no; 
  }else{
    $gstin="NA";
  }
  echo $gstin;
}




// if(isset($_POST['sid'])) {
// $nm = $_POST['sid'];

//   $sql = "SELECT gst_no from pur_address where sid='$nm' and status='1'";

//   $res = mysqli_query($con, $sql);
// //######## date  created on #######      ######## ##
//   if(mysqli_num_rows($res) > 0) 
//   {
//     $row = mysqli_fetch_object($res);  
//     $gstin=$row->gst_no;
//   }else{
//     $gstin="NA";
//   }
//   echo $gstin;
// }///////////////////




  if(isset($_POST['bms'])) {
    $nm = $_POST['bms'];
    $sql = "SELECT sub_bms,id from prj_sub_bms where `project_id`=$nm and `bms_type`='Supply'";
    $res = mysqli_query($con, $sql);

    if(mysqli_num_rows($res) > 0) 
      { ?>
    <option value=''>--SELECT--</option>
   <?php 
      while($row = mysqli_fetch_object($res)) 
      {
        echo "<option value='".$row->id."'>".$row->sub_bms."</option>";
      }
    }
    else 
    {
      echo "<option value=''>No Records Found</option>";
    }
  }


if(isset($_POST['prj_sub'])) {
$nm = $_POST['prj_sub'];
$sql = "SELECT * from prj_subproject where `pid`=".$nm;
$res = mysqli_query($con, $sql);

  if(mysqli_num_rows($res) > 0) {?>

     <option value=''>--SELECT--</option>

   <?php while($row = mysqli_fetch_object($res)) {

      echo "<option value='".$row->id."'>".$row->spname."</option>";
    }
  }
}

if(isset($_POST['entity'])) {
$nm = $_POST['entity'];

  $sql = "SELECT hsn_code from prj_material where `id`='$nm'";

  $res = mysqli_query($con, $sql);
//######## date  created on #######      ######## ##
  if(mysqli_num_rows($res) > 0) 
  {
    $row = mysqli_fetch_object($res);  
    $hsn_code=$row->hsn_code;
  }else{
    $hsn_code="NA";
  }
  echo $hsn_code;
} 


if(isset($_POST['uom'])) {
$nm = $_POST['uom'];
$res = mysqli_query($con, "SELECT id,uom from prj_material where `id`='$nm'");

  if(mysqli_num_rows($res) > 0) {?>

     <option value=''>--SELECT--</option>

   <?php while($row = mysqli_fetch_object($res)) {

      echo "<option value='".$row->id."'>".$row->uom."</option>";
    }
  }
}

?>