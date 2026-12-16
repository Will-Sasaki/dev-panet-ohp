<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}
$cmptd = $pdhtml[ $htmlFreePageCode ];

# 出勤データ用
$this_week = $webData->getScheDateArray();

$webData->getGirlBasicOrder();
$webData->getGirlDataList( "all" );
$allstar = $webData->getAllGirlOrder();

$webData->getScheGirlList();
$webData->getNextFullScheduleAll( $this_week );

$webData->addFullFromAllId();
#$webData->girlFullDataConvert( Array( "DataPhoto" , "TypeIcon" ) );
$webData->girlFullDataConvert( Array( "TypeIcon" ) );

$webData->addFullFromAllId();
$webData->girlFullDataConvert( Array( "TypeIcon" ) );


$_REQUEST[ 'select_girl' ] = "";
#if ( isset( $_REQUEST[ 'girl' ] )  &&  $_REQUEST[ 'girl' ] != "all" )
if ( isset( $_REQUEST[ 'girl' ] )  &&  $_REQUEST[ 'girl' ] != "all"  &&  preg_match( "/^[a-z0-9]{8}$/" , $_REQUEST[ 'girl' ] ) )
{	$gimp = ryo36n::decode( $_REQUEST[ 'girl' ] );
	$_REQUEST[ 'select_girl' ] = $_REQUEST[ 'girl' ];
} else if ( isset( $_REQUEST[ 'girl' ] )  &&  $_REQUEST[ 'girl' ] != "all" )
{	header( "Location: /voice.html" );
		exit;
}

#if ( $_REQUEST[ 'select_girl' ] == ""  ||  !isset( $webData->girl_data[ $_REQUEST[ 'select_girl' ] ] ) )
if ( $_REQUEST[ 'select_girl' ] == "" )
{	$gimp = "all";
	$_REQUEST[ 'select_girl' ] = "all";
}
/*
echo "<!-- ".$gimp." -->";
*/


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


$all_cnt = $webData->getGICount( $gimp );



$all_page = (int)($all_cnt / $limitPerOnePage);
if ( ($all_cnt % $limitPerOnePage) != 0 )
{	$all_page++;
}


if ( isset( $_REQUEST[ 'page_cnt' ] )  &&  is_numeric( $_REQUEST[ 'page_cnt' ] )  &&  $_REQUEST[ 'page_cnt' ] > 0  &&  $_REQUEST[ 'page_cnt' ] <= $all_page )
{	$offset = $limitPerOnePage * ($_REQUEST[ 'page_cnt' ]-1);
} else
{	$offset = 0;
	$_REQUEST[ 'page_cnt' ] = 1;
}
$webData->getGirlImpression( $gimp , $limitPerOnePage , $offset  );

#echo "<!-- ".$offset." -->";

if ( $all_cnt > ($offset + $limitPerOnePage) )
{	$next_page = $_REQUEST[ 'page_cnt' ] + 1;
}

#if ( $_REQUEST[ 'page_cnt' ] != 0 )
if ( $offset != 0 )
{	$prev_page = $_REQUEST[ 'page_cnt' ] - 1;
}




$cast_list_options = "";
$cast_list_options .= "	<option value=\"all\">全ての女の子</option>\n";

foreach ( $allstar as $oneid )
{	if ( isset( $webData->girl_data[ $oneid ] ) )
	{	$gbdat = $webData->girl_data[ $oneid ];
		$cast_list_options .= "	<option value=\"".$gbdat[ 'photo_key' ]."\"";
		if ( isset( $_REQUEST[ 'girl' ] )  &&  $_REQUEST[ 'girl' ] == $gbdat[ 'photo_key' ] )
		{	$cast_list_options .= ' selected';
		}
		$cast_list_options .= ">".$gbdat[ 'name' ]."</option>\n";
	}
}



$pager_part = '';



if ( $_REQUEST[ 'select_girl' ] == "all" )
{	$pager_url_base = "voice.html?page_cnt=";
} else
{	$pager_url_base = "voice.html?girl=".$_REQUEST[ 'girl' ]."&amp;page_cnt=";
}

$pager_main = "";

if ( isset( $prev_page ) )
{	#$to_prev_url = '<a href="'.$pager_url_base.$prev_page.'">前のページ</a>&nbsp;\n';
	$to_prev_url = $pager_url_base.$prev_page;
	$to_prev_page = Str_Replace( "%%%--to_prev_url--%%%" , $to_prev_url , $prev_page_link );
} else
{	$to_prev_page = $prev_no_page;
}

# 1は必ず表示
if ( $_REQUEST[ 'page_cnt' ] > 1 )
{	$pager_main .= "	<a href=\"".$pager_url_base."1\">1</a>&nbsp;\n";
} else
{	$pager_main .= "	1&nbsp;";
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
			$after_page = "	<a href=\"".$pager_url_base."7\">…</a>&nbsp;\n";
		} else
		{	#$pager_main .= '	…&nbsp;\n';
			$pager_main .= "	<a href=\"".$pager_url_base.($_REQUEST[ 'page_cnt' ] - 3)."\">…</a>&nbsp;\n";
			
			if ( $_REQUEST[ 'page_cnt' ] > ( $all_page - 3 ) )
			{	$ist = $all_page - 4;
				$ied = $all_page;
			} else
			{	$ist = $_REQUEST[ 'page_cnt' ] - 2;
				$ied = $_REQUEST[ 'page_cnt' ] + 2;
			}
			
			if ( $_REQUEST[ 'page_cnt' ] < ( $all_page - 3 ) )
			{	$after_page = "	<a href=\"".$pager_url_base.($_REQUEST[ 'page_cnt' ] + 3)."\">…</a>&nbsp;\n";
				#$after_page = '	…&nbsp;\n';
			}
		}
		
		
	}
	
	for ( $i = $ist;  $i <= $ied;  $i++ )
	{	if ( $i == $_REQUEST[ 'page_cnt' ] )
		{	$pager_main .= $i.'&nbsp;';
		} else
		{	$pager_main .= "<a href=\"".$pager_url_base.$i."\">".$i."</a>&nbsp;\n";
		}
	}
	if ( isset( $after_page ) )
	{	$pager_main .= $after_page;
#	}
#	if ( $_REQUEST[ 'page_cnt' ] > ( $all_page - 3 )  &&  $all_page > 7 )
#	{
		$pager_main .= "<a href=\"".$pager_url_base.$all_page."\">".$all_page."</a>&nbsp;\n";
	}
	
}


if ( $_REQUEST[ 'page_cnt' ] != $all_page  &&  $all_page != 1 )
{	#$to_next_url .= '<a href="'.$pager_url_base.$next_page.'">次のページ</a>\n';
	$to_next_url = $pager_url_base;
	if ( isset( $next_page ) )
	{	$to_next_url .= $next_page;
	}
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
);
$repl_aft_ary = Array
(	"0" => $pager_main		# "%%%--pager_main--%%%"
,	"1" => $to_prev_page		# "%%%--to_prev_page--%%%"
,	"2" => $to_next_page		# "%%%--to_next_page--%%%"
,	"3" => $all_page		# "%%%--all_page_count--%%%"
,	"4" => $_REQUEST[ 'page_cnt' ]		# "%%%--now_show_page--%%%"
);
$pager_part = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 2 ] );



$voice_list_repeats = "";
$vcnt = 0;
foreach ( $webData->impre as $onedat )
{	if ( isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
	{	$gbdat = $webData->girl_data[ $onedat[ 'girl_id' ] ];
		$vcnt++;
		
		if ( isset( $webData->girl_full[ $oneid ] ) )
		{	$gcdat = $webData->girl_full[ $oneid ];
		}
		if ( !isset( $gbdat[ 'icon' ] ) )
		{	$gbdat[ 'icon' ] = Array();
		}
		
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
		if ( isset( $cmptd[ 4 ] )  &&  $onedat[ 'impre_point' ] != 0 )
		{	for ( $i = 1;  $i <= $onedat[ 'impre_point' ];  $i++ )
			{	$voice_point_repeat .= $cmptd[ 4 ];
			}
		}
		
		
		$girl_if_non_smoking = "";
		if ( isset( $cmptd[ 6 ] )  &&  $gbdat[ 'smoking' ] == "2" )
		{	
			$girl_if_non_smoking = $cmptd[ 6 ];
			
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
		,	"21" => "%%%--voice_onegirl_url--%%%"
		,	"25" => "%%%--girldat_catch_copy--%%%"
		,	"33" => "%%%--girl_if_non_smoking--%%%"
		);
		$temp_repl_aft = Array
		(	 "0" => "profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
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
		,	"11" => $scdate		# "%%%--girldat_next_sche_date--%%%"
		,	"12" => $sctime		# "%%%--girldat_next_sche_time--%%%"
		,	"13" => $vcnt		# "%%%--voice_count--%%%"
		,	"14" => $onedat[ 'impre_title' ]		# "%%%--voice_title--%%%"
		,	"15" => $onedat[ 'impre_content' ]		# "%%%--voice_body--%%%"
		,	"16" => $onedat[ 'guest_name' ]		# "%%%--voice_name--%%%"
		,	"17" => $onedat[ 'impre_point' ]		# "%%%--voice_point_num--%%%"
		,	"18" => $voice_point_repeat		# "%%%--voice_point_repeat--%%%"
		,	"19" => Str_Replace( "-" , "/" , SubStr( $onedat[ 'ctime' ] , 5 , 5 ) )		# "%%%--voice_date--%%%"
		,	"20" => "voice_post.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--voice_post_url--%%%"
		,	"21" => "voice.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--voice_onegirl_url--%%%"
		,	"25" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
		,	"33" => $girl_if_non_smoking		# "%%%--girl_if_non_smoking--%%%"
		);
		
		$voice_list_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , $cmptd[ 3 ] );
		
		
	}
}


$mainpart_repl_bfr = Array
(	"0" => "%%%--cast_list_options--%%%"
,	"1" => "%%%--voice_list_repeats--%%%"
,	"2" => "%%%--pager_part--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	"0" => $cast_list_options		# "%%%--cast_list_options--%%%"
,	"1" => $voice_list_repeats		# "%%%--voice_list_repeats--%%%"
,	"2" => $pager_part		# "%%%--pager_part--%%%"
);

$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/_dtf/templete.php" );
?>