<?php// session_start(); ?>
<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../new_header.php'); ?>
<title>Onboarding Process : Suryam Group</title>

<?php
   if(isset($_POST['sbmtenqry'])){
   
      //echo "xyz";
   
      $oid = $_POST['offerltr_raise_id'];
   
      $fst_qtr_inc = $_POST['fst_qtr_inc'];
   
      $created_on = date('Y-m-d H:i:s');
   
      $ftchid = $_POST['ftchid'];
   
      $org_id = $_POST['org'];
   
      $acceptance_status = "Pending";
   
      //$msgval = $_POST['msg'];
   
      //$year = (date('Y')-1)."-".date('y');
   
   
      if(date('m') > 03) {
         $d = date('Y-m-d', strtotime('+1 years'));
         $e = date('Y') .'-'.date('y', strtotime($d));
      }
      else {
         $d = date('Y-m-d', strtotime('-1 years'));
         $e = date('Y', strtotime($d)).'-'.date('y');
      }
   
      $last_id_qry = mysqli_query($con, "SELECT `offr_ref_id_auto`, `financial_year` FROM `hr_onboarding_raise_offerltr` ORDER BY `id` DESC limit 1;");
      $count = mysqli_num_rows($last_id_qry);
   
      if($count >= 1){
         $get_last_id = mysqli_fetch_object($last_id_qry);
   
         if($get_last_id->financial_year == $e){
            $offr_ref_id_auto = $get_last_id->offr_ref_id_auto+1;
         }
         else{
            $offr_ref_id_auto = 1;
         }
      }
      else{
         $offr_ref_id_auto = 1;
      }
   
      //$offr_ref_id_auto = 1;
   
      $query = "INSERT INTO hr_onboarding_raise_offerltr (row_id, fst_qrtr_inc, organisation_id, status, created_on, offr_ref_id_auto, financial_year, acceptance_status) VALUES ('$ftchid', '$fst_qtr_inc', '$org_id', '1', '$created_on', '$offr_ref_id_auto', '$e', '$acceptance_status')";
   
      //echo "INSERT INTO hr_onboarding_raise_offerltr (row_id, fst_qrtr_inc, organisation_id, status, created_on, offr_ref_id_auto, financial_year) VALUES ('$ftchid', '$fst_qtr_inc', '$org_id', '1', '$created_on', '$offr_ref_id_auto', '$e')";
   
      $sql = mysqli_query($con, $query);
   
      if($sql)
      {
         //if($msgval == 'Sent'){
         //$msg="Mail Sent Successfully.";   
   
         //}
   
         //else {
         $msg = "Data Updated Successfully."; 
   
         //}
         $qryupd3 = "UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `first_qrtr_incr` = '$fst_qtr_inc' WHERE `id` = $ftchid";
         $updqry3 = mysqli_query($con, $qryupd3);  
      }
   }
   ?>


      <script>
         $(document).ready(function() {   startclock ();})
      </script>
      <script>
         if ( window.history.replaceState ) {
            window.history.replaceState( null, null, window.location.href );
         }
      </script>
      <script>      
         $(function () {$('#datepicker1').datetimepicker({format:'YYYY-MM-DD',});});
      </script>
      <script>  
         $(function () {        
            $('#datepicker2').datetimepicker({
               format:'YYYY-MM-DD',        
            });      
         });
      </script>
      <script type="text/javascript">
         $(function () {
            $("#cltrackselect").change(function () {
               if ($(this).val() !== "") {
                  $("#cltrckfname").show();
               }
               else {
                  $("#cltrckfname").hide();
               }
            });
         });
      </script>
      <script type="text/javascript">
         $(function () {
            $("#cltrackselect").change(function () {
               if ($(this).val() !== "") {
                  document.getElementById("submitdt").style.position = "absolute";
               } 
            });
         });
      </script>
      <style>
         .form-control[disabled], .form-control[readonly], fieldset[disabled] .form-control {
         background-color:#d2d2d2;
         }
         .popover {
         max-width: 100%;
         }
      </style>
   
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3">Onboarding Final Selection</h4>
                  </div>
                  <?php if(isset($msg)) { echo $msg; } ?>
                  <p id="show_msg"></p>
               </div>

               <div class ="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading clearfix p-0 pt-1">
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                 <form name='search' method='get'>
                                 <div class="form-group">
                                     <select name='colname' class="form-control" id="cltrackselect">
                                       <option value="">--Select--</option>
                                       <option value="apply_pos">Job Title</option>
                                       <option value="per_name">Name</option>
                                       <option value="jd_no">JD No.</option>
                                       <option value="lname">Location</option>
                                       <option value="apprv_status">Approve Status</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cltrckfname" style="display:none;">
                                 <div class="form-group">                        
                                    <input type='text' name='fname' id="fname" class="form-control" placeholder='Search' autocomplete='off'>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                       <div class="input-group" id='datepicker1'>
                                          <input type="text" name="frmdate" id="frmdate" placeholder="From Date" class="form-control" autocomplete="off">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                 </div>                        
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                   <div class="form-group">
                                       <div class="input-group" id='datepicker2'>
                                          <input type="text" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off"  placeholder="To Date" >  
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>               
                              </div>
                              <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                   <input name="submitdt" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs"/>
                                 </div>   
                              </div>
                              <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                                </form>                  
                                     <?php if(isset($_GET['colname']) || isset($_GET['fname']) || isset($_GET['frmdate']) || isset($_GET['todate']))  { ?>
                                 <span>                     
                                   <button onClick='javascript:location.href="onboarding_process_final_selection.php"' class="btn btn-primary btn-xs">Refresh</button>   
                                 </span>
                                 <?php } ?>  

                              </div>
                            
                        </div>
                        <!-- panel heading ends-->
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-striped">
                                 <thead class="bg-dark">
                                    <tr>
                                       <th>#</th>
                                       <th>Aprv Date</th>
                                       <th>Name</th>
                                       <th>JD No.</th>
                                       <th>Job Title</th>
                                       <th>Experience</th>
                                       <th>Location</th>
                                       <th>Contact</th>
                                       <th>Email</th>
                                       <th>1st Stage Approval</th>
                                       <th>2nd Stage Approval</th>
                                       <th>Offer Letter</th>
                                       <th>Mail Link</th>
                                       <th></th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php // pagination
                                       $query = mysqli_query($con, "SELECT COUNT(*) AS num FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`apprv_status`='Approved'");
                                       $pages = mysqli_fetch_array($query);
                                       $pages = $pages['num'];
                                       
                                       $limit = 10;
                                       
                                       if (isset($_GET['page']))
                                       {
                                          $page = $_GET['page'];
                                       }
                                       else {
                                          $page = 0;
                                       }
                                       
                                       if($page) 
                                          $start = ($page - 1) * $limit;
                                       else
                                          $start = 0;
                                       
                                       
                                          if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
                                       
                                          $prev = $page - 1;                          // Previous page is page - 1
                                       
                                       $first_number = $prev+1;                    // Mid Portion 
                                       
                                       $showing_limit = $first_number+2;           // Pagination
                                       
                                          $next = $showing_limit + 1;                  // Next page is page + 1
                                       
                                          $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
                                       
                                          $last_number = $lastpage-2;
                                       
                                          $pagination = "";
                                       
                                       
                                          if($lastpage > 1)
                                          {   
                                             $pagination .= "<div class=\"pagination\">";
                                       
                                          // Previous button
                                       
                                             if ($page > 1) {
                                             $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                                             $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
                                          }
                                       
                                          else
                                          {
                                             $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
                                             $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 
                                          }
                                          if ($page > $last_number){
                                             for($i = $last_number; $i <= $last_number+2; $i++)
                                             {
                                                $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                             }
                                          }
                                          else{
                                             for($i = $first_number; $i <= $showing_limit; $i++){
                                                $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                             }
                                          }
                                       
                                              // Next button
                                          if ($page < $last_number)
                                          {
                                             $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
                                             $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
                                          }
                                          else{
                                             $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                                             $pagination.= "<span class=\"disabled\">Last »|</span>";
                                          }
                                       
                                          $pagination.= "</div>\n";       
                                       } 
                                       
                                       if(isset($_GET['submitdt'])) // For Search 
                                       {   
                                          if(isset($_GET['colname'])) { $select = mysqli_real_escape_string($con,$_GET['colname']); } // Prevent SQL-Injection             
                                             if(isset($_GET['fname'])) { $field_name  = mysqli_real_escape_string($con,$_GET['fname']); } // Prevent SQL-Injection               
                                             if(isset($_GET['frmdate'])) { $frmdate   = $_GET['frmdate']; }                
                                             if(isset($_GET['todate'])) { $todate   = $_GET['todate']; }    
                                       
                                             $whr="";             
                                       
                                             if(isset($select) && $select!== "" && isset($field_name) && $field_name!== "" && $select == 'apprv_status'){$whr .= "AND x.`$select` LIKE '%$field_name%' ";}
                                             else if(isset($select) && $select!== "" && isset($field_name) && $field_name!== ""){$whr .= "AND `$select` LIKE '%$field_name%' ";}
                                       
                                             if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
                                                $whr .= "AND y.`creation_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                                             }
                                       
                                             $qry = "SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`apprv_status`='Approved' ". $whr ." ";
                                             $result = mysqli_query($con, $qry); 
                                       
                                          //echo "SELECT x.*, y.creation_date FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y WHERE x.`status`='1' AND y.row_id = x.id AND x.`apprv_status`='Approved' ". $whr ." ";
                                          }
                                       
                                       else // For Normal              
                                       {  
                                          $qry = "SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`apprv_status`='Approved' ORDER BY id DESC limit $start,$limit";
                                          $result = mysqli_query($con, $qry);
                                       } 
                                       
                                       //echo $qry;
                                       $total_results = mysqli_num_rows($result);                     
                                       
                                             if($total_results == 0) // Set For Record Not Found                  
                                             {  
                                                $Error_message="NO RECORDS FOUND."; }        
                                       
                                                 $i = $start;               
                                       
                                                 while($fetch = mysqli_fetch_object($result))
                                                 { ?>
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><?php echo $fetch->creation_date; ?></td>
                                       <td><?php echo $fetch->per_name; ?></td>
                                       <td><?php echo $fetch->jd_no; ?></td>
                                       <td><?php echo $fetch->apply_pos; ?></td>
                                       <td><?php echo $fetch->total_exp; ?></td>
                                       <td><?php echo $fetch->lname; ?></td>
                                       <td><?php echo $fetch->phone_no; ?></td>
                                       <td><?php echo $fetch->email_id; ?></td>
                                       <td><?php echo $fetch->aprvl; ?></td>
                                       <td><?php echo $fetch->apprv_status2; ?></td>
                                       <td>
                                          <!--<div style="padding-bottom:2px">-->
                                          <div style="padding-bottom:2px;"><a href ="req_raised_view.php?id=<?php echo $fetch->id;?>" class= "btn btn-info btn-xs">View</a></div>
                                          <!--<button id="req_raise<?php //echo $fetch->id; ?>" class="btn btn-primary btn-xs"><strong>View</strong></button>-->
                                          <?php if($fetch->first_qrtr_incr == "Pending") {?>
                                          <button id="offerltr_raise<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Raise</strong></button>
                                          <?php } 
                                             else {?>
                                          <button id="offerltr_raise33<?php echo $fetch->id; ?>" class="btn btn-success btn-xs"><strong>Raised</strong></button>
                                          <?php } ?>
                                          <?php if(($fetch->first_qrtr_incr == "Yes" || $fetch->first_qrtr_incr == "No") && $fetch->send_mail == "Pending")
                                             {?>
                                          <a href="onboarding_offerltr_download_n_sendmail.php?did=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" id="sendmaildwl<?php echo $fetch->id; ?>"><b>Send Mail/Download</b></a>
                                          <!--</div>-->
                                          <?php 
                                             }
                                             else if($fetch->send_mail == 'Sent'){?>
                                          <a href="#?mailid=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Mail Sent</b></a>
                                          <?php } ?>
                                          <!--<a href="onboarding_offerltr_acceptance_format.php?did=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" id="sendmaildwl<?php// echo $fetch->id; ?>"><b>accept</b></a>-->
                                       </td>
                                       <td>
                                          <a href="javascript:void(0)" class="btn btn-info btn-xs" data-toggle="popover" data-placement="top" data-content="" id="datacontent<?php echo $fetch->id;?>" onClick="getId('<?php echo $fetch->id;?>')"> Show Link </a>
                                       <td>
                                    </tr>
                                    <script>
                                       $(document).ready(function(){
                                          $("#showdetail<?php echo $fetch->id; ?>").hide();
                                          $("#offerltr_raise<?php echo $fetch->id; ?>").click(function(){
                                             $("#showdetail<?php echo $fetch->id; ?>").show();
                                          });
                                       
                                          $("#cmessage<?php echo $fetch->id; ?>").click(function(){
                                             $("#showdetail<?php echo $fetch->id; ?>").hide();
                                          });
                                       });
                                    </script>
                                    <script>
                                       function PrintPreview() {
                                       
                                          var toPrint = document.getElementById('printarea');
                                          var popupWin = window.open('', '_blank', 'width=350,height=150,location=no,left=200px');
                                          popupWin.document.open();
                                          popupWin.document.write('<html><title>::Print Preview::</title><link rel="stylesheet" type="text/css" href="Print.css" media="screen"/></head><body">')
                                          popupWin.document.write(toPrint.innerHTML);
                                          popupWin.document.write('</html>');
                                          popupWin.document.close();
                                       }
                                    </script>
                                    <script>
                                       $(document).ready(function(){
                                          $("#showdetail33<?php echo $fetch->id; ?>").hide();
                                          $("#offerltr_raise33<?php echo $fetch->id; ?>").click(function(){
                                             $("#showdetail33<?php echo $fetch->id; ?>").show();
                                          });
                                       
                                          $("#cmessage33<?php echo $fetch->id; ?>").click(function(){
                                             $("#showdetail33<?php echo $fetch->id; ?>").hide();
                                          });
                                       });
                                    </script>
                                    <script>
                                       $(document).ready(function() {
                                          $('#sendmaildwl<?php echo $fetch->id;?>').click(function() {
                                       //alert("xyz");
                                             document.getElementById("show_msg").innerHTML = "Mail Sent Successfully";
                                          });
                                       });
                                    </script>
                                    <script>
                                       $(document).ready(function(){
                                          $("#showdetail2<?php echo $fetch->id; ?>").hide();
                                          $("#req_raise<?php echo $fetch->id; ?>").click(function(){
                                             $("#showdetail2<?php echo $fetch->id; ?>").show();
                                          });
                                       
                                          $("#cmessage2<?php echo $fetch->id; ?>").click(function(){
                                             $("#showdetail2<?php echo $fetch->id; ?>").hide();
                                          });
                                       });
                                    </script>
                                    <script>
                                       $(function () {
                                          $('#datepicker3<?php echo $fetch->id; ?>').datetimepicker({
                                             format:'YYYY-MM-DD',
                                             widgetPositioning: { horizontal: 'left', vertical: 'bottom'}
                                          });
                                       });
                                    </script>
                                    <tr>
                                       <td colspan='14'>
                                          <table class="table table-striped" id="showdetail2<?php echo $fetch->id; ?>" border='5' bordercolor="darkred">
                                             <tr>
                                                <th>#</th>
                                                <th>Creation Date</th>
                                                <th>Name</th>
                                                <th>Post</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>Expected Salary</th>
                                                <th>Final Salary</th>
                                                <th>BASIC</th>
                                                <th>HRA</th>
                                                <th>CA</th>
                                                <th>MA</th>
                                                <th>Gross</th>
                                                <th>Joining Date</th>
                                                <th>Appointed For</th>
                                                <th>Consolidated or Not</th>
                                                <th>Status</th>
                                                <th><button id="cmessage2<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>
                                                </th>
                                             </tr>
                                             <?php                         
                                                $qry_fetch = mysqli_query($con, "SELECT x.* FROM `hr_onboarding_raise_request`x WHERE x.`status` = '1' AND x.`row_id` =". $fetch->id." ORDER BY `id` DESC");
                                                $q = 1;
                                                while($fch_req_qry = mysqli_fetch_object($qry_fetch))
                                                {
                                                   $companyname=$fch_req_qry->companyname;
                                                   $fst_qrtr_inc=$fch_req_qry->fst_qrtr_inc;?>   
                                             <tr>
                                                <td><?php echo $q; ?></td>
                                                <td><?php echo $fch_req_qry->creation_date; ?></td>
                                                <td><?php echo $fch_req_qry->reqname; ?></td>
                                                <td><?php echo $fch_req_qry->reqpost; ?></td>
                                                <td>
                                                   <?php
                                                      $deptqry1 = mysqli_query($con , "SELECT x.dept_name, x.id FROM `hr_department` x, `hr_onboarding_raise_request` y WHERE x.id = y.department AND y.id = '$fch_req_qry->id'");
                                                      $deptq1 = mysqli_fetch_object($deptqry1);
                                                      echo $deptq1->dept_name;
                                                      ?>
                                                </td>
                                                <td>
                                                   <?php 
                                                      $locationqry = mysqli_query($con , "SELECT x.lname FROM `hr_location` x, `hr_onboarding_raise_request` y WHERE x.id = y.location AND y.id = '$fch_req_qry->id'");
                                                      $locationexe = mysqli_fetch_object($locationqry);
                                                      echo $locationexe->lname; 
                                                      ?> 
                                                </td>
                                                <td><?php echo $fch_req_qry->exp_salary; ?></td>
                                                <td><?php echo $fch_req_qry->final_salary; ?></td>
                                                <td><?php echo $fch_req_qry->basic; ?></td>
                                                <td><?php echo $fch_req_qry->hra; ?></td>
                                                <td><?php echo $fch_req_qry->ca; ?></td>
                                                <td><?php echo $fch_req_qry->ma; ?></td>
                                                <td><?php echo $fch_req_qry->gross; ?></td>
                                                <td><?php echo $fch_req_qry->joining_date; ?></td>
                                                <td><?php echo $fch_req_qry->appontd_fr; ?></td>
                                                <td><?php echo $fch_req_qry->consolidated_or_nt; ?></td>
                                                <td><?php echo $fch_req_qry->apprv_status; ?></td>
                                                <td>&nbsp;</td>
                                             </tr>
                                             <?php $q++; } ?> 
                                          </table>
                                       </td>
                                    </tr>
                                    <tr>
                                       <?php if($fetch->first_qrtr_incr == "Pending") {?>
                                       <td colspan='14'>
                                          <table class="table table-striped" id="showdetail<?php echo $fetch->id; ?>" border='5' bordercolor="darkred">
                                             <tr>
                                                <td colspan='5'>
                                                   <form name="offerltr_raise" method="post">
                                                      <input type="hidden" name="offerltr_raise_id" value="<?php echo $fetch->id; ?>"> 
                                                      <div class="col-lg-12">
                                                         <div class="col-lg-4">
                                                            <div class="form-group">
                                                               <label for="1st_qtr_inc">1st Quarter Increment?</label>  
                                                               <input type="text" name="fst_qtr_inc" id="fst_qtr_inc" class="form-control" readonly value="<?php echo $fst_qrtr_inc;?>" />
                                                            </div>
                                                         </div>
                                                         <div class="col-lg-4">
                                                            <label for="organisation">Choose Organisation</label> 
                                                            <select name="org" id="org" class="form-control" readonly>
                                                            <?php                                           
                                                               echo $eq = "SELECT * FROM `prj_organisation` WHERE `id`='$companyname' AND `status`='1'";
                                                               $efq=mysqli_query($con,$eq); 
                                                               while ($egq = mysqli_fetch_object($efq)){ 
                                                                  echo '<option value="'. $egq->id . '">' . $egq->organisation .'</option>';
                                                               }?>                                             
                                                            </select>
                                                         </div>
                                                         <div class="col-lg-4">
                                                            <input type="hidden" id="ftchid" name="ftchid" value="<?php echo $fetch->id?>">
                                                         </div>
                                                      </div>
                                                      <input type="submit" name="sbmtenqry" id="sbmtenqry" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
                                                   </form>
                                                </td>
                                             </tr>
                                             <tr>
                                                <th>#</th>
                                                <th>Creation Date</th>
                                                <th>1st Quarter Increment</th>
                                                <th>From Organisation</th>
                                                <th><button id="cmessage<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                                             </tr>
                                             <?php    
                                                $qry_fetch = mysqli_query($con, "SELECT x.*, y.organisation FROM hr_onboarding_raise_offerltr x, prj_organisation y WHERE x.status = '1' AND x.organisation_id = y.id AND x.row_id =". $fetch->id." ORDER BY `id` DESC");
                                                $p = 1;
                                                
                                                while($fch_req_qry = mysqli_fetch_object($qry_fetch))
                                                {?>   
                                             <tr>
                                                <td><?php echo $p; ?></td>
                                                <td><?php echo $fch_req_qry->created_on; ?></td>
                                                <td><?php echo $fch_req_qry->fst_qrtr_inc; ?></td>
                                                <td><?php echo $fch_req_qry->organisation; ?></td>
                                                <td>&nbsp;</td>
                                             </tr>
                                             <?php 
                                                $p++; 
                                                }?> 
                                          </table>
                                       </td>
                                       <!--</tr>-->
                                       <?php } else { ?>
                                       <!--<tr>--> 
                                       <td colspan='14'>
                                          <table class="table table-striped" id="showdetail33<?php echo $fetch->id; ?>" border='5' bordercolor="darkred">
                                             <tr>
                                                <th>#</th>
                                                <th>Creation Date</th>
                                                <th>1st Quarter Increment?</th>
                                                <th>From Organisation</th>
                                                <th><button id="cmessage33<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                                             </tr>
                                             <?php    
                                                $qry_fetch = mysqli_query($con, "SELECT x.*, y.organisation FROM hr_onboarding_raise_offerltr x, prj_organisation y WHERE x.status = '1' AND x.organisation_id = y.id AND x.row_id =". $fetch->id." ORDER BY `id` DESC");
                                                $p = 1;
                                                while($fch_req_qry = mysqli_fetch_object($qry_fetch))
                                                {?>    
                                             <tr>
                                                <td><?php echo $p; ?></td>
                                                <td><?php echo $fch_req_qry->created_on;?></td>
                                                <td><?php echo $fch_req_qry->fst_qrtr_inc;?></td>
                                                <td><?php echo $fch_req_qry->organisation;?></td>
                                                <td>&nbsp;</td>
                                             </tr>
                                             <?php $p++; 
                                                }?> 
                                          </table>
                                       </td>
                                       <?php } ?>
                                    </tr>
                                    <!--add the segment here-->
                                    <?php $i++; 
                                       } ?>
                                    <?php //Error Message For Record Not Found.  
                                       if(isset($Error_message))    
                                       {  
                                          echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";    
                                       }?>  
                                 </tbody>
                              </table>
                              <?php //Displaying Pagination. 
                                 if(!isset($_GET['fname']) && !isset($_GET['frmdate'])) {   
                                    echo $pagination;    
                                 }?>
                              </tbody>                                                       
                              </table>
                           </div>
                           <!-- /.table-responsive -->
                        </div>
                        <!-- panel body ends-->
                     </div>
                  </div>
               </div>
            </section>     
         </div>
         <!-- /#page-wrapper -->
     
   
      
   <script>
      function getId(mid) {
         var content = " http://dev-test-erp.co.in/basic/hr/onboarding_offerltr_acceptance_format.php?did="+mid;
      
         $('#datacontent'+mid).attr('data-content', content);
         $('[data-toggle="popover"]').popover();
      }
   </script>
<?php require_once('../new_footer.php'); ?>  


