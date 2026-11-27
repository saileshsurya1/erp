<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['ltrmngmt'])){

$ltr_issud_by_id = $_SESSION['ERP_SESS_ID'];
$lttr_no = mysqli_real_escape_string($con, $_POST['lttr_no']);
$ltr_from = mysqli_real_escape_string($con, $_POST['ltr_from']);
$ltr_to = mysqli_real_escape_string($con, $_POST['ltr_to']);
$frm_organztn = mysqli_real_escape_string($con, $_POST['frm_organztn']);
$to_organztn = mysqli_real_escape_string($con, $_POST['to_organztn']);
$ltr_typ = mysqli_real_escape_string($con, $_POST['ltr_typ']);
$ltr_title = mysqli_real_escape_string($con, $_POST['ltr_title']);
$ltr_catgry_id = $_POST['ltr_catgry_id'];
$sent_date = $_POST['sent_date'];
$recv_date = $_POST['recv_date'];
$snt_thrgh = mysqli_real_escape_string($con, $_POST['snt_thrgh']);
$curir_name = mysqli_real_escape_string($con, $_POST['curir_name']);
$trckng_no = mysqli_real_escape_string($con, $_POST['trckng_no']);
$ltr_status = mysqli_real_escape_string($con, $_POST['ltr_status']);
$ltr_desc = mysqli_real_escape_string($con, $_POST['ltr_desc']);


$ext = pathinfo($_FILES['ltr_attch']['name'], PATHINFO_EXTENSION);

$ltr_attch = time().rand(1000,9999).'.'.$ext;

$upl = move_uploaded_file($_FILES["ltr_attch"]["tmp_name"], 'lettr_mngmt/'.$ltr_attch);

$created_on = date('Y-m-d H:i:s');

$insqry = "INSERT INTO `hr_letter_management` (`ltr_issud_by_id`, `lttr_no`, `ltr_from`, `ltr_to`, `frm_organztn`, `to_organztn`, `ltr_typ`, `ltr_title`, `ltr_catgry_id`, `sent_date`, `recv_date`, `snt_thrgh`, `curir_name`, `trckng_no`, `ltr_status`, `ltr_desc`, `ltr_attch`, `created_on`, `status`) VALUES ( '$ltr_issud_by_id', '$lttr_no', '$ltr_from', '$ltr_to', '$frm_organztn', '$to_organztn', '$ltr_typ', '$ltr_title', '$ltr_catgry_id', '$sent_date', '$recv_date', '$snt_thrgh', '$curir_name', '$trckng_no', '$ltr_status', '$ltr_desc', '$ltr_attch', '$created_on', '1')";

$sql = mysqli_query($con, $insqry);

if($sql){

  $msg = "Letter Management Added Successfully";
}

}


 ?>
<?php
if(isset($_POST['upltrmngmt'])){

$id = $_GET['id'];
$lttr_no = mysqli_real_escape_string($con, $_POST['lttr_no']);
$ltr_from = mysqli_real_escape_string($con, $_POST['ltr_from']);
$ltr_to = mysqli_real_escape_string($con, $_POST['ltr_to']);
$frm_organztn = mysqli_real_escape_string($con, $_POST['frm_organztn']);
$to_organztn = mysqli_real_escape_string($con, $_POST['to_organztn']);
$ltr_typ = mysqli_real_escape_string($con, $_POST['ltr_typ']);
$ltr_title = mysqli_real_escape_string($con, $_POST['ltr_title']);
$ltr_catgry_id = $_POST['ltr_catgry_id'];
$sent_date = $_POST['sent_date'];
$recv_date = $_POST['recv_date'];
$snt_thrgh = mysqli_real_escape_string($con, $_POST['snt_thrgh']);
$curir_name = mysqli_real_escape_string($con, $_POST['curir_name']);
$trckng_no = mysqli_real_escape_string($con, $_POST['trckng_no']);
$ltr_status = mysqli_real_escape_string($con, $_POST['ltr_status']);
$ltr_desc = mysqli_real_escape_string($con, $_POST['ltr_desc']);

if($_POST['ltr_attch_u']!='' && $_FILES['ltr_attch']['name']== FALSE)

        {

            $ltr_attch = $_POST['ltr_attch_u']; // hidden value

        }

else{

    $ext = pathinfo($_FILES['ltr_attch']['name'], PATHINFO_EXTENSION);

$ltr_attch = time().rand(1000,9999).'.'.$ext;

$upl = move_uploaded_file($_FILES["ltr_attch"]["tmp_name"], 'lettr_mngmt/'.$ltr_attch);

    }


$upqry = "UPDATE `hr_letter_management` SET `lttr_no`='$lttr_no',`ltr_from`='$ltr_from',`ltr_to`='$ltr_to',`frm_organztn`='$frm_organztn',`to_organztn`='$to_organztn',`ltr_typ`='$ltr_typ',`ltr_title`='$ltr_title',`ltr_catgry_id`='$ltr_catgry_id',`sent_date`='$sent_date',`recv_date`='$recv_date',`snt_thrgh`='$snt_thrgh',`curir_name`='$snt_thrgh',`trckng_no`='$trckng_no',`ltr_status`='$ltr_status',`ltr_desc`='$ltr_desc',`ltr_attch`='$ltr_attch' WHERE id=".$id;


$upsql = mysqli_query($con, $upqry);   

if($upsql){

 $msg = "Letter Management Updated Successfully";
}

}


 ?>

<?php 

if(isset($_GET['id'])){

$id=$_GET['id'];

$fetchquery= mysqli_query($con, "SELECT x.*,y.`fullname`,z.`ltr_ctg_nm` FROM `hr_letter_management` x , `mstr_emp` y, `hr_letter_category` z WHERE x.`ltr_issud_by_id` = y.`id` AND x.`ltr_catgry_id`= z.`id` AND x.`status`='1' AND x.`id`=".$id);

$result = mysqli_fetch_object($fetchquery);

}

?> 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

       <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Letter Management :" ;} ?> : Suryam Group</title>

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
<script>

   $(function () {

    $('#datetimepicker1,#datetimepicker2').datetimepicker({



      format:'YYYY-MM-DD',

    });

  });

</script>
<script>

	$(document).ready(function(){

		$("#ltrmngmt").click(function(){

			var lttr_no = $("#lttr_no").val();
			var ltr_from = $("#ltr_from").val();
			var ltr_to = $("#ltr_to").val();
			var frm_organztn = $("#frm_organztn").val();
			var to_organztn = $("#to_organztn").val();
			var ltr_typ = $("#ltr_typ").val();
			var ltr_title = $("#ltr_title").val();
			var ltr_catgry_id = $("#ltr_catgry_id").val();
			var snt_thrgh = $("#snt_thrgh").val();
			var curir_name = $("#curir_name").val();
			var trckng_no = $("#trckng_no").val();
			var ltr_status = $("#ltr_status").val();
			var ltr_desc = $("#ltr_desc").val();
      <?php if(!isset($_GET['id'])) {?>
			var ltr_attch = $("#ltr_attch").val();
          <?php } ?>

if (lttr_no == ''){

$('#lttr_no').css("border","2px solid #ec1313");

alert("Enter Letter Number");

$('#lttr_no').focus();

return false;

}

else if (ltr_from == '') {

$('#lttr_no').css("border","1px solid #D3D3D3");



$('#ltr_from').css("border","2px solid #ec1313");

alert("Enter Letter From");

$('#ltr_from').focus();

return false;

}	

else if (ltr_to == '') {

$('#lttr_no,#ltr_from').css("border","1px solid #D3D3D3");

$('#ltr_to').css("border","2px solid #ec1313");
alert("Enter Letter To");
$('#ltr_to').focus();
return false;

}	

else if (frm_organztn == '') {

$('#lttr_no,#ltr_from,#ltr_to').css("border","1px solid #D3D3D3");

$('#frm_organztn').css("border","2px solid #ec1313");
alert("Enter From Organisation");
$('#frm_organztn').focus();
return false;

}
else if (to_organztn == '') {

$('#lttr_no,#ltr_from,#ltr_to,#frm_organztn').css("border","1px solid #D3D3D3");

$('#to_organztn').css("border","2px solid #ec1313");
alert("Enter To Organisation");
$('#to_organztn').focus();
return false;

}
else if (ltr_typ == '') {

$('#lttr_no,#ltr_from,#ltr_to,#frm_organztn,#to_organztn').css("border","1px solid #D3D3D3");

$('#ltr_typ').css("border","2px solid #ec1313");
alert("Select Letter Type");
$('#ltr_typ').focus();
return false;

}
else if (ltr_title == '') {

$('#lttr_no,#ltr_from,#ltr_to,#frm_organztn,#to_organztn,#ltr_typ').css("border","1px solid #D3D3D3");

$('#ltr_title').css("border","2px solid #ec1313");
alert("Enter Letter Title");
$('#ltr_title').focus();
return false;

}
else if (ltr_catgry_id == '') {

$('#lttr_no,#ltr_from,#ltr_to,#frm_organztn,#to_organztn,#ltr_typ,#ltr_title').css("border","1px solid #D3D3D3");

$('#ltr_catgry_id').css("border","2px solid #ec1313");
alert("Select Letter Category");
$('#ltr_catgry_id').focus();
return false;

}
else if (snt_thrgh == '') {

$('#lttr_no,#ltr_from,#ltr_to,#frm_organztn,#to_organztn,#ltr_typ,#ltr_title,#ltr_catgry_id').css("border","1px solid #D3D3D3");

$('#snt_thrgh').css("border","2px solid #ec1313");
alert("Enter Sent Through");
$('#snt_thrgh').focus();
return false;

}
else if (curir_name == '') {

$('#lttr_no,#ltr_from,#ltr_to,#frm_organztn,#to_organztn,#ltr_typ,#ltr_title,#ltr_catgry_id,#snt_thrgh').css("border","1px solid #D3D3D3");

$('#curir_name').css("border","2px solid #ec1313");
alert("Enter Courier Name");
$('#curir_name').focus();
return false;

}
else if (trckng_no == '') {

$('#lttr_no,#ltr_from,#ltr_to,#frm_organztn,#to_organztn,#ltr_typ,#ltr_title,#ltr_catgry_id,#snt_thrgh,#curir_name').css("border","1px solid #D3D3D3");

$('#trckng_no').css("border","2px solid #ec1313");
alert("Enter Tracking Number");
$('#trckng_no').focus();
return false;

}

else if (ltr_status == '') {

$('#lttr_no,#ltr_from,#ltr_to,#frm_organztn,#to_organztn,#ltr_typ,#ltr_title,#ltr_catgry_id,#snt_thrgh,#curir_name,#trckng_no').css("border","1px solid #D3D3D3");

$('#ltr_status').css("border","2px solid #ec1313");
alert("Enter Letter Status");
$('#ltr_status').focus();
return false;

}

else if (ltr_desc == '') {

$('#lttr_no,#ltr_from,#ltr_to,#frm_organztn,#to_organztn,#ltr_typ,#ltr_title,#ltr_catgry_id,#snt_thrgh,#curir_name,#trckng_no,#ltr_status').css("border","1px solid #D3D3D3");

$('#ltr_desc').css("border","2px solid #ec1313");
alert("Enter Letter Description");
$('#ltr_desc').focus();
return false;

}
 <?php if(!isset($_GET['id'])) {?>
else if (ltr_attch == '') {

$('#lttr_no,#ltr_from,#ltr_to,#frm_organztn,#to_organztn,#ltr_typ,#ltr_title,#ltr_catgry_id,#snt_thrgh,#curir_name,#trckng_no,#ltr_status,#ltr_desc').css("border","1px solid #D3D3D3");

$('#ltr_attch').css("border","2px solid #ec1313");
alert("Upload Letter Attachment");
$('#ltr_attch').focus();
return false;

}
<?php } ?>
else{

	return true;
}
		})
	})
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

               <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Letter Management :" ;} ?></h4>

                <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>

                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    

                <span style="float:right;">

        <a href="mngltrmgmt.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>

        </span>   



                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

                    	<fieldset><legend><h5><b>Basic:</b></h5></legend>


            <div class="col-lg-12">
                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="ltr_issud_by_id">Letter Issued By</label>

                      <input type="text" name="ltr_issud_by_id" id="ltr_issud_by_id" value="<?php if(isset($_GET['id'])){ echo $result->fullname; } else { echo $_SESSION['ERP_SESS_FULLNAME']; } ?>" readonly="" class="form-control" autocomplete="off"> 

                    </div>

                  </div>

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="lttr_no">Letter Number</label>

                      <input type="text" name="lttr_no" id="lttr_no" value="<?php if(isset($_GET['id'])){ echo $result->lttr_no; } ?>" class="form-control" placeholder="Letter Number" autocomplete="off"> 

                    </div>

                  </div>

                  </div>

                  <div class="col-lg-12">
                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="ltr_from">Letter From</label>

                      <input type="text" name="ltr_from" id="ltr_from" value="<?php if(isset($_GET['id'])){ echo $result->ltr_from; } ?>" placeholder="Letter From" class="form-control" autocomplete="off"> 

                    </div>

                  </div>

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="ltr_to">Letter To</label>

                      <input type="text" name="ltr_to" id="ltr_to" value="<?php if(isset($_GET['id'])){ echo $result->ltr_to; } ?>" class="form-control" placeholder="Letter To" autocomplete="off"> 

                    </div>

                  </div>

                  </div>

                   <div class="col-lg-12">
                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="frm_organztn">From Organisation</label>

                      <input type="text" name="frm_organztn" id="frm_organztn" value="<?php if(isset($_GET['id'])){ echo $result->frm_organztn; } ?>" placeholder="From Organisation" class="form-control" autocomplete="off"> 

                    </div>

                  </div>

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="to_organztn">To Organisation</label>

                      <input type="text" name="to_organztn" id="to_organztn" value="<?php if(isset($_GET['id'])){ echo $result->to_organztn; } ?>" class="form-control" placeholder="To Organisation" autocomplete="off"> 

                    </div>

                  </div>

                  </div>

                  <div class="col-lg-12">
                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="ltr_typ">Letter Type</label>

                      <select name="ltr_typ" id="ltr_typ" class="form-control" > 

                         <?php

                          if(isset($_GET['id'])){

                            echo '<option value="'. $result->ltr_typ .'">'. $result->ltr_typ .'</option> ';
                          }

                           ?>

                      	<option value="">--Select--</option>
                      	<option value="IN">IN</option>
                      	<option value="OUT">OUT</option>

                      </select> 

                    </div>

                  </div>

                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="ltr_title">Letter Title</label>

                      <input type="text" name="ltr_title" id="ltr_title" value="<?php if(isset($_GET['id'])){ echo $result->ltr_title; } ?>" class="form-control" placeholder="Letter Title" autocomplete="off"> 

                    </div>

                  </div>

                  </div>

                   <div class="col-lg-12">
                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="ltr_catgry_id">Letter Category</label>

                      <select name="ltr_catgry_id" id="ltr_catgry_id" class="form-control" > 
                          
                          <?php

                          if(isset($_GET['id'])){

                            echo '<option value="'. $result->ltr_catgry_id .'">'. $result->ltr_ctg_nm .'</option> ';
                          }

                           ?>
                      	<option value="">--Select--</option>
                      <?php

                      $ltr = mysqli_query($con, "SELECT * FROM hr_letter_category WHERE status ='1'");

                      while($ltrftch = mysqli_fetch_object($ltr)){

                        echo '<option value="'. $ltrftch->id .'">'. $ltrftch->ltr_ctg_nm .'</option> ';
                      }


                       ?>

                      </select>  

                    </div>

                  </div>
                  <div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="sent_date">Sent Date</label>

                            <div class='input-group date' id='datetimepicker1'>

                    				<input type="text" name="sent_date" id="sent_date" placeholder="YYYY-MM-DD" value="<?php if(isset($_GET['id'])){ echo $result->sent_date; } ?>" class="form-control datepicker" autocomplete="off">

                                <span class="input-group-addon">

                                                          <span class="glyphicon glyphicon-calendar"></span>

                                                        </span>

                          </div>

                    			</div>

                    		</div>

        

                  </div>
                  <div class="col-lg-12">

                  	<div class="col-lg-6">

                    			<div class="form-group">

                    				<label for="recv_date">Received Date</label>

                            <div class='input-group date' id='datetimepicker2'>

                    				<input type="text" name="recv_date" id="recv_date" placeholder="YYYY-MM-DD" value="<?php if(isset($_GET['id'])){ echo $result->recv_date; } ?>" class="form-control datepicker" autocomplete="off">

                                <span class="input-group-addon">

                                                          <span class="glyphicon glyphicon-calendar"></span>

                                                        </span>

                          </div>

                    			</div>

                    		</div>

                    		<div class="col-lg-6">

                    <div class="form-group">

                      <label for="snt_thrgh">Sent Through</label>

                      <input type="text" name="snt_thrgh" id="snt_thrgh" value="<?php if(isset($_GET['id'])){ echo $result->snt_thrgh; } ?>" class="form-control" placeholder="Sent Through" autocomplete="off"> 

                    </div>

                  </div>

                  </div>	
                  <div class="col-lg-12">

                  	<div class="col-lg-6">

                    <div class="form-group">

                      <label for="curir_name">Courier Name</label>

                      <input type="text" name="curir_name" id="curir_name" value="<?php if(isset($_GET['id'])){ echo $result->curir_name; } ?>" class="form-control" placeholder="Courier Name" autocomplete="off"> 

                    </div>

                  </div>
                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="trckng_no">Tracking Number</label>

                      <input type="text" name="trckng_no" id="trckng_no" value="<?php if(isset($_GET['id'])){ echo $result->trckng_no; } ?>" class="form-control" placeholder="Tracking Number" autocomplete="off"> 

                    </div>

                  </div>

                  </div>	
                  <div class="col-lg-12">
                  	<div class="col-lg-6">

                    <div class="form-group">

                      <label for="ltr_status">Letter Status</label>

                      <input type="text" name="ltr_status" id="ltr_status" value="<?php if(isset($_GET['id'])){ echo $result->ltr_status; } ?>" class="form-control" placeholder="Letter Status" autocomplete="off"> 

                    </div>

                  </div>
                  <div class="col-lg-6">

                    <div class="form-group">

                      <label for="ltr_desc">Letter Description</label>

                      <textarea name="ltr_desc" id="ltr_desc"  class="form-control" placeholder="Letter Description" autocomplete="off"><?php if(isset($_GET['id'])){ echo $result->ltr_desc; } ?></textarea> 

                    </div>

                  </div>

                  </div>	
                    <div class="col-lg-12">
                  	<div class="col-lg-6">

                    <div class="form-group">

                      <label for="ltr_attch">Letter Attachment</label>

                      <input type="file" name="ltr_attch" id="ltr_attch" value="" class="form-control" > 


                                        <?php

                                        if(isset($_GET['id'])){



                                        if($result->ltr_attch!='')

                                                { 

                                                ?>

                                                <?php echo $result->ltr_attch; ?>

                                                <input type="hidden" name="ltr_attch_u" value="<?php  echo $result->ltr_attch;  ?>"class= "form-control">

                                        <?php    }  }  ?>

                    </div>

                  </div>


                    	</fieldset>


                    	<div class="col-lg-12">

                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upltrmngmt"; } else { echo "ltrmngmt" ;} ?>" id="ltrmngmt"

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