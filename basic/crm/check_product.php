<?php include("../config.php"); ?>



<?php
if(isset($_POST['m_id'])) {
$model_id = $_POST['m_id'];
  $sql = "SELECT * from `crm_product_details` where `id`=".$model_id;
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    
    while($fetch = mysqli_fetch_object($res)) { ?>
      <div class="col-lg-12" style="margin-top: 20px;">
                    <div class="col-lg-6">				
				    <div class="form-group">
                      <label for="Product">Product Name: </label>
					  <?php echo $fetch->model_name; ?>
                    </div>
					</div>
					<div class="col-lg-6">	
                    <div class="form-group">
                      <label for="Price">Price: </label>
                      &#8377; <?php echo $fetch->price; ?>
					  </div>
					</div>
				</div>
				<div class="col-lg-12">
                    <div class="col-lg-6">              
                    <div class="form-group">
                      <label for="Product">Features: </label>
                   <?php 
                      
                      $tfeatnquery = mysqli_query($con , "SELECT x.`unique_id`,y.* FROM `crm_product_details` x , `crm_product_features` y WHERE x.`unique_id` = y.`unique_id` AND x.`id` = $model_id AND y.`status` = '1'");
                          
               while($rows = mysqli_fetch_object($tfeatnquery)){
                     
                    echo "<ul><li>".$rows->features."</li></ul>";}?>
                    </div>
                    </div>
                    <div class="col-lg-6">  
                    <div class="form-group">
                      <label for="Price">Benefits: </label>
                      <?php 
                      
                      $benftquery = mysqli_query($con , "SELECT x.`unique_id`,y.* FROM `crm_product_details` x , `crm_product_benefits` y WHERE x.`unique_id` = y.`unique_id` AND x.`id` = $model_id AND y.`status` = '1'");
                          
               while($row = mysqli_fetch_object($benftquery)){
                     
                    echo "<ul><li>".$row->benefits."</li></ul>";}?>
                     
                      </div>
                    </div>
                </div>
                <div class="col-lg-12">
                      <label for="Product">Images: </label><br>
                      <?php 
                      $imgquery = mysqli_query($con , "SELECT x.`unique_id`,y.* FROM `crm_product_details` x , `crm_product_image` y WHERE x.`unique_id` = y.`unique_id` AND x.`id` = $model_id AND y.`status` = '1'");
                          
               while($imgsql = mysqli_fetch_object($imgquery)){
                    $imgs = $imgsql->prdt_img;
                    ?>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <?php
                            echo '<a href="../master_hr/product_images_crm/'.$imgs.'" data-lightbox="fa_idproof"><img src="../master_hr/product_images_crm/'.$imgs.'" width="260" class="thumbnail" height="150"></a>';
                            ?>
                        </div>
                    </div>            
                    <?php } ?>
                </div>
                 <link href="../css/lightbox.css" rel="stylesheet">
    <script src="../js/lightbox.js"></script>
    <script>
        lightbox.option({
          'resizeDuration': 200,
          'wrapAround': true
        })
    </script> 
<?php   
 }}} 
?>

