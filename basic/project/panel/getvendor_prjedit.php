<?php include("../../config.php"); ?>

<script type="text/javascript">

  $("#vendorsbmt").click(function(){
    var checked = $(".mxchk:checked").length > 0;
    if (!checked){
        alert("Please check at least one checkbox");
        return false;
        
    }
   
});

</script>
<?php
if(isset($_POST['vendor_id'])) {
    $id = $_POST['vendor_id'];
    $p_id = $_POST['prj'];
	$jo = $_POST['jo'];
	$spj = $_POST['spj'];
	$assign_id = $_POST['assign_id'];
}if(isset($_POST['vni']) && isset($_POST['vendor_id'])){
	$vni = $_POST['vni'];
	//echo "HELLO";
}
if(isset($_POST['vendor_id'])) { ?>

<script>
/*Ajax Pagination*/
$(document).ready(function(){
	
$('.testj').click(function(pg)
	{
	pg.preventDefault();
	var get_value = $(this).attr('href').split('=');
	var gtv = get_value[1]; 
	//datas = 'page=' + gtv;
	//alert(datas);

	var vndr = $("#vndr").val();
	var prj = $("#prj").val();
	var jo = $("#jo").val();
	var spj = $("#spj").val();

	
	$.ajax({
      type: 'POST',
      url: 'getvendor_prj.php',
      data: {page:gtv,vendor_id:vndr,prj:prj,spj:spj,jo:jo},
      success:function(results1){
		  //alert(results1);
              $('#vn1').html(results1);
			  
			  }
			  
    });
	
	return false;
	});

});
</script>

<input type="hidden" name="vndr" id="vndr" value="<?php echo $_POST['vendor_id']; ?>">
<input type="hidden" name="prj" id="prj" value="<?php echo $_POST['prj']; ?>">
<input type="hidden" name="jo" id="jo" value="<?php echo $_POST['jo']; ?>">
<input type="hidden" name="spj" id="spj" value="<?php echo $_POST['spj']; ?>">

		<fieldset>
			<legend><h6><b>Project Details</b></h6></legend>
		</fieldset>
		<div class="table-responsive" id="vn1">
			
			<table class="table table-bordered">
				<thead>
					<tr>
						<th><!-- <input type="checkbox" class="form-check-input" id="choose_all" name="choose_all_mat1"> --></th>
						<th>Sl. No</th>
						<th>Dist</th>
						<th>Block</th>
						<th>Gramapanchayat</th>
						<th>Village</th>
						<th>Habitat Name</th>
						<th>Unit</th>
						<!-- <th>Available Qty</th> -->
						<!-- <th style="width: 8%;">Available Qty</th>
						<th style="width: 8%;">Available Assign Qty</th>
						<th style="width: 8%;">Assign Qty</th> -->

						<?php

							$jo_qr = mysqli_query($con,"SELECT z.`sub_bms`,z.`main_bms_id`,z.`id`,x.`joborder_format` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y, `prj_sub_bms` z WHERE x.`jon` = $jo AND x.`uniqval` = y.`uniqcode` AND y.`bm` = z.`id`");
							while($ft_jo = mysqli_fetch_object($jo_qr)){
								  $sbms = $ft_jo->sub_bms;
								  $sbms_id = $ft_jo->id;
								  $joborder_format = $ft_jo->joborder_format;
								  $main_bms = $ft_jo->main_bms_id;

								$qry = mysqli_query($con,"SELECT y.`sub_bms`,y.`id` FROM `prj_order` x, `prj_sub_bms` y WHERE x.`id` = $p_id AND x.`project_name` = y.`project_id` AND y.`id` = '$sbms_id' ");

								$cnt = mysqli_num_rows($qry);
							
							while($ftch = mysqli_fetch_object($qry)){ 
						?>

						<script>
							$(document).on("click", "#vendorsbmt", function() {
								//$(".bmchk<?php echo $sbms_id; ?>").keyup(function(){
								
									var sum = 0;
									var ttqy = parseInt($("#choose_qty<?php echo $sbms_id; ?>").val());

									//alert(ttqy);

									$(".bmchk<?php echo $sbms_id; ?>").each(function(){
										sum += +$(this).val();


										var sm = parseInt(sum);
									});
									
									if(sum > ttqy){
										//alert("worked");
										alert("Given Qty cannot be greater than JO Assign Qty");
										return false;
										//$("#vendorsbmt").hide();
									}else{
										return true;
										//alert("Not worked");
										//$("#vendorsbmt").show();
									}
								//});
							});
						</script>
						<th>
							<?php

								$jo_nw = mysqli_query($con,"SELECT SUM(y.`qty`) as jqty FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y, `prj_order` a WHERE a.`id` = '$p_id' AND a.`project_name` = x.`proj_id` AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = '$spj' AND y.`bm` = '$ftch->id' AND (x.`first_stage_approve`!='3' AND  x.`second_stage_approve`!='3') ");
								$ft_nw = mysqli_fetch_object($jo_nw);
								$ttl_qty = $ft_nw->jqty;
								echo $ftch->sub_bms; 
							?>

							<?php
								//$pjid = $_GET['id'];
								$bm_qry = mysqli_query($con,"SELECT SUM(y.`qty`) as smqt FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`unique_id` = y.`unique_id` AND y.`bms` = $sbms_id AND x.`vendor_id` = $id AND x.project_id = $p_id AND x.`spj_id` = $spj and x.status='1'  AND x.first_stage_aprrove='1' AND x.second_stage_aprrove='1'  AND (x.first_stage_aprrove!='3' or x.second_stage_aprrove!='3') ");
								$ftc_bms = mysqli_fetch_object($bm_qry);

								if(isset($ftc_bms->smqt)){$stn = $ftc_bms->smqt;}else{$stn = '0';} 

								$tst = mysqli_query($con,"SELECT y.`qty` as jqt, z.`id`, z.`sub_bms` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y, `prj_sub_bms` z WHERE x.`jon` = '$jo' AND x.`uniqval` = y.`uniqcode` AND y.`bm` = '$sbms_id' AND x.`vendor` = $id   ");

								$ftc_test = mysqli_fetch_object($tst);

								 $av_qty = $ftc_test->jqt - $stn;

								//echo $stn;
							?>

							<input type="hidden" class="form-control" id="choose_qty<?php echo $ftch->id; ?>" name="choose_qty" value="<?php echo $av_qty; ?>" readonly>	
						</th>

						<?php } } ?>
					</tr>
				</thead>

				<tbody>

<?php
// Pagination

    $query = mysqli_query($con, "SELECT COUNT(*) as num, y.*, z.`distname`, a.`blockname`, b.`gpname`, c.`villagename` FROM `prj_vendor_assign` x, `prj_vndr_all_assign` y, `prj_district` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c WHERE x.`id` = '$assign_id' AND x.`unique_id` = y.`unique_id` AND y.`did` = z.`id` AND y.`bid` = a.`id` AND y.`gid` = b.`id` AND y.`vid` = c.`id` AND x.`status` = '1'");
 

    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
	
    $limit = 100;                                 // How many items to show per page
    
	
	if(isset($_POST['page'])) { 
		$page = $_POST['page'];
	} else {
		$page = 0;
	}
	
    if($page) 
        $start = ($page - 1) * $limit;          // First item to display on this page
    else
        $start = 0;                             // If no page var is given, set start to 
   
   
    /* Setup page vars for display. */
    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    $prev = $page - 1;                          // Previous page is page - 1
	
	$first_number = $prev+1;                    // Mid Portion 
	$showing_limit = $first_number+2;           // Pagination
	
    $next = $showing_limit + 1;            		// Next page is page + 1
	
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
		// Previous button
        if ($page > 1) 
		 {
			$pagination.= "<a href=\"?page=1\" class=\"testj\" id=\"testj\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
			$pagination.= "<a href=\"?page=$prev\" class=\"testj\" id=\"testj\">« Previous</a> &nbsp;&nbsp;&nbsp;";
		 }
        else
		 {
            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 

		 }
		
		
		if ($page > $last_number)
		     {
				  for($i = $last_number; $i <= $last_number+2; $i++)
             
        	    {
                  $pagination .= '<a href="?page='.$i.'" class="testj" id="testj">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
			    }
             }
		
		else
		  {
		         for($i = $first_number; $i <= $showing_limit; $i++)
             
        	    {
                 $pagination .= '<a href="?page='.$i.'" class="testj" id="testj">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
			    }
		  }
		
        // Next button
        if ($page < $last_number)
		    {
            $pagination.= "<a href=\"?page=$next\" class=\"testj\" id=\"testj\">Next »</a> &nbsp;&nbsp;&nbsp;";
		    $pagination.= "<a href=\"?page=$lastpage\" class=\"testj\" id=\"testj\">Last »|</a>";
		    }
        else
		    {
            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
		    $pagination.= "<span class=\"disabled\">Last »|</span>";
		    }
		
      
	   $pagination.= "</div>\n";       
      }
				if(isset($_GET['supplier_name'])) // For Search
					{
	        	$supplier_name = mysqli_real_escape_string($con,$_GET['supplier_name']); // Prevent SQL-Injection
			   	$qry1 = mysqli_query($con,"SELECT DISTINCT y.*, x.`project_name`, z.`distname`, a.`blockname`, b.`gpname`, c.`villagename` FROM `prj_order` x, `prj_order_add` y, `prj_district` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c WHERE x.`id` = $p_id AND x.`unique_id` = y.`unique_id` AND y.`did` = z.`id` AND y.`bid` = a.`id` AND y.`gid` = b.`id` AND y.`vid` = c.`id` AND x.`status` = '1' ORDER BY y.`id` limit $start,$limit ");
					}
				else // For Normal
					{
				// $result = mysqli_query($con,"SELECT * FROM `prj_material` WHERE `status`='1' ORDER BY `pname` ASC limit $start,$limit"); // Original one

				$qry1 = mysqli_query($con,"SELECT DISTINCT y.*, z.`distname`, a.`blockname`, b.`gpname`, c.`villagename` FROM `prj_vendor_assign` x, `prj_vndr_all_assign` y, `prj_district` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c WHERE x.`id` = '$assign_id' AND x.`unique_id` = y.`unique_id` AND y.`did` = z.`id` AND y.`bid` = a.`id` AND y.`gid` = b.`id` AND y.`vid` = c.`id` AND x.`status` = '1' ORDER BY y.`id` limit $start,$limit");
			
				}
					
		$total_results = mysqli_num_rows($qry1);
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="NO RECORDS FOUND.";
		}
	 
$i=$start; 
while($ftch1 = mysqli_fetch_object($qry1))
	    {
?>
					
			
					<tr class="content">
						<td>
							<input type="checkbox" name="choose_assign[]" id="choose_assign<?php echo $i; ?>" class="chk2<?php echo $i; ?> mxchk" value="<?php echo $i; ?>">
						</td>
						<td>
							<?php echo $i; ?>
							
						</td>
						<td>
							<?php echo $ftch1->distname; ?>
							<input type="hidden" name="did<?php echo $i; ?>" id="did" value="<?php echo $ftch1->did; ?>">
							</td>
						<td>
							<?php echo $ftch1->blockname; ?>
							<input type="hidden" name="bid<?php echo $i; ?>" id="bid" value="<?php echo $ftch1->bid; ?>">
							</td>
						<td>
							<?php echo $ftch1->gpname; ?>
							<input type="hidden" name="gid<?php echo $i; ?>" id="gid" value="<?php echo $ftch1->gid; ?>">
							</td>
						<td>
							<?php echo $ftch1->villagename; ?>
							<input type="hidden" name="vid<?php echo $i; ?>" id="vid" value="<?php echo $ftch1->vid; ?>">
							</td>
						<td>
							<?php echo $ftch1->habitat; ?>
							<input type="hidden" name="habitat<?php echo $i; ?>" id="habitat" value="<?php echo $ftch1->habitat;?>">
						</td>
						<td>
							<?php
								$unt = mysqli_query($con,"SELECT qty FROM prj_order_add WHERE habitatname = '$ftch1->habitat' ");
								$ftc_unt = mysqli_fetch_object($unt);
								echo $ftc_unt->qty; 
							?>
						</td>
												
							<?php

								$jo_qr = mysqli_query($con,"SELECT z.`sub_bms`,z.`id`,z.`main_bms_id` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y, `prj_sub_bms` z WHERE x.`jon` = $jo AND x.`uniqval` = y.`uniqcode` AND y.`bm` = z.`id` ");
								//$p = 0;
								while($ft_jo = mysqli_fetch_object($jo_qr)){
								$sbms = $ft_jo->sub_bms;
								$sbms_id = $ft_jo->id;
								$main_bms =  $ft_jo->main_bms_id;
								
								//Fetch Bom labour work expense  vendor qty
								/* $sql_work_qty = mysqli_query($con,"SELECT a.*  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$sbms_id' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='".$_POST['spj']."' AND  x.`project_name` = '$ftch1->project_name' "); 
								 if(mysqli_num_rows($sql_work_qty)>0)
								 {
								 	$sql_work_qty = mysqli_query($con,"SELECT SUM(a.vendor_qty) as total_vendor_qty  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$sbms_id' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='".$_POST['spj']."' AND  x.`project_name` = '$ftch1->project_name' "); 

								 	$row_work_qty=mysqli_fetch_object($sql_work_qty);
									$work_qty=$row_work_qty->total_vendor_qty;
								 }
								 else
								 {
								 	$work_qty=1;
								 }*/

								 /*$sql_work_qty = mysqli_query($con,"SELECT y.*  FROM `prj_joborder_req` x, prj_joborder_req_dtls y,`prj_bom_labour` a `prj_sub_bms` b WHERE a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$sbms_id' AND b.`id`=a.`sub_work_lbr` AND  x.`uniqval`=y.`uniqcode` AND y.`bm` ='$sbms_id' AND b.`id`=y.`bm`  AND y.`sub_proj_id`='".$_POST['spj']."' AND  x.`vendor` = '".$_POST['vendor_id']."' AND x.jon='".$_POST['jo']."'"); 
								 if(mysqli_num_rows($sql_work_qty)>0)
								 {
								 	$sql_work_qty = mysqli_query($con,"SELECT SUM(y.qty) as total_order_qty  FROM `prj_joborder_req` x, prj_joborder_req_dtls y, `prj_sub_bms` b WHERE  x.`uniqval`=y.`uniqcode` AND y.`bm` ='$sbms_id' AND b.`id`=y.`bm`  AND y.`sub_proj_id`='".$_POST['spj']."' AND  x.`vendor` = '".$_POST['vendor_id']."' AND x.jon='".$_POST['jo']."'"); 

								 	$row_work_qty=mysqli_fetch_object($sql_work_qty);
									$work_qty=$row_work_qty->total_order_qty;
								 }
								 else
								 {
								 	$work_qty=1;
								 }*/
								 ?>

						<script>
						    $(document).ready(function() {
						      $('#choose_all').click(function() {
						        $('.chk2<?php echo $i; ?>').prop('checked', this.checked);
						      });
						    });
						</script>

						<script>

                  			$('#choose_assign<?php echo $i; ?>').click(function(){
                        		if ($("#choose_assign<?php echo $i; ?>").is(":checked") && $("#lft_qty<?php echo $i.$sbms_id;?>").val() > 0 ) {
                        			$('#bms_check<?php echo $i.$sbms_id; ?>').removeAttr('readonly');
                        			//$(this).removeAttr('checked');
                        		} 	
                        		else{
                          			$('#bms_check<?php echo $i.$sbms_id; ?>').attr('readonly', 'readonly');
                        		}
                      		});

                  			$('#choose_all').click(function(){
                				if ($("#choose_all").is(":checked")) {
                  					$('.chk3').removeAttr('readonly');
                				} 
                				else{
                  					$('.chk3').attr('readonly', 'readonly');
                				}
            				});
                		</script>

                		

					
						<td>
							<?php 

							
							$joqt = mysqli_query($con,"SELECT SUM(y.`qty`) as smqt FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`unique_id` = y.`unique_id` AND y.`bms` = $sbms_id  AND y.`did` = '$ftch1->did' AND y.`bid` = '$ftch1->bid' AND y.`gid` = '$ftch1->gid' AND y.`vid` = '$ftch1->vid' AND y.`habitat` = '$ftch1->habitat' AND x.`project_id` = $p_id AND x.`spj_id` = $spj AND x.status!='0' AND y.status='0' AND 
								(x.first_stage_aprrove!='3' or x.second_stage_aprrove!='3') AND x.first_stage_aprrove ='1' AND  x.first_stage_aprrove ='1' ");


						
								$ftc_joq = mysqli_fetch_object($joqt);

								 $stn_jo = $ftc_joq->smqt;

								// get single qty according to there bms

                                  $get_qty = mysqli_query($con,"SELECT y.`qty` as qty FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`unique_id` = y.`unique_id` AND y.`bms` = $sbms_id AND y.`habitat` = '$ftch1->habitat' AND x.`project_id` = $p_id AND x.`spj_id` = $spj AND x.status!='0' AND y.status='0' AND x.id='$assign_id'");
                                  $get_sqty= mysqli_fetch_object($get_qty);


								// get project details
								

								$new = "SELECT *  FROM `prj_order` WHERE id = '$p_id' AND  status ='1'";
								$ress = mysqli_query($con,$new);
								$rows = mysqli_fetch_object($ress);
								$prjid= $rows->project_name;

                            $get_qty = mysqli_query($con,"SELECT y.qty as vilqty,x.id as id from `prj_village_qty_detail` y , `prj_village_qty` x where y.`prj_vill_id` =x.`id` and y.`bm`='$main_bms' AND y.`bm_type`='Work' AND x.`project_id` ='$prjid' and x.`subprj_id` ='$spj' AND y.`habbitat` = '$ftch1->habitat' and  x.first_stage_aprrove='1' and x.second_stage_aprrove='1'");

                             	$ftc_villageqty  = mysqli_fetch_object($get_qty);

                             	$get_villageqty  = mysqli_num_rows($get_qty);


                             if($get_villageqty >0)
                             {

                             	 $gtsubq = mysqli_query($con,"SELECT `standard_qty` from prj_village_qty_deviation where prj_vill_id ='$ftc_villageqty->id' and sub_bms_id ='$sbms_id' AND bm_type='Work'");


   								 $getsubqty = mysqli_fetch_object($gtsubq);

   								 $getsubqtytotal = mysqli_num_rows($gtsubq);

   								   if($getsubqtytotal>0)
									    {
									    	$nft_qt = $getsubqty->standard_qty*$ftc_villageqty->vilqty;

									    }else{
									    	$nft_qt = $ftc_villageqty->vilqty;

									    }	


                             }else{
							
							   	 $nft_qt = $ftc_unt->qty;
							}

								  $lftq = $nft_qt - $stn_jo;
								
							?>


							<input type="text" name="bms_check<?php echo $i; ?>[]" id="bms_check<?php echo $i.$sbms_id; ?>" class="chknew<?php echo $sbms_id.$i; ?> form-control chk3 bmchk<?php echo $sbms_id; ?>" value="<?=$get_sqty->qty;;?>"readonly autocomplete="off">
							
							<span><b style="color: green;">(Available Qty - <?php echo $nft_qt-$stn_jo; ?>)</b></span>
							<input type="hidden" name="bms_entry<?php echo $i; ?>[]" id="bms_entry" class="chkbms form-control" value="<?php echo $sbms_id; ?>">
							<input type="hidden" name="lft_qty" id="lft_qty<?php echo $i.$sbms_id; ?>" class="lft_qty<?php echo $i; ?>" value="<?php echo $lftq; ?>">

							
						</td>

						<!-- <script>
                			$("document").ready(function(){
                				if($("#lft_qty<?php echo $i.$sbms_id;?>").val() == 0){
                					//alert($(this).val());
                					$("#choose_assign<?php echo $i; ?>").hide();
                				}else{
                					$("#choose_assign<?php echo $i; ?>").show();
                				}
                			});
                		</script> -->

						<script>
							$(document).on("keyup", ".chknew<?php echo $sbms_id.$i; ?>", function() {
								var bmvl = parseInt($(this).val());
								var lfvl = parseInt($("#lft_qty<?php echo $i.$sbms_id; ?>").val());
								if(bmvl > lfvl){
									alert("Qty should not be greater than Available Qty");
									//$("#vendorsbmt").hide();
								}else{
									//$("#vendorsbmt").show();
								}
								

							});
						</script>

						<script type="text/javascript">
							$(document).ready(function(){
								$("#vendorsbmt").click(function(){
									var bmvl = parseInt($(".chknew<?php echo $sbms_id.$i; ?>").val());
									var lfvl = parseInt($("#lft_qty<?php echo $i.$sbms_id; ?>").val());
									if(bmvl > lfvl){
										alert("Qty should not be greater than Available Qty");
										$(".chknew<?php echo $sbms_id.$i; ?>").focus();
										return false;
									}else{
										return true;
									}
								})
							})
						</script>					

					<?php } ?>
						
						
					</tr>
					<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='4'> $Error_message </td></tr>";
    }
?>
				</tbody>
			</table>
			<?php 
//Displaying Pagination. 
 if(!isset($_GET['pname']))
    {
   echo $pagination;
    } 
?>
		</div>


<?php } ?>




