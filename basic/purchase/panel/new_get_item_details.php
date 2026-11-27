<?php include("../../config.php"); ?>
<script>
    $(document).ready(function () {
      //Pagination numbers
      $('#dlrtbl').DataTable({
                dom: 'lBfrtip',
                scrollY: 300,
                scrollX: true,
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
            }
        ]
      });
    });

    $(document).ready(function () {
      //Pagination numbers
      $('#dlrtbl1').DataTable({
                dom: 'lBfrtip',
                scrollY: 300,
                scrollX: true,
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
            }
        ]
      });
    });
</script>
<legend><h5><b>Item Enquiry Details:-</b></h5></legend>
<div class="col-lg-12">
    <div class="panel panel-default">
        <div class="panel-heading" style="height: 40px;">
        
        <div class="row">
        <div class="col-lg-12">
            
            <?php 
                if(isset($_POST['mid'])){
                $mid = $_POST['mid'];
                }else{
                $mid ="";  
                }
            ?>
            <span style="float:right;">
            <form method="post" class="form-inline" action="downld_item_detatils_reprt.php?mid=<?php echo $mid;?>&type=1"> 
                <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
            </form>
            </span>
            <span style="float:right;">
            <form method="post" class="form-inline" action="downld_item_detatils_reprt_xlxs.php?mid=<?php echo $mid;?>&type=1">
                <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
            </form>
            
            </span>
            </div>
          
        </div>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                        <tr>
                            <th>Group</th>
                            <th>Wattage</th>
                            <th>HSN Code</th>
                            <th>GST Rate</th>
                            <th>Category</th>
                        </tr>
                    </thead>

                    

                    <tbody>
                        <?php  

                        $mtid = $_POST['mid'];
                        if(isset($_POST['mid'])) { 
                        $sql_fetchmt = mysqli_query($con,"SELECT * FROM `prj_item_enq` WHERE `matid` = $mtid AND status='1'");
                        $i = 1;

                        while($fetchmt = mysqli_fetch_object($sql_fetchmt)){ ?>
                        <tr>
                            <td>
                            <?php if(isset($fetchmt->mat_group)){ echo $fetchmt->mat_group;}?>
                            </td>
                            <td><?php if(isset($fetchmt->wattage)){ echo $fetchmt->wattage." WP";}?></td>
                            <td><?php if(isset($fetchmt->hsn_code)){ echo $fetchmt->hsn_code;}?></td>
                            <td><?php if(isset($fetchmt->gst_rate)){ echo $fetchmt->gst_rate." %";}?></td>
                            <td>
                            <?php if(isset($fetchmt->category)){ echo $fetchmt->category;}?>
                            </td>
                        </tr>
                        <?php } } ?>
                    </tbody>
                    
                </table>
            </div>
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading" style="height: 40px;">
        
        <div class="row">
        <div class="col-lg-12">
            <span style="float:right;">
            <form method="post" class="form-inline" action="downld_item_detatils_reprt.php?mid=<?php echo $mid;?>&type=2"> 
                <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
            </form>
            </span>
            <span style="float:right;">
            <form method="post" class="form-inline" action="downld_item_detatils_reprt_xlxs.php?mid=<?php echo $mid;?>&type=2">
                <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
            </form>
            
            </span> 
            </div>
          
        </div>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table id="dlrtbl1" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                        <tr>
                            <th>Sl. No</th>
                            <th>Supplier Name</th>
                            <th>Supplier Address</th>
                            <th>Supplier Mail ID</th>
                            <th>Supplier Contact</th>
                            <th>Pay Conditions</th>
                            <th>Ratings</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>

                    <?php  

                    $mtid = $_POST['mid'];
                    if(isset($_POST['mid'])) { 
                    $sql_fetchm = mysqli_query($con,"SELECT y.*,z.`supplier_name` FROM `prj_item_enq` x, `prj_item_details` y, `prj_supplier` z WHERE x.`matid` = $mtid AND x.`unique_id` = y.`unique_id` AND y.`suplr_id` = z.`id` AND y.`status`='1'");
                    $i = 1;

                    while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>

                    <tbody>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td>
                            <?php 
                            if (isset($fetchm->supplier_name)){ 
                            echo $fetchm->supplier_name; 
                            } ?>
                            </td>
                            <td>
                            <?php 
                            if (isset($fetchm->suplr_add)){ 
                            echo $fetchm->suplr_add; 
                            } ?>
                            </td>
                            <td>
                            <?php if (isset($fetchm->suplr_mail)) { 
                            echo $fetchm->suplr_mail; 
                            } 
                            ?>
                            </td>
                            <td>
                            <?php if (isset($fetchm->suplr_contact)) { 
                            echo $fetchm->suplr_contact; 
                            } 
                            ?>
                            </td>
                            <td>
                            <?php if (isset($fetchm->pay_cndtn)) { 
                            echo $fetchm->pay_cndtn; 
                            } 
                            ?>
                            </td>
                            <td>
                            <?php if (isset($fetchm->rating)) { 
                            echo $fetchm->rating; 
                            } 
                            ?>
                            </td>
                            <td>
                            <?php if (isset($fetchm->remarks)) { 
                            echo $fetchm->remarks; 
                            } 
                            ?>
                            </td>
                        </tr>
                    </tbody>

                    <?php
                    $i++; 
                    } } ?>
                </table>
            </div>
        </div>


    </div>
    <!-- /.table-responsive -->
</div>
<!-- /.panel-body -->