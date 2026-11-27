<?php
require_once('../../config.php');

$purpose = $_POST['purpose'];

echo '<option value="">--Select Party--</option>';

if ($purpose == 'Supplier') {

    $qry = mysqli_query(
        $con,
        "SELECT DISTINCT 
            a.id,
            a.supplier_name

        FROM prj_supplier a

        ORDER BY a.supplier_name ASC"
    );

    while ($row = mysqli_fetch_object($qry)) {

        echo '<option value="'.$row->id.'">'.$row->supplier_name.'</option>';
    }

} else if ($purpose == 'Vendor') {

    $qry = mysqli_query(
        $con,
        "SELECT DISTINCT 
            a.id,
            a.vendor_name

        FROM prj_vendor a


        ORDER BY a.vendor_name ASC"
    );

    while ($row = mysqli_fetch_object($qry)) {

        echo '<option value="'.$row->id.'">'.$row->vendor_name.'</option>';
    }
}
?>