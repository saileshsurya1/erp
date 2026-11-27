<?php 
  require_once('../../auth.php'); 
  require_once('../../config.php'); 
  $assetID = array("2","74","316","215","1","55","330","572");
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Asset Item Stock : Suryam Group</title>
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <link href="../../css/timeline.css" rel="stylesheet">
    <link href="../../css/startmin.css" rel="stylesheet">
    <link href="../../css/custom-menu.css" rel="stylesheet" type="text/css">
    <link href="../../css/responcive.css" rel="stylesheet" type="text/css">
    <link href="../../css/morris.css" rel="stylesheet">
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../../js/jquery.min.js"></script>
    <script src="../../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <script src="../../js/clock.js" type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- Datatable CSS -->
    <link href="../../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">
    <link href="../../css/dataTables/dataTables.responsive.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/fixedheader/3.3.2/css/fixedHeader.dataTables.min.css" rel="stylesheet">
     <!-- DataTables JavaScript -->
    <script src="../../js/dataTables/jquery.dataTables.min.js"></script>
    <script src="../../js/dataTables/dataTables.bootstrap.min.js"></script>
    <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
    <script src="https://cdn.datatables.net/fixedheader/3.3.2/js/dataTables.fixedHeader.min.js"></script>
    
    <script>
      $(document).ready(function() {
    
        $('#excelbtn').click(function(){
          $("#listTable").table2excel({
              filename: "payment_term_excel",
              extend: 'csv'
          });
        });

        var table = $('#listTable').DataTable( {
          responsive: true,
          scrollX: true,
          dom: 'B<"clear">lfrtip',
          paging : true,
          "ordering": false,
          columnDefs: [
                { className: 'dt-center', targets: '_all' }
            ]
        });
 
        new $.fn.dataTable.FixedHeader( table );
      });
    </script>
    <style>
      th, td { white-space: revert; }
      .btn-design {
        text-decoration:none;
        border: 1px solid #13706c;
      }
      .total {
        font-size: 14px;
        color: #c11616;
        font-weight: 600;
      }
      .tab-content {
        padding: 3px!important;
      }
      .panel-heading {
        padding: 2px 15px;
      }
      #float {
        position: fixed;
        top: 3em;
        right: 2em;
        z-index: 100;
    }
    .dtfh-floatingparent{
      top:45px!important;
    }
    </style>  
  </head>
  <body>
    <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php 
          require_once('../../header.php');
          require_once('../../menu.php');
        ?>
      </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12">
              <h4 class="page-header alert-success p-1" style="font-size: 16px;font-weight: 600;">Payment Terms</h4>
          </div>
        </div>
        
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="panel panel-default">
              <div class="panel-heading bg-info" style="height: 26px;">
                <?php
                $count_po_no = mysqli_query($con, "SELECT COUNT(po_no) as total_pono, ROUND(SUM(total_sum_all), 2) as total_amount FROM prj_po_order");
                $total = mysqli_fetch_object($count_po_no);
                ?>
                  <div class="col-lg-12 text-right">
                  <button class="btn btn-default btn-xs mb-1 mr-3" id="excelbtn"> Download Excel </button>
                    <span class="total">Total PO-NO : <?php echo $total->total_pono; ?>, </span>
                    <span class="total">Total Amount : <?php echo $total->total_amount; ?></span>
                  </div>
              </div>
              <div class="clerfix"></div>
              <div class="panel-body p-1">
                <div class="tab-content">
                  <div class="row"> 
                    <div class="col-md-2 p-0">

                    </div>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table table-striped table-bordered table-hover width-100" id="listTable">
                    <thead class="bg-dark"> 
                        <tr> 
                            <th>PO NO</th>
                            <th>SUPPILER NAME</th>
                            <th>PO QTY</th>
                            <th>PO VALUE</th>
                            <th>CREDIT SCHEDULED</th>
                            <th>CREDIT SCHEDULED %AMOUNT</th>
                            <th>CREDIT ACTL</th>
                            <th>CREDIT %AMOUNT</th>
                            <th>CHEQUE CREDIT SCHEDULED</th>
                            <th>CHEQUE CREDIT SCHEDULED %AMOUNT</th>
                            <th>CHEQUE CREDIT ACTL</th>
                            <th>CHEQUE CREDIT %AMOUNT</th>
                            <th>LC CREDIT SCHEDULED</th>
                            <th>LC CREDIT SCHEDULED %AMOUNT</th>
                            <th>LC CREDIT ACTL</th>
                            <th>LC CREDIT %AMOUNT</th>
                            <th>ADVANCE CREDIT SCHEDULED</th>
                            <th>ADVANCE CREDIT SCHEDULED %AMOUNT</th>
                            <th>ADVANCE CREDIT ACTL</th>
                            <th>ADVANCE CREDIT %AMOUNT</th>
                            <th>INTERIM CREDIT SCHEDULED</th>
                            <th>INTERIM CREDIT SCHEDULED %AMOUNT</th>
                            <th>INTERIM CREDIT ACTL</th>
                            <th>INTERIM CREDIT %AMOUNT</th>
                        </tr> 
                    </thead> 
                    <tbody>
                        <?php
                        $query = mysqli_query($con, "SELECT o.*,t.*,s.supplier_name,SUM(mv.qty) as quantity FROM prj_po_order as o LEFT JOIN pur_po_terms as t on o.unique_id = t.unique_id LEFT JOIN prj_supplier as s on o.supl_name = s.id LEFT JOIN prj_quote_material_vitual_table as mv on mv.unique_id = o.unique_id GROUP BY mv.unique_id");
                        while ($res = mysqli_fetch_object($query)) {
                        ?>
                        <tr>
                            <td><?php echo $res->po_no; ?></td>
                            <td><?php echo $res->supplier_name; ?></td>
                            <td><?php echo $res->quantity; ?></td>
                            <td><?php echo $res->total_sum_all; ?></td>
                            <td class="bg-success"><?php echo $res->crdt_amnt; ?></td>
                            <td class="bg-success">
                              <?php
                              echo $per_credit_amount = ($res->crdt_amnt / $res->total_sum_all)*100;
                              ?>
                            </td>
                            <td class="bg-success"></td>
                            <td class="bg-success"></td>
                            <td class="bg-org"><?php echo $res->chque_amnt; ?></td>
                            <td class="bg-org"><?php echo $per_cheque_amount = ($res->chque_amnt / $res->total_sum_all)*100; ?></td>
                            <td class="bg-org"></td>
                            <td class="bg-org"></td>
                            <td class="bg-info"><?php echo $res->lc_amnt; ?></td>
                            <td class="bg-info"><?php echo $per_lc_amount = ($res->lc_amnt / $res->total_sum_all)*100; ?></td>
                            <td class="bg-info"></td>
                            <td class="bg-info"></td>
                            <td class="bg-danger"><?php echo $res->advnc_amt; ?></td>
                            <td class="bg-danger"><?php echo $per_advnc_amount = ($res->advnc_amt / $res->total_sum_all)*100; ?></td>
                            <td class="bg-danger"></td>
                            <td class="bg-danger"></td>
                            <td class="bg-success"><?php echo $res->intrm_amt; ?></td>
                            <td class="bg-success"><?php echo $per_intrm_amount = ($res->intrm_amt / $res->total_sum_all)*100; ?></td>
                            <td class="bg-success"></td>
                            <td class="bg-success"></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>                                
        </div>
      </div>
        <?php require_once('../../footer.php'); ?>
    </div>
    <script src="../../js/metisMenu.min.js"></script>
    <script src="../../js/startmin.js"></script>
  </body>
</html>
