<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
include('../../workflownotif.php');
?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module
   # Page Name: addfoodexpns.php
   # About Page: This page is used for submitting food expense.
           
   # Creation By: Kalyani Priyadarsini
   # Creation Date: 19/01/2023
   
   
   # Linked Page(s): 
   # Database Tables: 
   
   -->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php echo "Add Food Expense"; ?> : Suryam Group</title>
   

      <!-- Bootstrap Core CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
       <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
<!-- Custom CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">

      <!-- Custom Fonts -->
      <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->
      <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

      <!-- Sweet alert -->
      <link rel='stylesheet' href='https://cdn.rawgit.com/t4t5/sweetalert/v0.2.0/lib/sweet-alert.css'>
    <script src='https://cdn.rawgit.com/t4t5/sweetalert/v0.2.0/lib/sweet-alert.min.js'></script>
      <!-- Sweet alert -->

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.2/css/bootstrap-select.min.css">
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.2/js/bootstrap-select.min.js"></script>
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      
      <script>
        function showempdropdown(){
          var org = $("#organization").val();
          var location = $("#location").val();
          $.ajax({
            url:"ajx_food_emp_dropdown.php",
            data:{org:org,location:location},
            method:"POST",
            dataType:"json",
            success:function(response) {
               
              var dropdown = '';
              dropdown += ('<option value="all" selected>All</option>');
              $('#allchk').prop('checked', true);
              $('input[id*=allchkbtn_]').prop('checked', true);
            $.each(response, function (i, value) {
                
                dropdown += ('<option value="' + value.id + '">' + value.name + '</option>');

            });
            $("#emp_name").html(dropdown).selectpicker('refresh');
            // $("#emp_name").html("");
            // $("#emp_name").append(dropdown);
             

             
            }
            });

        }
       
         function showPayReqForms()
         {
          var org = $("#organization").val();
          var location = $("#location").val();
          if (org != '' && location !='') {
            $.ajax({
            url:"ajx_food_emp_detls.php",
            data:{org:org,location:location},
            method:"POST",
            // dataType:"json",
            success:function(response) {
           
                $("#showForm").removeClass("hide");
                $("#tbodydata").html("");
                $('#tbodydata').append(response);
           
             
          
              
            }
            });
        
         }
               }
             
              
         $(document).ready(function(){
            
         //    $("#location").change(function (){
         //       showPayReqForms();
         //       showempdropdown();
         //  });
         //    $("#organization").change(function (){
         //    showPayReqForms();
         //    showempdropdown();
         //  });
         });
           
      </script>
    
      <script type="text/javascript">
         $(document).ready(function(){
          // showPayReqForms();
          // showempdropdown();
            });
      </script>
     <script> 
     $(document).ready(function(){
      $('#allchk').click(function () {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });

    $("[id*=allchkbtn_]").change(function () {
        if ($('input[id*=allchkbtn_][type=checkbox]:checked').length == $('input[id*=allchkbtn_][type=checkbox]').length) {
            $('#allchk').prop('checked', true);
        } else {
            $('#allchk').prop('checked', false);
        }
    });
   });

</script>  
      <!-- End of form fetching according to the dropdown selection -->
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
          <section class="top-sec">
              <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h3 class="page-header alert-success p-3 mb-2 text-center fw-bolder text-uppercase" style="color: #900c09;"><?php  echo "Add Food Expense Rate";?></h3>
                 </div>
                 <div class="col-lg-12 col-md-12 col-sm-12">
                  <div class="text-right">
                    <button onClick="<?php if(isset($msg)) { echo 'javascript:history.go(-2)';} else{ echo 'javascript:history.go(-1)';}?>" class="btn btn-warning fw-bolder">Back</button>
                  </div>
                 </div>
              </div>


              <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                     <div id="response"></div>  
                     <form name="form" method="post" class="forms-sample" id="submit_form">
                        <?php 
                        $dte  = date('Y-m-d'); 
                        ?>
                        <input type="hidden" name="created_by" id="created_by" value="<?php echo $_SESSION['ERP_SESS_ID'];?>">
                        <input type="hidden" name="created_date" id="created_date" value="<?php echo $dte;?>">
                        <fieldset>
                           <legend>
                              <h5 class="fw-bolder text-danger">Details:</h5>
                              <?php if (!isset($_GET['id'])) { ?>
                                <span style="font-size: 11px; font-weight: bolder; color: #8e7038;">*Store food expense details</span>
                              <?php } ?>
                           </legend>
                           <div class="row">
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="empcode">Organization</label>
                                  
                                   <select class="form-control" name="organization" id="organization" onchange="showPayReqForms()">
                                      
                                      <option value="">--- Select Organization ---</option>
                                      <?php
                                       $eqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status` = '1'");
                                       while ($fdeptnm = mysqli_fetch_object($eqr))
                                         {
                                              echo '<option value="'. $fdeptnm->id .'">'. $fdeptnm->organisation .'</option> ';
                                          }
                                       ?>
                                     
                                   </select>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="payreqdt">Location</label>
                                    <select class="form-control" name="location" id="location" onchange="showPayReqForms();showempdropdown();">
                                      
                                       <option value="">--- Select Location ---</option>
                                       <?php
                                       $dept_qry =mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'");
                                       while ($dept_ftch = mysqli_fetch_object($dept_qry))
                                       {
                                            echo '<option value="'. $dept_ftch->id .'">'. $dept_ftch->lname .'</option> ';
                                        }


?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="reqby">Name</label>
                                    <select class="form-control selectpicker" name="emp_name" multiple  id="emp_name">
                                      
                                      <option value="">--- Select Name ---</option>
                                   
                                     
                                   </select>
                                 </div>
                              </div>
                              
                             
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="payreqfor">Applicable From</label>
                                    <input type="date" name="from_date" data-role="from_date" class="form-control" id="from_date" >
                                    
                                 </div>
                                
                              </div>
                             
                                    </div>
                              <!-- <div class="row">
                                 
                              </div> -->
                           <div id="showForm" class="table-responsive hide">
                              <table class="table  table-bordered table-condensed">
                                <thead>
                                 <tr class="bg-primary">
                                 <th class="text-center">All
                                 <input type="checkbox" name="allchk" id="allchk" value="All" >
                                 </th>
                                 <th class="text-center">Slno</th>
                                 <th class="text-center">Name</th>
                                 <th class="text-center">Designation</th>
                                 <th class="text-center">Organization</th>
                                 <th class="text-center">Location</th>
                                 <th class="text-center">Previous Rate</th> 
                                 <th class="text-center">Rate/day</th>
                                 <th class="text-center">Applicable from</th>
                                  </tr>
                                </thead>
                                <tbody id="tbodydata">
                                  
                                </tbody>
                              </table>
                            </div>
                           <div class="row">
                              <div class="col-lg-12">
                                 <div class="form-group">
                                    <input type="button" name="paysbmt" id="paysbmt" value="ADD" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
                                 </div>
                              </div>
                           </div>
                        </fieldset>
                     </form>
                     <!-- //Body Ends Here -->
                 </div>
              </div>
          </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
    
      <!-- Metis Menu Plugin JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script> 
      
      <script>  
      
 $(document).ready(function(){  
      $('#paysbmt').click(function(){
         var org = $('#organization').val();
         var location = $('#location').val();
         var from_date = $('#from_date').val();
         var allchkbtnCount = document.querySelectorAll('input[name="allchkbtn[]"]:checked').length;
         if(org =='') {
               $("#foodexpmsg").html("! Please Select Organization");
               $("#errorfoodexp").show().delay(2000).fadeOut();
               $('#organization-selectized').css("border","1px solid #ec1313");
               $('#org').focus();
               return false;
             }else if(location ==''){
               $("#foodexpmsg").html("! Please Select Location");
               $("#errorfoodexp").show().delay(2000).fadeOut();
                $('#location').css("border","1px solid #ec1313");
               $('#location').focus();
               return false;
             }else if(from_date ==''){
               $("#foodexpmsg").html("! Please Select Applicable date");
               $("#errorfoodexp").show().delay(2000).fadeOut();
                $('#from_date').css("border","1px solid #ec1313");
               $('#from_date').focus();
               return false;
             }else{
               if (allchkbtnCount > 0) {
                  $.ajax({ 
                     url:"food_expns_rate_insert.php",
                     method:"POST", 
                     data:$('#submit_form').serialize(), 
                     success:function(data){ 
                        // showPayReqForms();    
                        swal("Data inserted successfully");
                        if (data == 1) {
                           window.location.href = 'mngfoodexpense.php';
                           // $("#tbodydata").html("");
                           // showPayReqForms(); 
                        }
                        // $.ajax({
                        //    url:"ajx_food_emp_detls.php",
                        //    method:"POST",
                        //    data:$('#submit_form').serialize(),
                        //    dataType:"json",
                        //    success:function(response) {
                        //       $("#showForm").removeClass("hide");
                        //       showPayReqForms();                    


                        //    }
                        // });
                     }
               }); 
               } else {
                  alert("Please check atleast 1 record.");
                  return false;
               }
             }
        
          
         
      });  
 });  
 
$(document).on("change", "input[name='allchkbtn[]']", function(){
    var currentRow = $(this).closest("tr");
    var checkbox = $(this);
    var rate = currentRow.find("input[name='current_rate[]']");
    var date = currentRow.find("input[name='applicable_date[]']");
    if(checkbox.is(":checked")){
      checkbox.prop("checked", true);
      // rate.val("");
    }else{
      checkbox.prop("checked", false);
      // rate.val("");
      // date.val("");
    }
});
 </script>  
 <script>
   // When selected from applicable-date all date will be changed accordingly
   document.querySelector('[data-role~=from_date]').addEventListener(
    'input',
    (e) => {
      document
        .querySelectorAll('[data-role~=applicable_date]:enabled')
        .forEach(
          (input) => {
            input.value = e.currentTarget.value;
          }
        )
      ;
    }
  )
;
 </script>
 <script type="text/javascript">
  $(document).ready(function () {
      $('#organization').selectize({
          sortField: 'text'
      });
      $('#location').selectize({
          sortField: 'text'
      });
      // $('#emp_name').selectize({
      //     sortField: 'text'
      // });




  });
//   Check as per the employee name from the dropdown the particular employee will be checked
  $("#emp_name").on("change", function() {
   debugger;
  var selected_emp = $(this).val();
  
  // loop through all the checkboxes
  $("input[name='allchkbtn[]']").each(function() {
    // get the value of the hidden emp_id field
    var emp_id = $(this).val();
    
    if ($.inArray("all", selected_emp)!== -1 || $.inArray(emp_id, selected_emp)!== -1) {
      // check the checkbox
      $(this).prop("checked", true);
      $(this).closest("tr").find("input[name='current_rate[]']").attr('disabled', !this.checked);
      $(this).closest("tr").find("input[name='applicable_date[]']").attr('disabled', !this.checked);
    } else {
      // uncheck the checkbox
      $(this).prop("checked", false);
      $(this).closest("tr").find("input[name='current_rate[]']").attr('disabled');
      $(this).closest("tr").find("input[name='applicable_date[]']").attr('disabled');
    }
  });
});

// $("#emp_name").on("change", function() {
//   var selected_emp = $(this).val();
//   // loop through all the checkboxes
//   $("input[name='allchkbtn[]']").each(function() {
//     // get the value of the hidden emp_id field
//     var emp_id = $(this).closest("tr").find("input[name='emp_id[]']").val();
//     if (selected_emp == "all" || selected_emp == emp_id) {
//       // check the checkbox
//       $(this).closest("tr").show();
//     } else {
//       // uncheck the checkbox
//       $(this).closest("tr").hide();
//     }
//   });
// });

</script>
   </body>
</html>