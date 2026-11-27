<?php require_once('../../config.php'); ?>
<?php include_once('../../approvalmatrixfunction.php');?>
<?php session_start(); ?>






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
                                                
                                                <th>Supplier Name</th>
                                                <th>Date</th>
                                                <th>PO Value</th>
                                                <th>Raised By</th>
                                                <th>Rechecked By</th>
                                                <th>Status</th>                                                
                                                <th>Operations</th>  
                                          </tr> 
		</thead> 
    <tbody>
		<?php
			
             $sessionid = $_SESSION['ERP_SESS_ID'];
             $url = "purchase/panel/view_po_terms.php";   
            $menuid = getMenuById($con, $url);
			
            $result ="SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,c.`organisation`,b.`rfrnce`,b.`total_sum_all`,b.`po_term_type`,b.`po_type`,d.`fullname`, e.`spname` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND x.`recheck_flag` = '1' AND x.`maker_id` = '$sessionid' ORDER BY x.`created_on` DESC";

            $res = mysqli_query($con,$result);

				if (mysqli_num_rows($res) > 0){
				    


                    
					$i = 1;
					while ($fetchp = mysqli_fetch_object($res)) {
					
                                           
                                           
            if( $fetchp->currency == 'INR') { $currencycode = 'Rs.'; $currency = '';} 
          if( $fetchp->currency == 'USD') { $currencycode = '$'; $currency = '(USD)';} 
          if( $fetchp->currency == 'GBP') { $currencycode = '&pound;'; $currency = '(GBP)';}
          if( $fetchp->currency == 'CNY') { $currencycode = '&yen;'; $currency = '(CNY)';} 
          if( $fetchp->currency == 'EURO') { $currencycode = '&euro;'; $currency = '(EURO)';}           
         if( $fetchp->currency == NULL) { $currencycode = 'Rs.'; $currency = '';} 

         $dept_id=getdeptid($con,$fetchp->maker_id);
          $maintable = "prj_po_term_approval_msg";
        $request_amount='';
         if($fetchp->status == '1' && $fetchp->recheck_flag == '0'){
         $pendWith = payliststatuswith($con,$menuid,$fetchp->apprval_flag,$fetchp->final_approve,$fetchp->prj_id,'',$dept_id,$request_amount,$fetchp->maker_id,$maintable,'quote_no','prsn_id','act_status',"",$fetchp->id); 
         } else{
             $pendWith = statuswithother($con, $maintable,'quote_no', $fetchp->id, $fetchp->final_approve ,'prsn_id');
         }          
         
         
		?>

			<tr <?php if($fetchp->po_term_type=='1' || $fetchp->po_term_type=='2') { echo "style='background-color:#ff6f005e;'"; }?>> 
    <td><?php echo $i; ?></td> 
    
	<td><?php echo $fetchp->ptrm_type; ?></td>
    <td><?php echo $fetchp->pname; ?></td>
    <td><?php echo $fetchp->spname; ?></td>
    <td><?php echo $fetchp->organisation; ?></td>
    <td><?php echo $fetchp->rfrnce; ?></td>
    
    <td><?php echo $fetchp->supplier_name; ?></td>
    <td><?php echo date('d/m/Y', strtotime($fetchp->cdate)); ?></td>
    <td><?php echo $currencycode. ' ' .round($fetchp->total_sum_all). ' ' .$currency; ?></td>
    <td><?php echo $fetchp->fullname; ?></td>
    <td><?php echo $pendWith; ?></td>
     <td><?php if($fetchp->recheck_flag =='1'){
      echo 'Rechecked';
     } 
     
      
 ?></td> 

 

                                                
    <td nowrap>
 <a href="../purchase/panel/view_list_terms.php?id=<?php echo $fetchp->quotn_id;?>&pg=pend_aprvl" style="text-decoration:none;" class="btn btn-success btn-xs">VIEW</a>
<?php if( $fetchp->apprval_flag =='3' && $_SESSION['ERP_SESS_ID'] == $fetchp->maker_id){ 
  if($fetchp->po_term_type=='2'){ ?>
<a href="../purchase/panel/addnl_po_terms_mnl_ldgr.php?po_id=<?php echo $fetchp->id; ?>&q_id=<?php echo $fetchp->quotn_id; ?>&pg=pend_aprvl" style="text-decoration:none;" class="btn btn-warning btn-xs">EDIT</a>
     <?php } else if($fetchp->po_term_type=='1'){ ?>
<a href="../purchase/panel/addnl_po_terms_mnl.php?po_id=<?php echo $fetchp->id; ?>&q_id=<?php echo $fetchp->quotn_id; ?>&pg=pend_aprvl" style="text-decoration:none;" class="btn btn-warning btn-xs">EDIT</a>
     <?php }else{?>
      <a href="../purchase/panel/po_terms_mnl.php?po_id=<?php echo $fetchp->id; ?>&q_id=<?php echo $fetchp->quotn_id; ?>&pg=pend_aprvl" style="text-decoration:none;" class="btn btn-warning btn-xs">EDIT</a> 
    <?php }}?>                 
    </td>
  </tr> 
		<?php $i++;} }  else { ?>
			<tr align='center'>
				<td colspan="11">No Records Found</td>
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