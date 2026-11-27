<?php include ("../config.php"); ?>
<?php
if (isset($_POST['id']))
{
    $vlg = $_POST['id'];
    $del = "UPDATE `master_live_menu` SET `active_status`='0' WHERE `id`=" . $vlg;
    $delsql = mysqli_query($con, $del);
    $menus = array(
        'items' => array() ,
        'parents' => array()
    );
    $selqry = mysqli_query($con, "SELECT T1.`id`, T1.`parent_id` FROM `master_live_menu` AS T1 INNER JOIN (SELECT `id` FROM `master_live_menu` WHERE `parent_id` = $vlg) AS T2 ON T2.`id` = T1.`parent_id` OR T1.`parent_id` = $vlg GROUP BY T1.`id`");
    //$selqry=mysqli_query($con,"SELECT * FROM `master_menu` WHERE `parent_id`=".$vlg);
    while ($getdata = mysqli_fetch_object($selqry))
    {
        $menus['items'][$getdata->id] = $getdata;
        $menus['parents'][$getdata->parent_id][] = $getdata->id;
    }
    updateStatusDective($vlg, $menus, $con);
    echo $delmsg = "Menu is Deactivated.";

}
function updateStatusDective($parent, $menu, $con)
{
    if (isset($menu['parents'][$parent]))
    {
        foreach ($menu['parents'][$parent] as $itemId)
        {
            $del2 = "UPDATE `master_live_menu` SET `active_status`='0' WHERE `parent_id`=" . $itemId;
            $delsql = mysqli_query($con, $del2);
            $del1 = "UPDATE `master_live_menu` SET `active_status`='0' WHERE `id`=" . $itemId;
            $delsql = mysqli_query($con, $del1);
            if (isset($menu['parents'][$itemId]))
            {
                updateStatusDective($itemId, $menu, $con);
            }
        }

    }
}
?>