<?php require_once('../../auth.php'); ?>

 <!-- authadmin.php Set This Page For Only Admin Accessible --> 

<?php 

    require_once('../../config.php'); 

    require_once('function.php');



    $report = $_SESSION['ERP_SESS_FULLNAME'];

?>





<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Local Purchase Details : Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">



        



        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

        <![endif]-->

		

		 <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>



        <!-- Data tables-->

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<!-- // -->

<script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
         <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>       
         <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>


<!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">

		

		<link rel="shortcut icon" href="images/favicon.png" />

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>

    </head>

    <body>



        <div id="wrapper">



            <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../../header.php'); // include Header Portion ?>

               

			   <?php require_once('../../menu.php'); // include Menu Portion ?>

              

            </nav>



            <div id="page-wrapper">

				<div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">Local Purchase Details</h4>

                    </div>

                    <h5><?php 

                    if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }

                ?></h5>

                    <!-- /.col-lg-12 -->

                </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

			<?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>		

					<div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                                

								

                            </div>

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped" id="req">

                                        <thead> 

											<tr> 

												<th>Sl.no</th>

                                                <th>Requisition No</th>

                                                <th>Req Date</th>

                                                <th>Req Type</th>

                                                <th>Placed By</th>

												<th>Project Name</th>

                                                <th>Sub Project</th>

                                                <th>BMS Amount</th>

                                                <th>Status</th>

                                                <th>Placed Date</th>

                                                <th>Operations</th>  

											</tr> 

										</thead> 

                                        <tbody>





<?php



				if(isset($_GET['project_name'])) // For Search

					{

	        	$project_name = mysqli_real_escape_string($con,$_GET['project_name']);

                

			   	$result = mysqli_query($con,"SELECT x.*,y.fullname,z.pname,c.spname FROM `prj_local_purchase` x, `mstr_emp` y, `prj_project` z, `prj_order` b,`prj_subproject` c, WHERE z.`pname` LIKE '%$project_name%'  AND x.placed_by = y.id AND x.project_name = b.id AND b.project_name = z.id AND x.sp_id = c.id  AND x.`project_type` = 'EPC' AND x.status='1' ORDER BY x.`id` DESC ");

					}

				else // For Normal

					{

                        

                        $test = "SELECT x.*,y.fullname,z.pname,c.spname FROM `prj_local_purchase` x, `mstr_emp` y, `prj_project` z,  `prj_order` b, `prj_subproject` c WHERE x.placed_by = y.id AND x.project_name = b.id AND b.project_name = z.id AND x.sp_id = c.id  AND x.`project_type` = 'EPC' AND x.status='1' ORDER BY x.`id`  DESC";



                        $result = mysqli_query($con,$test);

                        

                 // Modified later



                // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");

                // $fetchp=mysqli_fetch_object($resultp);

				

				}

					

		

	 

$i=1; 

    while($fetchp=mysqli_fetch_object($result))

	    {

?>

            <tr>

				<td><?php echo $i; ?></td> 

                <td><?php echo $fetchp->reqno; ?></td>

                <td><?php echo $fetchp->req_date; ?></td>

                <td>

                  <?php

                    $req_type = $fetchp->req_type;

                    if($req_type == '1'){

                      echo "<b style='color:red;'>Local purchase</b>";

                    }

                    

                  ?>

                </td>

                <td><?php echo $fetchp->fullname; ?></td>

				<td><?php echo $fetchp->pname; ?></td>

                <td><?php echo $fetchp->spname; ?></td>

                <td><?php 

                $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_local_purchase_matrl` x WHERE x.`unique_id` ='$fetchp->unique_id'  AND x.`status`='1'");

                  $tftch = mysqli_fetch_object($sql_fetchs);

                                               echo $tftch->tlvlu;

                 ?></td>

                  <td><?php 

           if($fetchp->first_stage_aprrove == '1' && $fetchp->second_stage_aprrove == '1'){

                      echo "<b style='color:green;'>Approved</b>";

                    }

                      if($fetchp->first_stage_aprrove == '2' || $fetchp->second_stage_aprrove == '2'){

                      echo "<b style='color:orange;'>Recheck</b>";

                    }

                    if($fetchp->first_stage_aprrove == '0' && $fetchp->second_stage_aprrove == '0'){

                      echo "<b style='color:orange;'>Pending</b>";

                    }

                     if($fetchp->first_stage_aprrove == '1' && $fetchp->second_stage_aprrove == '0'){

                      echo "<b style='color:orange;'>PASSED</b>";

                    }

                    if($fetchp->first_stage_aprrove == '3' || $fetchp->second_stage_aprrove == '3'){

                      echo "<b style='color:red;'>Rejected </b>";

                    } 

         ?></td>

                

                <td><?php echo $fetchp->created_on; ?></td>

				<td>

                    <a href="view_local_purchase.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

             <?php if($fetchp->first_stage_aprrove == '2' || $fetchp->second_stage_aprrove == '2'){

                ?>

                <a href="local_purchase.php?unique_id=<?php echo $fetchp->unique_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>

                <?php

                 } ?>

    

                    

				</td>

			</tr> 

<?php $i++; } ?>

<?php // Error Message For Record Not Found.

  if(isset($Error_message))

    {

  echo "<tr align='center'><td colspan='8'> $Error_message </td></tr>";

    }

?>

                                        </tbody>

                                    </table>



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

        <?php require_once('../../footer.php'); ?> 

        </div>

        <!-- /#wrapper -->

<script>

    $(document).ready(function(){

        $('#req').DataTable({                  
                  dom: 'lBfrtip',                  
                  buttons: [                    
                     {extend: 'csv'},
                     {extend: 'excel'},                   
                     ]
               });

    });

</script>

       



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>

