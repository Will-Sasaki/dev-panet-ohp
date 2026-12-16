<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 

# 出勤データ用
$webData->getGirlBasicOrder();

# 新人全員
$webData->getNewfaceList( $shop_data[ 'newface' ] );

## 出勤
$this_week = $webData->getScheDateArray();
$webData->getScheGirlList();

# 速報データ
if ( !isset( $top_news_print_count )  ||  !is_numeric( $top_news_print_count ) )
{	$top_news_print_count = 3;
}
$webData->getRealTimeNewsLong( $top_news_print_count );

# 新人情報 --testing
$newface_news = Array();
	$tbl = "ShopRealTimeNews,GirlDataBasic";
	$clm = "ShopRealTimeNews.*";
	$where = "ShopRealTimeNews.shop_id = ".$shop_id;
		$where .= "  AND  ShopRealTimeNews.EFFECTIVE_FLAG = 1";
		$where .= "  AND  ShopRealTimeNews.news_genre = 6";
		$where .= "  AND  ShopRealTimeNews.news_uptime <= ".Date( "YmdHis" );
		$where .= "  AND  ShopRealTimeNews.girl1 != ''";
		$where .= "  AND  ShopRealTimeNews.girl1 = GirlDataBasic.girl_id";
		$where .= "  AND  GirlDataBasic.EFFECTIVE_FLAG = 1";
		$where .= "  AND  GirlDataBasic.open_flag = 1";
	$ext = " ORDER BY news_uptime DESC";
	$rtn = $mysql->select( $clm , $tbl , $where , $ext );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$newface_news[] = $data;
		if ( !in_array( $data[ 'girl1' ] , $webData->girl_list ) )
		{	$webData->girl_list[] = $data[ 'girl1' ];
		}
		
	}
/*
・TOP新人情報の置換システムを作る(複数＆latest)
・更新情報のlatestを作る
・最新情報のlatestを作る


SELECT
 ShopRealTimeNews.* 
FROM
 ShopRealTimeNews,GirlDataBasic 
WHERE ShopRealTimeNews.EFFECTIVE_FLAG = 1
  AND  ShopRealTimeNews.news_genre = 6
  AND  ShopRealTimeNews.girl1 != ''
  AND  ShopRealTimeNews.girl1 = GirlDataBasic.girl_id
  AND  GirlDataBasic.EFFECTIVE_FLAG = 1
  AND  GirlDataBasic.open_flag = 1
*/
	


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

# クチコミ
$webData->getGirlImpression( "all" , 2 , 0  );

$impre_gid = Array();
if ( Count( $webData->sche_on ) > 0 )
{	
	$clm = "max(contribution_time) as max_ct,girl_id";
	$where = "shop_id = ".$shop_id."  AND  process_flag = 2  AND  girl_id in (".implode( "," , $webData->sche_on ).")";
	#echo "<!-- ".$where." -->\n";
	$ext = " GROUP BY girl_id";
	$rtn = $mysql->select( $clm , "GirlImpression" , $where , $ext );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$ctime = Str_Replace( "-" , "" , SubStr( $data[ 'max_ct' ] , 0 , 10 ) );
		if ( !isset( $impre_gid[ $ctime ] ) )
		{	$impre_gid[ $ctime ] = Array();
		}
		$impre_gid[ $ctime ][] = $data[ 'girl_id' ];
	}
	krsort( $impre_gid );
}
if ( !isset( $top_sche_review_cnt ) )
{	$top_sche_review_cnt = 3;
}

$nowtime = (int)Date( "Hi" );
$review_get_all = Array();
$review_get_now = Array();
foreach ( $impre_gid as $ct => $onelist )
{	foreach ( $webData->sche_on as $oneid )
	{	if ( in_array( $oneid , $onelist )  &&  !in_array( $oneid , $review_get_all ) )
		{	$review_get_all[] = $oneid;
			
			$scdat = $webData->schedule[ $oneid ];
			$sc_st = (int)( $scdat[ 'st_h' ].Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT ) );
			$sc_ed = (int)( $scdat[ 'ed_h' ].Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT ) );
			if ( $nowtime >= $sc_st  &&  $nowtime <= $sc_ed )
			{	$review_get_now[] = $oneid;
			}
			
			if ( Count( $review_get_now ) == $top_sche_review_cnt )
			{		break 2;
			}
		}
	}
}

if ( Count( $review_get_now ) != $top_sche_review_cnt )
{	foreach ( $review_get_all as $oneid )
	{	if ( !in_array( $oneid , $review_get_now ) )
		{	$review_get_now[] = $oneid;
			if ( Count( $review_get_now ) == $top_sche_review_cnt )
			{		break;
			}
		}
	}
}

$sche_review_data = Array();
foreach ( $review_get_now as $oneid )
{	
	$where = "girl_id = ".$oneid."  AND  process_flag = 2";
	$ext = " ORDER BY contribution_time DESC,impre_id DESC LIMIT 1";
	$rtn = $mysql->select( "*" , "GirlImpression" , $where , $ext );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$data[ 'ctime' ] = $data[ 'contribution_time' ];
		$sche_review_data[] = $data;
	}
	
}




$add_gid = Array();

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


$webData->addGirlListSimple( $add_gid );

# cast詳細データ取得
$webData->getGirlDataList();

# 速報のデータのhtml化
if ( Count( $webData->rtn_data ) > 0 )
{	$webData->rtnConvertForPrint();
	$rtn_list = $webData->rtn_data;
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
$ext = " ORDER BY CostumeGirlPhoto.cgp_regist_time DESC  LIMIT 10";
#$rtn = $mysql->select( $clm , $tbl , $where , $ext );
#while ( $data = mysqli_fetch_assoc( $rtn ) )
#{	$cgp_list[] = $data;
#}


$webData->getShopOriginalSelect();

# グループ店舗
$group_shop_list = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  group_id = ".$group_id;
$rtn = $mysql->select( "*" , "ShopData" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$group_shop_list[ $data[ 'shop_id' ] ] = $data;
}


# top slider
$nowtime = Date( "YmdHis" );
$head_slider = Array();
$where = "EFFECTIVE_FLAG = 1";
$where .= "  AND  shop_id = ".$shop_id;
$where .= "  AND  (";
	$where .= " tsi_open = 1 ";
	$where .= " OR (tsi_open = 3 && tsi_st <= ".$nowtime.")";
	$where .= " OR (tsi_open = 4 && tsi_st <= ".$nowtime." && tsi_ed >  ".$nowtime.")";
	$where .= " OR (tsi_open = 5 && tsi_ed >  ".$nowtime.")";
$where .= ")";

$ext = " ORDER BY tsi_order ASC , tsi_id ASC";
$rtn = $mysql->select( "*" , "TopSliderImage" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$head_slider[] = $data;
}

# 早番遅番切り替え時間
$shift_ct = 17;
if ( isset( $shop_data[ 'time_d' ] )  &&  is_numeric( $shop_data[ 'time_d' ] )  &&  $shop_data[ 'time_d' ] != 0 )
{	$shift_ct = $shop_data[ 'time_d' ];
} else if ( isset( $shift_change_time )  &&  is_numeric( $shift_change_time )  &&  $shift_change_time != 0 )
{	$shift_ct = $shift_change_time;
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

$event_part = "";
$event_banner_repeats = "";
$event_thumb_repeats = "";

$event_limit_set = Array( 0 , 0 );

if ( isset( $cmptd[ 19 ] )  &&  Trim( $cmptd[ 19 ] ) != "" )
{
	$j = 0;
	foreach ( $webData->event_data as $onedat )
	{	
		$ev_img = $event_fp_base.$onedat[ 'image_fn' ].".jpg";
		if ( file_exists( $ev_img ) )
		{	$j++;
			if ( $onedat[ 'top_link' ] == "" )
			{	$event_link_url = $dual_domain_dir."/event.html#".$onedat[ 'event_id' ];
			} else
			{	$event_link_url = $onedat[ 'top_link' ];
			}
			$one_event_image_url = $event_url_base.$onedat[ 'image_fn' ].".jpg";
			
			$first_item_on = "";
			if ( $j == 1 )
			{	$first_item_on = "on";
			}
			
			$repl_bfr_arr = Array
			(	"0" => "%%%--event_id--%%%"
			,	"1" => "%%%--event_name--%%%"
			,	"2" => "%%%--event_image--%%%"
			,	"3" => "%%%--event_link_url--%%%"
			,	"4" => "%%%--serial_number--%%%"
			,	"5" => "%%%--first_item_on--%%%"
			);
			$repl_aft_arr = Array
			(	"0" => $onedat[ 'event_id' ]		# "%%%--event_id--%%%"
			,	"1" => $onedat[ 'event_title' ]		# "%%%--event_name--%%%"
			,	"2" => $one_event_image_url		# "%%%--event_image--%%%"
			,	"3" => $event_link_url		# "%%%--event_link_url--%%%"
			,	"4" => $j		# "%%%--serial_number--%%%"
			,	"5" => $first_item_on		# "%%%--first_item_on--%%%"
			);
			
			if ( isset( $cmptd[ 21 ] )  &&  ( $j <= $event_limit_set[ 0 ]  ||  $event_limit_set[ 0 ] == 0 ) )
			{	$event_banner_repeats .= Str_Replace( $repl_bfr_arr , $repl_aft_arr , $cmptd[ 21 ] );
			}
			if ( isset( $cmptd[ 20 ] )  &&  ( $j <= $event_limit_set[ 0 ]  ||  $event_limit_set[ 0 ] == 0 ) )
			{	$event_thumb_repeats .= Str_Replace( $repl_bfr_arr , $repl_aft_arr , $cmptd[ 20 ] );
			}
			
			if ( !isset( $event_index_data )  &&  $onedat[ 'event_disable' ] == "0" )
			{	$onedat[ 'event_image_url' ] = $one_event_image_url;
				$onedat[ 'event_link_url' ] = $event_link_url;
				$event_index_data = $onedat;
			}
			
		}
	}
	
	if ( isset( $event_index_data ) )
	{	
		$temp_repl_bfr = Array
		(	 "3" => "%%%--event_banner_repeats--%%%"
		,	 "4" => "%%%--event_thumb_repeats--%%%"
		,	"10" => "%%%--event_index_id--%%%"
		,	"11" => "%%%--event_index_name--%%%"
		,	"12" => "%%%--event_index_image--%%%"
		,	"13" => "%%%--event_index_link_url--%%%"
		#,	 "" => ""
		);
		$temp_repl_aft = Array
		(	 "3" => $event_banner_repeats		# "%%%--event_banner_repeats--%%%"
		,	 "4" => $event_thumb_repeats		# "%%%--event_thumb_repeats--%%%"
		,	"10" => $event_index_data[ 'event_id' ]		# "%%%--event_index_id"
		,	"11" => $event_index_data[ 'event_title' ]		# "%%%--event_index_name"
		,	"12" => $event_index_data[ 'event_image_url' ]		# "%%%--event_index_image"
		,	"13" => $event_index_data[ 'event_link_url' ]		# "%%%--event_index_link_url"
		);
		
		$event_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 19 ] );
	}
}





$news_part = "";
$latest_uptime = "";
$latest_title = "";
if ( isset( $rtn_list ) )
{	$news_list = "";
	
	foreach ( $rtn_list as $rtNews )
	{
		if ( isset( $rtNews[ 'girl1' ] )  &&  $rtNews[ 'girl1' ] != ""  &&  $rtNews[ 'girl1' ] != 0   &&  isset( $webData->girl_data[ $rtNews[ 'girl1' ] ][ 'photo_key' ] )   )
		{	# 一人目がいたら
			$gbdat = $webData->girl_data[ $rtNews[ 'girl1' ] ];
			
			$girldat_prof_photo_link = "";
			$girldat_prof_photo_link .= "<a href=\"".$dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]."\">";
			$girldat_prof_photo_link .= "<img src=\"".$gbdat[ 'photo_l' ]."\" width=\"170\" height=\"auto\" alt=\"".$gbdat[ 'name' ]."\" />";
			$girldat_prof_photo_link .= "</a>";
			
			if ( isset( $gbdat[ 'photo_f' ] )  &&  $gbdat[ 'photo_f' ] != "" )
			{	$photo_f = $gbdat[ 'photo_f' ];
			} else
			{	$photo_f = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_s.jpg";
			}
			
		} else
		{	$girldat_prof_photo_link = "<img src=\"".$dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_l.jpg\" width=\"170\" height=\"auto\" alt=\"".$shop_data[ 'shop_name' ]."\" />";
			
			
			$photo_f = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_s.jpg";
			
		}
		
		if ( isset( $cmptd[ 2 ] ) )
		{	
			$temp_repl_bfr = Array
			(	 "0" => "%%%--girldat_prof_photo_link--%%%"
			,	 "1" => "%%%--news_title--%%%"
			,	 "2" => "%%%--news_uptime--%%%"
			,	 "3" => "%%%--news_content--%%%"
			,	 "6" => "%%%--news_url--%%%"
			,	 "7" => "%%%--news_photo_f_url--%%%"
			);
			$temp_repl_aft = Array
			(	 "0" => $girldat_prof_photo_link		# "%%%--girldat_prof_photo_link--%%%"
			,	 "1" => $rtNews[ 'news_title' ]		# "%%%--news_title--%%%"
			,	 "2" => Str_Replace( "-" , "/" , SubStr( $rtNews[ 'news_uptime' ] , 0 , 16 ) )		# "%%%--news_uptime--%%%"
			,	 "3" => $rtNews[ 'html' ]		# "%%%--news_content--%%%"
			,	 "6" => $dual_domain_dir."/news.html#".$rtNews[ 'srtn_id' ]		# "%%%--news_url--%%%"
			,	 "7" => $photo_f		# "%%%--news_photo_f_url--%%%"
			);
			$news_list .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 2 ] );
		}
		
		if ( $latest_title == "" )
		{	$latest_uptime = Str_Replace( "-" , "/" , SubStr( $rtNews[ 'news_uptime' ] , 0 , 16 ) );
			$latest_title = $rtNews[ 'news_title' ];
			
		}
	}
	
	$temp_repl_bfr = Array
	(	 "3" => "%%%--news_list_repeats--%%%"
	,	 "8" => "%%%--latest_uptime--%%%"
	,	 "9" => "%%%--latest_title--%%%"
	#,	 "4" => "%%%--event_thumb_repeats--%%%"
	#,	 "" => ""
	);
	$temp_repl_aft = Array
	(	 "3" => $news_list		# "%%%--news_list_repeats--%%%"
	,	 "8" => $latest_uptime		# "%%%--latest_uptime--%%%"
	,	 "9" => $latest_title		# "%%%--latest_title--%%%"
	#,	 "4" => $event_thumb_repeats		# "%%%--event_thumb_repeats--%%%"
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
$latest_time = "";
$latest_body = "";
$latest_url = "";
if ( isset( $cmptd[ 3 ] )  &&  isset( $cmptd[ 4 ] ) )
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
		$topics_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 4 ] );
		
		if ( $latest_time == "" )
		{	
			$latest_time = SubStr( $onedat[ 'topics_time' ] , 11 , 8 );
			$latest_body = $topics_body;
			$latest_url = $link_url;
			
		}
		
		
	}
	
	$repl_bfr_ary = Array
	(	"0" => "%%%--topics_repeats--%%%"
	,	"1" => "%%%--latest_time--%%%"
	,	"2" => "%%%--latest_body--%%%"
	,	"3" => "%%%--latest_url--%%%"
#	,	"4" => ""
	);
	$repl_aft_ary = Array
	(	"0" => $topics_repeats
	,	"1" => $latest_time		# "%%%--latest_time--%%%"
	,	"2" => $latest_body		# "%%%--latest_body--%%%"
	,	"3" => $latest_url		# "%%%--latest_url--%%%"
#	,	"4" => ""
	);
	$topics_part = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 3 ] );
	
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

#foreach ( $nf_order as $oneid )
foreach ( $newstar as $oneid )
{	if ( isset( $webData->girl_data[ $oneid ] )  &&  in_array( $oneid , $webData->newface ) )
	{	$gbdat = $webData->girl_data[ $oneid ];
		if ( isset( $webData->girl_full[ $oneid ] ) )
		{	$gcdat = $webData->girl_full[ $oneid ];
		} else
		{	$gcdat = Array();
		}
		
		if ( !isset( $ni_latest_gbdat ) )
		{	$ni_latest_gbdat = $gbdat;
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
		
		$comment_short = $gbdat[ 'comment' ];
		if ( mb_strlen( $gbdat[ 'comment' ] , "SJIS" ) > 100 )
		{	$comment_short = mb_substr( $gbdat[ 'comment' ] , 0 , 100 , "SJIS" )."……";
		}
		
		
		if ( !isset( $gbdat[ 'icon' ] ) )
		{	$gbdat[ 'icon' ] = Array();
		}
		
		$girl_type_icon_list = "";
		if ( isset( $cmptd[ 5 ] ) )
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
					
					$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 5 ] );
					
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
		if ( isset( $cmptd[ 8 ] ) )
		{	if ( $gbdat[ 'discount_flag' ] == "1" )
			{	$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_discount_text--%%%"
				,	 "1" => "%%%--girldat_name--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $gbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
				,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				);
				$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 8 ] );
			}
		}
		
		$if_movie_link_icon = "";
		if ( isset( $cmptd[ 9 ] )  &&  $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_link' ] )  &&  $gcdat[ 'movie_link' ] != "" )
		{	
			$temp_repl_bfr = Array
			(	"0" => "%%%--movie_page_url--%%%"
			,	"1" => "%%%--movie_title--%%%"
			);
			$temp_repl_aft = Array
			(	"0" => $gcdat[ 'movie_link' ]		# "%%%--movie_page_url--%%%"
			,	"1" => $gbdat[ 'moviemsg' ]		# "%%%--movie_title--%%%"
			);
			
			$if_movie_link_icon = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 9 ] );
			
		}
		
		# 年齢非表示対応
		if ( (int)$gbdat[ 'age' ] > 17 )
		{	$girldat_mk_age = "(".$gbdat[ 'age' ].")";
			$girldat_ks_age = $gbdat[ 'age' ]."歳";
			$girldat_mk_ks_age = "(".$gbdat[ 'age' ]."歳)";
		} else
		{	$girldat_mk_age = "";
			$girldat_ks_age = "";
			$girldat_mk_ks_age = "";
		}
		
		$girl_part_temp1 = "";
		if ( isset( $cmptd[ 7 ] ) )
		{	if ( Count( $webData->sorg ) > 0 )
			{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $cmptd[ 7 ] , $oneid );
			} else
			{	$girl_part_temp1 = $cmptd[ 7 ];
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
		,	"13" => "%%%--girl_type_icon_list--%%%"
		,	"14" => "%%%--girldat_comment_short--%%%"
	#	,	"14" => "%%%--girl_today_sche_time--%%%"
		,	"15" => "%%%--girl_discount_text--%%%"
	#	,	"18" => "%%%--if_other_shop_sche--%%%"
	#	,	"21" => "%%%--girldat_today_sche_code--%%%"
	#	,	"22" => "%%%--girldat_today_sche_value--%%%"
		,	"28" => "%%%--if_movie_link_icon--%%%"
		,	"31" => "%%%--girldat_photo_f--%%%"
		,	"51" => "%%%--girldat_mk_age--%%%"
		,	"52" => "%%%--girldat_ks_age--%%%"
		,	"53" => "%%%--girldat_mk_ks_age--%%%"
		);
		$onegirl_repl_aft = Array
		(	 "0" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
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
		,	"14" => $comment_short
	#	,	"14" => $girl_today_sche_time		# "%%%--girl_today_sche_time--%%%"
		,	"15" => $girl_discount_text		# "%%%--girl_discount_text--%%%"
	#	,	"18" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
	#	,	"21" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
	#	,	"22" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
		,	"28" => $if_movie_link_icon		# "%%%--if_movie_link_icon--%%%"
		,	"31" => $gbdat[ 'photo_f' ]		# "%%%--girldat_photo_f--%%%"
		,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
		,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
		,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
		);
		
		#$newface_girl_repeats .= Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 3 ] );
		$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $girl_part_temp1 );
		
		$newface_girl_repeats .= $girl_part_temp1;
	}
}
$newface_part = Str_Replace( "%%%--newface_girl_repeats--%%%" , $newface_girl_repeats , $cmptd[ 6 ] );



$newface_info_part = "";
$newface_info_list = "";
$newface_one_pic = "";
$ni_latest_time = "";
$ni_latest_title = "";
$ni_latest_body = "";
#$ni_latest_gbdat = "";
$ni_latest_flag = 0;
foreach ( $newface_news as $onedat )
{	if ( isset( $webData->girl_data[ $onedat[ 'girl1' ] ] ) )
	{	$gbdat = $webData->girl_data[ $onedat[ 'girl1' ] ];
		
		$tmp_body = explode( "\n" , $onedat[ 'news_content' ] );
		$newface_info_body = "";
		for ( $i = 1;  $i <= 5;  $i++ )
		{	if ( Trim( $tmp_body[ $i ] ) != "" )
			{	$newface_info_body .= Str_Replace( "%%%--one_introduction_line--%%%" , Trim( $tmp_body[ $i ] ) , $cmptd[ 26 ] );
			}
		}
		
		# 年齢非表示対応
		if ( (int)$gbdat[ 'age' ] > 17 )
		{	$girldat_mk_age = "(".$gbdat[ 'age' ].")";
			$girldat_ks_age = $gbdat[ 'age' ]."歳";
			$girldat_mk_ks_age = "(".$gbdat[ 'age' ]."歳)";
		} else
		{	$girldat_mk_age = "";
			$girldat_ks_age = "";
			$girldat_mk_ks_age = "";
		}
		
		$girl_part_temp1 = "";
		if ( isset( $cmptd[ 27 ] ) )
		{
			if ( Count( $webData->sorg ) > 0 )
			{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $cmptd[ 27 ] , $onedat[ 'girl1' ] );
			} else
			{	$girl_part_temp1 = $cmptd[ 27 ];
			}
		}
		
		if ( isset( $gbdat[ 'photo_ary' ][ 0 ] )  &&  $gbdat[ 'photo_ary' ][ 0 ] != "" )
		{	$label_photo = $dual_domain_dir."/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
		} else
		{	$label_photo = $dual_domain_dir."/com/temp4/img/nophoto.jpg";
		}
		
		$temp_repl_bfr = Array
		(	 "0" => "%%%--newface_info_uptime--%%%"
		,	 "1" => "%%%--newface_info_title--%%%"
		,	 "2" => "%%%--newface_info_body--%%%"
		,	"11" => "%%%--newface_girldat_url--%%%"
		,	"12" => "%%%--newface_girldat_name--%%%"
		,	"13" => "%%%--newface_girldat_age--%%%"
		,	"14" => "%%%--newface_girldat_tall--%%%"
		,	"15" => "%%%--newface_girldat_bust--%%%"
		,	"16" => "%%%--newface_girldat_bcup--%%%"
		,	"17" => "%%%--newface_girldat_waist--%%%"
		,	"18" => "%%%--newface_girldat_hip--%%%"
		,	"19" => "%%%--newface_girldat_catchcopy--%%%"
		,	"21" => "%%%--newface_girldat_photo_s--%%%"
		,	"22" => "%%%--newface_girldat_photo_l--%%%"
		,	"23" => "%%%--newface_girldat_photo_f--%%%"
		,	"24" => "%%%--newface_girldat_photo_1--%%%"
		,	"50" => "%%%--girldat_age--%%%"
		,	"51" => "%%%--girldat_mk_age--%%%"
		,	"52" => "%%%--girldat_ks_age--%%%"
		,	"53" => "%%%--girldat_mk_ks_age--%%%"
	#	,	 "3" => 
	#	,	 "4" => 
	#	,	 "" => 
	#	,	"20" => "%%%--newface_girldat_--%%%"
	#	,	"25" => "%%%--newface_girldat_--%%%"
	#	,	"2" => "%%%--newface_girldat_--%%%"
		);
		$temp_repl_aft = Array
		(	 "0" => SubStr( Str_Replace( "-" , "/" , $onedat[ 'news_uptime' ] ) , 0 , -3 )		# "%%%--newface_info_uptime--%%%"
		,	 "1" => $onedat[ 'news_title' ]		# "%%%--newface_info_title--%%%"
		,	 "2" => $newface_info_body		# "%%%--newface_info_body--%%%"
		,	"11" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--newface_girldat_url--%%%"
		,	"12" => $gbdat[ 'name' ]		# "%%%--newface_girldat_name--%%%"
		,	"13" => $gbdat[ 'age' ]		# "%%%--newface_girldat_age--%%%"
		,	"14" => $gbdat[ 'tall' ]		# "%%%--newface_girldat_tall--%%%"
		,	"15" => $gbdat[ 'bust' ]		# "%%%--newface_girldat_bust--%%%"
		,	"16" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--newface_girldat_bcup--%%%"
		,	"17" => $gbdat[ 'waist' ]		# "%%%--newface_girldat_waist--%%%"
		,	"18" => $gbdat[ 'hip' ]		# "%%%--newface_girldat_hip--%%%"
		,	"19" => $gbdat[ 'catch_copy' ]		# "%%%--newface_girldat_catchcopy--%%%"
		,	"21" => $gbdat[ 'photo_s' ]		# "%%%--newface_girldat_photo_s--%%%"
		,	"22" => $gbdat[ 'photo_l' ]		# "%%%--newface_girldat_photo_l--%%%"
		,	"23" => $gbdat[ 'photo_f' ]		# "%%%--newface_girldat_photo_f--%%%"
		,	"24" => $label_photo		# "%%%--newface_girldat_photo_1--%%%"
		,	"50" => $gbdat[ 'age' ]		# "%%%--newface_girldat_age--%%%"
		,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
		,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
		,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
		);
		$newface_info_list .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $girl_part_temp1 );
		
		
		if ( $ni_latest_flag == 0 )
		{	
			$ni_latest_time = SubStr( Str_Replace( "-" , "/" , $onedat[ 'news_uptime' ] ) , 0 , -3 );
			$ni_latest_title = $onedat[ 'news_title' ];
			$ni_latest_body = $newface_info_body;
			$ni_latest_gbdat = $gbdat;
			
			$ni_latest_flag = 1;
			
			if ( isset( $cmptd[ 36 ] ) )
			{	
				
				if ( isset( $ni_latest_gbdat[ 'photo_ary' ][ 0 ] )  &&  $ni_latest_gbdat[ 'photo_ary' ][ 0 ] != "" )
				{	$label_photo = $dual_domain_dir."/photo/".$ni_latest_gbdat[ 'photo_key' ]."/".$ni_latest_gbdat[ 'photo_ary' ][ 0 ].".jpg";
					
				} else
				{	$label_photo = $dual_domain_dir."/com/temp4/img/nophoto.jpg";
				}
				
				# 年齢非表示対応
				if ( (int)$ni_latest_gbdat[ 'age' ] > 17 )
				{	$girldat_mk_age = "(".$ni_latest_gbdat[ 'age' ].")";
					$girldat_ks_age = $ni_latest_gbdat[ 'age' ]."歳";
					$girldat_mk_ks_age = "(".$ni_latest_gbdat[ 'age' ]."歳)";
				} else
				{	$girldat_mk_age = "";
					$girldat_ks_age = "";
					$girldat_mk_ks_age = "";
				}
				
				$repl_bfr_ary = Array
				(	"11" => "%%%--latest_girldat_url--%%%"
				,	"12" => "%%%--latest_girldat_name--%%%"
				,	"13" => "%%%--latest_girldat_age--%%%"
				,	"14" => "%%%--latest_girldat_tall--%%%"
				,	"15" => "%%%--latest_girldat_bust--%%%"
				,	"16" => "%%%--latest_girldat_bcup--%%%"
				,	"17" => "%%%--latest_girldat_waist--%%%"
				,	"18" => "%%%--latest_girldat_hip--%%%"
				,	"19" => "%%%--latest_girldat_catchcopy--%%%"
				,	"21" => "%%%--latest_girldat_photo_s--%%%"
				,	"22" => "%%%--latest_girldat_photo_l--%%%"
				,	"23" => "%%%--latest_girldat_photo_f--%%%"
				,	"24" => "%%%--latest_girldat_photo_1--%%%"
				,	"51" => "%%%--latest_girldat_mk_age--%%%"
				,	"52" => "%%%--latest_girldat_ks_age--%%%"
				,	"53" => "%%%--latest_girldat_mk_ks_age--%%%"
				);
				$repl_aft_ary = Array
				(	"11" => $dual_domain_dir."/profile.html?girl=".$ni_latest_gbdat[ 'photo_key' ]		# "%%%--latest_girldat_url--%%%"
				,	"12" => $ni_latest_gbdat[ 'name' ]		# "%%%--latest_girldat_name--%%%"
				,	"13" => $ni_latest_gbdat[ 'age' ]		# "%%%--latest_girldat_age--%%%"
				,	"14" => $ni_latest_gbdat[ 'tall' ]		# "%%%--latest_girldat_tall--%%%"
				,	"15" => $ni_latest_gbdat[ 'bust' ]		# "%%%--latest_girldat_bust--%%%"
				,	"16" => $bustCup_list[ $ni_latest_gbdat[ 'bcup' ] ]		# "%%%--latest_girldat_bcup--%%%"
				,	"17" => $ni_latest_gbdat[ 'waist' ]		# "%%%--latest_girldat_waist--%%%"
				,	"18" => $ni_latest_gbdat[ 'hip' ]		# "%%%--latest_girldat_hip--%%%"
				,	"19" => $ni_latest_gbdat[ 'catch_copy' ]		# "%%%--latest_girldat_catchcopy--%%%"
				,	"21" => $ni_latest_gbdat[ 'photo_s' ]		# "%%%--latest_girldat_photo_s--%%%"
				,	"22" => $ni_latest_gbdat[ 'photo_l' ]		# "%%%--latest_girldat_photo_l--%%%"
				,	"23" => $ni_latest_gbdat[ 'photo_f' ]		# "%%%--latest_girldat_photo_f--%%%"
				,	"24" => $label_photo		# "%%%--latest_girldat_photo_1--%%%"
				,	"50" => $ni_latest_gbdat[ 'age' ]		# "%%%--newface_girldat_age--%%%"
				,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
				,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
				,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
				);
				$newface_one_pic = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 36 ] );
				
			}
			
			
		}
		
	}
}

#if ( isset( $ni_latest_gbdat ) )
if ( isset( $cmptd[ 25 ] )  &&  isset( $ni_latest_gbdat ) )
{	
	if ( isset( $ni_latest_gbdat[ 'photo_ary' ][ 0 ] )  &&  $ni_latest_gbdat[ 'photo_ary' ][ 0 ] != "" )
	{	$label_photo = $dual_domain_dir."/photo/".$ni_latest_gbdat[ 'photo_key' ]."/".$ni_latest_gbdat[ 'photo_ary' ][ 0 ].".jpg";
		
	} else
	{	$label_photo = $dual_domain_dir."/com/temp4/img/nophoto.jpg";
	}
	
	# 年齢非表示対応
	if ( (int)$ni_latest_gbdat[ 'age' ] > 17 )
	{	$girldat_mk_age = "(".$ni_latest_gbdat[ 'age' ].")";
		$girldat_ks_age = $ni_latest_gbdat[ 'age' ]."歳";
		$girldat_mk_ks_age = "(".$ni_latest_gbdat[ 'age' ]."歳)";
	} else
	{	$girldat_mk_age = "";
		$girldat_ks_age = "";
		$girldat_mk_ks_age = "";
	}
	
	if ( Count( $webData->sorg ) > 0 )
	{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $cmptd[ 25 ] , $ni_latest_gbdat[ 'girl_id' ] );
	} else
	{	$girl_part_temp1 = $cmptd[ 25 ];
	}
	
	$temp_repl_bfr = Array
	(	 "0" => "%%%--newface_info_list--%%%"
	,	 "1" => "%%%--newface_latest_uptime--%%%"
	,	 "2" => "%%%--newface_latest_title--%%%"
	,	 "3" => "%%%--newface_latest_body--%%%"
	,	"11" => "%%%--latest_girldat_url--%%%"
	,	"12" => "%%%--latest_girldat_name--%%%"
	,	"13" => "%%%--latest_girldat_age--%%%"
	,	"14" => "%%%--latest_girldat_tall--%%%"
	,	"15" => "%%%--latest_girldat_bust--%%%"
	,	"16" => "%%%--latest_girldat_bcup--%%%"
	,	"17" => "%%%--latest_girldat_waist--%%%"
	,	"18" => "%%%--latest_girldat_hip--%%%"
	,	"19" => "%%%--latest_girldat_catchcopy--%%%"
	,	"21" => "%%%--latest_girldat_photo_s--%%%"
	,	"22" => "%%%--latest_girldat_photo_l--%%%"
	,	"23" => "%%%--latest_girldat_photo_f--%%%"
	,	"24" => "%%%--latest_girldat_photo_1--%%%"
	,	"50" => "%%%--girldat_age--%%%"
	,	"51" => "%%%--latest_girldat_mk_age--%%%"
	,	"52" => "%%%--latest_girldat_ks_age--%%%"
	,	"53" => "%%%--latest_girldat_mk_ks_age--%%%"
	);
	$temp_repl_aft = Array
	(	 "0" => $newface_info_list		# "%%%--newface_info_list--%%%"
	,	 "1" => $ni_latest_time		# "%%%--newface_latest_uptime--%%%"
	,	 "2" => $ni_latest_title		# "%%%--newface_latest_title--%%%"
	,	 "3" => $ni_latest_body		# "%%%--newface_latest_body--%%%"
	,	"11" => $dual_domain_dir."/profile.html?girl=".$ni_latest_gbdat[ 'photo_key' ]		# "%%%--latest_girldat_url--%%%"
	,	"12" => $ni_latest_gbdat[ 'name' ]		# "%%%--latest_girldat_name--%%%"
	,	"13" => $ni_latest_gbdat[ 'age' ]		# "%%%--latest_girldat_age--%%%"
	,	"14" => $ni_latest_gbdat[ 'tall' ]		# "%%%--latest_girldat_tall--%%%"
	,	"15" => $ni_latest_gbdat[ 'bust' ]		# "%%%--latest_girldat_bust--%%%"
	,	"16" => $bustCup_list[ $ni_latest_gbdat[ 'bcup' ] ]		# "%%%--latest_girldat_bcup--%%%"
	,	"17" => $ni_latest_gbdat[ 'waist' ]		# "%%%--latest_girldat_waist--%%%"
	,	"18" => $ni_latest_gbdat[ 'hip' ]		# "%%%--latest_girldat_hip--%%%"
	,	"19" => $ni_latest_gbdat[ 'catch_copy' ]		# "%%%--latest_girldat_catchcopy--%%%"
	,	"21" => $ni_latest_gbdat[ 'photo_s' ]		# "%%%--latest_girldat_photo_s--%%%"
	,	"22" => $ni_latest_gbdat[ 'photo_l' ]		# "%%%--latest_girldat_photo_l--%%%"
	,	"23" => $ni_latest_gbdat[ 'photo_f' ]		# "%%%--latest_girldat_photo_f--%%%"
	,	"24" => $label_photo		# "%%%--latest_girldat_photo_1--%%%"
	,	"50" => $ni_latest_gbdat[ 'age' ]		# "%%%--newface_girldat_age--%%%"
	,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
	,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
	,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
	);
	$newface_info_part .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $girl_part_temp1 );
}


/*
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
*/



$scheEL[1] = Array();
$scheEL[2] = Array();

foreach ( $webData->sche_on as $oneid )
{	if ( $webData->schedule[ $oneid ][ 'st_h' ] < $shift_ct  ||  $webData->schedule[ $oneid ][ 'st_h' ] == 77 )
	{	$scheEL[1][] = $oneid;
	}
	
	if ( $webData->schedule[ $oneid ][ 'ed_h' ] > $shift_ct  ||  $webData->schedule[ $oneid ][ 'ed_h' ] == 0 )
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
				,	$cmptd[ 17 ]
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
				
				$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 5 ] );
				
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
		if ( isset( $cmptd[ 12 ] ) )
		{	if ( $gbdat[ 'discount_flag' ] == "1" )
			{	$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_discount_text--%%%"
				,	 "1" => "%%%--girldat_name--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $gbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
				,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				);
				$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 12 ] );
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
			} else if ( $scdat[ 'ed_h' ] == 0 )
			{	$sctime .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			} else
			{	$sctime .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			}
		}
		
		$if_other_shop_sche = "";
		if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] ) || isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 13 ] ) )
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
			$if_other_shop_sche = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 13 ] );
			
			$girldat_today_sche_code = "2";
			if ( isset( $cmptd[ 15 ] ) )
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
				$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 15 ] );
				
			}
			
			
			
		} else if ( isset( $cmptd[ 14 ] ) )
		{	
			$girldat_today_sche_code = "1";
			$temp_repl_bfr = Array
			(	"0" => "%%%--today_sche_time--%%%"
			,	"1" => "%%%--girldat_prof_url--%%%"
			);
			$temp_repl_aft = Array
			(	"0" => $sctime		# "%%%--today_sche_time--%%%"
			,	"1" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
			);
			$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 14 ] );
			
		}
		
		
		$if_movie_link_icon = "";
		if ( isset( $cmptd[ 16 ] )  &&  $gbdat[ 'movie_open' ] == "1"  &&  isset( $gcdat[ 'movie_link' ] )  &&  $gcdat[ 'movie_link' ] != "" )
		{	
			$temp_repl_bfr = Array
			(	"0" => "%%%--movie_page_url--%%%"
			,	"1" => "%%%--movie_title--%%%"
			);
			$temp_repl_aft = Array
			(	"0" => $gcdat[ 'movie_link' ]		# "%%%--movie_page_url--%%%"
			,	"1" => $gbdat[ 'moviemsg' ]		# "%%%--movie_title--%%%"
			);
			
			$if_movie_link_icon = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 16 ] );
			
		}
		
		$update_icon = "";
		if ( $cmptd[ 18 ] )
		{	if ( in_array( $oneid , $update_cast ) )
			{	$update_icon = $cmptd[ 18 ];
			}
		}
		
		
		if ( isset( $gbdat[ 'photo_ary' ][ 0 ] )  &&  $gbdat[ 'photo_ary' ][ 0 ] != "" )
		{	$label_photo = $dual_domain_dir."/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
			
		} else
		{	$label_photo = $dual_domain_dir."/com/temp4/img/nophoto.jpg";
		}
		
		# 性病検査日
		$if_hygiene_date = "";
		if ( isset( $cmptd[ 31 ] )  &&  Trim( $cmptd[ 31 ] ) != "" )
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
					$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 31 ] );
				}
				
			}
		}
		
		# 年齢非表示対応
		if ( (int)$gbdat[ 'age' ] > 17 )
		{	$girldat_mk_age = "(".$gbdat[ 'age' ].")";
			$girldat_ks_age = $gbdat[ 'age' ]."歳";
			$girldat_mk_ks_age = "(".$gbdat[ 'age' ]."歳)";
		} else
		{	$girldat_mk_age = "";
			$girldat_ks_age = "";
			$girldat_mk_ks_age = "";
		}
		
		$girl_part_temp1 = "";
		if ( isset( $cmptd[ 11 ] ) )
		{	if ( Count( $webData->sorg ) > 0 )
			{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $cmptd[ 11 ] , $oneid );
			} else
			{	$girl_part_temp1 = $cmptd[ 11 ];
			}
		}
		
		$schedule_today_memo[ $oneid ] = $sctime;
		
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
		,	"30" => "%%%--girldat_girl_key--%%%"
		,	"31" => "%%%--girl_update_icon--%%%"
		,	"40" => "%%%--if_hygiene_date--%%%"
		,	"41" => "%%%--girldat_photo_1--%%%"
		,	"51" => "%%%--girldat_mk_age--%%%"
		,	"52" => "%%%--girldat_ks_age--%%%"
		,	"53" => "%%%--girldat_mk_ks_age--%%%"
		);
		$onegirl_repl_aft = Array
		(	 "0" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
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
		,	"30" => $gbdat[ 'photo_key' ]		# "%%%--girldat_girl_key--%%%"
		,	"31" => $update_icon		# "%%%--girl_update_icon--%%%"
		,	"40" => $if_hygiene_date
		,	"41" => $label_photo		# "%%%--girldat_photo_1--%%%"
		,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
		,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
		,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
		);
		
		#$schedule_girl_repeats .= Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 5 ] );
		$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $girl_part_temp1 );
		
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
$schedule_part = Str_Replace( $schedule_repl_bfr , $schedule_repl_aft , $cmptd[ 10 ] );


/*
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
*/
$voice_part = "";
$voice_list_repeats = "";
$voice_sche_repeats = "";
if ( isset( $cmptd[ 22 ] ) )
{	
	$voice_all = Array();
	$voice_voice = Array();
	$voice_sche = Array();
	foreach ( $sche_review_data as $oneimp )
	{	$voice_all[] = $oneimp;
		$voice_sche[] = $oneimp[ 'impre_id' ];
	}
	foreach ( $webData->impre as $oneimp )
	{	$voice_all[] = $oneimp;
		$voice_voice[] = $oneimp[ 'impre_id' ];
	}
	
	
		#foreach ( $webData->impre as $onedat )
		foreach ( $voice_all as $onedat )
		{	if ( isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
			{	$gbdat = $webData->girl_data[ $onedat[ 'girl_id' ] ];
				
				if ( isset( $webData->girl_full[ $oneid ] ) )
				{	$gcdat = $webData->girl_full[ $oneid ];
				}
				if ( !isset( $gbdat[ 'icon' ] ) )
				{	$gbdat[ 'icon' ] = Array();
				}
				
				$girl_type_icon_list = "";
				if ( isset( $cmptd[ 5 ] ) )
				{	# girl_type_icon_list
					foreach ( $gbdat[ 'icon' ] as $oneiid )
					{	$icon_fn = $dual_domain_dir."/com/temp".$shop_data[ 'temp_3' ]."/img/type_icon/sicon_".$oneiid.".png";
						$girl_type_icon_list .= Trim( Str_Replace
							(	Array( "%%%--girldat_type_code--%%%" , "%%%--girldat_type_name--%%%" )
							#,	Array("/".$icon_fn , $webData->icon_name[ $oneiid ])
							,	Array( $oneiid , $webData->icon_name[ $oneiid ] )
							,	$cmptd[ 5 ]
							) );
					}
				}
				$voice_point_repeat = "";
				if ( isset( $cmptd[ 24 ] )  &&  $onedat[ 'impre_point' ] != 0 )
				{	for ( $i = 1;  $i <= $onedat[ 'impre_point' ];  $i++ )
					{	$voice_point_repeat .= $cmptd[ 24 ];
					}
				}
				
				$voice_point_star = "";
				for ( $i = 1;  $i <= 5;  $i++ )
				{	if ( $i <= $onedat[ 'impre_point' ] )
					{	$voice_point_star .= "★";
					} else
					{	$voice_point_star .= "☆";
					}
				}
				
				
				# 年齢非表示対応
				if ( (int)$gbdat[ 'age' ] > 17 )
				{	$girldat_mk_age = "(".$gbdat[ 'age' ].")";
					$girldat_ks_age = $gbdat[ 'age' ]."歳";
					$girldat_mk_ks_age = "(".$gbdat[ 'age' ]."歳)";
				} else
				{	$girldat_mk_age = "";
					$girldat_ks_age = "";
					$girldat_mk_ks_age = "";
				}
				
				
				if ( Count( $webData->sorg ) > 0 )
				{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $cmptd[ 23 ] , $onedat[ 'girl_id' ] );
				} else
				{	$girl_part_temp1 = $cmptd[ 23 ];
				}
				
				### 一括置換データ
				$temp_repl_bfr = Array
				(	 "0" => "%%%--girldat_prof_url--%%%"
				,	 "1" => "%%%--girldat_mini_photo--%%%"
				,	 "2" => "%%%--girldat_list_photo--%%%"
				,	 "3" => "%%%--girldat_name--%%%"
				,	 "4" => "%%%--girldat_age--%%%"
				,	 "5" => "%%%--girldat_size_tall--%%%"
				,	 "6" => "%%%--girldat_size_bust--%%%"
				,	 "7" => "%%%--girldat_size_cup--%%%"
				,	 "8" => "%%%--girldat_size_waist--%%%"
				,	 "9" => "%%%--girldat_size_hip--%%%"
				,	"10" => "%%%--girl_type_icon_list--%%%"
				,	"11" => "%%%--girldat_catch_copy--%%%"
				,	"12" => "%%%--girldat_girl_key--%%%"
				,	"13" => "%%%--voice_count--%%%"
				,	"14" => "%%%--voice_title--%%%"
				,	"15" => "%%%--voice_body--%%%"
				,	"16" => "%%%--voice_name--%%%"
				,	"17" => "%%%--voice_point_num--%%%"
				,	"18" => "%%%--voice_point_repeat--%%%"
				,	"19" => "%%%--voice_date--%%%"
				,	"20" => "%%%--voice_post_url--%%%"
				,	"31" => "%%%--voice_point_star--%%%"
				,	"51" => "%%%--girldat_mk_age--%%%"
				,	"52" => "%%%--girldat_ks_age--%%%"
				,	"53" => "%%%--girldat_mk_ks_age--%%%"
				);
				$temp_repl_aft = Array
				(	 "0" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
				,	 "1" => $gbdat[ 'photo_s' ]		# "%%%--girldat_mini_photo--%%%"
				,	 "2" => $gbdat[ 'photo_l' ]		# "%%%--girldat_list_photo--%%%"
				,	 "3" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
				,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
				,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
				,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
				,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
				,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
				,	"10" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
				,	"11" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
				,	"12" => $gbdat[ 'photo_key' ]		# "%%%--girldat_girl_key--%%%"
				,	"13" => "" #$vcnt		# "%%%--voice_count--%%%"
				,	"14" => $onedat[ 'impre_title' ]		# "%%%--voice_title--%%%"
				,	"15" => $onedat[ 'impre_content' ]		# "%%%--voice_body--%%%"
				,	"16" => $onedat[ 'guest_name' ]		# "%%%--voice_name--%%%"
				,	"17" => $onedat[ 'impre_point' ]		# "%%%--voice_point_num--%%%"
				,	"18" => $voice_point_repeat		# "%%%--voice_point_repeat--%%%"
				,	"19" => Str_Replace( "-" , "/" , SubStr( $onedat[ 'ctime' ] , 5 , 5 ) )		# "%%%--voice_date--%%%"
				,	"20" => $dual_domain_dir."/review_post.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--voice_post_url--%%%"
				,	"31" => $voice_point_star		# "%%%--voice_point_star--%%%"
				,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
				,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
				,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
				);
				
				if ( in_array( $onedat[ 'impre_id' ] , $voice_voice ) )
				{	$voice_list_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $girl_part_temp1 );
				}
				if ( in_array( $onedat[ 'impre_id' ] , $voice_sche ) )
				{	$voice_sche_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $girl_part_temp1 );
				}
				
			}
		}
	
	
	
	$voice_repl_bfr = Array
	(	 "0" => "%%%--voice_list_repeats--%%%"
	,	 "1" => "%%%--voice_sche_repeats--%%%"
	);
	$voice_repl_aft = Array
	(	 "0" => $voice_list_repeats		# "%%%--schedule_girl_repeats--%%%"
	,	 "1" => $voice_sche_repeats		# "%%%--day_sche_girl_count--%%%"
	);
	$voice_part = Str_Replace( $voice_repl_bfr , $voice_repl_aft , $cmptd[ 22 ] );
}



# recommend
$recommend_part = "";
if ( Count( $recommend_list ) > 0  &&  isset( $cmptd[ 32 ] ) )
{	$recommend_girl_repeats = "";
	$recommend_girl_repeats_2 = "";
	$nfdots_repeats = "";
	$rgcnt = 0;
	if ( isset( $cmptd[ 33 ] ) )
	{	
		foreach ( $recommend_list as $onedat )
		{	$oneid = $onedat[ 'girl_id' ];
			if ( isset( $webData->girl_data[ $oneid ] )  &&  isset( $webData->girl_data[ $oneid ][ 'photo_key' ] )  &&  $webData->girl_data[ $oneid ][ 'photo_key' ] != "" )
			{	$gbdat = $webData->girl_data[ $oneid ];
				$rgcnt++;
				
				if ( isset( $gbdat[ 'photo_ary' ][ 0 ] )  &&  $gbdat[ 'photo_ary' ][ 0 ] != "" )
				{	$label_photo = $dual_domain_dir."/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
				} else
				{	$label_photo = $dual_domain_dir."/com/temp4/img/nophoto.jpg";
				}
				
				$girl_if_newface = "";
				if ( in_array( $gbdat[ 'girl_id' ] , $webData->newface )  &&  isset( $cmptd[ 34 ] ) )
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
					$girl_if_newface = Str_Replace( $newface_repl_bfr , $newface_repl_aft , $cmptd[ 34 ] );
				}
				
				$sctime = "";
				if ( isset( $schedule_today_memo[ $oneid ] )  &&  isset( $cmptd[ 35 ] ) )
				{	
					$sctime = Str_Replace( "%%%--girl_today_sche_time--%%%" , $schedule_today_memo[ $oneid ] , $cmptd[ 35 ] );
				}
				
				$girl_type_icon_list = "";
				if ( isset( $cmptd[ 5 ] ) )
				{	# girl_type_icon_list
					
					$ic = 0;
					#foreach ( $webData->icon_name as $oneic => $iname )
					#{
					if ( !isset( $gbdat[ 'icon' ] ) )
					{	$gbdat[ 'icon' ] = Array();
					}
					
					if ( is_array( $gbdat[ 'icon' ] ) )
					{	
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
								
								$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 5 ] );
								
								if ( $ic == $shop_data[ 'g_type_cnt' ] )
								{		break 1;
								}
							}
						}
					} else if ( $_SERVER[ 'REMOTE_ADDR' ] == "42.148.143.159" )
					{	var_dump( $gbdat[ 'icon' ] );
						
						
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
				(	"10" => "%%%--girldat_photo_1--%%%"
				,	"11" => "%%%--girldat_prof_url--%%%"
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
				,	"30" => "%%%--girl_recommend_comment--%%%"
				,	"40" => "%%%--girl_type_icon_list--%%%"
				,	"42" => "%%%--rg_order_num--%%%"
				,	"43" => "%%%--girldat_photo_f--%%%"
				);
				$onegirl_repl_aft = Array
				(	"10" => $label_photo
				,	"11" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]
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
				,	"42" => $rgcnt
				,	"43" => $gbdat[ 'photo_f' ]
				);
				
				$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 33 ] );
				$girl_part_temp2 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 36 ] );
				
				if ( Count( $webData->sorg ) > 0 )
				{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
					$girl_part_temp2 = $webData->replaceShopOriginalSelect( $girl_part_temp2 , $oneid );
				}
				$recommend_girl_repeats .= $girl_part_temp1;
				$recommend_girl_repeats_2 .= $girl_part_temp2;
				
				if ( $rgcnt == 1 )
				{	$nfdots_repeats .= "<i class=\"on\"></i>";
				} else
				{	$nfdots_repeats .= "<i></i>";
				}
				
			}
		}
	}
	
	$recommend_part = Str_Replace
	(	Array
		(	"%%%--recommend_girl_repeats--%%%"
		,	"%%%--recommend_girl_repeats_2--%%%"
		,	"%%%--nfdots_repeats--%%%"
		)
	,	Array
		(	$recommend_girl_repeats
		,	$recommend_girl_repeats_2
		,	$nfdots_repeats
		)
	,	$cmptd[ 32 ]
	);
	
}



$if_modal_information = "";
$if_modal_fadein = "";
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
				,	 "5" => Str_Replace( "\n" , "<br>" , $onedat[ 'free_text' ] )		# "%%%--mi_free_text--%%%"
				,	 "9" => $onedat[ 'mi_key' ]		# "%%%--mi_key--%%%"
				,	"10" => $cust_key		# "%%%--user_key--%%%"
				);
				$if_modal_information = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 28 ] );
				
				
				
			} else if ( $onedat[ 'mi_mode' ] == "3" )
			{	$gbdat = $webData->girl_data[ $onedat[ 'girl_id' ] ];
				
				$mi_type_name = Array
				(	"1" => "新人"
				,	"3" => "即姫"
				,	"5" => "おススメ"
				#,	"4" => ""
				);
				
				$tmp_dr = "/drd/".$shop_data[ 'doc_root' ]."/www";
				$tmp_nf = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_f.jpg";
				$tmp_ns = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_s.jpg";
				
				if ( $gbdat[ 'photo_f' ] != $tmp_nf )
				{	$girl_photo = $gbdat[ 'photo_f' ];
				} else if ( $gbdat[ 'photo_s' ] != $tmp_ns )
				{	$girl_photo = $gbdat[ 'photo_s' ];
				} else if ( file_exists( $tmp_dr.$tmp_nf ) )
				{	$girl_photo = $tmp_nf;
				} else
				{	$girl_photo = $tmp_ns;
				}
				
				$girl_url = $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ];
				
				if ( $onedat[ 'link_target' ] == "3" )
				{	$link_script = "window.open( \"".$onedat[ 'link_url' ]."\" );";
					$link_mode = "3";
				} else
				{	$link_script = "window.location.href( \"".$onedat[ 'link_url' ]."\" );";
					$link_mode = "1";
				}
				
				# 年齢非表示対応
				if ( (int)$gbdat[ 'age' ] > 17 )
				{	$girldat_mk_age = "(".$gbdat[ 'age' ].")";
					$girldat_ks_age = $gbdat[ 'age' ]."歳";
					$girldat_mk_ks_age = "(".$gbdat[ 'age' ]."歳)";
				} else
				{	$girldat_mk_age = "";
					$girldat_ks_age = "";
					$girldat_mk_ks_age = "";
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
				,	"51" => "%%%--girldat_mk_age--%%%"
				,	"52" => "%%%--girldat_ks_age--%%%"
				,	"53" => "%%%--girldat_mk_ks_age--%%%"
				#,	"8" => "%%%--girldat_age--%%%"
				);
				$repl_aft_ary = Array
				(	 "0" => $mi_type_name[ $onedat[ 'mi_type' ] ]		# "%%%--mi_type--%%%"
				,	 "1" => $girl_url		# "%%%--mi_link_url--%%%"
				,	 "2" => $link_mode		# "%%%--mi_link_mode--%%%"
				,	 "3" => $onedat[ 'link_text' ]		# "%%%--mi_link_text--%%%"
				,	 "4" => $girl_photo		# "%%%--mi_img_url--%%%"
				,	 "5" => Str_Replace( "\n" , "<br>" , $onedat[ 'free_text' ] )		# "%%%--mi_free_text--%%%"
				,	 "9" => $onedat[ 'mi_key' ]		# "%%%--mi_key--%%%"
				,	"10" => $cust_key		# "%%%--user_key--%%%"
				,	"11" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				,	"12" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
				,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
				,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
				,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"
				);
				$if_modal_information = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 29 ] );
				
			}
			
			$modal_chk = "1";
			
			$if_modal_fadein  = "	$('.modal').fadeIn();";
			$if_modal_fadein .= "return false;";
			
		}
		
	}
}


$slider_part = "";
$slider_link_list = "";
$slider_on = 0;
$pc_slider_repeats = "";
$sp_slider_repeats = "";
if ( isset( $cmptd[ 30 ] )  &&  Count( $head_slider ) > 0 )
{	foreach ( $head_slider as $onedat )
	{	$serial_number = Str_pad( $onedat[ 'tsi_order' ] , 2 , "0" , STR_PAD_LEFT );
		$slider_on++;
		$serial_number = Str_pad( $slider_on , 2 , "0" , STR_PAD_LEFT );
		$slider_link_list .= "\t\t<a href=\"".$onedat[ 'tsi_link' ]."\" class=\"img".$serial_number."\"></a>\n";
		
		$repl_bfr_ary = Array
		(	"1" => "%%%--slider_image_file--%%%"
		,	"2" => "%%%--slider_serial_number--%%%"
		);
		
		$repl_aft_ary = Array
		(	"1" => $dual_domain_dir."/images/topslide/".$onedat[ 'tsi_key' ]."_l.".$onedat[ 'tsi_ext_l' ]		# "%%%--slider_image_file--%%%"
		,	"2" => $serial_number		# "%%%--slider_serial_number--%%%"
		);
		$pc_slider_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 30 ] );
		
		$repl_aft_ary = Array
		(	"1" => $dual_domain_dir."/images/topslide/".$onedat[ 'tsi_key' ]."_s.".$onedat[ 'tsi_ext_s' ]		# "%%%--slider_image_file--%%%"
		,	"2" => $serial_number		# "%%%--slider_serial_number--%%%"
		);
		$sp_slider_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 30 ] );
		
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
if ( isset( $cmptd[ 29 ] )  )
{	$slider_part = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 29 ] );
}
#$slider_part = $cmptd[ 1 ];



if ( !isset( $timer_html[ 1 ] ) )
{	$timer_html[ 1 ] = "";
}


$mainpart_repl_bfr = Array
(	 "0" => "%%%--news_part--%%%"
,	 "1" => "%%%--newface_part--%%%"
,	 "2" => "%%%--schedule_part--%%%"
,	 "3" => "%%%--event_part--%%%"
,	 "4" => "%%%--topics_part--%%%"
,	 "5" => "%%%--voice_part--%%%"
,	 "6" => "%%%--newface_info_part--%%%"
,	 "7" => "%%%--if_modal_information--%%%"
,	 "8" => "%%%--if_modal_fadein--%%%"
,	"11" => "%%%--slider_part--%%%"
,	"15" => "%%%--recommend_part--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $news_part		# "%%%--news_part--%%%"
,	 "1" => $newface_part		# "%%%--newface_part--%%%"
,	 "2" => $schedule_part		# "%%%--schedule_part--%%%"
,	 "3" => $event_part		# "%%%--event_part--%%%"
,	 "4" => $topics_part		# "%%%--topics_part--%%%"
,	 "5" => $voice_part		# "%%%--voice_part--%%%"
,	 "6" => $newface_info_part		# "%%%--newface_info_part--%%%"
,	 "7" => $if_modal_information		# "%%%--if_modal_information--%%%"
,	 "8" => $if_modal_fadein		# "%%%--if_modal_fadein--%%%"
,	"11" => $slider_part		# "%%%--slider_part--%%%"
,	"15" => $recommend_part		# "%%%--recommend_part--%%%"
#,	 "7" => $movies_part		# "%%%--movies_part--%%%"
);


######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
#var_dump( $sche_review_data );
?>