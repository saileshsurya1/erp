<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
   $empids = $_SESSION['ERP_SESS_ID'];?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Supplier Invoice Processing : Suryam Group</title>
      
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <link href="../css/startmin.css" rel="stylesheet">

      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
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
         function getDtls(vl)
         {
          $('#lddtl').load('getdtl1.php?vl='+vl).fadeIn('fast');
         }
         
      </script>
   </head>
   <body>

      <script>
         $(function () {
          $("select#org").val('1000').trigger('change');
         });
      </script>
      <script>
         $(document).ready(function() {
             $("#to_dt").blur(function() {
               var to_dte = $(this).val();
               var from_dte = $("#frm_dt").val();
               var org_id = $("#srch_org_id").val();
               if(to_dte != "") {
                 $.ajax({
                   url:"getdtl1.php",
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
                   url:"getdtl1.php",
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
           $('#pro_id').DataTable({
             dom: 'lBfrtip',
                 scrollY: 300,
                 scrollX: true,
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
   
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="page-header alert-success p-3">Supplier Invoice Processing Report</h4>
                     <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
                  </div>
                  
                  <div class="col-lg-12 col-md-12 col-xs-12 col-sm-12">
                      <div class="form-row">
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
                              <a href="supplier_invoice_processing_report.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                           </div>
                           <!-- <div class="col-xs-12 col-sm-6 col-lg-1">
                              <input type="submit" id="srcbtn" value="Search" class="btn btn-success" style="margin-top: 20px;">
                              </div>
                              <div class="col-xs-12 col-sm-6 col-lg-1">
                                <a href="lc_due_report.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                              </div> -->
                        </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                     <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix">
                           <div class="panel-title pull-left">
                              <ul class="nav nav-tabs">
                                 <li class="active"><a href="#pndng"  data-toggle="tab">Pending</a></li>
                                 <li><a href="#cmpltd"  data-toggle="tab">Completed</a></li>
                              </ul>
                           </div>
                           <div class="pull-right"></div>
                        </div>
                        <div class="panel-body">
                           <div id="lddtl" class="table-responsive">
                              <div class="tab-content">

                                 <div class="tab-pane fade in active" id="pndng">
                                    <div class="row">
                                       <div class="col-lg-12 col-md-12 col-sm-12">
                                          <?php if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611') { ?>

                                          <table class="table table-bordered w-100" id='pro_id' border=''>
                                             <thead>
                                                <tr class="bg-dark">
                                                   <th>Sl. No.</th>
                                                   <th>Supplier Name</th>
                                                   <th>Invoice No</th>
                                                   <th>Invoice Date</th>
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
                                                   $result = mysqli_query($con,"SELECT x.*,y.inventory_name,z.supplier_name,a.invc_dte,a.dispatch_date, b.org_id as orgnstn, b.bill_addrss_id as billaddr, c.organisation FROM prj_mrn x,prj_inventory y,prj_supplier z,prj_dispatch a, prj_po_order b, prj_organisation c WHERE x.suplr_name_id = z.id AND x.godwn_id = y.id AND x.inv_no = a.inv_no AND a.ref_unq_id= b.unique_id  AND b.org_id=c.id AND x.is_supplier_assign='0' AND x.is_cancel=0 AND x.mrn_status='3' AND x.status = '1' GROUP BY x.id ORDER BY x.id DESC");
                                                   
                                                   while($fet=mysqli_fetch_object($result)) {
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
                                                      <a href="supenvedt.php?mrnid=<?php echo $idm; ?>" class="text-decoration-none">
                                                      <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa fa-check-square-o" ></i> Assign</button>
                                                      </a>
                                                   </td>
                                                </tr>
                                                <?php $i++; } ?>
                                             </tbody>
                                          </table>
                                          <?php } else if($empids == '18') { ?> 
                                          <table class="table table-striped w-100" id='pro_id'border=''>
                                             <thead>
                                                <tr class="bg-dark">
                                                <th>Sl. No.</th>
                                                <th>Supplier</th>
                                                <th>Invoice No</th>
                                                <th>Invoice Date</th>
                                                <th>Invoice AMOUNT</th>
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
                                                $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id WHERE a.status='2' ORDER BY a.id DESC"); 
                                                while($fet=mysqli_fetch_object($result)){  
                                                   $totalamt= "SELECT SUM(a.totl) as `total_amount` FROM fin_inv_proc_meterial a 
                                                      WHERE a.inv_supplier_id=$fet->id
                                                      ORDER BY a.id DESC";
                                                      $totalamtqry=mysqli_query($con,$totalamt); 
                                                      $totalamtsql=mysqli_fetch_object($totalamtqry);
                                                      $ttlamount = $totalamtsql->total_amount;

                                                  $ide = $fet->id;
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
                                                <td><?php echo $ttlamount; ?></td>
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
                                          <?php } else{
                                             ?>
                                          <div align="center"><strong style="color:red;">! Only for Authorised Users</strong></div>
                                          <?php
                                             } ?>        
                                       </div>
                                    </div>
                                 </div>
                                 <script>
                                    $(document).ready(function() {
                                       $('#pro_ids').DataTable({
                                          dom: 'lBfrtip',
                                             scrollY: 300,
                                             scrollX: true,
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
                                 
                                 <div class="tab-pane fade" id="cmpltd">
                                    <div class="row">
                                       <div class="col-lg-12 col-md-12 col-sm-12">
                                          <?php if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611') { ?>
                                          <table class="table table-bordered w-100" id='pro_ids' border=''>
                                             <thead>
                                                <tr class="bg-dark">
                                                   <th>Sl. No.</th>
                                                   <th>Supplier Name</th>
                                                   <th>Invoice No</th>
                                                   <th>Invoice Date</th>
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
                                                   $result = mysqli_query($con,"SELECT a.*, b.organisation, c.supplier_name FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id LEFT JOIN prj_supplier c ON a.suplr_id=c.id WHERE (a.status='2' OR a.status='3')  ORDER BY a.id DESC");  
                                                   while($fet=mysqli_fetch_object($result)) {
                                                     $idq = $fet->id;
                                                     $suplr_id = $fet->suplr_id;
                                                     $challan_no = $fet->challan_no;
                                                     $challan_dt = $fet->challan_dt;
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
                                          <?php } else if($empids == '18') { ?> 
                                          <table class="table table-striped w-100" id='pro_ids'border=''>
                                             <thead>
                                                <tr class="bg-dark">
                                                   <th>Sl. No.</th>
                                                   <th>Supplier</th>
                                                   <th>Invoice No</th>
                                                   <th>Invoice Date</th>
                                                   <th>Invoice AMOUNT</th>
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
                                                   $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id WHERE a.status='3' ORDER BY a.descp_finance_dt DESC");
                                                   while($fet=mysqli_fetch_object($result)) {
                                                      $totalamt= "SELECT SUM(a.totl) as `total_amount` FROM fin_inv_proc_meterial a 
                                                      WHERE a.inv_supplier_id=$fet->id
                                                      ORDER BY a.id DESC";
                                                      $totalamtqry=mysqli_query($con,$totalamt); 
                                                      $totalamtsql=mysqli_fetch_object($totalamtqry);
                                                      $ttlamount = $totalamtsql->total_amount;
                                                   $idt = $fet->id;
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
                                                   <td><?php echo $ttlamount; ?></td>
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
                                          <?php } else{
                                             ?>
                                          <div align="center"><strong style="color:red;">! Only for Authorised Users</strong></div>
                                          <?php
                                             } ?>        
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- /panel-default-->
                  </div>
                  <!-- /col-lg-12 -->                         
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>