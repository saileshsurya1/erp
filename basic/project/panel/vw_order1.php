<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Order Details: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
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

<!-- <script>
    $(document).ready(function() {
      $("#site_name").change(function() { 
        var site_id = $(this).val();
        var p_id = '<?php //echo $_GET['id'] ?>';
        if(site_id != "") {
          $.ajax({
            url:"view_material.php",
            data:{s_id:site_id, pid:p_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vwmat").html(resp);
            }
          });
        } else {
          $("#vwmat").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script> -->
<script>
    $(document).ready(function() {
      $("#site_named").change(function() { 
        var site_idm = $(this).val();
        var prj_id = '<?php echo $_GET['id'] ?>';
        if(site_idm != "") {
          $.ajax({
            url:"view_manpower.php",
            data:{s_id:site_idm, pid:prj_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vwman").html(resp);
            }
          });
        } else {
          $("#vwman").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>

<!-- <script>
    $(document).ready(function() {
      $("#site_idc").change(function() { 
        var site_ide = $(this).val();
        var pr_id = '<?php //echo $_GET['id'] ?>';
        if(site_ide != "") {
          $.ajax({
            url:"view_consumption.php",
            data:{s_id:site_ide, pid:pr_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#consume").html(resp);
            }
          });
        } else {
          $("#consume").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script> -->

<!-- To Fix table header -->
<style>
  th {
    background: white;
    position: sticky;
    top: 50px;
    box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.6);
  }
</style>
<!-- To Fix table header -->
    </head>
    <body>

        <div id="wrapper" style="width: 82%;">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper" style="width: 100%;">
				 <div class="row">
                    <div class="col-lg-12">
                        <h5 class="page-header" style="color: brown;">ORDER DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php	
        $id=$_GET['id'];
       $sql_fetch = mysqli_query($con,"SELECT x.*,y.*, x.id as mat_id, x.unique_id as unid, a.`spname` FROM `prj_order` x , `prj_project` y, `prj_order_details` z, `prj_subproject` a WHERE x.id = $id AND x.project_name = y.id AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND x.status='1' ");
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

                      <span>

                        <a href="assignsite.php?id=<?php echo $id; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Assign Sites</a>
                        <a href="assigntovendor.php?id=<?php echo $id; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Assign To Vendor</a>
                        <a href="assignmanpower.php?id=<?php echo $id; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Assign Manpower</a>
                        <!-- <a href="mchinarytools.php?id=<?php echo $id; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Machinery/Tools</a> -->
                        <a href="requisition.php?id=<?php echo $id; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Requisition Form</a>
                        <a href="bms_planning.php?id=<?php echo $id; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Billing Milestone Planning</a>
                        
                      </span><br>
                      <h5>
                        <b>Order info:-</b>
                      </h5>
                      
                    </legend>	
				        <div>
                            <div class="col-lg-12">
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="pono">LOA/PO No: </label>
                                           <?php echo $fetch->pono; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">  
                                    <div class="form-group">
                                        <label for="loa_date">LOA Date: </label>
                                        <?php 
                                            $loa = $fetch->loa_date;
                                            echo date('d-m-Y', strtotime( $fetch->loa_date ));
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">  
                                    <div class="form-group">
                                        <label for="award_value">Award Value: </label>
                                        <?php echo"<b>Rs. " .number_format($fetch->award_value)."</b>"; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="received_date">Received Date: </label>
                                  <?php
                                    $date = $fetch->received_date; 
                                    echo date('d-m-Y', strtotime( $fetch->received_date ));  
                                  ?>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-12">
                              
                              <div class="col-lg-4">
                                <div class="form-group">
                                  <label for="close_date">Closure Date: </label>
                                  <?php
                                    $cdate = $fetch->close_date;
                                    echo date('d-m-Y', strtotime( $fetch->close_date )); 
                                  ?>
                                </div>
                              </div>
                            
                              <div class="col-lg-4">
                                <div class="form-group">
                                  <label for="client_name">Client Name: </label>
                                  <?php echo $fetch->client_name; ?>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="project_name">Project Name: </label>
                                    <b><?php echo $fetch->pname; ?></b>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-4">
                                <div class="form-group">
                                  <label for="subprj">Sub Project: </label>
                                  <?php echo $fetch->spname; ?>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                  <label for="client_mail">Client Mail-ID: </label>
                                  <?php echo $fetch->client_mail; ?>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                  <label for="client_contact">Client Phone No: </label>
                                  <?php echo $fetch->client_contact; ?>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label for="client_gst">Client GSTIN No: </label>
                                  <?php echo $fetch->client_gst; ?>
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label for="client_pan">Client PAN No: </label>
                                  <?php echo $fetch->client_pan; ?>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label for="client_address">Client Address: </label>
                                  <?php echo $fetch->client_address; ?>
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label for="billing_details">Billing Details  : </label>
                                  <?php echo $fetch->billing_details; ?>
                                </div>
                              </div>
                            </div>            
                        </div>
				</fieldset>

        <div class="accordion" style="margin-top: 30px;">
          <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse17" style="color: brown; text-decoration: none;"><h5>ORDER DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a>
            </legend>
          </fieldset>
          <div id="collapse17" class="panel-collapse collapse">
            <fieldset>
                    <legend><h5><b>Order Details info:-</b></h5></legend>

                    <div id="wrap">
                      <table class="table table-bordered table-hover">
                      <thead>
                        <tr>
                          <th>Sl. No</th>
                          <th>Order No</th>
                          <th>Sub Project Name</th>
                          <th>District</th>
                          <th>Block</th>
                          <th>Gramapanchayat</th>
                          <th>Village</th>
                          <th>Habitat</th>
                          <th>Quantity</th>
                          <th>Unit Cost</th>
                          <th>Maintainance Cost</th>
                        </tr>
                      </thead>

                      <?php 
                        
                        $sql_fetchs = mysqli_query($con,"SELECT x.* , y.spname , z.distname , a.blockname,b.gpname,c.villagename, d.* FROM `prj_order_details` x , `prj_subproject` y , `prj_district` z , `prj_block` a, `prj_gpanchayat` b, `prj_village` c, `prj_order_add` d WHERE x.unique_id ='$fetch->unique_id' AND x.`unique_id` = d.`unique_id` AND x.sp_name = y.id AND d.did = z.id AND d.bid = a.id AND d.gid = b.id AND d.vid = c.id AND x.status='1' ");

                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchs->order_no; ?></td>
                                <td><?php echo $fetchs->spname; ?></td>
                                <td><?php echo $fetchs->distname; ?></td>
                                <td><?php echo $fetchs->blockname; ?></td>
                                <td><?php echo $fetchs->gpname; ?></td>
                                <td><?php echo $fetchs->villagename; ?></td>
                                <td><?php echo $fetchs->habitatname; ?></td>
                                <td><?php echo $fetchs->qty; ?></td>
                                <td><?php echo "<b>Rs. " .number_format($fetchs->unit_cost). "</b>"; ?></td>
                                <td><?php echo "<b>Rs. " .number_format($fetchs->mntc_cost). "</b>"; ?></td>
                              </tr>
                            </tbody>
                        <?php
                          $i++; 
                          } ?>

                                <tr>
                                  <td colspan="8"><b>Total Quantity</b></td>
                                  <td colspan="1">
                                    <?php
                                    $prj = $_GET['id'];
                                      $results= mysqli_query($con,"SELECT SUM(x.qty) AS totalqty FROM prj_order_add x, `prj_order` y WHERE y.`id` = $prj AND x.`unique_id` = y.`unique_id`");
                                      $rowbase = mysqli_fetch_assoc($results); 
                                      $sums = $rowbase['totalqty'];
                                    ?>
                                      <h5><b></b><?php echo $sums." Nos"; ?></h5>
                                  </td>
                                  <td colspan="2"></td>
                                </tr>
                    
                    </table>
                    </div>
        </fieldset>
          </div>
        </div>
				
				<br><br>

        <div class="accordion">
          <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse1" style="color: brown; text-decoration: none;"><h5>BILL OF MATERIAL DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a>
              <span>
                <a href="bill_material.php?mat_id=<?php echo $fetch->mat_id; ?>" style="text-decoration:none; float: right;" class="btn btn-warning btn-xs"><b>EDIT BOM</b></a>
              </span>
            </legend>
          </fieldset>

          <div id="collapse1" class="panel-collapse collapse">
                <fieldset>
              <legend><h5><b>Material Details info:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Material Name</th>
                            <th>Supplier</th>
                            <th>UOM</th>
                            <th>Quantity</th>
                            <th>Sub Work</th>
                            <th>Basic Amount</th>
                            <th>Total Basic</th>
                            <th>GST %</th>
                            <th>GST Value</th>
                            <th>Total Amount</th>
                            <th>Attachment From Tender</th>
                            <th>More Details</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          $prid = $_GET['id'];
                          $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name`,z.supplier_name,a.type_of_work FROM `prj_material_info` x, `prj_material` y, `prj_supplier` z, `prj_manpower_tow` a WHERE x.project_id= $prid AND x.material_name = y.id AND x.supplier = z.id AND x.sub_work = a.id AND x.status='1'");
                          $i = 1;
                          // $fetchs = mysqli_fetch_object($sql_fetchs);

                          while ($fetchs = mysqli_fetch_object($sql_fetchs)) {?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td><?php if (isset($fetchs->material_name)) { echo $fetchs->material_name; } ?></td>
                                  <td><?php if (isset($fetchs->supplier_name)) { echo $fetchs->supplier_name; } ?></td>
                                  <td><?php echo $fetchs->uom; ?></td>
                                  <td><?php echo $fetchs->qty; ?></td>
                                  <td><?php echo $fetchs->type_of_work; ?></td>
                                  <td><?php echo "<b>Rs. " .($fetchs->per_pc)."</b>"; ?></td>
                                  <td><?php echo "<b>Rs. " .($fetchs->total_pc). "</b>"; ?></td>
                                  <td><?php echo $fetchs->gst_percent; ?> %</td>
                                  <td><?php echo "<b>Rs. " .($fetchs->gst_value). "</b>"; ?></td>
                                  <td><?php echo "<b>Rs. " .($fetchs->total_amount). "</b>"; ?></td>
                                  <td><a href="downloadfile.php?id=<?php echo $fetchs->id; ?>&&download_file=<?php echo $fetchs->tender_file; ?>"><?php echo $fetchs->tender_file; ?></a></td>
                                  <td>
                                    <div class="accordion">
                                      <a data-toggle="collapse" data-parent="#accordion" href="#collapse6-<?php echo $i;?>" style="text-decoration: none;">Click For More</a>
                                    </div>
                                  </td>
                                </tr>
                              </tbody>

                              <tr>
                <td colspan='13'>
                  <div id="collapse6-<?php echo $i;?>" class="panel-collapse collapse"><br>
                      <div class="col-lg-6">
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Tech Specs: </b> <?php echo $fetchs->tech_spec;?></p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Tech Requirements: </b> <?php echo $fetchs->tech_req;?></p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Consumption Type: </b> <?php echo $fetchs->consumption;?></p>
                      </div>
                      <div class="col-lg-6">
                        <h5>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Procurement Lead Time:  <?php echo $fetchs->process_time + $fetchs->process_time_to + $fetchs->transport_time ;?> Days</b></h5>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Processing Time: </b> <?php echo $fetchs->process_time;?> Days</p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Processing Time To: </b> <?php echo $fetchs->process_time_to;?> Days</p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Transportation Time: </b> <?php echo $fetchs->transport_time;?> Days</p>
                      </div>
                  </div>
                </td>
              </tr>
                          <?php
                            $i++; 
                            } ?>

                                <tr>
                                  <td colspan="7"><b>Total Material Cost</b></td>
                                  <td colspan="1">
                                    <?php
                                      $results= mysqli_query($con,"SELECT SUM(total_pc) AS totalbasic FROM prj_material_info WHERE `project_id`=$prid");
                                      $rowbase = mysqli_fetch_assoc($results); 
                                      $sums = $rowbase['totalbasic'];
                                    ?>
                                      <h5><b></b><?php echo "<b>Rs. " . number_format($sums). "<b>" ?></h5>
                                  </td>
                                  <td colspan="1"></td>
                                  <td colspan="1">
                                    <?php
                                      $results= mysqli_query($con,"SELECT SUM(gst_value) AS gsttl FROM prj_material_info WHERE `project_id`=$prid");
                                      $rowbase = mysqli_fetch_assoc($results); 
                                      $sums = $rowbase['gsttl'];
                                    ?>
                                      <h5><b></b><?php echo "<b>Rs. " . number_format($sums). "<b>" ?></h5>
                                  </td>
                                  <td colspan="1">
                                    <?php
                                      $resultmat= mysqli_query($con,"SELECT SUM(total_amount) AS total FROM prj_material_info WHERE `project_id`=$prid");
                                      $rowto = mysqli_fetch_assoc($resultmat); 
                                      $sumtotalm = $rowto['total'];
                                    ?>
                                      <h5><b></b><?php echo "<b>Rs. " .number_format($sumtotalm). "</b>" ?></h5>
                                  </td>
                                  <td colspan="2"></td>
                                </tr>
                      
                      </table>
          </fieldset>

          <fieldset>
            <legend><h5><b>Labour Expenses</b></h5></legend>
            
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>Sl. No</th>
                  <th>Vendor Work</th>
                  <th>Billing Milestone</th>
                  <th>UOM</th>
                  <th>Quantity</th>
                  <th>Rate</th>
                  <th>Total Cost</th>
                </tr>
              </thead>

              <?php   
                          
                $prid = $_GET['id'];
                $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`type_of_work` FROM `prj_bom_labour` x, `prj_manpower_tow` y WHERE x.`project_id`= $prid AND x.`sub_work_lbr` = y.`id` AND x.`status`='1'");
                $i = 1;
                  // $fetchs = mysqli_fetch_object($sql_fetchs);

                while ($fetchs = mysqli_fetch_object($sql_fetchs)) {?>
                              
                  <tbody>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php if (isset($fetchs->work)) { echo $fetchs->work; } ?></td>
                      <td><?php if (isset($fetchs->type_of_work)) { echo $fetchs->type_of_work; } ?></td>
                      <td><?php if (isset($fetchs->vendor_uom)) { echo $fetchs->vendor_uom; } ?></td>
                      <td><?php echo $fetchs->vendor_qty." Nos"; ?></td>
                      <td><?php echo "Rs. ".$fetchs->vendor_rate; ?></td>
                      <td><?php echo "Rs. ".$fetchs->vendor_total; ?></td>
                    </tr>
                  </tbody>
                <?php $i++;} ?>
                <tr>
                  <td><b>Total</b></td>
                  <td colspan="4"></td>
                  <td>
                    <?php
                      $resultmat= mysqli_query($con,"SELECT SUM(vendor_total) AS totalvndr FROM prj_bom_labour WHERE `project_id`=$prid");
                      $rowto = mysqli_fetch_assoc($resultmat); 
                      $sumtotalv = $rowto['totalvndr'];
                    ?>
                      <h5><b></b><?php echo "<b>Rs. " .number_format($sumtotalv). "</b>" ?></h5>
                  </td>
                </tr>
              </table>
          </fieldset>

          <fieldset>
            <legend><h5><b>Deduction Details</b></h5></legend>
            
            <table class="table table-bordered table-hover">
              <?php
                $proid = $_GET['id'];
                $sql_fetchd = mysqli_query($con,"SELECT * FROM `prj_bom_deduction` WHERE project_id= $proid AND status='1'");
                $fetchd = mysqli_fetch_object($sql_fetchd); 
              ?>
              <tr>
                <td><b>Total Cost (Material + Labour)</b></td>
                <td></td>
                <td>
                  <?php
                    $ttlcst = $sumtotalv+$sumtotalm;
                    echo "<b>Rs. " .number_format($ttlcst). "</b>" 
                  ?>
                </td>
              </tr>
              <tr>
                <td></td>
                <td><b>Percent</b></td>
                <td><b>Amount</b></td>
              </tr>
              <tr>
                <td><b>Site Misc Transport Cost</b></td>
                <td><?php if (isset($fetchd->site_transport_percent)) { echo $fetchd->site_transport_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->site_transport_amount)) { $stms = $fetchd->site_transport_amount; echo "Rs. ".$fetchd->site_transport_amount; }else{$stms = '0';} ?></td>
              </tr>
              <tr>
                <td><b>Dept Comission</b></td>
                <td><?php if (isset($fetchd->dept_comision_percent)) { echo $fetchd->dept_comision_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->dept_comision_amount)) { $decm = $fetchd->dept_comision_amount; echo "Rs. ".$fetchd->dept_comision_amount; }else{$decm = '0';} ?></td>
              </tr>
              <tr>
                <td><b>TDS IT</b></td>
                <td><?php if (isset($fetchd->tds_it_percent)) { echo $fetchd->tds_it_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->tds_it_amount)) { $tds = $fetchd->tds_it_amount; echo "Rs. ".$fetchd->tds_it_amount; }else{$tds = '0';} ?></td>
              </tr>
              <tr>
                <td><b>GST</b></td>
                <td><?php if (isset($fetchd->gst_percent_other)) { echo $fetchd->gst_percent_other." %"; } ?></td>
                <td><?php if (isset($fetchd->gst_amount)) { $gsti = $fetchd->gst_amount; echo "Rs. ".$fetchd->gst_amount; }else{$gsti = '0';} ?></td>
              </tr>
              <tr>
                <td><b>Management Exp</b></td>
                <td><?php if (isset($fetchd->management_exp_percent)) { echo $fetchd->management_exp_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->management_exp_amount)) { $mngexp = $fetchd->management_exp_amount; echo "Rs. ".$fetchd->management_exp_amount; }else{$mngexp = '0';} ?></td>
              </tr>
              <tr>
                <td><b>Security Deposit</b></td>
                <td><?php if (isset($fetchd->security_deposit_percent)) { echo $fetchd->security_deposit_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->security_deposit_amount)) { $secdp = $fetchd->security_deposit_amount; echo "Rs. ".$fetchd->security_deposit_amount; }else{$secdp = '0';} ?></td>
              </tr>
              <tr>
                <td><b>Total</b></td>
                <td></td>
                <td><?php $ttldc = $stms+$decm+$tds+$gsti+$mngexp+$secdp; echo "<b>Rs. ".$ttldc ."</b>"; ?></td>
              </tr>

            </table>
          </fieldset>
          <fieldset>
            <div class="col-lg-12">
              <div class="col-lg-6">
                <h4>
                  <b>Total Cost : </b>
                  <?php
                    $allcst = $ttldc+$ttlcst;
                    echo "<b>Rs." .$allcst."</b>";
                  ?>
                </h4>
              </div>
            </div>
          </fieldset>

          
            </div>

        </div>

        <div class="accordion" style="margin-top: 10px;">
          <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse22" style="color: brown; text-decoration: none;"><h5>BILLING MILESTONE DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a>
              <span>
                <a href="bms_planning.php?bms_id=<?php echo $fetch->mat_id; ?>" style="text-decoration:none; float: right;" class="btn btn-warning btn-xs"><b>EDIT BILLING MILESTONE DETAILS</b></a>
              </span> 
            </legend>
          </fieldset>
          <div id="collapse22" class="panel-collapse collapse">
            <fieldset>
            
            
            <table class="table table-bordered table-hover">
              <b>Work Flow</b>
              <thead>
                <tr>
                  <th>Sl. No</th>
                  <th>Billing Milestone</th>
                  <th>Sequence</th>
                  <th>Billing Milestone</th>
                </tr>
              </thead>

              <?php   
                          
                $prid = $_GET['id'];
                $sql_fetchs = mysqli_query($con,"SELECT y.*, z.`type_of_work` FROM `prj_bms_plan` x, `prj_bms_work` y, `prj_manpower_tow` z WHERE x.`project_id`= $prid AND x.`unique_id` = y.`unique_id` AND y.`bms_start` = z.`id` AND x.`status`='1'");
                $i = 1;
                  // $fetchs = mysqli_fetch_object($sql_fetchs);

                while ($fetchs = mysqli_fetch_object($sql_fetchs)) {?>
                              
                  <tbody>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php if (isset($fetchs->type_of_work)) { echo $fetchs->type_of_work; } ?></td>
                      <td><?php if (isset($fetchs->sequence)) { echo $fetchs->sequence; } ?></td>
                      <td>
                         <?php
                          $nxt = $fetchs->bms_next;
                          if($fetchs->bms_next == 'NULL'){
                            echo "";
                          }else{
                            $sql1 = mysqli_query($con,"SELECT y.`type_of_work` FROM `prj_bms_work` x, `prj_manpower_tow` y WHERE y.`id` = $nxt ");
                            $ftch1 = mysqli_fetch_object($sql1);
                            echo $ftch1->type_of_work;
                          } 
                         ?>
                      </td>
                    </tr>
                  </tbody>
                <?php $i++;} ?>
              </table>

              <table class="table table-bordered table-hover">
              <b>Project Billing Details / Site</b>
              <thead>
                <tr>
                  <th>Sl. No</th>
                  <th>Billing Milestone</th>
                  <th>Material Value</th>
                  <th>Work Value</th>
                  <th>Work Duration</th>
                  <th>Dept Billing Value</th>
                  <th>Billing Desc</th>
                  <th>Total Amount</th>
                  <th>Billing Plan Date</th>
                </tr>
              </thead>

              <?php   
                          
                $prid = $_GET['id'];
                $sql_fetchbl = mysqli_query($con,"SELECT y.*, z.`type_of_work` FROM `prj_bms_plan` x, `prj_bms_bill` y, `prj_manpower_tow` z WHERE x.`project_id`= $prid AND x.`unique_id` = y.`unique_id` AND y.`bms_billing` = z.`id` AND x.`status`='1'");
                $i = 1;
                  // $fetchs = mysqli_fetch_object($sql_fetchs);

                while ($fetchbl = mysqli_fetch_object($sql_fetchbl)) {?>
                              
                  <tbody>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $fetchbl->type_of_work;  ?></td>
                      <td><?php echo $fetchbl->mtrl_value; ?></td>
                      <td><?php echo $fetchbl->work_value; ?></td>
                      <td><?php echo $fetchbl->work_durtn; ?></td>
                      <td><?php echo $fetchbl->dept_billing_value; ?></td>
                      <td><?php echo $fetchbl->billing_desc; ?></td>
                      <td><?php echo $fetchbl->ttl_amnt; ?></td>
                      <td><?php echo $fetchbl->bill_pln_dt; ?></td>
                    </tr>
                  </tbody>
                <?php $i++;} ?>
              </table>
          </fieldset>
          </div>
        </div>

        <div class="accordion" style="margin-top: 10px;">
          <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse2" style="color: brown; text-decoration: none;"><h5>VENDOR DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a>
              <span>
                <a href="assigntovendor.php?ven_id=<?php echo $fetch->mat_id; ?>" style="text-decoration:none; float: right;" class="btn btn-warning btn-xs"><b>EDIT VENDOR ASSIGN</b></a>
              </span> 
            </legend>
          </fieldset>
          <div id="collapse2" class="panel-collapse collapse">
            <fieldset>
                      <legend><h5><b>Assigned Vendor Details:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Vendor Name</th>
                           <!--  <th>Quantity</th> -->
                            <th>Assigned No of Sites</th>
                            <th>All Details Of a Vendor</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          $sql_fetchs = mysqli_query($con,"SELECT DISTINCT b.`vendor_name` as `v_name`, a.`vendor_id` FROM `prj_vendor_assign` a, `prj_vendor` b WHERE a.`vendor_id`=b.`id` AND a.`project_id`= $id");

                          $i = 1;

                          while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
								            $vendor_id = $fetchs->vendor_id;
								
							//	echo $vendor_id;
							  ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td><?php if (isset($fetchs->v_name)) { echo $fetchs->v_name; } ?></td>
                                  <td>
                                    <div class="accordion">
                                      <a data-toggle="collapse" data-parent="#accordion" href="#collapse13-<?php echo $i;?>" style="text-decoration: none;">Click Here</a>
                                    </div>
                                  </td>
                                  <td>
                                    <div class="accordion">
                                      <a data-toggle="collapse" data-parent="#accordion" href="#collapse3-<?php echo $i;?>" style="text-decoration: none;">Click For Vendor Details</a>
                                    </div>
                                  </td>
                                </tr>
                              </tbody>

                              <?php
                              $prji = $_GET['id'];
              
               $colv = "SELECT SUM(vendor_qty) as qty FROM `prj_vendor_assign` WHERE `vendor_id`= $vendor_id AND project_id = $prji AND status = '1'";
               
            //echo "SELECT * FROM `prj_vendor_assign` WHERE `vendor_id`= $vendor_id AND status = '1'";
                              $newcolv = mysqli_query($con,$colv);
                              $fetchven = mysqli_fetch_object($newcolv);
              
              
              ?>
              <tr>
                <td colspan='4'>
                  <div id="collapse13-<?php echo $i;?>" class="panel-collapse collapse"><br>
                      <div class="col-lg-6">
                        <p><b>Quantity: </b> <?php echo $fetchven->qty." Nos";?></p>
                        
                      </div>
                      <div class="col-lg-6">
                        <b style="text-decoration: underline;">Assigned Sites: </b>
                        <?php
                          $prjct = $_GET['id'];
                          $sitev = mysqli_query($con, "SELECT `vendor_site` FROM `prj_vendor_assign` WHERE `vendor_id`= $vendor_id AND project_id = $prjct AND `status`='1' ");
                          while($fetsite = mysqli_fetch_object($sitev)){
                         ?>
                        <li><?php echo $fetsite->vendor_site;?></li>
                        <?php } ?>
                      </div>
                  </div>
                </td>
              </tr>

                          <?php
						  
						   $col = "SELECT * FROM `prj_vendor` WHERE `id`= $vendor_id AND status = '1'";
							 
						//echo "SELECT * FROM `prj_vendor` WHERE `id`= $vendor_id AND status = '1'";
                              $newcol = mysqli_query($con,$col);
                              $fetchv = mysqli_fetch_object($newcol);
						  
						  
						  ?>
						  <tr>
                <td colspan='4'>
  						    <div id="collapse3-<?php echo $i;?>" class="panel-collapse collapse"><br>
                      <div class="col-lg-6">
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Name: </b> <?php echo $fetchv->vendor_name;?></p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Contact No: </b> <?php echo $fetchv->vendor_contact;?></p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Alt Contact No: </b> <?php echo $fetchv->vendor_altno;?></p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Address: </b> <?php echo $fetchv->vendor_address;?></p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>PAN No: </b> <?php echo $fetchv->vendor_pan;?></p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Bank Name, Branch: </b> <?php echo $fetchv->vendor_bank;?></p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Account No: </b> <?php echo $fetchv->vendor_account;?></p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>IFSC Code: </b> <?php echo $fetchv->vendor_ifsc;?></p>
                      </div>
                      <div class="col-lg-6">
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>No of Skilled Labour: </b> <?php echo $fetchv->skilled_labour;?> Nos</p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>No of Unskilled Labour: </b> <?php echo $fetchv->unskilled_labour;?> Nos</p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>No of Electrician: </b> <?php echo $fetchv->electrician;?> Nos</p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>No of Plumber: </b> <?php echo $fetchv->plumber;?> Nos</p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>No of Mason: </b> <?php echo $fetchv->mason;?> Nos</p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Vendor Engaged in: </b> <?php echo $fetchv->vendor_engaged;?></p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Vendor Distance from Site: </b> <?php echo $fetchv->vendor_distance;?> Kms</p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Terms and Conditions: </b> <?php echo $fetchv->vendor_tnc;?></p>
                      </div>
                  </div>
  						  </td>
						  </tr>


						  <?php
						    $i++; 
                          } ?>
                          </table>
                        </fieldset>
          </div>
        </div>

        <div class="accordion">
          <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse4" style="color: brown; text-decoration: none;"><h5>MANPOWER DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a>
              <span>
                <?php
                  $pr_id = $_GET['id'];
                  $mnpwr = mysqli_query($con,"SELECT `unique_id` FROM `prj_manpower_person_assign` WHERE `project_id` = $pr_id ");
                  $ftchmnpwr = mysqli_fetch_object($mnpwr); 
                ?>
                <a href="assignmanpower.php?pid=<?php echo $pr_id; ?>&unique_id=<?php echo $ftchmnpwr->unique_id; ?>" style="text-decoration:none; float: right;" class="btn btn-warning btn-xs"><b>EDIT MANPOWER ASSIGN</b></a>
              </span>
            </legend>
          </fieldset>
          <div id="collapse4" class="panel-collapse collapse">
            
            <fieldset>
                      <legend><h5><b>Assigned Manpower Details:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>List of Manpower Work</th>
                            <th>Type of Work</th>
                            <th>Quantity</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          $sql_fetchm = mysqli_query($con,"SELECT z.`mname`, a.`type_of_work`, x.`quantity` FROM `prj_manpower_work_assign` x, `prj_manpower` z, `prj_manpower_tow` a WHERE x.`project_id`= $prid AND x.`list_of_work` = z.`id` AND x.`type_of_work` = a.`id`");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->mname)){ 
                                        echo $fetchm->mname; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->type_of_work)) { 
                                      echo $fetchm->type_of_work; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->quantity)) { 
                                      echo $fetchm->quantity; } 
                                    ?>
                                  </td>
                                </tr>
                              </tbody>
                          <?php
                            $i++; 
                            } ?>
                          </table>

                            <div class="col-lg-12" style="border: 2px solid darkgrey;">
                              <div class="col-lg-4">
                                <h5><b>Project Manager :</b></h5>
                                <?php   
                                  $sql_fetchm = mysqli_query($con,"SELECT DISTINCT y.fullname FROM `prj_manpower_person_assign` x, `mstr_emp` y WHERE x.`project_id`= $prid AND x.project_manager = y.id");
                               
                                  while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                                  <h5> <?php if (isset($fetchm->fullname)) { echo $fetchm->fullname; } ?></h5>
                                <?php } ?>
                              </div>
                                
                              <div class="col-lg-4">
                                <h5><b>Company Supervisor :</b></h5>
                                <?php
                                  $sql_fetchname = mysqli_query($con,"SELECT DISTINCT y.fullname FROM `prj_supervisor_assign` x, `mstr_emp` y WHERE x.`project_id`= $prid AND x.company_supervisor = y.id");
                                  while($vname = mysqli_fetch_object($sql_fetchname)){
                                ?>
                                <h5><?php if (isset($vname->fullname)) { echo $vname->fullname; } ?></h5>
                              <?php } ?>
                              </div>

                              <div class="col-lg-4">
                                <h5><b>Project Co-Ordinator :</b></h5>
                                <?php
                                  $sql_fetchname = mysqli_query($con,"SELECT DISTINCT y.fullname FROM `prj_coordntr_assign` x, `mstr_emp` y WHERE x.`project_id`= $prid AND x.coordntr_id = y.id");
                                  while($vname = mysqli_fetch_object($sql_fetchname)){
                                ?>
                                <h5><?php if (isset($vname->fullname)) { echo $vname->fullname; } ?></h5>
                              <?php } ?>
                              </div>
                            </div><br>
                        </fieldset>
        </div>
        </div>
		
		  <!-- <div class="accordion">
           <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse44" style="color: brown; text-decoration: none;"><h5>MACHINE AND TOOLS <span><i class="fa fa-arrow-down"></i></span></h5></a>
              <span>
                <?php
                  $pr_id = $_GET['id'];
                ?>
                <a href="mchinarytools.php?mid=<?php echo $pr_id; ?>" style="text-decoration:none; float: right;" class="btn btn-warning btn-xs"><b>EDIT MACHINE AND TOOLS</b></a>
              </span>
            </legend>
          </fieldset>
          <div id="collapse44" class="panel-collapse collapse">
            
            <fieldset>
                      <legend><h5><b>Tools Details :-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr>
                          <th>SL No.</th>
                          <th>TYPE</th>
                          <th>USED for BM(work)</th>
                          <th>MACHINERY (or) TOOLS NAME</th>
                          <th>MACHINERY (or) TOOLS SPECS</th>
                          <th>UOM</th>
                          <th>QUANTITY</th>
                          <th>UNIT RATE</th>
                          <th>AMOUNT</th>
                        </tr>
                      </thead>

                      <?php 
                        require_once('function.php'); 
						$cnt = 1;
                        $sql_fetchs1 = mysqli_query($con,"SELECT * FROM prj_machinary_tools WHERE order_id='$pr_id'") or die(mysqli_error($con));
						while($rr = mysqli_fetch_object($sql_fetchs1))
						{
							$order_id = $rr->order_id;
							$typ = $rr->typ;
							$usedbm = $rr->usedbm;
							$toolss = $rr->toolss;
							$uom = $rr->uom;
							$qty = $rr->qty;
							$urat = $rr->urat;
							$amnt = $rr->amnt;
							$toolspecf = $rr->toolspecf;
							$uniqids = $rr->uniqid;
							$stats = $rr->stat;
							$cdt = $rr->cdt;
							
							if($typ == '1'){$tp = "VENDOR SCOPE";}else{$tp = "SUYRA SCOPE";}
							$usedbms = getDtls($con , 'type_of_work' , 'prj_manpower_tow' , 'id' , $usedbm);
							$toolsss = getDtls($con , 'toolname' , 'prj_tool' , 'id' , $toolss);
						
                        ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $cnt; ?></td>
                                <td><?php echo $tp; ?></td>
                                <td><?php echo $usedbms; ?></td>
                                <td><?php echo $toolsss; ?></td>
                                <td><?php echo $toolspecf; ?></td>
                                <td><?php echo $uom; ?></td>
                                <td><?php echo $qty; ?></td>
                                <td><?php echo $urat; ?></td>
                                <td><?php echo $amnt; ?></td>
                              </tr>
                            </tbody>
                        <?php
                          $cnt++; 
                          } ?>

                                <tr>
                                  <td colspan="8"><b>TOTAL AMOUNT</b></td>
                                  <td colspan="1">
                                    <?php
                                    $prj1 = $_GET['id'];
                                      $results1= mysqli_query($con,"SELECT SUM(amnt) AS totalamnt FROM prj_machinary_tools WHERE order_id = '$prj1'");
                                      $rowbase1 = mysqli_fetch_assoc($results1); 
                                      $sums1 = $rowbase1['totalamnt'];
                                    ?>
                                      <h5><b></b><?php echo " Rs. ".$sums1; ?></h5>
                                  </td>
                                 
                                </tr>
                    
                    </table>

                      
                        </fieldset>
			
        </div>
        </div> -->

        <div class="accordion">
          <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse5" style="color: brown; text-decoration: none;"><h5>SITE DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a>
              <span>
                <a href="assignsite.php?site_id=<?php echo $fetch->mat_id; ?>" style="text-decoration:none; float: right;" class="btn btn-warning btn-xs"><b>EDIT SITE ASSIGN</b></a>
              </span>
            </legend>
          </fieldset>
          <div id="collapse5" class="panel-collapse collapse">
            <fieldset>
                      <legend><h5><b>Assigned Site Details:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Site Name</th>
                            <th>District</th>
                            <th>Block</th>
                            <th>Grama Panchayat</th>
                            <th>Village</th>
                            <th>Site Incharge</th>
                            <th>Vendor Name</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          // $sql_fetchm = mysqli_query($con,"SELECT x.site_name,y.distname, z.blockname, a.gpname, b.villagename FROM `prj_site_assign` x, `prj_district` y, `prj_block` z, `prj_gpanchayat` a, `prj_village` b WHERE x.did = y.id AND x.bid = z.id AND x.gid = a.id AND x.vid = b.id AND x.project_id = $id AND x.status='1'");

                        $sql_fetchm = mysqli_query($con,"SELECT x.*,y.distname, z.blockname, a.gpname, b.villagename FROM `prj_site_assign` x, `prj_district` y, `prj_block` z, `prj_gpanchayat` a, `prj_village` b WHERE x.did = y.id AND x.bid = z.id AND x.gid = a.id AND x.vid = b.id AND x.project_id = $id AND x.status='1'");

                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->site_name)){ 
                                        echo $fetchm->site_name; 
                                    } ?>
                                  </td>
                                  
                                  <td>
                                    <?php if (isset($fetchm->distname)) { 
                                      echo $fetchm->distname; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->blockname)) { 
                                      echo $fetchm->blockname; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->gpname)) { 
                                      echo $fetchm->gpname; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->villagename)) { 
                                      echo $fetchm->villagename; } 
                                    ?>
                                  </td>

                                  <?php
                                    $site_in =  $fetchm->site_incharge;
                                    //echo $site_in;

                                    $site_que = mysqli_query($con,"SELECT DISTINCT b.`fullname` FROM `prj_site_assign` a, `mstr_emp` b WHERE a.`site_incharge` = '$site_in' AND a.`site_incharge` = b.`id` ");
                                    $fetcsi = mysqli_fetch_object($site_que);
                                  ?>

                                  <td>
                                    <?php if (isset($fetcsi->fullname)) { 
                                      echo $fetcsi->fullname; } 
                                    ?>
                                  </td>

                                  <?php
                                    $vend_in =  $fetchm->vendor_id;
                                    //echo $site_in;

                                    $vend_que = mysqli_query($con,"SELECT DISTINCT b.`vendor_name` FROM `prj_site_assign` a, `prj_vendor` b WHERE a.`vendor_id` = '$vend_in' AND a.`vendor_id` = b.`id` ");
                                    $fetcve = mysqli_fetch_object($vend_que);
                                  ?>

                                  <td>
                                    <?php if (isset($fetcve->vendor_name)) { 
                                      echo $fetcve->vendor_name; } 
                                    ?>
                                  </td>
                                </tr>
                              </tbody>
                            <?php
                              $i++; 
                            } ?>
                          </table>
                        </fieldset>
          </div>
        </div>

        <div class="accordion">
          <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse6" style="color: brown; text-decoration: none;"><h5>REQUISITION DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a>
            </legend>
          </fieldset>
          <div id="collapse6" class="panel-collapse collapse">
            <fieldset>
                      <legend><h5><b>Requisition Details:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Req No</th>
                            <th>Req Date</th>
                            <th>Placed By</th>
                            <th>Sub Work</th>
                            <th>More Details</th>
                            <th>Operation</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          $sql_fetchm = mysqli_query($con,"SELECT x.*,z.type_of_work,b.fullname FROM `prj_requisition` x, `prj_manpower_tow` z, `mstr_emp` b, `prj_req_approval` d WHERE x.project_name= $id AND x.unique_id = d.unique_id AND d.approve = '1' AND x.sub_work = z.id AND x.req_person = b.id AND x.status='1'");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->reqno)){ 
                                        echo $fetchm->reqno; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->req_date)){ 
                                        echo $fetchm->req_date; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php
                                      $place = mysqli_query($con, "SELECT b.fullname FROM `prj_requisition` a, `mstr_emp` b WHERE a.project_name= $id AND a.placed_by = b.id AND a.`status` = '1' ");
                                      $placeby = mysqli_fetch_object($place);

                                      echo $placeby->fullname;
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->type_of_work)) { 
                                      echo $fetchm->type_of_work; } 
                                    ?>
                                  </td>
                                  
                                  <td>
                                    <div class="accordion">
                                      <a data-toggle="collapse" data-parent="#accordion" href="#collapse7-<?php echo $i;?>" style="text-decoration: none;">Click For More</a>
                                    </div>
                                  </td>
                                  <td><a href="requisition.php?unique_id=<?php echo $fetchm->unique_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a></td>
                                </tr>
                              </tbody>

                              
              <tr>
                <td colspan='8'>
                  <div id="collapse7-<?php echo $i;?>" class="panel-collapse collapse"><br>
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
                            $pr_ide = $_GET['id'];
                            $sql_fetchs = mysqli_query($con,"SELECT x.*,y.material_name FROM `prj_requisition` z, `prj_requisition_bom` x, `prj_material` y WHERE z.`project_name` = $pr_ide AND x.`unique_id` = z.`unique_id` AND x.`material_name` = y.`id` AND x.`status`='1' ");
                            $i = 1;
                            // $fetchs = mysqli_fetch_object($sql_fetchs);
                            while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                                <tbody>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetchs->material_name; ?></td>
                                    <td><?php echo $fetchs->uom; ?></td>
                                    <td><?php echo $fetchs->specs; ?></td>
                                    <td><?php echo $fetchs->final_qty." Nos"; ?></td>
                                    <td><?php echo $fetchs->unit_price; ?></td>
                                    <td><?php echo $fetchs->total_amnt; ?></td>
                                    <td><?php echo $fetchs->gst." %"; ?></td>
                                    <td><?php echo $fetchs->total_gst; ?></td>
                                    <td><?php echo $fetchs->total_value; ?></td>
                                  </tr>
                                </tbody>
                            <?php
                              $i++; 
                              } ?>
                      </table>
                  </div>
                </td>
              </tr>
                          <?php
                            $i++; 
                            } ?>
                          </table>
                        </fieldset>
          </div>
        </div>

        <div class="accordion">
          <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse8" style="color: brown; text-decoration: none;"><h5>MATERIAL ISSUE DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a>
            </legend>
          </fieldset>
          <div id="collapse8" class="panel-collapse collapse">
            <fieldset>
                      <legend><h5><b>Material Issue:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Project Name</th>
                            <th>PO No</th>
                            <th>State</th>
                            <th>District</th>
                            <th>Total Sites Allot</th>
                            <th>Total Materials Allot</th>
                            <th>MRN File</th>
                            <th>More Details</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          $sql_fetchm = mysqli_query($con,"SELECT x.*,y.*,z.*,a.* FROM `prj_material_issue_details` x, `prj_district` y, `prj_state` z, `prj_project` a, `prj_order` c WHERE c.id= $id AND x.project_name = c.project_name AND c.project_name = a.id AND x.district = y.id AND x.state = z.id AND x.status='1'");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->pname)){ 
                                        echo $fetchm->pname; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->po_no)){ 
                                        echo $fetchm->po_no; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->sname)) { 
                                      echo $fetchm->sname; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->distname)) { 
                                      echo $fetchm->distname; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->site_allot)) { 
                                      echo $fetchm->site_allot. " Nos" ; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->material_allot)) { 
                                      echo $fetchm->material_allot. " Nos" ; } 
                                    ?>
                                  </td>
                                  <td><a href="downloadmrn.php?id=<?php echo $fetchm->id; ?>&&download_file=<?php echo $fetchm->mrn; ?>"><?php echo $fetchm->mrn; ?></a></td>
                                  <td>
                                    <div class="accordion">
                                      <a data-toggle="collapse" data-parent="#accordion" href="#collapse9-<?php echo $i;?>" style="text-decoration: none;">Click For More</a>
                                    </div>
                                  </td>
                                </tr>
                              </tbody>

                              
              <tr>
                <td colspan='9'>
                  <div id="collapse9-<?php echo $i;?>" class="panel-collapse collapse"><br>
                    <?php 
                      $newfetch = mysqli_query($con, "SELECT b.`fullname` FROM `prj_material_issue_details` a, `mstr_emp` b WHERE a.`material_issued_by` = b.`id` AND a.`status` = '1' ");
                      $fetchnm = mysqli_fetch_object($newfetch);
                    ?>
                      <div class="col-lg-3">
                        <p><b>Material Issued By: </b><?php echo $fetchnm->fullname;?></p>
                      </div>
                      <?php 
                        $newfetchl = mysqli_query($con, "SELECT b.`fullname` FROM `prj_material_issue_details` a, `mstr_emp` b WHERE a.`material_received_by` = b.`id` AND a.`status` = '1' ");
                        $fetchlm = mysqli_fetch_object($newfetchl);
                      ?>
                      <div class="col-lg-3">
                        <p><b>Material Received By: </b><?php echo $fetchlm->fullname;?></p>
                      </div>
                      <div class="col-lg-3">
                        <p><b>Store Name: </b><?php echo $fetchm->store_name;?></p>
                      </div>
                      <div class="col-lg-3">
                        <p><b>Vehicle No: </b><?php echo $fetchm->vehicle_no;?></p>
                      </div>
                  </div>
                </td>
              </tr>
                          <?php
                            $i++; 
                            } ?>
                          </table>
                        </fieldset>

                        <fieldset>
                      <legend><h5><b>Materials Issue For Site:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Site Name</th>
                            <th>Block</th>
                            <th>Grama Panchayat</th>
                            <th>Village</th>
                            <th>Sub Work</th>
                            <th>Select</th>
                            <th>Already Issued Qty</th>
                            <th>Balance Qty</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          $sql_fetch_site = mysqli_query($con,"SELECT x.* FROM `prj_material_issue_for_site` x, `prj_material_issue_details` y, `prj_order` z WHERE z.id= $id AND y.project_name = z.project_name AND x.unique_id = y.unique_id AND x.status='1'");
                          $i = 1;

                          while ($fetchsite = mysqli_fetch_object($sql_fetch_site)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchsite->site_name)){ 
                                        echo $fetchsite->site_name; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchsite->block)){ 
                                        echo $fetchsite->block; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchsite->gpname)){ 
                                        echo $fetchsite->gpname; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchsite->village)) { 
                                      echo $fetchsite->village; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchsite->sub_work)) { 
                                      echo $fetchsite->sub_work; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchsite->select_detail)) { 
                                      echo $fetchsite->select_detail; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchsite->already_issued_qty)) { 
                                      echo $fetchsite->already_issued_qty. " Nos" ; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchsite->balance_qty)) { 
                                      echo $fetchsite->balance_qty. " Nos"; } 
                                    ?>
                                  </td>
                                </tr>
                              </tbody>

                          <?php
                            $i++; 
                            } ?>
                          </table>
                        </fieldset>

                        <fieldset>
                      <legend><h5><b>Materials Per Unit Site:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Material Name</th>
                            <th>UOM</th>
                            <th>Supplier</th>
                            <th>Sub Work</th>
                            <th>Quantity</th>
                            <th>Issue Qty</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          $sql_fetch_mat = mysqli_query($con,"SELECT x.*,y.* FROM `prj_material_per_site` x, `prj_material_issue_details` y, `prj_order` z WHERE z.id= $id AND y.project_name = z.project_name AND x.unique_id = y.unique_id AND x.status='1'");
                          $i = 1;

                          while ($fetchmat = mysqli_fetch_object($sql_fetch_mat)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchmat->material_name)){ 
                                        echo $fetchmat->material_name; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchmat->uom)){ 
                                        echo $fetchmat->uom; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchmat->supplier)) { 
                                      echo $fetchmat->supplier; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchmat->sub_work)) { 
                                      echo $fetchmat->sub_work; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchmat->quantity)) { 
                                      echo $fetchmat->quantity. " Nos"; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchmat->req_qty)) { 
                                      echo $fetchmat->req_qty. " Nos" ; } 
                                    ?>
                                  </td>
                                </tr>
                              </tbody>

                          <?php
                            $i++; 
                            } ?>
                          </table>
                        </fieldset>


          </div>
        </div>

        <div class="accordion">
          <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse10" style="color: brown; text-decoration: none;"><h5>CONSUMPTION REPORT DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a> 
            </legend>
          </fieldset>
          <div id="collapse10" class="panel-collapse collapse">
            <?php
                $prid = $_GET['id']; 
            ?>

                    <fieldset>
                      <legend><h5><b>Consumption Report:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Sub Work</th>
                            <th>Material Name</th>
                            <th>UOM</th>
                            <th>Supplier</th>
                            <th>Quantity</th>
                            <th>Tech Specs</th>
                            <th>Use Material Qty</th>
                            <th>Damage Material Qty</th>
                            <th>Total Consumption Qty</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          $sql_fetch_con = mysqli_query($con,"SELECT a.* , b.* FROM `prj_consumption_report_details` a, `prj_consumption_report_project` b, `prj_order` c WHERE a.unique_id=b.unique_id AND c.id= $prid AND c.project_name = b.project_name ");

                          $i = 1;

                          while ($fetchcon = mysqli_fetch_object($sql_fetch_con)) {
                           
                            ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td><?php if (isset($fetchcon->sub_work)) { echo $fetchcon->sub_work; } ?></td>
                                  <td><?php if (isset($fetchcon->material_name)) { echo $fetchcon->material_name; } ?></td>
                                  <td><?php if (isset($fetchcon->uom)) { echo $fetchcon->uom; } ?></td>
                                  <td><?php if (isset($fetchcon->supplier)) { echo $fetchcon->supplier; } ?></td>
                                  <td><?php if (isset($fetchcon->quantity)) { echo $fetchcon->quantity; } ?></td>
                                  <td><?php if (isset($fetchcon->tech_spec)) { echo $fetchcon->tech_spec; } ?></td>
                                  <td><?php if (isset($fetchcon->use_material_qty)) { echo $fetchcon->use_material_qty; } ?></td>
                                  <td><?php if (isset($fetchcon->damage_material_qty)) { echo $fetchcon->damage_material_qty; } ?></td>
                                  <td><?php if (isset($fetchcon->total_consumption_qty)) { echo $fetchcon->total_consumption_qty; } ?></td>
                                </tr>
                              </tbody>
                          
                              <?php
                                $i++; 
                              } ?>
                          </table>
                        </fieldset>
                        
              
            </div>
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
