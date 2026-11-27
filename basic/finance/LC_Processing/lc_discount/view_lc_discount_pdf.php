<?php
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include_once('../../../approvalmatrixfunction.php');
    // include_once("../../../mpdf/mpdf/mpdf.php");
    include_once("../../../mpdf/mpdf/vendor/autoload.php");


   $mpdf = new \Mpdf\Mpdf([
        'mode' => 'c', 
        'format' => '', // Note: Make sure your layout targeting '7' uses a valid string format like 'A4'
        'default_font_size' => 7, 
        'default_font' => 'Arial',
        'margin_left' => 15, 
        'margin_right' => 15, 
        'margin_top' => 16, 
        'margin_bottom' => 16, 
        'margin_header' => 9, 
        'margin_footer' => 9, 
        'orientation' => 'P'
    ]);
  
    // $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="10" align="center">LC Discounting Details View</h2>
        </div>');
    $mpdf->setFooter('{PAGENO}');
    
    $id = $_GET['id'];
    
    $menulink_url = 'finance/LC_Processing/lc_discount/lc_discunt_list_apvl.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID'];

    $query = mysqli_query($con,"SELECT x.*,y.lcnum AS lc_number,p.pname,o.`organisation`, z.`account_no`, z.`fin_bankacc_id`, a.`bank_nbfc_id`,a.`fin_inst_type`, b.`supplier_name`,m.fullname FROM `fin_lc_discunt` x
        INNER JOIN `fin_lce` y ON x.`lc_no_id`=y.`id`
        LEFT JOIN `fin_lcr` Lcr ON x.`lcreqID`=Lcr.`id`
        LEFT JOIN `prj_organisation` o ON x.`org_id`=o.`id`
        LEFT JOIN `prj_project` p ON x.`prj_id`=p.`id`
        LEFT JOIN `lclimitentry_type` z ON (y.`issuebank`=z.`fin_lclimit_id` AND y.`limits_type`=z.`limits`)
        LEFT JOIN `fin_loan_sanction` a ON z.`sanc_id_name`= a.`sanc_id`
        LEFT JOIN `prj_supplier` b ON x.`suplr_id`=b.`id`
        LEFT JOIN `mstr_emp` m ON x.`created_by`=m.`id`
        WHERE x.`status`='1' AND x.id ='$id'");
    $fetchp = $query->fetch_object();
    $main_id = $fetchp->id;
    $lcd_uniqueId = $fetchp->lcd_uniqueId;
    // organization
    $org_id = $fetchp->org_id;
    $org_nm = $fetchp->organisation;
    $prj_nm = $fetchp->pname;
    //$subprj_nm = $fetchp->sname; //-subproject name
    $prj_id      = $fetchp->prj_id;
    $subprj_id   = $fetchp->subprj_id;
    //- suplire name 
    $supplier_name = $fetchp->supplier_name;
    $boe_no = $fetchp->boe_no;
    $boe_dt = date('d-m-Y',strtotime($fetchp->boe_dt));
    $lc_dt = date('d-m-Y',strtotime($fetchp->lc_dt));
    $lc_number = $fetchp->lc_number;
    $lc_amnt = $fetchp->lc_amnt;
    $totl_amt_discunt = $fetchp->totl_amt_discunt;
    $created_by = $fetchp->created_by;
    $deptid = getdeptid($con, $created_by);//-department id
    $createdbyFulnm = $fetchp->fullname;
    $created_dt = date('d-m-Y H:i:s A', strtotime($fetchp->created_dt));
    $aproval_status = $fetchp->aproval_status;
    $stage_no = $fetchp->stage_no;
    //- bank name 
    if($fetchp->fin_inst_type=='NBFC/Others'){
        $nbfcqr = mysqli_query($con, "SELECT nbfcname FROM `fin_nbfc` WHERE `id`=".$fetchp->bank_nbfc_id." AND `status`='1'");
        $gtnbfc = mysqli_fetch_object($nbfcqr);
        $bank_nm= $gtnbfc->nbfcname;

    }
    if($fetchp->fin_inst_type=='Bank'){
        $bnknameqry=mysqli_query($con,"SELECT bankname FROM `fin_bankname` WHERE `id`=".$fetchp->bank_nbfc_id);
        $getbnkname = mysqli_fetch_object($bnknameqry);
        $bank_nm= $getbnkname->bankname;

    }
    ?>

        <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
            <tr>
                <td colspan="4"><span style=" font-weight: 600;">LC Number </span>: <?php echo $lc_number; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">LC Date</span>: <?php echo $lc_dt; ?></td>
                <td colspan="4" class="bordn"><span style=" font-weight: 600;">LC Amount</span>:<b><?php echo $lc_amnt; ?></b><b style="color:red;">(<?php echo AmountInWords($lc_amnt);?> Only)</b></td>
            </tr>
            <tr>
                <td colspan="4"><span style=" font-weight: 600;">Organisation</span> : <?php echo $org_nm; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Project Name </span>: <?php echo $prj_nm ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Sub Project Name</span>: <?php //cho $party_name; ?></td>
            </tr>
            <tr>
                <td colspan="4"><span style=" font-weight: 600;">Supplier Name</span>: <?php echo $supplier_name; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Discount from Bank </span>: <?php echo $bank_nm; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">BOE Number</span>: <?php echo $boe_no; ?></td>
            </tr>
            <tr>
                <td colspan="4"><span style=" font-weight: 600;">BOE Date</span>: <?php echo $boe_dt; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Request By</span>: <?php echo $createdbyFulnm; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Request Date</span>: <?php echo $created_dt; ?></td>
            </tr>
            
        </table>
        
        <div class="col-lg-12">
            <table border="1" cellpadding="2" cellspacing="2" width="100%"
                style="border-collapse: collapse; font-family: Arial;">

                <thead>
                    <tr>
                        <th colspan="10">Invoice Details</th>
                    </tr>

                    <tr class="bg-dark">
                        <th>Sl.NO</th>
                        <th>Invoice Number</th>
                        <th>Invoice Date</th>
                        <th>Invoice Amount</th>
                        <th>Invoice Inprocess Amount</th>
                        <th>Invoice Paid Amount</th>
                        <th>Invoice Balance Amount</th>
                        <th>Total PO Balance Amount</th>
                        <th>Requested Amount</th>
                    </tr>
                </thead>

                <tbody>

                    <?php

                    $query1 = mysqli_query($con, "SELECT 
                            inv.invoice_number,
                            inv.invcdt,
                            inv.invcamnt,
                            inv.inprocess_amnt,
                            inv.paid_amnt,
                            inv.blnc_amnt,
                            SUM(inv.reqamnt) AS req_total,
                            inv.total_po_balance_invoice,
                            lc.totl_amt_discunt,
                            lc.total_po_balance
                        FROM fin_lc_discunt_invcdtls AS inv
                        INNER JOIN fin_lc_discunt AS lc
                            ON lc.id = inv.lc_discunt_id
                        WHERE inv.lc_discunt_id = '$id'
                        GROUP BY inv.invoice_number");

                    $i = 1;
                    $totl_amt_discunt = 0;
                    $total_po_balance = 0;

                    if (mysqli_num_rows($query1) > 0) {

                        while ($ftch_req = mysqli_fetch_object($query1)) {
                            $totl_amt_discunt = (float)$ftch_req->totl_amt_discunt;
                            $total_po_balance = (float)$ftch_req->total_po_balance;

                            $invcdt = (!empty($ftch_req->invcdt) && $ftch_req->invcdt != '0000-00-00')? date('d-m-Y', strtotime($ftch_req->invcdt)): 'Not Available';
                            ?>
                            <tr>
                                <td align="center">
                                    <?php echo $i; ?>
                                </td>                  
                                <td><?php echo htmlspecialchars($ftch_req->invoice_number); ?></td>
                                <td align="center">
                                    <?php echo $invcdt; ?>
                                </td>
                                <td align="right">
                                    <?php echo number_format((float)$ftch_req->invcamnt, 2); ?>
                                </td>
                                <td align="right">
                                    <?php echo number_format((float)$ftch_req->inprocess_amnt, 2); ?>
                                </td>
                                <td align="right">
                                    <?php echo number_format((float)$ftch_req->paid_amnt, 2); ?>
                                </td>
                                <td align="right">
                                    <?php echo number_format((float)$ftch_req->blnc_amnt, 2); ?>
                                </td>
                                <td align="right">
                                    <?php echo number_format((float)$ftch_req->total_po_balance_invoice, 2); ?>
                                </td>
                                <td align="right">
                                    <?php echo number_format(
                                        (float)$ftch_req->req_total,2); ?>
                                </td>
                            </tr>
                            <?php
                            $i++;
                        }

                        ?>
                        <!-- Total PO Balance Amount -->
                        <tr style="font-weight: bold; background-color: #f5f5f5;">
                            <td colspan="7" align="right">Total PO Balance Amount:</td>
                            <td align="right">
                                <?php echo number_format($total_po_balance, 2); ?>
                            </td>
                            <td></td>
                        </tr>

                        <!-- Total Amount to be Discount -->
                        <tr style="font-weight: bold; background-color: #f5f5f5;">
                            <td colspan="8" align="right">Total Amount to be Discount:</td>
                            <td align="right" style="color: red;">
                                <?php echo number_format($totl_amt_discunt, 2); ?>
                                <br>
                                <span style="color: red;">
                                    (<?php echo AmountInWords(round($totl_amt_discunt)); ?> Only)
                                </span>
                            </td>
                        </tr>

                        <?php

                    } else {
                        echo '
                            <tr><td colspan="10" style="color:red; text-align:center;">No Record Found
                                </td>
                            </tr>
                        ';
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div class="col-lg-12">
            <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                <thead>
                    <tr><th colspan="12">Attachment Details</th></tr>
                    <tr class="bg-dark">
                        <th colspan="2">Sl.NO</th>
                        <th colspan="5">Type</th>
                        <th colspan="5">Attachment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php                     
                    $sqlAltch  = mysqli_query($con,"SELECT x.`type_mst`,x.`atach_img`, y.mstr_type_name FROM `fin_lc_discunt_attach` x LEFT JOIN `master_type_dtls` y ON x.type_mst=y.id WHERE x.`lc_discunt_id` = '$id'");
                    $j=1;
                    if(mysqli_num_rows($sqlAltch) > 0){
                        while ($ftch_atch  = $sqlAltch ->fetch_object()){ 
                            $atach_img = $ftch_atch->atach_img;
                            ?>
                            <tr>
                                <td colspan="2"><?php echo $j; ?></td>
                                <td colspan="5"><?php echo $ftch_atch->mstr_type_name;?></td>
                                <td colspan="5">
                                    <?php if (!empty($atach_img)): ?>
                                        <a href="<?php echo htmlspecialchars(SITE_URL . '/basic/finance/LC_Processing/lc_discount/uploads/mstr_typAtch/' . $atach_img); ?>" 
                                        target="_blank">
                                            <?php echo htmlspecialchars(basename($atach_img)); ?>
                                        </a>
                                    <?php else: ?>
                                        <span style="color: red;">No attachment available</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php
                            $i++;
                        }
                    }else{ 
                        echo '<tr><td colspan="12" style="color: red;"><center>No Record Found </center></td></tr>';
                    } 
                    ?>
                    
                </tbody>
            </table>
        </div>
        <?php 
       
        $resultapp = mysqli_query($con,"SELECT x.*,m.`fullname` FROM `fin_lc_discunt_history` x LEFT JOIN `mstr_emp` m ON x.`approve_by`= m.id WHERE x.lc_discunt_id ='$id' ORDER BY id DESC");
        if($resultapp->num_rows > 0){
            ?>
            <div class="col-lg-12">
                <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr><th colspan="12">Approval Taril</th></tr>
                        <tr class="bg-dark">
                            <th colspan="2">Sl.NO</th>
                            <th colspan="2">Status</th>
                            <th colspan="2">Action By</th>
                            <th colspan="2">IP Address</th>
                            <th colspan="2">Date and Time</th>
                            <th colspan="2">Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $a=0;
                        while($ftchappv = $resultapp->fetch_object()){
                            $a++;
                            $emp_name =  $ftchappv->fullname;
                            $stats = $ftchappv->status;
                            $remark = $ftchappv->remark;
                            $ip_address = $ftchappv->ip_address;
                            $message_all = $ftchappv->msg;
                            
                            $remark_stat = $remark;
                            ?>
                            <tr>
                                <td colspan="2"><?php echo $a; ?></td>
                                <td colspan="2"><b><i><?php echo $remark_stat; ?></i></b></td>
                                <td colspan="2"><?php echo $emp_name;?></td>
                                <td colspan="2"><?php echo $ip_address;?></td>
                                <td colspan="2"><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->approve_dt)); ?></td>
                                <td colspan="2"><?php echo $message_all;?></td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php
        }
        ?>

    
       

    <?php
        $content = ob_get_contents();
        ob_end_clean();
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

        $mpdf->Output('View_LC_Discounting.pdf', 'D');
    //}
    ?>
    <?php
    ///=========convert no. to words==========///

    function AmountInWords($amount){

        $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;

        // Check if there is any number after decimal

        $amt_hundred = null;

        $count_length = strlen($num);

        $x = 0;

        $string = array();

        $change_words = array(0 => '', 1 => 'One', 2 => 'Two',

         3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',

         7 => 'Seven', 8 => 'Eight', 9 => 'Nine',

         10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',

         13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',

         16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',

         19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',

         40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',

         70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');

        $here_digits = array('', 'Hundred','Thousand','Lakh', 'Crore');

        while( $x < $count_length ) 

        {

            $get_divider = ($x == 2) ? 10 : 100;

            $amount = floor($num % $get_divider);

            $num = floor($num / $get_divider);

            $x += $get_divider == 10 ? 1 : 2;

            if ($amount) 

            {

              $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;

              $amt_hundred = ($counter == 1 && $string[0]) ? '  ' : null;

              $string [] = ($amount < 21) ? $change_words[$amount].' '. $here_digits[$counter]. $add_plural.' 

               '.$amt_hundred:$change_words[floor($amount / 10) * 10].' '.$change_words[$amount % 10]. ' 

               '.$here_digits[$counter].$add_plural.' '.$amt_hundred;

            }

            else $string[] = null;

        }

        $implode_to_Rupees = implode('', array_reverse($string));

        $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 

           " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';

        return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;

    }
    ///=======convert no. to words=========///
    
    
    ?>