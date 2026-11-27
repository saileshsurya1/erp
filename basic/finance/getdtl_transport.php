<?php 
   require_once('../auth.php'); 
   require_once('../config.php');
   require_once('function.php');
   require_once('dbFun.php');
   $db = new Dbfun($con);  
   $orgns = $_REQUEST['vl'];
   $empids = $_SESSION['ERP_SESS_ID'];
   $edt = date('Y-m-d');
   
   if($orgns==1000){
       $orgstmt1="";
       $orgstmt2="";
   }else{
       $orgstmt1="AND org=$orgns";
       $orgstmt2="AND a.org=$orgns";
   }
   if(isset($_POST['updt'])){
    $tranidd = $_POST['tranidd'];
    $empid = $_POST['empid'];
       $descp_finance = $_POST['descp_finance'];  
       $query = mysqli_query($con,"UPDATE `transport_entry` SET descp_fin='$descp_finance', descp_fin_dt='$edt', descp_fin_emp='$empid', status='3' WHERE id='$tranidd'") or die(mysqli_error($con));
    if ($query) {
      $msg="Assign Successfully.";
      //header( "refresh:3;url=view_orders.php" );
      header( "Location:mngtransinvproc.php" );
    }
   }
   ?>
  <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
  <!-- datattable -->
   <div class="tab-content">
      <div class="tab-pane fade in active" id="pndng">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12">
                  <script>
                     $(document).ready(function() {
                      $('#pro_idq,#pro_idm').DataTable({
                        dom: 'lBfrtip',
                        //scrollX: true,
                        buttons: [
                          {extend: 'copy'},
                          {extend: 'csv'},
                          {extend: 'excel'},
                          {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
                          {extend: 'print',
                            customize: function(win) {
                              $(win.document.body).addClass('white-bg');
                              $(win.document.body).css('font-size', '10px');
                              $(win.document.body).find('table')
                                  .addClass('compact')
                                  .css('font-size', 'inherit');
                              }
                          }
                        ]
                      });



                     });  
                      
                  </script>
                  <?php  
                  //74:sushantm, 72:srimanta, 287:pabitraks, 536:Sasmita Pradhan, 541:Manoj ojha, 740:Rahul Sharma //comm exec
                  if($empids == '838' || $empids == '287' || $empids == '536' || $empids == '740'){ ?>
                     <table class="table table-striped" id='pro_idq' border=''>
                        <thead>
                           <tr class="bg-dark">
                              <th>Sl.</th>
                              <th>Transporter</th>
                              <th>Invoice No</th>
                              <th>Invoice Date</th>
                              <th>Invoice Amount</th>
                              <th>Organisation</th>
                              <th>Initial</th>
                              <th>Commercial</th>
                              <th>Finance</th>
                              <th>Status</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              $inn = "";
                              $i=1;
                              
                              //$result = mysqli_query($con,"SELECT * FROM transport_entry WHERE status='1' $orgstmt1 AND is_cancel=0");
                              $result = mysqli_query($con,"SELECT a.*, b.organisation FROM transport_entry a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='1' $orgstmt1 AND a.is_cancel=0 ORDER BY a.id DESC"); 
                              while($fet=mysqli_fetch_object($result)){ 
                                  $idm = $fet->id;
                                  $totl=$db->shownamefromidAlt("SUM(totalamnt)","transport_details","trans_inv_id=$idm");
                                  $refno = $fet->refno;
                                  $cdt = $fet->cdat;
                                  $enterby = $fet->enterby;
                                  $status = $fet->status;
                              
                                  $empcode = $fet->empcode;
                                  $invtype = $fet->invtype;
                                  $invno = $fet->invno;
                                  $userdt = $fet->userdate;
                                  $transporter = $fet->transporter;
                                  $doc_path = $fet->doc_path;                
                                  $organisation = $fet->organisation;
                                  $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);
                                    
                                  ?>
                           <tr style="background-color:#f5f0f4;">
                              <td><?php echo $i; ?></td>
                              <td><?=ucwords(strtolower($trns))?></td>
                              <td><?php echo $invno; ?></td>
                              <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                              <td><?php echo $totl; ?></td>
                              <td><?=ucwords(strtolower($organisation))?></td>
                              <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                              <td></td>
                              <td></td>
                              <td><?php if($status==1){ ?><strong style="color:orange;">Pending</strong><?php } ?></td>
                              <td align="center">
                                 <?php if($empids == '541' || $empids == '536' || $empids == '740'){ ?>
                                    <a href="transport_edit.php?id=<?php echo $idm; ?>" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Assign</b></a>
                                 <?php }
                                 if(!file_exists($doc_path)){ ?>
                                    <label style="text-decoration:none;margin-top:4px;"><b>Attachment Not Found</b></label>
                                 <?php }else{ ?>
                                    <a href="<?php echo $doc_path; ?>" class="btn btn-info btn-xs" download style="text-decoration:none;margin-top:4px;"><b>Download Attachment</b></a>
                                 <?php } ?>
                              </td>
                           </tr>
                           <?php
                              $i++;
                              } 
                              ?>
                        </tbody>
                     </table>
                  <?php }else if($empids == '541'){  ?>
                     <table class="table table-striped" id='pro_idm' border=''>
                        <thead>
                           <tr class="bg-dark">
                              <th>Sl.</th>
                              <th>Transporter Name</th>
                              <th>Challan No</th>
                              <th>Invoice Type</th>
                              <th>Invoice Date</th>
                              <th>Invoice Amount</th>
                              <th>Initial</th>
                              <th>Commercial</th>
                              <th>Finance</th>
                              <th>Status</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              $inn = "";
                              $i=1; 
                              $result = mysqli_query($con,"SELECT * FROM transport_entry WHERE status='2' $orgstmt1 AND is_cancel=0");  
                              while($fet=mysqli_fetch_object($result))
                              {
                              $idr = $fet->id;
                              $totl=$db->shownamefromidAlt("SUM(totalamnt)","transport_details","trans_inv_id=$idr");
                              $refno = $fet->refno;
                              $cdt = $fet->cdat;
                              $enterby = $fet->enterby;
                              $status = $fet->status;
                              
                              $empcode = $fet->empcode;
                              $invtype = $fet->invtype;
                              $invno = $fet->invno;
                              $userdt = $fet->userdate;
                              
                              $transporter = $fet->transporter;
                              $doc_paths = $fet->doc_path;
                              
                              $descp_commer = $fet->descp_commr;
                              $modify_dt_commer = $fet->descp_commr_dt;
                              
                              $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);
                              
                              ?>
                           <tr style="background-color:#f5f0f4;">
                              <td><?php echo $i; ?></td>
                              <td><?php echo $trns; ?></td>
                              <td><?php echo $invno; ?></td>
                              <td><?php echo $invtype; ?></td>
                              <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                              <td><?php echo $totl; ?></td>
                              <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                              <td><?php echo date('d-m-Y', strtotime($modify_dt_commer)); ?></td>
                              <td></td>
                              <td><?php if($status==2){ ?><strong style="color:orange;">Commerce Approved</strong><?php } ?></td>
                              <td align="center">
                                 <!--<button data-id='<?php echo $idr; ?>' id='detls' class="btn btn-success btn-xs" style="text-decoration:none;"><b>Assign</b></button>-->
                                 <a href="transport_edit_finance.php?id=<?php echo $idr; ?>" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Assign</b></a>
                                 <br>
                                 <?php
                                    if(!file_exists($doc_paths))
                                    {
                                    ?>
                                 <label style="text-decoration:none;margin-top:4px;"><b>Attachment Not Found</b></label>
                                 <?php
                                    }
                                    else
                                    {
                                    ?>
                                 <a href="<?php echo $doc_paths; ?>" class="btn btn-info btn-xs" download style="text-decoration:none;margin-top:4px;"><b>Download Attachment</b></a>
                                 <?php
                                    }
                                    ?>
                              </td>
                           </tr>
                           <?php
                              $i++;
                              } 
                              ?>
                        </tbody>
                     </table>
                  <?php }else{ ?>
                     <div align="center"><strong style="color:red;">! Only for Authorised Users</strong></div>
                  <?php } ?>              
               </div>
            </div>
      </div>
      <div class="modal fade" id="empModal" role="dialog">
         <div class="modal-dialog  modal-lg" >
            <!-- Modal content-->
            <div class="modal-content">
               <div class="modal-header">
                  <h4 class="modal-title">Finance Description - </h4>
               </div>
               <div class="modal-body">
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
               </div>
            </div>
         </div>
      </div>
      <div class="tab-pane fade" id="cmpltd">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
               <script>
                  $(document).ready(function() {
                    $('#pro_ids,#pro_idp').DataTable({
                        dom: 'lBfrtip',
                        //scrollX: true,
                        buttons: [
                          {extend: 'copy'},
                          {extend: 'csv'},
                          {extend: 'excel'},
                          {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
                          {extend: 'print',
                            customize: function(win) {
                              $(win.document.body).addClass('white-bg');
                              $(win.document.body).css('font-size', '10px');
                              $(win.document.body).find('table')
                                  .addClass('compact')
                                  .css('font-size', 'inherit');
                              }
                          }
                        ]
                    });
                  });
               </script>
               <?php  if($empids == '838' || $empids == '287' || $empids == '536' || $empids == '740'){ ?>
                  <table class="table table-striped" id='pro_ids'border=''>
                     <thead>
                        <tr style="background-color:#E5E7E9;">
                           <th>Sl.</th>
                           <th>Transporter</th>
                           <th>Invoice No</th>
                           <th>Invoice Date</th>
                           <th>Invoice Amount</th>
                           <th>Organisation</th>
                           <th>Initial</th>
                           <th>Commercial</th>
                           <th>Finance</th>
                           <th>Status</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php
                        $inn = "";
                        $i=1;
                        $result = mysqli_query($con,"SELECT a.*, b.organisation FROM transport_entry a LEFT JOIN prj_organisation b ON a.org=b.id WHERE (a.status='2' OR a.status='3' OR a.is_cancel=1) $orgstmt2 ORDER BY a.id DESC");
                        while($fet=mysqli_fetch_object($result)){
                           $idg = $fet->id;
                           $totl=$db->shownamefromidAlt("SUM(totalamnt)","transport_details","trans_inv_id=$idg");
                           $refno = $fet->refno;
                           $cdt = $fet->cdat;
                           $enterby = $fet->enterby;
                           $empcode = $fet->empcode;
                           $invtype = $fet->invtype;
                           $invno = $fet->invno;
                           $userdt = $fet->userdate;
                           $status = $fet->status;
                           $transporter = $fet->transporter;
                           $organisation = $fet->organisation;
                           $descp_commer = $fet->descp_commr;
                           $modify_dt_commer = $fet->descp_commr_dt;
                           $descp_fin_dt = $fet->descp_fin_dt;
                           
                           $is_cancel = $fet->is_cancel;
                           if($is_cancel==1){
                             $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
                             $btncls="danger";
                             $btncls2="danger";
                             $invno=$fet->cinvno;
                           }else {
                             $btncls="default";
                             $btncls2="success";
                           }
                           
                           //=====updated======================
                           if ($descp_fin_dt!=NULL && $descp_fin_dt!='' && $descp_fin_dt!='0000-00-00') {
                               $mydate = date('d-m-Y', strtotime($descp_fin_dt));
                           } else {
                               $mydate = '';
                           }
                           if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
                               $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
                           } else {
                               $modify_dt_commer = '';
                           }
                           //=====updated======================
                           
                           $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);   
                           ?>
                           <tr class="<?=$btncls?>">
                              <td><?=$i?></td>
                              <td><?=ucwords(strtolower($trns))?></td>
                              <td><?=$invno?></td>
                              <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                              <td><?=$totl?></td>
                              <td><?=ucwords(strtolower($organisation))?></td>
                              <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                              <td><?=$modify_dt_commer?></td>
                              <td><?=$mydate?></td>
                              <td>
                                 <?php 
                                    if($is_cancel==1){ ?><strong style="color:red;">Cancelled</strong>
                                 <?php } 
                                    else if($status==3){ ?><strong style="color:green;">Approved</strong>
                                 <?php } 
                                    else if($status==2){ ?><strong style="color:orange;">Commerce Approved</strong>
                                 <?php }
                                    ?>
                              </td>
                               <td align="center">
                                 <a href="view_transport.php?id=<?php echo $idg; ?>&stat=2" class="text-decoration-none">
                                 <button type="button" class="btn btn-<?=$btncls2?> btn-xs mb-1"><i class="fa fa-file-text-o" ></i> Details</button>
                                 </a>
                              </td>
                           </tr>
                        <?php $i++; }  ?>
                     </tbody>
                  </table>
               <?php }else if($empids == '541'){ ?>
                  <table class="table table-striped" id='pro_idp' border=''>
                     <thead>
                        <tr style="background-color:#E5E7E9;">
                           <th>Sl.</th>
                           <th>Transporter Name</th>
                           <th>Challan No</th>
                           <th>Invoice Type</th>
                           <th>Invoice Date</th>
                           <th>Invoice Amount</th>
                           <th>Initial</th>
                           <th>Commercial</th>
                           <th>Finance</th>
                           <th>Status</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php
                           $inn = "";
                           $i=1;
                           $result = mysqli_query($con,"SELECT * FROM transport_entry WHERE status='3' $orgstmt1 OR is_cancel=1");  
                           while($fet=mysqli_fetch_object($result))
                           {
                             $idp = $fet->id;
                             $totl=$db->shownamefromidAlt("SUM(totalamnt)","transport_details","trans_inv_id=$idp");
                             $cdt = $fet->cdat;
                             $invtype = $fet->invtype;
                             $invno = $fet->invno;
                             $userdt = $fet->userdate;
                             $transporter = $fet->transporter;
                             $modify_dt_commer = $fet->descp_commr_dt;
                             $descp_fin_dt = $fet->descp_fin_dt;
                             $is_cancel = $fet->is_cancel;
                             $status = $fet->status;
                           
                             if($is_cancel==1){
                               $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
                               $btncls="danger";
                               $btncls2="danger";
                               $invno=$fet->cinvno;
                             }else {
                               $btncls="default";
                               $btncls2="success";
                             }
                           
                             $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);
                           
                             //=====updated======================
                             if ($descp_fin_dt!=NULL && $descp_fin_dt!='' && $descp_fin_dt!='0000-00-00') {
                                 $descp_fin_dt = date('d-m-Y', strtotime($descp_fin_dt));
                             } else {
                                 $descp_fin_dt = '';
                             }
                             if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
                                 $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
                             } else {
                                 $modify_dt_commer = '';
                             }
                             //=====updated======================
                           
                             ?>
                        <tr class="<?=$btncls?>">
                           <td><?php echo $i; ?></td>
                           <td><?php echo $trns; ?></td>
                           <td><?php echo $invno; ?></td>
                           <td><?php echo $invtype; ?></td>
                           <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                           <td><?php echo $totl; ?></td>
                           <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                           <td><?php echo $modify_dt_commer; ?></td>
                           <td><?php echo $descp_fin_dt; ?></td>
                           <td>
                              <?php if($is_cancel==1){ ?><strong style="color:red;">Cancelled</strong><?php }
                                 else if($status==3){ ?><strong style="color:green;">Approved</strong>
                              <?php }  ?>
                           </td>
                            <td align="center">
                              <a href="view_transport.php?id=<?php echo $idp; ?>&stat=3" class="text-decoration-none">
                              <button type="button" class="btn btn-<?=$btncls2?> btn-xs mb-1"><i class="fa fa-file-text-o" ></i> Details</button>
                              </a>
                           </td>
                        </tr>
                        <?php
                           $i++;
                           } 
                           ?>
                     </tbody>
                  </table>
               <?php  }else{ ?>
                  <div align="center"><strong style="color:red;">! Only for Authorised Users</strong></div>
               <?php } ?>
            </div>
         </div>
      </div>
   </div>

<script>
   $(document).ready(function() {  
     
     $('#detls').click(function(){
      
      var userid = $(this).data('id');
   
      // AJAX request
      $.ajax({
       url: 'fin_assign_transport.php',
       type: 'post',
       data: {userid: userid},
       success: function(response){ 
         // Add response in Modal body
         $('.modal-body').html(response);
   
         // Display Modal
         $('#empModal').modal('show'); 
       }
     });
    });
   });
   
</script>