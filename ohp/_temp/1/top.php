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

# 出勤データ用
$allstar = $webData->getAllGirlOrder();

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
		
		if ( Count( $add_gid ) > 0 )
		{	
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
							#	if ( $key != 0  ||  (int)$endtime == 0  ||  (int)$nowtime < (int)$endtime )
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
							#	if (  $key != 0  ||  !isset( $ng_list[ $oneday[ 0 ] ][ $gid ] )  &&  ( (int)$endtime == 0  ||  (int)$nowtime < (int)$endtime ) )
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
				}
				unset( $oatoga_hyuigo );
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
		if ( $data[ 'girl_id' ] != ""  &&  !in_array( $data[ 'girl_id' ] , $add_gid ) )
		{	$add_gid[] = $data[ 'girl_id' ];
		}
	}
	


	$webData->addGirlListSimple( $add_gid );





#var_dump( $sche_data_t );
#echo "\n<hr>\n";
#var_dump( $sche_data_day );
#echo "\n<hr>\n";
#var_dump( $tmp_fixed_t );

# cast詳細データ取得
$webData->getGirlDataList();

# イベント情報
$webData->getEventInfo( 10 , "order_number" , "1" );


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

$webData->getShopOriginalSelect();


# information
$info_link = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  shop_id = ".$shop_id;
$where .= "  AND  backup_time is NULL";
$where .= "  AND  open_mode in (1,2,3)";
$ext = " ORDER BY order_number ASC";
$rtn = $mysql->select( "*" , "ShopInformation" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$info_link[] = $data;
}


# top slider
$nowtime = Date( "YmdHis" );
$head_slider = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  shop_id = ".$shop_id;

#if ( $shop_id == 21 )
#{	

$where .= "  AND  (";
	$where .= " tsi_open = 1 ";
	$where .= " OR (tsi_open = 3 && tsi_st <= ".$nowtime.")";
	$where .= " OR (tsi_open = 4 && tsi_st <= ".$nowtime." && tsi_ed >  ".$nowtime.")";
	$where .= " OR (tsi_open = 5 && tsi_ed >  ".$nowtime.")";
$where .= ")";

#} else
#{
#$where .= "  AND  tsi_open = 1";
#}

$ext = " ORDER BY tsi_order ASC , tsi_id ASC";
$rtn = $mysql->select( "*" , "TopSliderImage" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$head_slider[] = $data;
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


$slider_part = "";
$slider_link_list = "";
$pc_slider_repeats = "";
$sp_slider_repeats = "";
if ( Count( $head_slider ) > 0 )
{	foreach ( $head_slider as $onedat )
	{	$serial_number = Str_pad( $onedat[ 'tsi_order' ] , 2 , "0" , STR_PAD_LEFT );
		$slider_link_list .= "\t\t<a href=\"".$onedat[ 'tsi_link' ]."\" class=\"img".$serial_number."\"></a>\n";
		
		$repl_bfr_ary = Array
		(	"1" => "%%%--slider_image_file--%%%"
		,	"2" => "%%%--slider_serial_number--%%%"
		);
		
		$repl_aft_ary = Array
		(	"1" => "/images/topslide/".$onedat[ 'tsi_key' ]."_l.".$onedat[ 'tsi_ext_l' ]		# "%%%--slider_image_file--%%%"
		,	"2" => $serial_number		# "%%%--slider_serial_number--%%%"
		);
		$pc_slider_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 2 ] );
		
		$repl_aft_ary = Array
		(	"1" => "/images/topslide/".$onedat[ 'tsi_key' ]."_s.".$onedat[ 'tsi_ext_s' ]		# "%%%--slider_image_file--%%%"
		,	"2" => $serial_number		# "%%%--slider_serial_number--%%%"
		);
		$sp_slider_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 2 ] );
		
	}
	
}
$repl_bfr_ary = Array
(	"1" => "%%%--slider_link_list--%%%"
,	"2" => "%%%--pc_slider_repeats--%%%"
,	"3" => "%%%--sp_slider_repeats--%%%"
);
$repl_aft_ary = Array
(	"1" => $slider_link_list		# "%%%--slider_link_list--%%%"
,	"2" => $pc_slider_repeats		# "%%%--pc_slider_repeats--%%%"
,	"3" => $sp_slider_repeats		# "%%%--sp_slider_repeats--%%%"
);
$slider_part = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 1 ] );
#$slider_part = $cmptd[ 1 ];


# $schedule_part
$schedule_today_memo = Array();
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
		$default_display = "inline-block";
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
	$schedule_btn_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 4 ] );
	
	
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
					if ( $scdat[ 'ed_h' ] == 88  ||  in_array( $scdat[ 'ed_h' ] , Array(1,2,3,4,5) )  ||  ( $shop_data[ 'time_c' ] != 0  &&  $shop_data[ 'time_c' ]  != 24  &&  $scdat[ 'ed_h' ] == 0 ) )
					{	$sctime .= "LAST";
					} else if ( $scdat[ 'ed_h' ] == 0 )
					{	$sctime .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
					} else
					{	$sctime .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
					}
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
				
				if ( $key == 0 )
				{	$schedule_today_memo[ $oneid ] = $sctime;
				}
				
				$girl_type_icon_list = "";
				if ( isset( $cmptd[ 19 ] ) )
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
							
							$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 19 ] );
							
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
				
				
				$girl_if_diary = "";
				if ( $gbdat[ 'blog_link' ] == "1"  &&  isset( $cmptd[ 25 ] ) )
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
					$girl_if_diary = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 25 ] );
				}
				
				# 性病検査日
				$if_hygiene_date = "";
				if ( isset( $cmptd[ 28 ] )  &&  Trim( $cmptd[ 28 ] ) != "" )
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
							$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 28 ] );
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
				
				if ( $customer_review_count == 0 )
				{	if ( isset( $cmptd[ 27 ] ) )
					{	$girl_review_count = $cmptd[ 27 ];
					} else
					{	$girl_review_count = "";
					}
					
				} else
				{	if ( isset( $cmptd[ 26 ] ) )
					{	$girl_review_count = Str_Replace( "%%%--customer_review_count--%%%" , $customer_review_count , $cmptd[ 26 ] );
					} else
					{	$girl_review_count = "";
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
				,	"28" => "%%%--girl_if_newface--%%%"
				,	"31" => "%%%--girldat_photo_1--%%%"
				,	"32" => "%%%--girldat_photo_2--%%%"
				,	"40" => "%%%--girl_type_icon_list--%%%"
				,	"41" => "%%%--girldat_review_count--%%%"
				,	"50" => "%%%--if_hygiene_date--%%%"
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
				,	"28" => $girl_if_newface
				,	"31" => $main_photo[ 1 ]
				,	"32" => $main_photo[ 2 ]
				,	"40" => $girl_type_icon_list
				,	"41" => $girl_review_count
				,	"50" => $if_hygiene_date
				);
				
				$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 6 ] );
				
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
	$schedule_day_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 5 ] );
	
	
	if ( isset( $cmptd[ 23 ] ) )
	{	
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
		
		$schedule_day_e_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 23 ] );
		$schedule_day_time_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 23 ] );
		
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
		
		$schedule_day_l_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 23 ] );
		$schedule_day_time_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 23 ] );
	}
	
	unset( $temp_repl_bfr );
	unset( $temp_repl_aft );
	
}
$schedule_repl_bfr = Array
(	 "1" => "%%%--schedule_btn_repeats--%%%"
,	 "2" => "%%%--schedule_day_repeats--%%%"
,	 "7" => "%%%--schedule_day_time_repeats--%%%"
,	"11" => "%%%--if_early_active--%%%"
,	"12" => "%%%--if_late_active--%%%"
);
$schedule_repl_aft = Array
(	 "1" => $schedule_btn_repeats		# "%%%--schedule_btn_repeats--%%%"
,	 "2" => $schedule_day_repeats		# "%%%--schedule_day_repeats--%%%"
,	 "7" => $schedule_day_time_repeats		# "%%%--schedule_day_time_repeats--%%%"
,	"11" => $if_early_active		# "%%%--if_early_active--%%%"
,	"12" => $if_late_active		# "%%%--if_late_active--%%%"
);
$schedule_part = Str_Replace( $schedule_repl_bfr , $schedule_repl_aft , $cmptd[ 3 ] );

$event_data_repeats = "";
foreach ( $webData->event_data as $onedat )
{	
	if ( $onedat[ 'top_link' ] == "" )
	{	$event_link_url = "/event/#".$onedat[ 'event_id' ];
	} else
	{	$event_link_url = $onedat[ 'top_link' ];
	}
	
	$ev_img = $event_fp_base.$onedat[ 'image_fn' ].".jpg";
	if ( file_exists( $ev_img ) )
	{	$one_event_image_url = $event_url_base.$onedat[ 'image_fn' ].".jpg";
		$temp_repl_bfr = Array
		(	"1" => "%%%--one_event_image_url--%%%"
		,	"2" => "%%%--event_link_url--%%%"
		,	"3" => "%%%--event_id--%%%"
		,	"4" => "%%%--event_title--%%%"
		);
		$temp_repl_aft = Array
		(	"1" => $one_event_image_url		# "%%%--one_event_image_url--%%%"
		,	"2" => $event_link_url		# "%%%--event_link_url--%%%"
		,	"3" => $onedat[ 'event_id' ]		# "%%%--event_id--%%%"
		,	"4" => $onedat[ 'event_title' ]		# "%%%--event_title--%%%"
		);
		$one_event_if_image = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 9 ] );
	} else
	{	$one_event_if_image = "";
	}
	
	
	$strip_body = Strip_tags( $onedat[ 'event_content' ] );
	$event_body_160 = mb_substr( $strip_body , 0 , 160 , "SJIS" )."…";
	$event_body_80  = mb_substr( $strip_body , 0 ,  80 , "SJIS" )."…";
	$event_body_40  = mb_substr( $strip_body , 0 ,  40 , "SJIS" )."…";
	
	$tmp_prd = "";
	$tmp_prd_wwd = "";
	$tmp_pr_st = "";
	$tmp_pr_st_wwd = "";
	$tmp_pr_ed = "";
	$tmp_pr_ed_wwd = "";
	$dds = explode( "-" , $onedat[ 'event_st' ] );
	$wds = Date( "w" , mktime( 0,0,0, (int)$dds[ 1 ] , (int)$dds[ 2 ] , $dds[ 0 ] ) );
	$dde = explode( "-" , $onedat[ 'event_ed' ] );
	$wde = Date( "w" , mktime( 0,0,0, (int)$dde[ 1 ] , (int)$dde[ 2 ] , $dde[ 0 ] ) );
	switch ( $onedat[ 'ev_switch' ] )
	{	case "1":	# 
			$tmp_prd .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_st' ] ) , 5 );
			$tmp_prd .= "～";
			$tmp_prd .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] ) , 5 );
			$tmp_pr_st .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_st' ] ) , 5 );
			$tmp_pr_ed .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] ) , 5 );
			
			$tmp_prd_wwd .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_st' ] ) , 5 )."(".$weekday_arr[ $wds ].")";
			$tmp_prd_wwd .= "～";
			$tmp_prd_wwd .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] ) , 5 )."(".$weekday_arr[ $wde ].")";
			$tmp_pr_st_wwd .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_st' ] ) , 5 )."(".$weekday_arr[ $wds ].")";
			$tmp_pr_ed_wwd .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] ) , 5 )."(".$weekday_arr[ $wde ].")";
				break 1;
		
		case "3":	# 
			$tmp_prd .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_st' ] ) , 5 );
			$tmp_prd .= "～";
			$tmp_pr_st .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_st' ] ) , 5 );
			
			$tmp_prd_wwd .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_st' ] ) , 5 )."(".$weekday_arr[ $wds ].")";
			$tmp_prd_wwd .= "～";
			$tmp_pr_st_wwd .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_st' ] ) , 5 )."(".$weekday_arr[ $wds ].")";
				break 1;
		
		case "4":	# 
			$tmp_prd .= "～";
			$tmp_prd .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] ) , 5 );
			$tmp_pr_ed .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] ) , 5 );
			
			$tmp_prd_wwd .= "～";
			$tmp_prd_wwd .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] ) , 5 )."(".$weekday_arr[ $wde ].")";
			$tmp_pr_ed_wwd .= SubStr( Str_Replace( "-" , "/" , $onedat[ 'event_ed' ] ) , 5 )."(".$weekday_arr[ $wde ].")";
				break 1;
		
	}
	
	$temp_repl_bfr = Array
	(	 "1" => "%%%--event_banner--%%%" # イベントバナー
	,	 "2" => "%%%--event_period--%%%" # イベント開催期間
	,	 "3" => "%%%--event_day_st--%%%" # イベント開始日
	,	 "4" => "%%%--event_day_ed--%%%" # イベント終了日
	,	 "5" => "%%%--event_period_wwd--%%%" # イベント開催期間(曜日付き)
	,	 "6" => "%%%--event_day_st_wwd--%%%" # イベント開始日(曜日付き)
	,	 "7" => "%%%--event_day_ed_wwd--%%%" # イベント終了日(曜日付き)
	,	 "8" => "%%%--event_link_url--%%%" # リンクURL
	,	 "9" => "%%%--event_id--%%%" # イベントID
	,	"10" => "%%%--event_title--%%%" # イベントのタイトル
	,	"11" => "%%%--event_body_40--%%%" # イベントの本文40文字程度(タグ抜き)
	,	"12" => "%%%--event_body_80--%%%" # イベントの本文80文字程度(タグ抜き)
	,	"13" => "%%%--event_body_160--%%%" # イベントの本文160文字程度(タグ抜き)
	);
	$temp_repl_aft = Array
	(	 "1" => $one_event_if_image		# "%%%--event_banner--%%%"
	,	 "2" => $tmp_prd		# "%%%--event_period--%%%"
	,	 "3" => $tmp_pr_st		# "%%%--event_day_st--%%%"
	,	 "4" => $tmp_pr_ed		# "%%%--event_day_ed--%%%"
	,	 "5" => $tmp_prd_wwd		# "%%%--event_period_wwd--%%%"
	,	 "6" => $tmp_pr_st_wwd		# "%%%--event_day_st_wwd--%%%"
	,	 "7" => $tmp_pr_ed_wwd		# "%%%--event_day_ed_wwd--%%%"
	,	 "8" => $event_link_url		# "%%%--event_link_url--%%%"
	,	 "9" => $onedat[ 'event_id' ]		# "%%%--event_id--%%%"
	,	"10" => $onedat[ 'event_title' ]		# "%%%--event_title--%%%"
	,	"11" => $event_body_40		# "%%%--event_body_40--%%%"
	,	"12" => $event_body_80		# "%%%--event_body_80--%%%"
	,	"13" => $event_body_160		# "%%%--event_body_160--%%%"
	);
	$event_data_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 8 ] );
	
}




$freespace_part = "";
if ( Count( $info_link ) > 0 )
{	$freespace_repeats = "";
	foreach ( $info_link as $onedat )
	{	
		if ( $onedat[ 'open_mode' ] == "1" )
		{	if ( $shop_data[ 'temp_num' ] == "1" )
			{	$info_link_url = "/information-".$onedat[ 'order_number' ]."/";
			} else
			{	$info_link_url = "/information-".$onedat[ 'order_number' ].".html";
			}
		} else
		{	$info_link_url = Str_Replace( "https://".$shop_data[ 'pc_url' ] , "" , $onedat[ 'banner_link' ] );
		}
		
		$info_banner = "";
		if ( $onedat[ 'banner_image' ] != "" )
		{	
			$temp_repl_bfr = Array
			(	"1" => "%%%--banner_url--%%%"
			,	"2" => "%%%--info_title--%%%"
			,	"3" => "%%%--info_link--%%%"
			);
			$temp_repl_aft = Array
			(	"1" => $onedat[ 'banner_image' ]		# "%%%--bunner_url--%%%"
			,	"2" => $onedat[ 'info_title' ]		# "%%%--info_title--%%%"
			,	"3" => Str_Replace( "https://".$shop_data[ 'pc_url' ] , "" , $onedat[ 'banner_link' ] )		# "%%%--info_link--%%%"
			);
			$info_banner = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 12 ] );
		}
		
		$strip_body = Strip_tags( $onedat[ 'info_body' ] );
		$info_body_60 = mb_substr( $strip_body , 0 , 60 , "SJIS" );
		
		if ( $info_body_60 != $strip_body )
		{	$info_body_60 = $info_body_60."…";
			$info_body_80  = mb_substr( $strip_body , 0 ,  80 , "SJIS" );
			if ( $info_body_80 != $strip_body )
			{	$info_body_80 = $info_body_80."…";
				$info_body_100 = mb_substr( $strip_body , 0 ,  100 , "SJIS" );
				if ( $info_body_100 != $strip_body )
				{	$info_body_100 = $info_body_100."…";
				}
			} else
			{	$info_body_100 = $strip_body;
			}
		} else
		{	$info_body_80  = $strip_body;
			$info_body_100 = $strip_body;
		}
		
		
		$info_link_a = "a href=\"".$info_link_url."\"";
		if ( $onedat[ 'open_mode' ] == "3" )
		{	$info_link_a .= " target=\"_blank\"";
		}
		
		$temp_repl_bfr = Array
		(	"1" => "%%%--info_title--%%%"
		,	"2" => "%%%--info_link--%%%"
		,	"3" => "%%%--info_link_a--%%%"
		,	"4" => "%%%--info_banner--%%%"
		,	"5" => "%%%--info_body_100--%%%"
		,	"6" => "%%%--info_body_80--%%%"
		,	"7" => "%%%--info_body_60--%%%"
		);
		$temp_repl_aft = Array
		(	"1" => $onedat[ 'info_title' ]		# "%%%--info_title--%%%"
		,	"2" => $info_link_url		# "%%%--info_link--%%%"
		,	"3" => $info_link_a		# "%%%--info_link_a--%%%"
		,	"4" => $info_banner		# "%%%--info_banner--%%%"
		,	"5" => $info_body_100		# "%%%--info_body_100--%%%"
		,	"6" => $info_body_80		# "%%%--info_body_80--%%%"
		,	"7" => $info_body_60		# "%%%--info_body_60--%%%"
		);
		$freespace_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 11 ] );
		
	}
	
	
	$freespace_part = Str_Replace( "%%%--freespace_repeats--%%%" , $freespace_repeats , $cmptd[ 10 ] );
}



# recommend
$recommend_part = "";
if ( Count( $recommend_list ) > 0 )
{	$recomend_girl_repeats = "";
	foreach ( $recommend_list as $onedat )
	{	$oneid = $onedat[ 'girl_id' ];
		if ( isset( $webData->girl_data[ $oneid ] )  &&  isset( $webData->girl_data[ $oneid ][ 'photo_key' ] )  &&  $webData->girl_data[ $oneid ][ 'photo_key' ] != "" )
		#if ( isset( $webData->girl_data[ $oneid ] ) )
		{	$gbdat = $webData->girl_data[ $oneid ];
			
			if ( isset( $gbdat[ 'photo_ary' ][ 0 ] )  &&  $gbdat[ 'photo_ary' ][ 0 ] != "" )
			{	$label_photo = $dual_domain_dir."/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
			} else
			{	$label_photo = $dual_domain_dir."/com/temp1/img/nophoto.jpg";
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
				$girl_if_newface = Str_Replace( $newface_repl_bfr , $newface_repl_aft , $cmptd[ 15 ] );
			}
			
			$sctime = "";
			if ( isset( $schedule_today_memo[ $oneid ] ) )
			{	
				$sctime = Str_Replace( "%%%--girl_today_sche_time--%%%" , $schedule_today_memo[ $oneid ] , $cmptd[ 16 ] );
			}
			
			$girl_type_icon_list = "";
			if ( isset( $cmptd[ 20 ] ) )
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
						
						$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 20 ] );
						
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
			,	"42" => "%%%--girldat_photo_1--%%%"
			,	"43" => "%%%--girldat_photo_f--%%%"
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
			,	"28" => $girl_if_newface
			,	"30" => $onedat[ 'recommend_comment' ]
			,	"40" => $girl_type_icon_list
			,	"42" => $label_photo
			,	"43" => $gbdat[ 'photo_f' ]
			);
			
			$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 14 ] );
			
			if ( Count( $webData->sorg ) > 0 )
			{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
			}
			$recomend_girl_repeats .= $girl_part_temp1;
			
			
		}
	}
	
	$recommend_part = Str_Replace( "%%%--recomend_girl_repeats--%%%" , $recomend_girl_repeats , $cmptd[ 13 ] );
	
}


$newface_part = "";
$newface_girl_repeats = "";
$newface_girl_limit = "";
$nf_cnt = 0;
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
		
		$sctime = "";
		if ( isset( $schedule_today_memo[ $oneid ] )  &&  isset( $cmptd[ 22 ] ) )
		{	
			$sctime = Str_Replace( "%%%--girl_today_sche_time--%%%" , $schedule_today_memo[ $oneid ] , $cmptd[ 22 ] );
		}
		
		$girl_type_icon_list = "";
		if ( isset( $cmptd[ 21 ] ) )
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
					
					$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 21 ] );
					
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
		
		$girl_if_diary = "";
		if ( $gbdat[ 'blog_link' ] == "1"  &&  isset( $cmptd[ 25 ] ) )
		{	
			$diary_page_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/".$gbdat[ 'photo_key' ]."/";
			
			if ( $shop_id == 32 )
			{	
				$repl_bfr = Array( "/shop/0/girl/" );
				$repl_aft = Array( "/shop/13346/girl/" );
				
				$gbdat[ 'blog_mb' ] = Str_Replace( $repl_bfr , $repl_aft , $gbdat[ 'blog_mb' ] );
				$gbdat[ 'blog_pc' ] = Str_Replace( $repl_bfr , $repl_aft , $gbdat[ 'blog_pc' ] );
				$gbdat[ 'blog_sp' ] = Str_Replace( $repl_bfr , $repl_aft , $gbdat[ 'blog_sp' ] );
				
			}
			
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
			$girl_if_diary = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 25 ] );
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
		,	"14" => "%%%--girl_today_sche_time--%%%"
		,	"15" => "%%%--girl_discount_text--%%%"
		,	"18" => "%%%--if_other_shop_sche--%%%"
		,	"21" => "%%%--girldat_today_sche_code--%%%"
		,	"22" => "%%%--girldat_today_sche_value--%%%"
		,	"25" => "%%%--girl_if_schetime--%%%"
		,	"26" => "%%%--girl_if_diary--%%%"
		,	"28" => "%%%--if_movie_link_icon--%%%"
		,	"31" => "%%%--girldat_photo_1--%%%"
		,	"32" => "%%%--girldat_photo_2--%%%"
		,	"40" => "%%%--girl_type_icon_list--%%%"
		);
		$onegirl_repl_aft = Array
		(	 "0" => "/profile/".$gbdat[ 'photo_key' ]."/"		# "%%%--girldat_prof_url--%%%"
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
		,	"14" => "" #$girl_today_sche_time		# "%%%--girl_today_sche_time--%%%"
		,	"15" => "" #$girl_discount_text		# "%%%--girl_discount_text--%%%"
		,	"18" => "" #$if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
		,	"21" => "" #$girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
		,	"22" => "" #$girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
		,	"25" => $sctime
		,	"26" => $girl_if_diary
		,	"28" => "" #$if_movie_link_icon		# "%%%--if_movie_link_icon--%%%"
		,	"31" => $main_photo[ 1 ]
		,	"32" => $main_photo[ 2 ]
		,	"40" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
		);
		
		#$newface_girl_repeats .= Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 3 ] );
		$girl_part_temp1 = "";
		if ( isset( $cmptd[ 18 ] ) )
		{	$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 18 ] );
		}
		
		if ( Count( $webData->sorg ) > 0 )
		{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
		}
		$newface_girl_repeats .= $girl_part_temp1;
		if ( $shop_data[ 'nf_top' ] == 0  ||  $nf_cnt < $shop_data[ 'nf_top' ] )
		{	$nf_cnt++;
			$newface_girl_limit .= $girl_part_temp1;
		}
	}
}
if ( isset( $cmptd[ 17 ] ) )
{	#$newface_part = Str_Replace( "%%%--newface_girl_repeats--%%%" , $newface_girl_repeats , $cmptd[ 17 ] );
	
		$repl_bfr_ary = Array( "%%%--newface_girl_repeats--%%%" , "%%%--newface_girl_limit--%%%" );
		$repl_aft_ary = Array(      $newface_girl_repeats       ,      $newface_girl_limit       );
	$newface_part = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 17 ] );
	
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
				$if_modal_information = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 24 ] );
				
				
				
/*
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
				$if_modal_information = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 25 ] );
*/
				
			}
			
			$modal_chk = "1";
			
		}
		
	}
}


$mainpart_repl_bfr = Array
(	 "1" => "%%%--slider_part--%%%"
,	 "2" => "%%%--schedule_part--%%%"
,	 "3" => "%%%--event_data_repeats--%%%"
,	 "4" => "%%%--freespace_part--%%%"
,	 "5" => "%%%--recommend_part--%%%"
,	 "6" => "%%%--newface_part--%%%"
,	 "8" => "%%%--if_modal_information--%%%"
,	"10" => "%%%--start_active_time--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "1" => $slider_part		# "%%%--slider_part--%%%"
,	 "2" => $schedule_part		# "%%%--schedule_part--%%%"
,	 "3" => $event_data_repeats		# "%%%--event_data_repeats--%%%"
,	 "4" => $freespace_part		# "%%%--freespace_part--%%%"
,	 "5" => $recommend_part		# "%%%--recommend_part--%%%"
,	 "6" => $newface_part		# "%%%--newface_part--%%%"
,	 "8" => $if_modal_information		# "%%%--if_modal_information--%%%"
,	"10" => $start_active_time		# "%%%--start_active_time--%%%"
);


######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>