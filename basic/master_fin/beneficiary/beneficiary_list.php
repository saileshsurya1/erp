<?php 
  require_once('../../auth.php');
  require_once('../../config.php'); 
  require_once('../../new_header.php');
  
  $sessionid=$_SESSION['ERP_SESS_ID'];
?>
  <title>Beneficiary List : Suryam Group</title>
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
  <script type="text/javascript">
      if(window.history.replaceState){
          history.replaceState(null, null, window.location.href);
      }
  </script>
  <script>
    function getBeneficiarydtls(){
       var subtyp_id = $('#subtyp_id').val();
       //alert(sbtypid);
       if(subtyp_id!=''){
        $.ajax({
         url:'get_beneficiarydtls.php',
         data:{action:"beneficiary_apvlfilter",subtyp_id:subtyp_id},
         type:'POST',
         success:function(response){
            var resp = $.trim(response);
            $("#benificry_id").html(resp);
          }
        });
      }
      else {
        $("#benificry_id").html("<option value=''>Select Beneficiary</option>");
      }
    }
  </script>
  <div id="page-wrapper">
    <section class="top-sec">
      <div class="row">
        <div class="panel tabbed-panel panel-info mt-2">
          <!-- <form method="POST" id="exportForm"> -->
          <div class="panel-heading clearfix p-0 bg-info">
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
              <h5 class="fw-bolder m-0 pt-1 text-center">Beneficiary List</h5>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
              <div class="list_icon text-right mr-1">
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="get_excelpdf(1);" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(2);" target="_blank"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel With All Fields"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(3);" target="_blank"></i></a>
              </div>
            </div>
          </div>
          <div class="tab-content">
            <div class="panel-heading clearfix p-0"> 
              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group mb-1">
                  <label for="subtyp_id"><b>SubType:</b></label>
                  <select name="subtyp_id" id="subtyp_id" class="form-control select2" onchange="load_data('', 0),getBeneficiarydtls();">
                    <?php
                    $getsubtypqr = mysqli_query($con, "SELECT x.`subtype`,y.`id`,y.`subtypenm` FROM `fin_beneficiary_accuntdtls` x LEFT JOIN `fin_grouping_subtype` y ON x.`subtype`= y.`id` WHERE x.entry_stats='1' AND x.`apvl_status`='1' GROUP BY x.`subtype` ORDER BY y.subtypenm ASC");
                    echo "<option value=''>--Select SubType--</option>";
                    $selected = "selected";
                    if($getsubtypqr->num_rows > 0){
                      while ($fthsbtyp = $getsubtypqr->fetch_object()) {
                        echo "<option value='".$fthsbtyp->id."'>".$fthsbtyp->subtypenm."</option>";
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group mb-1">
                  <label for="benificry_id"><b>Beneficiary Name:</b></label>
                  <select name="benificry_id" id="benificry_id" class="form-control select2" onchange="load_data('', 0);">
                    <option class="w3-opacity" value="">--Select Beneficiary--</option>
                    <?php
                      $qry1 = "SELECT x.`subtype`,x.`beneficiary_nm` FROM `fin_beneficiary_accuntdtls` x LEFT JOIN `fin_grouping_subtype` y ON x.`subtype`= y.`id` WHERE x.entry_stats='1' AND x.`apvl_status`='1' GROUP BY x.`beneficiary_nm`";
                      $srch_ben=mysqli_query($con,$qry1);
                      while ($beni = mysqli_fetch_object($srch_ben)) {
                        $subtype=$beni->subtype;
                        $beneficiary_nmid = $beni->beneficiary_nm;
                        $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
                        $res = mysqli_fetch_object($sql);
                        $lnkwith=$res->lnkwith;
                        $col_nm=$res->col_nm;
                        $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
                        $fthbnficiary = mysqli_fetch_object($gtbnficiary);
                        //$selected = ( $prj->yid==$_GET['prj_id'] ? ' selected' : '' );
                        echo '<option value="'. $fthbnficiary->id.'">'. $fthbnficiary->$col_nm.'</option>';
                      }
                    ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                <div class="form-group mb-1">
                  <label for="accunt_type"><b>Account Type :</b></label>
                  <select class="form-control" name="accunt_type" id="accunt_type" onchange="load_data('', 0);">
                    <option value="">-- Select Account Type --</option>
                    <option value="Domestic">Domestic</option>
                    <option value="International">International</option>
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
                  <label for="prm_status"><b>Primary Account :</b></label>
                  <select name="prm_status" id="prm_status" class="form-control select2" onchange="load_data('', 0);">
                    <option value="">--Select Primary Account--</option>
                    <option value="1">Primary</option>
                    <option value="0">Non Primary</option>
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
          </div>
          <!-- /.panel-heading -->
          <div class="panel-body p-0">
            <div class="tab-content" id="">
              <div class="table-responsive">
                <table class="table table-striped w-100" id='pro_id'>
                  <thead> 
                    <tr class="bg-dark"> 
                      <th>Sl.No</th>
                      <th id="benific_id">Beneficiary Name</th>
                      <th id="benific_code">Employee Code</th>
                      <th id="sbtyp">SubType</th>
                      <th id="acuntyp">Account Type</th>
                      <th id="acuntno">Account Number</th>
                      <th id="bnk_nm">Bank Name</th>
                      <th id="code">IFSC/SWIFT Code</th>
                      <th id="branch_nm">Branch Name</th>
                      <th id="status">Status</th>
                      <th id="prm_status">Primary Status</th>
                      <th>View</th>
                    </tr> 
                  </thead> 
                  <?php
                   $result = "SELECT x.*, y.subtypenm FROM `fin_beneficiary_accuntdtls` x LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id WHERE x.entry_stats='1' AND x.`apvl_status`='1'";
                  ?>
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

  <?php require_once('../../new_footer.php'); ?>
  <script>
    $(function () {
      $('[data-toggle="tooltip"]').tooltip()
    });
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
      var query = "<?php echo $result;?>";
        // Search panel section..............
        
        var subtyp_id = $('#subtyp_id').val();
        var benificry_id = $('#benificry_id').val();
        var accunt_type = $('#accunt_type').val();
        var bnk_nm = $('#bnk_nm').val();
        var branch_nm = $('#branch_nm').val();
        var prm_status = $('#prm_status').val();
        var accountno_or_code = $('#accountno_or_code').val();
        if(subtyp_id!=''){
          if(benificry_id!=''){
            query += " AND x.`beneficiary_nm`='"+benificry_id+"'";
          }
          query += " AND x.`subtype`='"+subtyp_id+"'";
        } 
        /*if(benificry_id!=''){
          query += " AND x.`beneficiary_nm`='"+benificry_id+"'";
        }*/
        if(accunt_type!=''){
          query += " AND x.`accunt_type` LIKE '%"+accunt_type+"%'";
        }
        if(bnk_nm!=''){
        query += " AND x.`banknm` LIKE '%"+bnk_nm+"%'";
        }
        if(branch_nm!=''){
          query += " AND x.`branchnam` LIKE '%"+branch_nm+"%'";
        }
        if(prm_status!=''){
          query += " AND x.`primry_ac_stus` LIKE '%"+prm_status+"%'";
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
        if(field=='prm_status'){
          query += " ORDER BY x.`primry_ac_stus`";
        }
        query += sortby;
               
                
        $.ajax({
          url:"benificiary_list_ajax.php", 
          method:"POST",                   
          data:{action:"beneficiary_all_list",query:query,page:current,limit:limit,start:start},                    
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
  <script>
    function get_excelpdf(option){
      var subtyp_id = $('#subtyp_id').val();
      var benificry_id = $('#benificry_id').val();
      var accunt_type = $('#accunt_type').val();
      var bnk_nm = $('#bnk_nm').val();
      var branch_nm = $('#branch_nm').val();
      var accountno_or_code = $('#accountno_or_code').val();
      var prm_status = $('#prm_status').val();

      var menuid = '<?php echo $menuid;?>';
      if(option ==1){
        var benificiary_listdtls = 'benificiary_listdtls';
        window.location.replace("benificiary_pdf.php?action=" + benificiary_listdtls + "&subtyp_id=" + subtyp_id + "&benificry_id=" + benificry_id + "&accunt_type=" + accunt_type + "&bnk_nm=" + bnk_nm + "&branch_nm=" + branch_nm + "&accountno_or_code=" + accountno_or_code + "&menuid=" + menuid+ "&primry_ac_stus=" + prm_status);
      }if(option ==2){
        var benificiary_listdtls = 'benificiary_listdtls';
        window.location.replace("benificiary_excel.php?action=" + benificiary_listdtls + "&subtyp_id=" + subtyp_id + "&benificry_id=" + benificry_id + "&accunt_type=" + accunt_type + "&bnk_nm=" + bnk_nm + "&branch_nm=" + branch_nm + "&accountno_or_code=" + accountno_or_code + "&menuid=" + menuid+ "&primry_ac_stus=" + prm_status);
      }if(option ==3){
        var benificiary_listdtls = 'benificiary_listdtls';
        window.location.replace("benificiary_excel_withallfields.php?action=" + benificiary_listdtls + "&subtyp_id=" + subtyp_id + "&benificry_id=" + benificry_id + "&accunt_type=" + accunt_type + "&bnk_nm=" + bnk_nm + "&branch_nm=" + branch_nm + "&accountno_or_code=" + accountno_or_code + "&menuid=" + menuid+ "&primry_ac_stus=" + prm_status);
      }
    }
  </script>

  
