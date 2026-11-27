<?php
$filename = 'all_dispatch_dwnld.csv';
header("Content-Description: File Transfer");
 header("Content-Disposition: attachment; filename=" . $filename);
 header("Content-Type: application/csv");
 header("Content-Type: text/html");
    require_once('../../auth.php');
    require_once('../../config.php');
   

    

    
    $file = fopen($filename, 'w');
    
    
    $column_headers = array("Sl.No.","Transit Date","Dispatch Date", "Invoice No.", "Invoice Date", "Supplier Name", "Organisation", "Project", "Godown","No Of Bags", "Transporter","Mode","Vehicle","Consignment No","Dispatch From ","Sender Contact No","Dispatch To","Receiver Contact No","Expected Arrival Date","Freight Amount","Freight Type","Advance Amount","Final Amount", "Arrival Date");
   
    
    fputcsv($file, $column_headers);
    

    if($_GET['tab_pane']=="1"){
    
    $query = "SELECT x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '0'";

} 
if($_GET['tab_pane']=="2"){
    
                                       
    $query = "SELECT x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '1' GROUP BY x.`unique_id`";
}

      $query .= "  ORDER BY x.`id` DESC";         
               
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {


            
           

       
            
        $data = array(
            $i,
            $fetch->created_on,
            $fetch->dispatch_date,
            $fetch->inv_no." dated. ".$fetch->invc_dte,
            $fetch->invc_dte,
            $fetch->supplier_name,
            $fetch->organisation,
            $fetch->pname,
            $fetch->inventory_name,
            $fetch->no_of_bags,
            $fetch->transporter,
            $fetch->trpt_mode,
            $fetch->vehicle,
            $fetch->consgnmnt_no,
            $fetch->dispatch_from,
            $fetch->dsptch_frm_cntct_no,
            $fetch->dispatch_to,            
            $fetch->dsptch_to_cntct_no,
            $fetch->expctd_arrvl_date,
            $fetch->freight_amnt,
            $fetch->freight_type,
            $fetch->advnce_amnt,
            $fetch->final_amnt,
            $fetch->arrval_date
            
            

        );
    
    
        fputcsv($file, $data);  
        $i++;
        }
    }

    fclose($file);
   
    readfile($filename);
    unlink($filename);
    exit();
?>
