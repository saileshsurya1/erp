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
  
  .fxtbl thead tr {
    background: aliceblue;
    position: sticky;
    top: 50px;
    box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.6);
  }

  .focus:focus
    {
        background:black;
        color: white;
    }
    .focus{
      color: brown;
      text-decoration: none;
      font-size: 10px;
      font-weight: bolder;
      border-radius: 15px 50px;
      box-shadow: 3px 3px;
    }
    
    a:focus{
        color:green;
        font-size:11px;
        font-weight:bolder;
    }

</style>
<!-- To Fix table header -->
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
                        <h5 class="page-header" style="color: brown;">ORDER DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php	
        $id=$_GET['id'];
        $sql_fetch = mysqli_query($con,"SELECT x.*, x.`unit_cost` as untc ,y.*, x.id as mat_id, x.unique_id as unid, a.`spname` FROM `prj_order` x , `prj_project` y, `prj_order_details` z, `prj_subproject` a WHERE x.id = $id AND x.project_name = y.id AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND x.status='1' ");
        $fetch = mysqli_fetch_object($sql_fetch);
        ?>			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
		</span>	 
    <?php 
          $ms = $_GET['msg'];

            if(isset($ms)) { echo "<b style=color:#2e5f77;>".$ms."</b>"; }
          ?>	
				<fieldset>
                    <legend>

                      <span>

                        <!-- <a href="assignsite.php?id=<?php echo $id; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Assign Sites</a> -->
                       <!-- <a href="assigntovendor.php?id=<?php echo $id; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Assign To Vendor</a> -->
                        <?php
                          $mnid = $_GET['id'];
                          $mnp = mysqli_query($con,"SELECT * FROM prj_manpower WHERE prj_id = '$mnid' ");
                          $ftch_mnp = mysqli_num_rows($mnp);

                        ?>
                       <a href="assignmanpower.php?id=<?php echo $id; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;" <?php if($ftch_mnp > 0){echo 'disabled';} ?>>Assign Manpower</a>
                        <a href="mchinarytools.php?id=<?php echo $id; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Machinery/Tools</a>
                        <!--<a href="requisition.php?id=<?php echo $id; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Requisition Form</a>-->
                        <a href="bms_planning.php?id=<?php echo $id; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Billing Milestone Planning</a>
                        
                      </span><br>
                      <h5>
                        <b>Order info:-</b>
                      </h5>
                      
                    </legend>	
				        <div class="container">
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
                                          echo date('d-m-Y',strtotime($fetch->loa_date));
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">  
                                    <div class="form-group">
                                        <label for="loa_date">Unit Cost: </label>
                                        <?php 
                                          $untc = $fetch->untc;
                                           echo"<b>Rs. " .number_format($untc)."</b>";
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">  
                                  <div class="form-group">
                                      <label for="award_value">Award Value: </label>
                                      <?php echo"<b>Rs. " .number_format($fetch->award_value)."</b>"; ?>
                                  </div>
                                </div>
                            </div>

                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                  <div class="form-group">
                                    <label for="received_date">Received Date: </label>
                                    <?php
                                      $date = $fetch->received_date; 
                                      echo date('d-m-Y', strtotime($fetch->received_date));  
                                    ?>
                                  </div>
                                </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="close_date">Closure Date: </label>
                                  <?php
                                    $cdate = $fetch->close_date;
                                    echo date('d-m-Y', strtotime($fetch->close_date)); 
                                  ?>
                                </div>
                              </div>
                              
                              <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="project_name">Project Name: </label>
                                    <b><?php echo $fetch->pname; ?></b>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="subprj">Sub Project: </label>
                                  <?php echo $fetch->spname; ?>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="client_name">Client Name: </label>
                                  <?php 
                                    $ntq = mysqli_query($con,"SELECT * FROM fin_customers WHERE id = '$fetch->client_name' ");
                                    $ft_qt = mysqli_fetch_object($ntq);
                                    if(isset($ft_qt->companynm)){
                                      echo $ft_qt->companynm; 
                                    }else{
                                      echo '';
                                    }
                                  ?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="client_mail">Client Mail-ID: </label>
                                  <?php
                                    if(isset($ft_qt->cusmail)){
                                      echo $ft_qt->cusmail; 
                                    }else{
                                      echo '';
                                    }
                                  ?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="client_contact">Client Phone No: </label>
                                  <?php
                                    if(isset($ft_qt->mobileno)){
                                      echo $ft_qt->mobileno; 
                                    }else{
                                      echo '';
                                    }
                                  ?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="client_gst">Client GSTIN No: </label>
                                  <?php
                                    if(isset($ft_qt->gstin)){
                                      echo $ft_qt->gstin; 
                                    }else{
                                      echo '';
                                    }
                                  ?>
                                </div>
                              </div>
                              
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="client_pan">Client PAN No: </label>
                                  <?php
                                    if(isset($ft_qt->pan)){
                                      echo $ft_qt->pan;
                                    }else{
                                      echo '';
                                    }
                                  ?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="client_address">Client Address: </label>
                                  <?php
                                    if(isset($ft_qt->biladd)){
                                      echo $ft_qt->biladd; 
                                    }else{
                                      echo '';
                                    }
                                  ?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="billing_details">Billing Details  : </label>
                                  <?php
                                    if(isset($ft_qt->biladd)){
                                      echo $ft_qt->biladd;
                                    }else{
                                      echo '';
                                    }
                                  ?>
                                </div>
                              </div>
                            </div>            
                        </div>
				</fieldset>

        <script>
          $(document).ready(function(){
            $("#ordt").click(function(){
              $("#collapse17").toggle();
              $("#collapse1,#collapse22,#collapse2,#collapse4,#collapse44,#collapse5,#collapse6,#collapse8,#collapse10").hide();
            });
            $("#bomt").click(function(){
              $("#collapse1").toggle();
              $("#collapse17,#collapse22,#collapse2,#collapse4,#collapse44,#collapse5,#collapse6,#collapse8,#collapse10").hide();
            });
            $("#bmst").click(function(){
              $("#collapse22").toggle();
              $("#collapse1,#collapse17,#collapse2,#collapse4,#collapse44,#collapse5,#collapse6,#collapse8,#collapse10").hide();
            });
            $("#vndt").click(function(){
              $("#collapse2").toggle();
              $("#collapse1,#collapse22,#collapse17,#collapse4,#collapse44,#collapse5,#collapse6,#collapse8,#collapse10").hide();
            });
            $("#mnpt").click(function(){
              $("#collapse4").toggle();
              $("#collapse1,#collapse22,#collapse2,#collapse17,#collapse44,#collapse5,#collapse6,#collapse8,#collapse10").hide();
            });
            $("#mcht").click(function(){
              $("#collapse44").toggle();
              $("#collapse1,#collapse22,#collapse2,#collapse4,#collapse17,#collapse5,#collapse6,#collapse8,#collapse10").hide();
            });
            $("#sitet").click(function(){
              $("#collapse5").toggle();
              $("#collapse1,#collapse22,#collapse2,#collapse4,#collapse44,#collapse17,#collapse6,#collapse8,#collapse10").hide();
            });
            $("#reqt").click(function(){
              $("#collapse6").toggle();
              $("#collapse1,#collapse22,#collapse2,#collapse4,#collapse44,#collapse5,#collapse17,#collapse8,#collapse10").hide();
            });
            $("#mtist").click(function(){
              $("#collapse8").toggle();
              $("#collapse1,#collapse22,#collapse2,#collapse4,#collapse44,#collapse5,#collapse6,#collapse17,#collapse10").hide();
            });
            $("#cst").click(function(){
              $("#collapse10").toggle();
              $("#collapse1,#collapse22,#collapse2,#collapse4,#collapse44,#collapse5,#collapse6,#collapse8,#collapse17").hide();
            });
          });
        </script>

        <div class="col-lg-12" style="margin-top: 20px;">
          <button id="ordt" class="focus">ORDER DETAILS</button>
          <button id="bomt" class="focus">BOM DETAILS</button>
          <button id="bmst" class="focus">BMS DETAILS</button>
          <button id="vndt" class="focus">VENDOR DETAILS</button>
          <button id="mnpt" class="focus">MANPOWER DETAILS</button>
          <button id="mcht" class="focus">MACHINE DETAILS</button>
          <!-- <button id="sitet" class="focus">SITE DETAILS</button> -->
          <button id="reqt" class="focus">REQUISITION DETAILS</button>
          <button id="mtist" class="focus">MATERIAL ISSUE DETAILS</button>
          <button id="cst" class="focus">CONSUMPTION DETAILS</button>
        </div>

        <div class="accordion" style="margin-top: 80px;">
          <div id="collapse17" style="display: none;">
            <fieldset>
                    <legend><h5><b>Order Details info:-</b></h5></legend>

                    <!-- <div id="wrap"> -->
                      <table class="table table-bordered table-hover">
                      <thead>
                        <tr>
                          <th>Sl. No</th>
                          <th>Sub Project Name</th>
                          <th>District</th>
                          <th>Block</th>
                          <th>Gramapanchayat</th>
                          <th>Village</th>
                          <th>Habitat</th>
                          <th>Quantity</th>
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
                                <td><?php echo $fetchs->spname; ?></td>
                                <td><?php echo $fetchs->distname; ?></td>
                                <td><?php echo $fetchs->blockname; ?></td>
                                <td><?php echo $fetchs->gpname; ?></td>
                                <td><?php echo $fetchs->villagename; ?></td>
                                <td><?php echo $fetchs->habitatname; ?></td>
                                <td><?php echo $fetchs->qty; ?></td>
                              </tr>
                            </tbody>
                        <?php
                          $i++; 
                          } ?>

                                <tr>
                                  <td colspan="7"><b>Total Quantity</b></td>
                                  <td colspan="1">
                                    <?php
                                    $prj = $_GET['id'];
                                      $results= mysqli_query($con,"SELECT SUM(x.qty) AS totalqty FROM prj_order_add x, `prj_order` y WHERE y.`id` = $prj AND x.`unique_id` = y.`unique_id`");
                                      $rowbase = mysqli_fetch_assoc($results); 
                                      $sums = $rowbase['totalqty'];
                                    ?>
                                      <h5><b></b><?php echo $sums." Nos"; ?></h5>
                                  </td>
                                  
                                </tr>
                    
                    </table>
                    <!-- </div> -->
        </fieldset>
          </div>
        </div>
				
				<br><br>

        <div class="accordion">
          <!-- <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse1" style="color: brown; text-decoration: none;"><h5>BILL OF MATERIAL DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a>
              
            </legend>
          </fieldset> -->

          <?php 
          $gid = $_GET['id'];
        $ft_arch = mysqli_query($con,"SELECT * FROM `prj_bill_material`  WHERE project_name='$gid'");
        $ftunq = mysqli_fetch_object($ft_arch);

      
         $arch = mysqli_query($con,"SELECT * FROM prj_material_info WHERE unique_id = '$ftunq->unique_id' AND aprv_status = '1'");
        $cnt_arch = mysqli_num_rows($arch);
          if($cnt_arch>0){
          ?>
          <div id="collapse1" style="display: none;">
                <fieldset>


              <legend><h5><b>Material Details info:-</b></h5></legend>
            <?php
              $gid = $_GET['id'];
              $pst = mysqli_query($con,"SELECT `purchase_status`,`first_aprv_status`,`tender_file`, `second_aprv_status` FROM `prj_bill_material` WHERE project_name = $gid ");
              $fpst = mysqli_fetch_object($pst);
              if(isset($fpst->purchase_status)){$fpt = $fpst->purchase_status;}else{$fpt = '';}
              if(isset($fpst->first_aprv_status)){$fapv = $fpst->first_aprv_status;}else{$fapv = '';}
              if(isset($fpst->second_aprv_status)){$sapv = $fpst->second_aprv_status;}else{$sapv = '';}
              
            ?>
            <b>Attachment From Tender :</b> 
            <a href="dwnld_tndr_doc.php?download_file=<?php echo $fpst->tender_file; ?>">
              <?php if(isset($fpst->tender_file)){echo $fpst->tender_file; } ?>
            </a>
            

            <span>             
              <!--<a href="bill_material.php?mat_id=<?php echo $fetch->mat_id; ?>" style="text-decoration:none; float: right;" class="btn btn-warning btn-xs"><b>EDIT BOM</b></a>-->
              
            </span>
            
              <!-- <tr>
                <td colspan="6">
                  <select id='filterText' style='display:inline-block;width: 160px;border: 1px solid brown;' onchange='filterText()' class="form-control">
                    <option disabled selected>Select BMS</option>
                    <?php   
                      $prid = $_GET['id'];
                      $new_test = mysqli_query($con,"SELECT a.sub_bms, x.*,y.`material_name`,z.supplier_name FROM `prj_material_info` x, `prj_material` y, `prj_supplier` z, `prj_sub_bms` a WHERE x.project_id= $prid AND x.material_name = y.id AND x.supplier = z.id AND x.sub_work = a.id AND x.status='1' AND x.update_status='1'  AND x.aprv_status='1' GROUP BY(a.sub_bms) ");
                    ?>
                    <?php while ($rows = mysqli_fetch_object($new_test)) {
                        echo "<option value='" . $rows->sub_bms ."'>" . $rows->sub_bms."</option>";
                       }?>
                    <option value="all">All</option>
                  </select>
                </td>
              </tr> -->

                      <table class="table table-bordered table-hover" style="margin-top: 20px;">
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
                            <th>More Details</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          $prid = $_GET['id'];
                          $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name`,z.`supplier_name`,a.`sub_bms` FROM `prj_material_info` x, `prj_material` y, `prj_supplier` z, `prj_sub_bms` a, `prj_bill_material` b WHERE b.`project_name` = $prid AND b.`unique_id` = x.`unique_id` AND x.`material_name` = y.`id` AND x.`supplier` = z.`id` AND x.`sub_work` = a.`id` AND x.`status`='1' AND x.aprv_status='1'");

                          $i = 1;

                          while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                              
                              <!-- <tbody> -->
                                <tr class="content">
                                  <td><?php echo $i; ?></td>
                                  <td><?php if (isset($fetchs->material_name)) { echo $fetchs->material_name; } ?></td>
                                  <td><?php if (isset($fetchs->supplier_name)) { echo $fetchs->supplier_name; } ?></td>
                                  <td><?php echo $fetchs->uom; ?></td>
                                  <td><?php echo $fetchs->qty; ?></td>
                                  <td><?php echo $fetchs->sub_bms; ?></td>
                                  <td><?php echo "<b>Rs. " .number_format($fetchs->per_pc)."</b>"; ?></td>
                                  <td><?php echo "<b>Rs. " .number_format($fetchs->total_pc). "</b>"; ?></td>
                                  <td><?php echo $fetchs->gst_percent; ?> %</td>
                                  <td><?php echo "<b>Rs. " .number_format($fetchs->gst_value). "</b>"; ?></td>
                                  <td><?php echo "<b>Rs. " .number_format($fetchs->total_amount). "</b>"; ?></td>
                                  
                                  <td>
                                    <div class="accordion">
                                      <a data-toggle="collapse" data-parent="#accordion" href="#collapse6-<?php echo $i;?>" style="text-decoration: none;">Click For More</a>
                                    </div>
                                  </td>
                                </tr>
                              <!-- </tbody> -->

                              <tr class="inner_content">
                                <td colspan='13'>
                                  <div id="collapse6-<?php echo $i;?>" class="panel-collapse collapse"><br>
                                      <div class="col-lg-6">
                                        <p><b>Tech Specs: </b> <?php echo $fetchs->tech_spec;?></p>
                                        <p><b>Tech Requirements: </b> <?php echo $fetchs->tech_req;?></p>
                                        <p><b>Consumption Type: </b> <?php echo $fetchs->consumption;?></p>
                                      </div>
                                      <div class="col-lg-6">
                                        <h5><b>Procurement Lead Time:  <?php echo $fetchs->process_time + $fetchs->process_time_to + $fetchs->transport_time ; ?> Days</b></h5>
                                        <p><b>Processing Time: </b> <?php echo $fetchs->process_time;?> Days</p>
                                        <p><b>Processing Time To: </b> <?php echo $fetchs->process_time_to;?> Days</p>
                                        <p><b>Transportation Time: </b> <?php echo $fetchs->transport_time;?> Days</p>
                                      </div>
                                  </div>
                                </td>
                              </tr>

                                <!-- <script>
                                  function filterText()
                                  {  
                                    var rex = new RegExp($('#filterText').val());
                                    //alert(rex);
                                    if(rex =="/all/"){
                                      clearFilter();
                                    }else{
                                      $('.content').hide();
                                      $('.inner_content').show();
                                      $('.content').filter(function(){
                                        return rex.test($(this).text());
                                      }).show();
                                    }
                                  }
                                  
                                  function clearFilter()
                                  {
                                    $('#filterText').val('');
                                    $('.content').show();
                                    $('.inner_content').show();
                                  }
                                </script> -->


                          <?php
                            $i++; 
                            } ?>

                            <?php
                              $pride = $_GET['id'];
                              $bmt = mysqli_query($con,"SELECT purchase_status,first_aprv_status,second_aprv_status FROM prj_bill_material WHERE project_name = $pride "); 
                              $fbmt = mysqli_fetch_object($bmt);
                              if(isset($fbmt->purchase_status)){$pur_st = $fbmt->purchase_status;}else{$pur_st = '';} 
                              if(isset($fbmt->first_aprv_status)){$apv_st = $fbmt->first_aprv_status;}else{$apv_st = '';}
                              if(isset($fbmt->second_aprv_status)){$sapv_st = $fbmt->second_aprv_status;}else{$sapv_st = '';}
                            ?>

                                <tr>
                                  <td colspan="7"><b>Total Material Cost</b></td>
                                  <td colspan="1">
                                    <?php
                                      $results= mysqli_query($con,"SELECT SUM(total_pc) AS totalbasic FROM prj_material_info WHERE `project_id`=$prid");
                                      $rowbase = mysqli_fetch_object($results);
                                      $sums = $rowbase->totalbasic;
                                    ?>
                                      <h5><b></b><?php if(isset($sums)){ echo "<b>Rs. " . number_format($sums). "<b>"; }else{echo '0';} ?></h5>
                                  </td>
                                  <td colspan="1"></td>
                                  <td colspan="1">
                                    <?php
                                      $results= mysqli_query($con,"SELECT SUM(gst_value) AS gsttl FROM prj_material_info WHERE `project_id`=$prid");
                                      $rowbase = mysqli_fetch_assoc($results);
                                      $sums = $rowbase['gsttl'];
                                    ?>
                                      <h5><b></b><?php if(isset($sums)){ echo "<b>Rs. " . number_format($sums). "<b>" ; }else{echo '0';} ?></h5>
                                  </td>
                                  <td colspan="1">
                                    <?php
                                      $resultmat= mysqli_query($con,"SELECT SUM(total_amount) AS total FROM prj_material_info WHERE `project_id`=$prid ");
                                      $rowto = mysqli_fetch_assoc($resultmat); 
                                      $sumtotalm = $rowto['total'];
                                    ?>
                                      <h5><b></b><?php if(isset($sumtotalm)){ echo "<b>Rs. " .number_format($sumtotalm). "</b>" ; }else{echo '0';} ?></h5>
                                  </td>
                                  <td colspan="2"></td>
                                </tr>
                      
                      </table>


          </fieldset>

          <fieldset>
            <legend><h5><b>Labour Expenses</b></h5></legend>

            <?php   

                          
                $prid = $_GET['id'];
                $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`sub_bms`, z.* FROM `prj_bom_labour` x, `prj_sub_bms` y, `prj_bill_material` z WHERE z.`project_name` = $prid AND x.`unique_id`= z.`unique_id` AND x.`sub_work_lbr` = y.`id` AND x.`status`='1'    GROUP BY y.`sub_bms` ");
                $i = 1;
                  // $fetchs = mysqli_fetch_object($sql_fetchs);

                while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
            
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>Billing Milestone</th>
                  <th>Sl. No</th>
                  <th>Vendor Work</th>
                  <th>UOM</th>
                  <th>Quantity</th>
                  <th>Rate</th>
                  <th>Total Cost</th>
                  <th>Percentage</th>
                </tr>
              </thead>

              
                              
                  <tbody>

                    <?php

                      $sql_fetch1 = mysqli_query($con,"SELECT x.*,y.`sub_bms` FROM `prj_bom_labour` x, `prj_sub_bms` y WHERE x.`project_id`= $prid AND x.`sub_work_lbr` = y.`id` AND x.`status`='1' AND x.`sub_work_lbr` = '$fetchs->sub_work_lbr' "); 

                      $cntu = mysqli_num_rows($sql_fetch1);
                      
                    ?>

                    <td rowspan="<?php echo $cntu+1; ?>" style="background: lightgreen;font-weight: bold;">
                      <?php if (isset($fetchs->sub_bms)) { echo $fetchs->sub_bms; } ?>
                    </td>

                    <?php
                      $jk = 1;
                      while ($fetchs1 = mysqli_fetch_object($sql_fetch1)) {
                    ?>

                    <tr>
                      <td><?php echo $jk; ?></td>
                      <td><?php if (isset($fetchs1->work)) { echo $fetchs1->work; } ?></td>
                      <td><?php if (isset($fetchs1->vendor_uom)) { echo $fetchs1->vendor_uom; } ?></td>
                      <td><?php echo $fetchs1->vendor_qty." Nos"; ?></td>
                      <td><?php echo "Rs. ".$fetchs1->vendor_rate; ?></td>
                      <td><?php echo "Rs. ".$fetchs1->vendor_total; ?></td>
                      <td>
                        <?php
                          $sql_fetchmx = mysqli_query($con,"SELECT *, SUM(vendor_total) as ttv FROM `prj_bom_labour`  WHERE `unique_id` = '$fetchs1->unique_id' AND sub_work_lbr = '$fetchs1->sub_work_lbr'");
                          $ftmx = mysqli_fetch_object($sql_fetchmx);
                          $str = $ftmx->ttv;
                          $ttl = $fetchs1->vendor_total;

                          $prct = round(($ttl/$str)*100,3);
                          echo $prct;

                           //if (isset($fetchs1->vendor_prcnt)) { echo $fetchs1->vendor_prcnt; }  
                        ?>
                      </td>
                    </tr>
                  <?php $jk++; } ?>
                  </tbody>
                
                <tr>
                  <td><b>Total</b></td>
                  <td colspan="5"></td>
                  <td>
                    <?php
                      $resultmat= mysqli_query($con,"SELECT SUM(vendor_total) AS totalvndr FROM prj_bom_labour WHERE `project_id`=$prid AND sub_work_lbr = '$fetchs->sub_work_lbr' ");
                      $rowto = mysqli_fetch_object($resultmat); 
                      if(isset($rowto->totalvndr)){$sumtotalv = $rowto->totalvndr;}else{$sumtotalv = '0';}
                    ?>
                      <h5><b></b><?php echo "<b>Rs. " .number_format($sumtotalv). "</b>" ?></h5>
                  </td>
                </tr>
              </table>

              <?php $i++;} ?>

          </fieldset>

          <fieldset>
            <legend><h5><b>Deduction Details</b></h5></legend>
            
            <table class="table table-bordered table-hover">
              <?php
                $proid = $_GET['id'];
                $sql_fetchd = mysqli_query($con,"SELECT x.* FROM `prj_bom_deduction` x, `prj_bill_material` z WHERE z.`project_name` = $proid AND x.`unique_id` = z.`unique_id` AND x.`status` ='1'");
                $fetchd = mysqli_fetch_object($sql_fetchd);
              ?>
              <tr>
                <td><b>Total Cost (Material + Labour)</b></td>
                <td></td>
                <td>
                  <?php
                    $resultmat1= mysqli_query($con,"SELECT SUM(vendor_total) AS totalvndr FROM prj_bom_labour WHERE `project_id`=$prid ");
                      $rowto1 = mysqli_fetch_object($resultmat1); 
                      if(isset($rowto1->totalvndr)){$sumtotalv1 = $rowto1->totalvndr;}else{$sumtotalv1 = '0';}
                    $ttlcst = $sumtotalv1+$sumtotalm;
                    if(isset($ttlcst)){echo "<b>Rs. " .number_format($ttlcst). "</b>" ;}else{echo '0';}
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
                    if(isset($allcst)){ echo "<b>Rs." .number_format($allcst)."</b>"; }else{echo '0';}
                  ?>
                </h4>
              </div>
            </div>
          </fieldset>

          
            </div>

        </div>
        <?php 
          }
        ?>
        <div class="accordion" style="margin-top: 10px;">
          <!-- <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse22" style="color: brown; text-decoration: none;"><h5>BILLING MILESTONE DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a>
               
            </legend>
          </fieldset> -->
          <div id="collapse22" style="display: none;">
            <fieldset>
              <?php $prid = $_GET['id'];
                $sql_fetchs = mysqli_query($con,"SELECT y.*, z.`sub_bms` FROM `prj_bms_plan` x, `prj_bms_work` y, `prj_sub_bms` z WHERE x.`project_id`= $prid AND x.`unique_id` = y.`unique_id` AND y.`bms_start` = z.`id` AND x.`status`='1'");
                $numchk=mysqli_num_rows($sql_fetchs);
                if($numchk>0)
                {
                 ?>
            <span>
                <a href="bms_planning.php?bms_id=<?php echo $fetch->mat_id; ?>" style="text-decoration:none; float: right;" class="btn btn-warning btn-xs"><b>EDIT BILLING MILESTONE DETAILS</b></a>
              </span>
            <?php } ?>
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
                          
                
                $i = 1;
                  // $fetchs = mysqli_fetch_object($sql_fetchs);

                while ($fetchs = mysqli_fetch_object($sql_fetchs)) {?>
                              
                  <tbody>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php if (isset($fetchs->sub_bms)) { echo $fetchs->sub_bms; } ?></td>
                      <td><?php if (isset($fetchs->sequence)) { echo $fetchs->sequence; } ?></td>
                      <td>
                         <?php
                          $nxt = $fetchs->bms_next;
                          //echo $nxt;
                          if($nxt == '0'){
                            echo "";
                          }else{
                            $sql1 = mysqli_query($con,"SELECT y.`sub_bms` FROM `prj_bms_work` x, `prj_sub_bms` y WHERE y.`id` = $nxt ");
                            $ftch1 = mysqli_fetch_object($sql1);
                            echo $ftch1->sub_bms;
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

                $sql_fetchbl = mysqli_query($con,"SELECT y.*, z.`sub_bms` FROM `prj_bms_plan` x, `prj_bms_bill` y, `prj_sub_bms` z WHERE x.`project_id`= $prid AND x.`unique_id` = y.`unique_id` AND y.`bms_billing` = z.`id` AND x.`status`='1'");
                $i = 1;
                  // $fetchs = mysqli_fetch_object($sql_fetchs);

                while ($fetchbl = mysqli_fetch_object($sql_fetchbl)) { ?>
                              
                  <tbody>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $fetchbl->sub_bms;  ?></td>
                      <td><?php echo $fetchbl->mtrl_value; ?></td>
                      <td><?php echo $fetchbl->work_value; ?></td>
                      <td><?php echo $fetchbl->work_durtn; ?></td>
                      <td><?php echo $fetchbl->dept_billing_value; ?></td>
                      <td><?php echo $fetchbl->billing_desc; ?></td>
                      <td><?php echo $fetchbl->ttl_amnt; ?></td>
                      <td><?php echo $fetchbl->bill_pln_dt; ?></td>
                    </tr>
                  </tbody>
                <?php $i++; } ?>
              </table>
          </fieldset>
          </div>
        </div>

        <div class="accordion" style="margin-top: 10px;">
          <!-- <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse2" style="color: brown; text-decoration: none;"><h5>VENDOR DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a>
               
            </legend>
          </fieldset> -->
          <div id="collapse2" style="display: none;">
            <fieldset>
                      <legend><h5><b>Assigned Vendor Details:-</b></h5></legend>
                      <span>
                        
                      </span>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Vendor Name</th>
                           <!--  <th>Quantity</th> -->
                            <th>Assigned No of Sites</th>
                            <th>All Details Of a Vendor</th>
                            <th>Operation</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          $sql_fetchs = mysqli_query($con,"SELECT DISTINCT b.`vendor_name` as `v_name`, a.`vendor_id` FROM `prj_vendor_assign` a, `prj_vendor` b WHERE a.`vendor_id`=b.`id` AND a.`project_id`= $id GROUP BY b.`vendor_name`");

                          $i = 1;

                          while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
								            $vendor_id = $fetchs->vendor_id;
                            //$unq = $fetchs->unique_id;
								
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
                                  <td>
                                    <a href="assigntovendor.php?ven_id=<?php echo $vendor_id; ?>&project_id=<?php echo $_GET['id']; ?>" style="text-decoration:none; float: right;" class="btn btn-warning btn-xs"><b>EDIT VENDOR ASSIGN</b></a>
                                  </td> 
                                </tr>
                              </tbody>

              
              <tr>
                <td colspan='5'>
                  <div id="collapse13-<?php echo $i;?>" class="panel-collapse collapse"><br>
                      
                      <div class="col-lg-6">
                        <b style="text-decoration: underline;">Assigned Sites: </b>
                        </div>
                      
                        <table class="table table-bordered fxtbl" style="margin-top: 15px;">
                            <thead> 
                                <tr>  
                                  <td>Sl.No</td>
                                  <td>District</td>
                                  <td>Block</td>
                                  <td>Gramapanchayat</td>
                                  <td>Village</td>
                                  <td>Site name</td>
                                  <td>Billing Milestone</td>
                                  <td>No of Units assigned</td>
                                </tr>
                            </thead> 

                            
                        <?php
                          
                          $sitev = mysqli_query($con, "SELECT x.`distname`, y.`blockname`,z.`gpname`,a.`villagename`,b.`habitat`,b.`unique_id` FROM `prj_vndr_all_assign` b, `prj_district` x, `prj_block` y, `prj_gpanchayat` z, `prj_village` a, `prj_vendor_assign` c WHERE c.`project_id` = $id AND c.`vendor_id` = $vendor_id AND c.`unique_id`= b.`unique_id` AND b.`did` = x.`id` AND b.`bid` = y.`id` AND b.`gid` = z.`id` AND b.`vid` = a.`id` ");
                          $k = 1;
                          while($fetsite = mysqli_fetch_object($sitev)){
                        ?>
                              <tr>
                                <td><?php echo $k; ?></td>
                                <td><?php echo $fetsite->distname; ?></td>
                                <td><?php echo $fetsite->blockname; ?></td>
                                <td><?php echo $fetsite->gpname; ?></td>
                                <td><?php echo $fetsite->villagename; ?></td>
                                <td><?php echo $fetsite->habitat; ?></td>
                                <td>
                                  <?php
                                    $srt_qry = mysqli_query($con,"SELECT y.`sub_bms` FROM `prj_vndr_bms_assign` x, `prj_sub_bms` y WHERE x.`unique_id` = '$fetsite->unique_id' AND x.`habitat` = '$fetsite->habitat' AND x.`bms` = y.`id` ");
                                    while($ftch_srt = mysqli_fetch_object($srt_qry)){
                                      echo "<li>" .$ftch_srt->sub_bms."</li>";
                                    }
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    $srt_qry1 = mysqli_query($con,"SELECT qty FROM prj_vndr_bms_assign WHERE unique_id = '$fetsite->unique_id' AND habitat = '$fetsite->habitat' ");
                                    while($ftch_srt1 = mysqli_fetch_object($srt_qry1)){
                                      echo "<li>" .$ftch_srt1->qty."</li>";
                                    }
                                  ?>
                                </td>
                              </tr>

                        <?php $k++; }  ?>
                            
                        </table>
                        
                      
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
                <td colspan='5'>
  						    <div id="collapse3-<?php echo $i;?>" class="panel-collapse collapse"><br>
                      <div class="col-lg-6">
                        <p><b>Name: </b> <?php echo $fetchv->vendor_name;?></p>
                        <p><b>Contact No: </b> <?php echo $fetchv->vendor_contact;?></p>
                        <p><b>Alt Contact No: </b> <?php echo $fetchv->vendor_altno;?></p>
                        <p><b>Address: </b> <?php echo $fetchv->vendor_address;?></p>
                        <p><b>PAN No: </b> <?php echo $fetchv->vendor_pan;?></p>
                        <p><b>Bank Name, Branch: </b> <?php echo $fetchv->vendor_bank;?></p>
                        <p><b>Account No: </b> <?php echo $fetchv->vendor_account;?></p>
                        <p><b>IFSC Code: </b> <?php echo $fetchv->vendor_ifsc;?></p>
                      </div>
                      <div class="col-lg-6">
                        <p><b>No of Skilled Labour: </b> <?php echo $fetchv->skilled_labour;?> Nos</p>
                        <p><b>No of Unskilled Labour: </b> <?php echo $fetchv->unskilled_labour;?> Nos</p>
                        <p><b>No of Electrician: </b> <?php echo $fetchv->electrician;?> Nos</p>
                        <p><b>No of Plumber: </b> <?php echo $fetchv->plumber;?> Nos</p>
                        <p><b>No of Mason: </b> <?php echo $fetchv->mason;?> Nos</p>
                        <p><b>Vendor Engaged in: </b> <?php echo $fetchv->vendor_engaged;?></p>
                        <p><b>Vendor Distance from Site: </b> <?php echo $fetchv->vendor_distance;?> Kms</p>
                        <p><b>Terms and Conditions: </b> <?php echo $fetchv->vendor_tnc;?></p>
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
          <!-- <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse4" style="color: brown; text-decoration: none;"><h5>MANPOWER DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a>
              
            </legend>
          </fieldset> -->
          <div id="collapse4" style="display: none;">
            
            <fieldset>
                      <legend><h5><b>Assigned Manpower Details:-</b></h5></legend>
                      <span>
                <?php
                  $pr_id = $_GET['id'];
                  $mnpwr = mysqli_query($con,"SELECT `unique_id` FROM `prj_manpower` WHERE `prj_id` = $pr_id ");
                  $ftchmnpwr = mysqli_fetch_object($mnpwr); 

                  $qr = mysqli_query($con,"SELECT * FROM prj_manpower WHERE prj_id = $pr_id ");
                  $cntr = mysqli_num_rows($qr);

                  if($cntr > 0){
                ?>
                <a href="assignmanpower.php?pid=<?php echo $pr_id; ?>&unique_id=<?php echo $ftchmnpwr->unique_id; ?>" style="text-decoration:none; float: right;" class="btn btn-warning btn-xs"><b>EDIT MANPOWER ASSIGN</b></a>
              <?php } ?>
              </span>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>District</th>
                            <th>Block</th>
                            <th>Gramapanchayat</th>
                            <th>Village</th>
                            <th>Habitat</th>
                            <th>Supervisor Assign</th>
                          </tr>
                        </thead>

                        <?php   
                          $prid = $_GET['id'];
                          $sql_fetchm = mysqli_query($con,"SELECT x.`habitat`, x.`sprv_assign`, y.`distname`, z.`blockname`, a.`gpname`, b.`villagename` FROM `prj_manpower_person_assign` x, `prj_district` y, `prj_block` z, `prj_gpanchayat` a, `prj_village` b, `prj_manpower` d WHERE d.`prj_id`= $prid AND d.`unique_id` = x.`unique_id` AND x.`did` = y.`id` AND x.`bid` = z.`id` AND x.`gid` = a.`id` AND x.`vid` = b.`id`");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->distname)){ 
                                        echo $fetchm->distname; 
                                    } ?>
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
                                  <td>
                                    <?php if (isset($fetchm->habitat)) { 
                                      echo $fetchm->habitat; } 
                                    ?>
                                  </td>
                                  
                                  <td>
                                    <?php
                                      $spr  = $fetchm->sprv_assign;
                                      $exp = explode(",",$spr);
                                      $cn  = count($exp);

                                      for($ic=0;$ic<$cn;$ic++){ 
                                        $ft = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id = '$exp[$ic]' ");
                                        $nf = mysqli_fetch_object($ft);
                                        if(isset($nf)){
                                          $ss = $nf->fullname;
                                          if(isset($ss)){
                                            echo $ss.", ";
                                          }
                                        }
                                      }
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
                                  $sql_fetchm = mysqli_query($con,"SELECT DISTINCT y.fullname FROM `prj_manpower` x, `mstr_emp` y WHERE x.`prj_id`= $prid AND x.project_manager = y.id");
                               
                                  while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                                  <h5> <?php if (isset($fetchm->fullname)) { echo $fetchm->fullname; } ?></h5>
                                <?php } ?>
                              </div>
                                
                              <div class="col-lg-4">
                                <h5><b>Project Co-ordinator :</b></h5>
                                <?php
                                  $sql_fetchname = mysqli_query($con,"SELECT DISTINCT y.fullname FROM `prj_manpower` x, `mstr_emp` y WHERE x.`prj_id`= $prid AND x.project_crdntr = y.id");
                                  while($vname = mysqli_fetch_object($sql_fetchname)){
                                ?>
                                <h5><?php if (isset($vname->fullname)) { echo $vname->fullname; } ?></h5>
                              <?php } ?>
                              </div>

                              <div class="col-lg-4">
                                <h5><b>Site Employee :</b></h5>
                                <?php
                                  $sql_fetchname = mysqli_query($con,"SELECT DISTINCT y.fullname FROM `prj_manpower` x, `mstr_emp` y WHERE x.`prj_id`= $prid AND x.site_empl = y.id");
                                  while($vname = mysqli_fetch_object($sql_fetchname)){
                                ?>
                                <h5><?php if (isset($vname->fullname)) { echo $vname->fullname; } ?></h5>
                              <?php } ?>
                              </div>
                            </div><br>
                        </fieldset>
        </div>
        </div>
		
		   <div class="accordion">
           <!-- <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse44" style="color: brown; text-decoration: none;"><h5>MACHINE AND TOOLS <span><i class="fa fa-arrow-down"></i></span></h5></a>
              
            </legend>
          </fieldset> -->
          <div id="collapse44" style="display: none;">
            
            <fieldset>
                      <legend><h5><b>Tools Details :-</b></h5></legend>
                      <span>
                <?php
                  $pr_id = $_GET['id'];
                ?>
                <a href="mchinarytools.php?mid=<?php echo $pr_id; ?>" style="text-decoration:none; float: right;" class="btn btn-warning btn-xs"><b>EDIT MACHINE AND TOOLS</b></a>
              </span>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr>
                          <th>SL No.</th>
                          <th>TYPE</th>
                          <th>USED for BM(work)</th>
                          <th>MACHINARY (or) TOOLS NAME</th>
                          <th>MACHINARY (or) TOOLS SPECS</th>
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
            							$usedbms = getDtls($con , 'sub_bms' , 'prj_sub_bms' , 'id' , $usedbm);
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
        </div>

        

        <div class="accordion">
          <!-- <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse6" style="color: brown; text-decoration: none;"><h5>REQUISITION DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a>
            </legend>
          </fieldset> -->
          <div id="collapse6" style="display: none;">
            <fieldset>
                      <legend><h5><b>Requisition Details:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Reqn Type</th>
                            <th>Req No</th>
                            <th>Req Date</th>
                            <th>Placed By</th>
                            <th>Sub Work</th>
                            <th>More Details</th>
                            <th>Operation</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          $sql_fetchm = mysqli_query($con,"SELECT x.*,z.`sub_bms`,b.`fullname` FROM `prj_requisition` x, `prj_sub_bms` z, `mstr_emp` b, `prj_req_approval` d WHERE x.`project_name`= $id AND x.`unique_id` = d.`unique_id` AND d.`approve` = '1' AND x.`sub_work` = z.`id` AND x.`req_person` = b.`id` AND x.`status`='1'");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { 
                              $req_no = $fetchm->reqno;?>
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->req_type)){ 
                                        echo $fetchm->req_type; 
                                    } ?>
                                  </td>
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
                                      $place = mysqli_query($con, "SELECT b.`fullname` FROM `prj_requisition` a, `mstr_emp` b WHERE a.`project_name`= $id AND a.`placed_by` = b.`id` AND a.`status` = '1' ");
                                      $placeby = mysqli_fetch_object($place);

                                      echo $placeby->fullname;
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->sub_bms)) { 
                                      echo $fetchm->sub_bms; } 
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
                    <b>Site Name: </b>
                    <?php
                      $st = mysqli_query($con,"SELECT DISTINCT `site_name` FROM `prj_requisition_sites` WHERE unique_id = $fetchm->unique_id ");
                      $ko = 1;
                      while($ftcst = mysqli_fetch_object($st)){
                        echo $ko.") " . $ftcst->site_name;
                        echo "&nbsp";
                        $ko++;
                      }

                    ?>
                      <table class="table table-bordered table-hover" style="margin-top: 10px;">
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
                            $sql_fetchs = mysqli_query($con,"SELECT x.*,y.material_name, SUM(x.final_qty) as fnl, SUM(x.total_amnt) as tlamt, SUM(x.total_gst) as tlgst, SUM(x.total_value) as tlvlu FROM `prj_requisition` z, `prj_requisition_bom` x, `prj_material` y WHERE z.`project_name` = $pr_ide AND x.`unique_id` = z.`unique_id` AND x.`material_name` = y.`id` AND x.`status`='1' AND z.reqno = $req_no GROUP BY(x.material_name)");

                            $po = 1;
                            // $fetchs = mysqli_fetch_object($sql_fetchs);
                            while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                                <tbody>
                                  <tr>
                                    <td><?php echo $po; ?></td>
                                    <td><?php echo $fetchs->material_name; ?></td>
                                    <td><?php echo $fetchs->uom; ?></td>
                                    <td><?php echo $fetchs->specs; ?></td>
                                    <td><?php echo $fetchs->fnl.$fetchs->uom; ?></td>
                                    <td><?php echo $fetchs->unit_price; ?></td>
                                    <td><?php echo $fetchs->tlamt; ?></td>
                                    <td><?php echo $fetchs->gst." %"; ?></td>
                                    <td><?php echo $fetchs->tlgst; ?></td>
                                    <td><?php echo $fetchs->tlvlu; ?></td>
                                  </tr>
                                </tbody>
                            <?php
                              $po++; 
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
          <!-- <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse8" style="color: brown; text-decoration: none;"><h5>MATERIAL ISSUE DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a>
            </legend>
          </fieldset> -->
          <div id="collapse8" style="display: none;">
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
          <!-- <fieldset>
            <legend>
              <a data-toggle="collapse" data-parent="#accordion" href="#collapse10" style="color: brown; text-decoration: none;"><h5>CONSUMPTION REPORT DETAILS  <span><i class="fa fa-arrow-down"></i></span></h5></a> 
            </legend>
          </fieldset> -->
          <div id="collapse10" style="display: none;">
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
                              } 
                              ?>
                          </table>
                        </fieldset>

              
            </div>
          </div>
        </div>
							

              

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
