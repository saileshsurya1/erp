

<?php require_once('../auth.php'); ?>

<?php require_once('authSadmin.php'); ?>

<?php require_once('../config.php'); ?>



<?php 

if(isset($_POST['wlkinintvw'])){



    $walkin_dte = $_POST['walkin_dte'];

	

	$jd_no = $_POST['jd_no'];

	$job_title =  mysqli_real_escape_string($con , $_POST['job_title']);

	$email = mysqli_real_escape_string($con , $_POST['email']);

	$experience = mysqli_real_escape_string($con , $_POST['experience']);

	$location = mysqli_real_escape_string($con , $_POST['location']);

	$ctc = mysqli_real_escape_string($con , $_POST['ctc']);

	$expectedCTC = mysqli_real_escape_string($con , $_POST['expectedctc']);

  $cndt_nme = mysqli_real_escape_string($con, $_POST['cndt_nme']);

  $phone_no = mysqli_real_escape_string($con, $_POST['phone_no']);

    //$post_id = mysqli_real_escape_string($con, $_POST['post_id']);

    $job_infrmton = mysqli_real_escape_string($con, $_POST['job_infrmton']);

    $techncl_intrvwr_id = $_POST['techncl_intrvwr_id'];

    $techncl_intrvwr_rmrks = mysqli_real_escape_string($con, $_POST['techncl_intrvwr_rmrks']);

    $final_intrvwr_id = $_POST['final_intrvwr_id'];

    $final_intrvwr_rmrks = mysqli_real_escape_string($con, $_POST['final_intrvwr_rmrks']);

    $intvw_stats = mysqli_real_escape_string($con, $_POST['intvw_stats']);

    $created_on = date('Y-m-d H:i:s');

	$unique_id = date("Ymdhis");

	$dept_id = mysqli_real_escape_string($con, $_POST['dept_id']);

	

	//new added field

	$fa_sp_name = mysqli_real_escape_string($con , $_POST['fa_sp_name']);



	$addrs = mysqli_real_escape_string($con , $_POST['addrs']);

	

	//echo $dept_id;

	

	$selected_interview_round = "1st Round";

	//$interview_round1 = "Pending";

	$interview_round2 = "Pending";

	$interview_round3 = "Pending";

	$interview_round_hold = "Pending";

	$interview_round_reject = "Pending";

	$interview_rounds_update = "1st Round";

	$final_rnd_approve = "Pending";

	

	$intrvw_date = "";

	$intrvw_time = "00:00";

	$persons ="";

	$creation_date = date('Y-m-d H:i:s');

	$prsn_name="x";

	$mail_sent = "Pending";

	$is_reschedule = "";

	

	$from_cvshrtlst_or_walkin = "walkin";



    $query = "INSERT INTO `hr_walk_in_interview`(`unique_id`, `jd_no`, `job_title`, `email`, `location`, `experience`, `ctc`, `expected_ctc`, `walkin_dte`, `cndt_nme`, `phone_no`, `job_infrmton`, `techncl_intrvwr_id`, `techncl_intrvwr_rmrks`, `final_intrvwr_id`, `final_intrvwr_rmrks`, `intvw_stats`, `created_on`, `status`, `dept_id`, `selected_interview_round`, `selected_interview_round_two`, `selected_interview_round_three`, `selected_interview_round_hold`, `selected_interview_round_reject`, `interview_rounds_update`, `final_round_approve`, `fa_sp_name`, `addrs`) VALUES ('$unique_id', '$jd_no', '$job_title', '$email', '$location', '$experience', '$ctc', '$expectedCTC', '$walkin_dte', '$cndt_nme', '$phone_no', '$job_infrmton', '$techncl_intrvwr_id', '$techncl_intrvwr_rmrks', '$final_intrvwr_id', '$final_intrvwr_rmrks', '$intvw_stats', '$created_on', '1', '$dept_id', '$selected_interview_round', '$interview_round2', '$interview_round3', '$interview_round_hold', '$interview_round_reject', '$interview_rounds_update', '$final_rnd_approve', '$fa_sp_name', '$addrs')";

	

	//echo "INSERT INTO `hr_walk_in_interview`(`unique_id`, `jd_no`, `job_title`, `email`, `location`, `experience`, `ctc`, `walkin_dte`, `cndt_nme`, `phone_no`, `job_infrmton`, `techncl_intrvwr_id`, `techncl_intrvwr_rmrks`, `final_intrvwr_id`, `final_intrvwr_rmrks`, `intvw_stats`, `created_on`, `status`, `dept_id`, `selected_interview_round`, `selected_interview_round_two`, `selected_interview_round_three`, `selected_interview_round_hold`, `selected_interview_round_reject`, `interview_rounds_update`, `final_round_approve`) VALUES ('$unique_id', '$jd_no', '$job_title', '$email', '$location', '$experience', '$ctc', '$walkin_dte', '$cndt_nme', '$phone_no', '$job_infrmton', '$techncl_intrvwr_id', '$techncl_intrvwr_rmrks', '$final_intrvwr_id', '$final_intrvwr_rmrks', '$intvw_stats','$created_on', '1', '$dept_id', '$selected_interview_round', '$interview_round2', '$interview_round3', '$interview_round_hold', '$interview_round_reject', '$interview_rounds_update', '$final_rnd_approve')";

	

	$sql = mysqli_query($con,$query);

	

	if($sql){

		

	//$mergeqry = "INSERT INTO hr_onboarding_cvshortlisting_walkin_merge (unique_id, jd_no, per_name, total_exp, phone_no, email_id, apply_pos, cur_loc, final_round_approve, from_cvshrtlst_or_walkin, creation_date, status) VALUES ('$unique_id', '$jd_no', '$cndt_nme', '$experience', '$phone_no', '$email', '$job_title', '$location',  '$final_rnd_approve', '$from_cvshrtlst_or_walkin', '$created_on', '1')";

	

	//$mergesql = mysqli_query($con, $mergeqry);

	

	$query2="INSERT INTO `hr_interview_2ndrnd_walkin` (`intrvw_date`,`intrvw_time`,`unique_id`,`created_on`,`status`,`is_mail_sent`,`is_reschedule`) VALUES ('$intrvw_date','$intrvw_time','$unique_id','$creation_date', '1', '$mail_sent', '$is_reschedule')";

	

    $sql2 = mysqli_query($con, $query2);

	

	if($sql2){

		$prsn =count($prsn_name);



	for($i=0; $i<$prsn; $i++)



	{



		$prsn_nm = mysqli_real_escape_string($con,$prsn_name[$i]);



		$insc = mysqli_query($con , "INSERT INTO hr_interview_2ndrnd_walkin_persons(person_name,unique_id,created_on,status) VALUES('$prsn_nm','$unique_id','$creation_date','1')");



	}

		

	}

	

	$query3="INSERT INTO `hr_interview_3rdrnd_walkin` (`intrvw_date`,`intrvw_time`,`unique_id`,`created_on`,`status`,`is_mail_sent`,`is_reschedule`) VALUES ('$intrvw_date','$intrvw_time','$unique_id','$creation_date', '1', '$mail_sent', '$is_reschedule')";

	

    $sql3 = mysqli_query($con, $query3);

	

	if($sql3){

		$prsn =count($prsn_name);



	for($i=0; $i<$prsn; $i++)



	{



		$prsn_nm = mysqli_real_escape_string($con,$prsn_name[$i]);



		$insc = mysqli_query($con , "INSERT INTO hr_interview_3rdrnd_walkin_persons(person_name,unique_id,created_on,status) VALUES('$prsn_nm','$unique_id','$creation_date','1')");



	}

		

	}

	}

	if($sql){



        $msg ="Walk In Interview Added Successfully.";

    }



}



?>



<?php 

if(isset($_POST['upwlkinintvw'])){



$id= $_GET['id'];

$intvw_stats = mysqli_real_escape_string($con, $_POST['intvw_stats']);

$email = mysqli_real_escape_string($con , $_POST['email']);

$experience = mysqli_real_escape_string($con , $_POST['experience']);

$location = mysqli_real_escape_string($con , $_POST['location']);

$ctc = mysqli_real_escape_string($con , $_POST['ctc']);

$fa_sp_name = mysqli_real_escape_string($con , $_POST['fa_sp_name']);

$addrs = mysqli_real_escape_string($con , $_POST['addrs']);

$dept_id = mysqli_real_escape_string($con, $_POST['dept_id']);



$upsql = mysqli_query($con, "UPDATE `hr_walk_in_interview` SET `email`= '$email', `experience`= '$experience', `location`= '$location', `ctc`= '$ctc', `fa_sp_name`= '$fa_sp_name', `addrs`= '$addrs', `dept_id`= '$dept_id', `intvw_stats`= '$intvw_stats' WHERE `id`=".$id );



  if($upsql){



        $msg ="Walk In Interview Updated Successfully.";

    }



}





?>



<?php

if(isset($_GET['id'])){



    $id = $_GET['id'];





$qry = mysqli_query($con, "SELECT x.*,z.`fullname` as `tech_intvw_nm`, (select z.`fullname` from `mstr_emp` z  WHERE x.`final_intrvwr_id` = z.`id`) as `finl_intvw_nm` FROM `hr_walk_in_interview` x,`mstr_emp` z WHERE x.`techncl_intrvwr_id` = z.`id` AND x.`id`='$id'");



$result = mysqli_fetch_object($qry);

}





 ?>





<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       

        <title><?php if(isset($_GET['id'])) { echo "Update Walk In Interview :"; } else { echo "Add Walk In Interview :" ;} ?> : Suryam Group</title>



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



        <!--Clock-->



        <script src="../js/clock.js" type="text/javascript"></script>



<!--//Clock-->





<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<script>

$(document).ready(function() { 

  startclock ();

})

</script>



<script>

  if ( window.history.replaceState ) {

        window.history.replaceState( null, null, window.location.href );

    }

</script>



 <script type="text/javascript">//serach option in select box





   $(document).ready(function () {

      $("#techncl_intrvwr_id").selectize({

          sortField: 'text'

      });

        $("#final_intrvwr_id").selectize({

          sortField: 'text'

      });

	  $('#jd_no').selectize({

          sortField: 'text'

			});

  });





</script> 

<script>



   $(function () {



    $('#datetimepicker1').datetimepicker({



      format:'YYYY-MM-DD',

      

      widgetPositioning:{

        horizontal: 'auto',

        vertical: 'bottom'

       

    }

      



    });



  });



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



<script>

// Form Validation

$(document).ready(function(){

	

$("#wlkinintvw").click(function(){

var jd_no = $("#jd_no").val();	

var email = $("#email").val();

var experience = $("#experience").val();

var location = $("#location").val();

var ctc = $("#ctc").val();

var expectedctc = $("#expectedctc").val();

var walkin_dte = $("#walkin_dte").val();

var cndt_nme = $("#cndt_nme").val();

var phone_no = $("#phone_no").val();

var post_id = $("#post_id").val();

var job_infrmton = $("#job_infrmton").val();

var techncl_intrvwr_id = $("#techncl_intrvwr_id").val();

var techncl_intrvwr_rmrks = $("#techncl_intrvwr_rmrks").val();

var final_intrvwr_id = $("#final_intrvwr_id").val();

var final_intrvwr_rmrks = $("#final_intrvwr_rmrks").val();

var intvw_stats = $("#intvw_stats").val();

var dept_id = $("#dept_id").val();



var fa_sp_nm = $("#fa_sp_name").val();



var addrs = $("#addrs").val();



// Checking for Blank Fields.

if (jd_no == ''){

$('#jd_no').css("border","2px solid #ec1313");

alert("Select Jd Number");

$('#jd_no').focus();

return false;

}



else if(walkin_dte ==''){

$('#jd_no').css("border","1px solid #D3D3D3");	

$('#walkin_dte').css("border","2px solid #ec1313");

alert("Enter Walk In Date.");

$('#walkin_dte').focus();

return false;

}



else if(cndt_nme ==''){

$('#jd_no, #walkin_dte').css("border","1px solid #D3D3D3");

$('#cndt_nme').css("border","2px solid #ec1313");

alert("Enter Candidate Name.");

$('#cndt_nme').focus();

return false;

}



else if(fa_sp_nm ==''){

$('#jd_no, #walkin_dte, #cndt_nme').css("border","1px solid #D3D3D3");

$('#fa_sp_name').css("border","2px solid #ec1313");

alert("Enter Father/Spouse Name.");

$('#fa_sp_name').focus();

return false;

}

else if(addrs ==''){

$('#jd_no, #walkin_dte, #cndt_nme, #fa_sp_name').css("border","1px solid #D3D3D3");

$('#addrs').css("border","2px solid #ec1313");

alert("Enter Address.");

$('#addrs').focus();

return false;

}

else if(phone_no ==''){

$('#jd_no,#walkin_dte,#cndt_nme,#fa_sp_name,#addrs').css("border","1px solid #D3D3D3");

$('#phone_no').css("border","2px solid #ec1313");

alert("Enter Phone Number.");

$('#phone_no').focus();

return false;

}



else if(email == ''){

$('#jd_no,#walkin_dte,#cndt_nme,#phone_no,#fa_sp_name,#addrs').css("border","1px solid #D3D3D3");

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



else if(job_infrmton ==''){

$('#jd_no,#email,#walkin_dte,#cndt_nme,#phone_no,#fa_sp_name,#addrs').css("border","1px solid #D3D3D3");

$('#job_infrmton').css("border","2px solid #ec1313");

alert("Enter How Did You Get To Know About This Interview Schedule?");

$('#job_infrmton').focus();

return false;

}



else if(experience == ''){

$('#jd_no,#email,#walkin_dte,#cndt_nme,#phone_no,#job_infrmton,#fa_sp_name,#addrs').css("border","1px solid #D3D3D3");

$('#experience').css("border","2px solid #ec1313");

alert("Enter Experience");

$('#experience').focus();

return false;

}



else if(location == ''){

$('#jd_no,#email,#walkin_dte,#cndt_nme,#phone_no,#job_infrmton,#experience,#fa_sp_name,#addrs').css("border","1px solid #D3D3D3");

$('#location').css("border","2px solid #ec1313");

alert("Enter Location");

$('#location').focus();

return false;

}



else if(ctc == ''){

$('#jd_no,#email,#walkin_dte,#cndt_nme,#phone_no,#job_infrmton,#experience,#location,#fa_sp_name,#addrs').css("border","1px solid #D3D3D3");

$('#ctc').css("border","2px solid #ec1313");

alert("Enter CTC");

$('#ctc').focus();

return false;

}

else if(expectedctc == ''){
	$('#jd_no,#email,#walkin_dte,#cndt_nme,#phone_no,#job_infrmton,#experience,#location,#fa_sp_name,#addrs,#ctc').css("border","1px solid #D3D3D3");
	$('#expectedctc').css("border","2px solid #ec1313");
	alert("Enter CTC");
	$('#expectedctc').focus();
	return false;
}


else if(techncl_intrvwr_id ==''){

$('#jd_no,#email,#walkin_dte,#cndt_nme,#phone_no,#job_infrmton,#experience,#location,#ctc,#fa_sp_name,#addrs').css("border","1px solid #D3D3D3");

$('#techncl_intrvwr_id').css("border","2px solid #ec1313");

alert("Select Technical Interviewer.");

$('#techncl_intrvwr_id').focus();

return false;

}



else if(techncl_intrvwr_rmrks ==''){

$('#jd_no,#email,#walkin_dte,#cndt_nme,#phone_no,#job_infrmton,#experience,#location,#ctc,#techncl_intrvwr_id,#fa_sp_name,#addrs').css("border","1px solid #D3D3D3");

$('#techncl_intrvwr_rmrks').css("border","2px solid #ec1313");

alert("Enter Remarks.");

$('#techncl_intrvwr_rmrks').focus();

return false;

}



else if(final_intrvwr_id ==''){

$('#jd_no,#email,#walkin_dte,#cndt_nme,#phone_no,#job_infrmton,#experience,#location,#ctc,#techncl_intrvwr_id,#techncl_intrvwr_rmrks,#fa_sp_name,#addrs').css("border","1px solid #D3D3D3");

$('#final_intrvwr_id').css("border","2px solid #ec1313");

alert("Select Final Interviewer.");

$('#final_intrvwr_id').focus();

return false;

}



else if(final_intrvwr_rmrks ==''){

$('#jd_no,#email,#walkin_dte,#cndt_nme,#phone_no,#job_infrmton,#experience,#location,#ctc,#techncl_intrvwr_id,#techncl_intrvwr_rmrks,#final_intrvwr_id,#fa_sp_name,#addrs').css("border","1px solid #D3D3D3");

$('#final_intrvwr_rmrks').css("border","2px solid #ec1313");

alert("Enter Remarks.");

$('#final_intrvwr_rmrks').focus();

return false;

}



else if(intvw_stats ==''){

$('#jd_no,#email,#walkin_dte,#cndt_nme,#phone_no,#job_infrmton,#experience,#location,#ctc,#techncl_intrvwr_id,#techncl_intrvwr_rmrks,#final_intrvwr_id,#final_intrvwr_rmrks,#fa_sp_name,#addrs').css("border","1px solid #D3D3D3");

$('#intvw_stats').css("border","2px solid #ec1313");

alert("Select Status.");

$('#intvw_stats').focus();

return false;

}

else if(dept_id ==''){

$('#jd_no,#email,#walkin_dte,#cndt_nme,#phone_no,#job_infrmton,#experience,#location,#ctc,#techncl_intrvwr_id,#techncl_intrvwr_rmrks,#final_intrvwr_id,#final_intrvwr_rmrks,#intvw_stats,#fa_sp_name,#addrs').css("border","1px solid #D3D3D3");

$('#dept_id').css("border","2px solid #ec1313");

alert("Select Department.");

$('#dept_id').focus();

return false;

}

else {

	return true;

}



});

});



</script>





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

                    <div class="col-lg-12">

                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Walk In Interview :"; } else { echo "Add Walk In Interview :" ;} ?></h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->  

				<span style="float:right;">

					<button onClick='javascript:location.href="mngwalkinintvw.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

				</span>					

				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

					<form name="form" method="post" class="forms-sample">

				<fieldset>

                    <legend><h5><b>Basic:</b></h5></legend>	

					<div class="col-lg-12">



                    		<div class="col-lg-6">



                    			<div class="form-group">



                    				<label for="jd_num">Select JD Number :</label>



                    				<select name="jd_no" id="jd_no" class="form-control">

									

									<?php

                                          if(isset($_GET['id'])){



                                            echo '<option value="'.$result->jd_no.'">'.$result->jd_no. '</option>';

                                          }



                                         ?>



												<option value="">--Select--</option>



                                            <?php

											

												if(!isset($_GET['id'])){

                                                $lquery =mysqli_query ($con , "SELECT * FROM  hr_job_description WHERE status='1' ");



                                                



                                                while ($resu = mysqli_fetch_object($lquery))



                                                {



                                                   echo '<option value="'. $resu->jdno .'">'. $resu->jdno .'('.$resu->job_title.')</option> ';



                                                }

											}



                                            ?>



                                    </select> 



                    			</div>



                    		</div>

							

							<div class="col-lg-6">



                    		<div class="form-group">



                    				<label for="job_title">Job Title :</label>



                    				<input type="text" name="job_title" id="job_title" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $result->job_title;} ?>" placeholder="Job Title" autocomplete="off" readonly="">

									

							</div>



                    		</div>

                    		



                    	</div>

                           

                        <div class="col-lg-12">



                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="">Walk In Date</label>

                                        <div class='input-group date' id='datetimepicker1'>

                                             <input type="text" name="walkin_dte"  id="walkin_dte" autocomplete="off" value= "<?php if(isset($_GET['id'])){ echo $result->walkin_dte;} ?>" required="" class="form-control"  placeholder="YYYY-MM-DD" <?php if(isset($_GET['id'])) {echo 'readonly';}?>>

                                                <span class="input-group-addon">

                                                  <span class="glyphicon glyphicon-calendar"></span>

                                                </span>

                                        </div>

                                </div>



                            </div>

                            <div class="col-lg-6">

                                <div class="form-group">



                                    <label for="cndt_nme">Candidate Name</label>



                                    <input type="text" name="cndt_nme" id="cndt_nme" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $result->cndt_nme;} ?>" placeholder="Candidate Name" autocomplete="off" <?php if(isset($_GET['id'])) {echo 'readonly';}?>>





                                </div>

                            </div>        



                        </div> 

					  

					  <div class="col-lg-12">

						<div class="col-lg-6">

							<div class="form-group">

								<label for="father/spouse">Father's/Spouse Name</label>



								<input type="text" name="fa_sp_name" id="fa_sp_name" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $result->fa_sp_name;} ?>" placeholder="Father's/Spouse Name" autocomplete="off">	

							</div>

						</div>

						<div class="col-lg-6">

							<div class="form-group">

								<label for="address">Address</label>

									

								<textarea name="addrs" id="addrs" class="form-control" rows="3" autocomplete="off"><?php if(isset($_GET['id'])){ echo $result->addrs; } ?></textarea>

							</div>

						</div>

					  </div>

					  

                      <div class="col-lg-12">

                          <div class="col-lg-6">

                                <div class="form-group">



                                    <label for="phone_no">Phone Number</label>



                                    <input type="text" name="phone_no" id="phone_no" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $result->phone_no;} ?>" placeholder="Phone Number" autocomplete="off" <?php if(isset($_GET['id'])) {echo 'readonly';}?>>





                                </div>

                            </div>

                            <div class="col-lg-6">

                                <div class="form-group">



                                    <label for="email">Email :</label>



                    				<input type="text" name="email" id="email" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $result->email;}?>" placeholder="Email" autocomplete="off">





                                </div>

                            </div>         



                      </div> 

                      <div class="col-lg-12">



                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="job_infrmton">How Did You Get To Know About This Interview Schedule? (Eg. Naukri/Job Consultant/Other Sources)</label>

                                      <input type="text" name="job_infrmton" id="job_infrmton" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $result->job_infrmton;} ?>" placeholder="Eg. Naukri/Job Consultant/Other Sources" autocomplete="off" <?php if(isset($_GET['id'])) {echo 'readonly';}?>>

                                </div>



                            </div>

							<div class="col-lg-6">



                    			<div class="form-group" style="padding-top: 18px;">



                    				<label for="experience">Experience :</label>



                    				<input type="text" name="experience" id="experience" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $result->experience;} ?>" placeholder="Experience" autocomplete="off">



                    		</div>



                    		</div>

       



                      </div> 

					  <div class="col-lg-12">



                    		<div class="col-lg-6">



                    			<div class="form-group">



                    				<label for="location">Location</label>



                    				<select name="location" id="location" class="form-control">

										<?php

										$loctnsql = mysqli_query($con, "SELECT x.`lname`, x.id FROM  hr_location x, hr_walk_in_interview y WHERE x.id=y.location AND y.id=". $result->id);

										 $loctnqry = mysqli_fetch_object($loctnsql);

										  //echo $deptqry->dept_name;

			  

                                          if(isset($_GET['id'])){

											echo '<option value="'.$loctnqry->id.'">'.$loctnqry->lname . '</option>';

                                          ?>

										  

										    <option value="">--Select--</option>

												<?php



                                                $lctn_qry =mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'");

												

												while ($lctn_ftch = mysqli_fetch_object($lctn_qry))



                                                {



                                                    echo '<option value="'. $lctn_ftch->id .'">'. $lctn_ftch->lname .'</option> ';



										  }}



                                         if(!isset($_GET['id'])){?>

                                    

											<option value="">--Select--</option>

												<?php



                                                $dept_qry =mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'");

												

												while ($dept_ftch = mysqli_fetch_object($dept_qry))



                                                {



                                                    echo '<option value="'. $dept_ftch->id .'">'. $dept_ftch->lname .'</option> ';



                                                }

											}



                                            ?>



										</select>



                    			</div>



                    		</div>



                    		<div class="col-lg-3">
                    			<div class="form-group">
                    				<label for="ctc">CTC</label>
                    				<input type="text" name="ctc" id="ctc" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $result->ctc;} ?>" placeholder="CTC" autocomplete="off">
                    			</div>
                    		</div>

                    		<div class="col-lg-3">
                  			<div class="form-group">
                  				<label for="ctc">Expected CTC</label>
                  				<input type="text" name="expectedctc" id="expectedctc" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->expected_ctc;} ?>" placeholder="Expected CTC" autocomplete="off">
                  			</div>
                  		</div>



                    	</div>

                      <div class="col-lg-12">



                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="techncl_intrvwr_id">Technical Interviewer</label>

                                    <select name="techncl_intrvwr_id" id="techncl_intrvwr_id"  class="form-control">



                                        <?php

                                          if(isset($_GET['id'])){



                                            echo '<option value="'.$result->techncl_intrvwr_id.'">'.$result->tech_intvw_nm. '</option>';

                                          }



                                         if(!isset($_GET['id'])){?>

                                    

                                    <option value="">--Select--</option>

                                     <?php

                                                $techncal = "SELECT * FROM mstr_emp WHERE status='1' ";

                                                $techncal_qry = mysqli_query($con, $techncal );

                                                while ($techncl_ftch = mysqli_fetch_object($techncal_qry))

                                                {

                                                    echo '<option value="'. $techncl_ftch->id .'">'. $techncl_ftch->fullname .'</option> ';

                                                }

                                           } ?>

                                    </select>



                                      

                                </div>



                            </div>

                             <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="techncl_intrvwr_rmrks">Remarks</label>



                                    <textarea name="techncl_intrvwr_rmrks" id="techncl_intrvwr_rmrks" class="form-control" rows="3" placeholder="Remarks" <?php if(isset($_GET['id'])) {echo 'readonly';}?>><?php if(isset($_GET['id'])){ echo $result->techncl_intrvwr_rmrks;} ?></textarea>

                                    

                                    

                                  



                                      

                                </div>



                            </div>

       



                      </div>                       

                      <div class="col-lg-12">



                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="final_intrvwr_id">Final Interviewer</label>

                                    <select name="final_intrvwr_id" id="final_intrvwr_id"  class="form-control">

                                        <?php

                                          if(isset($_GET['id'])){



                                            echo '<option value="'.$result->final_intrvwr_id.'">'.$result->finl_intvw_nm. '</option>';

                                          }



                                         if(!isset($_GET['id'])){?>

                                    

                                    <option value="">--Select--</option>

                                     <?php

                                                $final = "SELECT * FROM mstr_emp WHERE status='1' ";

                                                $final_qry = mysqli_query($con, $final );

                                                while ($final_ftch = mysqli_fetch_object($final_qry))

                                                {

                                                    echo '<option value="'. $final_ftch->id .'">'. $final_ftch->fullname .'</option> ';

                                                }

                                            }?>

                                    </select>



                                      

                                </div>



                            </div>

                             <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="final_intrvwr_rmrks">Remarks</label>



                                    <textarea name="final_intrvwr_rmrks" id="final_intrvwr_rmrks" class="form-control" rows="3" placeholder="Remarks" <?php if(isset($_GET['id'])) {echo 'readonly';}?>><?php if(isset($_GET['id'])){ echo $result->final_intrvwr_rmrks;} ?></textarea>

                                    

                                </div>



                            </div>

       



                      </div> 

                        <div class="col-lg-12">



                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="intvw_stats">Status</label>

                                    <select name="intvw_stats" id="intvw_stats"  class="form-control">



                                        <?php

                                          if(isset($_GET['id'])){



                                            echo '<option value="'.$result->intvw_stats.'">'.$result->intvw_stats. '</option>';

                                          }



                                         ?>

                                    

                                    <option value="">--Select--</option>

                                    <option value="Selected">Selected</option>

                                    <option value="Rejected">Rejected</option>

                                    <option value="Hold">Hold</option>

                                     

                                    </select>



                                      

                                </div>



                            </div>

							

							<div class="col-lg-6">

							<label for="dept">Department</label>

										<select name="dept_id" id="dept_id" class="form-control">

										<?php

										$deptsql = mysqli_query($con, "SELECT x.`dept_name`, x.`id` FROM  hr_department x, hr_walk_in_interview y WHERE x.id=y.dept_id AND y.id=". $result->id);

										 $deptqry = mysqli_fetch_object($deptsql);

										  //echo $deptqry->dept_name;

			  

                                          if(isset($_GET['id'])){



                                            echo '<option value="'.$deptqry->id.'">'.$deptqry->dept_name . '</option>';

                                          ?>

										  

										  <option value="">--Select--</option>

												<?php



                                                $dept_qry =mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'");

												

												while ($dept_ftch = mysqli_fetch_object($dept_qry))



                                                {



                                                    echo '<option value="'. $dept_ftch->id .'">'. $dept_ftch->dept_name .'</option> ';



										  }}



                                         if(!isset($_GET['id'])){?>

                                    

											<option value="">--Select--</option>

												<?php



                                                $dept_qry =mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'");

												

												while ($dept_ftch = mysqli_fetch_object($dept_qry))



                                                {



                                                    echo '<option value="'. $dept_ftch->id .'">'. $dept_ftch->dept_name .'</option> ';



                                                }

											}



                                            ?>



										</select>

							

							

							</div>

       



                        </div> 





                        <div class="col-lg-12">



							<input type="submit" name="<?php if(isset($_GET['id'])) { echo "upwlkinintvw"; } else { echo "wlkinintvw" ;} ?>" id="wlkinintvw"



                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">



                        </div>

				

				</fieldset> 

					</form>

				

				<p style="padding-top:20px;">&nbsp;</p>

							

				 <!-- //Body Ends Here -->    	

                </div>

                <!-- /.row -->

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

