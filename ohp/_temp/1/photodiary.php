<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 

$url_add_page = "";
$url_add_girl = "";
$url_add_article = "";

if ( isset( $_REQUEST[ 'page' ] ) )
{	$url_add_page = "p".$_REQUEST[ 'page' ]."/";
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
	
	
	# 記事情報
	if ( isset( $_REQUEST[ 'article' ] )  &&  $_REQUEST[ 'article' ] != "" )
	{	
		# 2カ月前の1日
		$f_date = Date( "Ymd" , mktime( 0,0,0, (Date("n") - 2) , 1 , Date( "Y" )  ) );
		
		$where = "diary_open = 1";
			$where .= "  AND  photo_key = '".$_REQUEST[ 'girl' ]."'";
			$where .= "  AND  url_key = ".$_REQUEST[ 'article' ];
			$where .= "  AND  diary_date >= ".$f_date;
		$rtn = $mysql->select( "Count(*) as cnt" , "PhotoDiaryData" , $where );
		$cntdata = mysqli_fetch_assoc( $rtn );
		if ( $cntdata[ 'cnt' ] == 1 )
		{	$url_add_article = $_REQUEST[ 'article' ]."/";
		} else
		{	header( "Location: /photodiary/".$_REQUEST[ 'girl' ]."/" );
				exit;
		}
		
	}
	
}

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] );

# キャストselect用
$f_date = Date( "Ymd" , mktime( 0,0,0, (Date("n") - 2) , 1 , Date( "Y" )  ) );
## 91日前
#$f_date = Date( "Ymd" , strtotime( "-91 day" ) );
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
{	$cnt_all += $data[ 'cnt' ];
	$entry_cast[] = $data[ 'girl_id' ];
}
$girl_all = Array();
$clm = "girl_id,name,age,photo_key";
#$where = "girl_id in (".implode( "," , $entry_cast ).")";
$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  shop_id = ".$shop_id;
	$where .= "  AND  open_flag = 1";
$ext = " ORDER BY reading ASC";
$rtn = $mysql->select( $clm , "GirlDataBasic" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$girl_all[] = $data;
}


##########
# デザインメイン部分作成
$cmptd = $pdhtml[ $htmlFreePageCode ];


$selected_girl = "";
if ( isset( $_REQUEST[ 'girl' ] ) )
{	$selected_girl = $_REQUEST[ 'girl' ];
	
	# prof_url
	$gprof_url = "/profile/".$gbdat[ 'photo_key' ]."/";
	
	# head-title用
	$temp_repl_bfr = Array
	(	"1" => "%%%--girldat_name--%%%"
	,	"2" => "%%%--girldat_age--%%%"
	);
	$temp_repl_aft = Array
	(	"1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
	,	"2" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
	);
	$title_addtional = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 1 ] );
	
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
		$girl_if_newface = Str_Replace( $newface_repl_bfr , $newface_repl_aft , $cmptd[ 4 ] );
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
			,	 "1" => $iname		# "%%%--girldat_type_name--%%%"
			);
			
			$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 5 ] );
			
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
			$girl_sche_info = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 6 ] );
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
			$girl_sche_info = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 7 ] );
		}
	} else
	{	# 未定
		$temp_repl_bfr = Array
		(	"1" => "%%%--girldat_prof_url--%%%"
		);
		$temp_repl_aft = Array
		(	"1" => $gprof_url		# "%%%--girldat_prof_url--%%%"
		);
		$girl_sche_info = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 8 ] );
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
	,	 "4" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
	,	 "5" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
	,	"11" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
	,	"12" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
	,	"13" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
	,	"14" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
	,	"15" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
	,	"16" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
	,	"21" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
	,	"22" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
	,	"23" => $girl_sche_info		# "%%%--girl_sche_info--%%%"
	#,	"3" => ""
	);
	$page_title_bar = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 3 ] );
	
} else
{	$title_addtional = "";
	$page_title_bar = $cmptd[ 2 ];
}

$iframe_url = "https://pd.".$shop_data[ 'shop_domain' ]."/view/".$url_add_girl.$url_add_page.$url_add_article;

$cast_select_option = "\t<option value=\"\">全員</option>\n";
$cast_select_opt_only = "\t<option value=\"\">全員</option>\n";
foreach ( $girl_all as $one )
{	if ( $one[ 'photo_key' ] == $selected_girl )
	{	$selected = " selected";
	} else
	{	$selected = "";
	}
#	$cast_select_option .= "\t<option value=\"".$one[ 'photo_key' ]."\"".$selected.">".$one[ 'name' ]." (".$one[ 'age' ].")</option>\n";
	$cast_select_option .= "\t<option value=\"".$one[ 'photo_key' ]."\"".$selected.">".$one[ 'name' ]."</option>\n";
	if ( in_array( $one[ 'girl_id' ] , $entry_cast ) )
#	{	$cast_select_opt_only .= "\t<option value=\"".$one[ 'photo_key' ]."\"".$selected.">".$one[ 'name' ]." (".$one[ 'age' ].")</option>\n";
	{	$cast_select_opt_only .= "\t<option value=\"".$one[ 'photo_key' ]."\"".$selected.">".$one[ 'name' ]."</option>\n";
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
);
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>