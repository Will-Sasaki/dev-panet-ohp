<?php
$htmlFreeDevice = "9";
$htmlFreePageCode = basename( $_SERVER[ 'SCRIPT_FILENAME' ] , ".php" );
include_once( "/drd/_com/webstart.php" );

#if ( !isset( $AuthenticateOmit )  ||  $AuthenticateOmit != true )
#{	
	$rtn = $mysql->select( "panel_user,panel_pass" , "ShopPanelLogin" , "shop_id = ".$shop_id."  AND  EFFECTIVE_FLAG = 1" );
	$authdata = mysqli_fetch_assoc( $rtn );
	
	if ( !isset( $_SERVER[ 'PHP_AUTH_USER' ] ) )
	{	
		header('WWW-Authenticate: Basic realm="Private Page"');
		header('HTTP/1.0 401 Unauthorized');
		header("Content-Type:text/html;charset=shift_jis");
		die('このページを見るにはログインが必要です');
	} else
	{	
		if  (  $_SERVER[ 'PHP_AUTH_USER' ] != $authdata[ 'panel_user' ] 
			|| $_SERVER[ 'PHP_AUTH_PW' ]   != $authdata[ 'panel_pass' ] 
			)
		{	
			header('WWW-Authenticate: Basic realm="Private Page"');
			header('HTTP/1.0 401 Unauthorized');
			header("Content-Type:text/html;charset=shift_jis");
			die('このページを見るにはログインが必要です');
		}
	}
#}

#if ( preg_match( "/^ft4\./" , $_SERVER[ 'HTTP_HOST' ] ) )

#$http_host_ary = explode( "." , $_SERVER[ 'HTTP_HOST' ] );
#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
#{	var_dump($http_host_ary);
#}


if ( $shop_data[ 'temp_9' ] == "4" )
{	$temp_src = "/drd/_temp/".$shop_data[ 'temp_9' ]."/panel/".$htmlFreePageCode.".php";
	switch ( $shop_id )
	{	case "15":
		case "19":
			$shop_data[ 'temp_9' ] = "1";
				break 1;
		
		case "3":
		case "4":
			$shop_data[ 'temp_9' ] = "3";
				break 1;
		
		default:
			$shop_data[ 'temp_9' ] = "2";
				break 1;
		
	}
	include( $temp_src );
} else
{	include( "/drd/_temp/".$shop_data[ 'temp_9' ]."/panel/".$htmlFreePageCode.".php" );
}

?>
