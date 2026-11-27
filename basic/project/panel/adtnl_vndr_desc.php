<?php include("../../config.php"); ?>
<?php  error_reporting(0);?>
    <?php

    if(isset($_POST['p_id'])) {
        $s_d = $_POST['bms'];
        $p_id=$_POST['p_id'];
        // echo "SELECT x.`unique_id`,y.*,z.* ,y.`id` as yid,z.`id` as zid FROM `prj_manpower_tow_rate` x,`prj_bms_work_mstr_rate` y,`prj_sub_bms_rate` z WHERE x.`unique_id`=y.`unique_id` AND y.`id`= z.`main_bms_id` AND z.`bms_type`='Work' AND y.`id`='$s_d' AND z.`id`='$p_id'";exit();
            $m_qry = mysqli_query($con, "SELECT x.`unique_id`,y.*,z.* ,y.`id` as yid,z.`id` as zid FROM `prj_manpower_tow_rate` x,`prj_bms_work_mstr_rate` y,`prj_sub_bms_rate` z WHERE x.`unique_id`=y.`unique_id` AND y.`id`= z.`main_bms_id` AND z.`bms_type`='Work' AND y.`id`='$s_d' AND z.`id`='$p_id'");
            $m_ftch = mysqli_fetch_object($m_qry);
 echo $m_ftch->alias_name;
}     
?>
          