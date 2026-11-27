<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['createmom'])) // Add query
{
$creation_date = date('Y-m-d H:i:s');
$uid = rand(100000,999999);	
$discuss_topic = mysqli_real_escape_string($con,$_POST['discuss_topic']);
$work_assign = mysqli_real_escape_string($con,$_POST['work_assign']);
$sdate = $_POST['sdate'];
$rdate = $_POST['rdate'];

$query1= mysqli_query($con , "INSERT INTO `mom_create_mom` (`unique_id`, `discuss_topic`,`work_assign`, `rpt_submission_dt`, `review_meeting_dt`, `creation_date`, `status`, `mom_status`) VALUES ('$uid', '$discuss_topic', '$work_assign', '$sdate', '$rdate', '$creation_date', '1', '1')");

 if($query1){
	//append field insertion of participate_meb field.
	$num2 = count($_POST['participate_meb']);

        for($i = 0; $i < $num2; $i++) {

          if($_POST['participate_meb'][0]!="") {

            $participate_meb =   $_POST['participate_meb'][$i];

            $query2 = "INSERT INTO `mom_participate_member` (`unique_id`, `participate_member`, `status`) VALUES ('$uid', '$participate_meb', '1')";

            $sql2 = mysqli_query($con, $query2);
          }
        }
		//append field insertion of assign_reviewer field.
		$num3 = count($_POST['assign_reviewer']);

        for($j = 0; $j < $num3; $j++) {

          if($_POST['assign_reviewer'][0]!="") {

            $assign_reviewer = $_POST['assign_reviewer'][$j];

            $query3 = "INSERT INTO `mom_assign_reviewer` (`unique_id`, `assign_reviewer`, `status`) VALUES ('$uid', '$assign_reviewer', '1')";

            $sql3 = mysqli_query($con, $query3);
          }
        }
		//append field insertion of action_point_discussed field.
		$num4 = count($_POST['discuss_point']);
		for($k = 0; $k < $num4; $k++) {

          if($_POST['discuss_point'][0]!="") {

            $discuss_point = mysqli_real_escape_string($con, $_POST['discuss_point'][$k]);

            $query4 = "INSERT INTO `mom_action_point` (`unique_id`, `action_point_discussed`, `status`) VALUES ('$uid', '$discuss_point', '1')";

            $sql4 = mysqli_query($con, $query4);
          }
        }
		
		$msg = "<p style='color:#1578a5;'><strong>MOM data has been added successfully</strong></p>";
}
 else {
      $msg = "<p style='color:#c40e0e;'><strong>Data saving failed!</strong></p>";
    } 
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Minutes of a Meeting(MOM) :" ;} ?> : Suryam Group</title>
		
		<!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="../../js/bootstrap.min.js"></script> -->
		
		<link rel="shortcut icon" href="../../images/favicon.png" />
		<!--Clock-->
		<script src="../../js/clock.js" type="text/javascript"></script>
		<!--//Clock-->
		<script>
		
$(document).ready(function() { 
  startclock ();
})
	</script>
		<!-- Calendar -->
		<!--<script type="text/javascript" src="../../calendar/datepicker.js"></script>
		<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/> -->
		<!-- //Calendar -->

		<!-- Used For Auto Typing Search -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />		
		<!-- // Used For Auto Typing Search-->	
		<!-- DATETIMEPICKER CDNs -->
		<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

		<link rel="stylesheet" href=
		"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
		<!-- DATETIMEPICKER CDNs -->
	<script>
// Form Validation
$(document).ready(function(){
	
$("#createmom").click(function(){
var discuss_topic = $("#discuss_topic").val();
var participate_meb = $("#participate_meb").val();
var discuss_point = $("#discuss_point").val();
var work_assign = $("#work_assign").val();
var sdate = $("#sdate").val();
var rdate = $("#rdate").val();
var assign_reviewer = $("#assign_reviewer").val();

// Checking for Blank Fields.

if( discuss_topic ==''){
$('#discuss_topic').css("border","2px solid #ec1313");
alert("Select Topic of Discussion");
$('#discuss_topic').focus();
return false;
}
else if( participate_meb ==''){
$('#discuss_topic').css("border","1px solid #D3D3D3");

$('#participate_meb').css("border","2px solid #ec1313");
alert("Select Participate Member");
$('#participate_meb').focus();
$('#participate_meb-selectized').focus();
return false;
}
else if( discuss_point ==''){
$('#discuss_topic, #participate_meb').css("border","1px solid #D3D3D3");

$('#discuss_point').css("border","2px solid #ec1313");
alert("Enter Action Point Discussed");
$('#discuss_point').focus();
return false;
}
else if( work_assign ==''){
$('#discuss_topic, #participate_meb, #discuss_point').css("border","1px solid #D3D3D3");

$('#work_assign').css("border","2px solid #ec1313");
alert("Select Assign of Work");
$('#work_assign').focus();
return false;
}
else if( sdate ==''){
$('#discuss_topic, #participate_meb, #discuss_point, #work_assign').css("border","1px solid #D3D3D3");

$('#sdate').css("border","2px solid #ec1313");
alert("Enter Report Submission Date");
$('#sdate').focus();
return false;
}
else if( rdate ==''){
$('#discuss_topic, #participate_meb, #discuss_point, #work_assign, #sdate').css("border","1px solid #D3D3D3");

$('#rdate').css("border","2px solid #ec1313");
alert("Enter Review Meeting Date");
$('#rdate').focus();
return false;
}
else if( assign_reviewer ==''){
$('#discuss_topic, #participate_meb, #discuss_point, #work_assign, #sdate, #rdate').css("border","1px solid #D3D3D3");

$('#assign_reviewer').css("border","2px solid #ec1313");
alert("Enter Assign Reviewer Name");
$('#assign_reviewer').focus();
$('#assign_reviewer-selectized').focus();
return false;
}
else {
	return true;
}

});
});

</script>

<?php 
	$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
	$efq=mysqli_query($con,$eq); 
?>
<script type="text/javascript">
$(document).ready(function() {
   // var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap1"); //Fields wrapper
    var add_button      = $(".add_field_button1"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
       // if(x < max_fields){ //max input box allowed
            x++; //text box increment
			
           $(wrapper).append('<div id="append" class="col-lg-12"><div class="col-lg-10"><div class="form-group"><select name="participate_meb[]" id="participate_meb'+x+'" class="form-control" required><option value="">Type to Select Name</option><?php while ($egq = mysqli_fetch_object($efq))	{ echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';} ?></select></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); //add input box
	//	}
		
		$('#participate_meb'+x).selectize({
				sortField: 'text'
					});

			//$("#createmom").click(function(){
				
				
	//var participate_meb = $("#participate_meb"+x).val();
	
	//alert(participate_meb);

	// Checking for Blank Fields.

	//if( participate_meb ==''){
		//$('#discuss_topic, #participate_meb').css("border","1px solid #D3D3D3");

		//$('#participate_meb'+x).css("border","2px solid #ec1313"); 
		//alert("Enter Participate Memberssssss");
		//$('#participate_meb'+x).focus();
		//return false;
	//}
	//else {
		//return true;
	//}

//});
		
	});
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('#append').remove();
    })
});
</script>
<?php 
	$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
	$efq=mysqli_query($con,$eq); 
?>
<script type="text/javascript">
$(document).ready(function() {
    //var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap3"); //Fields wrapper
    var add_button      = $(".add_field_button3"); //Add button ID
   
    var y = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        //if(y < max_fields){ //max input box allowed
            y++; //text box increment
			
           $(wrapper).append('<div id="append" class="col-lg-12"><div><div class="col-lg-10"><div class="form-group"><select name="assign_reviewer[]" id="assign_reviewer'+y+'" class="form-control" required><option value="">Type to Select Name</option><?php while ($egq = mysqli_fetch_object($efq))	{ echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';} ?></select></div></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); //add input box
		//}
		
		$('#assign_reviewer'+y).selectize({
				sortField: 'text'
					});
			
			//$("#createmom").click(function(){

	//var assign_reviewer = $("#assign_reviewer"+x).val();

	// Checking for Blank Fields.

	//if( assign_reviewer ==''){
		//$('#discuss_topic, #participate_meb, #discuss_point, #work_assign, #sdate, #rdate').css("border","1px solid #D3D3D3");

		//$('#assign_reviewer'+x).css("border","2px solid #ec1313"); 
		//alert("Enter Assign Reviewer");
		//$('#assign_reviewer'+x).focus();
		//return false;
	//}
	//else {
		//return true;
	//}

//});
		
	});
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('#append').remove();
    })
});
</script>

<script type="text/javascript">
$(document).ready(function() {
    var max_fields      = 20; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap2"); //Fields wrapper
    var add_button      = $(".add_field_button2"); //Add button ID
   
    var z = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(z < max_fields){ //max input box allowed
            z++; //text box increment
			
           $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-10"><div class="form-group"><input type="text" class="form-control" name="discuss_point[]" id="discuss_point'+z+'" required></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); //add input box
		}	
		
		//$("#createmom").click(function(){

	//var discuss_point = $("#discuss_point"+x).val();

	// Checking for Blank Fields.

	//if( discuss_point ==''){
		//$('#discuss_topic, #participate_meb').css("border","1px solid #D3D3D3");

		//$('#discuss_point'+x).css("border","2px solid #ec1313"); 
		//alert("Enter Action Point Discussed");
		//$('#discuss_point'+x).focus();
		//return false;
	//}
	//else {
		//return true;
	//}

//});
   });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('#append').remove();
    })
});
</script>

 
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Minutes of Meeting(MOM) :" ;} ?></h4>
						
                    </div>
                    
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!--<span style="float:right;">
					<button onClick='javascript:location.href="#"' class="btn btn-warning btn-xs" style="font-weight: bold;">BACK</button>
				</span>-->
				 						
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
			<form name="form" method="post" class="forms-sample">
				<fieldset>
			
                 <div class="col-lg-12">
				  <div class="col-lg-6">
					<div class="col-lg-12">
					<div class="col-lg-10 col-md-8">
					<div class="form-group">
                      <label for="tdiscussion">Topic of Discussion:</label>
                      <textarea name="discuss_topic" id="discuss_topic" class="form-control" rows="3" placeholder="Topic of Discussion"></textarea>
                    </div>
					</div>
					</div>
				  </div>
				  <script type="text/javascript">
  $(document).ready(function () {
      $('#participate_meb').selectize({
          sortField: 'text'
      });
  });
</script>
	<div class="col-lg-6" >
		<div class="input_fields_wrap1">
          <div class="col-lg-12">
              <div class="col-lg-10 col-md-8">
                <div class="form-group"> 	
                      <label for="participate_meb">Participate Member:</label>
					  
						<select name="participate_meb[]" id="participate_meb" class="form-control" placeholder="Select Participate Member">
										<option value=''>Type to Select Name</option>
											<?php
												$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
														}
											?>
						</select>
					</div>      
              </div>
              <div class="col-lg-2 col-md-4">
                <div class="form-group">
                  <label>Add</label>
                  <div id="AddSD">
                    <button class="btn btn-primary add_field_button1"><strong>+</strong></button>
                  </div>
                </div>
              </div>
            </div>
		</div>
    </div>
        </div>
			<div class="col-lg-12">
				  <div class="col-lg-6" >
						<div class="input_fields_wrap2">
						  <div class="col-lg-12">
							  <div class="col-lg-10 col-md-8">
								<div class="form-group"> 	
									  <label for="action_point_discussed">Action Points Discussed:</label>
									  <input type="text" class="form-control" name="discuss_point[]" id="discuss_point" placeholder="Action Points Discussed">
								</div>      
							  </div>
							  <div class="col-lg-2 col-md-4">
								<div class="form-group">
								  <label>Add</label>
								  <div id="AddSD">
									<button class="btn btn-primary add_field_button2"><strong>+</strong></button>
								  </div>
								</div>
							  </div>
							</div>
						</div>
					</div>
				  
				  <div class="col-lg-6">
				   <div class="col-lg-12">
				   <div class="col-lg-10 col-md-8">
					<div class="form-group">
                      <label for="assign_of_work">Assign of Work:</label>
                      <textarea name="work_assign" id="work_assign" class="form-control" rows="3" placeholder="Assign of Work"></textarea>
                    </div>
					</div>
					</div>
				 </div>
			</div>
				
				
	<script>
      $(function () {
        $('#datepicker2').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
    </script>			
				
				<div class="col-lg-12">
				  <div class="col-lg-6">
				   <div class="col-lg-12">
				    <div class="col-lg-10 col-md-8">
                    <div class="form-group">
                      <label for="sdate">Report Submission Date:</label>
                      <div class='input-group date' id='datepicker2'>																	
						<input type="text" name="sdate" id="sdate" placeholder="YYYY-MM-DD" class="form-control" autocomplete="off" placeholder="Report Submission Date">
						<span class="input-group-addon">
						  <span class="glyphicon glyphicon-calendar"></span>
						</span>
					  </div>
                    </div>
					</div>
					</div>
				  </div>

	<script>
      $(function () {
        $('#datepicker1').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
    </script>
			<div class="col-lg-6">
				  <div class="col-lg-12">
				   <div class="col-lg-10 col-md-8">
					<div class="form-group">
                      <label for="rdate">Review Meeting Date:</label>
					  <div class='input-group date' id='datepicker1'>																	
						<input type="text" name="rdate" id="rdate" placeholder="YYYY-MM-DD" class="form-control" autocomplete="off" placeholder="Review Meeting Date">
						<span class="input-group-addon">
						  <span class="glyphicon glyphicon-calendar"></span>
						</span>
					  </div>
                    </div>
					</div>
					</div>
				</div>
				</div>
				
				
				
				
				<div class="col-lg-12">
				
				
<!-- Used For Auto Typing Search start -->				  
<script type="text/javascript">
  $(document).ready(function () {
      $('#assign_reviewer').selectize({
          sortField: 'text'
      });
  });
</script> 	
<!-- //Used For Auto Typing Search end -->			  
				  <div class="col-lg-6" >
						<div class="input_fields_wrap3">
						  <div class="col-lg-12">
							  <div class="col-lg-10 col-md-8">
								<div class="form-group"> 	
                      <label for="assgn_reviewer">Assign Reviewer:</label>
					  
						<select name="assign_reviewer[]" id="assign_reviewer" class="form-control" placeholder="Select Assign Reviewer">
										<option value=''>Type to Select Name</option>
											<?php
												$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
														}
											?>
						</select>
					</div>     
							  </div>
							  <div class="col-lg-2 col-md-4">
								<div class="form-group">
								  <label>Add</label>
								  <div id="AddSD">
									<button class="btn btn-primary add_field_button3"><strong>+</strong></button>
								  </div>
								</div>
							  </div>
							</div>
						</div>
					</div>
				  
				</div>
				
				

				<div class="col-lg-12">
				   <input type="submit" name="createmom" id="createmom"
				   value="Create MOM" class="btn btn-success mr-2" style="float:right;">
				</div>                   
                    
			</form>
				
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
