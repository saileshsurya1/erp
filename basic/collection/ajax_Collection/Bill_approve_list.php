<?php require_once('../../auth.php');
require_once('../../config.php'); 
require_once('../collection_approver.php');
include('../function.php');

$db = new collectionFun($con);
$sessionid=$_SESSION['ERP_SESS_ID']; $status_dropdwn = '';

$bill_list_arr=array();
$i=0; 

/****************approve process query**********/
$apprv_qry = $db->collection_approver(); //from function.php
/***********************************************/

if ( $_POST['tab_type']=='all_request' ) {
    $result = mysqli_query($con,"SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname
                FROM prj_billprint AS bl_prnt
                LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id
                LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id
                LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id
                ORDER BY bl_prnt.id DESC");
}

if ( $_POST['tab_type']=='my_request' ) {
    $result = mysqli_query($con,"SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname
                FROM prj_billprint AS bl_prnt
                LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id
                LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id
                LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id
                WHERE bl_prnt.prprd_by_id='".$sessionid."'
                ORDER BY bl_prnt.id DESC");
}

if ( $_POST['tab_type']=='pending_bill' ) {
    $where_sts = '';

    if (in_array($sessionid, $first_approver['dept_head']) ) {

        $where_sts .= "WHERE bl_prnt.approve_status='0' || (bl_prnt.approve_status='7' AND bl_prnt.inv_no='') ";
    }

    if (in_array($sessionid, $second_approver['dept_head']) ) {
        $where_sts .= "WHERE bl_prnt.approve_status='1' ";
    }

    if (in_array($sessionid, $third_approver['dept_head']) ) {
        $where_sts .= "WHERE bl_prnt.approve_status='4' ";
    }

    $result = mysqli_query($con,"SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname
                FROM prj_billprint AS bl_prnt
                LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id
                LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id
                LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id
                ".$where_sts."
                ORDER BY bl_prnt.id DESC");
}

if ( $_POST['tab_type']=='approved_list' ) {
    $result = mysqli_query($con,"SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname
                FROM prj_billprint AS bl_prnt
                LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id
                LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id
                LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id
                WHERE bl_prnt.approve_status = '7' AND bl_prnt.inv_no!=''
                ORDER BY bl_prnt.id DESC");
}


if($result->num_rows > 0){

    while($fetch= mysqli_fetch_object( $result) ){
        // print_r($fetch);

        $i++;

        $WS_amt_details = mysqli_query($con,"SELECT x.unique_id,y.* FROM prj_billprint x,prj_amt_details y WHERE x.unique_id=y.unique_id AND x.id='".$fetch->id."'");


        $WS_tval=0;
        $Trial_tval=0;

        while($fetch_WS_amt = mysqli_fetch_object($WS_amt_details))

        {   

            $rate = $fetch_WS_amt->rate;
            $total_unit = $fetch_WS_amt->total_unit;
            $get_taxamount = $total_unit * $rate ;

            if($fetch_WS_amt->igst!=0){
                $gst_id=$fetch_WS_amt->igst;
                $sql_gstslab = mysqli_query($con,"SELECT * FROM fin_gst_slab  WHERE id='$gst_id'");
                $gst_fetch=mysqli_fetch_object($sql_gstslab);
                $gst_p=$gst_fetch->intstrate;

                $gst_val = ($get_taxamount * ($gst_p / 100));

            }else{
                $cgst_id=$fetch_WS_amt->cgst;
                $sgst_id=$fetch_WS_amt->sgst;
                $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$cgst_id'");
                $fetch_cgst = mysqli_fetch_object($sql_gstslab1);

                $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$sgst_id'");
                $fetch_sgst = mysqli_fetch_object($sql_gstslab2);

                $cgst_value = $fetch_cgst->intstrate;

                $sgst_value = $fetch_sgst->intstrate;

                $gst_val = ($get_taxamount * ($cgst_value + $sgst_value) / 100);
            }

            $total_amount = $get_taxamount + $gst_val;

            $WS_tval+=$total_amount;
        }
        

        $trial_amt_details = mysqli_query($con,"SELECT x.unique_id,y.* FROM prj_billprint x,prj_amt_trial_details y WHERE x.unique_id=y.unique_id AND x.id='".$fetch->id."'");

        while( $fetch_Trial_amt = mysqli_fetch_object($trial_amt_details) )

        {

            $rate2 = $fetch_Trial_amt->rate;
            $total_unit2 = $fetch_Trial_amt->total_unit;
            $get_taxamount2= $total_unit2 * $rate ;

            if($fetch_Trial_amt->igst!=0){
                $gst_id2=$fetch_Trial_amt->igst;
                $sql_gstslab2 = mysqli_query($con,"SELECT * FROM fin_gst_slab  WHERE id='$gst_id1'");
                $gst_fetch2=mysqli_fetch_object($sql_gstslab2);
                $gst_p2=$gst_fetch2->intstrate;

                $gst_val2 = ($get_taxamount2 * ($gst_p2 / 100));

            }else{
                $cgst_id2=$fetch_Trial_amt->cgst;
                $sgst_id2=$fetch_Trial_amt->sgst;
                $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$cgst_id2'");
                $fetch_cgst2 = mysqli_fetch_object($sql_gstslab2);

                $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$sgst_id2'");
                $fetch_sgst2 = mysqli_fetch_object($sql_gstslab2);

                $cgst_value2 = $fetch_cgst2->intstrate;

                $sgst_value2 = $fetch_sgst2->intstrate;

                $gst_val2 = ($get_taxamount2 * ($cgst_value2 + $sgst_value2) / 100);
            }

            $total_amount2 = $get_taxamount2 + $gst_val2;

            $Trial_tval+=$total_amount2;

        }

        $total_val = $WS_tval + $Trial_tval;

        $createdby = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch->prprd_by_id."' ");
        $res_createdby = mysqli_fetch_object($createdby);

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

        if ( ($fetch->prprd_by_id)==$sessionid && $_POST['tab_type']=='my_request' ){
            $edit_html=( ($fetch->approve_status=='0') || ($fetch->approve_status=='2') || ($fetch->approve_status=='5') || ($fetch->approve_status=='8') ) ? '<a href="billprint_request.php?edit_id='.$fetch->id.'" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>' : '';
        }else{
          $edit_html='';
        }

        //after approve option for invoice to finance approver
        if ( in_array($sessionid, $first_approver['dept_head']) && $fetch->approve_status == '7' && $fetch->inv_no=='' && $_POST['tab_type']=='pending_bill' ){
            $invoice_btn = '<a href="bill_view.php?view_id='.$fetch->id.'&unique_id='.$fetch->unique_id.'&tabtype=invoice_bill" target="_blank" class="btn btn-warning">Update Invoice</a>';
        }else{
           $invoice_btn =""; 
        }

        $basic_percentage='<button class="btn btn-success btn-xs" data-toggle="modal'.$fetch->id.'" data-target="#myModal" onclick="openModal('.$fetch->id.')"><b>Basic Details</b></a>';

        $invoice_dt = ($fetch->invoice_date!='0000-00-00') ? date('d-m-Y',strtotime($fetch->invoice_date)) : '';                                                                  
        $bill_list_arr[] = array(
          "cont_num"=>$i,
          "dated"=>$fetch->dated,
          "req_no"=>$fetch->req_no,
          "ins_date"=>$fetch->ins_date,
          "PI_inv_no"=>$fetch->inv_no,
          "PI_inv_dt"=>$invoice_dt,
          "bill_type"=>$fetch->bill_type,
          "basic_percentage"=>$basic_percentage,
          "total_value"=>number_format($total_val,2),
          "prj_name"=>$fetch->pname,
          "sub_prj"=>$fetch->spname,
          "collection_exe"=>$fetch->fullname,
          "unique_id"=>$fetch->unique_id,
          "created_by"=>$res_createdby->fullname,
          "status"=>$status,
          "action_html"=>'<a href="bill_view.php?view_id='.$fetch->id.'&unique_id='.$fetch->unique_id.'&tabtype='.$_POST['tab_type'].'" target="blank" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>'.$invoice_btn.$edit_html,
        );

    }
}

echo json_encode($bill_list_arr);

?>











