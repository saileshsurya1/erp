<?php 
    //require_once('../../auth.php'); 
    require_once('../../config.php');
    
    $filename="Material_Issue_Report.csv";
	$file = fopen($filename,"w");
    
    $sql = "SELECT prj_str_dispatch_req_svp.*,mstr_emp.fullname, A.inventory_name as FromStore, B.inventory_name as ToStore FROM prj_str_dispatch_req_svp 
                        INNER JOIN mstr_emp ON prj_str_dispatch_req_svp.dispatchReq_by = mstr_emp.id
                        INNER JOIN prj_inventory A ON prj_str_dispatch_req_svp.dispatchReq_fromStr = A.id
                        INNER JOIN prj_inventory B ON prj_str_dispatch_req_svp.dispatchReq_toStr = B.id
                        WHERE prj_str_dispatch_req_svp.dispatchReq_stat = 1";
    
    $result = mysqli_query($con,$sql);
    
    $i=1;

    $column_header = array("Sl.No.","Req No","Date","Req By","From Store","To Store",
    "Material Name","Avaiable Quantity","Requested Quantity","Dispatched Quantity","Pending Quantity");
	fputcsv($file,$column_header);
	  
    while($fetchp=mysqli_fetch_object($result))
    {
        
        $sql_mat = "SELECT prj_str_dispatch_req_mtrl_svp.*,prj_material.material_name FROM prj_str_dispatch_req_mtrl_svp
            INNER JOIN prj_material ON prj_str_dispatch_req_mtrl_svp.dispatchReqMtrl_mtrl = prj_material.id
            WHERE dispatchReqMtrl_reqNo ='$fetchp->dispatchReq_id'";
        
        $mat_fetchs = mysqli_query($con,$sql_mat);
        
        while($fetchm=mysqli_fetch_object($mat_fetchs))
        {
            $sqlSum = "SELECT SUM(`dispatchIssueMtrl_qty`) as DeliveredQty FROM `prj_str_dispatch_issue_mtrl_svp` 
              WHERE `dispatchIssueMtrl_reqMtrlTbl` = '".$fetchm->dispatchReqMtrl_id."' AND dispatchIssueMtrl_stat = 1";
              $resSum = mysqli_query($con,$sqlSum);
              $rowSum = mysqli_fetch_object($resSum);
              

              $childSql1 = "SELECT (SUM(transac_receivedQty) - SUM(transac_issuedQty)) AS openingBalance FROM prj_store_material_transaction_svp 
              WHERE transac_material = '".$fetchm->dispatchReqMtrl_mtrl."' AND transac_organisation='".$fetchp->dispatchReq_org."' AND transac_store='".$fetchp->dispatchReq_fromStr."' AND transac_stat = 1";
              $childFetchQuery1 = mysqli_query($con,$childSql1);
              $childFetch1 = mysqli_fetch_object($childFetchQuery1);

             
              
              $pend = $fetchm->dispatchReqMtrl_qty - $rowSum->DeliveredQty;
            
            $Data = array($i,$fetchp->dispatchReq_id,$fetchp->dispatchReq_date,$fetchp->fullname,$fetchp->FromStore,$fetchp->ToStore,
            $fetchm->material_name,$childFetch1->openingBalance,$fetchm->dispatchReqMtrl_qty,$rowSum->DeliveredQty,$pend);
	        fputcsv($file,$Data);
	        
	        $i++;
        }
        
    }
    
     fclose($file);

	  header("Content-Description: File Transfer");
	  header("Content-Disposition: attachment; filename=" . $filename);
	  header("Content-Type: application/csv");
	  header("Content-Type: text/html");

	  readfile($filename);
	  unlink($filename);
?>