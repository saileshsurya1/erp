<?php
require_once('../../config.php');

if (isset($_POST['cid'])) {
    $client_id = $_POST['cid'];

    $clientquery = "SELECT y.gstin, y.mobileno, y.cusmail, y.biladd 
                    FROM fin_customers y WHERE y.id = $client_id";

    $clientResult = mysqli_query($con, $clientquery);

    if ($clientRow = mysqli_fetch_assoc($clientResult)) {
        echo json_encode([
            'gstno' => $clientRow['gstin'],
            'mobileno' => $clientRow['mobileno'],
            'mail' => $clientRow['cusmail'],
            'address' => $clientRow['biladd']
        ]);
    } else {
        echo json_encode([]);
    }
}
?>
