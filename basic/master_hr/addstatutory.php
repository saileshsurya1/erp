<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<script>
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>
<?php
if(isset($_POST['stamstr'])){
$segment = $_POST['statutorysegmnt'];
$subtype = 	$_POST['subtyp'];
$val = $_POST['valu'];
$creation_date = date('Y-m-d H:i:s');
$unique_id = date("Ymdhis");
$segmt =count($segment);
//error_reporting(0);
	for($j=0; $j<$segmt; $j++)

	{

		$segmnt_nm = mysqli_real_escape_string($con,$segment[$j]);
		if($j<5){
		$subtype_nm = mysqli_real_escape_string($con,$subtype[$j]);
		}
		else{
		$subtype_nm = '';	
		}
		$val_nm = mysqli_real_escape_string($con,$val[$j]);

		$insc = mysqli_query($con , "INSERT INTO  hr_mstr_statutory(segment,subtype,value,created_on,status,unique_id) VALUES('$segmnt_nm','$subtype_nm', '$val_nm', '$creation_date', '1', '$unique_id')");
		
	}
	
if($insc){
	for($j=0; $j<$segmt; $j++)

	{

		$segmnt_nm = mysqli_real_escape_string($con,$segment[$j]);
		if($j<5){
		$subtype_nm = mysqli_real_escape_string($con,$subtype[$j]);
		}
		else{
		$subtype_nm = '';	
		}
		$val_nm = mysqli_real_escape_string($con,$val[$j]);

		$insc = mysqli_query($con , "INSERT INTO  hr_mstr_statutory_copy(segment,subtype,value,created_on,status,unique_id) VALUES('$segmnt_nm','$subtype_nm', '$val_nm', '$creation_date', '1', '$unique_id')");
		
	}
	
	$msg="Statutory Details Added Successfully"; ?>
   <script>window.location.href = "mngstatutory.php";</script>	
	
<?php }
	
}
//error_reporting(0);
if(isset($_POST['updtstamstr'])){
$delete_qry = mysqli_query($con , "DELETE from `hr_mstr_statutory`"); 

$segment = $_POST['statutorysegmnt'];
$subtype = 	$_POST['subtyp'];
$val = $_POST['valu'];
$creation_date = date('Y-m-d H:i:s');
$unique_id = date("Ymdhis");
$segmt =count($segment);

		for($k=0; $k<$segmt; $k++)

	{

		$segmnt_nm = mysqli_real_escape_string($con,$segment[$k]);
		
		if($k<5) {
		$subtype_nm = mysqli_real_escape_string($con,$subtype[$k]);
		}
		else{
		$subtype_nm = '';	
		}
		
		$val_nm = mysqli_real_escape_string($con,$val[$k]);

		$insc = mysqli_query($con , "INSERT INTO  hr_mstr_statutory(segment,subtype,value,created_on,status,unique_id) VALUES('$segmnt_nm','$subtype_nm', '$val_nm', '$creation_date', '1', '$unique_id')");
		
		//echo "INSERT INTO  hr_mstr_sal_component(grade,description,basic,hra,ca,ma,total,created_on,status) VALUES('$grd_nm','$des_nm', '$basic_nm', '$hra_nm', '$ca_nm', '$ma_nm', '$total_nm', '$creation_date', '1')";
		//header("Location:mngsalcompnt.php");
	}
	
if($insc){
	
	for($k=0; $k<$segmt; $k++)

	{

		$segmnt_nm = mysqli_real_escape_string($con,$segment[$k]);
		if($k<5) {
		$subtype_nm = mysqli_real_escape_string($con,$subtype[$k]);
		}
		else{
		$subtype_nm = '';	
		}
		$val_nm = mysqli_real_escape_string($con,$val[$k]);

		$insc = mysqli_query($con , "INSERT INTO  hr_mstr_statutory_copy(segment,subtype,value,created_on,status,unique_id) VALUES('$segmnt_nm','$subtype_nm', '$val_nm', '$creation_date', '1', '$unique_id')");
		
		//echo "INSERT INTO  hr_mstr_sal_component(grade,description,basic,hra,ca,ma,total,created_on,status) VALUES('$grd_nm','$des_nm', '$basic_nm', '$hra_nm', '$ca_nm', '$ma_nm', '$total_nm', '$creation_date', '1')";

	}
	
	$msg="Statutory Details Updated Successfully";?>
    <script>window.location.href = "mngstatutory.php";</script>
<?php }

 }


?>

<!DOCTYPE html>
<html lang="en">
<head>
<style>
.heading{
	font-size:13px;
	text-align:center;
}
</style>	
	<meta charset="utf-8">        
	<meta http-equiv="X-UA-Compatible" content="IE=edge">        
	<meta name="viewport" content="width=device-width, initial-scale=1"><title>Manage Statutory : Suryam Group</title>        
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
					<h4 class="page-header">Manage Statutory</h4>  
				</div>                    
					<!-- /.col-lg-12 -->            
			</div>            
				<div class ="row">  
					<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>	
					<div class="col-lg-12">            
						<div class="panel panel-default">            	
							<div class="panel-heading" style="height:45px;"> 
								<span style="float:right;">
									<button onClick='javascript:location.href="mngstatutory.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				               </span>	
							</div>			
										<!-- panel heading ends-->
										<div class="panel-body">	
										<div class="table-responsive">
											<table class="table table-striped">								 		
											<thead> 											
											<tr> 												
											<th class="heading">Segment</th>
											<th class="heading">Subtype</th>
											<th class="heading">Value</th>
											</tr> 										
											</thead> 										 
											<tbody>
			<form name="salcomp" method="post">									
				  <?php 
				$cnt = mysqli_query($con, "SELECT COUNT(*) AS `count` FROM `hr_mstr_statutory`");
				$cntdta = mysqli_fetch_array($cnt);
				$data = $cntdta['count'];
				
				if(isset($_GET['id'])){
				   $result = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory` WHERE `status`='1'");
				   	
				  
                  $total_results = mysqli_num_rows($result);							
                  if($total_results == 0) // Set For Record Not Found 						
                  {	$Error_message="NO RECORDS FOUND.";	}			
                  $i=0;
                  while($fetchdata=mysqli_fetch_object($result))
				  {?>
			      <?php //if($dataa>0){?>
				  <tr>	
                  <td><input type="text" name="statutorysegmnt[]" id="epf_empler" value="<?php echo $fetchdata->segment;?>" class="form-control" readonly></td>
				  <?php if($fetchdata->subtype !== ''){?>
				  <td>
				    <select name="subtyp[]" id="subtyp1" class="form-control" required>
						                 <?php 

                                            //if(isset($_GET['id']))
												$qry = mysqli_query($con,"SELECT x.subtypenm FROM `fin_grouping_subtype` x  WHERE x.id='$fetchdata->subtype' AND `status`='1'");
												$ftchdta = mysqli_fetch_object($qry);
                                                //{
													echo '<option value="'.$fetchdata->subtype.'">'.$ftchdta->subtypenm.'</option>'; 
												//}

                                           ?>
										<option value=''>Select</option>
											<?php
												$eq = "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1' order by `id` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->subtypenm .'</option>';
														}
											?>
					</select>
				  </td>
				  <?php } else{ ?>
				  <td></td>
				  <?php } ?>
				  <td><input type="text" name="valu[]" id="valu1" value="<?php echo $fetchdata->value;?>" class="form-control" required></td>
				  <?php if($i<5){?>
				  <td><span class="input-group-text">%</span></td>
				  <?php } else { ?>
				  <td></td>  
				  <?php } ?>
				  </tr>
                  <?php $i++; 
				 }?>
				<?php } else { ?>
				  
				  <tr>	
                  <td><input type="text" name="statutorysegmnt[]" id="epf_empler" value="EPF EMPLOYER EPF" class="form-control" readonly></td>
				  <td>
				    <select name="subtyp[]" id="subtyp1" class="form-control" required>
						                 
										<option value=''>Select</option>
											<?php
												$eq = "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1' order by `id` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->subtypenm .'</option>';
														}
											?>
					</select>
				  </td>
				  <td><input type="text" name="valu[]" id="valu1" placeholder="Enter Value" class="form-control" required></td>
				  <td><span class="input-group-text">%</span></td>
				  </tr>
				  <tr>	
                  <td><input type="text" name="statutorysegmnt[]" id="epf_empler" value="EPF EMPLOYER EPS" class="form-control" readonly></td>
				  <td>
				    <select name="subtyp[]" id="subtyp2" class="form-control" required>
						                 
										<option value=''>Select</option>
											<?php
												$eq = "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1' order by `id` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->subtypenm .'</option>';
														}
											?>
					</select>
				  </td>
				  <td><input type="text" name="valu[]" id="valu2" placeholder="Enter Value" class="form-control" required></td>
				  <td><span class="input-group-text">%</span></td>
				  </tr>
				  <tr>	
                  <td><input type="text" name="statutorysegmnt[]" id="epf_empler" value="EPF EMPLOYEE" class="form-control" readonly></td>
				  <td>
				    <select name="subtyp[]" id="subtyp3" class="form-control" required>
						                 
										<option value=''>Select</option>
											<?php
												$eq = "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1' order by `id` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->subtypenm .'</option>';
														}
											?>
					</select>
				  </td>
				  <td><input type="text" name="valu[]" id="valu3" placeholder="Enter Value" class="form-control" required></td>
				  <td><span class="input-group-text">%</span></td>
				  </tr>
				  <tr>
				  <td><input type="text" name="statutorysegmnt[]" id="esi_emplee" value="ESI EMPLOYEE" class="form-control" readonly></td>
                  <td>
				   <select name="subtyp[]" id="subtyp4" class="form-control" required>
						                <option value=''>Select</option>
											<?php
												$eq = "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1' order by `id` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->subtypenm .'</option>';
														}
											?>
					</select>
				  </td>
				  <td><input type="text" name="valu[]" id="valu4" placeholder="Enter Value" class="form-control" required></td>
				  <td><span class="input-group-text">%</span></td>
				  </tr>
				  <tr>
                  <td><input type="text" name="statutorysegmnt[]" id="esi_empler" value="ESI EMPLOYER" class="form-control" readonly></td>				  
                  <td>
				  <select name="subtyp[]" id="subtyp5" class="form-control" required>
						                <option value=''>Select</option>
											<?php
												$eq = "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1' order by `id` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->subtypenm .'</option>';
														}
											?>
					</select>
				  </td>
				  <td><input type="text" name="valu[]" id="valu5" placeholder="Enter Value" class="form-control" required></td>
				  <td><span class="input-group-text">%</span></td>
				  </tr>
				  <tr>
                  <td><input type="text" name="statutorysegmnt[]" id="esi_applicbl_upto" value="ESI APPLICABLE UPTO" class="form-control" readonly></td>
				  <td></td>
				  <td><input type="text" name="valu[]" id="valu5" placeholder="Enter Value" class="form-control" required></td>
				  <td></td>
				  </tr>
				  <tr>
                  <td><input type="text" name="statutorysegmnt[]" id="tds_exemption_upto" value="TDS EXEMPTION UPTO" class="form-control" readonly></td>
				  <td></td>
				  <td><input type="text" name="valu[]" id="valu5" placeholder="Enter Value" class="form-control" required></td>
				  <td></td>
				  </tr>
				  	
				  <?php
				 }?>
				  <tr>
				  <td></td>
				  <td></td>
				  <td colspan="3">
				  <input style="float:right;" type="submit" id="sbmt" name="<?php if(isset($_GET['id'])) { echo "updtstamstr"; } else { echo "stamstr" ;} ?>"  value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2">
				  </td>
				  </tr> 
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
			 <?php require_once('../footer.php'); 
			 //error_reporting(0);
			 ?> 
			 
	</div>
			 <!-- /#wrapper --> <!-- Metis Menu Plugin JavaScript -->        
			 <script src="../js/metisMenu.min.js"></script>        
			 <!-- Custom Theme JavaScript -->        
			 <script src="../js/startmin.js">
			 </script>
			 </body>
			 </html>