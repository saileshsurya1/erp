<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<script>
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>
<?php
if(isset($_POST['salmstr'])){
$grade = $_POST['grade'];
$des = 	$_POST['des'];
$basic = $_POST['basic_val'];
$hra =  $_POST['hra_val'];
$ca =  $_POST['ca_val'];
$ma =   $_POST['ma_val'];
$total = $_POST['total_val'];
$creation_date = date('Y-m-d H:i:s');
$unique_id = date("Ymdhis");
	//echo "xyz";
$grd =count($grade);
//echo $grd;

	for($j=0; $j<$grd; $j++)

	{

		$grd_nm = mysqli_real_escape_string($con,$grade[$j]);
		$des_nm = mysqli_real_escape_string($con,$des[$j]);
		$basic_nm = mysqli_real_escape_string($con,$basic[$j]);
		$hra_nm = mysqli_real_escape_string($con,$hra[$j]);
		$ca_nm = mysqli_real_escape_string($con,$ca[$j]);
		$ma_nm = mysqli_real_escape_string($con,$ma[$j]);
		$total_nm = mysqli_real_escape_string($con,$total[$j]);

		$insc = mysqli_query($con , "INSERT INTO  hr_mstr_sal_component(grade,description,basic,hra,ca,ma,total,created_on,status,unique_id) VALUES('$grd_nm','$des_nm', '$basic_nm', '$hra_nm', '$ca_nm', '$ma_nm', '$total_nm', '$creation_date', '1', '$unique_id')");
		
		//echo "INSERT INTO  hr_mstr_sal_component(grade,description,basic,hra,ca,ma,total,created_on,status) VALUES('$grd_nm','$des_nm', '$basic_nm', '$hra_nm', '$ca_nm', '$ma_nm', '$total_nm', '$creation_date', '1')";

	}
	
if($insc){
	$val = 1;
	
	for($k=0; $k<$grd; $k++){
		$updatedta="UPDATE hr_mstr_grade SET is_updated='$val'";

		$updateres = mysqli_query($con , $updatedta);
	}
	
	
	for($j=0; $j<$grd; $j++)

	{

		$grd_nm = mysqli_real_escape_string($con,$grade[$j]);
		$des_nm = mysqli_real_escape_string($con,$des[$j]);
		$basic_nm = mysqli_real_escape_string($con,$basic[$j]) ;
		$hra_nm = mysqli_real_escape_string($con,$hra[$j]);
		$ca_nm = mysqli_real_escape_string($con,$ca[$j]);
		$ma_nm = mysqli_real_escape_string($con,$ma[$j]);
		$total_nm = mysqli_real_escape_string($con,$total[$j]);

		$insc = mysqli_query($con , "INSERT INTO  hr_mstr_sal_component_copy(grade,description,basic,hra,ca,ma,total,created_on,status,unique_id) VALUES('$grd_nm','$des_nm', '$basic_nm', '$hra_nm', '$ca_nm', '$ma_nm', '$total_nm', '$creation_date', '1', '$unique_id')");
		
		//echo "INSERT INTO  hr_mstr_sal_component(grade,description,basic,hra,ca,ma,total,created_on,status) VALUES('$grd_nm','$des_nm', '$basic_nm', '$hra_nm', '$ca_nm', '$ma_nm', '$total_nm', '$creation_date', '1')";

	}
	
	$msg="Salary Component Added Successfully"; ?>
   <script>window.location.href = "mngsalcompnt.php";</script>	
	
<?php }
	
}

if(isset($_POST['updtsalmstr'])){
	$delete_qry = mysqli_query($con , "DELETE from `hr_mstr_sal_component`"); 

$grade = $_POST['grade'];
$des = 	$_POST['des'];
$basic = $_POST['basic_val'];
$hra =  $_POST['hra_val'];
$ca =  $_POST['ca_val'];
$ma =   $_POST['ma_val'];
$total = $_POST['total_val'];
$creation_date = date('Y-m-d H:i:s');
$unique_id = date("Ymdhis");
	//echo "xyz";
$grd =count($grade);
echo $grd;

	for($k=0; $k<$grd; $k++)

	{

		$grd_nm = mysqli_real_escape_string($con,$grade[$k]);
		$des_nm = mysqli_real_escape_string($con,$des[$k]);
		$basic_nm = mysqli_real_escape_string($con,$basic[$k]);
		$hra_nm = mysqli_real_escape_string($con,$hra[$k]);
		$ca_nm = mysqli_real_escape_string($con,$ca[$k]);
		$ma_nm = mysqli_real_escape_string($con,$ma[$k]);
		$total_nm = mysqli_real_escape_string($con,$total[$k]);

		$insc = mysqli_query($con , "INSERT INTO  hr_mstr_sal_component(grade,description,basic,hra,ca,ma,total,created_on,status,unique_id) VALUES('$grd_nm','$des_nm', '$basic_nm', '$hra_nm', '$ca_nm', '$ma_nm', '$total_nm', '$creation_date', '1', '$unique_id')");
		
		//echo "INSERT INTO  hr_mstr_sal_component(grade,description,basic,hra,ca,ma,total,created_on,status) VALUES('$grd_nm','$des_nm', '$basic_nm', '$hra_nm', '$ca_nm', '$ma_nm', '$total_nm', '$creation_date', '1')";
		//header("Location:mngsalcompnt.php");
	}
	
if($insc){
	
	for($k=0; $k<$grd; $k++)

	{

		$grd_nm = mysqli_real_escape_string($con,$grade[$k]);
		$des_nm = mysqli_real_escape_string($con,$des[$k]);
		$basic_nm = mysqli_real_escape_string($con,$basic[$k]) ;
		$hra_nm = mysqli_real_escape_string($con,$hra[$k]);
		$ca_nm = mysqli_real_escape_string($con,$ca[$k]);
		$ma_nm = mysqli_real_escape_string($con,$ma[$k]);
		$total_nm = mysqli_real_escape_string($con,$total[$k]);

		$insc = mysqli_query($con , "INSERT INTO  hr_mstr_sal_component_copy(grade,description,basic,hra,ca,ma,total,created_on,status,unique_id) VALUES('$grd_nm','$des_nm', '$basic_nm', '$hra_nm', '$ca_nm', '$ma_nm', '$total_nm', '$creation_date', '1', '$unique_id')");
		
		//echo "INSERT INTO  hr_mstr_sal_component(grade,description,basic,hra,ca,ma,total,created_on,status) VALUES('$grd_nm','$des_nm', '$basic_nm', '$hra_nm', '$ca_nm', '$ma_nm', '$total_nm', '$creation_date', '1')";

	}
	
	$msg="Salary Component Updated Successfully";
}

 }


?>

<!DOCTYPE html>
<html lang="en">
<head>
<style>
.heading{
	font-size:13px;
}
</style>	
	<meta charset="utf-8">        
	<meta http-equiv="X-UA-Compatible" content="IE=edge">        
	<meta name="viewport" content="width=device-width, initial-scale=1"><title>Manage Salary Component : Suryam Group</title>        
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
	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->        <!--[if lt IE 9]>        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>        <![endif]-->				 <!-- jQuery -->        
	<script src="../js/jquery.min.js"></script>        
	<!-- Bootstrap Core JavaScript -->        
	<script src="../js/bootstrap.min.js"></script>				
	<!-- DATETIMEPICKER CDNs -->		
	<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>		
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>		
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">		
	<!-- DATETIMEPICKER CDNs -->				
	<link rel="shortcut icon" href="../images/favicon.png" />
	<!--Clock-->
	<script src="../js/clock.js" type="text/javascript"></script>
	<!--//Clock-->
	<script>
	$(document).ready(function() {   startclock ();})
</script>
<script>      
$(function () {$('#datepicker1').datetimepicker({format:'YYYY-MM-DD',});});
</script>
<script>  
$(function () {        
$('#datepicker2').datetimepicker({
	format:'YYYY-MM-DD',        
});      
	});
</script>
<script type="text/javascript">
    $(function () {
        $("#cltrackselect").change(function () {
            if ($(this).val() !== "") {
                $("#cltrckfname").show();
            } else {
                $("#cltrckfname").hide();
            }
        });
    });
</script>
<script type="text/javascript">
    $(function () {
        $("#cltrackselect").change(function () {
            if ($(this).val() !== "") {
                document.getElementById("submitdt").style.position = "absolute";
            } 
        });
    });
</script>

</head>
<body>   
	<div id="wrapper">   	
		<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">               			   
		<?php require_once('../header.php'); // include Header Portion ?>               			   
		<?php require_once('../menu.php'); // include Menu Portion ?>                          
		</nav>        
		<div id="page-wrapper">        	            
			<div class="row">                    
				<div class="col-lg-12">                        
					<h4 class="page-header">Manage Salary Component</h4>  
				</div>                    
					<!-- /.col-lg-12 -->            
			</div>            
				<div class ="row">  
					<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>	
					<div class="col-lg-12">            
						<div class="panel panel-default">            	
							<div class="panel-heading" style="height:45px;"> 
								<span style="float:right;">
									<button onClick='javascript:location.href="mngsalcompnt.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				               </span>	
							</div>			
										<!-- panel heading ends--><div class="panel-body">	
										<div class="table-responsive">
											<table class="table table-striped">								 		
											<thead> 											
											<tr> 												
											<th class="heading">#</th>
											<th class="heading">Grade</th>
											<th class="heading">Description</th>
											<th class="heading">Basic</th>
											<th class="heading">HRA</th>												
											<th class="heading">CA</th>												
											<th class="heading">MA</th>												
											<th class="heading">Total</th>												
											</tr> 										
											</thead> 										 
											<tbody>
				  <form name="salcomp" method="post">									
				  <?php // pagination
				//if(isset($_GET['id'])){
				//$sid=$_GET['id'];
				//$query = mysqli_query($con,"SELECT * FROM `hr_mstr_sal_component` WHERE `status`='1'");
				//$row1 = mysqli_fetch_array($query);
				//}	
				$cntt = mysqli_query($con, "SELECT COUNT(*) AS `count` FROM `hr_mstr_grade`");
				//mysqli_num_rows($cnt)
				$cntdtaa = mysqli_fetch_array($cntt);
				$dataa = $cntdtaa['count'];
				//echo $dataa;
								
				$cnt = mysqli_query($con, "SELECT COUNT(*) AS `count` FROM `hr_mstr_sal_component`");
				//mysqli_num_rows($cnt)
				$cntdta = mysqli_fetch_array($cnt);
				$data = $cntdta['count'];
				
				 if(isset($_GET['id'])){
				   $result = mysqli_query($con,"SELECT * FROM `hr_mstr_sal_component` WHERE `status`='1' ORDER BY `grade` ASC");
				   //$rslt = mysqli_query($con,"SELECT * FROM `hr_mstr_grade` WHERE `status`='1'");	
				 } else {	
				  $result = mysqli_query($con,"SELECT * FROM `hr_mstr_grade` WHERE `status`='1' AND `is_updated`='0' ORDER BY `grade_name` ASC");
				 }
                  $total_results = mysqli_num_rows($result);							
                  if($total_results == 0) // Set For Record Not Found 						
                  {	$Error_message="NO RECORDS FOUND.";		}			
                  $i=0;
                  while($fetchdata=mysqli_fetch_object($result))
				  {?>
			      <div id="items">
				  <tr> 																						
                  <td class="heading"><?php echo $i; ?></td>
				  
				<?php //script for add operation...start?>  
				<script>
						$(document).ready(function(){
							$("#basic_val<?php echo $fetchdata->grade_name;?>").keyup(function(){
								//alert("hiiiii");
								var basic_val = document.getElementById("basic_val<?php echo $fetchdata->grade_name;?>").value;
								document.getElementById("hra_val<?php echo $fetchdata->grade_name;?>").value = basic_val/2;
							});
						});	
				</script>
				<script>
				$(document).ready(function(){
				$("#ma_val<?php echo $fetchdata->grade_name;?>").keyup(function(){
					//alert("hi");
				var basic_valu = document.getElementById("basic_val<?php echo $fetchdata->grade_name;?>").value;
				var hra_valu = 	document.getElementById("hra_val<?php echo $fetchdata->grade_name;?>").value;
				var ca_valu = document.getElementById("ca_val<?php echo $fetchdata->grade_name;?>").value;
				var ma_valu = document.getElementById("ma_val<?php echo $fetchdata->grade_name;?>").value;
				document.getElementById("total_val<?php echo $fetchdata->grade_name;?>").value = (parseFloat(basic_valu)+parseFloat(hra_valu)+parseFloat(ca_valu)+parseFloat(ma_valu));
				
				});
				});
				</script>
				<script>
				$(document).ready(function(){
				$("#ca_val<?php echo $fetchdata->grade_name;?>").keyup(function(){
					//alert("hi");
				var basic_valu = document.getElementById("basic_val<?php echo $fetchdata->grade_name;?>").value;
				var hra_valu = 	document.getElementById("hra_val<?php echo $fetchdata->grade_name;?>").value;
				var ca_valu = document.getElementById("ca_val<?php echo $fetchdata->grade_name;?>").value;
				var ma_valu = document.getElementById("ma_val<?php echo $fetchdata->grade_name;?>").value;
				document.getElementById("total_val<?php echo $fetchdata->grade_name;?>").value = (parseFloat(basic_valu)+parseFloat(hra_valu)+parseFloat(ca_valu)+parseFloat(ma_valu));
				
				});
				});
				</script>
				<script>
				$(document).ready(function(){
				$("#basic_val<?php echo $fetchdata->grade_name;?>").keyup(function(){
					//alert("hi");
				var basic_valu = document.getElementById("basic_val<?php echo $fetchdata->grade_name;?>").value;
				var hra_valu = 	document.getElementById("hra_val<?php echo $fetchdata->grade_name;?>").value;
				var ca_valu = document.getElementById("ca_val<?php echo $fetchdata->grade_name;?>").value;
				var ma_valu = document.getElementById("ma_val<?php echo $fetchdata->grade_name;?>").value;
				document.getElementById("total_val<?php echo $fetchdata->grade_name;?>").value = (parseFloat(basic_valu)+parseFloat(hra_valu)+parseFloat(ca_valu)+parseFloat(ma_valu));
				
				});
				});
				</script>
				<?php //script for add operation...end?>
				
				
				<?php //script for edit operation...start?>
				<script>
						$(document).ready(function(){
							$("#basic_val<?php echo $fetchdata->grade;?>").keyup(function(){
								//alert("hiiiii");
								var basic_val = document.getElementById("basic_val<?php echo $fetchdata->grade;?>").value;
								document.getElementById("hra_val<?php echo $fetchdata->grade;?>").value = basic_val/2;
							});
						});	
				</script>
				<script>
				$(document).ready(function(){
				$("#ma_val<?php echo $fetchdata->grade;?>").keyup(function(){
					//alert("hi");
				var basic_valu = document.getElementById("basic_val<?php echo $fetchdata->grade;?>").value;
				var hra_valu = 	document.getElementById("hra_val<?php echo $fetchdata->grade;?>").value;
				var ca_valu = document.getElementById("ca_val<?php echo $fetchdata->grade;?>").value;
				var ma_valu = document.getElementById("ma_val<?php echo $fetchdata->grade;?>").value;
				document.getElementById("total_val<?php echo $fetchdata->grade;?>").value = (parseFloat(basic_valu)+parseFloat(hra_valu)+parseFloat(ca_valu)+parseFloat(ma_valu));
				
				});
				});
				</script>
				<script>
				$(document).ready(function(){
				$("#ca_val<?php echo $fetchdata->grade;?>").keyup(function(){
					//alert("hi");
				var basic_valu = document.getElementById("basic_val<?php echo $fetchdata->grade;?>").value;
				var hra_valu = 	document.getElementById("hra_val<?php echo $fetchdata->grade;?>").value;
				var ca_valu = document.getElementById("ca_val<?php echo $fetchdata->grade;?>").value;
				var ma_valu = document.getElementById("ma_val<?php echo $fetchdata->grade;?>").value;
				document.getElementById("total_val<?php echo $fetchdata->grade;?>").value = (parseFloat(basic_valu)+parseFloat(hra_valu)+parseFloat(ca_valu)+parseFloat(ma_valu));
				
				});
				});
				</script>
				<script>
				$(document).ready(function(){
				$("#basic_val<?php echo $fetchdata->grade;?>").keyup(function(){
					//alert("hi");
				var basic_valu = document.getElementById("basic_val<?php echo $fetchdata->grade;?>").value;
				var hra_valu = 	document.getElementById("hra_val<?php echo $fetchdata->grade;?>").value;
				var ca_valu = document.getElementById("ca_val<?php echo $fetchdata->grade;?>").value;
				var ma_valu = document.getElementById("ma_val<?php echo $fetchdata->grade;?>").value;
				document.getElementById("total_val<?php echo $fetchdata->grade;?>").value = (parseFloat(basic_valu)+parseFloat(hra_valu)+parseFloat(ca_valu)+parseFloat(ma_valu));
				});
				});
				</script>
				<?php //script for edit operation...end?>
				
				<?php
                	
				 ?>
				  <?php //if($dataa>0){?>	
                  <td><input type="text" name="grade[]" id="grade<?php if(isset($_GET['id'])) { echo $fetchdata->grade; } else {echo $fetchdata->grade_name;}?>" placeholder="Enter Grade" class="form-control" value="<?php if(isset($_GET['id'])) { echo $fetchdata->grade; } else { echo $fetchdata->grade_name; } ?>" readonly></td>	
                  <td><textarea name="des[]" id="des<?php if(isset($_GET['id'])) { echo $fetchdata->grade; } else {echo $fetchdata->grade_name;}?>" placeholder="Enter Description" class="form-control" rows="2" cols="22" readonly><?php if(isset($_GET['id'])) { echo $fetchdata->description; } else { echo $fetchdata->description; } ?></textarea></td>	
                  <td><input type="text" name="basic_val[]" id="basic_val<?php if(isset($_GET['id'])) { echo $fetchdata->grade; } else {echo $fetchdata->grade_name;}?>" placeholder="Enter Basic" class="form-control basicv" value= "<?php if(isset($_GET['id'])){ echo $fetchdata->basic ;} ?>"required></td>	
                  <td><input type="text" name="hra_val[]" id="hra_val<?php if(isset($_GET['id'])) { echo $fetchdata->grade; } else {echo $fetchdata->grade_name;}?>" value= "<?php if(isset($_GET['id'])){ echo $fetchdata->hra ;} else { echo " "; } ?>" placeholder="Enter HRA" class="form-control hrav" readonly required></td> 	
                  <td><input type="text" name="ca_val[]" id="ca_val<?php if(isset($_GET['id'])) { echo $fetchdata->grade; } else {echo $fetchdata->grade_name;}?>" placeholder="Enter CA" class="form-control" required  value= "<?php if(isset($_GET['id'])){ echo $fetchdata->ca ;} ?>"></td>
                  <td><input type="text" name="ma_val[]" id="ma_val<?php if(isset($_GET['id'])) { echo $fetchdata->grade; } else {echo $fetchdata->grade_name;}?>" placeholder="Enter MA" class="form-control" required  value= "<?php if(isset($_GET['id'])){ echo $fetchdata->ma ;} ?>"></td>
				  <td><input type="text" name="total_val[]" id="total_val<?php if(isset($_GET['id'])) { echo $fetchdata->grade; } else {echo $fetchdata->grade_name;}?>" placeholder="Enter Total" class="form-control" required value= "<?php if(isset($_GET['id'])){ echo $fetchdata->total ;} else { echo " "; } ?>" readonly></td>
				  <?php //} else{ ?>
				  <?php //} ?>
				  </tr>	
				  </div>
                  <?php $i++; 
				  } ?>
				  <tr>
				  <td></td>
				  <td></td>
				  <td></td>
				  <td></td>
				  <td></td>
				  <td></td>
				  <td></td>
				  
				 <td style="padding-left:65px;"><input type="submit" id="sbmt<?php echo $fetchdata->grade_name;?>" name="<?php if(isset($_GET['id'])) { echo "updtsalmstr"; } else { echo "salmstr" ;} ?>" id="wlkinintvw"
				 value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" ></td>

				 </tr>  
				<?php //Error Message For Record Not Found. 
				//if(isset($Error_message)){ 
				//echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";    
				//}?>         
				
				<?php //Displaying Pagination. 
			 //if(!isset($_GET['fname']) && !isset($_GET['frmdate']))
				 //{   
			 //echo $pagination;    
			 //}?>	
			 </form>	
			 </tbody>								 										 	
			 </table>
			 
			 </div>	
			 <!-- /.table-responsive -->															
			 </div>							
			 <!-- panel body ends-->                       
			 </div>                
			 </div>            
			 </div>
			 <!-- /row ends here -->        
			 </div>        
			 <!-- /#page-wrapper -->
			 <?php require_once('../footer.php'); ?>   
	</div>
			 <!-- /#wrapper --> <!-- Metis Menu Plugin JavaScript -->        
			 <script src="../js/metisMenu.min.js"></script>        
			 <!-- Custom Theme JavaScript -->        
			 <script src="../js/startmin.js">
			 </script>
			 </body>
			 </html>