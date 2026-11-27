<?php
    require_once('../../../config.php');
   
    $action=$_REQUEST['action'];


    if($action == "checkDuplict"){
        $boe_no = mysqli_escape_string($con, trim($_POST['boe_no']));
        $getInv = mysqli_query($con, "SELECT boe_no FROM `fin_lc_discunt` WHERE boe_no='$boe_no' ");
        if($getInv->num_rows > 0){
            echo "duplicate";
        }else{
            echo "available";
        }
    }
?>