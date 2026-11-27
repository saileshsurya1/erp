<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
   require_once('function.php');
   $empids = $_SESSION['ERP_SESS_ID'];?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Transport Invoice Processing : Suryam Group</title>
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <link href="../css/timeline.css" rel="stylesheet">
      <link href="../css/startmin.css" rel="stylesheet">
      <link href="../css/morris.css" rel="stylesheet">
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <script src="../js/jquery.min.js"></script>
      <script src="../js/bootstrap.min.js"></script> 
      <link rel="shortcut icon" href="images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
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
         
         function getDtls()
         {
            var vl = document.getElementById('org').value;
            $('#lddtl').load('getdtl_transport1.php?vl='+vl).fadeIn('fast');
         }
      </script>
      <script>
         $(document).ready(function() {
             $("#to_dt").blur(function() {
               var to_dte = $(this).val();
               var from_dte = $("#frm_dt").val();
               var org_id = $("#org").val();
               if(to_dte != "") {
                 $.ajax({
                   url:"getdtl_transport1.php",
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
                   url:"getdtl_transport1.php",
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
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3">Transport Invoice Processing Report</h4>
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
                        <a href="transport_invoice_processing_report.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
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
                                    <li class="active fw-bolder"><a href="#pndng" data-toggle="tab">Pending  &nbsp; <?php /*if($empids == '74' || $empids == '72' || $empids == '287'){ echo '<b><font color="red" size="2">'.$firstcounta.'</font></b>'; }else{  echo '<b><font color="red" size="2">'.$secondcounta.'</font></b>'; }*/ ?></a></li>
                                    <li class="fw-bolder"><a href="#cmpltd" data-toggle="tab">Completed &nbsp; <?php /*if($empids == '74' || $empids == '72' || $empids == '287'){ echo '<b><font color="green" size="2">'.$firstcountp.'</font></b>'; }else{ echo '<b><font color="green" size="2">'.$secondcountp.'</font></b>'; }*/ ?></a></li>
                                 </ul>
                              </div>
                              <div class="pull-right"></div>
                           </div>
                           <div class="panel-body">
                              <div class="tab-content">
                                 <div class="tab-pane fade in active" id="pndng">   
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
                                       <?php 
                                          if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611')
                                          {
                                              ?>
                                       <table class="table table-striped w-100" id='pro_idq' border=''>
                                          <thead>
                                             <tr style="background-color:#E5E7E9;">
                                                <th style="width:5px;">Sl.</th>
                                                <th style="width:10px;">Transporter</th>
                                                <th style="width:10px;">Invoice No</th>
                                                <th style="width:10px;">Invoice Date</th>
                                                <th style="width:10px;">Organisation</th>
                                                <th style="width:10px;">Initial</th>
                                                <th style="width:10px;">Commercial</th>
                                                <th style="width:10px;">Finance</th>
                                                <th style="width:10px;">Status</th>
                                                <th style="width:10px;">Action</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php
                                                $inn = "";
                                                $i=1;
                                                
                                                //$result = mysqli_query($con,"SELECT * FROM transport_entry WHERE status='1' $orgstmt1 AND is_cancel=0");
                                                $result = mysqli_query($con,"SELECT a.*, b.organisation FROM transport_entry a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='1'  AND a.is_cancel=0 ORDER BY a.id DESC"); 
                                                while($fet=mysqli_fetch_object($result))
                                                {
                                                  
                                                /*  `id`, `refno`, `cdat`, `enterby`, `empcode`, `invtype`, `invno`, `userdate`, `transporter`, `project`, `subproj`, `is_rcm_applicable`, `billstate`, `org`, `uniqids`, `updt`, `edt`, `eby`, `status`  */ 
                                                  
                                                  
                                                $idm = $fet->id;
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
                                                <td><?=ucwords(strtolower($organisation))?></td>
                                                <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                                                <td></td>
                                                <td></td>
                                                <td><?php if($status==1){ ?><strong style="color:orange;">Pending</strong><?php } ?></td>
                                                <td align="center">
                                                   <a href="transport_edit.php?id=<?php echo $idm; ?>" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Assign</b></a>
                                                   <?php
                                                      if(!file_exists($doc_path))
                                                      {
                                                        ?>
                                                   <label style="text-decoration:none;margin-top:4px;"><b>Attachment Not Found</b></label>
                                                   <?php
                                                      }
                                                      else
                                                      {
                                                        ?>
                                                   <a href="<?php echo $doc_path; ?>" class="btn btn-info btn-xs" download style="text-decoration:none;margin-top:4px;"><b>Download Attachment</b></a>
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
                                       <?php
                                          }
                                          else if($empids == '18' || $empids == '13')
                                          {
                                              ?>
                                       <table class="table table-striped w-100" id='pro_idm' border=''>
                                          <thead>
                                             <tr style="background-color:#E5E7E9;">
                                                <th style="width:5px;">Sl.</th>
                                                <th style="width:10px;">Transporter Name</th>
                                                <th style="width:10px;">Challan No</th>
                                                <th style="width:10px;">Invoice Type</th>
                                                <th style="width:10px;">Invoice Date</th>
                                                <th style="width:10px;">Initial</th>
                                                <th style="width:10px;">Commercial</th>
                                                <th style="width:10px;">Finance</th>
                                                <th style="width:10px;">Status</th>
                                                <th style="width:10px;">Action</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php
                                                $inn = "";
                                                $i=1; 
                                                $result = mysqli_query($con,"SELECT * FROM transport_entry WHERE status='2'  AND is_cancel=0");  
                                                while($fet=mysqli_fetch_object($result))
                                                {
                                                $idr = $fet->id;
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
                                                   <a href="<?php echo $doc_path; ?>" class="btn btn-info btn-xs" download style="text-decoration:none;margin-top:4px;"><b>Download Attachment</b></a>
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
                                       <?php
                                          } ?>                           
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
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                       <div class="table-responsive">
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
                                          <?php 
                                             if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611')
                                             {
                                               ?>
                                          <table class="table table-striped w-100" id='pro_ids' border=''>
                                             <thead>
                                                <tr style="background-color:#E5E7E9;">
                                                   <th style="width:5px;">Sl.</th>
                                                   <th style="width:10px;">Transporter</th>
                                                   <th style="width:10px;">Invoice No</th>
                                                   <th style="width:10px;">Invoice Date</th>
                                                   <th style="width:10px;">Organisation</th>
                                                   <th style="width:10px;">Initial</th>
                                                   <th style="width:10px;">Commercial</th>
                                                   <th style="width:10px;">Finance</th>
                                                   <th style="width:10px;">Status</th>
                                                   <th style="width:10px;">Action</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $inn = "";
                                                   $i=1;
                                                   $result = mysqli_query($con,"SELECT a.*, b.organisation FROM transport_entry a LEFT JOIN prj_organisation b ON a.org=b.id WHERE (a.status='2' OR a.status='3' OR a.is_cancel=1) ORDER BY a.id DESC");
                                                   while($fet=mysqli_fetch_object($result)){
                                                   $idg = $fet->id;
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
                                                      <a href="view_transport.php?id=<?php echo $idg; ?>&stat=2" class="btn btn-<?=$btncls2?> btn-xs" style="text-decoration:none;"><b>Details</b></a>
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
                                             else if($empids == '18' || $empids == '13')
                                             {
                                               ?>
                                          <table class="table table-striped w-100" id='pro_idp' border=''>
                                             <thead>
                                                <tr style="background-color:#E5E7E9;">
                                                   <th style="width:5px;">Sl.</th>
                                                   <th style="width:10px;">Transporter Name</th>
                                                   <th style="width:10px;">Challan No</th>
                                                   <th style="width:10px;">Invoice Type</th>
                                                   <th style="width:10px;">Invoice Date</th>
                                                   <th style="width:10px;">Initial</th>
                                                   <th style="width:10px;">Commercial</th>
                                                   <th style="width:10px;">Finance</th>
                                                   <th style="width:10px;">Status</th>
                                                   <th style="width:10px;">Action</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $inn = "";
                                                   $i=1;
                                                   $result = mysqli_query($con,"SELECT * FROM transport_entry WHERE status='3'  OR is_cancel=1");  
                                                   while($fet=mysqli_fetch_object($result))
                                                   {
                                                     $idp = $fet->id;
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
                                                   <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                                                   <td><?php echo $modify_dt_commer; ?></td>
                                                   <td><?php echo $descp_fin_dt; ?></td>
                                                   <td>
                                                      <?php if($is_cancel==1){ ?><strong style="color:red;">Cancelled</strong><?php }
                                                         else if($status==3){ ?><strong style="color:green;">Approved</strong>
                                                      <?php }  ?>
                                                   </td>
                                                   <td align="center">
                                                      <a href="view_transport.php?id=<?php echo $idp; ?>&stat=3" class="btn btn-<?=$btncls2?> btn-xs" style="text-decoration:none;"><b>Details</b></a>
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
                                             else
                                             {
                                               ?>
                                          <?php
                                             }
                                             ?> 
                                          </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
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