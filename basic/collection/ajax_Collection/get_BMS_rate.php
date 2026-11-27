<?php 

require_once('../../config.php'); 

require_once('../../auth.php'); 



$subBMS_arr=array();

// echo "<pre>";print_r($_POST); exit;



$bscrase_id = $_POST['bscrase_id'];

$bill_against = $_POST['bill_against'];

$total_unit = $_POST['total_unit'];



$result = mysqli_query($con,"SELECT * FROM prj_bms_billing WHERE id='".$bscrase_id."' AND type='".$bill_against."' ");



if($result->num_rows > 0)

{

    while($fetch= mysqli_fetch_object( $result) )

    {

        $rate = $fetch->rate;

        $sub_bms = $fetch->billing_nam;

        $basc_raise = $fetch->billing_per;

        $taxable_amount = $total_unit * $rate ;



        $subBMS_arr[] = array(

          "rate"=>$rate,

          "billing_nam"=>$sub_bms,

          "taxable_amount"=>$taxable_amount,

          "nod"=>1,

        );



    }

}

else

{

    $subBMS_arr[] = array(

        "nod"=>0,

    );

}



echo json_encode($subBMS_arr);



?>











