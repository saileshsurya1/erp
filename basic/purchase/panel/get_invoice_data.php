<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

  function amountCalcultion($con, $unique_id, $invNo){
      $total_amount = 0;
      $qrt12 = mysqli_query($con,"SELECT y.`dispatched_qty` as dsq, y.`modl_id` as matId, y.`po_no` FROM `prj_dispatch_initial_po_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  a.`unique_id` = '$unique_id' AND y.`ref_inv_no` = '$invNo'");
      while($ftc12 = mysqli_fetch_object($qrt12)){
          $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$ftc12->matId' AND z.`po_no` = '$ftc12->po_no' AND y.`status`='1'");
          $fetchmat = mysqli_fetch_object($ftch_mat);
          $amount = $ftc12->dsq*$fetchmat->rate;
          $gst_amount = ($ftc12->dsq*$fetchmat->rate*$fetchmat->gst_rate)/100;
          $total_amount = $total_amount + ($amount+$gst_amount);
      }
     return 'Rs. ' .round($total_amount);
  }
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

// $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

$statement = mysqli_query($con, $query);
// $statement->execute();
 $total_data = mysqli_num_rows($statement);
$output ="";
$output1 ="";
    if ($total_data > 0) {
      $i = $start + 1;
       $sl = 0;
       while ($fetch = mysqli_fetch_object($statement)) {
                  $unqId = $fetch->unqId;
                  $pid = $fetch->pid;
                  $po_strings=$fetch->po_numbers;
                  $po_stringss=explode(",",$po_strings);
                  $invc_dte=$fetch->invc_dte;
                  $inv_no=$fetch->inv_no;
                  $organisation=$fetch->organisation;
                  $inventory_name=$fetch->inventory_name;
                  $supplier_name=$fetch->supplier_name;
                  $amount=amountCalcultion($con, $unqId, $inv_no);


          if ($pageName == "invoice_list"){
            $all_prj_arr[] = array(
              "slno"=>$i,
              "unqId"=>$unqId,
              "pid"=>$pid,
              "invc_dte"=>$invc_dte,
              "inv_no"=>$inv_no,
              "po_string"=>$po_stringss,
              "organisation"=>$organisation,
              "inventory_name"=>$inventory_name,
              "supplier_name"=>$supplier_name,
              "amount"=>$amount,
            );
            $i++;
          }

      }
    }

    $ke = $sl = 0;
    $end = $limit * $page;
    if($total_data > 0){
      foreach ($all_prj_arr as $key => $value) {
        $sl++;
        if($ke>=$start && $ke<$end){
          if($pageName == "invoice_list"){
            $output .='<tr>
              <td>'.$sl.'</td>
              <td>'.date('d-m-Y', strtotime($value['invc_dte'])).'</td>
              <td>'.$value['inv_no'].'</td>
              <td>';
              foreach($value["po_string"] as $key => $v) {
                $poid_res = mysqli_query($con, "SELECT id FROM `prj_po_order` WHERE po_no='$v'");
                while($poid = mysqli_fetch_object($poid_res)) {
                    $output .= '<b><a class="openpomodal" data-toggle="modal" data-target="#poopenmodal" data-poid="'.$poid->id.'" style="cursor: pointer;">'.$v.'</a></b>';
                    if($key < count($value["po_string"]) - 1) {
                        $output .= ' <b>,</b> ';
                    }
                }
              }
              $output .='</td>
              <td>'.$value['organisation'].'</td>
              <td>'.$value['inventory_name'].'</td>
              <td>'.$value['supplier_name'].'</td>
              <td>'.$value['amount'].'</td>';
          }
        }
        $ke++;
      }
      if($sl==0){
        $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";

      }
    }else{
      $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
    }



// changes end here

$string = "Showing ". $start ." to ". $end ." of ". $sl ." entries";


$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($sl/$limit);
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



