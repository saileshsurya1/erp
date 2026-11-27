<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<?php require_once('PHPMailer/PHPMailer_v5.1/class.phpmailer.php');?>

<?php 
if(isset($_POST['sbmtenqry'])){

	$followup_id = $_POST['followup_id'];

	$followup_msg = mysqli_real_escape_string($con, $_POST['follow_msg']);

	$new_follow_date = $_POST['new_follow_date'];

	$f_status = $_POST['status'];

	$created_on = date('Y-m-d H:i:s');

	$sql = mysqli_query($con, "INSERT INTO hr_call_tracking_followup(follow_up_id,remark,new_followup_dt,created_on,followup_status,status)VALUES('$followup_id','$followup_msg','$new_follow_date','$created_on','$f_status','1')");

	if($sql){
		$insqry = mysqli_query($con, "UPDATE hr_call_tracking SET is_shortlisted = '$f_status' WHERE id=".$followup_id);
	}

	if($sql){
		$msg = "Updated Follow Up Added Successfully ";
	}

	else{ 
		$msg = "Follow Up Already Added";
	}
}

if(isset($_GET['mailid'])){

	$sql_qry = mysqli_query($con, "SELECT * FROM `hr_call_tracking` WHERE `id`=".$_GET['mailid']);

	$ftch = mysqli_fetch_object($sql_qry);

	$to = $ftch->email; 

	//$id = $ftch->id;

	$from = 'noreply@groupsurya.co.in'; // Consta

	$from_name = 'Surya International';

	$subject = 'CV shortlisting from Surya International.';

	//$cc_email_id = 'pani.prabhat0@gmail.com';

	$mesg = file_get_contents('calltrack_mail_format.php');

	$query = mysqli_query($con,"SELECT x.lname,y.* , z.fullname, w.dept_name FROM `hr_job_description` y , `hr_call_tracking` h , `hr_location` x , mstr_emp z ,hr_department w WHERE y.jdno = h.jd_no AND y.job_loc = x.id AND y.rept_per = z.id AND y.department=w.id AND x.status='1' AND h.id=".$_GET['mailid']);

	$fetch = mysqli_fetch_object($query);

	$cp  =  $fetch->comp_prfl;

	$jrn = $fetch->jrno;

	$jdn = $fetch->jdno;

	$jt  =  $fetch->job_title;

	$sal =  $fetch->salary;

	$exp =  $fetch->experience;

	$cdt =   $fetch->created_on; 

	$qlifctn = $fetch->qualification;

	$rept_to = $fetch->fullname;

	$dept    = $fetch->dept_name;

	$shftym  = $fetch->shift_time;

	$hlvl    = $fetch->hier_lev;

	$jloctn  = $fetch->lname;

	$industry  = $fetch->industry;

	$expertise = $fetch->expertise;

	$trvl_req  =  $fetch->travl_reqmt;

	$traing_period = $fetch->train_period; 

	$onsite_duty   = $fetch->onsite_duty;

	$reloctn       = $fetch->relocation;

	$prefred_sectr   = $fetch->pref_compn;

	$sender_name = $_SESSION['ERP_SESS_FULLNAME'];

	$unq = $fetch->unique_id;

	$qry = mysqli_query($con , "SELECT y.`created_on` FROM `hr_call_tracking` h,`hr_job_description` y WHERE h.jd_no=y.jdno AND y.unique_id = '$unq' AND y.status = '1'AND h.id =". $_GET['mailid']);					 

	$fetch1 = mysqli_fetch_object($qry);

	$jd_date = $fetch1->created_on;


	$unq = $fetch->unique_id;

	$q = mysqli_query($con , "SELECT y.goal_name FROM `hr_call_tracking` h, `hr_job_goal` y WHERE y.unique_id = '$unq' AND y.status = '1'AND h.id =". $_GET['mailid']);


	while ($rows = mysqli_fetch_array($q)){
		$goals[] = $rows['goal_name'];
		$imp = implode(' | ', $goals);
	}

	$r = mysqli_query($con , "SELECT y.skill_name FROM `hr_call_tracking` h, `hr_job_skill` y WHERE y.unique_id = '$unq' AND y.status = '1'AND h.id =". $_GET['mailid']);

	while ($rows = mysqli_fetch_array($r)) {
		$skills[] = $rows['skill_name'];
		$imp1 = implode(' | ', $skills);
	}

	$s = mysqli_query($con , "SELECT y.role_name FROM `hr_call_tracking` h, `hr_job_role` y WHERE y.unique_id = '$unq' AND y.status = '1'AND h.id =". $_GET['mailid']);

	while ($rows = mysqli_fetch_array($s)) {
		$roles[] = $rows['role_name'];
		$imp2 = implode(' | ', $roles);
	}

	$mesg = str_replace("#ROLE",$imp2,$mesg);

	$mesg = str_replace("#SKILL",$imp1,$mesg);

	$mesg = str_replace("#GOAL",$imp,$mesg);	

	$mesg = str_replace("#PROFILE",$cp,$mesg);

	$mesg = str_replace("#JRNO",$jrn,$mesg);

	$mesg = str_replace("#JDNO",$jdn,$mesg);

	$mesg = str_replace("#JTITLE",$jt,$mesg);

	$mesg = str_replace("#SALARY",$sal,$mesg);

	$mesg = str_replace("#EXPERIENCE",$exp,$mesg);

	$mesg = str_replace("#CDATE",$cdt,$mesg);

	$mesg = str_replace("#QUALIFICATION",$qlifctn,$mesg);

	$mesg = str_replace("#REPORTINGP",$rept_to,$mesg);

	$mesg = str_replace("#DEPARTMENT",$dept,$mesg);

	$mesg = str_replace("#SHFTYM",$shftym,$mesg);

	$mesg = str_replace("#HIERARCHY",$hlvl,$mesg);

	$mesg = str_replace("#JLOCATION",$jloctn,$mesg);

	$mesg = str_replace("#INDUSTRY",$industry,$mesg);

	$mesg = str_replace("#EXPERTISE",$expertise,$mesg);

	$mesg = str_replace("#TRAVELREQ",$trvl_req,$mesg);

	$mesg = str_replace("#TRAININGP",$traing_period,$mesg);

	$mesg = str_replace("#ONSITEDUTY",$onsite_duty,$mesg);

	$mesg = str_replace("#RELOCATION",$reloctn,$mesg);

	$mesg = str_replace("#PSECTOR",$prefred_sectr,$mesg);

	$mesg = str_replace("#NAMES",$sender_name,$mesg);

	$mesg = str_replace("#JDDATE",$jd_date,$mesg);

	$sql_qry1 = mysqli_query($con, "SELECT * FROM `hr_call_tracking` WHERE `is_mail_sent` = 'Pending' AND `id`=".$_GET['mailid']);

	$ftch1 = mysqli_fetch_object($sql_qry1);

	if($ftch1){

      	$smtpmailer =  'smtpmailer';

      	$smtpmailer = function ($from,$to, $from_name, $subject, $mesg){

			global $msg;

			$mail = new PHPMailer();

			$mail->IsSMTP();

			$mail->SMTPDebug = 1;

			$mail->SMTPAuth = true;

			$mail->SMTPSecure = 'ssl';

			$mail->Host = 'mail.groupsurya.co.in';

			$mail->Port = 465;

			$mail->Username = 'noreply@groupsurya.co.in';

			$mail->Password = 'C$-3X~;byihR';   

			$mail->WordWrap = 30; // set word wrap to 50 characters // break to new line after 50 characters.

			$mail->IsHTML(true);

			$mail->From = $from;

			$mail->FromName = $from_name;

			$mail->Sender=$from; // indicates ReturnPath header

			$mail->AddReplyTo($from, $from_name); // indicates ReplyTo headers

			$mail->Subject = $subject;

			$mail->Body = $mesg;

			$mail->AddCC('hr@groupsurya.co.in');

			$mail->AddAddress($to);

			if(!$mail->Send()){
			  $msg = 'Mail error: '.$mail->ErrorInfo;
			  return true;
			}

			else{
			  $msg = 'Mail sent successfully!';
			  //echo $message;
			  return false;
			}
    	};

	   $smtpmailer($from, $to, $from_name, $subject, $mesg);
	   $updtsqry = mysqli_query($con, "UPDATE hr_call_tracking SET is_mail_sent = 'Sent' WHERE id=".$_GET['mailid']);
	}
}?>

<!DOCTYPE html>

<html lang="en">

	<head>

		<meta charset="utf-8">

	    <meta http-equiv="X-UA-Compatible" content="IE=edge">

	    <meta name="viewport" content="width=device-width, initial-scale=1">

	    <title>Manage Call Tracking: Suryam Group</title>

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

	    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

	    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

	    <!--[if lt IE 9]>

	    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

	    <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

	    <![endif]-->

		<!-- jQuery -->

		<!--<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.8.3/jquery.js"></script>-->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../js/bootstrap.min.js"></script>

		<!-- DATETIMEPICKER CDNs -->

		<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

		<link rel="stylesheet" href=

		"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

		<!-- DATETIMEPICKER CDNs -->

		<link rel="shortcut icon" href="../images/favicon.png" />

		<!--Clock-->

		<script src="../js/clock.js" type="text/javascript"></script>

		<!--//Clock-->

		<script>
			$(document).ready(function() { 
			  startclock ();
			});
		</script>

		<script>
		  	if ( window.history.replaceState ) {
		        window.history.replaceState( null, null, window.location.href );
		    }
		</script>

		<script>
		    $(function () {
		        $('#datepicker1').datetimepicker({
		          format:'YYYY-MM-DD',
		        });
		    });
		</script>

		<script>
		    $(function () {
		        $('#datepicker2').datetimepicker({
		          format:'YYYY-MM-DD',
		        });
		    });
		</script>

		<script type="text/javascript">
		    $(function () {
		        $("#cltrackselect").change(function () {
		            if ($(this).val() !== "") {
		                $("#cltrckfname").show();
		            } else {
		                $("#cltrckfname").hide();
		            }
		        });
		    });
		</script>

		<script type="text/javascript">
		    $(function () {
		        $("#cltrackselect").change(function () {
		            if ($(this).val() !== "") {
		                document.getElementById("submitdt").style.position = "absolute";
		            } 
		        });
		    });
		</script>
	</head>

	<body>

	    <div id="wrapper">
		   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
			   <?php require_once('../header.php'); // include Header Portion ?>
			   <?php require_once('../menu.php'); // include Menu Portion ?>
		    </nav>

        	<div id="page-wrapper">

	            <div class="row">
	               	<div class="col-lg-12">
	                    <h4 class="page-header">Manage Call Tracking</h4>
	                </div>

				   <?php //if(isset($_GET['mailid']) && isset($message)) { echo $message; } ?>
	               <?php if(isset($msg)) { echo $msg; } ?>
	            </div>

            	<div class ="row">

            		<div class="col-lg-12">

						<div class="panel panel-default">
							<div class="panel-heading" style="height: 70px;">
								<div class="col-lg-12">
									<div class="col-lg-3">
										<button onClick='javascript:location.href="caltracking.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD CALL TRACKING</button>
									</div>		

									<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-12">
											<form name='search' method='get'>
												<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
													<select name='colname' class="form-control" id="cltrackselect">
													    <option value="">--Select--</option>
														<option value="jd_no">JD No.</option>
														<option value="job_title">Job Title</option>
														<option value="name">Name</option>
														<option value="contact">Contact</option>
														<option value="is_shortlisted">Status</option>
														<option value="is_mail_sent">Mail Sending(Pending/Sent)</option>
														<option value="inserted_by">Entered By</option>
													</select>
							 					</div>

							 					<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" id="cltrckfname" style="display:none;">
													<input type='text' name='fname' id="fname"  class="form-control" placeholder='Search' autocomplete='off'>
							 					</div>

												<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
													<div class='input-group date' id='datepicker1'>																	
														<input type="text" name="frmdate" id="frmdate" placeholder="From Date" class="form-control" autocomplete="off" placeholder="From Date">
														<span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
													</div>
												</div>

												<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
													<div class='input-group date' id='datepicker2'>																	
														<input type="text" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off" placeholder="To Date">
														<span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
													</div>
												</div>

												<div>
													<input name="submitdt" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs"/>
												</div>
											</form>

											<?php
											if(isset($_GET['colname']) || isset($_GET['fname']) || isset($_GET['frmdate']) || isset($_GET['todate']))
											{?>
												<span><button onClick='javascript:location.href="caltracking_list.php"' class="btn btn-primary btn-xs">Refresh</button></span>
											<?php 
											}?>
										</div>
									</div>
								</div>
							</div>

							<!-- panel heading ends-->

							<div class="panel-body">
								<div class="table-responsive">
								 	<table class="table table-striped">
								 		<thead> 
											<tr> 
												<th>#</th>
												<th>Date</th>
												<th>Name</th>
												<th>JD No.</th>
												<th>Job Title</th>	
												<th>Experience</th>							
												<th>Location</th>
												<th>Contact</th>
												<th>Email</th>
												<th>Entered By</th>
												<th>Status</th> 
												<th>Operation</th>
											</tr>
										</thead> 

										<tbody>
											<?php 

											// pagination
											$query = mysqli_query($con , "SELECT COUNT(*) AS num FROM hr_call_tracking WHERE status ='1'");
											$pages = mysqli_fetch_array($query);
											$pages = $pages['num'];

											$limit = 10;

											if (isset($_GET['page'])){
											  	$page = $_GET['page'];
											}

											else{
											  	$page = 0;
											}

  											if($page) 
        										$start = ($page - 1) * $limit;
    										else
        										$start = 0;

										    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.

										    $prev = $page - 1;                          // Previous page is page - 1


											$first_number = $prev+1;                    // Mid Portion 

											$showing_limit = $first_number+2;           // Pagination

										    $next = $showing_limit + 1;            		// Next page is page + 1

										    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

										    $last_number = $lastpage-2;

										    $pagination = "";

										    if($lastpage > 1)
										    {   
										        $pagination .= "<div class=\"pagination\">";

												// Previous button

										        if ($page > 1){
													$pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
													$pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
												}

										        else{
										            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
										            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;";
												}



												if($page > $last_number){
													for($i = $last_number; $i <= $last_number+2; $i++){
										                $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
													}
										        }

												else{
												    for($i = $first_number; $i <= $showing_limit; $i++){
										                $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
													}
												}

										        // Next button

										        if ($page < $last_number){
										            $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
												    $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
												}

										        else{
										            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
												    $pagination.= "<span class=\"disabled\">Last »|</span>";
												}

											   	$pagination.= "</div>\n";       
										    }

    										if(isset($_GET['submitdt'])) // For Search
							                {
										        if(isset($_GET['colname'])) { $select = mysqli_real_escape_string($con,$_GET['colname']); } // Prevent SQL-Injection

												if(isset($_GET['fname'])) { $field_name  = mysqli_real_escape_string($con,trim($_GET['fname'])); } // Prevent SQL-Injection

												if(isset($_GET['frmdate'])) { $frmdate   = $_GET['frmdate']; } 

												if(isset($_GET['todate'])) { $todate   = $_GET['todate']; } 

												$whr="";

										  		if(isset($select) && $select!== "" && isset($field_name) && $field_name!== ""){
										  			if($select!=='inserted_by'){
										  				$whr .= "AND `$select` LIKE '%$field_name%' "; 
										  			}
										  			if($select=='inserted_by'){
										  				$search = mysqli_query($con,"SELECT `id` FROM `mstr_emp` WHERE `fullname` LIKE '%$field_name%'");
														$getdata = $fetchdata = mysqli_fetch_object($search);
														$empid = $getdata->id;

														$whr .= "AND `$select`='$empid' ";
										  			}
												}
												if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
													$whr .= "AND `created_on` BETWEEN '".$frmdate."' AND '".$todate."' "; 
												}

												$result = mysqli_query($con,"SELECT * FROM `hr_call_tracking` WHERE `status`='1' ". $whr ." ");	
											}

				 							else // For Normal
				  							{
												$result = mysqli_query($con,"SELECT * FROM `hr_call_tracking` WHERE `status`='1' ORDER BY id DESC limit $start,$limit");
				  							}

				  							//echo $result;

											$total_results = mysqli_num_rows($result);

											if($total_results == 0) // Set For Record Not Found 
											{
												$Error_message = "NO RECORDS FOUND.";
											}

											$i = $start;

				    						while($fetch = mysqli_fetch_object($result))
				    						{?>
												<tr>
													<td><?php echo $i; ?></td> 
													<td><?php echo $fetch->created_on;  ?></td>
													<td><?php echo $fetch->name; ?></td> 
													<td><?php echo $fetch->jd_no; ?></td>
													<td><?php echo $fetch->job_title; ?></td>
													<td><?php echo $fetch->experience; ?></td>
													<td><?php echo $fetch->location; ?></td>
													<td><?php echo $fetch->contact; ?></td>	
													<td><?php echo $fetch->email; ?></td>
													<td>
														<?php 
														$inserted_by = $fetch->inserted_by;

														if($inserted_by !="0"){
															$sqlEmpName = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE id='$inserted_by'");
															$getEmpName = mysqli_fetch_object($sqlEmpName);
	                          								$EmpFullName = $getEmpName->fullname;
	                          							}
	                          							else{
	                          								$EmpFullName = "Not Available";
	                          							}
                          								echo $EmpFullName;
														?>
													</td>

													<td><?php echo $fetch->is_shortlisted;?></td>

													<td>
														<a href="caltracking_view.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

														<button id="follow_up<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Follow Up</strong></button>

														<div style="padding-top:2px;">
															<?php 
															if($fetch->is_mail_sent == 'Sent'){ ?>
																<button id="smail<?php echo $fetch->id; ?>" class="btn btn-success btn-xs"><strong>Mail Sent Successfully</strong></button>
															<?php 
															}
															else{?>
																<a href="caltracking_list.php?mailid=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Send Mail</b></a>
															<?php }?>
														</div>
													</td>
												</tr>

												<script>
													$(document).ready(function(){
														$("#showdetail<?php echo $fetch->id; ?>").hide();
													    $("#follow_up<?php echo $fetch->id; ?>").click(function(){
													        $("#showdetail<?php echo $fetch->id; ?>").show();
													    });

													    $("#cmessage<?php echo $fetch->id; ?>").click(function(){
													        $("#showdetail<?php echo $fetch->id; ?>").hide();
													    });
													});
												</script>

												<script>
												    $(function () {
												        $('#datepicker3<?php echo $fetch->id; ?>').datetimepicker({
												          format:'YYYY-MM-DD',
														  widgetPositioning: { horizontal: 'left', vertical: 'bottom'}
														});
												    });
												</script>

												<script>
													$(document).ready ( function () {
													    $("#smail<?php echo $fetch->id; ?>").click(function () {
													       alert("The Email has already been Sent!");
													    });
													});
												</script>

												<tr> 
													<td colspan='12'>
														<table class="table table-striped" id="showdetail<?php echo $fetch->id; ?>" border='5' bordercolor="darkred">
															<tr>
																<td colspan='6'>
																	<form name="follow_up" method="post">
																	    <input type="hidden" name="followup_id" value="<?php echo $fetch->id; ?>"> 
																		<div class="col-lg-12">
							                                            	<div class="col-lg-4">
							                                             		<div class="form-group">
							                                              			<label for="remark">Remarks</label>
																					<?php 
																					if($fetch->is_shortlisted == 'Shortlisted')
																					{?>
																						<textarea name="follow_msg" id="follow_msg" class="form-control" rows="3" required=""disabled></textarea>
																					<?php 
																					}
																					else{?>
																						<textarea name="follow_msg" id="follow_msg" class="form-control" rows="3" required=""></textarea>
																					<?php 
																					}?>
																				</div>
																	    	</div>

																	    	<div class="col-lg-4">
																		    	<div class="form-group">
																				    <label for="new_follow_date">New Follow Up Date</label>
																					<?php 
																					if($fetch->is_shortlisted == 'Shortlisted')
																					{?>
																						<div class='input-group date' id='datepicker3<?php echo $fetch->id; ?>'>
																							<input type="text" name="new_follow_date" id="new_follow_date" placeholder="YYYY-MM-DD" class="form-control" autocomplete="off" placeholder="Follow Up Date" disabled>
																							<span class="input-group-addon">
																							  <span class="glyphicon glyphicon-calendar"></span>
																							</span>
																						</div>
																					<?php 
																					}
																					else{?>
																						<div class='input-group date' id='datepicker3<?php echo $fetch->id; ?>'>
																							<input type="text" name="new_follow_date" id="new_follow_date" placeholder="YYYY-MM-DD" class="form-control" autocomplete="off" placeholder="Follow Up Date">
																							<span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
																						</div>
																					<?php 
																					}?>
																		    	</div>
																			</div>

																			<div class="col-lg-4">
											                                	<div class="form-group">
											                                    	<label for="e_status">Status</label>

																					<?php 
																					if($fetch->is_shortlisted == 'Shortlisted')
																					{?>

											                                    		<select name="status" id="status"  class="form-control" required="" disabled>
														                                    <option value="">--Select--</option>
														                                    <option value="Shortlisted">Shortlisted</option>
														                                    <option value="Hold">Hold</option>
														                                    <option value="Reject">Reject</option>
																							<option value="Processing">Processing</option>
											                                    		</select>
																					<?php 
																					}
																					else{?>
																				 		<select name="status" id="status"  class="form-control" required="">
														                                    <option value="">--Select--</option>
														                                    <option value="Shortlisted">Shortlisted</option>
														                                    <option value="Hold">Hold</option>
														                                    <option value="Reject">Reject</option>
																							<option value="Processing">Processing</option>
											                                    		</select>
																					<?php 
																					} ?>	
											                                	</div>
											                            	</div>
																		</div>

																		<?php 
																		if($fetch->is_shortlisted == 'Shortlisted')
																		{?>
																			<input type="submit" name="sbmtenqry" id="sbmtenqry" value="Submit" disabled class="btn btn-success mr-2" style="margin-top:5px;">
																		<?php 
																		}
																		else{?>
																			<input type="submit" name="sbmtenqry" id="sbmtenqry" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
																		<?php 
																		}?>
																	</form>
																</td>
															</tr>

															<tr> 
																<th>#</th> 
																	<th>Creation Date</th>
																	<th>Remarks</th> 
																	<th>Follow Up Date</th>
																	<th>Status</th>
																	<th><button id="cmessage<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>
																</th>
															</tr>

															<?php
															$qry_chat = mysqli_query($con, "SELECT * FROM `hr_call_tracking_followup` WHERE `status` = '1' AND `follow_up_id` =". $fetch->id." ORDER BY `id` DESC");
															$p = 1;

															while($fch_chat = mysqli_fetch_object($qry_chat))
															{?>	 
																<tr> 
																	<td><?php echo $p; ?></td> 
																	<td><?php echo $fch_chat->created_on; ?></td>
																	<td ><?php echo $fch_chat->remark; ?></td>
																	<td><?php echo $fch_chat->new_followup_dt; ?></td>
																	<td><?php echo $fch_chat->followup_status; ?></td>
																	<td>&nbsp;</td>												
																</tr> 									
 															<?php 
 															$p++; 
 															}?> 
														</table>
													</td>
												</tr> 
											<?php 
											$i++; 
											} ?>

											<?php // Error Message For Record Not Found.
  											if(isset($Error_message)){
  												echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";
    										}?>
                                        </tbody>
                                    </table>



<?php 
//Displaying Pagination. 
if(!isset($_GET['fname']) && !isset($_GET['frmdate'])){
   echo $pagination;
}?>

   	</div>
</div>

								<!-- /.table-responsive -->

</div>

							<!-- panel body ends-->

                     </div>

                </div>
            </div>

<!-- /row ends here -->

        </div>

        <!-- /#page-wrapper -->

<?php require_once('../footer.php'); ?>

   </div>

<!-- /#wrapper -->

 <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->

    <script src="../js/startmin.js"></script>

</body>
</html>