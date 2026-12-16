<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_utf_app.php" );
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_pd_st.php" );

$url_add_girl = "";
$url_add_article = "";

if ( !isset( $_REQUEST[ 'article' ] )  ||  !is_numeric( $_REQUEST[ 'article' ] ) )
{	header( "Location: /photodiary/" );
		exit;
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

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] );


# ##### 日記引っ張り
$mysql->query( "set names utf8" );

# 2カ月前の1日
#$f_date = Date( "Ymd" , mktime( 0,0,0, (Date("n") - 2) , 1 , Date( "Y" )  ) );
## 91日前
#$f_date = Date( "Ymd" , strtotime( "-91 day" ) );
# 3か月前
$f_date = Date( "Ymd" , strtotime( "-3 month" ) );

if ( isset( $onedat ) )
{	unset( $onedat );
}

$clm = "*";
$tbl = "PhotoDiaryData";
$where = "diary_open = 1";
	$where .= "  AND  girl_id = ".$gbdat[ 'girl_id' ];
	$where .= "  AND  url_key = ".(int)$_REQUEST[ 'article' ];
	$where .= "  AND  diary_date >= ".$f_date;
$rtn = $mysql->select( $clm , $tbl , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$onedat = $data;
}

if ( !isset( $onedat ) )
{	header( "Location: /photodiary/".$_REQUEST[ 'girl' ]."/" );
		exit;
}

# ###### 前後記事
$clm = "url_key";
$where = "diary_open = 1";
	$where .= "  AND  girl_id = ".$gbdat[ 'girl_id' ];
	$where .= "  AND  diary_date >= ".$f_date;

if ( isset( $onedat[ 'diary_time' ] )  &&  $onedat[ 'diary_time' ] != "" )
{
	# ### 前の記事
	$where2 = "  AND  diary_time > '".$onedat[ 'diary_time' ]."'";
	$ext = " ORDER BY diary_time ASC  LIMIT 1";
	$rtn = $mysql->select( $clm , $tbl , $where.$where2 , $ext );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$prev_dat = $data;
	}
	
	# ### 次の記事
	$where2 = "  AND  diary_time < '".$onedat[ 'diary_time' ]."'";
	$ext = " ORDER BY diary_time DESC  LIMIT 1";
	$rtn = $mysql->select( $clm , $tbl , $where.$where2 , $ext );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$next_dat = $data;
	}
}

##########
# デザインメイン部分作成
$cmptd = $pdhtml[ $htmlFreePageCode ];


$selected_girl = $_REQUEST[ 'girl' ];

# prof_url
if ( in_array( $shop_data[ 'temp_num' ] , Array( 1,5 ) ) )
{	$gprof_url = "/profile/".$gbdat[ 'photo_key' ]."/";
} else
{	$gprof_url = "/profile.html?girl=".$gbdat[ 'photo_key' ];
}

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
	$girl_if_newface = Str_Replace( $newface_repl_bfr , $newface_repl_aft , mb_convert_encoding( $cmptd[ 2 ] , "UTF-8" , "SJIS" ) );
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
		
		$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , mb_convert_encoding( $cmptd[ 3 ] , "UTF-8" , "SJIS" ) );
		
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
		$girl_sche_info = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 4 ] , "UTF-8" , "SJIS" ) );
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
		$girl_sche_info = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 5 ] , "UTF-8" , "SJIS" ) );
	}
} else
{	# 未定
	$temp_repl_bfr = Array
	(	"1" => "%%%--girldat_prof_url--%%%"
	);
	$temp_repl_aft = Array
	(	"1" => $gprof_url		# "%%%--girldat_prof_url--%%%"
	);
	$girl_sche_info = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 6 ] , "UTF-8" , "SJIS" ) );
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
$page_title_bar = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 1 ] , "UTF-8" , "SJIS" ) );


# ##### 記事本体
if ( in_array( $shop_data[ 'temp_num' ] , Array( 1,5 ) ) )
{	#$profile_url = "https://".$shop_data[ 'pc_url' ]."/profile/".$gbdat[ 'photo_key' ]."/";
	$profile_url = "/profile/".$gbdat[ 'photo_key' ]."/";
} else
{	#$profile_url = "https://".$shop_data[ 'pc_url' ]."/profile.html?girl=".$gbdat[ 'photo_key' ];
	$profile_url = "/profile.html?girl=".$gbdat[ 'photo_key' ];
}


#$article_list_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/".$gbdat[ 'photo_key' ]."/";
$article_list_url = "/photodiary/".$gbdat[ 'photo_key' ]."/";
$article_time = Str_Replace( "-" , "/" , SubStr( $onedat[ 'diary_time' ] , 5 , 11 ) );
$article_photo = "/photo/".SubStr( $onedat[ 'diary_time' ] , 2 , 2 ).SubStr( $onedat[ 'diary_time' ] , 5 , 2 )."/".$onedat[ 'image_fn_1' ];
$if_photo_exists = "";
if ( $onedat[ 'image_fn_1' ] == ""  ||  !file_exists( "/drd/".$shop_data[ 'doc_root' ]."/pd/".$article_photo ) )
{	
	$article_photo_url = $httpstd."/logo.svg";
} else
{	$article_photo_url = $httpstd.$article_photo;
	
	$temp_repl_bfr = Array
	(	 "1" => "%%%--article_photo_url--%%%"
	,	"41" => "%%%--girldat_name--%%%"
	,	"42" => "%%%--girldat_age--%%%"
	);
	$temp_repl_aft = Array
	(	 "1" => $article_photo_url		# "%%%--article_photo_url--%%%"
	,	"41" => mb_convert_encoding( $gbdat[ 'name' ] , "UTF-8" , "SJIS" )		# "%%%--girldat_name--%%%"
	,	"42" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
	);
	$if_photo_exists = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 9 ] , "UTF-8" , "SJIS" ) );
}
if ( $onedat[ 'diary_title' ] != "" )
{	$one_diary_title = base64_decode( $onedat[ 'diary_title' ] );
} else
{	$one_diary_title = "";
}

if ( $onedat[ 'diary_content' ] != "" )
{	$one_diary_content = base64_decode( $onedat[ 'diary_content' ] );
	
	$one_diary_content = Str_Replace
	(	Array( "pd.yoshiwara.happiness-group.com" , " src=\"\"" )
	,	Array( "pd-yoshiwara.happiness-group.com" , " style=\"display:none;\"" )
	,	$one_diary_content
	);
} else
{	$one_diary_content = "";
}



# ##### 前の記事リンク
$if_prev_article = "";
if ( isset( $prev_dat ) )
{	#$article_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/".$gbdat[ 'photo_key' ]."/".$prev_dat[ 'url_key' ]."/";
	$article_url = "/photodiary/".$gbdat[ 'photo_key' ]."/".$prev_dat[ 'url_key' ]."/";
	$temp_repl_bfr = Array
	(	"11" => "%%%--article_url--%%%"
	);
	$temp_repl_aft = Array
	(	"11" => $article_url		# "%%%--article_url--%%%"
	);
	$if_prev_article = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 7 ] , "UTF-8" , "SJIS" ) );
}

# ##### 次の記事リンク
$if_next_article = "";
if ( isset( $next_dat ) )
{	#$article_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/".$gbdat[ 'photo_key' ]."/".$next_dat[ 'url_key' ]."/";
	$article_url = "/photodiary/".$gbdat[ 'photo_key' ]."/".$next_dat[ 'url_key' ]."/";
	$temp_repl_bfr = Array
	(	"11" => "%%%--article_url--%%%"
	);
	$temp_repl_aft = Array
	(	"11" => $article_url		# "%%%--article_url--%%%"
	);
	$if_next_article = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 8 ] , "UTF-8" , "SJIS" ) );
}


$meta_robots_auto = "";
$iframe_url = "";

######################################### 
$mainpart_repl_bfr = Array
(	 "0" => "%%%--iframe_url--%%%"
,	 "2" => "%%%--page_title_bar--%%%"
,	 "3" => "%%%--meta_robots_auto--%%%"
,	"11" => "%%%--article_list_url--%%%"
,	"12" => "%%%--if_prev_article--%%%"
,	"13" => "%%%--if_next_article--%%%"
,	"21" => "%%%--article_url--%%%"
,	"22" => "%%%--article_title--%%%"
,	"23" => "%%%--article_body--%%%"
,	"24" => "%%%--article_photo_url--%%%"
,	"25" => "%%%--if_photo_exists--%%%"
,	"31" => "%%%--article_time--%%%"
,	"41" => "%%%--girldat_name--%%%"
,	"42" => "%%%--girldat_age--%%%"
,	"43" => "%%%--girldat_prof_url--%%%"
);
$mainpart_repl_aft = Array
(	 "0" => $iframe_url		# "%%%--iframe_url--%%%"
,	 "2" => $page_title_bar		# "%%%--page_title_bar--%%%"
,	 "3" => $meta_robots_auto		# "%%%--meta_robots_auto--%%%"
,	"11" => $article_list_url		# "%%%--article_list_url--%%%"
,	"12" => $if_prev_article		# "%%%--if_prev_article--%%%"
,	"13" => $if_next_article		# "%%%--if_next_article--%%%"
,	"21" => "" #$article_url		# "%%%--article_url--%%%"
,	"22" => $one_diary_title		# "%%%--article_title--%%%"
,	"23" => $one_diary_content		# "%%%--article_body--%%%"
,	"24" => $article_photo_url		# "%%%--article_photo_url--%%%"
,	"25" => $if_photo_exists		# "%%%--if_photo_exists--%%%"
,	"31" => $article_time		# "%%%--article_time--%%%"
,	"41" => mb_convert_encoding( $gbdat[ 'name' ] , "UTF-8" , "SJIS" )		# "%%%--girldat_name--%%%"
,	"42" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
,	"43" => $profile_url		# "%%%--girldat_prof_url--%%%"
);
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_utf_main.php" );
?>