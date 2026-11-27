<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');

$org_id=$_POST['orgntn'];
 ?>

<script>
    $(document).ready(function () {
      //Pagination numbers
      var no_of_row = $("#no_of_row").val();
      if(no_of_row>1){
      $('#dlrtbl').DataTable({
                dom: 'lBfrtip',
                scrollY: 300,
                scrollX: true,
                buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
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
    }else{

      $('#dlrtbl').DataTable({
                dom: 'lBfrtip',
                scrollY: 300,
                //scrollX: true,
                buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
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

    }
    });
</script>

                                                    <!-- GODOWN DATE SEARCH -->

<?php if((isset($_POST['gdwn_id'])) && (isset($_POST['from_dt'])) && (isset($_POST['to_dt']))){

 ?>
 <?php 
$gdwn_id = $_POST['gdwn_id'];
$to_dt = $_POST['to_dt'];
$from_dt = $_POST['from_dt'];

$sql1="SELECT DISTINCT z.`material_name`, z.`uom`, z.`id`, y.`trnst_dip_qty` FROM `prj_dispatch` x, `prj_dispatch_material` y, `prj_material` z WHERE x.`godwn_id` = $gdwn_id AND x.`unique_id` = y.`unique_id` AND y.`trnst_matid` = z.`id` AND x.`arrvl_flag` = '1' AND DATE(x.`arrval_date`) BETWEEN '$from_dt' AND '$to_dt' ";
$ftqry = mysqli_query($con,$sql1);
$ftqry_count=mysqli_num_rows($ftqry);
if($ftqry_count>10){
?>                      
<input type="hidden" name="no_of_row" id="no_of_row" value="<?php echo $ftqry_count;?>">
<?php }else{?>
<input type="hidden" name="no_of_row" id="no_of_row" value="1">
<?php }?>
       <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="height: 40px;">
              <div class="row">
                <div class="col-lg-12">
                <?php
                 if($ftqry_count>0){ 
                    $godown_id = $_POST['gdwn_id'];
                    $org_id=$_POST['orgntn'];
                ?>
                <span style="float:right;">
                <form method="post" class="form-inline" action="downld_gdwn_reprt.php?godown_id=<?php echo $godown_id ?>&orgntn=<?php echo $org_id ?>&frm_dt=<?php echo $frm_dt;?>&to_dt=<?php echo $_POST['to_dt']?>"> 
                    <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                </form>
                </span>
                <span style="float:right;">
                <form method="post" class="form-inline" action="downld_gdwn_reprt_xlxs.php?godown_id=<?php echo $godown_id ?>&orgntn=<?php echo $org_id ?>&frm_dt=<?php echo $frm_dt;?>&to_dt=<?php echo $_POST['to_dt']?>">
                    <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                </form>
                <?php }?>
                </span> 
                </div>
              
            </div>
          </div>
  <!-- /.panel-heading -->
          <div class="panel-body">
            <table id="dlrtbl" class="table table-bordered" style="width:100%;">
              <thead>
                <tr>
                  <th rowspan="2">SL. NO.</th>
                  <th rowspan="2">MATERIALS</th>
                  <th rowspan="2">UOM</th>
                  <th colspan="2" style="text-align: center;">
                   OPENING BALANCE 
                  </th>
                
                  <th colspan="2" style="text-align: center;">
                    RECEIVED AT STORE
                  </th>
                  <th colspan="2" style="text-align: center;">
                    TOTAL ISSUED
                  </th>
                  
                  <th colspan="2" style="text-align: center;">
                    THEFT
                  </th>
                  <th colspan="2" style="text-align: center;">
                    DAMAGE
                  </th>
                  <th colspan="2" style="text-align: center;">
                    BALANCE AT STORE
                  </th>
                  
                </tr>
                <tr>
                  <th>Qty</th>
                  <th>Unit</th>
                  <th>Qty</th>
                  <th>Unit</th>
                  <th>Qty</th>
                  <th>Unit</th>
                  <th>Qty</th>
                  <th>Unit</th>
                  <th>Qty</th>
                  <th>Unit</th>
                  <th>Qty</th>
                  <th>Unit</th>
                  
                </tr>
              </thead>
              <tbody>

  <?php

    $gdwn_id = $_POST['gdwn_id'];
    $to_dt = $_POST['to_dt'];
    $from_dt = $_POST['from_dt'];

    $sql1="SELECT DISTINCT z.`material_name`, z.`uom`, z.`id`, y.`trnst_dip_qty` FROM `prj_dispatch` x, `prj_dispatch_material` y, `prj_material` z WHERE x.`godwn_id` = $gdwn_id AND x.`unique_id` = y.`unique_id` AND y.`trnst_matid` = z.`id` AND x.`arrvl_flag` = '1' AND DATE(x.`arrval_date`) BETWEEN '$from_dt' AND '$to_dt' ";
    $ftqry = mysqli_query($con,$sql1);

    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            <td>
              <?php
                $isuqry = mysqli_query($con,"SELECT * FROM `prj_godown_stock_dtwise` x WHERE x.`godown_id` = '$godown_id' AND x.`org_id` = `$org_id` AND x.`material_id` = '$fetch->id' AND x.`date` < '$from_dt' ORDER BY id DESC LIMIT 1 ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->closing_stock)){ $closing_stock = $isufth->closing_stock; }
                else{$closing_stock = '0';}
                echo $closing_stock;
              ?>
            </td>
            <td></td>
            <td>
              <?php $ttlrcv = $fetch->trnst_dip_qty; echo $ttlrcv; ?>
            </td>
            <td></td>

            <td>
              <?php
                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`godown` = '$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetch->id' AND DATE(x.`created_on`) BETWEEN '$from_dt' AND '$to_dt' ");
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
                else{$isu = '0';}
                echo $isu;
              ?>
            </td>
            <td></td>

            

            <td>
              
            </td>
            <td></td>

            <td>
              
            </td>
            <td></td>

            <td>
              <?php
                //echo $ttlrcv - $isu;
              ?>
              <?php
                $isuqry = mysqli_query($con,"SELECT * FROM `prj_godown_stock_dtwise` x WHERE x.`godown_id` = '$godown_id' AND x.`org_id` = '$org_id' AND x.`material_id` = '$fetch->id' AND x.`date` <= '$to_dt' ORDER BY id DESC LIMIT 1 ");
                if(mysqli_num_rows($isuqry)>0)
                {
                $isufth = mysqli_fetch_object($isuqry);
                if(isset($isufth->closing_stock)){ $closing_stock = $isufth->closing_stock; }
                else{$closing_stock = '0';}
              }
              else{
                $closing_stock = '0';
                
              }
              echo $closing_stock;
              ?>
            </td>
            <td>
              
            </td>
          </tr>  
          <?php $i++; } ?>  
        </tbody>
       
      </table>
    </div>
  </div>
</div>


<?php } ?> 