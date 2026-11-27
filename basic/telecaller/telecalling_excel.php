<?php 
    $filename = "telecalling-report.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv");
    require_once('../auth.php');
    require_once('../config.php');
?>
 <?php
 if ($_GET['query']){
    $year = $_GET['year'];
    $wherecon = "";
    $wherecon2 = "";
    if ($_GET["project"] == '') {
        $wherecon .="";
        $wherecon2 .="";
    }else{
        $wherecon .=" AND x.project_id = '".$_GET["project"]."' ";
        $wherecon2 .=" AND p.project = '".$_GET["project"]."' ";
    }
    if ($_GET["subproject"] == '') {
        $wherecon .="";
        $wherecon2 .="";
    }else{
        $wherecon .=" AND x.subprj_id = '".$_GET["subproject"]."' ";
        $wherecon2 .=" AND p.sub_project = '".$_GET["subproject"]."' ";
    }
    if ($_GET["state"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.sid = '".$_GET["state"]."' ";
    }
    if ($_GET["dist"] == '') {
        $wherecon .="";
        $wherecon2 .="";
    }else{
        $wherecon .=" AND x.did = '".$_GET["dist"]."' ";
        $wherecon2 .=" AND x.dist = '".$_GET["dist"]."' ";
    }
    if ($_GET["block"] == '') {
        $wherecon .="";
        $wherecon2 .="";
    }else{
        $wherecon .=" AND x.bid = '".$_GET["block"]."' ";
        $wherecon2 .=" AND x.block = '".$_GET["block"]."' ";
    }
    if ($_GET["panchayat"] == '') {
        $wherecon .="";
        $wherecon2 .="";
    }else{
        $wherecon .=" AND x.gid = '".$_GET["panchayat"]."' ";
        $wherecon2 .=" AND x.gp = '".$_GET["panchayat"]."' ";
    }
    if ($_GET["village"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.vid = '".$_GET["village"]."' ";
    }
    
    $filename = "telecalling_report.csv";
    $file = fopen($filename,"w");
    $lineData = array("sl no.","Project","Sub-Project","Dist","Block","Panchayat","Village", "Ward","Total","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
    fputcsv($file,$lineData);
 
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
    $res = mysqli_query($con, "SELECT x.*,p.pname,s.spname,st.sname,d.distname,b.blockname,g.gpname,v.villagename,x.habitatname,x.raise_unit FROM main_prj_add as x LEFT JOIN prj_project as p ON x.project_id = p.id LEFT JOIN prj_subproject as s ON x.subprj_id = s.id LEFT JOIN prj_state as st ON x.sid = st.id LEFT JOIN prj_district as d ON x.did = d.id LEFT JOIN prj_block as b ON x.bid = b.id LEFT JOIN prj_gpanchayat as g ON x.gid = g.id LEFT JOIN prj_village as v ON x.vid = v.id WHERE x.status='1'".$wherecon." ORDER BY `id` DESC");
    $res2 = mysqli_query($con, "SELECT x.*,pp.pname,s.spname,dist.distname,b.blockname,g.gpname,x.habitat,x.unit_no,p.project,p.sub_project FROM main_prj_details as x LEFT JOIN main_prj as p ON p.id=x.p_id LEFT JOIN prj_project as pp ON p.project=pp.id LEFT JOIN prj_subproject as s ON p.sub_project=s.id LEFT JOIN prj_district as dist ON x.dist=dist.id LEFT JOIN prj_block as b ON x.block=b.id LEFT JOIN prj_gpanchayat as g ON x.gp=g.id WHERE x.status='1'".$wherecon2." ORDER BY `id` DESC");
    while ($fetchdetails = mysqli_fetch_object($res)) {
        $get_details = mysqli_query($con, "SELECT * FROM main_ben_project_subject_wish WHERE project_id='$fetchdetails->project_id' AND sub_project_id='$fetchdetails->subprj_id' AND oder_add_u_id='$fetchdetails->raise_unit' AND state_id='$fetchdetails->sid' AND dist_id='$fetchdetails->did' AND block_id='$fetchdetails->bid' AND gp_id='$fetchdetails->gid' AND vill_id='$fetchdetails->vid'");
        while($fetch = mysqli_fetch_object($get_details)) {
           $get_total = mysqli_query($con, "SELECT COUNT(id) as total FROM `main_project_flow_ben_history` WHERE year(follow_up_date)='$current_year' AND ben_id='$fetch->ben_id'");
           $res_total = mysqli_fetch_object($get_total);
           $get_jan = mysqli_query($con, "SELECT COUNT(id) as totaljan FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jan' AND AND ben_id='$fetch->ben_id'");
           $res_jan = mysqli_fetch_object($get_jan);
           $get_feb = mysqli_query($con, "SELECT COUNT(id) as totalfeb FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$feb' AND ben_id='$fetch->ben_id'");
           $res_feb = mysqli_fetch_object($get_feb);
           $get_mar = mysqli_query($con, "SELECT COUNT(id) as totalmar FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$mar' AND ben_id='$fetch->ben_id'");
           $res_mar = mysqli_fetch_object($get_mar);
           $get_apr = mysqli_query($con, "SELECT COUNT(id) as totalapr FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$apr' AND ben_id='$fetch->ben_id'");
           $res_apr = mysqli_fetch_object($get_apr);
           $get_may = mysqli_query($con, "SELECT COUNT(id) as totalmay FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$may' AND ben_id='$fetch->ben_id'");
           $res_may = mysqli_fetch_object($get_may);
           $get_jun = mysqli_query($con, "SELECT COUNT(id) as totaljun FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jun' AND ben_id='$fetch->ben_id'");
           $res_jun = mysqli_fetch_object($get_jun);
           $get_jul = mysqli_query($con, "SELECT COUNT(id) as totaljul FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jul' AND ben_id='$fetch->ben_id'");
           $res_jul = mysqli_fetch_object($get_jul);
           $get_aug = mysqli_query($con, "SELECT COUNT(id) as totalaug FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$aug' AND ben_id='$fetch->ben_id'");
           $res_aug = mysqli_fetch_object($get_aug);
           $get_sep = mysqli_query($con, "SELECT COUNT(id) as totalsep FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$sep' AND ben_id='$fetch->ben_id'");
           $res_sep = mysqli_fetch_object($get_sep);
           $get_oct = mysqli_query($con, "SELECT COUNT(id) as totaloct FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$oct' AND ben_id='$fetch->ben_id'");
           $res_oct = mysqli_fetch_object($get_oct);
           $get_nov = mysqli_query($con, "SELECT COUNT(id) as totalnov FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$nov' AND ben_id='$fetch->ben_id'");
           $res_nov = mysqli_fetch_object($get_nov);
           $get_dec = mysqli_query($con, "SELECT COUNT(id) as totaldec FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$dec' AND ben_id='$fetch->ben_id'");
           $res_dec = mysqli_fetch_object($get_dec);
        }
        $slno = $i;
        $project = $fetchdetails->pname; 
        $subProject = $fetchdetails->spname; 
        $dist = $fetchdetails->distname;
        $blockname = $fetchdetails->blockname;
        $gpname = $fetchdetails->gpname;
        $villagename = $fetchdetails->villagename;
        $habi_id = $fetchdetails->habitatname;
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
    
    
    while ($fetchdetails2 = mysqli_fetch_object($res2)) {
        $get_details = mysqli_query($con, "SELECT * FROM main_ben_project_subject_wish WHERE project_id='$fetchdetails2->project' AND sub_project_id='$fetchdetails2->sub_project' AND oder_add_u_id='$fetchdetails2->unit_no' AND dist_id='$fetchdetails2->dist' AND block_id='$fetchdetails2->block' AND gp_id='$fetchdetails2->gp'");
        while($fetch = mysqli_fetch_object($get_details)) {
           $get_total = mysqli_query($con, "SELECT COUNT(id) as total FROM `main_project_flow_ben_history` WHERE year(follow_up_date)='$current_year' AND ben_id='$fetch->ben_id'");
           $res_total = mysqli_fetch_object($get_total);
           $get_jan = mysqli_query($con, "SELECT COUNT(id) as totaljan FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jan' AND AND ben_id='$fetch->ben_id'");
           $res_jan = mysqli_fetch_object($get_jan);
           $get_feb = mysqli_query($con, "SELECT COUNT(id) as totalfeb FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$feb' AND ben_id='$fetch->ben_id'");
           $res_feb = mysqli_fetch_object($get_feb);
           $get_mar = mysqli_query($con, "SELECT COUNT(id) as totalmar FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$mar' AND ben_id='$fetch->ben_id'");
           $res_mar = mysqli_fetch_object($get_mar);
           $get_apr = mysqli_query($con, "SELECT COUNT(id) as totalapr FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$apr' AND ben_id='$fetch->ben_id'");
           $res_apr = mysqli_fetch_object($get_apr);
           $get_may = mysqli_query($con, "SELECT COUNT(id) as totalmay FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$may' AND ben_id='$fetch->ben_id'");
           $res_may = mysqli_fetch_object($get_may);
           $get_jun = mysqli_query($con, "SELECT COUNT(id) as totaljun FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jun' AND ben_id='$fetch->ben_id'");
           $res_jun = mysqli_fetch_object($get_jun);
           $get_jul = mysqli_query($con, "SELECT COUNT(id) as totaljul FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$jul' AND ben_id='$fetch->ben_id'");
           $res_jul = mysqli_fetch_object($get_jul);
           $get_aug = mysqli_query($con, "SELECT COUNT(id) as totalaug FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$aug' AND ben_id='$fetch->ben_id'");
           $res_aug = mysqli_fetch_object($get_aug);
           $get_sep = mysqli_query($con, "SELECT COUNT(id) as totalsep FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$sep' AND ben_id='$fetch->ben_id'");
           $res_sep = mysqli_fetch_object($get_sep);
           $get_oct = mysqli_query($con, "SELECT COUNT(id) as totaloct FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$oct' AND ben_id='$fetch->ben_id'");
           $res_oct = mysqli_fetch_object($get_oct);
           $get_nov = mysqli_query($con, "SELECT COUNT(id) as totalnov FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$nov' AND ben_id='$fetch->ben_id'");
           $res_nov = mysqli_fetch_object($get_nov);
           $get_dec = mysqli_query($con, "SELECT COUNT(id) as totaldec FROM `main_project_flow_ben_history` WHERE DATE_FORMAT(follow_up_date,'%Y-%m')='$dec' AND ben_id='$fetch->ben_id'");
           $res_dec = mysqli_fetch_object($get_dec);
        }
        $slno = $i;
        $project = $fetchdetails2->pname; 
        $subProject = $fetchdetails2->spname; 
        $dist = $fetchdetails2->distname;
        $blockname = $fetchdetails2->blockname;
        $gpname = $fetchdetails2->gpname;
        $villagename = '';
        $habi_id = $fetchdetails2->habitat;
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
readfile($filename);
unlink($filename);
exit();

?>