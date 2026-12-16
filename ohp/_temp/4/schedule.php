<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 

$cmptd = $pdhtml[ $htmlFreePageCode ];

	function get_holidays_this_month( $sty,$stm,$std , $edy,$edm,$edd )
	{	global $mysql;
		
		$holidays = Array();
		
		$where = "";
		$where .= "hdate >= '".$sty."-".$stm."-".$std."'";
		$where .= "  AND  ";
		$where .= "hdate <= '".$edy."-".$edm."-".$edd."'";
		
		$rtn = $mysql->select( "*" , "HolidayData" , $where );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$holidays[ $data[ 'hdate' ] ] = $data[ 'hname' ];
			
		}
		
			return $holidays;
	}


# 出勤データ用
$webData->getGirlBasicOrder();

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] );

# 本日判定～１週間分の日付get
if ( isset( $scheduleDateCnt ) )
{	$sdc_v = $scheduleDateCnt + 1;
	$sdc_k = $scheduleDateCnt;
} else
{	$sdc_v = 7;
	$sdc_k = 6;
}
#$this_week = $webData->getScheDateArray();
$this_week = $webData->getScheDateArray( $sdc_v );

# 祝日判定
$holidays = get_holidays_this_month
(	SubStr( $this_week[ 0 ][ 0 ] , 0 , 4 ) , SubStr( $this_week[ 0 ][ 0 ] , 5 , 2 ) , SubStr( $this_week[ 0 ][ 0 ] , 8 , 2 )
,	SubStr( $this_week[ $sdc_k ][ 0 ] , 0 , 4 ) , SubStr( $this_week[ $sdc_k ][ 0 ] , 5 , 2 ) , SubStr( $this_week[ $sdc_k ][ 0 ] , 8 , 2 )
);

## 出勤
if ( isset( $_REQUEST[ 'w' ] )  &&  is_numeric( $_REQUEST[ 'w' ] )  &&  $_REQUEST[ 'w' ] >= 0  &&  $_REQUEST[ 'w' ] <= $sdc_k )
{	$cdkey = $_REQUEST[ 'w' ];
} else
{	$cdkey = 0;
}
$webData->getScheGirlList( SubStr( $this_week[ $cdkey ][ 0 ] , 0 , 10 ) );

# cast詳細データ取得
$webData->getGirlDataList();


$webData->addFullFromAllId();
#$webData->girlFullDataConvert( Array( "DataPhoto","TypeIcon" ) );
$webData->girlFullDataConvert( Array( "TypeIconV2" ) );

$webData->girlMovieLinkMake( $webData->girl_list );

$webData->getShopOriginalSelect();

# トピックスデータ
$webData->getShortTopics( "day" , 7 , Array(2,5,7) );
$update_cast = Array();
foreach ( $webData->topics_data as $onedat )
{	if ( isset( $onedat[ 'girl_id' ] )  &&  $onedat[ 'girl_id' ] != ''  &&  isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
	{	if ( !in_array( $onedat[ 'girl_id' ] , $update_cast ) )
		{	$update_cast[] = $onedat[ 'girl_id' ];
		}
	}
}

# 早番遅番切り替え時間
$shift_ct = 17;
if ( isset( $shop_data[ 'time_d' ] )  &&  is_numeric( $shop_data[ 'time_d' ] )  &&  $shop_data[ 'time_d' ] != 0 )
{	$shift_ct = $shop_data[ 'time_d' ];
} else if ( isset( $shift_change_time )  &&  is_numeric( $shift_change_time )  &&  $shift_change_time != 0 )
{	$shift_ct = $shift_change_time;
}

# 性病検査日用
$day30bfr = (int)Date( "Ymd" , mktime( 0,0,0, Date( "m" ) , ( Date( "d" ) - 30 ) , Date("Y") ) );

# グループ店舗
$group_shop_list = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopData" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$group_shop_list[ $data[ 'shop_id' ] ] = $data;
}

$shop_ns = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopNoOHP" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$shop_ns[ $data[ 'shop_ns' ] ] = $data;
}


$sche_time_list = Array
(	Array( "a" , "all"   , "" )
,	Array( "e" , "early" , "早番" )
,	Array( "l" , "late"  , "遅番" )
);

#if ( (int)Date( 'H' ) < 17 )
#{	$if_early_active = " active"; # %%%--if_early_active--%%%
#	$if_late_active = ""; # %%%--if_late_active--%%%
#} else
#{	$if_early_active = ""; # %%%--if_early_active--%%%
#	$if_late_active = " active"; # %%%--if_late_active--%%%
#}


# 日付表示パート
$date_add_class = "";
$date_pager_part = "";
foreach ( $this_week as $wdkey => $odat )
{	if ( isset( $holidays[ $odat[ 0 ] ] ) )
	{	$liclass = "holiday";
	} else if ( $odat[ 1 ] == "0" )
	{	$liclass = "holiday";
	} else if ( $odat[ 1 ] == "6" )
	{	$liclass = "saturday";
	} else
	{	$liclass = "weekday";
	}
	
	$if_target_on = "";
	if ( $wdkey == $cdkey )
	{	$date_add_class = $liclass;
		$liclass .= " active";
		$if_target_on = " on";
	}
	
	$dppart_bfr = Array
	(	 "0" => "%%%--target_class--%%%"
	,	 "1" => "%%%--target_url--%%%"
	,	 "2" => "%%%--target_month--%%%"
	,	 "3" => "%%%--target_day--%%%"
	,	 "4" => "%%%--target_weekday--%%%"
	,	 "5" => "%%%--if_target_on--%%%"
	);
	$dppart_aft = Array
	(	 "0" => $liclass		# "%%%--target_class--%%%"
	,	 "1" => $dual_domain_dir."/schedule.html?w=".$wdkey		# "%%%--target_url--%%%"
	,	 "2" => (int)SubStr( $odat[ 0 ] , 5 , 2 )		# "%%%--target_month--%%%"
	,	 "3" => (int)SubStr( $odat[ 0 ] , 8 , 2 )		# "%%%--target_day--%%%"
	,	 "4" => $weekday_arr[ $odat[ 1 ] ]		# "%%%--target_weekday--%%%"
	,	 "5" => $if_target_on		# "%%%--if_target_on--%%%"
	);
	
	$date_pager_part .= Str_Replace( $dppart_bfr , $dppart_aft , $cmptd[ 3 ] );
	
}


$sche_girl_repeats = Array
(	"a" => ""
,	"e" => ""
,	"l" => ""
);
$sche_girl_count = Array
(	"a" => 0
,	"e" => 0
,	"l" => 0
);
foreach ( $webData->sche_on as $oneid )
{	if ( isset( $webData->girl_data[ $oneid ] ) )
	{	$gbdat = $webData->girl_data[ $oneid ];
		if ( isset( $webData->girl_full[ $oneid ] ) )
		{	$gcdat = $webData->girl_full[ $oneid ];
		}
		$scdat = $webData->schedule[ $oneid ];
		
		if ( isset( $scdat[ 'time_undecided' ] )  &&  $scdat[ 'time_undecided' ] == "1" )
		{	$sctime = "未定";
			
		} else
		{	$sctime = "";
			if ( $scdat[ 'st_h' ] == 77 )
			{	$sctime .= "日の出";
			} else
			{	$sctime .= Str_pad( $scdat[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
			}
			$sctime .= "～";
			if ( $scdat[ 'ed_h' ] == 88 )
			{	$sctime .= "LAST";
			} else if ( $scdat[ 'ed_h' ] == 0 )
			{	$sctime .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			} else
			{	$sctime .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			}
		}
		
		if ( isset( $gbdat[ 'comment_deco' ] )  &&  $gbdat[ 'comment_deco' ] != "" )
		{	$tmp_comment = $gbdat[ 'comment_deco' ];
		} else
		{	$tmp_comment = $gbdat[ 'comment' ];
		}
		
		if ( isset( $gbdat[ 'message_deco' ] )  &&  $gbdat[ 'message_deco' ] != "" )
		{	$tmp_message = $gbdat[ 'message_deco' ];
		} else
		{	$tmp_message = $gbdat[ 'message' ];
		}
		
		$other_shop_id = 0;
		if ( isset( $scdat[ 'other_shop' ] ) )
		{	$other_shop_id = $scdat[ 'other_shop' ];
		}
		$if_other_shop_sche = "";
		if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] ) || isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 11 ] ) )
		{	
			$temp_repl_bfr = Array
			(	"0" => "%%%--other_shop_id--%%%" #, "該当店舗ID"
			,	"1" => "%%%--other_shop_name--%%%" #, "該当店舗名"
			,	"2" => "%%%--other_shop_schedule--%%%" #, "該当店舗出勤ページURL"
			,	"6" => "%%%--other_shop_short_name--%%%"
			,	"7" => "%%%--other_shop_very_short--%%%"
			,	"8" => "%%%--tag_start_a_sche--%%%"
			,	"9" => "%%%--tag_end_a--%%%"
			);
			if ( isset( $group_shop_list[ $other_shop_id ] ) )
			{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
				$temp_repl_aft = Array
				(	"0" => $other_shop_id	# "%%%--other_shop_id--%%%" #, "該当店舗ID"
				,	"1" => $group_shop_list[ $other_shop_id ][ 'shop_name' ]	# "%%%--other_shop_name--%%%" #, "該当店舗名"
				,	"2" => $other_shop_sche_url	# "%%%--other_shop_schedule--%%%" #, "該当店舗出勤ページURL"
				,	"6" => $group_shop_list[ $other_shop_id ][ 'short_name' ]		# "%%%--today_other_short_name--%%%"
				,	"7" => $group_shop_list[ $other_shop_id ][ 'very_short' ]		# "%%%--today_other_very_short--%%%"
				,	"8" => "<a href=\"".$other_shop_sche_url."\" target=\"_blank\">"	# "%%%--tag_start_a_sche--%%%"
				,	"9" => "</a>"	# "%%%--tag_end_a--%%%"
				);
			} else
			{	
				$temp_repl_aft = Array
				(	"0" => $other_shop_id	# "%%%--other_shop_id--%%%" #, "該当店舗ID"
				,	"1" => $shop_ns[ $other_shop_id ][ 'shop_name' ]	# "%%%--other_shop_name--%%%" #, "該当店舗名"
				,	"2" => ""	# "%%%--other_shop_schedule--%%%" #, "該当店舗出勤ページURL"
				,	"6" => $shop_ns[ $other_shop_id ][ 'short_name' ]		# "%%%--today_other_short_name--%%%"
				,	"7" => $shop_ns[ $other_shop_id ][ 'very_short' ]		# "%%%--today_other_very_short--%%%"
				,	"8" => ""	# "%%%--tag_start_a_sche--%%%"
				,	"9" => ""	# "%%%--tag_end_a--%%%"
				);
			}
			$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 11 ] );
			$girldat_today_sche_code = "2";
			if ( isset( $cmptd[ 13 ] ) )
			{	
				$temp_repl_bfr = Array
				(	"0" => "%%%--today_sche_time--%%%"
				,	"3" => "%%%--today_other_shop_id--%%%"
				,	"4" => "%%%--today_other_shop_schedule--%%%"
				,	"5" => "%%%--today_other_shop_name--%%%"
				,	"6" => "%%%--today_other_short_name--%%%"
				,	"7" => "%%%--today_other_very_short--%%%"
				,	"8" => "%%%--tag_start_a_sche--%%%"
				,	"9" => "%%%--tag_end_a--%%%"
				);
				if ( isset( $group_shop_list[ $other_shop_id ] ) )
				{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
					$temp_repl_aft = Array
					(	"0" => $sctime		# "%%%--today_sche_time--%%%"
					,	"3" => $other_shop_id		# "%%%--today_other_shop_id--%%%"
					,	"4" => $other_shop_sche_url		# "%%%--today_other_shop_schedule--%%%"
					,	"5" => $group_shop_list[ $other_shop_id ][ 'shop_name' ]		# "%%%--today_other_shop_name--%%%"
					,	"6" => $group_shop_list[ $other_shop_id ][ 'short_name' ]		# "%%%--today_other_short_name--%%%"
					,	"7" => $group_shop_list[ $other_shop_id ][ 'very_short' ]		# "%%%--today_other_very_short--%%%"
					,	"8" => "<a href=\"".$other_shop_sche_url."\" target=\"_blank\">"	# "%%%--tag_start_a_sche--%%%"
					,	"9" => "</a>"	# "%%%--tag_end_a--%%%"
					);
				} else
				{	
					$temp_repl_aft = Array
					(	"0" => $sctime		# "%%%--today_sche_time--%%%"
					,	"3" => $other_shop_id		# "%%%--today_other_shop_id--%%%"
					,	"4" => ""		# "%%%--today_other_shop_schedule--%%%"
					,	"5" => $shop_ns[ $other_shop_id ][ 'shop_name' ]		# "%%%--today_other_shop_name--%%%"
					,	"6" => $shop_ns[ $other_shop_id ][ 'short_name' ]		# "%%%--today_other_short_name--%%%"
					,	"7" => $shop_ns[ $other_shop_id ][ 'very_short' ]		# "%%%--today_other_very_short--%%%"
					,	"8" => ""	# "%%%--tag_start_a_sche--%%%"
					,	"9" => ""	# "%%%--tag_end_a--%%%"
					);
				}
				$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 13 ] );
				
			}
			
		} else
		{	$girldat_today_sche_code = "1";
			if ( isset( $cmptd[ 12 ] ) )
			{	
				$temp_repl_bfr = Array
				(	"0" => "%%%--today_sche_time--%%%"
				,	"1" => "%%%--girldat_prof_url--%%%"
				);
				$temp_repl_aft = Array
				(	"0" => $sctime		# "%%%--today_sche_time--%%%"
				,	"1" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
				);
				$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 12 ] );
				
			}
		}
		
		
		# girl_if_newface
		$girl_if_newface = "";
		if ( isset( $cmptd[ 9 ] ) )
		{	if ( in_array( $gbdat[ 'girl_id' ] , $webData->newface ) )
			{	$girl_if_newface = Str_Replace
					(	Array( "%%%--girldat_join_date_short--%%%" )
					,	Array( Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 5 , 5 ) ) )
					,	$cmptd[ 9 ]
					);
			}
		}
		
		if ( !isset( $gbdat[ 'icon' ] ) )
		{	$gbdat[ 'icon' ] = Array();
		}
		
		# girl_type_icon_list
		$girl_type_icon_list = "";
		if ( isset( $cmptd[ 8 ] ) )
		{	# girl_type_icon_list
			$ic = 0;
			foreach ( $webData->icon_list as $oneic )
			{	$iname = $webData->icon_name[ $oneic ];
				if ( in_array( $oneic , $gbdat[ 'icon' ] ) )
				{	$ic++;
					$tmp_icn_bfr = Array
					(	 "0" => "%%%--girldat_type_code--%%%"
					,	 "1" => "%%%--girldat_type_name--%%%"
					);
					$tmp_icn_aft = Array
					(	 "0" => $oneic		# "%%%--girldat_type_code--%%%"
					,	 "1" => $iname		# "%%%--girldat_type_name--%%%"
					);
					
					$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 8 ] );
					
					if ( $ic == $shop_data[ 'g_type_cnt' ] )
					{		break 1;
					}
				}
			}
		}
		
		$if_no_smoking_icon = "";
		if ( $gbdat[ 'smoking' ] == 2 )
		{	$if_no_smoking_icon = $cmptd[ 4 ];
		}
		
		$if_no_tatoo_icon = "";
		if ( $gbdat[ 'tatoo' ] == 2 )
		{	$if_no_tatoo_icon = $cmptd[ 5 ];
		}
		
		
		$if_photo_blog_icon = "";
		if ( $gbdat[ 'blog_link' ] == 1 )
		{	$if_photo_blog_icon = $cmptd[ 6 ];
		}
		
		$if_movie_link_icon = "";
		if ( $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_link' ] )  &&  $gcdat[ 'movie_link' ] != "" )
		{	#$if_movie_link_icon = $cmptd[ 7 ];
			$temp_repl_bfr = Array
			(	"0" => "%%%--movie_page_url--%%%"
			,	"1" => "%%%--movie_title--%%%"
			);
			$temp_repl_aft = Array
			(	"0" => $gcdat[ 'movie_link' ]		# "%%%--movie_page_url--%%%"
			,	"1" => $gbdat[ 'moviemsg' ]		# "%%%--movie_title--%%%"
			);
			
			$if_movie_link_icon = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 7 ] );
			
		}
		
		# girl_discount_text
		$girl_discount_text = "";
		if ( isset( $cmptd[ 10 ] ) )
		{	if ( $gbdat[ 'discount_flag' ] == "1" )
			{	$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_discount_text--%%%"
				,	 "1" => "%%%--girldat_name--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $gbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
				,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				);
				$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 10 ] );
			}
		}
		
		# 性病検査日
		$if_hygiene_date = "";
		if ( isset( $cmptd[ 15 ] )  &&  Trim( $cmptd[ 15 ] ) != "" )
		{	if ( $gbdat[ 'hygiene_date' ] != "" )
			{	$chkday = (int)Str_Replace( "-" , "" , $gbdat[ 'hygiene_date' ] );
				
				if ( $chkday >= $day30bfr )
				{	
					$repl_bfr_ary = Array
					(	"1" => "%%%--hygiene_date--%%%"
					);
					$repl_aft_ary = Array
					(	"1" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'hygiene_date' ] , 5 , 5 ) )		# "%%%--hygiene_date--%%%"
					);
					$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 15 ] );
				}
				
			}
		}
		
		$update_icon = "";
		if ( $cmptd[ 14 ] )
		{	if ( in_array( $oneid , $update_cast ) )
			{	$update_icon = $cmptd[ 14 ];
			}
		}
		
		if ( isset( $gbdat[ 'photo_ary' ][ 0 ] )  &&  $gbdat[ 'photo_ary' ][ 0 ] != "" )
		{	$label_photo = $dual_domain_dir."/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
			
		} else
		{	$label_photo = $dual_domain_dir."/com/temp4/img/nophoto.jpg";
		}
		
		# 年齢非表示対応
		if ( (int)$gbdat[ 'age' ] > 17 )
		{	$girldat_mk_age = "(".$gbdat[ 'age' ].")";
			$girldat_ks_age = $gbdat[ 'age' ]."歳";
			$girldat_mk_ks_age = "(".$gbdat[ 'age' ]."歳)";
		} else
		{	$girldat_mk_age = "";
			$girldat_ks_age = "";
			$girldat_mk_ks_age = "";
		}
		
		if ( Count( $webData->sorg ) > 0 )
		{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $cmptd[ 1 ] , $oneid );
		} else
		{	$girl_part_temp1 = $cmptd[ 1 ];
		}
		$onegirl_repl_bfr = Array
		(	 "0" => "%%%--girldat_prof_url--%%%"
		,	 "1" => "%%%--girldat_photo_l--%%%"
		,	 "2" => "%%%--girldat_join_date--%%%"
		,	 "3" => "%%%--girldat_name--%%%"
		,	 "4" => "%%%--girldat_age--%%%"
		,	 "5" => "%%%--girldat_size_tall--%%%"
		,	 "6" => "%%%--girldat_size_bust--%%%"
		,	 "7" => "%%%--girldat_size_cup--%%%"
		,	 "8" => "%%%--girldat_size_waist--%%%"
		,	 "9" => "%%%--girldat_size_hip--%%%"
		,	"10" => "%%%--girldat_catch_copy--%%%"
		,	"11" => "%%%--girldat_comment--%%%"
		,	"12" => "%%%--girldat_message--%%%"
		,	"13" => "%%%--girl_today_sche_time--%%%"
		,	"14" => "%%%--if_no_smoking_icon--%%%"
		,	"15" => "%%%--if_no_tatoo_icon--%%%"
		,	"16" => "%%%--if_photo_blog_icon--%%%"
		,	"17" => "%%%--if_movie_link_icon--%%%"
		,	"18" => "%%%--girl_type_icon_list--%%%"
		,	"19" => "%%%--girl_if_newface--%%%"
		,	"20" => "%%%--girl_discount_text--%%%"
		,	"21" => "%%%--girldat_today_sche_code--%%%"
		,	"22" => "%%%--girldat_today_sche_value--%%%"
		,	"28" => "%%%--if_other_shop_sche--%%%"
		,	"31" => "%%%--girl_update_icon--%%%"
		,	"40" => "%%%--if_hygiene_date--%%%"
		,	"41" => "%%%--girldat_photo_1--%%%"
		,	"51" => "%%%--girldat_mk_age--%%%"
		,	"52" => "%%%--girldat_ks_age--%%%"
		,	"53" => "%%%--girldat_mk_ks_age--%%%"
		);
		$onegirl_repl_aft = Array
		(	 "0" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
		,	 "1" => $gbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
		,	 "2" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 0 , 10 ) )		# "%%%--girldat_join_date--%%%"
		,	 "3" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
		,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
		,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
		,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
		,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
		,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
		,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
		,	"10" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
		,	"11" => $tmp_comment		# "%%%--girldat_comment--%%%"
		,	"12" => $tmp_message		# "%%%--girldat_message--%%%"
		,	"13" => $sctime		# "%%%--girl_today_sche_time--%%%"
		,	"14" => $if_no_smoking_icon		# "%%%--if_no_smoking_icon--%%%"
		,	"15" => $if_no_tatoo_icon		# "%%%--if_no_tatoo_icon--%%%"
		,	"16" => $if_photo_blog_icon		# "%%%--if_photo_blog_icon--%%%"
		,	"17" => $if_movie_link_icon		# "%%%--if_movie_link_icon--%%%"
		,	"18" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
		,	"19" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
		,	"20" => $girl_discount_text		# "%%%--girl_discount_text--%%%"
		,	"21" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
		,	"22" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
		,	"28" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
		,	"31" => $update_icon		# "%%%--girl_update_icon--%%%"
		,	"40" => $if_hygiene_date
		,	"41" => $label_photo		# "%%%--girldat_photo_1--%%%"
		,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
		,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
		,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
		);
		
		#$sche_girl_repeats .= Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 1 ] );
		$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $girl_part_temp1 );
		
			$sche_girl_repeats[ 'a' ] .= $girl_part_temp1;
			$sche_girl_count[ 'a' ]++;
		if ( $scdat[ 'st_h' ] == 77  ||  $scdat[ 'st_h' ] < $shift_ct )
		{	$sche_girl_repeats[ 'e' ] .= $girl_part_temp1;
			$sche_girl_count[ 'e' ]++;
		}
		if ( $scdat[ 'ed_h' ] == 0  ||  $scdat[ 'ed_h' ] > $shift_ct  ||  ($scdat[ 'ed_h' ]==$shift_ct && $scdat[ 'ed_m' ]==30) )
		{	$sche_girl_repeats[ 'l' ] .= $girl_part_temp1;
			$sche_girl_count[ 'l' ]++;
		}
	}
}

$sche_part_time_repeats = "";
foreach ( $sche_time_list as $onetime )
{	
	$temp_repl_bfr = Array
	(	"0" => "%%%--sche_girl_repeats--%%%"
	,	"1" => "%%%--sche_time_code--%%%"
	,	"2" => "%%%--sche_time_name--%%%"
	,	"3" => "%%%--sche_time_div--%%%"
	,	"4" => "%%%--sche_girl_count--%%%"
	,	"5" => "%%%--target_date_m--%%%"
	,	"6" => "%%%--target_date_d--%%%"
	,	"7" => "%%%--target_date_wn--%%%"
	,	"8" => "%%%--target_date_wc--%%%"
	);
	$temp_repl_aft = Array
	(	"0" => $sche_girl_repeats[ $onetime[ 0 ] ]		# "%%%--sche_girl_repeats--%%%"
	,	"1" => $onetime[ 0 ]		# "%%%--sche_time_code--%%%"
	,	"2" => $onetime[ 1 ]		# "%%%--sche_time_name--%%%"
	,	"3" => $onetime[ 2 ]		# "%%%--sche_time_div--%%%"
	,	"4" => $sche_girl_count[ $onetime[ 0 ] ]		# "%%%--sche_girl_count--%%%"
	,	"5" => SubStr( $this_week[ $cdkey ][ 0 ] , 5 , 2 )		# "%%%--target_date_m--%%%"
	,	"6" => SubStr( $this_week[ $cdkey ][ 0 ] , 8 , 2 )		# "%%%--target_date_d--%%%"
	,	"7" => $weekday_arr[ $this_week[ $cdkey ][ 1 ] ]		# "%%%--target_date_wn--%%%"
	,	"8" => $date_add_class		# "%%%--target_date_wc--%%%"
	);
	
	$sche_part_time_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 2 ] );
}


/*
# 日付表示パート
$date_select_option = "";
foreach ( $this_week as $wdkey => $odat )
{	
	$if_cnt_selected = "";
	if ( $cdkey == $wdkey )
	{	$if_cnt_selected = " active";
	}
	
	$dppart_bfr = Array
	(	 "0" => "%%%--target_opt_value--%%%"
	,	 "1" => "%%%--if_cnt_selected--%%%"
	,	 "2" => "%%%--target_month--%%%"
	,	 "3" => "%%%--target_day--%%%"
	,	 "4" => "%%%--target_weekday--%%%"
#	,	 "5" => ""
	);
	$dppart_aft = Array
	(	 "0" => $wdkey		# "%%%--target_opt_value--%%%"
	,	 "1" => $if_cnt_selected		# "%%%--if_cnt_selected--%%%"
	,	 "2" => (int)SubStr( $odat[ 0 ] , 5 , 2 )		# "%%%--target_month--%%%"
	,	 "3" => (int)SubStr( $odat[ 0 ] , 8 , 2 )		# "%%%--target_day--%%%"
	,	 "4" => $weekday_arr[ $odat[ 1 ] ]		# "%%%--target_weekday--%%%"
	);
	
	$date_select_option .= Str_Replace( $dppart_bfr , $dppart_aft , $cmptd[ 3 ] );
	
}
*/


if ( $cdkey == 0 )
{	$today_date_print = "本日";
} else
{	$today_date_print = (int)SubStr( $this_week[ $cdkey ][ 0 ] , 5 , 2 )."/".(int)SubStr( $this_week[ $cdkey ][ 0 ] , 8 , 2 );
}

$mainpart_repl_bfr = Array
(	"0" => "%%%--sche_part_time_repeats--%%%"
#,	"1" => "%%%--if_early_active--%%%"
#,	"2" => "%%%--if_late_active--%%%"
,	"3" => "%%%--today_date_y--%%%"
,	"4" => "%%%--today_date_m--%%%"
,	"5" => "%%%--today_date_d--%%%"
,	"6" => "%%%--today_date_w--%%%"
,	"7" => "%%%--date_pager_part--%%%"
,	"8" => "%%%--today_date_print--%%%"
#,	"8" => "%%%--one_cast_repeats--%%%"
#,	"11" => "%%%--prev_day_link--%%%"
#,	"12" => "%%%--next_day_link--%%%"
);
$mainpart_repl_aft = Array
(	"0" => $sche_part_time_repeats		# "%%%--sche_part_time_repeats--%%%"
#,	"1" => $if_early_active		# "%%%--if_early_active--%%%"
#,	"2" => $if_late_active		# "%%%--if_late_active--%%%"
,	"3" => SubStr( $this_week[ $cdkey ][ 0 ] , 0 , 4 )		# "%%%--today_date_y--%%%"
,	"4" => SubStr( $this_week[ $cdkey ][ 0 ] , 5 , 2 )		# "%%%--today_date_m--%%%"
,	"5" => SubStr( $this_week[ $cdkey ][ 0 ] , 8 , 2 )		# "%%%--today_date_d--%%%"
,	"6" => $weekday_arr[ $this_week[ $cdkey ][ 1 ] ]		# "%%%--today_date_w--%%%"
,	"7" => $date_pager_part		# "date_pager_part"
,	"8" => $today_date_print		# "%%%--today_date_print--%%%"
#,	"11" => $prev_day_link		# "%%%--prev_day_link--%%%"
#,	"12" => $next_day_link		# "%%%--next_day_link--%%%"
);

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>