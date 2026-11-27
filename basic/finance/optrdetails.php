<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>
<?php require_once('../workflownotif.php'); ?>

<?php
error_reporting(0);
include "operator_payment/clsOperatorPayment.php";

$objOptrPayment = new clsOperatorPayment($con);

$sesid = $_SESSION['ERP_SESS_ID'];


if(isset($_GET['id']) && $_GET['id']!=""){
    $rowid = base64_decode($_GET['id']); 
    //$optrid = base64_decode($_GET['opid']);
}

if(isset($_GET['opid']) && $_GET['opid']!=""){
	$optrid = base64_decode($_GET['opid']);
}

$succmsg =$errmsg =$apprvsts ="";

if(isset($_POST['apprvbtn']))
{
    $approveStatus = mysqli_real_escape_string($con, $_POST['aprvsts']);
    $approveRemark = mysqli_real_escape_string($con, $_POST['aprvremark']); 

    $row_id = mysqli_real_escape_string($con, $_POST['hidrowid']);

    $hidoptrno = mysqli_real_escape_string($con, $_POST['hidoptrno']);

    $joinqry = "SELECT pp.pname, ps.spname, pom.operatorname 

                FROM prj_project pp, prj_subproject ps, prj_optr_prjdetails pop, prj_optr_master pom

                WHERE pp.id=pop.prjid AND ps.id=pop.subprjid AND ps.pid=pop.prjid AND pom.operatorid=pop.optrid AND pop.optrid='$hidoptrno'";

    $projsbproj = mysqli_query($con, $joinqry);

    $fetchdata = mysqli_fetch_object($projsbproj);

    $project_name = $fetchdata->pname;

    $sub_prj_name = $fetchdata->spname;

    $optrname = $fetchdata->operatorname;


    //$sql = "SELECT approvalstatus FROM `prj_optr_approval_details` WHERE optrid='$hidoptrno' ORDER BY approvalstatus DESC";

    $sql = "SELECT approvalstatus, holdstatus FROM `prj_optr_master` WHERE operatorid='$hidoptrno' AND status='1'";

    $result1 = mysqli_query($con, $sql);

    $arrdata = mysqli_fetch_object($result1);

    $status = $arrdata->approvalstatus;

    $rechecksts = $arrdata->holdstatus;


    if($status!=2){
        if($approveStatus=='aprv')
        {
            if($status==0 && $rechecksts==0){

                $apprvsts = "1";

                $rechecksts = "0";

                $apprv_id = 1;

                $new_msg = "New Operator:".$optrname.", for Project:".$project_name." and Sub-project:".$sub_prj_name.", is pending for second approval";

            }

            if($status==1){

                $apprvsts = "2";

                $rechecksts = "0";


                # Directly Add an Operator in `prj_optr_rate` table if this Project and Sub-project is Approved

                $fetchdata = mysqli_query($con,"SELECT * FROM `prj_optr_prjdetails` WHERE `optrid`='$hidoptrno'");

                $arrData = mysqli_fetch_object($fetchdata);


                $prjid = $arrData->prjid;

                $subprjid = $arrData->subprjid;

                $stateid = $arrData->stateid;

                $distid = $arrData->distid;

                $blockid = $arrData->blockid;

                $gpid = $arrData->gpid;

                $villageid = $arrData->villageid;

                $habitatid = $arrData->habitatid;


                $aprvdata = mysqli_query($con,"SELECT uniqueid,optrrate,aprvstatus FROM `prj_optr_rate` WHERE `projectid`='$prjid' AND `subprojectid`='$subprjid' AND `aprvstatus`='2' AND `status`='1'");

                $arraprvData = mysqli_fetch_object($aprvdata);

                $uniqueid = $arraprvData->uniqueid;

                $prjrate = $arraprvData->optrrate;

                $aprvstatus = $arraprvData->aprvstatus;


                if($aprvstatus==2){

                    $prjoptrrateInsert = "INSERT INTO `prj_optr_rate` (`uniqueid`, `projectid`, `subprojectid`, `operatorid`, `optr_ratefor`, `otherterms`, `stateid`, `distid`, `blockid`, `gpid`, `villageid`, `habitatid`, `optrrate`, `aprvstatus`, `holdstatus`, `approvedby`, `approvaldate`, `updatestatus`, `updatedby`, `updateddate`, `status`)
                    VALUES('$uniqueid', '$prjid', '$subprjid', '$hidoptrno', 'all_optr', 'All Terms', '$stateid', '$distid', '$blockid', '$gpid', '$villageid', '$habitatid', '$prjrate', '2', '0', '$sesid', NOW(), '0', '0', '', '1')";
                    mysqli_query($con, $prjoptrrateInsert);

                }

                else{}
            }

            if($status==0 && $rechecksts==1){

                $apprvsts = "1";

                $rechecksts = "0";
            }

            /*if($status==3){

                $apprvsts = "1";

            }*/
        }

        if($approveStatus=='cncl'){ 
            $apprvsts = "3";
            $rechecksts = "0";
        }

        if($approveStatus=='rchk'){
            $apprvsts = "0";
            $rechecksts = "1";
        }


        # Approval Status Update for `prj_optr_approval_details` Table

		$updt_aprvl_dtls = "INSERT INTO `prj_optr_approval_details`(optrid, approvaldate, approvalstatus, holdstatus, approvedby, remarks)

                           VALUES('$hidoptrno', NOW(), '$apprvsts', '$rechecksts', '$sesid', '$approveRemark')";


        # Approval Status Update for `prj_optr_master` Table

		/*$updt_optr_master = "UPDATE `prj_optr_master` SET approvalstatus='$apprvsts' 

                           WHERE id='$row_id' AND operatorid='$hidoptrno' AND status='1'";*/


        if($approveStatus=='cncl'){ 

            $updt_optr_master = "UPDATE `prj_optr_master` SET approvalstatus='$apprvsts', holdstatus='$rechecksts', status='0'

            WHERE id='$row_id' AND operatorid='$hidoptrno' AND status='1'";
        }

        else{

            $updt_optr_master = "UPDATE `prj_optr_master` SET approvalstatus='$apprvsts', holdstatus='$rechecksts' 

            WHERE id='$row_id' AND operatorid='$hidoptrno' AND status='1'";
        }


        $update1 = mysqli_query($con, $updt_aprvl_dtls);

        $update2 = mysqli_query($con, $updt_optr_master);


        //=========Work Flow Notification implemented on 20-09-2022============

        if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="")
        {
            $inserted_id = $_GET['id'];

            $optr_id = $_GET['opid'];

            $rowid = base64_decode($inserted_id);

            $decoded_optrid = base64_decode($optr_id);

            $created_on = date('Y-m-d H:i:s');

            $fetchdata = mysqli_query($con, "SELECT * FROM `prj_optr_master` WHERE `id`='$rowid' AND `operatorid`='$decoded_optrid'");

            $arrData = mysqli_fetch_object($fetchdata);

            $inserted_by = $arrData->enteredby;

            $new_msg;

            if($approveStatus=='cncl'){

                $apprv_id = $inserted_by;

                $new_msg = "New Operator:".$optrname.", for Project:".$project_name." and Sub-project:".$sub_prj_name.", is cancelled.";
            }

            if($approveStatus=='rchk'){

                $apprv_id = $inserted_by;

                $new_msg = "Recheck request raised for new Operator:".$optrname.", for Project:".$project_name." and Sub-project:".$sub_prj_name;

            }

            if($approveStatus=='aprv' && $status==1){

                $apprv_id = $inserted_by;

                $new_msg = "New Operator:".$optrname.", for Project:".$project_name." and Sub-project:".$sub_prj_name.", is Approved";
            }

            $page_url = "finance/optrdetails.php?id=$inserted_id&opid=$optr_id";

            $type_name = "Operator Registration"; 

            //$msg = "Please check the Operator status having Reff No:".$decoded_optrid;

            $msg = $new_msg;

            saveNotice($con, $rowid, $type_name, $decoded_optrid, $page_url, '', $msg, $apprv_id, $sesid, $created_on);      

            //================================Work Flow Notification============================

        }

        if($update1 && $update2){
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

                    <div class="col-lg-12"><h5 class="page-header"><?php if(isset($_GET['id'])){echo "Operator Details";} ?></h5></div>

                </div>



                <div class="row">

                    <div class="col-lg-12 text-right"> <a href="javascript:void(0)" onclick="window.history.go(-1);"><button class="btn btn-info btn-xs"><< Back</button></a> </div>

                </div>



                <div class="row">

                    <div class="col-lg-12">

                        <?php

                        if(isset($succmsg) && $succmsg!=""){

                            echo "<div class='alert alert-success msgalrt'><strong> Success ! </strong> $succmsg </div>";

                        }

                        if(isset($errmsg) && $errmsg!=""){

                            echo "<div class='alert alert-danger msgalrt'><strong> Error ! </strong> $errmsg </div>";

                        }?>

                    </div>

                </div>



                <input type="hidden" id="hid_operatorid" value="<?php echo $optrid;?>" readonly />

                <div class="row jumbotron" style="padding:10px;">

                    <fieldset id="loanRequestDetailsDIV">

                        <!-- Operator Details will show here-->

                        <!-- <div id="detailslink" class="well well-sm" data-toggle="collapse" data-target="#loandlsdiv"> 

                            <span style="color:#0000FF; text-decoration:underline; cursor:pointer; font-size:12px">

                                <i class="fa fa-hand-o-right"></i> Click here to see operator details 

                            </span> 

                        </div> -->

                        <div id="loandlsdiv" class="col-lg-12"></div>

                        <!---------------------------------------------------->

                        <!-- Operator Payment Amount will show here-->

                        <div id="paymentlink" class="well well-sm" data-toggle="collapse" data-target="#paymentdiv"> 
                            <span style="color:#0000FF; text-decoration:underline; cursor:pointer; font-size:12px"> 
                                <i class="fa fa-hand-o-right"></i> Click here to see operator payment details 
                            </span> 
                        </div>

                        <div id="paymentdiv" class="col-lg-12 collapse">

                            <table class="table table-striped table-condensed table-bordered optrpymnttbl"> 

                                <thead>

                                    <tr class="bg-info">

                                        <th>Sl</th>

                                        <th>Payments for the Month</th>

                                        <th>Payment Rate</th>

                                        <th>Payment Status</th>

                                        <th>Payment Date</th>

                                    </tr>

                                </thead>

                                <?php

                                $sqlfordate = "SELECT prjid, subprjid, fromdate, todate FROM `prj_optr_prjdetails` WHERE optrid='$optrid'";

                                $paydates = mysqli_query($con, $sqlfordate);

                                $totalrows = mysqli_num_rows($paydates);

                                if($totalrows > 0)

                                {

                                    $paystartdate = mysqli_fetch_object($paydates);



                                    $projectid = $paystartdate->prjid;

                                    $subprojectid = $paystartdate->subprjid;



                                    $fromdate = $paystartdate->fromdate;

                                    $todate = $paystartdate->todate;



                                    $ts1 = strtotime($fromdate); 

                                    $ts2 = strtotime($todate); 



                                    $year1 = date('Y', $ts1); 

                                    $year2 = date('Y', $ts2); 



                                    $month1 = date('m', $ts1); 

                                    $month2 = date('m', $ts2); 



                                    $totalmonths = (($year2 - $year1) * 12) + ($month2 - $month1);

                                }

                                $optr_rate = "";

                                

                                $sql2 = "SELECT optrrate FROM `prj_optr_rate` WHERE operatorid='$optrid' AND projectid='$projectid' AND subprojectid='$subprojectid' AND status='1'";

                                $fetchrate2 = mysqli_query($con, $sql2);

                                $total2 = mysqli_num_rows($fetchrate2);

                                if($total2==1){

                                    $optrratedate2 = mysqli_fetch_object($fetchrate2);

                                    $optr_rate = $optrratedate2->optrrate;

                                    $totpaidmonth = $objOptrPayment->optrTotalPaidMonth($optrid,$optr_rate);

                                    $allpaymntdate = $objOptrPayment->optrPaymentDate($optrid);

                                }

                                else{

                                    $optr_rate = 0;

                                    $totpaidmonth = $objOptrPayment->optrTotalPaidMonth($optrid,$optr_rate);

                                    if($totpaidmonth=="" || $totpaidmonth==null || $totpaidmonth==0){

                                        $totpaidmonth = 0;

                                    }

                                }?>

                                <tbody>

                                    <?php

                                    $nextmonth = "";

                                    $month = array('01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'May','06'=>'Jun','07'=>'Jul','08'=>'Aug','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dec');

                                    for($i=1; $i<=$totalmonths+1; $i++)

                                    {?>

                                        <tr style="font-weight:bold;" class="text-primary">

                                            <td><?php echo $i; ?></td>



                                            <td>

                                                <?php 

                                                if($i==1){

                                                    $PaymentMonth = $fromdate;

                                                    $formateddate = explode("-",$fromdate);

                                                    $yearname = $formateddate[0];

                                                    $monthname= $month[$formateddate[1]];

                                                }

                                                if($i!=1){

                                                    $PaymentMonth = date('Y-m-d', strtotime( '+1 month', strtotime($nextmonth) ));

                                                    $formateddate = explode("-",$PaymentMonth);

                                                    $yearname = $formateddate[0];

                                                    $monthname= $month[$formateddate[1]];

                                                }

                                                echo $monthname."-".$yearname;

                                                ?>

                                            </td>



                                            <td class="text-right"><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $optr_rate;?></td>

                                            

                                            <td>

                                                <?php

                                                if($totpaidmonth > 0){

                                                    for($j=1; $j<=$totpaidmonth; $j++){

                                                        if($i==$j){

                                                            echo "<span style='color:#3fe13f; font-weight:bold'> PAID </span>";

                                                        }

                                                    }

                                                }?>

                                            </td>



                                            <td>

                                                <?php

                                                if($totpaidmonth > 0 && $i<=$totpaidmonth){

                                                    foreach($allpaymntdate[$i-1] as $datas){

                                                        echo $paymentDate = $datas;

                                                    }

                                                }?>

                                            </td>

                                        </tr>

                                    <?php

                                    $nextmonth = $PaymentMonth;

                                    }?>

                                </tbody>

                            </table>

                        </div>

                        <!------------------------------------------------------>

                    </fieldset>

                    

                    <?php

					if(isset($rowid) && isset($optrid))

					{?>

						<fieldset id="apprvDetailsDIV">

							<legend class="text-primary" style="font-size:14px;"> Approval Details : </legend>

							<?php

							$arrData = $objOptrPayment->fetchApprovalStatus($rowid, $optrid);



                            $approvalstatus = $arrData[0]->approvalstatus;

                            $holdstatus = $arrData[0]->holdstatus;



							# First phase Approval by Jogasish Barik

							if($sesid=='615')

							{

								if($approvalstatus==0 && $holdstatus==0)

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



										<input type="hidden" name="hidrowid" value="<?=$rowid;?>" readonly />

										<input type="hidden" name="hidoptrno" id="hidoptrno" value="<?=$optrid;?>" readonly />

									</form>

								<?php

								}

                                if($approvalstatus==0 && $holdstatus==1){ 

                                    echo "<div class='alert alert-danger text-danger'>You can able to Approve once the record is update</div>";

                                }

							}

							

							# Second phase Approval by Ajit Kumar Singh

							if($sesid=='89')

							{

								if($approvalstatus==1)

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



										<input type="hidden" name="hidrowid" value="<?=$rowid;?>" readonly />

										<input type="hidden" name="hidoptrno" id="hidoptrno" value="<?=$optrid;?>" readonly />

									</form>

								<?php

								}

							}?>

							<div class="row col-lg-12" style="margin-top:5px">

								<div class="table-responsive">

									<table class="table table-bordered table-condensed">
										<thead>
											<tr class="bg-primary">
                                                <th class="text-center">Sl no</th>
                                                <th class="text-center">Date</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Raised / Approved By</th>
                                                <th class="text-center">Remark</th>
                                            </tr>
										</thead>

										<tbody>

											<?php

											if(isset($rowid) && $rowid!=""){

												$aprvldetails = $objOptrPayment->fetchApprovalDetails($optrid);

												if($aprvldetails!="" || $aprvldetails !=null){
													
													$i = 1;

													foreach($aprvldetails as $aprvstatus)
													{?>
														<tr>
															<td class="text-center"><?php echo $i;?></td>

                                                            <td class="text-center"><?php echo $aprvstatus->approvaldate;?></td>

															<td class="text-center">
																<?php 
																$sts = $aprvstatus->approvalstatus;
                                                                $holdstatus = $aprvstatus->holdstatus;

																if($sts==0 && $holdstatus==0){
																	$aprv_sts = "Raised";
																}

																if($sts==1){
																	$aprv_sts = "Passed";
																}

																if($sts==2){
																	$aprv_sts = "Approved";
																}

																if($sts==0 && $holdstatus==1){
																	$aprv_sts = "Recheck";
																}

                                                                if($sts==3 && $holdstatus==0){
                                                                    $aprv_sts = "Cancelled";
                                                                }
                                                                ?>

																<?php echo $aprv_sts;?>

															</td>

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
											}?>

										</tbody>

									</table>

								</div>

							</div>

						</fieldset>

                    <?php

					}?>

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


                //$(".msgalrt").show().delay(2500).fadeOut();

                $('.msgalrt').delay(2500).fadeOut();


                //$('#detailslink').click(function(){

                    var hidoptrno = $("#hid_operatorid").val();
                    $.ajax({
                        url:"operator_payment/ajaxprojdetails.php",
                        data:{optrno:hidoptrno},
                        type:'GET',
                        success:function(resp){
                            $('#loandlsdiv').html(resp);
                        }
                    });
                //});

            });

        </script>

    </body>

</html>