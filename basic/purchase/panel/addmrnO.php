<?php 
require_once ('../../auth.php');
require_once ('../../config.php');
include('../../workflownotif.php');

$empid = $_SESSION['ERP_SESS_ID'];

$id = $_REQUEST['id'];

    $result = mysqli_query($con, "SELECT `mrn_status`,`unique_id` FROM `prj_mrn` WHERE `id` = '$id' AND `status`='1'");
    $fetch = mysqli_fetch_object($result);
    $mrn_status = $fetch->mrn_status;
    $unique_id = $fetch->unique_id;

if (isset($_POST['mrnsbmt']))

{    

    $createdby_id = $_SESSION['ERP_SESS_ID'];

    //$unique_id = $_GET['u_id'];
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $mrn_dte = date('Y-m-d');    

    $up_msg = addslashes($_POST['up_msg']);

    if ($mrn_status == 0)

    {        

        $up_qry = mysqli_query($con, "UPDATE `prj_mrn` SET `mrn_dte`='$mrn_dte',`mrn_status`='2',`createdby_id` = '$createdby_id' WHERE `id`=" . $id);

        if ($up_qry)

        {

            $coun = count($_POST['mrn_matid']);

            for ($i = 0;$i < $coun;$i++)

            {

                $mrn_matid = mysqli_real_escape_string($con, $_POST['mrn_matid'][$i]);

                $mrn_uom = mysqli_real_escape_string($con, $_POST['mrn_uom'][$i]);

                $mrn_qty_disp = mysqli_real_escape_string($con, $_POST['mrn_qty_disp'][$i]);

                $mrn_qty_recv = mysqli_real_escape_string($con, $_POST['mrn_qty_recv'][$i]);

                $shrt_excs = mysqli_real_escape_string($con, $_POST['shrt_excs'][$i]);

                $qry = mysqli_query($con, "INSERT INTO `prj_mrn_material_received`(`mrn_matid`, `mrn_uom`, `mrn_qty_disp`, `mrn_qty_recv`, `shrt_excs`, `unique_id`, `status`) VALUES ('$mrn_matid', '$mrn_uom', '$mrn_qty_disp', '$mrn_qty_recv', '$shrt_excs', '$id', '1')");

            }

            $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_mrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$mrn_dte', '$id','$ipaddress')");

        }

         //Multiple mrn attach upload by krushna

        $created_on = date('Y-m-d H:i:s');

        $attach=$_FILES['mrn_attach']['name'];

        $attach1=$_FILES['toll_attach']['name'];

        foreach($attach as $key=>$attachment){

            if($attachment)

            {

            $ext = pathinfo($_FILES['mrn_attach']['name'][$key], PATHINFO_EXTENSION);

            $pic_name = time() . rand(1000, 9999) . '.' . $ext;

            $attach_qry = mysqli_query($con,"INSERT INTO `prj_mrn_attachment`(`mrn_id`,`mrn_attach`,`created_on`,`status`) VALUES ('$id','$pic_name','$created_on', '1')");

            $upl = move_uploaded_file($_FILES["mrn_attach"]["tmp_name"][$key], 'mrn_attachment/' . $pic_name);

            }

          }
          

        //End krushna

        foreach($attach1 as $key=>$attachment){

            if($attachment)

            {

            $ext = pathinfo($_FILES['toll_attach']['name'][$key], PATHINFO_EXTENSION);

            $pic_name = time() . rand(1000, 9999) . '.' . $ext;

            $attach_qry = mysqli_query($con,"INSERT INTO `prj_mrn_toll_attachment`(`mrn_id`,`toll_attach`,`created_on`) VALUES ('$id','$pic_name','$created_on')");

            $upl = move_uploaded_file($_FILES["toll_attach"]["tmp_name"][$key], 'uploads/toll_document/' . $pic_name);

            }

        }

    }

    else if ($mrn_status == 1)

    {

        $up_qry = mysqli_query($con, "UPDATE `prj_mrn` SET `mrn_status`='2' WHERE `id`=" . $id);

        if ($up_qry)

        {

            $coun = count($_POST['mrn_matid']);

            for ($i = 0;$i < $coun;$i++)

            {

                $apndnw_id = mysqli_real_escape_string($con, $_POST['apndnw_id'][$i]);

                $mrn_qty_recv = mysqli_real_escape_string($con, $_POST['mrn_qty_recv'][$i]);

                $shrt_excs = mysqli_real_escape_string($con, $_POST['shrt_excs'][$i]);

                $qry = mysqli_query($con, "UPDATE `prj_mrn_material_received` SET `mrn_qty_recv`='$mrn_qty_recv',`shrt_excs`='$shrt_excs' WHERE `id`=" . $apndnw_id);

            }

            $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_mrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$mrn_dte', '$id','$ipaddress')");

        }

    }

    else if ($mrn_status == 2)

    {        

        $up_qry = mysqli_query($con, "UPDATE `prj_mrn` SET `mrn_status`='3' WHERE `id`=" . $id);

        if ($up_qry)

        {

            $ext = pathinfo($_FILES['file_attchmnt']['name'], PATHINFO_EXTENSION);

            $pic_name = time() . rand(1000, 9999) . '.' . $ext;

            $upl = move_uploaded_file($_FILES["file_attchmnt"]["tmp_name"], 'mrn_acceptance_attachment/' . $pic_name);

            //if($upl){

                $accqry = mysqli_query($con, "UPDATE `prj_mrn` SET `mrn_attachment`='$pic_name' WHERE `id`=" . $id);

                $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_mrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$mrn_dte', '$id','$ipaddress')");


                // Code update for stock in store After mrn received and approval

                $gid = $id;

                $sql_fetchs = mysqli_query($con,"SELECT x.*, y.`mrn_matid`,y.`mrn_qty_recv`,z.`org_name_id` FROM `prj_mrn` x, `prj_mrn_material_received` y, `prj_dispatch` z WHERE x.`id` = $gid AND x.`id` = y.`unique_id`  AND x.`mrn_status`='3' AND x.`inv_no`=z.`inv_no` AND x.`suplr_name_id`=z.`suplr_name_id` AND x.`ordr_dt`=z.`ordr_dte`  ");

                   while ($fetchs = mysqli_fetch_object($sql_fetchs)) {                    

                     $mrn_matid = $fetchs->mrn_matid;

                     $orgn_id = $fetchs->org_name_id;

                     $mrn_qty_recv = $fetchs->mrn_qty_recv;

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

                    $query2="INSERT INTO `prj_godown_stock` SET `godown_id`='$godwn_id' , `material_id`='$mrn_matid'  , `org_id`='$orgn_id' , status='1',`stock_qty`='$mrn_qty_recv',`created_on`='$created_on', `modified_on` ='0000-00-00 00:00:00' ";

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


                       $query2="INSERT INTO `prj_godown_stock_dtwise` SET `godown_id`='$godwn_id' , `material_id`='$mrn_matid'  , `org_id`='$orgn_id' ,`date`='$mrn_dte',`status`='1',`stock_qty`='$mrn_qty_recv',`opening_stock`='$opening_stock',`closing_stock`='$closing_stock',`type`='1',`created_on`='$created_on', `modified_on` ='0000-00-00 00:00:00' ";

                        $result2=mysqli_query($con , $query2);

                      }

                      else{

                        $opening_stock=0;

                        $closing_stock=$mrn_qty_recv;

                      $query2="INSERT INTO `prj_godown_stock_dtwise` SET `godown_id`='$godwn_id' , `material_id`='$mrn_matid'  , `org_id`='$orgn_id' ,`date`='$mrn_dte',`status`='1',`stock_qty`='$mrn_qty_recv',`opening_stock`='$opening_stock',`closing_stock`='$closing_stock',`type`='1',`created_on`='$created_on', `modified_on` ='0000-00-00 00:00:00' ";

                        $result2=mysqli_query($con , $query2);

                      }

                  }

                  //End stock update code
                  
                  
                  //Store stock date wise entry for manufacturing  

                $mrn_qry = mysqli_query($con, "SELECT `unique_id`,`inv_no`, `suplr_name_id`, `ordr_dt`  FROM `prj_mrn` WHERE `id`=" . $id);

                $mrn_ftch = mysqli_fetch_object($mrn_qry);

                $sql_fetchs = mysqli_query($con,"SELECT x.*, y.`mrn_matid`,y.`mrn_qty_recv`,z.`org_name_id`, y.`mrn_uom` FROM `prj_mrn` x, `prj_mrn_material_received` y, `prj_dispatch` z WHERE x.`id` = $id AND x.`id` = y.`unique_id`  AND x.`mrn_status`='3' AND x.`inv_no`=z.`inv_no` AND x.`suplr_name_id`=z.`suplr_name_id` AND x.`ordr_dt`=z.`ordr_dte` AND z.`manuf_type` ='1'  ");
                if(mysqli_num_rows($sql_fetchs)>0){

                   while ($fetchs = mysqli_fetch_object($sql_fetchs)) {                    

                     $mrn_matid = $fetchs->mrn_matid;

                     $orgn_id = $fetchs->org_name_id;

                     $mrn_qty_recv = $fetchs->mrn_qty_recv;

                     $godwn_id = $fetchs->godwn_id;

                     $uom = $fetchs->mrn_uom;

                     $created_on = date('Y-m-d H:i:s'); 
                     
                    
                     
                    $mtrl_qry = mysqli_query($con, "SELECT x.`id`  FROM `materialmanagement_add_material` x, `prj_material` y WHERE x.`Material_Name` = y.`id` AND y.`id`=" . $mrn_matid);
                    
                     if(mysqli_num_rows($mtrl_qry)==0){
                         
                        $query6 = mysqli_query($con, "SELECT `uom`, `hsn_code`  FROM `prj_material` WHERE `id`=" . $mrn_matid); 
                        $ft_mtrl = mysqli_fetch_object($query6);
                        
                        $hsn_code = $ft_mtrl->hsn_code;
                        $uom = $ft_mtrl->uom;
                         
                         $query4 = mysqli_query($con, "INSERT INTO `materialmanagement_add_material` SET `userID` = '$empid', `Material_Name` = '$mrn_matid', `HSN_Code` = '$hsn_code', `UOM` = '$uom', `Material_id` = '$mrn_matid', `created_at` = '$created_on', `updated_at` = '$created_on'");
                         
                         $mrn_matid2 = mysqli_insert_id($con);
                         
                         $mtrl_code = 'MC' . sprintf("%'.04d", $mrn_matid2);
                         
                         $query5 = mysqli_query($con, "UPDATE `materialmanagement_add_material` SET `Material_Code` = '$mtrl_code' WHERE `id` = '$mrn_matid2'");
                         
                     }else{

                $mtrl_ftch = mysqli_fetch_object($mtrl_qry); 
                
                $mrn_matid2 = $mtrl_ftch->id;
                     }
                     
                     $po_qry = mysqli_query($con, "SELECT y.* FROM `prj_dispatch` x, `prj_dispatch_initial_po_material` y WHERE y.`modl_id` = '$mrn_matid' AND y.`ref_inv_no` = '$mrn_ftch->inv_no' AND x.`suplr_name_id` = '$mrn_ftch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$mrn_ftch->unique_id'  AND y.`dispatched_qty` <> '' GROUP BY y.`po_no`,`modl_id`");
               $ft_po = mysqli_fetch_object($po_qry);
                    
                   
                
                $sql_fetch_amt = mysqli_query($con,"SELECT b.`rate`, b.`gst_rate` FROM `prj_po_order` x,`prj_quotation_material` b  WHERE x.`po_no` = '$ft_po->po_no' AND x.`unique_id`=b.`unique_id` AND b.`matid` = '$mrn_matid'");
                    
                $fetch_amt = mysqli_fetch_object($sql_fetch_amt);
                
                $rate = $fetch_amt->rate;
                $gst_rate = $fetch_amt->gst_rate;

                  $amnt1 = ((int)$mrn_qty_recv*(int)$rate)+(((int)$mrn_qty_recv*(int)$rate)*(int)$gst_rate/100);
                  
                  $amnt = number_format($amnt1, 2);
                  $amnt4 = str_replace(',', '', $amnt);
                  
                  $result = mysqli_query($con,"SELECT `id`, `Quantity` FROM `master_raw_material` WHERE `Godown_Name`='" . $godwn_id. "' AND `Material` = '" .$mrn_matid2."'");
                $cnt1 = mysqli_num_rows($result);
                if($cnt1>0){
                
                $fetch_id = mysqli_fetch_object($result);
                
                $lstInsId =  $fetch_id->id;
                
                $mrn_qty_recv3 = (int)$mrn_qty_recv + (int)$fetch_id->Quantity;
                
                $amnt3 = ((int)$mrn_qty_recv3*(int)$rate)+(((int)$mrn_qty_recv3*(int)$rate)*(int)$gst_rate/100);
                  
                  $amnt2 = number_format($amnt3, 2);
                  $amnt3 = str_replace(',', '', $amnt2);
             
                $result3=mysqli_query($con , "UPDATE `master_raw_material` SET `Quantity`='$mrn_qty_recv3',`Rate`='$rate',`GST`='$gst_rate',`Amount`='$amnt3', `updated_at` = '$created_on' WHERE `id`='$lstInsId'");
                
                
                
                }else{
                  
                  

                      $query3="INSERT INTO `master_raw_material` SET `Raw_Material` = '', `Godown_Name`='$godwn_id' , `Material`='$mrn_matid2'  , `Organization`='$orgn_id' ,`Date`='$mrn_dte',`Rate`='$rate',`GST`='$gst_rate',`Amount`='$amnt4',`Quantity`='$mrn_qty_recv',`created_at`='$created_on', `created_by` ='$createdby_id' ";

                        $result3=mysqli_query($con , $query3);

                        $lstInsId = mysqli_insert_id($con);
                        
                }

                     $query4="INSERT INTO `master_raw_material_details` SET `raw_mat_id` = '$lstInsId', `Raw_Material` = '', `Godown_Name`='$godwn_id' , `Material`='$mrn_matid2', `matid` = '$mrn_matid'  , `Organization`='$orgn_id' ,`Date`='$mrn_dte',`Quantity`='$mrn_qty_recv',`Rate`='$rate',`GST`='$gst_rate',`Amount`='$amnt4',`through`='received through MRN',`created_at`='$created_on', `created_by` ='$createdby_id' ";

                        $result4=mysqli_query($con , $query4);

                      }
                  

                  }

                  //End stock update code manufacturing

                  //Store Stock Start By Umesh
                  
                    $url= $_SERVER['HTTP_HOST'];    
                    $url.= $_SERVER['REQUEST_URI'];   
                    $createdBy = $_SESSION['ERP_SESS_ID'];
                      
                    $transacDate = date('Y-m-d');
                    $createdAt = date("Y-m-d h:i:sa");

          $sql_fetchs = mysqli_query($con,"SELECT x.*,z.`org_name_id` FROM `prj_mrn` x,  `prj_dispatch` z WHERE x.`id` = $id  AND x.`mrn_status`='3' AND x.`inv_no`=z.`inv_no` AND x.`suplr_name_id`=z.`suplr_name_id` AND x.`ordr_dt`=z.`ordr_dte` ");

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

                        
                mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`,`transac_withBMS`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, `transac_subProject`,`transac_BMS`, `transac_refNo`, `transac_category`,`transac_materialRate`,`transac_gst`,`transac_amount`, `transac_raisedBy`, `transac_approvedBy`, `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`)  VALUES ('$row2->mrn_mat_id','$transacDate','$row2->mrn_qty_recv','0','$supplier_id','Supplier','NA','NA','NA','NA','$godwn_id','$orgn_id','$fetch->prj_id','$sub_prjct_id','','$id','Material Receivd Through MRN','','','', '$createdBy','NA','$createdBy','$createdAt','$url')");                               

                }
            } else { 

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
                            
                                     
                    mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`,`transac_issuedQty`, `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`,`transac_withBMS`,`transac_withOrganisation`, `transac_store`,  `transac_organisation`, `transac_project`,`transac_subProject`,`transac_BMS`, `transac_refNo`,`transac_category`,`transac_materialRate`,`transac_gst`,`transac_amount`, `transac_raisedBy`,`transac_approvedBy`,  `transac_createdBy`,`transac_createdAt`, `transac_createdFrom`)  VALUES ('$ft_po->matrl_id_pr','$transacDate','$ft_po->dispatched_qty_pr','0','$supplier_id','Supplier','NA','NA','NA','NA','$godwn_id','$orgn_id','$fetch->prj_id','$sub_prjct_id','','$id','Material Receivd Through MRN','','','', '$createdBy','NA','$createdBy','$createdAt','$url')");
                    
                    
                                    
                 }
                                    
                                    
                                    
             }
            
            //Store Stock End By Umesh
            //}

        }

    }

    if ($up_qry)

    {

        $invqry=mysqli_query($con,"SELECT inv_no FROM prj_mrn WHERE id=$id");

        $invres=mysqli_fetch_assoc($invqry);

        $inv_no=$invres['inv_no'];

        //=========Work Flow Notification============

            $created_on= date('Y-m-d H:i:s');

            $page_url="finance/supenvedt.php?mrnid=$id";

            $type_name="Supplier Invoice"; 

            $msg=$type_name." ".$inv_no." is Pending for Commercial Approval";

            $apprv_id="72,74,287";

            saveNotice($con,$id,$type_name,$inv_no,$page_url,'',$msg,$apprv_id,$empid,$created_on);         

        //=========Work Flow Notification============

            

        ?>

        <script>

           alert("MRN Status Updated Successfully.");

           window.close();

           window.opener.location.reload();   

        </script>

        <?php

        include_once ('mrnntfcn.php');

    }

}

?>

<?php

if (isset($_POST['mrn_rchk']))

{
    

    $createdby_id = $_SESSION['ERP_SESS_ID'];

    //$unique_id = $_GET['u_id'];
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $mrn_dte = date('Y-m-d');

    $up_msg = addslashes($_POST['up_msg']);

    $up_qry = mysqli_query($con, "UPDATE `prj_mrn` SET `mrn_status`='1' WHERE `id`=" . $id);

    if ($up_qry)

    {

        $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_mrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$mrn_dte', '$id','$ipaddress')");

?>

<script>

   alert("MRN Status Updated Successfully.");

   window.close();

   window.opener.location.reload();   

</script>
<?php

        include_once ('mrnntfcn.php');

    }

}

?>

<?php

if (isset($_POST['mrn_cancel']))

{    

    $result = mysqli_query($con, "SELECT `mrn_status`, `unique_id` FROM `prj_mrn` WHERE `id` = '$id' AND x.`status`='1'");
    $fetch = mysqli_fetch_object($result);

    $createdby_id = $_SESSION['ERP_SESS_ID'];    

	$inv_no = $_POST['inv_no'];

	$suplr_name_id = $_POST['suplr_name_id'];	

    $mrn_dte = date('Y-m-d');
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $up_msg = addslashes($_POST['up_msg']);

    $up_qry = mysqli_query($con, "UPDATE `prj_mrn` SET `status`='0' WHERE `id`=" . $id);
	

	$up_qry1 = mysqli_query($con, "UPDATE `prj_dispatch` SET `status`='0' WHERE `suplr_name_id`=" . $suplr_name_id. " AND `inv_no` = '" .$inv_no."' AND `unique_id` = '" .$unique_id. "'");

    $result = mysqli_query($con,"SELECT x.`po_no` FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` y WHERE IF(x.`ref_inv_no` != '', x.`ref_inv_no` = y.`inv_no`,'') AND x.`unique_id`=y.`unique_id` AND y.`unique_id`='" .$unique_id. "'");

        while($fetch = mysqli_fetch_object($result)){

            $up_qry2 = mysqli_query($con, "UPDATE `prj_po_order` SET `follow_up_status`='3' WHERE `po_no`=" . $fetch->po_no);

        }     

    if ($up_qry)

    {

        $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_mrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$mrn_dte', '$id','$ipaddress')");

?>

<script>

   alert("MRN is Cancelled Successfully.");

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


if ($mrn_status == 0 || $mrn_status == 1){

?>

                <form name="form" method="post" enctype="multipart/form-data"><?php }?>

                                     

                     <?php

                    $mrn_qry = mysqli_query($con, "SELECT `mrn_no`,`inv_no`, `suplr_name_id`, `ordr_dt`  FROM `prj_mrn` WHERE `id`=" . $id);

                    $mrn_ftch = mysqli_fetch_object($mrn_qry);

                    ?>

                     <div class="row">

                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                           <div class="form-group">

                              <label for="mrn_no">MRN No.</label>

                              <?php echo $mrn_ftch->mrn_no; ?>

                           </div>

                        </div>

                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                           <div class="form-group">

                              <label for="inv_no">Invoice No.</label>

                              <?php echo $mrn_ftch->inv_no; ?>

                           </div>

                        </div>

                     </div>

                     <div class="row">

                        <div class="table-responsive">

                        <table class="table table-striped table-bordered">

                           <thead>

                              <tr class="bg-dark">

                                 <th></th>

                                 <th>Materials</th>

                                 <th>UOM</th>

                                 <th>Quantity Dispatched</th>

                                 <th>Quantity Received</th>

                                 <th>Short / Excess</th>

                              </tr>

                           </thead>

                           <tbody>

                              <?php



if ($mrn_status == 0)

{


    $ftqry = mysqli_query($con, "SELECT z.`modl_id`,z.`uom`,z.`unique_id`,a.`material_name`, z.`ref_inv_no` FROM `prj_mrn` x,`prj_dispatch_initial_po_material` z, `prj_material` a,`prj_dispatch` y WHERE  x.`inv_no` = y.`inv_no`  AND x.`suplr_name_id` = y.`suplr_name_id` AND z.`modl_id`=a.`id` AND IF(z.`ref_inv_no` != '', z.`ref_inv_no` = y.`inv_no`,'') AND y.`unique_id`= z.`unique_id` AND y.`ordr_dte`= x.`ordr_dt`  AND z.`dispatched_qty` <> 0 AND x.`id`=" . $id . " GROUP BY z.`modl_id`");

    $i = 1;

    while ($fetch = mysqli_fetch_object($ftqry))

    {

        $inv_mtrl_qry = mysqli_query($con, "SELECT SUM(o.total) as k FROM (SELECT x.`dispatched_qty` AS total FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` z WHERE x.`unique_id` = '" . $fetch->unique_id . "' AND IF(x.`ref_inv_no` != '', x.`ref_inv_no` = '" . $fetch->ref_inv_no . "','') AND z.`status`='1' AND x.`unique_id`= z.`unique_id` AND IF(x.`ref_inv_no` != '', x.`ref_inv_no` = z.`inv_no`,'')  AND x.`modl_id` = " . $fetch->modl_id . " ) AS o");

        $disp_qty_qry = mysqli_fetch_object($inv_mtrl_qry);

?>

                              <tr>

                                 <td><?php echo $i; ?></td>

                                 <td><input type="hidden" name="mrn_matid[]" id="mrn_matid" value="<?php echo $fetch->modl_id; ?>"><?php echo $fetch->material_name; ?></td>

                                 <td><input type="text" name="mrn_uom[]" id="mrn_uom" value="<?php echo $fetch->uom; ?>" class="form-control" readonly></td>

                                 <td><input type="text" name="mrn_qty_disp[]" id="mrn_qty_disp" value="<?php echo $disp_qty_qry->k; ?>" class="form-control" readonly></td>

                                 <td><input type="text" name="mrn_qty_recv[]" id="mrn_qty_recv" value="" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" onkeyup="getValues()" required autocomplete="off" class="form-control"<?php if ($disp_qty_qry->k == '0'){  echo 'readonly'; } ?> ></td>

                                 <td><input type="text" name="shrt_excs[]" id="shrt_excs" value="" class="form-control" readonly></td>

                              </tr>

                              <script>

                                 function getValues() {  

                                      var obj = document.getElementsByTagName("input");

                                         for(var i=0; i<obj.length; i++) {

                                             if(obj[i].name == "mrn_qty_disp[]"){ 

                                                 var qty = obj[i].value;

                                                }

                                                 if(obj[i].name == "mrn_qty_recv[]"){ 

                                                 var mrn_qty_recv = obj[i].value;

                                                }

                                 

                                             if(obj[i].name == "shrt_excs[]") {

                                                 if(qty >= 0  && mrn_qty_recv >= 0){

                                                   obj[i].value = qty - mrn_qty_recv;

                                                 }

                                            }
                                        }

                                    }                                 

                              </script>                    

                              <?php $i++;

    }

}

else if ($mrn_status == 1)

{   

    $ftqry = mysqli_query($con, "SELECT x.*,y.`material_name` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`unique_id`='$id' AND x.`mrn_qty_recv` <> 'No' AND x.`mrn_matid`=y.`id` ");

    $i = 1;

    while ($fetch = mysqli_fetch_object($ftqry))

    {

?>

                              <tr>

                                 <td><?php echo $i; ?></td>

                                 <td><input type="hidden" name="mrn_matid[]" id="mrn_matid" value="<?php echo $fetch->mrn_matid; ?>"><input type="hidden" name="apndnw_id[]" id="apndnw_id" value="<?php echo $fetch->id; ?>"><?php echo $fetch->material_name; ?></td>

                                 <td><input type="text" name="mrn_uom[]" id="mrn_uom" value="<?php echo $fetch->mrn_uom; ?>" class="form-control" readonly></td>

                                 <td><input type="text" name="mrn_qty_disp[]" id="mrn_qty_disp" value="<?php echo $fetch->mrn_qty_disp; ?>" class="form-control" readonly></td>

                                 <td><input type="text" name="mrn_qty_recv[]" id="mrn_qty_recv" value="<?php echo $fetch->mrn_qty_recv; ?>" required onkeyup="getValues()" autocomplete="off" class="form-control"<?php if ($fetch->mrn_qty_disp == '0'){ echo 'readonly';} ?> ></td>

                                 <td><input type="text" name="shrt_excs[]" id="shrt_excs" value="<?php echo $fetch->shrt_excs; ?>" class="form-control" readonly></td>

                              </tr>

                              <script>

                                 function getValues() {  

                                      var obj = document.getElementsByTagName("input");

                                         for(var i=0; i<obj.length; i++) {

                                             if(obj[i].name == "mrn_qty_disp[]"){ 

                                                 var qty = obj[i].value;

                                                }

                                                 if(obj[i].name == "mrn_qty_recv[]"){ 

                                                 var mrn_qty_recv = obj[i].value;

                                                }

                                 

                                             if(obj[i].name == "shrt_excs[]") {

                                                 if(qty >= 0  && mrn_qty_recv >= 0){

                                                   obj[i].value = qty - mrn_qty_recv;

                                                }                

                                            }

                                    }

                            }

                              </script> 

                              <?php $i++;

    }

}

else if ($mrn_status == 2)

{

    $ftqry = mysqli_query($con, "SELECT x.*,y.`material_name` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`unique_id`='$id' AND x.`mrn_qty_recv` <> 'No' AND x.`mrn_matid`=y.`id` ");

    $i = 1;

    while ($fetch = mysqli_fetch_object($ftqry))

    { ?>

                              <tr>

                                 <td><?php echo $i; ?></td>

                                 <td><?php echo $fetch->material_name; ?></td>

                                 <td><?php echo $fetch->mrn_uom; ?></td>

                                 <td><?php echo $fetch->mrn_qty_disp; ?></td>

                                 <td><?php echo $fetch->mrn_qty_recv; ?></td>

                                 <td>

                                    <?php echo $fetch->shrt_excs; ?>								

                                    <?php									

$shrt_nw_qry1 = mysqli_query($con, "SELECT SUM(`mrn_qty_recv`)as`all_shrt` FROM `prj_shot_mrn_pr` WHERE `mrn_id` ='" . $id . "' AND `mrn_mat_id` ='$fetch->mrn_matid' GROUP BY  `mrn_id`");

	$row2 = mysqli_fetch_object($shrt_nw_qry1);

	if (mysqli_affected_rows($con) > 0)

	{

		$tot_shrt1 = $row2->all_shrt; 

											if ($tot_shrt1 == $fetch->mrn_qty_recv)

											{ if($fetch->shrt_excs <>0){?>

										<span class="label label-success">Updated.</span>

											<?php }}else{?>

	<button type="button" id="chk_updtmatrl<?php echo $i; ?>" class="btn btn-link" data-toggle="modal" data-id="<?php echo $i; ?>"  data-target="#modalsupplyshort<?php echo $i; ?>">Update</button><span id="msg"></span><?php }} else {

												if ($fetch->shrt_excs <> 0)

        { ?>

                                    <button type="button" id="chk_updtmatrl<?php echo $i; ?>" class="btn btn-link" data-toggle="modal" data-id="<?php echo $i; ?>"  data-target="#modalsupplyshort<?php echo $i; ?>">Update</button><span id="msg"></span> <?php

	}} ?>

                                    <div class="modal fade" id="modalsupplyshort<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="supplyshortmodal" aria-hidden="true">

                                       <div class="modal-dialog modal-sm" role="document">

                                          <div class="modal-content" style="width: 550px;">

                                             <div class="modal-header">

                                                <h5 class="modal-title" id="supplyshortmodal">

                                                   <p style="color: darkred;font-size:25px;">Short Supply MRN material Info:</p>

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

                                                         <?php echo $fetch->mrn_uom; ?>

                                                      </div>

                                                   </div>

                                                </div>

                                                <div class="col-lg-12">

                                                   <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Date">Quantity Dispatched :</label>

                                                         <?php echo $fetch->mrn_qty_disp; ?>

                                                      </div>

                                                   </div>

                                                   <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Supplier Name">Quantity Received :</label>

                                                         <?php echo $fetch->mrn_qty_recv; ?>

                                                      </div>

                                                   </div>

                                                </div>

                                                <div class="col-lg-12">

                                                   <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Date">Qty Shot.:</label>

                                                         <?php echo $fetch->shrt_excs; ?>

                                                      </div>

                                                   </div>

                                                </div>

               <form name="shortsupply" method="post" id="shortsupply<?php echo $i; ?>">

               <table class="table table-striped table-bordered">

               <thead>

               <tr class="bg-dark">

               <th>PO No.</th>

               <th>PR No.</th>

               <th>UOM</th>

               <th>Qty. Dispatched</th>															 

               <th>Qty Received</th>

               <th>Shot</th>

               </tr>

               </thead> 

               <tbody>

               <?php			   

$j=0;	

$total_dispatch = 0;

$total_qty_recv = 0;

$total_shrt_excs = 0;		   

				$mtrl_nw_qry = mysqli_query($con, "SELECT x.*,y.`material_name` FROM `prj_shot_mrn_pr` x,`prj_material` y,`prj_mrn` a  WHERE x.`mrn_mat_id`=y.`id` AND x.`mrn_id` = a.`id` AND a.`id` ='".$id."' AND x.`mrn_mat_id` ='$fetch->mrn_matid'") ;

				if(mysqli_affected_rows($con)>0){

        while ($ft_po = mysqli_fetch_object($mtrl_nw_qry))

        {?>

               <tr>

			<input type="hidden" name="pr_matrl_id[]" value="<?php echo $ft_po->mrn_mat_id; ?>">

			<input type="hidden" name="mrn_id[]" value="<?php echo $ft_po->id; ?>">

			<input type="hidden" name="pr_mrn_id[]" value="<?php echo $id; ?>">

               <td><input type="text" name="shrt_po[]" value="<?php echo $ft_po->po_no; ?>" class="form-control" readonly></td>

               <td><input type="text" name="shrt_pr[]" value="<?php echo $ft_po->pr_no; ?>" class="form-control" readonly></td>

               <td><input type="text" name="shrt_pr_uom[]" value="<?php echo $ft_po->uom_pr; ?>" class="form-control" readonly></td>

               <td><input type="text" name="pr_qty_disp[]" id="pr_qty_disp<?php echo $ft_po->id; ?>" value="<?php echo $ft_po->mrn_qty_disp; ?>" class="form-control" readonly></td>

			   <?php $total_dispatch = $total_dispatch + $ft_po->mrn_qty_disp; 

			   $total_qty_recv = $total_qty_recv + $ft_po->mrn_qty_recv; 

			   $total_shrt_excs = $total_shrt_excs + ($ft_po->mrn_qty_disp - $ft_po->mrn_qty_recv); ?>			   

               <td><input type="text" name="<?php echo $ft_po->mrn_mat_id; ?>pr_qty_recv[]" id="pr_qty_recv<?php echo $ft_po->id; ?>" value="<?php echo $ft_po->mrn_qty_recv; ?>" class="form-control" onkeyup="nwgetValues(<?php echo $ft_po->id; ?>, <?php echo $ft_po->mrn_mat_id; ?>)"></td>

               <td><input type="text" name="<?php echo $ft_po->mrn_mat_id; ?>pr_shrt_excs[]" id="pr_shrt_excs<?php echo $ft_po->id; ?>" value="<?php echo $ft_po->mrn_qty_disp - $ft_po->mrn_qty_recv; ?>" class="form-control" readonly></td>

               </tr>

		<?php   $j++;}?>

		<tr><td colspan="3"></td>

		<input type="hidden" id="mrn_recv_qty<?php echo $fetch->mrn_matid; ?>" value="<?php echo $fetch->shrt_excs; ?>">

               <td><input type="text" value="<?php echo $total_dispatch;?>" class="form-control" readonly></td>

               <td><input type="text" name="total_sum_pr_qty_recv[]" id="total_sum_pr_qty_recv<?php echo $fetch->mrn_matid; ?>" value="<?php echo $total_qty_recv;?>" class="form-control" readonly></td>

               <td><input type="text" name="total_sum_pr_shrt_excs[]" id="total_sum_pr_shrt_excs<?php echo $fetch->mrn_matid; ?>" value="<?php echo $total_shrt_excs;?>" class="form-control" readonly></td>

			   </tr>

			   <tr><td colspan="6"><button type="button" id="mrn_pr_update<?php echo $fetch->mrn_matid; ?>" disabled name="mrn_pr_update" onClick="mrn_pr_update1(<?php echo $i; ?>);"  class="btn btn-primary">SUBMIT</button></td></tr>

		<?php }else{            

			$po_qry = mysqli_query($con, "SELECT y.* FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$mrn_ftch->inv_no' AND x.`suplr_name_id` = '$mrn_ftch->suplr_name_id' AND x.`ordr_dte` = '$mrn_ftch->ordr_dt' AND IF(y.ref_inv_no != '', y.ref_inv_no= x.inv_no,'') AND x.`unique_id` = y.`unique_id` AND y.`matrl_id_pr` ='$fetch->mrn_matid'");

			while ($ft_po = mysqli_fetch_object($po_qry)){?>

			<tr>

			<input type="hidden" name="pr_matrl_id[]" value="<?php echo $ft_po->matrl_id_pr; ?>">

			<input type="hidden" name="pr_mrn_id[]" value="<?php echo $id; ?>">

			<input type="hidden" name="mrn_supplier[]" value="<?php echo $mrn_ftch->suplr_name_id; ?>">

			<input type="hidden" name="mrn_inv[]" value="<?php echo $mrn_ftch->inv_no; ?>">			

			   <td><input type="text" name="shrt_po[]" value="<?php echo $ft_po->ref_po_no; ?>" class="form-control" readonly></td>

               <td><input type="text" name="shrt_pr[]" value="<?php echo $ft_po->pr_no; ?>" class="form-control" readonly></td>

               <td><input type="text" name="shrt_pr_uom[]" value="<?php echo $ft_po->uom_pr; ?>" class="form-control" readonly></td>

               <td><input type="text" name="pr_qty_disp[]" id="pr_qty_disp<?php echo $ft_po->id; ?>" value="<?php echo $ft_po->dispatched_qty_pr; ?>" class="form-control" readonly></td>

			   <?php $total_dispatch = $total_dispatch + $ft_po->dispatched_qty_pr; 

			   $total_qty_recv = $total_qty_recv + $ft_po->dispatched_qty_pr; ?>			   

               <td><input type="text" name="<?php echo $ft_po->matrl_id_pr; ?>pr_qty_recv[]" id="pr_qty_recv<?php echo $ft_po->id; ?>" value="<?php echo $ft_po->dispatched_qty_pr; ?>" class="form-control" onkeyup="nwgetValues(<?php echo $ft_po->id; ?>, <?php echo $ft_po->matrl_id_pr; ?>)"></td>

               <td><input type="text" name="<?php echo $ft_po->matrl_id_pr; ?>pr_shrt_excs[]" id="pr_shrt_excs<?php echo $ft_po->id; ?>" value="0" class="form-control" readonly></td>

               </tr>

		<?php   $j++;}?>

		<tr><td colspan="3"></td>

		<input type="hidden" id="mrn_recv_qty<?php echo $fetch->mrn_matid; ?>" value="<?php echo $fetch->shrt_excs; ?>">

               <td><input type="text" value="<?php echo $total_dispatch;?>" class="form-control" readonly></td>

               <td><input type="text" name="total_sum_pr_qty_recv[]" id="total_sum_pr_qty_recv<?php echo $fetch->mrn_matid; ?>" value="<?php echo $total_qty_recv;?>" class="form-control" readonly></td>

               <td><input type="text" name="total_sum_pr_shrt_excs[]" id="total_sum_pr_shrt_excs<?php echo $fetch->mrn_matid; ?>" value="<?php echo $total_shrt_excs;?>" class="form-control" readonly></td>

			   </tr>

		<tr><td colspan="6"><button  id="mrn_pr_submit<?php echo $fetch->mrn_matid; ?>" disabled type="button" name="mrn_pr_submit" onClick="mrn_pr_submit1(<?php echo $i; ?>)" class="btn btn-primary">SUBMIT</button></td></tr>

		<?php }?>

               <script>

                  function nwgetValues(i, j) {				  

                  var total_qty_recv = 0;

				  var total_shrt_excs = 0;

                  var inputs1 = document.getElementsByName(j+'pr_qty_recv[]');

                  var inputs2 = document.getElementsByName(j+'pr_shrt_excs[]');                    

                  var ordr_qty = $('#pr_qty_recv'+i).val();

                  var qty = $('#pr_qty_disp'+i).val();

				  var mrn_recv_qty = $('#mrn_recv_qty'+j).val();				  

                  if(qty > 0  && ordr_qty >= 0){

                   var qty_pend = qty - +ordr_qty;

                    $('#pr_shrt_excs'+i).val(qty_pend)

                  }

                  for(var k=0; k<inputs1.length; k++) {

                  var ip1 = inputs1[k];

                  total_qty_recv += parseFloat(ip1.value);

                  }

                  for(var l=0; l<inputs2.length; l++) {

                  var ip2 = inputs2[l];

                  total_shrt_excs += parseFloat(ip2.value);

                  } 				 

				if(total_shrt_excs==mrn_recv_qty){                  

				  $('#mrn_pr_update'+j).removeAttr("disabled");

				  $('#mrn_pr_submit'+j).removeAttr("disabled");

				}

                else{$('#mrn_pr_update'+j).attr('disabled', 'disabled');

				  $('#mrn_pr_submit'+j).attr('disabled', 'disabled');}				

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

			   <script>function mrn_pr_submit1(m) {

 var prdt = $("#modalsupplyshort"+m).find('input').serialize();

         $.ajax({

                    url:"addshortmrn.php",

                    data:prdt,

                    type:'POST',

                    success:function(e) {

						console.log(e);

                    location.reload() 						

                    }

                  });

           }

		   function mrn_pr_update1(m) {

 var prdt = $("#modalsupplyshort"+m).find('input').serialize();

         $.ajax({

                    url:"updtshortmrn.php",

                    data:prdt,

                    type:'POST',

                    success:function(e) {						

                    location.reload()						

                    }

                  });

           }</script>

               </div>			  

               </fieldset>

               <div class="col-lg-12 col-md-12" >

                  <?php if ($mrn_status == 2)

{ ?>

                  

                  <?php 

				  $disabled = "disabled";

				  $sql_fetchm = mysqli_query($con, "SELECT sum(y.`mrn_qty_recv`) as `all_fnl`, sum(y.`shrt_excs`) as `all_shrt` FROM `prj_mrn_material_received` y WHERE  y.`unique_id` = " . $id . " GROUP BY y.`unique_id`");

    $show = mysqli_fetch_object($sql_fetchm);

	$shrt_nw_qry = mysqli_query($con, "SELECT SUM(`mrn_qty_recv`)as`all_shrt` FROM `prj_shot_mrn_pr` WHERE `mrn_id` ='" . $id . "' GROUP BY  `mrn_id`");

	$row1 = mysqli_fetch_object($shrt_nw_qry);

	if (mysqli_affected_rows($con) > 0)

	{

		$tot_shrt = $row1->all_shrt;

											if ($tot_shrt >= $show->all_fnl)

											{

												$disabled = '';

												}

}

else

{

    if ($show->all_shrt == 0)

    { $disabled = '';

		    }

}
?>

		
                  <!-- Attachment list show by krushna -->

  <div class="row form-group" >

    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

      <p><b>MRN Attachments:</b></p>

        <?php $sql2 = "SELECT x.* FROM `prj_mrn_attachment` x, `prj_mrn` y  WHERE x.`mrn_id`='".$id."'  AND y.`id`=x.`mrn_id`  AND x.`status`='1' ";

          $res2 = mysqli_query($con, $sql2);

          while($row2 = mysqli_fetch_object($res2)){ 

            if($row2->mrn_attach!=''){

            ?>

            <a href="mrn_attachment/<?php echo $row2->mrn_attach;?>" target="_blank">

          <?php echo $row2->mrn_attach; ?></a><br>

        

        <?php } } ?>

      </div>
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

      <p><b>Toll Gate Attachments:</b></p>

        <?php $sql2 = "SELECT x.* FROM `prj_mrn_toll_attachment` x, `prj_mrn` y  WHERE x.`mrn_id`='".$id."'  AND y.`id`=x.`mrn_id`   ";

          $res2 = mysqli_query($con, $sql2);

          while($row2 = mysqli_fetch_object($res2)){ 

            if($row2->toll_attach!=''){

            ?>

            <a href="uploads/toll_document/<?php echo $row2->toll_attach;?>" target="_blank">

          <?php echo $row2->toll_attach; ?></a><br>

        

        <?php } } ?>

      </div>

  </div>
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
                                 <form method="post" enctype="multipart/form-data">
                                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">                                    
                                    <div class="form-group">
                                       <label for="cancel_rf">
                                          <h5 class="fw-bolder m-0">Approver Reason</h5>
                                       </label>
                                       <textarea class="form-control" name="up_msg" id="up_msg" style="resize: none;" required="" placeholder="Mention briefly why you want to Approve it" rows="3"></textarea>
                                    </div>
                                    <div class="form-group">
                                 <label>Attach Invoice</label>
                                 <input type="file" name="file_attchmnt" id="file_attchmnt" value=""  class="form-control" required>
                              </div>
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">                                    
                                    <input name="mrnsbmt" id="mrnsbmt" type="submit" value="Submit" class="btn btn-success mr-2 mt-4" <?php echo $disabled;?>>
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
                                          <input type="submit" name="mrn_rchk" id="mrn_rchk" onClick="return confirm('Why Do You Want To Recheck?');" value="Submit" class="btn btn-success mr-2 mt-4">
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
                                          <input type="submit" name="mrn_cancel" id="mrn_cancel" onClick="return confirm('Why Do You Want To Cancel?');" value="Submit" class="btn btn-success mr-2 mt-4">
                                       </div>
                                    </form>
                                    </div>
                                 </div>
                        </div>                        
                     </div>
                     <!-- /.panel-body -->
                  </div>
                  </div>
                  <?php } else { ?>

                  <div class="row">

                     

                     <!-- Attachment added by krushna -->

                      <div class="col-lg-6 col-md-6 col-sm-6 aptbl">

                      <div class="col-lg-9 col-md-6 col-sm-6"><label>MRN Attachment</label></div>
                     <div class="col-lg-2 col-md-6 col-sm-6">
                        

                        
                        <button type="button" id="addrem" name="addrem" class="btn btn-primary btn-xs addrem"><i class="fa fa-plus fa-fw"></i></button>

                      
                  </div>

                        <div class="col-lg-9 col-md-6 col-sm-6 form-group">

                           

                           <input type="file" name="mrn_attach[]" class="form-control" required="" />

                        </div>
                    

                     </div>

                     

                     <!--  End krushna -->

                     <!-- Attachment added by umesh -->
                     
                     <div class="col-lg-6 col-md-6 col-sm-6 aptal">

                      <div class="col-lg-9 col-md-6 col-sm-6"><label>Toll Gate Attachment</label></div>
                        <div class="col-lg-2 col-md-6 col-sm-6">
                    

                        <button type="button" id="addret" name="addret" class="btn btn-primary btn-xs addret"><i class="fa fa-plus fa-fw"></i></button>                       

                      
                  </div>

                        <div class="col-lg-9 col-md-6 col-sm-6 form-group">

                           

                           <input type="file" name="toll_attach[]" class="form-control"  />

                        </div>



                     </div>
                     
                      
                      

                     <!--  End umesh -->
                     <div class="col-lg-5 col-md-6 col-sm-6" style="clear:both;">

                        <div class="form-group">

                           <label>Message</label>

                           <textarea name="up_msg" id="up_msg" class="form-control" placeholder="Message" required></textarea>

                        </div>

                     </div>

                  </div>

                 

                     <div class="form-group">

                        <input type="submit" name= "mrnsbmt" id="mrnsbmt" value="UPDATE" class="btn btn-success mr-2" >

                        <div id="buttonreplacement" style="margin-left:30px; display:none;">
                            <img src="//www.willmaster.com/images/preload.gif" alt="loading...">
                        </div>

                     </div>

                  

                  <?php } ?>

               

               </form>

               

               

                  <?php 

                    if ($mrn_status != 0)

                    { ?>

  

  

  <!-- End Krushna -->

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
                              $sql_fetchm = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `prj_mrn_updates` x,`mstr_emp` y WHERE x.`unique_id`='$id' AND x.`updt_by_id`=y.`id` ");
    

                              $j = 1;

                              while ($show = mysqli_fetch_object($sql_fetchm)) {

                              ?>
                                 <tr>
                                    <td><?php echo $j; ?></td>
                                    
                                    <td><?php echo $show->fullname; ?></td>
                                    <td><?php echo date('d/m/Y h:i A', strtotime($show->updt_dt)); ?></td>
                                    
                                    <td><?php echo $show->up_msg; ?></td>
                                    <td></td>
                                    <td><?php echo $show->ip_address; ?></td>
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

               

               <div class="modal fade" id="modalmrnprov" tabindex="-1" role="dialog" aria-hidden="true">

                  <div class="modal-dialog" role="document">

                     <div class="modal-content">

                        <div class="modal-header">    

                           <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                           <span aria-hidden="true">&times;</span>

                           </button>

                        </div>

                        <div class="modal-body">

                           <form name="form" method="post" enctype="multipart/form-data">

                              <div class="col-lg-12" style="margin-top: 20px;">

                                 <div class="col-lg-5">

                                    <div class="form-group">

                                       <label>Message</label>

                                       <textarea name="up_msg" id="up_msg" class="form-control" placeholder="Message" required></textarea>

                                    </div>

                                 </div>

                              </div>

                              <div class="form-group col-lg-6 col-md-6">

                                 <label>Attach File</label>

                                 <input type="file" name="file_attchmnt" id="file_attchmnt" value=""  class="form-control" required>

                              </div>

                              <div class="modal-footer">       

                                 <input type="submit" name="mrnsbmt" value="SUBMIT" class="btn btn-success" id="mrnsbmt">

                              </div>

                           </form>

                        </div>

                     </div>

                  </div>

               </div>

               <div class="modal fade" id="modalmrnrechk" tabindex="-1" role="dialog" aria-hidden="true">

                  <div class="modal-dialog" role="document">

                     <div class="modal-content">

                        <div class="modal-header">    

                           <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                           <span aria-hidden="true">&times;</span>

                           </button>

                        </div>

                        <div class="modal-body">

                           <form name="form" method="post" enctype="multipart/form-data">

                              <div class="col-lg-12" style="margin-top: 20px;">

                                 <div class="col-lg-5">

                                    <div class="form-group">

                                       <label>Message</label>

                                       <textarea name="up_msg" id="up_msg" class="form-control" placeholder="Message" required></textarea>

                                    </div>

                                 </div>

                              </div>

                              <div class="modal-footer">       

                                 <input type="submit" name="mrn_rchk" value="SUBMIT" class="btn btn-success" id="mrn_rchk"> 

                              </div>

                           </form>

                        </div>

                     </div>

                  </div>

               </div>

			   <div class="modal fade" id="modalmrncancel" tabindex="-1" role="dialog" aria-hidden="true">

                  <div class="modal-dialog" role="document">

                     <div class="modal-content">

                        <div class="modal-header">    

                           <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                           <span aria-hidden="true">&times;</span>

                           </button>

                        </div>

                        <div class="modal-body">

                           <form name="form" method="post" enctype="multipart/form-data">

						   <input type="hidden" name="inv_no" value="<?php echo $mrn_ftch->inv_no; ?>">

						   <input type="hidden" name="suplr_name_id" value="<?php echo $mrn_ftch->suplr_name_id; ?>">

                              <div class="col-lg-12" style="margin-top: 20px;">

                                 <div class="col-lg-5">

                                    <div class="form-group">

                                       <label>Message</label>

                                       <textarea name="up_msg" id="up_msg" class="form-control" placeholder="Message" required></textarea>

                                    </div>

                                 </div>

                              </div>

                              <div class="modal-footer">       

                                 <input type="submit" name="mrn_cancel" value="SUBMIT" class="btn btn-success" id="mrn_cancel"> 

                              </div>

                           </form>

                        </div>

                     </div>

                  </div>

               </div>

               <!-- //Body Ends Here -->    	

            </div>

            <!-- /.row -->   
            </div>     

       <!-- Append  added by krushna -->

  <script type="text/javascript">

    $(document).ready(function() 

    {//f1 function

        var max_fields      = 5; //Maximum input boxes allowed

        var wrapper         = $(".aptbl"); //Fields wrapper

        var add_button      = $(".addrem"); //Add button ID

        var wrapper1         = $(".aptal"); //Fields wrapper

        var add_button1      = $(".addret"); //Add button ID

        var x=1;      

        $(add_button).click(function(e){ //on add input button click          

            e.preventDefault();

            if(x < max_fields){//max input box allowed

             //text box increment

                 x++;               

                 $(wrapper).append('<div id="append" style="clear:both;"> <div class="col-lg-9 col-md-6 col-sm-6 form-group"><input type="file" name="mrn_attach[]" class="form-control"/></div><div class="col-lg-2 col-md-6 col-sm-6"> <button class="btn btn-xs btn-danger remove_field" ><i class="fa fa-trash fa-fw"></i></button></div></div>');   //add input box   

            }

            $(document).on("click",".remove_field", function(e){ //user click on remove text

                e.preventDefault(); 

                $(this).closest('#append').remove();

                 x--;

            });

        });
        $(add_button1).click(function(e){ //on add input button click          

            e.preventDefault();

            if(x < max_fields){//max input box allowed

             //text box increment
                 x++;               

                 $(wrapper1).append('<div id="append1" style="clear:both;"> <div class="col-lg-9 col-md-6 col-sm-6 form-group"><input type="file" name="toll_attach[]" class="form-control"/></div><div class="col-lg-2 col-md-6 col-sm-6"> <button class="btn btn-xs btn-danger remove_field1" ><i class="fa fa-trash fa-fw"></i></button></div></div>');   //add input box   

            }



            $(document).on("click",".remove_field1", function(e){ //user click on remove text

                e.preventDefault(); 

                $(this).closest('#append1').remove();

                 x--;

            });

        });

    });

    $(document).ready(function(){
      $("form").on("submit", function(){

       document.getElementById("mrnsbmt").style.display = "none"; 
       document.getElementById("buttonreplacement").style.display = ""; 
       return true;
    });
  });
var FirstLoading = true;
function RestoreSubmitButton()
{
   if( FirstLoading )
   {
      FirstLoading = false;
      return;
   }
   document.getElementById("mrnsbmt").style.display = ""; 
   document.getElementById("buttonreplacement").style.display = "none"; 
}

document.onfocus = RestoreSubmitButton;

</script>
</body>

</html>