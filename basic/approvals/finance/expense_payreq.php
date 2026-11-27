<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>
<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#mypend').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>
<?php 
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $sql1=mysqli_query($con,"SELECT `first_approver`,`sec_approver`,`third_approver`,`repayment_apprv` FROM`fin_payment_reqst_aprv` WHERE id='1'");
    $fetchqapprv1=mysqli_fetch_object($sql1);
    $fetchqapprv1->first_approver;
    $first = explode(",", $fetchqapprv1->first_approver);

    $fetchqapprv1->sec_approver;
    $second = explode(",", $fetchqapprv1->sec_approver);

    $fetchqapprv1->third_approver;
    $third = explode(",", $fetchqapprv1->third_approver);

    $fetchqapprv1->third_approver;
    $repay = explode(",", $fetchqapprv1->repayment_apprv);

    if (in_array($sessionid, $first)) {
        $frstappvid = $sessionid;
    }
    if (in_array($sessionid, $second)) {
        $secondappvid = $sessionid;
    }
    if (in_array($sessionid, $third)) {
        $thirdappvid = $sessionid;
    }
    if (in_array($sessionid, $repay)) {
        $repayappvid = $sessionid;
    }
    if($sessionid == $frstappvid){
      $pendcntresult1 = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `exp_payment_request` x JOIN `exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='3' AND ap.`aprvr_id`='43' AND ap.created_on >='2023-01-01' AND x.bank_payment_sts ='0'";

        $statement = mysqli_query($con, $pendcntresult1);
        $total_pend_data = mysqli_num_rows($statement);
    }
    if($sessionid == $secondappvid){
      $pendcntresult1 = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `exp_payment_request` x JOIN `exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='3' AND ap.`aprvr_id`='43' AND ap.created_on >='2023-01-01' AND x.bank_payment_sts ='2'";
      $statement = mysqli_query($con, $pendcntresult1);
      $total_pend_data = mysqli_num_rows($statement);
    }
    if($sessionid == $thirdappvid){
      $pendcntresult1 = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `exp_payment_request` x JOIN `exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='3' AND ap.`aprvr_id`='43' AND ap.created_on >='2023-01-01' AND x.bank_payment_sts ='3'";
      $statement = mysqli_query($con, $pendcntresult1);
      $total_pend_data = mysqli_num_rows($statement);
    }
    if($sessionid == $repayappvid){
      $pendcntresult1 = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `exp_payment_request` x JOIN `exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='3' AND ap.`aprvr_id`='43' AND ap.created_on >='2023-01-01' AND (x.bank_payment_sts ='4' OR x.bank_payment_sts ='5' OR x.bank_payment_sts ='6')";
      $statement = mysqli_query($con, $pendcntresult1);
      $total_pend_data = mysqli_num_rows($statement);
    }
?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo $total_pend_data; ?>)</a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">
              <div class="tab-pane fade active in" id="tab-primary-2">
                <div class="table-responsive">
                  <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                      <tr style="background-color:#ADD8E6;">
                        <th>#</th>
                        <th id="Request" class="text-center">Request For</th>
                        <th id="rNumber" class="text-center pi ">Request Number</th>
                        <th id="rDate" class="invoicenum ">Request Date</th>
                        <th id="rAmount" class="text-center piinvoicedate ">Request Amount</th>
                        <th id="rBy" class="text-center status ">Request By</th>
                        <th id="Creditor" class="text-center platform ">Creditor Name</th>
                        <th id="Project" class="text-center engineversion ">Project Name</th>
                        <th id="Project" class="text-center engineversion ">Approve Date</th>
                        <th id="dStatus" class="text-center viewp ">Status Details</th>
                        <th>Operations</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php 
                      $i=1;
                      while($fetch=mysqli_fetch_object($statement))
                      {
                        $requestno=$fetch->req_no;
                        $sqlqwerty=mysqli_query($con,"SELECT x.fullname from `mstr_emp` x ,`exp_payment_request` y where x.id=y.req_by and y.req_no='$requestno' and x.status='1'");
                        $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $aapsql1=mysqli_query($con,"SELECT `first_approver`,`sec_approver` FROM`fin_payment_reqst_aprv` WHERE id='1'");
                        $appfetchqapprv1=mysqli_fetch_object($aapsql1);
                       if ($fetch->bank_payment_sts=="0") {
                          $apprvchk = mysqli_query($con,"SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->first_approver)");
                           $apprvdata=mysqli_fetch_object($apprvchk);
                           $apprversts = "Pending With ".$apprvdata->frstemp;
                       }
                       if ($fetch->bank_payment_sts=="2") {
                         $apprvchk = mysqli_query($con,"SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->sec_approver)");
                          $apprvdata=mysqli_fetch_object($apprvchk);
                          $apprversts = "Pending With ".$apprvdata->frstemp;
                       }if ($fetch->bank_payment_sts=="1") {
                             $apprversts = "approved";
                       }
                        $datefomat = getdateformat($con); //D-M-Y
                      ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->fullname; ?></td>
                        <td><?php echo $fetch->req_no; ?></td>
                        <td><?php echo date($datefomat, strtotime($fetch->created_on)); ?></td>
                        <td><?php echo $fetch->total_amount; ?></td>
                        <td><?php echo $fetch->cr_full; ?></td>
                        <td><?php echo "NA" ?></td>
                        <td><?php echo $fetch->pname; ?></td>
                        <td><?php echo date($datefomat, strtotime($fetch->apprvdt)); ?></td>
                        <td><?php echo $apprversts; ?></td>
                        <td>
                          <a href="../expense/panel/viewpayreq.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                        </td>
                      </tr>
                      <?php $i++; } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- uy -->
        <!-- /.table-responsive -->
      </div>
      <!-- panel body ends-->
    </div>
  </div>
</div>
<!-- /row ends here -->