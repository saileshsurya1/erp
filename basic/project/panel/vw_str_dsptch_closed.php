<?php require_once('../../auth.php'); ?>

 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 

<?php require_once('../../config.php'); ?>



<?php



if(isset($_POST['sbmtenqry'])){

    $updt_date = $_POST['updt_date'];

    $curnt_pstn = mysqli_real_escape_string($con,$_POST['curnt_pstn']);

    $smrn_no = $_POST['smrn_no'];

    $created_on = date('Y-m-d H:i:s');



    $sql = mysqli_query($con, "INSERT INTO `prj_rtrn_updates`(`smrn_no`, `updt_date`, `curnt_pstn`, `created_on`, `status`) VALUES ('$smrn_no', '$updt_date', '$curnt_pstn', '$created_on', '1')" );



    //$last_id = mysqli_insert_id($con);



    if($sql){



        $msg="Updated Current Position Successfully.";

    }

    else{ 

        $msg = "Not Added.";

    }



}

?>



<?php



if(isset($_POST['sbmtarv'])){

    $updt_date = $_POST['updt_date'];

    $curnt_pstn = mysqli_real_escape_string($con,$_POST['curnt_pstn']);

    $smrn_no = $_POST['smrn_no'];

    $created_on = date('Y-m-d H:i:s');



    $sql = mysqli_query($con, "INSERT INTO `prj_rtrn_updates`(`smrn_no`, `updt_date`, `curnt_pstn`, `created_on`, `status`) VALUES ('$smrn_no', '$updt_date', '$curnt_pstn', '$created_on', '1')" );



    //$last_id = mysqli_insert_id($con);



    if($sql){



        $msg="Updated Current Position Successfully.";



        $updt_qry = mysqli_query($con,"UPDATE prj_mtrl_rtrn_splr SET arvl_flag = '1' WHERE smrn_no = $smrn_no ");

    }

    else{ 

        $msg = "Not Added.";

    }



}

?>





<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Store to Store All Request Closed Details: Suryam Group</title>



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





<!-- DATETIMEPICKER CDNs -->

            <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

            

            <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->

 <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">

        <script>

          $(document).ready(function() { 

            startclock ();

          })

        </script>



        <!-- <script>

          $(document).ready(function() { 

            startclock ();

            $('#proid').DataTable();

          })

        </script> -->



        <script>

           $(function () {

            $('#datetimepicker1').datetimepicker({

                format:'YYYY-MM-DD',

                widgetPositioning:{

                    horizontal: 'auto',

                    vertical: 'bottom'

                }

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

                        <h4 class="page-header">STORE TO STORE ALL REQUEST CLOSED DETAILS</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

               

                <!-- /.row -->

                <div class="row" style="margin-top: 25px;">

                <!-- Body Starts Here -->    

      <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   

          <div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                                <span>

                                    <a href="vw_str_dsptch.php" class="btn btn-primary btn-xs"><b>All requests</b></a>  

                                    <a href="vw_str_dsptch_closed.php" class="btn btn-default btn-md active"><b> Closed</b></a> 

                                    <a href="vw_str_dsptch_pending.php" class="btn btn-danger btn-xs"><b>Rejected</b></a>

                                </span>

                            </div>

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive" style="overflow: unset;">

                                    <table class="table table-striped" id="proid">

                                        <thead> 

                                            <tr> 

                                                <th>Sl. No</th>

                                                <th>Req No</th>

                                                <th>Date</th>

                                                <th>Req By</th>

                                                <th>From Store</th>

                                                <th>To Store</th>

                                               <th>Mat. Status</th>

                                                <th>App. Status</th>

                                                <th>Operations</th>  

                                            </tr> 

                                        </thead> 

                                        <tbody>





<?php

        

            //$search_by = mysqli_real_escape_string($con,$_GET['search_by']);

            //$pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection

            $result = mysqli_query($con,"SELECT x.*, d.`fullname`,y.`inventory_name` FROM `prj_str_dsptch` x, `mstr_emp` d, `prj_inventory` y WHERE x.`req_by_id` = d.`id` AND x.`frm_str` = y.`id`   AND x.`first_stage_aprrove`='1' AND  x.`second_stage_aprrove`='1' ORDER BY x.`req_no` DESC");



          

   

$i=1; 

    while($fetchp=mysqli_fetch_object($result))

      {

        $reqt = mysqli_query($con,"SELECT SUM(y.`reqd_qty`) as req_total FROM `prj_str_dsptch` x, `prj_str_mtrl` y WHERE x.`req_no` = $fetchp->req_no AND x.`unique_id` = y.`unique_id` ");



            $freqt = mysqli_fetch_object($reqt);



            $smt = $freqt->req_total;







            $isst = mysqli_query($con,"SELECT SUM(y.`dsptch_qty`) as ist FROM prj_str_ttl x ,prj_str_ttl_mat y WHERE x.`req_no` = $fetchp->req_no AND x.`unique_id` = y.`unique_id` AND (x.`first_stage_aprrove`!=3 OR x.`second_stage_aprrove`!=3) ");



            $fisst = mysqli_fetch_object($isst);



            $imt = $fisst->ist;







            if($smt == $imt){



                



                $val= "<b style='color:green'>Completed</b>";



            } else{

                continue;

                if($fetchp->first_stage_aprrove == '1' && $fetchp->second_stage_aprrove=='1'){

                    $val= "<b style='color:orange'>In Progress</b>";

                 }

                 

                 else if($fetchp->first_stage_aprrove == '3' || $fetchp->second_stage_aprrove == '3'){

                    

                    $val= "<b style='color:red'>Rejected</b>";

                 }

                 else{



                    $val= "<b style='color:orange'>Pending</b>";

                 }



            }

?>

        <tr> 

            <td><?php echo $i; ?></td> 

            <td><?php echo $fetchp->req_no; ?></td>

            <td><?php echo $fetchp->req_dt; ?></td>

            <td><?php echo $fetchp->fullname; ?></td>

            <td><?php echo $fetchp->inventory_name; ?></td>

            <td>

                <?php

                    $tst = mysqli_query($con,"SELECT inventory_name FROM prj_inventory WHERE id = '$fetchp->to_str' ");

                    $fth = mysqli_fetch_object($tst);

                    echo $fth->inventory_name; 

                ?>

            </td>

            <td>

                <?php



                    echo $val;



                ?>

            </td>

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

            

            <td nowrap>

                <a href="vw_str_mtrl.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                <!-- <a href="str_to_str_dsptch.php?id=<?php //echo $fetchp->req_no; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->

               <!--  <a href="str_dsptch.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Issue</b></a> -->

            </td>

        </tr> 





<script>

    // This Script is Dynamic Hide/Show for "Tracking Report" Table.

    //$(document).ready(function(){

        // var avl = '<?php //echo $fetchp->arvl_flag; ?>';

        // if(avl == 0){

            $("#showdetail<?php echo $i; ?>").hide();

                $("#flw_up<?php echo $i; ?>").click(function(){

            

                    $("#showdetail<?php echo $i; ?>").show();

                });

                $("#cmessage<?php echo $i; ?>").click(function(){

                    $("#showdetail<?php echo $i; ?>").hide();

            });

        // }else{

        //     $("#showdetail<?php echo $i; ?>").hide();

        // }

    //});

</script>





        <?php $i++; } ?>

        <?php // Error Message For Record Not Found.

            if(isset($Error_message))

            {

                echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";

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

        <center> <?php require_once('../../footer.php'); ?> </center>

        </div>

        <!-- /#wrapper -->



       

        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>

