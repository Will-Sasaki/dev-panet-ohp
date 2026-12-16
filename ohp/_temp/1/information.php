<?php
# information
if ( isset( $_REQUEST[ 'order_number' ] )  &&  is_numeric( $_REQUEST[ 'order_number' ] ) )
{
	$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  shop_id = ".$shop_id;
	$where .= "  AND  backup_time is NULL";
	$where .= "  AND  order_number = ".$_REQUEST[ 'order_number' ];
	$where .= "  AND  open_mode in (1,5)";
	$rtn = $mysql->select( "*" , "ShopInformation" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$info_data = $data;
	}
}

if ( !isset( $info_data ) )
{	echo "Page not found";
		exit;
}

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 

$cmptd = $pdhtml[ $htmlFreePageCode ];


$info_banner = "";
if ( $info_data[ 'banner_image' ] != "" )
{	
	$temp_repl_bfr = Array
	(	"1" => "%%%--banner_url--%%%"
	,	"2" => "%%%--info_title--%%%"
	,	"3" => "%%%--info_link--%%%"
	);
	$temp_repl_aft = Array
	(	"1" => $info_data[ 'banner_image' ]		# "%%%--bunner_url--%%%"
	,	"2" => $info_data[ 'info_title' ]		# "%%%--info_title--%%%"
	,	"3" => Str_Replace( "https://".$shop_data[ 'pc_url' ] , "" , $info_data[ 'banner_link' ] )		# "%%%--info_link--%%%"
	);
	$info_banner = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
}



$mainpart_repl_bfr = Array
(	 "0" => "%%%--info_banner--%%%"
,	 "1" => "%%%--info_title--%%%"
,	 "2" => "%%%--info_body--%%%"
);
$mainpart_repl_aft = Array
(	 "0" => $info_banner		# "%%%--info_banner--%%%"
,	 "1" => $info_data[ 'info_title' ]		# "%%%--info_title--%%%"
,	 "2" => $info_data[ 'info_body' ]		# "%%%--info_body--%%%"
);


######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>