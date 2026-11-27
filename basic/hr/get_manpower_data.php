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

if($pageName == "pending_tab"){
  $filter_query = $query;
}else{

$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
}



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

  // for all tabs in managemanpower_approvallist_new.php file start
    if(!isset($pgDtls)){

      if($pageName == "all_tab"){
        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  

            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td>
              <td class="categry">'.$fetch->indept_prom.'</td>
              <td class="expctc">'.$fetch->expected_ctc.'</td>
              <td class="exprnce">'.$fetch->experience.'</td>
              <td class="req_by">';
                $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                $ftchnmres = mysqli_fetch_object($ftchnmqry);
                $output .= $ftchnmres->fullname;
              $output .= '</td>
              <td class="sts">';
                $stage_no = $fetch->aprove_stage;
                $stat = $fetch->apprv_status;
                $created_by = $fetch->req_meb_id;
                $project_id=$subproj_id=$request_amount='';
                if(($stat == '0') || ($stat == '2')){
                  $url = 'hr/managemanpower_approvallist_new.php';
                  $menuid = getMenuById($con,$url);// provide menu id
                  $dept_id = getdeptid($con,$created_by);
                  $output .=  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
                }else {
                   $output .= statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                }
                $new_date_created_on = date('d-m-Y', strtotime($fetch->created_on));
              $output .= '</td>
              <td class="dtcol">'.$new_date_created_on.'</td>
              <td class="oprtn">
                  <a href="viewmanp.php?id='.$fetch->id.'&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
              </td>';
              if($fetch->apprv_status == 0 && $fetch->req_meb_id == $_SESSION['ERP_SESS_ID']){
               $output .= "<a href='manpreq.php?id='".$fetch->id."' style='text-decoration:none;' class='btn btn-success btn-xs'><b>Edit</b></a>" ;
               }else if($fetch->apprv_status == 3 && $fetch->req_meb_id == $_SESSION['ERP_SESS_ID']){
               $output .= "<a href='manpreq.php?id='".$fetch->id."' style='text-decoration:none;' class='btn btn-success btn-xs'><b>Recheck</b></a>" ;
               }
              $output .= '</tr>';
           $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }
      if($pageName == "aprv_tab"){
        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  
            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td>
              <td class="categry">'.$fetch->indept_prom.'</td>
              <td class="expctc">'.$fetch->expected_ctc.'</td>
              <td class="exprnce">'.$fetch->experience.'</td>
              <td class="req_by">';
                $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                $ftchnmres = mysqli_fetch_object($ftchnmqry);
                $output .= $ftchnmres->fullname;
              $output .= '</td>
              <td class="sts">';
                $stat = $fetch->apprv_status;
                $output .= statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                $new_date_created_on = date('d-m-Y', strtotime($fetch->created_on));
              $output .= '</td>
              <td class="dtcol">'.$new_date_created_on.'</td>
              <td class="oprtn">
                  <a href="viewmanp.php?id='.$fetch->id.'&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
              </td>';
              $output .= '</tr>';
           $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }
      if($pageName == "cncl_tab"){
        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  

            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td>
              <td class="categry">'.$fetch->indept_prom.'</td>
              <td class="expctc">'.$fetch->expected_ctc.'</td>
              <td class="exprnce">'.$fetch->experience.'</td>
              <td class="req_by">';
                $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                $ftchnmres = mysqli_fetch_object($ftchnmqry);
                $output .= $ftchnmres->fullname;
              $output .= '</td>
              <td class="sts">';
                $stat = $fetch->apprv_status;
                $output .= statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                $new_date_created_on = date('d-m-Y', strtotime($fetch->created_on));
              $output .= '</td>
              <td class="dtcol">'.$new_date_created_on.'</td>
              <td class="oprtn">
                  <a href="viewmanp.php?id='.$fetch->id.'&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
              </td>';
              $output .= '</tr>';
           $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }
      if($pageName == "rchk_tab"){
        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  

            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td>
              <td class="categry">'.$fetch->indept_prom.'</td>
              <td class="expctc">'.$fetch->expected_ctc.'</td>
              <td class="exprnce">'.$fetch->experience.'</td>
              <td class="req_by">';
                $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                $ftchnmres = mysqli_fetch_object($ftchnmqry);
                $output .= $ftchnmres->fullname;
              $output .= '</td>
              <td class="sts">';
                $stat = $fetch->apprv_status;
                $output .= statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                $new_date_created_on = date('d-m-Y', strtotime($fetch->created_on));
              $output .= '</td>
              <td class="dtcol">'.$new_date_created_on.'</td>
              <td class="oprtn">
                  <a href="viewmanp.php?id='.$fetch->id.'&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a><a href="manpreq.php?id='.$fetch->id.'" style="text-decoration:none;border: 2px solid;" class="btn btn-secondary btn-xs"><b>Recheck</b></a>';
              $output .='</td></tr>';
           $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }
      if($pageName == "hold_tab"){
        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  

            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td>
              <td class="categry">'.$fetch->indept_prom.'</td>
              <td class="expctc">'.$fetch->expected_ctc.'</td>
              <td class="exprnce">'.$fetch->experience.'</td>
              <td class="req_by">';
                $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                $ftchnmres = mysqli_fetch_object($ftchnmqry);
                $output .= $ftchnmres->fullname;
              $output .= '</td>
              <td class="sts">';
                $stat = $fetch->apprv_status;
                $output .= statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                $new_date_created_on = date('d-m-Y', strtotime($fetch->created_on));
              $output .= '</td>
              <td class="dtcol">'.$new_date_created_on.'</td>
              <td class="oprtn">
                  <a href="viewmanp.php?id='.$fetch->id.'&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
              </td>';
              $output .= '</tr>';
           $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }
    }
  // for all tabs in managemanpower_approvallist_new.php file end

  // for all tabs in mngmpwr_all.php file start
    if(isset($pgDtls) && $pgDtls == "all_list"){ 

      if($pageName == "all_tab"){
        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  

            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td>
              <td class="categry">'.$fetch->indept_prom.'</td>
              <td class="expctc">'.$fetch->expected_ctc.'</td>
              <td class="exprnce">'.$fetch->experience.'</td>
              <td class="req_by">';
                $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                $ftchnmres = mysqli_fetch_object($ftchnmqry);
                $output .= $ftchnmres->fullname;
              $output .= '</td>
              <td class="sts">';
                $stage_no = $fetch->aprove_stage;
                $stat = $fetch->apprv_status;
                $created_by = $fetch->req_meb_id;
                $project_id=$subproj_id=$request_amount='';
                if(($stat == '0') || ($stat == '2')){
                  $url = 'hr/managemanpower_approvallist_new.php';
                  $menuid = getMenuById($con,$url);// provide menu id
                  $dept_id = getdeptid($con,$created_by);
                  $output .=  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
                }else {
                   $output .= statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                }
                $new_date_created_on = date('d-m-Y', strtotime($fetch->created_on));
              $output .= '</td>
              <td class="dtcol">'.$new_date_created_on.'</td>
              <td class="oprtn">
                  <a href="viewmanp.php?id='.$fetch->id.'&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
              </td>';
              $output .= '</tr>';
           $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }
      if($pageName == "aprv_tab"){
        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  
            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td>
              <td class="categry">'.$fetch->indept_prom.'</td>
              <td class="expctc">'.$fetch->expected_ctc.'</td>
              <td class="exprnce">'.$fetch->experience.'</td>
              <td class="req_by">';
                $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                $ftchnmres = mysqli_fetch_object($ftchnmqry);
                $output .= $ftchnmres->fullname;
              $output .= '</td>
              <td class="sts">';
                $stat = $fetch->apprv_status;
                $output .= statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                $new_date_created_on = date('d-m-Y', strtotime($fetch->created_on));
              $output .= '</td>
              <td class="dtcol">'.$new_date_created_on.'</td>
              <td class="oprtn">
                  <a href="viewmanp.php?id='.$fetch->id.'&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
              </td>';
              $output .= '</tr>';
           $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }
      if($pageName == "cncl_tab"){
        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  

            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td>
              <td class="categry">'.$fetch->indept_prom.'</td>
              <td class="expctc">'.$fetch->expected_ctc.'</td>
              <td class="exprnce">'.$fetch->experience.'</td>
              <td class="req_by">';
                $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                $ftchnmres = mysqli_fetch_object($ftchnmqry);
                $output .= $ftchnmres->fullname;
              $output .= '</td>
              <td class="sts">';
                $stat = $fetch->apprv_status;
                $output .= statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                $new_date_created_on = date('d-m-Y', strtotime($fetch->created_on));
              $output .= '</td>
              <td class="dtcol">'.$new_date_created_on.'</td>
              <td class="oprtn">
                  <a href="viewmanp.php?id='.$fetch->id.'&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
              </td>';
              $output .= '</tr>';
           $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }
      if($pageName == "rchk_tab"){
        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  

            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td>
              <td class="categry">'.$fetch->indept_prom.'</td>
              <td class="expctc">'.$fetch->expected_ctc.'</td>
              <td class="exprnce">'.$fetch->experience.'</td>
              <td class="req_by">';
                $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                $ftchnmres = mysqli_fetch_object($ftchnmqry);
                $output .= $ftchnmres->fullname;
              $output .= '</td>
              <td class="sts">';
                $stat = $fetch->apprv_status;
                $output .= statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                $new_date_created_on = date('d-m-Y', strtotime($fetch->created_on));
              $output .= '</td>
              <td class="dtcol">'.$new_date_created_on.'</td>
              <td class="oprtn">
                  <a href="viewmanp.php?id='.$fetch->id.'&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>';
              $output .='</td></tr>';
           $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }
      if($pageName == "hold_tab"){
        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  

            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td>
              <td class="categry">'.$fetch->indept_prom.'</td>
              <td class="expctc">'.$fetch->expected_ctc.'</td>
              <td class="exprnce">'.$fetch->experience.'</td>
              <td class="req_by">';
                  $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                  $ftchnmres = mysqli_fetch_object($ftchnmqry);
                  $output .= $ftchnmres->fullname;
              $output .= '</td>
              <td class="sts">';
                $stat = $fetch->apprv_status;
                $output .= statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                $new_date_created_on = date('d-m-Y', strtotime($fetch->created_on));
              $output .= '</td>
              <td class="dtcol">'.$new_date_created_on.'</td>
              <td class="oprtn">
                  <a href="viewmanp.php?id='.$fetch->id.'&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
              </td>';
              $output .= '</tr>';
           $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }
    }
  // for all tabs in mngmpwr_all.php file end

  // for all tabs in mngmpwr_approve_new.php file start
    if(isset($pgDtls) && $pgDtls == "aprval_list"){
      if($pageName == "rchk_tab"){
        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  
            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td>
              <td class="categry">'.$fetch->indept_prom.'</td>
              <td class="expctc">'.$fetch->expected_ctc.'</td>
              <td class="exprnce">'.$fetch->experience.'</td>
              <td class="req_by">';
                
                  $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                  $ftchnmres = mysqli_fetch_object($ftchnmqry);
                  $output .= $ftchnmres->fullname;
                  
              $output .= '</td>
              <td class="sts">';
                $stat = $fetch->apprv_status;
                $output .= statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->mid, $stat ,'message_by');
                $new_date_created_on = date('d-m-Y', strtotime($fetch->cdate));
              $output .= '</td>
              <td class="dtcol">'.$new_date_created_on.'</td>
              <td class="oprtn text-center">
                  <a href="viewmanp.php?id='.$fetch->mid.'&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>';
                if($fetch->req_meb_id == $sessionid){
                  $output .= '<a href="manpreq.php?id='.$fetch->mid.'" style="text-decoration:none;border: 2px solid;" class="btn btn-secondary btn-xs"><b>Recheck</b></a>';
                }
              $output .='</td></tr>';
           $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }
      if($pageName == "hold_tab"){
        if($total_data > 0)
        { 

          $i = $start + 1;
          while($fetch = mysqli_fetch_object($statement))
          {  

            $output .= '<tr> 
              <td class="slnocol">'.$i.'</td> 
              <td class="jrno">'.$fetch->jrno.'</td>
              <td class="jrtitle">'.$fetch->job_title.'</td>
              <td class="deptcol">';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td>
              <td class="categry">'.$fetch->indept_prom.'</td>
              <td class="expctc">'.$fetch->expected_ctc.'</td>
              <td class="exprnce">'.$fetch->experience.'</td>
              <td class="req_by">';
               
                  $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                  $ftchnmres = mysqli_fetch_object($ftchnmqry);
                  $output .= $ftchnmres->fullname;
                 
              $output .= '</td>
              <td class="sts">';
                $stat = $fetch->apprv_status;
                $output .= statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->mid, $stat ,'message_by');
                $new_date_created_on = date('d-m-Y', strtotime($fetch->created_on));
              $output .= '</td>
              <td class="dtcol">'.$new_date_created_on.'</td>
              <td class="oprtn text-center">';
                if((isset($pgDtls) && $pgDtls == 'aprval_list')){
                  $output .= '<a href="viewmanp.php?id='.$fetch->mid.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>';
                }else {
                  $output .= '<a href="viewmanp.php?id='.$fetch->mid.'&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>';
                }
              $output .= '</td>
              </tr>';
           $i++ ;
          }
        }
        else{
          $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }
      if($pageName == "pending_tab"){
        $url = 'hr/managemanpower_approvallist_new.php';
        $menuid = getMenuById($con,$url);
        $totl = gettotal_pendingcount($con,'hr_manpower_requisition','apprv_status','aprove_stage',$menuid,'','req_meb_id','hr_manpowerreq_message');
        $total_data = $totl[0];
        if($total_data > 0)
        {
          $j = $start + 1;
          while($fetch1 = mysqli_fetch_object($statement))
          {   
            $prj_id=$subprj_id=$requestamt='';
            $stage_no = $fetch1->aprove_stage;
            $stat = $fetch1->apprv_status;
            $createddate = $fetch1->created_on;
            $created_by=$fetch1->req_meb_id;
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
            $dept_id=getdeptid($con,$created_by);
            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
            $appr_arr=explode(",",$approvar);

            // $stage_no = $fetch1->aprove_stage;
            // $status = $fetch1->apprv_status;
            // $approver = checkbutton($con, $menuid, $stage_no, $status);                            
            // $appr_arr = explode(",", $approver);                            


            if(in_array($sessionid,$appr_arr))
            {                                                   
        
              $output .= '<tr> 
              <td class="slnocol2 sorting">'.$j.'</td> 
              <td class="jrno2 sorting">'.$fetch1->jrno.'</td>
              <td class="jrtitle2 sorting">'.$fetch1->job_title.'</td>
              <td class="deptcol2 sorting">';
                  
                  $dept_qry1 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch1->dept_id);
                  $dept_ftch1 = mysqli_fetch_object($dept_qry1);
                  $output .= $dept_ftch1->dept_name; 
                 
              $output .='</td>

              <td class="categry2 sorting">'.$fetch1->indept_prom.'</td>

              <td class="paygrde2 sorting">'.$fetch1->expected_ctc.'</td>

              <td class="exprnce2 sorting">'.$fetch1->experience.'</td>

              <td class="rqstbycol2 sorting">'; 
                  
                  $emp_qry1 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch1->req_meb_id);
                  $emp_ftch1 = mysqli_fetch_object($emp_qry1);
                  $output .= $emp_ftch1->fullname; 
                  
              $output .= '</td>

              <td class="stscol2 sorting">';
                  
                      $stage_no = $fetch1->aprove_stage;
                      $stat = $fetch1->apprv_status;
                      $created_by = $fetch1->req_meb_id;
                      $project_id = $subproj_id = $request_amount = '';
                      if(($stat == '0') || ($stat == '2')){
                        $url = 'hr/managemanpower_approvallist_new.php';
                        $menuid = getMenuById($con,$url);// provide menu id
                        $dept_id = getdeptid($con,$created_by);
                        $output .= payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
                      }else{
                        $output .= statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch1->id, $stat ,'message_by');
                      }
              $output .='</td>

              <td class="datecol2 sorting">';
                $new_date_created_on = date('d-m-Y', strtotime($fetch1->created_on));
                $output .= $new_date_created_on;
                $output .= '</td>

              <td class="oprtn text-center sorting">
                  <a href="viewmanp.php?id='.$fetch1->id.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
              </td></tr>';
            } 
            $j++;
          }
        } else {
          $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
        }
      }
    }
  // for all tabs in mngmpwr_approve_new.php file end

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