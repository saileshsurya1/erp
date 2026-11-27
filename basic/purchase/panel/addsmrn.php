<?php 
require_once ('../../auth.php');
require_once ('../../config.php');
include('../../workflownotif.php');

$empid = $_SESSION['ERP_SESS_ID'];

$id = $_REQUEST['id'];
$mrn_qry = mysqli_query($con, "SELECT x.`mrn_no`, x.`inv_no`, y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.* FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_smrn` a WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`ref_mrn_id` = x.`id` AND a.`id` = '$id' ORDER BY x.`id` DESC");
$mrn_ftch = mysqli_fetch_object($mrn_qry);
$smrn_status = $_REQUEST['smrn_status'];
$unique_id =$_REQUEST['u_id'];

 $ipaddress = $_SERVER['REMOTE_ADDR'];

if (isset($_POST['smrnsbmt']))
{
    $id = $_GET['id'];
    $createdby_id = $_SESSION['ERP_SESS_ID'];
    $unique_id = $_GET['u_id'];
    $smrn_dte = date('Y-m-d');
    $smrn_status = $_GET['smrn_status'];
    $up_msg = mysqli_real_escape_string($con, $_POST['up_msg']);
    if ($smrn_status == 1)
    {
        $up_qry = mysqli_query($con, "UPDATE `prj_smrn` SET `status`='2' WHERE `id`=" . $id);
        if ($up_qry)
        {
            $coun = count($_POST['smrn_matid']);
            for ($i = 0;$i < $coun;$i++)
            {
                $apndnw_id = mysqli_real_escape_string($con, $_POST['apndnw_id'][$i]);
                $smrn_qty_recv = mysqli_real_escape_string($con, $_POST['smrn_qty_recv'][$i]);
                $shrt_excs = mysqli_real_escape_string($con, $_POST['shrt_excs'][$i]);
                $qry = mysqli_query($con, "UPDATE `prj_smrn_material_received` SET `smrn_qty_recv`='$smrn_qty_recv',`shrt_excs`='$shrt_excs' WHERE `id`=" . $apndnw_id);
            }
            $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_smrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$smrn_dte', '$unique_id','$ipaddress')");
        }
    }
    else if ($smrn_status == 2)
    {        
        $up_qry = mysqli_query($con, "UPDATE `prj_smrn` SET `status`='3' WHERE `id`=" . $id);
        if ($up_qry)
        {
            $ext = pathinfo($_FILES['file_attchmnt']['name'], PATHINFO_EXTENSION);
            $pic_name = time() . rand(1000, 9999) . '.' . $ext;
            $upl = move_uploaded_file($_FILES["file_attchmnt"]["tmp_name"], 'mrn_acceptance_attachment/' . $pic_name);
            //$accqry = mysqli_query($con, "UPDATE `prj_smrn` SET `mrn_attachment`='$pic_name' WHERE `id`=" . $id);
            $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_smrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$smrn_dte', '$unique_id','$ipaddress')");

            // Code update for stock in store After mrn received and approval
    $gid = $id;
      $sql_fetchs = mysqli_query($con,"SELECT a.*, y.`smrn_matid`,y.`smrn_qty_recv`,z.`org_name_id`,x.`godwn_id` FROM `prj_mrn` x,`prj_smrn` a, `prj_smrn_material_received` y, prj_dispatch z WHERE a.`id` = $gid AND a.`unique_id` = y.`unique_id`  AND a.`status`='3' AND x.`inv_no`=z.`inv_no` AND x.`suplr_name_id`=z.`suplr_name_id` AND x.`ordr_dt`=z.`ordr_dte` AND x.`id`=a.`ref_mrn_id`  ");

       while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
        
         $mrn_matid = $fetchs->smrn_matid;
         $orgn_id = $fetchs->org_name_id;
         $mrn_qty_recv = $fetchs->smrn_qty_recv;
         $godwn_id = $fetchs->godwn_id;
         $supplier_id = $fetchs->suplr_name_id;
         $created_on = date('Y-m-d H:i:s');
    
     //Store stock update in  store
        $query_chk2="SELECT * FROM `prj_godown_stock` WHERE `godown_id`='$godwn_id' AND `material_id`='$mrn_matid'  and `org_id`='$orgn_id' and status='1' ";
        $result_chk2=mysqli_query($con , $query_chk2);
        if(mysqli_num_rows($result_chk2) > 0) 
        {
            $row_chk2=mysqli_fetch_object($result_chk2);
            $updatedstk=$row_chk2->stock_qty+$mrn_qty_recv;

            $query2="UPDATE `prj_godown_stock` SET `stock_qty`='$updatedstk',`modified_on`='$created_on' WHERE `godown_id`='$godwn_id' AND `material_id`='$mrn_matid'  and `org_id`='$orgn_id' and status='1'";
            $result2=mysqli_query($con , $query2);

        }
        else{
            $query2="INSERT INTO `prj_godown_stock` SET `godown_id`='$godwn_id' , `material_id`='$mrn_matid'  , `org_id`='$orgn_id' , status='1',`stock_qty`='$mrn_qty_recv',`created_on`='$created_on' ";
            $result2=mysqli_query($con , $query2);
        }

        //Store stock date wise entry
          $query_chk2="SELECT * FROM `prj_godown_stock_dtwise` WHERE `godown_id`='$godwn_id' AND `material_id`='$mrn_matid'  and `org_id`='$orgn_id' and status='1' order by id desc LIMIT 1 ";
          $result_chk2=mysqli_query($con , $query_chk2);
          if(mysqli_num_rows($result_chk2) > 0) 
          {
            $row_chk2=mysqli_fetch_object($result_chk2);
            $opening_stock=$row_chk2->closing_stock;
            $closing_stock=$row_chk2->closing_stock+$mrn_qty_recv;

            $query2="INSERT INTO `prj_godown_stock_dtwise` SET `godown_id`='$godwn_id' , `material_id`='$mrn_matid'  , `org_id`='$orgn_id' ,`date`='$mrn_dte',`status`='1',`stock_qty`='$mrn_qty_recv',`opening_stock`='$opening_stock',`closing_stock`='$closing_stock',`type`='1',`created_on`='$created_on' ";
            $result2=mysqli_query($con , $query2);

          }
          else{
            $opening_stock=0;
            $closing_stock=$mrn_qty_recv;
            $query2="INSERT INTO `prj_godown_stock_dtwise` SET `godown_id`='$godwn_id' , `material_id`='$mrn_matid'  , `org_id`='$orgn_id' ,`date`='$mrn_dte',`status`='1',`stock_qty`='$mrn_qty_recv',`opening_stock`='$opening_stock',`closing_stock`='$closing_stock',`type`='1',`created_on`='$created_on' ";
            $result2=mysqli_query($con , $query2);
          }



                  $url= $_SERVER['HTTP_HOST'];    
          $url.= $_SERVER['REQUEST_URI'];   
          $createdBy = $_SESSION['ERP_SESS_ID'];
          //$data = json_decode($bodydata);
          $transacDate = date('Y-m-d');
          $createdAt = date("Y-m-d h:i:sa");
    
         // $sql = "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, `transac_subProject`, `transac_refNo`, `transac_category`, `transac_raisedBy`, `transac_approvedBy`,  `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`)  VALUES ('$mrn_matid','$transacDate','$mrn_qty_recv','0','$supplier_id','Supplier','NA','NA','NA','$godwn_id','$orgn_id','NA','NA','$id','Material Receivd Through SMRN', '$createdBy','NA','$createdBy','$createdAt','$url')";
          
         // $stmt = mysqli_query($con, $sql);



      }
      //End stock update code
      
      //Store Stock Start By Umesh
                  
                        $url= $_SERVER['HTTP_HOST'];    
                      $url.= $_SERVER['REQUEST_URI'];   
                      $createdBy = $_SESSION['ERP_SESS_ID'];
                      
                      $transacDate = date('Y-m-d');
                      $createdAt = date("Y-m-d h:i:sa");
          $sql_fetchs = mysqli_query($con,"SELECT x.*,z.`org_name_id` FROM `prj_mrn` x,  prj_dispatch z WHERE x.`id` = $id  AND x.`mrn_status`='3' AND x.`inv_no`=z.`inv_no` AND x.`suplr_name_id`=z.`suplr_name_id` AND x.`ordr_dt`=z.`ordr_dte` ");

                  $fetchs = mysqli_fetch_object($sql_fetchs);

                    

                    

                     $orgn_id = $fetchs->org_name_id;

                    

                     $godwn_id = $fetchs->godwn_id;
                     $supplier_id = $fetchs->suplr_name_id;

                     $created_on = date('Y-m-d H:i:s');        
                  
                  $shrt_nw_qry1 = mysqli_query($con, "SELECT `pr_no`,`mrn_mat_id`,`mrn_qty_recv` FROM `prj_shot_mrn_pr` WHERE `mrn_id` ='$id' AND `mrn_qty_recv` <>'0'");

    

    if (mysqli_num_rows($shrt_nw_qry1) > 0)

    {
    
    while($row2 = mysqli_fetch_object($shrt_nw_qry1)){
    
    $sql_fetch = mysqli_query($con,"SELECT x.`ptrm_type`, x.`prj_id`, y.`sp_id`, y.`po_term_type`  FROM `pur_po_terms` x,`prj_quote_material_vitual_table` b, `prj_quotation` y WHERE b.`pr_no` = '$row2->pr_no' AND x.`unique_id`=b.`unique_id` AND x.`quotn_id` = y.`quote_no` GROUP BY b.`pr_no`");
    
    $fetch = mysqli_fetch_object($sql_fetch);
    
    if($fetch->ptrm_type == 'EPC' && $fetch->po_term_type != '2'){
        $sql_fetchs = mysqli_query($con,"SELECT y.`reqno`,y.`sp_id` FROM `prj_order` x, `prj_requisition` y,`prj_subproject` z, `prj_req_approval` a WHERE x.`project_name` = '$fetch->prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND y.`sp_id`=z.`id` AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'EPC' AND y.`reqno` = '$row2->pr_no'");
        $row = mysqli_fetch_object($sql_fetchs);
        $sub_prjct_id = $row->sp_id;
    }
    if($fetch->ptrm_type == 'CORPORATE' && $fetch->po_term_type != '2'){
    
        $sql_fetchs = mysqli_query($con,"SELECT y.`sp_id` FROM `prj_order` x, `prj_requisition` y, `prj_req_approval` a WHERE y.`project_name` = '$fetch->prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'Office' AND y.`reqno` = '$row2->pr_no'");
        $row = mysqli_fetch_object($sql_fetchs);
        $sub_prjct_id = $row->sp_id;
        
    }
    if($fetch->ptrm_type == 'CMC' && $fetch->po_term_type != '2'){
        $nw_qr = mysqli_query($con,"SELECT x.`subprj_id` FROM `main_pr_req` x WHERE x.`approval`= '2'   AND x.`project_id`=".$fetch->prj_id." AND x.`cmcpr_no` = '".$row2->pr_no."'");
        $nw_ft = mysqli_fetch_object($nw_qr);
        $sub_prjct_id = $nw_ft->subprj_id;
    }
    if($fetch->ptrm_type == 'RESCO CMC' && $fetch->po_term_type != '2'){
    
      $rsc_qry = mysqli_query($con,"SELECT x.`subprj_id` FROM `resco_pr_req` x WHERE x.`approval`= '2' AND x.`project_id`=".$fetch->prj_id." AND x.`rescopr_no` = '".$row2->pr_no."'");
      $rsco_ft = mysqli_fetch_object($rsc_qry);
      $sub_prjct_id = $rsco_ft->subprj_id;
    }
    if($fetch->ptrm_type == 'ASSETS' && $fetch->po_term_type != '2'){
        $aset_qry = mysqli_query($con,"SELECT x.* FROM `aset_pr` x WHERE x.`status`= '1' AND x.`project`=".$fetch->prj_id." AND x.`aset_pr_no` = '".$row2->pr_no."'");
        $aset_ft = mysqli_fetch_object($aset_qry);
        $sub_prjct_id = $aset_ft->sub_prj;
    }
    if($fetch->po_term_type == '2'){
        $sub_prjct_id = $fetch->sp_id;
    }

        
        mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, 
                      `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, `transac_subProject`, `transac_refNo`, `transac_category`, `transac_raisedBy`, `transac_approvedBy`, 
                      `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`)  VALUES ('$row2->mrn_mat_id','$transacDate','$row2->mrn_qty_recv','0','$supplier_id','Supplier','NA','NA','NA','$godwn_id','$orgn_id','$fetch->prj_id','$sub_prjct_id','$id','Material Receivd Through MRN', '$createdBy','NA','$createdBy','$createdAt','$url')");  
            

                

            }
    } else {
            
            $id = $_GET['id'];

$mrn_qry = mysqli_query($con, "SELECT `unique_id`,`inv_no`, `suplr_name_id`, `ordr_dt`  FROM `prj_mrn` WHERE `id`=" . $id);

$mrn_ftch = mysqli_fetch_object($mrn_qry);
                    
                    
                $po_qry = mysqli_query($con, "SELECT y.* FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE y.`ref_inv_no` = '$mrn_ftch->inv_no' AND x.`suplr_name_id` = '$mrn_ftch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$mrn_ftch->unique_id'  AND y.`dispatched_qty_pr` <> '' GROUP BY y.`ref_po_no`, `pr_no`,`matrl_id_pr`");
                    while ($ft_po = mysqli_fetch_object($po_qry)){
                    
                    $sql_fetch = mysqli_query($con,"SELECT x.`ptrm_type`, x.`prj_id`, y.`sp_id`, y.`po_term_type` FROM `pur_po_terms` x,`prj_quote_material_vitual_table` b, `prj_quotation` y  WHERE b.`pr_no` = '$ft_po->pr_no' AND x.`unique_id`=b.`unique_id` AND x.`quotn_id` = y.`quote_no` GROUP BY b.`pr_no`");
    
    $fetch = mysqli_fetch_object($sql_fetch);
    
    if($fetch->ptrm_type == 'EPC' && $fetch->po_term_type != '2'){
        $sql_fetchs = mysqli_query($con,"SELECT y.`reqno`,y.`sp_id` FROM `prj_order` x, `prj_requisition` y,`prj_subproject` z, `prj_req_approval` a WHERE x.`project_name` = '$fetch->prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND y.`sp_id`=z.`id` AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'EPC' AND y.`reqno` = '$ft_po->pr_no'");
        $row = mysqli_fetch_object($sql_fetchs);
        $sub_prjct_id = $row->sp_id;
    }
    if($fetch->ptrm_type == 'CORPORATE' && $fetch->po_term_type != '2'){
    
        $sql_fetchs = mysqli_query($con,"SELECT y.`sp_id` FROM `prj_order` x, `prj_requisition` y, `prj_req_approval` a WHERE y.`project_name` = '$fetch->prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'Office' AND y.`reqno` = '$ft_po->pr_no'");
        $row = mysqli_fetch_object($sql_fetchs);
        $sub_prjct_id = $row->sp_id;
        
    }
    if($fetch->ptrm_type == 'CMC' && $fetch->po_term_type != '2'){
        $nw_qr = mysqli_query($con,"SELECT x.`subprj_id` FROM `main_pr_req` x WHERE x.`approval`= '2'   AND x.`project_id`=".$fetch->prj_id." AND x.`cmcpr_no` = '".$ft_po->pr_no."'");
        $nw_ft = mysqli_fetch_object($nw_qr);
        $sub_prjct_id = $nw_ft->subprj_id;
    }
    if($fetch->ptrm_type == 'RESCO CMC' && $fetch->po_term_type != '2'){
    
      $rsc_qry = mysqli_query($con,"SELECT x.`subprj_id` FROM `resco_pr_req` x WHERE x.`approval`= '2' AND x.`project_id`=".$fetch->prj_id." AND x.`rescopr_no` = '".$ft_po->pr_no."'");
      $rsco_ft = mysqli_fetch_object($rsc_qry);
      $sub_prjct_id = $rsco_ft->subprj_id;
    }
    if($fetch->ptrm_type == 'ASSETS' && $fetch->po_term_type != '2'){
        $aset_qry = mysqli_query($con,"SELECT x.* FROM `aset_pr` x WHERE x.`status`= '1' AND x.`project`=".$fetch->prj_id." AND x.`aset_pr_no` = '".$ft_po->pr_no."'");
        $aset_ft = mysqli_fetch_object($aset_qry);
        $sub_prjct_id = $aset_ft->sub_prj;
    }
    if($fetch->po_term_type == '2'){
       $sub_prjct_id = $fetch->sp_id; 
    }
            
                        
                    mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`,`transac_issuedQty`, `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`,`transac_withOrganisation`, `transac_store`,  `transac_organisation`, `transac_project`,`transac_subProject`, `transac_refNo`,`transac_category`, `transac_raisedBy`,`transac_approvedBy`,  `transac_createdBy`,`transac_createdAt`, `transac_createdFrom`)  VALUES ('$ft_po->matrl_id_pr','$transacDate','$ft_po->dispatched_qty_pr','0','$supplier_id','Supplier','NA','NA','NA','$godwn_id','$orgn_id','$fetch->prj_id','$sub_prjct_id','$id','Material Receivd Through MRN', '$createdBy','NA','$createdBy','$createdAt','$url')"); 
                    


                    
                    }
                    
                    
                    
            }
            
            //Store Stock End By Umesh
          


        }
    }
    if ($up_qry)
    {
?>
<script>
   alert("SMRN Status Updated Successfully.");
   window.close();
   window.opener.location.reload();   
</script>
<?php
        //include_once ('mrnntfcn.php');
    }
}

?>

<?php

if (isset($_POST['smrn_rchk']))
{
    $id = $_GET['id'];
    $createdby_id = $_SESSION['ERP_SESS_ID'];    
    $smrn_dte = date('Y-m-d');
    $unique_id = $_GET['u_id'];
    $up_msg = mysqli_real_escape_string($con, $_POST['up_msg']);
    $up_qry = mysqli_query($con, "UPDATE `prj_smrn` SET `status`='1' WHERE `id`=" . $id);
    if ($up_qry)
    {
        $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_smrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$smrn_dte', '$unique_id','$ipaddress')");
        $del_up_qry = mysqli_query($con, "DELETE  FROM `prj_shot_smrn_pr` WHERE `smrn_id`=" . $id);
        
?>
<script>
   alert("SMRN Status Updated Successfully.");
   window.close();
   window.opener.location.reload();
   
</script>
<?php
        //include_once ('mrnntfcn.php');
    }
}

?>

<?php

if (isset($_POST['smrn_cancel']))
{
    $id = $_GET['id'];
    $createdby_id = $_SESSION['ERP_SESS_ID'];
    $unique_id = $_GET['u_id'];
    $inv_no = $_POST['inv_no'];
    $suplr_name_id = $_POST['suplr_name_id'];
    
    $smrn_dte = date('Y-m-d');
    $up_msg = mysqli_real_escape_string($con, $_POST['up_msg']);
    $up_qry = mysqli_query($con, "UPDATE `prj_smrn` SET `status`='0' WHERE `id`=" . $id);
    
    
    if ($up_qry)
    {
        $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_smrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$smrn_dte', '$unique_id','$ipaddress')");
?>
<script>
   alert("SMRN is Cancelled Successfully.");
   window.close();
   window.opener.location.reload();
   
</script>
<?php
        
    }
}

?>    
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- Bootstrap Core CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet"> 
        <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">       
        <!-- Custom CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
        <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">

         
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css"> 


        <!-- jQuery -->
        <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>

        </head>
     <body>
        <div id="page-wrapper" style="margin-left:0;">

           

               <!-- Body Starts Here -->  

               <?php



if ($smrn_status == 0 || $smrn_status == 1){

?>

               <form name="form" method="post" enctype="multipart/form-data"><?php }?>

                  
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     

                     <div class="row">

                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">

                           <div class="form-group">

                              <label for="mrn_no">MRN No.</label>

                              <input type="text" name="mrn_no" id="mrn_no" placeholder="MRN No." autocomplete="off" readonly="" class="form-control" value="<?php echo $mrn_ftch->mrn_no; ?>">

                           </div>

                        </div>

                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">

                           <div class="form-group">

                              <label for="inv_no">Invoice No.</label>

                              <input type="text" name="inv_no" id="inv_no" placeholder="MRN No." autocomplete="off" readonly="" class="form-control" value="<?php echo $mrn_ftch->inv_no; ?>">

                           </div>

                        </div>

                     </div>

                        

                     <div class="row">

                        <div class="table-responsive">

                        <table class="table table-bordered table-hover">

                           <thead>

                              <tr class="bg-dark">

                                 <th>Sl. No.</th>

                                 <th>Materials</th>

                                 <th>UOM</th>

                                 <th>Quantity Shortage</th>

                                 <th>Quantity Prev Received</th>

                                 <th>Quantity Received</th>

                                 <th>Pending</th>

                              </tr>

                           </thead>

                           <tbody>

                              <?php





if ($smrn_status == 1)

{

    $ftqry = mysqli_query($con, "SELECT x.*,y.`material_name`, z.`ref_mrn_id` FROM `prj_smrn_material_received` x,`prj_material` y, `prj_smrn` z WHERE z.`id`='$id' AND x.`smrn_matid`=y.`id` AND x.`unique_id`= z.`unique_id` ");

    $i = 1;

    while ($fetch = mysqli_fetch_object($ftqry))

    {   

        $mrn_mtrl_qry=mysqli_query($con, "SELECT SUM(p.`totl`) as k FROM (SELECT x.`smrn_qty_recv` as totl FROM `prj_smrn_material_received` x,`prj_smrn` a WHERE x.unique_id = a.`unique_id` AND x.`smrn_matid`=".$fetch->smrn_matid." AND a.`ref_mrn_id` = ".$fetch->ref_mrn_id."  AND a.`status` <> 0 AND a.`id`< ".$id.") AS p") ;

                   $mrn_qty_qry = mysqli_fetch_object($mrn_mtrl_qry);

?>

                              <tr>

                                 <td><?php echo $i; ?></td>

                                 <td><input type="hidden" name="smrn_matid[]" id="smrn_matid" value="<?php echo $fetch->smrn_matid; ?>"><input type="hidden" name="apndnw_id[]" id="apndnw_id" value="<?php echo $fetch->id; ?>"><?php echo $fetch->material_name; ?></td>

                                 <td><input type="text" name="smrn_uom[]" id="smrn_uom" value="<?php echo $fetch->smrn_uom; ?>" class="form-control" readonly></td>

                                 <td><input type="text" name="smrn_qty_disp[]" id="smrn_qty_disp" value="<?php echo $fetch->smrn_qty_disp; ?>" class="form-control" readonly></td>

                                 <td><input type="text" name="smrn_qty_prev_recv[]" id="smrn_qty_prev_recv" value="<?php if($mrn_qty_qry->k == NULL){echo 0;}else{echo $mrn_qty_qry->k;}?>" class="form-control" readonly></td>

                                 <td><input type="text" name="smrn_qty_recv[]" id="smrn_qty_recv" value="<?php echo $fetch->smrn_qty_recv; ?>" onkeyup="getValues()" autocomplete="off" class="form-control"<?php if ($fetch->smrn_qty_disp == '0')

        {

            echo 'readonly';

        } ?> ></td>

                                 <td><input type="text" name="shrt_excs[]" id="shrt_excs" value="<?php echo $fetch->smrn_qty_disp - ($mrn_qty_qry->k + $fetch->smrn_qty_recv); ?>" class="form-control" readonly></td>

                              </tr>

                              <script>

                                 function getValues() {  

                                      var obj = document.getElementsByTagName("input");

                                         for(var i=0; i<obj.length; i++) {

                                             if(obj[i].name == "smrn_qty_disp[]"){ 

                                                 var qty = obj[i].value;

                                                                                }

                                                if(obj[i].name == "smrn_qty_prev_recv[]"){ 

                                                 var smrn_qty_prev_recv = obj[i].value;

                                                                                    }

                                                 if(obj[i].name == "smrn_qty_recv[]"){ 

                                                 var smrn_qty_recv = obj[i].value;

                                                                                    }

                                 

                                             if(obj[i].name == "shrt_excs[]") {

                                                 if(qty >= 0  && smrn_qty_recv > 0){                                                     

                                                   obj[i].value = qty - + smrn_qty_prev_recv - +smrn_qty_recv;

                                                                                  }                

                                                                               }

                                                                         }

                                                     }

                              </script> 

                              <?php $i++;

    }

}

else if ($smrn_status == 2)

{

    $ftqry = mysqli_query($con, "SELECT x.*,y.`material_name`, z.`ref_mrn_id` FROM `prj_smrn_material_received` x,`prj_material` y, `prj_smrn` z WHERE z.`id`='$id' AND x.`smrn_matid`=y.`id` AND x.`unique_id`= z.`unique_id` ");  

    $i = 1;

    while ($fetch = mysqli_fetch_object($ftqry))

    { 

$mrn_mtrl_qry=mysqli_query($con, "SELECT SUM(p.`totl`) as k FROM (SELECT x.`smrn_qty_recv` as totl FROM `prj_smrn_material_received` x,`prj_smrn` a WHERE x.unique_id = a.`unique_id` AND x.`smrn_matid`=".$fetch->smrn_matid." AND a.`ref_mrn_id` = ".$fetch->ref_mrn_id." AND a.`status` <> 0 AND a.`id`< ".$id.") AS p") ;





                   $mrn_qty_qry = mysqli_fetch_object($mrn_mtrl_qry);?>

                              <tr>

                                 <td><?php echo $i; ?></td>

                                 <td><?php echo $fetch->material_name; ?></td>

                                 <td><?php echo $fetch->smrn_uom; ?></td>

                                 <td><?php echo $fetch->smrn_qty_disp; ?></td>

                                 <td><?php if($mrn_qty_qry->k == NULL){echo 0;}else{echo $mrn_qty_qry->k;}?></td>

                                 <td><?php echo $fetch->smrn_qty_recv; ?></td>

                                 <td>

                                    <?php echo $fetch->smrn_qty_disp - ($mrn_qty_qry->k + $fetch->smrn_qty_recv); ?>

<?php

        $shrt_excs = $fetch->smrn_qty_disp - ($mrn_qty_qry->k + $fetch->smrn_qty_recv);             

$shrt_nw_qry1 = mysqli_query($con, "SELECT SUM(`mrn_qty_recv`)as`all_shrt` FROM `prj_shot_smrn_pr` WHERE `smrn_id` ='" . $id . "' AND `mrn_mat_id` ='$fetch->smrn_matid' GROUP BY  `mrn_id`");

    $row2 = mysqli_fetch_object($shrt_nw_qry1);

    if (mysqli_affected_rows($con) > 0)

    {

        $tot_shrt1 = $row2->all_shrt; 

                                            if ($tot_shrt1 == $fetch->smrn_qty_recv)

                                            { ?>

                                        <span class="label label-success">Updated.</span>

                                            <?php }else{?>

    <button type="button" id="chk_updtmatrl<?php echo $i; ?>" class="btn btn-link" data-toggle="modal" data-id="<?php echo $i; ?>"  data-target="#modalsupplyshort<?php echo $i; ?>">Update</button><span id="msg"></span><?php }} else {

                                                 ?>

                                    <button type="button" id="chk_updtmatrl<?php echo $i; ?>" class="btn btn-link" data-toggle="modal" data-id="<?php echo $i; ?>"  data-target="#modalsupplyshort<?php echo $i; ?>">Update</button><span id="msg"></span> <?php

    } ?>                                    

                                    

    <script>

    $(document).on("hidden.bs.modal", "#modalsupplyshort<?php echo $i; ?>", function () {   

      $(this).find('form')[0].reset();

    });

    </script>

                                    <div class="modal fade" id="modalsupplyshort<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="supplyshortmodal" aria-hidden="true">

                                       <div class="modal-dialog modal-sm" role="document">

                                          <div class="modal-content" style="width: 550px;">

                                             <div class="modal-header">

                                                <h5 class="modal-title" id="supplyshortmodal">

                                                   <p style="color: darkred;font-size:25px;">Short Supply SMRN material Info:</p>

                                                </h5>

                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                                                <span aria-hidden="true">&times;</span>

                                                </button>

                                             </div>

                                             <div class="modal-body">

                                                <div class="col-lg-12">

                                                   <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Date">Material Name :</label>

                                                         <?php echo $fetch->material_name; ?>

                                                      </div>

                                                   </div>

                                                   <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Supplier Name">UOM :</label>

                                                         <?php echo $fetch->smrn_uom; ?>

                                                      </div>

                                                   </div>

                                                </div>

                                                <div class="col-lg-12">

                                                   <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Date">Quantity Shortage :</label>

                                                         <?php echo $fetch->smrn_qty_disp; ?>

                                                      </div>

                                                   </div>

                                                   <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Supplier Name">Quantity Prev. Received :</label>

                                                         <?php if($mrn_qty_qry->k == NULL){echo 0;}else{echo $mrn_qty_qry->k;} ?>

                                                      </div>

                                                   </div>

                                                </div>

                                                <div class="col-lg-12">

                                                <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Supplier Name">Quantity Received :</label>

                                                         <?php echo $fetch->smrn_qty_recv; ?>

                                                      </div>

                                                   </div>

                                                   <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Date">Qty Pending.:</label>

                                                         <?php echo $shrt_excs; ?>

                                                      </div>

                                                   </div>

                                                </div>

               <form name="shortsupply" method="post" id="shortsupply<?php echo $i; ?>">

               <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>

               <thead>

               <tr style="background-color:#ed7b88;">

               <th>PO No.</th>

               <th>PR No.</th>

               <th>UOM</th>

               <th>Qty Shortage</th>                                                     

               <th>Qty Received</th>

               <th>Pending</th>

               </tr>

               </thead> 

               <tbody>

               <?php               

$j=0;   

$total_dispatch = 0;

$total_qty_recv = 0;

$total_shrt_excs = 0;



       $mtrl_nw_qry = mysqli_query($con, "SELECT x.* FROM `prj_shot_smrn_pr` x,`prj_smrn` a WHERE x.`mrn_id` = a.`ref_mrn_id` AND a.`status` <> 0 AND x.`mrn_id` = '$fetch->ref_mrn_id' AND x.`mrn_mat_id` ='$fetch->smrn_matid' GROUP BY x.`smrn_id`") ;

       

                

                if(mysqli_affected_rows($con)>0){

                    

                    $mtrl_nw_qry = mysqli_query($con, "SELECT x.* FROM `prj_shot_mrn_pr` x  WHERE x.`mrn_id` = '$fetch->ref_mrn_id' AND x.`mrn_mat_id` ='$fetch->smrn_matid' AND x.`shrt_excs` > 0") ;

                    

        while ($ft_po = mysqli_fetch_object($mtrl_nw_qry))

        {           

            $pr_mtrl_qry=mysqli_query($con, "SELECT SUM(p.`mrn_qty_recv`) as totl FROM (SELECT x.`mrn_qty_recv` FROM `prj_shot_smrn_pr` x,`prj_smrn` a WHERE x.`mrn_mat_id`=".$ft_po->mrn_mat_id." AND a.`ref_mrn_id` = ".$ft_po->mrn_id." AND x.`po_no` = '$ft_po->po_no' AND x.`pr_no` = '$ft_po->pr_no' AND a.`status` <> 0 AND a.`ref_mrn_id` = x.`mrn_id` AND a.`id` = x.`smrn_id` AND a.`id`< ".$id." GROUP BY a.`unique_id`) AS p") ;

            

                   $mrn_qty_qry = mysqli_fetch_object($pr_mtrl_qry);

                               

            if(isset($mrn_qty_qry->totl)){$totl=$mrn_qty_qry->totl;}else{$totl =0;}?>

               <tr>

               

            

            <input type="hidden" name="pr_matrl_id[]" value="<?php echo $ft_po->mrn_mat_id; ?>">

            <input type="hidden" name="pr_mrn_id[]" value="<?php echo $ft_po->mrn_id; ?>">

            <input type="hidden" name="pr_smrn_id[]" value="<?php echo $id; ?>">

               <td><input type="text" name="shrt_po[]" value="<?php echo $ft_po->po_no; ?>" class="form-control" readonly></td>

               <td><input type="text" name="shrt_pr[]" value="<?php echo $ft_po->pr_no; ?>" class="form-control" readonly></td>

               <td><input type="text" name="shrt_pr_uom[]" value="<?php echo $ft_po->uom_pr; ?>" class="form-control" readonly></td>

               <td><input type="text" name="<?php echo $ft_po->mrn_mat_id; ?>pr_qty_disp[]" id="pr_qty_disp<?php echo $ft_po->pr_no; ?><?php echo $ft_po->mrn_mat_id; ?>" value="<?php echo $ft_po->shrt_excs - $totl; ?>" class="form-control" readonly></td>

               <?php $total_dispatch = $total_dispatch + ($ft_po->shrt_excs - $totl);

               $total_qty_recv = $total_qty_recv + $ft_po->shrt_excs - $totl;

               ?>              

               <td><input type="text" name="<?php echo $ft_po->mrn_mat_id; ?>pr_qty_recv[]" id="pr_qty_recv<?php echo $ft_po->pr_no; ?><?php echo $ft_po->mrn_mat_id; ?>" value="<?php echo $ft_po->shrt_excs - $totl; ?>" <?php if($ft_po->shrt_excs - $totl == 0){echo "readonly";}?> class="form-control" onkeyup="nwgetValues(<?php echo $ft_po->pr_no; ?>, <?php echo $ft_po->mrn_mat_id; ?>)"></td>

               <td><input type="text" name="<?php echo $ft_po->mrn_mat_id; ?>pr_shrt_excs[]" id="pr_shrt_excs<?php echo $ft_po->pr_no; ?><?php echo $ft_po->mrn_mat_id; ?>" value="<?php if($ft_po->shrt_excs - $totl == 0){echo $ft_po->shrt_excs - $totl;}?>" class="form-control" readonly></td>

               </tr>

        <?php   $j++;}?>

                    <tr><td colspan="3"></td>

        <input type="hidden" id="smrn_recv_qty<?php echo $fetch->smrn_matid; ?>" value="<?php echo $fetch->smrn_qty_recv; ?>">

               <td><input type="text" name="total_sum_pr_qty_disp[]" id="total_sum_pr_qty_disp<?php echo $fetch->smrn_matid; ?>" value="<?php echo $total_dispatch;?>" class="form-control" readonly></td>

               <td><input type="text" name="total_sum_pr_qty_recv[]" id="total_sum_pr_qty_recv<?php echo $fetch->smrn_matid; ?>" value="<?php echo $total_qty_recv;?>" class="form-control" readonly></td>

               <td><input type="text" name="total_sum_pr_shrt_excs[]" id="total_sum_pr_shrt_excs<?php echo $fetch->smrn_matid; ?>" value="" class="form-control" readonly></td>

               </tr>

               <tr><td colspan="6"><button type="button" id="smrn_pr_submit<?php echo $fetch->smrn_matid; ?>" disabled name="smrn_pr_submit" onClick="smrn_pr_submit1(<?php echo $i; ?>);"  class="btn btn-primary">SUBMIT</button></td></tr>

        <?php }else{



            

            $po_qry = mysqli_query($con, "SELECT x.* FROM `prj_shot_mrn_pr` x  WHERE x.`mrn_id` = '$fetch->ref_mrn_id' AND x.`mrn_mat_id` ='$fetch->smrn_matid'") ;

            //$po_qry = mysqli_query($con, "SELECT y.* FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$mrn_ftch->inv_no' AND x.`suplr_name_id` = '$mrn_ftch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND y.`matrl_id_pr` ='$fetch->smrn_matid'");

            while ($ft_po = mysqli_fetch_object($po_qry)){

                

                ?>

            <tr>

            <input type="hidden" name="pr_matrl_id[]" value="<?php echo $ft_po->mrn_mat_id; ?>">

            <input type="hidden" name="pr_mrn_id[]" value="<?php echo $ft_po->mrn_id; ?>">

            

            <input type="hidden" name="pr_smrn_id[]" value="<?php echo $id; ?>">

               <td><input type="text" name="shrt_po[]" value="<?php echo $ft_po->po_no; ?>" class="form-control" readonly></td>

               <td><input type="text" name="shrt_pr[]" value="<?php echo $ft_po->pr_no; ?>" class="form-control" readonly></td>

               <td><input type="text" name="shrt_pr_uom[]" value="<?php echo $ft_po->uom_pr; ?>" class="form-control" readonly></td>

               <?php $total_dispatch = $total_dispatch + $ft_po->shrt_excs; 

               $total_qty_recv = $total_qty_recv + $ft_po->shrt_excs; ?>    

                <td><input type="text" name="<?php echo $ft_po->mrn_mat_id; ?>pr_qty_disp[]" id="pr_qty_disp<?php echo $ft_po->pr_no; ?><?php echo $ft_po->mrn_mat_id; ?>" value="<?php echo $ft_po->shrt_excs; ?>" class="form-control" readonly></td>        

               <td><input type="text" name="<?php echo $ft_po->mrn_mat_id; ?>pr_qty_recv[]" id="pr_qty_recv<?php echo $ft_po->pr_no; ?><?php echo $ft_po->mrn_mat_id; ?>" value="<?php echo $ft_po->shrt_excs; ?>" <?php if($ft_po->shrt_excs == 0){echo "readonly";}?> class="form-control" onkeyup="nwgetValues(<?php echo $ft_po->pr_no; ?>, <?php echo $ft_po->mrn_mat_id; ?>)"></td>

               <td><input type="text" name="<?php echo $ft_po->mrn_mat_id; ?>pr_shrt_excs[]" id="pr_shrt_excs<?php echo $ft_po->pr_no; ?><?php echo $ft_po->mrn_mat_id; ?>" value="<?php if($ft_po->shrt_excs == 0){echo $ft_po->shrt_excs;}?>" class="form-control" readonly></td>

               </tr>

        <?php   $j++;}?>

        <tr><td colspan="3"></td>

        <input type="hidden" id="smrn_recv_qty<?php echo $fetch->smrn_matid; ?>" value="<?php echo $fetch->smrn_qty_recv; ?>">

               <td><input type="text" name="total_sum_pr_qty_disp[]" id="total_sum_pr_qty_disp<?php echo $fetch->smrn_matid; ?>" value="<?php echo $total_dispatch; ?>" class="form-control" readonly></td>

               <td><input type="text" name="total_sum_pr_qty_recv[]" id="total_sum_pr_qty_recv<?php echo $fetch->smrn_matid; ?>" value="<?php echo $total_qty_recv;?>" class="form-control" readonly></td>

               <td><input type="text" name="total_sum_pr_shrt_excs[]" id="total_sum_pr_shrt_excs<?php echo $fetch->smrn_matid; ?>" value="<?php echo $total_shrt_excs;?>" class="form-control" readonly></td>

               </tr>

        <tr><td colspan="6"><button  id="smrn_pr_submit<?php echo $fetch->smrn_matid; ?>" disabled type="button" name="smrn_pr_submit" onClick="smrn_pr_submit1(<?php echo $i; ?>)" class="btn btn-primary">SUBMIT</button></td></tr>

        <?php }?>

               <script>

                  function nwgetValues(i, j) {

                  

                  var total_qty_recv = 0;

                  var total_shrt_excs = 0;

                  var inputs1 = document.getElementsByName(j+'pr_qty_recv[]');

                  var inputs2 = document.getElementsByName(j+'pr_shrt_excs[]');                    

                  var ordr_qty = $('#pr_qty_recv'+i+j).val();

                  var qty = $('#pr_qty_disp'+i+j).val();

                  var smrn_recv_qty = $('#smrn_recv_qty'+j).val();

                  

                  if(qty > 0  && ordr_qty >= 0){

                   var qty_pend = qty - +ordr_qty;

                    $('#pr_shrt_excs'+i+j).val(qty_pend);

                    

                  }

                  

                  

                  

                  for(var k=0; k<inputs1.length; k++) {

                  var ip1 = inputs1[k];                  

                  

                  total_qty_recv += parseFloat(ip1.value);

                  

                  

                  }

                  

                  for(var l=0; l<inputs2.length; l++) {

                  var ip2 = inputs2[l];                  

                  

                  total_shrt_excs += parseFloat(ip2.value);

                  } 

                  

                if(total_qty_recv==smrn_recv_qty){

                  

                  //$('#smrn_pr_update'+j).removeAttr("disabled");

                  $('#smrn_pr_submit'+j).removeAttr("disabled");

                }

else{//$('#smrn_pr_update'+j).attr('disabled', 'disabled');

                  $('#smrn_pr_submit'+j).attr('disabled', 'disabled');}             

                  jQuery("#total_sum_pr_qty_recv"+j).val(total_qty_recv);

                  

                 

                  jQuery("#total_sum_pr_shrt_excs"+j).val(total_shrt_excs); 

                    

                  }

                  

                  

                  

               </script>

               

               

               </tbody>                                                   

               </table>                                                                                            

               </form>                                                 

               </div>

               </div>

               </div>   

               </div>

               </td>

               </tr>    

               <?php $i++;

    }

} ?>

               </tbody>         

               </table>

               <script>function smrn_pr_submit1(m) {





 var prdt = $("#shortsupply"+m).find('input').serialize();



         $.ajax({

                    url:"addshortsmrn.php",

                    data:prdt,

                    type:'POST',

                    success:function(e) {

                        console.log(e);

location.reload()                       

                    }

                  });

           }

           function smrn_pr_update1(m) {





 var prdt = $("#shortsupply"+m).find('input').serialize();



         $.ajax({

                    url:"updtshortsmrn.php",

                    data:prdt,

                    type:'POST',

                    success:function(e) {

                        

location.reload()                       

                    }

                  });

           }</script>

               </div>
           </div>
           <div class="col-lg-12">
               <div class="row" >

                  <?php if ($smrn_status == 2)

{ ?>

                  

                  <?php 

                  $redisble = "";

                  $disabled = "disabled";

                  $sql_fetchm = mysqli_query($con, "SELECT sum(y.`smrn_qty_recv`) as `all_fnl`, sum(y.`shrt_excs`) as `all_shrt` FROM `prj_smrn_material_received` y WHERE  y.`unique_id` = " . $unique_id . " GROUP BY y.`unique_id`");

    $show = mysqli_fetch_object($sql_fetchm);

    

    $shrt_nw_qry = mysqli_query($con, "SELECT SUM(`mrn_qty_recv`)as`all_shrt` FROM `prj_shot_smrn_pr` WHERE `smrn_id` ='" . $id . "' GROUP BY  `mrn_id`");

    $row1 = mysqli_fetch_object($shrt_nw_qry);

    if (mysqli_affected_rows($con) > 0)

    {

        $tot_shrt = $row1->all_shrt;

                                            if ($tot_shrt == $show->all_fnl)

                                            { //if($fetch->shrt_excs <>0){

                                                $disabled = '';

                                                $redisble = "disabled";

                                            //}

                                            }

}

/*else

{

    if ($show->all_shrt <> 0)

    { $disabled = '';

$redisble = "disabled";

            }

}*/
?>
        
    
  <div class="row">
                  <div class="panel panel-default">
                     <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                           <div class="nav nav-pills">
                                       <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
                                       <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                                       <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                                       
                                 
                           </div>
                        </div>
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body p-1">                        
                        <div class="tab-content p-0">
                           <div class="tab-pane active in" id="approvel-pills">
                              <div class="row">
                                 <form method="post">
                                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">                                    
                                    <div class="form-group">
                                       <label for="cancel_rf">
                                          <h5 class="fw-bolder m-0">Approver Reason</h5>
                                       </label>
                                       <textarea class="form-control" name="up_msg" id="up_msg" style="resize: none;" required="" placeholder="Mention briefly why you want to Approve it" rows="3"></textarea>
                                    </div>
                                    
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">                                    
                                    <input name="smrnaprv" id="smrnaprv" type="submit" value="Submit" class="btn btn-success mr-2 mt-4" <?php echo $disabled;?>>
                                 </div>
                                 </form>
                              </div>
                           </div>                           
                                 <div class="tab-pane fade" id="recheck-pills">
                                    <div class="row">
                                       <form method="post">
                                       <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="cancel_rf">
                                                <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                             </label>
                                             <textarea class="form-control" name="up_msg" id="up_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Recheck it"></textarea>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">                                          
                                          <input type="submit" name="smrn_rchk" id="smrn_rchk" onClick="return confirm('Why Do You Want To Recheck?');" value="Submit" class="btn btn-success mr-2 mt-4">
                                       </div>
                                    </form>
                                    </div>
                                 </div>
                                 <div class="tab-pane fade" id="reject-pills">
                                    <div class="row">
                                       <form method="post">
                                       <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="cancel_rf">
                                                <h5 class="fw-bolder m-0">Reject Reason</h5>
                                             </label>
                                             <textarea class="form-control" name="up_msg" id="up_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">                                          
                                          <input type="submit" name="smrn_cancel" id="smrn_cancel" onClick="return confirm('Why Do You Want To Cancel?');" value="Submit" class="btn btn-success mr-2 mt-4">
                                       </div>
                                    </form>
                                    </div>
                                 </div>
                        </div>                        
                     </div>
                     <!-- /.panel-body -->
                  </div>
                  </div>
                  <?php }  ?>
                  <?php 

                    if ($smrn_status != 0)

                    { ?>

        <div class="row">
            <div class="panel panel-default">
               <div class="panel-heading bg-dark">
                  <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
               </div>
               <!-- /.panel-heading -->
               <div class="panel-body">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                           <thead>
                              <tr class="bg-success">
                                 <th>Sl.No</th>                                 
                                 <th>By</th>
                                 <th>Date</th>                                 
                                 <th>Message</th>
                                 <th>Device ID</th>
                                 <th>IP Address</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                              $unique_id = $_GET['u_id'];

    $nm_qry = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `prj_smrn_updates` x,`mstr_emp` y WHERE x.`unique_id`='$unique_id' AND x.`updt_by_id`=y.`id` ");

    $j = 1;

    while ($emp_ft = mysqli_fetch_object($nm_qry)) {

                              ?>
                                 <tr>
                                    <td><?php echo $j; ?></td>
                                    
                                    <td><?php echo $emp_ft->fullname; ?></td>
                                    <td><?php echo date('d/m/Y h:i A', strtotime($emp_ft->updt_dt)); ?></td>
                                    
                                    <td><?php echo $emp_ft->up_msg; ?></td>
                                    <td></td>
                                    <td><?php echo $emp_ft->ip_address; ?></td>
                                 </tr>
                              <?php $j++;
                              } ?>
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>                    

                  </div>

                  <?php

} ?>        

               <!-- //Body Ends Here -->        

            </div>

            <!-- /.row -->   
            </div>     

       
</body>

</html>