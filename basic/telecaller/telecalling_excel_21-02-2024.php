<?php 
 $filename = "telecalling-report.csv";
  require_once('../auth.php');
  require_once('../config.php');
 ?>
 <?php
 error_reporting(E_ALL);
 $file = fopen($filename,"w");
 $lineData = array("sl no.","Project","Sub-Project","Dist","Block","Panchayat","Village", "Ward","Total","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
 fputcsv($file,$lineData);
 if ($_GET['query']){
     $year = $_GET['year'];
$i = 1;
if($year == '') {
        $current_year = date("Y");
    } else {
        $current_year = $year;
    }
    $jan = date("$current_year-01");
    $feb = date("$current_year-02");
    $mar = date("$current_year-03");
    $apr = date("$current_year-04");
    $may = date("$current_year-05");
    $jun = date("$current_year-06");
    $jul = date("$current_year-07");
    $aug = date("$current_year-08");
    $sep = date("$current_year-09");
    $oct = date("$current_year-10");
    $nov = date("$current_year-11");
    $dec = date("$current_year-12");
$res =mysqli_query($con, "SELECT p.pname,s.spname,st.sname,d.distname,b.blockname,g.gpname,v.villagename,h.habitatname,z.follow_up_date,z.status_update,z.ben_id,z.project_id as projectId,z.sub_project_id as subprojectId,x.habi_id FROM main_project_flow_ben_history as z  LEFT JOIN main_ben_project_subject_wish as x ON z.ben_id = x.id LEFT JOIN prj_project as p ON x.project_id = p.id LEFT JOIN prj_subproject as s ON x.sub_project_id = s.id LEFT JOIN prj_state as st ON x.state_id = st.id LEFT JOIN prj_district as d ON x.dist_id = d.id LEFT JOIN prj_block as b ON x.block_id = b.id LEFT JOIN prj_gpanchayat as g ON x.gp_id = g.id LEFT JOIN prj_village as v ON x.vill_id = v.id LEFT JOIN prj_habitat as h ON x.habi_id = h.id WHERE z.status_update != '1' GROUP BY z.project_id,z.sub_project_id,z.ben_id");
while($fetch = mysqli_fetch_object($res)){
           $get_total = mysqli_query($con, "SELECT COUNT(id) as total FROM `main_project_flow_ben_history` WHERE year(follow_up_date)='$current_year' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_total = mysqli_fetch_object($get_total);
           $get_jan = mysqli_query($con, "SELECT COUNT(id) as totaljan FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jan' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_jan = mysqli_fetch_object($get_jan);
           $get_feb = mysqli_query($con, "SELECT COUNT(id) as totalfeb FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$feb' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_feb = mysqli_fetch_object($get_feb);
           $get_mar = mysqli_query($con, "SELECT COUNT(id) as totalmar FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$mar' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_mar = mysqli_fetch_object($get_mar);
           $get_apr = mysqli_query($con, "SELECT COUNT(id) as totalapr FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$apr' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_apr = mysqli_fetch_object($get_apr);
           $get_may = mysqli_query($con, "SELECT COUNT(id) as totalmay FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$may' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_may = mysqli_fetch_object($get_may);
           $get_jun = mysqli_query($con, "SELECT COUNT(id) as totaljun FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jun' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_jun = mysqli_fetch_object($get_jun);
           $get_jul = mysqli_query($con, "SELECT COUNT(id) as totaljul FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jul' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_jul = mysqli_fetch_object($get_jul);
           $get_aug = mysqli_query($con, "SELECT COUNT(id) as totalaug FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$aug' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_aug = mysqli_fetch_object($get_aug);
           $get_sep = mysqli_query($con, "SELECT COUNT(id) as totalsep FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$sep' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_sep = mysqli_fetch_object($get_sep);
           $get_oct = mysqli_query($con, "SELECT COUNT(id) as totaloct FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$oct' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_oct = mysqli_fetch_object($get_oct);
           $get_nov = mysqli_query($con, "SELECT COUNT(id) as totalnov FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$nov' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_nov = mysqli_fetch_object($get_nov);
           $get_dec = mysqli_query($con, "SELECT COUNT(id) as totaldec FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$dec' AND project_id='$fetch->projectId' AND sub_project_id='$fetch->subprojectId' AND ben_id='$fetch->ben_id'");
           $res_dec = mysqli_fetch_object($get_dec);
$slno = $i;
$project = $fetch->pname; 
$subProject = $fetch->spname; 
$dist = $fetch->distname;
$blockname = $fetch->blockname;
$gpname = $fetch->gpname;
$villagename = $fetch->villagename;
$habi_id = $fetch->habi_id;
$total = $res_total->total;
$totaljan = $res_jan->totaljan;
$totalfeb = $res_feb->totalfeb;
$totalmar = $res_mar->totalmar;
$totalapr = $res_apr->totalapr;
$totalmay = $res_may->totalmay;
$totaljun = $res_jun->totaljun;
$totaljul = $res_jul->totaljul;
$totalaug = $res_aug->totalaug;
$totalsep = $res_sep->totalsep;
$totaloct = $res_oct->totaloct;
$totalnov = $res_nov->totalnov;
$totaldec = $res_dec->totaldec;

$lineData = array($slno,$project,$subProject,$dist,$blockname,$gpname,$villagename,$habi_id,$total,$totaljan,$totalfeb,$totalmar,$totalapr,$totalmay,$totaljun,$totaljul,$totalaug,$totalsep,$totaloct,$totalnov,$totaldec);
fputcsv($file,$lineData);
    $i++;
}
}
fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header('Content-Type: application/csv; charset=utf-8');
readfile($filename);
// deleting file
unlink($filename);
exit();

?>