<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 

# genre=

$where_base = "EFFECTIVE_FLAG = 1  AND  shop_id = ".$shop_id;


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
if ( isset( $_REQUEST[ 'genre' ] )  &&  Strlen( $_REQUEST[ 'genre' ] ) > 6  &&  Strlen( $_REQUEST[ 'genre' ] ) < 10 )
{	#$where = $where_base."  AND  cg_pk = '".$_REQUEST[ 'genre' ]."'";
	#$rtn = $mysql->select( "*" , "CostumeGenre" , $where );
	#while ( $data = mysqli_fetch_assoc( $rtn ) )
	#{	$genre_data = $data;
	#}
	if ( isset( $genre_pk[ $_REQUEST[ 'genre' ] ] ) )
	{	$genre_data = $genre_pk[ $_REQUEST[ 'genre' ] ];
		
	}
	
}

if ( !isset( $genre_data ) )
{	header( "Location: ".$dual_domain_dir."/costume_top.html" );
		exit;
#{	header( "HTTP/1.0 404 Not Found" );
	#echo $_REQUEST[ 'genre' ];
#		exit;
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
	{	if ( $oneid != "" )
		{	$tmp_rank[] = $oneid;
			$cos_tmp_list[] = $oneid;
		}
	}
}


# 新着コス
$new_ago_date = Date( "Ymd" , mktime( 0,0,0, (int)Date('m') , ((int)Date('d') - $shop_data[ 'costume_new' ]) ,Date('Y') ) );


# コスチュームデータ
$cos_data = Array();

$where = $where_base;
$where .= "  AND  cos_open = 1";
$where .= "  AND  cg_id = ".$genre_data[ 'cg_id' ];
$rtn = $mysql->select( "*" , "CostumeData" , $where , " ORDER BY cos_order ASC" );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$cos_data[ $data[ 'cos_id' ] ] = $data;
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
	$if_genre_selected_on = "";
	$if_genre_no_selected = "";
	if ( $onedat[ 'cg_pk' ] == $_REQUEST[ 'genre' ] )
	{	$if_genre_selected_on = "on";
	} else
	{	
		$repl_bfr_ary = Array
		(	"0" => "%%%--costume_list_url--%%%"
		,	"1" => "%%%--genre_name--%%%"
		,	"2" => "%%%--genre_reference--%%%"
		,	"3" => "%%%--genre_cnt--%%%"
		);
		$repl_aft_ary = Array
		(	"0" => $dual_domain_dir."/costume_list_".$onedat[ 'cg_pk' ].".html"		# "%%%--costume_list_url--%%%"
		,	"1" => $onedat[ 'cg_name' ]		# "%%%--genre_name--%%%"
		,	"2" => $onedat[ 'cg_reference' ]		# "%%%--genre_reference--%%%"
		,	"3" => "" # $onedat[ 'cnt' ]		# "%%%--genre_cnt--%%%"
		);
		$if_genre_no_selected = Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 5 ] );
		
	}
	
	$repl_bfr_ary = Array
	(	"0" => "%%%--costume_list_url--%%%"
	,	"1" => "%%%--genre_name--%%%"
	,	"2" => "%%%--genre_reference--%%%"
	,	"3" => "%%%--genre_cnt--%%%"
	,	"4" => "%%%--if_genre_selected_on--%%%"
	,	"5" => "%%%--if_genre_no_selected--%%%"
	);
	$repl_aft_ary = Array
	(	"0" => $dual_domain_dir."/costume_list_".$onedat[ 'cg_pk' ].".html"		# "%%%--costume_list_url--%%%"
	,	"1" => $onedat[ 'cg_name' ]		# "%%%--genre_name--%%%"
	,	"2" => $onedat[ 'cg_reference' ]		# "%%%--genre_reference--%%%"
	,	"3" => "" # $onedat[ 'cnt' ]		# "%%%--genre_cnt--%%%"
	,	"4" => $if_genre_selected_on		# "%%%--if_genre_selected_on--%%%"
	,	"5" => $if_genre_no_selected		# "%%%--if_genre_no_selected--%%%"
	);
	$costume_genre_list .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 1 ] );
	
}

$costume_list = "";

foreach ( $cos_data as $cos_id => $onedat )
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
	
	#$cos_reg_date = Str_Replace( "-" , "" , SubStr( $onedat[ 'cos_regist_time' ] , 0 , 10 ) );
	$cos_reg_date = Str_Replace( "-" , "" , $onedat[ 'cos_arrival_date' ] );
	
	if ( (int)$new_ago_date < (int)$cos_reg_date )
	{	$if_costume_new_coming = Str_Replace( "%%%--costume_regist_date--%%%" , $costume_regist_date , $cmptd[ 3 ] );
	} else
	{	$if_costume_new_coming = "";
	}
	#echo "<!-- ".$new_ago_date."|".$cos_reg_date." -->\n";
	
	
	$repl_bfr_ary = Array
	(	"1" => "%%%--costume_name--%%%"
	,	"2" => "%%%--costume_pict_0--%%%"
	,	"3" => "%%%--costume_pict_1--%%%"
	,	"4" => "%%%--costume_pict_2--%%%"
	,	"5" => "%%%--costume_detail_url--%%%"
	,	"6" => "%%%--if_costume_new_coming--%%%"
	,	"7" => "%%%--costume_key--%%%"
	);
	$repl_aft_ary = Array
	(	"1" => $onedat[ 'cos_name' ]		# "%%%--costume_name--%%%"
	,	"2" => $p0_url		# "%%%--costume_pict_0--%%%"
	,	"3" => $p1_url		# "%%%--costume_pict_1--%%%"
	,	"4" => $p2_url		# "%%%--costume_pict_2--%%%"
	,	"5" => $dual_domain_dir."/costume_detail_".$onedat[ 'cos_pk' ].".html"		# "%%%--costume_detail_url--%%%"
	,	"6" => $if_costume_new_coming		# "%%%--if_costume_new_coming--%%%"
	,	"7" => $onedat[ 'cos_pk' ]		# "%%%--costume_key--%%%"
	);
	$costume_list .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 2 ] );
	
	
	
}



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
		,	"5" => $dual_domain_dir."/costume_detail_".$onedat[ 'cos_pk' ].".html"		# "%%%--costume_detail_url--%%%"
		);
		$cos_ranking_repeats .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 4 ] );
		
	}
}


$mainpart_repl_bfr = Array
(	 "0" => "%%%--costume_genre_list--%%%"
,	 "1" => "%%%--costume_list--%%%"
,	 "2" => "%%%--selected_genre_name--%%%"
,	 "3" => "%%%--costume_genre_key--%%%"
,	 "4" => "%%%--cos_ranking_repeats--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $costume_genre_list		# "%%%--costume_genre_list--%%%"
,	 "1" => $costume_list		# "%%%--new_coming_costume--%%%"
,	 "2" => $genre_data[ 'cg_name' ]		# "%%%--selected_genre_name--%%%"
,	 "3" => $_REQUEST[ 'genre' ]
,	 "4" => $cos_ranking_repeats		# "%%%--cos_ranking_repeats--%%%"
);

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>