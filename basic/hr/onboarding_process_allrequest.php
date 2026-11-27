<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../new_header.php');?>
<title>Onboarding Process : Suryam Group</title>

<?php
   $created_on = date('Y-m-d H:i:s');
   /*if(isset($_GET['rsid'])) 
   {
     $rsid = $_GET['rsid'];
      $updtapprv="UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Pending' WHERE `id`=".$rsid;
      $updsqlapprv = mysqli_query($con , $updtapprv);
    
     if($updsqlapprv) {
      $updtapprv="UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Pending', `creation_date`='$created_on' WHERE `row_id`=".$rsid;
      $updsqlapprv = mysqli_query($con , $updtapprv);   
      $msg="Data Updated Successfully.";
     }
   }*/
   
   ?>

      <script>
         $(document).ready(function() { startclock ();})
      </script>
      <script>
         if (window.history.replaceState){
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
                 } else {
                     $("#cltrckfname").hide();
                 }
             });
         });
      </script>
      <script type="text/javascript">
         $(function () {
             $("#cltrackselect").change(function (){
                 if ($(this).val() !== ""){
                     document.getElementById("submitdt").style.position = "absolute";
                 } 
             });
         });
      </script>
      <style>
         .form-control[disabled], .form-control[readonly], fieldset[disabled] .form-control {
         background-color:#d2d2d2;
         }
      </style>


   <div id="page-wrapper">
      <section class="top-sec">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <h4 class="alert-success p-3">Onboarding Process All Requests</h4>
            </div>
            <?php if(isset($msg)) { echo $msg; } ?> 
         </div>

  
         <div class ="row">
            <div class="col-lg-12">
               <div class="panel panel-default">
                  <div class="panel-heading clearfix p-0 pt-1">

                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <form name='search' method='get'>
                              <select name='colname' class="form-control mb-2" id="cltrackselect">
                                 <option value="">--Select--</option>
                                 <option value="apply_pos">Job Title</option>
                                 <option value="per_name">Name</option>
                                 <option value="jd_no">JD No.</option>
                                 <option value="lname">Location</option>
                                 <option value="apprv_status">Approve Status</option>
                              </select>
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
                           <?php if(isset($_GET['colname']) || isset($_GET['fname']) || isset($_GET['frmdate']) || isset($_GET['todate']))   { ?>

                           <span> 
                              <button onClick='javascript:location.href="onboarding_process_allrequest.php"' class="btn btn-primary btn-xs mb-1">Refresh</button>  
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
                                 <th>Creation Date</th>
                                 <th>Name</th>
                                 <th>JD No.</th>
                                 <th>Organisation</th>
                                 <th>Job Title</th>
                                 <th>Experience</th>
                                 <th>Location</th>
                                 <th>Contact</th>
                                 <th>Email</th>
                                 <th>1st Stage Approval</th>
                                 <th>2nd Stage Approval</th>
                                 <th>Operation</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php // pagination
                                 $query = mysqli_query($con, "SELECT COUNT(*) AS num FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND (x.`apprv_status`='Approved' OR x.`apprv_status`='Hold' OR x.`apprv_status`='Rejected')");
                                 $pages = mysqli_fetch_array($query);
                                 $pages = $pages['num'];
                                 
                                 $limit = 30;
                                 
                                    if (isset($_GET['page'])){
                                       $page = $_GET['page'];
                                    }
                                    else {
                                       $page = 0;
                                    }
                                 
                                    if($page) 
                                     $start = ($page - 1) * $limit;
                                   else
                                     $start = 0;
                                 
                                   if($page == 0) $page = 1;                  // If no page var is given, default to 1.
                                 
                                   $prev = $page - 1;                          // Previous page is page - 1
                                 $first_number = $prev+1;                    // Mid Portion 
                                 $showing_limit = $first_number+2;           // Pagination
                                   $next = $showing_limit + 1;                // Next page is page + 1
                                 
                                   $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
                                   $last_number = $lastpage-2;
                                   $pagination = "";
                                 
                                   if($lastpage > 1)
                                   {   
                                      $pagination .= "<div class=\"pagination\">";
                                 
                                    // Previous button
                                 
                                      if ($page > 1){
                                       $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                                       $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
                                       }
                                     else{
                                       $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
                                       $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 
                                    }
                                 
                                    if ($page > $last_number){
                                       for($i = $last_number; $i <= $last_number+2; $i++){
                                         $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                      }
                                     }
                                    else{
                                     for($i = $first_number; $i <= $showing_limit; $i++){
                                         $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                      }
                                    }
                                 
                                                // Next button
                                                if ($page < $last_number){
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
                                       $result = mysqli_query($con,"SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, y.companyname, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND (x.`apprv_status`='Approved' OR x.`apprv_status`='Hold' OR x.`apprv_status`='Rejected' OR x.`apprv_status`='Pending') ". $whr ." ");   
                                 //echo "SELECT x.*, y.creation_date, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND (x.`apprv_status`='Approved' OR x.`apprv_status`='Hold' OR x.`apprv_status`='Rejected' OR x.`apprv_status`='Pending') ". $whr ." ";
                                 //echo "SELECT x.*, y.creation_date FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y WHERE x.`status`='1' AND y.row_id = x.id AND (x.`apprv_status`='Approved' OR x.`apprv_status`='Hold' OR x.`apprv_status`='Rejected') ". $whr ." ";
                                 }
                                 else{
                                 //echo "SELECT x.*, y.creation_date,y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z  WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND (x.`apprv_status`='Approved' OR x.`apprv_status`='Hold' OR x.`apprv_status`='Rejected' OR x.`apprv_status`='Pending') ORDER BY id DESC  limit $start,$limit";
                                 
                                 $result = mysqli_query($con,"SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, y.companyname, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z  WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND (x.`apprv_status`='Approved' OR x.`apprv_status`='Hold' OR x.`apprv_status`='Rejected' OR x.`apprv_status`='Pending') ORDER BY id DESC limit $start,$limit");
                                 }
                                             $total_results = mysqli_num_rows($result);                     
                                             if($total_results == 0) // Set For Record Not Found                  
                                             {  
                                                $Error_message = "NO RECORDS FOUND.";  }        
                                                $i = $start;                
                                             while($fetch = mysqli_fetch_object($result))
                                             {?>
                              <tr>
                                 <td><?php echo $i; ?></td>
                                 <td><?php echo $fetch->creation_date; ?></td>
                                 <td><?php echo $fetch->per_name; ?></td>
                                 <td><?php echo $fetch->jd_no; ?></td>
                                 <td>
                                    <?php
                                       $org_id = $fetch->companyname;
                                       $orgquery = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`='$org_id'");
                                       $fetchorg = mysqli_fetch_object($orgquery);
                                       $org_name = $fetchorg->organisation;
                                       if($org_id!=""){
                                          echo $org_name;
                                       }?>
                                 </td>
                                 <td><?php echo $fetch->apply_pos; ?></td>
                                 <td><?php echo $fetch->total_exp; ?></td>
                                 <td><?php echo $fetch->lname; ?></td>
                                 <td><?php echo $fetch->phone_no; ?></td>
                                 <td><?php echo $fetch->email_id; ?></td>
                                 <td><?php echo $fetch->aprvl; ?></td>
                                 <td><?php echo $fetch->apprv_status2; ?></td>
                                 <td>
                                    <div style="padding-bottom:2px;"><a href ="req_raised_view.php?id=<?php echo $fetch->id;?>&page_id2=pending" class="btn btn-info btn-xs">View</a></div>
                                    <?php //if($fetch->apprv_status == "Hold" || $fetch->apprv_status == "Rejected") { ?>
                                    <!--<div style=""><a class="btn btn-danger btn-xs" href="onboarding_process_allrequest.php?rsid=<?php //echo $fetch->id; ?>" style="text-decoration: none;" onClick="return confirm('Are you sure to Reselect?');"><b>Reselect</b></a></div>-->
                                    <?php //} ?>
                                 </td>
                              </tr>
                              <?php
                                 //$qry = mysqli_query($con, "SELECT * FROM hr_onboarding_cvshortlisting_walkin_merge WHERE id = '$fetch->id'");
                                 //$fetchdata = mysqli_fetch_object($qry);
                                 ?>           
                              <script>
                                 $(document).ready(function(){
                                    $("#showdetail<?php echo $fetch->id; ?>").hide();
                                   $("#req_raise<?php echo $fetch->id; ?>").click(function()
                                   {
                                     $("#showdetail<?php echo $fetch->id; ?>").show();
                                   });
                                 
                                   $("#cmessage<?php echo $fetch->id; ?>").click(function(){
                                     $("#showdetail<?php echo $fetch->id; ?>").hide();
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
                              <?php 
                                 $i++; 
                                 }?>
                              <?php //Error Message For Record Not Found.  
                                 if(isset($Error_message)){  
                                    echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";    
                                 }?>  
                           </tbody>
                        </table>
                        <?php //Displaying Pagination. 
                           if(!isset($_GET['fname']) && !isset($_GET['frmdate']))    
                           {   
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
         <!-- /row ends here -->  
      </section>      
   </div>
   <!-- /#page-wrapper -->
   <?php require_once('../new_footer.php'); ?>   
