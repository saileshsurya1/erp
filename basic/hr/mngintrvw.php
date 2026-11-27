<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('PHPMailer/PHPMailer_v5.1/class.phpmailer.php');?>


<?php
	
	/*if(isset($_POST['submit_btn1'])){ 
	
		$uid = $_POST['uid'];
		$intrvw_date = $_POST['intrvw_dt'];
		$intrvw_time = $_POST['intrvw_time'];
		$created_on = date('Y-m-d H:i:s');
		$mail_sent = "Pending";
		$is_reschedule="yes";
		 
		//$sql_qry1 = mysqli_query($con, "SELECT * FROM `hr_cv_intrvw_schedule_yes` WHERE `is_mail_sent` = 'Sent' AND `unique_id`= '$uid'");
	    //$ftch1 = mysqli_fetch_object($sql_qry1); 
		$qryupd1 = "UPDATE `hr_cv_intrvw_schedule_yes` SET `is_reschedule`='$is_reschedule' WHERE `unique_id` = $uid AND `is_mail_sent` = 'Sent' ";

		$updqry1 = mysqli_query($con,$qryupd1);
		
		
		$qryupd = "UPDATE `hr_cv_intrvw_schedule_yes` SET `unique_id`='$uid',`intrvw_date`='$intrvw_date',`intrvw_time`='$intrvw_time',`created_on`='$created_on',`status`='1', `is_mail_sent`='$mail_sent' WHERE `unique_id` = $uid ";

		$updqry = mysqli_query($con,$qryupd);
	
	if($updqry){
		 $msg="Interview Schedule Updated Successfully."; 
		$qryupd1 = "UPDATE `hr_cv_shortlisting_format` SET `intrvw_schedule` = 'Yes' WHERE `unique_id` = $uid";
		$updqry1 = mysqli_query($con,$qryupd1);
		
		
  $delete_qry = mysqli_query($con , "DELETE from `hr_cv_intrvw_schedule_yes_persons` where `unique_id`='$uid'"); 
		
  $num_results1 = count($_POST['prsn']);
  
  for($i=0;$i<$num_results1 ; $i++)

	{

		$unique_id = $_POST['uid'];

		$prsn_name = mysqli_real_escape_string($con,$_POST['prsn'][$i]);

		$insc = mysqli_query($con , "INSERT INTO hr_cv_intrvw_schedule_yes_persons(person_name,unique_id,created_on,status) VALUES('$prsn_name','$unique_id','$created_on','1')");

	}
		
	}	
	}*/
	
	/*if(isset($_POST['remarksubmit'])){ 
		$row_id = $_POST['row_id'];
		$remark = $_POST['message'];
		$created_on = date('Y-m-d H:i:s');
		 
		$sqlremark = mysqli_query($con, "INSERT INTO  hr_cv_intrvw_schedule_hold(remark,row_id,created_on,status)VALUES('$remark','$row_id','$created_on','1')");

	if($sqlremark){
		$msg="Hold Remark Updated Successfully."; 
		$remarkqryupdt = "UPDATE `hr_cv_shortlisting_format` SET `intrvw_schedule` = 'Hold' WHERE `row_id` = $row_id";
		$updqry2 = mysqli_query($con,$remarkqryupdt);
	}
	}
	
	
	if(isset($_POST['remsubqry'])){ 
		$row_id = $_POST['row_rem_id'];
		$rem_dt = $_POST['rem_date'];
		$rem_time = $_POST['rem_timing'];
		$created_on = date('Y-m-d H:i:s');
		 
		$sqlreminder = mysqli_query($con, "INSERT INTO  hr_cv_intrvw_schedule_remind(row_id,rem_date,rem_time,created_on,status)VALUES('$row_id','$rem_dt','$rem_time','$created_on','1')");

	if($sqlreminder){
		$msg="Reminder Data Updated Successfully."; 
		$reminderkqryupdt = "UPDATE `hr_cv_shortlisting_format` SET `intrvw_schedule` = 'Reminder' WHERE `row_id` = $row_id";
		$updqry3 = mysqli_query($con,$reminderkqryupdt);
	}
	}

//for mail sending to candidate on scheduled data, time an persons.	

	if(isset($_GET['mailid'])){
		//echo "hey"; exit();
	  $sql_qry = mysqli_query($con, "SELECT x.email_id, x.per_name, y.* FROM `hr_cv_shortlisting_format` x, `hr_cv_intrvw_schedule_yes` y WHERE x.unique_id = y.unique_id AND `row_id`=".$_GET['mailid']);
	  $ftch = mysqli_fetch_object($sql_qry);
	  $to = $ftch->email_id; 
	  //$id = $ftch->id;
	  //echo $to; exit();
	  $from = 'noreply@groupsurya.co.in'; // Consta
	  
      $from_name = 'Surya International';
	  
	  if($ftch->is_reschedule == 'yes'){
      $subject = 'CV shortlisting for 1st round interview[Rescheduled]';
	  } else {
		  $subject = 'CV shortlisting for 1st round interview';
	  }
	  
	  //$cc_email_id = 'pani.prabhat0@gmail.com';
	  
	  $mesg = file_get_contents('cvshortlisting_mail_format.php');
	  
						 $name = $ftch->per_name;
						 $intrvw_date = $ftch->intrvw_date;
						 $intrvw_time = $ftch->intrvw_time;
						 $sender_name = $_SESSION['ERP_SESS_FULLNAME'];
						 $unq = $ftch->unique_id;
						 $s = mysqli_query($con , "SELECT y.* FROM `hr_cv_intrvw_schedule_yes_persons` y WHERE y.unique_id = '$unq' AND y.status = '1'");
						 
						 while ($rows = mysqli_fetch_array($s)) {
							$prsns[] = $rows['person_name'];
							$imp2 = implode(' | ', $prsns);
						}
						 $mesg = str_replace("#NAME",$name,$mesg);
						 $mesg = str_replace("#INTDATE",$intrvw_date,$mesg);
						 $mesg = str_replace("#INTTIME",$intrvw_time,$mesg);	
						 $mesg = str_replace("#PERSONS",$imp2,$mesg);
						 $mesg = str_replace("#SENDERNAME",$sender_name,$mesg);
						 
						
						
						 
	$sql_qry1 = mysqli_query($con, "SELECT * FROM `hr_cv_intrvw_schedule_yes` WHERE `is_mail_sent` = 'Pending' AND `unique_id`= '$unq'");
	$ftch1 = mysqli_fetch_object($sql_qry1);
	if($ftch1){
      $smtpmailer =  'smtpmailer';
      $smtpmailer = function ($from,$to, $from_name, $subject, $mesg)
      {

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
		  $mail->AddCC('pani.prabhat0@gmail.com');
		  $mail->AddAddress($to);
          

          if(!$mail->Send())
          {
              $msg = 'Mail error: '.$mail->ErrorInfo;
              return true;
			  header("Location:mngcv.php");exit;
          }
          else
          {
              $msg = 'Mail sent successfully!';
              //echo $message;
              return false;
          }
       

    };
    //echo $unq;
  
   $smtpmailer($from,$to, $from_name ,$subject, $mesg);
   $updtsqry = mysqli_query($con, "UPDATE `hr_cv_intrvw_schedule_yes` SET is_mail_sent = 'Sent' WHERE unique_id='$unq'");
   //header("Location:mngcv.php");
}
else{
	header("Location:mngcv.php");
}
}*/
	
	
	
	
?>

<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Manage Interview Process: Suryam Group</title>

		<style>
		#abd:active {
			background: red !important;
			}
		</style>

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

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../js/bootstrap.min.js"></script>
		

		

		<link rel="shortcut icon" href="../images/favicon.png" />
		

<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->
<!-- DATETIMEPICKER CDNs -->
		<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
		<link rel="stylesheet" href=
		"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
		<!-- DATETIMEPICKER CDNs -->
		
<script>
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>		
		

<script>

$(document).ready(function() { 

  startclock ();

});

</script>

<script type="text/javascript">
    $(function () {
        $("#intrvw_type").change(function () {
			$("#intrvw1").prop('checked', false);
			$('#cvshrtlst_1strnd').html('');
			//alert("hi smit");
            if ($(this).val() !== "" && $(this).val() !== "walkintrvw") {
                $("#showradiobtn").show();
				
				//$("#intrvw1").prop('checked', false);
            }
            else if($(this).val() == "walkintrvw"){
					window.location = "mngwalkinintvw.php";
			}			
			
			else {
                $("#showradiobtn").hide();
            }
			
        });
    });
</script>

<script>
	$(document).ready(function() {
	$("[id='intrvw1']").click(function(){
	var slctval = document.getElementById("intrvw_type").value;
            if(($(this).val() == "fromcv") && (slctval == "1strnd")){		
			$.ajax({
            url:"mngintrvw_1strnd.php",
            type:'GET',
            success:function(data) {
              $('#cvshrtlst_1strnd').html(data);
            }
			});
			}
	});
	});
</script>

<script>
	$(document).ready(function() {
	$("[id='intrvw1']").click(function(){
	var slctval = document.getElementById("intrvw_type").value;
            if(($(this).val() == "frmwalkin") && (slctval == "1strnd")){		
			$.ajax({
            url:"mngintrvw_1strnd_walkin.php",
            type:'GET',
            success:function(data) {
              $('#cvshrtlst_1strnd').html(data);
            }
			});
			}
	});
	});
</script>
<script>
	$(document).ready(function() {
	$("[id='intrvw1']").click(function(){
	var slctval = document.getElementById("intrvw_type").value;
            if(($(this).val() == "fromcv") && (slctval == "2ndrnd")){		
			$.ajax({
            url:"mngintrvw_2ndrnd_cvshrtlist.php",
            type:'GET',
            success:function(data) {
              $('#cvshrtlst_1strnd').html(data);
            }
			});
			}
	});
	});
</script>

<script>
	$(document).ready(function() {
	$("[id='intrvw1']").click(function(){
	var slctval = document.getElementById("intrvw_type").value;
            if(($(this).val() == "frmwalkin") && (slctval == "2ndrnd")){		
			$.ajax({
            url:"mngintrvw_2ndrnd_walkin.php",
            type:'GET',
            success:function(data) {
              $('#cvshrtlst_1strnd').html(data);
            }
			});
			}
	});
	});
</script>

<script>
	$(document).ready(function() {
	$("[id='intrvw1']").click(function(){
	var slctval = document.getElementById("intrvw_type").value;
            if(($(this).val() == "fromcv") && (slctval == "3rdrnd")){		
			$.ajax({
            url:"mngintrvw_3rdrnd_cvshrtlist.php",
            type:'GET',
            success:function(data) {
              $('#cvshrtlst_1strnd').html(data);
            }
			});
			}
	});
	});
</script>
<script>
	$(document).ready(function() {
	$("[id='intrvw1']").click(function(){
	var slctval = document.getElementById("intrvw_type").value;
            if(($(this).val() == "frmwalkin") && (slctval == "3rdrnd")){		
			$.ajax({
            url:"mngintrvw_3rdrnd_walkin.php",
            type:'GET',
            success:function(data) {
              $('#cvshrtlst_1strnd').html(data);
            }
			});
			}
	});
	});
</script>

<script>
	$(document).ready(function() {
	$("[id='intrvw1']").click(function(){
	var slctval = document.getElementById("intrvw_type").value;
            if(($(this).val() == "fromcv") && (slctval == "holdreject")){		
			$.ajax({
            url:"mngintrvw_hold_reject_cvshrtlist.php",
            type:'GET',
            success:function(data) {
              $('#cvshrtlst_1strnd').html(data);
            }
			});
			}
	});
	});
</script>

<script>
	$(document).ready(function() {
	$("[id='intrvw1']").click(function(){
	var slctval = document.getElementById("intrvw_type").value;
            if(($(this).val() == "frmwalkin") && (slctval == "holdreject")){		
			$.ajax({
            url:"mngintrvw_hold_reject_walkin.php",
            type:'GET',
            success:function(data) {
              $('#cvshrtlst_1strnd').html(data);
            }
			});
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

                    <div id="headr"><h4 class="page-header">Manage Interview</h4></div>
					<div id="headr1" style="display:none;"><h4 class="page-header">Manage Interview(1st Round)</h4></div>
					<div id="headr2" style="display:none;"><h4 class="page-header">Manage Interview(2nd Round)</h4></div>
					<div id="headr3" style="display:none;"><h4 class="page-header">Manage Interview(3rd Round)</h4></div>
					<div class="col-lg-6" style="padding-bottom:7px;">
					<select name="intrvw_type" id="intrvw_type" class="form-control">
                                        <option value="">--Select Interview Type--</option>
                                        <option value="1strnd">1st Round</option>
                                        <option value="2ndrnd">2nd Round</option>
                                        <option value="3rdrnd">3rd Round</option>
										<option value="holdreject">Hold/Reject</option>
                                        <option value="walkintrvw">Walkin Interview Tracker</option>
                    </select>
                 
					</div>
					
                    </div>
					<div class="col-lg-12" id="showradiobtn" style="display:none;">
					<div class="col-lg-8" style="padding-bottom:7px;">
					<div class="col-lg-4">
					<input type="radio" id="intrvw1" name="chkoption" value="fromcv">
					<label for="cvshrtlist">From cv shortlist</label><br>
					</div>
					<div class="col-lg-4">
					<input type="radio" id="intrvw1" name="chkoption" value="frmwalkin">
					<label for="frmwalking">From walkin</label><br>
					</div>
					</div>
					</div>

                    <!-- /.col-lg-12 -->
				<?php if(isset($msg)) { echo $msg; } ?>
				
            </div>
			
			<div id="walkin_1strnd" style="display:none;">wwww1</div>
			<div id="walkin_2ndrnd" style="display:none;">wwww2</div>
			<div id="walkin_3rdrnd" style="display:none;">wwww3</div>
			<div id="walkin_hldrjct" style="display:none;">walkin hold reject</div>
			
			<div id="cvshrtlst_2ndrnd" style="display:none;">test1</div>
			<div id="cvshrtlst_3rdrnd" style="display:none;">test2</div>
			<div id="cvshrtlst_hldrjct" style="display:none;">cv shortlisting hold reject</div>
			
			
			<div id="cvshrtlst_1strnd">
            
			</div>	

        </div>

<!-- /row ends here -->



        </div>

        <!-- /#page-wrapper -->



<?php require_once('../footer.php'); ?>



   

<!-- /#wrapper -->





 <!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>



</body>

</html>