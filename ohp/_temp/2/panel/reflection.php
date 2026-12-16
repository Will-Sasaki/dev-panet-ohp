<?php

$postfields = Array();
$postfields[ 'shop_id' ] = $shop_id;
$postfields[ 'order' ] = $_REQUEST[ 'order' ];
$postfields[ 'time_code' ] = $_REQUEST[ 'time_code' ];
$postfields[ 'instantly_on'  ] = $_REQUEST[ 'instantly_on'  ];
$postfields[ 'instantly_off' ] = $_REQUEST[ 'instantly_off' ];

$url = "https://ts610.sares-server.net/panel_federation.php?s=".$sv_code;

$ch = curl_init();
curl_setopt( $ch , CURLOPT_URL , $url );
curl_setopt( $ch , CURLOPT_POST , 1 );
curl_setopt( $ch , CURLOPT_RETURNTRANSFER , TRUE );
curl_setopt( $ch , CURLOPT_POSTFIELDS , $postfields );
$result = curl_exec( $ch );

unset( $ch );

##################################################

switch ( $_REQUEST[ 'time_code' ] )
{	
	case "3":
		$query = "?t=early_shift";
			break 1;
	
	case "5":
		$query = "?t=late_shift";
			break 1;
	
	case "4":
	default:
		$query = "";
			break 1;
	
}
#header( "Location: ./".$query );
echo $result;
?>