<?php
require_once('../auth.php'); 
include('../approvalmatrixfunction.php'); ?>

<!-- for managemanpower_approvallist_new.php page -->

        <!-- all filter code start -->
        <?php
            if (isset($_POST['action']) && $_POST['action'] == 'getFltrList') {
            
                $getFromDate1 = $condition = '';
                $getFromDate1 = $_POST['txtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['txtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['searchjob'];
                $getdept = $_POST['searchdept'];
                $getexpctc = $_POST['searchexpctc'];
                $getexperience = $_POST['searchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                  if($getFromDate1){
                    $condition .=" AND x.created_on LIKE '%$getFromDate1%' ";
                  }
                  if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getexpctc){
                    $condition .=" AND x.`expected_ctc` LIKE '%$getexpctc%' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }
                $sql1 = "SELECT x.*, y.dept_name FROM hr_manpower_requisition x, hr_department y WHERE x.dept_id = y.id ".$condition." AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "' ORDER BY x.`id` DESC";
                $query = mysqli_query($con, $sql1);

            }
            
            $i = 1;
            while($fetch = mysqli_fetch_object($query))
            {                                                          
        ?>

            <tr> 
                <td class="slnocol"><?php echo $i; ?></td> 
                <td class="jrno"><?php echo $fetch->jrno; ?></td>
                <td class="jrtitle"><?php echo $fetch->job_title; ?></td>
                <td class="deptcol">
                    <?php 
                    $dept_qry = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch->dept_id);
                    $dept_ftch = mysqli_fetch_object($dept_qry);
                    echo $dept_ftch->dept_name; 
                    ?>
                </td>

                <td class="categry"><?php echo $fetch->indept_prom; ?></td>

                <td class="paygrde"><?php echo $fetch->expected_ctc; ?></td>

                <td class="exprnce"><?php echo $fetch->experience; ?></td>

                <td class="rqstbycol">
                    <?php
                    $emp_qry = mysqli_query($con,"SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch->req_meb_id);
                    $emp_ftch = mysqli_fetch_object($emp_qry);
                    echo $emp_ftch->fullname; 
                    ?>
                </td>

                <td class="stscol">
                    <?php
                        $stage_no = $fetch->aprove_stage;
                        $stat = $fetch->apprv_status;
                        if(($stat == '0') || ($stat == '2')){
                            $url = 'hr/managemanpower_approvallist_new.php';
                            $menuid = getMenuById($con,$url);// provide menu id
                            $dept_id = getdeptid($con,$_SESSION['ERP_SESS_ID']);
                            $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id='',$subproj_id='',$dept_id,$request_amount='',$_SESSION['ERP_SESS_ID']);
                            echo $data;
                        }else {
                           $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                           echo $data;
                        }
                    ?> 
                </td>

                <td class="datecol"> <?php echo $fetch->created_on; ?></td>

                <td class="oprtn text-center">
                    <a href="viewmanp.php?id=<?php echo $fetch->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                    <?php if($fetch->apprv_status == 0 && $fetch->req_meb_id == $_SESSION['ERP_SESS_ID']){
                     echo  "<a href='manpreq.php?id=$fetch->id' style='text-decoration:none;' class='btn btn-success btn-xs'><b>Edit</b></a>" ;
                     }else if($fetch->apprv_status == 3 && $fetch->req_meb_id == $_SESSION['ERP_SESS_ID']){
                     echo  "<a href='manpreq.php?id=$fetch->id' style='text-decoration:none;' class='btn btn-success btn-xs'><b>Recheck</b></a>" ;
                     }?>
                    
                </td>
            </tr> 
            
        <?php $i++; } ?>
        <!-- all filter code end -->


        <!-- approve filter code start -->
        <?php
            if (isset($_POST['action_approve']) && $_POST['action_approve'] == 'getApprvFltrList') {
                $getFromDate1 = $condition = '';
                
                $getFromDate1 = $_POST['apprvtxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['apprvtxtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['apprvsearchjob'];
                $getdept = $_POST['apprvsearchdept'];
                $getexpctc = $_POST['apprvsearchexpctc'];
                $getexperience = $_POST['apprvsearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                  if($getFromDate1){
                    $condition .=" AND x.created_on LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getexpctc){
                    $condition .=" AND x.`expected_ctc` LIKE '%$getexpctc%' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }

                $qry21 = "SELECT x.*, y.dept_name FROM hr_manpower_requisition x, hr_department y WHERE x.dept_id = y.id ".$condition." AND x.`apprv_status`='1' AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "' ORDER BY x.`id` DESC";
                 
                $query3 = mysqli_query($con, $qry21);

            }
                                                                    
            $k = 1;
            while($fetch3 = mysqli_fetch_object($query3))
            {                                                          
        ?>
            <tr> 
                <td class="slnocol3"><?php echo $k; ?></td> 
                <td class="jrno3"><?php echo $fetch3->jrno; ?></td>
                <td class="jrtitle3"><?php echo $fetch3->job_title; ?></td>
                <td class="deptcol3">
                    <?php
                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch3->dept_id);
                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                    echo $dept_ftch3->dept_name; 
                    ?>
                </td>

                <td class="categry3"><?php echo $fetch3->indept_prom; ?></td>

                <td class="paygrde3"><?php echo $fetch3->expected_ctc; ?></td>

                <td class="exprnce3"><?php echo $fetch3->experience; ?></td>

                <td class="rqstbycol3">
                    <?php
                    $emp_qry3 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch3->req_meb_id);
                    $emp_ftch3 = mysqli_fetch_object($emp_qry3);
                    echo $emp_ftch3->fullname; 
                    ?>
                </td>

                <td class="stscol3">
                    <?php 
                        $stage_no = $fetch3->aprove_stage;
                        $stat = $fetch3->apprv_status;
                        $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch3->id, $stat ,'message_by');
                        echo $data;
                    ?>  
                </td>

                <td class="datecol3"> <?php echo $fetch3->created_on; ?></td>

                <td class="oprtn3 text-center">
                    <a href="viewmanp.php?id=<?php echo $fetch3->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                </td>
            </tr> 
        <?php $k++; } ?>
        <!-- approve filter code end -->


        <!-- cancel filter code start -->
        <?php
            if (isset($_POST['action_cancel']) && $_POST['action_cancel'] == 'getCancelFltrList') {
                $getFromDate1 = $condition = '';
                
                $getFromDate1 = $_POST['canceltxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['canceltxtfrmdate1']))) : '');
                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['cancelsearchjob'];
                $getdept = $_POST['cancelsearchdept'];
                $getexpctc = $_POST['cancelsearchexpctc'];
                $getexperience = $_POST['cancelsearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];
                 
                  if($getFromDate1){
                    $condition .=" AND x.created_on LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getexpctc){
                    $condition .=" AND x.`expected_ctc` LIKE '%$getexpctc%' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }
                $sql4 = "SELECT x.*, y.dept_name FROM hr_manpower_requisition x, hr_department y WHERE x.dept_id = y.id ".$condition." AND x.`apprv_status`='6' AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "' ORDER BY x.`id` DESC";
                
                $query4 = mysqli_query($con, $sql4);

            }
                                                                    
            $k = 1;
            while($fetch4 = mysqli_fetch_object($query4))
            {                                                          
        ?>
            <tr> 
                <td class="slnocol3"><?php echo $k; ?></td> 
                <td class="jrno3"><?php echo $fetch4->jrno; ?></td>
                <td class="jrtitle3"><?php echo $fetch4->job_title; ?></td>
                <td class="deptcol3">
                    <?php
                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch4->dept_id);
                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                    echo $dept_ftch3->dept_name; 
                    ?>
                </td>

                <td class="categry3"><?php echo $fetch4->indept_prom; ?></td>

                <td class="paygrde3"><?php echo $fetch4->expected_ctc; ?></td>

                <td class="exprnce3"><?php echo $fetch4->experience; ?></td>

                <td class="rqstbycol3">
                    <?php
                    $emp_qry3 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch4->req_meb_id);
                    $emp_ftch3 = mysqli_fetch_object($emp_qry3);
                    echo $emp_ftch3->fullname; 
                    ?>
                </td>

                <td class="stscol3">
                    <?php 
                        $stage_no = $fetch4->aprove_stage;
                        $stat = $fetch4->apprv_status;
                        $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch4->id, $stat ,'message_by');
                        echo $data;
                    ?>  
                </td>

                <td class="datecol3"> <?php echo $fetch4->created_on; ?></td>

                <td class="oprtn3 text-center">
                    <a href="viewmanp.php?id=<?php echo $fetch4->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                </td>
            </tr> 
        <?php $k++; } ?>
        <!-- cancel filter code end -->

        <!-- recheck filter code start -->
        <?php
            if (isset($_POST['action_recheck']) && $_POST['action_recheck'] == 'getRecheckFltrList') {
                $getFromDate1 = $condition = '';
                
                $getFromDate1 = $_POST['rechecktxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['rechecktxtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['rechecksearchjob'];
                $getdept = $_POST['rechecksearchdept'];
                $getexpctc = $_POST['rechecksearchexpctc'];
                $getexperience = $_POST['rechecksearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                if($getFromDate1){
                    $condition .=" AND x.created_on LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getexpctc){
                    $condition .=" AND x.`expected_ctc` LIKE '%$getexpctc%' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }

                $sql4 = "SELECT x.*, y.dept_name FROM hr_manpower_requisition x, hr_department y WHERE x.dept_id = y.id ".$condition." AND x.`apprv_status`='3' AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "' ORDER BY x.`id` DESC";

                $query5 = mysqli_query($con, $sql5);

            }
                                                                    
            $k = 1;
            while($fetch5 = mysqli_fetch_object($query5))
            {                                                          
        ?>
            <tr> 
                <td class="slnocol3"><?php echo $k; ?></td> 
                <td class="jrno3"><?php echo $fetch5->jrno; ?></td>
                <td class="jrtitle3"><?php echo $fetch5->job_title; ?></td>
                <td class="deptcol3">
                    <?php
                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch5->dept_id);
                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                    echo $dept_ftch3->dept_name; 
                    ?>
                </td>

                <td class="categry3"><?php echo $fetch5->indept_prom; ?></td>

                <td class="paygrde3"><?php echo $fetch5->expected_ctc; ?></td>

                <td class="exprnce3"><?php echo $fetch5->experience; ?></td>

                <td class="rqstbycol3">
                    <?php
                    $emp_qry3 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch5->req_meb_id);
                    $emp_ftch3 = mysqli_fetch_object($emp_qry3);
                    echo $emp_ftch3->fullname; 
                    ?>
                </td>

                <td class="stscol3">
                    <?php 
                        $stage_no = $fetch5->aprove_stage;
                        $stat = $fetch5->apprv_status;
                        $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch5->id, $stat ,'message_by');
                        echo $data;
                    ?>  
                </td>

                <td class="datecol3"> <?php echo $fetch5->created_on; ?></td>

                <td class="optr5 text-center">
                    <a href="viewmanp.php?id=<?php echo $fetch5->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                </td>
            </tr> 
        <?php $k++; } ?>
        <!-- recheck filter code end -->

        <!-- hold filter code start -->
        <?php
            if (isset($_POST['action_hold']) && $_POST['action_hold'] == 'getHoldFltrList') {
                $getFromDate1 = $condition = '';

                $getFromDate1 = $_POST['holdtxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['holdtxtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['holdsearchjob'];
                $getdept = $_POST['holdsearchdept'];
                $getexpctc = $_POST['holdsearchexpctc'];
                $getexperience = $_POST['holdsearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                 if($getFromDate1){
                    $condition .=" AND x.created_on LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getexpctc){
                    $condition .=" AND x.`expected_ctc` LIKE '%$getexpctc%' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }
                
                $sql6 = "SELECT x.*, y.dept_name FROM hr_manpower_requisition x, hr_department y WHERE x.dept_id = y.id ".$condition." AND x.`apprv_status`='4' AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "' ORDER BY x.`id` DESC";
                $query6 = mysqli_query($con, $sql6);

            }
                                                                    
            $k = 1;
            while($fetch6 = mysqli_fetch_object($query6))
            {                                                          
        ?>
            <tr> 
                <td class="slnocol3"><?php echo $k; ?></td> 
                <td class="jrno3"><?php echo $fetch6->jrno; ?></td>
                <td class="jrtitle3"><?php echo $fetch6->job_title; ?></td>
                <td class="deptcol3">
                    <?php
                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch6->dept_id);
                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                    echo $dept_ftch3->dept_name; 
                    ?>
                </td>

                <td class="categry3"><?php echo $fetch6->indept_prom; ?></td>

                <td class="paygrde3"><?php echo $fetch6->expected_ctc; ?></td>

                <td class="exprnce3"><?php echo $fetch6->experience; ?></td>

                <td class="rqstbycol3">
                    <?php
                    $emp_qry3 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch6->req_meb_id);
                    $emp_ftch3 = mysqli_fetch_object($emp_qry3);
                    echo $emp_ftch3->fullname; 
                    ?>
                </td>

                <td class="stscol3">
                    <?php 
                        $stage_no = $fetch6->aprove_stage;
                        $stat = $fetch6->apprv_status;
                        $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch6->id, $stat ,'message_by');
                        echo $data;
                    ?>  
                </td>

                <td class="datecol3"> <?php echo $fetch6->created_on; ?></td>

                <td class="optr5 text-center">
                    <a href="viewmanp.php?id=<?php echo $fetch6->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                </td>
            </tr> 
        <?php $k++; } ?>
        <!-- hold filter code end -->



<!-- for mngmpwr_all_req.php page -->

        <!-- all filter code start -->
        <?php
            if (isset($_POST['all_action']) && $_POST['all_action'] == 'getFltrList') {
                $getFromDate1 = $condition = '';
                
                $getFromDate1 = $_POST['txtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['txtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['searchjob'];
                $getdept = $_POST['searchdept'];
                $getexpctc = $_POST['searchexpctc'];
                $getexperience = $_POST['searchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                if($getFromDate1){
                    $condition .=" AND x.created_on LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getexpctc){
                    $condition .=" AND x.`expected_ctc` LIKE '%$getexpctc%' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }
                $qry21 = "SELECT x.*, y.dept_name FROM hr_manpower_requisition x, hr_department y WHERE x.dept_id = y.id ".$condition." ORDER BY x.`id` DESC";

                $query = mysqli_query($con, $qry21);

                  print_r($query);

            }
            
            $i = 1;
            while($fetch = mysqli_fetch_object($query))
            {                                                          
        ?>

            <tr> 
                <td class="slnocol"><?php echo $i; ?></td> 
                <td class="jrno"><?php echo $fetch->jrno; ?></td>
                <td class="jrtitle"><?php echo $fetch->job_title; ?></td>
                <td class="deptcol">
                    <?php 
                    $dept_qry = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch->dept_id);
                    $dept_ftch = mysqli_fetch_object($dept_qry);
                    echo $dept_ftch->dept_name; 
                    ?>
                </td>

                <td class="categry"><?php echo $fetch->indept_prom; ?></td>

                <td class="paygrde"><?php echo $fetch->expected_ctc; ?></td>

                <td class="exprnce"><?php echo $fetch->experience; ?></td>

                <td class="rqstbycol">
                    <?php
                    $emp_qry = mysqli_query($con,"SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch->req_meb_id);
                    $emp_ftch = mysqli_fetch_object($emp_qry);
                    echo $emp_ftch->fullname; 
                    ?>
                </td>

                <td class="stscol">
                    <?php
                        $stage_no = $fetch->aprove_stage;
                        $stat = $fetch->apprv_status;
                        if(($stat == '0') || ($stat == '2')){
                            $url = 'hr/managemanpower_approvallist_new.php';
                            $menuid = getMenuById($con,$url);// provide menu id
                            $dept_id = getdeptid($con,$_SESSION['ERP_SESS_ID']);
                            $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id='',$subproj_id='',$dept_id,$request_amount='',$_SESSION['ERP_SESS_ID']);
                            echo $data;
                        }else {
                           $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                           echo $data;
                        }
                    ?> 
                </td>
                <td class="datecol"> <?php echo $fetch->created_on; ?></td>

                <td class="oprtn text-center">
                    <a href="viewmanp.php?id=<?php echo $fetch->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                    <?php if($fetch->apprv_status == 0 && $fetch->req_meb_id == $_SESSION['ERP_SESS_ID']){
                     echo  "<a href='manpreq.php?id=$fetch->id' style='text-decoration:none;' class='btn btn-success btn-xs'><b>Edit</b></a>" ;
                     }else if($fetch->apprv_status == 3 && $fetch->req_meb_id == $_SESSION['ERP_SESS_ID']){
                     echo  "<a href='manpreq.php?id=$fetch->id' style='text-decoration:none;' class='btn btn-success btn-xs'><b>Recheck</b></a>" ;
                     }?>
                    
                </td>
            </tr> 
            
        <?php $i++; } ?>
        <!-- all filter code end -->


        <!-- approve filter code start -->
        <?php
            if (isset($_POST['all_action_approve']) && $_POST['all_action_approve'] == 'getApprvFltrList') {
                $getFromDate1 = $condition = '';
                
                $getFromDate1 = $_POST['apprvtxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['apprvtxtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['apprvsearchjob'];
                $getdept = $_POST['apprvsearchdept'];
                $getexpctc = $_POST['apprvsearchexpctc'];
                $getexperience = $_POST['apprvsearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                if($getFromDate1){
                    $condition .=" AND x.created_on LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getexpctc){
                    $condition .=" AND x.`expected_ctc` LIKE '%$getexpctc%' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }

                $sql1 = "SELECT x.*, y.dept_name FROM hr_manpower_requisition x, hr_department y WHERE x.dept_id = y.id ".$condition." AND x.`apprv_status`='1' ORDER BY x.`id` DESC";
                $query3 = mysqli_query($con, $sql1);

            }
                                                                    
            $k = 1;
            while($fetch3 = mysqli_fetch_object($query3))
            {                                                          
        ?>
            <tr> 
                <td class="slnocol3"><?php echo $k; ?></td> 
                <td class="jrno3"><?php echo $fetch3->jrno; ?></td>
                <td class="jrtitle3"><?php echo $fetch3->job_title; ?></td>
                <td class="deptcol3">
                    <?php
                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch3->dept_id);
                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                    echo $dept_ftch3->dept_name; 
                    ?>
                </td>

                <td class="categry3"><?php echo $fetch3->indept_prom; ?></td>

                <td class="paygrde3"><?php echo $fetch3->expected_ctc; ?></td>

                <td class="exprnce3"><?php echo $fetch3->experience; ?></td>

                <td class="rqstbycol3">
                    <?php
                    $emp_qry3 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch3->req_meb_id);
                    $emp_ftch3 = mysqli_fetch_object($emp_qry3);
                    echo $emp_ftch3->fullname; 
                    ?>
                </td>

                <td class="stscol3">
                    <?php 
                        $stage_no = $fetch3->aprove_stage;
                        $stat = $fetch3->apprv_status;
                        $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch3->id, $stat ,'message_by');
                        echo $data;
                    ?>  
                </td>

                <td class="datecol3"> <?php echo $fetch3->created_on; ?></td>

                <td class="oprtn3 text-center">
                    <a href="viewmanp.php?id=<?php echo $fetch3->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                </td>
            </tr> 
        <?php $k++; } ?>
        <!-- approve filter code end -->


        <!-- cancel filter code start -->
        <?php
            if (isset($_POST['all_action_cancel']) && $_POST['all_action_cancel'] == 'getCancelFltrList') {
                $getFromDate1 = $condition = '';

                $getFromDate1 = $_POST['canceltxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['canceltxtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['cancelsearchjob'];
                $getdept = $_POST['cancelsearchdept'];
                $getexpctc = $_POST['cancelsearchexpctc'];
                $getexperience = $_POST['cancelsearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];
                $qry21 = "";
                 
                if($getFromDate1){
                    $condition .=" AND x.created_on LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getexpctc){
                    $condition .=" AND x.`expected_ctc` LIKE '%$getexpctc%' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }
                
                $sql4 = "SELECT x.*, y.dept_name FROM hr_manpower_requisition x, hr_department y WHERE x.dept_id = y.id ".$condition." AND x.`apprv_status`='6' ORDER BY x.`id` DESC";
                $query4 = mysqli_query($con, $sql4);

            }
                                                                    
            $k = 1;
            while($fetch4 = mysqli_fetch_object($query4))
            {                                                          
        ?>
            <tr> 
                <td class="slnocol3"><?php echo $k; ?></td> 
                <td class="jrno3"><?php echo $fetch4->jrno; ?></td>
                <td class="jrtitle3"><?php echo $fetch4->job_title; ?></td>
                <td class="deptcol3">OR 
                    <?php
                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch4->dept_id);
                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                    echo $dept_ftch3->dept_name; 
                    ?>
                </td>

                <td class="categry3"><?php echo $fetch4->indept_prom; ?></td>

                <td class="paygrde3"><?php echo $fetch4->expected_ctc; ?></td>

                <td class="exprnce3"><?php echo $fetch4->experience; ?></td>

                <td class="rqstbycol3">
                    <?php
                    $emp_qry3 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch4->req_meb_id);
                    $emp_ftch3 = mysqli_fetch_object($emp_qry3);
                    echo $emp_ftch3->fullname; 
                    ?>
                </td>

                <td class="stscol3">
                    <?php 
                        $stage_no = $fetch4->aprove_stage;
                        $stat = $fetch4->apprv_status;
                        $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch4->id, $stat ,'message_by');
                        echo $data;
                    ?>  
                </td>

                <td class="datecol3"> <?php echo $fetch4->created_on; ?></td>

                <td class="oprtn3 text-center">
                    <a href="viewmanp.php?id=<?php echo $fetch4->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                </td>
            </tr> 
        <?php $k++; } ?>
        <!-- cancel filter code end -->

        <!-- recheck filter code start -->
        <?php
            if (isset($_POST['all_action_recheck']) && $_POST['all_action_recheck'] == 'getRecheckFltrList') {
                $getFromDate1 = $condition = '';
                
                $getFromDate1 = $_POST['rechecktxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['rechecktxtfrmdate1']))) : '');
                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['rechecksearchjob'];
                $getdept = $_POST['rechecksearchdept'];
                $getexpctc = $_POST['rechecksearchexpctc'];
                $getexperience = $_POST['rechecksearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];
                 
                if($getFromDate1){
                    $condition .=" AND x.created_on LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getexpctc){
                    $condition .=" AND x.`expected_ctc` LIKE '%$getexpctc%' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }
                
                $sql5 = "SELECT x.*, y.dept_name FROM hr_manpower_requisition x, hr_department y WHERE x.dept_id = y.id ".$condition." AND x.`apprv_status`='3' ORDER BY x.`id` DESC";
                $query5 = mysqli_query($con, $sql5);

            }
                                                                    
            $k = 1;
            while($fetch5 = mysqli_fetch_object($query5))
            {                                                          
        ?>
            <tr> 
                <td class="slnocol3"><?php echo $k; ?></td> 
                <td class="jrno3"><?php echo $fetch5->jrno; ?></td>
                <td class="jrtitle3"><?php echo $fetch5->job_title; ?></td>
                <td class="deptcol3">
                    <?php
                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch5->dept_id);
                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                    echo $dept_ftch3->dept_name; 
                    ?>
                </td>

                <td class="categry3"><?php echo $fetch5->indept_prom; ?></td>

                <td class="paygrde3"><?php echo $fetch5->expected_ctc; ?></td>

                <td class="exprnce3"><?php echo $fetch5->experience; ?></td>

                <td class="rqstbycol3">
                    <?php
                    $emp_qry3 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch5->req_meb_id);
                    $emp_ftch3 = mysqli_fetch_object($emp_qry3);
                    echo $emp_ftch3->fullname; 
                    ?>
                </td>

                <td class="stscol3">
                    <?php 
                        $stage_no = $fetch5->aprove_stage;
                        $stat = $fetch5->apprv_status;
                        $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch5->id, $stat ,'message_by');
                        echo $data;
                    ?>  
                </td>

                <td class="datecol3"> <?php echo $fetch5->created_on; ?></td>

                <td class="optr5 text-center">
                    <a href="viewmanp.php?id=<?php echo $fetch5->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                </td>
            </tr> 
        <?php $k++; } ?>
        <!-- recheck filter code end -->

        <!-- hold filter code start -->
        <?php
            if (isset($_POST['all_action_hold']) && $_POST['all_action_hold'] == 'getHoldFltrList') {
                $getFromDate1 = $condition = '';

                $getFromDate1 = $_POST['holdtxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['holdtxtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['holdsearchjob'];
                $getdept = $_POST['holdsearchdept'];
                $getexpctc = $_POST['holdsearchexpctc'];
                $getexperience = $_POST['holdsearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                if($getFromDate1){
                    $condition .=" AND x.created_on LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getexpctc){
                    $condition .=" AND x.`expected_ctc` LIKE '%$getexpctc%' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }
                
                $sql6 = "SELECT x.*, y.dept_name FROM hr_manpower_requisition x, hr_department y WHERE x.dept_id = y.id ".$condition." AND x.`apprv_status`='4' ORDER BY x.`id` DESC";
                $query6 = mysqli_query($con, $sql6);

            }
                                                                    
            $k = 1;
            while($fetch6 = mysqli_fetch_object($query6))
            {                                                          
        ?>
            <tr> 
                <td class="slnocol3"><?php echo $k; ?></td> 
                <td class="jrno3"><?php echo $fetch6->jrno; ?></td>
                <td class="jrtitle3"><?php echo $fetch6->job_title; ?></td>
                <td class="deptcol3">
                    <?php
                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch6->dept_id);
                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                    echo $dept_ftch3->dept_name; 
                    ?>
                </td>

                <td class="categry3"><?php echo $fetch6->indept_prom; ?></td>

                <td class="paygrde3"><?php echo $fetch6->expected_ctc; ?></td>

                <td class="exprnce3"><?php echo $fetch6->experience; ?></td>

                <td class="rqstbycol3">
                    <?php
                    $emp_qry3 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch6->req_meb_id);
                    $emp_ftch3 = mysqli_fetch_object($emp_qry3);
                    echo $emp_ftch3->fullname; 
                    ?>
                </td>

                <td class="stscol3">
                    <?php 
                        $stage_no = $fetch6->aprove_stage;
                        $stat = $fetch6->apprv_status;
                        $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch6->id, $stat ,'message_by');
                        echo $data;
                    ?>  
                </td>

                <td class="datecol3"> <?php echo $fetch6->created_on; ?></td>

                <td class="optr5 text-center">
                    <a href="viewmanp.php?id=<?php echo $fetch6->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                </td>
            </tr> 
        <?php $k++; } ?>
        <!-- hold filter code end -->



<!-- for mngmpwr_approve_new.php page -->

    <!-- pending filter code start -->
        <?php
            if (isset($_POST['my_action_pending']) && $_POST['my_action_pending'] == 'getPendingFltrList') {
                $getFromDate1 = $condition = '';

                $getFromDate1 = $_POST['pendingtxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['pendingtxtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['pendingsearchjob'];
                $getdept = $_POST['pendingsearchdept'];
                $getexpctc = $_POST['pendingsearchexpctc'];
                $getexperience = $_POST['pendingsearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                if($getFromDate1){
                    $condition .=" AND x.created_on LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getexpctc){
                    $condition .=" AND x.`expected_ctc` LIKE '%$getexpctc%' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }
                
                $sql4 = "SELECT x.*, y.dept_name FROM hr_manpower_requisition x, hr_department y WHERE x.dept_id = y.id ".$condition." AND (x.`apprv_status`='0' OR x.`apprv_status`='2') ORDER BY x.`id` DESC";
                
                $query4 = mysqli_query($con, $sql4);

            }
                                                                    
            $k = 1;
            while($fetch4 = mysqli_fetch_object($query4))
            {                                                          
        ?>
            <tr> 
                <td class="slnocol3"><?php echo $k; ?></td> 
                <td class="jrno3"><?php echo $fetch4->jrno; ?></td>
                <td class="jrtitle3"><?php echo $fetch4->job_title; ?></td>
                <td class="deptcol3"> 
                    <?php
                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch4->dept_id);
                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                    echo $dept_ftch3->dept_name; 
                    ?>
                </td>

                <td class="categry3"><?php echo $fetch4->indept_prom; ?></td>

                <td class="paygrde3"><?php echo $fetch4->expected_ctc; ?></td>

                <td class="exprnce3"><?php echo $fetch4->experience; ?></td>

                <td class="rqstbycol3">
                    <?php
                    $emp_qry3 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch4->req_meb_id);
                    $emp_ftch3 = mysqli_fetch_object($emp_qry3);
                    echo $emp_ftch3->fullname; 
                    ?>
                </td>

                <td class="stscol3">
                    <?php
                        $stage_no = $fetch4->aprove_stage;
                        $stat = $fetch4->apprv_status;
                        if(($stat == '0') || ($stat != '6')){
                        $url = 'hr/managemanpower_approvallist_new.php';
                        $menuid = getMenuById($con,$url);// provide menu id
                        $dept_id = getdeptid($con,$_SESSION['ERP_SESS_ID']);
                        $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id='',$subproj_id='',$dept_id,$request_amount='',$fetch4->req_meb_id);
                        echo $data;
                        }else if($stat == '1'){
                           $data = statuswithother($con,'hr_manpowerreq_message','manpwr_id', $fetch4->id, $stat ,'message_by');
                           echo $data;
                        }

                    ?> 
                </td>

                <td class="datecol3"> <?php echo $fetch4->created_on; ?></td>

                <td class="oprtn3 text-center">
                    <a href="viewmanp.php?id=<?php echo $fetch4->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                </td>
            </tr> 
        <?php $k++; } ?>
    <!-- pending filter code end -->

    <!-- recheck filter code start -->
        <?php
            if (isset($_POST['my_action_recheck']) && $_POST['my_action_recheck'] == 'getRecheckFltrList') {
                $getFromDate1 = $condition = '';

                $getFromDate1 = $_POST['rechecktxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['rechecktxtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['rechecksearchjob'];
                $getdept = $_POST['rechecksearchdept'];
                $getexpctc = $_POST['rechecksearchexpctc'];
                $getexperience = $_POST['rechecksearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];

                if($getFromDate1){
                    $condition .=" AND x.created_on LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getexpctc){
                    $condition .=" AND x.`expected_ctc` LIKE '%$getexpctc%' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }
                
                $sql5 = "SELECT x.*, y.dept_name FROM hr_manpower_requisition x, hr_department y WHERE x.dept_id = y.id ".$condition." AND x.`apprv_status`='3' AND x.`req_meb_id`= '" .$_SESSION['ERP_SESS_ID']. "' ORDER BY x.`id` DESC";
                
                $query5 = mysqli_query($con, $sql5);

            }
                                                                    
            $k = 1;
            while($fetch5 = mysqli_fetch_object($query5))
            {                                                          
        ?>
            <tr> 
                <td class="slnocol3"><?php echo $k; ?></td> 
                <td class="jrno3"><?php echo $fetch5->jrno; ?></td>
                <td class="jrtitle3"><?php echo $fetch5->job_title; ?></td>
                <td class="deptcol3">
                    <?php
                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch5->dept_id);
                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                    echo $dept_ftch3->dept_name; 
                    ?>
                </td>

                <td class="categry3"><?php echo $fetch5->indept_prom; ?></td>

                <td class="paygrde3"><?php echo $fetch5->expected_ctc; ?></td>

                <td class="exprnce3"><?php echo $fetch5->experience; ?></td>

                <td class="rqstbycol3">
                    <?php
                    $emp_qry3 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch5->req_meb_id);
                    $emp_ftch3 = mysqli_fetch_object($emp_qry3);
                    echo $emp_ftch3->fullname; 
                    ?>
                </td>

                <td class="stscol3">
                    <?php 
                        $stage_no = $fetch5->aprove_stage;
                        $stat = $fetch5->apprv_status;
                        $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch5->id, $stat ,'message_by');
                        echo $data;
                    ?>  
                </td>

                <td class="datecol3"> <?php echo $fetch5->created_on; ?></td>

                <td class="optr5 text-center">
                    <a href="viewmanp.php?id=<?php echo $fetch5->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                </td>
            </tr> 
        <?php $k++; } ?>
    <!-- recheck filter code end -->

    <!-- hold filter code start -->
        <?php
            if (isset($_POST['my_action_hold']) && $_POST['my_action_hold'] == 'getHoldFltrList') {
                $getFromDate1 = $condition = '';

                $getFromDate1 = $_POST['holdtxtfrmdate1'];
                $getFromDate1 = ($getFromDate1 ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['holdtxtfrmdate1']))) : '');

                $getToDate2 = $_POST['txttodate2'];
                $getAssignedBy2 = $_POST['selassignby2'];
                $gettitle = $_POST['holdsearchjob'];
                $getdept = $_POST['holdsearchdept'];
                $getexpctc = $_POST['holdsearchexpctc'];
                $getexperience = $_POST['holdsearchexperience'];

                $modFromDate2 = explode("/", $getFromDate2);
                $fromDate2 = $modFromDate2[2]."-".$modFromDate2[1]."-".$modFromDate2[0];

                $modToDate2 = explode("/",$getToDate2);
                $toDate2 = $modToDate2[2]."-".$modToDate2[1]."-".$modToDate2[0];
                 
                if($getFromDate1){
                    $condition .=" AND x.created_on LIKE '%$getFromDate1%' ";
                  }if($gettitle){
                    $condition .=" AND x.`job_title` LIKE '%$gettitle%' ";
                  }if($getdept){
                    $condition .=" AND x.`dept_id`='$getdept' ";
                  }if($getexpctc){
                    $condition .=" AND x.`expected_ctc` LIKE '%$getexpctc%' ";
                  }if($getexperience){
                    $condition .=" AND x.`experience` LIKE '%$getexperience%' ";
                  }

                $sql6 = "SELECT x.*, y.dept_name FROM hr_manpower_requisition x, hr_department y WHERE x.dept_id = y.id ".$condition." AND x.`apprv_status`='4' AND x.`approve_by`= '" .$_SESSION['ERP_SESS_ID']. "'";
                $query6 = mysqli_query($con, $sql6);
            }
                                                                    
            $k = 1;
            while($fetch6 = mysqli_fetch_object($query6))
            {                                                          
        ?>
            <tr> 
                <td class="slnocol3"><?php echo $k; ?></td> 
                <td class="jrno3"><?php echo $fetch6->jrno; ?></td>
                <td class="jrtitle3"><?php echo $fetch6->job_title; ?></td>
                <td class="deptcol3">
                    <?php
                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch6->dept_id);
                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                    echo $dept_ftch3->dept_name; 
                    ?>
                </td>

                <td class="categry3"><?php echo $fetch6->indept_prom; ?></td>

                <td class="paygrde3"><?php echo $fetch6->expected_ctc; ?></td>

                <td class="exprnce3"><?php echo $fetch6->experience; ?></td>

                <td class="rqstbycol3">
                    <?php
                    $emp_qry3 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch6->req_meb_id);
                    $emp_ftch3 = mysqli_fetch_object($emp_qry3);
                    echo $emp_ftch3->fullname; 
                    ?>
                </td>

                <td class="stscol3">
                    <?php 
                        $stage_no = $fetch6->aprove_stage;
                        $stat = $fetch6->apprv_status;
                        $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch6->id, $stat ,'message_by');
                        echo $data;
                    ?>  
                </td>

                <td class="datecol3"> <?php echo $fetch6->created_on; ?></td>

                <td class="optr5 text-center">
                    <a href="viewmanp.php?id=<?php echo $fetch6->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                </td>
            </tr> 
        <?php $k++; } ?>
    <!-- hold filter code end -->