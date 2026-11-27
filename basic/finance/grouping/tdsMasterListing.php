<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once '../../new_header.php' ?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>

<style type="text/css">
    @media (min-width: 320px) and (max-width: 767px) {
        #tdsMasterTableId thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
</style>
<title>TDS Master Listing</title>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
            <div class="panel tabbed-panel panel-info">
                <div class="panel-heading clearfix p-0">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder  text-right">TDS Master Listing</h5>
                    </div>
                    <div class=" col-lg-6 col-md-6 col-sm-6 col-xs-12 panel-title pull-right ">
                        <div class="list_icon text-right mr-1">
                            <button class="btn btn-primary btn-xs fw-bolder" onclick="openTdsForm()">+ Add TDS Master</button>
                        </div>
                    </div>
                </div>

                <div class="panel-body p-0">
                    <div class="tab-content">
                        <div class="tab-pane fade active in" id="listing_reqtab">

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover w-100" id="tdsMasterTableId">
                                    <thead class="bg-dark text-white">
                                        <tr>
                                            <th class="text-center">S/N</th>
                                            <th class="text-center">Sub Type Name</th>
                                            <th class="text-center">Created By</th>
                                            <th class="text-center">Created On</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = "SELECT t.id, s.subtypenm, m.fullname as createdBy, t.createdDt  
                                            FROM fin_tds_master t  
                                            LEFT JOIN fin_grouping_subtype s ON t.ref_id_Tds_ID = s.id 
                                            LEFT JOIN mstr_emp m ON t.createdBy = m.id";
                                        $result = mysqli_query($con, $sql);
                                        $slno = 1;
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo "<tr>";
                                            echo "<td class='text-center'>{$slno}</td>";
                                            echo "<td class='text-center'>{$row['subtypenm']}</td>";
                                            echo "<td class='text-center'>{$row['createdBy']}</td>";
                                            echo "<td class='text-center'>" . date('d-m-Y H:i', strtotime($row['createdDt'])) . "</td>";
                                            echo "</tr>";
                                            $slno++;
                                        }
                                        ?>
                                    </tbody>
                                </table>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
    function openTdsForm() {
        window.open("tds_master_add.php", "AddTDSMaster", "width=600,height=500");
    }
</script>
<script>
  $(document).ready(function () {
    $('#tdsMasterTableId').DataTable({
      responsive: true,
      pageLength: 10,
      ordering: true,
      searching: true,
      lengthChange: true
    });
  });
</script>
<script>
  // Disable right-click
  document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
  });

  // Disable F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U, etc.
  document.addEventListener('keydown', function(e) {
    if (
      e.key === "F12" ||
      (e.ctrlKey && e.shiftKey && (e.key === "I" || e.key === "J")) ||
      (e.ctrlKey && e.key === "U")
    ) {
      e.preventDefault();
    }
  });

  // Extra: prevent drag/select to inspect
  document.addEventListener('dragstart', function(e) {
    e.preventDefault();
  });

  document.addEventListener('selectstart', function(e) {
    e.preventDefault();
  });
</script>



