<?php 
  require_once('../config.php'); 
  require_once("mpdf/mpdf.php");

  $table_first_html=''; $table_second_html='';$i=0;
  $wheresql_first=''; $wheresql_second='';  $msg='';
  // print_r($_POST);
  
  if ($_POST['organisation_id']=='' && $_POST['pdf_project']=='' && $_POST['pdf_subproject']=='' && $_POST['pdf_billtype']=='' && $_POST['pdf_fromdate']=='' && $_POST['pdf_todate']=='') 
  {
    $wheresql_first .=  "WHERE first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']!=='' && $_POST['pdf_project']=='' && $_POST['pdf_subproject']=='' && $_POST['pdf_billtype']=='' && $_POST['pdf_fromdate']=='' && $_POST['pdf_todate']=='') 
  {
    $wheresql_first .= "WHERE `orgn` = '".$_POST['organisation_id']."' AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND `orgn` = '".$_POST['organisation_id']."'  ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']=='' && $_POST['pdf_project']=='' && $_POST['pdf_subproject']=='' && $_POST['pdf_billtype']!=='' && $_POST['pdf_fromdate']=='' && $_POST['pdf_todate']=='') 
  {
    $wheresql_first .= "WHERE  bill_type = '".$_POST['pdf_billtype']."' AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['pdf_billtype']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND  bill_type = '' ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['pdf_billtype']."' ";
    }
  }

  if ($_POST['organisation_id']=='' && $_POST['pdf_project']=='' && $_POST['pdf_subproject']=='' && $_POST['pdf_billtype']=='' && $_POST['pdf_fromdate']!=='' && $_POST['pdf_todate']!=='') 
  {
    $wheresql_first .= "WHERE (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']!=='' && $_POST['pdf_project']=='' && $_POST['pdf_subproject']=='' && $_POST['pdf_billtype']!=='' && $_POST['pdf_fromdate']=='' && $_POST['pdf_todate']=='') 
  {
    $wheresql_first .= "WHERE  orgn = '".$_POST['organisation_id']."' AND bill_type = '".$_POST['pdf_billtype']."' AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['pdf_billtype']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND orgn = '".$_POST['organisation_id']."' AND bill_type = '' ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['pdf_billtype']."' ";
    }
  }

  if ($_POST['organisation_id']!=='' && $_POST['pdf_project']=='' && $_POST['pdf_subproject']=='' && $_POST['pdf_billtype']=='' && $_POST['pdf_fromdate']!=='' && $_POST['pdf_todate']!=='') 
  {
    $wheresql_first .= "WHERE  orgn = '".$_POST['organisation_id']."' AND (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE  orgn = '".$_POST['organisation_id']."' AND (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']=='' && $_POST['pdf_project']=='' && $_POST['pdf_subproject']=='' && $_POST['pdf_billtype']!=='' && $_POST['pdf_fromdate']!=='' && $_POST['pdf_todate']!=='') 
  {
    $wheresql_first .= "WHERE bill_type = '".$_POST['pdf_billtype']."' AND (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['pdf_billtype']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') AND bill_type = '' ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['pdf_billtype']."' ";
    }
  }

  if ($_POST['organisation_id']!=='' && $_POST['pdf_project']=='' && $_POST['pdf_subproject']=='' && $_POST['pdf_billtype']!=='' && $_POST['pdf_fromdate']!=='' && $_POST['pdf_todate']!=='') 
  {
    $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND bill_type = '".$_POST['pdf_billtype']."' AND (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['pdf_billtype']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND orgn = '".$_POST['organisation_id']."' AND bill_type = '' AND (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['pdf_billtype']."' ";
    }
  }

  if ($_POST['organisation_id']!=='' && $_POST['pdf_project']!=='' && $_POST['pdf_subproject']=='' && $_POST['pdf_billtype']=='' && $_POST['pdf_fromdate']=='' && $_POST['pdf_todate']=='') 
  {
    $wheresql_first .= "WHERE  project_id = '".$_POST['pdf_project']."' AND orgn = '".$_POST['organisation_id']."' AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND  project_id = '".$_POST['pdf_project']."' AND orgn = '".$_POST['organisation_id']."' ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']!=='' && $_POST['pdf_project']!=='' && $_POST['pdf_subproject']!=='' && $_POST['pdf_billtype']=='' && $_POST['pdf_fromdate']=='' && $_POST['pdf_todate']=='') 
  {
    $wheresql_first .= "WHERE  orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['pdf_project']."' AND sp_id = '".$_POST['pdf_subproject']."' AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['pdf_project']."' AND sp_id = '".$_POST['pdf_subproject']."' ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']!=='' && $_POST['pdf_project']!=='' && $_POST['pdf_subproject']=='' && $_POST['pdf_billtype']!=='' && $_POST['pdf_fromdate']=='' && $_POST['pdf_todate']=='') 
  {
    $wheresql_first .= "WHERE  project_id = '".$_POST['pdf_project']."' AND orgn = '".$_POST['organisation_id']."' AND bill_type = '".$_POST['pdf_billtype']."' AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['pdf_billtype']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND  project_id = '".$_POST['pdf_project']."' AND orgn = '".$_POST['organisation_id']."' AND bill_type = '' ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['pdf_billtype']."' ";
    }
  }

  if ($_POST['organisation_id']!=='' && $_POST['pdf_project']!=='' && $_POST['pdf_subproject']=='' && $_POST['pdf_billtype']!=='' && $_POST['pdf_fromdate']!=='' && $_POST['pdf_todate']!=='') 
  {
    $wheresql_first .= "WHERE  project_id = '".$_POST['pdf_project']."' AND orgn = '".$_POST['organisation_id']."' AND bill_type = '".$_POST['pdf_billtype']."' AND (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['pdf_billtype']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND  project_id = '".$_POST['pdf_project']."' AND orgn = '".$_POST['organisation_id']."' AND bill_type = '' AND (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['pdf_billtype']."' ";
    }
  }

  if ($_POST['organisation_id']!=='' && $_POST['pdf_project']!=='' && $_POST['pdf_subproject']=='' && $_POST['pdf_billtype']=='' && $_POST['pdf_fromdate']!=='' && $_POST['pdf_todate']!=='') 
  {
    $wheresql_first .= "WHERE  project_id = '".$_POST['pdf_project']."' AND orgn = '".$_POST['organisation_id']."' AND (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND  project_id = '".$_POST['pdf_project']."' AND orgn = '".$_POST['organisation_id']."' AND (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']!=='' && $_POST['pdf_project']!=='' && $_POST['pdf_subproject']!=='' && $_POST['pdf_billtype']=='' && $_POST['pdf_fromdate']!=='' && $_POST['pdf_todate']!=='') 
  {
    $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['pdf_project']."' AND sp_id = '".$_POST['pdf_subproject']."' AND (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['pdf_project']."' AND sp_id = '".$_POST['pdf_subproject']."' AND (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']!=='' && $_POST['pdf_project']!=='' && $_POST['pdf_subproject']!=='' && $_POST['pdf_billtype']!=='' && $_POST['pdf_fromdate']=='' && $_POST['pdf_todate']=='') 
  {
    $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['pdf_project']."' AND sp_id = '".$_POST['pdf_subproject']."' AND bill_type = '".$_POST['pdf_billtype']."' AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['pdf_billtype']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['pdf_project']."' AND sp_id = '".$_POST['pdf_subproject']."' AND bill_type = '' ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['pdf_billtype']."' ";
    }
  }

  if ($_POST['organisation_id']!=='' && $_POST['pdf_project']!=='' && $_POST['pdf_subproject']!=='' && $_POST['pdf_billtype']!=='' && $_POST['pdf_fromdate']!=='' && $_POST['pdf_todate']!=='') 
  {
    $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['pdf_project']."' AND sp_id = '".$_POST['pdf_subproject']."' AND bill_type = '".$_POST['pdf_billtype']."' AND (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['pdf_billtype']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['pdf_project']."' AND sp_id = '".$_POST['pdf_subproject']."' AND bill_type = '' AND (DATE(dated) BETWEEN '".$_POST['pdf_fromdate']."' AND '".$_POST['pdf_todate']."') ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['pdf_billtype']."' ";
    }
  }

  $result1 = mysqli_query($con, "SELECT * FROM `prj_billprint` ".$wheresql_first);
  // echo "SELECT * FROM `prj_billprint` ".$wheresql."<br>";
  $result2 = mysqli_query($con, "SELECT * FROM `coll_cmc_billprint` ".$wheresql_second);
  // echo "SELECT * FROM `coll_cmc_billprint` ".$wheresql_second;

  $table_first_html.='
    <table class="table table-hover table-bordered">
        <thead>
          <tr>
            <td>S/N</td>
            <td>Organisation</td>
            <td>Date</td>
            <td>Invoice No.</td>
            <td>Party Name</td>
            <td>PAN No.</td>
            <td>GSTIN</td>
            <td>Bill Type</td>
            <td>Project</td>
            <td>Sub Project</td>
            <td>Basic Value</td>
            <td>CGST Amount</td>
            <td>SGST Amount</td>
            <td>IGST Amount</td>
            <td>Total Tax</td>
            <td>Total Value</td>
          </tr>
        </thead>
    <tbody>';

  if($result1->num_rows > 0)
  {
    while($table_sales = mysqli_fetch_object($result1))
    {
      $i++;

      $organisation = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE id='".$table_sales->orgn."' ");
      $result_organ = mysqli_fetch_object($organisation);

      $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$table_sales->project_id."'");
      $result_project = mysqli_fetch_object($project);

      $subproject = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$table_sales->sp_id."'");
      $result_subproject = mysqli_fetch_object($subproject);

      $sql_total = mysqli_query($con,"SELECT SUM(x.total_unit) AS totalunit, SUM(x.rate) AS sum_rate, SUM(x.igst) AS sum_igst, SUM(x.cgst) AS sum_cgst, SUM(x.sgst) AS sum_sgst, SUM(x.gst_val) AS sum_gst_amt, SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.unique_id='".$table_sales->unique_id."' ");
      $fetch_total = mysqli_fetch_object($sql_total);

      //for sgst amount
      $gst_amount_detail = mysqli_query($con,"SELECT x.*,y.* FROM prj_amt_details x, fin_gst_slab y WHERE x.unique_id = '".$table_sales->unique_id."' AND x.sgst!='' AND x.sgst = y.id ");
      if ($gst_amount_detail->num_rows>0) 
      {
        $totalsgst=[];
        foreach ($gst_amount_detail as $key => $gstvalue) 
        {
          $totalsgst['uniqueid']=$gstvalue['unique_id'];
          $totalsgst['sgstamount'][$key]=$gstvalue['total_unit'] * $gstvalue['rate'] * $gstvalue['intstrate'] / 100;
        }    
        $sgst_amnt=array_sum($totalsgst['sgstamount']);
      }
      else
      {
        $sgst_amnt= "0.00";
      }

      //for cgst amount
      $cgst_amount_detail = mysqli_query($con,"SELECT x.*,y.* FROM prj_amt_details x, fin_gst_slab y WHERE x.unique_id = '".$table_sales->unique_id."' AND x.cgst!='' AND x.cgst = y.id ");
      if ($cgst_amount_detail->num_rows>0) 
      {
        $totalcgst=[];
        foreach ($cgst_amount_detail as $key => $cgstvalue) 
        {
          $totalcgst['uniqueid']=$cgstvalue['unique_id'];
          $totalcgst['cgstamount'][$key]=$cgstvalue['total_unit'] * $cgstvalue['rate'] * $cgstvalue['intstrate'] / 100;
        }
        $cgst_amnt=array_sum($totalcgst['cgstamount']);
      }
      else
      {
        $cgst_amnt="0.00";
      }

      //for igst amount
      $igst_amount_detail = mysqli_query($con,"SELECT x.*,y.* FROM prj_amt_details x, fin_gst_slab y WHERE x.unique_id = '".$table_sales->unique_id."' AND x.igst!='' AND x.igst = y.id ");
      if ($igst_amount_detail->num_rows>0) 
      {
        $totaligst=[];
        foreach ($igst_amount_detail as $key => $igstvalue) 
        {
          $totaligst['uniqueid']=$igstvalue['unique_id'];
          $totaligst['igstamount'][$key]=$igstvalue['total_unit'] * $igstvalue['rate'] * $igstvalue['intstrate'] / 100;
        }
        $igst_amnt=array_sum($totaligst['igstamount']);
      }
      else
      {
        $igst_amnt="0.00";
      }


      if ($table_sales->bill_type=='1') 
      {
        $pdf_billtype="Work";
      }
      if ($table_sales->bill_type=='2') 
      {
        $pdf_billtype="Supply";
      }
      if ($table_sales->bill_type=='3') 
      {
        $pdf_billtype="Trial run";
      }

      $table_first_html.='
          <tr>
            <td>'.$i.'</td>
            <td>'.$result_organ->organisation.'</td>
            <td>'.date("d-m-Y", strtotime($table_sales->dated)).'</td>
            <td>'.$table_sales->inv_no.'</td>
            <td>'.$table_sales->client_name.'</td>
            <td>'.$table_sales->pan_no.'</td>
            <td>'.$table_sales->gstn_no.'</td>
            <td>'.$pdf_billtype.'</td>
            <td>'.$result_project->pname.'</td>
            <td>'.$result_subproject->spname.'</td>
            <td style="text-align:right;">'.number_format($fetch_total->sum_amt-$fetch_total->sum_gst_amt,2).'</td>
            <td style="text-align:right;">'.number_format($cgst_amnt,2).'</td>
            <td style="text-align:right;">'.number_format($sgst_amnt,2).'</td>
            <td style="text-align:right;">'.number_format($igst_amnt,2).'</td>
            <td style="text-align:right;">'.number_format($fetch_total->sum_gst_amt,2).'</td>
            <td style="text-align:right;">'.number_format($fetch_total->sum_amt,2).'</td>
          </tr>';
    }
  }

//for cmc
  $row_count=$result1->num_rows;
  if($result2->num_rows > 0)
  {
    while($cmcreport_sales = mysqli_fetch_object($result2))
    {
      $row_count++;
      $organisation = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE id='".$cmcreport_sales->orgn."' ");
      $result_organ = mysqli_fetch_object($organisation);

      $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$cmcreport_sales->project_id."'");
      $result_project = mysqli_fetch_object($project);

      $subproject = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$cmcreport_sales->sp_id."'");
      $result_subproject = mysqli_fetch_object($subproject);

      $sql_total = mysqli_query($con,"SELECT SUM(x.total_unit) AS totalunit, SUM(x.rate) AS sum_rate, SUM(x.igst) AS sum_igst, SUM(x.cgst) AS sum_cgst, SUM(x.sgst) AS sum_sgst, SUM(x.gst_val) AS sum_gst_amt, SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details x,coll_cmc_billprint y WHERE x.unique_id=y.unique_id AND y.unique_id='".$cmcreport_sales->unique_id."' ");
      $fetch_total = mysqli_fetch_object($sql_total);

      //for sgst amount
      $gst_amount_detail = mysqli_query($con,"SELECT x.*,y.* FROM coll_cmc_amt_details x, fin_gst_slab y WHERE x.unique_id = '".$cmcreport_sales->unique_id."' AND x.sgst!='' AND x.sgst = y.id ");
      if ($gst_amount_detail->num_rows>0) 
      {
        $totalsgst=[];
        foreach ($gst_amount_detail as $key => $gstvalue) 
        {
          $totalsgst['uniqueid']=$gstvalue['unique_id'];
          $totalsgst['sgstamount'][$key]=$gstvalue['total_unit'] * $gstvalue['rate'] * $gstvalue['intstrate'] / 100;
        }    
        $sgst_amnt=array_sum($totalsgst['sgstamount']);
      }
      else
      {
        $sgst_amnt= "0.00";
      }

      //for cgst amount
      $cgst_amount_detail = mysqli_query($con,"SELECT x.*,y.* FROM coll_cmc_amt_details x, fin_gst_slab y WHERE x.unique_id = '".$cmcreport_sales->unique_id."' AND x.cgst!='' AND x.cgst = y.id ");
      if ($cgst_amount_detail->num_rows>0) 
      {
        $totalcgst=[];
        foreach ($cgst_amount_detail as $key => $cgstvalue) 
        {
          $totalcgst['uniqueid']=$cgstvalue['unique_id'];
          $totalcgst['cgstamount'][$key]=$cgstvalue['total_unit'] * $cgstvalue['rate'] * $cgstvalue['intstrate'] / 100;
        }
        $cgst_amnt=array_sum($totalcgst['cgstamount']);
      }
      else
      {
        $cgst_amnt="0.00";
      }

      //for igst amount
      $igst_amount_detail = mysqli_query($con,"SELECT x.*,y.* FROM coll_cmc_amt_details x, fin_gst_slab y WHERE x.unique_id = '".$cmcreport_sales->unique_id."' AND x.igst!='' AND x.igst = y.id ");
      if ($igst_amount_detail->num_rows>0) 
      {
        $totaligst=[];
        foreach ($igst_amount_detail as $key => $igstvalue) 
        {
          $totaligst['uniqueid']=$igstvalue['unique_id'];
          $totaligst['igstamount'][$key]=$igstvalue['total_unit'] * $igstvalue['rate'] * $igstvalue['intstrate'] / 100;
        }
        $igst_amnt=array_sum($totaligst['igstamount']);
      }
      else
      {
        $igst_amnt="0.00";
      }

      $table_second_html.='
          <tr>
            <td>'.$row_count.'</td>
            <td>'.$result_organ->organisation.'</td>
            <td>'.date("d-m-Y", strtotime($cmcreport_sales->dated)).'</td>
            <td>'.$cmcreport_sales->inv_no.'</td>
            <td>'.$cmcreport_sales->client_name.'</td>
            <td>'.$cmcreport_sales->pan_no.'</td>
            <td>'.$cmcreport_sales->gstn_no.'</td>
            <td>CMC</td>
            <td>'.$result_project->pname.'</td>
            <td>'.$result_subproject->spname.'</td>
            <td style="text-align:right;">'.number_format($fetch_total->sum_amt-$fetch_total->sum_gst_amt,2).'</td>
            <td style="text-align:right;">'.number_format($cgst_amnt,2).'</td>
            <td style="text-align:right;">'.number_format($sgst_amnt,2).'</td>
            <td style="text-align:right;">'.number_format($igst_amnt,2).'</td>
            <td style="text-align:right;">'.number_format($fetch_total->sum_gst_amt,2).'</td>
            <td style="text-align:right;">'.number_format($fetch_total->sum_amt,2).'</td>
          </tr>';
    }
  }

  $table_second_html.='
    </tbody>
  </table>';

  $mpdf = new mPDF('c',    // mode - default ''
   '',    // format - A4, for example, default ''
   0,     // font size - default 0
   '',    // default font family
   15,    // margin_left
   15,    // margin right
   16,    // margin top
   16,    // margin bottom
   9,     // margin header
   9,     // margin footer
   'P');  // L - landscape, P - portrait
   
  // Define the Header/Footer before writing anything so they appear on the first page
  $mpdf->SetHTMLHeader('
  <div style="text-align: center; font-weight: bold;">
      Sales list Data Report 
  </div>');
   // Set a simple Footer including the page number
  $mpdf->setFooter('{PAGENO}');    
  ob_start();  
  
  $msg.='<html>
          <head>
            <link href="../css/bootstrap.min.css" rel="stylesheet">
          </head>
          <body>';
  $msg.=$table_first_html.$table_second_html;
  $msg.='</body>
        </html>';

  // //call watermark content and image
  // $content = ob_get_contents();
  $mpdf->SetWatermarkText('Surya International');
  $mpdf->showWatermarkText = true;
  $mpdf->watermarkTextAlpha = 0.1;
  $mpdf->WriteHTML($msg);
  ob_end_clean();

  //save the file put which location you need folder/filname
  $pdfString =$mpdf->Output("Sales Report".date("Y-m-d").".pdf", 'D');
  exit();

 
?>



    












    








