<?php
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   require_once '../../new_header.php';
?>

<?php
if (isset($_POST['comm'])) {

    //=========Work Flow Notification============
    $created_on = date('Y-m-d H:i:s');
    $url = "master_hr/holidays/pending_common_holiday.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $stage_no = 0;
    $status = 0;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $deptid = getdeptid($con, $sessionid);
    $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '');

    $notificationmsg = "Common Holidays is created by " . $created_by . " under Holiday list waiting for 1st stage approval in your side."; //notification msg
    //=========Work Flow Notification============

    $year = mysqli_real_escape_string($con, $_POST['selected_year']);
    $office_name = mysqli_real_escape_string($con, $_POST['office_name']);
    $unique = date("YmdHis");
    $current_date = date("Y-m-d H:i:s");
    $createdby = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

    //---------for data checking  start
    $fetchchk = mysqli_query($con, "SELECT * FROM `hr_holidays` WHERE `year`='$year' and `office`='$office_name'");
    $fetch = mysqli_fetch_object($fetchchk);
    $yearchck = mysqli_num_rows($fetchchk);

    $common_hld = mysqli_query($con, "SELECT unique_id FROM `hr_holidays` WHERE `unique_id` = '$fetch->unique_id' AND `holiday_status` = 1 AND `comm_app_status` != 6");
    $common_hldchck = mysqli_num_rows($common_hld);

    // echo "SELECT unique_id FROM `hr_common_holidays` WHERE `unique_id` = '$fetch->unique_id' AND `holiday_status` = 1 AND `comm_app_status != 6"."SELECT * FROM `hr_holidays` WHERE `year`='$year' and `office`='$office_name'".$common_hldchck.$year;exit();

    $aditional_hld = mysqli_query($con, "SELECT unique_id FROM `hr_holidays` WHERE `unique_id` = '$fetch->unique_id' AND `holiday_status` = 2 AND `add_app_status` != 6");
    $aditional_hldchck = mysqli_num_rows($aditional_hld);
    $additionalfetch1 = mysqli_fetch_object($aditional_hld);

    //---------for data checking  end

    if ($yearchck > 0) {
        if ($common_hldchck > 0) {
            echo "<script>
                      alert('Common Holiday is Already Exist');
                      window.location.href = 'add_common_holiday.php';
                    </script>";
        } elseif ($aditional_hldchck > 0) {

            $unique_id = $additionalfetch1->unique_id;

            $sql_insert = mysqli_query($con, "INSERT INTO hr_holidays(year,office,unique_id,comm_created_on,comm_created_by,comm_app_status,comm_stage,holiday_status) VALUES('$year','$office_name','$unique_id','$current_date','$createdby','0','0','1')");
            $last_id = mysqli_insert_id($con);

            $sql1 = mysqli_query($con, "INSERT INTO `hr_common_holidays_history`(`lo_id`,`action_by`,`status`,`app_status`,`created_on`,`ip_add`)VALUES ('$last_id','$createdby','1','0','$current_date','$ip_address')");
            

            saveNotice($con, $last_id, "Location Details", '', "master_hr/holidays/holiday_master_pending.php?lo_type=pending", '', $notificationmsg, $reciever, $sessionid, $created_on);

            $day = $_POST['day'];
            $processedDates = array();

            foreach ($day as $key => $value) {
                $day1 = mysqli_real_escape_string($con, $_POST['day'][$key]);
                $t_date15 = mysqli_real_escape_string($con, $_POST['t_date'][$key]);
                $program1 = mysqli_real_escape_string($con, $_POST['program'][$key]);

                $dates = explode('-', $t_date15);
                $t_date1 = $dates[2].'-'.$dates[1].'-'.$dates[0];
                // print_r($t_date1); exit();

                // Check if the date has already been processed
                if (!in_array($t_date1, $processedDates)) {
                    $sql_insert1 =  mysqli_query($con, "INSERT INTO hr_common_holidays(dated,day,program,unique_id) VALUES('$t_date1','$day1','$program1','$unique_id')");
                    $processedDates[] = $t_date1;
                }
            }
        }
    } else {
        $sql_insert = mysqli_query($con, "INSERT INTO hr_holidays(year,office,unique_id,comm_created_on,comm_created_by,comm_app_status,comm_stage,holiday_status) VALUES('$year','$office_name','$unique','$current_date','$createdby','0','0','1')");
            $last_id = mysqli_insert_id($con);

        $sql2 = mysqli_query($con, "INSERT INTO `hr_common_holidays_history`(`lo_id`,`action_by`,`status`,`app_status`,`created_on`,`ip_add`)VALUES ('$last_id','$createdby','1','0','$current_date','$ip_address')");

        saveNotice($con, $last_id, "Location Details", '', "master_hr/holidays/holiday_master_pending.php?lo_type=pending", '', $notificationmsg, $reciever, $sessionid, $created_on);

        if ($sql_insert) {
            $day = $_POST['day'];
            $processedDates = array();

            foreach ($day as $key => $value) {
                $day1 = mysqli_real_escape_string($con, $_POST['day'][$key]);
                $t_date15 = mysqli_real_escape_string($con, $_POST['t_date'][$key]);
                $program1 = mysqli_real_escape_string($con, $_POST['program'][$key]);

                $dates = explode('-', $t_date15);
                $t_date1 = $dates[2].'-'.$dates[1].'-'.$dates[0];

                // Check if the date has already been processed
                if (!in_array($t_date1, $processedDates)) {
                    $sql_insert1 =  mysqli_query($con, "INSERT INTO hr_common_holidays(dated,day,program,unique_id) VALUES('$t_date1','$day1','$program1','$unique')");
                    $processedDates[] = $t_date1;
                }
            }
        }
    }

    echo "<script>alert('Common Holidays Added and notification sent Successfully.');window.location.replace('user_common_holiday.php?lo_type=user_all');</script>";
}
?>  


   <div id="page-wrapper">
      <section class="top-sec">
         <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">ADD Common Holidays 
                 <span class="float-right list_icon mt-1">
                     <a href="new_mngloc.php" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
           </div>
         </div>
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <form name="form" method="post" class="forms-sample">
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="taskto">Year</label>
                            <div class='input-group'>
                                <select class="form-control select2" name="year" id="year">
                                    <option value="">Select Year</option>
                                    <?php
                                        $currentYear = date("Y");
                                        for ($i = $currentYear; $i <= $currentYear + 10; $i++) {
                                            echo "<option value='$i'>$i</option>";
                                        }
                                    ?>
                                </select>
                                <span class="input-group-addon">
                                    <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                </span>
                                <!-- Hidden input field to store the selected year -->
                                <input type="hidden" name="selected_year" id="selected_year">
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                           <label for="taskto">Office</label>
                              <select name="office_name" id="office_name" class="form-control select2">
                                  <option value="">SELECT LOCATION</option>
                                  <?php 
                                      $sql = mysqli_query($con,"SELECT lname,id FROM hr_location WHERE app_status ='1'");
                                      while($fetch_office = mysqli_fetch_object($sql)){?>

                                      <option value="<?php echo $fetch_office->id;?>"><?php echo $fetch_office->lname;?></option>
                                  <?php } ?>
                              </select>           
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12" >
                      <div class="form-group mb-0 mt-3" id="sd">
                        <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                        <button type="button" class="btn btn-primary btn-xs">sundays</button>
                      </div>
                    </div>

              

                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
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
                          <tbody class="input_fields_wrap">
                            <tr>
                              <td>  
                                <input type="text" class="form-control date1" name="t_date[]" id="t_date" autocomplete="off" placeholder="Enter Date" required>
                              </td>
                              <td>
                                  <input type="text" name="day[]" placeholder="Enter Day" readonly id="day" class="form-control" required>
                              </td>
                              <td><input type="text" name="program[]" id="program" class="form-control" required autocomplete="off" placeholder="Enter Program"></td>
                              <td><button class="btn btn-primary btn-xs add_field_button">+</button></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                   </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">    
                      <div class="float-right form-group m-0">
                         <input type="submit" name="comm" id="comm" value="ADD" class="btn btn-primary btn-xs fw-bolder">   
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



<script>  
    $(document).ready(function(){

          var yearSelected = false;
          var officeSelected = false;

          $('#year').change(function(){
              yearSelected = true;
              checkAndTriggerAjax();
          });

          $('#office_name').change(function(){
              officeSelected = true;
              checkAndTriggerAjax();
          });

          function checkAndTriggerAjax() {
              // Check if both year and office have been selected
              if(yearSelected && officeSelected) {
                  
                  $('#selected_year').val($('#year').val());
                  // Disable the select options after both year and office are selected
                  $('#year, #office_name').prop('disabled', true);
                  
                  $.ajax({
                      url: 'fetch_dates.php',
                      method: 'POST',
                      data: {year: $('#year').val(), office: $('#office_name').val()},
                      dataType: 'json', 
                      success: function(response) {
                          var dates = response;
                          console.log('dates :- '+dates);
                          updateDateTimePicker(dates);
                          // appendDateTimePicker(dates);
                      },
                      error: function(xhr, status, error) {
                          console.error('Error:', error);
                      }
                  });
              }
          }

          function updateDateTimePicker(dates) {

              var selectedYear = $('#year').val();
              var maxDate = new Date(parseInt(selectedYear) + 1, 2, 31); // 31-03-(selected year + 1)
              var currentDate = new Date();
              var minDate = selectedYear > currentDate.getFullYear() ? new Date(selectedYear, 3, 1) : currentDate;
              
              $('#t_date').datetimepicker({
                  format: 'DD-MM-YYYY',
                  minDate: minDate,
                  maxDate: maxDate,
                  disabledDates: dates, // Set disabled dates
                  widgetPositioning: {
                      vertical: 'bottom' // Show the picker below the input field
                  }
              });
          }

         
        $('#t_date').blur(function(){

            var a = $('#t_date').val();
            var dates = a.split('-'); 
            var fulldate = dates[2] + '-' + dates[1] + '-' + dates[0];
             //alert(fulldate); 
            // To calculate day
            var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            var d = new Date(fulldate);
            var dayName = days[d.getDay()];
            
            // Set the value of the input field with id "day" to the calculated day name
            $('#day').val(dayName);
        });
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


<!-- <script>
    $(document).ready(function(){
        var wrapper = $('.input_fields_wrap');
        var add_button = $('.add_field_button');
        var y = 1;

        $(add_button).click(function(a){
            var selectedYear = $('#year').val();
            // Check if selectedYear is blank
            if(selectedYear === '') {
                alert('Please enter the year');
                return; // Exit the function if year is blank
            } else {
                a.preventDefault();
                // Append new row
                $(wrapper).append('<tr id="append"><td><input type="text" class="form-control" name="t_date[]" id="t_dated'+y+'" data-id='+y+' autocomplete="off" placeholder="Enter Date" required></td><td><input type="text" name="day[]" placeholder="Enter Day" readonly id="day'+y+'" class="form-control" required></td><td><input type="text" name="program[]" id="program'+y+'" class="form-control" autocomplete="off" placeholder="Enter Program" required></td><td><button class="btn btn-danger btn-xs remove_field">X</button></td></tr>');

                // AJAX call to fetch disabled dates
                $.ajax({
                    url: 'fetch_dates.php',
                    method: 'POST',
                    data: {year: $('#year').val(), office: $('#office_name').val()},
                    dataType: 'json', 
                    success: function(response) {
                        var dates = response;
                        var selectedYear = $('#year').val();
                        var maxDate = new Date(parseInt(selectedYear) + 1, 2, 31); // 31-03-(selected year + 1)
                        var currentDate = new Date();
                        var minDate = selectedYear > currentDate.getFullYear() ? new Date(selectedYear, 3, 1) : currentDate;

                        // Initialize datetime picker with disabled dates
                        $('#t_dated'+y).datetimepicker({
                            format: 'DD-MM-YYYY',
                            minDate: minDate,
                            maxDate: maxDate,
                            disabledDates: dates,
                            widgetPositioning: {
                                vertical: 'bottom' // Show the picker below the input field
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                    }
                });

                // Function to update day field on blur
                $("#t_dated"+y).blur(function(){
                    var did = $(this).attr("data-id");
                    var a = $('#t_dated'+did).val();

                    var dates = a.split('-'); 
                    var fulldate = dates[2] + '-' + dates[1] + '-' + dates[0];
                    var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                    var d = new Date(fulldate);
                    var dayName = days[d.getDay()];
                    $('#day'+did).val(dayName);
                });

                // Increment counter
                y++;

                // Remove field functionality
                $(wrapper).on('click','.remove_field',function(e){
                    e.preventDefault();
                    $(this).closest('#append').remove();
                });
            }
        });
    });
</script> -->

 <script>
        $(document).ready(function(){
            var wrapper = $('.input_fields_wrap');
            var add_button = $('.add_field_button');
            var y = 1;
            
             
          $(add_button).click(function(a){
              var selectedYear = $('#year').val();
              // Check if selectedYear is blank
              if(selectedYear === '') {
                  alert('Please enter the year');
                  return; // Exit the function if year is blank
              }else{
                
                a.preventDefault();
                $(wrapper).append('<tr id="append"><td><input type="text" class="form-control" name="t_date[]" id="t_dated'+y+'" data-id='+y+' autocomplete="off" placeholder="Enter Date" required></td><td><input type="text" name="day[]" placeholder="Enter Day" readonly id="day'+y+'" class="form-control" required></td><td><input type="text" name="program[]" id="program'+y+'" class="form-control" autocomplete="off" placeholder="Enter Program" required></td><td><button class="btn btn-danger btn-xs remove_field">X</button></td></tr>');

                 // Retrieve the selected year from the dropdown
                  var selectedYear = $('#year').val();
                  // Calculate the max date based on the selected year
                  var maxDate = new Date(parseInt(selectedYear) + 1, 2, 31); // 31-03-(selected year + 1)

                  // Calculate the min date based on the selected year and current date
                    var currentDate = new Date();
                    var minDate = selectedYear > currentDate.getFullYear() ? new Date(selectedYear, 3, 1) : currentDate;

                    $('#t_dated'+y).datetimepicker({
                        format: 'DD-MM-YYYY',
                        minDate: minDate,
                        maxDate: maxDate,
                        // disabledDates: dates,
                        widgetPositioning: {
                            vertical: 'bottom' // Show the picker below the input field
                        }
                    });

                $("#t_dated"+y).blur(function(){
                    var did = $(this).attr("data-id");
                    var a = $('#t_dated'+did).val();

                    var dates = a.split('-'); 
                    var fulldate = dates[2] + '-' + dates[1] + '-' + dates[0];
                    var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                    var d = new Date(fulldate);
                    var dayName = days[d.getDay()];
                    $('#day'+did).val(dayName);
                });

                y++;

                $(wrapper).on('click','.remove_field',function(e){
                    e.preventDefault();
                    $(this).closest('#append').remove();
                });
            }
          });
        });
    </script>

  
    


   
  




