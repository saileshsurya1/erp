<?php
  session_start();
  require_once('../../config.php');
  include_once('../../mpdf/mpdf/mpdf.php');
  include_once('../../approvalmatrixfunction.php');

  // Log start of script
  error_log("Starting view_pdf.php");

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check database connection
    if (!$con) {
        error_log("Database connection failed: " . mysqli_connect_error());
        die("Database connection failed");
    }

    $mpdf = new mPDF('c','A4',10,'Arial',15,15,16,16,9,9,'P');
    $mpdf->setFooter('{PAGENO}');
    ob_start();

    $res = $_POST["query"] ?? '';
    $id = $_POST["id"] ?? '';
    $view_id = $_POST["id"] ?? '';
    $tab_type = $_POST["tab_type"] ?? '';
    $query = mysqli_query($con,$res);
    $fetch = mysqli_fetch_object($query);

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
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">Payment Assign RESP Details</h2>
                <div class="basic-details">
                  <div class="section-title">Basic Details</div>
                  <table>
                    <tr>
                      <td>
                        <div><span class="label">EMP Name:</span> <?php echo htmlspecialchars(getemployeedetails($con,$resp_name)); ?></div>
                      </td>
                      <td>
                        <div><span class="label">Payment Type:</span> <?php echo htmlspecialchars($payment_type); ?></div> 
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <div><span class="label">Buffer Days:</span> <?php echo htmlspecialchars($buffer_days); ?></div> 
                      </td>
                      <td>
                        <div><span class="label">Status:</span> <?php echo htmlspecialchars($status); ?></div> 
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <div><span class="label">CREATED BY:</span> <?php echo htmlspecialchars(getemployeedetails($con,$created_by)); ?></div>
                      </td>
                      <td>
                        <div><span class="label">CREATED ON:</span> <?php echo htmlspecialchars($created_on); ?></div> 
                      </td>
                    </tr>
                  </table>
                  
                  <div class="section-title">History Trail</div>
                  <table border="1" style="border-collapse: collapse; font-family: Arial;">
                    <thead>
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
                </div>
            </div>
        </div>
    </div>
    <?php
    $html = ob_get_contents();
    error_log("Captured HTML: $html");
    ob_end_clean();
    $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
    $stylesheet = '<style>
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
        // .main-table thead th {
        //     background-color: #1a7f94; /* Teal for main JO History table */
        //     color: #ffffff;
        //     font-weight: bold;
        // }
        .history-table thead th {
            background-color: #bce8f1; /* Deep blue-gray for history table */
            // color: #ffffff;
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
        // .full_page {
        //     border: 1px solid #000000;
        //     padding: 10px;
        // }
        .trail_data {
          background-color: #A9D08E;
        }
    </style>';

    $mpdf->WriteHTML($stylesheet, 1);
    $mpdf->WriteHTML($html, 2);
    $mpdf->Output('payment_assign_resp_view_pdf.pdf', 'D');
    exit;
  }
?>