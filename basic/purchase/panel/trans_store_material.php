<?php require_once ('../../config.php');


  session_start();
            $url= $_SERVER['HTTP_HOST'];    
                      $url.= $_SERVER['REQUEST_URI'];   
                      $createdBy = $_SESSION['ERP_SESS_ID'];
                      
                      $transacDate = date('Y-m-d');
                      $createdAt = date("Y-m-d h:i:sa");          
                      
                      
                      $sql_fetchs2 = mysqli_query($con,"SELECT DISTINCT(`transac_refNo`) as id FROM `prj_store_material_transaction_svp2` WHERE `transac_category` = 'Material Receivd Through MRN'");

                  while($fetchs2 = mysqli_fetch_object($sql_fetchs2)){

                   
                 $id = $fetchs2->id;

                 $sql_fetchs1 = mysqli_query($con,"SELECT x.*,z.`org_name_id` FROM `prj_mrn` x, `prj_dispatch` z WHERE x.`id` = $id  AND x.`inv_no`=z.`inv_no` AND x.`suplr_name_id`=z.`suplr_name_id` AND x.`ordr_dt`=z.`ordr_dte`  ");

                   $fetchs1 = mysqli_fetch_object($sql_fetchs1);

                 
                     $orgn_id = $fetchs1->org_name_id;

                    

                     $godwn_id = $fetchs1->godwn_id;
                     $supplier_id = $fetchs1->suplr_name_id;

                     
      
                      
                  
                  
                 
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
		$sub_prjct_id = $aset_ft->sub_project;
	}
	if($fetch->po_term_type == '2'){
	    $sub_prjct_id = $fetch->sp_id;
	}

		
		mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, `transac_subProject`, `transac_refNo`, `transac_category`, `transac_raisedBy`, `transac_approvedBy`,`transac_createdBy`, `transac_createdAt`, `transac_createdFrom`)  VALUES ('$row2->mrn_mat_id','$transacDate','$row2->mrn_qty_recv','0','$supplier_id','Supplier','NA','NA','NA','$godwn_id','$orgn_id','$fetch->prj_id','$sub_prjct_id','$id','Material Receivd Through MRN', '$createdBy','NA','$createdBy','$createdAt','$url')");	
			

				

			}
	} else {
			
		

$mrn_qry = mysqli_query($con, "SELECT `unique_id`,`inv_no`, `suplr_name_id`, `ordr_dt`  FROM `prj_mrn` WHERE `id`=" . $id);

$mrn_ftch = mysqli_fetch_object($mrn_qry);
				
					
				$po_qry = mysqli_query($con, "SELECT y.* FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE y.`ref_inv_no` = '$mrn_ftch->inv_no' AND x.`suplr_name_id` = '$mrn_ftch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$mrn_ftch->unique_id'  AND y.`dispatched_qty_pr` <> '' GROUP BY y.`ref_po_no`, `pr_no`,`matrl_id_pr`");
					while ($ft_po = mysqli_fetch_object($po_qry)){
				
				  
				$sql_fetch = mysqli_query($con,"SELECT x.`ptrm_type`, x.`prj_id`, y.`sp_id`, y.`po_term_type` FROM `pur_po_terms` x,`prj_quote_material_vitual_table` b, `prj_quotation` y  WHERE b.`pr_no` = '$ft_po->pr_no' AND x.`unique_id`=b.`unique_id` AND x.`quotn_id` = y.`quote_no`  GROUP BY b.`pr_no`");
	
	$fetch = mysqli_fetch_object($sql_fetch);
	//echo $fetch->ptrm_type.' '.$fetch->prj_id.'<br />';
	
	if(isset($fetch->ptrm_type) && $fetch->ptrm_type == 'EPC' && $fetch->po_term_type != '2'){
		$sql_fetchs = mysqli_query($con,"SELECT y.`reqno`,y.`sp_id` FROM `prj_order` x, `prj_requisition` y,`prj_subproject` z, `prj_req_approval` a WHERE x.`project_name` = '$fetch->prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND y.`sp_id`=z.`id` AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'EPC' AND y.`reqno` = '$ft_po->pr_no'");
		$row = mysqli_fetch_object($sql_fetchs);
		 $sub_prjct_id = $row->sp_id;
	}
	if(isset($fetch->ptrm_type) && $fetch->ptrm_type == 'CORPORATE' && $fetch->po_term_type != '2'){
		$sql_fetchs = mysqli_query($con,"SELECT y.`sp_id` FROM `prj_order` x,`prj_requisition` y, `prj_req_approval` a WHERE y.`project_name` = '$fetch->prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'Office' AND y.`reqno` = '$ft_po->pr_no'");
		$row = mysqli_fetch_object($sql_fetchs);
		 $sub_prjct_id = $row->sp_id;
		
	}
	if(isset($fetch->ptrm_type) && $fetch->ptrm_type == 'CMC' && $fetch->po_term_type != '2'){
		$nw_qr = mysqli_query($con,"SELECT x.`subprj_id` FROM `main_pr_req` x WHERE x.`approval`= '2'   AND x.`project_id`=".$fetch->prj_id." AND x.`cmcpr_no` = '".$ft_po->pr_no."'");
		$nw_ft = mysqli_fetch_object($nw_qr);
		$sub_prjct_id = $nw_ft->subprj_id;
	}
	if(isset($fetch->ptrm_type) && $fetch->ptrm_type == 'RESCO CMC' && $fetch->po_term_type != '2'){
	
	  $rsc_qry = mysqli_query($con,"SELECT x.`subprj_id` FROM `resco_pr_req` x WHERE x.`approval`= '2' AND x.`project_id`=".$fetch->prj_id." AND x.`rescopr_no` = '".$ft_po->pr_no."'");
	  $rsco_ft = mysqli_fetch_object($rsc_qry);
	  $sub_prjct_id = $rsco_ft->subprj_id;
	}
	if($fetch->ptrm_type == 'ASSETS' && $fetch->po_term_type != '2'){
		$aset_qry = mysqli_query($con,"SELECT x.* FROM `aset_pr` x WHERE x.`status`= '1' AND x.`project`=".$fetch->prj_id." AND x.`aset_pr_no` = '".$ft_po->pr_no."'");
	    $aset_ft = mysqli_fetch_object($aset_qry);
		$sub_prjct_id = $aset_ft->sub_project;
	}
	if($fetch->po_term_type == '2'){
	   $sub_prjct_id = $fetch->sp_id; 
	}

	//echo "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`,`transac_issuedQty`, `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`,`transac_withOrganisation`, `transac_store`,  `transac_organisation`, `transac_project`,`transac_subProject`, `transac_refNo`,`transac_category`, `transac_raisedBy`,`transac_approvedBy`,  `transac_createdBy`,`transac_createdAt`, `transac_createdFrom`)  VALUES ('$ft_po->matrl_id_pr','$transacDate','$ft_po->dispatched_qty_pr','0','$supplier_id','Supplier','NA','NA','NA','$godwn_id','$orgn_id','$fetch->prj_id','$sub_prjct_id','$id','Material Receivd Through MRN', '$createdBy','NA','$createdBy','$createdAt','$url')";
		
				mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`,`transac_issuedQty`, `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`,`transac_withOrganisation`, `transac_store`,  `transac_organisation`, `transac_project`,`transac_subProject`, `transac_refNo`,`transac_category`, `transac_raisedBy`,`transac_approvedBy`,  `transac_createdBy`,`transac_createdAt`, `transac_createdFrom`)  VALUES ('$ft_po->matrl_id_pr','$transacDate','$ft_po->dispatched_qty_pr','0','$supplier_id','Supplier','NA','NA','NA','$godwn_id','$orgn_id','$fetch->prj_id','$sub_prjct_id','$id','Material Receivd Through MRN', '$createdBy','NA','$createdBy','$createdAt','$url')");	
					


					
					
                  }	
					
					
			}	
			
                  }	
?>