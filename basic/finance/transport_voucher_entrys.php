<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../workflownotif.php'); ?>
<?php
   $edt = date('d-m-Y');
   $cdt = date('Y-m-d');
   $empid = $_SESSION['ERP_SESS_ID'];
   $sq = mysqli_query($con,"select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
   while($rrs=mysqli_fetch_array($sq)){
   	$cnnn = $rrs['fullname'];
   }
   
   $matts = "SELECT * FROM prj_transport WHERE tport_status='1' AND status= '1'";
   $ftchmatts = mysqli_query($con,$matts);
   
   if(isset($_POST['submit'])) 
   {  
   
       $refno = 0;
   	$sqr = mysqli_query($con,"select * from transport_entry order by id desc") or die(mysqli_error($con));
   	while($rrsr=mysqli_fetch_object($sqr))
   	{
   		$refno = $rrsr->refno;
   	}
   	$reff = $refno + 1;
   	$created_on = date('Y-m-d H:i:s');                          
   	$random = rand(100000,999999);
   
   	$enteredby = $_POST['enteredby'];
   	
   
   	$invtp = $_POST['invtp'];
   	$invno = $_POST['invno'];
   	$dtt = date('Y-m-d',strtotime($_POST['dtt']));
   	$transporter = $_POST['transporter'];
   	$pr_id = $_POST['pr_id'];
   	$subproj = $_POST['subproj'];
   	$is_rcm_applicable = $_POST['is_rcm_applicable'];
   	$billstate = $_POST['billstate'];
   	$org = $_POST['orgs'];
   	$descpp = $_POST['descpp'];
   	
   	
   
   	$query = mysqli_query($con,"INSERT INTO `transport_entry` (refno,enterby,empcode,cdat,invtype,invno,userdate,transporter,project,subproj,is_rcm_applicable,billstate,org,uniqids,edt,eby,status,descpp) VALUES ('$reff', '$enteredby', '$empid', '$cdt', '$invtp','$invno', '$dtt', '$transporter', '$pr_id', '$subproj', '$is_rcm_applicable', '$billstate', '$org', '$random', '$cdt', '$empid', '1','$descpp')") or die(mysqli_error($con));
   	
   	$lid = mysqli_insert_id($con);
   	
   
   	
   	$tra = count($_POST['transportig_charg']);            
   
   	for ($i=0; $i < $tra ; $i++) { 
   	
   
   	if(isset($_POST['transportig_charg'][$i])){$transportig_charg = $_POST['transportig_charg'][$i];}else{$transportig_charg = "";}
   	if(isset($_POST['hsn'][$i])){$hsn = $_POST['hsn'][$i];}else{$hsn = 0;}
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
   
   
   		
       $query = "INSERT INTO `transport_details` (trans_inv_id,uniqids,transportig_charg,hsn,qty,rt,amnt,igst,igstamnt,cgst,cgstamnt,sgst,sgstamnt,totalamnt,edt,eby,status) VALUES ('$lid','$random','$transportig_charg','$hsn','$qty','$rt','$amnt','$igst','$igstamnt','$cgst','$cgstamnt','$sgst','$sgstamnt','$totalamnt','$cdt','$empid','1')";
   
   		$sql = mysqli_query($con , $query) or die(mysqli_error($con));
   	}
   	
   	
   	  $errors= array();
         $file_name = $_FILES['attchfile']['name'];
         $file_size =$_FILES['attchfile']['size'];
         $file_tmp =$_FILES['attchfile']['tmp_name'];
   
         $file_ext=strtolower(end(explode('.',$_FILES['attchfile']['name'])));
         
         $extensions= array("jpeg", "jpg", "pjpeg", "pjp", "png","pdf");   //Sreedhar changed this one
         
         if(in_array($file_ext,$extensions)=== false){
            $errors[]="extension not allowed, please choose a JPEG or pdf file.";
         }
         
         if($file_size > 52428880){   //modified by sreedhar
            $errors[]='File size must be excately 5 MB';
         }
         
         if(empty($errors)==true){
   		  if(!file_exists($lid))
   		  {
   			  mkdir("voucher_upload/".$lid);
   		  }
   		 $pth = "voucher_upload/".$lid."/".$file_name; 
            move_uploaded_file($file_tmp,$pth);
   		 $squpdt = mysqli_query($con,"update transport_entry set doc_path='$pth' where id='$lid'") or die(mysqli_error($con));
            
         }else{
           echo "Something went wrong in file upload process ........";
         }
   
   
   	if ($sql) {
   		//=========Work Flow Notification============
   			$created_on= date('Y-m-d H:i:s');
   			$page_url="finance/transport_edit.php?id=$lid";
   			$type_name="Transport Invoice"; 
   			$msg=$type_name." ".$invno." is Pending for Commercial Approval";
   			$apprv_id="541,536,740";//manoj,sasmita,rahul
   			//saveNotice($con,$lid,$type_name,$invno,$page_url,'',$msg,$apprv_id,$empid,$created_on);
            	sendWfnotification($con, $msg, $lid, $type_name, $invno, '', $apprv_id, $page_url, $empid)			
   		//=========Work Flow Notification============
   		?>
         <script>
            alert('Voucher Generated Successfully......');
            document.location = "transport_voucher_entry.php";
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
      <title>Voucher Entry Transport : Suryam Group</title>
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
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <link rel="shortcut icon" href="images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->        
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>	
      <!-- select2 -->
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <!-- select2 -->
  
      <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <script>
         if ( window.history.replaceState ) {
         	window.history.replaceState( null, null, window.location.href );
         }
         $(document).ready(function() {
         	startclock ();
         	/*$("#pr_id").change(function() { 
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
         	});*/
         
         	$("#submit").click(function(){
         		var orgs = $("#orgs").val();	
         		var billstate = $("#billstate").val();
         		var dtt = $("#dtt").val();
         		var transporter = $("#transporter").val();
         		var transtateid = $("#transtateid").val();
         		var invno = $("#invno").val();
         		var pr_id = $("#pr_id").val();
         		var subproj = $("#subproj").val();
         		var is_rcm_applicable = $("#is_rcm_applicable").val();
               var attchfile = $("#attchfile").val();
         		var gsttype = $("#gsttype").val();
         		var descpp = $("#descpp").val();
         		var issubprjempty=0;
         		var isbmempty=0;
         		var isqtyempty=0;
         		var isrtempty=0;
         		var isigstempty=0;
         		var iscgstempty=0;
         		var issgstempty=0;
         
         		if(orgs ==''){
         			//$('#org').css("border","2px solid #ec1313");
         			//alert("Select Organization ..........");
         			$("#errormsg").html("! Please Select Organization");
         			$("#errordiv").show().delay(6000).fadeOut();
         			$("#orgs").focus();
         			return false;
         		}else if(billstate ==''){
         			$("#errormsg").html("! Please Select Organization Billing State");
         			$("#errordiv").show().delay(6000).fadeOut();
         			$("#billstate").focus();
         			return false;
         		}else if(dtt ==''){
         			$("#errormsg").html("! Please Select Invoice Date");
         			$("#errordiv").show().delay(6000).fadeOut();
         			$("#dtt").focus();
         			return false;
         		}else if(transporter ==''){
         			$("#errormsg").html("! Please Select Transporter");
         			$("#errordiv").show().delay(6000).fadeOut();
         			$("#transporter").focus();
         			return false;
         		}else if(transtateid ==''){
         			$("#errormsg").html("! Please Select Transporter with Billing State");
         			$("#errordiv").show().delay(6000).fadeOut();
         			$("#transporter").focus();
         			return false;
         		}else if(invno ==''){
         			$("#errormsg").html("! Please Enter Invoice Number");
         			$("#errordiv").show().delay(6000).fadeOut();
         			$("#invno").focus();
         			return false;
         		}else if(pr_id ==''){
         			$("#errormsg").html("! Please Select Project");
         			$("#errordiv").show().delay(6000).fadeOut();
         			$("#pr_id").focus();
         			return false;
         		}else if(subproj ==''){
         			$("#errormsg").html("! Please Select Sub Project");
         			$("#errordiv").show().delay(6000).fadeOut();
         			$("#subproj").focus();
         			return false;
         		}else if(is_rcm_applicable ==''){
         			$("#errormsg").html("! Is RSM Applicable is Mandatory");
         			$("#errordiv").show().delay(6000).fadeOut();
         			$("#is_rcm_applicable").focus();
         			return false;
         		}else if(attchfile ==''){
                  $("#errormsg").html("! Voucher Attachment is Mandatory");
                  $("#errordiv").show().delay(6000).fadeOut();
                  $("#attchfile").focus();
                  return false;
               }
         
         		$(".tcharge").each(function (item) {
         			var hsn=$(this).parent().parent().find('.hsn').val();
         			var qty=$(this).parent().parent().find('.qty').val();
         			var rt=$(this).parent().parent().find('.rt').val();
         			var igst=$(this).parent().parent().find('.igst').val();
         			var cgst=$(this).parent().parent().find('.cgst').val();
         			var sgst=$(this).parent().parent().find('.sgst').val();
         			//alert("bm="+bm);
         			if($(this).val()==""){
         				$("#errormsg").html("! Please Select T.Charges");
         				$("#errordiv").show().delay(6000).fadeOut();
         				$(this).focus();
         				issubprjempty=Number(issubprjempty+1);
         				return false;
         			}
         			else if(hsn==""){
         				$("#errormsg").html("! Please Enter HSN");
         				$("#errordiv").show().delay(6000).fadeOut();
         				$(this).parent().parent().find('.hsn').focus();
         				isbmempty=Number(isbmempty+1);
         				return false;
         			}
         			else if(qty==""){
         				$("#errormsg").html("! Please Enter Quantity");
         				$("#errordiv").show().delay(6000).fadeOut();
         				$(this).parent().parent().find('.qty').focus();
         				isqtyempty=Number(isqtyempty+1);
         				return false;
         			}
         			else if(rt==""){
         				$("#errormsg").html("! Please Enter Rate");
         				$("#errordiv").show().delay(6000).fadeOut();
         				$(this).parent().parent().find('.rt').focus();
         				isrtempty=Number(isrtempty+1);
         				return false;
         			}
         			else if(is_rcm_applicable==0 && gsttype==1 && igst==""){
         				$("#errormsg").html("! Please Select IGST");
         				$("#errordiv").show().delay(6000).fadeOut();
         				$(this).parent().parent().find('.igst').focus();
         				isigstempty=Number(isigstempty+1);
         				return false;
         			}
         			else if(is_rcm_applicable==0 && gsttype==2 && cgst==""){
         				$("#errormsg").html("! Please Select CGST");
         				$("#errordiv").show().delay(6000).fadeOut();
         				$(this).parent().parent().find('.cgst').focus();
         				iscgstempty=Number(iscgstempty+1);
         				return false;
         			}
         			else if(is_rcm_applicable==0 && gsttype==2 && sgst==""){
         				$("#errormsg").html("! Please Select SGST");
         				$("#errordiv").show().delay(6000).fadeOut();
         				$(this).parent().parent().find('.sgst').focus();
         				issgstempty=Number(issgstempty+1);
         				return false;
         			}
                 });
         
                 if(issubprjempty>0 || isbmempty>0 || isqtyempty>0 || isrtempty>0 || isigstempty>0 || iscgstempty>0 || issgstempty>0){
                 	return false;
                 }else if(descpp ==''){
         			$("#errormsg").html("! Please Enter Description");
         			$("#errordiv").show().delay(6000).fadeOut();
         			$("#descpp").focus();
         			return false;
         		}else{
         			return true;
         		}
         
         	});
         
         	$("#orgs").change(function() { 
         		$("#org_gst").val("");
         		var org_id = $(this).val();
         		resetvendmat();
         		if(org_id != "") {
         			$.ajax({
         				url:"util3.php",
         				data:{action:"getbillstate",org_id:org_id},
         				type:'POST',
         				success:function(response) {
         					var resp = $.trim(response);
         					$("#billstate").html(resp);
         				}
         			});
         		} 
         		else {
         			$("#billstate").html("<option value=''>No Bill State Found</option>");
         		}
         	});
         });
         
         function getorggst(){
         	//$("#pageloader").show();
         	var org=$("#orgs").val();
         	var stateid=$("#billstate").val();
         	var transporter=$("#transporter").val();
         	var pr_id=$("#pr_id").val();
         	var subproj=$("#subproj").val();
         	var transtateid=$("#transtateid").val();
         	var is_rcm=$("#is_rcm_applicable").val();
         	if(stateid!=""){
         		$.ajax({
         			url: "util3.php",
         			type: "POST",
         			data: {action : "getorggst",stateid:stateid,org:org},
         			success: function(res){
         				var gst_no = JSON.parse(res);
         				$("#org_gst").val(gst_no);
         				//$("#transportsec").show();
         				//$("#transporter").chosen();
         				if(transtateid!="" && pr_id!="" && subproj!="" && is_rcm!=""){
         					if(transtateid==stateid){
         						$("#gsttype").val(2);
         					}else{
         						$("#gsttype").val(1);
         					}
         					var gsttype=$("#gsttype").val();
         					$('#getdtll').load('getdtls2.php?is_rcm_applicable='+is_rcm+'&bst='+stateid+'&transporter='+transporter+'&gsttype='+gsttype).fadeIn('fast');
         					$("#mat_dtl_div").show();
         				}else{
         					$("#mat_dtl_div").hide();
         				}							
         			}
         		});
         	}else{
         		resetvendmat();
         		$("#errormsg").html("! Please Select Organization Billing State");
         		$("#errordiv").show().delay(6000).fadeOut();
         		$("#billstate").focus();
         	}
         	//$("#pageloader").hide();					
         }
         
         function resetvendmat(){
         	//$("#transportsec").hide();
         	$("#mat_dtl_div").hide();
         	$("#org_gst").val("");
         	$("#is_rcm_applicable").val("");
         	//$("#transporter").val("");
         	//$("#transtate").val("");
         	//$("#transtateid").val("");
         	//$("#transgst").val("");
         	//$("#invno").val("");
         	//$("#pr_id").val("");
         	//$("#pr_id").html("<option value=''>Select Project</option>");
         	//$("#subproj").val("");
         	//$("#subproj").html("<option value=''>Select Sub Project</option>");
         	//$('#getdtll').load('getdtls2.php').fadeIn('fast');
         }
         
         function resetmat(){
         	$("#mat_dtl_div").hide();
         	//$("#transporter").val("");
         	$("#transtate").val("");
         	$("#transtateid").val("");
         	$("#transgst").val("");
         	$("#is_rcm_applicable").val("");
         	//$("#invno").val("");
         	//$("#pr_id").val("");
         	//$("#pr_id").html("<option value=''>Select Project</option>");
         	//$("#subproj").val("");
         	//$("#subproj").html("<option value=''>Select Sub Project</option>");
         	//var gsttype=$("#gsttype").val();
         	//$('#getdtll').load('getdtls2.php?gsttype='+gsttype).fadeIn('fast');
         }
         
         function gettransdtl(transid){
         	$("#mat_dtl_div").hide();
         	$("#invno").val("");
         	if(transid!=""){
         		$.ajax({
         			url: "util3.php",
         			type: "POST",
         			data: {action : "gettransdtl",transid:transid},
         			success: function(res){
         				var jsonarray = JSON.parse(res);
         				var gst_no=jsonarray["gst_no"];
         				var bilstate=jsonarray["bilstate"];
         				var sname=jsonarray["sname"];
         				$("#transtate").val(sname);
         				$("#transtateid").val(bilstate);
         				$("#transgst").val(gst_no);							
         				if(bilstate>0){
         					//$('#loadproj').load('get_project.php?id='+transid).fadeIn('fast');
         					var orgbillstate=$("#billstate").val();
         					if(orgbillstate==bilstate){
         						$("#gsttype").val(2);
         					}else{
         						$("#gsttype").val(1);
         					}
         				}else{
         					//$("#pr_id").val("");
         					//$("#pr_id").html("<option value=''>Select Project</option>");
         					//$("#subproj").val("");
         					//$("#subproj").html("<option value=''>Select Sub Project</option>");
         					$("#errormsg").html("! Please Select a Transporter with Billing State.");
         					$("#errordiv").show().delay(6000).fadeOut();
         				}								
         			}
         		});
         	}else{
         		resetmat();
         	}					
         }
         
         function chktrans(){
         	var transporter=$("#transporter").val();
         	var transtateid=$("#transtateid").val();
         	if(transporter==""){
         		$("#invno").val("");
         		$("#errormsg").html("! Please Select Transporter");
         		$("#errordiv").show().delay(6000).fadeOut();
         	}
         	else if(transtateid==""){
         		$("#invno").val("");
         		$("#errormsg").html("! Please Select a Transporter with Billing State.");
         		$("#errordiv").show().delay(6000).fadeOut();
         	}else{
         		$("#errormsg").html("");
         		$("#errordiv").show().delay(6000).fadeOut();
         	}
         }
         
         function checkInv(invno){
         	var transporter=$("#transporter").val();
         	//console.log("invno="+invno);
         	//console.log("transporter="+transporter);
         	if(invno!=""){
         		$.ajax({
         			url: "util3.php",
         			type: "POST",
         			data: {action : "chkinvno",invno:invno,transporter:transporter},
         			success: function(res){
         				var invcnt = JSON.parse(res);
         				if(invcnt>0){							
         					$("#invno").val("");
         					swal("! Invoice number already exist.","Please enter a new invoice no. .......","error");
         				}else{
         					swal("Invoice number is valid.","Please continue.......","success");
         				}							
         			}
         		});
         	}
         	
         	/*if(invno != ""){
         		$('#chkinvs').load('check_inv_transport.php?invno='+invno+'&transporter='+transporter).fadeIn('fast');
         	}*/
         }
         
         function getSubProj(pid){
         	$("#mat_dtl_div").hide();
         	$("#is_rcm_applicable").val("");
         	//$('#loadsubproj').load('get_sub1.php?pid='+pid).fadeIn('fast');
         	$.ajax({
         		url: "util3.php",
         		type: "POST",
         		data: {action : "getsubprj",pid:pid},
         		success: function(res){
         			$("#loadsubproj").html(res);
         		}
         	});
         }
         
         function getmatdtl(subprjid){
         	$("#is_rcm_applicable").val("");
         	$("#mat_dtl_div").hide();
         }
         
         /*function getDtls(){
         	var transporter = "";
         	var billstate = "";
         	var is_rcm_applicable = "";
         	transporter = document.getElementById('transporter').value;
         	billstate = document.getElementById('billstate').value;
         	is_rcm_applicable = document.getElementById('is_rcm_applicable').value;
         	if(is_rcm_applicable == "" && billstate==""){
         		$('#getdtll').load('getdtls2.php?transporter='+transporter).fadeIn('fast');
         	}
         	else if(is_rcm_applicable == "" && billstate!=""){
         		$('#getdtll').load('getdtls2.php?bst='+billstate+'&transporter='+transporter).fadeIn('fast');
         	}
         	else if(is_rcm_applicable != "" && billstate==""){
         		$('#getdtll').load('getdtls2.php?is_rcm_applicable='+is_rcm_applicable+'&transporter='+transporter).fadeIn('fast');
         	}
         	else{
         		$('#getdtll').load('getdtls2.php?is_rcm_applicable='+is_rcm_applicable+'&bst='+billstate+'&transporter='+transporter).fadeIn('fast');	
         	}
         }*/
         
         $(function () {
         	$('#dtt').datetimepicker({format:'DD-MM-YYYY'});
         });
         
      </script>
   </head>
   <body>
      <?php //include("pageloader.php"); ?>
      <div id="wrapper" >
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper" >
            <section class="top-sec">
                <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <h4 class="page-header alert-success p-3 fw-bolder">Voucher Entry (Transport)</h4>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <div class="float-right">
                        <a class="btn btn-primary" href="transport_voucher_entry.php">Voucher List</a>
                     </div>
                     
                  </div>
               </div>
               <div class="row">
                  <!-- <span style="float:right;">
                     <a href='transport_voucher_entry.php' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                     </span><br><br> -->
                  <?php if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; } ?>
                  <form name="form" method="post" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
                     <?php
                        if(isset($_GET['id'])){
                        $prid = $_GET['id'];
                        
                        $mix = mysqli_query($con, "SELECT SUM(y.`qty`) as mix FROM `prj_order` x, `prj_order_add` y WHERE x.`id`=$prid AND x.`unique_id`=y.`unique_id` ");
                        $fetchmix = mysqli_fetch_object($mix);
                        }
                        ?>
                     <script>
                        $(document).on("keyup", ".totalqty", function() {
                        	var sum = 0;
                        	$(".totalqty").each(function(){
                        	   sum += +$(this).val();
                        	});
                        	$("#cntqty").val(sum);
                        });
                     </script>
                     <input type="hidden" name="allqty" id="allqty" value="<?php echo $fetchmix->mix; ?>">
                     <input type="hidden" name="cntqty" id="cntqty">	

                     <div class="form-row">
                        <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="jobordr">Organization</label>
                              <div id="org">
                                 <select name="orgs" id="orgs" class="form-control">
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
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="billstate">Billing State</label>
                              <select name="billstate" id="billstate" class="form-control" onchange="getorggst()">
                                 <option value="">--- Select State ---</option>
                              </select>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="org_gst">Organisation GST</label>
                              <input type="text" class="form-control" name="org_gst" id="org_gst" placeholder="GSTIN" readonly>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="invtp">Invoice Type</label>
                              <input type="text" class="form-control" name="invtp" id="invtp" value="Transport" readonly>
                           </div>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="dtt">Date</label>
                              <input type="text" name="dtt" id="dtt" class="form-control" placeholder="DD-MM-YYYY" required>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="enteredby">Entered By</label>
                              <input type="text" name="enteredby" id="enteredby" class="form-control" readonly value="<?php echo $cnnn; ?>">
                              <input type="hidden" name="ddt" id="ddt" value="<?php echo $edt; ?>" readonly>
                              <input type="hidden" name="empcode" id="empcode" value="<?php echo $empid; ?>" readonly>
                              <input type="hidden" name="gsttype" id="gsttype" value="" readonly>
                           </div>
                        </div>
                     </div>
                     <div class="form-row"id="transportsec">
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="transporter">Transporter Name</label> 
                              <select name="transporter" id="transporter" class="form-control select2 w-" onchange="gettransdtl(this.value)">
                                 <option value="">Select Transporter</option>
                                 <?php while($rowmts = mysqli_fetch_object($ftchmatts)){
                                    $trid=$rowmts->id;
                                    $trnm=$rowmts->transport_name;
                                    ?>
                                 <option value="<?php echo $trid; ?>"><?php echo $trnm; ?></option>
                                 <?php
                                    } ?>
                              </select>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="transtate">Transporter State</label>
                              <div id="loadvndrstate">
                                 <input type="text" class="form-control" name="transtate" id="transtate" placeholder="State" readonly>
                                 <input type="hidden" name="transtateid" id="transtateid">
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="transgst">Transporter GST</label>
                              <div id="loadvndrgst">
                                 <input type="text" class="form-control" name="transgst" id="transgst" placeholder="GST No." readonly>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="invno">Invoice No.</label>
                              <input type="text" name="invno" id="invno" class="form-control" autocomplete="off" onblur="checkInv(this.value)" onkeyup="chktrans()" placeholder="Invoice No.">
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="pr_id">Project Name</label>
                              <?php
                                 $matt1 = "SELECT * FROM `prj_project` WHERE `status`= '1' order by pname";
                                 $ftchmatt1 = mysqli_query($con,$matt1); 
                                 ?>
                              <select name="pr_id" id="pr_id" class="form-control select2" onchange="getSubProj(this.value)">
                                 <option value="">Select Project</option>
                                 <?php while ($rowmt1 = mysqli_fetch_object($ftchmatt1)) { ?>
                                 <?php echo "<option value='" . $rowmt1->id ."'>" . $rowmt1->pname."</option>";
                                    } ?>
                              </select>
                           </div>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="subproj">Sub Project</label>
                              <div id="loadsubproj">
                                 <select name="subproj" id="subproj" class="form-control select2">
                                    <option value="">Select Sub Project</option>
                                 </select>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="is_rcm_applicable">Is RCM Applicable</label>
                              <select name="is_rcm_applicable" id="is_rcm_applicable" class="form-control" onchange="getorggst()">
                                 <option value="">--- Select ---</option>
                                 <option value="1">Yes</option>
                                 <option value="0">No</option>
                                 <option value="2">Normal</option>
                              </select>
                           </div>
                        </div>
                        <div id="chkinvs"></div>

                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="attchfile">Upload Doc</label>
                              <input type="file" name="attchfile" id="attchfile" class="btn btn-warning" style="width: 180px;">
                           </div>
                        </div>
                     </div>

                     <div id="mat_dtl_div" style="display:none;">
                        <div id="getdtll"></div>
                        <div class="col-lg-12">
                           <div class="form-group">
                              <label for="descpp">Description.</label>
                              <textarea name="descpp" id="descpp" class="form-control" placeholder="Description. ....."></textarea>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-12" style="padding:5px;">
                        <div class="col-lg-10" style="padding: 5px;">
                           <div class="col-md-12" id="errordiv" style="display:none;" align="center">
                              <strong style="color:red;font-size: 14px;" id="errormsg"></strong>
                           </div>
                        </div>
                        <div class="col-lg-2">
                           <input type="submit" name="submit" id="submit" value="SUBMIT" class="btn btn-primary" style="float:right;font-weight: 600;">
                        </div>
                     </div>
                  </form>
                  <p style="padding-top:20px;">&nbsp;</p>
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
      <!-- Data tables-->

      <script type="text/javascript">
         /*$(function() {    
         	$("#transporter").chosen();
         	$("#pr_id").chosen();
         	$("#subproj").chosen();
         });*/
         $(document).ready(function() {
         	$('.select2').select2(); 
         });
      </script>
   </body>
</html>