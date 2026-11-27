<?php include("../config.php"); ?>

<?php
  if(isset($_POST['ponum']) && isset($_POST['prnum'])) { 
    $po_nm = $_POST['ponum'];
    $pr_nm = $_POST['prnum'];

    // Getting Sub-Project
    $sp_qry = mysqli_query($con,"SELECT y.`spname` FROM `prj_subproject` y, `prj_requisition` x WHERE x.`sp_id`= y.`id` AND x.`reqno`='$pr_nm'");
    $fthsp = mysqli_fetch_object($sp_qry);
    $subprj = $fthsp->spname;


    // Getting BMS
    $bms_qry = mysqli_query($con,"SELECT y.`sub_bms` FROM `prj_sub_bms` y, `prj_requisition` x WHERE x.`sub_work`=y.`id` AND x.`reqno`='$pr_nm'");
    $bms_ftch = mysqli_fetch_object($bms_qry);
    $bms = $bms_ftch->sub_bms;


    // Getting PR Amount
    $mtrl = mysqli_query($con,"SELECT x.* FROM `prj_quote_material_vitual_table` x,`prj_po_order` y WHERE x.`unique_id`=y.`unique_id` AND y.`po_no`='$po_nm'AND x.`pr_no`='$pr_nm'");
    while($mtrl_ftch = mysqli_fetch_object($mtrl)) {

      $mtrl_id = $mtrl_ftch->material_id;

      $ttl = mysqli_query($con,"SELECT y.* FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y,`prj_po_order` z WHERE x.`unique_id`=y.`unique_id` AND z.`unique_id`=x.`unique_id` AND z.`po_no`='$po_nm' AND y.`matid`='$mtrl_id' AND x.`pr_no`= '$pr_nm'");

      $ttl_ftch = mysqli_fetch_object($ttl);

      $q_ty = $mtrl_ftch->qty;
      $r_te =$ttl_ftch->rate;
      $gst = $ttl_ftch->gst_rate;
      $total = $q_ty * $r_te;
      $gst_v = $total * ($gst/100);
      $sum_ttl[] = $total + $gst_v;
    }
    
    $pramnt = array_sum($sum_ttl);


    // Final Results Passing through JSON Encode
    $final_data = ['sbprjct' => $subprj, 'blng_mlstn' => $bms, 'pramt' => $pramnt];
    echo json_encode($final_data);
  }
?>