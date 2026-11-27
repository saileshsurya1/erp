<?php
include("../../../config.php");

if (isset($_POST['chknme'])) {
    $creditor_type = $_POST['chknme'];
    $creditor_id = isset($_POST['creditor_id']) ? $_POST['creditor_id'] : '';

    $creditor_names = array();  // Array to hold creditor names
    if ($creditor_type == '1') {
        $query = "SELECT `id`, `supplier_name` FROM `prj_supplier`";
    } else if ($creditor_type == '2') {
        $query = "SELECT `id`, `vendor_name` FROM `prj_vendor`";
    } else if ($creditor_type == '3') {
        $query = "SELECT `id`, `transport_person` FROM `prj_transport`";
    } else {
        $query = "SELECT `id`, `prmcontact` FROM `prj_creditor`";
    }

    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        echo "<option value=''>Select Creditor Name</option>"; 
        while ($row = mysqli_fetch_assoc($result)) {
            if ($creditor_type == '1') {
                echo "<option value='" . $row['id'] . "'>" . $row['supplier_name'] . "</option>";
            } else if ($creditor_type == '2') {
                echo "<option value='" . $row['id'] . "'>" . $row['vendor_name'] . "</option>";
            } else if ($creditor_type == '3') {
                echo "<option value='" . $row['id'] . "'>" . $row['transport_person'] . "</option>";
            } else {
                echo "<option value='" . $row['id'] . "'>" . $row['prmcontact'] . "</option>";
            }
        }
    } else {
        echo "<option value=''>No creditor found</option>"; 
    }
} else {
    echo "<option value=''>No creditor type selected</option>";
}
?>
