<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['rfqsbmt'])) // Add query
{
  $cs_approved_by = $_GET['cs_id'];
  $maker_id = $_SESSION['ERP_SESS_ID'];
  $quotn_id = $_POST['quotn_id'];
  $prj_id = $_POST['prj_id'];
  $rfq_no = $_POST['rfq_no'];
  $rfq_date = $_POST['rfq_date'];
  $bms_id = $_POST['bms_id'];
  $supl_name = $_POST['supl_name'];
  $pay_terms = $_POST['pay_terms'];
  $advnc_amt = $_POST['advnc_amt'];
  $blnc_amt = $_POST['blnc_amt'];
  $dsptch_dt = $_POST['dsptch_dt'];
  $days_delivery = $_POST['days_delivery'];
  $credit_days = $_POST['credit_days'];
  $warranty = $_POST['warranty'];
  $rate_apprvl = $_POST['rate_apprvl'];
  $trnsprt = $_POST['trnsprt'];
  $bg_amnt = $_POST['bg_amnt'];
  $othr_cndtn = $_POST['othr_cndtn'];
  $stg1_approve = '0';
  $stg1_approved_by = '0';
  $final_approve = '0';
  $final_approved_by = '0';
  $created_on = date('Y-m-d H:i:s');
  $random = rand(100000,999999);

  $query = "INSERT INTO `pur_po_terms` (`cs_approved_by`, `maker_id`, `quotn_id`, `prj_id`, `rfq_no`, `rfq_date`, `bms_id`, `supl_name`, `pay_terms`, `advnc_amt`, `blnc_amt`, `dsptch_dt`, `days_delivery`, `credit_days`, `warranty`, `rate_apprvl`, `trnsprt`, `bg_amnt`, `othr_cndtn`, `stg1_approve`, `stg1_approved_by`, `final_approve`, `final_approved_by`, `unique_id`, `created_on`, `status`) VALUES ('$cs_approved_by', '$maker_id', '$quotn_id', '$prj_id', '$rfq_no', '$rfq_date', '$bms_id', '$supl_name', '$pay_terms', '$advnc_amt', '$blnc_amt', '$dsptch_dt', '$days_delivery', '$credit_days', '$warranty', '$rate_apprvl', '$trnsprt', '$bg_amnt', '$othr_cndtn', '$stg1_approve', '$stg1_approved_by', '$final_approve', '$final_approved_by', '$random' ,'$created_on', '1')";

  $sql = mysqli_query($con , $query);


  if($sql) {
    $msg="PO Terms Submitted Successfully.";
  } 
}
?>

<?php
if(isset($_POST['uprfqsbmt'])) // Add query
{

  $po_ide = $_GET['po_id'];
  $cs_approved_by = $_POST['cs_id'];
  $maker_id = $_SESSION['ERP_SESS_ID'];
  $quotn_id = $_POST['quotn_id'];
  $prj_id = $_POST['prj_id'];
  $rfq_no = $_POST['rfq_no'];
  $rfq_date = $_POST['rfq_date'];
  $bms_id = $_POST['bms_id'];
  $supl_name = $_POST['supl_name'];
  $pay_terms = $_POST['pay_terms'];
  $advnc_amt = $_POST['advnc_amt'];
  $blnc_amt = $_POST['blnc_amt'];
  $dsptch_dt = $_POST['dsptch_dt'];
  $days_delivery = $_POST['days_delivery'];
  $credit_days = $_POST['credit_days'];
  $warranty = $_POST['warranty'];
  $rate_apprvl = $_POST['rate_apprvl'];
  $trnsprt = $_POST['trnsprt'];
  $bg_amnt = $_POST['bg_amnt'];
  $othr_cndtn = $_POST['othr_cndtn'];
  $created_on = date('Y-m-d H:i:s');
  $unique_id = $_POST['unique_id'];

  $query = "UPDATE `pur_po_terms` SET `cs_approved_by`='$cs_approved_by', `maker_id`='$maker_id', `quotn_id`='$quotn_id', `prj_id`='$prj_id', `rfq_no`='$rfq_no', `rfq_date`='$rfq_date', `bms_id`='$bms_id', `supl_name`='$supl_name', `pay_terms`='$pay_terms', `advnc_amt`='$advnc_amt', `blnc_amt`='$blnc_amt', `dsptch_dt`='$dsptch_dt', `days_delivery`='$days_delivery', `credit_days`='$credit_days', `warranty`='$warranty', `rate_apprvl`='$rate_apprvl', `trnsprt`='$trnsprt', `bg_amnt`='$bg_amnt', `othr_cndtn`='$othr_cndtn', `created_on`='$created_on', `unique_id`='$unique_id' WHERE `id`=$po_ide ";

  $sql = mysqli_query($con , $query);


  if($sql) {
    $msg="PO Terms Updated Successfully.";
  } 
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>PO Terms and Conditions: Suryam Group</title>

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
                        <h5 class="page-header" style="color: brown;font-weight: bold;text-align: center;">PO TERMS AND CONDITIONS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        		   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
		</span><br><br>
				
				<?php 
          if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br><br>"; }
          if(isset($message)) { echo "<b style=color:green;>".$message."</b>";echo "<br>"; }
        ?>
				<form name="form" method="POST" class="forms-sample">
        <fieldset>
          <?php 
              if(isset($_GET['id'])){
                $reqid = $_GET['id'];
                $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`pname`,z.`created_on`,y.`id` as prj_id,a.`type_of_work`,z.`sub_work_id` FROM `prj_quotation` x, `prj_project` y, `prj_rfq` z, `prj_manpower_tow` a WHERE x.`id` = $reqid AND x.`prj_id` = y.`id` AND x.`rfq_no` = z.`rfq_no` AND z.`sub_work_id` = a.`id` ");
              }else{
                $reqid = $_GET['po_id'];
                $sql_fetchs = mysqli_query($con,"SELECT b.*,y.`pname`,z.`created_on`,y.`id` as prj_id,a.`type_of_work`,z.`sub_work_id`,  b.`unique_id` as unq FROM `pur_po_terms` b, `prj_quotation` x, `prj_project` y, `prj_rfq` z, `prj_manpower_tow` a WHERE b.`id` = $reqid AND b.`quotn_id` = x.`id` AND x.`prj_id` = y.`id` AND x.`rfq_no` = z.`rfq_no` AND z.`sub_work_id` = a.`id` ");
              }

              $i = 1;

                    while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>

                    <legend><h5><b>PO Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">
                        <tr style="margin-top: 30px;">
                          <th>Project Name</th>
                          <td colspan="6"><?php echo $fetchs->pname; ?>
                            <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $fetchs->prj_id; ?>">
                            <input type="hidden" name="quotn_id" id="quotn_id" value="<?php if(isset($_GET['po_id'])){ echo $fetchs->quotn_id;}else{echo $fetchs->id;} ?>">
                            <?php if(isset($_GET['po_id'])){ ?>
                              <input type="hidden" name="cs_id" id="cs_id" value="<?php echo $fetchs->cs_approved_by; ?>">
                              <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $fetchs->unq; ?>">
                            <?php } ?>
                          </td>
                        </tr>

                      <tr>
                        <th>RFQ No</th>
                        <td colspan="1"><?php echo $fetchs->rfq_no; ?>
                          <input type="hidden" name="rfq_no" id="rfq_no" value="<?php echo $fetchs->rfq_no; ?>">
                        </td>
                        <th>RFQ Date</th>
                        <td colspan="5"><?php echo $fetchs->created_on; ?>
                          <input type="hidden" name="rfq_date" id="rfq_date" value="<?php echo $fetchs->created_on; ?>">
                        </td>
                      </tr>

                      <!-- <tr>
                        <th>Cost Centre</th>
                        <td colspan="1">
                          <input type="hidden" name="cst_cntr" id="cst_cntr" value="">
                        </td>
                        <th>Group</th>
                        <td colspan="5">
                          <input type="hidden" name="group" id="group" value="">
                        </td>
                      </tr> -->

                      <tr style="margin-top: 30px;">
                        <th>Billing Milestone</th>
                        <td colspan="6"><?php echo $fetchs->type_of_work; ?>
                          <input type="hidden" name="bms_id" id="bms_id" value="<?php echo $fetchs->sub_work_id; ?>">
                        </td>
                      </tr>

                      <tr style="margin-top: 30px;">
                        <th>Supplier Name</th>
                        <td colspan="6"><?php echo $fetchs->supl_name; ?>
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
                        <th>Quantity</th>
                        <th>Rate</th>
                        <th>GST</th>
                        <th>Total</th>
                      </tr>

                      <?php 
                        if(isset($_GET['id'])){
                          $rid = $_GET['id'];
                          $sql_fetchm = mysqli_query($con,"SELECT y.*,z.`material_name`,z.`id` as matide FROM `prj_quotation` x, `prj_quotation_material` y, `prj_material` z WHERE x.`id` = $rid AND x.`unique_id` = y.`unique_id` AND y.`matid` = z.`id` ");
                        }else{
                          $rid = $_GET['po_id'];
                          $sql_fetchm = mysqli_query($con,"SELECT y.*,z.`material_name`,z.`id` as matide FROM `pur_po_terms` b, `prj_quotation` x, `prj_quotation_material` y, `prj_material` z WHERE b.`id` = $rid AND b.quotn_id = x.id AND x.`unique_id` = y.`unique_id` AND y.`matid` = z.`id` ");
                        }

                          $j = 1;
                          
                        while($show = mysqli_fetch_object($sql_fetchm)){
                      ?>

                      <tr>
                        <td><?php echo $j; ?></td>
                        <td>
                          <input type="hidden" class="form-control" id="material_id" name="material_id[]" value="<?php echo $show->matide; ?>"> 
                            
                          <?php echo $show->material_name; ?></td>

                        <td><?php echo $show->qty." Nos"; ?><input type="hidden" name="qty[]" id="qty" value="<?php echo $show->qty; ?>"></td>
                        <td><input type="hidden" name="rate[]" id="rate" value="<?php echo $show->rate; ?>"><?php echo $show->rate; ?></td>
                        <td><?php echo $show->gst_rate." %"; ?><input type="hidden" name="gst_rate[]" id="gst_rate" value="<?php echo $show->gst_rate; ?>"></td>
                        <td>
                          <?php echo $show->total_amount; ?><input type="hidden" name="total_amount[]" id="total_amount" value="<?php echo $show->total_amount; ?>">
                        </td>
                      </tr>

                      <?php $j++; } ?>

                      <tr>
                        <td colspan="5"><b>Total</b></td>
                        <td>
                          <?php
                            $sm = mysqli_query($con,"SELECT SUM(y.total_amount) as matsum FROM `prj_quotation` x, `prj_quotation_material` y WHERE x.`id` = 12 AND x.`unique_id` = y.`unique_id`");
                            $ftchsm = mysqli_fetch_object($sm);
                            echo $ftchsm->matsum; 
                          ?>
                        </td>
                      </tr>

                    </table>
                    <?php
                      $i++; 
                    } ?>
        </fieldset>

        <?php
          if(isset($_GET['po_id'])){
            $term_id = $_GET['po_id'];
            $termq = mysqli_query($con,"SELECT * FROM `pur_po_terms` WHERE `id` = $term_id");
            $ftch_term = mysqli_fetch_object($termq);
          }
        ?>
        
        <fieldset>
          <div class="col-lg-12">
            <div class="col-lg-4">
              <div class="form-group">
                <label for="pay_terms">Pay Terms</label>
                <textarea name="pay_terms" id="pay_terms" class="form-control" placeholder="Enter Pay Terms"><?php if(isset($term_id)){echo $ftch_term->pay_terms;} ?></textarea>
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="advnc_amt">Advance Amount</label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="number" name="advnc_amt" id="advnc_amt" class="form-control" placeholder="Enter Advance Amount" value="<?php if(isset($term_id)){echo $ftch_term->advnc_amt;} ?>">
                </div>
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="blnc_amt">Balance Amount</label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="number" name="blnc_amt" id="blnc_amt" class="form-control" placeholder="Enter Balance Amount" value="<?php if(isset($term_id)){echo $ftch_term->blnc_amt;} ?>">
                </div>
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="dsptch_dt">Dispatch Date</label>
                <div class='input-group date' id='datetimepicker1'>
                  <input type="text" class="form-control" name="dsptch_dt" id="dsptch_dt" required placeholder="Enter Dispatch Date" value="<?php if(isset($term_id)){echo $ftch_term->dsptch_dt;} ?>">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>
              </div>
            </div>

            <div class="col-lg-2">
              <label for="days_delivery">Days of Delivery</label>
              <div class="input-group">
                <input type="text" name="days_delivery" id="days_delivery" class="form-control" placeholder="Enter Days of Delivery" value="<?php if(isset($term_id)){echo $ftch_term->days_delivery;} ?>">
                <span class="input-group-addon"><b>Days</b></span>
              </div>
            </div>
          </div>

          <div class="col-lg-12">
            <div class="col-lg-2">
              <label for="credit_days">Credit Days</label>
              <div class="input-group">
                <input type="text" name="credit_days" id="credit_days" class="form-control" placeholder="Enter Credit Days" value="<?php if(isset($term_id)){echo $ftch_term->credit_days;} ?>">
                <span class="input-group-addon"><b>Days</b></span>
              </div>
            </div>

            <div class="col-lg-2">
              <label for="warranty">Warranty</label>
              <div class="input-group">
                <input type="text" name="warranty" id="warranty" class="form-control" placeholder="Enter warranty period" value="<?php if(isset($term_id)){echo $ftch_term->warranty;} ?>">
                <span class="input-group-addon"><b>Yrs</b></span>
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="rate_apprvl">Rate Approval</label>
                <input type="text" name="rate_apprvl" id="rate_apprvl" class="form-control" placeholder="Enter Rate Approval" value="<?php if(isset($term_id)){echo $ftch_term->rate_apprvl;} ?>">
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="trnsprt">Transportation</label>
                <input type="text" name="trnsprt" id="trnsprt" class="form-control" placeholder="Enter Transportation" value="<?php if(isset($term_id)){echo $ftch_term->trnsprt;} ?>">
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="bg_amnt">LG/BG Amount</label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="number" name="bg_amnt" id="bg_amnt" class="form-control" placeholder="Enter LG/BG Amount" value="<?php if(isset($term_id)){echo $ftch_term->bg_amnt;} ?>">
                </div>
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="othr_cndtn">Other Conditions</label>
                <textarea name="othr_cndtn" id="othr_cndtn" class="form-control" placeholder="Enter Other Conditions"><?php if(isset($term_id)){echo $ftch_term->othr_cndtn;} ?></textarea>
              </div>
            </div>
          </div>
        </fieldset><br>

        <div class="col-lg-12">
          <div class="form-group">

            <input type="submit" name="<?php if(isset($_GET['po_id'])){echo "uprfqsbmt";} else{echo "rfqsbmt";}?>" id="rfqsbmt" value="<?php if(isset($_GET['po_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
