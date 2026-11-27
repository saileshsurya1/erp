<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Requisition Details: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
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
                    <span style="float:right;">
                      <button onClick='javascript:location.href = "req_approve.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
                    </span>
                </div>

            <fieldset>
                      <legend><h5><b>Requisition Details:-</b></h5></legend>
                      <?php
                        $rqid = $_GET['id'];
                        $rqf = mysqli_query($con,"SELECT project_type FROM prj_requisition WHERE id = $rqid ");
                        $ftrq = mysqli_fetch_object($rqf);
                        if($ftrq->project_type == 'EPC'){ 
                      ?>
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

                    <?php } ?>

                      <table class="table table-bordered table-hover" style="margin-top: 10px;">
                        <thead>
                          <tr>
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
                          $id = $_GET['id'];
                          $sql_fetchm = mysqli_query($con,"SELECT x.*,y.*,z.sub_bms,b.fullname, c.material_name as mname,SUM(y.final_qty) as fnl, SUM(y.total_amnt) as tlamt, SUM(y.total_gst) as tlgst, SUM(y.total_value) as tlvlu FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_sub_bms` z, `mstr_emp` b, `prj_material` c, `prj_req_approval` d WHERE x.id= $id AND x.unique_id = y.unique_id AND x.unique_id = d.unique_id AND d.approve = '0' AND x.sub_work = z.id AND x.req_person = b.id AND y.material_name = c.id AND x.status='1' GROUP BY(mname)");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr id="vwreq">
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->mname)){ 
                                        echo $fetchm->mname; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->uom)){ 
                                        echo $fetchm->uom; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->specs)){ 
                                        echo $fetchm->specs; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->fnl)) { 
                                      echo $fetchm->fnl." ".$fetchm->uom; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->unit_price)) { 
                                      echo $fetchm->unit_price; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->tlamt)) { 
                                      echo $fetchm->tlamt; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->gst)) { 
                                      echo $fetchm->gst. " %"; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->tlgst)) { 
                                      echo $fetchm->tlgst; } 
                                    ?>
                                  </td>
                                  <td id="vlu">
                                    <?php 
                                      if (isset($fetchm->tlvlu)) { 
                                        echo $fetchm->tlvlu; 



                                    } 
                                    ?>
                                  </td>
                                </tr>
                              </tbody>

                            <?php
                              $i++; 
                            } ?>

                            

                            <tr>
                              <td><b>Total</b></td>
                              <td colspan="8"></td>
                              <td>
                                <b>
                                <?php
                                  $sql_fetchm = mysqli_query($con,"SELECT SUM(y.total_value) as tlvlu FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_sub_bms` z, `mstr_emp` b, `prj_material` c WHERE x.id= $id AND x.unique_id = y.unique_id AND x.sub_work = z.id AND x.req_person = b.id AND y.material_name = c.id AND x.status='1'");
                                  $fct = mysqli_fetch_object($sql_fetchm);
                                  echo $fct->tlvlu;
                                ?>
                              </b>
                              </td>

                            </tr>
                          </table>
                        </fieldset>
          

        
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
