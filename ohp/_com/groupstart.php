<?php
include( "/drd/_com/sv_code.ini" );
if ( !isset( $_SERVER[ 'HTTPS' ] ) )
{	$_SERVER[ 'HTTPS' ] = "";
}
if ( !isset( $_SERVER[ 'HTTP_USER_AGENT' ] ) )
{	$_SERVER[ 'HTTP_USER_AGENT' ] = "";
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

# violence削除
#$t06_20130829 = "1";
#if ( isset( $_COOKIE[ "t06_20130829" ] )  ||  ( (int)Date( "YmdHis" ) >= "20130829220000" ) )
#{	$t06_20130829 = "1";
#

# pafucheri追加
$t19_20130924 = "1";
#if ( isset( $_COOKIE[ "t19_20130924" ] ) )
#{	$t19_20130924 = "1";
#}

# 
# 		webstart.php
# 
# 全サイトの最初に読み込んで、ディレクトリ設定などをする。
# 

$sdir_arr = explode( "/" , $_SERVER[ 'SCRIPT_FILENAME' ] );
# "" , "drd" , [doc_root] , "www"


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
# The directory which stores the template file
DEFINE( "IPATH_SRC" 	, DR_MAIN."_src/" );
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
include( IPATH_INI."main_config.ini" );

######################################################################
### SSL

$nowdt = (int)Date( "YmdHi" );

#if ( $ss_id == 6  &&  $nowdt >= 201712260300  &&  $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
if ( $ss_id == 6 )
{	
	if ( $_SERVER[ 'HTTPS' ] != "on" )
	{	
		$repl_domain = "www.renai-group.com";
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
		if ( Count( $tmp_dom_arr ) == 2 )
		{	$repl_domain = "www.".$_SERVER[ 'HTTP_HOST' ];
			$loc_url = "https://".$repl_domain.$_SERVER[ 'REQUEST_URI' ];
			
			#header( "HTTP/1.1 301 Moved Permanently" ); 
			header( "Location: ".$loc_url ); 
				exit;
		}
	}
	
} else if ( $ss_id == 5 )
{	
	
	if ( $_SERVER[ 'HTTPS' ] != "on" )
	{	
		$repl_domain = "www.happiness-group.com";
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
		if ( Count( $tmp_dom_arr ) == 2 )
		{	$repl_domain = "www.".$_SERVER[ 'HTTP_HOST' ];
			$loc_url = "https://".$repl_domain.$_SERVER[ 'REQUEST_URI' ];
			
			#header( "HTTP/1.1 301 Moved Permanently" ); 
			header( "Location: ".$loc_url ); 
				exit;
		}
	}
	
	
} else if ( $ss_id == 10 )
{	
	
	if ( $_SERVER[ 'HTTPS' ] != "on" )
	{	
		$repl_domain = "www.2980group.com";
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
		if ( Count( $tmp_dom_arr ) == 2 )
		{	$repl_domain = "www.".$_SERVER[ 'HTTP_HOST' ];
			$loc_url = "https://".$repl_domain.$_SERVER[ 'REQUEST_URI' ];
			
			#header( "HTTP/1.1 301 Moved Permanently" ); 
			header( "Location: ".$loc_url ); 
				exit;
		}
	}
	
	
}



######################################################################

### mysql connect
$mysql = new mysql( $db_addr , $db_user , $db_pass , $db_name );
$mysql->query( "set names sjis" );



### 店舗データを取り出す。
$rtn = $mysql->select( "*" , "GroupData" , "group_id = ".$group_id );
$group_data = mysqli_fetch_assoc( $rtn );


# 結構共通
if ( $sdir_arr[ 4 ] != "index.php" )
{	# 表紙だけは別処理
	
	if ( $sdir_arr[ 5 ] == "top.php"  ||  $sdir_arr[ 5 ] == "top.html" )
	{	$kaisou = "";
		$srcbasename = "top";
	} else
	{	$kaisou = "../";
		if ( !isset( $sdir_arr[ 6 ] )  ||  $sdir_arr[ 6 ] == "index.php" )
		{	$srcbasename = $sdir_arr[ 5 ];
		} else
		{	$srcbasename = $sdir_arr[ 5 ]."__".Str_Replace( Array(".php",".html") , Array("","") , $sdir_arr[ 6 ] );
		}
		
	}
	
	
	
	
	# グループごとの共通処理・データ
	include_once( DR_MAIN."second.php" );
	
	if ( file_exists( IPATH_INI."common_".$sdir_arr[ 4 ].".ini" ) )
	{	include( IPATH_INI."common_".$sdir_arr[ 4 ].".ini" );
	}
	
	$topics_proc = Array
	(	"1" => "が入店しました。"
	,	"2" => "の写真を掲載しました。"
	,	"5" => "の写真を更新しました。"
	,	"7" => "の女の子情報を更新しました。"
	#,	"" => ""
	);
	
	
	
	if ( isset( $shop_list ) )
	{	
		$shop_all = Array();
		
#		if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
#		{	$shop_list[] = 1;
#			
#		}
		
		$rtn = $mysql->select( "*" , "ShopData" , "shop_id in (".implode( "," , $shop_list ).")" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$shop_all[ $data[ 'shop_id' ] ] = $data;
		}
		
	}
	
	
	
	# Icon名
	$icon_name = Array();
	$rtn = $mysql->select( "*" , "GirlTypeGroup" , "group_id = ".$group_id );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$icon_name[ $data[ 'order_number' ] ] = $data[ 'gtype_name' ];
	}
	
	
	# 静的部分編集
	$auto_replace_fr = Array();
	$auto_replace_to = Array();
	
	$auto_replace_fr[] = "%%--end_textarea--%%";
	$auto_replace_to[] = "</textarea>";
	
	$page_name = Str_Replace( $base_dir , "" , $_SERVER[ 'SCRIPT_FILENAME' ] );
	
	
	# テンプレート取得
	$clm = "page_mode,page_name,place_num,html_code";
	
	$where = "ss_id = ".$ss_id;
	$where .= "  AND  page_name in ('__temp','".$page_name."')";
	# $where .= "  AND  page_name in ('__sp_temp','__temp','".$page_name."')";
	
	$rtn = $mysql->select( $clm , "SSPageHtml" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	if ( $data[ 'page_name' ] == "__temp" )
		{	$temphtml[ $data[ 'place_num' ] ] = Str_Replace( $auto_replace_fr , $auto_replace_to , $data[ 'html_code' ] );
#		} else if ( $data[ 'page_name' ] == "__sp_temp" )
#		{	$spthtml[ $data[ 'place_num' ] ] = Str_Replace( $auto_replace_fr , $auto_replace_to , $data[ 'html_code' ] );
		} else if ( $data[ 'page_mode' ] == "5" )
		{	$pdhtml[ $data[ 'place_num' ]   ] = Str_Replace( $auto_replace_fr , $auto_replace_to , $data[ 'html_code' ] );
		} else
		{	$pfhtml[ $data[ 'place_num' ]   ] = Str_Replace( $auto_replace_fr , $auto_replace_to , $data[ 'html_code' ] );
		}
	}
	
	
#	if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
#	{	
	if ( isset( $special_src_path )  &&  file_exists( $special_src_path ) )
	{	
		include( $special_src_path );
	} else
	{	
		include( IPATH_SRC.$srcbasename.".php" );
	}
/*
	} else
	{	
		
		# アクセスされたファイルの処理
		$srcname = Str_Replace( Array(".php",".html") , Array("","") , $sdir_arr[ 5 ] );
		include( IPATH_SRC.$srcname.".php" );
		
	}
*/
	
	
#	include( "/drd/_com/google_analytics_pc.inc" );
	
	### mysql disconnect
	$mysql->destructor();
	unset( $mysql );
	echo "</body>\n";
	echo "</html>\n";
}


?>
