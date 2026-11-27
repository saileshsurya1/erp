<?php require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';
include('../../approvalmatrixfunction.php'); ?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>

<script>
  $(function() {
    $('#datepicker1').datetimepicker({
      format: 'YYYY-MM-DD',
    });
  });
</script>

<script>
  $(function() {
    $('#datepicker2').datetimepicker({
      format: 'YYYY-MM-DD',
    });
  });
</script>

<script type="text/javascript">
  $(function() {
    $("#cltrackselect").change(function() {
      if ($(this).val() !== "") {
        $("#cltrckfname").show();
      } else {
        $("#cltrckfname").hide();
      }
    });
  });
</script>

<script>
  $(function() {
    $("#cltrackselect").change(function() {
      if ($(this).val() !== "") {
        document.getElementById("submitdt").style.position = "absolute";
      }
    });
  });
</script>
<!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->


        <!-- Script for DateTimepickers -->
        <script>
            $(function() {
                $('#datetimepicker1,#datetimepicker2').datetimepicker({
                    format: 'YYYY-MM',
                });
            });
        </script>
        <!-- End of Script for DateTimepickers -->
        

  <div id="page-wrapper">
    <div class="row">
      <form name="form" method="post" class="forms-sample">
        <div class="col-lg-12">
          <section class="home-content-top top-sec animatePageIn" id="pageContent"> <!--our-quality-shadow-->
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <h5 class="fw-bolder m-0 pt-1 text-center">Deduction Statement</h5>
                      <marquee><p class="mb-0 text-danger">Deduction Statement || Deduction Statement</p></marquee>
                    </div>
                    <ul class="nav nav-tabs">
                      <?php
                      $i = 1;
                      $sql = mysqli_query($con, "SELECT `id`, `deduction_type`, `status` FROM `hr_mstr_deductions` ");
                      while ($fetch = mysqli_fetch_object($sql)) {
                      ?>
                        <li class="tab" id="ac<?php echo $i; ?>"> 
                          <a href="#tab_default<?php echo $fetch->id; ?>" <?php if ($fetch->status == '0') { ?> style="background-color:#FA8072 !important;color:#FFF !important;" <?php } ?> data-toggle="tab"><b><?php echo $fetch->deduction_type; ?></b></a> 
                        </li>

                        <script>
                          $(document).ready(function() {
                            $("#ac1").addClass("active");
                            $("#tab_default<?php echo $fetch->id; ?>:first-child").addClass("active");
                          });
                        </script> 
                      <?php $i++; } ?>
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
                                      
                                <div class="panel-body" style="background: #fffdfd;">

                                      <?php  if ($fetch1->status == "1") { ?>
                                          <span>
                                            <button class="btn btn-primary btn-xs float-right" style="font-weight: bold;"><a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/raise_deduction.php?id=<?php echo $fetch1->id; ?>&&flw_id=papp" style="color:white; text-decoration: none;">Raise</a></button>
                                          </span>
                                      <?php } ?>

                                    
                                    <ul class="nav nav-tabs">
                                        <li class="active"><a href="#all<?php echo $j; ?>" data-toggle="tab"><b>All</b></a></li> 
                                        <li><a href="#approve<?php echo $j; ?>" data-toggle="tab"><b>Approved</b></a></li>
                                        <li><a href="#reject<?php echo $j; ?>" data-toggle="tab"><b>Reject</b></a></li>
                                    </ul>
                                    <div class="panel-body" style="background: ">
                                      <?php if ($fetch1->status == "1") { ?>
                                      <div class="tab-content"><!-- Tab content of 2nd pannel -->

                                          <div class="tab-pane fade in active" id="all<?php echo $j; ?>"><!-- All data table panel start-->
                                            <div class="panel-heading">
                                                <div class="row">
                                                  <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                    <form class="" name="search" method="post" action="">
                                                      <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                        <label for="org_id">Organisation</label>
                                                        <select name="org_id" id="org_id<?php echo $fetch1->id; ?>" class="form-control">
                                                            <option value="">--Select Organisation--</option>
                                                            <?php
                                                            $eq = "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                                            $efq = mysqli_query($con, $eq);

                                                            while ($egq = mysqli_fetch_object($efq)) {
                                                                echo '<option value="' . $egq->id . '">' . $egq->organisation . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                      </div>
                                                      <div class="col-lg-2">
                                                        <label for="year">Select Year</label>
                                                        <div class='input-group'>
                                                            <input type="year" name="year" id="year<?php echo $fetch1->id; ?>" class="form-control" placeholder="Select Yr" autocomplete="off">
                                                        </div>
                                                      </div>
                                                      <div class="col-lg-3">
                                                        <label for="month">Select Month</label>
                                                        <select name="month" id="month<?php echo $fetch1->id; ?>" class="form-control">
                                                              <option value="">--Select Month--</option>
                                                              <option value="01">January</option>
                                                              <option value="02">February</option>
                                                              <option value="03">March</option>
                                                              <option value="04">April</option>
                                                              <option value="05">May</option>
                                                              <option value="06">June</option>
                                                              <option value="07">July</option>
                                                              <option value="08">August</option>
                                                              <option value="09">September</option>
                                                              <option value="10">October</option>
                                                              <option value="11">November</option>
                                                              <option value="12">December</option>
                                                              
                                                          </select>
                                                      </div>
                                                      <div class="col-lg-2">
                                                          <label for="org_id">Location</label>
                                                          <select name="loc_id" id="loc_id<?php echo $fetch1->id; ?>" class="form-control" >
                                                              <option value="">--Select Location--</option>
                                                              <?php
                                                              $loc = "SELECT * FROM `hr_location` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                                              $locq = mysqli_query($con, $loc);

                                                              while ($locq_rs = mysqli_fetch_object($locq)) {
                                                                  echo '<option value="' . $locq_rs->id . '">' . $locq_rs->lname . '</option>';
                                                              }
                                                              ?>
                                                          </select>
                                                      </div>
                                                      <!-- <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                        <label for="emp_no">Employee No.</label>
                                                          <div class="form-group mb-1">
                                                             <input type="number" name="emp_no" id="emp_no" placeholder="Employee No." class="form-control">
                                                          </div>
                                                      </div>
                                                      <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                        <label for="amount">Amount</label>
                                                          <div class="form-group mb-1">
                                                             <input type="number" name="amount" id="amount" placeholder="Amount" class="form-control">
                                                          </div>
                                                      </div> -->
                                                      <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                        <label for=""></label>
                                                          <div class="text-center">
                                                              <input type="button" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-primary"  onclick="getAllData(<?php echo $fetch1->id; ?>)">
                                                               <a href="javascript:void(0)" onclick="window.location.reload()" class="btn btn-default">      
                                                                  <i class="fa fa-refresh" aria-hidden="true"></i>
                                                              </a>
                                                          </div>
                                                      </div>
                                                      <!-- <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                          <div class="dropdown">
                                                              <span class="table_filtericon mb-1" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                  <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                              </span>

                                                              <div class="dropdown_table1">
                                                                  <div class="toggles" id="chkboxDiv1">
                                                                      <label><span>All</span> <input type="checkbox" name="checkAllbox" class="checkAll"></label>
                                                                      <label><span>Slno</span> <input type="checkbox" name="slnocol"></label>
                                                                      <label><span>JR No</span> <input type="checkbox" name="jrno" ></label>
                                                                      <label><span>Job Title</span> <input type="checkbox" name="jrtitle"></label>
                                                                      <label><span>Department</span> <input type="checkbox" name="deptcol"></label>
                                                                      <label><span>Category</span> <input type="checkbox" name="categry"></label>
                                                                      <label><span>Expected CTC</span> <input type="checkbox" name="paygrde"></label>
                                                                      <label><span>Experience</span> <input type="checkbox" name="exprnce"></label>
                                                                      <label><span>Request By</span> <input type="checkbox" name="rqstbycol"></label>
                                                                      <label><span>Status</span> <input type="checkbox" name="stscol"></label>
                                                                      <label><span>Date</span> <input type="checkbox" name="datecol"></label>
                                                                      <label><span>Operation</span> <input type="checkbox" name="oprtn"></label>
                                                                  </div>
                                                              </div>
                                                          </div>
                                                      </div> -->
                                                    </form>
                                                  </div>
                                                  <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                                                    <div class="list_icon text-right mr-1">

                                                      <a class="btn btn-social-icon" data-toggle="tooltip" id="datapdfformat<?php echo $fetch1->id; ?>" data-placement="top" title="Download PDF with all field"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                                      <a class="btn btn-social-icon" id="dataexcelformat<?php echo $fetch1->id; ?>" data-table-id="<?php echo $fetch1->id; ?>" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                                    </div>
                                                  </div>
                                                </div> 
                                            </div>

                                            <div class="table-responsive"><!-- All data table_responsive-->

                                              <table class="table table-striped" id="all_table<?php echo $fetch1->id; ?>">

                                                <thead>

                                                  <tr>

                                                    <th>#</th>

                                                    <th>Year</th>

                                                    <th>Month</th>

                                                    <th>ORG</th>

                                                    <th>Location</th>

                                                    <th>No of Employee</th>

                                                    <th>Amount</th>

                                                    <th>Status</th>

                                                    <th class="oprtn">Operations</th>
                                                  </tr>

                                                </thead>

                                                <tbody id="all_table_data<?php echo $fetch1->id; ?>">

                                                  <?php

                                                  $all_result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status, k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' GROUP By x.uniqueid ORDER BY x.id DESC");
                                                  $total_results = mysqli_num_rows($all_result);
                                                  if ($total_results == 0) 
                                                  {
                                                    $msg = "NO RECORDS FOUND.";
                                                  }

                                                  $i = 1;

                                                  while ($fetch = mysqli_fetch_object($all_result)) {
                                                  ?>

                                                    <tr>

                                                      <td><?php echo $i; ?></td>

                                                      <td><?php $date1 = $fetch->month;
                                                          $year = date('Y', strtotime($date1));
                                                          echo $year; ?></td>
                                                      <td> <?php $date2 = $fetch->month;
                                                            $month = date('F', strtotime($date2));
                                                            echo $month; ?></td>

                                                      <td><?php echo $fetch->organisation;  ?></td>

                                                      <td><?php echo $fetch->lname;  ?> </td>

                                                      <td><?php
                                                          $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
                                                          $chkempnoors = mysqli_fetch_object($chkempno);
                                                          echo $chkempnoors->empno;  ?>
                                                      </td>
                                                      <td><?php 
                                                          if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount != '0.00') {
                                                            echo $chkempnoors->sumverifiedamount;
                                                          }
                                                          else if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount == '0.00') {
                                                            echo $chkempnoors->sumamount;
                                                          }else if($fetch->approval_status == '0' && $chkempnoors->sumverifiedamount == '0.00'){
                                                            echo $chkempnoors->sumamount;
                                                          } else if ($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount != '0.00') {
                                                            echo $chkempnoors->sumverifiedamount;
                                                          } else if ($fetch->approval_status == '1' && $chkempnoors->sumamount != '0.00') {
                                                            echo $chkempnoors->sumamount;
                                                          }else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
                                                            echo $chkempnoors->sumappramount;
                                                          } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount != '0.00') {
                                                            echo $chkempnoors->sumrchkamount;
                                                          } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount == '0.00') {
                                                            echo '0';
                                                          }else {
                                                            echo $chkempnoors->sumamount;
                                                          } ?>
                                                      </td>
                                                      <td>
                                                        <?php
                                                            $stage_no=$fetch->approval_stage;
                                                            $stat = $fetch->approval_status;
                                                            $created_by = $fetch->raise_prsn;
                                                            $project_id=$subproj_id=$request_amount='';
                                                            if(($stat == '0') || ($stat == '2')){
                                                                $url = 'hr/deduction_new/mng_deduction_statement.php';
                                                                $menuid = getMenuById($con,$url);
                                                                $dept_id = getdeptid($con,$created_by);
                                                                $project_id = $subproj_id = $request_amount = '';
                                                                $data = "Pending for Approval";
                                                                // $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,'');
                                                            }else {
                                                               $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $stat,'approve_by');
                                                            }
                                                            echo $data;
                                                        ?>
                                                      </td>
                                                      <td class="oprtn">
                                                        <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/view_monthly_deduction_details.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                                        </a>
                                                        <?php if ($fetch->approval_status == '0' && $fetch->raise_prsn==$_SESSION['ERP_SESS_ID']) { ?>
                                                          <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/actionpg_monthly_deduction.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Update</b>
                                                          </a>
                                                        <?php } ?>
                                                      </td>
                                                    </tr>
                                                  <?php $i++; } ?>

                                                </tbody>
                                              </table>
                                            </div><!-- All data table_responsive ends-->
                                          </div><!-- All data table panel end-->

                                        <?php // } ?>
                                        <div class="tab-pane fade" id="approve<?php echo $j; ?>">
                                          <!--Pending Request Table Panel_responsive start-->
                                          <div class="panel-heading">
                                                <div class="row">
                                                  <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                    <form class="" name="search" method="post" action="">
                                                      <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                        <label for="org_id">Organisation</label>
                                                        <select name="org_id" id="appr_org_id<?php echo $fetch1->id ;?>" class="form-control">
                                                            <option value="">--Select Organisation--</option>
                                                            <?php
                                                            $eq = "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                                            $efq = mysqli_query($con, $eq);

                                                            while ($egq = mysqli_fetch_object($efq)) {
                                                                echo '<option value="' . $egq->id . '">' . $egq->organisation . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                      </div>
                                                      <div class="col-lg-2">
                                                        <label for="year">Select Year</label>
                                                        <div class='input-group'>
                                                            <input type="year" name="year" id="appr_year<?php echo $fetch1->id ;?>" class="form-control" placeholder="Select Yr" autocomplete="off">
                                                        </div>
                                                      </div>
                                                      <div class="col-lg-3">
                                                        <label for="month">Select Month</label>
                                                        <select name="month" id="appr_month" class="form-control">
                                                              <option value="">--Select Month--</option>
                                                              <option value="01">January</option>
                                                              <option value="02">February</option>
                                                              <option value="03">March</option>
                                                              <option value="04">April</option>
                                                              <option value="05">May</option>
                                                              <option value="06">June</option>
                                                              <option value="07">July</option>
                                                              <option value="08">August</option>
                                                              <option value="09">September</option>
                                                              <option value="10">October</option>
                                                              <option value="11">November</option>
                                                              <option value="12">December</option>
                                                              
                                                          </select>
                                                      </div>
                                                      <div class="col-lg-2">
                                                          <label for="org_id">Location</label>
                                                          <select name="loc_id" id="appr_loc_id<?php echo $fetch1->id ;?>" class="form-control" >
                                                              <option value="">--Select Location--</option>
                                                              <?php
                                                              $loc = "SELECT * FROM `hr_location` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                                              $locq = mysqli_query($con, $loc);

                                                              while ($locq_rs = mysqli_fetch_object($locq)) {
                                                                  echo '<option value="' . $locq_rs->id . '">' . $locq_rs->lname . '</option>';
                                                              }
                                                              ?>
                                                          </select>
                                                      </div>
                                                      <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                        <label for=""></label>
                                                          <div class="text-center">
                                                              <input type="button" name="srcbtn" id="Searchallapprdata" value="Search" class="btn btn-primary" onclick="getAllApprovedData(<?php echo $fetch1->id; ?>)">
                                                               <a href="javascript:void(0)" onclick="window.location.reload()" class="btn btn-default">      
                                                                  <i class="fa fa-refresh" aria-hidden="true"></i>
                                                              </a>
                                                          </div>
                                                      </div>
                                                      <!-- <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                          <div class="dropdown">
                                                              <span class="table_filtericon mb-1" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                  <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                              </span>

                                                              <div class="dropdown_table1">
                                                                  <div class="toggles" id="chkboxDiv1">
                                                                      <label><span>All</span> <input type="checkbox" name="checkAllbox" class="checkAll"></label>
                                                                      <label><span>Slno</span> <input type="checkbox" name="slnocol"></label>
                                                                      <label><span>JR No</span> <input type="checkbox" name="jrno" ></label>
                                                                      <label><span>Job Title</span> <input type="checkbox" name="jrtitle"></label>
                                                                      <label><span>Department</span> <input type="checkbox" name="deptcol"></label>
                                                                      <label><span>Category</span> <input type="checkbox" name="categry"></label>
                                                                      <label><span>Expected CTC</span> <input type="checkbox" name="paygrde"></label>
                                                                      <label><span>Experience</span> <input type="checkbox" name="exprnce"></label>
                                                                      <label><span>Request By</span> <input type="checkbox" name="rqstbycol"></label>
                                                                      <label><span>Status</span> <input type="checkbox" name="stscol"></label>
                                                                      <label><span>Date</span> <input type="checkbox" name="datecol"></label>
                                                                      <label><span>Operation</span> <input type="checkbox" name="oprtn"></label>
                                                                  </div>
                                                              </div>
                                                          </div>
                                                      </div> -->
                                                    </form>
                                                  </div>
                                                  <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                                                    <div class="list_icon text-right mr-1">

                                                      <a class="btn btn-social-icon" data-toggle="tooltip" id="apprdatapdfformat<?php echo $fetch1->id; ?>" data-placement="top" title="Download PDF with approve field"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                                      <a class="btn btn-social-icon" id="apprdataexcelformat<?php echo $fetch1->id; ?>" data-table-id="<?php echo $fetch1->id; ?>" data-toggle="tooltip" data-placement="top" title="Download Excel with approve field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                                    </div>
                                                  </div>
                                                </div> 
                                            </div>
                                          <div class="table-responsive">

                                            <table class="table table-striped" id="pending_table<?php echo $fetch1->id; ?>">

                                              <thead>

                                                <tr>

                                                  <th>#</th>

                                                  <th>Year</th>

                                                  <th>Month</th>

                                                  <th>ORG</th>

                                                  <th>Location</th>

                                                  <th>No of Employee</th>

                                                  <th>Amount</th>

                                                  <th>Status</th>

                                                  <th class="oprtn">Operations</th>
                                                </tr>
                                              </thead>

                                              <tbody id="appr_table_data<?php echo $fetch1->id; ?>">
                                                  <!-- <div id="loading-message" style="display: none;">Loading...</div> -->
                                                  <?php
                                                  $SESSID =  $_SESSION['ERP_SESS_ID'];
                                                  $all_result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.raise_prsn,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='1' AND x.raise_prsn='$SESSID' AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' GROUP By x.uniqueid");
                                                  $total_results = mysqli_num_rows($all_result);
                                                  if ($total_results == 0) 
                                                  {
                                                    $msg =  "NO RECORDS FOUND.";
                                                  }

                                                  $i = 1;

                                                  while ($fetch = mysqli_fetch_object($all_result)) {
                                                  ?>

                                                    <tr>

                                                      <td><?php echo $i; ?></td>

                                                      <td><?php $date1 = $fetch->month;
                                                          $year = date('Y', strtotime($date1));
                                                          echo $year; ?></td>
                                                      <td> <?php $date2 = $fetch->month;
                                                            $month = date('F', strtotime($date2));
                                                            echo $month; ?></td>

                                                      <td><?php echo $fetch->organisation;  ?></td>

                                                      <td><?php echo $fetch->lname;  ?> </td>

                                                      <td><?php
                                                          $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
                                                          $chkempnoors = mysqli_fetch_object($chkempno);
                                                          echo $chkempnoors->empno;  ?>
                                                      </td>
                                                      <td><?php 
                                                          if ($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount != '0.00') {
                                                            echo $chkempnoors->sumverifiedamount;
                                                          }else {
                                                            echo $chkempnoors->sumamount;
                                                          } ?>
                                                      </td>
                                                      <td>
                                                        <?php 
                                                          $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $fetch->approval_status,'approve_by');
                                                          echo $data;
                                                        ?>
                                                      </td>
                                                      <td class="oprtn">
                                                        <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/view_monthly_deduction_details.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                                        </a>
                                                      </td>
                                                    </tr>
                                                  <?php $i++; } ?>

                                                </tbody>

                                            </table>

                                          </div><!-- Ending of My Request Table_responsive -->
                                        </div><!-- Ending of Pending Request Table Panel -->
                                        <div class="tab-pane fade" id="reject<?php echo $j; ?>">
                                          <!--Pending Request Table Panel_responsive start-->
                                          <div class="panel-heading">
                                            <div class="row">
                                              <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                <form class="" name="search" method="post" action="">
                                                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                    <label for="org_id">Organisation</label>
                                                    <select name="org_id" id="rej_org_id<?php echo $fetch1->id ;?>" class="form-control" required>
                                                        <option value="">--Select Organisation--</option>
                                                        <?php
                                                        $eq = "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                                        $efq = mysqli_query($con, $eq);

                                                        while ($egq = mysqli_fetch_object($efq)) {
                                                            echo '<option value="' . $egq->id . '">' . $egq->organisation . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                  </div>
                                                  <div class="col-lg-2">
                                                    <label for="year">Select Year</label>
                                                    <div class='input-group'>
                                                        <input type="year" name="year" id="rej_year<?php echo $fetch1->id ;?>" class="form-control" placeholder="Select Yr" autocomplete="off">
                                                    </div>
                                                  </div>
                                                  <div class="col-lg-3">
                                                    <label for="month">Select Month</label>
                                                    <select name="month" id="rej_month<?php echo $fetch1->id ;?>" class="form-control">
                                                          <option value="">--Select Month--</option>
                                                          <option value="01">January</option>
                                                          <option value="02">February</option>
                                                          <option value="03">March</option>
                                                          <option value="04">April</option>
                                                          <option value="05">May</option>
                                                          <option value="06">June</option>
                                                          <option value="07">July</option>
                                                          <option value="08">August</option>
                                                          <option value="09">September</option>
                                                          <option value="10">October</option>
                                                          <option value="11">November</option>
                                                          <option value="12">December</option>
                                                          
                                                      </select>
                                                  </div>
                                                  <div class="col-lg-2">
                                                      <label for="org_id">Location</label>
                                                      <select name="loc_id" id="rej_loc_id<?php echo $fetch1->id ;?>" class="form-control" >
                                                          <option value="">--Select Location--</option>
                                                          <?php
                                                          $loc = "SELECT * FROM `hr_location` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                                          $locq = mysqli_query($con, $loc);

                                                          while ($locq_rs = mysqli_fetch_object($locq)) {
                                                              echo '<option value="' . $locq_rs->id . '">' . $locq_rs->lname . '</option>';
                                                          }
                                                          ?>
                                                      </select>
                                                  </div>
                                                  <!-- <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                    <label for="emp_no">Employee No.</label>
                                                      <div class="form-group mb-1">
                                                         <input type="number" name="emp_no" id="emp_no" placeholder="Employee No." class="form-control">
                                                      </div>
                                                  </div>
                                                  <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                    <label for="amount">Amount</label>
                                                      <div class="form-group mb-1">
                                                         <input type="number" name="amount" id="amount" placeholder="Amount" class="form-control">
                                                      </div>
                                                  </div> -->
                                                  <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                    <label for=""></label>
                                                      <div class="text-center">
                                                          <input type="button" name="srcbtn" id="Searchallrejectdata" value="Search" class="btn btn-primary"  onclick="getAllRejectData(<?php echo $fetch1->id; ?>)">
                                                           <a href="javascript:void(0)" onclick="window.location.reload()" class="btn btn-default">      
                                                              <i class="fa fa-refresh" aria-hidden="true"></i>
                                                          </a>
                                                      </div>
                                                  </div>
                                                  <!-- <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                      <div class="dropdown">
                                                          <span class="table_filtericon mb-1" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                              <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                          </span>

                                                          <div class="dropdown_table1">
                                                              <div class="toggles" id="chkboxDiv1">
                                                                  <label><span>All</span> <input type="checkbox" name="checkAllbox" class="checkAll"></label>
                                                                  <label><span>Slno</span> <input type="checkbox" name="slnocol"></label>
                                                                  <label><span>JR No</span> <input type="checkbox" name="jrno" ></label>
                                                                  <label><span>Job Title</span> <input type="checkbox" name="jrtitle"></label>
                                                                  <label><span>Department</span> <input type="checkbox" name="deptcol"></label>
                                                                  <label><span>Category</span> <input type="checkbox" name="categry"></label>
                                                                  <label><span>Expected CTC</span> <input type="checkbox" name="paygrde"></label>
                                                                  <label><span>Experience</span> <input type="checkbox" name="exprnce"></label>
                                                                  <label><span>Request By</span> <input type="checkbox" name="rqstbycol"></label>
                                                                  <label><span>Status</span> <input type="checkbox" name="stscol"></label>
                                                                  <label><span>Date</span> <input type="checkbox" name="datecol"></label>
                                                                  <label><span>Operation</span> <input type="checkbox" name="oprtn"></label>
                                                              </div>
                                                          </div>
                                                      </div>
                                                  </div> -->
                                                </form>
                                              </div>
                                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                                                <div class="list_icon text-right mr-1">

                                                  <a class="btn btn-social-icon" data-toggle="tooltip" id="rejectdatapdfformat<?php echo $fetch1->id; ?>" data-placement="top" title="Download PDF with reject field"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                                  <a class="btn btn-social-icon" id="rejectdataexcelformat<?php echo $fetch1->id; ?>" data-table-id="<?php echo $fetch1->id; ?>" data-toggle="tooltip" data-placement="top" title="Download Excel with reject field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                                </div>
                                              </div> 
                                            </div> 
                                          </div>
                                          <div class="table-responsive">

                                            <table class="table table-striped" id="reject_table<?php echo $fetch1->id; ?>">

                                              <thead>

                                                <tr>

                                                  <th>#</th>

                                                  <th>Year</th>

                                                  <th>Month</th>

                                                  <th>ORG</th>

                                                  <th>Location</th>

                                                  <th>No of Employee</th>

                                                  <th>Amount</th>

                                                  <th>Status</th>

                                                  <th class="oprtn">Operations</th>
                                                </tr>
                                              </thead>

                                              <tbody id="rej_table_data<?php echo $fetch1->id; ?>">

                                                  <?php
                                                  $all_result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.raise_prsn,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='6' AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' GROUP By x.uniqueid");
                                                  if ($total_results == 0) 
                                                  {
                                                    $Error_message1 = "NO RECORDS FOUND.";
                                                  }

                                                  $i = 1;

                                                  while ($fetch = mysqli_fetch_object($all_result)) {
                                                  ?>

                                                    <tr>

                                                      <td><?php echo $i; ?></td>

                                                      <td><?php $date1 = $fetch->month;
                                                          $year = date('Y', strtotime($date1));
                                                          echo $year; ?></td>
                                                      <td> <?php $date2 = $fetch->month;
                                                            $month = date('F', strtotime($date2));
                                                            echo $month; ?></td>

                                                      <td><?php echo $fetch->organisation;  ?></td>

                                                      <td><?php echo $fetch->lname;  ?> </td>

                                                      <td><?php
                                                          $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
                                                          $chkempnoors = mysqli_fetch_object($chkempno);
                                                          echo $chkempnoors->empno;  ?>
                                                      </td>
                                                      <td><?php 
                                                          if ($fetch->approval_status == '6' && $chkempnoors->sumverifiedamount != '0.00') {
                                                            echo $chkempnoors->sumverifiedamount;
                                                          } else {
                                                            echo $chkempnoors->sumamount;
                                                          } ?>
                                                      </td>
                                                      <td>
                                                        <?php
                                                            $stage_no=$fetch->approval_stage;
                                                            $stat = $fetch->approval_status;
                                                            $created_by = $fetch->raise_prsn;
                                                            $project_id='';
                                                            $subproj_id='';
                                                            $request_amount='';
                                                            if(($stat == '0') || ($stat == '2')){
                                                                $url = 'hr/deduction_new/mng_deduction_statement.php';
                                                                $menuid = getMenuById($con,$url);// provide menu id
                                                                $dept_id = getdeptid($con,$_SESSION['ERP_SESS_ID']);
                                                                $data = "Pending for approval";

                                                                // $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$_SESSION['ERP_SESS_ID']);
                                                            }else {
                                                               $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $stat,'approve_by');
                                                            }
                                                            echo $data;
                                                        ?>
                                                      </td>
                                                      <td  class="oprtn">
                                                        <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/view_monthly_deduction_details.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                                        </a>
                                                      </td>
                                                    </tr>
                                                  <?php $i++; } ?>

                                                </tbody>

                                            </table>

                                          </div><!-- Ending of My Request Table_responsive -->
                                        </div>
                                      </div><!-- Tab Contentof 2nd panel Ends-->
                                      <?php } else { ?>

                                     <div class="tab-content"><!-- Tab content of 2nd pannel -->

                                        <?php
                                        // if ($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '43' || $_SESSION['ERP_SESS_ID'] == '584') { ?>

                                          <div class="tab-pane fade in active" id="all<?php echo $j; ?>">

                                            <div class="panel-heading">
                                                <div class="row">
                                                  <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                    <form class="" name="search" method="post" action="">
                                                      <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                        <label for="org_id">Organisation</label>
                                                        <select name="org_id" id="inactive_org_id<?php echo $fetch1->id; ?>" class="form-control">
                                                            <option value="">--Select Organisation--</option>
                                                            <?php
                                                            $eq = "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                                            $efq = mysqli_query($con, $eq);

                                                            while ($egq = mysqli_fetch_object($efq)) {
                                                                echo '<option value="' . $egq->id . '">' . $egq->organisation . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                      </div>
                                                      <div class="col-lg-2">
                                                        <label for="year">Select Year</label>
                                                        <div class='input-group'>
                                                            <input type="year" name="year" id="inactive_year<?php echo $fetch1->id; ?>" class="form-control" placeholder="Select Yr" autocomplete="off">
                                                        </div>
                                                      </div>
                                                      <div class="col-lg-3">
                                                        <label for="month">Select Month</label>
                                                        <select name="month" id="inactive_month<?php echo $fetch1->id; ?>" class="form-control">
                                                              <option value="">--Select Month--</option>
                                                              <option value="01">January</option>
                                                              <option value="02">February</option>
                                                              <option value="03">March</option>
                                                              <option value="04">April</option>
                                                              <option value="05">May</option>
                                                              <option value="06">June</option>
                                                              <option value="07">July</option>
                                                              <option value="08">August</option>
                                                              <option value="09">September</option>
                                                              <option value="10">October</option>
                                                              <option value="11">November</option>
                                                              <option value="12">December</option>
                                                              
                                                          </select>
                                                      </div>
                                                      <div class="col-lg-2">
                                                          <label for="org_id">Location</label>
                                                          <select name="loc_id" id="inactive_loc_id<?php echo $fetch1->id; ?>" class="form-control" >
                                                              <option value="">--Select Location--</option>
                                                              <?php
                                                              $loc = "SELECT * FROM `hr_location` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                                              $locq = mysqli_query($con, $loc);

                                                              while ($locq_rs = mysqli_fetch_object($locq)) {
                                                                  echo '<option value="' . $locq_rs->id . '">' . $locq_rs->lname . '</option>';
                                                              }
                                                              ?>
                                                          </select>
                                                      </div>
                                                      <!-- <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                        <label for="emp_no">Employee No.</label>
                                                          <div class="form-group mb-1">
                                                             <input type="number" name="emp_no" id="emp_no" placeholder="Employee No." class="form-control">
                                                          </div>
                                                      </div>
                                                      <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                        <label for="amount">Amount</label>
                                                          <div class="form-group mb-1">
                                                             <input type="number" name="amount" id="amount" placeholder="Amount" class="form-control">
                                                          </div>
                                                      </div> -->
                                                      <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                        <label for=""></label>
                                                          <div class="text-center">
                                                              <input type="button" name="srcbtn" id="Searchallinactivedata" value="Search" class="btn btn-primary"  onclick="getAllInactiveData(<?php echo $fetch1->id; ?>)">
                                                               <a href="javascript:void(0)" onclick="window.location.reload()" class="btn btn-default">      
                                                                  <i class="fa fa-refresh" aria-hidden="true"></i>
                                                              </a>
                                                          </div>
                                                      </div>
                                                      <!-- <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                          <div class="dropdown">
                                                              <span class="table_filtericon mb-1" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                  <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                              </span>

                                                              <div class="dropdown_table1">
                                                                  <div class="toggles" id="chkboxDiv1">
                                                                      <label><span>All</span> <input type="checkbox" name="checkAllbox" class="checkAll"></label>
                                                                      <label><span>Slno</span> <input type="checkbox" name="slnocol"></label>
                                                                      <label><span>JR No</span> <input type="checkbox" name="jrno" ></label>
                                                                      <label><span>Job Title</span> <input type="checkbox" name="jrtitle"></label>
                                                                      <label><span>Department</span> <input type="checkbox" name="deptcol"></label>
                                                                      <label><span>Category</span> <input type="checkbox" name="categry"></label>
                                                                      <label><span>Expected CTC</span> <input type="checkbox" name="paygrde"></label>
                                                                      <label><span>Experience</span> <input type="checkbox" name="exprnce"></label>
                                                                      <label><span>Request By</span> <input type="checkbox" name="rqstbycol"></label>
                                                                      <label><span>Status</span> <input type="checkbox" name="stscol"></label>
                                                                      <label><span>Date</span> <input type="checkbox" name="datecol"></label>
                                                                      <label><span>Operation</span> <input type="checkbox" name="oprtn"></label>
                                                                  </div>
                                                              </div>
                                                          </div>
                                                      </div> -->
                                                    </form>
                                                  </div>
                                                  <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                                                    <div class="list_icon text-right mr-1">

                                                      <a class="btn btn-social-icon" data-toggle="tooltip" id="datapdfformatinactive<?php echo $fetch1->id; ?>" data-placement="top" title="Download PDF with all field"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                                      <a class="btn btn-social-icon" id="dataexcelformatinactive<?php echo $fetch1->id; ?>" data-table-id="<?php echo $fetch1->id; ?>" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                                    </div>
                                                  </div>
                                                </div> 
                                            </div>

                                            <div class="table-responsive"><!-- All data table_responsive-->
                                              <table class="table table-striped allinact<?php echo $fetch1->id; ?>" id="all_table<?php echo $fetch1->id; ?>">

                                                <thead>

                                                  <tr>

                                                    <th>#</th>

                                                    <th>Year</th>

                                                    <th>Month</th>

                                                    <th>ORG</th>

                                                    <th>Location</th>

                                                    <th>No of Employee</th>

                                                    <th>Amount</th>

                                                    <th>Status</th>

                                                    <!-- <th>Operations</th> -->
                                                  </tr>

                                                </thead>

                                                <tbody id="all_inactive_table_data<?php echo $fetch1->id; ?>">

                                                  <?php

                                                  $all_result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status, k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' GROUP By x.uniqueid");
                                                  if ($total_results == 0) 
                                                  {
                                                    $Error_message1 = "NO RECORDS FOUND.";
                                                  }

                                                  $i = 1;

                                                  while ($fetch = mysqli_fetch_object($all_result)) {
                                                  ?>

                                                    <tr>

                                                      <td><?php echo $i; ?></td>

                                                      <td><?php $date1 = $fetch->month;
                                                          $year = date('Y', strtotime($date1));
                                                          echo $year; ?></td>
                                                      <td> <?php $date2 = $fetch->month;
                                                            $month = date('F', strtotime($date2));
                                                            echo $month; ?></td>

                                                      <td><?php echo $fetch->organisation;  ?></td>

                                                      <td><?php echo $fetch->lname;  ?> </td>

                                                      <td><?php
                                                          $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
                                                          $chkempnoors = mysqli_fetch_object($chkempno);
                                                          echo $chkempnoors->empno;  ?>
                                                      </td>
                                                      <td><?php 
                                                          if ($fetch->approval_status == '2' && $chkempnoors->sumappramount != '0.00') {
                                                            echo $chkempnoors->sumappramount;
                                                          }
                                                          else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
                                                            echo $chkempnoors->sumverifiedamount;
                                                          }else if($fetch->approval_status == '0' && $chkempnoors->sumverifiedamount == '0.00'){
                                                            echo $chkempnoors->sumamount;
                                                          }else if ($fetch->approval_status == '1' && $chkempnoors->sumappramount != '0.00') {
                                                            echo $chkempnoors->sumappramount;
                                                          } else if ($fetch->approval_status == '1' && $chkempnoors->sumappramount == '0.00') {
                                                            echo $chkempnoors->sumamount;
                                                          } else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
                                                            echo $chkempnoors->sumappramount;
                                                          } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount != '0.00') {
                                                            echo $chkempnoors->sumrchkamount;
                                                          } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount == '0.00') {
                                                            echo '0';
                                                          }else {
                                                            echo $chkempnoors->sumamount;
                                                          } ?>
                                                      </td>
                                                      <td>
                                                        <?php
                                                            $stage_no=$fetch->approval_stage;
                                                            $stat = $fetch->approval_status;
                                                            $created_by = $fetch->raise_prsn;
                                                            $project_id='';
                                                            $subproj_id='';
                                                            $request_amount='';
                                                            if(($stat == '0') || ($stat == '2')){
                                                                $url = 'hr/deduction_new/mng_deduction_statement.php';
                                                                $menuid = getMenuById($con,$url);// provide menu id
                                                                $dept_id = getdeptid($con,$_SESSION['ERP_SESS_ID']);
                                                                $data = "Pending for Approval";
                                                                // $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$_SESSION['ERP_SESS_ID']);
                                                            }else {
                                                               $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $stat,'approve_by');
                                                            }
                                                            echo $data;
                                                        ?>
                                                      </td>
                                                      <!-- <td>
                                                        <a href="<?php echo SITE_URL; ?>/basic/hr/view_monthly_deduction_details.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                                        </a>
                                                        <?php if ($fetch->approval_status == '0') { ?>
                                                          <a href="<?php echo SITE_URL; ?>/basic/hr/actionpg_monthly_deduction.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Update</b>
                                                          </a>
                                                        <?php } ?>
                                                      </td> -->
                                                    </tr>
                                                  <?php $i++; } ?>

                                                </tbody>
                                              </table>
                                            </div><!-- All data table_responsive ends-->
                                          </div><!-- All data table panel end-->

                                        <?php // } ?>
                                        <div class="tab-pane fade" id="approve<?php echo $j; ?>">

                                          <div class="panel-heading">
                                            <div class="row">
                                              <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                <form class="" name="search" method="post" action="">
                                                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                    <label for="org_id">Organisation</label>
                                                    <select name="org_id" id="inactive_appr_org_id<?php echo $fetch1->id; ?>" class="form-control">
                                                        <option value="">--Select Organisation--</option>
                                                        <?php
                                                        $eq = "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                                        $efq = mysqli_query($con, $eq);

                                                        while ($egq = mysqli_fetch_object($efq)) {
                                                            echo '<option value="' . $egq->id . '">' . $egq->organisation . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                  </div>
                                                  <div class="col-lg-2">
                                                    <label for="year">Select Year</label>
                                                    <div class='input-group'>
                                                        <input type="year" name="year" id="inactive_appr_year<?php echo $fetch1->id; ?>" class="form-control" placeholder="Select Yr" autocomplete="off">
                                                    </div>
                                                  </div>
                                                  <div class="col-lg-3">
                                                    <label for="month">Select Month</label>
                                                    <select name="month" id="inactive_appr_month<?php echo $fetch1->id; ?>" class="form-control">
                                                          <option value="">--Select Month--</option>
                                                          <option value="01">January</option>
                                                          <option value="02">February</option>
                                                          <option value="03">March</option>
                                                          <option value="04">April</option>
                                                          <option value="05">May</option>
                                                          <option value="06">June</option>
                                                          <option value="07">July</option>
                                                          <option value="08">August</option>
                                                          <option value="09">September</option>
                                                          <option value="10">October</option>
                                                          <option value="11">November</option>
                                                          <option value="12">December</option>
                                                          
                                                      </select>
                                                  </div>
                                                  <div class="col-lg-2">
                                                      <label for="org_id">Location</label>
                                                      <select name="loc_id" id="inactive_appr_loc_id<?php echo $fetch1->id; ?>" class="form-control" >
                                                          <option value="">--Select Location--</option>
                                                          <?php
                                                          $loc = "SELECT * FROM `hr_location` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                                          $locq = mysqli_query($con, $loc);

                                                          while ($locq_rs = mysqli_fetch_object($locq)) {
                                                              echo '<option value="' . $locq_rs->id . '">' . $locq_rs->lname . '</option>';
                                                          }
                                                          ?>
                                                      </select>
                                                  </div>
                                                  <!-- <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                    <label for="emp_no">Employee No.</label>
                                                      <div class="form-group mb-1">
                                                         <input type="number" name="emp_no" id="emp_no" placeholder="Employee No." class="form-control">
                                                      </div>
                                                  </div>
                                                  <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                    <label for="amount">Amount</label>
                                                      <div class="form-group mb-1">
                                                         <input type="number" name="amount" id="amount" placeholder="Amount" class="form-control">
                                                      </div>
                                                  </div> -->
                                                  <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                    <label for=""></label>
                                                      <div class="text-center">
                                                          <input type="button" name="srcbtn" id="Searchallinactiveapprovedata" value="Search" class="btn btn-primary"  onclick="getAllInactiveApproveData(<?php echo $fetch1->id; ?>)">
                                                           <a href="javascript:void(0)" onclick="window.location.reload()" class="btn btn-default">      
                                                              <i class="fa fa-refresh" aria-hidden="true"></i>
                                                          </a>
                                                      </div>
                                                  </div>
                                                  <!-- <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                      <div class="dropdown">
                                                          <span class="table_filtericon mb-1" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                              <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                          </span>

                                                          <div class="dropdown_table1">
                                                              <div class="toggles" id="chkboxDiv1">
                                                                  <label><span>All</span> <input type="checkbox" name="checkAllbox" class="checkAll"></label>
                                                                  <label><span>Slno</span> <input type="checkbox" name="slnocol"></label>
                                                                  <label><span>JR No</span> <input type="checkbox" name="jrno" ></label>
                                                                  <label><span>Job Title</span> <input type="checkbox" name="jrtitle"></label>
                                                                  <label><span>Department</span> <input type="checkbox" name="deptcol"></label>
                                                                  <label><span>Category</span> <input type="checkbox" name="categry"></label>
                                                                  <label><span>Expected CTC</span> <input type="checkbox" name="paygrde"></label>
                                                                  <label><span>Experience</span> <input type="checkbox" name="exprnce"></label>
                                                                  <label><span>Request By</span> <input type="checkbox" name="rqstbycol"></label>
                                                                  <label><span>Status</span> <input type="checkbox" name="stscol"></label>
                                                                  <label><span>Date</span> <input type="checkbox" name="datecol"></label>
                                                                  <label><span>Operation</span> <input type="checkbox" name="oprtn"></label>
                                                              </div>
                                                          </div>
                                                      </div>
                                                  </div> -->
                                                </form>
                                              </div>
                                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                                                <div class="list_icon text-right mr-1">

                                                  <a class="btn btn-social-icon" data-toggle="tooltip" id="apprdatapdfformatinactive<?php echo $fetch1->id; ?>" data-placement="top" title="Download PDF with approve field"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                                  <a class="btn btn-social-icon" id="apprdataexcelformatinactive<?php echo $fetch1->id; ?>" data-table-id="<?php echo $fetch1->id; ?>" data-toggle="tooltip" data-placement="top" title="Download Excel with approve field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                                </div>
                                              </div>
                                            </div> 
                                          </div>

                                          <div class="table-responsive">

                                            <table class="table table-striped apprinact<?php echo $fetch1->id; ?>" id="pending_table<?php echo $fetch1->id; ?>">

                                              <thead>

                                                <tr>

                                                  <th>#</th>

                                                  <th>Year</th>

                                                  <th>Month</th>

                                                  <th>ORG</th>

                                                  <th>Location</th>

                                                  <th>No of Employee</th>

                                                  <th>Amount</th>

                                                  <th>Status</th>

                                                  <!-- <th>Operations</th> -->
                                                </tr>
                                              </thead>

                                              <tbody id="inactive_appr_table_data<?php echo $fetch1->id; ?>">

                                                  <?php
                                                  $SESSID =  $_SESSION['ERP_SESS_ID'];
                                                  $all_result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.raise_prsn,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='1' AND x.raise_prsn='$SESSID' AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' GROUP By x.uniqueid");
                                                  if ($total_results == 0) 
                                                  {
                                                    $Error_message1 = "NO RECORDS FOUND.";
                                                  }

                                                  $i = 1;

                                                  while ($fetch = mysqli_fetch_object($all_result)) {
                                                  ?>

                                                    <tr>

                                                      <td><?php echo $i; ?></td>

                                                      <td><?php $date1 = $fetch->month;
                                                          $year = date('Y', strtotime($date1));
                                                          echo $year; ?></td>
                                                      <td> <?php $date2 = $fetch->month;
                                                            $month = date('F', strtotime($date2));
                                                            echo $month; ?></td>

                                                      <td><?php echo $fetch->organisation;  ?></td>

                                                      <td><?php echo $fetch->lname;  ?> </td>

                                                      <td><?php
                                                          $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
                                                          $chkempnoors = mysqli_fetch_object($chkempno);
                                                          echo $chkempnoors->empno;  ?>
                                                      </td>
                                                      <td><?php 
                                                          if ($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount != '0.00') {
                                                            echo $chkempnoors->sumverifiedamount;
                                                          }  else {
                                                            echo $chkempnoors->sumamount;
                                                          } ?>
                                                      </td>
                                                      <td>
                                                        <?php 
                                                          $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $fetch->approval_status,'approve_by');
                                                          echo $data;
                                                        ?>
                                                      </td>
                                                      <!-- <td>
                                                        <a href="<?php echo SITE_URL; ?>/basic/hr/view_monthly_deduction_details.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                                        </a>
                                                      </td> -->
                                                    </tr>
                                                  <?php $i++; } ?>

                                                </tbody>

                                            </table>

                                          </div><!-- Ending of My Request Table_responsive -->
                                        </div><!-- Ending of Pending Request Table Panel -->
                                        <div class="tab-pane fade" id="reject<?php echo $j; ?>">
                                          
                                          <div class="panel-heading">
                                            <div class="row">
                                              <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                <form class="" name="search" method="post" action="">
                                                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                    <label for="org_id">Organisation</label>
                                                    <select name="org_id" id="inactive_rej_org_id<?php echo $fetch1->id; ?>" class="form-control">
                                                        <option value="">--Select Organisation--</option>
                                                        <?php
                                                        $eq = "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                                        $efq = mysqli_query($con, $eq);

                                                        while ($egq = mysqli_fetch_object($efq)) {
                                                            echo '<option value="' . $egq->id . '">' . $egq->organisation . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                  </div>
                                                  <div class="col-lg-2">
                                                    <label for="year">Select Year</label>
                                                    <div class='input-group'>
                                                        <input type="year" name="year" id="inactive_rej_year<?php echo $fetch1->id; ?>" class="form-control" placeholder="Select Yr" autocomplete="off">
                                                    </div>
                                                  </div>
                                                  <div class="col-lg-3">
                                                    <label for="month">Select Month</label>
                                                    <select name="month" id="inactive_rej_month<?php echo $fetch1->id; ?>" class="form-control">
                                                          <option value="">--Select Month--</option>
                                                          <option value="01">January</option>
                                                          <option value="02">February</option>
                                                          <option value="03">March</option>
                                                          <option value="04">April</option>
                                                          <option value="05">May</option>
                                                          <option value="06">June</option>
                                                          <option value="07">July</option>
                                                          <option value="08">August</option>
                                                          <option value="09">September</option>
                                                          <option value="10">October</option>
                                                          <option value="11">November</option>
                                                          <option value="12">December</option>
                                                          
                                                      </select>
                                                  </div>
                                                  <div class="col-lg-2">
                                                      <label for="org_id">Location</label>
                                                      <select name="loc_id" id="inactive_rej_loc_id<?php echo $fetch1->id; ?>" class="form-control" >
                                                          <option value="">--Select Location--</option>
                                                          <?php
                                                          $loc = "SELECT * FROM `hr_location` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                                          $locq = mysqli_query($con, $loc);

                                                          while ($locq_rs = mysqli_fetch_object($locq)) {
                                                              echo '<option value="' . $locq_rs->id . '">' . $locq_rs->lname . '</option>';
                                                          }
                                                          ?>
                                                      </select>
                                                  </div>
                                                  <!-- <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                    <label for="emp_no">Employee No.</label>
                                                      <div class="form-group mb-1">
                                                         <input type="number" name="emp_no" id="emp_no" placeholder="Employee No." class="form-control">
                                                      </div>
                                                  </div>
                                                  <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                    <label for="amount">Amount</label>
                                                      <div class="form-group mb-1">
                                                         <input type="number" name="amount" id="amount" placeholder="Amount" class="form-control">
                                                      </div>
                                                  </div> -->
                                                  <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                    <label for=""></label>
                                                      <div class="text-center">
                                                          <input type="button" name="srcbtn" id="Searchallinactiverejdata" value="Search" class="btn btn-primary"  onclick="getAllInactiveRejData(<?php echo $fetch1->id; ?>)">
                                                           <a href="javascript:void(0)" onclick="window.location.reload()" class="btn btn-default">      
                                                              <i class="fa fa-refresh" aria-hidden="true"></i>
                                                          </a>
                                                      </div>
                                                  </div>
                                                  <!-- <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                      <div class="dropdown">
                                                          <span class="table_filtericon mb-1" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                              <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                          </span>

                                                          <div class="dropdown_table1">
                                                              <div class="toggles" id="chkboxDiv1">
                                                                  <label><span>All</span> <input type="checkbox" name="checkAllbox" class="checkAll"></label>
                                                                  <label><span>Slno</span> <input type="checkbox" name="slnocol"></label>
                                                                  <label><span>JR No</span> <input type="checkbox" name="jrno" ></label>
                                                                  <label><span>Job Title</span> <input type="checkbox" name="jrtitle"></label>
                                                                  <label><span>Department</span> <input type="checkbox" name="deptcol"></label>
                                                                  <label><span>Category</span> <input type="checkbox" name="categry"></label>
                                                                  <label><span>Expected CTC</span> <input type="checkbox" name="paygrde"></label>
                                                                  <label><span>Experience</span> <input type="checkbox" name="exprnce"></label>
                                                                  <label><span>Request By</span> <input type="checkbox" name="rqstbycol"></label>
                                                                  <label><span>Status</span> <input type="checkbox" name="stscol"></label>
                                                                  <label><span>Date</span> <input type="checkbox" name="datecol"></label>
                                                                  <label><span>Operation</span> <input type="checkbox" name="oprtn"></label>
                                                              </div>
                                                          </div>
                                                      </div>
                                                  </div> -->
                                                </form>
                                              </div>
                                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                                                <div class="list_icon text-right mr-1">

                                                  <a class="btn btn-social-icon" data-toggle="tooltip" id="rejectdatapdfformatinactive<?php echo $fetch1->id; ?>" data-placement="top" title="Download PDF with all field"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                                  <a class="btn btn-social-icon" id="rejectdataexcelformatinactive<?php echo $fetch1->id; ?>" data-table-id="<?php echo $fetch1->id; ?>" data-toggle="tooltip" data-placement="top" title="Download Excel with reject field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                                </div>
                                              </div>
                                            </div> 
                                          </div>

                                          <div class="table-responsive">

                                            <table class="table table-striped rejinact<?php echo $fetch1->id; ?>" id="reject_table<?php echo $fetch1->id; ?>">

                                              <thead>

                                                <tr>

                                                  <th>#</th>

                                                  <th>Year</th>

                                                  <th>Month</th>

                                                  <th>ORG</th>

                                                  <th>Location</th>

                                                  <th>No of Employee</th>

                                                  <th>Amount</th>

                                                  <th>Status</th>

                                                  <!-- <th>Operations</th> -->
                                                </tr>
                                              </thead>

                                              <tbody id="inactive_rej_table_data<?php echo $fetch1->id; ?>">

                                                  <?php
                                                  $all_result = mysqli_query($con, "SELECT x.id,x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.raise_prsn,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='6' AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' GROUP By x.uniqueid");
                                                  if ($total_results == 0) 
                                                  {
                                                    $Error_message1 = "NO RECORDS FOUND.";
                                                  }

                                                  $i = 1;

                                                  while ($fetch = mysqli_fetch_object($all_result)) {
                                                  ?>

                                                    <tr>

                                                      <td><?php echo $i; ?></td>

                                                      <td><?php $date1 = $fetch->month;
                                                          $year = date('Y', strtotime($date1));
                                                          echo $year; ?></td>
                                                      <td> <?php $date2 = $fetch->month;
                                                            $month = date('F', strtotime($date2));
                                                            echo $month; ?></td>

                                                      <td><?php echo $fetch->organisation;  ?></td>

                                                      <td><?php echo $fetch->lname;  ?> </td>

                                                      <td><?php
                                                          $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
                                                          $chkempnoors = mysqli_fetch_object($chkempno);
                                                          echo $chkempnoors->empno;  ?>
                                                      </td>
                                                      <td><?php 
                                                          if ($fetch->approval_status == '6' && $chkempnoors->sumverifiedamount != '0.00') {
                                                            echo $chkempnoors->sumverifiedamount;
                                                          } else {
                                                            echo $chkempnoors->sumamount;
                                                          } ?>
                                                      </td>
                                                      <td>
                                                        <?php
                                                            $stat = $fetch->approval_status;
                                                            
                                                               $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $stat,'approve_by');
                                                            
                                                            echo $data;
                                                        ?>
                                                      </td>
                                                      <!-- <td>
                                                        <a href="<?php echo SITE_URL; ?>/basic/hr/view_monthly_deduction_details.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                                        </a>
                                                      </td> -->
                                                    </tr>
                                                  <?php $i++; } ?>

                                                </tbody>

                                            </table>

                                          </div><!-- Ending of My Request Table_responsive -->
                                        </div>
                                      </div><!-- Tab Contentof 2nd panel Ends-->

                                      <?php } ?>
                                    </div>

                                </div><!-- panel body of 2nd panel ends-->

                            </div><!--Col-12 of 2nd panel box-->

                          </div><!--Ending of panel box--> <!-- All Request Tables - call -->
                          <script>
                            $(document).ready(function() {

                              $('#all_table<?php echo $fetch1->id; ?>').DataTable({

                                "dom": '<"pull-left"l><"pull-right"f>tip'
                              });
                              $('#pending_table<?php echo $fetch1->id; ?>').DataTable({
                                "dom": '<"pull-left"l><"pull-right"f>tip'
                              });
                              $('#reject_table<?php echo $fetch1->id; ?>').DataTable({
                                "dom": '<"pull-left"l><"pull-right"f>tip'
                              });
                              $('#inactive_all<?php echo $fetch1->id; ?>').DataTable({
                                "dom": '<"pull-left"l><"pull-right"f>tip'
                              });
                            })
                          </script>
                          <!-- all search tab filter start-->
                            <script>
                            // for active tab 
                              function getAllData(table_id){
                                var org_id = $("#org_id"+table_id).val();
                                var year = $("#year"+table_id).val();
                                var month = $("#month"+table_id).val();
                                var loc_id = $("#loc_id"+table_id).val();
                                var emp_no = $("#emp_no"+table_id).val();
                                var amount = $("#amount"+table_id).val();
                                $.ajax({
                                  type: 'POST',
                                  url: 'fetch_deduction_search_data.php',
                                  data: {action: "getFltrList",table_id: table_id,org_id: org_id,year: year,month: month,loc_id: loc_id,emp_no: emp_no,amount: amount},
                                    success: function(response) {
                                    $('#all_table_data'+table_id).html(response);
                                  }
                                });
                              }
                            // for inactive tab
                              function getAllInactiveData(table_id){
                                var inactive_org_id = $("#inactive_org_id"+table_id).val();
                                var inactive_year = $("#inactive_year"+table_id).val();
                                var inactive_month = $("#inactive_month"+table_id).val();
                                var inactive_loc_id = $("#inactive_loc_id"+table_id).val();
                                var inactive_emp_no = $("#inactive_emp_no"+table_id).val();
                                var inactive_amount = $("#inactive_amount"+table_id).val();
                                $.ajax({
                                  type: 'POST',
                                  url: 'fetch_deduction_search_data.php',
                                  data: {action: "getFltrInactiveList",table_id: table_id,inactive_org_id: inactive_org_id,inactive_year: inactive_year,inactive_month: inactive_month,inactive_loc_id: inactive_loc_id,inactive_emp_no: inactive_emp_no,inactive_amount: inactive_amount},
                                    success: function(response) {
                                    $('#all_inactive_table_data'+table_id).html(response);
                                  }
                                });
                              }  

                            </script>
                          <!-- all search tab filter end-->

                          <!-- approve search tab filter start-->
                            <script>
                              // for active tab
                                function getAllApprovedData(appr_table_id){
                                  var appr_org_id = $("#appr_org_id"+appr_table_id).val();
                                  var appr_year = $("#appr_year"+appr_table_id).val();
                                  var appr_month = $("#appr_month"+appr_table_id).val();
                                  var appr_loc_id = $("#appr_loc_id"+appr_table_id).val();
                                  var appr_emp_no = $("#appr_emp_no"+appr_table_id).val();
                                  var appr_amount = $("#appr_amount"+appr_table_id).val();
                                  $.ajax({
                                    type: 'POST',
                                    url: 'fetch_deduction_search_data.php',
                                    data: {action: "getApprFltrList",appr_table_id: appr_table_id,appr_org_id: appr_org_id,appr_year: appr_year,appr_month: appr_month,appr_loc_id: appr_loc_id,appr_emp_no: appr_emp_no,appr_amount: appr_amount},
                                      success: function(response) {
                                      $('#appr_table_data'+appr_table_id).html(response);
                                    }
                                  });
                                }

                              // for inactive tab 
                                function getAllInactiveApproveData(inactv_appr_table_id){
                                var inactive_appr_org_id = $("#inactive_appr_org_id"+inactv_appr_table_id).val();
                                var inactive_appr_year = $("#inactive_appr_year"+inactv_appr_table_id).val();
                                var inactive_appr_month = $("#inactive_appr_month"+inactv_appr_table_id).val();
                                var inactive_appr_loc_id = $("#inactive_appr_loc_id"+inactv_appr_table_id).val();
                                var inactive_appr_emp_no = $("#inactive_appr_emp_no"+inactv_appr_table_id).val();
                                var inactive_appr_amount = $("#inactive_appr_amount"+inactv_appr_table_id).val();
                                $.ajax({
                                  type: 'POST',
                                  url: 'fetch_deduction_search_data.php',
                                  data: {action: "getApprInactiveFltrList",inactv_appr_table_id: inactv_appr_table_id,inactive_appr_org_id: inactive_appr_org_id,inactive_appr_year: inactive_appr_year,inactive_appr_month: inactive_appr_month,inactive_appr_loc_id: inactive_appr_loc_id,inactive_appr_emp_no: inactive_appr_emp_no,inactive_appr_amount: inactive_appr_amount},
                                    success: function(response) {
                                    $('#inactive_appr_table_data'+inactv_appr_table_id).html(response);
                                  }
                                });
                              }
                            </script>
                          <!-- approve search tab filter end-->

                          <!-- approve search tab filter start-->
                            <script>
                              // for active tab
                              function getAllRejectData(rej_table_id){
                                var rej_org_id = $("#rej_org_id"+rej_table_id).val();
                                var rej_year = $("#rej_year"+rej_table_id).val();
                                var rej_month = $("#rej_month"+rej_table_id).val();
                                var rej_loc_id = $("#rej_loc_id"+rej_table_id).val();
                                var rej_emp_no = $("#rej_emp_no"+rej_table_id).val();
                                var rej_amount = $("#rej_amount"+rej_table_id).val();
                                $.ajax({
                                  type: 'POST',
                                  url: 'fetch_deduction_search_data.php',
                                  data: {action: "getRejFltrList",rej_table_id: rej_table_id,rej_org_id: rej_org_id,rej_year: rej_year,rej_month: rej_month,rej_loc_id: rej_loc_id,rej_emp_no: rej_emp_no,rej_amount: rej_amount},
                                    success: function(response) {
                                    $('#rej_table_data'+rej_table_id).html(response);
                                  }
                                });
                              }
                                
                              // for inactive tab
                              function getAllInactiveRejData(inactv_rej_table_id){
                                var inactive_rej_org_id = $("#inactive_rej_org_id"+inactv_rej_table_id).val();
                                var inactive_rej_year = $("#inactive_rej_year"+inactv_rej_table_id).val();
                                var inactive_rej_month = $("#inactive_rej_month"+inactv_rej_table_id).val();
                                var inactive_rej_loc_id = $("#inactive_rej_loc_id"+inactv_rej_table_id).val();
                                var inactive_rej_emp_no = $("#inactive_rej_emp_no"+inactv_rej_table_id).val();
                                var inactive_rej_amount = $("#inactive_rej_amount"+inactv_rej_table_id).val();
                                $.ajax({
                                  type: 'POST',
                                  url: 'fetch_deduction_search_data.php',
                                  data: {action: "getRejInactiveFltrList",inactv_rej_table_id: inactv_rej_table_id,inactive_rej_org_id: inactive_rej_org_id,inactive_rej_year: inactive_rej_year,inactive_rej_month: inactive_rej_month,inactive_rej_loc_id: inactive_rej_loc_id,inactive_rej_emp_no: inactive_rej_emp_no,inactive_rej_amount: inactive_rej_amount},
                                    success: function(response) {
                                    $('#inactive_rej_table_data'+inactv_rej_table_id).html(response);
                                  }
                                });
                              }
                            </script>
                          <!-- approve search tab filter end-->

                          <script>
                            $(document).ready(function () {
                                var table_excel_id = '<?php echo $fetch1->id ;?>';
                                var deduction_type = '<?php echo $fetch1->deduction_type ; ?>';

                              // all excel report for active tab

                              $('#dataexcelformat'+table_excel_id).click(function(){
                                  $("#all_table"+table_excel_id).table2excel({
                                      exclude: ".oprtn",
                                      name: "Data",
                                      filename: deduction_type + "_deduction_all_data",
                                  });
                                  location.reload(true);
                              });
                              $('#datapdfformat'+table_excel_id).click(function(){
                                  $('.oprtn').hide();

                                  var divToPrint = document.getElementById("all_table"+table_excel_id);
                                  newWin = window.open("");
                                  newWin.document.write(divToPrint.outerHTML);
                                  newWin.print();
                                  newWin.close();
                                  location.reload(true);
                              });
                              // all excel report for inactive tab  

                              $('#dataexcelformatinactive'+table_excel_id).click(function(){
                                  $(".allinact"+table_excel_id).table2excel({
                                      name: "Data",
                                      filename: deduction_type + "_deduction_all_inactive_data",
                                  });
                                  location.reload(true);
                              });
                              $('#datapdfformatinactive'+table_excel_id).click(function(){

                                  var divToPrint = document.getElementById("all_table"+table_excel_id);
                                  newWin = window.open("");
                                  newWin.document.write(divToPrint.outerHTML);
                                  newWin.print();
                                  newWin.close();
                                  location.reload(true);
                              });
                              // approve excel report for active tab

                              $('#apprdataexcelformat'+table_excel_id).click(function(){
                                  $("#pending_table"+table_excel_id).table2excel({
                                      exclude: ".oprtn",
                                      name: "Data",
                                      filename: deduction_type + "_deduction_approve_data",
                                  });
                                  location.reload(true);
                              });
                              $('#apprdatapdfformat'+table_excel_id).click(function(){
                                  $('.oprtn').hide();

                                  var divToPrint = document.getElementById("pending_table"+table_excel_id);
                                  newWin = window.open("");
                                  newWin.document.write(divToPrint.outerHTML);
                                  newWin.print();
                                  newWin.close();
                                  location.reload(true);
                              });
                              // approve excel report for inactive tab

                              $('#apprdataexcelformatinactive'+table_excel_id).click(function(){
                                  $(".apprinact"+table_excel_id).table2excel({
                                      name: "Data",
                                      filename: deduction_type + "_deduction_approve_inactive_data",
                                  });
                                  location.reload(true);
                              });
                              $('#apprdatapdfformatinactive'+table_excel_id).click(function(){

                                  var divToPrint = document.getElementById("pending_table"+table_excel_id);
                                  newWin = window.open("");
                                  newWin.document.write(divToPrint.outerHTML);
                                  newWin.print();
                                  newWin.close();
                                  location.reload(true);
                              });
                              // reject excel report for active tab

                              $('#rejectdataexcelformat'+table_excel_id).click(function(){
                                  $("#reject_table"+table_excel_id).table2excel({
                                      exclude: ".oprtn",
                                      name: "Data",
                                      filename: deduction_type + "_deduction_reject_data",
                                  });
                                  location.reload(true);
                              });
                              $('#rejectdatapdfformat'+table_excel_id).click(function(){
                                  $('.oprtn').hide();

                                  var divToPrint = document.getElementById("reject_table"+table_excel_id);
                                  newWin = window.open("");
                                  newWin.document.write(divToPrint.outerHTML);
                                  newWin.print();
                                  newWin.close();
                                  location.reload(true);
                              });
                              // reject excel report for inactive tab

                              $('#rejectdataexcelformatinactive'+table_excel_id).click(function(){
                                  $(".rejinact"+table_excel_id).table2excel({
                                      name: "Data",
                                      filename: deduction_type + "_deduction_reject_inactive_data",
                                  });
                                  location.reload(true);
                              });
                              $('#rejectdatapdfformatinactive'+table_excel_id).click(function(){

                                  var divToPrint = document.getElementById("reject_table"+table_excel_id);
                                  newWin = window.open("");
                                  newWin.document.write(divToPrint.outerHTML);
                                  newWin.print();
                                  newWin.close();
                                  location.reload(true);
                              });

                            });
                          </script>

                        <?php $j++; } ?>

                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div> 
      </form>
      <p style="padding-top:20px;">&nbsp;</p>
    </div>
  </div>

  <center><?php require_once('../../new_footer.php'); ?></center>
        

  


</body>

</html>