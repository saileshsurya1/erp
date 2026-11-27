<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<?php //Department fetch

$id = $_SESSION['ERP_SESS_ID'];

$fetc= mysqli_query($con, "SELECT x.*,y.dept_name FROM `hr_assign_department` x, `hr_department` y Where  empname_id ='$id' AND x.department_id=y.id AND x.status='1'");

$resu = mysqli_fetch_object($fetc);







?>



<?php 





if (isset($_POST['perfrev'])) {

    

    $name_id = $_SESSION['ERP_SESS_ID'];

 $dept_id = $_POST['dept'];

 $cur_mnth = $_POST['cur_mnth'];

    $created_on = date('Y-m-d H:i:s');

    $unique_id = rand(10000,99999);

    $flag = "1";





$ins = "INSERT INTO hr_performance_review (name_id,dept_id,cur_mnth,created_on,unique_id,status,flag) VALUES('$name_id','$dept_id','$cur_mnth','$created_on','$unique_id','1','$flag')";



$sql=mysqli_query($con, $ins);





if($sql){



$mand = count($_POST['mand_traits']);

    for($i=0; $i<$mand ; $i++)

    {

        $mand_traits = $_POST['mand_traits'][$i];

        $appraise_ratings =$_POST['appraise_ratings'][$i];

        $appraise_comments =mysqli_real_escape_string($con, $_POST['appraise_comments'][$i]);

        $appraiser_ratings = $_POST['appraiser_ratings'][$i];

        $appraiser_comments = mysqli_real_escape_string($con , $_POST['appraiser_comments'][$i]);

        $reviewer_ratings = $_POST['reviewer_ratings'][$i];

        $reviewer_comments = mysqli_real_escape_string($con, $_POST['reviewer_comments'][$i]);





        $inss= mysqli_query($con, "INSERT INTO hr_performance_mandatory(mand_traits,appraise_ratings,appraise_comments,appraiser_ratings,appraiser_comments,reviewer_ratings,reviewer_comments,unique_id,status) VALUES ('$mand_traits','$appraise_ratings','$appraise_comments','$appraiser_ratings','$appraiser_comments','$reviewer_ratings','$reviewer_comments','$unique_id','1')" );



    }



    $per = count($_POST['persn_traits']);

    for($i=0; $i<$per ; $i++){



        $persn_traits = $_POST['persn_traits'][$i];

        $appraise_persn_rating = $_POST['appraise_persn_rating'][$i];

        $appraise_persn_comments = mysqli_real_escape_string($con, $_POST['appraise_persn_comments'][$i]);

        $appraiser_ratings_persn = $_POST['appraiser_ratings_persn'][$i];

        $appraiser_comments_persn = mysqli_real_escape_string($con, $_POST['appraiser_comments_persn'][$i]);

        $reviewer_ratings_persn = $_POST['reviewer_ratings_persn'][$i];

        $reviewer_comments_persn = mysqli_real_escape_string($con , $_POST['reviewer_comments_persn'][$i]);





        $ins = mysqli_query($con, "INSERT INTO hr_performance_personality(persn_traits,appraise_persn_rating,appraise_persn_comments,appraiser_ratings_persn,appraiser_comments_persn,reviewer_ratings_persn,reviewer_comments_persn,unique_id,status) VALUES('$persn_traits','$appraise_persn_rating','$appraise_persn_comments','$appraiser_ratings_persn','$appraiser_comments_persn','$reviewer_ratings_persn','$reviewer_comments_persn','$unique_id','1')");



    }

}











if($sql){

    $val=$resu->dept_name ;



    if ($val == 'IT'){ 

        

       $it = count($_POST['it_traits']);

       for($i=0; $i<$it ; $i++){

        $it_traits = $_POST['it_traits'][$i];

        $appraise_it_rating = $_POST['appraise_it_rating'][$i];

        $appraise_it_comments =mysqli_real_escape_string($con, $_POST['appraise_it_comments'][$i]);

        $appraiser_ratings_it = $_POST['appraiser_ratings_it'][$i];

        $appraiser_comments_it = mysqli_real_escape_string($con, $_POST['appraiser_comments_it'][$i]);

        $reviewer_ratings_it =$_POST['reviewer_ratings_it'][$i];

        $reviewer_comments_it = mysqli_real_escape_string($con, $_POST['reviewer_comments_it'][$i]);



        $insss = mysqli_query($con, "INSERT INTO hr_performance_it(it_traits,appraise_it_rating,appraise_it_comments,appraiser_ratings_it,appraiser_comments_it,reviewer_ratings_it,reviewer_comments_it,unique_id,status) VALUES('$it_traits','$appraise_it_rating','$appraise_it_comments','$appraiser_ratings_it','$appraiser_comments_it','$reviewer_ratings_it','$reviewer_comments_it','$unique_id','1')");







    }



    }



     if ($val == 'Tender'){

          

          $tend = count($_POST['Tender_traits']);

            for($i=0; $i<$tend ; $i++){



          $Tender_traits = $_POST['Tender_traits'][$i];

          $appraise_tend_rating = $_POST['appraise_tend_rating'][$i];

          $appraise_tend_comments = mysqli_real_escape_string($con, $_POST['appraise_tend_comments'][$i]);

          $appraiser_ratings_tend = $_POST['appraiser_ratings_tend'][$i];

          $appraiser_comments_tend = mysqli_real_escape_string($con, $_POST['appraiser_comments_tend'][$i]);

          $reviewer_ratings_tend = $_POST['reviewer_ratings_tend'][$i];

          $reviewer_comments_tend = mysqli_real_escape_string($con, $_POST['reviewer_comments_tend'][$i]);





          $tendqry= mysqli_query($con, "INSERT INTO hr_performance_Tender(Tender_traits,appraise_tend_rating,appraise_tend_comments,appraiser_ratings_tend,appraiser_comments_tend,reviewer_ratings_tend,reviewer_comments_tend,unique_id,status) VALUES('$Tender_traits','$appraise_tend_rating','$appraise_tend_comments','$appraiser_ratings_tend','$appraiser_comments_tend','$reviewer_ratings_tend','$reviewer_comments_tend','$unique_id','1')");



         }



     

     }

      if ($val == 'Purchase'){



         $purc = count($_POST['Purchase_traits']);

            for($i=0; $i<$purc ; $i++){



                $Purchase_traits = $_POST['Purchase_traits'][$i];

                $appraise_purc_rating = $_POST['appraise_purc_rating'][$i];

                $appraise_purc_comments = mysqli_real_escape_string($con, $_POST['appraise_purc_comments'][$i]);

                $appraiser_ratings_purc = $_POST['appraiser_ratings_purc'][$i];

                $appraiser_comments_purc = mysqli_real_escape_string($con, $_POST['appraiser_comments_purc'][$i]);

                $reviewer_ratings_purc  = $_POST['reviewer_ratings_purc'][$i];

                $reviewer_comments_purc = mysqli_real_escape_string($con, $_POST['reviewer_comments_purc'][$i]);





                $purqry = mysqli_query($con, "INSERT INTO hr_performance_Purchase(Purchase_traits,appraise_purc_rating,appraise_purc_comments,appraiser_ratings_purc,appraiser_comments_purc,reviewer_ratings_purc,reviewer_comments_purc,unique_id,status) VALUES ('$Purchase_traits','$appraise_purc_rating','$appraise_purc_comments','$appraiser_ratings_purc','$appraiser_comments_purc','$reviewer_ratings_purc','$reviewer_comments_purc','$unique_id','1')");



            }



      }



      if ($val == 'Commercial'){

        $comm = count($_POST['Commercial_traits']);

            for($i=0; $i<$comm ; $i++){

                $Commercial_traits = $_POST['Commercial_traits'][$i];

                $appraise_comm_rating = $_POST['appraise_comm_rating'][$i];

                $appraise_comm_comments = mysqli_real_escape_string($con, $_POST['appraise_comm_comments'][$i]);

                $appraiser_ratings_comm =$_POST['appraiser_ratings_comm'][$i];

                $appraiser_comments_comm = mysqli_real_escape_string($con, $_POST['appraiser_comments_comm'][$i]);

                $reviewer_ratings_comm = $_POST['reviewer_ratings_comm'][$i];

                $reviewer_comments_comm = mysqli_real_escape_string($con, $_POST['reviewer_comments_comm'][$i]);



                $commqry = mysqli_query($con, "INSERT INTO hr_performance_Commercial(Commercial_traits,appraise_comm_rating,appraise_comm_comments,appraiser_ratings_comm,appraiser_comments_comm,reviewer_ratings_comm,reviewer_comments_comm,unique_id,status) VALUES ('$Commercial_traits','$appraise_comm_rating','$appraise_comm_comments','$appraiser_ratings_comm','$appraiser_comments_comm','$reviewer_ratings_comm','$reviewer_comments_comm','$unique_id','1')");

            }



      }

      if ($val == 'Maintenance'){

        $maint = count($_POST['maint_traits']);

            for($i=0; $i<$maint ; $i++){



                $maint_traits = $_POST['maint_traits'][$i];

                $appraise_maint_rating = $_POST['appraise_maint_rating'][$i];

                $appraise_maint_comments = mysqli_real_escape_string($con, $_POST['appraise_maint_comments'][$i]);

                $appraiser_ratings_maint = $_POST['appraiser_ratings_maint'][$i];

                $appraiser_comments_maint = mysqli_real_escape_string($con, $_POST['appraiser_comments_maint'][$i]);

                $reviewer_ratings_maint = $_POST['reviewer_ratings_maint'][$i];

                $reviewer_comments_maint = mysqli_real_escape_string($con, $_POST['reviewer_comments_maint'][$i]);



                $maintqry = mysqli_query($con, "INSERT INTO  hr_performance_Maintenance(maint_traits,appraise_maint_rating,appraise_maint_comments,appraiser_ratings_maint,appraiser_comments_maint,reviewer_ratings_maint,reviewer_comments_maint,unique_id,status) VALUES('$maint_traits','$appraise_maint_rating','$appraise_maint_comments','$appraiser_ratings_maint','$appraiser_comments_maint','$reviewer_ratings_maint','$reviewer_comments_maint','$unique_id','1')");



            }





      }



      if ($val == 'Project'){



        $proj = count($_POST['Project_traits']);

        for($i=0; $i<$proj ; $i++){



            $Project_traits = $_POST['Project_traits'][$i];

            $appraise_proj_rating = $_POST['appraise_proj_rating'][$i];

            $appraise_proj_comments =mysqli_real_escape_string($con, $_POST['appraise_proj_comments'][$i]);

            $appraiser_ratings_proj = $_POST['appraiser_ratings_proj'][$i];

            $appraiser_comments_proj = mysqli_real_escape_string($con, $_POST['appraiser_comments_proj'][$i]);

            $reviewer_ratings_proj = $_POST['reviewer_ratings_proj'][$i];

            $reviewer_comments_proj = mysqli_real_escape_string($con, $_POST['reviewer_comments_proj'][$i]);



            $projqry= mysqli_query($con, "INSERT INTO hr_performance_Project(Project_traits,appraise_proj_rating,appraise_proj_comments,appraiser_ratings_proj,appraiser_comments_proj,reviewer_ratings_proj,reviewer_comments_proj,unique_id,status) VALUES('$Project_traits','$appraise_proj_rating','$appraise_proj_comments','$appraiser_ratings_proj','$appraiser_comments_proj','$reviewer_ratings_proj','$reviewer_comments_proj','$unique_id','1')");

            }



      }







      if ($val == 'R&D'){

        $rese = count($_POST['research_traits']);

        for($i=0; $i<$rese ; $i++){





            $research_traits = $_POST['research_traits'][$i];

            $appraise_reas_rating = $_POST['appraise_reas_rating'][$i];

            $appraise_reas_comments = mysqli_real_escape_string($con, $_POST['appraise_reas_comments'][$i]);

            $appraiser_ratings_reas = $_POST['appraiser_ratings_reas'][$i];

            $appraiser_comments_reas = mysqli_real_escape_string($con, $_POST['appraiser_comments_reas'][$i]);

            $reviewer_ratings_reas = $_POST['reviewer_ratings_reas'][$i];

            $reviewer_comments_reas = mysqli_real_escape_string($con, $_POST['reviewer_comments_reas'][$i]);





             $reasqry = mysqli_query($con , "INSERT INTO hr_performance_research(research_traits,appraise_reas_rating,appraise_reas_comments,appraiser_ratings_reas,appraiser_comments_reas,reviewer_ratings_reas,reviewer_comments_reas,unique_id,status) VALUES('$research_traits','$appraise_reas_rating','$appraise_reas_comments','$appraiser_ratings_reas','$appraiser_comments_reas','$reviewer_ratings_reas','$reviewer_comments_reas','$unique_id','1')");



        }





      }

      if ($val == 'Finance'){



        $Finance = count($_POST['Finance_traits']);

        for($i=0; $i<$Finance ; $i++){



            $Finance_traits = $_POST['Finance_traits'][$i];

            $appraise_finac_rating = $_POST['appraise_finac_rating'][$i];

            $appraise_finac_comments = mysqli_real_escape_string($con, $_POST['appraise_finac_comments'][$i]);

            $appraiser_ratings_finac = $_POST['appraiser_ratings_finac'][$i];

            $appraiser_comments_finac = mysqli_real_escape_string($con , $_POST['appraiser_comments_finac'][$i]);

            $reviewer_ratings_finac = $_POST['reviewer_ratings_finac'][$i];

            $reviewer_comments_finac = mysqli_real_escape_string($con, $_POST['reviewer_comments_finac'][$i]);





            $fincqry = mysqli_query($con, "INSERT INTO hr_performance_Finance (Finance_traits,appraise_finac_rating,appraise_finac_comments,appraiser_ratings_finac,appraiser_comments_finac,reviewer_ratings_finac,reviewer_comments_finac,unique_id,status) VALUES ('$Finance_traits','$appraise_finac_rating','$appraise_finac_comments','$appraiser_ratings_finac','$appraiser_comments_finac','$reviewer_ratings_finac','$reviewer_comments_finac','$unique_id','1')");



        }





      }



       if ($val == 'Management'){



        $mang = count($_POST['mangmnt_traits']);

        for($i=0; $i<$mang ; $i++){



            $mangmnt_traits = $_POST['mangmnt_traits'][$i];

            $appraise_mangmnt_rating = $_POST['appraise_mangmnt_rating'][$i];

            $appraise_mangmnt_comments = mysqli_real_escape_string($con, $_POST['appraise_mangmnt_comments'][$i]);

            $appraiser_ratings_mangmnt = $_POST['appraiser_ratings_mangmnt'][$i];

            $appraiser_comments_mangmnt = mysqli_real_escape_string($con, $_POST['appraiser_comments_mangmnt'][$i]);

            $reviewer_ratings_mangmnt = $_POST['reviewer_ratings_mangmnt'][$i];

            $reviewer_comments_mangmnt = mysqli_real_escape_string($con, $_POST['reviewer_comments_mangmnt'][$i]);





            $mngmntqry = mysqli_query($con, "INSERT INTO hr_performance_Management (mangmnt_traits,appraise_mangmnt_rating,appraise_mangmnt_comments,appraiser_ratings_mangmnt,appraiser_comments_mangmnt,reviewer_ratings_mangmnt,reviewer_comments_mangmnt,unique_id,status) VALUES ('$mangmnt_traits','$appraise_mangmnt_rating','$appraise_mangmnt_comments','$appraiser_ratings_mangmnt','$appraiser_comments_mangmnt','$reviewer_ratings_mangmnt','$reviewer_comments_mangmnt','$unique_id','1')");



        }





       }



}



if($sql){

    $msg = "Performance Review Added Successfully";

}



    

}



?>





<?php 

if(isset($_GET['id'])){ //fetch query

$id=$_GET['id'];

$fetchquery= mysqli_query($con, "SELECT x.*,y.`fullname`,z.`dept_name` FROM `hr_performance_review` x, `mstr_emp` y, `hr_department` z Where x.`name_id`=y.`id` and x.`dept_id`=z.`id` and x.`id`='$id' ");

$result = mysqli_fetch_object($fetchquery);

}

?>





<?php 

if(isset($_POST['upperfrev'])){ //update query



$id = $_GET['id'];

$flag= '0';



$upsql=mysqli_query($con, "UPDATE hr_performance_review SET flag ='$flag' WHERE id=".$id);





if($upsql){

    $delete_qry1 = mysqli_query($con , "DELETE from `hr_performance_mandatory` where `unique_id`='$_POST[unique_id]'");

    $delete_qry2 = mysqli_query($con , "DELETE from `hr_performance_personality` where `unique_id`='$_POST[unique_id]'");





    $mand = count($_POST['mand_traits']);

    for($i=0; $i<$mand ; $i++)

    {

         $unique_id = $_POST['unique_id'];

        $mand_traits = $_POST['mand_traits'][$i];

        $appraise_ratings =$_POST['appraise_ratings'][$i];

        $appraise_comments =mysqli_real_escape_string($con, $_POST['appraise_comments'][$i]);

        $appraiser_ratings = $_POST['appraiser_ratings'][$i];

        $appraiser_comments = mysqli_real_escape_string($con , $_POST['appraiser_comments'][$i]);

        $reviewer_ratings = $_POST['reviewer_ratings'][$i];

        $reviewer_comments = mysqli_real_escape_string($con, $_POST['reviewer_comments'][$i]);





        $inss= mysqli_query($con, "INSERT INTO hr_performance_mandatory(mand_traits,appraise_ratings,appraise_comments,appraiser_ratings,appraiser_comments,reviewer_ratings,reviewer_comments,unique_id,status) VALUES ('$mand_traits','$appraise_ratings','$appraise_comments','$appraiser_ratings','$appraiser_comments','$reviewer_ratings','$reviewer_comments','$unique_id','1')" );



    }



    $per = count($_POST['persn_traits']);

    for($i=0; $i<$per ; $i++){



         $unique_id = $_POST['unique_id'];



        $persn_traits = $_POST['persn_traits'][$i];

        $appraise_persn_rating = $_POST['appraise_persn_rating'][$i];

        $appraise_persn_comments = mysqli_real_escape_string($con, $_POST['appraise_persn_comments'][$i]);

        $appraiser_ratings_persn = $_POST['appraiser_ratings_persn'][$i];

        $appraiser_comments_persn = mysqli_real_escape_string($con, $_POST['appraiser_comments_persn'][$i]);

        $reviewer_ratings_persn = $_POST['reviewer_ratings_persn'][$i];

        $reviewer_comments_persn = mysqli_real_escape_string($con , $_POST['reviewer_comments_persn'][$i]);





        $ins = mysqli_query($con, "INSERT INTO hr_performance_personality(persn_traits,appraise_persn_rating,appraise_persn_comments,appraiser_ratings_persn,appraiser_comments_persn,reviewer_ratings_persn,reviewer_comments_persn,unique_id,status) VALUES('$persn_traits','$appraise_persn_rating','$appraise_persn_comments','$appraiser_ratings_persn','$appraiser_comments_persn','$reviewer_ratings_persn','$reviewer_comments_persn','$unique_id','1')");



    }





}



if($upsql){

    $val=$result->dept_name ;

    



    if ($val == 'IT'){ 



        $delete_qryit = mysqli_query($con , "DELETE from `hr_performance_it` where `unique_id`='$_POST[unique_id]'");





        $it = count($_POST['it_traits']);  

       for($i=0; $i<$it ; $i++){



         $unique_id = $_POST['unique_id'];

        $it_traits = $_POST['it_traits'][$i];

        $appraise_it_rating = $_POST['appraise_it_rating'][$i];

        $appraise_it_comments =mysqli_real_escape_string($con, $_POST['appraise_it_comments'][$i]);

        $appraiser_ratings_it = $_POST['appraiser_ratings_it'][$i];

        $appraiser_comments_it = mysqli_real_escape_string($con, $_POST['appraiser_comments_it'][$i]);

        $reviewer_ratings_it =$_POST['reviewer_ratings_it'][$i];

        $reviewer_comments_it = mysqli_real_escape_string($con, $_POST['reviewer_comments_it'][$i]);



        $insss = mysqli_query($con, "INSERT INTO hr_performance_it(it_traits,appraise_it_rating,appraise_it_comments,appraiser_ratings_it,appraiser_comments_it,reviewer_ratings_it,reviewer_comments_it,unique_id,status) VALUES('$it_traits','$appraise_it_rating','$appraise_it_comments','$appraiser_ratings_it','$appraiser_comments_it','$reviewer_ratings_it','$reviewer_comments_it','$unique_id','1')");



    }

  }

  if ($val == 'Tender'){



  $delete_qrytend = mysqli_query($con , "DELETE from `hr_performance_Tender` where `unique_id`='$_POST[unique_id]'");

          

          $tend = count($_POST['Tender_traits']);

            for($i=0; $i<$tend ; $i++){



              $unique_id = $_POST['unique_id'];



          $Tender_traits = $_POST['Tender_traits'][$i];

          $appraise_tend_rating = $_POST['appraise_tend_rating'][$i];

          $appraise_tend_comments = mysqli_real_escape_string($con, $_POST['appraise_tend_comments'][$i]);

          $appraiser_ratings_tend = $_POST['appraiser_ratings_tend'][$i];

          $appraiser_comments_tend = mysqli_real_escape_string($con, $_POST['appraiser_comments_tend'][$i]);

          $reviewer_ratings_tend = $_POST['reviewer_ratings_tend'][$i];

          $reviewer_comments_tend = mysqli_real_escape_string($con, $_POST['reviewer_comments_tend'][$i]);





          $tendqry= mysqli_query($con, "INSERT INTO hr_performance_Tender(Tender_traits,appraise_tend_rating,appraise_tend_comments,appraiser_ratings_tend,appraiser_comments_tend,reviewer_ratings_tend,reviewer_comments_tend,unique_id,status) VALUES('$Tender_traits','$appraise_tend_rating','$appraise_tend_comments','$appraiser_ratings_tend','$appraiser_comments_tend','$reviewer_ratings_tend','$reviewer_comments_tend','$unique_id','1')");



         }



     

     }



     if ($val == 'Purchase')

{



        $delete_qrypurc = mysqli_query($con , "DELETE from `hr_performance_Purchase` where `unique_id`='$_POST[unique_id]'");



         $purc = count($_POST['Purchase_traits']);

            for($i=0; $i<$purc ; $i++){



                $unique_id = $_POST['unique_id'];

                $Purchase_traits = $_POST['Purchase_traits'][$i];

                $appraise_purc_rating = $_POST['appraise_purc_rating'][$i];

                $appraise_purc_comments = mysqli_real_escape_string($con, $_POST['appraise_purc_comments'][$i]);

                $appraiser_ratings_purc = $_POST['appraiser_ratings_purc'][$i];

                $appraiser_comments_purc = mysqli_real_escape_string($con, $_POST['appraiser_comments_purc'][$i]);

                $reviewer_ratings_purc  = $_POST['reviewer_ratings_purc'][$i];

                $reviewer_comments_purc = mysqli_real_escape_string($con, $_POST['reviewer_comments_purc'][$i]);





                $purqry = mysqli_query($con, "INSERT INTO hr_performance_Purchase(Purchase_traits,appraise_purc_rating,appraise_purc_comments,appraiser_ratings_purc,appraiser_comments_purc,reviewer_ratings_purc,reviewer_comments_purc,unique_id,status) VALUES ('$Purchase_traits','$appraise_purc_rating','$appraise_purc_comments','$appraiser_ratings_purc','$appraiser_comments_purc','$reviewer_ratings_purc','$reviewer_comments_purc','$unique_id','1')");



            }



      }



      if ($val == 'Commercial'){





   $delete_qrycomm = mysqli_query($con , "DELETE from `hr_performance_Commercial` where `unique_id`='$_POST[unique_id]'");



        $comm = count($_POST['Commercial_traits']);

            for($i=0; $i<$comm ; $i++){

              

               $unique_id = $_POST['unique_id'];



                $Commercial_traits = $_POST['Commercial_traits'][$i];

                $appraise_comm_rating = $_POST['appraise_comm_rating'][$i];

                $appraise_comm_comments = mysqli_real_escape_string($con, $_POST['appraise_comm_comments'][$i]);

                $appraiser_ratings_comm =$_POST['appraiser_ratings_comm'][$i];

                $appraiser_comments_comm = mysqli_real_escape_string($con, $_POST['appraiser_comments_comm'][$i]);

                $reviewer_ratings_comm = $_POST['reviewer_ratings_comm'][$i];

                $reviewer_comments_comm = mysqli_real_escape_string($con, $_POST['reviewer_comments_comm'][$i]);



                $commqry = mysqli_query($con, "INSERT INTO hr_performance_Commercial(Commercial_traits,appraise_comm_rating,appraise_comm_comments,appraiser_ratings_comm,appraiser_comments_comm,reviewer_ratings_comm,reviewer_comments_comm,unique_id,status) VALUES ('$Commercial_traits','$appraise_comm_rating','$appraise_comm_comments','$appraiser_ratings_comm','$appraiser_comments_comm','$reviewer_ratings_comm','$reviewer_comments_comm','$unique_id','1')");

            }



      }



      if ($val == 'Maintenance'){



  $delete_qrymaint = mysqli_query($con , "DELETE from `hr_performance_Maintenance` where `unique_id`='$_POST[unique_id]'");



        $maint = count($_POST['maint_traits']);

            for($i=0; $i<$maint ; $i++){





                 $unique_id = $_POST['unique_id'];

                $maint_traits = $_POST['maint_traits'][$i];

                $appraise_maint_rating = $_POST['appraise_maint_rating'][$i];

                $appraise_maint_comments = mysqli_real_escape_string($con, $_POST['appraise_maint_comments'][$i]);

                $appraiser_ratings_maint = $_POST['appraiser_ratings_maint'][$i];

                $appraiser_comments_maint = mysqli_real_escape_string($con, $_POST['appraiser_comments_maint'][$i]);

                $reviewer_ratings_maint = $_POST['reviewer_ratings_maint'][$i];

                $reviewer_comments_maint = mysqli_real_escape_string($con, $_POST['reviewer_comments_maint'][$i]);



                $maintqry = mysqli_query($con, "INSERT INTO  hr_performance_Maintenance(maint_traits,appraise_maint_rating,appraise_maint_comments,appraiser_ratings_maint,appraiser_comments_maint,reviewer_ratings_maint,reviewer_comments_maint,unique_id,status) VALUES('$maint_traits','$appraise_maint_rating','$appraise_maint_comments','$appraiser_ratings_maint','$appraiser_comments_maint','$reviewer_ratings_maint','$reviewer_comments_maint','$unique_id','1')");



            }





      }



      if ($val == 'Project'){



  $delete_qryproj = mysqli_query($con , "DELETE from `hr_performance_Project` where `unique_id`='$_POST[unique_id]'");



        $proj = count($_POST['Project_traits']);

        for($i=0; $i<$proj ; $i++){



            $unique_id = $_POST['unique_id'];

            $Project_traits = $_POST['Project_traits'][$i];

            $appraise_proj_rating = $_POST['appraise_proj_rating'][$i];

            $appraise_proj_comments =mysqli_real_escape_string($con, $_POST['appraise_proj_comments'][$i]);

            $appraiser_ratings_proj = $_POST['appraiser_ratings_proj'][$i];

            $appraiser_comments_proj = mysqli_real_escape_string($con, $_POST['appraiser_comments_proj'][$i]);

            $reviewer_ratings_proj = $_POST['reviewer_ratings_proj'][$i];

            $reviewer_comments_proj = mysqli_real_escape_string($con, $_POST['reviewer_comments_proj'][$i]);



            $projqry= mysqli_query($con, "INSERT INTO hr_performance_Project(Project_traits,appraise_proj_rating,appraise_proj_comments,appraiser_ratings_proj,appraiser_comments_proj,reviewer_ratings_proj,reviewer_comments_proj,unique_id,status) VALUES('$Project_traits','$appraise_proj_rating','$appraise_proj_comments','$appraiser_ratings_proj','$appraiser_comments_proj','$reviewer_ratings_proj','$reviewer_comments_proj','$unique_id','1')");

            }



      }



       if ($val == 'R&D'){



  $delete_qryreas = mysqli_query($con , "DELETE from `hr_performance_research` where `unique_id`='$_POST[unique_id]'");



        $rese = count($_POST['research_traits']);

        for($i=0; $i<$rese ; $i++){



            $unique_id = $_POST['unique_id'];

            $research_traits = $_POST['research_traits'][$i];

            $appraise_reas_rating = $_POST['appraise_reas_rating'][$i];

            $appraise_reas_comments = mysqli_real_escape_string($con, $_POST['appraise_reas_comments'][$i]);

            $appraiser_ratings_reas = $_POST['appraiser_ratings_reas'][$i];

            $appraiser_comments_reas = mysqli_real_escape_string($con, $_POST['appraiser_comments_reas'][$i]);

            $reviewer_ratings_reas = $_POST['reviewer_ratings_reas'][$i];

            $reviewer_comments_reas = mysqli_real_escape_string($con, $_POST['reviewer_comments_reas'][$i]);





             $reasqry = mysqli_query($con , "INSERT INTO hr_performance_research(research_traits,appraise_reas_rating,appraise_reas_comments,appraiser_ratings_reas,appraiser_comments_reas,reviewer_ratings_reas,reviewer_comments_reas,unique_id,status) VALUES('$research_traits','$appraise_reas_rating','$appraise_reas_comments','$appraiser_ratings_reas','$appraiser_comments_reas','$reviewer_ratings_reas','$reviewer_comments_reas','$unique_id','1')");



        }





      }



      if ($val == 'Finance'){



  $delete_qryfin = mysqli_query($con , "DELETE from `hr_performance_Finance` where `unique_id`='$_POST[unique_id]'");





        $Finance = count($_POST['Finance_traits']);

        for($i=0; $i<$Finance ; $i++){



            $unique_id = $_POST['unique_id'];

            $Finance_traits = $_POST['Finance_traits'][$i];

            $appraise_finac_rating = $_POST['appraise_finac_rating'][$i];

            $appraise_finac_comments = mysqli_real_escape_string($con, $_POST['appraise_finac_comments'][$i]);

            $appraiser_ratings_finac = $_POST['appraiser_ratings_finac'][$i];

            $appraiser_comments_finac = mysqli_real_escape_string($con , $_POST['appraiser_comments_finac'][$i]);

            $reviewer_ratings_finac = $_POST['reviewer_ratings_finac'][$i];

            $reviewer_comments_finac = mysqli_real_escape_string($con, $_POST['reviewer_comments_finac'][$i]);





            $fincqry = mysqli_query($con, "INSERT INTO hr_performance_Finance (Finance_traits,appraise_finac_rating,appraise_finac_comments,appraiser_ratings_finac,appraiser_comments_finac,reviewer_ratings_finac,reviewer_comments_finac,unique_id,status) VALUES ('$Finance_traits','$appraise_finac_rating','$appraise_finac_comments','$appraiser_ratings_finac','$appraiser_comments_finac','$reviewer_ratings_finac','$reviewer_comments_finac','$unique_id','1')");



        }





      }



      if ($val == 'Management'){



  $delete_qrymng = mysqli_query($con , "DELETE from `hr_performance_Management` where `unique_id`='$_POST[unique_id]'");



        $mang = count($_POST['mangmnt_traits']);

        for($i=0; $i<$mang ; $i++){



             $unique_id = $_POST['unique_id'];

            $mangmnt_traits = $_POST['mangmnt_traits'][$i];

            $appraise_mangmnt_rating = $_POST['appraise_mangmnt_rating'][$i];

            $appraise_mangmnt_comments = mysqli_real_escape_string($con, $_POST['appraise_mangmnt_comments'][$i]);

            $appraiser_ratings_mangmnt = $_POST['appraiser_ratings_mangmnt'][$i];

            $appraiser_comments_mangmnt = mysqli_real_escape_string($con, $_POST['appraiser_comments_mangmnt'][$i]);

            $reviewer_ratings_mangmnt = $_POST['reviewer_ratings_mangmnt'][$i];

            $reviewer_comments_mangmnt = mysqli_real_escape_string($con, $_POST['reviewer_comments_mangmnt'][$i]);





            $mngmntqry = mysqli_query($con, "INSERT INTO hr_performance_Management (mangmnt_traits,appraise_mangmnt_rating,appraise_mangmnt_comments,appraiser_ratings_mangmnt,appraiser_comments_mangmnt,reviewer_ratings_mangmnt,reviewer_comments_mangmnt,unique_id,status) VALUES ('$mangmnt_traits','$appraise_mangmnt_rating','$appraise_mangmnt_comments','$appraiser_ratings_mangmnt','$appraiser_comments_mangmnt','$reviewer_ratings_mangmnt','$reviewer_comments_mangmnt','$unique_id','1')");



        }





       }





}











if($upsql){



    $msg = "Performance Review Updated Successfully";

}



}







?>

<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Performance Review :" ;} ?> : Suryam Group</title>



       <!-- Bootstrap Core CSS -->

        <link href="../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../css/timeline.css" rel="stylesheet">



        <!-- Custom CSS -->

        <link href="../css/startmin.css" rel="stylesheet">



        <!-- Morris Charts CSS -->

        <link href="../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->

        

        <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <!-- <script src="../js/bootstrap.min.js"></script> -->



        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->

    

        <link rel="shortcut icon" href="../images/favicon.png" />

        <!--Clock-->

        <script src="../js/clock.js" type="text/javascript"></script>

        <!--//Clock-->

        

<script>

$(document).ready(function() { 

  startclock ();

})

</script>



<!-- append field    -->





<script>

    





    $(document).ready(function() {

    var max         = 5; //Mandotory Traits Append

    var wrap        = $(".input_fields_wrap"); 

    var add         = $(".add_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="append" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;"> <div class="col-lg-10" style="padding-top: 20px;"> <div class="col-lg-4"> <div class="form-group"> <label for="mand_traits">Mandatory Traits</label> <select name="mand_traits[]" id="mand_traits" required class="form-control"  > <option value="">--Select--</option> <option title="Showing a controlled form of behaviour or way of working." value="Disciplined">Disciplined</option> <option title="Self-sacrificing devotion and loyalty towards work." value="Dedication">Dedication</option> <option title="The Standards that govern the moral principle of person or the conducting of an activity." value="Ethics">Ethics</option> <option title="The way in which one acts or conducts oneself, especially towards others." value="Behaviour">Behaviour</option> <option value="Others">Others</option> </select> </div></div><div class="col-lg-4"> <div class="form-group"> </div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraisee</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraise_ratings">Ratings</label> <select name="appraise_ratings[]" id="appraise_ratings" class="form-control"  > <option value="">--Select--</option> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraise_comments">Comments</label> <textarea name="appraise_comments[]" id="appraise_comments" class="form-control" rows="2" placeholder="Comments"   autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraiser</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraiser_ratings">Ratings</label> <select name="appraiser_ratings[]" id="appraiser_ratings" class="form-control"  > <option value="">--Select--</option><?php if(isset($_GET["id"])) {?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option><?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraiser_comments">Comments</label> <textarea name="appraiser_comments[]" id="appraiser_comments" class="form-control" rows="2"   placeholder="Comments" autocomplete="off" <?php if (!isset($_GET[ "id"])){echo "readonly";}?>></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Reviewer</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="reviewer_ratings">Ratings</label> <select name="reviewer_ratings[]" id="reviewer_ratings" class="form-control"  > <option value="">--Select--</option>  <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>  <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option><?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="reviewer_comments">Comments</label> <textarea name="reviewer_comments[]" id="reviewer_comments"   <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:20px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".remove_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#append').remove(); 

        x--;

    })

});







$(document).ready(function() {

    var max         = 4; //Personal Traits Append

    var wrap        = $(".input_fields_wrapone"); 

    var add         = $(".addone_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendone" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;"> <div class="col-lg-10" style="padding-top: 20px;"> <div class="col-lg-4"> <div class="form-group"> <label for="persn_traits">Personality Traits</label> <select name="persn_traits[]" id="persn_traits" class="form-control"  > <option value="">--Select--</option> <option title="Ability to understand the problem & Findout the solution." value="Thinking Ability">Thinking Ability</option> <option title="Target Given vs Target Achievement." value="Target Achievement">Target Achievement</option> <option title="New action taken to complete his/her work." value="Initiatives">Initiatives</option> <option value="Others">Others</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> </div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraisee</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"  > <label for="appraise_persn_rating">Ratings</label> <select name="appraise_persn_rating[]" id="appraise_persn_rating" class="form-control" > <option value="">--Select--</option> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraise_persn_comments">Comments</label> <textarea name="appraise_persn_comments[]" id="appraise_persn_comments" class="form-control" rows="2" placeholder="Comments"   autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraiser</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraiser_ratings_persn">Ratings</label> <select name="appraiser_ratings_persn[]" id="appraiser_ratings_persn" class="form-control"   > <option value="">--Select--</option> <?php if (isset($_GET["id"])){?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraiser_comments_persn">Comments</label> <textarea name="appraiser_comments_persn[]" id="appraiser_comments_persn" <?php if (!isset($_GET["id"])) { echo "readonly";} ?> class="form-control"   rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Reviewer</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="reviewer_ratings_persn">Ratings</label> <select name="reviewer_ratings_persn[]" id="reviewer_ratings_persn" class="form-control"  > <option value="">--Select--</option>  <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>   <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="reviewer_comments_persn">Comments</label> <textarea name="reviewer_comments_persn[]" id="reviewer_comments_persn" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"  ></textarea> </div></div></div></div><button class="btn btn-danger btn-xs removeone_field" style="margin-top:20px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".removeone_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendone').remove(); 

        x--;

    })

});





$(document).ready(function() {

    var max         = 2; //IT Field Append

    var wrap        = $(".input_fields_wraptwo"); 

    var add         = $(".addtwo_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendtwo" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;"> <div class="col-lg-10" style="padding-top: 20px;"> <div class="col-lg-4"> <div class="form-group"> <label for="it_traits">IT</label> <select name="it_traits[]" id="it_traits" class="form-control"  > <option value="">--Select--</option> <option title="Completion of the Project within the Due time." value="Timely Completion">Timely Completion</option> <option title="Strong Knowledge Of IT." value="Job Knowledge">Job Knowledge</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> </div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraisee</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraise_it_rating">Ratings</label> <select name="appraise_it_rating[]" id="appraise_it_rating" class="form-control"   > <option value="">--Select--</option> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraise_it_comments">Comments</label> <textarea name="appraise_it_comments[]" id="appraise_it_comments" class="form-control" rows="2" placeholder="Comments"   autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraiser</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraiser_ratings_it">Ratings</label> <select name="appraiser_ratings_it[]" id="appraiser_ratings_it" class="form-control"  > <option value="">--Select--</option> <?php if (isset($_GET["id"])){?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraiser_comments_it">Comments</label> <textarea name="appraiser_comments_it[]" id="appraiser_comments_it" <?php if (!isset($_GET["id"])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments"   autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Reviewer</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="reviewer_ratings_it">Ratings</label> <select name="reviewer_ratings_it[]" id="reviewer_ratings_it" class="form-control"  > <option value="">--Select--</option>  <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>   <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="reviewer_comments_it">Comments</label> <textarea name="reviewer_comments_it[]" id="reviewer_comments_it" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control"   rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><button class="btn btn-danger btn-xs removetwo_field" style="margin-top:20px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".removetwo_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendtwo').remove(); 

        x--;

    })

});





$(document).ready(function() {

    var max         = 3; //Tender Field

    var wrap        = $(".input_fields_wrapthree"); 

    var add         = $(".addthree_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendthree" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;"> <div class="col-lg-10" style="padding-top: 20px;"> <div class="col-lg-4"> <div class="form-group"> <label for="Tender_traits">Tender</label> <select name="Tender_traits[]" id="Tender_traits" class="form-control"  > <option value="">--Select--</option> <option title="To achieve a maximum profit with low operating expenses." value="Profit Maximization">Profit Maximization</option> <option title="Submission of Tender within the stipulated time." value="Timely Submission">Timely Submission</option> <option title="Proper Documents should be processed." value="Quality Submission">Quality Submission</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> </div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraisee</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraise_tend_rating">Ratings</label> <select name="appraise_tend_rating[]" id="appraise_tend_rating" class="form-control"  > <option value="">--Select--</option> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraise_tend_comments">Comments</label> <textarea name="appraise_tend_comments[]" id="appraise_tend_comments" class="form-control"   rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraiser</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraiser_ratings_tend">Ratings</label> <select name="appraiser_ratings_tend[]" id="appraiser_ratings_tend" class="form-control"  > <option value="">--Select--</option> <?php if (isset($_GET["id"])) { ?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraiser_comments_tend">Comments</label> <textarea name="appraiser_comments_tend[]" id="appraiser_comments_tend" <?php if (!isset($_GET["id"])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments"   autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Reviewer</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="reviewer_ratings_tend">Ratings</label> <select name="reviewer_ratings_tend[]" id="reviewer_ratings_tend" class="form-control"  > <option value="">--Select--</option>  <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>   <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="reviewer_comments_tend">Comments</label> <textarea name="reviewer_comments_tend[]" id="reviewer_comments_tend" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2"   placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><button class="btn btn-danger btn-xs removethree_field" style="margin-top:20px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".removethree_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendthree').remove(); 

        x--;

    })

});





 $(document).ready(function() {

    var max         = 4; //Purchase  Field

    var wrap        = $(".input_fields_wrapfour"); 

    var add         = $(".addfour_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendfour" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;"> <div class="col-lg-10" style="padding-top: 20px;"> <div class="col-lg-4"> <div class="form-group"> <label for="Purchase_traits">Purchase</label> <select name="Purchase_traits[]" id="Purchase_traits" class="form-control"  > <option value="">--Select--</option> <option title="Negotiation with Suplliers & Transporters regarding price, Time & etc" value="Negotiation">Negotiation</option> <option title="Maintaing good relationship with Suplliers & Vendors." value="Relations">Relations</option> <option title="Knowledge about Commercial Law & updated technology." value="Legal & Technical Knowledge">Legal & Technical Knowledge</option> <option title="Producing good results without costing a lot of money." value="Cost Effectiveness">Cost Effectiveness</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> </div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraisee</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraise_purc_rating">Ratings</label> <select name="appraise_purc_rating[]" id="appraise_purc_rating" class="form-control"   > <option value="">--Select--</option> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraise_purc_comments">Comments</label> <textarea name="appraise_purc_comments[]" id="appraise_purc_comments" class="form-control" rows="2" placeholder="Comments"   autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraiser</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraiser_ratings_purc">Ratings</label> <select name="appraiser_ratings_purc[]" id="appraiser_ratings_purc" class="form-control"   > <option value="">--Select--</option> <?php if (isset($_GET["id"])){ ?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraiser_comments_purc">Comments</label> <textarea name="appraiser_comments_purc[]" id="appraiser_comments_purc" <?php if (!isset($_GET["id"])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments"   autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Reviewer</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="reviewer_ratings_purc">Ratings</label> <select name="reviewer_ratings_purc[]" id="reviewer_ratings_purc" class="form-control"   > <option value="">--Select--</option>  <?php if($_SESSION['ERP_SESS_ID']=='1') { ?><option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="reviewer_comments_purc">Comments</label> <textarea name="reviewer_comments_purc[]" id="reviewer_comments_purc" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control"   rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><button class="btn btn-danger btn-xs removefour_field" style="margin-top:20px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".removefour_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendfour').remove(); 

        x--;

    })

});





$(document).ready(function() {

    var max         = 3; //Commercial  Field

    var wrap        = $(".input_fields_wrapfive"); 

    var add         = $(".addfive_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendfive" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;"> <div class="col-lg-10" style="padding-top: 20px;"> <div class="col-lg-4"> <div class="form-group"> <label for="Commercial_traits">Commercial</label> <select name="Commercial_traits[]" id="Commercial_traits" class="form-control"  > <option value="">--Select--</option> <option title="Negotiation with vendors & maintaining good relationship with them" value="Negotiation & Relationship Managemen">Negotiation & Relationship Managemen</option> <option title="Knowledge about Commercial Law, Taxes & updated technology Accounting concepts." value="Knowledge on Commercial Law & Accounting">Knowledge on Commercial Law & Accounting</option> <option title="producing good results without costing a lot of money " value="Cost Effectiveness">Cost Effectiveness</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> </div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraisee</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraise_comm_rating">Ratings</label> <select name="appraise_comm_rating[]" id="appraise_comm_rating" class="form-control"  > <option value="">--Select--</option> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraise_comm_comments">Comments</label> <textarea name="appraise_comm_comments[]" id="appraise_comm_comments" class="form-control" rows="2" placeholder="Comments"   autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraiser</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraiser_ratings_comm">Ratings</label> <select name="appraiser_ratings_comm[]" id="appraiser_ratings_comm" class="form-control"  > <option value="">--Select--</option> <?php if (isset($_GET["id"])){ ?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraiser_comments_comm">Comments</label> <textarea name="appraiser_comments_comm[]" id="appraiser_comments_comm" <?php if (!isset($_GET["id"])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments"   autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Reviewer</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="reviewer_ratings_comm">Ratings</label> <select name="reviewer_ratings_comm[]" id="reviewer_ratings_comm" class="form-control"  > <option value="">--Select--</option> <?php if($_SESSION['ERP_SESS_ID']=='1') { ?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="reviewer_comments_comm">Comments</label> <textarea name="reviewer_comments_comm[]" id="reviewer_comments_comm" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control"   rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><button class="btn btn-danger btn-xs removefive_field" style="margin-top:20px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".removefive_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendfive').remove(); 

        x--;

    })

});





 $(document).ready(function() {

    var max         = 2; //Maintenance  Field

    var wrap        = $(".input_fields_wrapsix"); 

    var add         = $(".addsix_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendsix" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;"> <div class="col-lg-10" style="padding-top: 20px;"> <div class="col-lg-4"> <div class="form-group"> <label for="maint_traits">Maintenance</label> <select name="maint_traits[]" id="maint_traits" class="form-control"  > <option value="">--Select--</option> <option title="Immediate response to the complain lodged & taken action to completer the Maintenance as soon as possible." value="Timely & Quick Response">Timely & Quick Response</option> <option title="Complete all maintenace acccording to complains with low costing." value="Cost Effectiveness">Cost Effectiveness</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> </div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraisee</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraise_maint_rating">Ratings</label> <select name="appraise_maint_rating[]" id="appraise_maint_rating" class="form-control"  > <option value="">--Select--</option> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraise_maint_comments">Comments</label> <textarea name="appraise_maint_comments[]" id="appraise_maint_comments" class="form-control"   rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraiser</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraiser_ratings_maint">Ratings</label> <select name="appraiser_ratings_maint[]" id="appraiser_ratings_maint" class="form-control"   > <option value="">--Select--</option> <?php if (isset($_GET["id"])){ ?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraiser_comments_maint">Comments</label> <textarea name="appraiser_comments_maint[]" id="appraiser_comments_maint" <?php if (!isset($_GET["id"])) { echo "readonly";} ?> class="form-control"   rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Reviewer</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="reviewer_ratings_maint">Ratings</label> <select name="reviewer_ratings_maint[]" id="reviewer_ratings_maint" class="form-control"  > <option value="">--Select--</option> <?php if($_SESSION['ERP_SESS_ID']=='1') { ?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="reviewer_comments_maint">Comments</label> <textarea name="reviewer_comments_maint[]" id="reviewer_comments_maint" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control"   rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><button class="btn btn-danger btn-xs removesix_field" style="margin-top:20px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".removesix_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendsix').remove(); 

        x--;

    })

});



$(document).ready(function() {

    var max         = 4; //Project Field

    var wrap        = $(".input_fields_wrapseven"); 

    var add         = $(".addseven_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendseven" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;"> <div class="col-lg-10" style="padding-top: 20px;"> <div class="col-lg-4"> <div class="form-group"> <label for="Project_traits">Project</label> <select name="Project_traits[]" id="Project_traits" class="form-control"  > <option value="">--Select--</option> <option title="Completion of target within the due duration." value="Timely Execution">Timely Execution</option> <option title="Maintening good relationship with Vendors." value="Vendor Management">Vendor Management</option> <option title="Relationship with cliends Before & after Execution of Projects." value="Relations">Relations</option> <option title="Good Quality of the Project should be maintained." value="Project Execution Quality">Project Execution Quality</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> </div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraisee</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraise_proj_rating">Ratings</label> <select name="appraise_proj_rating[]" id="appraise_proj_rating" class="form-control"  > <option value="">--Select--</option> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraise_proj_comments">Comments</label> <textarea name="appraise_proj_comments[]" id="appraise_proj_comments" class="form-control"   rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraiser</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraiser_ratings_proj">Ratings</label> <select name="appraiser_ratings_proj[]" id="appraiser_ratings_proj" class="form-control"  > <option value="">--Select--</option> <?php if (isset($_GET["id"])){ ?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraiser_comments_proj">Comments</label> <textarea name="appraiser_comments_proj[]" id="appraiser_comments_proj" <?php if (!isset($_GET["id"])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments"   autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Reviewer</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="reviewer_ratings_proj">Ratings</label> <select name="reviewer_ratings_proj[]" id="reviewer_ratings_proj" class="form-control"   > <option value="">--Select--</option> <?php if($_SESSION['ERP_SESS_ID']=='1') { ?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="reviewer_comments_proj">Comments</label> <textarea name="reviewer_comments_proj[]" id="reviewer_comments_proj" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control"   rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><button class="btn btn-danger btn-xs removeseven_field" style="margin-top:20px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".removeseven_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendseven').remove(); 

        x--;

    })

});





$(document).ready(function() {

    var max         = 2; //R&D

    var wrap        = $(".input_fields_wrapeight"); 

    var add         = $(".addeight_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendeight" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;"> <div class="col-lg-10" style="padding-top: 20px;"> <div class="col-lg-4"> <div class="form-group"> <label for="research_traits">R&D</label> <select name="research_traits[]" id="research_traits" class="form-control"  > <option value="">--Select--</option> <option title="Ability of an individual to provide an original solution by using various tools and techniques." value="Innovative">Innovative</option> <option title="Completion of the Project within the Due time." value="Timely Completion">Timely Completion</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> </div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraisee</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraise_reas_rating">Ratings</label> <select name="appraise_reas_rating[]" id="appraise_reas_rating" class="form-control"  > <option value="">--Select--</option> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraise_reas_comments">Comments</label> <textarea name="appraise_reas_comments[]" id="appraise_reas_comments" class="form-control" rows="2" placeholder="Comments"   autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraiser</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraiser_ratings_reas">Ratings</label> <select name="appraiser_ratings_reas[]" id="appraiser_ratings_reas" class="form-control"  > <option value="">--Select--</option> <?php if (isset($_GET["id"])){ ?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraiser_comments_reas">Comments</label> <textarea name="appraiser_comments_reas[]" id="appraiser_comments_reas" <?php if (!isset($_GET["id"])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments"   autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Reviewer</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="reviewer_ratings_reas">Ratings</label> <select name="reviewer_ratings_reas[]" id="reviewer_ratings_reas" class="form-control"  > <option value="">--Select--</option> <?php if($_SESSION['ERP_SESS_ID']=='1') { ?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="reviewer_comments_reas">Comments</label> <textarea name="reviewer_comments_reas[]" id="reviewer_comments_reas" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control"   rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><button class="btn btn-danger btn-xs removeeight_field" style="margin-top:20px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".removeeight_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendeight').remove(); 

        x--;

    })

});





$(document).ready(function() {

    var max         = 2; //Finance  Field

    var wrap        = $(".input_fields_wrapnine"); 

    var add         = $(".addnine_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendnine" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;"> <div class="col-lg-10" style="padding-top: 20px;"> <div class="col-lg-4"> <div class="form-group"> <label for="Finance_traits">Finance</label> <select name="Finance_traits[]" id="Finance_traits" class="form-control"  > <option value="">--Select--</option> <option title="The facts & Figures should be maintained without any Mistakes." value="Accuracy">Accuracy</option> <option title="Complete idea about various taxation & laws related to Finance." value="Kinowledge of Accountin & Law">Kinowledge of Accountin & Law</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> </div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraisee</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraise_finac_rating">Ratings</label> <select name="appraise_finac_rating[]" id="appraise_finac_rating" class="form-control"  > <option value="">--Select--</option> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraise_finac_comments">Comments</label> <textarea name="appraise_finac_comments[]" id="appraise_finac_comments" class="form-control" rows="2" placeholder="Comments"   autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraiser</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraiser_ratings_finac">Ratings</label> <select name="appraiser_ratings_finac[]" id="appraiser_ratings_finac" class="form-control"  > <option value="">--Select--</option> <?php if (isset($_GET["id"])){ ?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraiser_comments_finac">Comments</label> <textarea name="appraiser_comments_finac[]" id="appraiser_comments_finac" <?php if (!isset($_GET["id"])) { echo "readonly";} ?> class="form-control"   rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Reviewer</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="reviewer_ratings_finac">Ratings</label> <select name="reviewer_ratings_finac[]" id="reviewer_ratings_finac" class="form-control"   > <option value="">--Select--</option><?php if($_SESSION['ERP_SESS_ID']=='1') { ?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="reviewer_comments_finac">Comments</label> <textarea name="reviewer_comments_finac[]" id="reviewer_comments_finac" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control"   rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><button class="btn btn-danger btn-xs removenine_field" style="margin-top:20px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".removenine_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendnine').remove(); 

        x--;

    })

});







$(document).ready(function() {

    var max         = 3; //Management  Field

    var wrap        = $(".input_fields_wrapten"); 

    var add         = $(".addten_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendten" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;"> <div class="col-lg-10" style="padding-top: 20px;"> <div class="col-lg-4"> <div class="form-group"> <label for="mangmnt_traits">Management</label> <select name="mangmnt_traits[]" id="mangmnt_traits" class="form-control"  > <option value="">--Select--</option> <option title="Know the requirements of the company & acction needed for improvement of the company." value="Understandings of The Company">Understandings of The Company</option> <option title="Work with Low cost & Miximization of Profit." value="Economies">Economies</option> <option title="To know & other depts viewpoints & requirements." value="Leadership Quality & Empathy">Leadership Quality & Empathy</option> </select> </div></div><div class="col-lg-2"> <div class="form-group"> </div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraisee</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraise_mangmnt_rating">Ratings</label> <select name="appraise_mangmnt_rating[]" id="appraise_mangmnt_rating" class="form-control"  > <option value="">--Select--</option> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraise_mangmnt_comments">Comments</label> <textarea name="appraise_mangmnt_comments[]" id="appraise_mangmnt_comments" class="form-control" rows="2" placeholder="Comments"   autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Appraiser</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="appraiser_ratings_mangmnt">Ratings</label> <select name="appraiser_ratings_mangmnt[]" id="appraiser_ratings_mangmnt" class="form-control"  > <option value="">--Select--</option> <?php if (isset($_GET["id"])){ ?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="appraiser_comments_mangmnt">Comments</label> <textarea name="appraiser_comments_mangmnt[]" id="appraiser_comments_mangmnt" <?php if (!isset($_GET["id"])) { echo "readonly";} ?> class="form-control"   rows="2" placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><div class="col-lg-4" style="text-align:center;text-decoration: underline;"><b>Reviewer</b> <div class="col-lg-12"> <div class="col-lg-6"> <div class="form-group"> <label for="reviewer_ratings_mangmnt">Ratings</label> <select name="reviewer_ratings_mangmnt[]" id="reviewer_ratings_mangmnt" class="form-control"  > <option value="">--Select--</option> <?php if($_SESSION['ERP_SESS_ID']=='1') { ?> <option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4">4</option> <option value="5">5</option> <option value="6">6</option> <option value="7">7</option> <option value="8">8</option> <option value="9">9</option> <option value="10">10</option> <?php } ?> </select> </div></div><div class="col-lg-6"> <div class="form-group"> <label for="reviewer_comments_mangmnt">Comments</label> <textarea name="reviewer_comments_mangmnt[]" id="reviewer_comments_mangmnt" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2"   placeholder="Comments" autocomplete="off"></textarea> </div></div></div></div><button class="btn btn-danger btn-xs removeten_field" style="margin-top:20px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".removeten_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendten').remove(); 

        x--;

    })

});









</script>



<script> // New One

<?php if(!isset($_GET['id'])){ ?>

    $(document).ready(function() {

      //$("#cur_mnth").change(function() { 

        var month = $("#cur_mnth").val();

        var namew = $("#emp_id").val();

        if(month != "") { 

          $.ajax({

            url:"check_review.php",

            data:{cur:month,namee:namew},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);



              var data = resp.split("-");

              $("#month_cur").html(data[0]);

              if(data[1]==1) {

              document.getElementById("mand_traits").disabled = true;

                            }

                            else

                            {

              document.getElementById("mand_traits").disabled = false;               

                            }

            }

          });

        } //else {

          //$("#gid").html("No records");

        //}

     // });

    });

<?php } ?>

</script>

     





<script>

    $(document).ready(function(){

        $("#perfrev").click(function(){





            var mand_traits = $("#mand_traits").val();

            var appraise_ratings = $("#appraise_ratings").val();

            var appraise_comments = $("#appraise_comments").val();

            

            var persn_traits = $("#persn_traits").val();

            var appraise_persn_rating = $("#appraise_persn_rating").val();

            var appraise_persn_comments =$("#appraise_persn_comments").val();

            

            var it_traits = $("#it_traits").val();

            var appraise_it_rating = $("#appraise_it_rating").val();

            var appraise_it_comments =$("#appraise_it_comments").val();





            var Tender_traits = $("#Tender_traits").val();

            var appraise_tend_rating = $("#appraise_tend_rating").val();

            var appraise_tend_comments = $("#appraise_tend_comments").val();





            var Purchase_traits = $("#Purchase_traits").val();

            var appraise_purc_rating = $("#appraise_purc_rating").val();

            var appraise_purc_comments = $("#appraise_purc_comments").val();



            var Commercial_traits = $("#Commercial_traits").val();

            var appraise_comm_rating = $("#appraise_comm_rating").val();

            var appraise_comm_comments =$("#appraise_comm_comments").val();



            var maint_traits = $("#maint_traits").val();

            var appraise_maint_rating = $("#appraise_maint_rating").val();

            var appraise_maint_comments = $("#appraise_maint_comments").val();



            var Project_traits= $("#Project_traits").val();

            var appraise_proj_rating = $("#appraise_proj_rating").val();

            var appraise_proj_comments =$("#appraise_proj_comments").val();



            var research_traits =$("#research_traits").val();

            var appraise_reas_rating =$("#appraise_reas_rating").val();

            var appraise_reas_comments =$("#appraise_reas_comments").val();





            var Finance_traits = $("#Finance_traits").val();

            var appraise_finac_rating =$("#appraise_finac_rating").val();

            var appraise_finac_comments = $("#appraise_finac_comments").val();



            var mangmnt_traits = $("#mangmnt_traits").val();

            var appraise_mangmnt_rating = $("#appraise_mangmnt_rating").val();

            var appraise_mangmnt_comments = $("#appraise_mangmnt_comments").val();





           





 if (mand_traits == ''){

$('#mand_traits').css("border","2px solid #ec1313");

alert("Select Mandatory Traits");

$('#mand_traits').focus();

return false;

}

else if (appraise_ratings == '') {

$('#mand_traits').css("border","1px solid #D3D3D3");



$('#appraise_ratings').css("border","2px solid #ec1313");

alert("Select Appraisee Ratings");

$('#appraise_ratings').focus();

return false;

}

else if (appraise_comments == '') {

$('#mand_traits,#appraise_ratings').css("border","1px solid #D3D3D3");



$('#appraise_comments').css("border","2px solid #ec1313");

alert("Enter Appraisee Comments");

$('#appraise_comments').focus();

return false;

}



else if (persn_traits == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments').css("border","1px solid #D3D3D3");



$('#persn_traits').css("border","2px solid #ec1313");

alert("Select Personality Traits");

$('#persn_traits').focus();

return false;

}

else if (appraise_persn_rating == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits').css("border","1px solid #D3D3D3");



$('#appraise_persn_rating').css("border","2px solid #ec1313");

alert("Select Appraisee Ratings");

$('#appraise_persn_rating').focus();

return false;

}

else if (appraise_persn_comments == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating').css("border","1px solid #D3D3D3");



$('#appraise_persn_comments').css("border","2px solid #ec1313");

alert("Enter Appraisee Comments");

$('#appraise_persn_comments').focus();

return false;

}

else if (it_traits == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments').css("border","1px solid #D3D3D3");



$('#it_traits').css("border","2px solid #ec1313");

alert("Select IT Traitss");

$('#it_traits').focus();

return false;

}

else if (appraise_it_rating == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#it_traits').css("border","1px solid #D3D3D3");



$('#appraise_it_rating').css("border","2px solid #ec1313");

alert("Select Appraisee Ratings");

$('#appraise_it_rating').focus();

return false;

}

else if (appraise_it_comments == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#it_traits,#appraise_it_rating').css("border","1px solid #D3D3D3");



$('#appraise_it_comments').css("border","2px solid #ec1313");

alert("Enter Appraisee Comments");

$('#appraise_it_comments').focus();

return false;

}

else if (Tender_traits == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments').css("border","1px solid #D3D3D3");



$('#Tender_traits').css("border","2px solid #ec1313");

alert("Select Tender Traitss");

$('#Tender_traits').focus();

return false;

}

else if ( appraise_tend_rating == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#Tender_traits').css("border","1px solid #D3D3D3");



$('#appraise_tend_rating').css("border","2px solid #ec1313");

alert("Select Appraisee Ratings");

$('#appraise_tend_rating').focus();

return false;

}

else if (appraise_tend_comments == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#Tender_traits,#appraise_tend_rating').css("border","1px solid #D3D3D3");



$('#appraise_tend_comments').css("border","2px solid #ec1313");

alert("Enter Appraisee Comments");

$('#appraise_tend_comments').focus();

return false;

}



else if (Purchase_traits== '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments').css("border","1px solid #D3D3D3");



$('#Purchase_traits').css("border","2px solid #ec1313");

alert("Select Purchase Traitss");

$('#Purchase_traits').focus();

return false;

}

else if ( appraise_purc_rating == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#Purchase_traits').css("border","1px solid #D3D3D3");



$('#appraise_purc_rating').css("border","2px solid #ec1313");

alert("Select Appraisee Ratings");

$('#appraise_purc_rating').focus();

return false;

}

else if (appraise_purc_comments == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#Purchase_traits,#appraise_purc_rating').css("border","1px solid #D3D3D3");



$('#appraise_purc_comments').css("border","2px solid #ec1313");

alert("Enter Appraisee Comments");

$('#appraise_purc_comments').focus();

return false;

}



else if (Commercial_traits == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments').css("border","1px solid #D3D3D3");



$('#Commercial_traits').css("border","2px solid #ec1313");

alert("Select Commercial Traitss");

$('#Commercial_traits').focus();

return false;

}

else if (appraise_comm_rating == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#Commercial_traits').css("border","1px solid #D3D3D3");



$('#appraise_comm_rating').css("border","2px solid #ec1313");

alert("Select Appraisee Ratings");

$('#appraise_comm_rating').focus();

return false;

}

else if (appraise_comm_comments == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#Commercial_traits,#appraise_comm_rating').css("border","1px solid #D3D3D3");



$('#appraise_comm_comments').css("border","2px solid #ec1313");

alert("Enter Appraisee Comments");

$('#appraise_comm_comments').focus();

return false;

}



else if (maint_traits == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments').css("border","1px solid #D3D3D3");



$('#maint_traits').css("border","2px solid #ec1313");

alert("Select Maintenance Traitss");

$('#maint_traits').focus();

return false;

}

else if (appraise_maint_rating == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#maint_traits').css("border","1px solid #D3D3D3");



$('#appraise_maint_rating').css("border","2px solid #ec1313");

alert("Select Appraisee Ratings");

$('#appraise_maint_rating').focus();

return false;

}

else if (appraise_maint_comments == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#maint_traits,#appraise_maint_rating').css("border","1px solid #D3D3D3");



$('#appraise_maint_comments').css("border","2px solid #ec1313");

alert("Enter Appraisee Comments");

$('#appraise_maint_comments').focus();

return false;

}



else if (Project_traits == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments').css("border","1px solid #D3D3D3");



$('#Project_traits').css("border","2px solid #ec1313");

alert("Select Project Traitss");

$('#Project_traits').focus();

return false;

}

else if (appraise_proj_rating == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#Project_traits').css("border","1px solid #D3D3D3");



$('#appraise_proj_rating').css("border","2px solid #ec1313");

alert("Select Appraisee Ratings");

$('#appraise_proj_rating').focus();

return false;

}

else if (appraise_proj_comments == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#Project_traits,#appraise_proj_rating').css("border","1px solid #D3D3D3");



$('#appraise_proj_comments').css("border","2px solid #ec1313");

alert("Enter Appraisee Comments");

$('#appraise_proj_comments').focus();

return false;

}



else if (research_traits == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments').css("border","1px solid #D3D3D3");



$('#research_traits').css("border","2px solid #ec1313");

alert("Select R&D Traitss");

$('#research_traits').focus();

return false;

}

else if (appraise_reas_rating == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#research_traits').css("border","1px solid #D3D3D3");



$('#appraise_reas_rating').css("border","2px solid #ec1313");

alert("Select Appraisee Ratings");

$('#appraise_reas_rating').focus();

return false;

}

else if (appraise_reas_comments == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#research_traits,#appraise_reas_rating').css("border","1px solid #D3D3D3");



$('#appraise_reas_comments').css("border","2px solid #ec1313");

alert("Enter Appraisee Comments");

$('#appraise_reas_comments').focus();

return false;

}



else if (Finance_traits == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments').css("border","1px solid #D3D3D3");



$('#Finance_traits').css("border","2px solid #ec1313");

alert("Select Finance Traitss");

$('#Finance_traits').focus();

return false;

}

else if (appraise_finac_rating == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#Finance_traits').css("border","1px solid #D3D3D3");



$('#appraise_finac_rating').css("border","2px solid #ec1313");

alert("Select Appraisee Ratings");

$('#appraise_finac_rating').focus();

return false;

}

else if (appraise_finac_comments == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#Finance_traits,#appraise_finac_rating').css("border","1px solid #D3D3D3");



$('#appraise_finac_comments').css("border","2px solid #ec1313");

alert("Enter Appraisee Comments");

$('#appraise_finac_comments').focus();

return false;

}



else if (mangmnt_traits == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments').css("border","1px solid #D3D3D3");



$('#mangmnt_traits').css("border","2px solid #ec1313");

alert("Select Management Traitss");

$('#mangmnt_traits').focus();

return false;

}

else if (appraise_mangmnt_rating == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#mangmnt_traits').css("border","1px solid #D3D3D3");



$('#appraise_mangmnt_rating').css("border","2px solid #ec1313");

alert("Select Appraisee Ratings");

$('#appraise_mangmnt_rating').focus();

return false;

}

else if (appraise_mangmnt_comments == '') {

$('#mand_traits,#appraise_ratings,#appraise_comments,#persn_traits,#appraise_persn_rating,#appraise_persn_comments,#mangmnt_traits,#appraise_mangmnt_rating').css("border","1px solid #D3D3D3");



$('#appraise_mangmnt_comments').css("border","2px solid #ec1313");

alert("Enter Appraisee Comments");

$('#appraise_mangmnt_comments').focus();

return false;

}



else{

    return true;

}



    });



    });

</script>

</head>

    <body>



        <div id="wrapper">



            <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../header.php'); // include Header Portion ?>

               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>



            <div id="page-wrapper">

				 <div class="row">

                    <div class="col-lg-12">

                         <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Performance Review :" ;} ?></h4>

                         <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>

                         <span style="float:right;">

        <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>

        </span> 

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->  

                 

                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                   <form name="form" method="post" class="forms-sample">

                    <fieldset>

                        <div class="col-lg-12">

                             <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="name_id">Name</label>

                                    <input type="text" name="name_id" id="name_id" class="form-control" value= "<?php if(isset($_GET['id'])){ echo $result->fullname;} else { echo $_SESSION['ERP_SESS_FULLNAME']; } ?>" readonly="">

                                    <input type="hidden" name="emp_id" id="emp_id" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>">

                                    

                                </div>

                                </div>

                                <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="dept_id">Department</label>

                                   <input type="text" name="dept_id" id="dept_id" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->dept_name; } else { echo $resu->dept_name; } ?>" readonly="">

                                        

                                    

                                </div>

                                </div>

                                 <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="cur_mnth">Month</label>

                                   <input type="text" name="cur_mnth" id="cur_mnth" class="form-control" value="<?php if(isset($_GET['id'])) { echo $result->cur_mnth; } else { echo date('F, Y'); } ?>" readonly="">

                                        

                                    

                                </div>

                                </div>

                            </div>

                            <input type="hidden" name="dept" id="dept" class="form-control" value="<?php echo $resu->department_id; ?>" >



                            <div class="col-lg-12"> <!-- for binding purpose -->

                            <b><p style="color: darkred;" id="month_cur"></p></b>

                        </div>



                    </fieldset>

                    <fieldset>

                         <legend><h5><b>Mandatory Attributes:</b></h5></legend> 

 <div class="input_fields_wrap" >

    <?php if(!isset($_GET['id'])) { ?>

                         <div class="col-lg-12" style="border: 2px dashed darkgrey;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">



                                    <label for="mand_traits">Mandatory Traits</label>

                                        <select name="mand_traits[]" id="mand_traits" class="form-control">

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option title="Showing a controlled form of behaviour or way of working." value="Disciplined">Disciplined</option>

                                            <option title="Self-sacrificing devotion and loyalty towards work." value="Dedication">Dedication</option>

                                            <option title="The Standards that govern the moral principle of person or the conducting of an activity." value="Ethics">Ethics</option>

                                            <option title="The way in which one acts or conducts oneself, especially towards others." value="Behaviour">Behaviour</option>

                                            <option value="Others">Others</option>

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            

                            <div class="col-lg-4">

                            <div class="form-group">

                               <button class="btn btn-primary btn-xs add_field_button">+</button>



                            </div>



                          </div>



                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_ratings">Ratings</label>

                                        <select name="appraise_ratings[]" id="appraise_ratings" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_comments">Comments</label>

                                

                                <textarea name="appraise_comments[]" id="appraise_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings">Ratings</label>

                                    <select name="appraiser_ratings[]" id="appraiser_ratings"  class="form-control" >

                                       

                                

                                            <option value="">--Select--</option>

                                            <?php if (isset($_GET['id'])) {  ?>  

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments">Comments</label>

                      

                                 <textarea name="appraiser_comments[]" id="appraiser_comments" <?php if (!isset($_GET['id'])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings">Ratings</label>

                                    

                                    <select name="reviewer_ratings[]" id="reviewer_ratings"  class="form-control" >

                                       

                                         

                                            <option value="">--Select--</option>

                                            <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>   

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                           <?php } ?>

                                        </select> 

                                         

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments">Comments</label>

                      

                                    <textarea name="reviewer_comments[]" id="reviewer_comments" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                  <?php  } ?>



                  <?php 

                            if (isset($_GET['id'])) {

                                $ftcqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_performance_mandatory x, hr_performance_review y WHERE y.id=$id AND y.unique_id = x.unique_id");

                           

                           while($req=mysqli_fetch_object($ftcqry)) {   ?>



<div id="append" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;">

                         <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">  

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="mand_traits">Mandatory Traits</label>

                                        <select name="mand_traits[]" id="mand_traits" class="form-control" >

                                       

                                         <?php echo '<option value="'. $req->mand_traits .'">'. $req->mand_traits .'</option> '; ?> 





                                            

                                        </select> 

                                   

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                           

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_ratings">Ratings</label>

                                        <select name="appraise_ratings[]" id="appraise_ratings" class="form-control" >

                                        <?php echo '<option value="'. $req->appraise_ratings .'">'. $req->appraise_ratings .'</option> '; ?> 

                                            

                               

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_comments">Comments</label>

                                

                                <textarea name="appraise_comments[]" id="appraise_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"  readonly=""> <?php echo $req ->appraise_comments; ?></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings">Ratings</label>

                                    <select name="appraiser_ratings[]" id="appraiser_ratings"  class="form-control" >

                                       <?php echo '<option value="'. $req->appraiser_ratings .'">'. $req->appraiser_ratings .'</option> '; ?> 



                                       <?php if ((isset($_GET['id'])) && ($_SESSION['ERP_SESS_ID'] !='1')) {  ?> 

                                

                                            <option value="">--Select--</option>

                                             

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments">Comments</label>

                      

                                 <textarea name="appraiser_comments[]" id="appraiser_comments" <?php if ($_SESSION['ERP_SESS_ID'] =='1') { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"> <?php echo $req ->appraiser_comments; ?></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings">Ratings</label>

                                    

                                    <select name="reviewer_ratings[]" id="reviewer_ratings"  class="form-control" >

                                       

                                         <?php echo '<option value="'. $req->reviewer_ratings .'">'. $req->reviewer_ratings .'</option> '; ?> 

                                            <option value="">--Select--</option>

                                            <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>   

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                           <?php } ?>

                                        </select> 

                                         

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments">Comments</label>

                      

                                    <textarea name="reviewer_comments[]" id="reviewer_comments" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"> <?php echo $req ->reviewer_comments; ?></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           





                      </div>

                      <?php  } } ?>  



                  </div>



                         </fieldset>

                                 <fieldset>

                         <legend><h5><b>Personality Attributes:</b></h5></legend> 

 <div class="input_fields_wrapone" >

    <?php if (!isset($_GET['id'])) { ?>

       

    

                         <div class="col-lg-12" style="border: 2px dashed darkgrey;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="persn_traits">Personality Traits</label>

                                        <select name="persn_traits[]" id="persn_traits" class="form-control">

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option title="Ability to understand the problem & Findout the solution." value="Thinking Ability">Thinking Ability</option>

                                            <option title="Target Given vs Target Achievement." value="Target Achievement">Target Achievement</option>

                                            <option title="New action taken to complete his/her work." value="Initiatives">Initiatives</option>

                                          

                                            <option value="Others">Others</option>

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            <div class="col-lg-4">

                            <div class="form-group">

                               <button class="btn btn-primary btn-xs addone_field_button">+</button>



                            </div>



                          </div>

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_persn_rating">Ratings</label>

                                        <select name="appraise_persn_rating[]" id="appraise_persn_rating" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_persn_comments">Comments</label>

                                

                                <textarea name="appraise_persn_comments[]" id="appraise_persn_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_persn">Ratings</label>

                                    <select name="appraiser_ratings_persn[]" id="appraiser_ratings_persn" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <?php if (isset($_GET['id'])) {  ?>  

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_persn">Comments</label>

                      

                                 <textarea name="appraiser_comments_persn[]" id="appraiser_comments_persn" <?php if (!isset($_GET['id'])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_persn">Ratings</label>

                                    <select name="reviewer_ratings_persn[]" id="reviewer_ratings_persn" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>    

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_persn">Comments</label>

                      

                                    <textarea name="reviewer_comments_persn[]" id="reviewer_comments_persn" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                  <?php } ?>



                   <?php 

                            if (isset($_GET['id'])) {

                                $perqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_performance_personality x, hr_performance_review y WHERE y.id=$id AND y.unique_id = x.unique_id");

                         

                           while($reone=mysqli_fetch_object($perqry)) {   ?>



 <div id="appendone" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="persn_traits">Personality Traits</label>

                                        <select name="persn_traits[]" id="persn_traits" class="form-control">

                                       <?php echo '<option value="'. $reone->persn_traits .'">'. $reone->persn_traits .'</option> '; ?>

                                            

                                      

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_persn_rating">Ratings</label>

                                        <select name="appraise_persn_rating[]" id="appraise_persn_rating" class="form-control">

                                       

                                            <?php echo '<option value="'. $reone->appraise_persn_rating .'">'. $reone->appraise_persn_rating .'</option> '; ?>

                                        

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_persn_comments">Comments</label>

                                

                                <textarea name="appraise_persn_comments[]" id="appraise_persn_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off" readonly=""><?php echo $reone ->appraise_persn_comments; ?></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_persn">Ratings</label>

                                    <select name="appraiser_ratings_persn[]" id="appraiser_ratings_persn" class="form-control" >

                                       <?php echo '<option value="'. $reone->appraiser_ratings_persn .'">'. $reone->appraiser_ratings_persn .'</option> '; ?>

                                            <?php if ((isset($_GET['id'])) && ($_SESSION['ERP_SESS_ID'] !='1')) {  ?> 

                                            <option value="">--Select--</option>

                                            

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_persn">Comments</label>

                      

                                 <textarea name="appraiser_comments_persn[]" id="appraiser_comments_persn" <?php if ($_SESSION['ERP_SESS_ID'] =='1') { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"> <?php echo $reone ->appraiser_comments_persn; ?></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_persn">Ratings</label>

                                    <select name="reviewer_ratings_persn[]" id="reviewer_ratings_persn" class="form-control" >

                                       

                                          <?php echo '<option value="'. $reone->reviewer_ratings_persn .'">'. $reone->reviewer_ratings_persn .'</option> '; ?>  

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>    

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_persn">Comments</label>

                      

                                    <textarea name="reviewer_comments_persn[]" id="reviewer_comments_persn" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"> <?php echo $reone ->reviewer_comments_persn; ?> </textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                      <?php  } } ?> 

                  </div>



                         </fieldset>

                         <fieldset> <legend><h5><b>Job Requirement Attributes:</b></h5></legend>

                           

                            <?php



                            if(isset($_GET['id']))

                            {

                               $val = $result->dept_name;

                            }

                            else

                            {

                             // IT field

                                $val = $resu->dept_name ;



                            }

                            

                            if ($val == 'IT')

                            {







                             ?>

                           

                            <div class="input_fields_wraptwo" >

                                <?php if(!isset($_GET['id'])) { ?>



                         <div class="col-lg-12" style="border: 2px dashed darkgrey;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="it_traits">IT</label>

                                        <select name="it_traits[]" id="it_traits" class="form-control">

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option title="Completion of the Project within the Due time." value="Timely Completion">Timely Completion</option>

                                            <option title="Strong Knowledge Of IT." value="Job Knowledge">Job Knowledge</option>

                                            

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            <div class="col-lg-4">

                            <div class="form-group">

                               <button class="btn btn-primary btn-xs addtwo_field_button">+</button>



                            </div>



                          </div>

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_it_rating">Ratings</label>

                                        <select name="appraise_it_rating[]" id="appraise_it_rating" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_it_comments">Comments</label>

                                

                                <textarea name="appraise_it_comments[]" id="appraise_it_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_it">Ratings</label>

                                    <select name="appraiser_ratings_it[]" id="appraiser_ratings_it" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <?php if (isset($_GET['id'])) {  ?>  

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_it">Comments</label>

                      

                                 <textarea name="appraiser_comments_it[]" id="appraiser_comments_it" <?php if (!isset($_GET['id'])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_it">Ratings</label>

                                    <select name="reviewer_ratings_it[]" id="reviewer_ratings_it" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>   

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_it">Comments</label>

                      

                                    <textarea name="reviewer_comments_it[]" id="reviewer_comments_it" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                  <?php } ?>



                  <?php 

                            if (isset($_GET['id'])) { 

//$id=$_GET['id'];



                                $itqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_performance_it x, hr_performance_review y WHERE y.id=$id AND y.unique_id = x.unique_id");



                           

                           while($reit=mysqli_fetch_object($itqry)) {   ?>



<div id="appendtwo" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="it_traits">IT</label>

                                        <select name="it_traits[]" id="it_traits" class="form-control">



                                          <?php echo '<option value="'. $reit->it_traits .'">'. $reit->it_traits .'</option> '; ?>

                                       

          

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_it_rating">Ratings</label>

                                        <select name="appraise_it_rating[]" id="appraise_it_rating" class="form-control" >

                                       

                                          <?php echo '<option value="'. $reit->appraise_it_rating .'">'. $reit->appraise_it_rating .'</option> '; ?>  

                                       

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_it_comments">Comments</label>

                                

                                <textarea name="appraise_it_comments[]" id="appraise_it_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"> <?php echo $reit ->appraise_it_comments; ?></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_it">Ratings</label>

                                    <select name="appraiser_ratings_it[]" id="appraiser_ratings_it" class="form-control" >



                                       <?php echo '<option value="'. $reit->appraiser_ratings_it .'">'. $reit->appraiser_ratings_it .'</option> '; ?>

                                       

                                            <?php if ((isset($_GET['id'])) && ($_SESSION['ERP_SESS_ID'] !='1')) {  ?>  

                                            <option value="">--Select--</option>

                                             

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_it">Comments</label>

                      

                                 <textarea name="appraiser_comments_it[]" id="appraiser_comments_it"  <?php if ($_SESSION['ERP_SESS_ID'] =='1') { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $reit ->appraiser_comments_it; ?></textarea></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_it">Ratings</label>

                                    <select name="reviewer_ratings_it[]" id="reviewer_ratings_it" class="form-control" >



                                       <?php echo '<option value="'. $reit->reviewer_ratings_it .'">'. $reit->reviewer_ratings_it .'</option> '; ?>

                                            

                                            <option value="">--Select--</option>

                                            <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>   

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_it">Comments</label>

                      

                                    <textarea name="reviewer_comments_it[]" id="reviewer_comments_it" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $reit ->reviewer_comments_it; ?></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                      <?php } } ?>





                  </div>







<?php } ?>

                           <?php //Tender field



                           if(isset($_GET['id']))

                            {

                               $val = $result->dept_name;

                            }

                            else

                            {

                             

                                $val = $resu->dept_name ;



                            }

                            



                            if ($val == 'Tender')

                            {



                            ?>

<div class="input_fields_wrapthree" >

    <?php if (!isset($_GET['id'])) { ?>

                         <div class="col-lg-12" style="border: 2px dashed darkgrey;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="Tender_traits">Tender</label>

                                        <select name="Tender_traits[]" id="Tender_traits" class="form-control">

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option title="To achieve a maximum profit with low operating expenses." value="Profit Maximization">Profit Maximization</option>

                                            <option title="Submission of Tender within the stipulated time." value="Timely Submission">Timely Submission</option>

                                            <option title="Proper Documents should be processed." value="Quality Submission">Quality Submission</option>

                                            

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            <div class="col-lg-4">

                            <div class="form-group">

                               <button class="btn btn-primary btn-xs addthree_field_button">+</button>



                            </div>



                          </div>

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_tend_rating">Ratings</label>

                                        <select name="appraise_tend_rating[]" id="appraise_tend_rating" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_tend_comments">Comments</label>

                                

                                <textarea name="appraise_tend_comments[]" id="appraise_tend_comments"  class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_tend">Ratings</label>

                                    <select name="appraiser_ratings_tend[]" id="appraiser_ratings_tend" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <?php if (isset($_GET['id'])) {  ?>  

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_tend">Comments</label>

                      

                                 <textarea name="appraiser_comments_tend[]" id="appraiser_comments_tend" class="form-control" rows="2" placeholder="Comments" <?php if (!isset($_GET['id'])) { echo "readonly";} ?> autocomplete="off"></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_tend">Ratings</label>

                                    <select name="reviewer_ratings_tend[]" id="reviewer_ratings_tend" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>   

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_tend">Comments</label>

                      

                                    <textarea name="reviewer_comments_tend[]" id="reviewer_comments_tend" class="form-control" rows="2" placeholder="Comments" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> autocomplete="off"></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                      <?php } ?>



                       <?php 

                            if (isset($_GET['id'])) {

                                $tendqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_performance_Tender x, hr_performance_review y WHERE y.id=$id AND y.unique_id = x.unique_id");

                           

                           while($retend=mysqli_fetch_object($tendqry)) {   ?>



 <div id="appendthree" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="Tender_traits">Tender</label>

                                        <select name="Tender_traits[]" id="Tender_traits" class="form-control">

                                       

                                            <?php echo '<option value="'. $retend->Tender_traits .'">'. $retend->Tender_traits .'</option> '; ?>

                                           

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_tend_rating">Ratings</label>

                                        <select name="appraise_tend_rating[]" id="appraise_tend_rating" class="form-control" >

                                       <?php echo '<option value="'. $retend->appraise_tend_rating .'">'. $retend->appraise_tend_rating .'</option> '; ?>

                                         

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_tend_comments">Comments</label>

                                

                                <textarea name="appraise_tend_comments[]" id="appraise_tend_comments"  class="form-control" rows="2" placeholder="Comments" autocomplete="off"> <?php echo $retend ->appraise_tend_comments; ?></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_tend">Ratings</label>

                                    <select name="appraiser_ratings_tend[]" id="appraiser_ratings_tend" class="form-control" >



                                      <?php echo '<option value="'. $retend->appraiser_ratings_tend .'">'. $retend->appraiser_ratings_tend .'</option> '; ?>





                                       

                                           <?php if ((isset($_GET['id'])) && ($_SESSION['ERP_SESS_ID'] !='1')) {  ?>  

                                            <option value="">--Select--</option>

                                            

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_tend">Comments</label>

                      

                                 <textarea name="appraiser_comments_tend[]" id="appraiser_comments_tend" class="form-control" rows="2" placeholder="Comments" <?php if ($_SESSION['ERP_SESS_ID'] =='1') { echo "readonly";} ?> autocomplete="off"><?php echo $retend ->appraiser_comments_tend; ?></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_tend">Ratings</label>

                                    <select name="reviewer_ratings_tend[]" id="reviewer_ratings_tend" class="form-control" >

                                       

                                       <?php echo '<option value="'. $retend->reviewer_ratings_tend .'">'. $retend->reviewer_ratings_tend .'</option> '; ?>

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>   

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_tend">Comments</label>

                      

                                    <textarea name="reviewer_comments_tend[]" id="reviewer_comments_tend" class="form-control" rows="2" placeholder="Comments" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> autocomplete="off"><?php echo $retend ->reviewer_comments_tend; ?></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                                 

                      </div>

                       <?php  } } ?>

                  </div>

              <?php } ?>







                      <?php //Purchase field



                            if(isset($_GET['id']))

                            {

                               $val = $result->dept_name;

                            }

                            else

                            {

                             

                                $val = $resu->dept_name ;



                            }



                            if ($val == 'Purchase')

                            {



                        ?>



               <div class="input_fields_wrapfour" >

                 <?php if(!isset($_GET['id'])) { ?>

                         <div class="col-lg-12" style="border: 2px dashed darkgrey;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="Purchase_traits">Purchase</label>

                                        <select name="Purchase_traits[]" id="Purchase_traits" class="form-control">

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option title="Negotiation with Suplliers & Transporters regarding price, Time & etc" value="Negotiation">Negotiation</option>

                                            <option title="Maintaing good relationship with Suplliers & Vendors." value="Relations">Relations</option>

                                            <option title="Knowledge about Commercial Law & updated technology." value="Legal & Technical Knowledge">Legal & Technical Knowledge</option>

                                            <option title="Producing good results without costing a lot of money." value="Cost Effectiveness">Cost Effectiveness</option>

                                            

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            <div class="col-lg-4">

                            <div class="form-group">

                               <button class="btn btn-primary btn-xs addfour_field_button">+</button>



                            </div>



                          </div>

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_purc_rating">Ratings</label>

                                        <select name="appraise_purc_rating[]" id="appraise_purc_rating" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_purc_comments">Comments</label>

                                

                                <textarea name="appraise_purc_comments[]" id="appraise_purc_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_purc">Ratings</label>

                                    <select name="appraiser_ratings_purc[]" id="appraiser_ratings_purc" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <?php if (isset($_GET['id'])) {  ?>  

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_purc">Comments</label>

                      

                                 <textarea name="appraiser_comments_purc[]" id="appraiser_comments_purc" class="form-control" rows="2" placeholder="Comments" <?php if (!isset($_GET['id'])) { echo "readonly";} ?> autocomplete="off"></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_purc">Ratings</label>

                                    <select name="reviewer_ratings_purc[]" id="reviewer_ratings_purc" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>    

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_purc">Comments</label>

                      

                                    <textarea name="reviewer_comments_purc[]" id="reviewer_comments_purc" class="form-control" rows="2" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                  <?php } ?>



                  <?php 

                            if (isset($_GET['id'])) {

                                $ftcqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_performance_Purchase x, hr_performance_review y WHERE y.id=$id AND y.unique_id = x.unique_id");

                           

                           while($req=mysqli_fetch_object($ftcqry)) {   ?>



<div id="appendfour" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="Purchase_traits">Purchase</label>

                                        <select name="Purchase_traits[]" id="Purchase_traits" class="form-control">

                                       

                                        <?php echo '<option value="'. $req->Purchase_traits .'">'. $req->Purchase_traits .'</option> '; ?>

                                         

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_purc_rating">Ratings</label>

                                        <select name="appraise_purc_rating[]" id="appraise_purc_rating" class="form-control" >

                                       

                                          <?php echo '<option value="'. $req->appraise_purc_rating .'">'. $req->appraise_purc_rating .'</option> '; ?>  

                  

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_purc_comments">Comments</label>

                                

                                <textarea name="appraise_purc_comments[]" id="appraise_purc_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $req ->appraise_purc_comments; ?></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_purc">Ratings</label>

                                    <select name="appraiser_ratings_purc[]" id="appraiser_ratings_purc" class="form-control" >



                                      <?php echo '<option value="'. $req->appraiser_ratings_purc .'">'. $req->appraiser_ratings_purc .'</option> '; ?>

                                       

                                             <?php if ((isset($_GET['id'])) && ($_SESSION['ERP_SESS_ID'] !='1')) {  ?>

                                            <option value="">--Select--</option>

                                             

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_purc">Comments</label>

                      

                                 <textarea name="appraiser_comments_purc[]" id="appraiser_comments_purc" class="form-control" rows="2" placeholder="Comments" <?php if ($_SESSION['ERP_SESS_ID'] =='1') { echo "readonly";} ?> autocomplete="off"><?php echo $req ->appraiser_comments_purc; ?></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_purc">Ratings</label>

                                    <select name="reviewer_ratings_purc[]" id="reviewer_ratings_purc" class="form-control" >



                                      <?php echo '<option value="'. $req->reviewer_ratings_purc .'">'. $req->reviewer_ratings_purc .'</option> '; ?>

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>    

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_purc">Comments</label>

                      

                                    <textarea name="reviewer_comments_purc[]" id="reviewer_comments_purc" class="form-control" rows="2" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> placeholder="Comments" autocomplete="off"><?php echo $req ->reviewer_comments_purc; ?></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                       <?php  } } ?>

                  </div>

              <?php } ?>







              <?php //Commercial field

                            if(isset($_GET['id']))

                            {

                               $val = $result->dept_name;

                            }

                            else

                            {

                             

                                $val = $resu->dept_name ;



                            }



                            if ($val == 'Commercial')

                            {



                        ?>



              <div class="input_fields_wrapfive" >

                 <?php if(!isset($_GET['id'])) { ?>

                         <div class="col-lg-12" style="border: 2px dashed darkgrey;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="Commercial_traits">Commercial</label>

                                        <select name="Commercial_traits[]" id="Commercial_traits" class="form-control">

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option title="Negotiation with vendors & maintaining good relationship with them" value="Negotiation & Relationship Managemen">Negotiation & Relationship Managemen</option>

                                            <option title="Knowledge about Commercial Law, Taxes & updated technology Accounting concepts." value="Knowledge on Commercial Law & Accounting">Knowledge on Commercial Law & Accounting</option>

                                            <option title="producing good results without costing a lot of money " value="Cost Effectiveness">Cost Effectiveness</option>

                                            

                                            

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            <div class="col-lg-4">

                            <div class="form-group">

                               <button class="btn btn-primary btn-xs addfive_field_button">+</button>



                            </div>



                          </div>

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_comm_rating">Ratings</label>

                                        <select name="appraise_comm_rating[]" id="appraise_comm_rating" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_comm_comments">Comments</label>

                                

                                <textarea name="appraise_comm_comments[]" id="appraise_comm_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_comm">Ratings</label>

                                    <select name="appraiser_ratings_comm[]" id="appraiser_ratings_comm" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <?php if (isset($_GET['id'])) {  ?>  

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_comm">Comments</label>

                      

                                 <textarea name="appraiser_comments_comm[]" id="appraiser_comments_comm" <?php if (!isset($_GET['id'])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments"  autocomplete="off"></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_comm">Ratings</label>

                                    <select name="reviewer_ratings_comm[]" id="reviewer_ratings_comm" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>    

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_comm">Comments</label>

                      

                                    <textarea name="reviewer_comments_comm[]" id="reviewer_comments_comm" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                  <?php } ?>



                  <?php 

                            if (isset($_GET['id'])) {

                                $comqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_performance_Commercial x, hr_performance_review y WHERE y.id=$id AND y.unique_id = x.unique_id");

                           

                           while($recom=mysqli_fetch_object($comqry)) {   ?>





<div id="appendfive" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="Commercial_traits">Commercial</label>

                                        <select name="Commercial_traits[]" id="Commercial_traits" class="form-control">

                                       <?php echo '<option value="'. $recom->Commercial_traits .'">'. $recom->Commercial_traits .'</option> '; ?>

                                            

                                          

                                            

                                            

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_comm_rating">Ratings</label>

                                        <select name="appraise_comm_rating[]" id="appraise_comm_rating" class="form-control" >

                                     <?php echo '<option value="'. $recom->appraise_comm_rating .'">'. $recom->appraise_comm_rating .'</option> '; ?>  

                                            

                           

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_comm_comments">Comments</label>

                                

                                <textarea name="appraise_comm_comments[]" id="appraise_comm_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $recom ->appraise_comm_comments; ?></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_comm">Ratings</label>

                                    <select name="appraiser_ratings_comm[]" id="appraiser_ratings_comm" class="form-control" >



                                       <?php echo '<option value="'. $recom->appraiser_ratings_comm .'">'. $recom->appraiser_ratings_comm .'</option> '; ?> 

                                       

                                             <?php if ((isset($_GET['id'])) && ($_SESSION['ERP_SESS_ID'] !='1')) {  ?>

                                            <option value="">--Select--</option>

                                           

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_comm">Comments</label>

                      

                                 <textarea name="appraiser_comments_comm[]" id="appraiser_comments_comm" <?php if ($_SESSION['ERP_SESS_ID'] =='1') { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments"  autocomplete="off"><?php echo $recom ->appraiser_comments_comm; ?></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_comm">Ratings</label>

                                    <select name="reviewer_ratings_comm[]" id="reviewer_ratings_comm" class="form-control" >



                                      <?php echo '<option value="'. $recom->reviewer_ratings_comm .'">'. $recom->reviewer_ratings_comm .'</option> '; ?>

                                         

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>    

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_comm">Comments</label>

                      

                                    <textarea name="reviewer_comments_comm[]" id="reviewer_comments_comm" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $recom ->reviewer_comments_comm; ?></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                       <?php  } } ?>

                  </div>



              <?php } ?>





              <?php //Maintenance field

                            if(isset($_GET['id']))

                            {

                               $val = $result->dept_name;

                            }

                            else

                            {

                             

                                $val = $resu->dept_name ;



                            }



                            if ($val == 'Maintenance')

                            {



                            ?>

              <div class="input_fields_wrapsix" >

                 <?php if(!isset($_GET['id'])) { ?>

                         <div class="col-lg-12" style="border: 2px dashed darkgrey;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="maint_traits">Maintenance</label>

                                        <select name="maint_traits[]" id="maint_traits" class="form-control">

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option title="Immediate response to the complain lodged & taken action to completer the Maintenance as soon as possible." value="Timely & Quick Response">Timely & Quick Response</option>

                                            <option title="Complete all maintenace acccording to complains with low costing." value="Cost Effectiveness">Cost Effectiveness</option>

                                           

                                            

                                            

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            <div class="col-lg-4">

                            <div class="form-group">

                               <button class="btn btn-primary btn-xs addsix_field_button">+</button>



                            </div>



                          </div>

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_maint_rating">Ratings</label>

                                        <select name="appraise_maint_rating[]" id="appraise_maint_rating" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_maint_comments">Comments</label>

                                

                                <textarea name="appraise_maint_comments[]" id="appraise_maint_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_maint">Ratings</label>

                                    <select name="appraiser_ratings_maint[]" id="appraiser_ratings_maint" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <?php if (isset($_GET['id'])) {  ?>  

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_maint">Comments</label>

                      

                                 <textarea name="appraiser_comments_maint[]" id="appraiser_comments_maint" <?php if (!isset($_GET['id'])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_maint">Ratings</label>

                                    <select name="reviewer_ratings_maint[]" id="reviewer_ratings_maint" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>   

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_maint">Comments</label>

                      

                                    <textarea name="reviewer_comments_maint[]" id="reviewer_comments_maint" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>



                  <?php } ?>



                  <?php 

                            if (isset($_GET['id'])) {

                                $mntqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_performance_Maintenance x, hr_performance_review y WHERE y.id=$id AND y.unique_id = x.unique_id");

                           

                           while($remnt=mysqli_fetch_object($mntqry)) {   ?>







<div id="appendsix" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="maint_traits">Maintenance</label>

                                        <select name="maint_traits[]" id="maint_traits" class="form-control">

                                       

                                            <?php echo '<option value="'. $remnt->maint_traits .'">'. $remnt->maint_traits .'</option> '; ?> 

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_maint_rating">Ratings</label>

                                        <select name="appraise_maint_rating[]" id="appraise_maint_rating" class="form-control" >

                                       

                                          <?php echo '<option value="'. $remnt->appraise_maint_rating .'">'. $remnt->appraise_maint_rating .'</option> '; ?>  

                                          

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_maint_comments">Comments</label>

                                

                                <textarea name="appraise_maint_comments[]" id="appraise_maint_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $remnt ->appraise_maint_comments; ?></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_maint">Ratings</label>

                                    <select name="appraiser_ratings_maint[]" id="appraiser_ratings_maint" class="form-control" >



                                      <?php echo '<option value="'. $remnt->appraiser_ratings_maint .'">'. $remnt->appraiser_ratings_maint .'</option> '; ?> 

                                       

                                           <?php if ((isset($_GET['id'])) && ($_SESSION['ERP_SESS_ID'] !='1')) {  ?>   

                                            <option value="">--Select--</option>

                                             

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_maint">Comments</label>

                      

                                 <textarea name="appraiser_comments_maint[]" id="appraiser_comments_maint" <?php if ($_SESSION['ERP_SESS_ID'] =='1') { echo "readonly";} ?>  class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $remnt ->appraiser_comments_maint; ?></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_maint">Ratings</label>

                                    <select name="reviewer_ratings_maint[]" id="reviewer_ratings_maint" class="form-control" >



                                      <?php echo '<option value="'. $remnt->reviewer_ratings_maint .'">'. $remnt->reviewer_ratings_maint .'</option> '; ?>

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>   

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_maint">Comments</label>

                      

                                    <textarea name="reviewer_comments_maint[]" id="reviewer_comments_maint" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $remnt ->reviewer_comments_maint; ?></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                      <?php  } } ?>

                  </div>





<?php } ?>







                            <?php //Project field

                            if(isset($_GET['id']))

                            {

                               $val = $result->dept_name;

                            }

                            else

                            {

                             

                                $val = $resu->dept_name ;



                            }

                            if ($val == 'Project')

                            {



                            ?>

<div class="input_fields_wrapseven" >

     <?php if(!isset($_GET['id'])) { ?>

                         <div class="col-lg-12" style="border: 2px dashed darkgrey;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="Project_traits">Project</label>

                                        <select name="Project_traits[]" id="Project_traits" class="form-control">

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option title="Completion of target within the due duration." value="Timely Execution">Timely Execution</option>

                                            <option title="Maintening good relationship with Vendors." value="Vendor Management">Vendor Management</option>

                                            <option title="Relationship with cliends Before & after Execution of Projects." value="Relations">Relations</option>

                                            <option title="Good Quality of the Project should be maintained." value="Project Execution Quality">Project Execution Quality</option>

                                           

                                            

                                            

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            <div class="col-lg-4">

                            <div class="form-group">

                               <button class="btn btn-primary btn-xs addseven_field_button">+</button>



                            </div>



                          </div>

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_proj_rating">Ratings</label>

                                        <select name="appraise_proj_rating[]" id="appraise_proj_rating" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_proj_comments">Comments</label>

                                

                                <textarea name="appraise_proj_comments[]" id="appraise_proj_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_proj">Ratings</label>

                                    <select name="appraiser_ratings_proj[]" id="appraiser_ratings_proj" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <?php if (isset($_GET['id'])) {  ?>  

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_proj">Comments</label>

                      

                                 <textarea name="appraiser_comments_proj[]" id="appraiser_comments_proj" <?php if (!isset($_GET['id'])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_proj">Ratings</label>

                                    <select name="reviewer_ratings_proj[]" id="reviewer_ratings_proj" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>    

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_proj">Comments</label>

                      

                                    <textarea name="reviewer_comments_proj[]" id="reviewer_comments_proj" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                  <?php } ?>





                  <?php 

                            if (isset($_GET['id'])) {

                                $proqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_performance_Project x, hr_performance_review y WHERE y.id=$id AND y.unique_id = x.unique_id");

                           

                           while($repro=mysqli_fetch_object($proqry)) {   ?>







<div id="appendseven" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="Project_traits">Project</label>

                                        <select name="Project_traits[]" id="Project_traits" class="form-control">

                                        <?php echo '<option value="'. $repro->Project_traits .'">'. $repro->Project_traits .'</option> '; ?>

                                            

                                          

                                            

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_proj_rating">Ratings</label>

                                        <select name="appraise_proj_rating[]" id="appraise_proj_rating" class="form-control" >

                                       <?php echo '<option value="'. $repro->appraise_proj_rating .'">'. $repro->appraise_proj_rating .'</option> '; ?>

              

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_proj_comments">Comments</label>

                                

                                <textarea name="appraise_proj_comments[]" id="appraise_proj_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $repro ->appraise_proj_comments; ?></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_proj">Ratings</label>

                                    <select name="appraiser_ratings_proj[]" id="appraiser_ratings_proj" class="form-control" >



                                      <?php echo '<option value="'. $repro->appraiser_ratings_proj .'">'. $repro->appraiser_ratings_proj .'</option> '; ?>



                                      <?php if ((isset($_GET['id'])) && ($_SESSION['ERP_SESS_ID'] !='1')) {  ?> 

                                       

                                            

                                            <option value="">--Select--</option>  

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_proj">Comments</label>

                      

                                 <textarea name="appraiser_comments_proj[]" id="appraiser_comments_proj" <?php if ($_SESSION['ERP_SESS_ID'] =='1') { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $repro ->appraiser_comments_proj; ?></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_proj">Ratings</label>

                                    <select name="reviewer_ratings_proj[]" id="reviewer_ratings_proj" class="form-control" >



                                      <?php echo '<option value="'. $repro->reviewer_ratings_proj .'">'. $repro->reviewer_ratings_proj .'</option> '; ?>

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>    

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_proj">Comments</label>

                      

                                    <textarea name="reviewer_comments_proj[]" id="reviewer_comments_proj" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $repro ->reviewer_comments_proj; ?></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          









                      </div>

                      <?php  } } ?>

                  </div>

                  <?php } ?>









                  <?php //R&D field

                            if(isset($_GET['id']))

                            {

                               $val = $result->dept_name;

                            }

                            else

                            {

                             

                                $val = $resu->dept_name ;



                            }

                            if ($val == 'R&D')

                            {



                            ?>

                  <div class="input_fields_wrapeight" >

                     <?php if(!isset($_GET['id'])) { ?>

                         <div class="col-lg-12" style="border: 2px dashed darkgrey;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="research_traits">R&D</label>

                                        <select name="research_traits[]" id="research_traits" class="form-control">

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option title="Ability of an individual to provide an original solution by using various tools and techniques." value="Innovative">Innovative</option>

                                            <option title="Completion of the Project within the Due time." value="Timely Completion">Timely Completion</option>

                                           

                                           

                                            

                                            

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            <div class="col-lg-4">

                            <div class="form-group">

                               <button class="btn btn-primary btn-xs addeight_field_button">+</button>



                            </div>



                          </div>

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_reas_rating">Ratings</label>

                                        <select name="appraise_reas_rating[]" id="appraise_reas_rating" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_reas_comments">Comments</label>

                                

                                <textarea name="appraise_reas_comments[]" id="appraise_reas_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_reas">Ratings</label>

                                    <select name="appraiser_ratings_reas[]" id="appraiser_ratings_reas" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <?php if (isset($_GET['id'])) {  ?>  

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_reas">Comments</label>

                      

                                 <textarea name="appraiser_comments_reas[]" id="appraiser_comments_reas" <?php if (!isset($_GET['id'])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_reas">Ratings</label>

                                    <select name="reviewer_ratings_reas[]" id="reviewer_ratings_reas" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>   

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_reas">Comments</label>

                      

                                    <textarea name="reviewer_comments_reas[]" id="reviewer_comments_reas" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                  <?php } ?>



                  <?php 

                            if (isset($_GET['id'])) {

                                $resqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_performance_research x, hr_performance_review y WHERE y.id=$id AND y.unique_id = x.unique_id");

                           

                           while($rnd=mysqli_fetch_object($resqry)) {   ?>





<div id="appendeight" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="research_traits">R&D</label>

                                        <select name="research_traits[]" id="research_traits" class="form-control">



                                          <?php echo '<option value="'. $rnd->research_traits .'">'. $rnd->research_traits .'</option> '; ?>

                                       

                                

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_reas_rating">Ratings</label>

                                        <select name="appraise_reas_rating[]" id="appraise_reas_rating" class="form-control" >

                                       

                                           <?php echo '<option value="'. $rnd->appraise_reas_rating .'">'. $rnd->appraise_reas_rating .'</option> '; ?> 

                     

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_reas_comments">Comments</label>

                                

                                <textarea name="appraise_reas_comments[]" id="appraise_reas_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $rnd ->appraise_reas_comments; ?></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_reas">Ratings</label>

                                    <select name="appraiser_ratings_reas[]" id="appraiser_ratings_reas" class="form-control" >



                                      <?php echo '<option value="'. $rnd->appraiser_ratings_reas .'">'. $rnd->appraiser_ratings_reas .'</option> '; ?>

                                       



                                       <?php if ((isset($_GET['id'])) && ($_SESSION['ERP_SESS_ID'] !='1')) {  ?> 

                                            

                                            <option value="">--Select--</option>  

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_reas">Comments</label>

                      

                                 <textarea name="appraiser_comments_reas[]" id="appraiser_comments_reas" <?php if ($_SESSION['ERP_SESS_ID'] =='1') { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $rnd ->appraiser_comments_reas; ?></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_reas">Ratings</label>

                                    <select name="reviewer_ratings_reas[]" id="reviewer_ratings_reas" class="form-control" >

                                      <?php echo '<option value="'. $rnd->reviewer_ratings_reas .'">'. $rnd->reviewer_ratings_reas .'</option> '; ?>

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>   

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_reas">Comments</label>

                      

                                    <textarea name="reviewer_comments_reas[]" id="reviewer_comments_reas" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $rnd ->reviewer_comments_reas; ?></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                      <?php  } } ?>



                  </div>

              <?php } ?>



              <?php //Finance

                          if(isset($_GET['id']))

                            {

                               $val = $result->dept_name;

                            }

                            else

                            {

                             

                                $val = $resu->dept_name ;



                            }

                            if ($val == 'Finance')

                            {



                            ?>



              <div class="input_fields_wrapnine" >

                 <?php if(!isset($_GET['id'])) { ?>

                         <div class="col-lg-12" style="border: 2px dashed darkgrey;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="Finance_traits">Finance</label>

                                        <select name="Finance_traits[]" id="Finance_traits" class="form-control">

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option title="The facts & Figures should be maintained without any Mistakes." value="Accuracy">Accuracy</option>

                                            <option title="Complete idea about various taxation & laws related to Finance." value="Kinowledge of Accountin & Law">Kinowledge of Accountin & Law</option>

                                           

                                           

                                            

                                            

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            <div class="col-lg-4">

                            <div class="form-group">

                               <button class="btn btn-primary btn-xs addnine_field_button">+</button>



                            </div>



                          </div>

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_finac_rating">Ratings</label>

                                        <select name="appraise_finac_rating[]" id="appraise_finac_rating" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_finac_comments">Comments</label>

                                

                                <textarea name="appraise_finac_comments[]" id="appraise_finac_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_finac">Ratings</label>

                                    <select name="appraiser_ratings_finac[]" id="appraiser_ratings_finac" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <?php if (isset($_GET['id'])) {  ?>  

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_finac">Comments</label>

                      

                                 <textarea name="appraiser_comments_finac[]" id="appraiser_comments_finac" <?php if (!isset($_GET['id'])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_finac">Ratings</label>

                                    <select name="reviewer_ratings_finac[]" id="reviewer_ratings_finac" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>    

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_finac">Comments</label>

                      

                                    <textarea name="reviewer_comments_finac[]" id="reviewer_comments_finac" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                  <?php } ?>





                  <?php 

                            if (isset($_GET['id'])) {

                                $finqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_performance_Finance x, hr_performance_review y WHERE y.id=$id AND y.unique_id = x.unique_id");

                           

                           while($finq=mysqli_fetch_object($finqry)) {   ?>







<div id="appendnine" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="Finance_traits">Finance</label>

                                        <select name="Finance_traits[]" id="Finance_traits" class="form-control">

                                           <?php echo '<option value="'. $finq->Finance_traits .'">'. $finq->Finance_traits .'</option> '; ?>



                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                           

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_finac_rating">Ratings</label>

                                        <select name="appraise_finac_rating[]" id="appraise_finac_rating" class="form-control" >

                                       <?php echo '<option value="'. $finq->appraise_finac_rating .'">'. $finq->appraise_finac_rating .'</option> '; ?>

                                  

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_finac_comments">Comments</label>

                                

                                <textarea name="appraise_finac_comments[]" id="appraise_finac_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_finac">Ratings</label>

                                    <select name="appraiser_ratings_finac[]" id="appraiser_ratings_finac" class="form-control" >



                                     <?php echo '<option value="'. $finq->appraiser_ratings_finac .'">'. $finq->appraiser_ratings_finac .'</option> '; ?>



                                          <?php if ((isset($_GET['id'])) && ($_SESSION['ERP_SESS_ID'] !='1')) {  ?>   

                                            <option value="">--Select--</option>

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_finac">Comments</label>

                      

                                 <textarea name="appraiser_comments_finac[]" id="appraiser_comments_finac" <?php if (!isset($_GET['id'])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php if ($_SESSION['ERP_SESS_ID'] =='1') { echo "readonly";} ?></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_finac">Ratings</label>

                                    <select name="reviewer_ratings_finac[]" id="reviewer_ratings_finac" class="form-control" >

                                      <?php echo '<option value="'. $finq->reviewer_ratings_finac .'">'. $finq->reviewer_ratings_finac .'</option> '; ?>

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>    

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_finac">Comments</label>

                      

                                    <textarea name="reviewer_comments_finac[]" id="reviewer_comments_finac" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>



                        <?php  } } ?>

                  </div>

              <?php  } ?>





               <?php //Management field

                            if(isset($_GET['id']))

                            {

                               $val = $result->dept_name;

                            }

                            else

                            {

                             

                                $val = $resu->dept_name ;



                            }



                            if ($val == 'Management')

                            {



                            ?>



               <div class="input_fields_wrapten" >

                 <?php if(!isset($_GET['id'])) { ?>

                         <div class="col-lg-12" style="border: 2px dashed darkgrey;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="mangmnt_traits">Management</label>

                                        <select name="mangmnt_traits[]" id="mangmnt_traits" class="form-control">

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option title="Know the requirements of the company & acction needed for improvement of the company." value="Understandings of The Company">Understandings of The Company</option>

                                            <option title="Work with Low cost & Miximization of Profit." value="Economies">Economies</option>

                                             <option title="To know & other depts viewpoints & requirements." value="Leadership Quality & Empathy">Leadership Quality & Empathy</option>

                                           

                                           

                                            

                                            

                                            

                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            <div class="col-lg-4">

                            <div class="form-group">

                               <button class="btn btn-primary btn-xs addten_field_button">+</button>



                            </div>



                          </div>

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_mangmnt_rating">Ratings</label>

                                        <select name="appraise_mangmnt_rating[]" id="appraise_mangmnt_rating" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_mangmnt_comments">Comments</label>

                                

                                <textarea name="appraise_mangmnt_comments[]" id="appraise_mangmnt_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_mangmnt">Ratings</label>

                                    <select name="appraiser_ratings_mangmnt[]" id="appraiser_ratings_mangmnt" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                            <?php if (isset($_GET['id'])) {  ?>  

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_mangmnt">Comments</label>

                      

                                 <textarea name="appraiser_comments_mangmnt[]" id="appraiser_comments_mangmnt" <?php if (!isset($_GET['id'])) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_mangmnt">Ratings</label>

                                    <select name="reviewer_ratings_mangmnt[]" id="reviewer_ratings_mangmnt" class="form-control" >

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>    

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_mangmnt">Comments</label>

                      

                                    <textarea name="reviewer_comments_mangmnt[]" id="reviewer_comments_mangmnt" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                  <?php } ?>



                  <?php 

                            if (isset($_GET['id'])) {

                                $mngqry=mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_performance_Management x, hr_performance_review y WHERE y.id=$id AND y.unique_id = x.unique_id");

                           

                           while($remng=mysqli_fetch_object($mngqry)) {   ?>





<div id="appendten" class="col-lg-12" style="border: 2px dashed darkgrey;margin-top:20px;">

                           

                            <div class="col-lg-12" style="padding-top: 20px;">

                              <div class="col-lg-4">

                                <div class="form-group">

                                    <label for="mangmnt_traits">Management</label>

                                        <select name="mangmnt_traits[]" id="mangmnt_traits" class="form-control">

                                          <?php echo '<option value="'. $remng->mangmnt_traits .'">'. $remng->mangmnt_traits .'</option> '; ?>



                                        </select> 

                                </div>

                               

                            

                            </div>

                             <div class="col-lg-2">

                                <div class="form-group">

                                    

                                </div>

                            </div>

                            

                        </div>



                            <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraisee</b>



                                <div class="col-lg-12">



                                  <div class="col-lg-6">

                                    <div class="form-group">

                                       <label for="appraise_mangmnt_rating">Ratings</label>

                                        <select name="appraise_mangmnt_rating[]" id="appraise_mangmnt_rating" class="form-control" >

                                       

                                           <?php echo '<option value="'. $remng->appraise_mangmnt_rating .'">'. $remng->appraise_mangmnt_rating .'</option> '; ?> 

                                

                                            

                                        </select> 

                                    </div> 

                                  </div>

                                 <div class="col-lg-6">

                                     <div class="form-group">

                                <label for="appraise_mangmnt_comments">Comments</label>

                                

                                <textarea name="appraise_mangmnt_comments[]" id="appraise_mangmnt_comments" class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $remng ->appraise_mangmnt_comments; ?></textarea>

                                  

                        

                    

                                   </div>

                                   </div>

                                 </div>

                             </div>

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Appraiser</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="appraiser_ratings_mangmnt">Ratings</label>

                                    <select name="appraiser_ratings_mangmnt[]" id="appraiser_ratings_mangmnt" class="form-control" >



                                      <?php echo '<option value="'. $remng->appraiser_ratings_mangmnt .'">'. $remng->appraiser_ratings_mangmnt .'</option> '; ?>





                                       <?php if ((isset($_GET['id'])) && ($_SESSION['ERP_SESS_ID'] !='1')) {  ?> 

                                       

                                            

                                            <option value="">--Select--</option>

                                             

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                             <div class="form-group">

                                 <label for="appraiser_comments_mangmnt">Comments</label>

                      

                                 <textarea name="appraiser_comments_mangmnt[]" id="appraiser_comments_mangmnt" <?php if ($_SESSION['ERP_SESS_ID'] =='1') { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $remng ->appraiser_comments_mangmnt; ?></textarea>

                        

                        

                    

                              </div>

                           </div>

                            </div>

                          </div>

                           

                          <div class="col-lg-4"  style="text-align:center;text-decoration: underline;"><b>Reviewer</b>



                                  <div class="col-lg-12">



                                <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="reviewer_ratings_mangmnt">Ratings</label>

                                    <select name="reviewer_ratings_mangmnt[]" id="reviewer_ratings_mangmnt" class="form-control" >



                                      <?php echo '<option value="'. $remng->reviewer_ratings_mangmnt .'">'. $remng->reviewer_ratings_mangmnt .'</option> '; ?>

                                       

                                            

                                            <option value="">--Select--</option>

                                             <?php if($_SESSION['ERP_SESS_ID']=='1') { ?>    

                                            <option value="1">1</option>

                                            <option value="2">2</option>

                                            <option value="3">3</option>

                                            <option value="4">4</option>

                                            <option value="5">5</option>

                                            <option value="6">6</option>

                                            <option value="7">7</option>

                                            <option value="8">8</option>

                                            <option value="9">9</option>

                                            <option value="10">10</option>

                                    <?php } ?>

                                            

                                        </select> 

                               </div> 

                           </div>

                           <div class="col-lg-6">

                                <div class="form-group">

                                  <label for="reviewer_comments_mangmnt">Comments</label>

                      

                                    <textarea name="reviewer_comments_mangmnt[]" id="reviewer_comments_mangmnt" <?php if(!($_SESSION['ERP_SESS_ID']=='1')) { echo "readonly";} ?> class="form-control" rows="2" placeholder="Comments" autocomplete="off"><?php echo $remng ->reviewer_comments_mangmnt; ?></textarea>

                        

                        

                    

                                   </div>

                                  </div>

                              </div>

                           </div>

                          

                          

                           

                      </div>

                      <?php  } } ?>

                  </div>

              <?php } ?>



                         </fieldset>





                         <div class="col-lg-12" style="margin-top:20px;">

                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upperfrev"; } else { echo "perfrev" ;} ?>" id="perfrev"

                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">

                            </div>



                     </form>  



                     <p style="padding-top:20px;">&nbsp;</p>

					

					

							

				 <!-- //Body Ends Here -->    	

                </div>

                <!-- /.row -->

            </div>

            <!-- /#page-wrapper -->

        <?php require_once('../footer.php'); ?>

        </div>

        <!-- /#wrapper -->



       



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>



    </body>

</html>

