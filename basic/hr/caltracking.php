<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
$sesid = $_SESSION['ERP_SESS_ID'];

$history="-1";
if(isset($_POST['cltrcsubmit'])){
  $jd_no = $_POST['jd_no'];
  $job_title =  mysqli_real_escape_string($con , $_POST['job_title']);
  $ctname = mysqli_real_escape_string($con, $_POST['ctname']);
  $contact = $_POST['contact'];
  $email = mysqli_real_escape_string($con , $_POST['email']);
  $experience = mysqli_real_escape_string($con , $_POST['experience']);
  $location = mysqli_real_escape_string($con , $_POST['location']);
  $ctc = mysqli_real_escape_string($con , $_POST['ctc']);
  $remark = mysqli_real_escape_string($con , $_POST['remarks']);
  $created_on = date('Y-m-d H:i:s');
  $is_shortlisted = "Pending";
  $is_mail_sent = "Pending";

  $insquery = "INSERT INTO hr_call_tracking (jd_no, job_title, name, contact, email, experience, location, ctc, remarks, status, created_on, is_shortlisted, is_mail_sent, inserted_by) VALUES ('$jd_no', '$job_title', '$ctname', '$contact', '$email', '$experience', '$location', '$ctc', '$remark', '1', '$created_on', '$is_shortlisted', '$is_mail_sent', '$sesid')";

  $sql = mysqli_query($con, $insquery);
  if($sql){ 
    $msg = "Call Tracking Details Added Successfully."; 
    $history="-2";
  }
}?>

<!DOCTYPE html>

<html lang="en">

<head>

     <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Call Tracking :" ;} ?> : Suryam Group</title>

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

        <!-- <script src="../js/bootstrap.min.js"></script> -->


        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->


        <link rel="shortcut icon" href="../images/favicon.png" />
		
		<!-- Used For Auto Typing Search -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />		
		<!-- // Used For Auto Typing Search-->

        <!--Clock-->

        <script src="../js/clock.js" type="text/javascript"></script>
		

<!--//Clock-->
<!-- Prevent duplicate entry while refreshing page *start* -->
<script>
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>
<!-- Prevent duplicate entry while refreshing page *end* -->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>

<script>
    $(document).ready(function() {
    $("#jd_no").change(function() { 
	//alert("xyz");
        var jdno = $("#jd_no").val();
		//alert(jdno);
        if(jdno != "") {
          $.ajax({
            url:"caltracking_bind_job_title.php",
            data:{jd_no:jdno},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              
			  var str = resp;

            var info = str.split("*");

			document.getElementById("job_title").value = info[0];
            }
          });
        } 
    });
	});
</script>

<script type="text/javascript">

$(document).ready(function(){

$("#cltrcsubmit").click(function(){
	
var jd_no = $("#jd_no").val();

//var job_title = $("#job_title").val();

var ctname = $("#ctname").val();

var contact = $("#contact").val();

var email = $("#email").val();

var experience = $("#experience").val();

var location = $("#location").val();

var ctc = $("#ctc").val();

var remarks = $("#remarks").val();

var no = /^[0-9]+\.?[0-9]*$/;


if (jd_no == ''){

$('#jd_no').css("border","2px solid #ec1313");

alert("Select Jd Number");

$('#jd_no').focus();

return false;

}

else if (ctname == '')

{

$('#jd_no').css("border","1px solid #D3D3D3");

$('#ctname').css("border","2px solid #ec1313");

alert("Enter Your Name");

$('#ctname').focus();

return false;

}

else if(contact == ''){

$('#jd_no, #ctname').css("border","1px solid #D3D3D3");

$('#contact').css("border","2px solid #ec1313");

alert("Enter Contact Number");

$('#contact').focus();

return false;

}

else if(isNaN(contact)){

$('#jd_no, #ctname').css("border","1px solid #D3D3D3");

$('#contact').css("border","2px solid #ec1313");

alert("Enter Contact in Number Format");

$('#contact').focus();

return false;

}

else if(email == ''){

$('#jd_no, #ctname, #contact').css("border","1px solid #D3D3D3");

$('#email').css("border","2px solid #ec1313");

alert("Enter email Address");

$('#email').focus();

return false;

}

else if(!email.match(/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/)){
	
alert("Enter email Address in Proper Format");
	   
document.getElementById("email").focus();
	   
return false;

}

else if(experience == ''){

$('#jd_no, #ctname, #contact, #email').css("border","1px solid #D3D3D3");

$('#experience').css("border","2px solid #ec1313");

alert("Enter Experience");

$('#experience').focus();

return false;

}

else if(location == ''){

$('#jd_no, #ctname, #contact, #email, #experience').css("border","1px solid #D3D3D3");

$('#location').css("border","2px solid #ec1313");

alert("Enter Location");

$('#location').focus();

return false;

}

else if(ctc == ''){

$('#jd_no, #ctname, #contact, #email, #experience, #location').css("border","1px solid #D3D3D3");

$('#ctc').css("border","2px solid #ec1313");

alert("Enter CTC");

$('#ctc').focus();

return false;

}

else if(remarks == ''){

$('#jd_no, #ctname, #contact, #email, #experience, #location, #ctc').css("border","1px solid #D3D3D3");

$('#remarks').css("border","2px solid #ec1313");

alert("Enter Remarks");

$('#remarks').focus();

return false;

}


else {

	return true;

}

});

});

</script>

<script>

   $(function () {

    $('#datetimepicker1').datetimepicker({



      format:'YYYY-MM-DD',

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

               <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Call Tracking Format :" ;} ?></h4>

               <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>

               <span style="float:right;">

                            <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

                         </span> 

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

                <div class="row"><!-- main-->

                      	  



                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

                    	<fieldset><legend><h5><b>Call Tracking Details:</b></h5></legend>

						<div class="col-lg-12">

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="jd_num">Select JD Number :</label>

                    				<select name="jd_no" id="jd_no" class="form-control">

												<option value="">--Select--</option>

                                            <?php

                                                $lquery =mysqli_query ($con , "SELECT * FROM  hr_job_description WHERE status='1' ");

                                                

                                                while ($resu = mysqli_fetch_object($lquery))

                                                {

                                                    echo '<option value="'. $resu->jdno .'">'. $resu->jdno .'('.$resu->job_title.')</option> ';

                                                }

                                            ?>

                                    </select> 

                    			</div>

                    		</div>
							
							<div class="col-lg-6">

                    		<div class="form-group">

                    				<label for="job_title">Job Title :</label>

                    				<input type="text" name="job_title" id="job_title" class="form-control"  placeholder="Job Title" autocomplete="off" readonly="">
									
							</div>

                    		</div>
                    		

                    	</div>

                    	  <div class="col-lg-12">

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="namee">Name :</label>

                    				<input type="text" name="ctname" id="ctname" class="form-control"  placeholder="Name" autocomplete="off">

                    			</div>

                    		</div>

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="contact">Contact :</label>

                    				<input type="text" name="contact" id="contact" class="form-control"  placeholder="Contact" autocomplete="off" maxlength="10">

								</div>

                    		</div>

                    	  </div>

                    	<div class="col-lg-12">

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="email">Email :</label>

                    				<input type="email" name="email" id="email" class="form-control" placeholder="Email" autocomplete="off">

                    			</div>

                    		</div>

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="experience">Experience :</label>

                    				<input type="text" name="experience" id="experience" class="form-control" placeholder="Experience" autocomplete="off">

                    		</div>

                    		</div>

                    	</div>

                    	<div class="col-lg-12">

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="location">Location :</label>

                    				<input type="text" name="location" id="location" class="form-control" placeholder="Location" autocomplete="off">

                    			</div>

                    		</div>

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="ctc">CTC :</label>

                    				<input type="text" name="ctc" id="ctc" class="form-control"  placeholder="CTC" autocomplete="off">

                    			</div>

                    		</div>

                    	</div>
						  
						<div class="col-lg-12">

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="remarks">Remarks :</label>

                    				<textarea name="remarks" id="remarks" class="form-control" placeholder="Remarks" autocomplete="off"></textarea>

                    			</div>

                    		</div>

                    		<div class="col-lg-6">

                    			

                    		</div>

                    	</div>

                    	</fieldset>

                    	<div class="col-lg-12">
							<input type="submit" name="cltrcsubmit" id ="cltrcsubmit" value="ADD CALL TRACKING" class="btn btn-success mr-2" style="float:right;">
						</div>



		

</form>

<p style="padding-top:20px;">&nbsp;</p>

</div><!-- mainends-->

</div><!--page wrapper-->





<?php require_once('../footer.php'); ?>



	</div><!-- wrapper-->
	<!-- Metis Menu Plugin JavaScript -->
		
		<script type="text/javascript">
		$(document).ready(function () {
	  //alert("xx");
      $('#jd_no').selectize({
          sortField: 'text'
			});
		});
		</script> 


        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>



</body>

</html>

	 

                              



                             

                          

 

                              



                             	

                        



