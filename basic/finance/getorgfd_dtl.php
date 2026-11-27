<?php include("../config.php"); ?>
<?php 
    if(isset($_POST['scrtyp']) && $_POST['scrtyp']== 'FD' && isset($_POST['bgorgf'])){
	    $orgfd = $_POST['bgorgf'];
         echo "<option value=''>"."--- Select---"."</option>";
        $slctfdno = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `scnd_stgapv`='2' AND `fd_final_aprvl`='0' AND `remaingfd_amt` != '0.00' AND status_bg='0' AND `orgnist` ='$orgfd'");
        while($ftchfddtl = mysqli_fetch_object($slctfdno))
        {
            echo '<option value="'.$ftchfddtl->id.'">'.$ftchfddtl->fd_no.'</option>';
        }
    }
    if(isset($_POST['scrtyp']) && $_POST['scrtyp']== 'BG' && isset($_POST['bgorgf'])){
        $orgfd = $_POST['bgorgf'];
        echo "<option value=''>"."--- Select---"."</option>";
        $slctfdno = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `scnds_aprvl`='2' AND finalbg_status='0' AND `orgnstion` ='$orgfd'"); 
        while($ftchfddtl = mysqli_fetch_object($slctfdno))
        {
            echo '<option value="'.$ftchfddtl->id.'">'.$ftchfddtl->bgdoc_no.'</option>';
        }
    }
    if(isset($_POST['scrtyp']) && $_POST['scrtyp']== 'DD' && isset($_POST['bgorgf'])){
        $orgfd = $_POST['bgorgf'];
         echo "<option value=''>"."--- Select---"."</option>";
        $slctfdno = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `scndstg_apv`='2'  AND finaldd_status='0'  AND `orgns_dd` ='$orgfd'"); 
        while($ftchfddtl = mysqli_fetch_object($slctfdno))
        {
            echo '<option value="'.$ftchfddtl->id.'">'.$ftchfddtl->dd_no.'</option>';
        }
    }

?>

