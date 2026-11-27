<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');
?>
<?php 

if (session_id() == ""){
      session_start(); 
    }
$sessionid = $_SESSION['ERP_SESS_ID'];



$limit = $_POST['limit'];
$page = 1;
if($_POST['page']){
if($_POST['page'] > 1)
{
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

//From here changes start as per requirment

  if ($pageName == "loan_statement") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
              
              //for data fetching...
        $req_id=$fetch->req_id;
        $loan_id=$fetch->loan_id;
        $loan_date=date('d-m-Y H:i:s', strtotime($fetch->loan_date));
        $created_by = $fetch->fullname;
        $loc_name = $fetch->lname;
        $dept = $fetch->dept_name;
        $org = $fetch->organisation;
        $app_amount = $fetch->approved_amount;

        $disbursamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as disburseamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");
                                          
         $disbursamtrw = mysqli_num_rows($disbursamt);
         $disbursamtrs = mysqli_fetch_object($disbursamt);
         $disbursamount = $disbursamtrs->disburseamount;
         if($disbursamtrw>0 && $disbursamount !== NULL){
            $loan_taken = $disbursamount;
         }else{
            $loan_taken = 0;
         }



         $req_id1=$fetch->req_id;
         $loan_id1=$fetch->loan_id;
           //-----------------------------Checking loan id present in table or not
          // Fetching sum of total credit amount.
           $creditamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as creditamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
           $creditamtrw = mysqli_num_rows($creditamt);
           $creditamtrs = mysqli_fetch_object($creditamt);
           $creditamount = $creditamtrs->creditamount;

          // Fetching sum of total paid amount from monthly EMI payment.
           $emipaidamt = mysqli_query($con,"SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_advloan_emi_month_details` WHERE `loan_id`='$fetch->loan_id' AND `pay_status`='3'");
           $emipaidamtrw = mysqli_num_rows($emipaidamt);
           $emipaidamtrs = mysqli_fetch_object($emipaidamt);
           $emipaidamount = $emipaidamtrs->emipaidamount;

          if($creditamtrw>0){
              $creditamount = $creditamount;
          }else{
               $creditamount =0;
          }

          if($emipaidamtrw>0){
              $emipaidamount = $emipaidamount;
          }else{
              $emipaidamount =0;
          }

          $paidamount = $creditamount + $emipaidamount;                 
          $balance = $disbursamount-$paidamount;

                    
                    
                    
          
        
                $output .= '<tr class="text-center">
                                <td>' . $i++ . '</td>
                                <td>' . $req_id . '</td>
                                <td>' . $loan_id . '</td>
                                <td>' . $loan_date . '</td>
                                <td>' . $created_by . '</td>
                                <td>' . $org . '</td>
                                <td>' . $dept . '</td>
                                <td>' . $loc_name . '</td>
                                <td>' . $app_amount . '</td>
                                <td>' . $loan_taken . '</td>
                                <td class="text-success"><b>' . $paidamount . '</b></td>
                                <td class="text-danger"><b>' . $balance . '</b></td>';

                      $output .='<td><a href="view_emi_details.php?id='.$fetch->req_id.'">
                                    <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                                  </a>';
                      $output .='</td> 
                            </tr>';

            
            }
      }
}

   
   
//changes end here 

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
    }
    else
    {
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
    </li>
    ';

    $previous_id = $page_array[$count] - 1;
    if($previous_id > 0)
    {
      $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
    }
    else
    {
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
      </li>
        ';
    }
    else
    {
      $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
    }
  }
  else
  {
    if($page_array[$count] == '...')
    {
      $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
    }
    else
    {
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
if($pageName == "PTI Apprv"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);
?>
