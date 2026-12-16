<?php

$ContentsMainPart = $pfhtml[ $htmlFreePageCode ][ '2' ];

if ( isset( $pfhtml[ $htmlFreePageCode ][ '3' ] ) )
{	$ContentsMainPart .= $pfhtml[ $htmlFreePageCode ][ '3' ];
}
if ( isset( $pfhtml[ $htmlFreePageCode ][ '4' ] ) )
{	$ContentsMainPart .= $pfhtml[ $htmlFreePageCode ][ '4' ];
}


######################################### 
include( "/drd/_temp/2/sp/_dtf/templete.php" );
?>