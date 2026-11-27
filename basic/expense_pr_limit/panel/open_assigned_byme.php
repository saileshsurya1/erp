<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
   $empid = $_SESSION['ERP_SESS_ID'];
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>All Opened HITOMI Assigned By Me : Suryam Group</title>
  <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <link href="../css/startmin.css" rel="stylesheet">

      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <!-- <script src="../js/jquery.min.js"></script> -->
      <!-- Bootstrap Core JavaScript -->
      <!-- <script src="../js/bootstrap.min.js"></script> -->
      <script type="text/javascript" charset="utf8" src="  https://code.jquery.com/jquery-3.5.1.js"></script>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <!-- <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
         <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
         <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css"> -->
      <!-- DATETIMEPICKER CDNs -->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <!-- // Used For Auto Typing Search-->


      <script>
         $(document).ready(function() {
           startclock();
         })
      </script>
      <script>
         $(document).ready(function() {
            $('#alltecbid_table').DataTable({
              dom: 'lBfrtip',
                     buttons: [
                    {extend: 'copy'},
                    {extend: 'csv'},
                    {extend: 'excel'},
                    {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
                    {extend: 'print',
                        customize: function(win) {
                            $(win.document.body).addClass('white-bg');
                            $(win.document.body).css('font-size', '10px');
                            $(win.document.body).find('table')
                                    .addClass('compact')
                                    .css('font-size', 'inherit');
                     }
                  }
              ]
            });
         });
      </script>
      <script>
         $(function() {
           $('#datepicker1').datetimepicker({
             format: 'YYYY-MM-DD',
           });
           $('#datepicker2').datetimepicker({
             format: 'YYYY-MM-DD',
           });
           $("#refresh").click(function(e) {
             window.location.href = "open_assigned_byme.php";
           });
           $('#dpt').selectize({
               sortField: 'text'
           });
            $('#assbydpt').selectize({
               sortField: 'text'
            });
           $('#assignby').selectize({
               sortField: 'text'
           });
           $('#assignto').selectize({
               sortField: 'text'
           });
           $('#status').selectize({
               sortField: 'text'
           });
         });
      </script>
   <style>
      .inprogress{
         color: #e8d463;
      }
      .raisercomplete{
         color:green;
      }
      .respcomplete{
         color:orange;
      }
   </style>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion
               ?>
            <?php require_once('../menu.php'); // include Menu Portion
               ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="page-header alert-success p-3 fw-bolder">All Opened HITOMI List Assigned By Me </h4>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <div class="billentry-topsec">
                        <div class="float-right mb-2">
                          <button onClick='javascript:location.href="raisehitomi.php"' class="btn btn-warning fw-bolder">Create HI TOMI</button>
                        </div>
                     </div>
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <?php if (isset($_REQUEST['msg'])) {
                        $msg = $_REQUEST['msg'];
                        echo "<center><i style=color:#33D15B;><strong>" . $msg . "</strong></i></center>";
                        } ?>
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <?php
                        $whr_tool = "";
                              $whr_dpt = "";
                              $whr_assbydpt = "";
                              $whr_ludate = "";
                              $whr_ddt = "";
                              $whr_assby = "";
                              $whr_assto = "";
                              $whr_status = "";
                              if (isset($_GET['srcbtn']) && $_GET['srcbtn'] = 'Search') {
                                if (isset($_GET['dpt']) && $_GET['dpt'] != '') {
                                   $dpt = $_GET['dpt'];
                                   $empidr = array();
                                   $resold = mysqli_query($con, "SELECT * FROM  hr_employee_service_register  WHERE department_id ='$dpt'");
                                   while ($rowold = mysqli_fetch_object($resold)) {
                                      if ($rowold->ref_id == 0) {
                                      $empidr[] = $rowold->emp_name;
                                   } else {
                                      $ref_id = $rowold->ref_id;
                                      $resemp = mysqli_query($con, "SELECT * FROM  mstr_emp  WHERE mstr_ref_id ='$ref_id'");
                                      $rowemp = mysqli_fetch_object($resemp);
                                      $empidr[] = $rowemp->id;
                                   }
                                   }
                                   $whr_dpt .= "  AND  a.`hir_respersonid` IN (".implode(',',$empidr).") ";
                                }
                                if (isset($_GET['assbydpt']) && $_GET['assbydpt'] != '') {
                                   $assbydpt = $_GET['assbydpt'];
                                   $whr_assbydpt .= " AND x.`hi_radept` = '" . $assbydpt . "'";
                                }
                              if (isset($_GET['ddate']) && $_GET['ddate'] != '') {
                                $ddate = $_GET['ddate'];
                                $whr_ddt .= " AND x.`hi_duedate` = '" . $ddate . "'";
                              }
                              if (isset($_GET['ludate']) && $_GET['ludate'] != '') {
                                $ludate = $_GET['ludate'];
                                $whr_ludate .= " AND DATE(x.`hi_lastupdatedt`) = '" . $ludate . "'";
                              }
                              if (isset($_GET['assignto']) && $_GET['assignto'] != '') {
                                $assignto = $_GET['assignto'];
                                $whr_assto .= " AND x.`hi_rpname` = '" . $assignto . "'";
                              }
                              if (isset($_GET['assignby']) && $_GET['assignby'] != '') {
                                $assignby = $_GET['assignby'];
                                $whr_assby .= " AND x.`hi_raname` = '" . $assignby . "'";
                              }
                              if (isset($_GET['status']) && $_GET['status'] != '') {
                                $status = $_GET['status'];
                                $whr_status .= " AND x.`hi_status` = '" . $status . "'";
                              }
                              if (isset($_GET['hitool']) && $_GET['hitool'] != '') {
                                 $hitool = $_GET['hitool'];
                                 $whr_tool .= " AND x.`hi_tools` = '" . $hitool . "'";
                              }
                              }
                              ?>
                           <div class="row">
                              <form name='search' method='get' action="">
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Tools</label>
                                    <select name="hitool" id="hitool" class="form-control">
                                       <?php
                                       if (isset($_GET['hitool'])) {
                                          $hitool = $_GET['hitool'];
                                          if ($hitool != '') {
                                             $orgnm = mysqli_query($con, "select * from hi_tomi_tools where id='$hitool'");
                                             $orgdetl = mysqli_fetch_object($orgnm);
                                             echo "<option value='" . $orgdetl->id . "'>" . $orgdetl->h_name . "</option>";
                                          }
                                       }
                                       ?>
                                       <option value="">-- Select Tool-- </option>
                                       <?php
                                       $hitoolqry = "SELECT * FROM `hi_tomi_tools` ";
                                       $fethitoolqry = mysqli_query($con, $hitoolqry);
                                       while ($gethitoolj = mysqli_fetch_object($fethitoolqry)) {
                                          echo '<option value="' . $gethitoolj->id . '">' . $gethitoolj->h_name . '</option>';
                                       }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="pname">Assigned to Department</label>
                                       <select name="dpt" id="dpt" class="form-control" style="width:100%">
                                          <?php
                                             if (isset($_GET['dpt'])) {
                                               $dpt = $_GET['dpt'];
                                               if ($dpt != '') {
                                                 $orgnm = mysqli_query($con, "select * from hr_department where id='$dpt'");
                                                 $orgdetl = mysqli_fetch_object($orgnm);
                                                 echo "<option value='" . $orgdetl->id . "'>" . $orgdetl->dept_name . "</option>";
                                               }
                                             }
                                             ?>
                                          <option value="">-- Select Department-- </option>
                                          <?php
                                             $dptqry = "SELECT * FROM `hr_department` where `status`='1' AND id != 0";
                                             $fetdptqry = mysqli_query($con, $dptqry);
                                             while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                 echo '<option value="' . $getdptj->id . '">' . $getdptj->dept_name . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="pname">Assigned by Department</label>
                                       <select name="assbydpt" id="assbydpt" class="form-control">
                                          <?php
                                             if (isset($_GET['assbydpt'])) {
                                                $assbydpt = $_GET['assbydpt'];
                                                if ($assbydpt != '') {
                                                   $assdptnm = mysqli_query($con, "select * from hr_department where id='$assbydpt'");
                                                   $assdptdetl = mysqli_fetch_object($assdptnm);
                                                   echo "<option value='" . $assdptdetl->id . "'>" . $assdptdetl->dept_name . "</option>";
                                                }
                                             }
                                          ?>
                                          <option value="">-- Select Assigned by Department-- </option>
                                          <?php
                                             $assdptqry = "SELECT * FROM `hr_department` where `status`='1' AND id != 0";
                                             $fetassdptqry = mysqli_query($con, $assdptqry);
                                             while ($getassdptj = mysqli_fetch_object($fetassdptqry)) {
                                                echo '<option value="' . $getassdptj->id . '">' . $getassdptj->dept_name . '</option>';
                                             }
                                          ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="pname">Due Date</label>
                                       <div class="input-group" id='datepicker2'>
                                          <input type="text" name="ddate" id="ddate" class="form-control" value="<?php if (isset($_GET['ddate']) ) {
                                             $ddate = $_GET['ddate'];
                                             echo $ddate;
                                             } ?>" placeholder="Due Date " autocomplete="off">
                                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="pname">Assigned By</label>
                                       <select name="assignby" id="assignby" class="form-control" style="width:100%">
                                          <?php
                                             if (isset($_GET['assignby'])) {
                                               $assignby = $_GET['assignby'];
                                               if ($assignby != '') {
                                                 $orgnm = mysqli_query($con, "select * from mstr_emp where  id='$assignby'");
                                                 $orgdetl = mysqli_fetch_object($orgnm);
                                                 echo "<option value='" . $orgdetl->id . "'>" . $orgdetl->fullname . "</option>";
                                               }
                                             }
                                             ?>
                                          <option value="">---   Select Assigned By   ---</option>
                                          <?php
                                             $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                             $efq = mysqli_query($con, $eq);
                                             while ($egq = mysqli_fetch_object($efq)) {
                                               echo '<option value="' . $egq->id . '">' . $egq->fullname . '(' . $egq->designation . ')</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="pname">Assigned To</label>
                                       <select name="assignto" id="assignto" class="form-control" style="width:100%">
                                          <?php
                                             if (isset($_GET['assignto'])) {
                                               $assignto = $_GET['assignto'];
                                               if ($assignto != '') {
                                                 $orgnm = mysqli_query($con, "select * from mstr_emp where  id='$assignto'");
                                                 $orgdetl = mysqli_fetch_object($orgnm);
                                                 echo "<option value='" . $orgdetl->id . "'>" . $orgdetl->fullname . "</option>";
                                               }
                                             }
                                             ?>
                                          <option value="">---  Select Assigned To  ---</option>
                                          <?php
                                             $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                             $efq = mysqli_query($con, $eq);
                                             while ($egq = mysqli_fetch_object($efq)) {
                                             echo '<option value="' . $egq->id . '">' . $egq->fullname . '(' . $egq->designation . ')</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-2 col-sm-2 col-xs-6 mt-3">
                                    <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success" >
                                 </div>
                              </form>
                              <?php
                                 if (isset($_GET['dpt']) || isset($_GET['ludate']) || isset($_GET['ddate'])||isset($_GET['assignby']) || isset($_GET['assignto']) || isset($_GET['status'])) { ?>
                              <div class="col-lg-1 col-md-2 col-sm-2 col-xs-6 mt-3">
                                 <form name='refresh' method='get' action="">
                                    <input type="submit" name="refresh" id="refresh" value="refresh" class="btn btn-primary">
                                 </form>
                              </div>
                              <?php } ?>
                           </div>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body p-1">
                           <div class="table-responsive">
                              <div class="hi-tomi-lists">
                                 <table class="table table-striped" id='alltecbid_table' border='2'>
                                    <thead>
                                       <tr style="background-color:#bec3ac;">
                                          <th>SL.NO</th>
                                          <th>View</th>
                                          <th>Task Type</th>
                                          <th>Tools</th>
                                          <th style="min-width: 180px;">Description</th>
                                          <th>Project</th>
                                          <th>Sub Project</th>
                                          <th>Priority</th>
                                          <th>Assigned By</th>
                                          <th>Assigner Department name</th>
                                          <th> Assigner department head name</th>
                                          <th> Assigner vertical head name</th>
                                          <th>Assigned To</th>
                                          <th> Assignee Department name</th>
                                          <th> Assignee department head name</th>
                                          <th>Assignee vertical head name</th>
                                          <th>Due Date</th>
                                          <th>extended date</th>
                                          <th>Exten No</th>
                                          <th>working days</th>
                                          <th>Attachment</th>
                                          <th>Created On</th>
                                          <th>Created By</th>
                                          <th>Source Of Hitomi</th>
                                          <th>Status</th>
                                          <th>Reason Of Action</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php
                                          if ((isset($_GET['assignto']) && $_GET['assignto'] != '') || (isset($_GET['dpt']) && $_GET['dpt'] != '')) {
                                            $result = mysqli_query($con, "SELECT DISTINCT a.hir_parentid,x.*,y.h_name,z.fullname FROM hi_tomi_details x,`hi_tomi_tools` y, `mstr_emp` z,hi_tomi_resperson_data a  WHERE x.`hi_tools`= y.`id` AND x.`hi_raname` = z.`id` AND x.`hi_raname` = '$empid' AND x.hi_status = '1' AND  x.hi_id = a.hir_parentid $whr_dpt $whr_ddt $whr_assto $whr_assby $whr_status $whr_assbydpt $whr_tool ORDER BY hi_id DESC");
                                          } else {
                                            $result = mysqli_query($con, "SELECT x.*,y.h_name,z.fullname FROM hi_tomi_details x,`hi_tomi_tools` y, `mstr_emp` z WHERE x.`hi_tools`= y.`id` AND x.`hi_raname` = z.`id` AND x.hi_status = '1' AND x.`hi_raname` = '$empid' $whr_dpt $whr_ddt $whr_ludate $whr_assto  $whr_assto $whr_assby $whr_status $whr_assbydpt $whr_tool ORDER BY hi_id DESC");
                                          }
                                            $i = 1;
                                            while ($fetch = mysqli_fetch_object($result)) {
                                            $id = $fetch->hi_id;
                                          ?>
                                       <tr>
                                          <td><?php echo $i; ?></td>
                                          <td><a href="view-hitomi.php?id=<?php echo  $fetch->hi_id; ?>&tab=open_assigned_byme" class="btn btn-primary btn-md">View</a></td>
                                          <td><?php if (!empty($fetch->hi_parentid)) {
                                                   $parent = $fetch->hi_parentid;
                                                   $resultn = mysqli_query($con, "SELECT * FROM `hi_tomi_details` WHERE hi_id = '$parent'");
                                                   $fetchn = mysqli_fetch_object($resultn);
                                                ?>
                                                <button class='userinfo btn btn-link btn-xs' data-toggle="modal" onclick="openModal('<?php echo $fetch->hi_id; ?>')" data-target="#myModal">
                                                   <b>Sub Task</b></button>
                                             <?php } else { ?>
                                                <button class='userinfo btn btn-link btn-xs' data-toggle="modal" onclick="openModal('<?php echo $fetch->hi_id; ?>')" data-target="#myModal">
                                                   <b>Main Task</b></button>
                                             <?php } ?>
                                          </td>
                                          <td><?php echo $fetch->h_name; ?></td>
                                          <td><?php
                                             if (strlen($fetch->hi_desc) > 45) {
                                                echo mb_substr($fetch->hi_desc, 0, 45);
                                             ?>
                                              <a onclick="fulldesc(<?= $fetch->hi_id; ?>)"><strong>Click here to show details</strong></a>
                                             <?php
                                                } else {
                                                   echo $fetch->hi_desc;
                                                }
                                                ?>
                                          </td>
                                          <td><?php
                                             $pid = $fetch->hi_pid;
                                             $sqlprj = mysqli_query($con,"SELECT * FROM `prj_project`  where id = ".$pid." ");
                                             $getsprj = mysqli_fetch_object($sqlprj);
                                             echo $getsprj->pname;
                                             ?></td>
                                          <td><?php
                                             $spid = $fetch->hi_spid;
                                              $sqlsubprj = mysqli_query($con,"SELECT * FROM `prj_subproject`  where id = ".$spid." ");
                                              $getsubprj = mysqli_fetch_object($sqlsubprj);
                                              echo $getsubprj->spname;
                                             ?></td>
                                          <td><?php echo $fetch->hi_priority; ?></td>
                                          <td><?php echo $fetch->fullname; ?></td>
                                          <?php
                                             $cid = $fetch->hi_raname;
                                             $eq = "SELECT * FROM `mstr_emp` WHERE `id`=" . $cid . "";
                                             $efq = mysqli_query($con, $eq);
                                             $egq = mysqli_fetch_object($efq);
                                             if ($egq->mstr_ref_id == 0) {
                                                $resultp = mysqli_query($con, "SELECT x.department_id,y.dept_name,z.fullname FROM `hr_employee_service_register` x,hr_department y,mstr_emp z  where x.department_id = y.id AND x.vertical_head = z.id AND x.emp_name = '$cid'");
                                                 //get assignee vertical head name , department name
                                                $resultdpt = mysqli_query($con, "SELECT z.fullname FROM `hr_employee_service_register` x,mstr_emp z  where x.dept_head = z.id AND x.emp_name = '$cid'");//get assignee department head name
                                             } elseif ($egq->mstr_ref_id != 0) {
                                                $name = $egq->fullname;
                                                $resultp = mysqli_query($con, "SELECT x.department_id,y.dept_name,z.fullname FROM `hr_employee_service_register` x,hr_department y,mstr_emp z  where x.department_id = y.id AND x.vertical_head = z.id AND x.emp_name = '$name'");
                                                //get assignee vertical head name , department name
                                                $resultdpt = mysqli_query($con, "SELECT z.fullname FROM `hr_employee_service_register` x,hr_department y,mstr_emp z  where x.dept_head = z.id AND x.emp_name = '$name'");//get assignee department head name
                                             }
                                             $fetchdpt = mysqli_fetch_object($resultdpt);
                                             $fetchp = mysqli_fetch_object($resultp);
                                             ?>
                                          <td><?php echo $fetchp->dept_name; ?></td>
                                          <td><?php echo $fetchdpt->fullname; ?></td>
                                          <td><?php echo $fetchp->fullname; ?></td>
                                          <td>
                                             <ul>
                                                <?php
                                                   $sl = 0;
                                                   $id = $fetch->hi_id;
                                                   $resultp = mysqli_query($con, "SELECT * FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0");
                                                   while ($fetchp = mysqli_fetch_object($resultp)) {
                                                   $sl++;
                                                   $resid = $fetchp->hir_respersonid;
                                                   $eq = "SELECT * FROM `mstr_emp` WHERE `id`=" . $resid . "";
                                                   $efq = mysqli_query($con, $eq);
                                                   $eres = mysqli_fetch_object($efq);
                                                   ?>
                                                <li><?= $eres->fullname; ?></li>
                                                <?php
                                                   }
                                                   ?>
                                             </ul>
                                          </td>
                                          <td>
                                             <ul>
                                                <?php
                                                   $res = "SELECT * FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0";
                                                   $eres = mysqli_query($con, $res);
                                                   while ($resdata = mysqli_fetch_object($eres)) {
                                                   $cpid = $resdata->hir_respersonid;
                                                   ?>
                                                <li>
                                                   <?php
                                                      $eqp = "SELECT * FROM `mstr_emp` WHERE `id`=" . $cpid . "";
                                                      $efqp = mysqli_query($con, $eqp);
                                                      $egqp = mysqli_fetch_object($efqp);
                                                      if ($egqp->mstr_ref_id == 0) {
                                                         $resultpp = mysqli_query($con, "SELECT x.department_id,y.dept_name FROM `hr_employee_service_register` x,hr_department y where x.department_id = y.id  AND  x.emp_name = '$cpid'"); //get department name
                                                      } elseif ($egqp->mstr_ref_id != 0) {
                                                         $name = $egqp->fullname;
                                                         $resultpp = mysqli_query($con, "SELECT x.department_id,y.dept_name FROM `hr_employee_service_register` x,hr_department y  where x.department_id = y.id  AND  x.emp_name = '$name'"); //get  department name
                                                      }
                                                      $fetchpp = mysqli_fetch_object($resultpp);
                                                      echo $fetchpp->dept_name;
                                                      ?>
                                                </li>
                                                <?php } ?>
                                             </ul>
                                          </td>
                                          <td>
                                             <ul>
                                                <?php
                                                   $res = "SELECT * FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0";
                                                   $eres = mysqli_query($con, $res);
                                                   while ($resdata = mysqli_fetch_object($eres)) {
                                                   $cpid = $resdata->hir_respersonid;
                                                   ?>
                                                <li>
                                                   <?php
                                                      $eqp = "SELECT * FROM `mstr_emp` WHERE `id`=" . $cpid . "";
                                                      $efqp = mysqli_query($con, $eqp);
                                                      $egqp = mysqli_fetch_object($efqp);
                                                      if ($egqp->mstr_ref_id == 0) {
                                                         $resultrp = mysqli_query($con, "SELECT x.department_id,y.dept_name,z.fullname FROM `hr_employee_service_register` x,hr_department y,mstr_emp z  where x.department_id = y.id AND x.dept_head = z.id AND  x.emp_name = '$cpid'"); //get department head name
                                                      } elseif ($egqp->mstr_ref_id != 0) {
                                                         $name = $egqp->fullname;
                                                         $resultrp = mysqli_query($con, "SELECT x.department_id,y.dept_name,z.fullname FROM `hr_employee_service_register` x,hr_department y,mstr_emp z  where x.department_id = y.id AND x.dept_head = z.id AND  x.emp_name = '$name'"); //get department head name
                                                      }
                                                      $fetchrp = mysqli_fetch_object($resultrp);
                                                      echo $fetchrp->fullname;
                                                      ?>
                                                </li>
                                                <?php } ?>
                                             </ul>
                                          </td>
                                          <td>
                                             <ul>
                                                <?php
                                                   $res = "SELECT * FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0";
                                                   $eres = mysqli_query($con, $res);
                                                   while ($resdata = mysqli_fetch_object($eres)) {
                                                   $cpid = $resdata->hir_respersonid;
                                                   ?>
                                                <li>
                                                   <?php
                                                      $eqp = "SELECT * FROM `mstr_emp` WHERE `id`=" . $cpid . "";
                                                      $efqp = mysqli_query($con, $eqp);
                                                      $egqp = mysqli_fetch_object($efqp);
                                                      if ($egqp->mstr_ref_id == 0) {
                                                         $resultpp = mysqli_query($con, "SELECT x.department_id,y.dept_name,z.fullname FROM `hr_employee_service_register` x,hr_department y,mstr_emp z  where x.department_id = y.id AND x.vertical_head = z.id AND  x.emp_name = '$cpid'"); //get vertical head name
                                                      } elseif ($egqp->mstr_ref_id != 0) {
                                                         $name = $egqp->fullname;
                                                         $resultpp = mysqli_query($con, "SELECT x.department_id,y.dept_name,z.fullname FROM `hr_employee_service_register` x,hr_department y,mstr_emp z  where x.department_id = y.id AND x.vertical_head = z.id AND  x.emp_name = '$name'"); //get vertical head name
                                                      }
                                                      $fetchpp = mysqli_fetch_object($resultpp);
                                                      echo $fetchpp->fullname;
                                                      ?>
                                                </li>
                                                <?php } ?>
                                             </ul>
                                          </td>
                                          <td><?php echo date("d/m/Y", strtotime($fetch->hi_duedate)); ?></td>
                                          <td><?php
                                             if($fetch->no_of_extention > 0){
                                             echo date("d/m/Y", strtotime($fetch->latest_extended_date));
                                             }else{
                                                echo 'Not Available';
                                             }
                                             ?></td>
                                          <td><span <?php if($fetch->no_of_extention > 3){ ?>style="color:red;font-size:12px;background-color: antiquewhite;"<?php } ?>><?=
                                             $fetch->no_of_extention; ?></span></td>
                                          <td>
                                             <?php
                                                if($fetch->no_of_extention > 0){
                                                   $duedate = date('Y-m-d', strtotime($fetch->latest_extended_date));
                                                }else{
                                                   $duedate = $fetch->hi_duedate;
                                                }
                                                   $startdate = date('Y-m-d', strtotime($fetch->hi_created_on));
                                                 $datediff = abs(strtotime($duedate) - strtotime($startdate));
                                                 $wdays =  round($datediff / 86400);
                                                 echo ($wdays + 1);
                                                ?>
                                          </td>
                                          <td>
                                             <?php
                                                if(!empty($fetch->hi_file)){
                                                   $file = $fetch->hi_file;
                                                   foreach ( explode( ',', $file ) as $newfile ) {
                                                ?>
                                             <a href="uploads/<?php echo $newfile; ?>" target="_blank" p-3><?=  $newfile; ?></a>
                                             <br><br>
                                             <?php
                                                }
                                                } else{
                                                echo 'Not Available';
                                                }
                                                ?>
                                          </td>
                                          <td><?php echo date("d/m/Y h:m:s", strtotime($fetch->hi_created_on)); ?></td>
                                          <td>
                                             <?php
                                                $cid = $fetch->hi_created_by;
                                                $resultp = mysqli_query($con, "SELECT * FROM  `mstr_emp`  WHERE id='$cid'");
                                                $fetchc = mysqli_fetch_object($resultp);
                                                echo $fetchc->fullname;
                                                ?>
                                          </td>
                                          <td><?php
                                          if(!empty($fetch->hi_srcofhitomi)){
                                          echo $fetch->hi_srcofhitomi;
                                          } else{
                                             echo 'Not Available';
                                          }
                                             ?></td>
                                             <td>
                                                <?php
                                                if ($fetch->hi_status == 0) {
                                                   $status =  'Pending';
                                                   $color = "";
                                                } else if ($fetch->hi_status == 1) {
                                                   $status =  'In Progress';
                                                   $color = "inprogress";
                                                } else if ($fetch->hi_status == 2) {
                                                   $status =  'Completed By Responsible Person';
                                                   $color = "respcomplete";
                                                } else if ($fetch->hi_status == 3) {
                                                   $status =  'Completed By Raiser Person';
                                                   $color = "raisercomplete";
                                                } else if ($fetch->hi_status == 4) {
                                                   $status =  'Reopen';
                                                   $color = "";
                                                } else if ($fetch->hi_status == 5) {
                                                   $status =  'Hold';
                                                   $color = "";
                                                }
                                                ?>
                                                <span class="<?= $color; ?>"><?= $status; ?></span>
                                             </td>
                                       <td>
                                          <?php
                                             if ($fetch->hi_status == 2) {
                                                $status_type = '3';
                                             } else if ($fetch->hi_status == 3) {
                                                $status_type = '3';
                                             } else if ($fetch->hi_status == 4) {
                                                $status_type = '1';
                                             } else if ($fetch->hi_status == 5) {
                                                $status_type = '4';
                                             }else{
                                                $status_type = '';
                                             }
                                             $resultar = mysqli_query($con, "SELECT * FROM `hi_tomi_status_details` WHERE `status_type` = '$status_type' AND  task_id = ".$fetch->hi_id."");

                                             $fetchar = mysqli_fetch_object($resultar);
                                             if(mysqli_num_rows($resultar) > 0){
                                             echo $fetchar->remark;
                                             }else{
                                                echo 'Not Available';
                                             }
                                          ?>
                                       </td>
                                       </tr>
                                       <?php $i++;
                                          } ?>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                           <!-- /.table-responsive -->
                        </div>
                        <!-- /.panel-body -->
                     </div>
                     <!-- /.panel -->
                  </div>
                  <!-- //Body Ends Here -->
               </div>
            </section>
         </div>
         <?php require_once('../footer.php'); ?>
      </div>
   <div id="myModaldescription" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">

   </div>

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
   </div>
   <!-- /#wrapper -->
   <script src="../js/metisMenu.min.js"></script>
   <!-- Custom Theme JavaScript -->
   <script src="../js/startmin.js"></script>

   <script type="text/javascript">
      function fulldesc(hid) {
         var hid = hid;
         $.ajax({
            url: "ajx_hitomidescription.php",
            data: {
               hid: hid
            },
            type: 'POST',
            success: function(data) {
               $('#myModaldescription').modal('show');
               $('#myModaldescription').html(data);
            }
         });
      }
      function openModal(id) {
         var parameter = 'taskdetails';
         $.ajax({
            url: "ajx_hitomidescription.php",
            data: {
               id: id,
               parameter: parameter
            },
            type: 'POST',
            success: function(data) {
               $('#myModal').modal('show');
               $('#myModal').html(data);
               // $('#record_details').html(data);
            }
         });
      }
   </script>
   </body>
</html>