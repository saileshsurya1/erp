<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Order Details: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
         <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Bill Of Material Details</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php 
        $id=$_GET['id'];
        $sql_fetch = mysqli_query($con,"SELECT * FROM `prj_order` WHERE id = '$id'");
        $fetch = mysqli_fetch_object($sql_fetch);
        ?>         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
    <span style="float:right;">
    <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
    </span>   
        
        <span>
          <h5>
            Project Name - 
            <b><?php
              $sels = mysqli_query($con,"SELECT x.*, y.project_id FROM `prj_order` x, `prj_bill_material` y WHERE y.project_id = x.id ");
              $fetchs = mysqli_fetch_array($sels);
              echo $fetchs['project_name'];
            ?> </b>
          </h5>
        </span><br>

        <fieldset>
            <legend><h5><b>Material Details info:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr>
                          <th>Sl. No</th>
                          <th>Material Name</th>
                          <th>Specs</th>
                          <th>UOM</th>
                          <th>Quantity</th>
                          <th>Basic Amount</th>
                          <th>Total Basic</th>
                          <th>GST %</th>
                          <th>GST Value</th>
                          <th>Total Amount</th>
                        </tr>
                      </thead>

                      <?php   
                        
                        $id = $_GET['id'];
                        $project = mysqli_query($con,"SELECT project_id FROM `prj_bill_material` ");
                        $pro = mysqli_fetch_array($project);
                        $newpro = $pro['project_id'];
                        $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_material_info` WHERE `project_id`= $newpro");
                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchs->material_name; ?></td>
                                <td><?php echo $fetchs->spec; ?></td>
                                <td><?php echo $fetchs->uom; ?></td>
                                <td><?php echo $fetchs->qty; ?></td>
                                <td><?php echo $fetchs->per_pc; ?></td>
                                <td><?php echo $fetchs->total_pc; ?></td>
                                <td><?php echo $fetchs->gst_percent; ?> %</td>
                                <td><?php echo $fetchs->gst_value; ?></td>
                                <td><?php echo $fetchs->total_amount; ?></td>
                              </tr>
                            </tbody>
                        <?php
                          $i++; 
                          } ?>

                              <tr>
                                <td colspan="6"><b>Total Material Cost</b></td>
                                <td colspan="1">
                                  <?php
                                    $results= mysqli_query($con,"SELECT SUM(total_pc) AS totalbasic FROM prj_material_info WHERE `project_id`=$newpro");
                                    $rowbase = mysqli_fetch_assoc($results); 
                                    $sums = $rowbase['totalbasic'];
                                  ?>
                                    <h5><b></b>Rs. <?php echo $sums ?></h5>
                                </td>
                                <td colspan="2"></td>
                                <td colspan="1">
                                  <?php
                                    $resultmat= mysqli_query($con,"SELECT SUM(total_amount) AS total FROM prj_material_info WHERE `project_id`=$newpro");
                                    $rowto = mysqli_fetch_assoc($resultmat); 
                                    $sumtotal = $rowto['total'];
                                  ?>
                                    <h5><b></b>Rs. <?php echo $sumtotal ?></h5>
                                </td>
                              </tr>
                    
                    </table>
        </fieldset><br>

        <fieldset>
                    <legend><h5><b>Labour Work Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr>
                          <th>Sl. No</th>
                          <th>Work</th>
                          <th>UOM</th>
                          <th>Quantity</th>
                          <th>Rate</th>
                          <th>Total</th>
                        </tr>
                      </thead>

                      <?php   
                        
                        $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_vendor_info` WHERE `project_id`= $newpro");
                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchs->work; ?></td>
                                <td><?php echo $fetchs->vendor_uom; ?></td>
                                <td><?php echo $fetchs->vendor_qty; ?></td>
                                <td><?php echo $fetchs->vendor_rate; ?></td>
                                <td><?php echo $fetchs->vendor_total; ?></td>
                              </tr>
                            </tbody>
                        <?php
                          $i++; 
                          } ?>

                          <tr>
                            <td colspan="5"><b>Total</b></td>
                            <td>
                              <?php
                                $result= mysqli_query($con,"SELECT SUM(vendor_total) AS totalsum FROM prj_vendor_info WHERE `project_id`=$newpro");
                                $row = mysqli_fetch_assoc($result); 
                                $sum = $row['totalsum'];
                              ?>
                                <h5><b></b>Rs. <?php echo $sum ?></h5>
                            </td>
                          </tr>
                          <tr>
                            <?php
                                $result= mysqli_query($con,"SELECT * FROM prj_bill_material WHERE `project_id`=$newpro");
                                $row = mysqli_fetch_object($result); 
                              ?>
                            <td colspan="4"><b>Profit</b></td>
                            <td><?php echo $row->profit; ?> %</td>
                            <td>
                              <h5><?php $pro = $row->profit; $cal = ($pro/100)*$sum; echo "Rs. ".$cal ?></h5>
                            </td>
                          </tr>
                          <tr>
                            <td colspan="5"><b>Total Labour</b></td>
                            <td>
                              <h5><?php $add = $sum+$cal; echo "Rs. ".$add ?></h5>
                            </td>
                          </tr> 
                    </table>
                    <fieldset>
                      <table class="table table-bordered">
                        <tr>
                          <td><b>Total Material Cost + Labour Cost</b></td>
                          <td>Rs. <?php $totalnew = $sumtotal+$add; echo $totalnew ?></td>
                        </tr>
                      </table>
                    </fieldset>
        </fieldset><br>

        <fieldset>
                    <legend><h5><b>Other Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr>
                          <th>Name</th>
                          <th>Percent</th>
                          <th>Amount</th>
                        </tr>
                      </thead>

                      <?php   
                        
                        $sqli_fetchs = mysqli_query($con,"SELECT * FROM `prj_bill_material` WHERE `project_id`= $newpro");
                          $fetchss = mysqli_fetch_object($sqli_fetchs)
                      ?>
                            <tbody>
                              <tr>
                                <td>Site Misc Transport Cost</td>
                                <td><?php echo $fetchss->site_transport_percent; ?></td>
                                <td><?php $siteamount = $fetchss->site_transport_amount;  echo $siteamount  ?></td>
                              </tr>
                              <tr>
                                <td>Dept. Comission</td>
                                <td><?php echo $fetchss->dept_comision_percent; ?></td>
                                <td><?php $deptamount = $fetchss->dept_comision_amount; echo $deptamount  ?></td>
                              </tr>
                              <tr>
                                <td>TDS IT</td>
                                <td><?php echo $fetchss->tds_it_percent; ?></td>
                                <td><?php $tdsamount = $fetchss->tds_it_amount; echo $tdsamount  ?></td>
                              </tr>
                              <tr>
                                <td>GST</td>
                                <td><?php echo $fetchss->gst_percent_other; ?></td>
                                <td><?php $gstamount = $fetchss->gst_amount; echo $gstamount  ?></td>
                              </tr>
                              <tr>
                                <td>Management Exp</td>
                                <td><?php echo $fetchss->management_exp_percent; ?></td>
                                <td><?php $managementamount = $fetchss->management_exp_amount; echo $managementamount  ?></td>
                              </tr>
                              <tr>
                                <td>Security Deposit</td>
                                <td><?php echo $fetchss->security_deposit_percent; ?></td>
                                <td><?php $securityamount = $fetchss->security_deposit_amount; echo $securityamount ?></td>
                              </tr>
                            </tbody>

                            <tr>
                              <td colspan="2"><b>Total Cost</b></td>
                              <td>
                                <?php
                                  $total_cost = $totalnew+$siteamount+$deptamount+$tdsamount+$gstamount+$managementamount+$securityamount; echo "Rs. " .$total_cost
                                ?>
                              </td>
                            </tr>
                        
                    </table>
        </fieldset>
              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
