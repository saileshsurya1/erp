<?php 
    require_once('../config.php'); 
    require_once('../auth.php');

    $sessionid=$_SESSION['ERP_SESS_ID'];

    if ( isset($_GET) ) 
    {
        $client_id = $_GET['client_id'];
        $paymnt_id = $_GET['paymnt_id'];
        $pay_collec_id = $_GET['pay_collec_id'];

        if (isset($_GET['tab_type'])) 
        {
            $tab_type = $_GET['tab_type'];
        }

        $client_name = mysqli_query($con,"SELECT * FROM `fin_customers` WHERE id='".$client_id."' ");
        $res_clntname = mysqli_fetch_object($client_name);

        $client = $res_clntname->companynm;

        $paid_client = mysqli_query($con,"SELECT PEC.* 
                            FROM `fin_payment_entry_collection` AS PEC
                            LEFT JOIN `fin_payment_entry` AS fin_PE ON fin_PE.id=PEC.payent_id
                            WHERE fin_PE.pay_approval_stat='2' AND PEC.debtor_typ='12' AND PEC.id='".$pay_collec_id."' ");
        $res_paid_client= mysqli_fetch_object($paid_client);

        $debtor_id = $res_paid_client->debtor_typ;

        $group_subtype = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `id`='".$debtor_id."' ");
        $res_group_subtype = mysqli_fetch_object($group_subtype);
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <title>VIEW</title>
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
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
         
       <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>
        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->
        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
    </head>
    <body>
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <?php
                    if( isset($_GET['redirect_to']) )
                    {
                        ?>
                        <a href="<?php echo SITE_URL ?>/basic/approvals/pendingapprovals.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</a>
                        <?php
                    }
                    else
                    {
                        ?>
                        <a onClick="javascript:history.go(-1)" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                        <?php
                    }
                    ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <label>Client:</label> <?= $client ?>
                </div>

                <div class="col-md-3">
                    <label>Debtor Type:</label> <?= $res_group_subtype->subtypenm ?>
                </div>

                <div class="col-md-3">
                    <label>Date:</label> <?= date('d-m-Y',strtotime($res_paid_client->created_date)) ?>
                </div>

                <div class="col-md-3">
                    <label>Amount:</label> <?= $res_paid_client->paid_col_amt ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <h4>EI Detail in Collection</h4>
                </div>
                <div class="col-md-12 table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <th>Type</th>
                            <th>EI Name</th>
                            <th>EI Amount</th>
                            <th>Collection Date</th>
                            <th>Collection Amount</th>
                            <th>Receive Amount</th>
                            <th>Deduction</th>
                            <th>Bank</th>
                            <th>Paymode</th>
                            <th>Non Collectable Deduction</th>
                            <th>Collectable Deduction</th>
                        </thead>
                        <tbody>
                            <?php
                            $total_received = 0;
                            $collection_det = mysqli_query($con, "SELECT DISTINCT id,payment_id, pay_collec_id, EI_invoice_no, invoice_amount,type FROM `coll_collection` WHERE `payment_id`='".$paymnt_id."' AND `pay_collec_id`='".$pay_collec_id."' GROUP BY EI_invoice_no ORDER BY coll_date ASC");

                            if($collection_det->num_rows > 0){
                                while( $res_collection_det = mysqli_fetch_object($collection_det) ){
                                    $EI_invoice_no = $res_collection_det->EI_invoice_no;
                                    $EI_invoice_amount = $res_collection_det->invoice_amount;

                                    $EI_collect = mysqli_query($con, "SELECT * FROM `coll_collection` WHERE `payment_id`='".$paymnt_id."' AND `pay_collec_id`='".$pay_collec_id."' AND EI_invoice_no='".$EI_invoice_no."' ORDER BY coll_date ASC");
                                    foreach ($EI_collect as $key => $collec_value) {
                                        //echo "<pre>";print_r($collec_value);
                                        ?>
                                        <tr>
                                            <th><?php if($res_collection_det->type==1){echo "Regular";}else{echo "CMC";}?></th>
                                            <td><?= $EI_invoice_no ?></td>
                                            <td> <?= $EI_invoice_amount ?></td>
                                            <td><?= date('d-m-Y',strtotime($collec_value['coll_date'])) ?></td>
                                            <td><?= $collec_value['coll_amount'] ?></td>
                                            <td><?= $collec_value['cash_rcv'] ?></td>
                                            <td><?= $collec_value['deduction'] ?></td>
                                            <td><?= $collec_value['bank'] ?></td>
                                            <td><?= $collec_value['paymode'] ?></td>
                                            <td><?= $collec_value['non_collt_total'] ?></td>
                                            <td><?= $collec_value['collt_total'] ?></td>
                                        </tr>
                                        <?php
                                        $total_received += $collec_value['cash_rcv'];
                                    }
                                } ?>
                                <tr>
                                    <th colspan="5">Total Received</th>
                                    <td colspan="6"><?= number_format($total_received,2) ?></td>
                                </tr>
                            <?php }else {?>
                                <tr><td colspan="11">NO RECORDS FOUND</td></tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php
            /**************************approve process query*******************************/
            $head_query = "SELECT hesr.id, hesr.ref_id, hesr.emp_name, hesr.department_id, hesr.dept_head, hesr.hierarchy_level, emp.id AS empid, emp.mstr_ref_id, emp.fullname 
            FROM hr_employee_service_register AS hesr ";

            $where_fin = "AND emp.status='1' AND hesr.department_id='2' AND hesr.hierarchy_level='1'";
            $where_com = "AND emp.status='1' AND hesr.department_id='9' AND hesr.hierarchy_level='1'";

            $fin_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_fin." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_fin.") "); // hesr.ref_id = 0 (old employee) hesr.ref_id != 0 (new)

            $first_approver = array();
            foreach ($fin_head as $key => $fin_approve) 
            {
                $first_approver[] = $fin_approve['dept_head'];
            }
            // print_r($first_approver);

            $comm_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_com." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_com.") ");;

            $second_approver = array();
            foreach ($comm_head as $key => $comm_approve) 
            {
                $second_approver[] = $comm_approve['dept_head'];
            }
            // print_r($second_approver);

            $third_approver = array("1");

            /************************************************************************************/
            if ( $res_paid_client->paid_col_amt == $total_received ){
                if ( (in_array($sessionid, $first_approver) && $res_paid_client->collection_approve=='0') || (in_array($sessionid, $second_approver) && $res_paid_client->collection_approve=='1') || (in_array($sessionid, $third_approver) && $res_paid_client->collection_approve=='3') && isset($tab_type) ) 
                {
                    // print_r($all_EI);
                    // echo implode(',', $all_EI);
                ?>
                    <div class="row">
                        <div class="container" style="margin: 20px auto;">
                            <form method="POST" name="st_upd" id="st_upd" class="row" action="collection_webapi/all_sts_ei_billprint_bpr.php">
                                <div class="col-lg-3">
                                    <label>Message</label>
                                    <textarea class="form-control" name="msg_vw_page" ></textarea>
                                </div>
                                <?php if(isset($_GET["view_page"])){
                                $view_page=$_GET["view_page"];
                                ?>
                                
                                <input type="hidden" name="view_page" value="<?= $view_page; ?>">
                                <?php }?>
                                <input type="hidden" name="deduct_status" id="deduct_status" value="">
                                <input type="hidden" name="update_status_deduction" value="1">
                                <input type="hidden" name="client_id" value="<?= $client_id; ?>">
                                <input type="hidden" name="paymnt_id" value="<?= $paymnt_id; ?>">
                                <input type="hidden" name="pay_collec_id" value="<?= $pay_collec_id; ?>">
                            </form>
                        </div>
                        <div class="container" style="margin: 20px auto;">
                            <form action="" name="form1">
                                <div class="col-lg-3">
                                        <?php
                                        if ( in_array($sessionid, $first_approver) && $res_paid_client->collection_approve=='0' ) 
                                        {
                                            ?>
                                            <input type="button" class="btn btn-primary" name="status" value="APPROVE" onclick="Valid_Sub(1);">

                                            <input type="button" class="btn btn-danger" name="status" value="REJECT" onclick="Valid_Sub(2);">
                                            <?php
                                        }

                                        if ( in_array($sessionid, $second_approver) && $res_paid_client->collection_approve=='1' ) 
                                        {
                                            ?>
                                            <input type="button" class="btn btn-primary" name="status" value="APPROVE" onclick="Valid_Sub(3);">

                                            <input type="button" class="btn btn-danger" name="status" value="REJECT" onclick="Valid_Sub(4);">
                                            <?php
                                        }

                                        if ( in_array($sessionid, $third_approver) && $res_paid_client->collection_approve=='3' ) 
                                        {
                                            ?>
                                            <input type="button" class="btn btn-primary" name="status" value="APPROVE" onclick="Valid_Sub(5);">

                                            <input type="button" class="btn btn-danger" name="status" value="REJECT" onclick="Valid_Sub(6);">
                                            <?php
                                        }
                                        ?>
                                </div>
                            </form>
                        </div>
                        <script type="text/javascript">
                            function Valid_Sub(ststus){
                                $('#deduct_status').val(ststus);

                                var msg=$('#msg_vw_page').val();

                                if(msg==""){
                                    alert("Please Give Some Remark...");
                                    return false;
                                }else{
                                    $('#st_upd').submit();
                                }

                                
                            }
                        </script>
                    </div>
                <?php
                }  
            } 
            ?>

            <div class="row" >
                <?php
                $sql1="SELECT * FROM coll_collection_aprv WHERE pay_collec_id='".$pay_collec_id."'";
                $approve_detail = mysqli_query($con,$sql1);
                if( $approve_detail->num_rows>0 )
                {
                ?>
                    <div class="col-lg-12">
                        <legend><h5><b>Approval Details: </b></h5></legend>
                        <table class="table table-bordered table-striped table-hover">
                          <thead style="background: #c3c3c3;">
                            <tr>
                              <th>Action</th>
                              <th>Actions By</th>
                              <th>Actions On</th>
                              <th>Message</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php 
                                while( $fetch_appv_det=mysqli_fetch_object($approve_detail) )
                                { 
                                    $emp_name = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch_appv_det->aprvr_id."' ");
                                    $res_emp_name = mysqli_fetch_object($emp_name); 

                                ?>
                                    <tr>
                                        <td>
                                            <?php
                                              if($fetch_appv_det->aprvr_stg=='1')
                                              { 
                                                $status='Finance Approved';
                                              }

                                              if($fetch_appv_det->aprvr_stg=='2')
                                              {
                                                $status='Finance Rejected';
                                              }

                                              if($fetch_appv_det->aprvr_stg=='3')
                                              { 
                                                $status='Commercial Approved';
                                              }

                                              if($fetch_appv_det->aprvr_stg=='4')
                                              {
                                                $status='Commercial Rejected';
                                              }

                                              if($fetch_appv_det->aprvr_stg=='5')
                                              { 
                                                $status='K.K Approved';
                                              }

                                              if($fetch_appv_det->aprvr_stg=='6')
                                              {
                                                $status='K.K Rejected';
                                              }

                                              echo  '<b>'.$status.'</b>';
                                            ?>
                                        </td>
                                        <td><?php  echo $res_emp_name->fullname; ?></td>
                                        <td><?php  echo date('d-m-Y', strtotime($fetch_appv_det->dt)); ?></td>
                                        <td><?php  echo $fetch_appv_det->msg; ?></td>
                                    </tr>
                                <?php  
                                } 
                            ?>
                          </tbody>
                        </table>
                    </div>
                <?php
                }   
                ?>
            </div>

        </div>

    </body>
</html>

