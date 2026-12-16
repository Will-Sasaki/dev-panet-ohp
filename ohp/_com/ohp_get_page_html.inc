<?php

$test_domain_check = "";
if ( isset( $htmlFreePageCode ) )
{	
	if ( isset( $renewalMakeDesignProc ) )
	{	$get_temp_num = $renewalMakeDesignProc;
	} else
	{	$get_temp_num = $shop_data[ 'temp_num' ];
	}
	
	$http_host_ary = explode( "." , $_SERVER[ 'HTTP_HOST' ] );
	if ( $http_host_ary[ 0 ] == "ft4"  )
	{	$test_domain_check = "y";
		$shop_data[ 'temp_num' ] = "4";
		$shop_data[ 'temp_2' ] = "4";
		$shop_data[ 'temp_3' ] = "4";
		$shop_data[ 'temp_9' ] = "4";
	} else if ( $http_host_ary[ 0 ] == "ft2"  )
	{	$test_domain_check = "y";
		$shop_data[ 'temp_num' ] = "2";
		$shop_data[ 'temp_2' ] = "2";
		$shop_data[ 'temp_3' ] = "2";
		$shop_data[ 'temp_9' ] = "2";
	} else if ( $http_host_ary[ 0 ] == "ft3"  )
	{	$test_domain_check = "y";
		$shop_data[ 'temp_num' ] = "3";
		$shop_data[ 'temp_2' ] = "3";
		$shop_data[ 'temp_3' ] = "3";
		$shop_data[ 'temp_9' ] = "3";
	} else if ( preg_match( "/^ft4-/" , $http_host_ary[ 0 ] ) )
	{	$test_domain_check = "y";
		$shop_data[ 'temp_num' ] = "4";
		$shop_data[ 'temp_2' ] = "4";
		$shop_data[ 'temp_3' ] = "4";
		$shop_data[ 'temp_9' ] = "4";
	} else if ( preg_match( "/^ft3-/" , $http_host_ary[ 0 ] ) )
	{	$test_domain_check = "y";
		$shop_data[ 'temp_num' ] = "3";
		$shop_data[ 'temp_2' ] = "3";
		$shop_data[ 'temp_3' ] = "3";
		$shop_data[ 'temp_9' ] = "3";
	} else if ( preg_match( "/^ft2-/" , $http_host_ary[ 0 ] ) )
	{	$test_domain_check = "y";
		$shop_data[ 'temp_num' ] = "2";
		$shop_data[ 'temp_2' ] = "2";
		$shop_data[ 'temp_3' ] = "2";
		$shop_data[ 'temp_9' ] = "2";
	}
	
	
	# テンプレート取得
	$clm = "sys_page,place_num,html_code,page_type,sys_ref";
	
	$where = "shop_id = ".$shop_id;
	$where .= "  AND  sys_page in ('_temp','".$htmlFreePageCode."')";
	if ( !isset( $htmlFreeDevice )  ||  $htmlFreeDevice == "1" )
	{	$where .= "  AND  device = 1";
		#$where .= "  AND  temp_num = ".$shop_data[ 'temp_num' ];
		$where .= "  AND  temp_num = ".$get_temp_num;
	} else
	{	$where .= "  AND  device = ".$htmlFreeDevice;
		$where .= "  AND  temp_num = ".$shop_data[ 'temp_'.$htmlFreeDevice ];
	}
	$where .= "  AND  EFFECTIVE_FLAG = 1";
	
	$rtn = $mysql->select( $clm , "PageFreeHtml" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	if ( $data[ 'page_type' ] == "5" )
		{	# 動的page
			$pdhtml[ $data[ 'sys_page' ] ][ $data[ 'place_num' ] ] = $data[ 'html_code' ];
		} else if ( $data[ 'page_type' ] == "6" )
		{	# ﾀｲﾏｰpage
			$pthtml[ $data[ 'sys_page' ] ][ $data[ 'sys_ref' ] ][ $data[ 'place_num' ] ] = $data[ 'html_code' ];
		} else
		{	# 通常
			$pfhtml[ $data[ 'sys_page' ] ][ $data[ 'place_num' ] ] = $data[ 'html_code' ];
		}
	}
	
	
}


?>