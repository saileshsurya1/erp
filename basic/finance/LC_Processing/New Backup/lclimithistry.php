<?php 
require_once('../../auth.php');
require_once('../../config.php');
$todaydate = date("Y-m-d"); 
require_once('../../new_header.php'); 
include('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
?>

<title>LC Limit : Suryam Group</title>   
<div id="wrapper">

    <?php 
        if(  isset($_GET['id']) )
        { 
        $id =mysqli_real_escape_string($con , $_GET['id']);
        $sanction_id =mysqli_real_escape_string($con , $_GET['sanctionID']);
        $lclimitentry_type_id =mysqli_real_escape_string($con , $_GET['lclimitentry_type_id']); 
        $sanction_name = mysqli_real_escape_string($con , $_GET['sanction_name']); 
        $i=0;
        
        //$query = mysqli_query($con,"SELECT x.*, y.`organisation`, z.`bnkname`, z.`accnum` as acnumber, a.`fullname` FROM `fin_lclimit` x,`prj_organisation` y,`fin_bank` z,`mstr_emp` a WHERE x.`orgid`=y.`id` and x.`bnk`=z.`id` and x.`created_by`=a.`id` and x.`status`='1' and x.`id`='$id' ORDER BY x.`id` DESC");
        $query = mysqli_query($con,"SELECT x.orgid, x.sanctionID, x.dt, x.created_by, y.organisation, z.fin_inst_type, z.bank_nbfc_id, z.do_sanc,z.sanc_id,z.id as LimitIdSanc,z.letter_no, b.fullname FROM fin_lclimit x, prj_organisation y, fin_loan_sanction z, mstr_emp b WHERE x.orgid=y.id AND x.sanctionID=z.id AND x.created_by=b.id AND x.id='".$id."' AND x.status = 1 ORDER BY x.id DESC");
        $fetcheddata = mysqli_fetch_object($query);
    ?> 
    <div id="page-wrapper">

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success fw-bolder p-3 text-center">LC Limit View Details
                    <span class="float-right list_icon mt-1">
                    <a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/lclimitlist.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <!-- /.row -->
        <div class="row">
            <!-- Body Starts Here -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h5 class="fw-bolder border-bottom">Basic:</h5>
                    <form>
                        <div class="form-row">
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Organnisation: </label>
                                    <?php echo $fetcheddata->organisation; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Loan Limit request Id: </label>
                                    <?php echo $fetcheddata->LimitIdSanc; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Limit sanction ID: </label>
                                    <?php echo $fetcheddata->sanc_id; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Limit sanction Letter No: </label>
                                    <?php echo $fetcheddata->letter_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Institute/Bank Name: </label>                                 
                                    <?php
                                    if($fetcheddata->fin_inst_type=='NBFC/Others')
                                    {
                                      $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=".$fetcheddata->bank_nbfc_id." AND `status`='1'");
                                      $gtnbfc = mysqli_fetch_object($nbfcqr);
                                      echo $gtnbfc->nbfcname.' ('.$fetcheddata->fin_inst_type.')'; 
                                    }
                                    
                                    if($fetcheddata->fin_inst_type=='Bank')
                                    {
                                      $bnknameqry=mysqli_query($con,"SELECT * FROM `fin_bankname` WHERE `id`=".$fetcheddata->bank_nbfc_id);
                                      $getbnkname = mysqli_fetch_object($bnknameqry);
                                      echo $getbnkname->bankname.' ('.$fetcheddata->fin_inst_type.')'; 
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                 <label>Created By:</label>
                                 <?php echo $fetcheddata->fullname; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                 <label>Created On:</label>
                                 <?php echo date('d-m-Y',strtotime($fetcheddata->dt)); ?>
                                </div>
                            </div>


                        </div>
                    </form>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <legend>
                            <h5><b>Limit Details:-</b></h5>
                        </legend>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Sl No.:</th>
                                        <th>Sanction Date:</th>
                                        <th>Limit</th>
                                        <th>Account No</th>
                                        <th>Limit Amount</th>
                                        <th>LC Paid</th>
                                        <th>LC Limit Used</th>
                                        <th>LC Limit Processed</th>
                                        <th>Available Limit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        
                                        // initialize totals
                                        $total_limit_amount = 0;
                                        $total_lc_paid = 0;
                                        $total_lc_limit_used = 0;
                                        $total_processed_amnt = 0;
                                        $total_available_limit = 0;
                                        
                                        
                                        
                                        //$lclimit_entry_type = mysqli_query($con, "SELECT a.* FROM `lclimitentry_type` a INNER JOIN fin_lclimit b ON a.sanc_id_name = b.sanc_id_name WHERE a.`sanction_id`='$sanction_id'  AND b.status = 1 AND a.status = 1");
                                        $lclimit_entry_type = mysqli_query($con, "SELECT a.* FROM lclimitentry_type a INNER JOIN fin_lclimit b ON a.sanction_id = b.sanctionID WHERE a.fin_lclimit_id='$id'  AND b.status = 1 AND a.status = 1");
                                        while ( $fetch_lclimit_entry = mysqli_fetch_object($lclimit_entry_type)) 
                                        {
                                            $balnce_value = 0;
                                        // echo "<pre>";print_r($fetch_lclimit_entry);echo "</pre>";
                                        $i++;
                                        ?>
                                    <tr>
                                        <td><?php echo $i;?></td>
                                        <td><?php echo date('d-m-Y', strtotime($fetcheddata->do_sanc));?></td>
                                        <td><?php echo $fetch_lclimit_entry->limits;?></td>
                                        <td>
                                        <?php  
                                            if ($fetch_lclimit_entry->account_no!='') 
                                            {
                                                echo $fetch_lclimit_entry->account_no;
                                            }
                                            else
                                            {
                                                $bank_account = mysqli_query($con,"SELECT * FROM `fin_bankaccount` WHERE orgid='".$fetcheddata->orgid."' AND id='".$fetch_lclimit_entry->fin_bankacc_id."' AND `status`='1' ORDER BY `accnm` ASC");
                                                $getbnk_acc = mysqli_fetch_object($bank_account);
                                                echo $getbnk_acc->accntnum.' ('.$getbnk_acc->accnm.')';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                        <?php
                                            if ( $fetch_lclimit_entry->limit_type=='primary_limit' && $fetch_lclimit_entry->limits=='LC' ) 
                                            {
                                                $lc_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='".$sanction_id."' AND `loan_type`='LC' AND `id`='".$fetch_lclimit_entry->lc_limit."' ORDER BY id ASC");
                                                $res_lc_limit = mysqli_fetch_object($lc_limit);
                                            
                                                $limits=$res_lc_limit->loan_limit;
                                            }
                                            
                                            if ( $fetch_lclimit_entry->limit_type=='sub_limit' ) 
                                            {
                                                if ($fetch_lclimit_entry->limits=='WCDL') 
                                                {
                                                $wcdl_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type_wcdl_lc` WHERE `loan_sanc_id`='".$fetch_lclimit_entry->sanction_id."' AND `id`='".$fetch_lclimit_entry->lc_limit."' ORDER BY id ASC");
                                                $res_wcdl_limit = mysqli_fetch_object($wcdl_limit);
                                            
                                                $limits=$res_wcdl_limit->wcdl_lc_limit;
                                                }
                                            
                                                if ($fetch_lclimit_entry->limits=='CC') 
                                                {
                                                $cc_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type_cc_lc` WHERE `loan_sanc_id`='".$fetch_lclimit_entry->sanction_id."' AND `id`='".$fetch_lclimit_entry->lc_limit."' ORDER BY id ASC");
                                                $res_cc_limit = mysqli_fetch_object($cc_limit);
                                            
                                                $limits=$res_cc_limit->cc_lc_limit;
                                                }
                                            
                                                if ($fetch_lclimit_entry->limits=='BG') 
                                                {
                                                $bg_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type_bg_lc` WHERE `loan_sanc_id`='".$fetch_lclimit_entry->sanction_id."' AND bg_lc_limit!='' AND `id`='".$fetch_lclimit_entry->lc_limit."' ORDER BY id ASC");
                                                $res_bg_limit = mysqli_fetch_object($bg_limit);
                                            
                                                $limits=$res_bg_limit->bg_lc_limit;
                                                }
                                            }
                                            echo number_format($limits,2);
                                            $total_limit_amount += $limits;
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $paid_query = mysqli_query($con, "SELECT SUM(x.invcamnt) AS total_paid FROM fin_lce AS z INNER JOIN fin_lcasgn AS y ON z.id = y.lcnumid INNER JOIN fin_lcasgn_dtls AS x ON y.id = x.lcasgnid WHERE z.`sanc_id`='" . $fetch_lclimit_entry->sanc_id_name . "' AND z.`limits_type`='" . $fetch_lclimit_entry->limits . "' AND y.aprv_status = '2' AND x.aprv_status = '2' AND x.paid_status = '1' AND z.aprv_status = '2'");
                                            $paid_query_amnt = mysqli_fetch_object($paid_query);
                                            $total_paid = $paid_query_amnt-> total_paid;
                                            echo $lc_tot_paid = number_format($total_paid, 2);
                                            $total_lc_paid += $total_paid;
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                                /*Get the LC Used Limit
                                                ---------------------*/
                                                $fin_lce = mysqli_query($con, "SELECT SUM(`amnt`) AS tot_limit_used FROM `fin_lce` WHERE `sanc_id`='" . $fetch_lclimit_entry->sanc_id_name . "' AND `limits_type`='" . $fetch_lclimit_entry->limits . "' AND status='1' AND aprv_status IN ('2') ");
                                                $res_fin_lce = mysqli_fetch_object($fin_lce);

                                                if ($fetch_lclimit_entry->limits == 'WCDL' || $fetch_lclimit_entry->limits == 'CC' || $fetch_lclimit_entry->limits == 'LC' || $fetch_lclimit_entry->limits == 'BG') {

                                                    if ($fin_lce->num_rows > 0) {
                                                    $tot_LC_limit_used = $res_fin_lce->tot_limit_used;
                                                    } else {
                                                    $tot_LC_limit_used = 0;
                                                    }
                                                }

                                                echo $total_lmt_used = number_format($tot_LC_limit_used, 2);
                                                $total_lc_limit_used += $tot_LC_limit_used;
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            /*get processed limit ("LC Entry")
                                            ==================================*/
                                            $processed_limit = mysqli_query($con, "SELECT SUM(amnt) AS Processed_amnt FROM `fin_lce` WHERE `sanc_id`='" . $fetch_lclimit_entry->sanc_id_name . "' AND `limits_type`='" . $fetch_lclimit_entry->limits . "' AND status='1' AND aprv_status IN ('0','1','3','4') "); //0=raised, 1=1st approve, 3 and 4=recheck
                                            $res_process_amnt = mysqli_fetch_object($processed_limit);
                                            if ($fetch_lclimit_entry->limits == 'WCDL' || $fetch_lclimit_entry->limits == 'CC' || $fetch_lclimit_entry->limits == 'LC' || $fetch_lclimit_entry->limits == 'BG') {
                                            if ($res_process_amnt->Processed_amnt != '') {
                                                $Processed_amnt = $res_process_amnt->Processed_amnt;
                                            } else {
                                                $Processed_amnt = 0;
                                            }
                                            }

                                            echo $prccd_amnt = number_format($Processed_amnt, 2);
                                            $total_processed_amnt += $Processed_amnt;
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                                /*get Available limit ("LC Entry")
                                                ==================================*/

                                                $fin_loan_sanc = mysqli_query($con, "SELECT id AS loan_sanc_id, fin_inst_type, sanc_id, bank_nbfc_id, do_sanc, do_exp FROM `fin_loan_sanction` WHERE `sanc_id`='" . $fetch_lclimit_entry->sanc_id_name . "' ORDER BY id DESC LIMIT 1");
                                                $res_fin_loan_sanc = mysqli_fetch_object($fin_loan_sanc);

                                                $pmary_limit_amnt = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='" . $res_fin_loan_sanc->loan_sanc_id . "' AND `loan_type`='" . $fetch_lclimit_entry->limits . "' ");
                                                $res_pmary_limit_amnt = mysqli_fetch_object($pmary_limit_amnt);

                                                //for WCDL or CC
                                                if ($fetch_lclimit_entry->limits == 'WCDL' || $fetch_lclimit_entry->limits == 'CC') {
                                                    $fin_bank_acc = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `accntnum`='$fetch_lclimit_entry->account_no' AND acc_type = '2'");
                                                    $res_fin_bank_acc = mysqli_fetch_object($fin_bank_acc);

                                                    if ($fin_bank_acc->num_rows > 0) {
                                                    $open_bal = $res_fin_bank_acc->accamount;

                                                    $get_running_bal = mysqli_query($con, "SELECT x.* ,y.transac_amt 
                                                                            FROM `fin_payment_entry` AS x
                                                                            LEFT JOIN `fin_banking_imports` AS y ON x.`bnkimprt_id`=y.`id`
                                                                            WHERE  x.`pay_approval_stat`='2' AND x.`bankacc_id`='" . $res_fin_bank_acc->id . "' ORDER BY x.id ASC");
                                                    $final_run_bal = 0;
                                                    while ($res_running_bal = mysqli_fetch_object($get_running_bal)) {
                                                        $transanc_amnt = $res_running_bal->transac_amt;

                                                        if ($res_running_bal->trnsc_type == "Credit") {
                                                        $final_run_bal = $open_bal + $transanc_amnt;
                                                        } else {
                                                        $final_run_bal = $open_bal - $transanc_amnt;
                                                        }
                                                        $open_bal = $final_run_bal;
                                                    }

                                                    $check_bal = 0;

                                                    if ($final_run_bal < 0) //final running balance is -ve
                                                    {
                                                        $check_bal = ($res_pmary_limit_amnt->loan_limit) + ($final_run_bal); //primarylimit amount-running bal
                                                    }

                                                    if ($final_run_bal >= 0) //final running balance is +ve
                                                    {
                                                        $check_bal = ($res_pmary_limit_amnt->loan_limit) - ($final_run_bal); //primarylimit amount-running bal
                                                    }

                                                    $cc_lc_available = $limits - ($tot_LC_limit_used + $Processed_amnt);

                                                    if ($check_bal >= $cc_lc_available) {
                                                        $avail_bal = $cc_lc_available;
                                                    }

                                                    if ($check_bal < $cc_lc_available) {
                                    
                                                        if ($check_bal <= 0) {
                                                        $avail_bal = 0;
                                                        } else {
                                                        $avail_bal = $final_run_bal; //LC limit of CC/WCDL
                                                        $total_available_limit += $balnce_value; 
                                                        }
                                                    }
                                                    $balnce_value = $avail_bal; 
                                                    echo $lc_avail_bal = number_format($avail_bal, 2);
                                                    } else {
                                                    //echo number_format(0,2);
                                                    $balnce_value = 0; 
                                                    echo $lc_avail_bal = "<b style='color:red;'>yet the account need to be added</b>";
                                                    }
                                                    $total_available_limit += $balnce_value;
                                                }

                                                //for LC
                                                if ($fetch_lclimit_entry->limits == 'LC') {
                                                    
                                                    $lc_avail_bal = ($res_pmary_limit_amnt->loan_limit) - ($tot_LC_limit_used + $Processed_amnt);
                                                    $lc_avl_bal =  $lc_avail_bal;
                                                    echo $lc_avail_bal = number_format($lc_avl_bal, 2);
                                                    $balnce_value = $lc_avl_bal;
                                                    $total_available_limit += $balnce_value;
                                                }

                                                //for BG
                                                if ($fetch_lclimit_entry->limits == 'BG') {
                                                    /*get BG Used Amount
                                                        =========================*/
                                                    $BG_used_limit = mysqli_query($con, "SELECT SUM(`bg_amnt`) AS BG_used_limit FROM `fin_bgdtls` WHERE  `status` IN ('1') AND `orgnstion`='" . $fetcheddata->orgid . "' AND  `sanction_name`='" . $fetch_lclimit_entry->sanc_id_name . "' AND bg_encashed = '0' ");  //2=2nd approve, 3=used, 5=enchased
                                                    $result_BG_used_limit = mysqli_fetch_object($BG_used_limit);

                                                    /*get BG Processed Amount
                                                        =========================*/
                                                    $processed_limit_BG = mysqli_query($con, "SELECT SUM(`bg_amnt`) AS processed_limit FROM `fin_bgdtls` WHERE  `status` IN ('0', '2', '4','3') AND `orgnstion`='" . $fetcheddata->orgid . "' AND  `sanction_name`='" . $fetch_lclimit_entry->sanc_id_name . "' AND bg_encashed = '0' ORDER BY `id` DESC");
                                                    $result_processed_limit_BG = mysqli_fetch_object($processed_limit_BG);

                                                    if ($result_processed_limit_BG->processed_limit == '') {
                                                    $result_processed_limit_BG->processed_limit = 0;
                                                    }

                                                    $bg_avail_bal = ($res_pmary_limit_amnt->loan_limit) - ($tot_LC_limit_used + $Processed_amnt + ($result_BG_used_limit->BG_used_limit) + ($result_processed_limit_BG->processed_limit));


                                                    $bg_lc_avail = $limits - ($tot_LC_limit_used + $Processed_amnt);

                                                    if ($bg_avail_bal >= $bg_lc_avail) {
                                                    $available_limit = $bg_lc_avail;
                                                    }

                                                    if ($bg_avail_bal < $bg_lc_avail) {
                                                    $available_limit = $bg_avail_bal;
                                                    }

                                                    // echo number_format($bg_avail_bal,2);
                                                    echo $lc_avail_bal = number_format($available_limit, 2);
                                                    $balnce_value = $available_limit;
                                                    $total_available_limit += $balnce_value;
                                                }
                                            ?>
                                        </td>
                                    </tr>
                                    <?php
                                        }
                                        ?>
                                        <tr style="font-weight:bold; background:#f2f2f2;">
                                            <td colspan="4" align="right">Total:</td>
                                            <td><?php echo number_format($total_limit_amount, 2); ?></td>
                                            <td><?php echo number_format($total_lc_paid, 2); ?></td>
                                            <td><?php echo number_format($total_lc_limit_used, 2); ?></td>
                                            <td><?php echo number_format($total_processed_amnt, 2); ?></td>
                                            <td><?php echo number_format($total_available_limit, 2); ?></td>
                                        </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- //Body Ends Here -->
            </div>
            <!-- /.row -->
        </div>

    </div>
    <?php } ?>
</div>     
          
<?php require_once('../../new_footer.php'); ?>