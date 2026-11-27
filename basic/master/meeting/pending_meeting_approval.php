<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    // include('../conditionsformatrix.php');
    // include('../functions.php');
    include('../../approvalmatrixfunction.php');
?>

<script>
  $(document).ready(function() {
    $('#meeting_table').DataTable({
      pagingType: "full_numbers",
      stateSave: true
    });
  });
</script>
<style>
  #meeting_table tr td div{
    overflow-y: auto;
    overflow-x: hidden;
    max-height: 70px;
    overscroll-behavior: contain;
  }
</style>
<div class="table-responsive">
  <table class="table table-striped table-bordered" id="meeting_table">
    <thead class="bg-dark">
        <tr>
          <th>Sl No</th>
          <th>Meet No</th>
          <th>Meet Type</th>
          <th>Participate Members</th>
          <th>Meet Date</th>
          <th>Created By</th>
          <th>Department Name</th>
          <th>Created Date</th>
          <th>Status</th>
          <th>Stage</th>
          <th>Operation</th>
        </tr>
     </thead>
    <tbody>
        <?php
        $result = mysqli_query($con, "SELECT x.*, y.`meet_type`, d.`dept_name`, z.`fullname` AS created_by_fullname, GROUP_CONCAT(DISTINCT m.`fullname` ORDER BY m.`fullname` SEPARATOR ',') AS member_fullnames FROM master_meeting x JOIN master_meeting_type y ON x.`meet_type` = y.`id` JOIN mstr_emp z ON x.`created_by` = z.`id` LEFT JOIN master_meeting_member a ON x.`meet_id` = a.`meeting_main_id` LEFT JOIN mstr_emp m ON a.`members` = m.`id` JOIN hr_department d ON x.`dept_name` = d.`id` WHERE x.`meet_type` = y.`id` AND x.`created_by` = z.`id` AND (x.`approval_status`= '0' OR x.`approval_status`= '2') GROUP BY x.`meet_id` ORDER BY x.`created_on` DESC");

            $i=1;
          while($fetch=mysqli_fetch_object($result))
          {
            $url = "master/meeting/meeting_approval.php";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $fetch->approval_status;
            $stage_no = $fetch->approval_stage;
            $table = "master_meeting_history";
            $fieldname = "meet_main_id";
            $refid = $fetch->meet_id;
            $refcolmn = "approve_status";
            $getfield = "stage_remark";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $project_id = $subproj_id = $request_amount ='';
            $approvar = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            $appr_arr=explode(",",$approvar);
            //for status...
              if ($stat == '0') {
                  $status = 'Raised';
              } else {
                  $status = getstatus($con, $table, $fieldname, '"'.$refid.'"', $getfield, $refcolmn);
              }
            //for stage...
            if ($stat == '0' || $stat == '2') {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            } else {
                $data = statuswithother($con, 'master_meeting_history', 'meet_main_id', '"'.$refid.'"', $stat, 'action_by');
            }
            //for data fetching...
            $meet_id = $fetch->meet_id;
            $meet_type = $fetch->meet_type;
            $no_emp[] = "<b class='text-danger'>No Employees Found.</b>";
            $emp_names = isset($fetch->member_fullnames) ? explode(',', $fetch->member_fullnames) : $no_emp;
            $meet_date = date('d-m-Y', strtotime($fetch->meet_date));
            $empname = $fetch->created_by_fullname;
            $created_on = date('d-m-Y', strtotime($fetch->created_on));
            $sessionid = $_SESSION['ERP_SESS_ID'];
            //for status color...
            $st_style = '';

            switch ($stat) {
                case '0':
                    $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                    break;
                case '6':
                    $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                    break;
                case '3':
                    $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                    break;
                case '1':
                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                default:
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
            }
            //for stage color...

            $stg_cl = '';
            switch ($stat) {
                case '0':
                    $stg_cl .= 'color:#cf8e09';
                    break;
                case '6':
                    $stg_cl .= 'color:#ed063ed6';
                    break;
                case '3':
                    $stg_cl .= 'color:#a74402';
                    break;
                case '1':
                    $stg_cl .= 'color:#419f0f';
                    break;
                default:
                    $stg_cl .= 'color:#696cff';
                    break;
            }
            if(in_array($sessionid,$appr_arr)){
      ?>
        <tr align="center">
          <td><?= $i ?></td>
          <td><i><b><?= $fetch->meet_id ?></b></i></td>
          <td><?= $fetch->meet_type ?></td>
          <td>
            <div>
              <?php
              $names = explode(',' , $fetch->member_fullnames);
              foreach ($names as $emp_name) { ?>
                <b><?= $emp_name ?></b></br>
              <?php } ?>
            </div>
          </td>
          <td><?= date('d-m-Y', strtotime($fetch->meet_date)) ?></td>
          <td><?= $empname ?></td>
          <td><?= $fetch->dept_name ?></td>
          <td><?= date('d-m-Y h:i:s', strtotime($fetch->created_on)) ?></td>
          <td>
            <?php
              if ($stat == '0') {
                echo '<span style="color:#cf8e09"><b>' . $data . '</b></span>';

              }elseif ($stat == '6') {
                echo '<span style="color:#ed063ed6"><b>' . $data . '</b></span>';

              }
              elseif ($stat == '3') {
                echo '<span style="color:#a74402"><b>' . $data . '</b></span>';

              } elseif ($stat == '1') {
                 echo '<span style="color:#419f0f"><b>' . $data . '</b></span>';

              }else{
                echo '<span style="color:#696cff"><b>' . $data . '</b></span>';
              }
            ?>
          </td>
          <td class="text-center">
            <?php if ($stat == '0') {
                echo '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;">' . $status . '</span>';

              }elseif ($stat == '6') {
                echo '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';

              }
              elseif ($stat == '3') {
                echo '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';

              } elseif ($stat == '1') {
                 echo '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';

              }else{
                echo '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status . '</span>';
              }
            ?>
          </td>
          <td class="side oprtn">
            <a onclick="window.open('<?php echo SITE_URL; ?>/basic/master/meeting/view_pending_meeting_approval.php?id=<?= $fetch->meet_id ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
          </td>
        </tr>
      <?php $i++; } } ?>
    </tbody>
  </table>
</div>