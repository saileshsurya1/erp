<?php 
include("../../config.php");
error_reporting(0);

if(isset($_POST['material'])) {
    // Assuming these values are passed via POST or defined elsewhere
    $s_d = mysqli_real_escape_string($con, $_POST['material']);
    $project = mysqli_real_escape_string($con, $_POST['project']);
    $subproject = mysqli_real_escape_string($con, $_POST['subproject']);
    $vendor = mysqli_real_escape_string($con, $_POST['vendor']);
    
    // Assuming $id, $s_id, and $vndrn are defined elsewhere
    
    $mt_stock = mysqli_query($con, "SELECT (SUM(x.transac_receivedQty) - SUM(x.transac_issuedQty)) AS openingBalance 
                                    FROM prj_vendor_material_transaction_svp x  
                                    WHERE x.transac_material = '$s_d'
                                    AND x.transac_stat ='1' 
                                    AND x.transac_project='$project' 
                                    AND x.transac_subProject='$subproject' 
                                    AND x.transac_store='$vendor'");

    if($mt_stock) {
        $ft_stock = mysqli_fetch_object($mt_stock);
        $stock_qty = $ft_stock->openingBalance; 
        //echo $stock_qty;
         echo ($stock_qty)?$stock_qty:0;  
    } else {
        echo "Error executing query: " . mysqli_error($con);
    }
}
?>
