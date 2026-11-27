<?php
require_once('../config.php');

$sql_dtls2 = "SELECT * FROM coll_cmc_billprint";
$res2=mysqli_query($con,$sql_dtls2);
$num2=mysqli_num_rows($res2);
if($num2>0){
while($row2=mysqli_fetch_object($res2)){
    $unique_id=$row2->unique_id;
	$sub_prj_id=$row2->sp_id;
	$prj_id=$row2->project_id;

	
	$amt_details_sql = mysqli_query($con,"SELECT * FROM coll_cmc_amt_details WHERE unique_id='$unique_id' GROUP BY habitate");
	$amnt_count=mysqli_num_rows($amt_details_sql);

	if($amnt_count>0){

		while($amt_details_fetch=mysqli_fetch_object($amt_details_sql)){
		    
			$habitat=$amt_details_fetch->habitate;
			$cde = mysqli_query($con,"SELECT x.*,y.*,z.* FROM main_prj_details x,main_prj y,main_valuation_add z WHERE y.project='$prj_id' AND y.sub_project = '$sub_prj_id' AND y.project=z.project_id AND y.sub_project= z.subproject_id AND x.habitat='$habitat' AND x.unique_id = y.unique_id ");
			$last = mysqli_query($con,"SELECT x.*,y.*,z.* FROM main_prj x,main_prj_details y,main_valuation_add z WHERE x.id = y.p_id AND x.project = '$prj_id' AND x.sub_project = '$sub_prj_id' AND x.project=z.project_id AND x.sub_project= z.subproject_id AND  y.habitat = '$habitat'ORDER BY y.id DESC LIMIT 1");
			if(mysqli_num_rows($last) > 0)
			{                           
			$fetch_last = mysqli_fetch_object($last);
			$last_date = $fetch_last->completion_date ;
			}
			if(mysqli_num_rows($cde)>0){
			$result = mysqli_query($con,"SELECT x.*,y.* FROM main_valuation_add x,main_prj_details y,main_prj z WHERE z.project='$prj_id' AND z.sub_project = '$sub_prj_id' AND z.unique_id = y.unique_id AND y.habitat ='$habitat' AND x.project_id = z.project and x.subproject_id = z.sub_project order by y.id DESC LIMIT 1");
			}
			else{
			$result = mysqli_query($con,"SELECT x.*,y.* FROM main_valuation_add x,main_prj_add y WHERE x.project_id='$prj_id' AND x.subproject_id = '$sub_prj_id'AND y.habitatname='$habitat' AND x.project_id = y.project_id and x.subproject_id = y.subprj_id");
			}
			while($fetch1=mysqli_fetch_object($result))
			{

			$mode_alt = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$prj_id' AND `subproject_id` = '$sub_prj_id' AND status = '1'");
			if(mysqli_num_rows($cde)>0)
			{
			$last_date=$fetch1->completion_date;
			}
			else{
			$last_date=$fetch1->completion_date;
			}
			if(mysqli_num_rows($mode_alt)>0)
			{
			$fetch_mode = mysqli_fetch_object($mode_alt);
			// echo $fetch_mode->mode;

			if( $fetch_mode->mode == 'Monthly')
			{
			$time_period = 1;
			}
			else if( $fetch_mode->mode == 'Quarterly')
			{
			$time_period = 3;
			}
			else if( $fetch_mode->mode == 'Half Yearly')
			{
			$time_period = 6;
			}
			else if( $fetch_mode->mode == 'Yearly')
			{
			$time_period = 12;
			}
			$duration = $fetch_mode->cmc_per;
			$date = new DateTime($last_date);
			$date->modify('+'.$duration.'Year');
			$last_dur = $date->format('Y-m-d');
			$today_date = date('Y-m-d');
			if($today_date < $date)
			{
			if($fetch_mode->mode == 'Monthly')
			{
			$count = ($duration*12)/1;
			}
			else if($fetch_mode->mode == 'Quarterly')
			{
			$count = ($duration*12)/3;
			}
			else if($fetch_mode->mode == 'Half Yearly')
			{
			$count = ($duration*12)/6;
			}
			else if($fetch_mode->mode == 'Yearly')
			{
			$count = ($duration*12)/12;
			}

			for($c = 0;$c < $count;$c++)
			{
			$date = new DateTime($last_date);

			$date->modify('+'.$time_period.'month');
			$last_date = $date->format('Y-m-d');
			// $last_date = new DateTime($date);

			// $today_date = date('Y-m-d');

			$arr[] = $last_date;
			}
			$count_all= count($arr);
			$today_date = date('Y-m-d');
			// $today_date = new DateTime("2021-05-24");

			}
			}
			else{
			$last_dur = '0000-00-00';
			$arr[]=0;
			$count_all= 0;
			$arr_normal[] = 0;
			$today_date = date('Y-m-d');
			}


			// $max = 1200;
			$newNumbers = array_filter(
			$arr,
			function ($value) use($today_date) {
			return ($value <= $today_date );
			}
			);

			if(!empty($newNumbers))
			{
			$count = count($newNumbers);
			}
			else{
			$count = 0;
			//$newNumbers[]=0;
			}
			//print_r($newNumbers);


			}

			if(empty($newNumbers))
			{
			$count = 0;
			$qty = 0;
			$convert = 0;
			$pending = 0;
			}
			else{
			$k = 1;
			
			
			//$value = implode(",",$newNumbers);

				$amt_dtl_sql = mysqli_query($con,"SELECT * FROM coll_cmc_amt_details WHERE unique_id='$unique_id' AND habitate='$amt_details_fetch->habitate' ORDER BY uniq_no ASC");

				$a  = 1;
				if(mysqli_num_rows($amt_dtl_sql)>0){
					while($amt_fetch=mysqli_fetch_object($amt_dtl_sql)){

						foreach ($newNumbers as $value) {
    						$list_sql=mysqli_query($con,"SELECT * FROM coll_cmc_list_details WHERE unique_id='$unique_id' AND habitate = '$amt_fetch->habitate$k' AND period ='$value' AND unique_no='$a'");
    						
    						if(mysqli_num_rows($list_sql)>0){
    							
    							$list_fetch=mysqli_fetch_object($list_sql);
    							echo "UPDATE coll_cmc_list_details SET unique_no='$amt_fetch->uniq_no' WHERE id='$list_fetch->id'";echo "<br>";
    							//mysqli_query($con,"UPDATE coll_cmc_list_details SET unique_no='$amt_fetch->uniq_no' WHERE id='$list_fetch->id'");
    
    						}
    						
            				$k++;
            			}
					$a++;
					}
				}
		}
		
	}
}
}
echo "Success";exit;	

}
?>