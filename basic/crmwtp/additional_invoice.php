<?php require_once('../auth.php');
require_once('../config.php'); ?>
<?php require_once '../new_header.php';

?>
 <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
      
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
    
        #listing_tableID th.actv,
        #listing_tableID td.actv {
            display: table-cell;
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
<?php
$countall = mysqli_query($con, "SELECT COUNT(id) as totalall FROM crmwtp_dispatch_details WHERE status = '1' AND direct_invoice_id != ''");
$res_countall = mysqli_fetch_object($countall);

$countapprove = mysqli_query($con, "SELECT COUNT(id) as totalappr FROM crmwtp_dispatch_details WHERE dispatch_status = '1' AND direct_invoice_id != ''");
$res_countapprove = mysqli_fetch_object($countapprove);

$countpending = mysqli_query($con, "SELECT COUNT(id) as totalpend FROM crmwtp_dispatch_details WHERE dispatch_status = '0' AND direct_invoice_id != ''");
$res_countpending = mysqli_fetch_object($countpending);

$countreject = mysqli_query($con, "SELECT COUNT(id) as totalreject FROM crmwtp_dispatch_details WHERE dispatch_status = '2' AND direct_invoice_id != ''");
$res_countreject = mysqli_fetch_object($countreject);

$countreject = mysqli_query($con, "SELECT COUNT(id) as totalrecheck FROM crmwtp_dispatch_details WHERE dispatch_status = '4' AND direct_invoice_id != ''");
$res_countrecheck = mysqli_fetch_object($countreject);
?>
<div id="page-wrapper">
   <section class="top-sec" id="pageContent">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs">
                        <li class="active"><a href="#listing_reqtab" onclick="myFunction('11')" data-toggle="tab" aria-expanded="true">All(<?php echo $res_countall->totalall; ?>)</a></li>
                        <li class=""><a href="#listing_reqtab1" onclick="myFunction('1')" data-toggle="tab" aria-expanded="false">Approved(<?php echo $res_countapprove->totalappr; ?>)</a></li>
                        <li class=""><a href="#listing_reqtab0" onclick="myFunction('0')" data-toggle="tab" aria-expanded="false">Pending(<?php echo $res_countpending->totalpend; ?>)</a></li>
                        <li class=""><a href="#listing_reqtab2" onclick="myFunction('2')" data-toggle="tab" aria-expanded="false">Rejected(<?php echo $res_countreject->totalreject; ?>)</a></li>
                        <li class=""><a href="#listing_reqtab4" onclick="myFunction('4')" data-toggle="tab" aria-expanded="false">Recheck(<?php echo $res_countrecheck->totalrecheck; ?>)</a></li>
                     </ul>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                     <h5 class="fw-bolder m-0 pt-1 text-center">Additional Invoice</h5>
                  </div>
                  <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" id="excelbtn" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="raise_additional_invoice.php" class="btn btn-primary btn-xs fw-bolder">Raise</a>
                        <a href="new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                     </div>
                  </div>
               </div>

               <div class="panel-body p-0">
                  <div class="tab-content">
                     <div class="tab-pane fade active in" id="listing_reqtab">
                        <div class="panel-heading">
                           <div class="row">
                              <form class="" name="search" method="get" action="">
                                 <input type="hidden" id="tabid" name="tabid">
                                 <div class="form-row">
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <input type="date" name="ddate" class="form-control" id="from_date" value="" placeholder="Invoice Form Date">
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <input type="date" name="ddate" class="form-control" id="to_date" value="" placeholder="Invoice To Date" onchange="myFunction();">
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <select class="form-control select2" name="customer_id" id="customer_id" onchange="myFunction();">
                                            <option value="">---Select Customer---</option>
                                            <?php 
                                                $sql = "SELECT x.* FROM `fin_customers` x WHERE x.`status` = '1' AND x.`cust_status`='1' and x.`group_subtype`='11'  ";
                                                $res = mysqli_query($con, $sql);
                                                    if(mysqli_num_rows($res) > 0) {
                                                    while($row = mysqli_fetch_object($res)) {
                                                        echo "<option value='".$row->id."'>".$row->companynm."</option>"; 
                                                    }
                                                } 
                                                ?>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <input type="text" name="invoice-no" id="invoice-no" class="form-control" placeholder="Enter Invoice no" onchange="myFunction();">
                                       </div>
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 text-center">
                                       <div class="">
                                          <a href="additional_invoice.php" class="btn btn-bitbucket"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                       </div>
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6 p-0">
                                       <div class="num_rows">
                                          <select class="form-control" name="state" id="maxRows">
                                             <option value="10">10</option>
                                             <option value="25">25</option>
                                             <option value="50">50</option>
                                             <option value="100">100</option>
                                             <option value="200">200</option>
                                             <option value="5000">Show ALL Rows</option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-sm-3 col-xs-6">
                                       <div class="form-group input-group">
                                          <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                             <span class="input-group-btn"><button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button></span>
                                       </div>
                                    </div>
                                 </div>
                              </form>
                           </div>
                        </div>
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered table-hover" id="listing_tableID">
                              <thead class="bg-dark">
                                 <tr>
                                    <th class="sorting">SN</th>
                                    <th class="text-center sorting">INVOICE DATE</th>
                                    <th class="text-center sorting">INVOICE NO</th>
                                    <th class="text-center sorting">RAISED BY</th>
                                    <th class="text-center sorting">CUSTOMER</th>
                                    <th class="text-center sorting">AMOUNT</th>
                                    <th class="text-center sorting">TRANSPORTER</th>
                                    <th class="text-center sorting">VEHICLE</th>
                                    <th class="text-center sorting">DRIVER</th>
                                    <th class="text-center sorting">DRIVER NO</th>
                                    <th class="text-center sorting">STATUS</th>
                                    <th class="text-center sorting">ACTION</th>
                                 </tr>
                              </thead>
                              <tbody id="resultDetails">
                                 <?php
                                    $i = 1;
                                    $sql = mysqli_query($con, "SELECT a.*,a.created_by as created,SUM(p.total_amt) as totalAmnt,e.companynm,emp.fullname as createdBy FROM crmwtp_dispatch_details as a LEFT JOIN crmwtp_po_items as p on a.direct_invoice_id = p.direct_invoice_id LEFT JOIN fin_customers as e on a.customer = e.id LEFT JOIN mstr_emp as emp on emp.id = a.created_by WHERE a.status = '1' AND a.direct_invoice_id != '0' GROUP BY a.direct_invoice_id ORDER BY a.direct_invoice_id DESC");
                                    while($result = mysqli_fetch_object($sql)) {
                                 ?>
                                 <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $result->invoice_date; ?></td>
                                    <td><a href="view_additional_invoice.php?invoice_id=<?php echo $result->direct_invoice_id; ?>" class="fw-bolder"><?php echo $result->invoice_no; ?></a></td>
                                    <td><?php echo $result->createdBy; ?></td>
                                    <td><?php echo $result->companynm; ?></td>
                                    <td><?php echo $result->totalAmnt; ?></td>
                                    <td><?php echo $result->transporter; ?></td>
                                    <td><?php echo $result->vehicle_no; ?></td>
                                    <td><?php echo $result->driver_name; ?></td>
                                    <td><?php echo $result->driver_contno; ?></td>
                                    <td>
                                       <?php 
                                       if($result->dispatch_status == '0') {
                                          echo "Pending";
                                       } elseif($result->dispatch_status == '1') {
                                          echo "Approved";
                                       } else {
                                          echo "Rejected";
                                       }
                                       ?>
                                    </td>
                                    <td><a href="view_additional_invoice.php?invoice_id=<?php echo $result->direct_invoice_id; ?>" class="fw-bolder btn btn-info mr-1">View</a>
                                    <?php if($result->dispatch_status == '0' && $result->created == $_SESSION['ERP_SESS_ID']) { ?>
                                    <a href="edit_additional_invoice.php?invoice_id=<?php echo $result->direct_invoice_id; ?>" class="fw-bolder btn btn-primary">Edit</a></td>
                                    <?php } ?>
                                 </tr>
                                 <?php } ?>
                              </tbody>
                           </table>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                               <div class="rows_count"></div>
                            </div>
                           <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                               <div class='pagination-container'>
                                  <nav>
                                     <ul class="pagination">
                                     <!--    <li class="page-item disabled">
                                           <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                                        </li>
                                        <li class="page-item  active"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item"><a class="page-link" href="#">Next</a></li> -->
                                     </ul>
                                     <ul class="pagination1"></ul>
                                  </nav>
                               </div>
                            </div>
                       </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>

<script>
//tooltip mouseover PDF / xsl
$(function() {
    $('[data-toggle="tooltip"]').tooltip()
});


// Table column filter dynamic 
$(document).ready(function() {
   $('#excelbtn').click(function(){
      $("#listing_tableID").table2excel({
         filename: "additional_invoice_excel",
         extend: 'csv'
      });
   });

    //GET ALL COLUMN NAMES
    let th = $('#listing_tableID th').map(function() {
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
                $('#listing_tableID td, #listing_tableID th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
                $('#listing_tableID td, #listing_tableID th').hide();
                $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('#listing_tableID td, #listing_tableID th').toggle(status);
        } else {
            $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' +
                (th.indexOf(value) + 1) + ')').toggle();
        }
    }
    $form.on('change', toggleColumn);
});

$(".table_filtericon").click("on", function() {
    $(".table_column_filter").toggleClass("open");
});
$( document ).ready(function() {
    intValue = '11';
    myFunction(intValue);
});
function myFunction(intValue = '') {
   if (intValue == '') {
      var intValue = $("#tabid").val();
   }
   
   var fromDate      = $("#from_date").val();
   var toDate        = $("#to_date").val();
   var customerId    = $("#customer_id").val();
   var invoiceno     = $("#invoice-no").val();
   $("#tabid").val(intValue);
   
   var dataString  = 'intValue=' + intValue + '&fromDate=' + fromDate + '&toDate=' + toDate + '&customerId=' + customerId + '&invoiceno=' + invoiceno;
   $.ajax({
      type: "POST",
      url: "direct_sales_function.php",
      data: dataString,
      success: function(data) {
         var res = JSON.parse(data);
         $('#resultDetails').html(res.data);
         $('#tab-res-id').html(res.msg);
      }
   });
}
function downloadpdf() {
   var intValue      = $("#tabid").val();
   var fromDate      = $("#from_date").val();
   var toDate        = $("#to_date").val();
   var customerId    = $("#customer_id").val();
   var invoiceno     = $("#invoice-no").val();
   window.location.replace("<?php echo SITE_URL; ?>/basic/crmwtp/download_additional_invoice_pdf.php?intValue=" + intValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&customerId=" + customerId + "&invoiceno=" + invoiceno);
}
function downloadexcel() {
   var intValue      = $("#tabid").val();
   var fromDate      = $("#from_date").val();
   var toDate        = $("#to_date").val();
   var customerId    = $("#customer_id").val();
   var invoiceno     = $("#invoice-no").val();
   window.location.replace("<?php echo SITE_URL; ?>/basic/crmwtp/download_additional_invoice_excel.php?intValue=" + intValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&customerId=" + customerId + "&invoiceno=" + invoiceno);
}
</script>