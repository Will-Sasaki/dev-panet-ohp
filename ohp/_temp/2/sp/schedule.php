<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}

if ( isset( $_GET[ 'w' ] )  &&  !in_array( $_GET[ 'w' ] , Array( "1","2","3","4","5","6" ) ) )
{	
	list( $ac_baseurl , $ac_query ) = explode( "?" , basename( $_SERVER[ 'REQUEST_URI' ] ) );
	header( "HTTP/1.1 301 Moved Permanently" );
	header( "Location: ".$ac_baseurl ); 
		exit;
	
}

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

	if ( $_SERVER[ 'HTTPS' ] == "on" )
	{	$httpst = "https://";
	} else
	{	$httpst = "http://";
	}

# 出勤データ用
$webData->getGirlBasicOrder();

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] , "list_only" );

# 本日判定～１週間分の日付get
#$todate = (int)Date( "Ymd" );
#if ( $shop_id == 26  &&  $todate < 20211027 )
#{	$this_week = Array();
#	for ( $i = 0;  $i < 7;  $i++ )
#	{	$tmpdate = Date( "Y-m-d_w" , mktime( 0,0,0, 10 , (27 +$i) , 2021 ) );
#		$this_week[] = explode( "_" , $tmpdate );
#	}
#} else
#{
	$this_week = $webData->getScheDateArray();
#}

# 祝日判定
$holidays = get_holidays_this_month( SubStr( $this_week[ 0 ][ 0 ] , 0 , 4 ),SubStr( $this_week[ 0 ][ 0 ] , 5 , 2 ),SubStr( $this_week[ 0 ][ 0 ] , 8 , 2 ) , SubStr( $this_week[ 6 ][ 0 ] , 0 , 4 ),SubStr( $this_week[ 6 ][ 0 ] , 5 , 2 ),SubStr( $this_week[ 6 ][ 0 ] , 8 , 2 ) );

## 出勤
if ( isset( $_REQUEST[ 'w' ] )  &&  is_numeric( $_REQUEST[ 'w' ] )  &&  $_REQUEST[ 'w' ] >= 0  &&  $_REQUEST[ 'w' ] < 7 )
{	$cdkey = (int)$_REQUEST[ 'w' ];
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


# 性病検査日用
$day30bfr = (int)Date( "Ymd" , mktime( 0,0,0, Date( "m" ) , ( Date( "d" ) - 30 ) , Date("Y") ) );

$sche_time_list = Array
(	Array( "e" , "early" )
,	Array( "l" , "late" )
);

if ( (int)Date( 'H' ) < 17 )
{	$if_early_active = " active"; # %%%--if_early_active--%%%
	$if_late_active = ""; # %%%--if_late_active--%%%
} else
{	$if_early_active = ""; # %%%--if_early_active--%%%
	$if_late_active = " active"; # %%%--if_late_active--%%%
}


$sche_part_time_repeats = "";
foreach ( $sche_time_list as $onetime )
{	$sche_girl_repeats = "";
	foreach ( $webData->sche_on as $oneid )
	{	if ( isset( $webData->girl_data[ $oneid ] ) )
		{	
			$gbdat = $webData->girl_data[ $oneid ];
			
			if ( isset( $webData->girl_full[ $oneid ] ) )
			{	$gcdat = $webData->girl_full[ $oneid ];
			}
			
			$scdat = $webData->schedule[ $oneid ];
			$girldat_today_sche_value = "";
			
			if	(	( $onetime[ 0 ] == "e"  &&  ($scdat[ 'st_h' ] == 77  ||  $scdat[ 'st_h' ] < 17) )
				 ||	( $onetime[ 0 ] == "l"  &&  ($scdat[ 'ed_h' ] == 0  ||  $scdat[ 'ed_h' ] > 17  ||  ($scdat[ 'ed_h' ]==17 && $scdat[ 'ed_m' ]==30) ) )
				)
			{	
				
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
					} else if ( $scdat[ 'ed_h' ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
					{	$sctime .= "23:59";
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
				#$scdat[ 'other_shop' ] = 0;
				if ( isset( $scdat[ 'other_shop' ] ) )
				{	$other_shop_id = $scdat[ 'other_shop' ];
				}
				$if_other_shop_sche = "";
				
				
				if ( $other_shop_id != 0  &&  $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] ) || isset( $shop_ns[ $other_shop_id ] )) )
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
					if ( isset( $cmptd[ 11 ] ) )
					{	$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 11 ] );
					}
					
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
						,	"1" => "/sp/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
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
				if ( isset( $cmptd[ 17 ] )  &&  Trim( $cmptd[ 17 ] ) != "" )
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
							$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 17 ] );
						}
						
					}
				}
				
				$update_icon = "";
				if ( isset( $cmptd[ 16 ] ) )
				{	if ( in_array( $oneid , $update_cast ) )
					{	$update_icon = $cmptd[ 16 ];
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
				);
				
				#$sche_girl_repeats .= Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 1 ] );
				$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 1 ] );
				if ( Count( $webData->sorg ) > 0 )
				{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
				}
				$sche_girl_repeats .= $girl_part_temp1;
			}
		}
	}
	$temp_repl_bfr = Array
	(	"0" => "%%%--sche_girl_repeats--%%%"
	,	"1" => "%%%--sche_time_code--%%%"
	,	"2" => "%%%--sche_time_name--%%%"
#	,	"3" => ""
	);
	$temp_repl_aft = Array
	(	"0" => $sche_girl_repeats		# "%%%--sche_girl_repeats--%%%"
	,	"1" => $onetime[ 0 ]		# "%%%--sche_time_code--%%%"
	,	"2" => $onetime[ 1 ]		# "%%%--sche_time_name--%%%"
	);
	
	
	$sche_part_time_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 2 ] );
}


# 日付表示パート
$date_select_option = "";
foreach ( $this_week as $wdkey => $odat )
{	
	$if_cnt_selected = "";
	if ( $cdkey == $wdkey )
	{	$if_cnt_selected = " selected";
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


$prev_day_link = "";
if ( isset( $cmptd[ 14 ] )  &&  $cdkey != 0 )
{	# 前の日リンク
	$prev_cdkey = $cdkey - 1;
	$prev_day_url = "schedule.html";
	if ( $prev_cdkey != 0 )
	{	$prev_day_url .= "?w=".$prev_cdkey;
	}
	$prev_date_m = SubStr( $this_week[ $prev_cdkey ][ 0 ] , 5 , 2 );
	$prev_date_d = SubStr( $this_week[ $prev_cdkey ][ 0 ] , 8 , 2 );
	$prev_date_w = $weekday_arr[ $this_week[ $prev_cdkey ][ 1 ] ];
	
	$temp_repl_bfr = Array
	(	"1" => "%%%--prev_day_w--%%%"
	,	"2" => "%%%--prev_day_sche_url--%%%"
	,	"3" => "%%%--prev_date_m--%%%"
	,	"4" => "%%%--prev_date_d--%%%"
	,	"5" => "%%%--prev_date_w--%%%"
	);
	$temp_repl_aft = Array
	(	"1" => $prev_cdkey		# "%%%--prev_day_w--%%%"
	,	"2" => $prev_day_url		# "%%%--prev_day_url--%%%"
	,	"3" => $prev_date_m		# "%%%--prev_date_m--%%%"
	,	"4" => $prev_date_d		# "%%%--prev_date_d--%%%"
	,	"5" => $prev_date_w		# "%%%--prev_date_w--%%%"
	);
	$prev_day_link = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 14 ] );
	
}

$next_day_link = "";
if ( isset( $cmptd[ 15 ] )  &&  $cdkey != 6 )
{	# 次の日リンク
	$next_cdkey = $cdkey + 1;
	$next_day_url = "schedule.html?w=".$next_cdkey;
	$next_date_m = SubStr( $this_week[ $next_cdkey ][ 0 ] , 5 , 2 );
	$next_date_d = SubStr( $this_week[ $next_cdkey ][ 0 ] , 8 , 2 );
	$next_date_w = $weekday_arr[ $this_week[ $next_cdkey ][ 1 ] ];
	
	$temp_repl_bfr = Array
	(	"1" => "%%%--next_day_w--%%%"
	,	"2" => "%%%--next_day_sche_url--%%%"
	,	"3" => "%%%--next_date_m--%%%"
	,	"4" => "%%%--next_date_d--%%%"
	,	"5" => "%%%--next_date_w--%%%"
	);
	$temp_repl_aft = Array
	(	"1" => $next_cdkey		# "%%%--next_day_w--%%%"
	,	"2" => $next_day_url		# "%%%--next_day_url--%%%"
	,	"3" => $next_date_m		# "%%%--next_date_m--%%%"
	,	"4" => $next_date_d		# "%%%--next_date_d--%%%"
	,	"5" => $next_date_w		# "%%%--next_date_w--%%%"
	);
	$next_day_link = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 15 ] );
	
}

$mainpart_repl_bfr = Array
(	"0" => "%%%--sche_part_time_repeats--%%%"
,	"1" => "%%%--if_early_active--%%%"
,	"2" => "%%%--if_late_active--%%%"
,	"3" => "%%%--today_date_y--%%%"
,	"4" => "%%%--today_date_m--%%%"
,	"5" => "%%%--today_date_d--%%%"
,	"6" => "%%%--today_date_w--%%%"
,	"7" => "%%%--date_select_option--%%%"
#,	"8" => "%%%--one_cast_repeats--%%%"
,	"11" => "%%%--prev_day_link--%%%"
,	"12" => "%%%--next_day_link--%%%"
);
$mainpart_repl_aft = Array
(	"0" => $sche_part_time_repeats		# "%%%--sche_part_time_repeats--%%%"
,	"1" => $if_early_active		# "%%%--if_early_active--%%%"
,	"2" => $if_late_active		# "%%%--if_late_active--%%%"
,	"3" => SubStr( $this_week[ $cdkey ][ 0 ] , 0 , 4 )		# "%%%--today_date_y--%%%"
,	"4" => SubStr( $this_week[ $cdkey ][ 0 ] , 5 , 2 )		# "%%%--today_date_m--%%%"
,	"5" => SubStr( $this_week[ $cdkey ][ 0 ] , 8 , 2 )		# "%%%--today_date_d--%%%"
,	"6" => $weekday_arr[ $this_week[ $cdkey ][ 1 ] ]		# "%%%--today_date_w--%%%"
,	"7" => $date_select_option		# "date_select_option"
,	"11" => $prev_day_link		# "%%%--prev_day_link--%%%"
,	"12" => $next_day_link		# "%%%--next_day_link--%%%"
);
$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );


######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_3' ]."/sp/_dtf/templete.php" );
?>