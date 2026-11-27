<?php 
   require_once('../auth.php'); 
   require_once('../config.php');
   require_once('dbFun.php');
   $db = new Dbfun($con);
   
   $vl = '';
   $orgns = $_REQUEST['vl'];
   $empids = $_SESSION['ERP_SESS_ID'];
   $edt = date('Y-m-d');
   
   if($orgns==1000){
       $orgstmt1="";
       $orgstmt2="";
       $orgstmt3="";
   }else{
       $orgstmt1="AND org_id=$orgns";
       $orgstmt2="AND a.org_id=$orgns";
       //$orgstmt3="AND b.org_id=$orgns";
       $orgstmt3="AND a.org_name_id=$orgns";
   }
   
   if(isset($_POST['updt'])) // Add query
   {  
      $venidd = $_POST['venidd'];
      $empid = $_POST['empid'];
      $descp_finance = $_POST['descp_finance'];
      $query = mysqli_query($con,"UPDATE `fin_inv_proc_supplier` SET `descp_for_finance`='$descp_finance', `descp_finance_dt`='$edt', `modify_by_finance`='$empids', `status`='3' WHERE id='$venidd'") or die(mysqli_error($con));
   
      if ($query) {
         $msg="Assign Successfully.";
         //header( "refresh:3;url=view_orders.php" );
         header( "Location:mngsplrinvproc.php" );
      }
   }
   ?>
<script>
   $(document).ready(function() {
     $('#pro_id').DataTable({
         dom: 'lBfrtip',
          pagingType: "full_numbers",
          stateSave: true,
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
<div class="tab-content">
   <div class="tab-pane fade in active" id="pndng">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12">
            <?php // 72:srimanta,  536:Sasmita Pradhan, 541:manoj, 740:Rahul Sharma //comm exec 
            //287:pabitraks, 74:sushantm, 550: bunty (only viewing access)
            if($empids == '838' || $empids == '287' || $empids == '550' || $empids == '541' || $empids == '536' || $empids == '740') { ?>
               <table class="table table-striped" id='pro_id' border=''>
                  <thead>
                     <tr class="bg-dark">
                        <th>Sl. No.</th>
                        <th>Supplier</th>
                        <th>Invoice No</th>
                        <th>Invoice Date</th>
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
                        $i=1;
                        $myip=$_SERVER['REMOTE_ADDR'];
                        //$result = mysqli_query($con,"SELECT x.*,y.inventory_name,z.supplier_name,a.invc_dte,a.dispatch_date, b.org_id as orgnstn, b.bill_addrss_id as billaddr, c.organisation FROM prj_mrn x,prj_inventory y,prj_supplier z,prj_dispatch a, prj_po_order b, prj_organisation c WHERE x.suplr_name_id = z.id AND x.godwn_id = y.id AND x.inv_no = a.inv_no AND x.godwn_id = a.godwn_id AND a.ref_unq_id= b.unique_id $orgstmt3 AND b.org_id=c.id AND x.is_supplier_assign='0' AND x.is_cancel=0 AND x.mrn_status='3' AND x.status = '1' GROUP BY x.id ORDER BY x.id DESC");
                        $result = mysqli_query($con,"SELECT x.*,y.inventory_name,z.supplier_name,a.invc_dte,a.dispatch_date, a.org_name_id as orgnstn, a.bill_addrss_id as billaddr, c.organisation FROM prj_mrn x,prj_inventory y,prj_supplier z,prj_dispatch a, prj_organisation c WHERE x.suplr_name_id = z.id AND x.godwn_id = y.id AND x.inv_no = a.inv_no AND x.godwn_id = a.godwn_id $orgstmt3 AND a.org_name_id=c.id AND x.is_supplier_assign='0' AND x.is_cancel=0 AND x.mrn_status='3' AND x.status = '1' GROUP BY x.id ORDER BY x.id DESC");
                        while($fet=mysqli_fetch_object($result)){
                           $idm = $fet->id;
                           $supplier_name = $fet->supplier_name;
                           $challan_no = $fet->inv_no;
                           $challan_dt = $fet->invc_dte;
                           $dispatch_dt = $fet->dispatch_date;
                           $unique_id = $fet->unique_id;
                           $mrn_dte = $fet->mrn_dte;
                           $organisation = $fet->organisation;
                           $stmsg="<strong style='color:orange;'>Pending</strong>";
                           ?>
                     <tr style="background-color:#f5f0f4;">
                        <td><?=$i?></td>
                        <td><?=ucwords(strtolower($supplier_name))?></td>
                        <td><?=$challan_no?></td>
                        <td><?php echo date('d-m-Y', strtotime($challan_dt)); ?></td>
                        <td><?=ucwords(strtolower($organisation))?></td>
                        <td><?php echo date('d-m-Y', strtotime($mrn_dte)); ?></td>
                        <td></td>
                        <td></td>
                        <td><?=$stmsg?></td>
                        <td align="center">
                           <?php if($empids == '838') { ?>
                              <a href="supenvedt.php?mrnid=<?php echo $idm; ?>" class="text-decoration-none">
                                 <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa fa-check-square-o" ></i> Assign</button>
                              </a>
                           <?php } ?>
                        </td>
                     </tr>
                     <?php $i++; 
                        } ?>
                  </tbody>
               </table>
            <?php }else if($empids == '541'){  ?>
               <table class="table table-striped" id='pro_id' border=''>
                  <thead>
                     <tr class="bg-dark">
                        <th>Sl. No.</th>
                        <th>Supplier</th>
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
                        $i=1;
                        //$result = mysqli_query($con,"SELECT * FROM fin_inv_proc_supplier WHERE status='2' $orgstmt1 ORDER BY id DESC");
                        $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id WHERE a.status='2' $orgstmt2 ORDER BY a.id DESC"); 
                        while($fet=mysqli_fetch_object($result)){ 
                           $ide = $fet->id;
                           $totl=$db->shownamefromidAlt("SUM(totl)","fin_inv_proc_meterial","inv_supplier_id=$ide");
                           $suplr_id = $fet->suplr_id;
                           $challan_no = $fet->challan_no;
                           $challan_dt = $fet->challan_dt;
                           //$transit_ref_no = $fet->transit_ref_no;
                           $dispatch_dt = $fet->dispatch_dt;
                           $descp_commer_dt = $fet->descp_commer_dt;
                           $descp_finance_dt = $fet->descp_finance_dt;
                           $status = $fet->status;
                           $organisation = $fet->organisation;
                           $supplier_name = "";
                           $stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                           $results = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'"); 
                           while($fets=mysqli_fetch_object($results)){ $supplier_name = $fets->supplier_name; } ?>
                     <tr style="background-color:#f5f0f4;">
                        <td><?=$i?></td>
                        <td><?=ucwords(strtolower($supplier_name))?></td>
                        <td><?=$challan_no?></td>
                        <td><?php echo date('d-m-Y', strtotime($challan_dt)); ?></td>
                        <td><?=$totl?></td>
                        <td><?=ucwords(strtolower($organisation))?></td>
                        <td><?php echo date('d-m-Y', strtotime($dispatch_dt)); ?></td>
                        <td><?php echo date('d-m-Y', strtotime($descp_commer_dt)); ?></td>
                        <td></td>
                        <td><?=$stmsg?></td>
                        <td align="center">
                           <a href="supenvedt_fin.php?id=<?php echo $ide; ?>" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Assign</b></a>
                        </td>
                     </tr>
                     <?php $i++; 
                        } ?>
                  </tbody>
               </table>
            <?php }else{ ?>
               <div align="center"><strong style="color:red;">! Only for Authorised Users</strong></div>
            <?php } ?>
         </div>
      </div>
      <!-- /row-->
   </div>
   <script>
      $(document).ready(function() {
         $('#pro_ids').DataTable({
            dom: 'lBfrtip',
          pagingType: "full_numbers",
          stateSave: true,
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
            //pagingType: "full_numbers",
            //stateSave: true
         });
      });
   </script>
   <div class="tab-pane fade" id="cmpltd">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12">
            <?php if($empids == '838' || $empids == '287' || $empids == '550' || $empids == '536' || $empids == '740') { ?>
               <table class="table table-bordered" id='pro_ids' border=''>
                  <thead>
                     <tr class="bg-dark">
                        <th>Sl. No.</th>
                        <th>Supplier Name</th>
                        <th>Invoice No</th>
                        <th>Invoice Date</th>
                        <th>Invoice Amount</th>
                        <th>Organisation</th>
                        <th>Initial</th>
                        <th>Commerce</th>
                        <th>Finance</th>
                        <th>Status</th>
                        <th>Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php
                        $supplier_name = "";
                        $i=1;
                        $result = mysqli_query($con,"SELECT a.*, b.organisation, c.supplier_name FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id LEFT JOIN prj_supplier c ON a.suplr_id=c.id WHERE (a.status='2' OR a.status='3') $orgstmt2 ORDER BY a.id DESC");  
                        while($fet=mysqli_fetch_object($result)) {
                           $idq = $fet->id;
                           $suplr_id = $fet->suplr_id;
                           $challan_no = $fet->challan_no;
                           $challan_dt = $fet->challan_dt;
                           //$is_tcs = $fet->is_tcs;                           
                           /*if($is_tcs==1){
                              $totl=$db->shownamefromidAlt("SUM(billed_tot)","fin_inv_proc_supplier_tcs","sup_id=$idq");
                           }*/
                           $totl=$db->shownamefromidAlt("SUM(totl)","fin_inv_proc_meterial","inv_supplier_id=$idq");
                           //unset($is_tcs);
                           //$transit_ref_no = $fet->transit_ref_no;
                           $dispatch_dt = $fet->dispatch_dt;
                           $descp_commer_dt = $fet->descp_commer_dt;
                           $descp_finance_dt = $fet->descp_finance_dt;
                           $status = $fet->status;
                           $organisation = $fet->organisation;
                           $supplier_name = $fet->supplier_name;
                           if($status==2)$stsname="<strong style='color:orange;'>Commerce Approved</strong>";
                           if($status==3)$stsname="<strong style='color:green;'>Approved</strong>";
                        
                           /*$results = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'"); 
                           while($fets=mysqli_fetch_object($results)) {
                              $supplier_name = $fets->supplier_name;
                           }*/
                           ?>
                           <tr style="background-color:#f5f0f4;">
                              <td><?=$i?></td>
                              <td><?=ucwords(strtolower($supplier_name))?></td>
                              <td><?=$challan_no?></td>
                              <td><?php echo date('d-m-Y', strtotime($challan_dt)); ?></td>
                              <td><?=$totl?></td>
                              <td><?=ucwords(strtolower($organisation))?></td>
                              <td><?php echo date('d-m-Y', strtotime($dispatch_dt)); ?></td>
                              <td><?php echo date('d-m-Y', strtotime($descp_commer_dt)); ?></td>
                              <td>
                                 <?php if ($descp_finance_dt != '0000-00-00' && $descp_finance_dt!=NULL && $descp_finance_dt!='') {
                                    echo date('d-m-Y', strtotime($descp_finance_dt));
                                    }else echo ""; ?>
                              </td>
                              <td align="center"><?=$stsname?></td>
                              <td align="center">
                                 <a href="vw_supplier.php?id=<?php echo $idq; ?>&stat=2" class="text-decoration-none">
                                 <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa fa-file-text-o" ></i> Details</button>
                                 </a>
                              </td>
                           </tr>
                        <?php $i++; } ?>
                  </tbody>
               </table>
            <?php } else if($empids == '541') { ?>  
               <table class="table table-striped" id='pro_ids'border=''>
                  <thead>
                     <tr class="bg-dark">
                        <th>Sl. No.</th>
                        <th>Supplier</th>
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
                        $i=1;
                        
                        //$result = mysqli_query($con,"SELECT * FROM fin_inv_proc_supplier WHERE status='3' $orgstmt1 ORDER BY descp_finance_dt DESC");
                        $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id WHERE a.status='3' $orgstmt2 ORDER BY a.descp_finance_dt DESC");
                        while($fet=mysqli_fetch_object($result)) {
                        $idt = $fet->id;
                        $totl=$db->shownamefromidAlt("SUM(totl)","fin_inv_proc_meterial","inv_supplier_id=$idt");
                        $suplr_id = $fet->suplr_id;
                        $challan_no = $fet->challan_no;
                        $challan_dt = $fet->challan_dt;
                        //$transit_ref_no = $fet->transit_ref_no;
                        $dispatch_dt = $fet->dispatch_dt;
                        $descp_commer_dt = $fet->descp_commer_dt;
                        $descp_finance_dt = $fet->descp_finance_dt;
                        $status = $fet->status;
                        $organisation = $fet->organisation;
                        $supplier_name = "";
                        $stmsg="<strong style='color:green;'>Approved</strong>";
                        
                        $results = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'"); 
                        while($fets=mysqli_fetch_object($results)) {
                        $supplier_name = $fets->supplier_name;
                        }
                        ?>
                     <tr style="background-color:#f5f0f4;">
                        <td><?=$i?></td>
                        <td><?=ucwords(strtolower($supplier_name))?></td>
                        <td><?=$challan_no?></td>
                        <td><?php echo date('d-m-Y', strtotime($challan_dt)); ?></td>
                        <td><?=$totl?></td>
                        <td><?=ucwords(strtolower($organisation))?></td>
                        <td><?php echo date('d-m-Y', strtotime($dispatch_dt)); ?></td>
                        <td><?php echo date('d-m-Y', strtotime($descp_commer_dt)); ?></td>
                        <td><?php echo date('d-m-Y', strtotime($descp_finance_dt)); ?></td>
                        <td><?=$stmsg?></td>
                        <td align="center">
                           <a href="vw_supplier.php?id=<?php echo $idt; ?>&stat=3" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Details</b></a>
                        </td>
                     </tr>
                     <?php $i++; } ?>
                  </tbody>
               </table>
            <?php } else{ ?>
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
            url: 'fin_suppl.php',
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