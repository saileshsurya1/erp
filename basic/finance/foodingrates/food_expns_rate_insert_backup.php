<?php require_once('../../config.php'); ?>
<?php require_once('../../auth.php'); ?>
<?php include('../../workflownotif.php'); 
$total_record = count($_POST['allchkbtn']);
for($i = 0; $i < $total_record; $i++) {

    $emp_id  = $_POST['emp_id'][$i];
    // echo $add_aset_item. "<br>";
    $location  =  $_POST['location'][$i];
    $organization  =  $_POST['location'][$i];
    $rate =  $_POST['rate'][$i];
    $applicable_date =  $_POST['applicable_date'][$i];
    $created_date =  $_POST['created_date'];
    $created_by =  $_POST['created_by'];
    $status =1;

    
    $search_query = mysqli_query($con,"SELECT * FROM `fin_food_expense_details` WHERE `emp_id`='$emp_id' AND `location`='$location' ");
    $get_id = mysqli_fetch_object($search_query);
    $food_id = $get_id->id;
    if(mysqli_num_rows($search_query) > 0) {
        $expn_sql=  "UPDATE `fin_food_expense_details` SET `rate`='$rate',`applicable_date`='$applicable_date',`created_date`='$created_date' WHERE `emp_id`='$emp_id' AND `location`='$location'"; 
        $sql6 = mysqli_query($con, $expn_sql);
        if ($sql6) {
           
            $search_query_prev1 = mysqli_query($con,"SELECT * FROM `fin_food_expense_details_prev` WHERE `food_rate_id`='$food_id' ORDER BY id DESC limit 1");
            $search_query_prev_data1 = mysqli_fetch_object($search_query_prev1);
            $new_prev_rate = $search_query_prev_data1->current_rate;
           
            $status = 0;
            $expn_sql_prev=  "INSERT INTO `fin_food_expense_details_prev` (`food_rate_id`, `prev_rate`, `current_rate`,`status`) VALUES ('$food_id','$new_prev_rate', '$rate','$status')";
            $sql7 = mysqli_query($con, $expn_sql_prev);
        }
    }else{
        $expn_sql=  "INSERT INTO `fin_food_expense_details` (`emp_id`, `location`, `organization`, `rate`,`applicable_date`,`created_date`,`created_by`,`status`) VALUES ('$emp_id',' $location', '$organization', '$rate','$applicable_date' ,'$created_date','$created_by','$status')"; 
        $sql6 = mysqli_query($con, $expn_sql);
        $last_id = mysqli_insert_id($con);
        if ($sql6) {
            $expn_sql_prev=  "INSERT INTO `fin_food_expense_details_prev` (`food_rate_id`, `prev_rate`, `current_rate`,`status`) VALUES ('$last_id',0, '$rate','$status')";
            $sql7 = mysqli_query($con, $expn_sql_prev);
        }
    }
    
    // $search_query_prev = mysqli_query($con,"SELECT * FROM `fin_food_expense_details_prev` WHERE `food_rate_id`='$last_id' ");
    // $search_query_prev_data = mysqli_fetch_object($search_query_prev);

    // if (mysqli_num_rows($search_query) < 1 ) {
    //     $expn_sql_prev=  "INSERT INTO `fin_food_expense_details_prev` (`food_rate_id`, `prev_rate`, `current_rate`,`status`) VALUES ('$last_id',0, '$rate','$status')";
    //     $sql7 = mysqli_query($con, $expn_sql_prev);
    // }else{
        
    //     $search_query_prev1 = mysqli_query($con,"SELECT * FROM `fin_food_expense_details_prev` WHERE `food_rate_id`='$last_id' ORDER BY id DESC limit 1");
    //     $search_query_prev_data1 = mysqli_fetch_object($search_query_prev1);
    //     $new_prev_rate = $search_query_prev_data1->current_rate;

    //     $status = 0;
    //     $expn_sql_prev=  "INSERT INTO `fin_food_expense_details_prev` (`food_rate_id`, `prev_rate`, `current_rate`,`status`) VALUES ('$last_id','$new_prev_rate', '$rate','$status')";
    //     $sql7 = mysqli_query($con, $expn_sql_prev);
    // }
   

    

       
    
       
}
// if ($sql6) {
    echo 'Success';
// }
?>

         