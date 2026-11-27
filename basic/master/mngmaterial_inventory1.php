<?php require_once('../auth.php'); ?>
<?php // require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php require_once('../new_header.php'); ?>
<title>Manage Stock Entry : Suryam Group</title>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js" type="text/javascript"></script>
<!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
         <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
                 <script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript" charset="utf8"></script>
                <script src="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" type="text/css" charset="utf8"></script>
                <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
               <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
              <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
             <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
            <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
           <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
         <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
         



<?php
   if(isset($_GET['id'])) // Delete query
   {
   $id = $_GET['id'];
   $del="UPDATE `prj_material_inventory` SET `status`='0' WHERE `id`=".$id;
   $delsql = mysqli_query($con , $del);
   if($delsql) { $delmsg="Deleted Successfully."; }
   }
   ?>


    <script>
         $(document).ready(function() { 
           startclock ();
         
           new DataTable('#example', {
             responsive: true,
                  pagingType: "full_numbers", //'First', 'Previous', 'Next' and 'Last' buttons, plus page numbers.
                  dom: 'lBfrtip',
                  buttons: [
                     {extend: 'copy'},
                     {extend: 'csv'},
                     {extend: 'excel'},
                     {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
                     {extend: 'print',
                     customize: function(win) {
                        $(win.document.body).addClass('white-bg');
                        $(win.document.body).css('font-size', '10px');
                        $(win.document.body).find('table')
                        .addClass('compact')
                        .css('font-size', 'inherit');
                     }
                  }]
           });
         })
      </script>




   <div id="page-wrapper">
       <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3">Manage Stock Entry</h4>
         </div>
      </div>

      <div class="row">
         <!-- Body Starts Here -->    
         <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>     
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-heading">
                  <span>
                  <button onClick='javascript:location.href="addmaterial_inventory.php"' class="btn btn-success btn-xs fw-bolder">ADD STOCK ENTRY</button> 
                  </span>
               </div>
               <div class="panel-body">
                  <div class="table-responsive">
                     <table class="table table-striped" id="example">
                        <thead>
                           <tr class="bg-dark">
                              <th>Sl.No</th>
                              <th>Transaction Date</th>
                              <th>Project Name</th>
                              <th>Sub Project Name</th>
                              <th>Organisation Name</th>
                              <th>Godown Name</th>
                              <th>Material Name</th>
                              <th>UOM</th>
                              <th>Quantity</th>
                              <th>Rate/Unit</th>
                              <th>GST</th>
                              <th>Created By</th>
                              <th>Created At</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?PHP
                              $sql='SELECT A.transac_date, B.pname, C.spname, D.organisation, E.inventory_name, F.material_name, F.uom, A.transac_receivedQty, G.openingStock_rate, G.openingStock_gst, H.fullname, A.transac_createdAt FROM prj_store_material_transaction_svp A LEFT JOIN prj_project B ON B.id = A.transac_project LEFT JOIN prj_subproject C ON C.id = A.transac_subProject LEFT JOIN prj_organisation D ON D.id = A.transac_organisation LEFT JOIN prj_inventory E ON E.id = A.transac_store INNER JOIN prj_material F ON F.id = A.transac_material INNER JOIN prj_opening_stock_transaction_svp G ON G.openingStock_id = A.transac_refNo INNER JOIN mstr_emp H ON H.id = A.transac_createdBy WHERE `transac_category`="Add Opening Stock"';
                              
                              $resultQuery = mysqli_query($con, $sql);
                              $i=0;
                              while($row = mysqli_fetch_assoc($resultQuery)){ $i++
                              ?>
                           <tr>
                              <td><?= $i ?></td>
                              <td><?= $row['transac_date'] ?></td>
                              <td><?= $row['pname'] ?></td>
                              <td><?= $row['spname'] ?></td>
                              <td><?= $row['organisation'] ?></td>
                              <td><?= $row['inventory_name'] ?></td>
                              <td><?= $row['material_name'] ?></td>
                              <td><?= $row['uom'] ?></td>
                              <td><?= $row['transac_receivedQty'] ?></td>
                              <td><?= $row['openingStock_rate'] ?></td>
                              <td><?= $row['openingStock_gst'] ?></td>
                              <td><?= $row['fullname'] ?></td>
                              <td><?= $row['transac_createdAt'] ?></td>
                           </tr>
                           <?php } ?>
                        </tbody>
                     </table>
                  </div>
                  <!-- /.table-responsive -->
               </div>
            </div>
            <!-- /.panel -->
         </div>
         <!-- //Body Ends Here -->      
      </div>
   </div>

 <?php require_once('../new_footer.php'); ?> 
