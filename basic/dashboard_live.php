<?php require_once('auth.php'); ?>
<?php require_once('config.php'); ?>

<?php 
function createTreeVw1($parent, $menu, $parentItemId, $getParentMenu, $numMenu, $numMenu1, $hasParent) {

    $html = "";

    if (isset($menu['parents'][$parent])) {

        foreach ($menu['parents'][$parent] as $itemId){

            if ($menu['items'][$itemId]->icon == ''){
                $icon = '';
            }

            else {
                $icon = '<i class="' . $menu['items'][$itemId]->icon . ' fa-fw"></i>';
            }

            if (isset($menu['parents'][$itemId])){                

                if($menu['items'][$itemId]->parent_id == 0 ){

                $hasParent = $menu['items'][$itemId]->id;              

                $getParentMenu   = 0;

                if($html != "" ){

                    $html.= '</div></div></div>';

                    $html.= '</div>';
                }                

            $html.=  '<div class="panel panel-default"><div class="panel-heading"><h4 class="panel-title">';

            $html.= '<a data-toggle="collapse" data-parent="#accordion" href="#' . $menu['items'][$itemId]->id . '" aria-expanded="true" class="fw-bolder text-decoration-none textsd text-uppercase">' . $menu['items'][$itemId]->menu_nme . '</a>';

            $html.= '</h4></div>';

            $html.= '<div id="' . $menu['items'][$itemId]->id . '" class="panel-collapse collapse in" aria-expanded="true"><div class="panel-body p-1">';

            $html.= '<div class="form-row">'; 
        }

        if(($menu['items'][$itemId]->parent_id != 0)){

            $parentItemId = $menu['items'][$itemId]->id;  

            if($arr6[$index6]['accType'] == '1' || $arr[$index]['accType'] == '1'){

                $class = "col-lg-3 col-md-3 col-sm-6 col-xs-12";
                $class1 =  "p-3";
                $class3 =  "card";
            }
            else{
                $class = "";
                $class1 =  "";
                $class3 =  "";
            }              

            if($getParentMenu==0 && $hasParent == $menu['items'][$itemId]->parent_id){   
                $html.=  '<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">';
                $html.= '<div class="file-sidebar mb-1">';             
                $html.= '<div class="card"><div class="card-body cbody p-3">';
                $html.= '<ul>';
            }
            else{
                $getParentMenu=1;
            }      

            if($getParentMenu==0){
                $numMenu = count($menu['parents'][$parentItemId]);
            }
            else if($getParentMenu==1){                     
                $numMenu1 = count($menu['parents'][$parentItemId]);
            }   

            if($getParentMenu==1 && $hasParent != $menu['items'][$itemId]->parent_id){
                $numMenu--;
            }             
        }

        if ($menu['items'][$itemId]->parent_id != 0){
            $html.= '<li class="'.$menu['items'][$itemId]->super_menu.'"><div class="btn btn-primarys"><a href="#" class="text-decoration-none text-white">' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . '</a></div></li>';
        }

        }

            else {                 

                if($numMenu1>0 && $menu['items'][$itemId]->parent_id == $parentItemId){
                    $getParentMenu=2;
                } 

                else if($numMenu>0 && $numMenu1==0 && $menu['items'][$itemId]->parent_id == $parentItemId){
                    $getParentMenu=1;
                }

                if($getParentMenu==0 && $menu['items'][$itemId]->parent_id != $parentItemId)
                {                    

                $numMenu =0; 

                $numMenu1 =0;

                

                $html.= '<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 '.$menu['items'][$itemId]->super_menu.'">';

                $html.= '<div class="file-sidebar mb-1">';             

                $html.= '<div class="card"><div class="card-body cbody p-3">';

                $html.= '<ul>'; 

            }           

              else if($getParentMenu==2 ){

                $numMenu1--;                

            } else{



                $numMenu--;

                if($numMenu==0){

                    $numMenu1 = 0;

                 }

            }            



                if($getParentMenu==2){

                    $class4="sub-child";

                    $class5="";

                }else{

                    $class4="";

                    $class5="btn-lightt";

                }

                $bgColor = "";

                

                $html.=  '<li class="'.$class4.' '.$menu['items'][$itemId]->super_menu.'"><div class="btn '.$class5.'"><a href="' . SITE_URL . '/basic/' . $menu['items'][$itemId]->menu_link . '" class="text-decoration-none btn-light">' . $icon . '' . $menu['items'][$itemId]->menu_nme . '</a></div></li>';



                if($numMenu == 0 && $numMenu1 != 0 && $menu['items'][$itemId]->parent_id == $parentItemId && $getParentMenu==2){

                       

                        

                    }               

                



                    else if($numMenu == 0){

                        $getParentMenu = 0;

                        $numMenu = 0;

                        $html.= '</ul>';

                        $html.= '</div></div>'; 

                        $html.= '</div></div>';

                    }

            }



            if (isset($menu['parents'][$itemId])) {

                $html.= createTreeVw1($itemId, $menu, $parentItemId, $getParentMenu, $numMenu, $numMenu1, $hasParent);                

            }

        }

    }



    $_SESSION['dashboard_menu'] = $html;

    return $html;

}



function createTreeView1($parent, $menu, $unserialize_mnu, $parentItemId, $getParentMenu, $numMenu, $numMenu1, $hasParent) {

    $html = "";



    if (isset($menu['parents'][$parent])){



        foreach ($menu['parents'][$parent] as $itemId){

            

            if ($menu['items'][$itemId]->icon == '') {

                $icon = '';

            }

            else {

                $icon = '<i class="fa-duotone ' . $menu['items'][$itemId]->icon . ' fa-fw"></i>';

            }



            if (isset($menu['parents'][$itemId])) {

                

                $index6 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));



                



                 if($menu['items'][$itemId]->parent_id == 0 && $index6>-1){



                    $hasParent = $menu['items'][$itemId]->id;



                    $getParentMenu   = 0;                   

                 

                    

                        

                    if($html != "" ){

                        $html.= '</div></div></div>';

                        $html.= '</div>';

                    }

                



            $html.=  '<div class="panel panel-default"><div class="panel-heading"><h4 class="panel-title">';



            $html.= '<a data-toggle="collapse" data-parent="#accordion" href="#' . $menu['items'][$itemId]->id . '" aria-expanded="true" class="fw-bolder text-decoration-none textsd text-uppercase">' . $menu['items'][$itemId]->menu_nme . '</a>';



            $html.= '</h4></div>';



            $html.= '<div id="' . $menu['items'][$itemId]->id . '" class="panel-collapse collapse in" aria-expanded="true"><div class="panel-body p-1">';



            $html.= '<div class="form-row">'; 



        }



        if($index6>-1){



            $class = "col-lg-3 col-md-3 col-sm-6 col-xs-12 ".$menu['items'][$itemId]->super_menu;

            $class1 =  "p-3";

            $class3 =  "card";



        } else{

            $class = "";

            $class1 =  "";

            $class3 =  "";



        }



        if($menu['items'][$itemId]->parent_id != 0){



            $parentItemId = $menu['items'][$itemId]->id; 



                 if($getParentMenu==0 && $hasParent == $menu['items'][$itemId]->parent_id){               



                    



                    

                    $html.= '<div class="'.$class.'">';

                    $html.= '<div class="file-sidebar mb-1">';             

                    $html.= '<div class="'.$class3.'"><div class="card-body cbody '.$class1.'">';

                    $html.= '<ul>'; 

                   

              }  else{

                $getParentMenu=1;

             }                 



                if($getParentMenu==0){

                    $numMenu = count($menu['parents'][$parentItemId]);

                } else if($getParentMenu==1){                     

                    $numMenu1 = count($menu['parents'][$parentItemId]);

                }



                if($getParentMenu==1 && $hasParent != $menu['items'][$itemId]->parent_id ){

                $numMenu--;

                }

            }







                if ($menu['items'][$itemId]->parent_id != 0 && $index6>-1) {

                    $html.= '<li class="'.$menu['items'][$itemId]->super_menu.'"><div class="btn btn-primarys"><a href="#" class="text-decoration-none text-white">' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . '</a></div></li>';

                }

                

                

            }

            else {

                

                $index7 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));



                if($numMenu1>0 && $menu['items'][$itemId]->parent_id == $parentItemId){

                    $getParentMenu=2;

                } 

                else if($numMenu>0 && $numMenu1==0 && $menu['items'][$itemId]->parent_id == $parentItemId){

                    $getParentMenu=1;

                }

                if($index7>-1){

                    

                    $class = "col-lg-3 col-md-3 col-sm-6 col-xs-12 ".$menu['items'][$itemId]->super_menu;

                    $class1 =  "p-3";

                    $class3 =  "card";

                } else{

                   $class = "";

                    $class1 =  "";

                    $class3 =  ""; 

                }



                if($getParentMenu==0 && $menu['items'][$itemId]->parent_id != $parentItemId){ 

                    $numMenu =0; 

                    $numMenu1 =0;                     

                    $html.= '<div class="'.$class.'">';

                    $html.= '<div class="file-sidebar mb-1">';             

                    $html.= '<div class="'.$class3.'"><div class="card-body cbody '.$class1.'">';

                    $html.= '<ul>'; 

                 } else if($getParentMenu==2 ){

                $numMenu1--;                

                } else{

                $numMenu--;

                if($numMenu==0){

                    $numMenu1 = 0;

                 }

            } 



                      



                if($getParentMenu==2){

                    $class4="sub-child";

                    $class5="";

                }else{

                    $class4="";

                    $class5="btn-lightt";

                }



                



                if ($index7>-1) {

                    $bgColor = "";

                    

                    $html.= '<li class="'.$class4.' '.$menu['items'][$itemId]->super_menu.'" ><div class="btn '.$class5.'"><a href="' . SITE_URL . '/basic/' . $menu['items'][$itemId]->menu_link . '" class="text-decoration-none btn-light">' . $icon . '' . $menu['items'][$itemId]->menu_nme . '</a></div></li>';  

                }

                



                if($numMenu == 0 && $numMenu1 != 0 && $menu['items'][$itemId]->parent_id == $parentItemId && $getParentMenu==2){

                       

                        

                    }               

                



                    else if($numMenu == 0){

                        $getParentMenu = 0;

                        $numMenu = 0;

                        $html.= '</ul>';

                        $html.= '</div></div>'; 

                        $html.= '</div></div>';

                    }

            }

            if (isset($menu['parents'][$itemId])) {

                $html.= createTreeView1($itemId, $menu, $unserialize_mnu, $parentItemId, $getParentMenu, $numMenu, $numMenu1, $hasParent);                

            }            

        }

    }

    $_SESSION['dashboard_menu'] = $html;

    return $html;

}



function createTreeView4($parent, $menu, $unserialize_mnu, $parentItemId, $getParentMenu, $numMenu, $numMenu1, $hasParent) {

    $html = "";     



    if (isset($menu['parents'][$parent])) {

        foreach ($menu['parents'][$parent] as $itemId) {

            

            if ($menu['items'][$itemId]->icon == '') {

                $icon = '';

            }

            else {

                $icon = '<i class="fa-duotone ' . $menu['items'][$itemId]->icon . ' fa-fw"></i>';

            }            



            if (isset($menu['parents'][$itemId])) {                            

               

                

                $index10 = array_search($menu['items'][$itemId]->id, array_column($unserialize_mnu, 'mnuID'));

                



                if($menu['items'][$itemId]->parent_id == 0 && $index10>-1){



               $hasParent = $menu['items'][$itemId]->id;

                                   

                $getParentMenu   = 0;                

                

                    

                if($html != "" ){ 

                    $html.= '</div></div></div>';

                    $html.= '</div>';

                }                



                $html.=  '<div class="panel panel-default"><div class="panel-heading"><h4 class="panel-title">';



                $html.= '<a data-toggle="collapse" data-parent="#accordion" href="#' . $menu['items'][$itemId]->id . '" aria-expanded="true" class="fw-bolder text-decoration-none textsd text-uppercase">' . $menu['items'][$itemId]->menu_nme . '</a>';



                $html.= '</h4></div>';



                $html.= '<div id="' . $menu['items'][$itemId]->id . '" class="panel-collapse collapse in" aria-expanded="true"><div class="panel-body p-1">';



                $html.= '<div class="form-row">'; 



            }



                if($menu['items'][$itemId]->parent_id != 0){  

                $parentItemId = $menu['items'][$itemId]->id;   



                if($index10>-1){



                    $class = "col-lg-3 col-md-3 col-sm-6 col-xs-12 ".$menu['items'][$itemId]->super_menu;

                    $class1 =  "p-3";

                    $class3 =  "card";



                } else{

                    $class = "";

                    $class1 =  "";

                    $class3 =  "";



                }          

                    if($getParentMenu==0 && $hasParent == $menu['items'][$itemId]->parent_id){ 





                    $html.= '<div class="'.$class.'">';

                    $html.= '<div class="file-sidebar mb-1">';             

                    $html.= '<div class="'.$class3.'"><div class="card-body cbody '.$class1.'">';

                    $html.= '<ul>'; 







                        



                        

                }

                else{

                $getParentMenu=1;



            }  



                if($getParentMenu==0){

                    $numMenu = count($menu['parents'][$parentItemId]);

                } else if($getParentMenu==1){                     

                    $numMenu1 = count($menu['parents'][$parentItemId]);

                } 



                if($getParentMenu==1 && $hasParent != $menu['items'][$itemId]->parent_id){

                $numMenu--;

                }

            }              

                

                

                if ($menu['items'][$itemId]->parent_id != 0 && $index10>-1) {

                $html.= '<li class="'.$menu['items'][$itemId]->super_menu.'"><div class="btn btn-primarys"><a href="#" class="text-decoration-none text-white">' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . '</a></div></li>';

                }

                               

                

            }

            else

            {



                

                $index11 = array_search($menu['items'][$itemId]->id, array_column($unserialize_mnu, 'mnuID'));



                



                if($numMenu1>0 && $menu['items'][$itemId]->parent_id == $parentItemId){

                    $getParentMenu=2;

                } 

                else if($numMenu>0 && $numMenu1==0 && $menu['items'][$itemId]->parent_id == $parentItemId){

                    $getParentMenu=1;

                }



                if($index11>-1){

                    


                    $class = "col-lg-3 col-md-3 col-sm-6 col-xs-12 ".$menu['items'][$itemId]->super_menu;

                    $class1 =  "p-3";

                    $class3 =  "card";



                } else{

                   $class = "";

                    $class1 =  "";

                    $class3 =  ""; 

                }



                 if($getParentMenu==0 && $menu['items'][$itemId]->parent_id != $parentItemId){                    

                  

                $numMenu =0; 

                $numMenu1 =0;

                $html.= '<div class="'.$class.'">';

                $html.= '<div class="file-sidebar mb-1">';             

                $html.= '<div class="'.$class3.'"><div class="card-body cbody '.$class1.'">';

                $html.= '<ul>';  

                 } else if($getParentMenu==2 ){

                $numMenu1--;                

            } else{



                $numMenu--;



                if($numMenu==0){

                    $numMenu1 = 0;

                 }

            }  



                

                  

                       

                    

                               

                

              



            if($getParentMenu==2){

                    $class4="sub-child";

                    $class5="";

                }else{

                    $class4="";

                    $class5="btn-lightt";

                }



            

                

                if ($index11>-1) {

                    $bgColor = "";

                    



                    $html.= '<li class="'.$class4.' '.$menu['items'][$itemId]->super_menu.'" ><div class="btn '.$class5.'"><a href="' . SITE_URL . '/basic/' . $menu['items'][$itemId]->menu_link . '" class="text-decoration-none btn-light">' . $icon . '' . $menu['items'][$itemId]->menu_nme . '</a></div></li>';                    

                }

                

                



                if($numMenu == 0 && $numMenu1 != 0 && $menu['items'][$itemId]->parent_id == $parentItemId && $getParentMenu==2){

                       

                        

                    }               

                



                    else if($numMenu == 0){               



               $numMenu = 0;

                    $getParentMenu = 0;

                    $html.= '</ul>';

                    $html.= '</div></div>'; 

                    $html.= '</div></div>';



                }              

                

            } 



            if (isset($menu['parents'][$itemId])) {                                  

                $html.= createTreeView4($itemId, $menu, $unserialize_mnu, $parentItemId, $getParentMenu, $numMenu, $numMenu1, $hasParent);                

            }            

        }

    }



    //$_SESSION['dashboard_menu'] = $html;

    return $html;

}?>

<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Live Dashboard : Suryam Group</title>

        <!-- Bootstrap Core CSS -->

        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- Timeline CSS -->

        <link href="css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->

        <link href="css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->

        <link href="css/morris.css" rel="stylesheet">

        <link href="css/dashboard_menu.css" rel="stylesheet">

        <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

        <![endif]-->

        <!-- jQuery -->

        <script src="js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="js/bootstrap.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js"></script>

        <link rel="shortcut icon" href="project/panel/images/favicon.png" />

        <!--Clock-->

        <script src="js/clock.js" type="text/javascript"></script>

        <!--//Clock-->

        <script>
            $(document).ready(function() { 
                startclock ();

                $('.form-row').isotope({
                    itemSelector: '.form-row>div.col-lg-3',              
                }); 
                
                // filter items on button click
                   
                   

                    $('.btn-showcase').on( 'click', 'button', function() {
                       
                       
                     var filterValue = $(this).attr('data-filter');
                     $('.form-row ul').isotope({ filter: filterValue });
                     $('.form-row').isotope({ filter: filterValue });
                     
                     $('.btn-showcase button').removeClass('btn-primary');                     
                     $(this).addClass('btn-primary');
                   });

                <?php
                   if(isset($_GET['filter'])){
                    ?>
                    
                    var w = <?php echo $_GET['filter'];?>;
                    $('.form-row ul').isotope({ filter: '.'+w });
                     $('.form-row').isotope({ filter: '.'+w });
                     
                     $('.btn-showcase button').removeClass('btn-primary');                     
                     $("button[data-filter='." + w +"']").addClass('btn-primary');                                          
                     
                  <?php }?>
                        });
        </script>
        
        
        
    </head>

    <body>

      <div id="wrapper">

        <!-- Navigation -->

        <nav class="navbar navbar-inverse" role="navigation" >

         <?php require_once('header.php'); // include Header Portion ?>         

        </nav>         

         <section class="top-sec">

            
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                 <div class="form-group btn-showcase">
                    <button class="btn btn-pill btn-primary btn-dashboard-hover mb-1" type="button" data-filter="">ALL</button>
                    <?php $qry6 = mysqli_query($con, "SELECT `id`, `menu_nme` FROM `master_live_menu` WHERE `parent_id`= '-1' AND `id` <> '1055' AND `active_status` = '1'");
                    while($fetch6 = mysqli_fetch_object($qry6)){?>
                        <button class="btn btn-pill btn-dashboard-hover mb-1" type="button" data-filter=".<?php echo $fetch6->id;?>"><?php echo $fetch6->menu_nme;?></button>
                    <?php }?> 
                    <a href="<?php echo SITE_URL; ?>/basic/approvals/live_pending_approvals.php" class="btn btn-pill btn-dashboard-hover mb-1">PENDING APPROVALS</a>                  
                 </div>
                 
              </div>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                <div class="panel panel-info">

                    <!-- .panel-heading -->

                    <div class="panel-body p-2">
                        <div class="panel-group" id="accordion">
                            <?php
                            //Fetching access type and hierarchy level to give access.
                            $session_id = $_SESSION['ERP_SESS_ID'];

                            //echo $session_id;

                            $qury_mnu = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
                            $res = mysqli_fetch_object($qury_mnu);

                            $a = $res->mstr_ref_id;

                            if ($a == 0) {
                                $qry1 = mysqli_query($con, "SELECT id,department_id, access_type FROM hr_employee_service_register WHERE emp_name='$session_id'");
                                $res1 = mysqli_fetch_object($qry1);
                                $dept = $res1->department_id;
                                $emp_id = $res1->id;
                                $access_type = $res1->access_type;
                               
                            }
                            else {
                                $qry2 = mysqli_query($con, "SELECT id,department_id, access_type FROM hr_employee_service_register WHERE ref_id='$a'");
                                $res2 = mysqli_fetch_object($qry2);
                                $dept = $res2->department_id;
                                $access_type = $res2->access_type;
                               $emp_id = $res2->id;
                            }?>

                            <script type="text/javascript">
                                // To active third level menu on active mode upon visit By:Jitendra //
                                $(document).ready(function() { 
                                    var url = window.location;
                                    $('ul.nav a').filter(function () {
                                        return this.href == url;
                                    }).addClass('active').parents('#side-menu ul').addClass('in');
                                });
                            </script>

                            <!-- Custom style change in Menu By:Jitendra -->

                            <!-- Menu Portion --> 

                            <!-- Menu Portion -->

                            <?php
                            if (!isset($_SESSION['dashboard_menu']))
                            {
                               
                                $result_mnu = mysqli_query($con, "SELECT `id`, `menu_nme`, `menu_link`, `icon`, `parent_id`, `super_menu` FROM `master_live_menu` WHERE `active_status`='1' ORDER BY `parent_id`, `position`");
                                $menus = array('items' => array(), 'parents' => array());

                                while ($fetch = mysqli_fetch_object($result_mnu)) {
                                    $menus['items'][$fetch->id] = $fetch;
                                    $menus['parents'][$fetch->parent_id][] = $fetch->id;
                                }

                            /*if ($dept == '20') {

                                echo createTreeVw1(0, $menus);

                            }

                            else{*/
                            
                           

                                $query6 = mysqli_query($con, "SELECT `mnu_id`, `dept_id` FROM `master_live_emp_mnu_access` WHERE `emp_id`=" . $emp_id);

                                if (mysqli_num_rows($query6) > 0) {

                                    $sql = mysqli_fetch_object($query6);
                                    $arr = unserialize($sql->mnu_id);
                                    
                                    

                                    if($arr==''){
                                        $arr = array('');
                                    }

                                    $query6 = mysqli_query($con, "SELECT `mnu_id` FROM `master_live_menu_access` WHERE `dept_id`= '0'");
                                    $sql6 = mysqli_fetch_object($query6);
                                    $arr6 = unserialize($sql6->mnu_id);

                                    $query10 = mysqli_query($con, "SELECT `mnu_id` FROM `master_live_menu_access` WHERE `dept_id`=" . $dept . " AND `role`=" . $access_type);
                                    $sql10 = mysqli_fetch_object($query10);
                                    $arr10 = unserialize($sql10->mnu_id);

                                    if($arr10==''){
                                        $arr10 = array('');
                                    }

                                    $arr14 = unserialize($sql->dept_id);
                                    $arr2 = array();

                                    foreach ($arr14 as $key1 => $value1) {

                                      $role1 = $value1['role'];  

                                         foreach ($role1 as $key2 => $value2) {                                                                    

                                          if ($value2['accType'] == 1) {

                                          $query12 = mysqli_query($con, "SELECT * FROM `master_live_menu_access` WHERE `dept_id`=" . $value1['deptID'] . " AND `role`=" . $value2['roleID']);                           

                                               $sql12 = mysqli_fetch_object($query12);

                                               $arr15 = unserialize($sql12->mnu_id);

                                               if($arr15==''){

                                                      $arr15 = array('');

                                                  }

                                               foreach ($arr15 as $key3 => $value3) {

                                                if ($value3['accType'] === 0) {

                                                    unset($arr15[$key3]);                                    

                                                }

                                            }

                                               //$arr2 = $arr2 + $arr15;

                                               $arr2 = array_merge($arr2 , $arr15);                                     

                                          }

                                       }

                                   }



                                   if($arr15==''){

                                     $result = array_merge($arr, $arr6, $arr10);

                                   } else{

                                     $result = array_merge($arr, $arr6, $arr10, $arr2);

                                   }

                                  foreach ($result as $key => $value) {

                                    if ($value['accType'] === 0) {

                                        unset($result[$key]);                                    

                                    }

                                }
                               
                                echo createTreeView4(0, $menus, $result, $parentItemId='', $getParentMenu='', $numMenu='', $numMenu1='', $hasParent='');
                                
                                }

                                else {



                $query = mysqli_query($con, "SELECT `mnu_id` FROM `master_live_menu_access` WHERE `dept_id`= '$dept' AND `role` = '$access_type'");

                $sql = mysqli_fetch_object($query);

                $arr = unserialize($sql->mnu_id);

                if($arr==''){

                                 $arr = array('');

                              }

                

                $query6 = mysqli_query($con, "SELECT `mnu_id` FROM `master_live_menu_access` WHERE `dept_id`= '0'");

                $sql6 = mysqli_fetch_object($query6);

                $arr6 = unserialize($sql6->mnu_id);



                $result = array_merge($arr, $arr6);



                              foreach ($result as $key => $value) {

                                if ($value['accType'] === 0) {

                                    unset($result[$key]);                                    

                                }

                               

                            }

                

                                    echo createTreeView1(0, $menus, $result, $parentItemId='', $getParentMenu='', $numMenu='', $numMenu1='', $hasParent='');

                                }

                            //}

                        }

                        else {

                            echo $_SESSION['dashboard_menu'];

                        }

                        ?>



                        <?php

                        $qury = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id=" . $_SESSION['ERP_SESS_ID']);

                        $res2 = mysqli_fetch_object($qury);

                        $a1 = $res2->mstr_ref_id;



                        if ($a1 == 0) {

                            $qury1 = mysqli_query($con, "SELECT department_id FROM hr_employee_service_register WHERE emp_name=" . $_SESSION['ERP_SESS_ID']);

                            $res2 = mysqli_fetch_object($qury1);

                            $dept1 = $res2->department_id;

                        }

                        else {

                            $qury2 = mysqli_query($con, "SELECT department_id FROM hr_employee_service_register WHERE ref_id='$a1'");

                            $res3 = mysqli_fetch_object($qury2);

                            $dept1 = $res3->department_id;

                        }



                        if ($dept1 == '1' || $dept1 == '20')

                        {?>

                         </div></div></div>

                         </div>

                        <div class="panel panel-default">

                           <div class="panel-heading">

                              <h4 class="panel-title">

                                 <a data-toggle="collapse" data-parent="#accordion" href="#menuAccess" aria-expanded="true" class="fw-bolder text-decoration-none textsd text-uppercase">Live Menu Access</a>

                              </h4>

                           </div>

                            <div id="menuAccess" class="panel-collapse collapse in" aria-expanded="true">

                              <div class="panel-body p-1">

                                <?php 

                                    if ($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '483')

                                    { ?>

                                 <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                                    <div class="file-sidebar">

                                      <div class="card">

                                         <div class="card-body cbody p-3">

                                            <ul>

                                               <li> 

                                                 <div class="btn btn-lightt">

                                                   <a href="<?php echo SITE_URL; ?>/basic/master/mngmenu_live.php" class="text-decoration-none btn-light"><i class="fa-solid fa-list"></i> Manage Menu</a>

                                                </div>

                                               </li>

                                            </ul>

                                         </div>

                                      </div>

                                    </div>

                                 </div>

                                 

                                 <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                                    <div class="file-sidebar">

                                      <div class="card">

                                         <div class="card-body cbody p-3">

                                            <ul>

                                               <li>

                                                   <div class="btn btn-lightt">

                                                      <a href="<?php echo SITE_URL; ?>/basic/master/mnglivemenuaccess.php" class="text-decoration-none btn-light"><i class="fa-duotone fa-list"></i>  Role Access (Dept)</a>

                                                   </div>

                                               </li>

                                            </ul>

                                         </div>

                                      </div>

                                    </div>

                                 </div>

                                 <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                                    <div class="file-sidebar">

                                      <div class="card">

                                         <div class="card-body cbody p-3">

                                            <ul>

                                               <li>

                                                   <div class="btn btn-lightt">

                                                      <a href="<?php echo SITE_URL; ?>/basic/master/mnglivemenuaccessassignemp.php" class="text-decoration-none btn-light"><i class="fa-duotone fa-list"></i>  Role Access (Emp)</a>

                                                   </div>

                                               </li>

                                            </ul>

                                         </div>

                                      </div>

                                    </div>

                                 </div>

                              <?php }?>

                              </div>

                           </div>

                        </div>

                     <?php }?>   

                         

                     </div>

                  </div>

                  <!--panel-body -->

               </div>

      </section>

   </div>

        <!-- /#wrapper -->

        <center><?php require_once('footer.php'); ?></center>        

        <!-- Custom Theme JavaScript -->

       
    </body>
</html>