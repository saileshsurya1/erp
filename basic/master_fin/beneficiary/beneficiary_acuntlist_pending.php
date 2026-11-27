<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
$sessionid = $_SESSION['ERP_SESS_ID'];
$menulink_url = "master_fin/beneficiary/beneficiary_acuntlist.php";
$menuid = getMenuById($con, $menulink_url); // provide menu id 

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
<script>
  function getBeneficiarydtls() {
    var subtyp_id = $('#subtyp_id').val();
    //alert(sbtypid);
    if (subtyp_id != '') {
      $.ajax({
        url: 'get_beneficiarydtls.php',
        data: {
          action: "beneficiary_filter",
          subtyp_id: subtyp_id
        },
        type: 'POST',
        success: function(response) {
          var resp = $.trim(response);
          $("#benificry_id").html(resp);
        }
      });
    } else {
      $("#benificry_id").html("<option value=''>Select Beneficiary</option>");
    }
  }
</script>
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
                  <li class="active"><a href="#pending_tab" data-toggle="tab" aria-expanded="false" onclick="get_unt_billapvl_lstdtls('pending_tab');">Pending <span id="pending_tab" class="badge badge-light"></span></a></li>
                </ul>
                <input type="hidden" name="pendingtabValue" id="pendingtabValue" value="">
                <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid; ?>">
                <input type="hidden" name="action" id="action" value="beneficiary_accunt_list">
              </div>
            </div>
            <div class="tab-content">
              <div class="panel-heading">
                <div class="row">
                  <div class="form-row">
                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group mb-1">
                        <label for="subtyp_id"><b>SubType:</b></label>
                        <select name="subtyp_id" id="subtyp_id" class="form-control select2" onchange="get_unt_billapvl_lstdtls(),getBeneficiarydtls();">
                          <?php
                          $getsubtypqr = mysqli_query($con, "SELECT x.`subtype`,y.`id`,y.`subtypenm` FROM `fin_beneficiary_accuntdtls` x LEFT JOIN `fin_grouping_subtype` y ON x.`subtype`= y.`id` GROUP BY x.`subtype` ORDER BY y.subtypenm ASC");
                          echo "<option value=''>--Select SubType--</option>";
                          $selected = "selected";
                          if ($getsubtypqr->num_rows > 0) {
                            while ($fthsbtyp = $getsubtypqr->fetch_object()) {
                              echo "<option value='" . $fthsbtyp->id . "'>" . $fthsbtyp->subtypenm . "</option>";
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
                          $srch_bnknm = mysqli_query($con, "SELECT id, banknm FROM `fin_beneficiary_accuntdtls` GROUP BY banknm ");
                          if ($srch_bnknm->num_rows > 0) {
                            while ($ftch_bnknm = $srch_bnknm->fetch_object()) {
                              //$selected = ( $unt_nm->yid==$_GET['unt_nm'] ? ' selected' : '' );
                              echo '<option value="' . $ftch_bnknm->banknm . '">' . $ftch_bnknm->banknm . '</option>';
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
                          $srch_branchnm = mysqli_query($con, "SELECT id, branchnam FROM `fin_beneficiary_accuntdtls` GROUP BY branchnam ");
                          if ($srch_branchnm->num_rows > 0) {
                            while ($ftch_branch = $srch_branchnm->fetch_object()) {
                              //$selected = ( $unt_nm->yid==$_GET['unt_nm'] ? ' selected' : '' );
                              echo '<option value="' . $ftch_branch->branchnam . '">' . $ftch_branch->branchnam . '</option>';
                            }
                          }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group mb-1">
                        <div class="text-center">
                          <a href="beneficiary_acuntlist_pending.php" type="button" class="btn btn-info mt-2"><span class="glyphicon glyphicon-refresh"></span></a>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>
              </div>
            </div>
          </form>
          <!-----search table data start------->
          <div class="panel-body p-0">
            <div class="tab-content" id="all_list">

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
  $(document).ready(function() {
    tab_listdata = 'pending_tab';
    get_unt_billapvl_lstdtls(tab_listdata);
  });

  function get_unt_billapvl_lstdtls(tab_listdata = '') {
    if (tab_listdata == '') {
      var tab_listdata = $('#pendingtabValue').val();
    }
    //alert(tab_listdata);
    var subtyp_id = $('#subtyp_id').val();
    var benificry_id = $('#benificry_id').val();
    var accunt_type = $('#accunt_type').val();
    var bnk_nm = $('#bnk_nm').val();
    var branch_nm = $('#branch_nm').val();
    var menuid = '<?php echo $menuid; ?>';
    $('#pendingtabValue').val(tab_listdata);
    $.ajax({
      url: 'benificiary_list_ajax.php',
      type: 'POST',
      data: {
        action: "benificiary_acunt_listdtls",
        tab_list: tab_listdata,
        subtyp_id: subtyp_id,
        benificry_id: benificry_id,
        accunt_type: accunt_type,
        bnk_nm: bnk_nm,
        branch_nm: branch_nm,
        menuid: menuid
      },
      success: function(hulk) {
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
        //GET ALL COLUMN NAMES
        let th = $('#listing_reqtab th').map(function() {
          return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO FILTER
        $('.table_column_filter .toggles').append(
          $.map(th, function(ele) {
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
            if (status) {
              $('#listing_reqtab td, #listing_reqtab th').show();
              $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
              $('#listing_reqtab td, #listing_reqtab th').hide();
              $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('#listing_reqtab td, #listing_reqtab th').toggle(status);
          } else {
            $('#listing_reqtab td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_reqtab th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
          }
        }
        $form.on('change', toggleColumn);

      }
    });
  }
</script>
<!-- <script>
    $(document).ready(function(){
      //Pagination numbers
      $('#listing_reqtab').DataTable({
      "pagingType": "simple_numbers"
      });
    });
  </script> -->
<script>
  $(function() {
    $('[data-toggle="tooltip"]').tooltip()
  });


  // Table column filter dynamic 
  $(document).ready(function() {
    //GET ALL COLUMN NAMES
    let th = $('#listing_reqtab th').map(function() {
      return $(this).text();
    }).get();
    // APPEND COLUMN NAMES TO FILTER
    $('.table_column_filter .toggles').append(
      $.map(th, function(ele) {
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
        if (status) {
          $('#listing_reqtab td, #listing_reqtab th').show();
          $('.table_column_filter .toggles :checkbox').prop('checked', true);
        } else {
          $('#listing_reqtab td, #listing_reqtab th').hide();
          $('.table_column_filter .toggles :checkbox').prop('checked', false);
        }
        $('#listing_reqtab td, #listing_reqtab th').toggle(status);
      } else {
        $('#listing_reqtab td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_reqtab th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
      }
    }
    $form.on('change', toggleColumn);
  });

  $(".table_filtericon").click("on", function() {
    $(".table_column_filter").toggleClass("open");
  });
</script>
<script>
  function get_excelpdf(option) {
    if (option == 1) {
      //alert(subtyp_id+''+benificry_id);
      $('#exportForm').attr('action', 'benificiary_pdf.php');
      $("#exportForm").submit();

    }
    if (option == 2) {
      $('#exportForm').attr('action', 'benificiary_excel.php');
      $("#exportForm").submit();
    }
    if (option == 3) {
      $('#exportForm').attr('action', 'benificiary_excel_withallfields.php');
      $("#exportForm").submit();
    }
  }
</script>