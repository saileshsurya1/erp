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

                        <h4 class="page-header">EPC REQUISITION DETAILS</h4>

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

                                 



                                  <a href="view_req.php" class="btn btn-default btn-md active">EPC</a>  

                            <a href="mng_cmc_rqstn.php" class="btn btn-info btn-xs">CMC</a>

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

                                                <th>Billing Milestone</th>

                                                <th>Placed By</th>

                                                <th>Approval Date</th>

                                                <th>Approved By</th>

                                                <th>Operations</th>  

                                          </tr> 

                                        </thead> 

                                        <tbody>





                    <?php



                    // $emplyID = array("1","2","16","215","90"); // Setting Up the user id's who gonna access this.



                    // if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  

                    //             { 

                    //         $test = "SELECT x.reqno,x.req_date,x.id as req_id,a.approval_date,b.fullname,c.pname,d.spname, e.sub_bms FROM `prj_requisition` x, `prj_order` y, `prj_order_details` z, `prj_req_approval` a, `mstr_emp` b, `prj_project` c, `prj_subproject` d, `prj_sub_bms` e WHERE y.id = x.project_name AND x.unique_id = a.unique_id AND x.sub_work = e.id AND y.unique_id = z.unique_id AND a.`approved_by` = b.`id` AND y.project_name = c.`id` AND x.sp_id = d.id ORDER BY x.`created_on`";

                    //         $result = mysqli_query($con,$test);

                    //     }

                    //     else{

                    //         $usid = $_SESSION['ERP_SESS_ID'];

                            $test = "SELECT x.project_type,x.reqno,x.req_date,x.id as req_id,a.approval_date,b.fullname,c.pname,d.spname, e.sub_bms FROM `prj_requisition` x, `prj_order` y, `prj_order_details` z, `prj_req_approval` a, `mstr_emp` b, `prj_project` c, `prj_subproject` d, `prj_sub_bms` e WHERE y.id = x.project_name AND x.unique_id = a.unique_id AND x.sub_work = e.id AND y.unique_id = z.unique_id AND a.`approved_by` = b.`id` AND y.project_name = c.`id` AND x.sp_id = d.id ORDER BY x.`created_on`";



                            $result = mysqli_query($con,$test);

                        // }



                                       $i=1; 

                            while($fetchp=mysqli_fetch_object($result))

                                              {

?>

                                      <tr> 

                                                <td><?php echo $i; ?></td> 

                                                <td><?php echo $fetchp->reqno; ?></td>

                                                <td>

                                                    <?php echo $fetchp->req_date; ?>

                                                </td>

                                                <td>

                                                    <?php



                                                      if($fetchp->project_type == 'EPC'){



                                                        echo $fetchp->pname;







                                                      }else{







                                                        $prj = mysqli_query($con,"SELECT c.`pname` FROM `prj_project` c, `prj_requisition` x WHERE x.`project_name` = c.`id` AND x.`id` = '$fetchp->req_id' AND  x.`project_type` = 'Office'");



                                                        $ftpr = mysqli_fetch_object($prj);



                                                        echo $ftpr->pname; 



                                                      }







                                                      



                                            



                                                    ?>

                                                </td>

                                                <td><?php echo $fetchp->spname; ?></td>

                                                <td><?php echo $fetchp->sub_bms; ?></td>

                                                <td>

                                                    <?php

                                      /*$place = mysqli_query($con, "SELECT b.fullname FROM `prj_requisition` x, `mstr_emp` b WHERE x.reqno = $fetchp->reqno AND x.`placed_by` = b.`id` ");

                                    

                                      $placeby = mysqli_fetch_object($place);



                                      echo $placeby->fullname;*/

                                    ?>

                                                </td>

                                                <td><?php echo $fetchp->approval_date; ?></td>

                                                

                                                <td>

                                                    

                                                     <?php echo $fetchp->fullname; ?>

                                                    

                                                        

                                                </td>

                        <td nowrap>

                                                    <a href="../../project/panel/view_rfq.php?id=<?php echo $fetchp->req_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                                                    <!-- <a href="edit_receipt.php?id=<?php //echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->

                                            <!--         <a href="view_req.php?rid=<?php //echo $fetchp->req_id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->

                            

                   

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

