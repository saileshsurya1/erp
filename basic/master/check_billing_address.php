<?php
require_once('../auth.php');
require_once('../config.php');

$org_id = $_POST['org_id'];
$sid = $_POST['sid'];

$query = "SELECT id FROM pur_address 
          WHERE org_id = '$org_id' 
          AND sid = '$sid' 
          AND addrss_type = 'Billing Address'
          LIMIT 1";

$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) > 0) {
    echo 'exists';
} else {
    echo 'ok';
}
?>