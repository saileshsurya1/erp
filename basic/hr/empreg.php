<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>



<?php 

if(isset($_POST['cempsvr'])){



    $employee_id = $_POST['employee_id'];

    $contact_no = $_POST['contact_no'];

    $alt_contact = $_POST['alt_contact'];

    $mail_id = mysqli_real_escape_string($con, $_POST['mail_id']);

    $id_proof = $_POST['id_proof'];



    $ext = pathinfo($_FILES['id_proof_pic']['name'], PATHINFO_EXTENSION);

    $pic_name = time().rand(1000,9999).'.'.$ext;

    $upl = move_uploaded_file($_FILES["id_proof_pic"]["tmp_name"], 'photo_id/'.$pic_name);



    $fa_name = mysqli_real_escape_string($con, $_POST['fa_name']);

    $fa_contact = $_POST['fa_contact'];

    $fa_alt_contact = $_POST['fa_alt_contact'];

    $fa_occup = mysqli_real_escape_string($con, $_POST['fa_occup']);

    $fa_id_proof = $_POST['fa_id_proof'];



    $exto = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_EXTENSION);

    $fa_id = time().rand(1000,9999).'.'.$exto;

    $faupl = move_uploaded_file($_FILES["fa_id_pic"]["tmp_name"], 'father_photo_id/'.$fa_id);



    $present_adss = mysqli_real_escape_string($con, $_POST['present_adss']);

    $per_addss = mysqli_real_escape_string($con, $_POST['per_addss']);

    $date_of_birth = $_POST['date_of_birth'];

    $off_lett = $_POST['off_lett'];



    $extp = pathinfo($_FILES['off_let_pic']['name'], PATHINFO_EXTENSION);

    $off_pic = time().rand(1000,9999).'.'.$extp;

    $offupl = move_uploaded_file($_FILES["off_let_pic"]["tmp_name"], 'offer_letter/'.$off_pic);



    $appnt_lett = $_POST['appnt_lett'];

	

if($_FILES['appnt_let_pic']['name']!='') {

    $extq = pathinfo($_FILES['appnt_let_pic']['name'], PATHINFO_EXTENSION);

    $appnt_pic = time().rand(1000,9999).'.'.$extq;

    $appntupl = move_uploaded_file($_FILES["appnt_let_pic"]["tmp_name"], 'appoint_letter/'.$appnt_pic);

}

else {



    $appnt_pic = '';

 

}

    $position = mysqli_real_escape_string($con, $_POST['position']);

    $job_confrm = $_POST['job_confrm'];

    $training_no = $_POST['training_no'];

    $pf_accnt = $_POST['pf_accnt'];

    $itax_pan = $_POST['itax_pan'];

    $uan_no = $_POST['uan_no'];

    $created_on = date('Y-m-d H:i:s');

    $unique_id = rand(100000,999999);







$insqry = "INSERT INTO `hr_employee_service_register`(`employee_id`, `contact_no`, `alt_contact`, `mail_id`, `id_proof`, `id_proof_pic`, `fa_name`, `fa_contact`, `fa_alt_contact`, `fa_occup`, `fa_id_proof`, `fa_id_pic`, `present_adss`, `per_addss`, `date_of_birth`, `off_lett`, `off_let_pic`, `appnt_lett`, `appnt_let_pic`, `position`, `job_confrm`, `training_no`,`pf_accnt`,`itax_pan`,`uan_no`,`created_on`, `unique_id`, `status`) VALUES ('$employee_id','$contact_no','$alt_contact','$mail_id','$id_proof','$pic_name','$fa_name','$fa_contact','$fa_alt_contact','$fa_occup','$fa_id_proof','$fa_id','$present_adss','$per_addss','$date_of_birth','$off_lett','$off_pic','$appnt_lett','$appnt_pic','$position','$job_confrm','$training_no','$pf_accnt','$itax_pan','$uan_no','$created_on','$unique_id','1')" ;

$sql = mysqli_query($con, $insqry);

if($sql){



    $displ = count($_POST['displ_name']);

    for($i=0; $i<$displ ; $i++)

    {

        $displ_name =mysqli_real_escape_string($con, $_POST['displ_name'][$i]);

        $mark_seq = $_POST['mark_seq'][$i];

        $insti_name = mysqli_real_escape_string($con, $_POST['insti_name'][$i]);

        $year_pass = $_POST['year_pass'][$i];





        $ins = mysqli_query($con, "INSERT INTO hr_employee_education (displ_name,mark_seq,insti_name,year_pass,unique_id,status) VALUES ('$displ_name','$mark_seq','$insti_name','$year_pass','$unique_id','1')");

}





    $comp = count($_POST['com_name']);

    for ($i=0; $i<$comp; $i++)

    {



        $com_name = mysqli_real_escape_string($con, $_POST['com_name'][$i]);

        $designation = mysqli_real_escape_string($con, $_POST['designation'][$i]);

        $duration = $_POST['duration'][$i];

        $promo_nos = $_POST['promo_nos'][$i];

        $com_salary = $_POST['com_salary'][$i];



        $inss = mysqli_query($con, "INSERT INTO hr_employee_experience (com_name,designation,duration,promo_nos,com_salary,unique_id,status) VALUES ('$com_name','$designation','$duration','$promo_nos','$com_salary','$unique_id','1')");







    }



    $oth = count($_POST['oth_lett']);



    for ($i=0; $i<$oth; $i++){



if ($_POST['oth_lett'][0] != ''){



        $oth_lett = $_POST['oth_lett'][$i];



        if($_FILES['oth_let_pic']['name'][$i]!='') {



    $exn = pathinfo($_FILES['oth_let_pic']['name'][$i], PATHINFO_EXTENSION);

    $ott_pic = time().rand(1000,9999).'.'.$exn;

    $ottupl = move_uploaded_file($_FILES["oth_let_pic"]["tmp_name"][$i], 'other_letter/'.$ott_pic);

          }

         else {



    $ott_pic = '';

          }

    $othins = mysqli_query($con, "INSERT INTO hr_employee_other_letter (oth_lett,oth_let_pic,unique_id,status) VALUES ('$oth_lett','$ott_pic','$unique_id','1')");





    }





}



}





if ($sql) {

    $msg="Employee Service Register Added Successfully";

}





}



?>



<?php 

if (isset($_POST['upempsvr'])) {

    $id= $_GET['id'];

    $employee_id = $_POST['employee_id'];

    $contact_no = $_POST['contact_no'];

    $alt_contact = $_POST['alt_contact'];

    $mail_id = mysqli_real_escape_string($con, $_POST['mail_id']);

    $id_proof = $_POST['id_proof'];



if($_POST['id_proof_pic_u']!='' && $_FILES['id_proof_pic']['name']== FALSE)

        {

            $pic_name = $_POST['id_proof_pic_u']; // hidden value

        }

else{

    $ext = pathinfo($_FILES['id_proof_pic']['name'], PATHINFO_EXTENSION);

    $pic_name = time().rand(1000,9999).'.'.$ext;

    $upl = move_uploaded_file($_FILES["id_proof_pic"]["tmp_name"], 'photo_id/'.$pic_name);

}

    $fa_name = mysqli_real_escape_string($con, $_POST['fa_name']);

    $fa_contact = $_POST['fa_contact'];

    $fa_alt_contact = $_POST['fa_alt_contact'];

    $fa_occup = mysqli_real_escape_string($con, $_POST['fa_occup']);

    $fa_id_proof = $_POST['fa_id_proof'];



    if($_POST['fa_id_pic_u']!='' && $_FILES['fa_id_pic']['name']== FALSE)

        {

            $fa_id = $_POST['fa_id_pic_u']; // hidden value

        }

else {

    $exto = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_EXTENSION);

    $fa_id = time().rand(1000,9999).'.'.$exto;

    $faupl = move_uploaded_file($_FILES["fa_id_pic"]["tmp_name"], 'father_photo_id/'.$fa_id);

}

    $present_adss = mysqli_real_escape_string($con, $_POST['present_adss']);

    $per_addss = mysqli_real_escape_string($con, $_POST['per_addss']);

    $date_of_birth = $_POST['date_of_birth'];

    $off_lett = $_POST['off_lett'];



if($_POST['off_let_pic_u']!='' && $_FILES['off_let_pic']['name']== FALSE)

        {

            $off_pic = $_POST['off_let_pic_u']; // hidden value

        }



        else{

    $extp = pathinfo($_FILES['off_let_pic']['name'], PATHINFO_EXTENSION);

    $off_pic = time().rand(1000,9999).'.'.$extp;

    $offupl = move_uploaded_file($_FILES["off_let_pic"]["tmp_name"], 'offer_letter/'.$off_pic);

}

    $appnt_lett = $_POST['appnt_lett'];





if($_POST['appnt_let_pic_u']!='' && $_FILES['appnt_let_pic']['name']== FALSE) //For File update with existing value

        {

            $appnt_pic = $_POST['appnt_let_pic_u']; // hidden value

        }





else{    

if($_FILES['appnt_let_pic']['name']!='') { // for new file insert with previous data exist



    $extq = pathinfo($_FILES['appnt_let_pic']['name'], PATHINFO_EXTENSION);

    $appnt_pic = time().rand(1000,9999).'.'.$extq;

    $appntupl = move_uploaded_file($_FILES["appnt_let_pic"]["tmp_name"], 'appoint_letter/'.$appnt_pic);

}

else {



    $appnt_pic = '';

 

}

}

    $position = mysqli_real_escape_string($con, $_POST['position']);

    $job_confrm = $_POST['job_confrm'];

    $training_no = $_POST['training_no'];

    $pf_accnt = $_POST['pf_accnt'];

    $itax_pan = $_POST['itax_pan'];

    $uan_no = $_POST['uan_no'];







$upqry=  "UPDATE hr_employee_service_register SET employee_id='$employee_id',contact_no='$contact_no',alt_contact='$alt_contact',mail_id='$mail_id',id_proof='$id_proof',id_proof_pic='$pic_name',fa_name='$fa_name',fa_contact='$fa_contact',fa_alt_contact='$fa_alt_contact',fa_occup='$fa_occup',fa_id_proof='$fa_id_proof',fa_id_pic='$fa_id',present_adss='$present_adss',per_addss='$per_addss',date_of_birth='$date_of_birth',off_lett='$off_lett',off_let_pic='$off_pic',appnt_lett='$appnt_lett',appnt_let_pic='$appnt_pic',position='$position',job_confrm='$job_confrm',training_no='$training_no',pf_accnt='$pf_accnt',itax_pan='$itax_pan',uan_no='$uan_no' WHERE id=".$id;

$upsql = mysqli_query($con, $upqry);





if($upsql){

    $deleteqry1 =mysqli_query($con , "DELETE from `hr_employee_education` where `unique_id`='$_POST[unique_id]'");

    $deleteqry2 =mysqli_query($con , "DELETE from `hr_employee_experience` where `unique_id`='$_POST[unique_id]'");

    $deleteqry3 =mysqli_query($con , "DELETE from `hr_employee_other_letter` where `unique_id`='$_POST[unique_id]'");



    $displ = count($_POST['displ_name']);

    for($i=0; $i<$displ ; $i++)

    {

        $unique_id = $_POST['unique_id'];

        $displ_name =mysqli_real_escape_string($con, $_POST['displ_name'][$i]);

        $mark_seq = $_POST['mark_seq'][$i];

        $insti_name = mysqli_real_escape_string($con, $_POST['insti_name'][$i]);

        $year_pass = $_POST['year_pass'][$i];





        $ins = mysqli_query($con, "INSERT INTO hr_employee_education (displ_name,mark_seq,insti_name,year_pass,unique_id,status) VALUES ('$displ_name','$mark_seq','$insti_name','$year_pass','$unique_id','1')");

}



$comp = count($_POST['com_name']);

    for ($i=0; $i<$comp; $i++)

    {

        $unique_id = $_POST['unique_id'];

        $com_name = mysqli_real_escape_string($con, $_POST['com_name'][$i]);

        $designation = mysqli_real_escape_string($con, $_POST['designation'][$i]);

        $duration = $_POST['duration'][$i];

        $promo_nos = $_POST['promo_nos'][$i];

        $com_salary = $_POST['com_salary'][$i];



        $inss = mysqli_query($con, "INSERT INTO hr_employee_experience (com_name,designation,duration,promo_nos,com_salary,unique_id,status) VALUES ('$com_name','$designation','$duration','$promo_nos','$com_salary','$unique_id','1')");







    }



 $oth = count($_POST['oth_lett']);



   for ($i=0; $i<$oth; $i++){

    if ($_POST['oth_lett'][0] != ''){





         $unique_id = $_POST['unique_id'];

         $oth_lett = $_POST['oth_lett'][$i];



         if(isset($_POST['oth_let_pic_u'][$i])!='' && $_FILES['oth_let_pic']['name'][$i]== FALSE) //For File update with existing value

         {





              $ott_pic = $_POST['oth_let_pic_u'][$i]; // hidden value

         }

         else{



         if($_FILES['oth_let_pic']['name'][$i]!='') { // for new file insert with previous data exist



     $exn = pathinfo($_FILES['oth_let_pic']['name'][$i], PATHINFO_EXTENSION);

     $ott_pic = time().rand(1000,9999).'.'.$exn;

     $ottupl = move_uploaded_file($_FILES["oth_let_pic"]["tmp_name"][$i], 'other_letter/'.$ott_pic);

             }

             else {



                 $ott_pic = '';

             }

  }

     $othins = mysqli_query($con, "INSERT INTO hr_employee_other_letter (oth_lett,oth_let_pic,unique_id,status) VALUES ('$oth_lett','$ott_pic','$unique_id','1')");





     }



}



}



if($upsql){

    $msg= "Employee Service Register Updated Successfully";

}

}









?>





<?php

if (isset($_GET['id'])){ //fetch query

    $id = $_GET['id'];



$ftqry = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`employee_id` = y.`id` AND x.`id`='$id'");

$result = mysqli_fetch_object($ftqry);

}





 ?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Employee Service Register :" ;} ?> : Suryam Group</title>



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





<script> // New One... jitendra

    $(document).ready(function() {

      $("#employee_id").change(function() { 

        var emp_id = $(this).val();

        if(emp_id != "") {

          $.ajax({

            url:"check_name.php",

            data:{employee_id:emp_id},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

              



               var data = resp.split("-");

              $("#empname").html(data[0]);

              if(data[1]==1) {

              document.getElementById("contact_no").readOnly = true;

                            }

                            else

                            {

              document.getElementById("contact_no").readOnly = false;               

                            }

            }

          });

        } //else {

          //$("#gid").html("No records");

        //}

      });

    });

</script>









<script>

   $(function () {

    $('#datetimepicker1,#datetimepicker2,#datetimepicker3,#datetimepicker4,#datetimepicker5,#datetimepicker6,#datetimepicker7').datetimepicker({



      format:'YYYY-MM-DD',

    });

  });

</script>

<script>

$(document).ready(function(){

$("#cempsvr").click(function(){



    var employee_id = $("#employee_id").val();

    var contact_no = $("#contact_no").val();

    var alt_contact = $("#alt_contact").val();

    var mail_id = $("#mail_id").val();

    var id_proof = $("#id_proof").val();

<?php if(!isset($_GET['id'])) { ?>	

    var id_proof_pic = $("#id_proof_pic").val();

<?php } ?>

    var fa_name = $("#fa_name").val();

    var fa_contact = $("#fa_contact").val();

    var fa_alt_contact = $("#fa_alt_contact").val();

    var fa_occup = $("#fa_occup").val();



    var fa_id_proof = $("#fa_id_proof").val();

<?php if(!isset($_GET['id'])) { ?>

    var fa_id_pic = $("#fa_id_pic").val();

<?php } ?>

    var present_adss =$("#present_adss").val();

    var per_addss = $("#per_addss").val();

    var date_of_birth = $("#date_of_birth").val();

    var displ_name = $("#displ_name").val();

    var mark_seq = $("#mark_seq").val();

    var insti_name = $("#insti_name").val();

    var year_pass = $("#year_pass").val();

    var com_name = $("#com_name").val();

    var designation = $("#designation").val();

    var duration = $("#duration").val();

    var promo_nos = $("#promo_nos").val();

    var com_salary = $("#com_salary").val();

    var off_lett = $("#off_lett").val();

<?php if(!isset($_GET['id'])) { ?>

    var off_let_pic = $("#off_let_pic").val();

<?php } ?>

    var position = $("#position").val();

    var no = /^[0-9]+\.?[0-9]*$/;





if (employee_id == ''){

$('#employee_id').css("border","2px solid #ec1313");

alert("Select Employee Name");

$('#employee_id').focus();

return false;

}

else if (contact_no == '' || isNaN(contact_no) ) {

$('#employee_id').css("border","1px solid #D3D3D3");



$('#contact_no').css("border","2px solid #ec1313");

alert("Enter Contact No.");

$('#contact_no').focus();

return false;

}

else if (alt_contact == '' || isNaN(alt_contact) ) {

$('#employee_id,#contact_no').css("border","1px solid #D3D3D3");



$('#alt_contact').css("border","2px solid #ec1313");

alert("Enter Alternative Contact No.");

$('#alt_contact').focus();

return false;

}

else if (mail_id == '' ) {

$('#employee_id,#contact_no,#alt_contact').css("border","1px solid #D3D3D3");



$('#mail_id').css("border","2px solid #ec1313");

alert("Enter Email Address");

$('#mail_id').focus();

return false;

}



else if (id_proof == '' ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id').css("border","1px solid #D3D3D3");



$('#id_proof').css("border","2px solid #ec1313");

alert("Select ID Proof");

$('#id_proof').focus();

return false;

}

<?php if(!isset($_GET['id'])) { ?>  

else if (id_proof_pic == '' ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof').css("border","1px solid #D3D3D3");



$('#id_proof_pic').css("border","2px solid #ec1313");

alert("Upload ID Proof Image");

$('#id_proof_pic').focus();

return false;

}

<?php } ?>

else if (fa_name == '' ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic').css("border","1px solid #D3D3D3");



$('#fa_name').css("border","2px solid #ec1313");

alert("Enter Father's/Spouse Name");

$('#fa_name').focus();

return false;

}



else if (fa_contact == '' || isNaN(fa_contact) ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name').css("border","1px solid #D3D3D3");



$('#fa_contact').css("border","2px solid #ec1313");

alert("Enter Father's/Spouse Contact Number");

$('#fa_contact').focus();

return false;

}



else if (fa_alt_contact == '' || isNaN(fa_alt_contact) ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact').css("border","1px solid #D3D3D3");



$('#fa_alt_contact').css("border","2px solid #ec1313");

alert("Enter Father's/Spouse's Alternative Contact Number");

$('#fa_alt_contact').focus();

return false;

}



else if (fa_occup == '' ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact').css("border","1px solid #D3D3D3");



$('#fa_occup').css("border","2px solid #ec1313");

alert("Enter Father's/Spouse's Occupation");

$('#fa_occup').focus();

return false;

}



else if (fa_id_proof == '' ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup').css("border","1px solid #D3D3D3");



$('#fa_id_proof').css("border","2px solid #ec1313");

alert("Select Father's/Spouse ID Proof");

$('#fa_id_proof').focus();

return false;

}

<?php if(!isset($_GET['id'])) { ?>

else if (fa_id_pic == '' ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof').css("border","1px solid #D3D3D3");



$('#fa_id_pic').css("border","2px solid #ec1313");

alert("Upload Father's/Spouse ID Proof Image");

$('#fa_id_pic').focus();

return false;

}

<?php } ?>

else if (present_adss == '' ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic').css("border","1px solid #D3D3D3");



$('#present_adss').css("border","2px solid #ec1313");

alert("Enter Present Address");

$('#present_adss').focus();

return false;

}



else if (per_addss == '' ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss').css("border","1px solid #D3D3D3");



$('#per_addss').css("border","2px solid #ec1313");

alert("Enter Permanent Address");

$('#per_addss').focus();

return false;

}



else if (date_of_birth == '' ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss').css("border","1px solid #D3D3D3");



$('#date_of_birth').css("border","2px solid #ec1313");

alert("Enter Date Of Birth");

$('#date_of_birth').focus();

return false;

}



else if (displ_name == '' ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss,#date_of_birth').css("border","1px solid #D3D3D3");



$('#displ_name').css("border","2px solid #ec1313");

alert("Enter Discipline Name");

$('#displ_name').focus();

return false;

}



else if (mark_seq == '' ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss,#date_of_birth,#displ_name').css("border","1px solid #D3D3D3");



$('#mark_seq').css("border","2px solid #ec1313");

alert("Enter Marks");

$('#mark_seq').focus();

return false;

}



else if (!mark_seq.match(no) ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss,#date_of_birth,#displ_name').css("border","1px solid #D3D3D3");



$('#mark_seq').css("border","2px solid #ec1313");

alert("Enter Marks In Numbers");

$('#mark_seq').focus();

return false;

}



else if (insti_name == '' ) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss,#date_of_birth,#displ_name,#mark_seq').css("border","1px solid #D3D3D3");



$('#insti_name').css("border","2px solid #ec1313");

alert("Enter Institution Name");

$('#insti_name').focus();

return false;

}



else if (year_pass == '' || isNaN(year_pass)) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss,#date_of_birth,#displ_name,#mark_seq,#insti_name').css("border","1px solid #D3D3D3");



$('#year_pass').css("border","2px solid #ec1313");

alert("Enter Passing Year");

$('#year_pass').focus();

return false;

}



else if (com_name == '') {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss,#date_of_birth,#displ_name,#mark_seq,#insti_name,#year_pass').css("border","1px solid #D3D3D3");



$('#com_name').css("border","2px solid #ec1313");

alert("Enter Company Name");

$('#com_name').focus();

return false;

}



else if (designation == '') {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss,#date_of_birth,#displ_name,#mark_seq,#insti_name,#year_pass,#com_name').css("border","1px solid #D3D3D3");



$('#designation').css("border","2px solid #ec1313");

alert("Enter Designation");

$('#designation').focus();

return false;

}

else if (duration == '') {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss,#date_of_birth,#displ_name,#mark_seq,#insti_name,#year_pass,#com_name,#designation').css("border","1px solid #D3D3D3");



$('#duration').css("border","2px solid #ec1313");

alert("Enter Duration");

$('#duration').focus();

return false;

}



else if (promo_nos == '') {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss,#date_of_birth,#displ_name,#mark_seq,#insti_name,#year_pass,#com_name,#designation,#duration').css("border","1px solid #D3D3D3");



$('#promo_nos').css("border","2px solid #ec1313");

alert("Enter No. Of Promotions");

$('#promo_nos').focus();

return false;

}





else if (com_salary == '') {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss,#date_of_birth,#displ_name,#mark_seq,#insti_name,#year_pass,#com_name,#designation,#duration,#promo_nos').css("border","1px solid #D3D3D3");



$('#com_salary').css("border","2px solid #ec1313");

alert("Enter Salary");

$('#com_salary').focus();

return false;

}



else if (!com_salary.match(no)) {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss,#date_of_birth,#displ_name,#mark_seq,#insti_name,#year_pass,#com_name,#designation,#duration,#promo_nos').css("border","1px solid #D3D3D3");



$('#com_salary').css("border","2px solid #ec1313");

alert("Enter Salary In Numbers");

$('#com_salary').focus();

return false;

}



else if (off_lett == '') {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss,#date_of_birth,#displ_name,#mark_seq,#insti_name,#year_pass,#com_name,#designation,#duration,#promo_nos,#com_salary').css("border","1px solid #D3D3D3");



$('#off_lett').css("border","2px solid #ec1313");

alert("Enter Date Of Issue Of Offer Letter");

$('#off_lett').focus();

return false;

}

<?php if(!isset($_GET['id'])) { ?>

else if (off_let_pic == '') {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss,#date_of_birth,#displ_name,#mark_seq,#insti_name,#year_pass,#com_name,#designation,#duration,#promo_nos,#com_salary,#off_lett').css("border","1px solid #D3D3D3");



$('#off_let_pic').css("border","2px solid #ec1313");

alert("Upload Offer Letter Image");

$('#off_let_pic').focus();

return false;

}

<?php } ?>

else if (position == '') {

$('#employee_id,#contact_no,#alt_contact,#mail_id,#id_proof,#id_proof_pic,#fa_name,#fa_contact,#fa_alt_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#present_adss,#per_addss,#date_of_birth,#displ_name,#mark_seq,#insti_name,#year_pass,#com_name,#designation,#duration,#promo_nos,#com_salary,#off_lett,#off_let_pic').css("border","1px solid #D3D3D3");



$('#position').css("border","2px solid #ec1313");

alert("Enter Position Hold");

$('#position').focus();

return false;

}







else{

    return true;

}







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

            

           $(wrap).append('<div id="append" class="col-lg-12"><div class="col-lg-2"><div class="form-group"><input type="text" name="displ_name[]" id="displ_name" value="" class="form-control" required="" autocomplete="off" placeholder="Discipline"></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="mark_seq[]" id="mark_seq" value="" class="form-control" required="" autocomplete="off" placeholder="Board"></div></div><div class="col-lg-4"><div class="form-group"><input type="text" name="insti_name[]" id="insti_name" value="" class="form-control" required="" autocomplete="off" placeholder="Institution Name"></div></div><div class="col-lg-2"> <div class="form-group"> <input type="text" name="year_pass[]" id="year_pass" value="" class="form-control" required="" autocomplete="off" placeholder="Year"> </div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 

          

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

    var max         = 5; //Experience  Field

    var wrap        = $(".input_fields_wraptwo"); 

    var add         = $(".addtwo_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendtwo" class="col-lg-12" style="margin-top:20px;"> <div class="col-lg-4"> <div class="form-group"> <label for="com_name">Company Name</label> <input type="text" name="com_name[]" id="com_name" class="form-control" required="" autocomplete="off" placeholder="Company Name"> </div></div><div class="col-lg-4"> <div class="form-group"> <label for="designation">Designation</label> <input type="text" name="designation[]" id="designation" class="form-control" required="" autocomplete="off" placeholder="Designation"> </div></div><div class="col-lg-4"> <div class="form-group"> <label for="duration">Duration (In Months)</label> <input type="number" name="duration[]" id="duration" class="form-control" required="" autocomplete="off" placeholder="Duration"> </div></div><div class="col-lg-4"> <div class="form-group"> <label for="promo_nos">No. Of Promotions</label> <input type="number" name="promo_nos[]" id="promo_nos" class="form-control" required="" autocomplete="off" placeholder="No. Of Promotions"> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="com_salary">Salary</label> <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span> <input type="text" name="com_salary[]" id="com_salary" class="form-control" required="" autocomplete="off" placeholder="Salary"> </div></div></div><button class="btn btn-danger btn-xs removetwo_field" style="margin-top:3px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".removetwo_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendtwo').remove(); x--;

    })

});

</script>



<script type="text/javascript">

$(document).ready(function() {

    var max         = 10; 

    var wrap        = $(".input_fields_wrapthree"); 

    var add         = $(".addthree_field_button"); 

   

    var x = 1; 

    var y = 10;

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendthree" class="col-lg-12" > <div class="col-lg-3"> <div class="form-group"><div class="input-group date" id="datetimepicker'+y+'"> <input type="text" name="oth_lett[]" id="oth_lett" class="form-control" placeholder="YYYY-MM-DD" value="" required="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span> </div></div></div><div class="col-lg-3"> <div class="form-group">  <input type="file" name="oth_let_pic[]" id="oth_let_pic" class="form-control" required="" value="" autocomplete="off"> </div></div><button class="btn btn-danger btn-xs removethree_field" style="margin-top:3px;">X</button></div>'); 

          

        }



        $('#datetimepicker'+y).datetimepicker({ format:'YYYY-MM-DD',  });



y++;

    });

   









    $(wrap).on("click",".removethree_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendthree').remove(); x--;

    });

});



</script>



    </head>

    <body>



        <div id="wrapper">



            <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../header.php'); // include Header Portion ?>

               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>



            <div id="page-wrapper">

				 <div class="row">

                    <div class="col-lg-12">

                       <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Employee Service Register :" ;} ?></h4>

               <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>

               <span style="float:right;">

                            <a href="mngempsrvc.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>

                         </span>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

					



                     <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                   <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

                    <fieldset>

                         <legend><h5><b>Basic:</b></h5></legend>

                         <div class="col-lg-12">

                                <div class="col-lg-6">              

                                    <div class="form-group">

                                        <label for="employee_id">Employee Name </label>

                                          <select name="employee_id" id="employee_id"  class="form-control" >



                                            <?php   

                                            if(isset($_GET['id'])){



                                               echo '<option value="'. $result->employee_id .'">'. $result->fullname .'</option> ';





                                            }





                                             ?>

                                             <?php if(!isset($_GET['id'])){?>

 

                                            <option value="">--Select--</option>

                                            <?php

                                                $empqry = "SELECT * FROM mstr_emp WHERE status='1' ";

                                                $req = mysqli_query($con,$empqry );

                                                while ($ret = mysqli_fetch_object($req))

                                                {

                                                    echo '<option value="'. $ret->id .'">'. $ret->fullname .'</option> ';

                                                }

                                            } ?>



                                            </select> 

                                                            

                                         </div>

                                </div>

                                <div class="col-lg-6">  

                                    <div class="form-group">

                                     <label for="contact_no">Contact No. </label>

                                     <input type="text" name="contact_no" id="contact_no" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->contact_no ; } ?>" placeholder="Contact No."autocomplete="off">

                                                    

                                    </div>

                                </div>

                        </div>

						<div class="col-lg-12"> <!-- for binding purpose -->

                            <b><p style="color: darkred;" id="empname"></p></b>

						</div>

                        <div class="col-lg-12">

                                <div class="col-lg-6">              

                                    <div class="form-group">

                                        <label for="alt_contact">Alternative Contact No.</label>

                                        <input type="text" name="alt_contact" id="alt_contact" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->alt_contact ; } ?>" placeholder="Alternative Contact No."autocomplete="off">

                                               

                                         </div>

                                </div>

                                <div class="col-lg-6">  

                                    <div class="form-group">

                                     <label for="mail_id">Email </label>

                                     <input type="email" name="mail_id" id="mail_id" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $result->mail_id ; } ?>" placeholder="Email"autocomplete="off">

                                                    

                                    </div>

                                </div>

                        </div>

                        <div class="col-lg-12">

                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="id_proof">ID Proof </label>

                                        <select name="id_proof" id="id_proof"  class="form-control" >



                                            <?php 



                                            if(isset($_GET['id']))

                                            {



                                                echo '<option value="'.$result->id_proof.'">'.$result->id_proof.'</option>';

                                            }





                                            ?>

 

                                            <option value="">--Select--</option>

                                            <option value="Adhar Card">Adhar Card</option>

                                            <option value="Pan Card">Pan Card</option>

                                            <option value="Passport">Passport</option>

                                            



                                            </select> 

                                        

                                               

                                         </div>

                                </div>

                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="id_proof_pic">Image</label>

                                        

										<input type="file" name="id_proof_pic" id="id_proof_pic" class="form-control"  value="" autocomplete="off">



                                       

                                        <?php

                                        if(isset($_GET['id'])){



                                        if($result->id_proof_pic!='')

                                                { 

                                                ?>

                                                <img src="<?php echo 'photo_id/'.$result->id_proof_pic; ?>" height=120 width=150>

                                                <input type="hidden" name="id_proof_pic_u" value="<?php  echo $result->id_proof_pic;  ?>"class= "form-control">

                                        <?php    }  }  ?>

										

										 

									

                                               

                                         </div>

                                </div>

                                <div class="col-lg-6">  

                                    <div class="form-group">

                                     <label for="fa_name">Father's/Spouse Name </label>

                                     <input type="text" name="fa_name" id="fa_name" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->fa_name; } ?>" placeholder="Father's/Spouse Name"autocomplete="off">

                                                    

                                    </div>

                                </div>

                                

                        </div>

                        <div class="col-lg-12">

                                <div class="col-lg-6">              

                                    <div class="form-group">

                                        <label for="fa_contact">Father's/Spouse Contact Number </label>

                                        <input type="text" name="fa_contact" id="fa_contact" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->fa_contact; } ?>" placeholder="Father's/Spouse Contact Number"autocomplete="off">

                                               

                                         </div>

                                </div>

                                <div class="col-lg-6">  

                                    <div class="form-group">

                                     <label for="fa_alt_contact">Father's/Spouse's Alternative Contact Number </label>

                                     <input type="text" name="fa_alt_contact" id="fa_alt_contact" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->fa_alt_contact; } ?>" placeholder="Father's/Spouse's Alternative Contact Number:"autocomplete="off">

                                                    

                                    </div>

                                </div>

                        </div>

                        <div class="col-lg-12">

                                <div class="col-lg-6">              

                                    <div class="form-group">

                                        <label for="fa_occup">Father's/Spouse's Occupation </label>

                                        <input type="text" name="fa_occup" id="fa_occup" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->fa_occup; } ?>" placeholder="Father's/Spouse's Occupation"autocomplete="off">

                                               

                                         </div>

                                </div>

                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="fa_id_proof">Father's/Spouse ID Proof</label>

                                        <select name="fa_id_proof" id="fa_id_proof"  class="form-control" >



                                            <?php 



                                            if(isset($_GET['id']))

                                            {



                                                echo '<option value="'.$result->fa_id_proof.'">'.$result->fa_id_proof.'</option>';

                                            }





                                            ?>

 

 

                                            <option value="">--Select--</option>

                                            <option value="Adhar Card">Adhar Card</option>

                                            <option value="Pan Card">Pan Card</option>

                                            <option value="Passport">Passport</option>

                                            



                                            </select> 

                                        

                                               

                                         </div>

                                </div>

                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="fa_id_pic">Image</label>

                                        

                                        <input type="file" name="fa_id_pic" id="fa_id_pic" class="form-control"  value= "" autocomplete="off">



                                        <?php

                                        if(isset($_GET['id'])){



                                        if($result->fa_id_pic!='')

                                                { 

                                                ?>

                                                <img src="<?php echo 'father_photo_id/'.$result->fa_id_pic; ?>" height=120 width=150>

                                                <input type="hidden" name="fa_id_pic_u" value="<?php echo $result->fa_id_pic; ?> "class= "form-control">

                                        <?php    }  } ?>

                                               

                                         </div>

                                </div>

                                

                        </div>

                        <div class="col-lg-12">

                            <div class="col-lg-6">  

                                    <div class="form-group">

                                     <label for="present_adss">Presesnt Address</label>

                                     

                                     <textarea name="present_adss" id="present_adss" class="form-control" rows="3" autocomplete="off"><?php if(isset($_GET['id'])){ echo $result->present_adss; } ?></textarea>

                                                    

                                    </div>

                                </div>

                                <div class="col-lg-6">              

                                    <div class="form-group">

                                        <label for="per_addss">Permanent Address</label>&nbsp;&nbsp;&nbsp;&nbsp;

                                        <!-- <input type="checkbox" name="checkadd" id="checkadd">&nbsp;Same as Presesnt Address -->

                                        <textarea name="per_addss" id="per_addss" class="form-control" rows="3" autocomplete="off"><?php if(isset($_GET['id'])){ echo $result->per_addss; } ?></textarea>

                                               

                                         </div>

                                </div>



                        </div>



                    </fieldset>

                    <!-- <script>

      function setaddress(){

        if ($("#checkadd").is(":checked")) {

          $('#per_addss').val($('#present_adss').val());

          $('#per_addss').attr('disabled', 'disabled');

        } else {

          $('#per_addss').removeAttr('disabled');

        }

      }



      $('#checkadd').click(function(){

        setaddress();

      })

      

    </script> -->



    <fieldset><legend><h5><b>Educational Details:</b></h5></legend>

        <div class="col-lg-12">

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="date_of_birth">Date Of Birth</label>

                            <div class='input-group date' id='datetimepicker1'>

                                    <input type="text" name="date_of_birth" id="date_of_birth" placeholder="YYYY-MM-DD" value="<?php if(isset($_GET['id'])){ echo $result->date_of_birth; } ?>" class="form-control datepicker" autocomplete="off">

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

                                 <?php if(!isset($_GET['id'])) { ?>

                                   <input type="text" name="displ_name[]" id="displ_name" value="" class="form-control" autocomplete="off" placeholder="Discipline"> 

                                  <?php } ?>



                             </div> 

                          </div>

                          <div class="col-lg-2">

                             <div class="form-group">

                                <label for="mark_seq">Marks(%)</label>

                               <?php if(!isset($_GET['id'])) { ?>

                                   <input type="text" name="mark_seq[]" id="mark_seq"  class="form-control" autocomplete="off" placeholder="Mark Precentage"> 

                               <?php } ?>

                             </div> 

                             

                          </div>

                         

                          <div class="col-lg-4">

                             <div class="form-group">

                                <label for="insti_name">Institution Name</label>

                                <?php if(!isset($_GET['id'])) { ?>

                                   <input type="text" name="insti_name[]" id="insti_name" value="" class="form-control" autocomplete="off" placeholder="Institution Name"> 

                            <?php } ?>

                             </div> 

                          </div>

                           <div class="col-lg-2">

                             <div class="form-group">

                                <label for="year_pass">Year</label>

                                <?php if(!isset($_GET['id'])) { ?>

                                   <input type="text" name="year_pass[]" id="year_pass" value="" class="form-control" autocomplete="off" placeholder="Year"> 

                                   <?php } ?>

                               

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

                                $ftcqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_employee_education x, hr_employee_service_register y WHERE y.id=$id AND y.unique_id = x.unique_id");

                     $k = 1;      

                           while($req=mysqli_fetch_object($ftcqry)) { 

                            ?>





            <div id="append" class="col-lg-12">

                <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">

                    <div class="col-lg-2">

                        <div class="form-group">

                            <input type="text" name="displ_name[]" id="displ_name" value="<?php if(isset($_GET['id'])){ echo $req->displ_name ; } ?>" class="form-control" autocomplete="off" placeholder="Discipline">

                        </div>

                    </div>

                    <div class="col-lg-2">

                        <div class="form-group">

                            <input type="text" name="mark_seq[]" id="mark_seq" value="<?php if(isset($_GET['id'])){ echo $req->mark_seq ; } ?>" class="form-control" autocomplete="off" placeholder="Board">

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="form-group">

                            <input type="text" name="insti_name[]" id="insti_name" value="<?php if(isset($_GET['id'])){ echo $req->insti_name ; } ?>" class="form-control" autocomplete="off" placeholder="Institution Name">

                        </div>

                    </div>

                    <div class="col-lg-2">

                        <div class="form-group">

                            <input type="text" name="year_pass[]" id="year_pass" value="<?php if(isset($_GET['id'])){ echo $req->year_pass ; } ?>" class="form-control" autocomplete="off" placeholder="Year"> </div>

                    </div>

                  <?php if($k > 1) { ?> 

                <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>



                 <?php } ?>

            </div>

             <?php $k++; } } ?>

</div>

        

    </fieldset>

                        <fieldset><legend><h5><b>Experience Details:</b></h5></legend>

 <div class="input_fields_wraptwo">

    

    <div class="col-lg-12">  

                                                             

                                   <div class="col-lg-4">

                                       <div class="form-group">

                                          <?php if(!isset($_GET['id'])){ ?> 

                                         <label for="com_name">Company Name</label>

                                        

                                          <input type="text" name="com_name[]" id="com_name"  class="form-control" autocomplete="off" placeholder="Company Name"> 

                                          <?php } ?>

                                       </div> 

                                    </div>                  

                                   

                                 <div class="col-lg-4">

                                     <div class="form-group">

                                        <?php if(!isset($_GET['id'])){ ?>

                                        <label for="designation">Designation</label>

                                        

                                          <input type="text" name="designation[]" id="designation"  class="form-control" autocomplete="off" placeholder="Designation">

                                   <?php } ?>

                                     </div>

                                </div>

                                 <div class="col-lg-4">

                                     <div class="form-group">

                                        <?php if(!isset($_GET['id'])){ ?>

                                        <label for="duration">Duration (In Months)</label>

                                        

                                          <input type="number" name="duration[]" id="duration"  class="form-control" autocomplete="off" placeholder="Duration">

                                   <?php } ?>

                                     </div>

                                </div> 

                                                 

                                   <div class="col-lg-4">

                                       <div class="form-group">

                                       <?php if(!isset($_GET['id'])){ ?>

                                         <label for="promo_nos">No. Of Promotions</label>

                                        

                                          <input type="number" name="promo_nos[]" id="promo_nos"  class="form-control" autocomplete="off" placeholder="No. Of Promotions"> 

                                           <?php } ?>

                                       </div> 

                                    </div>                  

                                   

                                 <div class="col-lg-2">

                                     <div class="form-group">

                                         <?php if(!isset($_GET['id'])){ ?>  

                                        <label for="com_salary">Salary</label>

                                       <div class="input-group">

                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                        

                                          <input type="text" name="com_salary[]" id="com_salary"  class="form-control" autocomplete="off" placeholder="Salary">

                                        </div>

                                             <?php } ?>

                                  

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

                                        $ftexqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_employee_experience x, hr_employee_service_register y WHERE y.id=$id AND y.unique_id = x.unique_id");

                                    $k = 1;      

                           while($reex=mysqli_fetch_object($ftexqry)) { 

                            ?>



                    <div id="appendtwo" class="col-lg-12" style="margin-top:20px;">

                        <div class="col-lg-4">

                            <div class="form-group">

                                <label for="com_name">Company Name</label>

                                <input type="text" name="com_name[]" id="com_name" value="<?php if(isset($_GET['id'])){ echo $reex->com_name ; } ?>" class="form-control" autocomplete="off" placeholder="Company Name"> </div>

                        </div>

                        <div class="col-lg-4">

                            <div class="form-group">

                                <label for="designation">Designation</label>

                                <input type="text" name="designation[]" id="designation" value="<?php if(isset($_GET['id'])){ echo $reex->designation ; } ?>" class="form-control" autocomplete="off" placeholder="Designation"> </div>

                        </div>

                        <div class="col-lg-4">

                            <div class="form-group">

                                <label for="duration">Duration (In Months)</label>

                                <input type="number" name="duration[]" id="duration" value="<?php if(isset($_GET['id'])){ echo $reex->duration ; } ?>" class="form-control" autocomplete="off" placeholder="Duration"> </div>

                        </div>

                        <div class="col-lg-4">

                            <div class="form-group">

                                <label for="promo_nos">No. Of Promotions</label>

                                <input type="number" name="promo_nos[]" id="promo_nos" value="<?php if(isset($_GET['id'])){ echo $reex->promo_nos ; } ?>" class="form-control" autocomplete="off" placeholder="No. Of Promotions"> </div>

                        </div>

                        <div class="col-lg-2">

                            <div class="form-group">

                                <label for="com_salary">Salary</label>

                                <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                    <input type="text" name="com_salary[]" id="com_salary" value="<?php if(isset($_GET['id'])){ echo $reex->com_salary ; } ?>" class="form-control" autocomplete="off" placeholder="Salary"> </div>

                            </div>

                        </div>

                        <?php if( $k> 1) {?>

                        <button class="btn btn-danger btn-xs removetwo_field" style="margin-top:3px;">X</button>

                    <?php } ?>

                </div>

                <?php $k++; }} ?>

</div>

</fieldset>

                        <fieldset><legend><h5><b>Current Employer:</b></h5></legend>

                            <div class="col-lg-12"> 

                             <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="off_lett">Date Of Issue Of Offer Letter</label>

                                        

                                        <div class='input-group date' id='datetimepicker2'>

                                    <input type="text" name="off_lett" id="off_lett" class="form-control" placeholder="YYYY-MM-DD"  value= "<?php if(isset($_GET['id'])){ echo $result->off_lett; } ?>" autocomplete="off">

                                <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>

                                </span>

                          </div>

                                               

                                         </div>

                                </div>

                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="off_let_pic">File</label>

                                        

                                        <input type="file" name="off_let_pic" id="off_let_pic" class="form-control"  value= "" autocomplete="off">

                                         <?php

                                        if(isset($_GET['id'])){



                                        if($result->off_let_pic!='')

                                                { 

                                                ?>
                                                 <?php echo $result->off_let_pic; ?>

                                                 <!--<img src="<?php //echo 'offer_letter/'.$result->off_let_pic; ?>" height=120 width=150> -->

                                                <input type="hidden" name="off_let_pic_u" value="<?php echo $result->off_let_pic; ?> "class= "form-control">

                                        <?php    }  } ?>

                                               

                                         </div>

                                </div>

                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="appnt_lett">Date Of Issue Of Appointment Letter</label>

                                        

                                        <div class='input-group date' id='datetimepicker3'>

                                    <input type="text" name="appnt_lett" id="appnt_lett" class="form-control" placeholder="YYYY-MM-DD"  value= "<?php if(isset($_GET['id'])){ echo $result->appnt_lett; } ?>" autocomplete="off">

                                <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>

                                </span>

                          </div>

                                               

                                         </div>

                                </div>



                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="appnt_let_pic">File</label>

                                        

                                        <input type="file" name="appnt_let_pic" id="appnt_let_pic" class="form-control"  value= "" autocomplete="off">

                                        <?php

                                        if(isset($_GET['id'])){



                                        if($result->appnt_let_pic!='')

                                                { 

                                                ?>

                                                <?php echo $result->appnt_let_pic; ?> 

                                              <!--  <img src="<?php// echo 'appoint_letter/'.$result->appnt_let_pic; ?>" height=120 width=150> -->  

                                                <input type="hidden" name="appnt_let_pic_u" value="<?php echo $result->appnt_let_pic; ?> "class= "form-control">

                                        <?php    } else { ?>

                                            <input type="hidden" name="appnt_let_pic_u" value=""class= "form-control">

                                     <?php   } } ?>

                                               

                                         </div>

                                </div>

                            </div>

                                <div class="col-lg-12">

                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="position">Position Hold</label>

                                        <input type="text" name="position" id="position" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $result->position; } ?>" placeholder="Position Hold"autocomplete="off">

                                               

                                         </div>

                                </div>

                                <div class="col-lg-3">  

                                    <div class="form-group">

                                     <label for="job_confrm">Date of  Job Confirmation </label>

                                     

                                     <div class='input-group date' id='datetimepicker4'>

                                    <input type="text" name="job_confrm" id="job_confrm" class="form-control" placeholder="YYYY-MM-DD"  value= "<?php if(isset($_GET['id'])){ echo $result->job_confrm; } ?>" autocomplete="off">

                                <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>

                                </span>

                          </div>

                                                    

                                    </div>

                                </div>

                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="training_no">No. of Training Attended</label>

                                        <input type="number" name="training_no" id="training_no" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->training_no; } ?>" placeholder="No. of Training Attended"autocomplete="off">

                                               

                                         </div>

                                </div>



                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="pf_accnt">PF Account Number</label>

                                        <input type="text" name="pf_accnt" id="pf_accnt" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->pf_accnt ; } ?>" placeholder="PF Account Number"autocomplete="off">

                                               

                                         </div>

                                </div>

                        </div>





                        <div class="col-lg-12">

                                

                                <div class="col-lg-3">  

                                    <div class="form-group">

                                     <label for="itax_pan">Income Tax Number ( PAN)</label>

                                     <input type="text" name="itax_pan" id="itax_pan" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $result->itax_pan ; } ?>" placeholder="Income Tax Number ( PAN)"autocomplete="off">

                                                    

                                    </div>

                                </div>

                                 <div class="col-lg-3">  

                                    <div class="form-group">

                                     <label for="uan_no">Universal Account Number (UAN) </label>

                                     <input type="text" name="uan_no" id="uan_no" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $result->uan_no ; } ?>" placeholder="Universal Account Number (UAN)"autocomplete="off">

                                                    

                                    </div>

                                </div>

                        </div>

  <div class="col-lg-12" style="margin: 15px;" > </div>



    <div class="input_fields_wrapthree" >

                        <div class="col-lg-12" >

                            <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="oth_lett">Date Of Other Letters Issued</label>

                                        <?php if (!isset($_GET['id'])) {?>

                                        <div class='input-group date' id='datetimepicker5'>

                                    <input type="text" name="oth_lett[]" id="oth_lett" class="form-control" placeholder="YYYY-MM-DD"  value= "" autocomplete="off">

                                <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>

                                </span>

                          

                          </div>

                            <?php } ?>

                                               

                                         </div>

                                </div>







                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="oth_let_pic">File</label>

                                        <?php if (!isset($_GET['id'])) {?>

                                        <input type="file" name="oth_let_pic[]" id="oth_let_pic" class="form-control"  value= "" autocomplete="off">

                                             <?php } ?>  

                                         </div>

                                </div>

                            <div class="col-lg-1">

                                     <div class="form-group">

                                        

                                        

                                          <button class="btn btn-primary btn-xs addthree_field_button">+</button>

                                  

                                     </div>

                                </div> 



                        </div>



                         <?php 

            if (isset($_GET['id'])) {

                                $ftotqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_employee_other_letter x, hr_employee_service_register y WHERE y.id=$id AND y.unique_id = x.unique_id");

                                $coun = mysqli_num_rows($ftotqry);



                                if($coun > 0) {

                     $k = 1;      

                           while($reoth=mysqli_fetch_object($ftotqry)) { 

                            ?>



                        <div id="appendthree" class="col-lg-12">

                            <div class="col-lg-3">

                                <div class="form-group">

                                    <div class="input-group date" id="datetimepicker5">

                                        <input type="text" name="oth_lett[]" id="oth_lett" value="<?php if(isset($_GET['id'])){ echo $reoth->oth_lett; } ?>" class="form-control" placeholder="YYYY-MM-DD" value="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span>

                                    </div>

                                </div>

                            </div>

                            <div class="col-lg-3">

                                <div class="form-group">



                                    <input type="file" name="oth_let_pic[]" id="oth_let_pic" class="form-control" value="" autocomplete="off">

                                    <?php

                                        if(isset($_GET['id'])){



                                        if($reoth->oth_let_pic!='')

                                                { 

                                                ?>

                                                <?php echo $reoth->oth_let_pic; ?>

                                             

                                                <input type="hidden" name="oth_let_pic_u[]" value="<?php echo $reoth->oth_let_pic; ?>" class= "form-control">

                                        <?php    }  else { ?>



                                                 <input type="hidden" name="oth_let_pic_u[]" value="" class= "form-control">

                                            <?php }} ?>





                                     </div>

                            </div>

                            <?php if($k> 1) {?>

                            <button class="btn btn-danger btn-xs removethree_field" style="margin-top:3px;">X</button>

                        <?php }?>

                        </div>

                        <?php $k++; }} else{ ?>



                            <div id="appendthree" class="col-lg-12">



<input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">

                            <div class="col-lg-3">

                                <div class="form-group">

                                    <div class="input-group date" id="datetimepicker6">

                                        <input type="text" name="oth_lett[]" id="oth_lett" value="" class="form-control" placeholder="YYYY-MM-DD" value="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span>

                                    </div>

                                </div>

                            </div>

                            <div class="col-lg-3">

                                <div class="form-group">

                                    <input type="file" name="oth_let_pic[]" id="oth_let_pic" class="form-control" value="" autocomplete="off">

                                     



                                 





                                     </div>

                            </div>

                            

                        </div>



                        <?php }} ?>

                    </div>





                            

                        </fieldset>

                        <div class="col-lg-12">



                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upempsvr"; } else { echo "cempsvr" ;} ?>" id="cempsvr"

                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">

                            </div>

                    



                </form>

					

							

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

