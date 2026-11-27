<?php require_once('../../auth.php'); ?>

 <!-- authadmin.php Set This Page For Only Admin Accessible --> 

<?php 

    require_once('../../config.php'); 

      require_once('function.php');

    $report = $_SESSION['ERP_SESS_FULLNAME'];

    $prsnid = $_SESSION['ERP_SESS_ID'];

?>

 <?php require_once('../../workflownotif.php'); ?>





<?php 

    if (isset($_GET['uid'])) { // This one for Approval 

        

        $uid = $_GET['uid'];

        $apv_id = $_SESSION['ERP_SESS_ID'];

        $approval_date = date('Y-m-d H:i:s');

        $appupd = mysqli_query($con,"UPDATE `prj_req_approval` SET `approve` = '1', `approved_by` = $apv_id, `approval_date` = '$approval_date' WHERE `unique_id` =".$uid);

        $msg = "Requisition Approved Successfully.";



          //Notification added

        $sql_fetch = mysqli_query($con,"SELECT x.* FROM `prj_requisition` x  WHERE x.`unique_id` = $uid  AND x.`status` = '1' ");

          $fetch = mysqli_fetch_object($sql_fetch);



        $reqno=$fetch->reqno;

        $req_date=$fetch->req_date;

        $placed_by=$fetch->placed_by;



        $new = "SELECT x.*, y.`pname`,y.`ptype` FROM `prj_order` x, `prj_project` y WHERE x.`id` = '$fetch->project_name' AND x.`project_name` = y.`id` AND x.`status` ='1' ";

        $ress = mysqli_query($con,$new);

        $rows = mysqli_fetch_assoc($ress);

        $proj_nm =$rows['pname'];

        $sub_proj_nm = getDtls($con,'spname','prj_subproject','id',$fetch->sp_id);



        $notmsg = "Project Requisition For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $reqno. " and Req date:".$req_date." is Successfully Approved by:".$_SESSION['ERP_SESS_FULLNAME'];

        sendWfnotification($con,$notmsg,$lstid,"Project Requisition",$reqno,'',$placed_by,"project/panel/req_approve.php",$apv_id);



        include_once('Telegram/server/ReqApvTlgrm.php'); // Telegram Notification

    }

    if (isset($_GET['uiid'])) { // This one for Cancel 

        

        $uid = $_GET['uiid'];

        $appupd = mysqli_query($con,"UPDATE `prj_req_approval` SET `approve` = '2' WHERE `unique_id` =".$uid);

       /* $delsite = mysqli_query($con,"DELETE FROM `prj_requisition_sites` WHERE `unique_id` = '$uid'");

        $delsite1 = mysqli_query($con,"DELETE FROM `prj_requisition` WHERE `unique_id` = '$uid'");

        $delsite2 = mysqli_query($con,"DELETE FROM `prj_requisition_bom` WHERE `unique_id` = '$uid'");*/

        $msg = "Requisition Canceled Successfully.";



        //Notification added

        $sql_fetch = mysqli_query($con,"SELECT x.* FROM `prj_requisition` x  WHERE x.`unique_id` = $uid  AND x.`status` = '1' ");

          $fetch = mysqli_fetch_object($sql_fetch);



        $reqno=$fetch->reqno;

        $req_date=$fetch->req_date;

        $placed_by=$fetch->placed_by;



        $new = "SELECT x.*, y.`pname`,y.`ptype` FROM `prj_order` x, `prj_project` y WHERE x.`id` = '$fetch->project_name' AND x.`project_name` = y.`id` AND x.`status` ='1' ";

        $ress = mysqli_query($con,$new);

        $rows = mysqli_fetch_assoc($ress);

        $proj_nm =$rows['pname'];

        $sub_proj_nm = getDtls($con,'spname','prj_subproject','id',$fetch->sp_id);



         $notmsg = "Project Requisition For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $reqno. " and Req date:".$req_date." is Cancelled by:".$_SESSION['ERP_SESS_FULLNAME'];

        sendWfnotification($con,$notmsg,$lstid,"Project Requisition",$reqno,'',$placed_by,"project/panel/req_approve.php",$apv_id);

        //end notification

    }

?>



<?php

    if(isset($_GET['id'])) // Delete query

    {

        $id = $_GET['id'];

        $del="UPDATE `prj_requisition` SET `status`='0' WHERE `id`=".$id;

        $delsql = mysqli_query($con , $del);

        if($delsql) { $delmsg="Report Deleted Successfully."; }

    }

?>





<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Pending Requisition Approval : Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">



        



        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

        <![endif]-->

		

		 <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>



        <!-- Data tables-->

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<!-- // -->



<!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">

		

		<link rel="shortcut icon" href="images/favicon.png" />

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>

    </head>

    <body>



        <div id="wrapper">



            <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../../header.php'); // include Header Portion ?>

               

			   <?php require_once('../../menu.php'); // include Menu Portion ?>

              

            </nav>



            <div id="page-wrapper">

				<div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">Pending Requisition Approvals</h4>

                    </div>

                    <h5><?php 

                    if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }

                ?></h5>

                    <!-- /.col-lg-12 -->

                </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

			<?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>		

					<div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                                <span> 

                                    <a href="req_approve.php" class="btn btn-default btn-md active"><b>EPC Requisitions</b></a>  

                                    <a href="ofc_req_approve.php" class="btn btn-info btn-xs"><b>Office Requisitions</b></a>

                                </span>

                                <span>

                                    <button onClick='javascript:location.href="daily_progress_report.php"' class="btn btn-success btn-xs" style="visibility: hidden;"></button> 

								</span>

								

								<span style="float:right;">

								<!-- <form name='search' method='get'>

									<input type='text' name='project_name' placeholder='Search Name' autocomplete='off' style="width:95px;" required>

									<input type='submit' value='Search' class="btn btn-success btn-xs">

								</form> -->

								</span> 

							<?php if(isset($_GET['project_name']))	{ // Show Only if Search Action Performed ?>

								<span style="float:right; padding-right:10px;">

								<button onClick='javascript:location.href="req_approve.php"' class="btn btn-primary btn-xs">Refresh</button>

								</span> 

							<?php } ?>

								

                            </div>

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped" id="req">

                                        <thead> 

											<tr> 

												<th>Sl.no</th>

                                                <th>Requisition No</th>

                                                 <th>Req Date</th>

                                                 <th>Req Type</th>

                                                <th>Placed By</th>

												<th>Project Name</th>

                                                <th>Sub Project</th>

                                                <th>Billing Milestone</th>

                                                <th>BMS Amount</th>

                                                <th>Status</th>

                                                <th>Placed Date</th>

                                                <th>Operations</th>  

											</tr> 

										</thead> 

                                        <tbody>





<?php

                

                 $appfirstid=array('599');

            

              $appsecondid=array('82','53','288');

            

              $appthirdid=array('1','12');

                if((in_array($prsnid,$appfirstid))){

                    $approve='0';

                }

                if((in_array($prsnid,$appsecondid))){

                    $approve='3';

                }

                if((in_array($prsnid,$appthirdid))){

                    $approve='4';

                }



				if(isset($_GET['project_name'])) // For Search

					{

	        	$project_name = mysqli_real_escape_string($con,$_GET['project_name']);

                

			   	$result = mysqli_query($con,"SELECT x.*,y.fullname,z.pname,c.spname,d.sub_bms,d.`alias_name`,a.`approve` FROM `prj_requisition` x, `mstr_emp` y, `prj_project` z, `prj_req_approval` a, `prj_order` b,`prj_subproject` c, `prj_sub_bms` d WHERE z.`pname` LIKE '%$project_name%' AND x.unique_id = a.unique_id AND a.approve = '$approve' AND x.placed_by = y.id AND x.project_name = b.id AND b.project_name = z.id AND x.sp_id = c.id AND x.sub_work = d.id AND x.`project_type` = 'EPC' AND x.status='1'");

					}

				else // For Normal

					{

                        

                        $test = "SELECT x.*,y.fullname,z.pname,c.spname,d.sub_bms,d.`alias_name`,a.`approve` FROM `prj_requisition` x, `mstr_emp` y, `prj_project` z, `prj_req_approval` a, `prj_order` b, `prj_subproject` c, `prj_sub_bms` d WHERE x.unique_id = a.unique_id AND a.approve = '$approve' AND x.placed_by = y.id AND x.project_name = b.id AND b.project_name = z.id AND x.sp_id = c.id AND x.sub_work = d.id AND x.`project_type` = 'EPC' AND x.status='1'";



                        $result = mysqli_query($con,$test);

                        

                 // Modified later



                // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");

                // $fetchp=mysqli_fetch_object($resultp);

				

				}

					

		

	 

$i=1; 

    while($fetchp=mysqli_fetch_object($result))

	    {

?>

            <tr <?php if($fetchp->req_type=='Manually' || $fetchp->req_type=='Additional') { echo "style='background-color:#ff6f005e;'"; }?>>

				<td><?php echo $i; ?></td> 

                <td><?php echo $fetchp->reqno; ?></td>

                <td><?php echo $fetchp->req_date; ?></td>

                <td>

                  <?php

                    $req_type = $fetchp->req_type;

                     if($req_type == 'Additional'){

                      echo "<b style='color:red;'>Additional</b>";

                    }

                    else if($req_type == 'Manually'){

                      echo "<b style='color:red;'>Loose</b>";

                    }else{

                      echo $req_type;

                    }

                  ?>

                </td>

                <td><?php echo $fetchp->fullname; ?></td>

				<td><?php echo $fetchp->pname; ?></td>

                <td><?php echo $fetchp->spname; ?></td>

                <td><?php echo $fetchp->sub_bms." (". $fetchp->alias_name.")"; ?></td>

                <td><?php 

                $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_material` y WHERE x.`unique_id` ='$fetchp->unique_id' AND x.`material_name` = y.`id` AND x.`status`='1'");

                  $tftch = mysqli_fetch_object($sql_fetchs);

                                               echo $tftch->tlvlu;

                 ?></td>

                <td>

                       <?php if($fetchp->approve==0){echo'Pending at <b>Pintu Biswas </b>';}

                            elseif($fetchp->approve==1){echo'Final Approved';}

                            elseif($fetchp->approve==3){echo'1st satge Approved. Pending at <b>Vishwajeet Kumar,Sumit kumar</b>';}

                            elseif($fetchp->approve==4){echo'2nd stage Approved. Pending at <b>Kamlesh K Singh ,Akhilesh Kumar Singh</b>';}

                            elseif($fetchp->approve==5){echo'Recheck';}

                       else{echo'Cancelled';} 

                       ?>

                     </td>

                <td><?php echo $fetchp->created_on; ?></td>

				<td>

                    <a href="view_requisition.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

    <?php 

      $prjID = array("1","12","316"); // Setting Up the user id's who gonna access this.



      if (in_array($_SESSION['ERP_SESS_ID'], $prjID)) {

    ?>

                    <!-- <a href="?uid=<?php //echo $fetchp->unique_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');"><b>Approve</b></a> -->

    <?php } ?>

                    <!-- <a href="?uiid=<?php //echo $fetchp->unique_id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Cancel?');"><b>Cancel</b></a> -->

                    <!-- <a href="edit_receipt.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->

				    <!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->

				</td>

			</tr> 

<?php $i++; } ?>

<?php // Error Message For Record Not Found.

  if(isset($Error_message))

    {

  echo "<tr align='center'><td colspan='8'> $Error_message </td></tr>";

    }

?>

                                        </tbody>

                                    </table>



                                </div>

                                <!-- /.table-responsive -->

                            </div>

                            <!-- /.panel-body -->

                        </div>

                        <!-- /.panel -->

                    </div>							

				 <!-- //Body Ends Here -->    	

                </div>

                <!-- /.row -->

            </div>

            <!-- /#page-wrapper -->

        <?php require_once('../../footer.php'); ?> 

        </div>

        <!-- /#wrapper -->

<script>

    $(document).ready(function(){

        $('#req').DataTable();

    });

</script>

       



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>

