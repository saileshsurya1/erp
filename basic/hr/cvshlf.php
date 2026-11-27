<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>
<?php
//auto fetch common data from call-tracking.
if (isset($_GET['aid']))//fetch query 

{ 

$aid = $_GET['aid'];

$fetch1 = mysqli_query($con,"SELECT * FROM `hr_call_tracking` WHERE `id` = '$aid' ");

$row1 = mysqli_fetch_array($fetch1);

}
?>
<?php

if(isset($_POST['cvshlsbmt'])){
	
$row_id = $_POST['r_id'];

$jd_no = $_POST['jdno'];	

$per_name = mysqli_real_escape_string($con , $_POST['per_name']);

$total_exp =  mysqli_real_escape_string($con , $_POST['total_exp']);

$phone_no = $_POST['phone_no'];

$email_id = $_POST['email_id'];

$apply_pos = mysqli_real_escape_string($con, $_POST['apply_pos']);

$cur_loc = mysqli_real_escape_string($con , $_POST['cur_loc']);

$pref_loc = $_POST['pref_loc'];

$native = mysqli_real_escape_string($con , $_POST['native']);

$parent_loc = mysqli_real_escape_string($con , $_POST['parent_loc']);

$spouse_prof = mysqli_real_escape_string($con , $_POST['spouse_prof']);

$spouse_loc = mysqli_real_escape_string($con , $_POST['spouse_loc']);

$nof_child = $_POST['nof_child'];

$father_prof = mysqli_real_escape_string($con , $_POST['father_prof']);

$mother_prof = mysqli_real_escape_string($con , $_POST['mother_prof']);

//lastly added fields start
$fa_sp_name = mysqli_real_escape_string($con , $_POST['fa_sp_name']);

$addrs = mysqli_real_escape_string($con , $_POST['addrs']);
//lastly added fields end

$birth_date = $_POST['birth_date'];

$notice_period = $_POST['notice_period'];

$join_reasn = mysqli_real_escape_string($con , $_POST['join_reasn']);

$exp_salary = mysqli_real_escape_string($con , $_POST['exp_salary']);

$min_days = $_POST['min_days'];



$file_name = $_FILES['piccv']['name'];

$upl = move_uploaded_file($_FILES["piccv"]["tmp_name"], 'cv/'.$file_name);

$created_on = date('Y-m-d H:i:s');

$unique_id = date("Ymdhis");

$intrvw_schedule = "Pending";

$interview_round1 = "Pending";

$interview_round2 = "Pending";

$interview_round3 = "Pending";

$interview_round_hold = "Pending";

$interview_round_reject = "Pending";

$interview_rounds_update = "Pending";

$final_rnd_approve = "Pending";


$intrvw_date = "";
$intrvw_time = "00:00";
$persons ="";
$creation_date = date('Y-m-d H:i:s');
$prsn_name="x";
$mail_sent = "";
$is_reschedule = "";

$from_cvshrtlst_or_walkin = "cv shortlisting";


$insquery = "INSERT INTO hr_cv_shortlisting_format (row_id,jd_no,per_name,total_exp,phone_no,email_id,apply_pos,cur_loc,pref_loc,native,parent_loc,spouse_prof,spouse_loc,nof_child,father_prof,mother_prof,birth_date,notice_period,join_reasn,exp_salary,min_days,resume,created_on,unique_id,status,intrvw_schedule,selected_interview_round,selected_interview_round_two,selected_interview_round_three,selected_interview_round_hold,selected_interview_round_reject,interview_rounds_update,final_round_approve,fa_sp_name,addrs) 
VALUES ('$row_id','$jd_no','$per_name','$total_exp','$phone_no','$email_id','$apply_pos','$cur_loc','$pref_loc','$native','$parent_loc','$spouse_prof','$spouse_loc','$nof_child','$father_prof','$mother_prof','$birth_date','$notice_period','$join_reasn','$exp_salary','$min_days','$file_name','$created_on','$unique_id','1','$intrvw_schedule','$interview_round1','$interview_round2','$interview_round3','$interview_round_hold','$interview_round_reject','$interview_rounds_update','$final_rnd_approve','$fa_sp_name','$addrs')";


$sql = mysqli_query($con , $insquery);



if($sql){
	
	//$mergeqry = "INSERT INTO hr_onboarding_cvshortlisting_walkin_merge (unique_id, jd_no, per_name, total_exp, phone_no, email_id, apply_pos, cur_loc, final_round_approve, from_cvshrtlst_or_walkin, creation_date, status) VALUES ('$unique_id', '$jd_no', '$per_name', '$total_exp', '$phone_no', '$email_id', '$apply_pos', '$cur_loc', '$final_rnd_approve', '$from_cvshrtlst_or_walkin', '$created_on', '1')";
	
	//$mergesql = mysqli_query($con, $mergeqry);
	
	$query2="INSERT INTO `hr_cv_intrvw_schedule_yes` (`intrvw_date`,`intrvw_time`,`unique_id`,`created_on`,`status`,`is_mail_sent`,`is_reschedule`) VALUES ('$intrvw_date','$intrvw_time','$unique_id','$creation_date', '1', '$mail_sent', '$is_reschedule')";
	
    $sql2 = mysqli_query($con, $query2);
	
	if($sql2){
		$prsn =count($prsn_name);

	for($i=0; $i<$prsn; $i++)

	{

		$prsn_nm = mysqli_real_escape_string($con,$prsn_name[$i]);

		$insc = mysqli_query($con , "INSERT INTO hr_cv_intrvw_schedule_yes_persons(person_name,unique_id,created_on,status) VALUES('$prsn_nm','$unique_id','$creation_date','1')");

	}
		
	}
	
	$query3="INSERT INTO `hr_interview_2ndrnd_cvshrtlst` (`intrvw_date`,`intrvw_time`,`unique_id`,`created_on`,`status`,`is_mail_sent`,`is_reschedule`) VALUES ('$intrvw_date','$intrvw_time','$unique_id','$creation_date', '1', 'Pending', '$is_reschedule')";
	
    $sql3 = mysqli_query($con, $query3);
	
	if($sql3){
		$prsn =count($prsn_name);

	for($i=0; $i<$prsn; $i++)

	{

		$prsn_nm = mysqli_real_escape_string($con,$prsn_name[$i]);

		$insc = mysqli_query($con , "INSERT INTO hr_interview_2ndrnd_cvshrtlst_persons(person_name,unique_id,created_on,status) VALUES('$prsn_nm','$unique_id','$creation_date','1')");

	}
		
	}
	
	$query4="INSERT INTO `hr_interview_3rdrnd_cvshrtlst` (`intrvw_date`,`intrvw_time`,`unique_id`,`created_on`,`status`,`is_mail_sent`,`is_reschedule`) VALUES ('$intrvw_date','$intrvw_time','$unique_id','$creation_date', '1', 'Pending', '$is_reschedule')";
	
    $sql4 = mysqli_query($con, $query4);
	
	if($sql4){
		$prsn =count($prsn_name);

	for($i=0; $i<$prsn; $i++)

	{

		$prsn_nm = mysqli_real_escape_string($con,$prsn_name[$i]);

		$insc = mysqli_query($con , "INSERT INTO hr_interview_3rdrnd_cvshrtlst_persons(person_name,unique_id,created_on,status) VALUES('$prsn_nm','$unique_id','$creation_date','1')");

	}
		
	}
	
	$updatecltrck="UPDATE hr_call_tracking SET 	job_title='$apply_pos', name='$per_name' ,contact='$phone_no',email='$email_id',location='$cur_loc',ctc='$exp_salary',experience='$total_exp' WHERE id=".$aid;

    $updateres = mysqli_query($con , $updatecltrck);



    $displ = count($_POST['displ_name']);

	for($i=0; $i<$displ ; $i++)

	{

		$displ_name =mysqli_real_escape_string($con, $_POST['displ_name'][$i]);

	    $board_name = mysqli_real_escape_string($con, $_POST['board_name'][$i]);

	    $insti_name = mysqli_real_escape_string($con, $_POST['insti_name'][$i]);

	    $mark_seq = mysqli_real_escape_string($con, $_POST['mark_seq'][$i]);

		



		$ins = mysqli_query($con , "INSERT INTO hr_cv_education(displ_name,board_name,insti_name,mark_seq,unique_id,status) VALUES('$displ_name','$board_name','$insti_name','$mark_seq','$unique_id','1')");

	}





	$training =count($_POST['training_name']);

	for($i=0;$i<$training ; $i++)

	{

		$training_name = mysqli_real_escape_string($con,$_POST['training_name'][$i]);

		$insc = mysqli_query($con , "INSERT INTO hr_cv_training(training_name,unique_id,status) VALUES('$training_name','$unique_id','1')");

	}

	$company = count ($_POST['com_name']);

	for($i=0; $i< $company ; $i++){



     $com_name =mysqli_real_escape_string($con, $_POST['com_name'][$i]);

    $com_posit = mysqli_real_escape_string($con, $_POST['com_posit'][$i]);

    $com_function = mysqli_real_escape_string($con, $_POST['com_function'][$i]);

    $sub_function = mysqli_real_escape_string($con, $_POST['sub_function'][$i]);

    $com_salary = $_POST['com_salary'][$i];

    $years = $_POST['years'][$i];

   $maj_achive =mysqli_real_escape_string($con, $_POST['maj_achive'][$i]);



     $inss = mysqli_query($con , "INSERT INTO hr_cv_experience(com_name,com_posit,com_function,sub_function,com_salary,years,maj_achive,unique_id,status) VALUES ('$com_name','$com_posit','$com_function','$sub_function','$com_salary','$years','$maj_achive','$unique_id','1')");

}

}

if($sql) { 

$msg="Recruitment Details Added Successfully."; 

}
}



 ?>

<?php 



if (isset($_POST['upcvshlsbmt'])) //update query

{

$id=$_GET['id'];

$per_name = mysqli_real_escape_string($con , $_POST['per_name']);

$total_exp =  mysqli_real_escape_string($con , $_POST['total_exp']);

$phone_no = $_POST['phone_no'];

$email_id = $_POST['email_id'];

$apply_pos = mysqli_real_escape_string($con, $_POST['apply_pos']);

$cur_loc = mysqli_real_escape_string($con , $_POST['cur_loc']);

$pref_loc = $_POST['pref_loc'];

$native = mysqli_real_escape_string($con , $_POST['native']);

$parent_loc = mysqli_real_escape_string($con , $_POST['parent_loc']);

$spouse_prof = mysqli_real_escape_string($con , $_POST['spouse_prof']);

$spouse_loc = mysqli_real_escape_string($con , $_POST['spouse_loc']);

$nof_child = $_POST['nof_child'];

$father_prof = mysqli_real_escape_string($con , $_POST['father_prof']);

$mother_prof = mysqli_real_escape_string($con , $_POST['mother_prof']);

//lastly added fields start
$fa_sp_name = mysqli_real_escape_string($con , $_POST['fa_sp_name']);

$addrs = mysqli_real_escape_string($con , $_POST['addrs']);
//lastly added fields end

$birth_date = $_POST['birth_date'];

$notice_period = $_POST['notice_period'];

$join_reasn = mysqli_real_escape_string($con , $_POST['join_reasn']);

$exp_salary = mysqli_real_escape_string($con , $_POST['exp_salary']);

$min_days = $_POST['min_days'];

//if(isset($_POST['editpic'])){
if($_POST['editpic']!='' && $_FILES['piccv']['name']== FALSE) {
      $updprcbid_name = $_POST['editpic']; // old value
    }
    
    else {
	  if($_FILES['piccv']['name'] != ''){	
      $updprcbid_name = time().'-'.$_FILES['piccv']['name'];
      $updprcbid_tmpname = $_FILES['piccv']['tmp_name'];
      move_uploaded_file($updprcbid_tmpname, 'cv/'.$updprcbid_name);
	  }
	  else{
		  $updprcbid_name = '';
	  }
    }
//}

//$fa_sp_name = mysqli_real_escape_string($con , $_POST['fa_sp_name']);

//$addrs = mysqli_real_escape_string($con , $_POST['addrs']);

$updateqry="UPDATE hr_cv_shortlisting_format SET per_name='$per_name', total_exp='$total_exp', phone_no='$phone_no', email_id='$email_id', apply_pos='$apply_pos', cur_loc='$cur_loc', pref_loc='$pref_loc', native='$native', parent_loc='$parent_loc', spouse_prof='$spouse_prof', spouse_loc='$spouse_loc', nof_child='$nof_child', father_prof='$father_prof', mother_prof='$mother_prof',birth_date='$birth_date', notice_period='$notice_period',join_reasn='$join_reasn',exp_salary='$exp_salary', min_days='$min_days', resume='$updprcbid_name', fa_sp_name='$fa_sp_name', addrs='$addrs' WHERE row_id=".$id;


$upsql = mysqli_query($con , $updateqry);





if ($upsql) {
	
	//$mergeupdtqry = "UPDATE hr_onboarding_cvshortlisting_walkin_merge SET per_name='$per_name', total_exp='$total_exp', phone_no='$phone_no', email_id='$email_id', apply_pos='$apply_pos', cur_loc='$cur_loc'"; 
	
	//$mergeupdtqry = "INSERT INTO hr_onboarding_cvshortlisting_walkin_merge (unique_id, jd_no, per_name, total_exp, phone_no, email_id, apply_pos, cur_loc, final_round_approve, from_cvshrtlst_or_walkin, creation_date, status) VALUES ('$unique_id', '$jd_no', '$per_name', '$total_exp', '$phone_no', '$email_id', '$apply_pos', '$cur_loc', '$final_rnd_approve', '$from_cvshrtlst_or_walkin', '$created_on', '1')";
	
	//$mergeupdtsql = mysqli_query($con, $mergeupdtqry);
	
	$updatecltrck2="UPDATE hr_call_tracking SET job_title='$apply_pos', name='$per_name' ,contact='$phone_no',email='$email_id',location='$cur_loc',ctc='$exp_salary',experience='$total_exp' WHERE id=".$id;

    $updateres2 = mysqli_query($con , $updatecltrck2);

	$delete_qry = mysqli_query($con , "DELETE from `hr_cv_education` where `unique_id`='$_POST[unique_id]'"); 

    $delete_qry1 = mysqli_query($con , "DELETE from `hr_cv_training` where `unique_id`='$_POST[unique_id]'");

    $delete_qry2 = mysqli_query($con , "DELETE from `hr_cv_experience` where `unique_id`='$_POST[unique_id]'");







    $num_results = count($_POST['displ_name']);

    for($i = 0; $i < $num_results;  $i++)

  {

        $unique_id = $_POST['unique_id'];

        $displ_name =mysqli_real_escape_string($con, $_POST['displ_name'][$i]);

	    $board_name = mysqli_real_escape_string($con, $_POST['board_name'][$i]);

	    $insti_name = mysqli_real_escape_string($con, $_POST['insti_name'][$i]);

	    $mark_seq = mysqli_real_escape_string($con, $_POST['mark_seq'][$i]);

		



		$ins = mysqli_query($con , "INSERT INTO hr_cv_education(displ_name,board_name,insti_name,mark_seq,unique_id,status) VALUES('$displ_name','$board_name','$insti_name','$mark_seq','$unique_id','1')");

    



  }

  $num_results1 = count($_POST['training_name']);



  for($i=0;$i<$num_results1 ; $i++)

	{

		$unique_id = $_POST['unique_id'];

		$training_name = mysqli_real_escape_string($con,$_POST['training_name'][$i]);

		$insc = mysqli_query($con , "INSERT INTO hr_cv_training(training_name,unique_id,status) VALUES('$training_name','$unique_id','1')");

	}

	 $num_results2 = count($_POST['com_name']);

	 for($i=0; $i< $num_results2 ; $i++){

      $unique_id = $_POST['unique_id'];

     $com_name =mysqli_real_escape_string($con, $_POST['com_name'][$i]);

    $com_posit = mysqli_real_escape_string($con, $_POST['com_posit'][$i]);

    $com_function = mysqli_real_escape_string($con, $_POST['com_function'][$i]);

    $sub_function = mysqli_real_escape_string($con, $_POST['sub_function'][$i]);

    $com_salary = $_POST['com_salary'][$i];

    $years = $_POST['years'][$i];

   $maj_achive =mysqli_real_escape_string($con, $_POST['maj_achive'][$i]);



     $inss = mysqli_query($con , "INSERT INTO hr_cv_experience(com_name,com_posit,com_function,sub_function,com_salary,years,maj_achive,unique_id,status) VALUES ('$com_name','$com_posit','$com_function','$sub_function','$com_salary','$years','$maj_achive','$unique_id','1')");





	}

}











if($upsql) { 

$msg="CV Details Updated Successfully."; 



}

}





?>







 <?php 

if (isset($_GET['id']))//fetch query 

{ 

$id = $_GET['id'];

$fetch = mysqli_query($con,"SELECT v.*,w.`lname` FROM `hr_cv_shortlisting_format` v , `hr_location` w  WHERE v.row_id=$id AND v.pref_loc = w.id AND v.status='1' ");

$row = mysqli_fetch_array($fetch);

}







?>



<!DOCTYPE html>

<html lang="en">

<head>

	

     <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       

        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "CV Shortlisting :" ;} ?> : Suryam Group</title>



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

<script>

$(document).ready(function() { 

  startclock ();

})

</script>



<script type="text/javascript">

$(document).ready(function(){

$("#cvshlsbmt").click(function(){

var per_name = $("#per_name").val();

var total_exp = $("#total_exp").val();

var phone_no = $("#phone_no").val();

var email_id = $("#email_id").val();

var apply_pos = $("#apply_pos").val();

var cur_loc = $("#cur_loc").val();

var pref_loc = $("#pref_loc").val();

var native = $("#native").val();

var parent_loc = $("#parent_loc").val();

var spouse_prof = $("#spouse_prof").val();

var spouse_loc = $("#spouse_loc").val();

var nof_child = $("#nof_child").val();

var father_prof = $("#father_prof").val();

var mother_prof = $("#mother_prof").val();

var fa_sp_nm = $("#fa_sp_name").val();

var addrs = $("#addrs").val();

var birth_date = $("#birth_date").val();

var displ_name = $("#displ_name").val();

var board_name = $("#board_name").val();

var insti_name = $("#insti_name").val();

var mark_seq = $("#mark_seq").val();

var training_name = $("#training_name").val();

var notice_period = $("#notice_period").val();

var join_reasn = $("#join_reasn").val();

var exp_salary = $("#exp_salary").val();

var min_days = $("#min_days").val();

var com_name = $("#com_name").val();

var com_posit = $("#com_posit").val();

var com_function = $("#com_function").val();

var sub_function = $("#sub_function").val();

var com_salary = $("#com_salary").val();

var years = $("#years").val();

var maj_achive = $("#maj_achive").val();

var resume = $("#resume").val();

var no = /^[0-9]+\.?[0-9]*$/;







if (per_name == ''){

$('#per_name').css("border","2px solid #ec1313");

alert("Enter Your Name");

$('#per_name').focus();

return false;

}

if (total_exp == '') {

$('#per_name').css("border","1px solid #D3D3D3");



$('#total_exp').css("border","2px solid #ec1313");

alert("Enter Total Experience");

$('#total_exp').focus();

return false;

}

/*if(!total_exp.match(no))

{

$('#per_name').css("border","1px solid #D3D3D3");

$('#total_exp').css("border","2px solid #ec1313");

alert("Enter Total Experience In Number");

$('#total_exp').focus();
return false;

}*/

if(phone_no =='' || isNaN(phone_no) ){

$('#per_name, #total_exp').css("border","1px solid #D3D3D3");



$('#phone_no').css("border","2px solid #ec1313");

alert("Enter Contact Number");

$('#phone_no').focus();

return false;

}

if( email_id ==''){

$('#per_name,#total_exp,#phone_no').css("border","1px solid #D3D3D3"); 



$('#email_id').css("border","2px solid #ec1313");

alert("Enter Email Address");

$('#email_id').focus();

return false;

}

if( apply_pos ==''){

$('#per_name,#total_exp,#phone_no,#email_id').css("border","1px solid #D3D3D3"); 



$('#apply_pos').css("border","2px solid #ec1313");

alert("Enter Position Applied For");

$('#apply_pos').focus();

return false;

}

if (cur_loc == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos').css("border","1px solid #D3D3D3");



$('#cur_loc').css("border","2px solid #ec1313");

alert("Enter Current Location");

$('#cur_loc').focus();

return false;

}

if (pref_loc == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc').css("border","1px solid #D3D3D3");



$('#pref_loc').css("border","2px solid #ec1313");

alert("Select Prefered Location");

$('#pref_loc').focus();

return false;

}

if (native == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc').css("border","1px solid #D3D3D3");



$('#native').css("border","2px solid #ec1313");

alert("Enter Native Location");

$('#native').focus();

return false;

}

if (parent_loc == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native').css("border","1px solid #D3D3D3");



$('#parent_loc').css("border","2px solid #ec1313");

alert("Enter Parent's Location");

$('#parent_loc').focus();

return false;

}

if (spouse_prof == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc').css("border","1px solid #D3D3D3");



$('#spouse_prof').css("border","2px solid #ec1313");

alert("Enter Spouse Profession");

$('#spouse_prof').focus();

return false;

}

if (spouse_loc == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof').css("border","1px solid #D3D3D3");



$('#spouse_loc').css("border","2px solid #ec1313");

alert("Enter Spouse Location");

$('#spouse_loc').focus();

return false;

}

if (nof_child == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc').css("border","1px solid #D3D3D3");



$('#nof_child').css("border","2px solid #ec1313");

alert("Enter Number Of Children");

$('#nof_child').focus();

return false;

}

if(!nof_child.match(no))

{

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc').css("border","1px solid #D3D3D3");



$('#nof_child').css("border","2px solid #ec1313");

alert("Enter No. Of Children In Number");

$('#nof_child').focus();



return false;

}

if (father_prof == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child').css("border","1px solid #D3D3D3");



$('#father_prof').css("border","2px solid #ec1313");

alert("Enter Father's Profession");

$('#father_prof').focus();

return false;

}

if (mother_prof == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof').css("border","1px solid #D3D3D3");



$('#mother_prof').css("border","2px solid #ec1313");

alert("Enter Mother's Profession");

$('#mother_prof').focus();

return false;

}

if (fa_sp_nm == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof').css("border","1px solid #D3D3D3");

$('#fa_sp_name').css("border","2px solid #ec1313");

alert("Enter Father/Spouse Name");

$('#fa_sp_name').focus();

return false;

}

if (addrs == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm').css("border","1px solid #D3D3D3");

$('#addrs').css("border","2px solid #ec1313");

alert("Enter Address");

$('#addrs').focus();

return false;

}

if (birth_date == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs').css("border","1px solid #D3D3D3");



$('#birth_date').css("border","2px solid #ec1313");

alert("Enter Your Date Of Birth");

$('#birth_date').focus();

return false;

}

if (displ_name == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date').css("border","1px solid #D3D3D3");



$('#displ_name').css("border","2px solid #ec1313");

alert("Enter Discipline Name");

$('#displ_name').focus();

return false;

}

if (board_name == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name').css("border","1px solid #D3D3D3");



$('#board_name').css("border","2px solid #ec1313");

alert("Enter Board Name");

$('#board_name').focus();

return false;

}

if (insti_name == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name').css("border","1px solid #D3D3D3");



$('#insti_name').css("border","2px solid #ec1313");

alert("Enter Institution Name");

$('#insti_name').focus();

return false;

}

if (mark_seq == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name').css("border","1px solid #D3D3D3");



$('#mark_seq').css("border","2px solid #ec1313");

alert("Enter Marks");

$('#mark_seq').focus();

return false;

}

if(!mark_seq.match(no))

{

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name').css("border","1px solid #D3D3D3");



$('#mark_seq').css("border","2px solid #ec1313");

alert("Enter Marks In Number");

$('#mark_seq').focus();



return false;

}

if (training_name == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq').css("border","1px solid #D3D3D3");



$('#training_name').css("border","2px solid #ec1313");

alert("Enter Training Name");

$('#training_name').focus();

return false;

}

if (notice_period == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name').css("border","1px solid #D3D3D3");



$('#notice_period').css("border","2px solid #ec1313");

alert("Enter Notice Period");

$('#notice_period').focus();

return false;

}

if(!notice_period.match(no))

{

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name').css("border","1px solid #D3D3D3");



$('#notice_period').css("border","2px solid #ec1313");

alert("Enter Notice Period In Number ");

$('#notice_period').focus();



return false;

}

if (join_reasn == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period').css("border","1px solid #D3D3D3");



$('#join_reasn').css("border","2px solid #ec1313");

alert("Enter Why You Want To Join?");

$('#join_reasn').focus();

return false;

}

if (exp_salary == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period,#join_reasn').css("border","1px solid #D3D3D3");



$('#exp_salary').css("border","2px solid #ec1313");

alert("Enter Expected Salary");

$('#exp_salary').focus();

return false;

}

if(!exp_salary.match(no))

{

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period,#join_reasn').css("border","1px solid #D3D3D3");



$('#exp_salary').css("border","2px solid #ec1313");

alert("Enter Expected Salary In Numbers");

$('#exp_salary').focus();



return false;

}

if (min_days == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period,#join_reasn,#exp_salary').css("border","1px solid #D3D3D3");



$('#min_days').css("border","2px solid #ec1313");

alert("Enter Minimum Days Required To Join");

$('#min_days').focus();

return false;

}

if(!min_days.match(no))

{

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period,#join_reasn,#exp_salary').css("border","1px solid #D3D3D3");



$('#min_days').css("border","2px solid #ec1313");

alert("Enter Minimum Days Required To Join In Number");

$('#min_days').focus();



return false;

}

if (com_name == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period,#join_reasn,#exp_salary,#min_days').css("border","1px solid #D3D3D3");



$('#com_name').css("border","2px solid #ec1313");

alert("Enter Company Name");

$('#com_name').focus();

return false;

}

if (com_posit == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period,#join_reasn,#exp_salary,#min_days,#com_name').css("border","1px solid #D3D3D3");



$('#com_posit').css("border","2px solid #ec1313");

alert("Enter Position");

$('#com_posit').focus();

return false;

}

if (com_function == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period,#join_reasn,#exp_salary,#min_days,#com_name,#com_posit').css("border","1px solid #D3D3D3");



$('#com_function').css("border","2px solid #ec1313");

alert("Enter Function");

$('#com_function').focus();

return false;

}

if (sub_function == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period,#join_reasn,#exp_salary,#min_days,#com_name,#com_posit,#com_function').css("border","1px solid #D3D3D3");



$('#sub_function').css("border","2px solid #ec1313");

alert("Enter Sub Function");

$('#sub_function').focus();

return false;

}

if (com_salary == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period,#join_reasn,#exp_salary,#min_days,#com_name,#com_posit,#com_function,#sub_function').css("border","1px solid #D3D3D3");



$('#com_salary').css("border","2px solid #ec1313");

alert("Enter Salary");

$('#com_salary').focus();

return false;

}

if(!com_salary.match(no))

{

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period,#join_reasn,#exp_salary,#min_days,#com_name,#com_posit,#com_function,#sub_function').css("border","1px solid #D3D3D3");



$('#com_salary').css("border","2px solid #ec1313");

alert("Enter Salary In Number");

$('#com_salary').focus();



return false;

}

if (years == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period,#join_reasn,#exp_salary,#min_days,#com_name,#com_posit,#com_function,#sub_function,#com_salary').css("border","1px solid #D3D3D3");



$('#years').css("border","2px solid #ec1313");

alert("Enter Years");

$('#years').focus();

return false;

}

if(!years.match(no))

{

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period,#join_reasn,#exp_salary,#min_days,#com_name,#com_posit,#com_function,#sub_function,#com_salary').css("border","1px solid #D3D3D3");



$('#years').css("border","2px solid #ec1313");

alert("Enter In Number");

$('#years').focus();



return false;

}

if (maj_achive == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period,#join_reasn,#exp_salary,#min_days,#com_name,#com_posit,#com_function,#sub_function,#com_salary,#years').css("border","1px solid #D3D3D3");



$('#maj_achive').css("border","2px solid #ec1313");

alert("Enter Major Achivement");

$('#maj_achive').focus();

return false;

}

if (resume == '') {

$('#per_name,#total_exp,#phone_no,#email_id,#apply_pos,#cur_loc,#pref_loc,#native,#parent_loc,#spouse_prof,#spouse_loc,#nof_child,#father_prof,#mother_prof,#fa_sp_nm,#addrs,#birth_date,#displ_name,#board_name,#insti_name,#mark_seq,#training_name,#notice_period,#join_reasn,#exp_salary,#min_days,#com_name,#com_posit,#com_function,#sub_function,#com_salary,#years,#maj_achive').css("border","1px solid #D3D3D3");



$('#resume').css("border","2px solid #ec1313");

alert("Upload Resume");

$('#resume').focus();

return false;

}

else {

	return true;

}



})	

})

</script>

<script>

   $(function () {

    $('#datetimepicker1').datetimepicker({



      format:'YYYY-MM-DD',

    });

  });

</script>

<script type="text/javascript">

$(document).ready(function() {

    var max         = 5; //Educational  Field

    var wrap        = $(".input_fields_wrap"); 

    var add         = $(".add_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="append" class="col-lg-12"><div class="col-lg-2"><div class="form-group"><input type="text" name="displ_name[]" id="displ_name" value="" class="form-control" required="" autocomplete="off" placeholder="Discipline"></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="board_name[]" id="board_name" value="" class="form-control" required="" autocomplete="off" placeholder="Board"></div></div><div class="col-lg-4"><div class="form-group"><input type="text" name="insti_name[]" id="insti_name" value="" class="form-control" required="" autocomplete="off" placeholder="Institution Name"></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="mark_seq[]" id="mark_seq" value="" class="form-control" required="" autocomplete="off" placeholder="Mark Precentage"></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 

          

        }



        

    });

   

    $(wrap).on("click",".remove_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#append').remove(); x--;

    })

});

</script>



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

            

           $(wrap).append('<div id="appendone" class="col-lg-12"><div class="col-lg-4"><div class="form-group"><input type="text" name="training_name[]" id="training_name"  class="form-control" required="" autocomplete="off" placeholder="Training Name"> </div></div><button class="btn btn-danger btn-xs removeone_field" style="margin-top:3px;">X</button></div>'); 

          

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

    var max         = 5; //Experience  Field

    var wrap        = $(".input_fields_wraptwo"); 

    var add         = $(".addtwo_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendtwo" class="col-lg-12" style="margin-top:20px;"><div class="col-lg-4"><div class="form-group"><label for="com_name">Company Name</label><input type="text" name="com_name[]" id="com_name"  class="form-control" required="" autocomplete="off" placeholder="Company Name"> </div> </div><div class="col-lg-4"><div class="form-group"><label for="com_posit">Position</label><input type="text" name="com_posit[]" id="com_posit"  class="form-control" autocomplete="off" required="" placeholder="Position"></div></div><div class="col-lg-4"><div class="form-group"><label for="function">Function</label><input type="text" name="com_function[]" id="com_function"  class="form-control" autocomplete="off" required="" placeholder="Function"></div></div> <div class="col-lg-4"><div class="form-group"><label for="sub_function">Sub Function</label><input type="text" name="sub_function[]" id="sub_function"  class="form-control" required="" autocomplete="off" placeholder="Sub Function"> </div> </div><div class="col-lg-2"><div class="form-group"><label for="com_salary">Salary</label><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" name="com_salary[]" id="com_salary"class="form-control" required="" autocomplete="off" placeholder="Salary"></div></div></div><div class="col-lg-2"><div class="form-group"><label for="years">Years</label><input type="text" name="years[]" id="years"  class="form-control" required="" autocomplete="off" placeholder="Years"></div></div><div class="col-lg-3"><div class="form-group"><label for="maj_achive">Major Achivement</label><input type="text" name="maj_achive[]" id="maj_achive"  class="form-control" required="" autocomplete="off" placeholder="Major Achivement"></div></div> <button class="btn btn-danger btn-xs removetwo_field" style="margin-top:3px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".removetwo_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendtwo').remove(); x--;

    })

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

               <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "CV Shortlisting Format :" ;} ?></h4>

               <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>

               <span style="float:right;">

                            <a href="mngcv.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>

                         </span> 

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

                      <div class="row"><!-- main-->

                      	  



                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

                    	<fieldset><legend><h5><b>Basic:</b></h5></legend>

                    		<div class="col-lg-12">

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="per_name">Name</label>

                    				<input type="text" name="per_name" id="per_name" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $row['per_name'] ;}else{ echo $row1['name'];} ?>"placeholder="Name" autocomplete="off">

                    			</div>

                    		</div>

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="total_exp">Total Experience</label>

                    				<input type="text" name="total_exp" id="total_exp" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $row['total_exp'] ;} else { echo $row1['experience'];} ?>"  placeholder="Total Experience" autocomplete="off">

                    			</div>

                    		</div>

                    	  </div>

                        <div class="col-lg-12">

                        <div class="col-lg-6">

                          <div class="form-group">

                            <label for="phone_no">Phone No.</label>

                            <input type="text" name="phone_no" id="phone_no" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $row['phone_no'] ;} else { echo $row1['contact'];} ?>"placeholder="Phone No." autocomplete="off">

                          </div>

                        </div>

                        <div class="col-lg-6">

                          <div class="form-group">

                            <label for="email_id">Email</label>

                            <input type="email" name="email_id" id="email_id" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $row['email_id'] ;} else{echo $row1['email'];} ?>"  placeholder="Email" autocomplete="off">

                          </div>

                        </div>

                        

                        </div>

                        <div class="col-lg-12">

                        <div class="col-lg-6">

                          <div class="form-group">

                            <label for="apply_pos">Job Title</label>

                            <input type="text" name="apply_pos" id="apply_pos" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $row['apply_pos'] ;} else { echo $row1['job_title'];}?>" readonly placeholder="Position Applied For" autocomplete="off">

                          </div>

                        </div>

                      </div>

                    	</fieldset>

                    <fieldset><legend><h5><b>Family Details:</b></h5></legend>



                    		<div class="col-lg-12">

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="cur_loc">Current Location</label>

                    				<input type="text" name="cur_loc" id="cur_loc" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $row['cur_loc'] ;} else { echo $row1['location'];}?>" placeholder="Current Location" autocomplete="off">

                    			</div>

                    		</div>

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="pref_loc">Prefered Location</label>

                    				<select name="pref_loc" id="pref_loc" class="form-control" >

                    					<?php   if(isset($_GET['id'])) {echo '<option value="'. $row['pref_loc'] .'">'. $row['lname'] .'</option> '; } ?>

                                            

                                            <option value="">--Select--</option>

                                            <?php

                                                $lquery =mysqli_query ($con , "SELECT * FROM hr_location WHERE status='1' ");

                                                

                                                while ($resu = mysqli_fetch_object($lquery))

                                                {

                                                    echo '<option value="'. $resu->id .'">'. $resu->lname .'</option> ';

                                                }

                                            ?>

                                        </select> 

                    			</div>

                    		</div>

                    	  </div>

                    	<div class="col-lg-12">

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="native">Native</label>

                    				<input type="text" name="native" id="native" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $row['native'] ;} ?>" placeholder="Native" autocomplete="off">

                    			</div>

                    		</div>

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="parent_loc">Parent's Location</label>

                    				<input type="text" name="parent_loc" id="parent_loc" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $row['parent_loc'] ;} ?>" placeholder="Parents Location" autocomplete="off">

                    			</div>

                    		</div>

                    	</div>

                    	<div class="col-lg-12">

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="spouse_prof">Spouse Profession</label>

                    				<input type="text" name="spouse_prof" id="spouse_prof" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $row['spouse_prof'] ;} ?>"  placeholder="Spouse Profession" autocomplete="off">

                    			</div>

                    		</div>

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="spouse_loc">Spouse Location</label>

                    				<input type="text" name="spouse_loc" id="spouse_loc" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $row['spouse_loc'] ;} ?>"  placeholder="Spouse Location" autocomplete="off">

                    			</div>

                    		</div>

                    	</div>

                    	  <div class="col-lg-12">

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="nof_child">Number Of Children</label>

                    				<input type="text" name="nof_child" id="nof_child" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $row['nof_child'] ;} ?>"  placeholder="Number Of Childdren" autocomplete="off">

                    			</div>

                    		</div>

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="father_prof">Father's Profession</label>

                    				<input type="text" name="father_prof" id="father_prof" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $row['father_prof'] ;} ?>" placeholder="Father's Profession" autocomplete="off">

                    			</div>

                    		</div>

                    	  </div>

                    	<div class="col-lg-12">
							<div class="col-lg-6">
								<div class="form-group">
									<label for="mother_prof">Mother's Profession</label>

                    				<input type="text" name="mother_prof" id="mother_prof" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $row['mother_prof'] ;} ?>" placeholder="Mother's Profession" autocomplete="off">
								</div>
							</div>

                    		<div class="col-lg-6">
								<div class="form-group">
									<label for="father/spouse">Father's/Spouse Name</label>

									<input type="text" name="fa_sp_name" id="fa_sp_name" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $row['fa_sp_name'] ;} ?>" placeholder="Father's/Spouse Name" autocomplete="off">	
								</div>
							</div>
						</div>
						
						<div class="col-lg-12">
							<div class="col-lg-6">
								<div class="form-group">
									<label for="address">Address</label>
									
									<textarea name="addrs" id="addrs" class="form-control" rows="3" autocomplete="off"><?php if(isset($_GET['id'])){ echo $row['addrs']; } ?></textarea>
								</div>
							</div>
						</div>

                   	</fieldset>

                    	<fieldset><legend><h5><b>Educational Details:</b></h5></legend>

                    	<div class="col-lg-12">

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="birth_date">Date Of Birth</label>

								<div class='input-group date' id='datetimepicker1'>

                    				<input type="text" name="birth_date" id="birth_date" placeholder="YYYY-MM-DD" value="<?php if(isset($_GET['id'])){ echo $row['birth_date'] ;} ?>" class="form-control datepicker" autocomplete="off">

                                <span class="input-group-addon">

                                                          <span class="glyphicon glyphicon-calendar"></span>

                                                        </span>

								</div>

                    			</div>

                    		</div>

                    		<div class="col-lg-6">

                    			<div class="form-group">

                    				

                    			</div>

                    		</div>

                    	</div>

    <div class="input_fields_wrap">

    	        <div class="col-lg-12">



                           <div class="col-lg-2">

                             <div class="form-group">

                                <label for="displ_name">Discipline</label>

                                <?php if (!isset($_GET['id'])) {?>

                                   <input type="text" name="displ_name[]" id="displ_name" value="" class="form-control" autocomplete="off" placeholder="Discipline"> 

                              <?php }?>



                             </div>	

                          </div>

                          <div class="col-lg-2">

                             <div class="form-group">

                                <label for="board_name">Board</label>

                                <?php if (!isset($_GET['id'])) {?>

                                   <input type="text" name="board_name[]" id="board_name" value="" class="form-control" autocomplete="off" placeholder="Board"> 

                               <?php }?>



                             </div>	

                          </div>

                          <div class="col-lg-4">

                             <div class="form-group">

                                <label for="insti_name">Institution Name</label>

                                <?php if (!isset($_GET['id'])) {?>

                                   <input type="text" name="insti_name[]" id="insti_name" value="" class="form-control" autocomplete="off" placeholder="Institution Name"> 

                              <?php }?>



                             </div>	

                          </div>

                          <div class="col-lg-2">

                             <div class="form-group">

                                <label for="mark_seq">Marks(%)</label>

                                <?php if (!isset($_GET['id'])) {?>

                                   <input type="text" name="mark_seq[]" id="mark_seq"  class="form-control" autocomplete="off" placeholder="Mark Precentage"> 

                              <?php }?>



                             </div>	

                             

                          </div>

                          <div class="col-lg-2">

                            <div class="form-group">

                               <button class="btn btn-primary btn-xs add_field_button">+</button>



                            </div>



                          </div> 



                          



                </div>  

                <?php 

                            if (isset($_GET['id'])) {

                                $ftcqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_cv_education x, hr_cv_shortlisting_format y WHERE y.row_id=$id AND y.unique_id = x.unique_id AND x.status='1' ");

                     $k = 1;      

                           while($req=mysqli_fetch_assoc($ftcqry)) {   ?>

                <div id="append"class="col-lg-12">

                                   <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $row['unique_id']?>">

                           <div class="col-lg-2">

                             <div class="form-group">

                                

                                

                                   <input type="text" name="displ_name[]" id="displ_name" value="<?php echo $req['displ_name'];?>" class="form-control" autocomplete="off" placeholder="Discipline"> 

                              



                             </div>	

                          </div>

                          <div class="col-lg-2">

                             <div class="form-group">

                                

                                

                                   <input type="text" name="board_name[]" id="board_name" value="<?php echo $req['board_name'];?>" class="form-control" autocomplete="off" placeholder="Board"> 

                              



                             </div>	

                          </div>

                          <div class="col-lg-4">

                             <div class="form-group">

                                

                                

                                   <input type="text" name="insti_name[]" id="insti_name" value="<?php echo $req['insti_name'];?>" class="form-control" autocomplete="off" placeholder="Institution Name"> 

                              



                             </div>	

                          </div>

                          <div class="col-lg-2">

                             <div class="form-group">

                                

                                

                                   <input type="text" name="mark_seq[]" id="mark_seq" value="<?php echo $req['mark_seq'];?>" class="form-control" autocomplete="off" placeholder="Mark Precentage"> 

                              



                             </div>	                      

                             </div>     

                    <?php if($k > 1) { ?>            

 <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button> 

        <?php } ?>   	  	



    </div>

    <?php $k++; } } ?>

</div>

                    		





                    	</fieldset>

                    	<fieldset><legend><h5><b>Other Training:</b></h5></legend>

<div class="input_fields_wrapone">

                    			<div class="col-lg-12">                                                              

                                   <div class="col-lg-4">

                                       <div class="form-group">

                                         <label for="training_name">Training Name</label>

                                        <?php if (!isset($_GET['id'])) {?>

                                          <input type="text" name="training_name[]" id="training_name"  class="form-control" autocomplete="off" placeholder="Training Name"> 

                                      <?php } ?>

                                       </div> 

                                    </div>                  

                                   <div class="col-lg-2">

                                     <div class="form-group">

                                    <button class="btn btn-primary btn-xs addone_field_button">+</button>

                                     </div>

                                    </div> 

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                  

                                     </div>

                                </div>              



                        </div>

                         <?php 

                            if (isset($_GET['id'])) {

                                $qry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_cv_training x, hr_cv_shortlisting_format y WHERE y.row_id=$id AND y.unique_id = x.unique_id AND x.status='1'");

                     $l = 1;      

                           while($res=mysqli_fetch_assoc($qry)) {   ?>

                        <div id="appendone"class="col-lg-12">                                                              

                                   <div class="col-lg-4">

                                       <div class="form-group">

                                         

                                        

                                          <input type="text" name="training_name[]" id="training_name"  class="form-control"value="<?php echo $res['training_name'];?>" autocomplete="off" placeholder="Training Name"> 

                                       </div> 

                                    </div>                  

                                   

                                             

                              <?php if($l > 1) { ?>            

                                  <button class="btn btn-danger btn-xs removeone_field" style="margin-top:3px;">X</button> 

                                  <?php } ?>   	  	



                        </div>



                    <?php $l++; } } ?>              			

				</div>

                    		







                    	</fieldset>

                    	<fieldset><legend><h5><b>Joining Related:</b></h5></legend>

                    		<div class="col-lg-12">                                                              

                                   <div class="col-lg-6">

                                       <div class="form-group">

                                         <label for="notice_period">Notice Period (In Days)</label>

                                        

                                          <input type="text" name="notice_period" id="notice_period"  class="form-control" value="<?php if(isset($_GET['id'])){ echo $row['notice_period'] ;} ?>" autocomplete="off" placeholder="Notice Period"> 

                                       </div> 

                                    </div>                  

                                   <input type="hidden" name="r_id" value="<?php echo $row1['id']; ?>">
								   <input type="hidden" name="jdno" value="<?php echo $row1['jd_no']; ?>">

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                     	<label for="join_reasn">Why You Want To Join?</label>

                                        

                                          <textarea name="join_reasn" id="join_reasn" class="form-control" rows="3" autocomplete="off"><?php if(isset($_GET['id'])){ echo $row['join_reasn'] ;} ?></textarea> 

                                  

                                     </div>

                                </div>              



                        </div>

                        <div class="col-lg-12">                                                              

                                   <div class="col-lg-6">

                                       <div class="form-group">

                                         <label for="exp_salary">Expected Salary</label>

                                          <div class="input-group">

                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                        

                                          <input type="text" name="exp_salary" id="exp_salary"  class="form-control" value="<?php if(isset($_GET['id'])){ echo $row['exp_salary'] ;} else { echo $row1['ctc'];} ?>" autocomplete="off" placeholder="Expected Salary"> 

                                        </div>

                                       </div> 

                                    </div>                  

                                   

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                     	<label for="min_days">Minimum Days Required To Join</label>

                                        

                                          <input type="text" name="min_days" id="min_days"  class="form-control" value="<?php if(isset($_GET['id'])){ echo $row['min_days'] ;} ?>" autocomplete="off" placeholder="Minimum Days Required To Join">

                                  

                                     </div>

                                </div>              



                        </div>

                    		





                    	</fieldset>

                    	

                    	<fieldset><legend><h5><b>Experience Details:</b></h5></legend>

 <div class="input_fields_wraptwo">

 	<div class="col-lg-12">                                                            

                                   <div class="col-lg-4">

                                       <div class="form-group">

                                       	<?php if(!isset($_GET['id'])) { ?>  

                                         <label for="com_name">Company Name</label>

                                        

                                          <input type="text" name="com_name[]" id="com_name"  class="form-control" autocomplete="off" placeholder="Company Name"> 

                                      <?php }?>

                                       </div> 

                                    </div>                  

                                   

                                 <div class="col-lg-4">

                                     <div class="form-group">

                                     	<?php if(!isset($_GET['id'])) { ?>

                                     	<label for="com_posit">Position</label>

                                        

                                          <input type="text" name="com_posit[]" id="com_posit"  class="form-control" autocomplete="off" placeholder="Position">

                                  <?php }?>

                                     </div>

                                </div>

                                 <div class="col-lg-4">

                                     <div class="form-group">

                                     	<?php if(!isset($_GET['id'])) { ?>

                                     	<label for="com_function">Function</label>

                                        

                                          <input type="text" name="com_function[]" id="com_function"  class="form-control" autocomplete="off" placeholder="Function">

                                  <?php }?>

                                     </div>

                                </div> 

                                 

                                





                        

                                                                                     

                                   <div class="col-lg-4">

                                       <div class="form-group">

                                       	<?php if(!isset($_GET['id'])) { ?>

                                         <label for="sub_function">Sub Function</label>

                                        

                                          <input type="text" name="sub_function[]" id="sub_function"  class="form-control" autocomplete="off" placeholder="Sub Function"> 

                                          <?php }?>

                                       </div> 

                                    </div>                  

                                   

                                 <div class="col-lg-2">

                                     <div class="form-group">

                                     		<?php if(!isset($_GET['id'])) { ?>

                                     	<label for="com_salary">Salary</label>

                                       <div class="input-group">

                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                        

                                          <input type="text" name="com_salary[]" id="com_salary"  class="form-control" autocomplete="off" placeholder="Salary">

                                        </div>

                                          <?php }?>

                                  

                                     </div>

                                </div>    

                                <div class="col-lg-2">

                                     <div class="form-group">

                                     	<?php if(!isset($_GET['id'])) { ?>

                                     	<label for="years">Years</label>

                                        

                                          <input type="text" name="years[]" id="years"  class="form-control" autocomplete="off" placeholder="Years">

                                  <?php }?>

                                     </div>

                                </div>  

                                <div class="col-lg-3">

                                     <div class="form-group">

                                     	<?php if(!isset($_GET['id'])) { ?>

                                     	<label for="maj_achive">Major Achivement</label>

                                        

                                          <input type="text" name="maj_achive[]" id="maj_achive"  class="form-control" autocomplete="off" placeholder="Major Achivement">

                                  <?php }?>

                                     </div>

                                </div>

                                <div class="col-lg-1">

                                     <div class="form-group">

                                     	

                                        

                                          <button class="btn btn-primary btn-xs addtwo_field_button">+</button>

                                  

                                     </div>

                                </div>         

                       

 </div> 

                           <?php 

                            if (isset($_GET['id'])) {

                                $qury=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_cv_experience x, hr_cv_shortlisting_format y WHERE y.row_id=$id AND y.unique_id = x.unique_id AND x.status='1' ");

                                $m = 1;      

                           while($resu=mysqli_fetch_assoc($qury)) {   ?>

 <div  id="appendtwo" class="col-lg-12">                                                              

                                   <div class="col-lg-4">

                                       <div class="form-group">

                                         <label for="com_name">Company Name</label>

                                        

                                          <input type="text" name="com_name[]" id="com_name"  class="form-control"value="<?php echo $resu['com_name'];?>" autocomplete="off" placeholder="Company Name"> 

                                       </div> 

                                    </div>                  

                                   

                                 <div class="col-lg-4">

                                     <div class="form-group">

                                     	<label for="com_posit">Position</label>

                                        

                                          <input type="text" name="com_posit[]" id="com_posit"  class="form-control"  value="<?php echo $resu['com_posit'];?>" autocomplete="off" placeholder="Position">

                                  

                                     </div>

                                </div>

                                 <div class="col-lg-4">

                                     <div class="form-group">

                                     	<label for="com_function">Function</label>

                                        

                                          <input type="text" name="com_function[]" id="com_function"  class="form-control"value="<?php echo $resu['com_function'];?>" autocomplete="off" placeholder="Function">

                                  

                                     </div>

                                </div> 

                                 

                                





                        

                                                                                     

                                   <div class="col-lg-4">

                                       <div class="form-group">

                                         <label for="sub_function">Sub Function</label>

                                        

                                          <input type="text" name="sub_function[]" id="sub_function"  class="form-control" autocomplete="off" value="<?php echo $resu['sub_function'];?>" placeholder="Sub Function"> 

                                       </div> 

                                    </div>                  

                                   

                                 <div class="col-lg-2">

                                     <div class="form-group">

                                     	<label for="com_salary">Salary</label>

                                      <div class="input-group">

                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                        

                                          <input type="text" name="com_salary[]" id="com_salary"  class="form-control" value="<?php echo $resu['com_salary'];?>" autocomplete="off" placeholder="Salary">

                                  </div>

                                     </div>

                                </div>    

                                <div class="col-lg-2">

                                     <div class="form-group">

                                     	<label for="years">Years</label>

                                        

                                          <input type="text" name="years[]" id="years"  class="form-control"  value="<?php echo $resu['years'];?>" autocomplete="off" placeholder="Years">

                                  

                                     </div>

                                </div>  

                                <div class="col-lg-3">

                                     <div class="form-group">

                                     	<label for="maj_achive">Major Achivement</label>

                                        

                                          <input type="text" name="maj_achive[]" id="maj_achive"  class="form-control" value="<?php echo $resu['maj_achive'];?>" autocomplete="off" placeholder="Major Achivement">

                                  

                                     </div>

                                </div>

             <?php if($m > 1) { ?>            

 <button class="btn btn-danger btn-xs removetwo_field" style="margin-top:3px;">X</button> 

        <?php } ?>                             

                       

 </div>                   		

<?php $m++; } } ?> 

</div>

                	</fieldset>

                  <?php //if (!isset($_GET['id'])) {

                   

                   ?>

                  <div class="col-lg-12">

                  <div class="col-lg-3">

                                     <div class="form-group">

                                      <label for="piccv">CV</label>
										
                    <?php if (isset($_GET['id']) && isset($_GET['id']) && $row['resume']!= '') { ?>
                    <input type="text" class="form-control" name="editpic" value="<?php echo $row['resume']; ?>" readonly>
                    <?php } ?>
                    
                                        <input type="file" name="piccv" id="piccv"  class="form-control"  autocomplete="off" >
									</div>

                                </div>
								</div>
								<?php// } ?>
								
								

                              <div class="col-lg-12">



                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upcvshlsbmt"; } else { echo "cvshlsbmt" ;} ?>" id="cvshlsbmt"

                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">

                            </div>



		

</form>

<p style="padding-top:20px;">&nbsp;</p>

</div><!-- mainends-->

</div><!--page wrapper-->





<?php require_once('../footer.php'); ?>



	</div><!-- wrapper-->







<!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>



</body>

</html>

	 

                              



                             

                          

 

                              



                             	

                        



