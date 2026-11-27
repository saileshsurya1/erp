<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
 

<?php
if(isset($_POST['suggestsmt'])) // Add query
{
$suggestsby = $_POST['suggestsby'];	
$suggests = mysqli_real_escape_string($con,$_POST['suggests']);
$created_on = date('Y-m-d H:i:s');
	
$num_results = count($_POST['tag_ids']);
for($i = 0; $i < $num_results;  $i++)
  {
    $tag_ids = $_POST['tag_ids'][$i];
	$emp_id[] = "$tag_ids"; // Hold the tag ids on array.
  }

$empid = implode(",", $emp_id); // Implode with comma value and insert into the column.
$empid = mysqli_real_escape_string($con,$empid);

$upqry = mysqli_query($con,"INSERT INTO `task_suggestion` (`suggestsby`,`suggestion`,`tag_ids`, `created_on`, `status`) 
VALUES ('$suggestsby','$suggests','$empid','$created_on', '1')");  
		
		if($upqry) { $msg = "Your Suggestion Sent Successfully."; }
}
?>
 

 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Suggestion : Suryam Group</title>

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
	
$("#suggestsmt").click(function(){
	
var suggests = $("#suggests").val();

// Checking for Blank Fields.

if(suggests ==''){
$('#suggests').css("border","2px solid #ec1313");
alert("Please Fill The Suggestion Box...");
$('#suggests').focus();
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
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Suggestion</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="mngsuggestion.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Show Suggestion List</button>
				</span>				
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>	 
				<div class="col-lg-12">
                   <div class="col-lg-8">	
					<div class="form-group">
                      <label for="tag_ids">Tag To <em style="font-size: 10px;">(* You Can Choose Multiple)</em></label>
					   
					   <select name="tag_ids[]" id="tag_ids" multiple="multiple" class="form-control" size="5" required>
						   <option value="">Tag Multiple</option>
								<?php
												$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
												$efq = mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
														}
								?>
						</select>
					</div>
					
				    <div class="form-group">
                      <label for="pname">Need Suggestion</label>
					   <input type="hidden" name="suggestsby" id="suggestsby" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" />
					   
					   <textarea name="suggests" id="suggests" class="form-control" rows="8"></textarea>
					</div>
					
					<div class="form-group">
                      <input type="submit" name="suggestsmt" id="suggestsmt" value="Need Suggestion" class="btn btn-success mr-2" style="margin-top: 24px;">
				    </div>
					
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
