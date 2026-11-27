<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../collection/collection_approver.php'); ?>
<?php include_once('../conditionsformatrix.php'); ?>

<?php 
$sessionid=$_SESSION['ERP_SESS_ID']; 
/**************************approve process query*******************************/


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
                                    <?php 
                                    if ( in_array($sessionid, $first_approver['dept_head']) ) 
                                    {
                                        $where_sts = " PEC.collection_approve='0' AND PEC.coll_appr_sts='1' ";
                                    }

                                    if ( in_array($sessionid, $second_approver['dept_head']) ) 
                                    {
                                        $where_sts = " PEC.collection_approve='1' AND PEC.coll_appr_sts='1' ";
                                    }

                                    if ( in_array($sessionid, $third_approver['dept_head']) ) 
                                    {
                                        $where_sts = " PEC.collection_approve='4' AND PEC.coll_appr_sts='1' ";
                                    }

                                    $paid_client = mysqli_query($con,"SELECT PEC.* 
                                                        FROM `fin_payment_entry_collection` AS PEC
                                                        LEFT JOIN `fin_payment_entry` AS fin_PE ON fin_PE.id=PEC.payent_id
                                                        WHERE fin_PE.pay_approval_stat='2' AND PEC.debtor_typ='12' AND ".$where_sts."
                                                        ORDER BY PEC.id DESC");
                                    if($paid_client->num_rows > 0)
                                    {


                                        while($fetch= mysqli_fetch_object($paid_client) )
                                        {   


                                            $all_colection = 0;
                                            $all_deduction = 0;
                                            $all_invoice = 0;

                                            $i++;

                                            $client_name = mysqli_query($con,"SELECT * FROM `fin_customers` WHERE id='".$fetch->clientnm."' ORDER BY id DESC");
                                            $res_clntname = mysqli_fetch_object($client_name);

                                            $client = $res_clntname->companynm;
                                            $debtor_id = $fetch->debtor_typ;

                                            $group_subtype = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `id`='".$debtor_id."' ");
                                            $res_group_subtype = mysqli_fetch_object($group_subtype);
                                            $qry="SELECT DISTINCT EI_inv_no, EI_invoice_date, type FROM coll_cmc_billprint_ei WHERE client_id='".$fetch->clientnm."' AND approve_status='7' AND EI_inv_no!='' AND collection_approve='0' UNION SELECT DISTINCT EI_inv_no, EI_invoice_date, type FROM prj_billprint_ei WHERE client_id='".$fetch->clientnm."' AND approve_status='7' AND EI_inv_no!='' AND collection_approve='0'";
                                            $bprint_ei = mysqli_query($con,$qry);
                                            foreach ($bprint_ei as $key => $value_EI) 
                                            {

                                                /*echo "<pre>";print_r($value_EI);*/
                                                $sql_collect =  mysqli_query($con,"SELECT SUM(cash_rcv) AS cash_recvd,SUM(deduction) AS cash_deduction FROM coll_collection WHERE EI_invoice_no='".$value_EI['EI_inv_no']."' AND collection_approve='0' AND type='".$value_EI['type']."' AND payment_id='".$fetch->payent_id."' AND pay_collec_id='".$fetch->id."'");
                                                
                                                foreach ($sql_collect as $key => $val_collect) 
                                                {
                                                    $all_colection += $val_collect['cash_recvd'];
                                                    $all_deduction += $val_collect['cash_deduction'];
                                                    
                                                }

                                                $sql_collect1 =  mysqli_query($con,"SELECT * FROM coll_collection WHERE EI_invoice_no='".$value_EI['EI_inv_no']."' AND collection_approve='0' AND type='".$value_EI['type']."' AND payment_id='".$fetch->payent_id."' AND pay_collec_id='".$fetch->id."' limit 0,1");
                                                
                                                if(mysqli_num_rows($sql_collect1)>0){
                                                    $r = mysqli_fetch_object($sql_collect1);
                                                    $all_invoice+=$r->invoice_amount;
                                                }

                                            
                                            //$coll[$i]=$all_colection;
                                            }
                                            $all_collection=$all_colection+$all_deduction;

                                            if ($fetch->collection_approve=='0') 
                                            {
                                                $first_name=get_firstappr_name($first_approver['fullname']);
                                                $sts="pending to ".$first_name;
                                                $color = 'color: maroon;';
                                            }

                                            if ($fetch->collection_approve=='1') 
                                            {
                                                $second_name=get_secondappr_name($second_approver['fullname']);
                                                $sts="pending to ".$second_name;
                                                $color = 'color: maroon;';
                                            }

                                            if ($fetch->collection_approve=='3') 
                                            {
                                                $final_name=get_finalappr_name($third_approver['fullname']);
                                                $sts="pending to ".$final_name;
                                                $color = 'color: maroon;';
                                            }

                                            if ($all_colection==$fetch->paid_col_amt) 
                                            {
                                                $uassigned_amount=0;
                                                $action_html = '<b style="'.$color.'">'.$sts.'</b> <a href="../collection/all_ei_deduct_view.php?client_id='.$fetch->clientnm.'&paymnt_id='.$fetch->payent_id.'&pay_collec_id='.$fetch->id.'&tab_type=pending" class="btn btn-primary" >View</a>';                                                
                                            }
                                            else if($fetch->collection_approve=='2' || $fetch->collection_approve=='4'|| $fetch->collection_approve=='6')
                                            {
                                                $uassigned_amount=0;
                                                $action_html = '<b style="'.$color.'">'.$sts.'</b> <a href="../collection/all_ei_deduct_view.php?client_id='.$fetch->clientnm.'&paymnt_id='.$fetch->payent_id.'&pay_collec_id='.$fetch->id.'&tab_type=pending" class="btn btn-primary" >View</a>';
                                            }
                                            else if($fetch->collection_approve=='1' || $fetch->collection_approve=='3'|| $fetch->collection_approve=='5')
                                            {
                                                $uassigned_amount=0;
                                                $action_html = '<b style="'.$color.'">'.$sts.'</b> <a href="../collection/all_ei_deduct_view.php?client_id='.$fetch->clientnm.'&paymnt_id='.$fetch->payent_id.'&pay_collec_id='.$fetch->id.'&tab_type=pending" class="btn btn-primary" >View</a>';
                                                
                                            }else{

                                                $uassigned_amount=$fetch->paid_col_amt-$all_colection;

                                                $action_html = '<button class="btn btn-default" onclick="load_paid_EI(\''.$fetch->clientnm.'\', \''.$fetch->payent_id.'\', \''.$fetch->id.'\');">+</button>';
                                            }
                                            
                                            $uass_amount=number_format((float)$uassigned_amount, 2, '.', '');
                                            
                                            ?>
                                            <tr>
                                                <td><?= $i ?></td>
                                                <td>
                                                    <input type="text" class="form-control" id="clnt_name_hid<?= $fetch->id ?>" value="<?= $client ?>" readonly>
                                                </td>
                                                <td><?= $res_group_subtype->subtypenm ?></td>
                                                <td><?= date('d-m-Y',strtotime($fetch->created_date)) ?></td>
                                                <td>
                                                    <input type="text" class="form-control" id="paid_clnt_hid<?= $fetch->id ?>" value="<?= $fetch->paid_col_amt ?>" readonly>
                                                </td>
                                                <td><?= $uass_amount ?></td>
                                                <td><?= $action_html ?></td>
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

function load_paid_EI(client_val, payent_id, pay_collec_id)
{
    let client_name = $('#clnt_name_hid'+pay_collec_id).val();
    let paid_val = $('#paid_clnt_hid'+pay_collec_id).val();

    $.ajax({
        url:'<?php echo SITE_URL; ?>/basic/approvals/collection/all_load_paid_EI_detl.php',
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

