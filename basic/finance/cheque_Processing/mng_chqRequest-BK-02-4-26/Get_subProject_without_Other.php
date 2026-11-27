<?php 
include("../../../config.php"); 

if (!empty($_REQUEST['prjj']) && !empty($_REQUEST['supl'])) {
  
    $prj  = intval($_REQUEST['prjj']);
    $supl = intval($_REQUEST['supl']);
    $getsprj = mysqli_query($con, "SELECT x.prj_id,x.sp_id,y.id,y.`spname` FROM `prj_po_order` x,`prj_subproject` y WHERE x.`sp_id`=y.`id` AND x.`status`='1' AND x.`prj_id`='$prj' AND x.`supl_name`='$supl' AND x.sp_id>0 GROUP BY x.sp_id");

    if (mysqli_num_rows($getsprj) > 0) {
        $option .="<option value=''>---Select Sub Project---</option>";
        while ($row = mysqli_fetch_object($getsprj)) {
           $option .="<option value='" . htmlspecialchars($row->id, ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($row->spname, ENT_QUOTES, 'UTF-8') . "</option>";
        }
    } else {
        $option .="<option value=''>No Record Found</option>";
    }
    echo $option;
    exit(); 
}
?>
