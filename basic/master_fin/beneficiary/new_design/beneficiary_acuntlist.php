<?php 
  require_once('../../auth.php');
  require_once('../../config.php'); 
  require_once('../../new_header.php');
  include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
  $sessionid=$_SESSION['ERP_SESS_ID'];
  //error_reporting(E_ERROR | E_PARSE);
  //$menulink_url = str_replace("/basic/","",$_SERVER['REQUEST_URI']); // for live
  $menulink_url = str_replace("/erp/basic/","",$_SERVER['REQUEST_URI']);  /// local
  $menuid = getMenuById($con,$menulink_url);// provide menu id 

?>
<title>Beneficiary Account List : Suryam Group</title>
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

  .table_column_filter {
    right: 0;
    padding: 0;
    box-shadow: unset;
    border: unset;
    top: 60px;
    position: absolute;
    z-index: 9999;
    display: none;
  }

  .table_column_filter.open {
    display: block;
  }

  .table>tbody>tr:hover {
    box-shadow: inset 2px 1px 8px 2px wheat;
    /* box-shadow: inset 1px 1px 4px 1px black; */
  }

  /*#listing_tableID th.actv,
  #listing_tableID td.actv {
    display: table-cell;
  }*/

  /**.table_column_filter */
  .table_column_filter .toggles input {
    margin: 0;
    margin-right: 10px;
  }

  .table_column_filter .toggles span {
    font-size: 12px;
  }

  .toggles1 {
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

  .table_column_filter1 {
    right: 0;
    padding: 0;
    box-shadow: unset;
    border: unset;
    top: 60px;
    position: absolute;
    z-index: 9999;
    display: none;
  }

  .table_column_filter1.open {
    display: block;
  }


  /*#listing_tableID1 th.actv,
  #listing_tableID1 td.actv {
    display: table-cell;
  }*/

  /**.table_column_filter */
  .table_column_filter1 .toggles1 input {
    margin: 0;
    margin-right: 10px;
  }

  .table_column_filter1 .toggles1 span {
    font-size: 12px;
  }



  .toggles2 {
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

  .table_column_filter2 {
    right: 0;
    padding: 0;
    box-shadow: unset;
    border: unset;
    top: 60px;
    position: absolute;
    z-index: 9999;
    display: none;
  }

  .table_column_filter2.open {
    display: block;
  }

  #listing_tableID th.actv,
  #listing_tableID td.actv {
    display: table-cell;
  }

  .table_column_filter2 .toggles2 input {
    margin: 0;
    margin-right: 10px;
  }

  .table_column_filter2 .toggles2 span {
    font-size: 12px;
  }


  .col-lg-2 {
    padding-bottom: 10px;
  }
  #listing_tableID thead {
      position: sticky;
      top: 0px;
      z-index: 999;
      background: #f9f9f9;
  }
</style>
  <div id="page-wrapper">
    <section class="top-sec" id="pageContent">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <h4 class="alert-success p-3">Beneficiary Account List</h4>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
          <div class="panel tabbed-panel panel-info">
            <form method="POST" id="exportForm">
              <div class="panel-heading clearfix p-0 bg-info">
                <div class="col-lg-8 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                  <ul class="nav nav-tabs">
                    <li class="active"><a href="#all_tab1" data-toggle="tab" aria-expanded="true" onclick="load_data('', 0, 'all_tab');">ALL <span id="all_tab" class="badge badge-light"></span></a></li>
                    <li class=""><a href="#all_tab1" data-toggle="tab" aria-expanded="false" onclick="load_data('', 0, 'pending_tab');">Pending <span id="pending_tab" class="badge badge-light"></span></a></li>
                    <li class=""><a href="#all_tab1" data-toggle="tab" aria-expanded="false" onclick="load_data('', 0, 'approval_tab');">Approved <span id="approval_tab" class="badge badge-light"></span></a></li>
                    <li class=""><a href="#all_tab1" data-toggle="tab" aria-expanded="false" onclick="load_data('', 0, 'recheck_tab');">Recheck <span id="recheck_tab" class="badge badge-light"></span></a></li>
                    <li class=""><a href="#all_tab1" data-toggle="tab" aria-expanded="false" onclick="load_data('', 0, 'reject_tab');">Reject <span id="reject_tab" class="badge badge-light"></span></a></li>
                  </ul>
                  <input type="text" name="alltabValue" id="alltabValue" value="">
                  <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>">
                  <input type="hidden" name="action" id="action" value="beneficiary_accunt_list">
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                  <div class="list_icon text-right mr-1">
                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="get_excelpdf(1);" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(2);" target="_blank"></i></a>
                    <a href="addbeneficiary_accunt.php?menuid=<?php echo $menuid;?>" class="btn btn-primary btn-xs fw-bolder">Add Beneficiary Account</a>
                  </div>
                </div>
              </div>
              <div class="tab-content">
                <div class="panel-heading">
                  <div class="row">
                    <div class="form-row">
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <label for="subtyp_id"><b>SubType:</b></label>
                          <select name="subtyp_id" id="subtyp_id" class="form-control select2" onchange="get_unt_billapvl_lstdtls();">
                            <?php
                            $getsubtypqr = mysqli_query($con, "SELECT x.`subtype`,y.`id`,y.`subtypenm` FROM `fin_beneficiary_accuntdtls` x LEFT JOIN `fin_grouping_subtype` y ON x.`subtype`= y.`id` GROUP BY x.`subtype` ORDER BY y.subtypenm ASC");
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
                          <select name="benificry_id" id="benificry_id" class="form-control select2" onchange="get_unt_billapvl_lstdtls();">
                            <option class="w3-opacity" value="">--Select Beneficiary--</option>
                            <?php
                              $qry1 = "SELECT x.`subtype`,x.`beneficiary_nm` FROM `fin_beneficiary_accuntdtls` x LEFT JOIN `fin_grouping_subtype` y ON x.`subtype`= y.`id` GROUP BY x.`beneficiary_nm`";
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
                          <select class="form-control" name="accunt_type" id="accunt_type" onchange="get_unt_billapvl_lstdtls();">
                            <option value="">-- Select Account Type --</option>
                            <option value="Domestic">Domestic</option>
                            <option value="International">International</option>
                          </select>       
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <label for="bnk_nm"><b>Bank Name :</b></label>
                          <select name="bnk_nm" id="bnk_nm" class="form-control select2" onchange="get_unt_billapvl_lstdtls();">
                            <option value="">--Select Bank Name--</option>
                            <?php
                            $srch_bnknm=mysqli_query($con,"SELECT id, banknm FROM `fin_beneficiary_accuntdtls` GROUP BY banknm ");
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
                          <select name="branch_nm" id="branch_nm" class="form-control select2" onchange="get_unt_billapvl_lstdtls();">
                            <option value="">--Select Branch Name--</option>
                            <?php
                            $srch_branchnm=mysqli_query($con,"SELECT id, branchnam FROM `fin_beneficiary_accuntdtls` GROUP BY branchnam ");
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
                      <!-- <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                          <div class="text-center">
                            <a href="beneficiary_acuntlist.php" type="button" class="btn btn-info mt-2"><span class="glyphicon glyphicon-refresh"></span></a>
                          </div>
                        </div>
                      </div> -->
                      <!-- <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6" style="padding-top:20px">
                        <div class="dropdown">
                          <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                          </span>
                          <div class="table_column_filter">
                            <div class="toggles">
                              <label>
                                <input type="checkbox" value="all">
                                <span>All</span>
                              </label>
                            </div>
                          </div>
                        </div>
                      </div> -->
                    </div>
                    <div class="form-row py-2">
                      <div class="col-lg-10 col-md-8 col-sm-6 col-xs-4"></div>
                      <div class="col-lg-1 col-md-2 col-sm-3 col-xs-4">
                        <div class="num_rows">
                          <!--Show Numbers Of Rows -->
                          <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                            <option value="10" <?php if ($_SESSION['maxRow'] == '10') {
                                  echo "selected";} ?>>10</option>
                            <option value="25" <?php if ($_SESSION['maxRow'] == '25') {
                                  echo "selected"; } ?>>25</option>
                            <option value="50" <?php if ($_SESSION['maxRow'] == '50') {
                                  echo "selected"; } ?>>50</option>
                            <option value="100" <?php if ($_SESSION['maxRow'] == '100') {
                                  echo "selected"; } ?>>100</option>
                            <option value="200" <?php if ($_SESSION['maxRow'] == '200') {
                                  echo "selected"; } ?>>200</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-1 col-md-2 col-sm-3 col-xs-4">
                        <div class="float-right"><!-- Deenabandhu Edit -->
                           <span class="table_filtericon mb-1" style="display: table; margin:0 auto;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                           </span>
                           <div class="table_column_filter">
                              <div class="toggles">
                                 <label>
                                    <input type="checkbox" value="all">
                                    <span>All</span>
                                 </label>
                              </div>
                           </div>
                        </div>
                        <a href="beneficiary_acuntlist.php" type="button" class="btn btn-info"><span class="glyphicon glyphicon-refresh"></span></a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
            <!-----search table data start------->
            <div class="panel-body p-0">
              <div class="tab-content">
                <div class="tab-pane fade in active" id="all_tab1">
                  <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover w-100" id='pro_id'>
                      <thead class="bg-dark">
                        <tr> 
                          <th>Sl.No.</th>
                          <th>Beneficiary Name</th>
                          <th>SubType</th>
                          <th>Account Type</th>
                          <th>Account Number</th>
                          <th>Bank Name</th>
                          <th>IFSC/SWIFT Code</th>
                          <th>Branch Name</th>
                          <th>Status</th>
                          <th>Pending With</th>
                          <th>View</th>
                        </tr>
                      </thead>
                      <tbody id="all_list">
                      
                      </tbody>
                    </table>
                  </div>
                </div>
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

  <!-- <script>
    $(document).ready(function() { 
      tab_listdata = 'all_tab';
      get_unt_billapvl_lstdtls(tab_listdata);
    });

    function get_unt_billapvl_lstdtls(tab_listdata=''){
      if(tab_listdata == ''){
        var tab_listdata = $('#alltabValue').val();
      }
      //alert(tab_listdata);
      var subtyp_id = $('#subtyp_id').val();
      var benificry_id = $('#benificry_id').val();
      var accunt_type = $('#accunt_type').val();
      var bnk_nm = $('#bnk_nm').val();
      var branch_nm = $('#branch_nm').val();
      var menuid = '<?php echo $menuid;?>';
      $('#alltabValue').val(tab_listdata);
      $.ajax({
        url:'benificiary_list_ajax.php',
        type:'POST',
        data: {action: "benificiary_acunt_listdtls", tab_list:tab_listdata,subtyp_id:subtyp_id,benificry_id:benificry_id,accunt_type:accunt_type,bnk_nm:bnk_nm,branch_nm:branch_nm,menuid:menuid},
        success:function(hulk){
          var sd = $.trim(hulk);
          var str = sd;
          var orderinfo = str.split("*"); 

          $('#all_list').html(orderinfo[0]);
          $('#all_tab').text(orderinfo[1]);
          $('#pending_tab').text(orderinfo[2]);
          $('#approval_tab').text(orderinfo[3]);
          $('#recheck_tab').text(orderinfo[4]);
          $('#reject_tab').text(orderinfo[5]);
          $('#listing_reqtab').DataTable();
          
           
        }
      });
    }
  </script> -->
  <!-- <script>
    $(document).ready(function(){
      //Pagination numbers
      $('#listing_reqtab').DataTable({
      "pagingType": "simple_numbers"
      });
    });
  </script> -->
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
    function get_excelpdf(option){
      if(option ==1){
        //alert(subtyp_id+''+benificry_id);
        $('#exportForm').attr('action', 'benificiary_pdf.php');
        $("#exportForm").submit();
        
      }if(option ==2){
        $('#exportForm').attr('action', 'benificiary_excel.php');
        $("#exportForm").submit();
      }
    }
  </script>
  <script>
    function load_data(current, start, tab_data){
      if(tab_data == undefined){
      var tab_data1 = 'all_tab';
      }else{
      var tab_data1 = $('#alltabValue').val(tab_data);
    }
      var menuid = $('#menuid').val();
      //alert(tab_data);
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
        /*if(subtyp_id!=''){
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
          url:"benificiary_list_ajax.php", 
          method:"POST",                   
          //data:{action:"beneficiary_all_list",query:query,page:current,limit:limit,start:start},                    
          data:{action:"beneficiary_all_list1",page:current,limit:limit,start:start,tab_data1:tab_data1,menuid:menuid},                    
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