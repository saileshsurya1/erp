<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('PHPMailer/PHPMailer_v5.1/class.phpmailer.php');?>


    <?php
    if(isset($_POST['sbmtremark'])){
	$remark_id = $_POST['remark_id'];
	$remark_msg = mysqli_real_escape_string($con, $_POST['remark_msg']);
	$slcted_rnd = mysqli_real_escape_string($con, $_POST['intrvw_rnd']);
	$created_on = date('Y-m-d H:i:s');
	$sql = mysqli_query($con, "INSERT INTO hr_interview_remarks(remark_id, remark, slcted_round, created_on,status)VALUES('$remark_id','$remark_msg', '$slcted_rnd', '$created_on','1')");
	if($sql){
	$msg="Updated Remarks Added Successfully ";
	}
	else{ 
	$msg = "Remark Already Added";
	}
	}
	?>
	
	
	<?php
    if(isset($_POST['sbmtrjctmsg'])){
	$rid = $_POST['reject_hdnid'];
	$reject_id = $_POST['reject_id'];
	$reject_msg = mysqli_real_escape_string($con, $_POST['reject_msg']);
	$created_on = date('Y-m-d H:i:s');
	$sql = mysqli_query($con, "INSERT INTO hr_interview_1strnd_cvshrtlst_reject(reject_id,reject_msg,created_on,status)VALUES('$reject_id','$reject_msg','$created_on','1')");
	if($sql){
	$msg="Interview Schedule Updated Successfully."; 
	$qryupd2 = "UPDATE `hr_cv_shortlisting_format` SET `selected_interview_round_reject` = 'Reject', `interview_rounds_update` = 'Reject' WHERE `id` = $rid";
	$updqry2 = mysqli_query($con,$qryupd2);	
	$msg="Updated Remarks Added Successfully";
	}
	else{ 
	$msg = "Reject Remark Already Added";
	}
	}
	?>
	
	<?php
    if(isset($_POST['sbmthldmsg'])){
	$hid = $_POST['hold_hdnid'];
	$hold_id = $_POST['hold_id'];
	$hold_msg = mysqli_real_escape_string($con, $_POST['hold_msg']);
	$created_on = date('Y-m-d H:i:s');
	$sql = mysqli_query($con, "INSERT INTO hr_interview_1strnd_cvshrtlst_hold(hold_id,hold_msg,created_on,status)VALUES('$hold_id','$hold_msg','$created_on','1')");
	if($sql){
	$msg="Interview Schedule Updated Successfully."; 
	$qryupd1 = "UPDATE `hr_cv_shortlisting_format` SET `selected_interview_round_hold` = 'Hold', `interview_rounds_update` = 'Hold' WHERE `id` = $hid";
	$updqry1 = mysqli_query($con,$qryupd1);	
	$msg="Updated Remarks Added Successfully";
	}
	else{ 
	$msg = "Hold Remark Already Added";
	}
	}
	?>

	<?php 
	if(isset($_POST['submit_btn1'])){
		
		$uid = $_POST['uid'];
		$intrvw_date = $_POST['intrvw_dt'];
		$intrvw_time = $_POST['intrvw_time'];
		//$created_on = date('Y-m-d H:i:s');
		//$mail_sent = "Sent";
		//$is_reschedule="2nd Round";
		//$prsn_name = mysqli_real_escape_string($con,$_POST['prsn'][$i]);
		$mailid = $_POST['intrvw_hdnid'];
		//echo "hey"; exit();
	  $sql_qry = mysqli_query($con, "SELECT x.email_id, x.per_name, y.* FROM `hr_cv_shortlisting_format` x, `hr_interview_2ndrnd_cvshrtlst` y WHERE x.unique_id = y.unique_id AND x.`id`=".$mailid);
	  $ftch = mysqli_fetch_object($sql_qry);
	  $to = $ftch->email_id; 
	  $from = 'noreply@groupsurya.co.in'; // Consta
	  
      $from_name = 'Surya International';
	  
	  $subject = 'CV shortlisting for 2nd round interview';  
	  
	  $mesg = file_get_contents('interview2ndrnd_mail_format.php');
	                     
						 $name = $ftch->per_name;
						 $intrvw_date = $_POST['intrvw_dt'];
		                 $intrvw_time = $_POST['intrvw_time'];
						 $sender_name = $_SESSION['ERP_SESS_FULLNAME'];
						 $unq = $ftch->unique_id;
						 //$s = mysqli_query($con , "SELECT y.* FROM `hr_interview_2ndrnd_cvshrtlst_persons` y WHERE y.unique_id = '$unq' AND y.status = '1'");
						 //$prsn_name = mysqli_real_escape_string($con,$_POST['prsn'][$i]);
						 //while ($rows = ) {
							 //$start = $_POST['prsn'];
							//$start = explode(",", $start);
							$imp3 = $_POST['prsn'];
							$imp2 = implode("| ", $imp3);
							//print_r($imp2);
							//$imp2 = implode(' | ', $prsns);
						//}
						 $mesg = str_replace("#NAME",$name,$mesg);
						 $mesg = str_replace("#INTDATE",$intrvw_date,$mesg);
						 $mesg = str_replace("#INTTIME",$intrvw_time,$mesg);	
						 $mesg = str_replace("#PERSONS",$imp2,$mesg);
						 $mesg = str_replace("#SENDERNAME",$sender_name,$mesg);
						 
						
						
						 
	$sql_qry1 = mysqli_query($con, "SELECT * FROM `hr_interview_2ndrnd_cvshrtlst` WHERE `unique_id`= '$unq'");
	$ftch1 = mysqli_fetch_object($sql_qry1);
	if($ftch1){
      /*$smtpmailer =  'smtpmailer';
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
		  $mail->AddCC('hr@groupsurya.co.in');
		  $mail->AddAddress($to);
          

          if(!$mail->Send())
          {
              $msg = 'Mail error: '.$mail->ErrorInfo;
              return true;
			  header("Location:mngintrvw.php");exit;
          }
          else
          {
              $msg = 'Mail sent successfully!';
              //echo $message;
              return false;
          }
       

    };
    //echo $unq;
  
   $smtpmailer($from,$to, $from_name ,$subject, $mesg);*/
   $updtsqry = mysqli_query($con, "UPDATE `hr_interview_2ndrnd_cvshrtlst` SET is_mail_sent = 'Sent' WHERE unique_id='$unq'");
   $qryupd1 = "UPDATE `hr_cv_shortlisting_format` SET `selected_interview_round_two` = '2nd Round', `interview_rounds_update` = '2nd Round', `selected_interview_round_hold`='Pending' WHERE `unique_id` = $unq";
		$updqry1 = mysqli_query($con,$qryupd1);
   //header("Location:mngcv.php");
}
}
?>
<?php 
	if(isset($_POST['submit_btn2'])){
		
		$uidd = $_POST['uidd'];
		$intrvw_date = $_POST['intrvw_dt3rd'];
		$intrvw_time = $_POST['intrvw_time3rd'];
		$mailid = $_POST['intrvw_hdnid3rd'];
		
	  $sql_qry = mysqli_query($con, "SELECT x.email_id, x.per_name, y.* FROM `hr_cv_shortlisting_format` x, `hr_interview_3rdrnd_cvshrtlst` y WHERE x.unique_id = y.unique_id AND x.`id`=".$mailid);
	  $ftch = mysqli_fetch_object($sql_qry);
	  $to = $ftch->email_id; 
	  $from = 'noreply@groupsurya.co.in'; // Consta
	  
      $from_name = 'Surya International';
	  
	  $subject = 'CV shortlisting for 3rd round interview';  
	  
	  $mesg = file_get_contents('interview2ndrnd_mail_format.php');
	                     
						 $name = $ftch->per_name;
						 $intrvw_date3rd = $_POST['intrvw_dt3rd'];
		                 $intrvw_time3rd = $_POST['intrvw_time3rd'];
						 $sender_name3rd = $_SESSION['ERP_SESS_FULLNAME'];
						 $unq = $ftch->unique_id;
						 //$s = mysqli_query($con , "SELECT y.* FROM `hr_interview_2ndrnd_cvshrtlst_persons` y WHERE y.unique_id = '$unq' AND y.status = '1'");
						 //$prsn_name = mysqli_real_escape_string($con,$_POST['prsn'][$i]);
						 //while ($rows = ) {
							 //$start = $_POST['prsn'];
							//$start = explode(",", $start);
							$imp4 = $_POST['prsn3rd'];
							$imp2 = implode("| ", $imp4);
							//print_r($imp2);
							//$imp2 = implode(' | ', $prsns);
						//}
						 $mesg = str_replace("#NAME",$name,$mesg);
						 $mesg = str_replace("#INTDATE",$intrvw_date3rd,$mesg);
						 $mesg = str_replace("#INTTIME",$intrvw_time3rd,$mesg);	
						 $mesg = str_replace("#PERSONS",$imp2,$mesg);
						 $mesg = str_replace("#SENDERNAME",$sender_name3rd,$mesg);
						 
						
						
						 
	$sql_qry1 = mysqli_query($con, "SELECT * FROM `hr_interview_3rdrnd_cvshrtlst` WHERE `unique_id`= '$unq'");
	$ftch1 = mysqli_fetch_object($sql_qry1);
	if($ftch1){
      /*$smtpmailer =  'smtpmailer';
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
		  $mail->AddCC('hr@groupsurya.co.in');
		  $mail->AddAddress($to);
          

          if(!$mail->Send())
          {
              $msg = 'Mail error: '.$mail->ErrorInfo;
              return true;
			  //header("Location:mngintrvw.php");exit;
          }
          else
          {
              $msg = 'Mail sent successfully!';
              //echo $message;
              return false;
          }
       

    };
    //echo $unq;
  
   $smtpmailer($from,$to, $from_name ,$subject, $mesg);*/
   $updtsqry = mysqli_query($con, "UPDATE `hr_interview_3rdrnd_cvshrtlst` SET is_mail_sent = 'Sent' WHERE unique_id='$unq'");
   $updtsqry = mysqli_query($con, "UPDATE `hr_interview_2ndrnd_cvshrtlst` SET is_mail_sent = 'Sent' WHERE unique_id='$unq'");
   $qryupd1 = "UPDATE `hr_cv_shortlisting_format` SET `selected_interview_round_three` = '3rd Round', `interview_rounds_update` = '3rd Round', `selected_interview_round_hold`='Pending' WHERE `unique_id` = $uidd";
		$updqry1 = mysqli_query($con,$qryupd1);
   //header("Location:mngcv.php");
}
}
?>

<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Manage CV Shortlisting: Suryam Group</title>

		<style>
		#abd:active {
			background: red !important;
			}
		</style>

        <!-- Bootstrap Core CSS -->

        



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

		

		 

        <!-- Bootstrap Core JavaScript -->

        

		

		<link rel="shortcut icon" href="../images/favicon.png" />
		

		 
		
<script>
 /* if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }*/
</script>		
 
<!-- // Ajax Search -->
 
<script>
$(document).ready(function(){
	
$('#submitdt').click(function(e)
	{
	e.preventDefault();

	//alert('zak');
	
	var submitdt = $('#submitdt').val(),
		colname = $('#select1').val(),
       fname = $('#fname').val(),
	   frmdate = $('#frmdate').val(),
	   todate = $('#todate').val(),
       
       datas = 'submitdt=' + submitdt + '&colname=' + colname + '&fname=' + fname + '&frmdate=' + frmdate + '&todate=' + todate;

    $.ajax({
      type: 'get',
      url: 'mngintrvw_1strnd.php',
      data: datas,
      success:function(results){
              $('#cvshrtlst_1strnd').html(results);
			  }
    });
	
	});

});
</script>

<!-- //Ajax Search -->


<script type="text/javascript">

$(document).ready(function() {

    var max         = 200; //Goal position Field

    var wrap        = $(".input_fields_wrapone"); 

    var add         = $(".addone_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendone" class="col-lg-12"><div class="col-lg-10"><div class="form-group"><input type="text" name="prsn[]" id="prsn"  class="form-control" required autocomplete="off" placeholder="Enter Person Name"> </div></div><button class="btn btn-danger btn-xs removeone_field" style="margin-top:3px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".removeone_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendone').remove(); x--;

    })

});

</script>
	
<script type="text/javascript">

$(document).ready(function() {

    var max         = 200; //Goal position Field

    var wrap        = $(".input_fields_wraptwo"); 

    var add         = $(".addtwo_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendtwo" class="col-lg-12"><div class="col-lg-10"><div class="form-group"><input type="text" name="prsn3rd[]" id="prsn3rd"  class="form-control" required autocomplete="off" placeholder="Enter Person Name"> </div></div><button class="btn btn-danger btn-xs removetwo_field" style="margin-top:3px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".removetwo_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendtwo').remove(); x--;

    })

});

</script>

<script type="text/javascript">
function showDiv(){
	//alert("Hi");
	var slctval = document.getElementById("intrvw_type").value;
	var slctval2 = document.getElementById("intrvw1").value;
            if((slctval2 == "fromcv") && (slctval == "1strnd")){		
			$.ajax({
            url:"mngintrvw_1strnd.php",
            type:'GET',
            success:function(data) {
              $('#cvshrtlst_1strnd').html(data);
            }
			});
		}
}
</script>

<script>
/*Ajax Pagination*/
$(document).ready(function(){
	
$('.testh').click(function(pg)
	{
	pg.preventDefault();
	var get_value = $(this).attr('href').split('=');
	var gtv = get_value[1]; 
	datas = 'page=' + gtv;
	//alert(datas);
	
	$.ajax({
      type: 'get',
      url: 'mngintrvw_1strnd.php',
      data: datas,
      success:function(results1){
		  //alert(results1);
              $('#cvshrtlst_1strnd').html(results1);
			  
			  }
			  
    });
	
	return false;
	});

});
</script>

<script>
	/*$(document).ready(function() {
	$("#viewid").click(function(){
		//alert("hi");
	var slctval = document.getElementById("intrvw_type").selected = "true";	
	var slctval2 = $("#intrvw_type").prop('checked', true);
	var slctval = $("#intrvw_type").prop('checked', true);
	alert(slctval2.value);
	alert(slctval.value);
	//var slctval = document.getElementById("intrvw_type").value.;
	//alert(slctval);
	//var slctval2 = document.getElementById("intrvw1").value;
	//alert(slctval2);
            if((slctval2 != "") && (slctval != "")){		
			$.ajax({
            url:"mngintrvw_view.php",
            type:'GET',
			data: {slctval : slctval, slctval2 : slctval2},
            success:function(data) {
              $('#cvshrtlst_1strnd').html(data);
            }
			});
			}
	});
	});*/
	
</script>


</head>


			
            <div class ="row">

            	<div class="col-lg-12">

            		<div class="panel panel-default">

            			<div class="panel-heading" style="height: 70px;">

				<div class="col-lg-12">
						<div class="col-lg-3">
						<!--<button onClick='javascript:location.href="caltracking.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD CV Shortlisting</button>-->

								
						</div>		
						
					<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
						
						<div class="col-lg-12">
							<form name='search' method='get'> 
						<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
						
							
									<select name='colname' class="form-control" id="select1">
									    <option value="">--Select--</option>
										<option value="jd_no">JD No.</option>
										<option value="apply_pos">Job Title</option>
										<option value="per_name">Name</option>
										<option value="phone_no">Contact</option>
										<option value="interview_rounds_update">Status</option>
									</select>
						 </div>		
						 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" id="cvfname" style="display:none;">
									<input type='text' name='fname' id="fname"  class="form-control" placeholder='Search' autocomplete='off'>
									
								
						 </div>
									
									
								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
								<div class='input-group date' id='datepicker1'>																	
												<input type="text" name="frmdate" id="frmdate" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date">
												<span class="input-group-addon">
												  <span class="glyphicon glyphicon-calendar"></span>
												</span>
								</div>
								</div>
								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
								<div class='input-group date' id='datepicker2' >																	
												<input type="text" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off"  placeholder="To Date" >
												<span class="input-group-addon">
												  <span class="glyphicon glyphicon-calendar"></span>
												</span>
								</div>
								</div>
								
								<div>
									<input name="submitdt" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs">
								</div>
								
								
							</form>  
						<?php if(isset($_GET['colname']) || isset($_GET['fname']) || isset($_GET['frmdate']) || isset($_GET['todate']))	{ ?>

								<span>
								
								<button class="btn btn-primary btn-xs" onClick="showDiv();" id = "refresher">Refresh</button>

								</span>

							<?php } ?>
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
												
												<th>Creation Date</th>
												
												<th>Name</th>
												
												<th>JD No.</th>
												
												<th>Job Title</th>
												
												<th>Experience</th>
												
												<th>Location</th>

												<th>Contact</th>	

												<th>Email</th>	
												
												<th>Status</th>	

												<th width="10%">Operations</th> 
												
												<th>Interview Schedule</th>

											</tr> 

										</thead> 

										<tbody>

										 	

<?php 

// pagination
$query = mysqli_query($con , "SELECT COUNT(*) as num from hr_cv_shortlisting_format where status ='1' AND `intrvw_schedule`='Yes' AND `selected_interview_round`='1st Round'");

$pages = mysqli_fetch_array($query);

$pages = $pages['num'];

$limit = 30;

  if (isset($_GET['page']))

  {

  	$page = $_GET['page'];

  } else {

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

        if ($page > 1) 

		 {

			$pagination.= "<a href=\"?page=1\" class=\"testh\" id=\"testh\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link

			$pagination.= "<a href=\"?page=$prev\" class=\"testh\" id=\"testh\">« Previous</a> &nbsp;&nbsp;&nbsp;";

		 }

        else

		 {

            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 

            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 



		 }

		 if ($page > $last_number)

		     {

				  for($i = $last_number; $i <= $last_number+2; $i++)

             

        	    {

                  $pagination .= '<a href="?page='.$i.'" class="testh" id="testh">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

			    }

             }

		

		else

		  {

		         for($i = $first_number; $i <= $showing_limit; $i++)

             

        	    {

                 $pagination .= '<a href="?page='.$i.'" class="testh" id="testh">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

			    }

		  }

		

        // Next button

        if ($page < $last_number)

		     {

            $pagination.= "<a href=\"?page=$next\" class=\"testh\" id=\"testh\">Next »</a> &nbsp;&nbsp;&nbsp;";

		    $pagination.= "<a href=\"?page=$lastpage\" class=\"testh\" id=\"testh\">Last »|</a>";

		     }

        else

		   {

            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";

		    $pagination.= "<span class=\"disabled\">Last »|</span>";

		   }

		

      

	   $pagination.= "</div>\n";       

    }

    if(isset($_GET['submitdt'])) // For Search
                {
			        if(isset($_GET['colname'])) { $select = mysqli_real_escape_string($con,$_GET['colname']); } // Prevent SQL-Injection
					if(isset($_GET['fname'])) { $field_name  = mysqli_real_escape_string($con,$_GET['fname']); } // Prevent SQL-Injection
					if(isset($_GET['frmdate'])) { $frmdate   = $_GET['frmdate']; } 
					if(isset($_GET['todate'])) { $todate   = $_GET['todate']; } 
			    
					$whr="";
			  		if(isset($select) && $select!== "" && isset($field_name) && $field_name!== "")
					{
						$whr .= "AND `$select` LIKE '%$field_name%' "; 
					}						
                    
					if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== "")
					{
						$whr .= "AND `created_on` BETWEEN '".$frmdate."' AND '".$todate."' "; 
					}
						
					$result = mysqli_query($con,"SELECT * FROM `hr_cv_shortlisting_format` WHERE `intrvw_schedule`='Yes' AND `selected_interview_round`='1st Round' AND `status`='1' ". $whr ." ");	
					//echo "SELECT * FROM `hr_cv_shortlisting_format` WHERE `is_shortlisted`='Shortlisted' AND `status`='1' ". $whr ." ";
				}

				 else // For Normal

				  {



        		$result = mysqli_query($con,"SELECT * FROM `hr_cv_shortlisting_format` WHERE `status`='1' AND `selected_interview_round`='1st Round' AND `intrvw_schedule`='Yes' ORDER BY id DESC  limit $start,$limit");

				  } 

				  

					$total_results = mysqli_num_rows($result);

		

					if($total_results == 0) // Set For Record Not Found 

						{

							$Error_message="NO RECORDS FOUND.";

						}



						$i=$start;

				    while($fetch=mysqli_fetch_object($result))

					    {



				?>
				
				<script>
	   function thisFunction(){
		alert(hi);
		window.open("mngintrvw_view.php?id=<?php echo $fetch->id; ?>", "hello", "width=200,height=200");
	}
				</script>

	                                   
											<tr>
												<td><?php echo $i; ?></td> 

												<td><?php echo $fetch->created_on;  ?></td>

												<td><?php echo $fetch->per_name; ?></td> 

												<td><?php echo $fetch->jd_no; ?></td>

												<td><?php echo $fetch->apply_pos; ?></td>

												<td><?php echo $fetch->	total_exp; ?></td>
												
												<td><?php echo $fetch->cur_loc; ?></td>
												
												<td><?php echo $fetch->phone_no; ?></td>
												
												<td><?php echo $fetch->email_id; ?></td>
												
												<td>
												<?php 
												if ($fetch->interview_rounds_update == '2nd Round'){
												echo "Selected for 2nd Round"; 
												}
											    else if ($fetch->interview_rounds_update == '3rd Round') {
													echo "Selected for 3rd Round";
												}
												else if ($fetch->interview_rounds_update == 'Hold') {
													echo "On Hold";
												}
												else if ($fetch->interview_rounds_update == 'Reject') {
													echo "Rejected";
												}
												else if ($fetch->interview_rounds_update == 'Approved') {
													echo "Approved";
												}
												else{
													echo "1st Round";
												}
												?>
												</td>

												<td>

													<!--<a href="cvshlf.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>-->
													<div style="padding-bottom:2px;"><a onclick="window.open('mngintrvw_view.php?id=<?php echo $fetch->id;?>', '_blank', 'location=yes,top=100,left=400,height=550,width=750,scrollbars=yes,status=yes');" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a></div>
													<div><button id="remark<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Remark</strong></button></div>
													
												</td>
												<?php if ($fetch->selected_interview_round == '1st Round' && $fetch->selected_interview_round_two == 'Pending' && $fetch->selected_interview_round_three == 'Pending' && ($fetch->selected_interview_round_hold == 'Hold' || $fetch->selected_interview_round_hold == 'Pending') && $fetch->selected_interview_round_reject == 'Pending') {?>
												<td>
												<select name="cvshrtlst" id="cvshrtlst" class="btn btn-success btn-xs" onchange="shrtlistActn(this.value,'<?php echo $fetch->id; ?>');">
												<option value="">--Select--</option>
												<option value="1">2nd Round</option>
												<option value="2">3rd Round</option>
												<option value="3">Hold</option>
												<option value="4">Reject</option>
												</select>
												</td>
												<?php } else{?>
													<td>
													<?php echo "Already Scheduled";
													?>
												    </td>
												<?php }?>

										</tr> 
										
<script>
$(document).ready(function(){
	//alert(hiiii);
	$("#show1<?php echo $fetch->id; ?>").hide();
	$("#show2<?php echo $fetch->id; ?>").hide();
	$("#show3<?php echo $fetch->id; ?>").hide();
	$("#show3rd<?php echo $fetch->id; ?>").hide();
	
$("#cmessage1<?php echo $fetch->id; ?>").click(function(){

        $("#show1<?php echo $fetch->id; ?>").hide();

});
$("#cmessage2<?php echo $fetch->id; ?>").click(function(){

        $("#show2<?php echo $fetch->id; ?>").hide();

});
$("#cmessage3<?php echo $fetch->id; ?>").click(function(){

        $("#show3<?php echo $fetch->id; ?>").hide();

});
$("#cmessage3rd<?php echo $fetch->id; ?>").click(function(){

        $("#show3rd<?php echo $fetch->id; ?>").hide();

});
	
	});

function shrtlistActn(shrtlst,id)
{
	//alert("hi");
	//var aprv = document.getElementById('aprv').value;

	if(shrtlst == '1')
    {
	$('#show2'+id).hide();
    $('#show3'+id).hide();
    $('#show3rd'+id).hide();	
	 $('#show1'+id).show();
	}
	else if(shrtlst == '2')
    {
	$('#show1'+id).hide();	
	 $('#show2'+id).hide();
	 $('#show3'+id).hide();
	 $('#show3rd'+id).show();
	}
    else if(shrtlst == '3')
    {
	$('#show1'+id).hide();	
	 $('#show2'+id).hide();
	 $('#show3'+id).show();
	 $('#show3rd'+id).hide();
	}
	else if(shrtlst == '4')
    {
	$('#show1'+id).hide();	
	 $('#show2'+id).show();
	 $('#show3'+id).hide();
	 $('#show3rd'+id).hide();
	}
    else
	{
	$('#show2'+id).hide();	
	 $('#show1'+id).hide();	
	 $('#show3'+id).hide();
	 $('#show3rd'+id).hide();
	}		
}

// This Script is Dynamic Hide/Show for "Tracking Report" Table.

</script>
<script>
      $(function () {
        $('#datepicker3<?php echo $fetch->id; ?>').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
</script>

<script>
      $(function () {
        $('#datepicker4<?php echo $fetch->id; ?>').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
</script>
<script>
      $(function () {
        $('#datepicker5<?php echo $fetch->id; ?>').datetimepicker({
          format: 'HH:mm A',
        });
      });
</script>
<script>
      $(function () {
        $('#datepicker6<?php echo $fetch->id; ?>').datetimepicker({
          format: 'YYYY-MM-DD',
        });
      });
</script>
<script>
      $(function () {
        $('#datepicker7<?php echo $fetch->id; ?>').datetimepicker({
          format: 'HH:mm A',
        });
      });
</script>

<script>
$(document).ready(function(){
   //var form=$("#schdedulfrm1");
$('#submit_btn2<?php echo $fetch->id; ?>').click(function(e)
  {
  e.preventDefault();

  //alert('zak');
  
  var submit_btn2 = $('#submit_btn2<?php echo $fetch->id; ?>').val();
  var diff_id = $('#intrvw_hdnid3rd<?php echo $fetch->id; ?>').val();
     //alert(diff_id);
  
     data_serialize = $('#show3rd' + diff_id + ' input').serialize();
      
      datasyes = data_serialize + '&submit_btn2=' + submit_btn2;
    
    //alert(datasyes);
    
    $.ajax({
      type: 'POST',
      url: 'mngintrvw_1strnd.php',
      data: datasyes, 
    success:function(results){
              $('#cvshrtlst_1strnd').html(results);
        }
    });
  
  });

});
</script>

<script>
$(document).ready(function(){
   //var form=$("#schdedulfrm1");
$('#submit_btn1<?php echo $fetch->id; ?>').click(function(e)
  {
  e.preventDefault();
   
  
  var submit_btn1 = $('#submit_btn1<?php echo $fetch->id; ?>').val();
  var diff_id = $('#intrvw_hdnid<?php echo $fetch->id; ?>').val();
     //alert(diff_id);
  
     data_serialize = $('#show1' + diff_id + ' input').serialize();
      
      datasyes = data_serialize + '&submit_btn1=' + submit_btn1;
    
    //alert(datasyes);
    
    $.ajax({
      type: 'POST',
      url: 'mngintrvw_1strnd.php',
      data: datasyes, 
    success:function(results){
              $('#cvshrtlst_1strnd').html(results);
        }
    });
  
  });

});
</script>

<script>
$(document).ready(function(){
   //var form=$("#schdedulfrm1");
$('#sbmtremark<?php echo $fetch->id; ?>').click(function(e)
  {
  e.preventDefault();

  //alert('zak');
  
   var sbmtremark = $('#sbmtremark<?php echo $fetch->id; ?>').val();
  
  var sbmtremark = $('#sbmtremark<?php echo $fetch->id; ?>').val();
  var diff_id1 = $('#remark_hdnid<?php echo $fetch->id; ?>').val();
  
   var remark_msg = $('#remark_msg<?php echo $fetch->id; ?>').val();
   var intrvw_rnd = $('#intrvw_rnd<?php echo $fetch->id; ?>').val();
   
   
   if(remark_msg!="" && intrvw_rnd!="")
   {
   
    $.ajax({
      type: 'POST',
      url: 'mngintrvw_1strnd.php',
      data:'remark_msg='+ remark_msg+'&intrvw_rnd='+ intrvw_rnd+'&remark_id='+ diff_id1+'&sbmtremark='+ sbmtremark,
    success:function(results){
             $('#cvshrtlst_1strnd').html(results);
			alert("Data saved successfully");
			//$('#showdetail'+diff_id1).hide();
        }
    });
   }
   else 
   {
	   alert ('Please enter all field values.');
	   
	   
   }
    
});

});
</script>

<script>
$(document).ready(function(){
   //var form=$("#schdedulfrm1");
$('#sbmthldmsg<?php echo $fetch->id; ?>').click(function(e)
  {
  e.preventDefault();

  //alert('zak');
  
   var sbmthldmsg = $('#sbmthldmsg<?php echo $fetch->id; ?>').val();
  
   var diff_id1 = $('#hold_hdnid<?php echo $fetch->id; ?>').val();
  
   var hold_msg = $('#hold_msg<?php echo $fetch->id; ?>').val();
   
   var hold_hdnid = $('#hold_hdnid<?php echo $fetch->id; ?>').val();
   
   
   if(hold_msg!="")
   {
   
    $.ajax({
      type: 'POST',
      url: 'mngintrvw_1strnd.php',
      data:'hold_msg='+ hold_msg+'&hold_id='+ diff_id1+'&sbmthldmsg='+ sbmthldmsg+'&hold_hdnid='+hold_hdnid,
    success:function(results){
             $('#cvshrtlst_1strnd').html(results);
			alert("Data saved successfully");
			//$('#showdetail'+diff_id1).hide();
        }
    });
   }
   else 
   {
	   alert ('Please enter field value.');
	}
    
});

});
</script>

<script>
$(document).ready(function(){
   //var form=$("#schdedulfrm1");
$('#sbmtrjctmsg<?php echo $fetch->id; ?>').click(function(e)
  {
  e.preventDefault();

  //alert('zak');
  
   var sbmtrjctmsg = $('#sbmtrjctmsg<?php echo $fetch->id; ?>').val();
  
   var diff_id1 = $('#reject_hdnid<?php echo $fetch->id; ?>').val();
  
   var reject_msg = $('#reject_msg<?php echo $fetch->id; ?>').val();
   
   var reject_hdnid = $('#reject_hdnid<?php echo $fetch->id; ?>').val();
   
   
   if(reject_msg!="")
   {
   
    $.ajax({
      type: 'POST',
      url: 'mngintrvw_1strnd.php',
      data:'reject_msg='+ reject_msg+'&reject_id='+ diff_id1+'&sbmtrjctmsg='+ sbmtrjctmsg+'&reject_hdnid='+ reject_hdnid,
    success:function(results){
             $('#cvshrtlst_1strnd').html(results);
			alert("Data saved successfully");
			//$('#showdetail'+diff_id1).hide();
        }
    });
   }
   else 
   {
	   alert ('Please enter field value.');
	}
    
});

});
</script>

<script>

$(document).ready(function(){

	$("#showdetail<?php echo $fetch->id; ?>").hide();

	

    $("#remark<?php echo $fetch->id; ?>").click(function(){

        $("#showdetail<?php echo $fetch->id; ?>").show();

    });

    $("#cmessage<?php echo $fetch->id; ?>").click(function(){

        $("#showdetail<?php echo $fetch->id; ?>").hide();

    });

});

</script>

<?php 
	if(isset($_POST['submit_btn1'])){ 
	//if(isset($_POST['intrvw_dt'])){ 
	    //echo "xyz"; exit();

		$uid = $_POST['uid'];
		$intrvw_date = $_POST['intrvw_dt'];
		$intrvw_time = $_POST['intrvw_time'];
		$created_on = date('Y-m-d H:i:s');
		$mail_sent = "Sent";
		$is_reschedule="2nd Round";
		 
		$qryupd = "UPDATE `hr_interview_2ndrnd_cvshrtlst` SET `unique_id`='$uid',`intrvw_date`='$intrvw_date',`intrvw_time`='$intrvw_time',`created_on`='$created_on',`status`='1', `is_mail_sent`='$mail_sent' WHERE `unique_id` = $uid ";

		$updqry = mysqli_query($con,$qryupd);
	
	if($updqry){
		
		$qryupd1 = "UPDATE `hr_interview_2ndrnd_cvshrtlst` SET `is_reschedule`='$is_reschedule' WHERE `unique_id` = $uid";

		$updqry1 = mysqli_query($con,$qryupd1);
		
		$msg="Interview Schedule Updated Successfully."; 
		$qryupd1 = "UPDATE `hr_cv_shortlisting_format` SET `selected_interview_round_two` = '2nd Round', `interview_rounds_update` = '2nd Round', `selected_interview_round_hold`='Pending' WHERE `unique_id` = $uid";
		$updqry1 = mysqli_query($con,$qryupd1);
		
		
  $delete_qry = mysqli_query($con , "DELETE from `hr_interview_2ndrnd_cvshrtlst_persons` where `unique_id`='$uid'"); 
		
  $num_results1 = count($_POST['prsn']);
  
  for($i=0;$i<$num_results1 ; $i++)

	{

		$unique_id = $_POST['uid'];

		$prsn_name = mysqli_real_escape_string($con,$_POST['prsn'][$i]);

		$insc = mysqli_query($con , "INSERT INTO hr_interview_2ndrnd_cvshrtlst_persons(person_name,unique_id,created_on,status) VALUES('$prsn_name','$unique_id','$created_on','1')");

	}
		
	}	
	}
	
?>

<?php 
	if(isset($_POST['submit_btn2'])){ 
	//if(isset($_POST['intrvw_dt'])){ 
	    //echo "xyz"; exit();

		$uidd = $_POST['uidd'];
		$intrvw_date = $_POST['intrvw_dt3rd'];
		$intrvw_time = $_POST['intrvw_time3rd'];
		$created_on = date('Y-m-d H:i:s');
		$mail_sent = "Sent";
		$is_reschedule="3rd Round";
		 
		$qryupd = "UPDATE `hr_interview_3rdrnd_cvshrtlst` SET `unique_id`='$uidd',`intrvw_date`='$intrvw_date',`intrvw_time`='$intrvw_time',`created_on`='$created_on',`status`='1', `is_mail_sent`='$mail_sent' WHERE `unique_id` = $uidd ";

		$updqry = mysqli_query($con,$qryupd);
	
	if($updqry){
		
		$qryupd1 = "UPDATE `hr_interview_3rdrnd_cvshrtlst` SET `is_reschedule`='$is_reschedule' WHERE `unique_id` = $uidd";

		$updqry1 = mysqli_query($con,$qryupd1);
		
		$msg="Interview Schedule Updated Successfully."; 
		$qryupd1 = "UPDATE `hr_cv_shortlisting_format` SET `selected_interview_round_three` = '3rd Round', `interview_rounds_update` = '3rd Round', `selected_interview_round_hold`='Pending' WHERE `unique_id` = $uidd";
		$updqry1 = mysqli_query($con,$qryupd1);
		
		
  $delete_qry = mysqli_query($con , "DELETE from `hr_interview_3rdrnd_cvshrtlst_persons` where `unique_id`='$uidd'"); 
		
  $num_results1 = count($_POST['prsn3rd']);
  
  for($i=0;$i<$num_results1 ; $i++)

	{

		$unique_id = $_POST['uidd'];

		$prsn_name = mysqli_real_escape_string($con,$_POST['prsn3rd'][$i]);

		$insc = mysqli_query($con , "INSERT INTO hr_interview_3rdrnd_cvshrtlst_persons(person_name,unique_id,created_on,status) VALUES('$prsn_name','$unique_id','$created_on','1')");

	}
		
	}	
	}
	
	 
		
?>





							<tr id="show1<?php echo $fetch->id; ?>">  

								<td colspan='12'>

												<table class="table table-striped"  border='5' bordercolor="darkred">

												<tr>

								<td colspan='7'>

									<form name="cv_shortlist" method="post" id="schdedulfrm1">
									
									<?php 
									$qry = mysqli_query($con,"SELECT x.`unique_id` FROM `hr_cv_shortlisting_format` x WHERE x.`id`=".$fetch->id);
									$ftch_unqid = mysqli_fetch_object($qry);
									?>
									
									    <input type="hidden" name="uid" id="uid<?php echo $fetch->id; ?>" value="<?php echo $ftch_unqid->unique_id; ?>"> 
										<?php
		
		
		$ftsql = mysqli_query($con,"SELECT x.*, z.`unique_id` FROM `hr_interview_2ndrnd_cvshrtlst` x, `hr_cv_shortlisting_format` z where z.`unique_id` = x.`unique_id` AND z.`id` = ".$fetch->id);
		
		$nw_ftch = mysqli_fetch_object($ftsql)
		
 ?>

										<div class="col-lg-12">

                                            <div class="col-lg-4">

											    <div class="form-group">

											    <label for="interview_date">Interview Date</label>
												<div class='input-group date' id='datepicker3<?php echo $fetch->id; ?>'>
												<input type="text" name="intrvw_dt" id="intrvw_dt<?php echo $fetch->id; ?>" class="form-control" autocomplete="off" value="<?php echo $nw_ftch->intrvw_date;?>"  placeholder="YYYY-MM-DD" required>
												<span class="input-group-addon">
												  <span class="glyphicon glyphicon-calendar"></span>
												</span>
												</div>	
												</div>

											</div>
											
											<input type="hidden" name="intrvw_hdnid" id="intrvw_hdnid<?php echo $fetch->id; ?>" value="<?php echo $fetch->id;?>">

											<div class="col-lg-4">

				                                <div class="form-group">
												
				                                  <label for="interview-timing">Interview Time</label><br>
												  
												<div class='input-group date' id='datepicker5<?php echo $fetch->id; ?>'>
												<input type="text" name="intrvw_time" id="intrvw_time<?php echo $fetch->id; ?>" class="form-control" autocomplete="off" value="<?php echo $nw_ftch->intrvw_time;?>"  placeholder="HH:MM" required>
													<span class="input-group-addon">
												<span class="glyphicon glyphicon-time"></span>
													</span>
												</div>	
												</div>

				                            </div>
											
											
											<div class="col-lg-4">
											
											
							<div class="input_fields_wrapone">

                    			<div class="col-lg-12">                                                              

                                   <div class="col-lg-10">

                                       <div class="form-group">

                                         <label for="person_name">Person Name</label>

                                        

                                       </div> 

                                    </div>                  

                                   <div class="col-lg-2">

                                     <div class="form-group">

                                    <button class="btn btn-primary btn-xs addone_field_button">+</button>

                                     </div>

                                    </div> 
							</div>

                         <?php 

                            //if (isset($_GET['id'])) {

                                $uid = $nw_ftch->unique_id;
                                $qry=mysqli_query($con, "SELECT x.* FROM `hr_interview_2ndrnd_cvshrtlst_persons` x WHERE x.unique_id = '$uid' AND x.status='1'");

                     $l = 1;      

                           while($res=mysqli_fetch_assoc($qry)) {   ?>

                        <div id="appendone"class="col-lg-12">                                                              

                                   <div class="col-lg-10">

                                       <div class="form-group">

                                         <input type="text" id="prsn<?php echo $fetch->id; ?>" name="prsn[]" class="form-control" placeholder="Enter Person Name" value="<?php echo $res['person_name'];?>"
													required>

                                       </div> 

                                    </div>                  

                                <?php if($l > 1) { ?>            

                                  <button class="btn btn-danger btn-xs removeone_field" style="margin-top:3px;">X</button> 

                                  <?php } ?>   	  	

								</div>



								<?php $l++; } //} ?>              			

</div>
											
											
											
											</div>
											
				                            

										</div>
										<input type="submit" name="submit_btn1" id="submit_btn1<?php echo $fetch->id; ?>" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
										

									</form>

								</td>

												</tr>

												<tr> 

												<th>#</th> 
												
												<th>Creation Date</th>

												<th>Interview Date</th> 

												<th>Interview Time</th>
												
												<th>Persons(to take interview)</th>
												
												<th>Mail Sending</th>

												<th>
												
												<button id="cmessage1<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>

												</th>

												</tr>

<?php		

$qry1 = mysqli_query($con,"SELECT x.*, TIME_FORMAT(x.`intrvw_time`,'%h:%i %p') AS `intrvw_time` FROM `hr_interview_2ndrnd_cvshrtlst` x, `hr_cv_shortlisting_format` z where z.`unique_id` = x.`unique_id` AND z.`id` = ".$fetch->id);

		 					

$p = 1;

	while($fch_qry = mysqli_fetch_object($qry1))

		{

?>	 
												<tr> 

												<td><?php echo $p; ?></td> 
												
												<td><?php echo $fch_qry->created_on; ?></td>

												<td ><?php echo $fch_qry->intrvw_date; ?></td>

												<td><?php echo $fch_qry->intrvw_time; ?></td>

												<td>
												<?php 

                      $unq = $fch_qry->unique_id;

                      $prsn_query = mysqli_query($con , "SELECT y.* FROM `hr_interview_2ndrnd_cvshrtlst_persons` y WHERE y.unique_id = '$unq' AND y.status = '1'");

                          

               while($rows = mysqli_fetch_assoc($prsn_query)){

                     

                    echo "<li>".$rows['person_name']."</li>";}?>
												</td>
												
												<td>
												<?php if($fch_qry->is_mail_sent == 'Sent') { ?>
												<a href="#?mailid=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Mail has been Sent</b></a>
												<?php } else if($fch_qry->is_mail_sent == 'Pending') { ?>
												<a href="#?mailid=<?php echo $fetch->id; ?>"style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Send Mail</b></a>
												<?php } else{?>
												
												<?php }?>
												</td>

												<td>&nbsp;</td>												

												</tr> 

												

 <?php $p++; }	?> 

												</table> 

								</td>
							</tr>
							
							
							<tr id="show3rd<?php echo $fetch->id; ?>">  

								<td colspan='12'>

												<table class="table table-striped" border='5' bordercolor="darkred">

												<tr>

								<td colspan='7'>

									<form name="cv_shortlist" method="post" id="schdedulfrm2">
									
									<?php 
									$qry = mysqli_query($con,"SELECT x.`unique_id` FROM `hr_cv_shortlisting_format` x WHERE x.`id`=".$fetch->id);
									$ftch_unqid = mysqli_fetch_object($qry);
									?>
									
									    <input type="hidden" name="uidd" id="uidd<?php echo $fetch->id; ?>" value="<?php echo $ftch_unqid->unique_id; ?>"> 
										<?php
		
		
		$ftsql = mysqli_query($con,"SELECT x.*, z.`unique_id` FROM `hr_interview_3rdrnd_cvshrtlst` x, `hr_cv_shortlisting_format` z where z.`unique_id` = x.`unique_id` AND z.`id` = ".$fetch->id);
		
		
		$nw_ftch = mysqli_fetch_object($ftsql)
		
 ?>

										<div class="col-lg-12">

                                            <div class="col-lg-4">

											    <div class="form-group">

											    <label for="interview_date">Interview Date</label>
												<div class='input-group date' id='datepicker6<?php echo $fetch->id; ?>'>
												<input type="text" name="intrvw_dt3rd" id="intrvw_dt3rd<?php echo $fetch->id; ?>" class="form-control" autocomplete="off" value="<?php echo $nw_ftch->intrvw_date;?>"  placeholder="YYYY-MM-DD" required>
												<span class="input-group-addon">
												  <span class="glyphicon glyphicon-calendar"></span>
												</span>
												</div>	
												</div>

											</div>
											
											<input type="hidden" name="intrvw_hdnid3rd" id="intrvw_hdnid3rd<?php echo $fetch->id; ?>" value="<?php echo $fetch->id;?>">

											<div class="col-lg-4">

				                                <div class="form-group">
												
				                                  <label for="interview-timing">Interview Time</label><br>
												  
												<div class='input-group date' id='datepicker7<?php echo $fetch->id; ?>'>
												<input type="text" name="intrvw_time3rd" id="intrvw_time3rd<?php echo $fetch->id; ?>" class="form-control" autocomplete="off" value="<?php echo $nw_ftch->intrvw_time;?>"  placeholder="HH:MM" required>
													<span class="input-group-addon">
												<span class="glyphicon glyphicon-time"></span>
													</span>
												</div>	
												</div>

				                            </div>
											
											
											<div class="col-lg-4">
											
											
							<div class="input_fields_wraptwo">

                    			<div class="col-lg-12">                                                              

                                   <div class="col-lg-10">

                                       <div class="form-group">

                                         <label for="person_name">Person Name</label>

                                        

                                       </div> 

                                    </div>                  

                                   <div class="col-lg-2">

                                     <div class="form-group">

                                    <button class="btn btn-primary btn-xs addtwo_field_button">+</button>

                                     </div>

                                    </div> 
							</div>

                         <?php 

                                $uid = $nw_ftch->unique_id;
                                $qry=mysqli_query($con, "SELECT x.* FROM `hr_interview_3rdrnd_cvshrtlst_persons` x WHERE x.unique_id = '$uid' AND x.status='1'");

                     $l = 1;      

                           while($res=mysqli_fetch_assoc($qry)) {   ?>

                        <div id="appendtwo"class="col-lg-12">                                                              

                                   <div class="col-lg-10">

                                       <div class="form-group">

                                         <input type="text" id="prsn3rd<?php echo $fetch->id; ?>" name="prsn3rd[]" class="form-control" placeholder="Enter Person Name" value="<?php echo $res['person_name'];?>"
													required>

                                       </div> 

                                    </div>                  

                                <?php if($l > 1) { ?>            

                                  <button class="btn btn-danger btn-xs removetwo_field" style="margin-top:3px;">X</button> 

                                  <?php } ?>   	  	

						</div>



								<?php $l++; } //} ?>              			

</div>
											
											
											
											</div>
											
				                            

										</div>
										<input type="submit" name="submit_btn2" id="submit_btn2<?php echo $fetch->id; ?>" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
										

									</form>

								</td>

												</tr>

												<tr> 

												<th>#</th> 
												
												<th>Creation Date</th>

												<th>Interview Date</th> 

												<th>Interview Time</th>
												
												<th>Persons(to take interview)</th>
												
												<th>Action</th>

												<th>
												
												<button id="cmessage3rd<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>

												</th>

												</tr>

<?php		

$qry1 = mysqli_query($con,"SELECT x.*, TIME_FORMAT(x.`intrvw_time`,'%h:%i %p') AS `intrvw_time` FROM `hr_interview_3rdrnd_cvshrtlst` x, `hr_cv_shortlisting_format` z where z.`unique_id` = x.`unique_id` AND z.`id` = ".$fetch->id);

		 					

$p = 1;

	while($fch_qry = mysqli_fetch_object($qry1))

		{

?>	 
												<tr> 

												<td><?php echo $p; ?></td> 
												
												<td><?php echo $fch_qry->created_on; ?></td>

												<td ><?php echo $fch_qry->intrvw_date; ?></td>

												<td><?php echo $fch_qry->intrvw_time; ?></td>

												<td>
												<?php 

                      $unq = $fch_qry->unique_id;

                      $prsn_query = mysqli_query($con , "SELECT y.* FROM `hr_interview_3rdrnd_cvshrtlst_persons` y WHERE y.unique_id = '$unq' AND y.status = '1'");

                          

               while($rows = mysqli_fetch_assoc($prsn_query)){

                     

                    echo "<li>".$rows['person_name']."</li>";}?>
												</td>
												
												<td>
												<?php if($fch_qry->is_mail_sent == 'Sent') { ?>
												<a href="#?mailid=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Mail has been Sent</b></a>
												<?php } else if($fch_qry->is_mail_sent == 'Pending') { ?>
												<a href="mngcv.php?mailid=<?php echo $fetch->id; ?>"style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Send Mail</b></a>
												<?php } else{?>
												
												<?php }?>
												</td>

												<td>&nbsp;</td>												

												</tr> 

												

 <?php $p++; }	?> 

												</table> 

								</td>
							</tr>

									

										
							
								
								
					<tr id="showdetail<?php echo $fetch->id;?>"> 

								<td colspan='12'>

												<table class="table table-striped" border='5' bordercolor="darkred">

												<tr>

												<td colspan='5'>

									<form name="remark_frm" method="post">
									
									    <input type="hidden" id="remark_id<?php echo $fetch->id; ?>" name="remark_id" value="<?php echo $fetch->id; ?>"> 

										<div class="col-lg-12">

                                            <div class="col-lg-4">

                                              <div class="form-group">

                                              	<label for="remark">Remarks</label>
												
												<?php if ($fetch->interview_rounds_update == 'Reject' || $fetch->interview_rounds_update == '2nd Round' || $fetch->interview_rounds_update == '3rd Round' || $fetch->interview_rounds_update == 'Approved'){?>
												
												<textarea name="remark_msg" id="remark_msg<?php echo $fetch->id; ?>" class="form-control" rows="3" disabled></textarea>
												
												<?php } else {?>
												
												<textarea name="remark_msg" id="remark_msg<?php echo $fetch->id; ?>" class="form-control" rows="3" required></textarea>
											    <?php }?>
											   </div>
											</div>

										    <div class="col-lg-4">

											    <div class="form-group">

				                                    <label for="interview_round">Select Respective Interview Round</label>
												<?php if ($fetch->interview_rounds_update == 'Reject' || $fetch->interview_rounds_update == '2nd Round' || $fetch->interview_rounds_update == '3rd Round' || $fetch->interview_rounds_update == 'Approved'){?>		
				                                    <select name="intrvw_rnd" id="intrvw_rnd<?php echo $fetch->id;?>" class="form-control" disabled>
													<option value="">--Select Interview Round--</option>
													<option value="1st Round">1st Round</option>
													</select>
												<?php } else{?>
													
													<select name="intrvw_rnd" id="intrvw_rnd<?php echo $fetch->id;?>" class="form-control" required>
													<option value="">--Select Interview Round--</option>
													<option value="1st Round">1st Round</option>
													</select>
												<?php }?>
				                                </div>

											</div>
											<input type="hidden" name="remark_hdnid" id="remark_hdnid<?php echo $fetch->id; ?>" value="<?php echo $fetch->id; ?>">
                                            
                                            											
											<div class="col-lg-4">

				                                <div class="form-group">
												
				                                    

				                                </div>

				                            </div>
				                            

										</div>
										<?php if ($fetch->interview_rounds_update == 'Reject' || $fetch->interview_rounds_update == '2nd Round' || $fetch->interview_rounds_update == '3rd Round' || $fetch->interview_rounds_update == 'Approved'){?>
										<input type="submit" name="sbmtremark" id="sbmtremark<?php echo $fetch->id; ?>" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;" disabled>
										<?php } 
										else{?>
										<input type="submit" name="sbmtremark" id="sbmtremark<?php echo $fetch->id; ?>" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
										<?php }?>

									</form>

												</td>

												</tr>

												<tr> 

												<th>#</th> 
												
												<th>Creation Date</th>

												<th>Remarks</th> 
												
												<th>Selected Round</th>

												<th><button id="cmessage<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>

												</th>

												</tr>

<?php		

$qry_chat = mysqli_query($con, "SELECT * FROM `hr_interview_remarks` WHERE `status` = '1' AND `remark_id` =". $fetch->id." ORDER BY `id` DESC");

		 					

$a = 1;

	while($fch_chat = mysqli_fetch_object($qry_chat))

		{

?>	 
												<tr> 

												<td><?php echo $a; ?></td> 
												
												<td><?php echo $fch_chat->created_on; ?></td>

												<td><?php echo $fch_chat->remark; ?></td>
												
												<td><?php echo $fch_chat->slcted_round; ?></td>

												<td>&nbsp;</td>												

												</tr> 

												

 <?php $a++; }	?> 

												</table> 

								</td>			

					</tr>
	<tr id="show3<?php echo $fetch->id;?>"> 

								<td colspan='12'>

												<table class="table table-striped" border='5' bordercolor="darkred">

												<tr>

												<td colspan='4'>

									<form name="hold_frm" method="post">
									
									    <input type="hidden" id="hold_id<?php echo $fetch->id; ?>" name="hold_id" value="<?php echo $fetch->id; ?>"> 

										<div class="col-lg-12">

                                            <div class="col-lg-4">

                                              <div class="form-group">

                                              	<label for="remark">Hold Remarks</label>
												<textarea name="hold_msg" id="hold_msg<?php echo $fetch->id; ?>"  class="form-control" rows="3" required></textarea>
											   </div>
											</div>

										    <div class="col-lg-4">

											    <div class="form-group">

											   </div>

											</div>
											<input type="hidden" name="hold_hdnid" id="hold_hdnid<?php echo $fetch->id; ?>" value="<?php echo $fetch->id; ?>">			
											<div class="col-lg-4">

				                                <div class="form-group">
												
				                                    

				                                </div>

				                            </div>
				                            

										</div>
										
										<input type="submit" name="sbmthldmsg" id="sbmthldmsg<?php echo $fetch->id; ?>" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
										

									</form>

												</td>

												</tr>

												<tr> 

												<th>#</th> 
												
												<th>Creation Date</th>

												<th>Hold Remarks</th> 

												<th><button id="cmessage3<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>

												</th>

												</tr>

<?php		

$qry_chat = mysqli_query($con, "SELECT * FROM `hr_interview_1strnd_cvshrtlst_hold` WHERE `status` = '1' AND `hold_id` =". $fetch->id." ORDER BY `id` DESC");

		 					

$b = 1;

	while($fch_msg = mysqli_fetch_object($qry_chat))

		{

?>	 
												<tr> 

												<td><?php echo $b; ?></td> 
												
												<td><?php echo $fch_msg->created_on; ?></td>

												<td><?php echo $fch_msg->hold_msg; ?></td>

												<td>&nbsp;</td>												

												</tr> 

												

 <?php $b++; }	?> 

												</table> 

								</td>			

					</tr>	

<tr id="show2<?php echo $fetch->id;?>"> 

								<td colspan='12'>

												<table class="table table-striped" border='5' bordercolor="darkred">

												<tr>

												<td colspan='4'>

									<form name="reject_frm" method="post">
									
									    <input type="hidden" id="reject_id<?php echo $fetch->id; ?>" name="reject_id" value="<?php echo $fetch->id; ?>"> 

										<div class="col-lg-12">

                                            <div class="col-lg-4">

                                              <div class="form-group">

                                              	<label for="reject">Reject Remarks</label>
												<textarea name="reject_msg" id="reject_msg<?php echo $fetch->id; ?>"  class="form-control" rows="3" required></textarea>
											   </div>
											</div>

										    <div class="col-lg-4">

											    <div class="form-group">

											   </div>

											</div>
											<input type="hidden" name="reject_hdnid" id="reject_hdnid<?php echo $fetch->id; ?>" value="<?php echo $fetch->id; ?>">			
											<div class="col-lg-4">

				                                <div class="form-group">
												
				                                    

				                                </div>

				                            </div>
				                            

										</div>
										
										<input type="submit" name="sbmtrjctmsg" id="sbmtrjctmsg<?php echo $fetch->id; ?>" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
										

									</form>

												</td>

												</tr>

												<tr> 

												<th>#</th> 
												
												<th>Creation Date</th>

												<th>Reject Remarks</th> 

												<th><button id="cmessage2<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>

												</th>

												</tr>

<?php		

$qry_chat = mysqli_query($con, "SELECT * FROM `hr_interview_1strnd_cvshrtlst_reject` WHERE `status` = '1' AND `reject_id` =". $fetch->id." ORDER BY `id` DESC");

		 					

$b = 1;

	while($fch_msg = mysqli_fetch_object($qry_chat))

		{

?>	 
												<tr> 

												<td><?php echo $b; ?></td> 
												
												<td><?php echo $fch_msg->created_on; ?></td>

												<td><?php echo $fch_msg->reject_msg; ?></td>

												<td>&nbsp;</td>												

												</tr> 

												

 <?php $b++; }	?> 

												</table> 

								</td>			

					</tr>									
										

<?php $i++; } ?>

<?php // Error Message For Record Not Found.

  if(isset($Error_message))

    {

  echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";

    }

?>

                                        </tbody>

                                    </table>

<?php 

//Displaying Pagination. 

 if(!isset($_GET['fname']) && !isset($_GET['frmdate']))

    {

   echo $pagination;

    }

?>
							</div>



								 </div>

								<!-- /.table-responsive -->

								

							</div>

							<!-- panel body ends-->



  





                     </div>



                </div>
			

        

<!-- /row ends here -->



       

        <!-- /#page-wrapper -->



   

<!-- /#wrapper -->





 <!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>
		
		<script type="text/javascript">
    $(function () {
        $("#select1").change(function () {
            if ($(this).val() !== "") {
                $("#cvfname").show();
            } else {
                $("#cvfname").hide();
            }
        });
    });
</script>
<script type="text/javascript">
    $(function () {
        $("#select1").change(function () {
            if ($(this).val() !== "") {
                document.getElementById("submitdt").style.position = "absolute";
            } 
        });
    });
</script>
		
<script>
      $(function () {
        $('#datepicker1,#datepicker2').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
</script>



</body>

</html>