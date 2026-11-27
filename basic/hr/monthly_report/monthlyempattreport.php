<?php 
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    date_default_timezone_set("Asia/Kolkata");
    // include "attendance_function.php";
?>
<?php
    $currentMonth = date('n');
    $currentYear = date('Y');

    if($currentMonth == 01) {
        $lastMonth = 12;
        $lastYear = $currentYear - 1;
    }else {
        $lastMonth = $currentMonth -1;
        $lastYear = $currentYear;
    }

    if($lastMonth < 10) {
        $lastMonth = '0' . $lastMonth;
    }

    $lastDayOfMonth = date('t', $lastMonth);
    $lastDateOfPreviousMonth = $lastYear . '-' . $lastMonth . '-' . $lastDayOfMonth;
?>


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
      max-height: 287px;
      overflow: auto;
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
      /*Deenabandhu*/
      .dropdown-filter-dropdown {
      position:relative;
      display:inline-block;
      }
      .dropdown-filter-icon:hover {
      cursor:pointer;
      }
      .checkbox-container {
      max-height: 400px;
      overflow-y: scroll;
      }
      .dropdown-filter-content {
      display: none;
      position: absolute;
      background-color: #f9f9f9;
      min-width: 160px;
      box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
      z-index: 1;
      padding-bottom:5px;
      padding-top:5px;
      padding-right:5px;
      padding-left:5px;
      top: 26px;
      }
      .dropdown-filter-content div {
      margin-top:5px;
      margin-left:5px;
      margin-right:5px;
      margin-bottom:5px;
      }
      .dropdown-filter-content div.dropdown-filter-search {
      margin-bottom:10px;
      margin-top:10px;
      }
      .dropdown-filter-content div.dropdown-filter-sort {
      padding-top:5px;
      padding-bottom:5px;
      }
      .dropdown-filter-content div.dropdown-filter-sort:hover {
      background-color:#e1e5e7;
      cursor:pointer;
      }
      .dropdown-filter-content div.dropdown-filter-sort span {
      margin-right:5px;
      margin-left:5px;
      margin-top:5px;
      margin-bottom:5px;
      color:#000000;
      }
    .slt_field{
      border: 2px solid #ddd;
      background-color: #ddd;
      text-align:center;
    }
</style>
<script src="../../js/clock.js" type="text/javascript"></script>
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
    var Processed_by = $('#p_name').val();
    var ep_id = $('#EP_ID').val();
    var search_input_all = $('#search_input_all').val();

    $('#org').val(org_nm);
    $('#loc').val(ofc_id);
    $('#month').val(month);
    $('#year').val(year);


    // console.log('Loading dat :- '+org_nm+'---'+emp_type+'---'+year+'---'+month+'---'+ofc_id+'---'+dept_id);


    $.ajax({
        url:"get_att_details.php",
        data:{orgntn:org_nm,emptype:emp_type,year:year,month:month,ofcid:ofc_id,deptid:dept_id,Processed_by:Processed_by,ep_id:ep_id,search_input_all:search_input_all},
        type:'POST',
        success:function(response) {
            // console.log(response);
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
    var Processed_by = $('#p_name').val();
    var ep_id = $('#EP_ID').val();
    var search_input_all = $('#search_input_all').val();


    // var loaderVls = localStorage.getItem('loader');
    // if (loaderVls=='show') {
    //     $("#getAttDetailsAjax").html('<div id="loader"></div><div id="pageoverlay"></div>');
    //     localStorage.setItem('loader','');
    // }
    
    // $("#getAttDetailsAjax").html('<div id="loader"></div><div id="pageoverlay"></div>');



    console.log('Loading dat :- '+org_nm+'---'+emp_type+'---'+year+'---'+month+'---'+ofc_id+'---'+dept_id+'---'+getRows+'---'+num);

    $.ajax({
        url:"get_att_details_ajax.php",
        data:{orgntn:org_nm,emptype:emp_type,year:year,month:month,ofcid:ofc_id,deptid:dept_id,rows:getRows,num:num,Processed_by:Processed_by,ep_id:ep_id,search_input_all:search_input_all},
        type:'POST',
        beforeSend: function() {
            $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        },
        success:function(response) {
            console.log(response);
            // $("#getAttDetailsAjax").html(response);
            $('#'+tbodyId).html(response); //---Mandatory " $('#'+tbodyId).html() "
            var count_rows = $('#count_rows_'+num).val();
            $('#tabCountRow').text(count_rows);
            getTableEntriesVls(count_rows,getRows,num); //---Mandatory this function
        }
    });
}


</script>

<?php include("../../includes/loader.php"); ?>
    <div id="page-wrapper"> 
        <section class="top-sec animatePageIn" id="pageContent">
            <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                           <ul class="nav nav-tabs">
                               <li class="active"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true">All <span class="badge" id="tabCountRow"></span></a></li>
                           </ul>
                        </div>
                         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Monthly All Employee's Attendance List</h5>
                            
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                           <div class="list_icon text-right mr-1">
                                <input type="hidden" name="org" id="org"/>
                                <input type="hidden" name="loc" id="loc"/>
                                <input type="hidden" name="month" id="month"/>
                                <input type="hidden" name="year" id="year"/>
                              <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadPDFEmpReport()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                              <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadExcelEmpReport()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>
                            </div>
                        </div>
                     </div>
                     <div class="panel-body p-0">
                        <div class="tab-content">
                               <div class="panel-heading">
                                  <div class="row">
                                      <form class="" name="search" method="get" action="">
                                         <div class="form-row">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                              <div class="form-group mb-1">
                                                <select name="p_name" id="p_name" required class="form-control select2" onchange="showlist()">
                                                  <option value=''>---NAME---</option>
                                                    <?php
                                                      $sql1 = "SELECT * FROM `mstr_emp` x WHERE x.`status`='1' ORDER BY x.`fullname` ASC";
                                                      $res1 = mysqli_query($con, $sql1);

                                                      while ($row1 = mysqli_fetch_object($res1)) {
                                                          echo "<option value='" . $row1->id . "'>" . $row1->fullname . "</option>";
                                                      }
                                                    ?>
                                                </select> 
                                              </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                              <div class="form-group mb-1">
                                                  <select name="yearpicker" class="form-control select2" id="EP_ID" onchange="showlist()">
                                                    <option value=''>---EMP ID---</option>
                                                      <?php
                                                        $sql1 = "SELECT employee_id FROM hr_employee_service_register WHERE `employee_id` !='' ORDER BY id DESC";
                                                        $res1 = mysqli_query($con, $sql1);
                                                        while ($row1 = mysqli_fetch_object($res1)) {
                                                            echo "<option value='" . $row1->employee_id . "'>" . $row1->employee_id . "</option>";
                                                          }
                                                      ?>
                                                  </select> 
                                              </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                              <div class="form-group mb-1">
                                               <select name="org_nm" id="org_nm" class="form-control select2" onchange="showlist()">
                                                 <option value="">---ORGANISATION---</option>
                                                    <?php 
                                                        $sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
                                                        while($rr = mysqli_fetch_object($sqll)){
                                                            $ids = $rr->id;
                                                            $organisation = $rr->organisation;
                                                            ?><option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option><?php    
                                                        } ?>            
                                               </select>
                                              </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                              <div class="form-group mb-1">
                                                <select name="emp_type" class="form-control select2" id="emp_type" onchange="showlist()">
                                                  <option value="">---LOCATION TYPE---</option>
                                                  <option value="office">Office</option>  
                                                  <option value="project">Project</option>
                                                </select>
                                              </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                              <div class="form-group mb-1">
                                                 <select name="ofc_id" class="form-control select2" id="ofc_id" onchange="showlist()">
                                                   <option value="">---LOCATION---</option>
                                                        <?php $result = mysqli_query($con,"SELECT * FROM `hr_location` WHERE `status`='1' ORDER BY `lname`"); 
                                                           while($fetch=mysqli_fetch_object($result))
                                                        {?>
                                                           <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->lname; ?></option><?php 
                                                        } ?>    
                                                 </select>
                                              </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                              <div class="form-group mb-1">
                                                 <select name="dept_id" class="form-control select2" id="dept_id" onchange="showlist()">
                                                   <option value="">---DEPARTMENT---</option>
                                                    <?php $resultdp = mysqli_query($con,"SELECT * FROM `hr_department` WHERE `status`='1' ORDER BY `dept_name`"); 
                                                           while($fetchdp=mysqli_fetch_object($resultdp))
                                                        {?>
                                                           <option value="<?php echo $fetchdp->id; ?>"><?php echo $fetchdp->dept_name; ?></option><?php 
                                                        } ?>    
                                                 </select>
                                              </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12" >
                                              <div class="form-group mb-1 slt_field">
                                                 <select name="yearpicker" class="form-control select2" id="yearpicker" onchange="showlist()">
                                                     <script type="text/javascript">
                                                        for (i = new Date().getFullYear(); i > 2000; i--)
                                                        {
                                                           var selected ='';
                                                            if(i===<?php echo $lastYear;?>){selected = "selected"}
                                                            //   $("#yearpicker").append($('<option '+selected+'></option>').val(i).html(i));

                                                            document.write('<option '+selected+' value="'+i+'">'+i+'</option>');

                                                        }
                                                      </script>
                                                 </select>
                                              </div>
                                             </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                              <div class="form-group mb-1 slt_field">         
                                                <select name="monthpicker" class="form-control select2" id="monthpicker" onchange="showlist()">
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
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="input-group mb-1 custom-search-form">
                                                  <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="showlist();">
                                                  <span class="input-group-btn">
                                                    <button class="btn btn-primary" type="button">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                  </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-6 col-xs-12">
                                              <div class="pull-right">
                                                 <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                 <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                  <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                              </span>
                                              <div class="table_column_filter">
                                                  <div class="toggles">
                                                      <label>
                                                          <input type="checkbox" value="all" >
                                                          <span>All</span>
                                                      </label>
                                                    </div>
                                                 </div>
                                              </div>
                                            </div>
                                         </div>
                                      </form>
                                   </div>
                               </div>

                    <!-- Table -->
                            <!-- <div class="panel panel-info" id="suppdtls"></div> -->
                            <div class="panel panel-info" id="suppdtls"></div>
                        </div>
                     </div>
                  </div>
             </div>
           </div>
           
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
  $(document).ready(function() { 
       startclock();
       showlist();
   })
</script>

<script type="text/javascript" src="pagination_fn.js"></script>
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
      var org_nm = $('#org_nm').val();
      var emp_type = $('#emp_type').val();
      var ofc_id = $('#ofc_id').val(); 
      var dept_id = $('#dept_id').val();
      var year = $('#yearpicker').val();
      var emp = $('#emp_nm').val();
      var month = $('#monthpicker').val();
      var Processed_by = $('#p_name').val();
      var ep_id = $('#EP_ID').val();
      var search_input_all = $('#search_input_all').val();
      window.location.href="monthly_all_download_excel.php?year="+year+"&emptype="+emp_type+"&month="+month+"&orgntn="+org_nm+"&ofcid="+ofc_id+"&deptid="+dept_id+"&Processed_by="+Processed_by+"&ep_id="+ep_id+"&search_input_all="+search_input_all;
  }

  function downloadPDFEmpReport(){
      var org_nm = $('#org_nm').val();
      var emp_type = $('#emp_type').val();
      var ofc_id = $('#ofc_id').val(); 
      var dept_id = $('#dept_id').val();
      var year = $('#yearpicker').val();
      var emp = $('#emp_nm').val();
      var month = $('#monthpicker').val();
      var Processed_by = $('#p_name').val();
      var ep_id = $('#EP_ID').val();
      var search_input_all = $('#search_input_all').val();
      window.location.href="monthly_all_download_pdf.php?year="+year+"&emptype="+emp_type+"&month="+month+"&orgntn="+org_nm+"&ofcid="+ofc_id+"&deptid="+dept_id+"&Processed_by="+Processed_by+"&ep_id="+ep_id+"&search_input_all="+search_input_all;
  }


</script>









