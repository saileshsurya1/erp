<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  require_once('../collection_approver.php');
  //include('../function.php');
  $sessionid=$_SESSION['ERP_SESS_ID'];
  $action = $_REQUEST['action'];
?>
<?php
  if($action=="bill_approve_list"){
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

    $prj_id=$_POST['p_id'];
    $subprj_id=$_POST['sub_id'];
    
    if($prj_id=="" || $prj_id=="null"){
        $wherecon .="";
        if($subprj_id=="" || $subprj_id=="null"){
        $wherecon .="";
        }else{
            $wherecon .="AND bl_prnt.sp_id='$subprj_id'";
        } 
    }else{
        $wherecon .="AND bl_prnt.project_id='$prj_id'";
        if($subprj_id=="" || $subprj_id=="null"){
        $wherecon .="";
        }else{
            $wherecon .="AND bl_prnt.sp_id='$subprj_id'";
        }   
        
    }



    
    if ( $_POST['tab_type']=='all_request' ) {

        $where_prj ="";
        $where_sprj = "";

        $prj_id=$_POST['p_id'];
        $subprj_id=$_POST['sub_id'];
        
        if($prj_id!=""){
            $where_prj ="WHERE bl_prnt.project_id='$prj_id'";
        }else{
           $where_prj = ""; 
            
        }

        if($subprj_id!=""){
            if($prj_id==""){
            $where_sprj ="WHERE bl_prnt.sp_id='$subprj_id'";
            }else{
            $where_sprj ="AND bl_prnt.sp_id='$subprj_id'";   
            }
        }else{
           $where_sprj = ""; 
            
        }

        $test = "SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname
                FROM prj_billprint AS bl_prnt
                LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id
                LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id
                LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id $where_prj $where_sprj ORDER BY bl_prnt.id DESC";
    }

    if ( $_POST['tab_type']=='my_request' ) {
        $test = "SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname
                    FROM prj_billprint AS bl_prnt
                    LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id
                    LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id
                    LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id
                    WHERE bl_prnt.prprd_by_id='".$sessionid."' '".$wherecon."' 
                    ORDER BY bl_prnt.id DESC";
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

        $test = "SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname
                FROM prj_billprint AS bl_prnt
                LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id
                LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id
                LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id
                ".$where_sts." ".$wherecon."
                ORDER BY bl_prnt.id DESC";
    }

    if ( $_POST['tab_type']=='approved_list' ) {
        $test = "SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname
                    FROM prj_billprint AS bl_prnt
                    LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id
                    LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id
                    LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id
                    WHERE bl_prnt.approve_status = '7' AND bl_prnt.inv_no!='' '".$wherecon."'
                    ORDER BY bl_prnt.id DESC";
    }


    $filter_query = $test . ' LIMIT '.$start.', '.$limit.'';
    $statement = mysqli_query($con, $test);
   
    $total_data = mysqli_num_rows($statement);

    $result = mysqli_query($con, $filter_query);

    if($total_data > 0){
        $i= $start + 1;
        while($fetch=mysqli_fetch_object($result)){
            
          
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

        $invoice_dt = ($fetch->invoice_date!='0000-00-00') ? date('d-m-Y',strtotime($fetch->invoice_date)) : '';  

        $b='<a href="bill_view.php?view_id='.$fetch->id.'&unique_id='.$fetch->unique_id.'&tabtype='.$_POST['tab_type'].'" target="blank" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>'.$invoice_btn.$edit_html;

        $basic_percentage='<button class="btn btn-primary btn-xs" data-toggle="modal'.$fetch->id.'" data-target="#myModal" onclick="openModal('.$fetch->id.')"><b>Basic Details</b></a>';

        $modal='';

            $output .='<tr>
                <td>'.$i.'</td>
                <td>'.$fetch->dated.'</td>
                <td>'.$fetch->req_no.'</td>
                <td>'.$fetch->inv_no.'</td>
                <td>'.$fetch->ins_date.'</td>
                <td>'.$invoice_dt.'</td>
                <td>'.$fetch->bill_type.'</td>
                <td>'.$basic_percentage.'</td>
                <td>Rs.'.number_format($total_val,2).'</td>
                <td>'.$fetch->pname.'</td>
                <td>'.$fetch->spname.'</td>
                <td>'.$fetch->fullname.'</td>
                <td>'.$res_createdby->fullname.'</td>
                <td>'.$status.'</td>
                <td nowrap style="text-align:center;">'.$b.'</td>
            </tr>';
          
          
            $i++;
        }
    }
    //echo $table_data;
    //echo $count_num ;
    //changes end here 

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
?>


