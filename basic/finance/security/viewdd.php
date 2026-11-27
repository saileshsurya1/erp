<?php 
require_once('../../auth.php');
require_once('../../config.php');
include "securityfunctions.php";
$db = new securityfunctions($con);
include('../../workflownotif.php');
?>

<?php 
include('../../approvalmatrixfunction.php');
?>

<?php require_once '../../new_header.php' ?>
<title>View DD : Suryam Group</title>
<!-- 
    ::Page Nomenclature::
    
    # Module Name: Finance Module <Approval View DD>
    # Page Name: viewdd.php <self page name>
    # About Page: This page For Approval View DD.
            
    # Creation By: Gayatri <who created the page>
    # Creation Date: 2021-11-10 <page creation date>
    
    # Linked Page(s): alldd.php,vwdd.php,viewdd.php<pages name that link with this page>
    # Database Tables: fin_dddtls.
    #Link Master tables: fin_bank,mst_emp,prj_organisation.
     <tables name that link with this page>
    -->
<?php
    $history="-1";

?>

<div id="wrapper">

    <?php   
        $id=$_GET['id'];
            $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_ddtls` WHERE `id`=".$id);
        $fetch = mysqli_fetch_object($sql_fetch);

        $dd_date = $fetch->dd_date;
        $dd_datefomat = getdateformat($con); //D-M-Y
        $dd_dt = date($dd_datefomat, strtotime($dd_date));

        $ddexp_date = $fetch->ddexpr_date;
        $ddexp_datefomat = getdateformat($con); //D-M-Y
        $ddexpr_date = date($ddexp_datefomat, strtotime($ddexp_date));
    ?>
    <div id="page-wrapper">

        <!-- <div class="row mt-4">
            <div class="col-lg-12 col-md-2 col-sm-3 col-xs-3">
                <h4 class="text-center"> DD Details</h4>
            </div>

            <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1 mt-1" style="float:right;">
                <div class="list_icon text-right mt-1">
                    <a href="javascript: history.go(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                </div>
            </div>
            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
        </div> -->
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success fw-bolder p-3 text-center">DD Details
                    <span class="float-right list_icon mt-1">
                    <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <!-- /.row -->
        <div class="row">
            <!-- Body Starts Here -->
            <br>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h5 class="fw-bolder border-bottom">Basic:</h5>
                    <form name="form" method="post" class="forms-sample">
                        <div class="form-row mt-1">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="orgn">Organisation: </label>
                                    <?php $slctor= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgns_dd'");
                                        $fetorg= mysqli_fetch_object($slctor);
                                        echo $fetorg->organisation;
                                        
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">DD Date:</label>
                                    <?php echo $dd_dt; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">DD Exp Date:</label>
                                    <?php echo $ddexpr_date; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="fno">DD No:</label>
                                    <?php echo $fetch->dd_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">DD Amount:</label>
                                    <?php echo $fetch->dd_amt; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Beneficiary:</label>
                                    <?php echo $fetch->benfry_dd; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Payable Branch:</label>
                                    <?php echo $fetch->pbranch_dd; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Account No:</label>
                                    <?php echo $fetch->dd_accntno; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="cifno">Bank Name:</label>
                                    <?php echo $fetch->dd_banknm; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">Bank IFSC:</label>
                                    <?php echo $fetch->dd_bnkifsc; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="famt">CIF No/ CRN No:</label>
                                    <?php echo $fetch->dd_ciforcrno; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="fmta">Purpose:</label>
                                    <?php
                                    if ($fetch->purpose_dd != '') {
                                        $purpose_qr = mysqli_query($con, "SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$fetch->purpose_dd'");
                                        if ($purpose_qr && mysqli_num_rows($purpose_qr) > 0) {
                                            $purpose_row = mysqli_fetch_object($purpose_qr);
                                            echo $purpose_row->subtypenm;
                                        } else {
                                            echo $fetch->purpose_dd;
                                        }
                                    } else {
                                        echo "";
                                    }
                                    ?>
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
                                    'png'
                                );

                                $src_file_name = $fetch->dd_attch;
                                $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                if (in_array($ext, $supported_image)) {
                                    echo '<div class="form-group mb-0" id="imgDiv">
                                    <img src="../images/dd_attchm/' . $fetch->dd_attch . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                } else {
                                    echo '<a href="../images/dd_attchm/' . $fetch->dd_attch . '" target="_blank" style="color:blue">' . basename($fetch->dd_attch) . '</a> ';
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
                $menuurl = 'finance/security/alldd.php';
                $menuid = getMenuById($con,$menuurl); 
                $total_aprv_stage = getTotalapprovalstage($con,$menuid); 
                $dd_docs = mysqli_query($con,"SELECT `stage_no`,`status`,`created_by` FROM fin_ddtls WHERE  id = '$id' ");
                $dd_data = mysqli_fetch_object($dd_docs);
                $stage_no =  $dd_data->stage_no;
                $created_by = $dd_data->created_by;
                $apval_status = $dd_data->status;
                $gettable = 'fin_dd_enquiry_msgs';
                $colfield1 = 'dd_id';
                $colfield2 = 'created_by';
                $colfield3 = 'check_status'; 
                $refdata1 = $foodid;
                $project_id='';
                $subproj_id='';
                $dept_id = getdeptid($con,$created_by);
                $request_amount= $fddata->dd_amt;
                $appfirstid =  checkbutton($con,$menuid,$stage_no,$apval_status,$project_id,$subproj_id,$dept_id,$request_amount,$gettable,$colfield1,$colfield2,$colfield3,$created_by,'stage_no');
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
                                    <?php }else if($fetch['name']=="Release" && $apval_status == 4){  ?>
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
                                            <?php } if($fetch['name'] != "Release"){
                                    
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

                                                <?php
                                               $fetch_button = mysqli_fetch_array($tab_query);
                                                        $button_active = $fetch_button['name'];
                                                     ?>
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
                $ddhistry = mysqli_query($con, "SELECT * FROM `fin_dd_enquiry_msgs` WHERE `dd_id` = $id ORDER BY  `id`  ASC");
                if (mysqli_num_rows($ddhistry) > 0){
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
                                                    while ($row = mysqli_fetch_object($ddhistry)) {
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
                                                                    <?php echo $con_dt." ".$your_array[1]; ?>
                                                                </td>
                                                                    <td><?php echo $row->ip_address; ?></td>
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

                <!-- //Body Ends Here -->
            </div>
            <!-- /.row -->
        </div>

    </div>

    <!-- /#page-wrapper -->

</div>
<!-- /#wrapper -->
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

    var msg = $('#' + tab_name).val();
    var errorDiv = $('#' + tab_name + '_error');
    var rejform = $('#submit' + tab_name + 'Form');
    //alert(aprform);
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
        url: "submit_dd_dtls.php",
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
                    title: 'DD ' + tab_name,
                    text: 'Successfully ' + tab_name + '!',
                    type: 'success',
                    confirmButtonColor: '#DD6B55'
                }, function() {
                    window.location.href='alldd.php';
                });
            }
        }
    });
}

// $(document).ready(function() {
//     // $('#tab_Approve').addClass('active in');
//     var tab_active = $('#dynamic_button').val();
//     $('#tab_' + tab_active).addClass('active in');

// });
</script>