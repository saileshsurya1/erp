<?php
  session_start();
  // Include required files
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');
  include_once('../../workflownotif.php');

  ob_start(); // Start output buffering to prevent unwanted output
  // Set headers for Excel download
  header("Cache-Control: no-cache, must-revalidate");
  header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
  header('Content-Type: application/vnd.ms-excel');

  // Set filename and Content-Disposition header
  $filename = "payment_assign_resp_Excel.xls";
  header("Content-Disposition: attachment; filename=\"$filename\"");

  $res = $_POST["query"] ?? '';
  $id = $_POST["id"] ?? '';
  $view_id = $_POST["id"] ?? '';
  $tab_type = $_POST["tab_type"] ?? '';
  $query = mysqli_query($con,$res);
  $fetch = mysqli_fetch_object($query);

  //for data fetching...
    $resp_name = $fetch->resp_name;
    $payment_type = $fetch->payment_type;
    $buffer_days = $fetch->buffer_days;
    $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
    $created_by = $fetch->created_by;
    if($fetch->status==1) {
        $status= "Active";
    }else{
        $status= "Inactive";
    }

?>
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th {
        background-color: #1a7f94; /* Default th style, overridden by specific classes */
    }
    body {
        font-family: Arial, sans-serif;
        font-size: 10pt;
        color: #333;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    th, td {
        padding: 8px;
        text-align: left;
        vertical-align: middle;
    }

    .history-table thead th {
        background-color: #bce8f1; /* Deep blue-gray for history table */
        font-weight: bold;
    }
    tr:nth-child(even) td {
        background-color: #f9f9f9;
    }
    .section-title {
        background-color: #005f73;
        color: #ffffff;
        font-weight: bold;
        font-size: 12pt;
        padding: 8px;
        margin-bottom: 10px;
    }
    .basic-details {
        margin-bottom: 20px;
    }
    .basic-details table {
        border: none;
    }
    .basic-details td {
        border: none;
        padding: 5px;
        vertical-align: top;
    }
    .basic-details .label {
        font-weight: bold;
        display: inline-block;
        width: 120px;
    }
    .text-warning2 {
        color: #8a3a26;
    }
    .text-center {
        text-align: center;
    }
    .trail_data {
      background-color: #A9D08E;
    }
</style>
<table border="1">
  <thead>
    <tr>
      <td colspan="6"><h2 align="center">Payment Assign RESP Details</h2></td>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td colspan="6">
        <table>
          <tr>
            <td colspan="6" class="section-title">Basic Details</td>
          </tr>
          <tr>
              <td colspan="3"><strong>EMP Name:</strong> <?php echo htmlspecialchars(getemployeedetails($con,$resp_name)); ?></td>
              <td colspan="3"><strong>Payment Type:</strong> <?php echo htmlspecialchars($payment_type); ?></td>
          </tr>
          <tr>
              <td colspan="3"><strong>Buffer Days:</strong> <?php echo htmlspecialchars($buffer_days); ?></td>
              <td colspan="3"><strong>Status:</strong> <?php echo htmlspecialchars($status); ?></td>
          </tr>
          <tr>
              <td colspan="3"><strong>CREATED BY:</strong> <?php echo htmlspecialchars(getemployeedetails($con,$created_by)); ?></td>
              <td colspan="3"><strong>CREATED ON:</strong> <?php echo htmlspecialchars($created_on); ?></td>
          </tr>
        </table>

        <table border="1" style="border-collapse: collapse; font-family: Arial;">
          <tr>
            <td colspan="6" class="section-title">History Trail</td>
          </tr>
          <thead class="history-table">
              <tr>
                <th style="width: 73px;">Sl.NO</th>
                <th>Status</th>
                <th>Action By</th>
                <th>Date</th>
                <th>Message</th>
                <th>IP Address</th>
              </tr>
          </thead>
          <tbody>
            <?php
                $query_action = mysqli_query($con, "SELECT * FROM coll_collection_assignment_resp_hsty WHERE coll_id='$id' ORDER BY `id` DESC");
                
                if(mysqli_num_rows($query_action) == 0){
                  echo '<tr><td colspan="6" class="text-center">No record found</td></tr>';
                }else{
                  $i = 1;
                  while ($fatch = mysqli_fetch_object($query_action)) {
              ?>
                <tr>
                 <td><?php echo $i;?></td>
                 <td class="text-warning2 fw-bolder">
                   <?php echo $fatch->remarks; ?>
                 </td>
                 <td>
                    <?php echo getemployeedetails($con,$fatch->action_by);?> 
                  </td>
                 <td><?php echo date('d-m-Y H:i:s', strtotime($fatch->created_on)); ?> </td>
                 <td><?php echo $fatch->msg;?></td>
                 <td><?php echo $fatch->ip_add; ?></td>
                </tr>
              <?php
                    $i++;
                  }
              }
              ?>
            </tbody>
        </table>
      </td>
    </tr>
  </tbody>
</table>
<?php
// Flush the output buffer
ob_end_flush();
?>