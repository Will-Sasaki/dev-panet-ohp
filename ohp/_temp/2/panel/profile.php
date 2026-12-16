<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}

$cmptd = $pdhtml[ $htmlFreePageCode ];


$girl_id = ryo36n::decode( $_REQUEST[ 'girl' ] );

#if ( !is_numeric( $girl_id ) )
/*
if ( $shop_id == 22 )
{	
	echo "<!-- ".$_REQUEST[ 'girl' ]." -->\n";
	echo "<!-- ".$girl_id." -->\n";
	
	
	echo "girl code Error";
		exit;
	
}
*/


# 表示用データにコンバートするcast
$webData->addFullFromPhotokey( Array( $_REQUEST[ 'girl' ] ) );

# 本日判定～１週間分の日付get
$this_week = $webData->getScheDateArray();


# cast詳細データ取得
$webData->getGirlDataList();

# 表示用コンバート処理
$webData->girlFullDataConvert();

$webData->getShopOriginalSelect();

# プレイ情報
$webData->getGirlPlayInfo( Array( $girl_id ) );

# クチコミ
$webData->getGirlImpression( $girl_id , 0 , 0  );

# 出勤(全員)
$webData->getScheGirlList();

# 新人
$webData->getNewfaceList( $shop_data[ 'newface' ] );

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

# グループ店舗
$group_shop_list = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopData" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$group_shop_list[ $data[ 'shop_id' ] ] = $data;
}



# 写真
$gphoto = Array();
if ( $girl_id != ""  &&  is_numeric( $girl_id ) )
{	$fr = "/drd/".$shop_data[ 'doc_root' ]."/www";
	
	$nowdate = Date( "Ymd" );
	$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  girl_id = ".$girl_id;
	$where .= "  AND  limit_date_st <= ".$nowdate;
	$where .= "  AND  limit_date_ed >= ".$nowdate;
	
	$rtn = $mysql->select( "*" , "PanelPhotoLimited" , $where , " ORDER BY priority DESC" );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$tmp_photo = Array();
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
	
	if ( !isset( $gphoto[ $girl_id ] ) )
	{	
		$where = "girl_id = ".$girl_id;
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
}


$gmov = Array();
$where = "oflg = 1";
	$where .= "  AND  mmode = 1";
	$where .= "  AND  shop_id = ".$shop_id;
	$where .= "  AND  girl_id = ".$girl_id;
$rtn = $mysql->select( "*" , "GirlDataMovie" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$gmov[ $data[ 'mnum' ] ] = $data;
}



$ssi_add_src = "/drd/_temp/2/panel/profile_".$shop_id.".php";
if ( file_exists( $ssi_add_src ) )
{	include( $ssi_add_src );
}


$oneid = $girl_id;
$gbdat = $webData->girl_data[ $oneid ];
	#$gc++;
	if ( isset( $webData->girl_full[ $oneid ] ) )
	{	$gcdat = $webData->girl_full[ $oneid ];
	}
	
#	if ( mb_strlen( $gbdat[ 'comment' ] ) > 260 )
#	{	$tmp_comment = mb_SubStr( $gbdat[ 'comment' ] , 0 , 260 )." …";
#	} else
#	{	$tmp_comment = $gbdat[ 'comment' ];
#	}
#	if ( mb_strlen( $gbdat[ 'message' ] ) > 260 )
#	{	$tmp_message = mb_SubStr( $gbdat[ 'message' ] , 0 , 260 )." …";
#	} else
#	{	$tmp_message = $gbdat[ 'message' ];
#	}
	
	if ( Trim( $gbdat[ 'comment_deco' ] ) != ""  &&  Strip_tags( base64_decode( $gbdat[ 'comment_deco' ] ) ) != "" )
	#if ( isset( $gbdat[ 'comment_deco' ] )  &&  $gbdat[ 'comment_deco' ] != "" )
	{	$tmp_comment = $gbdat[ 'comment_deco' ];
	} else
	{	$tmp_comment = $gbdat[ 'comment' ];
	}
	if ( Trim( $gbdat[ 'message_deco' ] ) != ""  &&  Strip_tags( base64_decode( $gbdat[ 'message_deco' ] ) ) != "" )
	#if ( isset( $gbdat[ 'message_deco' ] )  &&  $gbdat[ 'message_deco' ] != "" )
	{	$tmp_message = $gbdat[ 'message_deco' ];
	} else
	{	$tmp_message = $gbdat[ 'message' ];
	}
	
	$panel_copy_layer = "";
	$dual_copy_layer = "";
	$catch_copy_dual = "";
	if ( Trim( $gbdat[ 'panel_catch_copy' ] ) != "" )
	{	$catch_copy_dual = $gbdat[ 'panel_catch_copy' ];
		if ( isset( $cmptd[ 10 ] ) )
		{	$panel_copy_layer = Str_Replace( "%%%--layered_catch_copy--%%%" , $gbdat[ 'panel_catch_copy' ] , $cmptd[ 10 ] );
		}
	} else if ( Trim( $gbdat[ 'catch_copy' ] ) != "" )
	{	$catch_copy_dual = $gbdat[ 'catch_copy' ];
	}
	if ( isset( $cmptd[ 10 ] ) )
	{	$dual_copy_layer = Str_Replace( "%%%--layered_catch_copy--%%%" , $catch_copy_dual , $cmptd[ 10 ] );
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
	
	$sctime = "";
	if ( isset( $webData->schedule[ $oneid ] ) )
	{	
		$scdat = $webData->schedule[ $oneid ];
		if ( $scdat[ 'st_h' ] == 77 )
		{	$sctime .= "日の出";
		} else
		{	$sctime .= Str_pad( $scdat[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
		}
		$sctime .= "～";
		if ( $scdat[ 'ed_h' ] == 88 )
		{	$sctime .= "LAST";
		} else if ( $scdat[ 'ed_h' ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
		{	$sctime .= "23:59";
		} else if ( $scdat[ 'ed_h' ] == "0" )
		{	$sctime .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
		} else
		{	$sctime .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
		}
	}
	
	$other_shop_id = 0;
	if ( isset( $scdat[ 'other_shop' ] ) )
	{	$other_shop_id = $scdat[ 'other_shop' ];
	}
	$if_other_shop_sche = "";
	if ( $other_shop_id != ""  &&  isset( $group_shop_list[ $other_shop_id ] )  &&  isset( $cmptd[ 14 ] ) )
	{	$temp_repl_bfr = Array
		(	"0" => "%%%--other_shop_id--%%%" #, "該当店舗ID"
		,	"1" => "%%%--other_shop_name--%%%" #, "該当店舗名"
		#,	"2" => "%%%--other_shop_schedule--%%%" #, "該当店舗出勤ページURL"
		);
		$temp_repl_aft = Array
		(	"0" => $other_shop_id	# "%%%--other_shop_id--%%%" #, "該当店舗ID"
		,	"1" => $group_shop_list[ $other_shop_id ][ 'shop_name' ]	# "%%%--other_shop_name--%%%" #, "該当店舗名"
		#,	"2" => "http://".$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html"	# "%%%--other_shop_schedule--%%%" #, "該当店舗出勤ページURL"
		);
		$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 14 ] );
	}
	
	$photo_main_visual_repeats = "";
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
			
			if ( isset( $cmptd[ 22 ] ) )
			{	
				$temp_repl_bfr = Array
				(	 "0" => "%%%--target_photo_url--%%%"
				,	 "1" => "%%%--target_num--%%%"
				,	 "2" => "%%%--girldat_prof_key--%%%"
				,	 "3" => "%%%--girldat_prof_url--%%%"
				,	 "4" => "%%%--girldat_name--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $val		# "%%%--target_photo_url--%%%"
				,	 "1" => $j		# "%%%--target_num--%%%"
				,	 "2" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_key--%%%"
				,	 "3" => "profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
				,	 "4" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				);
				$photo_main_visual_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 22 ] );
			}
			
			# 規定枚数到達でbreak
			if ( $j == $shop_data[ 'photo_cnt' ] )
			{		break 1;
			}
		}
	} else
	{	
			$temp_repl_bfr = Array
			(	 "0" => "%%%--target_photo_url--%%%"
			,	 "1" => "%%%--target_num--%%%"
			,	 "2" => "%%%--girldat_prof_key--%%%"
			,	 "3" => "%%%--girldat_prof_url--%%%"
			,	 "4" => "%%%--girldat_name--%%%"
			);
			$temp_repl_aft = Array
			(	 "0" => $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg"		# "%%%--target_photo_url--%%%"
			,	 "1" => $j		# "%%%--target_num--%%%"
			,	 "2" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_key--%%%"
			,	 "3" => "profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
			,	 "4" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
			);
			if ( isset( $cmptd[ 22 ] ) )
			{	$photo_main_visual_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 22 ] );
			}
		
	}
	
	
	$girl_enquete_list_part = "";
	$gelpcnt = 0;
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
			$girl_enquete_list_part .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 3 ] );
			
			if ( $gelpcnt == 4 )
			{	#	break 1;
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
				$girl_type_icon_list .= Trim( Str_Replace
					(	Array( "%%%--girldat_type_code--%%%" , "%%%--girldat_type_name--%%%" )
					#,	Array("/".$icon_fn , $webData->icon_name[ $oneiid ])
					,	Array( $oneiid , $webData->icon_name[ $oneiid ] )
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
	
	
	$girl_if_blog_link = "";
	$girl_if_diary_link = "";
	if ( $gbdat[ 'blog_link' ] == "1" )
	{	#$girl_if_blog_link = Str_Replace( "%%%--girl_if_blog_link--%%%" , $girl_if_blog_link );
		$dom_ary = explode( "." ,  $shop_data[ 'shop_domain' ] );
		if ( Count( $dom_ary ) == 3 )
		{	$diary_iframe_url = "https://pd-".$shop_data[ 'shop_domain' ]."/prof/".$gbdat[ 'photo_key' ]."/";
		} else
		{	$diary_iframe_url = "https://pd.".$shop_data[ 'shop_domain' ]."/prof/".$gbdat[ 'photo_key' ]."/";
		}
		$diary_page_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/".$gbdat[ 'photo_key' ]."/";
		
		$temp_repl_bfr = Array
		(	 "0" => "%%%--girldat_blog_pc--%%%"
		,	 "1" => "%%%--girldat_blog_mb--%%%"
		,	 "2" => "%%%--diary_iframe_url--%%%"
		,	 "3" => "%%%--diary_page_url--%%%"
		);
		$temp_repl_aft = Array
		(	 "0" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_pc' ] )		# "%%%--girldat_blog_pc--%%%"
		,	 "1" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_mb' ] )		# "%%%--girldat_blog_mb--%%%"
		,	 "2" => $diary_iframe_url		# "%%%--diary_iframe_url--%%%"
		,	 "3" => $diary_page_url		# "%%%--diary_page_url--%%%"
		);
		$girl_if_blog_link = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 7 ] );
		
		$girl_if_diary_link = Str_Replace
		(	Array( "%%%--diary_iframe_url--%%%"	, "%%%--diary_page_url--%%%" )
		,	Array( $diary_iframe_url			, $diary_page_url )
		,	$cmptd[ 7 ]
		);
		
	}
	
	# 基本プレイ
	if ( !isset( $cmptd[ 8 ] ) )
	{	$cmptd[ 8 ] = "";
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
		,	 "2" => "%%%--girldat_play_code--%%%"
		,	 "3" => "%%%--girldat_play_mode--%%%"
		,	 "4" => "%%%--girldat_play_handle--%%%"
		);
		$tmp_icn_aft = Array
		(	 "0" => $play_icon_fn		# "%%%--playinfo_images--%%%"
		,	 "1" => $onep[ 'play_name' ]		# "%%%--playinfo_name--%%%"
		,	 "2" => $onep[ 'play_code' ]		# "%%%--girldat_play_code--%%%"
		,	 "3" => $onep[ 'order_number' ]		# "%%%--girldat_play_mode--%%%"
		,	 "4" => $img_switch		# "%%%--girldat_play_handle--%%%"
		);
		$girl_basic_play_icon .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 8 ] );
		
	}
	
	# optionプレイ
	if ( !isset( $cmptd[ 9 ] ) )
	{	$cmptd[ 9 ] = "";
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
		,	 "2" => "%%%--girldat_play_code--%%%"
		,	 "3" => "%%%--girldat_play_mode--%%%"
		,	 "4" => "%%%--girldat_play_handle--%%%"
		,	 "5" => "%%%--option_price--%%%"
		);
		$tmp_icn_aft = Array
		(	 "0" => $play_icon_fn		# "%%%--playinfo_images--%%%"
		,	 "1" => $onep[ 'play_name' ]		# "%%%--playinfo_name--%%%"
		,	 "2" => $onep[ 'play_code' ]		# "%%%--girldat_play_code--%%%"
		,	 "3" => $onep[ 'order_number' ]		# "%%%--girldat_play_mode--%%%"
		,	 "4" => $img_switch		# "%%%--girldat_play_handle--%%%"
		,	 "5" => number_format( $onep[ 'option_price' ] )		# "%%%--option_price--%%%"
		);
		$girl_paid_option_icon .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 9 ] );
		
	}
	
	
	if ( (int)$gbdat[ 'age' ] > 17 )
	{	$girldat_mk_age = "(".$gbdat[ 'age' ].")";
		$girldat_ks_age = $gbdat[ 'age' ]."歳";
		$girldat_mk_ks_age = "(".$gbdat[ 'age' ]."歳)";
	} else
	{	$girldat_mk_age = "";
		$girldat_ks_age = "";
		$girldat_mk_ks_age = "";
	}
	
	# movie
	$if_panel_movie_exists = "";
	$movie_thum_all_repeats = "";
	$movie_thum_one_low_num = "";
	$movie_thum_one[ '1' ] = "";
	$movie_thum_one[ '2' ] = "";
	$movie_thum_one[ '3' ] = "";
	if ( isset( $gmov )  &&  Count( $gmov ) > 0 )
	{	
		$movie_all_repeats = "";
		$movie_low_num = "";
		$movie_one[ '1' ] = "";
		$movie_one[ '2' ] = "";
		$movie_one[ '3' ] = "";
		
		#foreach ( $gmov )
		for ( $i = 1;  $i <= 3;  $i++ )
		{	$temp_html_code = "";
			$temp_thum_code = "";
			if ( isset( $gmov[ $i ] ) )
			{	$onem = $gmov[ $i ];
				
				$mf_base = "m".$onem[ 'mmode' ].$onem[ 'mnum' ]."_".$onem[ 'fkey' ];
				$tmp_fn = "/photo/".$gbdat[ 'photo_key' ]."/".$mf_base;
				
				if ( $onem[ 'mtype' ] == "1" )
				{	# webm/mp4
					$fp_w = $fr.$tmp_fn.".webm";
					$fp_m = $fr.$tmp_fn.".mp4";
					
					#echo "<!--\n".$fp_w."\n".$fp_m."\n-->\n";
					
					if ( file_exists( $fp_w )  &&  file_exists( $fp_m ) )
					{	
						$temp_repl_bfr = Array
						(	"1" => "%%%--girldat_name--%%%"
						,	"2" => "%%%--movie_url_webm--%%%"
						,	"3" => "%%%--movie_url_mp4--%%%"
						,	"4" => "%%%--movie_num--%%%"
						,	"5" => "%%%--girldat_prof_url--%%%"
						,	"6" => "%%%--girldat_prof_key--%%%"
						);
						$temp_repl_aft = Array
						(	"1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
						,	"2" => $dual_domain_dir.$tmp_fn.".webm"		# "%%%--movie_url_webm--%%%"
						,	"3" => $dual_domain_dir.$tmp_fn.".mp4"		# "%%%--movie_url_mp4--%%%"
						,	"4" => $i		# "%%%--movie_num--%%%"
						,	"5" => "profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
						,	"6" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
						);
						
						$temp_html_code = "";
						if ( isset( $cmptd[ 20 ] ) )
						{	$temp_html_code = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 20 ] );
						}
						
						$temp_thum_code = "";
						if ( isset( $cmptd[ 24 ] ) )
						{	$temp_thum_code = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 24 ] );
						}
						
					}
					
				} else if ( $onem[ 'mtype' ] == "3" )
				{	# webp
					$fp_w = $fr.$tmp_fn.".webp";
					$fp_m = $fr.$tmp_fn.".".$onem[ 'poster' ];
					
					if ( file_exists( $fp_w )  &&  file_exists( $fp_m ) )
					{	
						$temp_repl_bfr = Array
						(	"1" => "%%%--girldat_name--%%%"
						,	"2" => "%%%--movie_url_webp--%%%"
						,	"3" => "%%%--movie_url_img--%%%"
						,	"4" => "%%%--movie_num--%%%"
						,	"5" => "%%%--girldat_prof_url--%%%"
						,	"6" => "%%%--girldat_prof_key--%%%"
						);
						$temp_repl_aft = Array
						(	"1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
						,	"2" => $dual_domain_dir.$tmp_fn.".webp"		# "%%%--movie_url_webp--%%%"
						,	"3" => $dual_domain_dir.$tmp_fn.".".$onem[ 'poster' ]		# "%%%--movie_url_img--%%%"
						,	"4" => $i		# "%%%--movie_num--%%%"
						,	"5" => "profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
						,	"6" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
						);
						$temp_html_code = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 21 ] );
						$temp_thum_code = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 25 ] );
					}
					
				}
				
				$temp_thum_html = "";
				if ( $temp_html_code != "" )
				{	
					$fp_t = $fr.$tmp_fn."_thum.".$onem[ 'thum' ];
					if ( file_exists( $fp_t ) )
					{	#$target_thumbnail_url = ;
						
						$temp_repl_bfr = Array
						(	 "1" => "%%%--target_thumbnail_url--%%%"
						,	 "2" => "%%%--target_thumbnail_num--%%%"
						,	 "3" => "%%%--target_thumbnail_movie--%%%"
						,	"20" => "%%%--girldat_name--%%%"
						,	"21" => "%%%--girldat_age--%%%"
						,	"22" => "%%%--girldat_prof_key--%%%"
						,	"41" => "%%%--girldat_mk_age--%%%"
						,	"42" => "%%%--girldat_ks_age--%%%"
						,	"43" => "%%%--girldat_mk_ks_age--%%%"
						);
						$temp_repl_aft = Array
						(	 "1" => $dual_domain_dir.$tmp_fn."_thum.".$onem[ 'thum' ]		# "%%%--target_thumbnail_url--%%%"
						,	 "2" => $i		# "%%%--target_thumbnail_num--%%%"
						,	 "3" => $temp_thum_code		# "%%%--target_thumbnail_movie--%%%"
						,	"20" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
						,	"21" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
						,	"22" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_key--%%%"
						,	"41" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
						,	"42" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
						,	"43" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
						);
						$temp_thum_html = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 23 ] );
					}
				}
				
				$movie_all_repeats .= $temp_html_code;
				if ( $movie_low_num == "" )
				{	$movie_low_num = $temp_html_code;
				}
				$movie_one[ $i ] = $temp_html_code;
				
				$movie_thum_all_repeats .= $temp_thum_html;
				if ( $movie_thum_one_low_num == "" )
				{	$movie_thum_one_low_num = $temp_thum_html;
				}
				$movie_thum_one[ $i ] = $temp_thum_html;
				
			}
		}
		
		if ( isset( $cmptd[ 19 ] ) )
		{
			$temp_repl_bfr = Array
			(	 "1" => "%%%--movie_all_repeats--%%%"
			,	 "2" => "%%%--movie_one_low_num--%%%"
			,	"11" => "%%%--movie_one_1--%%%"
			,	"12" => "%%%--movie_one_2--%%%"
			,	"13" => "%%%--movie_one_3--%%%"
			,	"20" => "%%%--girldat_name--%%%"
			,	"21" => "%%%--girldat_age--%%%"
			,	"41" => "%%%--girldat_mk_age--%%%"
			,	"42" => "%%%--girldat_ks_age--%%%"
			,	"43" => "%%%--girldat_mk_ks_age--%%%"
			);
			$temp_repl_aft = Array
			(	 "1" => $movie_all_repeats
			,	 "2" => $movie_low_num
			,	"11" => $movie_one[ '1' ]
			,	"12" => $movie_one[ '2' ]
			,	"13" => $movie_one[ '3' ]
			,	"20" => $gbdat[ 'name' ]
			,	"21" => $gbdat[ 'age' ]
			,	"41" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
			,	"42" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
			,	"43" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
			);
			$if_panel_movie_exists = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 19 ] );
		}
		
	}
	
	# gauge
	$gauge_list_repeats = "";
	$gauge_value_repeats = "";
	$j = 0;
	for ( $i = 1;  $i <= 5;  $i++ )
	{	if ( $gbdat[ 'gauge_n'.$i ] != 0 )
		{	$j++;
			
			if ( isset( $cmptd[ 12 ] )  &&  $cmptd[ 12 ] != "" )
			{	for ( $k = 1;  $k <= $gbdat[ 'gauge_v'.$i ];  $k++ )
				{	$gauge_value_repeats .= Str_Replace( "%%%--gauge_number--%%%" , $j , $cmptd[ 12 ] );
				}
			}
			
			if ( isset( $cmptd[ 11 ] )  &&  $cmptd[ 11 ] != "" )
			{	$gauge_param_name = "";
				if ( isset( $gcdat[ 'gauge_n'.$i ] ) )
				{	$gauge_param_name = $gcdat[ 'gauge_n'.$i ];
				}
				
				$repl_bfr_ary = Array
				(	"0" => "%%%--gauge_number--%%%"
				,	"1" => "%%%--gauge_param_name--%%%"
				,	"2" => "%%%--gauge_value_repeats--%%%"
				);
				$repl_aft_ary = Array
				(	"0" => $j		# "%%%--gauge_number--%%%"
				,	"1" => $gauge_param_name		# "%%%--gauge_param_name--%%%"
				,	"2" => $gauge_value_repeats		# "%%%--gauge_value_repeats--%%%"
				);
				$gauge_list_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 11 ] );
			}
			
			if ( $j == 3 )
			{		break 1;
			}
		}
	}
		
	
	
	# newface
	$girl_if_newface = "";
	if ( in_array( $gbdat[ 'girl_id' ] , $webData->newface )  &&  isset( $cmptd[ 13 ] ) )
	{	$girl_if_newface = Str_Replace
			(	Array( "%%%--girldat_join_date_short--%%%" )
			,	Array( Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 5 , 5 ) ) )
			,	$cmptd[ 13 ]
			);
	} else
	{	$girl_if_newface = "";
	}
	
	
	$voice_list_repeats = "";
	if ( isset( $cmptd[ 15 ] ) )
	{	$vcnt = 0;
		foreach ( $webData->impre as $onedat )
		{	$vcnt++;
			
			if ( !isset( $cmptd[ 16 ] )  ||  $cmptd[ 16 ] == "★" )
			{	$cmptd[ 16 ] = "★";
			}
			
			$voice_title = $onedat[ 'impre_title' ];
			$voice_body = $onedat[ 'impre_content' ];
			$voice_name = $onedat[ 'guest_name' ];
			$voice_date = Str_Replace( "-" , "/" , SubStr( $onedat[ 'ctime' ] , 5 , 5 ) );
			$voice_point_num = $onedat[ 'impre_point' ];
			$voice_point_repeat = "";
			for ( $i = 1;  $i <= $voice_point_num;  $i++ )
			{	$voice_point_repeat .= $cmptd[ 16 ];
			}
			### 一括置換データ
			$temp_repl_bfr = Array
			(	"13" => "%%%--voice_count--%%%"
			,	"14" => "%%%--voice_title--%%%"
			,	"15" => "%%%--voice_body--%%%"
			,	"16" => "%%%--voice_name--%%%"
			,	"17" => "%%%--voice_point_num--%%%"
			,	"18" => "%%%--voice_point_repeat--%%%"
			,	"19" => "%%%--voice_date--%%%"
			,	"20" => "%%%--voice_post_url--%%%"
			);
			$temp_repl_aft = Array
			(	"13" => $vcnt		# "%%%--voice_count--%%%"
			,	"14" => $onedat[ 'impre_title' ]		# "%%%--voice_title--%%%"
			,	"15" => $onedat[ 'impre_content' ]		# "%%%--voice_body--%%%"
			,	"16" => $onedat[ 'guest_name' ]		# "%%%--voice_name--%%%"
			,	"17" => $onedat[ 'impre_point' ]		# "%%%--voice_point_num--%%%"
			,	"18" => $voice_point_repeat		# "%%%--voice_point_repeat--%%%"
			,	"19" => Str_Replace( "-" , "/" , SubStr( $onedat[ 'ctime' ] , 5 , 5 ) )		# "%%%--voice_date--%%%"
			,	"20" => $dual_domain_dir."/sp/voice_post.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--voice_post_url--%%%"
			);
			$voice_list_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 15 ] );
			
			
			
		}
	}
	
	
	if ( isset( $gbdat[ 'customer_comment' ] )  &&  Trim( $gbdat[ 'customer_comment' ] ) != ""  &&  isset( $cmptd[ 17 ] ) )
	{	$customer_comment = Str_Replace( "%%%--customer_comment--%%%" , Str_Replace( "\r" , "<br>" , Strip_tags( $gbdat[ 'customer_comment' ] ) ) , $cmptd[ 17 ] );
	} else
	{	$customer_comment = "";
	}
	
	if ( isset( $gbdat[ 'customer_add' ] )  &&  Trim( $gbdat[ 'customer_add' ] ) != ""  &&  isset( $cmptd[ 18 ] ) )
	{	$customer_add = Str_Replace( "%%%--customer_add--%%%" , Str_Replace( "\r" , "<br>" , Strip_tags( $gbdat[ 'customer_add' ] ) ) , $cmptd[ 18 ] );
	} else
	{	$customer_add = "";
	}
	
	
	if ( Count( $webData->sorg ) > 0 )
	{	$target_girl_detail = $webData->replaceShopOriginalSelect( $cmptd[ 1 ] , $oneid );
	} else
	{	$target_girl_detail = $cmptd[ 1 ];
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
	#,	"10" => "%%%--girldat_next_sche_code--%%%"
	#,	"11" => "%%%--girldat_next_sche_value--%%%"
	,	"12" => "%%%--girl_type_icon_list--%%%"
	,	"13" => "%%%--girldat_catch_copy--%%%"
	,	"14" => "%%%--girl_if_param_tatoo--%%%"
	,	"15" => "%%%--girl_if_param_smoking--%%%"
	,	"16" => "%%%--girldat_message--%%%"
	,	"17" => "%%%--girldat_comment--%%%"
	,	"18" => "%%%--girl_enquete_repeats--%%%"
	,	"19" => "%%%--girl_photo_repeats--%%%"
	,	"20" => "%%%--girldat_top_photo_path--%%%"
	,	"21" => "%%%--girldat_panel_comment--%%%"
	,	"22" => "%%%--girl_if_blog_link--%%%"
	,	"23" => "%%%--girl_playinfo_basic_list--%%%"
	,	"24" => "%%%--girl_playinfo_option_list--%%%"
	,	"28" => "%%%--voice_list_repeats--%%%"
	,	"29" => "%%%--gauge_list_repeats--%%%"
	,	"30" => "%%%--girldat_panel_catch_copy--%%%"
	,	"31" => "%%%--girldat_dual_catch_copy--%%%"
	,	"32" => "%%%--panel_copy_layer--%%%"
	,	"33" => "%%%--dual_copy_layer--%%%"
	,	"36" => "%%%--girl_if_newface--%%%"
	,	"38" => "%%%--customer_comment--%%%"
	,	"39" => "%%%--if_customer_add--%%%"
	,	"41" => "%%%--girldat_prof_key--%%%"
	,	"48" => "%%%--if_other_shop_sche--%%%"
	,	"50" => "%%%--girldat_blood_type--%%%"
	,	"60" => "%%%--if_panel_movie_exists--%%%"
	,	"61" => "%%%--movie_thum_all_repeats--%%%"
	,	"62" => "%%%--movie_thum_one_low_num--%%%"
	,	"63" => "%%%--movie_thum_one_1--%%%"
	,	"64" => "%%%--movie_thum_one_2--%%%"
	,	"65" => "%%%--movie_thum_one_3--%%%"
	,	"70" => "%%%--photo_main_visual_repeats--%%%"
	,	"81" => "%%%--girldat_mk_age--%%%"
	,	"82" => "%%%--girldat_ks_age--%%%"
	,	"83" => "%%%--girldat_mk_ks_age--%%%"
	,	"91" => "%%%--girl_if_diary_link--%%%"
#	,	"" => ""
#	,	"" => ""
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
	#,	"10" => $nextsche_code		# "%%%--girldat_next_sche_code--%%%"
	#,	"11" => $scdate.$sctime		# "%%%--girldat_next_sche_value--%%%"
	,	"12" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
	,	"13" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
	,	"14" => $girl_if_param_tatoo		# "%%%--girl_if_param_tatoo--%%%"
	,	"15" => $girl_if_param_smoking		# "%%%--girl_if_param_smoking--%%%"
	,	"16" => nl2br( $tmp_message )		# "%%%--girldat_message--%%%"
	,	"17" => nl2br( $tmp_comment )		# "%%%--girldat_comment--%%%"
	,	"18" => $girl_enquete_list_part		# "%%%--girl_enquete_list_part--%%%"
	,	"19" => $girl_photo_repeats		# "%%%--girl_photo_repeats--%%%"
	,	"20" => $girldat_top_photo_path		# "%%%--girldat_top_photo_path--%%%"
	,	"21" => $gbdat[ 'panel_comment' ]		# "%%%--girldat_panel_comment--%%%"
	,	"22" => $girl_if_blog_link		# "%%%--girl_if_blog_link--%%%"
	,	"23" => $girl_basic_play_icon		# "%%%--girl_playinfo_basic_list--%%%"
	,	"24" => $girl_paid_option_icon		# "%%%--girl_playinfo_option_list--%%%"
	,	"28" => $voice_list_repeats		# "%%%--voice_list_repeats--%%%"
	,	"29" => $gauge_list_repeats		# "%%%--gauge_list_repeats--%%%"
	,	"30" => $gbdat[ 'panel_catch_copy' ]		# "%%%--girldat_panel_catch_copy--%%%"
	,	"31" => $catch_copy_dual		# "%%%--girldat_dual_catch_copy--%%%"
	,	"32" => $panel_copy_layer		# "%%%--panel_copy_layer--%%%"
	,	"33" => $dual_copy_layer		# "%%%--dual_copy_layer--%%%"
	,	"36" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
	,	"38" => $customer_comment		# "%%%--customer_comment--%%%"
	,	"39" => $customer_add		# "%%%--if_customer_add--%%%"
	,	"41" => $gbdat[ 'photo_key' ]		# "%%%--girldat_prof_key--%%%"
	,	"48" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
	,	"50" => $gbdat[ 'btype' ]		# "%%%--girldat_blood_type--%%%"
	,	"60" => $if_panel_movie_exists
	,	"61" => $movie_thum_all_repeats		# "%%%--movie_thum_all_repeats--%%%"
	,	"62" => $movie_thum_one_low_num		# "%%%--movie_thum_one_low_num--%%%"
	,	"63" => $movie_thum_one[ 1 ]		# "%%%--movie_thum_one_1--%%%"
	,	"64" => $movie_thum_one[ 2 ]		# "%%%--movie_thum_one_2--%%%"
	,	"65" => $movie_thum_one[ 3 ]		# "%%%--movie_thum_one_3--%%%"
	,	"70" => $photo_main_visual_repeats		# "%%%--photo_main_visual_repeats--%%%"
	,	"81" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
	,	"82" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
	,	"83" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
	,	"91" => $girl_if_diary_link		# "%%%--girl_if_diary_link--%%%"
	);
	$target_girl_detail = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $target_girl_detail );
	
	
	
	if ( isset( $ssi_additional )  &&  Count( $ssi_additional[ 'fr' ] ) > 0 )
	{	$target_girl_detail = Str_Replace( $ssi_additional[ 'fr' ] , $ssi_additional[ 'to' ] , $target_girl_detail );
		
	}


####################
#   前へ後へ
####################

$this_week = $webData->getScheDateArray();

if ( isset( $_REQUEST[ 'w' ] )  &&  in_array( $_REQUEST[ 'w' ] , Array( "1" , "2" ) ) )
{	$wd = $_REQUEST[ 'w' ];
} else
{	$wd = "0";
}
$webData->getScheGirlList( SubStr( $this_week[ $wd ][ 0 ] , 0 , 10 ) );

$timenum = Array( "early_shift" => "3" , "late_shift" => "5" );
if ( $wd != "0"  ||  (int)Date( "His" ) < 163000 )
{	$timelist = Array( "3" , "5" );
} else
{	$timelist = Array( "5" , "3" );
}

$where = "shop_id = ".$shop_id;
$where .= "  AND  setting_date = '".$this_week[ $wd ][ 0 ]."'";

$rtn = $mysql->select( "*" , "PanelGirlOrderSet" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$nowShowSet[ $data[ 'shift' ] ] = $data;
}

$allid[ 'e' ] = Array();
$allid[ 'l' ] = Array();
$idli[ 'e' ] = Array();
$idli[ 'l' ] = Array();
foreach ( $webData->sche_on as $oneid )
{	
	$scdat = $webData->schedule[ $oneid ];
	
	if ( (int)$scdat[ 'st_h' ] == 77  ||  (int)$scdat[ 'st_h' ] < 16  ||  ((int)$scdat[ 'st_h' ] == 16  &&  (int)$scdat[ 'st_m' ] == 0) )
	{	if ( !isset( $nowShowSet[ 3 ][ 'show_order' ] ) )
		{	$idli[ 'e' ][] = $oneid;
		}
		$allid[ 'e' ][] = $oneid;
	}
	
	if ( $scdat[ 'ed_h' ] >= 17  ||  $scdat[ 'ed_h' ] == 88  ||  $scdat[ 'ed_h' ] == 0 )
	{	if ( !isset( $nowShowSet[ 5 ][ 'show_order' ] ) )
		{	$idli[ 'l' ][] = $oneid;
		}
		$allid[ 'l' ][] = $oneid;
	}
	
}

if ( !isset( $nowShowSet[ 3 ][ 'show_order' ] ) )
{	$nowShowSet[ 3 ][ 'show_order' ] = implode( ',' , $idli[ 'e' ] );
}
if ( !isset( $nowShowSet[ 5 ][ 'show_order' ] ) )
{	$nowShowSet[ 5 ][ 'show_order' ] = implode( ',' , $idli[ 'l' ] );
}

$tmpShowSet = Array();
if ( isset( $_REQUEST[ 't' ] )  &&  ( $_REQUEST[ 't' ] == "early_shift"  ||  $_REQUEST[ 't' ] == "e" ) )
{	if ( $nowShowSet[ 3 ][ 'show_order' ] != "" )
	{	$tmpShowSet = explode( "," , $nowShowSet[ 3 ][ 'show_order' ] );
	}
	$time_code = "3";
	$_REQUEST[ 't' ] = "e";
} else if ( isset( $_REQUEST[ 't' ] )  &&  ( $_REQUEST[ 't' ] == "late_shift"  ||  $_REQUEST[ 't' ] == "l" ) )
{	if ( $nowShowSet[ 5 ][ 'show_order' ] != "" )
	{	$tmpShowSet = explode( "," , $nowShowSet[ 5 ][ 'show_order' ] );
	}
	$time_code = "5";
	$_REQUEST[ 't' ] = "l";
} else
{	$_REQUEST[ 't' ] = "";
	$time_code = "4";
	
	if ( isset( $nowShowSet[ 4 ] )  &&  $nowShowSet[ 4 ][ 'show_order' ] != "" )
	{	$tmpShowSet = explode( "," , $nowShowSet[ 4 ][ 'show_order' ] );
		
	} else
	{	$tmpShowSet = Array();
		foreach ( $timelist as $onekey )
		{	if ( isset( $nowShowSet[ $onekey ][ 'show_order' ] ) )
			{	foreach ( explode( "," , $nowShowSet[ $onekey ][ 'show_order' ] ) as $oneid )
				{	if ( $oneid != ""  &&  !in_array( $oneid , $tmpShowSet ) )
					{	$tmpShowSet[] = $oneid;
					}
				}
			}
			
		}
	}
}
if ( Count( $tmpShowSet ) > 0 )
{	#$show_girl_order = explode( "," , $nowShowSet[ 'show_order' ] );
	$show_girl_order = $tmpShowSet;
} else if ( Count( $webData->sche_on ) > 0 )
{	#$show_girl_order = $scheListList[ $_REQUEST[ 't' ] ];
	$show_girl_order = $webData->sche_on;
} else
{	$show_girl_order = Array();
}


if ( Count( $show_girl_order ) > 0 )
{
	$where = "open_flag = 1  AND  EFFECTIVE_FLAG = 1";
	$where .= "  AND  girl_id in (".implode( "," , $show_girl_order ).")";
	$rtn = $mysql->select( "girl_id,photo_key" , "GirlDataBasic" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$id2pk[ $data[ 'girl_id' ] ] = $data[ 'photo_key' ];
	}
}


$prev_id = "";
$next_id = "";
# $girl_id
$now_id = "";
$st_id = "";
$ed_id = "";
foreach ( $show_girl_order as $oneid )
{	if ( isset( $id2pk[ $oneid ] ) )
	{	$ed_id = $oneid;
		if ( $st_id == "" )
		{	$st_id = $oneid;
		}
		
		if ( $oneid == $girl_id )
		{	$now_id = $oneid;
		} else if ( $now_id == "" )
		{	$prev_id = $oneid;
		} else if ( $next_id == "" )
		{	$next_id = $oneid;
		}
	}
}
if ( $prev_id == "" )
{	$prev_id = $ed_id;
}
if ( $next_id == "" )
{	$next_id = $st_id;
}


$url_base = "profile.html?w=".$wd."&t=".$_REQUEST[ 't' ]."&girl=";


$mainpart_repl_bfr = Array
(	 "0" => "%%%--target_girl_detail--%%%"
,	 "1" => "%%%--prev_link_url--%%%"
,	 "2" => "%%%--next_link_url--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $target_girl_detail
,	 "1" => $url_base.$id2pk[ $prev_id ]	# "%%%--prev_link_url--%%%"
,	 "2" => $url_base.$id2pk[ $next_id ]	# "%%%--next_link_url--%%%"
);
$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );
######################################### 
header("Content-Type:text/html;charset=shift_jis");
echo $ContentsMainPart;
?>
