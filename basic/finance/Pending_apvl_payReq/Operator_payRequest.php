<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
$presentDt = date('Y-m-d');
$ttype = isset($_GET['tab_type']) ? $_GET['tab_type'] : 'default_value';

?>
<title>Operator Payment pending</title>

<link rel="stylesheet" href="../pfr/pfr_style.css">
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<div id="page-wrapper">
      <section class="top-sec animatePageIn" id="pageContent">
            <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid ?>">
            <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h4 class="alert-success my-1 p-1 text-center">Operator Pending Payment Request List </h4>
                  </div>
            </div>
            <div class="row">

                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">

                        <div class="panel tabbed-panel panel-info">

                              <div class="panel-heading clearfix p-0">
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                                          <?php
                                          if (!isset($_GET['tab_type'])) {
                                                $bgc = '#007BFF; color:black';
                                                $atv = 'active';
                                          } else {
                                                $bgc = 'white';
                                                $atv = '';
                                          }
                                          ?>
                                          <?php
                                          if (isset($ttype) && $ttype == "hld") {
                                                $hgc = '#007BFF; color:black';
                                                $hatv = 'active';
                                          } else {
                                                $hgc = 'white ';
                                                $hatv = '';
                                          }

                                          //   $url = "finance/Pending_apvl_payReq/Operator_payRequest.php";
                                          //   $menuid = getMenuById($con, $url);
                                          //   $maintable = 'fin_all_pay_request';  // main table
                                          //   $histrytable = "fin_payreq_aprvl_msg";
                                          //   $status = "payreq_status";
                                          //   $stage = "current_aprvl_stage";
                                          //   $created_by = "payreq_by_id";
                                          //   $ld = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable, 'request_for', 'Operator'); 

                                          $url = "finance/Pending_apvl_payReq/Operator_payRequest.php";
                                          $menuid = getMenuById($con, $url);
                                          $table = 'fin_all_pay_request';  // main table
                                          $field = 'payreq_status'; // main table approval status filed name
                                          $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
                                          $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
                                          $historytable = 'fin_payreq_aprvl_msg';  // history table name 
                                          $typefield = 'request_for';
                                          $typevalue = 'Operator';
                                          $sub_prjvar = 'sub_prj';
                                          $dtlsrefidcol = "allpayreqid";
                                          $dtlsstatuscol = "payreq_status";
                                          $dtlsapprovercol = "stat_msg_by";
                                          $tblid = 'id';
                                          $amntfield = "payreq_amt";
                                          $stageColNmHistory = "reqaprvstg";
                                          $orgnid_nm = 'organisation_id';
                                          $group_id_nm = 'group_id';
                                          $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);



                                          $count = $ld[0];

                                          $sql = "SELECT DISTINCT z.id FROM fin_all_pay_request z INNER JOIN fin_payreq_aprvl_msg a ON (a.payreqid = z.pay_request_id AND a.payreq_status = '4') WHERE z.payreq_status = '4' AND z.request_for = 'Operator' AND a.stat_msg_by = '$sessionid' ORDER BY z.id DESC";
                                          $res3 = mysqli_query($con, $sql);
                                          $Hldcount = mysqli_num_rows($res3);

                                          ?>
                                          <ul class="nav nav-tabs">
                                                <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="Operator_payRequest.php" style="border: 1px solid <?php echo  $bgc; ?>;border-bottom: none;">Pending <span class="badge badge-pill badge-primary "> <?php echo $count; ?> </span></a></li>
                                                <li class="p-1 pb-0 <?php echo $hatv; ?>"><a href="Operator_payRequest.php?tab_type=hld" style="border: 1px solid <?php echo  $hgc; ?>;border-bottom: none;">Hold <span class="badge badge-pill badge-primary "> <?php echo $Hldcount; ?> </span></a></li>
                                          </ul>
                                    </div>
                                    <div class=" col-lg-8 col-md-8 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                          <div style="margin-left: auto; width:fit-content;">
                                          </div>
                                    </div>
                              </div>
                              <div class="panel-body p-0">
                                    <div class="tab-content">
                                          <div class="tab-pane fade active in" id="listing_reqtab">
                                                <div class="panel-heading">
                                                      <div class="row">
                                                            <div class="form-row">

                                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 p-0">
                                                                        <div class="col-lg-12 p-0 m-0">
                                                                              <div class="col-lg-6 col-md-6 col-xs-6" style="padding-right:0px">
                                                                                    <select class="form-control" name="maxRow" id="maxRows" onChange="getDatasp('1', '0','')">
                                                                                          <option value="10" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '10') ? 'selected' : ''; ?>>10</option>
                                                                                          <option value="25" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '25') ? 'selected' : ''; ?>>25</option>
                                                                                          <option value="50" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '50') ? 'selected' : ''; ?>>50</option>
                                                                                          <option value="100" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '100') ? 'selected' : ''; ?>>100</option>
                                                                                          <option value="200" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '200') ? 'selected' : ''; ?>>200</option>
                                                                                    </select>
                                                                              </div>
                                                                              <div class="col-lg-3 col-md-3 col-xs-3">
                                                                                    <div class="dropdown">
                                                                                          <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                                                <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                                          </span>
                                                                                          <div class="table_column_filter">
                                                                                                <div class="toggles">
                                                                                                      <label name="label">
                                                                                                            <input type="checkbox" value="all">
                                                                                                            <span>All</span>
                                                                                                      </label>
                                                                                                </div>
                                                                                          </div>
                                                                                    </div>
                                                                              </div>
                                                                        </div>
                                                                  </div>
                                                            </div>
                                                      </div>
                                                </div>
                                                <div class="table-responsive mystys" role="region" aria-labelledby="HeadersCol" tabindex="0" class="rowheaders">
                                                      <table class="table table-striped table-bordered table-hover w-100" id='Vnd_pay_req' style="overflow-x:auto;">
                                                            <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                                                  <tr>
                                                                        <th id="Sl">Sl. No.</th>
                                                                        <th id="RequestNo">Request No</th>
                                                                        <th id="RequestBy">Request By</th>
                                                                        <th id="RequestDt">Request Date</th>
                                                                        <th id="RequestAmnt">Request Amount</th>
                                                                        <th id="PartyNm">Party Name</th>
                                                                        <th id="ProjectNm">Project Name</th>
                                                                        <th id="SProjectNm">Sub-Project Name</th>
                                                                        <th id="Status">Status</th>
                                                                        <th id="Status">Status Details</th>
                                                                        <th id="Action">Action </th>
                                                                  </tr>
                                                            </thead>
                                                            <tbody>
                                                                  <?php
                                                                  if (!(isset($_GET['tab_type']))) {
                                                                        $result1 = "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1'  AND (z.`payreq_status` = '0' OR z.`payreq_status` = '2') AND z.request_for = 'Operator'  ORDER BY x.`id` DESC";
                                                                  } else if ($ttype == 'hld') {
                                                                        $result1 = "SELECT DISTINCT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) INNER JOIN `fin_payreq_aprvl_msg` a ON (a.payreqid = z.pay_request_id AND a.payreq_status = '4') WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1'  AND z.`payreq_status` = '4' AND z.request_for = 'Operator'  AND a.stat_msg_by = '$sessionid'  ORDER BY x.`id` DESC";
                                                                  }
                                                                  ?>

                                                            </tbody>
                                                      </table>


                                                </div>
                                                <div id="rows_count"></div>
                                          </div>


                                    </div>
                              </div>
                        </div>
                  </div>
            </div>
      </section>
      <!-- Modal -->

</div>



<?php require_once('../../new_footer.php'); ?>

<script>
      $(document).ready(function() {
            let th = $('#Vnd_pay_req th').map(function() {
                  return $(this).text();
            }).get();
            $('.table_column_filter .toggles').append(
                  $.map(th, function(ele) {
                        return `<label>
                                  <input type="checkbox" value="${ele}">
                                  <span>${ele}</span>
                              </label>`;
                  }).join('')
            );
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
            let $form = $('.table_column_filter .toggles :checkbox');

            function toggleColumn(event) {
                  let value = event.target.value;
                  let status = event.target.checked;
                  if (value == 'all') {
                        if (status) {
                              $('#Vnd_pay_req td, #Vnd_pay_req th').show();
                              $('.table_column_filter .toggles :checkbox').prop('checked', true);
                        } else {
                              $('#Vnd_pay_req td, #Vnd_pay_req th').hide();
                              $('.table_column_filter .toggles :checkbox').prop('checked', false);
                        }
                        $('#Vnd_pay_req td, #Vnd_pay_req th').toggle(status);
                  } else {
                        $('#Vnd_pay_req td:nth-child(' + (th.indexOf(value) + 1) + '), #Vnd_pay_req th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                  }
            }
            $form.on('change', toggleColumn);

      });
      $(".table_filtericon").click("on", function() {
            $(".table_column_filter").toggleClass("open");
      });
</script>

<script>
      var ttype = "<?php echo isset($_GET['tab_type']) ? $_GET['tab_type'] : ''; ?>";
      if (ttype == "") {
            ttype = 'all'
      }

      function mstSurp(current, start, typeS) {
            var altbsurch = $("#altbsurch").val();
            if (altbsurch === null || altbsurch === undefined || altbsurch === '') {
                  getDatasp(current, start, typeS);
            } else {
                  var len = altbsurch.length;
                  if (len === 3 || len >= 3) {
                        getDatasp(current, start, typeS);
                  }
            }
      }



      function clearForm() {
            $("#maxRow").prop("selectedIndex", 0).trigger("change");
            getDatasp('', 0, '1');
      }

      function handleDateSelection() {
            var startDate = document.getElementById("fdate").value;
            var endDate = document.getElementById("todate").value;
            getDatasp('', 0, '1');
      }

      function getDatasp(current, start, getType) {
            // alert( 'me')
            var limit = $('#maxRows').val();
            $('#Vnd_pay_req td, #Vnd_pay_req th').show();
            $('.table_column_filter .toggles :checkbox').prop('checked', true);

            var pgNm = "Optrpnd"
            if (start != "") {
                  var start = "0";
            }
            var query = "<?php echo $result1; ?>";


            if (getType == '99' || getType == '999') { // 99 listting column excel  // 999 = all excel type

            } else {
                  $.ajax({
                        url: "Ajax_request_response_Optr.php",
                        method: "POST",
                        data: {
                              query: query,
                              page: current,
                              limit: limit,
                              pageName: pgNm,
                              tabName: ttype,
                              start: start

                        },
                        beforeSend: function() {
                              $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                        },
                        success: function(data) {
                              var obj = jQuery.parseJSON(data);
                              $('tbody').html(obj['tbl']);
                              $('#rows_count').html(obj['pgHtml']);
                        }
                  })
            }

      }

      function navPage(current) {
            $('li.page-item').removeClass('active');
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            getDatasp(current, '');
      }
      $(document).ready(function() {
            getDatasp(1, '0', '');
            $('#Vnd_pay_req th').addClass('sorting');
      });
      $('#Vnd_pay_req th').on("click", function() {
            if ($(this).hasClass("desc")) {
                  $('#Vnd_pay_req th').removeClass('desc');
                  $('#Vnd_pay_req th').removeClass('asc');
                  $(this).addClass('asc');
            } else {
                  $('#Vnd_pay_req th').removeClass('desc');
                  $('#Vnd_pay_req th').removeClass('asc');
                  $(this).addClass('desc');
            }
            getDatasp(1, '0', '');
      });
</script>