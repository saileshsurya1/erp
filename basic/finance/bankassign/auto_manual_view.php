<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../approvalmatrixfunction.php');

date_default_timezone_set("Asia/Kolkata");

//require_once('PHPMailer/PHPMailer_v5.1/class.phpmailer.php');

$id = $_GET['id'];
$pg_type = isset($_GET['pg_type']) ? $_GET['pg_type'] : '';

$result = mysqli_query($con, "SELECT fbi.*,fbi.id AS fbi_id,fpe.payment_mode,de.auto_manual_type, de.id AS detail_id,fsp.*,y.organisation,z.accnm
                                                        FROM fin_banking_imports fbi
                                                        LEFT JOIN fin_statement_preview fsp 
                                                            ON fsp.id = fbi.preview_id
                                                        LEFT JOIN single_statement_details de 
                                                            ON DATE(de.transaction_date) = DATE(fbi.transac_dt)
                                                            AND de.utr_number = fbi.reference
                                                            AND de.account_number = fbi.account_num
                                                            AND de.amount_type = fbi.transac_type
                                                            AND de.amount = fbi.transac_amt
                                                        LEFT JOIN fin_payment_entry fpe 
                                                            ON fpe.bnkimprt_id = fbi.id
                                                        LEFT JOIN prj_organisation y 
                                                            ON y.id = fsp.orgnstn_id
                                                        LEFT JOIN fin_bankaccount z 
                                                            ON fsp.bnkacc_id = z.id
                                                        WHERE fbi.id = '$id'");
  


  $fetch = mysqli_fetch_object($result);

  $organisation       = $fetch->organisation ? $fetch->organisation : 'NA';
  $accnm              = !empty($fetch->accnm) ? $fetch->accnm : 'NA';
  $upload_file        = !empty($fetch->upload_file) ? $fetch->upload_file : 'NA';
  $created_on         = (!empty($fetch->upload_dt) && $fetch->upload_dt != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->upload_dt)) : '0000-00-00';
  $created_by         = !empty($fetch->upload_by) ? $fetch->upload_by : 'Na';
  $createdby          = !empty(getAllemployeedetails($con, $created_by)) ? getAllemployeedetails($con, $created_by) : "Not Available";
  $fbi_id             =  $fetch->fbi_id  ?: 'na';
  $detail_id          =  $fetch->detail_id  ?:'na';
  $pr_num             =  $fetch->pr_num  ?: 'na';
  $payment_mode       =  $fetch->payment_mode  ?: 'na'; 
  $type               = ($fetch->auto_manual_type == '1') ? 'Manual' : 'Auto';

  $main_table_id        = $fetch->fbi_id;
  $url                  = 'finance/bankassign/mngbankacc.php';
  $menuid               = getMenuById($con, $url);
  $total_aprv_stage     = getTotalapprovalstage($con, $menuid);
  $parallel_stage       =  $fetch->parallel_stage;
  $parallel_approver_id =  $fetch->parallel_approver_id;
  $stage                = $fetch->current_aprvl_stage;
  $status_ap            = $fetch->is_approved;
  $request_amount       = '';
  $gettable             = 'bnkimp_req_aprvl_msg';
  $colfield1            = 'request_id';
  $colfield2            = 'stat_msg_by';
  $colfield3            = 'req_status';
  $project_id           = '';
  $subproj_id           = '';
  $stageColumnHistory   = "reqaprvstg";
  $created_by           = $fetch->upload_by;
  $dept_id              = getdeptid($con, $created_by);
  $refdata1             = $fetch->id;
  $approver_query       = mysqli_query($con, "SELECT `stat_msg_by` FROM bnkimp_req_aprvl_msg WHERE  request_id = '$main_table_id' AND req_status = '4' ORDER BY `created_on` DESC LIMIT 1");
  $approver             = mysqli_fetch_object($approver_query);
  $hold_byid            = $approver->stat_msg_by;
  $orgn_id              = $fetch->orgnstn_id;
  $action_button_show   = checkbutton($con, $menuid, $stage, $status_ap, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory,$orgn_id);
  $empdtls              = explode(',', $action_button_show);

  $tblid = "id"; // primary key of main table
  $refid = $fetch->id;
  if ($status_ap == 0 || $status_ap == 2) {
      $data =  payliststatuswith($con, $menuid, $stage, $status_ap, $project_id, $subproj_id, $dept_id, $request_amount, $created_by, $gettable, $colfield1, $colfield2, $colfield3, $tblid, $refid, $stageColumnHistory,$orgn_id);
  } else {
      $data = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $status_ap, 'stat_msg_by');
  }
  if ($status_ap == '0') {
      $status = 'Request Raised';
      $color = 'color: Orange';
  } elseif ($status_ap != '1') {
      $status = getstatus($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
      $color = 'color: Red';
      $status = $status;
  } elseif ($status_ap == '1') {
      $status = 'Approved';
      $color = 'color: green';
  }


?>

<style>
.table td {
  background-color: #fff;
  vertical-align: middle;
}

  .form-group {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    border-radius: 4px;

  }

  .aligned-form .row {
    display: flex;
    flex-wrap: wrap;
  }

  .aligned-form .col-md-3,
  .aligned-form .col-md-6 {
    display: flex;
  }

  .heading {
    color: green;
    text-align: center;
    font-size: 15px;
    font-weight: bold;
  }

  .section-heading {
    background: linear-gradient(90deg, #efefef 0%, #dcdcdc 100%);
    padding: 12px 18px;
    border-bottom: 2px solid #c0c0c0;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
  }

  .section-heading h4 {
    font-weight: 700;
    color: #333;
    letter-spacing: 0.3px;
    margin: 0;
    display: flex;
    align-items: center;
  }

  .section-heading h4 i {
    color: #6c757d;
    margin-right: 8px;
  }

  .header-content {
    flex-grow: 1;
    text-align: center;
  }

  .header-content h4,
  .header-content h5 {
    margin: 0;
    line-height: 1.2;
  }

  .s-value {
    color: #555;
  }

  .scrollable-table {
    max-height: 400px; 
    overflow-y: auto;
    display: block;
  }

  .scrollable-table thead, 
  .scrollable-table tbody tr {
    display: table;
    width: 100%;
    table-layout: fixed;
  }

  .scrollable-table thead {
    width: calc(100% - 1em); 
  }
</style>
<title>Bank Deatils</title>: Suryam Group</title>
<div id="page-wrapper">
  <form name="form" id="formsubmit" method="post" action="" class="forms-sample" enctype="multipart/form-data"
    onsubmit="return validateForm()">
    <section class="top-sec">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div
            class="alert-success p-3 fw-bolder position-relative rounded d-flex align-items-center justify-content-center">
            <div class="list_icon d-flex align-items-center" style="visibility: hidden; flex: 0 0 auto;">
              <a><i class="fa-duotone fa-square-left fa-2x"></i></a>
            </div>
            <div class="header-content text-center flex-grow-1">
              <h4 class="mb-1 fw-bolder">Payment Assign Statement Details</h4>
            </div>
            <div class="list_icon d-flex align-items-center" style="flex: 0 0 auto;">
              <?php
             // $id = $_GET['id'];
              ?>
              <div class="" id="down_sec">
                <a href="auto_manual_view_pdf.php?id=<?php echo htmlspecialchars($id); ?>&fbi_id=<?php echo urlencode($fbi_id); ?>"
                  class="btn btn-light btn-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="Download payment assign statement PDF" target="_blank" style="margin-right: 10px;" aria-label="Download payment assign statement PDF">
                  <i class="fa-solid fa-file-pdf fa-xl" style="color: #c12f2f;"></i>
                </a>
                <a href="auto_manual_view_excel.php?id=<?php echo htmlspecialchars($id); ?>&fbi_id=<?php echo urlencode($fbi_id); ?>"
                  class="btn btn-light btn-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="Download  payment assign statement  Excel" target="_blank" style="margin-right: 10px;"
                  aria-label="Download  payment assign statement Excel">
                  <i class="fa-solid fa-file-excel fa-xl" style="color: #1d6f42;"></i>
                </a>
              </div>
              <a href="#" onclick="location.href = document.referrer; return false;"
                aria-label="Go back to previous page">
                <i class="fa-duotone fa-square-left fa-2x"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

          <!-- ================= BASIC DETAILS PANEL ================= -->
          <div class="panel">
            <div class="panel-heading section-heading">
              <h4 class="mb-0 statement-title"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Payment Request Details</h4>
            </div>

            <div class="panel-body aligned-form">
              <div class="row">
                <?php// if (in_array($pg_type, ['auto_matching', 'manual_matching'])) { ?>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Id:<span class="s-value"><?= $fbi_id ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Matched Id:<span class="s-value"><?= $detail_id ?></span></label>
                  </div>
                </div>                
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Payment Mode:<span class="s-value"><?= $payment_mode ?></span></label>
                  </div>
                </div>
                <?php //}?>
                <?php if (in_array($pg_type, ['all_match'])) { ?>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label class="c-label">Type:<span class="s-value"><?= $type ?></span></label>
                    </div>
                  </div>
                <?php }?>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Organization:<span class="s-value"><?= $organisation ?></span></label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Bank Account Name:<span class="s-value"><?= $accnm ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Upload File:<span class="s-value">                    
                      <a href="<?php echo SITE_URL; ?>/basic/finance/excel_upload/<?php echo $fetch->upload_file; ?>" download><?php echo $fetch->upload_file; ?></a>
                      </span>
                    </label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Created On:<span class="s-value"><?= $created_on ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Created By:<span class="s-value"><?= $createdby ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="c-label">Approval Status:<span class="s-value" style="<?= $color ?>"><?= $status ?></span>
                        </label>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label class="c-label">Approval Status details:<span class="s-value" style="<?= $color ?>"><?= $data ?></span>
                        </label>
                    </div>
                </div>

                
                
              </div>
            </div>
          </div>
          <!-- ================= END BASIC DETAILS ================= -->
          <!-- ================= STATEMENT DETAILS PANEL ================= -->


          <div class="panel">
            <div class="panel-heading section-heading">
              <h4 class="mb-0 statement-title">
                <i class="fa fa-university"></i> Statement Details
              </h4>
            </div>

            <div class="panel-body p-0">
              <div class="table-responsive" style="max-height: 400px; overflow-x: auto; overflow-y: auto;">
                <table class="table table-bordered table-striped mb-0 text-center align-middle">
                  <thead class="bg-success">
                    <tr>
                      <th>Sl. No</th>
                      <th>Transaction Date</th>
                      <th>Payment Request No</th>
                      <th>UTR/Reference Number</th>
                      <th>Account Number</th>
                      <th>Transaction Type</th>
                      <th>Amount</th>
                      <th>Description / Remark</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php
                    
                    $sql_details = "SELECT fbi.* FROM fin_banking_imports fbi WHERE id = '$id'  ORDER BY fbi.id ASC";
                                    
                    $result_details = mysqli_query($con, $sql_details);

                    if (mysqli_num_rows($result_details) > 0) {
                        $slno = 1;
                        while ($row = mysqli_fetch_object($result_details)) {
                            $transac_dt    = (!empty($row->transac_dt) && $row->transac_dt != '0000-00-00' && $row->transaction_date != '0000-00-00') ? date('d-m-Y', strtotime($row->transac_dt)) : 'NA';
                            $account_num   = !empty($row->account_num) ? $row->account_num : 'NA';
                            $reference     = !empty($row->reference) ? $row->reference : 'NA';
                            $transac_type  = !empty($row->transac_type) ? $row->transac_type : 'NA';
                            $transac_amt   = !empty($row->transac_amt) ? $row->transac_amt : 'NA';
                            $dscrptn       = !empty($row->dscrptn) ? $row->dscrptn : 'NA';
                            $pr_num        = !empty($row->pr_num) ? $row->pr_num : 'NA';


                            echo "<tr>
                                    <td>{$slno}</td>
                                    <td>{$transac_dt}</td>
                                    <td>{$pr_num}</td>
                                    <td>{$reference}</td>
                                    <td>{$account_num}</td>
                                    <td>{$transac_type}</td>
                                    <td>{$transac_amt}</td>
                                    <td>{$dscrptn}</td>
                                  </tr>";
                            $slno++;
                        }
                    } else {
                        echo "<tr><td colspan='9' class='text-center'>No transaction details found.</td></tr>";
                    }
                  ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <!--================================= END STATEMENT DETAILS ========================================== -->
            <div class="panel">
              <div class="panel-heading section-heading">
                <h4 class="mb-0 statement-title">
                  <i class="fa-solid fa-clock fa-beat"></i> Action Trail
                </h4>
              </div>
              <div class="panel-body p-0">
                <div class="table-responsive">
                  <table class="table table-bordered mb-0">
                    <thead class="bg-success text-center">
                      <tr>
                          <th style="width: 73px;">Sl.NO</th>
                          <th>Status</th>
                          <th>Action By</th>
                          <th>Date</th>
                          <th>Message</th>
                          <th>IP Address</th>
                      </tr>
                    </thead>
                      <tbody>
                        <?php
                        $id        = $_GET['id'];                       
                        $resqry    = "SELECT brm.* from fin_banking_imports fbi left join   bnkimp_req_aprvl_msg brm on fbi.preview_id = brm.request_id  where fbi.id='$id' order by fbi.id DESC";

                        $resultapp = mysqli_query($con, $resqry);
                        if (mysqli_num_rows($resultapp) == 0) {
                          echo '<tr><td colspan="7" class="text-center">No record found</td></tr>';
                        } else {
                          $i = 1;
                          while ($ftchappv = mysqli_fetch_object($resultapp)) {
                            ?>
                            <tr>
                              <td><?php echo $i; ?></td>
                              <td class="text-warning2 fw-bolder"><?php echo $ftchappv->stage_remark; ?>
                              </td>
                              <td>
                                <?php
                                $splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ftchappv->stat_msg_by' and `status`='1' ");
                                $fthst = mysqli_fetch_object($splyqr);
                                echo $fthst->fullname;
                                ?>
                              </td>
                              <td>
                                <?php echo (!empty($ftchappv->created_on) && $ftchappv->created_on != '0000-00-00 00:00:00')
                                  ? date('d-m-Y H:i:s', strtotime($ftchappv->created_on))
                                  : 'NA'; ?>
                              </td>
                              <td><?php echo $ftchappv->reqaprvlmsg; ?></td>
                              <td><?php echo $ftchappv->ipaddress; ?></td>
                            </tr>
                            <?php
                            $i++;
                          }
                        }
                        ?>
                      </tbody>
                  </table>
                </div>
              </div>
            </div>

        </div>
      </div>

      <!------------------------------->
      
    </section>
  </form>
</div>
<!------------------------------>

<!-------------------------->
<?php require_once('../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

