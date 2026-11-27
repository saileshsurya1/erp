<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php require_once('../workflownotif.php'); ?>

<?php
$history="-1";
if(isset($_POST['prjsbmt'])) // Add query
{
 $material_name = mysqli_real_escape_string($con,$_POST['material_name']);
 $uom = mysqli_real_escape_string($con,$_POST['uom']);
 $hsn_code = mysqli_real_escape_string($con,$_POST['hsn_code']);
 $lpp = mysqli_real_escape_string($con,$_POST['lpp']);
 $lpd = mysqli_real_escape_string($con,$_POST['lpd']);
 $lpv = mysqli_real_escape_string($con,$_POST['lpv']);

 $subcategory_id = mysqli_real_escape_string($con,$_POST['sub_category']);
 $category_id = mysqli_real_escape_string($con,$_POST['category_id']);
 $subgroup_id = mysqli_real_escape_string($con,$_POST['subgroup_id']);
 $group_id = mysqli_real_escape_string($con,$_POST['group_id']);
 $code = mysqli_real_escape_string($con,$_POST['code']);
 $comment = mysqli_real_escape_string($con,$_POST['comment']);
 $created_on = date('Y-m-d H:i:s');
  $created_by = $_SESSION['ERP_SESS_ID'];


$created_on = date('Y-m-d H:i:s');

$query="INSERT INTO `prj_material` (`material_name`, `uom`, `hsn_code`, `lpp`, `lpd`, `lpv`, `created_on`,`created_by`, `status`,`comment`,`code`,`subcategory_id`,`category_id`,`subgroup_id`,`group_id`,`update_status`) 
                                    VALUES ('$material_name', '$uom', '$hsn_code', '$lpp', '$lpd', '$lpv', '$created_on','$created_by', '0','$comment','$code','$subcategory_id','$category_id','$subgroup_id','$group_id',0)";

$sql = mysqli_query($con , $query);
if($sql) { 

    $created_by = $_SESSION['ERP_SESS_ID'];
    $req_no = $code;
    $apprv_id = 594;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $stge = 'First Stage';
    $type_name = "Material Create.";
    $amount = "NA";
    $last_id = 0;
    
    // New techbid added by Sangeeta Sahoo with tender no. 2021_MES_481845_2  for 1st stage approval.
    $msg = "New Material added by ".$_SESSION['ERP_SESS_FULLNAME']." with code no:- ".$code." for ".$stge."of Material";
    // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
    $page_url = "master/mngmaterial.php";
  
    sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
    
    
    // Notification send code


$msg="Material Name Added Successfully."; 
$history="-2";
echo'<script>window.location.href="mngmaterial.php"</script>';
}
}
?>

<?php 
if(isset($_POST['upprjsbmt'])) // Update query
{
$id = $_GET['id'];
$material_name = mysqli_real_escape_string($con,$_POST['material_name']);
$uom = mysqli_real_escape_string($con,$_POST['uom']);
$hsn_code = mysqli_real_escape_string($con,$_POST['hsn_code']);
$lpp = mysqli_real_escape_string($con,$_POST['lpp']);
$lpd = mysqli_real_escape_string($con,$_POST['lpd']);
$lpv = mysqli_real_escape_string($con,$_POST['lpv']);

$subcategory_id = mysqli_real_escape_string($con,$_POST['sub_category']);
$category_id = mysqli_real_escape_string($con,$_POST['category_id']);
$subgroup_id = mysqli_real_escape_string($con,$_POST['subgroup_id']);
$group_id = mysqli_real_escape_string($con,$_POST['group_id']);
$code = mysqli_real_escape_string($con,$_POST['code']);
$comment = mysqli_real_escape_string($con,$_POST['comment']);


$up="UPDATE `prj_material` SET `material_name`='$material_name', `uom`='$uom', `hsn_code`='$hsn_code', `lpp`='$lpp', `lpd`='$lpd', `lpv`='$lpv',
`status` = '0',`comment` = '$comment',`code` = '$code',`subcategory_id` = '$subcategory_id',`category_id` = '$category_id',`subgroup_id` = '$subgroup_id',`group_id` = '$group_id',`update_status` = 0 WHERE `id`=".$id;

$upsql = mysqli_query($con , $up);
if($upsql) { 

    $created_by = $_SESSION['ERP_SESS_ID'];
    $req_no = $code;
    $apprv_id = 594;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $stge = 'First Stage';
    $type_name = "Material Update Create.";
    $amount = "NA";
    $last_id = 0;
    
    // New techbid added by Sangeeta Sahoo with tender no. 2021_MES_481845_2  for 1st stage approval.
    $msg = "Material Updated by ".$_SESSION['ERP_SESS_FULLNAME']." with code no:- ".$code." for ".$stge."of Material";
    // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
    $page_url = "master/mngmaterial.php";
  
    sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
    
    
    // Notification send code

$msg="Material Name Updated Successfully."; 
$history="-2";
echo'<script>window.location.href="mngmaterial.php"</script>';
}
}
?>


<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `prj_material` where `id`=".$id);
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
	
var material_name = $("#material_name").val();
var uom = $("#uom").val();
var hsn_code = $("#hsn_code").val();
var code = $("#code").val();
var comment = $("#comment").val();

// Checking for Blank Fields.

if(material_name ==''){
$('#material_name').css("border","2px solid #ec1313");
alert("Enter the Material Name");
$('#material_name').focus();
return false;
}
else if(code ==''){
    $('#code').css("border","1px solid #D3D3D3");

    $("#code").css("border","2px solid #ec1313");
    alert("Enter Code");
    $("#code").focus();
    return false;
    }
    else if(comment ==''){
    $('#comment').css("border","1px solid #D3D3D3");

    $("#comment").css("border","2px solid #ec1313");
    alert("Enter Comment");
    $("#comment").focus();
    return false;
    }
//else if{
    <?php if(!isset($_GET['id'])) {?>
    if(/^[A-Za-z0-9\-\s^.^,^°^½^¼^/]+$/.test(material_name) == false) {
        alert('Special Characters are not allowed.');
        $('#material_name').focus();
        return false;
    }
<?php } ?>
    else if(uom ==''){
    $('#material_name').css("border","1px solid #D3D3D3");

    $("#uom").css("border","2px solid #ec1313");
    alert("Select UOM");
    $("#uom").focus();
    return false;
    }
    else if(hsn_code ==''){
    $('#material_name,#uom').css("border","1px solid #D3D3D3");

    $("#hsn_code").css("border","2px solid #ec1313");
    alert("Enter HSN Code");
    $("#hsn_code").focus();
    return false;
    }
    else if(!/^[0-9]+$/.test(hsn_code)){
    $('#material_name,#uom').css("border","1px solid #D3D3D3");

    $("#hsn_code").css("border","2px solid #ec1313");
    alert("Only enter numeric Characters");
    $("#hsn_code").focus();
    return false;
    }

//}
else {
	return true;
}

});
});

</script>

<script type="text/javascript">
    $(function () {
        $("#material_name").keypress(function (e) {
            var keyCode = e.keyCode || e.which;
 
            $("#lblError").html("");
 
            //Regex for Valid Characters i.e. Alphabets and Numbers.
            var regex = /^[A-Za-z0-9\-\s^.^,^°^½^¼^/]+$/;
 
            //Validate TextBox value against the Regex.
            var isValid = regex.test(String.fromCharCode(keyCode));
            if (!isValid) {
                $("#lblError").html("Only Alphabets and Numbers allowed.");
            }
 
            return isValid;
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Material Name :"; } else { echo "Add Material Name :" ;} ?></h4>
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
                                <label for="material_name">Material Name <span id="lblError" style="color: red;font-weight: bold;"></span></label>
    					        <input type="text" class="form-control" name="material_name" id="material_name" value="<?php if(isset($_GET['id'])) { echo $row['material_name']; } ?>" placeholder="Material Name" autocomplete='off'>
                            </div>
    					</div>
                        <div class="col-lg-4">              
                            <div class="form-group">
                                <label for="uom">Unit Of Measurement</label>
                                <select name="uom" id="uom" class="form-control">
                                    <?php
                                if(isset($_GET['id'])) { // Only for Update Purpose

                                $unit=mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id` = ".$_GET['id']);
                                $getunit = mysqli_fetch_object($unit);

                                echo '<option value="'. $getunit->uom . '">' . $getunit->uom .'</option>';
                                }
                                ?>
                                    <option value="">Select Unit</option>
                                    <option value="KG">KG</option>
                                    <option value="Nos">Nos</option>
                                    <option value="Mtr">Mtr</option>
                                    <option value="Ltr">Ltr</option>
                                    <option value="Set">Set</option>
                                    <option value="Bag">Bag</option>
                                    <option value="Pcs">Pcs</option>
                                    <option value="Ft">Ft</option>
                                    <option value="Roll">Roll</option>
									<option value="Cum">Cum</option>
                                    <option value="Sqft">Sqft</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">              
                            <div class="form-group">
                                <label for="hsn_code">HSN Code</label>
                                <input type="text" class="form-control" name="hsn_code" id="hsn_code" value="<?php if(isset($_GET['id'])) { echo $row['hsn_code']; } ?>" placeholder="HSN Code" autocomplete='off'>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="lpp">Last Purchased Price</label>
                                <input type="text" class="form-control" name="lpp" id="lpp" value="<?php if(isset($_GET['id'])) { echo $row['lpp']; } ?>" placeholder="Last Purchased Price" autocomplete='off'>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="lpd">Last Purchased Date</label>
                                <input type="date" class="form-control" name="lpd" id="lpd" value="<?php if(isset($_GET['id'])) { echo $row['lpd']; } ?>" placeholder="Last Purchased Date" autocomplete='off' style="line-height: 16px;">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="lpv">Last Purchased Vendor</label>
                                <input type="text" class="form-control" name="lpv" id="lpv" value="<?php if(isset($_GET['id'])) { echo $row['lpv']; } ?>" placeholder="Last Purchased Vendor" autocomplete='off'>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">

                        <?php if ((isset($_GET['id'])) && (($row['subgroup_id']) != '')){?>
                        <div class="col-lg-3" id="subgroup_view">  
                        <?php }else{?>    
                            <div class="col-lg-3" id="subgroup_view"> 
                            <?php }?>
                            <div class="form-group">
                                <label for="lpv">Sub Group</label>
                                <select name="subgroup_id" id="subgroup_id" class="form-control" onchange="sub_group_action()">
                     <?php

                            if (isset($_GET['id'])){


                                $fetch1 = mysqli_query($con,"SELECT * FROM `prj_material` where `id`=".$id);
                                $row1 = mysqli_fetch_array($fetch1); 
                            if(($row1['subgroup_id']) != ''){
                                if(($row1['subgroup_id']) == 'Primary'){
                                    echo "<option value='Primary'>Primary</option>";
                                }else{
                                    $fetch1 = mysqli_query($con,"SELECT * FROM `prj_subgroup` where `id`=".$row1['subgroup_id']);
                                    $row1 = mysqli_fetch_array($fetch1); 
                                
                                
                                  echo "<option value='".$row1['id']."'>".$row1['name']."</option>";
                                
                                }
                            }


                            }
                            ?>
                        <option value="">Select Sub Group</option>
                        <option value="Primary">Primary</option>
                        <?php 

                        $sqll = mysqli_query($con,"select * from `prj_subgroup` where status='2'") or die(mysqli_error($con));

                        while($rr = mysqli_fetch_object($sqll)){

                        $ids = $rr->id;

                        $name = $rr->name;

                        ?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php	

                        } ?>

                        </select>
                            </div>
                        </div>

                        <?php if ((isset($_GET['id'])) && (($row['group_id']) != '')){?>
                        <div class="col-lg-3" id="group_view">  
                        <?php }else{?>    
                            <div class="col-lg-3" id="group_view" style="display: none;"> 
                            <?php }?>
                            <div class="form-group">
                                <label for="lpv">Group</label>
                                <select name="group_id" id="group_id" class="form-control" onchange="group_action()">
                        <?php

                            if (isset($_GET['id'])){

                                $fetch1 = mysqli_query($con,"SELECT * FROM `prj_material` where `id`=".$id);
                                $row1 = mysqli_fetch_array($fetch1); 
                            if(($row1['group_id']) != ''){
                                if(($row1['group_id']) == 'Primary'){
                                    echo "<option value='Primary'>Primary</option>";
                                }else{
                                    $fetch1 = mysqli_query($con,"SELECT * FROM `prj_group` where `id`=".$row1['group_id']);
                                    $row1 = mysqli_fetch_array($fetch1); 
                                
                                
                                  echo "<option value='".$row1['id']."'>".$row1['name']."</option>";
                                
                                }
                            }
                            }

                     ?>
                        <option value="">Select Group</option>
                        <option value="Primary">Primary</option>
                        <?php 

                        $sqll = mysqli_query($con,"select * from `prj_group` where status='2'") or die(mysqli_error($con));

                        while($rr = mysqli_fetch_object($sqll)){

                        $ids = $rr->id;

                        $name = $rr->name;

                        ?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php	

                        } ?>

                        </select>
                            </div>
                        </div>

                        <?php if ((isset($_GET['id'])) && (($row['subcategory_id']) != '')){?>
                        <div class="col-lg-3" id="subcategory_view">  
                        <?php }else{?>    
                            <div class="col-lg-3" id="subcategory_view" style="display: none;"> 
                            <?php }?>
                            <div class="form-group">
                                <label for="lpv">Select Sub category</label>
                                <select name="sub_category" id="sub_category" class="form-control" onchange="sub_category_action()">
                          
                                <?php

                                if (isset($_GET['id'])){

                                    if(($row['subcategory_id']) == 'Primary'){
                                        echo "<option value='Primary'>Primary</option>";
                                    }else{
                                        $fetch1 = mysqli_query($con,"SELECT * FROM `prj_subcategory` where `id`=".$row['subcategory_id']);
                                        $row1 = mysqli_fetch_array($fetch1); 


                                  echo "<option value='".$row1['id']."'>".$row1['name']."</option>";
                                    
                                    }
                                }

                         ?>

                     
                               
                    <option value="">Select Sub Category</option>
                    <option value="Primary">Primary</option>
                    <?php 

                    $sqll = mysqli_query($con,"select * from `prj_subcategory` where status='2'") or die(mysqli_error($con));

                    while($rr = mysqli_fetch_object($sqll)){

                    $ids = $rr->id;

                    $name = $rr->name;

                    ?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php    

                    } ?>



</select>
           </div>
                        </div>
                        <?php if ((isset($_GET['id'])) && (($row['category_id']) != '')){?>
                        <div class="col-lg-3" id="category_view">  
                        <?php }else{?>    
                            <div class="col-lg-3" id="category_view" style="display: none;"> 
                            <?php }?>
                            <div class="form-group">
                                <label for="lpv">Category</label>
                                <select name="category_id" id="category_id" class="form-control" onchange="category_action()">
                                <?php

if (isset($_GET['id'])){

    $fetch1 = mysqli_query($con,"SELECT * FROM `prj_material` where `id`=".$id);
    $row1 = mysqli_fetch_array($fetch1); 
if(($row1['category_id']) != ''){
    if(($row1['category_id']) == 'Primary'){
        //echo "<option value='Primary'>Primary</option>";
    }else{
        $fetch1 = mysqli_query($con,"SELECT * FROM `prj_category` where `id`=".$row1['category_id']);
        $row1 = mysqli_fetch_array($fetch1); 
    
    
      echo "<option value='".$row1['id']."'>".$row1['name']."</option>";
    
    }
}

}
?>
<option value="">Select Category</option>
<!-- <option value="Primary">Primary</option> -->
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
                    </div>
                    <div class="col-lg-12">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="lpp">Code</label>
                                <textarea class="form-control" name="code" id="code" rows="1" placeholder="Code" readonly style="resize: none; readonly"><?php if(isset($_GET['id'])) { echo $row['code']; } ?></textarea>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="lpv">Comment</label>
                                <textarea class="form-control" name="comment" id="comment" rows="4"  placeholder="Comment" autocomplete='off' style="resize: none;"><?php if(isset($_GET['id'])) { echo $row['comment']; } ?></textarea>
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

var sub_category = $('#sub_category').val();
if(sub_category != 'Primary'){
 
  $.ajax({

	url:"addmaterial_ajax.php",

	data:{sub_category : sub_category },

	type:'POST',

	success:function(response) {
		var resp = $.trim(response);    
        // let data = JSON.parse(resp);

        var stringLength = resp.length;
        var last = resp.charAt(stringLength - 1);
        var number = parseInt(last);
        var addnumber = number + 1;
        var code = resp.slice(0, -1) + addnumber;
        document.getElementById("code").innerHTML = code;
        document.getElementById("category_view").style.display = 'none';
        //document.getElementById("subgroup_view").style.display = 'none';
       // document.getElementById("group_view").style.display = 'none';
       document.getElementById("category_id").value= '' ;
        //document.getElementById("subgroup_id").value= '' ;
        //document.getElementById("group_id").value= '' ;
        document.getElementById("code").readOnly = true;
    }
  });
   
}else{
        document.getElementById("category_view").style.display = 'block';
        document.getElementById("code").innerHTML = '';
        document.getElementById("code").readOnly = true;
    }            

        } 

  function category_action() {

var category_id = $('#category_id').val();
if(category_id != 'Primary'){
 
  $.ajax({

	url:"addmaterial_ajax2.php",

	data:{category_id : category_id },

	type:'POST',

	success:function(response) {
		var resp = $.trim(response);    
        // let data = JSON.parse(resp);        
        var stringLength = resp.length;
        var last = resp.charAt(stringLength - 1);
        var number = parseInt(last);
        var addnumber = number + 1;
        var code = resp.slice(0, -1) + addnumber;
        document.getElementById("code").innerHTML = code;
        //document.getElementById("subgroup_view").style.display = 'none';
        //document.getElementById("group_view").style.display = 'none';
        // document.getElementById("subgroup_id").value= '' ;
        //document.getElementById("group_id").value= '' ;
        document.getElementById("code").readOnly = true;

    }
  });
   
}else{
        document.getElementById("subgroup_view").style.display = 'block';
        document.getElementById("code").innerHTML = '';
        document.getElementById("code").readOnly = false;
    }            

  } 

function sub_group_action() {

var subgroup_id = $('#subgroup_id').val();


if(subgroup_id != 'Primary'){
 
  $.ajax({

	url:"addmaterial_ajax3.php",

	data:{subgroup_id : subgroup_id },

	type:'POST',

	success:function(response) {
		var resp = $.trim(response);    
        // let data = JSON.parse(resp);
      
        var stringLength = resp.length;
        var last = resp.charAt(stringLength - 1);
        var number = parseInt(last);
        var addnumber = number + 1;
        var code = resp.slice(0, -1) + addnumber;
        document.getElementById("code").innerHTML = code;
        document.getElementById("category_view").style.display = 'none';
        document.getElementById("subcategory_view").style.display = 'none';
        document.getElementById("group_view").style.display = 'none';
        document.getElementById("group_id").value= '' ;
        document.getElementById("category_id").value= '' ;
        document.getElementById("sub_category").value= '' ;
        document.getElementById("code").readOnly = true;
    }
  });
   
}else{
        document.getElementById("group_view").style.display = 'block';
        document.getElementById("code").innerHTML = '';
        document.getElementById("code").readOnly = true;
    }            

        } 

function group_action() {

var group_id = $('#group_id').val();
if(group_id != 'Primary'){
 
  $.ajax({

	url:"addmaterial_ajax4.php",

	data:{group_id : group_id },

	type:'POST',

	success:function(response) {
		var resp = $.trim(response);    
        // let data = JSON.parse(resp);
        var stringLength = resp.length;
        var last = resp.charAt(stringLength - 1);
        var number = parseInt(last);
        var addnumber = number + 1;
        var code = resp.slice(0, -1) + addnumber;
        document.getElementById("category_view").style.display = 'none';
        document.getElementById("subcategory_view").style.display = 'none';
        document.getElementById("code").innerHTML = code;
        document.getElementById("category_id").value= '' ;
        document.getElementById("sub_category").value= '' ;
        document.getElementById("code").readOnly = true;
    }
  });
   
}else{
        document.getElementById("code").innerHTML = '';
        document.getElementById("code").readOnly = true;
        document.getElementById("subcategory_view").style.display = 'block';
    }            

        } 
</script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
