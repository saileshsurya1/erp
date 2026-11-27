<?php require_once('../../auth.php');
require_once('../../config.php');
?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['old_id'];
    $suplier_id = $_POST['supplier_id'];
    $query = "UPDATE `pur_supplier` SET `old_id` = '$suplier_id' WHERE `id` = '$id'";
    $query2 = "UPDATE `prj_supplier` SET `new_sup_id` = '$id' WHERE `id` = '$suplier_id'";
    if (mysqli_query($con, $query)) {
        mysqli_query($con, $query2);
        echo "Supplier is Linked with Creditor.";
    } else {
        echo "Error : " . mysqli_error($con);
    }
} else {
    echo "No Supplier is Linked.";
}
?>