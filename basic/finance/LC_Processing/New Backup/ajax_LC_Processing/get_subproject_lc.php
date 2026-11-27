<?php 
require_once('../../../auth.php'); 
require_once('../../../config.php'); 

$get_project_arr=array();

$org = $_REQUEST['org'];
$purpose = $_REQUEST['purpose'];
$prj_id = $_REQUEST['prj_id'];

//for edit part
if ($_REQUEST['rcrdid'] !='') 
{
	$query = mysqli_query($con,"SELECT pr_id,spr_id FROM `fin_lcr` WHERE status='1' AND id='".$_REQUEST['rcrdid']."' ");
	$fetch_data = mysqli_fetch_object($query);
	$pr_id = $fetch_data->pr_id;
	$spr_id = $fetch_data->spr_id;
}

if($purpose == "Supplier"){
    $sql_fetchs = mysqli_query($con, "SELECT x.`sp_id`, y.`spname`, y.`id` as spid FROM `prj_po_order` x, `prj_subproject` y WHERE x.`sp_id`=y.`id` AND x.`org_id`='$org' AND x.`prj_id`='$prj_id' GROUP BY y.`spname` ");
} else if($purpose == "Vendor"){
    $sql_fetchs = mysqli_query($con, "SELECT x.`sub_proj_id`, y.`spname`, y.`id` as spid FROM `prj_joborder_req_dtls` x INNER JOIN `prj_subproject` y ON x.sub_proj_id = y.id INNER JOIN `prj_joborder_req` z ON z.uniqval = x.uniqcode WHERE z.orgn = '$org' AND z.proj_id = '$prj_id' GROUP BY y.`spname` ");
}    


if ($sql_fetchs->num_rows>0) 
{
	while ($rowm = mysqli_fetch_object($sql_fetchs))
	{
		$spjid = $rowm->spid;
		$spname = $rowm->spname;

		if ($_REQUEST['rcrdid'] !='') 
		{
			$select = ($spjid==$spr_id)? 'selected' : '';
		}
		else
		{
			$select ='';
		}

		$get_project_arr[] = array(
		  "opt_val"=>$spjid,
		  "select_option" => $select,
		  "opt_name"=>$spname,
		);
	}
}
else
{
	$get_project_arr[] = array(
	  "opt_val"=>'',
	  "select_option" => '',
	  "opt_name"=>"NO DATA FOUND",
	);
}
echo json_encode($get_project_arr);
?>		