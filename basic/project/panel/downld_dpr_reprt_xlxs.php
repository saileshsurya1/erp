<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
$filename="prj_dpr_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";

      $dpr_date = $_GET['dpr_date'];
      $emp_name = $_GET['emp_name'];
      $date2 = date("Y-m-d", strtotime($dpr_date));
      $enteredid=$_SESSION['ERP_SESS_ID'];
      if(isset($_GET['emp_name']) && $_GET['emp_name']!=""&&$_GET['dpr_date']!=""){
                $emp_name = $_GET['emp_name'];
                $dpr_date = $_GET['dpr_date'];

                  if($emp_name!= "" && $_GET['dpr_date']!=""){

                  $test = "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' and `id`='$emp_name'";
                  $result = mysqli_query($con,$test);

                  }
    }else{
      $dpr_date = $_GET['dpr_date'];

      if($emp_name=="" && $_GET['dpr_date']!=""){

      $test="SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' and `id` IN ('124','121','99','159','146','182','217','126','181','179','96','131','122','21','95','119','115','130','139','233','234','235','106','145','204','135','103','110','236','205','111','114','156','169','128','144','163','240','161','241','109','242','230','138','136','149','38','94','244','154','116','108','150','98','89','152','118','171','155','105','88','120','64','66','249','212','180','252','170','153','185','253','206','184','186','192','188','224','258','259','260','261','262','209','208','210','211','228','202','265','266','222','221','199','269','134','215')"; 
                }
      $result = mysqli_query($con,$test);

      }
    $lineData = array("Sl. No","Employee Name","DPR Status","Store DPR Status","Site Visit DPR Status");


fputcsv($file,$lineData);
 
  $i=1;      
  while($fetch_name=mysqli_fetch_object($result))
  {    
   
        $empid = $fetch_name->id;
                    //echo $empid;

        $dpr_status="SELECT count(*) as `dpr_total` FROM `prj_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'" ;
        $dpr_status1="SELECT count(*) as `dpr_total` FROM `prj_store_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'" ;
        $dpr_status2="SELECT count(*) as `dpr_total` FROM `prj_site_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'" ;

        //echo "SELECT count(*) as `dpr_total` FROM `prj_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'";

        $dpr_qry = mysqli_query($con,$dpr_status);
        $dpr_qry1 = mysqli_query($con,$dpr_status1);
        $dpr_qry2 = mysqli_query($con,$dpr_status2);
        $fetch_qry = mysqli_fetch_object($dpr_qry);
        $fetch_qry1 = mysqli_fetch_object($dpr_qry1);
        $fetch_qry2 = mysqli_fetch_object($dpr_qry2);
        $stats = $fetch_qry->dpr_total;
        $stats1 = $fetch_qry1->dpr_total;
        $stats2 = $fetch_qry2->dpr_total;

        $a=$fetch_name->fullname;
        if ( $stats > 0) { $b= "Yes" ; }else{$b= "No" ;}

        if ( $stats1 > 0) { $c= "Yes" ; }else{$c= "No" ;}

        if ( $stats2 > 0) { $d= "Yes" ; }else{$d= "No" ;}

        

        

        $lineData = array($i,$a,$b,$c,$d);
              
  fputcsv($file,$lineData); 
  $i++; 
      }
    fclose($file);

  $emp_name = $_GET['emp_name'];
  $date2 = date("Y-m-d", strtotime($_GET['dpr_date']));
  if($emp_name!=""){
  $result9 = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' and `id`='$emp_name'");
  $res9 = mysqli_fetch_object($result9);
  $name=$res9->fullname;
  }
  $date2 = date("Y-m-d", strtotime($_GET['dpr_date']));

  header("Content-Description: File Transfer");
  
  header("Content-Disposition: attachment; filename=".$filename);
  header("Content-Type: application/csv"); 
  header("Content-Type: text/html");
  if(isset($_GET['emp_name'])&&$_GET['dpr_date']==""&&$_GET['emp_name']!="")
        {
          $a="Displaying Data Of Employee Name : $res9->fullname";
        }

        else if(isset($_GET['emp_name'])&&isset($_GET['dpr_date'])&&$_GET['dpr_date']!=""&&$_GET['emp_name']!="")
         {
          $a="Displaying Data Of Employee Name :( $res9->fullname) Of Date: ($date2)" ;
         }
        else if(isset($_GET['dpr_date']) && $_GET['emp_name']=="") 
        {
          $a= "Displaying Data Of Date: ($date2) ";
        }
        else{
          $a= "No data to show";
        }
  $contents = "$a \t \n";
  echo $contents;
  readfile($filename); 
  unlink($filename);
exit();
?>

