<?php require_once('../auth.php'); ?>


<?php require_once('../new_header.php');
function convertDateFormat($inputDate)
   {
       $dateArray = explode('/', $inputDate);
   
       $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
       return $result;
   }

if(isset($_POST['adddetails']))
{

   $shifts = array();
    date_default_timezone_set('Asia/Kolkata');
    $l_id = $_POST['loc'];  
     

     $pdate = convertDateFormat($_POST['pdate']);
     $month = date('m', strtotime($pdate));
     $year = date('Y', strtotime($pdate));
     $total_sum_duty = $_POST['total_sum_duty'];
     $total_sum_overtime = $_POST['total_sum_overtime'];

     $totl_emp = count($_REQUEST['choose_emp']);

     

    foreach($_REQUEST['choose_emp'] as $key => $value){   
        
     $mstr_emp_id = $_REQUEST['mstr_emp_id'][$value];     
     
    $duty_no = $_REQUEST['duty_no'][$key];
     $over_time = $_REQUEST['over_time'][$key];
     $total_time = $_REQUEST['totl_time'][$value];
     $shift = $_REQUEST['shift'][$key];
     $created_by = $_SESSION['ERP_SESS_ID'];
     $created_on = date('Y-m-d h:i:s');
     $hamd_req_id = date("Ymdhis");

     $shifts[] = $_REQUEST['shift'][$key];
     
      $query = "INSERT INTO `hr_mnuf_attendance_report`( `unique_id`,`mstr_id`, `l_id`, `pdate`, `duty_no`, `over_time`, `total_time`,`shift`, `created_on`, `updated_on`, `status`) VALUES ('$hamd_req_id','$mstr_emp_id','$l_id','$pdate','$duty_no','$over_time','$total_time','$shift','$created_on','','1')";

     $insqry= mysqli_query($con, $query);
     $lst_id = mysqli_insert_id($con);

     
   
    }//ending of foreach loop.exit

    $shifts = array_unique($shifts);

    $all_shift = implode(',', $shifts);
     $query2 = "INSERT INTO `hr_mnuf_attendance_processing`(`l_id`, `fdate`, `fyear`, `fmonth`, `unique_id`, `duty_no`, `over_time`, `shift`, `no_emp`, `created_on`, `created_by`, `status`,`status_action`) VALUES ('$l_id','$pdate','$year','$month','$hamd_req_id','$total_sum_duty','$total_sum_overtime','$all_shift','$totl_emp','$created_on','$created_by','1','2')";
         
         $insqry2= mysqli_query($con, $query2);
    echo mysqli_error($con);
    if($insqry2){
         echo "<script>window.location.href='mng_emp_attendance.php';</script>";
    }
         
}//ending of if clause.
$last_date = date('Y-m-d');
$d1 = new \DateTimeImmutable($last_date, new \DateTimeZone('UTC')); 
                        $firstDay = $d1->modify('first day of previous month');
                        $year1 = $firstDay->format('Y');
                        $month1 = $firstDay->format('m');

                        $currmont1 = $year1.'-'.$month1; ?>
<title>Calculate Employee Attendance Sheet: Suryam Group</title>

      
<script>
   $(document).ready(function(){ 
                 showlist(); 
                 /*let date = new Date();

        var year = date.getFullYear();
      
       
      
         var month = date.getMonth() + 1; 

         var day = date.getDate();
         var curMonth = day+'/'+month+'/'+year;
                 $('#id_0').val(curMonth);*/
    /* $('#id_0').on('dp.change', function(e){  var formatedValue = e.date.format('DD/MM/YYYY');
      //var formatedValue =  e.date()+'/'+e.getMonth()+'/'+e.getFullYear(); 
      showlist(formatedValue);   });*/
                 
             });

   </script>

   <script>    
      function showlist(e)
      
      {
      
      
      
        
      
        var loc = $('#loc').val();
      
        //var dt = $('#id_2').val();
       


       // let date = new Date(dt);
         let date = new Date();

        var year = date.getFullYear();
      
        var emp = $('#emp_nm').val();
      
         var month = date.getMonth() + 1; 

         var day = date.getDate();



/*if(e==''){
         var curMonth = day+'/'+month+'/'+year;
   
         
         } else{
    var curMonth = e; 
    
}*/
         
var curMonth = $('#id_0').val();
         

            $('#emp_nm').val(''); 
     $.ajax({
      
            url:"get_attendance_details.php",
      
            data:{loc:loc,year:year,month:month,date:curMonth},
      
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
      
      /*function showlist1()
      
      {
      
      
      
        
      
        var loc = $('#loc').val();
      
        
      
        var emp = $('#emp_nm').val();
      
        var dt = $('#id_2').val();
       

        let date = new Date(dt);

        var year = date.getFullYear();
      
        
      
         var month = date.getMonth() + 1; 
      
         
         var curMonth = $('#id_0').val();
         
            $('#emp_nm').val('');
      
          $.ajax({
      
            url:"get_attendance_details.php",
      
            data:{loc:loc,year:year,month:month,date:curMonth},
      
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
      
      
      
        
      
        var loc = $('#loc').val();
      
        
      
        var emp = $('#emp_nm').val();
      
        var dt = $('#id_0').val();
       

        let date = new Date(dt);

        var year = date.getFullYear();
      
        var emp = $('#emp_nm').val();
      
         var month = date.getMonth() + 1; 
         //var curMonth = $('#id_0').val();

            $('#emp_nm').val('');
      
          $.ajax({
      
            url:"get_attendance_details.php",
      
            data:{loc:loc,year:year,month:month,date:dt},
      
            type:'POST',

            beforeSend: function() {
                        $('#suppdtls').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },
      
            success:function(response) {
      
                var resp = $.trim(response);                  
      
                $("#suppdtls").html(resp);
      
            }
      
          });
      } */
      

     
   </script>
   

   

      <div id="page-wrapper">
         <section class="top-sec">
            
            <div class ="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                              
                             </div>
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                             <h5 class="fw-bolder m-0 pt-1 text-center">Attendance Calculation Sheet</h5>

                             </div>
                             <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                              
                                 
                             
                                <div class="list_icon text-right mr-1">
                                   
                                          <a class="border-0 btn btn-social-icon" href="#" onclick="location.href = document.referrer; return false;"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                                          </div>                                    
                                </div>
                                
                             </div>
                          <div class="panel-body p-0">
                  
                     <div class="panel-heading">
                               
                  
                        <div class="form-row">
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12 ofcid">
                              <div class="form-group">
                                 <select name="loc" class="form-control" id="loc">
                                    <option value="">---Select Location---</option>
                                    <?php $result = mysqli_query($con,"SELECT * FROM `hr_location` WHERE `status`='1' AND `loc_type` = 'fact' ORDER BY `lname`"); 
                                       while($fetch=mysqli_fetch_object($result))
                                       
                                        {?>
                                    <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->lname; ?></option>
                                    <?php  
                                       } ?>  
                                 </select>
                              </div>
                           </div>
                           <!--<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                 <div class="input-group">
                                    <input type="text" name="fdate" class="form-control" id="id_2" value="<?php echo $currmont1;?>" placeholder="Date From">
                                    <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                 </div> 
                              </div>
                           </div>-->
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                 <div class="input-group">
                                    <input type="text" name="fdate" class="form-control" id="id_0" value="<?php echo date('d/m/Y');?>" placeholder="Date From">
                                    <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                 </div> 
                              </div>
                           </div>
                           <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                              <div class="text-center">
                                 <input type="button" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="showlist(e='')">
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



   

   