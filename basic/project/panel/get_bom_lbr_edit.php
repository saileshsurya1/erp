<?php
	if(isset($_POST['sb_no'])){
		$sbm = $_POST['sb_no'];
		$sb_spl = $_POST['sb_spl'];
		$unqno = $_POST['unqno'];
		$pnm = $_POST['pnm'];
		$spj = $_POST['spj'];
	} 
?>

<!-- jQuery -->
<script src="../../js/jquery.min.js"></script>
<!-- Bootstrap Core JavaScript -->
<script src="../../js/bootstrap.min.js"></script>

<script type="text/javascript">
	$(document).ready(function() {
	    var max_fields1      = 100; //Maximum input boxes allowed
	    
	    var wrapper1         = $(".append_field"); //Fields wrapper
	    var add_button1      = $(".add_append_button"); //Add button ID
	   
	    var x = 1; //initlal text box count
	    var y = 9000;
	    $(add_button1).click(function(e){ //on add input button click
	        e.preventDefault();
	        
	        if(x < max_fields1){ //max input box allowed
	            x++; //text box increment

	           $(wrapper1).append('<tr id="append"><td><input type="hidden" name="sbvl[]" id="sbvl" value="<?php echo $sbm; ?>"><input type="hidden" name="sbsp[]" id="sbsp" value="<?php echo $sb_spl; ?>"><input type="text" name="work[]" id="work" class="form-control" placeholder="Enter Work"></td><td><select name="vendor_uom[]" id="vendor_uom" class="form-control"><option value="">Select Unit</option><option value="Nos">Nos</option><option value="Set">Set</option><option value="Mtr">Mtr</option><option value="Kg">Kg</option></select></td><td><input type="text" name="vendor_height[]" id="vendor_height" class="form-control" placeholder="Enter Height"></td><td><input type="text" name="vendor_length[]" id="vendor_length" class="form-control" placeholder="Enter Length"></td><td><input type="text" name="vendor_width[]" id="vendor_width" class="form-control" placeholder="Enter Width"></td><td><input type="text" name="vendor_qty[]" id="vendor_qty" class="form-control" onkeyup="getCal()" placeholder="Enter Qty"></td><td><input type="text" name="vendor_rate[]" id="vendor_rate" class="form-control qtyunit" onkeyup="getCal()" placeholder="Enter Rate"></td><td><input type="text" name="vendor_total[]" id="vendor_total" class="form-control qtyunitm" readonly placeholder="Enter Total"></td><td><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></td></tr>')
	    	} 
	    
	    	y++;
	    });
	   
	    $(wrapper1).on("click",".remove_field", function(e){ //user click on remove text
	        e.preventDefault(); 
	    $(this).closest('#append').remove(); x--;
	    })
	});
</script>



<div class="col-lg-12" id="collapse1" style="margin-top: 30px;">
		<input type="hidden" name="unqd" id="unqd" value="<?php echo $unqno; ?>">
		<table class="table table-bordered append_field" id="tost" style="border:3px double black;">
			<thead>
				<tr>
					<th>Work Desc</th>
					<th>UOM</th>
					<th>Height</th>
					<th>Length</th>
					<th>Width</th>
					<th>Quantity</th>
					<th>Rate</th>
					<th>Total</th>
					<!-- <th>Percentage</th> -->
					<th>
						<button class="btn btn-primary btn-xs add_append_button" >+</button>
					</th>
				</tr>
			</thead>

			<tbody>
				<tr>
					<input type="hidden" name="prj_nm" id="prj_nm" value="<?php echo $pnm; ?>">
					<input type="hidden" name="spj_nm" id="spj_nm" value="<?php echo $spj; ?>">

					<input type="hidden" name="sbvl[]" id="sbvl" value="<?php echo $sbm; ?>">
					<input type="hidden" name="sbsp[]" id="sbsp" value="<?php echo $sb_spl; ?>">
					<input type="hidden" name="ttl" id="ttl" class="ttl_unt">
					<td>
						<input type="text" name="work[]" id="work" class="form-control" placeholder="Enter Work">
					</td>

					<td>
						<select name="vendor_uom[]" id="vendor_uom" class="form-control">
						<option value="">Select Unit</option>
						<option value="Nos">Nos</option>
						<option value="Set">Set</option>
						<option value="Mtr">Mtr</option>
						<option value="Kg">Kg</option>
					</select>
					</td>

					<td>
						<input type="text" name="vendor_height[]" id="vendor_height" class="form-control" placeholder="Enter Height">
					</td>
					<td>
						<input type="text" name="vendor_length[]" id="vendor_length" class="form-control" placeholder="Enter Length">
					</td>
					<td>
						<input type="text" name="vendor_width[]" id="vendor_width" class="form-control" placeholder="Enter Width">
					</td>

					<td>
						<input type="text" name="vendor_qty[]" id="vendor_qty" class="form-control" onkeyup="getCal()" placeholder="Enter Qty">
					</td>

					<td>
						<input type="text" name="vendor_rate[]" id="vendor_rate" class="form-control qtyunit" onkeyup="getCal()" placeholder="Enter Rate">
					</td>

					<td>
						<input type="text" name="vendor_total[]" id="vendor_total" class="form-control qtyunitm" readonly placeholder="Enter Total">
					</td>

					<!-- <td>
						<input type="text" name="vendor_prcnt[]" id="vendor_prcnt" class="form-control" readonly placeholder="Enter Percentage">
					</td> -->
				</tr>
			</tbody>
		</table>
	</div>
<!-- </div> -->


