<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}

if ( !isset( $pdhtml[ $htmlFreePageCode ] )  ||  !isset( $pdhtml[ $htmlFreePageCode ][ 0 ] ) )
{	echo "page not found";
		exit();
}

# 1ページに表示する数
$pp = 25;


$clm_dec = Array( "name" , "reading" );
$clm_plain = Array( "girl_id" , "age" , "photo_key" , "tall" , "bust" , "bcup" , "waist" , "hip" , "catch_copy" );

if ( isset( $_REQUEST[ 'girl' ] )  &&  $_REQUEST[ 'girl' ] != "" )
{	
	$clm = implode( "," , $clm_dec ).",".implode( "," , $clm_plain );
	$tbl = "GirlDataBasic";
	$where = "photo_key = '".$_REQUEST[ 'girl' ]."'";
	$rtn = $mysql->select( $clm , $tbl , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$gbdat = Array();
		foreach ( $clm_dec as $k )
		{	$gbdat[ $k ] = mb_convert_encoding( $data[ $k ] , "UTF-8" , "SJIS" );
		}
		foreach ( $clm_plain as $k )
		{	$gbdat[ $k ] = $data[ $k ];
		}
	}
}

# ##### 全件数

# 2カ月前の1日
#$f_date = Date( "Ymd" , mktime( 0,0,0, (Date("n") - 2) , 1 , Date( "Y" )  ) );
## 91日前
#$f_date = Date( "Ymd" , strtotime( "-91 day" ) );
# 3か月前
$f_date = Date( "Ymd" , strtotime( "-3 month" ) );

$clm = "Count(PhotoDiaryData.pdd_id) as cnt";
$tbl = "PhotoDiaryData RIGHT JOIN GirlDataBasic ON PhotoDiaryData.girl_id = GirlDataBasic.girl_id";
$where = "PhotoDiaryData.shop_id = ".$shop_id;
	$where .= "  AND  GirlDataBasic.open_flag = 1";
if ( isset( $_REQUEST[ 'girl' ] )  &&  isset( $gbdat ) )
{	$where .= "  AND  GirlDataBasic.photo_key = '".$_REQUEST[ 'girl' ]."'";
}
	$where .= "  AND  PhotoDiaryData.diary_open = 1";
	$where .= "  AND  PhotoDiaryData.diary_date >= ".$f_date;
$rtn = $mysql->select( $clm , $tbl , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$cnt_all = $data[ 'cnt' ];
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
$pd_list = Array();
$gid_list = Array();
$clm = "PhotoDiaryData.*";
$tbl = "PhotoDiaryData RIGHT JOIN GirlDataBasic ON PhotoDiaryData.girl_id = GirlDataBasic.girl_id";
$where = "PhotoDiaryData.shop_id = ".$shop_id;
	$where .= "  AND  GirlDataBasic.open_flag = 1";
if ( isset( $_REQUEST[ 'girl' ] )  &&  isset( $gbdat ) )
{	$where .= "  AND  GirlDataBasic.photo_key = '".$_REQUEST[ 'girl' ]."'";
}
	$where .= "  AND  PhotoDiaryData.diary_open = 1";
	$where .= "  AND  PhotoDiaryData.diary_date >= ".$f_date;
$ext = " ORDER BY diary_time DESC";
	$ext .= " LIMIT ".$pp;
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
if ( !isset( $gbdat )  &&  Count( $gid_list ) > 0 )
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



##########
# デザインメイン部分作成

/*
0 全体枠
1 記事一つ分
2 タイトルバー(全体)
3 タイトルバー(個別)
4 件数情報
5 
6 
*/

$cmptd = $pdhtml[ $htmlFreePageCode ];


# ##### タイトルバー
if ( isset( $gbdat ) )
{	# ### キャスト指定
	$gprof_url = "https://".$shop_data[ 'pc_url' ]."/profile/".$gbdat[ 'photo_key' ]."/";
	
	$temp_repl_bfr = Array
	(	 "1" => "%%%--girldat_prof_url--%%%"
	#,	 "2" => "%%%--girldat_photo_s--%%%"
	#,	 "3" => "%%%--girldat_photo_l--%%%"
	,	 "4" => "%%%--girldat_name--%%%"
	,	 "5" => "%%%--girldat_age--%%%"
	,	"11" => "%%%--girldat_size_tall--%%%"
	,	"12" => "%%%--girldat_size_bust--%%%"
	,	"13" => "%%%--girldat_size_cup--%%%"
	,	"14" => "%%%--girldat_size_waist--%%%"
	,	"15" => "%%%--girldat_size_hip--%%%"
	,	"16" => "%%%--girldat_catch_copy--%%%"
	#,	"21" => "%%%--girl_if_newface--%%%"
	#,	"22" => "%%%--girl_type_icon_list--%%%"
	#,	"23" => "%%%--girl_sche_info--%%%"
	#,	"3" => ""
	);
	$temp_repl_aft = Array
	(	 "1" => $gprof_url		# "%%%--girldat_prof_url--%%%"
	#,	 "2" => $gbdat[ 'photo_s' ]		# "%%%--girldat_photo_s--%%%"
	#,	 "3" => $gbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
	,	 "4" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
	,	 "5" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
	,	"11" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
	,	"12" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
	,	"13" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
	,	"14" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
	,	"15" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
	,	"16" => $gbdat[ 'catch_copy' ]		# "%%%--girldat_catch_copy--%%%"
	#,	"21" => $girl_if_newface		# "%%%--girl_if_newface--%%%"
	#,	"22" => $girl_type_icon_list		# "%%%--girl_type_icon_list--%%%"
	#,	"23" => $girl_sche_info		# "%%%--girl_sche_info--%%%"
	#,	"3" => ""
	);
	$page_title_bar = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 3 ] , "UTF-8" , "SJIS" ) );
	$article_list_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/".$gbdat[ 'photo_key' ]."/";
	if ( $_SERVER[ 'SERVER_NAME' ] == "ft6-pd.nyanq2980.com" )
	{	$article_list_url = "https://ft6.nyanq2980.com/photodiary/".$gbdat[ 'photo_key' ]."/";
	}
} else
{	# ### 全体
	$page_title_bar = mb_convert_encoding( $cmptd[ 2 ] , "UTF-8" , "SJIS" );
	$article_list_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/";
	if ( $_SERVER[ 'SERVER_NAME' ] == "ft6-pd.nyanq2980.com" )
	{	$article_list_url = "https://ft6.nyanq2980.com/photodiary/";
	}
}


# ##### 記事一覧
$article_repeats = "";
if ( isset( $cmptd[ 1 ] ) )
{	foreach ( $pd_list as $one )
	{	
		if ( isset( $gbdat ) )
		{	$gdat = $gbdat;
		} else
		{	$gdat = $girl_data[ $one[ 'girl_id' ] ];
		}
		
		$profile_url = "https://".$shop_data[ 'pc_url' ]."/profile/".$gdat[ 'photo_key' ]."/";
		if ( $_SERVER[ 'SERVER_NAME' ] == "ft6-pd.nyanq2980.com" )
		{	$profile_url = "https://ft6.nyanq2980.com/profile.html?girl=".$gdat[ 'photo_key' ];
		} else if ( !in_array( $shop_data[ 'temp_num' ] , Array(1,5) ) )
		{	$profile_url = "https://".$shop_data[ 'pc_url' ]."/profile.html?girl=".$gdat[ 'photo_key' ];
		}
		
		$article_url = "https://".$shop_data[ 'pc_url' ]."/photodiary/".$gdat[ 'photo_key' ]."/".$one[ 'url_key' ]."/";
		if ( $_SERVER[ 'SERVER_NAME' ] == "ft6-pd.nyanq2980.com" )
		{	$article_url = "https://ft6.nyanq2980.com/photodiary/".$gdat[ 'photo_key' ]."/".$one[ 'url_key' ]."/";
		}
		$article_time = Str_Replace( "-" , "/" , SubStr( $one[ 'diary_time' ] , 5 , 11 ) );
		$article_photo = "/photo/".SubStr( $one[ 'diary_time' ] , 2 , 2 ).SubStr( $one[ 'diary_time' ] , 5 , 2 )."/".$one[ 'image_fn_1' ];
		if ( $one[ 'image_fn_1' ] == ""  ||  !file_exists( "/drd/".$shop_data[ 'doc_root' ]."/pd/".$article_photo ) )
		{	$article_photo = "/logo.svg";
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
		,	"12" => base64_decode( $one[ 'diary_title' ] )		# "%%%--article_title--%%%"
		,	"13" => base64_decode( $one[ 'diary_content' ] )		# "%%%--article_body--%%%"
		,	"14" => $article_photo		# "%%%--article_photo_url--%%%"
		,	"21" => $article_time		# "%%%--article_time--%%%"
		,	"31" => $gdat[ 'name' ]		# "%%%--girldat_name--%%%"
		,	"32" => $gdat[ 'age' ]		# "%%%--girldat_age--%%%"
		,	"33" => $profile_url		# "%%%--girldat_prof_url--%%%"
		);
		$article_repeats .= Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 1 ] , "UTF-8" , "SJIS" ) );
		
	}
}
$article_count = "";
if ( $article_repeats == "" )
{	$article_repeats = "写メ日記が投稿されておりません。";
} else
{	
	if ( isset( $cmptd[ 4 ] ) )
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
		$article_count = Str_Replace( $temp_repl_bfr , $temp_repl_aft , mb_convert_encoding( $cmptd[ 4 ] , "UTF-8" , "SJIS" ) );
	}
}


$mainpart_repl_bfr = Array
(	"1" => "%%%--article_count--%%%"
,	"2" => "%%%--article_repeats--%%%"
#,	"3" => "%%%--pager_main--%%%"
#,	"4" => "%%%--pager_if--%%%"
,	"5" => "%%%--article_list_url--%%%"
,	"6" => "%%%--page_title_bar--%%%"
);
$mainpart_repl_aft = Array
(	"1" => $article_count
,	"2" => $article_repeats		# "%%%--article_repeats--%%%"
#,	"3" => $pager_main		# "%%%--pager_main--%%%"
#,	"4" => $pager_if		# "%%%--pager_if--%%%"
,	"5" => $article_list_url		# "%%%--article_list_url--%%%"
,	"6" => $page_title_bar		# "%%%--page_title_bar--%%%"
);

foreach ( $pfhtml[ '_temp' ] as $key => $val )
{	$j = 200 + $key;
	$mainpart_repl_bfr[ $j ] = "%%%--templete_".$key."--%%%";
	$mainpart_repl_aft[ $j ] = mb_convert_encoding( $val , "UTF-8" , "SJIS" );
}


$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , mb_convert_encoding( $cmptd[ 0 ] , "UTF-8" , "SJIS" ) );

######################################### 
mb_http_output( "UTF-8" );
header( "Content-Type: text/html; charset=UTF-8" );
echo $ContentsMainPart;
?>