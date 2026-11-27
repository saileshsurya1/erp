<?php
    ob_start();
    header('Content-Type: text/html; charset=UTF-8');
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    include_once("../../../mpdf/mpdf/mpdf.php");
    
    function getSubtypelinkid($con, $lnkwith)
    {
        // Prepare the query
        $stmt = $con->prepare("SELECT id FROM fin_grouping_subtype WHERE lnkwith LIKE ?");
        if (!$stmt) {
            // Log or handle prepare error
            die("Prepare failed: " . $con->error);
        }

        $stmt->bind_param("s", $lnkwith);
    
        if (!$stmt->execute()) {
            die("Execute failed: " . $stmt->error);
        }

        $stmt->bind_result($id);
        $subtypeIds = [];
        while ($stmt->fetch()) {
            $subtypeIds[] = $id;
        }
        $stmt->close();
    
        // Convert the array of IDs to a comma-separated string
        return implode(',', $subtypeIds);
    }

    function formatIndianCurrency($amount) {
        $total_amount_str = number_format($amount, 2, '.', '');
        $decimal_part = substr($total_amount_str, -3);
        $num = substr($total_amount_str, 0, -3); 
    
        // Apply Indian numbering format manually
        $last3 = substr($num, -3); 
        $rest_units = substr($num, 0, -3);
        if ($rest_units != '') {
            $last3 = ',' . $last3;
        }
        return preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest_units) . $last3 . $decimal_part;
    }
    $query = $_GET['query'];
    $mpdf = new mPDF(
        'c',    // mode - default ''
        '',    // format - A4, for example, default ''
        9,     // font size - default 0
        'Calibri',    // default font family
        15,    // margin_left
        15,    // margin right
        16,    // margin top
        16,    // margin bottom
        9,     // margin header
        9,     // margin footer
        'P'    // L - landscape, P - portrait
    );
    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="12" align="center">Employee Payment life Cycle Details</h2>
        </div>');
    $mpdf->SetHTMLFooter('
        <div style="text-align: center;">
            Page {PAGENO} of {nbpg}
        </div>');
?>
<style>
   .mt-1 { margin-top: 5px !important; }
   table { border-collapse: collapse; }
   table, td, th { border: 1px solid black; }
   td, th { padding: 5px; }
   .text-center { text-align: center; }
   .text-right { text-align: right; }
   .text-bold { font-weight: bold; }
   .text-red { color: #DC1010; }
   .text-green { color: #047e04; }
</style>
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table class="table table-bordered" style="width:100%" ;>
                <thead>
                    <tr class="bg-dark">
                        <th class="text-center" >Sl No.</th>  
                        <th class="text-center" >Employee Name</th>  
                        <th class="text-center" >Pending Payment Request</th>
                        <th class="text-center" >Approved Payment Request</th>
                        <th class="text-center" >Pending Payment Assign </th>
                        <th class="text-center" >Approve Payment Assign </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        //$query = $_POST['query'];
                        //echo $query;exit;
                        $result= mysqli_query($con,$query);

                        $total_results = mysqli_num_rows($result);
                        if ($total_results == 0) 
                        {
                            $Error_message = "NO RECORDS FOUND.";
                        }
                        $i = 1;
                        while ($fetch = mysqli_fetch_object($result)){
                            $bene_id = $refid;
                            $lnkwith = 'mstr_emp';
                            $subtypes = getSubtypelinkid($con, $lnkwith);
                            $refid = $fetch->id;
                            $empName_Details = getAllemployeedetails($con, $refid,$isExcelExport = false); 
                            $req_pendamtemp = 0;
                            $req_apprvamtemp = 0;
                            $assign_pendamtemp = 0;
                            $assign_apprvamtemp = 0;

                            $sqlexpense =  mysqli_query($con,"SELECT x.`req_for`,SUM(x.`total_amount`) AS TotalpendAmtexp FROM `exp_payment_request` x WHERE x.is_approve_show IN ('0','2','4','3')  AND x.req_for='$refid' GROUP BY x.req_for");
                            $sqlexpense_result1 = mysqli_fetch_object($sqlexpense);
                            $TotalpendAmtexp = $sqlexpense_result1->TotalpendAmtexp;
                            if ($TotalpendAmtexp == '') $TotalpendAmtexp = 0;

                            $sqladjust =  mysqli_query($con,"SELECT  a.id,SUM(b.crdt) AS TotalpendAmtadj,b.inv_typ,b.nm,a.status FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id  WHERE a.status IN ('0','2','4','3') AND b.dc_typ = 2 AND a.id IN (SELECT adj_id FROM adjustment_entry_details WHERE inv_typ = 78 AND dc_typ = 1  AND nm = $refid) GROUP BY b.nm");
                            $sqladjust_result1 = mysqli_fetch_object($sqladjust);
                            $TotalpendAmtadj = $sqladjust_result1->TotalpendAmtadj;
                            if ($TotalpendAmtadj == '') $TotalpendAmtadj = 0;

                            $sqlOtherpay =  mysqli_query($con,"SELECT  a.id,SUM(a.payreq_amt) AS TotalpendAmtOther,b.othrhead,b.prtclr,a.payreq_status FROM fin_all_pay_request a INNER JOIN fin_payment_request_others b ON b.payreq_id = a.pay_request_id   WHERE a.request_for LIKE 'Others' AND b.prtclr = '$refid' AND a.payreq_status IN ('0','2','4','3') AND FIND_IN_SET(b.`othrhead`, '$subtypes') GROUP BY b.prtclr");
                            $sqlOtherpay_result1 = mysqli_fetch_object($sqlOtherpay);
                            $TotalpendAmtOther = $sqlOtherpay_result1->TotalpendAmtOther;
                            if ($TotalpendAmtOther == '') $TotalpendAmtOther = 0;
                            

                            $req_pendamtemp = ($TotalpendAmtexp + $TotalpendAmtadj + $TotalpendAmtOther);
                            $req_pendamtemp = formatIndianCurrency($req_pendamtemp);
                            // Pending Payment Amounts Details Calculation End

                            // Approve Payment Amounts Details Calculation End
                            $sqlexpenseapp =  mysqli_query($con,"SELECT x.`req_for`,SUM(x.`total_amount`) AS TotalappAmtexp FROM `exp_payment_request` x WHERE x.is_approve_show ='1' AND x.req_for='$refid' GROUP BY x.req_for");
                            $sqlexpenseapp_result1 = mysqli_fetch_object($sqlexpenseapp);
                            $TotalappAmtexp = $sqlexpenseapp_result1->TotalappAmtexp;
                            if ($TotalappAmtexp == '') $TotalappAmtexp = 0;

                            $sqladjustapp =  mysqli_query($con,"SELECT  a.id,SUM(b.crdt) AS TotalappAmtadj,b.inv_typ,b.nm,a.status FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id  WHERE a.status ='1' AND b.dc_typ = 2 AND a.id IN (SELECT adj_id FROM adjustment_entry_details WHERE inv_typ = 78 AND dc_typ = 1  AND nm = $refid) GROUP BY b.nm");
                            $sqladjustapp_result1 = mysqli_fetch_object($sqladjustapp);
                            $TotalappAmtadj = $sqladjustapp_result1->TotalappAmtadj;
                            if ($TotalappAmtadj == '') $TotalappAmtadj = 0;

                            $sqlOtherpayapp =  mysqli_query($con,"SELECT  a.id,SUM(a.payreq_amt) AS TotalappAmtOther,b.othrhead,b.prtclr,a.payreq_status FROM fin_all_pay_request a INNER JOIN fin_payment_request_others b ON b.payreq_id = a.pay_request_id   WHERE a.request_for LIKE 'Others' AND b.prtclr = '$refid' AND a.payreq_status = '1' AND FIND_IN_SET(b.`othrhead`, '$subtypes') GROUP BY b.prtclr");
                            $sqlOtherpayapp_result1 = mysqli_fetch_object($sqlOtherpayapp);
                            $TotalappAmtOther = $sqlOtherpayapp_result1->TotalappAmtOther;
                            if ($TotalappAmtOther == '') $TotalappAmtOther = 0;

                            $req_apprvamtemp = ($TotalappAmtexp + $TotalappAmtadj + $TotalappAmtOther);
                            $req_apprvamtemp = formatIndianCurrency($req_apprvamtemp);
                            // Approve Payment Amounts Details Calculation End


                            // Pending Assign Payment Amount Details Calculation
                            $sqlassignpenexp = mysqli_query($con,"SELECT x.payee_nm,y.expns_for,SUM(y.paid_exp_amt) AS TotalpenassignAmtexp FROM `fin_payment_entry` x INNER JOIN `fin_payment_entry_expense` y ON (x.id = y.payent_id) WHERE x.pay_approval_stat IN ('1','0') AND x.trnsc_type='Debit' AND y.expns_for='$refid' AND x.trnscto = 'Expense' GROUP BY y.expns_for");
                            $sqlassignpenexp_result1 = mysqli_fetch_object($sqlassignpenexp);
                            $TotalpenassignAmtexp = $sqlassignpenexp_result1->TotalpenassignAmtexp;
                            if ($TotalpenassignAmtexp == '') $TotalpenassignAmtexp = 0;

                            $sqlassignpenOth = mysqli_query($con,"SELECT x.id, SUM(x.paid_othr_amt) AS TotalpenassignAmtOtr, y.preqnum , x.pay_rqst_id, y.pay_approval_stat, r.transac_dt FROM fin_payment_entry_others x INNER JOIN fin_payment_entry y ON y.id = x.payent_id INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id WHERE x.particlr='$refid' AND y.trnscto = 'Others' AND x.othrhd='$subtypes' AND y.trnsc_type = 'Debit' AND y.pay_approval_stat IN ('1','0') GROUP BY x.particlr");
                            $sqlassignpenOtr_result1 = mysqli_fetch_object($sqlassignpenOtr);
                            $TotalpenassignAmtOtr = $sqlassignpenOtr_result1->TotalpenassignAmtOtr;
                            if ($TotalpenassignAmtOtr == '') $TotalpenassignAmtOtr = 0;
                            
                            $assign_pendamtemp = ($TotalpenassignAmtexp + $TotalpenassignAmtOtr);
                            $assign_pendamtemp = formatIndianCurrency($assign_pendamtemp);
                            
                            // Pending Assign Payment Amount Details Calculation End

                            // Approve Assign Payment Amount Details Calculation
                            $sqlassignappexp = mysqli_query($con,"SELECT x.payee_nm,y.expns_for,SUM(y.paid_exp_amt) AS TotalappassignAmtexp FROM `fin_payment_entry` x INNER JOIN `fin_payment_entry_expense` y ON (x.id = y.payent_id) WHERE x.pay_approval_stat ='2' AND x.trnsc_type='Debit' AND y.expns_for='$refid' AND x.trnscto = 'Expense' GROUP BY y.expns_for");
                            $sqlassignappexp_result1 = mysqli_fetch_object($sqlassignappexp);
                            $TotalappassignAmtexp = $sqlassignappexp_result1->TotalappassignAmtexp;
                            if ($TotalappassignAmtexp == '') $TotalappassignAmtexp = 0;

                            $sqlassignappOth = mysqli_query($con,"SELECT x.id, SUM(x.paid_othr_amt) AS TotalappassignAmtOtr, y.preqnum , x.pay_rqst_id, y.pay_approval_stat, r.transac_dt FROM fin_payment_entry_others x INNER JOIN fin_payment_entry y ON y.id = x.payent_id INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id WHERE x.particlr='$refid' AND y.trnscto = 'Others' AND x.othrhd='$subtypes' AND y.trnsc_type = 'Debit' AND y.pay_approval_stat IN ('1','0') GROUP BY x.particlr");
                            $sqlassignappOth_result1 = mysqli_fetch_object($sqlassignappOth);
                            $TotalappassignAmtOtr = $sqlassignappOth_result1->TotalappassignAmtOtr;
                            if ($TotalappassignAmtOtr == '') $TotalappassignAmtOtr = 0;

                            $assign_apprvamtemp = ($TotalappassignAmtexp + $TotalappassignAmtOtr);
                            $assign_apprvamtemp = formatIndianCurrency($assign_apprvamtemp);
                            // Approve Assign Payment Amount Details Calculation
                    ?>    
                    <tr>
                        <td class="text-center"><?php echo $i; ?></td>
                        <td class="text-center"><?php echo $empName_Details ?></td>
                        <td class="text-right text-bold text-red"><?php echo $req_pendamtemp; ?></td>
                        <td class="text-right text-bold text-green"><?php echo $req_apprvamtemp; ?></td> 
                        <td class="text-right text-bold text-red"><?php echo $assign_pendamtemp; ?></td>
                        <td class="text-right text-bold text-green"><?php echo $assign_apprvamtemp; ?></td>
                        <?php
                            $i++;
                        ?>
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
    ob_end_clean();
    $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
    $mpdf->WriteHTML($html);
    $mpdf->Output('Employee Payemnt Life Cycle.pdf', 'D');
    //exit();    
?>