<?php include("../config.php"); ?>
<?php 
    if(isset($_POST['scrtyp']) && $_POST['scrtyp'] == "BG" && isset($_POST['organisationid'])){
	    $organisationid = $_POST['organisationid'];
        $slctfdno = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `scnds_aprvl`='2' AND finalbg_status='0' AND `orgnstion` ='$organisationid'"); 
        while($ftchfddtl = mysqli_fetch_object($slctfdno))
        {
            echo '<option value="'.$ftchfddtl->id.'">'.$ftchfddtl->bgdoc_no.'</option>';
            }
    }
    if(isset($_POST['scrtyp']) && $_POST['scrtyp'] == "DD" && isset($_POST['organisationid'])){
        $organisationid = $_POST['organisationid'];
        $slctfdno = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `scndstg_apv`='2' AND finaldd_status='0' AND `orgns_dd` ='$organisationid'"); 
        while($ftchfddtl = mysqli_fetch_object($slctfdno))
        {
            echo '<option value="'.$ftchfddtl->id.'">'.$ftchfddtl->dd_no.'</option>';
        }
    }

?>

