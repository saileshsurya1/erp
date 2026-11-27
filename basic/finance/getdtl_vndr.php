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
<!-- datatable -->

   <div class="tab-content">
      <div class="tab-pane fade in active" id="pndng">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
               <script>  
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
                   
               </script>
               <?php 
               //740:Rahul Sharma ,838:Deepak Kumar Jena//Ist Approval
               //541:manoj kumar ojha//Second Approval
               if($empids == '838' || $empids == '740' || $empids == '541' ){ ?>
                  <table class="table table-striped" id='pro_idq' border=''>
                     <thead>
                        <tr style="background-color:#E5E7E9;">
                           <th>Sl.</th>
                           <th>Invoice No</th>
                           <th>Invoice Date</th>
                           <th>Invoice Amount</th>
                           <th>Vendor Name</th>
                           <th>Project</th>
                           <th>Job order</th>
                           <!-- <th>Initial</th>
                           <th>Commercial</th>
                           <th>Finance</th> -->
                           <th>Status</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php
                        $inn = "";
                        $i=1;
                        //$result = mysqli_query($con,"SELECT * FROM fin_voucher WHERE status='1' $orgstmt1 AND is_cancel=0");
                        $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='0' $orgstmt1 ORDER BY a.updated DESC"); 
                        while($fet=mysqli_fetch_object($result)){
                          /*  `id`, `refno`, `enterby`, `cdt`, `empcode`, `invtype`, `invno`, `userdt`, `vendornm`, `projnm`, `joborder`, `org`, `uniqid`, `status`  */
                          $idm = $fet->id;
                           $totl=$db->shownamefromidAlt("SUM(totl)","fin_voucher_details","voucher_id=$idm");
                          $refno = $fet->refno;
                          $enterby = $fet->enterby;
                          $cdt = $fet->cdt;
                          $empcode = $fet->empcode;
                          $invtype = $fet->invtype;
                          $invno = $fet->invno;
                          $cinvno = $fet->cinvno;
                          $projnm = $fet->projnm;
                           $joborder = $fet->joborder;
                          
                          $userdt = $fet->userdt;
                          $vendornm = $fet->vendornm;
                          $projnm = $fet->projnm;
                          $joborder = $fet->joborder;
                          $organisation = $fet->organisation;
                          $org = $fet->org;
                          $uniqid = $fet->uniqid;
                          $status = $fet->status;
                           if($status==3)$invno=$cinvno;
                          //$chkstat = $fet->chkstat;
                        
                          if($status =="0")$stmsg="<strong style='color:orange;'>Raised</strong>";
                          else if($status == "2")$stmsg="<strong style='color:limegreen;'>Passed</strong>";
                          else if($status == "9")$stmsg="<strong style='color:blue;'>Initial Approved</strong>";
                          else if($status == "1")$stmsg="<strong style='color:darkgreen;'>Approved</strong>";
                          else if($status == "4")$stmsg="<strong style='color:brown;'>Recheck Request</strong>";
                        
                          //$vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
                           //$projnm = getDtls($con,'pname','prj_project','id',$projnm);
                           $vndr=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$vendornm");
                           $projnm=$db->shownamefromidAlt("pname","prj_project","id=$projnm");
                           $jon=$db->shownamefromidAlt("jon","prj_joborder_req","id=$joborder");
                        
                          ?>
                           <tr style="background-color:#f5f0f4;">
                              <td><?php echo $i; ?></td>
                              <td><?php echo $invno; ?></td>
                              <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                              <td><?php echo $totl; ?></td>
                              <td><?php echo ucwords(strtolower($vndr)); ?></td>
                              <td><?php echo ucwords(strtolower($projnm)); ?></td>
                              <td><?php echo $jon; ?></td>
                              <td><?php echo $stmsg; ?></td>
                               <td align="center">
                                 <a href="vw_voucher.php?vchr_id=<?php echo $idm; ?>" class="text-decoration-none btn btn-success" style="font-weight:600;">View</a>
                                <a href="vendoredit.php?id=<?php echo $idm; ?>" class="text-decoration-none btn btn-primary">Pass</a>
                              </td>
                           </tr>
                        <?php $i++; }  ?>
                        
                     </tbody>
                  </table>
               <?php } else if($empids == '541' || $empids == '910'){ ?>
                  <table class="table table-striped" id='pro_idm' border=''>
                     <thead>
                        <tr style="background-color:#f5f0f4;">
                           <th>S/N</th>
                           <th>Invoice No</th>
                           <th>Invoice Date</th>
                           <th>Invoice Amount</th>
                           <th>Vendor Name</th>
                           <th>Project</th>
                           <th>Job Order</th>
                           <th>Status</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php
                           $inn = "";
                           $i=1;
                           //$result = mysqli_query($con,"SELECT * FROM fin_voucher WHERE status='2' $orgstmt1 AND is_cancel=0");
                           $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='2' $orgstmt1 ORDER BY a.updated DESC");   
                           while($fet=mysqli_fetch_object($result))
                           {
                           $idr = $fet->id;
                           $totl=$db->shownamefromidAlt("SUM(totl)","fin_voucher_details","voucher_id=$idr");
                           $refno = $fet->refno;
                           $enterby = $fet->enterby;
                           $cdt = $fet->cdt;
                           $empcode = $fet->empcode;
                           $invtype = $fet->invtype;
                           $invno = $fet->invno;
                           $userdt = $fet->userdt;
                           $vendornm = $fet->vendornm;
                           $projnm = $fet->projnm;
                           $joborder = $fet->joborder;
                           $org = $fet->org;
                           $uniqid = $fet->uniqid;
                           $status = $fet->status;
                           $descp_commer = $fet->descp_commer;
                           $modify_dt_commer = $fet->modify_dt_commer;
                           //$chkstat = $fet->chkstat;
                           
                           if($status =="0")$stmsg="<strong style='color:orange;'>Raised</strong>";
                           else if($status == "2")$stmsg="<strong style='color:limegreen;'>Passed</strong>";
                           else if($status == "9")$stmsg="<strong style='color:blue;'>Initial Approved</strong>";
                           else if($status == "1")$stmsg="<strong style='color:darkgreen;'>Approved</strong>";
                           else if($status == "4")$stmsg="<strong style='color:brown;'>Recheck Request</strong>";
                           //$vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
                           $vndr=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$vendornm");
                           $projnm=$db->shownamefromidAlt("pname","prj_project","id=$projnm");
                           $jon=$db->shownamefromidAlt("jon","prj_joborder_req","id=$joborder");        
                           ?>
                        <tr style="background-color:#f5f0f4;">
                           <td><?php echo $i; ?></td>
                           <td><?php echo $invno; ?></td>
                           <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                           <td><?php echo $totl; ?></td>
                           <td><?php echo ucwords(strtolower($vndr)); ?></td>
                           <td><?php echo ucwords(strtolower($projnm)); ?></td>
                           <td><?php echo $jon; ?></td>
                           <td><?php echo $stmsg; ?></td>
                          <td align="center">
                              <a href="vw_voucher.php?vchr_id=<?php echo $idr; ?>" class="text-decoration-none btn btn-success" style="font-weight:600;">View</a>
                              <a href="vendoredits.php?id=<?php echo $idr; ?>" class="text-decoration-none btn btn-primary" style="font-weight:600;">Approve</a>
                           </td>
                        </tr>
                        <?php
                           $i++;
                           } 
                           ?>
                     </tbody>
                  </table>
               <?php } else if($empids == '42' || $empids == '12' || $empids == '1'){ ?>
                  <table class="table table-striped" id='pro_idm' border=''>
                     <thead>
                        <tr style="background-color:#f5f0f4;">
                           <th>S/N</th>
                           <th>Invoice No</th>
                           <th>Invoice Date</th>
                           <th>Invoice Amount</th>
                           <th>Vendor Name</th>
                           <th>Project</th>
                           <th>Job Order</th>
                           <th>Status</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php
                           $inn = "";
                           $i=1;
                           //$result = mysqli_query($con,"SELECT * FROM fin_voucher WHERE status='2' $orgstmt1 AND is_cancel=0");
                           $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='9' $orgstmt1 ORDER BY a.updated DESC");   
                           while($fet=mysqli_fetch_object($result))
                           {
                           $idr = $fet->id;
                           $totl=$db->shownamefromidAlt("SUM(totl)","fin_voucher_details","voucher_id=$idr");
                           $refno = $fet->refno;
                           $enterby = $fet->enterby;
                           $cdt = $fet->cdt;
                           $empcode = $fet->empcode;
                           $invtype = $fet->invtype;
                           $invno = $fet->invno;
                           $userdt = $fet->userdt;
                           $vendornm = $fet->vendornm;
                           $projnm = $fet->projnm;
                           $joborder = $fet->joborder;
                           $org = $fet->org;
                           $uniqid = $fet->uniqid;
                           $status = $fet->status;
                           $descp_commer = $fet->descp_commer;
                           $modify_dt_commer = $fet->modify_dt_commer;
                           //$chkstat = $fet->chkstat;
                           
                           if($status =="0")$stmsg="<strong style='color:orange;'>Raised</strong>";
                           else if($status == "2")$stmsg="<strong style='color:limegreen;'>Passed</strong>";
                           else if($status == "9")$stmsg="<strong style='color:blue;'>Initial Approved</strong>";
                           else if($status == "1")$stmsg="<strong style='color:darkgreen;'>Approved</strong>";
                           else if($status == "4")$stmsg="<strong style='color:brown;'>Recheck Request</strong>";
                           //$vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
                           $vndr=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$vendornm");
                           $projnm=$db->shownamefromidAlt("pname","prj_project","id=$projnm");
                           $jon=$db->shownamefromidAlt("jon","prj_joborder_req","id=$joborder");        
                           ?>
                        <tr style="background-color:#f5f0f4;">
                           <td><?php echo $i; ?></td>
                           <td><?php echo $invno; ?></td>
                           <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                           <td><?php echo $totl; ?></td>
                           <td><?php echo ucwords(strtolower($vndr)); ?></td>
                           <td><?php echo ucwords(strtolower($projnm)); ?></td>
                           <td><?php echo $jon; ?></td>
                           <td><?php echo $stmsg; ?></td>
                          <td align="center">
                              <a href="vw_voucher.php?vchr_id=<?php echo $idr; ?>" class="text-decoration-none btn btn-success" style="font-weight:600;">View</a>
                              <a href="vendoredits.php?id=<?php echo $idr; ?>" class="text-decoration-none btn btn-primary" style="font-weight:600;">Approve</a>
                           </td>
                        </tr>
                        <?php
                           $i++;
                           } 
                           ?>
                     </tbody>
                  </table>
               <?php } else{ ?>
                  <div align="center"><strong style="color:red;">! Only for Authorised Users</strong></div>
               <?php } ?>             
            </div>
         </div>
         
      </div>
      <div class="modal fade" id="empModal" role="dialog">
         <div class="modal-dialog  modal-sm" >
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
                  <?php if($empids == '838' || $empids == '740'){ ?>
                     <table class="table table-striped" id='pro_ids' border=''>
                        <thead>
                           <tr class="bg-dark">
                              <th>Sl.</th>
                              <th>Invoice No</th>
                              <th>Invoice Date</th>
                              <th>Invoice Amount</th>
                              <th>Vendor Name</th>
                              <th>Project</th>
                              <th>Job Order</th>
                              <th>Status</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              $inn = "";
                              $i=1;
                              $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status!=0 $orgstmt2 ORDER BY a.updated DESC");
                              while($fet=mysqli_fetch_object($result))
                              {
                                $idg = $fet->id;
                                 $totl=$db->shownamefromidAlt("SUM(totl)","fin_voucher_details","voucher_id=$idg");
                                $refno = $fet->refno;
                                $enterby = $fet->enterby;
                                $cdt = $fet->cdt;
                                $empcode = $fet->empcode;
                                $invtype = $fet->invtype;
                                $invno = $fet->invno;
                                $cinvno = $fet->cinvno;
                                $userdt = $fet->userdt;
                                $vendornm = $fet->vendornm;
                                $projnm = $fet->projnm;
                                $joborder = $fet->joborder;
                                $org = $fet->org;
                                $uniqid = $fet->uniqid;
                                $status = $fet->status;
                                $descp_commer = $fet->descp_commer;
                                $modify_dt_commer = $fet->modify_dt_commer;
                                $modify_dt_financ = $fet->modify_dt_financ;
                                //$chkstat = $fet->chkstat;
                                $is_cancel = $fet->is_cancel;
                                $organisation = $fet->organisation;
                              
                                if($status==3){
                                  $invno=$cinvno;
                                  $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
                                  $stmsg="<strong style='color:red;'>Cancelled</strong>";
                                }else if($status =="0")$stmsg="<strong style='color:orange;'>Raised</strong>";
                                else if($status == "2")$stmsg="<strong style='color:limegreen;'>Passed</strong>";
                                else if($status == "9")$stmsg="<strong style='color:blue;'>Initial Approved</strong>";
                                else if($status == "1")$stmsg="<strong style='color:darkgreen;'>Approved</strong>";
                                else if($status == "4")$stmsg="<strong style='color:brown;'>Recheck Request</strong>";
                              
                                  //=====updated======================
                                  if ($modify_dt_financ!=NULL && $modify_dt_financ!='' && $modify_dt_financ!='0000-00-00') {
                                      $mydate = date('d-m-Y', strtotime($modify_dt_financ));
                                  } else {
                                      $mydate = '';
                                  }
                                  if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
                                      $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
                                  } else {
                                      $modify_dt_commer = '';
                                  }
                                  //=====updated======================
                              
                                //$vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
                                 $vndr=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$vendornm");
                                 $projnm=$db->shownamefromidAlt("pname","prj_project","id=$projnm");
                                 $jon=$db->shownamefromidAlt("jon","prj_joborder_req","id=$joborder");  
                                ?>
                                 <tr style="background-color:#f5f0f4;">
                                    <td><?=$i?></td>
                                    <td><?php echo $invno; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                                    <td><?php echo $totl; ?></td>
                                    <td><?=ucwords(strtolower($vndr))?></td>
                                    <td><?php echo $projnm; ?></td>
                                    <td><?php echo $jon; ?></td>
                                    <td><?=$stmsg?></td>
                                     <td align="center">
                                       <a href="vw_voucher.php?vchr_id=<?php echo $idg; ?>" class="text-decoration-none btn btn-success" style="font-weight: 600;">View</a>
                                    </td>
                                 </tr>
                           <?php
                              $i++;
                              } 
                              ?>
                        </tbody>
                     </table>
                  <?php }else if($empids == '541' || $empids == '910'){ ?>
                     <table class="table table-striped" id='pro_idp' border=''>
                        <thead>
                           <tr class="bg-dark">
                              <th>S/N</th>
                              <th>Invoice No</th>
                              <th>Invoice Date</th>
                              <th>Invoice Amount</th>
                              <th>Vendor Name</th>
                              <th>Project</th>
                              <th>Job Order</th>
                              <th>Status</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              $inn = "";
                              $i=1;
                              $result = mysqli_query($con,"SELECT * FROM fin_voucher WHERE (status='9' OR status='4' OR status='3') $orgstmt1 ORDER BY updated DESC");  
                              while($fet=mysqli_fetch_object($result))
                              {
                              $idp = $fet->id;
                              $totl=$db->shownamefromidAlt("SUM(totl)","fin_voucher_details","voucher_id=$idp");
                              $refno = $fet->refno;
                              $enterby = $fet->enterby;
                              $cdt = $fet->cdt;
                              $empcode = $fet->empcode;
                              $invtype = $fet->invtype;
                              $invno = $fet->invno;
                              $cinvno = $fet->cinvno;
                              $userdt = $fet->userdt;
                              $vendornm = $fet->vendornm;
                              $projnm = $fet->projnm;
                              $joborder = $fet->joborder;
                              $org = $fet->org;
                              $uniqid = $fet->uniqid;
                              $status = $fet->status;
                              $descp_commer = $fet->descp_commer;
                              $modify_dt_commer = $fet->modify_dt_commer;
                              $modify_dt_financ = $fet->modify_dt_financ;
                              //$chkstat = $fet->chkstat;
                              $is_cancel = $fet->is_cancel;
                              
                              if($status =='3'){
                                $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
                                $invno=$cinvno;
                                $stmsg="<strong style='color:red;'>Cancelled</strong>";
                              }else if($status =="0")$stmsg="<strong style='color:orange;'>Raised</strong>";
                              else if($status == "2")$stmsg="<strong style='color:limegreen;'>Passed</strong>";
                              else if($status == "9")$stmsg="<strong style='color:blue;'>Initial Approved</strong>";
                              else if($status == "1")$stmsg="<strong style='color:darkgreen;'>Approved</strong>";
                              else if($status == "4")$stmsg="<strong style='color:brown;'>Recheck Request</strong>";
                              //$vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
                              $vndr=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$vendornm");
                              $projnm=$db->shownamefromidAlt("pname","prj_project","id=$projnm");
                              $jon=$db->shownamefromidAlt("jon","prj_joborder_req","id=$joborder");
                              
                              //=====updated======================
                              if ($modify_dt_financ!=NULL && $modify_dt_financ!='' && $modify_dt_financ!='0000-00-00') {
                                  $modify_dt_financ = date('d-m-Y', strtotime($modify_dt_financ));
                              } else {
                                  $modify_dt_financ = '';
                              }
                              if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
                                  $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
                              } else {
                                  $modify_dt_commer = '';
                              }
                              //=====updated======================
                              
                              ?>
                           <tr style="background-color:#f5f0f4;">
                              <td><?php echo $i; ?></td>
                              <td><?php echo $invno; ?></td>
                              <!-- <td><?php //echo $invtype; ?></td> -->
                              <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                              <td><?php echo $totl; ?></td>
                              <td><?php echo ucwords(strtolower($vndr)); ?></td>
                              <td><?php echo ucwords(strtolower($projnm)); ?></td>
                              <td><?php echo $jon; ?></td>
                              <td><?php echo $stmsg; ?></td>

                              <td align="center">
                                 <a href="vw_voucher.php?vchr_id=<?php echo $idp; ?>" class="text-decoration-none btn btn-success" style="font-weight:600;">View</a>
                              </td>
                           </tr>
                           <?php
                              $i++;
                              } 
                              ?>
                        </tbody>
                     </table>
                  <?php } else if($empids == '42' || $empids == '12' || $empids == '1'){ ?>
                     <table class="table table-striped" id='pro_idp' border=''>
                        <thead>
                           <tr class="bg-dark">
                              <th>S/N</th>
                              <th>Invoice No</th>
                              <th>Invoice Date</th>
                              <th>Invoice Amount</th>
                              <th>Vendor Name</th>
                              <th>Project</th>
                              <th>Job Order</th>
                              <th>Status</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              $inn = "";
                              $i=1;
                              $result = mysqli_query($con,"SELECT * FROM fin_voucher WHERE (status='1' OR status='4' OR status='3') $orgstmt1 ORDER BY updated DESC");  
                              while($fet=mysqli_fetch_object($result))
                              {
                              $idp = $fet->id;
                              $totl=$db->shownamefromidAlt("SUM(totl)","fin_voucher_details","voucher_id=$idp");
                              $refno = $fet->refno;
                              $enterby = $fet->enterby;
                              $cdt = $fet->cdt;
                              $empcode = $fet->empcode;
                              $invtype = $fet->invtype;
                              $invno = $fet->invno;
                              $cinvno = $fet->cinvno;
                              $userdt = $fet->userdt;
                              $vendornm = $fet->vendornm;
                              $projnm = $fet->projnm;
                              $joborder = $fet->joborder;
                              $org = $fet->org;
                              $uniqid = $fet->uniqid;
                              $status = $fet->status;
                              $descp_commer = $fet->descp_commer;
                              $modify_dt_commer = $fet->modify_dt_commer;
                              $modify_dt_financ = $fet->modify_dt_financ;
                              //$chkstat = $fet->chkstat;
                              $is_cancel = $fet->is_cancel;
                              
                              if($status =='3'){
                                $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
                                $invno=$cinvno;
                                $stmsg="<strong style='color:red;'>Cancelled</strong>";
                              }else if($status =="0")$stmsg="<strong style='color:orange;'>Raised</strong>";
                              else if($status == "2")$stmsg="<strong style='color:limegreen;'>Passed</strong>";
                              else if($status == "9")$stmsg="<strong style='color:blue;'>Initial Approved</strong>";
                              else if($status == "1")$stmsg="<strong style='color:darkgreen;'>Approved</strong>";
                              else if($status == "4")$stmsg="<strong style='color:brown;'>Recheck Request</strong>";
                              //$vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
                              $vndr=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$vendornm");
                              $projnm=$db->shownamefromidAlt("pname","prj_project","id=$projnm");
                              $jon=$db->shownamefromidAlt("jon","prj_joborder_req","id=$joborder");
                              
                              //=====updated======================
                              if ($modify_dt_financ!=NULL && $modify_dt_financ!='' && $modify_dt_financ!='0000-00-00') {
                                  $modify_dt_financ = date('d-m-Y', strtotime($modify_dt_financ));
                              } else {
                                  $modify_dt_financ = '';
                              }
                              if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
                                  $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
                              } else {
                                  $modify_dt_commer = '';
                              }
                              //=====updated======================
                              
                              ?>
                           <tr style="background-color:#f5f0f4;">
                              <td><?php echo $i; ?></td>
                              <td><?php echo $invno; ?></td>
                              <!-- <td><?php //echo $invtype; ?></td> -->
                              <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                              <td><?php echo $totl; ?></td>
                              <td><?php echo ucwords(strtolower($vndr)); ?></td>
                              <td><?php echo ucwords(strtolower($projnm)); ?></td>
                              <td><?php echo $jon; ?></td>
                              <td><?php echo $stmsg; ?></td>

                              <td align="center">
                                 <a href="vw_voucher.php?vchr_id=<?php echo $idp; ?>" class="text-decoration-none btn btn-success" style="font-weight:600;">View</a>
                              </td>
                           </tr>
                           <?php
                              $i++;
                              } 
                              ?>
                        </tbody>
                     </table>
                  <?php }
                  
                  
                  
                  else{ ?>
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
       url: 'fin_assign.php',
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