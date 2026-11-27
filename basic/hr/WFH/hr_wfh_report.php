<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../workflownotif.php');
   include_once('../../approvalmatrixfunction.php');
?>
<?php require_once '../../new_header.php';?>
<!-------script for download------------------>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>

<!----------------------->
<!-- Data tables start-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!--  Data tables end// -->
<script>
   $(document).ready(function() { 
   $('#wfhactive').DataTable();
   $('#wfhclosed').DataTable();
   })
</script>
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
   .dropdown-menu{
   right: 0;
   padding: 0;
   box-shadow: unset;
   border: unset;
   top: 60px;
   }   
   #listing_tableID th,
   #listing_tableID td {
   display: none;
   }
   #listing_tableID th.actv,
   #listing_tableID td.actv {
   display: table-cell;
   }
   #listing_tableID thead {
   position: inherit;
   }
  .table-responsive {
    overflow-x: auto!important;
}
</style>
<div id="page-wrapper">
<section class="top-sec animatePageIn" id="pageContent">
   <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
         <div class="panel tabbed-panel panel-info">
            <div class="panel-heading clearfix p-0">
               <form method="post" id="excelpdfrm">
                  <input type="hidden" name="action" id="axntype" value="lcreport">
                  <input type="hidden" id="type" name="type" value="">
               <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                  <ul class="nav nav-tabs">
                     <li class="active"><a href="#tab-info-1" onclick="getPaginationn('1')" data-toggle="tab" aria-expanded="true">WFH ACTIVE</a></li>
                     
                     <li class=""><a href="#tab-info-2" onclick="getPaginationn('2')"data-toggle="tab" aria-expanded="false">WFH CLOSED </a>
                     </li>
                  </ul>
               </div>
               <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                  <h5 class="fw-bolder text-center">WFH REPORT PAGE </h5>
                  <marquee><p class="mb-0 text-danger">WFH Report View WFH Report View</p></marquee>
               </div>

               <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                  <div class="list_icon text-right mr-1">
                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_all()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                     <input type="hidden" id="tabValue" value="">
                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_all()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>
                     
                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" id="excelbtn"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                     <!-- <a href="new_report.php" class="btn btn-primary btn-xs fw-bolder">Report page</a> -->
                     <!-- <a href="hr_wfh_form.php" class="btn btn-primary btn-xs fw-bolder">Raise</a> -->
                     <!-- <a href="hr_wfh_reconcile_form.php" class="btn btn-primary btn-xs fw-bolder">Reconcile</a> -->
                  </div>
               </div>
            </form>
            </div>
            <div class="panel-body p-0">
               <div class="tab-content">
                  <div class="tab-pane fade active in" id="tab-info-1">
                     <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover w-100 table-one" id="wfhactive">
                           <thead class="bg-dark">
                              <tr>
                                 <th class="sn">S/N</th>
                                 <th class="invoicenum">EMPLOYEE NAME</th>
                                 <th class="text-center rwqno">DEPARTMENT</th>
                                 <th class="text-center pi">LOCATION</th>
                                 <th class="invoicenum">DEPARTMENT HEAD</th>
                                 <th class="text-center rwqno">REPORTING AUTHORITY</th>
                                 <th class="text-center rwqno">EMPLOYEE CODE</th>
                                 <th class="text-center status">DESIGNATION</th>
                                 <th class="text-center operations">WFH FROM DATE</th>
                                 <th class="text-center operations">WFH TO DATE</th>
                                 <th class="text-center operations">RAISED BY </th>
                                 <th class="text-center operations">RAISED DATE</th>
                                 <th class="text-center operations">WFH STATUS</th>
                                 <th class="text-center operations">APPROVAL STATUS</th>
                                 <th class="text-center viewp">OPERATIONS</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                                 $sl=1;
                                 $currentdt = date("Y-m-d");
                                 $created_by = $_SESSION['ERP_SESS_ID'];
                                 $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname,a.extension_dt,a.termination_dt FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z,hr_wfh_reconcile_hist a WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.id=a.wfh_id AND x.from_dt <= '$currentdt' AND x.to_dt >= '$currentdt' AND ((x.to_dt < a.extension_dt) OR (x.to_dt > a.termination_dt)) AND x.status=1 ORDER BY id DESC");
         
                                   while ($row = mysqli_fetch_object($result)) {
                                 ?>
                              <tr>
                                 <td><?php echo $sl++; ?></td>
                                 <td><?php echo $row->fullname;?>
                                 </td>
                                 <td>
                                    <?php  
                                       $dept_id=$row->dept_id;
                                       $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id='$dept_id' and id !=0");
                                       $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?>
                                 </td>
                                 <td><?php  
                                    $location_id=$row->loc_id;
                                    $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id='$location_id' and id !=0");
                                    $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?>
                                 </td>
                                 <td><?php  
                                    $dept_head=$row->dep_head;
                                    $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
                                    //echo "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'";
                                    $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                 <td><?php  
                                    $reporting_person=$row->ra;
                                    $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$reporting_person'");
                                    $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
                                 </td>
                                 <td><?php echo $row->employee_id; ?></td>
                                 <td><?php echo $row->designation;?></td>
                                 <td><?php echo $row->from_dt; ?></td>
                                 <td><?php echo $row->to_dt; ?></td>
                                 <td><?php  
                                    $createdby=$row->created_by;
                                    $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                      $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                 <td><?php echo $row->created_on; ?></td>
                                 <td><?php 
                                  ?>
                                     <?php
                                        $stage_no = $row->stage; 
                                        $stat = $row->status; 
                                        $url = 'hr/WFH/hr_wfh_list.php';
                                        $menuid = getMenuById($con,$url); // provide menu id
                                        $array =  payliststatus($con,$menuid,$stage_no,$stat);;
                                        $status = $array[0];
                                        $color = $array[1];
                                     ?>
                                     <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                 </td>
                                 <td>
                                    <?php
                                    $currentdt = date("Y-m-d");
                                    $from_dt= $row->from_dt;
                                    $to_dt = $row->to_dt;
                                    if($from_dt <= $currentdt && $to_dt >= $currentdt){
                                        echo "ACTIVE";
                                    }else{
                                        echo "CLOSED";
                                    }
                                    ?>
                                 </td>
                                 <td class="text-center viewp">
                                   <a href="hr_wfh_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                 </td>
                              </tr>
                              <?php
                                 $i++;    
                                    } 
                                 ?> 
                           </tbody>
                        </table>
                     </div>
                  </div>
                  <div class="tab-pane fade" id="tab-info-2">
                     <div class="table-responsive">
                          <table class="table table-striped table-bordered table-hover w-100 table-one" id="wfhclosed">
                           <thead class="bg-dark">
                              <tr>
                                 <th class="sn">S/N</th>
                                 <th class="invoicenum">EMPLOYEE NAME</th>
                                 <th class="text-center rwqno">DEPARTMENT</th>
                                 <th class="text-center pi">LOCATION</th>
                                 <th class="invoicenum">DEPARTMENT HEAD</th>
                                 <th class="text-center rwqno">REPORTING AUTHORITY</th>
                                 <th class="text-center rwqno">EMPLOYEE CODE</th>
                                 <th class="text-center status">DESIGNATION</th>
                                 <th class="text-center operations">WFH FROM DATE</th>
                                 <th class="text-center operations">WFH TO DATE</th>
                                 <th class="text-center operations">RAISED BY </th>
                                 <th class="text-center operations">RAISED DATE</th>
                                 <th class="text-center operations">WFH STATUS</th>
                                 <th class="text-center operations">APPROVAL STATUS</th>
                                 <th class="text-center viewp">OPERATIONS</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                                 $sl=1;
                                 $currentdt = date("Y-m-d");
                                 $created_by = $_SESSION['ERP_SESS_ID'];
                                 $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.from_dt > '$currentdt' AND x.to_dt > '$currentdt' ORDER BY x.id DESC");
                                 
                                   while ($row = mysqli_fetch_object($result)) {
                                 ?>
                              <tr>
                                 <td><?php echo $sl++; ?></td>
                                 <td><?php echo $row->fullname;?>
                                 </td>
                                 <td>
                                    <?php  
                                       $dept_id=$row->dept_id;
                                       $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id='$dept_id' and id !=0");
                                       $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?>
                                 </td>
                                 <td><?php  
                                    $location_id=$row->loc_id;
                                    $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id='$location_id' and id !=0");
                                    $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?>
                                 </td>
                                 <td><?php  
                                    $dept_head=$row->dep_head;
                                    $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
                                    //echo "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'";
                                    $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                 <td><?php  
                                    $reporting_person=$row->ra;
                                    $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$reporting_person'");
                                    $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
                                 </td>
                                 <td><?php echo $row->employee_id; ?></td>
                                 <td><?php echo $row->designation;?></td>
                                 <td><?php echo $row->from_dt; ?></td>
                                 <td><?php echo $row->to_dt; ?></td>
                                 <td><?php  
                                    $createdby=$row->created_by;
                                    $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                      $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                 <td><?php echo $row->created_on; ?></td>
                                 <td><?php 
                                  ?>
                                     <?php
                                        $stage_no = $row->stage; 
                                        $stat = $row->status; 
                                        $url = 'hr/WFH/hr_wfh_list.php';
                                        $menuid = getMenuById($con,$url); // provide menu id
                                        $array =  payliststatus($con,$menuid,$stage_no,$stat);;
                                        $status = $array[0];
                                        $color = $array[1];
                                     ?>
                                     <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                 </td>
                                 <td>
                                    <?php
                                    $currentdt = date("Y-m-d");
                                    $from_dt= $row->from_dt;
                                    $to_dt = $row->to_dt;
                                    if($from_dt > $currentdt && $to_dt > $currentdt){
                                        echo "CLOSED";
                                    }else{
                                        echo "ACTIVE";
                                    }
                                    ?>
                                 </td>
                                 <td class="text-center viewp">
                                   <a href="hr_wfh_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                 </td>
                              </tr>
                              <?php
                                 $i++;    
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
</section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php');?>
<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });
   // $("#data_Tbl").dataTable();
    $('.checkAll').change(function() {
         if (this.checked) {
             $('#listing_tableID th, #listing_tableID td').addClass('actv');
             $('.toggles :checkbox').prop('checked', false);
             
         } else {
             $('#listing_tableID th, #listing_tableID td').removeClass('actv');
             $('.toggles :checkbox').prop('checked', true); 
         }
     });
     $(document).ready(function () {
        getPaginationn(1);
         $('#listing_tableID th, #listing_tableID td').addClass('actv');
         $('.toggles :checkbox').prop('checked', true);
         let $form = $('.toggles');
         function toggleColumn(event) {
             let $checkbox = $(event.target);
             let value = $checkbox.val();
             let $target = $(`.${value}`);
             if ($checkbox.is(':checked')) {
                 $target.addClass('actv');
             } else {
                 $target.removeClass('actv');
                 $('.checkAll:checkbox').prop('checked', false);
             }
         }
         $form.on('change', toggleColumn);
     });
</script>
<script>
   getPagination('#listing_tableID');
   function getPagination(table) {
      $('#maxRows').on('change', function () {
         $('.pagination').html(''); // reset pagination div
         var trnum = 0; // reset tr counter 
         var maxRows = parseInt($(this).val()); // get Max Rows from select option
   
         var totalRows = $(table + ' tbody tr').length; // numbers of rows 
         $(table + ' tr:gt(0)').each(function () { // each TR in  table and not the header
            trnum++; // Start Counter 
            if (trnum > maxRows) { // if tr number gt maxRows
               $(this).hide(); // fade it out 
            }
            if (trnum <= maxRows) {
               $(this).show();
            } // else fade in Important in case if it ..
         }); //  was fade out to fade it in 
         if (totalRows > maxRows) { // if tr total rows gt max rows option
            var pagenum = Math.ceil(totalRows / maxRows); // ceil total(rows/maxrows) to get ..  
            //  numbers of pages 
            for (var i = 1; i <= pagenum;) { // for each page append pagination li 
               $('.pagination').append('<li data-page="' + i + '">\
                     <span>' + i++ + '<span class="sr-only">(current)</span></span>\
                   </li>').show();
            } // end for i 
         } // end if row count > max rows
         $('.pagination li:first-child').addClass('active'); // add active class to the first li 
         //SHOWING ROWS NUMBER OUT OF TOTAL DEFAULT
         showig_rows_count(maxRows, 1, totalRows);
         //SHOWING ROWS NUMBER OUT OF TOTAL DEFAULT
         $('.pagination li').on('click', function (e) {
            e.preventDefault();
            var pageNum = $(this).attr('data-page');
            var trIndex = 0;
            $('.pagination li').removeClass('active');
            $(this).addClass('active');
            //SHOWING ROWS NUMBER OUT OF TOTAL
            showig_rows_count(maxRows, pageNum, totalRows);
            //SHOWING ROWS NUMBER OUT OF TOTAL
            $(table + ' tr:gt(0)').each(function () { // each tr in table not the header
               trIndex++; // tr index counter 
               // if tr index gt maxRows*pageNum or lt maxRows*pageNum-maxRows fade if out
               if (trIndex > (maxRows * pageNum) || trIndex <= ((maxRows * pageNum) - maxRows)) {
                  $(this).hide();
               } else {
                  $(this).show();
               } //else fade in 
            }); // end of for each tr in table
         });
      });
   }
   function FilterkeyWord_all_table() {
      //alert('hi');
      // Count td if you want to search on all table instead of specific column
      var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
      // Declare variables
      var input, filter, table, tr, td, i;
      input = document.getElementById("search_input_all");
      var input_value = document.getElementById("search_input_all").value;
      filter = input.value.toLowerCase();
      if (input_value != '') {
         table = document.getElementById("listing_tableID");
         tr = table.getElementsByTagName("tr");
         // Loop through all table rows, and hide those who don't match the search query
         for (i = 1; i < tr.length; i++) {
            var flag = 0;
            for (j = 0; j < count; j++) {
               td = tr[i].getElementsByTagName("td")[j];
               if (td) {
                  var td_text = td.innerHTML;
                  if (td.innerHTML.toLowerCase().indexOf(filter) > -1) {
                     //var td_text = td.innerHTML;  
                     //td.innerHTML = 'shaban';
                     flag = 1;
                  } else {
                     //DO NOTHING
                  }
               }
            }
            if (flag == 1) {
               tr[i].style.display = "";
            } else {
               tr[i].style.display = "none";
            }
         }
      } else {
         //RESET TABLE
         $('#maxRows').trigger('change');
      }
   }
</script>
<script>
   function getPaginationn(intValue) {
      $("#tabValue").val(intValue);
      }

   $('#excelbtn').click(function(){
      var tabValue = $('#tabValue').val();
      //alert(tabValue);
      if(tabValue == 1){
         $("#wfhactive").table2excel({
            filename: "wfh_report(active)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 2){
         $("#wfhclosed").table2excel({
            filename: "wfh_report(closed)_excel",
            extend: 'csv'
         });
      }
      });
   function downloadexcel_all() {
        var tabValue = $('#tabValue').val();
        //alert(tabValue);
        var alltabId = 1;
         window.location.replace("<?php echo SITE_URL; ?>/basic/hr/WFH/wfhreportcsv.php?tabValue=" + tabValue+ "&alltabId=" + 1  );
    }
    function downloadpdf_all() {
        var tabValue = $('#tabValue').val();
        var alltabId = 1;
         window.location.replace("<?php echo SITE_URL; ?>/basic/hr/WFH/wfhreportpdf.php?tabValue=" + tabValue+ "&alltabId=" + 1  );
    }
   </script>
