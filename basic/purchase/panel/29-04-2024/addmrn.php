<?php 
require_once ('../../auth.php');
require_once ('../../config.php');
include('../../workflownotif.php');

$empid = $_SESSION['ERP_SESS_ID'];



if (isset($_POST['mrnsbmt']))

{

    $id = $_GET['id'];

    $createdby_id = $_SESSION['ERP_SESS_ID'];

    $unique_id = $_GET['u_id'];

    $mrn_dte = date('Y-m-d');

    $mrn_status = $_GET['mrn_status'];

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
                
                $result = mysqli_query($con,"SELECT `id` FROM `prj_mrn_material_received` WHERE `status`='1' AND `unique_id`='" . $id. "' AND `mrn_matid` = '" .$mrn_matid."'");
                $cnt1 = mysqli_num_rows($result);
                if($cnt1>0){
                    break;
                }

                $qry = mysqli_query($con, "INSERT INTO `prj_mrn_material_received`(`mrn_matid`, `mrn_uom`, `mrn_qty_disp`, `mrn_qty_recv`, `shrt_excs`, `unique_id`, `status`) VALUES ('$mrn_matid', '$mrn_uom', '$mrn_qty_disp', '$mrn_qty_recv', '$shrt_excs', '$id', '1')");

            }

            $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_mrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`) VALUES ('$up_msg', '$createdby_id', '$mrn_dte', '$id')");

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

            $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_mrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`) VALUES ('$up_msg', '$createdby_id', '$mrn_dte', '$id')");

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

            if($upl){

                $accqry = mysqli_query($con, "UPDATE `prj_mrn` SET `mrn_attachment`='$pic_name' WHERE `id`=" . $id);

                $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_mrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`) VALUES ('$up_msg', '$createdby_id', '$mrn_dte', '$id')");



                // Code update for stock in store After mrn received and approval

                $gid = $id;

                  $sql_fetchs = mysqli_query($con,"SELECT x.*, y.`mrn_matid`,y.`mrn_qty_recv`,z.`org_name_id` FROM `prj_mrn` x, `prj_mrn_material_received` y, prj_dispatch z WHERE x.`id` = $gid AND x.`id` = y.`unique_id`  AND x.`mrn_status`='3' AND x.`inv_no`=z.`inv_no` AND x.`suplr_name_id`=z.`suplr_name_id` AND x.`ordr_dt`=z.`ordr_dte`  ");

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
                
                      //$sql = "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`,  `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, `transac_subProject`, `transac_refNo`, `transac_category`, `transac_raisedBy`, `transac_approvedBy`, `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`) VALUES ('$mrn_matid','$transacDate','$mrn_qty_recv','0','$supplier_id','Supplier','NA','NA','NA','$godwn_id','$orgn_id','NA','NA','$id','Material Receivd Through MRN', '$createdBy','NA','$createdBy','$createdAt','$url')";
                      
                      //$stmt = mysqli_query($con, $sql);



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
		$row = mysqli_fetch_array($sql_fetchs);
		$sub_prjct_id = $row->sp_id;
	}
	if($fetch->ptrm_type == 'CORPORATE' && $fetch->po_term_type != '2'){
	
		$sql_fetchs = mysqli_query($con,"SELECT y.`sp_id` FROM `prj_order` x, `prj_requisition` y, `prj_req_approval` a WHERE y.`project_name` = '$fetch->prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'Office' AND y.`reqno` = '$row2->pr_no'");
		$row = mysqli_fetch_array($sql_fetchs);
		$sub_prjct_id = $row->sp_id;
		
	}
	if($fetch->ptrm_type == 'CMC' && $fetch->po_term_type != '2'){
		$nw_qr = mysqli_query($con,"SELECT x.subprj_id FROM `main_pr_req` x WHERE x.`approval`= '2'   AND x.`project_id`=".$fetch->prj_id." AND x.`cmcpr_no` = '".$row2->pr_no."'");
		$nw_ft = mysqli_fetch_object($nw_qr);
		$sub_prjct_id = $nw_ft->subprj_id;
	}
	if($fetch->ptrm_type == 'RESCO CMC' && $fetch->po_term_type != '2'){
	
	  $rsc_qry = mysqli_query($con,"SELECT x.subprj_id FROM `resco_pr_req` x WHERE x.`approval`= '2' AND x.`project_id`=".$fetch->prj_id." AND x.`rescopr_no` = '".$row2->pr_no."'");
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
		$row = mysqli_fetch_array($sql_fetchs);
		$sub_prjct_id = $row->sp_id;
	}
	if($fetch->ptrm_type == 'CORPORATE' && $fetch->po_term_type != '2'){
	
		$sql_fetchs = mysqli_query($con,"SELECT y.`sp_id` FROM `prj_order` x, `prj_requisition` y, `prj_req_approval` a WHERE y.`project_name` = '$fetch->prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'Office' AND y.`reqno` = '$ft_po->pr_no'");
		$row = mysqli_fetch_array($sql_fetchs);
		$sub_prjct_id = $row->sp_id;
		
	}
	if($fetch->ptrm_type == 'CMC' && $fetch->po_term_type != '2'){
		$nw_qr = mysqli_query($con,"SELECT x.subprj_id FROM `main_pr_req` x WHERE x.`approval`= '2'   AND x.`project_id`=".$fetch->prj_id." AND x.`cmcpr_no` = '".$ft_po->pr_no."'");
		$nw_ft = mysqli_fetch_object($nw_qr);
		$sub_prjct_id = $nw_ft->subprj_id;
	}
	if($fetch->ptrm_type == 'RESCO CMC' && $fetch->po_term_type != '2'){
	
	  $rsc_qry = mysqli_query($con,"SELECT x.subprj_id FROM `resco_pr_req` x WHERE x.`approval`= '2' AND x.`project_id`=".$fetch->prj_id." AND x.`rescopr_no` = '".$ft_po->pr_no."'");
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

    $id = $_GET['id'];

    $createdby_id = $_SESSION['ERP_SESS_ID'];

    $unique_id = $_GET['u_id'];

    $mrn_dte = date('Y-m-d');

    $up_msg = addslashes($_POST['up_msg']);

    $up_qry = mysqli_query($con, "UPDATE `prj_mrn` SET `mrn_status`='1' WHERE `id`=" . $id);

    if ($up_qry)

    {

        $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_mrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`) VALUES ('$up_msg', '$createdby_id', '$mrn_dte', '$id')");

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

    $id = $_GET['id'];

    $createdby_id = $_SESSION['ERP_SESS_ID'];

    $unique_id = $_GET['u_id'];

	$inv_no = $_POST['inv_no'];

	$suplr_name_id = $_POST['suplr_name_id'];

	

    $mrn_dte = date('Y-m-d');

    $up_msg = addslashes($_POST['up_msg']);

    $up_qry = mysqli_query($con, "UPDATE `prj_mrn` SET `status`='0' WHERE `id`=" . $id);

	

	$up_qry1 = mysqli_query($con, "UPDATE `prj_dispatch` SET `status`='0' WHERE `suplr_name_id`=" . $suplr_name_id. " AND `inv_no` = '" .$inv_no."' AND `unique_id` = '" .$unique_id. "'");

    //$result = mysqli_query($con,"SELECT x.`id` FROM `prj_po_order` x,`prj_dispatch` y,`prj_mrn` z WHERE x.`supl_name` = z.`suplr_name_id` AND y.`inv_no`=z.`inv_no` AND y.`ref_unq_id` =x.`unique_id` AND x.`status`='1' AND z.`suplr_name_id`=" . $suplr_name_id. " AND z.`inv_no` = '" .$inv_no."'");



    $result = mysqli_query($con,"SELECT x.`po_no` FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` y WHERE IF(x.`ref_inv_no` != '', x.`ref_inv_no` = y.`inv_no`,'') AND x.`unique_id`=y.`unique_id` AND y.`unique_id`='" .$unique_id. "'");

        while($fetch = mysqli_fetch_object($result)){

            $up_qry2 = mysqli_query($con, "UPDATE `prj_po_order` SET `follow_up_status`='3' WHERE `po_no`='" . $fetch->po_no."'");

        }

        

    //$up_qry2 = mysqli_query($con, "UPDATE `prj_po_order` SET `follow_up_status`='3' WHERE `id`=" . $fetch->id);

    if ($up_qry)

    {

        $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_mrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`) VALUES ('$up_msg', '$createdby_id', '$mrn_dte', '$id')");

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

      <title>Update MRN : Suryam Group</title>

      <!-- Bootstrap Core CSS -->

      <link href="../../css/bootstrap.min.css" rel="stylesheet">

      <!-- MetisMenu CSS -->

      <link href="../../css/metisMenu.min.css" rel="stylesheet">

      <!-- Timeline CSS -->

      <link href="../../css/timeline.css" rel="stylesheet">

      <!-- Custom CSS -->

      <link href="../../css/startmin.css" rel="stylesheet">

      <!-- Morris Charts CSS -->

      <link href="../../css/morris.css" rel="stylesheet">

      <!-- Custom Fonts -->

      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

      <!-- jQuery -->

      <script src="../../js/jquery.min.js"></script>

      <!-- Bootstrap Core JavaScript -->

      <script src="../../js/bootstrap.min.js"></script>

      <link rel="shortcut icon" href="images/favicon.png" />

      <!-- DATETIMEPICKER CDNs -->

      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

      <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->

      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

      <!-- DATETIMEPICKER CDNs -->

      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

      <link rel="shortcut icon" href="images/favicon.png" />

   </head>

   <body>

    

      <div id="wrapper">

         <div id="page-wrapper" style="margin-left: 0;">

            <div class="row">

               <div class="col-lg-12">

                  <h4 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Update MRN : </h4>

               </div>

               <!-- /.col-lg-12 -->

            </div>

            <!-- /.row -->

            <div class="row">

               <!-- Body Starts Here -->  

               <?php

if (isset($msg))

{

    echo "<b style=color:green;>" . $msg . "</b>";

    echo "<br>";

}

if ($mrn_status == 0 || $mrn_status == 1){

?>

                <form name="form" method="post" enctype="multipart/form-data"><?php }?>

                  <fieldset>

                     <legend>

                        <h5><b>Basic:</b></h5>

                     </legend>

                     <?php

$id = $_GET['id'];

$mrn_qry = mysqli_query($con, "SELECT `mrn_no`,`inv_no`, `suplr_name_id`, `ordr_dt`  FROM `prj_mrn` WHERE `id`=" . $id);

$mrn_ftch = mysqli_fetch_object($mrn_qry);

?>

                     <div class="col-lg-12">

                        <div class="col-lg-3">

                           <div class="form-group">

                              <label for="mrn_no">MRN No.</label>

                              <input type="text" name="mrn_no" id="mrn_no" placeholder="MRN No." autocomplete="off" readonly="" class="form-control" value="<?php echo $mrn_ftch->mrn_no; ?>">

                           </div>

                        </div>

                        <div class="col-lg-3">

                           <div class="form-group">

                              <label for="inv_no">Invoice No.</label>

                              <input type="text" name="inv_no" id="inv_no" placeholder="MRN No." autocomplete="off" readonly="" class="form-control" value="<?php echo $mrn_ftch->inv_no; ?>">

                           </div>

                        </div>

                     </div>

                     <div class="col-lg-12">

                        <b>Material Details:</b>

                        <table class="table table-bordered table-hover">

                           <thead>

                              <tr>

                                 <th>Sl. No.</th>

                                 <th>Materials</th>

                                 <th>UOM</th>

                                 <th>Quantity Dispatched</th>

                                 <th>Quantity Received</th>

                                 <th>Short / Excess</th>

                              </tr>

                           </thead>

                           <tbody>

                              <?php

$mrn_status = $_GET['mrn_status'];

$id = $_GET['id'];

$unique_id = $_GET['u_id'];

if ($mrn_status == 0)

{



    //$ftqry = mysqli_query($con,"SELECT z.*,a.`material_name` FROM `prj_mrn` x,`prj_dispatch` y,`prj_dispatch_material` z,`prj_material` a WHERE x.`inv_no` = y.`inv_no` AND y.`unique_id`=z.`unique_id` AND z.`trnst_matid` = a.`id` AND x.`id`=".$id);

   

    $ftqry = mysqli_query($con, "SELECT z.`modl_id`,z.`uom`,z.`unique_id`,a.`material_name`, z.`ref_inv_no` FROM `prj_mrn` x,`prj_dispatch_initial_po_material` z, `prj_material` a,`prj_dispatch` y WHERE  x.`inv_no` = y.`inv_no`  AND x.`suplr_name_id` = y.`suplr_name_id` AND z.`modl_id`=a.`id` AND IF(z.`ref_inv_no` != '', z.`ref_inv_no` = y.`inv_no`,'') AND y.`unique_id`= z.`unique_id` AND y.`ordr_dte`= x.`ordr_dt`  AND z.`dispatched_qty` <> 0 AND y.`status` = '1' AND x.`id`=" . $id . " GROUP BY z.`modl_id`");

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

                                 <td><input type="text" name="mrn_qty_recv[]" id="mrn_qty_recv" value="" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" onkeyup="getValues()" required autocomplete="off" class="form-control"<?php if ($disp_qty_qry->k == '0')

        { 

            echo 'readonly';

        } ?> ></td>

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

                                                   obj[i].value = parseFloat(qty - mrn_qty_recv).toFixed(2);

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

                                 <td><input type="text" name="mrn_qty_recv[]" id="mrn_qty_recv" value="<?php echo $fetch->mrn_qty_recv; ?>" required onkeyup="getValues()" autocomplete="off" class="form-control"<?php if ($fetch->mrn_qty_disp == '0')

        {

            echo 'readonly';

        } ?> ></td>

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

                                                   obj[i].value = parseFloat(qty - mrn_qty_recv).toFixed(2);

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

               <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>

               <thead>

               <tr style="background-color:#ed7b88;">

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

                   var qty_pend = parseFloat(qty - +ordr_qty).toFixed(2);

                    $('#pr_shrt_excs'+i).val(qty_pend)

                  }

                  

                  

                  

                  for(var k=0; k<inputs1.length; k++) {

                  var ip1 = inputs1[k];                  

                  

                  total_qty_recv += ip1.value;

				  

                  

                  }

                  for(var l=0; l<inputs2.length; l++) {

                  var ip2 = inputs2[l];                  

                  

                  total_shrt_excs += ip2.value;

                  } 

				 //alert(mrn_recv_qty);

				if(parseFloat(total_shrt_excs).toFixed(2)==parseFloat(mrn_recv_qty).toFixed(2)){

                  

				  $('#mrn_pr_update'+j).removeAttr("disabled");

				  $('#mrn_pr_submit'+j).removeAttr("disabled");

				}

else{$('#mrn_pr_update'+j).attr('disabled', 'disabled');

				  $('#mrn_pr_submit'+j).attr('disabled', 'disabled');}				

                  jQuery("#total_sum_pr_qty_recv"+j).val(parseFloat(total_qty_recv).toFixed(2));

                  

                 

                  jQuery("#total_sum_pr_shrt_excs"+j).val(parseFloat(total_shrt_excs).toFixed(2));	

                    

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

               <div class="col-lg-12" >

                  <div class="col-lg-8">

                  </div>

                  <?php if ($mrn_status == 2)

{ ?>

                  <div class="col-lg-1">

                     <div class="form-group">

                        <input type="button" name= "mrn_rchk" id="mrn_rchk" data-toggle="modal" data-target="#modalmrnrechk" value="RECHECK" class="btn btn-danger mr-2" >

                     </div>

                  </div>

				  <div class="col-lg-1">

                     <div class="form-group">

                        <input type="button" name= "mrn_cancel" id="mrn_cancel" data-toggle="modal" data-target="#modalmrncancel" value="CANCEL" class="btn btn-info mr-2" >

                     </div>

                  </div>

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

												<div class="col-lg-1">

                     <div class="form-group">

                        <input type="button" name= "mrnaprv" id="mrnaprov" data-toggle="modal" data-target="#modalmrnprov" value="APPROVE" class="btn btn-success mr-2" <?php echo $disabled;?>  >

                     </div>

                  </div>

												

                  

                  <?php



}

else

{

    

 ?>

                  <div class="col-lg-12" style="margin-top: 20px;">

                     <div class="col-lg-5">

                        <div class="form-group">

                           <label>Message</label>

                           <textarea name="up_msg" id="up_msg" class="form-control" placeholder="Message" required></textarea>

                        </div>

                     </div>
                     <div class="col-lg-12">
                     <div class="row">
                         
                         <div class="col-lg-6">

                     <!-- Attachment added by krushna -->

                      <div class="col-lg-5 aptbl">

                        <div class="form-group">

                           <label>MRN Attachment</label>

                           <input type="file" name="mrn_attach[]" class="form-control"  style="width:250px;"  />

                        </div>



                     </div>

                     <div class="form-group">

                        <input type="button" id="addrem" name="addrem" class="btn btn-xs btn-primary addrem" value="+ Add">

                      </div>
                      
                      </div>

                     <!--  End krushna -->
                     
                     <!-- Attachment added by umesh -->
                     
                     <div class="col-lg-6">

                      <div class="col-lg-5 aptal">

                        <div class="form-group">

                           <label>Toll Gate Attachment</label>

                           <input type="file" name="toll_attach[]" class="form-control"  style="width:250px;"  />

                        </div>



                     </div>

                     <div class="form-group">

                        <input type="button" id="addret" name="addret" class="btn btn-xs btn-primary addret" value="+ Add">

                      </div>
                      
                      </div>

                     <!--  End umesh -->
                     
                     </div>
                     </div>

                  </div>

                  <div class="col-lg-1">

                     <div class="form-group">

                        <input type="submit" name= "mrnsbmt" id="mrnsbmt" value="UPDATE" class="btn btn-success mr-2" >

                        <div id="buttonreplacement" style="margin-left:30px; display:none;">
<img src="//www.willmaster.com/images/preload.gif" alt="loading...">
</div>

                     </div>

                  </div>

                  <?php

} ?>

               </div>

               </form>

               <p style="padding-top:20px;">&nbsp;</p>

               <fieldset>

                  <?php $mrn_status = $_GET['mrn_status'];

if ($mrn_status != 0)

{ ?>



  <!-- Attachment list show by krushna -->

  <div class="col-lg-12" >

    <div class="col-lg-5">

      <p><b>MRN Attachments:</b></p>

        <?php $sql2 = "SELECT x.* FROM `prj_mrn_attachment` x, prj_mrn y  WHERE x.`mrn_id`='".$_GET['id']."'  and y.id=x.mrn_id  and x.status='1' ";

          $res2 = mysqli_query($con, $sql2);

          while($row2 = mysqli_fetch_object($res2)){ 

            if($row2->mrn_attach!=''){

            ?>

            <a href="mrn_attachment/<?php echo $row2->mrn_attach;?>" target="_blank">

          <?php echo $row2->mrn_attach; ?></a><br>

        

        <?php } } ?>

      </div>
      <div class="col-lg-5">

      <p><b>Toll Attachments:</b></p>

        <?php $sql2 = "SELECT x.* FROM `prj_mrn_toll_attachment` x, prj_mrn y  WHERE x.`mrn_id`='".$_GET['id']."'  and y.id=x.mrn_id   ";

          $res2 = mysqli_query($con, $sql2);

          while($row2 = mysqli_fetch_object($res2)){ 

            if($row2->toll_attach!=''){

            ?>

            <a href="uploads/toll_document/<?php echo $row2->toll_attach;?>" target="_blank">

          <?php echo $row2->toll_attach; ?></a><br>

        

        <?php } } ?>

      </div>

  </div>

  <p style="padding-top:20px;">&nbsp;</p>

  <!-- End Krushna -->



                  <div class="col-lg-12">

                     <b>MRN Update Details:</b>

                     <table class="table table-bordered table-hover">

                        <thead>

                           <tr>

                              <th>Sl. No.</th>

                              <th>Employee</th>

                              <th>Message</th>

                              <th>Date</th>

                           </tr>

                        </thead>

                        <tbody>

                           <?php $unique_id = $_GET['id'];

    $nm_qry = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `prj_mrn_updates` x,`mstr_emp` y WHERE x.`unique_id`='$unique_id' AND x.`updt_by_id`=y.`id` ");

    $j = 1;

    while ($emp_ft = mysqli_fetch_object($nm_qry))

    { ?>

                           <tr>

                              <td><?php echo $j; ?></td>

                              <td><?php echo $emp_ft->fullname; ?></td>

                              <td><?php echo $emp_ft->up_msg; ?></td>

                              <td><?php echo $emp_ft->updt_dt; ?></td>

                           </tr>

                           <?php $j++;

    } ?>

                        </tbody>

                     </table>

                  </div>

                  <?php

} ?>

               </fieldset>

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

         <!-- /#page-wrapper -->       

      </div>

      <!-- /#wrapper -->

      <!-- Metis Menu Plugin JavaScript -->

      <script src="../../js/metisMenu.min.js"></script>

      <!-- Custom Theme JavaScript -->

      <script src="../../js/startmin.js"></script>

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

               

                 $(wrapper).append('<div id="append"> <input type="file" name="mrn_attach[]" class="form-control" style="width:250px;"/> <button class="btn btn-xs btn-danger remove_field"  style="margin-top: 3px;">X</button></div>');   //add input box

   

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

               

                 $(wrapper1).append('<div id="append1"> <input type="file" name="toll_attach[]" class="form-control" style="width:250px;"/> <button class="btn btn-xs btn-danger remove_field1"  style="margin-top: 3px;">X</button></div>');   //add input box

   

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

  <!-- End Krushna -->

   </body>

</html>