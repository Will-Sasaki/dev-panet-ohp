<?php
include( "/drd/_com/sv_code.ini" );
if ( !isset( $_SERVER[ 'HTTPS' ] ) )
{	$_SERVER[ 'HTTPS' ] = "";
}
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


switch ( $ss_id )
{	
	case "5":
		if ( $_SERVER[ 'HTTPS' ] != "on" )
		{	$repl_domain = "www.happiness-group.com";
			$loc_url = "https://".$repl_domain.$_SERVER[ 'REQUEST_URI' ];
				header( "HTTP/1.1 301 Moved Permanently" ); 
				header( "Location: ".$loc_url ); 
					exit;
			if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
			{	
			}
		} else
		{	$tmp_dom_arr = explode( "." , $_SERVER[ 'HTTP_HOST' ] );
			if ( Count( $tmp_dom_arr ) == 2 )
			{	$repl_domain = "www.".$_SERVER[ 'HTTP_HOST' ];
				$loc_url = "https://".$repl_domain.$_SERVER[ 'REQUEST_URI' ];
				header( "Location: ".$loc_url ); 
					exit;
			}
		}
		
			break 1;
	
	case "6":
		if ( $_SERVER[ 'HTTPS' ] != "on" )
		{	$repl_domain = "www.renai-group.com";
			$loc_url = "https://".$repl_domain.$_SERVER[ 'REQUEST_URI' ];
				header( "HTTP/1.1 301 Moved Permanently" ); 
				header( "Location: ".$loc_url ); 
					exit;
			if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
			{	
			}
		} else
		{	$tmp_dom_arr = explode( "." , $_SERVER[ 'HTTP_HOST' ] );
			if ( Count( $tmp_dom_arr ) == 2 )
			{	$repl_domain = "www.".$_SERVER[ 'HTTP_HOST' ];
				$loc_url = "https://".$repl_domain.$_SERVER[ 'REQUEST_URI' ];
				header( "Location: ".$loc_url ); 
					exit;
			}
		}
		
			break 1;
	
	case "8":
		if ( $_SERVER[ 'HTTPS' ] != "on" )
		{	$repl_domain = "www.happiness-dream.com";
			$loc_url = "https://".$repl_domain.$_SERVER[ 'REQUEST_URI' ];
				header( "HTTP/1.1 301 Moved Permanently" ); 
				header( "Location: ".$loc_url ); 
					exit;
			if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
			{	
			}
		} else
		{	$tmp_dom_arr = explode( "." , $_SERVER[ 'HTTP_HOST' ] );
			if ( Count( $tmp_dom_arr ) == 2 )
			{	$repl_domain = "www.".$_SERVER[ 'HTTP_HOST' ];
				$loc_url = "https://".$repl_domain.$_SERVER[ 'REQUEST_URI' ];
				header( "Location: ".$loc_url ); 
					exit;
			}
		}
		
			break 1;
	
	case "10":
		if ( $_SERVER[ 'HTTPS' ] != "on" )
		{	$repl_domain = "www.2980group.com";
			$loc_url = "https://".$repl_domain.$_SERVER[ 'REQUEST_URI' ];
				header( "HTTP/1.1 301 Moved Permanently" ); 
				header( "Location: ".$loc_url ); 
					exit;
			if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
			{	
			}
		} else
		{	$tmp_dom_arr = explode( "." , $_SERVER[ 'HTTP_HOST' ] );
			if ( Count( $tmp_dom_arr ) == 2 )
			{	$repl_domain = "www.".$_SERVER[ 'HTTP_HOST' ];
				$loc_url = "https://".$repl_domain.$_SERVER[ 'REQUEST_URI' ];
				header( "Location: ".$loc_url ); 
					exit;
			}
		}
		
			break 1;
	
	default:
		
		
			break 1;
	
}

# mysqlクラス読み込み
require_once( "/drd/_lib/cls/mysql.cls" );

	# DBの接続情報が入っている。
include( "/drd/fwsadmin/_ini/db_config.ini" );


$sdir_arr = explode( "/" , $_SERVER[ 'SCRIPT_FILENAME' ] );


### mysql connect
$mysql = new mysql( $db_addr , $db_user , $db_pass , $db_name );
$mysql->query( "set names sjis" );


$auto_replace_fr = Array();
$auto_replace_to = Array();

$auto_replace_fr[] = "%%--end_textarea--%%";
$auto_replace_to[] = "</textarea>";


if ( !isset( $page_name )  ||  $page_name == "" )
{	$page_name = Str_Replace( $base_dir , "" , $_SERVER[ 'SCRIPT_FILENAME' ] );
}

# テンプレート取得
$clm = "page_name,place_num,html_code";

$where = "ss_id = ".$ss_id;
$where .= "  AND  page_name in ('__sp_temp','__temp','".$page_name."')";

$rtn = $mysql->select( $clm , "SSPageHtml" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	if ( $data[ 'page_name' ] == "__temp" )
	{	$temphtml[ $data[ 'place_num' ] ] = Str_Replace( $auto_replace_fr , $auto_replace_to , $data[ 'html_code' ] );
	} else if ( $data[ 'page_name' ] == "__sp_temp" )
	{	$spthtml[ $data[ 'place_num' ] ] = Str_Replace( $auto_replace_fr , $auto_replace_to , $data[ 'html_code' ] );
	} else
	{	$pfhtml[ $data[ 'place_num' ]   ] = Str_Replace( $auto_replace_fr , $auto_replace_to , $data[ 'html_code' ] );
	}
}



?>
