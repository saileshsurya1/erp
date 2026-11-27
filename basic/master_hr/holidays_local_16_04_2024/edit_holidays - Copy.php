<?php
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
   require_once '../../new_header.php';
?>
<?php
if(isset($_GET['view_id'])){
  $hldy_id = $_GET['view_id'];
  $unique_id = $_GET['unique'];
  //echo  $hldy_id;
}
?>
<?php
  if(isset($_POST['tsksbmt'])){
      $year = mysqli_real_escape_string($con,$_POST['year']);
      $office_name = mysqli_real_escape_string($con,$_POST['office_name']);
      //$year = mysqli_escape_string($con,$_POST['year']);
      $unique = date("YmdHis");
      $current_date = date("Y-m-d H:i:s");
      $createdby = $_SESSION['ERP_SESS_ID'];

      //---------for data checking  start
      $fetchchk = mysqli_query($con, "SELECT * FROM `hr_holidays` WHERE `year`='$year' and `office`='$office_name'");
      $fetch = mysqli_fetch_object($fetchchk);
      $yearchck = mysqli_num_rows($fetchchk);

      $common_hld = mysqli_query($con, "SELECT unique_id FROM `hr_common_holidays` WHERE `unique_id` = '$fetch->unique_id'");
      $common_hldchck = mysqli_num_rows($common_hld);

      $aditional_hld = mysqli_query($con, "SELECT holiday_id FROM `hr_addional_holidays` WHERE `holiday_id`='$fetch->id'");
      $aditional_hldchck = mysqli_num_rows($aditional_hld);
      $additionalfetch1 = mysqli_fetch_object($aditional_hld);

      //---------for data checking  end

      if($yearchck > 0) {
          if($common_hldchck > 0) {
              echo "<script>
                      alert('Common Holiday is Already Exist');
                      window.location.href = 'add_common_holiday.php';
                    </script>";
          } else if($aditional_hldchck > 0) {  
              $res = mysqli_query($con, "SELECT id,unique_id FROM `hr_holidays` WHERE `id`='$additionalfetch1->holiday_id'");
              $fetch1 = mysqli_fetch_object($res);

              // $day = $_POST['day'];
              // //print_r($day);
              // foreach ($day as $key => $value) {
              //     $day1 = mysqli_real_escape_string($con,$_POST['day'][$key]);
              //     $t_date1 = mysqli_real_escape_string($con,$_POST['t_date'][$key]);
              //     $program1 = mysqli_real_escape_string($con,$_POST['program'][$key]);

              //     $sql_insert1 =  mysqli_query($con,"INSERT INTO hr_common_holidays(dated,day,program,unique_id) VALUES('$t_date1','$day1','$program1','$fetch1->unique_id')");
              // }   


              $day = $_POST['day'];
                      $processedDates = array();

                      // Check if the database connection is successful
                      if (!$con) {
                          die("Connection failed: " . mysqli_connect_error());
                      }

                      foreach ($day as $key => $value) {
                          $day1 = mysqli_real_escape_string($con, $_POST['day'][$key]);
                          $t_date1 = mysqli_real_escape_string($con, $_POST['t_date'][$key]);
                          $program1 = mysqli_real_escape_string($con, $_POST['program'][$key]);

                          // Check if the date has already been processed
                          if (!in_array($t_date1, $processedDates)) {
                              $sql_insert1 =  mysqli_query($con,"INSERT INTO hr_common_holidays(dated,day,program,unique_id) VALUES('$t_date1','$day1','$program1','$fetch1->unique_id')");

                              if (!$sql_insert1) {
                                  // Display an error message if the query fails
                                  die("Error inserting data: " . mysqli_error($con));
                              }

                              $processedDates[] = $t_date1;
                          }
                      }

                      // Close the database connection
                      mysqli_close($con);
          }
      } else {
          $sql_insert = mysqli_query($con,"INSERT INTO hr_holidays(year,office,unique_id,created_on,created_by) VALUES('$year','$office_name','$unique','$current_date','$createdby')");
      }

      // if($sql_insert){
      //     $day = $_POST['day'];
      //     foreach ($day as $key => $value) {
      //         $day1 = mysqli_real_escape_string($con,$_POST['day'][$key]);
      //         $t_date1 = mysqli_real_escape_string($con,$_POST['t_date'][$key]);
      //         $program1 = mysqli_real_escape_string($con,$_POST['program'][$key]);

      //         $sql_insert1 =  mysqli_query($con,"INSERT INTO hr_common_holidays(dated,day,program,unique_id) VALUES('$t_date1','$day1','$program1','$unique')");
      //     }
      // } 



      if ($sql_insert) {
                $day = $_POST['day'];
                $processedDates = array();

                // Check if the database connection is successful
                if (!$con) {
                    die("Connection failed: " . mysqli_connect_error());
                }

                foreach ($day as $key => $value) {
                    $day1 = mysqli_real_escape_string($con, $_POST['day'][$key]);
                    $t_date1 = mysqli_real_escape_string($con, $_POST['t_date'][$key]);
                    $program1 = mysqli_real_escape_string($con, $_POST['program'][$key]);

                    // Check if the date has already been processed
                    if (!in_array($t_date1, $processedDates)) {
                       $sql_insert1 =  mysqli_query($con,"INSERT INTO hr_common_holidays(dated,day,program,unique_id) VALUES('$t_date1','$day1','$program1','$unique')");

                        if (!$sql_insert1) {
                            // Display an error message if the query fails
                            die("Error inserting data: " . mysqli_error($con));
                        }

                        $processedDates[] = $t_date1;
                    }
                }

                // Close the database connection
                mysqli_close($con);
            }

  }
?>


<script>
      $(document).ready(function(){
        $('#c_date').blur(function(){
            var a = $('#c_date').val();
            
            //to calculate day
            var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            var d = new Date(a);
            var dayName = days[d.getDay()];
            //alert(dayName);
            $('#c_day').val(dayName);
        });
        $('#t_date').blur(function(){
            var a = $('#t_date').val();
            
            //to calculate day
            var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            var d = new Date(a);
            var dayName = days[d.getDay()];
            //alert(dayName);
            $('#day').val(dayName);
        });
      });

    </script>  

    <script>
        $(function () {
            $('#datetimepicker1').datetimepicker({format:'YYYY'});
            $('.date1').datetimepicker({format:'YYYY-MM-DD'});
        });
    </script>
    <script>
     $(document).ready(function () {
        triggerAjax($('#year').val());
        // Blur event for the year input
        $('#year').blur(function () {
            triggerAjax($(this).val());
        });
        function triggerAjax(yearValue) {
            if (yearValue !== '') {
                $.ajax({
                    url: 'year_sunday.php',
                    data: { year: yearValue },
                    type: 'POST',
                    success: function (bat) {
                        var sd = $.trim(bat);
                        $('#sd').html(sd);
                    }
                });
            }
        }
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
                           <?php
                              $sql = mysqli_query($con,"SELECT x.year,x.office,y.lname FROM hr_holidays x,hr_location y WHERE x.id ='$hldy_id' AND x.office=y.id");
                              $fetch = mysqli_fetch_object($sql);

                            ?>  
                            <label for="taskto">Year</label>
                            <div class='input-group date' id='datetimepicker1'>
                                <input type="text" class="form-control" name="year" placeholder="Enter Year" id="year" value="<?php echo $fetch->year;?>" autocomplete="off">
                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                           <label for="taskto">Office</label>
                              <select name="office_name" id="office_name" class="form-control select2">
                                  <option value="">SELECT LOCATION</option>
                        
                                  <?php
                                     $sql = mysqli_query($con, "SELECT lname,id FROM hr_location WHERE app_status ='1'");
                                     while($cus_res = mysqli_fetch_object($sql)){
                                         ?>
                                      <option value="<?php echo $cus_res->id; ?>" <?php echo ($cus_res->id == $fetch->office) ? "selected" : ""; ?>>
                                     <?php echo $cus_res->lname; ?>
                                  </option>
                                  <?php } ?>
                              </select>           
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12" >
                      <div class="form-group mb-0 mt-3" id="sd"></div>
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
                                <input type="text" class="form-control date1" name="c_date[]" id="c_date" autocomplete="off" placeholder="Enter Date" value="<?php echo $fetch_common->dated;?>">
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
                                                <input type="text" class="form-control date1" name="t_date[]" autocomplete="off" placeholder="Enter Date" value="<?php echo $fetch_add->dated; ?>">
                                            </td>
                                            <td>
                                                <input type="text" name="day[]" placeholder="Enter Day" readonly class="form-control" value="<?php echo $fetch_add->day; ?>">
                                            </td>
                                            <td><input type="text" name="program[]" class="form-control" required autocomplete="off" placeholder="Enter Program" value="<?php echo $fetch_add->program; ?>"></td>
                                            <td><?php if($j > 0) {?>
                                                <button type="button" class="btn btn-danger btn-xs" id="ad_remove_field" style="margin-top:3px;">X</button><?php } else { ?>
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
            }
             $('.date1').datetimepicker({format:'YYYY-MM-DD'});
              $('#c_dated' + x).blur(function() {
                var a = $('#c_dated' + x).val();
                var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                var d = new Date(a);
                // Check if the date is valid before proceeding
                if (!isNaN(d.getTime())) {
                    var dayName = days[d.getDay()];
                    $('#c_day' + x).val(dayName);
                } else {
                    // Handle invalid date input if needed
                    console.error('Invalid date input');
                }
            });
        });

        $(document).on("click", ".remove_field", function (e) { // user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
        })

        var ad_max_fields = 50; // Maximum input boxes allowed
        var ad_wrapper = $(".ad_input_fields_wrap"); // Fields wrapper
        var ad_add_button = $("#ad_add_field_button"); // Add button ID

        var y = 1; // Initial text box count
        $(ad_add_button).click(function (e) { // on add input button click

            e.preventDefault();
            if (y < ad_max_fields) { // max input box allowed
                y++; // text box increment
                $(ad_wrapper).before('<tr id="ad_append"><td><input type="text" class="form-control date1" name="t_date[]" id="t_dated'+y+'" data-id='+y+' autocomplete="off" placeholder="Enter Date" required></td><td><input type="text" name="day[]" placeholder="Enter Day" readonly id="day'+y+'" class="form-control"></td><td><input type="text" name="program[]" id="program'+y+'" class="form-control" autocomplete="off" placeholder="Enter Program" required></td><td><button id="ad_remove_field" class="btn btn-danger btn-xs">X</button></td></tr>'); // add input box
            } $('.date1').datetimepicker({format:'YYYY-MM-DD'});
               $('#t_dated' + y).blur(function() {
                var a = $('#t_dated' + y).val();
                var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                var d = new Date(a);
                // Check if the date is valid before proceeding
                if (!isNaN(d.getTime())) {
                    var dayName = days[d.getDay()];
                    $('#day' + y).val(dayName);
                } else {
                    // Handle invalid date input if needed
                    console.error('Invalid date input');
                }
            });
        });
        

        $(document).on("click", "#ad_remove_field", function (e) { // user click on remove text
            e.preventDefault();
            $(this).closest('#ad_append').remove();
            y--;
        })



    });
</script>