<?php  
    require_once('../../../config.php'); 
    //print_r($_POST);
    ////////////////////////get bank name//////////////////////////////////////
    if($_POST['orgnm']!=''){
        $orgs_id = $_POST['orgnm'];
        $find=mysqli_query($con, "SELECT x.banknm, y.bankname FROM `chq_bkentry`x , `fin_bankname` y WHERE x.banknm=y.id AND `orgs`='$orgs_id' AND `apvl_status`='1' GROUP BY x.`banknm` ORDER BY y.bankname ASC");
        if(mysqli_num_rows($find) > 0){
            echo "<option value=''>--Select Bank--</option>";
            while($row=mysqli_fetch_object($find)){
                echo "<option value='".$row->banknm."'>".$row->bankname."</option>";
            }

        }else{
            echo "<option value=''>No Records Found</option>";
        }
    }
    
?>