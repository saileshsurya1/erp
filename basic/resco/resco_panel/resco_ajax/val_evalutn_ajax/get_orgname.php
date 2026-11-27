    <?php 
        require_once('../../../../config.php');
    ?>
    <?php
    //print_r($_POST['prj_id']); exit();
    $org_details_arr = array();

    if(  isset($_POST['prj_id']) ) 
	{
	    $prj_id = $_POST['prj_id'];

	    $get_dtls = mysqli_query($con , "SELECT * FROM `prj_project` WHERE `status`='1' AND `ptype`='RESCO' AND `id`='".$prj_id."' ");
	    if($get_dtls->num_rows > 0)
	    {
	    	$fetch = mysqli_fetch_object($get_dtls);
    		$ptype_org = $fetch->ptype_org;
            if($ptype_org !=''){
                // organisation name 
        		$get_org = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `id`='".$ptype_org."' ");
        		$ftch_org = mysqli_fetch_object($get_org);

        		$org_id = ( $get_org->num_rows > 0 ) ? $ftch_org->id : '';
        		$org_name = ( $get_org->num_rows > 0 ) ? $ftch_org->organisation : 'NA';
            }else{
                $org_id = '';
                $org_name = '';
            }
             
	    	$org_details_arr[] = array(
	    		"org_id"=>$org_id,
                "org_name"=>$org_name,
                "getdata" => '1',
	    	);
	    }
	    else{
	    	$org_details_arr[] = array(
                "getdata" => '0',
	    	);
	    }
	}
    echo json_encode($org_details_arr);
    ?>