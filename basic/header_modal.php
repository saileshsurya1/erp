<?php //require_once('auth.php'); 
require_once('config.php');
if (session_id() == "") {
    session_start();
}
?>
<style>
    .pagination1>span>a {
      position: relative;
      float: left;
      padding: 6px 12px;
      margin-left: -1px;
      line-height: 1.42857143;
      color: #337ab7;
      text-decoration: none;
      background-color: #fff;
      border: 1px solid #ddd;
      cursor: pointer;
   }

   .pagination1>span>a:focus,
   .pagination1>span>a:hover {
      color: #23527c;
      background-color: #eee;
      border-color: #ddd
   }

   .pagination1>span>a.active,
   .pagination1>span>a.active:focus,
   .pagination1>span>a.active:hover {
      z-index: 2;
      color: #fff;
      cursor: default;
      background-color: #337ab7;
      border-color: #337ab7
   }

</style>
<div class="mb-0 navbar">
    <div class="navbar-inner">
        <ul class="nav nav-tabs nav-justified">
            <li class="active">
                <a href="#tab_default1" data-id="1" data-toggle="tab" data-step="1" class="fw-bolder" onclick="getTabName('pending')">My Pendings</a>
            </li>
            <li>
                <a href="#tab_default2" data-id="2" data-toggle="tab" data-step="2" class="fw-bolder" onclick="getTabName('complete')">Completed</a>
            </li>
            <input type="hidden" name="tab-pane" id="tab-pane" value="1" />
        </ul>
    </div>
</div>
<!-- Tab Content -->
<div class="p-0 tab-content">
    <!-- Tab 1 -->
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
            <div class="num_rows mb-1">
                <!--Show Numbers Of Rows -->
                <select class="form-control" name="state" id="maxRows" onchange="getDataWithSelectEntries(0, this.value, document.getElementById('tab-pane').value)">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="200">200</option>
                    <option value="5000">Show ALL Rows</option>
                </select>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 pull-right">
            <div class="input-group mb-1 custom-search-form">
                <input type="text" class="form-control" id="search_input_all" name="search_input_all" onblur="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)" placeholder="Search...">
                <span class="input-group-btn">
                    <button class="btn btn-primary" type="button">
                        <i class="fa fa-search"></i>
                    </button>
                </span>
            </div>
        </div>
    </div>
    
    <div class="tab-pane fade in active" id="tab_default1">
        <div class="col-lg-12 col-md-12 col-sm-12">
            <div class=""></div>

            <table class="table table-bordered table-responsive pending-table">
                <thead class="bg-dark">
                    <tr>
                        <th class="text-center sorting" id="id">Sl No</th>
                        <th class="text-center sorting" id="type">Type</th>
                        <th class="text-center sorting" id="pdate">Applied Date</th>
                        <th class="text-center">IN/OUT Time</th>
                        <th class="text-center">Created Date & Time</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" class="text-center">Action</th>
                    </tr>
                </thead>
                <?php
                    $result1 = "SELECT * FROM (SELECT m.*, 'in' AS account_status FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND m.`in_status`='2' AND m.in_app_status NOT IN ('1','8') AND m.`mstr_emp_id`='" . $_SESSION['ERP_SESS_ID'] . "' UNION ALL SELECT m.*, 'out' AS account_status FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND m.`out_status`='2' AND m.out_app_status NOT IN ('1','8') AND m.`mstr_emp_id`='" . $_SESSION['ERP_SESS_ID'] . "') as nt WHERE 1";
                ?>
                <tbody id="pndg_data"></tbody>
            </table>
        </div>
    </div>
    <!-- Tab 2 -->
    <div class="tab-pane fade" id="tab_default2">
        <div class="col-lg-12 col-md-12">

            <table class="table table-bordered table-responsive completed-table">
                <thead class="bg-dark">
                    <tr>
                        <th class="text-center sorting" id="id">Sl No</th>
                        <th class="text-center sorting" id="type">Type</th>
                        <th class="text-center sorting" id="pdate">Applied Date</th>
                        <th class="text-center">IN/OUT Time</th>
                        <th class="text-center">Created Date & Time</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" class="text-center">Action</th>
                    </tr>
                </thead>
                <?php
                    $result2 = "SELECT * FROM (SELECT m.*, 'in' AS account_status FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND m.`in_status`='2' AND m.in_app_status IN ('1','8') AND m.`mstr_emp_id`='" . $_SESSION['ERP_SESS_ID'] . "' UNION ALL SELECT m.*, 'out' AS account_status FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND m.`out_status`='2' AND m.out_app_status IN ('1','8') AND m.`mstr_emp_id`='" . $_SESSION['ERP_SESS_ID'] . "') as nt WHERE 1";
                ?>
                <tbody id="cmplt_data"></tbody>
            </table>
        </div>
    </div>
</div>
<script src="<?php echo SITE_URL; ?>/basic/js/pagination_fn.js"></script>


<script>
    function allFinalFn(n) {
        var pageVls = localStorage.getItem('pageVls');
        var tbodyId = localStorage.getItem(pageVls + '_tbodyId_' + n);
        var num = localStorage.getItem(pageVls + '_nums_' + n);
        var getRows = $('#getRowsList' + num).val();
        var getRow = $('#numOfClm_' + num).val();        
        var limit = $('#checkRowsList' + num).val();
        var altbsurch = $("#search_input_all").val();

        var query = "";
        if (num == '1') {
            query += "<?php echo $result1; ?>";
        } else if (num == '2') {
            query += "<?php echo $result2; ?>";
        }

        if (num == '1') {
            var pgNm = "pending";
            
        } else {
            var pgNm = "complete";
           
        }

        if (altbsurch != "") {
            query += " AND (DATE_FORMAT(nt.`pdate`, '%d-%m-%Y') LIKE '%" + altbsurch + "%') OR TIME_FORMAT(m_in_time, '%h:%i:%s %p') LIKE '%" + altbsurch + "%' OR TIME_FORMAT(m_out_time, '%h:%i:%s %p') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(min_entry_time, '%d-%m-%Y %h:%i:%s %p') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(mout_entry_time, '%d-%m-%Y %h:%i:%s %p') LIKE '%" + altbsurch + "%'";
        }

        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY nt.`pdate` DESC";
        }
        if (field == 'id') {
            query += " ORDER BY nt.`id`";
        }
        if (field == 'type') {
            query += " ORDER BY nt.`account_status`";
        }
        if (field == 'pdate') {
            query += " ORDER BY nt.`pdate`";
        }
        query += sortby;
      console.log(query);
        $.ajax({
            url: "<?php echo SITE_URL;?>/basic/get_data_table.php",
            method: "POST",
            data: {
                action: 'getUserDetailsVls',
                rows: getRow,
                query: query,
                limit: limit,
                pageName: pgNm,
            },
            beforeSend: function() {
                $('#' + tbodyId).html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(response) {
                var obj = jQuery.parseJSON(response);
                $('#' + tbodyId).html(obj['tbl']);
                getTableEntriesVls(obj['tTl'], getRows, num);
            }
        })
    }
</script>
<script>
    addPageVls();
    divAdd();
    getDataWithSelectEntries(0, 10);
    $('table th').on("click", function() {
      if ($(this).hasClass("desc")) {
         $('table th').removeClass('desc');
         $('table th').removeClass('asc');
         $(this).addClass('asc');
      } else {
         $('table th').removeClass('desc');
         $('table th').removeClass('asc');
         $(this).addClass('desc');
      }
      var n = $('#tab-pane').val();
      var getRow = $('#numOfClm_' + n).val();
      var limit = $('#checkRowsList' + n).val();

      var limitsdata = limit.split("|");

      var start = (getRow - 1) * limitsdata[1];

      getDataWithSelectEntries(start, limitsdata[1], n);
   });
</script>
<script>
    var buttons = document.querySelectorAll('.nav-tabs li a');
    buttons.forEach(function(button) {
        button.addEventListener('click', function() {
            var tab = $(this).data('id');
            $('#tab-pane').val(tab);
            $('#all_xl_dwnl').attr('onclick', 'javascript:location.href="all_cs_rqst_dwnld.php?tab_pane=' + tab + '"');
        });
    });
</script>