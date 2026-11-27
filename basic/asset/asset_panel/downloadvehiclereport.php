<?php require_once "../../auth.php"; ?>
<?php require_once "../../config.php"; ?>
<?php
error_reporting(E_ALL);
$filename = "asset_vehicle_report_sheet.csv";
$file = fopen($filename, "w");
$lineData = [
    "Slno",
    "Asset No.",
    "Asset Name",
    "Date",
    "Present Reading",
    "Reading",
    "Project Site",
    "Used By",
];
fputcsv($file, $lineData);
if (isset($_GET["empid"]) || isset($_GET["spname"])) {
    $spname = $_GET["spname"];
    $search = $_GET["select_search"];
    if (
        isset($_GET["sdate"]) ||
        isset($_GET["tdate"]) ||
        isset($_GET["spname"])
    ) {
        if ($_GET["sdate"] != "" && $_GET["tdate"] != "") {
            $spdate = $_GET["sdate"];
            $pdate = $_GET["tdate"];
            $SESSION["pdate"] = $pdate;
            $result = mysqli_query(
                $con,
                "SELECT * FROM `aset_vehicle_report` WHERE `status`='1'  AND `date` BETWEEN  '$spdate' AND '$pdate' AND `status`='1' ORDER BY `aset_no`,`id` DESC"
            );
        } elseif ($_GET["spname"] != "") {
            $search = $_GET["select_search"];
            // Prevent SQL-Injection
            if ($search == 1) {
                $spname = $_GET["spname"];
                $result = mysqli_query(
                    $con,
                    "SELECT * FROM `aset_vehicle_report` WHERE aset_no = '$spname'"
                );
            } elseif ($search == 2) {
                $spname = $_GET["spname"];
                $result = mysqli_query(
                    $con,
                    "SELECT * FROM `aset_vehicle_report` WHERE  vname LIKE '%$spname%'"
                );
            }
        }
    }
    // For Normal
    else {
        $result = mysqli_query(
            $con,
            "SELECT * FROM `aset_vehicle_report` WHERE `status`='1' ORDER BY `aset_no`,`id` DESC"
        );
    }
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {
        // Set For Record Not Found
        $Error_message = "NO RECORDS FOUND.";
    }
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        //echo "<pre>";print_r($fetch);
        $slno = $i;
        $asset_no = $fetch->aset_no;
        $vname = $fetch->vname;
        $date = $fetch->date;
        $pr_reading = $fetch->pr_reading;
        $reading = $fetch->reading;
        $location = $fetch->location;
        $updated_by = $fetch->updated_by;
        $assname = mysqli_query(
            $con,
            "SELECT x. *,y.*,z.fullname  FROM aset_vehicle_report x,aset_stock_assaignment y, mstr_emp z  WHERE x.aset_no = y.asset_no AND x.updated_by = '$updated_by' AND x.updated_by = y.assaign_to AND y.assaign_to = z.id ORDER BY y.id"
        );
        $ftch_name = mysqli_fetch_object($assname);
        $fullname = $ftch_name->fullname;
        $lineData = [
            $slno,
            $asset_no,
            $vname,
            $date,
            $pr_reading,
            $reading,
            $location,
            $fullname,
        ];
        fputcsv($file, $lineData);
        $i++;
    }
}
fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
readfile($filename);

// deleting file

unlink($filename);

exit();
 ?>
