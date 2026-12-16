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


# デザインテンプレート
#$ContentsMainPart_temp = $pfhtml[ $htmlFreePageCode ][ '2' ];
#include( "/drd/_temp/2/_temp/".$htmlFreePageCode.".php" );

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
$webData->getNewfaceList( $shop_data[ 'newface' ] );

# 本日判定～１週間分の日付get
$todate = (int)Date( "Ymd" );
if ( $shop_id == 26  &&  $todate < 20211027 )
{	$this_week = Array();
	for ( $i = 0;  $i < 7;  $i++ )
	{	$tmpdate = Date( "Y-m-d_w" , mktime( 0,0,0, 10 , (27 +$i) , 2021 ) );
		$this_week[] = explode( "_" , $tmpdate );
	}

} else
{	$this_week = $webData->getScheDateArray();
}

if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
{	
#	var_dump( $this_week );
}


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
$webData->girlFullDataConvert( Array( "TypeIcon" ) );

$webData->girlMovieLinkMake( $webData->girl_list );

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


if ( ( !isset( $_REQUEST[ 't' ] )  &&  Date( 'H' ) < 17 )  ||  (isset( $_REQUEST[ 't' ] )  &&  $_REQUEST[ 't' ] == "e" ) )
{	$sc_order = Array( 1 => Array("a","b","l","e") , 2 => Array("b","a","e","l") );
} else
{	$sc_order = Array( 2 => Array("b","a","e","l") , 1 => Array("a","b","l","e") );
}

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


##########
# デザインメイン部分作成
$cmptd = $pdhtml[ $htmlFreePageCode ];

$ContentsMainPart = $cmptd[ 0 ];

# 日付表示パート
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
	
	if ( $wdkey == "0" )
	{	$wd_param = "";
	} else
	{	$wd_param = "?w=".$wdkey;
	}
	
	$dppart_bfr = Array
	(	 "0" => "%%%--target_class--%%%"
	,	 "1" => "%%%--target_url--%%%"
	,	 "2" => "%%%--target_month--%%%"
	,	 "3" => "%%%--target_day--%%%"
	,	 "4" => "%%%--target_weekday--%%%"
#	,	 "5" => ""
	);
	$dppart_aft = Array
	(	 "0" => $liclass		# "%%%--target_class--%%%"
	,	 "1" => "schedule.html".$wd_param		# "%%%--target_url--%%%"
	,	 "2" => (int)SubStr( $odat[ 0 ] , 5 , 2 )		# "%%%--target_month--%%%"
	,	 "3" => (int)SubStr( $odat[ 0 ] , 8 , 2 )		# "%%%--target_day--%%%"
	,	 "4" => $weekday_arr[ $odat[ 1 ] ]		# "%%%--target_weekday--%%%"
	);
	
	$date_pager_part .= Str_Replace( $dppart_bfr , $dppart_aft , $cmptd[ 4 ] );
	
}


if ( isset( $_REQUEST[ 't' ] )  &&  $_REQUEST[ 't' ] == "e" )
{	$print_sche_on = $scheEL[1];
	$call_sche_time_code = "e";
	$call_sche_time_name = "早番の出勤情報";
	
	$double_girl_list_order = Array( 1 , 2 );
	$double_sche_list_order = Array( "e" , "l" );
	$double_sche_reverce = Array( "l" , "e" );
} else if ( isset( $_REQUEST[ 't' ] )  &&  $_REQUEST[ 't' ] == "l" )
{	$print_sche_on = $scheEL[2];
	$call_sche_time_code = "l";
	$call_sche_time_name = "遅番の出勤情報";
	
	$double_girl_list_order = Array( 2 , 1 );
	$double_sche_list_order = Array( "l" , "e" );
	$double_sche_reverce = Array( "e" , "l" );
} else
{	$print_sche_on = $webData->sche_on;
	$call_sche_time_code = "a";
	$call_sche_time_name = "出勤情報の一覧";
	
	if ( (int)Date( 'Hi' ) < 1645 )
	{	$double_girl_list_order = Array( 1 , 2 );
		$double_sche_list_order = Array( "e" , "l" );
		$double_sche_reverce = Array( "l" , "e" );
	} else
	{	$double_girl_list_order = Array( 2 , 1 );
		$double_sche_list_order = Array( "l" , "e" );
		$double_sche_reverce = Array( "e" , "l" );
	}
	
}





#$day_sche_girl_count = Count( $print_sche_on );
$day_sche_girl_count = Count( $webData->sche_on );


# 女の子全体パート
$double_girl_data_part = "";
$all_girl_data_part = "";
$sche_girl_duplication = Array();
$one_girl_html = Array();
foreach ( $webData->sche_on as $oneid )
#foreach ( $print_sche_on as $oneid )
{	$gbdat = $webData->girl_data[ $oneid ];
	if ( isset( $webData->girl_data[ $oneid ] )  &&  !in_array( $oneid , $sche_girl_duplication ) )
	{	$gbdat = $webData->girl_data[ $oneid ];
		$sche_girl_duplication[] = $oneid;
	} else
	{		continue;
	}
	
	if ( isset( $webData->girl_full[ $oneid ] ) )
	{	$gcdat = $webData->girl_full[ $oneid ];
	}
	
	if ( !isset( $gbdat[ 'icon' ] ) )
	{	$gbdat[ 'icon' ] = Array();
	}
	
	
	$scdat = $webData->schedule[ $oneid ];
	$sctime = "";
	$girldat_today_sche_code = "3";
	$girldat_today_sche_value = "";
	
	if ( isset( $scdat[ 'time_undecided' ] )  &&  $scdat[ 'time_undecided' ] == "1" )
	{	$sctime = "未定";
		
	} else
	{	if ( $scdat[ 'st_h' ] == "77" )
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
	}
	
	$other_shop_id = 0;
	if ( isset( $scdat[ 'other_shop' ] ) )
	{	$other_shop_id = $scdat[ 'other_shop' ];
	}
	$if_other_shop_sche = "";
	if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] ) || isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 7 ] ) )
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
			,	"8" => ""	# "%%%--tag_start_a_sche--%%%"
			,	"9" => ""	# "%%%--tag_end_a--%%%"
			);
		}
		$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 7 ] );
		$girldat_today_sche_code = "2";
		if ( isset( $cmptd[ 9 ] ) )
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
			$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 9 ] );
			
		}
	} else
	{	$girldat_today_sche_code = "1";
		if ( isset( $cmptd[ 8 ] ) )
		{	
			$temp_repl_bfr = Array
			(	"0" => "%%%--today_sche_time--%%%"
			,	"1" => "%%%--girldat_prof_url--%%%"
			);
			$temp_repl_aft = Array
			(	"0" => $sctime		# "%%%--today_sche_time--%%%"
			,	"1" => "/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
			);
			$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 8 ] );
			
		}
		
	}
	
	
	$girl_if_blog_exists = "";
	if ( $gbdat[ 'blog_link' ] == "1"  &&  isset( $cmptd[ 5 ] ) )
	{	
		$girl_if_blog_exists = $cmptd[ 5 ];
	}
	
	
	# girl_discount_text
	$girl_discount_text = "";
	if ( isset( $cmptd[ 6 ] ) )
	{	if ( $gbdat[ 'discount_flag' ] == "1" )
		{	$temp_repl_bfr = Array
			(	 "0" => "%%%--girldat_discount_text--%%%"
			,	 "1" => "%%%--girldat_name--%%%"
			);
			$temp_repl_aft = Array
			(	 "0" => $gbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
			,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
			);
			$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 6 ] );
		}
	}
	
	
	$if_movie_link_icon = "";
	#if ( isset( $cmptd[ 10 ] )  &&  $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_link' ] )  &&  $gcdat[ 'movie_link' ] != "" )
	if ( isset( $cmptd[ 10 ] )  &&  $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_2022' ] )  &&  $gcdat[ 'movie_2022' ] != "" )
	{	
		$temp_repl_bfr = Array
		(	"0" => "%%%--movie_page_url--%%%"
		,	"1" => "%%%--movie_title--%%%"
		);
		$temp_repl_aft = Array
		(	"0" => $gcdat[ 'movie_2022' ]		# "%%%--movie_page_url--%%%"
		,	"1" => $gbdat[ 'moviemsg' ]		# "%%%--movie_title--%%%"
		);
		
		$if_movie_link_icon = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 10 ] );
		
	}
	
	$update_icon = "";
	if ( isset( $cmptd[ 11 ] ) )
	{	if ( in_array( $oneid , $update_cast ) )
		{	$update_icon = $cmptd[ 11 ];
		}
	}
	
	$main_photo = Array();
	for ( $fst = 1;  $fst <= 4;  $fst++ )
	{	$main_photo[ $fst ] = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg";
	}
	
	if ( Count( $gbdat[ 'photo_ary' ] ) == 1 )
	{	$main_photo[ 1 ] = "/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
		$main_photo[ 2 ] = "/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
	} else
	{	$fst = 0;
		foreach ( $gbdat[ 'photo_ary' ] as $onefn )
		{	$fst++;
			$main_photo[ $fst ] = "/photo/".$gbdat[ 'photo_key' ]."/".$onefn.".jpg";;
		}
	}
	
	$girl_if_non_smoking = "";
	if ( isset( $cmptd[ 13 ] )  &&  $gbdat[ 'smoking' ] == "2" )
	{	
		
		$girl_if_non_smoking = $cmptd[ 13 ];
		
	}
	
	# 性病検査日
	$if_hygiene_date = "";
	if ( isset( $cmptd[ 14 ] )  &&  Trim( $cmptd[ 14 ] ) != "" )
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
				$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 14 ] );
			}
			
		}
	}
	
	### 一括置換データ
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
	,	"10" => "%%%--girldat_sche_value--%%%"
	,	"11" => "%%%--girldat_catch_copy--%%%"
	,	"12" => "%%%--girldat_shop_comment--%%%"
	,	"13" => "%%%--girldat_girl_message--%%%"
	,	"14" => "%%%--girl_if_blog_exists--%%%"
	,	"15" => "%%%--girl_discount_text--%%%"
	,	"18" => "%%%--if_other_shop_sche--%%%"
	,	"21" => "%%%--girldat_today_sche_code--%%%"
	,	"22" => "%%%--girldat_today_sche_value--%%%"
	,	"28" => "%%%--if_movie_link_icon--%%%"
	,	"31" => "%%%--girl_update_icon--%%%"
	,	"33" => "%%%--girl_if_non_smoking--%%%"
#	,	"" => ""
	,	"40" => "%%%--if_hygiene_date--%%%"
	,	"51" => "%%%--girldat_photo_1--%%%"
	,	"52" => "%%%--girldat_photo_2--%%%"
	,	"53" => "%%%--girldat_photo_3--%%%"
	,	"54" => "%%%--girldat_photo_4--%%%"
	);
	$temp_repl_aft = Array
	(	 "0" => "/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
	,	 "1" => $gbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
	,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
	,	 "3" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 0 , 10 ) )		# "%%%--girldat_join_date_full--%%%"
	,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
	,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
	,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
	,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
	,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
	,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
	,	"10" => $sctime		# "%%%--girldat_sche_value--%%%"
	,	"11" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
	,	"12" => $gbdat[ 'comment' ]		# "%%%--girldat_shop_comment--%%%"
	,	"13" => $gbdat[ 'message' ]		# "%%%--girldat_girl_message--%%%"
	,	"14" => $girl_if_blog_exists		# "%%%--girl_if_blog_exists--%%%"
	,	"15" => $girl_discount_text		# "%%%--girl_discount_text--%%%"
	,	"18" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
	,	"21" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
	,	"22" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
	,	"28" => $if_movie_link_icon		# "%%%--if_movie_link_icon--%%%"
	,	"31" => $update_icon		# "%%%--girl_update_icon--%%%"
	,	"33" => $girl_if_non_smoking		# "%%%--girl_if_non_smoking--%%%"

	,	"40" => $if_hygiene_date
	,	"51" => $main_photo[ 1 ]		# "%%%--girldat_photo_1--%%%"
	,	"52" => $main_photo[ 2 ]		# "%%%--girldat_photo_2--%%%"
	,	"53" => $main_photo[ 3 ]		# "%%%--girldat_photo_3--%%%"
	,	"54" => $main_photo[ 4 ]		# "%%%--girldat_photo_4--%%%"
	);
	
	#$ContentsMainPart .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
	$girl_part_temp1 = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
	
	
	# girl_if_newface
	if ( in_array( $gbdat[ 'girl_id' ] , $webData->newface ) )
	{	$girl_if_newface = Str_Replace
			(	Array( "%%%--girldat_join_date_short--%%%" )
			,	Array( Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 5 , 5 ) ) )
			,	$cmptd[ 2 ]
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
			
			$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 3 ] );
			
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
			,	$cmptd[ 3 ]
			)
		);
	}
	*/
	
	
	if ( Count( $webData->sorg ) > 0 )
	{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
		
	}
	### 条件別/動的テンプレートの置換
	$dtemp_repl_bfr = Array
	(	 "0" => "%%%--girl_if_newface--%%%"
	,	 "1" => "%%%--girl_type_icon_list--%%%"
	);
	$dtemp_repl_aft = Array
	(	 "0" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
	,	 "1" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
	);
	
#	$all_girl_data_part .= Str_Replace( $dtemp_repl_bfr , $dtemp_repl_aft , $girl_part_temp1 );
	$one_girl_html[ $oneid ] = Str_Replace( $dtemp_repl_bfr , $dtemp_repl_aft , $girl_part_temp1 );
	
}

$all_girl_data_part = "";
foreach ( $print_sche_on as $oneid )
{	if ( isset( $one_girl_html[ $oneid ] ) )
	{	
		$all_girl_data_part .= $one_girl_html[ $oneid ];
		
	}
	
}


$double_print_all_part = "";
if ( isset( $cmptd[ 12 ] ) )
{
	foreach ( $double_girl_list_order as $key => $num )
	{	$sche_key = $double_sche_list_order[ $key ];
		$reverce_key = $double_sche_reverce[ $key ];
		$girl_list_part = "";
		
		foreach ( $scheEL[ $num ] as $oneid )
		{	if ( isset( $one_girl_html[ $oneid ] ) )
			{	$girl_list_part .= $one_girl_html[ $oneid ];
			}
		}
		
		$temp_repl_bfr = Array
		(	 "0" => "%%%--girl_list_part--%%%"
		,	 "1" => "%%%--target_time_code--%%%"
		,	 "2" => "%%%--another_time_code--%%%"
		,	"10" => "%%%--selected_day--%%%"
		,	"11" => "%%%--selected_month--%%%"
		,	"12" => "%%%--selected_weekday--%%%"
		,	"14" => "%%%--date_pager_part--%%%"
		,	"15" => "%%%--day_sche_girl_count--%%%"
		,	"16" => "%%%--call_sche_girl_count--%%%"
		,	"17" => "%%%--call_sche_time_code--%%%"
		,	"18" => "%%%--call_sche_time_name--%%%"
		,	"19" => "%%%--selected_date_idx--%%%"
		);
		$temp_repl_aft = Array
		(	 "0" => $girl_list_part		# "%%%--girl_list_part--%%%"
		,	 "1" => $sche_key		# "%%%--target_sche_code--%%%"
		,	 "2" => $reverce_key		# "%%%--another_sche_code--%%%"
		,	"10" => (int)SubStr( $this_week[ $cdkey ][ 0 ] , 8 , 2 )
		,	"11" => (int)SubStr( $this_week[ $cdkey ][ 0 ] , 5 , 2 )
		,	"12" => $weekday_arr[ $this_week[ $cdkey ][ 1 ] ]
		,	"14" => $date_pager_part
		,	"15" => $day_sche_girl_count	# "%%%--day_sche_girl_count--%%%"
		,	"16" => Count( $scheEL[ $num ] )		# "%%%--call_sche_girl_count--%%%"
		,	"17" => $call_sche_time_code		# "%%%--call_sche_time_code--%%%"
		,	"18" => $call_sche_time_name		# "%%%--call_sche_time_name--%%%"
		,	"19" => $cdkey		# "%%%--selected_date_idx--%%%"
		);
		$double_print_all_part .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 12 ] );
		
	}
}


$mainpart_repl_bfr = Array
(	 "0" => "%%%--selected_day--%%%"
,	 "1" => "%%%--selected_month--%%%"
,	 "2" => "%%%--selected_weekday--%%%"
,	 "3" => "%%%--all_girl_data_part--%%%"
,	 "4" => "%%%--date_pager_part--%%%"
,	 "5" => "%%%--day_sche_girl_count--%%%"
,	 "6" => "%%%--call_sche_girl_count--%%%"
,	 "7" => "%%%--call_sche_time_code--%%%"
,	 "8" => "%%%--call_sche_time_name--%%%"
,	 "9" => "%%%--selected_date_idx--%%%"
,	"10" => "%%%--double_schedule_print--%%%"
);
$mainpart_repl_aft = Array
(	 "0" => (int)SubStr( $this_week[ $cdkey ][ 0 ] , 8 , 2 )
,	 "1" => (int)SubStr( $this_week[ $cdkey ][ 0 ] , 5 , 2 )
,	 "2" => $weekday_arr[ $this_week[ $cdkey ][ 1 ] ]
,	 "3" => $all_girl_data_part
,	 "4" => $date_pager_part
,	 "5" => $day_sche_girl_count	# "%%%--day_sche_girl_count--%%%"
,	 "6" => Count( $print_sche_on )		# "%%%--call_sche_girl_count--%%%"
,	 "7" => $call_sche_time_code		# "%%%--call_sche_time_code--%%%"
,	 "8" => $call_sche_time_name		# "%%%--call_sche_time_name--%%%"
,	 "9" => $cdkey		# "%%%--selected_date_idx--%%%"
,	"10" => $double_print_all_part		# "%%%--double_schedule_print--%%%"
);

$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );



######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/_dtf/templete.php" );
?>
