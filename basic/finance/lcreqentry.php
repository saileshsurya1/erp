<?php 
require_once('../auth.php'); 
require_once('../config.php'); 
?>
<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcentry.php <self page name>
# About Page: This page is used for lc add page.
# Creation By: Saheb sir <who created the page>
# Creation Date: 2021-08-02 <page creation date>
# Modification By: Sambit Kumar Pati <who recently modified this page>
# Modification Date: 2021-08-31 <page modification date>
# Linked Page(s): lcreqlist.php, get_project_lc.php ,  get_party.php,  get_podtls.php <pages name that link with this page>
# Database Tables: lcr, lcr_req_aprv,lcr_other_terms, lcr_po_dtls <tables name that link with this page>
-->

<?php 
$created_by =$_SESSION['ERP_SESS_ID'];
$current_date = date("Y-m-d H:i:s");
$todaydate = date("Y-m-d");
$edt = date('d-m-Y');
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
	$cnnn = $rrs['fullname'];
}

if(isset($_POST['submit'])) // Add query
{  
	$org = $_POST['org'];
	$perpose = $_POST['perpose'];
	$party = $_POST['party'];
	$pr_id = $_POST['pr_id'];
	$esd = date('Y-m-d',strtotime($_POST['esd']));
	$eed = date('Y-m-d',strtotime($_POST['eed']));
	$cday = $_POST['cday'];
	$descpp = $_POST['descpp'];
	$prrecd=mysqli_query($con,"SELECT lcrno from `fin_lcr` where status='1' ORDER BY `id` DESC limit 1");
	$cntrd=mysqli_num_rows($prrecd);
	if($cntrd>0)
	{
		$rqnodata=mysqli_fetch_object($prrecd);
		$pr_reqno = $rqnodata->lcrno;
		$get=explode("-",$pr_reqno);
		$incr=$get[1]+1;
		$str='LCR-';
		$str.=$incr;
		$lcrnumber=$str;
	}
	else{
		$lcrnumber='LCR-1';
	}
  	$query = mysqli_query($con,"INSERT INTO `fin_lcr`(org,purpose,lcrno,lcrdt,party,pr_id,cday,esd,eed,descpp,enter_by,dt,created_by,created_on) VALUES ('$org', '$perpose', '$lcrnumber', '$todaydate', '$party','$pr_id', '$cday', '$esd', '$eed', '$descpp', '$empid', '$todaydate','$created_by','$current_date')") or die(mysqli_error($con));

	$lid = mysqli_insert_id($con);
	$txtq = count($_POST['txt']);
	$insertsql=mysqli_query($con,"INSERT INTO fin_lcr_req_aprv (lc_rq_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$lid','0','0','$created_by','$descpp','$current_date')");
	for ($j = 0; $j < $txtq ; $j++) {
		if(isset($_POST['txt'][$j])){
			$txt = $_POST['txt'][$j];
		}else{
			$txt = '';    //
		}  
		$queryq1 = "INSERT INTO `fin_lcr_other_terms` (lcr_id,txt) VALUES ('$lid','$txt')";
		$sql1 = mysqli_query($con , $queryq1) or die(mysqli_error($con));
	}
	$po_no = count($_POST['pono']);   
// 
	for ($i = 0; $i < $po_no ; $i++) {
		if(isset($_POST['pono'][$i])){ $pono = $_POST['pono'][$i]; }else{ $pono = 0; }
		if(isset($_POST['amnt'][$i])){ $amnt = $_POST['amnt'][$i]; }else{ $amnt = 0; }
		$queryq = "INSERT INTO `fin_lcr_po_dtls`(lcr_id,po_no,amnt) VALUES ('$lid','$pono','$amnt')";
		$sql = mysqli_query($con , $queryq) or die(mysqli_error($con));
	}
	if($query){
		$msg="LCR Submitted Successfully  ...";
	}
}


if(isset($_POST['update'])) // Add query
{  
	$id=$_GET['id'];
	$org = $_POST['org'];
	$perpose = $_POST['perpose'];
	$party = $_POST['party'];
	$pr_id = $_POST['pr_id'];
	$esd = date('Y-m-d',strtotime($_POST['esd']));
	$eed = date('Y-m-d',strtotime($_POST['eed']));
	$cday = $_POST['cday'];
	$descpp = $_POST['descpp'];

  	$query = mysqli_query($con,"UPDATE `fin_lcr` SET org ='$org',purpose ='$perpose',  party ='$party', pr_id = '$pr_id', cday ='$cday' ,esd='$esd' ,eed ='$eed',descpp='$descpp',recheck_status='0' WHERE id='$id' ") or die(mysqli_error($con));
  	$qwertyqry = mysqli_query($con,"DELETE FROM `fin_lcr_other_terms` WHERE lcr_id='$id' ") or die(mysqli_error($con));
  	$qwertyqry = mysqli_query($con,"DELETE FROM `fin_lcr_po_dtls` WHERE lcr_id='$id' ") or die(mysqli_error($con));

	$txtq = count($_POST['txt']);

	for ($j = 0; $j < $txtq ; $j++) {
		if(isset($_POST['txt'][$j])){
			$txt = $_POST['txt'][$j];
		}else{
			$txt = '';    //
		}
		$queryq1 = "INSERT INTO `fin_lcr_other_terms` (lcr_id,txt) VALUES ('$id','$txt')";
		$sql1 = mysqli_query($con , $queryq1) or die(mysqli_error($con));
	}
	$po_no = count($_POST['pono']);
	for ($i = 0; $i < $po_no ; $i++) {
		if(isset($_POST['pono'][$i])){ $pono = $_POST['pono'][$i]; }else{ $pono = 0; }
		if(isset($_POST['amnt'][$i])){ $amnt = $_POST['amnt'][$i]; }else{ $amnt = 0; }
		$queryq = "INSERT INTO `fin_lcr_po_dtls`(lcr_id,po_no,amnt) VALUES ('$id','$pono','$amnt')";
		$sql = mysqli_query($con , $queryq) or die(mysqli_error($con));
	}
	if($query){ 
		$msg="LCR Updated Successfully  .....";
	}
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>LCR No. Entry : Suryam Group</title>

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
	$('#loadproj').load('get_project_lc.php?org='+org).fadeIn('fast');
}

function getParty()
{
	var perpose = document.getElementById('perpose').value;
	var org = document.getElementById('org').value;
	$('#loadparty').load('get_party.php?perpose='+perpose).fadeIn('fast'); 
    //$('#loadparty').load('get_party.php?perpose='+perpose).fadeIn('fast');
}

function getPo()
{
	var org = document.getElementById('org').value;
	var party = document.getElementById('party').value;
    var pr_id = document.getElementById('pr_id').value;
    //alert("org = "+org+" party = "+party+" pr_id = "+pr_id);
    if(org!='' && party!='' && pr_id!=''){
    	$('#podtl').load('get_podtls.php?org='+org+'&party='+party+'&pr_id='+pr_id).fadeIn('fast');
    }else{
    	$('#podtl').load('get_podtls.php?org='+org+'&party='+party+'&pr_id='+pr_id).fadeOut('fast');
    }
}  




</script>

<script>

	$(document).ready(function(){
		// party pr_id cday esd eed
	$("#submit").click(function(){
		
	var org = $("#org").val();	
	var perpose = $("#perpose").val();
	var party = $("#party").val();
	var pr_id = $("#pr_id").val();
	var dtt = $("#dtt").val();
	var vendnm = $("#vendnm").val();
	var jobordr = $("#jobordr").val();
	var billstate = $("#billstate").val();
	var cday = $("#cday").val();
	var esd = $("#esd").val();
	var eed = $("#eed").val();

	if( org ==''){
	alert("Select Organization ..........");
	$("#org").focus();
	return false;
	}

	if( perpose ==''){
	alert("Select Perpose .........");
	$("#perpose").focus();
	return false;
	}

	if( party ==''){
	alert("Select Supplier . ......");
	$("#party").focus();
	return false;
	}
	
	if(pr_id ==''){
	alert("Please select project ......");
	$("#pr_id").focus();
	return false;
	}

	if( cday ==''){
	alert("Enter Credit Days .......");
	$("#cday").focus();
	return false;
	}
	
   if( esd ==''){
	alert("Enter Starting Date .......");
	$("#esd").focus();
	return false;
	}

	if( eed ==''){
	alert("Enter Expire Date ......");
	$("#eed").focus();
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
             $(wrappers).append('<div class="col-lg-12" id="append"><div class="col-lg-4"><div class="form-group"><input type="text" name="txt[]" id="txt" class="form-control" required></div></div><div class="col-lg-2"><button class="btn btn-danger btn-xs " id="remove_field" style="margin-top:3px;">X</button></div>'); 
            //add input box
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
                        <h4 class="page-header">LCR No. Entry</h4>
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
					<a href="lcreqlist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
				</span><br><br>

				<?php 
					if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

				
					<?php 
					if(isset($_GET['id'])){
					$id=$_GET['id'];
					// echo "id = ".$id;
					$query = mysqli_query($con,"SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c WHERE x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` and x.`pr_id`=a.`id` and x.`enter_by`=c.`id` and x.`id`='$id'");
					$fetcheddata = mysqli_fetch_object($query);
					} ?>
					<input type="hidden" name="rcrdid" id="rcrdid" value="<?php if(isset($_GET['id'])){ echo $id; } ?>" >
					<div class="fieldVendor">
						<div class="col-lg-12" style="padding: 20px; margin-bottom: 10px;">
							<div class="col-lg-4">
							 <div class="form-group">
							   <label for="org">Organization</label>
								<select name="org" id="org" class="form-control" onchange="projLoad(),getPo()">
								<?php
								if(isset($_GET['id'])){
									echo "<option value='$fetcheddata->org'>$fetcheddata->organisation</option>";
								}
								?>
								<option value="">---Select Org---</option>
								<?php
								$sqs = mysqli_query($con,"SELECT DISTINCT y.`id`, y.`organisation` FROM `fin_lclimit` x,`prj_organisation` y WHERE x.`orgid`=y.`id` ORDER BY x.`id` and y.`status`='1' ") or die(mysqli_error($con));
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
								<!--   -->
							 </div>
							</div>	
						</div>

						<div class="col-lg-12" style="padding: 20px; margin-bottom: 10px;">
						    <div class="col-lg-3">
							 <div class="form-group">
							   <label for="perpose">Purpose</label>						   
						       <select name="perpose" id="perpose" class="form-control" onchange="getParty()">
						       <?php 
								if(isset($_GET['id'])){
									echo "<option value='$fetcheddata->purpose'>$fetcheddata->purpose</option>";	
								}
								?>
							   <option value="">---Select---</option>
							   <option value="Supplier">Supplier</option>
							   </select>
							   
							 </div>
							</div>
							
						<div class="col-lg-3">
							 <div class="form-group">
							   <label for="vendnm">Party</label>
						      <div id="loadparty">
				
							<select name="party" id="party" class="form-control" onchange="getPo()">
								<?php 
								if(isset($_GET['id']))
								{
									echo "<option value='$fetcheddata->party'>$fetcheddata->supplier_name</option>";
									$sql_fetchs = mysqli_query($con, "SELECT * FROM prj_supplier where status='1' order by supplier_name");
									while ($rowm = mysqli_fetch_object($sql_fetchs))
									{ 
										$sid = $rowm->id;
										$supplier_name = $rowm->supplier_name;?>
										<option value="<?php echo $sid; ?>"><?php echo $supplier_name; ?></option>
									<?php 
									}
								}
										?>
								<option value="">Select Party</option>
							</select>
							
							</div>
							 </div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="pr_id">Project Name</label>
						           <div id="loadproj">
								   <select name="pr_id" id="pr_id" class="form-control" >
									<?php 
									if(isset($_GET['id']))
									{
										echo "<option value='$fetcheddata->pr_id'>$fetcheddata->pname</option>";
										$sql_fetchs = mysqli_query($con, "SELECT x.`prj_id`, y.`pname`, y.`id` as pid FROM `prj_po_order` x, `prj_project` y WHERE x.`prj_id`=y.`id` AND x.`org_id`='$fetcheddata->org' GROUP BY y.`pname`");
										while ($rowm = mysqli_fetch_object($sql_fetchs))
										{
											$pjid = $rowm->pid;
											$pname = $rowm->pname; ?>
											<option value="<?php echo $pjid; ?>"><?php echo $pname; ?></option>
										<?php  
										}
									}
									?>
									<option value="">Select Project</option>
									</select>
								   </div>
								</div>
							</div>
							

					
							
			 
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="cday">Credit Days</label>
						       <input type="text" name="cday" id="cday" class="form-control" value="<?php 
								if(isset($_GET['id'])){ echo $fetcheddata->cday; } ?>" placeholder="Enter only numbers ...." autocomplete="off" onkeypress="return isNumberKey(event);">
							 </div>
							</div>

							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="esd">Exp Supply Date</label>
							   
						       <input type="text" name="esd" id="esd" value="<?php 
								if(isset($_GET['id'])){ $sdt=$fetcheddata->esd; $sDate = date("d-m-Y", strtotime($sdt)); echo $sDate; } ?>" class="form-control">
							 </div>
							</div>
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="eed">Exp Expiry Date</label>
						       <input type="text" name="eed" id="eed" value="<?php 
								if(isset($_GET['id'])){ $sdt=$fetcheddata->eed; $sDate = date("d-m-Y", strtotime($sdt)); echo $sDate; } ?>" class="form-control">
							 </div>
							</div>

				           <div id="podtl"></div>
							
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

	                   <div class="input_fields_wraps">
	                   	<?php
	                        if(isset($_GET['id'])) 
	                        {
	                        	$sqlquery=mysqli_query($con,"SELECT * FROM `fin_lcr_other_terms` WHERE lcr_id='$id'  ");
								while($data=mysqli_fetch_object($sqlquery)){ ?>
									<div class="col-lg-12" id="append">
				                		<div class="col-lg-4">   
			                                    <div class="form-group">
													<div class="txt">
														<input type="text" name="txt[]" id="txt" value="<?php echo $data->txt; ?>" class="form-control" required autocomplete="off">
													</div>
			                                    </div>
			                            </div>
			                            <div class="col-lg-2"><button class="btn btn-danger btn-xs " id="remove_field" style="margin-top:3px;">X</button></div>
				                    </div>
							<?php
	                        	}
	                        }else{ ?>
	                    <div class="col-lg-12">
	                		<div class="col-lg-4">
                                    <div class="form-group">
										<div class="txt">
											<input type="text" name="txt[]" id="txt" class="form-control" required autocomplete="off">
										</div>
                                    </div>
                            </div>
	                    </div>
	                <?php } ?>
	                      
						 

						</div>
					
					</div>
							
					<div id="getdtll">
					</div>
					     <div class="col-lg-12">
							 <div class="form-group">
							   <label for="descpp">Description</label>
						       <textarea name="descpp" required id="descpp" class="form-control" placeholder="Description Here......"><?php if(isset($_GET['id'])){ echo $fetcheddata->descpp; } ?></textarea>
							 </div>
							</div>
	 
					</div>

				<div class="col-lg-12"><br>
     		     <input type="submit" name="<?php if(isset($_GET['id'])){ echo "update"; }else{ echo "submit"; } ?>" id="<?php if(isset($_GET['id'])){ echo "update"; }else{ echo "submit"; } ?>" value="<?php if(isset($_GET['id'])){ echo "UPDATE"; }else{ echo "SUBMIT"; } ?>" class="btn btn-success mr-2" style="float:right;">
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
<script type="text/javascript">
$(function() {
$("#org").chosen();
$("#perpose").chosen();
$("#party").chosen();
$("#pr_id").chosen();
});
</script>

<?php 
	if(isset($_GET['id'])){ ?>

<script type="text/javascript">
$(document).ready(function () {
    loadmypage();
  });
function loadmypage()
{
	var org = document.getElementById('org').value;
	var party = document.getElementById('party').value;
	var pr_id = document.getElementById('pr_id').value;
	var id = document.getElementById('rcrdid').value;
    if(org!='' && party!='' && pr_id!=''){
     $('#podtl').load('get_podtls.php?orgedit='+org+'&partyedit='+party+'&pr_idedit='+pr_id+'&id='+id).fadeIn('fast');
    }else{
     $('#podtl').load('get_podtls.php?org='+org+'&party='+party+'&pr_id='+pr_id).fadeOut('fast');
    }
}
</script>
 <?php } ?>
    </body>
</html>
