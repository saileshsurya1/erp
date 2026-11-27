<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php

$edt = date('Y-m-d');
$cy = date('Y');
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
	$cnnn = $rrs['fullname'];
}

if(isset($_POST['submit'])) // Add query
{  


	$created_on = date('Y-m-d H:i:s');                          
	$random = rand(100000,999999);
	
	// org ddt enteredby empcode hed nm st invno dtyp descpp
	
	
	$org = $_POST['org'];
	$ddt = date('Y-m-d',strtotime($_POST['ddt']));
	$enteredby = $_POST['enteredby'];
	$empcode = $_POST['empcode'];
	$hed = $_POST['hed'];
	$nm = $_POST['nm'];
	$st = $_POST['st'];
	$invno = $_POST['invno'];
	$invval = $_POST['invval'];
	$po_no = $_POST['po_no'];
	$tam = $_POST['tam'];
	$dtyp = ""; //$_POST['dtyp'];
	$descpp = $_POST['descpp'];

	$qrrr1 = mysqli_query($con,"select count(id) as cnt from debitnote_supplier where invno=$invno AND status!=2 LIMIT 1") or die(mysqli_error($con));
	$qrrrecc = mysqli_fetch_object($qrrr1);
	$is_debitnote_pending = $qrrrecc->cnt;
	
	//$dupsl = mysqli_query($con,"select * from debitnote_supplier where invno='$invno'") or die(mysqli_error($con));	
	//$dupsl_cnt = mysqli_num_rows($dupsl);
	if($is_debitnote_pending > 0){
		$msg="! Previous Debit Notes are Pending.";
		$col = '#F23024';
	}
	else
	{
		$did="";
		$id='DBSL'.$cy;
		$get=mysqli_query($con,"select * from debitnote_supplier where did like '$id%' order by id desc limit 0,1") or die(mysqli_error($conn));
		while($row=mysqli_fetch_array($get))
		{	$did=$row['did'];  }
		$vid=substr($did,7,4);
		$vid=0;
		$count=1;
		while($count>0){
			$vid=$vid+1;
			$did='DBSL'.$cy.str_pad($vid, 4, '0', STR_PAD_LEFT);
			$query=mysqli_query($con,"select * from debitnote_supplier where did='$did'");
			$count=mysqli_num_rows($query);		
		}
		$query = mysqli_query($con,"INSERT INTO `debitnote_supplier` (org, did, ddt, enteredby, empcode, hed, nm, st, invno, dtyp, descpp, uniqid, created_on, po_no) VALUES ('$org', '$did', '$ddt', '$enteredby', '$empcode', '$hed','$nm', '$st', '$invno', '$dtyp', '$descpp', '$random', '$edt', '$po_no')") or die(mysqli_error($con)); 
		$lstsupid = mysqli_insert_id($con);
		$Particullarscnt = count($_POST['Particullars']);
		for ($i=0; $i <$Particullarscnt ; $i++) { 
			if(isset($_POST['Particullars'][$i])){$Particullars = $_POST['Particullars'][$i];}else{$Particullars = "";}
			if(isset($_POST['uom'][$i])){$uom = $_POST['uom'][$i];}else{$uom = 0;}
			if(isset($_POST['hsn'][$i])){$hsn = $_POST['hsn'][$i];}else{$hsn = 0;}
			if(isset($_POST['qty'][$i])){$qty = $_POST['qty'][$i];}else{$qty = 0;}
			if(isset($_POST['rt'][$i])){$rt = $_POST['rt'][$i];}else{$rt = 0;}
			if(isset($_POST['return'][$i])){$return = $_POST['return'][$i];}else{$return = 0;}
			if(isset($_POST['amnt'][$i])){$amnt = $_POST['amnt'][$i];}else{$amnt = 0;}
			if(isset($_POST['igst'][$i])){$igst = $_POST['igst'][$i];}else{$igst = 0;}
			if(isset($_POST['igstamnt'][$i])){$igstamnt = $_POST['igstamnt'][$i];}else{$igstamnt = 0;}
			if(isset($_POST['sgst'][$i])){$sgst = $_POST['sgst'][$i];}else{$sgst = 0;}
			if(isset($_POST['sgstamnt'][$i])){$sgstamnt = $_POST['sgstamnt'][$i];}else{$sgstamnt = 0;}
			if(isset($_POST['cgst'][$i])){$cgst = $_POST['cgst'][$i];}else{$cgst = 0;}
			if(isset($_POST['cgstamnt'][$i])){$cgstamnt = $_POST['cgstamnt'][$i];}else{$cgstamnt = 0;}
			if(isset($_POST['gstamnt'][$i])){$gstamnt = $_POST['gstamnt'][$i];}else{$gstamnt = 0;}
			if(isset($_POST['totalamnt'][$i])){$totalamnt = $_POST['totalamnt'][$i];}else{$totalamnt = 0;}
			// Particullars,uom,hsn,qty,rt,return,amnt,igst,igstamnt,cgst,cgstamnt,sgst,sgstamnt,gstamnt,totalamnt
			$queryq = "INSERT INTO `debitnote_supplier_list` (debitnote_id,Particullars,uom,hsn,qty,rt,returns,amnt,igst,igstamnt,cgst,cgstamnt,sgst,sgstamnt,gstamnt,totalamnt,uniqid) VALUES ('$lstsupid','$Particullars','$uom','$hsn','$qty','$rt','$return','$amnt','$igst','$igstamnt','$cgst','$cgstamnt','$sgst','$sgstamnt','$gstamnt','$totalamnt','$random')";
			$sql = mysqli_query($con , $queryq) or die(mysqli_error($con));
		}
		$qu = "INSERT INTO `fin_common_for_report` (`cr_dr_typ`, `typ_nm`, `tbl_nm`, `main_tbl_id`, `main_table_inv_dt`, `main_table_inv_no`, `org`, `type_nm_id`, `po_no`, `refno`, `total_amnt`, `empcode`, `cdt`) VALUES ('Debit','Supplier','debitnote_supplier','$lstsupid','$ddt','$did','$org','$nm','$po_no', '$invval','$tam','$empid','$edt')";
		$sr = mysqli_query($con , $qu) or die(mysqli_error($con));
		if ($sql) {
			$msg="Debit Note Supplier Entry Successfully , please press the refresh button ...";
			$col = '#2e5f77';
		}
	}

}

if(isset($_POST['submit_vendor'])) // Add query
{  


	$created_on = date('Y-m-d H:i:s');                          
	$random = rand(100000,999999);
	
	// enteredby empcode ddt hed vendnm invno st org pr_id jobordr dtyp descpp
	// enteredby,empcode,ddt,hed,vendnm,invno,st,org,pr_id,jobordr,dtyp,descpp,uniqid,status,created_on
	
	
	
	$org = $_POST['org'];
	$ddt = date('Y-m-d',strtotime($_POST['ddt']));
	$enteredby = $_POST['enteredby'];
	$empcode = $_POST['empcode'];
	$hed = $_POST['hed'];
	$vendnm = $_POST['vendnm'];
	$st = $_POST['st'];
	$invno = $_POST['invno'];
	$pr_id = $_POST['pr_id'];
	$jobordr = $_POST['jobordr'];
	$jobordrs = $_POST['jobordrs'];
	$tam = $_POST['tam'];
	$dtyp = ""; //$_POST['dtyp'];
	$descpp = $_POST['descpp'];
	
	$dupvnd = mysqli_query($con,"select * from debitnote_vendor where invno='$invno'") or die(mysqli_error($con));	
	$dupvnd_cnt = mysqli_num_rows($dupvnd);
	if($dupvnd_cnt > 0)
	{
		$msg="Invoice number already exist , please press the refresh button ...";
		$col = '#F23024';
	}
	else
	{
		$did="";
		    $id='DBVN'.$cy;
			$get=mysqli_query($con,"select * from debitnote_vendor where did like '$id%' order by id desc limit 0,1") or die(mysqli_error($conn));
			while($row=mysqli_fetch_array($get))
			{	$did=$row['did'];  }
			$vid=substr($did,7,4);
			$vid=0;
			$count=1;
			while($count>0)
			{
				$vid=$vid+1;
				$did='DBVN'.$cy.str_pad($vid, 4, '0', STR_PAD_LEFT);
				$query=mysqli_query($con,"select * from debitnote_vendor where did='$did'");
				$count=mysqli_num_rows($query);		
			}
	
	 $query = mysqli_query($con,"INSERT INTO `debitnote_vendor` (enteredby,did,empcode,ddt,hed,vendnm,invno,st,org,pr_id,jobordr,dtyp,descpp,uniqid,created_on) VALUES ('$enteredby', '$did', '$empcode', '$ddt', '$hed', '$vendnm','$invno', '$st', '$org', '$pr_id', '$jobordr', '$dtyp', '$descpp', '$random', '$edt')") or die(mysqli_error($con)); 
	
	$lstvendid = mysqli_insert_id($con);
	
	
	$subprojcnt = count($_POST['subproj']);            

	for ($i=0; $i <$subprojcnt ; $i++) { 
		
if(isset($_POST['subproj'][$i])){$subproj = $_POST['subproj'][$i];}else{$subproj = "";}
if(isset($_POST['bm'][$i])){$bm = $_POST['bm'][$i];}else{$bm = 0;}
if(isset($_POST['wnm'][$i])){$wnm = $_POST['wnm'][$i];}else{$wnm = 0;}
if(isset($_POST['qty'][$i])){$qty = $_POST['qty'][$i];}else{$qty = 0;}
if(isset($_POST['rt'][$i])){$rt = $_POST['rt'][$i];}else{$rt = 0;}
if(isset($_POST['return'][$i])){$return = $_POST['return'][$i];}else{$return = 0;}
if(isset($_POST['amnt'][$i])){$amnt = $_POST['amnt'][$i];}else{$amnt = 0;}
if(isset($_POST['igst'][$i])){$igst = $_POST['igst'][$i];}else{$igst = 0;}
if(isset($_POST['igstamnt'][$i])){$igstamnt = $_POST['igstamnt'][$i];}else{$igstamnt = 0;}
if(isset($_POST['sgst'][$i])){$sgst = $_POST['sgst'][$i];}else{$sgst = 0;}
if(isset($_POST['sgstamnt'][$i])){$sgstamnt = $_POST['sgstamnt'][$i];}else{$sgstamnt = 0;}
if(isset($_POST['cgst'][$i])){$cgst = $_POST['cgst'][$i];}else{$cgst = 0;}
if(isset($_POST['cgstamnt'][$i])){$cgstamnt = $_POST['cgstamnt'][$i];}else{$cgstamnt = 0;}
if(isset($_POST['gstamnt'][$i])){$gstamnt = $_POST['gstamnt'][$i];}else{$gstamnt = 0;}
if(isset($_POST['totalamnt'][$i])){$totalamnt = $_POST['totalamnt'][$i];}else{$totalamnt = 0;}		
		
	// subproj  bm  wnm  qty  return rt amnt  igst igstamnt cgst cgstamnt sgst sgstamnt gstamnt totalamnt	
	// `id`, `uniqid`, `subproj`, `bm`, `wnm`, `qty`, `returns`, `rt`, `amnt`, `igst`, `igstamnt`, `cgst`, `cgstamnt`, `sgst`, `sgstamnt`, `gstamnt`, `totalamnt`, `status`
	
	
    $queryq = "INSERT INTO `debitnote_vendor_list` (`uniqid`, `subproj`, `bm`, `wnm`, `qty`, `returns`, `rt`, `amnt`, `igst`, `igstamnt`, `cgst`, `cgstamnt`, `sgst`, `sgstamnt`, `gstamnt`, `totalamnt`) VALUES ('$random','$subproj','$bm','$wnm','$qty','$return','$rt','$amnt','$igst','$igstamnt','$cgst','$cgstamnt','$sgst','$sgstamnt','$gstamnt','$totalamnt')";
	
	//$queryq = "INSERT INTO `debitnote_vendor_list` (Particullars,uom,hsn,qty,rt,returns,amnt,igst,igstamnt,cgst,cgstamnt,sgst,sgstamnt,gstamnt,totalamnt,uniqid) VALUES ('$Particullars','$uom','$hsn','$qty','$rt','$return','$amnt','$igst','$igstamnt','$cgst','$cgstamnt','$sgst','$sgstamnt','$gstamnt','$totalamnt','$random')";

		$sql = mysqli_query($con , $queryq) or die(mysqli_error($con));
	}
	
	
	$qu = "INSERT INTO `fin_common_for_report` (`cr_dr_typ`, `typ_nm`, `tbl_nm`, `main_tbl_id`, `main_table_inv_dt`, `main_table_inv_no`, `org`, `type_nm_id`, `joborder`, `refno`, `total_amnt`, `empcode`, `cdt`) VALUES ('Debit','Vendor','debitnote_vendor','$lstvendid','$ddt','$did','$org','$vendnm','$jobordrs', '$jobordrs','$tam','$empcode','$edt')";

    $sr = mysqli_query($con , $qu) or die(mysqli_error($con));
	

	if ($sql) {
		$msg="Debit Note Vendors Entry Successfully , please press the refresh button ...";
		$col = '#2e5f77';
	}
	}
	
	

	        
}


if(isset($_POST['submit_trns'])) // Add query
{  


	$created_on = date('Y-m-d H:i:s');                          
	$random = rand(100000,999999);
	
	// trans dtyp invno st  pr_id subproj descpp
	// trans,dtyp,invno,st ,pr_id,subproj,descpp
	
	
	$org = $_POST['org'];
	$ddt = date('Y-m-d',strtotime($_POST['ddt']));
	$enteredby = $_POST['enteredby'];
	$empcode = $_POST['empcode'];
	$hed = $_POST['hed'];
	$trans = $_POST['trans'];
	$dtyp = ""; //$_POST['dtyp'];
    $invno = $_POST['invno'];
	$st = $_POST['st'];
	$pr_id = $_POST['pr_id'];
	$tam = $_POST['tam'];
	$subproj = $_POST['subproj'];
	$descpp = $_POST['descpp'];
	
	$duptrn = mysqli_query($con,"select * from debitnote_transporter where invno='$invno'") or die(mysqli_error($con));	
	$duptrn_cnt = mysqli_num_rows($duptrn);
	if($duptrn_cnt > 0)
	{
		$msg="Invoice number already exist , please press the refresh button ...";
		$col = '#F23024';
	}
	else
	{
		$did="";
		    $id='DBTN'.$cy;
			$get=mysqli_query($con,"select * from debitnote_transporter where did like '$id%' order by id desc limit 0,1") or die(mysqli_error($conn));
			while($row=mysqli_fetch_array($get))
			{	$did=$row['did'];  }
			$vid=substr($did,7,4);
			$vid=0;
			$count=1;
			while($count>0)
			{
				$vid=$vid+1;
				$did='DBTN'.$cy.str_pad($vid, 4, '0', STR_PAD_LEFT);
				$query=mysqli_query($con,"select * from debitnote_transporter where did='$did'");
				$count=mysqli_num_rows($query);		
			}
	
	 $query = mysqli_query($con,"INSERT INTO `debitnote_transporter` (enteredby, did, empcode, ddt, hed, trans, dtyp, invno, st , org, pr_id, subproj, descpp, uniqid, created_on) VALUES ('$enteredby', '$did', '$empcode', '$ddt', '$hed', '$trans','$dtyp', '$invno', '$st', '$org', '$pr_id', '$subproj', '$descpp', '$random', '$edt')") or die(mysqli_error($con)); 
	
	$lsttrndid = mysqli_insert_id($con);
	
	
	
	$tptncnt = count($_POST['tptn']);            

	for ($i=0; $i <$tptncnt ; $i++) { 
		
if(isset($_POST['tptn'][$i])){$tptn = $_POST['tptn'][$i];}else{$tptn = "";}
if(isset($_POST['hsn'][$i])){$hsn = $_POST['hsn'][$i];}else{$hsn = 0;}
if(isset($_POST['qty'][$i])){$qty = $_POST['qty'][$i];}else{$qty = 0;}
if(isset($_POST['rt'][$i])){$rt = $_POST['rt'][$i];}else{$rt = 0;}
if(isset($_POST['return'][$i])){$return = $_POST['return'][$i];}else{$return = 0;}
if(isset($_POST['amnt'][$i])){$amnt = $_POST['amnt'][$i];}else{$amnt = 0;}
if(isset($_POST['igst'][$i])){$igst = $_POST['igst'][$i];}else{$igst = 0;}
if(isset($_POST['igstamnt'][$i])){$igstamnt = $_POST['igstamnt'][$i];}else{$igstamnt = 0;}
if(isset($_POST['sgst'][$i])){$sgst = $_POST['sgst'][$i];}else{$sgst = 0;}
if(isset($_POST['sgstamnt'][$i])){$sgstamnt = $_POST['sgstamnt'][$i];}else{$sgstamnt = 0;}
if(isset($_POST['cgst'][$i])){$cgst = $_POST['cgst'][$i];}else{$cgst = 0;}
if(isset($_POST['cgstamnt'][$i])){$cgstamnt = $_POST['cgstamnt'][$i];}else{$cgstamnt = 0;}
if(isset($_POST['gstamnt'][$i])){$gstamnt = $_POST['gstamnt'][$i];}else{$gstamnt = 0;}
if(isset($_POST['totalamnt'][$i])){$totalamnt = $_POST['totalamnt'][$i];}else{$totalamnt = 0;}		
		
	// subproj  bm  wnm  qty  return rt amnt  igst igstamnt cgst cgstamnt sgst sgstamnt gstamnt totalamnt	
	// `id`, `uniqid`, `subproj`, `bm`, `wnm`, `qty`, `returns`, `rt`, `amnt`, `igst`, `igstamnt`, `cgst`, `cgstamnt`, `sgst`, `sgstamnt`, `gstamnt`, `totalamnt`, `status`
	
		
    $queryq = "INSERT INTO `debitnote_transporter_list` (`uniqid`, `tptn`, `hsn`, `qty`, `returns`, `rt`, `amnt`, `igst`, `igstamnt`, `cgst`, `cgstamnt`, `sgst`, `sgstamnt`, `gstamnt`, `totalamnt`) VALUES ('$random','$tptn','$hsn','$qty','$return','$rt','$amnt','$igst','$igstamnt','$cgst','$cgstamnt','$sgst','$sgstamnt','$gstamnt','$totalamnt')";
	

		$sqlp = mysqli_query($con , $queryq) or die(mysqli_error($con));
	}
	
		$qu = "INSERT INTO `fin_common_for_report` (`cr_dr_typ`, `typ_nm`, `tbl_nm`, `main_tbl_id`, `main_table_inv_dt`, `main_table_inv_no`, `org`, `type_nm_id`, `total_amnt`, `empcode`, `cdt`) VALUES ('Debit','Transport','debitnote_transporter','$lsttrndid','$ddt','$did','$org','$trans','$tam','$empcode','$edt')";

    $sr = mysqli_query($con , $qu) or die(mysqli_error($con));
	

	if ($sqlp) {
		$msg="Debit Note Transporter Entry Successfully , please press the refresh button ...";
		$col = '#2e5f77';
	 }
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">		
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	});
	
	
</script>
<script>
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
  </script>

<script>
function loaduPage()
{
	//hed supplier vendor transporter
	
	var hval = document.getElementById('hed').value;
	var org = document.getElementById('org').value;
	
	if(hval == 'supplier')
	{
		if(org != "")
		{
			$('#loadtbs').load('debitnote_supplier.php?org='+org).fadeIn('fast');
		}
		else
		{
			alert('Please select organization first .............');
			window.location.reload();
		}
		
		
	}
	else if(hval == 'vendor')
	{
		if(org != "")
		{
			$('#loadtbs').load('debitnote_vendor.php?org='+org).fadeIn('fast');
		}
		else
		{
			alert('Please select organization first .............');
			window.location.reload();
		}
		
	}
	else if(hval == 'transporter')
	{
		if(org != "")
		{
			$('#loadtbs').load('debitnote_transporter.php?org='+org).fadeIn('fast');
		}
		else
		{
			alert('Please select organization first .............');
			window.location.reload();
		}
		
	}
	else
	{
		
	}
	
}
function getNm()
{
	alert('dd');
	//var hed = document.getElementById('hed').value;
	$('#loadname').load('get_name.php').fadeIn('fast');
}

</script>
<script>
	/*$(document).ready(function(){
		$("#submit").click(function(){
			var org = $("#org").val();	
			var ddt = $("#ddt").val();	
			var hed = $("#hed").val();
			
			if( org ==''){
				$('#org').css("border","2px solid #ec1313");
				alert("Select Organization ..........");
				$("#org").focus();
				return false;
			}
			if( ddt ==''){
				$("#ddt").css("border","2px solid #ec1313");
				alert("Enter Date .........");
				$("#ddt").focus();
				return false;
			}
			if( hed ==''){
				$("#hed").css("border","2px solid #ec1313");
				alert("Select Head .........");
				$("#hed").focus();
				return false;
			}

		});
	});*/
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
	<script src='https://kit.fontawesome.com/a076d05399.js'></script>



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
                    <div class="col-md-10">
                        <h4 class="page-header"><b>Add Debit Note</b></h4>
                    </div>
                    <div class="col-md-2" style="padding-top: 35px;" align="right">
                        <a class="btn btn-primary" href="debitnotes_list.php">Debit Note List</a>
                    </div>
                </div>
				<!-- <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><b>Debit Note</b></h4>
                    </div>
                </div> -->

                <div class="row">
					<!-- <span style="float:right;">
						<button onClick='javascript:location.href="debitnotes_list.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
					</span><br><br> -->
					<?php  if(isset($msg)) { echo "<b style=color:".$col.";>".$msg."</b>";echo "<br>"; } ?>					
	              	<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

	                
					   <div class="col-lg-12">  
				   			<div class="col-lg-3">
								<div class="form-group">
									<label for="org">Organization</label> 
									<select name="org" id="org" class="form-control" onchange="loaduPage()" required >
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
									<label for="hed">Head</label>
									<select name="hed" id="hed" class="form-control" onchange="loaduPage()" required>
										<option value="">---Select---</option>
									    <option value='supplier'>Supplier</option>
									    <option value='vendor'>Vendor</option>
									    <option value='transporter'>Transporter</option>
									</select>
								</div>
							</div>
			           		<div class="col-lg-3">
								<div class="form-group">
									<label for="ddt">Return Date</label>
									<input type="text" name="ddt" id="ddt" class="form-control" value="<?php echo $edt; ?>">
								</div>
							</div>
						    <div class="col-lg-3">
								<div class="form-group">
									<label for="enteredby">Entered By</label>
									<input type="text" name="enteredby" id="enteredby" class="form-control" readonly value="<?php echo $cnnn; ?>">
									<input type="hidden" name="empcode" id="empcode" class="form-control" value="<?php echo $empid; ?>">
								</div>
							</div>
							<!-- <div class="col-lg-3">
								<div class="form-group">
									<label for="empcode">Emp Code</label>
									<input type="text" name="empcode" id="empcode" class="form-control" value="<?php //echo $empid; ?>" readonly>
								</div>
							</div> -->			 
						</div>


						<div class="col-lg-12" style="padding:0px;">
							<div id="loadtbs" ></div>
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
