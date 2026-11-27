<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if( isset($_POST['client_val']) )
{
    $i=0; $tot_colection = 0;
	$client_id = $_POST['client_val'];
    $paymnt_id = $_POST['payent_id'];
    $pay_collec_id = $_POST['pay_collec_id'];
    $paid_val = (float)$_POST['paid_val'];

	$bprint_ei = mysqli_query($con,"SELECT DISTINCT bpr_ei.EI_inv_no, bpr_ei.EI_invoice_date, prj.pname, subprj.spname
                FROM prj_billprint_ei AS bpr_ei
                LEFT JOIN prj_project AS prj ON bpr_ei.project_id = prj.id
                LEFT JOIN prj_subproject AS subprj ON bpr_ei.sp_id = subprj.id
                WHERE bpr_ei.client_id='".$client_id."' AND bpr_ei.approve_status='7'  ");

	if($bprint_ei->num_rows > 0)
    {
        while( $fetch_EI = mysqli_fetch_object($bprint_ei) )
        {
            $i++;

            $sql_collect =  mysqli_query($con,"SELECT cash_rcv FROM coll_collection WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' ");
            foreach ($sql_collect as $key => $collect_amt) 
            {
                $tot_colection += $collect_amt['cash_rcv'];
            }
            ?>
            <tr>
                <td>
                    <label class="checkbox-inline">
                        <input type="checkbox" id="check_deduct<?= $i ?>" value="<?= $i ?>" onclick="enable_deduct_link('<?= $i ?>');"> <?= $i ?>
                    </label>
                </td>
                <td><?= $fetch_EI->pname ?></td>
                <td><?= $fetch_EI->spname ?></td>
                <td><?= $fetch_EI->EI_inv_no ?></td>
                <td><?= $fetch_EI->EI_invoice_date ?></td>
                <td>
                    <?php 
                    //for work supply total EI amount 
                    $EI_inv_WS = mysqli_query($con,"SELECT bpr_ei.id AS bpr_ei_ID, bpr_ei.unique_id, amt_ei.*
                        FROM prj_billprint_ei AS bpr_ei
                        RIGHT JOIN prj_amt_details_ei AS amt_ei ON bpr_ei.unique_id = amt_ei.unique_id
                        WHERE bpr_ei.EI_inv_no='".$fetch_EI->EI_inv_no."' AND bpr_ei.approve_status='7' ");

                    $EI_WSamt = $EI_trlamt = 0;

                    foreach ($EI_inv_WS as $key => $EI_inv_WSval) 
                    {
                        // echo "<pre>";
                        // print_r($EI_inv_val);
                        $EI_WSamt += $EI_inv_WSval['amount'];
                    }

                    //for trial run total EI amount 
                    $EI_inv_trl = mysqli_query($con,"SELECT bpr_ei.id AS bpr_ei_ID, bpr_ei.unique_id, trlamt_ei.*
                        FROM prj_billprint_ei AS bpr_ei
                        RIGHT JOIN prj_amt_trial_details_ei AS trlamt_ei ON bpr_ei.unique_id = trlamt_ei.unique_id
                        WHERE bpr_ei.EI_inv_no='".$fetch_EI->EI_inv_no."' AND bpr_ei.approve_status='7' ");

                    foreach ($EI_inv_trl as $key => $EI_inv_Trlval) 
                    {
                        // echo "<pre>";
                        // print_r($EI_inv_Trlval);
                        $EI_trlamt += $EI_inv_Trlval['amount'];
                    }

                    echo $EI_WSamt+$EI_trlamt;
                    ?>
                </td>
                <td>
                    <?php 
                    $tot_rcvd = 0; $tot_deduct = 0;

                    //for received amount (first check in PI table to know direct EI or not)
                   $EI_rcvd_amt = mysqli_query($con,"SELECT bpr_ei.*, bpr.unique_id
                        FROM prj_billprint_ei AS bpr_ei
                        RIGHT JOIN prj_billprint AS bpr ON bpr_ei.unique_id = bpr.unique_id
                        WHERE bpr_ei.EI_inv_no='".$fetch_EI->EI_inv_no."' AND bpr_ei.approve_status='7' ");

                    if ( $EI_rcvd_amt->num_rows>0 ) 
                    {
                        foreach ( $EI_rcvd_amt as $key => $rcvd_val ) 
                        {
                            // echo "<pre>";
                            // print_r($rcvd_val);
                            $tot_rcvd += $rcvd_val['rcvd_amt'];
                            $tot_deduct += $rcvd_val['deduct_amt'];
                        }
                    }
                    else
                    { 
                        //if EI is direct (not present in PI)
                        $sql_collect = mysqli_query($con,"SELECT cash_rcv, deduction FROM coll_collection WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' ");
                        foreach ( $sql_collect as $key => $tot_collect ) 
                        {
                            // echo "<pre>";
                            // print_r($tot_collect);
                            $tot_rcvd += $tot_collect['cash_rcv'];
                            $tot_deduct += $tot_collect['deduction'];
                        }
                    }
                    echo $total_rcvd = number_format((float)$tot_rcvd, 2, '.', '');
                    ?>
                </td>
                <td>
                    <?= $tot_deduct; ?>
                </td>
                <td>
                    <?php

                    $EI_collect =  mysqli_query($con,"SELECT SUM(cash_rcv) AS tot_cashrcv_EI FROM coll_collection WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' ");
                    $res_collect_EI = mysqli_fetch_object($EI_collect);

                    $tot_cashrcv_EI = $res_collect_EI->tot_cashrcv_EI;

                    if ( $EI_rcvd_amt->num_rows>0 ) 
                    {
                        if ( $tot_cashrcv_EI == $total_rcvd ) 
                        {
                            echo "pending amount 0";
                        }
                        else
                        {
                            ?>
                            <a href="collection.php?ei_inv_no=<?= $fetch_EI->EI_inv_no ?>&paymnt_id=<?= $paymnt_id?>&pay_collec_id=<?= $pay_collec_id ?>" target="_blank" class="btn btn-danger" id="link_id<?= $i ?>" disabled>Deduct Mapping</a>
                            <?php
                        }
                    }
                    else
                    {
                        if ( $tot_colection == $paid_val ) 
                        {
                            echo "pending amount 0";
                        }
                        else
                        {
                            ?>
                            <a href="collection.php?ei_inv_no=<?= $fetch_EI->EI_inv_no ?>&paymnt_id=<?= $paymnt_id?>&pay_collec_id=<?= $pay_collec_id ?>" target="_blank" class="btn btn-danger" id="link_id<?= $i ?>" disabled>Deduct Mapping</a>
                            <?php
                        }
                    }
                    ?>
                </td>
            </tr>
            <?php
        }
        ?>
        <tr>
            <td colspan="6" style="font-weight: bold;text-align: right;">Total Collect:</td>
            <td colspan="2">
                <?= number_format((float)$tot_colection, 2, '.', ''); ?>
            </td>
        </tr>
        <?php
    }
    else
    {
    	?>
        <tr>
            <td colspan="9" style="color: red;font-weight: bold;">NO DATA FOUND</td>
        </tr>
        <?php
    }

}
?>
<script type="text/javascript">
    function enable_deduct_link(i)
    {
        if ( $('#check_deduct'+i).is(':checked') ) 
        {
            $('#link_id'+i).removeAttr("disabled");
        } 
        else 
        {
            $('#link_id'+i).attr("disabled","disabled");
        } 
    }
</script>
