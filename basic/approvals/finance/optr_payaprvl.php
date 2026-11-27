<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php');
include_once('../../approvalmatrixfunction.php'); 
?>
<?php include('../functions.php'); ?>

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
   $url = "finance/payapproval_operator.php";
   $menuid = getMenuById($con, $url);
   $maintable = 'fin_all_pay_request';  // main table
   $histrytable = "fin_payreq_aprvl_msg";
   $status = "payreq_status";
   $stage = "current_aprvl_stage";
   $created_by = "payreq_by_id";
   $pending_counts = gettotal_pendingcount($con,$maintable,$status,$stage,$menuid,'', $created_by, $histrytable,'request_for','Operator');
   if ($pending_counts[0] > 0) {
       $pend_count = $pending_counts[0];
   } else {
       $pend_count = 0;
   }
?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="panel tabbed-panel panel-primary">
                    <div class="panel-heading clearfix">
                        <ul class="nav nav-tabs">
                            <li class="active"><a style="color: #0a0a0a;" data-toggle="tab" aria-expanded="true">My
                                    Pendings(<?php echo $pend_count; ?>)<span class="badge"></a></li>
                        </ul>
                    </div>
                    <div class="table-responsive mt-2">
                        <table class="table table-striped table-bordered table-hover" width="100%" id="mypend">
                            <thead class="bg-dark">
                                <tr style=" background-color:#ADD8E6">
                                    <th class="text-center" id="sl_no">Sl No.</th>
                                    <th id="Organisation" class="text-center">Organisation Name </th>
                                    <th id="Request" class="text-center">Request For</th>
                                    <th id="rNumber" class="text-center pi ">Request Number</th>
                                    <th id="rDate" class="invoicenum ">Request Date</th>
                                    <th id="rAmount" class="text-center piinvoicedate ">Request Amount</th>
                                    <th id="rBy" class="text-center status ">Request By</th>
                                    <th id="Creditor" class="text-center platform ">Creditor Name</th>
                                    <th id="Project" class="text-center engineversion ">Sub Project Name</th>
                                    <th id="Status" class="text-center operations ">Status</th>
                                    <th id="dStatus" class="text-center viewp ">Status Details</th>
                                    <th>Operations</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $result = mysqli_query($con, "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1'  AND (z.`payreq_status` = '0' OR z.`payreq_status` = '2') AND z.request_for = 'Operator'  ORDER BY x.`id` DESC");
                                    $i = 1;
                                    while ($fetch = mysqli_fetch_object($result)) {
                                        $stat = $fetch->payreq_status;
                                        $stage_no = $fetch->current_aprvl_stage;
                                        $dt = $fetch->created_on;
                                        $datefomat = getdateformat($con); //D-M-Y
                                        $dts = date($datefomat, strtotime($dt));

                                        if ($fetch->is_multiple_prnum == 0) {
                                            $pr_num = $fetch->pr_num;
                                      } else {
                                            $prnums = explode('#', $fetch->pr_num);
                                            $pr_num =  $prnums[0] . ' - ' . end($prnums);
                                      }

                                      if ($fetch->currency == '' ||    $fetch->currency == 'INR') {
                                        $currency =  'Rs';
                                        } else if ($fetch->currency == 'USD') {
                                                $currency =  '$';
                                        } else if ($fetch->currency == 'EURO') {
                                                $currency = '€';
                                        } else if ($fetch->currency == 'GBP') {
                                                $currency = '£';
                                        } else if ($fetch->currency == 'CNY') {
                                                $currency = '¥';
                                        }
                                        $cre_to = "Operator";
                                        $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                                        $fthtrns = mysqli_fetch_object($prjqry);
                                        $sub_prjname = $fthtrns->spname;
                                        $orgnm = $fetch->organisation;
                                        if($orgnm = ' ' || $orgnm == 'Null' ){
                                            $org_nm = "Others";
                                        }else{
                                            $org_nm = $fetch->organisation;
                                        }
                                        $url = 'finance/payapproval_operator.php';
                                        $table = "fin_payreq_aprvl_msg";
                                        $fieldname = "allpayreqid";
                                        $refid = $fetch->id;
                                        $refcolmn = "payreq_status";
                                        $empid = $fetch->payreq_by_id;
                                        $deptid = getdeptid($con, $empid);
                                        $approver_array=[];	
                                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                        $approver_array[] = $employeeid;
                                        /* function to get status */
                                        $getfield = "stage_remark";
                                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                        $color = 'color:orange';
                                        /* function to get next approver */
                                        if ($stat == 1) {
                                            $data = statuswithother($con, $table, $fieldname, $refid, $stat, 'stat_msg_by');
                                            $badgeClass = 'badgeapproved';
                                            $bgColor = '#4ee1043d';
                                            $fontColor = '#419f0f';
                                            $color1 = 'primary';
                                      } elseif ($stat == 0 || $stat == 2) {
                                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid,'', $sessionid);
                                            $badgeClass = 'badgepending';
                                            $bgColor = '#fbb10f3d';
                                            $fontColor = '#cf8e09';
                                            $color1 = '#e8a807';
                                      } elseif ($stat == 6) {
                                            $data = statuswithother($con, $table, $fieldname, $refid, $stat, 'stat_msg_by');
                                            $badgeClass = 'badgecancelled';
                                            $bgColor = '#f5c0cd';
                                            $fontColor = '#ed063ed6';
                                            $color1 = 'red';
                                      }
                                      elseif ($stat == 4) {
                                            $data = statuswithother($con, $table, $fieldname, $refid, $stat, 'stat_msg_by');
                                            $badgeClass = 'badgereview';
                                            $bgColor = '#e7e7ff';
                                            $fontColor = '#696cff';
                                            $color1 = 'blue';
                                      }
                                      elseif ($stat == 3) {
                                            $data = statuswithother($con, $table, $fieldname, $refid, $stat, 'stat_msg_by');
                                            $badgeClass = 'badgereview';
                                            $bgColor = '#ffbe93';
                                            $fontColor = '#a74402';
                                            $color1 = '#fc5603';
                                      }
                                        $approver_values = explode(',', $approver_array[0]);
                    
                                        if (in_array($sessionid, $approver_values)) {
                                    ?>

                                <tr>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center"><?php echo $org_nm; ?></td>
                                    <td class="text-center"><?php echo $fetch->payreqfor; ?></td>
                                    <td class="text-center"><?php echo $pr_num; ?></td>
                                    <td class="text-center"><?php echo $dts; ?></td>
                                    <td class="text-center"><?php echo $currency . " " . $fetch->payreq_amt; ?></td>
                                    <td class="text-center"><?php echo $fetch->fullname; ?></td>
                                    <td class="text-center"><?php echo $cre_to; ?></td>
                                    <td class="text-center"><?php echo $sub_prjname; ?></td>
                                    <td class="text-center">
                                        <span class="<?php echo $badgeClass ?>" style="--bg-clr: <?php echo $bgColor;?>;--font-clr-white-rglr: <?php echo $fontColor;?>; --width100;"><b><?php echo $status; ?></b></span>
                                    </td>
                                    <td >
                                        <span style="color:<?php echo $color1;?>"><b><?php echo $data; ?></b></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/viewoptrpayrequest.php?id=<?php echo $fetch->reqid; ?>&type=pending_listing"
                                            style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i
                                                class="fa fa-eye"></i><b>View</b></a>
                                    </td>
                                </tr>
                                <?php
                                        $i++;
                                            }
                                        
                                    } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- /row ends here -->