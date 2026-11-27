<?php require_once('../../auth.php'); ?>

<?php
if(isset($_POST['paysbmt'])) // Add query
{
  $po_no = $_POST['po_no'];
  $prj_id = $_POST['prj_id'];
  $sp_id = $_POST['sp_id'];
  $payment_type = $_POST['payment_type'];
  $prcnt = $_POST['prcnt'];
  $paid_amt = $_POST['paid_amt'];
  $payment_mode = $_POST['payment_mode'];
  $payment_time = $_POST['payment_time'];
  $created_on = date('Y-m-d H:i:s');
  $random = rand(100000,999999);

  $query = "INSERT INTO `pur_payment_req` (`po_no`, `prj_id`, `sp_id`, `payment_type`, `prcnt`,`paid_amt`, `payment_mode`, `payment_time`, `unique_id`, `created_on`, `status`) VALUES ('$po_no', '$prj_id', '$sp_id', '$payment_type', '$prcnt','$paid_amt', '$payment_mode', '$payment_time', '$random' ,'$created_on', '1')";

  $sql = mysqli_query($con , $query);

  if ($sql) {

    $new_query = "INSERT INTO `pur_payment_approval` (`unique_id`, `po_no`, `one_level`, `two_level`, `third_level`, `created_on`, `status`) VALUES ('$random' , '$po_no', '0', '0', '0', '$created_on', '1')";

    $new_sql = mysqli_query($con, $new_query);
  }

  if($sql) {
    $msg="Payment Requisition Generated Successfully.";
    //header( "refresh:3;url=view_orders.php" );
  } 
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Payment Requisition: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <style>
          .glyphicon{
            line-height: 0 !important;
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
                  <h5 class="page-header" style="color: brown;font-weight: bold;text-align: center;">PAYMENT REQUISITION</h5>
                </div>
              </div>
        <?php	
        $id=$_GET['id'];
        $sql_fetch = mysqli_query($con,"SELECT x.*,y.*, x.id as mat_id FROM `prj_order` x , `prj_project` y WHERE x.id = $id AND x.project_name = y.id AND x.status='1' ");
        $fetch = mysqli_fetch_object($sql_fetch);
        ?>			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
		</span>	 	
				
				<?php 
          if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br><br>"; }
          if(isset($message)) { echo "<b style=color:green;>".$message."</b>";echo "<br>"; }
        ?>
				<form name="form" method="POST" class="forms-sample">
        <fieldset>
          <?php 
              $reqid = $_GET['id'];
              $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname` FROM `prj_po_order` x, `prj_project` y, `prj_subproject` z WHERE x.`id` = $reqid AND x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` ");

              $i = 1;

                    while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>

                    <legend><h5><b>Requisition Details info:-</b></h5></legend>

                    <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">
                      <!-- <thead> -->

                      <tr>
                        <th colspan="2">Project Name</th>
                        <td style="width: 300px;"><?php echo $fetchs->pname; ?>
                          <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $fetchs->prj_id; ?>">
                        </td>

                        <th colspan="2">Sub-Project Name</th>
                        <td><?php echo $fetchs->spname; ?>
                          <input type="hidden" name="sp_id" id="sp_id" value="<?php echo $fetchs->sp_id; ?>">
                        </td>
                      </tr>

                      <?php 
                        $req_id = $_GET['id'];
                        $sql_fetchs = mysqli_query($con,"SELECT x.`rfq_no`,date(y.`created_on`) as rfq_date,z.`type_of_work`,y.sub_work_id FROM `prj_po_order` x, `prj_rfq` y, `prj_manpower_tow` z WHERE x.`id` = $req_id AND x.`rfq_no` = y.`rfq_no` AND y.`sub_work_id` = z.`id` ");
                        $ftch = mysqli_fetch_object($sql_fetchs);
                      ?>

                      <tr>
                        <th colspan="2">RFQ No</th>
                        <td style="width: 300px;">
                          <?php 
                            if (isset($ftch->rfq_no)) {
                              echo $ftch->rfq_no;
                            }else{
                              echo "";
                            }
                          ?>
                          <input type="hidden" name="rfq_no" id="rfq_no" value="<?php if (isset($ftch->rfq_no)) { echo $ftch->rfq_no;}else{echo 0;} ?>">
                        </td>

                        <th colspan="2">RFQ Date</th>
                        <td>
                          <?php 
                            if (isset($ftch->rfq_date)) {
                              echo $ftch->rfq_date;
                            }else{
                              echo "";
                            }
                          ?>
                          <input type="hidden" name="rfq_date" id="rfq_date" value="<?php if (isset($ftch->rfq_date)) { echo $ftch->rfq_date; }?>">
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">PO No</th>
                        <td style="width: 300px;"><?php echo $fetchs->po_no; ?>
                          <input type="hidden" name="po_no" id="po_no" value="<?php echo $fetchs->po_no; ?>">
                        </td>

                        <th colspan="2">BMS Name</th>
                        <td>
                          <?php 
                            if(isset($ftch->type_of_work)){
                              echo $ftch->type_of_work; 
                            }
                          ?>
                          <input type="hidden" name="sub_work_id" id="sub_work_id" value="<?php if(isset($ftch->sub_work_id)){ echo $ftch->sub_work_id;}else{echo 0;} ?>">
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Supplier Name</th>
                        <td colspan="8" style="width: 300px;"><?php echo $fetchs->supl_name; ?>
                          <input type="hidden" name="supl_name" id="supl_name" value="<?php echo $fetchs->supl_name; ?>">
                        </td>
                      </tr>

                      <tr>
                        
                        <td colspan="6">
                          
                        </td>
                        
                      </tr>

                      <tr>
                        <th>Sl. No</th>
                        <th>Materials</th>
                        <th>Qty</th>
                        <th>Rate</th>
                        <th>GST %</th>
                        <th>Amount</th>
                      </tr>

                      <?php 
                        $rid = $_GET['id'];
                        $sql_fetchm = mysqli_query($con,"SELECT x.*,y.*, z.material_name as mname FROM `prj_po_order` x, `prj_quotation_material` y, `prj_material` z WHERE x.id= $rid AND x.unique_id = y.unique_id AND y.matid = z.id AND y.status='1'");
                          $j = 1;
                        while($show = mysqli_fetch_object($sql_fetchm)){
                      ?>

                      <tr>
                        <td><?php echo $j; ?></td>
                        <td><?php echo $show->mname; ?></td>
                        <td><?php echo $show->qty; ?></td>
                        <td><?php echo $show->rate; ?></td>
                        <td><?php echo $show->gst_rate." %"; ?></td>
                        <td><?php echo $show->amount; ?></td>
                      </tr>

                      <?php $j++; } ?>

                      <tr>
                        <th colspan="4">Total Amount</th>
                        <td colspan="1"></td>
                        <td colspan="1" style="width: 300px;">
                          <?php echo $fetchs->total_sum_all; ?>
                          <input type="hidden" name="total_amount" id="total_amount" value="<?php echo $fetchs->total_sum_all; ?>">
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">
                          <select name="payment_type" id="payment_type" class="form-control">
                            <option value="">Select Payment Type</option>
                            <option value="advance">Advance</option>
                            <option value="final">Final</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="credit">Credit</option>
                          </select>
                        </th>
                        <td colspan="1">
                          <div class="col-md-6">
                            <input type="text" name="prcnt" id="prcnt" class="form-control" placeholder="Enter Percent">
                          </div>
                          <div class="col-md-6">
                            <input type="text" name="paid_amt" id="paid_amt" class="form-control" readonly>
                          </div>
                        </td>

                        <script>
                          $(document).ready(function(){
                            $("#prcnt").keyup(function(){
                              var ttl_amt = $("#total_amount").val();
                              var percent = $("#prcnt").val(); 
                              var amnt = (ttl_amt*percent)/100;
                              $("#paid_amt").val(amnt);
                            });
                          });
                        </script>

                        <th colspan="2">
                          <select name="payment_mode" id="payment_mode" class="form-control">
                            <option value="">Select Payment Mode</option>
                            <option value="cheque">Cheque</option>
                            <option value="lc">LC</option>
                          </select>
                        </th>
                        <td>
                          <select name="payment_time" id="payment_time" class="form-control">
                            <option value="">Select Days</option>
                            <option value="15">15 Days</option>
                            <option value="20">20 Days</option>
                            <option value="25">25 Days</option>
                            <option value="30">30 Days</option>
                            <option value="45">45 Days</option>
                            <option value="60">60 Days</option>
                            <option value="90">90 Days</option>
                          </select>
                        </td>
                      </tr>

                    </table>
                    <?php
                      $i++; 
                    } ?>
        </fieldset>

        <div class="col-lg-12">
          <div class="form-group">
            <input type="submit" name="paysbmt" id="paysbmt" value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
          </div>
        </div>
        
        </form>

        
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
