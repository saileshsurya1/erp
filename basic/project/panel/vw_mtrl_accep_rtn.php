<?php require_once('../../auth.php'); ?>

 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 

<?php require_once('../../config.php'); ?>

<?php

if(isset($_GET['rid'])) // Delete query

{

$id = $_GET['rid'];

$del = "DELETE FROM `prj_mtrl_rtrn_gdwn` WHERE `id`=".$id;

$delsql = mysqli_query($con , $del);



if($delsql) { $delmsg="Record Deleted Successfully."; }

}

?>





<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>View Material Return to Godown Acceptance: Suryam Group</title>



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



        <!-- Data tables-->

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<!-- // -->



<!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">

        <script>

          $(document).ready(function() { 

            startclock ();

          })

        </script>



        <script>

          $(document).ready(function() { 

            startclock ();

            $('#proid').DataTable();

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

                        <h4 class="page-header">MATERIAL RETURN TO GODOWN ACCEPTANCE</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

         

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

      <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   

    <?php if(isset($_GET['msg'])) { echo "<i style=color:#D71313;>".$_GET['msg']."</i>"; } ?>   



          <div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                                <span>

                                    <button onclick="javascript:location.href='material_rtrn_gdwn.php'" class="btn btn-success btn-xs" style="font-weight: bold;">MATERIAL RETURN TO GODOWN</button>
                                    <a href="mtrl_my_return.php" class="btn btn-info btn-xs"><b>My Returns</b></a>  
                                    <a href="vw_mtrl_accep_rtn.php" class="btn btn-default btn-md active"><b> Acceptance Pending</b></a> 
                                    <a href="vw_mtrl_gdwn.php" class="btn btn-danger btn-xs"><b>Rejected</b></a>


                                </span>

                

                                <span style="float:right;">

                                <!-- <form name='search' method='get'>

                                  <input type='text' name='search_by' placeholder='Search Name' autocomplete='off' style="width:95px;" required>

                                  <input type='submit' value='Search' class="btn btn-success btn-xs">

                                </form> -->

                                </span> 

              

                

                            </div>

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped" id="proid">

                                        <thead> 

                                            <tr> 

                                                <th>Sl. No</th>

                                                <th>PMR No</th>

                                                <th>Date</th>

                                                <th>Project Name</th>

                                                <th>Sub Project</th>

                                                <th>BMS</th>

                                                <th>Issued By</th>

                                                 <th>Status</th>

                                                <th>Operations</th>  

                                            </tr> 

                                        </thead> 

                                        <tbody>





<?php

        

            //$search_by = mysqli_real_escape_string($con,$_GET['search_by']);

            $pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection

            $result = mysqli_query($con,"SELECT x.`id`,x.`pmr_no`,x.`date_req`, y.`pname`,z.`spname`, d.`fullname`, e.`vendor_name`, f.`sub_bms`,x.`first_stage_aprrove` FROM `prj_mtrl_rtrn_gdwn` x, `prj_project` y, `prj_subproject` z, `mstr_emp` d, `prj_vendor` e, `prj_sub_bms` f WHERE x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_id` = e.`id` AND x.`bms` = f.`id` AND x.`rspn_by_id` = d.`id` AND x.`rspn_by_id`='$pm' AND x.`first_stage_aprrove` ='0' ORDER BY x.`created_on`");



          

   

$i=1; 

    while($fetchp=mysqli_fetch_object($result))

      {

?>

        <tr> 

            <td><?php echo $i; ?></td> 

            <td><?php echo $fetchp->pmr_no; ?></td>

            <td><?php echo $fetchp->date_req; ?></td>

            <td><?php echo $fetchp->pname; ?></td>

            <td><?php echo $fetchp->spname; ?></td>

            <td><?php echo $fetchp->sub_bms; ?></td>

            <td><?php echo $fetchp->fullname; ?></td>

            <td><?php 

               if($fetchp->first_stage_aprrove == '1'){

                          echo "<b style='color:green;'>Approved</b>";

                        }

                          if($fetchp->first_stage_aprrove == '2'){

                          echo "<b style='color:orange;'>Recheck</b>";

                        }

                        if($fetchp->first_stage_aprrove == '0'){

                          echo "<b style='color:orange;'>Pending</b>";

                        }

                         

                        if($fetchp->first_stage_aprrove == '3'){

                          echo "<b style='color:red;'>Rejected </b>";

                        } 

             ?></td>

            

            <td nowrap>

              <a href="vw_mtrl_gdwn_dtls.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

              <?php if($fetchp->first_stage_aprrove == '0'){ ?>

              <a href="material_rtrn_gdwn.php?id=<?php echo $fetchp->pmr_no; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>

          <?php } ?>



            

              <!-- <a href="vw_material_issue.php?rid=<?php echo $i; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a> -->

            </td>

        </tr> 

        <?php $i++; } ?>

        <?php // Error Message For Record Not Found.

            if(isset($Error_message))

            {

                echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";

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

