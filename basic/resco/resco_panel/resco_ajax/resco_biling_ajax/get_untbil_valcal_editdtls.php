<?php
  require_once('../../../../auth.php');
  require_once('../../../../config.php');
  include "../../dbFunctions.php";
  error_reporting(E_ERROR | E_PARSE);
  $db = new Dbfunctions($con);
 ?>
<?php
// echo "<pre>"; 
// print_r($_POST);
// die;
$p_id = $_POST['p_id'];
$sub_id = $_POST['subp_id'];
$unt_id = $_POST['grupbms_id'];
$date = $_POST['unt_bill_dt'];
$unit_name = $_POST['unit_name'];
$hidden_id = $_POST['hidden_id'];
$prevdt_dat = $_POST['get_prevdt'];
$get_all_rcrd = mysqli_query($con, "SELECT `bill_dat` FROM `resco_bill_unitvalu_invice` WHERE `id`='$hidden_id'");
$ftch_all_rcrd = mysqli_fetch_object($get_all_rcrd);

if($ftch_all_rcrd->bill_dat == $date)
{
  //echo "1";
  ?>
  <fieldset>
    <div class="panel-body">
      <div class="table-responsive">
        <!-- <table border="1px solid" class="table table-striped" id="dolrtbl"> -->
        <table id="dolrtbl" class="table table-striped table-hover table-bordered">
          <thead style="background-color:#bec3ac;">
            <th><input type="checkbox" id="choose_unt_all" name="choose_unt_all" class="form-check-input"/>Sl No.</th>
            <th>UNIT/BMS</th>
            <th>Capacity</th>
            <th>Bill Date</th>
            <th>Previous Date</th>
            <th>Previous Reading</th>
            <th>Present Reading </th>
            <th>Gen</th>
          </thead>
          <tbody>
            <?php
            $get_dtl = mysqli_query($con, "SELECT x.* ,y.unit FROM `resco_bill_unitvalu` x 
              LEFT JOIN resco_prjdetails y ON x.indibisulbms_id = y.id WHERE x.`prj_id`='$p_id' AND x.`sub_pid`='$sub_id' AND x.`grupbms`='$unt_id' AND x.bill_dt='$date' AND x.bil_invic_id='$hidden_id' ORDER BY y.unit ASC");
            $i ='0';
            $toal_prvrd = $total_pr_reading = $total_gentn = 0;
            while($ftch_dtl = mysqli_fetch_object($get_dtl))  
            {
              $i++;
              $trackso_ctual_rd = $ftch_dtl->trackso_ctual_rd;
              $pr_reading = $ftch_dtl->pr_reading;
              $genration=  $ftch_dtl->genration;
              $prevrd = $pr_reading - $genration;

              ?>
              <tr>
                <td>
                  <?php echo $i; ?>
                  <input type="checkbox" name="chkc[]" value="" id="ch<?php echo $i;?>" class="chcl"> 
                </td>
                <td>
                  <?= $ftch_dtl->unit; ?>
                  <input type="hidden" name="indibisulbms_id[]" value="<?= $ftch_dtl->indibisulbms_id; ?>" id="indibisulbms_id<?= $i;?>"> 
                </td>
                <td>
                  <?= $ftch_dtl->plant_capcity; ?>
                  <input type="hidden" name="plant_capcity[]" value="<?= $ftch_dtl->plant_capcity; ?>" id="plant_capcity<?= $i;?>">
                </td>
                <td>
                  <?php  echo $bill_dt = $ftch_dtl->bill_dt; ?>
                  <input type="hidden" name="bill_dt[]" value="<?php echo $bill_dt; ?>" id="bill_dt<?php echo $i;?>"> 
                </td>
                <td>
                  <?php echo $prev_dt = $ftch_dtl->prev_dt ; ?>
                  <input type="hidden" name="prev_dt[]" id="prev_dt<?php echo $i; ?>" value="<?php echo $prev_dt; ?>">
                </td>
                <td width="15%">
                  <input type="text" name="prev_read[]" id="prev_read<?=$i?>" data-id="<?=$i?>" class="form-control prevrdcalalamnt key" value="<?= $prevrd ?>" onkeyup="ttlamnt();" readonly >
                </td>
                <td>
                  <input type="text" name="pr_reading[]" id="pr_reading<?php echo $i;?>" value="<?php echo $pr_reading;?>" class="form-control presnt_reading key prsnt_choos_ck" onkeyup="ttlamnt1();">

                  <input type="hidden" name="trackso_ctual_rd[]" id="trackso_ctual_rd<?php echo $i;?>" value="<?=$trackso_ctual_rd?>">
                </td>
                <td>
                  <input type="text" name="genration[]" id="genration<?php echo $i;?>" value="<?php echo $genration;?>" class="form-control genration_cls" readonly>
                </td>
              </tr>
              <script>
                $(document).ready(function(){
                  $('#pr_reading<?php echo $i;?>').prop('readonly', true);
                    $('#ch<?php echo $i;?>').change(function(){
                     if($(this).is(':checked')){

                      $('#pr_reading<?php echo $i;?>').prop('readonly', false);
                    }    
                    else{
                      $('#pr_reading<?php echo $i;?>').prop('readonly', true);
                    }
                  });
                });
              </script>
              <script>
                $(document).ready(function(){
                  function calc(){
                  var result = (parseFloat($('#pr_reading<?php echo $i;?>').val()) - parseFloat($('#prev_read<?php echo $i;?>').val()));
                  $('#genration<?php echo $i;?>').val(result.toFixed(2));
                  }
                  $('.key').keyup(function(){
                      calc();
                      ttlamnt2();
                  });
                });
              </script>
              <?php
              $toal_prvrd +=$prevrd;
              $total_pr_reading += $pr_reading;
              $total_gentn +=$genration;
            }                    
            ?>                                                
          </tbody>
          <tfoot>
            <td colspan="4"></td>
            <td>TOTAL</td>
            <td width="15%">
              <input type="text" name="totl_prevrd" id="totl_prevrd" value="<?php echo $toal_prvrd; ?>" class="form-control" readonly>
            </td>
            <td width="15%">
              <input type="text" name="totl_presnt_rd" id="totl_presnt_rd" value="<?php echo $total_pr_reading; ?>" class="form-control totl_presnt_rd1" readonly>
            </td>
            <td>
              <input type="text" name="totl_genratn" id="totl_genratn" value="<?php echo $total_gentn; ?>" class="form-control totl_genratn" readonly>
            </td>
          </tfoot>
        </table>
      </div>
      <!-- uy -->
      <!-- /.table-responsive -->
      <input type="hidden" name="last_prevt_date" id="last_prevt_date" value="<?php echo $prevdt_dat;?>">
    </div>
    <div class="col-lg-12">
      <div class="col-lg-9">
        <div class="form-group">
          <!-- <label for="reason">Reason :</label> -->
          <textarea class="form-control" style="resize: none;" rows="3" name="reason_msg" id="reason_msg" placeholder="Mention the Reason of Update" required></textarea>
        </div>
        <div class="row" id="errordiv3" style="display: none;padding-left:20px;">
          <strong style="color:red;" id="errormsg3"></strong>
        </div>
      </div>
      <div class="col-lg-3">
        <input type="submit" name="untbil_sbmt" id="untbil_sbmt" value="UPDATE" class="btn btn-success mr-2" style="float: right; margin-right: 20px; margin-bottom: 20px; margin-top: 30px; display: block;"> 
      </div>
      
    </div>
  </fieldset>
  <fieldset style=" margin-top: 30px;">
    <div class="col-lg-12">
      <table class="table table-striped">
        <thead>
          <tr style="background-color: #eca0a0; ">
            <!-- <th>Sequence</th> -->
            <th>Field Code</th>
            <th>Details</th>
            <th>Rate</th>
            <th>Calculation</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $j=0;
          $get_details= mysqli_query($con, "SELECT * FROM `resco_bill_unitvalu_calcutn` WHERE `project_id`='$p_id' AND `sub_prjid`='$sub_id' AND `grupbms_id`='$unt_id' AND `bill_date`='$bill_dt' AND `status`='1' AND bil_invic_id_one='$hidden_id' ");
          
            while($fetch_fld=mysqli_fetch_object($get_details))
            {
            ?>    
              <tr class="validate_field">
                <!-- <td>
                  <input type="hidden" name="ad_num" value="<?php echo $j;?>" class="form-control ad_num">
                    <?php echo $j;?>
                </td> -->
                <td>
                  <input type="hidden" name="fild_cod[]" id="fild_cod<?php echo $j;?>" value="<?php echo $fetch_fld->fild_cod;?>" class="form-control fild_cod" data-id="<?php echo $j;?>">
                  <b><?php echo $fetch_fld->fild_cod;?></b>
                </td>
                <td>
                  <input type="hidden" name="details_nm[]" id="details_nm<?php echo $j;?>" value="<?php echo $fetch_fld->details_nm;?>" class="form-control details_nm">
                  <b><?php  echo $fetch_fld->details_nm;?></b>
                </td>
                <td width="15%">
                  <div class="form-group">
                    <div class="input-group">
                      <?php 
                      if($j>=0 && $j<=6)
                      {
                        ?>
                        <b><?php echo $fetch_fld->rate_nm;?></b>
                        <input type="hidden" id="rate_nm<?php echo $j;?>" name="rate_nm[]" value="<?php echo $fetch_fld->rate_nm;?>" class="form-control" autocomplete="off" readonly="readonly">
                      <?php      
                      }
                      else
                      {
                      ?>
                        <input type="text" name="rate_nm[]" id="rate_nm<?php echo $j;?>" class="form-control rat" placeholder="Rate" autocomplete="off" value="<?php echo $fetch_fld->rate_nm;?>"  readonly="readonly" onkeypress="return isNumberKey(this, event);"> <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                      <?php
                      }
                      ?>  
                    </div>
                  </div>
                </td>
                <td width="15%">
                  <?php 
                    if($j>=0 && $j<=0)
                    {
                      ?>
                      <input type="text" id="caculatn_nm<?php echo $j;?>" class="form-control caculatn_nm" name="caculatn_nm[]" autocomplete="off" value="<?= $fetch_fld->caculatn_nm ?>" readonly>
                      <?php
                    }
                    else if($j>=1 && $j<=1)
                    {
                      ?>
                      <input type="text" id="caculatn_nm<?php echo $j;?>" class="form-control totl_genratn caculatn_nm" name="caculatn_nm[]" autocomplete="off" value="<?php echo number_format((float)$total_gentn, 2, '.', ''); ?>" readonly>
                      <?php
                    }else{
                      ?>
                      <input type="text" id="caculatn_nm<?php echo $j;?>" class="form-control caculatn_nm" name="caculatn_nm[]" autocomplete="off" oninput="this.value = this.value.toUpperCase()" value="<?php echo $fetch_fld->caculatn_nm;?>" readonly>
                      <?php
                    }
                    ?>
                </td>
                <td width="20%">
                  <?php 
                  if($j>=0 && $j<=1)
                  {
                    ?>
                    <input type="text" name="totl_data_calcultn[]" id="totl_data_calcultn<?php echo $j;?>" class="form-control totl_genratn caculatn_nm totl_data_calcultn" readonly value='<?php echo $fetch_fld->totl_data_calcultn;?>'>
                    <?php
                  }else{
                    ?>
                    <input type="text" name="totl_data_calcultn[]" id="totl_data_calcultn<?php echo $j;?>" class="form-control caculatn_nm totl_data_calcultn" readonly>
                    <?php
                  }
                  ?>   
                </td>
              </tr>
            <?php
            $j++;
            } 
            ?>
            <tr style="background-color: #d9d7d7;">
              <td colspan="3"></td>
              <th>Bill Value (D) </th>
              <th>
                <input type="text" name="total_value_amnt" id="total_value_amnt" class="form-control" readonly>
                <input type="hidden" name="totl_calc" id="totl_calc" class="form-control" readonly>
              </th>
            </tr>
        </tbody>
      </table>
    </div>
  </fieldset>
  <?php

}
if($ftch_all_rcrd->bill_dat != $date)
{
  //echo "2";
  ?>
  
    <?php
    $get_valtn = mysqli_query($con, "SELECT billing_name AS bill_nm_altotl FROM resco_valuation_add WHERE `project_id`='$p_id' AND `subproject_id`='$sub_id' ORDER BY id DESC LIMIT 1");
    $ftch_valtn = mysqli_fetch_object($get_valtn);
    $bill_nm_altotl = preg_replace('/\s+/', '', $ftch_valtn->bill_nm_altotl);

    //$date = date('Y-m-d');
    $get_dtl = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `status` = '1' AND proj='$p_id' AND subpr_name='$sub_id' AND unitname='$unit_name' ");
    $ftch_dtl = mysqli_fetch_object($get_dtl);  
    $get_id = $ftch_dtl->id;

    //$result = mysqli_query($con,"SELECT x.*, y.unit, y.id as untbmsid FROM `resco_untbill_details` x LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` WHERE x.`pid`='$get_id' AND x.status='1' ORDER BY y.unit ASC"); 

    $result = mysqli_query($con,"SELECT x.*, y.unit, y.id as untbmsid, TRIM(z.`device_key`) as devkey, z.device_name FROM `resco_untbill_details` x LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` LEFT JOIN resco_device_details z ON y.unit = z.unit WHERE x.`pid`='$get_id' AND x.status='1' AND z.project = '$p_id' and z.sub_project='$sub_id' AND z.apval_status='2' AND z.category ='Meter' GROUP BY z.unit ORDER BY y.unit ASC");
    $i ='0';
    ?>
    <fieldset>
      <input type="hidden" name="bil_invicno" value="<?php echo $bill_nm_altotl; ?>" id="bil_invicno">  
      <div class="panel-body">
        <div class="table-responsive">
          <!-- <table border="1px solid" class="table table-striped" id="dolrtbl"> -->
          <table id="dolrtbl" class="table table-striped table-hover table-bordered">
            <thead style="background-color:#bec3ac;">
              <th><input type="checkbox" id="choose_unt_all" name="choose_unt_all" class="form-check-input"/>Sl No.</th>
              <th>UNIT/BMS</th>
              <th>Capacity</th>
              <th>Bill Date</th>
              <th>Previous Date</th>
              <th>Previous Reading</th>
              <th>Present Reading </th>
              <th>Gen</th>
            </thead>
            <tbody>
              <?php
                while($fetch=mysqli_fetch_object($result))  
                {
                  $i++;
                  $get_prevdt = mysqli_query($con, "SELECT * FROM `resco_bill_unitvalu` WHERE `prj_id`='$p_id' AND `sub_pid`='$sub_id' AND `grupbms`='$unt_id'  AND indibisulbms_id= '$fetch->untbmsid' AND `bill_dt`='$prevdt_dat' ORDER BY id DESC LIMIT 1");
                  $ftch_prevdt = mysqli_fetch_object($get_prevdt);
                  //$get_prevdt_data = $ftch_prevdt->bill_dt; 

                  $date1 = $prevdt_dat;
                  ?>
                  <tr>
                    <td>
                      <?php echo $i; ?>
                      <input type="checkbox" name="chkc[]" value="" id="ch<?php echo $i;?>" class="chcl"> 
                    </td>
                    <td>
                      <?= $fetch->unit; ?>
                      <input type="hidden" name="indibisulbms_id[]" value="<?= $fetch->untbmsid; ?>" id="indibisulbms_id<?= $i;?>"> 
                    </td>
                    <td>
                      <?php
                      $inverter_capacity = mysqli_query($con,"SELECT SUM(`ac_capacity`) as `total_capacity` FROM `resco_device_details` WHERE `project`= '$p_id' AND `sub_project` = '$sub_id' AND `unit` = '$fetch->unit' AND `status` = '1' AND apval_status='2' AND category ='Inverter'");
                      $inverter_val =mysqli_fetch_object($inverter_capacity);

                      $total_capacity = ($inverter_val->total_capacity !='') ? $inverter_val->total_capacity : '0'; 
                      echo $total_capacity;
                      ?>
                      <input type="hidden" name="plant_capcity[]" value="<?= $total_capacity; ?>" id="plant_capcity<?= $i;?>"> 
                    </td>
                    <td>
                      <?php  echo $date; ?>
                      <input type="hidden" name="bill_dt[]" value="<?php echo $date; ?>" id="bill_dt<?php echo $i;?>"> 
                    </td>
                    <td>
                      <?php echo $date1 ;?>
                      <input type="hidden" name="prev_dt[]" id="prev_dt<?php echo $i; ?>" value="<?php echo $date1; ?>">
                    </td>
                    <td width="15%">
                      <?php                                     
                      // $get_prevrd = mysqli_query($con, "SELECT * FROM `resco_bill_unitvalu` WHERE `prj_id`='$p_id' AND `sub_pid`='$sub_id' AND `grupbms`='$unt_id' AND indibisulbms_id= '$fetch->untbmsid' ORDER BY id DESC LIMIT 1");
                      // $ftch_prevrd = mysqli_fetch_object($get_prevrd);
                                              
                      // $prevread = ($ftch_prevrd->prev_read !=0 ) ? $ftch_prevrd->prev_read : 000 ;
                      // $editable = ($ftch_prevrd->prev_read !=0) ? "readonly" : "";     
                      $prevread = ($ftch_prevdt->pr_reading !=0 ) ? $ftch_prevdt->pr_reading : 000 ;
                      $editable = ($ftch_prevdt->pr_reading !=0) ? "readonly" : "";                                
                      ?> 
                      <input type="text" name="prev_read[]" id="prev_read<?=$i?>" data-id="<?=$i?>" class="form-control prevrdcalalamnt key" value="<?= number_format((float)$prevread, 2, '.', ''); ?>" onkeyup="ttlamnt();"<?= $editable ?> >
                      <?php $total_prevrd += $prevread; ?>
                    </td>
                    <td>
                      <?php
                      $totl_pr_read = $totl_genratn = 0; 
                      $get_devky= mysqli_query($con,"SELECT  TRIM(`device_key`) AS device_key  FROM `resco_device_details` WHERE `project`= '$p_id' AND `sub_project` = '$sub_id' AND `unit` = '$fetch->unit' AND `status` = '1' AND apval_status='2' AND category ='Meter' ORDER BY id DESC");
                      if(mysqli_num_rows($get_devky) >0)
                      {
                        while($ftch_dvcky=mysqli_fetch_object($get_devky)) 
                        {
                          $dkey=$ftch_dvcky->device_key;

                          $get_lstrecord=mysqli_query($con,"SELECT x.unitkey_id, x.Total_AC_Active_Energy as totl_ac_ctengry  
                            FROM `resco_trackso_untdatadtls` AS x
                            LEFT JOIN resco_tracso_unit AS y ON y.unit_key = x.unitkey_id
                            WHERE x.unitkey_id = '".$dkey."' AND DATE(x.Trackso_Date) BETWEEN '".$date1."' AND '".$date."' ORDER BY x.Trackso_Date DESC LIMIT 1 ");          
                          $ftch_lastrecord = mysqli_fetch_object($get_lstrecord);

                          $sum_val = $ftch_lastrecord->totl_ac_ctengry ;
                          $totl_pr_read += $sum_val;
                          //$totl_sum_prentrd += $sum_val;
                        }
                      }
                      $tot_presnt_read += $totl_pr_read;
                      ?>
                        <input type="text" name="pr_reading[]" id="pr_reading<?php echo $i;?>" value="<?php echo number_format((float)$totl_pr_read, 2, '.', '');?>" class="form-control presnt_reading key prsnt_choos_ck" onkeyup="ttlamnt1();">
                        <input type="hidden" name="trackso_ctual_rd[]" id="trackso_ctual_rd<?php echo $i;?>" value="<?=$totl_pr_read?>">
                    </td>
                    <td>
                      <?php 
                      //$genratn_pr = $prevread-$totl_pr_read;
                      $genratn_pr = $totl_pr_read-$prevread;
                      ?>
                      <input type="text" name="genration[]" id="genration<?php echo $i;?>" value="<?php echo number_format((float)$genratn_pr, 2, '.', '');?>" class="form-control genration_cls" readonly>
                      <?php $tolal_gen += $genratn_pr; ?>
                    </td>
                  </tr>
                  <script>
                    $(document).ready(function(){
                      $('#pr_reading<?php echo $i;?>').prop('readonly', true);
                        $('#ch<?php echo $i;?>').change(function(){
                          if($(this).is(':checked')){

                          $('#pr_reading<?php echo $i;?>').prop('readonly', false);
                        }    
                        else{
                          $('#pr_reading<?php echo $i;?>').prop('readonly', true);
                        }
                      });
                    });
                  </script>
                  <script>
                    $(document).ready(function(){
                      function calc(){
                      var result = (parseFloat($('#pr_reading<?php echo $i;?>').val()) - parseFloat($('#prev_read<?php echo $i;?>').val()));
                      $('#genration<?php echo $i;?>').val(result.toFixed(2));
                      }
                      $('.key').keyup(function(){
                          calc();
                          ttlamnt2();
                      });
                  });
                  </script>
                  <?php
                  //$totl_genratn += $genratn_pr;
                }                    
                ?>                                                
            </tbody>
            <tfoot>
              <td colspan="4"></td>
              <td>TOTAL</td>
              <td width="15%">
                <?php 
                //$sql_totprev_read = mysqli_query($con,"SELECT SUM(pr_reading) AS total_prevrd FROM resco_bill_unitvalu WHERE `prj_id`='$p_id' AND `sub_pid`='$sub_id' AND `grupbms`='$unt_id' ORDER BY id DESC LIMIT 1 ");
                //$ftch_totprev_read = mysqli_fetch_object($sql_totprev_read);
                ?>
                <input type="text" name="totl_prevrd" id="totl_prevrd" value="<?php echo number_format((float)$total_prevrd, 2, '.', ''); ?>" class="form-control" readonly>
              </td>
              <td width="15%">
                <input type="text" name="totl_presnt_rd" id="totl_presnt_rd" value="<?php echo number_format((float)$tot_presnt_read, 2, '.', ''); ?>" class="form-control totl_presnt_rd1" readonly>
              </td>
              <td>
                <input type="text" name="totl_genratn" id="totl_genratn" value="<?php echo number_format((float)$tolal_gen, 2, '.', ''); ?>" class="form-control totl_genratn" readonly>
              </td>
            </tfoot>
          </table>
        </div>
        <!-- uy -->
        <!-- /.table-responsive -->
        <input type="hidden" name="last_prevt_date" id="last_prevt_date" value="<?php echo $prevdt_dat;?>">
      </div>
      <div class="col-lg-12">
        <div class="col-lg-9">
          <div class="form-group">
            <!-- <label for="reason">Reason :</label> -->
            <textarea class="form-control" style="resize: none;" rows="3" name="reason_msg" id="reason_msg" placeholder="Mention the Reason of Update" required></textarea>
          </div>
          <div class="row" id="errordiv3" style="display: none;padding-left:20px;">
            <strong style="color:red;" id="errormsg3"></strong>
          </div>
        </div>
        <div class="col-lg-3">
          <input type="submit" name="untbil_sbmt" id="untbil_sbmt" value="UPDATE" class="btn btn-success mr-2" style="float: right; margin-right: 20px; margin-bottom: 20px; margin-top: 30px; display: block;"> 
        </div>
      </div>
      <!-- </form> -->
      <!-- /.panel-body -->
    </fieldset>
    <?php
    $all_bal=0;
    $from_date = date('d-m-Y', strtotime($prevdt_dat));
    $to_date = date('d-m-Y', strtotime($date));
    $cust_id = $unt_id;
    $orgns = $db->shownamefromidAlt("ptype_org","prj_project","id=$p_id");

    $en_ledgdtls=$db->getEPCstatement1($from_date,$to_date,$orgns,$cust_id);
    $ledgdtls=json_decode($en_ledgdtls,true);
    $ob=$ledgdtls['ob'];
    if(isset($ledgdtls['filter_ledg_array'])){
      $filter_ledg_array=$ledgdtls['filter_ledg_array'];    
    }
    if(count($filter_ledg_array)>0)
    {
      foreach ($filter_ledg_array as $key => $custrec) 
      {
        $all_bal+=$bal=$custrec['bal'];
      }
      //$all_bal1=number_format((float)$all_bal, 2, '.', '');
    }
    //echo"<br><pre>";print_r($ledgdtls);echo"</pre>";exit();
    ?>
    <fieldset style=" margin-top: 30px;">
      <div class="col-lg-12">
        <table class="table table-striped">
          <thead>
            <tr style="background-color: #eca0a0; ">
              <!-- <th>Sequence</th> -->
              <th>Field Code</th>
              <th>Details</th>
              <th>Rate</th>
              <th>Calculation</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
          <?php
              $j=0;
              $vlu = 0;
              $get_cacultnid = mysqli_query($con, "SELECT * FROM `resco_unitwise_calcultn` WHERE `project`='$p_id' AND `sub_p`='$sub_id' AND `unitnm`='$unt_id' AND `fst_status_apvl`='1' AND `secnd_status_apvl`='1' ORDER BY id DESC LIMIT 1");
              $ftch_calcultn= mysqli_fetch_object($get_cacultnid);
              $lst_calcltn_id = $ftch_calcultn->id;

              $get_details= mysqli_query($con, "SELECT * FROM `resco_unitwise_calcultn_detls` WHERE `prj_id`='$lst_calcltn_id' AND `status`='1' ORDER BY id ASC");
            
              while($fetch_fld=mysqli_fetch_object($get_details))
              {
                
              ?>    
                <tr class="validate_field">
                  <!-- <td>
                    <input type="hidden" name="ad_num" value="<?php echo $j;?>" class="form-control ad_num">
                      <?php echo $j;?>
                  </td> -->
                  <td>
                    <input type="hidden" name="fild_cod[]" id="fild_cod<?php echo $j;?>" value="<?php echo $fetch_fld->fild_cod;?>" class="form-control fild_cod" data-id="<?php echo $j;?>">
                       <b><?php echo $fetch_fld->fild_cod;?></b>
                  </td>
                  <td>
                      <input type="hidden" name="details_nm[]" id="details_nm<?php echo $j;?>" value="<?php echo $fetch_fld->details_nm;?>" class="form-control details_nm">
                      <b><?php  echo $fetch_fld->details_nm;?></b>
                  </td>
                  <td width="15%">
                    <div class="form-group">
                      <div class="input-group">
                        <?php 
                        if($j>=0 && $j<=6)
                        {
                          ?>
                          <b><?php echo $fetch_fld->rate_nm;?></b>
                          <input type="hidden" id="rate_nm<?php echo $j;?>" name="rate_nm[]" value="<?php echo $fetch_fld->rate_nm;?>" class="form-control" autocomplete="off" readonly="readonly">
                        <?php      
                        }
                        else
                        {
                        ?>
                          <input type="text" name="rate_nm[]" id="rate_nm<?php echo $j;?>" class="form-control rat" placeholder="Rate" autocomplete="off" value="<?php echo $fetch_fld->rate_nm;?>"  readonly="readonly" onkeypress="return isNumberKey(this, event);"> <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                        <?php
                        }
                        ?>  
                      </div>
                    </div>
                  </td>
                  <td width="15%">
                    <?php 
                    if($j>=0 && $j<=0)
                    {
                      $get_valtn = mysqli_query($con, "SELECT `unit_value` FROM `resco_valuation_add` WHERE `project_id`='$p_id' AND `subproject_id`='$sub_id' AND `status`= '1' AND `apvl_status` ='1' ORDER BY id DESC LIMIT 1");
                      $ftch_valtn = mysqli_fetch_object($get_valtn);
                      $unit_value = $ftch_valtn->unit_value;
                      ?>
                      <input type="text" id="caculatn_nm<?php echo $j;?>" class="form-control caculatn_nm" name="caculatn_nm[]" autocomplete="off" value="<?= $unit_value ?>" readonly>
                      <?php
                    }
                    else if($j>=1 && $j<=1)
                    {
                      ?>
                      <input type="text" id="caculatn_nm<?php echo $j;?>" class="form-control totl_genratn caculatn_nm" name="caculatn_nm[]" autocomplete="off" value="<?php echo number_format((float)$tolal_gen, 2, '.', ''); ?>" readonly>
                      <?php
                    }
                    else if($j>=2 && $j<=3)
                    {
                      ?>
                      <input type="text" id="caculatn_nm<?php echo $j;?>" class="form-control caculatn_nm" name="caculatn_nm[]" autocomplete="off" oninput="this.value = this.value.toUpperCase()" value="<?php echo $fetch_fld->caculatn_nm;?>" readonly>
                      <?php
                    }
                    else if($j>=4 && $j<=4)
                    {
                      ?>
                      <input type="text" id="caculatn_nm<?php echo $j;?>" class="form-control caculatn_nm" name="caculatn_nm[]" autocomplete="off" oninput="this.value = this.value.toUpperCase()" value="<?php echo number_format((float)$all_bal, 2, '.', ''); ?>" readonly>
                      <?php
                    }
                    else
                    {
                      ?>
                      <input type="text" id="caculatn_nm<?php echo $j;?>" class="form-control caculatn_nm" name="caculatn_nm[]" autocomplete="off" oninput="this.value = this.value.toUpperCase()" value="<?php echo $fetch_fld->caculatn_nm;?>" readonly>
                      <?php
                    }
                    ?>
                  </td>
                  <td width="20%">
                    <?php 
                    if($j>=0 && $j<=0)
                    {
                      $get_valtn = mysqli_query($con, "SELECT `unit_value` FROM `resco_valuation_add` WHERE `project_id`='$p_id' AND `subproject_id`='$sub_id' AND `status`= '1' AND `apvl_status` ='1' ORDER BY id DESC LIMIT 1");
                      $ftch_valtn = mysqli_fetch_object($get_valtn);
                      $unit_value = $ftch_valtn->unit_value;
                      ?>
                      <input type="text" name="totl_data_calcultn[]" id="totl_data_calcultn<?php echo $j;?>" class="form-control caculatn_nm totl_data_calcultn" value="<?= $unit_value ?>" readonly>
                      <?php
                    }
                    else if($j>=1 && $j<=1)
                    {
                      ?>
                      <input type="text" name="totl_data_calcultn[]" id="totl_data_calcultn<?php echo $j;?>" class="form-control totl_genratn caculatn_nm totl_data_calcultn" value="<?php echo number_format((float)$tolal_gen, 2, '.', ''); ?>" readonly>
                      <?php
                    }else{
                      ?>
                      <input type="text" name="totl_data_calcultn[]" id="totl_data_calcultn<?php echo $j;?>" class="form-control caculatn_nm totl_data_calcultn" readonly>
                      <?php
                    }
                    ?>
                  </td>

                </tr>
              <?php
              $j++;
              } 
              ?>
              <tr style="background-color: #d9d7d7;">
                <td colspan="3"></td>
                <th>Bill Value (D) </th>
                <th>
                  <input type="text" name="total_value_amnt" id="total_value_amnt" class="form-control" readonly>
                  <input type="hidden" name="totl_calc" id="totl_calc" class="form-control" readonly>
                </th>
              </tr>
          </tbody>
        </table>
        <!-- <input type="hidden" name="total_value_amnt1" id="total_value_amnt1"> -->
      </div>
    </fieldset>
  <?php
} ?>
    <!-----/ .------------>
    <script>
      function ttlamnt()
      {
        var getdata= 0;
        $(".prevrdcalalamnt").each(function()
        {
          getdata += +$(this).val();
        });
        var getdata = getdata.toFixed(2);
        $("#totl_prevrd").val(getdata);
        ttlamnt2();
      }
      function ttlamnt1()
      {
        var getdata= 0;
        $(".presnt_reading").each(function()
        {
          getdata += +$(this).val();
        });
        var getdata = getdata.toFixed(2);
        $("#totl_presnt_rd").val(getdata);
        totl();
        ttlamnt2();
      }
      function ttlamnt2()
      {
        var getdata= 0;
        $(".genration_cls").each(function()
        {
          getdata += +$(this).val();
        });
        var getdata = getdata.toFixed(2);
        $(".totl_genratn").val(getdata);
      }
      /*function totl_calc1()
      {
        var getdata1= 0;
        $(".totl_data_calcultn").each(function()
        {
          getdata1 += +$(this).val();
        });
        //alert(getdata1);
        var getdata1 = getdata1.toFixed(2);
        $("#totl_calc").val(getdata1);
      }*/
      $(document).ready(function(){
        ttlamnt2();
      });
    </script>
    <script>
      $(document).ready(function(){
        $('.prevrdcalalamnt,.presnt_reading').keypress(function(event) {
          if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
            event.preventDefault();
          }
        });
      });
    </script>
    <script>
      function totl(){
        if ($('#totl_presnt_rd').val() > 0) 
        {
          $('#untbil_sbmt').show();
        }
        else{
          $('#untbil_sbmt').hide();
        }
      }  
    </script>
    <script>
      $(document).ready(function(){
        $('#untbil_sbmt').hide();
        totl();
      });
      //message Notification
      $(document).ready(function(){
        $('#untbil_sbmt').click(function(){
          var reason=$("#reason_msg").val();
          if(reason==""){
            $("#errormsg3").text("! Reason is Mandatory");
            $("#errordiv3").show().delay(5000).fadeOut();
            return false;
          }
          else{
            return true;
          }
        });
      });
      /*$(document).ready(function(){
        $('#untbil_sbmt').click(function(){
          let error = 0;
          $('.prevrdcalalamnt').each(function() {
            let data_id = $(this).attr('data-id');                   
            let prev_read = $('#prev_read'+data_id).val(),
            presnt_read = $('#pr_reading'+data_id).val(),
            trackso_ctual_rd = $('#trackso_ctual_rd'+data_id).val();
            // console.log(presnt_read);
            if( parseFloat(prev_read) > parseFloat(presnt_read) )
            {                        
              error += 1;
              $('#pr_reading'+data_id).css('color','red');
              alert("Previous Reading Cannot Be More Than Present Reading");
                
              // $('#tblmsg'+data_id).html("Previous Reading Cannot Be More Than Present Reading");
              // $('#errortbl').show().delay(6000).fadeOut();
            }
            else if(parseFloat(presnt_read) > parseFloat(trackso_ctual_rd)) {

              error += 1;
              $('#pr_reading'+data_id).css('color','red');
              alert("Present Reading Cannot Be More Than This Reading = " + trackso_ctual_rd);
              // $('#tblmsg').html("Present Reading Cannot Be More Than This Reading = " + trackso_ctual_rd);
              // $('#errortbl').show().delay(6000).fadeOut();
            } 
            else
            {
              $('#pr_reading'+data_id).css('color','green');
            } 
          });
          if(error > 0)
          {
              return false; 
          }
        });
      });*/
    </script> 
    <script>
      $(document).ready(function(){
        var caculatn_nm=[];
        var fild_cod=[];
        $('.fild_cod').each(function() { 
          //selectednumbers[i] = $(selected).val();  
          let data_id1 = $(this).attr('data-id');               
         caculatn_nm.push($('#caculatn_nm'+data_id1).val());
             fild_cod.push($('#fild_cod'+data_id1).val());
        });
          //alert(caculatn_nm);
          //console.log(caculatn_nm);
          //console.log(fild_cod);
          $.ajax({
            url:'resco_ajax/resco_biling_ajax/get_unit_bill_calcultn.php',
            data:{fild_cod:fild_cod, caculatn_nm:caculatn_nm},
            type:'POST',
            dataType: 'json',   
            success:function(response){
              //var sd = $.trim(response);
              //$('#totl_data_calcultn'+data_id1).val(response);
              var len = response.length;
              //alert(len);
              for(var i=0; i<len; i++){
                $('#totl_data_calcultn'+[i]).val(response[i]);
                if(i==3){
                  $('#total_value_amnt').val(response[i]); /// get total value of append
                }
              }
              //totl_calc1();
            }
          });
        //});
      });
    </script>  
    <script>
      $(document).ready(function(){

        $('.key').keyup(function(){
          totl_value_clculation();
          //totl_calc1();
        });
      });
      function totl_value_clculation(){
        var caculatn_nm=[];
        var fild_cod=[];
        $('.fild_cod').each(function() { 
          let data_id1 = $(this).attr('data-id');               
           caculatn_nm.push($('#caculatn_nm'+data_id1).val());
           fild_cod.push($('#fild_cod'+data_id1).val());
        });
        //alert(caculatn_nm);
        //alert(fild_cod);
        //console.log(caculatn_nm);
        //console.log(fild_cod);
        $.ajax({
          url:'resco_ajax/resco_biling_ajax/get_unit_bill_calcultn.php',
          data:{fild_cod:fild_cod, caculatn_nm:caculatn_nm},
          type:'POST',
          dataType: 'json',   
          success:function(response){
            //var sd = $.trim(response);
            var len = response.length;
            //alert(len);
            for(var i=0; i<len; i++){
              $('#totl_data_calcultn'+[i]).val(response[i]);
              if(i==3){
                $('#total_value_amnt').val(response[i]); /// get total value of append
              }
              //totl_calc1();
            }
          }

        });
        
      }
    </script>
    <script>
      $(document).ready(function() {
        $('#choose_unt_all').click(function() {
          $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
          if ($("#choose_unt_all").is(":checked")) {
            $('.prsnt_choos_ck').removeAttr('readonly');  
          }else{
            $('.prsnt_choos_ck').attr('readonly', 'readonly');
          }
        });

      });
    </script>
  