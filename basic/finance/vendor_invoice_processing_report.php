<?php 
   require_once('../auth.php');
   require_once('../config.php'); 
   require_once('function.php'); 
   
   $empids = $_SESSION['ERP_SESS_ID'];
   
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Vendor Invoice Processing : Suryam Group</title>
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <link href="../css/timeline.css" rel="stylesheet">
      <link href="../css/startmin.css" rel="stylesheet">
      <link href="../css/morris.css" rel="stylesheet">
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <script src="../js/jquery.min.js"></script>
      <script src="../js/bootstrap.min.js"></script> 
      <link rel="shortcut icon" href="images/favicon.png" />
      <script src="../js/clock.js" type="text/javascript"></script>
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
  
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <!-- // -->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script>
         $(function()
         {
           $('#datepicker1, #datepicker2').datetimepicker({
             format:'YYYY-MM-DD',
           });
         });
      </script>
      <script>
         $(document).ready(function() {
            $('#pro_id').DataTable({
             pagingType: "full_numbers",
             stateSave: true
            });
         });
         
         function getDtls(vl)
         {
            $('#lddtl').load('getdtl_vndr1.php?vl='+vl).fadeIn('fast');
         }
         
      </script>
      <script>
         $(document).ready(function() {
             $("#to_dt").blur(function() {
               var to_dte = $(this).val();
               var from_dte = $("#frm_dt").val();
               var org_id = $("#srch_org_id").val();
               if(to_dte != "") {
                 $.ajax({
                   url:"getdtl_vndr1.php",
                   data:{to_dt:to_dte,from_dt:from_dte,orgid:org_id},
                   type:'POST',
                   success:function(response) {
                     var res = $.trim(response);
                     $("#lddtl").html(res);
                   }
                 });
               }
             });
           });
      </script>
      <script>
         $(document).ready(function() {
             $("#srch_org_id").change(function() {
               var org_id = $(this).val();
                 $.ajax({                                                           
                   url:"getdtl_vndr1.php",
                   data:{orgid:org_id},
                   type:'POST',
                   success:function(response) {
                     var res = $.trim(response);
                     $("#lddtl").html(res);
                   }
                 });
             });
         });
      </script>
      <script>
         $(document).ready(function() {
         $('#pro_idq').DataTable({
               dom: 'lBfrtip',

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
         
         $('#pro_idm').DataTable({
             pagingType: "full_numbers",
             stateSave: true
         });   
         });  
      </script>
      <script>
         $(document).ready(function() {
         $('#pro_ids').DataTable({
             pagingType: "full_numbers",
             stateSave: true
         }); 
         $('#pro_idp').DataTable({
             pagingType: "full_numbers",
             stateSave: true
         });
         });
      </script>
      <style type="text/css">
         .dataTables_scrollHeadInner {
             width: 100% !important;
             
         }
         .dataTables_scrollBody {
            position: relative;
             /* overflow: auto; */
           /*  width: 100%;
             max-height: 300px;
             height: 300px;*/
             overflow-y: overlay !important;
        }
      </style>
   </head>
   <body>
      <script>
         $(function () {
            $("select#org").val('1000').trigger('change');
         });
      </script>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation"> 
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3">Vendor Invoice Processing Report</h4>
                     <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-xs-12 col-sm-12">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="pid"><b>Organisation</b></label>
                              <select name="srch_org_id" id="srch_org_id" class="form-control ">
                                 <option value="">--Select Organisation--</option>
                                 <?php
                                    $pq = "SELECT id,organisation FROM prj_organisation"; 
                                    $pfq=mysqli_query($con,$pq); 
                                    
                                    while ($pgq = mysqli_fetch_object($pfq))
                                            { 
                                        $selected = ( $pgq->id==$_GET['srch_org_id'] ? ' selected' : '' );
                                        echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->organisation.'</option>';
                                        // echo '<option value="'. $pgq->id . '">' . $pgq->organisation .'</option>';
                                            }
                                    ?>
                              </select>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="pid"><b>From Date</b></label>
                              <div class='input-group date' id='datepicker1'>
                                 <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="" name="frm_dt" id="frm_dt">
                                 <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="pid"><b>To Date</b></label>
                              <div class='input-group date' id='datepicker2'>
                                 <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="" name="to_dt" id="to_dt">
                                 <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                           <a href="vendor_invoice_processing_report.php" type="button" class="btn btn-info mt-2"><span class = "glyphicon glyphicon-refresh"><span></a>
                        </div>
                     
                  </div>
               </div>

               <div class="row"> 
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div id="lddtl">
                        <div class="panel tabbed-panel panel-default">
                           <div class="panel-heading clearfix">
                              <div class="panel-title pull-left p-0">
                                 <ul class="nav nav-tabs">
                                    <li class="active"><a href="#pndng" data-toggle="tab">Pending</a></li>
                                    <li><a href="#cmpltd" data-toggle="tab">Completed</a></li>
                                 </ul>
                              </div>
                              <div class="pull-right"></div>
                           </div>
                           <div class="panel-body">
                               <div class="tab-content">
                                 <div class="tab-pane fade in active" id="pndng"> 
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                       
                                          <?php 
                                             if($empids == '74' || $empids == '72' || $empids == '536'|| $empids == '611'){ ?>
                                   
                                          <table class="table table-striped w-100" id='pro_idq' border=''>
                                             <thead>
                                                <tr style="background-color:#E5E7E9;">
                                                   <th style="width:5px;">Sl.</th>
                                                   <th style="width:10px;">Vendor</th>
                                                   <th style="width:10px;">Invoice No</th>
                                                   <th style="width:10px;">Invoice Date</th>
                                                   <th style="width:10px;">Organisation</th>
                                                   <th style="width:10px;">Initial</th>
                                                   <th style="width:10px;">Commercial</th>
                                                   <th style="width:10px;">Finance</th>
                                                   <th style="width:5px;">Status</th>
                                                   <th style="width:5px;">Action</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $inn = "";
                                                   $i=1;
                                                   //$result = mysqli_query($con,"SELECT * FROM fin_voucher WHERE status='1' $orgstmt1 AND is_cancel=0");
                                                   $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='1' AND is_cancel=0 ORDER BY a.id DESC"); 
                                                   while($fet=mysqli_fetch_object($result)){
                                                      
                                                       $idm = $fet->id;
                                                       $refno = $fet->refno;
                                                       $enterby = $fet->enterby;
                                                       $cdt = $fet->cdt;
                                                       $empcode = $fet->empcode;
                                                       $invtype = $fet->invtype;
                                                       $invno = $fet->invno;
                                                       $cinvno = $fet->cinvno;
                                                       $is_cancel = $fet->is_cancel;
                                                       if($is_cancel==1)$invno=$cinvno;
                                                       $userdt = $fet->userdt;
                                                       $vendornm = $fet->vendornm;
                                                       $projnm = $fet->projnm;
                                                       $joborder = $fet->joborder;
                                                       $organisation = $fet->organisation;
                                                       $org = $fet->org;
                                                       $uniqid = $fet->uniqid;
                                                       $status = $fet->status;
                                                       $chkstat = $fet->chkstat;
                                                   
                                                       if($chkstat =="1")$stmsg="<strong style='color:orange;'>Pending</strong>";
                                                       else if($chkstat == "2")$stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                                                       else if($chkstat == "3")$stmsg="<strong style='color:green;'>Approved</strong>";
                                                       else if($chkstat == "4")$stmsg="<strong style='color:red;'>Recheck Request</strong>";
                                                   
                                                       $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
                                                   
                                                       ?>
                                                <tr style="background-color:#f5f0f4;">
                                                   <td><?php echo $i; ?></td>
                                                   <td><?=ucwords(strtolower($vndr))?></td>
                                                   <td><?php echo $invno; ?></td>
                                                   <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                                                   <td><?=ucwords(strtolower($organisation))?></td>
                                                   <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                                                   <td></td>
                                                   <td></td>
                                                   <td><?php echo $stmsg; ?></td>
                                                   <td align="center">
                                                      <a href="vendoredit.php?id=<?php echo $idm; ?>" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Assign</b></a>
                                                   </td>
                                                </tr>
                                                <?php
                                                   $i++;
                                                   } 
                                                   ?>
                                             </tbody>
                                          </table>
                                 
                                          <?php
                                             }else if($empids == '18' || $empids == '13'){ ?>
                                    
                                          <table class="table table-striped w-100" id='pro_idm' border=''>
                                             <thead>
                                                <tr style="background-color:#E5E7E9;">
                                                   <th style="width:5px;">Sl.</th>
                                                   <th style="width:10px;">Vendor</th>
                                                   <th style="width:10px;">Invoice No</th>
                                                   <th style="width:10px;">Invoice Date</th>
                                                   <th style="width:10px;">Organisation</th>
                                                   <th style="width:10px;">Initial</th>
                                                   <th style="width:10px;">Commercial</th>
                                                   <th style="width:10px;">Finance</th>
                                                   <th style="width:5px;">Status</th>
                                                   <th style="width:5px;">Action</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $inn = "";
                                                   $i=1;
                                                   //$result = mysqli_query($con,"SELECT * FROM fin_voucher WHERE status='2' $orgstmt1 AND is_cancel=0");
                                                   $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='2' AND is_cancel=0 ORDER BY a.id DESC");   
                                                   while($fet=mysqli_fetch_object($result))
                                                   {
                                                   $idr = $fet->id;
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
                                                   $chkstat = $fet->chkstat;
                                                   
                                                   if($chkstat =="1")$stmsg="<strong style='color:orange;'>Pending</strong>";
                                                   else if($chkstat == "2")$stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                                                   else if($chkstat == "3")$stmsg="<strong style='color:green;'>Approved</strong>";
                                                   else if($chkstat == "4")$stmsg="<strong style='color:red;'>Recheck Request</strong>";
                                                   $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);             
                                                   ?>
                                                <tr style="background-color:#f5f0f4;">
                                                   <td><?php echo $i; ?></td>
                                                   <td><?=ucwords(strtolower($vndr))?></td>
                                                   <td><?php echo $invno; ?></td>
                                                   <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                                                   <td><?=ucwords(strtolower($organisation))?></td>
                                                   <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                                                   <td><?php echo date('d-m-Y', strtotime($modify_dt_commer)); ?></td>
                                                   <td></td>
                                                   <td><?php echo $stmsg; ?></td>
                                                   <td align="center">
                                                      <a href="vendoredits.php?id=<?php echo $idr; ?>" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Assign</b></a>
                                                   </td>
                                                </tr>
                                                <?php
                                                   $i++;
                                                   } 
                                                   ?>
                                             </tbody>
                                          </table>
                                          <?php } ?>   
                                                           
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
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                       <div class="table-responsive">
                                          <?php 
                                             if($empids == '74' || $empids == '72' || $empids == '536'|| $empids == '611'){
                                                 ?>
                                          <table class="table table-striped w-100" id='pro_ids' border=''>
                                             <thead>
                                                <tr style="background-color:#E5E7E9;">
                                                   <th style="width:5px;">Sl.</th>
                                                   <th style="width:10px;">Vendor</th>
                                                   <th style="width:10px;">Invoice No</th>
                                                   <th style="width:10px;">Invoice Date</th>
                                                   <th style="width:10px;">Organisation</th>
                                                   <th style="width:10px;">Initial</th>
                                                   <th style="width:10px;">Commercial</th>
                                                   <th style="width:10px;">Finance</th>
                                                   <th style="width:5px;">Status</th>
                                                   <th style="width:5px;">Action</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $inn = "";
                                                   $i=1;
                                                   $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE (a.status='2' OR a.status='3' OR a.is_cancel=1) ORDER BY a.id DESC");
                                                   while($fet=mysqli_fetch_object($result))
                                                   {
                                                       $idg = $fet->id;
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
                                                       $chkstat = $fet->chkstat;
                                                       $is_cancel = $fet->is_cancel;
                                                       $organisation = $fet->organisation;
                                                   
                                                       if($is_cancel ==1){
                                                           $invno=$cinvno;
                                                           $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
                                                           $stmsg="<strong style='color:red;'>Cancelled</strong>";
                                                       }else if($chkstat =="1")$stmsg="<strong style='color:orange;'>Pending</strong>";
                                                       else if($chkstat == "2")$stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                                                       else if($chkstat == "3")$stmsg="<strong style='color:green;'>Approved</strong>";
                                                       else if($chkstat == "4")$stmsg="<strong style='color:red;'>Recheck Request</strong>";
                                                   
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
                                                   
                                                       $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm); 
                                                       ?>
                                                <tr style="background-color:#f5f0f4;">
                                                   <td><?=$i?></td>
                                                   <td><?=ucwords(strtolower($vndr))?></td>
                                                   <td><?=$invno?></td>
                                                   <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                                                   <td><?=ucwords(strtolower($organisation))?></td>
                                                   <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                                                   <td><?=$modify_dt_commer?></td>
                                                   <td><?=$mydate?></td>
                                                   <td><?=$stmsg?></td>
                                                   <td align="center">
                                                      <a href="vw_vendor.php?id=<?php echo $idg; ?>&stat=2" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Details</b></a>
                                                   </td>
                                                </tr>
                                                <?php
                                                   $i++;
                                                   } 
                                                   ?>
                                             </tbody>
                                          </table>
                                   
                                          <?php
                                             }
                                             else if($empids == '18' || $empids == '13'){
                                                 ?>
                                          <table class="table table-striped w-100" id='pro_idp' border=''>
                                             <thead>
                                                <tr style="background-color:#E5E7E9;">
                                                   <th style="width:5px;">Sl.</th>
                                                   <th style="width:10px;">Vendor</th>
                                                   <th style="width:10px;">Invoice No</th>
                                                   <th style="width:10px;">Invoice Type</th>
                                                   <th style="width:10px;">Invoice Date</th>
                                                   <th style="width:10px;">Initial</th>
                                                   <th style="width:10px;">Commercial</th>
                                                   <th style="width:10px;">Finance</th>
                                                   <th style="width:5px;">Status</th>
                                                   <th style="width:5px;">Action</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $inn = "";
                                                   $i=1;
                                                   $result = mysqli_query($con,"SELECT * FROM fin_voucher WHERE (status='3' OR is_cancel=1) ORDER BY id DESC");  
                                                   while($fet=mysqli_fetch_object($result))
                                                   {
                                                   $idp = $fet->id;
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
                                                   $chkstat = $fet->chkstat;
                                                   $is_cancel = $fet->is_cancel;
                                                   
                                                   if($is_cancel ==1){
                                                       $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
                                                       $invno=$cinvno;
                                                       $stmsg="<strong style='color:red;'>Cancelled</strong>";
                                                   }else if($chkstat =="1")$stmsg="<strong style='color:orange;'>Pending</strong>";
                                                   else if($chkstat == "2")$stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                                                   else if($chkstat == "3")$stmsg="<strong style='color:green;'>Approved</strong>";
                                                   else if($chkstat == "4")$stmsg="<strong style='color:red;'>Recheck Request</strong>";
                                                   $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
                                                   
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
                                                   <td><?php echo $vndr; ?></td>
                                                   <td><?php echo $invno; ?></td>
                                                   <td><?php echo $invtype; ?></td>
                                                   <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                                                   <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                                                   <td><?php echo $modify_dt_commer; ?></td>
                                                   <td><?php echo $modify_dt_financ; ?></td>
                                                   <td><?php echo $stmsg; ?></td>
                                                   <td align="center">
                                                      <a href="vw_vendor.php?id=<?php echo $idp; ?>&stat=3" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Details</b></a>
                                                   </td>
                                                </tr>
                                                <?php
                                                   $i++;
                                                   } 
                                                   ?>
                                             </tbody>
                                          </table>
                                   
                                          <?php }else{
                                             ?>
                                          <div align="center"><strong style="color:red;">! Only for Authorised Users</strong></div>
                                          <?php
                                             } ?> 
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div><!-- /end panel tabbed-panel panel-default -->
                     </div><!-- /lddtl -->
                  </div><!-- /ol-lg-12 -->
               </div>
         
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>