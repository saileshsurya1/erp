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
   if ($pageName == "Manualpendinglist") {
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($statement)) {
              $organ_name = !empty($fetch->organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->organisation_id): 'Not Available'; 
                $req_by = !empty($fetch->payreq_by_id) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->payreq_by_id): 'Not Available';
                $dt = $fetch->payreq_dt;
                $datefomat = getdateformat($con); //D-M-Y
                $req_dts = date($datefomat, strtotime($dt));
                $projectname = !empty($fetch->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id): 'Not Available';
                $subprojectname = !empty($fetch->sub_prj) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->sub_prj): 'Not Available';
                switch ($requestfor) {
                    case 'Supplier':
                        $tablename = "prj_supplier";
                        $columnname = "supplier_name";
                        $btn = '<a href="' . htmlspecialchars(SITE_URL) . '/basic/finance/payment/supplierPayment/supplier_view.php?id=' . 
                        htmlspecialchars($fetch->pay_request_id) . '" target="_blank" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                        <i class="fa-solid fa-eye"></i> View </a>';
                        $splrqr = mysqli_query($con, "SELECT z.pname FROM `fin_payment_request_supplier` x, `prj_project` z WHERE x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                        $fthsplr = mysqli_fetch_object($splrqr);
                        $projectname = $fthsplr->pname;
                        $request_num = $fetch->pr_num;
                        break;
                    case 'Vendor':
                        $tablename = "prj_vendor";
                        $columnname = "vendor_name";
                        if ($result->organisation_id == '0') {
                           $po_num = $fthsplr->po_num;
                           $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                        } else {
                           $organisation_id = $result->organisation_id;
                        }
                        $vnqr = mysqli_query($con, "SELECT a.pname FROM `fin_payment_request_vendor` x, `prj_project` a WHERE x.`prjnm`=a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                        $fthvndrs = mysqli_fetch_object($vnqr);
                        $projectname = $fthvndrs->pname;
                        $request_num = $fetch->pr_num;
                        $btn = '<a href="' . htmlspecialchars(SITE_URL) . '/basic/finance/payment/vwpayrequest.php?id=' . 
                        htmlspecialchars($fetch->pay_request_id) . '" target="_blank" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                        <i class="fa-solid fa-eye"></i> View </a>';
                        break;
                    case 'Transporter':
                        $tablename = "prj_transport";
                        $columnname = "transport_name";
                        $tnsprtqr = mysqli_query($con, "SELECT p.pname FROM fin_payment_request_transporter z LEFT JOIN prj_project p ON p.id = z.prjid where z.payreq_id = '" . $fetch->pay_request_id . "'");
                        $fthtrns = mysqli_fetch_object($tnsprtqr);
                        $projectname = $fthtrns->pname;
                        $request_num = $fetch->pr_num;
                        $btn = '<a href="' . htmlspecialchars(SITE_URL) . '/basic/finance/payment/vwpayrequest.php?id=' . 
                        htmlspecialchars($fetch->pay_request_id) . '" target="_blank" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                        <i class="fa-solid fa-eye"></i> View </a>';
                        break;
                    case 'Rent':
                        $tablename = "fin_payment_request_rent_details";
                        $columnname = "client";
                        $returnfl = array();
                        $sqlqry = mysqli_query($con, "SELECT c.companynm FROM fin_payment_request_rent_details r 
                        INNER JOIN prj_creditor c ON r.client = c.id
                        WHERE r.payreq_id='$fetch->pay_request_id' AND r.id = '$fetch->rnt_id'") or die(mysqli_error($con));
                        while ($fetchs = mysqli_fetch_object($sqlqry)) {
                              $returnfl[] = $fetchs->companynm;
                        }
                        $clientList = implode(', ', $returnfl);
                        $ownerdetaisl = mysqli_query($con, "SELECT * FROM `prj_creditor` WHERE id = " . $fetch->client);
                        $ownerdet = mysqli_fetch_object($ownerdetaisl);
                        $cre_to = $ownerdet->companynm;
                        $rent_party_name = $ownerdet->companynm;
                        $rentprtqr = mysqli_query($con, "SELECT z.pname FROM `fin_payment_request_rent_details` x, `prj_project` z WHERE  x.`p_id`= z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                        $fthtrns = mysqli_fetch_object($rentprtqr);
                        $projectname = !empty($fetch->p_id) ? getDtls($con,'pname', 'prj_project', 'id', $fetch->p_id) : 'Not Available';
                        $subprojectname = !empty($fetch->sp_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->sp_id): 'Not Available';
                        if ($fetch->is_multiple_prnum == 0){
                           $pr_num = $fetch->pr_num;
                        }else{
                              $prnums = explode('#', $fetch->pr_num);
                              $pr_num =  $prnums[0] . ' - ' . end($prnums);
                        }
                        $request_num = $fetch->rnt_rqst_num.'<br><span style="color:red">('.$pr_num.')</span>';
                        $btn = '<a href="' . htmlspecialchars(SITE_URL) . '/basic/finance/payment/vwpayrequest.php?id=' . 
                        htmlspecialchars($fetch->pay_request_id) . '&rnt_id=' .htmlspecialchars($fetch->rnt_id) . '" target="_blank" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                        <i class="fa-solid fa-eye"></i> View </a>';
                        break;
                    case 'Operator':
                        $tablename = "prj_optr_master";
                        $columnname = "operatorname";
                        $oprfl = array();
                        $sqlqryop = mysqli_query($con, "SELECT c.operatorname FROM prj_optr_payrqst o 
                        INNER JOIN prj_optr_master c ON o.operatorid = c.operatorid
                        WHERE o.pay_request_id = '$fetch->pay_request_id' AND o.id='$fetch->op_id'") or die(mysqli_error($con));
                        while ($fetchop = mysqli_fetch_object($sqlqryop)) {
                              $oprfl[] = $fetchop->operatorname;
                        }
                        $opList = implode(', ', $oprfl);
                        $opr_party_name = $opList;
                        $oprprtqr = mysqli_query($con, "SELECT z.pname FROM `prj_optr_payrqst` x LEFT JOIN `prj_project` z ON x.`projectid`= z.`id` WHERE x.`pay_request_id`='$fetch->pay_request_id'");
                        $fthopr = mysqli_fetch_object($oprprtqr);
                        $projectname = $fthopr->pname;
                        if ($fetch->is_multiple_prnum == 0){
                           $pr_num = $fetch->pr_num;
                        }else{
                              $prnums = explode('#', $fetch->pr_num);
                              $pr_num =  $prnums[0] . ' - ' . end($prnums);
                        }
                        $request_num = $fetch->rqstno.'<br><span style="color:red">('.$pr_num.')</span>';
                        $btn = '<a href="' . htmlspecialchars(SITE_URL) . '/basic/finance/payment/operator_payment/viewoptrpayrequest.php?id=' . 
                        htmlspecialchars($fetch->pay_request_id) . '&opr_id=' .htmlspecialchars($fetch->op_id) . '" target="_blank" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                        <i class="fa-solid fa-eye"></i> View </a>';
                        break;
                    case 'Others':
                        $tablename = "prj_creditor";
                        $columnname = "";
                        $othrqr = mysqli_query($con, "SELECT x.prtclr,x.othrhead,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                        $fthothr = mysqli_fetch_object($othrqr);
                        if ($fthothr->prtclr != 0) {
                              $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                              $res = mysqli_fetch_object($sql);
                              $lnkwith = $res->lnkwith;
                              $col_nm = $res->col_nm;
                              $prclrid = $fthothr->prtclr;
                              $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                              $fthprtclr = mysqli_fetch_object($gtprtclr);
                              $ot_party_name = $fthprtclr->$col_nm;
                        }
                        else{
                           $ot_party_name = "Not available";
                        }
                        $projectname = $fthothr->pname ? $fthothr->pname : "Not Available";
                        $request_num = $fetch->pr_num;
                        $btn = '<a href="' . htmlspecialchars(SITE_URL) . '/basic/finance/payment/vwpayrequest.php?id=' . 
                        htmlspecialchars($fetch->pay_request_id) . '" target="_blank" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                        <i class="fa-solid fa-eye"></i> View </a>';
                        break;
                     case 'Expense':
                        $tablename = "mstr_emp";
                        $columnname = "fullname";
                        $oprfl = array();
                        $sqlqryop = mysqli_query($con, "SELECT c.operatorname FROM prj_optr_payrqst o 
                        INNER JOIN prj_optr_master c ON o.operatorid = c.operatorid
                        WHERE o.pay_request_id = '$fetch->pay_request_id' AND o.id='$fetch->op_id'") or die(mysqli_error($con));
                        while ($fetchop = mysqli_fetch_object($sqlqryop)) {
                              $oprfl[] = $fetchop->operatorname;
                        }
                        $opList = implode(', ', $oprfl);
                        $opr_party_name = $opList;
                        $oprprtqr = mysqli_query($con, "SELECT z.pname FROM `prj_optr_payrqst` x LEFT JOIN `prj_project` z ON x.`projectid`= z.`id` WHERE x.`pay_request_id`='$fetch->pay_request_id'");
                        $fthopr = mysqli_fetch_object($oprprtqr);
                        $projectname = !empty($fetch->project_id) ? getDtls($con,'pname', 'prj_project', 'id', $fetch->project_id) : 'Not Available';
                        $subprojectname = !empty($fetch->sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->sub_project_id): 'Not Available';
                        $request_num = $fetch->req_no;
                        $btn = '<a href="' . htmlspecialchars(SITE_URL) . '/basic/expense/panel/payment_reqst_by_me/viewpayreq.php?id=' . 
                        htmlspecialchars($fetch->exp_id).'" target="_blank" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                        <i class="fa-solid fa-eye"></i> View </a>';
                        break;
                    default:
                        $tablename = "";
                        $columnname = "";
                        $btn = "";
                }
                if($requestfor == "Others"){
                  $partyname = $ot_party_name;
                }else if($requestfor == "Rent"){
                  $partyname = $rent_party_name;
                }else if($requestfor == "Operator"){
                  $partyname = $opr_party_name;
                }
                else{
                  $partyname = (!empty($fetch->party_name) && !empty($tablename) && !empty($columnname)) ? getDtls($con, $columnname, $tablename, 'id', $fetch->party_name) : 'Not Available';
                }
                $output .= '<tr>';
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td>'.$organ_name.'</td>';
                $output .= '<td class="text-center wrap-text">'.$request_num.'</td>
                   <td class="text-center wrap-text">'.$partyname.'</td>
                   <td class="text-center">'.$req_by.'</td>
                   <td class="text-center">'.$req_dts.'</td>
                   <td class="text-center">'.$fetch->payreq_amt.'</td>
                   <td class="text-center">'.$projectname.'</td>
                   <td class="text-center">'.$subprojectname.'</td>
                   <td class="text-center">'.$btn.'</td>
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