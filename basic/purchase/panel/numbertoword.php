<?php
	//$number = '2157236.06';
	//$exp = explode('.', $number);
	//$locale = 'en-US';
	//$f = new NumberFormatter($locale, NumberFormatter::SPELLOUT);
	//echo '<b>'.ucfirst($f->format($exp[0])) . ' rupees and ' . ucfirst($f->format($exp[1])).' paisa only</b>';


$pattern = "    -x: minus >>;\n"
    . "    x.x: << point >>;\n"
    . "    zero; one; two; three; four; five; six; seven; eight; nine;\n"
    . "    ten; eleven; twelve; thirteen; fourteen; fifteen; sixteen;\n"
    . "        seventeen; eighteen; nineteen;\n"
    . "    20: twenty[->>];\n"
    . "    30: thirty[->>];\n"
    . "    40: forty[->>];\n"
    . "    50: fifty[->>];\n"
    . "    60: sixty[->>];\n"
    . "    70: seventy[->>];\n"
    . "    80: eighty[->>];\n"
    . "    90: ninety[->>];\n"
    . "    100: << hundred[ >>];\n"
    . "    1000: << thousand[ >>];\n"
    . "    100,000: << lakh[ >>];\n"
    . "    10,000,000: << crore[ >>];\n"    ;
$formatter = new NumberFormatter('en_IN', NumberFormatter::PATTERN_RULEBASED, $pattern);

$number = '157236.06';
$exp = explode('.', $number);
echo '<b>'.ucfirst($formatter->format($exp[0])) . ' rupees and ' . ucfirst($formatter->format($exp[1])).' paisa only</b>';
//echo $formatter->format(562143.25);

?>