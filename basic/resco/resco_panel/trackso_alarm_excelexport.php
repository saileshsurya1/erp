<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
error_reporting(E_ERROR | E_PARSE);?>

  
                    <?php
                    $filename="trackso_alarm_report".date("Y-m-d").".csv";
                    $file = fopen($filename,"w");
                    $sqlquery="";

                    $site_id = $_SESSION['site_id'];
                    $date1 = date("Y-m-d", strtotime($_GET['date1']));
                    $date2 = date("Y-m-d", strtotime($_GET['date2']));  

                    if(isset($_GET['date1']) && $_GET['date1']!=''){
                        $date1=$_GET['date1'];
                        $date2=$_GET['date2'];
                        $dtstmt="WHERE DATE(resco_tracso_alaram_data.start_time) BETWEEN '$date1' AND '$date2'";
                    }else $dtstmt="WHERE 1=1";
                    if(!isset($_SESSION['site_id'])){
                    $siteqry="1=1";
                    }else{
                    foreach ($_SESSION['site_id'] as $siteid){
                        $siteqry=$siteqry." OR site_key='".$siteid."'";
                    }
                    $siteqry=ltrim($siteqry,' OR ');
                    }
                        $alaramdetails="SELECT * FROM `resco_tracso_alaram_data` $dtstmt AND ( $siteqry)";
                        $alaramdetailsqry=mysqli_query($con,$alaramdetails);


                $lineData = array("#","START TIME","END TIME","SITE KEY","SITE NAME","UNIT KEY","UNIT NAME","FAULT CODE","DESCRIPTION");
              
              
                fputcsv($file,$lineData);
                
                        $i=1;      
                        while($alaramdetailsql =mysqli_fetch_object($alaramdetailsqry))
                        {
                                    $a = $alaramdetailsql->start_time;
                                    $b = $alaramdetailsql->end_time;
                                    $c = $alaramdetailsql->site_key;
                                    $d = $alaramdetailsql->sitename;
                                    $e = $alaramdetailsql->unit_key;
                                    $f = $alaramdetailsql->unitname;
                                    $g = $alaramdetailsql->Fault_Code;
                                    $h = $alaramdetailsql->description;

                                    $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h);

                                    fputcsv($file,$lineData); 
                                            
                                    $i++; 
                                        
                        }
            
           
    fclose($file);
	header("Content-Description: File Transfer");
	header("Content-Disposition: attachment; filename=".$filename);
        $site_id = $_SESSION['site_id'];
        $date1 = date("Y-m-d", strtotime($_GET['date1']));
        $date2 = date("Y-m-d", strtotime($_GET['date2']));
        ?>
        <?php if(isset($_GET['site_id'])&&$_GET['date1']=="" )
        {$msg= "Displaying Data Of : ";} 
        else if(isset($_GET['date1']) && $_GET['site_id']=="" ) 
        {
        $msg= "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['site_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
        $msg= "Displaying Data Of : From Date :($date1) To :($date2)";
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
?>

