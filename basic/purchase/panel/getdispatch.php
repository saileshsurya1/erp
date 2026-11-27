<?php include("../../config.php"); ?>

<!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/moment../../js/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/../../js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/../../js/bootstrap-datetimepicker.min.js"></script>
     
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/../../css/bootstrap-datetimepicker.min.css">
<!-- DATETIMEPICKER CDNs -->


<?php
$id = $_POST['p_id'];
$sid = $_POST['sp_id'];
if(isset($_POST['p_id'])) { ?>

	    <?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT x.*, y.`material_name` FROM `prj_dispatch_item` x, `prj_material` y, `prj_dispatch` z WHERE z.`project_id` = $id AND z.`sp_name` = $sid AND z.`unique_id` = x.`unique_id` AND x.`item` = y.`id` AND x.`status` ='1' ");
	        $j = 1;
	  
	        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
	    ?>

<script>
	//$(function () {
		$("#datetimepicker1<?php echo $j; ?>").datetimepicker({format:'YYYY-MM-DD'});
	//});
</script>

<script>
        	var netamt = 0;
			function getValues()
				{
			        var qty = 0;
			        var rate = 0;
					var vendor_total=0;
					var gst_percent=0;
					var gst_value=0;
			        var obj = document.getElementsByTagName("input");
			        for(var i=0; i<obj.length; i++)
			        {
			         if(obj[i].name == "disp_qty[]"){var qty = obj[i].value;}
			         if(obj[i].name == "rcv_qty[]"){var rate = obj[i].value;}
					 if(obj[i].name == "diff[]")
					 	{
					 		if(qty > 0 && rate > 0) {

					 			obj[i].value = (qty-rate).toFixed(2);netamt+=eval((obj[i].value*1));
					 			var vendor_total = obj[i].value;
					 		}
			          		else {

			          			obj[i].value = 0;netamt+=(obj[i].value*1);
			          		}
					 	}
			    	}
			        
			        netamt=0;
			    }
        </script>

	    <div class="col-lg-12" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;">
	    	<div class="col-lg-3">
				<div class="form-group">
					<label for="item">Item Name</label>
					<input type="text" name="item[]" id="item" class="form-control" value="<?php echo $fetchs->material_name; ?>" readonly>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="disp_qty">Dispatch Qty</label>
					<input type="text" name="disp_qty[]" id="disp_qty" class="form-control" value="<?php echo $fetchs->qty; ?>" readonly>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="rcv_qty">Received Qty</label>
					<input type="text" name="rcv_qty[]" id="rcv_qty" class="form-control" onkeyup="getValues()">
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="diff">Difference</label>
					<input type="text" name="diff[]" id="diff" class="form-control">
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="reason">Reason for Diff</label>
					<input type="text" name="reason[]" id="reason" class="form-control">
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="quality">Quality Issue</label>
					<input type="text" name="quality[]" id="quality" class="form-control">
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="delivery">Late Delivery</label>
					<div class="input-group date" id="datetimepicker1<?php echo $j; ?>">
						<input type="text" class="form-control" name="delivery[]" id="delivery" required>
						<span class="input-group-addon">
					        <span class="glyphicon glyphicon-calendar"></span>
					    </span>
				    </div>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group">
					<label for="warranty_doc">Warranty Doc</label>
					<input type="file" name="warranty_docs[]" id="warranty_docs" class="form-control">
				</div>
			</div>
	    </div>
	               
	                            
	    <?php
	        $j++; 
	    }?>

<?php } ?>




