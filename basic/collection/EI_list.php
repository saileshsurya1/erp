<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
require_once('collection_approver.php'); 
   include "function.php";
   $db = new collectionFun($con);
   $sessionid = $_SESSION['ERP_SESS_ID']; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>EI List: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet" />

        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

        <!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>

        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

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
                <section class="top-sec">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <h4 class="alert-success fw-bolder mb-0 p-3 page-header">EI LIST</h4>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <button onClick='javascript:location.href="create_EI.php"' class="btn btn-success btn-xs fw-bolder my-1">Convert PI to EI</button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="home-content-top">
                                <div class="panel tabbed-panel panel-info">
                                    <div class="panel-heading clearfix">
                                        <?php
                                        $allreq = mysqli_query($con,"SELECT * FROM prj_billprint_ei");
                                        $myreq = mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE prprd_by_id='".$sessionid."' ");
                                        $approved = mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE approve_status='7' ");
                                        $apprv_qry = $db->collection_approver(); //from function.php
                                        ?>
                                        <div class=" pull-left">
                                            <ul class="nav nav-tabs">
                                                <li class="active">
                                                    <a href="#tab-info-1" data-toggle="tab" aria-expanded="false" onclick="EI_approve_list('all_request');">All Requests( <?php echo $allreq->num_rows;?> )</a>
                                                </li>
                                                <li class="">
                                                    <a href="#tab-info-1" data-toggle="tab" aria-expanded="true" onclick="EI_approve_list('my_request');">My Request( <?php echo $myreq->num_rows;?> )</a>
                                                </li>
                                                <?php $where_sts = '';
                                                  
                                                    if ( in_array($sessionid, $first_approver['dept_head']) ) {

                                                        $where_sts = "WHERE approve_status='0' || (approve_status='7' AND EI_inv_no='') ";
                                                    }
                                                  
                                                    if ( in_array($sessionid, $second_approver['dept_head']) ) {
                                                  
                                                        $where_sts = "WHERE approve_status='1' ";
                                                    }
                                                  
                                                    if ( in_array($sessionid, $third_approver['dept_head']) ) {
                                                  
                                                        $where_sts = "WHERE approve_status='4' ";
                                                    }
                                                  
                                                    $pending_bill = mysqli_query($con,"SELECT * FROM prj_billprint_ei ".$where_sts." ");
                                                  
                                                    if ( in_array($sessionid, $first_approver['dept_head']) || in_array($sessionid, $second_approver['dept_head']) || in_array($sessionid, $third_approver['dept_head'] ) ) { ?>
                                                        <li class=""> 
                                                            <a href="#tab-info-1" data-toggle="tab" aria-expanded="false" onclick="EI_approve_list('pending_bill');">Pending( <?php echo $pending_bill->num_rows;?> )</a>
                                                        </li>
                                                    <?php } ?>
                                                <li class="">
                                                    <a href="#tab-info-1" data-toggle="tab" aria-expanded="true" onclick="EI_approve_list('approved_list');">Approved( <?php echo $approved->num_rows;?> )</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="panel-body p-1">
                                        <div class="tab-content">
                                            <div class="tab-pane fade active in" id="tab-info-1">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-hover table-bordered" id="EI_approve_tbl">
                                                        <thead>
                                                            <tr>
                                                                <th>SL.NO.</th>
                                                                <th>PROJ</th>
                                                                <th>SUB PROJ</th>
                                                                <th>CLIENT</th>
                                                                <th>BILLING FROM</th>
                                                                <th>EI INVOICE NO</th>
                                                                <th>EI INVOICE DATE</th>
                                                                <th>TOTAL VALUE</th>
                                                                <th>CREATED DATE</th>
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
                                <!-- Modal -->
                                <form method="POST" action="collection_webapi/update_sts_bpr.php">
                                    <div class="modal fade" id="myModal" role="dialog">
                                        <div class="modal-dialog modal-md">
                                            <!-- Modal content-->
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    <h5 class="modal-title" id="modal_project"></h5>
                                                    <h5 class="modal-title" id="modal_subproject"></h5>
                                                </div>
                                                <div class="modal-body container-fluid">
                                                    <input type="hidden" name="ei_id" value="">
                                                    <input type="hidden" name="status_val" value="">
                                                    <input type="hidden" name="ei_inv_no" value=""> 
                                                    <div class="col-xs-6">
                                                        <h6 id="bpr_value_modal"></h6>
                                                    </div>
                                                    <div class="col-xs-6">
                                                        <label>Bill Type</label>
                                                        <input type="text" class="form-control" name="bill_type_modal" value="" readonly> 
                                                    </div>
                                                    <div class="col-xs-12">
                                                        <label>Message</label>
                                                        <textarea class="form-control" rows="3" cols="6" name="message"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary" name="updt_sts_ei">Submit</button>
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <!-- modal end -->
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
        <script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>

        <script type="text/javascript">
            $(document).ready(function(){
           
                EI_approve_list('all_request');
            });
           
            function EI_approve_list(tab_type){
           
                //Pagination numbers
           
                $('#EI_approve_tbl').DataTable({
           
                    "pagingType": "simple_numbers",
                    "destroy": true,
                    'ajax': {
           
                        'type':'POST',
                        'url':'ajax_Collection/EI_approve_list.php',
                        'dataType': 'json',
                        'data':{
           
                            'tab_type':tab_type
                        },
                        'dataSrc': function (response) { 
           
                            // console.log(response) ; 
                            return response;
                        }
                    },
           
                    'columns': [
                        { data: 'cont_num' },
                        { data: 'prj_name' },
                        { data: 'sub_prj' },
                        { data: 'client' },
                        { data: 'bill_from' },
                        { data: 'EI_inv_no' },
                        { data: 'EI_inv_dt' },
                        { data: 'total_EIval' },
                        { data: 'created_date' },
                        { data: 'created_by' },
                        { data: 'status' },
                        { data: 'action_html'},
                    ]
                });
            }

            function update_EI_sts(select_val, ei_id, tot_val, ei_inv_no, bill_type) {

               /*if ( select_val=='1' ) {
                    $('input[name="inv_no_modal"], input[name="inv_date_modal"]').prop('required',true);
                }else{
                    $('input[name="inv_no_modal"], input[name="inv_date_modal"]').prop('required',false);
                }*/

                $.ajax({
           
                    url:'ajax_Collection/get_invoice_detail.php',
                    data:{ select_val:select_val, ei_id:ei_id, ei_inv_no:ei_inv_no, bill_type:bill_type },
                    beforeSend:function(){
                        // alert(this.data); return false;
                    },
                    type:'POST',
                    dataType: 'json',
                    success:function(response){
           
                        if ( select_val!='' ) {
           
                            $('#myModal').modal();
           
                            for (var item in response) {
           
                                var obj = response[ item ];
           
                                if (obj.datay == 1) {
           
                                    $('input[name="ei_id"]').val(ei_id);
                                    $('input[name="status_val"]').val(select_val);
                                    $('input[name="ei_inv_no"]').val(ei_inv_no);
                                    $('input[name="bill_type_modal"]').val(bill_type);
                                    $('#modal_project').html('<b>Project :</b>'+obj.pname);
                                    $('#modal_subproject').html('<b>Sub Project :</b>'+obj.sub_pname);
                                    $('#bpr_value_modal').html('<b>Value :</b>'+tot_val);
                                }
                            }
                        }
                    }
           
                });
           
            }
           
            $('#myModal').on('hide.bs.modal', function (e) {
           
                $('input[name="ei_id"]').val('');
                $('input[name="status_val"]').val('');
                $('input[name="ei_inv_no"]').val('');
                $('input[name="inv_no_modal"]').val('');
                $('input[name="inv_date_modal"]').val('');
                $('textarea[name="message"]').val('');
           
           });
        </script>
    </body>
</html>