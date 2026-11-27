
<?php 
require_once('../../config.php'); 
require_once('../../auth.php'); 

$sessionid=$_SESSION['ERP_SESS_ID']; $status_dropdwn = ''; 
$dedmap_list_arr=array();
$i=0; 

/**************************approve process query*******************************/

$head_query = "SELECT hesr.id, hesr.ref_id, hesr.emp_name, hesr.department_id, hesr.dept_head, hesr.hierarchy_level, emp.id AS empid, emp.mstr_ref_id, emp.fullname 
FROM hr_employee_service_register AS hesr ";

$where_fin = "AND emp.status='1' AND hesr.department_id='2' AND hesr.hierarchy_level='1'";
$where_com = "AND emp.status='1' AND hesr.department_id='9' AND hesr.hierarchy_level='1'";

$fin_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_fin." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_fin.") "); // hesr.ref_id = 0 (old employee) hesr.ref_id != 0 (new)

$first_approver = array();
foreach ($fin_head as $key => $fin_approve) 
{
    $first_approver['dept_head'] = $fin_approve['dept_head'];
     $first_approver['fullname'] = $fin_approve['fullname'];
}
// print_r($first_approver);

$comm_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_com." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_com.") ");;

$second_approver = array();
foreach ($comm_head as $key => $comm_approve) 
{
    $second_approver['dept_head'] = $comm_approve['dept_head'];
    $second_approver['fullname'] = $comm_approve['fullname'];
}
// print_r($second_approver);

$third_approver = array("1");
foreach ($third_approver as $key => $final_approve) 
{
    $final_apv =  mysqli_query($con, "SELECT * FROM mstr_emp WHERE id=".$final_approve." " );
    $res_final_apv= mysqli_fetch_object( $final_apv);

    $third_approver['dept_head'] = $final_approve;
    $third_approver['fullname'] = $res_final_apv->fullname;
}

/************************************************************************************/

if ( $_POST['tab_type']=='all' ) 
{

    $paid_client = mysqli_query($con,"SELECT PEC.* 
                        FROM `fin_payment_entry_collection` AS PEC
                        LEFT JOIN `fin_payment_entry` AS fin_PE ON fin_PE.id=PEC.payent_id
                        WHERE fin_PE.pay_approval_stat='2' AND PEC.debtor_typ='12'
                        ORDER BY PEC.id ASC");
}

if ( $_POST['tab_type']=='un_assigned' ) 
{
    $paid_client = mysqli_query($con,"SELECT PEC.* 
                        FROM `fin_payment_entry_collection` AS PEC
                        LEFT JOIN `fin_payment_entry` AS fin_PE ON fin_PE.id=PEC.payent_id  
                        WHERE fin_PE.pay_approval_stat='2' AND PEC.debtor_typ='12' AND PEC.collection_approve='0'
                        ORDER BY PEC.id DESC");
}

if ( $_POST['tab_type']=='pending' ) 
{

    if ( in_array($sessionid, $first_approver) ) 
    {
        $where_sts = " PEC.collection_approve='0' ";
    }

    if ( in_array($sessionid, $second_approver) ) 
    {
        $where_sts = " PEC.collection_approve='1' ";
    }

    if ( in_array($sessionid, $third_approver) ) 
    {
        $where_sts = " PEC.collection_approve='3' ";
    }

    $paid_client = mysqli_query($con,"SELECT PEC.* 
                        FROM `fin_payment_entry_collection` AS PEC
                        LEFT JOIN `fin_payment_entry` AS fin_PE ON fin_PE.id=PEC.payent_id
                        WHERE fin_PE.pay_approval_stat='2' AND PEC.debtor_typ='12' AND ".$where_sts."
                        ORDER BY PEC.id DESC");
}

if ( $_POST['tab_type']=='completed' ) 
{
    $paid_client = mysqli_query($con,"SELECT PEC.* 
                        FROM `fin_payment_entry_collection` AS PEC
                        LEFT JOIN `fin_payment_entry` AS fin_PE ON fin_PE.id=PEC.payent_id
                        WHERE fin_PE.pay_approval_stat='2' AND PEC.debtor_typ='12' AND  PEC.collection_approve='5'
                        ORDER BY PEC.id DESC");
}

if ( $_POST['tab_type']=='reject' ) 
{
    $paid_client = mysqli_query($con,"SELECT PEC.* 
                        FROM `fin_payment_entry_collection` AS PEC
                        LEFT JOIN `fin_payment_entry` AS fin_PE ON fin_PE.id=PEC.payent_id
                        WHERE fin_PE.pay_approval_stat='2' AND PEC.debtor_typ='12' AND  PEC.collection_approve IN ('2','4','6')
                        ORDER BY PEC.id DESC");
}

if($paid_client->num_rows > 0)
{
    while($fetch= mysqli_fetch_object($paid_client) )
    {   
        $all_colection = 0;
        $i++;

        $client_name = mysqli_query($con,"SELECT * FROM `fin_customers` WHERE id='".$fetch->clientnm."' ORDER BY id DESC");
        $res_clntname = mysqli_fetch_object($client_name);

        $client = $res_clntname->companynm;
        $debtor_id = $fetch->debtor_typ;

        $group_subtype = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `id`='".$debtor_id."' ");
        $res_group_subtype = mysqli_fetch_object($group_subtype);
        $qry="SELECT DISTINCT EI_inv_no, EI_invoice_date
                                FROM coll_cmc_billprint_ei
                                WHERE client_id='".$fetch->clientnm."' AND approve_status='7' AND EI_inv_no!='' AND collection_approve='0'";
        $bprint_ei = mysqli_query($con,$qry);
        foreach ($bprint_ei as $key => $value_EI) 
        {
            /*echo "<pre>";print_r($value_EI);*/
            $sql_collect =  mysqli_query($con,"SELECT SUM(cash_rcv) AS cash_recvd FROM coll_cmc_collection WHERE EI_invoice_no='".$value_EI['EI_inv_no']."' AND collection_approve='0'");
            
            foreach ($sql_collect as $key => $val_collect) 
            {
                $all_colection += $val_collect['cash_recvd'];
            }
            //$coll[$i]=$all_colection;
        }

        if ($fetch->collection_approve=='0') 
        {
            $sts="pending to finance dept";
            $color = 'color: maroon;';
        }

        if ($fetch->collection_approve=='1') 
        {
            $sts="pending to commercial dept";
            $color = 'color: maroon;';
        }

        if ($fetch->collection_approve=='2') 
        {
            $sts="rejected by finance dept";
            $color = 'color: red;';
        }

        if ($fetch->collection_approve=='3') 
        {
            $sts="pending to kk";
            $color = 'color: maroon;';
        }

        if ($fetch->collection_approve=='4') 
        {
            $sts="rejected by commercial dept";
            $color = 'color: red;';
        }

        if ($fetch->collection_approve=='5') 
        {
            $sts="approved";
            $color = 'color: green;';
        }

        if ($fetch->collection_approve=='6') 
        {
            $sts="rejected by kk";
            $color = 'color: red;';
        }

        if ($all_colection==$fetch->paid_col_amt) 
        {
            $action_html = '<b style="'.$color.'">'.$sts.'</b> <a href="cmc_ei_deduct_view.php?client_id='.$fetch->clientnm.'&paymnt_id='.$fetch->payent_id.'&pay_collec_id='.$fetch->id.'&tab_type=pending" class="btn btn-primary" >View</a>';

            if ($_POST['tab_type']=='un_assigned') 
            {
                continue;
            }
        }
        else if($fetch->collection_approve=='2' || $fetch->collection_approve=='4'|| $fetch->collection_approve=='6')
        {
            $action_html = '<b style="'.$color.'">'.$sts.'</b> <a href="cmc_ei_deduct_view.php?client_id='.$fetch->clientnm.'&paymnt_id='.$fetch->payent_id.'&pay_collec_id='.$fetch->id.'&tab_type=pending" class="btn btn-primary" >View</a>';
        }
        else if($fetch->collection_approve=='1' || $fetch->collection_approve=='3'|| $fetch->collection_approve=='5')
        {
            $action_html = '<b style="'.$color.'">'.$sts.'</b> <a href="cmc_ei_deduct_view.php?client_id='.$fetch->clientnm.'&paymnt_id='.$fetch->payent_id.'&pay_collec_id='.$fetch->id.'&tab_type=pending" class="btn btn-primary" >View</a>';
            
        }else{
            $action_html = '<button class="btn btn-default" onclick="load_paid_EI(\''.$fetch->clientnm.'\', \''.$fetch->payent_id.'\', \''.$fetch->id.'\');">+</button>';
        }

        $dedmap_list_arr[] = array(
          "cont_num"=>$i,
          "client"=>'<input type="text" class="form-control" id="clnt_name_hid'.$fetch->id.'" value="'.$client.'" readonly>',
          "debtor_type"=>$res_group_subtype->subtypenm,
          "created_date"=>date('d-m-Y',strtotime($fetch->created_date)),
          "paid_col_amt"=>'<input type="text" class="form-control" id="paid_clnt_hid'.$fetch->id.'" value="'.$fetch->paid_col_amt.'" readonly>',
          "action_html"=>$action_html,
        );

    }
}

echo json_encode($dedmap_list_arr);

?>





