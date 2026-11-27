<?php require_once('../../config.php'); ?>
<?php include_once('../../approvalmatrixfunction.php');?>
<?php session_start(); ?>


<?php

if(isset($_POST['rmv'])) // Delete query

{

    $id = $_POST['poid'];

$del = "UPDATE `pur_po_terms` SET `status` = '0' WHERE `id`=".$id;

$delsql = mysqli_query($con , $del);

$createdby_id = $_SESSION['ERP_SESS_ID'];

    $up_msg = addslashes($_POST['up_msg']);
 $created_on = date('Y-m-d H:i:s'); 

$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`, `status`) VALUES ('$up_msg', 'Canceled', '$createdby_id', '$id', '$created_on', '1')");

}

?>






<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">



<div class="table-responsive">
  <table class="table table-striped table-bordered" id="searchings">
    <thead>
			 <tr class="bg-dark"> 
                                                <th>Sl. No</th>
                                                
												<th>Project Type</th>
                                                <th>Project Name</th>
                                                <th>Sub Project Name</th>
                                                <th>Organisation</th>
                                                <th>Reference</th>
                                                <th>PR No.</th>
                                                <th>Supplier Name</th>
                                                <th>Date</th>
                                                <th>PO Value</th>
                                                <th>Raised By</th>
                                                <th>Status</th>
                                                <th>Pending With</th>
                                                
                                                <th>Operations</th>  
                                          </tr> 
		</thead> 
    <tbody>
		<?php
			
              			
			//$result = "SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,b.`rfrnce`,b.`total_sum_all`,b.`po_term_type`, o.`organisation` ,d.`fullname`, e.`spname`FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,  `prj_organisation` o,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id`  AND x.`status` = '1' AND x.`recheck_flag` = '0'  AND b.`org_id`=o.`id` AND x.`maker_id` = d.`id` ORDER BY x.`created_on` DESC";
			
			$result = "SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,b.`rfrnce`,b.`total_sum_all`,b.`po_term_type`, b.`po_type`, o.`organisation` ,d.`fullname`, e.`spname`FROM `pur_po_terms` x LEFT JOIN `prj_project` y ON x.`prj_id` = y.`id`
			JOIN `prj_supplier` a ON x.`supl_name`=a.`id`
			JOIN `prj_quotation` b ON x.`quotn_id` = b.`quote_no`
			LEFT JOIN `prj_organisation` o ON b.`org_id`=o.`id` 
			LEFT JOIN `mstr_emp` d ON x.`maker_id` = d.`id`
			 JOIN `prj_subproject` e ON x.`sp_id` = e.`id` WHERE x.`status` = '1' AND x.`recheck_flag` = '0'    ORDER BY x.`created_on` DESC";

            $res = mysqli_query($con,$result);

				if (mysqli_num_rows($res) > 0){
				    $url = "purchase/panel/view_po_terms.php";
                    $menuid = getMenuById($con, $url);

                    $sessionid = $_SESSION['ERP_SESS_ID'];

                    $maintable = "prj_po_term_approval_msg";


                    
					$i = 1;
					while ($fetchp = mysqli_fetch_object($res)) {
					$stage_no = $fetchp->apprval_flag;

                    $status = $fetchp->final_approve;

                    $project_id=$fetchp->prj_id;
                    $subproject_id=$fetchp->sp_id;
                    $dept_id=getdeptid($con,$fetchp->maker_id);
                     $request_amount=$fetchp->total_sum_all;
                     
                     if($status==4){
                
                $result4 = mysqli_query($con, "SELECT `updt_by_id` FROM $maintable WHERE `unique_id` = ".$fetchp->id." ORDER BY `id` DESC LIMIT 1");
                $fetch4 = mysqli_fetch_object($result4);
               $approvers_array = array($fetch4->updt_by_id); 
            }else{

            $approver = checkbutton($con, $menuid, $stage_no, $status, $project_id, $subproject_id, $dept_id, $request_amount, $maintable, 'unique_id', $fetchp->id, 'updt_by_id', 'act_status', $fetchp->createdby_id,'act_status');                             
            $approvers_array = explode(",", $approver); 
            

            }
            $pr_no = array('');         
    
                        if($fetchp->unique_id!=''){
                        $sql_fetch = mysqli_query($con,"SELECT `pr_no` FROM `prj_quote_material_vitual_table` WHERE `unique_id` = '$fetchp->unique_id' GROUP BY `pr_no`");
  
                  while($fetchp1 = mysqli_fetch_object($sql_fetch)){
                     array_push($pr_no, $fetchp1->pr_no );
                  }}


                if (in_array($sessionid, $approvers_array)) { 
                                           
                                           
            if( $fetchp->currency == 'INR') { $currencycode = 'Rs.'; $currency = '';} 
          if( $fetchp->currency == 'USD') { $currencycode = '$'; $currency = '(USD)';} 
          if( $fetchp->currency == 'GBP') { $currencycode = '&pound;'; $currency = '(GBP)';}
          if( $fetchp->currency == 'CNY') { $currencycode = '&yen;'; $currency = '(CNY)';} 
          if( $fetchp->currency == 'EURO') { $currencycode = '&euro;'; $currency = '(EURO)';}           
         if( $fetchp->currency == NULL) { $currencycode = 'Rs.'; $currency = '';} 

                       // if(($fetchp->stg1_approve == 0 && ($_SESSION['ERP_SESS_ID'] == 16 || $_SESSION['ERP_SESS_ID'] == 6)) || ($fetchp->stg2_approve == 0 && $fetchp->stg1_approve == 1 && $_SESSION['ERP_SESS_ID'] == 23 ) || ($fetchp->final_approve == 0 && $fetchp->stg2_approve == 1 && ($_SESSION['ERP_SESS_ID'] == 1 || $_SESSION['ERP_SESS_ID'] == 12) ) )    {
                       
                       

         if($fetchp->status == '1' && ($fetchp->recheck_flag == '0' && $fetchp->hold_flag == '0') && ($fetchp->final_approve == '0' || $fetchp->final_approve == '2')){
     //$pendWith = payliststatuswith($con,$menuid,$fetchp->apprval_flag,$fetchp->final_approve,'','','','',$fetchp->maker_id);
     $pendWith = payliststatuswith($con,$menuid,$stage_no,$status,$project_id,$subproject_id,$dept_id,$request_amount,$fetchp->maker_id,$maintable,'quote_no','prsn_id','act_status',$fetchp->id,$fetchp->id,'po_status');
  } 
  else{
    $pendWith = statuswithother($con, $maintable,'quote_no', $fetchp->id, $fetchp->final_approve ,'prsn_id');
  }
  
  $approval_remark = getapprovalremark($con,$menuid,'prj_po_term_approval_msg',$fetchp->quotn_id,$fetchp->apprval_flag, 'quote_no','act_status','po_status');
		?>

			<tr <?php if($fetchp->po_term_type=='1') { echo "style='background-color:#ff6f005e;'"; } else if($fetchp->po_term_type=='2'){echo "style='background-color:#fff9c4;'";}else if($fetchp->po_type=='Asset Purchase Order'){echo "style='background-color:#a7ffeb;'";}?>> 
    <td><?php echo $i; ?></td> 
    
	<td><?php echo $fetchp->ptrm_type; ?></td>
    <td><?php echo $fetchp->pname; ?></td>
    <td><?php echo $fetchp->spname; ?></td>
    <td><?php echo $fetchp->organisation; ?></td>
    <td><?php echo $fetchp->rfrnce; ?></td>
    <td><?php echo implode("<br />", $pr_no); ?></td>
    <td><?php echo $fetchp->supplier_name; ?></td>
    <td><?php echo date('d/m/Y', strtotime($fetchp->cdate)); ?></td>
    <td><?php echo $currencycode. ' ' .round($fetchp->total_sum_all). ' ' .$currency; ?></td>
    <td><?php echo $fetchp->fullname; ?></td>
     <td><?php if($fetchp->recheck_flag =='1'){
      echo 'Rechecked';
     } else if($fetchp->hold_flag =='1'){
      echo 'Hold';
     } else if($fetchp->apprval_flag == '0'){

      echo 'Pending';

    } else {
      echo 'Stage '. $fetchp->apprval_flag .' Approval';
     }
     
      
 ?></td> 

 <td><?php echo $pendWith;?></td>
 

                                                
    <td nowrap>
      <a href="../purchase/panel/view_list_terms.php?id=<?php echo $fetchp->quotn_id; ?>&pg=pend_aprvl" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>VIEW</b></a>
<?php //if( $fetchp->stg1_approved_by =='0' && $_SESSION['ERP_SESS_ID'] == $fetchp->maker_id){ 
  //if($fetchp->po_term_type=='2'){ ?>
<!--<a href="addnl_po_terms_mnl_ldgr.php?po_id=<?php echo $fetchp->id; ?>&&q_id=<?php echo $fetchp->quotn_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" ><b>EDIT</b></a>
     <?php //} else{?>
      <a href="../purchase/panel/po_terms_mnl.php?po_id=<?php echo $fetchp->id; ?>&&q_id=<?php //echo $fetchp->quotn_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" ><b>EDIT</b></a> 
    <?php //}} if(!$fetchp->po_term_type=='2'){ if ( $fetchp->stg1_approve =='0' && ($_SESSION['ERP_SESS_ID'] ==16 || $_SESSION['ERP_SESS_ID'] == 6)){ ?>      
       
      <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-success btn-xs term_stg1_pomodal" data-toggle="modal" data-target="#modalpo_term_stg1" data-poid="<?php echo $fetchp->id; ?>"><b>APPROVE</b></a>
      <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-warning btn-xs rechkpomodal" data-toggle="modal" data-target="#modalpo_rechk" data-poid="<?php //echo $fetchp->id; ?>"><b>RECHECK</b> </a>
      <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-danger btn-xs cancelpomodal" data-toggle="modal" data-target="#modalpo_cancel" data-poid="<?php //echo $fetchp->id; ?>"><b>CANCEL</b> </a>
    <?php //} else if( $fetchp->stg2_approve =='0' && $fetchp->stg1_approve =='1' &&  $_SESSION['ERP_SESS_ID'] == 23){?>
        <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-success btn-xs term_stg2_pomodal" data-toggle="modal" data-target="#modalpo_term_stg2" data-poid="<?php //echo $fetchp->id; ?>"><b>APPROVE</b></a>
      <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-warning btn-xs rechkpomodal" data-toggle="modal" data-target="#modalpo_rechk" data-poid="<?php //echo $fetchp->id; ?>"><b>RECHECK</b> </a>
      <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-danger btn-xs cancelpomodal" data-toggle="modal" data-target="#modalpo_cancel" data-poid="<?php //echo $fetchp->id; ?>"><b>CANCEL</b> </a>
      
    <?php //} else if($fetchp->final_approve =='0' && $fetchp->stg2_approve =='1' && ($_SESSION['ERP_SESS_ID'] == 1 || $_SESSION['ERP_SESS_ID'] == 12)){?>
        <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-success btn-xs apprv_pomodal" data-toggle="modal" data-target="#modalpo_term_apprv" data-poid="<?php //echo $fetchp->id; ?>"><b>APPROVE</b></a>
      <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-warning btn-xs rechkpomodal" data-toggle="modal" data-target="#modalpo_rechk" data-poid="<?php //echo $fetchp->id; ?>"><b>RECHECK</b> </a>
      <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-danger btn-xs cancelpomodal" data-toggle="modal" data-target="#modalpo_cancel" data-poid="<?php //echo $fetchp->id; ?>"><b>CANCEL</b> </a>

<?php //} else if($fetchp->final_approve =='1' && $fetchp->po_flag =='0'){?>
      <a href="javascript:void(0)" onClick="po_term_genrt('<?php //echo $fetchp->quotn_id; ?>')" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Generate PO?');" >
        <b>GENERATE PO</b>
      </a> 
      <?php //} } if($fetchp->final_approve =='1' && $fetchp->po_flag =='1'){?>
           <span style="color:darkred;"><b>PO Generated</b></span>-->
           <?php //} ?>                 
    </td>
  </tr> 
		<?php $i++;} } } else { ?>
			<tr align='center'>
				<td colspan="14">No Records Found</td>
			</tr>
		<?php } ?>
		</tbody>
	</table>
</div>

<script type="text/javascript">  

  function po_term_del(id){      

                        //e.preventDefault();

                        var del = confirm( 'Are you sure to Delete?');
                        

                       if (del != false) {
                      $.ajax({
                    url:"purchase/pur_po_term_del.php",
                    data:{rid:id},
                    type:'POST',
                    success:function(e) {
                   location.reload();   
                     alert(e);
                     
                   
                    }
                  });
           
} 

           
           
        }
    

  
  </script>

  <script type="text/javascript">  

  function po_term_stg1(id){      

                        //e.preventDefault();

                        var apprv = confirm( 'Are you sure to Approve?');
                        

                       if (apprv != false) {
                      $.ajax({
                    url:"purchase/pur_po_term_stg1.php",
                    data:{stg1_id:id},
                    type:'POST',
                    success:function(e) {
                     location.reload(); 
                     alert(e);
                   
                    }
                  });
           
} 

           
           
        }
    

  
  </script>

  <script type="text/javascript">  

  function po_term_stg2(id){      

                        //e.preventDefault();

                        var apprv = confirm( 'Are you sure to Approve?');
                        

                       if (apprv != false) {
                      $.ajax({
                    url:"purchase/pur_po_term_stg2.php",
                    data:{stg2_id:id},
                    type:'POST',
                    success:function(e) {
                      location.reload();
                     alert(e);
                  
                    }
                  });
           
} 

           
           
        }
    

  
  </script>
  <script type="text/javascript">  

  function po_term_apprv(id){      

                        //e.preventDefault();

                        var apprv = confirm( 'Are you sure to Approve?');
                        

                       if (apprv != false) {
                      $.ajax({
                    url:"purchase/pur_po_term_aprvl.php",
                    data:{fnl_id:id},
                    type:'POST',
                    success:function(e) {
                      location.reload();
                     alert(e);
                   
                    }
                  });
           
} 

           
           
        }
    

  
  </script>


  <script type="text/javascript">  

  function po_term_genrt(id){      

                        //e.preventDefault();

                        var apprv = confirm( 'Are you sure to Generate PO?');
                        

                       if (apprv != false) {
                      $.ajax({
                    url:"purchase/pur_po_term_generate.php",
                    data:{po_id:id},
                    type:'POST',
                    success:function(e) {
                     location.reload(); 
                     alert(e);
                   
                    }
                  });
           
} 

           
           
        }
    

  
  </script>

  <script type="text/javascript">
    $('.rechkpomodal').on('click',function() {

           var poid = $(this).data("poid");

            $.ajax({

                 type: 'POST',

                 url: "purchase/pur_po_term_recheck.php",

                 data: { poid : poid },

                 cache: false,

                 success: function(html){

                   $("#modalpo_rechk").find(".modal-body").empty();

                   $("#modalpo_rechk").find(".modal-body").append(html);

               }

             });

         });

    $('.cancelpomodal').on('click',function() {

           var poid = $(this).data("poid");

            $.ajax({

                 type: 'POST',

                 url: "purchase/pur_po_term_del.php",

                 data: { poid : poid },

                 cache: false,

                 success: function(html){

                   $("#modalpo_cancel").find(".modal-body").empty();

                   $("#modalpo_cancel").find(".modal-body").append(html);

               }

             });

         });
    $('.term_stg1_pomodal').on('click',function() {

           var poid = $(this).data("poid");

            $.ajax({

                 type: 'POST',

                 url: "purchase/pur_po_term_stg1.php",

                 data: { poid : poid },

                 cache: false,

                 success: function(html){

                   $("#modalpo_term_stg1").find(".modal-body").empty();

                   $("#modalpo_term_stg1").find(".modal-body").append(html);

               }

             });

         });

    $('.term_stg2_pomodal').on('click',function() {

           var poid = $(this).data("poid");

            $.ajax({

                 type: 'POST',

                 url: "purchase/pur_po_term_stg2.php",

                 data: { poid : poid },

                 cache: false,

                 success: function(html){

                   $("#modalpo_term_stg2").find(".modal-body").empty();

                   $("#modalpo_term_stg2").find(".modal-body").append(html);

               }

             });

         });

    $('.apprv_pomodal').on('click',function() {

           var poid = $(this).data("poid");

            $.ajax({

                 type: 'POST',

                 url: "purchase/pur_po_term_aprvl.php",

                 data: { poid : poid },

                 cache: false,

                 success: function(html){

                   $("#modalpo_term_apprv").find(".modal-body").empty();

                   $("#modalpo_term_apprv").find(".modal-body").append(html);

               }

             });

         });
$(document).ready(function () {
            $('table#searchings').DataTable();
        });

  </script>

  <div class="modal fade" id="modalpo_rechk" tabindex="-1" role="dialog">

         <div class="modal-dialog">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  

               </div>

               <div class="modal-body">

               </div>

               

            </div>

            <!-- /.modal-content -->

         </div>

         <!-- /.modal-dialog -->

      </div>

      <div class="modal fade" id="modalpo_cancel" tabindex="-1" role="dialog">

         <div class="modal-dialog">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  

               </div>

               <div class="modal-body">

               </div>

               

            </div>

            <!-- /.modal-content -->

         </div>

         <!-- /.modal-dialog -->

      </div>

      <div class="modal fade" id="modalpo_term_stg1" tabindex="-1" role="dialog">

         <div class="modal-dialog">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  

               </div>

               <div class="modal-body">

               </div>

               

            </div>

            <!-- /.modal-content -->

         </div>

         <!-- /.modal-dialog -->

      </div>

      <div class="modal fade" id="modalpo_term_stg2" tabindex="-1" role="dialog">

         <div class="modal-dialog">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  

               </div>

               <div class="modal-body">

               </div>

               

            </div>

            <!-- /.modal-content -->

         </div>

         <!-- /.modal-dialog -->

      </div>

      <div class="modal fade" id="modalpo_term_apprv" tabindex="-1" role="dialog">

         <div class="modal-dialog">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  

               </div>

               <div class="modal-body">

               </div>

               

            </div>

            <!-- /.modal-content -->

         </div>

         <!-- /.modal-dialog -->

      </div>