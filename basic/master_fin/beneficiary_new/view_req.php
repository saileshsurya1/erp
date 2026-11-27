<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
?>

<?php

if(isset($_GET['rid'])) // Delete query
{
  $id = $_GET['rid'];
  $del = "DELETE FROM `prj_requisition` WHERE `id`=".$id;
  $delsql = mysqli_query($con , $del);
  if($delsql) { $delmsg="Requisition Deleted Successfully."; }
}

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>View Material My Request Details: Suryam Group</title>
    <link rel="shortcut icon" href="images/favicon.png" />
    <!-- Bootstrap Core CSS -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../../css/timeline.css" rel="stylesheet">
    <link href="../../css/startmin.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../../css/morris.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
    <!-- Social Buttons CSS -->

     <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>
    <!-- ----------------------DataTables CSS Deenabandhu-------------------->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/basic/css/bootstrap-datetimepicker.min.css">

    <!--<link href="<?php echo SITE_URL; ?>/basic/css/dataTables/dataTables.bootstrap.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/basic/css/dataTables/dataTables.responsive.css" rel="stylesheet"> -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <!-- -----------------End DataTables CSS Deenabandhu----------------------->
    <!-- select2 CDN-->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!--End select2 CDN-->

    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
       $(document).ready(function() { 
         startclock ();
         $('#proid').DataTable();
       })
    </script>
    <!-- <style type="text/css">
      table.dataTable thead>tr>th.sorting {
        cursor: pointer;
        position: relative;
        padding: 1px 6px 10px 3px;
      }
    </style> -->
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
      #pro_id th,
      #pro_id td {
        white-space: nowrap;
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
    </style>
  </head>
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
        <?php require_once('../../header.php'); // include Header Portion ?>
        <?php require_once('../../menu.php'); // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header">REQUISITION DETAILS</h4>
          </div>
        </div>
        <!-- /.row -->
        <div class="row">
          <!-- Body Starts Here -->
          <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading">
                <span> 
                  <a href="view_req.php" class="btn btn-default btn-md active"><b>EPC Requisitions</b></a>
                  <a href="view_ofc_req.php" class="btn btn-info btn-xs"><b>Office Requisitions</b></a>
                </span>
                <span>
                  <button onClick='javascript:location.href="daily_progress_report.php"' class="btn btn-success btn-xs" style="font-weight: bold; visibility: hidden;"></button>
                  <!-- <a href="dpr_check.php" class="btn btn-success btn-xs">ADD DAILY REPORT</a> --> 
                </span>
              </div>
              <div class="panel-heading clearfix p-0"> 
                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                    <label for="prj_id"><b>Project Name:</b></label>
                    <select name="prj_id" id="prj_id" class="form-control select2" onchange="load_data('', 0);">
                      <?php
                      $getprj = mysqli_query($con, "SELECT x.`project_name`,y.`id`,z.`pname`,z.`id` FROM `prj_requisition` x 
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
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <label for="subprj_id"><b>Sub Project:</b></label>
                    <select name="subprj_id" id="subprj_id" class="form-control select2" onchange="load_data('', 0);">
                      <?php
                        $getsubprj = mysqli_query($con, "SELECT x.`sp_id`,y.`id`,y.`spname` FROM `prj_requisition` x 
                        LEFT JOIN `prj_subproject` y ON x.`sp_id` = y.`id` 
                        WHERE x.status='1' AND x.`project_type` = 'EPC' GROUP BY y.spname ORDER BY y.spname ASC");
                      echo "<option value=''>--Select Sub Project--</option>";
                      if($getsubprj->num_rows > 0){
                        while ($ftch_subprj = $getsubprj->fetch_object()) {
                          echo "<option value='".$ftch_subprj->id."'>".$ftch_subprj->spname."</option>";
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <label for="bil_milestone"><b>Billing Milestone :</b></label>
                    <select class="form-control" name="bil_milestone" id="bil_milestone" onchange="load_data('', 0);">
                      <?php
                        $getbilmistn = mysqli_query($con, "SELECT x.`sub_work`,y.`sub_bms`,y.`alias_name` FROM `prj_requisition` x 
                        LEFT JOIN `prj_sub_bms` y ON x.`sub_work` = y.`id` 
                        WHERE x.status='1' AND x.`project_type` = 'EPC' GROUP BY x.sub_work ORDER BY y.sub_bms ASC");
                      echo "<option value=''>--Select Billing Milestone--</option>";
                      if($getbilmistn->num_rows > 0){
                        while ($ftch_bilmistn = $getbilmistn->fetch_object()) {
                          echo "<option value='".$ftch_bilmistn->sub_work."'>".$ftch_bilmistn->sub_bms." (". $ftch_bilmistn->alias_name.")"."</option>";
                        }
                      }
                      ?>
                    </select>       
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <label for="bnk_nm"><b>Bank Name :</b></label>
                    <select name="bnk_nm" id="bnk_nm" class="form-control select2" onchange="load_data('', 0);">
                      <option value="">--Select Bank Name--</option>
                      <?php
                      $srch_bnknm=mysqli_query($con,"SELECT id, banknm FROM `fin_beneficiary_accuntdtls` WHERE entry_stats='1' AND `apvl_status`='1' GROUP BY banknm ");
                      if($srch_bnknm->num_rows > 0){
                        while ($ftch_bnknm = $srch_bnknm->fetch_object()) { 
                          //$selected = ( $unt_nm->yid==$_GET['unt_nm'] ? ' selected' : '' );
                           echo '<option value="'.$ftch_bnknm->banknm.'">'.$ftch_bnknm->banknm.'</option>';
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div>
              
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <label for="branch_nm"><b>Branch Name :</b></label>
                    <select name="branch_nm" id="branch_nm" class="form-control select2" onchange="load_data('', 0);">
                      <option value="">--Select Branch Name--</option>
                      <?php
                      $srch_branchnm=mysqli_query($con,"SELECT id, branchnam FROM `fin_beneficiary_accuntdtls` WHERE entry_stats='1' AND `apvl_status`='1' GROUP BY branchnam ");
                      if($srch_branchnm->num_rows > 0){
                        while ($ftch_branch = $srch_branchnm->fetch_object()) { 
                          //$selected = ( $unt_nm->yid==$_GET['unt_nm'] ? ' selected' : '' );
                           echo '<option value="'.$ftch_branch->branchnam.'">'.$ftch_branch->branchnam.'</option>';
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div> 
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                    <label for="accountno_or_code">Account No. OR IFSC/SWIFT :</label>
                    <input type="text" name="accountno_or_code" id="accountno_or_code" class="form-control" placeholder="Enter Account Number OR IFSC/SWIFT code" onkeyup="load_data('', 0);">
                  </div>
                </div>              
                <div class="col-lg-1 col-md-1 col-sm-4 col-xs-4">
                  <a href="beneficiary_list.php" type="button" class="btn btn-info mt-2"><span class="glyphicon glyphicon-refresh"></span></a>
                </div>
                <div class="col-lg-0 col-md-8 col-sm-4 col-xs-0">
                </div>
                <form class="" name="search" method="get" action="">
                  <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4 mt-2">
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
                  <div class="col-lg-1 col-md-1 col-sm-2 col-xs-4 mt-2">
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
                </form>
              </div>
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <!-- <table class="table table-striped" id="pro_id"> -->
                  <table class="table table-striped w-100" id='pro_id'>
                    <thead> 
                      <tr class="bg-dark"> 
                        <th>Sl. No</th>
                        <th>Req No</th>
                        <th>Req Date</th>
                        <th>Req Type</th>
                        <th>Project Name</th>
                        <th>Sub Project</th>
                        <th>Billing Milestone</th>
                        <th>BMS Amount</th>
                        <th>Placed By</th>
                        <th>Status</th>
                        <th>Approval Date</th>
                        <th>Approved By</th>
                        <th>Operations</th>
                      </tr>
                    </thead>
                    <?php
                    $result = "SELECT x.`req_type`,x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' ORDER BY x.`id` DESC"; 
                    ?>
                    <tbody>
                      
                    </tbody>
                  </table>
                </div>
                <!-- /.table-responsive -->
              </div>
              <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
          </div>
          <!-- //Body Ends Here --> 
        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
      <center> <?php require_once('../../footer.php'); ?> </center>
    </div>
    <!-- /#wrapper -->
    <script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../../js/startmin.js"></script>
    <!--------------Script for Date timepicker------------------------------->
    <script src="<?php echo SITE_URL;?>/basic/js/moment-with-locales.min.js"></script>
    <script src="<?php echo SITE_URL;?>/basic/js/bootstrap-datetimepicker.min.js"></script>
    <script src="<?php echo SITE_URL;?>/basic/js/main.js"></script>
    <!-----------End Script for Date timepicker------------------------------->
    <!-- DataTables JavaScript -->
    <!--<script src="<?php echo SITE_URL;?>/basic/js/dataTables/jquery.dataTables.min.js"></script>
    <script src="<?php echo SITE_URL;?>/basic/js/dataTables/dataTables.bootstrap.min.js"></script> -->
  </body>
</html>
<script>
  $(function(){    
    $('.select2').select2();
  });
</script>
<script>       
  // Table column filter dynamic             
  $(document).ready(function () {        
    //GET ALL COLUMN NAMES
    let th = $('#pro_id th').map(function () {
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
    function load_data(current, start){ 
      var limit = $('#maxRows').val();
                     
      $('#pro_id td, #pro_id th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);
      
      if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
      //var query = "<?php echo $result;?>";
        // Search panel section..............
        
        var subtyp_id = $('#subtyp_id').val();
        var benificry_id = $('#benificry_id').val();
        var accunt_type = $('#accunt_type').val();
        var bnk_nm = $('#bnk_nm').val();
        var branch_nm = $('#branch_nm').val();
        var accountno_or_code = $('#accountno_or_code').val();
       /* if(subtyp_id!=''){
          query += " AND x.`subtype`='"+subtyp_id+"'";
        } 
        if(benificry_id!=''){
        query += " AND x.`beneficiary_nm` LIKE '%"+benificry_id+"%'";
        }
        if(accunt_type!=''){
          query += " AND x.`accunt_type` LIKE '%"+accunt_type+"%'";
        }
        if(bnk_nm!=''){
        query += " AND x.`banknm` LIKE '%"+bnk_nm+"%'";
        }
        if(branch_nm!=''){
          query += " AND x.`branchnam` LIKE '%"+branch_nm+"%'";
        }
        if(accountno_or_code!=''){
          query += " AND (x.`account_no` LIKE '%"+accountno_or_code+"%' OR x.`domtic_ifsc` LIKE '%"+accountno_or_code+"%' OR x.`swift_code` LIKE '%"+accountno_or_code+"%')";
        }

        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
               
        if(ascsortfield){
          sortby = " ASC";
          field = ascsortfield;
        } else if(descsortfield){
          sortby =  " DESC";
          field = descsortfield;
        } else{
          sortby = " ORDER BY x.`id` DESC";
        }

        if(field=='benific_id'){
          query += " ORDER BY x.`beneficiary_nm`";
        } 
        if(field=='sbtyp'){
        query += " ORDER BY x.`subtypenm`";
        }
        if(field=='acuntyp'){
          query += " ORDER BY x.`accunt_type`";
        }
        if(field=='acuntno'){
        query += " ORDER BY x.`account_no`";
        }
        if(field=='bnk_nm'){
          query += " ORDER BY x.`banknm`";
        }
        if(field=='code'){
          query += " ORDER BY x.`domtic_ifsc`, x.`swift_code`";
        }
        if(field=='branch_nm'){
          query += " ORDER BY x.`branchnam`";
        }
        query += sortby;*/
        $.ajax({
          url:"prj_ajax/requisition_ajax/requisiton_list_ajax.php", 
          method:"POST",                   
          data:{action:"requisiton_epc_list",page:current,limit:limit,start:start},                    
          beforeSend: function() {
              $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
          },                  
          success:function(data)
          {
            //console.log(data);
              var obj = jQuery.parseJSON(data);
              //var obj = JSON.stringify(data);
              //console.log(obj['tbl']);
              $('tbody').html(obj['tbl']);
              $('#rows_count').html(obj['pgHtml']);
          }
        })
    }
    function navPage(current){
      $('li.page-item').removeClass('active');
      
      $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
      load_data(current);
    }        

    $(document).ready(function(){
      load_data(); 
      $('#pro_id th').addClass('sorting');            

    });  

    $('#pro_id th').on("click", function(){                 
      if ($(this).hasClass("desc")){
       $('#pro_id th').removeClass('desc');
       $('#pro_id th').removeClass('asc');
        $(this).addClass('asc');
        
      } else{
        $('#pro_id th').removeClass('desc');
        $('#pro_id th').removeClass('asc');
        $(this).addClass('desc');
      }
      load_data(); 
    });      
  </script>

