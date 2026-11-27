<?php
// require_once('../../auth.php');
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');

if(isset($_GET['query'])) {
    $mpdf = new mPDF('c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Calibri',    // default font family
    10,    // margin_left
    10,    // margin right
    10,    // margin top
    10,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L');  // L - landscape, P - portrait

    // Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}'); 
    ob_start();
    ?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">Collection List</h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                  <thead>
                     <tr>
                      <th id="id" class="text-center">SL.NO</th>
                      <th id="c_date" class="text-center">COLLETION DATE</th>
                      <th id="cum" class="text-center">CUSTOMER</th>
                      <th id="fct" class="text-center">FACTORY</th>
                      <th id="c_amt" class="text-center">COLLETION AMOUNT</th>
                      <th id="p_by" class="text-center">PROCESSED BY</th>
                      <th id="sta" class="text-center">STATUS</th>
                      <th id="c_on" class="text-center">CREATED ON</th>
                      <th id="stg" class="text-center">STAGE</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $pg_type =$_GET["pg_type"];
                        $fromDate = $_GET["fromDate"];
                        $toDate = $_GET["toDate"];
                        $Processed_by = $_GET["Processed_by"];
                        $status = $_GET["status"];
                        $search_input_all=$_GET["search_input_all"];
                        $query =$_GET["query"];
                        $customer = $_GET["customer"];
                        $factory =$_GET["factory"];

                          // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
                          // exit();

                          if ($fromDate != '' && $toDate != '') {
                              $query .= " AND DATE(x.created_at) BETWEEN '" . $fromDate . "' AND '" . $toDate . "' ";
                          }
                          if ($customer != '') {
                              $query .= " AND x.customer_id ='" . $customer . "' ";
                          }
                          if ($factory != '') {
                              $query .= " AND x.factory ='" . $factory . "' ";
                          }

                          if ($Processed_by != '') {
                              $query .= " AND x.created_by ='" . $Processed_by . "' ";
                          }
                          if ($status != '') {
                              $query .= " AND x.`finance_status` IN (". $status .") ";
                          }

                      if ($search_input_all != '') {
                          $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
                          $is_date = false;

                          foreach ($possible_formats as $format) {
                              $date = DateTime::createFromFormat($format, $search_input_all);
                              if ($date !== false) {
                                  $search_input_all1 = $date->format('Y-m-d');
                                  $query .= " AND (DATE(x.created_at) = '" . $search_input_all1 . "' OR DATE(x.coll_date) = '" . $search_input_all1 . "')";
                                  $is_date = true;
                                  break;
                              }
                          }

                          if (!$is_date) {
                              $query .= " AND (fullname LIKE '%" . $search_input_all . "%' OR factory_name LIKE '%" . $search_input_all . "%' OR companynm LIKE '%" . $search_input_all . "%' OR collected_amount LIKE '%" . $search_input_all . "%') AND (fullname LIKE '%" . $search_input_all . "%' OR factory_name LIKE '%" . $search_input_all . "%' OR companynm LIKE '%" . $search_input_all . "%' OR collected_amount LIKE '%" . $search_input_all . "%')";
                          }
                      }

                        $short_by =" GROUP BY unique_code ORDER BY x.id DESC";
                        $query .= $short_by; 
                        $result = mysqli_query($con, $query);
                        $i=1;
                        $j=1;
                        $url = "crmwtp/collection/pending_collection.php?lo_type=pending";
                        $menuid = getMenuById($con, $url);
                        while ($fetch = mysqli_fetch_object($result)) {
                              
                          $ucode=$fetch->unique_code;
                          $qry_soentry = mysqli_query($con, "SELECT SUM(x.collected_amount) as total_amount FROM `crmwtp_collection_list` x where  x.unique_code = '$ucode'");
                          $fch_soentry = mysqli_fetch_object($qry_soentry);

                          $sessionid = $_SESSION['ERP_SESS_ID'];
                          $stat = $fetch->finance_status;
                          $stage_no = $fetch->stage;
                          $dt = $fetch->created_at;
                          $datefomat = getdateformat($con); //D-M-Y
                          $dts = date($datefomat, strtotime($dt));
                          $table = "crmwtp_collection_list_history";
                          $fieldname = "co_id";
                          $refid = $fetch->id;
                          $refcolmn = "app_status";
                          $getfield = "stage_remark";
                          $empid = $fetch->created_by;
                          $deptid = getdeptid($con, $empid);
                          $approver_array = array();
                          $project_id = '';
                          $subproj_id = '';
                          $request_amount ='';
                          $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                          $approver_array[] = $employeeid;
                          //for status...                            
                            if ($stat == '0') {
                                $status = 'Raised';
                            } else {
                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                            }
                          //for stage...
                             if ($stat == 0 || $stat == 2) {
                                  $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                              } else {
                                  $data = statuswithother($con,'crmwtp_collection_list_history','co_id',$fetch->id, $stat, 'action_by');
                              }
                          //for data fetching...
                              $coll_date = date('d-m-Y', strtotime($fetch->coll_date));
                              // $total_amount = $fch_soentry->total_amount;
                              $total_amount = $fetch->collected_amount;
                              $customer = $fetch->companynm;
                              $factory = $fetch->factory_name;
                              $createdby =$fetch->fullname;
                              $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_at)); 

                            if ($pg_type == 'pending') {
                                $approver_values = explode(',', $approver_array[0]);
                                if (in_array($sessionid, $approver_values)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $coll_date; ?></td>
                                        <td><?php echo $customer; ?></td>
                                        <td><?php echo $factory; ?></td>
                                        <td><?php echo $total_amount; ?></td>
                                        <td><?php echo $createdby; ?></td>
                                        <td><b><?php echo $status; ?></b></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td><b><?php echo $data; ?></b></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $coll_date; ?></td>
                                    <td><?php echo $customer; ?></td>
                                    <td><?php echo $factory; ?></td>
                                    <td><?php echo $total_amount; ?></td>
                                    <td><?php echo $createdby; ?></td>
                                    <td><b><?php echo $status; ?></b></td>
                                    <td><?php echo $created_on; ?></td>
                                    <td><b><?php echo $data; ?></b></td>
                                </tr>
                                <?php
                            }
                            $j++;
                        }
                        ?>
                  </tbody>
                </table>
            </div>
        </div>
    </div>

<?php
}
$html = ob_get_contents();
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
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Collection.pdf', 'D'); 
exit;
?>

