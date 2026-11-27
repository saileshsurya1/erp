<?php 

require_once('../../config.php'); 

require_once('../../auth.php'); 
require_once('../collection_approver.php');
include('../function.php');

$db = new collectionFun($con);



$sessionid=$_SESSION['ERP_SESS_ID']; 

$EI_list_arr=array();

$i=0; 



/**********************approve process query************/

$apprv_qry = $db->collection_approver(); //from function.php

//echo "<pre>";print_r($apprv_qry);



/********************************************************/





if ( $_POST['tab_type']=='all_request' ) {



    $result = mysqli_query($con,"SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname



                FROM prj_billprint_ei AS bl_prnt



                LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id



                LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id



                LEFT JOIN mstr_emp AS emp ON bl_prnt.prprd_by_id = emp.id



                ORDER BY bl_prnt.id DESC");



}





if ( $_POST['tab_type']=='my_request' ) {



    $result = mysqli_query($con,"SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname



                FROM prj_billprint_ei AS bl_prnt



                LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id



                LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id



                LEFT JOIN mstr_emp AS emp ON bl_prnt.prprd_by_id = emp.id



                WHERE bl_prnt.prprd_by_id='".$sessionid."'



                ORDER BY bl_prnt.id DESC");

}



if ( $_POST['tab_type']=='pending_bill' ) {



    if ( in_array($sessionid, $first_approver['dept_head']) ) {

        $where_sts = "WHERE bl_prnt.approve_status='0' || (bl_prnt.approve_status='7' AND bl_prnt.EI_inv_no='') ";

    }



    if ( in_array($sessionid, $second_approver['dept_head']) ) {

        $where_sts = "WHERE bl_prnt.approve_status='1'";

    }



    if ( in_array($sessionid, $third_approver['dept_head']) ) {

        $where_sts = "WHERE bl_prnt.approve_status='4' ";

    }



    /*if ( in_array($sessionid, $apprv_qry['inv_update']) ) {

        $where_sts = "WHERE bl_prnt.approve_status='7' AND bl_prnt.EI_inv_no='' ";

    }*/



    $result = mysqli_query($con,"SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname



                FROM prj_billprint_ei AS bl_prnt



                LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id



                LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id



                LEFT JOIN mstr_emp AS emp ON bl_prnt.prprd_by_id = emp.id



                ".$where_sts."



                ORDER BY bl_prnt.id DESC");

}







if ( $_POST['tab_type']=='approved_list' ) {



    $result = mysqli_query($con,"SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname



                FROM prj_billprint_ei AS bl_prnt



                LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id



                LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id



                LEFT JOIN mstr_emp AS emp ON bl_prnt.prprd_by_id = emp.id



                WHERE bl_prnt.approve_status = '7' AND bl_prnt.EI_inv_no!=''



                ORDER BY bl_prnt.id DESC");



}







if($result->num_rows > 0){



    while($fetch= mysqli_fetch_object( $result) ){

        $i++;

        $clients=mysqli_query($con,"SELECT id,companynm FROM `fin_customers` WHERE id='".$fetch->client_id."' "); 

        $res_clients = mysqli_fetch_object($clients);

        $billing_from=mysqli_query($con,"SELECT id, sname FROM `prj_state` WHERE id='".$fetch->billing_from."' "); 

        $res_bill_from = mysqli_fetch_object($billing_from);

        $client_name = $res_clients->companynm;

        $bill_from = $res_bill_from->sname;

        if( $fetch->approve_status == '0' )
        {   
            $pending_bill="pending_bill";
            $first_name=get_firstappr_name($first_approver['fullname']);
            $status = "<b style='color:maroon;'>Pending to ".$first_name."</b>";
        }

        if( $fetch->approve_status == '1' )
        {   
            $pending_bill="pending_bill";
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
            $pending_bill="pending_bill";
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
            $status = "<b style='color:red;'>Pending to ".$first_name." (for EI Invoice)</b>";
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



        if ( ($fetch->prprd_by_id)==$sessionid && $_POST['tab_type']=='my_request' ){



          $edit_html=( ($fetch->approve_status=='0') || ($fetch->approve_status=='2') || ($fetch->approve_status=='5') || ($fetch->approve_status=='8') ) ? '<a href="EI_edit.php?edit_id='.$fetch->id.'&EI_inv='.$fetch->EI_inv_no.'" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>' : '';

        }else {



          $edit_html='';

        }





        // option for invoice update (after approve)

        if ( in_array($sessionid, $first_approver['dept_head']) && $fetch->approve_status == '7' && $fetch->EI_inv_no=='' && $_POST['tab_type']=='pending_bill' ){



            $invoice_btn = '<a href="EI_view.php?view_id='.$fetch->id.'&tabtype=invoice_bill" target="blank" class="btn btn-warning">Update Invoice</a>';



        }else {



            $invoice_btn = '';

        }



        $EI_list_arr[] = array(



            "cont_num"=>$i,



            "prj_name"=>$fetch->pname,



            "sub_prj"=>$fetch->spname,



            "client"=>$client_name,



            "bill_from"=>$bill_from,



            "EI_inv_no"=>$fetch->EI_inv_no,



            "EI_inv_dt"=>$fetch->EI_invoice_date,



            "total_EIval"=>$fetch->tot_EI_amnt,



            "created_date"=>date('d-m-Y', strtotime($fetch->created_date)),



            "created_by"=>$fetch->fullname,



            "status"=>$status,



            "action_html"=>'<a href="EI_view.php?view_id='.$fetch->id.'&tabtype='.$_POST['tab_type'].'" target="blank" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>'.$edit_html.$invoice_btn,



        );



    }



}





echo json_encode($EI_list_arr);





?>























