<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<script>

   $(document).ready(function () {

     //Pagination numbers

     var no_of_row = $("#no_of_row").val();

     if(no_of_row>1){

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

   }else{

   

     $('#dlrtbl').DataTable({

               dom: 'lBfrtip',

               scrollY: 300,

               //scrollX: true,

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

   

   }

   });

</script>

<!-- GODOWN SEARCH -->

<?php 

   $org_id=$_POST['orgntn'];

   $from_dt=$_POST['from_dt'];

   $to_dt=$_POST['to_dt'];

       //echo $_POST['orgntn']; exit();

       ?>

<div class="col-lg-12">

   <div class="panel panel-default">

      <div class="panel-heading">

            <?php 

               $godown_id = $_POST['godown_id'];
               $org_id=$_POST['orgntn'];
                $pct_id=$_POST['pct_id'];
                $bms_id =$_POST['bms_id'];

               ?>

            <div class="form-row"> 

               <form method="post" class="mr-3" action="downld_gdwn_reprt.php?godown_id=<?php echo $godown_id ?>&from_dt=<?php echo $from_dt;?>&org_id=<?php echo $org_id;?>"> 

                  <input type="submit" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs fw-bolder">

               </form>

               <form method="post" class="form-inline" action="downld_gdwn_reprt_xlxs.php?godown_id=<?php echo $godown_id ?>&from_dt=<?php echo $from_dt;?>&org_id=<?php echo $org_id;?>">

                  <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs fw-bolder">

               </form>

            </div>

      </div>

      <!-- /.panel-heading -->

      <?php 


         if(isset($_POST['org_id'])){ 


             $sql1 = "SELECT x.`material_id`,z.`material_name`,z.`uom`,z.`id` from `prj_godown_stock` x ,`prj_material` z where x.`org_id`='$org_id' and  x.`godown_id`='$godown_id' and x.`material_id`=z.`id` GROUP BY x.`material_id` ORDER BY x.`material_id` ASC ";

         }

       if(isset($_POST['godown_id']) || isset($_POST['to_dt'])){

            $sql1 = "SELECT x.`material_id`,z.`material_name`,z.`uom`,z.`id` from `prj_godown_stock` x ,`prj_material` z where x.`org_id`='$org_id' and  x.`godown_id`='$godown_id' and x.`material_id`=z.`id` GROUP BY x.`material_id` ORDER BY x.`material_id` ASC ";
         }


      if(isset($_POST['pct_id'])){

          $sql1 = "SELECT  z.`material_name`, z.`uom`, z.`id`,y.`qty` FROM `prj_material_info` y, `prj_material` z, `prj_order` a, `prj_order_details` b WHERE a.`project_name` = '$pct_id' AND a.`id` = y.`project_id` AND y.`material_name` = z.`id` AND a.orgn_name ='$org_id' GROUP BY y.`material_name` ORDER BY z.`material_name` ASC";

       }
        if(isset($_POST['bms_id'])){

          $sql1 = "SELECT  z.`material_name`, z.`uom`, z.`id`,y.`qty` FROM `prj_material_info` y, `prj_material` z, `prj_order` a, `prj_order_details` b WHERE a.`project_name` = '$pct_id' AND a.`id` = y.`project_id` AND y.`material_name` = z.`id` AND a.orgn_name ='$org_id' and y.`sub_work` ='$bms_id' GROUP BY y.`material_name` ORDER BY z.`material_name` ASC";

       }



         $ftqry = mysqli_query($con,$sql1);

         $ftqry_count=mysqli_num_rows($ftqry);

         if($ftqry_count>10){

         ?>                      

      <input type="hidden" name="no_of_row" id="no_of_row" value="<?php echo $ftqry_count;?>">

      <?php }else{?>

      <input type="hidden" name="no_of_row" id="no_of_row" value="1">

      <?php }?>

      <div class="panel-body p-1">

         <table id="dlrtbl" class="table table-bordered w-100">

            <thead>

               <tr>

                  <th rowspan="2">SL. NO.</th>

                  <th rowspan="2">MATERIALS</th>

                  <th rowspan="2">UOM</th>

                  <th colspan="2" style="text-align: center;">

                     OPENING BALANCE 

                  </th>

                  <th colspan="2" style="text-align: center;">

                     RECEIVED AT STORE

                  </th>

                  <th colspan="2" style="text-align: center;">

                     TOTAL ISSUED/RETURNED/STORE TRANSFER QTY

                  </th>

                  <th colspan="2" style="text-align: center;">

                     THEFT

                  </th>

                  <th colspan="2" style="text-align: center;">

                     DAMAGE

                  </th>

                  <th colspan="2" style="text-align: center;border-right: 1px black;">

                     BALANCE AT STORE

                  </th>

               </tr>

               <tr>

                  <th>Qty</th>

                  <th>Unit</th>

                  <th>Qty</th>

                  <th>Unit</th>

                  <th>Qty</th>

                  <th>Unit</th>

                  <th>Qty</th>

                  <th>Unit</th>

                  <th>Qty</th>

                  <th>Unit</th>

                  <th>Qty</th>

                  <th style="border-right: 1px black;">Unit</th>

               </tr>

            </thead>

            <tbody>

               <?php

                  $i = 1;

                  while ($fetch= mysqli_fetch_object($ftqry)) {

                  

                  ?>

               <tr>

                  <td><?php echo $i; ?></td>

                  <td><?php echo $fetch->material_name; ?><?php //echo $fetch->material_id; ?></td>

                  <td><?php echo $fetch->uom; ?></td>

                  <td>

                     <?php

  
                        $isuqry = mysqli_query($con,"SELECT `closing_stock` FROM `prj_godown_stock_dtwise` WHERE `godown_id` = '$godown_id' AND `org_id` = '$org_id' AND `material_id` = '$fetch->id' AND `date` < '$from_dt' ORDER BY id DESC LIMIT 1 ");

                        if(mysqli_num_rows($isuqry)>0)

                        {

                        $isufth = mysqli_fetch_object($isuqry);

                        if(isset($isufth->closing_stock)){ $closing_stock = $isufth->closing_stock; }

                        else{$closing_stock = '0';}

                        }

                        else{

                        $closing_stock = '0';

                        

                        }

                        echo $closing_stock;

                        ?>

                  </td>

                  <td></td>

                  <td>

                     
                    <?php

                  $isuqry = mysqli_query($con,"SELECT sum(stock_qty) as stock_qtys FROM `prj_godown_stock_dtwise` WHERE `godown_id` = '$godown_id' AND `org_id` = '$org_id' AND `material_id` = '$fetch->id' and `date` BETWEEN '$from_dt' and '$to_dt' and (`type`='1' or  `type`='0' ) ");

                        if(mysqli_num_rows($isuqry)>0)

                        {

                        $isufth = mysqli_fetch_object($isuqry);

                        if(isset($isufth->stock_qtys)){ $stock_qtys = $isufth->stock_qtys; }

                        else{$stock_qtys = '0';}

                        }

                        else{

                        $stock_qtys = '0';

                        

                        }

                        echo $stock_qtys;

                        ?>
                       

                       
                         

                  </td>

                  <td></td>

                  <td>

                     <?php

                      

                        $isuqry = mysqli_query($con,"SELECT sum(stock_qty) as stock_qtys FROM `prj_godown_stock_dtwise` WHERE `godown_id` = '$godown_id' AND `org_id` = '$org_id' AND `material_id` = '$fetch->id' and `date` BETWEEN '$from_dt' and '$to_dt' and `type`='2'  ");

                        if(mysqli_num_rows($isuqry)>0)

                        {

                        $isufth = mysqli_fetch_object($isuqry);

                        if(isset($isufth->stock_qtys)){ $stock_qtys = $isufth->stock_qtys; }

                        else{$stock_qtys = '0';}

                        }

                        else{

                        $stock_qtys = '0';

                        

                        }

                        echo $stock_qtys;

                        ?>
                       

                        

                        

                  </td>

                  <td></td>

                  <td>

                  </td>

                  <td></td>

                  <td>

                  </td>

                  <td></td>

                  <td>

                     <?php

                      
                         $isuqry = mysqli_query($con,"SELECT `closing_stock` FROM `prj_godown_stock_dtwise` WHERE `godown_id` = '$godown_id' AND `org_id` = '$org_id' AND `material_id` = '$fetch->id' AND `date` <= '$to_dt' ORDER BY id DESC LIMIT 1 ");

                        if(mysqli_num_rows($isuqry)>0)

                        {

                        $isufth = mysqli_fetch_object($isuqry);

                        if(isset($isufth->closing_stock)){ $closing_stock = $isufth->closing_stock; }

                        else{$closing_stock = '0';}

                        }

                        else{

                        $closing_stock = '0';

                        

                        }

                        echo $closing_stock;

                        ?>

                  </td>

                  <td>

                  </td>

               </tr>

               <?php $i++; } ?>

            </tbody>

         </table>

      </div>

   </div>

</div>



<!-- PROJECT SEARCH -->                                              

