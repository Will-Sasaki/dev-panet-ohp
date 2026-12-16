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
if ( !isset( $_SERVER[ 'HTTP_REFERER' ] ) )
{	$_SERVER[ 'HTTP_REFERER' ] = "";
} else if ( strlen( $_SERVER[ 'HTTP_REFERER' ] ) > 238 )
{	$_SERVER[ 'HTTP_REFERER' ] = SubStr( $_SERVER[ 'HTTP_REFERER' ] , 0 , 238 );
}
if ( !isset( $_SERVER[ 'HTTP_USER_AGENT' ] ) )
{	$_SERVER[ 'HTTP_USER_AGENT' ] = "";
}

include( "/drd/_com/kill_a_kill_ip3.php" );
if ( isset( $_REQUEST[ 'adv' ] )  &&  (!is_string( $_REQUEST[ 'adv' ] )  ||  Strlen( $_REQUEST[ 'adv' ] ) > 17  ||  preg_match("/A=0/" , $_REQUEST[ 'adv' ])) )
{	
	
	$subject = "adv 不正アクセス? On ".$_SERVER[ 'SERVER_NAME' ];
	$message = "adv entrance 不正アクセスがありました。\n\n";
	$message .= $_SERVER[ 'SERVER_NAME' ].$_SERVER[ 'PHP_SELF' ]."\n";
	$message .= $_SERVER[ 'QUERY_STRING' ]."\n\n";
	$message .= " referer=".$_SERVER[ 'HTTP_REFERER' ]."\n\n";
	$message .= " ua=".$_SERVER[ 'HTTP_USER_AGENT' ]."\n\n";
	$message .= " ip=".$_SERVER[ 'REMOTE_ADDR' ]."\n\n";
	$message .= " host=".gethostbyaddr( $_SERVER[ 'REMOTE_ADDR' ] )."\n\n";
	
	$from_addr = "webmaster@ts".$sv_code.".sares-server.net";
	$from_name = "[".$sv_code."] adv unjust";
	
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
	
		exit( "Unjust access error." );
	
}

/*
PRにアクセスされた時の処理。
-------------------------------------------------------------------------
$sdir_arr = explode( "/" , $_SERVER[ 'SCRIPT_FILENAME' ] );
DEFINE( "DR_MAIN" 		, "/".$sdir_arr[ 1 ]."/".$sdir_arr[ 2 ]."/" );
DEFINE( "IPATH_CLS" 	, "/".$sdir_arr[ 1 ]."/_lib/cls/" );
DEFINE( "IPATH_FNC" 	, "/".$sdir_arr[ 1 ]."/_lib/fnc/" );
DEFINE( "IPATH_INI" 	, DR_MAIN."_ini/" );
include( IPATH_INI."shop_config.ini" );
-------------------------------------------------------------------------
↑の処理の後、このファイルを読み込む。

adv分析

各種情報分析
`ac_ua` ユーザーエージェント
`ac_ip` IP
`ac_hr` リファラ

アクセス情報をログ入力。
AdvTopAccessLog


該当ページへロケーション

*/
$mobileViewOKIP = Array();
require_once( IPATH_CLS."mysql.cls" );
require_once( IPATH_CLS."ryo62n.cls" );
require_once( IPATH_FNC."mb_convert.fnc" );
include( "/drd/fwsadmin/_ini/db_config.ini" );

$toppage_list = Array
(	"1" => "認証画面"
,	"2" => "TOPページ"
,	"9" => "フリーパス"
);

### mysql connect
$mysql = new mysql( $db_addr , $db_user , $db_pass , $db_name );
$mysql->query( "set names sjis" );

$set = Array();

if ( isset( $_REQUEST[ 'adv' ] ) )
{	
	$_REQUEST[ 'adv' ] = Str_Replace( "'" , "" , $_REQUEST[ 'adv' ] );
	$_REQUEST[ 'adv' ] = Str_Replace( '"' , '' , $_REQUEST[ 'adv' ] );
	
	$set[ 'adv_code' ] = "'".$_REQUEST[ 'adv' ]."'";
	$adv_code = $_REQUEST[ 'adv' ];
	
	$rtn = $mysql->select( "top_file,top_path" , "AdvCode" , "shop_id = ".$shop_id."  AND  adv_code = ".$set[ 'adv_code' ] );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$top_loc = $data[ 'top_file' ];
		$top_path = $data[ 'top_path' ];
	}
	
	$rtn = $mysql->select( "shop_id,pc_url,sp_url" , "ShopData" , "shop_id = ".$shop_id );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$shop_data = $data;
	}
	
} else
{	$set[ 'adv_code' ] = "'und'";
	$adv_code = "und";
	
}



if ( !isset( $top_loc )  ||  $top_loc == ""  ||  !isset( $toppage_list[ $top_loc ] ) )
{	$top_loc = "1";
}

$ua = $_SERVER[ 'HTTP_USER_AGENT' ];

$set[ 'shop_id' ] = $shop_id;
$set[ 'ac_date' ] = "'".Date( "Y-m-d" )."'";
$set[ 'ac_time' ] = "'".Date( "Y-m-d H:i:s" )."'";

$set[ 'ac_ua' ] = "'".$ua."'";
$set[ 'ac_ip' ] = "'".$_SERVER[ 'REMOTE_ADDR' ]."'";
if ( isset( $_SERVER[ 'HTTP_REFERER' ] ) )
{	$set[ 'ac_hr' ] = "'".$_SERVER[ 'HTTP_REFERER' ]."'";
} else
{	$set[ 'ac_hr' ] = "''";
}


if (preg_match('/^DoCoMo/', $ua)) {
	$mobileredirect = "mobile";
	$set[ 'ac_device' ] = "2";
// au
} elseif (preg_match('/^KDDI-|^UP\.Browser/',$ua)) {
	$mobileredirect = "mobile";
	$set[ 'ac_device' ] = "2";
// SoftBank
} elseif (preg_match('#^J-(PHONE|EMULATOR)/|^(Vodafone/|MOT(EMULATOR)?-[CV]|SoftBank/|[VS]emulator/)#', $ua)) {
	$mobileredirect = "mobile";
	$set[ 'ac_device' ] = "2";
// Willcom
} elseif (preg_match('/(DDIPOCKET|WILLCOM);/', $ua)) {
	$mobileredirect = "mobile";
	$set[ 'ac_device' ] = "2";
// e-mobile
} elseif (preg_match('#^(emobile|Huawei|IAC)/#', $ua)) {
	$mobileredirect = "mobile";
	$set[ 'ac_device' ] = "2";
// スマートフォン
} elseif (preg_match('#\b(iP(hone|od);|Android )|dream|blackberry9500|blackberry9530|blackberry9520|blackberry9550|blackberry9800|CUPCAKE|webOS|incognito|webmate#', $ua)) {
	$mobileredirect = "sphone";
	$set[ 'ac_device' ] = "3";
// モバイル端末
} elseif (preg_match('#(^Nokia\w+|^BlackBerry[0-9a-z]+/|^SAMSUNG\b|Opera Mini|Opera Mobi|PalmOS\b|Windows CE\b)#', $ua)) {
	$mobileredirect = "mobile";
	$set[ 'ac_device' ] = "2";
} elseif ( in_array( $_SERVER[ 'REMOTE_ADDR' ] , $mobileViewOKIP ) ) {
	$mobileredirect = "mobile";
	$set[ 'ac_device' ] = "2";
// PC	
} else {
	$mobileredirect = "pc";
	$set[ 'ac_device' ] = "1";
}

if ( in_array( $shop_id , Array( 3,4,5,9,10,12,16,17,18,19,22,32,34 ) ) )
{
$mobileredirect = "pc";
}

if ( isset( $shop_data )  &&  $shop_data != 2 )
{
$mobileredirect = "pc";
}


if ( !isset( $_COOKIE[ 'advpr' ] ) )
{	
	
#	$url = "http://v01df.fwsadmin.net/pr_federation.php?s=".$sv_code;
	$url = "http://ts610.sares-server.net/pr_federation.php?s=".$sv_code;
	
#	$postfields = Array
#	(	"set" => $set
#	);
	$postfields = Array();
	foreach ( $set as $key => $val )
	{	$postfields[ 'set['.$key.']' ] = $val;
	}
	
	#var_dump($postfields);
	#exit;
	
	$ch = curl_init();
	curl_setopt( $ch , CURLOPT_URL , $url );
	curl_setopt( $ch , CURLOPT_POST , 1 );
	curl_setopt( $ch , CURLOPT_RETURNTRANSFER , TRUE );
	curl_setopt( $ch , CURLOPT_POSTFIELDS , $postfields );
	$result = curl_exec( $ch );
	
	unset( $ch );
	
	# http://v610t98.fwsadmin.net/pr/?adv=prtest
	
	if ( is_numeric( $result ) )
	{	
		$ins_id = $result;
		
	} else
	{	
		$str = $result."\n\n";
		foreach ( $set as $key => $val )
		{	
			$str .= "\"".$key."\" => ".$val."\n";
			
		}
		
		$subject = "[error] pr_federation";
		
		$from_addr = "webmaster@ts".$sv_code.".sares-server.net";
		
		$headers  = "MIME-Version: 1.0 \n" ;
		$headers .= "From: " .
				"".mb_encode_mimeheader (mb_convert_encoding($subject,"ISO-2022-JP","AUTO")) ."" .
				"<".$from_addr."> \n";
		$headers .= "Reply-To: " .
				"".mb_encode_mimeheader (mb_convert_encoding($subject,"ISO-2022-JP","AUTO")) ."" .
				"<".$from_addr."> \n";
		$headers .= "Content-Type: text/plain;charset=ISO-2022-JP \n";
		
		$body = mb_convert_encoding($str, "ISO-2022-JP","AUTO");
		
		$sendmail_params  = "-f ".$from_addr;
		
		mb_language("ja");
		$subject = mb_convert_encoding($subject, "ISO-2022-JP","AUTO");
		$subject = mb_encode_mimeheader($subject);
		
		$mailsend = mail("df_log@sas-aki.jp", $subject, $body, $headers, $sendmail_params);
		
		
		
	}
	
	#$mysql->insert( "AdvTopAccessLog" , $set );
	#$ins_id = mysqli_insert_id();
	// ログinsert完了
	
	setcookie( "advpr" , $adv_code , time()+60*60 , "/" );
	setcookie( "advei" , ryo62n::encode( $ins_id ) , time()+24*60*60 , "/" );
	
}



$dom_arr = explode( "." , $domain );
if ( $shop_id == "3" )
{	$loc_dom = "www.happiness-dream.com/happiness";
} else if ( $shop_id == "4" )
{	$loc_dom = "www.happiness-dream.com/dream";
} else if ( Count( $dom_arr ) == 3 )
{	$loc_dom = $domain;
} else
{	$loc_dom = "www.".$domain;
}


if ( $top_loc == "9" )
{	
	$loc_url = "https://".$loc_dom."/".$top_path;
	
	if ( $adv_code != "und" )
	{
		if ( strpos( $loc_url , "?" ) == false )
		{	$loc_url .= "?";
		} else
		{	$loc_url .= "&";
		}
		$loc_url .= "adv=".$adv_code;
		if ( isset( $ins_id ) )
		{	$loc_url .= "&ai=".$ins_id;
		}
	}
	
} else
{	
	switch ( $mobileredirect )
	{	case "mobile":
			$base_url = "https://".$loc_dom."/".$mobilePageDirectory."/";
				break 1;
		
		case "sphone":
			$base_url = "https://".$loc_dom."/sp/";
			if ( $top_loc == "2" )
			{	
				
			}
				break 1;
		
		case "pc":
		default:
			$base_url = "https://".$loc_dom."/";
				break 1;
		
	}
	
	if ( $top_loc == "2" )
	{	if ( $mobileredirect == "sphone" )
		{	$loc_url = $base_url.$smartPhoneTopPage;
		} else
		{	$loc_url = $base_url."top.html";
		}
	} else
	{	$loc_url = $base_url;
	}
	
	
	if ( $adv_code != "und" )
	{
		$loc_url .= "?adv=".$adv_code;
		if ( isset( $ins_id ) )
		{	$loc_url .= "&ai=".$ins_id;
		}
	}
	
	
}


header( "Location: ".$loc_url );


?>