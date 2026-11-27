<?php

require_once('../../auth.php');

require_once('../../config.php');



$sub_proj_array=array();



$project_id = $_REQUEST['pro_id'];

$selected_opt = '';



$res_sub_proj = mysqli_query($con,"SELECT * FROM prj_subproject WHERE pid='$project_id' AND pid!='' AND status='1'");

if( $res_sub_proj->num_rows > 0 )

{ 

	while( $fetch = mysqli_fetch_object($res_sub_proj) )

	{ 



		if ( $_REQUEST['edit_id']!='' ) 

		{
			if(isset($_REQUEST['bill_type']) && $_REQUEST['bill_type']=='EI'){
			$sql_udpt = mysqli_query($con,"SELECT x.*,y.spname FROM prj_billprint_ei x,prj_subproject y WHERE x.id='".$_REQUEST['edit_id']."' AND x.sp_id=y.id ORDER BY spname");
			}else{
				$sql_udpt = mysqli_query($con,"SELECT x.*,y.spname FROM prj_billprint x,prj_subproject y WHERE x.id='".$_REQUEST['edit_id']."' AND x.sp_id=y.id ORDER BY spname");	
			}

			$fetch_updt = mysqli_fetch_object($sql_udpt);



			$selected_opt= ( $fetch->id == $fetch_updt->sp_id ) ? 'selected' : '';

		}



 		$sub_proj_array[]=array(

 			"sub_proj_id"	=> $fetch->id,

 			"sub_proj_name"	=> $fetch->spname,

 			"selected_opt"	=> $selected_opt,

 		);

	}

}

else

{ 

	$sub_proj_array[]=array(

		"sub_proj_id"	=> '',

		"sub_proj_name"	=> 'NO DATA FOUND',

		"selected_opt"	=> '',

 	);

}

echo json_encode($sub_proj_array);

?>





