<?php
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   require_once '../../new_header.php';
?>
<?php
    if(isset($_GET['view_id'])){
      $hldy_id = $_GET['view_id'];
      $unique_id = $_GET['unique'];
      //echo  $hldy_id;
    }

    $sql = mysqli_query($con,"SELECT x.year,x.office,y.lname FROM hr_holidays x,hr_location y WHERE x.id ='$hldy_id' AND x.office=y.id");
    $fetch = mysqli_fetch_object($sql);
    
    $get_ofc_location = mysqli_query($con, "SELECT lname,id FROM hr_location WHERE app_status ='1' AND id='$fetch->office'");
    $res_ofc_location = mysqli_fetch_object($get_ofc_location);
 ?>
<?php
  if(isset($_POST['tsksbmt'])){
       //=========Work Flow Notification============
       $created_on = date('Y-m-d H:i:s');
       $url = "master_hr/holidays/holiday_master_all.php";
       $menuid = getMenuById($con,$url);
       $sessionid = $_SESSION['ERP_SESS_ID'];
       $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
       $efqcr = mysqli_query($con, $eqcr);
       $egqcr = mysqli_fetch_object($efqcr);
       $created_by = $egqcr->fullname;
       $stage_no = 0;
       $status = 0;
       $sessionid = $_SESSION['ERP_SESS_ID'];
       $deptid = getdeptid($con,$sessionid);
       $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
       
       $notificationmsg = "Holiday list is created by ".$created_by." under Holiday list waiting for 1st stage approval in your side."; //notification msg
          //=========Work Flow Notification============

      $year = mysqli_real_escape_string($con,$_POST['year']);
      $office_name = $res_ofc_location->id;
      //$year = mysqli_escape_string($con,$_POST['year']);
      $current_date = date("Y-m-d H:i:s");
      $createdby = $_SESSION['ERP_SESS_ID'];
      $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

      $updstat = mysqli_query($con, "UPDATE `hr_holidays` SET `year` = '$year',`office`='$office_name',`stage` = '0',`app_status`='0' WHERE `id`='$hldy_id'");
      $sql2 = mysqli_query($con, "INSERT INTO `hr_holidays_history`(`lo_id`, `action_by`, `status`, `app_status`, `created_on`,`ip_add`) VALUES ('$hldy_id', '$createdby', '1', '0', '$current_date','$ip_address')");

      saveNotice($con, $last_id, "Location Details", '', "master_hr/holidays/holiday_master_pending.php?lo_type=pending", '', $notificationmsg, $reciever, $sessionid, $created_on);

          if ($updstat) {

                $c_delete_query = mysqli_query($con, "DELETE FROM `hr_common_holidays` WHERE `unique_id` = '$unique_id'");
                $c_day = $_POST['c_day'];
                $c_processedDates = array();

                foreach ($c_day as $c_key => $value) {
                  $c_day1 = mysqli_real_escape_string($con, $_POST['c_day'][$c_key]);
                  $c_date15 = mysqli_real_escape_string($con, $_POST['c_date'][$c_key]);
                  $c_program1 = mysqli_real_escape_string($con, $_POST['c_program'][$c_key]);

                   $dates = explode('-', $c_date15);
                   $c_date1 = $dates[2].'-'.$dates[1].'-'.$dates[0];

                  // Check if the date has already been processed
                  if (!in_array($c_date1, $c_processedDates) AND substr($c_date1, 0, 4) == $year) {
                      $sql_insert1 =  mysqli_query($con, "INSERT INTO hr_common_holidays(dated,day,program,unique_id) VALUES('$c_date1','$c_day1','$c_program1','$unique_id')");
                      $c_processedDates[] = $c_date1;
                  }
                }

                $delete_query = mysqli_query($con, "DELETE FROM `hr_addional_holidays` WHERE `holiday_id` = '$hldy_id'");
                $day = $_POST['day'];
                $processedDates = array();
                foreach ($day as $key => $value) {
                    $day1 = mysqli_real_escape_string($con, $_POST['day'][$key]);
                    $t_date15 = mysqli_real_escape_string($con, $_POST['t_date'][$key]);
                    $program1 = mysqli_real_escape_string($con, $_POST['program'][$key]);

                    $dates = explode('-', $t_date15);
                    $t_date1 = $dates[2].'-'.$dates[1].'-'.$dates[0];
                    // Check if the date has already been processed
                    if (!in_array($t_date1, $processedDates) AND substr($t_date1, 0, 4) == $year) {
                        $sql_insert = mysqli_query($con, "INSERT INTO hr_addional_holidays(dated, day, program, holiday_id) VALUES ('$t_date1', '$day1', '$program1','$hldy_id')");
                        $processedDates[] = $t_date1;
                    }
                }
            }
        echo "<script>alert(' Holiday List Updated Successfully .');window.location.replace('holiday_master_add.php?lo_type=user_all');</script>";
  }
?>


<script>
      $(document).ready(function(){
        $('#c_date').blur(function(){
            var a = $('#c_date').val();
            var dates = a.split('-'); 
            var fulldate = dates[2] + '-' + dates[1] + '-' + dates[0];
            
            //to calculate day
            var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            var d = new Date(fulldate);
            var dayName = days[d.getDay()];
            //alert(dayName);
            $('#c_day').val(dayName);
        });
        $('#t_date').blur(function(){
            var a = $('#t_date').val();
            var dates = a.split('-'); 
            var fulldate = dates[2] + '-' + dates[1] + '-' + dates[0];
            
            //to calculate day
            var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            var d = new Date(fulldate);
            var dayName = days[d.getDay()];
            //alert(dayName);
            $('#day').val(dayName);
        });
      });

    </script>  

    <script>
        $(function () {
            $('#datetimepicker1').datetimepicker({format:'YYYY'});
            $('.date1').datetimepicker({format:'DD-MM-YYYY'});
        });
    </script>
  <script>
     $(document).ready(function(){
          // Function to fetch and display Sundays
          function showSundays(year) {
              $.ajax({
                  url: 'year_sunday.php',
                  data: {year: year},
                  type: 'POST',
                  success: function(bat){
                      var sd = $.trim(bat);

                      // Show the Sundays in a Bootstrap modal
                      $('#myModal').modal('show');
                         // Update modal title with the selected year
                $('#myModal .modal-title').html("Number of Sundays in year " + year);
                      $('#modalContent').html(sd);
                  }
              });
          }

           // Event listener for the "sunday" button
            $('#sd button').click(function(){
                var year = $('#year').val();
                if (year === '') {
                    alert('Please enter the year');
                    $('#year').focus(); // Set focus to the year input field
                } else {
                    // Call the function to fetch and display Sundays
                    showSundays(year);
                }
            });

          // Event listener for the year input field blur
          $('#year').blur(function(){
              var yr = $(this).val();
              if(yr !== ''){
                  // Do something if needed
                  console.log('Year is not empty. Do something here.');
              }
          });

          // Form submission validation
          $('form').submit(function(e){
              var year = $('#year');
              var office = $('#office_name');

              if (year.val() === '') {
                  alert('Year cannot be blank');
                  year.focus(); // Set focus to the year input field
                  e.preventDefault();
                  return;
              }

              if (office.val() === '') {
                  alert('Office must be selected');

                  // Use .select2('open') to open the select2 dropdown
                  $('#office_name').select2('open');

                  e.preventDefault();
              }
          });
      });
  </script>

   <div id="page-wrapper">
      <section class="top-sec">
         <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Update Holidays 
                 <span class="float-right list_icon mt-1">
                     <a href="new_mngloc.php" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
           </div>
         </div>
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <form name="form" method="post" class="forms-sample">
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">   
                    <label for="taskto">Year</label>
                    <div class='input-group date' id='datetimepicker1'>
                        <input type="text" class="form-control" name="year" placeholder="Enter Year" id="year" value="<?php echo $fetch->year;?>" autocomplete="off" readonly>
                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group mb-1">
                       <label for="taskto">Office</label>
                       <input type="text" name="office_name" id="office_name" class="form-control" value="<?php echo $res_ofc_location->lname; ?>" readonly>
      
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12" >
                  <div class="form-group mb-0 mt-3" id="sd">
                    <button type="button" class="btn btn-primary btn-xs">sundays</button>
                  </div>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                  <h4 class="border-bottom fw-bolder">Common Holidays :</h4>
                  <div class="table-responsive">
                    <table class="table table-bordered">
                      <thead> 
                        <tr class="bg-dark"> 
                          <th>Date</th>
                          <th>Day</th>
                          <th>Program</th>
                          <th>ADD</th>
                        </tr>
                      </thead> 
                      <tbody >
                        <?php
                          $i=0;
                          $sql_common = mysqli_query($con,"SELECT * FROM hr_common_holidays WHERE unique_id='$unique_id' ORDER BY dated");
                          while($fetch_common = mysqli_fetch_object($sql_common)){
                        ?>
                        <tr id="append">
                          <td>
                            <?php
                              $dates = explode('-', $fetch_common->dated);
                              $fulldate = $dates[2].'-'.$dates[1].'-'.$dates[0];
                            ?>
                            <input type="text" class="form-control date1" name="c_date[]" id="c_date" autocomplete="off" placeholder="Enter Date" value="<?php echo $fulldate;?>">
                          </td>
                          <td>
                            <input type="text" name="c_day[]" placeholder="Enter Day" readonly id="c_day" value="<?php echo $fetch_common->day;?>" class="form-control">
                          </td>
                          <td><input type="text" name="c_program[]" id="c_program" class="form-control" required autocomplete="off" value="<?php echo $fetch_common->program;?>" placeholder="Enter Program"></td>
                          <td><?php if($i > 0) {?>
                              <button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button><?php } else { ?>
                              <button type="button" id="add_field_button" class="btn btn-primary btn-xs">
                              <i class="fa fa-plus fa-fw"></i>
                              </button>
                              <?php } ?>
                          </td>
                        </tr>
                        <?php $i++; } ?>
                        <tr class="input_fields_wrap"></tr>
                      </tbody>
                    </table>
                  </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                    <h4 class="border-bottom fw-bolder">Additional Holidays:</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="bg-dark">
                                    <th>Date</th>
                                    <th>Day</th>
                                    <th>Program</th>
                                    <th>ADD</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $j = 0;
                                $sql_add = mysqli_query($con, "SELECT * FROM hr_addional_holidays WHERE holiday_id='$hldy_id' ORDER BY dated");
                                while ($fetch_add = mysqli_fetch_object($sql_add)) {
                                ?>
                                    <tr id="ad_append">
                                        <td>
                                          <?php
                                            $dates = explode('-', $fetch_add->dated);
                                            $fulldate = $dates[2].'-'.$dates[1].'-'.$dates[0];
                                          ?>
                                          <input type="text" class="form-control date1" name="t_date[]" autocomplete="off" id="t_date" placeholder="Enter Date" value="<?php echo $fulldate; ?>">
                                        </td>
                                        <td>
                                            <input type="text" name="day[]" id="day" placeholder="Enter Day" readonly class="form-control" value="<?php echo $fetch_add->day; ?>">
                                        </td>
                                        <td><input type="text" name="program[]" class="form-control" required autocomplete="off" placeholder="Enter Program" value="<?php echo $fetch_add->program; ?>"></td>
                                        <td><?php if($j > 0) {?>
                                            <button type="button" class="btn btn-danger btn-xs ad_remove_field" id="ad_remove_field" style="margin-top:3px;">X</button><?php } else { ?>
                                            <button type="button" id="ad_add_field_button" class="btn btn-primary btn-xs">
                                            <i class="fa fa-plus fa-fw"></i>
                                            </button>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php $j++;
                                } ?>
                                <tr class="ad_input_fields_wrap"></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">    
                  <div class="float-right form-group m-0">
                     <input type="submit" name="tsksbmt" id="tsksbmt" value="UPDATE" class="btn btn-success mb-1">   
                  </div>
                </div>
                <div class="modal fade" id="myModal">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="bg-primary modal-header">
                                <h4 class="modal-title text-center"></h4>
                            </div>
                            <div class="modal-body bg-dark" id="modalContent"></div>
                            <div class="bg-primary modal-footer">
                                <button type="button" class="btn btn-bitbucket" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
              </form>
            </div>   
         </div>
      </section>           
  </div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
   
<script type="text/javascript">
    $(document).ready(function () {
        var max_fields = 50; // Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap"); // Fields wrapper
        var add_button = $("#add_field_button"); // Add button ID

        var x = 1; // Initial text box count
        $(add_button).click(function (e) { // on add input button click
            e.preventDefault();
            if (x < max_fields) { // max input box allowed
                x++; // text box increment
                $(wrapper).before('<tr id="append"><td><input type="text" class="form-control date1" name="c_date[]" id="c_dated' + x + '" data-id=' + x + ' autocomplete="off" placeholder="Enter Date" required></td><td><input type="text" name="c_day[]" placeholder="Enter Day" readonly id="c_day' + x + '" class="form-control"></td><td><input type="text" name="c_program[]" id="c_program' + x + '" class="form-control" autocomplete="off" placeholder="Enter Program" required></td><td><button class="btn btn-danger btn-xs remove_field">X</button></td></tr>'); // add input box
                $('.date1').datetimepicker({format:'DD-MM-YYYY'});
            }
        });

        $(document).on("blur", ".date1", function () {
            var currentId = $(this).data('id');
            var a = $(this).val();

            var dates = a.split('-'); 
            var fulldate = dates[2] + '-' + dates[1] + '-' + dates[0];

            var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            var d = new Date(fulldate);
            // Check if the date is valid before proceeding
            if (!isNaN(d.getTime())) {
                var dayName = days[d.getDay()];
                $('#c_day' + currentId).val(dayName);
            } else {
                // Handle invalid date input if needed
                console.error('Invalid date input');
            }
        });

        $(document).on("click", ".remove_field", function (e) { // user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
        });

        var ad_max_fields = 50; // Maximum input boxes allowed
        var ad_wrapper = $(".ad_input_fields_wrap"); // Fields wrapper
        var ad_add_button = $("#ad_add_field_button"); // Add button ID

        var y = 1; // Initial text box count
        $(ad_add_button).click(function (e) { // on add input button click
            e.preventDefault();
            if (y < ad_max_fields) { // max input box allowed
                y++; // text box increment
                $(ad_wrapper).before('<tr id="ad_append"><td><input type="text" class="form-control date1" name="t_date[]" id="t_dated'+y+'" data-id='+y+' autocomplete="off" placeholder="Enter Date" required></td><td><input type="text" name="day[]" placeholder="Enter Day" readonly id="day'+y+'" class="form-control"></td><td><input type="text" name="program[]" id="program'+y+'" class="form-control" autocomplete="off" placeholder="Enter Program" required></td><td><button class="btn btn-danger btn-xs ad_remove_field">X</button></td></tr>'); // add input box
                $('.date1').datetimepicker({format:'DD-MM-YYYY'});
            }
        });

        $(document).on("blur", ".date1", function () {
            var currentId = $(this).data('id');
            var a = $(this).val();

            var dates = a.split('-'); 
            var fulldate = dates[2] + '-' + dates[1] + '-' + dates[0];

            var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            var d = new Date(fulldate);
            // Check if the date is valid before proceeding
            if (!isNaN(d.getTime())) {
                var dayName = days[d.getDay()];
                $('#day' + currentId).val(dayName);
            } else {
                // Handle invalid date input if needed
                console.error('Invalid date input');
            }
        });

        $(document).on("click", ".ad_remove_field", function (e) { // user click on remove text
            e.preventDefault();
            $(this).closest('#ad_append').remove();
            y--;
        });
    });
</script>
