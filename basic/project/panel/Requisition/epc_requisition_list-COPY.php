<?php 
  require_once('../../../auth.php');
  require_once('../../../config.php');
  include_once('../../../approvalmatrixfunction.php'); /// dynamic approval 
  require_once('../../../new_header.php');
?>
  <title>Requisition EPC Details: Suryam Group</title>
<?php

  /*$menulink_url = str_replace("/basic/","",$_SERVER['REQUEST_URI']); // for live
  $menulink_url = str_replace("/erp/basic/","",$_SERVER['REQUEST_URI']);  /// local*/
  $menulink_url = 'project/panel/Requisition/epc_reqlist_aproval.php';
  $menuid = getMenuById($con,$menulink_url);// provide menu id


  if(isset($_GET['rid'])) // Delete query
  {
    $id = $_GET['rid'];
    $del = "DELETE FROM `prj_requisition` WHERE `id`=".$id;
    $delsql = mysqli_query($con , $del);
    if($delsql) { 
      //$delmsg="Requisition Deleted Successfully."; 
      echo "<script>alert('Requisition Deleted Successfully.');window.location.replace('epc_requisition_list.php');</script>";
    }
  }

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
    #pro_id th{
      cursor: pointer;
    }

    #pro_id th.sorting:after, #pro_id th.sorting.asc:after, #pro_id th.sorting.desc:after {                 
    float: none;
    margin-left: 0.5em;
    font-family: "Font Awesome 6 Pro";
    color: rgba(50,50,50,.5);
    }
    #pro_id th.sorting:after{
      content: "\f0dc"; 
    }
    #pro_id th.sorting.asc:after {
    content: "\f0de";

    }
    #pro_id th.sorting.desc:after {
    content: "\f0dd";

    }

    #pro_id th.actv,
    #pro_id td.actv {
      display: table-cell; white-space: nowrap;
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
    .pagination > li {
    float:left;
    list-style-type: none;
    cursor: pointer;
    }
    #pro_id thead{
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
    }
    #listing_epc .table-responsive {
        overflow-x: unset;
    }
  </style>

  <div id="page-wrapper">
    <section class="top-sec">
      <div class="row">
        <div class="panel tabbed-panel panel-info mt-2">
          <!-- <form method="POST" id="exportForm"> -->
          <div class="panel-heading clearfix p-0 bg-info">
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
              <a href="epc_requisition_list.php" class="btn btn-default btn-md active"><b>EPC Requisitions</b></a>
              <a href="office_requsition_list.php" class="btn btn-info btn-xs"><b>Office Requisitions</b></a>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
              <h5 class="fw-bolder m-0 pt-1 text-center">REQUISITION EPC DETAILS</h5>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
              <div class="list_icon text-right mr-1">
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="get_excelpdf(1);" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(2);" target="_blank"></i></a>
              </div>
            </div>
          </div>
          <div class="tab-content">
            <div class="panel-heading clearfix p-0"> 
              <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>"> <!--menu-->
              <div class="form-row">
                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                    <label for="prj_id"><b>Project Name:</b></label>
                    <select name="prj_id" id="prj_id" class="form-control select2" onchange="load_data('', 0);">
                      <?php
                      $getprj = mysqli_query($con, "SELECT x.`project_name`,y.`id`,z.`pname`FROM `prj_requisition` x 
                        LEFT JOIN `prj_order` y ON x.`project_name` = y.`id` 
                        LEFT JOIN `prj_project` z ON y.`project_name` = z.`id` 
                        WHERE x.status='1' AND x.`project_type` = 'EPC' GROUP BY z.pname ORDER BY z.pname ASC");
                      echo "<option value=''>--Select Project Name--</option>";
                      if($getprj->num_rows > 0){
                        while ($ftch_prj = $getprj->fetch_object()) {
                          echo "<option value='".$ftch_prj->project_name."'>".$ftch_prj->pname."</option>";
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                    <label for="subprj_id"><b>Sub Project:</b></label>
                    <select name="subprj_id" id="subprj_id" class="form-control select2" onchange="load_data('', 0);">
                      <option value=''>--Select Sub Project--</option>
                      <?php
                        /*$getsubprj = mysqli_query($con, "SELECT x.`sp_id`,y.`id`,y.`spname` FROM `prj_requisition` x 
                        LEFT JOIN `prj_subproject` y ON x.`sp_id` = y.`id` 
                        WHERE x.status='1' AND x.`project_type` = 'EPC' GROUP BY y.spname ORDER BY y.spname ASC");
                      echo "<option value=''>--Select Sub Project--</option>";
                      if($getsubprj->num_rows > 0){
                        while ($ftch_subprj = $getsubprj->fetch_object()) {
                          echo "<option value='".$ftch_subprj->id."'>".$ftch_subprj->spname."</option>";
                        }
                      }*/
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                    <label for="bil_milestone"><b>Billing Milestone :</b></label>
                    <select class="form-control select2" name="bil_milestone" id="bil_milestone" onchange="load_data('', 0);">
                      <?php
                        $getbilmistn = mysqli_query($con, "SELECT x.`sub_work`,y.`sub_bms`,y.`alias_name` FROM `prj_requisition` x 
                        LEFT JOIN `prj_sub_bms` y ON x.`sub_work` = y.`id` 
                        WHERE x.status='1' AND x.`project_type` = 'EPC' GROUP BY x.`sub_work` ORDER BY y.sub_bms ASC");
                      echo "<option value=''>--Select Billing Milestone--</option>";
                      if($getbilmistn->num_rows > 0){
                        while ($ftch_bilmistn = $getbilmistn->fetch_object()) {
                          $alias_nm = (($ftch_bilmistn->alias_name!='') ? '('.$ftch_bilmistn->alias_name.')' : '');
                          echo "<option value='".$ftch_bilmistn->sub_work."'>".$ftch_bilmistn->sub_bms.$alias_nm."</option>";
                        }
                      }
                      ?>
                    </select>       
                  </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                    <label for="place_id"><b> Placed By :</b></label>
                    <select name="place_id" id="place_id" class="form-control select2" onchange="load_data('', 0);">
                      <option value="">--Select Placed By--</option>
                      <?php 
                      $fetchemp = mysqli_query($con,"SELECT x.`placed_by`,y.`id`,y.`fullname` FROM `prj_requisition` x LEFT JOIN `mstr_emp` y ON x.`placed_by`=y.`id` WHERE x.`status`='1' GROUP BY y.fullname ORDER BY y.fullname ASC");
                      while($fetchemprs = $fetchemp->fetch_object()){ 
                        ?>
                        <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                        <?php 
                      } ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                    <label for="branch_nm"><b>Status :</b></label>
                    <select name="status" id="status" class="form-control" onchange="load_data('', 0);">
                      <option value="">All Status</option>
                      <option value="0">Pending</option>
                      <option value="1">Approved</option>
                      <option value="6">Rejected</option>
                    </select>
                  </div>
                </div> 
                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                    <label for="req_no">Requisition No.</label>
                    <input type="text" name="req_no" id="req_no" class="form-control" placeholder="Req No." onkeyup="load_data('', 0);">
                  </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 mt-2">
                  <div class="form-group mb-1">
                    <div class="input-group">
                      <input type="text" name="formdate" class="form-control" id="formdate" value="" placeholder="Date From" onblur="load_data('', 0);">
                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 mt-2">
                  <div class="form-group mb-1">
                    <div class="input-group">
                      <input type="text" name="tdate" class="form-control" id="tdate" value="" placeholder="Date To" onblur="load_data('', 0);">
                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                  <div class="form-group input-group mt-2">
                    <input type="text" name="search_input_all" id="search_input_all" placeholder="Search.." class="form-control">
                    <span class="input-group-btn">
                      <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                      </button>
                    </span>
                  </div>
                </div>
                <div class="col-lg-1 col-md-1 col-sm-4 col-xs-2">
                  <a href="epc_requisition_list.php" type="button" class="btn btn-info mt-2"><span class="glyphicon glyphicon-refresh"></span>
                  </a>
                </div>
                <div class="col-lg-3 col-0"></div>
                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-2 mt-2">
                    <div class="num_rows">
                      <!--Show Numbers Of Rows -->
                      <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                        <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                        <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                        <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                        <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                        <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                      </select>
                    </div>
                </div>
                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-2 mt-2">
                  <div class="dropdown">
                    <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
            </div>
          </div>
          <!-- /.panel-heading -->
          <div class="panel-body p-0">
            <div class="tab-content" id="listing_epc">
              <div class="table-responsive">
                <table class="table table-striped w-100" id='pro_id'>
                  <thead> 
                    <tr class="bg-dark"> 
                      <th>Sl. No</th>
                      <th id="x.id" class="sorting">Req No</th>
                      <th id="x.req_date" class="sorting">Req Date</th>
                      <th id="x.req_type" class="sorting">Req Type</th>
                      <th id="y.pname" class="sorting">Project Name</th>
                      <th id="z.spname" class="sorting">Sub Project</th>
                      <th id="x.sub_work" class="sorting">Billing Milestone</th>
                      <th id="x.id" class="sorting">BMS Amount</th>
                      <th id="x.placed_by" class="sorting">Placed By</th>
                      <th id="x.id" class="sorting">Status</th>
                      <th id="x.id" class="sorting">Status With</th>
                      <th id="x.id" class="sorting">Approval Remark</th>
                      <th id="x.id" class="sorting">Approval Date</th>
                      <th id="x.id" class="sorting">Operations</th>
                      <input type="hidden" id="col" name="col" value="">
                      <input type="hidden" id="ord" name="ord" value="desc">
                    </tr>
                  </thead>
                  <tbody>
                    
                  </tbody>
                </table>
              </div>
            </div>
            <div id="rows_count"></div>
          </div>
          <!-- /.panel-body -->
        </div>
      </div>
      
    </section>
  </div>
  <!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script>       
  // Table column filter dynamic             
  $(document).ready(function () {        
    //GET ALL COLUMN NAMES
    let th = $('#pro_id th').map(function () {
      return $(this).text();
    }).get();
    // APPEND COLUMN NAMES TO filterR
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
          $('#pro_id td, #pro_id th').show();
          $('.table_column_filter .toggles :checkbox').prop('checked', true);
        } else {
          $('#pro_id td, #pro_id th').hide();
          $('.table_column_filter .toggles :checkbox').prop('checked', false);
        }
        $('#pro_id td, #pro_id th').toggle(status);
      } else {
        $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
      }
    }
    $form.on('change', toggleColumn);
    
  });
   $(".table_filtericon").click("on", function(){
      $(".table_column_filter").toggleClass("open");
  });  
</script>
<script>
  $('#pro_id th').on("click", function(){
    var col = $('#col').val();
    var ord = $('#ord').val();
    if (col==""){
      $('#pro_id th').removeClass('desc');
      $('#pro_id th').removeClass('asc');
      $(this).addClass('asc');
      var col = $(this).attr("id") ;
     
      var ord = "asc"  ;              
        $('#col').val(col)  ;
        $('#ord').val(ord) ;
      
    }else{
      if (col!="" && $(this).hasClass('asc')){
        $('#pro_id th').removeClass('desc');
        $('#pro_id th').removeClass('asc');
        $(this).addClass('desc');
        var col = $(this).attr("id") ;
       
        var ord = "desc"  ;              
          $('#col').val(col)  ;
          $('#ord').val(ord) ;
      }else{
        $('#pro_id th').removeClass('desc');
        $('#pro_id th').removeClass('asc');
        $(this).addClass('asc');
        var col = $(this).attr("id") ;
        var ord = "asc"  ;              
        $('#col').val(col)  ;
        $('#ord').val(ord) ;
      }
    }
    load_data(); 
  });

  function load_data(current, start){ 
    var limit = $('#maxRows').val();
    $('#pro_id td, #pro_id th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);
    
    if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }

    var prj_id = $('#prj_id').val();
    var subprj_id = $('#subprj_id').val();
    var bil_milestone = $('#bil_milestone').val();
    var place_id = $('#place_id').val();
    var status = $('#status').val();
    var req_no = $('#req_no').val();
    var formdate = $('#formdate').val();
    var tdate = $('#tdate').val();
    var menuid = $('#menuid').val();
    var col = $('#col').val();
    var ord = $('#ord').val();

    if ((formdate != '' && tdate != '') || (formdate == '' && tdate == '')) {
      $.ajax({
        url:"requisition_ajax/requisiton_epclist_ajax.php", 
        method:"POST",                   
        data:{action:"requisiton_epc_list",page:current,limit:limit,start:start,prj_id:prj_id,subprj_id:subprj_id,bil_milestone:bil_milestone,place_id:place_id,status:status,req_no:req_no,formdate:formdate,tdate:tdate,menuid:menuid,col:col,ord:ord},
        beforeSend: function() {
          $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        },                  
        success:function(data)
        {
          //console.log(data);
          var obj = jQuery.parseJSON(data);
          $('tbody').html(obj['tbl']);
          $('#rows_count').html(obj['pgHtml']);
        }
      })
    }else{
      alert("! Please enter from Date and To Date");
    }
  }
  function navPage(current){
    $('li.page-item').removeClass('active');
    
    $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
    load_data(current);
  }       

  $(document).ready(function(){
    load_data(); 
    //$('#pro_id th').addClass('sorting');            

  });
  //- get dynamic sub project 
  $("#prj_id").change(function () {
    var prj_id = $(this).val();
    $("#subprj_id").val('');
    $.ajax({
      url: "requisition_ajax/getsubprj_ajax1.php", 
      method: "POST",
      data: { prj_id:prj_id},
      dataType: "html",
      success: function (data) {
        $("#subprj_id").html(data);
      }
    });
  }); 
</script>
<!-- <script type="text/javascript">
  document.oncontextmenu = function() {
    return false;
  }
</script> -->
<script>
  /*$(function(){    
    $('.select2').select2();
  });*/

    $('#formdate,#tdate').datetimepicker({
      allowInputToggle: true,
      showClose: true,
      showClear: true,
      showTodayButton: true,
      format: "DD/MM/YYYY",
      //format: "DD/MM/YYYY hh:mm:ss A",
      icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
  });

</script>
<script>
  function get_excelpdf(option){
    //alert(option);
    var prj_id = $('#prj_id').val();
    var subprj_id = $('#subprj_id').val();
    var bil_milestone = $('#bil_milestone').val();
    var place_id = $('#place_id').val();
    var status = $('#status').val();
    var req_no = $('#req_no').val();
    var formdate = $('#formdate').val();
    var tdate = $('#tdate').val();
    var menuid = $('#menuid').val();
    if(option ==1){
      var requisiton_epc_list = 'requisiton_epc_list';
      window.location.replace("requisition_ajax/requisiton_epc_pdf.php?action=" + requisiton_epc_list + "&prj_id=" + prj_id + "&subprj_id=" + subprj_id + "&bil_milestone=" + bil_milestone + "&place_id=" + place_id + "&status=" + status + "&formdate=" + formdate + "&tdate=" + tdate + "&menuid=" + menuid+ "&req_no=" + req_no);
    }if(option ==2){
      var requisiton_epc_list = 'requisiton_epc_list';
      window.location.replace("requisition_ajax/requisiton_epc_excel.php?action=" + requisiton_epc_list + "&prj_id=" + prj_id + "&subprj_id=" + subprj_id + "&bil_milestone=" + bil_milestone + "&place_id=" + place_id + "&status=" + status + "&formdate=" + formdate + "&tdate=" + tdate+ "&menuid=" + menuid+ "&req_no=" + req_no);
    }
  }
</script>
<script>
    $(document).ready(function(){
        load_data();
        $('#search_input_all').on('keyup', function() {
            var value = $(this).val().toLowerCase().trim();
            $('#pro_id tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });
</script>






