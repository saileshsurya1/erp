<?php
    require_once('../../config.php');
    require_once('../../checksession.php'); 
   
    $action=$_REQUEST['action'];


    if($action == "checkDuplict"){
        $accntnum = mysqli_escape_string($con, trim($_POST['accntnum']));
        $getInv = mysqli_query($con, "SELECT accntnum FROM `fin_bankaccount` WHERE accntnum='$accntnum' ");
        if($getInv->num_rows > 0){
            echo "duplicate";
        }else{
            echo "available";
        }
    }
?>