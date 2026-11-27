<?php
    require_once('../../../auth.php'); 
    require_once('../../../config.php'); 
?> 
<?php
    if($_POST['isuebnknmid']!='' && $_POST['orgid']!=''){
        $isuebnknmid = $_POST['isuebnknmid'];
        $orgid = $_POST['orgid'];
        $getdtls = mysqli_query($con, "SELECT id, accnum FROM `fin_bank` WHERE orgname='$orgid' AND nickname='$isuebnknmid' AND status='1' ");
        //echo "SELECT id, accnum FROM `fin_bank` WHERE orgname='$orgid' AND nickname='$isuebnknmid' AND status='1' ";
        if(mysqli_num_rows($getdtls) > 0)
        {
            echo "<option value=''>--Select Bank A/C No--</option>";
            while($ftch_dtls = mysqli_fetch_object($getdtls)){
                echo "<option value='".$ftch_dtls->id."'>".$ftch_dtls->accnum."</option>";
            }
        }
        else{
            echo "<option value=''>No Records Found</option>";
        }
    }
 ?>