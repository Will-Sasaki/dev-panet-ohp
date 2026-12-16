<?php
$gtag_temp_inc = Array( 11,23 );

header("Content-Type:text/html;charset=shift_jis");
# design part
######################################### 
	echo $html_base_temp[ 'html_start' ];
	echo $pfhtml[ '_temp' ][ '1' ];
if ( isset( $testDomainMode )  &&  $testDomainMode == true )
{	echo "<meta name=\"robots\" content=\"noindex,nofollow\">\n";
}
	echo $html_base_temp[ 'head_meta' ];
	echo $pfhtml[ $htmlFreePageCode ][ '1' ];
if ( !in_array( $shop_id , $gtag_temp_inc ) )
{
	include( "/drd/_com/google_analytics_pc.inc" );
}

	echo $pfhtml[ '_temp' ][  '2' ];	# header

if ( isset( $headerSliderPart ) )
{	echo $headerSliderPart;
}

	echo $pfhtml[ '_temp' ][  '3' ];	# head_navi

if ( isset( $ContentsMainPart ) )
{	echo $ContentsMainPart;
}

	echo $pfhtml[ '_temp' ][  '4' ];	# foot_navi

	echo $pfhtml[ '_temp' ][  '5' ];	# footer

?>

</body>
</html>