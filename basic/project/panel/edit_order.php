<div class="col-lg-12">
						    <div class="col-lg-2">				
					            <div class="form-group">
	                                <label for="blockname">Block Name</label>
						            <select name="bid" id="bid" class="form-control" required>

	                                    <?php
	                                    if(isset($_GET['id'])) { // Only for Update Purpose

	                                    $prid = $_GET['id'];
	                                    $pnameqry=mysqli_query($con,"SELECT x.*, y.blockname FROM `prj_order_details` x, `prj_block` y, `prj_order` z WHERE z.`id` = $prid AND x.unique_id= z.unique_id AND x.bid = y.id and x.`status`='1'");
	                                    $getpname = mysqli_fetch_object($pnameqry);

	                                    echo '<option value="'. $getpname->bid . '">' . $getpname->blockname .'</option>';
	                                    }
	                                    ?>
	                                    <option value="">--Select District First--</option>

	                                              
	                                </select>
	                            </div>
						    </div>
	                        <div class="col-lg-2">
	                            <div class="form-group">
	                                <label for="gpname">Grama Panchayat</label>
	                                <select name="gid" id="gid" class="form-control" required>

	                                    <?php
	                                    if(isset($_GET['id'])) { // Only for Update Purpose

	                                    $prid = $_GET['id'];
	                                    $pnameqry=mysqli_query($con,"SELECT x.*, y.gpname FROM `prj_order_details` x, `prj_gpanchayat` y, `prj_order` z WHERE z.`id` = $prid AND x.unique_id= z.unique_id AND x.gid = y.id and x.`status`='1'");
	                                    $getpname = mysqli_fetch_object($pnameqry);

	                                    echo '<option value="'. $getpname->gid . '">' . $getpname->gpname .'</option>';
	                                    }
	                                    ?>
	                                    <option value="">--Select Block First--</option>                                
	                                </select>
	                            </div>
	                        </div>
	                        <div class="col-lg-2">
	                            <div class="form-group">
	                                <label for="villagename">Village Name</label>
	                                <select name="vid" id="vid" class="form-control" required>

	                                    <?php
	                                    if(isset($_GET['id'])) { // Only for Update Purpose

	                                    $prid = $_GET['id'];
	                                    $pnameqry=mysqli_query($con,"SELECT x.*, y.villagename FROM `prj_order_details` x, `prj_village` y, `prj_order` z WHERE z.`id` = $prid AND x.unique_id= z.unique_id AND x.vid = y.id and x.`status`='1'");
	                                    $getpname = mysqli_fetch_object($pnameqry);

	                                    echo '<option value="'. $getpname->vid . '">' . $getpname->villagename .'</option>';
	                                    }
	                                    ?>
	                                    <option value="">--Select Grama Panchayat First--</option>                                
	                                </select>
	                            </div>
	                        </div>
	                        <div class="col-lg-2">
	                            <div class="form-group">
	                                <label for="habitatname">Habitat Name</label>
	                                <input type="text" class="form-control" name="habitatname" id="habitatname" value="<?php if(isset($_GET['id'])) { echo $rowupd['habitatname']; } ?>" placeholder="Habitat Name" autocomplete='off'>
	                            </div>
	                        </div>
							<div class="col-lg-1">
								<div class="form-group">
									<label for="qty">Qty</label>
									<input type="text" class="form-control" name="qty" id="qty" value="<?php if(isset($_GET['id'])) { echo $rowupd['qty']; } ?>">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="unit_cost">Unit Cost</label>
									<input type="text" class="form-control" name="unit_cost" id="unit_cost" value="<?php if(isset($_GET['id'])) { echo $rowupd['unit_cost']; } ?>">
								</div>
							</div>
							<div class="col-lg-1" style="margin-top: 25px;">
								<div class="form-group" id="add">
									<button id="addrem" class="btn btn-xs btn-primary add">+</button>
								</div>
							</div>
						</div>