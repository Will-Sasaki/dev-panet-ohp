<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_utf_app.php" );
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_pd_st.php" );


# 1ページに表示する数
$pp = 20;

$url_add_page = "";
$url_add_girl = "";
$url_add_article = "";

if ( isset( $_REQUEST[ 'page' ] ) )
{	$url_add_page = "p".$_REQUEST[ 'page' ]."/";
}

# 3か月前
$f_date = Date( "Ymd" , strtotime( "-3 month" ) );

$girl_id = "";

# キャストselect用
$girl_all = Array();
$clm_dec = Array( "name" , "reading" );
$clm_plain = Array( "girl_id" , "age" , "photo_key" );
$clm = implode( "," , $clm_dec ).",".implode( "," , $clm_plain );
#$clm = "girl_id,name,age,photo_key";
#$where = "girl_id in (".implode( "," , $entry_cast ).")";
$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  shop_id = ".$shop_id;
	$where .= "  AND  open_flag = 1";
$ext = " ORDER BY reading ASC";
$rtn = $mysql->select( $clm , "GirlDataBasic" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	#$girl_all[] = $data;
	$tmp_data = Array();
	foreach ( $clm_dec as $k )
	{	$tmp_data[ $k ] = mb_convert_encoding( $data[ $k ] , "UTF-8" , "SJIS" );
	}
	foreach ( $clm_plain as $k )
	{	$tmp_data[ $k ] = $data[ $k ];
	}
	$girl_all[] = $tmp_data;
	unset( $tmp_data );
	if ( isset( $_REQUEST[ 'girl' ] )  &&  $data[ 'photo_key' ] == $_REQUEST[ 'girl' ] )
	{	$girl_id = $data[ 'girl_id' ];
	}
}

$cnt_all = 0;
$entry_cast = Array();
$clm = "Count(PhotoDiaryData.pdd_id) as cnt,PhotoDiaryData.girl_id as girl_id";
$tbl = "PhotoDiaryData RIGHT JOIN GirlDataBasic ON PhotoDiaryData.girl_id = GirlDataBasic.girl_id";
$where = "PhotoDiaryData.shop_id = ".$shop_id;
	$where .= "  AND  GirlDataBasic.open_flag = 1";
	$where .= "  AND  PhotoDiaryData.diary_open = 1";
	$where .= "  AND  PhotoDiaryData.diary_date >= ".$f_date;
$ext = " GROUP BY girl_id";
$rtn = $mysql->select( $clm , $tbl , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$entry_cast[] = $data[ 'girl_id' ];
	if ( isset( $_REQUEST[ 'girl' ] ) )
	{	if ( $data[ 'girl_id' ] == $girl_id )
		{	$cnt_all += $data[ 'cnt' ];
		}
	} else
	{	$cnt_all += $data[ 'cnt' ];
	}
}

# ##### ページ数
if ( $cnt_all == 0 )
{	$page_all = 1;
	$osp = 0;
	$pnum = 1;
} else
{	if ( ($cnt_all % $pp) == 0 )
	{	$page_all = ( $cnt_all / $pp );
	} else
	{	$page_all = ( (int)( $cnt_all / $pp ) + 1 );
	}
	if 	( !isset( $_REQUEST[ 'page' ] )
		  ||  !is_numeric( (int)$_REQUEST[ 'page' ] )
		  ||  $_REQUEST[ 'page' ] > $page_all
		  ||  $_REQUEST[ 'page' ] < 1
		)
	{	$osp = 0;
		$pnum = 1;
	} else
	{	$osp = ( (int)$_REQUEST[ 'page' ] - 1 );
		$pnum = (int)$_REQUEST[ 'page' ];
	}
	
	$a_count_start = ( ( $osp * $pp ) +1 );
	$a_count_end = ( $pnum * $pp );
	if ( $a_count_end > $cnt_all )
	{	$a_count_end = $cnt_all;
	}
}

# ##### 日記引っ張り
$mysql->query( "set names utf8" );
$offset = ( $osp * $pp );
$pd_list = Array();
$gid_list = Array();
$clm = "PhotoDiaryData.*";
$tbl = "PhotoDiaryData RIGHT JOIN GirlDataBasic ON PhotoDiaryData.girl_id = GirlDataBasic.girl_id";
$where = "PhotoDiaryData.shop_id = ".$shop_id;
	$where .= "  AND  GirlDataBasic.open_flag = 1";
if ( isset( $_REQUEST[ 'girl' ] ) )
{	$where .= "  AND  GirlDataBasic.photo_key = '".$_REQUEST[ 'girl' ]."'";
}
	$where .= "  AND  PhotoDiaryData.diary_open = 1";
	$where .= "  AND  PhotoDiaryData.diary_date >= ".$f_date;
$ext = " ORDER BY diary_time DESC";
	$ext .= " LIMIT ".$offset.",".$pp;
$rtn = $mysql->select( $clm , $tbl , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$pd_list[] = $data;
	if ( !in_array( $data[ 'girl_id' ] , $gid_list ) )
	{	$gid_list[] = $data[ 'girl_id' ];
	}
}


# ##### キャスト情報引っ張り
$mysql->query( "set names sjis" );
$girl_data = Array();
$clm_dec = Array( "name" , "reading" );
$clm_plain = Array( "girl_id" , "age" , "photo_key" );
if ( Count( $gid_list ) > 0 )
{	
	$clm = implode( "," , $clm_dec ).",".implode( "," , $clm_plain );
	$tbl = "GirlDataBasic";
	$where = "girl_id in (".implode( "," , $gid_list ).")";
	$rtn = $mysql->select( $clm , $tbl , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$girl_data[ $data[ 'girl_id' ] ] = Array();
		foreach ( $clm_dec as $k )
		{	$girl_data[ $data[ 'girl_id' ] ][ $k ] = mb_convert_encoding( $data[ $k ] , "UTF-8" , "SJIS" );
		}
		foreach ( $clm_plain as $k )
		{	$girl_data[ $data[ 'girl_id' ] ][ $k ] = $data[ $k ];
		}
	}
	
}



if ( isset( $_REQUEST[ 'girl' ] ) )
{	
	# 表示用データにコンバートするcast
	$webData->addFullFromPhotokey( Array( $_REQUEST[ 'girl' ] ) );
	
	# cast詳細データ取得
	$webData->getGirlDataList();
	
	$prof_ok = "";
	foreach ( $webData->girl_data as $oneid => $onedat )
	{	if ( $onedat[ 'photo_key' ] == $_REQUEST[ 'girl' ]  &&  $onedat[ 'shop_id' ] == $shop_id )
		{	$prof_ok = 1;
				break 1;
		} else if ( $onedat[ 'photo_key' ] == $_REQUEST[ 'girl' ]  &&  $onedat[ 'shop_id' ] != $shop_id )
		{		break 1;
		}
	}
	
	if ( $prof_ok == "" )
	{	header( "Location: /photodiary/" );
			exit;
	}
	
	$url_add_girl = $_REQUEST[ 'girl' ]."/";
	
	$this_week = $webData->getScheDateArray();
	$get_week = $this_week;
	$tmp7da = Date( "Y-m-d_w" , mktime( 0,0,0, Date("m") , (Date("d")+7) , Date("Y") ) );
	$get_week[ 7 ] = explode( "_" , $tmp7da );
	
	# 表示用コンバート処理
	$webData->girlFullDataConvert();
	
	# 一人用データなので。
	if ( Count( $webData->girl_fli ) == 1 )
	{	$girl_id = $webData->girl_fli[ 0 ];
		
		# この人の出勤情報
		$weekSche = $webData->getWeekScheduleOne( $girl_id , $get_week );
		
	}
	
	$webData->girlFullDataConvert( Array( "TypeIconV2" ) );
	
	$gbdat = $webData->girl_data[ $girl_id ];
	if ( isset( $webData->girl_full[ $girl_id ] ) )
	{	$gcdat = $webData->girl_full[ $girl_id ];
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
	
	$nextsche_code = "";
	foreach ( $this_week as $wdkey => $odat )
	{	if ( isset( $weekSche[ $odat[ 0 ] ] ) )
		{	if ( $odat[ 0 ] == Date( "Y-m-d" ) )
			{	$nextsche_code = "today";
			} else
			{	$nextsche_code = "next";
			}
			$nextsche_data = $weekSche[ $odat[ 0 ] ];
			$nextsche_date = $odat;
				break;
		}
	}
	if ( $nextsche_code == "" )
	{	
		$where = "EFFECTIVE_FLAG = 1";
			$where .= "  AND  girl_id = ".$girl_id;
			$where .= "  AND  off_flag != 1";
			$where .= "  AND  sche_date > ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
		$ext = " ORDER BY sche_date ASC  LIMIT 1";
		$rtn = $mysql->select( "*" , "ScheduleRegist" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$nextsche_data = $data;
			
			$nswd = Date( "w" , mktime( 0,0,0, SubStr( $data[ 'sche_date' ] , 5 , 2 ) , SubStr( $data[ 'sche_date' ] , 8 , 2 ) , SubStr( $data[ 'sche_date' ] , 0 , 4 ) ) );
			$nextsche_date = Array( $data[ 'sche_date' ] , $nswd );
			
			$nextsche_code = "next";
		}
	}
	
	
}

# 出勤
$this_week = $webData->getScheDateArray();
$webData->getScheGirlList();

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] );



##########
# デザインメイン部分作成
$cmptd = $pdhtml[ $htmlFreePageCode ];


$selected_girl = "";
if ( isset( $_REQUEST[ 'girl' ] ) )
{	$selected_girl = $_REQUEST[ 'girl' ];
	
	# prof_url
	if ( in_array( $shop_data[ 'temp_num' ] , Array( 1,5 ) ) )
	{	$gprof_url = "/profile/".$gbdat[ 'photo_key' ]."/";
	} else
	{	$gprof_url = "/profile.html?girl=".$gbdat[ 'photo_key' ];
	}
	
	# head-title用
	$temp_repl_bfr = Array
	(	"1" => "%%%--girldat_name--%%%"
	,	"2" => "%%%--girldat_age--%%%"
	);
	$temp_repl_aft = Array
	(	"1" => mb_convert_encoding( $gbdat[ 'name' ] , "UTF-8" , "SJIS" )		# "%%%--girldat_name--%%%"
	,	"2" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
	);
	$title_addtional = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 1 ] , "UTF-8" , "SJIS" ) );
	
	# 新人アイコン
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
		$girl_if_newface = Str_Replace( $newface_repl_bfr , $newface_repl_aft , mb_convert_encoding( $cmptd[ 4 ] , "UTF-8" , "SJIS" ) );
	}
	
	# 属性アイコン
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
			,	 "1" => mb_convert_encoding( $iname , "UTF-8" , "SJIS" )		# "%%%--girldat_type_name--%%%"
			);
			
			$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , mb_convert_encoding( $cmptd[ 5 ] , "UTF-8" , "SJIS" ) );
			
			if ( $ic == $shop_data[ 'g_type_cnt' ] )
			{		break 1;
			}
		}
	}
	
	# 出勤情報
	if ( $nextsche_code != "" )
	{	
		$today_sche_time_st = Str_pad( $nextsche_data[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $nextsche_data[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
		$today_sche_time_ed = Str_pad( $nextsche_data[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $nextsche_data[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
		
		if ( $nextsche_code == "today" )
		{	# 本日出勤
			$temp_repl_bfr = Array
			(	"1" => "%%%--girldat_prof_url--%%%"
			,	"2" => "%%%--today_sche_time_st--%%%"
			,	"3" => "%%%--today_sche_time_ed--%%%"
			);
			$temp_repl_aft = Array
			(	"1" => $gprof_url		# "%%%--girldat_prof_url--%%%"
			,	"2" => $today_sche_time_st		# "%%%--today_sche_time_st--%%%"
			,	"3" => $today_sche_time_ed		# "%%%--today_sche_time_ed--%%%"
			);
			$girl_sche_info = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 6 ] , "UTF-8" , "SJIS" ) );
		} else
		{	# 次回出勤
			$next_sche_date_m = SubStr( $nextsche_date[ 0 ] , 5 , 2 );
			$next_sche_date_d = SubStr( $nextsche_date[ 0 ] , 8 , 2 );
			$next_sche_date_w = $weekday_arr[ $nextsche_date[ 1 ] ];
			
			$temp_repl_bfr = Array
			(	"1" => "%%%--girldat_prof_url--%%%"
			,	"2" => "%%%--today_sche_time_st--%%%"
			,	"3" => "%%%--today_sche_time_ed--%%%"
			,	"4" => "%%%--next_sche_date_m--%%%"
			,	"5" => "%%%--next_sche_date_d--%%%"
			,	"6" => "%%%--next_sche_date_w--%%%"
			);
			$temp_repl_aft = Array
			(	"1" => $gprof_url		# "%%%--girldat_prof_url--%%%"
			,	"2" => $today_sche_time_st		# "%%%--today_sche_time_st--%%%"
			,	"3" => $today_sche_time_ed		# "%%%--today_sche_time_ed--%%%"
			,	"4" => $next_sche_date_m		# "%%%--next_sche_date_m--%%%"
			,	"5" => $next_sche_date_d		# "%%%--next_sche_date_d--%%%"
			,	"6" => $next_sche_date_w		# "%%%--next_sche_date_w--%%%"
			);
			$girl_sche_info = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 7 ] , "UTF-8" , "SJIS" ) );
		}
	} else
	{	# 未定
		$temp_repl_bfr = Array
		(	"1" => "%%%--girldat_prof_url--%%%"
		);
		$temp_repl_aft = Array
		(	"1" => $gprof_url		# "%%%--girldat_prof_url--%%%"
		);
		$girl_sche_info = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 8 ] , "UTF-8" , "SJIS" ) );
	}
	
	
	# titleバー～女の子データ
	$temp_repl_bfr = Array
	(	 "1" => "%%%--girldat_prof_url--%%%"
	,	 "2" => "%%%--girldat_photo_s--%%%"
	,	 "3" => "%%%--girldat_photo_l--%%%"
	,	 "4" => "%%%--girldat_name--%%%"
	,	 "5" => "%%%--girldat_age--%%%"
	,	"11" => "%%%--girldat_size_tall--%%%"
	,	"12" => "%%%--girldat_size_bust--%%%"
	,	"13" => "%%%--girldat_size_cup--%%%"
	,	"14" => "%%%--girldat_size_waist--%%%"
	,	"15" => "%%%--girldat_size_hip--%%%"
	,	"16" => "%%%--girldat_catch_copy--%%%"
	,	"21" => "%%%--girl_if_newface--%%%"
	,	"22" => "%%%--girl_type_icon_list--%%%"
	,	"23" => "%%%--girl_sche_info--%%%"
	#,	"3" => ""
	);
	$temp_repl_aft = Array
	(	 "1" => $gprof_url		# "%%%--girldat_prof_url--%%%"
	,	 "2" => $gbdat[ 'photo_s' ]		# "%%%--girldat_photo_s--%%%"
	,	 "3" => $gbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
	,	 "4" => mb_convert_encoding( $gbdat[ 'name' ] , "UTF-8" , "SJIS" )		# "%%%--girldat_name--%%%"
	,	 "5" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
	,	"11" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
	,	"12" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
	,	"13" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
	,	"14" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
	,	"15" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
	,	"16" => mb_convert_encoding( $gbdat[ 'catch_copy' ] , "UTF-8" , "SJIS" )		# "%%%--girldat_catch_copy--%%%"
	,	"21" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
	,	"22" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
	,	"23" => $girl_sche_info		# "%%%--girl_sche_info--%%%"
	#,	"3" => ""
	);
	$page_title_bar = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 3 ] , "UTF-8" , "SJIS" ) );
	
} else
{	$title_addtional = "";
	$page_title_bar = mb_convert_encoding( $cmptd[ 2 ] , "UTF-8" , "SJIS" );
}

$iframe_url = $httpstd."/view/".$url_add_girl.$url_add_page.$url_add_article;

$cast_select_option = "\t<option value=\"\">全員</option>\n";
$cast_select_opt_only = "\t<option value=\"\">全員</option>\n";
foreach ( $girl_all as $one )
{	if ( $one[ 'photo_key' ] == $selected_girl )
	{	$selected = " selected";
	} else
	{	$selected = "";
	}
	$cast_select_option .= "\t<option value=\"".$one[ 'photo_key' ]."\"".$selected.">".$one[ 'name' ]."</option>\n";
#	$cast_select_option .= "\t<option value=\"".$one[ 'photo_key' ]."\"".$selected.">".$one[ 'name' ]." (".$one[ 'age' ].")</option>\n";
	if ( in_array( $one[ 'girl_id' ] , $entry_cast ) )
	{	$cast_select_opt_only .= "\t<option value=\"".$one[ 'photo_key' ]."\"".$selected.">".$one[ 'name' ]."</option>\n";
#	{	$cast_select_opt_only .= "\t<option value=\"".$one[ 'photo_key' ]."\"".$selected.">".$one[ 'name' ]." (".$one[ 'age' ].")</option>\n";
	}
}

$list_mode_only1 = "";
$list_mode_only2 = "";
if ( !isset( $_REQUEST[ 'article' ] )  ||  $_REQUEST[ 'article' ] == "" )
{	
	$temp_repl_bfr = Array
	(	 "4" => "%%%--cast_select_option--%%%"
	,	 "5" => "%%%--cast_select_opt_only--%%%"
	);
	$temp_repl_aft = Array
	(	 "4" => $cast_select_option		# "%%%--cast_select_option--%%%"
	,	 "5" => $cast_select_opt_only		# "%%%--cast_select_opt_only--%%%"
	);
	$list_mode_only1 = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 9 ] );
	$list_mode_only2 = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 10 ] );
	
}

$meta_robots_auto = "";
if ( $url_add_girl != ""  ||  $url_add_page != "" )
{	
	$meta_robots_auto = "	<meta name=\"robots\" content=\"noindex,nofollow\">";
	
	
}



# ##### ページャー周り
$pager_main = "";
$pager_if = "";
$pager_number_repeats = "";
if ( $cnt_all > 0 )
{	for ( $i = 1;  $i <= $page_all;  $i++ )
	{	$j = $i - 1;
		
		#if ( $i <= 4  ||  $i >= ($page_all - 3)  ||  ( $i > ($pnum -3)  &&  $i < ($pnum +3) ) )
		if	( $i == 1  ||  $i == $page_all
			  ||  ( $i > ( $pnum -3 )  &&  $i < ($pnum +3) )
			  ||  ( $pnum <= 3  &&  $i <= 5 )
			  ||  ( $pnum >= ( $page_all -2 ) &&  $i >= ( $page_all -4 ) ) 
			  ||  ( $page_all <= 7 )
			)
		{	
			if ( $i == $pnum )
			{	$temp_repl_bfr = Array
				(	"1" => "%%%--page_number--%%%"
				);
				$temp_repl_aft = Array
				(	"1" => $i		# "%%%--page_number--%%%"
				);
				$pager_number_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 15 ] , "UTF-8" , "SJIS" ) );
			} else
			{	#$pager_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/";
				$pager_url = "/photodiary/";
				if ( isset( $_REQUEST[ 'girl' ] ) )
				{	$pager_url .= $_REQUEST[ 'girl' ]."/";
				}
				if ( $i != 1 )
				{	$pager_url .= "p".$i."/";
				}
				$temp_repl_bfr = Array
				(	"1" => "%%%--page_number--%%%"
				,	"2" => "%%%--pager_url--%%%"
				);
				$temp_repl_aft = Array
				(	"1" => $i		# "%%%--page_number--%%%"
				,	"2" => $pager_url		# "%%%--pager_url--%%%"
				);
				$pager_number_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 16 ] , "UTF-8" , "SJIS" ) );
			}
		} else if ( $page_all > 7  &&  ( $i == 2  ||  $i == ($page_all -1) ) )
		{	$pager_number_repeats .= mb_convert_encoding( $cmptd[ 17 ] , "UTF-8" , "SJIS" );
		}
	}
}
$pager_to_prev = "";
if ( $page_all != 1  &&  $pnum != 1 )
{	$prev_num = $pnum - 1;
	#$pager_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/";
	$pager_url = "/photodiary/";
	if ( isset( $_REQUEST[ 'girl' ] ) )
	{	$pager_url .= $_REQUEST[ 'girl' ]."/";
	}
	if ( $prev_num != 1 )
	{	$pager_url .= "p".$prev_num."/";
	}
	$temp_repl_bfr = Array
	(	"1" => "%%%--pager_url--%%%"
	);
	$temp_repl_aft = Array
	(	"1" => $pager_url		# "%%%--pager_url--%%%"
	);
	$pager_to_prev = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 13 ] , "UTF-8" , "SJIS" ) );
}
$pager_to_next = "";
if ( $page_all != 1  &&  $pnum != $page_all )
{	$next_num = $pnum + 1;
	if ( isset( $_REQUEST[ 'girl' ] ) )
	{	#$pager_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/".$_REQUEST[ 'girl' ]."/p".$next_num."/";
		$pager_url = "/photodiary/".$_REQUEST[ 'girl' ]."/p".$next_num."/";
	} else
	{	#$pager_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/p".$next_num."/";
		$pager_url = "/photodiary/p".$next_num."/";
	}
	$temp_repl_bfr = Array
	(	"1" => "%%%--pager_url--%%%"
	);
	$temp_repl_aft = Array
	(	"1" => $pager_url		# "%%%--pager_url--%%%"
	);
	$pager_to_next = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 14 ] , "UTF-8" , "SJIS" ) );
}
$temp_repl_bfr = Array
(	"1" => "%%%--pager_number_repeats--%%%"
,	"2" => "%%%--pager_to_prev--%%%"
,	"3" => "%%%--pager_to_next--%%%"
);
$temp_repl_aft = Array
(	"1" => $pager_number_repeats		# "%%%--pager_number_repeats--%%%"
,	"2" => $pager_to_prev		# "%%%--pager_to_prev--%%%"
,	"3" => $pager_to_next		# "%%%--pager_to_next--%%%"
);
$pager_main = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 12 ] , "UTF-8" , "SJIS" ) );
if ( $page_all > 1 )
{	$pager_if = $pager_main;
}

# ##### 記事一覧
$article_repeats = "";
foreach ( $pd_list as $one )
{	
	if ( isset( $girl_data[ $one[ 'girl_id' ] ] ) )
	{
		$gdat = $girl_data[ $one[ 'girl_id' ] ];
		
		if ( in_array( $shop_data[ 'temp_num' ] , Array( 1,5 ) ) )
		{	$profile_url = "/profile/".$gdat[ 'photo_key' ]."/";
		} else
		{	$profile_url = "/profile.html?girl=".$gdat[ 'photo_key' ];
		}
		
		$article_url = "/photodiary/".$gdat[ 'photo_key' ]."/".$one[ 'url_key' ]."/";
		$article_time = Str_Replace( "-" , "/" , SubStr( $one[ 'diary_time' ] , 5 , 11 ) );
		$article_photo = "photo/".SubStr( $one[ 'diary_time' ] , 2 , 2 ).SubStr( $one[ 'diary_time' ] , 5 , 2 )."/".$one[ 'image_fn_1' ];
		if ( $one[ 'image_fn_1' ] == ""  ||  !file_exists( "/drd/".$shop_data[ 'doc_root' ]."/pd/".$article_photo ) )
		{	$article_photo_url = $httpstd."/logo.svg";
		} else
		{	$article_photo_url = $httpstd."/".$article_photo;
		}
		
		if ( $one[ 'diary_title' ] != "" )
		{	$one_diary_title = base64_decode( $one[ 'diary_title' ] );
		} else
		{	$one_diary_title = "";
		}
		
		if ( $one[ 'diary_content' ] != "" )
		{	$one_diary_content = base64_decode( $one[ 'diary_content' ] );
		} else
		{	$one_diary_content = "";
		}
		
		$temp_repl_bfr = Array
		(	"11" => "%%%--article_url--%%%"
		,	"12" => "%%%--article_title--%%%"
		,	"13" => "%%%--article_body--%%%"
		,	"14" => "%%%--article_photo_url--%%%"
		,	"21" => "%%%--article_time--%%%"
		,	"31" => "%%%--girldat_name--%%%"
		,	"32" => "%%%--girldat_age--%%%"
		,	"33" => "%%%--girldat_prof_url--%%%"
		);
		$temp_repl_aft = Array
		(	"11" => $article_url		# "%%%--article_url--%%%"
		,	"12" => $one_diary_title		# "%%%--article_title--%%%"
		,	"13" => $one_diary_content		# "%%%--article_body--%%%"
		,	"14" => $article_photo_url		# "%%%--article_photo_url--%%%"
		,	"21" => $article_time		# "%%%--article_time--%%%"
		,	"31" => $gdat[ 'name' ]		# "%%%--girldat_name--%%%"
		,	"32" => $gdat[ 'age' ]		# "%%%--girldat_age--%%%"
		,	"33" => $profile_url		# "%%%--girldat_prof_url--%%%"
		);
		$article_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 11 ] , "UTF-8" , "SJIS" ) );
		
	}
}
$article_count = "";
if ( $article_repeats == "" )
{	$article_repeats = "写メ日記が投稿されておりません。";
} else
{	
	$temp_repl_bfr = Array
	(	 "0" => "%%%--a_count_all--%%%"
	,	 "1" => "%%%--a_count_start--%%%"
	,	 "2" => "%%%--a_count_end--%%%"
	);
	$temp_repl_aft = Array
	(	 "0" => Number_format( $cnt_all )		# "%%%--article_count--%%%"
	,	 "1" => $a_count_start		# "%%%--a_count_start--%%%"
	,	 "2" => $a_count_end		# "%%%--a_count_end--%%%"
	);
	$article_count = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 18 ] , "UTF-8" , "SJIS" ) );
}




######################################### 
$mainpart_repl_bfr = Array
(	 "0" => "%%%--iframe_url--%%%"
,	 "1" => "%%%--title_addtional--%%%"
,	 "2" => "%%%--page_title_bar--%%%"
,	 "3" => "%%%--meta_robots_auto--%%%"
,	 "4" => "%%%--cast_select_option--%%%"
,	 "5" => "%%%--cast_select_opt_only--%%%"
,	 "6" => "%%%--list_mode_only1--%%%"
,	 "7" => "%%%--list_mode_only2--%%%"
,	"11" => "%%%--article_count--%%%"
,	"12" => "%%%--article_repeats--%%%"
,	"13" => "%%%--pager_main--%%%"
,	"14" => "%%%--pager_if--%%%"
);
$mainpart_repl_aft = Array
(	 "0" => $iframe_url		# "%%%--iframe_url--%%%"
,	 "1" => $title_addtional		# "%%%--title_addtional--%%%"
,	 "2" => $page_title_bar		# "%%%--page_title_bar--%%%"
,	 "3" => $meta_robots_auto		# "%%%--meta_robots_auto--%%%"
,	 "4" => $cast_select_option		# "%%%--cast_select_option--%%%"
,	 "5" => $cast_select_opt_only		# "%%%--cast_select_opt_only--%%%"
,	 "6" => $list_mode_only1		# "%%%--list_mode_only1--%%%"
,	 "7" => $list_mode_only2		# "%%%--list_mode_only2--%%%"
,	"11" => $article_count
,	"12" => $article_repeats		# "%%%--article_repeats--%%%"
,	"13" => $pager_main		# "%%%--pager_main--%%%"
,	"14" => $pager_if		# "%%%--pager_if--%%%"
);
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_utf_main.php" );
?>