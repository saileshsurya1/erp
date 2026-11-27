<?php
require_once "../../auth.php";
require_once "../../config.php";
require_once "attendance_function.php";
date_default_timezone_set("Asia/Kolkata");
?>
<?php
$d = cal_days_in_month(CAL_GREGORIAN, $_POST["month"], $_POST["year"]);
$yr = $_POST["year"];
$mnth = $_POST["month"];
$montharray = [$yr, $mnth];
$yrmonth = implode("-", $montharray);
$mnthnm = date("F", strtotime($yrmonth));
$msdt = date("Y-m-01", strtotime($yrmonth));
$mldt = date("Y-m-t", strtotime($yrmonth));
?>
<style>
  .table-responsive {
    overflow: scroll;
    height: 35em;
  }
  .table-responsive th {
    position: sticky;
    top: 0;
    white-space: nowrap;
  }

  thead tr th {
    padding: 10px 40px;
    z-index: 10;
  }

  thead tr:first-child th {
    background-color: #ddd; /* Dark background color */
  }

  .table-responsive td {
    white-space: nowrap;
  }

  .table-responsive .stickones th{  
     position: sticky;
     top: 0px;
     z-index: 10;
  }
  .notfound{
    display: none;
  }
  <?php if (in_array($_SESSION["ERP_SESS_ID"], ["43"]))
  { ?>
    .table-responsive .stickones th{  
       top: 30px;
     }
   <?php
  } ?>
</style>
<script>
   $(document).ready(function() { 
    // startclock ();
     $('.tbl').DataTable();
   })
</script>

<div class="container-fluid">
  <div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
      <form method="post" action="all_download_csv_report.php">
        <input type="hidden" name="org" value="<?php echo $_POST["orgntn"]; ?>" />
        <input type="hidden" name="loc" value="<?php echo $_POST["loc"]; ?>" />
        <input type="hidden" name="month" value="<?php echo $_POST["month"]; ?>" />
        <input type="hidden" name="year" value="<?php echo $_POST["year"]; ?>" />
      </form>
    </div>
  </div>
  <div class="row">
    <div id="skDataTable1" class="skDataTable">
      <div class="panel panel-default">                   
        <script>
          function printlist(divname){

             var divToPrint=document.getElementById(divname);
             var newWin=window.open('','Print-Window');
             newWin.document.open();
             newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td colspan="3" align="center"><strong>Month: <?php echo $currmont; ?></strong></td></tr><tr><td align="center"><strong>Total Working Days: <?php echo $d; ?></strong></td><td align="center"><strong>Total Employee Processed: <?php echo $process; ?></strong></td><td align="center"><strong>Total Employee Pending: <?php echo $emp_count; ?></strong></td></tr></table>'+divToPrint.innerHTML+'</body></html>');
             newWin.document.close();
             setTimeout(function(){newWin.close();},10);
             }
        </script>        
        <?php
           $basicdtls = ["SL. NO", "EMPLOYEE NAME", "EMP ID", "ORGANISATION", "LOCATION", "LOCATION TYPE", "DEPARTMENT", "YEAR", "MONTH", ];
             for($i = 1;$i <= $d;$i++){
                $monthdays[] = "DAY " . $i;
              }
           $attdtls = ["PRESENT", "ABSENT", "OFF DAYS", "OD", "TOTAL", "FL", "HL", "AP", "AB", "LV BALANCE", "LA", "AO", "LD", "LCB", "PRESENT DAYS", ];
           $tharray = array_merge($basicdtls, $monthdays, $attdtls);
           $count= sizeof($tharray);
          ?>
           <div class="table-responsive">
              <table class="table table-striped table-bordered table-hover" id="monthly_table" style='padding:5px;'>                        
                <thead>               
                  <tr class="stickones"> 
                     <?php foreach ($tharray as $value)
                       {
                            echo '<th scope="col" class="sorting"><strong>' . $value . "</strong></th>";
                        } ?>                                                  
                  </tr>
                </thead>
                <tbody id="getAttDetailsAjax">
                </tbody>  
              </table> 
           </div>                                                
            <!-- /.table-responsive -->                                
     
        <!-- /.panel-body -->
      </div>
    </div>
        <!-- /.panel -->
  </div>                          
</div>
                
 <script>
        //tooltip mouseover PDF / xsl
        $(function () {
           $('[data-toggle="tooltip"]').tooltip()
        });
        // Table column filter dynamic 
        $(document).ready(function () {
          //GET ALL COLUMN NAMES
          let th = $('#monthly_table th').map(function () {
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
                $('#monthly_table td, #monthly_table th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
              } else {
                $('#monthly_table td, #monthly_table th').hide();
                $('.table_column_filter .toggles :checkbox').prop('checked', false);
              }
              $('#monthly_table td, #monthly_table th').toggle(status);
            } else {
              $('#monthly_table td:nth-child(' + (th.indexOf(value) + 1) + '), #monthly_table th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });
        
        $(".table_filtericon").click("on", function(){
            $(".table_column_filter").toggleClass("open");
        });   
  </script>
  <script type="text/javascript">
    
    // Sorting data
      $('.sorting').click(function () {
         var table = $(this).parents('table').eq(0)
         console.log(table);
         var rows = table.find('tr:gt(0)').toArray().sort(comparer($(this).index()))
         this.asc = !this.asc
         if (!this.asc) {
            rows = rows.reverse()
         }
         for (var i = 0; i < rows.length; i++) {
            table.append(rows[i])
         }
      })
      function comparer(index) {
         return function (a, b) {
            var valA = getCellValue(a, index), valB = getCellValue(b, index)
            return $.isNumeric(valA) && $.isNumeric(valB) ?
               valA - valB : valA.localeCompare(valB)
         }
      }
      function getCellValue(row, index) {
         return $(row).children('td').eq(index).html()
      }

  </script>





