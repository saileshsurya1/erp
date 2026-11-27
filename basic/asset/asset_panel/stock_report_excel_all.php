<?php 
   $filename = "stock_report.csv";
   // Download
   header("Content-Description: File Transfer");
   header("Content-Disposition: attachment; filename=".$filename);
   header("Content-Type: application/csv");
   require_once('../../auth.php');
   require_once('../../config.php'); 
   ?>
<?php 
   error_reporting(E_ALL);
   
   $file = fopen($filename,"w");
   $lineData = array("Slno","Asset No.","Serial No.","Name Of Asset","Sub Type","Category","Sub-Category","Date Of Purchase","Supplier","Invoice No.","QTY","Item Sub Type","Orgenisation"," Current Location","Used By", "From Date","Item Name","Amount","Godown","Warrenty", "Status");
    fputcsv($file,$lineData);
   
    if(isset($_GET['intValue'])) {
    $search = $_GET['select_search'];
    $tabId  = $_GET['intValue'];
    $spname = $_GET['spname'];
    $pname = $_GET['pname'];
    $fromdate = $_GET['fromDate'];
    $todate = $_GET['toDate'];
    $query = $_GET["query"];
     $search_input_all = $_GET['search_input_all'];
     $sortby =  "ORDER BY x.`id` DESC";
    $table = '';
    $wherecon="";
   
    if ($_GET['pname']) {
        $dop = str_replace('/', '-', $_GET["pname"]);  
        $date1 = date("Y-m-d", strtotime($dop));
        if ($search ==4) {
        $wherecon .=" AND Date(x.date_purchase) = '".$date1."' ";
        }else if($search ==10){
            $wherecon .=" AND created_on = '".$date1."' ";
        }
    }
    if ($search ==1) {
     $wherecon .=" AND x.auto_serial = '".$spname."' ";
    }else if($search ==2){
      $wherecon .=" AND x.serial_no = '".$spname."' ";
    }else if($search ==3){
      $wherecon .=" AND x.description = '".$spname."' ";
    }else if($search ==5){
      $wherecon .=" AND x.supplier = '".$spname."' ";
    }else if($search ==6){
      $wherecon .=" AND x.inv_no = '".$spname."' ";
    }else if($search ==7){
      $wherecon .=" AND x.qty = '".$spname."' ";
    }else if($search ==8){
      $wherecon .=" AND a.project_site = '".$spname."' ";
    }else if($search ==9){
      $wherecon .=" AND a.fullname = '".$spname."' ";
    }else if($search ==10){
      $wherecon .=" AND a.fullname = '".$spname."' ";
    }else if($search ==15){
      $wherecon .=" AND w.id = '".$spname."' ";
    }else if($search ==11){
      $wherecon .=" AND y.name = '".$spname."' ";
    }else if($search ==16){
      $wherecon .=" AND z.organisation = '".$spname."' ";
    }else if($search ==13){
      $wherecon .=" AND aset_category= '".$spname."' ";
    }else if($search ==14){
      $wherecon .=" AND aset_subcatagory= '".$spname."' ";
    }
   
    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="  AND date(created_on) BETWEEN '$date1' AND '$date2' ";
    }
   
   
   if (!empty($search_input_all)) {
    $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
    $is_date = false;
    foreach ($possible_formats as $format) {
        $date = DateTime::createFromFormat($format, $search_input_all);
        if ($date !== false && !array_sum($date->getLastErrors())) {
            $search_input_all1 = $date->format('Y-m-d');
            $query .= " AND DATE(a.created_on) = '" . $search_input_all1 . "'";
            $is_date = true;
            break;
        }
    }
    if (!$is_date) {
        $query .= " AND (x.auto_serial LIKE '%" . $search_input_all . "%'|| x.serial_no LIKE '%" . $search_input_all . "%'|| x.description LIKE '%" . $search_input_all . "%'|| x.supplier LIKE '%" . $search_input_all . "%'||  x.inv_no LIKE '%" . $search_input_all . "%'|| x.qty LIKE '%" . $search_input_all . "%' || x.aset_category LIKE '%" . $search_input_all . "%'|| x.aset_subcatagory LIKE '%" . $search_input_all . "%'|| w.subtypenm LIKE '%" . $search_input_all . "%'|| y.name LIKE '%" . $search_input_all . "%' || z.organisation LIKE '%" . $search_input_all . "%')";
    }
   }
   
    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);
        
   $i=1; 
   while($fetch=mysqli_fetch_object($result))
   {
     $slno =  $i;
     $asset_no = $fetch->auto_serial;
     $serial_no = $fetch->serial_no;
     $asset_name = $fetch->xdescription;
     $subtype = $fetch->sub_type;
     $ass_subtype = mysqli_query($con, "SELECT x.*, y.* FROM aset_item_creation  x, fin_grouping_subtype y WHERE x.sub_type = '$subtype' AND x.sub_type = y.id") ;
     $fetch_type = mysqli_fetch_object($ass_subtype);
      $sub_type = $fetch_type->subtypenm;
      if( $fetch->aset_category != '')
       {
          $category = $fetch->aset_category;
       }
       else
       {
          $category = "";
   
       }
        if( $fetch->aset_subcatagory != '')
       {
          $subcategory = $fetch->aset_subcatagory;
       }
       else
       {
          $subcategory = "";
       }
     $date_purchase = $fetch->date_purchase;
     $supplier = $fetch->supplier;
     $invoice = $fetch->inv_no;
     $qty = $fetch->qty;
     $godown = $fetch->godowo;
     $serial = $fetch->auto_serial;
     $name = $fetch->item_name;
      $amount = $fetch->amount;
      $warrenty = $fetch->warrenty;
     $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$name' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
                          
       while($fetch_ass_data = mysqli_fetch_object($ass_data))
         {
         $item_type = $fetch_ass_data->name;
   
   
         }
         $serial = $fetch->auto_serial;
         $org = mysqli_query($con,"SELECT x.*,y.* FROM  aset_stock_entry x ,prj_organisation  y WHERE x.organisation = y.id AND x.auto_serial = '$serial'  GROUP BY x.auto_serial");
      while ($fetch_org = mysqli_fetch_object($org))
         {
         $organisation = $fetch_org->organisation;
         }
   
         $qry = mysqli_query($con,"SELECT x.*, y.sub_type,z.* FROM  aset_stock_entry  x, aset_item_creation  y, vw_aset_stock_assaignment z WHERE  z.asset_no = '$asset' AND x.item_name = y.id AND x.auto_serial = z.asset_no");
         $qry1=mysqli_fetch_object($qry);
         $assinto = $qry1->fullname;
         $project_site = $qry1->project_site;
         $assgndate = $qry1->assaign_dt;
         $recovery_date = $qry1->assaign_dt;
   
   
         $dueryer = mysqli_query($con,"SELECT x.*,x.status as xstatus ,y.* FROM aset_req_details x,aset_feild_entry_maintain y  WHERE y.aset_id  = x.id ORDER BY x.id DESC ");
              $ftch_aset_no = mysqli_fetch_object($dueryer);
              $reqn = $ftch_aset_no->asset_req_no;
              $date = $ftch_aset_no->date;
              $feild_name =  $ftch_aset_no->feild_name;
              // $amount = $ftch_aset_no->amount;
   
              $abs = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY x.id DESC LIMIT 1"); 
            $ftch_name = mysqli_fetch_object($abs);
            $fullname = $ftch_name->fullname;
   
            $abc = mysqli_query($con,"SELECT y.*,y.id as yid,z.* FROM  aset_stock_entry y,aset_update_ins z WHERE  y.id = z.name_id ");
            $abc1=mysqli_fetch_object($abc);
            $ins_comp = $abc1->ins_comp;
            $ins_comp = $abc1->ins_comp;
            $date = $abc1->date;
            $valid_date = $abc1->valid_date;
            $attach = $abc1->attach;
   
         $serial = $fetch->auto_serial;
          // echo $serial;
         $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
         if(mysqli_num_rows($ass_data) > 0){
           while($fetch_ass_data = mysqli_fetch_object($ass_data))
             {
             $current = $fetch_ass_data->project_site;
             $name = $fetch_ass_data->fullname;
             $date = $fetch_ass_data->assign_dt;
             $lineData = array($slno,$asset_no,$serial_no,$asset_name,$sub_type,$category,$subcategory,$date_purchase,$supplier,$invoice,$qty,$item_type,$organisation,$current,$name,$date,$item_type,$amount,$godown,$warrenty,"assigned");
               } 
             } 
   
         else {
             $lineData = array($slno,$asset_no,$serial_no,$asset_name,$sub_type,$category,$subcategory,$date_purchase,$supplier,$invoice,$qty,$item_type,$organisation,$godown,"","",$item_type,$amount,$godown,$warrenty,"Not assigned");
           }
   fputcsv($file,$lineData);
   $i++;
   
   }
   }
                      
    $total_results = mysqli_num_rows($abs);
     if($x==1) // Set For Record Not Found 
     {
         $Error_message="NO RECORDS FOUND.";
     }
   fclose($file);
   readfile($filename);
   
   // deleting file
   unlink($filename);
   exit();
   ?>