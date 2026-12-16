<?php

if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}



$where_base = "EFFECTIVE_FLAG = 1  AND  shop_id = ".$shop_id;


# ジャンル一覧
$genre_opt = Array();
$genre_list = Array();
$cg_id_list = Array();
$where = $where_base."  AND  cg_open = 1";
$rtn = $mysql->select( "*" , "CostumeGenre" , $where , " ORDER BY cg_order ASC" );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$genre_list[ $data[ 'cg_id' ] ] = $data;
	$genre_list[ $data[ 'cg_id' ] ][ 'cnt' ] = 0;
	$genre_opt[ $data[ 'cg_id' ] ] = $data[ 'cg_name' ];
	$cg_id_list[] = $data[ 'cg_id' ];
}

$all_cnt = 0;
$clm = "Count(*) as cnt , cg_id";
$where = $where_base."  AND  cos_open = 1";
$ext = " GROUP BY cg_id";
$rtn = $mysql->select( $clm , "CostumeData" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	if ( isset( $genre_list[ $data[ 'cg_id' ] ] ) )
	{	$genre_list[ $data[ 'cg_id' ] ][ 'cnt' ] = $data[ 'cnt' ];
		$all_cnt += $data[ 'cnt' ];
	}
}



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
	{	if ( Trim( $oneid ) != "" )
		{	$tmp_rank[] = $oneid;
			$cos_tmp_list[] = $oneid;
		}
	}
}

#var_dump( $cos_tmp_list );
#echo "\n<hr />\n";

# 新着コス
$new_ago_date = Date( "Ymd" , mktime( 0,0,0, (int)Date('m') , ((int)Date('d') - $shop_data[ 'costume_new' ]) ,Date('Y') ) );
$where = $where_base;
$where .= "  AND  cos_open = 1";
$where .= "  AND  cos_arrival_date >= ".$new_ago_date."000000";
$ext = " ORDER BY cos_arrival_date DESC";
$tmp_new = Array();
$rtn = $mysql->select( "cos_id" , "CostumeData" , $where , $ext );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	if ( Trim( $data[ 'cos_id' ] ) != "" )
	{	$tmp_new[] = $data[ 'cos_id' ];
		if ( !in_array( $data[ 'cos_id' ] , $cos_tmp_list ) )
		{	$cos_tmp_list[] = $data[ 'cos_id' ];
		}
	}
}

#var_dump( $cos_tmp_list );
#exit;

# コスチュームデータ
$cos_data = Array();
$tmp_cos_id = Array();
#if ( Count( $cos_tmp_list ) > 0 )
#{	
	$where = $where_base;
	$where .= "  AND  cos_open = 1";
#	$where .= "  AND  cos_id in (".implode( "," , $cos_tmp_list ).")";
	$ext = " ORDER BY cos_order ASC";
	$rtn = $mysql->select( "*" , "CostumeData" , $where );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$cos_data[ $data[ 'cos_id' ] ] = $data;
		
		$cos_li_dat[ $data[ 'cg_id' ] ][] = $data;
		
		$tmp_cos_id[] = $data[ 'cos_id' ];
		
	}
	
#}


# ranking確定
$cos_ranking = Array();
$i = 1;
foreach ( $tmp_rank as $oneid )
{	if ( isset( $cos_data[ $oneid ] ) )
	{	$cos_ranking[ $i ] = $cos_data[ $oneid ];
		$i++;
	}
}

# 新着確定
$cos_newface = Array();
foreach ( $tmp_new as $oneid )
{	if ( isset( $cos_data[ $oneid ] ) )
	{	$cos_newface[] = $cos_data[ $oneid ];
		$cos_nf_id[] = $oneid;
	}
}


##########
# デザインメイン部分作成

$cmptd = $pdhtml[ $htmlFreePageCode ];



$cos_ranking_repeats = "";

foreach ( $cos_ranking as $rn => $onedat )
{	
	$p_fn_base = "/images/costume/".$onedat[ 'cos_pk' ]."/";
	#$p_url_base = "http://".$shop_data[ 'pc_url' ].$p_fn_base;
	$p_url_base = $dual_domain_dir.$p_fn_base;
	
	$p0_url = $p_url_base."0.jpg";
	$p1_url = $p_url_base."1.jpg";
	$p2_url = $p_url_base."2.jpg";
	
	$if_costume_new_coming = "";
	$if_costume_new_add_id = "";
	if ( in_array( $onedat[ 'cos_id' ] , $tmp_new ) )
	{	
		$cos_rt_m = (int)Substr( $onedat[ 'cos_arrival_date' ] , 5 , 2 );
		$cos_rt_d = (int)Substr( $onedat[ 'cos_arrival_date' ] , 8 , 2 );
		$costume_regist_date = $cos_rt_m."/".$cos_rt_d;
		if ( isset( $cmptd[ 5 ] ) )
		{	$if_costume_new_coming = Str_Replace( "%%%--costume_regist_date--%%%" , $costume_regist_date , $cmptd[ 5 ] );
		}
		if ( isset( $cmptd[ 6 ] ) )
		{	$if_costume_new_add_id = Str_Replace( "%%%--costume_regist_date--%%%" , $costume_regist_date , $cmptd[ 6 ] );
		}
	}
	
	$repl_bfr_ary = Array
	(	"0" => "%%%--ranking_number--%%%"
	,	"1" => "%%%--costume_name--%%%"
	,	"2" => "%%%--costume_pict_0--%%%"
	,	"3" => "%%%--costume_pict_1--%%%"
	,	"4" => "%%%--costume_pict_2--%%%"
	,	"5" => "%%%--costume_detail_url--%%%"
	,	"7" => "%%%--if_costume_new_coming--%%%" # 該当コスが新着の場合、Sec.5の内容に置換
	,	"8" => "%%%--if_costume_new_add_id--%%%" # 該当コスが新着の場合、Sec.6の内容に置換
	);
	$repl_aft_ary = Array
	(	"0" => $rn		# "%%%--ranking_number--%%%"
	,	"1" => $onedat[ 'cos_name' ]		# "%%%--costume_name--%%%"
	,	"2" => $p0_url		# "%%%--costume_pict_0--%%%"
	,	"3" => $p1_url		# "%%%--costume_pict_1--%%%"
	,	"4" => $p2_url		# "%%%--costume_pict_2--%%%"
	,	"5" => $dual_domain_dir."/_touch_panel_/costume_detail_".$onedat[ 'cos_pk' ].".html"		# "%%%--costume_detail_url--%%%"
	,	"7" => $if_costume_new_coming		# "%%%--if_costume_new_coming--%%%"
	,	"8" => $if_costume_new_add_id		# "%%%--if_costume_new_add_id--%%%"
	);
	$cos_ranking_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 1 ] );
	
}



$new_coming_costume = "";

foreach ( $cos_newface as $onedat )
{	
	$p_fn_base = "/images/costume/".$onedat[ 'cos_pk' ]."/";
	#$p_url_base = "http://".$shop_data[ 'pc_url' ].$p_fn_base;
	$p_url_base = $dual_domain_dir.$p_fn_base;
	
	$p0_url = $p_url_base."0.jpg";
	$p1_url = $p_url_base."1.jpg";
	$p2_url = $p_url_base."2.jpg";
	
	$cos_rt_m = (int)Substr( $onedat[ 'cos_arrival_date' ] , 5 , 2 );
	$cos_rt_d = (int)Substr( $onedat[ 'cos_arrival_date' ] , 8 , 2 );
	
	$costume_regist_date = $cos_rt_m."/".$cos_rt_d;
	
	
	$repl_bfr_ary = Array
	(	"0" => "%%%--costume_regist_date--%%%"
	,	"1" => "%%%--costume_name--%%%"
	,	"2" => "%%%--costume_pict_0--%%%"
	,	"3" => "%%%--costume_pict_1--%%%"
	,	"4" => "%%%--costume_pict_2--%%%"
	,	"5" => "%%%--costume_detail_url--%%%"
	);
	$repl_aft_ary = Array
	(	"0" => $costume_regist_date		# "%%%--ranking_number--%%%"
	,	"1" => $onedat[ 'cos_name' ]		# "%%%--costume_name--%%%"
	,	"2" => $p0_url		# "%%%--costume_pict_0--%%%"
	,	"3" => $p1_url		# "%%%--costume_pict_1--%%%"
	,	"4" => $p2_url		# "%%%--costume_pict_2--%%%"
	,	"5" => $dual_domain_dir."/_touch_panel_/costume_detail_".$onedat[ 'cos_pk' ].".html"		# "%%%--costume_detail_url--%%%"
	);
	$new_coming_costume .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 2 ] );
	
	
}



$costume_genre_list = "";
$costume_all_data = "";

foreach ( $genre_list as $cg_id => $onedat )
{	
	
	$repl_bfr_ary = Array
	(	"0" => "%%%--costume_list_url--%%%"
	,	"1" => "%%%--genre_name--%%%"
	,	"2" => "%%%--genre_reference--%%%"
	,	"3" => "%%%--genre_cnt--%%%"
	,	"4" => "%%%--genre_key--%%%"
	);
	$repl_aft_ary = Array
	(	"0" => $dual_domain_dir."/_touch_panel_/costume_list_".$onedat[ 'cg_pk' ].".html"		# "%%%--costume_list_url--%%%"
	,	"1" => $onedat[ 'cg_name' ]		# "%%%--genre_name--%%%"
	,	"2" => $onedat[ 'cg_reference' ]		# "%%%--genre_reference--%%%"
	,	"3" => $onedat[ 'cnt' ]		# "%%%--genre_cnt--%%%"
	,	"4" => $onedat[ 'cg_pk' ]		# "%%%--genre_key--%%%"
	);
	$costume_genre_list .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 3 ] );
	
	$costume_cnt_num = 0;
	foreach ( $cos_li_dat[ $cg_id ] as $onecos )
	{	$costume_cnt_num++;
		
		$if_costume_new_coming = "";
		$if_costume_new_add_id = "";
		if ( in_array( $onecos[ 'cos_id' ] , $tmp_new ) )
		{	
			$cos_rt_m = (int)Substr( $onecos[ 'cos_arrival_date' ] , 5 , 2 );
			$cos_rt_d = (int)Substr( $onecos[ 'cos_arrival_date' ] , 8 , 2 );
			$costume_regist_date = $cos_rt_m."/".$cos_rt_d;
			
			if ( isset( $cmptd[ 5 ] ) )
			{	$if_costume_new_coming = Str_Replace( "%%%--costume_regist_date--%%%" , $costume_regist_date , $cmptd[ 5 ] );
			}
			if ( isset( $cmptd[ 6 ] ) )
			{	$if_costume_new_add_id = Str_Replace( "%%%--costume_regist_date--%%%" , $costume_regist_date , $cmptd[ 6 ] );
			}
			
		}
		
		$p_fn_base = "/images/costume/".$onecos[ 'cos_pk' ]."/";
		#$p_url_base = "http://".$shop_data[ 'pc_url' ].$p_fn_base;
		$p_url_base = $dual_domain_dir.$p_fn_base;
		
		$p0_url = $p_url_base."0.jpg";
		$p1_url = $p_url_base."1.jpg";
		$p2_url = $p_url_base."2.jpg";
		
		$repl_bfr_ary = Array
		(	"1" => "%%%--costume_name--%%%" # ｺｽﾁｭｰﾑ名
		,	"2" => "%%%--costume_pict_0--%%%" # サムネイル画像URL
		,	"3" => "%%%--costume_pict_1--%%%" # 表画像URL
		,	"4" => "%%%--costume_cnt_num--%%%" # ジャンル内何個目か
		,	"5" => "%%%--genre_name--%%%"
		,	"6" => "%%%--costume_genre_code--%%%"
		,	"7" => "%%%--if_costume_new_coming--%%%" # 該当コスが新着の場合、Sec.5の内容に置換
		,	"8" => "%%%--if_costume_new_add_id--%%%" # 該当コスが新着の場合、Sec.6の内容に置換
		#,	"5" => "%%%--costume_detail_url--%%%" # ｺｽﾁｭｰﾑ詳細URL
		);
		$repl_aft_ary = Array
		(	"1" => $onecos[ 'cos_name' ]		# "%%%--costume_name--%%%"
		,	"2" => $p0_url		# "%%%--costume_pict_0--%%%"
		,	"3" => $p1_url		# "%%%--costume_pict_1--%%%"
		,	"4" => $costume_cnt_num		# "%%%--costume_cnt_num--%%%"
		,	"5" => $onedat[ 'cg_name' ]		# "%%%--genre_name--%%%"
		,	"6" => $onedat[ 'cg_pk' ]		# "%%%--costume_genre_code--%%%"
		,	"7" => $if_costume_new_coming		# "%%%--if_costume_new_coming--%%%"
		,	"8" => $if_costume_new_add_id		# "%%%--if_costume_new_add_id--%%%"
		#,	"5" => $dual_domain_dir."/cosplay/detail/".$onedat[ 'cos_pk' ]."/"		# "%%%--costume_detail_url--%%%"
		);
		if ( isset( $cmptd[ 4 ] ) )
		{
			$costume_all_data .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 4 ] );
		}
		
	}
	
}



$mainpart_repl_bfr = Array
(	 "0" => "%%%--cos_ranking_repeats--%%%"
,	 "1" => "%%%--new_coming_costume--%%%"
,	 "2" => "%%%--costume_genre_list--%%%"
,	 "3" => "%%%--costume_all_count--%%%"
,	 "4" => "%%%--costume_all_data--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $cos_ranking_repeats		# "%%%--cos_ranking_repeats--%%%"
,	 "1" => $new_coming_costume		# "%%%--new_coming_costume--%%%"
,	 "2" => $costume_genre_list		# "%%%--costume_genre_list--%%%"
,	 "3" => $all_cnt		# "%%%--costume_all_count--%%%"
,	 "4" => $costume_all_data		# "%%%--costume_all_data--%%%"
);

$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );


######################################### 
header("Content-Type:text/html;charset=shift_jis");
echo $ContentsMainPart;
?>
