<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: PENDING APPROAL OF supplier invoice
# About Page: This page is used by approval person for viewing List of Pending supplier invoice processing.
# Creation By: Sreedhar Panigrahi
# Creation Date: 2023-10-28
# Modification Date: 
# Linked Page(s): approval_types.php
# Database Tables: 
//======================================================================================
require_once('../../auth.php');
require_once('../../authadmin.php');
require_once('../../config.php');
require_once('../../finance/dbFun.php');
include('../../approvalmatrixfunction.php');
include('../../workflownotif.php');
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
                                    <th id="qid">#</th>
                                    <th id="supplier" class="text-center">Supplier</th>
                                    <th id="rNumber" class="text-center pi ">Invoice No</th>
                                    <th id="rDate" class="text-center invoicenum ">Invoice Date</th>
                                    <th id="org" class="text-center piinvoicedate ">Organisation</th>
                                    <th id="Disptch" class="text-center status ">Dispatch Date</th>
                                    <th id="status" class="text-center operations ">Status</th>
                                    <th id="dStatus" class="text-center viewp ">Status Details</th>
                                    <th id="oper">Operations</th>
                              </tr>
                        </thead>
                        <?php
                        $url = "finance/supplierAll/mngsplrinvproc.php";
                        $menuid = getMenuById($con, $url);
                        $result1 = mysqli_query($con, "SELECT x.*, b.organisation,z.supplier_name FROM fin_inv_proc_supplier x LEFT JOIN prj_organisation b ON (x.org_id=b.id ) LEFT JOIN prj_supplier z ON (x.suplr_id = z.id) WHERE (x.apv_status=0 OR x.apv_status=2) ORDER BY `x`.`id` DESC");
                        $i = '';

                        while ($fet = mysqli_fetch_object($result1)) {
                              $ide = $fet->id;
                              $mrnid = $fet->mrnid;
                              $suplr_id = $fet->suplr_id;
                              $challan_no = $fet->challan_no;
                              $challan_dt = $fet->challan_dt;
                              $dispatch_dt = $fet->dispatch_dt;
                              $descp_commer_dt = $fet->descp_commer_dt;
                              $descp_finance_dt = $fet->descp_finance_dt;
                              $status = $fet->status;
                              $organisation = $fet->organisation;

                              $stmsg = "<strong style='color:orange;'>Raised </strong>";
                              $stat = $fet->apv_status;
                              $stage_no = $fet->curent_aprvl_stage;
                              $created_by = $fet->created_by;
                              $squery = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = $created_by");
                              $sres = mysqli_fetch_assoc($squery);
                              $creatorname = $sres['fullname'];
                              $supplier_name = $fet->supplier_name;
                              $cust_status = $stat;


                              $deptid = getdeptid($con, $created_by);
                              $employeeid = getapprover($con, $menuid, $stage_no, $cust_status, '', '', $deptid, '', $created_by);

                              if ($sessionid == $employeeid) {
                                    $i++;
                                    echo '<tr>';
                                    echo '<td>' . $i . '</td>';
                                    echo '<td>' . ucwords(strtolower($supplier_name)) . '</td>';
                                    echo '<td>' . $challan_no . '</td>';
                                    echo '<td style="text-align:center">' . date('d-m-Y', strtotime($challan_dt)) . '</td>';
                                    echo '<td>' . ucwords(strtolower($organisation)) . '</td>';
                                    echo '<td style="text-align:center">' . date('d-m-Y', strtotime($dispatch_dt)) . '</td>';
                                    echo '<td style="text-align: center;">';
                                    $table = "fin_inv_proc_supplier_history";
                                    $fieldname = "fin_inv_sup_id";
                                    $refid = $ide;
                                    $refcolmn = "act_status";

                                    if ($stat == 0) {
                                          $status = 'Request Raised';
                                          $color = 'color:#b77b08';
                                    } else if ($stat == 2) {
                                          $color = 'color:darkblue';
                                    } else if ($stat == 1) {
                                          $color = 'color:green';
                                    } else if ($stat == 4) {
                                          $color = 'color:#fb506e';
                                    } else {
                                          $color = 'color:darkred';
                                    }
                                    if ($stat != 0) {
                                          $getfield = "remarks";
                                          $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                          if ($status === 'Not Available') $status = 'Final Approved';
                                          echo '<span style="' . $color . '"><b>' . $status . '</b></span>';
                                    } else {
                                          echo '<span style="' . $color . '"><b>' . $status . '</b></span>';
                                    }
                                    echo '</td>';
                                    echo '<td style="text-align:center">';
                                   
                                    

                                    if ($stat == 0 || $stat == 2) {
                                          $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', '');
                                          if ($stat == 0) $color = 'color:#b77b08';
                                          else $color = 'color:darkblue';
                                    } else if ($stat == 1) {
                                          $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');

                                          $color = 'color:Green';
                                    } else if ($stat == 4) {
                                          $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
                                          $color = 'color:#fb506e';
                                    } else {
                                          $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
                                          $color = 'color:darkred';
                                    }

                                    echo '<span style="color:black"><b>Request Raised by ' . $creatorname . '</b></span><br>';
                                    echo '<span style="' . $color . '"><b>' . $data . '</b></span>';
                                    echo '</td>';
                                    echo '<td align="center">';
                                    echo '<a href="../finance/supplierAll/supenvedt_fin.php?id=' . $ide . '" class="text-decoration-none">';
                                    echo '<button type="button" class="btn btn-success btn-xs mb-1"> Action </button>';
                                    echo '</a>';
                                    echo '</td>';
                                    echo '</tr>';
                                   
                              }
                        }
                        ?>
                        </tbody>
                  </table>
            </div>
      </div>
</section>