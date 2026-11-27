<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>View MRN Details: Suryam Group</title>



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



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>

        <![endif]-->

        

         <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

        

        <link rel="shortcut icon" href="images/favicon.png" />

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>



<style>

  #disp th{

    text-align: center;

  }

</style>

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

                        <h5 class="page-header" style="color: brown;">MRN DETAILS</h5>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

        <?php   

        $id=$_GET['id'];

     $result = mysqli_query($con,"SELECT x.*,y.`inventory_name`,z.`supplier_name`,a.`fullname` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`mstr_emp` a WHERE x.`suplr_name_id` = z.`id` AND x.`createdby_id`=a.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`id`=".$id);

        $fetch = mysqli_fetch_object($result);





        ?>             

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here --> 

                   

        <span style="float:right;">

       

        <a href="mngmrn.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</a>

        </span>     

                <fieldset>

                    <legend>

                      <h5><b>Basic:-</b></h5><br>

                    </legend>   

                    



                    <div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Date">Order Date :</label>

                                <?php echo $fetch->ordr_dt; ?>

                                

                            </div>

                        </div>

                                <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Supplier Name">Supplier Name :</label>

                                <?php echo $fetch->supplier_name; ?>

                                

                                  

                            </div>

                        </div>



               </div>

              <div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Date">Invoice No. :</label>

                                <?php echo $fetch->inv_no; ?>

                                

                            </div>

                        </div>

                                <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Supplier Name">Godown Name :</label>

                                <?php echo $fetch->inventory_name; ?>

                                

                                  

                            </div>

                        </div>



               </div>

                             <div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Date">Contact No. :</label>

                                <?php echo $fetch->dispatch_cntact_no; ?>

                                

                            </div>

                        </div>

                                <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Supplier Name">Arrival Date :</label>

                                <?php echo $fetch->arrival_dte; ?>

                                

                                  

                            </div>

                        </div>



               </div>

                                            <div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Date">MRN No. :</label>

                                <?php echo $fetch->mrn_no; ?>

                                

                            </div>

                        </div>

                                <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Supplier Name">MRN Date :</label>

                                <?php echo $fetch->mrn_dte; ?>

                                

                                  

                            </div>

                        </div>



                        



               </div>

                             <div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Date">Created By :</label>

                                <?php echo $fetch->fullname; ?>

                                

                            </div>

                        </div>

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Supplier Name">MRN Attachment :</label>

        <?php $sql2 = "SELECT x.* FROM `prj_mrn_attachment` x, prj_mrn y  WHERE x.`mrn_id`='$id'  and y.id=x.mrn_id  and x.status='1' ";

          $res2 = mysqli_query($con, $sql2);

          while($row2 = mysqli_fetch_object($res2)){ 

            if($row2->mrn_attach!=''){

            ?>

            <a href="mrn_attachment/<?php echo $row2->mrn_attach;?>" target="_blank">

          <?php echo $row2->mrn_attach; ?></a><br>

        

        <?php } } ?>

                                 

            <!--<a href="mrn_acceptance_attachment/<?php //echo $fetch->mrn_attachment;?>" target="_blank">

          <?php echo $fetch->mrn_attachment; ?></a>-->

                                

                                  

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label>Invoice Attachment :</label>

                              <a href="mrn_acceptance_attachment/<?php echo $fetch->mrn_attachment;?>" target="_blank">

                                <?php echo $fetch->mrn_attachment; ?></a>

                                

                            </div>

                        </div>
                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="Supplier Name">Toll Gate Attachment :</label>

        <?php $sql2 = "SELECT x.* FROM `prj_mrn_toll_attachment` x, prj_mrn y  WHERE x.`mrn_id`='$id'  and y.id=x.mrn_id  ";

          $res2 = mysqli_query($con, $sql2);

          while($row2 = mysqli_fetch_object($res2)){ 

            if($row2->toll_attach!=''){

            ?>

            <a href="uploads/toll_document/<?php echo $row2->toll_attach;?>" target="_blank">

          <?php echo $row2->toll_attach; ?></a><br>

        

        <?php } } ?>

                                 

            

                                

                                  

                            </div>

                        </div>
                    </div>

                   

                        

                </fieldset><br>



                                <fieldset>

                    <legend><h5><b>MRN Material info:-</b></h5></legend>



                    <table class="table table-bordered table-hover">

                      <thead>

                           <tr>

                                <th>Sl. No.</th>

                                <th>Materials</th>

                                <th>UOM</th>

                                <th>Quantity Dispatched</th>

                                <th>Quantity Received</th>

                                <th>Short / Excess</th>

                        </tr>

                      </thead>



                      <?php 

                        

                        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`mrn_matid`=y.`id` AND x.`status` = '1' AND x.`mrn_qty_recv` <> 'No' AND x.`unique_id`=".$fetch->id);





                        $i = 1;

                        // $fetchs = mysqli_fetch_object($sql_fetchs);



                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>

                            

                            <tbody>

                              <tr>

                                <td><?php echo $i; ?></td>

                                <td><?php echo $fetchs->material_name; ?></td>

                                <td><?php echo $fetchs->mrn_uom; ?></td>

                                <td><?php echo $fetchs->mrn_qty_disp; ?></td>

                                <td><?php echo $fetchs->mrn_qty_recv; ?></td>

                                <td><?php echo $fetchs->shrt_excs; ?></td>

                              </tr>

                            </tbody>



                        <?php

                          $i++; 

                          } ?>

                    

                    </table>

                </fieldset>

                <fieldset>



<div class="col-lg-12"> <b>MRN Update Details:</b>



            <table class="table table-bordered table-hover">

                      <thead>

                        <tr>

                                <th>Sl. No.</th>

                                <th>Employee</th>

                                <th>Message</th>

                                <th>Date</th>



                        </tr>

                      </thead>



      

                            <tbody>

                                <?php         $unique_id = $fetch->id;

                                $nm_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `prj_mrn_updates` x,`mstr_emp` y WHERE x.`unique_id`='$unique_id' AND x.`updt_by_id`=y.`id` ");



                                $j = 1;

                                while($emp_ft=mysqli_fetch_object($nm_qry)) {?>

                                    <tr>

                               <td><?php echo $j; ?></td>

                               <td><?php echo $emp_ft->fullname; ?></td>

                               <td><?php echo $emp_ft->up_msg; ?></td>

                               <td><?php echo $emp_ft->updt_dt; ?></td>

                           </tr>

                               <?php $j++; } ?>

                           </tbody>



    





                    

                    </table>

                </div>

             </fieldset>

                

<br><br>

        <!-- </div> -->

                            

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

