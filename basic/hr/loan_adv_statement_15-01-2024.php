<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php                         //fetch query for edit record.
if(isset($_GET['id'])){ 

    $req_id=$_GET['id'];

    $ftqry = mysqli_query($con, "SELECT x.*,y.organisation FROM hr_advanceloan_request x, prj_organisation y  WHERE req_id='$req_id' AND x.org_id=y.id ");
    $result =mysqli_fetch_object($ftqry);

}

?>
<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Loan Advance Statement: Suryam Group</title>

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

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->

		

		 <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../js/bootstrap.min.js"></script>
		

		

		<link rel="shortcut icon" href="../images/favicon.png" />
		

<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->
<!-- DATETIMEPICKER CDNs -->
		<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
		<link rel="stylesheet" href=
		"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
		<!-- DATETIMEPICKER CDNs -->
		
<script>
  if ( window.history.replaceState ) {                                                           
        window.history.replaceState( null, null, window.location.href );
    }
</script>		
		

<script>

$(document).ready(function() { 

  startclock ();

});

</script>
<!--script for matching slect data and radio buton-------------------------------------------------->
<script type="text/javascript">
    $(function () {
        $("#org_type").change(function () {
			$("#status").prop('checked', false);
			$('#loan_adv_statement').html('');
			//alert("hi smit");
            if ($(this).val() !== "") {
                $("#showradiobtn").show();
				
				//$("#intrvw1").prop('checked', false);
            }
            		
			
			else {
                $("#showradiobtn").hide();
            }
			
        });
    });
</script>
<!--Surya International-->
<script>
	$(document).ready(function() {
	$("[id='status']").click(function(){
	var org = document.getElementById("org_type").value;
         var status = $('input[name="chkoption"]:checked').val();
        //alert(status);
            	
			$.ajax({
            url:"loan_adv_statement1.php",
            type:'post',
            data:{organisation:org,status:status},
            success:function(data) {
              $('#loan_adv_statement').html(data);
            }
			});
			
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

                    <div id="headr"><h4 class="page-header">Loan Advance Statement</h4></div>
					
					<div class="col-lg-6" style="padding-bottom:7px;">
					
						<select name="org_type" id="org_type" class="form-control" required>
										<option value="">--Select Organisation--</option>
											<?php
												$eq = "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->organisation .'</option>';
														}
											?>
						</select>
                 
					</div>
					
                    </div>
					<div class="col-lg-12" id="showradiobtn" style="display:none;">
					<div class="col-lg-8" style="padding-bottom:7px;">
					<div class="col-lg-4">
					<input type="radio" id="status" name="chkoption" value="1">
					<label for="frmactive">Active</label><br>
					</div>
					<div class="col-lg-4">
					<input type="radio" id="status" name="chkoption" value="0">
					<label for="frmclosed">Closed</label><br>
					</div>
					</div>
					</div>

                    <!-- /.col-lg-12 -->
				<?php if(isset($msg)) { echo $msg; } ?>
				
            </div>
			
			<div id="loan_adv_statement">
            
			</div>	

        </div>

<!-- /row ends here -->



        </div>

        <!-- /#page-wrapper -->

<?php require_once('../footer.php'); ?>

<!-- /#wrapper -->

 <!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>

</body>

</html>