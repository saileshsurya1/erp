<?php 
 //error_reporting(0);
 require_once('../../auth.php');
 require_once('../../config.php');
 require_once("../../tender/mpdf/mpdf.php");
 error_reporting(E_ERROR | E_PARSE);
 ?>
<?php

 $mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 '',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Time Based Pr Report
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();       
?>

<html lang="en">

    <head>

</head>
<!-- <body onload="window.print();"> -->
    <body>
    <div class="panel-body">
                <div class="table-responsive">
                        <?php 
                         $site_id = $_GET['site_id'];
                         $date1 = date("Y-m-d", strtotime($_GET['date1']));
                         $date2 = date("Y-m-d", strtotime($_GET['date2']));
                         $prj = mysqli_query($con,"SELECT x.`site_name` FROM `resco_site` x WHERE x.`site_key` = '$site_id'");
                         $prjname = mysqli_fetch_object($prj);
                         ?>
                         <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                         <?php if(isset($_GET['site_id'])&&$_GET['date1']=="" )
                         {echo "Displaying Data Of : ($prjname->site_name)";} 
                         else if(isset($_GET['date1']) && $_GET['site_id']=="" ) 
                         {
                         echo "Displaying From Date : ($date1) To Date : ($date2) ";
                         }
                         else if(isset($_GET['site_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
                         echo "Displaying Data Of : ($prjname->site_name) From Date :($date1) To :($date2)";
                         }else{
                         echo "No data to show";
                         }
                        ?></h4>
   
   <table class="table table-striped table-bordered" id="bnkaccs">
                                <thead style="background-color:#bec3ac;">
                                    <tr>
                                        <th>PROJECT NAME</th>
                                        <th>OUTAKER NAME(SITES)</th>
                                        <th>SITE KEY</th>
                                        <th>PLANT CAPACITY</th>
                                        <th>Hour Wise</th>
                                    </tr>
                                </thead>
                                <tbody>
                <?php 
                 $site_id = $_GET['site_id'];
                 $date1 = date("Y-m-d", strtotime($_GET['date1']));
                 $date2 = date("Y-m-d", strtotime($_GET['date2']));  
             
                 if(isset($_GET['date1']) && $_GET['date1']!=''){
                     $date1=$_GET['date1'];
                     $date2=$_GET['date2'];
                     $dtstmt="WHERE DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date1' AND '$date2'";
                 }else $dtstmt="WHERE 1=1";
             
                 if(isset($_GET['site_id']) && $_GET['site_id']!=''){
                     $site_id=$_GET['site_id'];
                     $site="AND y.id='$site_id'";
                 }else $site="AND 1=1";
                 
     
                 $sql2="SELECT  site_key,site_name FROM resco_tracso_unit";
                 $sites=mysqli_query($con,$sql2);
                 $sitedetials =mysqli_fetch_object($sites);
             
                 $sql3="SELECT unit_key,unit_nm FROM resco_tracso_unit WHERE site_key= '$sitedetials->site_key' AND unit_category_name='Inverter'";
                 $units=mysqli_query($con,$sql3);
                 $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco'
                  AND x.status = '1' AND y.status = '1' $site";
                 $result=mysqli_query($con,$res);
                $i=$start+1;
                while($sitedetails =mysqli_fetch_object($result))
                {
                $i++;
                ?>
                <tr>  
                  <td><?php echo $sitedetails->pname; ?></td>  
                  <td><?php echo $sitedetails->spname; ?></td> 
                  <?php  
                  $fetchdevicekey= "SELECT resco_device_details.device_key,resco_tracso_unit.site_key FROM `resco_device_details` 
                  LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_device_details.device_key
                  WHERE resco_device_details.project= '$sitedetails->prjid' AND resco_device_details.sub_project = '$sitedetails->yid'
                  AND resco_device_details.status = '1' ORDER BY resco_device_details.id ASC";
                  $fetchdevicekeysql=mysqli_query($con,$fetchdevicekey);
                  $fetchdevicekeyqry=mysqli_fetch_object($fetchdevicekeysql);

                  $inverter_capacity = mysqli_query($con,"SELECT SUM(`ac_capacity`) as `total_capacity` FROM `resco_device_details` 
                  WHERE `project`='$sitedetails->prjid' AND `sub_project` = '$sitedetails->yid'  AND `category` = 'Inverter'");
                  $invertercapacityqry=mysqli_fetch_object($inverter_capacity);

                      
                      ?>
                  <td><span style="color:green;"><b><?php echo $fetchdevicekeyqry->site_key; ?></b></span> </td>  
                  <td>
                    <span style="color:green;"><b><?php 
                                  echo $invertercapacityqry->total_capacity;  
                    ?></b>
                    </span>
                  </td>  


                  <td>
                      <table class="table-bordered">
                          <thead>
                                  <tr>
                                      <th>Unit Name</th>
                                      <th>Unit Key</th>
                                      <th>01-02</th>
                                      <th>02-03</th>
                                      <th>03-04</th>
                                      <th>04-05</th>
                                      <th>05-06</th>
                                      <th>06-07</th>
                                      <th>07-08</th>
                                      <th>08-09</th>
                                      <th>09-10</th>
                                      <th>10-11</th>
                                      <th>11-12</th>
                                      <th>12-13</th>
                                      <th>13-14</th>
                                      <th>14-15</th>
                                      <th>15-16</th>
                                      <th>16-17</th>
                                      <th>17-18</th>
                                      <th>18-19</th>
                                      <th>20-21</th>
                                      <th>21-22</th>
                                      <th>22-23</th>
                                      <th>23-00</th>
                                      <th>00-01</th>
                                  </tr>
                          </thead>
                          <tbody>
                          <?php
                                  $from_date=date_create($date1);
                                  $to_date=date_create($date2);
                                  $diff=date_diff($from_date,$to_date);
                                  $diffcal= $diff->format("%a");
                                  $difference=$diffcal+1;
                                  for($j=0;$j<$difference;$j++)
                                  {
                                    $sumofsumofdaypr=0;
                                    $suminstantpr=0;
                                    $sumofdaypr=0;
                                    if($j == 0){
                                      $date=$date1;
                                    }else{
                                      $date=date('Y-m-d', strtotime($date1 . '+'.$j.' day'));
                                    }

                                      
                                  

                $bmsname = "SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$sitedetails->prjid' AND `subprj_id` = '$sitedetails->yid' 
                AND `status` ='1'  ORDER BY id DESC";
                      $bmsres=mysqli_query($con, $bmsname);
                      while($fthbms=mysqli_fetch_object($bmsres)){

                $fetchunit= 'SELECT *, TRIM(`device_key`) FROM `resco_device_details` WHERE `project`= "'.$sitedetails->prjid.'"
                AND `sub_project` = "'.$sitedetails->yid.'"
                AND `unit` = "'.$fthbms->unit.'" AND `status` = "1" ORDER BY id DESC';


                $query3=mysqli_query($con,$fetchunit);
                $count= mysqli_num_rows($query3);

                  $cnt=1;
                  if($count > 0){
                    
                        while($fetchunit=mysqli_fetch_object($query3)) {
                           $dkey=$fetchunit->device_key;
                          $dvckey = preg_replace('/\s+/', '', $dkey);
                      

                  $fetchsitekeyfromwms="SELECT orgn_site_key from resco_wms_master  WHERE resco_wms_master.orgn_site_key='$fetchdevicekeyqry->site_key' ";
                      
                        $fetchsitekeywmsqry=mysqli_query($con,$fetchsitekeyfromwms);
                        $fetchsitekeywmssql =mysqli_fetch_object($fetchsitekeywmsqry);

                          $plant_capacity = mysqli_query($con,"SELECT `ac_capacity` as `total_capacity` FROM `resco_device_details` 
                            WHERE `project`='$sitedetails->prjid' AND `sub_project` = '$sitedetails->yid'  AND `category` = 'Inverter'");
                          $plantcapacityqry=mysqli_fetch_object($plant_capacity);
                          $instantpr=0;
                          $daypr=0;
                              
                              //0-1
                              ?>
                              <tr>
                              <td><?php echo $fetchunit->device_name; ?></td>
                              <td><?php echo $fetchunit->device_key; ?></td>
                              <?php
                              for($i=1;$i<=24;$i++)
                              {
                                //echo $dvckey;
                                $time1 = date('H:i:s',mktime($i,0,0,1,1,2011));

                                $timestamp = strtotime($time1) + 60*60;
                                $time2 = date('H:i:s', $timestamp);
                                $fetchrecord1="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Output_Active_Power,resco_trackso_untdatadtls.Daily_Energy,
                                resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,resco_trackso_untdatadtls.Trackso_Date,
                                resco_tracso_unit.unit_key  FROM `resco_trackso_untdatadtls`
                                LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                WHERE resco_trackso_untdatadtls.unitkey_id = '$dvckey'
                                AND resco_trackso_untdatadtls.Trackso_Date BETWEEN '$date $time1' AND '$date $time2'
                                ORDER BY resco_trackso_untdatadtls.Trackso_Date DESC LIMIT 1";


                                $fetchrecord1qry=mysqli_query($con,$fetchrecord1);
                                $fetchrecord1sql =mysqli_fetch_object($fetchrecord1qry);
                                if($fetchdevicekeyqry->site_key == $fetchsitekeywmssql->orgn_site_key ){
                                    $solarisolationwmsdata1="SELECT Solar_Irradiation,Module_Temperature,Trackso_Date FROM resco_tracso_wms_master
                                    WHERE resco_tracso_wms_master.orgn_site_key='$fetchsitekeywmssql->orgn_site_key' 
                                    AND resco_tracso_wms_master.Trackso_Date BETWEEN '$date $time1' AND '$date $time2'
                                    ORDER BY Trackso_Date DESC LIMIT 1";
                                    $solarisolationdatawmsqry1=mysqli_query($con,$solarisolationwmsdata1);
                                    $solarisolationdatawmssql1=mysqli_fetch_object($solarisolationdatawmsqry1);
                                    }
                                    else{
                                    $wmsunit="SELECT unit_key FROM `resco_tracso_unit`
                                    WHERE site_key='$fetchdevicekeyqry->site_key'
                                    AND `unit_category_name` ='Weather Monitoring'";
                                    $fetchwmsqry=mysqli_query($con,$wmsunit);
                                    $fetchwmssql =mysqli_fetch_object($fetchwmsqry);
                                    $solarisolationdata1="SELECT resco_trackso_untdatadtls.Solar_Irradiation,resco_trackso_untdatadtls.Module_Temperature,
                                    resco_trackso_untdatadtls.Trackso_Date FROM resco_trackso_untdatadtls
                                    WHERE resco_trackso_untdatadtls.unitkey_id='$fetchwmssql->unit_key' 
                                    AND resco_trackso_untdatadtls.Trackso_Date BETWEEN '$date $time1' AND '$date $time2'
                                    ORDER BY Trackso_Date DESC LIMIT 1";
                                    $solarisolationdatawmsqry1=mysqli_query($con,$solarisolationdata1);
                                    $solarisolationdatawmssql1=mysqli_fetch_object($solarisolationdatawmsqry1);
                                    }
                                  // echo $fetchrecord1sql->Output_Active_Power;
                                  if($time1 == "01:00:00" && $time2 == "02:00:00"){
                                    $pr1=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr1 < 60){
                                          $color="red";
                                      }
                                      if($pr1 > 60 && $pr1 < 75){
                                          $color="orange";
                                      }
                                      if($pr1 > 75){
                                          $color="green";
                                      }
                                    echo '<td style="background-color: '.$color.';color: antiquewhite;">'.number_format($pr1,2).'</td> ';
                                    
                                  }
                                  if($time1 == "02:00:00" && $time2 == "03:00:00"){
                                    $pr2=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr2 < 60){
                                          $color2="red";
                                      }
                                      if($pr2 > 60 && $pr2 < 75){
                                          $color2="orange";
                                      }
                                      if($pr2 > 75){
                                          $color2="green";
                                      }
                                    echo '<td style="background-color: '.$color2.';color: antiquewhite;">'.number_format($pr2,2).'</td> ';
                                  }
                                  if($time1 == "03:00:00" && $time2 == "04:00:00"){
                                    $pr3=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr3 < 60){
                                          $color3="red";
                                      }
                                      if($pr3 > 60 && $pr3 < 75){
                                          $color3="orange";
                                      }
                                      if($pr3 > 75){
                                          $color3="green";
                                      }
                                    echo '<td style="background-color: '.$color3.';color: antiquewhite;">'.number_format($pr3,2).'</td> ';
                                  }
                                  if($time1 == "04:00:00" && $time2 == "05:00:00"){
                                    $pr4=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr4 < 60){
                                          $color4="red";
                                      }
                                      if($pr4 > 60 && $pr4 < 75){
                                          $color4="orange";
                                      }
                                      if($pr4 > 75){
                                          $color4="green";
                                      }
                                    echo '<td style="background-color: '.$color4.';color: antiquewhite;">'.number_format($pr4,2).'</td> ';
                                  }
                                  if($time1 == "05:00:00" && $time2 == "06:00:00"){
                                    $pr5=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr5 < 60){
                                        $color5="red";
                                    }
                                    if($pr5 > 60 && $pr5 < 75){
                                        $color5="orange";
                                    }
                                    if($pr5 > 75){
                                        $color5="green";
                                    }
                                    echo '<td style="background-color: '.$color5.';color: antiquewhite;">'.number_format($pr5,2).'</td> ';
                                  }
                                  if($time1 == "06:00:00" && $time2 == "07:00:00"){
                                    $pr6=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr6 < 60){
                                        $color6="red";
                                    }
                                    if($pr6 > 60 && $pr6 < 75){
                                        $color6="orange";
                                    }
                                    if($pr6 > 75){
                                        $color6="green";
                                    }
                                    echo '<td style="background-color: '.$color6.';color: antiquewhite;">'.number_format($pr6,2).'</td> ';
                                  }
                                  if($time1 == "07:00:00" && $time2 == "08:00:00"){
                                    $pr7=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr7 < 60){
                                        $color7="red";
                                    }
                                    if($pr7 > 60 && $pr7 < 75){
                                        $color7="orange";
                                    }
                                    if($pr7 > 75){
                                        $color7="green";
                                    }
                                    echo '<td style="background-color: '.$color7.';color: antiquewhite;">'.number_format($pr7,2).'</td> ';
                                  }
                                  if($time1 == "08:00:00" && $time2 == "09:00:00"){
                                    $pr8=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr8 < 60){
                                        $color8="red";
                                    }
                                    if($pr8 > 60 && $pr8 < 75){
                                        $color8="orange";
                                    }
                                    if($pr8 > 75){
                                        $color8="green";
                                    }
                                    echo '<td style="background-color: '.$color8.';color: antiquewhite;">'.number_format($pr8,2).'</td> ';
                                  }
                                  if($time1 == "09:00:00" && $time2 == "10:00:00"){
                                    $pr9=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr9 < 60){
                                          $color9="red";
                                      }
                                      if($pr9 > 60 && $pr9 < 75){
                                          $color9="orange";
                                      }
                                      if($pr9 > 75){
                                          $color9="green";
                                      }
                                    echo '<td style="background-color: '.$color9.';color: antiquewhite;">'.number_format($pr9,2).'</td> ';
                                  }
                                  if($time1 == "11:00:00" && $time2 == "12:00:00"){
                                    $pr10=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr10 < 60){
                                          $color10="red";
                                      }
                                      if($pr10 > 60 && $pr10 < 75){
                                          $color10="orange";
                                      }
                                      if($pr10 > 75){
                                          $color10="green";
                                      }
                                    echo '<td style="background-color: '.$color10.';color: antiquewhite;">'.number_format($pr10,2).'</td> ';
                                  }
                                  if($time1 == "12:00:00" && $time2 == "13:00:00"){
                                    $pr11=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr11 < 60){
                                          $color11="red";
                                      }
                                      if($pr11 > 60 && $pr11 < 75){
                                          $color11="orange";
                                      }
                                      if($pr11 > 75){
                                          $color11="green";
                                      }
                                    echo '<td style="background-color: '.$color11.';color: antiquewhite;">'.number_format($pr11,2).'</td> ';
                                  }
                                  if($time1 == "13:00:00" && $time2 == "14:00:00"){
                                    $pr12=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr12 < 60){
                                          $color12="red";
                                      }
                                      if($pr12 > 60 && $pr12 < 75){
                                          $color12="orange";
                                      }
                                      if($pr12 > 75){
                                          $color12="green";
                                      }
                                    echo '<td style="background-color: '.$color12.';color: antiquewhite;">'.number_format($pr12,2).'</td> ';
                                  }
                                  if($time1 == "14:00:00" && $time2 == "15:00:00"){
                                    $pr13=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr13 < 60){
                                          $color13="red";
                                      }
                                      if($pr13 > 60 && $pr13 < 75){
                                          $color13="orange";
                                      }
                                      if($pr13 > 75){
                                          $color13="green";
                                      }
                                    echo '<td style="background-color: '.$color13.';color: antiquewhite;">'.number_format($pr13,2).'</td> ';
                                  }
                                  if($time1 == "15:00:00" && $time2 == "16:00:00"){
                                    $pr14=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr14 < 60){
                                          $color14="red";
                                      }
                                      if($pr14 > 60 && $pr14 < 75){
                                          $color14="orange";
                                      }
                                      if($pr14 > 75){
                                          $color14="green";
                                      }
                                    echo '<td style="background-color: '.$color14.';color: antiquewhite;">'.number_format($pr14,2).'</td> ';
                                  }
                                  if($time1 == "16:00:00" && $time2 == "17:00:00"){
                                    $pr15=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr15 < 60){
                                          $color15="red";
                                      }
                                      if($pr15 > 60 && $pr15 < 75){
                                          $color15="orange";
                                      }
                                      if($pr15 > 75){
                                          $color15="green";
                                      }
                                    echo '<td style="background-color: '.$color15.';color: antiquewhite;">'.number_format($pr15,2).'</td> ';
                                  }
                                  if($time1 == "17:00:00" && $time2 == "18:00:00"){
                                    $pr16=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr16 < 60){
                                          $color16="red";
                                      }
                                      if($pr16 > 60 && $pr16 < 75){
                                          $color16="orange";
                                      }
                                      if($pr16 > 75){
                                          $color16="green";
                                      }
                                    echo '<td style="background-color: '.$color16.';color: antiquewhite;">'.number_format($pr16,2).'</td> ';
                                  }
                                  if($time1 == "18:00:00" && $time2 == "19:00:00"){
                                    $pr17=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr17 < 60){
                                        $color17="red";
                                    }
                                    if($pr17 > 60 && $pr17 < 75){
                                        $color17="orange";
                                    }
                                    if($pr17 > 75){
                                        $color17="green";
                                    }
                                    echo '<td style="background-color: '.$color17.';color: antiquewhite;">'.number_format($pr17,2).'</td> ';
                                  }
                                  if($time1 == "19:00:00" && $time2 == "20:00:00"){
                                    $pr18=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr18 < 60){
                                        $color18="red";
                                    }
                                    if($pr18 > 60 && $pr18 < 75){
                                        $color18="orange";
                                    }
                                    if($pr18 > 75){
                                        $color18="green";
                                    }
                                    echo '<td style="background-color: '.$color18.';color: antiquewhite;">'.number_format($pr18,2).'</td> ';
                                  }
                                  if($time1 == "20:00:00" && $time2 == "21:00:00"){
                                    $pr19=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr19 < 60){
                                        $color19="red";
                                    }
                                    if($pr19 > 60 && $pr19 < 75){
                                        $color19="orange";
                                    }
                                    if($pr19 > 75){
                                        $color19="green";
                                    }
                                    echo '<td style="background-color: '.$color19.';color: antiquewhite;">'.number_format($pr19,2).'</td> ';
                                  }
                                  if($time1 == "21:00:00" && $time2 == "22:00:00"){
                                    $pr20=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr20 < 60){
                                        $color20="red";
                                    }
                                    if($pr20 > 60 && $pr20 < 75){
                                        $color20="orange";
                                    }
                                    if($pr20 > 75){
                                        $color20="green";
                                    }
                                    echo '<td style="background-color: '.$color20.';color: antiquewhite;">'.number_format($pr20,2).'</td> ';
                                  }
                                  if($time1 == "22:00:00" && $time2 == "23:00:00"){
                                    $pr21=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr21 < 60){
                                          $color21="red";
                                      }
                                      if($pr21 > 60 && $pr21 < 75){
                                          $color21="orange";
                                      }
                                      if($pr21 > 75){
                                          $color21="green";
                                      }
                                    echo '<td style="background-color: '.$color21.';color: antiquewhite;">'.number_format($pr21,2).'</td> ';
                                  }
                                  if($time1 == "23:00:00" && $time2 == "00:00:00"){
                                    $pr22=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr22 < 60){
                                          $color22="red";
                                      }
                                      if($pr22 > 60 && $pr22 < 75){
                                          $color22="orange";
                                      }
                                      if($pr22 > 75){
                                          $color22="green";
                                      }
                                    echo '<td style="background-color: '.$color22.';color: antiquewhite;">'.number_format($pr22,2).'</td> ';
                                  }
                                  if($time1 == "00:00:00" && $time2 == "01:00:00"){
                                    $pr23=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr23 < 60){
                                          $color23="red";
                                      }
                                      if($pr23 > 60 && $pr23 < 75){
                                          $color23="orange";
                                      }
                                      if($pr23 > 75){
                                          $color23="green";
                                      }
                                    echo '<td style="background-color: '.$color23.';color: antiquewhite;">'.number_format($pr23,2).'</td> ';
                                  }
                                  

                                  ?>
        
                                      <?php
 
                                          }

                                          
                                  ?>

                            </tr>   
                          <?php

                      }

                  }
                }
                ?>


                <?php
                }  
                                      //Time P.R Calculation                                                      
                          ?> 
                              
                                  
                          </tbody>
                      </table>
                  </td>
                </tr>
                <?php } ?>
                </tbody>
                  </table>
                </div>
              </div>
 </body>

</html>
<?php
$content = ob_get_contents();
ob_end_clean();

//call watermark content aand image
$mpdf->SetWatermarkText('Surya International');
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;
$mpdf->WriteHTML($content);

//save the file put which location you need folder/filname
$mpdf->Output("Time_Based_Pr_report".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>