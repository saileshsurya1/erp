<?php require_once('../../config.php'); ?>

					<form name="form" method="get" class="forms-sample">
						<select name="taskto[]" id="taskto" multiple="multiple" class="form-control" size="3" required>
						   <option value="">Select Multiple</option>
											<?php
												$eq = "SELECT * FROM `task_project`";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->pname .'</option>';
														}
											?>
						</select>
						
						<input type="submit" name="suggestsmt" id="suggestsmt" value="Need Suggestion" class="btn btn-success mr-2" style="margin-top: 24px;">
				    </form>