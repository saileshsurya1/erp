    <?php 
        require_once('../../../config.php');
    ?>
    <?php
    //print_r($_POST['prj_id']); exit();
    if(isset($_POST['con_person_id']))
	{
	    $con_person_id = $_POST['con_person_id'];
	     
		    $getcontct_no = mysqli_query($con,"SELECT x.*, y.mob_no FROM `hr_mobile_assignrecovry` x
		    LEFT JOIN `hr_mobile_entry` y ON x.`mob_id` = y.`id` 
		    LEFT JOIN `mstr_emp` z ON x.`used_by`= z.`id` WHERE x.`used_by`='$con_person_id'");
		    if(mysqli_num_rows($getcontct_no) > 0){
			    $ftchcontct_no = mysqli_fetch_object($getcontct_no);
			    $office_no = $ftchcontct_no->mob_no;
			    if($office_no !='')
			    {
			   	    echo $office_no;
			    }
			}
	}

    ?>