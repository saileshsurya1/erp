<?php
if($lvbldata[0]>0)
{
    $lvblncactal = $lvbldata[0];
}
else{
    $lvblncactal = 0;
}
    $leavedatarw = $lvbldata[0];
//Condition for leave start date.....
if(($a >= $msdt && $a < $mldt) || ($a > $msdt && $a <= $mldt))
{
    $lvopblf = $lvblncactal + $ao;
    if($lvopblf <= 0)
    {
        $lvopbl = 0;
    }
    else
    {
        $lvopbl = $lvopblf;
    }
    //Leave adjust in fst half....
    $lvadjustfsthlf = $lvopbl - $lvbldata[1];
    ///.....................................
    if($lvadjustfsthlf == 0)
    {
        $restcl = 0;
        $lvadjustfsthlf = $lvbldata[1];
        $lvnotadjust = 0; 
    }
    else if($lvadjustfsthlf > 0)
    {
        $restcl = $lvadjustfsthlf;
        $lvadjustfsthlf = $lvbldata[1];
        $lvnotadjust = 0; 
    }
    else if($lvadjustfsthlf < 0)
    {
        $restcl = 0;
        $lvadjustfsthlf = ($lvbldata[1] + ($lvadjustfsthlf));
        $lvnotadjust = ($lvbldata[1] - $lvadjustfsthlf); 
    }
    //Leave balance on leave start date..
    $lvblonlvsdt = ($restcl + $lvbldata[3] + $lvbldata[2]);
    $lb = $lvblonlvsdt;
    //Month closing report for lvbl...              
    $lvcbrpt = $lvblonlvsdt - $lvbldata[4];
    //Leave closing.......
    
        echo "<script>console.log('lvcbrpt : ".$lvcbrpt."');</script>";
        
    if($lvcbrpt > 0)
    {
        $lvclbl = $lvcbrpt;
    }
    else
    {
        $lvclbl = 0;
    }
    //Opening balance....
    if($lvblonlvsdt > 0)
    {
        $lvbl =$lvblonlvsdt;
    }
    else{
        $lvbl = 0;
    }
    //Leave adjust.......
    $lvadjust = $lvadjustfsthlf + $lvbldata[4];
}
else
{
    $lvopblf = $lvblncactal + $ao;
    if($lvopblf < 0)
    {
        $lb = 0;
    }
    else
    {
        $lb = $lvopblf;
    }
    //Leave Adjustment...
    $lacount = $fl + $hl;
    if($lacount < $lb)
    { 
        $lvadjust = $lacount;
    }else{ 
        $lvadjust = $lb;
    }
    //Leave Closing Balance..........
    $lvcbrpt = $lb - $lvadjust;
    echo "<script>console.log('lvcbrpt : ".$lvadjust."');</script>";
    if($lvcbrpt > 0)
    {
        $lvclbl = $lvcbrpt;
    }
    else
    {
        $lvclbl = 0;
    }
}
?>