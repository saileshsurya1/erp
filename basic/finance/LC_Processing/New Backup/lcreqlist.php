<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');

$arr_dept_head = array("1200","802"); //1st approver (sumitk and M madhan)
$second_approver = array("1", "12", "42", "895"); //2nd approver (kamlesh sir,akhilesh sir,diksha,babita mam)
$third_approver = array("87", "20", "43"); //3rd approver (Sangram Sir and Add Umesh Ch Rout,Rohit Mallik,Viswajit kumar)
?>

<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcrequestview.php  <self page name>
# About Page: This page is used for lc add page.
        
# Creation By: Saheb sir <who created the page>
# Creation Date: 2021-08-02 <page creation date>

# Modification By: Sambit Kumar Pati <who recently modified this page>
# Modification Date: 2021-08-31 <page modification date>

# Linked Page(s): lcreqentry.php,lcreqlist.php <pages name that link with this page>
# Database Tables: lcr, lcr_req_aprv,lcr_other_terms, lcr_po_dtls,prj_po_order <tables name that link with this page>

-->

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>LC request : Suryam Group</title>
   <!-- Bootstrap Core CSS -->
   <link href="../../css/bootstrap.min.css" rel="stylesheet">
   <!-- MetisMenu CSS -->
   <link href="../../css/metisMenu.min.css" rel="stylesheet">
   <!-- Timeline CSS -->
   <link href="../../css/timeline.css" rel="stylesheet">
   <!-- Morris Charts CSS -->
   <link href="../../css/morris.css" rel="stylesheet">
   <!-- Custom Fonts -->
   <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
   <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
   <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
   <!--[if lt IE 9]>
<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
<script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
<![endif]-->
   <!-- jQuery -->
   <script src="../../js/jquery.min.js"></script>
   <!-- Bootstrap Core JavaScript -->
   <script src="../../js/bootstrap.min.js"></script>
   <link rel="shortcut icon" href="../../images/favicon.png" />
   <!-- Data tables-->
   <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
   <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
   <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
   <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
   <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
   <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
   <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
   <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

   <!-- Custom CSS -->
   <link href="../../css/startmin.css" rel="stylesheet">
   <!--Clock-->
   <script src="../../js/clock.js" type="text/javascript"></script>

   <!--//Clock-->

   <script>
      $(document).ready(function() {
         startclock();
      })
   </script>

</head>

<body>
   <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
         <?php require_once('../../header.php'); // include Header Portion 
         ?>
         <?php require_once('../../menu.php'); // include Menu Portion 
         ?>
      </nav>
      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12">
                  <h4 class="page-header alert-success p-3">LC Request List</h4>
                  <?php $sessionid = $_SESSION['ERP_SESS_ID']; ?>
               </div>
               <!-- /.col-lg-12 -->
            </div>
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12">
                  <div class="panel panel-default">
                     <div class="panel-heading">
                        <a href="lcreqentry.php" class="btn btn-primary btn-xs" style="font-weight: bold;">LC Request Entry</a>
                     </div>
                     <div class="panel-body">
                        <!-- uy -->
                        <div class="panel tabbed-panel panel-primary border-0">
                           <div class="panel-heading clearfix">
                              <?php
                              $all_lcr_req = mysqli_query($con, "SELECT COUNT(id) AS all_lcr FROM fin_lcr WHERE status='1' ");
                              $fetch_all_lcr_req = mysqli_fetch_object($all_lcr_req);

                              $my_lcr_request = mysqli_query($con, "SELECT COUNT(id) AS myrequest_lcr FROM fin_lcr WHERE status='1' AND created_by='" . $sessionid . "' ");
                              $fetch_my_lcr_req = mysqli_fetch_object($my_lcr_request);

                              $recheck_lcr_request = mysqli_query($con, "SELECT COUNT(id) AS myrecheck_lcr FROM fin_lcr WHERE status='1' AND created_by='" . $sessionid . "' AND aprv_status IN ('4','5','6') ");
                              $fetch_recheck_lcr_req = mysqli_fetch_object($recheck_lcr_request);

                              $cancel_lcr_request = mysqli_query($con, "SELECT COUNT(id) AS mycancel_lcr FROM fin_lcr WHERE status='1' AND created_by='" . $sessionid . "' AND aprv_status IN ('10','11','12') ");
                              $fetch_cancel_lcr_req = mysqli_fetch_object($cancel_lcr_request);
                              ?>
                              <ul class="nav nav-tabs" style="font-weight: bold">
                                 <li class="<?php if (!in_array($sessionid, $arr_dept_head) || !in_array($sessionid, $second_approver) || !in_array($sessionid, $third_approver)) {
                                                echo '';
                                             } else {
                                                echo 'active';
                                             } ?>">
                                    <a href="#tab-primary-1" data-toggle="tab" onclick="LCRequestList('all_list');">All (<?php echo $fetch_all_lcr_req->all_lcr; ?>)</a>
                                 </li>
                                 <li>
                                    <a href="#tab-primary-1" data-toggle="tab" onclick="LCRequestList('myrequest_list');">My Request (<?php echo $fetch_my_lcr_req->myrequest_lcr; ?>)</a>
                                 </li>
                                 <?php
                                 if (in_array($sessionid, $arr_dept_head) || in_array($sessionid, $second_approver) || in_array($sessionid, $third_approver)) {
                                    $where_pending = $where_myapprved =  $where_myhold = '';
                                    if (in_array($sessionid, $arr_dept_head)) {
                                       $where_pending .= "aprv_status='0'";
                                       $where_myapprved .= "aprvr_stg='1' ";
                                       $where_myhold .= "aprvr_stg='7' ";
                                    }

                                    if (in_array($sessionid, $second_approver)) {
                                       $where_pending .= "aprv_status='1'";
                                       $where_myapprved .= "aprvr_stg='2' ";
                                       $where_myhold .= "aprvr_stg='8' ";
                                    }

                                    if (in_array($sessionid, $third_approver)) {
                                       $where_pending .= "aprv_status='2'";
                                       $where_myapprved .= "aprvr_stg='3' ";
                                       $where_myhold .= "aprvr_stg='9' ";
                                    }

                                    $pending_lcr_request = mysqli_query($con, "SELECT COUNT(id) AS pending_lcr FROM fin_lcr WHERE " . $where_pending . " ");
                                    $fetch_pend_lcr_req = mysqli_fetch_object($pending_lcr_request);

                                    $approv_lcr_request = mysqli_query($con, "SELECT COUNT(id) AS myapproved_lcr FROM fin_lcr_req_aprv WHERE  id IN (SELECT MAX(id) FROM fin_lcr_req_aprv WHERE " . $where_myapprved . " AND aprvr_id='" . $sessionid . "' GROUP BY lc_rq_id)");
                                    $fetch_aprv_lcr_req = mysqli_fetch_object($approv_lcr_request);

                                    $hold_lcr_request = mysqli_query($con, "SELECT COUNT(id) AS myhold_lcr FROM fin_lcr_req_aprv WHERE " . $where_myhold . " AND id IN (SELECT MAX(id) FROM fin_lcr_req_aprv GROUP BY lc_rq_id)");
                                    $fetch_hold_lcr_req = mysqli_fetch_object($hold_lcr_request);
                                 ?>
                                    <li class="<?php if (in_array($sessionid, $arr_dept_head) || in_array($sessionid, $second_approver) || in_array($sessionid, $third_approver)) {
                                                   echo 'active';
                                                } ?>">
                                       <a href="#tab-primary-1" data-toggle="tab" onclick="LCRequestList('pendingLCR_list');">My Pendings (<?php echo $fetch_pend_lcr_req->pending_lcr; ?>)</a>
                                    </li>
                                    <li>
                                       <a href="#tab-primary-1" data-toggle="tab" onclick="LCRequestList('approvedLCR_list');">My Approved (<?php echo $fetch_aprv_lcr_req->myapproved_lcr; ?>)</a>
                                    </li>
                                    <li>
                                       <a href="#tab-primary-1" data-toggle="tab" onclick="LCRequestList('holdLCR_list');">My Hold (<?php echo $fetch_hold_lcr_req->myhold_lcr; ?>)</a>
                                    </li>
                                 <?php
                                 }
                                 ?>
                                 <li>
                                    <a href="#tab-primary-1" data-toggle="tab" onclick="LCRequestList('recheckLCR_list');">My Recheck (<?php echo $fetch_recheck_lcr_req->myrecheck_lcr; ?>)</a>
                                 </li>
                                 <li>
                                    <a href="#tab-primary-1" data-toggle="tab" onclick="LCRequestList('cancelLCR_list');">My Cancel (<?php echo $fetch_cancel_lcr_req->mycancel_lcr; ?>)</a>
                                 </li>
                              </ul>
                           </div>
                           <div class="panel-body border-0">
                              <div class="tab-content">
                                 <div class="tab-pane fade in active" id="tab-primary-1">
                                    <div class="table-responsive">
                                       <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                                          <thead>
                                             <tr>
                                                <th>Sl. No.</th>
                                                <th>LCR No.</th>
                                                <th>Date</th>
                                                <th>Organisation</th>
                                                <th>Project</th>
                                                <th>Purpose</th>
                                                <th>Po/Jo Number</th>
                                                <th>Party Name</th>
                                                <th>Amount</th>
                                                <th>Credit Days</th>
                                                <th>Created By</th>
                                                <th>Status</th>
                                                <th>Status Pending With</th>
                                                <th>Operation</th>
                                             </tr>
                                          </thead>
                                          <tbody id="Lc_request_list">
                                          </tbody>
                                       </table>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <!-- uy -->
                        <!-- /.table-responsive -->
                     </div>
                     <!-- panel body ends-->
                  </div>
               </div>
            </div>
            <!-- /row ends here -->
         </section>
      </div>
      <!-- /#page-wrapper -->
      <?php require_once('../../footer.php'); ?>
   </div>
   <!-- /#wrapper -->

   <script type="text/javascript">
      $(document).ready(function() {

         LCRequestList();

      });

      function LCRequestList(tab_type) {
         if (tab_type == undefined) {
            <?php if (in_array($sessionid, $arr_dept_head) || in_array($sessionid, $second_approver) || in_array($sessionid, $third_approver)) {
               $ptype = "pendingLCR_list";
            } else {
               $ptype = "all_list";
            }
            ?>
            var tab_type = '<?php echo $ptype; ?>';
         }
         //Pagination numbers
         $('#dlrtbl').DataTable({
            "dom": 'lBfrtip',
            "buttons": [{
                  extend: 'copy'
               },
               {
                  extend: 'csv'
               },
               {
                  extend: 'excel'
               },
               {
                  extend: 'pdfHtml5',
                  orientation: 'landscape',
                  pageSize: 'LEGAL'
               },
               {
                  extend: 'print',
                  customize: function(win) {
                     $(win.document.body).addClass('white-bg');
                     $(win.document.body).css('font-size', '10px');
                     $(win.document.body).find('table')
                        .addClass('compact')
                        .css('font-size', 'inherit');
                  }
               }
            ],
            "pagingType": "simple_numbers",
            "destroy": true,
            'ajax': {
               'type': 'POST',
               'url': 'ajax_LC_Processing/LCRequestList.php',
               'dataType': 'json',
               'data': {
                  'tab_type': tab_type
               },
               'dataSrc': function(response) {
                  console.log(response);
                  return response;
               }
            },
            'columns': [{
                  data: 'cont_num'
               },
               {
                  data: 'lc_req_no'
               },
               {
                  data: 'lcrdt'
               },
               {
                  data: 'organisation'
               },
               {
                  data: 'proj_name'
               },
               {
                  data: 'purpose'
               },
               {
                  data: 'Po_number'
               },
               {
                  data: 'party_name'
               },
               {
                  data: 'req_amnt'
               },
               {
                  data: 'cday'
               },
               {
                  data: 'fullname'
               },
               {
                  data: 'status'
               },
               {
                  data: 'status_details'
               },
               {
                  data: 'action_html'
               },
            ]

         });
      }
   </script>

   <!-- Metis Menu Plugin JavaScript -->
   <script src="../../js/metisMenu.min.js"></script>
   <!-- Custom Theme JavaScript -->
   <script src="../../js/startmin.js"></script>
</body>

</html>