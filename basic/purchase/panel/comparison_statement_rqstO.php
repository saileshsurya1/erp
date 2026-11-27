<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>





<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>CS Request Details : Suryam Group</title>

  <!-- Bootstrap Core CSS -->



    

    <!-- Bootstrap Core CSS -->



        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->



        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->



        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->



        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->



        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->



        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">





        <!-- jQuery -->



        <script src="../../js/jquery.min.js"></script>



        <!-- Bootstrap Core JavaScript -->



         <script src="../../js/bootstrap.min.js"></script> 





       

    



        <link rel="shortcut icon" href="images/favicon.png" />



        <!--Clock-->



        <script src="../../js/clock.js" type="text/javascript"></script>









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

   

   

} );

</script>



<!-- <script>

    // data table search for each field...

    $(document).ready(function() {

        // Setup - add a text input to each footer cell

        $('#pro_id thead tr').clone(true).appendTo( '#pro_id thead' );

        $('#pro_id thead tr:eq(1) th').each( function (i) {

            var title = $(this).text();

            $(this).html( '<input type="text" placeholder="Search '+title+'" />' );

     

            $( 'input', this ).on( 'keyup change', function () {

                if ( table.column(i).search() !== this.value ) {

                    table

                    .column(i)

                    .search(this.value)

                    .draw();

                }

            } );

        } );

     

        var table = $('#pro_id').DataTable( {

            orderCellsTop: true,

            fixedHeader: true

        } );

    } );

</script>  --> 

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

                        <h4 class="page-header" style="color: brown;">CS Request Details</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

               

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

                    

                    <div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                                

                                        <a href="comparison_statement_rqst.php" class="btn btn-default btn-md active">All Request</a>

                                        <a href="cs_initiate_pending_reqst.php" class="btn btn-info btn-xs">Pending Request</a> 

                                        <a href="recheck_cs_rqst.php" class="btn btn-info btn-xs">Recheck Request</a>

                                        <a href="pnding_cs_stmnt_rqst.php" class="btn btn-info btn-xs">Pending Approval</a>

                                        <a href="all_comparison_statement.php" class="btn btn-info btn-xs">CS Details</a>

                                        <a href="canceled_cs.php" class="btn btn-info btn-xs">Reopened CS</a>



                                

                            </div>

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>

                                                                                <thead> 



                                            <tr style="background-color:#a2fc8b;"> 



                                      <th>Sl. No.</th>

                                      <th>RFQ No.</th>

									  <th>Project Type</th>

                                      <th>Project</th>

                                      <th>No Of Quotations</th>

                                      <th>Status</th>

                                      <th>Operation</th>

            

                                           </tr> 



                                        </thead> 



<tbody>

    <?php









                $result = mysqli_query($con,"SELECT x.*,y.`pname`, z.`prj_type` as ptype FROM `prj_rfq` x, `prj_project` y, `mstr_rate_rqst_type` z WHERE x.`prj_id`=y.`id` AND x.`prj_id`=y.`id` AND x.`prj_type`= z.`id` ORDER BY x.`id` DESC");





                        $i=1;



                    while($fetch=mysqli_fetch_object($result))



                        {

                ?>

    <tr>

    <td><?php echo $i; ?></td>

    <td><?php echo $fetch->rfq_no;?></td>

	<td><?php echo $fetch->ptype;?></td>

    <td><?php echo $fetch->pname;?></td>	

    <td><?php $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);



                  $cntftch = mysqli_fetch_object($cntqry);

                  echo $cntftch->num; ?></td>
                  <td><?php echo $fetch->rfq_status;?></td>
    <td>

<?php if($cntftch->num == 0){ ?>



     <a href="rfq_quote_mnl.php?rfq_no=<?php echo $fetch->rfq_no; ?>" class="btn btn-xs btn-info" >ADD SUPPLIER</a>



<?php } else{?>

        <a href="cs_rqst_viewcs.php?rfq_no=<?php echo $fetch->rfq_no; ?>&&prj_id=<?php echo $fetch->prj_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a> <?php } ?></td>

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

        <?php require_once('../../footer.php'); ?>

        </div>

        <!-- /#wrapper -->



       



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>

