<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>





<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Vendor Invoice Processing : Suryam Group</title>

  <!-- Bootstrap Core CSS -->



    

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





       

    



        <link rel="shortcut icon" href="images/favicon.png" />



        <!--Clock-->



        <script src="../js/clock.js" type="text/javascript"></script>









<!-- Data tables-->

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<!-- // -->



<script>

$(document).ready(function() { 

  startclock ();

})

</script>



             <script>

$(document).ready(function() {
   $('#pro_id').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
});

function getDtls(vl)
{
	$('#lddtl').load('getdtl_vndr.php?vl='+vl).fadeIn('fast');
}

</script>

    </head>

    <body>
<script>
$(function () {
	$("select#org").val('1').trigger('change');
});
</script>


        <div id="wrapper">



            <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

               <?php require_once('../header.php'); // include Header Portion ?>

               

               <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>



            <div id="page-wrapper">

                <div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">Vendor Invoice Processing </h4>
                    
                         
                    </div>

                    <!-- /.col-lg-12 -->

                </div>
                        <div class="row">
                        <div class="col-lg-12">
						<select name="org" id="org" class="form-control" style="width:250px;margin-bottom:14px;" onchange="getDtls(this.value)">
						<option value="">-- Select Organization --</option>
						<?php
						$sqr = mysqli_query($con,"select * from prj_organisation where status='1'") or die(mysqli_error($con));
						while($rrr = mysqli_fetch_object($sqr))
						{
							$oid = $rrr->id;
							$organisation_nm = $rrr->organisation;
							?>
							<option value="<?php echo $oid; ?>"><?php echo $organisation_nm; ?></option>
							<?php
						}
						?>
						</select>
						</div>
						</div>
               

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

                    

                    <div class="col-lg-12">

                        <div class="panel panel-default">
                      <div class="panel-body">

 
								
								<div id="lddtl">
							

                                </div>

                                <!-- /.table-responsive -->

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

