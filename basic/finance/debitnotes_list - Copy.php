<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php

$edt = date('Y-m-d');
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
	$cnnn = $rrs['fullname'];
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
	
	var hval = document.getElementById('typ').value;
	var stats = document.getElementById('stats').value;
	if(hval == 'supplier')
	{
		if(stats =='1')
		{
			$('.txt').hide();
			$('#loadtbs').load('debitnote_supplier_list.php').fadeIn('fast');
		}
		else if(stats =='2')
		{
			$('.txt').hide();
			$('#loadtbs').load('debitnote_supplier_lists.php').fadeIn('fast');
		}
		else
		{
			window.location.reload();
		}
		
		
	}
	else if(hval == 'vendor')
	{
		
		if(stats =='1')
		{
			$('.txt').hide();
			$('#loadtbs').load('debitnote_vendor_list.php').fadeIn('fast');
		}
		else if(stats =='2')
		{
			$('.txt').hide();
			$('#loadtbs').load('debitnote_vendor_lists.php').fadeIn('fast');
		}
		else
		{
			window.location.reload();
		}
		
	}
	else if(hval == 'transporter')
	{
		if(stats =='1')
		{
			$('.txt').hide();
			$('#loadtbs').load('debitnote_transporter_list.php').fadeIn('fast');
		}
		else if(stats =='2')
		{
			$('.txt').hide();
			$('#loadtbs').load('debitnote_transporter_lists.php').fadeIn('fast');
		}
		else
		{
			window.location.reload();
		}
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

	$(document).ready(function(){
		
		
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
	
<script>
$(function () {
	$("select#typ").val('supplier').trigger('change');
});
</script>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php');  ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
			
                    <div class="col-lg-12">
                        <h4 class="page-header"><b><u>Debit Note List</u> :: </b></h4>
                    </div>
					
					
					<div class="col-lg-12"> 
					<div class="col-lg-4"> 
				
					<div class="form-group">
					<label for="hed">Type</label>
					<select name="typ" id="typ" class="form-control" required>
					<option value="">---Select---</option>
					<option value='supplier'>Supplier</option>
					<option value='vendor'>Vendor</option>
					<option value='transporter'>Transporter</option>

					</select>
					</div>
				
					</div>
					
					<div class="col-lg-4"> 
				
					<div class="form-group">
					<label for="hed">Status</label>
					<select name="stats" id="stats" class="form-control" onchange="loaduPage()" required>
					<option value="">---Select---</option>
					<option value='2'>Approved</option>
					<option value='1'>Non Approved</option>

					</select>
					</div>
				
					</div>
					
					
					</div>
					
					
				
                    <!-- /.col-lg-12 -->
                </div>
				
				<br>
				<p class="txt"><font size="3" color="#F24D24"><b><u> ** Please select type and status to show details **</u></b></font></p>
				<br>

                <div class="row">
				<span style="float:right;">
					<button onClick='javascript:window.location.reload();' class="btn btn-warning btn-xs" style="font-weight: bold;">Refresh</button>
				</span><br><br>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
				
              <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

                



					<div class="col-lg-12" style="padding-top:40px;">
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
<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->	
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

<script type="text/javascript">
$(function() {
$("#typ").chosen();
$("#stats").chosen();
});
</script>

    </body>
</html>
