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
                      <h5 class="fw-bolder m-0 pt-1 text-center">Deduction Management</h5>
                      <marquee><p class="mb-0 text-danger">Deduction Management || Deduction Management</p></marquee>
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

                            //$(this).closest('li').addClass('active');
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
                                    <ul class="nav nav-tabs">
                                        <li class="active"><a href="#all<?php echo $j; ?>" data-toggle="tab"><b>My Pending</b></a>
                                        </li> 
                                        <li><a href="#recheck<?php echo $j; ?>" data-toggle="tab"><b>Recheck</b></a>
                                        </li>
                                        <li><a href="#hold<?php echo $j; ?>" data-toggle="tab"><b>Hold</b></a>
                                        </li>
                                    </ul>

                                    <div class="panel-body">
                                      <?php if ($fetch1->status == "1") { ?>
                                        <div class="tab-content"><!-- Tab content of 2nd pannel -->

                                          <div class="tab-pane fade in active" id="all<?php echo $j; ?>">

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
                                                              <input type="button" name="srcbtn" id="Searchallpendingdata" value="Search" class="btn btn-primary"  onclick="getAllPendingData(<?php echo $fetch1->id; ?>)">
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

                                                      <a class="btn btn-social-icon" data-toggle="tooltip" id="datapdfformat<?php echo $fetch1->id; ?>" data-placement="top" title="Download PDF with pending field"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                                      <a class="btn btn-social-icon" id="dataexcelformat<?php echo $fetch1->id; ?>" data-table-id="<?php echo $fetch1->id; ?>" data-toggle="tooltip" data-placement="top" title="Download Excel with pending field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                                    </div>
                                                  </div>
                                                </div> 
                                            </div>

                                            <div class="table-responsive"><!-- All data table_responsive-->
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

                                                <tbody id="pending_table_data<?php echo $fetch1->id; ?>">

                                                  <?php

                                                  $all_result = mysqli_query($con, "SELECT x.*,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' GROUP BY x.uniqueid");
                                                  if ($total_results == 0) // Set For Record Not Found 

                                                  {

                                                    $Error_message1 = "NO RECORDS FOUND.";
                                                  }

                                                  $i = 1;
                                                  while ($fetch = mysqli_fetch_object($all_result)) {
                                                    $url = 'hr/deduction_new/mng_deduction_statement.php';
                                                    $menuid = getMenuById($con,$url);
                                                    $stage_no=$fetch->approval_stage;
                                                    $stat = $fetch->approval_status;
                                                    $createddate = $fetch->created_on;
                                                    $created_by=$fetch->raise_prsn;
                                                    $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
                                                    $getapproval=mysqli_fetch_object($approval_sqry);
                                                    $parent_id = $getapproval->id;
                                                    $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                                                    $stage_number = mysqli_num_rows($approval_sqrydtls1);
                                                    if($stage_number==0){
                                                        $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                                                        $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                                                        $dtls_emp_type = $getapproval_final->emp_type;

                                                    }else{
                                                        $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                                                        $getapproval_emp=mysqli_fetch_object($approval_emp);
                                                        $dtls_emp_type = $getapproval_emp->emp_type;

                                                    }
                                                    $dept_id=getdeptid($con,$created_by);
                                                    $prj_id=$subprj_id=$requestamt='';
                                                    $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
                                                    $appr_arr=explode(",",$approvar);
                                                    $emp_id = $_SESSION['ERP_SESS_ID'];
                                                    if(in_array($emp_id,$appr_arr)){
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
                                                      <td>
                                                        <?php
                                                          if ($fetch->approval_status == '0' ) {
                                                            echo $chkempnoors->sumamount;
                                                          } else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount != '0.00') {
                                                            echo $chkempnoors->sumverifiedamount;
                                                          }else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
                                                            echo $chkempnoors->sumamount;
                                                          } else if ($fetch->approval_status == '2' && $chkempnoors->sumappramount != '0.00') {
                                                            echo $chkempnoors->sumappramount;
                                                          }  else {
                                                            echo $chkempnoors->sumamount;
                                                          } 
                                                        ?>
                                                      </td>
                                                      <td>
                                                        <?php
                                                            $stage_no=$fetch->approval_stage;
                                                            $stat = $fetch->approval_status;
                                                            $created_by = $fetch->raise_prsn;
                                                            $project_id = $subproj_id = $request_amount = '';
                                                            if(($stat == '0') || ($stat == '2')){
                                                                $url = 'hr/deduction_new/mng_deduction_statement.php';
                                                                $menuid = getMenuById($con,$url);// provide menu id
                                                                $dept_id = getdeptid($con,$created_by);
                                                                $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
                                                            }
                                                            echo $data;
                                                        ?>
                                                      </td>
                                                      <td class="oprtn">
                                                        <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/approve_deduction.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch->deduction_id; ?>&stage=<?php echo $stage_no; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                                        </a>
                                                      </td>
                                                    </tr>
                                                  <?php } $i++;
                                                  } ?>

                                                </tbody>
                                              </table>
                                            </div><!-- All data table_responsive ends-->
                                          </div><!-- All data table panel end-->

                                          <div class="tab-pane fade" id="recheck<?php echo $j; ?>">
                                            
                                            <div class="panel-heading">
                                                <div class="row">
                                                  <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                    <form class="" name="search" method="post" action="">
                                                      <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                        <label for="org_id">Organisation</label>
                                                        <select name="org_id" id="rchk_org_id<?php echo $fetch1->id; ?>" class="form-control">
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
                                                            <input type="year" name="year" id="rchk_year<?php echo $fetch1->id; ?>" class="form-control" placeholder="Select Yr" autocomplete="off">
                                                        </div>
                                                      </div>
                                                      <div class="col-lg-3">
                                                        <label for="month">Select Month</label>
                                                        <select name="month" id="rchk_month<?php echo $fetch1->id; ?>" class="form-control">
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
                                                          <select name="loc_id" id="rchk_loc_id<?php echo $fetch1->id; ?>" class="form-control" >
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
                                                              <input type="button" name="srcbtn" id="Searchallrecheckdata" value="Search" class="btn btn-primary"  onclick="getAllRecheckData(<?php echo $fetch1->id; ?>)">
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

                                                      <a class="btn btn-social-icon" data-toggle="tooltip" id="recheckdatapdfformat<?php echo $fetch1->id; ?>" data-placement="top" title="Download PDF with recheck field"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                                      <a class="btn btn-social-icon" id="recheckdataexcelformat<?php echo $fetch1->id; ?>" data-table-id="<?php echo $fetch1->id; ?>" data-toggle="tooltip" data-placement="top" title="Download Excel with recheck field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                                    </div>
                                                  </div>
                                                </div> 
                                            </div>

                                            <div class="table-responsive">

                                              <table class="table table-striped" id="recheck_table<?php echo $fetch1->id; ?>">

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

                                                <tbody id="recheck_table_data<?php echo $fetch1->id; ?>">

                                                  <?php

                                                    $result2 = mysqli_query($con, "SELECT x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.raise_prsn, k.lname,l.organisation FROM hr_monthly_deduction_test x, hr_location k, prj_organisation l WHERE x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' AND x.approval_status='3' AND x.status <> '0' GROUP By x.uniqueid");
                                                  
                                                 $total_results2 = mysqli_num_rows($result2);
                                                  if ($total_results2 == 0) // Set For Record Not Found 

                                                  {

                                                    $Error_message3 = "NO RECORDS FOUND.";
                                                  }
                                                  $i = 1;
                                                  while ($fetchpendingtab = mysqli_fetch_object($result2)) {
                                                  ?>

                                                    <tr>

                                                      <td><?php echo $i; ?></td>

                                                      <td><?php $date1 = $fetchpendingtab->month;
                                                          $year = date('Y', strtotime($date1));
                                                          echo $year; ?></td>
                                                      <td> <?php $date2 = $fetchpendingtab->month;
                                                            $month = date('F', strtotime($date2));
                                                            echo $month; ?></td>

                                                      <td><?php echo $fetchpendingtab->organisation;  ?></td>

                                                      <td><?php echo $fetchpendingtab->lname;  ?> </td>

                                                      <td><?php
                                                          $chkempno1 = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetchpendingtab->uniqueid'");
                                                          $chkempnoors1 = mysqli_fetch_object($chkempno1);
                                                          echo $chkempnoors1->empno;  ?> </td>
                                                      <td><?php
                                                          if ($fetchpendingtab->approval_status == '3' && $chkempnoors1->sumrchkamount != '0.00') {
                                                            echo $chkempnoors1->sumrchkamount;
                                                          } ?></td>
                                                      <td><?php echo 'Pending for recheck';?> </td>
                                                        <td class="oprtn">
                                                          <?php if($fetchpendingtab->raise_prsn == $_SESSION['ERP_SESS_ID']){ ?>
                                                            <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/actionpg_monthly_deduction.php?month=<?php echo $fetchpendingtab->month; ?>& org=<?php echo $fetchpendingtab->org_id; ?> & loc=<?php echo $fetchpendingtab->loc_id; ?> & ddoc_type=<?php echo $fetchpendingtab->deduction_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Recheck</b>
                                                            </a>
                                                          <?php } else { ?>
                                                            <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/view_monthly_deduction_details.php?month=<?php echo $fetchpendingtab->month; ?>& org=<?php echo $fetchpendingtab->org_id; ?> & loc=<?php echo $fetchpendingtab->loc_id; ?> & ddoc_type=<?php echo $fetchpendingtab->deduction_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                                            </a>
                                                          <?php } ?>
                                                        </td>
                                                    </tr> <?php $i++;
                                                        } ?>
                                                  
                                                </tbody>

                                              </table>

                                            </div><!-- Ending of My Request Table_responsive -->
                                          </div><!-- Ending of Pending Request Table Panel -->

                                          <div class="tab-pane fade" id="hold<?php echo $j; ?>">

                                            <div class="panel-heading">
                                                <div class="row">
                                                  <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                    <form class="" name="search" method="post" action="">
                                                      <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                        <label for="org_id">Organisation</label>
                                                        <select name="org_id" id="hold_org_id<?php echo $fetch1->id; ?>" class="form-control">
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
                                                            <input type="year" name="year" id="hold_year<?php echo $fetch1->id; ?>" class="form-control" placeholder="Select Yr" autocomplete="off">
                                                        </div>
                                                      </div>
                                                      <div class="col-lg-3">
                                                        <label for="month">Select Month</label>
                                                        <select name="month" id="hold_month<?php echo $fetch1->id; ?>" class="form-control">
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
                                                          <select name="loc_id" id="hold_loc_id<?php echo $fetch1->id; ?>" class="form-control" >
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
                                                              <input type="button" name="srcbtn" id="Searchallholddata" value="Search" class="btn btn-primary"  onclick="getAllHoldData(<?php echo $fetch1->id; ?>)">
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

                                                      <a class="btn btn-social-icon" data-toggle="tooltip" id="holddatapdfformat<?php echo $fetch1->id; ?>" data-placement="top" title="Download PDF with hold field"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                                      <a class="btn btn-social-icon" id="holddataexcelformat<?php echo $fetch1->id; ?>" data-table-id="<?php echo $fetch1->id; ?>" data-toggle="tooltip" data-placement="top" title="Download Excel with hold field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                                    </div>
                                                  </div>
                                                </div> 
                                            </div>

                                            <div class="table-responsive">

                                              <table class="table table-striped" id="hold_table<?php echo $fetch1->id; ?>">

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

                                                <tbody id="hold_table_data<?php echo $fetch1->id; ?>">

                                                  <?php
                                                  $sessid = $_SESSION['ERP_SESS_ID'];
                                                  
                                                    $result2 = mysqli_query($con, "SELECT x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='4' AND x.approve_by='$sessid' AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' GROUP BY x.uniqueid");
                                                  
                                                 $total_results2 = mysqli_num_rows($result2);
                                                  if ($total_results2 == 0) // Set For Record Not Found 

                                                  {

                                                    $Error_message3 = "NO RECORDS FOUND.";
                                                  }
                                                  $i = 1;
                                                  while ($fetchholdtab = mysqli_fetch_object($result2)) {
                                                  ?>

                                                    <tr>

                                                      <td><?php echo $i; ?></td>

                                                      <td><?php $date1 = $fetchholdtab->month;
                                                          $year = date('Y', strtotime($date1));
                                                          echo $year; ?></td>
                                                      <td> <?php $date2 = $fetchholdtab->month;
                                                            $month = date('F', strtotime($date2));
                                                            echo $month; ?></td>

                                                      <td><?php echo $fetchholdtab->organisation;  ?></td>

                                                      <td><?php echo $fetchholdtab->lname;  ?> </td>

                                                      <td><?php
                                                          $chkempno1 = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetchholdtab->uniqueid'");
                                                          $chkempnoors1 = mysqli_fetch_object($chkempno1);

                                                          echo $chkempnoors1->empno;  ?> </td>
                                                      <td><?php
                                                          if ($fetchholdtab->approval_status == '4' && $chkempnoors1->sumverifiedamount !='0.00') {
                                                            echo $chkempnoors1->sumverifiedamount;
                                                          } else{
                                                             echo $chkempnoors1->sumamount;
                                                          }?></td>
                                                      <td><?php
                                                              $stat = $fetchholdtab->approval_status;
                                                              $data = 'Pending for hold';
                                                                 //$data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch1->id, $stat,'approve_by');
                                                              
                                                              echo $data;
                                                          ?> </td>
                                                        <td class="oprtn">
                                                            <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/approve_deduction.php?month=<?php echo $fetchholdtab->month; ?>&org=<?php echo $fetchholdtab->org_id; ?>&loc=<?php echo $fetchholdtab->loc_id; ?>&ddoc_type=<?php echo $fetchholdtab->deduction_id; ?>&stage=<?php echo $stage_no; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                                          </a>
                                                        </td>
                                                    </tr> <?php $i++;
                                                        } ?>
                                                  
                                                </tbody>

                                              </table>

                                            </div><!-- Ending of My Request Table_responsive -->
                                          </div>
                                        </div><!-- Tab Contentof 2nd panel Ends-->
                                      <?php } else { ?>

                                      <div class="tab-content"><!-- Tab content of 2nd pannel -->

                                          <div class="tab-pane fade in active" id="all<?php echo $j; ?>"><!-- All data table panel start-->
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
                                                            <input type="button" name="srcbtn" id="Searchallinactivependingdata" value="Search" class="btn btn-primary" onclick="getAllInactivePendingData(<?php echo $fetch1->id; ?>)">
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

                                                      <a class="btn btn-social-icon" data-toggle="tooltip" id="datapdfformatinactive<?php echo $fetch1->id; ?>" data-placement="top" title="Download PDF with pending field"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                                      <a class="btn btn-social-icon" id="dataexcelformatinactive<?php echo $fetch1->id; ?>" data-table-id="<?php echo $fetch1->id; ?>" data-toggle="tooltip" data-placement="top" title="Download Excel with pending field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                                    </div>
                                                  </div>
                                                </div> 
                                            </div>
                                            <div class="table-responsive"><!-- All data table_responsive-->
                                              <table class="table table-striped allinact<?php echo $fetch1->id; ?>" id="pending_table<?php echo $fetch1->id; ?>">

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

                                                <tbody id="pending_inactive_table_data<?php echo $fetch1->id; ?>">

                                                  <?php

                                                  $all_result = mysqli_query($con, "SELECT x.*,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' GROUP BY x.uniqueid");
                                                  if ($total_results == 0) // Set For Record Not Found 

                                                  {

                                                    $Error_message1 = "NO RECORDS FOUND.";
                                                  }

                                                  $i = 1;
                                                  while ($fetch = mysqli_fetch_object($all_result)) {
                                                    $url = 'hr/deduction_new/mng_deduction_statement.php';
                                                    $menuid = getMenuById($con,$url);
                                                    $stage_no=$fetch->approval_stage;
                                                    $stat = $fetch->approval_status;
                                                    $createddate = $fetch->created_on;
                                                    $created_by=$fetch->raise_prsn;
                                                    $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
                                                    $getapproval=mysqli_fetch_object($approval_sqry);
                                                    $parent_id = $getapproval->id;
                                                    $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                                                    $stage_number = mysqli_num_rows($approval_sqrydtls1);
                                                    if($stage_number==0){
                                                        $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                                                        $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                                                        $dtls_emp_type = $getapproval_final->emp_type;

                                                    }else{
                                                        $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                                                        $getapproval_emp=mysqli_fetch_object($approval_emp);
                                                        $dtls_emp_type = $getapproval_emp->emp_type;

                                                    }
                                                    $dept_id=getdeptid($con,$created_by);
                                                    $prj_id=$subprj_id=$requestamt='';
                                                    $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
                                                    $appr_arr=explode(",",$approvar);
                                                    $emp_id = $_SESSION['ERP_SESS_ID'];
                                                    if(in_array($emp_id,$appr_arr)){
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
                                                      <td>
                                                        <?php
                                                          if ($fetch->approval_status == '0' ) {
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
                                                      <td>
                                                        <?php
                                                            $stage_no=$fetch->approval_stage;
                                                            $stat = $fetch->approval_status;
                                                            $created_by = $fetch->raise_prsn;
                                                            $project_id = $subproj_id = $request_amount = '';
                                                            if(($stat == '0') || ($stat == '2')){
                                                                $url = 'hr/deduction_new/mng_deduction_statement.php';
                                                                $menuid = getMenuById($con,$url);// provide menu id
                                                                $dept_id = getdeptid($con,$created_by);
                                                                $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
                                                            }
                                                            echo $data;
                                                        ?>
                                                      </td>
                                                      <!-- <td>
                                                        <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/approve_deduction.php?month=<?php echo $fetch->month; ?>&org=<?php echo $fetch->org_id; ?>&loc=<?php echo $fetch->loc_id; ?>&ddoc_type=<?php echo $fetch->deduction_id; ?>&stage=<?php echo $stage_no; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                                        </a>
                                                      </td> -->
                                                    </tr>
                                                  <?php } $i++;
                                                  } ?>

                                                </tbody>
                                              </table>
                                            </div><!-- All data table_responsive ends-->
                                          </div><!-- All data table panel end-->

                                          <div class="tab-pane fade" id="recheck<?php echo $j; ?>">
                                            <!--Pending Request Table Panel_responsive start-->
                                            <div class="panel-heading">
                                                <div class="row">
                                                  <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                    <form class="" name="search" method="post" action="">
                                                      <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                        <label for="org_id">Organisation</label>
                                                        <select name="org_id" id="inactive_rchk_org_id<?php echo $fetch1->id; ?>" class="form-control">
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
                                                            <input type="year" name="year" id="inactive_rchk_year<?php echo $fetch1->id; ?>" class="form-control" placeholder="Select Yr" autocomplete="off">
                                                        </div>
                                                      </div>
                                                      <div class="col-lg-3">
                                                        <label for="month">Select Month</label>
                                                        <select name="month" id="inactive_rchk_month<?php echo $fetch1->id; ?>" class="form-control">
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
                                                          <select name="loc_id" id="inactive_rchk_loc_id<?php echo $fetch1->id; ?>" class="form-control" >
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
                                                              <input type="button" name="srcbtn" id="Searchallrecheckdata" value="Search" class="btn btn-primary"  onclick="getAllInactiveRecheckData(<?php echo $fetch1->id; ?>)">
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

                                                      <a class="btn btn-social-icon" data-toggle="tooltip" id="recheckdatapdfformatinactive<?php echo $fetch1->id; ?>" data-placement="top" title="Download PDF with recheck field"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                                      <a class="btn btn-social-icon" id="recheckdataexcelformatinactive<?php echo $fetch1->id; ?>" data-table-id="<?php echo $fetch1->id; ?>" data-toggle="tooltip" data-placement="top" title="Download Excel with recheck field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                                    </div>
                                                  </div>
                                                </div> 
                                            </div>
                                            <div class="table-responsive">

                                              <table class="table table-striped rchkinact<?php echo $fetch1->id; ?>" id="recheck_table<?php echo $fetch1->id; ?>">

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

                                                <tbody id="recheck_inactive_table_data<?php echo $fetch1->id; ?>">

                                                  <?php

                                                    $result2 = mysqli_query($con, "SELECT x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.raise_prsn, k.lname,l.organisation FROM hr_monthly_deduction_test x, hr_location k, prj_organisation l WHERE x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' AND x.approval_status='3' AND x.status <> '0' GROUP By x.uniqueid");
                                                  
                                                 $total_results2 = mysqli_num_rows($result2);
                                                  if ($total_results2 == 0) // Set For Record Not Found 

                                                  {

                                                    $Error_message3 = "NO RECORDS FOUND.";
                                                  }
                                                  $i = 1;
                                                  while ($fetchpendingtab = mysqli_fetch_object($result2)) {
                                                  ?>

                                                    <tr>

                                                      <td><?php echo $i; ?></td>

                                                      <td><?php $date1 = $fetchpendingtab->month;
                                                          $year = date('Y', strtotime($date1));
                                                          echo $year; ?></td>
                                                      <td> <?php $date2 = $fetchpendingtab->month;
                                                            $month = date('F', strtotime($date2));
                                                            echo $month; ?></td>

                                                      <td><?php echo $fetchpendingtab->organisation;  ?></td>

                                                      <td><?php echo $fetchpendingtab->lname;  ?> </td>

                                                      <td><?php
                                                          $chkempno1 = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetchpendingtab->uniqueid'");
                                                          $chkempnoors1 = mysqli_fetch_object($chkempno1);
                                                          echo $chkempnoors1->empno;  ?> </td>
                                                      <td><?php
                                                          if ($fetchpendingtab->approval_status == '3' && $chkempnoors1->sumrchkamount != '0.00') {
                                                            echo $chkempnoors1->sumrchkamount;
                                                          } ?></td>
                                                      <td><?php echo 'Pending for recheck';?> </td>
                                                        <!-- <td>
                                                          <?php if($fetchpendingtab->raise_prsn == $_SESSION['ERP_SESS_ID']){ ?>
                                                            <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/actionpg_monthly_deduction.php?month=<?php echo $fetchpendingtab->month; ?>& org=<?php echo $fetchpendingtab->org_id; ?> & loc=<?php echo $fetchpendingtab->loc_id; ?> & ddoc_type=<?php echo $fetchpendingtab->deduction_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Recheck</b>
                                                            </a>
                                                          <?php } else { ?>
                                                            <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/view_monthly_deduction_details.php?month=<?php echo $fetchpendingtab->month; ?>& org=<?php echo $fetchpendingtab->org_id; ?> & loc=<?php echo $fetchpendingtab->loc_id; ?> & ddoc_type=<?php echo $fetchpendingtab->deduction_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                                            </a>
                                                          <?php } ?>
                                                        </td> -->
                                                    </tr> <?php $i++;
                                                        } ?>
                                                  
                                                </tbody>

                                              </table>

                                            </div><!-- Ending of My Request Table_responsive -->
                                          </div><!-- Ending of Pending Request Table Panel -->

                                          <div class="tab-pane fade" id="hold<?php echo $j; ?>">
                                            <!--Pending Request Table Panel_responsive start-->
                                            <div class="panel-heading">
                                                <div class="row">
                                                  <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                    <form class="" name="search" method="post" action="">
                                                      <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                        <label for="org_id">Organisation</label>
                                                        <select name="org_id" id="inactive_hold_org_id<?php echo $fetch1->id; ?>" class="form-control">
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
                                                            <input type="year" name="year" id="inactive_hold_year<?php echo $fetch1->id; ?>" class="form-control" placeholder="Select Yr" autocomplete="off">
                                                        </div>
                                                      </div>
                                                      <div class="col-lg-3">
                                                        <label for="month">Select Month</label>
                                                        <select name="month" id="inactive_hold_month<?php echo $fetch1->id; ?>" class="form-control">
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
                                                          <select name="loc_id" id="inactive_hold_loc_id<?php echo $fetch1->id; ?>" class="form-control" >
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
                                                              <input type="button" name="srcbtn" id="Searchallinactiveholddata" value="Search" class="btn btn-primary"  onclick="getAllInactiveHoldData(<?php echo $fetch1->id; ?>)">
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

                                                      <a class="btn btn-social-icon" data-toggle="tooltip" id="holddatapdfformatinactive<?php echo $fetch1->id; ?>" data-placement="top" title="Download PDF with recheck field"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                                      <a class="btn btn-social-icon" id="holddataexcelformatinactive<?php echo $fetch1->id; ?>" data-table-id="<?php echo $fetch1->id; ?>" data-toggle="tooltip" data-placement="top" title="Download Excel with hold field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                                    </div>
                                                  </div>
                                                </div> 
                                            </div>
                                            <div class="table-responsive">

                                              <table class="table table-striped holdinact<?php echo $fetch1->id; ?>" id="hold_table<?php echo $fetch1->id; ?>">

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

                                                <tbody id="hold_inactive_table_data<?php echo $fetch1->id; ?>">

                                                  <?php
                                                  $sessid = $_SESSION['ERP_SESS_ID'];
                                                  
                                                    $result2 = mysqli_query($con, "SELECT x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='4' AND x.approve_by='$sessid' AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' GROUP BY x.uniqueid");
                                                  
                                                 $total_results2 = mysqli_num_rows($result2);
                                                  if ($total_results2 == 0) // Set For Record Not Found 

                                                  {

                                                    $Error_message3 = "NO RECORDS FOUND.";
                                                  }
                                                  $i = 1;
                                                  while ($fetchholdtab = mysqli_fetch_object($result2)) {
                                                  ?>

                                                    <tr>

                                                      <td><?php echo $i; ?></td>

                                                      <td><?php $date1 = $fetchholdtab->month;
                                                          $year = date('Y', strtotime($date1));
                                                          echo $year; ?></td>
                                                      <td> <?php $date2 = $fetchholdtab->month;
                                                            $month = date('F', strtotime($date2));
                                                            echo $month; ?></td>

                                                      <td><?php echo $fetchholdtab->organisation;  ?></td>

                                                      <td><?php echo $fetchholdtab->lname;  ?> </td>

                                                      <td><?php
                                                          $chkempno1 = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetchholdtab->uniqueid'");
                                                          $chkempnoors1 = mysqli_fetch_object($chkempno1);

                                                          echo $chkempnoors1->empno;  ?> </td>
                                                      <td><?php
                                                          if ($fetchholdtab->approval_status == '4' && $chkempnoors1->sumverifiedamount !='0.00') {
                                                            echo $chkempnoors1->sumverifiedamount;
                                                          } else{
                                                             echo $chkempnoors1->sumamount;
                                                          }?></td>
                                                      <td><?php
                                                              $stat = $fetchholdtab->approval_status;
                                                              $data = 'Pending for hold';
                                                                 //$data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch1->id, $stat,'approve_by');
                                                              
                                                              echo $data;
                                                          ?> </td>
                                                        <!-- <td>
                                                            <a href="<?php echo SITE_URL; ?>/basic/hr/deduction_new/approve_deduction.php?month=<?php echo $fetchholdtab->month; ?>&org=<?php echo $fetchholdtab->org_id; ?>&loc=<?php echo $fetchholdtab->loc_id; ?>&ddoc_type=<?php echo $fetchholdtab->deduction_id; ?>&stage=<?php echo $stage_no; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                                          </a>
                                                        </td> -->
                                                    </tr> <?php $i++;
                                                        } ?>
                                                  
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

                              $('#pending_table<?php echo $fetch1->id; ?>').DataTable({

                                "dom": '<"pull-left"l><"pull-right"f>tip'
                              });
                              $('#recheck_table<?php echo $fetch1->id; ?>').DataTable({
                                "dom": '<"pull-left"l><"pull-right"f>tip'
                              });
                              $('#hold_table<?php echo $fetch1->id; ?>').DataTable({
                                "dom": '<"pull-left"l><"pull-right"f>tip'
                              });
                              $('#inactive_all<?php echo $fetch1->id; ?>').DataTable({
                                "dom": '<"pull-left"l><"pull-right"f>tip'
                              });
                            })
                          </script>

                          <!-- pending search tab filter start-->
                            <script>
                              
                              // for active tab 
                              function getAllPendingData(table_id){
                                var org_id = $("#org_id"+table_id).val();
                                var year = $("#year"+table_id).val();
                                var month = $("#month"+table_id).val();
                                var loc_id = $("#loc_id"+table_id).val();
                                var emp_no = $("#emp_no"+table_id).val();
                                var amount = $("#amount"+table_id).val();
                                $.ajax({
                                  type: 'POST',
                                  url: 'fetch_deduction_search_data.php',
                                  data: {action: "getFltrPendingList",table_id: table_id,org_id: org_id,year: year,month: month,loc_id: loc_id,emp_no: emp_no,amount: amount},
                                    success: function(response) {
                                    $('#pending_table_data'+table_id).html(response);
                                  }
                                });
                              }

                              // for inactive tab 
                              function getAllInactivePendingData(inactive_table_id){
                                var inactive_org_id = $("#inactive_org_id"+inactive_table_id).val();
                                var inactive_year = $("#inactive_year"+inactive_table_id).val();
                                var inactive_month = $("#inactive_month"+inactive_table_id).val();
                                var inactive_loc_id = $("#inactive_loc_id"+inactive_table_id).val();
                                var inactive_emp_no = $("#inactive_emp_no"+inactive_table_id).val();
                                var inactive_amount = $("#inactive_amount"+inactive_table_id).val();
                                $.ajax({
                                  type: 'POST',
                                  url: 'fetch_deduction_search_data.php',
                                  data: {action: "getFltrInactivePendingList",inactive_table_id: inactive_table_id,inactive_org_id: inactive_org_id,inactive_year: inactive_year,inactive_month: inactive_month,inactive_loc_id: inactive_loc_id,inactive_emp_no: inactive_emp_no,inactive_amount: inactive_amount},
                                    success: function(response) {
                                      $('#pending_inactive_table_data'+inactive_table_id).html(response);
                                  }
                                });
                              }
                                
                            </script>
                          <!-- peding search tab filter end-->

                          <!-- recheck search tab filter start-->
                            <script>
                              
                              // for active tab
                              function getAllRecheckData(rchk_table_id){
                                var rchk_org_id = $("#rchk_org_id"+rchk_table_id).val();
                                var rchk_year = $("#rchk_year"+rchk_table_id).val();
                                var rchk_month = $("#rchk_month"+rchk_table_id).val();
                                var rchk_loc_id = $("#rchk_loc_id"+rchk_table_id).val();
                                var rchk_emp_no = $("#rchk_emp_no"+rchk_table_id).val();
                                var rchk_amount = $("#rchk_amount"+rchk_table_id).val();
                                $.ajax({
                                  type: 'POST',
                                  url: 'fetch_deduction_search_data.php',
                                  data: {action: "getFltrrecheckList",rchk_table_id: rchk_table_id,rchk_org_id: rchk_org_id,rchk_year: rchk_year,rchk_month: rchk_month,rchk_loc_id: rchk_loc_id,rchk_emp_no: rchk_emp_no,rchk_amount: rchk_amount},
                                    success: function(response) {
                                    $('#recheck_table_data'+rchk_table_id).html(response);
                                  }
                                });
                              }
                              // for inactive tab
                              function getAllInactiveRecheckData(inactive_rchk_table_id){
                                var inactive_rchk_org_id = $("#inactive_rchk_org_id"+inactive_rchk_table_id).val();
                                var inactive_rchk_year = $("#inactive_rchk_year"+inactive_rchk_table_id).val();
                                var inactive_rchk_month = $("#inactive_rchk_month"+inactive_rchk_table_id).val();
                                var inactive_rchk_loc_id = $("#inactive_rchk_loc_id"+inactive_rchk_table_id).val();
                                var inactive_rchk_emp_no = $("#inactive_rchk_emp_no"+inactive_rchk_table_id).val();
                                var inactive_rchk_amount = $("#inactive_rchk_amount"+inactive_rchk_table_id).val();
                                $.ajax({
                                  type: 'POST',
                                  url: 'fetch_deduction_search_data.php',
                                  data: {action: "getFltrInactiveRecheckList",inactive_rchk_table_id: inactive_rchk_table_id,inactive_rchk_org_id: inactive_rchk_org_id,inactive_rchk_year: inactive_rchk_year,inactive_rchk_month: inactive_rchk_month,inactive_rchk_loc_id: inactive_rchk_loc_id,inactive_rchk_emp_no: inactive_rchk_emp_no,inactive_rchk_amount: inactive_rchk_amount},
                                    success: function(response) {
                                    $('#recheck_inactive_table_data'+inactive_rchk_table_id).html(response);
                                  }
                                });
                              }  
                            </script>
                          <!-- recheck search tab filter end-->

                          <!-- hold search tab filter start-->
                            <script>
                                
                              // for active tab
                              function getAllHoldData(hold_table_id){
                                var hold_org_id = $("#hold_org_id"+hold_table_id).val();
                                var hold_year = $("#hold_year"+hold_table_id).val();
                                var hold_month = $("#hold_month"+hold_table_id).val();
                                var hold_loc_id = $("#hold_loc_id"+hold_table_id).val();
                                var hold_emp_no = $("#hold_emp_no"+hold_table_id).val();
                                var hold_amount = $("#hold_amount"+hold_table_id).val();
                                $.ajax({
                                  type: 'POST',
                                  url: 'fetch_deduction_search_data.php',
                                  data: {action: "getFltrholdList",hold_table_id: hold_table_id,hold_org_id: hold_org_id,hold_year: hold_year,hold_month: hold_month,hold_loc_id: hold_loc_id,hold_emp_no: hold_emp_no,hold_amount: hold_amount},
                                    success: function(response) {
                                    $('#hold_table_data'+hold_table_id).html(response);
                                  }
                                });
                              }
                              // for inactive tab
                              function getAllInactiveHoldData(inactive_hold_table_id){
                                var inactive_hold_org_id = $("#inactive_hold_org_id"+inactive_hold_table_id).val();
                                var inactive_hold_year = $("#inactive_hold_year"+inactive_hold_table_id).val();
                                var inactive_hold_month = $("#inactive_hold_month"+inactive_hold_table_id).val();
                                var inactive_hold_loc_id = $("#inactive_hold_loc_id"+inactive_hold_table_id).val();
                                var inactive_hold_emp_no = $("#inactive_hold_emp_no"+inactive_hold_table_id).val();
                                var inactive_hold_amount = $("#inactive_hold_amount"+inactive_hold_table_id).val();
                                $.ajax({
                                  type: 'POST',
                                  url: 'fetch_deduction_search_data.php',
                                  data: {action: "getFltrInactiveHoldList",inactive_hold_table_id: inactive_hold_table_id,inactive_hold_org_id: inactive_hold_org_id,inactive_hold_year: inactive_hold_year,inactive_hold_month: inactive_hold_month,inactive_hold_loc_id: inactive_hold_loc_id,inactive_hold_emp_no: inactive_hold_emp_no,inactive_hold_amount: inactive_hold_amount},
                                    success: function(response) {
                                    $('#hold_inactive_table_data'+inactive_hold_table_id).html(response);
                                  }
                                });
                              } 
                            </script>
                          <!-- hold search tab filter end-->

                          <script>
                            $(document).ready(function () {
                                var table_excel_id = '<?php echo $fetch1->id ;?>';
                                var deduction_type = '<?php echo $fetch1->deduction_type ; ?>';

                              // all excel report for active tab

                              $('#dataexcelformat'+table_excel_id).click(function(){
                                  $("#pending_table"+table_excel_id).table2excel({
                                      exclude: ".oprtn",
                                      name: "Data",
                                      filename: deduction_type + "_deduction_pending_data",
                                  });
                                  location.reload(true);
                              });
                              $('#datapdfformat'+table_excel_id).click(function(){
                                  $('.oprtn').hide();

                                  var divToPrint = document.getElementById("pending_table"+table_excel_id);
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
                                      filename: deduction_type + "_deduction_pending_inactive_data",
                                  });
                                  location.reload(true);
                              });
                              $('#datapdfformatinactive'+table_excel_id).click(function(){

                                  var divToPrint = document.getElementById("pending_table"+table_excel_id);
                                  newWin = window.open("");
                                  newWin.document.write(divToPrint.outerHTML);
                                  newWin.print();
                                  newWin.close();
                                  location.reload(true);
                              });
                              // recheck excel report for active tab

                              $('#recheckdataexcelformat'+table_excel_id).click(function(){
                                  $("#recheck_table"+table_excel_id).table2excel({
                                      exclude: ".oprtn",
                                      name: "Data",
                                      filename: deduction_type + "_deduction_recheck_data",
                                  });
                                  location.reload(true);
                              });
                              $('#recheckdatapdfformat'+table_excel_id).click(function(){
                                  $('.oprtn').hide();

                                  var divToPrint = document.getElementById("recheck_table"+table_excel_id);
                                  newWin = window.open("");
                                  newWin.document.write(divToPrint.outerHTML);
                                  newWin.print();
                                  newWin.close();
                                  location.reload(true);
                              });

                              // recheck excel report for inactive tab  

                              $('#recheckdataexcelformatinactive'+table_excel_id).click(function(){
                                  $(".rchkinact"+table_excel_id).table2excel({
                                      name: "Data",
                                      filename: deduction_type + "_deduction_recheck_inactive_data",
                                  });
                                  location.reload(true);
                              });

                              $('#recheckdatapdfformatinactive'+table_excel_id).click(function(){

                                  var divToPrint = document.getElementById("recheck_table"+table_excel_id);
                                  newWin = window.open("");
                                  newWin.document.write(divToPrint.outerHTML);
                                  newWin.print();
                                  newWin.close();
                                  location.reload(true);
                              });

                              // hold excel report for active tab

                              $('#holddataexcelformat'+table_excel_id).click(function(){
                                  $("#hold_table"+table_excel_id).table2excel({
                                      exclude: ".oprtn",
                                      name: "Data",
                                      filename: deduction_type + "_deduction_hold_data",
                                  });
                                  location.reload(true);
                              });
                              $('#holddatapdfformat'+table_excel_id).click(function(){
                                  $('.oprtn').hide();

                                  var divToPrint = document.getElementById("hold_table"+table_excel_id);
                                  newWin = window.open("");
                                  newWin.document.write(divToPrint.outerHTML);
                                  newWin.print();
                                  newWin.close();
                                  location.reload(true);
                              });
                              // hold excel report for inactive tab  

                              $('#holddataexcelformatinactive'+table_excel_id).click(function(){
                                  $(".holdinact"+table_excel_id).table2excel({
                                      name: "Data",
                                      filename: deduction_type + "_deduction_hold_inactive_data",
                                  });
                                  location.reload(true);
                              });

                              $('#holddatapdfformatinactive'+table_excel_id).click(function(){

                                  var divToPrint = document.getElementById("hold_table"+table_excel_id);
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