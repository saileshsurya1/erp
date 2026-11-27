<?php 

   require_once('../../auth.php');

   require_once('../../config.php'); 

   $date=date('Y-m-d');



  $whereCond='1=1';
  
  $frmDt = isset($_GET['from_dt']) ? $_GET['from_dt'] : date('Y-m-d', strtotime('-30 day', strtotime($date)));
  $toDt = isset($_GET['to_dt']) ? $_GET['to_dt'] : $date;

  if(isset($_GET['orgntn']) && $_GET['orgntn'] !=''){
    $whereCond .= " AND transac_organisation='".$_GET['material_id']."'";
  }
  if(isset($_GET['godown_id']) && $_GET['godown_id'] !=''){
    $whereCond .= " AND transac_store='".$_GET['godown_id']."'";
  }
  if(isset($_GET['material_id']) && $_GET['material_id'] !=''){
    $whereCond .= " AND transac_material='".$_GET['material_id']."'";
  }
  if(isset($_GET['transac_cat']) && $_GET['transac_cat'] !=''){
    $whereCond .= " AND transac_category='".$_GET['transac_cat']."'";
  }
  if(isset($_GET['transac_type']) && $_GET['transac_type'] !=''){
    if($_GET['transac_type'] == "Received"){
      $whereCond .= " AND transac_receivedQty != '0'";
    }
    else{
      $whereCond .= " AND transac_issuedQty != '0'";
    }
  }

  $whereCond .= " AND transac_date >= '".$frmDt."'";
  $whereCond .= " AND transac_date <= '".$toDt."'";
  
      
    $filename="Vendor Stock Transaction Report(".$fromDate." - ".$toDate.").csv";
	$file = fopen($filename,"w");
	
	
	if($_GET['org_id'] != ''){
      $fltrqry = mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id = '".$_GET['org_id']."'");
	  $fetchflt1=mysqli_fetch_object($fltrqry);
	  $organisation =  $fetchflt1->organisation;
      }
      else{
          $organisation = 'All';
      }
	  $fiterArray = array("Organisation",$organisation);
	  fputcsv($file,$fiterArray);
	  
	  if($_GET['godown_id'] != ''){
      $fltrqry = mysqli_query($con,"SELECT inventory_name FROM prj_inventory WHERE id = '".$_GET['godown_id']."'");
	  $fetchflt1=mysqli_fetch_object($fltrqry);
	  $inventory_name =  $fetchflt1->inventory_name;
      }
      else{
          $inventory_name = 'All';
      }
	  $fiterArray = array("Godown",$inventory_name);
	  fputcsv($file,$fiterArray);
	  
	  if($_GET['material_id'] != ''){
      $fltrqry = mysqli_query($con,"SELECT material_name FROM prj_material WHERE id = '".$_GET['material_id']."'");
	  $fetchflt1=mysqli_fetch_object($fltrqry);
	  $material_name =  $fetchflt1->material_name;
      }
      else{
          $material_name = 'All';
      }
	  $fiterArray = array("Material",$material_name);
	  fputcsv($file,$fiterArray);
	$column = array("Transaction Category",$_GET['transac_cat']);
	fputcsv($file,$column);
	$column = array("Transaction Type",$_GET['transac_type']);
	fputcsv($file,$column);
	$BlankRow = array('','');   
	 fputcsv($file,$BlankRow);
	  fputcsv($file,$BlankRow);
	  
  
  $column_header = array("Matarial","Main Transaction Project","Main Transaction Sub Project","Main Transaction Organisation","Main Transaction Godown","Transaction With Project","Transaction With Sub Project","Transaction With Organisation","Transaction With","Type","Issued Qty.","Received Qty.","Transaction Date","Transaction Category","Ref No.");
	fputcsv($file,$column_header);

   $sql="SELECT A.*,B.organisation AS withOrg,C.organisation,D.material_name,E.inventory_name,F.pname AS withPrj,G.spname AS withSubPrj,H.pname AS prj,I.spname AS subPrj 
  FROM prj_vendor_material_transaction_svp A
  LEFT JOIN prj_organisation B ON A.transac_withOrganisation = B.id
  LEFT JOIN prj_organisation C ON A.transac_organisation = C.id
  LEFT JOIN prj_material D ON A.transac_material = D.id
  LEFT JOIN prj_inventory E ON A.transac_store = E.id
  LEFT JOIN prj_project F ON A.transac_withProject = F.id
  LEFT JOIN prj_subproject G ON A.transac_withSubProject = G.id
  LEFT JOIN prj_project H ON A.transac_project = H.id
  LEFT JOIN prj_subproject I ON A.transac_subProject = I.id
  WHERE $whereCond AND transac_stat = 1 ORDER BY A.transac_date ASC";

  $ftqry = mysqli_query($con,$sql);
  $i=0;
  while ($fetch = mysqli_fetch_object($ftqry)) { $i++;
    
    if($fetch->transac_withType == "Godown"){  
      $qryorg = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id = '".$fetch->transac_with."' ");
      while ($rorg = mysqli_fetch_object($qryorg)) { $transacWith = $rorg->inventory_name; }
    }else if($fetch->transac_withType == "Vendor"){  
      $qryorg = mysqli_query($con,"SELECT * FROM prj_vendor WHERE id = '".$fetch->transac_with."' ");
      while ($rorg = mysqli_fetch_object($qryorg)) { $transacWith = $rorg->vendor_name; }
    }else if($fetch->transac_withType == "Supplier"){  
      $qryorg = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '".$fetch->transac_with."' ");
      while ($rorg = mysqli_fetch_object($qryorg)) { $transacWith = $rorg->supplier_name; }
    }else{  
      $transacWith = $fetch->transac_with; 
    }

    
    
    
	
	$withPrj = ($fetch->transac_category == 'Material Receivd Through MRN')?$fetch->prj:$fetch->withPrj;
	$withSubPrj = ($fetch->transac_category == 'Material Receivd Through MRN')?$fetch->subPrj:$fetch->withSubPrj;
	$withOrg = ($fetch->transac_category == 'Material Receivd Through MRN')?$fetch->organisation:$fetch->withOrg;
	
	 $column = array($fetch->material_name,$fetch->prj,$fetch->subPrj,$fetch->organisation,$fetch->inventory_name,$withPrj,$withSubPrj,$withOrg,$transacWith,$fetch->transac_withType,$fetch->transac_issuedQty,$fetch->transac_receivedQty,$fetch->transac_date,$fetch->transac_category,$fetch->transac_refNo);
	fputcsv($file,$column);
  }
  
   fclose($file);

   header("Content-Description: File Transfer");
   header("Content-Disposition: attachment; filename=" . $filename);
   header("Content-Type: application/csv");
   header("Content-Type: text/html");

   readfile($filename);
   unlink($filename);
	  
?>

                    
                