<?php
#echo "ただ今、緊急メンテナンス中です。";
#exit;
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
/*
http://tomehachi.sakura.ne.jp/blog/archives/402
http://d.hatena.ne.jp/const/20150602/p1

Mozilla/5.0 (X11; Linux x86_64; rv:10.0) Gecko/20150101 Firefox/44.0 (Chrome)
Mozilla/5.0 (X11; Linux x86_64; rv:10.0) Gecko/20150101 Firefox/47.0 (Chrome)

http://yaplog.jp/bellstek/archive/49
*/
if  (  $_SERVER[ 'HTTP_USER_AGENT' ] == "Mozilla/5.0 (X11; Linux x86_64; rv:10.0) Gecko/20150101 Firefox/44.0 (Chrome)"
	|| $_SERVER[ 'HTTP_USER_AGENT' ] == "Mozilla/5.0 (X11; Linux x86_64; rv:10.0) Gecko/20150101 Firefox/47.0 (Chrome)"
	)
{	exit( "ng" );
	
	
}


if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
{	error_reporting( E_ALL );
#} else if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.254" )
#{	error_reporting( E_ERROR | E_PARSE | E_WARNING );
}
error_reporting( E_ERROR | E_PARSE | E_WARNING );
/*
	*******_fwsadmin_com.php

common file
*/


######################################################################
### Setting of directory path

# Base directory
DEFINE( "DR_MAIN" 		, "/drd/fwsadmin/" );

# Access analysis
DEFINE( "MOGURA_PATH" 	, DR_MAIN."admin/mogura/" );

# The directory which stores the config file
DEFINE( "IPATH_INI" 	, DR_MAIN."_ini/" );

# The directory which stores the include script file
DEFINE( "IPATH_INC" 	, DR_MAIN."_inc/" );

# The directory which stores the design template file
DEFINE( "IPATH_DTF" 	, DR_MAIN."_dtf/" );


######################################################################


######################################################################
### Common import

# import config file
include( IPATH_INI."_import.ini" );

# import class & function file
include( IPATH_INC."__lib_import.inc" );

######################################################################




######################################################################

### mysql connect
$mysql = new mysql( $db_addr , $db_user , $db_pass , $db_name );
$mysql->query( "set names sjis" );


### Authentication process
# $AdminUser_data
include( IPATH_INC."_authentication.inc" );

	if ( $AdminUser_data->adm_rank == "9"  ||  in_array( $AdminUser_data->adm_no , Array( 215 , 214 ) ) )
	{
### side menu maker
# $sideMenu
include( IPATH_INC."_funcmenu_ls.inc" );

### html template
# $html_temp
include( IPATH_INC."_html_template_ls.inc" );
	} else
	{
### side menu maker
# $sideMenu
include( IPATH_INC."_funcmenu.inc" );

### html template
# $html_temp
include( IPATH_INC."_html_template.inc" );
	}



$special_function_user_adm_no = Array
(	"1" # StudioARES
,	"215" # will＠sas-test
,	"79" # nagase
,	"41" # 永井@パネット
);

?>