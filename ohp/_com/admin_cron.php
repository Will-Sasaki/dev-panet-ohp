<?php
### admin_cron


DEFINE( "DR_MAIN" 		, "/drd/fwsadmin/" );

DEFINE( "IPATH_INI" 	, DR_MAIN."_ini/" );
DEFINE( "IPATH_INC" 	, DR_MAIN."_inc/" );
DEFINE( "IPATH_DTF" 	, DR_MAIN."_dtf/" );

include( IPATH_INI."_import.ini" );
include( IPATH_INC."__lib_import.inc" );

### mysql connect
$mysql = new mysql( $db_addr , $db_user , $db_pass , $db_name );
$mysql->query( "set names sjis" );

?>