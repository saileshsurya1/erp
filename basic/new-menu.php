<?php include('misapprovalcount.php');
function createTreeVw1($parent, $menu) {
    $html = "";
    if (isset($menu['parents'][$parent])) {
        foreach ($menu['parents'][$parent] as $itemId){
            $html.= '<li>';
            if ($menu['items'][$itemId]->icon == ''){
                $icon = '';
            }
            else {
                $icon = '<i class="fa ' . $menu['items'][$itemId]->icon . ' fa-fw"></i>';
            }

            if (isset($menu['parents'][$itemId])){                
                $html.= '<a href="#"> ' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . '<span class="fa arrow"></span></a>';                
                $html.= '<ul class="nav">';
            }
            else { 
                
                    if( $menu['items'][$itemId]->id == '1272'){
                        $html.= '<a href="' . $menu['items'][$itemId]->menu_link .'" target="_blank"> ' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . ' <span class="badge" id=""></span></a>';
                    }else if($menu['items'][$itemId]->id == '1934'){
                        $html.= '<a href="' . $menu['items'][$itemId]->menu_link .'" target="_blank"> ' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . ' <span class="badge" id="notify2"></span></a>';
                    }else{
                $html.= '<a href="' . SITE_URL . '/basic/' . $menu['items'][$itemId]->menu_link . '"> ' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . '</a>'; 
                    }
            }

            if (isset($menu['parents'][$itemId])) {
                $html.= createTreeVw1($itemId, $menu);
                $html.= "</ul>";
            }
            $html.= '</li>';
        }
    }

    $_SESSION['menu'] = $html;
    return $html;
}

function createTreeView1($parent, $menu, $unserialize_mnu) {
    $html = "";

    if (isset($menu['parents'][$parent])){
        foreach ($menu['parents'][$parent] as $itemId){
            $html.= '<li>';
            if ($menu['items'][$itemId]->icon == '') {
                $icon = '';
            }
            else {
                $icon = '<i class="fa ' . $menu['items'][$itemId]->icon . ' fa-fw"></i>';
            }

            if (isset($menu['parents'][$itemId])) {
                $index6 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));
                if ( $index6>-1) {
                    $html.= '<a href="#" > ' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . '<span class="fa arrow"></span></a>';
                }
                $html.= '<ul class="nav">';
            }
            else {
                $index7 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));
                if ($index7>-1) {
                    
                    if( $menu['items'][$itemId]->id == '1272'){
                    $html.= '<a href="' . $menu['items'][$itemId]->menu_link .'" target="_blank"> ' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . ' <span class="badge" id=""></span></a>';
                    }else if($menu['items'][$itemId]->id == '1934'){
                        $html.= '<a href="' . $menu['items'][$itemId]->menu_link .'" target="_blank"> ' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . ' <span class="badge" id="notify2"></span></a>';
                    }else{
                    $html.= '<a href="' . SITE_URL . '/basic/' . $menu['items'][$itemId]->menu_link .'"> ' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . '</a>';
                    }
                }
            }
            if (isset($menu['parents'][$itemId])) {
                $html.= createTreeView1($itemId, $menu, $unserialize_mnu);
                $html.= "</ul>";
            }
            $html.= '</li>';
        }
    }
    $_SESSION['menu'] = $html;
    return $html;
}

function createTreeView4($parent, $menu, $unserialize_mnu, $con) {
    $html = "";

    if (isset($menu['parents'][$parent])) {
        foreach ($menu['parents'][$parent] as $itemId) {
            $html.= '<li>';
            if ($menu['items'][$itemId]->icon == '') {
                $icon = '';
            }
            else {
                $icon = '<i class="fa ' . $menu['items'][$itemId]->icon . ' fa-fw"></i>';
            }

            if (isset($menu['parents'][$itemId])) {
                
                $index10 = array_search($menu['items'][$itemId]->id, array_column($unserialize_mnu, 'mnuID'));
                
                if ($index10>-1) {
                    $html.= '<a href="#" > ' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . '<span class="fa arrow"></span></a>';
                }
                $html.= '<ul class="nav">';
            }
            else
            {
                $index16 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));

                if ($index16>-1) {
                    
                    if( $menu['items'][$itemId]->id == '1272'){
                    $html.= '<a href="' . $menu['items'][$itemId]->menu_link .'" target="_blank"> ' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . ' <span class="badge" id=""></span></a>';
                    }else if($menu['items'][$itemId]->id == '1934'){
                        $html.= '<a href="' . $menu['items'][$itemId]->menu_link .'" target="_blank"> ' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . ' <span class="badge" id="notify2"></span></a>';
                    }else{
                    $html.= '<a href="' . SITE_URL . '/basic/' . $menu['items'][$itemId]->menu_link .'"> ' . $icon . ' ' . $menu['items'][$itemId]->menu_nme . '</a>';
                    }
                }
            }

            if (isset($menu['parents'][$itemId])) {
                $html.= createTreeView4($itemId, $menu, $unserialize_mnu, $con);
                $html.= "</ul>";
            }
            $html.= '</li>';
        }
    }

    $_SESSION['menu'] = $html;
    return $html;
}
function createTreeView1_1($parent, $menu, $unserialize_mnu) {
    $html1="";
    if (isset($menu['parents'][$parent])){
        foreach ($menu['parents'][$parent] as $itemId){
                $index7 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));
               if ($index7>-1) {
                    $html1.= ','.$menu['items'][$itemId]->id;
                    }
            
            if (isset($menu['parents'][$itemId])) {
                $html1.= createTreeView1($itemId, $menu, $unserialize_mnu);
            }
        }
    }
    $_SESSION['menuList'] = $html1;
    return $html1;
}
function createTreeView4_1($parent, $menu, $unserialize_mnu) {
    $html1='';
    if (isset($menu['parents'][$parent])) {
        foreach ($menu['parents'][$parent] as $itemId) {
                $index16 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));
                if ($index16>-1) {
                   $html1 .= ','.$menu['items'][$itemId]->id; 
                }
            if (isset($menu['parents'][$itemId])) {
                $html1.= createTreeView4_1($itemId, $menu, $unserialize_mnu);
            }
        }
    }
    $_SESSION['menuList'] = $html1;
    return $html1;
}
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
}
?>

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

<div class="navbar-default sidebar menu-close <?php if($_SESSION['menu_class']=="dashboard-mode"){ echo 'hide';}?>" role="navigation" style="position: fixed; overflow-y: auto; top: 0; bottom: 0;">
    <div class="sidebar-nav navbar-collapse">
        <ul class="nav nav-first-level" id="side-menu">
            <?php
            if (!isset($_SESSION['menu']))
            {  $emplMnu = ':"'.$emp_id.'";';
                $result_mnu = mysqli_query($con, "SELECT `id`, `menu_nme`, `menu_link`, `icon`, `parent_id` FROM `master_menu` WHERE `active_status`='1' AND (`restict_emp` NOT LIKE '%$emplMnu%' /*OR `allow_emp` LIKE '%$emplMnu%'*/) ORDER BY `parent_id`, `position`");
                $menus = array('items' => array(), 'parents' => array());

                while ($fetch = mysqli_fetch_object($result_mnu)) {
                    $menus['items'][$fetch->id] = $fetch;
                    $menus['parents'][$fetch->parent_id][] = $fetch->id;
                }

                /*if ($dept == '20') {
                    echo createTreeVw1(0, $menus);
                }
                else{*/
                    $query6 = mysqli_query($con, "SELECT `mnu_id`,`dept_id` FROM `master_emp_mnu_access` WHERE `emp_id`=" . $emp_id);
                    if (mysqli_num_rows($query6) > 0) {
                        
                        $sql = mysqli_fetch_object($query6);
                        $arr = unserialize($sql->mnu_id);
                        if($arr==''){
                            $arr = array('');
                        }
        
                        $query7 = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`= '0'");
                        $sql7 = mysqli_fetch_object($query7);
                        $arr6 = unserialize($sql7->mnu_id);
                        
                        $query10 = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`=" . $dept . " AND `role`=" . $access_type);
                        $sql10 = mysqli_fetch_object($query10);
                        $arr10 = unserialize($sql10->mnu_id);
                        if($arr10==''){
                            $arr10 = array('');
                        }
                        $arr14 = unserialize($sql->dept_id);
                        $arr2 = array();
                        foreach ($arr14 as $key1 => $value1)
                        {
                            $role1 = $value1['role'];  
                            foreach ($role1 as $key2 => $value2) {                                                                    
                                if ($value2['accType'] == 1) {
                                    $query12 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $value1['deptID'] . " AND `role`=" . $value2['roleID']);

                                    if(mysqli_num_rows($query12)){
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
                                           
                                    }
                                    //$arr2 = $arr2 + $arr15;
                                    $arr2 = array_merge($arr2 , $arr15);     
                                }
                            }     
                        }
                               
                        if($arr14==''){
                            $result = array_merge($arr, $arr6, $arr10);
                        }
                        else{
                            $result = array_merge($arr, $arr6, $arr10, $arr2);
                        }
                               
                        foreach ($result as $key => $value) {
                            if ($value['accType'] === 0) {
                                unset($result[$key]);                                    
                            }   
                        }
                        createTreeView4_1(0, $menus, $result);
                        echo createTreeView4(0, $menus, $result, $con);
                    }
                    else {
                        $query = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`= '$dept' AND `role` = '$access_type'");
                        $sql = mysqli_fetch_object($query);
                        $arr = unserialize($sql->mnu_id);
                        if($arr==''){
                            $arr = array('');
                        }
                        
                        $query6 = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`= '0'");
                        $sql6 = mysqli_fetch_object($query6);
                        $arr6 = unserialize($sql6->mnu_id);
                        
                        $result = array_merge($arr, $arr6);

                        foreach ($result as $key => $value) {
                            if ($value['accType'] === 0) {
                                unset($result[$key]);                                    
                            }  
                        } 
                        createTreeView1_1(0, $menus, $result);
                        echo createTreeView1(0, $menus, $result);
                    }
                //}
            }
            else {
                echo $_SESSION['menu'];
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
                <li>
                    <a href="#" > <i class="fa fa-file-text fa-fw"></i> Menu Access<span class="fa arrow"></span></a>
                    <ul class="nav nav-third-level">
                        <li>
                            <a href="<?php echo SITE_URL; ?>/basic/master/mngmenu.php"> Manage Menu</a>
                        </li>

                        <?php 
                        if ($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '2')
                        { ?>
                            <li><a href="<?php echo SITE_URL; ?>/basic/master/mngmenuaccess.php"> Role Access (Dept)</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/basic/master/mngmenuaccessassignemp.php"> Role Access (Emp)</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/basic/master/mng_menu.php"> Emp wise Menu</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/basic/master/emp_menu_tracker.php"> Employee wise Access</a></li>
                            <?php
                        } ?>
                    </ul>
                </li>
                 <?php 
                        } if ($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '483')
                        { ?>       
                <li>
                    <a href="#" > <i class="fa fa-file-text fa-fw"></i> Live Page Menu Access<span class="fa arrow"></span></a>
                    <ul class="nav nav-third-level">
                        <li>
                            <a href="<?php echo SITE_URL; ?>/basic/master/mngmenu_live.php"> Manage Menu</a>
                        </li>

                        
                            <li><a href="<?php echo SITE_URL; ?>/basic/master/mnglivemenuaccess.php"> Role Access (Dept)</a></li>
                            
                            <li><a href="<?php echo SITE_URL; ?>/basic/master/mnglivemenuaccessassignemp.php"> Role Access (Emp)</a></li>
                    </ul>
                </li>
                        <?php
                        
            } ?>
        </ul>
        <p style="padding-top:150px;">&nbsp;</p>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        function update() {
            // $.get("<?php echo SITE_URL;?>/basic/manufacturing_approval.php", function(data) {
            //     //console.log(data+'satya')
            //     $("#notify").html(data);
            // });
            $.get("<?php echo SITE_URL;?>/basic/misapprovalcount.php", function(data) {
                //console.log(data+'satya')
                $("#notify2").html(data);
            });
        }
        update();
        //setInterval(update, 5000);
    });
</script>