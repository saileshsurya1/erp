<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include('../conditionsformatrix.php');
    include('../functions.php');
    include('../../approvalmatrixfunction.php');
?>

<script>

  $(document).ready(function() {

    $('#jd_table').DataTable({

      pagingType: "full_numbers",

      stateSave: true

    });

  });

</script>
<div class="table-responsive">
  <table class="table table-striped table-bordered" id="jd_table">
    <thead class="bg-dark">
        <tr>

            <th>Sl No.</th>
            <th>JR No.</th>
            <th>JD No.</th>
            <th>JR Date</th>
            <th>JR By</th>
            <th>JD Raised By</th>
            <th>Company Profile</th>
            <th>Job Title</th>
            <th>Department</th>
            <th>Location</th>
            <th>Shifting Time</th>
            <th>Experience</th>
            <th>Stage</th>
            <th>Status</th>
            <th>Created Date & Time</th>
            <th>First Approval Date & Time</th>
            <th>Final Approval Date & Time</th>
            <th>Operations</th>

        </tr>
	</thead>
    <tbody>
		<?php
            $result = mysqli_query($con,"SELECT x.*, z.*,x.`unique_id` AS jd_uniqid,z.`created_on` AS jr_date,x.`created_by` AS jd_req_by FROM `hr_job_description` x, `hr_manpower_requisition` z WHERE x.`mnpwr_req_id` = z.`id` AND (`status_for_approve`='0' OR `status_for_approve`='2')");

                $i=1;
            while($fetch1=mysqli_fetch_object($result))
            {
                $project_id=$subproj_id=$request_amount='';
                $url = 'hr/JD/manage_jd.php';
                $menuid = getMenuById($con,$url);
                $stage_no=$fetch1->stage_approve;
                $stat = $fetch1->status_for_approve;
                $createddate = $fetch1->created_on;
                $created_by=$fetch1->created_by;

                $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch1->req_meb_id'");
                $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                if($ftchnmres1->ref_id != 0){
                  $empname = $ftchnmres1->emp_name;
                } else {
                  $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch1->req_meb_id'");
                  $ftchnmres = mysqli_fetch_object($ftchnmqry);
                  $empname = $ftchnmres->fullname;
                }

                // $jdqry = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch1>jd_req_by'");
                // $jdqryres = mysqli_fetch_object($jdqry);
                // if($jdqryres->ref_id != 0){
                //   $jdby = $jdqryres->emp_name;
                // } else {
                  $jdqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch1->jd_req_by'");
                  $jdqryres = mysqli_fetch_object($jdqry);
                  $jdby = $jdqryres->fullname;
                // }

                $aprv_qry = mysqli_query($con,"SELECT created_on AS aprv_on FROM hr_jd_action_msg WHERE approval_status='1'  AND jd_id=".$fetch1->jd_uniqid);
                $aprv_date_ftch = mysqli_fetch_object($aprv_qry);
                $aprv_date = !empty($aprv_date_ftch->aprv_on) ? date('d-m-Y g:i A', strtotime($aprv_date_ftch->aprv_on)) : '';

                $first_aprv_qry = mysqli_query($con, "SELECT created_on AS first_aprv_on FROM hr_jd_action_msg WHERE approval_status='2' AND jd_id=" . $fetch1->jd_uniqid . " ORDER BY created_on ASC LIMIT 1");
                $first_aprv_date_ftch = mysqli_fetch_object($first_aprv_qry);
                $first_aprv_date = !empty($aprv_date_ftch->first_aprv_on) ? date('d-m-Y g:i A', strtotime($aprv_date_ftch->first_aprv_on)) : '';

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
                $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
                $appr_arr=explode(",",$approvar);
                $emp_id = $_SESSION['ERP_SESS_ID'];
                if(in_array($emp_id,$appr_arr)){
        ?>
            <tr>
                <td><?php echo $i; ?></td>

                <td><?php echo $fetch1->jrno; ?></td>
                <td><?php echo $fetch1->jdno; ?></td>
                <td><?php echo $fetch1->jr_date; ?></td>
                <td><?php echo $empname; ?></td>
                <td><?php echo $jdby; ?></td>

                <td><?php echo $fetch1->comp_prfl; ?></td>

                <td><?php echo $fetch1->job_title; ?></td>
                <td>
                <?php
                    $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch1->department);
                    $dept_ftch = mysqli_fetch_object($dept_qry);
                    echo $dept_ftch->dept_name;
                ?>
                </td>

                <td>
                <?php
                    $lctn_qry = mysqli_query($con,"SELECT * FROM hr_location WHERE status='1' AND id=".$fetch1->job_loc);
                    $lctn_ftch = mysqli_fetch_object($lctn_qry);
                    echo $lctn_ftch->lname;
                ?>
                </td>
                <td><?php echo $fetch1->shift_time; ?></td>
                <td><?php echo $fetch1->experience; ?></td>
                <td>
                    <?php
                          $url = "hr/JD/manage_jd.php";
                          $menuid = getMenuById($con, $url);
                          $stat = $fetch1->status_for_approve;
                          $stage_no = $fetch1->stage_approve;
                          $table = "hr_jd_action_msg";
                          $fieldname = "jd_id";
                          $refid = $fetch1->jd_uniqid;
                          $refcolmn = "approval_status";
                          $getfield = "stage_remark";
                          $empid = $fetch1->jd_req_by;
                          $deptid = getdeptid($con, $empid);

                          if ($stat == '0') {
                              $status = 'Raised';
                          } else {
                              $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                          }

                          if ($stat == '0') {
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
                <td>
                    <?php
                        $stage_no = $fetch1->stage_approve;
                        $stat = $fetch1->status_for_approve;
                        $created_by = $fetch1->jd_req_by;
                        $project_id=$subproj_id=$request_amount='';
                        $url = 'hr/JD/manage_jd.php';
                        $menuid = getMenuById($con,$url);// provide menu id
                        $dept_id = getdeptid($con,$created_by);
                        $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);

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

                <td> <?php $new_date_created_on = date('d-m-Y g:i A', strtotime($fetch1->created_on)); echo $new_date_created_on; ?></td>
                <td><?php echo $first_aprv_date;  ?></td>
                <td><?php echo $aprv_date;  ?></td>
                <td align="center">
                   <a href="<?php echo SITE_URL; ?>/basic/approvals/hr/viewjd.php?id=<?php echo $fetch1->mnpwr_req_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                </td>
            </tr>
        <?php $i++; } }?>
    </tbody>

  </table>
</div>

    <!--
            ::Page Nomenclature::

            # Module Name: HR(Pending Approvel)
            # Page Name: jobdes_1.php
            # About Page:

            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-11-23

            # Modification By: Satyasworup Adhikari
            # Modification Date: 2023-05-12

            # Linked Page(s):
            # Database Tables: hr_jd_action_msg,hr_job_description
    -->