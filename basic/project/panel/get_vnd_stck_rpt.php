<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<script>

   $(document).ready(function () {

     //Pagination numbers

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

   });

</script>

<!-- VENDOR SEARCH -->

<?php

   $orgntn  = $_POST['orgntn'];
   $frm_dt  = $_POST['frm_dt'];
   $vndr_id = $_POST['vndr_id'];
   $to_dt   = $_POST['to_dt'];
   $prjct   = $_POST['prjct'];
   $bms_id   = $_POST['bms_id'];
   $spct_id =  $_POST['spct_id'];

?>
   

<!-- Body Starts Here --> 

<div class="col-lg-12">

   <div class="panel panel-default">

      <div class="panel-heading">

         

            <div class="form-row"> 

               <form method="post" class="mr-3" action="downld_vnd_stck_reprt.php?vndr_id=<?php echo $vndr_id ?>&orgntn=<?php echo $orgntn ?>&frm_dt=<?php echo $frm_dt;?>&type=<?php echo $_POST['type']?>"> 

               <input type="submit" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs fw-bolder">

              </form>

               <form method="post" class="form-inline" action="downld_vnd_stck_reprt_xlxs.php?vndr_id=<?php echo $vndr_id ?>&orgntn=<?php echo $orgntn ?>&frm_dt=<?php echo $frm_dt;?>&type=<?php echo $_POST['type']?>">

               <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs fw-bolder">

            </form>

            </div>

      </div>

      <!-- /.panel-heading -->

      <?php

         $vndr_id = $_POST['vndr_id'];

         
         if(isset($_POST['orgntn'])){

             $whrcon .=" AND x.org_id='$orgntn' ";
           
        }
         if(isset($_POST['vndr_id']) && $_POST['vndr_id']!=''){

             $whrcon .=" AND x.vendor_id='$vndr_id' ";
           
        }

        /* if(((isset($_POST['orgntn'])) AND (isset($_POST['vndr_id']))) || (isset($_POST['to_dt'])) ) {

             $whrcon .=" AND x.org_id='$orgntn' AND vendor_id='$vndr_id'";
           
         }*/
          if(isset($_POST['prjct']) && $_POST['prjct']!=''){

              $whrcon .=" AND x.prj_id='$prjct' ";
           
         }

         if(isset($_POST['spct_id']) && $_POST['spct_id']!='') {

              $whrcon .=" AND x.subprj_id='$spct_id' ";
           
         }

          if(isset($_POST['bms_id']) && $_POST['bms_id']!='') {

              $whrcon .=" AND x.bms_id='$bms_id' ";
           
         }


       $sql1 = "SELECT x.`material_id`,z.`material_name`,z.`uom`,z.`id` from `prj_vendor_stock` x ,`prj_material` z where  x.`material_id`=z.`id` ".$whrcon."  GROUP BY x.`material_id` ORDER BY x.`material_id` ASC ";

         $ftqry=mysqli_query($con,$sql1);

         $ftqry_count=mysqli_num_rows($ftqry);

         if($ftqry_count>0){

         ?>                      

      <input type="hidden" name="no_of_row" id="no_of_row" value="<?php echo $ftqry_count;?>">

      <?php }else{ ?>

      <input type="hidden" name="no_of_row" id="no_of_row" value="1">

      <?php } ?>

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

                     TOTAL RECEIVED

                  </th>

                  <th colspan="2" style="text-align: center;">

                     TOTAL CONSUMED/RETURNED

                  </th>

                  <th colspan="2" style="text-align: center;">

                     THEFT

                  </th>

                  <th colspan="2" style="text-align: center;">

                     DAMAGE

                  </th>

                  <th colspan="2" style="text-align: center;">

                     BALANCE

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

                  <th>Unit</th>

               </tr>

            </thead>

            <tbody>

               <?php

                  $i = 1;
                   if($orgntn)
                    {
                      $cond=" and `org_id`='$orgntn' ";
                      $cond3=" AND x.`orgn_id` = '$orgntn' ";
                    }
                  if($vndr_id)
                    {
                      $cond.=" AND `vendor_id`='$vndr_id'";
                      $cond2.=" AND x.`vendor_name` = '$vndr_id'";
                      $cond3.=" AND x.`vndr_id` = '$vndr_id'";

                    }
                    if($prjct)
                    {
                      $cond.=" AND `prj_id`='$prjct'";
                       $cond2.=" AND x.`project_name` = '$prjct'";
                       $cond3.=" AND x.`prj_id` = '$prjct'";
                    }

                    if($spct_id)
                    {
                      $cond.=" AND `subprj_id`='$spct_id'";
                       $cond2.=" AND x.`sub_prj_id` = '$spct_id'";
                       $cond3.=" AND x.`sp_id` = '$spct_id'";
                    }
                   if($bms_id)
                    {
                      $cond.=" AND `bms_id`='$bms_id'";
                       $cond2.=" AND x.`sub_work` = '$bms_id'";
                       $cond3.=" AND x.`bms` = '$bms_id'";
                    }
                    
                  while ($fetch= mysqli_fetch_object($ftqry)) {

                    
                  

                  ?>

               <tr>

                  <td><?php echo $i; ?></td>

                  <td><?php echo $fetch->material_name; ?></td>

                  <td><?php echo $fetch->uom; ?></td>

                  <?php

                     //$rcvqry = mysqli_query($con,"SELECT SUM(y.`rcv_qty`) as rcvq FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");

                     //$rcvfth = mysqli_fetch_object($rcvqry);

                     //if(isset($rcvfth->rcvq)){ $rcv1 = $rcvfth->rcvq; }

                     //else{$rcv1 = '0';}

                     

                     //$rcvqry1 = mysqli_query($con,"SELECT SUM(y.`received_qty`) as recv FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`vndr_id` = '$vndr_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetch->id' ");

                     //$rcvfth1 = mysqli_fetch_object($rcvqry1);

                     //if(isset($rcvfth1->recv)) {$rcv2 = $rcvfth1->recv; }

                     //else{$rcv2 = '0';}

                     

                     //$ttlrcv = $rcv1 + $rcv2;

                     //echo $ttlrcv;

                     ?>

                  <td>

                     <?php 

                         $query_chk="SELECT `closing_stock` FROM `prj_vendor_stock_dtwise` WHERE  `material_id`='$fetch->id'  and status='1' and date<'$frm_dt' ".$cond." LIMIT 1 ";

                        $result_chk=mysqli_query($con , $query_chk);

                        if(mysqli_num_rows($result_chk) > 0) 

                        {

                        $row_chk=mysqli_fetch_object($result_chk);

                        $opbal=$row_chk->opening_stock;

                        }

                        else{

                          $opbal=0;

                        }

                        echo $opbal;

                        ?>

                  </td>

                  <td></td>

                  <td>

                     <?php

                        $isuqry = mysqli_query($con,"SELECT sum(stock_qty) as stock_qtys FROM `prj_vendor_stock_dtwise` WHERE  `material_id` = '$fetch->id' and `date` BETWEEN '$frm_dt' and '$to_dt' and (`type`='1' or  `type`='0' ) ".$cond);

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
                       $rtnqry = mysqli_query($con,"SELECT sum(y.`returned_qty`) as returned_qty FROM `prj_mtrl_rtrn_gdwn`x,prj_mtrl_rtrn_gdwn_dtl y WHERE x.`unique_id`=y.`unique_id` and  y.`mat_id` = '$fetch->id' and x.`date_req` BETWEEN '$frm_dt' and '$to_dt'  and x.`first_stage_aprrove`='1'   ".$cond3);
                        $rtnfth = mysqli_fetch_object($rtnqry);

                        //echo "SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y,prj_dpr_approval z WHERE  x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND x.`unique_id`=z.`unique_id` and z.`approve`='1' AND DATE(x.`created_on`) BETWEEN '$from_dt' and '$to_dt'".$cond2;
                        $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y,prj_dpr_approval z WHERE  x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id' AND x.`unique_id`=z.`unique_id` and z.`approve`='1' AND DATE(x.`created_on`) BETWEEN '$frm_dt' and '$to_dt'".$cond2);

                        $usedfth = mysqli_fetch_object($usedqry);

                        if(isset($usedfth->usq)){ $used1 = $usedfth->usq; echo $used1+$rtnfth->returned_qty; }

                        else{$used1 = '0'; echo $used1+$rtnfth->returned_qty;} 

                        ?>

                  </td>

                  <td></td>

                  <td>

                     <?php

                        $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y,prj_dpr_approval z WHERE  x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id'  AND x.`unique_id`=z.`unique_id` and z.`approve`='1' AND DATE(x.`created_on`) BETWEEN '$frm_dt' and '$to_dt'".$cond2);

                        $thftfth = mysqli_fetch_object($thftqry);

                        if(isset($thftfth->thq)){ $thft1 = $thftfth->thq; echo $thft1; }

                        else{$thft1 = '0'; echo $thft1;} 

                        ?>

                  </td>

                  <td></td>

                  <td>

                     <?php

                        $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y,prj_dpr_approval z WHERE  x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetch->id'  AND x.`unique_id`=z.`unique_id` and z.`approve`='1' AND DATE(x.`created_on`) BETWEEN '$frm_dt' and '$to_dt' ".$cond2);

                        $dmgfth = mysqli_fetch_object($dmgqry);

                        if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq; echo $dmg1; }

                        else{$dmg1 = '0'; echo $dmg1;} 

                        ?>

                  </td>

                  <td></td>

                  <td>

                     <?php

                       // echo ($opbal+$ttlisu) - ($used1+$thft1+$dmg1);

                     
                          $isuqry = mysqli_query($con,"SELECT `closing_stock`  FROM `prj_vendor_stock_dtwise` WHERE  `material_id` = '$fetch->id' and `date`<= '$to_dt'".$cond." ORDER BY id DESC LIMIT 1 ");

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

