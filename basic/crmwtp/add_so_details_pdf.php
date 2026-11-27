<?php
ob_start(); // Start output buffering

require_once('../auth.php');
require_once('../config.php');
include_once('../workflownotif.php'); 
include_once('../approvalmatrixfunction.php');
include_once("../mpdf/mpdf/mpdf.php");

if(isset($_GET['so_type'])) {
  $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
  $mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 colspan="7" align="center">SO Details PDF</h2>
    </div>');
  $mpdf->setFooter('{PAGENO}');

  ob_start(); // Start output buffering for HTML content
?>
<div id="page_print">
   <div id="print_header"></div>
   <div id="print_body">
      <div class="full_page">
         <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
            <thead>
               <tr>
                  <th class="sn">SN</th>
                  <th class="invoicenum px-2">Date</th>
                  <th class="invoicenum px-2">SO NO</th>
                  <th class="invoicenum px-2">Processed By</th>
                  <th class="text-center operations px-2">Customer</th>
                  <th class="text-center operations px-2">Organisation</th>
                  <th class="text-center operations px-2">SO Amount</th>
                  <th class="text-center sorting">Status</th>
                  <th class="text-center sorting">Created on</th>
                  <th class="text-center sorting">Stage</th>
                  <th class="text-center sorting">Action</th>
               </tr>
            </thead>
            <tbody>
               <?php
                 
                  $sessionid = $_SESSION['ERP_SESS_ID'];
                  $created_by = $_SESSION['ERP_SESS_ID'];
                  $fromDate = $_GET["fromDate"];
                  $toDate = $_GET["toDate"];
                  $c_name = $_GET["c_name"];
                  $o_name = $_GET["o_name"];
                  $Processed_by = $_GET["Processed_by"];
                  $so_no = $_GET["so_no"];
                  $status = $_GET["status"];
                  $so_type =$_GET["so_type"];
                  $search_input_all=$_GET["search_input_all"];
                  $query =$_GET["query"];
 
                  if ($fromDate != '' && $toDate != '') {
                      $query .= " AND DATE(x.created_at) BETWEEN '$fromDate' AND '$toDate' ";
                  }

                  if ($status != '') {
                      $query .= " AND  x.`po_status` IN ($status) ";
                  }

                  if ($Processed_by != '') {
                      $query .= " AND x.created_by ='$Processed_by' ";
                  }

                  if ($c_name != '') {
                      $query .= " AND x.customer ='$c_name' ";
                  }

                  if ($o_name != '') {
                      $query .= " AND x.organisation ='$o_name' ";
                  }

                  if ($so_no != '') {
                      $query .= " AND x.ref_id ='$so_no' ";
                  }

                  if ($search_input_all != '') {
                      $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
                      $is_date = false;
                      foreach ($possible_formats as $format) {
                          $date = DateTime::createFromFormat($format, $search_input_all);
                          if ($date && $date->format($format) === $search_input_all) {
                              $search_input_all1 = $date->format('YYYY-MM-DD');
                              $query .= " AND DATE(x.created_at) = '" . $search_input_all1 . "'";
                              $is_date = true;
                              break;
                          }
                      }
                      if (!$is_date) {
                          $query .= " AND (c.companynm LIKE '%" . $search_input_all . "%' || x.po_amount LIKE '%" . $search_input_all . "%' || o.organisation LIKE '%" . $search_input_all . "%' || x.id LIKE '%" . $search_input_all . "%' || x.ref_id LIKE '%" . $search_input_all . "%'|| z.`fullname` LIKE '%" . $search_input_all . "%')";
                      }
                  }

                  $short_by =" ORDER BY x.id DESC";
                  $query .= $short_by;
                  $result = mysqli_query($con, $query);
                 
                   $i=1;
                   $j=1;
                    $url = "crmwtp/add_so_details.php";
                    $menuid = getMenuById($con, $url);
                      while ($fetch = mysqli_fetch_object($result)) {
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $stat = $fetch->po_status;
                        $stage_no = $fetch->stage;
                        $dt = $fetch->created_at;
                        $datefomat = getdateformat($con); //D-M-Y
                        $dts = date($datefomat, strtotime($dt));
                        $table = "crmwtp_po_details_history";
                        $fieldname = "so_id";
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
                         switch ($stat) {
                              case 0:
                              case 2:
                                  $status = 'Raised';
                                  $color = 'color:Orange';
                                  break;
                              default:
                                  $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                  $color = 'color:green';
                          }

                        //for stage...
                         switch ($stat) {
                              case 0:
                              case 2:
                                  $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                  $color = 'color:Red';
                                  break;
                              default:
                                  $data = statuswithother($con, 'crmwtp_po_details_history', 'so_id', $fetch->id, $stat, 'action_by');
                                  $color = 'color:Green';
                          }


                        if ($so_type == 'pending'){
                            $approver_values = explode(',', $approver_array[0]);
                            if (in_array($sessionid, $approver_values) ) {
                  ?>
                               <tr>
                                  <td><?php echo $i++; ?></td>
                                  <td><?php echo $fetch->date; ?></td>
                                  <td><?php echo $fetch->ref_id; ?></td>
                                  <td><?php echo $fetch->fullname; ?></td>
                                  <td><?php echo $fetch->companynm; ?></td>
                                  <td><?php echo $fetch->organisation; ?></td>
                                  <td><?php echo $fetch->po_amount; ?></td>
                                  <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                  <td><?php echo $fetch->created_at;?></td>
                                  <td><span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></td>
                                  <td nowrap=""> 
                                      <a href="new_view_podetails_list.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                  </td>
                               </tr>

                 <?php
                     } 
                   }else{?>

                             <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $fetch->date; ?></td>
                                <td><?php echo $fetch->ref_id; ?></td>
                                <td><?php echo $fetch->fullname; ?></td>
                                <td><?php echo $fetch->companynm; ?></td>
                                <td><?php echo $fetch->organisation; ?></td>
                                <td><?php echo $fetch->po_amount; ?></td>
                                <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                <td><?php echo $fetch->created_at;?></td>
                                <td><span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></td>
                                <td nowrap=""> 
                                    <a href="new_view_podetails_list.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                </td>
                             </tr>
                      <?php
                     } $j++; } ?>
            </tbody>
         </table>
      </div>
   </div>
</div>
<?php
  $content = ob_get_contents(); // Get the buffered HTML content
  ob_end_clean(); // Clean (erase) the output buffer

 $customCss = '
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
    .table td, .table th {
        font-size: 11px;
    }
    .bordn {
        border-bottom: none;
    }
';

  $mpdf->WriteHTML($customCss, 1);
  $mpdf->WriteHTML($content, 2);

  // Output the PDF as a blob and get the blob content
  $pdfBlob = $mpdf->Output('', 'S');

  // Generate a unique name for the PDF file
  $pdfFileName = "Add_SO_details.pdf";

  // Clean output buffer before sending headers
  ob_clean();

  // Send the appropriate headers for PDF download
  header("Content-Type: application/pdf");
  header("Content-Disposition: inline; filename={$pdfFileName}");

  // Output the PDF blob content
  echo $pdfBlob;

  // Display JavaScript to open the PDF in a new tab
  echo '<script type="text/javascript">
            var blob = new Blob([new Uint8Array(' . json_encode($pdfBlob) . ')], { type: "application/pdf" });
            var link = document.createElement("a");
            link.href = window.URL.createObjectURL(blob);
            link.target = "_blank";
            link.click();
        </script>';
}
?>
