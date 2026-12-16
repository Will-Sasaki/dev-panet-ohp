<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}

$cmptd = $pdhtml[ $htmlFreePageCode ];

	if ( $_SERVER[ 'HTTPS' ] == "on" )
	{	$httpst = "https://";
	} else
	{	$httpst = "http://";
	}


# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] );

# cast詳細データ取得
$webData->getGirlDataList();

# 本日判定～１週間分の日付get
$this_week = $webData->getScheDateArray();

# 出勤データ用
$webData->getGirlBasicOrder();

## 出勤
$webData->getScheGirlList();

# 次回出勤
$webData->getNextFullScheduleAll( $this_week );


$webData->addFullFromAllId();
#$webData->girlFullDataConvert( Array( "DataPhoto","TypeIcon" ) );
$webData->girlFullDataConvert( Array( "TypeIcon" ) );

$webData->getRealTimeNews( 3 , Array("4") );

# 速報のデータのhtml化
$newface_rtNews = Array();
if ( Count( $webData->rtn_data ) > 0 )
{	$webData->rtnConvertForPrint();
	foreach ( $webData->rtn_data as $onenews )
	{	if ( $onenews[ 'news_genre' ] == "1" )
		{	$rtNews = $onenews;
		} else if ( $onenews[ 'news_genre' ] == "4" )
		{	$newface_rtNews[] = $onenews;
		}
	}
}

$webData->girlMovieLinkMake( $webData->girl_list );

$webData->getShopOriginalSelect();

# 新人並び替え
$nf_order = Array();
$clm = "gs_order";
$where = "shop_id = ".$shop_id."  AND  EFFECTIVE_FLAG = 1";
$ext = " ORDER BY gsno_id DESC LIMIT 1";
$rtn = $mysql->select( $clm , "GirlShowNewfaceOrder" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$nf_order = explode( "," , $data[ 'gs_order' ] );
}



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



$newface_girl_repeats = "";
$todate = (int)Date( "Ymd" );
$newstar = Array();
foreach ( $webData->newface as $oneid )
{	if ( !in_array( $oneid , $nf_order ) )
	{	$newstar[] = $oneid;
	}
}
foreach ( $nf_order as $oneid )
{	$newstar[] = $oneid;
}

foreach ( $newstar as $oneid )
{	if ( isset( $webData->girl_data[ $oneid ] )  &&  in_array( $oneid , $webData->newface ) )
	{	$gbdat = $webData->girl_data[ $oneid ];
		
		if ( isset( $webData->girl_full[ $oneid ] ) )
		{	$gcdat = $webData->girl_full[ $oneid ];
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
		
		$other_shop_id = "";
		$nextsche_code = "2";
		if ( in_array( $oneid , $webData->sche_on ) )
		{	$scdate = "本日出勤&nbsp;";
			$nextsche_code = "1";
		} else if ( isset( $gbdat[ 'next_sche' ] ) )
		{	$scdate = "";
			#$scdate = "<small>".Str_Replace( "-" , "/" , SubStr( $gbdat[ 'next_sche' ][ 0 ] , 5 , 5 ) )."出勤&nbsp;</small>";
			$scdate = "<small>";
			$scdate .= (int)SubStr( $gbdat[ 'next_sche' ][ 0 ] , 5 , 2 );
			$scdate .= "/";
			$scdate .= (int)SubStr( $gbdat[ 'next_sche' ][ 0 ] , 8 , 2 );
			$scdate .= "出勤&nbsp;";
		} else
		{	$scdate = "";
			$sctime = "<small>出勤予定:要電話確認</small>";
			#if ( $shop_id == 26  &&  $todate < 20211030 )
			#{	$sctime = "<small>出勤予定:近日公開！</small>";
			#}
		}
		
		$if_today_sche = "";
		$girldat_today_sche_code = "3";
		$girldat_today_sche_value = "";
		if ( $scdate != "" )
		{	
			if ( in_array( $oneid , $webData->sche_on ) )
			{	
				$sctime = "";
				$scdat = $webData->schedule[ $oneid ];
				if ( $scdat[ 'st_h' ] == "77" )
				{	$sctime .= "日の出";
				} else
				{	$sctime .= Str_pad( $scdat[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
				}
				$sctime .= "～";
				if ( $scdat[ 'ed_h' ] == "88" )
				{	$sctime .= "LAST&nbsp;";
				} else if ( $scdat[ 'ed_h' ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
				{	$sctime .= "23:59";
				} else if ( $scdat[ 'ed_h' ] == "0" )
				{	$sctime .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
				} else
				{	$sctime .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
				}
				
				if ( isset( $scdat[ 'other_shop' ] )  &&  $scdat[ 'other_shop' ] != ""  &&  (isset( $group_shop_list[ $scdat[ 'other_shop' ] ] ) || isset( $shop_ns[ $scdat[ 'other_shop' ] ] )) )
				{	$other_shop_id = $scdat[ 'other_shop' ];
					$girldat_today_sche_code = "2";
					if ( isset( $cmptd[ 12 ] ) )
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
						{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'sp_url' ]."/schedule.html";
							if ( in_array( $group_shop_list[ $other_shop_id ][ 'temp_num' ] , Array( 1,5 ) ) )
							{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule/";
							} else
							{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'sp_url' ]."/schedule.html";
							}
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
						$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 12 ] );
						
					}
				} else
				{	$girldat_today_sche_code = "1";
					if ( isset( $cmptd[ 11 ] ) )
					{	
						$temp_repl_bfr = Array
						(	"0" => "%%%--today_sche_time--%%%"
						,	"1" => "%%%--girldat_prof_url--%%%"
						);
						$temp_repl_aft = Array
						(	"0" => $sctime		# "%%%--today_sche_time--%%%"
						,	"1" => "/sp/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
						);
						$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 11 ] );
						
					}
					
					
				}
				
			} else
			{	
				$tt = $gbdat[ 'next_sche' ][ 1 ];
				$sctime = "";
				if ( $tt[ 0 ] == "77" )
				{	$sctime .= "日の出";
				} else
				{	$sctime .= Str_pad( $tt[ 0 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 1 ] , 2 , "0" , STR_PAD_LEFT );
				}
				$sctime .= "～";
				if ( $tt[ 2 ] == "88" )
				{	$sctime .= "LAST&nbsp;";
				} else if ( $tt[ 2 ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
				{	$sctime .= "23:59";
				} else if ( $tt[ 2 ] == "0" )
				{	$sctime .= "24:".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
				} else
				{	$sctime .= Str_pad( $tt[ 2 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
				}
				
				if ( isset( $tt[ 4 ] )  &&  $tt[ 4 ] != ""  &&  (isset( $group_shop_list[ $tt[ 4 ] ] ) || isset( $shop_ns[ $tt[ 4 ] ] )) )
				{	$other_shop_id = $tt[ 4 ];
				}
				
			}
			
			#$sctime = $tt[ 0 ].":".$tt[ 1 ]."～".$tt[ 2 ].":".$tt[ 3 ];
			
		}
		
		if ( $girldat_today_sche_code == "3" )
		{	
			if ( isset( $cmptd[ 13 ] ) )
			{	
				$temp_repl_bfr = Array
				(	"1" => "%%%--girldat_prof_url--%%%"
				);
				$temp_repl_aft = Array
				(	"1" => "/sp/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
				);
				$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 13 ] );
				
			}
			
		}
		
		$if_other_shop_sche = "";
		if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] ) || isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 10 ] ) )
		{	$temp_repl_bfr = Array
			(	"0" => "%%%--other_shop_id--%%%" #, "該当店舗ID"
			,	"1" => "%%%--other_shop_name--%%%" #, "該当店舗名"
			,	"2" => "%%%--other_shop_schedule--%%%" #, "該当店舗出勤ページURL"
			,	"6" => "%%%--other_shop_short_name--%%%"
			,	"7" => "%%%--other_shop_very_short--%%%"
			,	"8" => "%%%--tag_start_a_sche--%%%"
			,	"9" => "%%%--tag_end_a--%%%"
			);
			if ( isset( $group_shop_list[ $other_shop_id ] ) )
			{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'sp_url' ]."/schedule.html";
				if ( in_array( $group_shop_list[ $other_shop_id ][ 'temp_num' ] , Array( 1,5 ) ) )
				{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule/";
				} else
				{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'sp_url' ]."/schedule.html";
				}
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
			$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 10 ] );
		}
		
		$if_today_sche = Str_Replace( Array("%%%--girldat_next_sche_value--%%%" , "%%%--if_other_shop_sche--%%%") , Array($scdate.$sctime , $if_other_shop_sche) , $cmptd[ 2 ] );
		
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
		#if ( $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_link' ] )  &&  $gcdat[ 'movie_link' ] != "" )
		if ( $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_2022' ] )  &&  $gcdat[ 'movie_2022' ] != "" )
		{	#$if_movie_link_icon = $cmptd[ 7 ];
			$temp_repl_bfr = Array
			(	"0" => "%%%--movie_page_url--%%%"
			,	"1" => "%%%--movie_title--%%%"
			);
			$temp_repl_aft = Array
			(	"0" => $gcdat[ 'movie_2022' ]		# "%%%--movie_page_url--%%%"
			,	"1" => $gbdat[ 'moviemsg' ]		# "%%%--movie_title--%%%"
			);
			
			$if_movie_link_icon = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 7 ] );
			
		}
		
		# girl_type_icon_list
		$girl_type_icon_list = "";
		if ( isset( $cmptd[ 8 ] ) )
		{	# girl_type_icon_list
			$ic = 0;
			#foreach ( $webData->icon_name as $oneic => $iname )
			#{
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
			#		,	 "1" => $webData->icon_name[ $oneic ]		# "%%%--girldat_type_name--%%%"
					);
					
					$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 8 ] );
					
					if ( $ic == $shop_data[ 'g_type_cnt' ] )
					{		break 1;
					}
				}
			}
			/*
			foreach ( $gbdat[ 'icon' ] as $oneiid )
			{	$girl_type_icon_list .= Trim( Str_Replace
					(	Array( "%%%--girldat_type_code--%%%" , "%%%--girldat_type_name--%%%" )
					,	Array( $oneiid , $webData->icon_name[ $oneiid ] )
					,	$cmptd[ 8 ]
					)
				);
			}
			*/
		}
		
		# girl_discount_text
		$girl_discount_text = "";
		if ( isset( $cmptd[ 9 ] ) )
		{	if ( $gbdat[ 'discount_flag' ] == "1" )
			{	$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_discount_text--%%%"
				,	 "1" => "%%%--girldat_name--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $gbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
				,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				);
				$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 9 ] );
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
		if ( isset( $cmptd[ 14 ] ) )
		{	if ( in_array( $oneid , $update_cast ) )
			{	$update_icon = $cmptd[ 14 ];
			}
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
		,	"13" => "%%%--girldat_join_y--%%%"
		,	"14" => "%%%--girldat_join_m--%%%"
		,	"15" => "%%%--girldat_join_d--%%%"
		,	"16" => "%%%--girldat_next_sche_value--%%%"
		,	"17" => "%%%--if_today_sche--%%%"
		,	"18" => "%%%--if_no_smoking_icon--%%%"
		,	"19" => "%%%--if_no_tatoo_icon--%%%"
		,	"20" => "%%%--if_photo_blog_icon--%%%"
		,	"21" => "%%%--if_movie_link_icon--%%%"
		,	"22" => "%%%--girl_type_icon_list--%%%"
		,	"23" => "%%%--girl_discount_text--%%%"
		,	"31" => "%%%--girldat_today_sche_code--%%%"
		,	"32" => "%%%--girldat_today_sche_value--%%%"
		,	"41" => "%%%--girl_update_icon--%%%"
		,	"47" => "%%%--if_hygiene_date--%%%"
		);
		$onegirl_repl_aft = Array
		(	 "0" => $dual_domain_dir."/sp/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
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
		,	"13" => SubStr( $gbdat[ 'join_date' ] , 0 , 4 )		# "%%%--girldat_join_y--%%%"
		,	"14" => SubStr( $gbdat[ 'join_date' ] , 5 , 2 )		# "%%%--girldat_join_m--%%%"
		,	"15" => SubStr( $gbdat[ 'join_date' ] , 8 , 2 )		# "%%%--girldat_join_d--%%%"
		,	"16" => $scdate.$sctime		# "%%%--girldat_next_sche_value--%%%"
		,	"17" => $if_today_sche		# "%%%--if_today_sche--%%%"
		,	"18" => $if_no_smoking_icon		# "%%%--if_no_smoking_icon--%%%"
		,	"19" => $if_no_tatoo_icon		# "%%%--if_no_tatoo_icon--%%%"
		,	"20" => $if_photo_blog_icon		# "%%%--if_photo_blog_icon--%%%"
		,	"21" => $if_movie_link_icon		# "%%%--if_movie_link_icon--%%%"
		,	"22" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
		,	"23" => $girl_discount_text		# "%%%--girl_discount_text--%%%"
		,	"31" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
		,	"32" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
		,	"41" => $update_icon		# "%%%--girl_update_icon--%%%"
		,	"47" => $if_hygiene_date
		);
		
		#$newface_girl_repeats .= Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 1 ] );
		$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 1 ] );
		if ( Count( $webData->sorg ) > 0 )
		{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
		}
		$newface_girl_repeats .= $girl_part_temp1;
	}
}

$newface_news_repeats = "";
foreach ( $newface_rtNews as $onenews )
{	
	$tnd_y = SubStr( $onenews[ 'news_uptime' ] , 0 , 4 );
	$tnd_m = SubStr( $onenews[ 'news_uptime' ] , 5 , 2 );
	$tnd_d = SubStr( $onenews[ 'news_uptime' ] , 8 , 2 );
	$tnd_w = Date( "w" , mktime( 0,0,0, $tnd_m , $tnd_d , $tnd_y ) );
	
	
	$temp_repl_bfr = Array
	(	 "0" => "%%%--news_data_title--%%%"
	,	 "1" => "%%%--news_data_contents--%%%"
	,	 "2" => "%%%--news_date_m--%%%"
	,	 "3" => "%%%--news_date_d--%%%"
	,	 "4" => "%%%--news_date_w--%%%"
	);
	$temp_repl_aft = Array
	(	 "0" => $onenews[ 'news_title' ]		# "%%%--news_data_title--%%%"
	,	 "1" => $onenews[ 'html' ]		# "%%%--news_data_contents--%%%"
	,	 "2" => $tnd_m		# "%%%--news_date_m--%%%"
	,	 "3" => $tnd_d		# "%%%--news_date_d--%%%"
	,	 "4" => $weekday_arr[ $tnd_w ]		# "%%%--news_date_w--%%%"
	);
	
	$newface_news_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 3 ] );
	
}

$mainpart_repl_bfr = Array
(	"0" => "%%%--newface_news_repeats--%%%"
,	"1" => "%%%--newface_girl_repeats--%%%"
#,	"2" => ""
);
$mainpart_repl_aft = Array
(	"0" => $newface_news_repeats		# "%%%--newface_news_repeats--%%%"
,	"1" => $newface_girl_repeats		# "%%%--newface_girl_repeats--%%%"
);
$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );


######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_3' ]."/sp/_dtf/templete.php" );
?>