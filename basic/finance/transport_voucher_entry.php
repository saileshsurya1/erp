<?php 
   require_once('../auth.php');
   require_once('../config.php'); 
   require_once('function.php');
   $empid = $_SESSION['ERP_SESS_ID'];
   
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Voucher Entry(Transport) : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">

   
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
            startclock();
            });
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <h4 class="page-header alert-success p-3">Voucher Entry (Transport)</h4>
                  </div>
               </div>
               <div class="row">
                  <!-- Body Starts Here -->    
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>     
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <?php if($empid!=541){ ?>
                           <span><button onClick='javascript:location.href="transport_voucher_entrys.php"' class="btn btn-success fw-bolder">Entry</button> 
                           </span>
                           <?php } ?>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body p-2">
                           <div class="table-responsive">
                              <table id='proid' class="table table-bordered table-hover" width="100%">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th class="text-center">Sl.no</th>
                                       <!-- <th style="text-align:center;">Entered By</th> -->
                                       <th class="text-center">Invoice No.</th>
                                       <th class="text-center">Invoice Date</th>
                                       <th class="text-center">Transporter</th>
                                       <!-- <th style="text-align:center;">Project Name</th> -->
                                       <th class="text-center">Sub Project</th>
                                       <th class="text-center">Created</th>
                                       <!-- <th style="text-align:center;">Is RCM Applicable</th>
                                          <th style="text-align:center;">Billing State</th> -->
                                       <th class="text-center">Status</th>
                                       <th class="text-center">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php 
                                       $projnm="";  
                                       $result = mysqli_query($con,"select * from transport_entry order by cdat desc"); 
                                             
                                             $total_results = mysqli_num_rows($result);
                                             if($total_results == 0) // Set For Record Not Found 
                                             {
                                                $Error_message="NO RECORDS FOUND.";
                                             }
                                           
                                          $cnt = 0;
                                           while($fetchp=mysqli_fetch_object($result))
                                              {
                                                //`id`, `refno`, `cdat`, `enterby`, `empcode`, `invtype`, `invno`, `userdate`, `transporter`, `project`, `subproj`, `is_rcm_applicable`, `billstate`, `org`, `uniqids`, `descp_fin`, `descp_fin_dt`, `descp_fin_emp`, `descp_commr`, `descp_commr_dt`, `descp_commr_emp`, `updt`, `edt`, `eby`, `status`
                                                $cnt++;
                                                $refno = $fetchp->refno;
                                                $enterby = $fetchp->enterby;
                                                $cdat = $fetchp->cdat;
                                                $empcode = $fetchp->empcode;
                                                $invtype = $fetchp->invtype;
                                                $userdate = $fetchp->userdate;
                                                $invno = $fetchp->invno;
                                                $transporter = $fetchp->transporter;
                                                $project = $fetchp->project;
                                                $subproj = $fetchp->subproj;
                                                $is_rcm_applicable = $fetchp->is_rcm_applicable;
                                                $billstate = $fetchp->billstate;
                                                $unqd = $fetchp->uniqids;
                                                $status = $fetchp->status;
                                                $is_cancel = $fetchp->is_cancel;
                                                $created=date("d-m-Y", strtotime($cdat));
                                       
                                                if($is_cancel==1){
                                                   $stsname='<strong style="color:red;">Cancelled</strong>';
                                                   $invno=$fetchp->cinvno;
                                                }else if($status==1)$stsname='<strong style="color:orange;">Pending</strong>';
                                                else if($status==2)$stsname='<strong style="color:darkorange;">Commerce Approved</strong>';
                                                else if($status==3)$stsname='<strong style="color:green;">Approved</strong>';
                                       
                                                
                                                
                                                if($is_rcm_applicable == '1')
                                                {
                                                   $rcm = "Yes";
                                                }
                                                else if($is_rcm_applicable == '0')
                                                {
                                                   $rcm = "NO";
                                                }
                                                else
                                                {
                                                   $rcm = "Normal";
                                                }
                                          
                                       
                                                
                                                   $cdat = date('d-m-Y',strtotime($cdat));
                                                   $userdate = date('d-m-Y',strtotime($userdate));
                                                
                                                $projnm = getDtls($con,'pname','prj_project','id',$project);
                                                $transp = getDtls($con,'transport_name','prj_transport','id',$transporter);
                                                $subprj = getDtls($con,'spname','prj_subproject','id',$subproj);
                                                $stt = getDtls($con,'sname','prj_state','id',$billstate);
                                                
                                       ?>
                                    <tr>
                                       <td class="text-center"><?php echo $cnt; ?></td>
                                       <!-- <td style="text-align:center;"><?php echo $enterby; ?></td> -->
                                       <td class="text-center"><?php echo $invno; ?></td>
                                       <td class="text-center"><?php echo $userdate; ?></td>
                                       <td class="text-center"><?php echo $transp; ?></td>
                                       <!-- <td style="text-align:center;"><?php echo $projnm; ?></td> -->
                                       <td class="text-center"><?php echo $subprj; ?></td>
                                       <td class="text-center"><?php echo $created; ?></td>
                                       <!-- <td style="text-align:center;"><?php echo $rcm; ?></td>
                                          <td style="text-align:center;"><?php echo $stt; ?></td> -->
                                       <td class="text-center"><?=$stsname?></td>
                                       <td class="text-center">
                                          <a href="vw_voucher_transport.php?uid=<?php echo $unqd; ?>" class="btn btn-info fw-bolder">View</a>   
                                       </td>
                                    </tr>
                                    <?php 
                                       }
                                       ?>
                                 </tbody>
                              </table>
                              <?php // Error Message For Record Not Found.
                                 if(isset($Error_message))
                                   {
                                 echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
                                   }
                                 ?>
                              <div class="modal fade" id="empModal" role="dialog">
                                 <div class="modal-dialog  modal-lg" >
                                    <!-- Modal content-->
                                    <div class="modal-content">
                                       <div class="modal-header">
                                          <h4 class="modal-title">Voucher Details</h4>
                                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                                       </div>
                                       <div class="modal-body">
                                       </div>
                                       <div class="modal-footer">
                                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div id="loadtb"></div>
                           <!-- /.table-responsive -->
                        </div>
                        <!-- /.panel-body -->
                     </div>
                     <!-- /.panel -->
                  </div>
                  <!-- //Body Ends Here -->     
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
      <!-- Data tables-->
      
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
       <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
       <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
       <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
       <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
       <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
       <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
       <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <!-- // -->
      <script>
         $(document).ready(function() {  
            $('#proid').DataTable({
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
           
           $('.detls').click(function(){
            
            var unqd = $(this).data('id');
         
             
            // AJAX request
            $.ajax({
             url: 'vw_details_transport.php',
             type: 'post',
             data: {userid: unqd},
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
   </body>
</html>