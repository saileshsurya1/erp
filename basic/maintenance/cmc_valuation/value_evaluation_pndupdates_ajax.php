<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
//echo mysqli_error($con);
$action = $_REQUEST['action'];
//print_r($_POST); exit();
if ($action == "value_pndupdates") {
    $limit = $_POST['limit'];
    $page = 1;
    if ($_POST['page']) {
        if ($_POST['page'] > 1) {
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
        } else {
            $start = 0;
        }
    } else if (isset($_SESSION['pgNum'])) {
        if ($_POST['start'] == 0) {
            $start = 0;
        } else {
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
        }
    } else {
        $start = 0;
    }

    $response = array();

    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $output = "";
    $output1 = "";
    $wherecon = "";
    $wherecon1 = "";
    $all_data_arr = array();

    $menuid = $_POST['menuid'];
    // echo  $menuid; exit;
    $org_id = $_POST['org_id'];
    $prj_id = $_POST['p_id'];
    $subprj_id = $_POST['sub_id'];
    $bill_id = $_POST['bill_id'];
    $created_id = $_POST['created_id'];
    $from_dt = $_POST['from_dt'];
    $to_dt = $_POST['to_dt'];
    $sts = $_POST['sts'];
    $searchall = trim($_POST['searchall']);
    $tab_listdata =  $_POST['tab_listdata'];

    if ($org_id != "") {
        $wherecon .= "AND o.id='$org_id' ";
    } else if ($prj_id != "") {
        $wherecon .= "AND p.id='$prj_id' ";
    } else if ($subprj_id != "") {
        $wherecon .= "AND sp.id='$subprj_id' ";
    } else if ($bill_id != "") {
        $wherecon .= "AND x.id='$bill_id' ";
    } else if ($sts != "") {
       $wherecon .= "AND x.`approved_status`='$sts' ";
    } else if ($created_id != "") {
        $wherecon .= "AND x.create_by='$created_id' ";
    }  else {
        $wherecon .= "";
    }

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND date(x.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
    }
    //- for all search
    if ($searchall != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date !== false) {
                // Successfully parsed the date
                $searchall1 = $date->format('Y-m-d');
                $wherecon .= " AND date(x.created_on) = '" . $searchall1 . "'";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            $wherecon .= " AND (
                    o.organisation LIKE '%$searchall%' OR
                    p.pname LIKE '%$searchall%' OR 
                    sp.spname LIKE '%$searchall%' OR 
                    x.main_bill_name LIKE '%$searchall%' OR
                    m.fullname LIKE '%$searchall%' OR
                    x.main_vlu LIKE '%$searchall%' OR
                    x.main_gst LIKE '%$searchall%' OR
                    x.main_basic LIKE '%$searchall%' OR
                    x.main_gst_val LIKE '%$searchall%' OR
                    x.main_time LIKE '%$searchall%'
                )";
        }
    }
  

    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }

    $test = "SELECT x.*, x.id as main_id, p.pname, sp.spname, m.fullname, o.organisation
    FROM 
        prj_valuation x 
    LEFT JOIN 
        prj_project p ON x.project_id = p.id
    LEFT JOIN 
        prj_subproject sp ON x.subprj_id = sp.id
    LEFT JOIN 
        mstr_emp m ON x.created_by = m.id
    LEFT JOIN 
        prj_organisation o ON p.ptype_org = o.id
   
    WHERE  
        x.maintenance = 'Yes' 
        AND p.ptype = 'EPC' 
        AND p.status = '1' 
        AND sp.status = '1' 
        AND x.approve_status = '1' 
    $wherecon $order_by";

    $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
    $result1 = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result1);
    $result = mysqli_query($con, $filter_query);

    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($result)) {
            $main_id = $fetchp->main_id;
            $created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
            $org_name = $fetchp->organisation;
            $prj_id = $fetchp->project_id;
            $subprj_id = $fetchp->subprj_id;
            $prj_nm = $fetchp->pname;
            $subprj_nm = $fetchp->spname;
            $created_by = $fetchp->created_by;
            $main_vlu = $fetchp->main_vlu;
            $main_gst = $fetchp->main_gst;
            $main_basic = $fetchp->main_basic;
            $main_gst_val = $fetchp->main_gst_val;
            $main_time = $fetchp->main_time;
            $main_bill_name = $fetchp->main_bill_name;
            $created_byName = $fetchp->fullname;
            $approve_status = $fetchp->approve_status;
            $stage_no = $fetchp->apprv_stage;
           
           
                


            $view_html = '<a href="vw_cmc_valuation_pending.php?id=' . $main_id . ' "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
          $get_dt = mysqli_query($con, "SELECT * FROM main_valuation_add WHERE `project_id`='$prj_id' AND `subproject_id`='$subprj_id'");
                $data = mysqli_fetch_object($get_dt);
                
                if ($data) {
                    $sst = $data->approved_status;
                    
                    // Set status button based on approval status
                    if ($sst == '0' || $sst == '2') {
                        $stat = 'Pending';
                        $button = '<span style="background-color: #fbb10f; color: #fff; padding: 5px 10px; border-radius: 4px; font-size: 12px; white-space: nowrap;">Pending</span>';
                    } elseif ($sst == '1') {
                        $stat = 'Approved';
                        $button = '<span style="background-color: #4BB543; color: #fff; padding: 5px 10px; border-radius: 4px; font-size: 12px; white-space: nowrap;">Approved</span>';
                    } elseif ($sst == '6') {
                        $stat = 'Rejected';
                        $button = '<span style="background-color: #ff0000; color: #fff; padding: 5px 10px; border-radius: 4px; font-size: 12px; white-space: nowrap;">Rejected</span>';
                    } elseif ($sst == '3') {
                        $stat = 'Rechecked';
                        $button = '<span style="background-color: #17a2b8; color: #fff; padding: 5px 10px; border-radius: 4px; font-size: 12px; white-space: nowrap;">Rechecked</span>';
                    } else {
                        $stat = 'Not Initiated';
                        $button = '<span style="background-color: #808080; color: #fff; padding: 5px 10px; border-radius: 4px; font-size: 12px; white-space: nowrap;">Not Initiated</span>';
                    }
                    
                    // Set edit button based on approval status
                    if (is_null($sst) || $sst == '6') {
                        // Show update button for null or rejected status
                        $edit_html = '<a href="addvalue.php?idp=' . $main_id . '"><button type="button" class="btn btn-danger btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Update</button></a>';
                    } elseif ($sst == '0' || $sst == '2') {
                        // Disable update button for pending status
                        $edit_html = '<button type="button" class="btn btn-secondary btn-xs mb-1" disabled><i class="fa-solid fa-pen-to-square"></i> Update</button>';
                    } elseif ($sst == '1' || $sst == '3') {
                       $edit_html = '';
                    } else {
                        // Default - show update button
                        $edit_html = '<a href="addvalue.php?idp=' . $main_id . '"><button type="button" class="btn btn-danger btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Update</button></a>';
                    }
                    
                } else {
                    // No data found - show "Not Initiated"
                    $stat = 'Not Initiated';
                    $button = '<span style="background-color: #808080; color: #fff; padding: 5px 10px; border-radius: 4px; font-size: 12px; white-space: nowrap;">Not Initiated</span>';
                    $edit_html = '<a href="addvalue.php?idp=' . $main_id . '"><button type="button" class="btn btn-danger btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Update</button></a>';
                }
            $output .= '
            <tr>
                <td>' . $i . '</td>
                <td>' . $created_on . '</td>
                <td>' . $created_byName . '</td>
                <td>' . $org_name . '</td>
                <td>' . $prj_nm . '</td>
                <td>' . $subprj_nm . '</td>
                <td>' . $main_vlu . '</td>
                <td>' . $main_gst . '%</td>
                <td>' . $main_basic . '</td>
                <td>' . $main_gst_val . '</td>
                <td>' . $main_time . '</td>
                <td>' . $main_bill_name . '</td>
               <td>  <span ' . $style . ' data-toggle="tooltip" data-placement="top" title="' . $stat . '">
                        <b>' . $button . '</b>
                    </span></td>
                <td>' . $view_html . ' ' . $edit_html . '</td>
                
            </tr>';
            $i++;
        }
    } else {
        $output .= '<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
    }
}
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
      
    }
    else
    {
      $end_limit = $total_links - 5;
      if($page > $end_limit)
      { if($end_limit>1){
        $page_array[] = 1;
        $page_array[] = '...';
      }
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
      if($next_id > $total_links)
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
if($pageName == "value_pndupdates"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);