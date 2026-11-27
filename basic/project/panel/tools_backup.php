<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
date_default_timezone_set('Asia/Kolkata');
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
		
		if($typ == '1')
		{
			$urats = "0.00";
			$amnts = "0.00";
		}
		else
		{
			$urats = $urat;
			$amnts = $amnt;	
		}
		
		
		//$sqls = mysqli_query($con,"select * from prj_machinary_tools where typ='$typ' and usedbm='$usedbm' and toolss='$toolss'") or die(mysqli_error($con));
		//$cnt = mysqli_num_rows($sqls);
		
		//if($cnt > '0')
		//{
			//$msgs="Already exist ...........";
		//}
		//else
		//{
			$query = "INSERT INTO `prj_machinary_tools` (`order_id`, `typ`, `usedbm`, `toolss`,`uom`,`qty`,`urat`, `amnt`, `toolspecf`, `uniqid`, `cdt`, `stat`)
			VALUES ('$idds', '$typ', '$usedbm' , '$toolss', '$uom','$qty' ,'$urats', '$amnts' ,'$toolspecf', '$random', '$cdt', '1')";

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


	$id = $_GET['ven_id'];
	$created_on = date('Y-m-d H:i:s');
	$random = $_POST['uniid'];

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
		
		if($typ == '1')
		{
			$urats = "0.00";
			$amnts = "0.00";
		}
		else
		{
			$urats = $urat;
			$amnts = $amnt;	
		}

		
		$query = "INSERT INTO `prj_machinary_tools` (`order_id`, `typ`, `usedbm`, `toolss`,`uom`,`qty`,`urat`, `amnt`, `toolspecf`, `uniqid`, `cdt`, `stat`)
			VALUES ('$_GET[mid]', '$typ', '$usedbm' , '$toolss', '$uom','$qty' ,'$urats', '$amnts' ,'$toolspecf', '$random', '$cdt', '1')";

			$sql = mysqli_query($con , $query);
	}


	if ($sql) {
		$msg="Vendor Assignment Updated Successfully.";
		//header( "refresh:3;url=view_orders.php" );
	}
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
<script>
	$(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $("#vend"); //Fields wrapper
    var add_button      = $("#add"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
		
        if(x < max_fields){ //max input box allowed
            x++; //text box increment

			
           $(wrapper).append('<br><br><div class="row append"><div class="col-md-2"><div class="form-group"><label for="vendor_rate">Type :</label><select name="typ[]" id="typ" required class="form-control"><option value="">---Select---</option><option value="1">Vendor Scope</option><option value="2">Surya Scope</option></select></div></div><div class="col-md-2"><div class="form-group"><label for="vendor_rate">Used for BM(Work)</label><select name="usedbm[]" id="usedbm" required class="form-control"><option value="">---Select---</option><?php while($ro = mysqli_fetch_array($sqll)){$pjid = $ro['project_name'];$sqll = mysqli_query($con,"select id,type_of_work from prj_manpower_tow where id='$pjid'") or die(mysqli_error($con));while($ro = mysqli_fetch_array($sqll)){$tid = $ro['id'];$type_of_works = $ro['type_of_work'];}?><option value="<?php echo $tid; ?>"><?php echo $type_of_works; ?></option><?php } ?></select></div></div><div class="col-md-2"><div class="form-group"><label for="vendor_rate">Machinery Or Tools Name</label><select name="toolss[]" id="toolss" required class="form-control"><option value="">---Select---</option><?php $sql2 = mysqli_query($con,"select id,toolname from prj_tool where id>'0'") or die(mysqli_error($con));while($ro2 = mysqli_fetch_array($sql2)){$tlid = $ro2['id'];$tlnm = $ro2['toolname'];?><option value="<?php echo $tlid;?>"><?php echo $tlnm; ?></option><?php } ?></select></div></div><div class="col-md-2"><div class="form-group"><label for="vendor_rate">UOM</label><input type="text" name="uom[]" id="uom" required class="form-control" placeholder="** Only support number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57"></div></div><div class="col-md-1"><div class="form-group"><label for="vendor_rate">Quantity</label><input type="text" name="qty[]" id="qty" required class="form-control" placeholder="** Only number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57"></div></div><div class="col-md-1"><div class="form-group"><label for="vendor_rate">Unit Rate</label><input type="text" name="urat[]" id="urat" class="form-control" placeholder="** Only number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57"></div></div><div class="col-md-2"><div class="form-group"><label for="vendor_rate">Amount</label><input type="text" name="amnt[]" required id="amnt" class="form-control" placeholder="** Only number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57"></div></div><div class="col-md-6"><div class="form-group"><label for="vendor_rate">Machinery Or Tools Specs</label><textarea required name="toolspecf[]" id="toolspecf" class="form-control"></textarea></div></div><button id="remove_field" class="btn btn-xs btn-danger" style="margin-top: 25px;">X</button></div>'); 
		  
		}else{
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
<script type="text/javascript">
   /* function EnableDisableTextBox(ddlModels) {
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
		
	

    } */
</script>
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
	/*else if( typ =='2'){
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
	}*/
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Machinary/Tools :"; } else { echo "Machinary/Tools :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>

                <?php
				$pnm="";
				$sppnm="";
				
                    if(isset($_GET['id'])) {
                        $pr_ide = $_GET['id'];
                        $pque = mysqli_query($con,"SELECT project_name,unique_id from prj_order where id='$pr_ide'");
                        while($prjct_nm = mysqli_fetch_array($pque))
						{
							$pnmid = $prjct_nm['project_name'];
							$uid = $prjct_nm['unique_id'];
							
							$pque2 = mysqli_query($con,"SELECT pname from prj_project where id='$pnmid'");
							while($rr1 = mysqli_fetch_array($pque2))
							{
								$pnm = $rr1['pname'];	
							}	
						}
						$pque1 = mysqli_query($con,"SELECT sp_name from prj_order_details where unique_id='$uid'");
						while($rr = mysqli_fetch_array($pque1))
						{
							$sp_name = $rr['sp_name'];	
							
							$pque3 = mysqli_query($con,"SELECT spname from prj_subproject where id='$sp_name'");
							while($rr1 = mysqli_fetch_array($pque3))
							{
								$sppnm = $rr1['spname'];	
							}
							
						}
                    }
					   if(isset($_GET['mid'])) {
                        $pr_ides = $_GET['mid'];
                        $pques = mysqli_query($con,"SELECT project_name,unique_id from prj_order where id='$pr_ides'");
                        while($prjct_nms = mysqli_fetch_array($pques))
						{
							$pnmid = $prjct_nms['project_name'];
							$uids = $prjct_nms['unique_id'];
							
							$pques2 = mysqli_query($con,"SELECT pname from prj_project where id='$pnmid'");
							while($rr1s = mysqli_fetch_array($pques2))
							{
								$pnm = $rr1s['pname'];	
							}	
						}
						$pques1 = mysqli_query($con,"SELECT sp_name from prj_order_details where unique_id='$uids'");
						while($rrs = mysqli_fetch_array($pques1))
						{
							$sp_names = $rrs['sp_name'];	
							
							$pques3 = mysqli_query($con,"SELECT spname from prj_subproject where id='$sp_names'");
							while($rrs1 = mysqli_fetch_array($pques3))
							{
								$sppnm = $rrs1['spname'];	
							}
							
						}
                    }
                ?>
				<?php 
					if(isset($msg)) { echo "<b style=color:#1BDF65;>".$msg."</b>";echo "<br>"; }
					if(isset($msgs)) { echo "<b style=color:#DF321B;>".$msgs."</b>";echo "<br>"; }
				?>
                

                <div class="row">
       
				
				<span style="float:right;">
					<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span><br><br>
				<form name="form" method="post" class="forms-sample">
				
				<div class="row">
				<div class="col-md-3">
				<label for="vendor_rate">Project name :</label>
				<input type="text" name="pnm" id="pnm" class="form-control" value="<?php echo $pnm; ?>" readonly>
				</div>
				<div class="col-md-3">
				<label for="vendor_rate">Sub Project name :</label>
				<input type="text" name="spnm" id="spnm" class="form-control" value="<?php echo $sppnm; ?>" readonly>
				</div>
				</div><br>
					
				<?php
				if(!isset($_GET['mid']))
				{
				?>
				
							<div class="row append">
							
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">Type :</label>
							<select name="typ[]" id="typ" class="form-control">
							<option value="">---Select---</option>
							<option value="1">Vendor Scope</option>
							<option value="2">Surya Scope</option>
							</select>
							</div>
							</div>
							
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">Used for BM(Work) :</label>
							<select name="usedbm[]" id="usedbm" class="form-control">
							<option value="">---Select---</option>
							<?php 
							$sqll = mysqli_query($con,"select project_name from prj_order where id='$pr_ide'") or die(mysqli_error($con));
							while($ro = mysqli_fetch_array($sqll))
							{
								$pjid = $ro['project_name'];
								
								$sqll = mysqli_query($con,"select id,type_of_work from prj_manpower_tow where id='$pjid'") or die(mysqli_error($con));
								while($ro = mysqli_fetch_array($sqll))
								{
									$tid = $ro['id'];
									$type_of_works = $ro['type_of_work'];
								}
								
								?>
								<option value="<?php echo $tid; ?>"><?php echo $type_of_works; ?></option>
								<?php
							}
							?>
							</select>
							</div>
							</div>
							
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">Machinery Or Tools Name :</label>
							<select name="toolss[]" id="toolss" class="form-control">
							<option value="">---Select---</option>
							<?php 
							$sql2 = mysqli_query($con,"select id,toolname from prj_tool where id>'0'") or die(mysqli_error($con));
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
							
					
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">UOM :</label>
							<input type="text" name="uom[]" id="uom" class="form-control">
							</div>
							</div>
							
							<div class="col-md-1">
							<div class="form-group">
							<label for="vendor_rate">Quantity :</label>
							<input type="text" name="qty[]" id="qty" class="form-control" placeholder="** Only number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-md-1">
							<div class="form-group">
							<label for="vendor_rate">Unit Rate :</label>
							<input type="text" name="urat[]" id="urat" class="form-control" placeholder="** Only number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57" onblur="getAmount()">
							</div>
							</div>
							
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">Amount :</label>
							<input type="text" name="amnt[]" id="amnt" class="form-control" placeholder="** Only number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-md-6">
							<div class="form-group">
							<label for="vendor_rate">Machinery Or Tools Specs :</label>
							<textarea name="toolspecf[]" id="toolspecf" class="form-control"></textarea>
							</div>
							</div>
							
							<div class="col-md-2">
							<div class="form-group"><br><br>
							<input type="button" name="add" id="add" class="btn btn-info" value="+">
							</div>
							</div>
							
							</div>
							<div id="vend"></div>
				<?php 
				}
				
				?>
				<?php 
				if(isset($_GET['mid'])){
				?>
				
				    <div class="row">
					<div class="col-md-2">
							<div class="form-group"><br><br>
							<button type="button" name="add" id="add" class="btn btn-info">+</button>
							</div>
							</div>
							</div>
				
				<?php 
				$midd = $_GET['mid'];
				$sq = mysqli_query($con,"select * from prj_machinary_tools where order_id='$midd' and stat='1'") or die(mysqli_error($con));
				$totcnt = mysqli_num_rows($sq);
				 
				?>
                <?php 
				$m=1;
				for($i = 1; $i<=$totcnt; $i++)
				{
					$result = mysqli_fetch_object($sq);
					?>
					<input type="hidden" name="uniid" id="uniid" value="<?php echo $result->uniqid;  ?>">
					
					
						<div class="row append">
							
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">Type :</label>
							<select name="typ[]" id="typ" class="form-control">
							<option value="">---Select---</option>
							<option value="1"<?php if($result->typ == '1'){echo 'selected';}?>>Vendor Scope</option>
							<option value="2"<?php if($result->typ == '2'){echo 'selected';}?>>Surya Scope</option>
							</select>
							</div>
							</div>
							
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">Used for BM(Work) :</label>
							<select name="usedbm[]" id="usedbm" class="form-control">
							<option value="">---Select---</option>
							<?php 
							$sqllssd = mysqli_query($con,"select project_name from prj_order where id='$midd'") or die(mysqli_error($con));
							while($rossd = mysqli_fetch_array($sqllssd))
							{
								$pjidssd = $rossd['project_name'];
								
								$sqllss = mysqli_query($con,"select id,type_of_work from prj_manpower_tow where id='$pjidssd'") or die(mysqli_error($con));
								while($ross = mysqli_fetch_array($sqllss))
								{
									$tids = $ross['id'];
									$type_of_workss = $ross['type_of_work'];
								}
								
								?>
								<option value="<?php echo $tids; ?>"<?php if($tids == $result->usedbm){echo 'selected';}?>><?php echo $type_of_workss; ?></option>
								<?php
							}
							?>
							</select>
							</div>
							</div>
							
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">Machinery Or Tools Name :</label>
							<select name="toolss[]" id="toolss" class="form-control">
							<option value="">---Select---</option>
							<?php 
							$sql2 = mysqli_query($con,"select id,toolname from prj_tool where id>'0'") or die(mysqli_error($con));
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
							
					
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">UOM :</label>
							<input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $result->uom; ?>">
							</div>
							</div>
							
							<div class="col-md-1">
							<div class="form-group">
							<label for="vendor_rate">Quantity :</label>
							<input type="text" name="qty[]" id="qty" class="form-control" value="<?php echo $result->qty; ?>" placeholder="** Only number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-md-1">
							<div class="form-group">
							<label for="vendor_rate">Unit Rate :</label>
							<input type="text" name="urat[]" id="urat" class="form-control" value="<?php echo $result->urat; ?>" placeholder="** Only number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57" onkeyup="getAmount()">
							</div>
							</div>
							
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">Amount :</label>
							<input type="text" name="amnt[]" id="amnt" class="form-control" value="<?php echo $result->amnt; ?>" placeholder="** Only number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-md-6">
							<div class="form-group">
							<label for="vendor_rate">Machinery Or Tools Specs :</label>
							<textarea name="toolspecf[]" id="toolspecf" class="form-control"><?php echo $result->toolspecf; ?></textarea>
							</div>
							</div>
							
							
							
							<?php if($m>1) {
									?>
									<button id="remove_field" class="btn btn-xs btn-danger" style="margin-top: 25px;">X</button>
									<?php
							 }
							 ?>
							 
							</div>
							
					<?php
					$m++;
				}
				?>
				<div id="vend"></div>
				
				<?php
				}
				?>
				
				
				 <!-- //Body Ends Here -->    	
                
                <!-- /.row -->
				 <div class="row">
				 <div class="col-md-12" style="text-align:right;">
				 <div class="form-group"><br><br>
				 <input type="submit" name="<?php if(isset($_GET['mid'])){echo "uptoolssbmt";} else{echo "toolssbmt";}?>" id="toolssbmt"
				   value="<?php if(isset($_GET['mid'])) { echo "UPDATE"; } else { echo "ASSIGN" ;} ?>" class="btn btn-success" style="float:right;">
				 </div>
				 </div>
				 </div>
				 
				 
				 
				 
				 
				 
				 
				 
				 
				 
				 
				 </form>
				 
				 </div>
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
