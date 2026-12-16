<?php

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

# 検索
$order_link[ 'standard' ] = "<a href=\"/cast/\">女の子一覧</a>";
$order_link[ 'age-asc' ] = "<a href=\"/cast/age-asc/\">▲</a>";
$order_link[ 'age-desc' ] = "<a href=\"/cast/age-desc/\">▼</a>";
$order_link[ 'height-asc' ] = "<a href=\"/cast/height-asc/\">▲</a>";
$order_link[ 'height-desc' ] = "<a href=\"/cast/height-desc/\">▼</a>";
$order_link[ 'bust-asc' ] = "<a href=\"/cast/bust-asc/\">▲</a>";
$order_link[ 'bust-desc' ] = "<a href=\"/cast/bust-desc/\">▼</a>";


$order_mode = "standard";
$order_name = "";
if ( isset( $_REQUEST[ 'order' ] ) )
{	switch ( $_REQUEST[ 'order' ] )
	{	
		case "age-asc":
			$order_mode = "age";
			$order_name = " 年齢が若い順";
			$order_link[ $_REQUEST[ 'order' ] ] = "▲";
			$check_clm = "age";
				break 1;
		
		case "age-desc":
			$order_mode = "age_desc";
			$order_name = " 年齢が高い順";
			$order_link[ $_REQUEST[ 'order' ] ] = "▼";
			$check_clm = "age";
				break 1;
		
		case "height-asc":
			$order_mode = "tall";
			$order_name = " 身長が低い順";
			$order_link[ $_REQUEST[ 'order' ] ] = "▲";
			$check_clm = "tall";
				break 1;
		
		case "height-desc":
			$order_mode = "tall_desc";
			$order_name = " 身長が高い順";
			$order_link[ $_REQUEST[ 'order' ] ] = "▼";
			$check_clm = "tall";
				break 1;
		
		case "bust-asc":
			$order_mode = "bust";
			$order_name = " バストが小さい順";
			$order_link[ $_REQUEST[ 'order' ] ] = "▲";
			$check_clm = "bcup,bust";
				break 1;
		
		case "bust-desc":
			$order_mode = "bust_desc";
			$order_name = " バストが大きい順";
			$order_link[ $_REQUEST[ 'order' ] ] = "▼";
			$check_clm = "bcup,bust";
				break 1;
		
		default:
			header( "Location: /cast/" );
				exit();
		
	}
	
}

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 

if ( $order_mode == "standard" )
{	if ( isset( $_REQUEST[ 'search' ] )  &&  Trim( $_REQUEST[ 'search' ] ) != "" )
	{
	} else
	{	$order_link[ 'standard' ] = "女の子一覧";
	}
	$order_mode_url = "/cast/";
} else
{	$order_mode_url = "/cast/".$_REQUEST[ 'order' ]."/";
	
#	$rtn = $mysql->select( "*" , "GirlShowOrder" , "shop_id = ".$shop_id );
#	$data = mysqli_fetch_assoc( $rtn );
#	#$this->girl_order = explode( "," , $data[ 'gs_order' ] );
#	$tmp_order = explode( "," , $data[ 'gs_order' ] );
#	$ext = " ORDER BY join_date ASC";
	
}

if ( isset( $_REQUEST[ 'search' ] )  &&  Trim( $_REQUEST[ 'search' ] ) != "" )
{	$webData->getGirlBasicOrder( $order_mode , Trim( $_REQUEST[ 'search' ] ) );
	$if_cast_name_search = $_REQUEST[ 'search' ];
} else
{	$webData->getGirlBasicOrder( $order_mode );
	$if_cast_name_search = "";
}

# 出勤
$this_week = $webData->getScheDateArray();
$webData->getScheGirlList();

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] );



#if ( isset( $webData->girl_order ) )
#{
	$allstar = $webData->girl_order;
#}

$add_gid = Array();
$show_idli = Array();

if ( $shop_id == 10  &&  isset( $_REQUEST[ 'order' ] ) )
{	
	$where = "shop_id = ".$shop_id."  AND  open_flag = 1  AND  EFFECTIVE_FLAG = 1";
	
	if ( $order_mode == "cup" )
	{	$ext = " ORDER BY bcup DESC , bust DESC";
	} else if ( $order_mode == "cup_asc" )
	{	$ext = " ORDER BY bcup ASC , bust ASC";
	} else if ( $order_mode == "age" )
	{	$ext = " ORDER BY age ASC";
	} else if ( $order_mode == "age_desc" )
	{	$ext = " ORDER BY age DESC";
	} else if ( $order_mode == "tall" )
	{	$ext = " ORDER BY tall ASC";
	} else if ( $order_mode == "tall_desc" )
	{	$ext = " ORDER BY tall DESC";
	} else if ( $order_mode == "bust" )
	{	$ext = " ORDER BY bcup ASC , bust ASC";
	} else if ( $order_mode == "bust_desc" )
	{	$ext = " ORDER BY bcup DESC , bust DESC";
	#} else if (  )
	#{	
	}
	$clm = "girl_id,".$check_clm;
	
	$tmp_reorder = Array();
	$val_order = Array();
	
	$rtn = $mysql->select( $clm , "GirlDataBasic" , $where , $ext );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	
		if ( $check_clm == "bcup,bust" )
		{	$val_order[ $data[ 'bcup' ] ][ $data[ 'bust' ] ][] = $data[ 'girl_id' ];
		} else
		{	$val_order[ $data[ $check_clm ] ][] = $data[ 'girl_id' ];
		}
	}
	
	if ( $check_clm == "bcup,bust" )
	{	
		foreach ( $val_order as $tmp_bcup => $tmp_c_list )
		{	foreach ( $tmp_c_list as $tmp_bust => $tmp_list )
			{	foreach ( $tmp_order as $i => $oneid )
				{	if ( in_array( $oneid , $tmp_list ) )
					{	$tmp_reorder[] = $oneid;
						unset( $tmp_order[ $i ] );
					}
				}
			}
		}
		
	} else
	{	
		foreach ( $val_order as $tmpval => $tmp_list )
		{		foreach ( $tmp_order as $i => $oneid )
				{	if ( in_array( $oneid , $tmp_list ) )
					{	$tmp_reorder[] = $oneid;
						unset( $tmp_order[ $i ] );
					}
				}
		}
	}
	
	unset( $allstar );
	$allstar = $tmp_reorder;
}	

$perpage = 24;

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

for ( $i = $start_id;  $i < ( $start_id + $perpage );  $i++ )
{	if ( isset( $allstar[ $i ] ) )
	{	$show_idli[] = $allstar[ $i ];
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


# 本日出勤人数取得
$ok_id_li = Array();
$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , "shop_id = ".$shop_id."  AND  open_flag = 1  AND  EFFECTIVE_FLAG = 1" );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$ok_id_li[] = $data[ 'girl_id' ];
}

$today_sche = Array();
$ng_data = Array();
$rtn = $mysql->select( "*" , "ScheduleRegist" , " shop_id = ".$shop_id."  AND  sche_date = ".Date( "Ymd" )."  AND  EFFECTIVE_FLAG = 1" );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	if ( in_array( $data[ 'girl_id' ] , $ok_id_li ) )
	{	if ( $data[ 'off_flag' ] == "1" )
		{	$ng_data[ $data[ 'girl_id' ] ] = $data;
		} else
		{	$today_sche[ $data[ 'girl_id' ] ] = $data;
		}
	}
}

$fixed_data = Array();
$rtn = $mysql->select( "*" , "ScheduleFixed" , " shop_id = ".$shop_id."  AND  weekday = ".Date( "w" )."  AND  EFFECTIVE_FLAG = 1" );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	if ( in_array( $data[ 'girl_id' ] , $ok_id_li ) )
	{	if ( !isset( $ng_data[ $data[ 'girl_id' ] ] ) )
		{	$today_sche[ $data[ 'girl_id' ] ] = $data;
		}
	}
}

### 出勤情報
$max_plus = 15;

# 対象日作成と祝日
$tmp_y = (int)SubStr( $this_week[ 0 ][ 0 ] , 0 , 4 );
$tmp_m = (int)SubStr( $this_week[ 0 ][ 0 ] , 5 , 2 );
$minday = (int)SubStr( $this_week[ 0 ][ 0 ] , 8 , 2 );
$maxdate = Date( "Ymd" , mktime( 0,0,0, $tmp_m , ($minday+$max_plus) , $tmp_y ) );

$holidays = get_holidays_this_month
(	SubStr( $this_week[ 0 ][ 0 ] , 0 , 4 )
,	SubStr( $this_week[ 0 ][ 0 ] , 5 , 2 )
,	SubStr( $this_week[ 0 ][ 0 ] , 8 , 2 )
,	SubStr( $maxdate , 0 , 4 )
,	SubStr( $maxdate , 4 , 2 )
,	SubStr( $maxdate , 6 , 2 )
);

$date_array = Array();
$date_wd = Array();
$wd_array = Array();
for ( $i = 1;  $i <= $max_plus;  $i++ )
{	$tmp_d = $minday + $i;
	$tmp_date = Date( "Y-m-d_w" , mktime( 0,0,0, $tmp_m , $tmp_d , $tmp_y ) );
#	$tmp_date = Array( Date( "Y-m-d_w" , mktime( 0,0,0, $tmp_m , $tmp_d , $tmp_y ) ) , Date( "w" , mktime( 0,0,0, $tmp_m , $tmp_d , $tmp_y ) ) );
	list( $tmp_day , $tmpwd ) = explode( "_" , $tmp_date );
	$date_array[] = $tmp_day;
	$date_wd[ $tmp_day ] = $tmpwd;
	if ( $i <= 7 )
	{	$wd_array[] = $tmpwd;
	}
}

# 対象キャスト
$ns_glist = Array();
foreach ( $show_idli as $oneid )
{	if ( !in_array( $oneid , $webData->sche_on ) )
	{	$ns_glist[] = $oneid;
	}
}

# 丁寧に出勤情報取得
$next_sche = Array();
if ( Count( $ns_glist ) > 0 )
{	
	# 固定シフトを確認
	$tmp_fixed = Array();
	$where = "EFFECTIVE_FLAG = 1  AND  girl_id in (".implode( "," , $ns_glist ).")";
	$rtn = $mysql->select( "*" , "ScheduleFixed" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	if ( $data[ 'weekday' ] != "9" )
		{	$tmp_fixed[ $data[ 'girl_id' ] ][ $data[ 'weekday' ] ] = $data;
		}
	}
	
	# 個別登録を確認
	$tmp_regist = Array();
	$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  girl_id in (".implode( "," , $ns_glist ).")";
	$where .= "  AND  sche_date > ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
	$where .= "  AND  sche_date <= ".$maxdate;
	$rtn = $mysql->select( "*" , "ScheduleRegist" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$tmp_regist[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = $data;
	}
	
	# 評価
	foreach ( $ns_glist as $oneid )
	{	if ( isset( $tmp_regist[ $oneid ] )  ||  isset( $tmp_fixed[ $oneid ] ) )
		{	foreach ( $date_array as $oneday )
			{	$tmp_wd = $date_wd[ $oneday ];
				if ( isset( $tmp_regist[ $oneid ][ $oneday ] )  &&  $tmp_regist[ $oneid ][ $oneday ][ 'off_flag' ] != "1" )
				{	$next_sche[ $oneid ] = $tmp_regist[ $oneid ][ $oneday ];
				} else if ( isset( $tmp_fixed[ $oneid ][ $tmp_wd ] )  &&  !isset( $tmp_regist[ $oneid ][ $oneday ] ) )
				{	$next_sche[ $oneid ] = $tmp_fixed[ $oneid ][ $tmp_wd ];
					$next_sche[ $oneid ][ 'time_undecided' ] = 0;
					$next_sche[ $oneid ][ 'sche_date' ] = $oneday;
					$next_sche[ $oneid ][ 'other_shop' ] = "";
				}
				
				if ( isset( $next_sche[ $oneid ] ) )
				{		break 1;
				}
			}
		}
	}
	
}

foreach ( $show_idli as $oneid )
{	if ( !isset( $next_sche[ $oneid ] ) )
	{	
		$where = "EFFECTIVE_FLAG = 1";
			$where .= "  AND  girl_id = ".$oneid;
			$where .= "  AND  off_flag != 1";
			$where .= "  AND  sche_date > ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
		$ext = " ORDER BY sche_date ASC  LIMIT 1";
		$rtn = $mysql->select( "*" , "ScheduleRegist" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$next_sche[ $oneid ] = $data;
			
			if ( !isset( $date_wd[ $data[ 'sche_date' ] ] ) )
			{	$date_wd[ $data[ 'sche_date' ] ] = Date( "w" , mktime( 0,0,0, SubStr( $data[ 'sche_date' ] , 5 , 2 ) , SubStr( $data[ 'sche_date' ] , 8 , 2 ) , SubStr( $data[ 'sche_date' ] , 0 , 4 ) ) );
			}
			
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



##########
# デザインメイン部分作成

# タイマー
include( "/drd/_temp/_logic/ohp_timer_logic.php" );
# $timer_temp
# $timer_html

$cmptd = $pdhtml[ $htmlFreePageCode ];

# 性病検査日用
$day30bfr = (int)Date( "Ymd" , mktime( 0,0,0, Date( "m" ) , ( Date( "d" ) - 30 ) , Date("Y") ) );

$one_cast_repeats = "";
foreach ( $show_idli as $oneid )
{	
	if ( isset( $webData->girl_data[ $oneid ] ) )
	{	$gbdat = $webData->girl_data[ $oneid ];
		if ( isset( $webData->girl_full[ $oneid ] ) )
		{	$gcdat = $webData->girl_full[ $oneid ];
		} else
		{	$gcdat = Array();
		}
		
		$onegirl_prof = "/profile/".$gbdat[ 'photo_key' ]."/";
		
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
			$girl_if_diary = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 2 ] );
			#$girl_if_diary = $cmptd[ 2 ];
			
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
			#$if_movie_link_icon = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 15 ] );
			
			$girl_if_movie = $cmptd[ 3 ];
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
			$girl_if_newface = Str_Replace( $newface_repl_bfr , $newface_repl_aft , $cmptd[ 4 ] );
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
				
				if ( isset( $cmptd[ 5 ] ) )
				{	$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 5 ] );
				}
				
				if ( $ic == $shop_data[ 'g_type_cnt' ] )
				{		break 1;
				}
			}
		}

		# 性病検査日
		$if_hygiene_date = "";
		if ( isset( $cmptd[ 6 ] )  &&  Trim( $cmptd[ 6 ] ) != "" )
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
					$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 6 ] );
				}
				
			}
		}
		
		
		# 出勤
		$girl_sche_info = "";
		$scdate = "";
		$other_shop_id = "";
		$nextsche_code = "";
		$girldat_today_sche_code = "3";
		$girldat_today_sche_value = "";
		#if ( in_array( $oneid , $webData->sche_on ) )
		if ( isset( $today_sche[ $oneid ] ) )
		{	$scdate = "本日出勤";
			$nextsche_code = "1";
			
			$scdat = $webData->schedule[ $oneid ];
		} else if ( isset( $next_sche[ $oneid ] ) )
		{	$scdate = "次回";
			$nextsche_code = "2";
			
			$scdat = $next_sche[ $oneid ];
			
			#$tt = $gbdat[ 'next_sche' ][ 1 ];
		} else
		{	$scdate = "未定";
			$nextsche_code = "3";
		}
		
		if ( in_array( $nextsche_code , Array( 1,2 ) ) )
		{	#if ( $scdat[ 'time_undecided' ] == "1" )
			$tt = Array();
			$tt[ 0 ] = $scdat[ 'st_h' ];
			$tt[ 1 ] = $scdat[ 'st_m' ];
			$tt[ 2 ] = $scdat[ 'ed_h' ];
			$tt[ 3 ] = $scdat[ 'ed_m' ];
			$tt[ 4 ] = "";
			if ( isset( $scdat[ 'time_undecided' ] ) )
			{	$tt[ 4 ] = $scdat[ 'time_undecided' ];
			}
			$tt[ 5 ] = 0;
			if ( isset( $scdat[ 'other_shop' ] ) )
			{	$tt[ 5 ] = $scdat[ 'other_shop' ];
			}
			$tt[ 6 ] = "";
			if ( isset( $scdat[ 'sche_date' ] ) )
			{	$tt[ 6 ] = $scdat[ 'sche_date' ];
			}
			if ( $tt[ 4 ] == "1" )
			{	$sctime = "未定";
				
			} else
			{	$sctime = "";
				$sctime_st = Str_pad( $tt[ 0 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 1 ] , 2 , "0" , STR_PAD_LEFT );
				#$sctime .= "～";
				if ( $tt[ 2 ] == "88" )
				{	$sctime_ed = "LAST&nbsp;";
				} else if ( (int)$tt[ 2 ] == "0"  &&  isset( $time24disabled )  &&  $time24disabled == "disabled" )
				{	$sctime_ed = "23:59";
				} else if ( (int)$tt[ 2 ] == "0" )
				{	$sctime_ed = "24:00";
				} else
				{	$sctime_ed = Str_pad( $tt[ 2 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
				}
			}
			
			
			$other_shop_id = "";
			$other_shop_name = "";
			$other_shop_schedule = "";
			$other_shop_short_name = "";
			$other_shop_very_short = "";
			if ( $tt[ 5 ] != ""  &&  ( isset( $group_shop_list[ $tt[ 5 ] ] )  ||  isset( $shop_ns[ $tt[ 5 ] ] ) ) )
			{	if ( isset( $group_shop_list[ $tt[ 5 ] ] ) )
				{	$osdat = $group_shop_list[ $tt[ 5 ] ];
				} else
				{	$osdat = $shop_ns[ $tt[ 5 ] ];
				}
				$other_shop_id = $tt[ 5 ];
				$other_shop_name = $osdat[ 'shop_name' ];
				$other_shop_short_name = $osdat[ 'short_name' ];
				$other_shop_very_short = $osdat[ 'very_short' ];
				#$other_shop_schedule = "";
			}
			
		} else
		{	$sctime = "";
		}
		
		switch ( $nextsche_code )
		{	case "1":
				$temp_repl_bfr = Array
				(	 "1" => "%%%--girldat_prof_url--%%%"
				,	 "2" => "%%%--today_sche_time_st--%%%"
				,	 "3" => "%%%--today_sche_time_ed--%%%"
				,	"10" => "%%%--other_shop_id--%%%" #, "該当店舗ID"
				,	"11" => "%%%--other_shop_name--%%%" #, "該当店舗名"
				,	"12" => "%%%--other_shop_short_name--%%%"
				,	"13" => "%%%--other_shop_very_short--%%%"
			#	,	"19" => "%%%--other_shop_schedule--%%%" #, "該当店舗出勤ページURL"
				);
				$temp_repl_aft = Array
				(	 "1" => $onegirl_prof		# "%%%--girldat_prof_url--%%%"
				,	 "2" => $sctime_st		# "%%%--today_sche_time_st--%%%"
				,	 "3" => $sctime_ed		# "%%%--today_sche_time_ed--%%%"
				,	"10" => $other_shop_id		# "%%%--other_shop_id--%%%" #, "該当店舗ID"
				,	"11" => $other_shop_name		# "%%%--other_shop_name--%%%" #, "該当店舗名"
				,	"12" => $other_shop_short_name		# "%%%--other_shop_short_name--%%%"
				,	"13" => $other_shop_very_short		# "%%%--other_shop_very_short--%%%"
				);
				$girl_sche_info = "";
				if ( isset( $cmptd[ 7 ] ) )
				{	$girl_sche_info = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 7 ] );
				}
					break 1;
			
			case "2":
				$temp_repl_bfr = Array
				(	 "1" => "%%%--girldat_prof_url--%%%"
				,	 "2" => "%%%--today_sche_time_st--%%%"
				,	 "3" => "%%%--today_sche_time_ed--%%%"
				,	 "2" => "%%%--next_sche_date_m--%%%"
				,	 "3" => "%%%--next_sche_date_d--%%%"
				,	 "4" => "%%%--next_sche_date_w--%%%"
				,	 "5" => "%%%--next_sche_time_st--%%%"
				,	 "6" => "%%%--next_sche_time_ed--%%%"
				,	"10" => "%%%--other_shop_id--%%%" #, "該当店舗ID"
				,	"11" => "%%%--other_shop_name--%%%" #, "該当店舗名"
				,	"12" => "%%%--other_shop_short_name--%%%"
				,	"13" => "%%%--other_shop_very_short--%%%"
				);
				$temp_repl_aft = Array
				(	 "1" => $onegirl_prof		# "%%%--girldat_prof_url--%%%"
				,	 "2" => (int)SubStr( $tt[ 6 ] , 5 , 2 )		# "%%%--next_sche_date_m--%%%"
				,	 "3" => (int)SubStr( $tt[ 6 ] , 8 , 2 )		# "%%%--next_sche_date_d--%%%"
				,	 "4" => $weekday_arr[ $date_wd[ $tt[ 6 ] ] ]		# "%%%--next_sche_date_w--%%%"
				,	 "5" => $sctime_st		# "%%%--next_sche_time_st--%%%"
				,	 "6" => $sctime_ed		# "%%%--next_sche_time_ed--%%%"
				,	"10" => $other_shop_id		# "%%%--other_shop_id--%%%" #, "該当店舗ID"
				,	"11" => $other_shop_name		# "%%%--other_shop_name--%%%" #, "該当店舗名"
				,	"12" => $other_shop_short_name		# "%%%--other_shop_short_name--%%%"
				,	"13" => $other_shop_very_short		# "%%%--other_shop_very_short--%%%"
				);
				$girl_sche_info = "";
				if ( isset( $cmptd[ 8 ] ) )
				{	$girl_sche_info = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 8 ] );
				}
					break 1;
			
			case "3":
				$temp_repl_bfr = Array
				(	 "1" => "%%%--girldat_prof_url--%%%"
				);
				$temp_repl_aft = Array
				(	 "1" => $onegirl_prof		# "%%%--girldat_prof_url--%%%"
				);
				$girl_sche_info = "";
				if ( isset( $cmptd[ 9 ] ) )
				{	$girl_sche_info = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 9 ] );
				}
					break 1;
			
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
		{	if ( isset( $cmptd[ 11 ] ) )
			{	$girl_review_count = $cmptd[ 11 ];
			}
		} else
		{	if ( isset( $cmptd[ 10 ] ) )
			{	$girl_review_count = Str_Replace( "%%%--customer_review_count--%%%" , $customer_review_count , $cmptd[ 10 ] );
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
			,	"50" => "%%%--girl_sche_info--%%%"
			);
			
			$onegirl_repl_aft = Array
			(	"11" => $onegirl_prof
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
			,	"50" => $girl_sche_info
			);
			
			$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 1 ] );
			
			if ( Count( $webData->sorg ) > 0 )
			{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
			}
			$one_cast_repeats .= $girl_part_temp1;
			
			
	}
}


$simple_pager = "";

if ( isset( $_REQUEST[ 'order' ] )  &&  $order_name != "" )
{	$url_page = "/".$_REQUEST[ 'order' ];
} else
{	$url_page = "";
}

if ( isset( $_REQUEST[ 'page' ] ) )
{	
	if ( $_REQUEST[ 'page' ] == 2 )
	{	$simple_pager .= "<a href=\"/cast".$url_page."/\">";
	} else if ( ( $_REQUEST[ 'page' ] - 1 ) > $page_cnt )
	{	$simple_pager .= "<a href=\"/cast".$url_page."/".$page_cnt."/\">";
	} else
	{	$target_page = ( $_REQUEST[ 'page' ] - 1 );
		$simple_pager .= "<a href=\"/cast".$url_page."/".$target_page."/\">";
	}
	$simple_pager .= "前の女の子へ</a>&nbsp;";
}
$link_ary = Array();

for ( $i = 1;  $i <= $page_cnt;  $i++ )
{	
	if ( ( isset( $_REQUEST[ 'page' ] )  &&  $_REQUEST[ 'page' ] == $i )  ||  ( $i == 1  &&  !isset( $_REQUEST[ 'page' ] ) ) )
	{	$tmp_link = "&nbsp;".$i."&nbsp;";
	} else if ( $i == 1 )
	{	$tmp_link = "&nbsp;<a href=\"/cast".$url_page."/\">".$i."</a>&nbsp;";
	} else
	{	$tmp_link = "&nbsp;<a href=\"/cast".$url_page."/".$i."/\">".$i."</a>&nbsp;";
	}
	$link_ary[] = $tmp_link;
	
}
$simple_pager .= implode( "|" , $link_ary );
if ( !isset( $_REQUEST[ 'page' ] ) )
{	if ( $page_cnt != 1 )
	{	$simple_pager .= "&nbsp;<a href=\"/cast".$url_page."/2/\">次の女の子へ</a>";
	}
} else if ( ( $_REQUEST[ 'page' ] - 1 ) >= $page_cnt )
{	
} else if ( $_REQUEST[ 'page' ] != $page_cnt )
{	$next_page = $_REQUEST[ 'page' ] + 1;
	$simple_pager .= "&nbsp;<a href=\"/cast".$url_page."/".$next_page."/\">次の女の子へ</a>";
}


$if_order_title = $order_name;
$if_order_url = "";
$if_order_page = "";
if ( isset( $_REQUEST[ 'order' ] )  &&  $order_name != "" )
{	$if_order_url = $_REQUEST[ 'order' ]."/";
}
if ( isset( $_REQUEST[ 'page' ] ) )
{	$if_order_title .= " ".$_REQUEST[ 'page' ]."ページ目";
	$if_order_url .= $_REQUEST[ 'page' ]."/";
	$if_order_page = $_REQUEST[ 'page' ];
} else
{	$if_order_page = 1;
}

$show_cast_count = "";
if ( Count( $allstar ) > 0 )
{	$prt_start_id = $start_id+1;
	$prt_end_id = $start_id+Count( $show_idli );
	
	$show_cast_count .= Count( $allstar )."人中".$prt_start_id."-".$prt_end_id."人目を表示しています";
}


$meta_robots_auto = "";
#if ( $order_mode != "standard"  ||  $if_cast_name_search != "" )
if ( $order_mode != "standard" )
{	
	$meta_robots_auto = "	<meta name=\"robots\" content=\"noindex,nofollow\">";
	
	
}


$mainpart_repl_bfr = Array
(	 "1" => "%%%--one_cast_repeats--%%%"
,	 "2" => "%%%--show_cast_count--%%%"
,	 "3" => "%%%--simple_pager--%%%"
,	 "4" => "%%%--order_mode--%%%"
,	 "5" => "%%%--if_order_title--%%%"
,	 "6" => "%%%--if_order_url--%%%"
,	 "7" => "%%%--if_order_page--%%%"
,	 "8" => "%%%--today_sche_count--%%%"
,	 "9" => "%%%--newface_count--%%%"
,	"10" => "%%%--order_link_standard--%%%"
,	"11" => "%%%--order_link_age-asc--%%%"
,	"12" => "%%%--order_link_age-desc--%%%"
,	"13" => "%%%--order_link_height-asc--%%%"
,	"14" => "%%%--order_link_height-desc--%%%"
,	"15" => "%%%--order_link_bust-asc--%%%"
,	"16" => "%%%--order_link_bust-desc--%%%"
,	"19" => "%%%--meta_robots_auto--%%%"
,	"20" => "%%%--if_cast_name_search--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "1" => $one_cast_repeats		# "%%%--one_cast_repeats--%%%"
,	 "2" => $show_cast_count		# "%%%--show_cast_count--%%%"
,	 "3" => $simple_pager		# "%%%--simple_pager--%%%"
,	 "4" => $order_mode_url		# "%%%--order_mode--%%%"
,	 "5" => $if_order_title		# "%%%--if_order_title--%%%"
,	 "6" => $if_order_url		# "%%%--if_order_url--%%%"
,	 "7" => $if_order_page		# "%%%--if_order_page--%%%"
,	 "8" => Count( $today_sche )
,	 "9" => Count( $webData->newface )
,	"10" => $order_link[ 'standard' ]
,	"11" => $order_link[ 'age-asc' ]
,	"12" => $order_link[ 'age-desc' ]
,	"13" => $order_link[ 'height-asc' ]
,	"14" => $order_link[ 'height-desc' ]
,	"15" => $order_link[ 'bust-asc' ]
,	"16" => $order_link[ 'bust-desc' ]
,	"19" => $meta_robots_auto		#"%%%--meta_robots_auto--%%%"
,	"20" => $if_cast_name_search		# "%%%--if_cast_name_search--%%%"
);

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>