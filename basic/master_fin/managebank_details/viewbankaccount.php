<?php 
    require_once('../../auth.php'); 
    require_once('../../config.php'); 
    require_once ('../../new_header.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    $sessionid=$_SESSION['ERP_SESS_ID'];
    $id=$_GET['id'];
?>
<title>View Bank Account Number: Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                <h4 class="alert-success p-3 fw-bolder text-center">Manage Bank Account Number Details
                    <span class="float-right list_icon mt-1">
                        <a href="" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-xl"></i></a>
                    </span> 
                </h4>
                
                <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                    <div class="list_icon text-right mt-1" id="currentstatus">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_bnkaccnum(<?php echo $id;?>);" target="_blank" ><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a onclick="downloadexcel_all(<?php echo $id;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <?php
            $id=$_GET['id'];
            $sql_fetch = mysqli_query($con,"SELECT `id`, `orgname`, `nickname`, `cifno`, `bnkname`, `branch`, `accnum`, `ifsc`, `location`, `chequebook`, `account_doc`, `passbook`, `created_on`, `created_by`, `status`, `updated_at`, `stage_no`, `approved_by`,`remark` FROM `fin_bank` WHERE `id`=".$id);
            $fetch = mysqli_fetch_object($sql_fetch);
        ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom"><h4 class="m-1"><span style="color: #191970">Basic Bank Account Info:-</span></h5>
                <div class="form-row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="orgn">Organisation: </label>
                            <?php echo ($fetch->orgname != '' && ($result = $con->query("SELECT organisation FROM prj_organisation WHERE id = '".$fetch->orgname."'")->fetch_assoc())) ? $result['organisation'] : "Not Available"; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Bank Name:</label>
                            <?php echo ($fetch->nickname != '' && ($result = $con->query("SELECT bankname FROM fin_bankname WHERE id = '".$fetch->nickname."'")->fetch_assoc())) ? $result['bankname'] : "Not Available"; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Alias Name:</label>
                            <?php if($fetch->bnkname!=''){  $bnkname=$fetch->bnkname; }else{  $bnkname="Not Available"; } echo $bnkname; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="fno">Branch Name:</label>
                            <?php if($fetch->branch!=''){  $branch=$fetch->branch; }else{  $branch="Not Available"; } echo $branch; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Account Number:</label>
                            <?php if($fetch->accnum!=''){  $accnum=$fetch->accnum; }else{  $accnum="Not Available"; } echo $accnum; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">IFSC Code:</label>
                            <?php if($fetch->ifsc!=''){  $ifsc=$fetch->ifsc; }else{  $ifsc="Not Available"; } echo $ifsc; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Location:</label>
                            <?php echo ($fetch->location != '' && ($result = $con->query("SELECT lname FROM fin_location WHERE id = '".$fetch->location."'")->fetch_assoc())) ? $result['lname'] : "Not Available"; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Cif Number:</label>
                            <?php if($fetch->cifno!=''){  $cifno=$fetch->cifno; }else{  $cifno="Not Available"; } echo $cifno; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Created On:</label>
                            <?php  $date = new DateTime($fetch->created_on); echo $date->format('d-m-Y H:i:s'); ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Cheque Book:</label>
                           <?php
                                if (!empty($fetch->chequebook)){
                                    $file = $fetch->chequebook;
                                    foreach (explode(',', $file) as $newfile){
                            ?>
                            <a href="<?php echo SITE_URL; ?>/basic/master_fin/bankaccountdetails/<?php echo $newfile; ?>" target="_blank" style="padding: 10px;"><img src="<?php echo SITE_URL; ?>/basic/master_fin/bankaccountdetails/<?php echo $newfile; ?>" height="50" alt="<?php echo $newfile; ?>"></a>
                            <?php           
                                    }
                                }else{
                                    echo "Not Available";
                                }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Account Opening Documents:</label>
                            <?php
                                if (!empty($fetch->account_doc)) {
                                $accfile = $fetch->account_doc;
                                foreach (explode(',', $accfile) as $newaccfile) {
                            ?>
                            <a href="<?php echo SITE_URL; ?>/basic/master_fin/bankaccountdetails/<?php echo $newaccfile; ?>" target="_blank" style="padding: 10px;"><img src="<?php echo SITE_URL; ?>/basic/master_fin/bankaccountdetails/<?= $newaccfile; ?>" height="50" alt="<?= $newaccfile; ?>"> </a>
                            <?php
                                    }
                                } else {
                                    echo 'Not Available';
                                }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="famt">Passbook:</label>
                            <?php
                                if (!empty($fetch->passbook)) {
                                    $passfile = $fetch->passbook;
                                    foreach (explode(',', $passfile) as $newpassfile) {
                            ?>
                            <a href="<?php echo SITE_URL; ?>/basic/master_fin/bankaccountdetails/<?php echo $newpassfile; ?>" target="_blank" style="padding: 10px;"><img src="<?php echo SITE_URL; ?>/basic/master_fin/bankaccountdetails/<?= $newpassfile; ?>" height="50" alt="<?= $newpassfile; ?>"> </a>
                            <?php
                                    }
                                } else {
                                    echo 'Not Available';
                                }
                            ?>    
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Created By :</label>
                            <?php echo ($fetch->created_by != '' && ($result = $con->query("SELECT fullname FROM mstr_emp WHERE id = '".$fetch->created_by."'")->fetch_assoc())) ? $result['fullname'] : "Not Available"; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Remark :</label>
                            <?php if($fetch->remark!=''){  $remark=$fetch->remark; }else{  $remark="Not Available"; } echo $remark; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom"><h4 class="m-1"><span style="color: #191970">More Documents Of Bank Account:-</span></h5><br>
                <div class="form-row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <table class="table table-bordered">
                            <thead>
                                <tr style="color: #900c09;">
                                    <th class="text-center">SL</th>
                                    <th class="text-center">Document Name</th>
                                    <th class="text-center">Attachment</th>
                                </tr>
                            </thead>
                            <?php
                                $sl = 1;
                                //echo "SELECT x.* FROM `fin_bank_moredocs` x, `fin_bank` y WHERE  x.`parent_id`=y.`id` AND x.`parent_id`=$id";
                                $slctenqdoc = mysqli_query($con, "SELECT x.* FROM `fin_bank_moredocs` x, `fin_bank` y WHERE  x.`parent_id`=y.`id` AND x.`parent_id`=".$_GET['id']);
                                $count_emsg = mysqli_num_rows($slctenqdoc);
                                if ($count_emsg > 0) {
                                    while ($fetchedoc = mysqli_fetch_object($slctenqdoc)) {

                            ?>
                            <tbody>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"> <?php echo $fetchedoc->document_name; ?></td>
                                    <td class="text-center">
                                        <a href="<?php echo SITE_URL; ?>/basic/master_fin/bankaccountdetails/<?php echo $fetchedoc->attachment; ?>" target="_blank"
                                        style="padding: 10px;"><img src="b<?php echo SITE_URL; ?>/basic/master_fin/bankaccountdetails/<?= $fetchedoc->attachment; ?>"
                                        height="50" alt="<?= $fetchedoc->attachment; ?>"> </a>
                                    </td>
                                </tr>       
                            </tbody>
                            <?php
                                $sl++;
                                }

                                }
                                else { 
                            ?>
                            <tbody>
                                <tr>
                                    <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>
                                </tr>
                            </tbody>
                            <?php } ?>
                        </table>
                    </div>
                </div>              
            </div>
            <?php
                $menuurl = 'master_fin/managebank_details/mngbankaccount.php';
                $menuid = getMenuById($con,$menuurl); 
                $total_aprv_stage = getTotalapprovalstage($con,$menuid); 
                $bnkdocs = mysqli_query($con,"SELECT id,`stage_no`,`status`,`created_by` FROM fin_bank WHERE  id = '$id' ");
                $bnkdocsdata = mysqli_fetch_object($bnkdocs);
                $stage_no =  $bnkdocsdata->stage_no;
                $created_by = $bnkdocsdata->created_by;
                $apval_status = $bnkdocsdata->status;
                $prjctid= '';     
                $subprjctid = '';   
                $reqstamt =   '';
                $refdata1 = $bnkdocsdata->id; 
                $gettable = 'fin_bank_history_details';    
                $colfield1 = 'parent_id';
                $historytb_apvlid = 'created_by';
                $historytable_apvl_status = 'approve_status'; 
                $dept_id = getdeptid($con,$created_by);                       
                $appfirstid =  checkbutton($con,$menuid,$stage_no,$apval_status,$prjctid,$subprjctid,$dept_id,$reqstamt,$gettable,$colfield1,$refdata1 ,$historytb_apvlid,$historytable_apvl_status,$created_by);
                $approver=explode(',', $appfirstid);
                $cntapprvrs = count($approver);  
                //( $appfirstid);
            ?>
            <!-- Approval Section -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <?php if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4 )) { ?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <?php 
                                    $appr_code = "";
                                    if ($apval_status == 1) {
                                        $appr_code = "post";
                                    }else{
                                        $appr_code = "during";
                                    }
                                    $qry = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name");
                                    $i = 1;
                                ?>
                                <div class="nav nav-pills">
                                    <?php 
                                        while ($fetch = mysqli_fetch_array($qry)) {
                                            if( $apval_status != 4 && $fetch['name']!="Release"){
                                                 
                                            ?>
                                            
                                        <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button" data-toggle="tab" aria-expanded="false"  style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php }else if($fetch['name']=="Release" && $apval_status == 4){?>
                                        <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button" data-toggle="tab" aria-expanded="false"  style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php
                                }}?>
                                </div>
                            </div>
                        </div>
                        <?php 
                            $appr_code = "";
                            if ($apval_status == 1) {
                                $appr_code = "post";
                            }else{
                                $appr_code = "during";
                            }
                            $qry2 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name limit 1");
                            $fetch1 = mysqli_fetch_array($qry2);
                            
                            if($fetch1['name'] != "Approve" && $apval_status == 4){
                                $act="";
                                }else if($fetch1['name'] == "Approve" && $apval_status != 4){
                                $act="active in";   
                                }else{
                                $act="";   
                                } 
                        ?>
                        <div class="panel-body p-1">
                            <div class="tab-content p-0">
                                <div class="tab-pane fade <?php echo $act;?>" id="tab_<?php echo $fetch1['name']; ?>">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submit<?php echo $fetch1['name']; ?>Form">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <label for="cancel_rf"><h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?> Reason</h5></label>
                                                        <textarea class="form-control" name="<?php echo $fetch1['name']; ?>" id="<?php echo $fetch1['name']; ?>" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to approve it"></textarea>
                                                        <div class="error-message" id="<?php echo $fetch1['name']; ?>_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                <input type="hidden" name="apval_status" value="<?= $apval_status; ?>" id="apval_status">
                                                <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                <button type="button" name="approve_Submit" id="approve_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div> 
                                
                                <?php 
                                    $qry3 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name LIMIT 10 OFFSET 1");
                                    $i = 1;

                                    while ($fetch = mysqli_fetch_array($qry3)) {
                                        if($fetch['name'] == "Release" && $apval_status == 4){
                                            
                                        $act_rels="active in";   
                                        } 
                                    ?>
                                    <div class="tab-pane fade <?php echo $act_rels;?>" id="tab_<?php echo $fetch['name']; ?>">
                                        <form name="form1" method="post" class="forms-sample" enctype="multipart/form-data" id="submit<?php echo $fetch['name']; ?>Form">
                                            <div class="row">
                                                <?php if ($fetch['name'] == "Hold" ) { ?>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="form-group">
                                                            <label>Hold Days</label>
                                                            <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                            <div class="error-message" id="hold_days_error" style="color: red; display: none;">Please enter a valid number of days.</div>
                                                        </div>
                                                    </div>
                                                <?php } if($fetch['name'] != "Release"){
                                            
                                            $act_rels="";   
                                            } ?>
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="cancel_rf"><h5 class="fw-bolder m-0"><?php echo $fetch['name']; ?> Reason</h5></label>
                                                        <textarea class="form-control" name="<?php echo $fetch['name']; ?>" id="<?php echo $fetch['name']; ?>" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to <?php echo $fetch['name']; ?> it"></textarea>
                                                        <div class="error-message" id="<?php echo $fetch['name']; ?>_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="<?php echo $fetch['name']; ?>_Submit" id="<?php echo $fetch['name']; ?>_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <script>
                                        $(document).ready(function(){
                                            $('#<?php echo $fetch['name']; ?>_Submit').on('click', function(event){
                                                var msg = $('#<?php echo $fetch['name']; ?>').val();
                                                var errorDiv = $('#<?php echo $fetch['name']; ?>_error');
                                                var rejform = $('#submit<?php echo $fetch['name']; ?>Form');
                                                <?php if ($fetch['name'] == "Hold") { ?>
                                                    var holdDays = $('#hold_days').val();
                                                    if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
                                                        $('#hold_days').css("border", "2px solid #ec1313");
                                                        $('#hold_days').focus();
                                                        $('#hold_days_error').text("Please enter a valid number of days.").show();
                                                        return false;
                                                    }
                                                <?php } ?>
                                                if (msg == '') {
                                                    $('#<?php echo $fetch['name']; ?>').css("border", "2px solid #ec1313");
                                                    $('#<?php echo $fetch['name']; ?>').focus();
                                                    errorDiv.text("Please enter a message.").show();
                                                    return false;
                                                }
                                                $.ajax({
                                                    url: "submit_bank.php",
                                                    data: rejform.serialize() + "&action=<?php echo $fetch['name']; ?>",
                                                    type: 'POST',
                                                    success: function(data) {
                                                        if (data == 1) {
                                                            swal({
                                                                title: 'Bank Account Details <?php echo $fetch['name']; ?>',
                                                                text: 'Successfully <?php echo $fetch['name']; ?> !',
                                                                type: 'success',
                                                                confirmButtonColor: '#DD6B55'
                                                            }, function() {
                                                                window.history.back();
                                                            });
                                                        }
                                                    }
                                                });
                                            });
                                        });
                                    </script>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <!-- Approval Section End -->
            <!-- Approval Trail -->
            <?php
                //echo "SELECT `id`, `parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address` FROM `fin_bank_history_details` WHERE `parent_id` = $id ORDER BY  `id`  ASC";
                $bankhistry = mysqli_query($con, "SELECT `id`, `parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address` FROM `fin_bank_history_details` WHERE `parent_id` = $id ORDER BY  `id`  ASC");
                if (mysqli_num_rows($bankhistry) > 0){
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
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
                                    </h4>
                                </div>
                                <div id="collapseOne" class="panel-collapse collapse in">
                                    <div class="panel-body">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover">
                                                    <thead>
                                                        <tr class="bg-success">
                                                            <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                            <th class="text-center">Stage Remark</th>
                                                            <th class="text-center">Approval Action By</th>
                                                            <th class="text-center">Created_At</th>
                                                            <th class="text-center">Message</th>
                                                            <th class="text-center">IP Address</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                            $i = 1; 
                                                            while ($row = mysqli_fetch_object($bankhistry)) {
                                                                $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                                                                $employee = mysqli_fetch_object($employeeQuery);
                                                        ?>
                                                        <tr>
                                                            <td class="text-center"><?php echo $i; ?></td>
                                                            <td class="text-center"><?php echo $row->remark; ?></td>
                                                            <td class="text-center"><?php echo $employee->fullname; ?></td>
                                                            <td class="text-center"><?php $date = new DateTime($row->created_at);echo $date->format('d-m-Y H:i:s');?></td>
                                                            <td class="text-center"><?php echo $row->message; ?></td>
                                                            <td class="text-center"><?php echo $row->ip_address; ?></td>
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
            <!-- Approval Trail End-->
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php');?>
<script>
    $(document).ready(function(){
        $('#approve_Submit').on('click', function(event){
            var msg = $('#<?php echo $fetch1['name']; ?>').val();
            var errorDiv = $('#<?php echo $fetch1['name']; ?>_error');
            var aprform = $('#submit<?php echo $fetch1['name']; ?>Form');
            //alert(aprform);
            if (msg == '') {
                $('#<?php echo $fetch1['name']; ?>').css("border", "2px solid #ec1313");
                $('#<?php echo $fetch1['name']; ?>').focus();
                errorDiv.text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_bank.php",
                data: aprform.serialize() + "&action=approve",
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Bank Account Details Approved',
                            text: 'Successfully Approved !',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function() {
                            // window.location.reload();
                            window.history.back();
                        });
                    }
                }
            });
        });
    });
</script>
<script>
    function downloadpdf_bnkaccnum(id) {
        window.location.href = 'mng_bank_accnum_view_pdf.php?id=' + id;
    }
    function downloadexcel_all(id) {
        window.location.href = "vw_download_excel.php?id=" + id;
    }
</script>
