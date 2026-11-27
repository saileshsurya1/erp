<?php
  session_start();
  require_once('../../config.php');
  include_once('../../mpdf/mpdf/mpdf.php');
  include_once('../../approvalmatrixfunction.php');

  // Log start of script
  error_log("Starting payment_assign_resp_pdf.php");

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check database connection
    if (!$con) {
        error_log("Database connection failed: " . mysqli_connect_error());
        die("Database connection failed");
    }

    $mpdf = new mPDF('c', 'A4-L', 11, 'Calibri', 10, 10, 10, 10, 5, 5, 'L');
    $mpdf->setFooter('{PAGENO}');
    ob_start();

    // Log POST parameters
    $pg_type = $_POST["pg_type"] ?? '';
    $query = $_POST["query"] ?? '';

    error_log("POST parameters: pg_type=$pg_type");

    ?>
    <div id="page_print">
      <div id="print_header"></div>
      <div id="print_body">
        <div class="full_page">
          <h2 align="center">Payment Assign RESP Details</h2>
          <table border="1" style="border-collapse: collapse; font-family: Arial;">
            <thead>
                <tr>
                    <th id="id" class="text-center sorting">SL.NO</th>
                    <th id="emp_name" class="text-center sorting">EMP Name</th>
                    <th id="pay_ty" class="text-center sorting">Payment Type</th>
                    <th id="buff_dy" class="text-center sorting">Buffer Days</th>
                    <th id="c_by" class="text-center sorting">Created By</th>
                    <th id="c_on" class="text-center sorting">Created On</th>
                    <th id="sta" class="text-center sorting">Status</th> 
                </tr>
            </thead>
            <tbody>
              <?php
                $sessionid = $_SESSION['ERP_SESS_ID'];
                
                error_log("Final query: $query");

                $result = mysqli_query($con, $query);
                if (!$result) {
                    error_log("Query failed: " . mysqli_error($con));
                    die("Query failed: " . mysqli_error($con));
                }

                error_log("Rows returned: " . mysqli_num_rows($result));

                $i = 1;
                $url = "collection/payment_assign_resco/all_payment_assign_list.php?lo_type=pending";
                $menuid = getMenuById($con, $url);
                while ($fetch = mysqli_fetch_object($result)) {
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
                      ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $resp_name; ?></td>
                            <td><?php echo $payment_type; ?></td>
                            <td><?php echo $buffer_days; ?></td>
                            <td><?php echo $created_by; ?></td>
                            <td><?php echo $created_date; ?></td>
                            <td><?php echo $status; ?></td>
                        </tr>
                        <?php
                }

                if (mysqli_num_rows($result) == 0) {
                    error_log("No rows returned by query");
                    ?>
                    <tr>
                        <td colspan="7">No data available</td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
          </table>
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
        th, td {
            border: 1px solid black;
            text-align: left;
        }
        th {
            background-color: #bce8f1;
        }
    </style>';

    $mpdf->WriteHTML($stylesheet, 1);
    $mpdf->WriteHTML($html, 2);
    $mpdf->Output('payment_assign_resp_pdf.pdf', 'D');
    exit;
  }
?>