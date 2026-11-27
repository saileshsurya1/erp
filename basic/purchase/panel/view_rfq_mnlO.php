<?php 

require_once('../../config.php'); 

?>





<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>View Details: Suryam Group</title>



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



        <!-- DATETIMEPICKER CDNs -->

          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

          <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

       

          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->

    

    <link rel="shortcut icon" href="images/favicon.png" />



    </head>

    <body>



        <div id="wrapper">

            <div id="page-wrapper" style="margin-top:0px;margin-left: 0px; ">

              <div class="row" style="margin-top: -55px;">

                <div class="col-lg-12">

                  <h5 class="page-header" style="color: brown;font-weight: bold;text-align: center;font-size: 17px;">View Details</h5>

                </div>

                    <!-- /.col-lg-12 -->

              </div>



                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here --> 

  



        

        <form name="form" method="POST" class="forms-sample" >





          <fieldset>

           <?php 

           

                  $rfq_no = $_GET['rfq_no'];

                  $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`pname`,z.`fullname`, a.prj_type as `ptype` FROM `prj_rfq` x,`prj_project` y,`mstr_emp` z,`mstr_rate_rqst_type` a WHERE x.`prjct_cntct_prsn_id` =z.`id` AND x.`prj_type`= a.`id` AND x.`prj_id`=y.`id` AND x.`rfq_no`='$rfq_no'");



            

          

                  



                  $fetchs = mysqli_fetch_object($sql_fetchs);  ?>



                    <legend><h5><b>RFQ Details info:-</b></h5></legend>







             



                    <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">

                      <!-- <thead> -->

                        <tr>

                          <th colspan="2">RFQ No</th>

                          <td colspan="3">

                            <?php echo $fetchs->rfq_no;  ?>

                            <input type="hidden" name="rfq_no" id="rfq_no" value="<?php echo $fetchs->rfq_no; ?>">

                          </td>



                          <th colspan="2">RFQ Date</th>

                          <td colspan="3">

                            <?php 

                              $dt=new DateTime($fetchs->created_on);

                              echo $dt->format('Y-m-d'); 

                            ?>

                          </td>

                        </tr>

                     <!--  </thead> -->



                      <tr>

						<th colspan="2">Project Type</th>

                        <td colspan="2">

                          <?php echo $fetchs->ptype;  ?>

                          <input type="hidden" name="prj_type" id="prj_type" value="<?php echo $fetchs->prj_type; ?>">

                        </td>

                        <th>Project Name</th>

                        <td colspan="5">

                          <?php echo $fetchs->pname;  ?>

                          <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $fetchs->prj_id; ?>">

                          

                        </td>

                      </tr>

                      <tr>

                        <th colspan="2">Supply Location</th>

                        <td colspan="8"><?php echo $fetchs->sup_loc;  ?></td>

                      </tr>



                      <tr>

                        <th colspan="2">Project Contact</th>

                        <td colspan="2">

                          <?php echo $fetchs->fullname;?>

                          <input type="hidden" name="project_contact" id="project_contact" value="<?php echo $fetchs->prjct_cntct_prsn_id; ?>">

                        </td>

                        

                        <th>Phone No</th>

                        <td colspan="5">

                          <?php echo $fetchs->prjct_conact_no; ?>

                          <input type="hidden" name="phone_no" id="phone_no" value="<?php echo $fetchs->prjct_conact_no; ?>"> 

                        </td>

                 

                      </tr>



                    



                      <tr>

                        

                        <td colspan="10">

                          

                        </td>

                        

                      </tr>



                      <tr >

                        <th>Sl. No</th>

                        <th colspan="3">Materials</th>

                       
                        <th colspan="3">Specification</th>
                        <th>Qty</th>

                       

                      </tr>



                      <?php 

                        $rfqid = $_GET['rfq_no'];

                      

                         



                          $sql_fetchm = mysqli_query($con,"SELECT x.*,y.`material_name`, y.`uom` FROM `prj_item_req_all` x,`prj_material` y,`prj_rfq` z WHERE x.`unique_id`=z.`unique_id`  AND z.`rfq_no` = '$rfqid'  AND x.`material_id` =y.`id`");

                   

                          $j = 1;

                        while($show = mysqli_fetch_object($sql_fetchm)){

                      ?>



                      <tr>

                        <td><?php echo $j;?></td>

                        <td colspan="3">

                          <?php echo $show->material_name;?>

                          <input type="hidden" name="matid[]" id="matid" value="<?php echo $show->material_id;?>">

                        </td>

                        <td colspan="3">

                          <?php echo stripcslashes($show->spec);?>

                          

                        </td>



  

                        <td>

                          <div class="input-group">

                            <input type="text" name="qty[]" id="qty" class="form-control" placeholder="Enter Quantity" value="<?php echo $show->qty;?>" onkeyup="return getValues()" required readonly>

                            <span class="input-group-addon"><?php echo $show->uom;?></span>

                          </div>

                        </td>

                        

                      </tr>



                      <?php $j++; } ?>





            

                    </table>

                   

            <?php if(isset($_GET['rfq_no'])) {



$rfq_no = $_GET['rfq_no'];



$mail_qry = mysqli_query($con, "SELECT x.* FROM `prj_rfq_supl_mail` x,`prj_rfq` y WHERE x.`unique_id`=y.`unique_id` AND y.`rfq_no`=".$rfq_no);



while($mailftch = mysqli_fetch_object($mail_qry)){

?>

 <div class="col-lg-12">  

      <div class="col-lg-4">  

                  <div class="form-group"> 

                      <label for="expctd_arrvl_date">Mail Id</label>

                    

                          <input type="text" class="form-control" value="<?php echo $mailftch->supl_mail;  ?>" readonly autocomplete="off">

                    

                  </div>

              </div>

                  <div class="col-lg-4">  

                  <div class="form-group"> 

                      <label for="expctd_arrvl_date">CC</label>

                    

                          <input type="text" class="form-control" value="<?php echo $mailftch->cc_mail_id;  ?>" readonly autocomplete="off">

                    

                  </div>

              </div>

                  <div class="col-lg-4">  

                  <div class="form-group"> 

                      <label for="expctd_arrvl_date">BCC</label>

                    

                          <input type="text" class="form-control" value="<?php echo $mailftch->bcc_mail_id;  ?>" readonly autocomplete="off">

                    

                  </div>

              </div>

            </div>

<?php } }?> 



        

          </div>

        </div>

              

         <!-- //Body Ends Here -->      

                </div>

                <!-- /.row -->

            </div>

            <!-- /#page-wrapper -->

            <!-- Footer Section -->

        <footer class="footer" style="height: 40px; left: 0; bottom: 0; width: 100%; text-align: center;">

          <div class="container-fluid clearfix">

              <center><p style="margin-top: 15px;"><b>&copy; <?php echo date('Y'); ?> All Rights Reserved | Developed by <a style="text-decoration:none;" href="http://www.groupsurya.co.in" target="_blank">Suryam Group</a></b></p></center>

          </div>

        </footer>

            <!-- //End Footer Section -->

        </div>

        <!-- /#wrapper -->



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>