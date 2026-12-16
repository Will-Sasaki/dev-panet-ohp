<?php
include( "/drd/_com/sv_code.ini" );
$tmp_headers = apache_request_headers();
if ( isset( $tmp_headers[ 'X-ClientIP' ] ) )
{	
	$_SERVER[ 'REMOTE_ADDR' ] = $tmp_headers[ 'X-ClientIP' ];
} else if ( isset( $_SERVER[ 'HTTP_X_FORWARDED_FOR' ] )  &&  $_SERVER[ 'HTTP_X_FORWARDED_FOR' ] != "" )
{	
	$_SERVER[ 'REMOTE_ADDR' ] = $_SERVER[ 'HTTP_X_FORWARDED_FOR' ];
	if ( isset( $_SERVER[ 'HTTP_X_FORWARDED_PROTO' ] )  &&  $_SERVER[ 'HTTP_X_FORWARDED_PROTO' ] == "https" )
	{	$_SERVER[ 'HTTPS' ] = "on";
	}
	
}


# mysqlクラス読み込み
require_once( "/drd/_lib/cls/mysql.cls" );

	# DBの接続情報が入っている。
include( "/drd/fwsadmin/_ini/db_config.ini" );


$sdir_arr = explode( "/" , $_SERVER[ 'SCRIPT_FILENAME' ] );


### mysql connect
$mysql = new mysql( $db_addr , $db_user , $db_pass , $db_name );
$mysql->query( "set names sjis" );

function conv2utf( $data )
{	$onedat = Array();
	foreach ( $data as $key => $val )
	{	$onedat[ $key ] = mb_convert_encoding( $val , "UTF-8" , "SJIS" );
	}
		return $onedat;
}

$page_name = Str_Replace( $base_dir , "" , $_SERVER[ 'SCRIPT_FILENAME' ] );

# テンプレート取得
$clm = "page_name,place_num,html_code";

$where = "ss_id = ".$ss_id;
$where .= "  AND  page_name in ('__temp','__sp_temp','".$page_name."')";

$rtn = $mysql->select( $clm , "SSPageHtml" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	if ( $data[ 'page_name' ] == "__temp" )
	{	$temphtml[ $data[ 'place_num' ] ] = mb_convert_encoding( $data[ 'html_code' ] , "UTF-8" , "SJIS" );
	} else if ( $data[ 'page_name' ] == "__sp_temp" )
	{	$spthtml[ $data[ 'place_num' ] ] = mb_convert_encoding( $data[ 'html_code' ] , "UTF-8" , "SJIS" );
	} else
	{	$pfhtml[ $data[ 'place_num' ] ] = mb_convert_encoding( $data[ 'html_code' ] , "UTF-8" , "SJIS" );
	}
}



?>
