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



# 本日判定～１週間分の日付get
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


$prof_ok = "";
if ( isset( $_REQUEST[ 'girl' ] ) )
{	# 表示用データにコンバートするcast
	$webData->addFullFromPhotokey( Array( $_REQUEST[ 'girl' ] ) );
	
	# 出勤(全員)
	$webData->getScheGirlList();
	# 新人全員
	$webData->getNewfaceList( $shop_data[ 'newface' ] );
	
	# cast詳細データ取得
	$webData->getGirlDataList();
	
	foreach ( $webData->girl_data as $oneid => $onedat )
	{	if ( $onedat[ 'photo_key' ] == $_REQUEST[ 'girl' ]  &&  $onedat[ 'shop_id' ] == $shop_id )
		{	$prof_ok = 1;
				break 1;
		} else if ( $onedat[ 'photo_key' ] == $_REQUEST[ 'girl' ]  &&  $onedat[ 'shop_id' ] != $shop_id )
		{		break 1;
		}
	}
}




if ( $prof_ok == "" )
{	header( "Location: /cast/" );
		exit;
}

$if_photo_blog_icon = "";
$if_movie_link_icon = "";


# 表示用コンバート処理
$webData->girlFullDataConvert();

$get_week = $this_week;
$tmp7da = Date( "Y-m-d_w" , mktime( 0,0,0, Date("m") , (Date("d")+7) , Date("Y") ) );
$get_week[ 7 ] = explode( "_" , $tmp7da );

# 一人用データなので。
if ( Count( $webData->girl_fli ) == 1 )
{	$girl_id = $webData->girl_fli[ 0 ];
	
	# この人の出勤情報
	$weekSche = $webData->getWeekScheduleOne( $girl_id , $get_week );
	
}

# アクセス集計
include( "/drd/_temp/_logic/prof_ac.php" );

# 動画
$webData->girlMovieCodeMake( Array( $girl_id ) , Array( 'size' => 3 ) );
# 動画リンク
$webData->girlMovieLinkMake( Array( $girl_id ) );

$webData->girlFullDataConvert( Array( "TypeIconV2" ) );


$gbdat = $webData->girl_data[ $girl_id ];
if ( isset( $webData->girl_full[ $girl_id ] ) )
{	$gcdat = $webData->girl_full[ $girl_id ];
}

$pbase = $photo_fp_base;
$photo_ok = "";
if ( isset( $gcdat[ 'photo' ] ) )
{	$def_photo = "";
	$j = 0;
	while ( $def_photo == "" )
	{	
		if ( isset( $gcdat[ 'photo' ][ $j ] )  &&  file_exists( $photo_fp_base.$gbdat[ 'photo_key' ]."/".$gcdat[ 'photo' ][ $j ].".jpg" ) )
		{	$def_photo = $photo_url_base.$gbdat[ 'photo_key' ]."/".$gcdat[ 'photo' ][ $j ].".jpg";
			$photo_ok = "ok";
		}
		
		if ( $j == 7  &&  $def_photo == "" )
		{	$def_photo = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg";
		}
		
		$j++;
	}
	
} else
{	$def_photo = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg";
}

$webData->getShopOriginalSelect();


# miss ekichika
$miss_ekichika = "";
$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  girl_id = ".$gbdat[ 'girl_id' ];
$rtn = $mysql->select( "*" , "MissEkichika" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$miss_ekichika = $data[ 'ekichika_id' ];
	$me_data = $data;
}


# gravure
$where = "EFFECTIVE_FLAG = 1";
	$where .= "  AND  `of` = 1";
	$where .= "  AND  girl_id = ".$gbdat[ 'girl_id' ];
$rtn = $mysql->select( "*" , "GirlDataGravure" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$gra_dat = $data;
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


if ( (int)$gbdat[ 'age' ] > 17 )
{	$girldat_mk_age = "(".$gbdat[ 'age' ].")";
	$girldat_ks_age = $gbdat[ 'age' ]."歳";
	$girldat_mk_ks_age = "(".$gbdat[ 'age' ]."歳)";
} else
{	$girldat_mk_age = "";
	$girldat_ks_age = "";
	$girldat_mk_ks_age = "";
}


$rsv_day_setting = <<< EOF
7
0
0
2
EOF;
if ( isset( $renewalMakeDesignProc ) )
{	$get_temp_num = $renewalMakeDesignProc;
} else
{	$get_temp_num = $shop_data[ 'temp_num' ];
}
$where = "shop_id = ".$shop_id."  AND  temp_num = ".$get_temp_num."  AND  sys_page = 'reserve_setting' AND place_num = 4";
$rtn = $mysql->select( "html_code" , "PageFreeHtml" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$rsv_day_setting = $data[ 'html_code' ];
}
$tmp_rds = explode( "\n" , $rsv_day_setting );
if ( isset( $tmp_rds[ 0 ] )  &&  is_numeric( Trim( $tmp_rds[ 0 ] ) ) )
{	$rsv_till = Trim( $tmp_rds[ 0 ] );
} else
{	$rsv_till = 7;
}
if ( isset( $tmp_rds[ 3 ] )  &&  is_numeric( Trim( $tmp_rds[ 3 ] ) ) )
{	$rsv_from = Trim( $tmp_rds[ 3 ] );
} else
{	$rsv_from = 2;
}


##########
# デザインメイン部分作成
$cmptd = $pdhtml[ $htmlFreePageCode ];


$girl_photo_list_part = "";
$girl_photo_thumb_part = "";
$girl_photo_count = 1;
if ( $photo_ok == "ok" )
{	$pcnt = 0;
	foreach ( $gcdat[ 'photo' ] as $onename )
	{	if ( file_exists( $photo_fp_base.$gbdat[ 'photo_key' ]."/".$onename.".jpg" ) )
		{	$pcnt++;
			$gplp_repl_bfr = Array
			(	 "0" => "%%%--girl_photo_filename--%%%"
			,	 "1" => "%%%--girl_photo_file_path--%%%"
			,	 "2" => "%%%--girldat_name--%%%"
			,	 "3" => "%%%--girl_photo_num--%%%"
			);
			$gplp_repl_aft = Array
			(	 "0" => $onename.".jpg"		# "%%%--girl_photo_filename--%%%"
			,	 "1" => $photo_url_base.$gbdat[ 'photo_key' ]."/".$onename.".jpg"		# "%%%--girl_photo_file_path--%%%"
			,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
			,	 "3" => $pcnt		# "%%%--girl_photo_num--%%%"
			);
			$girl_photo_list_part .= Str_Replace( $gplp_repl_bfr , $gplp_repl_aft , $cmptd[ 1 ] );
			if ( isset( $cmptd[ 29 ] ) )
			{	$girl_photo_thumb_part .= Str_Replace( $gplp_repl_bfr , $gplp_repl_aft , $cmptd[ 29 ] );
			}
			
			if ( $pcnt == $shop_data[ 'photo_cnt' ] )
			{	break;
			}
			
		}
	}
	$girl_photo_count = $pcnt;
} else
{	
	$gplp_repl_bfr = Array
	(	 "0" => "%%%--girl_photo_filename--%%%"
	,	 "1" => "%%%--girl_photo_file_path--%%%"
	,	 "2" => "%%%--girldat_name--%%%"
	,	 "3" => "%%%--girl_photo_num--%%%"
	);
	$gplp_repl_aft = Array
	(	 "0" => "nophoto.jpg"		# "%%%--girl_photo_filename--%%%"
	,	 "1" => $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg"		# "%%%--girl_photo_file_path--%%%"
	,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
	,	 "3" => "1"		# "%%%--girl_photo_num--%%%"
	);
	
	$girl_photo_list_part .= Str_Replace( $gplp_repl_bfr , $gplp_repl_aft , $cmptd[ 1 ] );
}


$girl_if_movie_part = "";
if ( isset( $gcdat[ 'movie' ] ) )
{	$movie2022 = "";
	if ( isset( $gcdat[ 'movie_2022' ] ) )
	{	$movie2022 = $gcdat[ 'movie_2022' ];
	}
	
	$temp_repl_bfr = Array
	(	 "0" => "%%%--girldat_fmovie_id--%%%"
	,	 "1" => "%%%--purelovers_sid--%%%"
	,	 "2" => "%%%--girldat_name--%%%"
	,	"11" => "%%%--girldat_movie_link--%%%"
	,	"12" => "%%%--girldat_movie_title--%%%"
	,	"13" => "%%%--girldat_movie_code--%%%"
	,	"14" => "%%%--shopdat_pl_area--%%%"
	,	"15" => "%%%--shopdat_pl_sid--%%%"
	);
	$temp_repl_aft = Array
	(	 "0" => $gbdat[ 'movie_code' ]
	,	 "1" => $shop_data[ 'pl_sid' ]		# "%%%--purelovers_sid--%%%"
	,	 "2" => $gbdat[ 'name' ]
	,	"11" => $movie2022
	,	"12" => $gbdat[ 'moviemsg' ]
	,	"13" => $gbdat[ 'movie_code' ]
	,	"14" => $shop_data[ 'pl_area' ]		# "%%%--shopdat_pl_area--%%%"
	,	"15" => $shop_data[ 'pl_sid' ]		# "%%%--shopdat_pl_sid--%%%"
	);
	$girl_if_movie_part = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 2 ] );
	
}
$girl_if_movie_button = "";
if ( isset( $gcdat[ 'movie_2022' ] )  &&  isset( $cmptd[ 19 ] ) )
{	
	$temp_repl_bfr = Array
	(	 "0" => "%%%--girldat_name--%%%"
	,	 "1" => "%%%--girldat_movie_link--%%%"
	,	 "2" => "%%%--girldat_movie_title--%%%"
	,	 "3" => "%%%--girldat_movie_code--%%%"
	,	 "4" => "%%%--shopdat_pl_area--%%%"
	,	 "5" => "%%%--shopdat_pl_sid--%%%"
	);
	$temp_repl_aft = Array
	(	 "0" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
	,	 "1" => $gcdat[ 'movie_2022' ]
	,	 "2" => $gbdat[ 'moviemsg' ]
	,	 "3" => $gbdat[ 'movie_code' ]
	,	 "4" => $shop_data[ 'pl_area' ]		# "%%%--shopdat_pl_area--%%%"
	,	 "5" => $shop_data[ 'pl_sid' ]		# "%%%--shopdat_pl_sid--%%%"
	);
	$girl_if_movie_button = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 19 ] );
	
}


$girl_if_diary_part = "";
$girl_if_diary_button = "";
$fj_blog_widget = "";
#if ( $gbdat[ 'blog_link' ] == "1"  &&  ( $gbdat[ 'blog_mb' ] != ""  ||  $gbdat[ 'fuzoku_japan' ] != "" ) )
if ( $gbdat[ 'blog_link' ] == "1" )
{	
	if ( $shop_data[ 'fj_sid' ] != ""  &&  $gbdat[ 'fuzoku_japan' ] != "" )
	{	$fj_blog_url = "https://fuzoku.jp/".$shop_data[ 'fj_sid' ]."/girl/".$gbdat[ 'fuzoku_japan' ]."/girlsdiary/?FJ=official";
		$fj_blog_widget = <<< EOF
<div style="overflow: auto;"><iframe id="f_girldiary_widget" src="https://fuzoku.jp/{$shop_data[ 'fj_sid' ]}/widget/girldiary?disp_girl={$gbdat[ 'fuzoku_japan' ]}&name_color=000000&max_disp_number=5&slider=false&disp_title=false&title_background_color=ffffff&title_font_color=000000&title=写メ日記" width="100%" frameborder="0" scrolling="no" height=""></iframe>
<script>
window.addEventListener('message', function (e) {
document.getElementById('f_girldiary_widget').height = e.data;
document.getElementById('f_girldiary_widget').setAttribute('width', document.getElementById('f_girldiary_widget').parentNode.clientWidth + 'px');
}, false);
var queue = null, wait = 300;
window.addEventListener('resize', function (e) {
clearTimeout(queue);
queue = setTimeout(function () {
document.getElementById('f_girldiary_widget').height = e.data;
document.getElementById('f_girldiary_widget').setAttribute('width', document.getElementById('f_girldiary_widget').parentNode.clientWidth + 'px');
}, wait);
}, false);
</script></div>

EOF;
	} else
	{	$fj_blog_url = "";
	}
	
	$dom_ary = explode( "." ,  $shop_data[ 'shop_domain' ] );
	if ( Count( $dom_ary ) == 3 )
	{	$diary_iframe_url = "https://pd-".$shop_data[ 'shop_domain' ]."/prof/".$gbdat[ 'photo_key' ]."/";
	} else
	{	$diary_iframe_url = "https://pd.".$shop_data[ 'shop_domain' ]."/prof/".$gbdat[ 'photo_key' ]."/";
	}
	$diary_page_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/".$gbdat[ 'photo_key' ]."/";
	
	if ( $shop_id == 32 )
	{	
		$repl_bfr = Array( "/shop/0/girl/" );
		$repl_aft = Array( "/shop/13346/girl/" );
		
		$gbdat[ 'blog_mb' ] = Str_Replace( $repl_bfr , $repl_aft , $gbdat[ 'blog_mb' ] );
		$gbdat[ 'blog_pc' ] = Str_Replace( $repl_bfr , $repl_aft , $gbdat[ 'blog_pc' ] );
		$gbdat[ 'blog_sp' ] = Str_Replace( $repl_bfr , $repl_aft , $gbdat[ 'blog_sp' ] );
		
	}
	
	$gidp_repl_bfr = Array
	(	 "0" => "%%%--girldat_name--%%%"
	,	 "1" => "%%%--girldat_blog_mb--%%%"
	,	 "2" => "%%%--girldat_blog_pc--%%%"
	,	 "3" => "%%%--girldat_blog_sp--%%%"
	,	 "4" => "%%%--girldat_blog_fj--%%%"
	,	 "5" => "%%%--girldat_fj_id--%%%"
	,	 "6" => "%%%--shopdat_fj_id--%%%"
	,	 "7" => "%%%--girldat_fj_widget--%%%"
	,	"10" => "%%%--diary_iframe_url--%%%"
	,	"11" => "%%%--diary_page_url--%%%"
	);
	$gidp_repl_aft = Array
	(	 "0" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
	,	 "1" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_mb' ] )		# "%%%--girldat_blog_mb--%%%"
	,	 "2" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_pc' ] )		# "%%%--girldat_blog_pc--%%%"
	,	 "3" => Str_Replace( "http://" , "https://" , $gbdat[ 'blog_sp' ] )		# "%%%--girldat_blog_sp--%%%"
	,	 "4" => $fj_blog_url		# "%%%--girldat_blog_fj--%%%"
	,	 "5" => $gbdat[ 'fuzoku_japan' ]		# "%%%--girldat_fj_id--%%%"
	,	 "6" => $shop_data[ 'fj_sid' ]		# "%%%--shopdat_fj_id--%%%"
	,	 "7" => $fj_blog_widget		# "%%%--girldat_fj_widget--%%%"
	,	"10" => $diary_iframe_url		# "%%%--diary_iframe_url--%%%"
	,	"11" => $diary_page_url		# "%%%--diary_page_url--%%%"
	);
	$girl_if_diary_part = Str_Replace( $gidp_repl_bfr , $gidp_repl_aft , $cmptd[ 3 ] );
	
#	if ( isset( $cmptd[ 13 ] ) )
#	{	$ContentsSideAdditional = Str_Replace( $gidp_repl_bfr , $gidp_repl_aft , $cmptd[ 13 ] );
#	}
	
	
	if ( isset( $cmptd[ 15 ] ) )
	{	$girl_if_diary_button = Str_Replace( $gidp_repl_bfr , $gidp_repl_aft , $cmptd[ 15 ] );
	}
}




$girl_enquete_list_part = "";
if ( isset( $gcdat[ 'survey_i' ] )  )
{	foreach ( $gcdat[ 'survey_i' ] as $surv_id => $ans )
	{	
		$gelp_repl_bfr = Array
		(	 "0" => "%%%--girldat_enquete_name--%%%"
		,	 "1" => "%%%--girldat_enquete_answer--%%%"
		);
		$gelp_repl_aft = Array
		(	 "0" => $gcdat[ 'survey_q' ][ $surv_id ]		# "%%%--girldat_enquete_name--%%%"
		,	 "1" => $ans		# "%%%--girldat_enquete_answer--%%%"
		);
		
		$girl_enquete_list_part .= Str_Replace( $gelp_repl_bfr , $gelp_repl_aft , $cmptd[ 4 ] );
	}
}


$girl_sche_date_part = "";
$girl_sche_value_part = "";
$girl_next_sche_word = "";
$schkc = 0;
$sr_chk5 = "";
$sr_chk7 = "";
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
	
	$gsdp_repl_bfr = Array
	(	 "0" => "%%%--target_class--%%%"
	,	 "1" => "%%%--target_month--%%%"
	,	 "2" => "%%%--target_day--%%%"
	,	 "3" => "%%%--target_weekday--%%%"
	);
	$gsdp_repl_aft = Array
	(	 "0" => $liclass		# "%%%--target_class--%%%"
	,	 "1" => (int)SubStr( $odat[ 0 ] , 5 , 2 )		# "%%%--target_month--%%%"
	,	 "2" => (int)SubStr( $odat[ 0 ] , 8 , 2 )		# "%%%--target_day--%%%"
	,	 "3" => $weekday_arr[ $odat[ 1 ] ]		# "%%%--target_weekday--%%%"
	);
	
	$girl_sche_date_part .= Str_Replace( $gsdp_repl_bfr , $gsdp_repl_aft , $cmptd[ 5 ] );
	
	$if_other_shop_sche = "";
	if ( isset( $weekSche[ $odat[ 0 ] ] ) )
	{	$scdat = $weekSche[ $odat[ 0 ] ];
		
		if ( isset( $scdat[ 'time_undecided' ] )  &&  $scdat[ 'time_undecided' ] == "1" )
		{	$sctime = "未定";
		} else
		{	$sctime = "";
			if ( $scdat[ 'st_h' ] == 77 )
			{	$sctime .= "日の出";
			} else if ( $scdat[ 'st_h' ] == 0 )
			{	$sctime .= "24:".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
			} else
			{	$sctime .= Str_pad( $scdat[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
			}
			$sctime .= "～";
			if ( $scdat[ 'ed_h' ] == 88  ||  in_array( $scdat[ 'ed_h' ] , Array(1,2,3,4,5) )  ||  ( $shop_data[ 'time_c' ]  != 0  &&  $scdat[ 'ed_h' ] == 
0 ) )
			{	$sctime .= "LAST";
			} else if ( $scdat[ 'ed_h' ] == 0 )
			{	$sctime .= "24:".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			} else
			{	$sctime .= Str_pad( $scdat[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $scdat[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			}
		}
		
		if ( $wdkey == 0 )
		{	$girl_next_sche_word = "本日出勤 ".$sctime;
		} else if ( $girl_next_sche_word == "" )
		{	$girl_next_sche_word = "次回 ".SubStr( $odat[ 0 ] , 5 , 2 )."/".SubStr( $odat[ 0 ] , 8 , 2 )." ".$sctime;
		}
		
		if ( $schkc >= 2  &&  ( !isset( $scdat[ 'other_sche' ] )  ||  $scdat[ 'other_sche' ] == 0  ||  $scdat[ 'other_sche' ] == "" ) )
		{	if ( $schkc <= 5 )
			{	$sr_chk5 = "ok";
			}
			$sr_chk7 = "ok";
		}
		
		if ( $schkc >= $rsv_from  &&  ( !isset( $scdat[ 'other_sche' ] )  ||  $scdat[ 'other_sche' ] == 0  ||  $scdat[ 'other_sche' ] == "" ) )
		{	if ( $schkc <= $rsv_till )
			{	$sr_chk_s = "ok";
			}
		}
		
		
	} else
	{	$sctime = "&nbsp;";
	}
	
	
	$gsvp_repl_bfr = Array
	(	 "0" => "%%%--girl_sche_value--%%%"
	,	"18" => "%%%--if_other_shop_sche--%%%"
	);
	$gsvp_repl_aft = Array
	(	 "0" => $sctime		# "%%%--girl_sche_value--%%%"
	,	"18" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
	);
	
	$girl_sche_value_part .= Str_Replace( $gsvp_repl_bfr , $gsvp_repl_aft , $cmptd[ 6 ] );
	
	
	$schkc++;
}


if ( isset( $weekSche[ $get_week[ 7 ][ 0 ] ] ) )
{	$scdat = $weekSche[ $get_week[ 7 ][ 0 ] ];
	if ( !isset( $scdat[ 'other_sche' ] )  ||  $scdat[ 'other_sche' ] == 0  ||  $scdat[ 'other_sche' ] == "" )
	{	$sr_chk7 = "ok";
	}
}

$reserve_link_btn = "";
if ( isset( $cmptd[ 14 ] ) )
{	$reserve_link_btn = Str_Replace( "%%%--reserve_link_url--%%%" , $dual_domain_dir."/reserve/cast/".$gbdat[ 'photo_key' ]."/" , $cmptd[ 14 ] );
}
$if_schedule_25_on = "";
if ( $sr_chk5 != "" )
{	$if_schedule_25_on = $reserve_link_btn;
}
$if_schedule_27_on = "";
if ( $sr_chk7 != "" )
{	$if_schedule_27_on = $reserve_link_btn;
}
$if_schedule_s_on = "";
if ( $sr_chk_s != "" )
{	
	#	if ( $_SERVER[ "REMOTE_ADDR" ] == "42.148.143.159" )
	#	{
	$if_schedule_s_on = $reserve_link_btn;
	#	}
}



if ( $girl_next_sche_word == "" )
{	
	$girl_next_sche_word = "要電話確認";
}


$girl_if_diary_icon = "";
if ( $gbdat[ 'blog_link' ] == "1" )
{	
	$girl_if_diary_icon = $cmptd[ 7 ];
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
	
	$girl_if_movie = $cmptd[ 8 ];
}


$girl_if_newface_icon = "";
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
	$girl_if_newface_icon = Str_Replace( $newface_repl_bfr , $newface_repl_aft , $cmptd[ 9 ] );
}



if ( !isset( $gbdat[ 'icon' ] ) )
{	$gbdat[ 'icon' ] = Array();
}
if ( !isset( $cmptd[ 10 ] ) )
{	$cmptd[ 10 ] = "";
}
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
		
		$girl_type_icon_list .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 10 ] );
		
		if ( $ic == $shop_data[ 'g_type_cnt' ] )
		{		break 1;
		}
	}
}


if ( $gbdat[ 'smoking' ] == "2" )
{	$gic_tbc_c = "off";
	$gic_tbc_n = "非喫煙";
	$gic_tb2021_c = "off";
	$gic_tb2021_n = "非喫煙";
} else if ( $gbdat[ 'smoking' ] == "3" )
{	$gic_tbc_c = "on";
	$gic_tbc_n = "喫煙者";
	$gic_tb2021_c = "onh";
	$gic_tb2021_n = "喫煙（電子）";
} else
{	$gic_tbc_c = "on";
	$gic_tbc_n = "喫煙者";
	$gic_tb2021_c = "onb";
	$gic_tb2021_n = "喫煙（紙巻）";
}
if ( $gbdat[ 'tatoo' ] == "2" )
{	$gic_tto_c = "off";
	$gic_tto_n = "タトゥー無し";
} else
{	$gic_tto_c = "on";
	$gic_tto_n = "タトゥー有り";
}


# 性病検査日
$if_hygiene_date = "";
if ( $gbdat[ 'hygiene_date' ] != "" )
{	$chkday = (int)Str_Replace( "-" , "" , $gbdat[ 'hygiene_date' ] );
	$day30bfr = Date( "Ymd" , mktime( 0,0,0, Date( "m" ) , ( Date( "d" ) - 30 ) , Date("Y") ) );
	
	if ( $chkday >= $day30bfr )
	{	
		$repl_bfr_ary = Array
		(	"1" => "%%%--hygiene_date--%%%"
		);
		$repl_aft_ary = Array
		(	"1" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'hygiene_date' ] , 5 , 5 ) )		# "%%%--hygiene_date--%%%"
		);
		if ( isset( $cmptd[ 13 ] ) )
		{	$if_hygiene_date = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 13 ] );
		}
	}
	
}



# 質問用

$girldat_survey_dl_btype = "";
$girldat_survey_tr_btype = "";
$girldat_survey_td_btype = "";
if ( $gbdat[ 'btype' ] != "" )
{	
	$girldat_survey_dl_btype = "<dt>血液型</dt><dd>".$gbdat[ 'btype' ]."型</dd>";
	$girldat_survey_tr_btype = "<tr><th>血液型</th></tr><tr><td>".$gbdat[ 'btype' ]."型</td></tr>";
	$girldat_survey_td_btype = "<th>血液型</th><td>".$gbdat[ 'btype' ]."型</td>";
}

$girldat_survey_dl_star = "";
$girldat_survey_tr_star = "";
$girldat_survey_td_star = "";
if ( $gbdat[ 'star' ] != "0"  &&  isset( $constellations_list[ $gbdat[ 'star' ] ] ) )
{	
	$girldat_survey_dl_star = "<dt>星座</dt><dd>".$constellations_list[ $gbdat[ 'star' ] ]."</dd>";
	$girldat_survey_tr_star = "<tr><th>星座</th></tr><tr><td>".$constellations_list[ $gbdat[ 'star' ] ]."</td></tr>";
	$girldat_survey_td_star = "<th>星座</th><td>".$constellations_list[ $gbdat[ 'star' ] ]."</td>";
}

$girldat_survey_dl_smoking = "";
$girldat_survey_tr_smoking = "";
$girldat_survey_td_smoking = "";
if ( $gbdat[ 'smoking' ] != "" )
{	
	if ( $gbdat[ 'smoking' ] == "1" )
	{	$smoke_answer = "吸います";
	} else if ( $gbdat[ 'smoking' ] == "3" )
	{	$smoke_answer = "吸います(電子)";
	} else if ( $gbdat[ 'smoking' ] == "2" )
	{	$smoke_answer = "吸いません";
	} else
	{	$smoke_answer = "内緒";
	}
	
	$girldat_survey_dl_smoking = "<dt>喫煙</dt><dd>".$smoke_answer."</dd>";
	$girldat_survey_tr_smoking = "<tr><th>喫煙</th></tr><tr><td>".$smoke_answer."</td></tr>";
	$girldat_survey_td_smoking = "<th>喫煙</th><td>".$smoke_answer."</td>";
}


# %%%--e_yoyaku_banner--%%%
$e_yoyaku_banner = "";
if ( isset( $cmptd[ 11 ] ) )
{	
	if ( isset( $gbdat[ 'e_yoyaku' ] )  &&  $gbdat[ 'e_yoyaku' ] != "" )
	{	
		$repl_bfr_ary = Array
		(	"1" => "%%%--girl_e_yoyaku_id--%%%"
		,	"2" => "%%%--shop_e_yoyaku_id--%%%"
		);
		$repl_aft_ary = Array
		(	"1" => $gbdat[ 'e_yoyaku' ]		# "%%%--hime_channel_gid--%%%"
		,	"2" => $shop_data[ 'ey_sid' ]		# "%%%--shop_hime_channel_id--%%%"
		);
		$e_yoyaku_banner = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 11 ] );
		
	}
}


# %%%--miss_ekichika_banner--%%%
$miss_ekichika_banner = "";
if ( $miss_ekichika != ""  &&  isset( $cmptd[ 12 ] ) )
{	
	$repl_bfr_ary = Array
	(	"1" => "%%%--miss_ekichika_id--%%%"
	);
	$repl_aft_ary = Array
	(	"1" => $miss_ekichika		# "%%%--miss_ekichika_id--%%%"
	);
	$miss_ekichika_banner = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 12 ] );
	
}

# %%%--customer_comment--%%%
if ( isset( $gbdat[ 'customer_comment' ] )  &&  Trim( $gbdat[ 'customer_comment' ] ) != ""  &&  isset( $cmptd[ 16 ] ) )
{	#$customer_comment = Str_Replace( "%%%--customer_comment--%%%" , nl2br( $gbdat[ 'customer_comment' ] ) , $cmptd[ 16 ] );
	
	$customer_comment_custome = "";
	
	$repl_customer = Str_Replace( "\r" , "" , $gbdat[ 'customer_comment' ] );
	$cc_list = explode( "\n\n" , $repl_customer );
	
	if ( isset( $cmptd[ 28 ] ) )
	{	foreach ( $cc_list as $one )
		{	$tmp_one = explode( "\n" , $one );
			$tmp_str = "";
			$tmp_date = $tmp_one[ 0 ];
			for ( $i = 1;  $i < Count( $tmp_one );  $i++ )
			{	$tmp_str .= $tmp_one[ $i ]."\n";
			}
			$tmp_str = preg_replace( "/\n$/" , "" , $tmp_str );
			
			$repl_bfr_ary = Array
			(	"1" => "%%%--review_date--%%%"
			,	"2" => "%%%--review_plain--%%%"
			,	"3" => "%%%--review_auto--%%%"
			);
			$repl_aft_ary = Array
			(	"1" => $tmp_date		# "%%%--review_date--%%%"
			,	"2" => $tmp_str		# "%%%--review_plain--%%%"
			,	"3" => nl2br( $tmp_str )		# "%%%--review_auto--%%%"
			);
			$customer_comment_custome .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 28 ] );
		}
	}
	
	$repl_bfr_ary = Array
	(	"1" => "%%%--customer_comment--%%%"
	,	"2" => "%%%--customer_comment_custome--%%%"
	);
	$repl_aft_ary = Array
	(	"1" => nl2br( $gbdat[ 'customer_comment' ] )		# "%%%--customer_comment--%%%"
	,	"2" => $customer_comment_custome		# "%%%--customer_comment_custome--%%%"
	);
	$customer_comment = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 16 ] );
	
} else
{	$customer_comment = "";
}

# %%%--customer_extra--%%%
if ( isset( $gbdat[ 'customer_extra' ] )  &&  Trim( $gbdat[ 'customer_extra' ] ) != ""  &&  isset( $cmptd[ 18 ] ) )
{	#$customer_extra = Str_Replace( "%%%--customer_extra--%%%" , nl2br( $gbdat[ 'customer_extra' ] ) , $cmptd[ 18 ] );
	
	$customer_extra_custome = "";
	
	$repl_customer = Str_Replace( "\r" , "" , $gbdat[ 'customer_extra' ] );
	$cc_list = explode( "\n\n" , $repl_customer );
	
	foreach ( $cc_list as $one )
	{	$tmp_one = explode( "\n" , $one );
		$tmp_str = "";
		$tmp_date = $tmp_one[ 0 ];
		for ( $i = 1;  $i < Count( $tmp_one );  $i++ )
		{	$tmp_str .= $tmp_one[ $i ]."\n";
		}
		$tmp_str = preg_replace( "/\n$/" , "" , $tmp_str );
		
		$repl_bfr_ary = Array
		(	"1" => "%%%--review_date--%%%"
		,	"2" => "%%%--review_plain--%%%"
		,	"3" => "%%%--review_auto--%%%"
		);
		$repl_aft_ary = Array
		(	"1" => $tmp_date		# "%%%--review_date--%%%"
		,	"2" => $tmp_str		# "%%%--review_plain--%%%"
		,	"3" => nl2br( $tmp_str )		# "%%%--review_auto--%%%"
		);
		$customer_extra_custome .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 28 ] );
	}
	
	$repl_bfr_ary = Array
	(	"1" => "%%%--customer_extra--%%%"
	,	"2" => "%%%--customer_extra_custome--%%%"
	);
	$repl_aft_ary = Array
	(	"1" => nl2br( $gbdat[ 'customer_extra' ] )		# "%%%--customer_extra--%%%"
	,	"2" => $customer_extra_custome		# "%%%--customer_extra_custome--%%%"
	);
	$customer_extra = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 18 ] );
	
} else
{	$customer_extra = "";
}

# %%%--customer_add--%%%
if ( isset( $gbdat[ 'customer_add' ] )  &&  Trim( $gbdat[ 'customer_add' ] ) != ""  &&  isset( $cmptd[ 17 ] ) )
{	#$customer_add = Str_Replace
	#				(	Array( "%%%--customer_add--%%%"          , "%%%--if_customer_extra--%%%" )
	#				,	Array( nl2br( $gbdat[ 'customer_add' ] ) , $customer_extra )
	#				,	$cmptd[ 17 ]
	#				);
	
	$customer_add_custome = "";
	
	$repl_customer = Str_Replace( "\r" , "" , $gbdat[ 'customer_add' ] );
	$cc_list = explode( "\n\n" , $repl_customer );
	
	foreach ( $cc_list as $one )
	{	$tmp_one = explode( "\n" , $one );
		$tmp_str = "";
		$tmp_date = $tmp_one[ 0 ];
		for ( $i = 1;  $i < Count( $tmp_one );  $i++ )
		{	$tmp_str .= $tmp_one[ $i ]."\n";
		}
		$tmp_str = preg_replace( "/\n$/" , "" , $tmp_str );
		
		$repl_bfr_ary = Array
		(	"1" => "%%%--review_date--%%%"
		,	"2" => "%%%--review_plain--%%%"
		,	"3" => "%%%--review_auto--%%%"
		);
		$repl_aft_ary = Array
		(	"1" => $tmp_date		# "%%%--review_date--%%%"
		,	"2" => $tmp_str		# "%%%--review_plain--%%%"
		,	"3" => nl2br( $tmp_str )		# "%%%--review_auto--%%%"
		);
		$customer_add_custome .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 28 ] );
	}
	
	$repl_bfr_ary = Array
	(	"1" => "%%%--customer_add--%%%"
	,	"2" => "%%%--customer_add_custome--%%%"
	,	"3" => "%%%--if_customer_extra--%%%"
	);
	$repl_aft_ary = Array
	(	"1" => nl2br( $gbdat[ 'customer_add' ] )		# "%%%--customer_add--%%%"
	,	"2" => $customer_add_custome		# "%%%--customer_add_custome--%%%"
	,	"3" => $customer_extra
	);
	$customer_add = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 17 ] );
	
} else
{	$customer_add = "";
}



# %%%--gravure_part--%%%
$gravure_part = "";
if ( isset( $gra_dat )  &&  isset( $cmptd[ 20 ] ) )
{	$onedat = $gra_dat;
	$gra_one_repeats = "";
	for ( $i = 1;  $i <= 20;  $i++ )
	{	if ( $onedat[ 'gp'.$i ] != "" )
		{	$fb = "/photo/".$gbdat[ 'photo_key' ]."/grb_".$onedat[ 'gp'.$i ].".jpg";
			$fp = "/drd/".$shop_data[ 'doc_root' ]."/www".$fb;
			if ( file_exists( $fp ) )
			{	
				$size = getimagesize( $fp );
				$iw = $size[ 0 ];
				$ih = $size[ 1 ];
				if ( $iw > $ih )
				{	$wauto = "auto ";
					$hauto = "";
				} else
				{	$wauto = "";
					$hauto = " auto";
				}
				
				$one_gra_repl_bfr = Array
				(	 "0" => "%%%--gravure_img--%%%"
				,	 "1" => "%%%--gravure_wauto--%%%"
				,	 "2" => "%%%--gravure_hauto--%%%"
				,	"15" => "%%%--girldat_name--%%%"
				,	"16" => "%%%--girldat_age--%%%"
				);
				$one_gra_repl_aft = Array
				(	 "0" => $fb		# "%%%--gravure_img--%%%"
				,	 "1" => $wauto		# "%%%--gravure_wauto--%%%"
				,	 "2" => $hauto		# "%%%--gravure_hauto--%%%"
				,	"15" => $gbdat[ 'name' ]
				,	"16" => $gbdat[ 'age' ]
				);
				$gra_one_repeats .= Str_Replace( $one_gra_repl_bfr , $one_gra_repl_aft , $cmptd[ 21 ] );
				
			}
		}
	}
	
	if ( $gra_one_repeats != "" )
	{	
		$repl_bfr = Array
		(	"10" => "%%%--gravure_title--%%%"
		,	"11" => "%%%--gra_one_repeats--%%%"
		);
		$repl_aft = Array
		(	"10" => $onedat[ 'setting_name' ]		# "%%%--gravure_title--%%%"
		,	"11" => $gra_one_repeats		# "%%%--gra_one_repeats--%%%"
		);
		$gravure_part = Str_Replace( $repl_bfr , $repl_aft , $cmptd[ 20 ] );
	}
}



$schedule_girl_part = "";
foreach ( $webData->sche_on as $oneid )
{	$ngbdat = $webData->girl_data[ $oneid ];
	if ( !isset( $ngbdat[ 'icon' ] ) )
	{	$ngbdat[ 'icon' ] = Array();
	}
	
	$tmp_ic_html = "";
	$ic = 0;
	foreach ( $webData->icon_list as $oneic )
	{	$iname = $webData->icon_name[ $oneic ];
	#foreach ( $webData->icon_name as $oneic => $iname )
	#{	
		if ( in_array( $oneic , $ngbdat[ 'icon' ] ) )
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
			
			if ( isset( $cmptd[ 23 ] ) )
			{	$tmp_ic_html .= Str_Replace( $tmp_icn_bfr , $tmp_icn_aft , $cmptd[ 23 ] );
			}
			
			if ( $ic == $shop_data[ 'g_type_cnt' ] )
			{		break 1;
			}
		}
	}
	
	if ( isset( $cmptd[ 24 ] )  &&  in_array( $oneid , $webData->newface ) )
	{	
		$sgnf_bfr = Array
		(	 "0" => "%%%--girldat_join_date_short--%%%"
		#,	 "1" => ""
		);
		$sgnf_aft = Array
		(	 "0" => Str_Replace( "-" , "/" , SubStr( $ngbdat[ 'join_date' ] , 5 , 5 ) )		# "%%%--girldat_join_date_short--%%%"
		#,	 "1" => ""
		);
		
		$girl_if_newface = Str_Replace( $sgnf_bfr , $sgnf_aft , $cmptd[ 24 ] );
	} else
	{	$girl_if_newface = "";
	}
	
	$scdat = $webData->schedule[ $oneid ];
	if ( isset( $scdat[ 'time_undecided' ] )  &&  $scdat[ 'time_undecided' ] == "1" )
	{	$sctime = "未定";
		
	} else
	{	$sctime = "";
		if ( $scdat[ 'st_h' ] == "77" )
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
	$girldat_today_sche_code = "3";
	$girldat_today_sche_value = "";
	if ( $other_shop_id != ""  &&  (isset( $group_shop_list[ $other_shop_id ] )  ||  isset( $shop_ns[ $other_shop_id ] ))  &&  isset( $cmptd[ 27 ] ) )
	{	
		$girldat_today_sche_code = "2";
		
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
		{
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
		$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 27 ] );
		
		
	} else if ( isset( $cmptd[ 26 ] ) )
	{	
		$girldat_today_sche_code = "1";
		
		$temp_repl_bfr = Array
		(	"0" => "%%%--today_sche_time--%%%"
		,	"1" => "%%%--girldat_prof_url--%%%"
		);
		$temp_repl_aft = Array
		(	"0" => $sctime		# "%%%--today_sche_time--%%%"
		,	"1" => "/profile/".$ngbdat[ 'photo_key' ]."/"		# "%%%--girldat_prof_url--%%%"
		);
		$girldat_today_sche_value = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 26 ] );
			
	}
	
	# girl_discount_text
	$girl_discount_text = "";
	if ( isset( $cmptd[ 25 ] ) )
	{	if ( $ngbdat[ 'discount_flag' ] == "1" )
		{	$temp_repl_bfr = Array
			(	 "0" => "%%%--girldat_discount_text--%%%"
			,	 "1" => "%%%--girldat_name--%%%"
			);
			$temp_repl_aft = Array
			(	 "0" => $ngbdat[ 'discount_text' ]		# "%%%--girldat_discount_text--%%%"
			,	 "1" => $ngbdat[ 'name' ]		# "%%%--girldat_name--%%%"
			);
			$girl_discount_text = Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 25 ] );
		}
	}
	
	
	$sgp_repl_bfr = Array
	(	 "0" => "%%%--girldat_message--%%%"
	,	 "1" => "%%%--girldat_prof_url--%%%"
	,	 "2" => "%%%--girldat_photo_l--%%%"
	,	 "3" => "%%%--girldat_name--%%%"
	,	 "4" => "%%%--girldat_age--%%%"
	,	 "5" => "%%%--girldat_size_tall--%%%"
	,	 "6" => "%%%--girldat_size_bust--%%%"
	,	 "7" => "%%%--girldat_size_cup--%%%"
	,	 "8" => "%%%--girldat_size_waist--%%%"
	,	 "9" => "%%%--girldat_size_hip--%%%"
	,	"10" => "%%%--girl_type_icon_list--%%%"
	,	"11" => "%%%--girl_if_newface--%%%"
	,	"12" => "%%%--girldat_sche_value--%%%"
	,	"13" => "%%%--girl_discount_text--%%%"
	,	"18" => "%%%--if_other_shop_sche--%%%"
	,	"21" => "%%%--girldat_today_sche_code--%%%"
	,	"22" => "%%%--girldat_today_sche_value--%%%"
	);
	$sgp_repl_aft = Array
	(	 "0" => $ngbdat[ 'catch_copy' ]		# "%%%--girldat_message--%%%"
	,	 "1" => $dual_domain_dir."/profile/".$ngbdat[ 'photo_key' ]."/"		# "%%%--girldat_prof_url--%%%"
	,	 "2" => $ngbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
	,	 "3" => $ngbdat[ 'name' ]		# "%%%--girldat_name--%%%"
	,	 "4" => $ngbdat[ 'age' ]		# "%%%--girldat_age--%%%"
	,	 "5" => $ngbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
	,	 "6" => $ngbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
	,	 "7" => $bustCup_list[ $ngbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
	,	 "8" => $ngbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
	,	 "9" => $ngbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
	,	"10" => $tmp_ic_html		# "%%%--girl_type_icon_list--%%%"
	,	"11" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
	,	"12" => $sctime		# "%%%--girldat_sche_value--%%%"
	,	"13" => $girl_discount_text		# "%%%--girl_discount_text--%%%"
	,	"18" => $if_other_shop_sche		# "%%%--if_other_shop_sche--%%%"
	,	"21" => $girldat_today_sche_code		# "%%%--girldat_today_sche_code--%%%"
	,	"22" => $girldat_today_sche_value		# "%%%--girldat_today_sche_value--%%%"
	);
	
	$girl_part_temp1 = "";
	if ( isset( $cmptd[ 22 ] ) )
	{	$girl_part_temp1 = Str_Replace( $sgp_repl_bfr , $sgp_repl_aft , $cmptd[ 22 ] );
		
		if ( Count( $webData->sorg ) > 0 )
		{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
		}
	}
	$schedule_girl_part .= $girl_part_temp1;
}



$mainpart_repl_bfr = Array
(	 "0" => "%%%--girldat_catch_copy--%%%"
,	 "1" => "%%%--girldat_name--%%%"
,	 "2" => "%%%--girldat_age--%%%"
,	 "3" => "%%%--girldat_size_tall--%%%"
,	 "4" => "%%%--girldat_size_bust--%%%"
,	 "5" => "%%%--girldat_size_cup--%%%"
,	 "6" => "%%%--girldat_size_waist--%%%"
,	 "7" => "%%%--girldat_size_hip--%%%"
,	 "8" => "%%%--girldat_main_photo--%%%"
,	 "9" => "%%%--girl_photo_list_part--%%%"
,	"10" => "%%%--girl_if_movie_part--%%%"
,	"11" => "%%%--girl_if_diary_part--%%%"
,	"12" => "%%%--girl_enquete_list_part--%%%"
,	"13" => "%%%--girldat_shop_comment--%%%"
,	"14" => "%%%--girldat_girl_message--%%%"
,	"16" => "%%%--girl_sche_date_part--%%%"
,	"17" => "%%%--girl_sche_value_part--%%%"

,	"19" => "%%%--girl_type_icon_list--%%%"
,	"20" => "%%%--girl_next_sche_word--%%%"

,	"21" => "%%%--schedule_girl_part--%%%"

,	"23" => "%%%--if_schedule_s_on--%%%"
,	"25" => "%%%--if_schedule_25_on--%%%"
,	"27" => "%%%--if_schedule_27_on--%%%"

,	"28" => "%%%--girl_photo_count--%%%"
,	"29" => "%%%--girl_photo_thumb_part--%%%"

,	"30" => "%%%--reserve_link_url--%%%"
,	"31" => "%%%--if_photo_blog_icon--%%%"
,	"32" => "%%%--if_movie_link_icon--%%%"
,	"33" => "%%%--girl_if_newface--%%%"

,	"35" => "%%%--girl_if_diary_button--%%%"
,	"36" => "%%%--girl_if_movie_button--%%%"

,	"38" => "%%%--girl_if_newface_icon--%%%"
,	"39" => "%%%--girl_if_diary_icon--%%%"

,	"40" => "%%%--if_hygiene_date--%%%"

,	"44" => "%%%--customer_comment--%%%"
,	"45" => "%%%--if_customer_add--%%%"
,	"46" => "%%%--if_customer_extra--%%%"

,	"48" => "%%%--miss_ekichika_banner--%%%"
,	"49" => "%%%--e_yoyaku_banner--%%%"

,	"50" => "%%%--girldat_key_id--%%%"

,	"51" => "%%%--girldat_mk_age--%%%"
,	"52" => "%%%--girldat_ks_age--%%%"
,	"53" => "%%%--girldat_mk_ks_age--%%%"

,	"55" => "%%%--gravure_part--%%%"

,	"61" => "%%%--smoking_param_value--%%%"
,	"62" => "%%%--smoking_param_name--%%%"
,	"63" => "%%%--tatoo_param_value--%%%"
,	"64" => "%%%--tatoo_param_name--%%%"

,	"65" => "%%%--smoking_p2021_value--%%%"
,	"66" => "%%%--smoking_p2021_name--%%%"

,	"71" => "%%%--girldat_survey_dl_btype--%%%"
,	"72" => "%%%--girldat_survey_dl_star--%%%"
,	"73" => "%%%--girldat_survey_dl_smoking--%%%"

,	"81" => "%%%--girldat_survey_tr_btype--%%%"
,	"82" => "%%%--girldat_survey_tr_star--%%%"
,	"83" => "%%%--girldat_survey_tr_smoking--%%%"

,	"91" => "%%%--girldat_survey_td_btype--%%%"
,	"92" => "%%%--girldat_survey_td_star--%%%"
,	"93" => "%%%--girldat_survey_td_smoking--%%%"
);
$mainpart_repl_aft = Array
(	 "0" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
,	 "1" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
,	 "2" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
,	 "3" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
,	 "4" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
,	 "5" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
,	 "6" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
,	 "7" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
,	 "8" => $def_photo		# "%%%--girldat_main_photo--%%%"
,	 "9" => $girl_photo_list_part		# "%%%--girl_photo_list_part--%%%"
,	"10" => $girl_if_movie_part		# "%%%--girl_if_movie_part--%%%"
,	"11" => $girl_if_diary_part		# "%%%--girl_if_diary_part--%%%"
,	"12" => $girl_enquete_list_part		# "%%%--girl_enquete_list_part--%%%"
,	"13" => nl2br( $gbdat[ 'comment' ] )		# "%%%--girldat_shop_comment--%%%"
,	"14" => nl2br( $gbdat[ 'message' ] )		# "%%%--girldat_girl_message--%%%"
,	"16" => $girl_sche_date_part		# "%%%--girl_sche_date_part--%%%"
,	"17" => $girl_sche_value_part		# "%%%--girl_sche_value_part--%%%"

,	"19" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
,	"20" => $girl_next_sche_word		# "%%%--girl_next_sche_word--%%%"

,	"21" => $schedule_girl_part		# "%%%--schedule_girl_part--%%%"

,	"23" => $if_schedule_s_on		# "%%%--if_schedule_s_on--%%%"
,	"25" => $if_schedule_25_on
,	"27" => $if_schedule_27_on
#,	"23" => $gbdat[ 'message' ]		# "%%%--girldat_message--%%%"

,	"28" => $girl_photo_count		# "%%%--girl_photo_count--%%%"
,	"29" => $girl_photo_thumb_part		# "%%%--girl_photo_thumb_part--%%%"

,	"30" => "/reserve/cast/".$gbdat[ 'photo_key' ]."/"		# "%%%--reserve_link_url--%%%"
,	"31" => $if_photo_blog_icon		# "%%%--if_photo_blog_icon--%%%"
,	"32" => $if_movie_link_icon		# "%%%--if_movie_link_icon--%%%"
,	"33" => $girl_if_newface		# "%%%--girl_if_newface--%%%"

,	"35" => $girl_if_diary_button		# "%%%--girl_if_diary_button--%%%"
,	"36" => $girl_if_movie_button		# "%%%--girl_if_movie_button--%%%"

,	"38" => $girl_if_newface_icon		# "%%%--girl_if_newface_icon--%%%"
,	"39" => $girl_if_diary_icon		# "%%%--girl_if_diary_icon--%%%"

,	"40" => $if_hygiene_date		# "%%%--if_hygiene_date--%%%"

,	"44" => $customer_comment		# "%%%--customer_comment--%%%"
,	"45" => $customer_add		# "%%%--if_customer_add--%%%"
,	"46" => $customer_extra		# "%%%--if_customer_extra--%%%"

,	"48" => $miss_ekichika_banner		# "%%%--miss_ekichika_banner--%%%"
,	"49" => $e_yoyaku_banner		# "%%%--e_yoyaku_banner--%%%"
,	"50" => $gbdat[ 'photo_key' ]		# "%%%--girldat_key_id--%%%"

,	"51" => $girldat_mk_age		# "%%%--girldat_mk_age--%%%"
,	"52" => $girldat_ks_age		# "%%%--girldat_ks_age--%%%"
,	"53" => $girldat_mk_ks_age		# "%%%--girldat_mk_ks_age--%%%"

,	"55" => $gravure_part		# "%%%--gravure_part--%%%"

,	"61" => $gic_tbc_c		# "%%%--smoking_param_value--%%%"
,	"62" => $gic_tbc_n		# "%%%--smoking_param_name--%%%"
,	"63" => $gic_tto_c		# "%%%--tatoo_param_value--%%%"
,	"64" => $gic_tto_n		# "%%%--tatoo_param_name--%%%"

,	"65" => $gic_tb2021_c		# "%%%--smoking_p2021_value--%%%"
,	"66" => $gic_tb2021_n		# "%%%--smoking_p2021_name--%%%"

,	"71" => $girldat_survey_dl_btype		# "%%%--girldat_survey_dl_btype--%%%"
,	"72" => $girldat_survey_dl_star		# "%%%--girldat_survey_dl_star--%%%"
,	"73" => $girldat_survey_dl_smoking		# "%%%--girldat_survey_dl_smoking--%%%"

,	"81" => $girldat_survey_tr_btype		# "%%%--girldat_survey_tr_btype--%%%"
,	"82" => $girldat_survey_tr_star		# "%%%--girldat_survey_tr_star--%%%"
,	"83" => $girldat_survey_tr_smoking		# "%%%--girldat_survey_tr_smoking--%%%"

,	"91" => $girldat_survey_td_btype		# "%%%--girldat_survey_td_btype--%%%"
,	"92" => $girldat_survey_td_star		# "%%%--girldat_survey_td_star--%%%"
,	"93" => $girldat_survey_td_smoking		# "%%%--girldat_survey_td_smoking--%%%"
);

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>