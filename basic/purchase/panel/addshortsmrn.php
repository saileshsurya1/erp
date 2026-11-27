<?php include("../../config.php");?>

<?php 

$chk = count($_POST['shrt_pr']);

for($i=0; $i<$chk; $i++){


$pr_no =$_POST['shrt_pr'][$i];
$ref_po_no = $_POST['shrt_po'][$i];
$matrl_id_pr = $_POST['pr_matrl_id'][$i];
$mrn_id_pr = $_POST['pr_mrn_id'][$i];
$smrn_id_pr = $_POST['pr_smrn_id'][$i];
$shrt_id_pr = $_POST['shrt_pr'][$i];
//$mrn_inv = $_POST['mrn_inv'][$i];
//$mrn_supplier = $_POST['mrn_supplier'][$i];
$uom_pr = $_POST['shrt_pr_uom'][$i];
$ordr_qty_pr = $_POST[$matrl_id_pr.'pr_qty_recv'][$i];
//$dispatched_qty_pr = $_POST['pr_qty_disp'][$i];
//$pending_pr = $_POST[$matrl_id_pr.'pr_shrt_excs'][$i];
if($ordr_qty_pr > 0){
$insqry= mysqli_query($con, "INSERT INTO `prj_shot_smrn_pr`(`pr_no`,`po_no`,`mrn_id`,`smrn_id`, `mrn_mat_id`, `uom_pr`, `mrn_qty_recv`) VALUES ('$pr_no','$ref_po_no' ,'$mrn_id_pr','$smrn_id_pr' ,'$matrl_id_pr', '$uom_pr', '$ordr_qty_pr')");

}
}
 
echo $mrn_id_pr;
?>

