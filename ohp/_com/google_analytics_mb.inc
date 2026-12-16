<?php
if ( isset( $googleAnaCodeMobile ) )
{	
	$googleAnalyticsAccount = $googleAnaCodeMobile;
	
}


# google-analytics_mb
	$GA_ACCOUNT = Str_Replace( "UA-" , "MO-" , $googleAnalyticsAccount );
	$GA_PIXEL = "ga.php";

	function googleAnalyticsGetImageUrl() {
		global $GA_ACCOUNT, $GA_PIXEL;
		$url = "";
		$url .= $GA_PIXEL . "?";
		$url .= "utmac=" . $GA_ACCOUNT;
		$url .= "&amp;utmn=" . rand(0, 0x7fffffff);

		if ( isset( $_SERVER["HTTP_REFERER"] ) )
		{
			$referer = $_SERVER["HTTP_REFERER"];
		} else
		{	$referer = "";
		}
		$query = $_SERVER["QUERY_STRING"];
		$path = $_SERVER["REQUEST_URI"];

		if (empty($referer)) {
			$referer = "-";
		}
		$url .= "&amp;utmr=" . urlencode($referer);

		if (!empty($path)) {
			$url .= "&amp;utmp=" . urlencode($path);
		}

		$url .= "&amp;guid=ON";

		return $url;
	}

	$googleAnalyticsImageUrl = googleAnalyticsGetImageUrl();

if ( $googleAnalyticsAccount != "" )
{
?>
<!-- 
google-analytics_mb
 -->
<?php	#if ( $_SERVER[ 'REMOTE_ADDR' ] != "110.50.110.249" )
		#{ ?>
<img src="/<?php echo $googleAnalyticsImageUrl; ?>" />
<?php	#}*/ ?>
<?php
} ?>
