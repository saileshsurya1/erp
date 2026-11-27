<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>


<?php if((isset($_POST['godown_vndr_id'])) && (isset($_POST['frm_dt_vndr'])) && (isset($_POST['to_dt_vndr']))){ ?>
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
                  $godown_vndr_id = $_POST['godown_vndr_id'];
                  //$orgntn = $_POST['orgntn'];
              ?>
              <span style="float:right;">
              <form method="post" class="form-inline" action="downld_material_dt_reprt.php?gdwn_vndr_id=<?php echo $godown_vndr_id ?>&frm_dt_vndr=<?php echo $_POST['frm_dt_vndr']; ?>&to_dt_vndr=<?php echo $_POST['to_dt_vndr']; ?>"> 
                  <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
              </form>
              </span>
              <span style="float:right;">
              <form method="post" class="form-inline" action="downld_mterial_rcv_reprt_xlxs.php?gdwn_vndr_id=<?php echo $godown_vndr_id ?>&frm_dt_vndr=<?php echo $_POST['frm_dt_vndr']; ?>&to_dt_vndr=<?php echo $_POST['to_dt_vndr']; ?>">
                  <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
              </form>
              
              </span> 
              </div>
            
            </div>
          </div>
      <!-- /.panel-heading -->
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
                $godown_vndr_id = $_POST['godown_vndr_id'];
                $sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$godown_vndr_id'");
                $row= mysqli_fetch_object($sql);

                $frm_dt_vndr = $_POST['frm_dt_vndr'];
                $to_dt_vndr = $_POST['to_dt_vndr'];

                $ftqry = mysqli_query($con,"SELECT x.*, y.`fullname`, z.`vendor_name`, a.`rspn_by_id` , b.`sub_bms`, c.`spname` FROM `prj_mtrl_mrn` x, `mstr_emp` y, `prj_vendor` z, `prj_mtrl_rtrn_gdwn` a, `prj_sub_bms` b, `prj_subproject` c WHERE x.`godown_id` = '$godown_vndr_id' AND x.`rspn_by_id` = y.`id` AND x.`vndr_id`  = z.`id` AND x.`pmr_no` = a.`pmr_no` AND a.`bms` = b.`id` AND x.`sp_id` = c.`id` AND DATE(x.`date_req`) BETWEEN '$frm_dt_vndr' AND '$to_dt_vndr' ");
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


                                               