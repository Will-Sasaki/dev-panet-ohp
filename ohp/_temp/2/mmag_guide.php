<?php
$CMP = explode( "%%%--google_analytics_tags--%%%" , $pfhtml[ $htmlFreePageCode ][ '1' ] );

######################################### 
header("Content-Type: text/html;charset=shift_jis");

echo $CMP[ 0 ];

if ( isset( $CMP[ 1 ] ) )
{	
	include( "/drd/_com/google_analytics_pc.inc" );
	echo $CMP[ 1 ];
}

?>
