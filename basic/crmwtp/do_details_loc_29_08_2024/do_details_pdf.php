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
                <h2 align="center">DO Details</h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                  <thead>
                     <tr>
                        <th id="id" class="text-center ">SL.NO</th>
                        <th id="d_date" class="text-center ">DO DATE</th>
                        <th id="d_no" class="text-center ">DO NO</th>
                        <th id="cum" class="text-center ">CUSTOMER</th>
                        <th id="s_no" class="text-center ">SO NO</th>
                        <th id="fct" class="text-center ">FACTORY</th>
                        <th id="p_by" class="text-center ">PROCESSED BY</th>
                        <th id="sta" class="text-center ">STATUS</th>
                        <th id="c_on" class="text-center ">CREATED ON</th>
                        <th id="stg" class="text-center ">STAGE</th>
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
                        $do_no = $_GET["do_no"]; 
                        $so_no = $_GET["so_no"];
                        $customer = $_GET["customer"];
                        $factory =$_GET["factory"];
                       
                          // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
                          // exit();

                          if ($fromDate != '' && $toDate != '') {
                              $query .= " AND DATE(x.created_on) BETWEEN '" . $fromDate . "' AND '" . $toDate . "' ";
                          }
                          if ($do_no != '') {
                              $query .= " AND x.so_no ='" . $do_no . "' ";
                          }
                          if ($so_no != '') {
                              $query .= " AND p.ref_id ='" . $so_no . "' ";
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
                              $query .= " AND x.`so_status` IN (". $status .") ";
                          }

                      if ($search_input_all != '') {
                          $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
                          $is_date = false;

                          foreach ($possible_formats as $format) {
                              $date = DateTime::createFromFormat($format, $search_input_all);
                              if ($date !== false) {
                                  $search_input_all1 = $date->format('Y-m-d');
                                  $query .= " AND DATE(x.created_on) = '" . $search_input_all1 . "'";
                                  $is_date = true;
                                  break;
                              }
                          }

                          if (!$is_date) {
                              $query .= " AND (x.so_no LIKE '%" . $search_input_all . "%' OR fullname LIKE '%" . $search_input_all . "%' OR factory_name LIKE '%" . $search_input_all . "%' OR companynm LIKE '%" . $search_input_all . "%' OR p.ref_id LIKE '%" . $search_input_all . "%')";
                          }
                      }

                        $short_by =" ORDER BY x.id DESC";
                       // echo $query .= $short_by; exit();
                        $result = mysqli_query($con, $query);
                            $i=1;
                            $j=1;
                             $url = "crmwtp/do_details/approval_do_details.php?lo_type=pending";
                             $menuid = getMenuById($con, $url);
                            while ($fetch = mysqli_fetch_object($result)) {
                              
                              $sessionid = $_SESSION['ERP_SESS_ID'];
                              $stat = $fetch->so_status;
                              $stage_no = $fetch->stage;
                              $dt = $fetch->created_on;
                              $datefomat = getdateformat($con); //D-M-Y
                              $dts = date($datefomat, strtotime($dt));
                              $table = "crmwtp_solist_history";
                              $fieldname = "do_id";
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
                                     
                                  }elseif ($stat == 1) {
                                      $fetchchk = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->approved_by'");
                                      $upfetch = mysqli_fetch_object($fetchchk);
                                      $data = "Approved By $upfetch->fullname";
                                     
                                  } else {
                                      $data = statuswithother($con,'crmwtp_solist_history','do_id',$fetch->id, $stat, 'action_by');
                                  }
                             //for data fetching...
                              $id =$fetch->id;
                              $sql = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,c.`cusmail`,y.`shipping_contperson`,y.`shipping_phone`,y.`organisation`,f.`factory_name`,f.`email`,x.`factory_contact`,x.`factory_cell`,y.`ref_id`,y.`po_date` FROM `crmwtp_solist` x,`mstr_emp` z,fin_customers c,crmwtp_po_details y,crmwtp_factory f WHERE x.`created_by`=z.`id` AND x.`status`='1' AND c.`id`=x.`customer_id` AND x.`customer_id`=y.`customer` and x.`id`='$id' and x.`po_no`=y.`po_no` and x.`factory`=f.`id`");
                              $fetch1 = mysqli_fetch_object($sql);
                              $splyqr = mysqli_query($con, "SELECT organisation FROM `prj_organisation` WHERE `id`='$fetch1->organisation'");
                              $fthst = mysqli_fetch_object($splyqr);

                              $do_date = date('d-m-Y', strtotime($fetch->so_date));;
                              $do_no = $fetch->so_no;
                              $customer = $fetch->companynm;
                              $so_no = $fetch->ref_id;
                              $factory = $fetch->factory_name;
                              $createdby = $fetch->fullname;
                              $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
                              $organisation = $fthst->organisation;
                              $customer_po = $fetch1->po_no;
                              $factory_contact_person = $fetch1->factory_contact;
                              $contact_person = $fetch1->shipping_contperson;
                              $factory_cell = $fetch1->factory_cell;
                              $cell = $fetch1->shipping_phone;
                              $email = $fetch1->email;
                              $email_secondary = $fetch1->cusmail;
                              $so_date = date('d-m-Y', strtotime($fetch1->po_date));
                              $delivery_schedule = $fetch1->delivery_schdl;

                            if ($pg_type == 'pending') {
                                $approver_values = explode(',', $approver_array[0]);
                                if (in_array($sessionid, $approver_values)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $do_date; ?></td>
                                        <td><?php echo $do_no; ?></td>
                                        <td><?php echo $customer; ?></td>
                                        <td><?php echo $so_no; ?></td>
                                        <td><?php echo $factory; ?></td>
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
                                    <td><?php echo $do_date; ?></td>
                                    <td><?php echo $do_no; ?></td>
                                    <td><?php echo $customer; ?></td>
                                    <td><?php echo $so_no; ?></td>
                                    <td><?php echo $factory; ?></td>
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
$mpdf->Output('DO_Details.pdf', 'D'); 
exit;
?>

