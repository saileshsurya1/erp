<?php 
require_once('../../auth.php');
require_once('../../config.php');
include "securityfunctions.php";
$db = new securityfunctions($con);
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
require_once '../../new_header.php' ?>
<title>View FD : Suryam Group</title>
<?php
    $history="-1";
    
?>

<div id="wrapper">

    <?php   
        $id=$_GET['id'];
        
// sailesh start 25-09-2026
        $sql_fetch = mysqli_query($con,"SELECT `id`,`orgnist`,`accntno`,`bank_ifsc`,`fd_banknm`,`ciforcrn_no`,`fd_no`,`fd_amt`,`remaingfd_amt`,`fd_date`,`fdexpr_date`,`fd_days`,`instcrdfq`,`fb_rateint`,`matr_amt`, `autornw_fd`,`fd_lien`,`fd_attch`, `unique_fd_id` FROM `fin_fddtls` WHERE `id`=".$id);
        
        $fetch = mysqli_fetch_object($sql_fetch);

        $tot_approved_deductions = 0;
        $tot_interest_rcvd = 0;
        $tot_interest_to_bal = 0;
        $calc_qry = mysqli_query($con, "SELECT 
            SUM(requested_principal) as tot_approved, 
            SUM(interest_received) as tot_interest,
            SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
            FROM fin_fd_transactions WHERE parent_fd_id = '$id' AND status = 1");
        if ($calc_row = mysqli_fetch_object($calc_qry)) {
            $tot_approved_deductions = floatval($calc_row->tot_approved);
            $tot_interest_rcvd = floatval($calc_row->tot_interest);
            $tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
        }
        $cur_available = floatval($fetch->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
        if (isset($fetch->remaingfd_amt) && $fetch->remaingfd_amt !== null && $fetch->remaingfd_amt !== '' && $fetch->remaingfd_amt != 0) {
            $cur_available = floatval($fetch->remaingfd_amt);
        }
        $unique_code = !empty($fetch->unique_fd_id) ? $fetch->unique_fd_id : ('FD/' . $fetch->id);
// 25-09-2026 end

        $fd_date = $fetch->fd_date;
        $fd_datefomat = getdateformat($con); //D-M-Y
        $fd_dt = date($fd_datefomat, strtotime($fd_date));

        $fdexp_date = $fetch->fdexpr_date;
        $fdexp_datefomat = getdateformat($con); //D-M-Y
        $fdexpr_date = date($fdexp_datefomat, strtotime($fdexp_date));
        $fd_no = $fetch->fd_no;
    ?>
    <div id="page-wrapper">

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success fw-bolder p-3 text-center">FD Details
                    <span class="float-right list_icon mt-1">
                    <a href="fd_view_pdf.php?id=<?php echo $id; ?>" target="_blank" class="btn btn-danger btn-xs mr-2" style="color:white;"><i class="fa fa-file-pdf"></i> Download PDF</a>
                    <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <!-- /.row -->
        <div class="row">
            <!-- Body Starts Here -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h5 class="fw-bolder border-bottom">Basic:</h5>
                    <form name="form" method="post" class="forms-sample">
                        <div class="form-row mt-1">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="orgn">Organisation: </label>
                                    <?php $slctor= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnist'");
                                        $fetorg= mysqli_fetch_object($slctor); 
                                        echo $fetorg->organisation;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="orgn">Project: </label>
                                    <?php $slctor= mysqli_query($con, "SELECT `pname` FROM `prj_project` WHERE `id`='$fetch->prj_id'");
                                        $fetorg= mysqli_fetch_object($slctor); 
                                        echo $fetorg->pname;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="orgn">Sub-Project: </label>
                                    <?php $slctor= mysqli_query($con, "SELECT `spname` FROM `prj_subproject` WHERE `id`='$fetch->sprj_id'");
                                        $fetorg= mysqli_fetch_object($slctor); 
                                        echo $fetorg->spname;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">FD Date:</label>
                                    <?php echo $fd_dt; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">FD Exp Date:</label>
                                    <?php echo $fdexpr_date; ?>
                                </div>
                            </div>
                            <!-- sailesh start 25-09-2026 -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="fno">Unique FD ID:</label>
                                    <b class="text-primary"><?php echo htmlspecialchars($unique_code); ?></b>
                                </div>
                            </div>
                            <!-- 25-09-2026 end -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="fno">FD No:</label>
                                    <?php echo $fetch->fd_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Original FD Amount:</label>
                                    ₹<?php echo number_format($fetch->fd_amt, 2); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Available Principal:</label>
                                    <!-- sailesh start 25-09-2026 -->
                                    <b class="text-success">₹<?php echo number_format($cur_available, 2); ?></b>
                                    <!-- 25-09-2026 end -->
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Account No:</label>
                                    <?php echo $fetch->accntno; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Bank Name:</label>
                                    <?php echo $fetch->fd_banknm; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Bank IFSC:</label>
                                    <?php echo $fetch->bank_ifsc; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="cifno">CIF No/ CRN No:</label>
                                    <?php echo $fetch->ciforcrn_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Auto Renew:</label>
                                    <?php echo $fetch->autornw_fd; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Days:</label>
                                    <?php echo $fetch->fd_days; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Annual Rate Of Interest:</label>
                                    <?php echo $fetch->fb_rateint; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="instcdf">Interest Credit Frequency:</label>
                                    <?php echo $fetch->instcrdfq; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="fmta">Maturity Amount:</label>
                                    <?php echo $fetch->matr_amt; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="flrn">Lien:</label>
                                    <?php echo $fetch->fd_lien; ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="atch">Attachment:</label>
                                    <strong>
                                        <?php

                                        $supported_image = array(
                                            'gif',
                                            'jpg',
                                            'jpeg',
                                            'png',
                                            'jfif'
                                        );
                                        
                                        $src_file_name = $fetch->fd_attch;
                                        $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                        if (in_array($ext, $supported_image)) {
                                            echo '<div class="form-group mb-0" id="imgDiv">
                                            <img src="../images/fdattch/' . $fetch->fd_attch . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                        }else {
                                            echo '<div class="form-group mb-0" id="imgDiv">
                                            <img src="../images/logo2.png" class="thumbnail" alt="Image" width="150" height="100" style="margin:0px">
                                            </div>';
                                        }
                                        
  
                                    ?>

                                    </strong>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>


                <?php
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $menuurl = 'finance/security/allfd.php';
                $menuid = getMenuById($con,$menuurl); 
                $total_aprv_stage = getTotalapprovalstage($con,$menuid); 
                $fddocs = mysqli_query($con,"SELECT `stage_no`,`status`,`created_by` FROM fin_fddtls WHERE  id = '$id' ");
                $fddata = mysqli_fetch_object($fddocs);
                $stage_no =  $fddata->stage_no;
                $created_by = $fddata->created_by;
                $apval_status = $fddata->status;
                $gettable = 'fin_fd_enquiry_msgs';
                $colfield1 = 'fd_id';
                $colfield2 = 'created_by';
                $colfield3 = 'check_status'; 
                $refdata1 = $id;
                $stageColumnHistory = 'stage_no';
                $dept_id = getdeptid($con,$created_by);
                $project_id='';
                $subproj_id='';
                $request_amount= $fddata->fd_amt;
                $appfirstid = checkbutton($con,$menuid,$stage_no,$apval_status,$project_id,$subproj_id,$dept_id,$request_amount,$gettable,$colfield1,$refdata1,$colfield2,$colfield3,$created_by,$stageColumnHistory,$fetch->orgnist);
                
                $approver=explode(',', $appfirstid);
                //print_r($approver);
                $cntapprvrs = count($approver);
                $appr_code = "";
                if ($apval_status == 1) {
                    $appr_code = "post";
                }else{
                    $appr_code = "during";
                }

                $qry = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name");

                $tab_query = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
                ?>
            
                <!-- Approval Section -->
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                    <div class="panel panel-default">
                        <?php if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4 )) { ?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">

                                <div class="nav nav-pills">
                                    <?php  while ($fetch = mysqli_fetch_array($qry)) { 
                                        if( $apval_status != 4 && $fetch['name']!="Release"){
                                            
                                    ?>

                                    <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                        data-toggle="tab" aria-expanded="false"
                                        style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php }else if($fetch['name']=="Release" && $apval_status == 4){ ?>
                                    <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                        data-toggle="tab" aria-expanded="false"
                                        style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php
                                 }}?>

                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-1">
                            <div class="tab-content p-0">
                                <?php
                                $qry2 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name");
                                while ($fetch1 = mysqli_fetch_array($qry2)) { 
                                    
                                ?>

                                <div class="tab-pane fade <?php if($act_rels != '') {echo $act_rels;}else{$act_rels == '';}?>"
                                    id="tab_<?php echo $fetch1['name']; ?>">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                        id="submit<?php echo $fetch1['name']; ?>Form">
                                        <div class="row">
                                            <?php if ($fetch1['name'] == "Hold" ) { ?>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                <div class="form-group">
                                                    <label>Hold Days</label>
                                                    <input type="number" class="form-control" name="hold_days"
                                                        id="hold_days">
                                                    <div class="error-message" id="hold_days_error"
                                                        style="color: red; display: none;">Please enter a valid number
                                                        of days.</div>
                                                </div>
                                            </div>
                                            <?php } 
                                            if($fetch['name'] != "Release"){
                                            
                                            $act_rels="";   
                                            } ?>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                                Reason</h5>
                                                        </label>

                                                        <textarea class="form-control"
                                                            name="<?php echo $fetch1['name']; ?>"
                                                            id="<?php echo $fetch1['name']; ?>" rows="3"
                                                            style="resize: none;" required=""
                                                            placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                        <div class="error-message"
                                                            id="<?php echo $fetch1['name']; ?>_error"
                                                            style="color: red; display: none;">Please enter a message.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id"
                                                    id="parent_id">
                                                <input type="hidden" name="menu_id" value="<?= $menuid; ?>"
                                                    id="menu_id">
                                                <input type="hidden" name="apval_status" value="<?= $apval_status; ?>"
                                                    id="apval_status">
                                                <input type="hidden" name="created_by" value="<?= $created_by; ?>"
                                                    id="created_by">
                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>"
                                                    id="stage_no">

                                                <?php while ($fetch_button = mysqli_fetch_array($tab_query)){
                                                        $button_active = $fetch_button['name'];
                                                    } ?>
                                                <input type="hidden" name="dynamic_button"
                                                    value="<?= $button_active; ?>" id="dynamic_button">
                                                <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                    id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                    class="btn btn-success mr-2 mt-4"
                                                    onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
                                                </button>
                                                
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <?php }
                                    ?>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <!-- Approval Trail -->

                
                <?php
                    
                $get_fd_no = explode(" ", $fd_no);
                $Fd_Value = end($get_fd_no);
                
                $fdResult = mysqli_query($con, "SELECT `id`, `fd_no` FROM `fin_fddtls` WHERE `fd_no` = '$Fd_Value' ORDER BY `id` DESC");
                
                if (mysqli_num_rows($fdResult) > 0) {
                
                    while ($fdRow = mysqli_fetch_object($fdResult)) {
                        $id = $fdRow->id;
                ?>
                
                
                <?php
                        
                    $fdhistry = mysqli_query($con, "SELECT h.*, e.fullname FROM fin_fd_enquiry_msgs h LEFT JOIN mstr_emp e ON e.id = h.created_by WHERE h.fd_id = $id ORDER BY h.id DESC");
            
                    if (mysqli_num_rows($fdhistry) > 0) {
                ?>
                
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0">Approval Trail:</h5>
                        </div>
                        <div class="panel-body">
                            <div class="panel-group" id="accordion">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                                                class="text-decoration-none"> <i
                                                    class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details
                                                :</a>
                                        </h4>
                                    </div>
                                    <div id="collapseOne" class="panel-collapse collapse in">
                                        <div class="panel-body">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-bordered table-hover">
                                                        <thead class="bg-success">
                                                            <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                            <th class="text-center">Status</th>
                                                            <th class="text-center">Action By</th>
                                                            <th class="text-center">Message</th>
                                                            <th class="text-center">Trail Date</th>
                                                            <th class="text-center">IP Address</th>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $i = 1; 
                                                            while ($row = mysqli_fetch_object($fdhistry)) {
                                                                $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                                                                $employee = mysqli_fetch_object($employeeQuery);
                                                        ?>
                                                            <tr>
                                                                <td class="text-center"><?php echo $i; ?></td>
                                                                <td class="text-center"><?php echo $row->remark; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo $employee->fullname; ?></td>
                                                                <td class="text-center"><?php echo $row->message; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php         
                                                                        $created_on = $row->created_on;
                                                                        $con_datefomat = getdateformat($con); //D-M-Y
                                                                        $con_dt = date($con_datefomat, strtotime($created_on));
                                                                        $your_array = explode(" ", $created_on);
                                                                    ?>
                                                                    <?php echo $con_dt." ".$your_array[1]; ?></td>
                                                                <td class="text-center">
                                                                <?php echo $row->ip_address; ?></td>
                                                            </tr>
                                                            <?php
                                                            $i++;
                                                        }
                                                        ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php
                        } // history check
                    } // fd loop
                } // fd check
                ?>

                <!-- Cancellation / Encashment Trail Section (Requirement 1.4) -->
                <?php
                $child_trx_qry = mysqli_query($con, "SELECT t.*, m.fullname as raised_by_name FROM fin_fd_transactions t LEFT JOIN mstr_emp m ON m.id = t.created_by WHERE t.parent_fd_id = '$id' ORDER BY t.id DESC");
                $has_child_trx = (mysqli_num_rows($child_trx_qry) > 0);

                // Calculate totals
                $tot_approved_deductions = 0;
                $tot_interest_rcvd = 0;
                $tot_interest_to_bal = 0;
                $calc_qry = mysqli_query($con, "SELECT 
                    SUM(requested_principal) as tot_approved, 
                    SUM(interest_received) as tot_interest,
                    SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
                    FROM fin_fd_transactions WHERE parent_fd_id = '$id' AND status = 1");
                if ($calc_row = mysqli_fetch_object($calc_qry)) {
                    $tot_approved_deductions = floatval($calc_row->tot_approved);
                    $tot_interest_rcvd = floatval($calc_row->tot_interest);
                    $tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
                }
                // sailesh start 25-09-2026
                $cur_available = floatval($fetch->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
                if (isset($fetch->remaingfd_amt) && $fetch->remaingfd_amt !== null && $fetch->remaingfd_amt !== '' && $fetch->remaingfd_amt != 0) {
                    $cur_available = floatval($fetch->remaingfd_amt);
                }
                // 25-09-2026 end
                ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
                    <div class="panel panel-info">
                        <div class="panel-heading bg-primary text-white clearfix" style="background:#17a2b8; color:#fff;">
                            <h5 class="fw-bolder m-0 pull-left"><i class="fa fa-history"></i> Cancellation & Encashment Trail (Parent FD: <?php echo htmlspecialchars($fetch->fd_no); ?>)</h5>
                        </div>
                        <div class="panel-body">
                            <!-- Calculation Summary Cards -->
                            <div class="row mb-3">
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <div class="well well-sm text-center mb-1">
                                        <small class="text-muted">Original FD Principal</small>
                                        <h4 class="m-0 text-primary">₹<?php echo number_format($fetch->fd_amt, 2); ?></h4>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <div class="well well-sm text-center mb-1">
                                        <small class="text-muted">Approved Deductions</small>
                                        <h4 class="m-0 text-danger">₹<?php echo number_format($tot_approved_deductions, 2); ?></h4>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <div class="well well-sm text-center mb-1">
                                        <small class="text-muted">Current Available Principal</small>
                                        <h4 class="m-0 text-success">₹<?php echo number_format($cur_available, 2); ?></h4>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <div class="well well-sm text-center mb-1">
                                        <small class="text-muted">Total Interest Received</small>
                                        <h4 class="m-0 text-info">₹<?php echo number_format($tot_interest_rcvd, 2); ?></h4>
                                    </div>
                                </div>
                            </div>

                            <!-- Table of Transactions -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="bg-dark text-white">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th class="text-center">Trx Code</th>
                                            <th class="text-center">Type</th>
                                            <th class="text-center">Requested Principal</th>
                                            <th class="text-center">Interest Received</th>
                                            <th class="text-center">Interest Adjustment</th>
                                            <!-- sailesh start 25-09-2026 -->
                                            <th class="text-center">Other Charges</th>
                                            <!-- 25-09-2026 end -->
                                            <th class="text-center">Total Settlement</th>
                                            <th class="text-center">Payment Ref</th>
                                            <th class="text-center">Reason</th>
                                            <th class="text-center">Raised By / Date</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php if ($has_child_trx) {
                                        $trx_i = 1;
                                        while ($trx = mysqli_fetch_object($child_trx_qry)) {
                                            $badge = 'label-warning';
                                            $st_name = 'Pending';
                                            if ($trx->status == 1) { $badge = 'label-success'; $st_name = 'Approved'; }
                                            else if ($trx->status == 6) { $badge = 'label-danger'; $st_name = 'Rejected'; }
                                            else if ($trx->status == 4) { $badge = 'label-info'; $st_name = 'Hold'; }
                                            else if ($trx->status == 3) { $badge = 'label-primary'; $st_name = 'Recheck'; }
                                            $adj_label = ($trx->interest_adjustment == 'cancellation_amount') ? 'Against Cancellation Amt' : 'Against Balance Amt';
                                    ?>
                                        <tr>
                                            <td class="text-center"><?php echo $trx_i++; ?></td>
                                            <td class="text-center"><b><?php echo htmlspecialchars($trx->trans_code ?? ('TRX-' . $trx->id)); ?></b></td>
                                            <td class="text-center"><span class="label <?php echo ($trx->trans_type == 'Cancellation') ? 'label-danger' : 'label-warning'; ?>"><?php echo $trx->trans_type; ?> (<?php echo ($trx->is_partial == 1) ? 'Partial' : 'Full'; ?>)</span></td>
                                            <td class="text-center">₹<?php echo number_format($trx->requested_principal, 2); ?></td>
                                            <td class="text-center">₹<?php echo number_format($trx->interest_received, 2); ?></td>
                                            <td class="text-center"><?php echo $adj_label; ?></td>
                                            <!-- sailesh start 25-09-2026 -->
                                            <td class="text-center"><?php 
                                                $ochg_name = '-';
                                                if (!empty($trx->other_charges)) {
                                                    $ochg_res = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE id = '".intval($trx->other_charges)."'");
                                                    if ($ochg_row = mysqli_fetch_object($ochg_res)) {
                                                        $ochg_name = $ochg_row->subtypenm;
                                                    }
                                                }
                                                echo htmlspecialchars($ochg_name);
                                            ?></td>
                                            <!-- 25-09-2026 end -->
                                            <td class="text-center font-weight-bold">₹<?php echo number_format($trx->total_settlement_amt, 2); ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($trx->payment_reference ?? 'N/A'); ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($trx->reason); ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($trx->raised_by_name ?? 'User'); ?><br><small><?php echo date('d-m-Y H:i', strtotime($trx->created_on)); ?></small></td>
                                            <td class="text-center"><span class="label <?php echo $badge; ?>"><?php echo $st_name; ?></span></td>
                                            <td class="text-center">
                                                <a href="fixed_deposit/fd_partial/view_fd_transaction.php?id=<?php echo $trx->id; ?>" class="btn btn-xs btn-primary"><i class="fa fa-eye"></i> View</a>
                                                <?php if (($trx->status == 0 || $trx->status == 3) && ($trx->created_by == $sessionid || $sessionid == 43 || $sessionid == 802)) { ?>
                                                    <a href="fixed_deposit/fd_partial/edit_fd_transaction.php?id=<?php echo $trx->id; ?>" class="btn btn-xs btn-warning"><i class="fa fa-pencil"></i> Edit</a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                        <!-- Approval Trail Accordion for this Child Transaction -->
                                        <?php
                                        $msg_qry = mysqli_query($con, "SELECT h.*, e.fullname FROM fin_fd_trans_enquiry_msgs h LEFT JOIN mstr_emp e ON e.id = h.created_by WHERE h.trans_id = '$trx->id' ORDER BY h.id ASC");
                                        if (mysqli_num_rows($msg_qry) > 0) {
                                        ?>
                                        <tr>
                                            <td colspan="13" class="p-1 bg-light">
                                                <details class="m-1">
                                                    <summary class="text-primary font-weight-bold" style="cursor:pointer;"><i class="fa fa-caret-right"></i> View Approval / Activity Trail for <?php echo htmlspecialchars($trx->trans_code ?? ('TRX-' . $trx->id)); ?></summary>
                                                    <table class="table table-bordered table-sm mt-2 mb-0 bg-white">
                                                        <thead><tr class="info"><th style="width:50px;">#</th><th>Status / Remark</th><th>Action By</th><th>Message</th><th>Date & Time</th><th>IP Address</th></tr></thead>
                                                        <tbody>
                                                        <?php $m_i = 1; while($msg_row = mysqli_fetch_object($msg_qry)) { ?>
                                                            <tr>
                                                                <td><?php echo $m_i++; ?></td>
                                                                <td><b><?php echo htmlspecialchars($msg_row->remark); ?></b></td>
                                                                <td><?php echo htmlspecialchars($msg_row->fullname ?? 'Approver'); ?></td>
                                                                <td><?php echo htmlspecialchars($msg_row->message); ?></td>
                                                                <td><?php echo date('d-m-Y H:i', strtotime($msg_row->created_on)); ?></td>
                                                                <td><?php echo htmlspecialchars($msg_row->ip_address); ?></td>
                                                            </tr>
                                                        <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </details>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    <?php } } else { ?>
                                        <tr><td colspan="13" class="text-center text-muted p-3">No partial cancellation or encashment requests have been raised against this FD.</td></tr>
                                    <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- //Body Ends Here -->
            </div>
            <!-- /.row -->
        </div>

    </div>

    <!-- /#page-wrapper -->
    <?php require_once('../../new_footer.php'); ?>

    <script>
    $(document).ready(function() {
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });

    });

    function tab_submit(tab_name) {
        var msg = $('#' + tab_name).val();
        var errorDiv = $('#' + tab_name + '_error');
        var rejform = $('#submit' + tab_name + 'Form');
        
        if (tab_name == "Hold") { 
        var holdDays = $('#hold_days').val();

        if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <=
            0) {
            $('#hold_days').css("border", "2px solid #ec1313");
            $('#hold_days').focus();
            $('#hold_days_error').text(
                "Please enter a valid number of days.").show();
            return false;
        }
        } 

        if (msg == '') {
            $('#' + tab_name).css("border",
                "2px solid #ec1313");
            $('#' + tab_name).focus();
            errorDiv.text("Please enter a message.").show();
            return false;
        }

        $.ajax({
            url: "submit_fd_dtls.php",
            data: rejform.serialize() +
                "&action=" + tab_name,
            type: 'POST',
            beforeSend: function() {
            $('#loading').html(
                '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                if (data == 1) {
                    swal({
                        title: 'FD ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        window.history.back();
                    });
                }
            }
        });


    }

    </script>