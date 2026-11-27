<?php
require_once('../../config.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$datetime = new DateTime();
$createdDateTime = $datetime->format('Y-m-d H:i:s'); // Format the DateTime object

$suplrId = intval($_POST['suplrId']);

// Fetch supplier details and calculate values
$result = mysqli_query($con, "SELECT * FROM `fin_inv_proc_supplier` WHERE `id`='$suplrId'");
if ($result && mysqli_num_rows($result) > 0) {
    $fet = mysqli_fetch_object($result);

    $is_tcs = $fet->is_tcs;
    $tcsprcnt = $fet->tcsprcnt;
    $challan_no = $fet->challan_no;

    // Fetch material details to calculate totals
    $sql = mysqli_query($con, "SELECT * FROM `fin_inv_proc_meterial` WHERE `status`='1' AND `inv_supplier_id`='$suplrId' AND `qty_billed` > '0'");
    $totam = 0; // Total billed value
    $gstotls = 0; // Total billed GST

    $totacttotal = 0; // Total actual value
    $totactgst = 0; // Total actual GST

    $Billedtcstot = 0; // Total billed/actual TCS
    $Actualtcstot = 0; // Total billed/actual TCS

    $netactualtotl = 0; // Total actual amount (value + GST + TCS)

    while ($row = mysqli_fetch_object($sql)) {
        $qty_billed = $row->qty_billed;
        $qty_actual = $row->qty_actual;
        $rate = $row->rate;
        $igst = $row->igst;
        $cgst = $row->cgst;
        $sgst = $row->sgst;

        // Calculate billed and actual values
        $billedValue = $qty_billed * $rate;
        $actualValue = $qty_actual * $rate;

        // Calculate GST
        $billedGST = 0;
        $actualGST = 0;

        if ($igst > 0) {
            $billedGST = $billedValue * $igst / 100;
            $actualGST = $actualValue * $igst / 100;
        } elseif ($cgst > 0 && $sgst > 0) {
            $billedGST = $billedValue * ($cgst + $sgst) / 100;
            $actualGST = $actualValue * ($cgst + $sgst) / 100;
        }

        // Update totals
        $totam += $billedValue;  // Billed value total calculation 
        $gstotls += $billedGST;  // Billed gst total Calculation 

        $totacttotal += $actualValue; // Acutal Value total Calculation 
        $totactgst += $actualGST;  // Acutal total gst value calculation 

        // Calculate TCS (if applicable) 
    }

    if ($is_tcs == 1 && $tcsprcnt > 0) {
        $Billedtcstot = (($totam + $gstotls) * $tcsprcnt / 100);
        $Actualtcstot = (($totacttotal + $totactgst) * $tcsprcnt / 100);
    }

    $grandtotal_Actual = ($totacttotal + $totactgst +$Actualtcstot);
    $grandTotal_Billed = ($totam + $gstotls + $Billedtcstot);


    // Generate UPDATE query
    $updateQuery = "UPDATE `fin_inv_proc_supplier_tcs`  SET  `billed_val` = '$totam',  `billed_gst` = '$gstotls',  `billed_tcs` = '$Billedtcstot',  `billed_tot` = '$grandTotal_Billed',  `actl_val` = '$totacttotal',  `actl_gst` = '$totactgst',  `actl_tcs` = '$Actualtcstot',  `actl_tot` = '$grandtotal_Actual' WHERE `fin_inv_proc_supplier_tcs`.`sup_id` = $suplrId ";

    // Execute the query
    // if (mysqli_query($con, $updateQuery)) {
    // Log successful query
    // $logMessage = "[" . date("Y-m-d H:i:s") . "] SUCCESS: $updateQuery - Invoice No: $challan_no" . PHP_EOL;
    
    $logMessage = "$updateQuery - Invoice No: $challan_no" . PHP_EOL;
    
    file_put_contents("success_log.txt", $logMessage, FILE_APPEND);

    echo $updateQuery;

    echo "Update successful and logged!";
    // } else {
    //     // Log error
    //     $logMessage = "[" . date("Y-m-d H:i:s") . "] ERROR: Failed to execute query: $updateQuery - " . mysqli_error($con) . PHP_EOL;
    //     file_put_contents("error_log.txt", $logMessage, FILE_APPEND);

    //     echo "Error updating record. Check error log for details.";
    // }
} else {
    echo "Supplier not found.";
}


?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap Form Example</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                Supplier Form
            </div>
            <div class="card-body">
                <form name="" id="" method="post" class="forms-sample" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="suplrId" class="form-label">Supplier ID</label>
                        <input type="number" class="form-control" id="suplrId" name="suplrId" placeholder="Enter Supplier ID">
                    </div>

                    <input type="hidden" name="mainForm" value="mainForm">

                    <button type="submit" name="submit" class="btn btn-success">Submit</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>