<?php
require_once('../auth.php');
include_once('../approvalmatrixfunction.php');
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
$tab = $_POST['tab_ID'];
$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;

$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

$statement = mysqli_query($con, $query);
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
//$statement->execute();

$total_filter_data = mysqli_num_rows($statement);

$output ="";
$output1 ="";

//From here changes start as per requirment
  if ($pageName == "lo_details") {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $output .= '<tr>
                         <td>' . $i++ . '</td>
                         <td>' . $fetch->jrno . '</td>
                         <td>' . $fetch->job_title . '</td>
                          <td>';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td>
                          <td>'.$fetch->indept_prom.'</td>
                          <td>'.$fetch->expected_ctc.'</td>
                          <td>'.$fetch->experience.'</td>
                          <td>';
                              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                              $ftchnmres = mysqli_fetch_object($ftchnmqry);
                              $output .= $ftchnmres->fullname;
              $output .= '</td>
                         <td class="text-center">';
        
                                $stage_no = $fetch->aprove_stage;
                                $stat = $fetch->apprv_status;
                                $url = 'hr/managemanpower_approvallist_new.php';
                                $menuid = getMenuById($con, $url);
                                $table_name = "hr_manpowerreq_message";
                                $fieldname = "manpwr_id";
                                $refid = $fetch->id;
                                $refcolmn = "approval_status";
                                $getfield = "stage_remark";
                                
                                if ($stat == '0') {
                                    $status = 'Raised';
                                } else {
                                    $status = getstatus($con, $table_name, $fieldname, $refid, $getfield, $refcolmn);
                                }
                                
                                if ($stat == '0') {
                                  $output .= '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;">' . $status . '</span>';

                                }elseif ($stat == '6') {
                                  $output .= '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';

                                }
                                elseif ($stat == '3') {
                                  $output .= '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';

                                } elseif ($stat == '1') {
                                   $output .= '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';

                                }else{
                                  $output .= '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status . '</span>';

                                }
                                $new_date_created_on = date('d-m-Y', strtotime($fetch->created_on));
                                                   
                            $output .= '</td>
                                          <td>' . $new_date_created_on . '</td>
                                          <td>';
                            
                            $empid = $fetch->req_meb_id;
                            $url =  'hr/managemanpower_approvallist_new.php';
                            $menuid = getMenuById($con, $url);
                            $deptid = getdeptid($con, $empid);
                            $stage_no = $fetch->aprove_stage;
                            $stat = $fetch->apprv_status;
                            
                            if ($stat == 0 || $stat == 2) {
                                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                            } else {
                                $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                            }
            
                      if ($stat == '0') {
                        $output .= '<span style="color:#cf8e09"><b>' . $data . '</b></span>';

                      }elseif ($stat == '6') {
                        $output .= '<span style="color:#ed063ed6"><b>' . $data . '</b></span>';

                      }
                      elseif ($stat == '3') {
                        $output .= '<span style="color:#a74402"><b>' . $data . '</b></span>';

                      } elseif ($stat == '1') {
                         $output .= '<span style="color:#419f0f"><b>' . $data . '</b></span>';

                      }else{
                        $output .= '<span style="color:#696cff"><b>' . $data . '</b></span>';
                      }
           $output .= '</td>
              <td class="side oprtn">';

                    //      
              $app_status = $fetch->app_status;
              $sessionid = $_SESSION['ERP_SESS_ID'];


              $output .= '<a href="viewmanp.php?id='.$fetch->id.'&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>';

              
              if($fetch->apprv_status == 0 && $fetch->req_meb_id == $_SESSION['ERP_SESS_ID']){
               $output .= '<a href="manpreq.php?id='.$fetch->id.'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1 mr-1"><b><i class="fa-solid fa-pen-to-square"></i>Edit</b></a>' ;
               }else if($fetch->apprv_status == 3 && $fetch->req_meb_id == $_SESSION['ERP_SESS_ID'] && $tab == 'rchk_tab'){
               $output .= '<a href="manpreq.php?id='.$fetch->id.'" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><b>Recheck</b></a>' ;
               }
               $output .= '</td>
            </tr>';
        }
    }
    else{
        $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
    }
  }
  if ($pageName == "all_details") {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $output .= '<tr>
                         <td>' . $i++ . '</td>
                         <td>' . $fetch->jrno . '</td>
                         <td>' . $fetch->job_title . '</td>
                          <td>';

              $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
              $dept_ftch = mysqli_fetch_object($dept_qry);
              $output .= $dept_ftch->dept_name; 
              
              $output .= '</td>
                          <td>'.$fetch->indept_prom.'</td>
                          <td>'.$fetch->expected_ctc.'</td>
                          <td>'.$fetch->experience.'</td>
                          <td>';
                              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                              $ftchnmres = mysqli_fetch_object($ftchnmqry);
                              $output .= $ftchnmres->fullname;
              $output .= '</td>
                         <td class="text-center">';
        
                                $stage_no = $fetch->aprove_stage;
                                $stat = $fetch->apprv_status;
                                $url = 'hr/managemanpower_approvallist_new.php';
                                $menuid = getMenuById($con, $url);
                                $table_name = "hr_manpowerreq_message";
                                $fieldname = "manpwr_id";
                                $refid = $fetch->id;
                                $refcolmn = "approval_status";
                                $getfield = "stage_remark";
                                
                                if ($stat == '0') {
                                    $status = 'Raised';
                                } else {
                                    $status = getstatus($con, $table_name, $fieldname, $refid, $getfield, $refcolmn);
                                }
                                
                                if ($stat == '0') {
                                  $output .= '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;">' . $status . '</span>';

                                }elseif ($stat == '6') {
                                  $output .= '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';

                                }
                                elseif ($stat == '3') {
                                  $output .= '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';

                                } elseif ($stat == '1') {
                                   $output .= '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';

                                }else{
                                  $output .= '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status . '</span>';

                                }
                                $new_date_created_on = date('d-m-Y', strtotime($fetch->created_on));
                                                   
                            $output .= '</td>
                                          <td>' . $new_date_created_on . '</td>
                                          <td>';
                            
                            $empid = $fetch->req_meb_id;
                            $url =  'hr/managemanpower_approvallist_new.php';
                            $menuid = getMenuById($con, $url);
                            $deptid = getdeptid($con, $empid);
                            $stage_no = $fetch->aprove_stage;
                            $stat = $fetch->apprv_status;
                            
                            if ($stat == 0 || $stat == 2) {
                                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                            } else {
                                $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                            }
            
                      if ($stat == '0') {
                        $output .= '<span style="color:#cf8e09"><b>' . $data . '</b></span>';

                      }elseif ($stat == '6') {
                        $output .= '<span style="color:#ed063ed6"><b>' . $data . '</b></span>';

                      }
                      elseif ($stat == '3') {
                        $output .= '<span style="color:#a74402"><b>' . $data . '</b></span>';

                      } elseif ($stat == '1') {
                         $output .= '<span style="color:#419f0f"><b>' . $data . '</b></span>';

                      }else{
                        $output .= '<span style="color:#696cff"><b>' . $data . '</b></span>';
                      }
           $output .= '</td>
              <td class="side oprtn">';
              $output .= '<a href="viewmanp.php?id='.$fetch->id.'&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a></td>
            </tr>';
        }
    }
    else{
        $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
    }
  }
  if ($pageName == "approve_details") {
    if($tab == "all_tab"){
      if ($total_data > 0) {
          $i = $start + 1;
          while ($fetch = mysqli_fetch_object($statement)) {
              $output .= '<tr>
                           <td>' . $i++ . '</td>
                           <td>' . $fetch->jrno . '</td>
                           <td>' . $fetch->job_title . '</td>
                            <td>';

                $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
                $dept_ftch = mysqli_fetch_object($dept_qry);
                $output .= $dept_ftch->dept_name; 
                
                $output .= '</td>
                            <td>'.$fetch->indept_prom.'</td>
                            <td>'.$fetch->expected_ctc.'</td>
                            <td>'.$fetch->experience.'</td>
                            <td>';
                                $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                                $ftchnmres = mysqli_fetch_object($ftchnmqry);
                                $output .= $ftchnmres->fullname;
                $output .= '</td>
                           <td class="text-center">';
          
                                  $stage_no = $fetch->aprove_stage;
                                  $stat = $fetch->apprv_status;
                                  $url = 'hr/managemanpower_approvallist_new.php';
                                  $menuid = getMenuById($con, $url);
                                  $table_name = "hr_manpowerreq_message";
                                  $fieldname = "manpwr_id";
                                  $refid = $fetch->id;
                                  $refcolmn = "approval_status";
                                  $getfield = "stage_remark";
                                  
                                  if ($stat == '0') {
                                      $status = 'Raised';
                                  } else {
                                      $status = getstatus($con, $table_name, $fieldname, $refid, $getfield, $refcolmn);
                                  }
                                  
                                  if ($stat == '0') {
                                    $output .= '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;">' . $status . '</span>';

                                  }elseif ($stat == '6') {
                                    $output .= '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';

                                  }
                                  elseif ($stat == '3') {
                                    $output .= '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';

                                  } elseif ($stat == '1') {
                                     $output .= '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';

                                  }else{
                                    $output .= '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status . '</span>';

                                  }
                                  $new_date_created_on = date('d-m-Y', strtotime($fetch->cdate));
                                                     
                              $output .= '</td>
                                            <td>' . $new_date_created_on . '</td>
                                            <td>';
                              
                              $empid = $fetch->req_meb_id;
                              $url =  'hr/managemanpower_approvallist_new.php';
                              $menuid = getMenuById($con, $url);
                              $deptid = getdeptid($con, $empid);
                              $stage_no = $fetch->aprove_stage;
                              $stat = $fetch->apprv_status;
                              $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                              
              
                        if ($stat == '0') {
                          $output .= '<span style="color:#cf8e09"><b>' . $data . '</b></span>';

                        }elseif ($stat == '6') {
                          $output .= '<span style="color:#ed063ed6"><b>' . $data . '</b></span>';

                        }
                        elseif ($stat == '3') {
                          $output .= '<span style="color:#a74402"><b>' . $data . '</b></span>';

                        } elseif ($stat == '1') {
                           $output .= '<span style="color:#419f0f"><b>' . $data . '</b></span>';

                        }else{
                          $output .= '<span style="color:#696cff"><b>' . $data . '</b></span>';
                        }
             $output .= '</td>
                <td class="side oprtn">';
                $output .= '<a href="viewmanp.php?id='.$fetch->mid.'" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a></td>
              </tr>';
          }
      }
      else{
          $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
      }
    }
    if($tab == "rchk_tab"){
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
            <td class="text-center">';
          
                                  $stage_no = $fetch->aprove_stage;
                                  $stat = $fetch->apprv_status;
                                  $url = 'hr/managemanpower_approvallist_new.php';
                                  $menuid = getMenuById($con, $url);
                                  $table_name = "hr_manpowerreq_message";
                                  $fieldname = "manpwr_id";
                                  $refid = $fetch->id;
                                  $refcolmn = "approval_status";
                                  $getfield = "stage_remark";
                                  
                                  if ($stat == '0') {
                                      $status = 'Raised';
                                  } else {
                                      $status = getstatus($con, $table_name, $fieldname, $refid, $getfield, $refcolmn);
                                  }
                                  
                                  if ($stat == '0') {
                                    $output .= '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;">' . $status . '</span>';

                                  }elseif ($stat == '6') {
                                    $output .= '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';

                                  }
                                  elseif ($stat == '3') {
                                    $output .= '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';

                                  } elseif ($stat == '1') {
                                     $output .= '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';

                                  }else{
                                    $output .= '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status . '</span>';

                                  }
            $output .='</td>';
            $new_date_created_on = date('d-m-Y', strtotime($fetch->cdate));
            $output .= '<td class="dtcol">'.$new_date_created_on.'</td>
            <td class="sts">';
              $stat = $fetch->apprv_status;
              $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->mid, $stat ,'message_by');
              $output .= '<span style="color:#a74402"><b>' . $data . '</b></span>';
            $output .= '</td>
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
    if($tab == "hold_tab"){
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
            <td class="text-center">';
          
                                  $stage_no = $fetch->aprove_stage;
                                  $stat = $fetch->apprv_status;
                                  $url = 'hr/managemanpower_approvallist_new.php';
                                  $menuid = getMenuById($con, $url);
                                  $table_name = "hr_manpowerreq_message";
                                  $fieldname = "manpwr_id";
                                  $refid = $fetch->id;
                                  $refcolmn = "approval_status";
                                  $getfield = "stage_remark";
                                  
                                  if ($stat == '0') {
                                      $status = 'Raised';
                                  } else {
                                      $status = getstatus($con, $table_name, $fieldname, $refid, $getfield, $refcolmn);
                                  }
                                  
                                  if ($stat == '0') {
                                    $output .= '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;">' . $status . '</span>';

                                  }elseif ($stat == '6') {
                                    $output .= '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';

                                  }
                                  elseif ($stat == '3') {
                                    $output .= '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';

                                  } elseif ($stat == '1') {
                                     $output .= '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';

                                  }else{
                                    $output .= '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status . '</span>';

                                  }
            $output .='</td>';
            $new_date_created_on = date('d-m-Y', strtotime($fetch->created_on));
            $output .= '<td class="dtcol">'.$new_date_created_on.'</td>
            <td class="sts">';
              $stat = $fetch->apprv_status;
              $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->mid, $stat ,'message_by');
              $output .= '<span style="color:#696cff"><b>' . $data . '</b></span>';
            $output .= '</td>
            <td class="oprtn text-center">';
                $output .= '<a href="viewmanp.php?id='.$fetch->mid.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>';
            $output .= '</td>
            </tr>';
         $i++ ;
        }
      }
      else{
        $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
      }
    }
  }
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
if($pageName == "PTI Apprv"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);
?>



