<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

?>
<title>Manage Rent Details : Suryam Group</title>
<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{

    $id = $_GET['id'];
    $up_ftch = mysqli_query($con, "SELECT x.*, y.`companynm`, y.`workph`, y.`mobileno`, y.`cusmail`, y.`biladd`, y.`bilcity`, y.`bilzip`, z.`organisation`, a.`pname`, b.`spname`, c.`fullname` FROM `rent_entry_details` x LEFT JOIN `prj_creditor` y ON x.`owner_id` = y.`id` LEFT JOIN `prj_organisation` z ON x.`org_id` = z.`id` LEFT JOIN `prj_project` a ON x.`prj_id` = a.`id` LEFT JOIN `prj_subproject` b ON x.`sp_id` = b.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`id` = '$id'");
    $fetch = mysqli_fetch_object($up_ftch);
}
?>

<div id="page-wrapper">
    <section class="top-sec">
        <!-- <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h4 class="text-center">View Page</h4>
                  <h6 class="fw-bolder m text-center text-danger">* Kindly don't refresh the page while Entering the Details.</h6>
               </div>

              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                 <div class="list_icon text-right mt-1">
                     <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                   </div>
              </div>
           </div> -->
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success fw-bolder p-3 text-center">Rent Details
                    <span class="float-right list_icon mt-1">
                        <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <div class="form-row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Created By: </label>
                            <?php echo $fetch->fullname; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Price">Rent Code: </label>
                            <?php echo $fetch->rent_code; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Req No.: </label>
                            <?php echo $fetch->req_no; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Price">Organisation: </label>
                            <?php echo $fetch->organisation; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Project Name: </label>
                            <?php echo $fetch->pname; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Sub Project: </label>
                            <?php echo $fetch->spname; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Requirement: </label>
                            <?php echo $fetch->requirement; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Purpose: </label>
                            <?php echo $fetch->purpose; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Payment_Mode">Payment Mode: </label>
                            <?php echo $fetch->pay_mode; ?>
                        </div>
                    </div>
                    <?php if ($fetch->requirement == 'Machine') { ?>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">Machine Type: </label>
                                <?php echo $fetch->machine_type; ?>
                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">House Type: </label>
                                <?php echo $fetch->house_type; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">House Position: </label>
                                <?php echo $fetch->house_position; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">Locality: </label>
                                <?php echo $fetch->locality; ?>
                            </div>
                        </div>
                    <?php } ?>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Owner: </label>
                            <?php echo $fetch->companynm; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Owner Contact No.: </label>
                            <?php echo $fetch->workph; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Owner Alt. Contact No.: </label>
                            <?php echo $fetch->mobileno; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Owner Email: </label>
                            <?php echo $fetch->cusmail; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Owner Address: </label>
                            <?php echo $fetch->biladd . "," . $fetch->biladd . "," . $fetch->biladd; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h5 class="fw-bolder border-bottom">Rent Details:</h5>
                    <div class="form-row mt-1">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">Rents Start Date: </label>
                                <?php
                                $rent_start_dt = $fetch->rent_start_dt;
                                $rent_start_datefomat = getdateformat($con); //D-M-Y
                                $rent_strt_dt = date($rent_start_datefomat, strtotime($rent_start_dt));
                                echo $rent_strt_dt;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">Rent End Date: </label>
                                <?php
                                $rent_end_dt = $fetch->rent_end_dt;
                                $rent_end_datefomat = getdateformat($con); //D-M-Y
                                $rent_ends_dt = date($rent_end_datefomat, strtotime($rent_end_dt));
                                echo $rent_ends_dt;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">SD Amount: </label>
                                <?php echo $fetch->sd_amount; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">Shape: </label>
                                <?php echo $fetch->shape; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">Payment Start From Date: </label>
                                <?php
                                $payment_dt = $fetch->pymnt_dt;
                                $rent_payment_datefomat = getdateformat($con); //D-M-Y
                                $pymnt_dt = date($rent_payment_datefomat, strtotime($payment_dt));
                                echo $pymnt_dt;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">Due Date: </label>
                                <?php
                                $due_date = $fetch->due_dt;
                                $rent_due_payment_datefomat = getdateformat($con); //D-M-Y
                                $due_dt = date($rent_due_payment_datefomat, strtotime($due_date));
                                echo $due_dt;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">Place: </label>
                                <?php echo $fetch->rent_place; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">Increment: </label>
                                <?php echo $fetch->increment; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">Rent Agreement No.: </label>
                                <?php echo $fetch->agrmnt_no; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">Agreement Date: </label>
                                <?php
                                $agrmnt_date = $fetch->agrmnt_dt;
                                $agrmnt_datefomat = getdateformat($con); //D-M-Y
                                $agrmnt_dt = date($agrmnt_datefomat, strtotime($agrmnt_date));
                                echo $agrmnt_dt;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group" id="imgDiv">
                                <label for="Product">Agreement Attach: </label>
                                <div class="d-flex flex-wrap">
                                    <?php
                                    $agrmntarr = $fetch->agrmnt_attach;
                                    $expldagrmntarr = explode(",", $agrmntarr);

                                    foreach ($expldagrmntarr as $value) {
                                        $file_extension = strtolower(pathinfo($value, PATHINFO_EXTENSION));
                                        if ($file_extension == 'jpg' || $file_extension == 'jpeg' || $file_extension == 'png' || $file_extension == 'gif') {
                                    ?>
                                            <div class="p-2">
                                                <img src="rent_attachment/<?php echo $value; ?>" class="img-thumbnail"
                                                    width="150" height="100" alt="Agreement Image">
                                            </div>
                                        <?php
                                        } elseif ($file_extension == 'pdf') {
                                        ?>
                                            <div class="p-2">
                                                <a href="rent_attachment/<?php echo $value; ?>" target="_blank">
                                                    <p><?php echo $value ?></p>
                                                </a>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <div class="p-2">
                                                <p>No Attachment Found</p>
                                            </div>
                                    <?php
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">Pan No :</label>
                                <?php echo $fetch->pan_no; ?>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group" id="imgDiv">
                                <label for="Product">Pan Attach </label>

                                <div class="d-flex flex-wrap">
                                    <?php
                                    $panrarr = $fetch->pan_attach;
                                    $expldpanarr = explode(",", $panrarr);

                                    foreach ($expldpanarr as $pan_value) {
                                        $file_extension = strtolower(pathinfo($pan_value, PATHINFO_EXTENSION));
                                        if ($file_extension == 'jpg' || $file_extension == 'jpeg' || $file_extension == 'png' || $file_extension == 'gif') {
                                    ?>
                                            <div class="p-2">
                                                <img src="rent_attachment/<?php echo $pan_value; ?>" class="img-thumbnail"
                                                    width="150" height="100" alt="Pan Image">
                                            </div>
                                        <?php
                                        } elseif ($file_extension == 'pdf') {
                                        ?>
                                            <div class="p-2">
                                                <a href="rent_attachment/<?php echo $pan_value; ?>" target="_blank">
                                                    <p><?php echo $pan_value ?></p>
                                                </a>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <div class="p-2">
                                                <p>No Attachment Found</p>
                                            </div>
                                    <?php
                                        }
                                    }
                                    ?>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Product">Adhar No :</label>
                                <?php echo $fetch->aadhar_no; ?>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group" id="imgDiv">
                                <label for="Product">Adhar Attach</label>
                                <div class="d-flex flex-wrap">
                                    <?php
                                    $adhararr = $fetch->aadhar_attach;
                                    $expldadhararr = explode(",", $adhararr);

                                    foreach ($expldadhararr as $adhar_value) {
                                        $file_extension = strtolower(pathinfo($adhar_value, PATHINFO_EXTENSION));
                                        if ($file_extension == 'jpg' || $file_extension == 'jpeg' || $file_extension == 'png' || $file_extension == 'gif') {
                                    ?>
                                            <div class="p-2">
                                                <img src="rent_attachment/<?php echo $adhar_value; ?>" class="img-thumbnail"
                                                    width="150" height="100" alt="Adhar Image">
                                            </div>
                                        <?php
                                        } elseif ($file_extension == 'pdf') {
                                        ?>
                                            <div class="p-2">
                                                <a href="rent_attachment/<?php echo $adhar_value; ?>" target="_blank">
                                                    <p><?php echo $adhar_value ?></p>
                                                </a>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <div class="p-2">
                                                <p>No Attachment Found</p>
                                            </div>
                                    <?php
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12">
                            <div class="form-group" id="imgDiv">
                                <label for="Product">Other Attach</label>
                                <div class="d-flex flex-wrap">
                                    <?php
                                    $otherarr = $fetch->other_attach;
                                    $expldotherarr = explode(",", $otherarr);

                                    foreach ($expldotherarr as $other_value) {
                                        $file_extension = strtolower(pathinfo($other_value, PATHINFO_EXTENSION));
                                        if ($file_extension == 'jpg' || $file_extension == 'jpeg' || $file_extension == 'png' || $file_extension == 'gif') {
                                    ?>
                                            <div class="p-2">
                                                <img src="rent_attachment/<?php echo $other_value; ?>" class="img-thumbnail"
                                                    width="150" height="100" alt="Agreement Image">
                                            </div>
                                        <?php
                                        } elseif ($file_extension == 'pdf') {
                                        ?>
                                            <div class="p-2">
                                                <a href="rent_attachment/<?php echo $other_value; ?>" target="_blank">
                                                    <p><?php echo $other_value ?></p>
                                                </a>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <div class="p-2">
                                                <p>No Attachment Found</p>
                                            </div>
                                    <?php
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="table-responsive">
                        <h5><b>Terms & Conditions:-</b></h5>
                        <table class="table table-striped table-bordered table-hover">
                            <thead class="bg-dark">
                                <tr id="disp">
                                    <th>Sl. No</th>
                                    <th>Terms & Conditions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql_fetchs = mysqli_query($con, "SELECT * FROM `rent_entry_terms_cndtn` WHERE `unique_id`=" . $fetch->unique_id);
                                $i = 1;
                                while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $fetchs->terms_condtn; ?></td>
                                    </tr>
                                <?php
                                    $i++;
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="table-responsive">
                        <h5><strong>EMI Payment Schedule</strong></h5>
                        <span><strong>Rent Start Date
                                :</strong><?php echo $rent_strt_dt; ?></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span><strong>Rent
                                End Date
                                :</strong><?php echo $rent_ends_dt; ?></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span><strong>Payment
                                Start From :</strong><?php echo $pymnt_dt; ?></span>
                        <?php
                        // Your SQL query
                        $query2 = "SELECT rent_code,rent_emi_code, payment_date,day,month,year, emi_Status, tot_EMI_Value,emi_blnce,paid_Amount FROM rent_emi_details WHERE unique_id = '$fetch->unique_id'";
                        $result2 = mysqli_query($con, $query2);
                        $sl = 1;
                        ?>
                        <table class="table table-striped table-bordered table-hover">
                            <thead class="bg-dark text-white">
                                <tr>
                                    <th>Sl No.</th>
                                    <th>EMI Code</th>
                                    <th>Due Date</th>
                                    <th>Amount</th>
                                    <th>Paid</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (mysqli_num_rows($result2) > 0) {
                                    while ($row = mysqli_fetch_assoc($result2)) {
                                        $statusMap = [
                                            0 => 'Open',
                                            1 => 'Assigned',
                                            2 => 'Partially Requested',
                                            3 => 'Closed (Fully Requested)',
                                            4 => 'Partially Assigned'
                                        ];
                                        $paymentdate = $row['day'] . '-' . $row['month'] . '-' . $row['year'];
                                ?>
                                        <tr>
                                            <td><?php echo $sl++; ?></td>
                                            <!--<td><?php echo htmlspecialchars($row['rent_emi_code']); ?></td>-->
                                            <td>
                                                <?php
                                                $rentEmiCode = trim($row['rent_emi_code'] ?? '');
                                                echo htmlspecialchars(
                                                    $rentEmiCode === ''
                                                        ? $row['rent_code'] . '_' . $paymentdate
                                                        : $rentEmiCode
                                                );
                                                ?>
                                            </td>
                                            <td><?php echo $paymentdate; ?></td>
                                            <td><?php echo number_format($row['tot_EMI_Value'], 2); ?></td>
                                            <td><?php echo number_format($row['paid_Amount'], 2); ?></td>
                                            <td><?php echo number_format($row['emi_blnce'], 2); ?></td>
                                            <td><?php echo $statusMap[$row['emi_Status']] ?? 'Unknown'; ?></td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="5">No EMI records found.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>


                    </div>
                </div>
                <!-- approval section Design -->
                <?php
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $menuurl = 'rent/panel/mng_rent_dtls.php';
                $menuid = getMenuById($con, $menuurl);
                $total_aprv_stage = getTotalapprovalstage($con, $menuid);
                $rentrdocs = mysqli_query($con, "SELECT `stage_no`,`ent_status`,`created_by`,`prj_id`,`sp_id` FROM rent_entry_details WHERE  id = '$id' ");
                $rentdocsdata = mysqli_fetch_object($rentrdocs);
                $stage_no =  $rentdocsdata->stage_no;
                $created_by = $fetch->created_by;
                $apval_status = $rentdocsdata->ent_status;
                $project_id = $rentdocsdata->prj_id;
                $subproj_id = $rentdocsdata->sp_id;
                $request_amount = $fetch->rent_rate;
                $gettable = 'rent_details_approval_history'; // stage_no, 
                $colfield1 = 'parent_id';
                $colfield2 = 'created_by';
                $colfield3 = 'approve_status';
                $refdata1 = $id;
                $dept_id = getdeptid($con, $created_by);
                $historyTblnStageFilnm = 'stage_no';
                $orgid_Value = $fetch->org_id;
                $hisTablGroupidFilnm = '';
                $HistableGroup_Value = '';


                $appfirstid =  checkbutton($con, $menuid, $stage_no, $apval_status, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $colfield2, $colfield3, $created_by, $historyTblnStageFilnm, $orgid_Value, $hisTablGroupidFilnm, $HistableGroup_Value);

                $approver = explode(',', $appfirstid);
                $cntapprvrs = count($approver);
                $appr_code = "";
                if ($apval_status == 1) {
                    $appr_code = "post";
                } else {
                    $appr_code = "during";
                }

                $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

                $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
                ?>
                <!-- Approval Section -->
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                    <div class="panel panel-default">
                        <?php if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4)) { ?>
                            <div class="panel-heading clearfix p-1 bg-dark">
                                <div class="pull-left">

                                    <div class="nav nav-pills">
                                        <?php while ($fetch = mysqli_fetch_array($qry)) {
                                            if ($apval_status != 4 && $fetch['name'] != "Release") {

                                        ?>

                                                <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                    data-toggle="tab" aria-expanded="false"
                                                    style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                            <?php } else if ($fetch['name'] == "Release" && $apval_status == 4) { ?>
                                                <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                    data-toggle="tab" aria-expanded="false"
                                                    style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                        <?php
                                            }
                                        } ?>

                                    </div>
                                </div>
                            </div>
                            <div class="panel-body p-1">
                                <div class="tab-content p-0">
                                    <?php
                                    $qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");
                                    while ($fetch1 = mysqli_fetch_array($qry2)) {

                                    ?>

                                        <div class="tab-pane fade <?php if ($act_rels != '') {
                                                                        echo $act_rels;
                                                                    } else {
                                                                        $act_rels == '';
                                                                    } ?>"
                                            id="tab_<?php echo $fetch1['name']; ?>">
                                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                                id="submit<?php echo $fetch1['name']; ?>Form">
                                                <div class="row">
                                                    <?php if ($fetch1['name'] == "Hold") { ?>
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
                                                    if (isset($fetch['name']) && $fetch['name'] != "Release") {
                                                        $act_rels = "";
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
                                                        <input type="hidden" value="<?php echo $_GET['id']; ?>" name="parent_id"
                                                            id="parent_id">
                                                        <input type="hidden" name="menu_id" value="<?= $menuid; ?>"
                                                            id="menu_id">
                                                        <input type="hidden" name="apval_status" value="<?= $apval_status; ?>"
                                                            id="apval_status">
                                                        <input type="hidden" name="created_by" value="<?= $created_by; ?>"
                                                            id="created_by">
                                                        <input type="hidden" name="stage_no" value="<?= $stage_no; ?>"
                                                            id="stage_no">

                                                        <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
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

                <!-----------------approval Trail: ------------->
                <?php
                $statehistry = mysqli_query($con, "SELECT * FROM `rent_details_approval_history` WHERE `parent_id` = $id  ORDER BY  `id`  ASC");
                if (mysqli_num_rows($statehistry) > 0) {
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
                                                            <thead>
                                                                <tr class="bg-success">
                                                                    <th style="width: 73px;" class="text-center">Sl.NO
                                                                    </th>
                                                                    <th class="text-center">Status</th>
                                                                    <th class="text-center">Message</th>
                                                                    <th class="text-center">Approval Action By</th>
                                                                    <th class="text-center">IP Address</th>
                                                                    <th class="text-center">Trail Date and Time</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $i = 1;
                                                                while ($row = mysqli_fetch_object($statehistry)) {
                                                                    $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                                                                    $employee = mysqli_fetch_object($employeeQuery); ?>
                                                                    <tr>
                                                                        <td class="text-center"><?php echo $i; ?></td>
                                                                        <td class="text-center"><?php echo $row->remark; ?>
                                                                        </td>
                                                                        <td class="text-center"><?php echo $row->message; ?>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <?php echo $employee->fullname; ?></td>
                                                                        <td class="text-center">
                                                                            <?php echo $row->ip_address; ?></td>
                                                                        <td class="text-center">
                                                                            <?php
                                                                            $created_on = $row->created_at;
                                                                            $con_datefomat = getdateformat($con); //D-M-Y
                                                                            $con_dt = date($con_datefomat, strtotime($created_on));
                                                                            $your_array = explode(" ", $created_on);
                                                                            echo $con_dt . " " . $your_array[1];
                                                                            ?>
                                                                        </td>

                                                                        </td>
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

                <?php } ?>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script type="text/javascript">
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
            url: "submit_approve.php",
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
                        title: 'Rent Details ' + tab_name,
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