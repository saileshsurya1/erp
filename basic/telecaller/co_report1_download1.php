<?php require_once('../config.php'); ?>

<?php
$filename = "Assign_Project_wise_Calling_Report_for_Clint.csv";

$file = fopen($filename,"w");
$lineData = array("Sl_no","Name","Project","Sub_Project","lavel","State","Dist","Block","Gp","Village","Habite","Unit","Assign_date","No_of_Flowup");
    fputcsv($file,$lineData);

    $lavel = $_POST['lavel'];
    $state = $_POST['state'];
    $dist = $_POST['dist'];
    $name = $_POST['name_search'];
    $block = $_POST['block'];
    $gp = $_POST['gp'];
    $village = $_POST['village'];
    $habi = $_POST['habi'];
    $name = $_POST['name_search'];
    $project = $_POST['project'];
    $sub_project = $_POST['sub_project'];
    
   
    $query = "SELECT x.* FROM main_ben_project_subject_wish x";
    if($project)
    {
    $query.=" WHERE x.project_id =".$project." AND x.assign_status = 1 GROUP BY x.id";
    $data = mysqli_query($con,$query);
    }
    else if($state){
       $query.=" WHERE x.state_id =".$state." AND x.assign_status = 1 GROUP BY x.id";
       $data = mysqli_query($con,$query);
    }
    else if($lavel)
    {
    $query.=" WHERE x.position =".$lavel." AND x.assign_status = 1 GROUP BY x.id";
     $data = mysqli_query($con,$query);
    }
    else if($dist)
    {
    $query.=" WHERE x.dist_id =".$dist." AND x.assign_status = 1 GROUP BY x.id";
     $data = mysqli_query($con,$query);
    }
    else if($block)
    {
    $query.=" WHERE x.block_id =".$block." AND x.assign_status = 1 GROUP BY x.id";
     $data = mysqli_query($con,$query);
    }
    else if($gp)
    {
    $query.=" WHERE x.gp_id =".$gp." AND x.assign_status = 1 GROUP BY x.id";
     $data = mysqli_query($con,$query);
    }
    else if($village)
    {
    $query.=" WHERE x.vill_id =".$village." AND x.assign_status = 1 GROUP BY x.id";
     $data = mysqli_query($con,$query);
    }
    else if($habi)
    {
    $query.=" WHERE x.habi_id =".$habi." AND x.assign_status = 1 GROUP BY x.id";
     $data = mysqli_query($con,$query);
    }
    else if($name)
    {
    $query.=" WHERE x.name LIKE '%$name%' AND x.assign_status = 1 GROUP BY x.id";
    print_r($query);
     $data = mysqli_query($con,$query);
    }
    else if($sub_project)
    {
      $query.=" WHERE x.sub_project_id =".$sub_project." AND x.assign_status = 1 GROUP BY x.id";
      $data = mysqli_query($con,$query);
    }
    else if($lavel or $state or $dist or $block or $gp or $village or $habi
    or $name or $project or $sub_project)
    {
      $query.="WHERE x.position =".$lavel."or x.state_id =".$state."or x.dist_id =".$dist.
      "or x.block_id =".$block."or x.gp_id =".$gp."or x.vill_id =".$village.
      "or x.habi_id =".$habi."x.name LIKE '%$name%'";
     $data = mysqli_query($con,$query);
    }else{
        $query.=" WHERE x.assign_status = 1 GROUP BY x.id";
        $data = mysqli_query($con,$query); 
    }
    ?>
    <?php
    $i =1;
    while($fetch=mysqli_fetch_object($data))
     
  
  {
                                
  $i;

  $name = $fetch->name;

  $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->project_id."'AND status='1'");
$f_prj_name = mysqli_fetch_object($prj_name);
$pname = $f_prj_name->pname;

$sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->sub_project_id."'AND status='1'");
$f_subprj_name = mysqli_fetch_object($sub_prj_name);
$sub_pname = $f_subprj_name->spname;

$position = $fetch->position;

$result1 = mysqli_query($con,"SELECT * FROM prj_state WHERE id=$fetch->state_id "); 					
$fetch1=mysqli_fetch_object($result1);
$sname = $fetch1->sname ;

$result1 = mysqli_query($con,"SELECT * FROM prj_district WHERE id=$fetch->dist_id"); 					
$fetch1=mysqli_fetch_object($result1);
$dist = $fetch1->distname; 

$result1 = mysqli_query($con,"SELECT * FROM prj_block WHERE id=$fetch->block_id"); 					
$fetch1=mysqli_fetch_object($result1);
$block = $fetch1->blockname;

$result1 = mysqli_query($con,"SELECT * FROM prj_gpanchayat WHERE id=$fetch->gp_id"); 					
$fetch1=mysqli_fetch_object($result1);
$gp = $fetch1->gpname;

$result1 = mysqli_query($con,"SELECT * FROM prj_village WHERE id=$fetch->vill_id"); 					
$fetch1=mysqli_fetch_object($result1);
$village = $fetch1->villagename;

$habi = $fetch->habi_id;

$unit = $fetch->units;

$created = $fetch->created_on;

$prj_bn_sc = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history 
WHERE ben_id = $fetch->id");
$f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
$nof = $f_prj_bn_sc;



                              $lineData = array($i,$name,$pname,$sub_pname,$position,$sname,$dist,$block,$gp,$village,$habi,$unit,$created,$nof);
                              fputcsv($file,$lineData); 

  }
fclose($file); 

	


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
?>
<!-- 
            ::Page Nomenclature::

            # Module Name: Telecaller
            # Page Name: pj_report1_ajax2.php
            # About Page: Project wish Telecaller report download.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-10-08 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: main_project_flow_ben_history,main_project_flow_contact_history
        -->