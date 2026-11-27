<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../collection/collection_approver.php'); ?>
<?php include('../conditionsformatrix.php'); ?>

<?php 
$sessionid=$_SESSION['ERP_SESS_ID'];
?>
<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">

<div class ="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="panel tabbed-panel panel-info">
          
                    <div class="panel-body">
                        <div class="tab-content">

                            <div class="col-md-12 table-responsive">
                                <table class="table table-striped table-hover table-bordered tbl" id="Bill_approve_tbl">
                                    <thead>
                                        <tr>
                                            <th>SL.NO.</th>
                                            <th>PROJ</th>
                                            <th>SUB PROJ</th>
                                            <th>CLIENT</th>
                                            <th>BILLING FROM</th>
                                            <th>BILL PRINT TYPE</th>
                                            <th>EI INVOICE NO</th>
                                            <th>EI INVOICE DATE</th>
                                            <th>TOTAL VALUE</th>
                                            <th>CREATED DATE</th>
                                            <th>COLLEXE</th>
                                            <th>CREATED BY</th>
                                            <th>STATUS</th>
                                            <th>OPERATION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                    $i=0;

                                    $where_sts = '';

                                    if ( in_array($sessionid, $first_approver['dept_head']) ) {

                                        $where_sts .= "WHERE ei_type!='0' AND approve_status='0' || (approve_status='7' AND EI_inv_no IS NULL) ";

                                    }



                                    if ( in_array($sessionid, $second_approver['dept_head']) ) {

                                        if($where_sts == ''){
                                            $where_sts .= "WHERE bl_prnt.ei_type!='0' AND bl_prnt.approve_status='1'";
                                        }else{
                                            $where_sts .= " OR (bl_prnt.approve_status='1')";
                                        }

                                    }



                                    if ( in_array($sessionid, $third_approver['dept_head']) ) {

                                        if($where_sts == ''){
                                            $where_sts .= "WHERE bl_prnt.ei_type!='0' AND bl_prnt.approve_status='4'";
                                        }else{
                                            $where_sts .= " OR (bl_prnt.approve_status='4')";
                                        }

                                    }
                                   
                                    $result = mysqli_query($con,"SELECT bl_prnt.id,bl_prnt.billprint_type,bl_prnt.client_id,bl_prnt.prprd_by_id,bl_prnt.approve_status,bl_prnt.EI_inv_no,bl_prnt.EI_invoice_date,bl_prnt.billing_from,bl_prnt.created_date,bl_prnt.tot_EI_amnt, prj.pname, sub_prj.spname, emp.fullname
                                    FROM prj_billprint_ei AS bl_prnt
                                    LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id
                                    LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id
                                    LEFT JOIN mstr_emp AS emp ON bl_prnt.prprd_by_id = emp.id ".$where_sts." ORDER BY bl_prnt.id DESC");

                                    if($result->num_rows > 0)
                                    {
                                        while($fetch= mysqli_fetch_object( $result) )
                                        {
                                            $i++;

                                            $sql_ei_dtl = mysqli_query($con,"SELECT id,unique_id,collection_exe,req_no,ins_date,bill_type FROM prj_billprint_ei_dtl WHERE ei_id='".$fetch->id."' LIMIT 0,1");
                                            $sql_sum_dtl = mysqli_query($con,"SELECT SUM(EI_rcvd_amt) AS sum_rcv_amt,SUM(EI_deduct_amt) AS EIdeduct_amt FROM prj_billprint_ei_dtl WHERE ei_id='".$fetch->id."'");
                                            
                                            $fetch_ei_dtl = mysqli_fetch_object($sql_ei_dtl);

                                            if($fetch_ei_dtl->bill_type=="PI"){
                                                $fetch_sum_ei = mysqli_fetch_object($sql_sum_dtl);
                                                $total_rcv = $fetch_sum_ei->sum_rcv_amt; 
                                                $total_deduct = $fetch_sum_ei->EIdeduct_amt; 
                                                $total_val = $total_rcv+$total_deduct;
                                            }else{
                                                $total_val = $fetch->tot_EI_amnt; 
                                            }

                                            $collection_exe = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch_ei_dtl->collection_exe."' ");
                                            $res_collection_exe = mysqli_fetch_object($collection_exe);
                                            $collexe=$res_collection_exe->fullname;

                                            $clients=mysqli_query($con,"SELECT id,companynm FROM `fin_customers` WHERE id='".$fetch->client_id."' "); 
                                            $res_clients = mysqli_fetch_object($clients);

                                            $billing_from=mysqli_query($con,"SELECT id, sname FROM `prj_state` WHERE id='".$fetch->billing_from."' "); 
                                            $res_bill_from = mysqli_fetch_object($billing_from);

                                            $client_name = $res_clients->companynm;
                                            $bill_from = $res_bill_from->sname;
                                            
                                            if( $fetch->approve_status == '0' )
                                            {
                                              $first_name=get_firstappr_name($first_approver['fullname']);
                                              $status = "<b style='color:maroon;'>Pending to ".$first_name."</b>";
                                            }

                                            if( $fetch->approve_status == '1' )
                                            {
                                              $second_name=get_secondappr_name($second_approver['fullname']);
                                              $status = "<b style='color:maroon;'>Pending to ".$second_name."</b>"; //finance approve
                                            }

                                            if( $fetch->approve_status == '2' )
                                            {
                                              $first_name=get_firstappr_name($first_approver['fullname']);
                                              $status = "<b style='color:orange;'>Recheck by ".$first_name."</b>";
                                            }
                                            if( $fetch->approve_status == '3' )
                                            {
                                              $first_name=get_firstappr_name($first_approver['fullname']);
                                              $status = "<b style='color:red;'>Rejected by ".$first_name."</b>";
                                            }

                                            if( $fetch->approve_status == '4' )
                                            {   
                                              
                                              $final_name=get_finalappr_name($third_approver['fullname']);
                                              $status = "<b style='color:maroon;'>Pending to ".$final_name."</b>"; 
                                            }

                                            if( $fetch->approve_status == '5' )
                                            {
                                              $second_name=get_secondappr_name($second_approver['fullname']);
                                              $status = "<b style='color:orange;'>Recheck by ".$second_name."</b>";
                                            }

                                            if( $fetch->approve_status == '6' )
                                            {
                                              $second_name=get_secondappr_name($second_approver['fullname']);
                                              $status = "<b style='color:red;'>Rejected by ".$second_name."</b>";
                                            }

                                            if( $fetch->approve_status == '7' && $fetch->EI_inv_no != '')
                                            {
                                              $status = "<b style='color:green;'>Approved</b>";
                                            }

                                            if( $fetch->approve_status == '7' && $fetch->EI_inv_no == '' )
                                            {
                                              $pending_bill="invoice_bill";
                                              $first_name=get_firstappr_name($first_approver['fullname']);
                                              $status = "<b style='color:red;'>Pending to ".$first_name." (for PI Invoice)</b>";
                                            }

                                            if( $fetch->approve_status == '8' )
                                            {
                                              $final_name=get_finalappr_name($third_approver['fullname']);
                                              $status = "<b style='color:orange;'>Recheck by ".$final_name."</b>";
                                            }

                                            if( $fetch->approve_status == '9' )
                                            {
                                              $final_name=get_finalappr_name($third_approver['fullname']);
                                              $status = "<b style='color:red;'>Rejected by ".$final_name."</b>";
                                            }

                                            $invoice_dt = ($fetch->EI_invoice_date!='0000-00-00') ? date('d-m-Y',strtotime($fetch->EI_invoice_date)) : '';
                                            if($fetch->billprint_type==1){
                                                $billprint_type="Internal";
                                            }else{
                                                $billprint_type="Normal";
                                            }
                                            if($fetch->EI_invoice_date!=0000-00-00){
                                                $EI_invoice_date=date('d-m-Y', strtotime($fetch->EI_invoice_date));
                                            }else{
                                                $EI_invoice_date="";
                                            }
                                            ?>
                                            <tr>
                                                <td><?= $i ?></td>
                                                <td><?= $fetch->pname ?></td>
                                                <td><?= $fetch->spname ?></td>
                                                <td><?= $client_name ?></td>
                                                <td><?= $bill_from ?></td>
                                                <td><?= $billprint_type ?></td>
                                                <td><?= $fetch->EI_inv_no ?></td>
                                                <td><?= $EI_invoice_date ?></td>
                                                <td><?= number_format($total_val,2) ?></td>
                                                <td><?= date('d-m-Y', strtotime($fetch->created_date)) ?></td>
                                                <td><?= $collexe ?></td> 
                                                <td><?= $fetch->fullname ?></td>                                            
                                                <td><?= $status ?></td>
                                                <td>
                                                    <?php if($fetch->approve_status == '7' && $fetch->EI_inv_no == '') {?>
                                                    <a href="../collection/direct_ei_view.php?view_id=<?= $fetch->id ?>&tabtype=invoice_bill" target="blank" class="btn btn-warning">Update Invoice</a>
                                                    <?php }else{?>
                                                    <a href="../collection/direct_ei_view.php?view_id=<?= $fetch->id ?>&tabtype=pending_bill" target="blank" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                   <?php }?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>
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

<script type="text/javascript">

    //Pagination numbers
    $('#Bill_approve_tbl').DataTable({

      "pagingType": "simple_numbers",

    });

</script>
