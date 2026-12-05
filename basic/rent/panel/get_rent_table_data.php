<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
?>
<?php
if (session_id() == "") {
  session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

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
 $query = $_POST['query'];
$pageName = $_POST['pageName'];
$emp_type = $_POST['emp_type'];

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['emp_type'] = $emp_type;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
//$statement->execute(); 
$total_data = $statement ? mysqli_num_rows($statement) : 0;

$statement = mysqli_query($con, $filter_query);
//$statement->execute();
$total_filter_data = $statement ? mysqli_num_rows($statement) : 0;

$output = "";
$output1 = "";
if ($pageName == "mng_rent_dtls") {
  $maxStage = getmaxStage($con, 'rent_details_approval_history', 'stage_no');

  if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {
      $refid = $fetch->id;
      $empid = $fetch->created_by;
      $url = "rent/panel/mng_rent_dtls.php";
      $stat = $fetch->ent_status;
      $stage_no = $fetch->stage_no;
      $dt = $fetch->created_at;
      $menuid = getmenubyid($con, $url);
      $stageno = $fetch->stage_no;
      $table = "rent_details_approval_history";
      $fieldname = "parent_id";
      $prj_id = $fetch->prj_id;
      $sp_id = $fetch->sp_id;
      $rent_rate = $fetch->rent_rate;
      $datefomat = getdateformat($con); //D-M-Y
      $dts = date($datefomat, strtotime($dt));
      $table = "rent_details_approval_history";
      $fieldname = "parent_id";
      $refid = $fetch->id;
      $refcolmn = "approve_status";
      $deptid = getdeptid($con, $empid);
      $approver_array=[]; 
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $sp_id, $deptid, $rent_rate, $empid);
      $approver_array[] = $employeeid;
      $getfield_id = "created_by";
      $statuscol = "approve_status";
      $tblid = "id";
      $orgn_id =  $fetch->org_id;
      $stage_nm = "stage_no";
      $approver_delay_array = getApprover_delay($con,$table,$fieldname,'approve_status','stage_no',$getfield_id,'created_at',$refid);
      $getfield = "remark";
      $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      if ($stat == 1) {
            $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $fetch->id, $stat, 'created_by');
            $badgeClass = 'badgeapproved';
            $bgColor = '#4ee1043d';
            $fontColor = '#419f0f';
            $color1 = 'primary';
        } elseif ($stat == 0 || $stat == 2) {
            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $sp_id, $deptid, $rent_rate, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id);
            $badgeClass = 'badgepending';
            $bgColor = '#fbb10f3d';
            $fontColor = '#cf8e09';
            $color1 = '#e8a807';
        } elseif ($stat == 6) {
            $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $fetch->id, $stat, 'created_by');
            $badgeClass = 'badgecancelled';
            $bgColor = '#f5c0cd';
            $fontColor = '#ed063ed6';
            $color1 = 'red';
        }
        elseif ($stat == 4) {
            $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $fetch->id, $stat, 'created_by');
            $badgeClass = 'badgereview';
            $bgColor = '#e7e7ff';
            $fontColor = '#696cff';
            $color1 = 'blue';
        }
        elseif ($stat == 3) {
            $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $fetch->id, $stat, 'created_by');
            $badgeClass = 'badgereview';
            $bgColor = '#ffbe93';
            $fontColor = '#a74402';
            $color1 = '#fc5603';
      }
      $created_on= date('Y-m-d'); 
      $startdt = 60;
      $expdtt = date("Y-m-d", strtotime($fetch->rent_end_dt));
      $cdate = new DateTime($expdtt);
      $cdate->modify("-". ($startdt ) . " day");
      $bdate = $cdate->format('Y-m-d');
      $dbDate = $fetch->rent_end_dt;

      $rent_dtls_date = $fetch->created_on;
      $rent_dtls_datefomat = getdateformat($con); //D-M-Y
      $rent_dtls_dt = date($rent_dtls_datefomat, strtotime($rent_dtls_date));

      $rent_start_dt = $fetch->rent_start_dt;
      $rent_start_datefomat = getdateformat($con); //D-M-Y
      $rent_strt_dt = date($rent_start_datefomat, strtotime($rent_start_dt));

      $rent_end_dt = $fetch->rent_end_dt;
      $rent_end_datefomat = getdateformat($con); //D-M-Y
      $rent_ends_dt = date($rent_end_datefomat, strtotime($rent_end_dt));
      
      if ($emp_type == 'pending') {
        $approver_values = explode(',', $approver_array[0]);
        if (in_array($sessionid, $approver_values)) {
          $output .= '<tr>';
          $output .= '
        <td class="text-center">' . $i . '</td>';
          $output .= '<td class="text-center">' . $fetch->rent_code . '</td>
        <td class="text-center">' . $fetch->rent_rate . '</td>
        <td class="text-center">' . $fetch->companynm . '</td>
        <td class="text-center">' . $fetch->organisation . '</td>
        <td class="text-center">' . $fetch->pname . '</td>
        <td class="text-center">' . $fetch->spname . '</td>
        <td class="text-center">' . $rent_strt_dt . '</td>
        <td class="text-center">' . $rent_ends_dt . '</td>
        <td class="text-center">' . $fetch->fullname . '</td>
        <td class="text-center">' . $rent_dtls_dt . '</td>
        <td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>
        <td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>
        <td class="text-center">';
          if (($fetch->ent_status == '0') && $fetch->created_by == $sessionid) {
            $output .= '<a href="add_rent_dtls.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i><b>Edit</b></a>&nbsp;';
          } 
          if (($fetch->ent_status == '3') && $fetch->created_by == $sessionid) {
            $output .= '<a href="add_rent_dtls.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i><b>Edit</b></a>&nbsp;';
          }
          $output .= '<a href="vw_rent_dtls.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';
          if (strtotime($created_on) >= strtotime($bdate) && $fetch->ent_status=='1') { 
          $output .= '<button type="button" class="btn btn-danger btn-xs text-decoration-none" data-toggle="modal" data-target="#myModals' . $fetch->id . '"> Renew</button>';
        }
          $output .= '</td></tr>';
          $i++;
        }
      } else {
        $output .= '<tr>';
        $output .= '
        <td class="text-center">' . $i . '</td>';
        $output .= '<td class="text-center">' . $fetch->rent_code . '</td>
        <td class="text-center">' . $fetch->rent_rate . '</td>
        <td class="text-center">' . $fetch->companynm . '</td>
        <td class="text-center">' . $fetch->organisation . '</td>
        <td class="text-center">' . $fetch->pname . '</td>
        <td class="text-center">' . $fetch->spname . '</td>
        <td class="text-center">' . $rent_strt_dt . '</td>
        <td class="text-center">' . $rent_ends_dt . '</td>
        <td class="text-center">' . $fetch->fullname . '</td>
        <td class="text-center">' . $rent_dtls_dt . '</td>
        <td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>
        <td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
        $output .= getApprover_delay_dynamic_td($approver_delay_array, $maxStage);
        $output .= '<td class="text-center">';
        if (($fetch->ent_status == '0' || $fetch->ent_status == '3') && $fetch->created_by == $sessionid) {
          $output .= '<a href="add_rent_dtls.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> <b>Edit</b></a>&nbsp;';
        }
        $output .= '<a href="vw_rent_dtls.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i><b>View</b></a>';
        if ($fetch->status == 1 && $sessionid == '536') { 
                               $output .= '<a href="javascript:void(0)" class="btn btn-warning btn-xs text-decoration-none" onclick="updateStatusActive(' . $fetch->id . ',' . $fetch->status . ')" ><b>Inctive</b></a>&nbsp;';
                               }else{ 
                               $output .= '<a href="javascript:void(0)" class="btn btn-success btn-xs text-decoration-none" onclick="updateStatusActive( ' . $fetch->id . ', ' . $fetch->status . ')" ><b>Active</b></a>&nbsp;';
                               }
        if (strtotime($created_on) >= strtotime($bdate) && $fetch->ent_status=='1') { 
          $output .= '<button type="button" class="btn btn-danger btn-xs text-decoration-none" data-toggle="modal" data-target="#myModals' . $fetch->id . '"> Renew</button>';
        }
          $output .= '<div class="modal" id="myModals' . $fetch->id . '">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Renew of ' . $fetch->rent_code . '</h4>
      </div>
      <div class="modal-body">
        <form name="form" id="newModalForm" method="POST" class="forms-sample" action="" enctype="multipart/form-data">
          <input type="hidden" name="rent_id" id="rent_id" value="' . $fetch->id . '">
          <div class="form-row" >
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="rent_start_dt">From Date</label>
                  <input type="date" class="form-control" name="rent_start_dt" id="rent_start_dt" autocomplete="off"  placeholder="Rent Start Date" value="' . $fetch->rent_start_dt . '">
                <div class="col-md-12" id="errorrent_start_dt" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="rent_start_dtmsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="rent_end_dt">End Date</label>
                  <input type="date" class="form-control" name="rent_end_dt" id="rent_end_dt" autocomplete="off"  placeholder="Rent End Date" value="' . $fetch->rent_end_dt . '">
                <div class="col-md-12" id="errorrent_end_dt" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="rent_end_dtmsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="sd_amount">SD Amount</label>
                <input type="number" name="sd_amount" id="sd_amount" class="form-control" value="' .$fetch->sd_amount. '" placeholder="SD Amount" autocomplete="off" onkeypress="return isNumber(event)">
                <div class="col-md-12" id="errorsd_amount" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="sd_amountmsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="pay_mode">payment_mode</label>
                <input type="text" name="pay_mode" id="pay_mode" class="form-control" value="' .$fetch->pay_mode. '" placeholder="pay_mode" autocomplete="off" readonly>
                <div class="col-md-12" id="errorpay_mode" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="pay_modemsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="shape">Shape</label>
                <select name="shape" id="shape"  class="form-control select2">
                  <option value="' . $fetch->shape .'">' . $fetch->shape.'</option>";
                  <option value="">--Select--</option>
                  <option value="N/A">N/A</option>
                  <option value="RTGS">RTGS</option>
                  <option value="CASH">CASH</option>
                  <option value="DD">DD</option>
                  <option value="FD">FD</option>
                  <option value="CH">CH</option>
                </select>
                <div class="col-md-12" id="errorshape" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="shapemsg"></strong>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="pymnt_dt">Payment Started From</label>
                  <input type="date" class="form-control" name="pymnt_dt" id="pymnt_dt" autocomplete="off"  placeholder="Payment Date" value="">
                <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="due_dt">Due Date</label>
                  <input type="date" class="form-control" name="due_dt" id="due_dt" autocomplete="off"  placeholder="Rent End Date" value="">

                <div class="col-md-12" id="errordue_dt" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="due_dtmsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                  <label for="rent_rate">Previous Rent Rate</label>
                  
                  <input type="text" name="rent_rate" id="rent_rate" class="form-control" value="'.$fetch->rent_rate.'" placeholder="Previous Rent Rate" autocomplete="off" readonly>
                <div class="col-md-12" id="errorrent_rate" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="rent_ratemsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                  <label for="increment">Increment</label>
                  <lable><span style="color: blue; font-size: 10px;">(New Rent Rate = Previous Rent Rate + Increment)</span></lable>
                  <input type="text" name="increment" id="increment" class="form-control" value="0.00" placeholder="Increment" autocomplete="off" onkeypress="return isNumber(event)">
                <div class="col-md-12" id="errorincrement" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="incrementmsg"></strong>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="agrmnt_no">Rent Agreement No.</label>
                <input type="text" name="agrmnt_no" id="agrmnt_no" class="form-control" value="" placeholder="Rent Agreement No." autocomplete="off">
                <div class="col-md-12" id="erroragrmnt_no" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="agrmnt_nomsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="agrmnt_dt">Agreement Date</label>

                  <input type="date" class="form-control" name="agrmnt_dt" id="agrmnt_dt" autocomplete="off"  placeholder="Agreement Date" value="">
                <div class="col-md-12" id="erroragrmnt_dt" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="agrmnt_dtmsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="agrmnt_attach">Agreement Attach <span style="color: blue; font-size: 10px;">(Multiple Attachment)</span></label>
                <input type="file" name="agrmnt_attach[]" id="agrmnt_attach" class="form-control" value="" multiple>
              </div>
              <div class="col-md-12" id="erroragrmnt_attach" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="agrmnt_attachmsg"></strong>
              </div>
            </div>
          </div>
          <div class=" table-responsive">
          <table class="table table-bordered table-hover" id="nw_tbl">
             <thead class="bg-dark">
                <tr>
                   <th colspan="11">Terms & Conditions</th>                 
                </tr>
             </thead>
             <tbody>
               
                <tr>
                   <td colspan="11"><input type="text" name="terms_condtn[]" id="terms_condtn' . $fetch->id . '" placeholder="Terms & Conditions" autocomplete="off" class="form-control" value=""></td>
                   <td>  <button type="button" class="btn btn-primary btn-xs'.$fetch->id.'" onclick="return Ad_field()"><strong>+</strong></button></td>
                </tr>
                
                
             </tbody>
          </table>
       </div>
          <div class="modal-footer">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <input type="submit" name="rentdtls" id="rentdtls" value="ADD" class="btn btn-success mr-2">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
              </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>';
        $output .= '</td></tr>';
        
        $i++;
      }

    }
    if ($i == 1 || $i == 0 ) {
      $colspan = ($emp_type == 'pending') ? 14 : (14 + (int)$maxStage);
      $output .= '<tr>';
      $output .= '<td class="text-center" colspan="' . $colspan . '"><b style="color:red;">No data Found</b></td>';
      $output .= '</tr>';
    }
  }
  else  {
    $colspan = ($emp_type == 'pending') ? 14 : (14 + (int)$maxStage);
    $output .= '<tr>';
    $output .= '<td class="text-center" colspan="' . $colspan . '"><b style="color:red;">No data Found</b></td>';
    $output .= '</tr>';
  }
}
//Pagination 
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

//If any page you don't want to show pagination
if ($pageName == "PTI Apprv") {
  $response["pgHtml"] = '';
} else {
  $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>


