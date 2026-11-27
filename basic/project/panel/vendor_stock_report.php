<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
  require_once('../../new_header.php'); //- new header 
  $sessionid=$_SESSION['ERP_SESS_ID']; 
?>
  <title>Vendor Stock Report : Suryam Group</title>
<!-- 
::Page Nomenclature::
# Module Name: Project Module
# Page Name: prj_pr_status.php <self page name>
# About Page: This page is used for listing Bill generation Report.
# Creation By: Jyoti rani panda
# Creation Date:  
# Modification By: puja verma
# Modification Date: 26-12-23
# Linked Page(s): 
# Database Table: 
# Database Table Link : 
-->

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

  </style>
  <div id="page-wrapper">
    <section class="top-sec">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
          <div class="panel tabbed-panel panel-info">
            <div class="panel-heading clearfix p-0 bg-info">
              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                
              </div>
              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <h5 class="fw-bolder m-0 pt-1 text-center">Vendor Stock Report </h5>
              </div>
              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                <div class="list_icon text-right mr-1">
                  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(2);" target="_blank"></i></a>
                  </div>
              </div>
            </div>
            <div class="tab-content">
              <div class="panel-heading clearfix p-0"> 
                <div class="form-row">
                  <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                    <div class="form-group mb-1">
                      <label for="prj_id"><b>Project Name:</b></label>
                      <select name="prj_id" id="prj_id" class="form-control select2" onchange="get_subprjdtls(); load_data('', 0);"><!-- get_subprjdtls(), -->
                        <?php
                        $getprj = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY pname ASC");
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
                  <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                    <div class="form-group mb-1">
                      <label for="subprj_id"><b>Sub Project:</b></label>
                      <select id="subprj_id" name="subprj_id" class="form-control select2" onchange="load_data('', 0);">
                        
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                    <div class="form-group mb-1">
                      <label for="subprj_id"><b>Organisation:</b></label>
                      <select id="org_id" name="org_id" class="form-control select2" onchange="load_data('', 0);">
                        <option value="">Select Organisation</option>
                        <?php
                          $qryorg = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' ");
                          while ($rorg = mysqli_fetch_object($qryorg)) { 
                            $sel = (isset($_GET['org_id']) && $_GET['org_id'] == $rorg->id) ? "selected" : '' ;
                            echo "<option value='". $rorg->id."' ".$sel.">" . $rorg->organisation."</option>";
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                    <div class="form-group mb-1">
                      <label for="subprj_id"><b>Vendor:</b></label>
                      <select id="godown_id" name="godown_id" class="form-control select2" onchange="load_data('', 0);">
                        <option value="">Select Vendor</option>
                        <?php
                          $qryorg = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' ");
                          while ($rorg = mysqli_fetch_object($qryorg)) { 
                            $sel = (isset($_GET['godown_id']) && $_GET['godown_id'] == $rorg->id) ? "selected" : '' ;
                            echo "<option value='". $rorg->id."' ".$sel.">" . $rorg->vendor_name."</option>";
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                    <div class="form-group mb-1">
                      <label for="subprj_id"><b>Material:</b></label>
                      <select name="mat_id" id="mat_id" class="form-control select2" onchange="load_data('', 0);">
                        <option value="">Select Material</option>
                        <?php
                          $qryorg = mysqli_query($con,"SELECT * FROM prj_material WHERE status = '1' ");
                          while ($rorg = mysqli_fetch_object($qryorg)) { 
                            $sel = (isset($_GET['material_id']) && $_GET['material_id'] == $rorg->id) ? "selected" : '' ;
                            echo "<option value='". $rorg->id."' ".$sel.">" . $rorg->material_name."</option>";
                          }
                        ?> 
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">   
                    <div class="form-group"> 
                      <label for="frm_dt">From Date</label>
                      <input type="date" class="form-control" name="frm_dt" id="frm_dt" value="<?php echo date('Y-m-d', strtotime('-30 day', strtotime($date))); ?>" onchange="load_data('', 0);">
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">  
                    <div class="form-group"> 
                      <label for="to_dt">To Date</label>
                      <input type="date" class="form-control" name="to_dt" id="to_dt" required placeholder="Select To Date" value="<?php echo $date; ?>" onchange="load_data('', 0);">
                    </div>
                  </div>        


                   <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                      <div class="text-right mt-4 mb-1">
                        <a href="store_stock_report.php"><button type="button" class="btn btn-primary" name="refresh">Refresh</button></a>
                      </div>
                    </div>
                    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9"></div>
                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-4 mt-2">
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
            <!-- </form> -->
            <!-----search table data start------->
            <div class="panel-body p-0">
              <!-- <div class="tab-content" id="all_list"> -->
              <div class="tab-content">
                <div class="table-responsive">
                  <table class="table table-striped w-100" id='pro_id'>
                    <thead> 
                      <tr class="bg-dark"> 
                        <!--<th>Sl. No</th>
                        <th id="z.pname" class="sorting">Project Name</th>
                        <th id="a.spname" class="sorting">Sub Project</th>
                        <th>Dispatch Quantity</th>
                        <th>Action</th>-->
                        <th>#</th>
                        <th id="matName" class="sorting">Matarial Name</th>
                        <th>LPP</th>
                        <th>Openning Balance</th>
                        <th>Openning Amt.</th>
                        <th>Total Received Qty.</th>
                        <th>Total Received Amt.</th>
                        <th>Total Issued Qty.</th>
                        <th>Total Issued Amt.</th>
                        <th>Closing Balance</th>
                        <th>Closing Amt.</th>
                        <input type="hidden" id="col" name="col" value="">
                        <input type="hidden" id="ord" name="ord" value="desc">
                      </tr>
                    </thead>
                    <tbody>
                      
                    </tbody>
                  </table>
                </div><!-- /.table-responsive -->
                <div id="rows_count"></div>
              </div>
            </div>
            <!-----search table data end------->
          </div>
        </div>
      </div>
      
    </section>
  </div>
  <!-- /#page-wrapper -->
 
<?php require_once('../../new_footer.php'); ?>
<script>
  $(function () {
    $('[data-toggle="tooltip"]').tooltip()
  });
</script>
<script>       
  // Table column filter dynamic             
  $(document).ready(function () {        
    //GET ALL COLUMN NAMES
   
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
        
        //if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
        var prj_id    = $('#prj_id').val();
        var subprj_id = $('#subprj_id').val();
        var org_id    = $('#org_id').val();
        var godown_id = $('#godown_id').val();
        var mat_id    = $('#mat_id').val();
        var frm_dt    = $('#frm_dt').val();
        var to_dt     = $('#to_dt').val();
        var col = $('#col').val();
        var ord = $('#ord').val();

        $.ajax({
            url:"prj_ajax/vendor_stock_ajax/load-data.php", 
            method:"POST",                   
            data:{action:"report",page:current,limit:limit,start:start,prj_id:prj_id,subprj_id:subprj_id,col:col,ord:ord,org_id:org_id,godown_id:godown_id,mat_id:mat_id,frm_dt:frm_dt,to_dt:to_dt},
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
      url: "prj_ajax/vendor_stock_ajax/getsubprj_ajax.php", 
      method: "POST",
      data: { prj_id:prj_id},
      dataType: "html",
      success: function (data) {
        $("#subprj_id").html(data);
      }
    });
  };

</script>
<script>
  function get_excelpdf(opt){
    var prj_id = $('#prj_id').val();
    var subprj_id = $('#subprj_id').val();
    var org_id    = $('#org_id').val();
    var godown_id = $('#godown_id').val();
    var mat_id    = $('#mat_id').val();
    var frm_dt    = $('#frm_dt').val();
    var to_dt     = $('#to_dt').val();
    if(opt==2){
      window.location.replace("prj_ajax/vendor_stock_ajax/report_excel.php?prj_id=" + prj_id + "&subprj_id=" + subprj_id + "&org_id=" + org_id + "&godown_id=" + godown_id + "&mat_id=" + mat_id + "&frm_dt=" + frm_dt + "&to_dt=" + to_dt );
    }
  }
</script>
 
