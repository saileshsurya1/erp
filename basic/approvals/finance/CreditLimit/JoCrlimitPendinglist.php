<?php
require_once('../../../auth.php');
require_once('../../../authadmin.php');
require_once('../../../config.php');
require_once('../../../finance/dbFun.php');
include('../../../approvalmatrixfunction.php');
include('../../../workflownotif.php');
$db = new Dbfun($con);
$sessionid = $_SESSION['ERP_SESS_ID'];
$edt = date('Y-m-d');

?>
<script>
    $(document).ready(function() {
        $('#sre_id').DataTable({
            "pagingType": "simple_numbers"
        });
    });
</script>
<section class="top-sec" id="pageContent">
    <div class="panel-heading p-3" style="background-color: #6eaef2eb;color:black">
        <label class="">My Pendings</label>
    </div>

    <div class="panel-body p-1">
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover w-100" id='sre_id'>
                <thead style="background-color: antiquewhite;">
                    <tr>
                        <th class="text-center" id="id">Sl.no</th>
                        <th class="text-center" id="vanme">Vendor Name</th>
                        <th class="text-center" id="jono">JO No</th>
                        <th class="text-center" id="jov">Job Order Value</th>
                        <th class="text-center" id="cper">Credit %</th>
                        <th class="text-center" id="camount">Credit Amount</th>
                        <th class="text-center" id="crby">Created By</th>
                        <th class="text-center" id="cron">Created On</th>
                        <th class="text-center" id="expdt">CR. Limit Expiry Date</th>
                        <th class="text-center" id="sts">Status</th>
                        <th class="text-center" id="stg">Status Details</th>
                        <th class="text-center">Operations</th>
                    </tr>
                </thead>
                <?php
                // $url = "finance/CreditLimit/vw_credit_limit_req_overall.php";
                $url = "finance/CreditLimit/vw_credit_limit_req.php";
                $menuid = getMenuById($con, $url);
                $result1 = mysqli_query($con, "SELECT x.*,y.vendor_name,z.fullname FROM `prj_credit_lmt_vndr` x LEFT JOIN `prj_vendor` y ON(x.vndr_id = y.id) LEFT JOIN mstr_emp z ON (x.created_by = z.id) WHERE  x.`credit_type`='Joborder' AND x.`status`  IN (0,2) ");
                $i = '';
                $i = 1;
                while ($fetch = mysqli_fetch_object($result1)) {
                    $created_by = $fetch->created_by;
                    $status = $fetch->status;
                    $stageNo = $fetch->stage;

                    $deptid = getdeptid($con, $created_by);
                    $table = "prj_credit_lmt_vndr_approve";
                    $fieldname = "prjm_id";
                    $getfield = "sts_remark";
                    $refid = $id;
                    $refcolmn = "status";
                    $approver_ary = [];
                    $employeeid = getapprover($con, $menuid, $stageNo, $status, '', '', $deptid, '', $created_by);
                    $approver_ary[] = $employeeid;
                    $approver_values = explode(',', $approver_ary[0]);


                    if (in_array($sessionid, $approver_values)) {


                        if ($status == 0) {
                            $data = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, '', $created_by);
                            if ($data == '') {
                                $data = 'Not Available';
                            }
                            $stname = "Raised";
                            $ststyle = "penstyles";
                        } else if ($status == 2) {
                            $data = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, '', $created_by);
                            if ($data == '') {
                                $data = 'Not Available';
                            }
                            $stname = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                            if ($stname == 'Not Available') {
                                $stname = "Passed-1";
                            }
                            $ststyle = "initialstyle";
                        } else if ($status == 4) {
                            $data = statuswithother($con, 'prj_credit_lmt_vndr_approve', 'prjm_id', $id, $status, 'approve_by ');
                            if ($data == '') {
                                $data = 'Not Available';
                            }
                            $stname = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                            if ($stname == 'Not Available') {
                                $stname = "HOLD";
                            }
                            $ststyle = "initialstyle";
                        } ?>

                        <tr>
                            <td class="text-center"><?php echo $i; ?></td>
                            <td><?php echo $fetch->vendor_name; ?></td>
                            <td class="text-center"><?php echo $fetch->jo_no; ?></td>
                            <td class="text-right"> &#8377 <?php echo $fetch->job_value; ?></td>
                            <td class="text-center"><?php echo $fetch->vendor_credit_prcnt; ?> &#37</td>
                            <td class="text-right"> &#8377 <?php echo $fetch->gst_amount; ?></td>
                            <td class="text-center"><?php echo $fetch->fullname; ?></td>
                            <td class="text-center"><?php echo $fetch->created_on; ?></td>
                            <td class="text-center"><?php echo $fetch->todt_Expdt; ?></td>
                            <td style="text-align:center"><span class="<?php echo $ststyle; ?>"><b><?php echo $stname; ?> </b></span></td>
                            <td class="text-center"><?php echo $data; ?> </td>
                            <td style="text-align:center"><a href="../finance/CreditLimit/vw_limit_req.php?id=<?php echo $fetch->id; ?>&type=Joborder" style="text-decoration:none;" class="btn btn-success btn-xs mb-0 mr-1"><i class="fa-solid fa-eye"></i>View</a><?php echo $edit_html; ?> </td>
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
</section>