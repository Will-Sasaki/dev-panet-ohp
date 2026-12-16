<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}
# デザインテンプレート
#$ContentsMainPart_temp = $pfhtml[ $htmlFreePageCode ][ '2' ];

	if ( $_SERVER[ 'HTTPS' ] == "on" )
	{	$httpst = "https://";
	} else
	{	$httpst = "http://";
	}

# 出勤データ用
$webData->getGirlBasicOrder();

# 本日判定～１週間分の日付get
$this_week = $webData->getScheDateArray();

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] );

## 出勤
$this_week = $webData->getScheDateArray();
$webData->getScheGirlList();

# 速報データ
$webData->getRealTimeNews( 1 );

# トピックスデータ
$webData->getShortTopics( "day" , 21 );

# ランキングデータ
$webData->getFreeRankingTop();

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
		if ( $data[ 'girl_id' ] != ""  &&  !in_array( $data[ 'girl_id' ] , $webData->girl_list ) )
		{	$webData->girl_list[] = $data[ 'girl_id' ];
		}
	}
	


# 
$update_cast = Array();
	$where = "shop_id = ".$shop_id;
	$where .= "  AND  open_flag = 1";
	$where .= "  AND  EFFECTIVE_FLAG = 1";
	$where .= "  AND  topics_time < ".Date( "YmdHis" );
	$where .= "  AND  topics_time >= ".Date( "YmdHis" , mktime( 0,0,0,(int)Date('m'),((int)Date('d')-7),Date('Y') ) );
	$where .= "  AND  topics_type in (2,5,7)";
	$rtn = $mysql->select( "*" , "GroupShortTopics" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	if ( !in_array( $data[ 'girl_id' ] , $update_cast ) )
		{	$update_cast[] = $data[ 'girl_id' ];
		}
	}

# cast詳細データ取得
$webData->getGirlDataList();

# 速報のデータのhtml化
if ( Count( $webData->rtn_data ) > 0 )
{	$webData->rtnConvertForPrint();
	$rtNews = $webData->rtn_data[ 0 ];
}

# イベント情報
$webData->getEventInfo( 10 , "order_number" , "1" );
#$webData->getEventInfo( 4 );

# 新人並び替え
$nf_order = Array();
$clm = "gs_order";
$where = "shop_id = ".$shop_id."  AND  EFFECTIVE_FLAG = 1";
$ext = " ORDER BY gsno_id DESC LIMIT 1";
$rtn = $mysql->select( $clm , "GirlShowNewfaceOrder" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$nf_order = explode( "," , $data[ 'gs_order' ] );
}



$webData->addFullFromIdLi( $webData->girl_list );
$webData->girlFullDataConvert( Array( "TypeIconV2" ) );

$webData->girlMovieLinkMake( $webData->girl_list );

$webData->getNextFullScheduleAll( $this_week );

# 新着動画 テスト
$new_movie = Array();
$clm = "girl_id,name,movie_code,movie_time,moviemsg,photo_key";
$where = " shop_id = ".$shop_id."  AND  movie_open = 1  AND  movie_code != ''  AND  movie_code IS NOT NULL  AND  movie_time IS NOT NULL  AND  open_flag = 1";
$ext = " ORDER BY movie_time DESC  LIMIT 6";
$rtn = $mysql->select( $clm , "GirlDataBasic" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$new_movie[] = $data;
	
}


$cgp_list = Array();
if ( isset( $cmptd[ 17 ] )  &&  Trim( $cmptd[ 17 ] ) != ""  &&  isset( $cmptd[ 18 ] )  &&  Trim( $cmptd[ 18 ] ) != "" )
{	# コスチューム写メ
	$clm = "CostumeGirlPhoto.*,CostumeData.*,GirlDataBasic.name,GirlDataBasic.age,GirlDataBasic.photo_key";
	$tbl = "CostumeGirlPhoto ";
	$tbl .= " LEFT JOIN CostumeData ON CostumeGirlPhoto.cos_id = CostumeData.cos_id";
	$tbl .= " LEFT JOIN GirlDataBasic ON CostumeGirlPhoto.girl_id = GirlDataBasic.girl_id";
	$where = "CostumeGirlPhoto.EFFECTIVE_FLAG = 1  AND  CostumeGirlPhoto.shop_id = ".$shop_id;
	$where .= "  AND  CostumeGirlPhoto.cgp_open = 1";
	$where .= "  AND  CostumeData.cos_open = 1";
	$where .= "  AND  GirlDataBasic.open_flag = 1";
	$ext = " ORDER BY CostumeGirlPhoto.cgp_regist_time DESC  LIMIT 10";
	$rtn = $mysql->select( $clm , $tbl , $where , $ext );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$cgp_list[] = $data;
	}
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

$shop_ns = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopNoOHP" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$shop_ns[ $data[ 'shop_ns' ] ] = $data;
}

# 性病検査日用
$day30bfr = (int)Date( "Ymd" , mktime( 0,0,0, Date( "m" ) , ( Date( "d" ) - 30 ) , Date("Y") ) );



##########
# デザインメイン部分作成

# タイマー
include( "/drd/_temp/_logic/ohp_timer_logic.php" );
# $timer_temp
# $timer_html

$cmptd = $pdhtml[ $htmlFreePageCode ];


$event_banner_repeats = "";
$event_thumb_repeats = "";
$top_event_banner = "";
$top_event_thumb = "";

$event_limit_set = Array( 4 , 0 );
if ( isset( $cmptd[ 14 ] )  &&  Trim( $cmptd[ 14 ] ) != "" )
{	$tmp_limit_set = explode( "\n" , $cmptd[ 14 ] );
	if ( isset( $tmp_limit_set[ 0 ] )  &&  is_numeric( Trim( $tmp_limit_set[ 0 ] ) ) )
	{	$event_limit_set[ 0 ] = (int)Trim( $tmp_limit_set[ 0 ] );
	}
	if ( isset( $tmp_limit_set[ 1 ] )  &&  is_numeric( Trim( $tmp_limit_set[ 1 ] ) ) )
	{	$event_limit_set[ 1 ] = (int)Trim( $tmp_limit_set[ 1 ] );
	}
}

$j = 0;
foreach ( $webData->event_data as $onedat )
{	
	$ev_img = $event_fp_base.$onedat[ 'image_fn' ].".jpg";
	if ( file_exists( $ev_img ) )
	{	$j++;
		if ( $onedat[ 'top_link' ] == "" )
		{	$event_link_url = "event.html#".$onedat[ 'event_id' ];
		} else
		{	$event_link_url = $onedat[ 'top_link' ];
		}
		$one_event_image_url = $event_url_base.$onedat[ 'image_fn' ].".jpg";
		$repl_bfr_arr = Array
		(	"0" => "%%%--event_id--%%%"
		,	"1" => "%%%--event_name--%%%"
		,	"2" => "%%%--event_image--%%%"
		,	"3" => "%%%--event_link_url--%%%"
		,	"4" => "%%%--serial_number--%%%"
		);
		$repl_aft_arr = Array
		(	"0" => $onedat[ 'event_id' ]		# "%%%--event_id--%%%"
		,	"1" => $onedat[ 'event_title' ]		# "%%%--event_name--%%%"
		,	"2" => $one_event_image_url		# "%%%--event_image--%%%"
		,	"3" => $event_link_url		# "%%%--event_link_url--%%%"
		,	"4" => $j		# "%%%--serial_number--%%%"
		);
		
		if ( isset( $cmptd[ 9 ] )  &&  ( $j <= $event_limit_set[ 0 ]  ||  $event_limit_set[ 0 ] == 0 ) )
		{	$event_banner_repeats .= Str_Replace( $repl_bfr_arr , $repl_aft_arr , $cmptd[ 9 ] );
		}
		if ( isset( $cmptd[ 10 ] )  &&  ( $j <= $event_limit_set[ 0 ]  ||  $event_limit_set[ 0 ] == 0 ) )
		{	$event_thumb_repeats .= Str_Replace( $repl_bfr_arr , $repl_aft_arr , $cmptd[ 10 ] );
		}
		
		if ( isset( $cmptd[ 12 ] )  &&  ( $j <= $event_limit_set[ 1 ]  ||  $event_limit_set[ 1 ] == 0 ) )
		{	$top_event_banner .= Str_Replace( $repl_bfr_arr , $repl_aft_arr , $cmptd[ 12 ] );
		}
		if ( isset( $cmptd[ 13 ] )  &&  ( $j <= $event_limit_set[ 1 ]  ||  $event_limit_set[ 1 ] == 0 ) )
		{	$top_event_thumb .= Str_Replace( $repl_bfr_arr , $repl_aft_arr , $cmptd[ 13 ] );
		}
		
	}
}



$news_part = "";
if ( isset( $rtNews ) )
{	if ( isset( $rtNews[ 'girl1' ] )  &&  $rtNews[ 'girl1' ] != ""  &&  $rtNews[ 'girl1' ] != 0   &&  isset( $webData->girl_data[ $rtNews[ 'girl1' ] ] )   )
	{	# 一人目がいたら
		$gbdat = $webData->girl_data[ $rtNews[ 'girl1' ] ];
		
		$girldat_prof_photo_link = "";
		$girldat_prof_photo_link .= "<a href=\"".$dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]."\">";
		$girldat_prof_photo_link .= "<img src=\"".$gbdat[ 'photo_l' ]."\" width=\"170\" height=\"auto\" alt=\"".$gbdat[ 'name' ]."\" />";
		$girldat_prof_photo_link .= "</a>";
	} else
	{	$girldat_prof_photo_link = "<img src=\"".$dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_l.jpg\" width=\"170\" height=\"auto\" alt=\"".$shop_data[ 'shop_name' ]."\" />";
	}
	
	$temp_repl_bfr = Array
	(	 "0" => "%%%--girldat_prof_photo_link--%%%"
	,	 "1" => "%%%--news_title--%%%"
	,	 "2" => "%%%--news_uptime--%%%"
	,	 "3" => "%%%--news_contents--%%%"
	);
	$temp_repl_aft = Array
	(	 "0" => $girldat_prof_photo_link		# "%%%--girldat_prof_photo_link--%%%"
	,	 "1" => $rtNews[ 'news_title' ]		# "%%%--news_title--%%%"
	,	 "2" => Str_Replace( "-" , "/" , SubStr( $rtNews[ 'news_uptime' ] , 0 , 16 ) )		# "%%%--news_uptime--%%%"
	,	 "3" => $rtNews[ 'html' ]		# "%%%--news_contents--%%%"
	);
	
	$news_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
	
}

$topics_proc = Array
(	"1" => "が入店しました。"
,	"2" => "の写真を掲載しました。"
,	"5" => "の写真を更新しました。"
,	"7" => "の女の子情報を更新しました。"
);
$topics_part = "";
if ( isset( $cmptd[ 15 ] )  &&  isset( $cmptd[ 16 ] ) )
{	
	$topics_repeats = "";
	foreach ( $webData->topics_data as $onedat )
	{	$topics_body = "";
		
		if ( $onedat[ 'topics_type' ] == "9" )
		{	$link_url = $onedat[ 'ref2' ];
			if ( $_SERVER[ 'HTTPS' ] == "on" )
			{	$link_url = Str_Replace( "http://".$shop_data[ 'pc_url' ] , "https://".$shop_data[ 'pc_url' ] , $link_url );
				#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
				#{	var_dump( $shop_data[ 'pc_url' ] );
				#}
			} else
			{	
			}
			$topics_body = $onedat[ 'ref1' ];
		} else
		{	if ( $onedat[ 'girl_id' ] != ''  &&  isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
			{	$gbdat = $webData->girl_data[ $onedat[ 'girl_id' ] ];
				
				if ( isset( $gbdat[ 'photo_key' ] )  &&  $gbdat[ 'photo_key' ] != '' )
				{	$link_url = $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ];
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
		$topics_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 16 ] );
		
		
	}
	
	$repl_bfr_ary = Array
	(	"0" => "%%%--topics_repeats--%%%"
#	,	"1" => ""
	);
	$repl_aft_ary = Array
	(	"0" => $topics_repeats
#	,	"1" => ""
	);
	$topics_part = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 15 ] );
	
}

$movies_part = "";
$one_movie_repeats = "";

if ( isset( $cmptd[ 21 ] )  &&  isset( $cmptd[ 22 ] ) )
{
	if ( $_SERVER[ 'HTTPS' ] == "on" )
	{	$httpstart = "s";
	} else
	{	$httpstart = "";
	}
	
	foreach ( $new_movie as $onedat )
	{	
		$tmp_url = "<iframe width='176' height='132' src='http".$httpstart."://api.purelovers.com/official/movie/parts/?mode=pc_detail_2&shop_id=".$shop_data[ 'pl_sid' ]."&mci=".$onedat[ 'movie_code' ]."&width=176&height=132&panel=2&volume=1&size=4'></iframe>";
		
		if ( $_SERVER[ 'REMOTE_ADDR' ] != "42.146.13.101" )
		{	#$tmp_url = $webData->makeFMovieOneTags( $onedat[ 'movie_code' ] , 4 );
		}
		
		$temp_repl_bfr = Array
		(	 "0" => "%%%--one_movie_tag--%%%"
		,	 "1" => "%%%--girldat_moviemsg--%%%"
		,	 "2" => "%%%--girldat_movie_time--%%%"
		,	 "3" => "%%%--girldat_prof_url--%%%"
		,	 "4" => "%%%--girldat_name--%%%"
		,	 "5" => "%%%--girldat_age--%%%"
		,	 "6" => "%%%--onegirl_movie_code--%%%"
		,	 "7" => "%%%--onegirl_movie_shop--%%%"
		);
		$temp_repl_aft = Array
	#	(	 "0" => $webData->makeFMovieOneTags( $onedat[ 'movie_code' ] , 4 )		# "%%%--one_movie_tag--%%%"
		(	 "0" => $tmp_url		# "%%%--one_movie_tag--%%%"
		,	 "1" => $onedat[ 'moviemsg' ]		# "%%%--girldat_moviemsg--%%%"
		,	 "2" => SubStr( $onedat[ 'movie_time' ] , 0 , 10 )		# "%%%--girldat_movie_time--%%%"
		,	 "3" => "profile.html?girl=".$onedat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
		,	 "4" => $onedat[ 'name' ]		# "%%%--girldat_name--%%%"
		,	 "5" => ""		# "%%%--girldat_age--%%%"
	#	,	 "5" => $onedat[ 'age' ]		# "%%%--girldat_age--%%%"
		,	 "6" => $onedat[ 'movie_code' ]
		,	 "7" => $shop_data[ 'pl_sid' ]
		);
		$one_movie_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 22 ] );
		
	}
	
	$temp_repl_bfr = Array
	(	 "0" => "%%%--one_movie_repeats--%%%"
	#,	 "1" => ""
	);
	$temp_repl_aft = Array
	(	 "0" => $one_movie_repeats		# "%%%--one_movie_repeats--%%%"
	);
	$movies_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 21 ] );
}




$newface_girl_repeats = "";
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
		} else
		{	$gcdat = Array();
		}
		
		if ( isset( $gbdat[ 'comment_deco' ] )  &&  Trim( $gbdat[ 'comment_deco' ] ) != "" )
		{	$tmp_comment = $gbdat[ 'comment_deco' ];
		} else
		{	$tmp_comment = $gbdat[ 'comment' ];
		}
		$tmp_comment = $gbdat[ 'comment' ];
		
		if ( isset( $gbdat[ 'message_deco' ] )  &&  Trim( $gbdat[ 'message_deco' ] ) != "" )
		{	$tmp_message = $gbdat[ 'message_deco' ];
		} else
		{	$tmp_message = $gbdat[ 'message' ];
		}
		
		if ( !isset( $gbdat[ 'icon' ] ) )
		{	$gbdat[ 'icon' ] = Array();
		}
		
		$girl_today_sche_time = "";
		$other_shop_id = "";
		$nextsche_code = "2";
		$girldat_today_sche_code = "3";
		$girldat_today_sche_value = "";
		if ( in_array( $oneid , $webData->sche_on ) )
		{	$scdate = "本日出勤&nbsp;";
			$nextsche_code = "1";
			
			$tt = $webData->schedule[ $oneid ];
			
			if ( isset( $tt[ 'time_undecided' ] )  &&  $tt[ 'time_undecided' ] == "1" )
			{	$sctime = "未定";
			} else
			{	$sctime = "";
				if ( $tt[ 'st_h' ] == "77" )
				{	$sctime .= "日の出";
				} else
				{	$sctime .= Str_pad( $tt[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
				}
				$sctime .= "～";
				if ( $tt[ 'ed_h' ] == "88" )
				{	$sctime .= "LAST&nbsp;";
				} else if ( $tt[ 'ed_h' ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
				{	$sctime .= "23:59";
				} else if ( $tt[ 'ed_h' ] == "0" )
				{	$sctime .= "24:".Str_pad( $tt[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
				} else
				{	$sctime .= Str_pad( $tt[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
				}
			}
			
			$girl_today_sche_time = $sctime;
			
			if ( isset( $tt[ 'other_shop' ] )  &&  $tt[ 'other_shop' ] != ""  &&  (isset( $group_shop_list[ $tt[ 'other_shop' ] ] ) || isset( $shop_ns[ $tt[ 'other_shop' ] ] )) )
			{	$other_shop_id = $tt[ 'other_shop' ];
				$girldat_today_sche_code = "2";
				if ( isset( $cmptd[ 26 ] ) )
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
						if ( in_array( $group_shop_list[ $other_shop_id ][ 'temp_num' ] , Array( 1,5 ) ) )
						{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule/";
						} else
						{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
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
					$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 26 ] );
					
				}
				
				
			} else
			{	$girldat_today_sche_code = "1";
				if ( isset( $cmptd[ 25 ] ) )
				{	
					$temp_repl_bfr = Array
					(	"0" => "%%%--today_sche_time--%%%"
					,	"1" => "%%%--girldat_prof_url--%%%"
					);
					$temp_repl_aft = Array
					(	"0" => $sctime		# "%%%--today_sche_time--%%%"
					,	"1" => "/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
					);
					$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 25 ] );
					
				}
				
				
			}
			
		} else
		{	
			if ( isset( $gbdat[ 'next_sche' ] ) )
			{	$scdate = "次回 ".Str_Replace( "-" , "月" , SubStr( $gbdat[ 'next_sche' ][ 0 ] , 5 , 5 ) )."日&nbsp;";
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
				
				$girl_today_sche_time = SubStr( $scdate , 0 , -1 );
				
				if ( isset( $tt[ 4 ] )  &&  $tt[ 4 ] != ""  &&  (isset( $group_shop_list[ $tt[ 4 ] ] ) || isset( $shop_ns[ $tt[ 4 ] ] )) )
				{	$other_shop_id = $tt[ 4 ];
				}
				
			} else
			{	$scdate = "";
				$sctime = "要電話確認";
				$girl_today_sche_time = $sctime;
			}
			
			if ( isset( $cmptd[ 27 ] ) )
			{	
				$temp_repl_bfr = Array
				(	"1" => "%%%--girldat_prof_url--%%%"
				);
				$temp_repl_aft = Array
				(	"1" => "/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
				);
				$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 27 ] );
				
			}
		}
		
		if ( $scdate != "" )
		{
			#$sctime = $tt[ 0 ].":".$tt[ 1 ]."～".$tt[ 2 ].":".$tt[ 3 ];
		}
		#$girl_today_sche_time = $scdate.$sctime;
		
		$if_other_shop_sche = "";
		if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] ) || isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 24 ] ) )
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
			{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
				if ( in_array( $group_shop_list[ $other_shop_id ][ 'temp_num' ] , Array( 1,5 ) ) )
				{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule/";
				} else
				{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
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
				,	"8" => "<a href=\"".$other_shop_sche_url."\" target=\"_blank\">"	# "%%%--tag_start_a_sche--%%%"
				,	"9" => "</a>"	# "%%%--tag_end_a--%%%"
				);
			}
			$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 24 ] );
		}
		
		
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
		
		
		$girl_discount_text = "";
		if ( isset( $cmptd[ 20 ] ) )
		{	if ( $gbdat[ 'discount_flag' ] == "1" )
			{	$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_discount_text--%%%"
				,	 "1" => "%%%--girldat_name--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $gbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
				,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				);
				$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 20 ] );
			}
		}
		
		$if_movie_link_icon = "";
		#if ( isset( $cmptd[ 30 ] )  &&  $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_link' ] )  &&  $gcdat[ 'movie_link' ] != "" )
		if ( isset( $cmptd[ 30 ] )  &&  $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_2022' ] )  &&  $gcdat[ 'movie_2022' ] != "" )
		{	
			$temp_repl_bfr = Array
			(	"0" => "%%%--movie_page_url--%%%"
			,	"1" => "%%%--movie_title--%%%"
			);
			$temp_repl_aft = Array
			(	"0" => $gcdat[ 'movie_2022' ]		# "%%%--movie_page_url--%%%"
			,	"1" => $gbdat[ 'moviemsg' ]		# "%%%--movie_title--%%%"
			);
			
			$if_movie_link_icon = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 30 ] );
			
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
		,	"13" => "%%%--girl_type_icon_list--%%%"
		,	"14" => "%%%--girl_today_sche_time--%%%"
		,	"15" => "%%%--girl_discount_text--%%%"
		,	"18" => "%%%--if_other_shop_sche--%%%"
		,	"21" => "%%%--girldat_today_sche_code--%%%"
		,	"22" => "%%%--girldat_today_sche_value--%%%"
		,	"28" => "%%%--if_movie_link_icon--%%%"
		);
		$onegirl_repl_aft = Array
		(	 "0" => "/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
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
		,	"13" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
		,	"14" => $girl_today_sche_time		# "%%%--girl_today_sche_time--%%%"
		,	"15" => $girl_discount_text		# "%%%--girl_discount_text--%%%"
		,	"18" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
		,	"21" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
		,	"22" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
		,	"28" => $if_movie_link_icon		# "%%%--if_movie_link_icon--%%%"
		);
		
		#$newface_girl_repeats .= Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 3 ] );
		$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 3 ] );
		
		if ( Count( $webData->sorg ) > 0 )
		{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
		}
		$newface_girl_repeats .= $girl_part_temp1;
	}
}
$newface_part = Str_Replace( "%%%--newface_girl_repeats--%%%" , $newface_girl_repeats , $cmptd[ 2 ] );


$scheEL[1] = Array();
$scheEL[2] = Array();

foreach ( $webData->sche_on as $oneid )
{	if ( $webData->schedule[ $oneid ][ 'st_h' ] < 17  ||  $webData->schedule[ $oneid ][ 'st_h' ] == 77 )
	{	$scheEL[1][] = $oneid;
	}
	
	if ( $webData->schedule[ $oneid ][ 'ed_h' ] > 17  ||  $webData->schedule[ $oneid ][ 'ed_h' ] == 0 )
	{	$scheEL[2][] = $oneid;
	}
	
}
if ( isset( $_REQUEST[ 't' ] )  &&  $_REQUEST[ 't' ] == "e" )
{	$print_sche_on = $scheEL[1];
	$call_sche_time_code = "e";
	$call_sche_time_name = "早番の出勤情報";
} else if ( isset( $_REQUEST[ 't' ] )  &&  $_REQUEST[ 't' ] == "l" )
{	$print_sche_on = $scheEL[2];
	$call_sche_time_code = "l";
	$call_sche_time_name = "遅番の出勤情報";
} else
{	$print_sche_on = $webData->sche_on;
	$call_sche_time_code = "a";
	$call_sche_time_name = "出勤情報の一覧";
}
$schedule_girl_repeats = "";
$sche_girl_duplication = Array();
#foreach ( $webData->sche_on as $oneid )
foreach ( $print_sche_on as $oneid )
{	if ( isset( $webData->girl_data[ $oneid ] )  &&  !in_array( $oneid , $sche_girl_duplication ) )
	{	$gbdat = $webData->girl_data[ $oneid ];
		if ( isset( $webData->girl_full[ $oneid ] ) )
		{	$gcdat = $webData->girl_full[ $oneid ];
		} else
		{	$gcdat = Array();
		}
		$sche_girl_duplication[] = $oneid;
		
		if ( isset( $gbdat[ 'comment_deco' ] )  &&  Trim( $gbdat[ 'comment_deco' ] ) != ""  &&  $gbdat[ 'comment_deco' ] != NULL )
		{	$tmp_comment = $gbdat[ 'comment_deco' ];
		} else
		{	$tmp_comment = $gbdat[ 'comment' ];
		}
		
		if ( isset( $gbdat[ 'message_deco' ] )  &&  Trim( $gbdat[ 'message_deco' ] ) != "" )
		{	$tmp_message = $gbdat[ 'message_deco' ];
		} else
		{	$tmp_message = $gbdat[ 'message' ];
		}
		
		if ( !isset( $gbdat[ 'icon' ] ) )
		{	$gbdat[ 'icon' ] = Array();
		}
		
		# girl_if_newface
		if ( in_array( $gbdat[ 'girl_id' ] , $webData->newface ) )
		{	$girl_if_newface = Str_Replace
				(	Array( "%%%--girldat_join_date_short--%%%" )
				,	Array( Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 5 , 5 ) ) )
				,	$cmptd[ 6 ]
				);
		} else
		{	$girl_if_newface = "";
		}
		
		# girl_type_icon_list
		$girl_type_icon_list = "";
		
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
				
				$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 7 ] );
				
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
				,	$cmptd[ 7 ]
				)
			);
		}
		*/
		
		$girl_discount_text = "";
		if ( isset( $cmptd[ 19 ] ) )
		{	if ( $gbdat[ 'discount_flag' ] == "1" )
			{	$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_discount_text--%%%"
				,	 "1" => "%%%--girldat_name--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $gbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
				,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				);
				$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 19 ] );
			}
		}
		
		
		$scdat = $webData->schedule[ $oneid ];
		$other_shop_id = 0;
		if ( isset( $scdat[ 'other_shop' ] ) )
		{	$other_shop_id = $scdat[ 'other_shop' ];
		}
		$sctime = "";
		$girldat_today_sche_code = "3";
		$girldat_today_sche_value = "";
		if ( isset( $scdat[ 'time_undecided' ] )  &&  $scdat[ 'time_undecided' ] == "1" )
		{	$sctime = "未定";
		} else
		{	if ( $scdat[ 'st_h' ] == 77 )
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
		
		$if_other_shop_sche = "";
		if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] ) || isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 23 ] ) )
		{	$temp_repl_bfr = Array
			(	"0" => "%%%--other_shop_id--%%%" #, "該当店舗ID"
			,	"1" => "%%%--other_shop_name--%%%" #, "該当店舗名"
			,	"2" => "%%%--other_shop_schedule--%%%" #, "該当店舗出勤ページURL"
			,	"6" => "%%%--today_other_short_name--%%%"
			,	"7" => "%%%--today_other_very_short--%%%"
			,	"8" => "%%%--tag_start_a_sche--%%%"
			,	"9" => "%%%--tag_end_a--%%%"
			);
			if ( isset( $group_shop_list[ $other_shop_id ] ) )
			{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
				if ( in_array( $group_shop_list[ $other_shop_id ][ 'temp_num' ] , Array( 1,5 ) ) )
				{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule/";
				} else
				{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
				}
				$temp_repl_aft = Array
				(	"0" => $other_shop_id	# "%%%--other_shop_id--%%%" #, "該当店舗ID"
				,	"1" => $group_shop_list[ $other_shop_id ][ 'shop_name' ]	# "%%%--other_shop_name--%%%" #, "該当店舗名"
				,	"2" => $other_shop_sche_url		# "%%%--today_other_shop_schedule--%%%"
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
				,	"2" => ""		# "%%%--today_other_shop_schedule--%%%"
				,	"6" => $shop_ns[ $other_shop_id ][ 'short_name' ]		# "%%%--today_other_short_name--%%%"
				,	"7" => $shop_ns[ $other_shop_id ][ 'very_short' ]		# "%%%--today_other_very_short--%%%"
				,	"8" => ""	# "%%%--tag_start_a_sche--%%%"
				,	"9" => ""	# "%%%--tag_end_a--%%%"
				);
			}
			$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 23 ] );
			
			$girldat_today_sche_code = "2";
			if ( isset( $cmptd[ 29 ] ) )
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
					if ( in_array( $group_shop_list[ $other_shop_id ][ 'temp_num' ] , Array( 1,5 ) ) )
					{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule/";
					} else
					{	$other_shop_sche_url = $httpst.$group_shop_list[ $other_shop_id ][ 'pc_url' ]."/schedule.html";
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
				$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 29 ] );
				
			}
			
			
			
		} else if ( isset( $cmptd[ 28 ] ) )
		{	
			$girldat_today_sche_code = "1";
			$temp_repl_bfr = Array
			(	"0" => "%%%--today_sche_time--%%%"
			,	"1" => "%%%--girldat_prof_url--%%%"
			);
			$temp_repl_aft = Array
			(	"0" => $sctime		# "%%%--today_sche_time--%%%"
			,	"1" => "/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
			);
			$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 28 ] );
			
		}
		
		
		$if_movie_link_icon = "";
		#if ( isset( $cmptd[ 31 ] )  &&  $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_link' ] )  &&  $gcdat[ 'movie_link' ] != "" )
		if ( isset( $cmptd[ 31 ] )  &&  $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_2022' ] )  &&  $gcdat[ 'movie_2022' ] != "" )
		{	
			$temp_repl_bfr = Array
			(	"0" => "%%%--movie_page_url--%%%"
			,	"1" => "%%%--movie_title--%%%"
			);
			$temp_repl_aft = Array
			(	"0" => $gcdat[ 'movie_2022' ]		# "%%%--movie_page_url--%%%"
			,	"1" => $gbdat[ 'moviemsg' ]		# "%%%--movie_title--%%%"
			);
			
			$if_movie_link_icon = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 31 ] );
			
		}
		
		# 性病検査日
		$if_hygiene_date = "";
		if ( isset( $cmptd[ 34 ] )  &&  Trim( $cmptd[ 34 ] ) != "" )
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
					$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 34 ] );
				}
				
			}
		}
		
		$update_icon = "";
		if ( isset( $cmptd[ 32 ] ) )
		{	if ( in_array( $oneid , $update_cast ) )
			{	$update_icon = $cmptd[ 32 ];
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
		,	"13" => "%%%--girl_if_newface--%%%"
		,	"14" => "%%%--girl_type_icon_list--%%%"
		,	"15" => "%%%--girl_today_sche_time--%%%"
		,	"16" => "%%%--girl_discount_text--%%%"
		,	"18" => "%%%--if_other_shop_sche--%%%"
		,	"21" => "%%%--girldat_today_sche_code--%%%"
		,	"22" => "%%%--girldat_today_sche_value--%%%"
		,	"28" => "%%%--if_movie_link_icon--%%%"
		,	"31" => "%%%--girl_update_icon--%%%"
		,	"40" => "%%%--if_hygiene_date--%%%"
		);
		$onegirl_repl_aft = Array
		(	 "0" => "/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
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
		,	"13" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
		,	"14" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
		,	"15" => $sctime		# "%%%--girl_today_sche_time--%%%"
		,	"16" => $girl_discount_text		# "%%%--girl_discount_text--%%%"
		,	"18" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
		,	"21" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
		,	"22" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
		,	"28" => $if_movie_link_icon		# "%%%--if_movie_link_icon--%%%"
		,	"31" => $update_icon		# "%%%--girl_update_icon--%%%"
		,	"40" => $if_hygiene_date
		);
		
		#$schedule_girl_repeats .= Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 5 ] );
		$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 5 ] );
		
		if ( Count( $webData->sorg ) > 0 )
		{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
		}
		$schedule_girl_repeats .= $girl_part_temp1;
	}
}
$schedule_repl_bfr = Array
(	 "0" => "%%%--schedule_girl_repeats--%%%"
,	 "1" => "%%%--day_sche_girl_count--%%%"
,	 "2" => "%%%--call_sche_girl_count--%%%"
,	 "3" => "%%%--call_sche_time_code--%%%"
,	 "4" => "%%%--call_sche_time_name--%%%"
);
$schedule_repl_aft = Array
(	 "0" => $schedule_girl_repeats		# "%%%--schedule_girl_repeats--%%%"
,	 "1" => Count( $webData->sche_on )		# "%%%--day_sche_girl_count--%%%"
,	 "2" => Count( $print_sche_on )		# "%%%--call_sche_girl_count--%%%"
,	 "3" => $call_sche_time_code		# "%%%--call_sche_time_code--%%%"
,	 "4" => $call_sche_time_name		# "%%%--call_sche_time_name--%%%"
);
$schedule_part = Str_Replace( $schedule_repl_bfr , $schedule_repl_aft , $cmptd[ 4 ] );


# コスチューム着用写メ
$if_costume_photo_part = "";
if ( Count( $cgp_list ) > 0  &&  isset( $cmptd[ 17 ] )  &&  isset( $cmptd[ 18 ] ) )
{	$costume_girl_photo_list = "";
	
	foreach ( $cgp_list as $onedat )
	{	
		$photo_path = "/photo/".$onedat[ 'photo_key' ]."/".$onedat[ 'cgp_fn' ].".jpg";
		$path_base = "/drd/".$shop_data[ 'doc_root' ]."/www";
		if ( file_exists( $path_base.$photo_path ) )
		{	$cgp_cnt++;
			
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
			,	"4" => $dual_domain_dir."/costume_detail_".$onedat[ 'cos_pk' ].".html"		# "%%%--costume_detail_url--%%%"
			,	"5" => $onedat[ 'name' ]		# "%%%--cgp_cast_name--%%%"
			,	"6" => $onedat[ 'age' ]		# "%%%--cgp_cast_age--%%%"
			,	"7" => $dual_domain_dir."/profile.html?girl=".$onedat[ 'photo_key' ]		# "%%%--cgp_cast_prof_url--%%%"
			);
			$costume_girl_photo_list .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 18 ] );
			
		}
		
	}
	
	$if_costume_photo_part = Str_Replace( "%%%--costume_girl_photo_list--%%%" , $costume_girl_photo_list , $cmptd[ 17 ] );
	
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
				$if_modal_information = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 33 ] );
				
				
				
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
				
				$girl_url = $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ];
				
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
				$if_modal_information = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 34 ] );
				
			}
			
			$modal_chk = "1";
			
		}
		
	}
}
$html_base_temp[ 'html_end' ] = $if_modal_information.$html_base_temp[ 'html_end' ];

if ( !isset( $timer_html[ 1 ] ) )
{	$timer_html[ 1 ] = "";
}
if ( !isset( $pfhtml[ $htmlFreePageCode ][ '3' ] ) )
{	$pfhtml[ $htmlFreePageCode ][ '3' ] = "";
}


$mainpart_repl_bfr = Array
(	 "0" => "%%%--news_part--%%%"
,	 "1" => "%%%--newface_part--%%%"
,	 "2" => "%%%--schedule_part--%%%"
,	 "3" => "%%%--event_banner_repeats--%%%"
,	 "4" => "%%%--event_thumb_repeats--%%%"
,	 "5" => "%%%--topics_part--%%%"
,	 "6" => "%%%--if_costume_photo_part--%%%"
,	 "7" => "%%%--movies_part--%%%"
#,	 "8" => "%%%--if_modal_information--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $news_part		# "%%%--news_part--%%%"
,	 "1" => $newface_part		# "%%%--newface_part--%%%"
,	 "2" => $schedule_part		# "%%%--schedule_part--%%%"
,	 "3" => $event_banner_repeats		# "%%%--event_banner_repeats--%%%"
,	 "4" => $event_thumb_repeats		# "%%%--event_thumb_repeats--%%%"
,	 "5" => $topics_part		# "%%%--topics_part--%%%"
,	 "6" => $if_costume_photo_part		# "%%%--if_costume_photo_part--%%%"
,	 "7" => $movies_part		# "%%%--movies_part--%%%"
#,	 "8" => $if_modal_information		# "%%%--if_modal_information--%%%"
);

$ContentsMainPart = $pfhtml[ $htmlFreePageCode ][ '3' ].Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );


$ContentsBeforeMain = $timer_html[ 1 ];
if ( isset( $cmptd[ 11 ] )  &&  Trim( $cmptd[ 11 ] ) != "" )
{	
	$repl_bfr_arr = Array
	(	"0" => "%%%--event_banner_repeats--%%%"
	,	"1" => "%%%--event_thumb_repeats--%%%"
	);
	$repl_aft_arr = Array
	(	"0" => $top_event_banner		# "%%%--event_banner_repeats--%%%"
	,	"1" => $top_event_thumb		# "%%%--event_thumb_repeats--%%%"
	);
	$ContentsBeforeMain .= Str_Replace( $repl_bfr_arr , $repl_aft_arr , $cmptd[ 11 ] );
	
} else
{	
	$ContentsBeforeMain .= $pfhtml[ $htmlFreePageCode ][ '2' ];
}

######################################### 
include( "/drd/_temp/2/_dtf/templete.php" );
?>