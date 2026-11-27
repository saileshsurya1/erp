<?php
    require_once('../../auth.php'); 
    require_once('../../config.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    date_default_timezone_set("Asia/Kolkata");
    require_once '../../new_header.php' ;
?>
<?php
if(isset($_GET['view_id'])){
  $hldy_id = $_GET['view_id'];
  $unique_id = $_GET['unique'];
  //echo  $hldy_id;   

}
 $sql = mysqli_query($con,"SELECT x.*,y.lname FROM hr_holidays x,hr_location y WHERE x.id ='$hldy_id' AND x.office=y.id");
 $fetch = mysqli_fetch_object($sql);
?>
   
    <div id="page-wrapper">
      <section class="top-sec">
            <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Holiday List 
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
                      <div class="col-lg-3 col-md-3 col-sm-4 col-xs-6">
                         <div class="form-group"> 
                          <input type="hidden" class="form-control" name="year" placeholder="Enter Year" id="year" value="<?php echo $fetch->year;?>" autocomplete="off" readonly>
                            <label for="Year">Year:</label>
                               <?php echo $fetch->year;?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-3 col-sm-4 col-xs-6">
                         <div class="form-group">
                            <label for="cmpny_nme">Office:</label>
                            <?php echo $fetch->lname;?>                         
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-3 col-sm-4 col-xs-6" >
                        <div class="form-group" id="sd">
                          <button type="button" class="btn btn-primary btn-xs">sundays</button>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-3 col-sm-12 col-xs-6" >
                        <div class="form-group">
                          <a class="btn btn-social-icon float-right" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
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
                   </div>
                   <div class="clearfix"></div>
                </form>
             </div>
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="border-bottom fw-bolder">Common Holidays :</h4>
                <div class="table-responsive">
                   <table class="table table-striped table-bordered table-hover">
                      <thead>
                         <tr class="bg-dark">
                            <th>DATE</th>
                            <th>DAY</th>
                            <th>PROGRAM</th>
                         </tr>
                      </thead>
                      <tbody>
                         <?php
                            $sql_common = mysqli_query($con,"SELECT * FROM hr_common_holidays WHERE unique_id='$unique_id' AND status=1 ORDER BY dated");
                            while($fetch_common = mysqli_fetch_object($sql_common)){
                          ?>
                         <tr>
                            <?php
                              $dates = explode('-', $fetch_common->dated);
                              $fulldate = $dates[2].'-'.$dates[1].'-'.$dates[0];
                            ?>
                            <th><?php echo $fulldate;?></th>
                            <th><?php echo $fetch_common->day;?></th>
                            <th><?php echo $fetch_common->program;?></th>
                         </tr>
                         <?php } ?>
                      </tbody>
                   </table>
                </div>
             </div>
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="border-bottom fw-bolder">Additional Holidays :</h4>
                <div class="table-responsive">
                   <table class="table table-striped table-bordered table-hover">
                      <thead>
                         <tr class="bg-dark">
                            <th>DATE</th>
                            <th>DAY</th>
                            <th>PROGRAM</th>
                         </tr>
                      </thead>
                      <tbody>
                         <?php
                            $sql_add = mysqli_query($con,"SELECT * FROM hr_addional_holidays WHERE unique_id='$unique_id' AND status=1 ORDER BY dated");
                            while($fetch_add = mysqli_fetch_object($sql_add)){
                          ?>
                         <tr>
                            <?php
                              $dates = explode('-', $fetch_add->dated);
                              $fulldate = $dates[2].'-'.$dates[1].'-'.$dates[0];
                            ?>
                            <th><?php echo $fulldate;?></th>
                            <th><?php echo $fetch_add->day;?></th>
                            <th><?php echo $fetch_add->program;?></th>
                         </tr>
                         <?php } ?>
                      </tbody>
                   </table>
                </div>
             </div>
         </div>
      </section>
   </div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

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

         
      });



    function downloadpdf(){
        var view_id = <?php echo json_encode($hldy_id); ?>;
        var unique_id = <?php echo json_encode($unique_id); ?>;
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_hr/holidays/final_holidays_pdf.php?view_id=" + view_id + "&unique_id=" + unique_id);
    }

  </script>



