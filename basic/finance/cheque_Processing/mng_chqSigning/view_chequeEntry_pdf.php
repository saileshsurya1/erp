<?php
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include_once('../../../approvalmatrixfunction.php');
    include_once("../../../mpdf/mpdf/mpdf.php");
  
    $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="10" align="center">Cheque Entry View Details</h2>
        </div>');
    $mpdf->setFooter('{PAGENO}');

        $sessionid    = $_SESSION['ERP_SESS_ID'];

        $pdate        = date('Y-m-d');

        $id           = $_GET['id'];

        $query = mysqli_query($con, "SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, m.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno,o.organisation, CASE WHEN x.prps_typ = 0 THEN x.party_other_nm ELSE s.supplier_name  END AS party_name,d.accnum, CASE WHEN x.prj_id != 0 THEN prj.pname ELSE ''  END AS project_name, CASE WHEN x.subprj_id != 0 THEN sp.spname ELSE ''  END AS subproject_name  FROM `chqissueentry` x 
                LEFT JOIN `fin_payment_entry_chq` q ON x.id = q.chqno 
                LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id 
                INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                INNER JOIN `mstr_emp` m ON x.`created_by`=m.`id` 
                INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` 
                LEFT JOIN `prj_organisation` o ON x.`organisation`=o.`id` 
                LEFT JOIN `prj_supplier` s ON x.party_rl_nm = s.id AND s.status = '1' 
                LEFT JOIN `fin_bank` d ON x.`bnkacountno`=d.`id`
                LEFT JOIN `prj_project` prj ON x.`prj_id`=prj.`id` 
                LEFT JOIN `prj_subproject` sp ON x.`subprj_id`=sp.`id` 
                WHERE x.`status`='1'  AND x.id= '$id' " );

        $fetch = mysqli_fetch_object($query);
        $main_id       = $fetch->id;
        $chqRequniqnm  = $fetch->chquniqnm;
        $no_ofchq      = $fetch->no_ofchq;
        $amount        = $fetch->amount;
        $entrydate     = ($fetch->entrydate !='') ? date('d-m-Y',strtotime($fetch->entrydate)) :'';
        $issuedate     = ($fetch->issuedate !='') ? date('d-m-Y',strtotime($fetch->issuedate)) :'NA';
        //--valid From date
        $validfrom     = ($fetch->validfrom !='0000-00-00') ? date('d-m-Y',strtotime($fetch->validfrom)) :'NA'; 
        //--cheque type
        $chqtyp        = $fetch->chqtyp;
        if($chqtyp =='1'){
            $chqtypDetail = 'Security Deposit';
        }else if($chqtyp =='2'){
            $chqtypDetail = 'Current Cheque';
        }else if($chqtyp =='3'){
            $chqtypDetail = 'PDC Cheque';
        }else{
            $chqtypDetail = $chqtyp;
        }

        //--valid upto date
        $check_validupto = ($fetch->validupto !='0000-00-00') ? $fetch->validupto : ''; 
        $validupto       = ($fetch->validupto !='0000-00-00') ? date('d-m-Y',strtotime($fetch->validupto)) :''; 
        
        //if(trim($chqtyp) !== '1') {
            if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate)) {
                $validcolorDtls = "<span style='color:green' data-toggle='tooltip' data-placement='top' title='Cheque Live'>" . htmlspecialchars($validupto) . "</span>";
            } else {
                $validcolorDtls = "<span style='color:red' data-toggle='tooltip' data-placement='top' title='Cheque Date Expired'>" . htmlspecialchars($validupto) . "</span>";
            }
        /*} else {
            $validcolorDtls = "<span data-toggle='tooltip' data-placement='top' title='Security Deposit Type Cheque'>" . htmlspecialchars($validupto) . "</span>";
        }*/
        
        $organisation  = $fetch->organisation;
        $project_name  = $fetch->project_name;
        $subproject_name= $fetch->subproject_name;
        $prj_id        = $fetch->prj_id;
        $subprj_id     = $fetch->subprj_id;
        $dept_name     = $fetch->dept_name;
        //-- purpose 
        $prps_rl_nm    = $fetch->prps_rl_nm;
        if($prps_rl_nm==0) {
            $purpose_dtls = "OTHERS(SPECIFY DETAILS)";
        }else if($prps_rl_nm==2){  
            $purpose_dtls = "Insurance";
        }else if($prps_rl_nm==3){  
            $purpose_dtls = "Finance";          
        }else if($prps_rl_nm==4){  
            $purpose_dtls = "New account Opening";
        }else if($prps_rl_nm==5){
            $purpose_dtls = "For Unsecured Loan";
        }else if($prps_rl_nm==6){
            $purpose_dtls = "DD";
        }else if($prps_rl_nm==7){
            $purpose_dtls = "FD";
        }else if($prps_rl_nm==8){
            $purpose_dtls = "Vendor";
        }else if($prps_rl_nm==9){
            $purpose_dtls = "Transporter";
        }else if($prps_rl_nm==10){
            $purpose_dtls = "Employee";
        }else if($prps_rl_nm==1){
            $purpose_dtls = "SUPPLY";
        }
        //--party or client Name-----
        $party_name = $fetch->party_name;
        // if($fetch->prps_typ==0){
        //     echo $fetch->party_other_nm;
        // }else{
        //     $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
        //     $res = mysqli_query($con, $sql);
        //     $fthsplr = mysqli_fetch_object($res);
        //     $suplrnm=$fthsplr->supplier_name;
        //     echo $suplrnm;
        // }

        //--------------------
        
        $bankname      = $fetch->bankname; //-Issue Bank Name
        $accnum        = $fetch->accnum; //- Account No
        $createdNam    = $fetch->fullname;
        $crdt          = $fetch->created_on;
        $created_on    = ($crdt != '') ? date('d-m-Y H:i:s', strtotime($crdt)) : '';
        $created_by    = $fetch->created_by;
        $approvestatus = $fetch->approvestatus;
        $stage_no      = $fetch->stage_no;

        $deptid = getdeptid($con, $created_by); //- department id 
    ?>

        <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
            
            <tr>
                <td colspan="4"><span style=" font-weight: 600;">Date </span>: <?php echo $entrydate; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Entered By</span>: <?php echo $createdNam; ?></td>
                <td colspan="4" class="bordn"><span style=" font-weight: 600;">Cheque Number : </span><?php echo $no_ofchq; ?></td>
            </tr>
            <tr>
                <td colspan="4"><span style=" font-weight: 600;">Request Number</span> : <?php echo $chqRequniqnm; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Department </span>: <?php echo $dept_name; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Cheque Type</span>: <?php echo $chqtypDetail; ?></td>
            </tr>
            <tr>
                <td colspan="4"><span style=" font-weight: 600;">Purpose</span>: <?php echo $purpose_dtls; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Other Purpose if any </span>: <?php if($fetch->prps_other_nm!='' ){ echo $fetch->prps_other_nm; } ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Party Name</span>: <?php echo $party_name; ?></td>
            </tr>
            <tr>
                <td colspan="4"><span style=" font-weight: 600;">Organisation</span>: <?php echo $organisation; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Project</span>: <?php echo $project_name; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Sub Project Name</span>: <?php echo $subproject_name; ?></td>
            </tr>
            <tr>
                <td colspan="4"><span style=" font-weight: 600;">Issuing Bank </span>: <?php echo $bankname; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Bank A/C No</span>: <?php echo $accnum; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Cheque Request Amount</span>: <?php echo $fetch->chqrqamnt; ?><p style="color:red;">(<?php echo AmountInWords($fetch->chqrqamnt);?> Only)</p></td>
            </tr>
            <tr>
                <td colspan="4"><span style=" font-weight: 600;">Previous Cheque Amount </span>: <?php echo (round($fetch->prvchqisuamnt)); ?><p style="color:red;">(<?php echo AmountInWords(round($fetch->prvchqisuamnt));?> Only)</p></td>
                <td colspan="4"><span style=" font-weight: 600;">Amount</span>: <?php echo (round($amount)); ?><p style="color:red;">(<?php echo AmountInWords(round($amount));?> Only)</p></td>
                <td colspan="4"><span style=" font-weight: 600;">Issuing Date</span>: <?php echo $issuedate; ?></td>
            </tr>
            <tr>
                <td colspan="4"><span style=" font-weight: 600;">Valid From</span>: <?php echo $validfrom; ?></td>
                <td colspan="4"><span style=" font-weight: 600;">Valid Upto</span>: <?php echo $validcolorDtls; ?></td>
                <td colspan="4"><span style=" font-weight: 600;"></td>
            </tr>
            
        </table>
        <div class="col-lg-12">
            <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                <thead>
                    <tr><th colspan="6">Approved Trail</th></tr>
                    <tr class="bg-dark">
                        <th>Sl.NO</th>
                        <th>Status</th>
                        <th>Action By</th>
                        <th>Date and Time</th>
                        <th>Message</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                   <?php
                        $resultapp = mysqli_query($con,"SELECT x.*,y.`fullname` FROM chq_issue_aprvl x LEFT JOIN mstr_emp y ON y.`id`=x.`aprvr_id` WHERE x.`chq_issue_id`='$id' ORDER BY x.id DESC");
                        if($resultapp->num_rows > 0){
                            $i = 1; 
                            while ($row = mysqli_fetch_object($resultapp)) {
                            
                            $stats        = $row->aprvr_stg;
                            $remarks      = $row->remarks;
                            $message_all  = $row->msg;
                            $updated_on   = ($row->updated_on != '') ? date('d-m-Y H:i:s', strtotime($row->updated_on)) : '';
                            if($remarks !=''){
                                $remark_stat = $remarks;
                            }else{
                                if($stats == '0'){
                                    $remark_stat = "<b style='color:orange;'>Raised</b>";
                                }
                                if($stats == '1'){
                                    $remark_stat = "<b style='color:green;'>Live</b>";
                                }
                                if($stats == '2'){
                                    $remark_stat = "<b style='color:red;'>Cancelled</b>";
                                }
                                if($stats == '3'){
                                    $remark_stat = "<b style='color:#337ab7;'>Returned</b>";
                                }
                                if($stats == '5'){
                                    $remark_stat = "<b style='color:red;'>Recheck</b>";
                                }
                            }
                            ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $remark_stat;?></td>
                                <td><?php echo $row->fullname;?></td>
                                <td><?php echo $updated_on; ?></td>
                                <td><?php echo $message_all; ?></td>
                                <td><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                            </tr>
                            <?php
                            $i++;
                        }
                    }else{
                        echo '<tr><td colspan="6" style="color: red;"><center>No Record Found for Other Charge</center></td></tr>';
                    }
                    ?>
                    
                </tbody>
            </table>
        </div>

    
       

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

        $mpdf->Output('View_ChequeEntry_Details.pdf', 'D');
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