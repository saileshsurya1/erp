<?php require_once('../../auth.php'); ?>

 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 

<?php require_once('../../config.php'); ?>



<?php

if(isset($_GET['rid'])) // Delete query

{

$id = $_GET['rid'];

$del = "DELETE FROM `prj_requisition` WHERE `id`=".$id;

$delsql = mysqli_query($con , $del);



if($delsql) { $delmsg="Report Deleted Successfully."; }

}

?>





<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>View EPC Requisition Details: Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">



        <!-- Custom CSS -->

       



        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]> 

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->



        

    

     <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

    

    <link rel="shortcut icon" href="images/favicon.png" />

        <!--Clock-->

        <script src="../../js/clock.js" type="text/javascript"></script>

        <!--//Clock-->



        <!-- Data tables-->

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<!-- // -->

         <link href="../../css/startmin.css" rel="stylesheet">

 <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
         <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
       
         <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>

<script>

$(document).ready(function() { 

  startclock ();

  $('#proid').DataTable({                  
                  dom: 'lBfrtip',                  
                  buttons: [                    
                     {extend: 'csv'},
                     {extend: 'excel'},                   
                     ]
               });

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

                        <h4 class="page-header">CMC REQUISITION DETAILS</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

         

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

      <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   

          <div class="col-lg-12 wrap" >

                        <div class="panel panel-default">

                            <div class="panel-heading " >

                                <span class="assa">

                                 



                                  <a href="view_req.php" class="btn btn-info btn-xs">EPC</a>  

                            <a href="mng_cmc_rqstn.php"  class="btn btn-default btn-md active">CMC</a>

                              <a href="resco_pr_req.php" class="btn btn-info btn-xs">RESCO CMC</a>

                </span>

     

              

                

                            </div>

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped" id="proid">

                                        <thead> 

                                          <tr> 

                                                <th>Sl. No</th>

                                                <th>Req No</th>

                                                <th>Req Date</th>

                                                <th>Project Name</th>

                                                <th>Sub Project</th>

                                                <th>Placed By</th>

                                                <th>Approval Date</th>

                                                <th>Approval Status</th>

                                                <th>Operations</th>  

                                          </tr> 

                                        </thead> 

                                        <tbody>

<?php 



$qry = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname` FROM `main_pr_req` x,`prj_project` y,`prj_subproject` z,`mstr_emp` a WHERE x.`placed_by`=a.`id` AND x.`project_id`=y.`id` AND x.`subprj_id`=z.`id`");

$i =1;

while($fetch = mysqli_fetch_object($qry)) {?>





                                      <tr> 

                                        <td><?php echo $i; ?></td>

                                        <td><?php echo $fetch->cmcpr_no; ?></td>

                                        <td><?php echo $fetch->present_date; ?></td>

                                        <td><?php echo $fetch->pname; ?></td>

                                        <td><?php echo $fetch->spname; ?></td>

                                        <td><?php echo $fetch->fullname; ?></td>

                                        <td><?php echo $fetch->update_date; ?></td>

                                        <td><?php if($fetch->approval == 0) {

                                         echo "Pending" ;}else if($fetch->approval == 1){ echo "1st Stage Approval" ;}

                                         else if($fetch->approval == 2){ echo "Final Stage Approval" ;} else{ echo "Rejected";}?></td>

                           

                                                

                        <td nowrap>

                                                    <a href="view_cmc_rqtn.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>



                   

                        </td>

                    </tr> 

<?php $i++; } ?>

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

        <center> <?php require_once('../../footer.php'); ?> </center>

        </div>

        <!-- /#wrapper -->



       



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>

