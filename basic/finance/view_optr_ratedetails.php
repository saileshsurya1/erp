<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../workflownotif.php'); ?>

<?php
error_reporting(0);
date_default_timezone_set('Asia/Kolkata');

include "operator_payment/clsOperatorPayment.php";
$objOptrPayment = new clsOperatorPayment($con);
$sesid = $_SESSION['ERP_SESS_ID'];

if(isset($_GET['rid']) && $_GET['rid']!="" && isset($_GET['pid']) && $_GET['pid']!="" && isset($_GET['spid']) && $_GET['spid']!="" && isset($_GET['key']) && $_GET['key']!=""){

    $rowid = $_GET['rid'];
    $prj_id = $_GET['pid'];
    $subprj_id = $_GET['spid'];
    $secretkey = base64_decode($_GET['key']);
}

if(isset($_GET['rid']) && $_GET['rid']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){
    $rowid = $_GET['rid'];
    $operatorid = base64_decode($_GET['opid']);
    $secretkey = base64_decode($_GET['key']);
}

$succmsg =$errmsg =$apprvsts =$holdstatus="";

if(isset($_POST['apprvbtn']))
{
    $approveStatus = mysqli_real_escape_string($con, $_POST['aprvsts']);
    $approveRemark = mysqli_real_escape_string($con, $_POST['aprvremark']); 

    $hidoptrno = mysqli_real_escape_string($con, $_POST['hidoptrno']); 
    $hidtbltype = mysqli_real_escape_string($con, $_POST['hidtbltype']);

    $hidprojectid = mysqli_real_escape_string($con, $_POST['hid_projectid']);

    $hidsubprojectid = mysqli_real_escape_string($con, $_POST['hid_subprojectid']);


    //$hidsubprojectid = mysqli_real_escape_string($con, $_POST['hid_subprojectid']);

    $hidrowid = mysqli_real_escape_string($con, $_POST['hid_rowid']);

    # Fetching Project Name According to Project ID

    $query1 = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE id='$hidprojectid' AND status='1'");

    $projdata = mysqli_fetch_object($query1);

    $project_name = $projdata->pname;

    # Fetching Sub-Project Name According to Project and Sub-Project ID

    $query2 = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE pid='$hidprojectid' AND id=' $hidsubprojectid' AND status='1'");

    $subprojdata = mysqli_fetch_object($query2);

    $sub_prj_name = $subprojdata->spname;

    if($hidtbltype=='sngl_optr'){
        $result1 = mysqli_query($con, "SELECT aprvstatus, holdstatus FROM `prj_optr_rate` WHERE operatorid='$hidoptrno' AND status='1' AND id='$hidrowid'");
    }

    if($hidtbltype=='all_optr'){
        $result1 = mysqli_query($con, "SELECT optrrate, approvedby, aprvstatus, holdstatus FROM `prj_optr_rate` WHERE projectid='$hidprojectid' AND subprojectid='$hidsubprojectid' AND status='1' AND uniqueid='$hidrowid'");
    }

    $arrdata = mysqli_fetch_object($result1);
    $prjrate = $arrdata->optrrate;
    $raisedby = $arrdata->approvedby;

    $aprvstatus = $arrdata->aprvstatus;

    $holdstatus = $arrdata->holdstatus;

    # If "Recheck Request Raised"

    if($approveStatus=='rchk')
    {
        # for Single Operator

        if($hidtbltype=='sngl_optr'){

            # Approval Status Update for `prj_optr_rate_approval_details` Table

            $insert_aprvl_dtls = "INSERT INTO `prj_optr_rate_approval_details`(porid, optrid, approvaldate, approvalstatus, holdstatus, approvedby, remarks)
                                VALUES('$hidrowid', '$hidoptrno', NOW(), '0', '1', '$sesid', '$approveRemark')";

            $updt_optr_master = "UPDATE `prj_optr_rate` SET aprvstatus='0', holdstatus='1', updatestatus='0', approvaldate=NOW()
                                WHERE operatorid='$hidoptrno' AND optr_ratefor='sngl_optr' AND status='1' AND id='$hidrowid'";
        }

        # for All Operator

        if($hidtbltype=='all_optr'){

            # Approval Status Update for `prj_optr_rate_approval_details` Table

            $insert_aprvl_dtls = "INSERT INTO `prj_optr_rate_approval_details`(porid, projid, sub_projid, approvaldate, approvalstatus, holdstatus, approvedby, remarks)
                                VALUES('$hidrowid', '$hidprojectid', '$hidsubprojectid', NOW(), '0', '1', '$sesid', '$approveRemark')";

            $updt_optr_master = "UPDATE `prj_optr_rate` SET aprvstatus='0', holdstatus='1', updatestatus='0', approvaldate=NOW() 
                                WHERE projectid='$hidprojectid' AND subprojectid='$hidsubprojectid' AND optr_ratefor='all_optr' AND status='1' AND uniqueid='$hidrowid'";

        }

        $inserted = mysqli_query($con, $insert_aprvl_dtls);
        $updated = mysqli_query($con, $updt_optr_master);

        if($inserted && $updated){

            $succmsg = "Request raised successfully.";

            //=========Work Flow Notification for Operator Rate ===============

            $created_on = date('Y-m-d H:i:s');

            $codedkey = base64_encode('all_optr');

            $page_url = "finance/view_optr_ratedetails.php?rid=$hidrowid&pid=$hidprojectid&spid=$hidsubprojectid&key=$codedkey";

            $type_name = "Operator Rate Approval";

            $noticemsg = "Recheck request raised for Project : ".$project_name." and Sub-project : ".$sub_prj_name.", having project cost : ".$prjrate;

            $apprv_id = $raisedby;
            
            saveNotice($con, $hidrowid, $type_name, $hidrowid, $page_url, $prjrate, $noticemsg, $apprv_id, $sesid, $created_on);

            //======================Work Flow Notification===================
        }
        else{
            $errmsg = "Not Approved. Issue raised during approve.";
        }
    }


    # If "Cancel Request Raised"

    if($approveStatus=='cncl'){

        # for Single Operator

        if($hidtbltype=='sngl_optr'){

            # Approval Status Update for `prj_optr_rate_approval_details` Table

            $insert_aprvl_dtls = "INSERT INTO `prj_optr_rate_approval_details`(porid, optrid, approvaldate, approvalstatus, holdstatus, approvedby, remarks)
                              VALUES('$hidrowid', '$hidoptrno', NOW(), '3', '0', '$sesid', '$approveRemark')";

            $updt_optr_master = "UPDATE `prj_optr_rate` SET aprvstatus='0', holdstatus='0', updatestatus='0', approvaldate=NOW(), status='0' WHERE operatorid='$hidoptrno' AND optr_ratefor='sngl_optr' AND id='$hidrowid'";
        }


        # for All Operator

        if($hidtbltype=='all_optr'){

            # Approval Status Update for `prj_optr_rate_approval_details` Table

            $insert_aprvl_dtls = "INSERT INTO `prj_optr_rate_approval_details`(porid, projid, sub_projid, approvaldate, approvalstatus, holdstatus, approvedby, remarks)

                                VALUES('$hidrowid', '$hidprojectid', '$hidsubprojectid', NOW(), '3', '0', '$sesid', '$approveRemark')";



            $updt_optr_master = "UPDATE `prj_optr_rate` SET aprvstatus='0', holdstatus='0', updatestatus='0', approvaldate=NOW(), status='0'

                                WHERE projectid='$hidprojectid' AND subprojectid='$hidsubprojectid' AND optr_ratefor='all_optr' AND uniqueid='$hidrowid'";

        }



        $inserted = mysqli_query($con, $insert_aprvl_dtls);

        $updated = mysqli_query($con, $updt_optr_master);



        if($inserted && $updated){

            $succmsg = "Request raised successfully.";


            //=========Work Flow Notification for Operator Rate ===============

            $created_on = date('Y-m-d H:i:s');

            $codedkey = base64_encode('all_optr');

            $page_url = "finance/view_optr_ratedetails.php?rid=$hidrowid&pid=$hidprojectid&spid=$hidsubprojectid&key=$codedkey";


            $type_name = "Operator Rate Approval";

            $noticemsg = "Project : ".$project_name." and Sub-project : ".$sub_prj_name.", having project cost : ".$prjrate." is cancelled";

            $apprv_id = $raisedby;


            saveNotice($con, $hidrowid, $type_name, $hidrowid, $page_url, $prjrate, $noticemsg, $apprv_id, $sesid, $created_on);      

            //======================Work Flow Notification===================

        }

        else{

            $errmsg = "Not Approved. Issue raised during approve.";

        }

    }


    # If "Approval Request Raised"

    if($approveStatus=='aprv'){

        if($hidoptrno!=""){

            $query = mysqli_query($con, "SELECT * FROM `prj_optr_rate` WHERE operatorid='$hidoptrno' AND id='$hidrowid' AND status='1'");

        }

        else{

            $query = mysqli_query($con, "SELECT * FROM `prj_optr_rate` WHERE projectid='$hidprojectid' AND subprojectid='$hidsubprojectid' AND optr_ratefor='all_optr' AND uniqueid='$hidrowid'AND status='1'");

        }


        $fetch = mysqli_fetch_object($query);

        $aprvstg = $fetch->aprvstatus;



        if($aprvstg=='0'){

            $aprvl_status = "1";


            //=========Work Flow Notification for Operator Rate ===============

            $created_on = date('Y-m-d H:i:s');

            $codedkey = base64_encode('all_optr');

            $page_url = "finance/view_optr_ratedetails.php?rid=$hidrowid&pid=$hidprojectid&spid=$hidsubprojectid&key=$codedkey";

            

            $type_name = "Operator Rate Approval";

            $noticemsg = "Project : ".$project_name." and Sub-project : ".$sub_prj_name.", having project cost : ".$prjrate." is pending for second approval";

            $apprv_id = 1;



            # Sending to Second Approver

            saveNotice($con, $hidrowid, $type_name, $hidrowid, $page_url, $prjrate, $noticemsg, $apprv_id, $sesid, $created_on);

            //======================Work Flow Notification===================

        }

        if($aprvstg=='1'){

            $aprvl_status = "2";



            //=========Work Flow Notification for Operator Rate ===============

            $created_on = date('Y-m-d H:i:s');

            $codedkey = base64_encode('all_optr');

            $page_url = "finance/view_optr_ratedetails.php?rid=$hidrowid&pid=$hidprojectid&spid=$hidsubprojectid&key=$codedkey";

            

            $type_name = "Operator Rate Approval";

            $msgtoraiser = "Project : ".$project_name." and Sub-project : ".$sub_prj_name.", having project cost : ".$prjrate." is Approved";

            $to_raiser = $raisedby;



            # Sending to Raiser

            saveNotice($con, $hidrowid, $type_name, $hidrowid, $page_url, $prjrate, $msgtoraiser, $to_raiser, $sesid, $created_on);

            //======================Work Flow Notification===================

        }



        # for Single Operator

        if($hidtbltype=='sngl_optr'){

            # Approval Status Update for `prj_optr_rate_approval_details` Table

            $insert_aprvl_dtls = "INSERT INTO `prj_optr_rate_approval_details`(porid, optrid, approvaldate, approvalstatus, holdstatus, approvedby, remarks)

                                VALUES('$hidrowid', '$hidoptrno', NOW(), '$aprvl_status', '0', '$sesid', '$approveRemark')";



            $updt_optr_master = "UPDATE `prj_optr_rate` SET aprvstatus='$aprvl_status', holdstatus='0', approvaldate=NOW() WHERE operatorid='$hidoptrno' AND optr_ratefor='sngl_optr' AND status='1' AND id='$hidrowid'";

        }



        # for All Operator

        if($hidtbltype=='all_optr'){

            # Approval Status Update for `prj_optr_rate_approval_details` Table

            $insert_aprvl_dtls = "INSERT INTO `prj_optr_rate_approval_details`(porid, projid, sub_projid, approvaldate, approvalstatus, holdstatus, approvedby, remarks)

                                VALUES('$hidrowid', '$hidprojectid', '$hidsubprojectid', NOW(), '$aprvl_status', '0', '$sesid', '$approveRemark')";



            $updt_optr_master = "UPDATE `prj_optr_rate` SET aprvstatus='$aprvl_status', holdstatus='0', updatestatus='0', approvaldate=NOW()

                                WHERE projectid='$hidprojectid' AND subprojectid='$hidsubprojectid' AND optr_ratefor='all_optr' AND status='1' AND uniqueid='$hidrowid'";

        }



        $inserted = mysqli_query($con, $insert_aprvl_dtls);

        $updated = mysqli_query($con, $updt_optr_master);



        if($inserted && $updated){

            $succmsg = "Request raised successfully.";

        }

        else{

            $errmsg = "Not Approved. Issue raised during approve.";

        }

    }

}?>

<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">
    
        <title>Loan : Suryam Group</title>


        <!-- Bootstrap Core CSS -->

        <link href="../css/bootstrap.min.css" rel="stylesheet">


        <!-- MetisMenu CSS -->

        <link href="../css/metisMenu.min.css" rel="stylesheet">


        <!-- Timeline CSS -->

        <link href="../css/timeline.css" rel="stylesheet">


        <!-- Custom CSS -->

        <link href="../css/startmin.css" rel="stylesheet">


        <!-- Morris Charts CSS -->

        <link href="../css/morris.css" rel="stylesheet">


        <!-- Custom Fonts -->

        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">


        <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <!-- <script src="../js/bootstrap.min.js"></script> -->


        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>


        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.1/jquery.validate.min.js"></script>


        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->

      
        <link rel="shortcut icon" href="../images/favicon.png" />

        <!--Clock-->

        <script src="../js/clock.js" type="text/javascript"></script>

        <!--//Clock-->


        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>


        <style type="text/css">

            .bg-heading{

                background:#d9edf7; 

                color:#000;

                padding:3px;

            }

        </style>

    </head>


    <body>

        <div id="wrapper">

            <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

                <?php require_once('../header.php'); // include Header Portion ?>   

                <?php require_once('../menu.php'); // include Menu Portion ?>

            </nav>


            <div id="page-wrapper">

                <div class="row">

                    <div class="col-lg-12"><h5 class="page-header"><?php if(isset($_GET['opid'])){echo "Operator Rate Details";} ?></h5></div>

                </div>



                <div class="row">

                    <div class="col-lg-10"> <a href="optrrateaprvllist.php">

                        <button class="btn btn-info btn-xs"> << Back to List </button></a>

                    </div>

                </div>



                <div class="row">

                    <div class="col-lg-12">

                        <?php

                        if(isset($succmsg) && $succmsg!=""){

                            echo "<div class='alert alert-success' id='msgalrt'><strong> Success ! </strong> $succmsg </div>";

                        }

                        if(isset($errmsg) && $errmsg!=""){

                            echo "<div class='alert alert-danger' id='msgalrt'><strong> Error ! </strong> $errmsg </div>";

                        }?>

                    </div>

                </div>



                <input type="hidden" id="hid_operatorid" name="hid_operatorid" value="<?php if(isset($operatorid)){echo $operatorid;}else{echo "";}?>" readonly />

                

                <div class="row jumbotron" style="padding:10px;">

                    <?php 

                    if($secretkey=="sngl_optr")

                    {?>

                    <fieldset id="loanRequestDetailsDIV">

                        <!-- Operator Details will show here-->

                        <div id="detailslink" class="well well-sm" data-toggle="collapse" data-target="#loandlsdiv"> 

                            <span style="color:#0000FF; text-decoration:underline; cursor:pointer; font-size:12px">

                                <i class="fa fa-hand-o-right"></i> Click here to see operator details 

                            </span> 

                        </div>

                        <div id="loandlsdiv" class="col-lg-12 collapse"></div>

                    </fieldset>

                    <?php

                    }?>

                    <fieldset id="apprvDetailsDIV">

                        <legend class="text-primary" style="font-size:14px;"> Approval Details : </legend>

                        <?php

                        //$approvalstatus = $objOptrPayment->fetchOperatorRateApprovalStatus($operatorid);

                        if($secretkey=='sngl_optr'){

                            $result = mysqli_query($con, "SELECT aprvstatus, holdstatus, updatestatus, status FROM `prj_optr_rate` WHERE operatorid='$operatorid' AND status='1' AND id='$rowid'");

                        }

                        if($secretkey=='all_optr'){

                            $result = mysqli_query($con, "SELECT aprvstatus, holdstatus, updatestatus, status FROM `prj_optr_rate` WHERE projectid='$prj_id' AND subprojectid='$subprj_id' AND status='1' AND uniqueid='$rowid'");

                        }

                        $aprvdata = mysqli_fetch_object($result);

                        $aprv_sts = $aprvdata->aprvstatus;

                        $hold_sts = $aprvdata->holdstatus;

                        $update_sts = $aprvdata->updatestatus;

                        $status_sts = $aprvdata->status;

                        

                        # First phase Approval by Ajeet Singh

                        if($sesid=='89')

                        {

                            if($aprv_sts==0 && $hold_sts==0 && $status_sts==1 && ($update_sts==0 || $update_sts==1))

                            {?>

                                <form method="post">

                                    <div class="row col-lg-12" id="aprvDiv">

                                        <div class="col-lg-4">

                                            <div class="form-group">

                                                <label for="secrytpe">Status</label>

                                                <select name="aprvsts" id="aprvsts" class="form-control" required>

                                                    <option value="">---Select---</option>

                                                    <option value="aprv">Approve</option>

                                                    <option value="cncl">Cancel</option>

                                                    <option value="rchk">Recheck</option>

                                                </select>

                                            </div>

                                        </div>

                                        <div class="col-lg-4">

                                            <label for="secrytpe">Remark</label>

                                            <textarea class="form-control" name="aprvremark" id="aprvremark" required></textarea>

                                        </div>

                                        <div class="col-lg-4">

                                            <button type='submit' class='btn btn-success btn-md' name='apprvbtn' id='apprvbtn'> Approved </button>

                                        </div>

                                    </div>

                                    <input type="hidden" name="hid_rowid" id="hid_rowid" value="<?php echo $rowid; ?>" readonly />

                                    <input type="hidden" name="hidoptrno" id="hidoptrno" value="<?php if(isset($operatorid)){echo $operatorid;}else{}?>" readonly />

                                    <input type="hidden" name="hidtbltype" id="hidtbltype" value="<?=$secretkey;?>" readonly />



                                    <input type="hidden" id="hid_projectid" name="hid_projectid" value="<?php if(isset($prj_id)){echo $prj_id;}else{echo "";}?>" readonly />

                                    <input type="hidden" id="hid_subprojectid" name="hid_subprojectid" value="<?php if(isset($subprj_id)){echo $subprj_id;}else{echo "";}?>" readonly />

                                </form>

                            <?php

                            }

                            if($hold_sts==1){

                                echo "<div class='alert alert-danger'>Recheck request raised. Wait till the record is update.</div>";

                            }

                        }

                        

                        # Second phase Approval by K.K Sir

                        if($sesid=='1')

                        {

                            if($aprv_sts==1)

                            {?>

                                <form method="post">

                                    <div class="row col-lg-12" id="aprvDiv">

                                        <div class="col-lg-4">

                                            <div class="form-group">

                                                <label for="secrytpe">Status</label>

                                                <select name="aprvsts" id="aprvsts" class="form-control" required>

                                                    <option value="">---Select---</option>

                                                    <option value="aprv">Approve</option>

                                                    <option value="cncl">Cancel</option>

                                                    <option value="rchk">Recheck</option>

                                                </select>

                                            </div>

                                        </div>

                                        <div class="col-lg-4">

                                            <label for="secrytpe">Remark</label>

                                            <textarea class="form-control" name="aprvremark" id="aprvremark" required></textarea>

                                        </div>

                                        <div class="col-lg-4">

                                            <button type='submit' class='btn btn-success btn-md' name='apprvbtn' id='apprvbtn'> Approved </button>

                                        </div>

                                    </div>

                                    <input type="hidden" name="hid_rowid" id="hid_rowid" value="<?php if(isset($rowid)){echo $rowid;} ?>" readonly />

                                    <input type="hidden" name="hidoptrno" id="hidoptrno" value="<?php if(isset($operatorid)){echo $operatorid;}else{}?>" readonly />

                                    <input type="hidden" name="hidtbltype" id="hidtbltype" value="<?=$secretkey;?>" readonly />



                                    <input type="hidden" id="hid_projectid" name="hid_projectid" value="<?php if(isset($prj_id)){echo $prj_id;}else{echo "";}?>" readonly />

                                    <input type="hidden" id="hid_subprojectid" name="hid_subprojectid" value="<?php if(isset($subprj_id)){echo $subprj_id;}else{echo "";}?>" readonly />

                                </form>

                            <?php

                            }

                        }?>



                        <div class="row col-lg-12" style="margin-top:5px">

                            <div class="table-responsive">

                                <table class="table table-bordered table-condensed" style="font-size:11px;">

                                    <thead>

                                        <tr class="bg-primary">

                                            <th class="text-center">Sl no</th>

                                            <th class="text-center">Status</th>

                                            <th class="text-center">Remark</th>

                                            <th class="text-center">Raised / Approved By</th>

                                            <th class="text-center">Date</th>

                                        </tr>

                                    </thead>                                  

                                    <tbody>

                                        <?php

                                        # Fetch Single Operator Approval Remark

                                        if(isset($operatorid) && $operatorid!="" && $secretkey=='sngl_optr')

                                        {

                                            $aprvldetails = $objOptrPayment->fetchOperatorApprovalDetails($operatorid,$rowid);

                                            if($aprvldetails!="" || $aprvldetails !=null)

                                            {

                                                $i = 1;

                                                foreach($aprvldetails as $aprvstatus)

                                                {?>

                                                    <tr>

                                                        <td class="text-center"><?php echo $i;?></td>

                                                        <td class="text-center">

                                                            <?php 

                                                            $sts = $aprvstatus->approvalstatus;

                                                            $hold_sts = $aprvstatus->holdstatus;

                                                            if($sts==0 && $hold_sts==0){

                                                                $aprv_sts = "Raised";

                                                            }

                                                            if($sts==1 && $hold_sts==0){

                                                                $aprv_sts = "Passed";

                                                            }

                                                            if($sts==2 && $hold_sts==0){

                                                                $aprv_sts = "Approved";

                                                            }

                                                            if($sts==0 && $hold_sts==1){

                                                                $aprv_sts = "Recheck";

                                                            }

                                                            if($sts==3 && $hold_sts==0){

                                                                $aprv_sts = "Cancelled";

                                                            }

                                                            ?>

                                                            <?php echo $aprv_sts;?>

                                                        </td>

                                                        <td><?php echo $aprvstatus->remarks;?></td>

                                                        <td class="text-center">

                                                            <?php $empname = $objOptrPayment->fetchEmpNameById($aprvstatus->approvedby);?>

                                                            <?php echo $empname;?>

                                                        </td>

                                                        <td><?php echo $aprvstatus->remarks;?></td>

                                                    </tr>

                                                <?php

                                                $i++;

                                                }

                                            }

                                        }



                                        # Fetch All Operator Approval Remark

                                        if($secretkey=='all_optr' && $secretkey!='sngl_optr')

                                        {

                                            $sqlquery2 = "SELECT * FROM `prj_optr_rate_approval_details` WHERE porid='$rowid' AND projid='$prj_id' AND sub_projid='$subprj_id' ORDER BY id";

                                            $getdatas2 = mysqli_query($con, $sqlquery2);

                                            $totrows2 = mysqli_num_rows($getdatas2);

                                            if($totrows2 > 0)

                                            {

                                                $j=1;

                                                while($fetchedata2 = mysqli_fetch_object($getdatas2))

                                                {?>

                                                    <tr>

                                                        <td class="text-center"><?php echo $j;?></td>

                                                        <td class="text-center">

                                                            <?php 

                                                            $sts = $fetchedata2->approvalstatus;

                                                            $hold_sts = $fetchedata2->holdstatus;

                                                            if($sts==0 && $hold_sts==0){

                                                                $aprv_sts = "Raised";

                                                            }

                                                            if($sts==1 && $hold_sts==0){

                                                                $aprv_sts = "Passed";

                                                            }

                                                            if($sts==2 && $hold_sts==0){

                                                                $aprv_sts = "Approved";

                                                            }

                                                            if($sts==0 && $hold_sts==1){

                                                                $aprv_sts = "Recheck";

                                                            }

                                                            if($sts==3 && $hold_sts==0){

                                                                $aprv_sts = "Cancelled";

                                                            }

                                                            ?>

                                                            <?php echo $aprv_sts;?>

                                                        </td>

                                                        <td><?php echo $fetchedata2->remarks;?></td>

                                                        <td class="text-center">

                                                            <?php $empname = $objOptrPayment->fetchEmpNameById($fetchedata2->approvedby);?>

                                                            <?php echo $empname;?>

                                                        </td>

                                                        <td class="text-center"><?php echo $fetchedata2->approvaldate;?></td>

                                                    </tr>

                                                <?php

                                                $j++;

                                                }

                                            }

                                        }?>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </fieldset>

                    

                </div>

            </div> 

            <?php require_once('../footer.php'); ?>

        </div>



        <!--Modal Data-->

        



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>



        <script type = "text/javascript" src = "https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.3/jquery-ui.min.js"></script>



        <script type="text/javascript">

            $(document).ready(function(){

                startclock();

                $('.optrpymnttbl').DataTable({

                    pagingType: "full_numbers",

                }); 



                $('#msgalrt').fadeIn('fast').delay(2500).fadeOut('slow');



                $('#detailslink').click(function(){

                    var hidoptrno = $("#hid_operatorid").val();

                    $.ajax({

                        url:"operator_payment/ajaxprojdetails.php",

                        data:{optrno:hidoptrno},

                        type:'GET',

                        success:function(resp){

                            $('#loandlsdiv').html(resp);

                        }

                    });

                });

            });

        </script>

    </body>

</html>