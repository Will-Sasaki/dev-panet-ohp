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
{	#header( "HTTP/1.0 404 Not Found" );
	#echo $_REQUEST[ 'genre' ];
	header( "Location: /cosplay/" );
		exit;
}



/*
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
*/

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



##########
# デザインメイン部分作成

$cmptd = $pdhtml[ $htmlFreePageCode ];


$costume_genre_list = "";

foreach ( $genre_list as $cg_id => $onedat )
{	
	if ( $onedat[ 'cg_pk' ] == $_REQUEST[ 'genre' ] )
	{	$if_genre_active = " class=\"active\"";
	} else
	{	$if_genre_active = "";
	}
	
	$repl_bfr_ary = Array
	(	"0" => "%%%--costume_list_url--%%%"
	,	"1" => "%%%--genre_name--%%%"
	,	"2" => "%%%--genre_reference--%%%"
	,	"3" => "%%%--genre_cnt--%%%"
	,	"4" => "%%%--genre_key--%%%"
	,	"5" => "%%%--if_genre_active--%%%"
	,	"6" => "%%%--costume_genre_code--%%%"
	);
	$repl_aft_ary = Array
	(	"0" => $dual_domain_dir."/cosplay/list/".$onedat[ 'cg_pk' ]."/"		# "%%%--costume_list_url--%%%"
	,	"1" => $onedat[ 'cg_name' ]		# "%%%--genre_name--%%%"
	,	"2" => $onedat[ 'cg_reference' ]		# "%%%--genre_reference--%%%"
	,	"3" => "" #$onedat[ 'cnt' ]		# "%%%--genre_cnt--%%%"
	,	"4" => $onedat[ 'cg_pk' ]		# "%%%--genre_key--%%%"
	,	"5" => $if_genre_active		# "%%%--if_genre_active--%%%"
	,	"6" => $onedat[ 'cg_pk' ]		# "%%%--costume_genre_code--%%%"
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
	);
	$repl_aft_ary = Array
	(	"1" => $onedat[ 'cos_name' ]		# "%%%--costume_name--%%%"
	,	"2" => $p0_url		# "%%%--costume_pict_0--%%%"
	,	"3" => $p1_url		# "%%%--costume_pict_1--%%%"
	,	"4" => $p2_url		# "%%%--costume_pict_2--%%%"
	,	"5" => $dual_domain_dir."/cosplay/detail/".$onedat[ 'cos_pk' ]."/"		# "%%%--costume_detail_url--%%%"
	,	"6" => $if_costume_new_coming		# "%%%--if_costume_new_coming--%%%"
	);
	$costume_list .= Str_Replace( $repl_bfr_ary , $repl_aft_ary , $cmptd[ 2 ] );
	
	
	
}



$mainpart_repl_bfr = Array
(	 "0" => "%%%--costume_genre_list--%%%"
,	 "1" => "%%%--costume_list--%%%"
,	 "2" => "%%%--selected_genre_name--%%%"
,	 "3" => "%%%--selected_genre_key--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $costume_genre_list		# "%%%--costume_genre_list--%%%"
,	 "1" => $costume_list		# "%%%--new_coming_costume--%%%"
,	 "2" => $genre_data[ 'cg_name' ]		# "%%%--selected_genre_name--%%%"
,	 "3" => $_REQUEST[ 'genre' ]		# "%%%--selected_genre_key--%%%"
);

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>
