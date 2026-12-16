<?php
/*
$mobileViewOKIP = Array
(	"110.50.110.249"
,	"110.50.110.253"
);
*/
$mobileViewOKIP = Array();
$mobileredirect = "";
$redirectmove = "";

$mobile_dir_m = Array( 2,6,7 );

$mobile_dir_li = Array( "m" , "i" );

$where1 = "shop_id = ".$shop_id;
$where2 = "  AND  ( page_type = 0 OR ";
	

	switch ( $sdir_arr[ 4 ] )
	{	
		case "pr":
			# pr内で処理。
				break 1;
		
		case "i":
		case "m":
			# mb
			$where1 .= "  AND  device = 2";
			if ( isset( $sdir_arr[ 6 ] ) )
			{	$where2 .= "page_name = '".$sdir_arr[ 5 ]."/".$sdir_arr[ 6 ]."')";
			} else if ( $sdir_arr[ 5 ] == "index.php" )
			{	# 認証
				$where2 .= "page_type = 1)";
			} else if ( $sdir_arr[ 5 ] == "top.php" )
			{	# TOP
				$where2 .= "page_type = 2)";
			} else if ( $sdir_arr[ 5 ] == "profile.php" )
			{	# profile
				$where2 .= "page_type = 3)";
			} else
			{	$where2 .= "page_name = '".$sdir_arr[ 5 ]."')";
			}
			
					break 1;
		
		case "sp":
			# sp
			$where1 .= "  AND  device = 3";
			if ( isset( $sdir_arr[ 6 ] ) )
			{	$where2 .= "page_name = '".$sdir_arr[ 5 ]."/".$sdir_arr[ 6 ]."')";
			} else if ( $sdir_arr[ 5 ] == "index.php" )
			{	# 認証
				$where2 .= "page_type = 1)";
			} else if ( $sdir_arr[ 5 ] == $smartPhoneTopPage )
			{	# TOP
				$where2 .= "page_type = 2)";
			} else if ( $sdir_arr[ 5 ] == "profile.php" )
			{	# profile
				$where2 .= "page_type = 3)";
			} else
			{	$where2 .= "page_name = '".$sdir_arr[ 5 ]."')";
			}
					break 1;
		
		default:
			# pc
			$where1 .= "  AND  device = 1";
			if ( isset( $sdir_arr[ 5 ] ) )
			{	$where2 .= "page_name = '".$sdir_arr[ 4 ]."/".$sdir_arr[ 5 ]."')";
			} else if ( $sdir_arr[ 4 ] == "index.php" )
			{	# 認証
				$where2 .= "page_type = 1)";
			} else if ( $sdir_arr[ 4 ] == "top.php" )
			{	# TOP
				$where2 .= "page_type = 2)";
			} else if ( $sdir_arr[ 4 ] == "profile.php" )
			{	# profile
				$where2 .= "page_type = 3)";
			} else
			{	$where2 .= "page_name = '".$sdir_arr[ 4 ]."')";
			}
			
					break 1;
		
	}
	
#echo "<!-- \n\n";
#echo $where1.$where2."\n";
#echo "\n\n -->";

	$rtn = $mysql->select( "page_type,m_keywords,m_description" , "PageMetaTag" , $where1.$where2 , "ORDER BY page_type ASC" );
	while ( $data = mysqli_fetch_assoc( $rtn ) )
	{	$meta_data[ 'keywords' ] = $data[ 'm_keywords' ];
		$meta_data[ 'description' ] = $data[ 'm_description' ];
	}
	
		
		



?>