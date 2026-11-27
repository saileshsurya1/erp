<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
   ::Page Nomenclature::
   # Module Name: HR Module <Module name for which is it used>
   # Page Name: leave_rpt.php <self page name>
   # About Page: This page is used for fetching data according to organization and office/project.
   # Creation By: Smita Mishra <who created the page>
   # Creation Date: 2021-08-03<page creation date>approx.
   # Modification By: Smita Mishra <who recently modified this page>
   
   # Modification Date: 2021-08-19 <page modification date>
   # Linked Page(s): suryainternational_ofc.php<pages name that link with this page>
   
   # Database Tables: hr_employee_service_register, prj_organisation, mstr_emp<tables name that link with this page>
   
   -->
<?php require_once('../new_header.php'); ?>
<title>Manage Leave Report: Suryam Group</title>
<style>
   #abd:active {
   background: red !important;
   }
   #rdobtn{
   background-color: #1519971f;
   border-radius: 35px;
   text-align: center;
/*   width: 26%;*/
   box-shadow: 2px 1px 2px 1px;
   }  
   .yranimate {
   background-color: white;
   animation-name: example;
   animation-duration: 2s;
   }
   @keyframes example {
   from {background-color: lightgrey;}
   to {background-color: #ccc;}
   }
</style>
<script>
   if ( window.history.replaceState ) {
   
   window.history.replaceState( null, null, window.location.href );
   
   }
   
</script>      
<script>
   $(document).ready(function() { 
   
     startclock ();
   
   });
   
</script>
<script>
   /*$(window).on('beforeunload', function() {
   
      alert("hey");
   
     $(window).on('unload', function() {
   
      window.location.href = 'leave_rpt.php';
   
     });
   
     return 'Not an empty string';
   
   });*/
   
</script>
<script type="text/javascript">
   $(document).ready(function() {
   
      $("#lv").change(function () {
   
         document.getElementById("loctn").value='';
   
         //$("#slct1").prop('checked', false);
   
         $('input[id="slct1"]:checked').prop("checked", false);
   
         $('#show_data').html('');
   
         //alert("hi smit");
   
         if ($(this).val() !== "") {
   
            $("#showradiobtn").show();
   
            //$("#intrvw1").prop('checked', false);
   
         }
   
         else {
   
            $("#showradiobtn").hide();
   
            $("#ofcdiv").hide();
   
            $("#prjdiv").hide();
   
         }
   
      });
   
   });
   
</script>
<!--To fetch data organization wise by sending organization id as a data variable to the given URL @start-->
<script>
   $(document).ready(function() {
   
         //alert("hi");
   
      $("[id='slct1']").click(function(){
   
      var slctval = document.getElementById("lv").value;
   
      //alert(slctval);
   
      var loctn = document.getElementById("loctn").value;
   
            if(($(this).val() == "office") && (slctval != "") && (loctn == "")){
   
            $.ajax({
   
            url:"suryainternational_ofc.php",
   
            type:'GET',
   
            data:{"myData":slctval},
   
            success:function(data) {
   
              $('#show_data').html(data);
   
            }
   
            });
   
            }
   
            
   
      });
   
      });
   
</script>
<!--To fetch data organization wise by sending organization id as a data variable to the given URL @end-->
<!--To fetch data organization wise by sending organization id as a data variable to the given URL @start-->
<script>
   $(document).ready(function() {
   
   $("[id='loctn']").change(function(){
   
   //var type = document.getElementById("slct1").value;
   
   var type = $("input:radio[name='chkoption']:checked").val();
   
   var org = document.getElementById("lv").value;
   
   var loctnn = $(this).val();
   
         if((type == "office") && (org != "") && (loctnn != "")){    
   
         $.ajax({
   
         url:'locationwise_ofc.php',
   
         data:{type:type,loctnn:loctnn,org:org},
   
         type:'GET',
   
         success:function(data) {
   
           $('#show_data').html(data);
   
           //alert(data);
   
         }
   
         });
   
         }
   
   });
   
   });
   
</script>
<!--To fetch data organization wise by sending organization id as a data variable to the given URL @start-->
<script type="text/javascript">
   $(document).ready(function() {
   
     $("[id='slct1']").click(function(){
   
        var gtval = $("input:radio[name='chkoption']:checked").val();
   
        if(gtval == "office"){
   
           $("#ofcdiv").show();
   
           $("#prjdiv").hide();
   
        }else if(gtval == "project"){
   
         $("#ofcdiv").hide();
   
         $("#prjdiv").show();  
   
        }
   
      
   
     });
   
   });
   
</script>
<!-- checking radio btn after selecting loction once -->
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3" id="headr">Leave Management Report</h4>
         </div>
      </div>
      <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
               <div class="form-group">
                  <select name="lv" id="lv" class="form-control">
                     <option value="">--Select Organisation--</option>
                     <?php
                        $qry = mysqli_query($con, "SELECT * FROM prj_organisation WHERE `status`='1' AND `id` != 0 ");
                        while ($resu = mysqli_fetch_object($qry))
                           {
                     
                           echo '<option value="'. $resu->id .'">'. $resu->organisation .'</option> ';
                     
                           }
                        ?>
                  </select>
               </div>
            </div>
            <!--<div class="col-lg-4" style="padding-bottom:7px;display:none;" id="ofcdiv">
               <select name="loctn" id="loctn" class="form-control" style="border: 2px solid #ccc;border-radius: 12px;">
               
               <option value="">--Select Location--</option>
               
               <?php
                  $qry = mysqli_query($con, "SELECT * FROM hr_location WHERE `status`='1' AND id != '0' AND loc_type='office'");
                  
                  while ($resu = mysqli_fetch_object($qry))
                  
                        {
                  
                        echo '<option value="'. $resu->id .'">'. $resu->lname .'</option> ';
                  
                        }
                  ?>
               
               </select>
               
               </div>-->
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="display:none;" id="prjdiv">
               <div class="form-group">
                  <select name="loctn" id="loctn" class="form-control">
                     <option value="">--Select Location--</option>
                     <?php
                        $qry = mysqli_query($con, "SELECT * FROM hr_location WHERE `status`='1' AND id != '0' AND loc_type='project'");
                        
                        while ($resu = mysqli_fetch_object($qry))
                        
                              {
                        
                              echo '<option value="'. $resu->id .'">'. $resu->lname .'</option> ';
                              }
                        
                        ?>
                  </select>
               </div>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 yranimate" style="padding: 3px;border: 2px solid grey;box-shadow: 2px 2px 2px red;">   
               <b><i>YEAR:</i></b> 
               <?php
                  //in case if start year is april(financial year) else start year is january, else as entered
                  
                  if (date('m') > 3) {
                  
                     $year = date('Y')."-".(date('Y') +1);
                  
                  }
                  
                  else {
                  
                     $year = (date('Y')-1)."-".date('Y');
                  
                  }
                  
                  echo "<b>" .$year. "</b>"; // 2015-2016
                  
                  ?>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
               <form method="post" class="form-inline mt-1" action="leave_sheet_rpt_ofc.php"> 
                  <input type="submit" name="leave_report" value="Download" style="width:66%; height:30px; text-shadow:0 0 black;border-radius: 11px;background-color: #95acc1;"> 
               </form>
            </div>
         </div>
      </div>

      <div class="row">
         <div class="col-lg-12  mt-2" id="showradiobtn" style="display:none;">
            <div class="col-lg-3 col-md-3 col-sm-3 mb-2 mx-2" id='rdobtn'>
               <input type="radio" id="slct1" name="chkoption" value="office">
               <label for="office">From Office</label><br>
            </div>
            <div class="col-lg-3  col-md-3 col-sm-3 mb-2 mx-2" id='rdobtn'>
               <input type="radio" id="slct1" name="chkoption" value="project">
               <label for="project">From Project</label><br>
            </div>
         </div>
         <?php if(isset($msg)) { echo $msg; } ?>
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div id="show_data" ></div>
         </div>
      </div>
   </section>
</div>
<!-- /row ends here -->
<?php require_once('../new_footer.php'); ?>
