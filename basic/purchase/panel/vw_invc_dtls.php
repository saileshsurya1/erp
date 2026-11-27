<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Invoice Details: Suryam Group</title>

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
                        <h5 class="page-header" style="color: brown;">INVOICE DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php 
          $id=$_GET['id'];
          $sql_fetch = mysqli_query($con,"SELECT x.*,DATE(x.`invc_date`) as indt, y.`organisation` FROM `pur_invoice` x, `prj_organisation` y WHERE x.`id` = '$id'AND x.`organisation` = y.`id` ");
          $fetch = mysqli_fetch_object($sql_fetch);
        ?>         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
    <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
    </span>   
        <fieldset>
                    <legend>
                      <h5>
                        <b>Invoice Details:-</b>
                      </h5>
                    </legend> 
                
                              <div class="col-lg-12">
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="ref_no">Ref No: </label>
                                           <?php echo $fetch->ref_no; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="invc_type">Invoice Type: </label>
                                        <?php 
                                          $intp = $fetch->invc_type; 
                                          if($intp == 'tax_invoice'){
                                            echo "Tax Invoice";
                                          }
                                          if($intp == 'debit_note'){
                                            echo "Debit Note";
                                          }
                                          if($intp == 'credit_note'){
                                            echo "Credit Note";
                                          }
                                        ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="invc_no">Invoice No: </label>
                                        <?php echo $fetch->invc_no; ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="invc_date">Invoice Date: </label>
                                        <?php echo $fetch->indt; ?>
                                  </div>
                                </div>            
                              </div>

                              <div class="col-lg-12">
                                <div class="col-lg-4">              
                                  <div class="form-group">
                                    <label for="suplr_name">Supplier Name: </label>
                                      <?php echo $fetch->suplr_name; ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">              
                                  <div class="form-group">
                                    <label for="organisation">Organisation: </label>
                                      <?php echo $fetch->organisation; ?>
                                  </div>
                                </div>            
                              </div>
        </fieldset><br>
        
        <fieldset>
                    <legend><h5><b>Material Details:-</b></h5></legend>
                    <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                          <th>Sl. No</th>
                          <th>Material Name</th>
                          <th>UOM</th>
                          <th>Qty</th>
                          <th>Amount</th>
                          <th>GST</th>
                          <th>Total</th>
                          <th>Inventory Details</th>
                        </tr>
                      </thead>

                      <?php 
                        
                        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `pur_invoice_mat` x, `prj_material` y WHERE x.`unique_id` =$fetch->unique_id AND x.`matid` = y.`id` AND x.`status`='1' ");

                        $i = 1;

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchs->material_name; ?></td>
                                <td><?php echo $fetchs->uom; ?></td>
                                <td><?php echo $fetchs->qty." Nos"; ?></td>
                                <td><?php echo "Rs. " .$fetchs->amount; ?></td>
                                <td><?php echo $fetchs->gst." %"; ?></td>
                                <td><?php echo $fetchs->total; ?></td>
                                <td>
                                  <div class="accordion">
                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapse1-<?php echo $fetchs->matching_id;?>" style="text-decoration: none;">Click Here</a>
                                  </div>
                                </td>
                              </tr>
                            </tbody>

                            <tr>
                              <td colspan='8'>
                                <div id="collapse1-<?php echo $fetchs->matching_id;?>" class="panel-collapse collapse table-responsive"><br>
                                    <table class="table table-dark table-striped table-hover">
                                      <thead>
                                        <tr class="success">
                                          <th>Sl. No</th>
                                          <th>PO No</th>
                                          <th>Qty</th>
                                          <th>Cost Centre</th>
                                          <th>Rate</th>
                                          <th>GST</th>
                                          <th>Total</th>
                                        </tr>
                                      </thead>

                                      <?php 
                        
                                        $sql_fetchpo = mysqli_query($con,"SELECT x.*,y.`pname` FROM `pur_inventory_po` x, `prj_project` y WHERE x.`matching_id` =$fetchs->matching_id AND x.`cst_cntr` = y.`id` AND x.`status`='1' ");

                                        $j = 1;
                                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                                        while ($fetchpo = mysqli_fetch_object($sql_fetchpo)) { 
                                      ?>

                                      <tbody>
                                        <td><?php echo $j; ?></td>
                                        <td><?php echo $fetchpo->po_no; ?></td>
                                        <td><?php echo $fetchpo->qty." Nos"; ?></td>
                                        <td><?php echo $fetchpo->pname; ?></td>
                                        <td><?php echo "Rs. ".$fetchpo->rate; ?></td>
                                        <td><?php echo $fetchpo->gst." %"; ?></td>
                                        <td><?php echo "Rs. ".$fetchpo->total; ?></td>
                                      </tbody>
                                      <?php $j++; } ?>
                                    </table>
                                </div>
                              </td>
                            </tr>

                        <?php
                          $i++; 
                          } ?>

                          <tr>
                            <td><b>Transportation</b></td>
                            <td colspan="3"></td>
                            <td><?php echo "Rs.".$fetch->trns_amount; ?></td>
                            <td><?php echo $fetch->trns_gst." %"; ?></td>
                            <td colspan="2"><?php echo "Rs.".$fetch->trns_total; ?></td>
                          </tr>

                          <tr>
                            <td><b>Inspection</b></td>
                            <td colspan="3"></td>
                            <td><?php echo "Rs.".$fetch->insp_amount; ?></td>
                            <td><?php echo $fetch->insp_gst." %"; ?></td>
                            <td colspan="2"><?php echo "Rs.".$fetch->insp_total; ?></td>
                          </tr>

                          <tr>
                            <td><b>Others</b></td>
                            <td colspan="3"></td>
                            <td><?php echo "Rs.".$fetch->othr_amount; ?></td>
                            <td><?php echo $fetch->othr_gst." %"; ?></td>
                            <td colspan="2"><?php echo "Rs.".$fetch->othr_total; ?></td>
                          </tr>

                          <tr>
                            <td><b>Total</b></td>
                            <td colspan="5"></td>
                            <td colspan="2"><?php echo "Rs.".$fetch->mix_total; ?></td>
                          </tr>
                    </table>
                    </div>
        </fieldset><br>

        <fieldset>
                    <legend>
                      <h5>
                        <b>Other Details:-</b>
                      </h5>
                    </legend> 
                
                              <div class="col-lg-12">
                                              
                                    <div class="form-group">
                                        <label for="descp">Description: </label>
                                           <?php echo $fetch->descp; ?>
                                    </div>
                                
                              </div>
        </fieldset><br>

              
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
