<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
//echo mysqli_error($con);
$action = $_REQUEST['action'];
//print_r($_POST); exit();
if ($action == "client_user") {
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

    $menuid = $_POST['menuid'];
    $org = $_POST['org'];
    $prj_id = $_POST['p_id'];
    $subprj_id = $_POST['sub_id'];
    $client_id = $_POST['client_id'];
    $gst = $_POST['gst'];
    $created_id = $_POST['created_id'];
    $from_dt = $_POST['from_dt'];
    $to_dt = $_POST['to_dt'];
    $sts = $_POST['sts'];
    $searchall = trim($_POST['searchall']);
    $tab_listdata =  $_POST['tab_listdata'];

    if ($org != "") {
        $wherecon .= "AND o.organisation='$org' ";
    } 
    if ($prj_id != "") {
        $wherecon .= "AND p.pname='$prj_id' ";
    } else if ($subprj_id != "") {
        $wherecon .= "AND sp.spname='$subprj_id' ";
    }else if ($client_id != "") {
        $wherecon .= "AND y.prmcontnm='$client_id' ";
    }else if ($gst != "") {
        $wherecon .= "AND y.gstin='$gst' ";
    }else if ($sts != "") {
        $wherecon .= "AND x.`approved_status`='$sts' ";
   
    } // created id 
    else if ($created_id != "") {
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
                    y.prmcontnm LIKE '%$searchall%' OR
                    m.fullname LIKE '%$searchall%' OR
                    y.biladd LIKE '%$searchall%' OR
                    y.gstin LIKE '%$searchall%' OR
                    y.mobileno LIKE '%$searchall%' OR
                    y.cusmail LIKE '%$searchall%'  
                )";
        }
    }

        //-status
        if($tab_listdata=="approval_tab"){
            
            $wherecon1 .=" AND x.`approved_status` ='1' AND x.`create_by`='$sessionid' ";

        }else if($tab_listdata=="pending_tab"){

            $wherecon1 .=" AND x.`approved_status` IN ('0','2') AND x.`create_by`='$sessionid' ";

        }else if($tab_listdata == "recheck_tab"){

            $wherecon1 .=" AND x.`approved_status` ='3' AND x.`create_by`='$sessionid' ";

        }else if($tab_listdata =="reject_tab"){

            $wherecon1 .="AND x.`approved_status` ='6' AND x.`create_by`='$sessionid' ";

        }else if($tab_listdata =="hold_tab"){

            $wherecon1 .=" AND x.`approved_status` ='4' AND x.`create_by`='$sessionid' ";

        }else{
            $wherecon1 .=" AND x.`create_by`='$sessionid' ";
            
        }
    
    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }

    $test = "SELECT 
               x.*, x.id AS main_id,x.created_on AS create_date,
                y.prmcontnm, y.biladd, y.gstin, y.mobileno, y.cusmail,
                p.pname,
                sp.spname,
                o.organisation,
                m.fullname
            FROM 
                main_client_add x
            LEFT JOIN 
             fin_customers y ON x.client_id = y.id
            LEFT JOIN 
            `prj_project` p ON x.`project_id` = p.`id`
            LEFT JOIN 
            `prj_subproject` sp ON x.`subprj_id` = sp.`id`
             LEFT JOIN 
            `mstr_emp` m ON x.`create_by` = m.`id`
            LEFT JOIN 
            `prj_organisation` o ON p.ptype_org = o.id
            WHERE x.`status` = '1'
            $wherecon $wherecon1 $order_by ";

    $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
    $result1 = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result1);
    $result = mysqli_query($con, $filter_query);

    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($result)) {
            $main_id = $fetchp->main_id;
            $org = $fetchp->organisation;
            $created_byName = $fetchp->fullname;
            $created_on = date('d-m-Y H:i:s', strtotime($fetchp->create_date));
            $prj_id = $fetchp->project_id;
            $subprj_id = $fetchp->subprj_id;
            $created_by = $fetchp->create_by;
            $prj_nm = $fetchp->pname;
            $subprj_nm = $fetchp->spname;
            $client_name = $fetchp->prmcontnm;
            $bil_address = $fetchp->biladd;
            $gstin = $fetchp->gstin;
            $cusmail = $fetchp->cusmail;
            $mobile_no = $fetchp->mobileno;
            $approve_status = $fetchp->approved_status;
            $approved_by = $fetchp->approved_by;
            $stage_no = $fetchp->apprv_stage;

            $histrytable = "main_client_aprrove"; //- history table 
            $history_fornid = "prjm_id";
            //$maintbl_id = $main_id; // - main table id
            $histry_apvlid = "approve_by"; //= history table approve_status by id
            $histry_act_status = 'status'; //= history table where approve_status status store
            $histry_remrk = "remark"; //history table 
            $stagenocol = "apvl_stage"; //- history table stage no
            $request_amount = "";
            $main_id_name = 'id';
            $org_id = '';
            //$subprj_id="";
            $deptid = getdeptid($con, $created_by);
            if ($approve_status == '0' || $approve_status == '2') {
                $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol,$org_id);

                $labelcolor = 'style="color:#cf8e09';
                $style = 'class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;"';
            } else {
                $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                if ($approve_status == '1') {
                    $labelcolor = 'style="color:#419f0f"';
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                }
                if ($approve_status == '3') {
                    $labelcolor = 'style="color:#a74402"';
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                }
                if ($approve_status == '6') {
                    $labelcolor = 'style="color:#ed063ed6"';
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                }
                if ($approve_status == '4') {
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                }
            }

            if ($approve_status == '0') {
                $stat = 'Request Raised';
                $labelcolor = 'style="color:#cf8e09';
            } else {
                $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                if ($approve_status == 1) {
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                    $labelcolor = 'style="color:#419f0f"';
                }
                if ($approve_status == 2) {
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#cf8e09';
                }
                if ($approve_status == 3) {
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#a74402"';
                }
                if ($approve_status == '6') {
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                    $labelcolor = 'style="color:#ed063ed6"';
                }
                if ($approve_status == '4') {
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                }
            }
            if($tab_listdata == "recheck_tab"){
                $edit_html = (($approve_status=='3')) ? '<a href="addclient.php?id='.$main_id.' "><button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>' : '' ;
            }else{
                $edit_html = (($sessionid==$created_by) && ($approve_status=='0' || $approve_status=='3' ) && ($approved_by=='0' || $approved_by=='' || $approved_by== NULL)) ? '<a href="addclient.php?id='.$main_id.' "><button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>' : '' ;
            
            }
            $view_html = '<a href="view_client.php?id='.$main_id.' "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

            $output .= '
            <tr>
                <td>' . $i . '</td>
                <td>' . $org . '</td>
                <td>' . $prj_nm . '</td>
                <td>' . $subprj_nm . '</td>
                <td>' . $client_name . '</td>
                <td>' . $bil_address . '</td>
                <td>' . $gstin . '</td>
                <td>' . $mobile_no . '</td>
                <td>' . $cusmail . '</td>
                <td>' . $created_byName . '</td>
                <td>' . $created_on . '</td>
                <td><span ' . $style . ' data-toggle="tooltip" data-placement="top" title="' . $stat . '"><b>' . $stat . '</b></span></td>
                <td><span ' . $labelcolor . '"><b>' . $data . '</b></span></td>
                 <td>'.$view_html.' '.$edit_html.'</td>
                
            </tr>';
            $i++;
        }
    } else {
        $output .= '<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
    }

    //echo $table_data;
    //echo $count_num ;
    //changes end here 

    $end = $limit * $page;
    $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

    $output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav>
                <ul class="pagination">';

    $total_links = ceil($total_data / $limit);
    $previous_link = '';
    $next_link = '';
    $page_link = '';

    //echo $total_links;

    if ($total_links > 4) {
        if ($page < 5) {
            for ($count = 1; $count <= 5; $count++) {
                $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
        } else {
            $end_limit = $total_links - 5;
            if ($page > $end_limit) {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $end_limit; $count <= $total_links; $count++) {
                    $page_array[] = $count;
                }
            } else {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $page - 1; $count <= $page + 1; $count++) {
                    $page_array[] = $count;
                }
                $page_array[] = '...';
                $page_array[] = $total_links;
            }
        }
    } else {
        for ($count = 1; $count <= $total_links; $count++) {
            $page_array[] = $count;
        }
    }

    for ($count = 0; $count < count($page_array); $count++) {
        if ($page == $page_array[$count]) {
            $page_link .= '
                            <li class="page-item active">
                              <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
                            </li>';

            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                $previous_link = '
                                <li class="page-item disabled">
                                    <a class="page-link" href="#">Previous</a>
                                </li>
                              ';
            }
            $next_id = $page_array[$count] + 1;
            if ($next_id >= $total_links) {
                $next_link = '
                                <li class="page-item disabled">
                                    <a class="page-link" href="#">Next</a>
                                </li>';
            } else {
                $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
        } else {
            if ($page_array[$count] == '...') {
                $page_link .= '
                            <li class="page-item disabled">
                                <a class="page-link" href="#">...</a>
                            </li>';
            } else {
                $page_link .= '
                            <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
        }
    }

    $output1 .= $previous_link . $page_link . $next_link;
    $output1 .= '
                </ul>
            </nav>
        </div>
    </div>
</div>';

    //$response["tbl"] = $d;
    //$response["tbl"] = $query ;
    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
}
