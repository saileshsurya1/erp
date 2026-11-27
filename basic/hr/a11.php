
<?php require_once('../config.php'); 
      require_once('attendance_function.php');

$ftch = mysqli_query($con,"SELECT `pdate`, `loc_id`, `loc_type` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='110' AND `pdate` BETWEEN '2023-02-01' AND '2023-02-21'");
       //$ftchrs = mysqli_fetch_object($ftch);
       $num=mysqli_num_rows($ftch);
       $i=1;
       $ttlpresentdy=0;
       $ttlabsentdy=0;
       $offdays=0;
       $ods=0;
       $absents =0;
       while($ftchrs = mysqli_fetch_object($ftch))
       {
           echo $ftchrs->pdate;
        if($i == 1)
        {  
           $loc_id=$ftchrs->loc_id;
           $startdt = $ftchrs->pdate;
           $loc_typ = $ftchrs->loc_type;
         }
       if($i!=1 && $loc_id!=$ftchrs->loc_id)
         {
           echo $loc_id;
           echo $xyz='hi';
           echo $ftchrs->loc_id;
           $loc2=$ftchrs->loc_id;
           $startdt2 = $ftchrs->pdate;
           $loc_typ2 = $ftchrs->loc_type;
           $enddt = date('Y-m-d', strtotime('-1 day', strtotime($ftchrs->pdate)));
           //Calling function
            $attcom = attendanceCalculation($con,$msdt,$mldt,$mstr_id,$year,$loc_id,$loc_typ);
            $startdt=$startdt2;
            $loc_id=$loc2;
            $loc_typ=$loc_typ2;
            $ttlpresentdy = $ttlpresentdy+$attcom[1];
            $ttlabsentdy = $ttlabsentdy+$attcom[2];
            $offdays = $offdays+$attcom[3];
            $ods = $ods+$attcom[4];
            $absents = $absents+$attcom[5];
    }
    
    if($i == $num)
    {  
        $enddt = date('Y-m-d',  strtotime($ftchrs->pdate));
        $attcom = attendanceCalculation($con,$msdt,$mldt,$mstr_id,$year,$loc_id,$loc_typ);
                                             
        $ttlpresentdy = $ttlpresentdy+$attcom[1];
        $ttlabsentdy = $ttlabsentdy+$attcom[2];
        $offdays = $offdays+$attcom[3];
        $ods = $ods+$attcom[4];
        $absents = $absents+$attcom[5];
    }
           
           echo $ttlpresentdy;
           echo '<br>';
           echo $enddt;
      $i++; 
}
?> 
