<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
$today_date = date("Y-m-d");
require_once '../../new_header.php';
?>
<title>LC Limit : Suryam Group</title>   
<div id="page-wrapper">
  <section class="top-sec">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <h4 class="page-header alert-success p-3">LC Limit List</h4>
        <?php $sessionid = $_SESSION['ERP_SESS_ID']; ?>
      </div>
      <!-- /.col-lg-12 -->
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="panel panel-default">
          <div class="panel-heading">
            <div lass="col-lg-4 col-md-4 col-sm-6 col-xs-12">
              <div class="list_icon text-right mr-1">
                <!-- <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="downloadexcel()"></i></a>
                <a href="lclimitentry.php" class="btn btn-primary btn-xs fw-bolder">Add LC Limit</a>
                <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
              </div>
            </div>
          </div>
          <div class="panel-body">
            <!-- uy -->
            <div class="panel tabbed-panel panel-primary border-0">
              <div class="panel-heading clearfix">
                <ul class="nav nav-tabs" style="font-weight: bold">
                  <li class="active">
                    <a href="#tab-primary-1" data-toggle="tab">
                      <?php
                      $result = mysqli_query($con, "SELECT x.id FROM fin_lclimit x INNER JOIN lclimitentry_type a ON x.id = a.fin_lclimit_id WHERE x.status = '1' AND a.status = 1 GROUP BY x.sanc_id_name ORDER BY x.id DESC");
                      $total_results = mysqli_num_rows($result);
                      ?>
                      All (<?php echo $total_results; ?>)
                    </a>
                  </li>
                </ul>
              </div>
              <div class="panel-body border-0">
                <div class="tab-content">
                  <div class="tab-pane fade in active" id="tab-primary-1">
                    <div class="table-responsive">
                      <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                        <thead>
                          <tr>
                            <th>Sl. No.</th>
                            <th>Sanction ID</th>
                            <th>Organisation</th>
                            <th>Institute Name</th>
                            <th>LC Limit</th>
                            <th>LC Paid</th>
                            <th>LC Limit Used</th>
                            <th>LC Limit Processed</th>
                            <th>Available limit</th>
                            <th>Loan Sanction Date</th>
                            <th>Loan Sanction Detail</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $result = mysqli_query($con, "SELECT x.orgid, x.sanctionID, x.sanc_id_name, x.created_by, x.lmt,x.id as fin_lclimit_id, y.organisation,a.id as lclimitentry_type_id,a.limits,a.account_no FROM fin_lclimit x INNER JOIN prj_organisation y ON x.orgid = y.id INNER JOIN lclimitentry_type a ON x.id = a.fin_lclimit_id WHERE x.status = '1' AND a.status = 1 GROUP BY x.sanc_id_name ORDER BY x.id DESC");
                          
                          
                          $total_results = mysqli_num_rows($result); // df
                          $st = 1;
                          while ($fetch = mysqli_fetch_object($result)) {
                            $fin_loan_sanc = mysqli_query($con, "SELECT id AS loan_sanc_id, fin_inst_type, sanc_id, bank_nbfc_id, do_sanc, do_exp,letter_no FROM `fin_loan_sanction` WHERE `id`='" . $fetch->sanctionID . "' ORDER BY id DESC LIMIT 1");
                            $res_fin_loan_sanc = mysqli_fetch_object($fin_loan_sanc);

                            $lclimitentry_type_id = $fetch->lclimitentry_type_id;
                          ?>
                            <tr>
                              <td><?php echo $st; ?></td>
                              <td><?php echo $res_fin_loan_sanc->sanc_id . ' - ' . $res_fin_loan_sanc->letter_no; ?></td>
                              <td><?php echo $fetch->organisation; ?></td>
                              <td>
                                <?php
                                if ($res_fin_loan_sanc->fin_inst_type == 'NBFC/Others') {
                                  $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=" . $res_fin_loan_sanc->bank_nbfc_id . " AND `status`='1'");
                                  $gtnbfc = mysqli_fetch_object($nbfcqr);
                                  echo $gtnbfc->nbfcname . ' <span style="color:blue;">(' . $res_fin_loan_sanc->fin_inst_type . ')</span>';
                                }

                                if ($res_fin_loan_sanc->fin_inst_type == 'Bank') {
                                  $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`=" . $res_fin_loan_sanc->bank_nbfc_id);
                                  $getbnkname = mysqli_fetch_object($bnknameqry);
                                  echo $getbnkname->bankname . ' <span style="color:blue;">(' . $res_fin_loan_sanc->fin_inst_type . ')</span>';
                                }
                                ?>
                              </td>
                              <!--//<td><?php echo $fetch->limits; ?></td>-->
                              <td>
                                <?php
                                $limits = $fetch->lmt;
                                echo number_format($limits, 2);
                                ?>
                              </td>
                              <td>
                                  <?php 
                                   $paid_query = mysqli_query($con, "SELECT SUM(x.invcamnt) AS total_paid FROM fin_lce AS z INNER JOIN fin_lcasgn AS y ON z.id = y.lcnumid INNER JOIN fin_lcasgn_dtls AS x ON y.id = x.lcasgnid WHERE z.`sanc_id`='" . $fetch->sanc_id_name . "' AND y.aprv_status = '2' AND x.aprv_status = '2' AND x.paid_status = '1' AND z.aprv_status = '2'");
                                   $paid_query_amnt = mysqli_fetch_object($paid_query);
                                   $total_paid = $paid_query_amnt-> total_paid;
                                   echo number_format($total_paid, 2);
                                  ?>
                              </td>
                              <td>
                                <?php
                                /*Get the LC Used Limit
                                      ---------------------*/
                                $fin_lce = mysqli_query($con, "SELECT SUM(`amnt`) AS tot_limit_used FROM `fin_lce` WHERE `sanc_id`='" . $fetch->sanc_id_name . "' AND status='1' AND aprv_status IN ('2') ");
                                $res_fin_lce = mysqli_fetch_object($fin_lce);

                                if ($fetch->limits == 'WCDL' || $fetch->limits == 'CC' || $fetch->limits == 'LC' || $fetch->limits == 'BG') {

                                  if ($fin_lce->num_rows > 0) {
                                    $tot_LC_limit_used = $res_fin_lce->tot_limit_used;
                                  } else {
                                    $tot_LC_limit_used = 0;
                                  }
                                }

                                echo number_format($tot_LC_limit_used, 2);
                                ?>
                              </td>
                              <td>
                                <?php
                                /*get processed limit ("LC Entry")
                                        ==================================*/
                                $processed_limit = mysqli_query($con, "SELECT SUM(amnt) AS Processed_amnt FROM `fin_lce` WHERE `sanc_id`='" . $fetch->sanc_id_name . "' AND status='1' AND aprv_status IN ('0','1','3','4') "); //0=raised, 1=1st approve, 3 and 4=recheck
                                $res_process_amnt = mysqli_fetch_object($processed_limit);
                                if ($res_process_amnt->Processed_amnt != '') {
                                  $Processed_amnt = $res_process_amnt->Processed_amnt;
                                } else {
                                  $Processed_amnt = 0;
                                }

                                echo number_format($Processed_amnt, 2);
                                ?>
                              </td>

                              <td>
                                  <?php
                                    /*get BG Used Amount
                                    =========================*/
                                    // $BG_used_limit = mysqli_query($con, "SELECT SUM(`bg_amnt`) AS BG_used_limit FROM `fin_bgdtls` WHERE  `status` IN ('1') AND `orgnstion`='" . $fetch->orgid . "' AND  `sanction_name`='" . $fetch->sanc_id_name . "' AND bg_encashed = '0' ");  //2=2nd approve, 3=used, 5=enchased
                                    // $result_BG_used_limit = mysqli_fetch_object($BG_used_limit);
                                    
                                    // if ($result_BG_used_limit->BG_used_limit == '') {
                                    //   $bg_used = 0;
                                    // }else{
                                    //     $bg_used = $result_BG_used_limit->BG_used_limit;
                                    // }

                                    /*get BG Processed Amount
                                    =========================*/
                                    // $processed_limit_BG = mysqli_query($con, "SELECT SUM(`bg_amnt`) AS processed_limit FROM `fin_bgdtls` WHERE  `status` IN ('0', '2', '4','3') AND `orgnstion`='" . $fetch->orgid . "' AND  `sanction_name`='" . $fetch->sanc_id_name . "' AND bg_encashed = '0' ORDER BY `id` DESC");
                                    // $result_processed_limit_BG = mysqli_fetch_object($processed_limit_BG);
                                    
                                    // if ($result_processed_limit_BG->processed_limit == '') {
                                    //  $bg_prcsd = 0;
                                    // }else{
                                    //     $bg_prcsd = $result_processed_limit_BG->processed_limit;
                                    // }
                                    
                                    

                                    // Step 1: Fetch LC Limit records
                                    //$getwlcc = mysqli_query($con, "SELECT x.sanctionID, x.sanc_id_name, x.lmt, x.id AS fin_lclimit_id, a.id AS lclimitentry_type_id, a.limits, a.account_no FROM fin_lclimit x INNER JOIN lclimitentry_type a ON x.id = a.fin_lclimit_id WHERE x.status = '1' AND a.status = 1 AND x.sanc_id_name = '$fetch->sanc_id_name' GROUP BY a.account_no ORDER BY x.id DESC");
                                    
                                    // Step 2: Initialize total sums
                                    // $total_transaction_sum = 0;
                                    // $total_debit_sum = 0;
                                    // $total_credit_sum = 0;
                                    
                                    // Step 3: Check if we got any rows
                                    // if (mysqli_num_rows($getwlcc) > 0) {
                                    
                                    //     while ($row = mysqli_fetch_object($getwlcc)) {
                                    //         $account_no = $row->account_no;
                                    
                                    //         // Get Bank Account
                                    //         $fin_bank_acc = mysqli_query($con, "
                                    //             SELECT * 
                                    //             FROM fin_bankaccount 
                                    //             WHERE accntnum = '$account_no' 
                                    //               AND acc_type = '2'
                                    //         ");
                                    
                                    //         if (mysqli_num_rows($fin_bank_acc) > 0) {
                                    //             $res_fin_bank_acc = mysqli_fetch_object($fin_bank_acc);
                                    //             $bankacc_id = $res_fin_bank_acc->id;
                                    //             $open_bal = $res_fin_bank_acc->accamount;
                                    
                                    //             // Step 4: Get running transactions
                                    //             $get_running_bal = mysqli_query($con, "SELECT x.trnsc_type,y.transac_amt FROM fin_payment_entry AS x LEFT JOIN fin_banking_imports AS y ON x.bnkimprt_id = y.id WHERE x.pay_approval_stat = '2' AND x.bankacc_id = '$bankacc_id'");
                                    
                                    //             $account_total = 0;
                                    //             $account_debit = 0;
                                    //             $account_credit = 0;
                                    
                                    //             while ($res_running_bal = mysqli_fetch_object($get_running_bal)) {
                                    //                 $transac_amt = floatval($res_running_bal->transac_amt);
                                    //                 $trnsc_type  = strtoupper(trim($res_running_bal->trnsc_type)); // Normalize case
                                                    
                                    //                 if ($trnsc_type == 'DEBIT') {
                                    //                     $account_debit += $transac_amt;
                                    //                 } elseif ($trnsc_type == 'CREDIT') {
                                    //                     $account_credit += $transac_amt;
                                    //                 }
                                    
                                    //                 $account_total += $transac_amt;
                                    //             }
                                    
                                    //             // Step 5: Add per-account totals to global totals
                                    //             $total_transaction_sum += $account_total;
                                    //             $total_debit_sum += $account_debit;
                                    //             $total_credit_sum += $account_credit;
                                    
                                    //         }
                                    //     }
                                    
                                    // }


                                    
                                                    
                                   //$available_limit = $limits - ($tot_LC_limit_used + $Processed_amnt + $bg_used + $bg_prcsd+$total_debit_sum ) + $total_paid + $total_credit_sum;
                                   //echo number_format($available_limit, 2);

                                  ?>
                                <button type="button" class="btn btn-primary btn-xs mb-1 mr-1"  onclick="openLcLimitModal('<?php echo $fetch->fin_lclimit_id; ?>','<?php echo $res_fin_loan_sanc->loan_sanc_id; ?>','<?php echo $lclimitentry_type_id; ?>','<?php echo $res_fin_loan_sanc->sanc_id; ?>')"></i> Click Here to See Available Amount. </button>
                              </td>
                              <td><?php echo date('d-m-Y', strtotime($res_fin_loan_sanc->do_sanc)); ?></td>
                              <th>
                                <?php

                                if (($res_fin_loan_sanc->do_exp) >= $today_date) {
                                  echo "<span style='color:blue;'>Live Limit Sanction</span>";
                                  $disable_ev = "";
                                } else {
                                  echo "<span style='color:red;'>Expired Limit Sanction</span>";
                                  $disable_ev = "pointer-events: none;cursor: not-allowed;opacity: 0.4;";
                                }
                                ?>
                              </th>
                              <th>
                                <center>
                                    <a href="lclimithistry.php?id=<?php echo $fetch->fin_lclimit_id; ?>&sanctionID=<?php echo $res_fin_loan_sanc->loan_sanc_id; ?>&lclimitentry_type_id=<?php echo $lclimitentry_type_id; ?>&sanction_name=<?php echo $res_fin_loan_sanc->sanc_id; ?>" class="btn btn-primary btn-xs mb-1 mr-1"  class="btn btn-success btn-xs"><i class="fa fa-eye"></i> View </a>
                                    <?php /*
                                  <a href="lclimithistry.php?id=<?php echo $fetch->fin_lclimit_id; ?>&sanctionID=<?php echo $res_fin_loan_sanc->loan_sanc_id; ?>&lclimitentry_type_id=<?php echo $lclimitentry_type_id; ?>&sanction_name=<?php echo $res_fin_loan_sanc->sanc_id; ?>" class="btn btn-primary btn-xs mb-1 mr-1" style="<?php echo $disable_ev; ?>" class="btn btn-success btn-xs"><i class="fa fa-eye"></i> View </a>

                                  <?php if ($sessionid == $fetch->created_by) { ?>
                                          <a href="lclimitentry.php?id=<?php echo $fetch->fin_lclimit_id; ?>&sanctionID=<?php echo $res_fin_loan_sanc->loan_sanc_id; ?>&sanction_name=<?php echo $res_fin_loan_sanc->sanc_id; ?>" style="text-decoration:none;<?php echo $disable_ev; ?>" class="btn btn-warning btn-xs"><b>Edit</b></a></center>
                                        <?php } ?> 
                                        */ ?>
                                        
                                </center>
                              </th>
                            </tr>
                          <?php
                            $st++;
                          }  // Error Message For Record Not Found.
                          ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- uy -->
          </div>
          <!-- panel body ends-->
        </div>
      </div>
    </div>
    <div class="modal fade" id="lcLimitModal" tabindex="-1">
      <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="width:800px">
          <div class="modal-header">
            <h5 class="modal-title">LC Limit View Details</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body" id="lcLimitModalBody">
            <div class="text-center">
              <i class="fa fa-spinner fa-spin fa-2x"></i>
              <p>Loading...</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<!-- /#page-wrapper -->

<?php require_once('../../new_footer.php'); ?>
<script>
  $(document).ready(function() {
    //Pagination numbers
    $('#dlrtbl').DataTable({
      "pagingType": "simple_numbers"
    });
  });

  function downloadexcel() {
    window.location.replace("<?php echo SITE_URL; ?>/basic/finance/LC_Processing/lc_limit_excel.php");
  }

  function downloadexcel_all() {
    window.location.replace("<?php echo SITE_URL; ?>/basic/finance/LC_Processing/lc_limit_all_excel.php");
  }
</script>

<script>
function openLcLimitModal(id, sanctionID, lclimitentry_type_id, sanction_name) {

    $('#lcLimitModal').modal('show');

    $('#lcLimitModalBody').html(`
        <div class="text-center">
            <i class="fa fa-spinner fa-spin fa-2x"></i>
            <p>Loading...</p>
        </div>
    `);

    $.ajax({
        url: 'lclimithistrymodal.php',
        type: 'GET',
        data: {
            id: id,
            sanctionID: sanctionID,
            lclimitentry_type_id: lclimitentry_type_id,
            sanction_name: sanction_name
        },
        success: function (response) {
            $('#lcLimitModalBody').html(response);
        },
        error: function () {
            $('#lcLimitModalBody').html(
                '<div class="alert alert-danger">Failed to load data</div>'
            );
        }
    });
}
</script>