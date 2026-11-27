<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../collection/collection_approver.php'); ?>
<?php include('../conditionsformatrix.php'); ?>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">
<?php 
$sessionid=$_SESSION['ERP_SESS_ID'];
?>
<div class ="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="panel tabbed-panel panel-info">
          
                    <div class="panel-body">
                        <div class="tab-content">

                            <div class="col-md-12 table-responsive">
                                <table class="table table-striped table-hover table-bordered tbl" id="Bill_approve_tbl1">
                                    <thead>
                                        <tr>
                                            <th>SL.NO.</th>
                                            <th>DATE</th>
                                            <th>REQ NO</th>
                                            <th>PI INVOICE NO</th>
                                            <th>PI INVOICE DATE</th>
                                            <th>INSTRUMENT DATE</th>
                                            <th>BILL TYPE</th>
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
                                    <?php 
                                    $i=0;

                                    $where_sts = '';
                                    $br='';

                                    if (in_array($sessionid, $first_approver['dept_head']) ) 
                                    {
                                        $br="WHERE";
                                        $where_sts .= "(bl_prnt.approve_status='0' || (bl_prnt.approve_status='7' AND bl_prnt.inv_no IS NULL))";
                                    }

                                    if ( in_array($sessionid, $second_approver['dept_head']) ) 
                                    {
                                        if($where_sts == ''){
                                            $br="WHERE";
                                            $where_sts .= " bl_prnt.approve_status='1' ";
                                        }else{
                                            $br="WHERE(";
                                            $where_sts .= " OR (bl_prnt.approve_status='1')) ";
                                        }
                                    }

                                    if (in_array($sessionid, $third_approver['dept_head']) ) {
                                        if($where_sts == ''){
                                        $br="WHERE";
                                        $where_sts .= " bl_prnt.approve_status='4' ";
                                        }else{
                                            $br="WHERE(";
                                            $where_sts .= " OR (bl_prnt.approve_status='4')) ";
                                        }
                                    }
                                    $result = mysqli_query($con,"SELECT bl_prnt.id,bl_prnt.unique_id,bl_prnt.prprd_by_id,bl_prnt.approve_status,bl_prnt.inv_no,bl_prnt.invoice_date,bl_prnt.billing_from,bl_prnt.dated,bl_prnt.req_no,bl_prnt.ins_date,bl_prnt.bill_type, prj.pname, sub_prj.spname, emp.fullname
                                    FROM prj_billprint AS bl_prnt
                                    LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id
                                    LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id
                                    LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id
                                    $br $where_sts AND bl_prnt.pi_type!='0'
                                    ORDER BY bl_prnt.id DESC");
                                    if($result->num_rows > 0)
                                    {
                                        while($fetch= mysqli_fetch_object( $result) )
                                        {
                                            $i++;
                                            $tot_WS_value = mysqli_query($con,"SELECT SUM(amt_det.igst) AS sum_igst, SUM(amt_det.cgst) AS sum_cgst, SUM(amt_det.sgst) AS sum_sgst, SUM(amt_det.gst_val) AS sum_gst_amt, SUM(amt_det.amount) AS sum_amt_WS 
                                                    FROM prj_amt_details AS amt_det
                                                    LEFT JOIN prj_billprint AS p_bilprnt ON amt_det.unique_id = p_bilprnt.unique_id
                                                    WHERE p_bilprnt.id='".$fetch->id."' AND amt_det.unique_id='".$fetch->unique_id."' ");
                                            $fetch_tot_WS_val = mysqli_fetch_object($tot_WS_value);

                                            $WS_tval = ( $fetch_tot_WS_val->sum_amt_WS!='' )? $fetch_tot_WS_val->sum_amt_WS : 0 ;

                                            $tot_trl_value = mysqli_query($con,"SELECT SUM(amt_det_trl.igst) AS sum_igst, SUM(amt_det_trl.cgst) AS sum_cgst, SUM(amt_det_trl.sgst) AS sum_sgst, SUM(amt_det_trl.gst_val) AS sum_gst_amt, SUM(amt_det_trl.amount) AS sum_amt_trl 
                                                    FROM prj_amt_trial_details AS amt_det_trl
                                                    LEFT JOIN prj_billprint AS p_bilprnt ON amt_det_trl.unique_id = p_bilprnt.unique_id
                                                    WHERE p_bilprnt.id='".$fetch->id."' AND amt_det_trl.unique_id='".$fetch->unique_id."' ");
                                            $fetch_tot_trl_val = mysqli_fetch_object($tot_trl_value);

                                            $Trial_tval = ( $fetch_tot_trl_val->sum_amt_trl!='' )? $fetch_tot_trl_val->sum_amt_trl : 0 ;
                                           
                                            $total_val = $WS_tval + $Trial_tval;

                                            $createdby = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch->prprd_by_id."' ");
                                            $res_createdby = mysqli_fetch_object($createdby);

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

                                            if( $fetch->approve_status == '7' && $fetch->inv_no != '')
                                            {
                                              $status = "<b style='color:green;'>Approved</b>";
                                            }

                                            if( $fetch->approve_status == '7' && $fetch->inv_no == '' )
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

                                            $invoice_dt = ($fetch->invoice_date!='0000-00-00') ? date('d-m-Y',strtotime($fetch->invoice_date)) : '';
                                            ?>
                                            <tr>
                                                <td><?= $i ?></td>
                                                <td><?= $fetch->dated ?></td>
                                                <td><?= $fetch->req_no ?></td>
                                                <td><?= $fetch->inv_no ?></td>
                                                <td><?= $invoice_dt ?></td>
                                                <td><?= $fetch->ins_date ?></td>
                                                <td><?= $fetch->bill_type ?></td>
                                                <td><?= number_format($total_val,2) ?></td>
                                                <td><?= $fetch->pname ?></td>
                                                <td><?= $fetch->spname ?></td>
                                                <td><?= $fetch->fullname ?></td>
                                                <td><?= $res_createdby->fullname  ?></td>
                                                <td><?= $status ?></td>
                                                <td>
                                                    
                                                    <?php 
                                                    if ( in_array($sessionid, $first_approver['dept_head']) && $fetch->approve_status == '7' && $fetch->inv_no=='' )
                                                    {
                                                        ?>
                                                        <a href="../collection/direct_pi_view.php?view_id=<?= $fetch->id ?>&unique_id=<?= $fetch->unique_id ?>&tabtype=invoice_bill" target="_blank" class="btn btn-warning">Update Invoice</a>
                                                        <?php
                                                    }else{
                                                    ?>
                                                    <a href="../collection/direct_pi_view.php?view_id=<?= $fetch->id ?>&unique_id=<?= $fetch->unique_id ?>&tabtype=pending_bill" target="blank" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    <?php
                                                    }
                                                    ?>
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
    $('#Bill_approve_tbl1').DataTable({

      "pagingType": "simple_numbers",

    });

</script>
