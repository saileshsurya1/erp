<?php require_once('../../config.php'); ?>


<?php

if(isset($_POST['x'])) 
{ 
$id = $_POST['x'];
$from = $_POST['from'];
$to = $_POST['to'];
  for($i=0;$i<$id;$i++){
  ?>   

  <script>
    $(document).ready(function(){

      $("#loc0").val('<?php echo $from; ?>');
      $("#loc0").attr('readonly',true);
      $("#dis0").attr('readonly',true);
      $("#dis0").val('<?php echo "0"; ?>');
      $("#loc<?php echo $id-1; ?>").val('<?php echo $to; ?>');
      $("#loc<?php echo $id-1; ?>").attr('readonly',true);

    })
      </script>  

          <div class="col-lg-12">
                   <div class="col-lg-4">  
                                    <div class="form-group">
                                      <label for="sl">SL NO</label>
              <input type="text" name="sl[]" id="sl" placeholder="Serial No" value="Location <?php echo $i + 1 ;?>" class="form-control" autocomplete="off" readonly>

                                  </div>
                                  </div>


              <input type="hidden" name="order_no[]" id="order_no" value="<?php echo $i + 1 ;?>" class="form-control" autocomplete="off" readonly>

                                  <div class="col-lg-4">  
                                    <div class="form-group">
                                     <label for="loc_available">Locations Available</label>
                                     <input type="text" name="loc[]" id="loc<?php echo $i;?>" placeholder="Location Name" value="" class="form-control" autocomplete="off" required>
                                                    
                                    </div>
                                </div> 
                                  
                         <div class="col-lg-4">  
                                    <div class="form-group">
                                     <label for="distance">Distance</label>
                                    <input type="text" name="dis[]" id="dis<?php echo $i;?>" placeholder="Distance" class="form-control dis" autocomplete="off" required>
                                  </div>

                            </div>

     </div>

 <?php } ?>


<?php } ?>