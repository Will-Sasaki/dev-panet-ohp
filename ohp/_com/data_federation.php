<?php
$data_federation = Array
(	"me"     => Array( "ip" => "153.126.130.65" , "domain" => "ts610.sares-server.net" )
,	"master" => Array( "ip" => "153.126.130.65" , "domain" => "ts610.sares-server.net" )
#,	"master" => Array( "ip" => "133.242.115.102" , "domain" => "rzcw5yz3.fwsadmin.net" )
#,	"master" => Array( "ip" => "153.127.251.230" , "domain" => "test-admin.fwsadmin.net" )
,	"admin" => Array
#	(	"133.242.115.102" => Array( "ip" => "153.127.251.230" , "domain" => "rzcw5yz3.fwsadmin.net" )
#	,	"153.127.251.230" => Array( "ip" => "153.127.251.230" , "domain" => "test-admin.fwsadmin.net" )
#	(	"153.120.10.24" => Array( "ip" => "153.120.10.24" , "domain" => "ts 6 0 4.sares-server.net" )
	(	"153.126.130.65"  => Array( "ip" => "153.126.130.65"  , "domain" => "ts610.sares-server.net" )
	)
,	"slave" => Array
	(#	Array( "ip" => "153.127.252.96"  , "domain" => "test-slave.fwsadmin.net" )
#	,	Array( "ip" => "153.127.251.230" , "domain" => "test-admin.fwsadmin.net" )
	#,
		Array( "ip" => "133.125.54.84"   , "domain" => "ts609.sares-server.net" )
	,	Array( "ip" => "153.127.59.245"   , "domain" => "ts611.sares-server.net" )
	,	Array( "ip" => "133.125.47.43"    , "domain" => "ts612.sares-server.net" )
	,	Array( "ip" => "153.126.153.158"  , "domain" => "ts613.sares-server.net" )
#	,	Array( "ip" => "153.120.10.22"   , "domain" => "ts602.sares-server.net" )
#	,	Array( "ip" => "153.120.10.24"   , "domain" => "ts 6 0 4.sares-server.net" )
	)
);


#$data_federation[ 'slave' ][] = Array( "ip" => "153.127.59.245"  , "domain" => "ts611.sares-server.net" );
#$data_federation[ 'slave' ][] = Array( "ip" => "133.125.47.43"   , "domain" => "ts612.sares-server.net" );
#$data_federation[ 'slave' ][] = Array( "ip" => "153.126.153.158" , "domain" => "ts613.sares-server.net" );
if ( $_SERVER[ 'REMOTE_ADDR' ] == "42.148.143.159" )
{	
	
}

?>