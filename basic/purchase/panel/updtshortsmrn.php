<?php include("../../config.php");?>

<?php 

$chk = count($_POST['shrt_pr']);

for($i=0; $i<$chk; $i++){

$mrn_id_pr = $_POST['pr_mrn_id'][$i];
$matrl_id_pr = $_POST['pr_matrl_id'][$i];
$shrt_id_pr = $_POST['shrt_pr'][$i];
$ordr_qty_pr = $_POST[$shrt_id_pr.$matrl_id_pr.'pr_qty_recv'][$i];
$id = $_POST['mrn_id'][$i];
$pending_pr = $_POST[$shrt_id_pr.$matrl_id_pr.'pr_shrt_excs'][$i];

$insqry= mysqli_query($con, "UPDATE `prj_shot_smrn_pr` SET `mrn_qty_recv` = '$ordr_qty_pr', `shrt_excs` = '$pending_pr' WHERE `id` = '$id'");

}


 
echo $mrn_id_pr;
?>

