<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php
if(isset($_POST['s_id'])) {
  $id = $_POST['s_id'];
?>
  <!--  <div class="col-lg-12"> -->
  <div class="col-lg-12">
    <span style="float: right; margin: 10px;"> 
      <input type="button" name="cancel"  id="cancel" value="Close" class="btn btn-danger mr-2" >
    </span>
  </div>
  <div class="panel panel-default">
    <div class="panel-body">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <table class="table table-striped">
          <thead> 
            <tr> 
              <th>SLNO:</th>
              <th>ASSET NO.</th>
              <th>ITEM</th> 
              <th>SERIAL NO.</th>
              <th>NAME</th>
              <th>RENEW DATE</th>
              <th>VALID UPTO</th>
              <th>POC NO.</th>
              <th>Attached file</th>
              <th>Status</th>
              <th>Approval History</th>
            </tr> 
          </thead> 
          <tbody>
            <?php
                $result = mysqli_query($con,"SELECT y.*,y.id as yid,z.* FROM  aset_stock_entry y,aset_poc_update z WHERE  y.id = z.name_id AND y.id = '$id' ORDER BY z.id DESC ");

                $total_results = mysqli_num_rows($result);
                if($total_results == 0) // Set For Record Not Found 
                {
                  $Error_message= "NO RECORDS FOUND.";
                }
                $i =1;    
                while($fetch = mysqli_fetch_object($result))
                {
                ?>
                  <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $fetch->auto_serial; ?></td>
                    <td><?php echo $fetch->description; ?></td>
                    <td><?php echo $fetch->serial_no; ?></td>
                    <?php
                      $assaign = $fetch->id;
                      $query1 = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_poc_update x,mstr_emp y WHERE x.id = '$assaign' AND x.updated_by = y.id");
                      $fetch_name = mysqli_fetch_object($query1);
                      if(mysqli_num_rows($query1)>0 )
                      {
                        ?>
                        <td><?php echo $fetch_name->fullname; ?></td>
                        <?php
                      }
                      else
                      {
                      ?>
                        <td>Not assigned</td>
                      <?php
                      }
                    ?>
                    <td><?php echo date('d-m-Y ', strtotime($fetch->date)); ?></td>
                    <td><?php echo date('d-m-Y ', strtotime($fetch->valid_date)); ?></td>
                    <td><?php echo $fetch->poc_no; ?></td>
                    <td><a href="ve_poc/<?php echo $fetch->attach; ?>" target="_blank"><?php echo $fetch->attach; ?></a></td>
                    <td>
                      <?php 
                      if($fetch->appr_status == 1){
                        echo "Approved";
                      }else if($fetch->appr_status == 6){
                        echo "Rejected";
                      }else if($fetch->appr_status == 4){
                        echo "Hold"; 
                      }else if($fetch->appr_status == 3){
                        echo "Recheck";
                      }else if($fetch->appr_status == 0 || $fetch->appr_status == 2){
                        echo "Pending";
                      }else if($fetch->appr_status == NULL){
                        echo "NA";
                      }
                      ?>
                    </td>
                    <td>
                        <button type="button" class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="openModal(<?php echo $fetch->id; ?>)" data-target="#myModal">
                        <i class="fa-solid fa-eye"></i> View Status
                      </button>

                    </td>
                  </tr>
                <?php
                  $i++;
                }
                ?>

                <?php // Error Message For Record Not Found.
                if(isset($Error_message))
                {
                  echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";
                }
                ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
<?php
}
?>
<!-- Modal HTML -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Approver Action Message</h5>
            </div>
            <div class="modal-body" id="record_details">
                <!-- Content will be loaded here via AJAX -->
                <div id="modalContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
  $(document).ready(function(){
    $("#cancel").click(function(){
      $("#poc_history").hide();
      $("#pol_history").click(function(){
        $("#poc_history").show();
      });
    });
  });
</script>
<script>
   function openModal(id) {
     var parameter = 'stage_modal';
     $.ajax({
        url: "pollution_status.php",
        data: {
           id: id,
           parameter: parameter
        },
        type: 'POST',
        success: function(data) {
           $('#myModal').modal('show');
           $('#record_details').html(data);
        }
     });
   }
</script>