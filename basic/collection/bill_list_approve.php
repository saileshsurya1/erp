<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); 
include_once('../approvalmatrixfunction.php'); 

    $sessionid = $_SESSION['ERP_SESS_ID']; ?>
<?php require_once('collection_approver.php'); ?>

<!DOCTYPE html>

<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Bill List Approve: Suryam Group</title>

        <!-- Bootstrap Core CSS -->

        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->

        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->

        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Morris Charts CSS -->

        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->

        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../js/bootstrap.min.js"></script>

        <!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>

        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
         <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
         <script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript" charset="utf8"></script>
                <script src="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" type="text/css" charset="utf8"></script>
        <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
              <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
             <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
            <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
           <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

        <!-- // -->

        <!-- Custom CSS -->

        <link href="../css/startmin.css" rel="stylesheet">

        <link rel="shortcut icon" href="../images/favicon.png" />

        <!--Clock-->

        <script src="../js/clock.js" type="text/javascript"></script>

        <!--//Clock-->

        <script>
            $(document).ready(function() { 
              startclock ();
            })
        </script>
    </head>

    <body>
        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
                <?php require_once('../header.php'); // include Header Portion ?>
                <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Bill Approve</h4>
                    </div>
                </div>
                <!-- /.row -->

                <div class="row">
                    <div class="panel-heading">
                        <span><button onClick='javascript:location.href="billprint_request.php"' class="btn btn-success btn-xs" style="font-weight: bold;">RAISE REQUEST</button>
                        </span>
                    </div>

                    <div class="col-lg-12 col-md-12">
                        <div class="home-content-top">

                            <div class="panel tabbed-panel panel-info">
                                <div class="panel-heading clearfix">
                                    <?php
                                        $allreq = mysqli_query($con,"SELECT id FROM prj_billprint");
                                        $myreq = mysqli_query($con,"SELECT id FROM prj_billprint WHERE prprd_by_id='".$sessionid."' ");
                                        $approved = mysqli_query($con,"SELECT id FROM prj_billprint WHERE approve_status='7' AND inv_no!='' ");

                                        
                                    ?>

                                    <div class=" pull-left">
                                        <ul class="nav nav-tabs">
                                            <li class="active">
                                                <a href="#tab-info-1" data-toggle="tab" aria-expanded="false" onclick="Bill_approve_list('all_request');">All Requests( <?php echo $allreq->num_rows;?> )</a>
                                            </li>
                                            <li class="">
                                                <a href="#tab-info-1" data-toggle="tab" aria-expanded="true" onclick="Bill_approve_list('my_request');">My Request( <?php echo $myreq->num_rows;?> )</a>
                                            </li>
                                            <?php  $where_sts = '';

                                            //pending request for head

                                            if ( in_array($sessionid, $first_approver['dept_head']) ) 
                                            {
                                                $where_sts = "WHERE approve_status='0' || (approve_status='7' AND inv_no='') ";
                                            }

                                            if ( in_array($sessionid, $second_approver['dept_head']) ) 
                                            {
                                                $where_sts = "WHERE approve_status='1' ";
                                            }

                                            if ( in_array($sessionid, $third_approver['dept_head']) ) 
                                            {
                                                $where_sts = "WHERE approve_status='4' ";
                                            }

                                            /*if ( in_array($sessionid, $apprv_qry['inv_update']) ) {
                                                $where_sts = "WHERE approve_status='7' AND inv_no='' ";
                                            }*/

                                            $pending_bill = mysqli_query($con,"SELECT id FROM prj_billprint ".$where_sts." ");

                                            if ( (in_array($sessionid, $first_approver['dept_head'])) || (in_array($sessionid, $second_approver['dept_head']))|| (in_array($sessionid, $third_approver['dept_head'])) ) 
                                            {
                                            ?>

                                            <li class=""> 
                                                <a href="#tab-info-1" data-toggle="tab" aria-expanded="false" onclick="Bill_approve_list('pending_bill');">Pending( <?php echo $pending_bill->num_rows;?> )</a>
                                            </li>
                                            <?php } ?>
                                            <li class="">
                                                <a href="#tab-info-1" data-toggle="tab" aria-expanded="true" onclick="Bill_approve_list('approved_list');">Approved( <?php echo $approved->num_rows;?> )</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="panel-body">
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="tab-info-1">

                                            <div class="col-md-12 table-responsive">
                                                <table class="table table-striped table-hover table-bordered tbl" id="Bill_approve_tbl">
                                                    <thead>
                                                        <tr>
                                                            <th>SL.NO.</th>
                                                            <th>DATE</th>
                                                            <th>REQ NO</th>
                                                            <th>PI INVOICE NO</th>
                                                            <th>PI INVOICE DATE</th>
                                                            <th>INSTRUMENT DATE</th>
                                                            <th>BILL TYPE</th>
                                                            <th>BASIC %</th>
                                                            <th>VALUE</th>
                                                            <th>PROJ</th>
                                                            <th>SUB PROJ</th>
                                                            <th>COLLEXE</th>
                                                            <th>CREATED BY</th>
                                                            <th>STATUS</th>
                                                            <th>OPERATION</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                           
                        </div>
                    </div>
                </div>
            </div>
            <!-- /#page-wrapper -->

            <?php require_once('../footer.php'); ?>

        </div>
        <!-- /#wrapper -->
<script>
      function openModal(id) {
         var parameter = 'basic_percent_modal';
         var rowid = id;
         $.ajax({
            url: "ajax_Collection/basic_percent_collection.php",
            data: {
               id: id,
               parameter: parameter,
               rowid: rowid
            },
            type: 'POST',
            success: function(data) {
               $('#myModal').modal('show');
               $('#record_details').html(data);
            }
         });
      }
   </script>
   <!--basic % modal-->
   <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-backdrop fade in"></div>
      <div class="modal-dialog modal-lg" role="document">
         <div class="modal-content">
            <div class="modal-header">
               <button type="button" id="closebtn" class="close" data-dismiss="modal">&times;</button>
               <h4 class="modal-title" id="myModalLabel">Basic Percent Details</h4>
            </div>
            <div class="modal-body">
               <table style="border:1px solid; width:100%;" >
                  <thead>
                     <tr style="border:1px solid;">
                        <th>Sl.No.</th>
                        <th>BM/HABIT.</th>
                        <th>BASIC %</th>
                        <th>QTY</th>
                        <th>RATE</th>
                     </tr>
                  </thead>
                  <tbody id="record_details">
                     
                  </tbody>
               </table>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
         </div>
         <!-- modal-content -->
      </div>
   </div>
<!--basic % modal end-->


        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

        <script type="text/javascript">
            $(document).ready(function(){
                Bill_approve_list('all_request');
            });

            function Bill_approve_list(tab_type){

                //Pagination numbers
                $('#Bill_approve_tbl').DataTable({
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
                    ],
                    "pagingType": "simple_numbers",
                    "destroy": true,
                    'ajax': {
                        'type':'POST',
                        'url':'ajax_Collection/Bill_approve_list.php',
                        'dataType': 'json',
                        'cache': false,
                        'data':{
                            'tab_type':tab_type
                        },

                        'dataSrc': function (response) { 
                            //alert(response);
                            // console.log(response) ; 
                            return response;
                        }
                    },
                    'columns': [

                        { data: 'cont_num' },
                        { data: 'dated' },
                        { data: 'req_no' },
                        { data: 'PI_inv_no' },
                        { data: 'PI_inv_dt' },                     
                        { data: 'ins_date' },
                        { data: 'bill_type' },
                        { data: 'basic_percentage' },
                        { data: 'total_value' },
                        { data: 'prj_name' },
                        { data: 'sub_prj' },
                        { data: 'collection_exe' },
                        { data: 'created_by' },
                        { data: 'status' },
                        { data: 'action_html'},
                    ]



                });

            }

        </script>
    </body>

</html>



