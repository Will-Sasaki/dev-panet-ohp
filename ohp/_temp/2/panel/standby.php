<?php
$cmptd = $pdhtml[ $htmlFreePageCode ];
$ContentsMainPart = $pdhtml[ $htmlFreePageCode ][ 0 ];

header("Content-Type:text/html;charset=shift_jis");
echo $ContentsMainPart;
?>