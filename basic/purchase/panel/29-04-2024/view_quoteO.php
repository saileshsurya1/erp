<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Quotation Details: Suryam Group</title>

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

        <style>
          .glyphicon{
            line-height: 0 !important;
          }

          @media print {
            #printPageButton {
              display: none;
            }
          }
        </style>
		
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
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

    <script>
       $(function () {
        $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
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
                        <h5 class="page-header" style="color: brown;font-weight: bold;text-align: center;">QUOTATION DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php	
          //$id=$_GET['id'];
          //$sql_fetch = mysqli_query($con,"SELECT x.*,y.*, x.id as mat_id FROM `prj_order` x , `prj_project` y WHERE x.id = $id AND x.project_name = y.id AND x.status='1' ");
          //$fetch = mysqli_fetch_object($sql_fetch);
        ?>			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 

                <span>

    <a  class="btn btn-warning btn-xs" onclick="javascript:window.print();" style="font-weight: bold;" id="printPageButton">Print</a>

    </span>
                   
		<span style="float:right;">
		<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
		</span>	 	
				
      <fieldset>
          <?php 
              $quoteid = $_GET['id'];
              $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`created_on` as req_date, y.`sup_loc`, z.`pname`, a.prj_type FROM `prj_cs_quotation_original` x, `prj_rfq` y, `prj_project` z, `prj_order` c,`mstr_rate_rqst_type` a WHERE x.`id` = $quoteid AND x.`rfq_no` = y.`rfq_no` AND x.`prj_id` = z.`id` AND y.`prj_type`= a.`id` AND x.`prj_id` = c.`project_name`");

                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        $fetchs = mysqli_fetch_object($sql_fetchs) ?>


                    <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;margin-top: 40px;width: 1070px;">
                      <!-- <thead> -->

                        <tr style="margin-top: 30px;">
                          <th colspan="2">RFQ No</th>
                          <td colspan="3">
                            <?php echo $fetchs->rfq_no; ?>
                          </td>

                          <th colspan="2">RFQ Date</th>
                          <td colspan="3">
                            <?php 
                              $dt=new DateTime($fetchs->req_date);
                              echo $dt->format('Y-m-d'); 
                            ?>
                          </td>
                        </tr>
                     <!--  </thead> -->

                      <tr>
						<th colspan="2">Project Type</th>
                          <td colspan="3">
                            <?php echo $fetchs->prj_type; ?>
                          </td>
                        <th colspan="2">Project Name</th>
                        <td colspan="3"><?php echo $fetchs->pname; ?></td>
                      </tr>
                      <tr>
                        <th colspan="2">Supply Location</th>
                        <td colspan="8"><?php echo $fetchs->sup_loc; ?></td>
                      </tr>

                      <tr>
                        <th colspan="2">Project GST No</th>
                        <td colspan="8"><?php echo $fetchs->gst_no; ?></td>
                      </tr>

    <!--                   <tr>
                        <?php
                          //$quoid = $_GET['id'];
                         // $prjc = //mysqli_query($con,"SELECT a.`req_phone`, b.`fullname`, b.`uemail` FROM `prj_cs_quotation` x, `prj_rfq` y, `prj_requisition` a, `mstr_emp` b WHERE x.`id` = $quoid AND x.`rfq_no` = y.`rfq_no` AND y.`req_no` = a.`reqno` AND a.`req_person` = b.`id`");
                       //   $fetch_ct = //mysqli_fetch_object($prjc);

                //        ?>

                        <th colspan="2">Project Contact</th>
                        <td colspan="2"><?php //echo $fetch_ct->fullname; ?></td>
                        <th colspan="2">Phone No</th>
                        <td><?php //echo $fetch_ct->req_phone; ?></td>
                        <th>Email</th>
                        <td colspan="2"><?php //echo $fetch_ct->uemail; ?></td>

                      </tr>
 -->
                      <tr>
                        <th colspan="2">Supplier Name</th>
                        <td colspan="8"><?php echo $fetchs->supl_name; ?></td>
                      </tr>
                      <tr>
                        <th colspan="2">Supplier Address</th>
                        <td colspan="8"><?php echo $fetchs->supl_address; ?></td>
                      </tr>
                      <tr>
                        <th colspan="2">Supplier GST No</th>
                        <td colspan="8"><?php echo $fetchs->supl_gst; ?></td>
                      </tr>

                      <tr>
                        <th colspan="2">Supplier Mail ID</th>
                        <td colspan="3"><?php echo $fetchs->supl_mail; ?></td>
                        <th colspan="2">Supplier Contact</th>
                        <td colspan="3"><?php echo $fetchs->supl_contact; ?></td>
                      </tr>

                      <tr>
                        
                        <td colspan="10">
                          
                        </td>
                        
                      </tr>

                      <tr>
                        <th>Sl. No</th>
                        <th>Materials</th>
                        <th>Specification</th>
                        <th>HSN Code</th>
                        <th>Qty</th>
                        <th>Rate</th>
                        <th>GST Rate</th>
                        <th>Amount</th>
                        <th>GST Amount</th>
                        <th>Total Amount</th>
                      </tr>

                      <?php 
                        $qid = $_GET['id'];
                        $sql_fetchm = mysqli_query($con,"SELECT y.*,z.`material_name` FROM `prj_cs_quotation_original` x, `prj_cs_quotation_material_original` y, `prj_material` z WHERE x.`id`= $qid AND x.`unique_id` = y.`unique_id` AND y.`matid` = z.`id` AND y.`status`='1'");
                          $j = 1;
                        while($show = mysqli_fetch_object($sql_fetchm)){
                      ?>

                      <tr>
                        <td><?php echo $j; ?></td>
                        <td style="width: 300px;"><?php echo $show->material_name; ?></td>
                        <td><?php echo $show->specs; ?></td>
                        <td><?php echo $show->hsn_code; ?></td>
                        <td><?php echo $show->qty." Nos"; ?></td>
                        <td><?php echo "Rs. ".$show->rate; ?></td>
                        <td><?php echo $show->gst_rate." %"; ?></td>
                        <td><?php echo "Rs. ".$show->amount; ?></td>
                        <td><?php echo "Rs. ".$show->gst_amount; ?></td>
                        <td><?php echo "Rs. ".$show->total_amount; ?></td>
                      </tr>

                      <?php $j++; } ?>

                      <tr>
                        <th>Transport</th>
                        <td><?php echo $fetchs->transport; ?></td>
                        <td colspan="3"></td>
                        <td><?php echo "Rs. ".$fetchs->transport_rate; ?></td>
                        <td><?php echo $fetchs->transport_gst_rate." %"; ?></td>
                        <td><?php echo "Rs. ".$fetchs->transport_amount; ?></td>
                        <td><?php echo "Rs. ".$fetchs->transport_gst_amount; ?></td>
                        <td><?php echo "Rs. ".$fetchs->transport_total; ?></td>
                      </tr>

                      <tr>
                        <th>Inspection</th>
                        <td><?php echo $fetchs->inspection; ?></td>
                        <td colspan="3"></td>
                        <td><?php echo "Rs. ".$fetchs->inspection_rate; ?></td>
                        <td><?php echo $fetchs->inspection_gst_rate." %"; ?></td>
                        <td><?php echo "Rs. ".$fetchs->inspection_amount; ?></td>
                        <td><?php echo "Rs. ".$fetchs->inspection_gst_amount; ?></td>
                        <td><?php echo "Rs. ".$fetchs->inspection_total; ?></td>
                      </tr>

                      <tr>
                        <th colspan="7">Total</th>
                        <td style="width: 95px;"><?php echo "Rs. ".$fetchs->total_sum_amount; ?></td>
                        <td><?php echo "Rs. ".$fetchs->total_sum_gst; ?></td>
                        <td><?php echo "Rs. ".$fetchs->total_sum_all; ?></td>
                      </tr>

                      <tr>
                        
                        <td colspan="10">
                          
                        </td>
                        
                      </tr>

                      <tr>
                        <th>Warranty</th>
                        <td><?php echo $fetchs->warranty; ?></td>
                        <td colspan="8"><?php echo $fetchs->warranty_days." Years"; ?></td>
                      </tr>

                      <tr>
                        <th colspan="10">Pay Terms</th>
                      </tr>

                      <?php
                        $qid = $_GET['id'];
                        $sql_fetchpay = mysqli_query($con,"SELECT z.`pay_terms` FROM `prj_cs_quotation_original` x, `prj_cs_quotation_payterm_original` z WHERE x.`id`= $qid AND x.`unique_id` = z.`unique_id` AND z.`status`='1'");
                        $k = 1;
                        while($showpay = mysqli_fetch_object($sql_fetchpay)){ 
                      ?>

                      <td><?php echo $showpay->pay_terms; ?></td>
                      
                      <?php $k++; } ?>

                      <tr>
                        <th colspan="2">Other Terms</th>
                        <td colspan="8"><?php echo $fetchs->other_terms; ?></td>
                      </tr>
                      <tr>
                        <th colspan="2">Delivery Schedule</th>
                        <td colspan="8"><?php echo $fetchs->delivery_schedule; ?></td>
                      </tr>

                    </table>
        </fieldset>
        
          </div>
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
