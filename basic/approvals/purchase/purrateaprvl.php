<?php require_once('../../config.php'); ?>
<?php include_once('../../approvalmatrixfunction.php');?>
<?php session_start(); ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">


<style>

.dropbtn {
background-color:#75a3a3;
  color: white;
  padding: 5px;
  font-size: 11px;
  border: none;
  cursor: pointer;
}

.dropbtn:hover, .dropbtn:focus {
  background-color: #cccc00;
}

.dropdown_nw {
  display: inline-block;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f1f1f1;
  min-width: auto;
  overflow: auto;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

.dropdown-content a {
  color: black;
  padding: 5px 5px;
  text-decoration: none;
  display: block;
}

.dropdown_nw a:hover {background-color: #ddd;}

.show {display: block;}
</style>
<script>

    function myFunction(str) {
      document.getElementById("myDropdown"+str).classList.toggle("show");
    }

    // Close the dropdown if the user clicks outside of it
    window.onclick = function(event) {
      if (!event.target.matches('.dropbtn')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        var i;
        for (i = 0; i < dropdowns.length; i++) {
          var openDropdown = dropdowns[i];
          if (openDropdown.classList.contains('show')) {
            openDropdown.classList.remove('show');
          }
        }
      }
    }
</script>
 <?php if(isset($_GET['msg'])) { echo "<b style=color:green;>".$_GET['msg']."</b>"; } 
    $url1 = "purchase/panel/pending_rate_rqst.php?id=1";
    $url3 = "purchase/panel/pending_rate_rqst.php?id=3";
    $url4 = "purchase/panel/pending_rate_rqst.php?id=4";
    $url5 = "purchase/panel/pending_rate_rqst.php?id=5";
    $url6 = "purchase/panel/pending_rate_rqst.php?id=6";
    $url7 = "purchase/panel/pending_rate_rqst.php?id=7";

    $menuid1 = getMenuById($con, $url1);
    $menuid3 = getMenuById($con, $url3);
    $menuid4 = getMenuById($con, $url4);
    $menuid5 = getMenuById($con, $url5);
    $menuid6 = getMenuById($con, $url6);
    $menuid7 = getMenuById($con, $url7);
    $maintable = "pur_rate_request";
    $field = "final_approve";
    $field2 = "apprval_flag";
    $historytable = "pur_rate_request_apprvl";
    $typefield = "prj_type";
    $typevalue1 = '1';
    $typevalue3 = '3';
    $typevalue4 = '4';
    $typevalue5 = '5';
    $typevalue6 = '6';
    $typevalue7 = '7';

    $cnt_pend1 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid1, 'sub_prjct', 'req_rr_by_id', $historytable, $typefield, $typevalue1, $historytable, 'rate_req_id', 'approved_by', 'act_status', 'id', 'final_amount', 'stage_no');
    $cnt_pend3 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid3, 'sub_prjct', 'req_rr_by_id', $historytable, $typefield, $typevalue3, $historytable, 'rate_req_id', 'approved_by', 'act_status', 'id', 'final_amount', 'stage_no');
    $cnt_pend4 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid4, 'sub_prjct', 'req_rr_by_id', $historytable, $typefield, $typevalue4, $historytable, 'rate_req_id', 'approved_by', 'act_status', 'id', 'final_amount', 'stage_no');
    $cnt_pend5 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid5, 'sub_prjct', 'req_rr_by_id', $historytable, $typefield, $typevalue5, $historytable, 'rate_req_id', 'approved_by', 'act_status', 'id', 'final_amount', 'stage_no');
    $cnt_pend6 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid6, 'sub_prjct', 'req_rr_by_id', $historytable, $typefield, $typevalue6, $historytable, 'rate_req_id', 'approved_by', 'act_status', 'id', 'final_amount', 'stage_no');
    $cnt_pend7 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid7, 'sub_prjct', 'req_rr_by_id', $historytable, $typefield, $typevalue7, $historytable, 'rate_req_id', 'approved_by', 'act_status', 'id', 'final_amount', 'stage_no');?> 
 <ul class="nav nav-pills">
     <li class="payreqforms" data-id=""><a href="../<?php echo $url1;?>" class="btn-vertical" target="_blank"><span>EPC <span class="badge"><?php if($cnt_pend1[0]>0)echo $cnt_pend1[0]; ?></span></span></a></li>
     <li class="payreqforms" data-id=""><a href="../<?php echo $url3;?>" class="btn-vertical" target="_blank"><span>CMC <span class="badge"><?php if($cnt_pend3[0]>0)echo $cnt_pend3[0]; ?></span></span></a></li>
     <li class="payreqforms" data-id=""><a href="../<?php echo $url4;?>" class="btn-vertical" target="_blank"><span>RESCO CMC <span class="badge"><?php if($cnt_pend4[0]>0)echo $cnt_pend4[0]; ?></span></span></a></li>
     <li class="payreqforms" data-id=""><a href="../<?php echo $url5;?>" class="btn-vertical" target="_blank"><span>ASSETS <span class="badge"><?php if($cnt_pend5[0]>0)echo $cnt_pend5[0]; ?></span></span></a></li>
     <li class="payreqforms" data-id=""><a href="../<?php echo $url6;?>" class="btn-vertical" target="_blank"><span>CORPORATE <span class="badge"><?php if($cnt_pend6[0]>0)echo $cnt_pend6[0]; ?></span></span></a></li>
     <li class="payreqforms" data-id=""><a href="../<?php echo $url7;?>" class="btn-vertical" target="_blank"><span>MANUFACTURING <span class="badge"><?php if($cnt_pend7[0]>0)echo $cnt_pend7[0]; ?></span></span></a></li>
 </ul>
<!--<div class="table-responsive">
  <table class="table table-striped table-bordered" id="searchings">
    <thead>
			<tr class="bg-dark"> 

						<th>Sl. No.</th>
                                               <th>RR No.</th>
                                                <th>Date</th>
                                                <th>Material</th>
                                                <th>Amount</th>
												                        <th>Project Type</th>
                                                <th>Project</th>
                                                <th>Sub Project</th>
                                                <th>Supplier</th>
                                                <th>Organisation</th>
                                                <th>Total Amount</th>
                                                <th>Raised By</th>
                                                <th>Pending With</th>
                                                <th>Status</th>
                                                <th>Operations</th>
			</tr> 
		</thead> 
    <tbody>
		<?php
			
          $prsn_id = $_SESSION['ERP_SESS_ID'];

                $result = mysqli_query($con,"SELECT x.*,y.`pname`,z.`fullname`, a.prj_type,  o.`id` as o_id, o.`organisation` FROM `pur_rate_request` x,`prj_project`y,`mstr_emp` z,`mstr_rate_rqst_type` a,`mstr_rate_rqst_stg_aaprvl` b, `prj_organisation` o WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`status`='1' AND a.`unique_id`=b.`unique_id` AND x.`prj_type`=a.`id` AND b.`stage_nm`=x.`next_stage` AND b.`apprvl_emp_id`='$prsn_id' AND x.`cncl_flag`= '0' AND y.`ptype_org`=o.`id` GROUP BY x.`req_no_rr` ORDER BY x.`id` DESC");   			
				

				if (mysqli_num_rows($result) > 0) {
					$i = 1;
					while ($fetch=mysqli_fetch_object($result)) {
					    if ($fetch->currency == 'INR') {
          $currencycode = 'Rs.';
          $currency = '';
      }
      if ($fetch->currency == 'USD') {
          $currencycode = '$';
          $currency = '(USD)';
      }
      if ($fetch->currency == 'GBP') {
          $currencycode = '&pound;';
          $currency = '(GBP)';
      }
      if ($fetch->currency == 'CNY') {
          $currencycode = '&yen;';
          $currency = '(CNY)';
      }
      if ($fetch->currency == 'EURO') {
          $currencycode = '&euro;';
          $currency = '(EURO)';
      }
      if ($fetch->currency == NULL) {
          $currencycode = 'Rs.';
          $currency = '';
      }
					 $url = "purchase/panel/pending_rate_rqst.php?id=".$fetch->pjct_typ; 
                    $menuid = getMenuById($con, $url);

                    $sessionid = $_SESSION['ERP_SESS_ID'];

                    $maintable = "pur_rate_request_apprvl";
                    $stage_no = $fetch->apprval_flag;

                    $status = $fetch->final_approve;

                    $project_id=$fetch->prj_id;
                    $subproject_id=$fetch->sp_id;
                    $dept_id=getdeptid($con,$fetch->req_rr_by_id);
                     $request_amount=$fetch->final_amount;
                     
                     
						if($status==4){                
                $result4 = mysqli_query($con, "SELECT `approved_by` FROM $maintable WHERE `rate_req_id` = ".$fetch->id." ORDER BY `id` DESC LIMIT 1");
               $fetch4 = mysqli_fetch_object($result4);
               $approvers_array = array($fetch4->approved_by); 
               
            }else{
            $approver = checkbutton($con, $menuid, $stage_no, $status, $project_id, $fetch->sub_prjct, $dept_id, $request_amount, $maintable, 'rate_req_id', $fetch->id, 'approved_by', 'act_status', $fetch->req_rr_by_id,'stage_no');                             
            $approvers_array = explode(",", $approver); 
            }           
          if (in_array($sessionid, $approvers_array) && ($fetch->final_approve == '0' || $fetch->final_approve == '2' || $fetch->final_approve == '3' || $fetch->final_approve == '4')) { 
              
              if($fetch->cncl_flag == '1'){
                    $stus = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">Canceled</span>';
                  }
                  else if($fetch->recheck_flag != '0'){
                    $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Rechecked</span>';
                  }
                  else if($fetch->hold_flag != '0'){
                      $stus = '<span class="badgehold" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">Hold</span>';
                    }
                else{ 
                    if($fetch->final_approve == '0'){
                      $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Raised</span>';
                    }
                    else if($fetch->apprval_flag == '1'){
                      $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">1st Stage Approved</span>';
                    }
                    else if($fetch->apprval_flag == '2'){
                      $stus = '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">2nd Stage Approved</span>';
                    }
                    else if($fetch->current_stage==''){
                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Stage '. $fetch->apprval_flag .' Approved</span>';
                    } else{
                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">'. $fetch->current_stage .'</span>';
                    }
                }
                    if($fetch->cncl_flag == '0' && ($fetch->recheck_flag == '0' && $fetch->hold_flag == '0') && ($fetch->final_approve == '0' || $fetch->final_approve == '2')){     
        $pendWith = payliststatuswith($con, $menuid, $fetch->apprval_flag, $fetch->final_approve, $fetch->prj_id, $fetch->sub_prjct, $dept_id, $request_amount, $fetch->req_rr_by_id, $maintable, 'rate_req_id', 'approved_by', 'act_status', $fetch->id, $fetch->id, 'stage_no'  );
  } else{
    if($fetch->cncl_flag == '1'){
      $canceler = array();
      array_push($canceler, $fetch->cncl_by_id);
      $cancelBy = getEmpByName($con, $canceler);
      $pendWith = "Canceled by ".$cancelBy[0];      
    }else{
    $pendWith = statuswithother($con, $maintable,'rate_req_id', $fetch->id, $fetch->final_approve ,'approved_by');
  }
  }
		?>

			<tr>
								<td><?php echo $i; ?></td>
                                                <td><?php echo $fetch->req_no_rr; ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($fetch->req_dte_rr)); ?></td>
                                                <td><?php echo $fetch->mtrls; ?></td>
                                                <td><?php echo $fetch->final_amount; ?></td>
												                        <td><?php echo $fetch->prj_type; ?></td>
                                                <td><?php echo $fetch->pname; ?></td>
                                                <td><?php echo $fetch->getsub; ?></td>
                                                <td><?php echo $fetch->getsup; ?></td>
                                                <td><?php echo $fetch->organisation; ?></td>
                                                <td>Rs.<?php echo $currencycode. ' ' .number_format($fetch->final_amount,2). ' ' .$currency; ?></td>
                                                <td><?php echo $fetch->fullname; ?></td>
                                                <td> <?php echo $pendWith; ?></td>
                                        <td> <?php echo $stus; ?></td>
                
								
								<td nowrap>
                                        <a href="../purchase/panel/view_rate_rqst.php?id=<?php echo $fetch->id;?>&pg='pend_aprvl'" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> View</a>
                                        
                                                <!--<div class="dropdown_nw">
                                                    <button class="btn btn-danger dropbtn" onclick="myFunction(<?php echo $i; ?>);" type="button">Operation
                                                    <span class="caret"></span></button>
                                                    <div id="myDropdown<?php echo $i ?>" class="dropdown-content">
                                                         
                                                      <a href="../purchase/panel/view_rate_rqst.php?id=<?php echo $fetch->id; ?>" ><b>View</b></a>
                                                      <?php if($fetch->cncl_flag != '1' && $fetch->current_stage == 'Revised') {?>
                                                      
                                                        <a href="../purchase/panel/add_rate_rqst.php?id=<?php echo $fetch->id; ?>" ><b>Edit</b></a>
                                                      <?php } if($fetch->cncl_flag != '1' && $fetch->no_of_stgs !=$fetch->current_no_of_stages  && $fetch->current_stage != 'Revised') {?>

                                                      <a href="javascript:void(0);" onClick="rr_cncl('<?php echo $fetch->id; ?>')"><b>Cancel</b></a>
                                                     
                                                     <a href="javascript:void(0)" onClick="rr_apprv('<?php echo $fetch->id; ?>')"><b>Approve</b></a>
                                                      <a href="javascript:void(0)" onClick="rr_revise('<?php echo $fetch->id; ?>')"><b>Revise</b></a>
                                                      
                                                     <?php } ?>
                                                       
                                                    </div>
                                                  </div>-->
                                                  
												
											</td>

											 

										</tr>
		<?php $i++; }} } else { ?>
			<tr align='center'>
				<td colspan="14">No Records Found</td>
			</tr>
		<?php } ?>
		</tbody>
	</table>
</div>-->

<script>
     function rr_cncl(id){

 
        

                        //e.preventDefault();

                        var cncl = prompt( 'Why Do You Want To Cancel?');
                         

                       if (cncl != null) {
                      $.ajax({
                    url:"../purchase/panel/cncl_rate_rqst.php",
                    data:{cancel_rsn:cncl,nw_id:id},
                    type:'POST',
                    success:function(e) {
                      location.reload();
                     alert('Rate Request Cancelled Successfully');
                    }
                  });
           
} 

 else {
 prompt.close();

 }

          
           
        
     }


</script>       

    <script>
     function rr_revise(id){


       

                        //e.preventDefault();

                        var rvise = prompt( 'Why Do You Want To Revise?');
                        

                       if (rvise != null) {
                      $.ajax({
                    url:"../purchase/panel/rvise_rate_rqst.php",
                    data:{revise_rsn:rvise,nww_id:id},
                    type:'POST',
                    success:function(e) {
                      location.reload();
                     alert('Rate Request Revised Successfully');
                    }
                  });
           
} 

 else {
 prompt.close();

 }

          
           
        }


</script>  

<script type="text/javascript">  

  function rr_apprv(id){      

                        //e.preventDefault();

                        var apprv = confirm( 'Are you sure to Approve?');
                        

                       if (apprv != false) {
                      $.ajax({
                    url:"purchase/apprv_rate_request.php",
                    data:{apprv_id:id},
                    type:'POST',
                    success:function(e) {
                      if(e==1){
                        location.reload();
                        //$('#searchings').load('purchase/purrateaprvl.php');
                     alert('Rate Request Approved Successfully.');
                     
                   }else{
                    alert('Rate Request Already Approved.');
                   }
                    }
                  });
           
} 

           
           
        }
    
$(document).ready(function () {
            $('table#searchings').DataTable();
        });
  </script>