<?php include ("../config.php"); ?>
<?php

    
    
    $menus = array(
        'items' => array() ,
        'parents' => array()
    );


    $selqry = mysqli_query($con, "SELECT T1.`id`, T1.`parent_id` FROM `master_live_menu` AS T1 INNER JOIN (SELECT `id` FROM `master_live_menu` WHERE `parent_id` = $mnuID) AS T2 ON T2.`id` = T1.`parent_id` OR T1.`parent_id` = $mnuID GROUP BY T1.`id`");
    
    while ($getdata = mysqli_fetch_object($selqry))
    {
        $menus['items'][$getdata->id] = $getdata;
        $menus['parents'][$getdata->parent_id][] = $getdata->id;
    }
    updateSuperMenu($mnuID, $menus, $super_mnu, $con);
    


function updateSuperMenu($parent, $menu, $super_mnu, $con)
{
    if (isset($menu['parents'][$parent]))
    {
        foreach ($menu['parents'][$parent] as $itemId)
        {
           $del2 = "UPDATE `master_live_menu` SET `super_menu`='$super_mnu' WHERE `parent_id`=" . $itemId; 
            $delsql = mysqli_query($con, $del2);

            $del1 = "UPDATE `master_live_menu` SET `super_menu`='$super_mnu' WHERE `id`=" . $itemId;
            $delsql = mysqli_query($con, $del1);
            
            if (isset($menu['parents'][$itemId]))
            {
                updateSuperMenu($itemId, $menu, $super_mnu, $con);
            }
        }

    }
}
?>