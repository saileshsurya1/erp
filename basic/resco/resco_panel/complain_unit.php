<?php include("../../config.php"); 
$id = $_POST['sub_proj'];
  $s_id = $_POST['s_id'];

if(isset($_POST['sub_proj'])) { ?>

        <?php   
                              
            $sql_fetchs = mysqli_query($con,"SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$s_id' AND `subprj_id` = '$id' AND status='1' ");
        ?>

        <div class="form-group">
            <label for="unit">Unit</label>
          <select name="hid" id="hid" class="form-control">
                <option value="">Select Unit</option>
                <?php 
                    while($fetchs = mysqli_fetch_assoc($sql_fetchs)){
                        echo "<option value='" . $fetchs['unit'] ."'>" . $fetchs['unit']."</option>";
                    }
                ?>          
            </select>
        </div>

<?php } ?>






