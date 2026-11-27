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
$maintable = "fin_loan_sanction";
$histrytable = "fin_loan_sanction_history_details";
$status = "finaldd_status";
$stage = "stage_no";
$created_by = "created_by";
$tblid = 'id';
$dtlsrefidcol = "loan_sanc_id";
$dtlsstatuscol = "check_status";
$dtlsapprovercol ="created_by";
$url = "finance/loan_sanction/loansanction.php";
$menuid = getMenuById($con, $url);
$emp_id = $sessionid;
$pending_count = gettotal_pendingcount($con,$maintable,$status,$stage,$menuid,'',$created_by,$histrytable, '','',$histrytable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,'');

if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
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
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo $pcount; ?>)</a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">

              <div class="tab-pane fade active in" id="tab-primary-2">
                <div class="table-responsive">
                  <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                      <tr>
                        <th>SL.NO.</th>
                        <th>ORGANISATION</th>
                        <th>Sanction ID</th>
                        <th>LETTER NO.</th>
                        <th>FINANCIAL INST NAME</th>
                        <th>BRANCH</th>
                        <th>FIN INST TYPE</th>
                        <th>SANC AMT</th>
                        <th>DT OF SANC</th>
                        <th>DT OF EXP</th>
                        <th>CREATED BY</th>
                        <th>CREATED AT</th>
                        <th>STATUS</th>
                        <th>STATUS DETAILS</th>
                        <th>OPERATIONS</th>
                      </tr> 
                    </thead>
                    <tbody>
                      <?php
                      $stats = "(x.`finaldd_status` = '0' OR x.`finaldd_status` = '2')";
                      $result = mysqli_query($con, "SELECT x.*, y.id as orgs_id, y.organisation,m.fullname FROM `fin_loan_sanction` x LEFT JOIN prj_organisation y ON x.org_id = y.id LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE $stats");
                      $i = 1;
                      while ($fetch = mysqli_fetch_object($result)) {
                          $loan_date = $fetch->do_sanc;
                          $loan_datefomat = getdateformat($con); //D-M-Y
                          $do_loan_dt = date($loan_datefomat, strtotime($loan_date));

                          $exp_loan_date = $fetch->do_exp;
                          $exp_loan_datefomat = getdateformat($con); //D-M-Y
                          $exp_loan_dt = date($exp_loan_datefomat, strtotime($exp_loan_date));

                          $rate = number_format($fetch->sanc_amt, 2);
                          $org = $fetch->org_id;
                          if($org != ''){
                                $organ = $fetch->org_id;
                                $org_sql = mysqli_query($con, "select organisation from prj_organisation where id = '$organ'");
                                $fetch_org = mysqli_fetch_object($org_sql);
                                $org_name = $fetch_org->organisation;
                          }else {
                                $org_name = "Organisation Not Available";
                          }

                          if ($fetch->fin_inst_type == 'Bank') {
                                $bnkid = $fetch->bank_nbfc_id;
                                if($bnkid){
                                $bnkqr = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$bnkid'");
                                $fthbnk = mysqli_fetch_object($bnkqr);
                                $inst_nm = $fthbnk->bankname;
                                }else{
                                $inst_nm = "Not Available";
                                }
                          } else {
                                $nbfcid = $fetch->bank_nbfc_id;
                                if($nbfcid){
                                $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid'");
                                $fthnbfc = mysqli_fetch_object($nbfcqr);
                                $inst_nm = $fthnbfc->nbfcname;
                                }else{
                                $inst_nm = "Not Available";
                                }
                          }
                          if($fetch->letter_no){
                                $letter_no = $fetch->letter_no;
                          }else{
                                $letter_no = "Not Available";
                          }

                          if($fetch->branch_name){
                                $br_nm = $fetch->branch_name;
                          }else{
                                $br_nm = "Not Available";
                          }

                          if($fetch->fin_inst_type){
                                $br_type = $fetch->fin_inst_type;
                          }else{
                                $br_type = "Not Available";
                          }
                          $stat = $fetch->finaldd_status;
                          $stage_no = $fetch->stage_no;
                          $dt = $fetch->created_at;
                          $datefomat = getdateformat($con); //D-M-Y
                          $dts = date($datefomat, strtotime($dt));
                          $your_array = explode(" ", $dt);
                          $table = "fin_loan_sanction_history_details";
                          $fieldname = "loan_sanc_id";
                          $refid = $fetch->id;
                          $refcolmn = "check_status";
                          $empid = $fetch->created_by;
                          $deptid = getdeptid($con, $empid);
                          $approver_array = [];
                          $project_id = '';
                          $subproj_id = '';
                          $request_amount = '';
                          $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                          $approver_array[] = $employeeid;
                          $getfield_id ="created_by";
                          $stagenocol = "stage_num";
                          $statuscol = "check_status";
                          $tblid = 'id';
                          /* function to get status */
                          $getfield = "remark";
                          $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                          $color = 'color:green';

                          /* function to get next approver */
                          if ($stat == 1) {
                                $data = statuswithother($con, 'fin_loan_sanction_history_details', 'loan_sanc_id', $fetch->id, $stat, 'created_by');
                                $badgeClass = 'badgeapproved';
                                $bgColor = '#4ee1043d';
                                $fontColor = '#419f0f';
                                $color1 = 'primary';
                            } elseif ($stat == 0 || $stat == 2) {
                                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                                $badgeClass = 'badgepending';
                                $bgColor = '#fbb10f3d';
                                $fontColor = '#cf8e09';
                                $color1 = '#e8a807';
                            } elseif ($stat == 6) {
                                $data = statuswithother($con, 'fin_loan_sanction_history_details', 'loan_sanc_id', $fetch->id, $stat, 'created_by');
                                $badgeClass = 'badgecancelled';
                                $bgColor = '#f5c0cd';
                                $fontColor = '#ed063ed6';
                                $color1 = 'red';
                            }
                            elseif ($stat == 4) {
                                $data = statuswithother($con, 'fin_loan_sanction_history_details', 'loan_sanc_id', $fetch->id, $stat, 'created_by');
                                $badgeClass = 'badgereview';
                                $bgColor = '#e7e7ff';
                                $fontColor = '#696cff';
                                $color1 = 'blue';
                            }
                            elseif ($stat == 3) {
                                $data = statuswithother($con, 'fin_loan_sanction_history_details', 'loan_sanc_id', $fetch->id, $stat, 'created_by');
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
                      <td class="text-center"><?php echo $org_name; ?></td>
                      <td class="text-center"><?php echo $fetch->sanc_id; ?></td>
                      <td class="text-center"><?php echo $letter_no; ?></td>
                      <td class="text-center"><?php echo $inst_nm; ?></td>
                      <td class="text-center"><?php echo $br_nm; ?></td>
                      <td class="text-center"><?php echo $br_type; ?></td>
                      <td class="text-center"><?php echo $rate; ?></td>
                      <td class="text-center"><?php echo $do_loan_dt; ?></td>
                      <td class="text-center"><?php echo $exp_loan_dt; ?></td>
                      <td class="text-center"><?php echo $fetch->fullname; ?></td>
                      <td class="text-center"><?php echo $dts." ".$your_array[1]; ?></td>
                      <td class="text-center">
                          <span class="<?php echo $badgeClass ?>" style="--bg-clr: <?php echo $bgColor;?>;--font-clr-white-rglr: <?php echo $fontColor;?>; --width100;"><b><?php echo $status; ?></b></span>
                      </td>
                      <td >
                          <span style="color:<?php echo $color1;?>"><b><?php echo $data; ?></b></span>
                      </td>
                      <td class="text-center">
                          <a href="<?php echo SITE_URL; ?>/basic/finance/loan_sanction/viewloanlimit.php?id=<?php echo $fetch->id; ?>"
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
        <!-- uy -->
        <!-- /.table-responsive -->
      </div>
      <!-- panel body ends-->
    </div>
  </div>
</div>
<!-- /row ends here -->