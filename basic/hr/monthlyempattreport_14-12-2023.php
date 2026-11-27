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

$lastDayOfMonth = date('t', $lastMonth);

$lastDateOfPreviousMonth = $lastYear . '-' . $lastMonth . '-' . $lastDayOfMonth;
/*======================================================================================
# Module Name: HR Module
# Page Name: monthlyempattreport.php
# About Page: This page is used for attendance Report of all employee.
# Creation By: Sradha Suman Behera
# Creation Date: 23-05-2023
# Modification By: 
# Modification Date: 
# Linked Page(s): 
======================================================================================*/

?>



<?php require_once '../new_header.php' ?>
<style type="text/css">
   .toggles {
        display: flex;
        flex-direction: column;
        position: absolute;
        background: #efefef;
        min-width: 200px;
        padding: 10px 20px;
        border-radius: 10px;
        right: 0;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
    }
    .table_column_filter{
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
        position: absolute;
        z-index: 9999;
        display: none;
    }
  .table_column_filter.open{
        display:block;
    }

    /* #listing_tableID th,
    #listing_tableID td {
        display: none;
    } */

    #listing_tableID th.actv,
    #listing_tableID td.actv {
        display: table-cell;
    }
    /**.table_column_filter */
    .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
    }
    .table_column_filter .toggles span {
      font-size: 12px;
    }
</style>

<!-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script> -->


<script src="../js/clock.js" type="text/javascript"></script>
<script> 
function showlist()
{ 
    localStorage.setItem('loader','show');

    // $("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');
    var org_nm = $('#org_nm').val();
    var emp_type = $('#emp_type').val();
    var ofc_id = $('#ofc_id').val(); 
    var dept_id = $('#dept_id').val();
    var year = $('#yearpicker').val();
    var emp = $('#emp_nm').val();
    var month = $('#monthpicker').val();

    $('#org').val(org_nm);
    $('#loc').val(ofc_id);
    $('#month').val(month);
    $('#year').val(year);


    $.ajax({
        url:"get_att_details.php",
        data:{orgntn:org_nm,emptype:emp_type,year:year,month:month,ofcid:ofc_id,deptid:dept_id},
        type:'POST',
        success:function(response) {
            var resp = $.trim(response);
            $("#suppdtls").html(resp);
            addPageVls();
            divAdd(); // Add Elements
            getDataWithSelectEntries(0, 10);
        }
    });
} 
function fullscreen()
{
    $('.sidebar').hide();
    $('#page-wrapper').css("margin-left","0px");
    $('#maxim').hide();
    $('#minim').show();
} 
function miniscreen()
{
    $('.sidebar').show();
    $('#page-wrapper').css("margin-left","200px");
    $('#minim').hide();
    $('#maxim').show();
} 

function get_att_details_with_ajax(n){
    var pageVls = localStorage.getItem('pageVls'); //---Mandatory
    var tbodyId = localStorage.getItem(pageVls+'_tbodyId_'+n); //---Mandatory
    var num = localStorage.getItem(pageVls+'_nums_'+n); //---Mandatory
    var getRows = $('#getRowsList'+num).val(); //---Mandatory
    var getRowsSearch = $('#getRowsListSearch'+num).val(); //---Mandatory

    var org_nm = $('#org_nm').val();
    var emp_type = $('#emp_type').val();
    var ofc_id = $('#ofc_id').val(); 
    var dept_id = $('#dept_id').val();
    var year = $('#yearpicker').val();
    var emp = $('#emp_nm').val();
    var month = $('#monthpicker').val();


    // var loaderVls = localStorage.getItem('loader');
    // if (loaderVls=='show') {
    //     $("#getAttDetailsAjax").html('<div id="loader"></div><div id="pageoverlay"></div>');
    //     localStorage.setItem('loader','');
    // }
    
    $("#getAttDetailsAjax").html('<div id="loader"></div><div id="pageoverlay"></div>');

    $.ajax({
        url:"get_att_details_ajax.php",
        data:{orgntn:org_nm,emptype:emp_type,year:year,month:month,ofcid:ofc_id,deptid:dept_id,rows:getRows,num:num},
        type:'POST',
        success:function(response) {
            // $("#getAttDetailsAjax").html(response);
            $('#'+tbodyId).html(response); //---Mandatory " $('#'+tbodyId).html() "
            var count_rows = $('#count_rows_'+num).val();
            getTableEntriesVls(count_rows,getRows,num); //---Mandatory this function
        }
    });
}


</script>
<?php include("../includes/loader.php"); ?>
    <div id="page-wrapper"> 
        <section class="top-sec animatePageIn" id="pageContent">
            <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                           <!-- <ul class="nav nav-tabs">
                              <li class="active"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true">Request</a></li>
                              <li class=""><a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false">Revise</a></li>
                              <li class=""><a href="#tab-info-3" data-toggle="tab" aria-expanded="false">Approval</a></li>
                              <li class=""><a href="#tab-info-4" data-toggle="tab" aria-expanded="false">Price list</a></li>
                           </ul> -->
                        </div>
                         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Monthly Employee Attendance</h5>
                            <!-- <marquee><p class="mb-0 text-danger">Report Page Design Report Page Design</p></marquee> -->
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                           <div class="list_icon text-right mr-1">
                                    <input type="hidden" name="org" id="org"/>
                                    <input type="hidden" name="loc" id="loc"/>
                                    <input type="hidden" name="month" id="month"/>
                                    <input type="hidden" name="year" id="year"/>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a href="#" onclick="downloadExcelEmpReport()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="#" onclick="javascript:history.go(-1);"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                     </div>
                     <div class="panel-body p-0">
                        <div class="tab-content">
                               <div class="panel-heading">
                                  <div class="row">
                                      <form class="" name="search" method="get" action="">
                                           <div class="form-row">
                                             <div class="row" style="padding-left: 7px;">
                                                <div class="col-lg-2">
                                                   <select name="org_nm" id="org_nm" class="form-control" onchange="showlist()">
                                                     <option value="">--Select Organisation--</option>
                                                        <?php 
                                                            $sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
                                                            while($rr = mysqli_fetch_object($sqll)){
                                                                $ids = $rr->id;
                                                                $organisation = $rr->organisation;
                                                                ?><option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option><?php    
                                                            } ?>            
                                                                    
                                                   </select>
                                                </div>
                                                <!--<div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                                    <select name="loc" class="form-control" id="loc" onchange="showlist()">
                                                       <option value="">---Select Location---</option>
                                                            <?php $result = mysqli_query($con,"SELECT * FROM `hr_location` WHERE `status`='1' ORDER BY `lname`"); 
                                                               while($fetch=mysqli_fetch_object($result))
                                                            {?>
                                                               <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->lname; ?></option><?php 
                                                            } ?>    
                                                     </select>
                                                </div>-->
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                                    <select name="emp_type" class="form-control" id="emp_type" onchange="showlist()">
                                                       <option value="">--Select Employee Type--</option>
                                                        <option value="office">Office</option>  
                                                        <option value="project">Project</option>    
                                                     </select>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                                    <select name="ofc_id" class="form-control" id="ofc_id" onchange="showlist()">
                                                       <option value="">--Select Office Location--</option>
                                                            <?php $result = mysqli_query($con,"SELECT * FROM `hr_location` WHERE `status`='1' ORDER BY `lname`"); 
                                                               while($fetch=mysqli_fetch_object($result))
                                                            {?>
                                                               <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->lname; ?></option><?php 
                                                            } ?>    
                                                     </select>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                                    <select name="dept_id" class="form-control" id="dept_id" onchange="showlist()">
                                                       <option value="">--Select Department--</option>
                                                        <?php $resultdp = mysqli_query($con,"SELECT * FROM `hr_department` WHERE `status`='1' ORDER BY `dept_name`"); 
                                                               while($fetchdp=mysqli_fetch_object($resultdp))
                                                            {?>
                                                               <option value="<?php echo $fetchdp->id; ?>"><?php echo $fetchdp->dept_name; ?></option><?php 
                                                            } ?>    
                                                     </select>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                                     <select name="yearpicker" class="form-control" id="yearpicker" onchange="showlist()">
                                                         <script type="text/javascript">
                                                            for (i = new Date().getFullYear(); i > 2000; i--)
                                                            {
                                                               var selected ='';
                                                                if(i===<?php echo $lastYear;?>){selected = "selected"}
                                                                  $("#yearpicker").append($('<option '+selected+'></option>').val(i).html(i));
                                                            }
                                                          </script>
                                                     </select>

                                                 </div>
                                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                                              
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
                                                  <div class="col-lg-2">
                                            
                                                      <input type="text" name="emp_nm" id="emp_nm" class="form-control" placeholder="Search by Employee Name" />
                                                  </div>
                                            </div><br/><br/><br/>
                                           </div>
                                      </form>
                                   </div>
                               </div>

                    <!-- Table -->
                            <!-- <div class="panel panel-info" id="suppdtls"></div> -->
                            <div class="panel panel-info" id="suppdtls"></div>
                    <!-- Table -->
                           <div class="tab-pane fade" id="listing_reqtab2"></div>
                           <div class="tab-pane fade" id="tab-info-3"></div>
                           <div class="tab-pane fade" id="tab-info-4"></div>
                        </div>
                     </div>
                  </div>
             </div>
           </div>
           
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>

<script>
          $(document).ready(function() { 
               startclock();
               showlist();
           })
        </script>


<script src="../js/metisMenu.min.js"></script>
<!-- Custom Theme JavaScript -->
<script src="../js/startmin.js"></script>


<script>
$(function () {
   $('[data-toggle="tooltip"]').tooltip()
});


// Table column filter dynamic 
$(document).ready(function () {
  //GET ALL COLUMN NAMES
  let th = $('#listing_tableID th').map(function () {
      return $(this).text();
  }).get();
  // APPEND COLUMN NAMES TO FILTER
  $('.table_column_filter .toggles').append(
      $.map(th, function (ele) {
          return `<label>
                      <input type="checkbox" value="${ele}">
                      <span>${ele}</span>
                  </label>`;
      }).join('')
  );
  // CHECK ALL CHECKBOXES WHEN PAGE LOAD
  $('.table_column_filter .toggles :checkbox').prop('checked', true);

  let $form = $('.table_column_filter .toggles :checkbox');
  function toggleColumn(event) {
    let value = event.target.value;
    let status = event.target.checked;
    // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
    if (value == 'all') {
      if (status){
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
      } else {
        $('#listing_tableID td, #listing_tableID th').hide();
        $('.table_column_filter .toggles :checkbox').prop('checked', false);
      }
      $('#listing_tableID td, #listing_tableID th').toggle(status);
    } else {
      $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
    }
  }
  $form.on('change', toggleColumn);
});

$(".table_filtericon").click("on", function(){
    $(".table_column_filter").toggleClass("open");
});
</script>


<script type="text/javascript" src="js_function/pagination_fn.js"></script>
<script>
function addPageVls(){
    localStorage.setItem('pageVls','empAttRpt'); // only change the value of the "pageVls" key.
}
function allFinalFn(funNum){
    get_att_details_with_ajax(funNum);
    // Add data fetching ajax function in this allFinalFn(funNum) function, like this manageBonusBodyFn(funNum).
}
</script>


<script type="text/javascript">
function downloadExcelEmpReport(){
    var orgntn = $('#org').val();
    var loc = $('#loc').val();
    var month = $('#month').val();
    var year = $('#year').val(); //downloadExcelEmpAttReport
    window.location.href="all_download_csv_report.php?orgntn="+orgntn+"&loc="+loc+"&month="+month+"&year="+year;

}


</script>








