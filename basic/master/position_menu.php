<?php include ("../config.php"); ?>

<?php

$reqUp = true;



$result = mysqli_query($con, "SELECT * FROM `master_menu`  ORDER BY `parent_id`, `position`");

$menus = array(

    'items' => array() ,

    'parents' => array()

);

while ($fetch = mysqli_fetch_object($result))

{

    $menus['items'][$fetch->id] = $fetch;

    $menus['parents'][$fetch->parent_id][] = $fetch->id;

}

//checkPosition(0, $menus);



function checkPosition($parent, $menu)

{

    $arr = array();



    if (isset($menu['parents'][$parent]))

    {

        foreach ($menu['parents'][$parent] as $itemId)

        {

            $position = $_POST['position' . $itemId];

            array_push($arr, $position);



            if (isset($menu['parents'][$itemId]))

            {

                checkPosition($itemId, $menu);



            }



        }

    }



    $result = max(array_count_values($arr));



    if ($result > 1)

    {

        $reqUp = false;

        echo 0;



        exit();

    }



}

if ($reqUp)

{

    setPosition(0, $menus, $con);

    echo 1;

}



function setPosition($parent, $menu, $con)

{

    if (isset($menu['parents'][$parent]))

    {

        foreach ($menu['parents'][$parent] as $itemId)

        {

            $position = $_POST['position' . $itemId];

            $del = "UPDATE `master_menu` SET `position`='$position' WHERE `id`=" . $itemId;

            $delsql = mysqli_query($con, $del);

            if (isset($menu['parents'][$itemId]))

            {

                setPosition($itemId, $menu, $con);

            }

        }

    }



}

?>

