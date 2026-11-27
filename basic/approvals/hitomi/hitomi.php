<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script> -->

<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">

<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#mypend').DataTable({
    "pagingType": "simple_numbers"
    });
   });

function fulldesc(hid) {
   var hid = hid;
   $.ajax({
      url: "hitomi/ajx_hitomidescription.php",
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
            url: "hitomi/ajx_hitomidescription.php",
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
<?php if($_GET['type'] == 'hitomitome'){?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pending (<?php echo totalhitomiassignedtome($con,$sessionid); ?>)</a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">

              <div class="tab-pane fade active in" id="tab-primary-2">
                <div class="table-responsive">
                  <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                      <tr style="background-color:#bec3ac;">
                        <th>SL.NO</th>
                                    <th>View</th>
                                       <th>Task Type</th>
                                    <th>Tools</th>
                                    <th>Description</th>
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
                                    <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        $empid = $_SESSION['ERP_SESS_ID'];
                        $result = mysqli_query($con, "SELECT x.*,y.h_name,z.fullname FROM hi_tomi_details x,`hi_tomi_tools` y, `mstr_emp` z ,hi_tomi_resperson_data a WHERE x.`hi_tools`= y.`id` AND x.`hi_raname` = z.`id` AND x.`hi_id` = a.`hir_parentid` AND a.`hir_respersonid` = '$empid' AND x.hi_status IN ('0','4') AND a.hir_status = 0 ORDER BY hi_id DESC");
                        $count = mysqli_num_rows($result);
                        $i = 1;
                        while ($fetch = mysqli_fetch_object($result)) {
                        $id = $fetch->hi_id;
                      ?>
                      <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><a href="<?php echo SITE_URL; ?>/basic/hitomi/view-hitomi.php?id=<?php echo  $fetch->hi_id; ?>&types=hitomitome&count=<?= $count; ?>" class="btn btn-primary btn-md">View</a></td>
                                          <td><?php if (!empty($fetch->hi_parentid)) {
                                                   $parent = $fetch->hi_parentid;
                                                   $resultn = mysqli_query($con, "SELECT * FROM `hi_tomi_details` WHERE hi_id = '$parent'");
                                                   $fetchn = mysqli_fetch_object($resultn);
                                                ?>
                                                <a class='userinfo btn btn-link btn-xs' onclick="openModal(<?php echo $fetch->hi_id; ?>)" >
                                                   <b>Sub Task</b></a>
                                             <?php } else { ?>
                                                <a class='userinfo btn btn-link btn-xs' onclick="openModal(<?php echo $fetch->hi_id; ?>)" >
                                                   <b>Main Task</b></a>
                                             <?php } ?>
                                          </td>
                                       <td><?php echo $fetch->h_name; ?></td>
                                       <td><?php
                                             if (strlen($fetch->hi_desc) > 45) {
                                                echo mb_substr($fetch->hi_desc, 0, 45);
                                             ?>
                                             <a href="#" onclick="fulldesc(<?= $fetch->hi_id; ?>)"><strong>Click here to show details</strong></a>
                                          <?php
                                             } else {
                                                echo $fetch->hi_desc;
                                             }
                                          ?>
                                       </td>
                                       <td><?php
                                          $pid = $fetch->hi_pid;
                                          $sqlprj = mysqli_query($con,"SELECT pname FROM `prj_project`  where id = ".$pid." ");
                                          $getsprj = mysqli_fetch_object($sqlprj);
                                          echo $getsprj->pname;
                                        ?></td>
                                       <td><?php
                                            $spid = $fetch->hi_spid;
                                             $sqlsubprj = mysqli_query($con,"SELECT spname FROM `prj_subproject`  where id = ".$spid." ");
                                             $getsubprj = mysqli_fetch_object($sqlsubprj);
                                             echo $getsubprj->spname;
                                        ?></td>
                                       <td><?php echo $fetch->hi_priority; ?></td>
                                       <td><?php echo $fetch->fullname; ?></td>
                                       <?php
                                          $cid = $fetch->hi_raname;
                                          $eq = "SELECT mstr_ref_id,fullname FROM `mstr_emp` WHERE `id`=" . $cid . "";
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
                                                $resultp = mysqli_query($con, "SELECT hir_respersonid FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0");
                                                while ($fetchp = mysqli_fetch_object($resultp)) {
                                                $sl++;
                                                $resid = $fetchp->hir_respersonid;
                                                $eq = "SELECT fullname FROM `mstr_emp` WHERE `id`=" . $resid . "";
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
                                             $res = "SELECT hir_respersonid FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0";
                                             $eres = mysqli_query($con, $res);
                                             while ($resdata = mysqli_fetch_object($eres)) {
                                             $cpid = $resdata->hir_respersonid;
                                          ?>
                                          <li>
                                             <?php
                                                $eqp = "SELECT mstr_ref_id,fullname FROM `mstr_emp` WHERE `id`=" . $cpid . "";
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
                                             $res = "SELECT hir_respersonid FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0";
                                             $eres = mysqli_query($con, $res);
                                             while ($resdata = mysqli_fetch_object($eres)) {
                                             $cpid = $resdata->hir_respersonid;
                                          ?>
                                          <li>
                                             <?php
                                                $eqp = "SELECT mstr_ref_id,fullname FROM `mstr_emp` WHERE `id`=" . $cpid . "";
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
                                             $res = "SELECT hir_respersonid FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0";
                                             $eres = mysqli_query($con, $res);
                                             while ($resdata = mysqli_fetch_object($eres)) {
                                             $cpid = $resdata->hir_respersonid;
                                          ?>
                                          <li>
                                             <?php
                                                $eqp = "SELECT mstr_ref_id,fullname FROM `mstr_emp` WHERE `id`=" . $cpid . "";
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
                                             echo 'NA';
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
                                          <a href="<?php echo SITE_URL; ?>/basic/hitomi/uploads/<?php echo $newfile; ?>" target="_blank" p-3><?=  $newfile; ?></a>
                                           <br><br>
                                             <?php
                                                }
                                             } else{
                                                echo 'NA';
                                             }
                                          ?>
                                       </td>
                                       <td><?php echo date("d/m/Y h:m:s", strtotime($fetch->hi_created_on)); ?></td>
                                       <td>
                                          <?php
                                             $cid = $fetch->hi_created_by;
                                             $resultp = mysqli_query($con, "SELECT fullname FROM  `mstr_emp`  WHERE id='$cid'");
                                             $fetchc = mysqli_fetch_object($resultp);
                                             echo $fetchc->fullname;
                                          ?>
                                       </td>
                                       <td>
                                          <?php
                                             if ($fetch->hi_status == 0) {
                                                echo 'Pending';
                                             } else if ($fetch->hi_status == 1) {
                                                echo 'In Progress';
                                             } else if ($fetch->hi_status == 2) {
                                                echo 'Completed By Responsible Person';
                                             } else if ($fetch->hi_status == 3) {
                                                echo 'Completed By Raiser Person';
                                             } else if ($fetch->hi_status == 4) {
                                                echo 'Reopen';
                                             } else if ($fetch->hi_status == 5) {
                                                echo 'Hold';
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
</div>
<?php }elseif($_GET['type'] == 'hitomibyme'){ ?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo totalhitomiassignedbyme($con,$sessionid); ?>)</a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">
              <div class="tab-pane fade active in" id="tab-primary-2">
                <div class="table-responsive">
                  <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                      <tr style="background-color:#bec3ac;">
                        <th>SL.NO</th>
                                    <th>View</th>
                                    <th>Task Type</th>
                                    <th>Tools</th>
                                    <th>Description</th>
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
                                    <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                      $empid = $_SESSION['ERP_SESS_ID'];
                     $result = mysqli_query($con, "SELECT x.*,y.h_name,z.fullname FROM hi_tomi_details x,`hi_tomi_tools` y, `mstr_emp` z WHERE x.`hi_tools`= y.`id` AND x.`hi_raname` = z.`id` AND x.hi_status IN ('0','4') AND x.`hi_raname` = '$empid' ORDER BY hi_id DESC");
                     $count = mysqli_num_rows($result);
                      $i = 1;
                      while ($fetch = mysqli_fetch_object($result)) {
                      $id = $fetch->hi_id;
                    ?>
                      <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><a href="<?php echo SITE_URL; ?>/basic/hitomi/view-hitomi.php?id=<?php echo  $fetch->hi_id; ?>&types=hitomibyme&count=<?= $count; ?>" class="btn btn-primary btn-md">View</a></td>
                                          <td><?php if (!empty($fetch->hi_parentid)) {
                                                   $parent = $fetch->hi_parentid;
                                                   $resultn = mysqli_query($con, "SELECT * FROM `hi_tomi_details` WHERE hi_id = '$parent'");
                                                   $fetchn = mysqli_fetch_object($resultn);
                                                ?>
                                                <a class='userinfo btn btn-link btn-xs'  onclick="openModal(<?php echo $fetch->hi_id; ?>)">
                                                   <b>Sub Task</b></a>
                                             <?php } else { ?>
                                                <a class='userinfo btn btn-link btn-xs' onclick="openModal(<?php echo $fetch->hi_id; ?>)">
                                                   <b>Main Task</b></a>
                                             <?php } ?>
                                          </td>
                                       <td><?php echo $fetch->h_name; ?></td>
                                       <td><?php
                                             if (strlen($fetch->hi_desc) > 45) {
                                                echo mb_substr($fetch->hi_desc, 0, 45);
                                             ?>
                                             <a href="#" onclick="fulldesc(<?= $fetch->hi_id; ?>)"><strong>Click here to show details</strong></a>
                                          <?php
                                             } else {
                                                echo $fetch->hi_desc;
                                             }
                                          ?>
                                       </td>
                                       <td><?php
                                          $pid = $fetch->hi_pid;
                                          $sqlprj = mysqli_query($con,"SELECT pname FROM `prj_project`  where id = ".$pid." ");
                                          $getsprj = mysqli_fetch_object($sqlprj);
                                          echo $getsprj->pname;
                                        ?></td>
                                       <td><?php
                                            $spid = $fetch->hi_spid;
                                             $sqlsubprj = mysqli_query($con,"SELECT spname FROM `prj_subproject`  where id = ".$spid." ");
                                             $getsubprj = mysqli_fetch_object($sqlsubprj);
                                             echo $getsubprj->spname;
                                        ?></td>
                                       <td><?php echo $fetch->hi_priority; ?></td>
                                       <td><?php echo $fetch->fullname; ?></td>
                                       <?php
                                          $cid = $fetch->hi_raname;
                                          $eq = "SELECT mstr_ref_id,fullname FROM `mstr_emp` WHERE `id`=" . $cid . "";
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
                                                $resultp = mysqli_query($con, "SELECT hir_respersonid FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0");
                                                while ($fetchp = mysqli_fetch_object($resultp)) {
                                                $sl++;
                                                $resid = $fetchp->hir_respersonid;
                                                $eq = "SELECT fullname FROM `mstr_emp` WHERE `id`=" . $resid . "";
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
                                             $res = "SELECT hir_respersonid FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0";
                                             $eres = mysqli_query($con, $res);
                                             while ($resdata = mysqli_fetch_object($eres)) {
                                             $cpid = $resdata->hir_respersonid;
                                          ?>
                                          <li>
                                             <?php
                                                $eqp = "SELECT mstr_ref_id,fullname FROM `mstr_emp` WHERE `id`=" . $cpid . "";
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
                                             $res = "SELECT hir_respersonid FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0";
                                             $eres = mysqli_query($con, $res);
                                             while ($resdata = mysqli_fetch_object($eres)) {
                                             $cpid = $resdata->hir_respersonid;
                                          ?>
                                          <li>
                                             <?php
                                                $eqp = "SELECT mstr_ref_id,fullname FROM `mstr_emp` WHERE `id`=" . $cpid . "";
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
                                             $res = "SELECT hir_respersonid FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0";
                                             $eres = mysqli_query($con, $res);
                                             while ($resdata = mysqli_fetch_object($eres)) {
                                             $cpid = $resdata->hir_respersonid;
                                          ?>
                                          <li>
                                             <?php
                                                $eqp = "SELECT mstr_ref_id,fullname FROM `mstr_emp` WHERE `id`=" . $cpid . "";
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
                                             echo 'NA';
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
                                                echo 'NA';
                                             }
                                          ?>
                                       </td>
                                       <td><?php echo date("d/m/Y h:m:s", strtotime($fetch->hi_created_on)); ?></td>
                                       <td>
                                          <?php
                                             $cid = $fetch->hi_created_by;
                                             $resultp = mysqli_query($con, "SELECT fullname FROM  `mstr_emp`  WHERE id='$cid'");
                                             $fetchc = mysqli_fetch_object($resultp);
                                             echo $fetchc->fullname;
                                          ?>
                                       </td>
                                       <td>
                                          <?php
                                             if ($fetch->hi_status == 0) {
                                                echo 'Pending';
                                             } else if ($fetch->hi_status == 1) {
                                                echo 'In Progress';
                                             } else if ($fetch->hi_status == 2) {
                                                echo 'Completed By Responsible Person';
                                             } else if ($fetch->hi_status == 3) {
                                                echo 'Completed By Raiser Person';
                                             } else if ($fetch->hi_status == 4) {
                                                echo 'Reopen';
                                             } else if ($fetch->hi_status == 5) {
                                                echo 'Hold';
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
<?php }elseif($_GET['type'] == 'finalcompletebyme'){ ?>
   <div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo totalhitomifinalcomplete($con,$sessionid); ?>)</a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">
              <div class="tab-pane fade active in" id="tab-primary-2">
                <div class="table-responsive">
                  <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                      <tr style="background-color:#bec3ac;">
                        <th>SL.NO</th>
                        <th>View</th>
                        <th>Task Type</th>
                        <th>Tools</th>
                        <th>Description</th>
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
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                        $empid = $_SESSION['ERP_SESS_ID'];
                        $result = mysqli_query($con, "SELECT x.*,y.h_name,z.fullname FROM hi_tomi_details x,`hi_tomi_tools` y, `mstr_emp` z WHERE x.`hi_tools`= y.`id` AND x.`hi_raname` = z.`id` AND x.hi_status = '2' AND x.`hi_raname` = '$empid' ORDER BY hi_id DESC");
                        $count = mysqli_num_rows($result);
                        $i = 1;
                        while ($fetch = mysqli_fetch_object($result)) {
                        $id = $fetch->hi_id;
                    ?>
                      <tr>
                           <td><?php echo $i; ?></td>
                           <td><a href="<?php echo SITE_URL; ?>/basic/hitomi/view-hitomi.php?id=<?php echo  $fetch->hi_id; ?>&types=finalcomplete&count=<?= $count; ?>" class="btn btn-primary btn-md">View</a></td>
                           <td><?php if (!empty($fetch->hi_parentid)) {
                                    $parent = $fetch->hi_parentid;
                                    $resultn = mysqli_query($con, "SELECT * FROM `hi_tomi_details` WHERE hi_id = '$parent'");
                                    $fetchn = mysqli_fetch_object($resultn);
                                 ?>
                                 <a class='userinfo btn btn-link btn-xs' onclick="openModal(<?php echo $fetch->hi_id; ?>)" >
                                    <b>Sub Task</b></a>
                              <?php } else { ?>
                                 <a class='userinfo btn btn-link btn-xs'  onclick="openModal(<?php echo $fetch->hi_id; ?>)" >
                                    <b>Main Task</b></a>
                              <?php } ?>
                           </td>
                           <td><?php echo $fetch->h_name; ?></td>
                           <td><?php
                                 if (strlen($fetch->hi_desc) > 45) {
                                    echo mb_substr($fetch->hi_desc, 0, 45);
                                 ?>
                                 <a href="#" onclick="fulldesc(<?= $fetch->hi_id; ?>)"><strong>Click here to show details</strong></a>
                              <?php
                                 } else {
                                    echo $fetch->hi_desc;
                                 }
                              ?>
                           </td>
                           <td><?php
                              $pid = $fetch->hi_pid;
                              $sqlprj = mysqli_query($con,"SELECT pname FROM `prj_project`  where id = ".$pid." ");
                              $getsprj = mysqli_fetch_object($sqlprj);
                              echo $getsprj->pname;
                              ?></td>
                           <td><?php
                                 $spid = $fetch->hi_spid;
                                 $sqlsubprj = mysqli_query($con,"SELECT spname FROM `prj_subproject`  where id = ".$spid." ");
                                 $getsubprj = mysqli_fetch_object($sqlsubprj);
                                 echo $getsubprj->spname;
                              ?></td>
                           <td><?php echo $fetch->hi_priority; ?></td>
                           <td><?php echo $fetch->fullname; ?></td>
                           <?php
                              $cid = $fetch->hi_raname;
                              $eq = "SELECT mstr_ref_id,fullname FROM `mstr_emp` WHERE `id`=" . $cid . "";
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
                                    $resultp = mysqli_query($con, "SELECT hir_respersonid FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0");
                                    while ($fetchp = mysqli_fetch_object($resultp)) {
                                    $sl++;
                                    $resid = $fetchp->hir_respersonid;
                                    $eq = "SELECT fullname FROM `mstr_emp` WHERE `id`=" . $resid . "";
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
                                 $res = "SELECT hir_respersonid FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0";
                                 $eres = mysqli_query($con, $res);
                                 while ($resdata = mysqli_fetch_object($eres)) {
                                 $cpid = $resdata->hir_respersonid;
                              ?>
                              <li>
                                 <?php
                                    $eqp = "SELECT mstr_ref_id,fullname FROM `mstr_emp` WHERE `id`=" . $cpid . "";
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
                                 $res = "SELECT hir_respersonid FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0";
                                 $eres = mysqli_query($con, $res);
                                 while ($resdata = mysqli_fetch_object($eres)) {
                                 $cpid = $resdata->hir_respersonid;
                              ?>
                              <li>
                                 <?php
                                    $eqp = "SELECT mstr_ref_id,fullname FROM `mstr_emp` WHERE `id`=" . $cpid . "";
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
                                 $res = "SELECT hir_respersonid FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND hir_status = 0";
                                 $eres = mysqli_query($con, $res);
                                 while ($resdata = mysqli_fetch_object($eres)) {
                                 $cpid = $resdata->hir_respersonid;
                              ?>
                              <li>
                                 <?php
                                    $eqp = "SELECT mstr_ref_id,fullname FROM `mstr_emp` WHERE `id`=" . $cpid . "";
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
                                 echo 'NA';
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
                                    echo 'NA';
                                 }
                              ?>
                           </td>
                           <td><?php echo date("d/m/Y h:m:s", strtotime($fetch->hi_created_on)); ?></td>
                           <td>
                              <?php
                                 $cid = $fetch->hi_created_by;
                                 $resultp = mysqli_query($con, "SELECT fullname FROM  `mstr_emp`  WHERE id='$cid'");
                                 $fetchc = mysqli_fetch_object($resultp);
                                 echo $fetchc->fullname;
                              ?>
                           </td>
                           <td>
                              <?php
                                 if ($fetch->hi_status == 0) {
                                    echo 'Pending';
                                 } else if ($fetch->hi_status == 1) {
                                    echo 'In Progress';
                                 } else if ($fetch->hi_status == 2) {
                                    echo 'Completed By Responsible Person';
                                 } else if ($fetch->hi_status == 3) {
                                    echo 'Completed By Raiser Person';
                                 } else if ($fetch->hi_status == 4) {
                                    echo 'Reopen';
                                 } else if ($fetch->hi_status == 5) {
                                    echo 'Hold';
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
<?php }?>


<div id="myModaldescription" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
</div>

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
</div>
<!-- /row ends here -->