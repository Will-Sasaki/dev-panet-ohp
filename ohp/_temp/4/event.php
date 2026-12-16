<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 


# ƒCƒxƒ“ƒgî•ñ
$webData->getEventInfo( 0 );


$cmptd = $pdhtml[ $htmlFreePageCode ];


$event_list_part = "";
foreach ( $webData->event_data as $onedat )
{	$tmp_prd = "";
	$tmp_pr_st = "";
	$tmp_pr_ed = "";
	$dds = explode( "-" , $onedat[ 'event_st' ] );
	$wds = Date( "w" , mktime( 0,0,0, (int)$dds[ 1 ] , (int)$dds[ 2 ] , $dds[ 0 ] ) );
	$dde = explode( "-" , $onedat[ 'event_ed' ] );
	$wde = Date( "w" , mktime( 0,0,0, (int)$dde[ 1 ] , (int)$dde[ 2 ] , $dde[ 0 ] ) );
	switch ( $onedat[ 'ev_switch' ] )
	{	case "1":	# 
			$tmp_prd .= Str_Replace( "-" , "/" , $onedat[ 'event_st' ] )."(".$weekday_arr[ $wds ].")";
			$tmp_prd .= "`";
			$tmp_prd .= Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] )."(".$weekday_arr[ $wde ].")";
			$tmp_pr_st .= Str_Replace( "-" , "/" , $onedat[ 'event_st' ] )."(".$weekday_arr[ $wds ].")";
			$tmp_pr_ed .= Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] )."(".$weekday_arr[ $wde ].")";
				break 1;
		
		case "3":	# 
			$tmp_prd .= Str_Replace( "-" , "/" , $onedat[ 'event_st' ] )."(".$weekday_arr[ $wds ].")";
			$tmp_prd .= "`";
			$tmp_pr_st .= Str_Replace( "-" , "/" , $onedat[ 'event_st' ] )."(".$weekday_arr[ $wds ].")";
				break 1;
		
		case "4":	# 
			$tmp_prd .= "`";
			$tmp_prd .= Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] )."(".$weekday_arr[ $wde ].")";
			$tmp_pr_ed .= Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] )."(".$weekday_arr[ $wde ].")";
				break 1;
		
	}
	
	$ev_img = $event_fp_base.$onedat[ 'image_fn' ].".jpg";
	if ( file_exists( $ev_img ) )
	{	$one_event_image_url = $event_url_base.$onedat[ 'image_fn' ].".jpg";
		$one_event_if_image = Str_Replace( "%%%--one_event_image_url--%%%" , $one_event_image_url , $cmptd[ 2 ] );
	} else
	{	$one_event_if_image = "";
	}
	
	$one_event_if_peropd = "";
	if ( $tmp_prd != "" )
	{	$one_event_if_peropd = Str_Replace( Array( "%%%--one_event_period--%%%" ) , Array( $tmp_prd ) , $cmptd[ 3 ] );
	}
	
	if ( $_SERVER[ 'HTTPS' ] == "on" )
	{	$onedat[ 'event_content' ] = Str_Replace( "http://".$shop_data[ 'pc_url' ] , "https://".$shop_data[ 'pc_url' ] , $onedat[ 'event_content' ] );
		#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
		#{	var_dump( $shop_data[ 'pc_url' ] );
		#}
	} else
	{	
	}
	
	$elp_repl_bfr = Array
	(	 "0" => "%%%--one_event_if_image--%%%"
	,	 "1" => "%%%--one_event_title--%%%"
	,	 "2" => "%%%--one_event_content--%%%"
	,	 "3" => "%%%--one_event_period--%%%"
	,	 "4" => "%%%--one_event_start--%%%"
	,	 "5" => "%%%--one_event_end--%%%"
	,	 "6" => "%%%--one_event_id--%%%"
	,	 "7" => "%%%--one_event_if_peropd--%%%"
	);
	$elp_repl_aft = Array
	(	 "0" => $one_event_if_image		# "%%%--one_event_if_image--%%%"
	,	 "1" => $onedat[ 'event_title' ]		# "%%%--one_event_title--%%%"
	,	 "2" => $onedat[ 'event_content' ]		# "%%%--one_event_content--%%%"
	,	 "3" => $tmp_prd		# "%%%--one_event_period--%%%"
	,	 "4" => $tmp_pr_st		# "%%%--one_event_start--%%%"
	,	 "5" => $tmp_pr_ed		# "%%%--one_event_end--%%%"
	,	 "6" => $onedat[ 'event_id' ]		# "%%%--one_event_id--%%%"
	,	 "7" => $one_event_if_peropd		# "%%%--one_event_if_peropd--%%%"
	);
	
	$event_list_part .= Str_Replace( $elp_repl_bfr , $elp_repl_aft , $cmptd[ 1 ] );
}

$mainpart_repl_bfr = Array
(	 "0" => "%%%--event_list_part--%%%"
);
$mainpart_repl_aft = Array
(	 "0" => $event_list_part
);


######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>