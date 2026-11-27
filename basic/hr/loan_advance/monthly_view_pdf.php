<?php
// require_once('../../auth.php');
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');

if(isset($_GET['view_id'])) {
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
                            <th id="p_by" class="text-center ">NAME</th>
                            <th id="org" class="text-center ">ORGANISATION</th>
                            <th id="L_n" class="text-center ">LOCATION</th>
                            <th id="a_a" class="text-center ">EMI AMOUNT</th>  
                            <th id="C_on" class="text-center ">STATUS</th>
                        </tr>
                    </thead>
                     <tbody>
                     <?php
                       $my_details =$_GET["view_id"];
                       $result = mysqli_query($con, "SELECT x.req_id,x.loan_id,x.emi_amount,x.pay_status,y.fullname,k.organisation,l.lname FROM `hr_advloan_emi_month_details` x,`mstr_emp` y, `hr_advanceloan_request` z ,`prj_organisation` k ,`hr_location` l WHERE z.org_id=k.id AND z.location_id=l.id AND x.loan_id=z.loan_id AND z.fullname_id=y.id AND x.my_details = '$my_details' AND x.pay_status='1' ORDER BY x.id DESC");

                            $i=1;  

                            while ($fetch = mysqli_fetch_object($result)) {

                                //for data fetching...
                                $req_id=$fetch->req_id;
                                $loan_id=$fetch->loan_id;
                                $created_by = $fetch->fullname;
                                $loc_name = $fetch->lname;
                                $org = $fetch->organisation;
                                $emi_amount = $fetch->emi_amount;

                                 if($fetch->pay_status == '0'){$status = 'PENDING';}
                                 elseif($fetch->pay_status == '1'){$status = 'PASSED';}
                                 elseif($fetch->pay_status == '2'){$status = 'CANCELLED';}
                                 elseif($fetch->pay_status == '3'){$status = 'PAID';}
                                 else{$status = 'N/A';}

                                ?>
                                       <tr>
                                          <td><?php echo $i++; ?></td>
                                          <td><?php echo $req_id; ?></td>
                                          <td><?php echo $loan_id; ?></td>
                                          <td><?php echo $created_by; ?></td>
                                          <td><?php echo $org; ?></td>
                                          <td><?php echo $loc_name; ?></td>
                                          <td><?php echo $emi_amount; ?></td>
                                          <td><?php echo $status;?></td>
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
$mpdf->Output('loan_monthly_emi.pdf', 'D'); 
exit;
?>
