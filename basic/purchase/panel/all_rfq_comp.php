<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>







<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Manage CS Details : Suryam Group</title>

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

                             });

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

                        <h4 class="page-header" style="color: brown;">Manage CS Details</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

               

                <!-- /.row -->

                <div class="row">







                <!-- Body Starts Here -->    



<script>

  

  if(window.history.replaceState){

    history.replaceState(null, null, window.location.href);

  }

</script>







                    <div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                                 <a href="all_rfq_comp.php" class="btn btn-default btn-md active" >Competitive</a> 

                                  <a href="all_rfq_non_comp.php" class="btn btn-info btn-xs">Non Competitive</a>  

                                  
<form method="post" class="form-inline col-md-1 pull-right" style="text-align:right; " action="rfq_com_downld_report.php?status=1"> 

                                    

                                    <input type="submit" name="podown_treport" value="Download" class="btn btn-warning btn-xs"> 

                                

                                </form>
                                



                                

                            </div>

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>



                                        <thead> 



                                            <tr style="background-color:#a2fc8b;"> 



                                             <th>Sl. No</th>

                            <th>CS No</th>

                            <th>CS Date</th>

                            <th>No. Of Quote</th>

							<th>Project Type</th>

                            <th>Project</th>

                            <th>RFQ No.</th>

                            <th>Status</th>
                            
                            <th>RFQ Status</th>

                             <th>Date</th>

                              <th>Operations</th>



                                                



                                            </tr> 



                                        </thead> 



                                         <tbody>



<?php









                $result = mysqli_query($con,"SELECT x.*,y.`pname`, z.`rfq_status` FROM `prj_cs_approval` x, `prj_project` y, `prj_rfq` z WHERE x.`prjct_id`=y.`id` AND x.`rfq_no`=z.`rfq_no` AND x.`status`='1' AND z.`rfq_status`='Competitive' ORDER BY x.`id` DESC");





                        $i=1;



                    while($fetch=mysqli_fetch_object($result))



                        {

                ?>



                <tr><td><?php echo $i; ?></td>

                  <td><?php echo $fetch->id; ?></td>

                  <td><?php  $date = $fetch->created_on;

                             $dt = new DateTime($date);

                               

                       echo $dt->format('Y-m-d');?></td>

                  <td><?php $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);



                  $cntftch = mysqli_fetch_object($cntqry);

                  echo $cntftch->num; ?></td>

				  <td><?php $rfqqry = mysqli_query($con,"SELECT * from `prj_rfq` where `rfq_no` =".$fetch->rfq_no);



                  $rfqftch = mysqli_fetch_object($rfqqry);

				  $ptypeqry = mysqli_query($con,"SELECT * from `mstr_rate_rqst_type` where `id` =".$rfqftch->prj_type);



                  $ptypeftch = mysqli_fetch_object($ptypeqry);

                  echo $ptypeftch->prj_type; ?></td>

                  <td><?php echo $fetch->pname; ?></td>

                  <td><?php echo $fetch->rfq_no; ?></td>

                  <td><?php   if($fetch->canceled_flag != '0'){



                    echo 'CANCELED';

                  }

                  else if($fetch->rechecked_flag != '0'){



                    echo 'RECHECKED';

                  }

else{

    if($fetch->apprval_flag == '1'){



      echo 'INITIATED';



    }

    else if($fetch->apprval_flag == '2'){

      echo 'CHECKED';

    }

    else if($fetch->apprval_flag == '3'){

      echo 'PASSED';

    }

    else{

      echo 'APPROVED';

    } }?>

        





    </td>
    <td><?php echo $fetch->rfq_status;?></td>

                  <td><?php if($fetch->canceled_flag != 1){ echo $fetch->apprvl_flag_dt;}else{ echo $fetch->canceled_dt;} ?></td>

                  <td><a href="viewprepairedcs.php?rfq_no=<?php echo $fetch->rfq_no; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>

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

        <?php require_once('../../footer.php'); ?>

        </div>

        <!-- /#wrapper -->



       



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>

