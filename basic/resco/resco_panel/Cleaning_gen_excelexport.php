<?php 
  require_once('../../auth.php');
  require_once('../../config.php'); 
?>
<?php
// if(isset($_GET['search_sbmt']))
// {
  $filename = "checkup_operator_report.csv";

  $file = fopen($filename,"w");
  $lineData = array("#","OUTAKER NAME","CATEGORY","CLEAN DT","UNIT KEY","Zone","Output Active Power [ kWp ]","KWH","CUF","PR","CUF GROWTH","GENERATION GROWTH","REMARKS");
  fputcsv($file,$lineData);
  $site_id = $_GET['site_id'];
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date1']));  

    if(isset($_GET['date1']) && $_GET['date1']!=''){
        $date1=$_GET['date1'];
        $date2=$_GET['date1'];
        $dtstmt="WHERE DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date1' AND '$date2'";
    }else $dtstmt="WHERE 1=1";

    if(isset($_GET['site_id']) && $_GET['site_id']!=''){
        $site_id=$_GET['site_id'];
        $site="WHERE site_key='$site_id'";
    }else $site="WHERE 1=1";


    $sql2="SELECT DISTINCT site_key,site_name FROM resco_tracso_unit $site";
    $sites=mysqli_query($con,$sql2);
    $sitedetials =mysqli_fetch_object($sites);

    $sql3="SELECT unit_key,unit_nm FROM resco_tracso_unit WHERE site_key= '$sitedetials->site_key' AND unit_category_name='Inverter'";
    $units=mysqli_query($con,$sql3);
     
    $a = $sitedetials->site_name;
    $g="INVERTER";
    $i=1; 
    while($unitdetail =mysqli_fetch_object($units))
    {
    $slno =  $i;
    $sql = "SELECT resco_trackso_untdatadtls.Trackso_Date,resco_trackso_untdatadtls.Output_Active_Power,resco_trackso_untdatadtls.Daily_Energy,resco_site.site_key,resco_trackso_untdatadtls.unitkey_id FROM `resco_trackso_untdatadtls`
                                LEFT JOIN resco_tracso_unit ON resco_trackso_untdatadtls.unitkey_id = resco_tracso_unit.unit_key
                                LEFT JOIN resco_site  ON resco_tracso_unit.site_key = resco_site.site_key
                                $dtstmt AND resco_trackso_untdatadtls.unitkey_id='$unitdetail->unit_key' ORDER BY Trackso_Date DESC LIMIT 1";
                                $result=mysqli_query($con,$sql);
                                $unitdatadetails=mysqli_fetch_object($result);

                              $b = $unitdatadetails->Trackso_Date;
                              $c = $unitdatadetails->unitkey_id;
                              $d = $unitdetail->unit_nm;
                              $e = $unitdatadetails->Output_Active_Power;
                              $w=  $unitdatadetails->Daily_Energy;
                              $j="";
                              $k="";
                              $l="";
                              $m="";
                              $n="";
                            $lineData = array($i,$a,$g,$b,$c,$d,$e,$w,$j,$k,$l,$m,$n);
    fputcsv($file,$lineData);
    $i++;

  }
  fclose($file); 
 	header("Content-Description: File Transfer");
	header("Content-Disposition: attachment; filename=".$filename);
    $site_id = $_GET['site_id'];
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date1']));
    $prj = mysqli_query($con,"SELECT x.`site_name` FROM `resco_site` x WHERE x.`site_key` = '$site_id'");
    $prjname = mysqli_fetch_object($prj);

        if(isset($_GET['site_id'])&&$_GET['date1']=="" )
         {$msg= "Displaying Data Of :  ($prjname->site_name)";} 
         else if(isset($_GET['date1']) && $_GET['site_id']=="" ) 
        {
          $msg= "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['site_id'])&&isset($_GET['date1'])){
          $msg= "Displaying Data Of : ($prjname->site_name) From Date :($date1) To :($date2)";
        }else{
          $msg= "No data to show";
        }
	$contents = "$msg \t \n";
	header("Content-Type: application/csv"); 
	header("Content-Type: text/html");
	echo $contents;
	readfile($filename); 
	unlink($filename);
  exit();
//}
?>