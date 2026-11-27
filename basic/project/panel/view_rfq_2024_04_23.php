<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Requisition Details: Suryam Group</title>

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
                        <h5 class="page-header" style="color: brown;">REQUISITION DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php 
          $id=$_GET['id'];
          $uniqueid=$_GET['uni_id'];
          $sql_fetch = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,b.`sub_bms`, c.`fullname` FROM `prj_requisition` x , `prj_project` y, `prj_subproject` z, `prj_sub_bms` b, `mstr_emp` c WHERE x.id = $id AND x.sp_id = z.id AND x.sub_work = b.id AND x.req_person = c.id AND x.status='1' ");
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
                        <b>Requisition Details:-</b>
                      </h5><br>
                    </legend> 
                
                              <div class="col-lg-12">
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="pono">Req No: </label>
                                           <?php echo $fetch->reqno; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="req_date">Req Date: </label>
                                        <?php echo $fetch->req_date; ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="pname">Project: </label>
                                        <?php
                                          if($fetch->project_type == 'EPC'){
                                            $prj = mysqli_query($con,"SELECT y.pname FROM prj_order x, prj_project y WHERE x.id = '$fetch->project_name' AND x.`project_name` = y.id ");
                                            $ftpr = mysqli_fetch_object($prj);

                                          }else{
                                            $prj = mysqli_query($con,"SELECT pname FROM prj_project WHERE id = '$fetch->project_name' ");
                                            $ftpr = mysqli_fetch_object($prj);
                                          }

                                          echo $ftpr->pname; 
                                
                                        ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="spname">Sub Project: </label>
                                        <?php echo $fetch->spname; ?>
                                  </div>
                                </div>            
                              </div>

                              <div class="col-lg-12">
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="sub_work">Sub Work: </label>
                                           <?php echo $fetch->sub_bms; ?>
                                    </div>
                                </div>
                                
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="billing">Billing Address: </label>
                                        <?php echo $fetch->billing_address; ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="shipping">Shipping Adress: </label>
                                        <?php echo $fetch->shipping_address; ?>
                                  </div>
                                </div>            
                              </div>

                              <div class="col-lg-12">
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="contactp">Contact Person: </label>
                                           <?php echo $fetch->fullname; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="contactn">Contact No: </label>
                                        <?php echo $fetch->req_phone; ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">Contact Address: </label>
                                        <?php echo $fetch->req_address; ?>
                                  </div>
                                </div>            
                              </div>
        </fieldset><br>

        <h6><b>Site Name:</b> </h6><br>
          <?php
            $gid = $_GET['id'];
            $st = mysqli_query($con,"SELECT y.`site_name` FROM `prj_requisition` x, `prj_requisition_sites` y WHERE x.`id` = $gid AND x.`unique_id` = y.`unique_id` ");
            $ko = 1;
            while($ftcst = mysqli_fetch_object($st)){
              echo $ko.") " . $ftcst->site_name;echo "<br>";
              $ko++;
            }
          ?>
        
        <fieldset>
                    <legend><h5><b>Requisition Material Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                          <th>Sl. No</th>
                            <th>Material Name</th>
                            <th>UOM</th>
                            <th>Specs</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total Amount</th>
                            <th>GST %</th>
                            <th>Total GST</th>
                            <th>Total Value</th>
                        </tr>
                      </thead>

                      <?php 
                        
                        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.material_name, SUM(x.final_qty) as fnl, SUM(x.total_amnt) as tlamt, SUM(x.total_gst) as tlgst, SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_material` y WHERE x.`unique_id` ='$fetch->unique_id' AND x.`material_name` = y.`id` AND x.`status`='1' GROUP BY(x.material_name) ");

                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchs->material_name; ?></td>
                                <td><?php echo $fetchs->uom; ?></td>
                                <td><?php echo $fetchs->specs; ?></td>
                                <td><?php echo $fetchs->fnl ." " .$fetchs->uom; ?></td>
                                <td><?php echo $fetchs->unit_price; ?></td>
                                <td><?php echo $fetchs->tlamt; ?></td>
                                <td><?php echo $fetchs->gst." %"; ?></td>
                                <td><?php echo $fetchs->tlgst; ?></td>
                                <td><?php echo $fetchs->tlvlu; ?></td>
                              </tr>
                            </tbody>



                        <?php
                          $i++; 
                          } ?>

                            <tr>
                              <td><b>TOTAL</b></td>
                              <td colspan="8"></td>
                              <td>
                                <b>
                                <?php
                                   $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_material` y WHERE x.`unique_id` ='$fetch->unique_id' AND x.`material_name` = y.`id` AND x.`status`='1'");
                                   $tftch = mysqli_fetch_object($sql_fetchs);
                                   echo $tftch->tlvlu;
                                ?>
                              </b>
                              </td>
                            </tr>
                    
                    </table>
        </fieldset><br><br>
<table class="table table-bordered table-hover table-responsive">
                                  <tbody>
                                   <tr id="disp1">
                                        <th>Sl. No</th>
                                        <th>Status</th>
                                        <th>By</th>
                                        <th>Date</th>
                                        <th>Messgae</th>  
                                   </tr>
                                <?php 
                                //  echo"SELECT x.*,z.* FROM prj_requisition x,prj_req_approval z where x.unique_id='$fetch->unique_id' AND x.reqno=z.reqno";
                                    $resultapp = mysqli_query($con,"SELECT x.*,z.* FROM prj_requisition x,prj_req_approval z where x.unique_id='$fetch->unique_id' AND x.reqno=z.reqno");
                                    $a=1;
                                    while($ftchappv = mysqli_fetch_object($resultapp)){
                                ?>
                                      <tr>
                                           <td><?=$a;?></td>
                                           <td> 
                                              <?php 
                                                      if($ftchappv->approve == '0'){
                                                           echo "<b style='color:orange;'>Raised</b>";
                                                           }
                                                      if($ftchappv->approve == '1'){
                                                             echo "<b style='color:green;'>Approved</b>";
                                                             }
                                                            if($ftchappv->approve == '2'){
                                                            echo "<b style='color:orange;'>Reject</b>";
                                                            }
                                                          
                                                ?>    
                                           </td>
                                        <?php
                                            $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$ftchappv->approved_by."' ");
                                                  $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                        ?>
                                            <td><?=$fetch_dpr_by->fullname;?></td>
                                            <td><?=$ftchappv->approval_date;?></td>
                                            <td><?=$ftchappv->reason;?></td>
                                      </tr>
                                        <?php 
                                          $a++;
                                        }
                                        ?>
                                </tbody>
                             </table>
              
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
