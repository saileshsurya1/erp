<?php include("../../config.php"); ?>
<?php
	$id = $_POST['m_id'];
	if(isset($_POST['m_id'])) { ?>

		<?php
                                
            $newm = "SELECT * FROM `prj_material` WHERE `id`=$id and status ='1'";
            $resm = mysqli_query($con,$newm);
            $fetchs = mysqli_fetch_object($resm);

        ?>

        <div class="form-group">
			<label for="uom">UOM</label>
			<input type="text" class="form-control" name="uom" id="uom" value="<?php echo $fetchs->uom;?>" readonly>
		</div>

<?php } ?>
