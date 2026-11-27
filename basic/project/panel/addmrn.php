<?php if(isset($_GET['id'])){ 	

								$disp_id = $_GET['id'];
								$disp_add = mysqli_query($con, "SELECT * FROM `prj_material_receive_details` WHERE `unique_id` = $disp_id AND `status`='1' ");
								$m = 1;
								$cntplan = mysqli_num_rows($disp_add);
							}

							if (isset($_GET['id'])){for ($i=0; $i<$cntplan; $i++) {

								$fetchdisp = mysqli_fetch_object($disp_add);
							?>

                    <div class="col-lg-12" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;">
					    	<div class="col-lg-3">
								<div class="form-group">
									<label for="item">Item Name</label>
									<input type="text" name="item[]" id="item" class="form-control" value="<?php echo $fetchdisp->item; ?>" readonly>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="disp_qty">Dispatch Qty</label>
									<input type="text" name="disp_qty[]" id="disp_qty" class="form-control" value="<?php echo $fetchdisp->disp_qty; ?>" readonly>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="rcv_qty">Received Qty</label>
									<input type="text" name="rcv_qty[]" id="rcv_qty" class="form-control" onkeyup="getValues()" value="<?php echo $fetchdisp->rcv_qty; ?>">
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="diff">Difference</label>
									<input type="text" name="diff[]" id="diff" class="form-control" value="<?php echo $fetchdisp->diff; ?>">
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="reason">Reason for Diff</label>
									<input type="text" name="reason[]" id="reason" class="form-control" value="<?php echo $fetchdisp->reason; ?>">
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="quality">Quality Issue</label>
									<input type="text" name="quality[]" id="quality" class="form-control" value="<?php echo $fetchdisp->quality; ?>">
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="delivery">Late Delivery</label>
									<div class="input-group date" id="datetimepicker1<?php echo $j; ?>">
										<input type="text" class="form-control" name="delivery[]" id="delivery" required value="<?php echo $fetchdisp->delivery; ?>">
										<span class="input-group-addon">
									        <span class="glyphicon glyphicon-calendar"></span>
									    </span>
								    </div>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="warranty_doc">Warranty Doc</label>
									<input type="file" name="warranty_docs[]" id="warranty_docs" class="form-control"><?php echo $fetchdisp->warranty_doc; ?>
								</div>
							</div>
					    </div>
					<?php } } ?>