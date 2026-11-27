<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Material Return to Supplier Details: Suryam Group</title>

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
                        <h5 class="page-header" style="color: brown;">MATERIAL RETURN TO SUPPLIER DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
             
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
    </span>  

    <?php
        $ftc_id = $_GET['id'];
        $rtrn_qry = mysqli_query($con,"SELECT x.*,y.`supplier_name`, DATE(x.`created_on`) as cdt, z.`transport_name`, a.`inventory_name` FROM `prj_mtrl_rtrn_splr` x, `prj_supplier` y, `prj_transport` z, `prj_inventory` a WHERE x.`id` = '$ftc_id' AND x.`suplr_id` = y.`id` AND x.`trns_id` = z.`id` AND x.`gdwn_id` = a.`id` ");
        $ftch_qry = mysqli_fetch_object($rtrn_qry); 
    ?>

    <fieldset>
        <legend><h5><b>Material Return Order:-</b></h5></legend>
        <div class="col-lg-12">
            <div class="col-lg-2">
                <div class="form-group">
                    <label>Date: </label>
                       <?php echo $ftch_qry->cdt; ?>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="form-group">
                    <label>SMRN No: </label>
                       <?php echo $ftch_qry->smrn_no; ?>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="form-group">
                    <label>Supplier: </label>
                       <?php echo $ftch_qry->supplier_name; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="col-lg-2">
                <div class="form-group">
                    <label>No of Bags: </label>
                       <?php echo $ftch_qry->no_bags; ?>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Transporter: </label>
                       <?php echo $ftch_qry->transport_name; ?>
                </div>
            </div>

            <div class="col-lg-2">
                <div class="form-group">
                    <label>Mode: </label>
                       <?php echo $ftch_qry->mode; ?>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="form-group">
                    <label>From Godown: </label>
                       <?php echo $ftch_qry->inventory_name; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Vehicle: </label>
                       <?php echo $ftch_qry->vhcl; ?>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Consignment No: </label>
                       <?php echo $ftch_qry->cnsgn_no; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Dispatch From: </label>
                       <?php echo $ftch_qry->dsptch_frm; ?>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Dispatch Date: </label>
                       <?php echo $ftch_qry->req_date; ?>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Contact No: </label>
                       <?php echo $ftch_qry->dsptch_frm_cntct; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Dispatch To: </label>
                       <?php echo $ftch_qry->dsptch_to; ?>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Expected Arrival: </label>
                       <?php echo $ftch_qry->arrvl_date; ?>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Contact No: </label>
                       <?php echo $ftch_qry->dsptch_to_cntct; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Freight Amount: </label>
                       <?php echo "Rs." .$ftch_qry->frght_amnt; ?>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Freight Type: </label>
                       <?php echo $ftch_qry->frght_type; ?>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Advance Amount: </label>
                       <?php echo "Rs." .$ftch_qry->advnc_amnt; ?>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Final Amount: </label>
                       <?php echo "Rs." .$ftch_qry->final_amnt; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Arrival Date: </label>
                       <?php echo "Rs." .$ftch_qry->arrvl_last_date; ?>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Status: </label>
                       <?php echo $ftch_qry->trns_status; ?>
                </div>
            </div>
        </div>
    </fieldset> 
          
        <fieldset style="margin-top: 20px;">
                    <legend><h5><b>Material Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                            <th>Sl. No</th>
                            <th>Invoice No</th>
                            <th>Materials</th>
                            <th>UOM</th>
                            <th>Invoice Qty</th>
                            <th>Return Qty</th>
                        </tr>
                      </thead>

                      <?php 
                        $sql_fetchs = mysqli_query($con,"SELECT y.*, z.`material_name` FROM `prj_suplr_rtrn_dtls` y, `prj_material` z WHERE y.`unique_id` = '$ftch_qry->unique_id' AND y.`material_name` = z.`id` ");

                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchs->invc_no; ?></td>
                                <td><?php echo $fetchs->material_name; ?></td>
                                <td><?php echo $fetchs->uom; ?></td>
                                <td><?php echo $fetchs->invc_qty; ?></td>
                                <td><?php echo $fetchs->rtrn_qty; ?></td>
                              </tr>
                            </tbody>

                        <?php
                          $i++; 
                          } ?>

                    </table>
        </fieldset><br><br>

              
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
