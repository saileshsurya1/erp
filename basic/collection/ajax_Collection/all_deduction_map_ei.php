
<?php 
require_once('../../config.php'); 
require_once('../../auth.php'); 
require_once('../pmnt_assign_approver.php');

$sessionid=$_SESSION['ERP_SESS_ID']; $status_dropdwn = ''; 
$dedmap_list_arr=array();
$i=0; 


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

    if ( in_array($sessionid, $first_approver['dept_head']) ) 
    {
        $where_sts = " PEC.collection_approve='0' ";
    }

    if ( in_array($sessionid, $second_approver['dept_head']) ) 
    {
        $where_sts = " PEC.collection_approve='1' ";
    }

    if ( in_array($sessionid, $third_approver['dept_head']) ) 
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
                        WHERE fin_PE.pay_approval_stat='2' AND PEC.debtor_typ='12' AND  PEC.collection_approve IN ('3','6','9')
                        ORDER BY PEC.id DESC");
}

if($paid_client->num_rows > 0)
{
    while($fetch= mysqli_fetch_object($paid_client) )
    {   
        $all_colection = 0;
        $all_deduction = 0;
        $all_invoice = 0;

        $all_colection_temp = 0;
        $all_deduction_temp = 0;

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

                $sql_collect_temp =  mysqli_query($con,"SELECT SUM(cash_rcv) AS cash_recvd,SUM(deduction) AS cash_deduction FROM coll_collection_temp WHERE EI_invoice_no='".$value_EI['EI_inv_no']."' AND collection_approve='0' AND type='".$value_EI['type']."' AND payment_id='".$fetch->payent_id."' AND pay_collec_id='".$fetch->id."'");
                
                foreach ($sql_collect_temp as $key => $val_collect_temp) 
                {
                    $all_colection_temp += $val_collect_temp['cash_recvd'];
                    $all_deduction_temp += $val_collect_temp['cash_deduction'];
                    
                }

            $sql_collect1 =  mysqli_query($con,"SELECT * FROM coll_collection WHERE EI_invoice_no='".$value_EI['EI_inv_no']."' AND collection_approve='0' AND type='".$value_EI['type']."' AND payment_id='".$fetch->payent_id."' AND pay_collec_id='".$fetch->id."' limit 0,1");
            
            if(mysqli_num_rows($sql_collect1)>0){
                $r = mysqli_fetch_object($sql_collect1);
                $all_invoice+=$r->invoice_amount;
            }

        
        //$coll[$i]=$all_colection;
        }

        $coll_sql = mysqli_query($con,"SELECT * FROM coll_collection WHERE pay_collec_id='".$fetch->id."' GROUP BY pay_collec_id");
        if(mysqli_num_rows($coll_sql)>0){
            $coll_fetch=mysqli_fetch_object($coll_sql);
            $created_by=$coll_fetch->created_by;
        }else{
            $created_by="";
        }

        $coll_sql_temp = mysqli_query($con,"SELECT * FROM coll_collection_temp WHERE pay_collec_id='".$fetch->id."' GROUP BY pay_collec_id");
        if(mysqli_num_rows($coll_sql_temp)>0){
            $coll_fetch_temp=mysqli_fetch_object($coll_sql_temp);
            $created_by_temp=$coll_fetch_temp->created_by;
        }else{
            $created_by_temp="";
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

        if ($fetch->collection_approve=='2') 
        {
            $first_name=get_firstappr_name($first_approver['fullname']);
            $sts="Rechecked by".$first_name;
            $color = 'color: orange;';
        }

        if ($fetch->collection_approve=='3') 
        {
            $first_name=get_firstappr_name($first_approver['fullname']);
            $sts="rejected by ".$first_name;
            $color = 'color: red;';
        }

        if ($fetch->collection_approve=='4') 
        {
            $final_name=get_finalappr_name($third_approver['fullname']);
            $sts="pending to ".$final_name;
            $color = 'color: maroon;';
        }

        if ($fetch->collection_approve=='5') 
        {
            $second_name=get_secondappr_name($second_approver['fullname']);
            $sts="Rechecked by".$second_name;
            $color = 'color: orange;';
        }

        if ($fetch->collection_approve=='6') 
        {
            $second_name=get_secondappr_name($second_approver['fullname']);
            $sts="rejected by ".$second_name;
            $color = 'color: red;';
        }

        if ($fetch->collection_approve=='7') 
        {
            $sts="approved";
            $color = 'color: green;';
        }

        if ($fetch->collection_approve=='8') 
        {
            $final_name=get_finalappr_name($third_approver['fullname']);
            $sts="Rechecked by".$final_name;
            $color = 'color: orange;';
        }

        if ($fetch->collection_approve=='9') 
        {
            $final_name=get_finalappr_name($third_approver['fullname']);
            $sts="rejected by ".$final_name;
            $color = 'color: red;';
        }

        if ($all_colection==$fetch->paid_col_amt) 
        {
            $uassigned_amount=0;
            $action_html = '<b style="'.$color.'">'.$sts.'</b>';
            $action_html1="";
            /* <a href="all_ei_deduct_view.php?client_id='.$fetch->clientnm.'&paymnt_id='.$fetch->payent_id.'&pay_collec_id='.$fetch->id.'&tab_type=pending" class="btn btn-primary" >View</a>';*/

            if ($_POST['tab_type']=='un_assigned') 
            {
                continue;
            }
        }
        else if($fetch->collection_approve=='3' || $fetch->collection_approve=='6'|| $fetch->collection_approve=='9')
        {   
            $uassigned_amount=0;
            $action_html = '<b style="'.$color.'">'.$sts.'</b>';
            $action_html1="";
            /* <a href="all_ei_deduct_view.php?client_id='.$fetch->clientnm.'&paymnt_id='.$fetch->payent_id.'&pay_collec_id='.$fetch->id.'&tab_type=pending" class="btn btn-primary" >View</a>';*/
        }
        else if($fetch->collection_approve=='1' || $fetch->collection_approve=='4'|| $fetch->collection_approve=='7')
        {
            $uassigned_amount=0;
            $action_html = '<b style="'.$color.'">'.$sts.'</b>'; 
            $action_html1="";
            /*<a href="all_ei_deduct_view.php?client_id='.$fetch->clientnm.'&paymnt_id='.$fetch->payent_id.'&pay_collec_id='.$fetch->id.'&tab_type=pending" class="btn btn-primary" >View</a>';*/
        }else if($fetch->collection_approve=='2' || $fetch->collection_approve=='5'|| $fetch->collection_approve=='8')
        {   
            $uassigned_amount=0;
            $action_html = '<b style="'.$color.'">'.$sts.'</b>';
            
            if($created_by_temp==$sessionid){
            $action_html1 = '<br><a href="all_ei_detls_deduct_map.php?client_id='.$fetch->clientnm.'&paymnt_id='.$fetch->payent_id.'&paid_val='.$fetch->paid_col_amt.'&pay_collec_id='.$fetch->id.'" class="btn btn-default" >+</a>';
            }else{
            $action_html1 = "";  
            }
        }else{

            
            // $uassigned_amount=$fetch->paid_col_amt-$all_colection_temp;
            // }else{
             $uassigned_amount=$fetch->paid_col_amt-$all_colection_temp;
            // }
            $action_html1="";
            $action_html = '<a href="all_ei_detls_deduct_map.php?client_id='.$fetch->clientnm.'&paymnt_id='.$fetch->payent_id.'&paid_val='.$fetch->paid_col_amt.'&pay_collec_id='.$fetch->id.'" class="btn btn-default" >+</a>';
        }

        
        $view_btn='<a href="all_ei_deduct_view.php?client_id='.$fetch->clientnm.'&paymnt_id='.$fetch->payent_id.'&pay_collec_id='.$fetch->id.'&tab_type=pending" class="btn btn-primary" >View</a>';
        
        
        $uass_amount=number_format((float)$uassigned_amount, 2, '.', '');
        

        $dedmap_list_arr[] = array(
            "cont_num"=>$i,
            "client"=>$client,
            "debtor_type"=>$res_group_subtype->subtypenm,
            "created_date"=>date('d-m-Y',strtotime($fetch->created_date)),
            "paid_col_amt"=>$fetch->paid_col_amt,
            "uass_amount"=>$uass_amount,
            "action_html"=>$action_html.$action_html1.$view_btn,
        );

    }
}

echo json_encode($dedmap_list_arr);

?>





