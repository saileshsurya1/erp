<?php 
// Start output buffering
ob_start();

// Log headers and POST data
error_log("Starting payment_assign_resp_excel.php");
error_log("POST data: " . json_encode($_POST));

$filename = "payment_assign_resp_Excel.csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/csv");
header("Pragma: no-cache");
header("Expires: 0");

require_once('../../auth.php');
require_once('../../config.php'); 
include_once('../../approvalmatrixfunction.php');

error_reporting(E_ALL);

// Check database connection
if (!$con) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Database connection failed");
}

$output = fopen('php://output', 'w');
$pg_type = $_POST["pg_type"] ?? '';

  
$lineData = ["SL.NO", "EMP Name","Payment Type", "Buffer Days", "Created By", "Created On", "Status"];
fputcsv($output, $lineData);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $pg_type = $_POST["pg_type"] ?? '';
    $query = $_POST["query"] ?? '';

    // Log POST parameters
    error_log("pg_type: $pg_type");
    error_log("Final query: $query");

    $result = mysqli_query($con, $query);
    if (!$result) {
        error_log("Query failed: " . mysqli_error($con));
        die("Query failed: " . mysqli_error($con));
    }

    error_log("Rows returned: " . mysqli_num_rows($result));

    $i = 1;
  
    while ($fetch = mysqli_fetch_object($result)) {
      error_log("Processing row: " . json_encode($fetch));

      //for data fetching...
        $id = $fetch->id;
        $resp_name = getemployeedetails($con, $fetch->resp_name);
        $payment_type = $fetch->payment_type;
        $buffer_days = $fetch->buffer_days;
        $created_by = getemployeedetails($con, $fetch->created_by);
        $created_date=date('d-m-Y H:i:s',strtotime($fetch->created_on));
        if($fetch->status==1) {
            $status= "Active";
        }else{
            $status= "Inactive";
        }
      
        $slno = $i++;
          
        $lineData = [$slno, $resp_name, $payment_type, $buffer_days, $created_by, $created_date, $status];
        fputcsv($output, $lineData);
        error_log("Row written: " . json_encode($lineData));
            
    }

    if (mysqli_num_rows($result) == 0) {
        error_log("No rows returned by query");
    }
}

fclose($output);
ob_end_flush();
exit();
?>