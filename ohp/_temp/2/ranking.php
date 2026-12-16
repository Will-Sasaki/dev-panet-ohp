<?php
if ( !isset( $dual_domain_dir ) )
{	$dual_domain_dir = "";
}

# デザインテンプレート
#$ContentsMainPart_temp = $pfhtml[ $htmlFreePageCode ][ '2' ];
#include( "/drd/_temp/2/_temp/".$htmlFreePageCode.".php" );

# ランキングデータ
$webData->getFreeRankingAll();

# 本日判定～１週間分の日付get
$this_week = $webData->getScheDateArray();

# 出勤
$webData->getScheGirlList();


# cast詳細データ取得
$webData->getGirlDataList();

$webData->getShopOriginalSelect();

# トピックスデータ
$webData->getShortTopics( "day" , 7 , Array(2,5,7) );
$update_cast = Array();
foreach ( $webData->topics_data as $onedat )
{	if ( isset( $onedat[ 'girl_id' ] )  &&  $onedat[ 'girl_id' ] != ''  &&  isset( $webData->girl_data[ $onedat[ 'girl_id' ] ] ) )
	{	if ( !in_array( $onedat[ 'girl_id' ] , $update_cast ) )
		{	$update_cast[] = $onedat[ 'girl_id' ];
		}
	}
}


$cmptd = $pdhtml[ $htmlFreePageCode ];

$ranking_repeats_part = "";
foreach ( $webData->free_rank as $onedat )
{	if ( $onedat[ 'order_number' ] == 1 )
	{	$onedat[ 'ranking_name' ] = "";
		
	} else
	{	
		$girl_repeats_part = "";
		$j = 0;
		for ( $i = 1;  $i <= 5;  $i++ )
		{	if ( (int)$onedat[ 'ranking_'.$i ] > 0  &&  isset( $webData->girl_data[ $onedat[ 'ranking_'.$i ] ] ) )
			{	$gbdat = $webData->girl_data[ $onedat[ 'ranking_'.$i ] ];
				$j++;
				$oneid = $gbdat[ 'girl_id' ];
				if ( isset( $webData->girl_full[ $onedat[ 'ranking_'.$i ] ] ) )
				{	$gcdat = $webData->girl_full[ $onedat[ 'ranking_'.$i ] ];
				}
				
				$update_icon = "";
				if ( isset( $cmptd[ 3 ] ) )
				{	if ( in_array( $oneid , $update_cast ) )
					{	$update_icon = $cmptd[ 3 ];
					}
				}
				
				$girldat_today_sche_layer = "";
				if ( isset( $cmptd[ 4 ] )  &&  in_array( $oneid , $webData->sche_on ) )
				{	
					$girldat_today_sche_layer = $cmptd[ 4 ];
					
				}
				
				$onegirl_repl_bfr = Array
				(	 "0" => "%%%--girldat_prof_url--%%%"
				,	 "1" => "%%%--girldat_photo_l--%%%"
				,	 "2" => "%%%--girldat_name--%%%"
				,	 "3" => "%%%--ranking_number--%%%"
				,	 "4" => "%%%--girldat_age--%%%"
				,	 "5" => "%%%--girldat_size_tall--%%%"
				,	 "6" => "%%%--girldat_size_bust--%%%"
				,	 "7" => "%%%--girldat_size_cup--%%%"
				,	 "8" => "%%%--girldat_size_waist--%%%"
				,	 "9" => "%%%--girldat_size_hip--%%%"
				,	"31" => "%%%--girl_update_icon--%%%"
				,	"32" => "%%%--girldat_today_sche_layer--%%%"
				#,	"10" => ""
				);
				$onegirl_repl_aft = Array
				(	 "0" => $dual_domain_dir."/profile.html?girl=".$gbdat[ 'photo_key' ]		# "%%%--girldat_prof_url--%%%"
				,	 "1" => $gbdat[ 'photo_l' ]		# "%%%--girldat_photo_l--%%%"
				,	 "2" => $gbdat[ 'name' ]		# "%%%--girldat_name--%%%"
				,	 "3" => $j		# "%%%--ranking_number--%%%"
				,	 "4" => $gbdat[ 'age' ]		# "%%%--girldat_age--%%%"
				,	 "5" => $gbdat[ 'tall' ]		# "%%%--girldat_size_tall--%%%"
				,	 "6" => $gbdat[ 'bust' ]		# "%%%--girldat_size_bust--%%%"
				,	 "7" => $bustCup_list[ $gbdat[ 'bcup' ] ]		# "%%%--girldat_size_cup--%%%"
				,	 "8" => $gbdat[ 'waist' ]		# "%%%--girldat_size_waist--%%%"
				,	 "9" => $gbdat[ 'hip' ]		# "%%%--girldat_size_hip--%%%"
				,	"31" => $update_icon		# "%%%--girl_update_icon--%%%"
				,	"32" => $girldat_today_sche_layer		# "%%%--girldat_today_sche_layer--%%%"
				);
				
				#$girl_repeats_part .= Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 2 ] );
				$girl_part_temp1 = Str_Replace( $onegirl_repl_bfr , $onegirl_repl_aft , $cmptd[ 2 ] );
				
				if ( Count( $webData->sorg ) > 0 )
				{	$girl_part_temp1 = $webData->replaceShopOriginalSelect( $girl_part_temp1 , $oneid );
				}
				$girl_repeats_part .= $girl_part_temp1;
			}
		}
		
		$ranking_repl_bfr = Array
		(	 "0" => "%%%--girl_repeats_part--%%%"
		,	 "1" => "%%%--ranking_name--%%%"
		#,	 "2" => ""
		);
		$ranking_repl_aft = Array
		(	 "0" => $girl_repeats_part		# "%%%--girl_repeats_part--%%%"
		,	 "1" => $onedat[ 'ranking_name' ]		# "%%%--ranking_name--%%%"
		);
		
		$ranking_repeats_part .= Str_Replace( $ranking_repl_bfr , $ranking_repl_aft , $cmptd[ 1 ] );
		
		
	}
}

$mainpart_repl_bfr = Array
(	 "0" => "%%%--ranking_repeats_part--%%%"
#,	 "" => ""
);
$mainpart_repl_aft = Array
(	 "0" => $ranking_repeats_part
);

$ContentsMainPart = Str_Replace( $mainpart_repl_bfr , $mainpart_repl_aft , $cmptd[ 0 ] );




######################################### 
include( "/drd/_temp/2/_dtf/templete.php" );
?>
