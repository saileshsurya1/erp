<?php

require_once('../auth.php');

include_once('../approvalmatrixfunction.php');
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
$pageName = $_POST['action'];
$pgDtls = $_POST['pgDtls'];
$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;

$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

$statement = mysqli_query($con, $query);
// $statement->execute(); 
$total_data = mysqli_num_rows($statement);
      // echo 'ok'.$total_data;

$statement = mysqli_query($con, $filter_query);
// $statement->execute();

$total_filter_data = mysqli_num_rows($statement);

$output ="";
$output1 ="";

//From here changes start as per requirment

  // for manpower assignment page start
    if($pageName == "assn_list"){
      if($total_data > 0)
      { 

        $i = $start + 1;
        while($fetch = mysqli_fetch_object($statement))
        {  

          $output .= '<tr> 
            <td class="slnocol">'.$i.'</td> 
            <td class="jrno">'.$fetch->jrno.'</td>
            <td class="dtcol">'.$fetch->created_on.'</td>
            <td class="jrtitle">'.$fetch->job_title.'</td>
            <td class="deptcol">';

            $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
            $dept_ftch = mysqli_fetch_object($dept_qry);
            $output .= $dept_ftch->dept_name; 
            
            $output .= '<td class="location">';
              $ftchnmqry1 = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
              if(mysqli_num_rows($ftchnmqry1) > 0){
                $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);   
                $output .= $ftchnmres1->lname; 
              } else {
                $output .= $fetch->location; 
              }
              
            $output .= '</td>
            <td class="exprnce">'.$fetch->experience.'</td>
            <td class="no_of_pos">'.$fetch->no_of_pos.'</td>
            <td class="jd"><p style="color: #ff0000;font-weight:bold;">'.$fetch->is_job_des_added.'</p></td>';

            $output .= '</td><td class="oprtn"><a onclick="window.open(\''.SITE_URL.'/basic/hr/view_recruiter_assignment.php?id='.$fetch->id.'\', \'_blank\', \'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes\')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Assign</b></a></td></tr>';

         $i++ ;
        }
      }
      else{
        $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
      }
    }
  // for manpower assignment page end

  // for manpower recruiter management page start
    if($pageName == "assn_mng"){
      if($pgDtls == "live_tab"){

        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  
            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="dtcol">'.$fetch->req_date.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td><td class="location">';
                $ftchnmqry1 = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
                if(mysqli_num_rows($ftchnmqry1) > 0){
                  $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);   
                  $output .= $ftchnmres1->lname; 
                } else {
                  $output .= $fetch->location; 
                }
                $output .='</td>
                <td class="exprnce">'.$fetch->experience.'</td>
                <td class="no_of_pos">'.$fetch->no_of_pos.'</td>
                <td class="no_of_pos_filled">0</td><td class="sts">';

                $stage_no = $fetch->stage_no;
                $stat = $fetch->cancel_aprval_status;
                $created_by = $fetch->req_meb_id;
                $project_id = $subproj_id = $request_amount = '';
                if(($stat == '1') && ($stage_no == '0')){
                     $output .= 'OPEN';
                }
                else if(($stat == '0') || ($stat == '2')){
                    $url = 'hr/recruiter_assignment.php';
                    $menuid = getMenuById($con,$url);// provide menu id
                    $dept_id = getdeptid($con,$created_by);
                    $output .=  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
                }else{
                    $output .= statuswithother($con,'manpower_recruiter_assignment','reqst_by', $fetch->reqst_by, $stat ,'approve_by');
                }

              $output .= '</td>
              <td class="empdtlsm">';
                $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->recruiter_id')");
                $empdtlsm = mysqli_fetch_object($rec); 
                $output .= $empdtlsm->name;

              if($sessionid == '24'){
                $output .= '</td><td class="oprtn">';
                if(($stat == '1') && ($stage_no == '0')){
                  $output .= '<a onclick="window.open(\''.SITE_URL.'/basic/hr/view_cancel_manpwr_recruiter.php?id='.$fetch->manpwr_req_id.'\', \'_blank\', \'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes\')" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Cancel</b></a>';
                }
                $output .= '<a onclick="window.open(\''.SITE_URL.'/basic/hr/view_reassign_manpwr_recruiter.php?id='.$fetch->manpwr_req_id.'\', \'_blank\', \'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes\')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>ReAssign</b></a></td></tr>';
              }
                
           $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      } else if($pgDtls == "close_tab"){
          if($total_data > 0)
          { 

            $i = $start + 1;
            while($fetch = mysqli_fetch_object($statement))
            {  
              $output .= '<tr> 
                <td class="slnocol">'.$i.'</td> 
                <td class="jrno">'.$fetch->jrno.'</td>
                <td class="dtcol">'.$fetch->req_date.'</td>
                <td class="jrtitle">'.$fetch->job_title.'</td>
                <td class="deptcol">';

                $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
                $dept_ftch = mysqli_fetch_object($dept_qry);
                $output .= $dept_ftch->dept_name; 
                
                $output .= '</td><td class="location">';
                  $ftchnmqry1 = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
                  if(mysqli_num_rows($ftchnmqry1) > 0){
                    $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);   
                    $output .= $ftchnmres1->lname; 
                  } else {
                    $output .= $fetch->location; 
                  }
                  $output .='</td>
                  <td class="exprnce">'.$fetch->experience.'</td>
                  <td class="no_of_pos">'.$fetch->no_of_pos.'</td>
                  <td class="no_of_pos_filled">0</td><td>';

                  $stage_no = $fetch->stage_no;
                  $stat = $fetch->cancel_aprval_status;
                  $created_by = $fetch->req_meb_id;
                  $project_id = $subproj_id = $request_amount = '';
                  if(($stat == '1') && ($stage_no == '0')){
                       $output .= 'OPEN';
                  }
                  else if(($stat == '0') || ($stat == '2')){
                      $url = 'hr/recruiter_assignment.php';
                      $menuid = getMenuById($con,$url);// provide menu id
                      $dept_id = getdeptid($con,$created_by);
                      $output .=  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
                  }else{
                      $output .= statuswithother($con,'manpower_recruiter_assignment','reqst_by', $fetch->reqst_by, $stat ,'approve_by');
                  }

                $output .= '</td>
                <td class="empdtlsm">';
                  $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->recruiter_id')");
                  $empdtlsm = mysqli_fetch_object($rec); 
                  $output .= $empdtlsm->name;

                $output .= '</td><td class="oprtn"><a onclick="window.open(\''.SITE_URL.'/basic/hr/view_cancel_manpwr_recruiter.php?id='.$fetch->jrno.'&tabId=closedtab\', \'_blank\', \'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes\')" style="text-decoration:none;" class="btn btn-info btn-xs"><b>VIEW</b></a></td></tr>';

             $i++ ;
            }
          }
          else{
            $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
          }
      } else if($pgDtls == "assigntome_tab"){
          if($total_data > 0)
          { 

            $i = $start + 1;
            while($fetch = mysqli_fetch_object($statement))
            {  
              $output .= '<tr> 
                <td class="slnocol">'.$i.'</td> 
                <td class="jrno">'.$fetch->jrno.'</td>
                <td class="dtcol">'.$fetch->req_date.'</td>
                <td class="jrtitle">'.$fetch->job_title.'</td>
                <td class="deptcol">';

                $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
                $dept_ftch = mysqli_fetch_object($dept_qry);
                $output .= $dept_ftch->dept_name; 
                
                $output .= '</td><td class="location">';
                  $ftchnmqry1 = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
                  if(mysqli_num_rows($ftchnmqry1) > 0){
                    $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);   
                    $output .= $ftchnmres1->lname; 
                  } else {
                    $output .= $fetch->location; 
                  }
                  $output .='</td>
                  <td class="exprnce">'.$fetch->experience.'</td>
                  <td class="no_of_pos">'.$fetch->no_of_pos.'</td>
                  <td class="no_of_pos_filled">0</td><td>';

                  $stage_no = $fetch->stage_no;
                  $stat = $fetch->cancel_aprval_status;
                  $created_by = $fetch->req_meb_id;
                  $project_id = $subproj_id = $request_amount = '';
                  if(($stat == '1') && ($stage_no == '0')){
                       $output .= 'OPEN';
                  }
                  else if(($stat == '0') || ($stat == '2')){
                      $url = 'hr/recruiter_assignment.php';
                      $menuid = getMenuById($con,$url);// provide menu id
                      $dept_id = getdeptid($con,$created_by);
                      $output .=  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
                  }else{
                      $output .= statuswithother($con,'manpower_recruiter_assignment','reqst_by', $fetch->reqst_by, $stat ,'approve_by');
                  }

                $output .= '</td>
                <td class="empdtlsm">';
                  $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->recruiter_id')");
                  $empdtlsm = mysqli_fetch_object($rec); 
                  $output .= $empdtlsm->name;

                $output .= '</td><td class="oprtn"><a onclick="window.open(\''.SITE_URL.'/basic/hr/view_cancel_manpwr_recruiter.php?id='.$fetch->jrno.'&tabId=closedtab\', \'_blank\', \'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes\')" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>VIEW</b></a></td></tr>';

             $i++ ;
            }
          }
          else{
            $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
          }
      }
    }
  // for manpower recruiter management page end

  // for manage cancel assignment page start
    if($pageName == "assn_aprval"){
      if($pgDtls == "pending_tab"){
       $url = 'hr/recruiter_assignment.php';
       $menuid = getMenuById($con,$url);
       $totl = gettotal_pendingcount($con,'manpower_recruiter_assignment','cancel_aprval_status','stage_no',$menuid,'','reqst_by','mnpwr_recruiter_assn_hstry');
        $total_data = $totl[0];

        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  
            $emp_id = $_SESSION['ERP_SESS_ID'];
            $stage_no = $fetch->stage_no;
            $stat = $fetch->cancel_aprval_status;
            $url = 'hr/recruiter_assignment.php';
            $menuid = getMenuById($con,$url);// provide menu id
            $dept_id = getdeptid($con,$fetch->req_meb_id);
            $prj_id = $subprj_id = $requestamt = '';
            $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
            $getapproval=mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
            $stage_number = mysqli_num_rows($approval_sqrydtls1);
            
            if($stage_number==0){
                $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                $dtls_emp_type = $getapproval_final->emp_type;
            }else{
                $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                $getapproval_emp=mysqli_fetch_object($approval_emp);
                $dtls_emp_type = $getapproval_emp->emp_type;
            }

            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$fetch->req_meb_id);
            $appr_arr=explode(",",$approvar);
            if(in_array($emp_id,$appr_arr)){   

            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="dtcol">'.$fetch->req_date.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td><td class="location">';
                $ftchnmqry1 = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
                if(mysqli_num_rows($ftchnmqry1) > 0){
                  $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);   
                  $output .= $ftchnmres1->lname; 
                } else {
                  $output .= $fetch->location; 
                }
                $output .='</td>
                <td class="exprnce">'.$fetch->experience.'</td>
                <td class="no_of_pos">'.$fetch->no_of_pos.'</td>
                <td class="no_of_pos_filled">0</td><td style="color:green;font-weight:bold;">IN PROGRESS</td>
              <td class="empdtlsm">';
                $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->recruiter_id')");
                $empdtlsm = mysqli_fetch_object($rec); 
                $output .= $empdtlsm->name;

              $output .= '</td><td class="oprtn">';
                            $output .= '<a onclick="window.open(\''.SITE_URL.'/basic/hr/view_manage_cancel_assignment.php?id='.$fetch->manpwr_req_id.'\', \'_blank\', \'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes\')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>VIEW</b></a></td></tr>';

           $i++ ;
          }
        }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }

      if($pgDtls == "recheck_tab"){

        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  
            
            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="dtcol">'.$fetch->req_date.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td><td class="location">';
                $ftchnmqry1 = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
                if(mysqli_num_rows($ftchnmqry1) > 0){
                  $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);   
                  $output .= $ftchnmres1->lname; 
                } else {
                  $output .= $fetch->location; 
                }
                $output .='</td>
                <td class="exprnce">'.$fetch->experience.'</td>
                <td class="no_of_pos">'.$fetch->no_of_pos.'</td>
                <td class="no_of_pos_filled">0</td><td style="color:green;font-weight:bold;">IN PROGRESS</td>
              <td class="empdtlsm">';
                $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->recruiter_id')");
                $empdtlsm = mysqli_fetch_object($rec); 
                $output .= $empdtlsm->name;

              $output .= '</td><td class="oprtn">';
                            $output .= '<a onclick="window.open(\''.SITE_URL.'/basic/hr/view_reassign_manpwr_recruiter.php?id='.$fetch->manpwr_req_id.'&tabId=rechecktab\', \'_blank\', \'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes\')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>RECHECK</b></a></td></tr>';

           $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      } 

      if($pgDtls == "hold_tab"){

        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  
            
            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="dtcol">'.$fetch->req_date.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td><td class="location">';
                $ftchnmqry1 = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=$fetch->location");
                if(mysqli_num_rows($ftchnmqry1) > 0){
                  $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);   
                  $output .= $ftchnmres1->lname; 
                } else {
                  $output .= $fetch->location; 
                }
                $output .='</td>
                <td class="exprnce">'.$fetch->experience.'</td>
                <td class="no_of_pos">'.$fetch->no_of_pos.'</td>
                <td class="no_of_pos_filled">0</td><td style="color:green;font-weight:bold;">IN PROGRESS</td>
              <td class="empdtlsm">';
                $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->recruiter_id')");
                $empdtlsm = mysqli_fetch_object($rec); 
                $output .= $empdtlsm->name;

              $output .= '</td><td class="oprtn">';
                            $output .= '<a onclick="window.open(\''.SITE_URL.'/basic/hr/view_manage_cancel_assignment.php?id='.$fetch->manpwr_req_id.'\', \'_blank\', \'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes\')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a></td></tr>';

            $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }
    }
  // for manage cancel assignment page end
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
if($pageName == "others"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);
?>

