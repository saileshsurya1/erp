<?php 
session_start();
require_once('../config.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
 
if(isset($_POST['tab_type']) && $_POST['tab_type']=="completed_followup"){

    $prj_id=$_POST['p_id'];
    $subprj_id=$_POST['sub_id'];
    

    $wherecon ="";
    
    if($prj_id=="" || $prj_id=="null"){
        $wherecon .="";
        if($subprj_id=="" || $subprj_id=="null"){
        $wherecon .="";
        }else{
            $wherecon .="AND sp_id='$subprj_id'";
        } 
    }else{
        $wherecon .="AND project_id='$prj_id'";
        if($subprj_id=="" || $subprj_id=="null"){
        $wherecon .="";
        }else{
            $wherecon .="AND sp_id='$subprj_id'";
        }   
        
    }
    $whr="AND collection_exe='$sessionid'";
							$all_ftch = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE approve_status='7' $wherecon ORDER BY id DESC");

						$total_results = mysqli_num_rows($all_ftch);

						if($total_results == 0) // Set For Record Not Found 
						{
						$Error_message="No View Details(s) Found";
						}

						$c=0;
						while($fetch = mysqli_fetch_object($all_ftch)){
						if($fetch->bill_type!='PI'){
						$sql_ei = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE unique_id='$fetch->unique_id'");
						$all_ftch_ei=mysqli_fetch_object($sql_ei);
							$inv_no=$all_ftch_ei->EI_inv_no;
						}else{
							$inv_no=$fetch->inv_no;
						}

						if($fetch->followup_date!=NULL){
							$followup_date=$fetch->followup_date;
						}else{
							$followup_date="-NA-";
						}
						$today_date = date('Y-m-d');
						if($inv_no!="" && $fetch->coll_status==1){
						?>
						<?php 
							if($fetch->bill_type=='PI'){
							$sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details x,coll_cmc_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");

							$fetch_total = mysqli_fetch_object($sql_total);
							$flwup_sts=0;
							}else{

							$sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details_ei x,coll_cmc_billprint_ei y WHERE x.unique_id='$fetch->unique_id'");

							$fetch_total = mysqli_fetch_object($sql_total);

							$sq="SELECT SUM(cash_rcv) AS tot_cashrcv_EI, SUM(deduction) AS tot_deduction_EI FROM coll_collection WHERE EI_invoice_no='$inv_no' AND collection_approve != '2' AND collection_approve!='4' AND collection_approve='6'";
                            $EI_collect =  mysqli_query($con,$sq);
                            if(mysqli_num_rows($EI_collect)>0){
                            $res_collect_EI = mysqli_fetch_object($EI_collect);

                            $tot_deduct_collec = $res_collect_EI->tot_deduction_EI;
                            $tot_cashrcv_collec = $res_collect_EI->tot_cashrcv_EI;

                            $tot_collection = $tot_deduct_collec + $tot_cashrcv_collec;
                        	}else{
                        	$tot_collection = 0;	
                        	}
						?>
						<?php
							if($fetch_total->sum_amt==$tot_collection){
							$flwup_sts=1;
							}else{
							$flwup_sts=0;
							}
						}

						if($fetch->bill_type=="PI"){
							$pi_billprint_sql=mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE inv_no='$inv_no' AND approve_status='7' AND followup_status='1'");
							if(mysqli_num_rows($pi_billprint_sql)>0){
							  $pi_billprint_fetch=mysqli_fetch_object($pi_billprint_sql);
							  $billprint_followup_status=$pi_billprint_fetch->followup_status;
							  
							  $closing_date=$pi_billprint_fetch->followup_comp_date;
							  if($closing_date == 0000-00-00){
								$ei_billprint_sql=mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE PI_inv_no='$inv_no' AND ei_type='1' LIMIT 0,1");
								if(mysqli_num_rows($ei_billprint_sql)>0){
								  $ei_billprint_fetch=mysqli_fetch_object($ei_billprint_sql);
								  $closing_date_time=$ei_billprint_fetch->created_date;
								  $closing_date = date('Y-m-d',strtotime($closing_date_time));
								}else{
								  $closing_date="";
								}
							  }else{
								$closing_date=$pi_billprint_fetch->followup_comp_date;
							  }
							}else{
							  $closing_date="";
							}
						  }else{
							$ei_billprint_sql=mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE EI_inv_no='$inv_no' AND approve_status='7' AND followup_status='1'");
							if(mysqli_num_rows($ei_billprint_sql)>0){
							  $ei_billprint_fetch=mysqli_fetch_object($ei_billprint_sql);
							  $billprint_followup_status=$pi_billprint_fetch->followup_status;
							  $closing_date=$pi_billprint_fetch->followup_comp_date;
							}else{
							  $closing_date="";
							}
						  }

						?>         
						<tr> 
							<td><?php echo ++$c; ?></td> 
							<td><?php echo $fetch->dated; ?></td>
							<td><?php echo $inv_no; ?></td>
					        <td><?php echo $fetch->bill_type; ?></td>
					        <td><?php echo $fetch->ins_date; ?></td> 
					        <td><?php echo $followup_date; ?></td>
							<td>
							<?php 
							if($fetch->bill_type=='PI'){
							$sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details x,coll_cmc_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");

							$fetch_total = mysqli_fetch_object($sql_total);
							echo $fetch_total->sum_amt;
							}else{

							$sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details_ei x,coll_cmc_billprint_ei y WHERE x.unique_id='$fetch->unique_id'");

							$fetch_total = mysqli_fetch_object($sql_total);
							echo $fetch_total->sum_amt;
							?>
							<?php }?>
							</td> 
							<td><?php
							$sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
							$fetch_project = mysqli_fetch_object($sql_pr);
							echo $fetch_project->pname;

							?></td> 
							<td>
							<?php
							$sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
							$fetch_sub_project = mysqli_fetch_object($sql_sub_pr);
							echo $fetch_sub_project->spname;

							?>
							</td> 

							<td>

							<?php
							$sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->collection_exe'");
							$fetch_coll = mysqli_fetch_object($sql_coll);
							echo $fetch_coll->fullname;

							$f_access_emp=mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id=z.id AND x.department_id='8' AND a.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id=z.id AND x.department_id='8')");
							
							if(mysqli_num_rows($f_access_emp)){
								$f_access_emp_array=array();
								while($f_access_emp_row=mysqli_fetch_object($f_access_emp)){
									$f_access_emp_array[]=$f_access_emp_row->empID;
								}
							}else{
								$f_access_emp_array=array();
							}
							?>

							</td>
							
							<td>
                                <?php echo $closing_date;?>
                            </td>

							<td nowrap>
							<?php if($fetch->coll_status!=1 && $flwup_sts!=1){
							
							?>
							<!-- <a href="#" target="blank"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a> -->
							<?php if($sessionid==74 || in_array($sessionid, $f_access_emp_array) ||  $sessionid==$fetch->collection_exe){?>
							<button id="cmc_follow_upc<?php echo $fetch->id;?>" class="btn btn-success btn-xs"><strong>Follow Up</strong></button>
							<?php }else{ ?>
							<button id="cmc_follow_upc<?php echo $fetch->id;?>" class="btn btn-success btn-xs"><strong>View</strong></button>
							<?php } ?>
							<!-- <a href="cmc_collection.php?bill_id=<?php echo $fetch->id;?>" target="blank"><button id="collection<?php echo $fetch->id;?>" class="btn btn-info btn-xs"><strong>Collection</strong></button></a> -->
							<?php }else{?>
							<span style="color:green;">Completed</span>
							<button id="cmc_follow_upc<?php echo $fetch->id;?>" class="btn btn-success btn-xs"><strong>View</strong></button>
							<?php }?>
							</td>

						</tr> 
							<script>

							// This Script is Dynamic Hide/Show for "Message Box" Table.

							$(document).ready(function(){

							$("#cmc_showdetailc<?php echo $fetch->id; ?>").hide();

							$("#cmc_follow_upc<?php echo $fetch->id; ?>").click(function(){

							$("#cmc_showdetailc<?php echo $fetch->id; ?>").slideToggle();

							});
							});

							</script>
						<tr>
							<td colspan="13">
							<table class="table table-striped" id="cmc_showdetailc<?php echo $fetch->id;?>"style="border: 3px double darkred;">
							<tr>
							<td colspan="13">
							</td> 
							</tr>
							<tr>

							<td colspan="13">
							<?php
							$sql_clear1 = mysqli_query($con,"SELECT * FROM coll_cmc_bill_followup  WHERE bill_approve_id = '$fetch->id' ORDER BY id DESC LIMIT 1"); 

							$flwup_num=mysqli_num_rows($sql_clear1); 

							$fetch_clear1 = mysqli_fetch_object($sql_clear1);
							if(isset($fetch_clear1->id)){
							$sql_clear = mysqli_query($con,"SELECT * FROM coll_cmc_bill_followup_clear  WHERE followup_id = '$fetch_clear1->id' ORDER BY id DESC LIMIT 1"); 
							$fetch_clear = mysqli_fetch_object($sql_clear);
							}
							$sql_count = mysqli_query($con,"SELECT * FROM coll_cmc_bill_followup WHERE bill_approve_id = '$fetch->id'");
							$cnt = mysqli_num_rows($sql_count);

							if(isset($fetch_clear->clear_date)){
							$ftc = $fetch_clear->clear_date;
							}else{
							$ftc = '';
							}
							
							//echo $fetch_clear->clear_date;
							//echo "SELECT x.*,y.cmcflowloc,y.id FROM coll_cmc_master x,coll_cmcflowloc y WHERE x.pid='$fetch->project_id' AND x.spid='$fetch->sp_id' AND x.cmcflow_match_id=y.cmcflow_match_id";

							?>
							<?php if($fetch->coll_status!=1 && $flwup_sts!=1 && $flwup_num==0){?>
							<?php if($sessionid==74 || in_array($sessionid, $f_access_emp_array) ||  $sessionid==$fetch->collection_exe){?>
							<form method="POST" name="cmc_bill_followup">
							<div class="col-lg-12">

							<div class="col-lg-3">
							<input type="hidden" name="bill_approve_id" value="<?php echo $fetch->id; ?>">   

							<input type="hidden" class="form-control" name="date_followup" id="date_followup<?php echo $fetch->id; ?>" value="<?php echo date('Y-m-d');?>">
							<div class="form-group">
							<label for="lc">LOCATION</label>
							<select name="location" id="location<?php echo $fetch->id; ?>" class="form-control" required>
							<option value="">Choose Location</option>
							<?php
							$sql_location = mysqli_query($con,"SELECT x.*,y.cmcflowloc,y.id as flow_loc_id FROM coll_cmc_master x,coll_cmcflowloc y WHERE x.pid='$fetch->project_id' AND x.spid='$fetch->sp_id' AND x.cmcflow_match_id=y.cmcflow_match_id");
							while($fetch_location = mysqli_fetch_object($sql_location)){
							if($fetch_location->cmcflowloc!=""){
								$master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$fetch_location->cmcflowloc' AND parent_name='master-jccflowlocation'");
								if(mysqli_num_rows($master_type_dtls_sql)>0){
								$cmcflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
								$mstr_type_value=$cmcflowloc_row->mstr_type_value;
								}
							}else{
								$mstr_type_value="";
							}
							?>
							<option value="<?php echo $fetch_location->flow_loc_id;?>"><?php echo $mstr_type_value;?></option>
							<?php }
							?>
							</select>
							</div>
							</div>
							<div class="col-lg-3">
							<div class="form-group">
							<label for="fa">FILE ARRIVAL</label>
							
							<input type="date" class="form-control" name="file_arrival" id="file_arrival<?php echo $fetch->id; ?>" required>

							
							</div>
							</div>

							<input type="submit" name="submit" id="submit" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
							</div>
							</form>
							<?php }}?>
							</td>

							</tr>
							<tr>
							<th>SL.NO</th>
							<th>DATE</th>
							<th>LOCATION</th>
							<th>FILE ARRIVAL</th>
							<th>Followup Date</th>
							<th>FILE CLEAR</th>
							<th>AGEING</th>
							<th>FOLLOW UP</th>
							</tr>
							<tr>
							<?php
							$j = 1;
							$sql_tbl = mysqli_query($con,"SELECT * FROM coll_cmc_bill_followup WHERE bill_approve_id='$fetch->id' ORDER BY next_followup ASC");
							while($fetch_tbl = mysqli_fetch_object($sql_tbl)){
							?>
							<td><?php echo $j;?></td>
							<td><?php echo $fetch_tbl->tdate;?></td>
							<td><?php 
							$sql_loc = mysqli_query($con,"SELECT cmcflowloc FROM coll_cmcflowloc WHERE id='$fetch_tbl->location'");
							$fetch_loc = mysqli_fetch_object($sql_loc);
							if($fetch_loc->cmcflowloc!=""){
								$master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$fetch_loc->cmcflowloc' AND parent_name='master-jccflowlocation'");
								if(mysqli_num_rows($master_type_dtls_sql)>0){
								$cmcflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
								$mstr_type_value=$cmcflowloc_row->mstr_type_value;
								}
								}else{
								$mstr_type_value="";
								}
							echo $mstr_type_value;
							?></td>
							<td><?php echo $fetch_tbl->arrival_date;?></td>
							<td><?php echo $fetch_tbl->next_followup;?></td>
							<td>
							<?php
							$sql_date = mysqli_query($con,"SELECT arrival_date,tdate,id FROM coll_cmc_bill_followup WHERE id='$fetch_tbl->id'");

							$fetch_dates = mysqli_fetch_object($sql_date);
							$cmc_arv = $fetch_dates->arrival_date;
							$cmc_today = $fetch_dates->tdate;
							$sql_clr =  mysqli_query($con,"SELECT clear_date FROM coll_cmc_bill_followup_clear WHERE followup_id='$fetch_dates->id' ORDER BY id DESC LIMIT 1");
							$fetch_clr = mysqli_fetch_object($sql_clr);
							if(isset($fetch_clr->clear_date)){
								if($fetch_clr->clear_date!=""){
								$cmc_clr = $fetch_clr->clear_date;
								echo $cmc_clr;
								}else{
									echo "Not Cleared";
								}
							}else{
							echo "Not Cleared";	
							}

							?> 
							</td>      

							<td>
							<?php 
							if (isset($cmc_clr)) {
							$cmc_datetime1 = date_create($cmc_arv); 
							$cmc_datetime2 = date_create($cmc_clr); 
							$cmc_interval = date_diff($cmc_datetime1, $cmc_datetime2); 
							echo $cmc_interval->format('%a days'); 
							//echo $ageing;
							}else{

							$cmc_datetime1 = date_create($cmc_arv); 
							$cmc_datetime2 = date_create($cmc_today); 
							$interval = date_diff($cmc_datetime1, $cmc_datetime2); 
							echo $interval->format('%a days'); 
							}
							?> 

							</td>
							<td>

							<?php
							if(isset($fetch_clr->clear_date)){
							$f_clr = $fetch_clr->clear_date;
							}else{
							$f_clr = '';
							}
							if($f_clr == ''){
							?>
							<?php if($sessionid==74 || in_array($sessionid, $f_access_emp_array) ||  $sessionid==$fetch->collection_exe){?>
							<button name="follow_up1" id="cmc_follow_up1c<?php echo $fetch_tbl->id;?>" class="btn btn-primary btn-xs"><strong>View</strong></button>
							<?php }else{ ?>
							<button name="view1" id="cmc_view1c<?php echo $c;?><?php echo $fetch_tbl->id;?>" class="btn btn-warning btn-xs"><strong>View</strong></button>
							<?php } ?>
							<?php }else{ ?>
							<button name="clear" id="clearc<?php echo $fetch_tbl->id;?>" class="btn btn-success btn-xs"><strong>Cleared</strong></button>
							<button name="view1" id="cmc_view1c<?php echo $c;?><?php echo $fetch_tbl->id;?>" class="btn btn-warning btn-xs"><strong>View</strong></button>
							<?php } ?>

							</td>
							</tr>
							<tr>

							<script>

							// This Script is Dynamic Hide/Show for "Message Box" Table.

							$(document).ready(function(){

							$("#cmc_showdetailsc<?php echo $fetch_tbl->id;?>").hide();
							$("#cmc_showdetails1c<?php echo $fetch_tbl->id;?>").hide();

							$("#cmc_ssc<?php echo $fetch_tbl->id;?>").hide();

							$("#cmc_follow_up1c<?php echo $fetch_tbl->id; ?>").click(function(){

							$("#cmc_showdetailsc<?php echo $fetch_tbl->id;?>").slideToggle();
							//alert('hello');
							$("#cmc_ssc<?php echo $fetch_tbl->id;?>").slideToggle();
							});

							

							$("#cmc_close1c<?php echo $fetch_tbl->id; ?>").click(function(){


							$("#cmc_showdetailsc<?php echo $fetch_tbl->id; ?>").fadeOut();
							$("#cmc_ssc<?php echo $fetch_tbl->id;?>").fadeOut();

							});

							$("#cmc_view1c<?php echo $c;?><?php echo $fetch_tbl->id;?>").click(function(){

							$("#cmc_ssc<?php echo $fetch_tbl->id;?>").slideToggle();
							});

							});

							</script>
							<!-- <script>
							$(document).ready(function(){

							})
							</script> -->
							<td colspan="13">
							<?php if($fetch->coll_status!=1 && $flwup_sts!=1){?>
							<?php if($sessionid==74 || in_array($sessionid, $f_access_emp_array) ||  $sessionid==$fetch->collection_exe){?>
							<form method="POST" id="cmc_showdetailsc<?php echo $fetch_tbl->id;?>">
							<div class="col-lg-12">

							<input type="hidden" name="flwup_date" id="flwup_datec<?php echo $c;?><?php echo $fetch_tbl->id;?>" value="<?php echo $fetch_tbl->next_followup;?>">

							<input type="hidden" name="arvl_date" id="arvl_datec<?php echo $c;?><?php echo $fetch_tbl->id;?>" value="<?php echo $fetch_tbl->arrival_date;?>">

							<input type="hidden" name="followup_id" value="<?php echo $fetch_tbl->id;?>">
							
							<input type="hidden" name="bill_id" value="<?php echo $fetch->id;?>">

							<input type="hidden" name="t1" id="t1c<?php echo $j;?><?php echo $fetch_tbl->id;?>" value="4">
							<div class="col-lg-3">
							<div class="form-group" id="status_date">
								<label for="fc">Status</label>
									<select name="sts" id="sts" class="form-control" onchange="return Get_Next_loc(this.value,<?php echo $fetch->project_id;?>,<?php echo $fetch->sp_id;?>,<?php echo $j;?>,<?php echo $fetch_tbl->id;?>,'c');" required>
										<option value="1">Next followup</option>
										<option value="2">Clear</option>
										<!-- <option value="3">ALL Clear</option> -->
									</select>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group" id="status_date">
								<label for="fc">Next Followup Date/Clear Date</label>

								<input type="date" class="form-control" name="file_followup" id="file_followupc<?php echo $c;?><?php echo $fetch_tbl->id;?>">
								</div>
							</div>
							<script language="javascript">
						        var today = new Date();
						        var dd = String(today.getDate()).padStart(2, '0');
						        var mm = String(today.getMonth() + 1).padStart(2, '0');
						        var yyyy = today.getFullYear();

						        today = yyyy + '-' + mm + '-' + dd;
						        $('#file_followupc<?php echo $c;?><?php echo $fetch_tbl->id;?>').attr('min',today);
						    </script>
							<div class="col-lg-3">
							<div class="form-group">
							<label for="fc">REMARK</label>

							<textarea id="remarkc<?php echo $c;?><?php echo $fetch_tbl->id;?>" name="remark" class="form-control"></textarea>

							</div>
							</div>
							<div class="col-lg-3">
							<div class="form-group">
							<label for="fc">ACTION TAKEN</label>


							<textarea id="action_takenc<?php echo $c;?><?php echo $fetch_tbl->id;?>" name="action_taken" class="form-control"></textarea>

							</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group" id="next_locc<?php echo $j;?><?php echo $fetch_tbl->id;?>">
								
								</div>
							</div>
							</div>
							<input type="submit" name="cmc_insert" id="insert<?php echo $fetch_tbl->id;?>" value="Submit" onclick="return Validate(<?php echo $fetch_tbl->id;?>,<?php echo $c;?>,'c');" class="btn btn-success mr-2" style="margin-top:5px;">
							</form>
							<?php }}?>
							</td>
							</tr>
							<tr>
							<td colspan="13">
							<table id="cmc_ssc<?php echo $fetch_tbl->id;?>"class="table table-striped" style="border: 3px double cadetblue;">
							<tr>
							<th>SL. No</th>
							<th>FOLLOWUP DATE</th>
							<th>CLEAR DATE</th>
							<th>REAMRK</th>
							<th>ACTION TAKEN</th>
							</tr>
							<tr>
							<?php
							$sql_fetch_clear = mysqli_query($con,"SELECT * FROM coll_cmc_bill_followup_clear WHERE followup_id= '$fetch_tbl->id' ORDER BY id ASC");
							$e = 1;
							while($fetch_clear_tbl = mysqli_fetch_object($sql_fetch_clear)){?>
							<td><?php echo $e;?></td>
							<td><?php echo $fetch_clear_tbl->followup_date;?></td>
							<td><?php if($fetch_clear_tbl->clear_date!=""){echo $fetch_clear_tbl->clear_date;}else{echo "Not Cleared";}?></td>
							<td><?php echo $fetch_clear_tbl->remark;?></td>
							<td><?php echo $fetch_clear_tbl->action_taken;?></td>   
							</tr>
							<?php $e++; }?>
							</table>
							</td>
							</tr>

							<?php 

							$j++;}
							?>
							</table>


							</td>
						</tr>        


						<?php  }} }?>