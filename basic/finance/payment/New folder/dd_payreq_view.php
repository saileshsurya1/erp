<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
require_once '../../../new_header.php';
include('other_function.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<style>
    .clblue {
    color: blue;
    font-weight: 700;
    text-decoration: none;
}
 .blinking-text {
      color: red;
      font-size: 1.5em;
      font-weight: bold;
      animation: blink 1s infinite;
    }

    @keyframes blink {
      0%, 100% { opacity: 1; }
      50% { opacity: 0; }
    }
    /*.viewpage{*/
    /*    background-color: #00e5ff;*/
    /*}*/
    /*.bg-org-emer{*/
    /*    background-color: #00e5ff;*/
    /*}*/
    .bg-org-emer-oth{
        background-color: #00ff7b;
    }
    .bg-org{
        background-color: #ff6f005;
    }
</style>
<?php
if (isset($_GET['id'])) {
  $prid = $_GET['id'];

  $sql = "SELECT x.id AS all_pay_id, x.pay_request_id, x.payreq_dt AS payreqdt, x.request_for AS payreqfor, f.created_at AS created_on, x.bank_payment_sts, x.emergency_pay, x.payreq_status, x.payment_status, x.organisation_id, x.project_id, x.sub_prj, x.pr_num, x.payreq_by_id, f.*, y.id as empid
    FROM `fin_all_pay_request` x
    LEFT JOIN `fin_payment_request_dd` f ON x.`rqst_for_form_id` = f.`id`
    LEFT JOIN `mstr_emp` y ON x.`payreq_by_id` = y.`id`
    WHERE (x.`pay_request_id` = '$prid' OR x.`id` = '$prid' OR x.`rqst_for_form_id` = '$prid') AND x.`request_for` IN ('DD', 'dd')";

  $getpr = mysqli_query($con, $sql);
  if (!$getpr) {
      echo '<div class="alert alert-danger">SQL Error: ' . mysqli_error($con) . '</div>';
      require_once('../../../new_footer.php');
      exit;
  }
  $fthpr = mysqli_fetch_object($getpr);

  if (!$fthpr) {
      echo '<div class="alert alert-danger">No DD payment request data found for ID: ' . htmlspecialchars($prid) . '</div>';
      require_once('../../../new_footer.php');
      exit;
  }

  $getempcodedtls = mysqli_query($con, "SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fthpr->empid' UNION (SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fthpr->empid')");
  $getempcode = mysqli_fetch_object($getempcodedtls);
}
?>
<title>DD payment request</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-1 fw-bolder text-center">View DD Payment Request Details
               <span class="float-right list_icon mt-0">
                   <a onclick="window.history.go(-1);"><i class="fa-solid fa-square-left fa-sx"></i></a>
                </span>
            </h4>
          </div>
       </div>
      <div class="row" style="margin: auto;">
        <fieldset>
            <div class="panel-heading bg-dark">
                <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                   <div class="list_icon text-right m-0">
                      <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" id="datapdfformat" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                      <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                   </div>
                </div>
                <h5 class="fw-bolder m-0">Basic Details</h5>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request No.:</label>
                            <b class="clblue"><?php echo $fthpr->pr_num; ?></b>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request Date:</label>
                            <?php 
                                $reqdt = $fthpr->payreqdt;
                                $con_datefomat = getdateformat($con); // D-M-Y
                                $con_dt = date($con_datefomat, strtotime($reqdt));
                                echo $con_dt;
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Employee Code:</label>
                            <?php echo $getempcode->empcode ? $getempcode->empcode : "Not Available"; ?>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Payment Request For:</label>
                            <?php echo $fthpr->payreqfor; ?>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Created On:</label>
                            <?php 
                                $approveTime = $fthpr->created_on;
                                $newapproveTime = date('h:i:s', strtotime($approveTime));
                                $con_datefomat = getdateformat($con); // D-M-Y
                                $con_dt = date($con_datefomat, strtotime($approveTime));
                                echo $con_dt . " " . $newapproveTime;
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request By:</label>
                            <?php echo getAllemployeedetails($con, $fthpr->payreq_by_id); ?>
                        </div>
                    </div>
                </div>
            </div>
        </fieldset> 
        <?php 
           if($fthpr->emergency_pay == '1'){
              $emer_col_cls_oth = 'bg-org-emer-oth';
           }else{
              $emer_col_cls_oth = 'bg-org';
           }
        ?>
        <div class="row <?php echo $emer_col_cls_oth; ?>">
        <fieldset>
            <legend>
               <h5><b style="color: #148c98; margin-left: 20px;">DD Payment Request Details</b></h5>
            </legend>
            <div class="form-row mt-1">
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label>Organization Name:</label>
                        <?php echo getDtls($con, 'organisation', 'prj_organisation', 'id', $fthpr->organisation_id); ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label>Project Name:</label>
                        <?php echo $prjname = !empty($fthpr->project) ? getDtls($con, 'pname', 'prj_project', 'id', $fthpr->project) : "Not Available"; ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label>Sub Project Name:</label>
                        <?php echo $subprjname = !empty($fthpr->sub_project) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fthpr->sub_project) : "Not Available"; ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label>Head:</label>
                        <?php echo getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $fthpr->dd_head); ?>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label>Payment to be Credit to:</label>
                        <?php
                        $othrhead = $fthpr->dd_head;
                        $particular = $fthpr->beneficiary_name;
                        echo getpartynmFromotherhead($con, $othrhead,$particular);
                        ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label>Payable Branch:</label>
                       <?php echo !empty($fthpr->payable_branch) ? $fthpr->payable_branch : "Not Available"; ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label>Project Value:</label>
                        <?php echo !empty($fthpr->prj_value_amnt) ? $fthpr->prj_value_amnt : "0.00"; ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label>Project Credit Limit:</label>
                        <?php echo !empty($fthpr->prj_credit_lmt_amnt) ? $fthpr->prj_credit_lmt_amnt : "0.00"; ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label>Project Dr/Cr Balance:</label>
                        <?php echo !empty($fthpr->prj_drCr_blnc_amnt) ? $fthpr->prj_drCr_blnc_amnt : "0.00"; ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label>Project Inprocess Amount:</label>
                        <?php echo !empty($fthpr->prj_inprcs_amnt) ? $fthpr->prj_inprcs_amnt : "0.00"; ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label>Project Balance Amount:</label>
                        <?php echo !empty($fthpr->prj_blnc_amnt) ? $fthpr->prj_blnc_amnt : "0.00"; ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label>Remark:</label>
                        <?php echo !empty($fthpr->remark) ? $fthpr->remark : "Not Available"; ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label>Request Amount (In Words):</label>
                        <b class="clblue">&#x20B9;
                            <?php
                                $amount = preg_replace("/[^0-9.]/", "", $fthpr->amount);
                                $amountinwords = convertToIndianCurrency((float)$amount);
                                echo $fthpr->amount . " (" . $amountinwords . " Only /-) ";
                            ?>
                        </b>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <label for="Product">Attachments: </label>
                    <br>
                    <div class="form-group" style="display: flex;"></div>
                    <div class="">
                      <?php
                      $attachments = explode(',', $fthpr->attachment);
                      $attachments = array_filter(array_map('trim', $attachments)); // Remove empty values

                      if (!empty($attachments)) {
                          echo '<div class="attachment-container">';
                          foreach ($attachments as $attachment) {
                            $safeFilename = htmlspecialchars($attachment);
                            $filePath = "../" . $attachment; 
                            echo '<div class="attachment-item">';
                            echo '<a href="' . $filePath . '" target="_blank" class="clblue">' . basename($safeFilename) . '</a>';
                            echo '</div>';
                          }
                          echo '</div>';
                      } else {
                          echo '<center><strong class="carousel-indicators">!! No Record Found</strong></center>';
                      }
                      ?>
                  </div>
                    </div>
                </div>
        </fieldset>
        <div class="clearfix"></div>
             <legend>
                   <h5><b style="color: #148c98; margin-left: 20px;">Beneficiary Details</b></h5>
             </legend>

             <div class="table-responsive">
                
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Beneficiary Name</th>
                            <th>Sub Type</th>
                            <th>Account Type</th>
                            <th>Account Number</th>
                            <th>Bank Name</th>
                            <th>IFSC/SWIFT Code</th>
                            <th>Branch Name</th>
                        </tr>
                    </thead>
                    <?php
                    $sql = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='$fthpr->dd_head'");
                    $res = mysqli_fetch_object($sql);
                    $lnkwith = $res->lnkwith;
                    $col_nm = $res->col_nm;
                    $prclrid = $fthpr->beneficiary_name;
                    $gtprtclr = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$prclrid'");
                    $fthprtclr = mysqli_fetch_object($gtprtclr);
                    $bene_id = $fthprtclr->id;
                    $subtypes = getSubtypeIds($con, $lnkwith);
                    $details = getBeneficiaryDetails($con, $subtypes, $bene_id);
                    ?>
                    <tbody>
                        <tr>
                            <td class="clblue"><?php echo $details['beneficiary_name'];?></td>
                            <td class="clblue"><?php echo $details['subtype_name']; ?></td>
                            <td class="clblue"><?php echo $details['accunt_type']; ?></td>
                            <td class="clblue"><?php echo $details['account_no'];?></td>
                            <td class="clblue"><?php echo $details['bankname'];?></td>
                            <td class="clblue"><?php echo $details['ifsccode'];?></td>
                            <td class="clblue"><?php echo $details['branchname'];?></td>
                        </tr>
                    </tbody>

                </table>
            </div>
        </div>
             <!-- Messages During Transporter Approval -->
             <?php
              $types = $_GET['type'];
              $i=1;
              if (isset($_GET['id']) && $_GET['id'] != "") {
                  $rqstid = $_GET['id'];
                  $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' ORDER BY x.id ASC");
              }

              if (mysqli_num_rows($msgqr) > 0) {
              ?>
              <div class="row mt-2">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0">Approval Trail</h5>
                        </div>
                        <!-- <div class="panel-body">
                            <div class="panel-group" id="accordion">
                                <div class="panel panel-default">
                                    <div id="collapseOne" class="panel-collapse collapse in"> -->
                                        <div class="panel-body">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-bordered table-hover">
                                                        <thead class="bg-success">
                                                            <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                            <th class="text-center">Status</th>
                                                            <th class="text-center">Action By</th>
                                                            <th class="text-center">Message</th>
                                                            <th class="text-center">Trail Date</th>
                                                            <th class="text-center">IP Address</th>
                                                        </thead>
                                                        <tbody>
                                                          <?php
                                                            $i = 1;
                                                            while ($gtmsg = mysqli_fetch_object($msgqr)) {
                                                                $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $gtmsg->stat_msg_by");
                                                                $employee = getAllemployeedetails($con,$gtmsg->stat_msg_by);

                                                                $approveTime = $gtmsg->created_on;
                                                                $newapproveTime = date('h:i A', strtotime($approveTime));
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $i; ?></td>
                                                                <td class="text-center"><?php echo $gtmsg->stage_remark; ?></td>
                                                                <td><?php echo $employee; ?></td>
                                                                <td><?php echo $gtmsg->reqaprvlmsg; ?></td>
                                                                <td><?php
                                                                  $created_on = $gtmsg->created_on;
                                                                  $con_datefomat = getdateformat($con); //D-M-Y
                                                                  $con_dt = date($con_datefomat, strtotime($created_on));
                                                                  $your_array = explode(" ", $created_on);
                                                                  ?>
                                                                  <?php echo $con_dt . " " . $newapproveTime; ?></td>
                                                                <td><?php echo $gtmsg->ipaddress ; ?></td>
                                                             </tr>
                                                             <?php $i++; } } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    <!-- </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                  </div>
              </div>
            <!-- End of Messages During Transporter Approval -->
             <?php
              $pay_req_id = $_GET['id'];
              $all_payreq_qry = mysqli_query($con, "SELECT id FROM `fin_all_pay_request` WHERE `id`='$fthpr->all_pay_id'");
              $get_data = $gtdtls = mysqli_fetch_object($all_payreq_qry);
              $all_payreq_id = $get_data->id;
              $stagedetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$all_payreq_id'");
              $gtdtls = mysqli_fetch_object($stagedetails);
              $url = 'finance/payapproval_dd.php';
              $menuid = getMenuById($con,$url);
              $total_aprv_stage = getTotalapprovalstage($con,$menuid); 
              $parallel_stage =  $gtdtls->parallel_stage;
              $parallel_approver_id =  $gtdtls->parallel_approver_id;
              $stage = $gtdtls->current_aprvl_stage;
              $status_ap = $gtdtls->payreq_status;
              $request_amount = $gtdtls->payreq_amt;
              $orgn_id = $gtdtls->organisation_id;
              $gettable = 'fin_payreq_aprvl_msg';
              $colfield1 = 'allpayreqid';
              $colfield2 = 'stat_msg_by';
              $colfield3 = 'payreq_status';
              $project_id = $gtdtls->project_id;
              $subproj_id = $gtdtls->sub_prj;
              $stageColumnHistory = "reqaprvstg";
              $created_by = $gtdtls->payreq_by_id;
              $dept_id = getdeptid($con, $created_by);
              $refdata1 = $all_payreq_id;
              
             $group_id_nm = "group_id";
             $tblid = 'id';
             $where = "$colfield1 = '$refdata1' ORDER BY `$tblid` DESC LIMIT 1";
             $group_id = getDbResult($con,$group_id_nm , $gettable, $where);

              $approver_query = mysqli_query($con,"SELECT `stat_msg_by` FROM fin_payreq_aprvl_msg WHERE  payreqid = '$prid' AND payreq_status = '4' ORDER BY `created_on` DESC LIMIT 1");
            
            $approver = mysqli_fetch_object($approver_query);
            $hold_byid = $approver->stat_msg_by;
              $action_button_show = checkbutton($con, $menuid, $stage, $status_ap, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by,$stageColumnHistory,$orgn_id, $group_id_nm, $group_id);
              $empdtls = explode(',', $action_button_show);
              if($status_ap != '4' && $status_ap != '6' && $status_ap != '3' && in_array($sessionid, $empdtls)){
            ?> 
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">Review Section </h5>
                    </div>
                    <div class="panel panel-default">
                      <div class="panel-heading clearfix p-1 ">
                         <div class="pull-left">
                            <div class="nav nav-pills">
                               <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approval</a>
                               <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a>
                               <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                               <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold "id="<?= $id; ?>">Hold</a>
                            </div>
                         </div>
                      </div>
                      <div class="panel-body p-1">
                         <div class="tab-content p-0">
                            <div class="tab-pane fade active in" id="approvel-pills">
                               <div class="row" id="approveform">
                                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                     <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                        <div class="form-group">
                                           <label for="cancel_rf">
                                              <h5 class="fw-bolder m-0">Approver Reason</h5>
                                           </label>
                                           <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                           <strong style="color:red;font-size: 10px;" id="emessage"></strong>
                                        </div>
                                  </div>
                                  <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                  <input type="button" class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','approved','DD','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>','<?php echo $project_id; ?>','<?php echo $subproj_id; ?>','<?php echo $dept_id ?>','<?php echo $created_by ?>','<?php echo $orgn_id ?>','<?php echo $group_id ?>')" value="SUBMIT">
                                  </div>
                                  </form>
                               </div>
                            </div>
                            <div class="tab-pane fade" id="recheck-pills">
                               <div class="row">
                                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                     <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                        <div class="form-group">
                                           <label for="cancel_rf">
                                              <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                           </label>
                                           <textarea class="form-control" name="msg" id="recheckmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                           <strong style="color:red;font-size: 10px;" id="recheckemessage"></strong>
                                        </div>
                                  </div>
                                  <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                  <input type="button" class="btn btn-info mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','recheck','DD','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>')" value="SUBMIT">
                                  </div>
                                  </form>
                               </div>
                            </div>
                            <div class="tab-pane fade" id="reject-pills">
                               <div class="row">
                                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                     <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                        <div class="form-group">
                                           <label for="cancel_rf">
                                              <h5 class="fw-bolder m-0">Cancel Reason</h5>
                                           </label>
                                           <textarea class="form-control" name="message" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                           <strong style="color:red;font-size: 10px;" id="cancelemessage"></strong>
                                        </div>
                                  </div>
                                  <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                  <input type="button" class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','reject','DD','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>','<?php echo $project_id; ?>','<?php echo $subproj_id; ?>','<?php echo $dept_id ?>','<?php echo $created_by ?>','<?php echo $orgn_id ?>','<?php echo $group_id ?>')" value="SUBMIT">
                                  </div>
                                  </form>
                               </div>
                            </div>
                            <div class="tab-pane fade" id="hold-pills">
                               <div class="row">
                                  <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                     <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                        <div class="form-group">
                                           <div class="col-lg-3">
                                              <label>Hold Days</label>
                                              <input type="number" class="form-control" name="hold_days"
                                                 id="hold_days">
                                              <div class="error-message" id="hold_days_error"
                                                 style="color: red; display: none;">Please enter a valid number
                                                 of days.
                                              </div>
                                           </div>
                                           <div class="col-lg-6">
                                              <label for="cancel_rf">
                                                 <h5 class="fw-bolder m-0">Hold Reason</h5>
                                              </label>
                                              <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                              <strong style="color:red;font-size: 10px;" id="holdemessage"></strong>
                                              <!-- </div> -->
                                           </div>
                                        </div>
                                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                           <input type="button" class="btn btn-warning mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','hold','DD','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>','<?php echo $project_id; ?>','<?php echo $subproj_id; ?>','<?php echo $dept_id ?>','<?php echo $created_by ?>','<?php echo $orgn_id ?>','<?php echo $group_id ?>')" value="SUBMIT">
                                        </div>
                                     </form>
                                  </div>
                               </div>
                            </div>
                         </div>
                         <!-- /.panel-body -->
                      </div>
                   </div>
                   <?php } else if ($status_ap == '4' && in_array($sessionid, $empdtls)  && $hold_byid == $sessionid) { ?>
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel panel-default">
                      <div class="panel-heading clearfix p-1 bg-dark">
                         <div class="pull-left">
                            <div class="nav nav-pills">
                               <a class="btn btn-success" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false" name="release" id="<?= $id; ?>">Release</a>
                               <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                            </div>
                         </div>
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body p-1">
                         <div class="tab-content p-0">
                            <div class="tab-pane fade active in" id="release-pills">
                               <div class="row" id="approveform">
                                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                     <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                        <div class="form-group">
                                           <label for="cancel_rf">
                                              <h5 class="fw-bolder m-0">Release Reason</h5>
                                           </label>
                                           <textarea class="form-control" name="message" id="releasemessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                           <strong style="color:red;font-size: 10px;" id="releaseemessage"></strong>
                                        </div>
                                  </div>
                                  <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                  <input type="button" class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','release','DD','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>','<?php echo $project_id; ?>','<?php echo $subproj_id; ?>','<?php echo $dept_id ?>','<?php echo $created_by ?>','<?php echo $orgn_id ?>','<?php echo $group_id ?>')" value="SUBMIT">
                                  </div>
                                  </form>
                               </div>
                            </div>
                            <div class="tab-pane fade" id="reject-pills">
                               <div class="row">
                                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                     <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                        <div class="form-group">
                                           <label for="cancel_rf">
                                              <h5 class="fw-bolder m-0">Reject Reason</h5>
                                           </label>
                                           <textarea class="form-control" name="msg" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                           <strong style="color:red;font-size: 10px;" id="cancelemessage"></strong>
                                        </div>
                                  </div>
                                  <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                  <input type="button" class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','reject','DD','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>','<?php echo $project_id; ?>','<?php echo $subproj_id; ?>','<?php echo $dept_id ?>','<?php echo $created_by ?>','<?php echo $orgn_id ?>','<?php echo $group_id ?>')" value="SUBMIT">
                                  </div>
                                  </form>
                               </div>
                            </div>
                        </div>
                        <?php } ?>
                        <input type="hidden" name="" id="apprvid" value="<?php echo $sessionid; ?>">
                        <!--<input type="hidden" name="" id="payment_req_id" value="<?php echo $fthpr->payid; ?>">-->
                        <input type="hidden" name="" id="payment_req_id" value="<?php echo $_GET['id']; ?>">
                        <?php
                        $sql1 = mysqli_query($con, "SELECT `first_approver`,`sec_approver`,`third_approver`,`repayment_apprv` FROM`fin_payment_reqst_aprv` WHERE id='1'");

                        $fetchqapprv1 = mysqli_fetch_object($sql1);
                        $fetchqapprv1->first_approver;
                        $first = explode(",", $fetchqapprv1->first_approver);
                        $fetchqapprv1->sec_approver;
                        $second = explode(",", $fetchqapprv1->sec_approver);
                        $fetchqapprv1->third_approver;
                        $third = explode(",", $fetchqapprv1->third_approver);
                        $show = "0";

                        if (in_array($sessionid, $first) && $fthpr->bank_payment_sts == "0" && $fthpr->payment_status == "0" && $fthpr->payreq_status == '1') {
                            $show = '1';
                            $frstappvid = $sessionid;
                            $apprvstg = "2";
                            $rejstg = "4";
                        }
                        if (in_array($sessionid, $second) && $fthpr->bank_payment_sts == "2" && $fthpr->bank_payment_sts != "3" && $fthpr->payreq_status == '1') {
                            $show = '1';
                            $secondappvid = $sessionid;
                            $apprvstg = "3";
                            $rejstg = "5";
                        }
                        if (in_array($sessionid, $third) && $fthpr->bank_payment_sts == "3" && $fthpr->payreq_status == '1') {
                            $show = '1';
                            $secondappvid = $sessionid;
                            $apprvstg = "1";
                            $rejstg = "6";
                        }
                        ?>
                        <?php
                        include '../banking_payment_approval_trail.php';
                        if ($show == "1") {

                        ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="panel-heading bg-dark">
                                    <h5 class="fw-bolder m-0">Banking Review Section</h5>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-12">
                                            <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                        </div>
                                        <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">

                                            <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;"></div>
                                            <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;">
                                                <div>
                                                    <button type="button" class="btn btn-success mr-2 approvalbtn" data-toggle="modal" data-target="#apprvbtn"> Approve</button>
                                                    <button class="btn btn-danger mr-2 approvalbtn" data-toggle="modal" data-target="#rejbtn">Reject</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal" id="apprvbtn">
                                    <div class="modal-dialog modal-lg" style="width: 600px;">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <form name="form" id="newModalForm" method="POST" class="forms-sample" action="" enctype="multipart/form-data">
                                                    <div class="form-row">
                                                        <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="pymnt_dt">Bank Account</label>
                                                                <?php if (in_array($sessionid, $first) && $fthpr->bank_payment_sts == "0") { ?>
                                                                    <select class="form-control select2" name="bankacc_id" id="bankacc_id">
                                                                        <option value="">--- Select Bank ---</option>
                                                                        <?php
                                                                        /* 25 june 2024 = $banksnqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `orgid`='$bankorg' AND `status`='1'");*/
                                                                        $banksnqr = mysqli_query($con, "SELECT x.id,x.nickname,x.`orgname`,x.accnum,x.bnkname as alias,y.bankname FROM fin_bank x INNER JOIN fin_bankname y ON x.nickname=y.id WHERE x.`orgname`='" . $fthpr->organisation_id . "' AND x.`status`='1'");

                                                                        while ($fthbanksn = mysqli_fetch_object($banksnqr)) {
                                                                            echo "<option value='" . $fthbanksn->id . "'>" . $fthbanksn->bankname . ' / ' . $fthbanksn->accnum . "</option>";
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                <?php } else {
                                                                    $pay_req_id = $_GET['id'];
                                                                    
                                                                    $msgqr1 = mysqli_query($con, "SELECT x.`id`,x.`payreq_id`,x.`bank_id`,y.`accnum`,z.bankname FROM `fin_all_payment_finapprv` x, `fin_bank` y , `fin_bankname` z WHERE x.`bank_id`=y.`id` AND z.id = y.nickname AND x.`payreq_id`='$pay_req_id'");
                                                                    $getbank = mysqli_fetch_object($msgqr1);
                                                                ?>
                                                                    <?php
                                                                    if ($getbank->accnum == "") {
                                                                        $bnk = "NA";
                                                                    } else {
                                                                        $bnk = $getbank->accnum;
                                                                        $bnk_nm = $getbank->bankname;
                                                                    }
                                                                    if ($getbank->bank_id == "") {
                                                                        $bnkid = "0";
                                                                    } else {
                                                                        $bnkid = $getbank->bank_id;
                                                                    }
                                                                    ?>
                                                                    <input type="hidden" name="bankacc_id" id="bankacc_id" value="<?php echo $bnkid; ?>">
                                                                    <input type="" readonly class="form-control" value="<?php echo $bnk_nm; echo " / " ;echo $bnk; ?>">
                                                                <?php } ?>
                                                                <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="pymnt_dt">Approve Message</label>
                                                                <textarea name="apprvmesg" id="apprvmesg" class="form-control"></textarea>
                                                                <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class=" table-responsive">
                                                    </div>
                                                    <div class="modal-footer">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                            <input type="hidden" id="reqtype" value="1">
                                                            <input type="hidden" name="" id="appstg" value="<?php echo $apprvstg; ?>">
                                                            <button type="button" onclick="updtsts(1)" class="btn btn-danger submitBtn">Approve</button>
                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal" id="rejbtn">
                                    <div class="modal-dialog modal-lg" style="width: 600px;">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <form name="form" id="newModalForm" method="POST" class="forms-sample" action="" enctype="multipart/form-data">
                                                    <div class="form-row">
                                                        <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="pymnt_dt">Reject Message</label>
                                                                <input type="hidden" id="reqtype" value="1">
                                                                <textarea name="rejmesg" id="rejmesg" class="form-control"></textarea>
                                                                <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                                                                </div>
                                                                <input type="hidden" name="" id="rejappstg" value="<?php echo $rejstg; ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class=" table-responsive">
                                                    </div>
                                                    <div class="modal-footer">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                            <button type="button" onclick="updtsts(2)" class="btn btn-danger submitBtn">Reject</button>
                                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        <?php
                        if (($fthpr->bank_payment_sts == "4" || $fthpr->bank_payment_sts == "5" || $fthpr->bank_payment_sts == "6")  && $fetchqapprv1->repayment_apprv == $sessionid) {
                            include '../banking_payment_approval_trail.php';
                        ?>
                        <div class="col-lg-12">
                            <legend>
                                <center>
                                    <h5 style="font-weight: bolder; color: #bf5306;">Repayment Review Section</h5>
                                </center>
                            </legend>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="col-lg-12">
                                        <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                    </div>
                                    <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">

                                        <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;"></div>
                                        <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;">
                                            <div>
                                                <button type="button" onclick="Repayment()" class="btn btn-success mr-2 approvalbtn" data-toggle="modal" data-target="#repapprvbtn"> Approve</button>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal" id="repapprvbtn">
                                <div class="modal-dialog modal-lg" style="width: 600px;">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <form name="form" id="newModalForm" method="POST" class="forms-sample" action="" enctype="multipart/form-data">
                                                <div class="form-row">
                                                    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="pymnt_dt">Repayment Approve Message</label>
                                                            <input type="hidden" id="reqtype" value="1">
                                                            <textarea name="rep_apprvmesg" id="rep_apprvmesg" class="form-control"></textarea>
                                                            <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                                                            </div>
                                                            <input type="hidden" name="" id="rep_appstg" value="0">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class=" table-responsive">
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <button type="button" onclick="updtsts(3)" class="btn btn-danger" data-dismiss="modal">Approve</button>
                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    <!-- Banking Approval end -->
                    </div>
                </div>
            </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script type="text/javascript">
 $(document).ready(function(){
   ezoom.onInit($('#imgDiv img'), {
      hideControlBtn: false,
      onClose: function (result) {
         console.log(result);
      },
      onRotate: function (result) {
         console.log(result);
      },
   });

});

 $(document).ready(function() {
        startclock();
        $("#holdreason").hide();
 });

 function actionfunction(menuid,action, requestfor, rowid, payrequestid, status, stageno, request_amount = '', project_id = '', subproj_id = '', dept_id = '', reqby_id = '', orgn_id = '',group_id = '') {
      let message = '';
      let holdDays = '';
      let errorMessageElement = '';
      
      switch (action) {
          case 'approved':
              message = $('#message').val();
              errorMessageElement = '#emessage';
              break;
          case 'recheck':
              message = $('#recheckmessage').val();
              errorMessageElement = '#recheckemessage';
              break;
          case 'reject':
              message = $('#cancelmessage').val();
              errorMessageElement = '#cancelemessage';
              break;
           case 'release':
              message = $('#releasemessage').val();
              errorMessageElement = '#releaseemessage';
              break;
          case 'hold':
              message = $('#holdmessage').val();
              holdDays = $('#hold_days').val();
              errorMessageElement = '#holdemessage';
              
              if (holdDays.trim() === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
                  $('#hold_days').css('border', '2px solid #ec1313');
                  $('#hold_days_error').text('Please enter a valid number of days.').show().delay(4000).fadeOut();
                  $('#hold_days').focus();
                  return false;
              }
              break;
      }
      
      if (message.trim() === '') {
          $(errorMessageElement).html('! Kindly provide your desired instructions or message').show().delay(4000).fadeOut();
          $(`${errorMessageElement.replace('message', '')}`).css('border', '1px solid #ec1313').focus();
          return false;
      }
         var $textmessage, $actionmessage;

         if (action == 'approved') {
             $textmessage = 'Successfully Approved !';
             $actionmessage = "Do you want to approve the Payment Request!";
         } else if (action == 'hold') {
             $textmessage = 'Successfully Hold !';
             $actionmessage = "Do you want to hold the Payment Request!";
         } else if (action == 'reject') {
             $textmessage = 'Successfully Rejected !';
             $actionmessage = "Do you want to reject the Payment Request!";
         } else if (action == 'release') {
             $textmessage = 'Successfully Released !';
             $actionmessage = "Do you want to release the Payment Request!";
         } else if (action == 'recheck') {
             $textmessage = 'Successfully Rechecked !';
             $actionmessage = "Do you want to recheck the Payment Request!";
         }

         //var redireurl = (gettypes == 'pendings') ? '../approvals/pendingapprovals.php' : redirecturl;
         var confirmation = confirm($actionmessage);
         if (confirmation == true) {
             //$(".approvalbtn").attr('disabled', 'disabled'); // Disable the button immediately
             $.ajax({
                 url: "<?php echo SITE_URL; ?>/basic/finance/payment/otherPayment/otherpayreq_function.php",
                 data: {
                     'reqaprvlmsg': message,
                     'menuid': menuid,
                     'action': action,
                     'requestfor': requestfor,
                     'rowid': rowid,
                     'payrequestid': payrequestid,
                     'status': status,
                     'stageno': stageno,
                     'request_amount': request_amount,
                     'holdDays':holdDays,
                     'orgn_id': orgn_id,
                     'reqby_id': reqby_id,
                     'dept_id': dept_id,
                     'subproj_id': subproj_id,
                     'project_id': project_id,
                     'group_id' : group_id
                 },
                 type: 'POST',
                 success: function(data) {
                     if (data == 1) {
                         swal({
                             title: 'Payment Request!',
                             text: $textmessage,
                             type: 'success',
                             confirmButtonText: 'Ok'
                         }, function() { 
                             <?php if($types == 'listing'){?>
                                     window.location.href = "<?php echo SITE_URL; ?>/basic/finance/payment/mngpayrequest.php";
                                 <?php }else if($types == 'mylisting'){ ?> 
                                     window.location.href = "<?php echo SITE_URL; ?>/basic/finance/payment/mngmypayreq.php";
                                 <?php }else if($types == 'pendings'){ ?>
                                     window.location.href = "<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php";
                             <?php }else if($types == 'holds'){ ?>
                                     window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                             <?php }else{ ?>
                                     window.location.reload();
                             <?php } ?>
                         });
                     } else if (data == 0) {
                         swal("Error", "There was an issue. Please try again.", "error");
                          window.location.reload();
                     }
                 },
                 error: function() {
                     swal("Error", "There was an issue with your request. Please try again.", "error");
                 }
             });
         } else {
             $(".approvalbtn").removeAttr('disabled'); // Re-enable button if the action is canceled
             return false;
         }
     //}
 }

 function updtsts(val) {
        if (val == "1") {
            var apprvmesg = $('#apprvmesg').val();
            var apprvstg = $('#appstg').val();
        }
        if (val == "2") {
            var apprvmesg = $('#rejmesg').val();
            var apprvstg = $('#rejappstg').val();
        }
        if (val == "3") {
            var apprvmesg = $('#rep_apprvmesg').val();
            var apprvstg = "0";
        }

        if (val == "1" && apprvmesg == "") {
            alert('Message can not be empty.');
            $('#apprvmesg').focus();
        } else if (val == "2" && apprvmesg == "") {
            alert('Message can not be empty.');
            $('#rejmesg').focus();
        } else if (val == "3" && apprvmesg == "") {
            alert('Message can not be empty.');
            $('#rep_apprvmesg').focus();
        } else {
            var stsval = val;
            var apprvr = $('#apprvid').val();
            var reqid = $('#payment_req_id').val();
            var bankid = $('#bankacc_id').val();
            var req_type = "1";
            var redireurl = 'payment/finalrequest.php';
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/update_status.php",
                method: "POST",
                data: {
                    stsval: stsval,
                    apprvmesg: apprvmesg,
                    reqid: reqid,
                    apprvr: apprvr,
                    bankid: bankid,
                    apprvstg: apprvstg,
                    req_type: req_type,
                },
                success: function(data) {
                    alert("Success");
                    window.location.href = "<?php echo SITE_URL; ?>/basic/finance/" + redireurl;
                }
            })
        }
    }

//for excel and pdf download
function downloadexcel() {
    var view_id = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";
    if (view_id) {
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/payment/ddPayment/dd_view_excel.php?view_id=" + view_id );
    } else {
        alert("No view ID specified.");
    }
}
function downloadpdf() {
    var view_id = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";
    if (view_id) {
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/payment/ddPayment/dd_view_pdf.php?view_id=" + view_id );
    } else {
        alert("No view ID specified.");
    }
}
</script>


