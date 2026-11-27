<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php

if(isset($_POST['msters'])){


   $bucket = $_POST['bucket'];
   $project_id = $_POST['project_id'];
   $sub_prjct_id = $_POST['sub_prjct_id'];
   $state_id = $_POST['state_id'];
   $payment = $_POST['payment'];
   $sub_type = mysqli_real_escape_string($con, $_POST['sub_type']);
   $bill_no = mysqli_real_escape_string($con, $_POST['bill_no']);
   $bill_dt = $_POST['bill_dt'];
   $actual_bill_dt = $_POST['actual_bill_dt'];
   $client_name = mysqli_real_escape_string($con, $_POST['client_name']);
   $unit = mysqli_real_escape_string($con, $_POST['unit']);
   $amount = mysqli_real_escape_string($con, $_POST['amount']);
   $bank = mysqli_real_escape_string($con, $_POST['bank']);
   $payment_dt = $_POST['payment_dt'];
   $amnt_in_bank = mysqli_real_escape_string($con, $_POST['amnt_in_bank']);
   $rmrks = mysqli_real_escape_string($con, $_POST['rmrks']);
   $it_tds_percent = mysqli_real_escape_string($con, $_POST['it_tds_percent']);
   $it_tds_amount = mysqli_real_escape_string($con, $_POST['it_tds_amount']);
   $gst_percent = mysqli_real_escape_string($con, $_POST['gst_percent']);
   $gst_amount = mysqli_real_escape_string($con, $_POST['gst_amount']);
   $lc_percent = mysqli_real_escape_string($con, $_POST['lc_percent']);
   $lc_amount = mysqli_real_escape_string($con, $_POST['lc_amount']);
   $eot_percent = mysqli_real_escape_string($con, $_POST['eot_percent']);
   $eot_amount = mysqli_real_escape_string($con, $_POST['eot_amount']);
   $royality_percent = mysqli_real_escape_string($con, $_POST['royality_percent']);
   $royality_amount = mysqli_real_escape_string($con, $_POST['royality_amount']);
   $penalty_percent = mysqli_real_escape_string($con, $_POST['penalty_percent']);
   $penalty_amount = mysqli_real_escape_string($con, $_POST['penalty_amount']);
   $sd_percent = mysqli_real_escape_string($con, $_POST['sd_percent']);
   $sd_amount = mysqli_real_escape_string($con, $_POST['sd_amount']);
   $add_sd_percent = mysqli_real_escape_string($con, $_POST['add_sd_percent']);
   $add_sd_amount = mysqli_real_escape_string($con, $_POST['add_sd_amount']);
   $oth_dedctn = mysqli_real_escape_string($con, $_POST['oth_dedctn']);
   $total_amnt = mysqli_real_escape_string($con, $_POST['total_amnt']);
   $diffrnc = mysqli_real_escape_string($con, $_POST['diffrnc']);
   $agng_ins_dt = mysqli_real_escape_string($con, $_POST['agng_ins_dt']);
   $agng_actual = mysqli_real_escape_string($con, $_POST['agng_actual']);
   $diff_actl_vs_prnt = mysqli_real_escape_string($con, $_POST['diff_actl_vs_prnt']);
   $coln_ex_id = $_POST['coln_ex_id'];
   $prjt_mngr_id = $_POST['prjt_mngr_id'];
   $dely_resn = mysqli_real_escape_string($con, $_POST['dely_resn']);
   $prsn_rsnbl = mysqli_real_escape_string($con, $_POST['prsn_rsnbl']);
   $created_on =  date('Y-m-d H:i:s');
   $unique_id = rand(100000,999999);

 $insqry = "INSERT INTO `coll_colctn_info` ( `bucket`, `project_id`,`sub_prjct_id`, `state_id`, `payment`, `sub_type`, `bill_no`, `bill_dt`, `actual_bill_dt`, `client_name`, `unit`, `amount`, `bank`, `payment_dt`, `amnt_in_bank`,`rmrks`,`it_tds_percent`, `it_tds_amount`, `gst_percent`, `gst_amount`, `lc_percent`, `lc_amount`, `eot_percent`, `eot_amount`, `royality_percent`, `royality_amount`, `penalty_percent`, `penalty_amount`, `sd_percent`, `sd_amount`, `add_sd_percent`, `add_sd_amount`, `oth_dedctn`, `total_amnt`, `diffrnc`, `agng_ins_dt`, `agng_actual`, `diff_actl_vs_prnt`, `coln_ex_id`, `prjt_mngr_id`, `dely_resn`, `prsn_rsnbl`, `created_on`, `unique_id`, `status`) VALUES ('$bucket','$project_id','$sub_prjct_id','$state_id','$payment','$sub_type','$bill_no','$bill_dt','$actual_bill_dt','$client_name','$unit','$amount','$bank','$payment_dt','$amnt_in_bank','$rmrks','$it_tds_percent','$it_tds_amount','$gst_percent','$gst_amount','$lc_percent','$lc_amount','$eot_percent','$eot_amount','$royality_percent','$royality_amount','$penalty_percent','$penalty_amount','$sd_percent','$sd_amount','$add_sd_percent','$add_sd_amount','$oth_dedctn','$total_amnt','$diffrnc','$agng_ins_dt','$agng_actual','$diff_actl_vs_prnt','$coln_ex_id','$prjt_mngr_id','$dely_resn','$prsn_rsnbl','$created_on','$unique_id','1') "; 
$sql = mysqli_query($con, $insqry);



if($sql){



	   $letter = count($_POST['lettr_no']);



    for ($i=0; $i<$letter; $i++){



 if ($_POST['lettr_no'][0] != ''){



        $lettr_no = mysqli_real_escape_string($con, $_POST['lettr_no'][$i]);
        $follow_dt = $_POST['follow_dt'][$i];



 if($_FILES['letter_pic']['name'][$i]!='') {



    $exn = pathinfo($_FILES['letter_pic']['name'][$i], PATHINFO_EXTENSION);

    $let_pic = time().rand(1000,9999).'.'.$exn;

    $ottupl = move_uploaded_file($_FILES["letter_pic"]["tmp_name"][$i], 'letter_img/'.$let_pic);

          }

         else {



    $let_pic = '';

          }

    $othins = mysqli_query($con, "INSERT INTO coll_colctn_follwup (lettr_no,follow_dt,letter_pic,unique_id,status) VALUES ('$lettr_no','$follow_dt','$let_pic','$unique_id','1')");





   }





}
}


if($sql){

	$msg = "Collection Info Added Successfully";
}

}

 ?>


<?php
if(isset($_POST['upmsters'])){
  $id = $_GET['id'];
  $bucket = $_POST['bucket'];
   $project_id = $_POST['project_id'];
    $sub_prjct_id = $_POST['sub_prjct_id'];
   $state_id = $_POST['state_id'];
   $payment = $_POST['payment'];
   $sub_type = mysqli_real_escape_string($con, $_POST['sub_type']);
   $bill_no = mysqli_real_escape_string($con, $_POST['bill_no']);
   $bill_dt = $_POST['bill_dt'];
   $actual_bill_dt = $_POST['actual_bill_dt'];
   $client_name = mysqli_real_escape_string($con, $_POST['client_name']);
   $unit = mysqli_real_escape_string($con, $_POST['unit']);
   $amount = mysqli_real_escape_string($con, $_POST['amount']);
   $bank = mysqli_real_escape_string($con, $_POST['bank']);
   $payment_dt = $_POST['payment_dt'];
   $amnt_in_bank = mysqli_real_escape_string($con, $_POST['amnt_in_bank']);
   $rmrks = mysqli_real_escape_string($con, $_POST['rmrks']);
   $it_tds_percent = mysqli_real_escape_string($con, $_POST['it_tds_percent']);
   $it_tds_amount = mysqli_real_escape_string($con, $_POST['it_tds_amount']);
   $gst_percent = mysqli_real_escape_string($con, $_POST['gst_percent']);
   $gst_amount = mysqli_real_escape_string($con, $_POST['gst_amount']);
   $lc_percent = mysqli_real_escape_string($con, $_POST['lc_percent']);
   $lc_amount = mysqli_real_escape_string($con, $_POST['lc_amount']);
   $eot_percent = mysqli_real_escape_string($con, $_POST['eot_percent']);
   $eot_amount = mysqli_real_escape_string($con, $_POST['eot_amount']);
   $royality_percent = mysqli_real_escape_string($con, $_POST['royality_percent']);
   $royality_amount = mysqli_real_escape_string($con, $_POST['royality_amount']);
   $penalty_percent = mysqli_real_escape_string($con, $_POST['penalty_percent']);
   $penalty_amount = mysqli_real_escape_string($con, $_POST['penalty_amount']);
   $sd_percent = mysqli_real_escape_string($con, $_POST['sd_percent']);
   $sd_amount = mysqli_real_escape_string($con, $_POST['sd_amount']);
   $add_sd_percent = mysqli_real_escape_string($con, $_POST['add_sd_percent']);
   $add_sd_amount = mysqli_real_escape_string($con, $_POST['add_sd_amount']);
   $oth_dedctn = mysqli_real_escape_string($con, $_POST['oth_dedctn']);
   $total_amnt = mysqli_real_escape_string($con, $_POST['total_amnt']);
   $diffrnc = mysqli_real_escape_string($con, $_POST['diffrnc']);
   $agng_ins_dt = mysqli_real_escape_string($con, $_POST['agng_ins_dt']);
   $agng_actual = mysqli_real_escape_string($con, $_POST['agng_actual']);
   $diff_actl_vs_prnt = mysqli_real_escape_string($con, $_POST['diff_actl_vs_prnt']);
   $coln_ex_id = $_POST['coln_ex_id'];
   $prjt_mngr_id = $_POST['prjt_mngr_id'];
   $dely_resn = mysqli_real_escape_string($con, $_POST['dely_resn']);
   $prsn_rsnbl = mysqli_real_escape_string($con, $_POST['prsn_rsnbl']);


  $upqry = " UPDATE `coll_colctn_info` SET `bucket`='$bucket',`project_id`='$project_id',`sub_prjct_id`='$sub_prjct_id',`state_id`='$state_id',`payment`='$payment',`sub_type`='$sub_type',`bill_no`='$bill_no',`bill_dt`='$bill_dt',`actual_bill_dt`='$actual_bill_dt',`client_name`='$client_name',`unit`='$unit',`amount`='$amount',`bank`='$bank',`payment_dt`='$payment_dt',`amnt_in_bank`='$amnt_in_bank',`rmrks`='$rmrks',`it_tds_percent`='$it_tds_percent',`it_tds_amount`='$it_tds_amount',`gst_percent`='$gst_percent',`gst_amount`='$gst_amount',`lc_percent`='$lc_percent',`lc_amount`='$lc_amount',`eot_percent`='$eot_percent',`eot_amount`='$eot_amount',`royality_percent`='$royality_percent',`royality_amount`='$royality_amount',`penalty_percent`='$penalty_percent',`penalty_amount`='$penalty_amount',`sd_percent`='$sd_percent',`sd_amount`='$sd_amount',`add_sd_percent`='$add_sd_percent',`add_sd_amount`='$add_sd_amount',`oth_dedctn`='$oth_dedctn',`total_amnt`='$total_amnt',`diffrnc`='$diffrnc',`agng_ins_dt`='$agng_ins_dt',`agng_actual`='$agng_actual',`diff_actl_vs_prnt`='$diff_actl_vs_prnt',`coln_ex_id`='$coln_ex_id',`prjt_mngr_id`='$prjt_mngr_id',`dely_resn`='$dely_resn',`prsn_rsnbl`='$prsn_rsnbl' WHERE id=".$id ;

  $upsql = mysqli_query($con, $upqry);



  if($upsql){

    $deleteqry =mysqli_query($con , "DELETE FROM `coll_colctn_follwup` WHERE `unique_id`='$_POST[unique_id]'");


$letter = count($_POST['lettr_no']);



    for ($i=0; $i<$letter; $i++){



 if ($_POST['lettr_no'][0] != ''){


         $unique_id = $_POST['unique_id'];
        $lettr_no = mysqli_real_escape_string($con, $_POST['lettr_no'][$i]);
        $follow_dt = $_POST['follow_dt'][$i];



 if(isset($_POST['letter_pic_u'][$i])!='' && $_FILES['letter_pic']['name'][$i]== FALSE) //For File update with existing value

         {





              $let_pic = $_POST['letter_pic_u'][$i]; // hidden value

         }

         else{



         if($_FILES['letter_pic']['name'][$i]!='') { // for new file insert with previous data exist



     $exn = pathinfo($_FILES['letter_pic']['name'][$i], PATHINFO_EXTENSION);

     $let_pic = time().rand(1000,9999).'.'.$exn;

     $ottupl = move_uploaded_file($_FILES["letter_pic"]["tmp_name"][$i], 'letter_img/'.$let_pic);

             }

             else {



                 $let_pic = '';

             }

  }


    $othins = mysqli_query($con, "INSERT INTO coll_colctn_follwup (lettr_no,follow_dt,letter_pic,unique_id,status) VALUES ('$lettr_no','$follow_dt','$let_pic','$unique_id','1')");





   }





}




}

  if($upsql){

  	$msg ="Collection Info Updated Successfully";
  }







}



 ?> 

<?php
if(isset($_GET['id'])){

$id = $_GET['id'];

$ftqry = mysqli_query($con, "SELECT x.*,y.`pname`,z.`sname`,a.`fullname`,b.`spname` FROM `coll_colctn_info` x,`coll_project` y,`crmwtp_state` z,`mstr_emp` a,`coll_subproject` b WHERE x.`project_id`=y.`id` AND x.`state_id`=z.`id` AND x.`coln_ex_id`=a.`id` AND x.`status`='1' AND x.`sub_prjct_id` =b.`id` AND x.`id`=".$id);

$result = mysqli_fetch_object($ftqry);



}


 ?> 



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Collection :" ;} ?>  Suryam Group</title>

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

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>

   $(function () {

    $('#datetimepicker1,#datetimepicker2,#datetimepicker3,#datetimepicker4').datetimepicker({



      format:'YYYY-MM-DD',

    });

  });

</script>
<script type="text/javascript">
$(document).ready(function() {
    var max         = 10; 
    var wrap        = $(".input_fields_wrap"); 
    var add         = $(".add_field_button"); 
   
    var x = 1; 
    var y = 10;
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div id="append" class="col-lg-12"> <div class="col-lg-3"> <div class="form-group"> <input type="text" name="lettr_no[]" id="lettr_no" class="form-control" required="" value="" placeholder="Letter No." autocomplete="off"> </div></div><div class="col-lg-3"> <div class="form-group"> <div class="input-group date" id="datetimepicker'+y+'"> <input type="text" name="follow_dt[]" id="follow_dt"  class="form-control" required="" placeholder="YYYY-MM-DD" value="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span> </div></div></div><div class="col-lg-3"> <div class="form-group"> <input type="file" name="letter_pic[]" id="letter_pic" class="form-control" value="" required="" > </div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 
          
        }

          $('#datetimepicker'+y).datetimepicker({ format:'YYYY-MM-DD',  });



y++;

        
    });
   
    $(wrap).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('#append').remove(); x--;
    })
});
</script>



<script>

$(document).ready(function(){

	$("#msters").click(function(){

		var bucket = $("#bucket").val();
		var project_id = $("#project_id").val();
		var state_id = $("#state_id").val();
		var payment = $("#payment").val();
		var sub_type = $("#sub_type").val();
		var bill_no = $("#bill_no").val();
		var bill_dt = $("#bill_dt").val();
		var actual_bill_dt = $("#actual_bill_dt").val();
		var client_name = $("#client_name").val();
		var amount = $("#amount").val();
		var bank = $("#bank").val();
		var coln_ex_id = $("#coln_ex_id").val();
		var prjt_mngr_id = $("#prjt_mngr_id").val();


if (bucket == '') {

$('#bucket').css("border","1px solid #D3D3D3");



$('#bucket').css("border","2px solid #ec1313");

alert("Select Bucket");

$('#bucket').focus();

return false;

}

else if (project_id == '') {

$('#bucket').css("border","1px solid #D3D3D3");



$('#project_id').css("border","2px solid #ec1313");

alert("Select Project");

$('#project_id').focus();

return false;

}
else if (state_id == '') {

$('#bucket,#project_id').css("border","1px solid #D3D3D3");



$('#state_id').css("border","2px solid #ec1313");

alert("Select State");

$('#state_id').focus();

return false;

}
else if (payment == '') {

$('#bucket,#project_id,#state_id').css("border","1px solid #D3D3D3");



$('#payment').css("border","2px solid #ec1313");

alert("Select Hold / Payment / Security / Statutory");

$('#payment').focus();

return false;

}
else if (sub_type == '') {

$('#bucket,#project_id,#state_id,#payment').css("border","1px solid #D3D3D3");



$('#sub_type').css("border","2px solid #ec1313");

alert("Enter Sub Type");

$('#sub_type').focus();

return false;

}
else if (bill_no == '') {

$('#bucket,#project_id,#state_id,#payment,#sub_type').css("border","1px solid #D3D3D3");



$('#bill_no').css("border","2px solid #ec1313");

alert("Enter Bill No/ Instrument No / Ref No");

$('#bill_no').focus();

return false;

}

else if (bill_dt == '') {

$('#bucket,#project_id,#state_id,#payment,#sub_type,#bill_no').css("border","1px solid #D3D3D3");



$('#bill_dt').css("border","2px solid #ec1313");

alert("Enter Bill Dt / Instrument Dt / Ref Dt");

$('#bill_dt').focus();

return false;

}
else if (actual_bill_dt == '') {

$('#bucket,#project_id,#state_id,#payment,#sub_type,#bill_no,#bill_dt').css("border","1px solid #D3D3D3");



$('#actual_bill_dt').css("border","2px solid #ec1313");

alert("Enter Actual (Bill Dt / Instrument Dt / Ref Dt)");

$('#actual_bill_dt').focus();

return false;

}

else if (client_name == '') {

$('#bucket,#project_id,#state_id,#payment,#sub_type,#bill_no,#bill_dt,#actual_bill_dt').css("border","1px solid #D3D3D3");



$('#client_name').css("border","2px solid #ec1313");

alert("Enter Issued To /Client Name");

$('#client_name').focus();

return false;

}
else if (amount == '') {

$('#bucket,#project_id,#state_id,#payment,#sub_type,#bill_no,#bill_dt,#actual_bill_dt,#client_name').css("border","1px solid #D3D3D3");



$('#amount').css("border","2px solid #ec1313");

alert("Enter Amount");

$('#amount').focus();

return false;

}
else if (bank == '') {

$('#bucket,#project_id,#state_id,#payment,#sub_type,#bill_no,#bill_dt,#actual_bill_dt,#client_name,#amount').css("border","1px solid #D3D3D3");



$('#bank').css("border","2px solid #ec1313");

alert("Enter Bank Name");

$('#bank').focus();

return false;

}
else if (coln_ex_id == '') {

$('#bucket,#project_id,#state_id,#payment,#sub_type,#bill_no,#bill_dt,#actual_bill_dt,#client_name,#amount,#bank').css("border","1px solid #D3D3D3");



$('#coln_ex_id').css("border","2px solid #ec1313");

alert("Select Collection Executive");

$('#coln_ex_id').focus();

return false;

}
else if (prjt_mngr_id == '') {

$('#bucket,#project_id,#state_id,#payment,#sub_type,#bill_no,#bill_dt,#actual_bill_dt,#client_name,#amount,#bank,#coln_ex_id').css("border","1px solid #D3D3D3");



$('#prjt_mngr_id').css("border","2px solid #ec1313");

alert("Select Project Manager");

$('#prjt_mngr_id').focus();

return false;

}

else {

	return true;
}


	})
})


</script> 









    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Collection :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="mngcollctn.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>					
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				<fieldset>
                    <legend><h5><b>Basic:</b></h5></legend>	 
				<div class="col-lg-12">
                    <div class="col-lg-6">				
				    <div class="form-group">
                      <label for="bucket">Bucket</label>
					   <select class="form-control" name="bucket" id="bucket"> 

					   	<?php 
					   	if(isset($_GET['id'])){

					   		echo '<option value="'.$result->bucket.'">'.$result->bucket.'</option>';
					   	}

					   	?>

					   	<option value="">--Select--</option>
					   	<option value="BG">BG</option>
					   	<option value="CMC">CMC</option>
					   	<option value="CURRENT">CURRENT</option>
					   	<option value="OLD">OLD</option>
					   	<option value="STATUTORY">STATUTORY</option>
                        </select>
                    </div>
					</div>
					<div class="col-lg-3">				
				    <div class="form-group">
                      <label for="project_id">Project</label>
					   <select class="form-control" name="project_id" id="project_id"> 

					   	<?php 
					   	if(isset($_GET['id'])){

					   		echo '<option value="'.$result->project_id.'">'.$result->pname.'</option>';
					   	}

					   	?>

					   	<option value="">--Select--</option>

					   	<?php 
					   	$fet = mysqli_query($con, "SELECT * FROM coll_project where status='1'");

					   	while($ftqry = mysqli_fetch_object($fet)){

					   		echo '<option value="'.$ftqry->id.'">'.$ftqry->pname. '</option>';
					   	}


					   	?>
					   	
                        </select>
                    </div>
					</div>
          <div class="col-lg-3">        
            <div class="form-group">
                      <label for="sub_prjct_id">Sub Project</label>
             <select class="form-control" name="sub_prjct_id" id="sub_prjct_id"> 

       <?php 
              if(isset($_GET['id'])){

                echo '<option value="'.$result->sub_prjct_id.'">'.$result->spname.'</option>';
              }

              ?>

              <option value="">--Select--</option>

             
              
                        </select>
                    </div>
          </div>
					
				</div>
				<div class="col-lg-12">
      
					<div class="col-lg-6">				
				    <div class="form-group">
                      <label for="state_id">State</label>
					   <select class="form-control" name="state_id" id="state_id"> 

					   	<?php 
					   	if(isset($_GET['id'])){

					   		echo '<option value="'.$result->state_id.'">'.$result->sname.'</option>';
					   	}

					   	?>

					   	<option value="">--Select--</option>

					   	<?php 
					   	$stat = mysqli_query($con, "SELECT * FROM crmwtp_state where status='1'");

					   	while($statqry = mysqli_fetch_object($stat)){

					   		echo '<option value="'.$statqry->id.'">'.$statqry->sname. '</option>';
					   	}


					   	?>
					   	
                        </select>
                    </div>
					</div>
					<div class="col-lg-6">				
				    <div class="form-group">
                      <label for="payment">Hold / Payment / Security / Statutory</label>
					   <select class="form-control" name="payment" id="payment"> 

					   	<?php 
					   	if(isset($_GET['id'])){

					   		echo '<option value="'.$result->payment.'">'.$result->payment.'</option>';
					   	}

					   	?>

					   	<option value="">--Select--</option>
					   	<!-- <option value="1-4TH">1-4TH</option>
					   	<option value="5-8TH">5-8TH</option>
					   	<option value="9-12TH">9-12TH</option> -->
					   	<option value="HOLD">HOLD</option>
					   	<option value="PAYMENT">PAYMENT</option>
					   	<option value="SECURITY">SECURITY</option>
					   	<option value="STATUTORY">STATUTORY</option>

                        </select>
                    </div>
					</div>
					
				</div>


				<div class="col-lg-12">
				   <div class="col-lg-6">				
				    <div class="form-group">

				    	<label for="sub_type">Sub Type</label>

				    	<input type="text" name="sub_type" id="sub_type" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->sub_type; } ?>" placeholder="Sub Type" autocomplete="off">

				    </div>
				   </div>
				   <div class="col-lg-6">				
				    <div class="form-group">

				    	<label for="bill_no">Bill No/ Instrument No / Ref No </label>

				    	<input type="text" name="bill_no" id="bill_no" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->bill_no; } ?>" placeholder="Bill No/ Instrument No / Ref No" autocomplete="off">

				    </div>
				   </div>
					
				</div>
				<div class="col-lg-12">
				   <div class="col-lg-6">				
				    <div class="form-group">
				    	<label for="bill_dt">Bill Dt / Instrument Dt / Ref Dt</label>

				    	<div class='input-group date' id='datetimepicker1'>

                                    <input type="text" name="bill_dt" id="bill_dt" class="form-control" placeholder="YYYY-MM-DD"  value= "<?php if(isset($_GET['id'])){ echo $result->bill_dt; } ?>" autocomplete="off" onblur="return complt1();">

                                <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>

                                </span>

                          </div>
				    </div>
				   </div>
				   <div class="col-lg-6">				
				    <div class="form-group">
				    	<label for="actual_bill_dt">Actual (Bill Dt / Instrument Dt / Ref Dt)</label>

				    	<div class='input-group date' id='datetimepicker2'>

                                    <input type="text" name="actual_bill_dt" id="actual_bill_dt" class="form-control" placeholder="YYYY-MM-DD"  value= "<?php if(isset($_GET['id'])){ echo $result->actual_bill_dt; } ?>" autocomplete="off" onblur="return complt2();">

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


				    	<label for="client_name">Issued To /Client Name</label>

				    	<input type="text" name="client_name" id="client_name" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->client_name; } ?>" placeholder="Issued To /Client Name" autocomplete="off">

				    </div>
				   </div>
				   <div class="col-lg-6">				
				    <div class="form-group">


				    	<label for="unit">Unit</label>

				    	<input type="text" name="unit" id="unit" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->unit; } ?>" placeholder="Unit" autocomplete="off">

				    </div>
				   </div>
				  </div>
				  <div class="col-lg-12">
				   <div class="col-lg-6">				
				    <div class="form-group">


				    	<label for="amount">Amount</label>

				    	<input type="text" name="amount" id="amount" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->amount; } ?>" placeholder="Amount" autocomplete="off" >

				    </div>
				   </div>
				   <div class="col-lg-6">				
				    <div class="form-group">


				    	<label for="bank">Bank Name</label>

				    	<input type="text" name="bank" id="bank" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->bank; } ?>" placeholder="Bank" autocomplete="off">

				    </div>
				   </div>
				  </div> 
				  <div class="col-lg-12">
				   <div class="col-lg-6">				
				    <div class="form-group">
				    	<label for="payment_dt">Payment Date</label>

				    	<div class='input-group date' id='datetimepicker3'>

                                    <input type="text" name="payment_dt" id="payment_dt" value="<?php if(isset($_GET['id'])){ echo $result->payment_dt; } ?>" class="form-control" placeholder="YYYY-MM-DD"   autocomplete="off" onblur="return complt();" >

                                <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>

                                </span>

                          </div>

				    </div>
				   </div>
				   <div class="col-lg-6">				
				    <div class="form-group">


				    	<label for="amnt_in_bank">Amount Credited In Bank</label>

				    	<input type="text" name="amnt_in_bank" id="amnt_in_bank" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->amnt_in_bank; } ?>" placeholder="Amount Credited In Bank" autocomplete="off" onkeyup="return allinone();" >

				    </div>
				   </div>
				    
				   </div> 
      <div class="col-lg-12">  
           <div class="col-lg-6">       
            <div class="form-group">


              <label for="rmrks">Remarks</label>

              <textarea name="rmrks" id="rmrks" class="form-control"  placeholder="Remarks" autocomplete="off" ><?php if(isset($_GET['id'])){ echo $result->rmrks; } ?></textarea>

            </div>
           </div>
      </div> 	
				</fieldset>
				<fieldset>
                    <legend><h5><b>Deduction:</b></h5></legend>	

                    <div class="col-lg-12">
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="it_tds_percent">IT TDS Percentage</label>

				    	<input type="text" name="it_tds_percent" id="it_tds_percent" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->it_tds_percent; } ?>" placeholder="IT TDS Percentage" autocomplete="off" >


						    </div>
						</div>
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="it_tds_amount">IT TDS Amount</label>

				    	<input type="text" name="it_tds_amount" id="it_tds_amount" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->it_tds_amount; } ?>" placeholder="IT TDS Amount" autocomplete="off" onkeyup="return allinone();" >


						    </div>
						</div>
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="gst_percent">GST Percentage</label>

				    	<input type="text" name="gst_percent" id="gst_percent" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->gst_percent; } ?>" placeholder="GST Percentage" autocomplete="off" >


						    </div>
						</div>
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="gst_amount">GST Amount</label>

				    	<input type="text" name="gst_amount" id="gst_amount" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->gst_amount; } ?>" placeholder="GST Amount" autocomplete="off" onkeyup="return allinone();" >


						    </div>
						</div>
			      </div>
			      <div class="col-lg-12">
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="lc_percent">LC Percentage</label>

				    	<input type="text" name="lc_percent" id="lc_percent" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->lc_percent; } ?>" placeholder="LC Percentage" autocomplete="off" >


						    </div>
						</div>
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="lc_amount">LC Amount</label>

				    	<input type="text" name="lc_amount" id="lc_amount" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->lc_amount; } ?>" placeholder="LC Amount" autocomplete="off" onkeyup="return allinone();" >


						    </div>
						</div>
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="eot_percent">EOT Percentage</label>

				    	<input type="text" name="eot_percent" id="eot_percent" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->eot_percent; } ?>" placeholder="EOT Percentage" autocomplete="off"  >


						    </div>
						</div>
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="eot_amount">EOT Amount</label>

				    	<input type="text" name="eot_amount" id="eot_amount" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->eot_amount; } ?>" placeholder="EOT Amount" autocomplete="off" onkeyup="return allinone();" >


						    </div>
						</div>
			      </div>
			      <div class="col-lg-12">
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="royality_percent">Royality Percentage</label>

				    	<input type="text" name="royality_percent" id="royality_percent" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->royality_percent; } ?>" placeholder="Royality Percentage" autocomplete="off" >


						    </div>
						</div>
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="royality_amount">Royality Amount</label>

				    	<input type="text" name="royality_amount" id="royality_amount" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->royality_amount; } ?>" placeholder="Royality Amount" autocomplete="off" onkeyup="return allinone();">


						    </div>
						</div>
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="penalty_percent">Penalty Percentage</label>

				    	<input type="text" name="penalty_percent" id="penalty_percent" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->penalty_percent; } ?>" placeholder="Penalty Percentage" autocomplete="off" >


						    </div>
						</div>
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="penalty_amount">Penalty Amount</label>

				    	<input type="text" name="penalty_amount" id="penalty_amount" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->penalty_amount; } ?>" placeholder="Penalty Amount" autocomplete="off" onkeyup="return allinone();">


						    </div>
						</div>
			      </div>
			      <div class="col-lg-12">
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="sd_percent">SD Percentage</label>

				    	<input type="text" name="sd_percent" id="sd_percent" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->sd_percent; } ?>" placeholder="SD Percentage" autocomplete="off" >


						    </div>
						</div>
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="sd_amount">SD Amount</label>

				    	<input type="text" name="sd_amount" id="sd_amount" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->sd_amount; } ?>" placeholder="SD Amount" autocomplete="off" onkeyup="return allinone();">


						    </div>
						</div>
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="add_sd_percent">ADD SD Percentage</label>

				    	<input type="text" name="add_sd_percent" id="add_sd_percent" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->add_sd_percent; } ?>" placeholder="ADD SD  Percentage" autocomplete="off" >


						    </div>
						</div>
						<div class="col-lg-3">				
						    <div class="form-group">
						    	<label for="add_sd_amount">ADD SD  Amount</label>

				    	<input type="text" name="add_sd_amount" id="add_sd_amount" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->add_sd_amount; } ?>" placeholder="ADD SD  Amount" autocomplete="off" onkeyup="return allinone();">


						    </div>
						</div>
			      </div>
			       <div class="col-lg-12">
						<div class="col-lg-6">				
						    <div class="form-group">
						    	<label for="oth_dedctn">Other Deduction</label>

				    	    <input type="text" name="oth_dedctn" id="oth_dedctn" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->oth_dedctn; } ?>" placeholder="Other Deduction" autocomplete="off" onkeyup="return allinone();">
				            </div>
				       </div>
				   </div> 	


                </fieldset>  
                <fieldset>
                    <legend><h5><b></b></h5></legend>	
                    <div class="col-lg-12">
						<div class="col-lg-6">				
						    <div class="form-group">
						    	<label for="total_amnt">Total Amount</label>
						    	<input type="text" name="total_amnt" id="total_amnt" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->total_amnt; } ?>" placeholder="Total Amount" autocomplete="off" readonly="" >

						    </div>
						</div>
						<div class="col-lg-6">				
						    <div class="form-group">
						    	<label for="diffrnc">Difference</label>
						    	<input type="text" name="diffrnc" id="diffrnc" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->diffrnc; } ?>" placeholder="Difference" autocomplete="off" readonly="" >

						    </div>
						</div>
					</div>
					<div class="col-lg-12">
						<div class="col-lg-6">				
						    <div class="form-group">
						    	<label for="agng_ins_dt">Ageing As Per Ins Date</label>
						    	<input type="text" name="agng_ins_dt" id="agng_ins_dt" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->agng_ins_dt; } ?>" placeholder="Ageing As Per Ins Date" autocomplete="off" readonly="">
               

						    </div>
						</div>
						<div class="col-lg-6">				
						    <div class="form-group">
						    	<label for="agng_actual">Ageing As Per Actual</label>
						    	<input type="text" name="agng_actual" id="agng_actual" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->agng_actual; } ?>" placeholder="Ageing As Per Actual" autocomplete="off" readonly="">

						    </div>
						</div>
					</div>	
					<div class="col-lg-12">
						<div class="col-lg-6">				
						    <div class="form-group">
						    	<label for="diff_actl_vs_prnt">Diff Actual Vs Print</label>
						    	<input type="text" name="diff_actl_vs_prnt" id="diff_actl_vs_prnt" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->diff_actl_vs_prnt; } ?>" placeholder="Diff Actual Vs Print" autocomplete="off" readonly="">

						    </div>
						</div>
						<div class="col-lg-6">				
						    <div class="form-group">
						    	<label for="coln_ex_id">Collection Executive</label>
						    	<select name="coln_ex_id" id="coln_ex_id" class="form-control">

						    		<?php 
					   	if(isset($_GET['id'])){

					   		echo '<option value="'.$result->coln_ex_id.'">'.$result->fullname.'</option>';
					   	}

					   	?>

						    		<option value= "" >--Select--</option>
						    		<?php 

						    		$colln=mysqli_query($con, "SELECT * from mstr_emp WHERE status='1'"); 

						    		while($ftcoln = mysqli_fetch_object($colln)){

						    			echo '<option value="'.$ftcoln->id.'">'.$ftcoln->fullname.'</option>';
						    		}

                                    ?>

						    	</select>

						    </div>
						</div>
					</div>
					<div class="col-lg-12">
						
						<div class="col-lg-6">				
						    <div class="form-group">
						    	<label for="prjt_mngr_id">Project Manager</label>
						    	<select name="prjt_mngr_id" id="prjt_mngr_id" class="form-control">

						    		<?php 

						    		$prj_mn=mysqli_query($con, "SELECT * from mstr_emp WHERE status='1' AND id=".$result->prjt_mngr_id); 

						    		while($ftmngr = mysqli_fetch_object($prj_mn)){

						    			echo '<option value="'.$result->prjt_mngr_id.'">'.$ftmngr->fullname.'</option>';
						    		}

                                    ?>

						    		<option value="">--Select--</option>
						    		<?php 

						    		$prjct=mysqli_query($con, "SELECT * from mstr_emp WHERE status='1'"); 

						    		while($ftprjct = mysqli_fetch_object($prjct)){

						    			echo '<option value="'.$ftprjct->id.'">'.$ftprjct->fullname.'</option>';
						    		}



						    		?>

						    	</select>

						    </div>
						</div>
						<div class="col-lg-6">				
						    <div class="form-group">
						    	<label for="dely_resn">Reason For Delay</label>
						    	<textarea name="dely_resn" id="dely_resn" class="form-control"  placeholder="Reason For Delay" autocomplete="off"><?php if(isset($_GET['id'])){ echo $result->dely_resn;} ?></textarea>

						    </div>
						</div>
					</div>  
					<div class="col-lg-12">
						
						<div class="col-lg-6">				
						    <div class="form-group">
						    	<label for="prsn_rsnbl">Person Responsible For Late </label>
						    	

						    		<input type="text" name="prsn_rsnbl" id="prsn_rsnbl" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->prsn_rsnbl;} ?>" placeholder="Person Responsible For Late" autocomplete="off">

						    	

						    </div>
						</div>
						</div>  	

                </fieldset> 
                <fieldset>
                    <legend><h5><b>Bill Follow Up Reminder:</b></h5></legend>
<div class="input_fields_wrap">                     
                    <div class="col-lg-12">
                    	<div class="col-lg-3">
                    		<div class="form-group">
                    			<label for="lettr_no">Letter No.</label>
                    			 <?php if (!isset($_GET['id'])) {?>
						    	<input type="text" name="lettr_no[]" id="lettr_no" class="form-control" value="" placeholder="Letter No." autocomplete="off">
						    <?php } ?>
                    		</div>	
                    	</div>
                    	<div class="col-lg-3"> 
                    		<div class="form-group">
                    			<label for="follow_dt">Date</label>
                    			 <?php if (!isset($_GET['id'])) {?>
                    			<div class='input-group date' id='datetimepicker4'>

                                    <input type="text" name="follow_dt[]" id="follow_dt" value="" class="form-control" placeholder="YYYY-MM-DD"  value= "" autocomplete="off">

		                                <span class="input-group-addon">

		                                    <span class="glyphicon glyphicon-calendar"></span>

		                                </span>
		                         </div>
		                     <?php } ?>
                           </div>
                         </div>
                         <div class="col-lg-3">
                                 <div class="form-group">
                                        <label for="letter_pic">File</label>
                                         <?php if (!isset($_GET['id'])) {?>
                                       
                                        <input type="file" name="letter_pic[]" id="letter_pic" class="form-control"   autocomplete="off">
                                              <?php } ?>
                             </div>
                            </div>
                            <div class="col-lg-3">
                                     <div class="form-group">
                                    <button class="btn btn-primary btn-xs add_field_button">+</button>
                                     </div>
                                    </div>
                    </div>
                    <?php 

            if (isset($_GET['id'])) {

                                $ftotqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM coll_colctn_follwup x, coll_colctn_info y WHERE y.id=$id AND y.unique_id = x.unique_id");

                                $coun = mysqli_num_rows($ftotqry);



                                if($coun > 0) {

                     $k = 1;      

                           while($reoth=mysqli_fetch_object($ftotqry)) { 

                            ?>



                        <div id="append" class="col-lg-12">
<input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">
                           <div class="col-lg-3">
                                <div class="form-group">
                                    <input type="text" name="lettr_no[]" id="lettr_no" class="form-control" value="<?php echo $reoth->lettr_no; ?>" placeholder="Letter No." autocomplete="off"> 
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <div class="input-group date" id="datetimepicker5">
                                        <input type="text" name="follow_dt[]" id="follow_dt" class="form-control"  placeholder="YYYY-MM-DD" value="<?php echo $reoth->follow_dt; ?>" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <input type="file" name="letter_pic[]" id="letter_pic" class="form-control" value="" > 


                                     <?php

                                        if(isset($_GET['id'])){



                                        if($reoth->letter_pic!='')

                                                { 

                                                ?>

                                                <?php echo $reoth->letter_pic; ?>

                                             

                                                <input type="hidden" name="letter_pic_u[]" value="<?php echo $reoth->letter_pic; ?>" class= "form-control">

                                        <?php    }  else { ?>



                                                 <input type="hidden" name="letter_pic_u[]" value="" class= "form-control">

                                            <?php }} ?>
                                </div>
                            </div>

                            

                            <?php if($k> 1) {?>

                            <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>

                        <?php }?>

                        </div>

                        <?php $k++; }} else{ ?>



                            <div id="append" class="col-lg-12">



<input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">

                            <div class="col-lg-3">
                            <div class="form-group">
                                <input type="text" name="lettr_no[]" id="lettr_no" class="form-control"  placeholder="Letter No." autocomplete="off"> 
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <div class="input-group date" id="datetimepicker6">
                                    <input type="text" name="follow_dt[]" id="follow_dt" class="form-control"  placeholder="YYYY-MM-DD" value="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <input type="file" name="letter_pic[]" id="letter_pic" class="form-control" value="" > </div>
                        </div>

                            

                        </div>



                        <?php }} ?>
</div>                    
                </fieldset>    

                           <div class="col-lg-12">

                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upmsters"; } else { echo "msters" ;} ?>" id="msters"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>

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

<script>


 $("#amount").keyup(function(){



 	  $("#it_tds_percent").val('');
      $("#it_tds_amount").val('');
      $("#gst_percent").val('');
      $("#gst_amount").val('');
      $("#lc_percent").val('');
      $("#lc_amount").val('');
      $("#eot_percent").val('');
      $("#eot_amount").val('');
      $("#royality_percent").val('');
      $("#royality_amount").val('');
      $("#penalty_percent").val('');
      $("#penalty_amount").val('');
      $("#sd_percent").val('');
      $("#sd_amount").val('');
      $("#add_sd_percent").val('');
      $("#add_sd_amount").val('');
       




    });



</script> 


  

<script>

function tym()

{


var billdt = document.getElementById('bill_dt').value;

var pmntdt = document.getElementById('payment_dt').value;




let bill = moment(billdt, 'YYYY-MM-DD');

let pmnt = moment(pmntdt, 'YYYY-MM-DD');

let duration = moment.duration(pmnt.diff(bill));

let diff = duration.format("d [days]");

document.getElementById('agng_ins_dt').value = diff;



}


function dt(){

var billdte = document.getElementById('actual_bill_dt').value;

var pmntdte = document.getElementById('payment_dt').value;




let bille = moment(billdte, 'YYYY-MM-DD');

let pmnte = moment(pmntdte, 'YYYY-MM-DD');

let dura = moment.duration(pmnte.diff(bille));

let diffs = dura.format("d [days]");

document.getElementById('agng_actual').value = diffs;

}



function diff_ac_prnt(){

var acbilldate = document.getElementById('actual_bill_dt').value;

var billdate = document.getElementById('bill_dt').value;




let billde = moment(billdate, 'YYYY-MM-DD');

let pmntde = moment(acbilldate, 'YYYY-MM-DD');

let durda = moment.duration(pmntde.diff(billde));

let diffds = durda.format("d [days]");

document.getElementById('diff_actl_vs_prnt').value = diffds;

}


function complt(){

    tym();

    dt();

}

function complt1(){

    tym();

    diff_ac_prnt();

}
function complt2(){

    dt();

    diff_ac_prnt();

}

function compltnw(){

    newcal();

    diff_ac_prnt();

}
function compltnw1(){

    newcal1();

    diff_ac_prnt();

}



</script>

<script type="text/javascript">
	
function sum(){


	var bank = document.getElementById('amnt_in_bank').value;
	var it = document.getElementById('it_tds_amount').value;
	var gst = document.getElementById('gst_amount').value;
	var lc = document.getElementById('lc_amount').value;
	var eot = document.getElementById('eot_amount').value;
	var royal =  document.getElementById('royality_amount').value;
	var penal = document.getElementById('penalty_amount').value;
	var sd = document.getElementById('sd_amount').value;
	var addsd = document.getElementById('add_sd_amount').value;
	var oth = document.getElementById('oth_dedctn').value;

	var stotal = (+bank + +it + +gst + +lc + +eot + +royal + +penal + +sd + +addsd + +oth).toFixed(2);

  document.getElementById('total_amnt').value = stotal;





}

function differ(){
	var stamnt = document.getElementById('amount').value;
	var total = document.getElementById('total_amnt').value;

	var sdiff = (stamnt-total).toFixed(2);


    document.getElementById('diffrnc').value = sdiff;



}


function allinone(){ //
sum();
differ()
}
</script>  

 <script>
  
$("#project_id").change(function() { 
        var prjct = $("#project_id").val();
        if(prjct != "") {
          $.ajax({
            url:"check_sp.php",
            data:{p_id:prjct},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sub_prjct_id").html(resp);
            }
          });
        } 
    });


 </script>  


        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
