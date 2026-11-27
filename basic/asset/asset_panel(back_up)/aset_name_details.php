<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['s_id'])) {
	$id = $_POST['s_id'];
	$query = mysqli_query($con, "SELECT * from aset_item_creation WHERE id= '$id'");
if(mysqli_num_rows($query) > 0)
{

 $ftch_dtl = mysqli_fetch_object($query);

 ?>
 <div class="col-lg-3">
                      <div class="form-group">

                          <label for="uom">UOM:</label>
                          
                            <input type="text" name="uom" id="uom" class="form-control" value="<?php echo $ftch_dtl->UOM ?>" readonly> 

                        </div>
                    </div>
                    <div class="col-lg-3">
                      <div class="form-group">

                          <label for="qty">QTY:</label>
                          
                            <input type="text" name="qty" id="qty" class="form-control" > 

                        </div>
                    </div>
                           <div class="col-lg-3">    
                    
                    <div class="form-group">
                      <label for="itemdesc">Description</label>
                       <textarea name="itemdesc" id="itemdesc" class="form-control" rows="1" ></textarea>

                      
                       </div>
                    </div>
                    <?php
}
}
?>
