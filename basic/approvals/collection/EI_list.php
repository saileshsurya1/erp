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
                                    <?php 
                                    $where_sts = ''; $i=0;

                                    if ( in_array($sessionid, $first_approver['dept_head']) ) 
                                    {
                                        $where_sts .="WHERE ei_type='0' AND (bl_prnt.approve_status='0' || (bl_prnt.approve_status='7' AND bl_prnt.EI_inv_no='')) ";
                                    }

                                    if ( in_array($sessionid, $second_approver['dept_head']) ) 
                                    {   
                                      if($where_sts==''){
                                        $where_sts .= "WHERE ei_type='0' AND bl_prnt.approve_status='1' "; 
                                      }else{
                                        $where_sts .= "OR bl_prnt.approve_status='1' ";
                                      }                                       
                                    }

                                    if ( in_array($sessionid, $third_approver['dept_head']) ) 
                                    {
                                      if($where_sts==''){
                                        $where_sts .= "WHERE ei_type='0' AND bl_prnt.approve_status='4' "; 
                                      }else{
                                        $where_sts .= "OR bl_prnt.approve_status='4' ";
                                      }  
                                    }
                                   
                                    $result = mysqli_query($con,"SELECT bl_prnt.id,bl_prnt.billprint_type,bl_prnt.client_id,bl_prnt.prprd_by_id,bl_prnt.approve_status,bl_prnt.EI_inv_no,bl_prnt.EI_invoice_date,bl_prnt.created_date,bl_prnt.tot_EI_amnt,bl_prnt.billing_from, prj.pname, sub_prj.spname, emp.fullname
                                    FROM prj_billprint_ei AS bl_prnt
                                    LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id
                                    LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id
                                    LEFT JOIN mstr_emp AS emp ON bl_prnt.prprd_by_id = emp.id ".$where_sts." ORDER BY bl_prnt.id DESC");

                                    if($result->num_rows > 0)
                                    {
                                        while($fetch= mysqli_fetch_object( $result) )
                                        {
                                            $i++;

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
                                            ?>
                                            <tr>
                                                <td><?= $i ?></td>
                                                <td><?= $fetch->pname ?></td>
                                                <td><?= $fetch->spname ?></td>
                                                <td><?= $client_name ?></td>
                                                <td><?= $bill_from ?></td>
                                                <td><?= $fetch->EI_inv_no ?></td>
                                                <td><?= $fetch->EI_invoice_date ?></td>
                                                <td><?= number_format($fetch->tot_EI_amnt,2) ?></td>
                                                <td><?= date('d-m-Y', strtotime($fetch->created_date)) ?></td>
                                                <td><?= $fetch->fullname ?></td>                                            
                                                <td><?= $status ?></td>
                                                <td>
                                                    <?php if($fetch->approve_status == '7' && $fetch->EI_inv_no == '') {?>
                                                    <a href="../collection/EI_view.php?view_id=<?= $fetch->id ?>&tabtype=invoice_bill" target="blank" class="btn btn-warning">Update Invoice</a>
                                                    <?php }else{?>
                                                    <a href="../collection/EI_view.php?view_id=<?= $fetch->id ?>&tabtype=3" target="blank" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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
