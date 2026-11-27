
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['ponum'])) {
    $ponum = $_POST['ponum'];
    $sql = "SELECT DISTINCT(x.`pr_no`) as pr FROM `prj_quote_material_vitual_table` x,`prj_po_order` y WHERE x.`unique_id`=y.`unique_id` AND y.`po_no`='$ponum'";
    $res = mysqli_query($con, $sql);
    $cntres=mysqli_num_rows($res);
    if($cntres > 0)
    { ?>
    <option value=''>--SELECT--</option>
   <?php 
      while($row = mysqli_fetch_object($res))
      {
        echo "<option value='".$row->pr."'>".$row->pr."</option>";
      }
    }
    else 
    {
      echo "<option value='0'>No Records Found</option>";
    }
  }
?>










<?php
if(isset($_POST['prnumb']) && isset($_POST['ponumb'])) {
  $prno = $_POST['prnumb'];
  $ponum = $_POST['ponumb'];




// For Sub Project SubPR
  $sql = "SELECT y.`spname`,y.`id` FROM `prj_subproject` y, `prj_requisition` x WHERE x.`sp_id`= y.`id` AND x.`reqno`='$prno'";
    $res = mysqli_query($con, $sql);
    $cntres=mysqli_num_rows($res);
    if($cntres > 0)
    { 
      $row = mysqli_fetch_object($res);
      $spnameid=$row->id;
      $spnamenm=$row->spname;
    }
    else 
    {
      $spnameid='NA';
      $spnamenm='NA';
    }


//   For BMS ###########
    $sql = "SELECT y.`sub_bms`,y.`id` FROM `prj_sub_bms` y, `prj_requisition` x WHERE x.`sub_work`=y.`id` AND x.`reqno`='$prno'";

    $res = mysqli_query($con, $sql);
    $cntres=mysqli_num_rows($res);
    if($cntres > 0)
    { 
      $row = mysqli_fetch_object($res);
      $sub_bmsid=$row->id;
      $sub_bmsnm=$row->sub_bms;
    }
    else 
    {
      $sub_bmsid='NA';
      $sub_bmsnm='NA';
    }

//   For PR amount ###########
    $mtrl = mysqli_query($con,"SELECT x.* FROM `prj_quote_material_vitual_table` x,`prj_po_order` y WHERE x.`unique_id`=y.`unique_id` AND y.`po_no`='$ponum'AND x.`pr_no`=".$prno);

    $cntres=mysqli_num_rows($mtrl);
    if($cntres>0){
      while($mtrl_ftch = mysqli_fetch_object($mtrl)){
          $mtrl_id = $mtrl_ftch->material_id;
          $ttl = mysqli_query($con,"SELECT y.* FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y,`prj_po_order` z WHERE x.`unique_id`=y.`unique_id` AND z.`unique_id`=x.`unique_id` AND z.`po_no`='$ponum' AND y.`matid`='$mtrl_id' AND x.`pr_no`=".$prno);
          $ttl_ftch = mysqli_fetch_object($ttl);
          $q_ty = $mtrl_ftch->qty;
          $r_te =$ttl_ftch->rate;
          $gst = $ttl_ftch->gst_rate;
          $total = $q_ty * $r_te;
          $gst_v = $total * ($gst/100);
          $sum_ttl[] = $total + $gst_v;
        }
        $pramnt= array_sum($sum_ttl);
    }else{
      $pramnt= 0;
    }
    echo $spnameid."#".$spnamenm."#".$sub_bmsid."#".$sub_bmsnm."#".$pramnt;
} 
?>