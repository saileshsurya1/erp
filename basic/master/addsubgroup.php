<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php require_once('../workflownotif.php'); ?>

<?php
$history="-1";
if(isset($_POST['prjsbmt'])) // Add query
{

    $subgroup_name = mysqli_real_escape_string($con,$_POST['subgroup_name']);
    // $under_name = mysqli_real_escape_string($con,$_POST['under_name']);
    $group_id = mysqli_real_escape_string($con,$_POST['group_under']);
    $subcategory_id = mysqli_real_escape_string($con,$_POST['subcategory_under_name']);
    $category_id = mysqli_real_escape_string($con,$_POST['category_under_name']);
    $subgroup_code = mysqli_real_escape_string($con,$_POST['subgroup_code']);
    $subgroup_comment = mysqli_real_escape_string($con,$_POST['subgroup_comment']);
    $created_on = date('Y-m-d H:i:s');
    $created_by = $_SESSION['ERP_SESS_ID'];


$sqll = mysqli_query($con,"select * from `prj_subgroup` WHERE name= '$subgroup_name' AND group_id = '$group_id'");
$f_prj_bn_sc = mysqli_num_rows($sqll);
if($f_prj_bn_sc == 0){

$query="INSERT INTO `prj_subgroup` (`group_id`,`sub_category_id`,`category_id`,`name`,`code`, `comment`,`created_on`,`created_by`) 
                                    VALUES ('$group_id','$subcategory_id', '$category_id', '$subgroup_name','$subgroup_code','$subgroup_comment','$created_on','$created_by')";

$sql = mysqli_query($con , $query);
if($sql) { 

    $created_by = $_SESSION['ERP_SESS_ID'];
    $req_no = $subgroup_code;
    $apprv_id = 594;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $stge = 'First Stage';
    $type_name = "Sub Group Create.";
    $amount = "NA";
    $last_id = 0;
    
    // New techbid added by Sangeeta Sahoo with tender no. 2021_MES_481845_2  for 1st stage approval.
    $msg = "New Sub Group added by ".$_SESSION['ERP_SESS_FULLNAME']." with code no:- ".$subgroup_code." for ".$stge."of Sub Group";
    // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
    $page_url = "master/mngsubgroupcreate.php";
  
    sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
    
    
    // Notification send code

$msg="Sub Group Name Added Successfully."; 
$history="-2";
}
}else{
    $msg="Sub Group Name Already Exist."; 
    $history="-2";  
}
}
?>

<?php 
if(isset($_POST['upprjsbmt'])) // Update query
{
    $id = $_GET['id'];
    $subgroup_name = mysqli_real_escape_string($con,$_POST['subgroup_name']);
    // $under_name = mysqli_real_escape_string($con,$_POST['under_name']);
    $group_id = mysqli_real_escape_string($con,$_POST['group_under']);
    $subcategory_id = mysqli_real_escape_string($con,$_POST['subcategory_under_name']);
    $category_id = mysqli_real_escape_string($con,$_POST['category_under_name']);
    $subgroup_code = mysqli_real_escape_string($con,$_POST['subgroup_code']);
    $subgroup_comment = mysqli_real_escape_string($con,$_POST['subgroup_comment']);
    

//  $under = mysqli_query($con,"select * from `prj_category` WHERE id= '$category_id'");
//  $under_name = mysqli_fetch_object($under);
// $under_name = $under_name->under;


$up="UPDATE `prj_subgroup`SET `name`='$subgroup_name',`category_id`='$category_id',`code`='$subgroup_code', `comment`='$subgroup_comment', `status`= 0,
`group_id` = '$group_id',`sub_category_id` = '$subcategory_id'  WHERE `id`=".$id;

$upsql = mysqli_query($con , $up);
if($upsql) { 

    $created_by = $_SESSION['ERP_SESS_ID'];
    $req_no = $subgroup_code;
    $apprv_id = 594;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $stge = 'First Stage';
    $type_name = "Sub Group Update Create.";
    $amount = "NA";
    $last_id = 0;
    
    // New techbid added by Sangeeta Sahoo with tender no. 2021_MES_481845_2  for 1st stage approval.
    $msg = "Sub Group Updated by ".$_SESSION['ERP_SESS_FULLNAME']." with code no:- ".$subgroup_code." for ".$stge."of Sub Group";
    // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
    $page_url = "master/mngsubgroupcreate.php";
  
    sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
    
    
    // Notification send code

$msg="Sub Group Name Updated Successfully."; 
$history="-2";
}
}
?>


<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `prj_subgroup` where `id`=".$id);
$row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Group Name :"; } else { echo "Add Group Name :" ;} ?> : Suryam Group</title>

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
	
var group_name = $("#subgroup_name").val();
var group_id = $("#group_under").val();
var subcategory_id = $("#subcategory_under_name").val();
var category_id = $("#category_under_name").val();
var group_code = $("#subgroup_code").val();
var group_comment = $("#subgroup_comment").val();

// Checking for Blank Fields.

if(group_name ==''){
$('#group_name').css("border","2px solid #ec1313");
alert("Enter the Sub Group Name");
$('#group_name').focus();
return false;
}
else if(group_id ==''){
$('#group_under').css("border","2px solid #ec1313");
alert("Enter the Group Name");
$('#group_under').focus();
return false;
}
else if(group_code ==''){
$('#subgroup_code').css("border","2px solid #ec1313");
alert("Enter the Sub Group Code");
$('#subgroup_code').focus();
return false;
}
else if(group_comment ==''){
$('#subgroup_comment').css("border","2px solid #ec1313");
alert("Enter the Sub Group Comment");
$('#subgroup_comment').focus();
return false;
}
else if(group_id =='Primary' && subcategory_id == ''){
$('#subcategory_under_name').css("border","2px solid #ec1313");
alert("Select Sub Category");
$('#subcategory_under_name').focus();
return false;
}
else if(group_id =='Primary' && category_id == ''){
$('#category_under_name').css("border","2px solid #ec1313");
alert("Select Category.");
$('#category_under_name').focus();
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Sub Group :"; } else { echo "Add Sub Group :" ;} ?></h4>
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
                    <!-- <textarea style="display:none;" class="form-control" name="under_name" id="under_name" rows="1" placeholder="Date and Time of The Tender" style="resize: none;" readonly><?php if(isset($_GET['id'])) { echo $row['under']; } ?></textarea> -->
                    <!-- <input type="hidden" class="form-control" name="under_name" id="under_name" value="<?php if(isset($_GET['id'])) { echo $row['under']; } ?>">  -->
				<fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>	 
    				<div class="col-lg-12">
                        <div class="col-lg-4">				
    				        <div class="form-group">
                                <label for="material_name">Name <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
    					        <input type="text" class="form-control" oninput="this.value = this.value.toUpperCase()" name="subgroup_name" id="subgroup_name" value="<?php if(isset($_GET['id'])) { echo $row['name']; } ?>" placeholder="Name" autocomplete='off'>
                            </div>
    					</div>
                        <div class="col-lg-4">              
                            <div class="form-group">
                                <label for="uom">Under Group<span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                <select name="group_under" id="group_under" class="form-control" onchange="group()">
                                <?php

if (isset($_GET['id'])){
    if(($row['group_id']) == 'Primary'){
        echo "<option value='Primary'>Primary</option>";
    }else{
        $fetch1 = mysqli_query($con,"SELECT * FROM `prj_group` where `id`=".$row['group_id']);
    $row1 = mysqli_fetch_array($fetch1); 

  echo "<option value='".$row1['id']."'>".$row1['name']."</option>";
    
    }
   

}

?>
<option value="">Select Group</option>
<!--<option value='Primary'>Primary</option>-->
<?php 

$sqll = mysqli_query($con,"select * from `prj_group` where status='2'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->id;

$name = $rr->name;

?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php	

} ?>



</select>
                                <!-- <input type="text" class="form-control" name="category_under" id="category_under" value="<?php if(isset($_GET['id'])) { echo $row['under']; }else { echo 'Primary' ;} ?>" placeholder="Under" readonly> -->
                            </div>
                        </div>




                       
                        <?php if ((isset($_GET['id'])  && (($row['sub_category_id']) != 0))){?>
                        <div class="col-lg-3" id="show_under_group">  
                        <?php }else{?>    
                            <div class="col-lg-3" id="show_under_group" style="display: none;"> 
                            <?php }?>
                            <div class="form-group">
                                <label for="uom">Sub Category</label>
                                <select name="subcategory_under_name" id="subcategory_under_name" class="form-control" onchange="subcategory()">
                                <?php
                               

if (isset($_GET['id'])){

    $fetch1 = mysqli_query($con,"SELECT * FROM `prj_subgroup` where `id`=".$id);
    $row1 = mysqli_fetch_array($fetch1); 
if(($row1['sub_category_id']) != 0){
    if(($row['sub_category_id']) == 'Primary'){
        echo "<option value='Primary'>Primary</option>";
    }else{
        $fetch2 = mysqli_query($con,"SELECT * FROM `prj_subcategory` where `id`=".$row1['sub_category_id']);
        $row2 = mysqli_fetch_array($fetch2); 
    
      echo "<option value='".$row2['id']."'>".$row2['name']."</option>";
    
    }
}
}
                                
?>
<option value="">Select Sub Category</option>
<option value='Primary'>Primary</option>
<?php 

$sqll = mysqli_query($con,"select * from `prj_subcategory` where status='2'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->id;

$name = $rr->name;

?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php	

} ?>



</select>
                                <!-- <input type="text" class="form-control" name="category_under" id="category_under" value="<?php if(isset($_GET['id'])) { echo $row['under']; }else { echo 'Primary' ;} ?>" placeholder="Under" readonly> -->
                            </div>
                        </div>



                        <?php if ((isset($_GET['id'])) && (($row['category_id']) != 0)){?>
                        <div class="col-lg-3" id="show_under_subcategory">  
                        <?php }else{?>    
                            <div class="col-lg-3" id="show_under_subcategory" style="display: none;"> 
                            <?php }?>
                            <div class="form-group">
                                <label for="uom">Category</label>
                                <select name="category_under_name" id="category_under_name" class="form-control" onchange="category()">
                                <?php
                               

if (isset($_GET['id'])){

    $fetch1 = mysqli_query($con,"SELECT * FROM `prj_subgroup` where `id`=".$id);
    $row1 = mysqli_fetch_array($fetch1); 
if(($row1['category_id']) != 0){
    $fetch2 = mysqli_query($con,"SELECT * FROM `prj_category` where `id`=".$row1['category_id']);
    $row2 = mysqli_fetch_array($fetch2); 

  echo "<option value='".$row2['id']."'>".$row2['name']."</option>";
}
}
                                
?>
<option value="">Select Category</option>
<option value='Primary'>Primary</option>
<?php 

$sqll = mysqli_query($con,"select * from `prj_category` where status='2'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->id;

$name = $rr->name;

?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php	

} ?>



</select>
                                <!-- <input type="text" class="form-control" name="category_under" id="category_under" value="<?php if(isset($_GET['id'])) { echo $row['under']; }else { echo 'Primary' ;} ?>" placeholder="Under" readonly> -->
                            </div>
                        </div>

                       

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="lpp">Code <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                <!-- <input type="text" class="form-control" name="category_code" id="category_code" value="<?php if(isset($_GET['id'])) { echo $row['code']; } ?>" readonly> -->
                                <textarea class="form-control" oninput="this.value = this.value.toUpperCase()" name="subgroup_code" id="subgroup_code" rows="1" placeholder="Code" style="resize: none;"><?php if(isset($_GET['id'])) { echo $row['code']; } ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="lpd">Comment <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                <textarea class="form-control" name="subgroup_comment" id="subgroup_comment" rows="3" placeholder="Comment" style="resize: none;" ><?php if (isset($_GET['id'])) {echo $row['comment'];} ?></textarea>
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

        function group() {

var group_under = $('#group_under').val();

if(group_under != 'Primary'){
 
  $.ajax({

	url:"addsubgroup_ajax.php",

	data:{group_under : group_under },

	type:'POST',

	success:function(response) {
		var resp = $.trim(response);    
    //     let data = JSON.parse(resp);  
    //   $("#under_name").html(data['under']);
        var stringLength = resp.length;
        var last = resp.charAt(stringLength - 1);
        var number = parseInt(last);
        var addnumber = number + 1;
        var code = resp.slice(0, -1) + addnumber;
        document.getElementById("show_under_group").style.display = 'none';
        document.getElementById("subgroup_code").innerHTML = code; 
         document.getElementById("subgroup_code").readOnly = true;
	}

  });
 } else{
        document.getElementById("show_under_group").style.display = 'block'; 
        document.getElementById("subgroup_code").innerHTML = ''; 
    }
        } 
</script>
<script>    

function subcategory() {

var subcategory_under_name = $('#subcategory_under_name').val();
if(subcategory_under_name != 'Primary'){

$.ajax({

url:"addsubgroup_ajax2.php",

data:{subcategory_under_name : subcategory_under_name },

type:'POST',

success:function(response) {
var resp = $.trim(response);    
// let data = JSON.parse(resp);
        var stringLength = resp.length;
        var last = resp.charAt(stringLength - 1);
        var number = parseInt(last);
        var addnumber = number + 1;
        var code = resp.slice(0, -1) + addnumber;
document.getElementById("show_under_subcategory").style.display = 'none';
document.getElementById("subgroup_code").innerHTML = code; 

}

});
}else{
    document.getElementById("show_under_subcategory").style.display = 'block';
    document.getElementById("subgroup_code").innerHTML = ''; 
}

} 
</script>
<script>    

function category() {

var category_under_name = $('#category_under_name').val();
if(category_under_name != 'Primary'){
$.ajax({

url:"addsubgroup_ajax3.php",

data:{category_under_name : category_under_name },

type:'POST',

success:function(response) {
var resp = $.trim(response);    
// let data = JSON.parse(resp);  
// if((data['under']) == 'Primary'){
    var stringLength = resp.length;
        var last = resp.charAt(stringLength - 1);
        var number = parseInt(last);
        var addnumber = number + 1;
        var code = resp.slice(0, -1) + addnumber;
document.getElementById("subgroup_code").innerHTML = code;


}

});
}else{
    document.getElementById("subgroup_code").innerHTML = '';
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
            # Page Name: addsubgroup.php
            # About Page: Sub Group Create.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2023-01-09

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): mngsubgroupcreate.php
            # Database Tables: prj_subgroup,
        -->
