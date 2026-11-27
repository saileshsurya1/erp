<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: mchinarytools.php <self page name>
# About Page: This page is used to add machine & tools needed for a project.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-01-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-11

# Linked Page(s): 
# Database Tables: prj_machinary_tools

-->

<?php

$cdt = date('Y-m-d');


if(isset($_GET['id']))
{
$idds = $_GET['id'];

}
              //id	order_id	typ	usedbm	toolss	uom	qty	urat	amnt	toolspecf	uniqid	cdt	stat
if(isset($_POST['toolssbmt'])) // Add query
{

	$id = $_GET['id'];
	$created_on = date('Y-m-d H:i:s');
	$random = rand(100000,999999);
	
		$pnms = $_POST['pnms'];
		$spnms = $_POST['spnms'];

	$typs = count($_POST['typ']);

	for ($i=0; $i <$typs ; $i++) { 
		$typ = $_POST['typ'][$i];
		$usedbm = $_POST['usedbm'][$i];
		$toolss = $_POST['toolss'][$i];
		$uom = $_POST['uom'][$i];
		$qty = $_POST['qty'][$i];
		$urat = $_POST['urat'][$i];
		$amnt = $_POST['amnt'][$i];
		$toolspecf = $_POST['toolspecf'][$i];
		

		
		
		
		//$sqls = mysqli_query($con,"select * from prj_machinary_tools where typ='$typ' and usedbm='$usedbm' and toolss='$toolss'") or die(mysqli_error($con));
		//$cnt = mysqli_num_rows($sqls);
		
		//if($cnt > '0')
		//{
			//$msgs="Already exist ...........";
		//}
		//else
		//{
			$query = "INSERT INTO `prj_machinary_tools` (`order_id`, `prj_id`, `sub_prj_id`, `typ`, `usedbm`, `toolss`,`uom`,`qty`,`urat`, `amnt`, `toolspecf`, `uniqid`, `cdt`, `stat`)
			VALUES ('$idds', '$pnms', '$spnms', '$typ', '$usedbm' , '$toolss', '$uom','$qty' ,'$urat', '$amnt' ,'$toolspecf', '$random', '$cdt', '1')";

			$sql = mysqli_query($con , $query);
		//}
	}


	if ($sql) {
		$msg="Machinery/Tools Assigned Successfully.";
		
		
		//header( "refresh:3;url=view_orders.php" );
	}
}
?>

<?php

if(isset($_POST['uptoolssbmt'])) // Add query
{

	$delete1 = mysqli_query($con, "DELETE FROM `prj_machinary_tools` WHERE `order_id` = '$_GET[mid]'");


	
	$created_on = date('Y-m-d H:i:s');
	$random = $_POST['uniid'];
	
	$pnms = $_POST['pnms'];
	$spnms = $_POST['spnms'];

	$typs = count($_POST['typ']);

	for ($i=0; $i <$typs ; $i++) { 
		$typ = $_POST['typ'][$i];
		$usedbm = $_POST['usedbm'][$i];
		$toolss = $_POST['toolss'][$i];
		$uom = $_POST['uom'][$i];
		$qty = $_POST['qty'][$i];
		$urat = $_POST['urat'][$i];
		$amnt = $_POST['amnt'][$i];
		$toolspecf = $_POST['toolspecf'][$i];
		


		
		$query = "INSERT INTO `prj_machinary_tools` (`order_id`, `prj_id`, `sub_prj_id`, `typ`, `usedbm`, `toolss`,`uom`,`qty`,`urat`, `amnt`, `toolspecf`, `uniqid`, `cdt`, `stat`)
			VALUES ('$_GET[mid]', '$pnms', '$spnms', '$typ', '$usedbm' , '$toolss', '$uom','$qty' ,'$urat', '$amnt' ,'$toolspecf', '$random', '$cdt', '1')";

			$sql = mysqli_query($con , $query);
	}


	if ($sql) {
		$msg="Vendor Assignment Updated Successfully.";
	}
}
if(isset($_GET['id']))
{
	$prd = $_GET['id'];
}
else
{
	$prd = $_GET['mid'];
}






if(isset($_GET['id']))
{
$pr_ides = $_GET['id'];
$sqll = mysqli_query($con,"select project_name from prj_order where id='$pr_ides'") or die(mysqli_error($con));
}
if(isset($_GET['mid']))
{
$midss = $_GET['mid'];
$sqll = mysqli_query($con,"select project_name from prj_order where id='$midss'") or die(mysqli_error($con));
$fdta = mysqli_query($con,"select * from prj_machinary_tools where order_id='$midss'") or die(mysqli_error($con));
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Machinary/Tools :"; } else { echo "Machinary/Tools :" ;} ?>  Suryam Group</title>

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
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
		</style>

		<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
		
		<!-- Calendar -->
		<script type="text/javascript" src="../../calendar/datepicker.js"></script>
		<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
		<!-- //Calendar -->
		<style>
/* The container */
.container {
  display: block;
  position: relative;
  padding-left: 35px;
  margin-bottom: 12px;
  cursor: pointer;
  font-size: 22px;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}

/* Hide the browser's default radio button */
.container input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
}

/* Create a custom radio button */
.checkmark {
  position: absolute;
  top: 0;
  left: 0;
  height: 25px;
  width: 25px;
  background-color: #eee;
  border-radius: 50%;
}

/* On mouse-over, add a grey background color */
.container:hover input ~ .checkmark {
  background-color: #ccc;
}

/* When the radio button is checked, add a blue background */
.container input:checked ~ .checkmark {
  background-color: #2196F3;
}

/* Create the indicator (the dot/circle - hidden when not checked) */
.checkmark:after {
  content: "";
  position: absolute;
  display: none;
}

/* Show the indicator (dot/circle) when checked */
.container input:checked ~ .checkmark:after {
  display: block;
}

/* Style the indicator (dot/circle) */
.container .checkmark:after {
 	top: 9px;
	left: 9px;
	width: 8px;
	height: 8px;
	border-radius: 50%;
	background: white;
}
</style>
				
		<!--Clock-->
		<script src="../../js/clock.js" type="text/javascript"></script>
		<!--//Clock-->
		<script>
			$(document).ready(function() { 
			  startclock ();
			})
		</script>
		
<script>
   /* if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }*/

	
	/*function deltool(valuee,oval)
	{
		$('#del').load('delete_itm.php?valid='+valuee+'&oval='+oval).fadeIn('fast');
	}*/
</script>

<?php
	if(!isset($_GET['mid'])){
	$uni = $_GET['id'];
	$new1 = "SELECT y.`spname`,y.`id` as spid FROM `prj_order` x, `prj_order_details` z, `prj_subproject` y WHERE x.`id` = '$uni' AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = y.`id` AND x.`status` ='1' ";
	$ress1 = mysqli_query($con,$new1);
	$rows1 = mysqli_fetch_object($ress1);
	$spid = $rows1->spid; 

	$sqll = mysqli_query($con,"SELECT x.`id`,x.`sub_bms` FROM `prj_sub_bms` x, `prj_order` y WHERE y.`id` = $prd AND y.`project_name` = x.`project_id` AND FIND_IN_SET($spid,x.`sproject_id`) ") or die(mysqli_error($con));
}

if(isset($_GET['mid'])){
	$uni = $_GET['mid'];
	$new1 = "SELECT y.`spname`,y.`id` as spid FROM `prj_order` x, `prj_order_details` z, `prj_subproject` y WHERE x.`id` = '$uni' AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = y.`id` AND x.`status` ='1' ";
	$ress1 = mysqli_query($con,$new1);
	$rows1 = mysqli_fetch_object($ress1);
	$spid = $rows1->spid; 

	$sqll = mysqli_query($con,"SELECT x.`id`,x.`sub_bms` FROM `prj_sub_bms` x, `prj_order` y WHERE y.`id` = $prd AND y.`project_name` = x.`project_id` AND FIND_IN_SET($spid,x.`sproject_id`) ") or die(mysqli_error($con));
}
?>
<script>
	$(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".fieldVendor"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
		
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
          
           $(wrapper).append('<br><div class="col-lg-12 append"><div class="col-lg-2"><div class="form-group"><label for="vendor_rate">Type</label><select name="typ[]" id="typ" required class="form-control"><option value="">---Select---</option><option value="1">Vendor Scope</option><option value="2">Surya Scope</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="vendor_rate">Used for BM(Work)</label><select name="usedbm[]" id="usedbm" required class="form-control"><option value="">---Select---</option><?php while($ro = mysqli_fetch_object($sqll)){ ?><option value="<?php echo $ro->id; ?>"><?php echo $ro->sub_bms; ?></option><?php } ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="vendor_rate">Machinery/Tools Name</label><select name="toolss[]" id="toolss" required class="form-control"><option value="">---Select---</option><?php $sql2 = mysqli_query($con,"select id,toolname from prj_tool where id>'0'") or die(mysqli_error($con));while($ro2 = mysqli_fetch_array($sql2)){$tlid = $ro2['id'];$tlnm = $ro2['toolname'];?><option value="<?php echo $tlid;?>"><?php echo $tlnm; ?></option><?php } ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="vendor_rate">UOM</label><input type="text" name="uom[]" id="uom" required class="form-control"></div></div><div class="col-lg-1"><div class="form-group"><label for="vendor_rate">Quantity</label><input type="text" name="qty[]" id="qty" onkeyup="getValues()" required class="form-control" placeholder="*Only number" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></div></div><div class="col-lg-1"><div class="form-group"><label for="vendor_rate">Unit</label><input type="text" name="urat[]"  id="urat" onkeyup="getValues()" class="form-control" placeholder="*Only number" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></div></div><div class="col-lg-2"><div class="form-group"><label for="vendor_rate">Amount</label><input type="text" name="amnt[]" required id="amnt" readonly class="form-control" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></div></div><div class="col-lg-6"><div class="form-group"><label for="vendor_rate">Machinery/Tools Specs</label><textarea required name="toolspecf[]" id="toolspecf" class="form-control"></textarea></div></div><button id="remove_field" class="btn btn-xs btn-danger" style="margin-top: 25px;">X</button></div>'); 
		}
		
		else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}



		y++;	
		
	
    });
	

   
    $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('.append').remove(); x--;
    });
});
	
</script>
<!-- <script type="text/javascript">
    function EnableDisableTextBox(ddlModels) {
		var max_fields      = 100;
		var x = 1; 
        	
        if(x < max_fields){
			 x++; 
			 var selectedValue = ddlModels.options[ddlModels.selectedIndex'+'x].value;
			 	if(selectedValue == 1)
				{
					 document.getElementById("urat"+x).disabled='true';
					 document.getElementById("amnt"+x).disabled='true';
				}
				else
				{
					  document.getElementById("urat"+x).disabled='';
					  document.getElementById("amnt"+x).disabled='';
				}
		}
		
	

    } 
</script> -->
<script>
	// Form Validation
	$(document).ready(function(){
		//typ	usedbm	toolss	uom	qty	urat	amnt	toolspecf
	$("#toolssbmt").click(function(){
		
	var typ = $("#typ").val();
	var usedbm = $("#usedbm").val();
	var toolss = $("#toolss").val();
	var uom = $("#uom").val();
	var qty = $("#qty").val();
	var urat = $("#urat").val();
	var amnt = $("#amnt").val();
	var toolspecf = $("#toolspecf").val();

	if( typ ==''){
	$("#typ").css("border","2px solid #ec1313");
	alert("Select Type............");
	$("#typ").focus();
	return false;
	}
	else if( usedbm ==''){
	$('#typ').css("border","1px solid #D3D3D3");

	$("#usedbm").css("border","2px solid #ec1313");
	alert("Select Used for BM..........");
	$("#usedbm").focus();
	return false;
	}
	else if( toolss ==''){
	$('#typ,#usedbm').css("border","1px solid #D3D3D3");

	$("#toolss").css("border","2px solid #ec1313");
	alert("Select Machinary/Tools name ..........");
	$("#toolss").focus();
	return false;
	}
	else if( uom ==''){
	$('#typ,#usedbm,#toolss').css("border","1px solid #D3D3D3");

	$("#uom").css("border","2px solid #ec1313");
	alert("UOM can't be blank ..........");
	$("#uom").focus();
	return false;
	}
	else if( qty ==''){
	$('#typ,#usedbm,#toolss,#uom').css("border","1px solid #D3D3D3");

	$("#qty").css("border","2px solid #ec1313");
	alert("Quantity can't be blank ..........");
	$("#qty").focus();
	return false;
	}
	else if( typ =='2'){
		if(urat == '')
		{
			$('#typ,#usedbm,#toolss,#uom,#qty').css("border","1px solid #D3D3D3");
			$("#urat").css("border","2px solid #ec1313");
			alert("Enter unit rate ..........");
			$("#urat").focus();
			return false;
		}
		else if(amnt =='')
		{
			$('#typ,#usedbm,#toolss,#uom,#qty,#urat').css("border","1px solid #D3D3D3");
			$("#amnt").css("border","2px solid #ec1313");
			alert("Enter amount ..........");
			$("#amnt").focus();
			return false;
		}
	}
	else if( toolspecf ==''){
	$('#typ,#usedbm,#toolss,#uom,#qty').css("border","1px solid #D3D3D3");

	$("#toolspecf").css("border","2px solid #ec1313");
	alert("Machinary/Tools specification can't be blank ...........");
	$("#toolspecf").focus();
	return false;
	}
	else {
		return true;
	}

	});
	});
	
	function getAmount()
	{
		var qtys = document.getElementById('qty').value;
		if(qtys !="")
		{
			var qty = qtys;
		}
		else
		{
			var qty = "0.00";
		}
		var urats = document.getElementById('urat').value;
		if(urats !="")
		{
			var urat = urats;
		}
		else
		{
			var urat = "0.00";
		}
		var amnts =(qty * urat);
		document.getElementById('amnt').value =  amnts;
	}

</script>

   </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Machinary/Tools :"; } else { echo "Update Machinary/Tools :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>
				
				<span style="float:right;">
					<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span><br><br>

                <?php
				$pnm="";
				$sppnm="";
				
                    if(isset($_GET['id'])) {
                        $pr_ide = $_GET['id'];
						
                        $pque = mysqli_query($con,"SELECT x.project_name, x.unique_id, y.pname, w.sp_name, z.spname from `prj_order` x, `prj_project` y, `prj_order_details` w, `prj_subproject` z where x.id='$pr_ide' and x.project_name = y.id and x.unique_id=w.unique_id and w.sp_name = z.id");
                        while($rr1 = mysqli_fetch_array($pque))
						{
							
								$pnm = $rr1['pname'];	
								$pid = $rr1['project_name'];	
								$spname = $rr1['spname'];	
								$spid = $rr1['sp_name'];	
							
						}
                    }
					   if(isset($_GET['mid'])) {
                        $pr_ides = $_GET['mid'];
                  
						$pque = mysqli_query($con,"SELECT x.project_name, x.unique_id, y.pname, w.sp_name, z.spname from `prj_order` x, `prj_project` y, `prj_order_details` w, `prj_subproject` z where x.id='$pr_ides' and x.project_name = y.id and x.unique_id=w.unique_id and w.sp_name = z.id");
                        while($rr1 = mysqli_fetch_array($pque))
						{
							
								$pnm = $rr1['pname'];	
								$pid = $rr1['project_name'];	
								$spname = $rr1['spname'];	
								$spid = $rr1['sp_name'];	
							
						}
                    }
                ?>
				<?php 
					if(isset($msg)) { echo "<b style=color:#1BDF65;>".$msg."</b>";echo "<br>"; }
					if(isset($msgs)) { echo "<b style=color:#DF321B;>".$msgs."</b>";echo "<br>"; }
				?>
				<form name="form" method="post" class="forms-sample">
				
				<div class="row">
				<div class="col-md-3">
				<label for="vendor_rate">Project name :</label>
				<input type="text" name="pnm" id="pnm" class="form-control" value="<?php echo $pnm; ?>" readonly>
				<input type="hidden" name="pnms" id="pnms" class="form-control" value="<?php echo $pid; ?>">
				</div>
				<div class="col-md-3">
				<label for="vendor_rate">Sub Project name :</label>
				<input type="text" name="spnm" id="spnm" class="form-control" value="<?php echo $spname; ?>" readonly>
				<input type="hidden" name="spnms" id="spnms" class="form-control" value="<?php echo $spid; ?>">
				</div>
				</div><br>
                

                <div class="row">
       
				
				
				
                	<fieldset>
					<div class="fieldVendor">
						<?php if(!isset($_GET['mid'])){?>
						<div class="col-lg-12">
						
						
					    <div class="col-lg-2">
						<div class="form-group">
							<label for="vendor_rate">Type</label>
							<select name="typ[]" id="typ" class="form-control">
							<option value="">---Select---</option>
							<option value="1">Vendor Scope</option>
							<option value="2">Surya Scope</option>
							</select>
							</div>
							</div>
							
							<div class="col-lg-2">
							<div class="form-group">
							<label for="vendor_rate">Used for BM(Work)</label>
							<select name="usedbm[]" id="usedbm" class="form-control">
							<option value="">---Select---</option>
							<?php 
							$sqll = mysqli_query($con,"SELECT x.`id`, x.`sub_bms` FROM `prj_sub_bms` x, `prj_order` y WHERE y.`id` = $pr_ide AND y.`project_name` = x.`project_id` AND FIND_IN_SET('$spid',x.`sproject_id`) ") or die(mysqli_error($con));
							while($ro = mysqli_fetch_object($sqll))
							{
								
								?>
								<option value="<?php echo $ro->id; ?>"><?php echo $ro->sub_bms; ?></option>
								<?php
							}
							?>
							</select>
							</div>
							</div>
							
							<div class="col-lg-2">
							<div class="form-group">
							<label for="vendor_rate">Machinery/Tools Name</label>
							<select name="toolss[]" id="toolss" class="form-control">
							<option value="">---Select---</option>
							<?php 
							$sql2 = mysqli_query($con,"select id,toolname from prj_tool where status='1'") or die(mysqli_error($con));
							while($ro2 = mysqli_fetch_array($sql2))
							{
								$tlid = $ro2['id'];
								$tlnm = $ro2['toolname'];
								
								
								?>
								<option value="<?php echo $tlid;?>"><?php echo $tlnm; ?></option>
								<?php
							}
							?>
							</select>
							</div>
							</div>
							
					
							<div class="col-lg-2">
							<div class="form-group">
							<label for="vendor_rate">UOM</label>
							<input type="text" name="uom[]" id="uom" class="form-control">
							</div>
							</div>
							
							<div class="col-lg-1">
							<div class="form-group">
							<label for="vendor_rate">Quantity</label>
							<input type="text" name="qty[]" id="qty" onkeyup="getValues()" class="form-control" placeholder="*Only number" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-lg-1">
							<div class="form-group">
							<label for="vendor_rate">Unit</label>
							<input type="text" name="urat[]" id="urat" onkeyup="getValues()" class="form-control" placeholder="*Only number" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-lg-2">
							<div class="form-group">
							<label for="vendor_rate">Amount</label>
							<input type="text" name="amnt[]" id="amnt" class="form-control" readonly onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-lg-6">
							<div class="form-group">
							<label for="vendor_rate">Machinery Or Tools Specs</label>
							<textarea name="toolspecf[]" id="toolspecf" class="form-control"></textarea>
							</div>
							</div>
							

							<div class="col-lg-1" style="margin-top: 8px;">
								<div class="form-group" id="addv"><br>
									<button id="addv" class="btn btn-primary btn-xs addv">+</button>
								</div><br>
							</div>
							
						</div>
					<?php } ?>
					<div id="abc"></div>
					<?php if(isset($_GET['mid'])){ ?>
						<div class="col-lg-1" style="margin-top: 8px;">
							<div class="form-group" id="addv"><br>
								<button id="addv" class="btn btn-primary btn-xs addv">+</button>
							</div><br>
						</div>
						<?php
								$midd = $_GET['mid'];
								$sq = mysqli_query($con,"select * from prj_machinary_tools where order_id='$midd' and stat='1'") or die(mysqli_error($con));
								$totcnt = mysqli_num_rows($sq);
							}

							if (isset($_GET['mid'])){
								$m=1;
								for ($i=0; $i<$totcnt; $i++) {
								$result = mysqli_fetch_object($sq);
						?>

						<div class="col-lg-12 append">
							<input type="hidden" name="uniid" id="uniid" value="<?php echo $result->uniqid;  ?>">

	                        <div class="col-lg-2">
							<div class="form-group">
							<label for="vendor_rate">Type</label>
							<select name="typ[]" id="typ" class="form-control">
							<option value="">---Select---</option>
							<option value="1"<?php if($result->typ == '1'){echo 'selected';}?>>Vendor Scope</option>
							<option value="2"<?php if($result->typ == '2'){echo 'selected';}?>>Surya Scope</option>
							</select>
							</div>
							</div>
							
							<div class="col-lg-2">
							<div class="form-group">
							<label for="vendor_rate">Used for BM(Work)</label>
							<select name="usedbm[]" id="usedbm" class="form-control">
							<option value="">---Select---</option>
							<?php
                      //echo "SELECT x.id,x.type_of_work FROM `prj_manpower_tow` x, `prj_order` y WHERE y.id = $midd AND y.project_name = x.project_id"; 							
							$sqllssd = mysqli_query($con,"SELECT x.`id`,x.`sub_bms` FROM `prj_sub_bms` x, `prj_order` y WHERE y.`id` = $midd AND y.`project_name` = x.`project_id` AND FIND_IN_SET('$spid',x.`sproject_id`) ") or die(mysqli_error($con));
							while($rossd = mysqli_fetch_object($sqllssd))
							{			
								?>
								<option value="<?php echo $rossd->id; ?>"<?php if($rossd->id == $result->usedbm){echo 'selected';}?>><?php echo $rossd->sub_bms; ?></option>
								<?php
							}
							?>
							</select>
							</div>
							</div>
							
							<div class="col-lg-2">
							<div class="form-group">
							<label for="vendor_rate">Machinery/Tools Name</label>
							<select name="toolss[]" id="toolss" class="form-control">
							<option value="">---Select---</option>
							<?php 
							$sql2 = mysqli_query($con,"select id,toolname from prj_tool where status='1'") or die(mysqli_error($con));
							while($ro2 = mysqli_fetch_array($sql2))
							{
								$tlid = $ro2['id'];
								$tlnm = $ro2['toolname'];
								
								
								?>
								<option value="<?php echo $tlid;?>"<?php if($result->toolss == $tlid){echo 'selected';}?>><?php echo $tlnm; ?></option>
								<?php
							}
							?>
							</select>
							</div>
							</div>
							
					
							<div class="col-lg-2">
							<div class="form-group">
							<label for="vendor_rate">UOM</label>
							<input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $result->uom; ?>">
							</div>
							</div>
							
							<div class="col-lg-1">
							<div class="form-group">
							<label for="vendor_rate">Quantity</label>
							<input type="text" name="qty[]" id="qty" class="form-control" onkeyup="getValues()" value="<?php echo $result->qty; ?>" placeholder="*Only number" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-lg-1">
							<div class="form-group">
							<label for="vendor_rate">Unit</label>
							<input type="text" name="urat[]" id="urat" onkeyup="getValues()" class="form-control" value="<?php echo $result->urat; ?>" placeholder="*Only number" onkeypress="return event.charCode >= 48 && event.charCode <= 57" onkeyup="getAmount()">
							</div>
							</div>
							
							<div class="col-lg-2">
							<div class="form-group">
							<label for="vendor_rate">Amount</label>
							<input type="text" name="amnt[]" id="amnt" readonly class="form-control" value="<?php echo $result->amnt; ?>" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-lg-6">
							<div class="form-group">
							<label for="vendor_rate">Machinery/Tools Specs</label>
							<textarea name="toolspecf[]" id="toolspecf" class="form-control"><?php echo $result->toolspecf; ?></textarea>
							</div>
							</div>
							
							<?php if($m>1) {?>
								<button id="remove_field" class="btn btn-xs btn-danger remove_field" style="margin-top: 25px;">X</button>
							<?php } ?>
						</div>

	

					<?php $m++; } } ?>
					</div>
				</fieldset><br><br>
				<div class="col-lg-12" style="text-align:right;">
				 <div class="form-group"><br><br>
				 <input type="submit" name="<?php if(isset($_GET['mid'])){echo "uptoolssbmt";} else{echo "toolssbmt";}?>" id="toolssbmt"
				   value="<?php if(isset($_GET['mid'])) { echo "UPDATE"; } else { echo "ASSIGN" ;} ?>" class="btn btn-success" style="float:right;">
				 </div>
				 </div>
				
				 
				 </div>
				 
				  </form>
            </div>
			
			<script>
          
          function getValues() {
            var qty = 0;
            var rate = 0;
            
            var obj = document.getElementsByTagName("input");
            
            for(var i=0; i<obj.length; i++) {
              if(obj[i].name == "qty[]"){ 
                var qty = obj[i].value;
              }

              if(obj[i].name == "urat[]"){
                var rate = obj[i].value;
              }

              
              if(obj[i].name == "amnt[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = (qty*rate).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }
            }
          }
        </script>

       
	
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
