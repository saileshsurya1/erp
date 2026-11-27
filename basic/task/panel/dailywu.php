<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
 

<?php  // For Daily Work Update
if(isset($_POST['wupdatesmt'])) // Add Query
{ 
$wupdateby = $_POST['wupdateby'];
$wupdateby_id = $_POST['wupdateby_id'];
$created_on = date('Y-m-d H:i:s');

$inrtqry="INSERT INTO `task_dailywu` (`wupdateby_id`, `wupdateby`, `created_on`, `status`) VALUES ('$wupdateby_id', '$wupdateby','$created_on','1')";

$sqlqry = mysqli_query($con , $inrtqry);
$last_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose `TelegramTask.php`


if($sqlqry) 
 {
$num_results = count($_POST['wupdate']);
for($i = 0; $i < $num_results;  $i++)
  {
$wupdate = mysqli_real_escape_string($con,$_POST['wupdate'][$i]);

$inqry="INSERT INTO `task_dailywu_details` (`wrk_match_id`, `wupdate`) VALUES ('$last_id', '$wupdate')";

$sql = mysqli_query($con , $inqry);
  }
 }	
 
if($sql) 
	{ 
$msg="<p style='color:#1c920a;'><strong>Work Updated Logged Successfully...</strong></p>";
	}
}
?>
 
 
 
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Daily Work Update : Suryam Group</title>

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
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>


<script>
// Form Validation
$(document).ready(function(){
	
$("#wupdatesmt").click(function(){
	
var wupdate = $("#wupdate").val();

// Checking for Blank Fields.

if(wupdate ==''){
$('#wupdate').css("border","2px solid #ec1313");
alert("Please Fill The Work Update Box...");
$('#wupdate').focus();
return false;
}
else {
	return true;
}

});
});

</script>


<script type="text/javascript">
$(document).ready(function() {
    var max_fields      = 5; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			
           $(wrapper).append('<div id="append" class="col-lg-12"><div><div class="col-lg-6"><div class="form-group"><textarea name="wupdate[]" id="wupdate" class="form-control" rows="1" required></textarea></div></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); //add input box
		   }
    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('#append').remove(); x--;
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
                        <h4 class="page-header">Daily Work Update</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="mngdailywu.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Show Work Update</button>
				</span>					
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>	 
			<div class="input_fields_wrap">
				
				<div class="col-lg-12">
                   <div class="col-lg-6">	
					
				    <div class="form-group">
                      <label for="pname">Work Update</label>
					   <textarea name="wupdate[]" id="wupdate" class="form-control" rows="1"></textarea>
					</div>
					
				 </div>
				 <div class="col-lg-2">
                    <div class="form-group">
                        <button class="btn btn-primary btn-xs add_field_button">+</button>
					</div>
				  </div>
				</div>
				
			</div>
			
				<div class="col-lg-6">
				    <div class="form-group">
					<input type="hidden" name="wupdateby_id" id="wupdateby_id" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>" />
					<input type="hidden" name="wupdateby" id="wupdateby" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" />
					   
                    <input type="submit" name="wupdatesmt" id="wupdatesmt" value="Submit" class="btn btn-success mr-2" style="margin-top: 24px; float:right;">
				    </div>
				</div>  
				
				</fieldset>  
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
