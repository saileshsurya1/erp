<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['tsksbmt'])) // Add query
{
$name = $_POST['fname'];
$email = $_POST['email'];
$c_no = $_POST['c_no'];
$ac_no = $_POST['ac_no'];
$position = $_POST['position'];
$level_select = $_POST['level_select']; 
$state = $_POST['state'];
$dist = $_POST['dist'];
$block = $_POST['block'];
$gp = $_POST['gp'];
$vill = $_POST['vill'];
$habitat = $_POST['habitat'];
$created_on = date('Y-m-d H:i:s');
$status = 2;
$data = mysqli_query($con,"SELECT COUNT(id) AS number FROM main_add_official_contacts WHERE name = '$name' AND email = '$email'
AND contact = '$c_no' AND alt_contact = '$ac_no' AND position_id = '$position' AND level = '$level_select' AND state_id = '$state'
AND dist_id = '$dist' AND block_id = '$block' AND gp_id = '$gp' AND vill_id = '$vill' AND habitat = '$habitat'");
        while($row=mysqli_fetch_array($data)){
            $number = $row['number'];
           
        }
if($number != 0){
  $msg1="Contact Already Exist."; 
}else{
$query="INSERT INTO `main_add_official_contacts` (`name`,`email`, `contact`,`alt_contact`, `position_id`, `level`, `state_id`, `dist_id`, `block_id`, `gp_id`, `vill_id`, `habitat`, `created_on`,`status`) VALUES 
('$name','$email', '$c_no','$ac_no', '$position', '$level_select', '$state', '$dist', '$block', '$gp', '$vill', '$habitat', '$created_on','$status')";

$sql = mysqli_query($con , $query);
$last_id= mysqli_insert_id($con);

$query2="INSERT INTO `main_add_official_contacts_history` (`name`, `email`, `contact`,`alt_contact`,`assine_date`,`contact_h_id`,`status`) 
			VALUES ('$name', '$email', '$c_no','$ac_no','$created_on',$last_id,2)";
  $sql2 = mysqli_query($con , $query2);
if($sql) {
  $msg="Position Name Added Successfully."; 
  header( 'Location: ac_view.php?msg ='.$msg );
  }
}




}
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Official Contact :"; } else { echo "ADD Official Contact :" ;} ?> : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
		
<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->

<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />		
<!-- // Used For Auto Typing Search-->		
		
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<?php 
	$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
	$efq=mysqli_query($con,$eq); 
?>


 <script>
// Form Validation
$(document).ready(function(){
	
$("#tsksbmt").click(function(){
  var fname = $("#fname").val();	
var email = $("#email").val();
var c_no = $("#c_no").val();
var ac_no = $("#ac_no").val();
var position = $("#position").val();
var level_select = $("#level_select").val();
var state = $("#state").val();
var dist = $("#dist").val();
var gp = $("#gp").val();
var block = $("#block_ms").val();
var habitat = $("#habitat").val();
var vill = $("#vill").val();

// Checking for Blank Fields.

if( habitat == '' && level_select == "Habitat"){

$('#habitat').css("border","1px solid #D3D3D3");



$('#habitat').css("border","2px solid #ec1313");

alert("Select habitat");

$('#habitat').focus();

return false;
}
else if( vill == '' && level_select == "Village"){

$('#vill').css("border","1px solid #D3D3D3");



$('#vill').css("border","2px solid #ec1313");

alert("Select Village");

$('#vill').focus();

return false;
}
else if( block == '' && level_select == "Block"){

$('#block_ms').css("border","1px solid #D3D3D3");



$('#block_ms').css("border","2px solid #ec1313");

alert("Select Block");

$('#block_ms').focus();

return false;
}
else if( gp == '' && level_select == "Gram panchayat"){

$('#gp').css("border","1px solid #D3D3D3");



$('#gp').css("border","2px solid #ec1313");

alert("Select gp");

$('#gp').focus();

return false;
}
else if( fname ==''){

$('#fname').css("border","1px solid #D3D3D3");



$('#fname').css("border","2px solid #ec1313");

alert("Select name");

$('#name').focus();

return false;

}
else if( c_no ==''){
$('#c_no').css("border","1px solid #D3D3D3");

$('#c_no').css("border","2px solid #ec1313");
alert("Enter Contact Number");
$('#c_no').focus();
return false;
}
else if(isNaN(c_no)){
$('#c_no').css("border","1px solid #D3D3D3");

$('#c_no').css("border","2px solid #ec1313");
alert("Enter Right Contact Number");
$('#c_no').focus();
return false;
}
else if(c_no.length != 10){
$('#c_no').css("border","1px solid #D3D3D3");

$('#c_no').css("border","2px solid #ec1313");
alert("Enter Valid Contact Number");
$('#c_no').focus();
return false;
}
// else if(ac_no.length != 10){
// $('#ac_no').css("border","1px solid #D3D3D3");

// $('#ac_no').css("border","2px solid #ec1313");
// alert("Enter Valid Alt Contact Number");
// $('#ac_no').focus();
// return false;
// }
else if(ac_no != ''){
  if( ac_no.length != 10){
$('#ac_no').css("border","1px solid #D3D3D3");

$('#ac_no').css("border","2px solid #ec1313");
alert("Enter Valid Alt Contact Number");
$('#ac_no').focus();
return false;}else{}
}
else if( state ==''){

$('#state').css("border","1px solid #D3D3D3");



$('#state').css("border","2px solid #ec1313");

alert("Select State");

$('#state').focus();

return false;

}
else if( position ==''){

$('#position').css("border","1px solid #D3D3D3");



$('#position').css("border","2px solid #ec1313");

alert("Select Position");

$('#position').focus();

return false;

}
else if( level_select ==''){

$('#level_select').css("border","1px solid #D3D3D3");



$('#level_select').css("border","2px solid #ec1313");

alert("Select Lavel");

$('#level_select').focus();

return false;

}
else if( email ==''){
$('#email').css("border","2px solid #ec1313");
alert("Select Email ID");
$('#email').focus();
return false;
}
else if(!email.match(/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/)){
$('#email').css("border","1px solid #D3D3D3");

$('#email').css("border","2px solid #ec1313");
alert("Enter Valid Email ID");
$('#email').focus();
return false;
}
else if( state == ''){
$('#state').css("border","1px solid #D3D3D3");

$('#state').css("border","2px solid #ec1313");
alert("Select State.");
$('#state').focus();
return false;
}

// else if( ac_no ==''){
// $('#ac_no').css("border","1px solid #D3D3D3");

// $('#ac_no').css("border","2px solid #ec1313");
// alert("Enter Alternative Contact Number");
// $('#ac_no').focus();
// return false;
// }

else if( ac_no == c_no){
$('#ac_no,#c_no').css("border","1px solid #D3D3D3");

$('#ac_no').css("border","2px solid #ec1313");
alert("Alternative Contact Number And Contact Number Are Same");
$('#ac_no').focus();
return false;
}
// else if(isNaN(ac_no)){
// $('#c_no').css("border","1px solid #D3D3D3");

// $('#c_no').css("border","2px solid #ec1313");
// alert("Enter Right Alternative Contact Number");
// $('#c_no').focus();
// return false;
// }
else if(ac_no !=''){
  if(isNaN(ac_no)){
    $('#c_no').css("border","1px solid #D3D3D3");
$('#c_no').css("border","2px solid #ec1313");
alert("Enter Right Alternative Contact Number");
$('#c_no').focus();
return false;
  }else{

  }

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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Official Contact :"; } else { echo "ADD Official Contact :" ;} ?></h4>
						<!-- <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while assigning the Task.</span> -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="ac_view.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				</span>	
				 						
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
        <?php if(isset($msg1)) { echo "<i style=color:red;>".$msg1."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
			
				<fieldset>
                   
				
				<div class="col-lg-12">
        <div class="col-lg-6">
                    <div class="form-group">
                      <label for="sdate">Name</label>
                      <input type="text" name="fname" oninput="this.value = this.value.toUpperCase()" id="fname" placeholder="Name" value="" class="form-control" autocomplete="off">
                    </div>
				  </div>
				  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="sdate">Email ID</label>
                      <input type="email" name="email" id="email" placeholder="Email ID" value="" class="form-control" autocomplete="off">
                    </div>
				  </div>

				
				</div>
				<div class="col-lg-12">
        <div class="col-lg-6">
					<div class="form-group">
                      <label for="cdate">Contact Number</label>
                      <input type="text" name="c_no" id="c_no" placeholder="Contact Number" value="" class="form-control" autocomplete="off">
                    </div>
				  </div>
				  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="sdate">Alternative Contact Number</label>
                      <input type="text" name="ac_no" id="ac_no" placeholder="Alternative Contact Number" value="" class="form-control" autocomplete="off">
                    </div>
				  </div>

			
				</div>

              
				<div class="col-lg-12">
        <div class="col-lg-6">	
					<div class="form-group">
                      <label for="position">Position Name</label>
						<select name="position" id="position" class="form-control">
            <option value = "">Select Position</option>
                        <?php
												$sq = "SELECT * FROM `main_position_master` WHERE `status`='1'"; 
												$sfq=mysqli_query($con,$sq); 

												while ($sgq = mysqli_fetch_object($sfq))
														{ 
													echo '<option value="'. $sgq->id . '">' . $sgq->position_name .'</option>';
														}
											?>

						</select>
                    </div>
					</div>
                <div class="col-lg-6">	
					<div class="form-group">
                    <label for="level_select">Select Level</label>
						<select name="level_select" id="level_select" class="form-control" onchange="levelSelect(this.value)" />
                                <option value="">Select Level</option>
                                <option value="State">State</option>
								<option value="District">District</option>
								<option value="Block">Block</option>
                                <option value="Gram panchayat">Gram panchayat/Municipality</option>
                                <option value="Village">Village/Ward</option>
                                <option value="Habitat">Habitat/Lane/Street</option>
						</select>
                    </div>
					</div>
               
					
				</div>

                <div class="col-lg-12">
                <div class="col-lg-6">	
					
					<div class="form-group" id="state_block" style="display: none;">
                      <label for="state">State</label>
						<select name="state" id="state" class="form-control">
            <option value="">Select State</option>
											<?php
												$sq = "SELECT * FROM `prj_state` WHERE `status`='1'"; 
												$sfq=mysqli_query($con,$sq); 

												while ($sgq = mysqli_fetch_object($sfq))
														{ 
													echo '<option value="'. $sgq->id . '">' . $sgq->sname .'</option>';
														}
											?>
						</select>
                    </div>
					</div>
                <div class="col-lg-6">	
					<div class="form-group" id="dist_block" style="display: none;">
                    <label for="dist">District</label>
						<select name="dist" id="dist" class="form-control">
             
						</select>
                    </div>
					</div>
				
				</div>
				
                <div class="col-lg-12">
                <div class="col-lg-6">	
					
					<div class="form-group" id="block_block" style="display: none;">
                      <label for="block_ms">Block</label>
						<select name="block" id="block_ms" class="form-control">
            <option value = "">Select Block</option> 
											
						</select>
                    </div>
					</div>
                <div class="col-lg-6">	
					<div class="form-group" id="gp_block" style="display: none;">
                    <label for="gp">Gram panchayat/Municipality</label>
						<select name="gp" id="gp" class="form-control">
            <option value = "">Select gp</option>    
						</select>
                    </div>
					</div>
					
				</div>

                <div class="col-lg-12">
                <div class="col-lg-6">	
					
					<div class="form-group" id="vill_block" style="display: none;">
                      <label for="vill">Village/Ward</label>
						<select name="vill" id="vill" class="form-control">
            <option value = "">Select Village</option>  
											
						</select>
                    </div>
					</div>

                <div class="col-lg-6">	
					<div class="form-group" id="habitat_block" style="display: none;">
                    <label for="habitat">Habitat/Lane/Street</label>
						<select name="habitat" id="habitat" class="form-control">
            <option value = "">Select Habitat</option>  
                              
						</select>
                    </div>
					</div>
					
				</div>

				</fieldset>

				<div class="col-lg-12">
				   <!-- <input type="submit" name="tsksbmt" id="tsksbmt"
				   value="ASSIGN" class="btn btn-success mr-2" style="float:right;"> -->
                   <input type="submit" name="<?php if(isset($_GET['id'])) { echo "tsksbmt_update"; } else { echo "tsksbmt" ;} ?>" id="tsksbmt"
						value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
   $(document).ready(function(){
    $("#state").change(function(){
      var level_name = document.getElementById("level_select").value;
      var state_id = this.value;
      if((level_name == 'State')){
        
}else{
      
      $.ajax({
      url: "ajax.php",
      type: "POST",
      data: {
        state_id: state_id
      },
      cache: false,
      success: function(result){   
        result += '<option selected>Select</option>'
        $("#dist").html(result);
        // $('#block_ms').html('<option value="">Select Block</option>'); 
      }
      });  
    }  
    });   
    
    $("#dist").change(function(){
      var dist_id = this.value;
      var level_name = document.getElementById("level_select").value;
      if((level_name == 'District') ){
        
      }else{
      $.ajax({
      url: "ajax.php",
      type: "POST",
      data: {
      dist_id: dist_id
      },
      cache: false,
      success: function(result){
        result += '<option selected>Select</option>'
        $("#block_ms").html(result);
        // $('#gp').html('<option value="">Select Gram panchayat</option>'); 
      }
      }); 
    }
    });

    $("#block_ms").change(function(){
      var block_id = this.value;
      var level_name = document.getElementById("level_select").value;
      if((level_name == 'Block') ){
        
      }else{
      $.ajax({
      url: "ajax.php",
      type: "POST",
      data: {
      block_id: block_id
      },
      cache: false,
      success: function(result){
        result += '<option selected>Select</option>'
        $("#gp").html(result);
        // $('#vill').html('<option value="">Select Gram panchayat</option>'); 
      }
      });  
    }  
    });

    $("#gp").change(function(){
      var gp_id = this.value;
      var level_name = document.getElementById("level_select").value;
      if((level_name == 'Gram panchayat') ){
        
      }else{
      $.ajax({
      url: "ajax.php",
      type: "POST",
      data: {
      gp_id: gp_id
      },
      cache: false,
      success: function(result){
        result += '<option selected>Select</option>'
        $("#vill").html(result);
        // $('#habitat').html('<option value="">Select Habitat</option>'); 
      }
      }); 
    }   
    });

    $("#vill").change(function(){
      var vill_id = this.value;
      var level_name = document.getElementById("level_select").value;
      if((level_name == 'Village') ){
        
      }else{
      $.ajax({
      url: "ajax.php",
      type: "POST",
      data: {
      vill_id: vill_id
      },
      cache: false,
      success: function(result){
        result += '<option selected>Select</option>'
        $("#habitat").html(result);
      }
      });  
    }  
    });

   });
</script>

        <script type="text/javascript">
function levelSelect(){
    var level_name = document.getElementById("level_select").value;
    if(level_name == 'State'){
        document.getElementById("state_block").style.display = 'block';
        document.getElementById("dist_block").style.display = 'none';
        document.getElementById("block_block").style.display = 'none';
        document.getElementById("habitat_block").style.display = 'none';
        document.getElementById("vill_block").style.display = 'none';
        document.getElementById("gp_block").style.display = 'none';
    }else if(level_name == 'District'){
        document.getElementById("state_block").style.display = 'block';
        document.getElementById("dist_block").style.display = 'block';
        document.getElementById("block_block").style.display = 'none';
        document.getElementById("habitat_block").style.display = 'none';
        document.getElementById("vill_block").style.display = 'none';
        document.getElementById("gp_block").style.display = 'none';
    }else if(level_name == 'Block'){
        document.getElementById("state_block").style.display = 'block';
        document.getElementById("dist_block").style.display = 'block';
        document.getElementById("block_block").style.display = 'block';
        document.getElementById("habitat_block").style.display = 'none';
        document.getElementById("vill_block").style.display = 'none';
        document.getElementById("gp_block").style.display = 'none';
    }else if(level_name == 'Gram panchayat'){
        document.getElementById("state_block").style.display = 'block';
        document.getElementById("dist_block").style.display = 'block';
        document.getElementById("block_block").style.display = 'block';
        document.getElementById("gp_block").style.display = 'block';
        document.getElementById("habitat_block").style.display = 'none';
        document.getElementById("vill_block").style.display = 'none';
    }else if(level_name == 'Village'){
        document.getElementById("state_block").style.display = 'block';
        document.getElementById("dist_block").style.display = 'block';
        document.getElementById("block_block").style.display = 'block';
        document.getElementById("gp_block").style.display = 'block';
        document.getElementById("vill_block").style.display = 'block';
        document.getElementById("habitat_block").style.display = 'none';
    }else if(level_name == 'Habitat'){
        document.getElementById("state_block").style.display = 'block';
        document.getElementById("dist_block").style.display = 'block';
        document.getElementById("block_block").style.display = 'block';
        document.getElementById("gp_block").style.display = 'block';
        document.getElementById("vill_block").style.display = 'block';
        document.getElementById("habitat_block").style.display = 'block';
    }
}

</script>
       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
