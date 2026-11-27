<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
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
<!-- GODOWN DATE SEARCH -->


<?php if((isset($_POST['godown_id'])) && (isset($_POST['frm_dt'])) && (isset($_POST['to_dt']))){ ?>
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
              <form method="post" class="form-inline" action="downld_material_dt_reprt.php?godown_id=<?php echo $godown_id;?>&frm_dt=<?php echo $_POST['frm_dt'];?>&to_dt=<?php echo $_POST['to_dt'];?>"> 
                  <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
              </form>
              </span>
              <span style="float:right;">
              <form method="post" class="form-inline" action="downld_mterial_rcv_reprt_xlxs.php?godown_id=<?php echo $godown_id;?>&frm_dt=<?php echo $_POST['frm_dt'];?>&to_dt=<?php echo $_POST['to_dt'];?>">
                  <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
              </form>
              
              </span> 
              </div>
            
            </div>
          </div>
      <!-- /.panel-heading -->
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
                $godown_id = $_POST['godown_id'];
                $sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$godown_id'");
                $row= mysqli_fetch_object($sql);
                $frm_dt = $_POST['frm_dt'];
                $to_dt = $_POST['to_dt'];
                $ftqry = mysqli_query($con,"SELECT x.*, y.`fullname`, z.`supplier_name` FROM `prj_mrn` x, `mstr_emp` y, `prj_supplier` z WHERE x.`godwn_id` = '$godown_id' AND x.`createdby_id` = y.`id` AND x.`suplr_name_id`  = z.`id` AND DATE(x.`mrn_dte`) BETWEEN '$frm_dt' AND '$to_dt'");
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
                            $po_qry = mysqli_query($con,"SELECT inv_no FROM prj_mrn WHERE mrn_no = '$fetch->mrn_no' and godwn_id='$godown_id'");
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
                              } $j++; } 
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

