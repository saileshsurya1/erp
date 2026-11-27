<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
$cheque_id = mysqli_real_escape_string($con, $_POST['cheque_id']);
if (isset($cheque_id)) {
    $sql = "SELECT chquniqnm AS pr_num FROM chqissueentry WHERE `id`='".$cheque_id."'";
    //SELECT Orders.OrderID, Customers.CustomerName, Orders.OrderDate FROM Orders INNER JOIN Customers ON Orders.CustomerID=Customers.CustomerID;
    $result = mysqli_query($con, $sql);
    if ($row = mysqli_fetch_assoc($result)) {
         echo json_encode([
        "status" => "success",
        "purpose" => $row['purpose'],
        "client" => $row['client'],
        "issuedate" => $row['issuedate'],
        "amount" => $row['amount'],
        "party_name" => $row['party_name']
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "No details found for this cheque."]);
    }
}
?>