<?php 

require_once('../../config.php');

require_once('function.php'); ?>

<?php

$proj = $_GET['proj'];

$subproj = $_GET['subproj'];



if(isset($_SESSION['UNIQUE']))

{

	$unqi = $_SESSION['UNIQUE'];

	$neval = '1';

}

if(isset($_GET['unqis']))

{

	$unqi = $_GET['unqis'];

	$neval = '2';

}

//Village qty check create or not
$sel = mysqli_query($con, "SELECT `project_id`,`subprj_id` FROM `prj_village_qty` WHERE `project_id` = $proj AND `subprj_id` = $subproj AND first_stage_aprrove!='3' AND second_stage_aprrove!='3' AND `status` = '1'");

$countn = mysqli_num_rows($sel);
if($countn>0)
{
  ?>
  <div class="col-lg-12">
        <div class="notes">
          <h5>Billing Qty Already exist On this Sub-Project.Please Choose another Sub project for Billing qty Entry.</h5>
        </div>
        
  </div>
<script type="text/javascript">

  $('#bmqty_allvill').css('display','none');
  $('#allbill_smqty').css('display','none');
  $('#submit').css('display','none');

</script>

<?php
exit();
}
else{

//To be fetch from bms

  $suply_cost='';

  $sql_fet = mysqli_query($con,"SELECT x.* FROM `prj_manpower_tow` x, prj_bms_work_mstr y,prj_bms_supply_mstr z WHERE x.`project_id` = '$proj' AND sproject_id='$subproj'  AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1' AND z.`first_stage_aprrove`='1' AND z.`sec_stage_approve`='1' AND x.unique_id=y.unique_id AND x.unique_id =z.unique_id");


  if(mysqli_num_rows($sql_fet)>0){

    $fetch_sup = mysqli_fetch_object($sql_fet);



    $suply_cost=$fetch_sup->suply_cost;

  }



 $sql_fetch = mysqli_query($con,"SELECT x.*, x.`unit_cost` as untc ,y.*, x.id as mat_id, x.unique_id as unid, a.`spname` FROM `prj_order` x , `prj_project` y, `prj_order_details` z, `prj_subproject` a WHERE  x.project_name = y.id AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND x.status='1' AND x.project_name ='$proj' AND z.`sp_name`='$subproj' ");

if(mysqli_num_rows($sql_fetch)>0)

{

  $fetch = mysqli_fetch_object($sql_fetch);



$sql = mysqli_query($con,"SELECT x.* , y.spname , z.distname , a.blockname,b.gpname,c.villagename, d.*,d.id assignid FROM `prj_order_details` x , `prj_subproject` y , `prj_district` z , `prj_block` a, `prj_gpanchayat` b, `prj_village` c, `prj_order_add` d WHERE x.unique_id ='$fetch->unique_id' AND x.`unique_id` = d.`unique_id` AND x.sp_name = y.id AND d.did = z.id AND d.bid = a.id AND d.gid = b.id AND d.vid = c.id AND x.status='1' ") or die(mysqli_error($con));



 ?>



<div class="table-responsive">

	<table class="table table-bordered">

 		<thead>

 			<tr>

        <th>Sl. No</th>

        <th>District</th>

        <th>Block</th>

        <th>Gramapanchayat</th>

        <th>Village</th>

        <th>Habitat</th>

          <?php 

              $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $proj AND FIND_IN_SET('$subproj',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");



              while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>

            <td style="text-align: center;"><?php echo $fetchs->bms_supply; ?>

            <input type="hidden" name="bms_id[]" value="<?php echo $fetchs->id; ?>">


            </td>

        <?php  } ?>

         <?php 

          $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $proj AND FIND_IN_SET('$subproj',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");

          while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>

                <td style="text-align: center;"><?php echo $fetchs->bms_work; ?>

                  <input type="hidden" name="bmw_id[]" value="<?php echo $fetchs->id; ?>">

                </td>

        <?php  } ?>



      </tr>

 		</thead>

 		<?php 

 		if(mysqli_num_rows($sql)>0)

 		{

      $total_vill=mysqli_num_rows($sql);

 		 $i = 1;

    while ($fetchs = mysqli_fetch_object($sql)) { ?> 

 		<tbody>

      <tr>

        <td><?php echo $i; ?></td>

        <input type="hidden" name="assign_id[]" value="<?php echo $fetchs->assignid;?>">

        <td><?php echo $fetchs->distname; ?>
        <input type="hidden" name="did[]" value="<?php echo $fetchs->did; ?>">
        </td>
        <td><?php echo $fetchs->blockname; ?>
        <input type="hidden" name="bid[]" value="<?php echo $fetchs->bid; ?>">
        </td>
        <td><?php echo $fetchs->gpname; ?>
        <input type="hidden" name="gid[]" value="<?php echo $fetchs->gid; ?>">
        </td>
        <td><?php echo $fetchs->villagename; ?>
        <input type="hidden" name="vid[]" value="<?php echo $fetchs->vid; ?>">
        </td>

        <td><?php echo $fetchs->habitatname; ?>

          <input type="hidden" name="habitat[]" value="<?php echo $fetchs->habitatname; ?>">

        </td>

        <?php 

              $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $proj AND FIND_IN_SET('$subproj',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");

                $j=1;

                $total_bms=mysqli_num_rows($sql_fetchs);

              while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>

            <td style="text-align: center;"><input type="text" class="form-control cursor  allsame vill<?php echo $i?> bms<?php echo $j?>" name="bms_supply_vill_qty<?php echo $j?>[]"  required="" data-id="<?php echo $i?><?php echo $j?>" style="width: 80px;"></td>



        <?php  $j++;} ?>

         <?php 

          $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $proj AND FIND_IN_SET('$subproj',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");

          $j=1;

          $total_bmw=mysqli_num_rows($sql_fetchs);

          while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>

                            <td style="text-align: center;"><input type="text" class="form-control cursor allsame allbmwsm vill<?php echo $i?> bmw<?php echo $j?>" name="bms_work_vill_qty<?php echo $j?>[]"  required="" id="bms_work_vill_qty<?php echo $i?><?php echo $j?>" style="width: 80px;"></td>

        <?php $j++; } ?>

      </tr>

    </tbody>

    <?php

      $i++; 

      } 

    }

      ?>

      <input type="hidden" name="total_vill" id="total_vill" value="<?php echo $total_vill;?>">

      <input type="hidden" name="total_bms" id="total_bms" value="<?php echo $total_bms;?>">

      <input type="hidden" name="total_bmw"  id="total_bmw" value="<?php echo $total_bmw;?>">

       <input type="hidden" name="supply_cost"  id="supply_cost" value="<?php echo $suply_cost;?>">



 	</table>

</div> 

<div class="col-lg-12">

  <div class="form-group">

      <textarea name="comments" id="comments" placeholder="Comments" style="text-align:center;" class="form-control"></textarea>

    </div>

</div>

<div class="col-lg-12 billdev">
  <div class="col-lg-3">
    <div class="form-group">
      <label><b>Is any Deviation required in Billing Qty </b></label>
      <select name="billing_deviation" id="billing_deviation" class="form-control" onchange="getBillingDeviation(this.value)">
          <option value="">---Select---</option>
          <option value="Yes">Yes</option>
          <option value="No">No</option>
      </select>
    </div>
  </div>
</div>
 <div class="col-lg-12"> 
    <table id="bilng_devtn" class="table table-bordered table-hover">
        <tr>
          <td>#</td>
          <td>BMS NAME</td>
          <td>SUB BMS</td>
          <td>UOM</td>
          <td>STAND QTY</td>
          <td>MAX QTY</td>
          <td>REQ FOR BILLING</td>
        </tr>
      <?php 
          $sql_fetchs = mysqli_query($con,"SELECT x.id,x.sub_bms,x.uom,y.bms_supply,y.id as bmid FROM `prj_sub_bms` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $proj AND FIND_IN_SET('$subproj',sproject_id) AND x.`main_bms_id` = y.`id` AND x.bms_type='Supply'  AND x.`first_stage_aprrove`='1' AND x.`sec_stage_approve`='1'");
          $i=1;
          while ($fetchs = mysqli_fetch_object($sql_fetchs)) {

               $fetchupd = mysqli_query($con,"SELECT y.qty FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`id`=$id AND x.id = y.prj_vill_id  and y.bm='$fetchs->id' and y.bm_type='Supply'");
               $rowupd = mysqli_fetch_array($fetchupd);
           ?>
            <tr class="hide">
              <td><?php echo $i; ?>
                  <input type="checkbox" class="form-check-input choose_bms" id="choose_bms<?php echo $i; ?>" name="choose_bms[]" value="<?php echo $fetchs->id; ?>">

              </td>
            <td style="text-align: center;"><?php echo $fetchs->bms_supply; ?>
              <input type="hidden" name="bmsdev_id<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->bmid; ?>">
              <input type="hidden" name="bmsdev_type<?php echo $fetchs->id; ?>" value="Supply">
            </td>
            <td style="text-align: center;"><?php echo $fetchs->sub_bms; ?>
              <input type="hidden" name="subbmsdev_id<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->id; ?>">
            </td>
            <td style="text-align: center;"><?php echo $fetchs->uom; ?>
              <input type="hidden" name="subbms_uom<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->uom; ?>">
            </td>
            <td><input type="text" name="standard_qty<?php echo $fetchs->id;?>" id="standard_qty<?php echo $fetchs->id; ?>" data-id="<?php echo $fetchs->id; ?>"  class="form-control  cursor" onkeypress="ValidateNumberOnly();" value="<?php echo $rowupd['qty'];?>" ></td>
            <td><input type="text" name="max_qty<?php echo $fetchs->id; ?>" id="max_qty<?php echo $fetchs->id; ?>" data-id="<?php echo $fetchs->id; ?>"  class="form-control  cursor" onkeypress="ValidateNumberOnly();" value="<?php echo $rowupd['qty'];?>" ></td>
            <td><input type="checkbox" class="form-check-input require_billing" id="require_billing<?php echo $fetchs->id; ?>" name="require_billing<?php echo $fetchs->id; ?>" value="Yes"></td>

          </tr>

    <?php  $i++;} ?>
     <?php 
      $sql_fetchs = mysqli_query($con,"SELECT x.id,x.sub_bms,x.uom,y.bms_work,y.id as bmid FROM `prj_sub_bms` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $proj AND FIND_IN_SET('$subproj',sproject_id) AND x.`main_bms_id` = y.`id` AND x.bms_type='Work'  AND x.`first_stage_aprrove`='1' AND x.`sec_stage_approve`='1'");
      $i=1;
      while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 

        $fetchupd = mysqli_query($con,"SELECT y.qty FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`id`=$id AND x.id = y.prj_vill_id  and y.bm='$fetchs->id' and y.bm_type='Work'");
         $rowupd = mysqli_fetch_array($fetchupd);

        ?>
            <tr>
              <td><?php echo $i; ?>
                  <input type="checkbox" class="form-check-input choose_bms" id="choose_bms<?php echo $i; ?>" name="choose_bms[]" value="<?php echo $fetchs->id; ?>">                
              </td>
               <td style="text-align: center;"><?php echo $fetchs->bms_work; ?>
                 <input type="hidden" name="bmsdev_id<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->bmid; ?>">
                 <input type="hidden" name="bmsdev_type<?php echo $fetchs->id; ?>" value="Work">
               </td>
               <td style="text-align: center;"><?php echo $fetchs->sub_bms; ?>
                <input type="hidden" name="subbmsdev_id<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->id; ?>">
               </td>
            <td style="text-align: center;"><?php echo $fetchs->uom; ?>
               <input type="hidden" name="subbms_uom<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->uom; ?>">

            </td>
                <td><input type="text" name="standard_qty<?php echo $fetchs->id; ?>" id="standard_qty<?php echo $fetchs->id; ?>"  class="form-control cursor" data-id="<?php echo $fetchs->id; ?>" onkeypress="ValidateNumberOnly();" value="<?php echo $rowupd['qty'];?>"  ></td>
                 <td><input type="text" name="max_qty<?php echo $fetchs->id; ?>" id="max_qty<?php echo $fetchs->id; ?>" data-id="<?php echo $fetchs->id; ?>"  class="form-control  cursor" onkeypress="ValidateNumberOnly();" value="<?php echo $rowupd['qty'];?>" ></td>
            <td><input type="checkbox" class="form-check-input require_billing" id="require_billing<?php echo $fetchs->id; ?>" name="require_billing<?php echo $fetchs->id; ?>" value="Yes"></td>
          </tr>
    <?php  $i++; } ?>
      </table>
</div>


<script type="text/javascript">
  $('#bilng_devtn').css('display','none');
  $('.billdev').css('display','none');
  var total_bms=$('#total_bms').val();

  if(total_bms==0)

  {

    $('#submit').css('display','none');

  }

  $('#bmqty_allvill').css('display','block');
  $('#allbill_smqty').css('display','block');
  function getBillingDeviation(val)
  {
      if(val=='Yes')
      {
        $('#bilng_devtn').css('display','block');
      }
      else{
        $('#bilng_devtn').css('display','none');
      }
  }

</script>
<script type="text/javascript">
     $(document).ready(function () {
           
            $(".choose_bms").click(function () {
              var bmss=$(this).val();
                if($(this).prop('checked')==true){
                  $(this).closest('tr').find('#standard_qty'+bmss).removeClass('cursor').attr('required',$(this).prop('checked'));
                  $(this).closest('tr').find('#max_qty'+bmss).removeClass('cursor').attr('required',$(this).prop('checked'));

                }
                else{
                  $(this).closest('tr').find('#standard_qty'+bmss).val('').addClass('cursor').attr('required',$(this).prop('checked'));
                  $(this).closest('tr').find('#max_qty'+bmss).val('').addClass('cursor').attr('required',$(this).prop('checked'));

                } 
                
            

            });
            
          });
</script>
<?php }else{ ?>

<script type="text/javascript">

  $('#submit').css('display','none');

</script>

<?php } } ?>







							

							