<?php require_once('../config.php'); ?>
<?php require_once('../auth.php'); ?>

<?php require_once('../new_header.php'); ?>


      <script>    
         function showlist()
         {
         $("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');
           var org_nm = $('#org_nm').val();
           var loc = $('#loc').val();
           
           var emp = $('#emp_nm').val();
             
            $('#emp_nm').val('');
             $.ajax({
               url:"get_salary_breakup_details.php",
               data:{orgntn:org_nm,loc:loc},
               type:'POST',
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
                     <h4 class="alert-success p-3">Manage Employee Salary Breakup Report</h4>
                  </div>
               </div>
               <div class ="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <div class="row">
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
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
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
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
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                  <input type="text" name="emp_nm" id="emp_nm" class="form-control" placeholder="Search by Employee Name" />
                                 </div>
                              </div>
                              <!-- /.col-lg-12 -->
                           </div>
                        </div>
                        <div class="panel-body">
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
