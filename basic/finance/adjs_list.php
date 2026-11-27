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
      <title>Adjustment List : Suryam Group</title>
 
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
      <!-- Custom Fonts -->

      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <script src="../js/jquery.min.js"></script>
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="images/favicon.png" />
      <script src="../js/clock.js" type="text/javascript"></script>
      <script>
         $(document).ready(function() { 
            startclock();
         });
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">               
            <?php require_once('../header.php'); // include Header Portion ?>               
            <?php require_once('../menu.php'); // include Menu Portion ?>              
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="alert">
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-7">
                        <h4 class="fw-bolder">Adjustment List</h4>
                     </div>
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-5">
                        <div class="text-right">
                           <a class="btn btn-success" href="adjs_entry.php">Adjustment Entry</a>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix">
                             <div class="pull-left">
                                <ul class="nav nav-tabs">
                                 <li class="active"><a data-toggle="tab" href="#All" style="font-weight:600;">All</a></li>
                                 <li><a data-toggle="tab" href="#Pending" style="font-weight:600;color:orange;" onclick="getAdjEntry(0)">Pending</a></li>
                                 <li><a data-toggle="tab" href="#Cancelled" style="font-weight:600;color:red;" onclick="getAdjEntry(2)">Cancelled</a></li>
                                 <li><a data-toggle="tab" href="#INApproved" style="font-weight:600;color:yellowgreen;" onclick="getAdjEntry(3)">Initially Approved</a></li>
                                 <li><a data-toggle="tab" href="#Approved" style="font-weight:600;color:green;" onclick="getAdjEntry(1)">Approved</a></li>
                              </ul>
                             </div>
                             <div class="pull-right panel-title"></div>
                             
                        </div>
                        <div class="panel-body">
                               <div class="tab-content">
                                 <div id="All" class="tab-pane fade in active">
                                    <!-- Body Starts Here -->    
                                    <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>     
                                       
                                       <div class="table-responsive">
                                          <table id='example' class="table table-bordered table-hover" cellspacing="0">
                                             <thead>
                                                <tr class="active">
                                                   <th class="text-center">Sl.no</th>
                                                   <th class="text-center">Entry No.</th>
                                                   <th class="text-center">Description</th>
                                                   <th class="text-center">Entry Date</th>
                                                   <th class="text-center">Entry By</th>
                                                   <th class="text-center">Organization</th>
                                                   <th class="text-center">Status</th>
                                                   <th class="text-center">Action</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php 
                                                   $result = mysqli_query($con,"select * from adjustment_entry order by id desc");
                                                   $total_results = mysqli_num_rows($result);
                                                   if($total_results>0){
                                                      $cnt = 0;
                                                      while($fetchp=mysqli_fetch_object($result)){
                                                         $cnt++;
                                                         $adjid = $fetchp->id;
                                                         $adj_no = $fetchp->adj_no;
                                                         if($adj_no=="")$adj_no="XXXXXXXX";
                                                         $org_id = $fetchp->org_id;
                                                         $refno = $fetchp->refno;
                                                         $empcode = $fetchp->empcode;
                                                         $entry_date = $fetchp->entry_date;
                                                         $descp = $fetchp->descp;
                                                         $uniqid = $fetchp->uniqid;
                                                         $status = $fetchp->status;
                                                         if($status==0)$status_name="<strong style='color:orange;'>Pending</strong>";
                                                         else if($status==1)$status_name="<strong style='color:green;'>Approved</strong>";
                                                         else if($status==3)$status_name="<strong style='color:yellowgreen;'>Initially Approved</strong>";
                                                         else if($status==2)$status_name="<strong style='color:red;'>Cancelled</strong>";
                                                   
                                                         $sq = mysqli_query($con,"select * from mstr_emp where id='$empcode'") or die(mysqli_error($con));
                                                         while($rrs=mysqli_fetch_array($sq)){
                                                            $cnnn = $rrs['fullname'];
                                                         }
                                                         $sqs = mysqli_query($con,"select * from prj_organisation where id='$org_id'") or die(mysqli_error($con));
                                                         while($rrss=mysqli_fetch_array($sqs)){
                                                            $orgnm = $rrss['organisation'];
                                                         }
                                                         $entry_date = date('d-m-Y',strtotime($entry_date));
                                                         ?>
                                                <tr>
                                                   <td style="text-align:center;"><?=$cnt?></td>
                                                   <td style="text-align:center;"><?=$adj_no?></td>
                                                   <td style="text-align:center;"><?=$descp?></td>
                                                   <td style="text-align:center;"><?=$entry_date?></td>
                                                   <td style="text-align:center;"><?=$cnnn?></td>
                                                   <td style="text-align:center;"><?=$orgnm?></td>
                                                   <td style="text-align:center;"><?=$status_name?></td>
                                                   <td style="text-align:center;">
                                                      <a href="vw_adjmnt.php?id=<?=$adjid?>" class="btn btn-success btn-xs">Details</a>   
                                                   </td>
                                                </tr>
                                                <?php 
                                                   }
                                                   }else{ ?>
                                                <tr>
                                                   <td colspan="8"><strong style="color:red;"> ! No Record Found ! </strong></td>
                                                </tr>
                                                <?php } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                 </div>
                                 <div id="Pending" class="tab-pane fade"></div>
                                 <div id="Cancelled" class="tab-pane fade"></div>
                                 <div id="INApproved" class="tab-pane fade"></div>
                                 <div id="Approved" class="tab-pane fade"></div>
                              </div>
                             </div>
                     </div>
                  </div>
               </div>
            
            </section>
         </div>
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- Metis Menu Plugin JavaScript -->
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
      <script type="text/javascript">
         $(document).ready(function() {
         $('#example').DataTable({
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
      <script>
         function getAdjEntry(sts){
            $.ajax({
               url: 'util3.php',
               type: 'post',
               data: {action:"getadjentries",sts:sts},
               success: function(response){ 
                  if(sts==0){
                     $("#Pending").html(response);
                  }
                  else if(sts==2){
                     $("#Cancelled").html(response);
                  }
                  else if(sts==3){
                     $("#INApproved").html(response);
                  }
                  else if(sts==1){
                     $("#Approved").html(response);
                  }
               }
            });
         }
      </script>
   </body>
</html>