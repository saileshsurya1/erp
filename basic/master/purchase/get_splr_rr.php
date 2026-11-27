<?php include("../../config.php"); ?>

<?php

if(isset($_POST['mtrlId'])){
	$mid = $_POST['mtrlId'];
	
		$m_qry = mysqli_query($con, "SELECT `subcategory_id`,`category_id`, `group_id`, `subgroup_id` FROM `prj_material` WHERE `id`=" . $mid);
		
	
	$m_ftch = mysqli_fetch_object($m_qry);
	 if($m_ftch->category_id != ''){
	if($m_ftch->category_id == 'Primary'){
                                        $categorynm  = 'Primary';

                                    }else{
                                        $category = mysqli_query($con,"SELECT x.`name`,x.id FROM `prj_category` x, `prj_material` y WHERE y.`id` = $mid AND x.`id` = y.`category_id`");
                                        $category_s = mysqli_fetch_object($category);
                                        $categorynm = $category_s->name; 
                                        $categoryid = $category_s->id; 
                                        
                                    }}else{$categorynm='';}
                                    if($m_ftch->subcategory_id != ''){
                                    if($m_ftch->subcategory_id == 'Primary'){
                                    $subcategorynm =  'Primary';

                                }else{
                                    $category = mysqli_query($con,"SELECT x.`name`,x.id FROM `prj_subcategory` x,`prj_material` y WHERE y.`id` = $mid AND x.`id` = y.`subcategory_id`");
                                    $category_s = mysqli_fetch_object($category);
                                    $subcategorynm = $category_s->name; 
                                     $subcategoryid = $category_s->id;
                                }
                            }else{$subcategorynm='';}
                                if($m_ftch->group_id != ''){
                                    if($m_ftch->group_id == 'Primary'){
                                        $groupnm =  'Primary';
                                    }else{
                                        $category = mysqli_query($con,"SELECT x.`name`,x.id FROM `prj_group` x,`prj_material` y WHERE y.`id` = $mid AND x.`id` = y.`group_id`");
                                        $category_s = mysqli_fetch_object($category);
                                        $groupnm = $category_s->name;  
                                         $groupid = $category_s->id;  
                                    }
                                }else{$groupnm='';}
                                if($m_ftch->subgroup_id != ''){
                                    if($m_ftch->subgroup_id == 'Primary'){
                                         $subgroupnm =  'Primary';
                                    }else{
                                        $subgroup = mysqli_query($con,"SELECT x.`name`,x.id FROM `prj_subgroup` x,`prj_material` y WHERE y.`id` = $mid AND x.`id` = y.`subgroup_id`");
                                        $subgroups = mysqli_fetch_object($subgroup);
                                         $subgroupnm = $subgroups->name; 
                                         $subgroupid = $subgroups->id;
                                    }
                                }else{$subgroupnm='';}

	//echo  json_encode(array('category' => $categorynm, 'sub_category' => $subcategorynm, 'group' => $groupnm, 'sub_group' => $subgroupnm));
	
echo json_encode(array(
  "category" => array("id" => "$categoryid", "name" => "$categorynm"),
  "sub_category" => array("id" => "$subcategoryid", "name" => "$subcategorynm"),
  "group" => array("id" => "$groupid", "name" => "$groupnm"),
  "sub_group" => array("id" => "$subgroupid", "name" => "$subgroupnm")
));

}else{

$sqll = "SELECT  DISTINCT(`material_name`)as `mtrl_nm`,`id`  FROM `prj_material` WHERE `status` = '1'";
	 $ress = mysqli_query($con, $sqll);
	 ?>
	<option value="">Select Material Name</option>
	<?php
	while ($row = mysqli_fetch_object($ress)) {
		echo "<option value='" . $row->id . "'>" . $row->mtrl_nm . "</option>";
	}

}
?>