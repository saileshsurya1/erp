<?php include("../../config.php"); ?>
<?php  error_reporting(0);?>
    <?php

    if(isset($_POST['material'])) {
        $s_d = $_POST['material'];
        //$p_id=$_POST['p_id'];
            $m_qry = mysqli_query($con, "SELECT uom FROM prj_material WHERE id='$s_d'");
            $m_ftch = mysqli_fetch_object($m_qry);

            echo $m_ftch->uom;
}  
?>
         