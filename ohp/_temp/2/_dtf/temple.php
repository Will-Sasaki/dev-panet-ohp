<?php


	echo $html_base_temp[ 'html_start' ];
	echo $pfhtml[ '_temp' ][ '1' ];
	echo $html_base_temp[ 'head_meta' ];
	echo $pfhtml[ $htmlFreePageCode ][ '1' ];
	include( "/drd/_com/google_analytics_pc.inc" );
	echo $html_base_temp[ 'head_common_end' ]
?>
