<?php
$cmptd = $pdhtml[ $htmlFreePageCode ];

if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}


# ƒCƒxƒ“ƒgî•ñ
$webData->getEventInfo( 0 );

$event_data_repeats = "";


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
		$if_event_image = Str_Replace( "%%%--eventdat_image_url--%%%" , $one_event_image_url , $cmptd[ 2 ] );
	} else
	{	$if_event_image = "";
	}
	
	#if ( $_SERVER[ 'HTTPS' ] == "on" )
	#{
		$onedat[ 'event_content' ] = Str_Replace( "http://".$shop_data[ 'pc_url' ] , "https://".$shop_data[ 'pc_url' ] , $onedat[ 'event_content' ] );
		#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
		#{	var_dump( $shop_data[ 'pc_url' ] );
		#}
	#} else
	#{	
	#}
	
	$elp_repl_bfr = Array
	(	 "0" => "%%%--if_event_image--%%%"
	,	 "1" => "%%%--eventdat_title--%%%"
	,	 "2" => "%%%--eventdat_content--%%%"
	,	 "3" => "%%%--eventdat_period--%%%"
	,	 "4" => "%%%--eventdat_start--%%%"
	,	 "5" => "%%%--eventdat_end--%%%"
	,	 "6" => "%%%--one_event_id--%%%"
	);
	$elp_repl_aft = Array
	(	 "0" => $if_event_image		# "%%%--if_event_image--%%%"
	,	 "1" => $onedat[ 'event_title' ]		# "%%%--eventdat_title--%%%"
	,	 "2" => $onedat[ 'event_content' ]		# "%%%--eventdat_content--%%%"
	,	 "3" => $tmp_prd		# "%%%--eventdat_period--%%%"
	,	 "4" => $tmp_pr_st		# "%%%--eventdat_start--%%%"
	,	 "5" => $tmp_pr_ed		# "%%%--eventdat_end--%%%"
	,	 "6" => $onedat[ 'event_id' ]		# "%%%--one_event_id--%%%"
	);
	
	$event_data_repeats .= Str_Replace( $elp_repl_bfr , $elp_repl_aft , $cmptd[ 1 ] );
}


$mainpart_repl_bfr = Array
(	 "0" => "%%%--event_data_repeats--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $event_data_repeats
);
$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );
######################################### 
include( "/drd/_temp/2/sp/_dtf/templete.php" );
?>