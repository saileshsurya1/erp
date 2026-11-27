<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../conditionsformatrix.php');
require_once('../../approvalmatrixfunction.php');
include('../functions.php');
?>

<script>
  $(document).ready(function() {
    $('#manpoerer_table').DataTable({
      pagingType: "full_numbers",
      stateSave: true
    });
  });
</script>
<?php session_start(); ?>

<div class="table-responsive">
  <table class="table table-striped table-bordered" id="manpoerer_table">
    <thead>
      <tr style="background:#5cb85c">
        <th class="text-center">Sl No</th>
        <th class="text-center">JR No</th>
        <th class="text-center">Job Title</th>
        <th class="text-center">Department</th>
        <th class="text-center">Category</th>
        <th class="text-center">Expected CTC</th>
        <th class="text-center">Experience (In Month)</th>
        <th class="text-center">Location</th>
        <th class="text-center">Organization</th>
        <th class="text-center">Request By</th>
        <th class="text-center">Status</th>
        <th class="text-center">Raise Date & Time</th>
        <th class="text-center">Stage</th>
        <th class="text-center">Operation</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $query1 = mysqli_query($con, "SELECT x.*, y.*, x.id as mid,x.created_on as cdate,o.organisation FROM hr_manpower_requisition x LEFT JOIN prj_organisation AS o ON x.org_id = o.id LEFT JOIN hr_department AS y ON x.dept_id = y.id WHERE x.dept_id = y.id AND (x.apprv_status= '0' OR x.apprv_status= '2') ORDER BY x.id DESC");
      $i = 1;
      while ($fetch = mysqli_fetch_object($query1)) {
        $url = "hr/managemanpower_approvallist_new.php";
        $menuid = getMenuById($con, $url);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $stat = $fetch->apprv_status;
        $stage_no = $fetch->aprove_stage;
        $dt = $fetch->created_on;
        $datefomat = getdateformat($con);
        $dts = date($datefomat, strtotime($dt));
        $table = "hr_manpowerreq_message";
        $fieldname = "manpwr_id";
        $refid = $fetch->mid;
        $refcolmn = "approval_status";
        $getfield = "stage_remark";
        $empid = $fetch->req_meb_id;
        $deptid = getdeptid($con, $empid);
        $approver_array = array();
        $project_id = $subproj_id = $request_amount = '';
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
        $approver_array[] = $employeeid;
        //for status...
        if ($stat == '0') {
          $status = 'Raised';
        } else {
          $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
        }
        //for stage...
        if ($stat == '0' || $stat == '2') {
          $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
        } else {
          $data = statuswithother($con, 'hr_manpowerreq_message', 'manpwr_id', $fetch->mid, $stat, 'message_by');
        }
        //for data fetching...

        $jrno = $fetch->jrno;
        $job_title = $fetch->job_title;
        $dept_qry = mysqli_query($con, "SELECT * FROM hr_department WHERE status='1'  AND id=" . $fetch->dept_id);
        $dept_ftch = mysqli_fetch_object($dept_qry);
        $dept_name = $dept_ftch->dept_name;
        $category = $fetch->indept_prom;
        $expected_ctc = $fetch->expected_ctc;
        $experience = $fetch->experience;
        $lctn_qry = mysqli_query($con, "SELECT id,lname FROM hr_location WHERE status='1' AND lname='$fetch->location'");
        $lctn_ftch = mysqli_num_rows($lctn_qry);
        if ($lctn_ftch > 0) {
          $location = $fetch->location;
        } else {
          $lctn_qry = mysqli_query($con, "SELECT id,lname FROM hr_location WHERE status='1' AND id='$fetch->location'");
          $lctn_ftch_a = mysqli_fetch_object($lctn_qry);
          $location = $lctn_ftch_a->lname;
        }
        $organisation = $fetch->organisation;

        $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
        $ftchnmres = mysqli_fetch_object($ftchnmqry);
        $empname =  $ftchnmres->fullname;
        $created_on = date('d-m-Y g:i A', strtotime($fetch->cdate));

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
        $approver_values = explode(',', $approver_array[0]);
        if (in_array($sessionid, $approver_values)) {
      ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $jrno; ?></td>
            <td><?php echo $job_title; ?></td>
            <td><?php echo $dept_name; ?></td>
            <td><?php echo $category; ?></td>
            <td><?php echo $expected_ctc; ?></td>
            <td><?php echo $experience; ?></td>
            <td><?php echo $location; ?></td>
            <td><?php echo $organisation; ?></td>
            <td><?php echo $empname; ?></td>
            <td><?php echo $created_on; ?></td>
            <td><?php echo '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>'; ?></td>
            <td><?php echo '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>'; ?></td>
            <td class="text-center">
              <a href="hr/viewjr.php?id=<?php echo $fetch->mid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
            </td>
          </tr>
      <?php $i++; } } ?>
    </tbody>
  </table>
</div>

<!-- 
            ::Page Nomenclature::

            # Module Name: HR(Pending Approvel)
            # Page Name: manpowereqaprvl.php
            # About Page: 
        
            # Creation By: SMITA Mishra
            # Creation Date: 

            # Modification By: Subhankar Tripathy
            # Modification Date: 2022-11-23

            # Linked Page(s): 
            # Database Tables: hr_manpowerreq_message,hr_manpower_requisition
        -->