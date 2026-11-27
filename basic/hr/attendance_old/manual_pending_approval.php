<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include('../../approvalmatrixfunction.php');
?>
<script>
  $(document).ready(function() {
    $('#attn_table').DataTable({
      pagingType: "full_numbers",
      stateSave: true
    });
  });
</script>

<div class="table-responsive">
  <h5 class="fw-bolder m-0 pt-1 text-center">Attendance Approval</h5>
  <table class="table table-striped table-bordered" id="attn_table">
    <thead class="bg-dark">
        <tr>
            <th>Sl No</th>
            <th>Type</th>
            <th>Created Date</th>
            <th>Raised By</th>
            <th>Department</th>
            <th>Organization</th>
            <th>Applied Time</th>
            <th>IN/OUT Time</th>
            <th>Status Details</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
	</thead>
    <tbody>
        <?php
        $lstmnthdt =(new DateTime('first day of last month'))->format('Y-m-d');
        $result = mysqli_query($con, "SELECT m.*, z.`dept_name`, y.`fullname`, k.`reporting_person`,p.`organisation` FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.pdate >= '$lstmnthdt' AND m.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-','01')) as date FROM hr_attendance_monthly_details a, hr_attendance_appr_details b WHERE a.unique_id = b.hamd_req_id AND a.mstr_id = '" . $_SESSION['ERP_SESS_ID'] . "' AND b.m_actn='1' ORDER BY date DESC LIMIT 1),'2023-01-01') AS date) AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND ((m.`in_status`='2' AND (m.`in_app_status`='0' OR m.`in_app_status`='2')) OR ((m.`out_status`='2' AND (m.`out_app_status`='0' OR m.`out_app_status`='2')))) ORDER BY m.`pdate` DESC");

            $i=1;
          while($fetch=mysqli_fetch_object($result))
          {
            $url = "hr/attendance/hr_attendance_aprvl.php";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $stage_no = '';
              if($fetch->in_status == '2' && ($fetch->out_status == '2')){
                if ($fetch->in_status == '2' && ($fetch->in_app_status == '8' || $fetch->in_app_status == '1')){
                  $stat = $fetch->out_app_status;
                  $stage_no = $fetch->out_stage;
                }elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '8' || $fetch->in_app_status != '1')){
                  $stat = $fetch->in_app_status;
                  $stage_no = $fetch->in_stage;
                }
              } elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '')) {
                $stat = $fetch->in_app_status;
                $stage_no = $fetch->in_stage;
              } elseif ($fetch->out_status == '2' && ($fetch->out_app_status != '')) {
                $stat = $fetch->out_app_status;
                $stage_no = $fetch->out_stage;
              }
            $table = "hr_att_aprvl_history";
            $fieldname = "mstr_id";
            $refid = $fetch->mstr_emp_id;
            $refcolmn = "aprvl_status";
            $getfield = "remark";
            $empid = $fetch->mstr_emp_id;
            $deptid = getdeptid($con, $empid);
            $approver_array = array();
            $project_id = $subproj_id = $request_amount ='';
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            $approver_array[] = $employeeid;
            //for status...
              if ($stat == '0') {
                $status = 'Raised';
              } else if($stat == '8') {
                $status = 'Auto Approved';
              } else {
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
              }
            //for stage...
            if ($stat == '0' || $stat == '2') {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            } else {
                $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
            }
              if($fetch->in_status=='2' && ($fetch->out_status == '2')){
                if ($fetch->in_status == '2' && ($fetch->in_app_status == '8' || $fetch->in_app_status == '1')){
                  $type = 'OUT';
                  $att_type = $type;
                  $created_on = date('d-m-Y',strtotime($fetch->pdate));
                  $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
                }elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '8' || $fetch->in_app_status != '1')){
                  $type = 'IN';
                  $att_type = $type;
                  $created_on = date('d-m-Y',strtotime($fetch->pdate));
                  $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
                }
              } elseif($fetch->in_status=='2' && ($fetch->in_app_status != '')){
                $type = 'IN';
                $att_type = $type;
                $created_on = date('d-m-Y',strtotime($fetch->pdate));
                $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
              } elseif($fetch->out_status=='2' && ($fetch->out_app_status != '')){
                $type = 'OUT';
                $att_type = $type;
                $created_on = date('d-m-Y',strtotime($fetch->pdate));
                $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
              }
                $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                $created_by = $fetch->fullname;
                $dept_name = $fetch->dept_name;
                $organisation = $fetch->organisation;
                $sessionid = $_SESSION['ERP_SESS_ID'];

            $approver_values = explode(',', $approver_array[0]);
            if(in_array($sessionid,$approver_values)){
      ?>
        <tr align="center">
          <td><?= $i ?></td>
          <td><i><b><?= $att_type; ?></b></i></td>
          <td><?= $created_on ?></td>
          <td><?= $created_by ?></td>
          <td><?= $dept_name ?></td>
          <td><?= $organisation ?></td>
          <td><?= $applied_time ?></td>
          <td><?= $entry_time ?></td>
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
            <a href="<?php echo SITE_URL; ?>/basic/approvals/hr/view_att_pending_aprvl.php?id=<?php echo $fetch->id; ?>&type=<?php echo $type; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> VIEW</a>
          </td>
        </tr>
      <?php $i++; } } ?>
    </tbody>
  </table>
</div>
