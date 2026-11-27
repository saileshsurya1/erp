<?php
    require_once('../auth.php'); 
    require_once('../config.php');
    include('../approvalmatrixfunction.php');
    include_once('../workflownotif.php');
    date_default_timezone_set("Asia/Kolkata");
    require_once '../new_header.php' ;
?>
<?php
  $pg_type = isset($_GET['pg_type']) ? $_GET['pg_type'] : 'my_tab';
  if(isset($_GET['id'])){
    $id = $_GET['id'];
    $pg_type =$_GET['pg_type'];
    $sql_fetch = mysqli_query($con,"SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.id='$id' GROUP BY x.id  ORDER BY x.`id` DESC");
    $fetch=mysqli_fetch_object($sql_fetch);
    
    $format_cby_id = $fetch->format_cby; 
    $deptid1 = getdeptid($con, $createdby_id);
    $result1 = mysqli_query($con,"SELECT dept_name FROM hr_department where id='$deptid1' ");
    $row1 = mysqli_fetch_object($result1);

    $createdby_id = $fetch->created_by; 
    $deptid2 = getdeptid($con, $createdby_id);
    $result2 = mysqli_query($con,"SELECT dept_name FROM hr_department where id='$deptid2'");
    $row2 = mysqli_fetch_object($result2);

    //for data fetching...
      $format_name = $fetch->mstr_type_value;
      $dept_names = $fetch->dept_names;
      $description = $fetch->description;  
      $format_cby_name =$fetch->format_cby_name;
      $format_cby_dept =$row1->dept_name;
      $format_cby_desg =$fetch->designation;
      $no_of_version = $fetch->total_count; 
      $version_name = $fetch->version_name; 
      $createdby =$fetch->created_by_name;
      $createdby_dept =$row2->dept_name;
      $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));

      $format_name_id = $fetch->format_name;

  }
?>
  <title>VIEW FORMAT CONTROL DETAILS</title>
  <style>
      #hist {
          display: none;
      }
      .size_td{
        width: 10% !important;
      }
    .size_table{
        width: 50% !important;
      }
  </style>
    <div id="page-wrapper">
      <section class="top-sec">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">VIEW FORMAT CONTROL
                 <span class="float-right list_icon mt-1">
                     <a href="" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
              <h5 class="fw-bolder border-bottom">Basic:</h5>
              <form name="form" method="post" class="forms-sample">
                <div class="form-row">
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="creator">Format Name:</label>
                         <?php echo $format_name; ?>                      
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="creator">Format To Be Used By Dept:</label>
                         <?php echo $dept_names; ?>                      
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="creator">Description:</label>
                         <?php echo $description; ?>                      
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="creator">Format Created By:</label>
                         <?php echo $format_cby_name; ?>                    
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="creator">Format Creator Dept:</label>
                         <?php echo $format_cby_dept; ?>                    
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="creator">Format Creator Designation:</label>
                         <?php echo $format_cby_desg; ?>                    
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="creator">No of Version:</label>
                         <?php echo $no_of_version; ?>                      
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="creator">Version:</label>
                         <?php echo $version_name; ?>                      
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="creator">Created By:</label>
                         <?php echo $createdby; ?>                      
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="creator">Creator Dept:</label>
                         <?php echo $createdby_dept; ?>                      
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="creator">Created On:</label>
                         <?php echo $created_on; ?>                      
                     </div>
                  </div>
                  
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="arrear">Attachment:</label>
                         <?php 
                          if (isset($_GET['id'])) { 
                             $attachments = explode(',', $fetch->attachment);
                             foreach ($attachments as $attachment) {
                               $attachment = trim($attachment);
                               if(!empty($attachment)) {
                                  // echo '<div style="margin-bottom: 10px;">';
                                  echo '<a href="uploads/' . $attachment . '" target="_blank">' . $attachment . '</a> , ';
                                  // echo '</div>';
                               }
                             }
                          } 
                        ?>                          
                     </div>
                  </div>
                </div>   
              </form>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="form-group" id="sd">
                  <button type="button" class="btn btn-primary btn-xs">Previous Formats</button>
              </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="table-responsive" id="hist">
                <table class="table table-striped table-bordered table-hover">
                  <thead>
                    <tr class="bg-dark">
                      <th>SL No</th>
                      <th>Format Name:</th>
                      <th>Format To Be Used By Dept:</th>
                      <th>Version Name:</th>
                      <th>Description:</th>
                      <th>Attachment:</th>
                      <th>Format Created By:</th>
                      <th>Format Creator Dept:</th>
                      <th>Format Creator Designation:</th>
                      <th>Created By:</th>
                      <th>Creator Dept:</th>
                      <th>Status:</th>
                      <th>Created On:</th>
                      <th>Details:</th>
                    </tr>
                  </thead>
                  <tbody>
                      <?php
                        $query_his = mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, (SELECT GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') FROM hr_department d WHERE FIND_IN_SET(d.id, x.format_used_dept)) AS dept_names, total.total_count FROM raise_format_control x LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id WHERE x.id != '' AND x.format_name ='$format_name_id' ORDER BY x.version_name DESC");
                        $i = 1;
                        while ($fetch_his = mysqli_fetch_object($query_his)) {

                          $format_cby_id_his = $fetch_his->format_cby; 
                          $deptid1_his = getdeptid($con, $createdby_id);
                          $result1_his = mysqli_query($con,"SELECT dept_name FROM hr_department where id='$deptid1_his' ");
                          $row1_his = mysqli_fetch_object($result1_his);

                          $createdby_id_his = $fetch_his->created_by; 
                          $deptid2_his = getdeptid($con, $createdby_id_his);
                          $result2_his = mysqli_query($con,"SELECT dept_name FROM hr_department where id='$deptid2_his'");
                          $row2_his = mysqli_fetch_object($result2_his);

                          //for data fetching...
                            $format_name_his = $fetch_his->mstr_type_value;
                            $dept_names_his = $fetch_his->dept_names;
                            $description_his = $fetch_his->description;  
                            $format_cby_name_his =$fetch_his->format_cby_name;
                            $format_cby_dept_his =$row1_his->dept_name;
                            $format_cby_desg_his =$fetch_his->designation;
                            $no_of_version_his = $fetch_his->total_count; 
                            $version_name_his = $fetch_his->version_name; 
                            $createdby_his =$fetch_his->created_by_name;
                            $createdby_dept_his =$row2_his->dept_name;
                            $created_on_his = date('d-m-Y H:i:s', strtotime($fetch_his->created_on));
                            $format_name_id_his = $fetch_his->format_name;

                            $stat = $fetch_his->app_status;
                            $query_action = mysqli_query($con ,"SELECT stage_remark FROM raise_format_control_history WHERE rfc_id='$fetch_his->id' ORDER BY id DESC");
                            $fatch=mysqli_fetch_object($query_action);
                            //for status color...
                            $st_style = '';
                            switch ($stat) {
                                case '0':
                                    $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                                    break;
                                case '6':
                                    $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                                    break;
                                case '3':
                                    $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                                    break;
                                case '1':
                                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                                    break;
                                default:
                                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                            }
                            $status = $fatch->stage_remark;
                      ?>
                      <tr>
                          <td><?php echo $i++; ?></td>
                          <td><?php echo $format_name_his; ?></td>
                          <td><?php echo $dept_names_his; ?></td>
                          <td><?php echo $version_name_his; ?></td>
                          <td><?php echo $description_his; ?></td>
                          <td><?php 
                              if (isset($_GET['id'])) { 
                                 $attachments1 = explode(',', $fetch_his->attachment);
                                 foreach ($attachments1 as $attachment1) {
                                   $attachment1 = trim($attachment1);
                                   if(!empty($attachment1)) {
                                      // echo '<div style="margin-bottom: 10px;">';
                                      echo '<a href="uploads/' . $attachment1 . '" target="_blank">' . $attachment1 . '</a> , ';
                                      // echo '</div>';
                                   }
                                 }
                              } 
                            ?>
                          </td>
                          <td><?php echo $format_cby_name_his; ?></td>
                          <td><?php echo $format_cby_dept_his; ?></td>
                          <td><?php echo $format_cby_desg_his; ?></td>
                          <td><?php echo $createdby_his; ?></td>
                          <td><?php echo $createdby_dept_his; ?></td>
                          <td><span class="badgepending" style="<?php echo $st_style;?>"><?php echo $status;?></span></td>
                          <td><?php echo $created_on_his; ?></td>
                          <td>
                              <button type="button" class="btn btn-success btn-xs mb-1"
                                onclick="toggleHistoryPanel('<?php echo $fetch_his->id; ?>', '<?php echo $fetch_his->unique_id; ?>')">
                                <i class="fa-solid fa-eye"></i> Details
                              </button>

                          </td>
                      </tr>
                      <tr id="history_row_<?php echo $fetch_his->id; ?>" style="display: none;">
                        <td colspan="14">
                          <div class="panel-body p-0" id="history_content_<?php echo $fetch_his->id; ?>"></div>
                        </td>
                      </tr>

                      <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- <div class="row"> -->
            <?php
               $sessionid = $_SESSION['ERP_SESS_ID'];
               $created_by = $fetch->created_by;
               $url = 'mng_format_control/all_format_control_list.php?lo_type=pending';
               $menuid = getMenuById($con,$url);
               $stage = $fetch->stage;
               $status = $fetch->app_status;
               $project_id = $fetch->prj_id;
               $subproj_id = $fetch->sp_id;
               // print_r($subproj_id);exit();
               $deptid = getdeptid($con,$created_by);
               $request_amount ='';
               $gettable = "raise_format_control_history";
               $colfield1 = "rfc_id";
               $refdata1 = $fetch->id;
               $colfield2 = "approve_by";
               $colfield3 = "app_status";
               $stageColumnHistory = "stage_no";

               $action_button_show = checkbutton($con, $menuid, $stage, $status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by,$stageColumnHistory);
               $empdtls = explode(',',$action_button_show);
              //   print_r($action_button_show);
              //   echo "**1**". $stage."**2**". $status."**3**". $project_id."**4**". $subproj_id."**5**". $deptid."**6**". $created_by."**7**". $gettable."**8**";

               if( $status != '3' && in_array($sessionid, $empdtls)){
            ?> 
           
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                 <div class="panel panel-default">
                    <div class="panel-heading clearfix p-1 bg-dark">
                       <div class="pull-left">
                          <div class="nav nav-pills">
                             <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approval</a>
                             <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a>
                             <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>

                             <?php if( $status != '4' && $status != '3' && in_array($sessionid, $empdtls)){ ?>
                              <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold "id="<?= $id; ?>">Hold</a>
                             <?php } ?>
                          </div>
                       </div>
                       <div class="panel-title pull-right p-0">
                          <div class="list_icon text-right">
                            <!--  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                             <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                          </div>
                       </div>
                    </div>
                   <!-- /.panel-heading -->
                    <div class="panel-body p-1">
                       <div class="tab-content p-0">
                          <div class="tab-pane fade active in" id="approvel-pills">
                             <div class="row" id="approveform">
                              <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                   <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                         <input type="hidden" name="rfc_id" id="rfc_id" value="<?php echo $id; ?>">
                                         <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                         <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                         <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                         <input type="hidden" name="itemmsg" id="itemmsg" value="<?php echo $itemmsg; ?>">
                                         <label for="cancel_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                         <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                      </div>
                                   </div>
                                   <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                      <input type="button" name="approvesubmit" id="approvesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder" >
                                   </div>
                                   <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="errormessage" style="display:none;" align="center">
                                      <div class="" style="padding-top: 20px;text-align: left;">
                                         <strong style="color:red;font-size: 14px;" id="emessage"></strong>
                                      </div>
                                   </div>
                              </form>
                             </div>
                          </div>
                          <div class="tab-pane fade" id="recheck-pills">
                             <div class="row">
                              <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                   <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                         <label for="cancel_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                         <textarea class="form-control" name="msg" id="recheckmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                      </div>
                                   </div>
                                   <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                      <input type="button" name="rechecksubmit" id="rechecksubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                                   </div>
                                   <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="recheckerrormessage" style="display:none;" align="center">
                                      <div class="" style="padding-top: 20px;text-align: left;"> 
                                         <strong style="color:red;font-size: 14px;" id="recheckemessage"></strong>
                                      </div>
                                   </div>
                                </form>
                             </div>
                          </div>
                          <div class="tab-pane fade" id="reject-pills">
                             <div class="row">
                              <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                   <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                         <label for="cancel_rf"><h5 class="fw-bolder m-0">Cancel Reason</h5></label>
                                         <textarea class="form-control" name="message" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                      </div>
                                   </div>
                                   <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                      <input type="button" name="cancelsubmit" id="cancelsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                                   </div>
                                   <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="cancelerrormessage" style="display:none;" align="center">
                                         <div class="" style="padding-top: 20px;text-align: left;"> 
                                            <strong style="color:red;font-size: 14px;" id="cancelemessage"></strong>
                                         </div>
                                   </div>
                                </form>
                             </div>
                          </div>
                          <div class="tab-pane fade" id="hold-pills">
                             <div class="row">
                              <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                   <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label for="cancel_rf"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                        <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                      </div>
                                   </div>
                                   <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                      <input type="button" name="holdsubmit" id="holdsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                                   </div>
                                   <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="holderrormessage" style="display:none;" align="center">
                                      <div class="" style="padding-top: 20px;text-align: left;"> 
                                         <strong style="color:red;font-size: 14px;" id="holdemessage"></strong>
                                    </div>
                                   </div>
                                </form>
                             </div>
                          </div>
                       </div>
                    </div>
                   <!-- /.panel-body -->
                 </div>
              </div>

           <?php }?>       
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                  <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0">Approver Action Message:</h5>
                  </div>
                  <div class="panel-body">
                     <div class="panel-group" id="accordion">
                        <div class="panel panel-default">
                           <div class="panel-heading">
                              <h4 class="panel-title">
                                 <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
                              </h4>
                           </div>
                           <div id="collapseOne" class="panel-collapse collapse in">
                              <div class="panel-body p-0">
                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                       <thead>
                                          <tr class="bg-success">
                                             <th style="width: 73px;">Sl.NO</th>
                                             <th>Status</th>
                                             <th>Action By</th>
                                             <th>Date</th>
                                             <th>Message</th>
                                             <th>IP Address</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                        <?php
                                          $rfc_id=$_GET['id'];
                                          $resqry="SELECT * from  raise_format_control_history where rfc_id='$rfc_id' order by id DESC";
                                          $resultapp = mysqli_query($con,$resqry);
                                          if(mysqli_num_rows($resultapp) == 0){
                                            echo '<tr><td colspan="7" class="text-center">No record found</td></tr>';
                                          }else{
                                            $i=1;
                                            while($ftchappv = mysqli_fetch_object($resultapp)){
                                        ?>
                                            <tr>
                                              <td><?php echo $i;?></td>
                                              <td class="text-warning2 fw-bolder">
                                               <?php echo $ftchappv->stage_remark; ?>
                                              </td>
                                              <td>
                                               <?php 
                                                $splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ftchappv->approve_by' and `status`='1' ");
                                                $fthst = mysqli_fetch_object($splyqr);
                                                echo $fthst->fullname; 
                                               ?>
                                              </td>
                                              <td><?php echo date('d-m-Y H:i:s', strtotime($ftchappv->approve_date)); ?> </td>
                                              <td><?php echo $ftchappv->dtlmsg;?></td>
                                              <td><?php echo $ftchappv->ip_add;?></td>
                                            </tr>
                                          <?php
                                                $i++;
                                              }
                                            }
                                          ?>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
        </div>
      </section>
   </div>
    <!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>
<?php
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $url = 'mng_format_control/all_format_control_list.php?lo_type=pending';
  $menuid = getMenuById($con,$url);// provide menu id   
  $id=$_GET['id'];
  $sql = mysqli_query($con, "SELECT * FROM `raise_format_control` WHERE `id`=".$id );
  $fetch = mysqli_fetch_object($sql);
  $status = $fetch->app_status;
?>

<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });

</script>

<script>
    $(document).ready(function() {
      $('#approvesubmit').click(function() {
         var msg     = $('#message').val();
         var rfc_id = $('#rfc_id').val();
         var menu_id = $('#menu_id').val();
         var status  = $('#status').val();
         var stageno = $('#stage').val();
         var action  = 'approve';
         // alert(unique);
         if (msg == '') {
            $('#emessage').html(" Enter Message !");
            $('#errormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "approval_function.php",
               data: {msg:msg,rfc_id:rfc_id,menu_id:menu_id,action:action,status:status,stageno:stageno},
               type: 'POST',
               success: function(data) {
                   swal({
                   title: 'Format Control Approved',
                   text: 'Successfully Approved !',
                   type: 'success',
                   confirmButtonColor: '#449d44'
                  }, function() {
                    document.location.href=document.referrer; return false;
                });
               }
            });
         }
      });
      $('#rechecksubmit').click(function() {
         var msg = $('#recheckmessage').val();
         var rfc_id = $('#rfc_id').val();
         var menu_id = $('#menu_id').val();
         var status  = $('#status').val();
         var stageno = $('#stage').val();
         var actionrecheck = 'recheck';
         //alert(msg);
         if (msg == '') {
            
            $('#recheckemessage').html(" Enter Message !");
            $('#recheckerrormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "approval_function.php",
               data: {msg:msg,rfc_id:rfc_id,menu_id:menu_id,actionrecheck:actionrecheck,status:status,stageno:stageno},     
               type: 'POST',
               success: function(data) {
                // console.log(data);
                  swal({
                   title: 'Format Control Recheck',
                   text: 'Successfully Rechecked !',
                   type: 'success',
                   confirmButtonColor: '#31b0d5'
                  }, function() {
                    document.location.href=document.referrer; return false;
                });
               }
            });
         }
      });
      $('#cancelsubmit').click(function() {
         var msg = $('#cancelmessage').val();
         var rfc_id = $('#rfc_id').val();
         var menu_id = $('#menu_id').val();
         var status = $('#status').val();
         var stageno = $('#stage').val();
         var actioncancel = 'cancel';
         //alert(stageno);
         if (msg == '') {
            $('#cancelemessage').html(" Enter Message !");
            $('#cancelerrormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "approval_function.php",
               data: {msg:msg,rfc_id:rfc_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno},
               type: 'POST',
               success: function(data) {
                swal({
                   title: 'Format Control Rejected',
                   text: 'Successfully Rejected !',
                   type: 'success',
                   confirmButtonColor: '#c9302c'
                  }, function() {
                    document.location.href=document.referrer; return false;
                });
                  // console.log(data);
               }
            });
         } 
      });
      $('#holdsubmit').click(function() {
          var msg = $('#holdmessage').val();
          var rfc_id = $('#rfc_id').val();
          var menu_id = $('#menu_id').val();
          var status = $('#status').val();
          var stageno = $('#stage').val();
          var actionhold = 'hold';
           // alert(menu_id);
            if (msg == '') {
               $('#holdemessage').html(" Enter Message !");
               $('#holderrormessage').show().delay(6000).fadeOut();
               return false;
            } else {
               $.ajax({
                  url: "approval_function.php",
                  data: {msg:msg,rfc_id:rfc_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno},
                  type: 'POST',
                  success: function(data) {
                    swal({
                       title: 'Format Control Hold',
                       text: 'Successfully Hold !',
                       type: 'success',
                       confirmButtonColor: '#ec971f'
                      }, function() {
                        document.location.href=document.referrer; return false;
                    });
                  }
               });
            }
         });
    });
</script>

<script>
  function toggleHistoryPanel(id, unique_id) {
      var row = $("#history_row_" + id);
      var content = $("#history_content_" + id);

      if (row.is(":visible")) {
          row.slideUp();
      } else {
          if (content.data("loaded") === "1") {
              row.slideDown(); // Already loaded, just show
          } else {
              $.ajax({
                  url: 'history_search.php',
                  type: 'POST',
                  data: { id: id, unique_id: unique_id },
                  success: function (response) {
                      content.html(response);
                      content.data("loaded", "1"); // Mark as loaded
                      row.slideDown();
                  }
              });
          }
      }
  }
</script>

<script>
  $(document).ready(function(){
    $("#sd button").click(function() {
        $("#hist").slideToggle();
    });
  });
</script>





