<?php include("../../config.php");
  if(isset($_POST['poid'])){
  $poid = $_POST['poid'];
  
  $result = mysqli_query($con,"SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`invc_dte`, c.`organisation`, a.`unique_id` as unqId FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `prj_dispatch` a, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`inv_no`= x.`inv_no` AND a.`suplr_name_id`= x.`suplr_name_id` AND a.`ordr_dte`= x.`ordr_dt` AND a.`org_name_id` = c.`id` AND x.`status`='1' AND a.`status`='1'  ORDER BY x.`id` DESC");
  $i=1;               
                    while($fetch=mysqli_fetch_object($result))
                        {
                        $a = false;   
                            $po_array = array();

                            $results1 = mysqli_query($con,"SELECT DISTINCT(`po_no`) FROM `prj_dispatch_initial_po_material` WHERE `ref_inv_no`= '$fetch->inv_no' AND `unique_id`= '$fetch->unqId' AND `dispatched_qty` > 0"); 
                            while($fet1=mysqli_fetch_object($results1)){
if($fet1->po_no == $poid){ $a = true;}
                                $po_details = mysqli_query($con,"SELECT `id` FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$fet1->po_no'");
                           
                                $pr_ftch= mysqli_fetch_object($po_details);

                                $poIds = '<a class="openpomodal" data-toggle="modal" data-target="#poopenmodal"  data-poid="'.$pr_ftch->id.'" style="cursor: pointer; ">'.$fet1->po_no.'</a>';
                                $po_array[] = trim($poIds);
                            }
                            $po_string=implode(",", $po_array);
                            $po_string=trim($po_string);

                            if($a==true){
              ?>              
              
              <tr style="background-color:#f5f0f4;"> 

                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $fetch->invc_dte; ?></td>
                                                <td><?php echo $fetch->inv_no; ?></td>
                                                <td><?php echo $po_string; ?></td>
                                                <td><?php echo $fetch->organisation; ?></td>
                                                <td><?php echo $fetch->inventory_name; ?></td>
                                                <td><?php echo $fetch->supplier_name; ?></td>
                                                

                                        </tr> 

<?php $i++;} }
}?>

        