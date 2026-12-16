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

# タイマー
include( "/drd/_temp/_logic/ohp_timer_logic.php" );
# $timer_temp
# $timer_html

$today_schedule_part = "";
$event_info_part = "";
$newface_news_part = "";
$realtime_news_part = "";


# 出勤データ用
$webData->getGirlBasicOrder();

# 本日判定～１週間分の日付get
$this_week = $webData->getScheDateArray();

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] );


## 出勤
$webData->getScheGirlList();
#$webData->getScheGirlList( SubStr( $this_week[ 0 ][ 0 ] , 0 , 10 ) );


# 速報データ
$webData->getRealTimeNews( 1 , Array("1,2,3,8") );
$webData->getRealTimeNews( 3 , Array("4") );

# トピックスデータ
$webData->getShortTopics( "day" , 10 );


$add_gid = Array();

# modal広告
$modal_info = Array();
	$where = "shop_id = ".$shop_id;
		$where .= "  AND  appear_time_st <= ".Date( "YmdHis" );
		$where .= "  AND  appear_time_ed >  ".Date( "YmdHis" );
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  mi_open = 1";
	$ext = " ORDER BY appear_time_st DESC";
	
	$rtn = $mysql->select( "*" , "ModalInformation" , $where , $ext );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$modal_info[] = $data;
#		if ( $data[ 'girl_id' ] != ""  &&  !in_array( $data[ 'girl_id' ] , $webData->girl_list ) )
#		{	$webData->girl_list[] = $data[ 'girl_id' ];
		if ( $data[ 'girl_id' ] != ""  &&  !in_array( $data[ 'girl_id' ] , $add_gid ) )
		{	$add_gid[] = $data[ 'girl_id' ];
		}
	}
	


# recommend
$recommend_list = Array();
$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  shop_id = ".$shop_id;
	$where .= "  AND  order_number != 0";
$ext = " ORDER BY order_number ASC";
$rtn = $mysql->select( "*" , "ShopGirlRecommend" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$recommend_list[] = $data;
	if ( !in_array( $data[ 'girl_id' ] , $add_gid ) )
	{	$add_gid[] = $data[ 'girl_id' ];
	}
}


$image_all = Array();
$where = "shop_id = ".$shop_id."  AND  EFFECTIVE_FLAG = 1  AND  bri_open = 1";
$ext = " ORDER BY bri_order ASC";
$rtn = $mysql->select( "*" , "BannerRecommendImage" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$image_all[] = $data;
	if ( $data[ 'girl_id' ] != ""  &&  !in_array( $data[ 'girl_id' ] , $add_gid ) )
	{	$add_gid[] = $data[ 'girl_id' ];
	}
}

if ( Count( $add_gid ) > 0 )
{	$webData->addGirlListSimple( $add_gid );
}


# cast詳細データ取得
$webData->getGirlDataList();

# 次回出勤
$webData->getNextFullScheduleAll( $this_week );


# 速報のデータのhtml化
$newface_rtNews = Array();
if ( Count( $webData->rtn_data ) > 0 )
{	$webData->rtnConvertForPrint();
	foreach ( $webData->rtn_data as $onenews )
	{	if ( $onenews[ 'news_genre' ] != "4"  ||  ($shop_id == 16  &&  !isset( $rtNews )) )
		{	$rtNews = $onenews;
		} else if ( $onenews[ 'news_genre' ] == "4" )
		{	$newface_rtNews[] = $onenews;
		}
	}
}


# 新人並び替え
$nf_order = Array();
$clm = "gs_order";
$where = "shop_id = ".$shop_id."  AND  EFFECTIVE_FLAG = 1";
$ext = " ORDER BY gsno_id DESC LIMIT 1";
$rtn = $mysql->select( $clm , "GirlShowNewfaceOrder" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$nf_order = explode( "," , $data[ 'gs_order' ] );
}


$webData->addFullFromAllId();
$webData->girlFullDataConvert( Array( "TypeIconV2" ) );

$webData->girlMovieLinkMake( $webData->girl_list );


# イベント情報
$webData->getEventInfo( 10 , "order_number" , "1" );
#$webData->getEventInfo( 4 );


# コスチューム写メ
$cgp_list = Array();
$clm = "CostumeGirlPhoto.*,CostumeData.*,GirlDataBasic.name,GirlDataBasic.age,GirlDataBasic.photo_key";
$tbl = "CostumeGirlPhoto ";
$tbl .= " LEFT JOIN CostumeData ON CostumeGirlPhoto.cos_id = CostumeData.cos_id";
$tbl .= " LEFT JOIN GirlDataBasic ON CostumeGirlPhoto.girl_id = GirlDataBasic.girl_id";
$where = "CostumeGirlPhoto.EFFECTIVE_FLAG = 1  AND  CostumeGirlPhoto.shop_id = ".$shop_id;
$where .= "  AND  CostumeGirlPhoto.cgp_open = 1";
$where .= "  AND  CostumeData.cos_open = 1";
$where .= "  AND  GirlDataBasic.open_flag = 1";
$ext = " ORDER BY CostumeGirlPhoto.cgp_regist_time DESC  LIMIT 15";
$rtn = $mysql->select( $clm , $tbl , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$cgp_list[] = $data;
}


$webData->getShopOriginalSelect();

# グループ店舗
$group_shop_list = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopData" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$group_shop_list[ $data[ 'shop_id' ] ] = $data;
}

/*
$shop_ns = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopNoOHP" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$shop_ns[ $data[ 'shop_ns' ] ] = $data;
}
*/

# 性病検査日用
$day30bfr = (int)Date( "Ymd" , mktime( 0,0,0, Date( "m" ) , ( Date( "d" ) - 30 ) , Date("Y") ) );


# 
$update_cast = Array();
	$where = "shop_id = ".$shop_id;
	$where .= "  AND  open_flag = 1";
	$where .= "  AND  EFFECTIVE_FLAG = 1";
	$where .= "  AND  topics_time < ".Date( "YmdHis" );
	$where .= "  AND  topics_date >= ".Date( "Ymd" , mktime( 0,0,0,(int)Date('m'),((int)Date('d')-7),Date('Y') ) );
	$where .= "  AND  topics_type in (2,5,7)";
#if ( (int)Date( 'i' ) < 21 )
#{	
	$rtn = $mysql->select( "girl_id" , "GroupShortTopics" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	if ( !in_array( $data[ 'girl_id' ] , $update_cast ) )
		{	$update_cast[] = $data[ 'girl_id' ];
		}
	}
#}


$mysql->destructor();
unset( $mysql );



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
			
			if ( !isset( $gbdat[ 'icon' ] ) )
			{	$gbdat[ 'icon' ] = Array();
				
			}
			
			if ( isset( $webData->girl_full[ $oneid ] ) )
			{	$gcdat = $webData->girl_full[ $oneid ];
			}
			
			$scdat = $webData->schedule[ $oneid ];
			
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
				
				$other_shop_id = 0;
				if ( isset( $scdat[ 'other_shop' ] ) )
				{	$other_shop_id = $scdat[ 'other_shop' ];
				}
				$if_other_shop_sche = "";
				if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] ) || isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 20 ] ) )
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
					$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 20 ] );
					$girldat_today_sche_code = "2";
					if ( isset( $cmptd[ 25 ] ) )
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
						$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 25 ] );
						
					}
				} else
				{	$girldat_today_sche_code = "1";
					if ( isset( $cmptd[ 24 ] ) )
					{	
						$temp_repl_bfr = Array
						(	"0" => "%%%--today_sche_time--%%%"
						,	"1" => "%%%--girldat_prof_url--%%%"
						);
						$temp_repl_aft = Array
						(	"0" => $sctime		# "%%%--today_sche_time--%%%"
						,	"1" => "/sp/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
						);
						$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 24 ] );
						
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
				
				# girl_if_newface
				$girl_if_newface = "";
				if ( isset( $cmptd[ 19 ] ) )
				{	if ( in_array( $oneid , $webData->newface ) )
					{	$girl_if_newface = Str_Replace
							(	Array( "%%%--girldat_join_date_short--%%%" )
							,	Array( Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 5 , 5 ) ) )
							,	$cmptd[ 19 ]
							);
					}
				}
				
				# %%%--if_girl_movie_open--%%%
				$if_girl_movie_open = "";
				if ( isset( $cmptd[ 22 ] ) )
				{	#if ( $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_link' ] )  &&  $gcdat[ 'movie_link' ] != "" )
					if ( $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_2022' ] )  &&  $gcdat[ 'movie_2022' ] != "" )
					{	
						$temp_repl_bfr = Array
						(	"0" => "%%%--movie_page_url--%%%"
						,	"1" => "%%%--movie_title--%%%"
						);
						$temp_repl_aft = Array
						(	"0" => $gcdat[ 'movie_2022' ]		# "%%%--movie_page_url--%%%"
						,	"1" => $gbdat[ 'moviemsg' ]		# "%%%--movie_title--%%%"
						);
						
						$if_girl_movie_open = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 22 ] );
						
					}
				}
				
					# girl_type_icon_list
				$girl_type_icon_list = "";
				$ic = 0;
				if ( isset( $cmptd[ 11 ] ) )
				{	# girl_type_icon_list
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
							
							$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 11 ] );
							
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
							,	$cmptd[ 11 ]
							)
						);
					}
					*/
				}
				
				$girl_discount_text = "";
				if ( isset( $cmptd[ 17 ] ) )
				{	if ( $gbdat[ 'discount_flag' ] == "1" )
					{	$temp_repl_bfr = Array
						(	 "0" => "%%%--girldat_discount_text--%%%"
						,	 "1" => "%%%--girldat_name--%%%"
						);
						$temp_repl_aft = Array
						(	 "0" => $gbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
						,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
						);
						$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 17 ] );
					}
				}
				
				# 性病検査日
				$if_hygiene_date = "";
				if ( isset( $cmptd[ 38 ] )  &&  Trim( $cmptd[ 38 ] ) != "" )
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
							$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 38 ] );
						}
						
					}
				}
		
				$update_icon = "";
				if ( isset( $cmptd[ 29 ] ) )
				{	if ( in_array( $oneid , $update_cast ) )
					{	$update_icon = $cmptd[ 29 ];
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
				,	"14" => "%%%--girl_type_icon_list--%%%"
				,	"15" => "%%%--girl_if_newface--%%%"
				,	"16" => "%%%--girl_discount_text--%%%"
				,	"18" => "%%%--if_other_shop_sche--%%%"
				,	"21" => "%%%--if_girl_movie_open--%%%"
				,	"31" => "%%%--girldat_today_sche_code--%%%"
				,	"32" => "%%%--girldat_today_sche_value--%%%"
				,	"40" => "%%%--if_hygiene_date--%%%"
				,	"41" => "%%%--girl_update_icon--%%%"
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
				,	"14" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
				,	"15" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
				,	"16" => $girl_discount_text		# "%%%--girl_discount_text--%%%"
				,	"18" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
				,	"21" => $if_girl_movie_open		# "%%%--if_girl_movie_open--%%%"
				,	"31" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
				,	"32" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
				,	"40" => $if_hygiene_date
				,	"41" => $update_icon		# "%%%--girl_update_icon--%%%"
				);
				
				#$sche_girl_repeats .= Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 3 ] );
				$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 3 ] );
				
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
$temp_repl_bfr = Array
(	"0" => "%%%--sche_part_time_repeats--%%%"
,	"1" => "%%%--if_early_active--%%%"
,	"2" => "%%%--if_late_active--%%%"
,	"3" => "%%%--today_date_y--%%%"
,	"4" => "%%%--today_date_m--%%%"
,	"5" => "%%%--today_date_d--%%%"
,	"6" => "%%%--today_date_w--%%%"
#,	"3" => ""
);
$temp_repl_aft = Array
(	"0" => $sche_part_time_repeats		# "%%%--sche_part_time_repeats--%%%"
,	"1" => $if_early_active		# "%%%--if_early_active--%%%"
,	"2" => $if_late_active		# "%%%--if_late_active--%%%"
,	"3" => Date( 'Y' )		# "%%%--today_date_y--%%%"
,	"4" => Date( 'm' )		# "%%%--today_date_m--%%%"
,	"5" => Date( 'd' )		# "%%%--today_date_d--%%%"
,	"6" => $weekday_arr[ Date( 'w' ) ]		# "%%%--today_date_w--%%%"
);
$today_schedule_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );




$event_flick_scroll_repeats = "";
$event_flick_thumb_repeats = "";
foreach ( $webData->event_data as $onedat )
{	$j = 0;
	$tmp_prd = "";
	$tmp_pr_st = "";
	$tmp_pr_ed = "";
	$dds = explode( "-" , $onedat[ 'event_st' ] );
	$wds = Date( "w" , mktime( 0,0,0, (int)$dds[ 1 ] , (int)$dds[ 2 ] , $dds[ 0 ] ) );
	$dde = explode( "-" , $onedat[ 'event_ed' ] );
	$wde = Date( "w" , mktime( 0,0,0, (int)$dde[ 1 ] , (int)$dde[ 2 ] , $dde[ 0 ] ) );
	switch ( $onedat[ 'ev_switch' ] )
	{	case "1":	# 
			$tmp_prd .= Str_Replace( "-" , "/" , $onedat[ 'event_st' ] )."(".$weekday_arr[ $wds ].")";
			$tmp_prd .= "～";
			$tmp_prd .= Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] )."(".$weekday_arr[ $wde ].")";
			$tmp_pr_st .= Str_Replace( "-" , "/" , $onedat[ 'event_st' ] )."(".$weekday_arr[ $wds ].")";
			$tmp_pr_ed .= Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] )."(".$weekday_arr[ $wde ].")";
				break 1;
		
		case "3":	# 
			$tmp_prd .= Str_Replace( "-" , "/" , $onedat[ 'event_st' ] )."(".$weekday_arr[ $wds ].")";
			$tmp_prd .= "～";
			$tmp_pr_st .= Str_Replace( "-" , "/" , $onedat[ 'event_st' ] )."(".$weekday_arr[ $wds ].")";
				break 1;
		
		case "4":	# 
			$tmp_prd .= "～";
			$tmp_prd .= Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] )."(".$weekday_arr[ $wde ].")";
			$tmp_pr_ed .= Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] )."(".$weekday_arr[ $wde ].")";
				break 1;
		
	}
	
	$ev_img = $event_fp_base.$onedat[ 'image_fn' ].".jpg";
	if ( file_exists( $ev_img ) )
	{	$one_event_image_url = $event_url_base.$onedat[ 'image_fn' ].".jpg";
		$j++;
		if ( $onedat[ 'top_link' ] == "" )
		{	$event_link_url = $dual_domain_dir."/sp/event.html#".$onedat[ 'event_id' ];
		} else
		{	$event_link_url = $onedat[ 'top_link' ];
		}
		
		$temp_repl_bfr = Array
		(	"0" => "%%%--event_one_image--%%%"
		,	"1" => "%%%--event_one_name--%%%"
		,	"2" => "%%%--event_id--%%%"
		,	"3" => "%%%--event_link_url--%%%"
		,	"4" => "%%%--serial_number--%%%"
		#,	"2" => ""
		);
		$temp_repl_aft = Array
		(	"0" => $one_event_image_url		# "%%%--event_one_image--%%%"
		,	"1" => $onedat[ 'event_title' ]		# "%%%--event_one_name--%%%"
		,	"2" => $onedat[ 'event_id' ]		# "%%%--event_id--%%%"
		,	"3" => $event_link_url		# "%%%--event_link_url--%%%"
		,	"4" => $j		# "%%%--serial_number--%%%"
		#,	"2" => ""
		);
		
		$event_flick_scroll_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 5 ] );
		$event_flick_thumb_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 6 ] );
	}
	
}

$temp_repl_bfr = Array
(	"0" => "%%%--event_flick_scroll_repeats--%%%"
,	"1" => "%%%--event_flick_thumb_repeats--%%%"
#,	"2" => ""
);
$temp_repl_aft = Array
(	"0" => $event_flick_scroll_repeats		# "%%%--event_flick_scroll_repeats--%%%"
,	"1" => $event_flick_thumb_repeats		# "%%%--event_flick_thumb_repeats--%%%"
);
$event_info_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 4 ] );


$newface_girl_repeats = "";
$newface_cnt = 0;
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
		$newface_cnt++;
		
		if ( !isset( $gbdat[ 'icon' ] ) )
		{	$gbdat[ 'icon' ] = Array();
			
		}
		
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
		$girldat_today_sche_code = "3";
		$girldat_today_sche_value = "";
		if ( in_array( $oneid , $webData->sche_on ) )
		{	$scdate = "本日出勤&nbsp;";
			$nextsche_code = "1";
		} else if ( isset( $gbdat[ 'next_sche' ] ) )
		{	$scdate = "<small>".Str_Replace( "-" , "/" , SubStr( $gbdat[ 'next_sche' ][ 0 ] , 5 , 5 ) )."出勤&nbsp;";
		} else
		{	$scdate = "";
			$sctime = "<small>出勤予定:要電話確認</small>";
		}
		
	#	if ( $scdate != ""  &&  isset( $gbdat[ 'next_sche' ] ) )
		if ( $scdate != "" )
		{	$tt = $gbdat[ 'next_sche' ][ 1 ];
			
			if ( in_array( $oneid , $webData->sche_on ) )
			{	$scdat = $webData->schedule[ $oneid ];
				$tt[ 0 ] = $scdat[ 'st_h' ];
				$tt[ 1 ] = $scdat[ 'st_m' ];
				$tt[ 2 ] = $scdat[ 'ed_h' ];
				$tt[ 3 ] = $scdat[ 'ed_m' ];
				$tt[ 4 ] = $scdat[ 'other_shop' ];
			} else
			{	$tt = $gbdat[ 'next_sche' ][ 1 ];
			}
			$sctime = "";
			if ( $tt[ 0 ] == "77" )
			{	$sctime .= "日の出";
			} else
			{	$sctime .= Str_pad( $tt[ 0 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 1 ] , 2 , "0" , STR_PAD_LEFT );
			}
			$sctime .= "～";
			if ( $tt[ 2 ] == "88" )
			{	$sctime .= "LAST&nbsp;";
			} else if ( (int)$tt[ 2 ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
			{	$sctime .= "23:59";
			} else if ( (int)$tt[ 2 ] == "0" )
			{	$sctime .= "24:".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
			} else
			{	$sctime .= Str_pad( $tt[ 2 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
			}
			
			if ( !in_array( $oneid , $webData->sche_on )  &&  isset( $gbdat[ 'next_sche' ] ) )
			{	$sctime .= "</small>";
			}
			#$sctime = $tt[ 0 ].":".$tt[ 1 ]."～".$tt[ 2 ].":".$tt[ 3 ];
			if ( isset( $tt[ 4 ] )  &&  $tt[ 4 ] != ""  &&  (isset( $group_shop_list[ $tt[ 4 ] ] ) || isset( $shop_ns[ $tt[ 4 ] ] )) )
			{	$other_shop_id = $tt[ 4 ];
			}
			
			if ( in_array( $oneid , $webData->sche_on ) )
			{	
				if ( $other_shop_id != "" )
				{	
					$girldat_today_sche_code = "2";
					if ( isset( $cmptd[ 27 ] ) )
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
						$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 27 ] );
						
					}
					
				} else
				{	
					$girldat_today_sche_code = "1";
					if ( isset( $cmptd[ 26 ] ) )
					{	
						$temp_repl_bfr = Array
						(	"0" => "%%%--today_sche_time--%%%"
						,	"1" => "%%%--girldat_prof_url--%%%"
						);
						$temp_repl_aft = Array
						(	"0" => $sctime		# "%%%--today_sche_time--%%%"
						,	"1" => "/sp/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
						);
						$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 26 ] );
						
					}
					
				}
				
			}
			
		}
		if ( $girldat_today_sche_code == "3" )
		{	
			if ( isset( $cmptd[ 28 ] ) )
			{	
				$temp_repl_bfr = Array
				(	"1" => "%%%--girldat_prof_url--%%%"
				);
				$temp_repl_aft = Array
				(	"1" => "/sp/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
				);
				$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 28 ] );
				
			}
			
		}
		
		
		# %%%--if_girl_movie_open--%%%
		$if_girl_movie_open = "";
		if ( isset( $cmptd[ 23 ] ) )
		{	#if ( $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_link' ] )  &&  $gcdat[ 'movie_link' ] != "" )
			if ( $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_2022' ] )  &&  $gcdat[ 'movie_2022' ] != "" )
			{	
				$temp_repl_bfr = Array
				(	"0" => "%%%--movie_page_url--%%%"
				,	"1" => "%%%--movie_title--%%%"
				);
				$temp_repl_aft = Array
				(	"0" => $gcdat[ 'movie_2022' ]		# "%%%--movie_page_url--%%%"
				,	"1" => $gbdat[ 'moviemsg' ]		# "%%%--movie_title--%%%"
				);
				
				$if_girl_movie_open = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 23 ] );
				
			}
		}
		
		$if_other_shop_sche = "";
		if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] ) || isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 21 ] ) )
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
			$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 21 ] );
		}
		
		
		$girl_type_icon_list = "";
		if ( isset( $cmptd[ 12 ] ) )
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
			#		,	 "1" => $webData->icon_name[ $oneic ]		# "%%%--girldat_type_name--%%%"
					);
					
					$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 12 ] );
					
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
					,	$cmptd[ 12 ]
					)
				);
			}
			*/
		}
		
		$girl_discount_text = "";
		if ( isset( $cmptd[ 18 ] ) )
		{	if ( $gbdat[ 'discount_flag' ] == "1" )
			{	$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_discount_text--%%%"
				,	 "1" => "%%%--girldat_name--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $gbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
				,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				);
				$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 18 ] );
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
		,	"17" => "%%%--girl_type_icon_list--%%%"
		,	"18" => "%%%--girl_discount_text--%%%"
		,	"19" => "%%%--if_other_shop_sche--%%%"
		,	"21" => "%%%--if_girl_movie_open--%%%"
		,	"31" => "%%%--girldat_today_sche_code--%%%"
		,	"32" => "%%%--girldat_today_sche_value--%%%"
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
		,	"17" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
		,	"18" => $girl_discount_text		# "%%%--girl_discount_text--%%%"
		,	"19" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
		,	"21" => $if_girl_movie_open		# "%%%--if_girl_movie_open--%%%"
		,	"31" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
		,	"32" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
		);
		
		#$newface_girl_repeats .= Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 9 ] );
		$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 9 ] );
		
		if ( Count( $webData->sorg ) > 0 )
		{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
		}
		$newface_girl_repeats .= $girl_part_temp1;
		if ( $newface_cnt == 5 )
		{	break 1;
		}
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
	
	$newface_news_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 8 ] );
	
}

$temp_repl_bfr = Array
(	"0" => "%%%--newface_news_repeats--%%%"
,	"1" => "%%%--newface_girl_repeats--%%%"
#,	"2" => ""
);
$temp_repl_aft = Array
(	"0" => $newface_news_repeats		# "%%%--newface_news_repeats--%%%"
,	"1" => $newface_girl_repeats		# "%%%--newface_girl_repeats--%%%"
);
$newface_news_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 7 ] );


# recommend
$recommend_part = "";
if ( Count( $recommend_list ) > 0  &&  isset( $cmptd[ 32 ] )  &&  isset( $cmptd[ 33 ] )  &&  isset( $cmptd[ 34 ] ) )
{	$recomend_girl_repeats = "";
	foreach ( $recommend_list as $onedat )
	{	$oneid = $onedat[ 'girl_id' ];
		if ( isset( $webData->girl_data[ $oneid ] )  &&  isset( $webData->girl_data[ $oneid ][ 'name' ] )  &&  $webData->girl_data[ $oneid ][ 'name' ] != "" )
		{	$gbdat = $webData->girl_data[ $oneid ];
			
			$girl_if_newface = "";
			if ( in_array( $gbdat[ 'girl_id' ] , $webData->newface ) )
			{	
				$gb_jd_m = (int)SubStr( $gbdat[ 'join_date' ] , 5 , 2 );
				$gb_jd_d = (int)SubStr( $gbdat[ 'join_date' ] , 8 , 2 );
				
				if ( $gbdat[ 'join_date' ] == Date( "Y-m-d" ) )
				{	$gd_jd_md = "本日";
				} else
				{	$gd_jd_md = $gb_jd_m."/".$gb_jd_d;
				}
				$newface_repl_bfr = Array
				(	"1" => "%%%--girldat_join_date--%%%"
				,	"2" => "%%%--join_date_md--%%%"
				,	"3" => "%%%--join_date_m--%%%"
				,	"4" => "%%%--join_date_d--%%%"
				);
				$newface_repl_aft = Array
				(	"1" => $gbdat[ 'join_date' ]		# "%%%--girldat_join_date--%%%"
				,	"2" => $gd_jd_md		# "%%%--join_date_md--%%%"
				,	"3" => $gb_jd_m		# "%%%--join_date_m--%%%"
				,	"4" => $gb_jd_d		# "%%%--join_date_d--%%%"
				);
				$girl_if_newface = Str_Replace( $newface_repl_bfr , $newface_repl_aft , $cmptd[ 35 ] );
			}
			
			$sctime = "";
			#if ( isset( $schedule_today_memo[ $oneid ] ) )
			if ( in_array( $oneid , $webData->sche_on ) )
			{	
				$scdat = $webData->schedule[ $oneid ];
				$prt_time = Str_pad( $scdat[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT )."～";
				if ( $scdat[ 'ed_h' ] == 0 )
				{	$prt_time .= "24:00";
				} else
				{	$prt_time .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
				}
				
				$sctime = Str_Replace( "%%%--girl_today_sche_time--%%%" , $prt_time , $cmptd[ 36 ] );
				#$sctime = Str_Replace( "%%%--girl_today_sche_time--%%%" , $schedule_today_memo[ $oneid ] , $cmptd[ 36 ] );
			}
			
			$girl_type_icon_list = "";
			# girl_type_icon_list
			$ic = 0;
			foreach ( $webData->icon_list as $oneic )
			{	$iname = $webData->icon_name[ $oneic ];
				if ( isset( $gbdat[ 'icon' ] )  &&  is_array( $gbdat[ 'icon' ] )  &&  in_array( $oneic , $gbdat[ 'icon' ] ) )
				{	$ic++;
					$tmp_icn_bfr = Array
					(	 "0" => "%%%--girldat_type_code--%%%"
					,	 "1" => "%%%--girldat_type_name--%%%"
					);
					$tmp_icn_aft = Array
					(	 "0" => $oneic		# "%%%--girldat_type_code--%%%"
					,	 "1" => $iname		# "%%%--girldat_type_name--%%%"
					);
					
					$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 34 ] );
					
					if ( $ic == $shop_data[ 'g_type_cnt' ] )
					{		break 1;
					}
				}
			}
			
			
			$onegirl_repl_bfr = Array
			(	"11" => "%%%--girldat_prof_url--%%%"
			,	"12" => "%%%--girldat_photo_l--%%%"
			,	"13" => "%%%--girldat_photo_s--%%%"
			,	"14" => "%%%--girldat_join_date--%%%"
			,	"15" => "%%%--girldat_name--%%%"
			,	"16" => "%%%--girldat_age--%%%"
			,	"17" => "%%%--girldat_size_tall--%%%"
			,	"18" => "%%%--girldat_size_bust--%%%"
			,	"19" => "%%%--girldat_size_cup--%%%"
			,	"20" => "%%%--girldat_size_waist--%%%"
			,	"21" => "%%%--girldat_size_hip--%%%"
			,	"22" => "%%%--girldat_catch_copy--%%%"
			,	"23" => "%%%--girldat_comment--%%%"
			,	"24" => "%%%--girldat_message--%%%"
			,	"25" => "%%%--girl_if_schetime--%%%"
			,	"28" => "%%%--girl_if_newface--%%%"
			,	"30" => "%%%--girl_recomend_comment--%%%"
			,	"40" => "%%%--girl_type_icon_list--%%%"
			);
			$onegirl_repl_aft = Array
			(	"11" => "/profile.html?girl=".$gbdat[ 'photo_key' ]
			,	"12" => $gbdat[ 'photo_l' ]
			,	"13" => $gbdat[ 'photo_s' ]
			,	"14" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 5 , 5 ) )
			,	"15" => $gbdat[ 'name' ]
			,	"16" => $gbdat[ 'age' ]
			,	"17" => $gbdat[ 'tall' ]
			,	"18" => $gbdat[ 'bust' ]
			,	"19" => $bustCup_list[ $gbdat[ 'bcup' ] ]
			,	"20" => $gbdat[ 'waist' ]
			,	"21" => $gbdat[ 'hip' ]
			,	"22" => $gbdat[ 'catch_copy' ]
			,	"23" => $gbdat[ 'comment' ]
			,	"24" => $gbdat[ 'message' ]
			,	"25" => $sctime
			,	"28" => $girl_if_newface
			,	"30" => $onedat[ 'recommend_comment' ]
			,	"40" => $girl_type_icon_list
			);
			
			$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 33 ] );
			
			if ( Count( $webData->sorg ) > 0 )
			{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
			}
			$recomend_girl_repeats .= $girl_part_temp1;
			
			
		}
	}
	
	$recommend_part = Str_Replace( "%%%--recomend_girl_repeats--%%%" , $recomend_girl_repeats , $cmptd[ 32 ] );
	
}


$girldat_prof_photo_link = "";
if ( isset( $rtNews ) )
{	
	if ( isset( $rtNews[ 'girl1' ] )  &&  $rtNews[ 'girl1' ] != ""  &&  $rtNews[ 'girl1' ] != 0   &&  isset( $webData->girl_data[ $rtNews[ 'girl1' ] ] )   )
	{	# 一人目がいたら
		$gbdat = $webData->girl_data[ $rtNews[ 'girl1' ] ];
		
		$tmp_photo = $gbdat[ 'photo_l' ];
		$tmp_photo_s = $gbdat[ 'photo_s' ];
		
		$girldat_prof_photo_link .= "<a href=\"profile.html?girl=".$gbdat[ 'photo_key' ]."\">";
		$girldat_prof_photo_link .= "<img src=\"".$tmp_photo."\" width=\"170\" height=\"auto\" alt=\"".$gbdat[ 'name' ]."\" />";
		$girldat_prof_photo_link .= "</a>";
	} else
	{	$girldat_prof_photo_link = "<img src=\"".$dual_domain_dir."/com/temp".$shop_data[ 'temp_3' ]."/img/nophoto_l.jpg\" width=\"170\" height=\"auto\" alt=\"".$shop_data[ 'shop_name' ]."\" />";
		$tmp_photo = $dual_domain_dir."/com/temp".$shop_data[ 'temp_3' ]."/img/nophoto_l.jpg";
		$tmp_photo_s = $dual_domain_dir."/com/temp".$shop_data[ 'temp_3' ]."/img/nophoto_s.jpg";
	}
	
	$temp_repl_bfr = Array
	(	"0" => "%%%--newsdat_image--%%%"
	,	"1" => "%%%--newsdat_title--%%%"
	,	"2" => "%%%--newsdat_date_y--%%%"
	,	"3" => "%%%--newsdat_date_m--%%%"
	,	"4" => "%%%--newsdat_date_d--%%%"
	,	"5" => "%%%--newsdat_date_h--%%%"
	,	"6" => "%%%--newsdat_date_i--%%%"
	#,	"7" => ""
	);
	$temp_repl_aft = Array
#	(	"0" => Str_Replace( "_l.jpg" , "_s.jpg" , $tmp_photo )		# "%%%--newsdat_image--%%%"
	(	"0" => $tmp_photo_s		# "%%%--newsdat_image--%%%"
	,	"1" => $rtNews[ 'news_title' ]		# "%%%--newsdat_title--%%%"
	,	"2" => SubStr( $rtNews[ 'news_uptime' ] , 0 , 4 )		# "%%%--newsdat_date_y--%%%"
	,	"3" => SubStr( $rtNews[ 'news_uptime' ] , 5 , 2 )		# "%%%--newsdat_date_m--%%%"
	,	"4" => SubStr( $rtNews[ 'news_uptime' ] , 8 , 2 )		# "%%%--newsdat_date_d--%%%"
	,	"5" => SubStr( $rtNews[ 'news_uptime' ] , 11 , 2 )		# "%%%--newsdat_date_h--%%%"
	,	"6" => SubStr( $rtNews[ 'news_uptime' ] , 14 , 2 )		# "%%%--newsdat_date_i--%%%"
	);
	$realtime_news_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 10 ] );
	
}


$topics_proc = Array
(	"1" => "が入店しました。"
,	"2" => "の写真を掲載しました。"
,	"5" => "の写真を更新しました。"
,	"7" => "の女の子情報を更新しました。"
);
$topics_part = "";
if ( isset( $cmptd[ 13 ] )  &&  isset( $cmptd[ 14 ] ) )
{	
	$topics_repeats = "";
	foreach ( $webData->topics_data as $onedat )
	{	$topics_body = "";
		
		if ( $onedat[ 'topics_type' ] == "9" )
		{	$link_url = $onedat[ 'ref2' ];
			#if ( $_SERVER[ 'HTTPS' ] == "on" )
				$link_url = Str_Replace( "http://".$shop_data[ 'pc_url' ] , "https://".$shop_data[ 'pc_url' ] , $link_url );
				#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
				#{	var_dump( $shop_data[ 'pc_url' ] );
				#}
			#} else
			#{	
			#}
			$topics_body = $onedat[ 'ref1' ];
		} else
		{	if ( $onedat[ 'girl_id' ] != ''  &&  isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
			{	$gbdat = $webData->girl_data[ $onedat[ 'girl_id' ] ];
				
				if ( isset( $gbdat[ 'photo_key' ] )  &&  $gbdat[ 'photo_key' ] != '' )
				{	$link_url = $dual_domain_dir."/sp/profile.html?girl=".$gbdat[ 'photo_key' ];
					$topics_body = "『".$gbdat[ 'name' ]."』さん".$topics_proc[ $onedat[ 'topics_type' ] ];
				} else
				{		continue;
				}
			} else
			{		continue;
			}
		}
		
		if ( $topics_body == "" )
		{		continue;
		}
		
		$repl_bfr_ary = Array
		(	"0" => "%%%--link_url--%%%"
		,	"1" => "%%%--topics_body--%%%"
		,	"2" => "%%%--topics_date--%%%"
		,	"3" => "%%%--topics_date_m--%%%"
		,	"4" => "%%%--topics_date_d--%%%"
		,	"5" => "%%%--topics_time--%%%"
		,	"6" => "%%%--topics_time_h--%%%"
		,	"7" => "%%%--topics_time_m--%%%"
		,	"8" => "%%%--topics_time_s--%%%"
#		,	"" => ""
		);
		$repl_aft_ary = Array
		(	"0" => $link_url		# "%%%--link_url--%%%"
		,	"1" => $topics_body		# "%%%--topics_body--%%%"
		,	"2" => $onedat[ 'topics_date' ]		# "%%%--topics_date--%%%"
		,	"3" => (int)SubStr( $onedat[ 'topics_date' ] , 5 , 2 )		# "%%%--topics_date_m--%%%"
		,	"4" => (int)SubStr( $onedat[ 'topics_date' ] , 8 , 2 )		# "%%%--topics_date_d--%%%"
		,	"5" => SubStr( $onedat[ 'topics_time' ] , 11 , 8 )		# "%%%--topics_time--%%%"
		,	"6" => (int)SubStr( $onedat[ 'topics_time' ] , 11 , 2 )		# "%%%--topics_time_h--%%%"
		,	"7" => SubStr( $onedat[ 'topics_time' ] , 14 , 2 )		# "%%%--topics_time_m--%%%"
		,	"8" => SubStr( $onedat[ 'topics_time' ] , 17 , 2 )		# "%%%--topics_time_s--%%%"
#		,	"" => ""
		);
		$topics_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 14 ] );
		
		
	}
	
	$repl_bfr_ary = Array
	(	"0" => "%%%--topics_repeats--%%%"
#	,	"1" => ""
	);
	$repl_aft_ary = Array
	(	"0" => $topics_repeats
#	,	"1" => ""
	);
	$topics_part = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 13 ] );
	
}


# コスチューム着用写メ
$if_costume_photo_part = "";
if ( Count( $cgp_list ) > 0  &&  isset( $cmptd[ 15 ] )  &&  isset( $cmptd[ 16 ] ) )
{	$costume_girl_photo_list = "";
	
	foreach ( $cgp_list as $onedat )
	{	
		$photo_path = "/photo/".$onedat[ 'photo_key' ]."/".$onedat[ 'cgp_fn' ].".jpg";
		$path_base = "/drd/".$shop_data[ 'doc_root' ]."/www";
		if ( file_exists( $path_base.$photo_path ) )
		{	#$cgp_cnt++;
			
			$cgp_photo = $dual_domain_dir.$photo_path;
			
			$cgp_rt_m = (int)Substr( $onedat[ 'cgp_regist_time' ] , 5 , 2 );
			$cgp_rt_d = (int)Substr( $onedat[ 'cgp_regist_time' ] , 8 , 2 );
			$cgp_regist_date = $cgp_rt_m."/".$cgp_rt_d;
			
			
			$repl_bfr_ary = Array
			(	"0" => "%%%--cgp_photo--%%%"
			,	"1" => "%%%--cgp_regist_date--%%%"
			,	"2" => "%%%--cgp_comment--%%%"
			,	"3" => "%%%--costume_name--%%%"
			,	"4" => "%%%--costume_detail_url--%%%"
			,	"5" => "%%%--cgp_cast_name--%%%"
			,	"6" => "%%%--cgp_cast_age--%%%"
			,	"7" => "%%%--cgp_cast_prof_url--%%%"
			);
			$repl_aft_ary = Array
			(	"0" => $cgp_photo		# "%%%--cgp_photo--%%%"
			,	"1" => $cgp_regist_date		# "%%%--cgp_regist_date--%%%"
			,	"2" => $onedat[ 'cgp_comment' ]		# "%%%--cgp_comment--%%%"
			,	"3" => $onedat[ 'cos_name' ]		# "%%%--costume_name--%%%"
			,	"4" => $dual_domain_dir."/sp/costume_detail_".$onedat[ 'cos_pk' ].".html"		# "%%%--costume_detail_url--%%%"
			,	"5" => $onedat[ 'name' ]		# "%%%--cgp_cast_name--%%%"
			,	"6" => $onedat[ 'age' ]		# "%%%--cgp_cast_age--%%%"
			,	"7" => $dual_domain_dir."/sp/profile.html?girl=".$onedat[ 'photo_key' ]		# "%%%--cgp_cast_prof_url--%%%"
			);
			$costume_girl_photo_list .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 16 ] );
			
		}
		
	}
	
	$if_costume_photo_part = Str_Replace( "%%%--costume_girl_photo_list--%%%" , $costume_girl_photo_list , $cmptd[ 15 ] );
	
}

$banner_recommend_part = "";
if ( isset( $cmptd[ 37 ] ) )
{	foreach ( $image_all as $onedat )
	{	if ( $onedat[ 'girl_id' ] == ""  ||  isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
		{	$link_url = "";
			if ( $onedat[ 'bri_type' ] == "1"  &&  isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
			{	$onegirl = $webData->girl_data[ $onedat[ 'girl_id' ] ];
			#	$link_url = "https://".$shop_data[ 'sp_url' ]."/profile.html?girl=".$onegirl[ 'photo_key' ];
				$link_url = "profile.html?girl=".$onegirl[ 'photo_key' ];
			} else if ( $onedat[ 'bri_type' ] == "2"  &&  $onedat[ 'bri_link' ] != "" )
			{	$link_url = $onedat[ 'bri_link' ];
			}
			
			$timequery = Str_Replace( Array("-",":"," ") , Array("","","") , $onedat[ 'LAST_UPDATE_TIME' ] );
			
			$atag_st = "";
			$atag_ed = "";
			if ( $link_url != "" )
			{	$atag_target = "";
				if ( $onedat[ 'bri_target' ] == "2" )
				{	$atag_target = " target=\"_blank\" rel=\"nofollow noopener\" title=\"".$onedat[ 'bri_alt' ]."\"";
				}
				$atag_st = "<a href=\"".$link_url."\" class=\"pr_bn\"".$atag_target.">";
				$atag_ed = "</a>";
			}
			
			$repl_bfr_ary = Array
			(	"1" => "%%%--atag_st--%%%"
			,	"2" => "%%%--atag_ed--%%%"
			,	"3" => "%%%--img_url--%%%"
			,	"4" => "%%%--img_alt--%%%"
			#,	"5" => "%%%----%%%"
			);
			$repl_aft_ary = Array
			(	"1" => $atag_st		# "%%%--atag_st--%%%"
			,	"2" => $atag_ed		# "%%%--atag_ed--%%%"
			,	"3" => "/images/bn/recommend/".$onedat[ 'bri_key' ]."_s.".$onedat[ 'bri_ext_s' ]."?".$timequery		# "%%%--img_url--%%%"
			,	"4" => $onedat[ 'bri_alt' ]		# "%%%--img_alt--%%%"
			);
			$banner_recommend_part .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 37 ] );
			
		}
	}
}



$if_modal_information = "";
$modal_chk = 0;
foreach ( $modal_info as $onedat )
{	if ( $modal_chk == 0 )
	{	if ( isset( $cchk ) )
		{	unset( $cchk );
		}
		#$cookey = "modal_".$onedat[ 'mi_key' ];
		$cookey = "modal[".$onedat[ 'mi_key' ]."]";
		$appear_ok = "ok";
		
		if ( isset( $_COOKIE[ 'modal_user' ] ) )
		{	$cust_key = $_COOKIE[ 'modal_user' ];
		} else
		{	$dk_head = rand( 1 , 9 );
			$dec_key = $dk_head.Date( "dHis" );
			$dkt1 = $ryo62n_enc_ary[ rand( 10 , 61 ) ];
			$dkt2 = $ryo62n_enc_ary[ rand(  0 , 61 ) ];
			$dkt3 = $ryo62n_enc_ary[ rand(  0 , 61 ) ];
			$cust_key = $dkt1.ryo62n::encode( (int)$dec_key ).$dkt2.$dkt3;
		}
		if ( $dual_domain_dir == "" )
		{	$c_dir = "/";
		} else
		{	$c_dir = $dual_domain_dir."/";
		}
		setcookie( "modal_user" , $cust_key     , time()+(60*60*24*15) , $c_dir , $domain , 1 );
		
		if ( isset( $_COOKIE[ "modal" ][ $onedat[ 'mi_key' ] ] ) )
		{	$cchk = $_COOKIE[ "modal" ][ $onedat[ 'mi_key' ] ];
			# 配列	# https://www.javadrive.jp/php/cookie/index5.html
			
			switch ( $onedat[ 'appear_type' ] )
			{	case "1":
					# 毎回表示
					
						break 1;
				
				case "2":
					# 1日1回
					if ( $cchk == Date( 'Ymd' ) )
					{	$appear_ok = "ng";
					}
					
						break 1;
				
				case "3":
					# 通算1回
					$appear_ok = "ng";
						break 1;
				
			}
			
		}
		
		if ( $onedat[ 'mi_mode' ] == "3" )
		{	# 女いるか確認
			if ( $onedat[ 'girl_id' ] == ""  ||  !isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
			{	$appear_ok = "ng";
			}
		}
		
		if ( $appear_ok == "ok" )
		{	
			setcookie( $cookey , Date( 'Ymd' ) , time()+(60*60*24*7) , $c_dir , $domain , 1 );
			
			if ( $onedat[ 'mi_mode' ] == "1" )
			{	
				if ( $onedat[ 'link_target' ] == "3" )
				{	$link_script = "window.open( \"".$onedat[ 'link_url' ]."\" );";
					$link_mode = "3";
				} else
				{	$link_script = "window.location.href( \"".$onedat[ 'link_url' ]."\" );";
					$link_mode = "1";
				}
				
				$repl_bfr_ary = Array
				(	 "0" => "%%%--mi_title--%%%"
				,	 "1" => "%%%--mi_link_url--%%%"
				,	 "2" => "%%%--mi_link_mode--%%%"
				,	 "3" => "%%%--mi_link_text--%%%"
				,	 "4" => "%%%--mi_img_url--%%%"
				,	 "5" => "%%%--mi_free_text--%%%"
				,	 "9" => "%%%--mi_key--%%%"
				,	"10" => "%%%--user_key--%%%"
				);
				$repl_aft_ary = Array
				(	 "0" => $onedat[ 'mi_title' ]		# "%%%--mi_title--%%%"
				,	 "1" => $onedat[ 'link_url' ]		# "%%%--mi_link_url--%%%"
				,	 "2" => $link_mode		# "%%%--mi_link_mode--%%%"
				,	 "3" => $onedat[ 'link_text' ]		# "%%%--mi_link_text--%%%"
				,	 "4" => $dual_domain_dir."/images/modal/".$onedat[ 'mi_img' ]		# "%%%--mi_img_url--%%%"
				,	 "5" => $onedat[ 'free_text' ]		# "%%%--mi_free_text--%%%"
				,	 "9" => $onedat[ 'mi_key' ]		# "%%%--mi_key--%%%"
				,	"10" => $cust_key		# "%%%--user_key--%%%"
				);
				$if_modal_information = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 30 ] );
				
				
				
			} else if ( $onedat[ 'mi_mode' ] == "3" )
			{	$gbdat = $webData->girl_data[ $onedat[ 'girl_id' ] ];
				
				$mi_type_name = Array
				(	"1" => "新人"
				,	"3" => "即姫"
				,	"5" => "おススメ"
				#,	"4" => ""
				);
				
				$tmp_dr = "/drd/".$shop_data[ 'doc_root' ]."/www";
				$tmp_nf = "/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_f.jpg";
				$tmp_ns = "/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_s.jpg";
				
				if ( $gbdat[ 'photo_f' ] != $tmp_nf )
				{	$girl_photo = $gbdat[ 'photo_f' ];
				} else if ( $gbdat[ 'photo_s' ] != $tmp_ns )
				{	$girl_photo = $gbdat[ 'photo_s' ];
				} else if ( file_exists( $tmp_dr.$tmp_nf ) )
				{	$girl_photo = $dual_domain_dir.$tmp_nf;
				} else
				{	$girl_photo = $dual_domain_dir.$tmp_ns;
				}
				
				$girl_url = $dual_domain_dir."/sp/profile.html?girl=".$gbdat[ 'photo_key' ];
				
				if ( $onedat[ 'link_target' ] == "3" )
				{	$link_script = "window.open( \"".$onedat[ 'link_url' ]."\" );";
					$link_mode = "3";
				} else
				{	$link_script = "window.location.href( \"".$onedat[ 'link_url' ]."\" );";
					$link_mode = "1";
				}
				
				$repl_bfr_ary = Array
				(	 "0" => "%%%--mi_type--%%%"
				,	 "1" => "%%%--mi_link_url--%%%"
				,	 "2" => "%%%--mi_link_mode--%%%"
				,	 "3" => "%%%--mi_link_text--%%%"
				,	 "4" => "%%%--mi_img_url--%%%"
				,	 "5" => "%%%--mi_free_text--%%%"
				,	 "9" => "%%%--mi_key--%%%"
				,	"10" => "%%%--user_key--%%%"
				,	"11" => "%%%--girldat_name--%%%"
				,	"12" => "%%%--girldat_age--%%%"
				#,	"8" => "%%%--girldat_age--%%%"
				);
				$repl_aft_ary = Array
				(	 "0" => $mi_type_name[ $onedat[ 'mi_type' ] ]		# "%%%--mi_type--%%%"
				,	 "1" => $girl_url		# "%%%--mi_link_url--%%%"
				,	 "2" => $link_mode		# "%%%--mi_link_mode--%%%"
				,	 "3" => $onedat[ 'link_text' ]		# "%%%--mi_link_text--%%%"
				,	 "4" => $girl_photo		# "%%%--mi_img_url--%%%"
				,	 "5" => $onedat[ 'free_text' ]		# "%%%--mi_free_text--%%%"
				,	 "9" => $onedat[ 'mi_key' ]		# "%%%--mi_key--%%%"
				,	"10" => $cust_key		# "%%%--user_key--%%%"
				,	"11" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				,	"12" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
				);
				$if_modal_information = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 31 ] );
				
			}
			
			$modal_chk = "1";
			
		}
		
	}
}
$pfhtml[ '_temp' ][  '5' ] .= $if_modal_information;


if ( !isset( $timer_html[ 1 ] ) )
{	$timer_html[ 1 ] = "";
}

$mainpart_repl_bfr = Array
(	"0" => "%%%--today_schedule_part--%%%"
,	"1" => "%%%--event_info_part--%%%"
,	"2" => "%%%--newface_news_part--%%%"
,	"3" => "%%%--realtime_news_part--%%%"
,	"4" => "%%%--topics_part--%%%"
,	"5" => "%%%--if_costume_photo_part--%%%"
,	"6" => "%%%--recommend_part--%%%"
,	"7" => "%%%--banner_recommend_part--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	"0" => $today_schedule_part		# "%%%--today_schedule_part--%%%"
,	"1" => $event_info_part		# "%%%--event_info_part--%%%"
,	"2" => $newface_news_part		# "%%%--newface_news_part--%%%"
,	"3" => $realtime_news_part		# "%%%--realtime_news_part--%%%"
,	"4" => $topics_part		# "%%%--topics_part--%%%"
,	"5" => $if_costume_photo_part		# "%%%--if_costume_photo_part--%%%"
,	"6" => $recommend_part		# "%%%--recommend_part--%%%"
,	"7" => $banner_recommend_part		# "%%%--banner_recommend_part--%%%"
);

$ContentsMainPart = $timer_html[ 1 ].Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );

if ( isset( $pfhtml[ $htmlFreePageCode ][ '5' ] )  &&  Trim( $pfhtml[ $htmlFreePageCode ][ '5' ] ) != "" )
{	$pfhtml[ '_temp' ][ '2' ] = $pfhtml[ $htmlFreePageCode ][ '5' ];
}

if ( isset( $pfhtml[ $htmlFreePageCode ][ '6' ] )  &&  Trim( $pfhtml[ $htmlFreePageCode ][ '6' ] ) != "" )
{	$pfhtml[ '_temp' ][ '3' ] = $pfhtml[ $htmlFreePageCode ][ '6' ];
}


$headerSliderPart = $pfhtml[ $htmlFreePageCode ][ '3' ];
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_3' ]."/sp/_dtf/templete.php" );
?>