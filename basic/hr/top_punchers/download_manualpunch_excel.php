<?php 
$filename = "top_punchers_excel.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php'); 
include_once('../../approvalmatrixfunction.php'); 
?>
<?php 
  error_reporting(E_ALL);
  $file = fopen($filename,"w");
  $lineData = ["SL.NO", "REQUEST DATE", "APPLIED FOR DATE", "TYPE"];

  fputcsv($file,$lineData);

    if(isset($_GET['query'])) {
      $query =$_GET["query"];
      $short_by = " ORDER BY pdate DESC";
      $result = mysqli_query($con, $query . $short_by);
      $i =1;
      $b ="";
      $a="";
      while ($res = mysqli_fetch_object($result)) {
        if ($res->in_status == '2'){
          $raise_date=date('d-m-Y', strtotime($res->pdate));

          if($res->in_status == '2' && $res->min_entry_time != '0000-00-00 00:00:00'){
            $indttime = $res->min_entry_time;
            $requestdt = date('d-m-Y', strtotime($indttime)); 
          }else{ 
            $requestdt = '0000-00-00 00:00:00'; 
          }

          if($res->in_status == '2'){
             $b="IN"; $typ="in"; 
          }else if($res->out_status == '2'){
            $b="OUT"; $typ="out"; 
          } 
                     
          $lineData = array($i,$raise_date,$requestdt,$b);
          fputcsv($file,$lineData);
          $i++;
        }

        if ($res->out_status == '2'){
          $raise_date=date('d-m-Y', strtotime($res->pdate));

          if($res->out_status == '2' && $res->mout_entry_time != '0000-00-00 00:00:00'){
            $outdttime = $res->mout_entry_time; 
            $requestdt = date('d-m-Y', strtotime($outdttime)); 
          }else{ 
            $requestdt = '0000-00-00 00:00:00'; 
          }
          if($res->out_status == '2'){$b="OUT"; $typ="out"; }  

          $lineData = array($i,$raise_date,$requestdt,$b);
          fputcsv($file,$lineData);
          $i++;
        }      
      }
    }
  fclose($file); 
  readfile($filename);
  // deleting file
  unlink($filename);
  exit();
?>