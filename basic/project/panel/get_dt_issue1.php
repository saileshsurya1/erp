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
                    columns: [ 0, 1, 2, 3, 4, 5, 6, 7 ]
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
                  $gdwn_vndr_id = $_POST['godown_vndr_id'];
                  //$orgntn = $_POST['orgntn'];
              ?>
              <span style="float:right;">
              <form method="post" class="form-inline" action="downld_material_dt_reprt.php?gdwn_vndr_id=<?php echo $gdwn_vndr_id; ?>&frm_dt_vndr=<?php echo $_POST['frm_dt_vndr']; ?>&to_dt_vndr=<?php echo $_POST['to_dt_vndr']; ?>"> 
                  <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
              </form>
              </span>
              <span style="float:right;">
              <form method="post" class="form-inline" action="downld_mterial_issue_reprt_xlxs.php?gdwn_vndr_id=<?php echo $gdwn_vndr_id; ?>&frm_dt_vndr=<?php echo $_POST['frm_dt_vndr']; ?>&to_dt_vndr=<?php echo $_POST['to_dt_vndr']; ?>">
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
                  <th>MIN NO</th>
                  <th>DATE</th>
                  <th>ISSUED BY</th>
                  <!-- <th>BMS</th> -->
                  <th>SUB-PROJECT</th>
                  <th>VENDOR</th>
                  <th>RECEIEVED BY</th>
                  <th>DETAILS</th>
                </tr>
              </thead>
              <tbody>

              <?php
                $gdwn_vndr_id = $_POST['godown_vndr_id'];
                $frm_dt_vndr = $_POST['frm_dt_vndr'];
                $to_dt_vndr = $_POST['to_dt_vndr'];
                $sql1="SELECT x.*, y.`fullname`, z.`vendor_name`, x.`resp_prsn_id` , c.`spname` FROM `prj_mtrl_issue` x, `mstr_emp` y, `prj_vendor` z, `prj_subproject` c WHERE x.`godown` = '$gdwn_vndr_id' AND x.`resp_prsn_id` = y.`id` AND x.`vndr_nm`  = z.`id` AND  x.`sp_id` = c.`id` AND DATE(x.`req_date`) BETWEEN '$frm_dt_vndr' AND '$to_dt_vndr'";
                $ftqry = mysqli_query($con,$sql1);
                $i = 1;
                while ($fetch= mysqli_fetch_object($ftqry)) {

              ?>
                            
        
              <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->min_no; ?></td>
                <td><?php echo $fetch->req_date; ?></td>
                <td><?php echo $fetch->fullname; ?></td>
                <td><?php echo $fetch->spname; ?></td>
                <td><?php echo $fetch->vendor_name; ?></td>
                <td><?php
                $ft_nm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = '$fetch->resp_prsn_id' ");
                $qnm = mysqli_fetch_object($ft_nm);
                echo $qnm->fullname; 
                ?>
                </td>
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
                  <h4 class="modal-title"><b>MIN DETAILS</b></h4>
                  <h6 class="modal-title"><b>MIN NO - <?php echo $fetch->min_no; ?></b></h6>
                  <button type="button" class="close" data-dismiss="modal" style="margin-top: -30px !important;">&times;</button>
                  </div>

                  <!-- Modal body -->
                  <div class="modal-body col-lg-12">
                  <table class="table table-bordered">
                  <thead>
                  <tr>
                  <th>Sl.No</th>
                  <th>Material</th>
                  <th>Stock in Godown</th>
                  <th>Reqd Qty</th>
                  <th>Issued Qty</th>
                  </tr>
                  </thead>
                  <tbody>
                  <?php
                  $mn_qry = mysqli_query($con,"SELECT unique_id FROM prj_mtrl_issue WHERE min_no = '$fetch->min_no'");
                  $j = 1;
                  while($ft_mn = mysqli_fetch_object($mn_qry)){
                  $mt_qry = mysqli_query($con,"SELECT x.*, y.`material_name` FROM `prj_mtrl_issue_details` x, `prj_material` y WHERE x.`unique_id` = '$ft_mn->unique_id' AND x.`matid` = y.`id` ");

                  while($ft_mt = mysqli_fetch_object($mt_qry)){
                  ?>
                  <tr>
                  <td><?php echo $j; ?></td>
                  <td><?php if(isset($ft_mt->material_name)){ echo $ft_mt->material_name; } ?></td>
                  <td><?php if(isset($ft_mt->stock_godown)){ echo $ft_mt->stock_godown; } ?></td>
                  <td><?php if(isset($ft_mt->reqd_qty)){ echo $ft_mt->reqd_qty; } ?></td>
                  <td><?php if(isset($ft_mt->issued_qty)){ echo $ft_mt->issued_qty; } ?></td>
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


                                               