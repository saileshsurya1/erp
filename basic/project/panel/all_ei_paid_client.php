<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
require_once('collection_approver.php');
$sessionid = $_SESSION['ERP_SESS_ID']; ?>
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
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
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
                        <h4 class="page-header">All Paid Client</h4>
                    </div>
                    <!-- /.col-lg-12 --><?php if(isset($msg)) { echo $msg; } ?>
                </div>
                <!-- /.row -->

                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="home-content-top">
                     
                            <div class="panel tabbed-panel panel-info">
                                <div class="panel-heading clearfix">
                                    <div class=" pull-left">
                                        <ul class="nav nav-tabs">
                                            <li class="active">
                                                <a href="#tab-info-1" data-toggle="tab" aria-expanded="false" onclick="deduction_map_EI('all');">All</a>
                                            </li>

                                            <li class="">
                                                <a href="#tab-info-1" data-toggle="tab" aria-expanded="false" onclick="deduction_map_EI('un_assigned');">Un Assigned</a>
                                            </li>

                                            <?php
                                                $where_sts = '';
                                                //pending request for head
                                                if ( in_array($sessionid, $first_approver['dept_head']) ) 
                                                {
                                                    $where_sts = " PEC.collection_approve='0'  ";
                                                }

                                                if ( in_array($sessionid, $second_approver['dept_head']) ) 
                                                {
                                                    if($where_sts==''){
                                                        $where_sts = " PEC.collection_approve='1' ";
                                                    }else{
                                                        $where_sts = " OR PEC.collection_approve='1' ";
                                                    }
                                                }

                                                if ( in_array($sessionid, $third_approver['dept_head']) ) 
                                                {
                                                    if($where_sts==''){
                                                        $where_sts = " PEC.collection_approve='4' ";
                                                    }else{
                                                        $where_sts = " OR PEC.collection_approve='4' ";
                                                    }
                                                    
                                                }

                                                $pending = mysqli_query($con,"SELECT PEC.id,PEC.clientnm,PEC.debtor_typ,PEC.payent_id,PEC.collection_approve,PEC.paid_col_amt FROM fin_payment_entry_collection AS PEC WHERE ".$where_sts." ");

                                                if ( in_array($sessionid, $first_approver['dept_head']) || in_array($sessionid, $second_approver['dept_head']) || in_array($sessionid, $third_approver['dept_head'] ) )
                                                {
                                                    ?>
                                                    <li class=""> 
                                                        <a href="#tab-info-1" data-toggle="tab" aria-expanded="false" onclick="deduction_map_EI('pending');">Pending</a>
                                                    </li>
                                                    <?php
                                                }
                                            ?>

                                            <li class="">
                                                <a href="#tab-info-1" data-toggle="tab" aria-expanded="true" onclick="deduction_map_EI('completed');">Completed</a>
                                            </li>
                                            <li class="">
                                                <a href="#tab-info-1" data-toggle="tab" aria-expanded="true" onclick="deduction_map_EI('reject');">Reject</a>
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
                                                            <th>Sl no</th>
                                                            <th>Client</th>
                                                            <th>Debtor Type</th>
                                                            <th>Date</th>
                                                            <th>Amount</th>
                                                            <th>Unassigned Amount</th>
                                                            <th>Operation</th>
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
                            
                            <!-- Modal Start-->
                            <div class="modal fade" id="myModal" role="dialog">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            <div class="modal-title row">
                                                <div class="col-sm-4" id="clnt_name_modal"></div>
                                                <div class="col-sm-4" id="paid_amnt_modal"></div>
                                            </div>
                                        </div>
                                        <div class="modal-body">
                                           <table class="table">
                                               <thead>
                                                   <tr>
                                                       <th>sl no</th>
                                                       <th>Project</th>
                                                       <th>Sub Project</th>
                                                       <th>Type</th>
                                                       <th>EI No</th>
                                                       <th>EI Date</th>
                                                       <th>EI Amount</th>
                                                       <th>Received</th>
                                                       <th>Deduction</th>
                                                       <th>Operation</th>
                                                   </tr>
                                               </thead>
                                               <tbody id="paid_EI_modal">
                                                   
                                               </tbody>
                                           </table>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Modal End-->

                            <!-- Modal Start-->
                            

                        </div>
                    </div>
                </div>

            </div>
            <!-- /#page-wrapper -->
            <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

        <style type="text/css">
            #invoice_modal{
                /*display: none;*/
            }
        </style>
                <script type="text/javascript">
            $(document).ready(function(){

                deduction_map_EI();

            });

            function deduction_map_EI(tab_type)
            {

                if (tab_type==undefined) 
                {
                  var tab_type = 'all';
                }
                //alert(tab_type);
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
                      'url':'ajax_Collection/all_deduction_map_ei.php',
                      'dataType': 'json',
                      'data':{
                        'tab_type':tab_type
                      },
                     'dataSrc': function (response) { 
                        // console.log(response) ; 
                        return response;
                        //alert(response);
                      }
                  },
                  'columns': [
                     { data: 'cont_num' },
                     { data: 'client' },
                     { data: 'debtor_type' },
                     { data: 'created_date' },
                     { data: 'paid_col_amt' },
                     { data: 'uass_amount'},
                     { data: 'action_html'},

                  ]

                });

            }
        </script>

        <script type="text/javascript">

            function load_paid_EI(client_val, payent_id, pay_collec_id)
            {
                let client_name = $('#clnt_name_hid'+pay_collec_id).val();
                let paid_val = $('#paid_clnt_hid'+pay_collec_id).val();

                $.ajax({
                    url:'ajax_Collection/all_load_paid_EI_detl.php',
                    data:{ client_val:client_val, payent_id:payent_id, pay_collec_id:pay_collec_id, paid_val:paid_val },
                    beforeSend:function(){
                        // alert(this.data); return false;
                    },
                    type:'POST',
                    //dataType: 'html',
                    success:function(response){
                        $('#myModal').modal();

                        $('#myModal #clnt_name_modal').html('<h5>Client : '+client_name+'</h5>');
                        $('#myModal #paid_amnt_modal').html('<h5>Paid Value : '+paid_val+'</h5>');
                        $('#paid_EI_modal').html(response);
                    }
                });
                // window.location.href ="deduction_map.php?client_val="+client_val+"&payent_id="+payent_id+"&pay_collec_id="+pay_collec_id+"&paid_val="+paid_val+"&client_name="+client_name;
            }
        </script>

    </body>
</html>

