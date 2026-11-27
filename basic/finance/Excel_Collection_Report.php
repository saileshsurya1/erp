<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
$html_first='';$html_second='';$i=0;
$wheresql_first=''; $wheresql_second='';
  // print_r($_POST);exit;
if (isset($_POST['collection_excel'])) 
{
  if ($_POST['organisation_id']=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']=='' && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .=  "WHERE final_coll_status ='1' ORDER BY dated ASC";
      $wheresql_second .= "WHERE final_coll_status= '1' ORDER BY dated ASC";
  }

  //one filter 
  if ($_POST['organisation_id']!=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']=='' && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND final_coll_status ='1'  ORDER BY dated ASC";
      $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND final_coll_status= '1'  ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE  bill_type = '".$_POST['excel_billtype']."' AND  final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE final_coll_status= '1' AND  bill_type = '' AND final_coll_status ='1' ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }

  if ($_POST['organisation_id']=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']=='' && $_POST['excel_clientname']!=='' && $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE client_name = '".$_POST['excel_clientname']."' AND final_coll_status ='1'  ORDER BY dated ASC";
      $wheresql_second .= "WHERE client_name = '".$_POST['excel_clientname']."' AND final_coll_status= '1'  ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']==''  && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']!=='' && $_POST['excel_todate']!=='') 
  {
      $wheresql_first .= "WHERE (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND  final_coll_status ='1' ORDER BY dated ASC";
      $wheresql_second .= "WHERE (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
  }

  //two filter
  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']=='' && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE  orgn = '".$_POST['organisation_id']."' AND  project_id = '".$_POST['excel_project']."' AND  final_coll_status ='1'  ORDER BY dated ASC";
      $wheresql_second .= "WHERE  orgn = '".$_POST['organisation_id']."' AND  project_id = '".$_POST['excel_project']."' AND  final_coll_status ='1'  ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE  orgn = '".$_POST['organisation_id']."' AND bill_type = '".$_POST['excel_billtype']."' AND final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND bill_type = '' AND final_coll_status ='1'  ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']=='' && $_POST['excel_clientname']!=='' && $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE  orgn = '".$_POST['organisation_id']."' AND client_name = '".$_POST['excel_clientname']."' AND final_coll_status ='1' ORDER BY dated ASC";
      $wheresql_second .= "WHERE  orgn = '".$_POST['organisation_id']."' AND client_name = '".$_POST['excel_clientname']."' AND final_coll_status ='1' ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']=='' && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']!=='' && $_POST['excel_todate']!=='') 
  {
      $wheresql_first .= "WHERE  orgn = '".$_POST['organisation_id']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      $wheresql_second .= "WHERE  orgn = '".$_POST['organisation_id']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']!=='' && $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE bill_type = '".$_POST['excel_billtype']."' AND client_name = '".$_POST['excel_clientname']."' AND final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE bill_type = '' AND client_name = '".$_POST['excel_clientname']."' AND final_coll_status ='1'  ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }

  if ($_POST['organisation_id']=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']!=='' && $_POST['excel_todate']!=='') 
  {
      $wheresql_first .= "WHERE bill_type = '".$_POST['excel_billtype']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND bill_type = '' AND final_coll_status ='1' ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }

  if ($_POST['organisation_id']=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']=='' && $_POST['excel_clientname']!=='' && $_POST['excel_fromdate']!=='' && $_POST['excel_todate']!=='') 
  {
      $wheresql_first .= "WHERE  client_name = '".$_POST['excel_clientname']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      $wheresql_second .= "WHERE  client_name = '".$_POST['excel_clientname']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
  }

  //three filter
  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']!=='' && $_POST['excel_billtype']=='' && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE  orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND sp_id = '".$_POST['excel_subproject']."' AND final_coll_status ='1' ORDER BY dated ASC";
      $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND sp_id = '".$_POST['excel_subproject']."' AND final_coll_status ='1' ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND bill_type = '".$_POST['excel_billtype']."' AND final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND bill_type = '' AND final_coll_status ='1' ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']=='' && $_POST['excel_clientname']!=='' && $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE  orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND client_name = '".$_POST['excel_clientname']."' AND final_coll_status ='1' ORDER BY dated ASC";
      $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND client_name = '".$_POST['excel_clientname']."' AND final_coll_status ='1' ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']=='' && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']!=='' && $_POST['excel_todate']!=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']!=='' && $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND client_name = '".$_POST['excel_clientname']."' AND bill_type = '".$_POST['excel_billtype']."' AND final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND client_name = '".$_POST['excel_clientname']."' AND bill_type = '' AND final_coll_status ='1' ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']!=='' && $_POST['excel_todate']!=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND bill_type = '".$_POST['excel_billtype']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND bill_type = '' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']=='' && $_POST['excel_clientname']!=='' && $_POST['excel_fromdate']!=='' && $_POST['excel_todate']!=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND client_name = '".$_POST['excel_clientname']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND client_name = '".$_POST['excel_clientname']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
  }

  //four filter
  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']!=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']==''&& $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND sp_id = '".$_POST['excel_subproject']."' AND bill_type = '".$_POST['excel_billtype']."' AND final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND sp_id = '".$_POST['excel_subproject']."' AND bill_type = '' AND final_coll_status ='1' ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']!=='' && $_POST['excel_billtype']=='' && $_POST['excel_clientname']!==''  && $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE  orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND sp_id = '".$_POST['excel_subproject']."' AND client_name = '".$_POST['excel_clientname']."' AND final_coll_status ='1' ORDER BY dated ASC";
      $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND sp_id = '".$_POST['excel_subproject']."' AND client_name = '".$_POST['excel_clientname']."' AND final_coll_status ='1' ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']!=='' && $_POST['excel_billtype']=='' && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']!=='' && $_POST['excel_todate']!=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND sp_id = '".$_POST['excel_subproject']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND sp_id = '".$_POST['excel_subproject']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']!==''&& $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND client_name = '".$_POST['excel_clientname']."' AND bill_type = '".$_POST['excel_billtype']."' AND final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND client_name = '".$_POST['excel_clientname']."' AND bill_type = '' AND final_coll_status ='1' ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']!=='' && $_POST['excel_todate']!=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND bill_type = '".$_POST['excel_billtype']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE project_id = '".$_POST['excel_project']."' AND orgn = '".$_POST['organisation_id']."' AND bill_type = '' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']=='' && $_POST['excel_clientname']!=='' && $_POST['excel_fromdate']!=='' && $_POST['excel_todate']!=='') 
  {
      $wheresql_first .= "WHERE  orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND client_name = '".$_POST['excel_clientname']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND client_name = '".$_POST['excel_clientname']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']!=='' && $_POST['excel_fromdate']!=='' && $_POST['excel_todate']!=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND bill_type = '".$_POST['excel_billtype']."' AND client_name = '".$_POST['excel_clientname']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND bill_type = '' AND client_name = '".$_POST['excel_clientname']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }

  //fifth filter
  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']!=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']!=='' && $_POST['excel_fromdate']=='' && $_POST['excel_todate']=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND sp_id = '".$_POST['excel_subproject']."' AND bill_type = '".$_POST['excel_billtype']."' AND client_name = '".$_POST['excel_clientname']."' AND final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND sp_id = '".$_POST['excel_subproject']."' AND bill_type = '' AND client_name = '".$_POST['excel_clientname']."' AND final_coll_status ='1' ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']!=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']=='' && $_POST['excel_fromdate']!=='' && $_POST['excel_todate']!=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND sp_id = '".$_POST['excel_subproject']."' AND bill_type = '".$_POST['excel_billtype']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND sp_id = '".$_POST['excel_subproject']."' AND bill_type = '' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }

  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']!=='' && $_POST['excel_fromdate']!=='' && $_POST['excel_todate']!=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND client_name = '".$_POST['excel_clientname']."' AND bill_type = '".$_POST['excel_billtype']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND client_name = '".$_POST['excel_clientname']."' AND bill_type = '' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }

  // sixth filter
  if ($_POST['organisation_id']!=='' && $_POST['excel_project']!=='' && $_POST['excel_subproject']!=='' && $_POST['excel_billtype']!=='' && $_POST['excel_clientname']!=='' && $_POST['excel_fromdate']!=='' && $_POST['excel_todate']!=='') 
  {
      $wheresql_first .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND sp_id = '".$_POST['excel_subproject']."' AND bill_type = '".$_POST['excel_billtype']."' AND client_name = '".$_POST['excel_clientname']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      if ($_POST['excel_billtype']==4) 
      {
        $wheresql_second .= "WHERE orgn = '".$_POST['organisation_id']."' AND project_id = '".$_POST['excel_project']."' AND sp_id = '".$_POST['excel_subproject']."' AND bill_type = '' AND client_name = '".$_POST['excel_clientname']."' AND (DATE(dated) BETWEEN '".$_POST['excel_fromdate']."' AND '".$_POST['excel_todate']."') AND final_coll_status ='1' ORDER BY dated ASC";
      }
      else
      {
        $wheresql_second .= "WHERE bill_type = '".$_POST['excel_billtype']."' ";
      }
  }


  $sql_first = mysqli_query($con,"SELECT * FROM prj_billprint ".$wheresql_first);

  $sql_second = mysqli_query($con,"SELECT * FROM coll_cmc_billprint ".$wheresql_second);

  $html_first.='
      <table class="table table-bordered">
          <thead>
            <tr>
              <th>S/N</td>
              <th>DATE</td>
              <th>BILL NO</td>
              <th>INSTRUMENT DATE</th>
              <th>BILL TYPE</th>
              <th>PARTY NAME</th>
              <th>ORGANIZATION</th>  
              <th>PROJECT</th>
              <th>SUB PROJECT</th>
              <th style="text-align: right;">TOTAL BILL VALUE</th> 
              <th style="text-align: right;">COLLECTION AMOUNT</th> 
              <th style="text-align: right;">CASH RECEIVED</th>
              <th style="text-align: right;">SECURITY DEPOSIT</th>
              <th style="text-align: right;">EOT</th>
              <th style="text-align: right;">WITH HELD</th>
              <th style="text-align: right;">INCOME TAX TDS</th>
              <th style="text-align: right;">WORK CONTRACT TAX (WCT)</th>
              <th style="text-align: right;">GST TDS</th>
              <th style="text-align: right;">LABOUR CESS</th>
              <th style="text-align: right;">ROYALTY</th>
              <th style="text-align: right;">PENALTY</th>
              <th style="text-align: right;">OTHER CHARGES</th>
            </tr>
          </thead>
      <tbody>';


  foreach ($sql_first as $key => $fetch_first) 
  {
      // echo "<pre>";
      // print_r($fetch_first);
      $i++;

      $organisation = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE id='".$fetch_first['orgn']."' ");
      $result_organ = mysqli_fetch_object($organisation);

      $sql_proj = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='".$fetch_first['project_id']."' ");
      $fetch_proj = mysqli_fetch_object($sql_proj);
      // print_r($fetch_proj);

      $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='".$fetch_first['sp_id']."' ");
      $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);

      $collection=array();
      $coll_collection = mysqli_query($con,"SELECT * FROM coll_collection WHERE bill_id='".$fetch_first['id']."' ");
      foreach ($coll_collection as $key => $fetch_coll_collection) 
      {
          $collection['billid']=$fetch_coll_collection['bill_id'];
          $collection['amount']=$fetch_coll_collection['amount'];
          $collection['coll_unique'][$key]=$fetch_coll_collection['unique_id'];

          //array for cd and ncd security deposite 
          $cll_security_deposit = mysqli_query($con,"SELECT SUM(amount) as sec_cd_amount  FROM coll_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND collt_deduction='92' ");
          $fetch_cll_secur_depo = mysqli_fetch_object($cll_security_deposit);
          if ( !empty($fetch_cll_secur_depo) ) 
          {
              $cd_amount=$fetch_cll_secur_depo->sec_cd_amount;
          }
          else
          {
              $cd_amount='0.00';
          }

          $noncll_security_deposit = mysqli_query($con,"SELECT SUM(amount) as sec_ncd_amount FROM coll_non_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND non_collt_deduction='92' ");
          $fetch_noncll_secur_depo = mysqli_fetch_object($noncll_security_deposit);
          if ( !empty($fetch_noncll_secur_depo) ) 
          {
              $ncd_amount=$fetch_noncll_secur_depo->sec_ncd_amount;
          }
          else
          {
              $ncd_amount='0.00';
          }

          //array for cd and ncd eot 
          $cll_eot = mysqli_query($con,"SELECT SUM(amount) as eot_cd_amount  FROM coll_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND collt_deduction='98' ");
          $fetch_eot = mysqli_fetch_object($cll_eot);
          if ( !empty($fetch_eot) ) 
          {
              $cd_eot=$fetch_eot->eot_cd_amount;
          }
          else
          {
              $cd_eot='0.00';
          }

          $noncll_eot = mysqli_query($con,"SELECT SUM(amount) as eot_ncd_amount FROM coll_non_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND non_collt_deduction='98' ");
          $fetch_noncll_eot = mysqli_fetch_object($noncll_eot);
          if ( !empty($fetch_noncll_eot) ) 
          {
              $ncd_eot=$fetch_noncll_eot->eot_ncd_amount;
          }
          else
          {
              $ncd_eot='0.00';
          }

          //array for cd and ncd with held
          $cll_with_held = mysqli_query($con,"SELECT SUM(amount) as with_held_cd_amount  FROM coll_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND collt_deduction='91' ");
          $fetch_with_held = mysqli_fetch_object($cll_with_held);
          if ( !empty($fetch_with_held) ) 
          {
              $cd_with_held=$fetch_with_held->with_held_cd_amount;
          }
          else
          {
              $cd_with_held='0.00';
          }

          $noncll_with_held = mysqli_query($con,"SELECT SUM(amount) as with_held_ncd_amount FROM coll_non_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND non_collt_deduction='91' ");
          $fetch_noncll_with_held = mysqli_fetch_object($noncll_with_held);
          if ( !empty($fetch_noncll_with_held) ) 
          {
              $ncd_with_held=$fetch_noncll_with_held->with_held_ncd_amount;
          }
          else
          {
              $ncd_with_held='0.00';
          }

          //array for cd and ncd income tax tds
          $cll_it_tds = mysqli_query($con,"SELECT SUM(amount) as it_tds_cd_amount  FROM coll_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND collt_deduction='89' ");
          $fetch_it_tds = mysqli_fetch_object($cll_it_tds);
          if ( !empty($fetch_it_tds) ) 
          {
              $cd_it_tds=$fetch_it_tds->it_tds_cd_amount;
          }
          else
          {
              $cd_it_tds='0.00';
          }

          $noncll_it_tds = mysqli_query($con,"SELECT SUM(amount) as it_tds_ncd_amount FROM coll_non_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND non_collt_deduction='89' ");
          $fetch_noncll_it_tds = mysqli_fetch_object($noncll_it_tds);
          if ( !empty($fetch_noncll_it_tds) ) 
          {
              $ncd_it_tds=$fetch_noncll_it_tds->it_tds_ncd_amount;
          }
          else
          {
              $ncd_it_tds='0.00';
          }

          //array for cd and ncd WORK CONTRACT TAX (WCT)
          $cll_wct = mysqli_query($con,"SELECT SUM(amount) as wct_cd_amount  FROM coll_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND collt_deduction='93' ");
          $fetch_wct = mysqli_fetch_object($cll_wct);
          if ( !empty($fetch_wct) ) 
          {
              $cd_wct=$fetch_wct->wct_cd_amount;
          }
          else
          {
              $cd_wct='0.00';
          }

          $noncll_wct = mysqli_query($con,"SELECT SUM(amount) as wct_ncd_amount FROM coll_non_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND non_collt_deduction='93' ");
          $fetch_noncll_wct = mysqli_fetch_object($noncll_wct);
          if ( !empty($fetch_noncll_wct) ) 
          {
              $ncd_wct=$fetch_noncll_wct->wct_ncd_amount;
          }
          else
          {
              $ncd_wct='0.00';
          }

          //array for cd and ncd GST TDS
          $cll_gst_tds = mysqli_query($con,"SELECT SUM(amount) as gst_tds_cd_amount  FROM coll_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND collt_deduction='90' ");
          $fetch_gst_tds = mysqli_fetch_object($cll_gst_tds);
          if ( !empty($fetch_gst_tds) ) 
          {
              $cd_gst_tds=$fetch_gst_tds->gst_tds_cd_amount;
          }
          else
          {
              $cd_gst_tds='0.00';
          }

          $noncll_gst_tds = mysqli_query($con,"SELECT SUM(amount) as gst_tds_ncd_amount FROM coll_non_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND non_collt_deduction='90' ");
          $fetch_noncll_gst_tds = mysqli_fetch_object($noncll_gst_tds);
          if ( !empty($fetch_noncll_gst_tds) ) 
          {
              $ncd_gst_tds=$fetch_noncll_gst_tds->gst_tds_ncd_amount;
          }
          else
          {
              $ncd_gst_tds='0.00';
          }

          //array for cd and ncd LABOUR CESS
          $cll_labour_cess = mysqli_query($con,"SELECT SUM(amount) as labour_cess_cd_amount  FROM coll_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND collt_deduction='94' ");
          $fetch_labour_cess = mysqli_fetch_object($cll_labour_cess);
          if ( !empty($fetch_labour_cess) ) 
          {
              $cd_labour_cess=$fetch_labour_cess->labour_cess_cd_amount;
          }
          else
          {
              $cd_labour_cess='0.00';
          }

          $noncll_labour_cess = mysqli_query($con,"SELECT SUM(amount) as labour_cess_ncd_amount FROM coll_non_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND non_collt_deduction='94' ");
          $fetch_noncll_labour_cess = mysqli_fetch_object($noncll_labour_cess);
          if ( !empty($fetch_noncll_labour_cess) ) 
          {
              $ncd_labour_cess=$fetch_noncll_labour_cess->labour_cess_ncd_amount;
          }
          else
          {
              $ncd_labour_cess='0.00';
          }

          //array for cd and ncd ROYALTY
          $cll_royalty = mysqli_query($con,"SELECT SUM(amount) as royalty_cd_amount  FROM coll_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND collt_deduction='95' ");
          $fetch_royalty = mysqli_fetch_object($cll_royalty);
          if ( !empty($fetch_royalty) ) 
          {
              $cd_royalty=$fetch_royalty->royalty_cd_amount;
          }
          else
          {
              $cd_royalty='0.00';
          }

          $noncll_royalty = mysqli_query($con,"SELECT SUM(amount) as royalty_ncd_amount FROM coll_non_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND non_collt_deduction='95' ");
          $fetch_noncll_royalty = mysqli_fetch_object($noncll_royalty);
          if ( !empty($fetch_noncll_royalty) ) 
          {
              $ncd_royalty=$fetch_noncll_royalty->royalty_ncd_amount;
          }
          else
          {
              $ncd_royalty='0.00';
          }

          //array for cd and ncd PENALTY
          $cll_penalty = mysqli_query($con,"SELECT SUM(amount) as penalty_cd_amount  FROM coll_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND collt_deduction='96' ");
          $fetch_penalty = mysqli_fetch_object($cll_penalty);
          if ( !empty($fetch_penalty) ) 
          {
              $cd_penalty=$fetch_penalty->penalty_cd_amount;
          }
          else
          {
              $cd_penalty='0.00';
          }

          $noncll_penalty = mysqli_query($con,"SELECT SUM(amount) as penalty_ncd_amount FROM coll_non_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND non_collt_deduction='96' ");
          $fetch_noncll_penalty = mysqli_fetch_object($noncll_penalty);
          if ( !empty($fetch_noncll_penalty) ) 
          {
              $ncd_penalty=$fetch_noncll_penalty->penalty_ncd_amount;
          }
          else
          {
              $ncd_penalty='0.00';
          }

          //array for cd and ncd OTHER CHARGES
          $cll_other_charg = mysqli_query($con,"SELECT SUM(amount) as other_charg_cd_amount  FROM coll_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND collt_deduction='97' ");
          $fetch_other_charg = mysqli_fetch_object($cll_other_charg);
          if ( !empty($fetch_other_charg) ) 
          {
              $cd_other_charg=$fetch_other_charg->other_charg_cd_amount;
          }
          else
          {
              $cd_other_charg='0.00';
          }

          $noncll_other_charg = mysqli_query($con,"SELECT SUM(amount) as other_charg_ncd_amount FROM coll_non_cllt_deduction WHERE unique_id='".$collection['coll_unique'][$key]."' AND non_collt_deduction='97' ");
          $fetch_noncll_other_charg = mysqli_fetch_object($noncll_other_charg);
          if ( !empty($fetch_noncll_other_charg) ) 
          {
              $ncd_other_charg=$fetch_noncll_other_charg->other_charg_ncd_amount;
          }
          else
          {
              $ncd_other_charg='0.00';
          }

          // echo "<pre>";
          // print_r($fetch_noncll_secur_depo);
          // echo "</pre>";

          $collection['cd_security_deposite'][$key]=$cd_amount;
          $collection['ncd_security_deposite'][$key]=$ncd_amount;

          $collection['cd_eot'][$key]=$cd_eot;
          $collection['ncd_eot'][$key]=$ncd_eot;
          
          $collection['cd_with_held'][$key]=$cd_with_held;
          $collection['ncd_with_held'][$key]=$ncd_with_held;

          $collection['cd_it_tds'][$key]=$cd_it_tds;
          $collection['ncd_it_tds'][$key]=$ncd_it_tds;

          $collection['cd_wct'][$key]=$cd_wct;
          $collection['ncd_wct'][$key]=$ncd_wct;

          $collection['cd_gst_tds'][$key]=$cd_gst_tds;
          $collection['ncd_gst_tds'][$key]=$ncd_gst_tds;

          $collection['cd_labour_cess'][$key]=$cd_labour_cess;
          $collection['ncd_labour_cess'][$key]=$ncd_labour_cess;

          $collection['cd_royalty'][$key]=$cd_royalty;
          $collection['ncd_royalty'][$key]=$ncd_royalty;

          $collection['cd_penalty'][$key]=$cd_penalty;
          $collection['ncd_penalty'][$key]=$ncd_penalty;

          $collection['cd_other_charg'][$key]=$cd_other_charg;
          $collection['ncd_other_charg'][$key]=$ncd_other_charg;
      }


      //total security deposite
      $total_security_deposite=array_sum($collection['cd_security_deposite'])+array_sum($collection['ncd_security_deposite']);

      //total eot
      $total_eot=array_sum($collection['cd_eot'])+array_sum($collection['ncd_eot']);

      //total with held
      $total_with_held=array_sum($collection['cd_with_held'])+array_sum($collection['ncd_with_held']);

      //total income tax tds
      $total_it_tds=array_sum($collection['cd_it_tds'])+array_sum($collection['ncd_it_tds']);

      //total WORK CONTRACT TAX (WCT)
      $total_wct=array_sum($collection['cd_wct'])+array_sum($collection['ncd_wct']);

      //total GST TDS
      $total_gst_tds=array_sum($collection['cd_gst_tds'])+array_sum($collection['ncd_gst_tds']);

      //total LABOUR CESS
      $total_labour_cess=array_sum($collection['cd_labour_cess'])+array_sum($collection['ncd_labour_cess']);

      //total ROYALTY
      $total_royalty=array_sum($collection['cd_royalty'])+array_sum($collection['ncd_royalty']);

      //total PENALTY
      $total_penalty=array_sum($collection['cd_penalty'])+array_sum($collection['ncd_penalty']);

      //total OTHER CHARGES
      $total_other_charg=array_sum($collection['cd_other_charg'])+array_sum($collection['ncd_other_charg']);

      // echo "<pre>";
      // print_r($collection);
      // echo "</pre>"; 


      $sql_total = mysqli_query($con,"SELECT  SUM(coll_amount) AS total_coll_amt, SUM(cash_rcv) AS total_cash_rcv FROM coll_collection WHERE bill_id='".$fetch_first['id']."'");
      $fetch_total = mysqli_fetch_object($sql_total);

      if ($fetch_first['bill_type']=='1') 
      {
          $bill_type="Work";
      }
      if ($fetch_first['bill_type']=='2') 
      {
          $bill_type="Supply";
      }
      if ($fetch_first['bill_type']=='3') 
      {
          $bill_type="Trial run";
      }

      $html_first.='<tr>
                  <td>'.$i.'</td>
                  <td>'.$fetch_first['dated'].'</td>
                  <td>'.$collection['billid'].'</td>
                  <td>'.$fetch_first['ins_date'].'</td>
                  <td>'.$bill_type.'</td>
                  <td>'.$fetch_first['client_name'].'</td>
                  <td>'.$result_organ->organisation.'</td>
                  <td>'.$fetch_proj->pname.'</td>
                  <td>'.$fetch_sub_project->spname.'</td>
                  <td align="right">'.$collection['amount'].'</td>
                  <td align="right">'.$fetch_total->total_coll_amt.'</td>
                  <td align="right">'.number_format($fetch_total->total_cash_rcv,2).'</td>
                  <td align="right">'.number_format($total_security_deposite,2).'</td>
                  <td align="right">'.number_format($total_eot,2).'</td>
                  <td align="right">'.number_format($total_with_held,2).'</td>
                  <td align="right">'.number_format($total_it_tds,2).'</td>
                  <td align="right">'.number_format($total_wct,2).'</td>
                  <td align="right">'.number_format($total_gst_tds,2).'</td>
                  <td align="right">'.number_format($total_labour_cess,2).'</td>
                  <td align="right">'.number_format($total_royalty,2).'</td>
                  <td align="right">'.number_format($total_penalty,2).'</td>
                  <td align="right">'.number_format($total_other_charg,2).'</td>
              </tr>';
  }

  foreach ($sql_second as $key => $fetch_second) 
  {
      $i++;

      $organisation = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE id='".$fetch_second['orgn']."' ");
      $result_organ = mysqli_fetch_object($organisation);

      $sql_proj = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='".$fetch_second['project_id']."' ");
      $fetch_proj = mysqli_fetch_object($sql_proj);
      // print_r($fetch_proj);

      $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='".$fetch_second['sp_id']."' ");
      $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);

      $cmc_collection=array();
      $cmc_coll_collection = mysqli_query($con,"SELECT * FROM cmc_coll_collection WHERE bill_id='".$fetch_second['id']."' ");
      foreach ($cmc_coll_collection as $key => $fetch_cmc_coll_collection) 
      {
          $cmc_collection['billid']=$fetch_cmc_coll_collection['bill_id'];
          $cmc_collection['amount']=$fetch_cmc_coll_collection['amount'];
          $cmc_collection['coll_unique'][$key]=$fetch_cmc_coll_collection['unique_id'];

          //array for cd and ncd security deposite 
          $cmc_security_deposit = mysqli_query($con,"SELECT SUM(amount) as sec_cd_amount  FROM cmc_coll_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND collt_deduction='92' ");
          $fetch_cmc_secur_depo = mysqli_fetch_object($cmc_security_deposit);
          if ( !empty($fetch_cmc_secur_depo) ) 
          {
              $cmcd_amount=$fetch_cmc_secur_depo->sec_cd_amount;
          }
          else
          {
              $cmcd_amount='0.00';
          }

          $noncmc_security_deposit = mysqli_query($con,"SELECT SUM(amount) as sec_ncd_amount FROM cmc_coll_non_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND non_collt_deduction='92' ");
          $fetch_noncmc_secur_depo = mysqli_fetch_object($noncmc_security_deposit);
          if ( !empty($fetch_noncmc_secur_depo) ) 
          {
              $cmcncd_amount=$fetch_noncmc_secur_depo->sec_ncd_amount;
          }
          else
          {
              $cmcncd_amount='0.00';
          }

          //array for cd and ncd eot 
          $cmc_eot = mysqli_query($con,"SELECT SUM(amount) as eot_cd_amount  FROM cmc_coll_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND collt_deduction='98' ");
          $fetch_cmc_eot = mysqli_fetch_object($cmc_eot);
          if ( !empty($fetch_cmc_eot) ) 
          {
              $cmcd_eot=$fetch_cmc_eot->eot_cd_amount;
          }
          else
          {
              $cmcd_eot='0.00';
          }

          $noncmc_eot = mysqli_query($con,"SELECT SUM(amount) as eot_ncd_amount FROM cmc_coll_non_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND non_collt_deduction='98' ");
          $fetch_noncmc_eot = mysqli_fetch_object($noncmc_eot);
          if ( !empty($fetch_noncmc_eot) ) 
          {
              $cmcncd_eot=$fetch_noncmc_eot->eot_ncd_amount;
          }
          else
          {
              $cmcncd_eot='0.00';
          }

          //array for cd and ncd with held
          $cmc_with_held = mysqli_query($con,"SELECT SUM(amount) as with_held_cd_amount  FROM cmc_coll_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND collt_deduction='91' ");
          $fetch_cmc_with_held = mysqli_fetch_object($cmc_with_held);
          if ( !empty($fetch_cmc_with_held) ) 
          {
              $cmcd_with_held=$fetch_cmc_with_held->with_held_cd_amount;
          }
          else
          {
              $cmcd_with_held='0.00';
          }

          $noncmc_with_held = mysqli_query($con,"SELECT SUM(amount) as with_held_ncd_amount FROM cmc_coll_non_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND non_collt_deduction='91' ");
          $fetch_noncmc_with_held = mysqli_fetch_object($noncmc_with_held);
          if ( !empty($fetch_noncmc_with_held) ) 
          {
              $cmcncd_with_held=$fetch_noncmc_with_held->with_held_ncd_amount;
          }
          else
          {
              $cmcncd_with_held='0.00';
          }

          //array for cd and ncd income tax tds
          $cmc_it_tds = mysqli_query($con,"SELECT SUM(amount) as it_tds_cd_amount  FROM cmc_coll_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND collt_deduction='89' ");
          $fetch_cmc_it_tds = mysqli_fetch_object($cmc_it_tds);
          if ( !empty($fetch_cmc_it_tds) ) 
          {
              $cmcd_it_tds=$fetch_cmc_it_tds->it_tds_cd_amount;
          }
          else
          {
              $cmcd_it_tds='0.00';
          }

          $noncmc_it_tds = mysqli_query($con,"SELECT SUM(amount) as it_tds_ncd_amount FROM cmc_coll_non_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND non_collt_deduction='89' ");
          $fetch_noncmc_it_tds = mysqli_fetch_object($noncmc_it_tds);
          if ( !empty($fetch_noncmc_it_tds) ) 
          {
              $cmcncd_it_tds=$fetch_noncmc_it_tds->it_tds_ncd_amount;
          }
          else
          {
              $cmcncd_it_tds='0.00';
          }

          //array for cd and ncd WORK CONTRACT TAX (WCT)
          $cmc_wct = mysqli_query($con,"SELECT SUM(amount) as wct_cd_amount  FROM cmc_coll_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND collt_deduction='93' ");
          $fetch_cmc_wct = mysqli_fetch_object($cmc_wct);
          if ( !empty($fetch_cmc_wct) ) 
          {
              $cmcd_wct=$fetch_cmc_wct->wct_cd_amount;
          }
          else
          {
              $cmcd_wct='0.00';
          }

          $noncmc_wct = mysqli_query($con,"SELECT SUM(amount) as wct_ncd_amount FROM cmc_coll_non_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND non_collt_deduction='93' ");
          $fetch_noncmc_wct = mysqli_fetch_object($noncmc_wct);
          if ( !empty($fetch_noncmc_wct) ) 
          {
              $cmcncd_wct=$fetch_noncmc_wct->wct_ncd_amount;
          }
          else
          {
              $cmcncd_wct='0.00';
          }

          //array for cd and ncd GST TDS
          $cmc_gst_tds = mysqli_query($con,"SELECT SUM(amount) as gst_tds_cd_amount  FROM cmc_coll_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND collt_deduction='90' ");
          $fetch_cmc_gst_tds = mysqli_fetch_object($cmc_gst_tds);
          if ( !empty($fetch_cmc_gst_tds) ) 
          {
              $cmcd_gst_tds=$fetch_cmc_gst_tds->gst_tds_cd_amount;
          }
          else
          {
              $cmcd_gst_tds='0.00';
          }

          $noncmc_gst_tds = mysqli_query($con,"SELECT SUM(amount) as gst_tds_ncd_amount FROM cmc_coll_non_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND non_collt_deduction='90' ");
          $fetch_noncmc_gst_tds = mysqli_fetch_object($noncmc_gst_tds);
          if ( !empty($fetch_noncmc_gst_tds) ) 
          {
              $cmcncd_gst_tds=$fetch_noncmc_gst_tds->gst_tds_ncd_amount;
          }
          else
          {
              $cmcncd_gst_tds='0.00';
          }

          //array for cd and ncd LABOUR CESS
          $cmc_labour_cess = mysqli_query($con,"SELECT SUM(amount) as labour_cess_cd_amount  FROM cmc_coll_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND collt_deduction='94' ");
          $fetch_cmc_labour_cess = mysqli_fetch_object($cmc_labour_cess);
          if ( !empty($fetch_cmc_labour_cess) ) 
          {
              $cmcd_labour_cess=$fetch_cmc_labour_cess->labour_cess_cd_amount;
          }
          else
          {
              $cmcd_labour_cess='0.00';
          }

          $noncmc_labour_cess = mysqli_query($con,"SELECT SUM(amount) as labour_cess_ncd_amount FROM cmc_coll_non_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND non_collt_deduction='94' ");
          $fetch_noncmc_labour_cess = mysqli_fetch_object($noncmc_labour_cess);
          if ( !empty($fetch_noncmc_labour_cess) ) 
          {
              $cmcncd_labour_cess=$fetch_noncmc_labour_cess->labour_cess_ncd_amount;
          }
          else
          {
              $cmcncd_labour_cess='0.00';
          }

          //array for cd and ncd ROYALTY
          $cmc_royalty = mysqli_query($con,"SELECT SUM(amount) as royalty_cd_amount  FROM cmc_coll_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND collt_deduction='95' ");
          $fetch_cmc_royalty = mysqli_fetch_object($cmc_royalty);
          if ( !empty($fetch_cmc_royalty) ) 
          {
              $cmcd_royalty=$fetch_cmc_royalty->royalty_cd_amount;
          }
          else
          {
              $cmcd_royalty='0.00';
          }

          $noncmc_royalty = mysqli_query($con,"SELECT SUM(amount) as royalty_ncd_amount FROM cmc_coll_non_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND non_collt_deduction='95' ");
          $fetch_noncmc_royalty = mysqli_fetch_object($noncmc_royalty);
          if ( !empty($fetch_noncmc_royalty) ) 
          {
              $cmcncd_royalty=$fetch_noncmc_royalty->royalty_ncd_amount;
          }
          else
          {
              $cmcncd_royalty='0.00';
          }

          //array for cd and ncd PENALTY
          $cmc_penalty = mysqli_query($con,"SELECT SUM(amount) as penalty_cd_amount  FROM cmc_coll_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND collt_deduction='96' ");
          $fetch_cmc_penalty = mysqli_fetch_object($cmc_penalty);
          if ( !empty($fetch_cmc_penalty) ) 
          {
              $cmcd_penalty=$fetch_cmc_penalty->penalty_cd_amount;
          }
          else
          {
              $cmcd_penalty='0.00';
          }

          $noncmc_penalty = mysqli_query($con,"SELECT SUM(amount) as penalty_ncd_amount FROM cmc_coll_non_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND non_collt_deduction='96' ");
          $fetch_noncmc_penalty = mysqli_fetch_object($noncmc_penalty);
          if ( !empty($fetch_noncmc_penalty) ) 
          {
              $cmcncd_penalty=$fetch_noncmc_penalty->penalty_ncd_amount;
          }
          else
          {
              $cmcncd_penalty='0.00';
          }

          //array for cd and ncd OTHER CHARGES
          $cmc_other_charg = mysqli_query($con,"SELECT SUM(amount) as other_charg_cd_amount FROM cmc_coll_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND collt_deduction='97' ");
          $fetch_cmc_other_charg = mysqli_fetch_object($cmc_other_charg);
          if ( !empty($fetch_cmc_other_charg) ) 
          {
              $cmcd_other_charg=$fetch_cmc_other_charg->other_charg_cd_amount;
          }
          else
          {
              $cmcd_other_charg='0.00';
          }

          $noncmc_other_charg = mysqli_query($con,"SELECT SUM(amount) as other_charg_ncd_amount FROM cmc_coll_non_cllt_deduction WHERE unique_id='".$cmc_collection['coll_unique'][$key]."' AND non_collt_deduction='97' ");
          $fetch_noncmc_other_charg = mysqli_fetch_object($noncmc_other_charg);
          if ( !empty($fetch_noncmc_other_charg) ) 
          {
              $cmcncd_other_charg=$fetch_noncmc_other_charg->other_charg_ncd_amount;
          }
          else
          {
              $cmcncd_other_charg='0.00';
          }

          // echo "<pre>";
          // print_r($fetch_noncll_secur_depo);
          // echo "</pre>";

          $cmc_collection['cmcd_security_deposite'][$key]=$cmcd_amount;
          $cmc_collection['cmcncd_security_deposite'][$key]=$cmcncd_amount;

          $cmc_collection['cmcd_eot'][$key]=$cmcd_eot;
          $cmc_collection['cmcncd_eot'][$key]=$cmcncd_eot;
          
          $cmc_collection['cmcd_with_held'][$key]=$cmcd_with_held;
          $cmc_collection['cmcncd_with_held'][$key]=$cmcncd_with_held;

          $cmc_collection['cmcd_it_tds'][$key]=$cmcd_it_tds;
          $cmc_collection['cmcncd_it_tds'][$key]=$cmcncd_it_tds;

          $cmc_collection['cmcd_wct'][$key]=$cmcd_wct;
          $cmc_collection['cmcncd_wct'][$key]=$cmcncd_wct;

          $cmc_collection['cmcd_gst_tds'][$key]=$cmcd_gst_tds;
          $cmc_collection['cmcncd_gst_tds'][$key]=$cmcncd_gst_tds;

          $cmc_collection['cmcd_labour_cess'][$key]=$cmcd_labour_cess;
          $cmc_collection['cmcncd_labour_cess'][$key]=$cmcncd_labour_cess;

          $cmc_collection['cmcd_royalty'][$key]=$cmcd_royalty;
          $cmc_collection['cmcncd_royalty'][$key]=$cmcncd_royalty;

          $cmc_collection['cmcd_penalty'][$key]=$cmcd_penalty;
          $cmc_collection['cmcncd_penalty'][$key]=$cmcncd_penalty;

          $cmc_collection['cmcd_other_charg'][$key]=$cmcd_other_charg;
          $cmc_collection['cmcncd_other_charg'][$key]=$cmcncd_other_charg;
      }

      //total security deposite
      $total_cmc_security_deposite=array_sum($cmc_collection['cmcd_security_deposite'])+array_sum($cmc_collection['cmcncd_security_deposite']);

      //total eot
      $total_cmc_eot=array_sum($cmc_collection['cmcd_eot'])+array_sum($cmc_collection['cmcncd_eot']);

      //total with held
      $total_cmc_with_held=array_sum($cmc_collection['cmcd_with_held'])+array_sum($cmc_collection['cmcncd_with_held']);

      //total income tax tds
      $total_cmc_it_tds=array_sum($cmc_collection['cmcd_it_tds'])+array_sum($cmc_collection['cmcncd_it_tds']);

      //total WORK CONTRACT TAX (WCT)
      $total_cmc_wct=array_sum($cmc_collection['cmcd_wct'])+array_sum($cmc_collection['cmcncd_wct']);

      //total GST TDS
      $total_cmc_gst_tds=array_sum($cmc_collection['cmcd_gst_tds'])+array_sum($cmc_collection['cmcncd_gst_tds']);

      //total LABOUR CESS
      $total_cmc_labour_cess=array_sum($cmc_collection['cmcd_labour_cess'])+array_sum($cmc_collection['cmcncd_labour_cess']);

      //total ROYALTY
      $total_cmc_royalty=array_sum($cmc_collection['cmcd_royalty'])+array_sum($cmc_collection['cmcncd_royalty']);

      //total PENALTY
      $total_cmc_penalty=array_sum($cmc_collection['cmcd_penalty'])+array_sum($cmc_collection['cmcncd_penalty']);

      //total OTHER CHARGES
      $total_cmc_other_charg=array_sum($cmc_collection['cmcd_other_charg'])+array_sum($cmc_collection['cmcncd_other_charg']);

      $sql_total = mysqli_query($con,"SELECT  SUM(coll_amount) AS total_coll_amt, SUM(cash_rcv) AS total_cash_rcv FROM cmc_coll_collection WHERE bill_id='".$fetch_second['id']."'");
      $fetch_total = mysqli_fetch_object($sql_total);


      $html_second.='<tr>
                  <td>'.$i.'</td>
                  <td>'.$fetch_second['dated'].'</td>
                  <td>'.$cmc_collection['billid'].'</td>
                  <td>'.$fetch_second['ins_date'].'</td>
                  <td>CMC</td>
                  <td>'.$fetch_second['client_name'].'</td>
                  <td>'.$result_organ->organisation.'</td>
                  <td>'.$fetch_proj->pname.'</td>
                  <td>'.$fetch_sub_project->spname.'</td>
                  <td align="right">'.$cmc_collection['amount'].'</td>
                  <td align="right">'.$fetch_total->total_coll_amt.'</td>
                  <td align="right">'.number_format($fetch_total->total_cash_rcv,2).'</td>
                  <td align="right">'.number_format($total_cmc_security_deposite,2).'</td>
                  <td align="right">'.number_format($total_cmc_eot,2).'</td>
                  <td align="right">'.number_format($total_cmc_with_held,2).'</td>
                  <td align="right">'.number_format($total_cmc_it_tds,2).'</td>
                  <td align="right">'.number_format($total_cmc_wct,2).'</td>
                  <td align="right">'.number_format($total_cmc_gst_tds,2).'</td>
                  <td align="right">'.number_format($total_cmc_labour_cess,2).'</td>
                  <td align="right">'.number_format($total_cmc_royalty,2).'</td>
                  <td align="right">'.number_format($total_cmc_penalty,2).'</td>
                  <td align="right">'.number_format($total_cmc_other_charg,2).'</td>
              </tr>';
  }

  if ($sql_first->num_rows == 0 && $sql_second->num_rows == 0) 
  {
      echo "<tr><td colspan='12'>NO DATA FOUND</td></tr>";
  }

  header("Content-type: application/octet-stream");
  header("Content-Disposition: attachment; filename=Collection Report.xls");
  header("Pragma: no-cache");
  header("Expires: 0"); 
  echo $html_first.$html_second;
}

?>
    <style type="text/css">
      table tr th
      {
        font-size: 11px;
      }
      table tr td
      {
        font-size: 10px;
      }

    </style>