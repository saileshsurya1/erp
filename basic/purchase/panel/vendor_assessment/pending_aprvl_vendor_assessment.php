<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include('../../../approvalmatrixfunction.php');
?>

<script>
  $(document).ready(function() {
    $('#vendor_assn_table').DataTable({
      pagingType: "full_numbers",
      stateSave: true
    });
  });
</script>

<div class="table-responsive">
  <table class="table table-striped table-bordered" id="vendor_assn_table">
    <thead class="bg-dark">
        <tr>
            <th>Sl No</th>
            <th>Company Name</th>
            <th>Company Type</th>
            <th>Incorporation Date</th>
            <th>Contact Person</th>
            <th>Contact Number</th>
            <th>Email</th>
            <th>Website</th>
            <th>Contact Person Deg.</th>
            <th>Adhar number</th>
            <th>Contact Pan</th>
            <th>Company Address</th>
            <th>Registration Number</th>
            <th>Tax Id</th>
            <th>Certifications</th>
            <th>Industry Membership</th>
            <th>Created By</th>
            <th>Created On</th>
            <th>Status Details</th>
            <th>Status</th>
            <th>Operation</th>
        </tr>
	</thead>
    <tbody>
        <?php
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $result = mysqli_query($con,"SELECT x.*, y.fullname FROM pur_vendor_assessment x JOIN mstr_emp y ON y.id = x.created_by WHERE (x.`approval_status` = '0' OR x.`approval_status` = '2')");
        $i=1;
          while($fetch=mysqli_fetch_object($result))
          {
            $url = "purchase/panel/vendor_assessment/pending_vendor_assessments.php";
            $menuid = getMenuById($con, $url);
            $stat = $fetch->approval_status;
            $stage_no = $fetch->approval_stage;
            $table = "pur_vendor_assessments_history";
            $fieldname = "vendor_main_id";
            $refid = $fetch->id;
            $refcolmn = "approve_status";
            $getfield = "stage_remark";
            $empid = $fetch->created_by;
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
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, 'action_by');
            }
            //for data fetching...
            $company_name = $fetch->company_name;
            $company_type = $fetch->company_type;
            $incorporation_date = date('d-m-Y', strtotime($fetch->incorporation_date));
            $contact_person = $fetch->contact_person;
            $contact_number = $fetch->contact_number;
            $email = $fetch->email;
            $website = $fetch->website;
            $contact_person_deg = $fetch->contact_person_deg;
            $adhar_number = $fetch->adhar_number;
            $contact_pan = $fetch->contact_pan;
            $company_address = $fetch->company_address;
            $registration_number = $fetch->registration_number;
            $tax_id = $fetch->tax_id;
            $certifications = $fetch->certifications;
            $industry_membership = $fetch->industry_membership;
            $emp_name = $fetch->fullname;
            $created_on = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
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

            if(in_array($sessionid,$approver_values)){
      ?>
        <tr align="center">
            <td><?= $i ?></td>
            <td><i><b><?= $company_name; ?></b></i></td>
            <td><?= $company_type ?></td>
            <td><?= $incorporation_date ?></td>
            <td><?= $contact_person ?></td>
            <td><?= $contact_number ?></td>
            <td><?= $email ?></td>
            <td><?= $website ?></td>
            <td><?= $contact_person_deg ?></td>
            <td><?= $adhar_number ?></td>
            <td><?= $contact_pan ?></td>
            <td><?= $company_address ?></td>
            <td><?= $registration_number ?></td>
            <td><?= $tax_id ?></td>
            <td><?= $certifications ?></td>
            <td><?= $industry_membership ?></td>
            <td><?= $emp_name ?></td>
            <td><?= $created_on ?></td>
            <td><span class="badgepending" style="<?= $st_style ?>"><?= $status ?></span></td>
            <td><span style="<?= $stg_cl ?>"><b><?= $data ?></b></span></td>
            <td class="side oprtn">
                <a target="_blank" href="<?php echo SITE_URL; ?>/basic/purchase/panel/vendor_assessment/view_vendor_assignment.php?id=<?php echo $fetch->id ?>&page=pnd_aprvl" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
            </td>
        </tr>
      <?php $i++; } } ?>
    </tbody>
  </table>
</div>