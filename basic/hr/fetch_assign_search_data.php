<?php
require_once('../auth.php'); 
include('../approvalmatrixfunction.php'); ?>


<!-- for recruiter_assignment.php page -->

    <!-- assign filter code start -->
        <?php
            if (isset($_POST['action_assign']) && $_POST['action_assign'] == 'getassignFltrList') {
                $getFromDate1 = $condition = '';
                $getFromDate1 = $_POST['assigntxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['assigntxtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $gettitle = $_POST['assignsearchjob'];
                $getdept = $_POST['assignsearchdept'];
                $getlctn = $_POST['assignsearchlocation'];
                $getexperience = $_POST['assignsearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                if($getFromDate1){
                    $condition .=" AND x.`created_on` LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getlctn){
                    $condition .=" AND x.`location`='$getlctn' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }
                
                $query3 = mysqli_query($con, "SELECT x.* FROM `hr_manpower_requisition` x WHERE NOT EXISTS (SELECT y.`manpwr_req_id` FROM `manpower_recruiter_assignment` y WHERE x.`id` = y.`manpwr_req_id`) ".$condition." AND x.`apprv_status`='1'");
                
                $k = 1;
                if (mysqli_num_rows($query3) > 0) {
                    while($fetch3 = mysqli_fetch_object($query3)) {
        ?>
                        <tr> 
                            <td class=""><?php echo $k; ?></td> 
                            <td class=""><?php echo $fetch3->jrno; ?></td>
                            <td class=""> <?php $new_date_created_on = date('d-m-y g:i A', strtotime($fetch3->created_on)); echo $new_date_created_on ?></td>
                            <td class=""><?php echo $fetch3->job_title; ?></td>
                            <td class="">
                                <?php
                                $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch3->dept_id);
                                $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                                echo $dept_ftch3->dept_name; 
                                ?>
                            </td>

                            <td class="">
                                <?php
                                $query11 = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=".$fetch3->location);
                                $lctn_ftch3 = mysqli_fetch_object($query11);
                                echo $lctn_ftch3->lname; 
                                ?>
                            </td>
                            <td class=""><?php echo $fetch3->experience; ?></td>

                            <td class=""><?php echo $fetch3->no_of_pos; ?></td>

                            <td class="text-center">
                                <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_recruiter_assignment.php?id=<?php echo $fetch3->id; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Assign</b></a>
                            </td>
                        </tr>
                    <?php 
                    $k++; 
                    }
                }else{
                    echo '<tr> <td colspan="12" style="text-align: center;font-weight:bold;">No data available in the table</td> </tr>';
                }
            }
        ?>
                
    <!-- assign filter code end -->   



<!-- for manage_cancel_assignment.php page -->

    <!-- cancel pending filter code start -->
        <?php
            if (isset($_POST['cancel_pending']) && $_POST['cancel_pending'] == 'getCancelPendingFltrList') {
                $pendingcancelgetFromDate1 = $cancelcondition = '';
                $pendingcancelgetFromDate1 = $_POST['cancelpendingtxtfrmdate1'];
                $pendingcancelgetFromDate1 = ($pendingcancelgetFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['cancelpendingtxtfrmdate1']))) : '');
                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $pendingcancelgettitle = $_POST['cancelpendingsearchjob'];
                $pendingcancelgetdept = $_POST['cancelpendingsearchdept'];
                $pendingcancelgetlctn = $_POST['cancelpendingsearchlocation'];
                $pendingcancelgetexperience = $_POST['cancelpendingsearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                  if($pendingcancelgetFromDate1){
                    $cancelcondition .=" AND z.created_on LIKE '%$pendingcancelgetFromDate1%' ";
                  }if($pendingcancelgettitle){
                    $cancelcondition .=" AND x.`job_title` LIKE '%$pendingcancelgettitle%' ";
                  }if($pendingcancelgetdept){
                    $cancelcondition .=" AND x.`dept_id`='$pendingcancelgetdept' ";
                  }if($pendingcancelgetlctn){
                    $cancelcondition .=" AND x.`location`='$pendingcancelgetlctn' ";
                  }if($pendingcancelgetexperience){
                    $cancelcondition .=" AND x.`experience` LIKE '%$pendingcancelgetexperience%' ";
                  }
                $sql = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x,`manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` ".$cancelcondition." AND (z.`cancel_aprval_status`='0' OR z.`cancel_aprval_status`='2')");

            
                                                                   
            $k = 1;
            if (mysqli_num_rows($sql) > 0) 
            {

                while($fetch4 = mysqli_fetch_object($sql))
                {
                    $emp_id = $_SESSION['ERP_SESS_ID'];
                    $stage_no = $fetch4->stage_no;
                    $stat = $fetch4->cancel_aprval_status;
                    $url = 'hr/managemanpower_approvallist_new.php';
                    $menuid = getMenuById($con,$url);// provide menu id
                    $dept_id = getdeptid($con,$fetch4->req_meb_id);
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

                    $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$fetch4->req_meb_id);
                    $appr_arr=explode(",",$approvar);
                    if(in_array($emp_id,$appr_arr)){ 
        ?>
            <tr> 
                <td class="slnocol3"><?php echo $k; ?></td> 
                <td class="jrno3"><?php echo $fetch4->jrno; ?></td>
                <td class="datecol3"> 
                    <?php 
                    $new_date_created_on = date('d-m-y g:i A', strtotime($fetch4->created_on)); echo $new_date_created_on; 
                    ?>  
                </td>
                <td class="jrtitle3"><?php echo $fetch4->job_title; ?></td>
                <td class="deptcol3">
                    <?php
                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch4->dept_id);
                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                    echo $dept_ftch3->dept_name; 
                    ?>
                </td>

                <td class="paygrde3">
                    <?php
                    $query11 = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=".$fetch4->location);
                    $lctn_ftch3 = mysqli_fetch_object($query11);
                    echo $lctn_ftch3->lname; 
                    ?>
                </td>
                <td class="exprnce3"><?php echo $fetch4->experience; ?></td>

                <td class="paygrde3"><?php echo $fetch4->no_of_pos; ?></td>

                <td class="paygrde3"><?php echo 'n/a'; ?></td>

                <td class="paygrde3" style="color:green;font-weight:bold;"><?php echo "IN PROGRESS"; ?></td>
                <td>
                    <?php 
                    $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch4->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch4->recruiter_id')");
                        $empdtlsm = mysqli_fetch_object($rec); 
                        echo $empdtlsm->name;
                    ?>   
                </td>
                <td class="oprtn3 text-center">
                    <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_manage_cancel_assignment.php?id=<?php echo $fetch4->manpwr_req_id; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                </td>
            </tr> 
            <?php 
            $k++;} } }else{
                    echo '<tr> <td colspan="12" style="text-align: center;font-weight:bold;">No data available in the table</td> </tr>';
                }
            }?>

    <!-- cancel pending filter code end -->

    <!-- recheck pending filter code start -->
        <?php
            if (isset($_POST['my_action_cancel_recheck']) && $_POST['my_action_cancel_recheck'] == 'getCancelRecheckFltrList') {
                $getFromDate1 = $condition = '';
                $getFromDate1 = $_POST['cancelrechecktxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['cancelrechecktxtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['cancelrechecksearchjob'];
                $getdept = $_POST['cancelrechecksearchdept'];
                $getlctn = $_POST['cancelrechecksearchlocation'];
                $getexperience = $_POST['cancelrechecksearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                if($getFromDate1){
                    $condition .=" AND z.created_on LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getlctn){
                    $condition .=" AND x.`location`='$getlctn' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }

                $sql = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x,`manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` ".$condition." AND z.`cancel_aprval_status`='3'");
                                                    
            $k = 1;
        if (mysqli_num_rows($sql) > 0) {

            while($fetch3 = mysqli_fetch_object($sql))
            { 
        ?>
            <tr> 
                <td class="slnocol3"><?php echo $k; ?></td> 
                <td class="jrno3"><?php echo $fetch3->jrno; ?></td>
                <td class="datecol3"> 
                    <?php 
                    $new_date_created_on = date('d-m-y g:i A', strtotime($fetch3->created_on)); echo $new_date_created_on; 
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

                <td class="paygrde3" style="color:green;font-weight:bold;">
                    <?php echo "IN PROGRESS"; ?>
                </td>
                <td>
                    <?php 
                    $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch3->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch3->recruiter_id')");
                        $empdtlsm = mysqli_fetch_object($rec); 
                        echo $empdtlsm->name;
                    ?>   
                    </td>
                <td class="oprtn3 text-center">
                    <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_manage_cancel_assignment.php?id=<?php echo $fetch3->manpwr_req_id; ?>&tabId=rechecktab' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                </td>
            </tr> 
        <?php $k++; } } else{
                    echo '<tr> <td colspan="12" style="text-align: center;font-weight:bold;">No data available in the table</td> </tr>';
                } }?>
    <!-- recheck pending filter code end -->


    <!-- hold pending filter code start -->
        <?php
            if (isset($_POST['my_action_cancel_hold']) && $_POST['my_action_cancel_hold'] == 'getCancelHoldFltrList') {
                $getFromDate1 = $condition = '';
                $getFromDate1 = $_POST['cancelholdtxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['cancelholdtxtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['cancelholdsearchjob'];
                $getdept = $_POST['cancelholdsearchdept'];
                $getlctn = $_POST['cancelholdsearchlocation'];
                $getexperience = $_POST['cancelholdsearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                  if($getFromDate1){
                    $condition .=" AND z.created_on LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getlctn){
                    $condition .=" AND x.`location`='$getlctn' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }
                $sql = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x,`manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` ".$condition." AND z.`cancel_aprval_status`='4'");
            
                                                                   
            $k = 1;
        if (mysqli_num_rows($sql) > 0) {
            
            while($fetch3 = mysqli_fetch_object($sql))
            { 
        ?>
            <tr> 
                <td class="slnocol3"><?php echo $k; ?></td> 
                <td class="jrno3"><?php echo $fetch3->jrno; ?></td>
                <td class="datecol3"> 
                    <?php 
                    $new_date_created_on = date('d-m-y g:i A', strtotime($fetch3->created_on)); echo $new_date_created_on; 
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

                <td class="paygrde3" style="color:green;font-weight:bold;">
                    <?php echo "IN PROGRESS"; ?>
                </td>
                <td>
                    <?php 
                    $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch3->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch3->recruiter_id')");
                        $empdtlsm = mysqli_fetch_object($rec); 
                        echo $empdtlsm->name;
                    ?>   
                    </td>
                <td class="oprtn3 text-center">
                    <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_manage_cancel_assignment.php?id=<?php echo $fetch3->manpwr_req_id; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                </td>
            </tr> 
        <?php $k++; } } else{
                    echo '<tr> <td colspan="12" style="text-align: center;font-weight:bold;">No data available in the table</td> </tr>';
                } } ?>
    <!-- hold pending filter code end -->


<!-- for manpower_recruiter_management.php page -->

    <!-- live data filter code start -->
    		<?php
            if (isset($_POST['my_action_live']) && $_POST['my_action_live'] == 'getliveFltrList') {

                $getFromDate1 = $condition = '';
                $getFromDate1 = $_POST['livetxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['livetxtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $gettitle = $_POST['livesearchjob'];
                $getdept = $_POST['livesearchdept'];
                $getlctn = $_POST['livesearchlocation'];
                $getexperience = $_POST['livesearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                if($getFromDate1){
                    $condition .=" AND z.`created_on` LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getlctn){
                    $condition .=" AND x.`location`='$getlctn' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }
                
                $query = mysqli_query($con, "SELECT x.*,z.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y,`manpower_recruiter_assignment` z WHERE x.`dept_id` = y.`id` ".$condition." AND x.`id` = z.`manpwr_req_id` AND x.`apprv_status`='1' AND z.`cancel_aprval_status` != '1' GROUP BY z.`manpwr_req_id` ORDER BY x.`id` DESC");
                
                $k = 1;
                if (mysqli_num_rows($query) > 0) {

                    while($fetch3 = mysqli_fetch_object($query)) {
                    ?>
                        <tr> 
                            <td class="slnocol3"><?php echo $k; ?></td> 
                            <td class="jrno3"><?php echo $fetch3->jrno; ?></td>
                            <td class="datecol3"> 
                                <?php 
                                $new_date_created_on = date('d-m-y g:i A', strtotime($fetch3->created_on)); echo $new_date_created_on; 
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

                            <?php    
                                $query = mysqli_query($con,"SELECT cancel_aprval_status FROM `manpower_recruiter_assignment`  WHERE manpwr_req_id=$fetch3->id");
                                $fetch = mysqli_fetch_object($query);
                            ?> 

                            <td class="paygrde3" style="color:#004987;font-weight:bold;">
                                <?php
                                    $stage_no = $fetch3->stage_no;
                                    $stat = $fetch3->cancel_aprval_status;
                                    $created_by = $fetch3->req_meb_id;
                                    $project_id = $subproj_id = $request_amount = '';
                                    if(($stat == '0' && $stage_no == '0')){
                                        $data = 'OPEN';
                                    }
                                    else if(($stat == '0') || ($stat == '2')){
                                        $url = 'hr/managemanpower_approvallist_new.php';
                                        $menuid = getMenuById($con,$url);// provide menu id
                                        $dept_id = getdeptid($con,$created_by);
                                        $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
                                    }else{
                                        $data = statuswithother($con,'manpower_recruiter_assignment','reqst_by', $fetch3->reqst_by, $stat ,'approve_by');
                                    }
                                    echo $data;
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
                                <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_cancel_manpwr_recruiter.php?id=<?php echo $fetch3->jrno; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Cancel</b></a>
                                <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_reassign_manpwr_recruiter.php?id=<?php echo $fetch3->jrno; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>ReAssign</b></a>
                            </td>
                        </tr>
                    <?php 
                    $k++; 
                    }
                }else{
                    echo '<tr> <td colspan="12" style="text-align: center;font-weight:bold;">No data available in the table</td> </tr>';
                }
                }?>
    <!-- live data filter code end -->


	<!-- closed data filter code start -->
    		<?php
            if (isset($_POST['my_action_closed']) && $_POST['my_action_closed'] == 'getclosedFltrList') {

                $getFromDate1 = $condition = '';
                $getFromDate1 = $_POST['closedtxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['closedtxtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $gettitle = $_POST['closedsearchjob'];
                $getdept = $_POST['closedsearchdept'];
                $getlctn = $_POST['closedsearchlocation'];
                $getexperience = $_POST['closedsearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                if($getFromDate1){
                    $condition .=" AND z.`created_on` LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getlctn){
                    $condition .=" AND x.`location`='$getlctn' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }
                
                $query = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x, `manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` ".$condition." AND z.`stage_no`='1' AND z.`cancel_aprval_status` = '1' ORDER BY x.`id` DESC");
                
                $k = 1;
                if (mysqli_num_rows($query) > 0) {

                    while($fetch3 = mysqli_fetch_object($query)) {
                    ?>
                        <tr> 
                            <td class="slnocol3"><?php echo $k; ?></td> 
                            <td class="jrno3"><?php echo $fetch3->jrno; ?></td>
                            <td class="datecol3"> 
                                <?php 
                                $new_date_created_on = date('d-m-y g:i A', strtotime($fetch3->created_on)); echo $new_date_created_on; 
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

                            <td class="paygrde3" style="font-weight:bold;" ><?php echo 'COMPLETED'; ?></td>
                            <td>
                                <?php 
                                $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch3->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch3->recruiter_id')");
                                    $empdtlsm = mysqli_fetch_object($rec); 
                                    echo $empdtlsm->name;
                                ?>   
                            </td>
                            <td class="oprtn4 text-center">
                                <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_cancel_manpwr_recruiter.php?id=<?php echo $fetch3->jrno; ?>&tabId=closedtab' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-info btn-xs"><b>View</b></a>
                            </td>
                        </tr>
                    <?php 
                    $k++; 
                    }
                }else{
                    echo '<tr> <td colspan="12" style="text-align: center;font-weight:bold;">No data available in the table</td> </tr>';
                }
                }?>
    <!-- closed data filter code end -->