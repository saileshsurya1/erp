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
$last_Billdt = $_POST['last_Billdt'];

$get_check_alldtls = mysqli_query($con, "SELECT * FROM `resco_bill_unitvalu_invice` WHERE `p_id`='$p_id' AND `sub_id`='$sub_id' AND `grupbmsid`='$unt_id' AND apval_status!='7' ORDER BY id DESC LIMIT 1");
$ftch_check_alldtls = mysqli_fetch_object($get_check_alldtls);
if(mysqli_num_rows($get_check_alldtls) == 0)
{
  $get_opnbaldtls = $db->getRecordsfromDatabase("opnbalamt,opnbal_date","resco_opening_balance","seltypname=$unt_id","","");
  $ftch_opn_dtls= $get_opnbaldtls->fetch_object();
  $opn_balamt = $ftch_opn_dtls->opnbalamt;
  $opnbal_date = $ftch_opn_dtls->opnbal_date;
  if($opn_balamt!='')
  {
    if($opnbal_date <= $date)
    {
      $get_valtn = mysqli_query($con, "SELECT billing_name AS bill_nm_altotl FROM resco_valuation_add WHERE `project_id`='$p_id' AND `subproject_id`='$sub_id' ORDER BY id DESC LIMIT 1");
      $ftch_valtn = mysqli_fetch_object($get_valtn);
      $bill_nm_altotl = preg_replace('/\s+/', '', $ftch_valtn->bill_nm_altotl);

      //$date = date('Y-m-d');
      $get_dtl = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `status` = '1' AND proj='$p_id' AND subpr_name='$sub_id' AND unitname='$unit_name' ");
      $ftch_dtl = mysqli_fetch_object($get_dtl);  
      $get_id = $ftch_dtl->id;

      //$result = mysqli_query($con,"SELECT x.*, y.unit, y.id as untbmsid FROM `resco_untbill_details` x LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` WHERE x.`pid`='$get_id' AND x.status='1' ORDER BY y.unit ASC");

      $result = mysqli_query($con,"SELECT x.*, y.unit, y.id as untbmsid FROM `resco_untbill_details` x LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` WHERE x.`pid`='$get_id' AND x.status='1' ORDER BY y.unit ASC"); 
      //$result = mysqli_query($con,"SELECT x.*, y.unit, y.id as untbmsid, COUNT(y.id) AS untbms,TRIM(z.`device_key`) as devkey, z.device_name FROM `resco_untbill_details` x LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` LEFT JOIN resco_device_details z ON y.unit = z.unit WHERE x.`pid`='$get_id' AND x.status='1' AND z.project = '$p_id' and z.sub_project='$sub_id' AND z.apval_status='2' AND z.category ='Meter' GROUP BY z.unit ORDER BY y.unit ASC");
      $i ='0';
      ?>
      <fieldset>
        <input type="hidden" name="bil_invicno" value="<?php echo $bill_nm_altotl; ?>" id="bil_invicno">  
        <div class="panel-body">
          <div class="table-responsive">
            <!-- <table border="1px solid" class="table table-striped" id="dolrtbl"> -->
            <table id="dolrtbl" class="table table-striped table-hover table-bordered">
              <thead style="background-color:#bec3ac;">
                <th><input type="checkbox" id="choose_unt_all" name="choose_unt_all" class="form-check-input"/> Sl No.</th>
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
                    $get_prevdt = mysqli_query($con, "SELECT * FROM `resco_bill_unitvalu` WHERE `prj_id`='$p_id' AND `sub_pid`='$sub_id' AND `grupbms`='$unt_id'  AND indibisulbms_id= '$fetch->untbmsid' AND apval_status!='7' ORDER BY id DESC LIMIT 1");
                    $ftch_prevdt = mysqli_fetch_object($get_prevdt);
                    //$get_prevdt_data = $ftch_prevdt->bill_dt; 

                    $date1 = ($ftch_prevdt->bill_dt !='') ? $ftch_prevdt->bill_dt : $date;
                    ?>
                    <tr>
                      <td>
                        <?php echo $i; ?>
                        <input type="checkbox" name="chkc[]" value="" id="ch<?php echo $i;?>" class="chcl" data-id="<?=$i?>"> 
                      </td>
                      <td>
                        <?= $fetch->unit; ?>
                        <input type="hidden" name="indibisulbms_id[]" value="<?= $fetch->untbmsid; ?>" id="indibisulbms_id<?= $i;?>"> 
                      </td>
                      <td>
                        <?php
                        $inverter_capacity = mysqli_query($con,"SELECT SUM(`ac_capacity`) as `total_capacity` FROM `resco_device_details` WHERE `project`= '$p_id' AND `sub_project` = '$sub_id' AND `unit` = '$fetch->untbmsid' AND `status` = '1' AND apval_status='2' AND category ='Inverter'");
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
                        <?php //$total_prevrd += $prevread; ?>
                      </td>
                      <td>
                        <?php
                        $totl_pr_read = $totl_genratn = 0; 
                        $get_devky= mysqli_query($con,"SELECT  TRIM(`device_key`) AS device_key  FROM `resco_device_details` WHERE `project`= '$p_id' AND `sub_project` = '$sub_id' AND `unit` = '$fetch->untbmsid' AND `status` = '1' AND apval_status='2' AND category ='Meter' ORDER BY id DESC");
                        if(mysqli_num_rows($get_devky) >0)
                        {
                          while($ftch_dvcky=mysqli_fetch_object($get_devky)) 
                          {
                            $dkey=$ftch_dvcky->device_key;

                            $q = "SELECT x.unitkey_id, x.Total_AC_Active_Energy AS totl_ac_ctengry  
                              FROM `resco_trackso_untdatadtls` x
                              WHERE x.unitkey_id = '".$dkey."' AND DATE(x.Trackso_Date) BETWEEN '".$date1."' AND '".$date."' ORDER BY x.Trackso_Date DESC LIMIT 1 ";
                            $get_lstrecord=mysqli_query($con,$q);
                            $ftch_lastrecord = mysqli_fetch_object($get_lstrecord);

                            $sum_val = $ftch_lastrecord->totl_ac_ctengry ;
                            $totl_pr_read += $sum_val;
                            //$totl_sum_prentrd += $sum_val;
                          }
                        }
                        //$tot_presnt_read += $totl_pr_read;
                        ?>
                          <input type="text" name="pr_reading[]" id="pr_reading<?php echo $i;?>" value="<?php echo number_format((float)$totl_pr_read, 2, '.', '');?>" class="form-control presnt_reading key prsnt_choos_ck" onkeyup="ttlamnt1();" autocomplete="off">
                          <input type="hidden" name="trackso_ctual_rd[]" id="trackso_ctual_rd<?php echo $i;?>" value="<?=$totl_pr_read?>">
                          <p id="errortbl" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="tblmsg"></strong>   
                          </p>
                      </td>
                      <td>
                        <?php 
                        //$genratn_pr = $prevread-$totl_pr_read;
                        $genratn_pr = $totl_pr_read-$prevread;
                        ?>
                        <input type="text" name="genration[]" id="genration<?php echo $i;?>" value="<?php echo number_format((float)$genratn_pr, 2, '.', '');?>" class="form-control genration_cls" readonly>
                        <?php //$tolal_gen += $genratn_pr; ?>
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
                    $tolal_gen += $genratn_pr;
                    $tot_presnt_read += $totl_pr_read;
                    $total_prevrd += $prevread;
                    ///$untbms_cunt = $fetch->untbmsid;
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
          <input type="hidden" name="last_prevt_date" id="last_prevt_date" value="<?php echo $date1;?>">
        </div>
        <div class="col-lg-12">
          <div class="col-lg-9">
            <div class="form-group">
              <!-- <label for="reason">Reason :</label> -->
              <textarea class="form-control" style="resize: none;" rows="3" name="reason_msg" id="reason_msg" placeholder="Mention the Message" required></textarea>
            </div>
            <div class="row" id="errordiv3" style="display: none;padding-left:20px;">
              <strong style="color:red;" id="errormsg3"></strong>
            </div>
          </div>
          <div class="col-lg-3">
            <?php
            if($ftch_prevdt->bill_dt == $date)
            {
              ?>
              <button class="btn btn-success mr-2" onclick="return confirm('Today Bill Raised');" style="float: right; margin-right: 20px; margin-bottom: 20px; margin-top: 30px; display: block;">SUBMIT</button>
              <?php
            }
            else{
              ?>
              <input type="submit" name="untbil_sbmt" id="untbil_sbmt" value="SUBMIT" class="btn btn-success mr-2" style="float: right; margin-right: 20px; margin-bottom: 20px; margin-top: 30px; display: block;"><?php
            }
            ?>
          </div>
          <?php
            /*$cuntunt = mysqli_query($con,"SELECT COUNT(x.id) AS numrow FROM `resco_untbill_details` x LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` WHERE x.`pid`='$get_id' AND x.status='1'");
            $rwdt = $cuntunt->fetch_object();
            if($rwdt->numrow == $untbms_cunt)
            {
              if($ftch_prevdt->bill_dt == $date)
              {
                ?>
                <button class="btn btn-success mr-2" onclick="return confirm('Today Bill Raised');" style="float: right; margin-right: 20px; margin-bottom: 20px; margin-top: 30px; display: block;">SUBMIT</button>
                <?php
              }
              else{
                ?>
                <input type="submit" name="untbil_sbmt" id="untbil_sbmt" value="SUBMIT" class="btn btn-success mr-2" style="float: right; margin-right: 10px; margin-bottom: 10px; margin-top: 10px; display: block;"><?php
              }
            }else{
              ?>
              <button class="btn btn-success mr-2" onclick="return confirm('Sorry, Total <?=$rwdt->numrow;?> UNIT/BMS Reading Not Comming ');" style="float: right; margin-right: 10px; margin-bottom: 10px; margin-top: 10px; display: block;">SUBMIT</button>
              <?php
            }*/
          ?>
        </div>
        <!-- </form> -->
        <!-- /.panel-body -->
      </fieldset>
      <?php
      $from_date = date('d-m-Y', strtotime($date));
      $to_date = date('d-m-Y', strtotime($date1));
      $cust_id = $unt_id;
      $orgns = $db->shownamefromidAlt("ptype_org","prj_project","id=$p_id");

      $en_ledgdtls=$db->getEPCstatement1($from_date,$to_date,$orgns,$cust_id);
      $ledgdtls=json_decode($en_ledgdtls,true);
      $ob=$ledgdtls['ob'];
      //echo"<br><pre>";print_r($ledgdtls);echo"</pre>";exit();
      ?>
      <fieldset style=" margin-top: 20px;">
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
                $get_cacultnid = mysqli_query($con, "SELECT * FROM `resco_unitwise_calcultn` WHERE `project`='$p_id' AND `sub_p`='$sub_id' AND `unitnm`='$unt_id' AND `fst_status_apvl`='1' AND `secnd_status_apvl`='1' AND aplicbl_date<='$date' ORDER BY id DESC LIMIT 1");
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
                        <input type="text" id="caculatn_nm<?php echo $j;?>" class="form-control caculatn_nm" name="caculatn_nm[]" autocomplete="off" oninput="this.value = this.value.toUpperCase()" value="<?php echo $ob;?>" readonly>
                        <?php
                      }
                      else{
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
                      }
                      else if($j>=2 && $j<=3)
                      {
                        ?>
                        <input type="text" name="totl_data_calcultn[]" id="totl_data_calcultn<?php echo $j;?>" class="form-control caculatn_nm totl_data_calcultn" readonly>
                        <?php
                      }
                      else if($j>=4 && $j<=4)
                      {
                        ?>
                        <input type="text" name="totl_data_calcultn[]" id="totl_data_calcultn<?php echo $j;?>" class="form-control caculatn_nm totl_data_calcultn" readonly>
                        <?php
                      }
                      else{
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
          <div class="row" id="errordiv4" style="display: none;padding-left:20px;">
            <center><strong style="color:red;" id="errormsg4"></strong></center>
          </div>
          <!-- <input type="hidden" name="total_value_amnt1" id="total_value_amnt1"> -->
        </div>
      </fieldset>
      <?php
    }
    else{
      echo "<h3 style='color:red; text-align:center;'>You Can Not Bill Raised Before This Date-" .$opnbal_date. " </h3>";
    }
  }else{
    echo "<h3 style='color:red; text-align:center;'>Opening Balance Not Set For This UNIT NAME-" .$unit_name. "</h3>";
  }

}
else
{
  if($last_Billdt == $date){
    echo "<h3 style='color:red; text-align:center;'>Today Bill Raised</h3>";
  }
  else{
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

    $result = mysqli_query($con,"SELECT x.*, y.unit, y.id as untbmsid FROM `resco_untbill_details` x LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` WHERE x.`pid`='$get_id' AND x.status='1' ORDER BY y.unit ASC"); 
    //$result = mysqli_query($con,"SELECT x.*, y.unit, y.id as untbmsid, COUNT(y.id) AS untbms,TRIM(z.`device_key`) as devkey, z.device_name FROM `resco_untbill_details` x LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` LEFT JOIN resco_device_details z ON y.unit = z.unit WHERE x.`pid`='$get_id' AND x.status='1' AND z.project = '$p_id' and z.sub_project='$sub_id' AND z.apval_status='2' AND z.category ='Meter' GROUP BY z.unit ORDER BY y.unit ASC");
    $i ='0';
    ?>
    <fieldset>
      <input type="hidden" name="bil_invicno" value="<?php echo $bill_nm_altotl; ?>" id="bil_invicno">  
      <div class="panel-body">
        <div class="table-responsive">
          <!-- <table border="1px solid" class="table table-striped" id="dolrtbl"> -->
          <table id="dolrtbl" class="table table-striped table-hover table-bordered">
            <thead style="background-color:#bec3ac;">
              <th><input type="checkbox" id="choose_unt_all" name="choose_unt_all" class="form-check-input"/> Sl No.</th>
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
                  $get_prevdt = mysqli_query($con, "SELECT * FROM `resco_bill_unitvalu` WHERE `prj_id`='$p_id' AND `sub_pid`='$sub_id' AND `grupbms`='$unt_id'  AND indibisulbms_id= '$fetch->untbmsid' AND apval_status!='7' ORDER BY id DESC LIMIT 1");
                  $ftch_prevdt = mysqli_fetch_object($get_prevdt);
                  //$get_prevdt_data = $ftch_prevdt->bill_dt; 

                  $date1 = ($ftch_prevdt->bill_dt !='') ? $ftch_prevdt->bill_dt : $date;
                  ?>
                  <tr>
                    <td>
                      <?php echo $i; ?>
                      <input type="checkbox" name="chkc[]" value="" id="ch<?php echo $i;?>" class="chcl" data-id="<?=$i?>"> 
                    </td>
                    <td>
                      <?= $fetch->unit; ?>
                      <input type="hidden" name="indibisulbms_id[]" value="<?= $fetch->untbmsid; ?>" id="indibisulbms_id<?= $i;?>"> 
                    </td>
                    <td>
                      <?php
                      $inverter_capacity = mysqli_query($con,"SELECT SUM(`ac_capacity`) as `total_capacity` FROM `resco_device_details` WHERE `project`= '$p_id' AND `sub_project` = '$sub_id' AND `unit` = '$fetch->untbmsid' AND `status` = '1' AND apval_status='2' AND category ='Inverter'");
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
                      <?php //$total_prevrd += $prevread; ?>
                    </td>
                    <td>
                      <?php
                      $totl_pr_read = $totl_genratn = 0; 
                      $get_devky= mysqli_query($con,"SELECT  TRIM(`device_key`) AS device_key  FROM `resco_device_details` WHERE `project`= '$p_id' AND `sub_project` = '$sub_id' AND `unit` = '$fetch->untbmsid' AND `status` = '1' AND apval_status='2' AND category ='Meter' ORDER BY id DESC");
                      if(mysqli_num_rows($get_devky) >0)
                      {
                        while($ftch_dvcky=mysqli_fetch_object($get_devky)) 
                        {
                          $dkey=$ftch_dvcky->device_key;

                          $q = "SELECT x.unitkey_id, x.Total_AC_Active_Energy AS totl_ac_ctengry  
                            FROM `resco_trackso_untdatadtls` x
                            WHERE x.unitkey_id = '".$dkey."' AND DATE(x.Trackso_Date) BETWEEN '".$date1."' AND '".$date."' ORDER BY x.Trackso_Date DESC LIMIT 1 ";
                          $get_lstrecord=mysqli_query($con,$q);
                          $ftch_lastrecord = mysqli_fetch_object($get_lstrecord);

                          $sum_val = $ftch_lastrecord->totl_ac_ctengry ;
                          $totl_pr_read += $sum_val;
                          //$totl_sum_prentrd += $sum_val;
                        }
                      }
                      //$tot_presnt_read += $totl_pr_read;
                      ?>
                        <input type="text" name="pr_reading[]" id="pr_reading<?php echo $i;?>" value="<?php echo number_format((float)$totl_pr_read, 2, '.', '');?>" class="form-control presnt_reading key prsnt_choos_ck" onkeyup="ttlamnt1();" autocomplete="off">
                        <input type="hidden" name="trackso_ctual_rd[]" id="trackso_ctual_rd<?php echo $i;?>" value="<?=$totl_pr_read?>">
                        <p id="errortbl" style="display:none;" align="center">
                          <strong style="color:red;font-size: 10px;" id="tblmsg"></strong>   
                        </p>
                    </td>
                    <td>
                      <?php 
                      //$genratn_pr = $prevread-$totl_pr_read;
                      $genratn_pr = $totl_pr_read-$prevread;
                      ?>
                      <input type="text" name="genration[]" id="genration<?php echo $i;?>" value="<?php echo number_format((float)$genratn_pr, 2, '.', '');?>" class="form-control genration_cls" readonly>
                      <?php //$tolal_gen += $genratn_pr; ?>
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
                  $tolal_gen += $genratn_pr;
                  $tot_presnt_read += $totl_pr_read;
                  $total_prevrd += $prevread;
                  ///$untbms_cunt = $fetch->untbmsid;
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
        <input type="hidden" name="last_prevt_date" id="last_prevt_date" value="<?php echo $date1;?>">
      </div>
      <div class="col-lg-12">
        <div class="col-lg-9">
          <div class="form-group">
            <!-- <label for="reason">Reason :</label> -->
            <textarea class="form-control" style="resize: none;" rows="3" name="reason_msg" id="reason_msg" placeholder="Mention the Message" required></textarea>
          </div>
          <div class="row" id="errordiv3" style="display: none;padding-left:20px;">
            <center><strong style="color:red;" id="errormsg4"></strong></center>
          </div>
        </div>
        <div class="col-lg-3">
          <?php
          $next_result = mysqli_query($con,"SELECT `bill_dat`, `totl_presnt_rd_fst`, `totl_genratn_fst`,`apval_status` FROM `resco_bill_unitvalu_invice` WHERE `p_id`='$p_id' AND `sub_id`='$sub_id' AND `grupbmsid`='$unt_id' AND apval_status!='7' ORDER BY id DESC LIMIT 1"); 
          $next_fetch=mysqli_fetch_object($next_result);
          if($next_fetch->apval_status=='1')
          {

            if($ftch_prevdt->bill_dt == $date)
            {
              ?>
              <button class="btn btn-success mr-2" onclick="return confirm('Today Bill Raised');" style="float: right; margin-right: 20px; margin-bottom: 20px; margin-top: 30px; display: block;">SUBMIT</button>
              <?php
            }
            else{
              ?>
              <input type="submit" name="untbil_sbmt" id="untbil_sbmt" value="SUBMIT" class="btn btn-success mr-2" style="float: right; margin-right: 20px; margin-bottom: 20px; margin-top: 30px; display: block;"><?php
            }
          }
          else{
            ?>
            <button class="btn btn-success mr-2" onclick="return confirm('This Bill Can Be Raised After Approval');" style="float: right; margin-right: 20px; margin-bottom: 20px; margin-top: 30px; display: block;">SUBMIT</button>
            <?php
          }
          ?>
        </div>
        <?php
          /*$cuntunt = mysqli_query($con,"SELECT COUNT(x.id) AS numrow FROM `resco_untbill_details` x LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` WHERE x.`pid`='$get_id' AND x.status='1'");
          $rwdt = $cuntunt->fetch_object();
          if($rwdt->numrow == $untbms_cunt)
          {
            if($ftch_prevdt->bill_dt == $date)
            {
              ?>
              <button class="btn btn-success mr-2" onclick="return confirm('Today Bill Raised');" style="float: right; margin-right: 20px; margin-bottom: 20px; margin-top: 30px; display: block;">SUBMIT</button>
              <?php
            }
            else{
              ?>
              <input type="submit" name="untbil_sbmt" id="untbil_sbmt" value="SUBMIT" class="btn btn-success mr-2" style="float: right; margin-right: 10px; margin-bottom: 10px; margin-top: 10px; display: block;"><?php
            }
          }else{
            ?>
            <button class="btn btn-success mr-2" onclick="return confirm('Sorry, Total <?=$rwdt->numrow;?> UNIT/BMS Reading Not Comming ');" style="float: right; margin-right: 10px; margin-bottom: 10px; margin-top: 10px; display: block;">SUBMIT</button>
            <?php
          }*/
        ?>
      </div>
      <!-- </form> -->
      <!-- /.panel-body -->
    </fieldset>
    <?php
    $from_date = date('d-m-Y', strtotime($date));
    $to_date = date('d-m-Y', strtotime($date1));
    $cust_id = $unt_id;
    $orgns = $db->shownamefromidAlt("ptype_org","prj_project","id=$p_id");

    $en_ledgdtls=$db->getEPCstatement1($from_date,$to_date,$orgns,$cust_id);
    $ledgdtls=json_decode($en_ledgdtls,true);
    $ob=$ledgdtls['ob'];
    //echo"<br><pre>";print_r($ledgdtls);echo"</pre>";exit();
    ?>
    <fieldset style=" margin-top: 20px;">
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
            
              $get_cacultnid = mysqli_query($con, "SELECT * FROM `resco_unitwise_calcultn` WHERE `project`='$p_id' AND `sub_p`='$sub_id' AND `unitnm`='$unt_id' AND `fst_status_apvl`='1' AND `secnd_status_apvl`='1' AND aplicbl_date<='$date' ORDER BY id DESC LIMIT 1");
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
                      <input type="text" id="caculatn_nm<?php echo $j;?>" class="form-control caculatn_nm" name="caculatn_nm[]" autocomplete="off" oninput="this.value = this.value.toUpperCase()" value="<?php echo $ob;?>" readonly>
                      <?php
                    }
                    else{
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
                    }
                    else if($j>=2 && $j<=3)
                    {
                      ?>
                      <input type="text" name="totl_data_calcultn[]" id="totl_data_calcultn<?php echo $j;?>" class="form-control caculatn_nm totl_data_calcultn" readonly>
                      <?php
                    }
                    else if($j>=4 && $j<=4)
                    {
                      ?>
                      <input type="text" name="totl_data_calcultn[]" id="totl_data_calcultn<?php echo $j;?>" class="form-control caculatn_nm totl_data_calcultn" readonly>
                      <?php
                    }
                    else{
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
        <div class="row" id="errordiv4" style="display: none;padding-left:20px;">
          <strong style="color:red; text-align: center;" id="errormsg4"></strong>
        </div>
        <!-- <input type="hidden" name="total_value_amnt1" id="total_value_amnt1"> -->
      </div>
    </fieldset>
    <?php
  }
}
?>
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
          var total_value_amnt=$("#total_value_amnt").val();
          if(reason==""){
            $("#errormsg3").text("! Reason is Mandatory");
            $("#errordiv3").show().delay(5000).fadeOut();
            return false;
          }
          if(total_value_amnt==""){
            $("#errormsg4").text("! Bill Value (D) is Mandatory");
            $("#errordiv4").show().delay(5000).fadeOut();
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
                  $('#total_value_amnt').val(response[i]);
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
                $('#total_value_amnt').val(response[i]);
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

  