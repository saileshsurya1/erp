<?php
   require_once('../config.php');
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
   //$statement->execute(); 
   $total_data = mysqli_num_rows($statement);
   $statement = mysqli_query($con, $filter_query);
   //$statement->execute();
   $total_filter_data = mysqli_num_rows($statement);
   $output ="";
   $output1 ="";
   if ($pageName == "mngpayoverview") {
      if ($total_data > 0) {
         $i = $start + 1;
         while ($fetch = mysqli_fetch_object($statement)) {
   
            $tdt = $fetch->transac_dt ? $fetch->transac_dt : "Not Given";
            $paymntid = $fetch->paymntid ? $fetch->paymntid : "Not Given";
            $prnum = $fetch->pr_num ? $fetch->pr_num : "Not Given";
            $pynm = $fetch->payee_name ? $fetch->payee_name : "Not Given";
            $accnum = $fetch->account_num ? $fetch->account_num : "Not Given";
            $trtype = $fetch->transac_type ? $fetch->transac_type : "Not Given";
            $reference = $fetch->reference ? $fetch->reference : "Not Given";
            if ($fetch->transac_type == "Credit") {
               $amt = "&#8377; " . $fetch->transac_amt;
               $amt2 = "&#8377; " . "0.00";
            } else {
               $amt = "&#8377; " . "0.00";
               $amt2 = "&#8377; " . $fetch->transac_amt;
            }
            $chckqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `statement_id`='$fetch->stmntid' AND `bnkimprt_id`='$fetch->paymntid' AND `status`='1'");
            $fthpay = mysqli_fetch_object($chckqr);
            $empid = $_SESSION['ERP_SESS_ID'];
            if ($empid == 838 || $empid == 536 || $empid == 520) {
               if (mysqli_num_rows($chckqr) == 0) {
                  $btn = "<button type='button' name='assigns' id='assigns' class='btn btn-danger btn-xs' onclick='window.open(\"payassign.php?bimpid=$fetch->paymntid\", \"_blank\", \"width=600, height=500\");'><strong>Assign</strong></button>";
               } else {
                  $btn = "<button type='button' name='assignd' id='assignd' class='btn btn-success btn-xs' onclick='window.open(\"addpayentry.php?bimpid=$fetch->paymntid&peid=$fthpay->id\", \"_blank\", \"width=1100, height=800\");'><strong>Assigned</strong></button>";
               }
            }
   
            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center">' . $paymntid . '</td>';
            $output .= '<td class="text-center">' . $tdt . '</td>
               <td class="text-center">' . $prnum . '</td>
               <td class="text-center">' . $pynm . '</td>
               <td class="text-center">' . $accnum . '</td>
               <td class="text-center">' . $trtype . '</td>
               <td class="text-center">' . $amt . '</td>
               <td class="text-center">' . $amt2 . '</td>
               <td class="text-center">' . $reference . '</td>
               <td class="text-center">' . $btn . '</td>
               </tr>';
   
            $i++;
         }
      }else{
         $noRes = "No Records Found";
         $output .= '<tr>';
   
         $output .= '<td class="text-center" colspan="9">' . $noRes . '</td>
   
         </tr>';
         
      }
   }else if($pageName == "confirmation"){
      if ($total_data > 0) {
         $i = $start + 1;
         while ($fetch = mysqli_fetch_object($statement)) {

            if($fetch->trnscto == 'Others'){
               $resultd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_others` WHERE  `payent_id`='".$fetch->id."'");
               $fetcho=mysqli_fetch_object($resultd);
               $subgroupingtype = $fetcho->othrhd;
               $beneresult = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE  `id`='".$subgroupingtype."'");
               $fetchor=mysqli_fetch_object($beneresult);

            }
   
            $tdt = $fetch->transac_dt ? $fetch->transac_dt : "Not Given";
            $trnsc_to = $fetch->trnscto ? $fetch->trnscto:"Not Given"; 
            $prnum = $fetch->pr_num ? $fetch->pr_num : "Not Given";
            $pynm = $fetch->payee_name ? $fetch->payee_name : "Not Given";
            $accnum = $fetch->account_num ? $fetch->account_num : "Not Given";
            $trtype = $fetch->transac_type ? $fetch->transac_type : "Not Given";
            if ($fetch->transac_type == "Credit") {
               $amt = "&#8377; " . $fetch->transac_amt;
               $amt2 = "&#8377; " . "0.00";
            } else {
               $amt = "&#8377; " . "0.00";
               $amt2 = "&#8377; " . $fetch->transac_amt;
            }
            $chckqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `statement_id`='$fetch->stmntid' AND `bnkimprt_id`='$fetch->paymntid' AND `status`='1'");
            $fthpay = mysqli_fetch_object($chckqr);
            $empid = $_SESSION['ERP_SESS_ID'];
            
            /*if ($fetchor->subtypenm == 'BANK FEE & CHARGES' && $subgroupingtype == '31') {
               if ($empid == 43 && $fetch->transac_amt < 1000) {
                  $btn = "<a href='vwpaydetails.php?bimpid=$fetch->bnkimpid&peid=$fetch->payentid&accid={$_GET['accid']}&rvw' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>Review</b></a>";
               } else if ($empid == 584 && $fetch->transac_amt < 10000 && $fetch->transac_amt > 1000) {
                  $btn = "<a href='vwpaydetails.php?bimpid=$fetch->bnkimpid&peid=$fetch->payentid&accid={$_GET['accid']}&rvw' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>Review</b></a>";
               } else if ($empid == 1 && $fetch->transac_amt > 10000) {
                  $btn = "<a href='vwpaydetails.php?bimpid=$fetch->bnkimpid&peid=$fetch->payentid&accid={$_GET['accid']}&rvw' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>Review</b></a>";
               }
            } else {
               if ($empid == 43) {
                  $btn = "<a href='vwpaydetails.php?bimpid=$fetch->bnkimpid&peid=$fetch->payentid&accid={$_GET['accid']}&rvw' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>Review</b></a>";
               }
            }*/
            if ($fetchor->subtypenm == 'BANK FEE & CHARGES' && $subgroupingtype == '31') {
                    /*if($fetch->transac_amt >= '0' && $fetch->transac_amt <= '1000'){
                        if ($empid == 43){
                            $btn = "<a href='vwpaydetails.php?bimpid=$fetch->bnkimpid&peid=$fetch->payentid&accid={$_GET['accid']}&rvw' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>Review</b></a>";
                        }
                    }else if($fetch->transac_amt >= 1001 && $fetch->transac_amt <= 10000){
                        if ($empid == 584){
                            $btn = "<a href='vwpaydetails.php?bimpid=$fetch->bnkimpid&peid=$fetch->payentid&accid={$_GET['accid']}&rvw' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>Review</b></a>";
                        }
                    }else{
                        if ($empid == 1){
                            $btn = "<a href='vwpaydetails.php?bimpid=$fetch->bnkimpid&peid=$fetch->payentid&accid={$_GET['accid']}&rvw' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>Review</b></a>";
                        }
                    }*/
                    if ($fetch->transac_amt >= 0 && $fetch->transac_amt <= 1000 && $empid == 520) {
                        $btn = "<a href='vwpaydetails.php?bimpid={$fetch->bnkimpid}&peid={$fetch->payentid}&accid=" . htmlspecialchars($_GET['accid']) . "&rvw' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>Review</b></a>";
                    } elseif ($fetch->transac_amt >= 1001 && $fetch->transac_amt <= 10000 && $empid == 520) {
                        $btn = "<a href='vwpaydetails.php?bimpid={$fetch->bnkimpid}&peid={$fetch->payentid}&accid=" . htmlspecialchars($_GET['accid']) . "&rvw' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>Review</b></a>";
                    } elseif ($fetch->transac_amt > 10000 && $empid == 520) {
                        $btn = "<a href='vwpaydetails.php?bimpid={$fetch->bnkimpid}&peid={$fetch->payentid}&accid=" . htmlspecialchars($_GET['accid']) . "&rvw' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>Review</b></a>";
                    } else {
                        $btn = ''; // Default to no button if no conditions are met
                    }
            }elseif ($fetchor->subtypenm != 'BANK FEE & CHARGES') {
                if ($empid == 945 || $empid == 1031 || $empid == 520) {
                    $btn = "<a href='vwpaydetails.php?bimpid=$fetch->bnkimpid&peid=$fetch->payentid&accid={$_GET['accid']}&rvw' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>Review</b></a>";
                }
            }
         
            
            

           
   
            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center">' . $tdt . '</td>
                <td class="text-center">' . $trnsc_to . '</td>
               <td class="text-center">' . $prnum . '</td>
               <td class="text-center">' . $fetchor->subtypenm . '</td>
               <td class="text-center">' . $pynm . '</td>
               <td class="text-center">' . $accnum . '</td>
               <td class="text-center">' . $trtype . '</td>
               <td class="text-center">' . $amt . '</td>
               <td class="text-center">' . $amt2 . '</td>
               <td class="text-center">' . $btn . '</td>
               </tr>';
   
            $i++;
         }
      }else{
         $noRes = "No Records Found";
         $output .= '<tr>';
   
         $output .= '<td class="text-center" colspan="10">' . $noRes . '</td>
   
         </tr>';
         
      }
   }else if ($pageName == "final") {
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($statement)) {
                $tdt = $fetch->transac_dt ? $fetch->transac_dt : "Not Given";
                $prnum = $fetch->pr_num ? $fetch->pr_num : "Not Given";//Import request num
                $preqnum = $fetch->preqnum ? $fetch->preqnum : "Not Given";//Assign request number
                $pmt_no = $fetch->pmt_no ? $fetch->pmt_no : "Not Given";
                $import_id = $fetch->bnkimprt_id ? $fetch->bnkimprt_id : "Not Given";
                $pynm = $fetch->payee_name ? $fetch->payee_name : "Not Given";
                $accnum = $fetch->account_num ? $fetch->account_num : "Not Given";
                $trtype = $fetch->transac_type ? $fetch->transac_type : "Not Given";
                $tranfor = $fetch->trnscto ? $fetch->trnscto : "Not Given";
                $payentid = $fetch->payentid;
                if ($fetch->transac_type == "Credit") {
                   $amt = "&#8377; " . $fetch->transac_amt;
                   $amt2 = "&#8377; " . "0.00";
                } else {
                   $amt = "&#8377; " . "0.00";
                   $amt2 = "&#8377; " . $fetch->transac_amt;
                }
                if ($fetch->transac_type == "Credit") {
                   $open_bal = $fetch->accamount;
                   $curr_amt = $open_bal + $fetch->transac_amt; 
                   $open_bal = number_format($curr_amt,2);
                }else {
                   $open_bal = $fetch->accamount;
                   $curr_amt = $open_bal - $fetch->transac_amt; 
                   $open_bal = number_format($curr_amt,2);
                }
                /*if($tranfor == 'Vendor'){
                   $table_name = 'fin_payment_entry_vendor';
                   $particlr = getDtls($con, 'vndrnm', $table_name, 'payent_id',$fetch->payentid);
                   $particlrname = getDtls($con, 'vendor_name','prj_vendor', 'id',$particlr);
                }else if($tranfor == 'Supplier'){
                   $table_name = 'fin_payment_entry_supplier';
                   $particlr = getDtls($con, 'suplrnm', $table_name, 'payent_id',$fetch->payentid);
                   $particlrname = getDtls($con, 'supplier_name','prj_supplier', 'id',$particlr);
                }else if($tranfor == 'Transporter'){
                   $table_name = 'fin_payment_entry_transporter';
                   $particlr = getDtls($con, 'trnsprtrnm', $table_name, 'payent_id',$fetch->payentid);
                   $particlrname = getDtls($con, 'transport_name','prj_transport', 'id',$particlr);
                }else if($tranfor == 'Expense'){
                   $table_name = 'fin_payment_entry_expense';
                   $particlr = getDtls($con, 'expns_for', $table_name, 'payent_id',$fetch->payentid);
                   $particlrname = getDtls($con, 'fullname','mstr_emp', 'id',$particlr);
                }else if($tranfor == 'Bank Transfer'){
                   $table_name = 'fin_payment_entry_bank_trans';
                   $particlr = getDtls($con, 'bnkaccnt', $table_name, 'payent_id',$fetch->payentid);
                   $particlrname = getDtls($con, 'accnm','fin_bankaccount', 'id',$particlr);
                }else if($tranfor == 'Salary Processing'){
                   $table_name = 'fin_payment_entry_sal_pro';
                   $particlr = getDtls($con, 'benif_acc', $table_name, 'payent_id',$fetch->payentid);
                   $particlrname = getDtls($con, 'fullname','mstr_emp', 'id',$particlr);
                }else if($tranfor == 'GST'){
                    $table_name = 'fin_payment_entry_gst';
                   $particlr = getDtls($con, 'gstnum', $table_name, 'payent_id',$fetch->payentid);
                   $particlrname = $particlr;
                }else if($tranfor == 'Collection'){
                    $table_name = 'fin_payment_entry_collection';
                    $column_name = 'clientnm';
                    $particlr = getDtls($con, $column_name, $table_name, 'payent_id',$fetch->payentid);
                    $particlrname = getDtls($con, 'companynm','fin_customers', 'id',$particlr);
                }else if($tranfor == 'Others'){  
                    $table_name = 'fin_payment_entry_others';
                    $column_name = 'othrhd';
                    $particlr = getDtls($con, $column_name, $table_name, 'payent_id',$fetch->payentid);//sub grouping id
                    $lnkwith = getDtls($con, 'lnkwith', 'fin_grouping_subtype', 'id',$particlr);
                    if($lnkwith == 'Indivisual'){
                      $particlrname = getDtls($con, 'subtypenm','fin_grouping_subtype', 'id',$particlr);
                    }else{
                      $feildname = getDtls($con, 'col_nm', 'fin_grouping_subtype', 'id',$particlr);
                      if($feildname !=''){
                          $particlrname = getDtls($con, $feildname,$table, 'id',$particlr);
                      }else{
                          $particlrname = 'Not Available';
                      }
                    }
                }else{
                    $table_name = '';
                    $particlr = '';
                    $particlrname = 'NA';
                }*/
               
                $btn = "<a href='vwpaydetails.php?bimpid=$fetch->bnkimpid&peid=$fetch->payentid' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>View</b></a>";
                $output .= '<tr>';
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td class="text-center">' . $import_id . '</td>
                    <td class="text-center">' . $tdt . '</td>
                    <td class="text-center">' . $tranfor . '</td>
                    <td class="text-center">' . $pynm . '</td>
                    <td class="text-center">' . $pmt_no . '</td>
                    <td class="text-center">' . $prnum . '</td>
                    <td class="text-center">' . $preqnum . '</td>
                    <td class="text-center">' . $accnum . '</td>
                    <td class="text-center">' . $trtype . '</td>
                    <td class="text-center">' . $amt . '</td>
                    <td class="text-center">' . $amt2 . '</td>
                    <td class="text-center">' . $open_bal . '</td>
                    <td class="text-center">' . $btn . '</td>
                </tr>';
                $i++;
            }
        }else{
            $noRes = "No Records Found";
            $output .= '<tr>';
            $output .= '<td class="text-center" colspan="10">' . $noRes . '</td>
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