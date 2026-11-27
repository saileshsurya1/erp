<?php 
require_once('../auth.php'); 
require_once('../config.php'); 


$edt = date('d-m-Y');
$lcid = $_GET['vll'];


$result = mysqli_query($con,"select * from lcr where id='$lcid'"); 
   while($fetchp=mysqli_fetch_object($result))
	    {
			//`org`, `perpose`, `lcrno`, `lcrdt`, `party`, `pr_id`, `cday`, `esd`, `eed`, `descpp`,
			
			$lcidk = $fetchp->id;
			$orgk = $fetchp->org;
			$perposek = $fetchp->perpose;
			$lcrnok = $fetchp->lcrno;
			$lcrdtk = $fetchp->lcrdt;
			$partyk = $fetchp->party;
			$pr_idk = $fetchp->pr_id;
			$cdayk = $fetchp->cday;
			$esdk = $fetchp->esd;
			$eedk = $fetchp->eed;
			$descppk = $fetchp->descpp;
			$statusk = $fetchp->status;
			$c_statusk = $fetchp->c_status;
			$a_statusk = $fetchp->a_status;
			$nrtn1 = $fetchp->nrtn1;
			$nrtn2 = $fetchp->nrtn2;
			$nrtn3 = $fetchp->nrtn3;
			
			if($c_statusk =='2' and $a_statusk == '0' and $statusk !='0')
			{
			$cst = '1';
			$ast = '0';
			}
			
			elseif($c_statusk =='2' and $a_statusk == '1' and $statusk !='0')
			{
			$cst = '1';
			$ast = '1';
			}	
			
			elseif($c_statusk =='2' and $a_statusk == '2' and $statusk !='0')
			{
			$cst = '1';
			$ast = '2';
			}
		}







$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
	$cnnn = $rrs['fullname'];
}

if(isset($_POST['submit'])) // Add query
{  


    $reff = 0;
	$sqr = mysqli_query($con,"select * from lcr order by id desc") or die(mysqli_error($con));
	while($rrsr=mysqli_fetch_object($sqr))
	{
		$refno = $rrsr->lcrno;
	}
	$reff = $refno + 1;
	
	$lcrdt = date('Y-m-d H:i:s');                          
	$random = rand(100000,999999);
	
	$org = $_POST['org'];
	$perpose = $_POST['perpose'];
	$party = $_POST['party'];
	$pr_id = $_POST['pr_id'];
	$esd = date('Y-m-d',strtotime($_POST['esd']));
	$eed = date('Y-m-d',strtotime($_POST['eed']));
	$cday = $_POST['cday'];
	$descpp = $_POST['descpp'];
	$lcidks = $_POST['lcidks'];
	

  $query = mysqli_query($con,"UPDATE `lcr` set org='$org', perpose='$perpose', lcrno='$reff', lcrdt='$lcrdt', party='$party', pr_id='$pr_id', cday='$cday', esd='$esd', eed='$eed', descpp='$descpp', updtby='$empid', c_status='$cst', a_status='$ast', updt='$lcrdt' WHERE id='$lcidks'") or die(mysqli_error($con)); 
	
	//$lid = mysqli_insert_id($con);
	
	$sqd1 = mysqli_query($con , "DELETE FROM `lcr_po_dtls` WHERE lcr_id='$lcidks'") or die(mysqli_error($con));
	$sqd2 = mysqli_query($con , "DELETE FROM `lcr_other_terms` WHERE lcr_id='$lcidks'") or die(mysqli_error($con));
	
	
	$txtq = count($_POST['txt']);   

    
	
	for ($j = 0; $j < $txtq ; $j++) {

	if(isset($_POST['txt'][$j])){$txt = $_POST['txt'][$j];}else{$txt = '';}

	$queryq1 = "INSERT INTO `lcr_other_terms` (lcr_id,txt) VALUES ('$lcidks','$txt')";

	$sql1 = mysqli_query($con , $queryq1) or die(mysqli_error($con));
	
	}
	
	
	$po_no = count($_POST['pono']);      
	         

	for ($i = 0; $i < $po_no ; $i++) { 

	if(isset($_POST['pono'][$i])){$pono = $_POST['pono'][$i];}else{$pono = 0;}
	if(isset($_POST['amnt'][$i])){$amnt = $_POST['amnt'][$i];}else{$amnt = 0;}


	$queryq = "INSERT INTO `lcr_po_dtls` (lcr_id,po_no,amnt) VALUES ('$lcidks','$pono','$amnt')";

	$sql = mysqli_query($con , $queryq) or die(mysqli_error($con));
	}
	
	
	

	
	
	if ($query) {
		
		?>
		<script>
		alert('LCR Updated Successfully  ..........');
		document.location = 'lcreq.php';
		</script>
		<?php
	}
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>LCR No. Update : Suryam Group</title>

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
<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
        <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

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

<!-- SELECTIZE CDNs -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        <!-- SELECTIZE CDNs -->

<script>
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
  </script>
<script>

function projLoad()
{
	var org = document.getElementById('org').value;
	$('#loadproj').load('get_project_lc_updt.php?org='+org).fadeIn('fast');
}

function getParty()
{
	var perpose = document.getElementById('perpose').value;

    $('#loadparty').load('get_party_updt.php?perpose='+perpose).fadeIn('fast');
	
}

function getPo()
{
	var pr_id = document.getElementById('pr_id').value;
	var org = document.getElementById('org').value;

    $('#podtl').load('get_podtls.php?pr_id='+pr_id+'&org='+org).fadeIn('fast');
}


</script>






<script>
	$(document).ready(function () {
		$('#matid').selectize({
		    sortField: 'text'
		});
	});
</script>
<script type="text/javascript">
  
  $(document).ready(function()
   {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
	

      var x = 1; //initlal text box count
      $(add_button).click(function(e){ //on add input button click
          e.preventDefault(); //max input box allowed
		  
		  var pono = $("#pono").val();
		  
              if(x < max_fields){ //max input box allowed
                x++;
             $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-3"><div class="form-group"><select name="pono[]" id="pono" class="form-control" onchange="amntLoad(this.value,'+x+')" required><option value="">---Select PO ---</option><?php $sqs = mysqli_query($con,"select * from prj_po_order where prj_id='$pr_idk' and org_id='$orgk' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)) { $poid = $rsm['id']; $po_no = $rsm['po_no']; ?> <option value="<?php echo $poid; ?>"><?php echo $po_no; ?></option> <?php } ?> </select></div></div><div class="col-lg-2"><div class="form-group"><div class="amnts'+x+'"><input type="text" readonly name="amnt[]" id="amnt" class="form-control"></div></div></div><div class="col-lg-2"><button class="btn btn-danger btn-xs " id="remove_fields"style="margin-top:3px;">X</button></div></div>'); //add input box
           
		    
		   
		   }
		 //amntLoad(pono,x);
      });
	  
	  
     
  $(wrapper).on("click","#remove_fields", function(e){ //user click on remove text
       e.preventDefault();
      $(this).closest('#append').remove();
       getValues();
    });
  });
  
function amntLoad(vl,sll)
{
	
	$('.amnts'+sll).load('get_amount_updt.php?vl='+vl).fadeIn('fast');
}
</script>
<script type="text/javascript">
  
  $(document).ready(function()
   {
    var max_fieldss      = 100; //Maximum input boxes allowed
    var wrappers         = $(".input_fields_wraps"); //Fields wrapper
    var add_buttons      = $(".add_field_buttons"); //Add button ID
	

      var x = 1; //initlal text box count
      $(add_buttons).click(function(e){ //on add input button click
          e.preventDefault(); //max input box allowed
		  
		  
		  
              if(x < max_fieldss){ //max input box allowed
                x++;
             $(wrappers).append('<div class="col-lg-12" id="append"><div class="col-lg-4"><div class="form-group"><input type="text" name="txt[]" id="txt" class="form-control" required></div></div><div class="col-lg-2"><button class="btn btn-danger btn-xs " id="remove_field"style="margin-top:3px;">X</button></div>'); //add input box
           
		    
		   }
		
      });
	  
	  
     
  $(wrappers).on("click","#remove_field", function(e){ //user click on remove text
       e.preventDefault();
      $(this).closest('#append').remove();
      
    });
  });
  

</script>
<script>

function isNumberKey(evt){
    var charCode = (evt.which) ? evt.which : evt.keyCode
    return !(charCode > 31 && (charCode < 48 || charCode > 57));
}

    $(function () {
        $('#esd').datetimepicker({format:'DD-MM-YYYY'});
        $('#eed').datetimepicker({format:'DD-MM-YYYY'});
    });
</script>

<style>
          .glyphicon{
            line-height: 0 !important;
          }
        </style>


   </head>
    <body onload="getDtls()">

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">LCR No. Update</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>

                
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					<a href="lcreq.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
				</span><br><br>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                 
				 <input type="hidden" name="lcidks" id="lcidks" value="<?php echo $lcidk; ?>">
				<script>
					/*$(document).on("keyup", ".totalqty", function() {
						var sum = 0;
						$(".totalqty").each(function(){
						   sum += +$(this).val();
						});
						$("#cntqty").val(sum);
					});*/
				</script>

		
					<div class="fieldVendor">  
					
						<div class="col-lg-12" style="padding: 20px; margin-bottom: 10px;">
							<div class="col-lg-4">
							 <div class="form-group">
								<?php
								if($c_statusk == '2' && $a_statusk=='0')
								{
                                  ?>
								  <font color="red"><h4><b>Re-check request by 1st stage :: </b></h4></font><br>
								  =>&nbsp;&nbsp;<font color="red"><?php echo $nrtn1; ?></font>
								  <?php
								}
								if($c_statusk == '2' && $a_statusk=='1')
								{
                                  ?>
								  <font color="red"><h4><b>Re-check request by 2nd stage :: </b></h4></font><br>
								  =>&nbsp;&nbsp;<font color="red"><?php echo $nrtn2; ?></font>
								  <?php
								}
								if($c_statusk == '2' && $a_statusk=='2')
								{
                                  ?>
								  <font color="red"><h4><b>Re-check request by 3rd stage :: </b></h4></font><br>
								  =>&nbsp;&nbsp;<font color="red"><?php echo $nrtn3; ?></font>
								  <?php
								}
								?>
							 </div>
							</div>
							
						 
							
						</div>
					
						
						<div class="col-lg-12" style="padding: 20px; margin-bottom: 10px;">
							<div class="col-lg-4">
							 <div class="form-group">
							   <label for="org">Organization</label>
						       
								<select name="org" id="org" class="form-control" onchange="projLoad()" style="pointer-events: none;" readonly>
								<option value="">---Select Org---</option>
								<?php 
								$sqs = mysqli_query($con,"select * from prj_organisation where status='1'") or die(mysqli_error($con));
								while($rsm = mysqli_fetch_array($sqs))
								{
									$idds = $rsm['id'];
									$organisation = $rsm['organisation'];
									?>
									<option value="<?php echo $idds; ?>"<?php if($orgk == $idds){echo 'selected';}?>><?php echo $organisation; ?></option>
									<?php
								}
								?>
								</select>
								
							 </div>
							</div>
							
						 
							
						</div>
						
						
						
						<div class="col-lg-12" style="padding: 20px; margin-bottom: 10px;">

						    <div class="col-lg-3">
							 <div class="form-group">
							   <label for="perpose">Perpose</label>
							   
						       <select name="perpose" id="perpose" class="form-control" onchange="getParty()">
							   <option value="">---Select---</option>
							   <option value="Supplier"<?php if($perposek == 'Supplier'){echo 'selected';}?>>Supplier</option>
						
							   
							   </select>
							 </div>
							</div>
							
						<div class="col-lg-3">
							 <div class="form-group">
							   <label for="vendnm">Party</label>
						      <div id="loadparty">
				
							<select name="party" id="party" class="form-control">
								<option value="">Select Party</option>
								<?php 
								
										$sql_fetchs = mysqli_query($con, "SELECT * FROM prj_supplier where status='1' order by supplier_name");
									   
										while ($rowm = mysqli_fetch_object($sql_fetchs))
											{ 
											  $sid = $rowm->id;
											  $supplier_name = $rowm->supplier_name;
											  
											 ?>
											<option value="<?php echo $sid; ?>"<?php if($sid == $partyk){echo 'selected';}?>><?php echo $supplier_name; ?></option>
											<?php  
											  
											}
								
								?>
							</select>
							
							</div>
							 </div>
							</div>
							
							<div class="col-lg-3">
								<div class="form-group">
									<label for="pr_id">Project Name</label>
						           <div id="loadproj">
								   <select name="pr_id" id="pr_id" class="form-control" style="pointer-events: none;" readonly>
									<option value="">Select Project</option>
									<?php 
									$pjid = "";
									$pname = "";


									$sql_fetchs = mysqli_query($con, "SELECT x.prj_id, y.pname, y.id as pid FROM `prj_po_order` x, `prj_project` y WHERE x.`prj_id`=y.`id` AND x.`org_id`='$orgk' GROUP BY y.pname");

									while ($rowm = mysqli_fetch_object($sql_fetchs))
									{ 
									$pjid = $rowm->pid;
									$pname = $rowm->pname;

									?>
									<option value="<?php echo $pjid; ?>"<?php if($pjid == $pr_idk){echo 'selected';}?>><?php echo $pname; ?></option>
									<?php  

									}

									?>
									</select>
								   </div>
								</div>
							</div>
							

					
							
			 
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="cday">Credit Days</label>
						       <input type="text" name="cday" id="cday" class="form-control" placeholder="Enter only numbers .........." autocomplete="off" onkeypress="return isNumberKey(event);" value="<?php echo $cdayk; ?>">
							 </div>
							</div>
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="esd">Exp Supply Date</label>
						       <input type="text" name="esd" id="esd" class="form-control" value="<?php echo date('d-m-Y',strtotime($esdk)); ?>">
							 </div>
							</div>
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="eed">Exp Expiery Date</label>
						       <input type="text" name="eed" id="eed" class="form-control" value="<?php echo date('d-m-Y',strtotime($eedk)); ?>">
							 </div>
							</div>
							

				           <div id="podtl"></div>
						   
						   
				 <div class="row">
                    <div class="col-lg-12">

                 
                        <div class="col-lg-3">              
                            <div class="form-group">
                              <label for="pono">PO No. :</label>
                            </div>
                        </div>
                         <div class="col-lg-2">              
                            <div class="form-group">
                              <label for="amnt">Amount :</label>
                            </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <button class="btn btn-primary btn-xs add_field_button">+</button>
                          </div>
                     </div>
                    </div>
					
				<?php 
			  $i = 1;
			  $totam = 0;

			  $sql = mysqli_query($con,"select * from lcr_po_dtls where status=1 and lcr_id='$lcidk'") or die(mysqli_error($con));
			 while($row = mysqli_fetch_object($sql))
			 {
				 
				 
				$rcid = $row->id;
				$po_noz = $row->po_no;
				$amnt = $row->amnt;

				$totam += $amnt;
				
					/*  $mattw = mysqli_query($con,"SELECT * FROM `prj_po_order` WHERE id='$po_noz'");
						while ($rowmsw = mysqli_fetch_object($mattw))
						{ 
						$po_nos = $rowmsw->po_no;
						}*/
						
						
						?>
					     <div class="col-lg-12 ">
                           <div class="col-lg-3">
                                  <div class="form-group">
                                    
                                                
							 <select name="pono[]" id="pono" class="form-control" onchange="amntLoad(this.value,1)" required>
								<option value="">---Select PO ---</option>
								<?php 
								$sqs = mysqli_query($con,"select * from prj_po_order where prj_id='$pr_idk' and org_id='$orgk' and status='1'") or die(mysqli_error($con));
								while($rsm = mysqli_fetch_array($sqs))
								{
									$poid = $rsm['id'];
									$po_no = $rsm['po_no'];
									?>
									<option value="<?php echo $poid; ?>"<?php if($poid == $po_noz){echo 'selected';}?>><?php echo $po_no; ?></option>
									<?php
								}
								?>
								</select>
										  
                                      
                                  </div>
                            </div>
                            <div class="col-lg-2">   
                                    <div class="form-group">
									<div class="amnts1">
										<input type="text" readonly name="amnt[]" id="amnt" class="form-control" value="<?php echo $amnt; ?>">
										</div>
                                    </div>
                            </div>
							
                      </div>
						
						<?php
				
			 }
			?>

 
                    <div class="input_fields_wrap">                                     
                     </div>
					         <div class="col-lg-12 ">
                           <div class="col-lg-3" style="text-align:right;">
                                  <div class="form-group"><br>
                                   <label for="tot">Total :</label> 
                                  </div>
                            </div>
                            <div class="col-lg-2">   
                                    <div class="form-group">
										<input type="text" readonly name="amntt" id="amntt" class="form-control" value="<?php echo $totam; ?>">
                                    </div>
                                 </div>
                                </div>
           

           </div>
						   
							
							</div>
							
					
					<div class="row">
                    <div class="col-lg-12">

                 
                        <div class="col-lg-3">              
                            <div class="form-group">
                              <label for="ot">Other Terms :</label>
                            </div>
                        </div>
                     
                        <div class="col-lg-2">
                          <div class="form-group">
                            <button class="btn btn-primary btn-xs add_field_buttons">+</button>
                          </div>
                     </div>
                    </div>
					
			<?php 
			$i = 1;
		  $sql = mysqli_query($con,"select * from lcr_other_terms where status=1 and lcr_id='$lcidk'") or die(mysqli_error($con));
		 while($row = mysqli_fetch_object($sql))
		 {
			 
			 
			$rcid = $row->id;
			$txt = $row->txt;

				?>
			        <div class="col-lg-12 ">
                
                            <div class="col-lg-4">   
                                    <div class="form-group">
									<div class="txt">
										<input type="text" name="txt[]" id="txt" class="form-control" required value="<?php echo $txt; ?>">
										</div>
                                    </div>
                            </div>
                      </div>
						
						<?php
				
			 }
			?>

                   
                
                      
                    <div class="input_fields_wraps">                                     
                     </div>
					   
           

           </div>
							
						   <div id="getdtll">
					
							</div>
							
							
			

			
					     <div class="col-lg-12">
							 <div class="form-group">
							   <label for="descpp">Description.</label>
						       <textarea name="descpp" id="descpp" class="form-control" placeholder="Description. ....."><?php echo $descppk; ?></textarea>
							 </div>
							</div>	

			

	 
					</div>

				<div class="col-lg-12"><br>
				   <input type="submit" name="submit" id="submit"
   value="Update LCR" class="btn btn-success mr-2" style="float:right;">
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
        
          function getValues() {
            var amnt = 0;
            var tot = 0;
            
            var obj = document.getElementsByTagName("input");
            
            for(var i=0; i<obj.length; i++) {
              if(obj[i].name == "amnt[]"){ 
                var amnt = obj[i].value;
				tot = (parseFloat(tot) + parseFloat(amnt)).toFixed(2);
              }
            }
			
			if(tot > 0)
			{
              document.getElementById('amntt').value = tot;
			}
			

            
         
		  }
		  </script>

        
    
<script type="text/javascript">
$(function() {
//$("#org").chosen();
$("#perpose").chosen();
$("#party").chosen();
//$("#pr_id").chosen();
});
</script>
    </body>
</html>
