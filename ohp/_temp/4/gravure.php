<?php
######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_app.php" );
######################################### 


# グラビアデータ用
$gdg_li = Array();
$clm = "GirlDataGravure.gdg_id as gdg_id";
$where = "GirlDataGravure.girl_id = GirlDataBasic.girl_id";
	$where .= "  AND  GirlDataGravure.shop_id = ".$shop_id;
	$where .= "  AND  GirlDataBasic.open_flag = 1";
	$where .= "  AND  GirlDataGravure.EFFECTIVE_FLAG = 1";
	$where .= "  AND  GirlDataGravure.of = 1";
$rtn = $mysql->select( $clm , "GirlDataGravure,GirlDataBasic" , $where );
while ( $data = mysqli_fetch_assoc( $rtn ) )
{	$gdg_li[] = $data[ 'gdg_id' ];
}

# グラビアデータ
$gid_li = Array();
$gra_list = Array();
if ( Count( $gdg_li ) > 0 )
{	$where = "gdg_id in (".implode( "," , $gdg_li ).")";
	#$ext = " ORDER BY odr ASC,gdg_id DESC";
	$ext = " ORDER BY odr ASC,g_update DESC,gdg_id DESC";
	$rtn = $mysql->select( "*" , "GirlDataGravure" , $where , $ext );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$gra_list[] = $data;
		$gid_li[] = $data[ 'girl_id' ];
	}
}

$webData->addGirlListSimple( $gid_li );

# cast詳細データ取得
$webData->getGirlDataList();

$webData->addFullFromIdLi( $webData->girl_list );
$webData->girlFullDataConvert( Array( "TypeIconV2" ) );

$webData->getShopOriginalSelect();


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



##########
# デザインメイン部分作成

# タイマー
include( "/drd/_temp/_logic/ohp_timer_logic.php" );
# $timer_temp
# $timer_html

$cmptd = $pdhtml[ $htmlFreePageCode ];

#echo "<!-- \n";
#var_dump( $gra_list );
#echo "\n-->\n";

$gravure_cast_repeats = "";
foreach ( $gra_list as $onedat )
{	$oneid = $onedat[ 'girl_id' ];
	if ( isset( $webData->girl_data[ $oneid ] ) )
	{	$gbdat = $webData->girl_data[ $oneid ];
		if ( isset( $webData->girl_full[ $oneid ] ) )
		{	$gcdat = $webData->girl_full[ $oneid ];
		} else
		{	$gcdat = Array();
		}
		
		$gra_cover = "";
		for ( $i = 1;  $i <= 20;  $i++ )
		{	if ( $onedat[ 'gp'.$i ] != ""  &&  $gra_cover == "" )
			{	$fb = "/photo/".$gbdat[ 'photo_key' ]."/grb_".$onedat[ 'gp'.$i ].".jpg";
				$fp = "/drd/".$shop_data[ 'doc_root' ]."/www".$fb;
				if ( file_exists( $fp ) )
				{	$gra_cover = $dual_domain_dir.$fb;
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
					
						break 1;
				}
			}
		}
		
		
		if ( $gra_cover != "" )
		{	
			$onegirl_repl_bfr = Array
			(	"11" => "%%%--girldat_prof_url--%%%"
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
			,	"48" => "%%%--girldat_join_date_petit--%%%"
			,	"49" => "%%%--girldat_join_date_full--%%%"
			,	"60" => "%%%--gravure_cover_img--%%%"
			,	"61" => "%%%--gravure_cover_wauto--%%%"
			,	"62" => "%%%--gravure_cover_hauto--%%%"
			,	"70" => "%%%--gravure_title--%%%"
			);
			
			$onegirl_repl_aft = Array
			(	"11" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]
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
			,	"48" => (int)SubStr( $gbdat[ 'join_date' ] , 5 , 2 )."/".(int)SubStr( $gbdat[ 'join_date' ] , 8 , 2 )
			,	"49" => Str_Replace( "-" , "/" , SubStr( $gbdat[ 'join_date' ] , 0 , 10 ) )
			,	"60" => $gra_cover		# "%%%--gravure_cover_img--%%%"
			,	"61" => $wauto		# "%%%--gravure_cover_wauto--%%%"
			,	"62" => $hauto		# "%%%--gravure_cover_hauto--%%%"
			,	"70" => $onedat[ 'setting_name' ]		# "%%%--gravure_title--%%%"
			);
			
			$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 1 ] );
			
			if ( Count( $webData->sorg ) > 0 )
			{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
			}
			$gravure_cast_repeats .= $girl_part_temp1;
			
		}
	}
}



$mainpart_repl_bfr = Array
(	 "1" => "%%%--gravure_cast_repeats--%%%"
#,	 "2" => "%%%--show_cast_count--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "1" => $gravure_cast_repeats		# "%%%--gravure_cast_repeats--%%%"
#,	 "2" => $show_cast_count		# "%%%--show_cast_count--%%%"
);

######################################### 
include( "/drd/_temp/".$shop_data[ 'temp_num' ]."/__templete_main.php" );
?>