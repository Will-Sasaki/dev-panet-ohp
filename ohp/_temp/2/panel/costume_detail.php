<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}

# cos=

$where_base = "EFFECTIVE_FLAG = 1  AND  shop_id = ".$shop_id;

# 該当コスチューム検索
if ( isset( $_REQUEST[ 'cos' ] )  &&  Strlen( $_REQUEST[ 'cos' ] ) > 6  &&  Strlen( $_REQUEST[ 'cos' ] ) < 10 )
{	$where = $where_base;
	$where .= "  AND  cos_open = 1";
	$where .= "  AND  cos_pk = '".$_REQUEST[ 'cos' ]."'";
	$rtn = $mysql->select( "*" , "CostumeData" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$cos_data = $data;
	}
	
	
}

if ( !isset( $cos_data ) )
{	header( "HTTP/1.0 404 Not Found" );
	#echo $_REQUEST[ 'genre' ];
		exit;
}



# ジャンル一覧
$genre_list = Array();
$genre_pk = Array();
$where = $where_base."  AND  cg_open = 1";
$rtn = $mysql->select( "*" , "CostumeGenre" , $where , " ORDER BY cg_order ASC" );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$genre_list[ $data[ 'cg_id' ] ] = $data;
	$genre_pk[ $data[ 'cg_pk' ] ] = $data;
}

# 指定ジャンル検索
$genre_data = $genre_list[ $cos_data[ 'cg_id' ] ];



$cos_tmp_list = Array();

# コスランキング
$where = $where_base;
$rtn = $mysql->select( "*" , "CostumeRanking" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$rank_data = $data;
}
$tmp_rank = Array();
if ( isset( $rank_data )  &&  isset( $rank_data[ 'cr_ranking' ] ) )
{	foreach ( explode( "," , $rank_data[ 'cr_ranking' ] ) as $oneid )
	{	if ( $oneid != "" )
		{	$tmp_rank[] = $oneid;
			$cos_tmp_list[] = $oneid;
		}
	}
}


# 新着コス
$new_ago_date = Date( "Ymd" , mktime( 0,0,0, (int)Date('m') , ((int)Date('d') - $shop_data[ 'costume_new' ]) ,Date('Y') ) );


# 写メ
$cgp_list = Array();
$clm = "CostumeGirlPhoto.*,GirlDataBasic.name,GirlDataBasic.age";
$tbl = "CostumeGirlPhoto LEFT JOIN GirlDataBasic ON CostumeGirlPhoto.girl_id = GirlDataBasic.girl_id";
$where = "CostumeGirlPhoto.EFFECTIVE_FLAG = 1  AND  CostumeGirlPhoto.shop_id = ".$shop_id;
$where .= "  AND  CostumeGirlPhoto.cgp_open = 1";
$where .= "  AND  CostumeGirlPhoto.cos_id = ".$cos_data[ 'cos_id' ];
$where .= "  AND  GirlDataBasic.open_flag = 1";
$ext = " ORDER BY CostumeGirlPhoto.cgp_regist_time DESC";
$rtn = $mysql->select( $clm , $tbl , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$cgp_list[] = $data;
	#var_dump( $data );
	#exit;
	
}


# コスチュームデータ
$cos_rank = Array();
if ( Count( $cos_tmp_list ) > 0 )
{	
	$where = $where_base;
	$where .= "  AND  cos_open = 1";
	$where .= "  AND  cos_id in (".implode( "," , $cos_tmp_list ).")";
	$rtn = $mysql->select( "*" , "CostumeData" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$cos_rank[ $data[ 'cos_id' ] ] = $data;
	}
	
}


# ranking確定
$cos_ranking = Array();
$i = 1;
foreach ( $tmp_rank as $oneid )
{	if ( isset( $cos_rank[ $oneid ] ) )
	{	$cos_ranking[ $i ] = $cos_rank[ $oneid ];
		$i++;
	}
}



##########
# デザインメイン部分作成

$cmptd = $pdhtml[ $htmlFreePageCode ];


$costume_genre_list = "";

foreach ( $genre_list as $cg_id => $onedat )
{	
	
	$repl_bfr_ary = Array
	(	"0" => "%%%--costume_list_url--%%%"
	,	"1" => "%%%--genre_name--%%%"
	,	"2" => "%%%--genre_reference--%%%"
	,	"3" => "%%%--genre_cnt--%%%"
	);
	$repl_aft_ary = Array
	(	"0" => $dual_domain_dir."/_touch_panel_/costume_list_".$onedat[ 'cg_pk' ].".html"		# "%%%--costume_list_url--%%%"
	,	"1" => $onedat[ 'cg_name' ]		# "%%%--genre_name--%%%"
	,	"2" => $onedat[ 'cg_reference' ]		# "%%%--genre_reference--%%%"
	,	"3" => $onedat[ 'cnt' ]		# "%%%--genre_cnt--%%%"
	);
	$costume_genre_list .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 1 ] );
	
}


$costume_girl_photo_list = "";

foreach ( $cgp_list as $onedat )
{	
	$photo_path = "/photo/".$onedat[ 'photo_key' ]."/".$onedat[ 'cgp_fn' ].".jpg";
	$path_base = "/drd/".$shop_data[ 'doc_root' ]."/www";
	if ( file_exists( $path_base.$photo_path ) )
	{	
		$cgp_photo = $dual_domain_dir.$photo_path;
		
		$cgp_rt_m = (int)Substr( $onedat[ 'cgp_regist_time' ] , 5 , 2 );
		$cgp_rt_d = (int)Substr( $onedat[ 'cgp_regist_time' ] , 8 , 2 );
		$cgp_regist_date = $cgp_rt_m."/".$cgp_rt_d;
		
		
		$repl_bfr_ary = Array
		(	"0" => "%%%--cgp_girl_name--%%%"
		,	"1" => "%%%--cgp_girl_age--%%%"
		,	"2" => "%%%--cgp_girl_prof_url--%%%"
		,	"3" => "%%%--cgp_photo--%%%"
		,	"4" => "%%%--cgp_regist_date--%%%"
		,	"5" => "%%%--cgp_comment--%%%"
		);
		$repl_aft_ary = Array
		(	"0" => $onedat[ 'name' ]		# "%%%--cgp_girl_name--%%%"
		,	"1" => $onedat[ 'age' ]		# "%%%--cgp_girl_age--%%%"
		,	"2" => $dual_domain_dir."/_touch_panel_/profile.html?girl=".$onedat[ 'photo_key' ]		# "%%%--cgp_girl_prof_url--%%%"
		,	"3" => $cgp_photo		# "%%%--cgp_photo--%%%"
		,	"4" => $cgp_regist_date		# "%%%--cgp_regist_date--%%%"
		,	"5" => $onedat[ 'cgp_comment' ]		# "%%%--cgp_comment--%%%"
		);
		$costume_girl_photo_list .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 2 ] );
		
		
	}
}



# コスチューム本体の置換用

$p_fn_base = "/images/costume/".$cos_data[ 'cos_pk' ]."/";
#$p_url_base = "http://".$shop_data[ 'pc_url' ].$p_fn_base;
$p_url_base = $dual_domain_dir.$p_fn_base;

$p0_url = $p_url_base."0.jpg";
$p1_url = $p_url_base."1.jpg";
$p2_url = $p_url_base."2.jpg";
	
$p2_path = "/drd/".$shop_data[ 'doc_root' ]."/www".$p_fn_base."2.jpg";
if ( file_exists( $p2_path )  &&  isset( $cmptd[ 3 ] ) )
{	$p2_tag = Str_Replace( "%%%--target_photo_url--%%%" , $p2_url , $cmptd[ 3 ] );
} else
{	$p2_tag = "";
}



$cos_rt_m = (int)Substr( $cos_data[ 'cos_arrival_date' ] , 5 , 2 );
$cos_rt_d = (int)Substr( $cos_data[ 'cos_arrival_date' ] , 8 , 2 );
$costume_regist_date = $cos_rt_m."/".$cos_rt_d;

$cos_reg_date = Str_Replace( "-" , "" , SubStr( $cos_data[ 'cos_arrival_date' ] , 0 , 10 ) );
$cos_reg_ymd = Str_Replace( "-" , "/" , SubStr( $cos_data[ 'cos_arrival_date' ] , 0 , 10 ) );


$cos_ranking_repeats = "";

if ( isset( $cmptd[ 4 ] ) )
{	foreach ( $cos_ranking as $rn => $onedat )
	{	
		$p_fn_base = "/images/costume/".$onedat[ 'cos_pk' ]."/";
		#$p_url_base = "http://".$shop_data[ 'pc_url' ].$p_fn_base;
		$p_url_base = $dual_domain_dir.$p_fn_base;
		
		$p0_url = $p_url_base."0.jpg";
		$p1_url = $p_url_base."1.jpg";
		$p2_url = $p_url_base."2.jpg";
		
		
		$repl_bfr_ary = Array
		(	"0" => "%%%--ranking_number--%%%"
		,	"1" => "%%%--costume_name--%%%"
		,	"2" => "%%%--costume_pict_0--%%%"
		,	"3" => "%%%--costume_pict_1--%%%"
		,	"4" => "%%%--costume_pict_2--%%%"
		,	"5" => "%%%--costume_detail_url--%%%"
		);
		$repl_aft_ary = Array
		(	"0" => $rn		# "%%%--ranking_number--%%%"
		,	"1" => $onedat[ 'cos_name' ]		# "%%%--costume_name--%%%"
		,	"2" => $p0_url		# "%%%--costume_pict_0--%%%"
		,	"3" => $p1_url		# "%%%--costume_pict_1--%%%"
		,	"4" => $p2_url		# "%%%--costume_pict_2--%%%"
		,	"5" => $dual_domain_dir."/_touch_panel_/costume_detail_".$onedat[ 'cos_pk' ].".html"		# "%%%--costume_detail_url--%%%"
		);
		$cos_ranking_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 4 ] );
		
	}
}


$mainpart_repl_bfr = Array
(	 "0" => "%%%--costume_genre_list--%%%"
,	 "1" => "%%%--costume_girl_photo_list--%%%"
,	 "2" => "%%%--costume_pict_0--%%%"
,	 "3" => "%%%--costume_pict_1--%%%"
,	 "4" => "%%%--costume_pict_2--%%%"
,	 "5" => "%%%--costume_name--%%%"
,	 "6" => "%%%--costume_comment--%%%"
,	 "7" => "%%%--costume_regist_date--%%%"
,	 "8" => "%%%--costume_regist_ymd--%%%"
,	 "9" => "%%%--genre_name--%%%"
,	"10" => "%%%--costume_list_url--%%%"
,	"14" => "%%%--cos_ranking_repeats--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $costume_genre_list		# "%%%--costume_genre_list--%%%"
,	 "1" => $costume_girl_photo_list		# "%%%--costume_girl_photo_list--%%%"
,	 "2" => $p0_url		# "%%%--costume_pict_0--%%%"
,	 "3" => $p1_url		# "%%%--costume_pict_1--%%%"
,	 "4" => $p2_tag		# "%%%--costume_pict_2--%%%"
,	 "5" => $cos_data[ 'cos_name' ]		# "%%%--costume_name--%%%"
,	 "6" => $cos_data[ 'cos_comment' ]		# "%%%--costume_comment--%%%"
,	 "7" => $costume_regist_date		# "%%%--costume_regist_date--%%%"
,	 "8" => $cos_reg_ymd		# "%%%--costume_regist_ymd--%%%"
,	 "9" => $genre_list[ $cos_data[ 'cg_id' ] ][ 'cg_name' ]		# "%%%--genre_name--%%%"
,	"10" => $dual_domain_dir."/_touch_panel_/costume_list_".$genre_list[ $cos_data[ 'cg_id' ] ][ 'cg_pk' ].".html"		# "%%%--costume_list_url--%%%"
,	"14" => $cos_ranking_repeats		# "%%%--cos_ranking_repeats--%%%"
);

$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );


######################################### 
header("Content-Type:text/html;charset=shift_jis");
echo $ContentsMainPart;
?>
