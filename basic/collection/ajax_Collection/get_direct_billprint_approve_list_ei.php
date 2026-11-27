<?php
require_once('../../auth.php'); 
require_once('../../config.php'); 
require_once('../collection_approver.php');

$action = $_REQUEST['action'];
$sessionid=$_SESSION['ERP_SESS_ID']; $status_dropdwn = '';
if($action=="view_bill_ajax"){
    //echo "SELECT x.pname,x.id as p_id,a.id as sp_id,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' ORDER BY y.`id`";
    //print_r($_POST); exit;
    $limit = $_POST['limit'];
    $page = 1;
    if($_POST['page']){
        if($_POST['page'] > 1){
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
        }else{
            $start = 0;
        }
    } else if(isset($_SESSION['pgNum'])){
        if($_POST['start']==0){
            $start = 0;
        }else{
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
        }
    }else{
        $start = 0;
    }

    $response = array();

    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;

    $output ="";
    $output1 ="";
    $wherecon ="";

    $prj_id=$_POST['pro_id'];
    $subprj_id=$_POST['sub_id'];
    
    if($prj_id=="" || $prj_id=="null"){
        $wherecon .="";
        if($subprj_id=="" || $subprj_id=="null"){
        $wherecon .="";
        }else{
            $wherecon .="AND id='$subprj_id'";
        } 
    }else{
        $wherecon .="AND pid='$prj_id'";
        if($subprj_id=="" || $subprj_id=="null"){
        $wherecon .="";
        }else{
            $wherecon .="AND id='$subprj_id'";
        }   
        
    }

    $query = $_POST['query'];

    
    $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
    $sql_sp = mysqli_query($con,$filter_query);
    $i=$start + 1;
    $statement = mysqli_query($con,$query);
    $total_data = mysqli_num_rows($statement);
    if(mysqli_num_rows($sql_sp)>0){
        while($fetch= mysqli_fetch_object($sql_sp)){
        if($fetch->ei_type==1){
            $WS_amt_details = mysqli_query($con,"SELECT z.unique_id,y.* FROM prj_billprint_ei x,prj_amt_details_ei y,prj_billprint_ei_dtl z WHERE x.id=z.bill_id AND z.unique_id=y.unique_id AND x.id='".$fetch->id."' AND y.ei_id='".$fetch->id."'");
        }else{
            $WS_amt_details = mysqli_query($con,"SELECT z.unique_id,y.* FROM prj_billprint_ei x,prj_amt_details_ei y,prj_billprint_ei_dtl z WHERE x.EI_inv_no=z.EI_inv_no AND z.unique_id=y.unique_id AND x.id='".$fetch->id."' AND y.ei_id='".$fetch->id."'"); 
        }


        $WS_tval=0;
        $Trial_tval=0;
        while($fetch_WS_amt = mysqli_fetch_object($WS_amt_details))
        {   
            $rate = $fetch_WS_amt->rate;
            $total_unit = $fetch_WS_amt->total_unit;
            $basic_raise_prcnt = $fetch_WS_amt->basic_percent;
            $get_taxamount = ($total_unit * $rate)*($basic_raise_prcnt/100) ;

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
        if($fetch->ei_type==1){
            $trial_amt_details = mysqli_query($con,"SELECT z.unique_id,y.* FROM prj_billprint_ei x,prj_amt_trial_details_ei y,prj_billprint_ei_dtl z WHERE x.id=z.bill_id AND z.unique_id=y.unique_id AND x.id='".$fetch->id."' AND y.ei_id='".$fetch->id."'");
        }else{
            $trial_amt_details = mysqli_query($con,"SELECT z.unique_id,y.* FROM prj_billprint_ei x,prj_amt_trial_details_ei y,prj_billprint_ei_dtl z WHERE x.EI_inv_no=z.EI_inv_no AND z.unique_id=y.unique_id AND x.id='".$fetch->id."' AND y.ei_id='".$fetch->id."'");
        }

        while( $fetch_Trial_amt = mysqli_fetch_object($trial_amt_details) )
        {
            $rate2 = $fetch_Trial_amt->rate;
            $total_unit2 = $fetch_Trial_amt->total_unit;
            $basic_raise_prcnt2 = $fetch_Trial_amt->basic_req_prcnt;
            $get_taxamount2= ($total_unit2 * $rate2)*($basic_raise_prcnt2/100) ;

            if($fetch_Trial_amt->igst!=0){
                $gst_id2=$fetch_Trial_amt->igst;
                $sql_gstslab2 = mysqli_query($con,"SELECT * FROM fin_gst_slab  WHERE id='$gst_id2'");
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
        if($fetch->ei_type==1){
        $sql_ei_dtl = mysqli_query($con,"SELECT id,unique_id,collection_exe,req_no,ins_date FROM prj_billprint_ei_dtl WHERE bill_id='".$fetch->id."'");
        }else{
        $sql_ei_dtl = mysqli_query($con,"SELECT id,unique_id,collection_exe,req_no,ins_date FROM prj_billprint_ei_dtl WHERE EI_inv_no ='".$fetch->EI_inv_no."'"); 
        }
        $fetch_ei_dtl = mysqli_fetch_object($sql_ei_dtl);

        $collection_exe = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch_ei_dtl->collection_exe."' ");
        $res_collection_exe = mysqli_fetch_object($collection_exe);
        $created_date=$fetch->created_date;
        
        $a=date("d-m-Y", strtotime($created_date));
        $b=$fetch_ei_dtl->req_no;
        $c=$fetch->EI_inv_no;
        
        
        if($fetch->EI_invoice_date!='0000-00-00'){
            $d=$fetch->EI_invoice_date;
        }else{
            $d="";
        }

        $e=$fetch_ei_dtl->ins_date;

        $billing_from = $fetch->billing_from; 

        $state_sql = mysqli_query($con,"SELECT * FROM prj_state WHERE id='$billing_from'");
        if(mysqli_num_rows($state_sql)>0){
            $fetch_state=mysqli_fetch_object($state_sql);
            $f=$fetch_state->sname;
        }else{
            $f="";
        }

        $g="EI";
        
        
        $h='<button class="btn btn-success btn-xs" data-toggle="modal'.$fetch->id.'" data-target="#myModal" onclick="openModal('.$fetch->id.')"><b>Basic Details</b></a>';
        $j=number_format($total_val,2);
        $k=$fetch->pname;
        $l=$fetch->spname;

        $m=$res_collection_exe->fullname;
        $unique_id=$fetch->unique_id;

        

        $n=$fetch->fullname;;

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

        if ( $fetch->prprd_by_id==$sessionid && $_POST['tab_type']==2 ){
            if($fetch->approve_status=='0' || $fetch->approve_status=='2' || $fetch->approve_status=='5' || $fetch->approve_status=='8') {
                if($fetch->ei_type==1){
                $edit_html='<a href="billprint_request_direct.php?edit_id='.$fetch->id.'&bill_type=EI" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>';
                }else{
                $edit_html='<a href="edit_direct_billprint_ei.php?edit_id='.$fetch->id.'&bill_type=EI" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>'; 
                }
            }else{
            $edit_html=''; 
            }
        }else{
          $edit_html='';
        }

        //after approve option for invoice to finance approver
        if ( in_array($sessionid, $first_approver['dept_head']) && $fetch->approve_status == '7' && $fetch->inv_no=='' && $_POST['tab_type']==3 ){
            $invoice_btn = '<a href="direct_ei_view.php?view_id='.$fetch->id.'&unique_id='.$fetch->unique_id.'&tabtype=invoice_bill" target="_blank" class="btn btn-warning">Update Invoice</a>';
        }else{
           $invoice_btn =""; 
        }

        $tab_type=$_POST['tab_type'];

        if($tab_type==1){
            $tab_type = "all_request";
        }else if($tab_type==2){
            $tab_type = "my_request";
        }else if($tab_type==3){
            $tab_type = "pending_bill";
        }else if($tab_type==4){
            $tab_type = "approved_list";
        }

        $o=$status;
        
        $p='<a href="direct_ei_view.php?view_id='.$fetch->id.'&unique_id='.$fetch_ei_dtl->unique_id.'&tabtype='.$tab_type.'" target="blank" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>'.$invoice_btn.$edit_html;
       
            $output .='<tr>
                        <td>'.$i.'</td>
                        <td>'.$a.'</td>
                        <td>'.$b.'</td>
                        <td>'.$c.'</td>
                        <td>'.$d.'</td>
                        <td>'.$e.'</td>
                        <td>'.$f.'</td>
                        <td>'.$g.'</td>
                        <td>'.$j.'</td>
                        <td>'.$k.'</td>
                        <td>'.$l.'</td>
                        <td>'.$m.'</td>
                        <td>'.$n.'</td>
                        <td>'.$o.'</td>
                        <td>'.$p.'</td>
                      </tr>';
            $i++;
        }
    }

    $end = $limit * $page; 
    $string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";

    $output1 .= '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
        <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
            <div class="pagination-container">
                <nav>
                    <ul class="pagination">';
                        if($total_data!=0){
                            $total_links = ceil($total_data/$limit);
                        }else{
                            $total_links = 1;
                        }
                        
                        $previous_link = '';
                        $next_link = '';
                        $page_link = '';

                        //echo $total_links;

                        if($total_links > 4)
                        {
                            if($page < 5)
                            {
                                for($count = 1; $count <= 5; $count++)
                                {
                                    $page_array[] = $count;
                                }
                                $page_array[] = '...';
                                $page_array[] = $total_links;
                            }
                            else
                            {
                                $end_limit = $total_links - 5;
                                if($page > $end_limit)
                                {
                                    $page_array[] = 1;
                                    $page_array[] = '...';
                                    for($count = $end_limit; $count <= $total_links; $count++)
                                    {
                                        $page_array[] = $count;
                                    }    
                                }else{
                                    $page_array[] = 1;
                                    $page_array[] = '...';
                                    for($count = $page - 1; $count <= $page + 1; $count++)
                                    {
                                        $page_array[] = $count;
                                    }
                                    $page_array[] = '...';
                                    $page_array[] = $total_links;
                                }
                            }
                        }
                        else
                        {  
                            for($count = 1; $count <= $total_links; $count++)
                            {
                                $page_array[] = $count;
                            }
                        }

                        for($count = 0; $count < count($page_array); $count++)
                        { 
                            if($page == $page_array[$count])
                            {
                                $page_link .= '
                                <li class="page-item active">
                                    <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
                                </li>';

                                $previous_id = $page_array[$count] - 1;
                                if($previous_id > 0)
                                {
                                    $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
                                }else{
                                    $previous_link = '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">Previous</a>
                                    </li>
                                    ';
                                }
                                $next_id = $page_array[$count] + 1;
                                if($next_id >= $total_links)
                                {
                                    $next_link = '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">Next</a>
                                    </li>';
                                }
                                else
                                {
                                    $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
                                }
                            }else{
                                if($page_array[$count] == '...')
                                {
                                    $page_link .= '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">...</a>
                                    </li>';
                                }
                                else
                                {
                                    $page_link .= '
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>';
                                }
                            }  
                        }

                        $output1 .= $previous_link . $page_link . $next_link;
                        $output1 .= '
                    </ul>
                </nav>
            </div>
        </div>';
 //$response["tbl"] = $query;
 
 $response["tbl"] = $output;
 $response["pgHtml"] = $output1;
 echo json_encode($response);
}
session_abort();