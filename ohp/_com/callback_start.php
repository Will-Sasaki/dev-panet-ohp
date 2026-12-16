<?php
if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
{	error_reporting( E_ALL );
}

# violence削除
#$t06_20130829 = "1";
#if ( isset( $_COOKIE[ "t06_20130829" ] )  ||  ( (int)Date( "YmdHis" ) >= "20130829220000" ) )
#{	$t06_20130829 = "1";
#}

# pafucheri追加
$t19_20130924 = "1";


$sdir_arr = explode( "/" , $_SERVER[ 'SCRIPT_FILENAME' ] );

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


### mysql connect
$mysql = new mysql( $db_addr , $db_user , $db_pass , $db_name );
$mysql->query( "set names sjis" );



### 店舗データを取り出す。
$rtn = $mysql->select( "*" , "GroupData" , "group_id = ".$group_id );
$group_data = mysqli_fetch_assoc( $rtn );


# 結構共通
#if ( $sdir_arr[ 4 ] != "index.php" )
#{
	if ( $sdir_arr[ 5 ] == "top.php"  ||  $sdir_arr[ 5 ] == "top.html" )
	{	$kaisou = "";
	} else
	{	$kaisou = "../";
	}
	
	
	
	
	# グループごとの共通処理・データ
	include_once( DR_MAIN."second.php" );
	
	#include( IPATH_INI."common_".$sdir_arr[ 4 ].".ini" );
	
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
	
#}

?>
