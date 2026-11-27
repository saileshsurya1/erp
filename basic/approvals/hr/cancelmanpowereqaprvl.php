<?php 
    require_once('../../auth.php');
    require_once('../../config.php');
    include('../conditionsformatrix.php'); 
    require_once('../../approvalmatrixfunction.php');
    include('../functions.php'); 
?>


<script>

  $(document).ready(function() {

    $('#telecaller_table').DataTable({

      pagingType: "full_numbers",

      stateSave: true

    });

  });

</script>
<?php session_start(); ?>



<div class="table-responsive">
    <table class="table table-striped table-bordered" id="telecaller_table">
        <thead class="bg-dark">
            <tr>
                <th class="sn sorting slnocol3">Sl No</th>
                <th class="text-center pi sorting jrno3">JR No</th>
                <th class="text-center viewp sorting datecol3">Date</th>
                <th class="invoicenum sorting jrtitle3">Job Title</th>
                <th class="text-center rwqno sorting deptcol3">Department</th>
                <th class="text-center">Job Location</th>
                <th class="text-center platform sorting exprnce3">Experience (In Month)</th>
                <th class="text-center">No. Of Position Required</th>
                <th class="text-center">No. Of Position Filled</th>
                <th class="text-center">Status</th>
                <th class="text-center">Req Stage</th>
                <th class="text-center">Recruiter</th>
                <th class="text-center viewp sorting oprtn3">Action</th>
            </tr>
        </thead>

        <tbody id="apprv_list_data_show">
            <?php
                $query3 = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x,`manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND (z.`cancel_aprval_status`='0' OR z.`cancel_aprval_status`='2')");
            
                $k = 1;
                while($fetch3 = mysqli_fetch_object($query3)) {
                        $emp_id = $_SESSION['ERP_SESS_ID'];
                        $stage_no = $fetch3->stage_no;
                        $stat = $fetch3->cancel_aprval_status;
                        $url = 'hr/recruiter_assignment.php';
                        $menuid = getMenuById($con,$url);// provide menu id
                        $empid = $fetch3->cancel_by;
                        $dept_id = getdeptid($con, $empid);
                        $prj_id = $subprj_id = $requestamt = '';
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

                        $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$empid);
                        $appr_arr=explode(",",$approvar);
                        if(in_array($emp_id,$appr_arr)){
            ?>
                <tr> 
                    <td class="slnocol3"><?php echo $k; ?></td> 
                    <td class="jrno3"><?php echo $fetch3->jrno; ?></td>
                    <td class="datecol3"> 
                        <?php 
                        $new_date_created_on = date('d-m-Y', strtotime($fetch3->created_on)); echo $new_date_created_on; 
                        ?>  
                    </td>
                    <td class="jrtitle3"><?php echo $fetch3->job_title; ?></td>
                    <td class="deptcol3">
                        <?php
                        $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch3->dept_id);
                        $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                        echo $dept_ftch3->dept_name; 
                        ?>
                    </td>

                    <td class="paygrde3">
                        <?php
                        $query11 = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=".$fetch3->location);
                        $lctn_ftch3 = mysqli_fetch_object($query11);
                        echo $lctn_ftch3->lname; 
                        ?>
                    </td>
                    <td class="exprnce3"><?php echo $fetch3->experience; ?></td>

                    <td class="paygrde3"><?php echo $fetch3->no_of_pos; ?></td>

                    <td class="paygrde3"><?php echo 'n/a'; ?></td>

                    <td>
                        <?php 
                          $stage_no = $fetch3->stage_no;
                          $stat = $fetch3->cancel_aprval_status;
                          $url = 'hr/recruiter_assignment.php';
                          $menuid = getMenuById($con, $url);
                          $table_name = "mnpwr_recruiter_cancel_history";
                          $fieldname = "manpwr_req_assn_id";
                          $refid = $fetch3->manpwr_req_id;
                          $refcolmn = "approval_status";
                          $getfield = "stage_remark";
                          
                          if ($stat == '0') {
                              $status = 'Raised';
                          } else {
                              $status = getstatus($con, $table_name, $fieldname, $refid, $getfield, $refcolmn);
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
                            $empid = $fetch3->cancel_by;
                            $url =  'hr/recruiter_assignment.php';
                            $menuid = getMenuById($con, $url);
                            $deptid = getdeptid($con, $empid);
                            $stage_no = $fetch3->stage_no;
                            $stat = $fetch3->cancel_aprval_status;
                            
                            if ($stat == 0 || $stat == 2) {
                                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                            } else {
                                $data = statuswithother($con, 'manpower_recruiter_assignment','manpwr_req_id', $fetch3->manpwr_req_id, $stat ,'cancel_by');
                            }
            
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
                    <td>
                        <?php 
                        $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch3->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch3->recruiter_id')");
                            $empdtlsm = mysqli_fetch_object($rec); 
                            echo $empdtlsm->name;
                        ?>   
                        </td>
                    <td class="oprtn3 text-center">
                        <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_manage_cancel_assignment.php?id=<?php echo $fetch3->manpwr_req_id; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                    </td>
                </tr>
                <?php
                    $k++;  
                }
                } ?>
            </tbody>
    </table>
</div>
                  