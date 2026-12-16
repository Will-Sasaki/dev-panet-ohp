<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 

$cmptd = $pdhtml[ $htmlFreePageCode ];

# 出勤データ用
$this_week = $webData->getScheDateArray();

$webData->getGirlBasicOrder();
$webData->getGirlDataList( "all" );
$allstar = $webData->getAllGirlOrder();

$webData->getScheGirlList();
$webData->getNextFullScheduleAll( $this_week );

$webData->addFullFromAllId();
$webData->girlFullDataConvert( Array( "TypeIcon" ) );


$gimp = "";
$_REQUEST[ 'select_girl' ] = "";
if ( isset( $_REQUEST[ 'girl' ] )  &&  $_REQUEST[ 'girl' ] != "all" )
{	$gimp = ryo36n::decode( $_REQUEST[ 'girl' ] );
	$_REQUEST[ 'select_girl' ] = $_REQUEST[ 'girl' ];
}

#if ( $_REQUEST[ 'select_girl' ] == ""  ||  !isset( $webData->girl_data[ $_REQUEST[ 'select_girl' ] ] ) )
if ( $_REQUEST[ 'select_girl' ] == ""  ||  ( $gimp != ""  &&  !isset( $webData->girl_data[ $gimp ] ) ) )
{	$gimp = "all";
	$_REQUEST[ 'select_girl' ] = "all";
} else if ( $gimp != ""  &&  isset( $webData->girl_data[ $gimp ] ) )
{	$selected_gdat = $webData->girl_data[ $gimp ];
	
}
/*
echo "<!-- ".$gimp." -->";
*/

$gorder_reading = Array();
$clm = "girl_id,photo_key,name";
$where = "shop_id = ".$shop_id."  AND  open_flag = 1  AND  EFFECTIVE_FLAG = 1";
$ext = " ORDER BY reading ASC";
$rtn = $mysql->select( $clm , "GirlDataBasic" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$gorder_reading[] = $data;
}



$limitPerOnePage = 5;

# 設定呼び出し
$setting = explode( "\n" , $cmptd[ 1 ] );
#echo $setting[ 0 ]."<hr />\n";
if ( isset( $setting[ 0 ] )  &&  is_numeric( Trim( $setting[ 0 ] ) ) )
{	$limitPerOnePage = (int)$setting[ 0 ];
}
if ( isset( $setting[ 1 ] ) )
{	$prev_page_link = $setting[ 1 ];
} else
{	$prev_page_link = "";
}
if ( isset( $setting[ 2 ] ) )
{	$prev_no_page = $setting[ 2 ];
} else
{	$prev_no_page = "";
}
if ( isset( $setting[ 3 ] ) )
{	$next_page_link = $setting[ 3 ];
} else
{	$next_page_link = "";
}
if ( isset( $setting[ 4 ] ) )
{	$next_no_page = $setting[ 4 ];
} else	
{	$next_no_page = "";
}
if ( isset( $setting[ 5 ] ) )
{	$page_link_url = $setting[ 5 ];
} else	
{	$page_link_url = $dual_domain_dir."/review.html";
}
if ( isset( $setting[ 6 ] ) )
{	$page_link_map = $setting[ 6 ];
} else	
{	$page_link_map = "";
}
if ( isset( $setting[ 7 ] ) )
{	$voice_post_url = $setting[ 7 ];
} else	
{	$voice_post_url = $dual_domain_dir."/review_post.html";
}
if ( isset( $setting[ 9 ] ) )
{	$voice_post_map = $setting[ 9 ];
} else	
{	$voice_post_map = "";
}

if ( isset( $setting[ 10 ] ) )
{	$page_num_link = $setting[ 10 ];
} else	
{	$page_num_link = "";
}
if ( isset( $setting[ 11 ] ) )
{	$page_num_current = $setting[ 11 ];
} else	
{	$page_num_current = "";
}

if ( isset( $setting[ 12 ] ) )
{	$btn_f_s_on = $setting[ 12 ];
} else	
{	$btn_f_s_on = "";
}
if ( isset( $setting[ 13 ] ) )
{	$btn_f_s_no = $setting[ 13 ];
} else	
{	$btn_f_s_no = "";
}

if ( isset( $setting[ 14 ] ) )
{	$btn_f_a_on = $setting[ 14 ];
} else	
{	$btn_f_a_on = "";
}
if ( isset( $setting[ 15 ] ) )
{	$btn_f_a_no = $setting[ 15 ];
} else	
{	$btn_f_a_no = "";
}



#if ( isset( $_REQUEST[ 'page_cnt' ] )  &&  (int)$_REQUEST[ 'page_cnt' ] > 0  &&  preg_match( "/^[0-9]*$/" , $_REQUEST[ 'page_cnt' ] ) )
if ( isset( $_REQUEST[ 'page_cnt' ] )  &&  (int)$_REQUEST[ 'page_cnt' ] > 1 )
{	$_REQUEST[ 'page_cnt' ] = (int)$_REQUEST[ 'page_cnt' ];
	$offset = $limitPerOnePage * ((int)$_REQUEST[ 'page_cnt' ]-1);
} else
{	$offset = 0;
	$_REQUEST[ 'page_cnt' ] = 1;
}


if ( isset( $_REQUEST[ 's' ] )  &&  $_REQUEST[ 's' ] == "t" )
{	
#	$all_cnt = $webData->getGICntChoice( $webData->sche_on );
#	$webData->getGirlImpreChoice( $webData->sche_on , $limitPerOnePage , $offset  );
	
#	select DISTINCT girl_id from GirlImpression where shop_id = 10 AND EFFECTIVE_FLAG = 1 AND process_flag = 2;
	$get_gid = Array();
	$clm = "DISTINCT girl_id";
	$tbl = "GirlImpression";
	$where = "EFFECTIVE_FLAG = 1  AND  process_flag = 2";
		$where .= "  AND  girl_id in (".implode( "," , $webData->sche_on ).")";
	$rtn = $mysql->select( $clm , $tbl , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$get_gid[] = $data[ 'girl_id' ];
	}
	
	$impre_list = Array();
	foreach ( $get_gid as $oneid )
	{	$clm = "*";
		$tbl = "GirlImpression";
		$where = "girl_id = ".$oneid." AND  EFFECTIVE_FLAG = 1  AND  process_flag = 2";
		$ext = " ORDER BY contribution_time DESC,impre_id DESC  LIMIT 1";
		$rtn = $mysql->select( $clm , $tbl , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$tmp_ctime = Str_Replace( Array("-"," ",":") , Array("","","") , $data[ 'contribution_time' ] );
			$data[ 'ctime' ] = $data[ 'contribution_time' ];
			if ( !isset( $impre_list[ $tmp_ctime ] ) )
			{	$impre_list[ $tmp_ctime ] = Array();
			}
			$impre_list[ $tmp_ctime ][ $data[ 'girl_id' ] ] = $data;
		}
	}
	krsort( $impre_list );
	
	$impre_data = Array();
	foreach ( $impre_list as $dt => $onelist )
	{	foreach ( $onelist as $onedata )
		{	$impre_data[] = $onedata;
		}
	}
	
	$all_cnt = Count( $impre_data );
	$page_filtter_count = "";
	
	$pager_show_flag = "0";
	
} else
{	
	$all_cnt = $webData->getGICount( $gimp );
	$webData->getGirlImpression( $gimp , $limitPerOnePage , $offset  );
	$impre_data = $webData->impre;
	$page_filtter_count = $all_cnt."件";
	$pager_show_flag = "1";
}


$all_page = (int)($all_cnt / $limitPerOnePage);
if ( ($all_cnt % $limitPerOnePage) != 0 )
{	$all_page++;
}

$next_page = "";
if ( $all_cnt > ($offset + $limitPerOnePage) )
{	$next_page = $_REQUEST[ 'page_cnt' ] + 1;
}

if ( $_REQUEST[ 'page_cnt' ] > 1 )
{	$prev_page = $_REQUEST[ 'page_cnt' ] - 1;
}




$cast_list_options = "";
$cast_list_options .= "	<option value=\"all\">全ての女の子</option>\n";
foreach ( $allstar as $oneid )
{	if ( isset( $webData->girl_data[ $oneid ] ) )
	{	$gbdat = $webData->girl_data[ $oneid ];
		$cast_list_options .= "	<option value=\"".$gbdat[ 'photo_key' ]."\"";
		if ( isset( $_REQUEST[ 'girl' ] )  &&  $_REQUEST[ 'girl' ] == $gbdat[ 'photo_key' ] )
		{	$cast_list_options .= " selected";
		}
		$cast_list_options .= ">".$gbdat[ 'name' ]."</option>\n";
	}
}

$cast_list_opt_reading = "";
$cast_list_opt_reading = "	<option value=\"all\">すべての女の子</option>\n";
foreach ( $gorder_reading as $gbdat )
{	$cast_list_opt_reading .= "\t<option value=\"".$gbdat[ 'photo_key' ]."\"";
	if ( isset( $_REQUEST[ 'girl' ] )  &&  $_REQUEST[ 'girl' ] == $gbdat[ 'photo_key' ] )
	{	$cast_list_opt_reading .= " selected";
	}
	$cast_list_opt_reading .= ">".$gbdat[ 'name' ]."</option>\n";
}




$pager_part = '';

#$btn_f_s_on
#$btn_f_s_no
#$btn_f_a_on
#$btn_f_a_no

$btn_filter_sche = "";
$btn_filter_all = "";

if ( isset( $_REQUEST[ 's' ] )  &&  $_REQUEST[ 's' ] == "t" )
{	$pager_url_base = $page_link_url."?s=t&amp;page_cnt=";
	$btn_filter_sche = $btn_f_s_on;
	$btn_filter_all = $btn_f_a_no;
	$page_filtter_name = "本日出勤の女の子";
} else if ( $_REQUEST[ 'select_girl' ] == "all" )
{	$pager_url_base = $page_link_url."?page_cnt=";
	$btn_filter_sche = $btn_f_s_no;
	$btn_filter_all = $btn_f_a_on;
	$page_filtter_name = "新着順";
} else
{	$pager_url_base = $page_link_url."?girl=".$_REQUEST[ 'girl' ]."&amp;page_cnt=";
	$btn_filter_sche = $btn_f_s_no;
	$btn_filter_all = $btn_f_a_no;
	$page_filtter_name = $selected_gdat[ 'name' ];
}

$pager_main = "";
$pager_all_a = "";

if ( isset( $prev_page ) )
{	#$to_prev_url = '<a href="'.$pager_url_base.$prev_page.'">前のページ</a>&nbsp;\n';
	$to_prev_url = $pager_url_base.$prev_page.$page_link_map;
	$to_prev_page = Str_Replace( "%%%--to_prev_url--%%%" , $to_prev_url , $prev_page_link );
} else
{	$to_prev_page = $prev_no_page;
}

# 1は必ず表示
if ( $_REQUEST[ 'page_cnt' ] > 1 )
{	$pager_main .= "	<a href=\"".$pager_url_base."1".$page_link_map."\">1</a>&nbsp;\n";
	$pager_all_a .= Str_Replace( Array( "%%%--target_url--%%%","%%%--target_number--%%%" ) , Array( $pager_url_base,"1" ) , $page_num_link );
#"	<a href=\"".$pager_url_base."1".$page_link_map."\">1</a>&nbsp;\n";
} else
{	$pager_main .= "	1&nbsp;\n";
	$pager_all_a .= Str_Replace( Array( "%%%--target_number--%%%" ) , Array( "1" ) , $page_num_current );
"	<a>1</a>&nbsp;\n";
}


if ( $all_page > 1 )
{	if ( $all_page <= 7 )
	{	# 7個までは全表示
		$ist = 2;
		$ied = $all_page;
		$aft = "";
	} else
	{	# 8以上は分岐
		if ( $_REQUEST[ 'page_cnt' ] <= 4 )
		{	$ist = 2;
			$ied = 6;
			$after_page = "	<a href=\"".$pager_url_base."7".$page_link_map."\">…</a>&nbsp;\n";
			$after_all_a = Str_Replace( Array( "%%%--target_url--%%%","%%%--target_number--%%%" ) , Array( $pager_url_base."7".$page_link_map,"…" ) , $page_num_link );
#"	<a href=\"".$pager_url_base."7".$page_link_map."\">…</a>&nbsp;\n";
		} else
		{	#$pager_main .= '	…&nbsp;\n';
			$pager_main .= "	<a href=\"".$pager_url_base.($_REQUEST[ 'page_cnt' ] - 3).$page_link_map."\">…</a>&nbsp;\n";
			$pager_all_a .= Str_Replace( Array( "%%%--target_url--%%%","%%%--target_number--%%%" ) , Array( $pager_url_base.($_REQUEST[ 'page_cnt' ] - 3).$page_link_map,"…" ) , $page_num_link );
#"	<a href=\"".$pager_url_base.($_REQUEST[ 'page_cnt' ] - 3).$page_link_map."\">…</a>&nbsp;\n";
			
			if ( $_REQUEST[ 'page_cnt' ] > ( $all_page - 3 ) )
			{	$ist = $all_page - 4;
				$ied = $all_page;
			} else
			{	$ist = $_REQUEST[ 'page_cnt' ] - 2;
				$ied = $_REQUEST[ 'page_cnt' ] + 2;
			}
			
			if ( $_REQUEST[ 'page_cnt' ] < ( $all_page - 3 ) )
			{	$after_page = "	<a href=\"".$pager_url_base.($_REQUEST[ 'page_cnt' ] + 3).$page_link_map."\">…</a>&nbsp;\n";
				#$after_page = '	…&nbsp;\n';
				$after_all_a = Str_Replace( Array( "%%%--target_url--%%%","%%%--target_number--%%%" ) , Array( $pager_url_base.($_REQUEST[ 'page_cnt' ] + 3).$page_link_map,"…" ) , $page_num_link );
			}
		}
		
		
	}
	
	for ( $i = $ist;  $i <= $ied;  $i++ )
	{	if ( $i == $_REQUEST[ 'page_cnt' ] )
		{	$pager_main .= $i."&nbsp;";
			$pager_all_a .= Str_Replace( Array( "%%%--target_number--%%%" ) , Array( $i ) , $page_num_current );
		} else
		{	$pager_main .= "<a href=\"".$pager_url_base.$i.$page_link_map."\">".$i."</a>&nbsp;\n";
			$pager_all_a .= Str_Replace( Array( "%%%--target_url--%%%","%%%--target_number--%%%" ) , Array( $pager_url_base.$i.$page_link_map,$i ) , $page_num_link );
#"<a href=\"".$pager_url_base.$i.$page_link_map."\">".$i."</a>&nbsp;\n";
		}
	}
	if ( isset( $after_page ) )
	{	$pager_main .= $after_page;
		$pager_all_a .= $after_all_a;
#	}
#	if ( $_REQUEST[ 'page_cnt' ] > ( $all_page - 3 )  &&  $all_page > 7 )
#	{
		$pager_main .= "<a href=\"".$pager_url_base.$all_page.$page_link_map."\">".$all_page."</a>&nbsp;\n";
		$pager_all_a .= "<a href=\"".$pager_url_base.$all_page.$page_link_map."\">".$all_page."</a>&nbsp;\n";
	}
	
}


if ( $_REQUEST[ 'page_cnt' ] != $all_page  &&  $all_page != 1  &&  $next_page != "" )
{	#$to_next_url .= '<a href="'.$pager_url_base.$next_page.'">次のページ</a>\n';
	$to_next_url = $pager_url_base.$next_page.$page_link_map;
	$to_next_page = Str_Replace( "%%%--to_next_url--%%%" , $to_next_url , $next_page_link );
} else
{	$to_next_page = $next_no_page;
}

$repl_bfr_ary = Array
(	"0" => "%%%--pager_main--%%%"
,	"1" => "%%%--to_prev_page--%%%"
,	"2" => "%%%--to_next_page--%%%"
,	"3" => "%%%--all_page_count--%%%"
,	"4" => "%%%--now_show_page--%%%"
,	"10" => "%%%--pager_all_a--%%%"
);
$repl_aft_ary = Array
(	"0" => $pager_main		# "%%%--pager_main--%%%"
,	"1" => $to_prev_page		# "%%%--to_prev_page--%%%"
,	"2" => $to_next_page		# "%%%--to_next_page--%%%"
,	"3" => $all_page		# "%%%--all_page_count--%%%"
,	"4" => $_REQUEST[ 'page_cnt' ]		# "%%%--now_show_page--%%%"
,	"10" => $pager_all_a		# "%%%--pager_all_a--%%%"
);
$pager_part = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 2 ] );

if ( $pager_show_flag != "1" )
{	$pager_part = "";
}

$voice_list_repeats = "";
$vcnt = 0;
foreach ( $impre_data as $onedat )
{	if ( isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
	{	$gbdat = $webData->girl_data[ $onedat[ 'girl_id' ] ];
		$vcnt++;
		
		if ( isset( $webData->girl_full[ $oneid ] ) )
		{	$gcdat = $webData->girl_full[ $oneid ];
		}
		if ( !isset( $gbdat[ 'icon' ] ) )
		{	$gbdat[ 'icon' ] = Array();
		}
		
		$mini_photo = $gbdat[ 'photo_s' ];
		$list_photo = $gbdat[ 'photo_l' ];
		
		$nextsche_code = "2";
		if ( in_array( $oneid , $webData->sche_on ) )
		{	$scdate = "本日出勤&nbsp;";
			$nextsche_code = "1";
			
			$tt = $webData->schedule[ $oneid ];
			$sctime = "";
			if ( $tt[ 'st_h' ] == "77" )
			{	$sctime .= "日の出";
			} else
			{	$sctime .= Str_pad( $tt[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT );
			}
			$sctime .= "～";
			if ( $tt[ 'ed_h' ] == "88" )
			{	$sctime .= "LAST&nbsp;";
			} else if ( $tt[ 'ed_h' ] == "0" )
			{	$sctime .= "24:".Str_pad( $tt[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			} else
			{	$sctime .= Str_pad( $tt[ 'ed_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 'ed_m' ] , 2 , "0" , STR_PAD_LEFT );
			}
			
		} else if ( isset( $gbdat[ 'next_sche' ] ) )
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
			} else if ( $tt[ 2 ] == "0" )
			{	$sctime .= "24:".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
			} else
			{	$sctime .= Str_pad( $tt[ 2 ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $tt[ 3 ] , 2 , "0" , STR_PAD_LEFT );
			}
		} else
		{	$scdate = "";
			$sctime = "要電話確認";
		}
		
		
		$girl_type_icon_list = "";
		if ( isset( $cmptd[ 5 ] ) )
		{	# girl_type_icon_list
			foreach ( $gbdat[ 'icon' ] as $oneiid )
			{	$icon_fn = $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/type_icon/sicon_".$oneiid.".png";
				$girl_type_icon_list .= Trim( Str_Replace
					(	Array( "%%%--girldat_type_code--%%%" , "%%%--girldat_type_name--%%%" )
					#,	Array("/".$icon_fn , $webData->icon_name[ $oneiid ])
					,	Array( $oneiid , $webData->icon_name[ $oneiid ] )
					,	$cmptd[ 5 ]
					) );
			}
		}
		
		$voice_point_repeat = "";
		if ( isset( $cmptd[ 4 ] )  &&  $onedat[ 'impre_point' ] != 0 )
		{	for ( $i = 1;  $i <= $onedat[ 'impre_point' ];  $i++ )
			{	$voice_point_repeat .= $cmptd[ 4 ];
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
		
		if ( isset( $gbdat[ 'photo_ary' ][ 0 ] )  &&  $gbdat[ 'photo_ary' ][ 0 ] != "" )
		{	$label_photo = $dual_domain_dir."/photo/".$gbdat[ 'photo_key' ]."/".$gbdat[ 'photo_ary' ][ 0 ].".jpg";
			
		} else
		{	$label_photo = $dual_domain_dir."/com/temp4/img/nophoto.jpg";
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
		,	"11" => "%%%--girldat_next_sche_date--%%%"
		,	"12" => "%%%--girldat_next_sche_time--%%%"
		,	"13" => "%%%--voice_count--%%%"
		,	"14" => "%%%--voice_title--%%%"
		,	"15" => "%%%--voice_body--%%%"
		,	"16" => "%%%--voice_name--%%%"
		,	"17" => "%%%--voice_point_num--%%%"
		,	"18" => "%%%--voice_point_repeat--%%%"
		,	"19" => "%%%--voice_date--%%%"
		,	"20" => "%%%--voice_post_url--%%%"
		,	"22" => "%%%--girldat_photo_s--%%%"
		,	"23" => "%%%--girldat_photo_l--%%%"
		,	"24" => "%%%--girldat_photo_f--%%%"
		,	"25" => "%%%--girldat_catch_copy--%%%"
		,	"31" => "%%%--voice_point_star--%%%"
		,	"41" => "%%%--girldat_photo_1--%%%"
		);
		$temp_repl_aft = Array
		(	 "0" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
		,	 "1" => $mini_photo		# "%%%--girldat_mini_photo--%%%"
		,	 "2" => $list_photo		# "%%%--girldat_list_photo--%%%"
		,	 "3" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
		,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
		,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
		,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
		,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
		,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
		,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
		,	"10" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
		,	"11" => $scdate		# "%%%--girldat_next_sche_date--%%%"
		,	"12" => $sctime		# "%%%--girldat_next_sche_time--%%%"
		,	"13" => $vcnt		# "%%%--voice_count--%%%"
		,	"14" => $onedat[ 'impre_title' ]		# "%%%--voice_title--%%%"
		,	"15" => $onedat[ 'impre_content' ]		# "%%%--voice_body--%%%"
		,	"16" => $onedat[ 'guest_name' ]		# "%%%--voice_name--%%%"
		,	"17" => $onedat[ 'impre_point' ]		# "%%%--voice_point_num--%%%"
		,	"18" => $voice_point_repeat		# "%%%--voice_point_repeat--%%%"
		,	"19" => Str_Replace( "-" , "/" , SubStr( $onedat[ 'ctime' ] , 5 , 5 ) )		# "%%%--voice_date--%%%"
		,	"20" => $voice_post_url."?girl=".$gbdat[ 'photo_key' ].$voice_post_map		# "%%%--voice_post_url--%%%"
		,	"22" => $gbdat[ 'photo_s' ]		# "%%%--girldat_photo_s--%%%"
		,	"23" => $gbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
		,	"24" => $gbdat[ 'photo_f' ]		# "%%%--girldat_photo_f--%%%"
		,	"25" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
		,	"31" => $voice_point_star		# "%%%--voice_point_star--%%%"
		,	"41" => $label_photo		# "%%%--girldat_photo_1--%%%"
		);
		
		$voice_list_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 3 ] );
		
		
	}
}


$mainpart_repl_bfr = Array
(	"0" => "%%%--cast_list_options--%%%"
,	"1" => "%%%--voice_list_repeats--%%%"
,	"2" => "%%%--pager_part--%%%"
,	"10" => "%%%--cast_list_opt_reading--%%%"
,	"11" => "%%%--btn_filter_sche--%%%"
,	"12" => "%%%--btn_filter_all--%%%"
,	"21" => "%%%--page_filtter_count--%%%"
,	"22" => "%%%--page_filtter_name--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	"0" => $cast_list_options		# "%%%--cast_list_options--%%%"
,	"1" => $voice_list_repeats		# "%%%--voice_list_repeats--%%%"
,	"2" => $pager_part		# "%%%--pager_part--%%%"
,	"10" => $cast_list_opt_reading
,	"11" => $btn_filter_sche
,	"12" => $btn_filter_all
,	"21" => $page_filtter_count		#$all_cnt
,	"22" => $page_filtter_name
);

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>