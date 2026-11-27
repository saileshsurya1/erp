<?php
   // Buffer everything: any stray echo/notice/die text is thrown away before the JSON
   // is sent, otherwise jQuery.parseJSON() fails and the table stays blank.
   ob_start();
   error_reporting(E_ALL);
   ini_set('display_errors', 0);
   ini_set('log_errors', 1);
   require_once('../../config.php');
   require_once('../commonFunctReflctLedger.php');
?>
<?php
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $returnfld = 'Not Available';

    $sqlqry = mysqli_query(
        $con,
        "SELECT $scrchfld FROM $table WHERE $tblcndtion='$srchcndtn'"
    );

    if ($sqlqry && mysqli_num_rows($sqlqry) > 0) {
        $fetchs = mysqli_fetch_object($sqlqry);

        if (isset($fetchs->$scrchfld) && $fetchs->$scrchfld !== '') {
            $returnfld = $fetchs->$scrchfld;
        }
    }

    return $returnfld;
}
   function getDtlsTwo($con, $scrchfld2, $table2, $condition) {
      $returnfld2 = '';
      $query = mysqli_query($con,"SELECT $scrchfld2 FROM $table2 WHERE $condition");
      if ($query) {
          while ($row = mysqli_fetch_object($query)) {
              $returnfld2 = $row->$scrchfld2;
          }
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
   
   $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
   $statement = mysqli_query($con, $query);
   if ($statement === false) {
       ob_end_clean();
       echo json_encode(["tbl" => '<tr><td colspan="23" class="text-center text-danger">Query Error: '.htmlspecialchars(mysqli_error($con)).'</td></tr>', "pgHtml" => ""]);
       exit;
   }
   $total_data = mysqli_num_rows($statement);
   $statement = mysqli_query($con, $filter_query);
   if ($statement === false) {
       ob_end_clean();
       echo json_encode(["tbl" => '<tr><td colspan="23" class="text-center text-danger">Query Error: '.htmlspecialchars(mysqli_error($con)).'</td></tr>', "pgHtml" => ""]);
       exit;
   }
   $total_filter_data = mysqli_num_rows($statement);
   $output ="";
   $output1 ="";
   
   if ($pageName == "onlinepaymentList") {
        if ($total_data > 0) {
            $i = $start + 1;


            $req_for = 'Expense';
            while ($fetch = mysqli_fetch_object($statement)) {
              $emergency = '0'; // reset per row so a previous row's value never leaks into this one
              $organ_name = !empty($fetch->organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->organisation_id): 'Not Available'; 

              $main_id = $fetch->id; 
              $tab_list = $req_for; 

              $debit_bankname = !empty($fetch->debit_account) ? getDtls($con, 'accnm', 'fin_bankaccount', 'accntnum', $fetch->debit_account): 'Not Available'; 

                $req_by = !empty($fetch->request_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->request_by): 'Not Available';
                $dt = $fetch->request_date;
                if($req_for != 'hr'){
                    $req_dts = date(getdateformat($con), strtotime((string)$fetch->request_date));
                }else{
                    $unique_id = !empty($fetch->request_number) ? getDtls($con, 'unique_id', 'hr_employee_salary_report', 'req_id', $fetch->request_number): 'Not Available';
                    $created_on = !empty($unique_id) ? getDtls($con, 'created_on', 'hr_employee_salary_processing', 'id', $unique_id): 'Not Available';
                    if(!empty($created_on) && $created_on != '0000-00-00'){
                        $req_dts = date(getdateformat($con), strtotime($created_on));
                    } else {
                        $req_dts = 'Not Available';
                    }
                    
                }
                // FIX: transaction_date is no longer used to filter records, so rows with an
                // empty / NULL / 0000-00-00 transaction_date now appear in the list. Show
                // "Not Available" for them instead of a bogus 01-01-1970 date.
                if (!empty($fetch->transaction_date)
                    && $fetch->transaction_date != '0000-00-00'
                    && $fetch->transaction_date != '0000-00-00 00:00:00') {
                    $tran_dts = date(getdateformat($con), strtotime($fetch->transaction_date));
                } else {
                    $tran_dts = '';
                }
                $payment_by = !empty($fetch->payment_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->payment_by): 'Not Available';
                $IBLRefNo = $fetch->IBLRefNo;
               //  request to/for
               $req_for = strtolower($fetch->request_for);
               $trans_to = $fetch->request_for;
               $requ_num = mysqli_real_escape_string($con, trim((string)($fetch->request_num ?? '')));
               if($req_for == 'supplier')
               {
                  $condtn = "pay_request_id = '$requ_num' AND request_for = 'Supplier'";
                  $fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);
                  
                  $req_for_data = getDtls($con, 'supplier_name', 'prj_supplier', 'id', $fin_all_p);
                  $emergency = getDtls($con, 'emergency_pay', 'fin_all_pay_request', 'pay_request_id ', $requ_num);
               }
               else if($req_for == 'transporter')
               {
                  $condtn = "pay_request_id = '$requ_num' AND request_for = 'Transporter'";
                  $fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);                  
                  $req_for_data = getDtls($con, 'transport_name', 'prj_transport', 'id', $fin_all_p);
                  $emergency = getDtls($con, 'emergency_pay', 'fin_all_pay_request', 'pay_request_id ', $requ_num);
               }
               else if($req_for == 'vendor')
               {
                  $condtn = "pay_request_id = '$requ_num' AND request_for = 'Vendor'";
                  $fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);
                  $req_for_data = getDtls($con, 'vendor_name', 'prj_vendor', 'id', $fin_all_p);
                  $emergency = getDtls($con, 'emergency_pay', 'fin_all_pay_request', 'pay_request_id ', $requ_num);
               }
               else if($req_for == 'operator')
               {
                  $opr_qry = mysqli_query($con, "SELECT p.operatorid FROM fin_all_pay_request f LEFT JOIN prj_optr_payrqst p ON f.pay_request_id = p.pay_request_id WHERE f.pay_request_id = '$requ_num' AND f.request_for = 'Operator'");
                  $opr_result = mysqli_fetch_object($opr_qry);
                  $req_for_data = getDtls($con, 'operatorname', 'prj_optr_master', 'operatorid', $opr_result->operatorid ?? '');
                  $emergency = getDtls($con, 'emergency_pay', 'fin_all_pay_request', 'pay_request_id ', $requ_num);
               }
               else if($req_for == 'expense')
               {
                  $fin_all_p = getDtls($con, 'req_for', 'exp_payment_request', 'id', $requ_num);
                  $req_for_data = getDtls($con, 'fullname', 'mstr_emp', 'id', $fin_all_p);
                  $emergency = '0';
               }
               else if($req_for == 'rent')
               {
                  $fin_all_p = getDtls($con, 'client', 'fin_payment_request_rent_details', 'id', $requ_num);
                  $req_for_data = getDtls($con, 'companynm', 'prj_creditor', 'id', $fin_all_p);
                  $emergency = '0';
               }
               else if($req_for == 'others')
               {
                $oth_qry = mysqli_query($con, "SELECT p.othrhead,p.prtclr FROM fin_all_pay_request f LEFT JOIN fin_payment_request_others p ON f.pay_request_id = p.payreq_id WHERE f.pay_request_id = '$requ_num' AND f.request_for = 'Others'");
                $oth_result = mysqli_fetch_object($oth_qry);
                $othrhead = $oth_result->othrhead ?? '';
                $prtclr   = $oth_result->prtclr ?? '';
                $gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm`,`lnkwith` FROM `fin_grouping_subtype` WHERE `id`='$othrhead' AND `status`='1'");
                $fchhd = mysqli_fetch_object($gethdqr);
                  if(($fchhd->lnkwith ?? '') == 'Indivisual' && ($fchhd->lnkwith ?? '') == '')
                  {
                     $req_for_data = $fchhd->subtypenm ?? '';
                  }
                  else
                  {
                    $sql2 = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$othrhead'");
                    $result1 = mysqli_fetch_object($sql2);
                    $col_nm = $result1->col_nm ?? '';
                    $lnkwith = $result1->lnkwith ?? '';
                    $req_for_data = '';
                    if ($col_nm && $lnkwith) {
                        $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prtclr'");
                        $fthprtclr = mysqli_fetch_object($gtprtclr);
                        $req_for_data = $fthprtclr->$col_nm ?? '';
                    }
                  }   
                  $emergency = getDtls($con, 'emergency_pay', 'fin_all_pay_request', 'pay_request_id ', $requ_num);
               }
               else if($req_for == 'HR' || $req_for == 'hr' || $req_for == 'Hr')
               {
                  $fin_all_p = getDtls($con, 'emp_id', 'hr_employee_salary_report', 'id', $requ_num);
                  $fin_all_employeecode = getDtls($con, 'employ_id', 'hr_employee_salary_report', 'id', $requ_num);
                  $req_for_data = getDtls($con, 'fullname', 'mstr_emp', 'id', $fin_all_p);
                  $req_for_data = $req_for_data . ' (' . $fin_all_employeecode . ')';
                  $emergency = '0';
               }
               else{
                  $req_for_data = '';
               }
               if($fetch->debit_account == '920030057733759'){
                   if($fetch->status_code == ''){
                      $pending_with = 'Pending with Samarendra Sangram Singh';
                     $color = '#b213c8';
                  }else if($fetch->status_code == 'PENDING'){
                     $pending_with = 'Pending with Babita Singh';
                     $color = '#b213c8';
                  }else if($fetch->status_code == 'PROCESSED'){
                     $pending_with = 'Payment Success';
                     $color = 'green';
                  }else{
                     $pending_with = 'Not Available';
                     $color = 'red';
                  }
               }else{
                  if($fetch->status_code == ''){
                     $pending_with = 'Pending with Samarendra Sangram Singh';
                     $color = '#b213c8';
                  }else if($fetch->status_code == 'N'){
                     $pending_with = 'Pending with Babita Singh';
                     $color = '#b213c8';
                  }else if($fetch->status_code == 'S'){
                     $pending_with = 'Payment Success';
                     $color = 'green';
                  }else{
                     $pending_with = 'Not Available';
                     $color = 'red';
                  }
               }


               if (
                   ($fetch->debit_account == '61500500000028' ||
                    $fetch->debit_account == '61500200000013') &&
                   $fetch->pending_status == 'Rejected by Bank'
               ) {
                   $pending_with = 'Not Available';
                   $color = 'red';
               }
               $beneid = getDtls($con, 'beneficiary_nm', 'fin_beneficiary_accuntdtls', 'account_no', $fetch->bene_ficiary_account_number);
                if ($emergency == '1') {
                    $output .= '<tr style="background-color: ##00e5ff !important;">'; // light blue background
                } else {
                    $output .= '<tr>';
                }

               $view_html = '<a href="view_online_payment_false_report.php?id='.$main_id.'&requestfor='.$tab_list.'" target="_blank" rel="noopener noreferrer">
                   <button type="button" class="btn btn-primary btn-xs mb-1">
                       <i class="fa-solid fa-eye"></i> View
                   </button>
               </a>';

               $customer_refnum = getDtls($con, 'customer_refnum', 'fin_online_payment_details', 'id', $main_id);
               $payment_id = getDtls($con, 'id', 'fin_payment_entry', 'pmt_no', $customer_refnum);
               $reflectLedger = getBobPendingPayments($trans_to, $con,$payment_id); //-- Reflect in Ledger

               $output .= '<td class="text-center">' . $i . '</td>';
               $output .= '<td>'.$organ_name.'</td>';
               $output .= '<td class="text-center">'.$fetch->debit_account.'</td>
                  <td class="text-center">'.$debit_bankname.'</td>
                  <td class="text-center">
                      '.(!empty($tran_dts) ? $tran_dts : 'Not Available').'
                  </td>
                  <td class="text-center" style="color:blue;font-weight:800;">'.$fetch->customer_refnum.'</td>
                  <td class="text-center" style="color:blue;font-weight:800;">'.$IBLRefNo.'</td>
                  <td class="text-center">'.$fetch->payment_mode.'</td>
                  <td class="text-center">'.$payment_by.'</td>
                  <td class="text-center">'.$fetch->request_number.'</td>
                  <td class="text-center">'.$req_for_data.'</td>
                  <td class="text-center">'.$req_by.'</td>
                  <td class="text-center">
                      '.(
                          empty($fetch->request_date) ||
                          $fetch->request_date == '00-00-0000' ||
                          $fetch->request_date == '00-00-000' ||
                          $fetch->request_date == '0000-00-00' ||
                          $fetch->request_date == '1970-01-01'
                          ? 'Not Available'
                          : $fetch->request_date
                      ).'
                  </td>
                  <td class="text-center">'.$fetch->request_amount.'</td>
                  <td class="text-center">'.$fetch->bene_ficiary_name.' ('.$beneid.')</td>
                  <td class="text-center">'.$fetch->bene_ficiary_account_number.'</td>
                  <td class="text-center">'.(!empty($fetch->pending_status) ? $fetch->pending_status : 'Not Available').'</td>
                  <td class="text-center">'.(!empty($fetch->pending_code) ? $fetch->pending_code : 'Not Available').'</td>
                  <td class="text-center">'.(!empty($fetch->status_code) ? $fetch->status_code : 'Not Available').'</td>
                  <td class="text-center">'.(!empty($fetch->status_description) ? $fetch->status_description : 'Not Available').'</td>
                  
                  <td class="text-center" style="color:'.$color.';font-weight:600;">'.$pending_with.'</td>
                 <td class="text-center">'.$reflectLedger.'</td>

                  <td class="text-center">' . $view_html . '</td>
                  
                  
                  </tr>';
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
   for ($count = 0; $count < count($page_array ?? []); $count++){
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
   $stray = ob_get_clean();
   if ($stray !== '' && $stray !== false) { error_log('get_online_payment_false_report.php stray output: '.substr($stray,0,500)); }
   // JSON_INVALID_UTF8_SUBSTITUTE: old rows with non-UTF8 characters made json_encode() return
   // false (=> empty response => blank table).
   echo json_encode($response, JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR);
?>
