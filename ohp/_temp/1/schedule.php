<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 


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

# 有効キャスト
$webData->getGirlBasicOrder();

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] );

## 出勤
$this_week = $webData->getScheDateArray();

# 祝日判定
$holidays = get_holidays_this_month
(	SubStr( $this_week[ 0 ][ 0 ] , 0 , 4 )
,	SubStr( $this_week[ 0 ][ 0 ] , 5 , 2 )
,	SubStr( $this_week[ 0 ][ 0 ] , 8 , 2 )
,	SubStr( $this_week[ 6 ][ 0 ] , 0 , 4 )
,	SubStr( $this_week[ 6 ][ 0 ] , 5 , 2 )
,	SubStr( $this_week[ 6 ][ 0 ] , 8 , 2 )
);

# 早番遅番切替
$separate_time = 17;

if ( $shop_data[ 'time_c' ] == 0  ||  $shop_data[ 'time_c' ] == 24  ||  ( $shop_data[ 'time_c' ] != 0  &&  $shop_data[ 'time_c' ] < $shop_data[ 'time_o' ] ) )
{	
	$sche_time_list = Array
	(	Array( "e" , "early" , "早番" , "OPEN～".$separate_time.":00" )
	,	Array( "l" , "late"  , "遅番" , $separate_time.":00～24:00" )
	);
} else
{	
	$sche_time_list = Array
	(	Array( "e" , "early" , "早番" , "OPEN～".$separate_time.":00" )
	,	Array( "l" , "late"  , "遅番" , $separate_time.":00～".$shop_data[ 'time_c' ].":00" )
	);
}

if ( (int)Date( 'H' ) < 17 )
{	$if_early_active = " active"; # %%%--if_early_active--%%%
	$if_late_active = ""; # %%%--if_late_active--%%%
	$start_active_time = "early";
} else
{	$if_early_active = ""; # %%%--if_early_active--%%%
	$if_late_active = " active"; # %%%--if_late_active--%%%
	$start_active_time = "late";
}
		
		$add_gid = Array();
		
		$tmp_fixed_d = Array();		# 日ごと用
		$tmp_fixed_g = Array();		# キャストごと用
		$tmp_fixed_t = Array();		# 割り込み用
		# 固定シフトを確認
		$clm = "*";
		$where = "shop_id = ".$shop_id."  AND  weekday != 9  AND  EFFECTIVE_FLAG = 1";
		$ext = " ORDER BY st_h ASC , st_m ASC , ed_h ASC , ed_m ASC";
		$rtn = $mysql->select( $clm , "ScheduleFixed" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$timecode = Str_Pad( $data[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_Pad( $data[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
			$tmp_fixed_d[ $data[ 'weekday' ] ][ $data[ 'girl_id' ] ] = $data;
			$tmp_fixed_g[ $data[ 'girl_id' ] ][ $data[ 'weekday' ] ] = $data;
			$tmp_fixed_t[ $data[ 'weekday' ] ][ $timecode ][ $data[ 'girl_id' ] ] = $data;
			if ( !in_array( $data[ 'girl_id' ] , $add_gid ) )
			{	$add_gid[] = $data[ 'girl_id' ];
			}
		}
		
		$sche_data_d = Array();
		$sche_data_g = Array();
		$sche_data_t = Array();
		$ng_list = Array();
		# 出勤登録を検索
		$clm = "*";
		$where = "shop_id = ".$shop_id;
		$where .= "  AND  sche_date >= ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
		$where .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $this_week[ 6 ][ 0 ] );
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		$ext = " ORDER BY st_h ASC , st_m ASC , ed_h ASC , ed_m ASC";
		$rtn = $mysql->select( $clm , "ScheduleRegist" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$timecode = Str_Pad( $data[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_Pad( $data[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
			if ( $data[ 'off_flag' ] == "1" )
			{	$ng_list[ $data[ 'sche_date' ] ][ $data[ 'girl_id' ] ] = "yes";
			} else
			{	$sche_data_d[ $data[ 'sche_date' ] ][ $data[ 'girl_id' ] ] = $data;
				$sche_data_g[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = $data;
				$sche_data_t[ $data[ 'sche_date' ] ][ $timecode ][ $data[ 'girl_id' ] ] = $data;
				if ( !in_array( $data[ 'girl_id' ] , $add_gid ) )
				{	$add_gid[] = $data[ 'girl_id' ];
				}
			}
		}
		
		$g_priority = Array();
		$rtn = $mysql->select( "girl_id,gauge_v1" , "GirlDataBasic" , "girl_id in (".implode( "," , $add_gid ).")" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	
			if ( is_numeric( $data[ 'gauge_v1' ] )  &&  (int)$data[ 'gauge_v1' ] <= 5  &&  (int)$data[ 'gauge_v1' ] > 0 )
			{	$g_priority[ $data[ 'girl_id' ] ] = (int)$data[ 'gauge_v1' ];
			} else
			{	$g_priority[ $data[ 'girl_id' ] ] = 1;
			}
			
		}
		
		$nowtime = Date( "Hi" );
		#echo $nowtime."<br>\n";
		if ( $shop_data[ 'time_o' ] == 77 )
		{	$shop_data[ 'time_o' ] = $shop_data[ 'time_s' ];
		}
		$st_time_list = Array();
		for ( $i = $shop_data[ 'time_o' ];  $i < 24;  $i++ )
		{	$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00";
			$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."30";
		}
		if ( $shop_data[ 'time_c' ] < $shop_data[ 'time_o' ] )
		{	for ( $i = 0;  $i < $shop_data[ 'time_c' ];  $i++ )
			{	$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00";
				$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."30";
			}
			$end_time_max = 24 + $shop_data[ 'time_c' ];
		} else
		{	$end_time_max = 24;
		}
		
		$sche_data_day = Array();
		$sc_e_gid = Array();
		$sc_l_gid = Array();
		
		# 週間表示用
		foreach ( $this_week as $key => $oneday )
		{	
			if ( $key == 0 )
			{	$oatoga_hyuigo = Array();
			}
			#echo " [".$oneday[ 0 ]."(".$oneday[ 1 ].") ]<br>\n";
			foreach ( $st_time_list as $timecode )
			{
				if ( isset( $sche_data_t[ $oneday[ 0 ] ][ $timecode ] )  ||  isset( $tmp_fixed_t[ $oneday[ 1 ] ][ $timecode ] ) )
				{	
					$tmp_list_a = Array();
					$tmp_list_e = Array();
					$tmp_list_l = Array();
					
					if ( isset( $sche_data_t[ $oneday[ 0 ] ][ $timecode ] ) )
					{	foreach ( $sche_data_t[ $oneday[ 0 ] ][ $timecode ] as $gid => $schedule )
						{	$endtime = Str_Pad( $schedule[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_Pad( $schedule[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
							$endtime_chk = (int)$endtime;
							if ( $endtime_chk < ((int)$shop_data[ 'time_o' ] * 100) )
							{	$endtime_chk += 2400;
							}
							
							if ( !isset( $g_priority[ $gid ] ) )
							{	$g_priority[ $gid ] = 1;
							}
							
							#echo "(".$oneday[ 0 ].")".$timecode."～".$endtime."<br>\n";
							#if ( $key != 0  ||  (int)$endtime == 0  ||  (int)$nowtime < (int)$endtime )
							if ( $key != 0  ||  $endtime_chk <= $end_time_max  ||  (int)$nowtime < $endtime_chk )
							{	###$sche_data_day[ $oneday[ 0 ] ][] = $schedule;
								if ( !isset( $tmp_list_a[ $g_priority[ $gid ] ] ) )
								{	$tmp_list_a[ $g_priority[ $gid ] ] = Array();
								}
								$tmp_list_a[ $g_priority[ $gid ] ][] = $schedule;
							} else
							{	$oatoga_hyuigo[] = $schedule;
							}
							
							if ( $schedule[ 'st_h' ] < $separate_time )
							{	###$sc_e_gid[ $oneday[ 0 ] ][] = $gid;
								if ( !isset( $tmp_list_e[ $g_priority[ $gid ] ] ) )
								{	$tmp_list_e[ $g_priority[ $gid ] ] = Array();
								}
								$tmp_list_e[ $g_priority[ $gid ] ][] = $gid;
							}
							if ( $schedule[ 'ed_h' ] == 0  ||  $schedule[ 'ed_h' ] > $separate_time )
							{	###$sc_l_gid[ $oneday[ 0 ] ][] = $gid;
								if ( !isset( $tmp_list_l[ $g_priority[ $gid ] ] ) )
								{	$tmp_list_l[ $g_priority[ $gid ] ] = Array();
								}
								$tmp_list_l[ $g_priority[ $gid ] ][] = $gid;
							}
						}
					}
					#echo "tmp_fixed_t[".$oneday[ 1 ]."][".$timecode."]<br>\n";
					if ( isset( $tmp_fixed_t[ $oneday[ 1 ] ][ $timecode ] ) )
					{	foreach ( $tmp_fixed_t[ $oneday[ 1 ] ][ $timecode ] as $gid => $schedule )
						{	$endtime = Str_Pad( $schedule[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_Pad( $schedule[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
							$endtime_chk = (int)$endtime;
							if ( $endtime_chk < ((int)$shop_data[ 'time_o' ] * 100) )
							{	$endtime_chk += 2400;
							}
							
							if ( !isset( $g_priority[ $gid ] ) )
							{	$g_priority[ $gid ] = 1;
							}
							
							#echo "[".$oneday[ 0 ]."]".$timecode."～".$endtime."<br>\n";
							#if (  $key != 0  ||  !isset( $ng_list[ $oneday[ 0 ] ][ $gid ] )  &&  ( (int)$endtime == 0  ||  (int)$nowtime < (int)$endtime ) )
							if (  !isset( $ng_list[ $oneday[ 0 ] ][ $gid ] )  &&  ( $key != 0  ||  $endtime_chk <= $end_time_max  ||  (int)$nowtime < $endtime_chk ) )
							{	###$sche_data_day[ $oneday[ 0 ] ][] = $schedule;
								if ( !isset( $tmp_list_a[ $g_priority[ $gid ] ] ) )
								{	$tmp_list_a[ $g_priority[ $gid ] ] = Array();
								}
								$tmp_list_a[ $g_priority[ $gid ] ][] = $schedule;
							} else if ( !isset( $ng_list[ $oneday[ 0 ] ][ $gid ] ) )
							{	$oatoga_hyuigo[] = $schedule;
							}
							
							if ( !isset( $ng_list[ $oneday[ 0 ] ][ $gid ] ) )
							{	if ( $schedule[ 'st_h' ] < $separate_time )
								{	###$sc_e_gid[ $oneday[ 0 ] ][] = $gid;
									if ( !isset( $tmp_list_e[ $g_priority[ $gid ] ] ) )
									{	$tmp_list_e[ $g_priority[ $gid ] ] = Array();
									}
									$tmp_list_e[ $g_priority[ $gid ] ][] = $gid;
								}
								if ( $schedule[ 'ed_h' ] == 0  ||  $schedule[ 'ed_h' ] > $separate_time )
								{	###$sc_l_gid[ $oneday[ 0 ] ][] = $gid;
									if ( !isset( $tmp_list_l[ $g_priority[ $gid ] ] ) )
									{	$tmp_list_l[ $g_priority[ $gid ] ] = Array();
									}
									$tmp_list_k[ $g_priority[ $gid ] ][] = $gid;
								}
							}
						}
					}
					
					for ( $i = 1;  $i <= 6;  $i++ )
					{	if ( isset( $tmp_list_a[ $i ] )  &&  Count( $tmp_list_a[ $i ] ) > 0 )
						{	foreach ( $tmp_list_a[ $i ] as $sdat )
							{	$sche_data_day[ $oneday[ 0 ] ][] = $sdat;
							}
						}
						
						if ( isset( $tmp_list_e[ $i ] )  &&  Count( $tmp_list_e[ $i ] ) > 0 )
						{	foreach ( $tmp_list_e[ $i ] as $gid )
							{	$sc_e_gid[ $oneday[ 0 ] ][] = $gid;
							}
						}
						
						if ( isset( $tmp_list_l[ $i ] )  &&  Count( $tmp_list_l[ $i ] ) > 0 )
						{	foreach ( $tmp_list_l[ $i ] as $gid )
							{	$sc_l_gid[ $oneday[ 0 ] ][] = $gid;
							}
						}
					}
					
					unset( $tmp_list_a );
					unset( $tmp_list_e );
					unset( $tmp_list_l );
					
				}
			}
			
			if ( $key == 0  &&  Count( $oatoga_hyuigo ) > 0 )
			{	foreach ( $oatoga_hyuigo as $schedule )
				{	$sche_data_day[ $oneday[ 0 ] ][] = $schedule;
				#	if ( $schedule[ 'st_h' ] < $separate_time )
				#	{	$sc_e_gid[ $oneday[ 0 ] ][] = $gid;
				#	}
				#	if ( $schedule[ 'ed_h' ] > $separate_time )
				#	{	$sc_l_gid[ $oneday[ 0 ] ][] = $gid;
				#	}
				}
				unset( $oatoga_hyuigo );
			}
		}
		
		


#var_dump( $sche_data_t );
#echo "\n<hr>\n";
#var_dump( $sche_data_day );
#echo "\n<hr>\n";
#var_dump( $tmp_fixed_t );
$allstar = $webData->girl_order;

$perpage = 20;

$page_cnt = (int)( Count( $allstar ) / $perpage );
if ( ( Count( $allstar ) % $perpage ) != 0 )
{	$page_cnt++;
}

if ( isset( $_REQUEST[ 'page' ] )  &&  (int)$_REQUEST[ 'page' ] > $page_cnt )
{	$offset = 0;
	$start_id = ( Count( $allstar ) - 1 );
} else if ( isset( $_REQUEST[ 'page' ] )  &&  (int)$_REQUEST[ 'page' ] > 0 )
{	$offset = $_REQUEST[ 'page' ] - 1;
	$start_id = ( $perpage*$offset );
} else
{	$offset = 0;
	$start_id = 0;
}
#if ( isset( $_REQUEST[ 'page' ] )  &&  (int)$_REQUEST[ 'page' ] > 0 )
#{	$offset = $_REQUEST[ 'page' ] - 1;
#} else
#{	$offset = 0;
#}
$weekly_idli = Array();
#for ( $i = ( $perpage*$offset );  $i < ( $perpage*$offset + $perpage );  $i++ )
for ( $i = $start_id;  $i < ( $start_id + $perpage );  $i++ )
{	if ( isset( $allstar[ $i ] ) )
	{	$weekly_idli[] = $allstar[ $i ];
		if ( !in_array( $allstar[ $i ] , $add_gid ) )
		{	$add_gid[] = $allstar[ $i ];
		}
	}
}
	$webData->addGirlListSimple( $add_gid );



# cast詳細データ取得
$webData->getGirlDataList();

$webData->addFullFromIdLi( $webData->girl_list );
$webData->girlFullDataConvert( Array( "TypeIconV2" ) );

$webData->girlMovieLinkMake( $webData->girl_list );

$webData->getShopOriginalSelect();

# 性病検査日用
$day30bfr = (int)Date( "Ymd" , mktime( 0,0,0, Date( "m" ) , ( Date( "d" ) - 30 ) , Date("Y") ) );


##########
# デザインメイン部分作成

# タイマー
include( "/drd/_temp/_logic/ohp_timer_logic.php" );
# $timer_temp
# $timer_html

$cmptd = $pdhtml[ $htmlFreePageCode ];



# $schedule_part
$schedule_day_repeats = "";
$schedule_day_time_repeats = "";
$schedule_day_e_repeats = "";
$schedule_day_l_repeats = "";
$schedule_btn_repeats = "";
foreach ( $this_week as $key => $oneday )
{	
	if ( $key == 0 )
	{	$schedule_date_md = "本日";
		$default_active = "active";
		$default_display = "block";
		if ( $if_early_active == "" )
		{	$default_disp_e = "none";
			$default_disp_l = "block";
		} else
		{	$default_disp_e = "block";
			$default_disp_l = "none";
		}
	} else
	{	$schedule_date_md = SubStr( Str_Replace( "-" , "/" , $oneday[ 0 ] ) , 5 , 5 );
		$default_active = "passive";
		$default_display = "none";
			$default_disp_e = "none";
			$default_disp_l = "none";
	}
	
	$schedule_date_m = SubStr( Str_Replace( "-" , "" , $oneday[ 0 ] ) , 4 , 2 );
	$schedule_date_d = SubStr( Str_Replace( "-" , "" , $oneday[ 0 ] ) , 6 , 2 );
	$schedule_date_w = $weekday_arr[ $oneday[ 1 ] ];
	$schedule_order = ( $key + 1 );
	
	if ( isset( $holidays[ $oneday[ 0 ] ] ) )
	{	$schedule_w_color = "holiday";
	} else if ( $oneday[ 1 ] == "0" )
	{	$schedule_w_color = "holiday";
	} else if ( $oneday[ 1 ] == "6" )
	{	$schedule_w_color = "saturday";
	} else
	{	$schedule_w_color = "weekday";
	}
	
	$temp_repl_bfr = Array
	(	"1" => "%%%--schedule_date_md--%%%"
	,	"2" => "%%%--schedule_date_m--%%%"
	,	"3" => "%%%--schedule_date_d--%%%"
	,	"4" => "%%%--schedule_date_w--%%%"
	,	"5" => "%%%--schedule_w_color--%%%"
	,	"6" => "%%%--schedule_btn_order--%%%"
	,	"7" => "%%%--default_active--%%%"
	);
	$temp_repl_aft = Array
	(	"1" => $schedule_date_md		# "%%%--schedule_date_md--%%%"
	,	"2" => $schedule_date_m		# "%%%--schedule_date_m--%%%"
	,	"3" => $schedule_date_d		# "%%%--schedule_date_d--%%%"
	,	"4" => $schedule_date_w		# "%%%--schedule_date_w--%%%"
	,	"5" => $schedule_w_color		# "%%%--schedule_w_color--%%%"
	,	"6" => $schedule_order		# "%%%--schedule_btn_order--%%%"
	,	"7" => $default_active		# "%%%--default_active--%%%"
	);
	$schedule_btn_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 2 ] );
	
	
	$schedule_girl_repeats = "";
	$sche_girl_e_repeats = "";
	$sche_girl_l_repeats = "";
	if ( isset( $sche_data_day[ $oneday[ 0 ] ] )  &&  Count( $sche_data_day[ $oneday[ 0 ] ] ) > 0 )
	{	
		foreach ( $sche_data_day[ $oneday[ 0 ] ] as $scdat )
		{	$oneid = $scdat[ 'girl_id' ];
			if ( isset( $webData->girl_data[ $oneid ] ) )
			{	$gbdat = $webData->girl_data[ $oneid ];
				if ( isset( $webData->girl_full[ $oneid ] ) )
				{	$gcdat = $webData->girl_full[ $oneid ];
				} else
				{	$gcdat = Array();
				}
				
				$sctime = "";
				if ( isset( $scdat[ 'time_undecided' ] )  &&  $scdat[ 'time_undecided' ] == "1" )
				{	$sctime = "未定";
				} else
				{	if ( $scdat[ 'st_h' ] == 77 )
					{	$sctime .= "日の出";
					} else
					{	$sctime .= Str_pad( $scdat[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
					}
					$sctime .= "～";
					if ( $scdat[ 'ed_h' ] == 88  ||  in_array( $scdat[ 'ed_h' ] , Array(1,2,3,4,5) )  ||  ( $scdat[ 'ed_h' ] == 0  &&  $shop_data[ 'time_c' ] != 0  &&  $shop_data[ 'time_c' ] != 24 ) )
					{	$sctime .= "LAST";
					} else if ( $scdat[ 'ed_h' ] == 0 )
					{	$sctime .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
					} else
					{	$sctime .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
					}
				}
				
				$girl_if_diary = "";
				if ( $gbdat[ 'blog_link' ] == "1" )
				{	
					$diary_page_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/".$gbdat[ 'photo_key' ]."/";
					
					$temp_repl_bfr = Array
					(	 "0" => "%%%--girldat_name--%%%"
					,	 "1" => "%%%--girldat_blog_mb--%%%"
					,	 "2" => "%%%--girldat_blog_pc--%%%"
					,	 "3" => "%%%--girldat_blog_sp--%%%"
					,	"11" => "%%%--diary_page_url--%%%"
					);
					$temp_repl_aft = Array
					(	 "0" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
					,	 "1" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_mb' ] )		# "%%%--girldat_blog_mb--%%%"
					,	 "2" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_pc' ] )		# "%%%--girldat_blog_pc--%%%"
					,	 "3" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_sp' ] )		# "%%%--girldat_blog_sp--%%%"
					,	"11" => $diary_page_url		# "%%%--diary_page_url--%%%"
					);
					$girl_if_diary = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 5 ] );
				}
				
				
				$girl_if_movie = "";
				if ( $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_link' ] )  &&  $gcdat[ 'movie_link' ] != "" )
				{	
					$temp_repl_bfr = Array
					(	"0" => "%%%--movie_page_url--%%%"
					,	"1" => "%%%--movie_title--%%%"
					);
					$temp_repl_aft = Array
					(	"0" => $gcdat[ 'movie_link' ]		# "%%%--movie_page_url--%%%"
					,	"1" => $gbdat[ 'moviemsg' ]		# "%%%--movie_title--%%%"
					);
					#$if_movie_link_icon = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[  ] );
					
					$girl_if_movie = $cmptd[ 6 ];
				}
				
				
				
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
					$girl_if_newface = Str_Replace( $newface_repl_bfr , $newface_repl_aft , $cmptd[ 7 ] );
				}
				
				# girl_type_icon_list
				$girl_type_icon_list = "";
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
						if ( isset( $cmptd[ 8 ] ) )
						{	$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 8 ] );
						}
						if ( $ic == $shop_data[ 'g_type_cnt' ] )
						{		break 1;
						}
					}
				}
				
				$customer_review_count = 0;
				$review_count = 0;
				if ( isset( $gbdat[ 'customer_comment' ] )  &&  Trim( $gbdat[ 'customer_comment' ] ) != "" )
				{	$repl_customer = Str_Replace( "\r" , "" , $gbdat[ 'customer_comment' ] );
					$cc_list = explode( "\n\n" , $repl_customer );
					$customer_review_count += Count( $cc_list );
				}
				if ( isset( $gbdat[ 'customer_extra' ] )  &&  Trim( $gbdat[ 'customer_extra' ] ) != "" )
				{	$repl_customer = Str_Replace( "\r" , "" , $gbdat[ 'customer_extra' ] );
					$cc_list = explode( "\n\n" , $repl_customer );
					$customer_review_count += Count( $cc_list );
				}
				if ( isset( $gbdat[ 'customer_add' ] )  &&  Trim( $gbdat[ 'customer_add' ] ) != "" )
				{	$repl_customer = Str_Replace( "\r" , "" , $gbdat[ 'customer_add' ] );
					$cc_list = explode( "\n\n" , $repl_customer );
					$customer_review_count += Count( $cc_list );
				}
				
				$girl_review_count = "";
				if ( $customer_review_count == 0 )
				{	if ( isset( $cmptd[ 17 ] ) )
					{	$girl_review_count = $cmptd[ 17 ];
					}
				} else
				{	if ( isset( $cmptd[ 16 ] ) )
					{	$girl_review_count = Str_Replace( "%%%--customer_review_count--%%%" , $customer_review_count , $cmptd[ 16 ] );
					}
				}
				
				
				$main_photo = Array();
				for ( $fst = 1;  $fst <= 2;  $fst++ )
				{	$main_photo[ $fst ] = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg";
				}
				
				if ( Count( $gbdat[ 'photo_ary' ] ) == 1 )
				{	$main_photo[ 1 ] = "/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
					$main_photo[ 2 ] = "/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
				} else if ( Count( $gbdat[ 'photo_ary' ] ) > 1 )
				{	$fst = 0;
					foreach ( $gbdat[ 'photo_ary' ] as $onefn )
					{	$fst++;
						$main_photo[ $fst ] = "/photo/".$gbdat[ 'photo_key' ]."/".$onefn.".jpg";;
					}
				}
				
				# 性病検査日
				$if_hygiene_date = "";
				if ( isset( $cmptd[ 18 ] )  &&  Trim( $cmptd[ 18 ] ) != "" )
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
							$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 18 ] );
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
				,	"25" => "%%%--girl_today_sche_time--%%%"
				,	"26" => "%%%--girl_if_diary--%%%"
				,	"27" => "%%%--girl_if_movie--%%%"
				,	"28" => "%%%--girl_if_newface--%%%"
				,	"29" => "%%%--girl_type_icon_list--%%%"
				,	"31" => "%%%--girldat_photo_1--%%%"
				,	"32" => "%%%--girldat_photo_2--%%%"
				,	"40" => "%%%--if_hygiene_date--%%%"
				,	"41" => "%%%--girldat_review_count--%%%"
				);
				
				$onegirl_repl_aft = Array
				(	"11" => "/profile/".$gbdat[ 'photo_key' ]."/"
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
				,	"26" => $girl_if_diary
				,	"27" => $girl_if_movie
				,	"28" => $girl_if_newface
				,	"29" => $girl_type_icon_list
				,	"31" => $main_photo[ 1 ]
				,	"32" => $main_photo[ 2 ]
				,	"40" => $if_hygiene_date
				,	"41" => $girl_review_count
				);
				
				$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 4 ] );
				
				if ( Count( $webData->sorg ) > 0 )
				{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
				}
				$schedule_girl_repeats .= $girl_part_temp1;
				
				if ( isset( $sc_e_gid[ $oneday[ 0 ] ] )  &&  in_array( $oneid , $sc_e_gid[ $oneday[ 0 ] ] ) )
				{	$sche_girl_e_repeats .= $girl_part_temp1;
				}
				if ( isset( $sc_l_gid[ $oneday[ 0 ] ] )  &&  in_array( $oneid , $sc_l_gid[ $oneday[ 0 ] ] ) )
				{	$sche_girl_l_repeats .= $girl_part_temp1;
				}
				
				
			}
		}
		
		
	}
	
	
	$temp_repl_bfr = Array
	(	"0" => "%%%--schedule_girl_repeats--%%%"
	,	"1" => "%%%--schedule_date_md--%%%"
	,	"2" => "%%%--schedule_date_m--%%%"
	,	"3" => "%%%--schedule_date_d--%%%"
	,	"4" => "%%%--schedule_date_w--%%%"
	,	"5" => "%%%--schedule_w_color--%%%"
	,	"6" => "%%%--schedule_tab_order--%%%"
	,	"7" => "%%%--default_display--%%%"
	);
	$temp_repl_aft = Array
	(	"0" => $schedule_girl_repeats		# "%%%--schedule_girl_repeats--%%%"
	,	"1" => $schedule_date_md		# "%%%--schedule_date_md--%%%"
	,	"2" => $schedule_date_m		# "%%%--schedule_date_m--%%%"
	,	"3" => $schedule_date_d		# "%%%--schedule_date_d--%%%"
	,	"4" => $schedule_date_w		# "%%%--schedule_date_w--%%%"
	,	"5" => $schedule_w_color		# "%%%--schedule_w_color--%%%"
	,	"6" => $schedule_order		# "%%%--schedule_tab_order--%%%"
	,	"7" => $default_display		# "%%%--default_display--%%%"
	);
	$schedule_day_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 3 ] );
	
	
	# 早遅切替用
	$temp_repl_bfr[ "19" ] = "%%%--default_disp_time--%%%";
	$temp_repl_bfr[ "20" ] = "%%%--sche_time_code--%%%";
	$temp_repl_bfr[ "21" ] = "%%%--sche_time_name--%%%";
	$temp_repl_bfr[ "22" ] = "%%%--sche_time_word--%%%";
	$temp_repl_bfr[ "23" ] = "%%%--sche_time_time--%%%";
	$temp_repl_bfr[ "30" ] = "%%%--sche_rev_code--%%%";
	$temp_repl_bfr[ "31" ] = "%%%--sche_rev_name--%%%";
	$temp_repl_bfr[ "32" ] = "%%%--sche_rev_word--%%%";
	$temp_repl_bfr[ "33" ] = "%%%--sche_rev_time--%%%";
	
	# 早番用
	$temp_repl_aft[ "0" ] = $sche_girl_e_repeats;
	$temp_repl_aft[ "19" ] = $default_disp_e;
	$temp_repl_aft[ "20" ] = $sche_time_list[ 0 ][ 0 ];
	$temp_repl_aft[ "21" ] = $sche_time_list[ 0 ][ 1 ];
	$temp_repl_aft[ "22" ] = $sche_time_list[ 0 ][ 2 ];
	$temp_repl_aft[ "23" ] = $sche_time_list[ 0 ][ 3 ];
	$temp_repl_aft[ "30" ] = $sche_time_list[ 1 ][ 0 ];
	$temp_repl_aft[ "31" ] = $sche_time_list[ 1 ][ 1 ];
	$temp_repl_aft[ "32" ] = $sche_time_list[ 1 ][ 2 ];
	$temp_repl_aft[ "33" ] = $sche_time_list[ 1 ][ 3 ];
	if ( isset( $cmptd[ 15 ] ) )
	{	$schedule_day_e_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 15 ] );
		$schedule_day_time_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 15 ] );
	}
	
	# 遅番用
	$temp_repl_aft[ "0" ] = $sche_girl_l_repeats;
	$temp_repl_aft[ "19" ] = $default_disp_l;
	$temp_repl_aft[ "20" ] = $sche_time_list[ 1 ][ 0 ];
	$temp_repl_aft[ "21" ] = $sche_time_list[ 1 ][ 1 ];
	$temp_repl_aft[ "22" ] = $sche_time_list[ 1 ][ 2 ];
	$temp_repl_aft[ "23" ] = $sche_time_list[ 1 ][ 3 ];
	$temp_repl_aft[ "30" ] = $sche_time_list[ 0 ][ 0 ];
	$temp_repl_aft[ "31" ] = $sche_time_list[ 0 ][ 1 ];
	$temp_repl_aft[ "32" ] = $sche_time_list[ 0 ][ 2 ];
	$temp_repl_aft[ "33" ] = $sche_time_list[ 0 ][ 3 ];
	if ( isset( $cmptd[ 15 ] ) )
	{	$schedule_day_l_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 15 ] );
		$schedule_day_time_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 15 ] );
	}
	
	unset( $temp_repl_bfr );
	unset( $temp_repl_aft );
	
}
if ( !isset( $_REQUEST[ 'view_weekly' ] ) )
{	$default_display = "block";
} else
{	$default_display = "none";
}
$daily_repl_bfr = Array
(	 "1" => "%%%--schedule_btn_repeats--%%%"
,	 "2" => "%%%--schedule_day_repeats--%%%"
,	 "3" => "%%%--default_display--%%%"
,	 "7" => "%%%--schedule_day_time_repeats--%%%"
,	"11" => "%%%--if_early_active--%%%"
,	"12" => "%%%--if_late_active--%%%"
);
$daily_repl_aft = Array
(	 "1" => $schedule_btn_repeats		# "%%%--schedule_btn_repeats--%%%"
,	 "2" => $schedule_day_repeats		# "%%%--schedule_day_repeats--%%%"
,	 "3" => $default_display		# "%%%--default_display--%%%"
#,	 "7" => $schedule_day_e_repeats.$schedule_day_l_repeats		# "%%%--schedule_day_time_repeats--%%%"
,	 "7" => $schedule_day_time_repeats		# "%%%--schedule_day_time_repeats--%%%"
,	"11" => $if_early_active		# "%%%--if_early_active--%%%"
,	"12" => $if_late_active		# "%%%--if_late_active--%%%"
);
$daily_part = Str_Replace( $daily_repl_bfr , $daily_repl_aft , $cmptd[ 1 ] );




$weekly_part = "";
$weekly_date_repeats = "";
$weekly_girl_repeats = "";
foreach ( $this_week as $key => $oneday )
{	$schedule_date_order = ( $key + 1 );
	
	$schedule_date_m = (int)SubStr( $oneday[ 0 ] , 5 , 2 );
	$schedule_date_d = (int)SubStr( $oneday[ 0 ] , 8 , 2 );
	$schedule_date_w = $weekday_arr[ $oneday[ 1 ] ];
	
	if ( $key == 0 )
	{	$schedule_date_md = "本日";
		$default_active = "active";
	} else
	{	$schedule_date_md = $schedule_date_m."/".$schedule_date_d;
		$default_active = "passive";
	}
	
	if ( isset( $holidays[ $oneday[ 0 ] ] ) )
	{	$schedule_w_color = "holiday";
	} else if ( $oneday[ 1 ] == "0" )
	{	$schedule_w_color = "holiday";
	} else if ( $oneday[ 1 ] == "6" )
	{	$schedule_w_color = "saturday";
	} else
	{	$schedule_w_color = "weekday";
	}
	
	
	$dclm_repl_bfr = Array
	(	"1" => "%%%--schedule_date_md--%%%"
	,	"2" => "%%%--schedule_date_m--%%%"
	,	"3" => "%%%--schedule_date_d--%%%"
	,	"4" => "%%%--schedule_date_w--%%%"
	,	"5" => "%%%--schedule_w_color--%%%"
	,	"6" => "%%%--schedule_date_order--%%%"
	,	"7" => "%%%--default_active--%%%"
	);
	$dclm_repl_aft = Array
	(	"1" => $schedule_date_md		# "%%%--schedule_date_md--%%%"
	,	"2" => $schedule_date_m		# "%%%--schedule_date_m--%%%"
	,	"3" => $schedule_date_d		# "%%%--schedule_date_d--%%%"
	,	"4" => $schedule_date_w		# "%%%--schedule_date_w--%%%"
	,	"5" => $schedule_w_color		# "%%%--schedule_w_color--%%%"
	,	"6" => $schedule_date_order		# "%%%--schedule_date_order--%%%"
	,	"7" => $default_active		# "%%%--default_active--%%%"
	);
	$weekly_date_repeats .= Str_Replace( $dclm_repl_bfr , $dclm_repl_aft , $cmptd[ 11 ] );

}

$weekly_girl_repeats = "";
foreach ( $weekly_idli as $oneid )
{	$gbdat = $webData->girl_data[ $oneid ];
	if ( isset( $webData->girl_full[ $oneid ] ) )
	{	$gcdat = $webData->girl_full[ $oneid ];
	} else
	{	$gcdat = Array();
	}
	
	$weekly_sche_repeats = "";
	foreach ( $this_week as $key => $oneday )
	{	$schedule_date_order = ( $key + 1 );
		
		if ( isset( $sche_data_g[ $oneid ][ $oneday[ 0 ] ] ) )
		{	$onesche = $sche_data_g[ $oneid ][ $oneday[ 0 ] ];
		} else if ( isset( $tmp_fixed_g[ $oneid ][ $oneday[ 1 ] ] )  &&  !isset( $ng_list[ $oneday[ 0 ] ][ $oneid ] ) )
		{	$onesche = $tmp_fixed_g[ $oneid ][ $oneday[ 1 ] ];
		}
		
		if ( isset( $onesche ) )
		{	
			if ( $onesche[ 'ed_h' ] == 88  ||  in_array( $onesche[ 'ed_h' ] , Array(1,2,3,4,5) )  ||  ( $onesche[ 'ed_h' ] == 0  &&  $shop_data[ 'time_c' ] != 0  &&  $shop_data[ 'time_c' ] != 24 ) )
			{	$onesche[ 'ed_h' ] = "LAST";
			} else if ( $onesche[ 'ed_h' ] == 0 )
			{	$onesche[ 'ed_h' ] = 24;
			}
			
			$schedule_time_st = $onesche[ 'st_h' ].":".Str_pad( $onesche[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
			if ( $onesche[ 'ed_h' ] == "LAST" )
			{	$schedule_time_ed = "LAST";
			} else
			{	$schedule_time_ed = $onesche[ 'ed_h' ].":".Str_pad( $onesche[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			}
			$girl_sche_time = $schedule_time_st."<br>-<br>".$schedule_time_ed;
			
		} else
		{	
			$schedule_time_st = "";
			$schedule_time_ed = "";
			if ( isset( $ng_list[ $oneday[ 0 ] ][ $oneid ] ) )
			{	$girl_sche_time = "お休み";
			} else
			{	$girl_sche_time = "<div class=\"sche_off\"></div>";
			}
		}
		
		
		if ( $key == 0 )
		{	$default_active = "active";
		} else
		{	$default_active = "passive";
		}
		
		
		$sche_repl_bfr = Array
		(	"1" => "%%%--girl_sche_time--%%%"
		,	"2" => "%%%--girl_if_nexttime--%%%"
		,	"3" => "%%%--schedule_time_st--%%%"
		,	"4" => "%%%--schedule_time_ed--%%%"
		,	"5" => "%%%--schedule_date_order--%%%"
		,	"6" => "%%%--default_active--%%%"
		);
		$sche_repl_aft = Array
		(	"1" => $girl_sche_time		# "%%%--girl_sche_time--%%%"
		,	"2" => "" #$girl_if_nexttime		# "%%%--girl_if_nexttime--%%%"
		,	"3" => $schedule_time_st		# "%%%--schedule_time_st--%%%"
		,	"4" => $schedule_time_ed		# "%%%--schedule_time_ed--%%%"
		,	"5" => $schedule_date_order		# "%%%--schedule_date_order--%%%"
		,	"6" => $default_active		# "%%%--default_active--%%%"
		);
		$weekly_sche_repeats .= Str_Replace( $sche_repl_bfr , $sche_repl_aft , $cmptd[ 12 ] );
		
		if ( isset( $onesche ) )
		{	unset( $onesche );
		}
	}
	
	$girl_if_newface = "";
	if ( in_array( $oneid , $webData->newface ) )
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
		$girl_if_newface = Str_Replace( $newface_repl_bfr , $newface_repl_aft , $cmptd[ 13 ] );
	}
	
	# girl_type_icon_list
	$girl_type_icon_list = "";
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
			if ( isset( $cmptd[ 14 ] ) )
			{	$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 14 ] );
			}
			if ( $ic == $shop_data[ 'g_type_cnt' ] )
			{		break 1;
			}
		}
	}
	
	$main_photo = Array();
	for ( $fst = 1;  $fst <= 2;  $fst++ )
	{	$main_photo[ $fst ] = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg";
	}
	
	if ( Count( $gbdat[ 'photo_ary' ] ) == 1 )
	{	$main_photo[ 1 ] = "/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
		$main_photo[ 2 ] = "/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
	} else if ( Count( $gbdat[ 'photo_ary' ] ) > 1 )
	{	$fst = 0;
		foreach ( $gbdat[ 'photo_ary' ] as $onefn )
		{	$fst++;
			$main_photo[ $fst ] = "/photo/".$gbdat[ 'photo_key' ]."/".$onefn.".jpg";;
		}
	}
	
	# 性病検査日
	$if_hygiene_date = "";
	if ( isset( $cmptd[ 19 ] )  &&  Trim( $cmptd[ 19 ] ) != "" )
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
				$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 19 ] );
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
	,	"26" => "%%%--weekly_date_repeats--%%%"
	,	"27" => "%%%--weekly_sche_repeats--%%%"
	,	"29" => "%%%--girl_type_icon_list--%%%"
	,	"31" => "%%%--girl_if_newface--%%%"
		,	"40" => "%%%--if_hygiene_date--%%%"
	,	"51" => "%%%--girldat_photo_1--%%%"
	,	"52" => "%%%--girldat_photo_2--%%%"
	);
	$onegirl_repl_aft = Array
	(	"11" => "/profile/".$gbdat[ 'photo_key' ]."/"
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
	,	"26" => $weekly_date_repeats		# "%%%--weekly_date_repeats--%%%"
	,	"27" => $weekly_sche_repeats		# "%%%--weekly_sche_repeats--%%%"
	,	"29" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
	,	"31" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
	,	"40" => $if_hygiene_date
	,	"51" => $main_photo[ 1 ]		# "%%%--girldat_photo_1--%%%"
	,	"52" => $main_photo[ 2 ]		# "%%%--girldat_photo_2--%%%"
	);
	$weekly_girl_repeats .= Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 10 ] );
	
}


$simple_pager = "";

if ( isset( $_REQUEST[ 'page' ] ) )
{	
	if ( $_REQUEST[ 'page' ] == 2 )
	{	$simple_pager .= "<a href=\"/schedule/week/\">";
	} else if ( ( $_REQUEST[ 'page' ] - 1 ) > $page_cnt )
	{	$simple_pager .= "<a href=\"/schedule/week/".$page_cnt."/\">";
	} else
	{	$target_page = ( $_REQUEST[ 'page' ] - 1 );
		$simple_pager .= "<a href=\"/schedule/week/".$target_page."/\">";
	}
	$simple_pager .= "前の女の子へ</a>&nbsp;";
}
$link_ary = Array();

for ( $i = 1;  $i <= $page_cnt;  $i++ )
{	
	if ( ( isset( $_REQUEST[ 'page' ] )  &&  $_REQUEST[ 'page' ] == $i )  ||  ( $i == 1  &&  !isset( $_REQUEST[ 'page' ] ) ) )
	{	$tmp_link = "&nbsp;".$i."&nbsp;";
	} else if ( $i == 1 )
	{	$tmp_link = "&nbsp;<a href=\"/schedule/week/\">".$i."</a>&nbsp;";
	} else
	{	$tmp_link = "&nbsp;<a href=\"/schedule/week/".$i."/\">".$i."</a>&nbsp;";
	}
	$link_ary[] = $tmp_link;
	
}
$simple_pager .= implode( "|" , $link_ary );
if ( !isset( $_REQUEST[ 'page' ] ) )
{	if ( $page_cnt != 1 )
	{	$simple_pager .= "&nbsp;<a href=\"/schedule/week/2/\">次の女の子へ</a>";
	}
} else if ( ( $_REQUEST[ 'page' ] - 1 ) >= $page_cnt )
{	
} else if ( $_REQUEST[ 'page' ] != $page_cnt )
{	$next_page = $_REQUEST[ 'page' ] + 1;
	$simple_pager .= "&nbsp;<a href=\"/schedule/week/".$next_page."/\">次の女の子へ</a>";
}

if ( isset( $_REQUEST[ 'view_weekly' ] ) )
{	$default_display = "block";
} else
{	$default_display = "none";
}

$weekly_repl_bfr = Array
(	 "1" => "%%%--weekly_girl_repeats--%%%"
,	 "2" => "%%%--default_display--%%%"
,	 "3" => "%%%--simple_pager--%%%"
);
$weekly_repl_aft = Array
(	 "1" => $weekly_girl_repeats		# "%%%--weekly_girl_repeats--%%%"
,	 "2" => $default_display		# "%%%--default_display--%%%"
,	 "3" => $simple_pager		# "%%%--simple_pager--%%%"
);
$weekly_part = Str_Replace( $weekly_repl_bfr , $weekly_repl_aft , $cmptd[ 9 ] );

$if_weekly_title = "";
$if_weekly_url = "";
$if_weekly_page = "";
if ( isset( $_REQUEST[ 'view_weekly' ] ) )
{	$active_daily = "passive";
	$active_weekly = "active";
	$if_weekly_title = "(週間で見る)";
	$if_weekly_url = "week/";
	if ( isset( $_REQUEST[ 'page' ] ) )
	{	$if_weekly_title .= $_REQUEST[ 'page' ]."ページ目";
		$if_weekly_url .= $_REQUEST[ 'page' ]."/";
		$if_weekly_page = $_REQUEST[ 'page' ];
	} else
	{	$if_weekly_page = 1;
	}
} else
{	$active_daily = "active";
	$active_weekly = "passive";
}


$mainpart_repl_bfr = Array
(	 "1" => "%%%--daily_part--%%%"
,	 "2" => "%%%--weekly_part--%%%"
,	 "3" => "%%%--active_daily--%%%"
,	 "4" => "%%%--active_weekly--%%%"
,	 "5" => "%%%--if_weekly_title--%%%"
,	 "6" => "%%%--if_weekly_url--%%%"
,	 "7" => "%%%--if_weekly_page--%%%"
,	"10" => "%%%--start_active_time--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "1" => $daily_part		# "%%%--daily_part--%%%"
,	 "2" => $weekly_part		# "%%%--weekly_part--%%%"
,	 "3" => $active_daily		# "%%%--active_daily--%%%"
,	 "4" => $active_weekly		# "%%%--active_weekly--%%%"
,	 "5" => $if_weekly_title		# "%%%--if_weekly_title--%%%"
,	 "6" => $if_weekly_url		# "%%%--if_weekly_url--%%%"
,	 "7" => $if_weekly_page		# "%%%--if_weekly_page--%%%"
,	"10" => $start_active_time		# "%%%--start_active_time--%%%"
);

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>