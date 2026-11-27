<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');
?>
<?php
    function getMeetingStatusButton($meeting_status) {
		$statusText = '';
		$buttonStyle = '';
		$buttonColor = '';
		
		switch ($meeting_status) {
			case '0':
				$statusText = 'Pending';
				$buttonStyle = 'pill button';
				$buttonColor = '#CE5B13'; 
				break;
			case '2':
				$statusText = 'Reschedule';
				$buttonStyle = 'pill button';
				$buttonColor = '#6D0707'; 
				break;
			case '6':
				$statusText = 'Cancelled';
				$buttonStyle = 'pill button';
				$buttonColor = '#EC1707'; 
				break;
			case '3':
				$statusText = 'Result Drafted';
				$buttonStyle = 'pill button';
				$buttonColor = '#2667E2'; 
				break;
			case '1':
				$statusText = 'Completed';
				$buttonStyle = 'pill button';
				$buttonColor = '#47B74C'; 
				break;
			default:
				$statusText = 'Unknown';
				$buttonStyle = 'pill button';
				$buttonColor = '#ddd'; 
		}

		return '<button class="' . $buttonStyle . '" style="background-color: ' . $buttonColor . '; color: white;">' . $statusText . '</button>';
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
    $response = array();
	$query = $_POST['query'];			
	$pageName = $_POST['pageName'];	
	$schemeet_type= $_POST['schemeet_type'];	
	$pcount = $_POST['pcount'];

    $_SESSION['maxRow']=$limit;	
	$_SESSION['pgNum']=$page;
	$_SESSION['schemeet_type']=$schemeet_type;

    $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
	$statement = mysqli_query($con, $query);	
	//$statement->execute(); 
	$total_data = mysqli_num_rows($statement);
	$statement = mysqli_query($con, $filter_query);
	// $statement->execute();
	$total_filter_data = mysqli_num_rows($statement);		
	$output ="";
	$output1 ="";

    if ($schemeet_type == 'pending_tab'){
        $url = "meeting/meeting_creation/mng_schedule_meeting.php";
        $menuid = getMenuById($con, $url);

        $menuurl1 = 'approvals/pendingapprovals.php';
    	$menuid1 = getMenuById($con, $menuurl1);

        if ($total_data > 0){
            $i = $start + 1;
			$payAry = array();
			$statement = mysqli_query($con, $query);
            while ($fetch = mysqli_fetch_object($statement)){
                $stat = $fetch->status;
                $stage_no = $fetch->stage_no;
                $meeting_status = $fetch->meeting_status;
                $projectid= '';
                $subprjectid= '';
                $requestamt = '';
                $dt = $fetch->created_on;
                $datefomat = getdateformat($con); //D-M-Y
                $dts = date($datefomat, strtotime($dt));
                $table = "schedule_meeting_hstry_dtls";
                $fieldname = "parent_id";
                $refid = $fetch->id;
                $refcolmn = "approve_status";
                $empid = $fetch->created_by;
                $deptid = getdeptid($con, $empid);
                $approver_array=[];
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                $approver_array[] = $employeeid;

                if ($stat == 0) {
                    $status = 'Request Raised';
                    //$color = 'color:orange';
                } else {
                    $getfield = "remark";
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    //$color = 'color:green';
                }
                if ($stat == 0 || $stat == 2) {
                    
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                    $color1 = 'color:Red';
                } else {
                    $data = statuswithother($con, 'schedule_meeting_hstry_dtls', 'parent_id', $fetch->id, $stat, 'created_by');
                    $color1 = 'color:Green';
                }

                $SpStatusFun = getStsandStsdtlsStyle($stat);
                $ststyle = $SpStatusFun['ststyle'];
                $stsbatch = $SpStatusFun['stsbatch'];
                $detststyle = $SpStatusFun['detststyle'];

                $statusButton = getMeetingStatusButton($meeting_status);

                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values)){
                    $payapaRy = array(
                        'sl' => $i,
                        'meeting_number' => !empty($fetch->meeting_no) ? $fetch->meeting_no : 'Not Available',
                        'meeting_nm' => !empty($fetch->meeting_name) ? $fetch->meeting_name : 'Not Available',
                        'start_dt' => !empty($fetch->meeting_start_date) ? $fetch->meeting_start_date : 'Not Available',
                        'end_dt' => !empty($fetch->meeting_end_date) ? $fetch->meeting_end_date : 'Not Available',
                        'meeting_mode' => !empty($fetch->meeting_mode) ? $fetch->meeting_mode : 'Not Available',
                        'meeting_place' => !empty($fetch->meeting_place) ? $fetch->meeting_place : 'Not Available',
                        'planed_attend' => !empty($fetch->planed_noof_attendies) ? $fetch->planed_noof_attendies : 'Not Available',
                        'dts' => !empty($dts) ? $dts : 'Not Available',
                        'crtby' =>$empid,
                        'created_by' => !empty($fetch->created_by_fullnamed) ? $fetch->created_by_fullnamed : 'Not Available',
                        'meeting_status' => $meeting_status,
                        'sts' => $stat,
                        'stname' => $status,
                        'ststyle' => $ststyle,
                        'stsbatch' => $stsbatch,
                        'detststyle' => $detststyle,
                        'data' => !empty($data) ? $data : 'Not Available',
                        'payid' => $fetch->id,
						'statusButton' => $statusButton
                    );
                    $payAry[] = $payapaRy;
                }
                $i++;
            }
            $total_data = count($payAry);
			$ir = ($start + 1);
            for ($i = $start; $i < min($start + $limit, $total_data); $i++){
                $pay = $payAry[$i];
                $output .= '<tr>';
                    $output .= '<td class="text-center">' . $ir . '</td>';
                    $output .= '<td class="text-center">' . $pay['meeting_number'] . '</td>';
                    $output .= '<td class="text-center">' . $pay['meeting_nm'] . '</td>';
                    $output .= '<td class="text-center">' . date('d-m-Y H:i:s', strtotime($pay['start_dt'])) . '</td>';
                    $output .= '<td class="text-center">' . date('d-m-Y H:i:s', strtotime($pay['end_dt'])) . '</td>';
                    $output .= '<td class="text-center">' . $pay['meeting_mode'] . '</td>';
                    $output .= '<td class="text-center">' . $pay['meeting_place'] . '</td>';
                    $output .= '<td class="text-center">' . $pay['planed_attend'] . '</td>';
                    $output .= '<td class="text-center">' . $pay['created_by'] . '</td>';
                    $output .= '<td class="text-center">' . $pay['dts'] . '</td>';
                    $output .= '<td class="text-center">' . $pay['statusButton'] . '</td>';
                    $output .= '<td class="text-center fw-bold"><span class="' . $pay['stsbatch'] . ' ' . $pay['ststyle'] . '" style="width:100%">'  . $pay['stname'] . '</span></td>';
                    $output .= '<td class="text-center ' . $pay['detststyle'] . '">' . $pay['data'] . '</td>';
                    $output .= '<td class="text-center">';
                        $output .= '<a href="'.SITE_URL.'/basic/meeting/meeting_creation/vw_schedule_meet.php?id=' . $pay['payid'] . '&&menuid='.$menuid1.'" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i>View</a>';
                    $output .= '</td>';
                $output .= '</tr>';
                $ir++;

            }if (count($payAry) == 0) {
				$output .= '<tr align="center"><td colspan="10"><b style="color:red;">" No Record Found! "</b></td></tr>';
			}
        }
    }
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
	$range = 2; // Number of pages to show before and after the current page

	if ($total_links > ($range * 2)) {
		if ($page < $range + 1) {
			for ($count = 1; $count <= ($range * 2); $count++) {
				$page_array[] = $count;
			}
			$page_array[] = '...';
			$page_array[] = $total_links;
		} else {
			$end_limit = $total_links - $range;
			if ($page > $end_limit) {
				$page_array[] = 1;
				$page_array[] = '...';
				for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
					$page_array[] = $count;
				}
			} else {
				$page_array[] = 1;
				$page_array[] = '...';
				for ($count = $page - $range; $count <= $page + $range; $count++) {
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
		</li>
		';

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
		</li>
			';
			} else {
				$next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
			}
		} else {
			if ($page_array[$count] == '...') {
				$page_link .= '
		<li class="page-item disabled">
			<a class="page-link" href="#">...</a>
		</li>
		';
			} else {
				$page_link .= '
		<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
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
	$response["pgHtml"] = $output1;
	echo json_encode($response);
?>