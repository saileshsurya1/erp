<?php  
if($ssid=='316')
{
	// Code update for stock in store After mrn received and approval

      $sql_fetchs = mysqli_query($con,"SELECT x.*, y.`mrn_matid`,y.`mrn_qty_recv`,z.`org_name_id` FROM `prj_mrn` x, `prj_mrn_material_received` y, prj_dispatch z WHERE  x.`id` = y.`unique_id`  AND x.`mrn_status`='3' AND x.`inv_no`=z.`inv_no` AND x.`suplr_name_id`=z.`suplr_name_id` AND x.`ordr_dt`=z.`ordr_dte`  ");
       while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
        
         $mrn_matid = $fetchs->mrn_matid;
         $orgn_id = $fetchs->org_name_id;
         $mrn_qty_recv = $fetchs->mrn_qty_recv;
         $godwn_id = $fetchs->godwn_id;
         $created_on = date('Y-m-d H:i:s');
         $mrn_dte=$fetchs->mrn_dte;
    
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

            $query2="INSERT INTO `prj_godown_stock_dtwise` SET `godown_id`='$godwn_id' , `material_id`='$mrn_matid'  , `org_id`='$orgn_id'  ,`date`='$mrn_dte',`status`='1',`stock_qty`='$mrn_qty_recv',`opening_stock`='$opening_stock',`closing_stock`='$closing_stock',`type`='1',`created_on`='$created_on' ";
            $result2=mysqli_query($con , $query2);

          }
          else{
            $opening_stock=0;
            $closing_stock=$mrn_qty_recv;
            $query2="INSERT INTO `prj_godown_stock_dtwise` SET `godown_id`='$godwn_id' , `material_id`='$mrn_matid'  , `org_id`='$orgn_id'  ,`date`='$mrn_dte',`status`='1',`stock_qty`='$mrn_qty_recv',`opening_stock`='$opening_stock',`closing_stock`='$closing_stock',`type`='1',`created_on`='$created_on' ";
            $result2=mysqli_query($con , $query2);
          }



      }
      //End stock update code

      
      
      $sql_fetchs = mysqli_query($con,"SELECT x.*, y.`quantity`,y.`inventory_name`,y.`entry_date` FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE  x.`unique_id` = y.`unique_id`  ");
       while ($fetchs = mysqli_fetch_object($sql_fetchs)) {

       		$mrn_matid = $fetchs->material_name;
         $orgn_id = $fetchs->orgn_id;
         $mrn_qty_recv = $fetchs->quantity;
         $godwn_id = $fetchs->inventory_name;
         $created_on = date('Y-m-d H:i:s');
         $mrn_dte=$fetchs->entry_date;
    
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

            $query2="INSERT INTO `prj_godown_stock_dtwise` SET `godown_id`='$godwn_id' , `material_id`='$mrn_matid'  , `org_id`='$orgn_id'  ,`date`='$mrn_dte',`status`='1',`stock_qty`='$mrn_qty_recv',`opening_stock`='$opening_stock',`closing_stock`='$closing_stock',`type`='1',`created_on`='$created_on' ";
            $result2=mysqli_query($con , $query2);

          }
          else{
            $opening_stock=0;
            $closing_stock=$mrn_qty_recv;
            $query2="INSERT INTO `prj_godown_stock_dtwise` SET `godown_id`='$godwn_id' , `material_id`='$mrn_matid'  , `org_id`='$orgn_id'  ,`date`='$mrn_dte',`status`='1',`stock_qty`='$mrn_qty_recv',`opening_stock`='$opening_stock',`closing_stock`='$closing_stock',`type`='1',`created_on`='$created_on' ";
            $result2=mysqli_query($con , $query2);
          }

       }

}
?>