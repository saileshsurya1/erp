<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: PENDING APPROAL OF JOB order credit limit
# About Page: This page is used by approval person for viewing List of Pending supplier invoice processing.
# Creation By: Sreedhar Panigrahi
# Creation Date: 2024-02-25
# Modification Date: 
# Linked Page(s): approval_types.php
# Database Tables: 
//======================================================================================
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
                                    <th class="text-center">Sl.no</th>
                                    <th class="text-center">Vendor Name</th>
                                    <th class="text-right">Credit Amount</th>
                                    <th class="text-center">Start Date</th>
                                    <th class="text-center">Expiry Date</th>
                                    <th class="text-center">Created By</th>
                                    <th class="text-center">Created On</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Operations</th>
                              </tr>
                        </thead>
                        <?php
                        // $url = "finance/CreditLimit/vw_credit_limit_req_overall.php";
                        $fapproverid =  82;
                        $finalappverid = 1;
                        if($sessionid == $finalappverid){
                          $status = '2';
                        } else if ($sessionid == '82'){
                          $status ='0';
                        }
                        $result1 = mysqli_query($con, "SELECT x.*,y.vendor_name,z.fullname FROM `prj_credit_lmt_vndr` x LEFT JOIN `prj_vendor` y ON(x.vndr_id = y.id) LEFT JOIN mstr_emp z ON (x.created_by = z.id) WHERE  x.`credit_type`='Overalllimt' AND x.`status` = '$status' ");
                  
                        $cnt = 1;
                        while ($fetchp = mysqli_fetch_object($result1)) {
                        ?>
                              <tr>
                                    <td style="text-align:center;"><?php echo $cnt; ?></td>
                                    <td style="text-align:center;"><?php echo $fetchp->vendor_name; ?></td>
                                    <td style="text-align:center;"><?php echo $fetchp->vendor_amount; ?></td>
                                    <td style="text-align:center;"><?php echo $fetchp->fromdt; ?></td>
                                    <td style="text-align:center;"><?php echo $fetchp->todt_Expdt; ?></td>
                                    <td style="text-align:center;">
                                          <?php
                                          $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='" . $fetchp->created_by . "' ");
                                          $fetch_dpr_by = mysqli_fetch_object($dpr_by);
                                          echo $fetch_dpr_by->fullname;
                                          ?>
                                    </td>
                                    <td style="text-align:center;"><?php echo $fetchp->created_on; ?></td>
                                    <td style="text-align:center;">
                                          <?php
                                          if ($fetchp->status == '0') {
                                                echo "<b style='color:orange;'>Pending Form Sumit kumar</b>";
                                          } else if ($fetchp->status == '2') {
                                                echo "<b style='color:orange;'>Pending Form Kamlesh K Singh</b>";
                                          } else if ($fetchp->status == '1') {
                                                echo "<b style='color:green;'>Approved By Kamlesh K Singh</b>";
                                          } else if ($fetchp->status == '3' && $fetchp->stage == '1') {
                                                echo "<b style='color:red;'>Rejected By Sumit Kumar</b>";
                                          } else if ($fetchp->status == '3' && $fetchp->stage == '2') {
                                                echo "<b style='color:red;'>Rejected By Kamlesh K Singh</b>";
                                          }
                                          ?>
                                    </td>
                                    <td nowrap style="text-align:center;">
                                          <a href="../finance/CreditLimit/vw_limit_req_OLD.php?id=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                                    </td>
                              </tr>

                        <?php
                              $cnt++;
                        }
                        ?>
                        </tbody>
                  </table>
            </div>
      </div>
</section>