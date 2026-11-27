<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php require_once('../workflownotif.php'); ?>

<?php
$history="-1";
if(isset($_POST['prjsbmt'])) // Add query
{

 $category_name = mysqli_real_escape_string($con,$_POST['category_name']);
 $category_id = mysqli_real_escape_string($con,$_POST['category_under']);
 $category_code = mysqli_real_escape_string($con,$_POST['category_code']);
 $category_comment = mysqli_real_escape_string($con,$_POST['category_comment']);
 $created_on = date('Y-m-d H:i:s');
 $created_by = $_SESSION['ERP_SESS_ID'];

//   $under = mysqli_query($con,"select * from `prj_category` WHERE id= '$category_id'");
//   $under_name = mysqli_fetch_object($under);
//   $under_name = $under_name->under;


$created_on = date('Y-m-d H:i:s');

$sqll = mysqli_query($con,"select * from `prj_subcategory` WHERE name= '$category_name' AND category_id = '$category_id'");
$f_prj_bn_sc = mysqli_num_rows($sqll);
if($f_prj_bn_sc == 0){

$query="INSERT INTO `prj_subcategory` (`category_id`,`name`,`code`, `comment`,`created_on`,`created_by`) 
                                    VALUES ('$category_id','$category_name','$category_code', '$category_comment','$created_on','$created_by')";

$sql = mysqli_query($con , $query);
if($sql) { 

    $created_by = $_SESSION['ERP_SESS_ID'];
    $req_no = $category_code;
    $apprv_id = 594;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $stge = 'First Stage';
    $type_name = "Sub Category Create.";
    $amount = "NA";
    $last_id = 0;
    
    // New techbid added by Sangeeta Sahoo with tender no. 2021_MES_481845_2  for 1st stage approval.
    $msg = "New Sub Category added by ".$_SESSION['ERP_SESS_FULLNAME']." with code no:- ".$category_code." for ".$stge."of Sub Category";
    // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
    $page_url = "master/addsubcategory.php";
  
    sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
    
    
    // Notification send code


$msg="Sub Category Name Added Successfully."; 
$history="-2";
}
}else{
    $msg="Sub Category Name Already Exist."; 
    $history="-2";  
}
}
?>

<?php 
if(isset($_POST['upprjsbmt'])) // Update query
{
$id = $_GET['id'];
$category_name = mysqli_real_escape_string($con,$_POST['category_name']);
 $category_id = mysqli_real_escape_string($con,$_POST['category_under']);
 $category_code = mysqli_real_escape_string($con,$_POST['category_code']);
 $category_comment = mysqli_real_escape_string($con,$_POST['category_comment']);

//  $under = mysqli_query($con,"select * from `prj_category` WHERE id= '$category_id'");
//  $under_name = mysqli_fetch_object($under);
// $under_name = $under_name->under;

echo $category_name;
$up="UPDATE `prj_subcategory`SET `name`='$category_name',`category_id`='$category_id',`code`='$category_code', `comment`='$category_comment', `status`= 0  WHERE `id`=".$id;

$upsql = mysqli_query($con , $up);
if($upsql) { 

    $created_by = $_SESSION['ERP_SESS_ID'];
    $req_no = $category_code;
    $apprv_id = 594;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $stge = 'First Stage';
    $type_name = "Sub Category Update Create.";
    $amount = "NA";
    $last_id = 0;
    
    // New techbid added by Sangeeta Sahoo with tender no. 2021_MES_481845_2  for 1st stage approval.
    $msg = "Sub Category Updated by ".$_SESSION['ERP_SESS_FULLNAME']." with code no:- ".$category_code." for ".$stge."of Sub Category";
    // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
    $page_url = "master/addsubcategory.php";
  
    sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
    
    
    // Notification send code


$msg="Sub Category Name Updated Successfully."; 
$history="-2";
}
}
?>


<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `prj_subcategory` where `id`=".$id);
$row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Material Name :"; } else { echo "Add Material Name :" ;} ?> : Suryam Group</title>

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
        <script src="../js/bootstrap.min.js"></script>
		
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
// Form Validation
$(document).ready(function(){
	
$("#prjsbmt").click(function(){
	
var category_name = $("#category_name").val();
var category_under = $("#category_under").val();
var category_code = $("#category_code").val();
var category_comment = $("#category_comment").val();

// Checking for Blank Fields.

if(category_name ==''){
$('#category_name').css("border","2px solid #ec1313");
alert("Enter the Sub Category Name");
$('#category_name').focus();
return false;
}
else if(category_under ==''){
$('#category_under').css("border","2px solid #ec1313");
alert("Enter the Sub Category Under Name");
$('#category_under').focus();
return false;
}
else if(category_comment ==''){
$('#category_comment').css("border","2px solid #ec1313");
alert("Enter the Sub Category Comment");
$('#category_comment').focus();
return false;
}
else if(category_code ==''){
$('#category_code').css("border","2px solid #ec1313");
alert("Enter the Sub Category Code");
$('#category_code').focus();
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Sub Category :"; } else { echo "Add Sub Category :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>					
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>	 
    				<div class="col-lg-12">
                        <div class="col-lg-4">				
    				        <div class="form-group">
                                <label for="material_name">Name <span id="lblError" style="color: red;font-weight: bold;">*</span><span id="lblError" style="color: red;font-weight: bold;"></span></label>
    					        <input type="text" oninput="this.value = this.value.toUpperCase()" class="form-control" name="category_name" id="category_name" value="<?php if(isset($_GET['id'])) { echo $row['name']; } ?>" placeholder="Name" autocomplete='off'>
                            </div>
    					</div>
                        <div class="col-lg-4">              
                            <div class="form-group">
                                <label for="uom">Under Category <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                <select name="category_under" id="category_under" class="form-control" onchange="sub_category_action()">
                                <?php

if (isset($_GET['id'])){
if(($row['category_id']) == 'Primary'){
    echo "<option value='Primary'>Primary</option>";
}else{
    $fetch1 = mysqli_query($con,"SELECT * FROM `prj_category` where `id`=".$row['category_id']);
    $row1 = mysqli_fetch_array($fetch1); 


  echo "<option value='".$row1['id']."'>".$row1['name']."</option>";

}
}
?>
<!--<option value="Primary">Primary</option>-->
<option value="">Select Category</option>
<?php 

$sqll = mysqli_query($con,"select * from `prj_category` where status='2'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->id;

$name = $rr->name;

?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php	

} ?>

</select>
                             
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="lpp">Code <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                <textarea class="form-control" oninput="this.value = this.value.toUpperCase()" name="category_code" id="category_code" rows="1" placeholder="Code" style="resize: none;"><?php if(isset($_GET['id'])) { echo $row['code']; } ?></textarea>
                            </div>
                        </div>
                       
                    </div>

                    <div class="col-lg-12">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="lpd">Comment <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                <textarea class="form-control" name="category_comment" id="category_comment" rows="3" placeholder="Comment" style="resize: none;" ><?php if (isset($_GET['id'])) {echo $row['comment'];} ?></textarea>
                            </div>
                        </div>
                      
                    </div>
    				<div class="col-lg-12">
                        <!-- <div class="col-lg-6"> -->  
                            <div class="form-group">
                                <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upprjsbmt"; } else { echo "prjsbmt" ;} ?>" id="prjsbmt"
                                      value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
                            </div>
                        <!-- </div> -->            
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
        <script>    


function sub_category_action() {

var category_under = $('#category_under').val();
 
if(category_under != 'Primary'){
  $.ajax({

	url:"addsubcategory_ajax.php",

	data:{category_under : category_under },

	type:'POST',

	success:function(response) {
		var resp = $.trim(response);             
        //alert("Selected Code Under -" + resp);
        var stringLength = resp.length;
        var last = resp.charAt(stringLength - 1);
        var number = parseInt(last);
        var addnumber = number + 1;
        var code = resp.slice(0, -1) + addnumber;
        document.getElementById("category_code").innerHTML = code;
        document.getElementById("category_code").readOnly = true;

	}

  });
   
}else{
    document.getElementById("category_code").innerHTML = '';
}              

        } 
</script>
       <!-- Used For Auto Typing Search -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />		
		<!-- // Used For Auto Typing Search-->
        <script type="text/javascript">
				$(document).ready(function () {
					$('#category_under').selectize({
						sortField: 'text'
						});
				});
				</script>
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
<!-- 
            ::Page Nomenclature::

            # Module Name: Project under Master
            # Page Name: addsubcategory.php
            # About Page: Sub Category Create.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2023-01-3

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: prj_subcategory,
        -->
