<?php 
    $filename = "installation_register_mis.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv");
    require_once('../auth.php');
    require_once('../config.php');
?>
 <?php
 if ($_GET['query']){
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
    
    $filename = "installation_register_mis.csv";
    $file = fopen($filename,"w");
    $lineData = array("sl no.","Project","Sub-Project","State","Dist","Block","Panchayat","Village", "Ward","Operator Name","Operator Mob","Villager Name","Villager Mob","Sarapancha Name","Sarapancha Mob","Wardmember Name","Wardmember Mob","Sarapancha Name","Sarapancha Mob");
    fputcsv($file,$lineData);
 
    $i = 1;
    $res = mysqli_query($con, "SELECT x.*,p.pname,s.spname,st.sname,d.distname,b.blockname,g.gpname,v.villagename,x.habitatname,x.raise_unit FROM main_prj_add as x LEFT JOIN prj_project as p ON x.project_id = p.id LEFT JOIN prj_subproject as s ON x.subprj_id = s.id LEFT JOIN prj_state as st ON x.sid = st.id LEFT JOIN prj_district as d ON x.did = d.id LEFT JOIN prj_block as b ON x.bid = b.id LEFT JOIN prj_gpanchayat as g ON x.gid = g.id LEFT JOIN prj_village as v ON x.vid = v.id WHERE x.status='1'".$wherecon." ORDER BY `id` DESC");
    $res2 = mysqli_query($con, "SELECT x.*,pp.pname,s.spname,dist.distname,b.blockname,g.gpname,x.habitat,x.unit_no,p.project,p.sub_project FROM main_prj_details as x LEFT JOIN main_prj as p ON p.id=x.p_id LEFT JOIN prj_project as pp ON p.project=pp.id LEFT JOIN prj_subproject as s ON p.sub_project=s.id LEFT JOIN prj_district as dist ON x.dist=dist.id LEFT JOIN prj_block as b ON x.block=b.id LEFT JOIN prj_gpanchayat as g ON x.gp=g.id WHERE x.status='1'".$wherecon2." ORDER BY `id` DESC");
    while ($fetch = mysqli_fetch_object($res)) {
        $get_habitate = mysqli_query($con, "SELECT * FROM prj_habitat WHERE sid='$fetch->sid' AND did='$fetch->did' AND bid='$fetch->bid' AND gid='$fetch->gid' AND vid='$fetch->vid'");
      while($res_habitate = mysqli_fetch_object($get_habitate)) {
      $get_oerator_name = mysqli_query($con, "SELECT pd.prjid,pd.subprjid,pd.stateid,pd.distid,pd.blockid,pd.gpid,pd.villageid,pd.habitatid,m.operatorname,m.operatorcontact FROM prj_optr_prjdetails as pd LEFT JOIN prj_optr_master as m ON pd.optrmstrid = m.operatorid WHERE pd.prjid='$fetch->project_id' AND pd.subprjid='$fetch->subprj_id' AND pd.stateid='$fetch->sid' AND pd.distid='$fetch->did'AND pd.blockid='$fetch->bid' AND pd.gpid='$fetch->gid' AND pd.villageid='$fetch->vid' AND pd.unitid='$fetch->raise_unit' AND pd.habitatid='$res_habitate->id'");
      $fetch_get_oerator_name = mysqli_fetch_object($get_oerator_name);

      $get_villagers_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='1' AND m.state_id='$fetch->sid' AND m.dist_id='$fetch->did' AND m.block_id='$fetch->bid' AND m.gp_id='$fetch->gid' AND m.vill_id='$fetch->vid' AND m.habitat='$res_habitate->id'");
      $fetch_villagers_name = mysqli_fetch_object($get_villagers_name);

      $get_sarapancha_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='2' AND m.state_id='$fetch->sid' AND m.dist_id='$fetch->did' AND m.block_id='$fetch->bid' AND m.gp_id='$fetch->gid' AND m.vill_id='$fetch->vid' AND m.habitat='$res_habitate->id'");
      $fetch_sarapancha_name = mysqli_fetch_object($get_sarapancha_name);

      $get_wardmember_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='4' AND m.state_id='$fetch->sid' AND m.dist_id='$fetch->did' AND m.block_id='$fetch->bid' AND m.gp_id='$fetch->gid' AND m.vill_id='$fetch->vid' AND m.habitat='$res_habitate->id'");
      $fetch_wardmember_name = mysqli_fetch_object($get_wardmember_name);
      }
        $slno           = $i;
        $project        = $fetch->pname; 
        $subProject     = $fetch->spname; 
        $state          = $fetch->sname;
        $dist           = $fetch->distname;
        $blockname      = $fetch->blockname;
        $gpname         = $fetch->gpname;
        $villagename    = $fetch->villagename;
        $habi_id        = $fetch->habitatname;
        $operatorname   = $fetch_get_oerator_name->operatorname;
        $operatormob    = $fetch_get_oerator_name->operatorcontact;
        $vname          = $fetch_villagers_name->name;
        $vmob           = $fetch_villagers_name->contact;
        $sname          = $fetch_sarapancha_name->name;
        $smob           = $fetch_sarapancha_name->contact;
        $wname          = $fetch_wardmember_name->name;
        $wmob           = $fetch_wardmember_name->contact;
        

        $lineData = array($slno,$project,$subProject,$state,$dist,$blockname,$gpname,$villagename,$habi_id,$operatorname,$operatormob,$vname,$vmob,$sname,$smob,$wname,$wmob);
        
        fputcsv($file,$lineData);
            $i++;
    }
    
    
    while ($fetch2 = mysqli_fetch_object($res2)) {
        $get_oerator_name = mysqli_query($con, "SELECT pd.prjid,pd.subprjid,pd.stateid,pd.distid,pd.blockid,pd.gpid,pd.villageid,pd.habitatid,m.operatorname,m.operatorcontact FROM prj_optr_prjdetails as pd LEFT JOIN prj_optr_master as m ON pd.optrid = m.operatorid WHERE pd.prjid='$fetch2->project' AND pd.subprjid='$fetch2->sub_project' AND pd.distid='$fetch2->dist'AND pd.blockid='$fetch2->block' AND pd.gpid='$fetch2->gp' AND pd.unitid='$fetch2->raise_unit'");
        $fetch_get_oerator_name = mysqli_fetch_object($get_oerator_name);

        $get_villagers_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='1' AND m.dist_id='$fetch2->dist' AND m.block_id='$fetch2->block' AND m.gp_id='$fetch2->gp'");
        $fetch_villagers_name = mysqli_fetch_object($get_villagers_name);

        $get_sarapancha_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='2' AND m.dist_id='$fetch2->dist' AND m.block_id='$fetch2->block' AND m.gp_id='$fetch2->gp'");
        $fetch_sarapancha_name = mysqli_fetch_object($get_sarapancha_name);

        $get_wardmember_name = mysqli_query($con, "SELECT h.name,h.contact,m.position_id,p.position_name FROM main_add_official_contacts as m LEFT JOIN main_add_official_contacts_history as h ON h.contact_h_id = m.id LEFT JOIN main_position_master as p on m.position_id = p.id WHERE m.position_id='4' AND AND m.dist_id='$fetch2->dist' AND m.block_id='$fetch2->block' AND m.gp_id='$fetch2->gp'");
        $fetch_wardmember_name = mysqli_fetch_object($get_wardmember_name);
        $slno           = $i;
        $project        = $fetch2->pname; 
        $subProject     = $fetch2->spname; 
        $state          = '';
        $dist           = $fetch2->distname;
        $blockname      = $fetch2->blockname;
        $gpname         = $fetch2->gpname;
        $villagename    = '';
        $habi_id        = $fetch2->habitat;
        $operatorname   = $fetch_get_oerator_name->operatorname;
        $operatormob    = $fetch_get_oerator_name->operatorcontact;
        $vname          = $fetch_villagers_name->name;
        $vmob           = $fetch_villagers_name->contact;
        $sname          = $fetch_sarapancha_name->name;
        $smob           = $fetch_sarapancha_name->contact;
        $wname          = $fetch_wardmember_name->name;
        $wmob           = $fetch_wardmember_name->contact;

        $lineData = array($slno,$project,$subProject,$state,$dist,$blockname,$gpname,$villagename,$habi_id,$operatorname,$operatormob,$vname,$vmob,$sname,$smob,$wname,$wmob);
        
    fputcsv($file,$lineData);
        $i++;
    }
    
}
fclose($file);
readfile($filename);
unlink($filename);
exit();

?>