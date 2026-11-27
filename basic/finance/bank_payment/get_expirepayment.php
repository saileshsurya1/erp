<?php
   require_once('../../config.php');
?>
<?php
   function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
   {
      $sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
      while ($fetchs = mysqli_fetch_object($sqlqry)) 
      {
         $returnfld = $fetchs->$scrchfld;
      }
      return $returnfld;
   }
   function getDtlsTwo($con, $scrchfld2, $table2, $condition) {
      $query = mysqli_query($con,"SELECT $scrchfld2 FROM $table2 WHERE $condition") or die(mysqli_error($con));  
      while ($row = mysqli_fetch_object($query)) {
          $returnfld2 = $row->$scrchfld2;
      }
      return $returnfld2;
   }
   function getdateformat($con)
{ // get currency form dynamic table

    $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");

    $getdate = mysqli_fetch_assoc($getdateformatdetails);

    return $getdate['value'];
}
   if (session_id() == ""){
      session_start(); 
   }
   $sessionid = $_SESSION['ERP_SESS_ID'];
   $limit = $_POST['limit'];
   $page = 1;
   if($_POST['page']){
      if($_POST['page'] > 1){
         $start = (($_POST['page'] - 1) * $limit);
         $page = $_POST['page'];
      }else{
         $start = 0;
      }
   }else if(isset($_SESSION['pgNum'])){
      if($_POST['start']==0){
         $start = 0;
      }else{
         $start = (($_SESSION['pgNum'] - 1) * $limit);
         $page = $_SESSION['pgNum'];
      }
   }else{
      $start = 0;
   }
   $query = $_POST['query'];
   $pageName = $_POST['pageName']; 
   $_SESSION['maxRow']=$limit;
   $_SESSION['pgNum']=$page;
   $requestfor = $_POST['requestfor'];
   $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
   $statement = mysqli_query($con, $query);
   //$statement->execute(); 
   $total_data = mysqli_num_rows($statement);
   $statement = mysqli_query($con, $filter_query);
   //$statement->execute();
   $total_filter_data = mysqli_num_rows($statement);
   $output ="";
   $output1 ="";
   $bnkacc = $_POST['bankaccid'];
   if ($pageName == "expirepaymentlist") {
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($statement)) {
              $organ_name = !empty($fetch->organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->organisation_id): 'Not Available'; 
                $req_by = !empty($fetch->request_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->request_by): 'Not Available';
                $dt = $fetch->request_date;
                $datefomat = getdateformat($con); //D-M-Y
                $req_dts = date($datefomat, strtotime($dt));
                $trandt = $fetch->transaction_date;
                $tran_dts = date($datefomat, strtotime($trandt));
                $payment_by = !empty($fetch->payment_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->payment_by): 'Not Available';
               $IBLRefNo = $fetch->IBLRefNo;
               $req_for = strtolower($fetch->request_for);
               $requ_num = $fetch->request_num;
               if($req_for == 'supplier')
               {
                  $condtn = "pay_request_id = $requ_num AND request_for = 'Supplier'";
                  $fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);
                  
                  $req_for_data = getDtls($con, 'supplier_name', 'prj_supplier', 'id', $fin_all_p);
               }
               else if($req_for == 'transporter')
               {
                  $condtn = "pay_request_id = $requ_num AND request_for = 'Transporter'";
                  $fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);                  
                  $req_for_data = getDtls($con, 'transport_name', 'prj_transport', 'id', $fin_all_p);
               }
               else if($req_for == 'vendor')
               {
                  $condtn = "pay_request_id = $requ_num AND request_for = 'Vendor'";
                  $fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);
                  $req_for_data = getDtls($con, 'vendor_name', 'prj_vendor', 'id', $fin_all_p);
               }
               else if($req_for == 'operator')
               {
                  $opr_qry = mysqli_query($con, "SELECT p.operatorid FROM fin_all_pay_request f LEFT JOIN prj_optr_payrqst p ON f.pay_request_id = p.pay_request_id WHERE f.pay_request_id = '$requ_num' AND f.request_for = 'Operator'");
                  $opr_result = mysqli_fetch_object($opr_qry);
                  $req_for_data = getDtls($con, 'operatorname', 'prj_optr_master', 'operatorid', $opr_result->operatorid);
               }
               else if($req_for == 'expense')
               {
                  $fin_all_p = getDtls($con, 'req_for', 'exp_payment_request', 'id', $requ_num);
                  $req_for_data = getDtls($con, 'fullname', 'mstr_emp', 'id', $fin_all_p);
               }
               else if($req_for == 'rent')
               {
                  $fin_all_p = getDtls($con, 'client', 'fin_payment_request_rent_details', 'payreq_id', $requ_num);
                  $req_for_data = getDtls($con, 'companynm', 'prj_creditor', 'id', $fin_all_p);
               }
               else if($req_for == 'others')
               {
                   
                $oth_qry = mysqli_query($con, "SELECT p.othrhead,p.prtclr FROM fin_all_pay_request f LEFT JOIN fin_payment_request_others p ON f.pay_request_id = p.payreq_id WHERE f.pay_request_id = '$requ_num' AND f.request_for = 'Others'");
                $oth_result = mysqli_fetch_object($oth_qry);
                $gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm`,`lnkwith` FROM `fin_grouping_subtype` WHERE `id`='$oth_result->othrhead' AND `status`='1'");
                $fchhd = mysqli_fetch_object($gethdqr);
                  if($fchhd->lnkwith == 'Indivisual' && $fchhd->lnkwith == '')
                  {
                     $req_for_data = $fchhd->subtypenm;
                  }
                  else
                  {
                    $sql2 = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$oth_result->othrhead'");
                    $result1 = mysqli_fetch_object($sql2);
                    $col_nm = $result1->col_nm;
                    $lnkwith = $result1->lnkwith;
                     $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$oth_result->prtclr'");
                     $fthprtclr = mysqli_fetch_object($gtprtclr);
                     $req_for_data = $fthprtclr->$col_nm;
                  }   
               }
               else if($req_for == 'hr')
               {
                  $fin_all_p = getDtls($con, 'emp_id', 'hr_employee_salary_report', 'id', $requ_num);
                  $req_for_data = getDtls($con, 'fullname', 'mstr_emp', 'id', $fin_all_p);
               }
               else{
                  $req_for_data = '';
               }
               // check request number is assigned 
               $gethdqr = mysqli_query($con, "SELECT `preqnum`,`pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum`='".$fetch->request_number."' AND `pay_approval_stat`='2'");
                $assignedcount = mysqli_num_rows($gethdqr);
               // end request to/for
                $output .= '<tr>';
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td>'.$organ_name.'</td>';
                $output .= '<td class="text-center">'.$fetch->request_number.'</td>
                   <td class="text-center">'.$req_for_data.'</td>
                   <td class="text-center">'.$req_by.'</td>
                   <td class="text-center">'.$req_dts.'</td>
                   <td class="text-center">'.$fetch->request_amount.'</td>
                   <td class="text-center">'.$fetch->bene_ficiary_name.'</td>
                   <td class="text-center">'.$fetch->bene_ficiary_account_number.'</td>
                   <td class="text-center">'.$fetch->debit_account.'</td>
                   <td class="text-center">'.$fetch->customer_refnum.'</td>
                   <td class="text-center">'.$tran_dts.'</td>
                   <td class="text-center" style="color:blue;font-weight:800px;">'.$IBLRefNo.'</td>
                   <td class="text-center">'.$fetch->status_description.'</td>
                   <td class="text-center">'.$payment_by.'</td>';
                   if(($sessionid == '43' || $sessionid == '520') && $assignedcount == 0){ 
                       if($fetch->expire_status == 1){
                           $output .= '<td class="text-center">It Is Release for second payment</td>';
                       }else{
                           $output .= '<td class="text-center"><a class="btn btn-primary mr-1" onclick="confirmRelease(\''.$fetch->request_number.'\', \''.$fetch->request_for.'\', \''.$requ_num.'\', \''.$IBLRefNo.'\')" style="cursor:pointer; font-size:12px">Release</a></td>';
                       }
                   }else if($assignedcount > 0){
                       $output .= '<td class="text-center">Already Assigned</td>';
                   }
                    $output .= '</tr>';
                $i++;
            }
        }else{
         $noRes = "No Records Found";
         $output .= '<tr>';
         $output .= '<td class="text-center" colspan="9">' . $noRes . '</td>
   
         </tr>';
         
      }
   }
   //Pagination 
   $end = $limit * $page;
   $string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";
   $output1 .= '
   <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
   <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
      <div class="pagination-container">
         <nav>
            <ul class="pagination">';
   $total_links = ceil($total_data/$limit);
   $previous_link = '';
   $next_link = '';
   $page_link = '';
   if($total_links > 4){
      if($page < 5){
         for($count = 1; $count <= 5; $count++){
            $page_array[] = $count;
         }
         $page_array[] = '...';
         $page_array[] = $total_links;
      }else{
         $end_limit = $total_links - 5;
         if($page > $end_limit){
            $page_array[] = 1;
               $page_array[] = '...';
            for($count = $end_limit; $count <= $total_links; $count++){
               $page_array[] = $count;
            }
         }else{
            $page_array[] = 1;
               $page_array[] = '...';
            for($count = $page - 1; $count <= $page + 1; $count++){
               $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
         }
      }
   }else{
      for($count = 1; $count <= $total_links; $count++)
      {
         $page_array[] = $count;
      }
   }
   for($count = 0; $count < count($page_array); $count++){
      if($page == $page_array[$count]){
         $page_link .= '
         <li class="page-item active">
         <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
         </li>
         ';
         $previous_id = $page_array[$count] - 1;
         if($previous_id > 0){
            $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
         }else{
            $previous_link = '
            <li class="page-item disabled">
               <a class="page-link" href="#">Previous</a>
            </li>
            ';
         }
         $next_id = $page_array[$count] + 1;
         if($next_id >= $total_links){
            $next_link = '
            <li class="page-item disabled">
               <a class="page-link" href="#">Next</a>
            </li>
               ';
         }else{
            $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
         }
      }else{
         if($page_array[$count] == '...'){
            $page_link .= '
            <li class="page-item disabled">
               <a class="page-link" href="#">...</a>
            </li>
            ';
         }else{
            $page_link .= '
            <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>
            ';
         }
      }
   }
   $output1 .= $previous_link . $page_link . $next_link;
   $output1 .= '</ul>
         </nav>
      </div>
   </div>';
   $response["tbl"] = $output;

   //If any page you don't want to show pagination
   if($pageName == ""){$response["pgHtml"] = '';}
   else{$response["pgHtml"] = $output1;}
   echo json_encode($response);
?>
