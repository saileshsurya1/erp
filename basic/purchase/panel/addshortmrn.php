<?php include("../../config.php");?>

<?php 

$chk = count($_POST['shrt_pr']);

for($i=0; $i<$chk; $i++){


$pr_no =$_POST['shrt_pr'][$i];
$ref_po_no = $_POST['shrt_po'][$i];
$matrl_id_pr = $_POST['pr_matrl_id'][$i];
$mrn_id_pr = $_POST['pr_mrn_id'][$i];
$mrn_inv = $_POST['mrn_inv'][$i];
$mrn_supplier = $_POST['mrn_supplier'][$i];
$uom_pr = $_POST['shrt_pr_uom'][$i];
$ordr_qty_pr = $_POST[$matrl_id_pr.'pr_qty_recv'][$i];
$dispatched_qty_pr = $_POST['pr_qty_disp'][$i];
$pending_pr = $_POST[$matrl_id_pr.'pr_shrt_excs'][$i];

$insqry= mysqli_query($con, "INSERT INTO `prj_shot_mrn_pr`(`pr_no`,`po_no`,`mrn_id`, `mrn_mat_id`, `uom_pr`, `mrn_qty_recv`, `mrn_qty_disp`, `shrt_excs`) VALUES ('$pr_no','$ref_po_no' ,'$mrn_id_pr','$matrl_id_pr', '$uom_pr', '$ordr_qty_pr', '$dispatched_qty_pr', '$pending_pr')");

}

$po_qry = mysqli_query($con, "SELECT y.* FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$mrn_inv' AND x.`suplr_name_id` = '$mrn_supplier' AND x.`unique_id` = y.`unique_id` AND y.`matrl_id_pr` <> '$matrl_id_pr'");
			while ($ft_po = mysqli_fetch_object($po_qry)){
$ftqry = mysqli_query($con, "SELECT x.* FROM `prj_mrn_material_received` x WHERE x.`unique_id`='$mrn_id_pr' AND x.`mrn_matid`='$ft_po->matrl_id_pr'");	$fetch2 = mysqli_fetch_object($ftqry);		
		
				mysqli_query($con, "INSERT INTO `prj_shot_mrn_pr`(`pr_no`,`po_no`,`mrn_id`, `mrn_mat_id`, `uom_pr`, `mrn_qty_recv`, `mrn_qty_disp`, `shrt_excs`) VALUES ('$ft_po->pr_no','$ft_po->ref_po_no' ,'$mrn_id_pr','$ft_po->matrl_id_pr', '$ft_po->uom_pr', '$ft_po->dispatched_qty_pr', '$ft_po->dispatched_qty_pr', '$fetch2->shrt_excs')");
			}
 
echo $mrn_id_pr;
?>

