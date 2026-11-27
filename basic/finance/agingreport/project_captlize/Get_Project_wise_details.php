<?php
    require_once('../../../config.php');
    
    $action = $_REQUEST['action'];

    //============= Project wise total source and total amount  ================
    if($action == 'get_Project_PaidDetails'){

        $prj_id             = $_POST['p_id'];
        $projectNm          = $_POST['projectNm'];
        $Project_creditAmnt = $_POST['Project_creditAmnt'];

        /* $sql = "SELECT source, amount FROM ( SELECT 'FD' AS source, COALESCE(SUM(x.paid_amnt),0) AS amount FROM fin_payment_entry_fd x JOIN fin_fddtls y ON x.fdno = y.id JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prj_name = ?
        UNION ALL
        SELECT 'Bonus' AS source, COALESCE(SUM(x.totl_bonus_paid_amount),0) AS amount FROM fin_payment_entry_bonus x JOIN hr_bonus_emp_list y ON x.bonus_req_id = y.emp_sl_id JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prjId = ?
        UNION ALL 
        SELECT 'Cheque' AS source, COALESCE(SUM(x.paid_amnt),0) AS amount FROM fin_payment_entry_chq x JOIN chqissueentry y ON x.chqno = y.id JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND y.prj_id = ?
        UNION ALL
        SELECT 'DD' AS source, COALESCE(SUM(x.paid_amnt),0) AS amount FROM fin_payment_entry_dd x JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prj_id = ?
        UNION ALL
        SELECT 'Expense' AS source, COALESCE(SUM(x.total_amnt),0) AS amount FROM fin_payment_entry_expense x JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prjct = ?
        UNION ALL
        SELECT 'LC' AS source, COALESCE(SUM(x.total_amt),0) AS amount FROM fin_payment_entry_lc x JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prj_id = ?
        UNION ALL
        SELECT 'Operator' AS source, COALESCE(SUM(x.amountpaid),0) AS amount FROM fin_payment_entry_operator x JOIN fin_payment_entry pay ON x.fin_pay_entry_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.project_id = ?
        UNION ALL
        SELECT 'Others' AS source, COALESCE(SUM(x.paid_othr_amt),0) AS amount FROM fin_payment_entry_others x JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prj_name = ? 
        UNION ALL
        SELECT 'Petty Cash' AS source, COALESCE(SUM(x.`total_requested_amount`),0) AS amount FROM `fin_payment_entry_patty_cash` x JOIN `fin_payment_entry` pay ON x.`parent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND pay.trnsc_type = 'Debit' AND x.`prj_id` = ?
        UNION ALL
        SELECT 'Rent' AS source, COALESCE(SUM(x.`paid_rent_amt`),0) AS amount FROM `fin_payment_entry_rent` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prjct` = ?
        UNION ALL
        SELECT 'RXIL' AS source, COALESCE(SUM(x.`total_amount`),0) AS amount FROM `fin_payment_entry_rxil` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prj_id` = ?
        UNION ALL
        SELECT 'Supplier' AS source, COALESCE(SUM(x.`paid_amount`),0) AS amount FROM `fin_payment_entry_supplier` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prj_name` = ?
        UNION ALL
        SELECT 'Transporter' AS source, COALESCE(SUM(x.`paidamnt`),0) AS amount FROM `fin_payment_entry_transporter` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prjctnm`= ?
        UNION ALL
        SELECT 'Vendor' AS source, COALESCE(SUM(x.`paid_amnt`),0) AS amount FROM `fin_payment_entry_vendor` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prjct_name`= ?
        ) t WHERE amount > 0 ";  */


        //----- only for Vendor, Others, Transporter, Supplier, Expense, LC Processing, Cheque, and Bill Discounting
        $sql = "SELECT source, amount FROM (SELECT 'Cheque' AS source, COALESCE(SUM(x.paid_amnt),0) AS amount FROM fin_payment_entry_chq x JOIN chqissueentry y ON x.chqno = y.id JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND y.prj_id = ?
        UNION ALL
        SELECT 'Expense' AS source, COALESCE(SUM(x.total_amnt),0) AS amount FROM fin_payment_entry_expense x JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prjct = ?
        UNION ALL
        SELECT 'LC' AS source, COALESCE(SUM(x.total_amt),0) AS amount FROM fin_payment_entry_lc x JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prj_id = ?
        UNION ALL
        SELECT 'Others' AS source, COALESCE(SUM(x.paid_othr_amt),0) AS amount FROM fin_payment_entry_others x JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prj_name = ? 
        UNION ALL
        SELECT 'Rent' AS source, COALESCE(SUM(x.`paid_rent_amt`),0) AS amount FROM `fin_payment_entry_rent` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prjct` = ?
        UNION ALL
        SELECT 'RXIL' AS source, COALESCE(SUM(x.`total_amount`),0) AS amount FROM `fin_payment_entry_rxil` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prj_id` = ?
        UNION ALL
        SELECT 'Supplier' AS source, COALESCE(SUM(x.`paid_amount`),0) AS amount FROM `fin_payment_entry_supplier` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prj_name` = ?
        UNION ALL
        SELECT 'Transporter' AS source, COALESCE(SUM(x.`paidamnt`),0) AS amount FROM `fin_payment_entry_transporter` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prjctnm`= ?
        UNION ALL
        SELECT 'Vendor' AS source, COALESCE(SUM(x.`paid_amnt`),0) AS amount FROM `fin_payment_entry_vendor` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prjct_name`= ?
        ) t WHERE amount > 0 "; 

        /* $sql = "SELECT source, amount FROM ( SELECT 'FD' AS source, COALESCE(SUM(imp.`transac_amt`),0) AS amount FROM fin_payment_entry_fd x JOIN fin_fddtls y ON x.fdno = y.id JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prj_name = ?
        UNION ALL
        SELECT 'Bonus' AS source, COALESCE(SUM(imp.`transac_amt`),0) AS amount FROM fin_payment_entry_bonus x JOIN hr_bonus_emp_list y ON x.bonus_req_id = y.emp_sl_id JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prjId = ?
        UNION ALL 
        SELECT 'Cheque' AS source, COALESCE(SUM(imp.`transac_amt`),0) AS amount FROM fin_payment_entry_chq x JOIN chqissueentry y ON x.chqno = y.id JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND y.prj_id = ?
        UNION ALL
        SELECT 'DD' AS source, COALESCE(SUM(imp.`transac_amt`),0) AS amount FROM fin_payment_entry_dd x JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prj_id = ?
        UNION ALL
        SELECT 'Expense' AS source, COALESCE(SUM(imp.`transac_amt`),0) AS amount FROM fin_payment_entry_expense x JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prjct = ?
        UNION ALL
        SELECT 'LC' AS source, COALESCE(SUM(imp.`transac_amt`),0) AS amount FROM fin_payment_entry_lc x JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prj_id = ?
        UNION ALL
        SELECT 'Operator' AS source, COALESCE(SUM(imp.`transac_amt`),0) AS amount FROM fin_payment_entry_operator x JOIN fin_payment_entry pay ON x.fin_pay_entry_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.project_id = ?
        UNION ALL
        SELECT 'Others' AS source, COALESCE(SUM(imp.`transac_amt`),0) AS amount FROM fin_payment_entry_others x JOIN fin_payment_entry pay ON x.payent_id = pay.id JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.prj_name = ? 
        UNION ALL
        SELECT 'Petty Cash' AS source, COALESCE(SUM(imp.`transac_amt`),0) AS amount FROM `fin_payment_entry_patty_cash` x JOIN `fin_payment_entry` pay ON x.`parent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prj_id` = ?
        UNION ALL
        SELECT 'Rent' AS source, COALESCE(SUM(imp.`transac_amt`),0) AS amount FROM `fin_payment_entry_rent` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prjct` = ?
        UNION ALL
        SELECT 'RXIL' AS source, COALESCE(SUM(imp.`transac_amt`),0) AS amount FROM `fin_payment_entry_rxil` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prj_id` = ?
        UNION ALL
        SELECT 'Supplier' AS source, COALESCE(SUM(imp.`transac_amt`),0) AS amount FROM `fin_payment_entry_supplier` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prj_name` = ?
        UNION ALL
        SELECT 'Transporter' AS source, COALESCE(SUM(imp.`transac_amt`),0) AS amount FROM `fin_payment_entry_transporter` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prjctnm`= ?
        UNION ALL
        SELECT 'Vendor' AS source, COALESCE(SUM(imp.`transac_amt`),0) AS amount FROM `fin_payment_entry_vendor` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.pay_approval_stat='2' AND pay.trnsc_type = 'Debit' AND x.`prjct_name`= ?
        ) t WHERE amount > 0 "; */

        $stmt = $con->prepare($sql);
        $stmt->bind_param("sssssssss",
            $prj_id,$prj_id,$prj_id,$prj_id,$prj_id,$prj_id,$prj_id,
            $prj_id,$prj_id
        );
        $stmt->execute();
        $res = $stmt->get_result();

        ?>
        <div class="panel panel-info m-1">
            <div class="panel-heading p-1">
                <div class="row">
                    <div class="col-md-12 m-0">
                        <table class="table m-0">
                            <tr>
                                <td><strong style="color:brown">Project name:-  </strong><strong style="color:green"><?php echo $projectNm; ?></strong></td>
                                <td><strong style="color:brown">Project Credit Limit:- </strong><strong style="color:green"><?php echo $Project_creditAmnt; ?></strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="panel-body p-0" id="showledgerstmtdiv">
                <table class="table table-hover table-bordered" id="example92" style="margin-bottom: 0px;" width="100%">
                    <thead class="thead-dark">
                        <tr>
                            <th>Sl No.</th>
                            <th>Type</th>
                            <th>Total Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if($res->num_rows > 0){
                            $i=0;
                            while($row = $res->fetch_object()){
                                $amount_val= number_format($row->amount, 2, '.', ',');
                                $source    = $row->source;
                                $i++;
                                echo "<tr onclick=\"openSourcePopup('{$prj_id}','{$source}','{$projectNm}')\">
                                        <th>{$i}</th>
                                        <th>{$row->source}</th>
                                        <th>{$amount_val}</th>
                                    </tr>";
                                $total_amount +=$row->amount;
                            }
                        } else {
                            echo "<tr><th colspan='3' class='text-danger'>No Data</th></tr>";
                        }
                        /* <th onclick=\"openSourcePopup('{$prj_id}','{$source}')\">{$amount_val}</th> */
                        ?>
                    </tbody>
                    <tfoot>
                        <tr class="tot">
                            <th colspan="2" class="text-right text-danger">Grand Total Amount</th>
                            <th class="text-danger text-right">
                                <?php echo number_format($total_amount,2, '.', ','); ?>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <?php
    }

    //============= Source wise details ================
    if($action == 'get_source_wiseDetails'){
        //print_r($_POST);exit;
        $prj_id     = $_POST['p_id'];
        $projectNm  = $_POST['projectNm'];
        $source     = $_POST['source'];

        $months = [1=>"January", 2=>"February", 3=>"March", 4=>"April",5=>"May", 6=>"June", 7=>"July", 8=>"August",9=>"September", 10=>"October", 11=>"November", 12=>"December"];
        $sql = "";

        switch($source){

            /* case 'FD':
                $sql = "SELECT y.`fd_no`, f.`fd_amt`, y.`accntno`, y.fd_banknm,x.`paid_amnt` AS amount, pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`,imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_fd` x JOIN `fin_fddtls` y ON x.`fdno` = y.`id` JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.`pay_approval_stat`='2' AND pay.`trnsc_type` = 'Debit' AND x.`prj_name` = ?";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type', 'FD No','FD Amount','Account No','Bank','Paid Amount'];
                break;

            case 'Bonus':
                $sql = "SELECT x.`bonus_req_id`,x.`totl_bonus_paid_amount` AS amount, m.`fullname`, pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`, ac.`accntnum`,imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_bonus` x JOIN `hr_bonus_emp_list` y ON x.`bonus_req_id` = y.`emp_sl_id` JOIN `mstr_emp` m ON x.`benif_acc`=m.`id` JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` LEFT JOIN `fin_bankaccount` ac ON pay.`bankacc_id` = ac.`id` WHERE pay.`pay_approval_stat`='2' AND pay.`trnsc_type` = 'Debit' AND x.`prjId` = ?";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type','Bank account', 'Beneficiary Name', 'Paid Amount'];
                break;

            case 'Petty Cash':
                $sql = "SELECT x.`patty_pr_num`, y.`subtypenm`, x.`total_requested_amount` AS amount, pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`, ac.`accntnum`,imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_patty_cash` x LEFT JOIN `fin_grouping_subtype` y ON x.`head_id`=y.`id` JOIN `fin_payment_entry` pay ON x.`parent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` LEFT JOIN `fin_bankaccount` ac ON pay.`bankacc_id` = ac.`id` WHERE pay.`pay_approval_stat`='2' AND pay.`trnsc_type` = 'Debit' AND x.`prj_id` = ?";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type','Bank account','Head','Paid Amount']; 
                break;

            case 'DD':
                $sql = "SELECT y.`dd_no`, y.`dd_amt`, y.`dd_accntno`, y.`dd_banknm`, x.`paid_amnt` AS amount, pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`, imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_dd` x JOIN `fin_ddtls` y ON x.`ddno`=y.`dd_no` JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.`pay_approval_stat`='2' AND pay.`trnsc_type` = 'Debit' AND x.`prj_id` = ?";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type','DD No','DD Amount','Account No','Bank','Paid Amount'];
                break;
            
            case 'Operator':
                $sql = "SELECT x.`pay_req_num`, x.`optraccno`, x.`amountpaid` AS amount, y.`operatorname`, pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`, ac.`accntnum`,imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_operator` x LEFT JOIN `prj_optr_master` y ON x.`operatorid`=y.`id` JOIN `fin_payment_entry` pay ON x.`fin_pay_entry_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` LEFT JOIN `fin_bankaccount` ac ON pay.`bankacc_id` = ac.`id` WHERE pay.`pay_approval_stat`='2' AND pay.`trnsc_type` = 'Debit' AND x.`project_id` = ?";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type','Bank account','Account No','Operator','Paid Amount'];
                break; */

            case 'Cheque':
                $sql = "SELECT a.`chquniqnm` AS chqRequstNo, b.`bankname`, c.`accnum`, y.`amount` AS chqAmount, z.`no_ofchq`, x.`paid_amnt` AS amount, pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`,imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_chq` x JOIN `chqissueentry` y ON x.`chqno` = y.`id` JOIN `chq_bkno_list` z ON y.`chqno`=z.`id` JOIN `chq_rqentry` a ON y.`reqno`=a.`id` JOIN `fin_bankname` b ON y.`issuebank`=b.`id` JOIN `fin_bank` c ON y.`bnkacountno`=c.`id` JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` WHERE pay.`pay_approval_stat`='2' AND pay.`trnsc_type` = 'Debit' AND y.`prj_id` = ?";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type','Bank','Account No','Cheque Amount','No. Of Cheque','Paid Amount'];
                break;

            case 'Expense':                
                $sql = "SELECT y.req_no, y.`req_for`, y.`req_time`, x.`total_amnt` AS amount, m.`fullname`, pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`, ac.`accntnum`,imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_expense` x LEFT JOIN `exp_payment_request` y ON x.`pay_rqst_id`=y.`id` LEFT JOIN `mstr_emp` m ON y.`req_for`=m.`id` JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` LEFT JOIN `fin_bankaccount` ac ON pay.`bankacc_id` = ac.`id` WHERE pay.`pay_approval_stat`='2' AND pay.`trnsc_type` = 'Debit' AND x.`total_amnt`<> 0 AND x.`prjct` = ?";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type','Bank account','Req For','Req Date','Paid Amount']; 
                break;

            case 'LC':
                $sql = "SELECT y.`lcnum`, y.`lcrreqnum`, y.`entry_amnt`, y.`issudt`, x.`total_amt` AS amount, lcr.`lcrno`, pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`, ac.`accntnum`,imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_lc` x JOIN `fin_lce` y ON x.`lc_id`=y.`id` JOIN `fin_lcr` lcr ON y.`lcrreqnum`=lcr.`id` JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` LEFT JOIN `fin_bankaccount` ac ON pay.`bankacc_id` = ac.`id` WHERE pay.`pay_approval_stat`='2' AND pay.`trnsc_type` = 'Debit' AND x.`prj_id` = ?";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type','Bank account','LC No','LCR Req No','Entry Amount','Lc Entry Date','Paid Amount'];
                break;

            case 'Others':
                $sqlMap = "SELECT gs.`lnkwith`, gs.`col_nm` FROM `fin_payment_entry_others` o JOIN `fin_grouping_subtype` gs ON o.`othrhd` = gs.`id` WHERE o.prj_name = ? LIMIT 1 ";

                $stmtMap = $con->prepare($sqlMap);
                $stmtMap->bind_param("s", $projectNm);
                $stmtMap->execute();
                $mapRes = $stmtMap->get_result();
                if($mapRes->num_rows == 0){
                    echo "<div class='text-center'> <span class='text-danger'>No mapping found</span> </div>";
                    exit;
                }
                $mapRow = $mapRes->fetch_object();
                $table  = $mapRow->lnkwith;   
                $column = $mapRow->col_nm; 
                
                if(empty($table) || empty($column)){
                    echo "<div class='text-center'> <span class='text-danger'>Invalid mapping</span> </div>";
                    exit;
                }
                $sql = "SELECT x.`particlr`, y.`subtypenm`, z.$column AS type_name, x.`paid_othr_amt` AS amount, pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`, ac.`accntnum`,imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_others` x JOIN `fin_grouping_subtype` y ON x.`othrhd`=y.`id` JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` LEFT JOIN $table z ON x.`particlr` = z.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` LEFT JOIN `fin_bankaccount` ac ON pay.`bankacc_id` = ac.`id` WHERE pay.`pay_approval_stat`='2' AND pay.`trnsc_type` = 'Debit' AND x.`prj_name` = ? ";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type','Bank account','Head','Particular','Paid Amount'];
                
                break;

            case 'Rent':
                $sql = "SELECT x.`orgnstn`,x.`rnt_code`, x.`rnt_month`, x.`rent_yr`,x.`paid_rent_amt` AS amount, o.`organisation`, pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`, ac.`accntnum`,imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_rent` x LEFT JOIN `prj_organisation` o ON x.`orgnstn`=o.`id` JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` LEFT JOIN `fin_bankaccount` ac ON pay.`bankacc_id` = ac.`id` WHERE pay.`pay_approval_stat`='2' AND pay.`trnsc_type` = 'Debit' AND x.`prjct` = ?";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type','Bank account','Month','Year','Paid Amount'];
                break;

            case 'RXIL':
                $sql = "SELECT x.`req_no`, x.`total_amount` AS amount, o.`organisation`,pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`, ac.`accntnum`,imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_rxil` x LEFT JOIN `prj_organisation` o ON x.`organ_id`=o.`id` JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` LEFT JOIN `fin_bankaccount` ac ON pay.`bankacc_id` = ac.`id` WHERE pay.`pay_approval_stat`='2' AND pay.`trnsc_type` = 'Debit' AND x.`prj_id` = ?";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type','Bank account','Paid Amount'];
                break; 

            case 'Supplier':
                $sql = "SELECT x.`req_num`, x.`ponum`, x.`paid_amount` AS amount, y.`supplier_name`,pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`, ac.`accntnum`,imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_supplier` x LEFT JOIN `prj_supplier` y ON x.`suplrnm`=y.`id` JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` LEFT JOIN `fin_bankaccount` ac ON pay.`bankacc_id` = ac.`id` WHERE pay.`pay_approval_stat`='2' AND pay.`trnsc_type` = 'Debit' AND x.`prj_name` = ?";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type','Bank account','Supplier','Paid Amount'];
                break;

            case 'Transporter':
                $sql = "SELECT x.`paidamnt` AS amount, y.`transport_name`, pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`, ac.`accntnum`,imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_transporter` x LEFT JOIN `prj_transport` y ON x.`trnsprtrnm`=y.`id` JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` LEFT JOIN `fin_bankaccount` ac ON pay.`bankacc_id` = ac.`id` WHERE pay.`pay_approval_stat`='2' AND pay.`trnsc_type` = 'Debit' AND x.`prjctnm`= ?";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type','Bank account','Transporter','Paid Amount'];
                break;

            case 'Vendor':
                $sql = "SELECT x.`paid_amnt` AS amount,y.`vendor_name`, pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`, ac.`accntnum`,imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_vendor` x LEFT JOIN `prj_vendor` y ON x.`vndrnm`=y.`id` JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` LEFT JOIN `fin_bankaccount` ac ON pay.`bankacc_id` = ac.`id` WHERE pay.`pay_approval_stat`='2' AND pay.`trnsc_type` = 'Debit' AND x.`prjct_name`= ?";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type','Bank account','Vendor','Paid Amount'];
                break; 
                
            case 'Collection':
                $sql = "SELECT x.`transaction_for`, x.`paid_col_amt` AS amount, y.`companynm`, x.`created_date`, z.`subtypenm`, pay.`pmt_no`, pay.`preqnum`, pay.`trnsc_type`, imp.`transac_dt`, ac.`accntnum`,imp.`transac_amt` AS totalAmnt FROM `fin_payment_entry_collection` x JOIN `fin_customers` y ON x.`clientnm`=y.`id` JOIN `fin_grouping_subtype` z ON x.`debtor_typ`=z.`id` JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id` LEFT JOIN `fin_bankaccount` ac ON pay.`bankacc_id` = ac.`id` WHERE pay.`pay_approval_stat`='2' AND x.`prj_id`= ?";

                $headers = ['#','PMT Number','Payment Req No.','Transaction date','Transaction type','Bank account','Debtor Type','Transaction For', 'Customer Name', 'Date', 'Paid Amount'];
                break; 

            default:
                echo "<span class='text-danger text-center'>Invalid Source</span>";
                exit;
        }

        $stmt = $con->prepare($sql);
        $stmt->bind_param("s", $prj_id);
        $stmt->execute();
        $res = $stmt->get_result();

        ?>
        <div class="panel panel-info m-1">
            <div class="panel-heading p-1">
                <div class="row">
                    <div class="col-md-12 m-0">
                        <table class="table m-0">
                            <tr>
                                <td><strong style="color:brown">Project name:-  </strong><strong style="color:green"><?php echo $projectNm; ?></strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="panel-body p-0" id="showledgerstmtdiv">
                <table class="table table-hover table-bordered" id="example92" style="margin-bottom: 0px;" width="100%">
                    <thead class="thead-dark">
                        <tr>
                            <?php 
                            foreach($headers as $h){ 
                                echo "<th>$h</th>"; 
                            } 
                            ?> 
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if($res->num_rows > 0){
                            $i = 0;
                            $total_amount = 0;
                            while($row = $res->fetch_object()){
                                $total_amount += $row->amount;
                                //$amount_val= number_format($row->amount, 2, '.', ',');
                                $transac_dt = (!empty($row->transac_dt) && $row->transac_dt != '0000-00-00') ? date("d-m-Y", strtotime($row->transac_dt)) : '<span style="color:red;">Not Available</span>';
                                $i++;
                                echo "<tr>
                                    <td>$i</td>";
                                    switch($source){
                                        /* case 'FD':
                                            echo "<td>$row->pmt_no</td><td>$row->preqnum</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->fd_no</td><td>$row->fd_amt</td><td>$row->accntno</td><td>$row->fd_banknm</td><td>$row->amount</td>";
                                        break;
                                        case 'Bonus':
                                            echo "<td>$row->pmt_no</td><td>$row->preqnum</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->accntnum</td><td>$row->fullname</td><td>$row->amount</td>";
                                            //echo "<td>$row->bonus_req_id</td><td>$row->fullname</td><td>$row->amount</td>";
                                        break;

                                        case 'DD':
                                            echo "<td>$row->pmt_no</td><td>$row->preqnum</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->dd_no</td><td>$row->dd_amt</td><td>$row->dd_accntno</td><td>$row->dd_banknm</td><td>$row->amount</td>";
                                        break;

                                        case 'Operator':
                                            echo "<td>$row->pmt_no</td><td>$row->pay_req_num</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->accntnum</td><td>$row->optraccno</td><td>$row->operatorname</td><td>$row->amount</td>";
                                        break;

                                        case 'Petty Cash':
                                            echo "<td>$row->pmt_no</td><td>$row->preqnum</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->accntnum</td><td>$row->subtypenm</td><td>$row->amount</td>";
                                            //echo "<td>$row->patty_pr_num</td><td>$row->subtypenm</td><td>$row->amount</td>";
                                        break; */

                                        case 'Cheque':
                                            //<td>$row->chqRequstNo</td>
                                            echo "<td>$row->pmt_no</td><td>$row->preqnum</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->bankname</td><td>$row->accnum</td><td>$row->chqAmount</td><td>$row->no_ofchq</td><td>$row->amount</td>";
                                        break;
                                        
                                        case 'Expense':
                                            $reqTime = $row->req_time;

                                            if ($reqTime == '0000-00-00 00:00:00' || $reqTime == '' || $reqTime == null) {
                                                $showDate = '';
                                            } else {
                                                $showDate = date("d-m-Y H:i:s", strtotime($reqTime));
                                            }
                                            //echo "<td>$row->req_no</td><td>$row->fullname</td><td>$showDate</td><td>$row->amount</td>";
                                            echo "<td>$row->pmt_no</td><td>$row->req_no</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->accntnum</td><td>$row->fullname</td><td>$showDate</td><td>$row->amount</td>";
                                        break;
                                        case 'LC': 
                                            echo "<td>$row->pmt_no</td><td>$row->preqnum</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->accntnum</td><td>$row->lcnum</td><td>$row->lcrno</td><td>$row->entry_amnt</td><td>" . date("d-m-Y", strtotime($row->issudt)) . "</td><td>$row->amount</td>";
                                        break;

                                        case 'Others':
                                            echo "<td>$row->pmt_no</td><td>$row->preqnum</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->accntnum</td><td>$row->subtypenm</td><td>$row->type_name</td><td>$row->amount</td>";
                                        break;

                                        case 'Rent':
                                            $monthName = $months[(int)$row->rnt_month] ?? 'Unknown';
                                            //echo "<td>$row->rnt_code</td><td>$monthName</td><td>$row->rent_yr</td><td>$row->amount</td>";
                                            echo "<td>$row->pmt_no</td><td>$row->rnt_code</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->accntnum</td><td>$monthName</td><td>$row->rent_yr</td><td>$row->amount</td>";
                                        break;
                                        case 'RXIL':
                                            // <td>$row->req_no</td>
                                            echo "<td>$row->pmt_no</td><td>$row->preqnum</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->accntnum</td><td>$row->amount</td>";
                                        break;
                                        case 'Supplier':
                                            //echo "<td>$row->req_num</td><td>$row->supplier_name</td><td>$row->amount</td>";
                                            echo "<td>$row->pmt_no</td><td>$row->req_num</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->accntnum</td><td>$row->supplier_name</td><td>$row->amount</td>";
                                            
                                        break;

                                        case 'Transporter':
                                            echo "<td>$row->pmt_no</td><td>$row->preqnum</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->accntnum</td><td>$row->transport_name</td><td>$row->amount</td>";
                                        break;

                                        case 'Vendor':
                                            echo "<td>$row->pmt_no</td><td>$row->preqnum</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->accntnum</td><td>$row->vendor_name</td><td>$row->amount</td>";
                                        break;

                                        case 'Collection':
                                            $reqTime = $row->created_date;
                                            if ($reqTime == '0000-00-00 00:00:00' || $reqTime == '' || $reqTime == null) {
                                                $showDate = '';
                                            } else {
                                                $showDate = date("d-m-Y H:i:s", strtotime($reqTime));
                                            }
                                            echo "<td>$row->pmt_no</td><td>$row->preqnum</td><td>$transac_dt</td><td>$row->trnsc_type</td><td>$row->accntnum</td><td>$row->subtypenm</td><td>$row->transaction_for</td><td>$row->companynm</td><td>$showDate</td><td>$row->amount</td>";
                                        break;
                                    }
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr>
                                <td colspan='".count($headers)."' class='text-center text-danger'> No Record Found </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr class="tot">
                            <th colspan="<?= count($headers)-1 ?>" class="text-right text-danger">Grand Total Amount</th>
                            <th class="text-danger text-right">
                                <?php echo number_format($total_amount,2, '.', ','); ?>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <?php

    }

    //============= Subproject wise details ============
    if($action == 'get_SubProject_Details' || $action == 'get_ProjctValue_Details'){
        //print_r($_POST);exit;
        $prj_id     = $_POST['p_id'];
        $projectNm  = $_POST['projectNm'];
        $total_projectval     = $_POST['total_projectval'];
        ?>
        <div class="panel panel-info m-1">
            <div class="panel-heading p-1">
                <div class="row">
                    <div class="col-md-12 m-0">
                        <table class="table m-0">
                            <tr>
                                <td><strong style="color:brown">Project name:-  </strong><strong style="color:green"><?php echo $projectNm; ?></strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="panel-body p-0" id="showledgerstmtdiv">
                <table class="table table-hover table-bordered" id="example92" style="margin-bottom: 0px;" width="100%">
                    <thead class="thead-dark">
                        <tr>
                            <th>Sl No.</th>
                            <th>Sub Project name</th>
                            <th>Created By</th>
                            <th>Created Date</th>
                            <th>Sub Project Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT x.`subprj_id`, x.`project_value`,x.`created_by`,x.`created_on`, s.`spname`, m.`fullname` FROM `prj_valuation` x LEFT JOIN `prj_subproject` s ON x.`subprj_id` = s.`id` LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`project_id`= ? AND x.`approve_status`='1' ORDER BY x.`created_on` DESC ";
                        $stmt = $con->prepare($sql);
                        $stmt->bind_param("s", $prj_id);
                        $stmt->execute();
                        $res = $stmt->get_result();

                        $total_amount = 0;

                        if($res->num_rows > 0){
                            $i = 0;
                            while($row = $res->fetch_object()){
                                $subprj_nm    = $row->spname;
                                $project_value= $row->project_value;
                                $fullname     = $row->fullname;
                                $created_on   = !empty($row->created_on) ? date('d-m-Y H:i:s', strtotime($row->created_on)) : '';
                                $total_amount+= $row->project_value;
                                $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $subprj_nm; ?></td>
                                    <td><?php echo $fullname; ?></td>
                                    <td><?php echo $created_on; ?></td>
                                    <td><?php echo $project_value; ?></td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr>
                                <td colspan='5' class='text-center text-danger'> No Record Found </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr class="tot">
                            <th colspan='4'> Total Project Value </th>
                            <th class="text-danger text-right">
                                <?php echo number_format($total_amount,2, '.', ','); ?>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <?php
    }
?>