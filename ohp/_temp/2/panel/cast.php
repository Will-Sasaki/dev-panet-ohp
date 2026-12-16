<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}
$cmptd = $pdhtml[ $htmlFreePageCode ];
$ContentsMainPart = $pdhtml[ $htmlFreePageCode ][ 0 ];


# 出勤データ用
$this_week = $webData->getScheDateArray();

$webData->getGirlBasicOrder();

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] );

$webData->getGirlDataList( "all" );
$allstar = $webData->getAllGirlOrder();

$webData->getScheGirlList();
$webData->getNextFullScheduleAll( $this_week );

$webData->addFullFromAllId();
#$webData->girlFullDataConvert( Array( "DataPhoto" , "TypeIcon" ) );
#$webData->girlFullDataConvert( Array( "TypeIcon" ) );
$webData->girlFullDataConvert(  );
$webData->getGirlPlayInfo( $allstar );


$gphoto = Array();
$fr = "/drd/".$shop_data[ 'doc_root' ]."/www";

if ( Count( $allstar ) > 0 )
{	
	$nowdate = Date( "Ymd" );
	$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  girl_id in (".implode( "," , $allstar ).")";
	$where .= "  AND  limit_date_st <= ".$nowdate;
	$where .= "  AND  limit_date_ed >= ".$nowdate;
	
	$limit_girl = Array();
	$rtn = $mysql->select( "*" , "PanelPhotoLimited" , $where , " ORDER BY priority DESC" );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$limit_girl[] = $data[ 'girl_id' ];
		
		$tmp_photo = Array();
		$tmp_def = "";
		for ( $i = 1;  $i <= 9;  $i++ )
		{	if ( $data[ 'photo'.$i ] != "" )
			{	$fd = "/photo/".$webData->girl_data[ $data[ 'girl_id' ] ][ 'photo_key' ]."/";
				$fn = "p".$data[ 'priority' ]."_".$data[ 'photo'.$i ].".jpg";
				if ( file_exists( $fr.$fd.$fn ) )
				{	$tmp_photo[] = $dual_domain_dir.$fd.$fn;
				}
			}
		}
		$gphoto[ $data[ 'girl_id' ] ] = $tmp_photo;
	}
	
	$basic_girl = Array();
	foreach ( $allstar as $onegid )
	{	if ( !in_array( $onegid , $limit_girl ) )
		{	$basic_girl[] = $onegid;
		}
	}
	
	$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  girl_id in (".implode( "," , $basic_girl ).")";
	#$where = "girl_id in (".implode( "," , $allstar ).")";
	
	$rtn = $mysql->select( "*" , "PanelGirlPhoto" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$tmp_photo = Array();
		$tmp_def = "";
		for ( $i = 1;  $i <= 9;  $i++ )
		{	if ( $data[ 'photo'.$i ] != "" )
			{	$fd = "/photo/".$webData->girl_data[ $data[ 'girl_id' ] ][ 'photo_key' ]."/";
				$fn = "p_".$data[ 'photo'.$i ].".jpg";
				if ( file_exists( $fr.$fd.$fn ) )
				{	$tmp_photo[] = $dual_domain_dir.$fd.$fn;
				}
			}
		}
		$gphoto[ $data[ 'girl_id' ] ] = $tmp_photo;
	}
}


# ランキングデータ
$webData->getFreeRankingTop();
foreach ( $webData->free_rank as $oneranking )
{	$j = 1;
	for ( $i = 1;  $i <= 5;  $i++ )
	{	if ( (int)$oneranking[ 'ranking_'.$i ] > 0 )
		{	$ranking_girl[ $oneranking[ 'ranking_'.$i ] ] = $j;
			$j++;
		}
	}
}

$shopPlayInfo = $webData->shopPlayInfoGet();

$timenum = Array( "early_shift" => "3" , "late_shift" => "5" );

#if ( $wd != "0"  ||  (int)Date( "His" ) < 163000 )
#{	$timelist = Array( "3" , "5" );
#} else
#{	$timelist = Array( "5" , "3" );
#}
#echo "<!-- \n";
#var_dump( $timelist );
#echo "\n -->\n";





######################################### 
# 整形

$gc = 0;
$girl_box_repeats = "";
$dupl_check = Array();
#foreach ( $webData->sche_on as $oneid )
foreach ( $allstar as $oneid )
{
if ( isset( $webData->girl_data[ $oneid ] ) )
{
	if ( isset( $webData->girl_data[ $oneid ] )  &&  !in_array( $webData->girl_data[ $oneid ] , $dupl_check ) )
	{	$gbdat = $webData->girl_data[ $oneid ];
		$dupl_check[] = $webData->girl_data[ $oneid ];
	} else
	{		continue;
	}
	$gc++;
	if ( isset( $webData->girl_full[ $oneid ] ) )
	{	$gcdat = $webData->girl_full[ $oneid ];
	}
	
	if ( mb_strlen( $gbdat[ 'comment' ] ) > 260 )
	{	$tmp_comment = mb_SubStr( $gbdat[ 'comment' ] , 0 , 260 )." …";
	} else
	{	$tmp_comment = $gbdat[ 'comment' ];
	}
	if ( mb_strlen( $gbdat[ 'message' ] ) > 260 )
	{	$tmp_message = mb_SubStr( $gbdat[ 'message' ] , 0 , 260 )." …";
	} else
	{	$tmp_message = $gbdat[ 'message' ];
	}
	
#	if ( isset( $gbdat[ 'comment_deco' ] )  &&  $gbdat[ 'comment_deco' ] != "" )
#	{	$tmp_comment = $gbdat[ 'comment_deco' ];
#	} else
#	{	$tmp_comment = $gbdat[ 'comment' ];
#	}
#	if ( isset( $gbdat[ 'message_deco' ] )  &&  $gbdat[ 'message_deco' ] != "" )
#	{	$tmp_message = $gbdat[ 'message_deco' ];
#	} else
#	{	$tmp_message = $gbdat[ 'message' ];
#	}
	
	$panel_copy_layer = "";
	$dual_copy_layer = "";
	$catch_copy_dual = "";
	if ( Trim( $gbdat[ 'panel_catch_copy' ] ) != "" )
	{	$catch_copy_dual = $gbdat[ 'panel_catch_copy' ];
		if ( isset( $cmptd[ 14 ] ) )
		{	$panel_copy_layer = Str_Replace( "%%%--layered_catch_copy--%%%" , $gbdat[ 'panel_catch_copy' ] , $cmptd[ 14 ] );
		}
	} else if ( Trim( $gbdat[ 'catch_copy' ] ) != "" )
	{	$catch_copy_dual = $gbdat[ 'catch_copy' ];
	}
	if ( isset( $cmptd[ 14 ] ) )
	{	$dual_copy_layer = Str_Replace( "%%%--layered_catch_copy--%%%" , $catch_copy_dual , $cmptd[ 14 ] );
	}
	
	if ( !isset( $gbdat[ 'icon' ] ) )
	{	$gbdat[ 'icon' ] = Array();
	}
	
	if ( isset( $gphoto[ $oneid ] )  &&  Count( $gphoto[ $oneid ] ) > 0  )
	{	$girldat_top_photo_path = $gphoto[ $oneid ][ 0 ];
	} else
	{	$girldat_top_photo_path = $dual_domain_dir."/com/temp".$shop_data[ 'temp_9' ]."/img/nophoto.jpg";
	}
	
	if ( $gbdat[ 'smoking' ] == "1" )
	{	$minus_tbc = "on";
	} else
	{	$minus_tbc = "off";
	}
	if ( $gbdat[ 'tatoo' ] == "1" )
	{	$minus_tto = "on";
	} else
	{	$minus_tto = "off";
	}
	
	if ( isset( $webData->schedule[ $oneid ] ) )
	{
		$scdat = $webData->schedule[ $oneid ];
		$sctime = "";
		if ( $scdat[ 'st_h' ] == 77 )
		{	$sctime .= "日の出";
		} else
		{	$sctime .= Str_pad( $scdat[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
		}
		$sctime .= "～";
		if ( $scdat[ 'ed_h' ] == 88 )
		{	$sctime .= "LAST";
		} else if ( $scdat[ 'ed_h' ] == "0" )
		{	$sctime .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
		} else
		{	$sctime .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
		}
	} else
	{	$sctime = "";
	}
	
	
	$girl_photo_repeats = "";
	if ( isset( $gphoto[ $oneid ] )  &&  Count( $gphoto[ $oneid ] ) > 0 )
	{	$j = 0;
		foreach ( $gphoto[ $oneid ] as $key => $val )
		{	$j++;
			
			$temp_repl_bfr = Array
			(	 "0" => "%%%--target_photo_url--%%%"
			,	 "1" => "%%%--target_num--%%%"
			,	 "2" => "%%%--girldat_prof_key--%%%"
			);
			$temp_repl_aft = Array
			(	 "0" => $val		# "%%%--target_photo_url--%%%"
			,	 "1" => $j		# "%%%--target_num--%%%"
			,	 "2" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_key--%%%"
			);
			
			$girl_photo_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 2 ] );
			
			# 規定枚数到達でbreak
			if ( $j == $shop_data[ 'photo_cnt' ] )
			{		break 1;
			}
		}
	}
	
	
	$girl_enquete_list_part = "";
	if ( isset( $panelListSurveyList ) )
	{	
		foreach ( $panelListSurveyList as $on => $surv_id )
		{	if ( isset( $gcdat[ 'survey_q' ][ $surv_id ] ) )
			{	
				if ( isset( $gcdat[ 'survey_i' ][ $surv_id ] ) )
				{	$ans = $gcdat[ 'survey_i' ][ $surv_id ];
				} else
				{	$ans = "";
				}
				$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_enquete_name--%%%"
				,	 "1" => "%%%--girldat_enquete_answer--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $gcdat[ 'survey_q' ][ $surv_id ]		# "%%%--girl_enquete_question--%%%"
				,	 "1" => $ans		# "%%%--girl_enquete_answer--%%%"
				);
				$girl_enquete_list_part .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 3 ] );
				
				
			}
		}
	} else
	{	$gelpcnt = 0;
		if ( isset( $gcdat[ 'survey_i' ] )  )
		{	foreach ( $gcdat[ 'survey_i' ] as $surv_id => $ans )
			{	$gelpcnt++;
				
				$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_enquete_name--%%%"
				,	 "1" => "%%%--girldat_enquete_answer--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $gcdat[ 'survey_q' ][ $surv_id ]		# "%%%--girl_enquete_question--%%%"
				,	 "1" => $ans		# "%%%--girl_enquete_answer--%%%"
				);
				if ( isset( $cmptd[ 3 ] ) )
				{	$girl_enquete_list_part .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 3 ] );
				}
				
				if ( $gelpcnt == 4 )
				{	#	break 1;
				}
			}
		}
	}
	
	# girl_type_icon_list
	$girl_type_icon_list = "";
	$icon_cnt = 0;
	if ( isset( $gbdat[ 'icon' ] ) )
	{	foreach ( $gbdat[ 'icon' ] as $oneiid )
		{	$icon_fn = "/com/temp2/img/type_icon/icon".$oneiid.".jpg";
			$icon_path = "/drd/".$shop_data[ 'doc_root' ]."/www".$icon_fn;
			#if ( file_exists( $icon_path ) )
			#{
				if ( !isset( $webData->icon_name[ $oneiid ] ) )
				{	$tmp_ic_name = "";
				} else
				{	$tmp_ic_name = $webData->icon_name[ $oneiid ];
				}
				
				$girl_type_icon_list .= Trim( Str_Replace
					(	Array( "%%%--girldat_type_code--%%%" , "%%%--girldat_type_name--%%%" )
					#,	Array("/".$icon_fn , $webData->icon_name[ $oneiid ])
					,	Array( $oneiid , $tmp_ic_name )
					,	$cmptd[ 4 ]
					) );
				
				$icon_cnt++;
#				if ( $icon_cnt == 6 )
#				{	break 1;
#				}
			#}
		}
	}
	
	$girl_if_param_tatoo = "";
	if ( $gbdat[ 'tatoo' ] == "1" )
	{	$paramvalue = "on";
		$paramname = "タトゥー有り";
	} else
	{	$paramvalue = "off";
		$paramname = "タトゥー無し";
	}
	$repl_bfr = Array
	(	"1" => "%%%--tatoo_param_value--%%%"
	,	"2" => "%%%--tatoo_param_name--%%%"
	);
	$repl_aft = Array
	(	"1" => $paramvalue		# "%%%--tatoo_param_value--%%%"
	,	"2" => $paramname		# "%%%--tatoo_param_name--%%%"
	);
	$girl_if_param_tatoo = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 5 ] );
	
	$girl_if_param_smoking = "";
	if ( $gbdat[ 'smoking' ] == "1" )
	{	$paramvalue = "on";
		$paramname = "喫煙する";
		$p2021_v = "onb";
		$p2021_n = "喫煙（紙巻）";
	} else if ( $gbdat[ 'smoking' ] == "3" )
	{	$paramvalue = "on";
		$paramname = "喫煙する";
		$p2021_v = "onh";
		$p2021_n = "喫煙（電子）";
	} else
	{	$paramvalue = "off";
		$paramname = "非喫煙";
		$p2021_v = "off";
		$p2021_n = "非喫煙";
	}
	$repl_bfr = Array
	(	"1" => "%%%--smoking_param_value--%%%"
	,	"2" => "%%%--smoking_param_name--%%%"
	,	"3" => "%%%--smoking_p2021_value--%%%"
	,	"4" => "%%%--smoking_p2021_name--%%%"
	);
	$repl_aft = Array
	(	"1" => $paramvalue		# "%%%--smoking_param_value--%%%"
	,	"2" => $paramname		# "%%%--smoking_param_name--%%%"
	,	"3" => $p2021_v			# "%%%--smoking_p2021_value--%%%"
	,	"4" => $p2021_n			# "%%%--smoking_p2021_name--%%%"
	);
	$girl_if_param_smoking = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 6 ] );
	
	
	if ( !isset( $cmptd[ 7 ] ) )
	{	$cmptd[ 7 ] = "";
	}
	$girl_if_blog_link = "";
	if ( $gbdat[ 'blog_link' ] == "1" )
	{	#$girl_if_blog_link = Str_Replace( "%%%--girl_if_blog_link--%%%" , $girl_if_blog_link );
		$temp_repl_bfr = Array
		(	 "0" => "%%%--girldat_blog_pc--%%%"
		,	 "1" => "%%%--girldat_blog_mb--%%%"
		);
		$temp_repl_aft = Array
		(	 "0" => $gbdat[ 'blog_pc' ]		# "%%%--girldat_blog_pc--%%%"
		,	 "1" => $gbdat[ 'blog_mb' ]		# "%%%--girldat_blog_mb--%%%"
		);
		$girl_if_blog_link = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 7 ] );
		
	}
	
	# 基本プレイ
	if ( !isset( $cmptd[ 8 ] ) )
	{	$cmptd[ 8 ] = "";
	}
	if ( !isset( $shopPlayInfo[ 0 ] ) )
	{	$shopPlayInfo[ 0 ] = Array();
	}
	$girl_basic_play_icon = "";
	$max_i = Count( $shopPlayInfo[ 0 ] );
	$l = 0;
	for ( $i = 0;  $i < $max_i;  $i++ )
	{	$onep = $shopPlayInfo[ 0 ][ $i ];
		if ( isset( $gbdat[ 'gpi' ][ 0 ][ $onep[ 'play_code' ] ][ $onep[ 'order_number' ] ] ) )
		{	$img_switch = "on";
		} else
		{	$img_switch = "off";
		}
		$play_icon_fn = "bp".$onep[ 'play_code' ]."_".$onep[ 'order_number' ]."_".$img_switch;
		
		$tmp_icn_bfr = Array
		(	 "0" => "%%%--playinfo_images--%%%"
		,	 "1" => "%%%--playinfo_name--%%%"
		);
		$tmp_icn_aft = Array
		(	 "0" => $play_icon_fn		# "%%%--playinfo_images--%%%"
		,	 "1" => $onep[ 'play_name' ]		# "%%%--playinfo_name--%%%"
		);
		$girl_basic_play_icon .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 8 ] );
		
	}
	
	# optionプレイ
	if ( !isset( $cmptd[ 9 ] ) )
	{	$cmptd[ 9 ] = "";
	}
	if ( !isset( $shopPlayInfo[ 1 ] ) )
	{	$shopPlayInfo[ 1 ] = Array();
	}
	$girl_paid_option_icon = "";
	$max_i = Count( $shopPlayInfo[ 1 ] );
	for ( $i = 0;  $i < $max_i;  $i++ )
	{	$onep = $shopPlayInfo[ 1 ][ $i ];
		if ( isset( $gbdat[ 'gpi' ][ 1 ][ $onep[ 'play_code' ] ][ $onep[ 'order_number' ] ] ) )
		{	$img_switch = "on";
		} else
		{	$img_switch = "off";
		}
		$play_icon_fn = "po".$onep[ 'play_code' ]."_".$onep[ 'order_number' ]."_".$img_switch;
		
		$tmp_icn_bfr = Array
		(	 "0" => "%%%--playinfo_images--%%%"
		,	 "1" => "%%%--playinfo_name--%%%"
		);
		$tmp_icn_aft = Array
		(	 "0" => $play_icon_fn		# "%%%--playinfo_images--%%%"
		,	 "1" => $onep[ 'play_name' ]		# "%%%--playinfo_name--%%%"
		);
		$girl_paid_option_icon .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 9 ] );
		
	}
	
	# voice
	$voice_list_part = "";
	if ( isset( $cmptd[ 10 ] ) )
	{	
		for ( $i = 1;  $i <= 3;  $i++ )
		{	
			$voice_file_path = "/drd/".$shop_data[ 'doc_root' ]."/www/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_key' ]."_".$i.".mp3";
			if ( file_exists( $voice_file_path ) )
			{	
				$temp_repl_bfr = Array
				(	 "0" => "%%%--voice_num--%%%"
				,	 "1" => "%%%--girldat_photo_key--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $i		# "%%%--voice_num--%%%"
				,	 "1" => $gbdat[ 'photo_key' ]		# "%%%--girldat_photo_key--%%%"
				);
				
				$voice_list_part .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 10 ] );
			}
		}
		
	}
	
	$voice_stop_btn = "";
	if ( isset( $cmptd[ 11 ] ) )
	{	
		if ( $voice_list_part != "" )
		{	
			$voice_stop_btn = $cmptd[ 11 ];
		}
	}
	
	
	$nextsche_code = "2";
	if ( in_array( $oneid , $webData->sche_on ) )
	{	$ttscdate = "本日出勤&nbsp;";
		$nextsche_code = "1";
		
		$tt = $webData->schedule[ $oneid ];
		$ttsctime = "";
		if ( $tt[ 'st_h' ] == "77" )
		{	$ttsctime .= "日の出";
		} else
		{	$ttsctime .= Str_pad( $tt[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
		}
		$ttsctime .= "～";
		if ( $tt[ 'ed_h' ] == "88" )
		{	$ttsctime .= "LAST&nbsp;";
		} else if ( $tt[ 'ed_h' ] == "0" )
		{	$ttsctime .= "24:".Str_pad( $tt[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
		} else
		{	$ttsctime .= Str_pad( $tt[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
		}
		
	} else if ( isset( $gbdat[ 'next_sche' ] ) )
	{	$ttscdate = "次回 ".Str_Replace( "-" , "月" , SubStr( $gbdat[ 'next_sche' ][ 0 ] , 5 , 5 ) )."日&nbsp;";
		$tt = $gbdat[ 'next_sche' ][ 1 ];
		$ttsctime = "";
		if ( $tt[ 0 ] == "77" )
		{	$ttsctime .= "日の出";
		} else
		{	$ttsctime .= Str_pad( $tt[ 0 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 1 ] , 2 , "0" , STR_PAD_LEFT );
		}
		$ttsctime .= "～";
		if ( $tt[ 2 ] == "88" )
		{	$ttsctime .= "LAST&nbsp;";
		} else if ( $tt[ 2 ] == "0" )
		{	$ttsctime .= "24:".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
		} else
		{	$ttsctime .= Str_pad( $tt[ 2 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
		}
	} else
	{	$ttscdate = "次回出勤日 未定";
		$ttsctime = "";
	}
	$schedule_info = $ttscdate." ".$ttsctime;
	$schedule_date = $ttscdate;
	$schedule_time = $ttsctime;
	
	
	
	# gauge
	$gauge_list_repeats = "";
	if ( isset( $cmptd[ 15 ] )  &&  isset( $cmptd[ 16 ] )  &&  $cmptd[ 15 ] != ""  &&  $cmptd[ 16 ] != "" )
	{	
		$j = 0;
		for ( $i = 1;  $i <= 5;  $i++ )
		{	if ( $gbdat[ 'gauge_n'.$i ] != 0 )
			{	$j++;
				$gauge_value_repeats = "";
				for ( $k = 1;  $k <= $gbdat[ 'gauge_v'.$i ];  $k++ )
				{	$gauge_value_repeats .= Str_Replace( "%%%--gauge_number--%%%" , $j , $cmptd[ 16 ] );
				}
				
				$repl_bfr_ary = Array
				(	"0" => "%%%--gauge_number--%%%"
				,	"1" => "%%%--gauge_param_name--%%%"
				,	"2" => "%%%--gauge_value_repeats--%%%"
				);
				$repl_aft_ary = Array
				(	"0" => $j		# "%%%--gauge_number--%%%"
				,	"1" => $gcdat[ 'gauge_n'.$i ]		# "%%%--gauge_param_name--%%%"
				,	"2" => $gauge_value_repeats		# "%%%--gauge_value_repeats--%%%"
				);
				$gauge_list_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 15 ] );
				
				if ( $j == 3 )
				{		break 1;
				}
			}
		}
		
	}
	
	
	# newface
	$girl_if_newface = "";
	if ( in_array( $gbdat[ 'girl_id' ] , $webData->newface )  &&  isset( $cmptd[ 17 ] ) )
	{	$girl_if_newface = Str_Replace
			(	Array( "%%%--girldat_join_date_short--%%%" )
			,	Array( Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 5 , 5 ) ) )
			,	$cmptd[ 17 ]
			);
	} else
	{	$girl_if_newface = "";
	}
	
	
	if ( isset( $gbdat[ 'customer_comment' ] )  &&  Trim( $gbdat[ 'customer_comment' ] ) != ""  &&  isset( $cmptd[ 18 ] ) )
	{	$customer_comment = Str_Replace( "%%%--customer_comment--%%%" , $gbdat[ 'customer_comment' ] , $cmptd[ 18 ] );
	} else
	{	$customer_comment = "";
	}
	
	if ( isset( $gbdat[ 'customer_add' ] )  &&  Trim( $gbdat[ 'customer_add' ] ) != ""  &&  isset( $cmptd[ 19 ] ) )
	{	$customer_add = Str_Replace( "%%%--customer_add--%%%" , $gbdat[ 'customer_add' ] , $cmptd[ 19 ] );
	} else
	{	$customer_add = "";
	}
	
	if ( Count( $webData->sorg ) > 0 )
	{	$girl_tmp_repeats = $webData->replaceShopOriginalSelect( $cmptd[ 1 ] , $oneid );
	} else
	{	$girl_tmp_repeats = $cmptd[ 1 ];
	}
	
	
	$temp_repl_bfr = Array
	(	 "0" => "%%%--girldat_prof_url--%%%"
	,	 "1" => "%%%--girldat_photo_l--%%%"
	,	 "2" => "%%%--girldat_name--%%%"
	,	 "3" => "%%%--girldat_join_date_full--%%%"
	,	 "4" => "%%%--girldat_age--%%%"
	,	 "5" => "%%%--girldat_size_tall--%%%"
	,	 "6" => "%%%--girldat_size_bust--%%%"
	,	 "7" => "%%%--girldat_size_cup--%%%"
	,	 "8" => "%%%--girldat_size_waist--%%%"
	,	 "9" => "%%%--girldat_size_hip--%%%"
	,	"10" => "%%%--girldat_next_sche_code--%%%"
	,	"11" => "%%%--girldat_next_sche_value--%%%"
	,	"12" => "%%%--girl_type_icon_list--%%%"
	,	"13" => "%%%--girldat_catch_copy--%%%"
	,	"14" => "%%%--girl_if_param_tatoo--%%%"
	,	"15" => "%%%--girl_if_param_smoking--%%%"
	,	"16" => "%%%--girldat_message--%%%"
	,	"17" => "%%%--girldat_comment--%%%"
	,	"18" => "%%%--girl_enquete_repeats--%%%"
	,	"19" => "%%%--girl_photo_repeats--%%%"
	,	"20" => "%%%--girldat_top_photo_path--%%%"
	,	"21" => "%%%--girldat_prof_key--%%%"
	,	"22" => "%%%--girldat_panel_comment--%%%"
	,	"23" => "%%%--girl_if_blog_link--%%%"
	,	"24" => "%%%--girl_playinfo_basic_list--%%%"
	,	"25" => "%%%--girl_playinfo_option_list--%%%"
	,	"26" => "%%%--voice_list_part--%%%"
	,	"27" => "%%%--voice_stop_btn--%%%"
	,	"28" => "%%%--schedule_info--%%%"
	,	"29" => "%%%--schedule_date--%%%"
	,	"30" => "%%%--schedule_time--%%%"
	,	"36" => "%%%--girl_if_newface--%%%"
	,	"39" => "%%%--gauge_list_repeats--%%%"
	,	"40" => "%%%--girldat_panel_catch_copy--%%%"
	,	"41" => "%%%--girldat_dual_catch_copy--%%%"
	,	"42" => "%%%--panel_copy_layer--%%%"
	,	"43" => "%%%--dual_copy_layer--%%%"
	,	"48" => "%%%--customer_comment--%%%"
	,	"49" => "%%%--if_customer_add--%%%"
	,	"50" => "%%%--girldat_blood_type--%%%"
	);
	$temp_repl_aft = Array
	(	 "0" => "profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
	,	 "1" => $gbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
	,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
	,	 "3" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 0 , 10 ) )		# "%%%--girldat_join_date_full--%%%"
	,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
	,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
	,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
	,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
	,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
	,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
	,	"10" => ""		# $nextsche_code		# "%%%--girldat_next_sche_code--%%%"
	,	"11" => $sctime		# $scdate.$sctime		# "%%%--girldat_next_sche_value--%%%"
	,	"12" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
	,	"13" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
	,	"14" => $girl_if_param_tatoo		# "%%%--girl_if_param_tatoo--%%%"
	,	"15" => $girl_if_param_smoking		# "%%%--girl_if_param_smoking--%%%"
	,	"16" => $tmp_message		# "%%%--girldat_message--%%%"
	,	"17" => $tmp_comment		# "%%%--girldat_comment--%%%"
	,	"18" => $girl_enquete_list_part		# "%%%--girl_enquete_list_part--%%%"
	,	"19" => $girl_photo_repeats		# "%%%--girl_photo_repeats--%%%"
	,	"20" => $girldat_top_photo_path		# "%%%--girldat_top_photo_path--%%%"
	,	"21" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_key--%%%"
	,	"22" => $gbdat[ 'panel_comment' ]		# "%%%--girldat_panel_comment--%%%"
	,	"23" => $girl_if_blog_link		# "%%%--girl_if_blog_link--%%%"
	,	"24" => $girl_basic_play_icon		# "%%%--girl_playinfo_basic_list--%%%"
	,	"25" => $girl_paid_option_icon		# "%%%--girl_playinfo_option_list--%%%"
	,	"26" => $voice_list_part		# "%%%--voice_list_part--%%%"
	,	"27" => $voice_stop_btn		# "%%%--voice_stop_btn--%%%"
	,	"28" => $schedule_info		# "%%%--schedule_info--%%%"
	,	"29" => $schedule_date		# "%%%--schedule_date--%%%"
	,	"30" => $schedule_time		# "%%%--schedule_time--%%%"
	,	"36" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
	,	"39" => $gauge_list_repeats		# "%%%--gauge_list_repeats--%%%"
	,	"40" => $gbdat[ 'panel_catch_copy' ]		# "%%%--girldat_panel_catch_copy--%%%"
	,	"41" => $catch_copy_dual		# "%%%--girldat_dual_catch_copy--%%%"
	,	"42" => $panel_copy_layer		# "%%%--panel_copy_layer--%%%"
	,	"43" => $dual_copy_layer		# "%%%--dual_copy_layer--%%%"
	,	"48" => $customer_comment		# "%%%--customer_comment--%%%"
	,	"49" => $customer_add		# "%%%--if_customer_add--%%%"
	,	"50" => $gbdat[ 'btype' ]		# "%%%--girldat_blood_type--%%%"
	);
	$girl_box_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $girl_tmp_repeats );
	
	
	unset( $gbdat );
	unset( $gcdat );
}
}

$other_schedule_link = "";
if ( isset( $cmptd[ 12 ] ) )
{	for ( $i = 0;  $i < 3;  $i++ )
	{	
		$active_id = "";
		#if ( isset( $cmptd[ 13 ] )  &&  $wd == $i )
		#{	$active_id = $cmptd[ 13 ];
		#}
		
		$temp_repl_bfr = Array
		(	"0" => "%%%--active_id--%%%"
		,	"1" => "%%%--target_date_y--%%%"
		,	"2" => "%%%--target_date_m--%%%"
		,	"3" => "%%%--target_date_d--%%%"
		,	"4" => "%%%--target_date_w--%%%"
		,	"5" => "%%%--target_day_m--%%%"
		,	"6" => "%%%--target_day_d--%%%"
		,	"7" => "%%%--target_day_w--%%%"
		,	"8" => "%%%--target_w_code--%%%"
		);
		$temp_repl_aft = Array
		(	"0" => $active_id	# "%%%--active_id--%%%"
		,	"1" => SubStr( $this_week[ $i ][ 0 ] , 0 , 4 )	# "%%%--target_date_y--%%%"
		,	"2" => SubStr( $this_week[ $i ][ 0 ] , 5 , 2 )	# "%%%--target_date_m--%%%"
		,	"3" => SubStr( $this_week[ $i ][ 0 ] , 8 , 2 )	# "%%%--target_date_d--%%%"
		,	"4" => $weekday_arr[ $this_week[ $i ][ 1 ] ]	# "%%%--target_date_w--%%%"
		,	"5" => (int)SubStr( $this_week[ $i ][ 0 ] , 5 , 2 )	# "%%%--target_day_m--%%%"
		,	"6" => (int)SubStr( $this_week[ $i ][ 0 ] , 8 , 2 )	# "%%%--target_day_d--%%%"
		,	"7" => $this_week[ $i ][ 1 ]	# "%%%--target_day_w--%%%"
		,	"8" => $i		# "%%%--target_w_code--%%%"
		);
		$other_schedule_link .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 12 ] );
		
	}
	
	
}

$mainpart_repl_bfr = Array
(	 "0" => "%%%--girl_box_repeats--%%%"
#,	 "1" => "%%%--schedule_date_y--%%%"
#,	 "2" => "%%%--schedule_date_m--%%%"
#,	 "3" => "%%%--schedule_date_d--%%%"
#,	 "4" => "%%%--schedule_date_w--%%%"
#,	 "5" => "%%%--schedule_day_m--%%%"
#,	 "6" => "%%%--schedule_day_d--%%%"
#,	 "7" => "%%%--schedule_day_w--%%%"
,	 "8" => "%%%--other_schedule_link--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $girl_box_repeats
#,	 "1" => SubStr( $this_week[ $wd ][ 0 ] , 0 , 4 )	# "%%%--schedule_date_y--%%%"
#,	 "2" => SubStr( $this_week[ $wd ][ 0 ] , 5 , 2 )	# "%%%--schedule_date_m--%%%"
#,	 "3" => SubStr( $this_week[ $wd ][ 0 ] , 8 , 2 )	# "%%%--schedule_date_d--%%%"
#,	 "4" => $weekday_arr[ $this_week[ $wd ][ 1 ] ]	# "%%%--schedule_date_w--%%%"
#,	 "5" => (int)SubStr( $this_week[ $wd ][ 0 ] , 5 , 2 )	# "%%%--schedule_date_m--%%%"
#,	 "6" => (int)SubStr( $this_week[ $wd ][ 0 ] , 8 , 2 )	# "%%%--schedule_date_d--%%%"
#,	 "7" => $this_week[ $wd ][ 1 ]	# "%%%--schedule_date_w--%%%"
,	 "8" => $other_schedule_link	# "%%%--other_schedule_link--%%%"
);
$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );
######################################### 
header("Content-Type:text/html;charset=shift_jis");
echo $ContentsMainPart;
?>
