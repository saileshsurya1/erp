<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['s_id']))
{
  
  $aset_no = $_POST['s_id'];

  $dueryer = mysqli_query($con,"SELECT * FROM `aset_km_reading` WHERE `asset_no` ='$aset_no' ORDER BY id DESC LIMIT 1");
  $ftch_maintain = mysqli_fetch_object($dueryer);
  ?>	
  <fieldset>
    <legend><h5>Tyre Change:</h5></legend>				
    <div class="row">
  						<div class="col-lg-3">
                           <div class="form-group">
                              <label for="last_r_km_tyre">Last Reading Km:</label>
                              <input type="text" name="last_r_km_tyre" id="last_r_km_tyre" class="form-control" value="<?php echo $ftch_maintain->km_reading ;?>">
                            </div>
                          </div>
                          <div class="col-lg-3">
                           <div class="form-group">
                              <label for="last_r_dt_tyre">Present Reading Km:</label>
                              <input type="text" name="present_r_km_tyre" id="present_r_km_tyre" class="form-control">
                            </div>
                            </div>
                            <div class="col-lg-3">
                            <div class="form-group">
                              <label for="amount_tyre">Amount:</label>
                              <input type="text" name="amount_tyre" id="amount_tyre" class="form-control">
                            </div>
                          </div>
                        </div>
                         <div class="row">
                          <div class="col-lg-3">
                           <div class="form-group">
                              <label for="last_r_dt">Last Reading Date:</label>
                              <input type="text" name="last_r_dt_tyre" id="last_r_dt_tyre" class="form-control" value="<?php echo $ftch_maintain->reading_date ;?>">
                            </div>
                          </div>
                          <div class="col-lg-3">
                           <div class="form-group">
                              <label for="present_r_dt">Present Reading Date:</label>
                              <input type="text" name="present_r_dt_tyre" id="present_r_dt_tyre" class="form-control" >
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="form-group">
                              <label for="amount_tyre_dt">Amount:</label>
                              <input type="text" name="amount_tyre_dt" id="amount_tyre_dt" class="form-control">
                            </div>
                          </div>
                         </div>
                       </fieldset>
                          <?php
                      }
                      ?>
                      <script type="text/javascript">
                        $(document).ready(function(){

                          $('#present_r_dt_tyre').datetimepicker({

                            format:'YYYY-MM-DD',

                            widgetPositioning:{
                            horizontal: 'auto',
                            vertical: 'bottom'

                            }
                          });
                        });
                      </script>