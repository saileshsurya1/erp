<?php 
  require_once('../../../auth.php');
  require_once('../../../config.php');
  include_once('../../../approvalmatrixfunction.php'); /// dynamic approval 
  require_once('../../../new_header.php');
  require_once('manage_pending_count.php'); //- count how many available
?>
  <title>Requisition EPC Details: Suryam Group</title>
<?php

  /*$menulink_url = str_replace("/basic/","",$_SERVER['REQUEST_URI']); // for live
  $menulink_url = str_replace("/erp/basic/","",$_SERVER['REQUEST_URI']);  /// local*/
  $menulink_url = 'project/panel/Requisition/epc_reqlist_aproval.php';
  $menuid = getMenuById($con,$menulink_url);// provide menu id

  $sessionid = $_SESSION['ERP_SESS_ID'];
  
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
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <h4 class="alert-success my-1 p-1 text-center">EPC Requisitions</h4>
        </div>
      </div>
      <div class="row">
        <div class="panel tabbed-panel panel-info">
          <!-- <form method="POST" id="exportForm"> -->
          <div class="panel-heading clearfix p-0 bg-info">
            <div class="col-lg-8 col-md-6 col-sm-6 col-xs-6 pull-left px-2">
              <?php 
                $val_tab_list = $_GET['tab_list'];
                if($val_tab_list !=''){
                  if($val_tab_list == 'pending_tab')$acive_class1 = 'active';
                  else $acive_class1 = '';
                  if($val_tab_list == 'approval_tab')$acive_class2 = 'active';
                  else $acive_class2 = '';
                  if($val_tab_list == 'reject_tab')$acive_class3 = 'active';
                  else $acive_class3 = '';
                  if($val_tab_list == 'hold_tab')$acive_class4 = 'active';
                  else $acive_class4 = '';
                }else{
                  $acive_class = 'active';
                }
                //- for approval tab
                $query = "SELECT x.`id`,x.`sp_id`,x.`placed_by`, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve`,y.id as pid,a.`current_stage`,m.`fullname` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c, `mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.placed_by = m.id AND x.`project_type` = 'EPC' AND a.`approve` IN ('1') ORDER BY x.`id` DESC";
   
                $statement = mysqli_query($con, $query);
                $approvedkcount = mysqli_num_rows($statement);
                
                ?>
                <ul class="nav nav-tabs">
                  <li class="<?=$acive_class ?>">
                    <a href="epc_requisition_list.php">ALL <span id="all_tab" class="badge badge-light"><?php echo $cunt = all_cunt($con);?></span></a>
                  </li>
                  <li class="<?=$acive_class2?>">
                    <a href="epc_requisition_list.php?tab_list=<?php echo 'approval_tab';?>">Approved <span id="approval_tab" class="badge badge-light"><?php echo $approvedkcount;?></span></a>
                  </li>

                  <li class="<?=$acive_class3?>">
                    <a href="epc_requisition_list.php?tab_list=<?php echo 'reject_tab';?>">Reject <span id="reject_tab" class="badge badge-light"><?php echo $cunt = all_reject_cunt($con,$sessionid,'6');?></span></a>
                  </li>
                  <li class="<?=$acive_class4?>">
                    <a href="epc_requisition_list.php?tab_list=<?php echo 'hold_tab';?>">Hold <span id="hold_tab" class="badge badge-light"><?php echo $cunt = all_holdcunt($con,$sessionid,'4');?></span></a>
                  </li>
              </ul>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 panel-title pull-right p-0">
              <div class="list_icon text-right mr-1">
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="get_excelpdf(1);" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(2);" target="_blank"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel All"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(3);" target="_blank"></i></a>
              </div>
            </div>
          </div>
          <div class="tab-content">
            <div class="panel-heading clearfix p-0"> 
              <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>"> <!--menu-->
              <div class="form-row">
                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                    <select name="org_id" id="org_id" class="form-control select2" onchange="load_data('', 0);">
                      <?php
                      $getorg = mysqli_query($con, "SELECT x.`org_id`,y.`id`,y.`organisation`FROM `prj_requisition` x 
                        LEFT JOIN `prj_organisation` y ON x.`org_id` = y.`id`  
                        WHERE x.status='1' AND x.`project_type` = 'EPC' GROUP BY x.org_id ORDER BY y.organisation ASC");
                      echo "<option value=''>--Select Organisation Name--</option>";
                      if($getorg->num_rows > 0){
                        while ($ftch_org = $getorg->fetch_object()) {
                          echo "<option value='".$ftch_org->id."'>".$ftch_org->organisation."</option>";
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                    <select name="prj_id" id="prj_id" class="form-control select2" onchange="get_subprjdtls(),load_data('', 0);">
                      <?php
                      $getprj = mysqli_query($con, "SELECT x.`project_name`,z.`id`,z.`pname`FROM `prj_requisition` x 
                        LEFT JOIN `prj_order` y ON x.`project_name` = y.`id` 
                        LEFT JOIN `prj_project` z ON y.`project_name` = z.`id` 
                        WHERE x.status='1' AND x.`project_type` = 'EPC' GROUP BY z.pname ORDER BY z.pname ASC");
                      echo "<option value=''>--Select Project Name--</option>";
                      if($getprj->num_rows > 0){
                        while ($ftch_prj = $getprj->fetch_object()) {
                          echo "<option value='".$ftch_prj->id."'>".$ftch_prj->pname."</option>";
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                    <select name="subprj_id" id="subprj_id" class="form-control select2" onchange="load_data('', 0);">
                      <!--<option value=''>--Select Sub Project--</option>-->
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
                    <select name="status" id="status" class="form-control" onchange="load_data('', 0);">
                      <option value="">All Status</option>
                      <option value="0">Pending</option>
                      <option value="1">Approved</option>
                      <option value="6">Rejected</option>
                      <option value="4">Hold</option>
                    </select>
                  </div>
                </div> 
                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                    <input type="text" name="req_no" id="req_no" class="form-control" placeholder="Req No." onkeyup="load_data('', 0);">
                  </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                    <div class="input-group">
                      <input type="text" name="formdate" class="form-control" id="formdate" value="" placeholder="Date From" onblur="load_data('', 0);">
                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                    <div class="input-group">
                      <input type="text" name="tdate" class="form-control" id="tdate" value="" placeholder="Date To" onblur="load_data('', 0);">
                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                  <div class="form-group input-group">
                    <input type="text" name="search_input_all" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                    <span class="input-group-btn">
                      <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                      </button>
                    </span>
                  </div>
                </div>
                <div class="col-lg-1 col-md-1 col-sm-4 col-xs-2">
                  <a href="epc_requisition_list.php" type="button" class="btn btn-info"><span class="glyphicon glyphicon-refresh"></span>
                  </a>
                </div>
                <div class="col-lg-1 col-0"></div>
                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-2 ">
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
                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-2">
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
                      <th id="o.organisation" class="sorting">Organisation</th>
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
  $(function () {
    $('[data-toggle="tooltip"]').tooltip()
  });                     
</script>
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
  $('#pro_id th.sorting').on("click", function(){
    var col = $('#col').val();
    var ord = $('#ord').val();
    if (col == "") {
      // Reset sorting classes for all headers
      $('#pro_id th').removeClass('desc asc');
      // Add ascending class to the clicked header
      $(this).addClass('asc');
      // Set column and order values
      var col = $(this).attr("id");
      var ord = "asc";
      $('#col').val(col);
      $('#ord').val(ord);
    } else {
      if ($(this).hasClass('asc')) {
        // Reset sorting classes for all headers
        $('#pro_id th').removeClass('desc asc');
        // Add descending class to the clicked header
        $(this).addClass('desc');
        // Set column and order values
        var col = $(this).attr("id");
        var ord = "desc";
        $('#col').val(col);
        $('#ord').val(ord);
      } else {
        // Reset sorting classes for all headers
        $('#pro_id th').removeClass('desc asc');
        // Add ascending class to the clicked header
        $(this).addClass('asc');
        // Set column and order values
        var col = $(this).attr("id");
        var ord = "asc";
        $('#col').val(col);
        $('#ord').val(ord);
      }
    }
    load_data(); 
});

  function load_data(current, start){ 
    var limit = $('#maxRows').val();
    $('#pro_id td, #pro_id th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);
    
    //if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
    var tab_listdata= "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo '';}?>";
    var org_id = $('#org_id').val();
    var prj_id = $('#prj_id').val();
    var subprj_id = $('#subprj_id').val();
    var bil_milestone = $('#bil_milestone').val();
    var place_id = $('#place_id').val();
    var status = $('#status').val();
    var req_no = $('#req_no').val();
    var formdate = $('#formdate').val();
    var tdate = $('#tdate').val();
    var menuid = $('#menuid').val();
    var search_input_all = $('#search_input_all').val();
    var col = $('#col').val();
    var ord = $('#ord').val();

    if ((formdate != '' && tdate != '') || (formdate == '' && tdate == '')) {
      $.ajax({
        url:"requisition_ajax/requisiton_epclist_ajax.php", 
        method:"POST",                   
        data:{action:"requisiton_epc_list",page:current,limit:limit,start:start,org_id:org_id,prj_id:prj_id,subprj_id:subprj_id,bil_milestone:bil_milestone,place_id:place_id,status:status,req_no:req_no,formdate:formdate,tdate:tdate,menuid:menuid,col:col,ord:ord,tab_listdata:tab_listdata,search_input_all:search_input_all},
        beforeSend: function() {
          $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        },                  
        success:function(data)
        {
          //console.log(data);
          var obj = jQuery.parseJSON(data);
          $('#pro_id tbody').html(obj['tbl']);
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
  
</script>
<script>
  $(document).ready(function(){
      get_subprjdtls();
  });
  //- get dynamic sub project 
  function get_subprjdtls() {
      var prj_id = $("#prj_id").val();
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
  }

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
    var org_id = $('#org_id').val();
    var prj_id = $('#prj_id').val();
    var subprj_id = $('#subprj_id').val();
    var bil_milestone = $('#bil_milestone').val();
    var place_id = $('#place_id').val();
    var status = $('#status').val();
    var req_no = $('#req_no').val();
    var formdate = $('#formdate').val();
    var tdate = $('#tdate').val();
    var menuid = $('#menuid').val();
    var tab_listdata= "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo '';}?>";
    var search_input_all = $('#search_input_all').val();
    if(option ==1){
      var requisiton_epc_list = 'requisiton_epc_list';
      window.location.replace("requisition_ajax/requisiton_epc_pdf.php?action=" + requisiton_epc_list + "&prj_id=" + prj_id + "&org_id=" + org_id +  "&subprj_id=" + subprj_id + "&bil_milestone=" + bil_milestone + "&place_id=" + place_id + "&status=" + status + "&formdate=" + formdate + "&tdate=" + tdate + "&menuid=" + menuid+ "&req_no=" + req_no + "&tab_listdata=" + tab_listdata + "&search_input_all=" + search_input_all);
    }if(option ==2){
      var requisiton_epc_list = 'requisiton_epc_list';
      window.location.replace("requisition_ajax/requisiton_epc_excel.php?action=" + requisiton_epc_list + "&prj_id=" + prj_id + "&org_id=" + org_id + "&subprj_id=" + subprj_id + "&bil_milestone=" + bil_milestone + "&place_id=" + place_id + "&status=" + status + "&formdate=" + formdate + "&tdate=" + tdate+ "&menuid=" + menuid+ "&req_no=" + req_no + "&tab_listdata=" + tab_listdata + "&search_input_all=" + search_input_all);
    }
    if(option ==3){
      var requisiton_epc_list = 'requisiton_epc_list';
      window.location.replace("requisition_ajax/requisiton_epc_excel_all.php?action=" + requisiton_epc_list + "&prj_id=" + prj_id + "&org_id=" + org_id + "&subprj_id=" + subprj_id + "&bil_milestone=" + bil_milestone + "&place_id=" + place_id + "&status=" + status + "&formdate=" + formdate + "&tdate=" + tdate+ "&menuid=" + menuid+ "&req_no=" + req_no + "&tab_listdata=" + tab_listdata + "&search_input_all=" + search_input_all);
    }
  }
</script>
<!-- <script>
    $(document).ready(function(){
        load_data();
        $('#search_input_all').on('keyup', function() {
            var value = $(this).val().toLowerCase().trim();
            $('#pro_id tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });
</script> -->






