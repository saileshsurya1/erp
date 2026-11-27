<?php include("../../config.php"); ?>
<?php
	$vid = $_POST['vid'];
	$sid = $_POST['sid'];
	$hab_nm = $_POST['hab_nm'];
    $zi = $_POST['zi'];
    $p_nm = $_POST['p_nm'];
    $sp_nm = $_POST['sp_nm'];
    $jo_no = $_POST['jo_no'];
	if(isset($_POST['vid'])) 
        { 
            $k = 0;
            $qry = mysqli_query($con,"SELECT SUM(y.`qty`) as asqty FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` = '$vid' AND x.`unique_id` = y.`unique_id` AND y.`habitat` = '$hab_nm' AND y.`bms` = '$sid' and x.`vendor_jo`='$jo_no' ");

            $ftch_qry = mysqli_fetch_object($qry);

            $qry1 = mysqli_query($con,"SELECT SUM(wrkng_unit) as wrkunt FROM `prj_dpr_subwork` WHERE project_name = '$p_nm' AND sub_prj_id = '$sp_nm' AND habitat = '$hab_nm' AND sub_work = '$sid' AND vendor_name = '$vid' AND activity = 'Completed' ");

            $ftch_qry1 = mysqli_fetch_object($qry1);
            

            if(isset($ftch_qry->asqty)){
                $allqty = $ftch_qry->asqty;
                $unt_prc = number_format(100/$allqty,2);
            }else{
                $allqty = '0';
                $unt_prc = '0';
            }

            

            $unty = $ftch_qry1->wrkunt;

            $mns = $allqty - $unty;

            echo $allqty.'*'.$mns.'*'.$unt_prc;
        } 
?>