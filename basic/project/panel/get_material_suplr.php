<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>


   <!-- GODOWN SUPPLIER SEARCH -->

<?php if((isset($_POST['godown_id'])) && (!isset($_POST['to_dt']))){ ?>
<script>
  $(document).ready(function() {
    $('#proid').DataTable({
        dom: 'lBfrtip',
        scrollY: 300,
        //scrollX: true,
        buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL',exportOptions: {
                    columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8 ]
                }},
              {extend: 'print',
                  customize: function(win) {
                      $(win.document.body).addClass('white-bg');
                      $(win.document.body).css('font-size', '10px');
                      $(win.document.body).find('table')
                              .addClass('compact')
                              .css('font-size', 'inherit');
          }
            }
        ]
    });
  });
</script>
      <div class="col-lg-12">
        <div class="panel panel-default">
          <div class="panel-heading" style="height: 40px;">
            <div class="row">
              <div class="col-lg-12">
              <?php 
                  $godown_id = $_POST['godown_id'];
                  //$orgntn = $_POST['orgntn'];
              ?>
              <span style="float:right;">
              <form method="post" class="form-inline" action="downld_mterial_rcv_reprt.php?godown_id=<?php echo $godown_id ?>"> 
                  <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
              </form>
              </span>
              <span style="float:right;">
              <form method="post" class="form-inline" action="downld_mterial_rcv_reprt_xlxs.php?godown_id=<?php echo $godown_id;?>">
                  <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
              </form>
              
              </span> 
              </div>
            
            </div>
          </div>
      <!-- /.panel-heading -->
<?php 
$godown_id = $_POST['godown_id'];
$sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$godown_id'");
$row= mysqli_fetch_object($sql);

$ftqry = mysqli_query($con,"SELECT x.*, y.`fullname`, z.`supplier_name` FROM `prj_mrn` x, `mstr_emp` y, `prj_supplier` z WHERE x.`godwn_id` = '$godown_id' AND x.`createdby_id` = y.`id` AND x.`suplr_name_id`  = z.`id` ");
$ftqry_count=mysqli_num_rows($ftqry);
if($ftqry_count>10){
?>                      
<input type="hidden" name="no_of_row" id="no_of_row" value="<?php echo $ftqry_count;?>">
<?php }else{?>
<input type="hidden" name="no_of_row" id="no_of_row" value="1">
<?php }?>
          <div class="panel-body">
						<table class="table table-bordered" id="proid">
              <thead>
                <tr>
                  <th>SL. NO.</th>
                  <th>MRN NO</th>
                  <th>DATE</th>
                  <th>RECEIVED BY</th>
                  <th>SUPPLIER</th>
                  <th>TRANSPORTER</th>
                  <th>CONSIGNMENT NO</th>
                  <th>VEHICLE NO</th>
                  <th>TRANSIT NO</th>
                  <th>DETAILS</th>
                </tr>
              </thead>
              <tbody>

              <?php
                
                $i = 1;
                while ($fetch= mysqli_fetch_object($ftqry)) {

              ?>
                            
        
              <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->mrn_no; ?></td>
                <td><?php echo $fetch->mrn_dte; ?></td>
                <td><?php echo $fetch->fullname; ?></td>
                <td><?php echo $fetch->supplier_name; ?></td>
                <td>
                  <?php
                    $trnp = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE inv_no = '$fetch->inv_no' ");
                    $ftnp = mysqli_fetch_object($trnp);
                    echo $ftnp->transporter;
                  ?>
                </td>
                <td><?php echo $ftnp->consgnmnt_no; ?></td>
                <td><?php echo $ftnp->vehicle; ?></td>
                <td></td>
                <td>
                  <button type="button" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#myModal<?php echo $i; ?>" style="background-color: #b0a4b4;">
                    Click For More
                  </button>

                  <!-- The Modal -->
                  <div class="modal fade" id="myModal<?php echo $i; ?>" tabindex="-1"> 
                    <div class="modal-dialog" style="border: 3px solid black;border-radius: 10px;width: 820px;">
                      <div class="modal-content" style="width: 815px;">
                      
                        <!-- Modal Header -->
                        <div class="modal-header" style="text-align: center;">
                          <h4 class="modal-title"><b>MRN DETAILS</b></h4>
                          <h6 class="modal-title"><b>MRN NO - <?php echo $fetch->mrn_no; ?></b></h6>
                          <button type="button" class="close" data-dismiss="modal" style="margin-top: -30px !important;">&times;</button>
                        </div>
                        
                        <!-- Modal body -->
                        <div class="modal-body col-lg-12">
                          <div class="col-lg-6">
                            <b>Supplier Name:</b> <?php echo $fetch->supplier_name; ?><br>
                            <b>Godown Name:</b> <?php echo $row->inventory_name; ?><br>
                            <b>Received By:</b> <?php echo $fetch->fullname; ?><br>
                            <b>MRN Date:</b> <?php echo $fetch->mrn_dte; ?><br>
                            <b>Transporter:</b> <?php echo $ftnp->transporter; ?><br>
                            <b>Consignment No:</b> <?php echo $ftnp->consgnmnt_no; ?><br>
                            <b>Vehicle No:</b> <?php echo $ftnp->vehicle; ?><br>
                          </div>
                          <div class="col-lg-6" style="border:2px double darkgrey;">
                            <b>PO No: </b> 
                            <?php 
                              $po_qry = mysqli_query($con,"SELECT inv_no FROM prj_mrn WHERE mrn_no = '$fetch->mrn_no'  and godwn_id='$godown_id' ");
                              while($ft_po = mysqli_fetch_object($po_qry)){

                                $po_qry1 = mysqli_query($con,"SELECT y.`po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_po_material` y WHERE x.`inv_no` = '$ft_po->inv_no' AND x.`unique_id` = y.`unique_id` ");
                              
                                $ft_po1 = mysqli_fetch_object($po_qry1);
                                if(isset($ft_po1->po_no)){
                                  echo "<li>".$ft_po1->po_no."</li>";
                                }
                              } 
                            ?>
                          </div>
                          <table class="table table-bordered" style="margin-top: 160px;">
                            <thead>
                              <tr>
                                <th>Sl.No</th>
                                <th>Material</th>
                                <th>Qty</th>
                                <th>UOM</th>
                                <th>Material Received</th>
                                <th>Short/Excess Qty</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php
                                $mn_qry = mysqli_query($con,"SELECT id FROM prj_mrn WHERE mrn_no = '$fetch->mrn_no' and godwn_id='$godown_id'");
                                $j = 1;
                                while($ft_mn = mysqli_fetch_object($mn_qry)){
                                  $mt_qry = mysqli_query($con,"SELECT x.*, y.`material_name` FROM `prj_mrn_material_received` x, `prj_material` y WHERE x.`unique_id` = '$ft_mn->id' AND x.`mrn_matid` = y.`id` ");

                                while($ft_mt = mysqli_fetch_object($mt_qry)){
                              ?>
                              <tr>
                                <td><?php echo $j; ?></td>
                                <td><?php if(isset($ft_mt->material_name)){ echo $ft_mt->material_name; } ?></td>
                                <td><?php if(isset($ft_mt->mrn_qty_disp)){ echo $ft_mt->mrn_qty_disp; } ?></td>
                                <td><?php if(isset($ft_mt->mrn_uom)){ echo $ft_mt->mrn_uom; } ?></td>
                                <td><?php if(isset($ft_mt->mrn_qty_recv)){ echo $ft_mt->mrn_qty_recv; } ?></td>
                                <td><?php if(isset($ft_mt->shrt_excs)){ echo $ft_mt->shrt_excs; } ?></td>
                              </tr>
                              <?php
                              $j++;
                                }  } 
                              ?>
                            </tbody>
                          </table>
                        </div>
                  
                          <!-- Modal footer -->
                          <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                          </div>
                      </div>
                  </div>
                </div>
                </td>
              </tr>

              <?php $i++; } ?>

              </tbody>
            </table>
          </div>
        </div>
      </div>


<?php } ?>

 <!-- GODOWN VENDOR SEARCH -->

<?php if((isset($_POST['gdwn_vndr_id'])) && (!isset($_POST['to_dt_vndr']))){ ?>
<script>
  $(document).ready(function() {
   
    $('#proide').DataTable({
        dom: 'lBfrtip',
        scrollY: 300,
        //scrollX: true,
        buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL',exportOptions: {
                    columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8 ]
                }},
              {extend: 'print',
                  customize: function(win) {
                      $(win.document.body).addClass('white-bg');
                      $(win.document.body).css('font-size', '10px');
                      $(win.document.body).find('table')
                              .addClass('compact')
                              .css('font-size', 'inherit');
          }
            }
        ]
    });
  });
</script>
      <div class="col-lg-12">
        <div class="panel panel-default">
          <div class="panel-heading" style="height: 40px;">
            <div class="row">
              <div class="col-lg-12">
              <?php 
                  $gdwn_vndr_id = $_POST['gdwn_vndr_id'];
                  //$orgntn = $_POST['orgntn'];
              ?>
              <span style="float:right;">
              <form method="post" class="form-inline" action="downld_mterial_rcv_reprt.php?gdwn_vndr_id=<?php echo $gdwn_vndr_id ?>"> 
                  <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
              </form>
              </span>
              <span style="float:right;">
              <form method="post" class="form-inline" action="downld_mterial_rcv_reprt_xlxs.php?gdwn_vndr_id=<?php echo $gdwn_vndr_id;?>">
                  <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
              </form>
              
              </span> 
              </div>
            
            </div>
          </div>
      <!-- /.panel-heading -->
<?php 
$gdwn_vndr_id = $_POST['gdwn_vndr_id'];
$sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$gdwn_vndr_id'");
$row= mysqli_fetch_object($sql);

$ftqry = mysqli_query($con,"SELECT x.*, y.`fullname`, z.`vendor_name`, a.`rspn_by_id` , b.`sub_bms`, c.`spname` FROM `prj_mtrl_mrn` x, `mstr_emp` y, `prj_vendor` z, `prj_mtrl_rtrn_gdwn` a, `prj_sub_bms` b, `prj_subproject` c WHERE x.`godown_id` = '$gdwn_vndr_id' AND x.`rspn_by_id` = y.`id` AND x.`vndr_id`  = z.`id` AND x.`pmr_no` = a.`pmr_no` AND a.`bms` = b.`id` AND x.`sp_id` = c.`id` ");?>
          <div class="panel-body">
            <table class="table table-bordered" id="proide">
              <thead>
                <tr>
                  <th>SL. NO.</th>
                  <th>MRN NO</th>
                  <th>DATE</th>
                  <th>RECEIVED BY</th>
                  <th>BMS</th>
                  <th>SUB-PROJECT</th>
                  <th>VENDOR</th>
                  <th>RETURNED BY</th>
                  <th>GRN NO</th>
                  <th>DETAILS</th>
                </tr>
              </thead>
              <tbody>

              <?php
                
                $i = 1;
                while ($fetch= mysqli_fetch_object($ftqry)) {

              ?>
                            
        
              <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->pmr_no; ?></td>
                <td><?php echo $fetch->created_on; ?></td>
                <td><?php echo $fetch->fullname; ?></td>
                <td><?php echo $fetch->sub_bms; ?></td>
                <td><?php echo $fetch->spname; ?></td>
                <td><?php echo $fetch->vendor_name; ?></td>
                <td><?php
                      $ft_nm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = '$fetch->rspn_by_id' ");
                      $qnm = mysqli_fetch_object($ft_nm);
                      echo $qnm->fullname; 
                    ?>
                </td>
                <td></td>
                <td>
                  <button type="button" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#myModaln<?php echo $i; ?>" style="background-color: #b0a4b4;">
                    Click For More
                  </button>

                  <!-- The Modal -->
                <div class="modal fade" id="myModaln<?php echo $i; ?>" tabindex="-1"> 
                  <div class="modal-dialog" style="border: 3px solid black;border-radius: 10px;width: 820px;">
                    <div class="modal-content" style="width: 815px;">
                    
                      <!-- Modal Header -->
                      <div class="modal-header" style="text-align: center;">
                        <h4 class="modal-title"><b>MRN DETAILS</b></h4>
                        <h6 class="modal-title"><b>MRN NO - <?php echo $fetch->pmr_no; ?></b></h6>
                        <button type="button" class="close" data-dismiss="modal" style="margin-top: -30px !important;">&times;</button>
                      </div>
                      
                      <!-- Modal body -->
                      <div class="modal-body col-lg-12">
                        <div class="col-lg-6">
                          <b>Date:</b> <?php echo $fetch->created_on; ?><br>
                          <b>Godown:</b> <?php echo $row->inventory_name; ?><br>
                          <b>Returned By:</b> <?php echo $qnm->fullname; ?><br>
                          
                        </div>
                        <div class="col-lg-6">
                          <b>Sub-project:</b> <?php echo $fetch->spname; ?><br>
                          <b>BMS:</b> <?php echo $fetch->sub_bms; ?><br>
                          <b>Vendor:</b> <?php echo $fetch->vendor_name; ?><br>
                          <b>Received By :</b> <?php echo $fetch->fullname; ?><br>
                        </div>
                        <table class="table table-bordered">
                          <thead>
                            <tr>
                              <th>Sl.No</th>
                              <th>Material</th>
                              <th>Returned Qty</th>
                              <th>Received Qty</th>
                              <th>Short/Excess Qty</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                              $mn_qry = mysqli_query($con,"SELECT unique_id FROM prj_mtrl_mrn WHERE pmr_no = '$fetch->pmr_no'");
                              $j = 1;
                              while($ft_mn = mysqli_fetch_object($mn_qry)){
                                $mt_qry = mysqli_query($con,"SELECT x.*, y.`material_name` FROM `prj_mtrl_mrn_dtl` x, `prj_material` y WHERE x.`unique_id` = '$ft_mn->unique_id' AND x.`mat_id` = y.`id` ");

                                while($ft_mt = mysqli_fetch_object($mt_qry)){
                            ?>
                            <tr>
                              <td><?php echo $j; ?></td>
                              <td><?php if(isset($ft_mt->material_name)){ echo $ft_mt->material_name; } ?></td>
                              <td><?php if(isset($ft_mt->returned_qty)){ echo $ft_mt->returned_qty; } ?></td>
                              <td><?php if(isset($ft_mt->received_qty)){ echo $ft_mt->received_qty; } ?></td>
                              <td><?php if(isset($ft_mt->short_qty)){ echo $ft_mt->short_qty; } ?></td>
                            </tr>
                            <?php
                              $j++;
                            }  } 
                            ?>
                          </tbody>
                        </table>
                      </div>
                
                        <!-- Modal footer -->
                        <div class="modal-footer">
                          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        </div>
          
                    </div>
                  </div>
                </div>
                </td>
              </tr>

              <?php $i++; } ?>

              </tbody>
            </table>
          </div>
        </div>
      </div>

<?php } ?>

<!-- GODOWN STORE SEARCH -->

<?php if((isset($_POST['gdwn_str_id'])) && (!isset($_POST['to_dt_str']))){ ?>
<script>
  $(document).ready(function() {
    $('#proides').DataTable({
        
        dom: 'lBfrtip',
        scrollY: 300,
        //scrollX: true,
        buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL',exportOptions: {
                    columns: [ 0, 1, 2, 3, 4, 5, 6 ]
                }},
              {extend: 'print',
                  customize: function(win) {
                      $(win.document.body).addClass('white-bg');
                      $(win.document.body).css('font-size', '10px');
                      $(win.document.body).find('table')
                              .addClass('compact')
                              .css('font-size', 'inherit');
          }
            }
        ]
    });
  });
</script>
      <div class="col-lg-12">
        <div class="panel panel-default">
          <div class="panel-heading" style="height: 40px;">
            <div class="row">
              <div class="col-lg-12">
              <?php 
                  $gdwn_str_id = $_POST['gdwn_str_id'];
                  //$orgntn = $_POST['orgntn'];
              ?>
              <span style="float:right;">
              <form method="post" class="form-inline" action="downld_mterial_rcv_reprt.php?gdwn_str_id=<?php echo $gdwn_str_id ?>"> 
                  <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
              </form>
              </span>
              <span style="float:right;">
              <form method="post" class="form-inline" action="downld_mterial_rcv_reprt_xlxs.php?gdwn_str_id=<?php echo $gdwn_str_id;?>">
                  <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
              </form>
              
              </span> 
              </div>
            
            </div>
          </div>
      <!-- /.panel-heading -->
<?php 
$gdwn_store_id = $_POST['gdwn_str_id'];
$sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$gdwn_store_id'");
$row= mysqli_fetch_object($sql);
$ftqry = mysqli_query($con,"SELECT x.*, y.`fullname`, z.`inventory_name` FROM `prj_str_dsptch` x, `mstr_emp` y, `prj_inventory` z WHERE x.`to_str` = '$gdwn_store_id' AND x.`req_by_id` = y.`id` AND x.`to_str`  = z.`id`   ");
$ftqry_count=mysqli_num_rows($ftqry);
if($ftqry_count>10){
?>                      
<input type="hidden" name="no_of_row" id="no_of_row" value="<?php echo $ftqry_count;?>">
<?php }else{?>
<input type="hidden" name="no_of_row" id="no_of_row" value="1">
<?php }?>
          <div class="panel-body">
            <table class="table table-bordered" id="proides">
              <thead>
                <tr>
                  <th>SL. NO.</th>
                  <th>REQ NO</th>
                  <th>DATE</th>
                  <th>APROVED BY</th>
                  <th>RETURNED STORE</th>
                  <th>RETURNED BY</th>
                  <th>REMARK</th>
                  <th>DETAILS</th>
                </tr>
              </thead>
              <tbody>

              <?php
                
                $i = 1;
                while ($fetch= mysqli_fetch_object($ftqry)) {

              ?>
                            
        
              <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->req_no; ?></td>
                <td><?php echo $fetch->req_dt; ?></td>
                <td><?php
                if($fetch->apv_by)
                {
                      $ft_nm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = '$fetch->apv_by' ");
                      $qnm = mysqli_fetch_object($ft_nm);
                      echo $qnm->fullname;
                } 
                    ?>
                </td>
                <td><?php 
                 $ft_nm = mysqli_query($con,"SELECT inventory_name FROM prj_inventory WHERE id = '$fetch->frm_str' ");
                      $qnm2 = mysqli_fetch_object($ft_nm);
                      echo $qnm2->inventory_name;
                 ?></td>
                <td><?php echo $fetch->fullname; ?></td>
                <td><?php echo $fetch->remark; ?></td>
               
                <td>
                  <button type="button" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#myModalns<?php echo $i; ?>" style="background-color: #b0a4b4;">
                    Click For More
                  </button>

                  <!-- The Modal -->
                <div class="modal fade" id="myModalns<?php echo $i; ?>" tabindex="-1"> 
                  <div class="modal-dialog" style="border: 3px solid black;border-radius: 10px;width: 820px;">
                    <div class="modal-content" style="width: 815px;">
                    
                      <!-- Modal Header -->
                      <div class="modal-header" style="text-align: center;">
                        <h4 class="modal-title"><b>STORE RECEIVE DETAILS</b></h4>
                        <h6 class="modal-title"><b>REQ NO - <?php echo $fetch->req_no; ?></b></h6>
                        <button type="button" class="close" data-dismiss="modal" style="margin-top: -30px !important;">&times;</button>
                      </div>
                      
                      <!-- Modal body -->
                      <div class="modal-body col-lg-12">
                        <div class="col-lg-6">
                          <b>Date:</b> <?php echo $fetch->req_dt; ?><br>
                          <b>Returned Store:</b> <?php echo $qnm2->inventory_name ; ?><br>
                          <b>Returned By:</b> <?php echo $fetch->fullname; ?><br>
                          
                        </div>
                        <div class="col-lg-6">
                          <b>Received store:</b> <?php echo $row->inventory_name; ?><br>
                          <b>Approved By :</b> <?php echo $qnm->fullname; ?><br>
                          <b>Remark:</b> <?php echo $fetch->remark; ?><br>
                        </div>
                        <table class="table table-bordered">
                          <thead>
                            <tr>
                              <th>Sl.No</th>
                              <th>Material</th>
                              <th>Returned Qty</th>
                              <th>Received Qty</th>
                              <th>Short/Excess Qty</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                              $j = 1;
                                $mt_qry = mysqli_query($con,"SELECT x.*, y.`material_name` FROM `prj_str_mtrl` x, `prj_material` y WHERE x.`unique_id` = '$fetch->unique_id' AND x.`mtrl_name` = y.`id` ");

                                while($ft_mt = mysqli_fetch_object($mt_qry)){

                                  $mt_qry2 = mysqli_query($con,"SELECT SUM(y.`dsptch_qty`) as total_receive FROM `prj_str_ttl` x, `prj_str_ttl_mat` y,prj_str_dsptch z WHERE x.`row_id` = '$fetch->id' AND y.`mtrl_name` = '$ft_mt->mtrl_name' AND x.`unique_id`=y.`unique_id` ");
                                  $ft_mt2 = mysqli_fetch_object($mt_qry2);


                            ?>
                            <tr>
                              <td><?php echo $j; ?></td>
                              <td><?php if(isset($ft_mt->material_name)){ echo $ft_mt->material_name; } ?></td>
                              <td><?php if(isset($ft_mt->reqd_qty)){ echo $ft_mt->reqd_qty; } ?></td>
                              <td><?php if(isset($ft_mt2->total_receive)){ echo $ft_mt2->total_receive; } ?></td>
                              <td><?php if(isset($ft_mt->reqd_qty)){ echo $ft_mt->reqd_qty-$ft_mt2->total_receive; } ?></td>
                            </tr>
                            <?php
                              $j++;
                            }  
                            ?>
                          </tbody>
                        </table>
                      </div>
                
                        <!-- Modal footer -->
                        <div class="modal-footer">
                          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        </div>
          
                    </div>
                  </div>
                </div>
                </td>
              </tr>

              <?php $i++; } ?>

              </tbody>
            </table>
          </div>
        </div>
      </div>
<?php } ?>

                                                      
                                                     