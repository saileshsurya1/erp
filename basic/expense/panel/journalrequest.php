<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Journal Approval List : : Suryam Group</title>
  <!-- Bootstrap Core CSS -->
  <link href="../../css/bootstrap.min.css" rel="stylesheet">
  <!-- MetisMenu CSS -->
  <link href="../../css/metisMenu.min.css" rel="stylesheet">
  <!-- Timeline CSS -->
  <link href="../../css/timeline.css" rel="stylesheet">
  <!-- Morris Charts CSS -->
  <link href="../../css/morris.css" rel="stylesheet">
  <!-- Custom Fonts -->
  <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
      <![endif]-->
  <!-- jQuery -->
  <script src="../../js/jquery.min.js"></script>
  <!-- Bootstrap Core JavaScript -->
  <script src="../../js/bootstrap.min.js"></script>
  <link rel="shortcut icon" href="../../images/favicon.png" />
  <!-- Data tables-->
  <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
  <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
  <!-- Custom CSS -->;
  <link href="../../css/startmin.css" rel="stylesheet">
  <!--Clock-->
  <script src="../../js/clock.js" type="text/javascript"></script>
  <!--//Clock-->
  <script>
    $(document).ready(function() {
      startclock();
    })
  </script>
  <script>
    $(document).ready(function() {
      //Pagination numbers
      $('#dlrtbl').DataTable({
        "pagingType": "simple_numbers"
      });
    });
  </script>
</head>

<body>
  <div id="wrapper">
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
      <?php require_once('../../header.php'); // include Header Portion 
      ?>
      <?php require_once('../../menu.php'); // include Menu Portion 
      ?>
    </nav>
    <div id="page-wrapper">
      <section class="top-sec">
        <div class="row">
          <div class="col-lg-12 col-md-12">
            <h4 class="page-header alert-success p-3">Journal Approval List</h4>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-12 col-md-12">
            <div class="panel panel-default">
              <div class="panel-heading p-3"></div>
              <div class="panel-body p-2">
                <div class="table-responsive">
                  <table id="dlrtbl" class="table table-striped table-bordered">
                    <thead class="bg-info">
                      <tr>
                        <th>Slno</th>
                        <th>Ref No.</th>
                        <th>Expense date</th>
                        <th>Expense Sheet Number</th>
                        <th>Expense For</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Created On</th>
                        <th>Operations</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $enteredid = $_SESSION['ERP_SESS_ID'];
                      $extra_dept_check = '';
                      if ($enteredid == 42) {
                        $extra_dept_check = " OR z.dept_head = 1";  // If user is 42, also include records where dept_head is 1
                      }
                      #sree 25-10-2024
                      if ($enteredid == '1' || $enteredid == '895' || $enteredid == '42') {
                        $result = mysqli_query($con, "SELECT x.*,  z.id AS zid,  z.emp_type,  z.prj_co,  z.dept_head,  y.jrnl_id,  y.action,  y.aprvl_id,  y.aprvl_stg,  y.id AS yid
                                                                              FROM exp_journal_entry x
                                                                              JOIN mstr_emp_type z ON x.employee_name = z.emp_id
                                                                              JOIN exp_journal_approval_new y ON x.id = y.jrnl_id
                                                                              WHERE x.status = '1'
                                                                              AND z.status = '1'
                                                                              AND x.is_new='1'
                                                                              AND y.id = ( SELECT MAX(id) FROM exp_journal_approval_new WHERE jrnl_id = x.id )
                                                                              AND (
                                                                                    (y.aprvl_stg = '0' AND z.emp_type = '0' AND z.prj_co = $enteredid) OR
                                                                                    (y.aprvl_stg = '1' AND z.emp_type = '0' AND (z.dept_head = $enteredid $extra_dept_check)) OR
                                                                                    (y.aprvl_stg = '0' AND z.emp_type = '1'AND (z.dept_head = $enteredid $extra_dept_check)) OR
                                                                                    (y.aprvl_stg = '1' AND z.emp_type = '1' AND (z.dept_head = $enteredid $extra_dept_check)) OR
                                                                                    (y.aprvl_stg = '9' )
                                                                              ) AND (x.finl_aprvl = '9' OR x.finl_aprvl='0') ");
                      } else if ($enteredid == "740") {

                        $result = mysqli_query($con, "SELECT x.*, z.id AS zid, z.emp_type, z.prj_co, z.dept_head,y.jrnl_id,y.action,y.aprvl_id,y.aprvl_stg, y.id AS yid FROM exp_journal_entry x , mstr_emp_type z , exp_journal_approval_new y WHERE x.organisation='5' AND x.employee_name=z.emp_id AND x.finl_aprvl='0' AND x.status='1' AND z.status='1'  AND x.is_new='1' AND x.id= y.jrnl_id AND y.id=(SELECT MAX(id) FROM exp_journal_approval_new WHERE jrnl_id=x.id) AND (( y.`aprvl_stg`='0' AND z.`emp_type`='0' AND z.`prj_co`=$enteredid) OR ( y.`aprvl_stg`='1' AND z.`emp_type`='0' AND z.`dept_head`=$enteredid) OR (y.aprvl_stg='0' AND z.emp_type='1' AND z.dept_head=$enteredid) OR (y.aprvl_stg='1' AND z.emp_type='1' AND z.dept_head=$enteredid) OR ( y.`aprvl_stg`='2' AND $enteredid='740'))");
                      } else {
                        $result = mysqli_query($con, "SELECT x.*, z.id AS zid, z.emp_type, z.prj_co, z.dept_head,y.jrnl_id,y.action,y.aprvl_id,y.aprvl_stg, y.id AS yid FROM exp_journal_entry x , mstr_emp_type z , exp_journal_approval_new y WHERE x.employee_name=z.emp_id AND x.finl_aprvl='0' AND x.status='1' AND z.status='1' AND x.id= y.jrnl_id  AND x.is_new='1' AND y.id=(SELECT MAX(id) FROM exp_journal_approval_new WHERE jrnl_id=x.id) AND (( y.`aprvl_stg`='0' AND z.`emp_type`='0' AND z.`prj_co`=$enteredid) OR ( y.`aprvl_stg`='1' AND z.`emp_type`='0' AND z.`dept_head`=$enteredid) OR (y.aprvl_stg='0' AND z.emp_type='1' AND z.dept_head=$enteredid) OR (y.aprvl_stg='1' AND z.emp_type='1' AND z.dept_head=$enteredid) OR (x.`organisation`!='5' AND  y.`aprvl_stg`='2' AND ($enteredid='536' OR $enteredid='1215')))");
                      }
                      $total_results = mysqli_num_rows($result);
                      $st = 1;
                      while ($fetch = mysqli_fetch_object($result)) { ?>
                        <tr>
                          <td><?php echo $st; ?></td>
                          <?php
                          $empname = mysqli_query($con, "select fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
                          $fetchempname = mysqli_fetch_object($empname);  ?>
                          <td><?php echo $fetch->ref_no; ?></td>
                          <td><?php $dt = $fetch->dt;
                              echo $dt; ?></td>
                          <td><?php echo $fetch->shtno; ?></td>
                          <?php $empnm = mysqli_query($con, "select fullname from `mstr_emp` where id = '$fetch->employee_name'  and status='1'");
                          $fetchempnm = mysqli_fetch_object($empnm);
                          $empnm = $fetchempnm->fullname; ?>
                          <td><?php echo $empnm; ?></td>
                          <td>&#x20B9;<?php echo $fetch->total_amount; ?></td>
                          <td>
                            <?php
                            $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");
                            $mstrdata = mysqli_fetch_object($expfordetail);
                            $emp_type = $mstrdata->emp_type;
                            $prj_co = $mstrdata->prj_co;
                            $dept_head = $mstrdata->dept_head;
                            $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$fetch->id'");
                            $fetchqapprv = mysqli_fetch_object($sql);
                            if ($emp_type == "0") {
                              $sqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                              $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                              $frstapprvrid = $fetchqwerty->id;
                              $frstapprvr = $fetchqwerty->fullname;
                              if ($dept_head == '1') {
                                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id IN (1,42)");
                              } else {
                                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                              }

                              // $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                              // $sectapprvrid = $secfetchqwerty->id;
                              // $sectapprvr = $secfetchqwerty->fullname;

                              $sectapprvr = '';
                              $approvers = [];

                              while ($secfetchqwerty = mysqli_fetch_object($secsqlqwerty)) {
                                $approvers[] = $secfetchqwerty->fullname;
                              }
                              $sectapprvr = implode('  ,  ', $approvers);
                            } else {
                              if ($dept_head == '1') {
                                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id IN (1,42)");
                              } else {
                                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                              }
                              // $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                              // $sectapprvrid = $secfetchqwerty->id;
                              // $sectapprvr = $secfetchqwerty->fullname;
                              $sectapprvr = '';
                              $approvers = [];

                              while ($secfetchqwerty = mysqli_fetch_object($secsqlqwerty)) {
                                $approvers[] = $secfetchqwerty->fullname;
                              }
                              $sectapprvr = implode('  ,  ', $approvers);
                            }

                            $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$fetch->id' ORDER BY `id` DESC");
                            $fetchqapprv = mysqli_fetch_object($sql);
                            if ($emp_type == "0") {
                              $sqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                              $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                              $frstapprvrid = $fetchqwerty->id;
                              $frstapprvr = $fetchqwerty->fullname;
                              if ($dept_head == '1') {
                                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id IN (1,42)");
                              } else {
                                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                              }

                              // $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                              // $sectapprvrid = $secfetchqwerty->id;
                              // $sectapprvr = $secfetchqwerty->fullname;
                              $sectapprvr = '';
                              $approvers = [];

                              while ($secfetchqwerty = mysqli_fetch_object($secsqlqwerty)) {
                                $approvers[] = $secfetchqwerty->fullname;
                              }
                              $sectapprvr = implode('  ,  ', $approvers);
                            } else {
                              if ($dept_head == '1') {
                                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id IN (1,42)");
                              } else {
                                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                              }
                              // $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                              // $sectapprvrid = $secfetchqwerty->id;
                              // $sectapprvr = $secfetchqwerty->fullname;
                              $sectapprvr = '';
                              $approvers = [];

                              while ($secfetchqwerty = mysqli_fetch_object($secsqlqwerty)) {
                                $approvers[] = $secfetchqwerty->fullname;
                              }
                              $sectapprvr = implode('  ,  ', $approvers);
                            }

                            if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "0" && $fetch->finl_aprvl == '0') {
                              echo '<span style="color:red">Pending with </b>';
                              echo $frstapprvr;
                              echo '</span>';
                            }
                            if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "0" && $fetch->finl_aprvl == '0') {

                              echo '<span style="color:red">Pending with </b>';
                              echo $sectapprvr;
                              echo '</span>';
                            }
                            if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
                              echo '<span style="color:red">Pending with </b>';
                              echo $sectapprvr;
                              echo '</span>';
                            }
                            if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
                              echo '<span style="color:red">Pending with </b>';
                              echo $sectapprvr;
                              echo '</span>';
                            }
                            if ($fetch->organisation != "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                              echo '<span style="color:red">Pending with Sasmita Pradhan AND Suchismita Swain </b></span>';
                            }
                            if ($fetch->organisation == "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                              echo '<span style="color:red">Pending with Rahul Sharma</b></span>';
                            }
                            //   This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024 #Sreedhar
                            if ($fetchqapprv->aprvl_stg == "9" && $fetch->finl_aprvl == '9') {
                              echo '<span style="color:red">Pending with Kamlesh K Singh,DIKSHA SINGH,Babita Singh</b></span>';
                            }

                            if ($fetch->finl_aprvl == '1') {
                              echo '<span style="color:green"><b>Approved</b></span>';
                            } else if ($fetch->finl_aprvl == '2') {
                              echo '<span style="color:red"><b>Cancelled</b></span>';
                            } else if ($fetch->finl_aprvl == '3') {
                              echo '<span style="color:red"><b>Rechecked</b></span>';
                            }
                            ?>
                          </td>
                          <td><?php echo $empnm; ?></td>
                          <td><?php $crtd = $fetch->created_on;
                              echo date('Y-m-d', strtotime($crtd)); ?></td>
                          <th class="text-center">
                            <a href="../JournalExpense/vwJournalExpenseEntry.php?id=<?php echo $fetch->id; ?>&prv=lst3" class="text-decoration-none" onclick="storeCurrentPageURL()"> <button type="button" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> View and Approval</button>
                            </a>
                          </th>
                        </tr>
                      <?php $st++;
                      }
                      // Error Message For Record Not Found.
                      ?>
                      <?php
                      $enteredid = $_SESSION['ERP_SESS_ID'];
                      $extra_dept_check = '';
                      if ($enteredid == 42) {
                        $extra_dept_check = " OR z.dept_head = 1";  // If user is 42, also include records where dept_head is 1
                      }
                      if ($enteredid == '1' || $enteredid == '895' || $enteredid == '42') {
                        $result = mysqli_query($con, " SELECT x.*,x.id AS xid,  y.*,  z.*
                                                                              FROM exp_journal_entry x
                                                                              JOIN exp_journal_approval y ON x.id = y.journal_id
                                                                              JOIN mstr_emp_type z ON x.employee_name = z.emp_id
                                                                              WHERE x.status = '1'
                                                                              AND z.status = '1'
                                                                              AND (
                                                                                    (y.final_apv_status = '0' AND y.comm_emp_status = '1') OR
                                                                                    (y.pro_co_status = '0' AND z.prj_co = $enteredid AND z.emp_type = '0') OR
                                                                                    (y.depthd_status = '0' AND y.pro_co_status = '1' AND (z.dept_head = $enteredid $extra_dept_check) AND z.emp_type = '0') OR
                                                                                    (y.depthd_status = '0' AND (z.dept_head = $enteredid $extra_dept_check) AND z.emp_type = '1')
                                                                              ) AND (x.finl_aprvl = '9' OR x.finl_aprvl='0')
                                                                              ORDER BY x.id DESC ");
                      } else if ($enteredid == "740") {
                        $adtn = '';
                        $commempid = array("740");   // Banita 
                        if (in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
                          $adtn = " OR (y.`depthd_status`='1' AND y.`comm_emp_status`='0') ";
                        }
                        // Query updated 24-10-2024 #Sreedhar Previously there is  no getting column in sql of  table Y and Z but try to fetch in condition of code
                        $result = mysqli_query($con, "SELECT x.*,x.id AS xid,y.*, z.*  FROM `exp_journal_entry` x ,`exp_journal_approval` y , `mstr_emp_type` z WHERE x.`organisation`='5' AND x.`employee_name`=z.`emp_id` AND x.`finl_aprvl`='0' AND x.`status`='1' AND z.`status`='1' AND x.`id`= y.`journal_id` AND ( ( y.`pro_co_status`='0' AND $enteredid=z.`prj_co` AND z.`emp_type`='0') or ( y.`depthd_status`='0' AND y.`pro_co_status`='1' AND $enteredid=z.`dept_head` AND z.`emp_type`='0' ) or ( y.`depthd_status`='0' AND $enteredid=z.`dept_head` AND z.`emp_type`='1') " . $adtn . ") ORDER BY x.`id` desc");
                        // $result = mysqli_query($con, "SELECT x.*  FROM `exp_journal_entry` x ,`exp_journal_approval` y , `mstr_emp_type` z WHERE x.`organisation`='5' AND x.`employee_name`=z.`emp_id` AND x.`finl_aprvl`='0' AND x.`status`='1' AND z.`status`='1' AND x.`id`= y.`journal_id` AND ( ( y.`pro_co_status`='0' AND $enteredid=z.`prj_co` AND z.`emp_type`='0') or ( y.`depthd_status`='0' AND y.`pro_co_status`='1' AND $enteredid=z.`dept_head` AND z.`emp_type`='0' ) or ( y.`depthd_status`='0' AND $enteredid=z.`dept_head` AND z.`emp_type`='1') " . $adtn . ") ORDER BY x.`id` desc");
                      } else {
                        $adtn = '';
                        $commempid = array("536", "1215");   // Commercial Dept Approval IDs
                        if (in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
                          $adtn = " OR ( x.`organisation`!='5' AND y.`depthd_status`='1' AND y.`comm_emp_status`='0') ";
                        }
                        // Query updated 24-10-2024 #Sreedhar Previously there is  no getting column in sql of  table Y and Z but try to fetch in condition of code  
                        $result = mysqli_query($con, "SELECT x.*,x.id AS xid,y.*, z.* FROM `exp_journal_entry` x ,`exp_journal_approval` y , `mstr_emp_type` z WHERE x.`employee_name`=z.`emp_id` AND x.`finl_aprvl`='0' AND x.`status`='1' AND z.`status`='1' AND x.`id`= y.`journal_id` AND ( ( y.`pro_co_status`='0' AND $enteredid=z.`prj_co` AND z.`emp_type`='0') or ( y.`depthd_status`='0' AND y.`pro_co_status`='1' AND $enteredid=z.`dept_head` AND z.`emp_type`='0' ) or ( y.`depthd_status`='0' AND $enteredid=z.`dept_head` AND z.`emp_type`='1') " . $adtn . ") ORDER BY x.`id` desc");
                        // $result = mysqli_query($con, "SELECT x.* FROM `exp_journal_entry` x ,`exp_journal_approval` y , `mstr_emp_type` z WHERE x.`employee_name`=z.`emp_id` AND x.`finl_aprvl`='0' AND x.`status`='1' AND z.`status`='1' AND x.`id`= y.`journal_id` AND ( ( y.`pro_co_status`='0' AND $enteredid=z.`prj_co` AND z.`emp_type`='0') or ( y.`depthd_status`='0' AND y.`pro_co_status`='1' AND $enteredid=z.`dept_head` AND z.`emp_type`='0' ) or ( y.`depthd_status`='0' AND $enteredid=z.`dept_head` AND z.`emp_type`='1') " . $adtn . ") ORDER BY x.`id` desc");
                      }

                      $total_results1 = mysqli_num_rows($result);
                      $sts = $total_results + 1;
                      while ($fetch = mysqli_fetch_object($result)) { ?>
                        <tr>
                          <td><?php echo $sts; ?></td>
                          <?php
                          $empname = mysqli_query($con, "select fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
                          $fetchempname = mysqli_fetch_object($empname);  ?>
                          <td><?php echo $fetch->ref_no; ?></td>
                          <td><?php $dt = $fetch->dt;
                              echo $dt; ?></td>
                          <td><?php echo $fetch->shtno; ?></td>
                          <?php
                          $qry = mysqli_query($con, "SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
                          $res = mysqli_fetch_object($qry);
                          if (mysqli_num_rows($qry) > 0) {
                            $prj_co = $res->fullname;
                          } else {
                            $qry = mysqli_query($con, "SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
                            $res = mysqli_fetch_object($qry);
                            $prj_co = $res->emp_name;
                          }
                          /*$prj_co=mysqli_query($con,"select fullname from `mstr_emp` where id = '$fetch->employee_name'  and status='1'");
                                                                              $fetchprj_co=mysqli_fetch_object($prj_co);
                                                                              $prj_co=$fetchprj_co->fullname;*/
                          ?>
                          <td><?php echo $prj_co; ?></td>
                          <td>&#x20B9;<?php echo $fetch->total_amount; ?></td>
                          <td>
                            <?php
                            $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");
                            $mstrdata = mysqli_fetch_object($expfordetail);
                            $emp_type = $mstrdata->emp_type;
                            $prj_co = $mstrdata->prj_co;
                            $dept_head = $mstrdata->dept_head;
                            $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$fetch->xid'");
                            $fetchqapprv = mysqli_fetch_object($sql);
                            if ($emp_type == "0") {
                              $sqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                              $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                              $frstapprvrid = $fetchqwerty->id;
                              $frstapprvr = $fetchqwerty->fullname;
                              if ($dept_head == '1') {
                                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id IN (1,42)");
                              } else {
                                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                              }
                              // $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                              // $sectapprvrid = $secfetchqwerty->id;
                              // $sectapprvr = $secfetchqwerty->fullname;
                              $sectapprvr = '';
                              $approvers = [];

                              while ($secfetchqwerty = mysqli_fetch_object($secsqlqwerty)) {
                                $approvers[] = $secfetchqwerty->fullname;
                              }
                              $sectapprvr = implode('  ,  ', $approvers);
                            } else {
                              if ($dept_head == '1') {
                                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id IN (1,42)");
                              } else {
                                $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                              }
                              // $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                              // $sectapprvrid = $secfetchqwerty->id;
                              // $sectapprvr = $secfetchqwerty->fullname;
                              $sectapprvr = '';
                              $approvers = [];

                              while ($secfetchqwerty = mysqli_fetch_object($secsqlqwerty)) {
                                $approvers[] = $secfetchqwerty->fullname;
                              }
                              $sectapprvr = implode('  ,  ', $approvers);
                            }

                            if ($emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                              echo '<span style="color:red">Pending with </b>';
                              echo $frstapprvr;
                            }
                            if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                              echo '<span style="color:red">Pending with </b>';
                              echo $sectapprvr;
                            }

                            if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                              echo '<span style="color:red">Pending with </b>';
                              echo $sectapprvr;
                            }
                            if ($fetch->organisation != "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                              echo '<span style="color:red">Pending with Sasmita Pradhan AND Suchismita Swain</b>';
                            }
                            if ($fetch->organisation == "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                              echo '<span style="color:red">Pending with Rahul Sharma</b>';
                            }

                            // This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024 #Sreedhar

                            if ($fetchqapprv->comm_emp_status == "1" && $fetch->finl_aprvl == '9') {
                              echo '<span style="color:red">Pending with Kamlesh K Singh,DIKSHA SINGH,Babita Singh</b>';
                            }

                            if ($fetch->finl_aprvl == '1') {
                              echo '<span style="color:green"><b>Approved</b></span';
                            } else if ($fetch->finl_aprvl == '2') {
                              echo '<span style="color:red"><b>Cancelled</b></span';
                            } else if ($fetch->finl_aprvl == '3') {
                              echo '<span style="color:red"><b>Rechecked</b></span';
                            }
                            ?>
                          </td>
                          <td><?php echo  $fetchempname->fullname;  ?></td>
                          <td><?php $crtd = $fetch->created_on;
                              echo date('Y-m-d', strtotime($crtd)); ?></td>
                          <th class="text-center">
                            <a href="../JournalExpense/vwJournalExpenseEntry.php?id=<?php echo $fetch->xid; ?>&prv=lst3" class="text-decoration-none" onclick="storeCurrentPageURL()">
                              <button type="button" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> View and Approval</button>
                            </a>
                          </th>
                        </tr>
                      <?php $sts++;
                      }
                      // Error Message For Record Not Found.
                      ?>
                    </tbody>
                  </table>
                </div>
                <!-- /.table-responsive -->
              </div>
              <!-- panel body ends-->
            </div>
          </div>
        </div>
        <!-- /row ends here -->
      </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../footer.php'); ?>
  </div>
  <!-- /#wrapper -->
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="../../js/startmin.js"></script>
</body>
<script>
  function storeCurrentPageURL() {
    sessionStorage.setItem('previousPageURLJrnlPay', window.location.href);
  }
</script>

</html>