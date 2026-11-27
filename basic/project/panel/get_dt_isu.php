<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<style>
  #proid_previous,#proid_next,#proide_previous,#proide_next{
    font-weight: bold;
    color: black !important;
  }
  
  #proid_first,#proid_last,#proide_first,#proide_last{
    font-weight: bold;
    color: black !important;
  }
</style>

<script>
  $(document).ready(function() {
    $('#proid,#proide').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        stateSave: true,
        "bDestroy": true
    });
  });
</script>


<!-- VENDOR DATE SEARCH -->

<?php if((isset($_POST['godown_vndr_id'])) && (isset($_POST['frm_dt_vndr'])) && (isset($_POST['to_dt_vndr']))){ ?>
            <table class="table table-bordered" id="proidep">
              <thead style="background-color: #80845e;">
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
    $ftqry = mysqli_query($con,"SELECT x.*, y.`fullname`, z.`vendor_name`, x.`resp_prsn_id` , c.`spname` FROM `prj_mtrl_issue` x, `mstr_emp` y, `prj_vendor` z, `prj_subproject` c WHERE x.`godown` = '$gdwn_vndr_id' AND x.`resp_prsn_id` = y.`id` AND x.`vndr_nm`  = z.`id` AND  x.`sp_id` = c.`id` AND DATE(x.`req_date`) BETWEEN '$frm_dt_vndr' AND '$to_dt_vndr' ");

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
                  $ft_nm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = '$fetch->rspn_by_id' ");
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

<?php } ?>
