<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<style>
  #proidest_previous,#proidest_next{
    font-weight: bold;
    color: black !important;
  }
  
  #proidest_first,#proidest_last{
    font-weight: bold;
    color: black !important;
  }
</style>

<script>
  $(document).ready(function() {
    $('#proidest').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        stateSave: true,
        "bDestroy": true
    });
  });
</script>


<!-- GODOWN STORE SEARCH -->

<?php if((isset($_POST['godown_store_id'])) && (isset($_POST['frm_dt_str']))  && (isset($_POST['to_dt_str']))){ ?>
            <table class="table table-bordered" id="proidest">
              <thead style="background-color: #80845e;">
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
    $gdwn_store_id = $_POST['godown_store_id'];
    $sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$gdwn_store_id'");
    $row= mysqli_fetch_object($sql);
    $frm_dt_str = $_POST['frm_dt_str'];
    $to_dt_str = $_POST['to_dt_str'];
    $ftqry = mysqli_query($con,"SELECT x.*, y.`fullname`, z.`inventory_name` FROM `prj_str_dsptch` x, `mstr_emp` y, `prj_inventory` z WHERE x.`to_str` = '$gdwn_store_id' AND x.`req_by_id` = y.`id` AND x.`to_str`  = z.`id`  AND DATE(x.`req_dt`) BETWEEN '$frm_dt_str' AND '$to_dt_str'  ");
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

<?php } ?>


                                               