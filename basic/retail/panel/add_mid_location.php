<?php require_once('../../config.php'); ?>


<?php

if(isset($_POST['a'])) { 

  $id = $_POST['a'];
$from = $_POST['fr'];
$to = $_POST['t_o'];
  for($i=0;$i<$id;$i++){
  ?>   


  <script>
    $(document).ready(function(){


    })
      </script>  


          <div class="col-lg-12">
                   <div class="col-lg-4">  
                                    <div class="form-group">
                                      <label for="sl">SL NO</label>
              <input type="text" name="sl" id="sl" placeholder="Serial No" value="Location <?php echo $i + 1 ;?>" class="form-control" autocomplete="off" readonly>


                                    </div>
                                  </div>
                                  <div class="col-lg-4">  
                                    <div class="form-group">
                                     <label for="loc_available">Locations Available</label>
                                     <input type="text" name="loc" id="loc<?php echo $i;?>" placeholder="Location Name" value="" class="form-control" autocomplete="off" required>
                                                    
                                    </div>
                                </div> 
                                  
                         <div class="col-lg-4">  
                                    <div class="form-group">
                                     <label for="distance">Distance</label>
                                    <input type="text" name="dis" id="dis<?php echo $i;?>" placeholder="Distance" class="form-control dis" autocomplete="off" required>
                                  </div>

                            </div>

     </div>

 <?php } ?>


<?php } ?>
