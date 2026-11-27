<?php
	require_once('../../auth.php');
	require_once('../../config.php');

	if(isset($_POST['prj_id']) && ($_POST['prj_id']!="")){
    	$p_id = $_POST['prj_id'];
        $getsprj = mysqli_query($con, "SELECT project_id,id,sp_id, spname
									FROM (
									    SELECT y.project_id,y.sp_id, s.id, s.spname AS spname
									    FROM coll_bill_followup x 
									        INNER JOIN `prj_billprint_ei` y ON x.bill_approve_id = y.id
									        LEFT JOIN `prj_project` p ON y.project_id = p.id
									        LEFT JOIN `prj_subproject` s ON y.`sp_id`=s.id
									    WHERE x.bill_type = 'EI' AND y.project_id='$p_id'

									    UNION

									    SELECT y.project_id, y.sp_id, s.id, s.spname AS spname
									    FROM coll_bill_followup x 
									        INNER JOIN prj_billprint y ON x.bill_approve_id = y.id
									        LEFT JOIN `prj_project` p ON y.project_id = p.id
									        LEFT JOIN `prj_subproject` s ON y.`sp_id`=s.id
									    WHERE x.bill_type = 'PI' AND y.project_id='$p_id'
									) AS temp
								GROUP BY sp_id, spname");
        if(mysqli_num_rows($getsprj)>0){
        	echo '<option value="">--Select Sub-Project--</option>';
        	while($fetch_row=$getsprj->fetch_object()){
		        if($fetch_row->id!=0){
		        	echo '<option value="'.$fetch_row->id.'">'.$fetch_row->spname.'</option>';

		        }
            }

        }
    }else{
    	$getsprj = mysqli_query($con, "SELECT project_id,id,sp_id, spname
										FROM (
										    SELECT y.project_id,y.sp_id, s.id, s.spname AS spname
										    FROM coll_bill_followup x 
										        INNER JOIN `prj_billprint_ei` y ON x.bill_approve_id = y.id
										        LEFT JOIN `prj_project` p ON y.project_id = p.id
										        LEFT JOIN `prj_subproject` s ON y.`sp_id`=s.id
										    WHERE x.bill_type = 'EI'

										    UNION

										    SELECT y.project_id, y.sp_id, s.id, s.spname AS spname
										    FROM coll_bill_followup x 
										        INNER JOIN prj_billprint y ON x.bill_approve_id = y.id
										        LEFT JOIN `prj_project` p ON y.project_id = p.id
										        LEFT JOIN `prj_subproject` s ON y.`sp_id`=s.id
										    WHERE x.bill_type = 'PI'
										) AS temp
									GROUP BY sp_id, spname");
        if(mysqli_num_rows($getsprj)>0){
        	echo '<option value="">--Select Sub-Project--</option>';
        	while($fetch_row=$getsprj->fetch_object()){
		        if($fetch_row->id!=0){
		        	echo '<option value="'.$fetch_row->id.'">'.$fetch_row->spname.'</option>';

		        }
            }

        }
    }

?>