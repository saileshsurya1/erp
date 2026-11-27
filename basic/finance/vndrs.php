<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php

	if(isset($_REQUEST['fdt']) && isset($_REQUEST['tdt']))
	{
	$firdts = $_REQUEST['fdt'];
    $firdt = $_REQUEST['tdt'];
	}
	else
	{
     $firdt = date('d-m-Y');
     $firdts = date('01-m-Y', strtotime($firdt));
	
	}

require_once('function.php');
$supi = $_GET['ids'];
$orgns = $_GET['orgns'];
$tbl_nm = $_GET['tbl_nm'];


if($tbl_nm == 'fin_voucher')
{
$suplrn = getDtls($con,'vendornm','fin_voucher','id',$supi); 
$suplrnms = getDtls($con,'vendor_name','prj_vendor','id',$suplrn); 
}
else if($tbl_nm == 'exp_journal_expenditure')
{
$sup = getDtls($con,'expense_reasons_subgroup','exp_journal_expenditure','id',$supi); 
$suplrnms = getDtls($con,'vendor_name','prj_vendor','id',$sup);
}

$orgg = getDtls($con,'organisation','prj_organisation','id',$orgns);
 
?>

<!DOCTYPE html>
<html lang="en">
  <head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Ledger Statement : Suryam Group</title>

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

<!-- jQuery -->
<script src="../js/jquery.min.js"></script>
<!-- Bootstrap Core JavaScript -->
<script src="../js/bootstrap.min.js"></script>

<link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
   <style>
   .about>span{
    cursor:pointer;
    pointer-events: auto;
}
</style>   
	
	<script>
      $(document).ready(function() { 
        startclock ();
      });
    </script>

    <!-- Fetch of Details -->


 <script>
 function getResult()
 {
	 var orgns = document.getElementById('orgns').value;
	 var supid = document.getElementById('supid').value;
	 var tblnm = document.getElementById('tblnm').value;
	 var fdt = document.getElementById('fdt').value;
	 var tdt = document.getElementById('tdt').value;

	  if(fdt != '' && tdt != '')
	  {
$('#loadtbl').load('vndrs_table.php?vndr_id='+supid+'&fdt='+fdt+'&tdt='+tdt+'&orgns='+orgns+'&tblnm='+tblnm).fadeIn('fast');   
	  }
	  else
	  {
		   $('#loadtbl').load('vndrs_table.php?vndr_id='+supid+'&orgns='+orgns+'&tblnm='+tblnm).fadeIn('fast');   
	  }
	 
	 
 }
 
 function goDetails(vls,tp)
 {
	 if(tp == 'D')
	 {
		document.location ='vndrs_show_debit.php?idd='+vls; 
	 }
	 else
	 {
		document.location ='vndrs_show_credit.php?idd='+vls;  
	 }
    	 
 }
 
 function goDetailsw(vls)
 {
   
   document.location ='viewjournalentry.php?id='+vls; 
	 
 }
 </script>

  
  
  </head>

  <body onload="getResult()">
  <script>
    $(function () {
        $('#fdt').datetimepicker({format:'DD-MM-YYYY'});
        $('#tdt').datetimepicker({format:'DD-MM-YYYY'});
    });
</script>

    <div id="wrapper">

      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			<?php require_once('../header.php'); // include Header Portion ?>         
			<?php require_once('../menu.php'); // include Menu Portion ?>
              
      </nav>

      <div id="page-wrapper">
		<div class="row">
           <div class="col-lg-12">
             <h4 class="page-header"><b>Ledger Statement :</b></h4>
          </div>
        </div>
			   
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->		
					<div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading">
			       
			<div class="row">
			<div class="col-lg-12">  
			
			
			<div class="col-lg-5">
			<div class="form-group">
			
			<b><font size="2" color="#A43A2A"><?php echo strtoupper($orgg); ?></font></b><br>
			
			<b><u><font size="6" color="#424949"><?php echo $suplrnms; ?></font></u></b>
			
			</div>
			</div>
			<br><br>
			<div class="col-lg-3">
			<div class="form-group">
            <input type="text" name="fdt" id="fdt" class="form-control" value="<?php echo $firdts?>" placeholder="From Date ...................">
			</div>
			</div>
			
			<div class="col-lg-3">
			<div class="form-group">
            <input type="text" name="tdt" id="tdt" class="form-control" value="<?php echo $firdt; ?>" placeholder="To Date .....................">
			</div>
			</div>
			
			<div class="col-lg-1">
			<div class="form-group">
            <input type="button" name="srcbtn" id="srchbtn" value="Search" class="btn btn-info" onclick="getResult()">
			</div>
			</div>

			
			</div> 
			</div> 

			</div>
			
			
           <input type="hidden" name="orgns" id="orgns" value="<?php echo $orgns; ?>">

              <div class="panel-body" >

				
   <input type="hidden" name="supid" id="supid" value="<?php echo $supi; ?>">
	 <input type="hidden" name="tblnm" id="tblnm" value="<?php echo $tbl_nm; ?>">		  
              <div id="loadtbl">
			  </div>
				 

				 

              </div>
              <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
          </div>							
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

  </body>
</html>
