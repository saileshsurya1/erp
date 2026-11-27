<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php');
include('../../approvalmatrixfunction.php'); ?>
<?php
$url = "hr/deduction/manage_deduction.php?mstr_id=1";
$menuid = getMenuById($con, $url);
$sessionid = $_SESSION['ERP_SESS_ID'];
?>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">

<div class="row" style="margin-top:10px;">

  <div class="col-lg-12" style="margin-top:10px;">
    <section class="home-content-top">

      <div class="tabbable-panel margin-tops4 ">
        <div class="tabbable-line">
          <ul class="nav nav-tabs">
            <?php
            $i = 1;
            $sql = mysqli_query($con, "SELECT `id`, `deduction_type`, `status` FROM `hr_mstr_deductions` ");
            while ($fetch = mysqli_fetch_object($sql)) {

              $query = "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,x.project,x.sub_project,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,z.fullname FROM hr_monthly_deduction x, hr_monthly_deduction_list y, hr_location k, prj_organisation l, mstr_emp z WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch->id' AND (x.approval_status= '0' OR x.approval_status= '2') AND x.raise_prsn=z.id GROUP BY x.uniqueid ORDER BY x.`id` DESC";

              $result = mysqli_query($con, $query);
              $cntapprvrs = 0;
              while ($fetchp = mysqli_fetch_object($result)) {
                $stage_no = $fetchp->approval_stage;
                $stat = $fetchp->approval_status;
                $project_id = $fetchp->project;
                $subproject_id = $fetchp->sub_project;
                $created_by = $fetchp->raise_prsn;
                $deptid = getdeptid($con, $created_by);
                $requestamt = '';
                $histry_dtls = "hr_deduction_history";
                $refcol_nm = "monthly_deduc_id";
                $rec_id = $fetchp->id;
                $stscolmn = "approval_status";
                $hstg_nm = "approval_stage";
                $dtlsapprovercol = "raise_prsn";
                $orgn_id = $fetchp->org_id;
                $group_id_col = "group_id";
                $where = "$refcol_nm = '$rec_id' ORDER BY id DESC LIMIT 1";
                $group_id_value = getDbResult($con, $group_id_col, $histry_dtls, $where);
                $approver = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproject_id, $deptid, $requestamt, $created_by, $histry_dtls, $refcol_nm, $rec_id, $stscolmn, $hstg_nm, $dtlsapprovercol, $orgn_id, $group_id_col, $group_id_value);
                $approvers_array = explode(",", $approver);
                if (in_array($sessionid, $approvers_array) && ($stat == 0 || $stat == 2)) {
                  $cntapprvrs++;
                }
              }
            ?>
              <li class="tab" id="ac<?php echo $i; ?>">
                <a href="#tab_default<?php echo $fetch->id; ?>" <?php if ($fetch->status == '0') { ?> style="background-color:#FA8072 !important;color:#FFF !important;" <?php } ?> data-toggle="tab"><b><?php echo $fetch->deduction_type; ?></b><span class="badge"><?php echo $cntapprvrs; ?></span></a>
              </li>

              <script>
                $(document).ready(function() {
                  $("#ac1").addClass("active");
                  $("#tab_default<?php echo $fetch->id; ?>:first-child").addClass("active");
                });
              </script>
            <?php $i++;
            } ?>
          </ul>
          <div class="panel-body p-0">
            <div class="tab-content p-0">
              <?php
              $j = 1;
              $sql1 = mysqli_query($con, "SELECT `id`, `deduction_type`, `status` FROM `hr_mstr_deductions` ");
              while ($fetch1 = mysqli_fetch_object($sql1)) {
              ?>
                <div class="tab-pane fade in" id="tab_default<?php echo $fetch1->id; ?>"><!--Starting of panel box.-->

                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">

                    <div class="panel-body">
                      <?php if ($fetch1->status == "1") { ?>
                        <div class="tab-content"><!-- Tab content of 2nd pannel -->
                          <div class="tab-pane fade in active" id="all<?php echo $j; ?>"><!-- All data table panel start-->
                            <div class="table-responsive"><!-- All data table_responsive-->
                              <table class="table table-striped" id="pending_table<?php echo $fetch1->id; ?>">
                                <thead class="bg-dark">
                                  <tr>
                                    <th>Sl. No.</th>
                                    <th>Year</th>
                                    <th>Month</th>
                                    <th>Organisation</th>
                                    <th>Project</th>
                                    <th>Sub Project</th>
                                    <th>Location</th>
                                    <th>No of Employee</th>
                                    <th>Amount</th>
                                    <th>Created By</th>
                                    <th>Created On</th>
                                    <th>Status</th>
                                    <th>Stage</th>
                                    <th>Operations</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php

                                  $all_result = mysqli_query($con, "SELECT x.id AS xid,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,x.project,x.sub_project,k.lname,l.organisation,y.id,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,z.fullname,x.created_on as ddctn_date,p.pname, sp.spname FROM hr_monthly_deduction x, hr_monthly_deduction_list y, hr_location k, prj_organisation l, mstr_emp z, prj_project p, prj_subproject sp WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.project=p.id AND x.sub_project=sp.id AND x.deduction_id = '$fetch1->id' AND (x.approval_status= '0' OR x.approval_status= '2') AND x.raise_prsn=z.id GROUP BY x.uniqueid ORDER BY x.id DESC");

                                  if ($total_results == 0) // Set For Record Not Found
                                  {
                                    $Error_message1 = "NO RECORDS FOUND.";
                                  }

                                  $i = 1;
                                  while ($fetch = mysqli_fetch_object($all_result)) {
                                    $stage_no                = $fetch->approval_stage;
                                    $stat                    = $fetch->approval_status;
                                    $project_id              = $fetch->project;
                                    $subproject_id           = $fetch->sub_project;
                                    $creator_name            = getAllemployeedetails($con, $fetch->raise_prsn);
                                    $created_by              = $fetch->raise_prsn;
                                    $deptid                  = getdeptid($con, $created_by);
                                    $requestamt              = '';
                                    $histry_dtls             = "hr_deduction_history";
                                    $refcol_nm               = "monthly_deduc_id";
                                    $rec_id                  = $fetch->xid;
                                    $stscolmn                = "approval_status";
                                    $hstg_nm                 = "approval_stage";
                                    $dtlsapprovercol         = "raise_prsn";
                                    $orgn_id                 = $fetch->org_id;
                                    $group_id_col            = "group_id";
                                    $where = "$refcol_nm = '$rec_id' ORDER BY id DESC LIMIT 1";
                                    $group_id_value = getDbResult($con, $group_id_col, $histry_dtls, $where);
                                    $main_table_nm           = "hr_monthly_deduction";
                                    $main_table_stat_nm      = "approval_status";
                                    $main_table_stg_nm       = "approval_stage";
                                    $tblld                   = 'id';
                                    $getfield                = "stage_remark";

                                    $approver = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproject_id, $deptid, $requestamt, $created_by, $histry_dtls, $refcol_nm, $rec_id, $stscolmn, $hstg_nm, $dtlsapprovercol, $orgn_id, $group_id_col, $group_id_value);

                                    $appr_arr = explode(",", $approver);
                                    if (in_array($sessionid, $appr_arr)) {
                                  ?>

                                      <tr>

                                        <td><?php echo $i++; ?></td>

                                        <td><?php $date1 = $fetch->month;
                                            $year = date('Y', strtotime($date1));
                                            echo $year; ?></td>
                                        <td> <?php $date2 = $fetch->month;
                                              $month = date('F', strtotime($date2));
                                              echo $month; ?></td>

                                        <td><?php echo $fetch->organisation; ?></td>
                                        <td><?php echo $fetch->pname; ?></td>
                                        <td><?php echo $fetch->spname; ?></td>
                                        <td><?php echo $fetch->lname; ?> </td>

                                        <td><?php
                                        
                                            $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list WHERE uniqueid='$fetch->uniqueid'");
                                            $chkempnoors = mysqli_fetch_object($chkempno);

                                            echo $chkempnoors->empno;  ?>
                                        </td>
                                        <td>
                                          <?php
                                          if ($fetch->approval_status == '0') {
                                            echo $chkempnoors->sumamount;
                                          } else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
                                            echo $chkempnoors->sumamount;
                                          } else if ($fetch->approval_status == '2' && $chkempnoors->sumappramount != '0.00') {
                                            echo $chkempnoors->sumappramount;
                                          } else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount != '0.00') {
                                            echo $chkempnoors->sumverifiedamount;
                                          } else {
                                            echo $chkempnoors->sumamount;
                                          }
                                          ?>
                                        </td>
                                        <td><?php echo $creator_name; ?></td>
                                        <td><?php echo $created_on = date('d-m-Y', strtotime($fetch->ddctn_date)); ?></td>
                                        <td>
                                          <?php
                                          if ($stat == '0') {
                                            $status = 'Raised';
                                          } else {
                                            $status = getstatus($con, $histry_dtls, $refcol_nm, $rec_id, $getfield, $stscolmn);
                                          }

                                          if ($stat == '0') {
                                            echo '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;">' . $status . '</span>';
                                          } elseif ($stat == '6') {
                                            echo '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';
                                          } elseif ($stat == '3') {
                                            echo '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';
                                          } elseif ($stat == '1') {
                                            echo '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';
                                          } else {
                                            echo '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status . '</span>';
                                          }
                                          ?>
                                        </td>
                                        <td>
                                          <?php
                                          $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproject_id, $deptid, $requestamt, $created_by, $histry_dtls, $refcol_nm, $dtlsapprovercol, $stscolmn, $tblld, $rec_id, $hstg_nm, $orgn_id, $group_id_col, $group_id_value, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);

                                          if ($stat == '0') {
                                            echo '<span style="color:#cf8e09"><b>' . $data . '</b></span>';
                                          } elseif ($stat == '6') {
                                            echo '<span style="color:#ed063ed6"><b>' . $data . '</b></span>';
                                          } elseif ($stat == '3') {
                                            echo '<span style="color:#a74402"><b>' . $data . '</b></span>';
                                          } elseif ($stat == '1') {
                                            echo '<span style="color:#419f0f"><b>' . $data . '</b></span>';
                                          } else {
                                            echo '<span style="color:#696cff"><b>' . $data . '</b></span>';
                                          }
                                          ?>
                                        </td>
                                        <td>
                                          <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/deduction/pending_deduction_approval.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&unique=<?php echo $fetch->uniqueid; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch->deduction_id; ?>&stage=<?php echo $stage_no; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                          </a>
                                        </td>
                                      </tr>
                                  <?php }
                                  } ?>
                                </tbody>
                              </table>
                            </div><!-- All data table_responsive ends-->
                          </div><!-- All data table panel end-->
                        </div><!-- Tab Contentof 2nd panel Ends-->
                      <?php } else { ?>
                        <div class="tab-content"><!-- Tab content of 2nd pannel -->
                          <div class="tab-pane fade in active" id="all<?php echo $j; ?>"><!-- All data table panel start-->
                            <div class="table-responsive"><!-- All data table_responsive-->
                              <table class="table table-striped" id="pending_table<?php echo $fetch1->id; ?>">
                                <thead>
                                  <tr>
                                    <th>Sl. No.</th>
                                    <th>Year</th>
                                    <th>Month</th>
                                    <th>Organisation</th>
                                    <th>Project</th>
                                    <th>Sub Project</th>
                                    <th>Location</th>
                                    <th>No of Employee</th>
                                    <th>Amount</th>
                                    <th>Created By</th>
                                    <th>Created On</th>
                                    <th>Status</th>
                                    <th>Stage</th>
                                    <!-- <th>Operations</th> -->
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php
                                  $all_result = mysqli_query($con, "SELECT x.id AS xid,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,x.project,x.sub_project,k.lname,l.organisation,y.id,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,z.fullname,x.created_on as ddctn_date,p.pname, sp.spname FROM hr_monthly_deduction x, hr_monthly_deduction_list y, hr_location k, prj_organisation l, mstr_emp z, prj_project p, prj_subproject sp WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.project=p.id AND x.sub_project=sp.id AND x.deduction_id = '$fetch1->id' AND (x.approval_status= '0' OR x.approval_status= '2') AND x.raise_prsn=z.id GROUP BY x.uniqueid ORDER BY x.id DESC");
                                  if ($total_results == 0) // Set For Record Not Found
                                  {
                                    $Error_message1 = "NO RECORDS FOUND.";
                                  }
                                  $i = 1;
                                  while ($fetch = mysqli_fetch_object($all_result)) {
                                    $stage_no                = $fetch->approval_stage;
                                    $stat                    = $fetch->approval_status;
                                    $project_id              = $fetch->project;
                                    $subproject_id           = $fetch->sub_project;
                                    $creator_name            = getAllemployeedetails($con, $fetch->raise_prsn);
                                    $created_by              = $fetch->raise_prsn;
                                    $deptid                  = getdeptid($con, $created_by);
                                    $requestamt              = '';
                                    $histry_dtls             = "hr_deduction_history";
                                    $refcol_nm               = "monthly_deduc_id";
                                    $rec_id                  = $fetch->xid;
                                    $stscolmn                = "approval_status";
                                    $hstg_nm                 = "approval_stage";
                                    $dtlsapprovercol         = "raise_prsn";
                                    $orgn_id                 = $fetch->org_id;
                                    $group_id_col            = "group_id";
                                    $where = "$refcol_nm = '$rec_id' ORDER BY id DESC LIMIT 1";
                                    $group_id_value = getDbResult($con, $group_id_col, $histry_dtls, $where);
                                    $main_table_nm           = "hr_monthly_deduction";
                                    $main_table_stat_nm      = "approval_status";
                                    $main_table_stg_nm       = "approval_stage";
                                    $tblld                   = 'id';
                                    $getfield                = "stage_remark";

                                    $approver = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproject_id, $deptid, $requestamt, $created_by, $histry_dtls, $refcol_nm, $rec_id, $stscolmn, $hstg_nm, $dtlsapprovercol, $orgn_id, $group_id_col, $group_id_value);

                                    $appr_arr = explode(",", $approver);
                                    if (in_array($sessionid, $appr_arr)) {
                                  ?>

                                      <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php $date1 = $fetch->month;
                                            $year = date('Y', strtotime($date1));
                                            echo $year; ?>
                                        </td>
                                        <td><?php $date2 = $fetch->month;
                                              $month = date('F', strtotime($date2));
                                              echo $month; ?>
                                        </td>
                                        <td><?php echo $fetch->organisation;  ?></td>
                                        <td><?php echo $fetch->lname;  ?> </td>
                                        <td><?php
                                            $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list WHERE uniqueid='$fetch->uniqueid'");
                                            $chkempnoors = mysqli_fetch_object($chkempno);
                                            echo $chkempnoors->empno;  ?>
                                        </td>
                                        <td>
                                          <?php
                                          if ($fetch->approval_status == '0') {
                                            echo $chkempnoors->sumamount;
                                          } else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
                                            echo $chkempnoors->sumamount;
                                          } else if ($fetch->approval_status == '2' && $chkempnoors->sumappramount != '0.00') {
                                            echo $chkempnoors->sumappramount;
                                          } else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount != '0.00') {
                                            echo $chkempnoors->sumverifiedamount;
                                          } else {
                                            echo $chkempnoors->sumamount;
                                          }
                                          ?>
                                        </td>
                                        <td><?php echo $creator_name; ?></td>
                                        <td><?php echo $created_on = date('d-m-Y', strtotime($fetch->ddctn_date)); ?></td>
                                        <td>
                                          <?php
                                          if ($stat == '0') {
                                            $status = 'Raised';
                                          } else {
                                            $status = getstatus($con, $histry_dtls, $refcol_nm, $rec_id, $getfield, $stscolmn);
                                          }

                                          if ($stat == '0') {
                                            echo '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;">' . $status . '</span>';
                                          } elseif ($stat == '6') {
                                            echo '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';
                                          } elseif ($stat == '3') {
                                            echo '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';
                                          } elseif ($stat == '1') {
                                            echo '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';
                                          } else {
                                            echo '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status . '</span>';
                                          }
                                          ?>
                                        </td>
                                        <td>
                                          <?php
                                          $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproject_id, $deptid, $requestamt, $created_by, $histry_dtls, $refcol_nm, $dtlsapprovercol, $stscolmn, $tblld, $rec_id, $hstg_nm, $orgn_id, $group_id_col, $group_id_value, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);

                                          if ($stat == '0') {
                                            echo '<span style="color:#cf8e09"><b>' . $data . '</b></span>';
                                          } elseif ($stat == '6') {
                                            echo '<span style="color:#ed063ed6"><b>' . $data . '</b></span>';
                                          } elseif ($stat == '3') {
                                            echo '<span style="color:#a74402"><b>' . $data . '</b></span>';
                                          } elseif ($stat == '1') {
                                            echo '<span style="color:#419f0f"><b>' . $data . '</b></span>';
                                          } else {
                                            echo '<span style="color:#696cff"><b>' . $data . '</b></span>';
                                          }
                                          ?>
                                        </td>
                                        <!-- <td>
                                                        <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/deduction_new/approve_deduction.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch->deduction_id; ?>&stage=<?php echo $stage_no; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                                        </a>
                                                      </td> -->
                                      </tr>
                                  <?php }
                                  } ?>

                                </tbody>
                              </table>
                            </div><!-- All data table_responsive ends-->
                          </div><!-- All data table panel end-->

                        </div><!-- Tab Contentof 2nd panel Ends-->

                      <?php } ?>
                    </div>

                  </div><!--Col-12 of 2nd panel box-->

                </div><!--Ending of panel box--> <!-- All Request Tables - call -->
                <script>
                  $(document).ready(function() {

                    $('#pending_table<?php echo $fetch1->id; ?>').DataTable({

                      "dom": '<"pull-left"l><"pull-right"f>tip'
                    });
                    $('#inactive_all<?php echo $fetch1->id; ?>').DataTable({
                      "dom": '<"pull-left"l><"pull-right"f>tip'
                    });
                  })
                </script>

              <?php $j++;
              } ?>

            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>

<!-- /row ends here -->