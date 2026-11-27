<?php
// require_once('../../auth.php');
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');

if(isset($_GET['lo_type'])) {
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
                <h2 align="center">Loan Statement Pdf List</h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr bgcolor="#bce8f1;">
                            <th id="id" class="text-center ">SL.NO</th>
                            <th id="r_no" class="text-center ">REQUEST ID</th>
                            <th id="r_no" class="text-center ">LOAN ID</th>
                            <th id="r_no" class="text-center ">LOAN DATE</th>
                            <th id="p_by" class="text-center ">NAME</th>
                            <th id="org" class="text-center ">ORGANISATION</th>
                            <th id="dep" class="text-center ">DEPARTMENT</th>
                            <th id="L_n" class="text-center ">LOCATION</th>
                            <th id="a_a" class="text-center ">APPROVED AMOUNT</th>  
                            <th id="r_a" class="text-center ">LOAN TAKEN</th>
                            <th id="sta" class="text-center ">LOAN COLLECTED</th>
                            <th id="C_on" class="text-center ">LOAN DUE</th>
                        </tr>
                    </thead>
                     <tbody>
                     <?php
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $created_by = $_SESSION['ERP_SESS_ID'];
                        $fromDate = $_GET["fromDate"];
                        $toDate = $_GET["toDate"];
                        $lname = $_GET["lname"]; 
                        $Processed_by = $_GET["Processed_by"];
                        $loc_type = $_GET["loc_type"];
                        $status = $_GET["status"];
                        $query =$_GET["query"];
                        $search_input_all=$_GET["search_input_all"];
                        $d_name =$_GET["d_name"];
                        $o_name =$_GET["o_name"];
                        $lo_type =$_GET["lo_type"];
                        $loan_id =$_GET["loan_id"];
                          // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
                          // exit();

                        if ($fromDate != '' && $toDate != '') {
                            $query .="  AND DATE(x.loan_date) BETWEEN '$fromDate' AND '$toDate' "; 
                        }
                       if ($Processed_by != '') {
                            $query .="  AND x.fullname_id ='$Processed_by' ";  
                        }
                        if ($lname != '') {
                            $query .="  AND x.location_id ='$lname' ";
                        }
                        if ($loc_type != '') {
                            $query .="  AND x.req_id ='$loc_type' ";
                        }
                        if ($loan_id != '') {
                            $query .= "AND x.`loan_id` ='$loan_id'";
                        }
                        if ($d_name != '') {
                            $query .= " AND x.department_id ='$d_name' ";
                        }
                        if ($o_name != '') {
                            $query .= " AND x.org_id ='$o_name' ";
                        }

                        if ($search_input_all != '') {
                            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
                            $is_date = false;

                            foreach ($possible_formats as $format) {
                                $date = DateTime::createFromFormat($format, $search_input_all);
                                if ($date !== false) {
                                    $search_input_all1 = $date->format('Y-m-d');
                                    $query .= " AND DATE(x.loan_date) = '" . $search_input_all1 . "'";
                                    $is_date = true;
                                    break;
                                }
                            }

                            if (!$is_date) {
                                $query .= " AND (x.req_id LIKE '%" . $search_input_all . "%' || l.lname LIKE '%" . $search_input_all . "%' || x.id LIKE '%" . $search_input_all . "%'|| y.`fullname` LIKE '%" . $search_input_all . "%' || dept_name LIKE '%" . $search_input_all . "%' || organisation LIKE '%" . $search_input_all . "%')";
                            }
                        }

                          $short_by =" ORDER BY x.id DESC";
                          $query .= $short_by;
                          $result = mysqli_query($con, $query);
                              $i=1;    
                              while ($fetch = mysqli_fetch_object($result)) {

                                 //for data fetching...
                              $req_id=$fetch->req_id;
                              $loan_id=$fetch->loan_id;
                              $loan_date=date('d-m-Y H:i:s', strtotime($fetch->loan_date));
                              $created_by = $fetch->fullname;
                              $loc_name = $fetch->lname;
                              $dept = $fetch->dept_name;
                              $org = $fetch->organisation;
                              $app_amount = $fetch->approved_amount;

                              $disbursamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as disburseamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");
                                                                
                               $disbursamtrw = mysqli_num_rows($disbursamt);
                               $disbursamtrs = mysqli_fetch_object($disbursamt);
                               $disbursamount = $disbursamtrs->disburseamount;
                               if($disbursamtrw>0 && $disbursamount !== NULL){
                                  $loan_taken = $disbursamount;
                               }else{
                                  $loan_taken = 0;
                               }



                               $req_id1=$fetch->req_id;
                               $loan_id1=$fetch->loan_id;
                                 //-----------------------------Checking loan id present in table or not
                                // Fetching sum of total credit amount.
                                 $creditamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as creditamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
                                 $creditamtrw = mysqli_num_rows($creditamt);
                                 $creditamtrs = mysqli_fetch_object($creditamt);
                                 $creditamount = $creditamtrs->creditamount;

                                // Fetching sum of total paid amount from monthly EMI payment.
                                 $emipaidamt = mysqli_query($con,"SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_advloan_emi_month_details` WHERE `loan_id`='$fetch->loan_id' AND `pay_status`='3'");
                                 $emipaidamtrw = mysqli_num_rows($emipaidamt);
                                 $emipaidamtrs = mysqli_fetch_object($emipaidamt);
                                 $emipaidamount = $emipaidamtrs->emipaidamount;

                                if($creditamtrw>0){
                                    $creditamount = $creditamount;
                                }else{
                                     $creditamount =0;
                                }

                                if($emipaidamtrw>0){
                                    $emipaidamount = $emipaidamount;
                                }else{
                                    $emipaidamount =0;
                                }

                                $paidamount = $creditamount + $emipaidamount;                 
                                $balance = $disbursamount-$paidamount;

                                ?>
                                       <tr>
                                          <td><?php echo $i++; ?></td>
                                          <td><?php echo $req_id; ?></td>
                                          <td><?php echo $loan_id; ?></td>
                                          <td><?php echo $loan_date; ?></td>
                                          <td><?php echo $created_by; ?></td>
                                          <td><?php echo $org; ?></td>
                                          <td><?php echo $dept; ?></td>
                                          <td><?php echo $loc_name; ?></td>
                                          <td><?php echo $app_amount; ?></td>
                                          <td><?php echo $loan_taken; ?></td>
                                          <td><?php echo $paidamount; ?></td>
                                          <td><?php echo $balance;?></td>
                                       </tr>
                          
                          <?php } ?>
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
$mpdf->Output('loan_statement.pdf', 'D'); 
exit;
?>
