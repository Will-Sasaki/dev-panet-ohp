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

include( "/drd/_com/kill_a_kill_ip3.php" );
if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
{	error_reporting( E_ALL );
} else if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.254" )
{	error_reporting( E_ERROR | E_PARSE | E_WARNING );
}

#if ( isset( $htmlFreePageCode )  &&  $htmlFreePageCode == "profile" )
if ( basename( $_SERVER[ 'SCRIPT_FILENAME' ] , ".php" ) == "profile" )
{	if ( isset( $_REQUEST[ 'girl' ] ) )
	{	
		if ( is_string( $_REQUEST[ 'girl' ] )  &&  preg_match( "/%23/" , $_REQUEST[ 'girl' ] ) )
		{	$_REQUEST[ 'girl' ] = SubStr( $_REQUEST[ 'girl' ] , 0 , Strpos( $_REQUEST[ 'girl' ] , "%23" ) );
		} else if ( is_string( $_REQUEST[ 'girl' ] )  &&  preg_match( "/#/" , $_REQUEST[ 'girl' ] ) )
		{	$_REQUEST[ 'girl' ] = SubStr( $_REQUEST[ 'girl' ] , 0 , Strpos( $_REQUEST[ 'girl' ] , "#" ) );
		}
		if ( is_string( $_REQUEST[ 'girl' ] )  &&  preg_match( "/%20/" , $_REQUEST[ 'girl' ] ) )
		{	$_REQUEST[ 'girl' ] = SubStr( $_REQUEST[ 'girl' ] , 0 , Strpos( $_REQUEST[ 'girl' ] , "%20" ) );
		} else if ( is_string( $_REQUEST[ 'girl' ] ) )
		{	$_REQUEST[ 'girl' ] = Trim( $_REQUEST[ 'girl' ] );
		}
		if ( is_string( $_REQUEST[ 'girl' ] ) )
		{	$_REQUEST[ 'girl' ] = Str_Replace( "'" , "" ,  $_REQUEST[ 'girl' ] );
		}
		
		if ( !is_string( $_REQUEST[ 'girl' ] )  ||  strlen( $_REQUEST[ 'girl' ] ) > 10 )
		{	
			if ( !isset( $_SERVER[ 'HTTP_REFERER' ] ) )
			{	$_SERVER[ 'HTTP_REFERER' ] = "";
			}
			
			if ( !preg_match( "/apple-touch-icon/" , $_SERVER[ 'QUERY_STRING' ] )  &&  !preg_match( "/zaiseki\/$/" , $_SERVER[ 'QUERY_STRING' ] ) )
			{	
				$subject = "prof 不正アクセス On ".$_SERVER[ 'SERVER_NAME' ];
				$message = "不正アクセスがありました。\n\n";
				$message .= $_SERVER[ 'SERVER_NAME' ].$_SERVER[ 'PHP_SELF' ]."\n";
				$message .= $_SERVER[ 'QUERY_STRING' ]."\n\n";
				$message .= " referer=".$_SERVER[ 'HTTP_REFERER' ]."\n\n";
				$message .= " ua=".$_SERVER[ 'HTTP_USER_AGENT' ]."\n\n";
				$message .= " ip=".$_SERVER[ 'REMOTE_ADDR' ]."\n\n";
				$message .= " host=".gethostbyaddr( $_SERVER[ 'REMOTE_ADDR' ] )."\n\n";
				
				$from_addr = "webmaster@ts".$sv_code.".sares-server.net";
				$from_name = "[".$sv_code."] prof unjust";
				
				$headers  = "MIME-Version: 1.0 \n" ;
				$headers .= "From: " .
						"".mb_encode_mimeheader (mb_convert_encoding($from_name,"ISO-2022-JP","AUTO")) ."" .
						"<".$from_addr."> \n";
				$headers .= "Reply-To: " .
						"".mb_encode_mimeheader (mb_convert_encoding($from_name,"ISO-2022-JP","AUTO")) ."" .
						"<".$from_addr."> \n";
				$headers .= "Content-Type: text/plain;charset=ISO-2022-JP \n";
				
				$body = mb_convert_encoding($message, "ISO-2022-JP","AUTO");
				
				$sendmail_params  = "-f ".$from_addr;
				
				mb_language("ja");
				$subject = mb_convert_encoding($subject, "ISO-2022-JP","AUTO");
				$subject = mb_encode_mimeheader($subject);
				
				$result = mail("sqlerror@sas-aki.jp", $subject, $body, $headers, $sendmail_params);
				#mb_send_mail("sqlerror@sas-aki.jp",$subject,$message);
				
			}
			
			exit( "Unjust access error." );
		}
		
	}
}


# 
# 		webstart.php
# 
# 全サイトの最初に読み込んで、ディレクトリ設定などをする。
# 

$sdir_arr = explode( "/" , $_SERVER[ 'SCRIPT_FILENAME' ] );
# 0  , 1     , 2          , 3      , 4
# "" , "drd" , [doc_root] , "www"  , ファイル名 or dir
if ( $_SERVER[ 'REMOTE_ADDR' ] == "119.104.123.237" )
{	
#	var_dump( $sdir_arr );
#	echo "\n\n<hr />\n\n";
	
}

if ( preg_match( "/^\/drd\/t01\/happiness-dream\.com\/happiness\//" , $_SERVER[ 'SCRIPT_FILENAME' ] ) )
{	$sdir_arr[ 2 ] = "t03";
	$dual_domain_system = "yes";
} else if ( preg_match( "/^\/drd\/t01\/happiness-dream\.com\/dream\//" , $_SERVER[ 'SCRIPT_FILENAME' ] ) )
{	$sdir_arr[ 2 ] = "t04";
	$dual_domain_system = "yes";
}

if ( isset( $dual_domain_system )  &&  $dual_domain_system == "yes" )
{	
	$sdir_arr[ 3 ] = "www";
	for ( $i = 4;  $i < 9;  $i++ )
	{	$j = ($i + 1);
		if ( isset( $sdir_arr[ $j ] ) )
		{	$sdir_arr[ $i ] = $sdir_arr[ $j ];
		} else
		{	unset( $sdir_arr[ $i ] );
				break 1;
		}
	}
	
}



######################################################################
### Setting of directory path

# Base directory
DEFINE( "DR_MAIN" 		, "/".$sdir_arr[ 1 ]."/".$sdir_arr[ 2 ]."/" );

# cls directory
DEFINE( "IPATH_CLS" 	, "/".$sdir_arr[ 1 ]."/_lib/cls/" );
# fnc directory
DEFINE( "IPATH_FNC" 	, "/".$sdir_arr[ 1 ]."/_lib/fnc/" );


# The directory which stores the config file
DEFINE( "IPATH_INI" 	, DR_MAIN."_ini/" );
# The directory which stores the include script file
DEFINE( "IPATH_INC" 	, DR_MAIN."_inc/" );
# The directory which stores the design template file
DEFINE( "IPATH_DTF" 	, DR_MAIN."_dtf/" );
######################################################################



######################################################################
### Import lib

# mysqlクラス読み込み
require_once( IPATH_CLS."mysql.cls" );

# htmlオプション作成クラス読み込み
require_once( IPATH_CLS."makeFormOption.cls" );

# 便利なものｗ
require_once( IPATH_FNC."DeliveryQueryMake.fnc" );

# 便利なもの２ｗ
require_once( IPATH_CLS."InitializeVar.cls" );

# mbconvert
require_once( IPATH_FNC."mb_convert.fnc" );

# 可逆暗号化
require_once( IPATH_CLS."ryo62n.cls" );
require_once( IPATH_CLS."ryo36n.cls" );

######################################################################



######################################################################
### Import ini

	# DBの接続情報が入っている。
include( "/drd/fwsadmin/_ini/db_config.ini" );

	# 女の子関係の情報が入っている。
include( "/drd/fwsadmin/_ini/girl_prof.ini" );

	# この収容サーバー内の基本設定が入っている。
include( IPATH_INI."shop_config.ini" );

######################################################################

# 管理からの遷移は、refererを消す
#if ( $_SERVER[ 'REMOTE_ADDR' ] == "14.14.224.202" )
#{
	if ( isset( $_SERVER[ 'HTTP_REFERER' ] )  &&  $_SERVER[ 'HTTP_REFERER' ] != "" )
	{	if ( preg_match( "/rzcw5yz3\.fwsadmin\.net\//" , $_SERVER[ 'HTTP_REFERER' ] ) )
#	{	if ( preg_match( "/\.fwsadmin\.net\//" , $_SERVER[ 'HTTP_REFERER' ] ) )
		{	$_SERVER[ 'HTTP_REFERER' ] = "";
			#unset( $universal_ad );
			
		}
	}
#}

######################################################################

# SSL対応(171026)
$nowdt = (int)Date( "YmdHi" );
#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161"  &&  $nowdt >= 201712140400 )
#if ( $nowdt >= 201802141059 )
#{	
#$https_shop = Array(2,3,4,5,6,7,8,9,10,12,13,14,15,16,17,18,20,24);
#} else
#{	
#$https_shop = Array(8,9,10,12,13,14,15,16,17,18,24);
#}
$https_shop = Array(2,3,4,5,6,7,8,9,10,12,13,14,15,16,17,18,19,20,22,23,24,25,26,27,28,29,30,32,33,34,35,36,37,38,39);

if ( in_array( $shop_id , $https_shop ) )
{	
	#if ( in_array( $_SERVER[ 'HTTP_HOST' ] , Array( "annex-japan.com" , "www.annex-japan.com" ) ) )
	if ( $_SERVER[ 'HTTP_HOST' ] == "ft2.jr-renai.com" )
	{	
		
	} else if ( isset( $_SERVER[ 'HTTPS' ] )  &&  $_SERVER[ 'HTTPS' ] != "on" )
	{	
		$tmp_dom_arr = explode( "." , $_SERVER[ 'HTTP_HOST' ] );
		if ( Count( $tmp_dom_arr ) == 2 )
		{	$repl_domain = "www.".$_SERVER[ 'HTTP_HOST' ];
		} else
		{	$repl_domain = $_SERVER[ 'HTTP_HOST' ];
		}
		$loc_url = "https://".$repl_domain.$_SERVER[ 'REQUEST_URI' ];
		
		header( "HTTP/1.1 301 Moved Permanently" ); 
		header( "Location: ".$loc_url ); 
			exit;
		
		if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
		{	
			
		}
		
	} else
	{	
		$tmp_dom_arr = explode( "." , $_SERVER[ 'HTTP_HOST' ] );
		if ( Count( $tmp_dom_arr ) == 2  &&  $_SERVER[ 'HTTP_HOST' ] != "kasukabe-annex.com" )
		{	$repl_domain = "www.".$_SERVER[ 'HTTP_HOST' ];
			$loc_url = "https://".$repl_domain.$_SERVER[ 'REQUEST_URI' ];
			
			#header( "HTTP/1.1 301 Moved Permanently" ); 
			header( "Location: ".$loc_url ); 
				exit;
		}
	}
}

if ( in_array( $shop_id , Array( 3,4 ) ) )
{	
	if ( !isset( $renewal_flag ) )
	{	include( "/drd/t0".$shop_id."/_inc/renewal_redirect.php" );
	}
	
}

if ( $_SERVER[ 'REMOTE_ADDR' ] == "61.26.93.228" )
{
/*
	echo "<!-- \n";
	
	echo $_SERVER[ 'HTTPS' ]."\n";
	
	echo $_SERVER[ 'HTTP_HOST' ]."\n";
	
	echo $_SERVER[ 'PHP_SELF' ]."\n";
	
	$tmp_dom_arr = explode( "." , $_SERVER[ 'HTTP_HOST' ] );
	echo Count( $tmp_dom_arr )."\n";
	
	var_dump( $_SERVER );
	echo "\n";
	
	echo " -->\n";
*/
}

######################################################################

#if ( $_SERVER[ 'REMOTE_ADDR' ] == "119.172.217.67" )
#{	
	
	if ( preg_match( "/\?/" , basename( $_SERVER[ 'REQUEST_URI' ] ) ) )
	{	list( $ac_baseurl , $ac_query ) = explode( "?" , basename( $_SERVER[ 'REQUEST_URI' ] ) );
	} else
	{	$ac_baseurl = basename( $_SERVER[ 'REQUEST_URI' ] );
		$ac_query = "";
	}
	
	if ( preg_match( "/\./" , $ac_baseurl ) )
	{	list( $ac_filename , $ac_extension ) = explode( "." , $ac_baseurl );
	} else
	{	$ac_filename = $ac_baseurl;
		$ac_extension = "";
	}
	if ( $ac_extension == "php" )
	{	$ac_correct_url = Str_Replace( ".php" , ".html" , $_SERVER[ 'REQUEST_URI' ] );
		
		header( "HTTP/1.1 301 Moved Permanently" );
		header( "Location: ".$ac_correct_url ); 
			exit;
		
	}
	
#}


######################################################################

### mysql connect
$mysql = new mysql( $db_addr , $db_user , $db_pass , $db_name );
$mysql->query( "set names sjis" );


#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249"
#   	||  $_SERVER[ 'REMOTE_ADDR' ] == "117.55.68.10"
#   )
#{
	$locationflag = "0";

if ( !isset( $forceNoRedirectOK )  ||  $forceNoRedirectOK != "yes" )
{	
	if ( $_SERVER[ 'HTTP_HOST' ] == "renai-yokohama.com"  ||  $_SERVER[ 'HTTP_HOST' ] == "www.renai-yokohama.com" )
	{	$autoLocationDisableFlag = true;
		
	} else
	{	include( "/drd/_com/uachk.inc" );
	}
	
}

#} else
#{	$locationflag = "1";
#}
/*
include( "/drd/_com/uachk.inc" );
*/

if ( $shop_id == 11  ||  $shop_id == 21 )
{	
#	include_once( "/drd/_com/age_verification.php" );
}


### 店舗データを取り出す。
$rtn = $mysql->select( "*" , "ShopData" , "shop_id = ".$shop_id );
$shop_data = mysqli_fetch_assoc( $rtn );


### build_flagなどによってurlのベースを変える
$photo_url_base = "./photo/";
$photo_fp_base = "./photo/";
$event_url_base = "./event/";
$event_fp_base = "./images/event/";

if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
{#	error_reporting( E_ALL );
}

### 主に女の子データを中心にサイト情報を生成するもの
#if ( isset( $makeDebug ) )
if ( $shop_id == 11 )
{	
	require_once( "/drd/_com/webDataGet.cls" );
#	require_once( "/drd/_com/webDataGet_dev.cls" );
	$webData = new webDataGet( $shop_id );
} else
{
	require_once( "/drd/_com/webDataGet.cls" );
	$webData = new webDataGet( $shop_id );
}


# meta情報取得
include( "/drd/_com/meta.inc" );

# 店舗ごとの共通処理・データ
include_once( DR_MAIN."second.php" );

# html宣言や、head内のテンプレートを取得
include( IPATH_INC."html_base_template.inc" );

?>