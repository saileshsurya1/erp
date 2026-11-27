
<?php 
  require_once('../config.php'); 

  $table_first_html=''; $table_second_html='';$i=0;
  $wheresql_first=''; $wheresql_second='';
  // print_r($_POST);
  
  if ($_POST['organ_id']=='' && $_POST['project_id']=='' && $_POST['subproject_id']=='' && $_POST['bill_type']=='' && $_POST['from_date']=='' && $_POST['to_date']=='') 
  {
    $wheresql_first .=  "WHERE first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
  }

  if ($_POST['organ_id']!=='' && $_POST['project_id']=='' && $_POST['subproject_id']=='' && $_POST['bill_type']=='' && $_POST['from_date']=='' && $_POST['to_date']=='') 
  {
    $wheresql_first .= "WHERE `orgn` = '".$_POST['organ_id']."' AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND `orgn` = '".$_POST['organ_id']."'  ORDER BY dated ASC";
  }

  if ($_POST['organ_id']=='' && $_POST['project_id']=='' && $_POST['subproject_id']=='' && $_POST['bill_type']!=='' && $_POST['from_date']=='' && $_POST['to_date']=='') 
  {
    $wheresql_first .= "WHERE  bill_type = '".$_POST['bill_type']."' AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['bill_type']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND  bill_type = '' ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['bill_type']."' ";
    }
  }

  if ($_POST['organ_id']=='' && $_POST['project_id']=='' && $_POST['subproject_id']=='' && $_POST['bill_type']=='' && $_POST['from_date']!=='' && $_POST['to_date']!=='') 
  {
    $wheresql_first .= "WHERE (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
  }

  if ($_POST['organ_id']!=='' && $_POST['project_id']=='' && $_POST['subproject_id']=='' && $_POST['bill_type']!=='' && $_POST['from_date']=='' && $_POST['to_date']=='') 
  {
    $wheresql_first .= "WHERE  orgn = '".$_POST['organ_id']."' AND bill_type = '".$_POST['bill_type']."' AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['bill_type']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND orgn = '".$_POST['organ_id']."' AND bill_type = '' ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['bill_type']."' ";
    }
  }

  if ($_POST['organ_id']!=='' && $_POST['project_id']=='' && $_POST['subproject_id']=='' && $_POST['bill_type']=='' && $_POST['from_date']!=='' && $_POST['to_date']!=='') 
  {
    $wheresql_first .= "WHERE  orgn = '".$_POST['organ_id']."' AND (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE  orgn = '".$_POST['organ_id']."' AND (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
  }

  if ($_POST['organ_id']=='' && $_POST['project_id']=='' && $_POST['subproject_id']=='' && $_POST['bill_type']!=='' && $_POST['from_date']!=='' && $_POST['to_date']!=='') 
  {
    $wheresql_first .= "WHERE bill_type = '".$_POST['bill_type']."' AND (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['bill_type']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') AND bill_type = '' ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['bill_type']."' ";
    }
  }

  if ($_POST['organ_id']!=='' && $_POST['project_id']=='' && $_POST['subproject_id']=='' && $_POST['bill_type']!=='' && $_POST['from_date']!=='' && $_POST['to_date']!=='') 
  {
    $wheresql_first .= "WHERE orgn = '".$_POST['organ_id']."' AND bill_type = '".$_POST['bill_type']."' AND (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['bill_type']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND orgn = '".$_POST['organ_id']."' AND bill_type = '' AND (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['bill_type']."' ";
    }
  }

  if ($_POST['organ_id']!=='' && $_POST['project_id']!=='' && $_POST['subproject_id']=='' && $_POST['bill_type']=='' && $_POST['from_date']=='' && $_POST['to_date']=='') 
  {
    $wheresql_first .= "WHERE  project_id = '".$_POST['project_id']."' AND orgn = '".$_POST['organ_id']."' AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND  project_id = '".$_POST['project_id']."' AND orgn = '".$_POST['organ_id']."' ORDER BY dated ASC";
  }

  if ($_POST['organ_id']!=='' && $_POST['project_id']!=='' && $_POST['subproject_id']!=='' && $_POST['bill_type']=='' && $_POST['from_date']=='' && $_POST['to_date']=='') 
  {
    $wheresql_first .= "WHERE  orgn = '".$_POST['organ_id']."' AND project_id = '".$_POST['project_id']."' AND sp_id = '".$_POST['subproject_id']."' AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND orgn = '".$_POST['organ_id']."' AND project_id = '".$_POST['project_id']."' AND sp_id = '".$_POST['subproject_id']."' ORDER BY dated ASC";
  }

  if ($_POST['organ_id']!=='' && $_POST['project_id']!=='' && $_POST['subproject_id']=='' && $_POST['bill_type']!=='' && $_POST['from_date']=='' && $_POST['to_date']=='') 
  {
    $wheresql_first .= "WHERE  project_id = '".$_POST['project_id']."' AND orgn = '".$_POST['organ_id']."' AND bill_type = '".$_POST['bill_type']."' AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['bill_type']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND  project_id = '".$_POST['project_id']."' AND orgn = '".$_POST['organ_id']."' AND bill_type = '' ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['bill_type']."' ";
    }
  }

  if ($_POST['organ_id']!=='' && $_POST['project_id']!=='' && $_POST['subproject_id']=='' && $_POST['bill_type']!=='' && $_POST['from_date']!=='' && $_POST['to_date']!=='') 
  {
    $wheresql_first .= "WHERE  project_id = '".$_POST['project_id']."' AND orgn = '".$_POST['organ_id']."' AND bill_type = '".$_POST['bill_type']."' AND (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['bill_type']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND  project_id = '".$_POST['project_id']."' AND orgn = '".$_POST['organ_id']."' AND bill_type = '' AND (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['bill_type']."' ";
    }
  }

  if ($_POST['organ_id']!=='' && $_POST['project_id']!=='' && $_POST['subproject_id']=='' && $_POST['bill_type']=='' && $_POST['from_date']!=='' && $_POST['to_date']!=='') 
  {
    $wheresql_first .= "WHERE  project_id = '".$_POST['project_id']."' AND orgn = '".$_POST['organ_id']."' AND (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND  project_id = '".$_POST['project_id']."' AND orgn = '".$_POST['organ_id']."' AND (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') ORDER BY dated ASC";
  }

  if ($_POST['organ_id']!=='' && $_POST['project_id']!=='' && $_POST['subproject_id']!=='' && $_POST['bill_type']=='' && $_POST['from_date']!=='' && $_POST['to_date']!=='') 
  {
    $wheresql_first .= "WHERE orgn = '".$_POST['organ_id']."' AND project_id = '".$_POST['project_id']."' AND sp_id = '".$_POST['subproject_id']."' AND (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    $wheresql_second .= "WHERE orgn = '".$_POST['organ_id']."' AND project_id = '".$_POST['project_id']."' AND sp_id = '".$_POST['subproject_id']."' AND (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
  }

  if ($_POST['organ_id']!=='' && $_POST['project_id']!=='' && $_POST['subproject_id']!=='' && $_POST['bill_type']!=='' && $_POST['from_date']=='' && $_POST['to_date']=='') 
  {
    $wheresql_first .= "WHERE orgn = '".$_POST['organ_id']."' AND project_id = '".$_POST['project_id']."' AND sp_id = '".$_POST['subproject_id']."' AND bill_type = '".$_POST['bill_type']."' AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['bill_type']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND orgn = '".$_POST['organ_id']."' AND project_id = '".$_POST['project_id']."' AND sp_id = '".$_POST['subproject_id']."' AND bill_type = '' ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['bill_type']."' ";
    }
  }

  if ($_POST['organ_id']!=='' && $_POST['project_id']!=='' && $_POST['subproject_id']!=='' && $_POST['bill_type']!=='' && $_POST['from_date']!=='' && $_POST['to_date']!=='') 
  {
    $wheresql_first .= "WHERE orgn = '".$_POST['organ_id']."' AND project_id = '".$_POST['project_id']."' AND sp_id = '".$_POST['subproject_id']."' AND bill_type = '".$_POST['bill_type']."' AND (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') AND first_approve_status='1' AND second_approve_status='1' ORDER BY dated ASC";
    if ($_POST['bill_type']==4) 
    {
      $wheresql_second .= "WHERE first_approve_status='1' AND second_approve_status='1' AND orgn = '".$_POST['organ_id']."' AND project_id = '".$_POST['project_id']."' AND sp_id = '".$_POST['subproject_id']."' AND bill_type = '' AND (DATE(dated) BETWEEN '".$_POST['from_date']."' AND '".$_POST['to_date']."') ORDER BY dated ASC";
    }
    else
    {
      $wheresql_second .= "WHERE bill_type = '".$_POST['bill_type']."' ";
    }
  }

  $result1 = mysqli_query($con, "SELECT * FROM `prj_billprint` ".$wheresql_first);
  // echo "SELECT * FROM `prj_billprint` ".$wheresql;
  $result2 = mysqli_query($con, "SELECT * FROM `coll_cmc_billprint` ".$wheresql_second);

  $table_first_html.='
    <table>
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
        $bill_type="Work";
      }
      if ($table_sales->bill_type=='2') 
      {
        $bill_type="Supply";
      }
      if ($table_sales->bill_type=='3') 
      {
        $bill_type="Trial run";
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
            <td>'.$bill_type.'</td>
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

  if ($_POST['getvaltype']=='excel') 
  {
    // header("Content-type: application/octet-stream"); 
    // header("Content-Disposition: attachment; filename=Sales Report.xls");
    echo $table_first_html.$table_second_html;
  }

  if ($_POST['getvaltype']=='print') 
  {
    echo $table_first_html.$table_second_html;
  }
 
?>



    












    








