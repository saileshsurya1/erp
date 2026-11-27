<?php require_once('../config.php'); ?>
<?php require_once('../auth.php'); ?>

<?php $currentMonth = date('n');
   $currentYear = date('Y');

      if($currentMonth == 01) {
      
         $lastMonth = 12;
      
         $lastYear = $currentYear - 1;
      }
   
      else {
      
         $lastMonth = $currentMonth -1;
      
         $lastYear = $currentYear;
      }
   
      if($lastMonth < 10) {
      
         $lastMonth = '0' . $lastMonth;
      }
   
   $lastDayOfMonth = cal_days_in_month(CAL_GREGORIAN,$lastMonth,$lastYear);

   $lastDateOfPreviousMonth = $lastYear . '-' . $lastMonth . '-' . $lastDayOfMonth;
   
   ?>

   <?php require_once('../new_header.php'); ?>
   <title>Manage Employee Salary Sheet: Suryam Group</title>

      
<script>
   $(document).ready(function(){ 
                 showlist();        
                 $(".ofcid").hide();
                 $(".deptid").hide();
                 $('#loc_type').on('change', function() {
                   var test = $(this).val();
                   if ( test == 'office')
                     {
                       $(".ofcid").show();
                       $(".deptid").hide();
                      }     
                   else if( test == 'project' ){
                       $(".deptid").show();
                       $(".ofcid").hide();
                       }
                   else{
                      $(".ofcid").hide();
                      $(".deptid").hide();
                      }
                  });
             });
   </script>

   <script>    
      function showlist()
      
      {
      
      
      
        var org_nm = $('#org_nm').val();
      
        var loc = $('#loc').val();
      
        var year = $('#yearpicker').val();
      
        var emp = $('#emp_nm').val();
      
         var month = $('#monthpicker').val(); 
      
         

         var loc_type = $('#loc_type').val(); 
         
            var dept_id = $('#dept_id').val();
            $('#emp_nm').val(''); 
     $.ajax({
      
            url:"get_salary_details.php",
      
            data:{orgntn:org_nm,loc:loc,year:year,month:month,dept_id:dept_id,loc_type:loc_type},
      
            type:'POST',

            beforeSend: function() {
                        $('#suppdtls').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },
      
            success:function(response) {
      
                var resp = $.trim(response);                  
      
                $("#suppdtls").html(resp);
      
            }
      
          });
      } 
      
      function showlist1()
      
      {
      
      
      
        var org_nm = $('#org_nm').val();
      
        var loc = $('#loc').val();
      
        var year = $('#yearpicker').val();
      
        var emp = $('#emp_nm').val();
      
         var month = $('#monthpicker').val(); 
      
         

         var loc_type = $('#loc_type').val(); 
         
            var dept_id = $('#dept_id').val(); 
            $('#emp_nm').val('');
      
          $.ajax({
      
            url:"get_salary_details_1.php",
      
            data:{orgntn:org_nm,loc:loc,year:year,month:month,dept_id:dept_id,loc_type:loc_type},
      
            type:'POST',

            beforeSend: function() {
                        $('#suppdtls').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },
      
            success:function(response) {
      
                var resp = $.trim(response);                  
      
                $("#suppdtls").html(resp);
      
            }
      
          });
      
                  
      
      } 
      
      function showlist2()
      
      {
      
      
      
        var org_nm = $('#org_nm').val();
      
        var loc = $('#loc').val();
      
        var year = $('#yearpicker').val();
      
        var emp = $('#emp_nm').val();
      
         var month = $('#monthpicker').val(); 
      
         

         var loc_type = $('#loc_type').val(); 
         
            var dept_id = $('#dept_id').val(); 

            $('#emp_nm').val('');
      
          $.ajax({
      
            url:"get_salary_details_2.php",
      
            data:{orgntn:org_nm,loc:loc,year:year,month:month,dept_id:dept_id,loc_type:loc_type},
      
            type:'POST',

            beforeSend: function() {
                        $('#suppdtls').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },
      
            success:function(response) {
      
                var resp = $.trim(response);                  
      
                $("#suppdtls").html(resp);
      
            }
      
          });
      } 
      

     
   </script>
   

   

      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h4 class="alert-success p-3">Manage Employee Salary</h4>
                  <div class="list_icon text-right mb-2">
                     <a href="mngempsalaryreport.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                  </div>
               </div>
            </div>
            <div class ="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     <div class="panel-heading">
                        <div class="form-row">
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <select name="org_nm" id="org_nm" class="form-control" onchange="showlist()">
                                    <option value="">--Select Organisation--</option>
                                    <?php 
                                       $sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
                                       
                                       while($rr = mysqli_fetch_object($sqll)){
                                       
                                         $ids = $rr->id;
                                       
                                         $organisation = $rr->organisation;
                                       
                                         ?>
                                    <option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option>
                                    <?php  
                                       } ?>      
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <select name="loc_type" class="form-control" id="loc_type" required onchange="showlist()">
                                       <option value="">--Select Location Type--</option>
                                        <option value="office">Office</option>  
                                        <option value="project">Project</option>  
                                     </select>
                                </div>
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12 ofcid">
                              <div class="form-group">
                                 <select name="loc" class="form-control" id="loc" onchange="showlist()">
                                    <option value="">---Select Location---</option>
                                    <?php $result = mysqli_query($con,"SELECT * FROM `hr_location` WHERE `status`='1' ORDER BY `lname`"); 
                                       while($fetch=mysqli_fetch_object($result))
                                       
                                        {?>
                                    <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->lname; ?></option>
                                    <?php  
                                       } ?>  
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 deptid">
                                    <select name="dept_id" class="form-control" id="dept_id" onchange="showlist()">
                                       <option value="">--Select Department--</option>
                                        <?php $resultdp = mysqli_query($con,"SELECT * FROM `hr_department` WHERE `status`='1' ORDER BY `dept_name`"); 
                                 while($fetchdp=mysqli_fetch_object($resultdp))
                                          {?>
                                           <option value="<?php echo $fetchdp->id; ?>"><?php echo $fetchdp->dept_name; ?></option><?php 
                      } ?>  
                                     </select>
                           </div>
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <select name="yearpicker" class="form-control" id="yearpicker" onchange="showlist()">
                                    <script type="text/javascript">
                                       for (i = new Date().getFullYear(); i > 2000; i--)
                                       
                                        {
                                       
                                         var selected ='';
                                       
                                         if(i===<?php echo $lastYear;?>){selected = "selected"}
                                       
                                          //$('#yearpicker').append($('<option />').val(i).html(i));
                                       
                                           $("#yearpicker").append($('<option '+selected+'></option>').val(i).html(i));
                                       
                                        }
                                       
                                    </script>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <select name="monthpicker" class="form-control" id="monthpicker" onchange="showlist()">
                                    <option value="01" <?php if($lastMonth=='01'){ echo "selected";}?>>January</option>
                                    <option value="02" <?php if($lastMonth=='02'){ echo "selected";}?>>February</option>
                                    <option value="03" <?php if($lastMonth=='03'){ echo "selected";}?>>March</option>
                                    <option value="04" <?php if($lastMonth=='04'){ echo "selected";}?>>April</option>
                                    <option value="05" <?php if($lastMonth=='05'){ echo "selected";}?>>May</option>
                                    <option value="06" <?php if($lastMonth=='06'){ echo "selected";}?>>June</option>
                                    <option value="07" <?php if($lastMonth=='07'){ echo "selected";}?>>July</option>
                                    <option value="08" <?php if($lastMonth=='08'){ echo "selected";}?>>August</option>
                                    <option value="09" <?php if($lastMonth=='09'){ echo "selected";}?>>September</option>
                                    <option value="10" <?php if($lastMonth=='10'){ echo "selected";}?>>October</option>
                                    <option value="11" <?php if($lastMonth=='11'){ echo "selected";}?>>November</option>
                                    <option value="12" <?php if($lastMonth=='12'){ echo "selected";}?>>December</option>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <input type="text" name="emp_nm" id="emp_nm" class="form-control" placeholder="Search by Employee Name" />
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="panel-body">
                        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>Employee Salary Sheet is Raised Successfully</i>"; } ?>
                        <form name="form" method="POST" class="forms-sample">
                           <div class="panel panel-info" id="suppdtls"></div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </section>
      </div>
      <!-- /#page-wrapper -->
   <?php require_once('../new_footer.php'); ?>



   

   