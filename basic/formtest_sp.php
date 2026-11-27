<?php
require_once('config.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$datetime = new DateTime();
$createdDateTime = $datetime->format('Y-m-d H:i:s'); // Format the DateTime object

if ((isset($_POST['submit'])) &&  isset($_POST['mainForm']) && $_POST['mainForm'] == 'mainForm') {

    $suplrId = intval($_POST['suplrId']);

    $result = mysqli_query($con, "SELECT * FROM `fin_inv_proc_supplier` WHERE `id`='$suplrId'");

    while ($fet = mysqli_fetch_object($result)) {
        // Main data section
        $is_tcs = $fet->is_tcs;
        $tcsprcnt = $fet->tcsprcnt;
        $tcstot = $fet->tcstot;
        $subtypes = $fet->subtypes;
        echo '
        <div class="container mt-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    Supplier Details
                </div>
                <div class="card-body">
                    <h5 class="card-title">Invoice Information</h5>';
        $results = mysqli_query($con, "SELECT * FROM prj_supplier WHERE id = '$fet->suplr_id' AND status='1'");
        while ($fets = mysqli_fetch_object($results)) {
            echo '<div class="card">
                                <div class="card-header bg-secondary text-white">
                                    Supplier Name
                                </div>
                                <div class="card-body">
                                    <p class="card-text"><strong>Name:</strong> ' . $fets->supplier_name . '</p>
                                </div>
                            </div>';
        }

        echo '<ul class="list-group mb-3">
                        <li class="list-group-item"><strong>MRN ID:</strong> ' . $fet->mrnid . '</li>
                        <li class="list-group-item"><strong>ID:</strong> ' . $fet->id . '</li>
                        <li class="list-group-item"><strong>Organization ID:</strong> ' . $fet->org_id . '</li>
                        <li class="list-group-item"><strong>Invoice No:</strong> ' . $fet->challan_no . '</li>
                        <li class="list-group-item"><strong>PO No:</strong> ' . $fet->po_no . '</li>
                        <li class="list-group-item"><strong>Created On:</strong> ' . $fet->created_on . '</li>
                        <li class="list-group-item"><strong>Supplier ID:</strong> ' . $fet->suplr_id . '</li>
                        <li class="list-group-item"><strong>Challan Date:</strong> ' . $fet->challan_dt . '</li>
                        <li class="list-group-item"><strong>Dispatch Date:</strong> ' . $fet->dispatch_dt . '</li>
                        <li class="list-group-item"><strong>Is TCS:</strong> ' . ($fet->is_tcs ? 'Yes' : 'No') . '</li>
                        <li class="list-group-item"><strong>Subtypes:</strong> ' . $fet->subtypes . '</li>
                        <li class="list-group-item"><strong>TCS Total:</strong> ' . $fet->tcstot . '</li>
                        <li class="list-group-item"><strong>TCS Percent:</strong> ' . $fet->tcsprcnt . '%</li>
                    </ul>
                </div>
            </div>
        </div>';

        // Querying the supplier name
    } ?>

    <div class="container">
        <table class="table table-bordered table-hover">
            <thead>
                <tr id="disp">
                    <th>Sl</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>HSN</th>
                    <th>UOM</th>
                    <th>QTY Billed</th>
                    <th>QTY Actual</th>
                    <th>Rate</th>
                    <th>Billed Amount</th>
                    <th>Actual Amount</th>
                    <th>IGST (%)</th>
                    <th>CGST (%)</th>
                    <th>SGST (%)</th>
                    <th>Billed GST Amount</th>
                    <th>Actual GST Amount</th>
                    <th>Billed Total</th>
                    <th>Actual Total</th>
                </tr>
            </thead>
            <?php
            $i = 1;
            $gsttot = 0;
            $totam = 0;
            $totacttotal = 0;
            $totactgst = 0;
            $totls = 0;
            $igst = 0;
            $cgst = 0;
            $sgst = 0;
            $qbilled_val = 0;
            $qbilled_vals = 0;
            $qactual_val = 0;
            $qactual_vals = 0;
            $qbilled_gst = 0;
            $qbilled_gsts = 0;
            $qactual_gsts = 0;
            $gstotls = 0;
            $otherdeduction = 0;

            $sql = mysqli_query($con, "select * from fin_inv_proc_meterial where status='1' and inv_supplier_id='$suplrId' and qty_billed > '0'") or die(mysqli_error($con));
            while ($row = mysqli_fetch_object($sql)) {
                $rcid = $row->id;
                $descp = $row->descp;
                $type  = $row->type;
                $hsn = $row->hsn;
                $uom = $row->uom;
                $qty_billed = $row->qty_billed;
                $qty_actual = $row->qty_actual;
                $rate = $row->rate;
                $total = $row->total;
                $acttotal = $qty_actual * $rate;
                $totacttotal += $acttotal;
                $igst = $row->igst;
                $cgst = $row->cgst;
                $sgst = $row->sgst;
                $igstamnt = $row->igstamnt;
                $cgstamnt = $row->cgstamnt;
                $sgstamnt = $row->sgstamnt;
                //$gstamnt = $row->gstamnt;   
                $gstamntw = $row->gstamnt;
                $totl = $row->totl;

                if ($igst > 0) {
                    $totgst = $acttotal * $igst / 100;
                } else if ($cgst > 0 && $sgst > 0) {
                    $totgst = $acttotal * ($cgst + $sgst) / 100;
                } else $totgst = 0;

                $totactgst += $totgst;

                if (is_numeric($descp)) {

                    $sqlq = mysqli_query($con, "select * from fin_grouping_subtype where status='1' and id='$descp'") or die(mysqli_error($con));
                    while ($rowq = mysqli_fetch_object($sqlq)) {
                        $descp = $rowq->subtypenm;
                    }
                }

                $gstamnt = $igstamnt + $cgstamnt + $sgstamnt;
                $gst_rate = $igst + $cgst + $sgst;
                if ($type == 0) {
                    if ($igst != 0 || $cgst != 0 || $sgst != 0) {
                        $totam -= $total;
                        $totls -= $totl;
                        $gstotls -= $gstamntw;
                    } else {
                        $otherdeduction += $total;
                    }
                } else if ($type == 1) {
                    $gstotls += $gstamntw;
                    $totam += $total;
                    $totls += $totl;
                } else {
                    $gstotls += $gstamntw;
                    $totam += $total;
                    $totls += $totl;
                }
            ?>
                <tbody>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php if ($type == 1) {
                                echo 'CR';
                            } else if ($type == 0) {
                                echo 'DR';
                            }; ?></td>
                        <td><?php echo $descp; ?></td>
                        <td><?php echo $hsn; ?></td>
                        <td><?php echo $uom; ?></td>
                        <td><?php echo $qty_billed; ?></td>
                        <td><?php echo $qty_actual; ?></td>
                        <td><?php echo $rate; ?></td>
                        <td><?php echo $total; //Billed Total Amount
                            ?></td>
                        <td><?php echo $acttotal; //Actual Total Amount
                            ?></td>
                        <td><?php echo $igst; ?></td>
                        <td><?php echo $cgst; ?></td>
                        <td><?php echo $sgst; ?></td>
                        <td><?php echo $gstamnt; //Billed gst Total
                            ?></td>
                        <td><?php echo $totgst; //Actual gst Total
                            ?></td>
                        <td><?php echo $totl; //Billed Grand Total
                            ?></td>
                        <td><?php echo ($totgst + $acttotal); //Actual Grand Total
                            ?></td>
                    </tr>
                </tbody>
            <?php
                $i++;
            }

            $netactualtotl = $totacttotal + $totactgst;

            $totls -= $otherdeduction;
            ?>
            <tr>
                <td style="text-align:right;" colspan="8"><b>Total Amount :- </b></td>
                <td style="text-align:left;" colspan="1"><?php echo $totam; ?></td>
                <td style="text-align:left;" colspan="1"><?php echo $totacttotal; ?></td>
                <td style="text-align:right;" colspan="3"><b>Grand Total & GST :- </b></td>
                <td style="text-align:left;" colspan="1"><?php echo $gstotls; ?></td>
                <td style="text-align:left;" colspan="1"><?php echo $totactgst; ?></td>
                <td style="text-align:left;" colspan=""><?php echo $totls; ?></td>
                <td style="text-align:left;" colspan=""><?php echo $netactualtotl; ?></td>
            </tr>
        </table>
        <b>Is TCS Applicable : </b>
        <b><?php if ($is_tcs == '1') {
                echo 'Yes';
            } else {
                $tcstot = 0;
                echo 'No';
            } ?></b>
        <?php
        if ($is_tcs == '1') {
        ?>
            <table id="tcstable" class="table table-bordered" border="1" style="pointer-events:none;">
                <tr class="text-center">
                    <td>
                        <b>
                            <?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1' and id='$subtypes'");
                            while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                echo $fthbms->subtypenm;
                            }
                            ?>
                        </b>
                    </td>
                    <td>
                        <b>TCS Percentage : <?php echo $tcsprcnt ?> </b>
                    </td>
                    <td>
                        <b>TCS Value : <?php echo $tcstot; ?> </b>
                    </td>
                </tr>
            </table>
        <?php
        }
        ?>
    </div>

    <form action="" method="post" class="forms-sample" enctype="multipart/form-data">
        <input type="hidden" name="UpdateForm" value="UpdateForm">
        <input type="hidden" name="suplrId" value="<?php echo $suplrId; ?>">
        <div class="row">
            <div class="col-lg-12 mt-4">
                <h5 class="text-center text-danger mb-4">Create the Update Query</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Billed Value</th>
                                <th>Billed GST</th>
                                <th>Billed TCS</th>
                                <th>Billed Total</th>
                                <th>Actual Value</th>
                                <th>Actual GST</th>
                                <th>Actual TCS</th>
                                <th>Actual Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" class="form-control" name="Billed_value" id="Billed_value" value="<?php echo $totam; ?>" required></td>
                                <td><input type="text" class="form-control" name="Billed_GST" id="Billed_GST" value="<?php echo $gstotls; ?>" required></td>
                                <td><input type="text" class="form-control" name="Billed_TCS" id="Billed_TCS" value="<?php echo $tcstot; ?>" required></td>
                                <td><input type="text" class="form-control" name="Billed_Total" id="Billed_Total" value="<?php echo $totls ?>" required></td>
                                <td><input type="text" class="form-control" name="Actual_value" id="Actual_value" value="<?php echo $totacttotal; ?>" required></td>
                                <td><input type="text" class="form-control" name="Actual_GST" id="Actual_GST" value="<?php echo $totactgst; ?>" required></td>
                                <td><input type="text" class="form-control" name="Actual_TCS" id="Actual_TCS" value="<?php echo $tcstot; ?>" required></td>
                                <td><input type="text" class="form-control" name="Actual_Total" id="Actual_Total" value="<?php echo $netactualtotl; ?>" required></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <textarea class="form-control" name="" id=""><?php echo "UPDATE `fin_inv_proc_supplier_tcs` SET `billed_val` = '$totam', `billed_gst` = '$gstotls', `billed_tcs` = '$tcstot', `billed_tot` = '$totls', `actl_val` = '$totacttotal', `actl_gst` = '$totactgst', `actl_tcs` = '$tcstot', `actl_tot` = '$netactualtotl' WHERE `fin_inv_proc_supplier_tcs`.`sup_id` = $suplrId"; ?></textarea>
                <div class="text-center mt-3">
                    <input type="submit" name="submit" class="btn btn-danger" value="Submit">
                </div>
            </div>
        </div>

    </form>


<?php
} else if ((isset($_POST['submit'])) &&  $_POST['UpdateForm'] == 'UpdateForm') {
    $suplrId = $_POST['suplrId'];
    $Billed_value = $_POST['Billed_value'];
    $Billed_GST = $_POST['Billed_GST'];
    $Billed_TCS = $_POST['Billed_TCS'];
    $Billed_Total = $_POST['Billed_Total'];
    $Actual_value = $_POST['Actual_value'];
    $Actual_GST = $_POST['Actual_GST'];
    $Actual_TCS = $_POST['Actual_TCS'];
    $Actual_Total = $_POST['Actual_Total'];

    $sqlUpdateQuery = "UPDATE `fin_inv_proc_supplier_tcs` SET `billed_val` = '$Billed_value', `billed_gst` = '$Billed_GST', `billed_tcs` = '$Billed_TCS', `billed_tot` = '$Billed_Total', `actl_val` = '$Actual_value', `actl_gst` = '$Actual_GST', `actl_tcs` = '$Actual_TCS', `actl_tot` = '$Actual_Total' WHERE `fin_inv_proc_supplier_tcs`.`sup_id` = $suplrId";

    echo "<textarea class='form-control'> $sqlUpdateQuery </textarea>";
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