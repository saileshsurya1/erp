<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
$supid = $_GET['ids'];
$orgns = $_GET['orgns'];
    
    $query = mysqli_query($con, "SELECT * from prj_supplier WHERE id='$supid'");
	
        $i=1;
        while($fetch=mysqli_fetch_object($query))
    	    {
				$supplier_id = $fetch->id;
				$supplier_name = $fetch->supplier_name;
				//$supplier_contact = $fetch->supplier_contact;
			}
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

    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

    <!-- Fetch of Details -->

	<script>
  $( function() {
    $( "#fdt" ).datepicker({
		dateFormat: 'dd-mm-yy';
	});
    $( "#tdt" ).datepicker({
		dateFormat: 'dd-mm-yy';
	});
  } );
  </script>
 <script>
 function getResult()
 {
	 var orgns = document.getElementById('orgns').value;
	 var supplier_id = document.getElementById('supplier_id').value;
	 var fdt = document.getElementById('fdt').value;
	 var tdt = document.getElementById('tdt').value;
	 
	  if(fdt != '' && tdt != '')
	  {
		$('#loadtbl').load('suplrs_table.php?supplier_id='+supplier_id+'&fdt='+fdt+'&tdt='+tdt+'&orgns='+orgns).fadeIn('fast');   
	  }
	  else
	  {
		   $('#loadtbl').load('suplrs_table.php?supplier_id='+supplier_id+'&orgns='+orgns).fadeIn('fast');   
	  }
	 
	 
 }
 </script>

  </head>

  <body onload="getResult()">

    <div id="wrapper">

      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			<?php require_once('../header.php'); // include Header Portion ?>         
			<?php require_once('../menu.php'); // include Menu Portion ?>
              
      </nav>

      <div id="page-wrapper">
				<div class="row">
          <div class="col-lg-12">
            <h4 class="page-header">Ledger Statement :</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
			   
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->		
					<div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading">
			 			
			<table width="100%">
			<tr>
			<td style="text-align:left;" width="12%">
			
			</td>
			<td style="text-align:center;" width="20%">
			
			<!--<div id="dvld">
			<input type="text" name="obcd" id="obcd" class="form-control" readonly>
			</div>-->
			<b><?php echo $supplier_name; ?>&nbsp;:-</b>
			</td>
			<td style="text-align:center;" width="1%">
			
			</td>
			
			<td style="text-align:center;" width="5%">
			
			</td>
			<td style="text-align:left;" width="10%">
			
			</td>
		
			<td style="text-align:left;" width="10%">
			<h5>From date</h5>
			</td>
			<td style="text-align:center;" width="15%">
			<input type="text" name="fdt" id="fdt" class="form-control">
			</td>
			<td style="text-align:center;" width="10%">
			<h5>To date</h5>
			</td>
			<td style="text-align:center;" width="15%">
			<input type="text" name="tdt" id="tdt" class="form-control">
			</td>
			<td style="text-align:center;" width="5%">
			
			</td>
			<td style="text-align:left;" width="5%">
			<input type="button" name="srcbtn" id="srchbtn" value="Search" class="btn btn-info" onclick="getResult()">
			</td>
			</tr>
			</table> 
			
					</div>
             <input type="hidden" name="orgns" id="orgns" value="<?php echo $orgns; ?>">

              <div class="panel-body" >

				
			<input type="hidden" name="supplier_id" id="supplier_id" value="<?php echo $supplier_id; ?>">
			  
              <div id="loadtbl"></div>
				 

				 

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
