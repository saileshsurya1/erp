<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once ('../../new_header.php');
require_once ('../../approvalmatrixfunction.php');
unset($_SESSION['maxRow']);
?>  
<title>Manage Supplier : Suryam Group</title>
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

   table th.sorting:after,
   table th.sorting.asc:after,
   table th.sorting.desc:after {
      float: none;
      font-family: "Font Awesome 6 Pro";
      color: rgba(50, 50, 50, .5);
      margin-left: 0.5em;
   }

   table th.sorting:after {
      content: "\f0dc";
   }

   table th.sorting.asc:after {
      content: "\f0de";
   }

   table th.sorting.desc:after {
      content: "\f0dd";
   }

   table th.actv,
   table td.actv {
      display: table-cell;
      white-space: nowrap;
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
      position: relative;
      display: inline-block;
   }

   .dropdown-filter-icon:hover {
      cursor: pointer;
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
      box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
      z-index: 1;
      padding-bottom: 5px;
      padding-top: 5px;
      padding-right: 5px;
      padding-left: 5px;
      top: 26px;
   }

   .dropdown-filter-content div {
      margin-top: 5px;
      margin-left: 5px;
      margin-right: 5px;
      margin-bottom: 5px;
   }

   .dropdown-filter-content div.dropdown-filter-search {
      margin-bottom: 10px;
      margin-top: 10px;
   }

   .dropdown-filter-content div.dropdown-filter-sort {
      padding-top: 5px;
      padding-bottom: 5px;
   }

   .dropdown-filter-content div.dropdown-filter-sort:hover {
      background-color: #e1e5e7;
      cursor: pointer;
   }

   .dropdown-filter-content div.dropdown-filter-sort span {
      margin-right: 5px;
      margin-left: 5px;
      margin-top: 5px;
      margin-bottom: 5px;
      color: #000000;
   }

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

      /*table sticky Deenabandhu*/
   table thead{
    position: sticky;
    top: 0px;
    z-index: 999;
    background: #f9f9f9;
   }
   .table-responsive {
      overflow-x: unset;
      }
     @media (min-width: 320px) and (max-width: 767px){
        table thead{
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
       }
    }
     /*table sticky End*/
</style>
            
        <div id="page-wrapper">
            <section class="top-sec">
                <form name="search" method="post" action="view_mstr_supplier_dwnld.php">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 mt-3">
                        <div class="panel tabbed-panel panel-info">
                            <div class="panel-heading clearfix p-0">
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                              <?php 
                              $result = mysqli_query($con,"SELECT x.*, a.`fullname` FROM `pur_supplier` x LEFT JOIN `mstr_emp` a ON a.`id` = x.`created_by`  WHERE  x.`status`='1'");
                             $cnt_all = mysqli_num_rows($result);
                             
                              ?>
                                <ul class="nav nav-tabs" id="tab">
                                    <li class="active">
                                        <a id="#tab_default1" data-id="1" href="javascript:void(0)">ALL <span class="badge"><?php echo $cnt_all; ?> </span></a> 
                                     </li>
                                     <!--<li>
                                        <a id="#tab_default2" data-id="2" href="javascript:void(0)">MY PENDING <span class="badge"><?php //echo $cnt_pend; ?> </span></a> 
                                     </li>
                                     <li>
                                        <a id="#tab_default3" data-id="3" href="javascript:void(0)">APPROVED <span class="badge"><?php //echo $cnt_folwp; ?> </span></a>
                                     </li>-->
                                     <input type="hidden" name="tab-pane" id="tab-pane" value="1" />
                              </ul>                                
                             </div>                             
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <h5 class="fw-bolder m-0 pt-1 text-center">Manage Supplier</h5>
                             </div>                             
                             <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">                                
                                <div class="list_icon text-right mr-1"> 
                                  <a class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF" onclick="return pdfWithMstrSupplier();"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>                               
                                     <button type="button" id="all_xl_dwnl"  onClick="return excelWithAll(1);" title="Download All Excel" class="alert-info border-0 btn btn-social-icon"
                                        data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                                     <button type="submit" title="Download Excel" class="alert-info border-0 btn btn-social-icon"
                                        data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                                        <a href="add_supplier.php" class="btn btn-primary btn-xs fw-bolder">ADD SUPPLIER</a>
                                  </div>                               
                             </div>                             
                          </div>
                      
                          <div class="panel-body p-0">                    
                            <div class="panel-heading">                           
                                 <div class="form-row">
                                                                        
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <select name="supplier_name" id="supplier_name" class="form-control select2">
                                             <option value=""> Supplier Name</option>
                                             <?php $fetchemp = mysqli_query($con, "SELECT `id`,`supplier_name` FROM `pur_supplier` WHERE `status`='1' GROUP BY `supplier_name`");
                                                while ($fetch = mysqli_fetch_object($fetchemp)) { ?>
                                                <option value="<?php echo $fetch->supplier_name; ?>">
                                                   <?php echo $fetch->supplier_name; ?></option>
                                             <?php
                                             } ?>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                       <div class="form-group mb-1">
                                          <input type="text" name="contact_name" id="contact_name" class="form-control" placeholder="Contact Name." />
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                       <div class="form-group mb-1">
                                          <input type="text" name="contact_no" id="contact_no" class="form-control" placeholder="Contact No." />
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                       <div class="form-group mb-1">
                                          <select name="desgnt" id="desgnt" class="form-control select2">
                                                <option value="">Designation</option>
                                                <?php $fetchemp = mysqli_query($con,"SELECT `dsgntn` FROM `pur_supplier` WHERE `status`='1'"); 
                                                   while($fetchemprs = mysqli_fetch_object($fetchemp))
                                                   { ?>
                                                <option value="<?php echo $fetchemprs->dsgntn; ?>"><?php echo $fetchemprs->dsgntn; ?></option>
                                                <?php } ?>
                                             </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                       <div class="form-group mb-1">
                                          <input type="text" name="email" id="email" class="form-control" placeholder="Email" />
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                       <div class="form-group mb-1">
                                          <input type="text" name="pan" id="pan" class="form-control" placeholder="PAN" />
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                       <div class="form-group mb-1">
                                          <input type="text" name="tin" id="tin" class="form-control" placeholder="TAN" />
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="raised_by" id="raised_by" class="form-control select2">
                                                 <option value="">-- Select Raised By --</option>
                                                <?php echo getallEmployeeselectOption($con);
                                                /*$fetchemp = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'"); 
                                                   while($fetchemprs = mysqli_fetch_object($fetchemp))
                                                   { ?>
                                                <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                <?php }*/ ?>
                                             </select>
                                          </div>
                                       </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <div class="input-group">
                                             <input type="text" name="fdate" class="form-control" id="id_0" value="" placeholder="Date From">
                                             <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <div class="input-group">
                                             <input type="text" name="edate" class="form-control" id="id_1" value="" placeholder="Date To">
                                             <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                       <div class="text-center">
                                          <input type="button" name="srcbtn" value="Search"
                                             class="btn btn-success form-control" onClick="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)">
                                       </div>
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                       <div class="num_rows mb-1">
                                          <!--Show Numbers Of Rows -->
                                          <select class="form-control" name="state" id="maxRows" onChange="getDataWithSelectEntries(0, this.value, document.getElementById('tab-pane').value)">
                                             <option value="10" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '10') { echo "selected";} ?>>10</option>
                                             <option value="25" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '25') {echo "selected";} ?>>25</option>
                                             <option value="50" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '50') { echo "selected";} ?>>50</option>
                                             <option value="100" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '100') { echo "selected";} ?>>100</option>
                                             <option value="200" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '200') { echo "selected";} ?>>200</option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                       <div class="input-group mb-1 custom-search-form">
                                          <input type="text" class="form-control" id="search_input_all"  name="search_input_all" onblur="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)" placeholder="Search...">
                                          <span class="input-group-btn">
                                             <button class="btn btn-primary" type="button">
                                                <i class="fa fa-search"></i>
                                             </button>
                                          </span>
                                       </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-3 col-xs-6">
                                       <div class="pull-right">
                                          <a class="btn btn-bitbucket mr-2 pull-left" href="mng_supplier.php"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                          <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-filter btn btn-success form-control"
                                             aria-hidden="true"></i></span>
                                          <div class="table_column_filter">
                                             <div class="toggles">
                                                <label>
                                                   <input type="checkbox" value="all">
                                                   <span>All</span>
                                                </label>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                </div>
                           </div>  
                       </form>
                        <?php 
                    if(isset($_GET['msg'])) { echo '<strong class="text-success p-3">'.$_GET['msg'].'</strong>'; }
                ?>                      
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade in active" id="tab_default1"> 
                                <div class="table-responsive w-100">
                                    <table class="table table-striped table-bordered" id='pro_id1'>
                                        <thead> 
                                            <tr class="bg-dark">                                                        
                                                <th class="sorting" id="id">Sl. No.</th>
                                                <th class="sorting" id="supplier_name">Supplier</th>
                                                <th class="sorting" id="contact_name">Contact Person</th>
                                                <th class="sorting" id="desgn">Designation</th>
                                                <th class="sorting" id="contact_no">Contact No.</th>
                                                <th class="sorting" id="mail">Email</th>
                                                <th class="sorting" id="tin">TIN</th>
                                                <th class="sorting" id="pan">PAN</th>
                                                <th  class="sorting" id="fullname">Created By</th> 
                                                <th>Created On</th>
                                                <th class="text-center" id="login_id">Login ID</th>
                                                <th class="sorting">Operations</th>
                                                <th class="sorting">Type</th>
                                            </tr>
                                        </thead>
                                         <tbody id="homePageView1">
                                          <?php $result1 = "SELECT x.*, a.`fullname` FROM `pur_supplier` x LEFT JOIN `mstr_emp` a ON a.`id` = x.`created_by`  WHERE  x.`status`='1'";
                                          ?>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                              </div>
                           </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div> 
               </div>                         
                 <!-- //Body Ends Here -->      
            </div>
            </section>
                <!-- /.row -->
      </div>
                <!-- /#page-wrapper -->
    <div id="supplierModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="supplierModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="supplierModalLabel">Linking Overseas Supplier</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                    <div class="modal-body">
                        <form id="supplierForm" method="get">
                            <input type="hidden" name="old_id" id="modalOldId">
                            <div class="row">
                                <div class="col-lg-6 col-md-8 col-sm-12 col-xs-12">
                                    <div class="form-group mb-1">
                                        <label for="supplierSelect">Select Supplier</label>
                                        <select name="supplier_id" id="supplierSelect" class="form-control select2" required>
                                            <option value="">-- Select Supplier --</option>
                                            <?php
                                            $suppliers = mysqli_query($con, "SELECT `id`, `supplier_name` FROM `prj_supplier` WHERE `new_sup_id`='0' AND `gsttreat` = 'Overseas'");
                                            while ($fetchemprs = mysqli_fetch_object($suppliers)) {
                                                echo '<option value="' . $fetchemprs->id . '">' . htmlspecialchars($fetchemprs->supplier_name) . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="button" id="submitSupplier" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
<?php require_once('../../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/js/pagination_fn.js"></script>       

<script>
   $(function () {
   $('[data-toggle="tooltip"]').tooltip()
   });
   // Table column filter dynamic             
   $(document).ready(function () {
      //GET ALL COLUMN NAMES
      let th = $('#pro_id1 th').map(function () {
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
            if (status) {
            $('table td, table th').show();
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
            $('table td, table th').hide();
            $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('table td, table th').toggle(status);
            } else {
            $('table td:nth-child(' + (th.indexOf(value) + 1) + '), table th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
         }
      }
      $form.on('change', toggleColumn);
   });
   $(".table_filtericon").click("on", function () {
   $(".table_column_filter").toggleClass("open");
   });  
</script>
<script>
    $(document).ready(function () {
        $('#supplierModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var oldId = button.data('id');
            var modal = $(this);
            modal.find('#modalOldId').val(oldId);
        });
        $('#supplierModal').on('shown.bs.modal', function () {
            $('#supplierSelect').select2({
                dropdownParent: $('#supplierModal')
            });
        });
    
        // Initialize Select2
        
        $('#submitSupplier').on('click', function () {
            // Serialize the form data
            var formData = $('#supplierForm').serialize();
            $.ajax({
                url: 'update_data.php', // URL defined directly in JS
                type: 'POST', // As per your requirement
                data: formData,
                success: function (response) {
                    // Optionally, close the modal
                    $('#supplierForm').closest('.modal').modal('hide');
                },
                error: function (xhr, status, error) {
                    alert('An error occurred: ' + error);
                }
            });
        });
    });
</script>
<script>   
   function allFinalFn(n) {
      var pageVls = localStorage.getItem('pageVls');
      var tbodyId = localStorage.getItem(pageVls + '_tbodyId_' + n);
      var num = localStorage.getItem(pageVls + '_nums_' + n);
      var getRows = $('#getRowsList' + num).val();

      var getRow = $('#numOfClm_' + num).val();
      var limit = $('#checkRowsList' + num).val();
      var query = "";
      if (num == '1') { query += "<?php echo $result1;?>"; }      
      var pgNm = "mstr_supplier";
      $('#pro_id1 td, #pro_id1 th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);
      
      // Search panel section..............
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var altbsurch = $("#search_input_all").val();
      
      var desgnt = $('#desgnt').val();
      var contact_no = $('#contact_no').val();
      var email = $('#email').val();
      var tin = $('#tin').val();
      var pan = $('#pan').val();
      var supplier_name = $('#supplier_name').val();
      //var organisation = $('#organisation').val();
      var contact_name = $('#contact_name').val(); 
      var raised_by = $('#raised_by').val(); 

      if (email != '') {  

         query += " AND x.`supplier_mail` LIKE '%" + email + "%'";
      }      

      if (desgnt !== '') {
         query += " AND x.`dsgntn` LIKE '%" + desgnt + "%'";
      }
      if (contact_no != '') {
         query += " AND (x.`supplier_contact` LIKE '%" + contact_no + "%' OR x.`supplier_altno` LIKE '%" + contact_no + "%')";
      }
      if (tin != '') {
         query += " AND (x.`sup_tin_no` LIKE '%" + tin + "%')";
      }
      if (pan != '') {
         query += " AND (x.`supplier_pan` LIKE '%" + pan + "%')";
      }
      if (supplier_name != '') {
         query += " AND x.`supplier_name` LIKE '%" + supplier_name + "%'";
      }
      if (contact_name != '') {
         query += " AND x.`contact_person` LIKE '%" + contact_name + "%'";
      }
      if (raised_by != '') {
         query += " AND (x.`created_by` = '" + raised_by + "')";
      }
      /*if (organisation != '') {
         query += " AND x.`org_name_id` = '" + organisation + "'";
      }*/
      

     
            if(fdt!='' && tdt!=''){
            query += " AND date(x.`created_on`) BETWEEN '"+fdt+"' AND '"+tdt+"'";
            } else if(fdt!=''){
            query += " AND date(x.`created_on`) = '"+fdt+"'";
            } else if(tdt!=''){
            query += " AND date(x.`created_on`) = '"+tdt+"'";
            }
            
        if(altbsurch !=""){
         query += " AND ( DATE_FORMAT(x.`created_on`, '%d/%m/%Y') LIKE '%"+altbsurch+"%' OR  x.`supplier_contact` LIKE '%"+altbsurch+"%' OR  x.`supplier_altno` LIKE '%"+altbsurch+"%' OR  x.`dsgntn` LIKE '%"+altbsurch+"%' OR x.`supplier_name` LIKE '%"+altbsurch+"%' OR x.`supplier_mail` LIKE '%"+altbsurch+"%' OR a.`fullname` LIKE '%"+altbsurch+"%' OR x.`contact_person` LIKE '%"+altbsurch+"%' OR x.`sup_tin_no` LIKE '%"+altbsurch+"%' OR x.`supplier_pan` LIKE '%"+altbsurch+"%')";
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
         sortby = " ORDER BY x.`id` DESC";
      }
      if (field == 'id') {
         query += " ORDER BY x.`id`";
      }
      
      if (field == 'contact_name') {
         query += " ORDER BY x.`contact_person`";
      }
      if (field == 'supplier_name') {
         query += " ORDER BY x.`supplier_name`";
      }
      
      if (field == 'fullname') {
         query += " ORDER BY a.`fullname`";
      }
      if (field == 'desgn') {
         query += " ORDER BY x.`dsgntn`";
      }
      if (field == 'contact_no') {
         query += " ORDER BY x.`supplier_contact`";
      }
      if (field == 'tin') {
         query += " ORDER BY x.`sup_tin_no`";
      }
      if (field == 'pan') {
         query += " ORDER BY x.`supplier_pan`";
      }
      if (field == 'mail') {
         query += " ORDER BY x.`supplier_mail`";
      }
      
      query += sortby;     
      
      $.ajax({
         url: "get_data_table.php",
         method: "POST",         
         data: { action: 'getUserDetailsVls', rows: getRow, query: query, limit: limit, pageName: pgNm },
         beforeSend: function () {
            $('#' + tbodyId).html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
         },
         success: function (data) {            
            var obj = jQuery.parseJSON(data);
                      
            //console.log(obj['tbl'])
            $('#' + tbodyId).html(obj['tbl']);
            //$('#rows_count').html(obj['pgHtml']);
           getTableEntriesVls(obj['tTl'], getRows, num);
         }
      })
   }
  
      addPageVls();
      divAdd();
      <?php if(isset($_SESSION['maxRow'])){?>
         getDataWithSelectEntries(0, <?php echo $_SESSION['maxRow'];?>); 
     <?php }else{?>
         getDataWithSelectEntries(0, 10);
     <?php }?>
     $('table th').addClass('text-center text-uppercase');
     $('table th').on("click", function () {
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
      var getRow = $('#numOfClm_'+n).val();
      var limit = $('#checkRowsList'+n).val();

      var limitsdata = limit.split("|");

      var start = (getRow - 1) * limitsdata[1];

      getDataWithSelectEntries(start, limitsdata[1], n);
   });
 </script>
 <script>
   var buttons = document.querySelectorAll('.nav-tabs li a');
   buttons.forEach(function (button) {
   button.addEventListener('click', function () {
         this.closest('li').classList.toggle('active');
         buttons.forEach(function (btn) {
         if (btn !== button) {
         btn.closest('li').classList.remove('active');
         }
         });
         var tab = $(this).data('id'); 
         $('.tab-pane').removeClass('active in');
        $('#tab_default'+tab).addClass('active in');
         $('#tab-pane').val(tab);
         $('#all_xl_dwnl').attr( 'onclick','javascript:location.href="all_mstr_supplier_dwnld.php?tab_pane='+tab+'"');
      });
   });
   function pdfWithMstrSupplier(){

     var query = "<?php echo $result1; ?>";
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var altbsurch = $("#search_input_all").val();      
      var desgnt = $('#desgnt').val();
      var contact_no = $('#contact_no').val();
      var email = $('#email').val();
      var supplier_name = $('#supplier_name').val();
      var contact_name = $('#contact_name').val(); 
      var tin = $('#tin').val();
      var pan = $('#pan').val();
      var raised_by = $('#raised_by').val();
      
           // window.location.replace("<?php //echo SITE_URL; ?>/basic/master/purchase/mstr_supplier_list_pdf_report.php?query="+query);
           window.location.replace("<?php echo SITE_URL; ?>/basic/master/purchase/mstr_supplier_list_pdf_report.php?fdt="+fdt+"&tdt="+tdt+"&altbsurch="+altbsurch+"&desgnt="+desgnt+"&contact_no="+contact_no+"&email="+email+"&supplier_name="+supplier_name+"&contact_name="+contact_name+"&raised_by="+raised_by+"&pan="+pan+"&tin="+tin);
   }
   function excelWithAll(tab) {
      
     var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var altbsurch = $("#search_input_all").val();      
      var desgnt = $('#desgnt').val();
      var contact_no = $('#contact_no').val();
      var email = $('#email').val();
      var supplier_name = $('#supplier_name').val();
      var contact_name = $('#contact_name').val(); 
      var tin = $('#tin').val();
      var pan = $('#pan').val();
      var raised_by = $('#raised_by').val();
      window.location.replace("<?php echo SITE_URL; ?>/basic/master/purchase/all_mstr_supplier_dwnld.php?tab_pane="+tab+"&fdt="+fdt+"&tdt="+tdt+"&altbsurch="+altbsurch+"&desgnt="+desgnt+"&contact_no="+contact_no+"&email="+email+"&supplier_name="+supplier_name+"&contact_name="+contact_name+"&raised_by="+raised_by+"&pan="+pan+"&tin="+tin);
   }
   
</script>
