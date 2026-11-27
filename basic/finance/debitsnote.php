<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php

$edt = date('d-m-Y');
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
	$cnnn = $rrs['fullname'];
}

if(isset($_POST['submit'])) // Add query
{  

    $refno = 0;
	$sqr = mysqli_query($con,"select * from fin_voucher order by id desc") or die(mysqli_error($con));
	while($rrsr=mysqli_fetch_object($sqr))
	{
		$refno = $rrsr->refno;
	}
	$reff = $refno + 1;
	$created_on = date('Y-m-d H:i:s');                          
	$random = rand(100000,999999);
	
	$enteredby = $_POST['enteredby'];
	$ddt = date('Y-m-d',strtotime($_POST['ddt']));
	$empcode = $_POST['empcode'];
	$invtp = $_POST['invtp'];
	$invno = $_POST['invno'];
	$dtt = date('Y-m-d',strtotime($_POST['dtt']));
	$vendnm = $_POST['vendnm'];
	$pr_id = $_POST['pr_id'];
	$jobordr = $_POST['jobordr'];
	$org = $_POST['org'];
	$billstate = $_POST['billstate'];
	$descpp = $_POST['descpp'];
	

	
	 $query = mysqli_query($con,"INSERT INTO `fin_voucher` (refno,enterby,cdt,empcode,invtype,invno,userdt,vendornm,projnm,joborder,org,uniqid,billstate,descpp) VALUES ('$reff', '$enteredby', '$ddt', '$empcode', '$invtp','$invno', '$dtt', '$vendnm', '$pr_id', '$jobordr', '$org', '$random', '$billstate', '$descpp')") or die(mysqli_error($con)); 
	
	$lid = mysqli_insert_id($con);
	
	
	$subprojs = count($_POST['subproj']);            

	for ($i=0; $i <$subprojs ; $i++) { 
		
if(isset($_POST['subproj'][$i])){$subproj = $_POST['subproj'][$i];}else{$subproj = "";}
if(isset($_POST['bm'][$i])){$bm = $_POST['bm'][$i];}else{$bm = 0;}
if(isset($_POST['wnm'][$i])){$wnm = $_POST['wnm'][$i];}else{$wnm = 0;}
if(isset($_POST['qty'][$i])){$qty = $_POST['qty'][$i];}else{$qty = 0;}
if(isset($_POST['rt'][$i])){$rt = $_POST['rt'][$i];}else{$rt = 0;}
if(isset($_POST['amnt'][$i])){$amnt = $_POST['amnt'][$i];}else{$amnt = 0;}
if(isset($_POST['igst'][$i])){$igst = $_POST['igst'][$i];}else{$igst = 0;}
if(isset($_POST['igstamnt'][$i])){$igstamnt = $_POST['igstamnt'][$i];}else{$igstamnt = 0;}
if(isset($_POST['sgst'][$i])){$sgst = $_POST['sgst'][$i];}else{$sgst = 0;}
if(isset($_POST['sgstamnt'][$i])){$sgstamnt = $_POST['sgstamnt'][$i];}else{$sgstamnt = 0;}
if(isset($_POST['cgst'][$i])){$cgst = $_POST['cgst'][$i];}else{$cgst = 0;}
if(isset($_POST['cgstamnt'][$i])){$cgstamnt = $_POST['cgstamnt'][$i];}else{$cgstamnt = 0;}
if(isset($_POST['totalamnt'][$i])){$totalamnt = $_POST['totalamnt'][$i];}else{$totalamnt = 0;}		
		
		
		
    $queryq = "INSERT INTO `fin_voucher_details` (voucher_uniqid,subproj,bm,wnm,qty,rt,amnt,igst,igstamnt,cgst,cgstamnt,sgst,sgstamnt,totl,date,created_by) VALUES ('$random','$subproj','$bm','$wnm','$qty','$rt','$amnt','$igst','$igstamnt','$cgst','$cgstamnt','$sgst','$sgstamnt','$totalamnt','$created_on','$empcode')";

		$sql = mysqli_query($con , $queryq) or die(mysqli_error($con));
	}
	
		  $errors= array();
      $file_name = $_FILES['attchfile']['name'];
      $file_size =$_FILES['attchfile']['size'];
      $file_tmp =$_FILES['attchfile']['tmp_name'];

      $file_ext=strtolower(end(explode('.',$_FILES['attchfile']['name'])));
      
      $extensions= array("jpeg","jpg","pdf");
      
      if(in_array($file_ext,$extensions)=== false){
         $errors[]="extension not allowed, please choose a JPEG or pdf file.";
      }
      
      if($file_size > 2097152){
         $errors[]='File size must be excately 2 MB';
      }
      
      if(empty($errors)==true){
		  if(!file_exists("vendor_voucher_upload/".$lid))
		  {
			  mkdir("vendor_voucher_upload/".$lid);
		  }
		 $pth = "vendor_voucher_upload/".$lid."/".$file_name; 
         move_uploaded_file($file_tmp,$pth);
		 $squpdt = mysqli_query($con,"update fin_voucher set doc_path='$pth' where id='$lid'") or die(mysqli_error($con));
         
      }else{
        echo "Something went wrong in file upload process ........";
      }


	if ($sql) {
		$msg="Voucher Generated Successfully.";
		//header("Location: voucher_entry.php");
		//header( "refresh:3;url=view_orders.php" );
	}
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Debit Note : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
          <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->
		
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	});
	
	
</script>

<script>
		    $(document).ready(function() {
		      $("#pr_id").change(function() { 
		        var prjid = $(this).val();
		        if(prjid != "") {
		          $.ajax({
		           	url:"getbm.php", 
		            data:{prid:prjid},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#bm").html(resp);
		            }
		          });
		        }
		      });
		    });
		  
</script>
<!-- SELECTIZE CDNs -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        <!-- SELECTIZE CDNs -->
		<script>
     /* $(document).ready(function () {
        $('#vendnm, #pr_id , #subproj').selectize({
            sortField: 'text'
        });
      });*/
    </script>
<?php
	$mat = "SELECT * FROM `prj_material` WHERE `status`= '1'";
	$ftchmat = mysqli_query($con,$mat); 
?>


<?php
	$prj = "SELECT * FROM `prj_project` WHERE `status`= '1'";
	$ftchprj = mysqli_query($con,$prj); 
?>
<script>
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
  </script>
  <script>

function getNm()
{
	var hed = document.getElementById('hed').value;
	$('#loadname').load('get_name.php?hed='+hed).fadeIn('fast');
}

function getState()
{
	var supid = document.getElementById('nm').value;
	var tblnm = document.getElementById('tblnm').value;
	var colnm = document.getElementById('colnm').value;
	
	

	$('#loadstate').load('get_statefromgst.php?supid='+supid+'&tblnm='+tblnm+'&colnm='+colnm).fadeIn('fast');
}

function getInvoice()
{
	var nms = document.getElementById('nm').value;
	var tblnm = document.getElementById('tblnm').value;
	var colnm = document.getElementById('colnm').value;
	
  $('#loadinv').load('get_inv.php?nms='+nms+'&tblnm='+tblnm+'&colnm='+colnm).fadeIn('fast');
  
  
    
}
function getTbl(va)
{
	if(va == 1)
	{
		var tblnm = document.getElementById('tblnm').value;
		var colnm = document.getElementById('colnm').value;
		var nms = document.getElementById('nm').value;
		var invno = document.getElementById('invno').value;
		
		
		$('#loadtb').load('debitnote_sup_table.php?nms='+nms+'&invno='+invno+'&tblnm='+tblnm+'&colnm='+colnm).fadeIn('fast');
		
	}
	else
	{
		$("#loadtb").hide();
	}
	
	
}

</script>
<script>
/*function getDtls()
{
	var billstate = "";
	billstate = document.getElementById('billstate').value;
	if(billstate=="")
	{
		
		$('#showtable').load('getdtls_vendor.php').fadeIn('fast');
	}
	else if(billstate != "")
	{
		$('#showtable').load('getdtls_vendor.php?bst='+billstate).fadeIn('fast');
	}
	
}*/

</script>



<script>

	$(document).ready(function(){
		// invtp invno dtt billstate vendnm pr_id jobordr org 
	$("#submit").click(function(){
		
	var org = $("#org").val();	
	var invtp = $("#invtp").val();
	var invno = $("#invno").val();
	var dtt = $("#dtt").val();
	var vendnm = $("#vendnm").val();
	var pr_id = $("#pr_id").val();
	var jobordr = $("#jobordr").val();
	var billstate = $("#billstate").val();
	
	

	if( org ==''){
	$('#org').css("border","2px solid #ec1313");
	alert("Select Organization ..........");
	$("#org").focus();
	return false;
	}
	
	
	if( invtp ==''){
	$("#invtp").css("border","2px solid #ec1313");
	alert("Enter Invoice Type .........");
	$("#invtp").focus();
	return false;
	}
	
	
	if( invno ==''){
	$('#invno').css("border","2px solid #ec1313");

	$("#invtp").css("border","2px solid #5cb85c");
	alert("Please enter invoice no. ......");
	$("#invno").focus();
	return false;
	}
	
	if( dtt ==''){
	$('#dtt').css("border","2px solid #ec1313");

	$("#invtp").css("border","2px solid #5cb85c");
	$("#invno").css("border","2px solid #5cb85c");
	alert("Date. ......");
	$("#dtt").focus();
	return false;
	}
	
   if( billstate ==''){
	$('#billstate').css("border","2px solid #ec1313");

	$("#invtp").css("border","2px solid #5cb85c");
	$("#invno").css("border","2px solid #5cb85c");

	$("#dtt").css("border","2px solid #5cb85c");
	
	alert("Billing State ..........");
	$("#billstate").focus();
	return false;
	}

	if( vendnm ==''){
	$('#vendnm').css("border","2px solid #ec1313");

	$("#invtp").css("border","2px solid #5cb85c");
	$("#invno").css("border","2px solid #5cb85c");
	$("#dtt").css("border","2px solid #5cb85c");
	$("#billstate").css("border","2px solid #5cb85c");

	
	alert("Please select Vendor ......");
	$("#vendnm").focus();
	return false;
	}
	
	if(pr_id ==''){
	$('#pr_id').css("border","2px solid #ec1313");

	$("#invtp").css("border","2px solid #5cb85c");
	$("#invno").css("border","2px solid #5cb85c");
	$("#dtt").css("border","2px solid #5cb85c");
	$("#billstate").css("border","2px solid #5cb85c");
	$("#vendnm").css("border","2px solid #5cb85c");
	
	alert("Please select project ......");
	$("#pr_id").focus();
	return false;
	}

	if( jobordr ==''){
	$('#jobordr').css("border","2px solid #ec1313");

	$("#invtp").css("border","2px solid #5cb85c");
	$("#invno").css("border","2px solid #5cb85c");
	$("#dtt").css("border","2px solid #5cb85c");
	$("#billstate").css("border","2px solid #5cb85c");
	$("#vendnm").css("border","2px solid #5cb85c");
	$("#pr_id").css("border","2px solid #5cb85c");
	
	
	alert("Select job order .......");
	$("#jobordr").focus();
	return false;
	}
	else 
	{
		return true;
	}

	

	

	});
	}); 

</script>

<script>
	$(document).ready(function () {
		$('#matid').selectize({
		    sortField: 'text'
		});
	});
</script>

<script>
    $(function () {
        $('#ddt').datetimepicker({format:'YYYY-MM-DD'});
    });
</script>

<style>
          .glyphicon{
            line-height: 0 !important;
          }
        </style>


   </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php');  ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Debit Note</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>

                <div class="row">
				<span style="float:right;">
					<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span><br><br>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
	<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

				<script>
					/*
					$(document).on("keyup", ".totalqty", function() {
						var sum = 0;
						$(".totalqty").each(function(){
						   sum += +$(this).val();
						});
						$("#cntqty").val(sum);
					});
					*/
				</script>


						<div class="col-lg-12">
						
								<div class="col-lg-3">
							 <div class="form-group">
							   <label for="org">Organization</label>
						       
								<select name="org" id="org" class="form-control" onchange="projLoad()">
								<option value="">---Select Org---</option>
								<?php 
								$sqs = mysqli_query($con,"select * from prj_organisation where status='1'") or die(mysqli_error($con));
								while($rsm = mysqli_fetch_array($sqs))
								{
									$idds = $rsm['id'];
									$organisation = $rsm['organisation'];
									?>
									<option value="<?php echo $idds; ?>"><?php echo $organisation; ?></option>
									<?php
								}
								?>
								</select>
								
							 </div>
							</div>
						

			           <div class="col-lg-3">
							 <div class="form-group">
							   <label for="ddt">Date</label>
						       <input type="text" name="ddt" id="ddt" class="form-control" value="<?php echo $edt; ?>">
							 </div>
							</div> 


						    <div class="col-lg-3">
							 <div class="form-group">
							   <label for="enteredby">Entered By</label>
						       <input type="text" name="enteredby" id="enteredby" class="form-control" readonly value="<?php echo $cnnn; ?>">
							 </div>
							</div>
							
			

							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="empcode">Emp Code</label>
						       <input type="text" name="empcode" id="empcode" class="form-control" value="<?php echo $empid; ?>" readonly>
							 </div>
							</div> 		
							
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="hed">Head</label>
	<select name="hed" id="hed" class="form-control" onclick="getNm()">
	<option value="">---Select---</option>
	<?php

  $result = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_grouping_subtype` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");
  while($fetch=mysqli_fetch_object($result))
  {	  
  $hid = $fetch->id;
  $hnm = $fetch->subtypenm;
	?>
	<option value="<?php echo $hid; ?>"><?php echo $hnm; ?></option>
	<?php
	}
	?>
							  
   </select>
							 </div>
							</div> 
							
						 <div class="col-lg-3">
							 <div class="form-group">
							   <label for="nm">Name</label>
							 <div id="loadname">
						       <select name="nm" id="nm" class="form-control">
							   <option value="">---Select---</option>
							   </select>
							   </div>
							 </div>
							</div> 
							
						<div class="col-lg-3">
							 <div class="form-group">
							   <label for="st">State</label>
							   <div id="loadstate">
						       <input type="text" name="st" id="st" class="form-control" readonly>
							 </div>
							</div>
							</div>
							
							
						<div class="col-lg-3">
							 <div class="form-group">
							   <label for="invno">Invoice No</label>
							   <div id="loadinv">
							    <input type="text" name="invno" id="invno" class="form-control" readonly>
							 </div>
							 </div>
							</div> 
							
							
								<div class="col-lg-3">
							 <div class="form-group">
							   <label for="dtyp">Debit Type</label>
						       <select name="dtyp" id="dtyp" class="form-control">
							   <option value="">---Select---</option>
							   </select>
							 </div>
							</div> 

							</div>
							
							<div class="col-lg-12">
						   <div id="loadtb"></div>
						   </div>

			
					<div class="col-lg-12">
					<div class="col-lg-12">
							 <div class="form-group">
							   <label for="descpp">Nerration.</label>
						       <textarea name="descpp" id="descpp" class="form-control" ></textarea>
							 </div>
							 </div>
							 </div>

			

	 
					

				<div class="col-lg-12"><br>
				   <input type="submit" name="submit" id="submit"
   value="submit" class="btn btn-success mr-2" style="float:right;">
				</div>                              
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

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

        <script>
        </script>

    </body>
</html>
