<?php

/*
主に、女の子がからむ情報の取得や生計を行うﾔｰﾂ
*/

class webDataGet
{	var $shop_id;
	
	var $girl_list;
	var $girl_data;
	var $girl_fli;
	var $girl_full;
	
	var $girl_photo_base;
	var $girl_photo_limited;
	
	var $girl_order;
	
	var $rtn_data;
	var $rtn_html;
	
	var $topics_data;
	
	var $event_data;
	var $evecal_data;
	
	var $newface;
	
	var $free_rank;
	
	var $impre;
	
	var $icon_name;
	var $icon_list;
	
	var $ranking;
	
	var $schedule;
	var $sche_on;
	var $sche_uptime;
	
	var $sorg;
	

	function __construct( $shop_id )
	{
		$this->shop_id = $shop_id;
		
		$this->girl_list = Array();
		$this->girl_data = Array();
		$this->girl_fli = Array();
		$this->girl_full = Array();
		
		$this->girl_photo_limited = Array();
		
		$this->girl_order = Array();
		
		$this->rtn_data = Array();
		$this->rtn_html = Array();
		
		$this->topics_data = Array();
		
		$this->event_data = Array();
		$this->evecal_data = Array();
		
		$this->newface = Array();
		
		$this->ranking = Array();
		
		$this->free_rank = Array();
		
		$this->impre = Array();
		
		$this->icon_name = Array();
		$this->icon_list = Array();
		
		$this->schedule = Array();
		$this->sche_on = Array();
		$this->sche_uptime = "";
		
		$this->sorg = Array();
		
	}

	function getGidFromPhotoKey( $photo_key )
	{	global $mysql;
		
		$rtn = $mysql->select( "girl_id" , "girl_data_basic" , "photo_key = ".$photo_key );
		$data = mysqli_fetch_assoc( $rtn );
		$gid = $data[ 'girl_id' ];
		
			return $gid;
	}


	function getGirlBasicOrder( $mode = "standard" , $name_search = "" )
	{	global $mysql;
		
		$tmp_order = Array();
		if ( $mode == "standard" )
		{	$rtn = $mysql->select( "*" , "GirlShowOrder" , "shop_id = ".$this->shop_id );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$gsodat = $data;
			}
			
			#$this->girl_order = explode( "," , $data[ 'gs_order' ] );
			$tmp_order = Array();
			if ( isset( $gsodat ) )
			{	$tmp_order = explode( "," , $gsodat[ 'gs_order' ] );
			}
			#$ext = " ORDER BY join_date ASC";
			$ext = "";
		} else
		{	if ( $mode == "cup" )
			{	$ext = " ORDER BY bcup DESC , bust DESC";
			} else if ( $mode == "cup_asc" )
			{	$ext = " ORDER BY bcup ASC , bust ASC";
			} else if ( $mode == "age" )
			{	$ext = " ORDER BY age ASC";
			} else if ( $mode == "age_desc" )
			{	$ext = " ORDER BY age DESC";
			} else if ( $mode == "tall" )
			{	$ext = " ORDER BY tall ASC";
			} else if ( $mode == "tall_desc" )
			{	$ext = " ORDER BY tall DESC";
			} else if ( $mode == "bust" )
			{	$ext = " ORDER BY bcup ASC , bust ASC";
			} else if ( $mode == "bust_desc" )
			{	$ext = " ORDER BY bcup DESC , bust DESC";
			#} else if (  )
			#{	
			}
			
			if ( isset( $ext )  &&  $ext != "" )
			{	$ext .= " , gauge_v1 ASC";
			}
		}
		
		$ok_list = Array();
		$where = "shop_id = ".$this->shop_id."  AND  open_flag = 1  AND  EFFECTIVE_FLAG = 1";
		#$where .= "  AND  LAST_UPDATE_TIME >= '".SubStr( $data[ 'LAST_UPDATE_TIME' ] , 0 , 10 )."'";
		if ( $name_search != "" )
		{	$where .= "  AND  (";
				$where .= "name like '%".mysqli_real_escape_string( $mysql->connection , $name_search )."%'";
				$where .= "  OR  ";
				$where .= "reading like '%".mysqli_real_escape_string( $mysql->connection , $name_search )."%'";
			$where .= ")";
		}
		$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	if ( !in_array( $data[ 'girl_id' ] , $this->girl_order ) )
			{	#$this->girl_order[] = $data[ 'girl_id' ];
				$ok_list[] = $data[ 'girl_id' ];
			}
		}
		
		
		
		
		foreach ( $tmp_order as $oneid )
		{	if ( in_array( $oneid , $ok_list ) )
			{	$this->girl_order[] = $oneid;
			}
		}
		
		foreach ( $ok_list as $oneid )
		{	if ( !in_array( $oneid , $this->girl_order ) )
			{	$this->girl_order[] = $oneid;
			}
		}
		
		
		
		
	}


	function addGirlListSimple( $id_li )
	{	
		foreach ( $id_li as $oneid )
		{	if ( !in_array( $oneid , $this->girl_list ) )
			{	$this->girl_list[] = $oneid;
			}
		}
		
	}


	function getGirlDataList( $mode = "choice" , $choice = Array() )
	{	global $mysql;
		global $shop_data;
		global $dual_domain_dir;
		
		$girl_info = Array();
		$no_girl_dat = false;
		
		$where = "EFFECTIVE_FLAG = 1";
		$where .= "  AND  shop_id = ".$this->shop_id;
		if ( $mode == "all" )
		{	#$where .= "  AND  shop_id = ".$this->shop_id;
		} else if ( Count( $choice ) > 0 )
	#	if ( Count( $choice ) > 0 )
		{	$where .= "  AND  girl_id in (".implode( "," , $choice ).")";
		} else if ( Count( $this->girl_list ) > 0 )
		{	$where .= "  AND  girl_id in (".implode( "," , $this->girl_list ).")";
		} else
		{	$no_girl_dat = true;
		}
		
		if ( $no_girl_dat == false )
		{	
			
			$limited_photo = Array();
			$nowdate = Date( "Ymd" );
			$where_pl = $where;
			$where_pl .= "  AND  limit_date_st <= ".$nowdate;
			$where_pl .= "  AND  limit_date_ed >= ".$nowdate;
			if ( $mode == "all"  ||  Count( $this->girl_list ) > 0  ||  Count( $choice ) > 0 )
			{	$rtn = $mysql->select( "*" , "GirlPhotoLimited" , $where_pl , " ORDER BY priority DESC" );
				while ( $data = mysqli_fetch_assoc( $rtn ) )
				{	
					$limited_photo[ $data[ 'girl_id' ] ] = $data;
					
				}
			}
			
			$dev_str = "";
			
			$normal_photo = Array();
			$tmp_idli = Array();
			
			$dev_str .= $where."\n\n";
			
			$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , $where." AND open_flag = 1" );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$tmp_idli[] = $data[ 'girl_id' ];
			}
			$clm = "*";
			$tbl = "GirlDataPhoto";
			if ( Count( $tmp_idli ) > 0 )
			{	$where_np = "shop_id = ".$this->shop_id."  AND  girl_id in (".implode( "," , $tmp_idli ).")";
			}
			
			
			$repeat_where = Array();
			if ( Count( $tmp_idli ) > 70 )
			{	
				$tmptmp_idli = Array();
				$tmptmp_idli_li = Array();
				foreach ( $tmp_idli as $tmpone )
				{	$tmptmp_idli[] = $tmpone;
					if ( Count( $tmptmp_idli ) >= 40 )
					{	$tmptmp_idli_li[] = $tmptmp_idli;
						unset( $tmptmp_idli );
						$tmptmp_idli = Array();
					}
				}
				if ( Count( $tmptmp_idli ) > 0 )
				{	$tmptmp_idli_li[] = $tmptmp_idli;
				}
				
				foreach ( $tmptmp_idli_li as $oneli )
				{	$where_np = "shop_id = ".$this->shop_id."  AND  girl_id in (".implode( "," , $oneli ).")";
					$repeat_where[] = $where_np;
					
				}
				
			} else if ( Count( $tmp_idli ) > 0 )
			{	$repeat_where[] = $where_np;
			}
			
			if ( Count( $repeat_where ) > 0 )
			{	
				$dev_str .= "base_photo\n";
				$time_start = microtime(true);
				
				foreach ( $repeat_where as $onewhere )
				{	
					$dev_str .= $onewhere."\n";
		#			$rtn = $mysql->select( $clm , $tbl , $where_np );
					$rtn = $mysql->select( $clm , $tbl , $onewhere );
					while ( $data = mysqli_fetch_assoc( $rtn ) )
					{	$normal_photo[ $data[ 'girl_id' ] ] = $data;
						$this->girl_photo_base[ $data[ 'girl_id' ] ] = $data;
					}
				}
				
				$time_end = microtime(true);
				$time_spend = $time_end - $time_start;
				$dev_str .= "\n".$time_spend."\n\n";
				
				$dirb = "/drd/".$shop_data[ 'doc_root' ]."/www";
				$nophoto = Array
				(	"n" => $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto.jpg"
				,	"s" => $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_s.jpg"
				,	"f" => $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_f.jpg"
				,	"l" => $dual_domain_dir."/com/temp".$shop_data[ 'temp_num' ]."/img/nophoto_l.jpg"
				);
				
				$where_gdb = "  AND  open_flag = 1";
				if ( $mode == "all"  ||  Count( $this->girl_list ) > 0  ||  Count( $choice ) > 0 )
				{	
					$dev_str .= "base_data\n";
					$time_start = microtime(true);
					
					foreach ( $repeat_where as $onewhere )
					{	
						$dev_str .= $onewhere.$where_gdb."\n";
						#$rtn = $mysql->select( "*" , "GirlDataBasic" , $where.$where_gdb );
						$rtn = $mysql->select( "*" , "GirlDataBasic" , $onewhere.$where_gdb );
						while ( $data = mysqli_fetch_assoc( $rtn ) )
						{	if ( $mode == "all"  ||  in_array( $data[ 'girl_id' ] , $this->girl_list ) )
							{	
								# 220601 ぴゅあらば
								$data[ 'blog_mb' ] = Str_Replace( "purelovers.com/".$shop_data[ 'pl_area' ]."/" , "purelovers.com/" , $data[ 'blog_mb' ] );
								$data[ 'blog_mb' ] = Str_Replace( "www.purelovers.com" , "purelovers.com" , $data[ 'blog_mb' ] );
								$data[ 'blog_mb' ] = Str_Replace( "http://" , "https://" , $data[ 'blog_mb' ] );
								
								$this->girl_data[ $data[ 'girl_id' ] ] = $data;
								if ( $mode == "all"  ||  Count( $choice ) > 0 )
								{	if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
									{	$this->girl_list[] = $data[ 'girl_id' ];
									}
								}
							}
							
							
							# icon
							$tmp_icon = Array();
							foreach ( explode( "," , $data[ 'type_icon' ] ) as $oneicon )
							{	if ( $oneicon != "" )
								{	$tmp_icon[] = $oneicon;
									
								}
							}
							$this->girl_data[ $data[ 'girl_id' ] ][ 'icon' ] = $tmp_icon;
							
							# photo
							$gppath = "/photo/".$data[ 'photo_key' ]."/";
							if ( isset( $limited_photo[ $data[ 'girl_id' ] ] ) )
							{	$tlp = $limited_photo[ $data[ 'girl_id' ] ];
								$tphead = $gppath."b".$tlp[ 'priority' ]."_";
								
								$tsn = $tphead.$tlp[ 'photos' ].".jpg";	# /photo/*******
								if ( $tlp[ 'photos' ] != ""  &&  file_exists( $dirb.$tsn ) )
								{	$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_s' ] = $dual_domain_dir.$tsn;
								} else
								{	$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_s' ] = $nophoto[ 's' ];
								}
								
								$tsn = $tphead.$tlp[ 'photof' ].".jpg";	# /photo/*******
								if ( $tlp[ 'photof' ] != ""  &&  file_exists( $dirb.$tsn ) )
								{	$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_f' ] = $dual_domain_dir.$tsn;
								} else
								{	$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_f' ] = $nophoto[ 'f' ];
								}
								
								$tln = $tphead.$tlp[ 'photol' ].".jpg";	# /photo/*******
								if ( $tlp[ 'photol' ] != ""  &&  file_exists( $dirb.$tln ) )
								{	$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_l' ] = $dual_domain_dir.$tln;
								} else
								{	$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_l' ] = $nophoto[ 'l' ];
								}
								
								$tmp_ary = Array();
								for ( $i = 1;  $i <= $shop_data[ 'photo_cnt' ];  $i++ )
								{	if ( $tlp[ 'photo'.$i ] != "" )
									{	$tmp_ary[] = "b".$tlp[ 'priority' ]."_".$tlp[ 'photo'.$i ];
									}
								}
								$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_ary' ] = $tmp_ary;
								
								
							} else
							{	
								$tphead = $gppath.$data[ 'photo_key' ]."_";
								
								
								$tsn = $tphead."s.jpg";
								if ( file_exists( $dirb.$tsn ) )
								{	$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_s' ] = $dual_domain_dir.$tsn;
								} else
								{	$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_s' ] = $nophoto[ 's' ];
								}
								
								$tsn = $tphead."f.jpg";
								if ( file_exists( $dirb.$tsn ) )
								{	$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_f' ] = $dual_domain_dir.$tsn;
								} else
								{	$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_f' ] = $nophoto[ 'f' ];
								}
								
								$tln = $tphead."l.jpg";
								if ( file_exists( $dirb.$tln ) )
								{	$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_l' ] = $dual_domain_dir.$tln;
								} else
								{	$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_l' ] = $nophoto[ 'l' ];
								}
								
								$tmp_ary = Array();
								if ( isset( $normal_photo[ $data[ 'girl_id' ] ] ) )
								{	$tlp = $normal_photo[ $data[ 'girl_id' ] ];
									for ( $i = 1;  $i <= $shop_data[ 'photo_cnt' ];  $i++ )
									{	if ( $tlp[ 'photo'.$i ] != "" )
										{	$tmp_ary[] = $tlp[ 'photo'.$i ];
										}
									}
									$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_ary' ] = $tmp_ary;
								} else
								{	$this->girl_data[ $data[ 'girl_id' ] ][ 'photo_ary' ] = Array();
								}
							}
							
						}
					}
					
					$time_end = microtime(true);
					$time_spend = $time_end - $time_start;
					$dev_str .= "\n".$time_spend."\n\n";
				}
			}
			
			if ( $_SERVER[ 'REMOTE_ADDR' ] == "42.148.143.159" )
			{	#echo "<!-- \n".$dev_str."\n -->\n";
			}
			
			
				return $this->girl_data;
		} else
		{		return false;
		}
	}


	### 似たタイプを探す
	# 土浦ガールズｺﾚｸｼｮﾝで作成
	function searchNearGirlFromGirlID( $gid , $mode = "add" )
	{	global $mysql;
		
		$near_list = Array();
		$g_list = Array();
		
		if ( isset( $this->girl_data[ $gid ][ 'icon' ] )  &&  Count( $this->girl_data[ $gid ][ 'icon' ] ) > 0 )
		{	
			
#			$where = "shop_id = ".$this->shop_id;
#			$where .= "  AND  icode in (".implode( "," , $this->girl_data[ $gid ][ 'icon' ] ).")";
			
			$where = "GirlDataBasic.girl_id = GirlTypeIcon.girl_id";
			$where .= "  AND  GirlTypeIcon.icode in (".implode( "," , $this->girl_data[ $gid ][ 'icon' ] ).")";
			$where .= "  AND  GirlTypeIcon.ivalue = 1";
			$where .= "  AND  GirlDataBasic.open_flag = 1";
			$where .= "  AND  GirlDataBasic.EFFECTIVE_FLAG = 1";
			$where .= "  AND  GirlDataBasic.shop_id = ".$this->shop_id;
			
			#echo $where."<hr />\n";
			
			$rtn = $mysql->select( "distinct(GirlTypeIcon.girl_id) as gid" , "GirlTypeIcon,GirlDataBasic" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	if ( $data[ 'gid' ] != $gid )
				{	$near_list[] = $data[ 'gid' ];
					if ( !in_array( $data[ 'gid' ] , $this->girl_list ) )
					{	$this->girl_list[] = $data[ 'gid' ];
						
					}
				}
			}
			
		}
		
			return $near_list;
		
	}

	### 在籍一覧用
	# 東京の恋愛白書用で作成。
	function getGirlDataListSearch( $w_ary = Array() , $ext = "" )
	{	global $mysql;
		
		#$where = implode( "  AND  " , $w_ary );
		#$where .= "  AND  shop_id = ".$this->shop_id;
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  open_flag = 1";
		if ( Count( $w_ary ) > 0 )
		{	$where .= " AND ".implode( "  AND  " , $w_ary );
		}
		#echo $where."\n<hr />\n";
		$tmp_lary = Array();
		
		$rtn = $mysql->select( "*" , "GirlDataBasic" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	
			# 220601 ぴゅあらば
			$data[ 'blog_mb' ] = Str_Replace( "purelovers.com/".$shop_data[ 'pl_area' ]."/" , "purelovers.com/" , $data[ 'blog_mb' ] );
			$data[ 'blog_mb' ] = Str_Replace( "www.purelovers.com" , "purelovers.com" , $data[ 'blog_mb' ] );
			$data[ 'blog_mb' ] = Str_Replace( "http://" , "https://" , $data[ 'blog_mb' ] );
			
			$this->girl_data[ $data[ 'girl_id' ] ] = $data;
	#			echo $data[ 'girl_id' ]."/".$data[ 'name' ]."/".$data[ 'bcup' ]."<br />\n";
			$tmp_lary[] = $data[ 'girl_id' ];
			if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
			{	$this->girl_list[] = $data[ 'girl_id' ];
			}
		}
		
	#		var_dump( $tmp_lary );
	#		echo "\n<hr />\n";
		
		if ( Count( $tmp_lary ) > 0 )
		{	if ( Count( $this->girl_order ) == 0 )
			{	$this->getGirlBasicOrder();
			}
			
			$tmp_order = Array();
			
			foreach ( $this->girl_order as $oneid )
			{	if ( in_array( $oneid , $tmp_lary ) )
				{	$tmp_order[] = $oneid;
				}
				
			}
			
	#		var_dump( $tmp_order );
	#		echo "\n<hr />\n";
				return $tmp_order;
		} else
		{		return Array();
			
		}
		
		
	}


	### 在籍一覧用
	# 土浦のハッピーマット用で作成。
	function getGirlDataListSort( $w_ary = Array() , $ext = "" )
	{	global $mysql;
		
		#$where = implode( "  AND  " , $w_ary );
		#$where .= "  AND  shop_id = ".$this->shop_id;
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  open_flag = 1";
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		if ( Count( $w_ary ) > 0 )
		{	$where .= " AND ".implode( "  AND  " , $w_ary );
		}
		#echo $where."\n<hr />\n";
		$tmp_lary = Array();
		
		$rtn = $mysql->select( "*" , "GirlDataBasic" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	
			# 220601 ぴゅあらば
			$data[ 'blog_mb' ] = Str_Replace( "purelovers.com/".$shop_data[ 'pl_area' ]."/" , "purelovers.com/" , $data[ 'blog_mb' ] );
			$data[ 'blog_mb' ] = Str_Replace( "www.purelovers.com" , "purelovers.com" , $data[ 'blog_mb' ] );
			$data[ 'blog_mb' ] = Str_Replace( "http://" , "https://" , $data[ 'blog_mb' ] );
			
			$this->girl_data[ $data[ 'girl_id' ] ] = $data;
	#			echo $data[ 'girl_id' ]."/".$data[ 'name' ]."/".$data[ 'bcup' ]."<br />\n";
			$tmp_lary[] = $data[ 'girl_id' ];
			if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
			{	$this->girl_list[] = $data[ 'girl_id' ];
			}
		}
		
	#		var_dump( $tmp_lary );
	#		echo "\n<hr />\n";
		
		if ( Count( $tmp_lary ) > 0 )
		{	
				return $tmp_lary;
		} else
		{		return Array();
			
		}
		
		
	}

	### 在籍名前search
	# 
	function searchCastFromName(  )
	{	global $mysql;
		
		$where = "(";
		$where .= "name like '%".mysqli_escape_string( $mysql->connection , $_REQUEST[ 'castname' ] )."%'";
		$where .= "  OR  reading like '%".mysqli_escape_string( $mysql->connection , $_REQUEST[ 'castname' ] )."%'";
		$where .= ")";
		
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  open_flag = 1";
		$where .= "  AND  shop_id = ".$this->shop_id;
		
		$retrieval_id = Array();
		$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , $where , " ORDER BY reading ASC");
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$retrieval_id[] = $data[ 'girl_id' ];
			
		}
		
			return $retrieval_id;
		
	}

	### 在籍一覧search
	# 
	function searchCastIdList( $base_order )
	{	global $mysql;
		
		$where = Array();
		$ext = "";
		$searched = 0;
		
		if ( isset( $_REQUEST[ 'search' ][ 'reading' ] )  &&  $_REQUEST[ 'search' ][ 'reading' ] != "" )
		{	$ext = " ORDER BY reading ASC";
			$searched = 1;
			$tmp_where = Array();
			foreach ( explode( "," , Str_Replace( "'" , "" , $_REQUEST[ 'search' ][ 'reading' ] ) ) as $oneval )
			{	$tmp_where[] = "reading like '".$oneval."%'";
			}
			$where[] = "(".implode( " OR " , $tmp_where ).")";
		}
		
		
		if ( isset( $_REQUEST[ 'search' ][ 'age' ] )  &&  $_REQUEST[ 'search' ][ 'age' ] != "" )
		{	$searched = 1;
			
			$tmp_req = explode( "-" , Str_Replace( "'" , "" , $_REQUEST[ 'search' ][ 'age' ] ) );
			if ( Count( $tmp_req ) == 1 )
			{	if ( is_numeric( $_REQUEST[ 'search' ][ 'age' ] ) )
				{	$where[] = "age = ".$_REQUEST[ 'search' ][ 'age' ];
				}
			} else
			{	if ( SubStr( $_REQUEST[ 'search' ][ 'age' ] , 0 , 1 ) == "-" )
				{	if ( is_numeric( $tmp_req[ 1 ] ) )
					{	$where[] = "age <= ".$tmp_req[ 1 ];
					}
				} else if ( SubStr( $_REQUEST[ 'search' ][ 'age' ] , -1 , 1 ) == "-" )
				{	if ( is_numeric( $tmp_req[ 0 ] ) )
					{	$where[] = "age >= ".$tmp_req[ 0 ];
					}
				} else
				{	if ( is_numeric( $tmp_req[ 0 ] )  &&  is_numeric( $tmp_req[ 1 ] ) )
					{	$where[] = "age >= ".$tmp_req[ 0 ];
						$where[] = "age <= ".$tmp_req[ 1 ];
					}
				}
				
			}
			
		}
		
		
		if ( isset( $_REQUEST[ 'search' ][ 'tall' ] )  &&  $_REQUEST[ 'search' ][ 'tall' ] != "" )
		{	$searched = 1;
			
			$tmp_req = explode( "-" , Str_Replace( "'" , "" , $_REQUEST[ 'search' ][ 'tall' ] ) );
			if ( Count( $tmp_req ) == 1 )
			{	if ( is_numeric( $_REQUEST[ 'search' ][ 'tall' ] ) )
				{	$where[] = "tall = ".$_REQUEST[ 'search' ][ 'tall' ];
				}
			} else
			{	if ( SubStr( $_REQUEST[ 'search' ][ 'tall' ] , 0 , 1 ) == "-" )
				{	if ( is_numeric( $tmp_req[ 1 ] ) )
					{	$where[] = "tall <= ".$tmp_req[ 1 ];
					}
				} else if ( SubStr( $_REQUEST[ 'search' ][ 'tall' ] , -1 , 1 ) == "-" )
				{	if ( is_numeric( $tmp_req[ 0 ] ) )
					{	$where[] = "tall >= ".$tmp_req[ 0 ];
					}
				} else
				{	if ( is_numeric( $tmp_req[ 0 ] )  &&  is_numeric( $tmp_req[ 1 ] ) )
					{	$where[] = "tall >= ".$tmp_req[ 0 ];
						$where[] = "tall <= ".$tmp_req[ 1 ];
					}
				}
			}
		}
		
		
		if ( isset( $_REQUEST[ 'search' ][ 'cup' ] )  &&  $_REQUEST[ 'search' ][ 'cup' ] != "" )
		{	$searched = 1;
			
			$tmp_req = explode( "-" , Str_Replace( "'" , "" , $_REQUEST[ 'search' ][ 'cup' ] ) );
			if ( Count( $tmp_req ) == 1 )
			{	if ( is_numeric( $_REQUEST[ 'search' ][ 'cup' ] ) )
				{	$where[] = "bcup = ".$_REQUEST[ 'search' ][ 'cup' ];
				}
			} else
			{	if ( SubStr( $_REQUEST[ 'search' ][ 'cup' ] , 0 , 1 ) == "-" )
				{	if ( is_numeric( $tmp_req[ 1 ] ) )
					{	$where[] = "bcup <= ".$tmp_req[ 1 ];
					}
				} else if ( SubStr( $_REQUEST[ 'search' ][ 'cup' ] , -1 , 1 ) == "-" )
				{	if ( is_numeric( $tmp_req[ 0 ] ) )
					{	$where[] = "bcup >= ".$tmp_req[ 0 ];
					}
				} else
				{	if ( is_numeric( $tmp_req[ 0 ] )  &&  is_numeric( $tmp_req[ 1 ] ) )
					{	$where[] = "bcup >= ".$tmp_req[ 0 ];
						$where[] = "bcup <= ".$tmp_req[ 1 ];
					}
				}
			}
		}
		
		
		if ( isset( $_REQUEST[ 'search' ][ 'shift' ] )  &&  is_array( $_REQUEST[ 'search' ][ 'shift' ] ) )
		{	if ( Count( $_REQUEST[ 'search' ][ 'shift' ] ) == 1 )
			{	if ( $_REQUEST[ 'search' ][ 'shift' ][ 0 ] != ""  &&  is_numeric( $_REQUEST[ 'search' ][ 'shift' ][ 0 ] ) )
				{	$searched = 1;
					$where[] = "base_shift = ".$_REQUEST[ 'search' ][ 'shift' ][ 0 ];
				}
			}
		}
		
		
		if ( isset( $_REQUEST[ 'search' ][ 'exp' ] )  &&  $_REQUEST[ 'search' ][ 'exp' ] == "1" )
		{	$searched = 1;
			$where[] = "inexperience = 1";
			
		}
		
		
		if ( isset( $_REQUEST[ 'search' ][ 'newface' ] )  &&  $_REQUEST[ 'search' ][ 'newface' ] == "1" )
		{	$searched = 1;
			if ( Count( $this->newface ) > 0 )
			{	$where[] = "girl_id in (".implode( "," , $this->newface ).")";
			} else
			{	unset( $where );
				$where = Array();
			}
		}
		
		if ( isset( $_REQUEST[ 'search' ][ 'smoking' ] )  &&  $_REQUEST[ 'search' ][ 'smoking' ] == "1" )
		{	$searched = 1;
			$where[] = "smoking = 2";
			
		}
		
		if ( isset( $_REQUEST[ 'bco' ] )  &&  ( $_REQUEST[ 'bco' ] == "ac"  ||  $_REQUEST[ 'bco' ] == "dc" ) )
		{	
			if ( $_REQUEST[ 'bco' ] == "dc" )
			{	$ext = " ORDER BY bcup DESC";
			} else
			{	$ext = " ORDER BY bcup ASC";
			}
		}
		
		
		$retrieval_id = Array();
		if ( Count( $where ) != 0 )
		{	
			$where[] = "EFFECTIVE_FLAG = 1";
			$where[] = "open_flag = 1";
			$where[] = "shop_id = ".$this->shop_id;
			
	if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
	{
	#		echo "<!-- ".implode( "  AND  " , $where )." -->";
	}
			
			$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , implode( "  AND  " , $where ) , $ext );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$retrieval_id[] = $data[ 'girl_id' ];
				
			}
			
			if ( $ext == ""  &&  Count( $retrieval_id ) > 0 )
			{	$tmp_ret_id_li = Array();
				
				foreach ( $base_order as $oneid )
				{	if ( in_array( $oneid , $retrieval_id ) )
					{	$tmp_ret_id_li[] = $oneid;
					}
				}
				foreach ( $retrieval_id as $oneid )
				{	if ( !in_array( $oneid , $tmp_ret_id_li ) )
					{	$tmp_ret_id_li[] = $oneid;
					}
				}
				
				unset( $retrieval_id );
				$retrieval_id = $tmp_ret_id_li;
			}
			
		}
		
			return Array( $searched , $retrieval_id );
		
	}

	function getRealTimeNews( $limit , $genre_mode = Array() )
	{	global $mysql;
		
		$news = Array();
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  news_uptime < ".Date( "YmdHis" );
		$where .= "  AND  news_uptime >= ".Date( "YmdHis" , mktime( 0,0,0,(int)Date('m'),((int)Date('d')-3),Date('Y') ) );
		if ( Count( $genre_mode ) > 0 )
		{	$where .= "  AND  news_genre in (".implode( "," , $genre_mode ).")";
		} else
		{	$where .= "  AND  news_genre not in (6,7)";
		}
		
		$ext = " ORDER BY news_uptime DESC LIMIT ".$limit;
		
		$rtn = $mysql->select( "*" , "ShopRealTimeNews" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$this->rtn_data[] = $data;
			
			for ( $i = 1;  $i < 10;  $i++ )
			{	if ( $data[ 'girl'.$i ] > 0  &&  !in_array( $data[ 'girl'.$i ] , $this->girl_list ) )
				{	$this->girl_list[] = $data[ 'girl'.$i ];
				}
			}
		}
		
		
	}


	function getRealTimeNewsLong( $limit , $genre_mode = Array() )
	{	global $mysql;
		
		$news = Array();
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  news_uptime < ".Date( "YmdHis" );
		$where .= "  AND  news_uptime >= ".Date( "YmdHis" , mktime( 0,0,0,(int)Date('m'),((int)Date('d')-30),Date('Y') ) );
		if ( Count( $genre_mode ) > 0 )
		{	$where .= "  AND  news_genre in (".implode( "," , $genre_mode ).")";
		} else
		{	$where .= "  AND  news_genre not in (6,7)";
		}
		
		$ext = " ORDER BY news_uptime DESC LIMIT ".$limit;
		
		$rtn = $mysql->select( "*" , "ShopRealTimeNews" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$this->rtn_data[] = $data;
			
			for ( $i = 1;  $i < 10;  $i++ )
			{	if ( $data[ 'girl'.$i ] > 0  &&  !in_array( $data[ 'girl'.$i ] , $this->girl_list ) )
				{	$this->girl_list[] = $data[ 'girl'.$i ];
				}
			}
		}
		
		
	}


	function getShortTopics( $mode , $limit = 3 , $genre_mode = Array() )
	{	global $mysql;
		
		$topics = Array();
		$new_topics = Array();
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  open_flag = 1";
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  topics_time < ".Date( "YmdHis" );
			# 260728 3日分に変更
		#$where .= "  AND  topics_time >= ".Date( "YmdHis" , mktime( 0,0,0,(int)Date('m'),((int)Date('d')-7),Date('Y') ) );
		$where .= "  AND  topics_time >= ".Date( "YmdHis" , mktime( 0,0,0,(int)Date('m'),((int)Date('d')-2),Date('Y') ) );
		#$where .= "  AND  topics_time >= ".Date( "YmdHis" , mktime( 0,0,0,(int)Date('m'),((int)Date('d')-20),Date('Y') ) );
		if ( Count( $genre_mode ) > 0 )
		{	$where .= "  AND  topics_type in (".implode( "," , $genre_mode ).")";
		}
		
		if ( $mode == "day" )
		{	# 260728 3日分に変更
			#$where .= "  AND  topics_date >= ".Date( "Ymd" , mktime(0,0,0, (int)Date('m') , ((int)Date('d')-$limit) , (int)Date('Y') ) );
			$where .= "  AND  topics_date >= ".Date( "Ymd" , mktime(0,0,0, (int)Date('m') , ((int)Date('d')-2) , (int)Date('Y') ) );
			$ext = " ORDER BY topics_time DESC";
		} else
		{	$ext = " ORDER BY topics_time DESC LIMIT ".$limit;
		}
		
		$rtn = $mysql->select( "*" , "GroupShortTopics" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	#$this->topics_data[] = $data;
			#if ( $this->shop_id == "11" )
			#{
			$new_topics[ SubStr( Str_replace( Array("-",":"," ") , Array("","","") , $data[ 'topics_time' ] ) , 0 , -2 ) ][] = $data;
			#} else
			#{
			#$this->topics_data[] = $data;
			#}
			
			if ( $data[ 'girl_id' ] != ""  &&  $data[ 'girl_id' ] > 0  &&  !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
			{	$this->girl_list[] = $data[ 'girl_id' ];
			}
		}
		
		#if ( $this->shop_id == "11" )
		#{
			if ( $limit < 7 )
			{	$getdays = $limit - 1;
			} else
			{	$getdays = 6;
			}
			$getdays = 2;
			
			$days = Array();
			$now_time = Date( "Hi" );
			$wday[ 0 ] = Date( "w" );
			for ( $i = 1;  $i <= $getdays;  $i++ )
			{	$wday[ $i ] = Date( "w" , strtotime( "-".$i." day" ) );
			}
			$dayw[ $wday[ 0 ] ] = Date( "Y-m-d " );
			$days[] = Date( "Y-m-d " );
			for ( $i = 1;  $i <= $getdays;  $i++ )
			{	$dayw[ $wday[ $i ] ] = Date( "Y-m-d " , strtotime( "-".$i." day" ) );
				$days[] = Date( "Y-m-d " , strtotime( "-".$i." day" ) );
			}
			
			$where = "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1  AND  open_flag = 1";
			$ext = " ORDER BY time_h ASC , time_i ASC";
			$rtn = $mysql->select( "*" , "GroupAutoTopics" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$data[ 'autopost' ] = "1";
				$data[ 'topics_type' ] = "9";
				$time_hi = Str_pad( $data[ 'time_h' ] , 2 , "0" , STR_PAD_LEFT ).":".Str_pad( $data[ 'time_i' ] , 2 , "0" , STR_PAD_LEFT ).":00";
				$time_chk = $data[ 'time_h' ].Str_pad( $data[ 'time_i' ] , 2 , "0" , STR_PAD_LEFT );
				
				if ( (int)$time_chk < (int)Date( "Hi" ) )
				{	$day_s = 0;
				} else
				{	$day_s = 1;
				}
				
				if ( $data[ 'wday' ] == 9 )
				{	#foreach ( $days as $oneday )
					for ( $i = $day_s;  $i < Count( $days );  $i++ )
					{	$oneday = $days[ $i ];
						$data[ 'topics_date' ] = SubStr( $oneday , 0 , -1 );
						$data[ 'topics_time' ] = $oneday.$time_hi;
						$new_topics[ SubStr( Str_replace( Array("-",":"," ") , Array("","","") , $data[ 'topics_time' ] ) , 0 , -2 ) ][] = $data;
					}
				} else if ( isset( $dayw[ $data[ 'wday' ] ] ) )
				{	$data[ 'topics_date' ] = SubStr( $dayw[ $data[ 'wday' ] ] , 0 , -1 );
					$data[ 'topics_time' ] = $dayw[ $data[ 'wday' ] ].$time_hi;
					
					if ( $day_s == 0  ||  ( $dayw[ $data[ 'wday' ] ] != $days[ 0 ] ) )
					{	$new_topics[ SubStr( Str_replace( Array("-",":"," ") , Array("","","") , $data[ 'topics_time' ] ) , 0 , -2 ) ][] = $data;
					}
					
				}
				
			}
			
			krsort( $new_topics );
			
			foreach ( $new_topics as $dt => $onelist )
			{	foreach ( $onelist as $onedat )
				{	$this->topics_data[] = $onedat;
				}
			}
		#}
		
	}


	# 新人期間内のリストを取り出して、listにない分は入れ込む
	function getNewfaceList( $puNewface , $list_only = "no" )
	{	global $mysql;
		
		$newface = Array();
		
		$joindate = Date( "Ymd" , mkTime( 0,0,0, (int)Date('m') , ((int)Date('d') - $puNewface) , Date('Y') ) );
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  join_date >= ".$joindate;
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  open_flag = 1";
		
		$ext = " ORDER BY join_date DESC , gauge_v1 ASC";
		
		$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	if ( $list_only != "list_only"  &&  !in_array( $data[ 'girl_id' ] , $this->girl_list )  &&  $data[ 'girl_id' ] != "" )
			{	$this->girl_list[] = $data[ 'girl_id' ];
			}
			$this->newface[] = $data[ 'girl_id' ];
		}
		
	}


	# ランキング情報を手に入れる
	# get_list  1:指名ランキング  2:ﾋﾟｯｸｱｯﾌﾟｶﾞｰﾙ
	function getRankingGirlList( $get_list = Array() )
	{	global $mysql;
		
		$where = "shop_id = ".$this->shop_id;
		if ( Count( $get_list ) > 0 )
		{	$where .= "  AND  order_number in (".implode( "," , $get_list ).")";
		}
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		
		$rtn = $mysql->select( "*" , "ShopFreeRanking" , $where , " ORDER BY order_number ASC" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$this->ranking[ $data[ 'order_number' ] ] = $data;
			for ( $i = 1;  $i <= 5;  $i++ )
			{	if ( $data[ 'ranking_'.$i ] > 0  &&  !in_array( $data[ 'ranking_'.$i ] , $this->girl_list ) )
				{	$this->girl_list[] = $data[ 'ranking_'.$i ];
				}
			}
		}
		
		
	}

	# 必ず、getRealTimeNews→getGirlDataList→で実行する。
	function rtnConvertForPrint( $dev = "pc" )
	{	global $mysql;
		global $shop_data;
		global $dual_domain_dir;
		
		$rtn_list = Array();
		
		foreach ( $this->rtn_data as $key => $onedat )
		{	$body = $onedat[ 'news_content' ];
			$title = $onedat[ 'news_title' ];
			for ( $i = 1;  $i <= 9;  $i++ )
			{	if ( $onedat[ 'girl'.$i ] != 0  &&  isset( $this->girl_data[ $onedat[ 'girl'.$i ] ] )  &&  isset( $this->girl_data[ $onedat[ 'girl'.$i ] ][ 'photo_key' ] ) )
				{	$data = $this->girl_data[ $onedat[ 'girl'.$i ] ];
					
					if ( $dev == "pc" )
					{	$img_url = $data[ 'photo_l' ];
						$img_width = "175";
					} else
					{	$img_url = $data[ 'photo_s' ];
						$img_width = "100";
					}
					
					if ( in_array( $shop_data[ 'temp_num' ] , Array( 1,5 ) ) )
					{	$link_url = $dual_domain_dir."/profile/".$data[ 'photo_key' ]."/";
					} else
					{	$link_url = "/profile.php?girl=".$data[ 'photo_key' ];
					}
					
					$link_tag = "<a href=\"".$link_url."\" target=\"_blank\" rel=\"noopener\">";
					$img_tag = "<img src=\"".$img_url."\" border=\"0\" width=\"".$img_width."\" />";
					
					if ( $dev == "pc" )
					{	$img_tag_70 = "<img src=\"".$img_url."\" border=\"0\" width=\"122\" />";
						$img_tag_50 = "<img src=\"".$img_url."\" border=\"0\" width=\"88\" />";
						$img_tag_30 = "<img src=\"".$img_url."\" border=\"0\" width=\"55\" />";
						$img_tag_20 = "<img src=\"".$img_url."\" border=\"0\" width=\"35\" />";
					} else
					{	$img_tag_70 = "<img src=\"".$img_url."\" border=\"0\" width=\"70\" />";
						$img_tag_50 = "<img src=\"".$img_url."\" border=\"0\" width=\"50\" />";
						$img_tag_30 = "<img src=\"".$img_url."\" border=\"0\" width=\"30\" />";
						$img_tag_20 = "<img src=\"".$img_url."\" border=\"0\" width=\"20\" />";
					}
					
					if ( $i == 1 )
					{	$head_img = "(".$data[ 'name' ].")<br />".$link_tag.$img_tag."</a>";
						$this->rtn_data[ $key ][ 'head_img' ] = $img_url;
					}
					
					
					$sorg_repl_bfr = Array
					(	"11" => "%%--g_".$i."_so11--%%"
					,	"12" => "%%--g_".$i."_so12--%%"
					,	"13" => "%%--g_".$i."_so13--%%"
					,	"14" => "%%--g_".$i."_so14--%%"
					,	"15" => "%%--g_".$i."_so15--%%"
					,	"21" => "%%--g_".$i."_so21--%%"
					,	"22" => "%%--g_".$i."_so22--%%"
					,	"23" => "%%--g_".$i."_so23--%%"
					,	"24" => "%%--g_".$i."_so24--%%"
					,	"25" => "%%--g_".$i."_so25--%%"
					,	"31" => "%%--g_".$i."_so31--%%"
					,	"32" => "%%--g_".$i."_so32--%%"
					,	"33" => "%%--g_".$i."_so33--%%"
					,	"34" => "%%--g_".$i."_so34--%%"
					,	"35" => "%%--g_".$i."_so35--%%"
					);
					$sorg_repl_aft = Array
					(	"11" => "%%%--sorg_1_1--%%%"
					,	"12" => "%%%--sorg_1_2--%%%"
					,	"13" => "%%%--sorg_1_3--%%%"
					,	"14" => "%%%--sorg_1_4--%%%"
					,	"15" => "%%%--sorg_1_5--%%%"
					,	"21" => "%%%--sorg_2_1--%%%"
					,	"22" => "%%%--sorg_2_2--%%%"
					,	"23" => "%%%--sorg_2_3--%%%"
					,	"24" => "%%%--sorg_2_4--%%%"
					,	"25" => "%%%--sorg_2_5--%%%"
					,	"31" => "%%%--sorg_3_1--%%%"
					,	"32" => "%%%--sorg_3_2--%%%"
					,	"33" => "%%%--sorg_3_3--%%%"
					,	"34" => "%%%--sorg_3_4--%%%"
					,	"35" => "%%%--sorg_3_5--%%%"
					);
					$body = Str_Replace( $sorg_repl_bfr , $sorg_repl_aft , $body );
					
					if ( Count( $this->sorg ) )
					{	$body = $this->replaceShopOriginalSelect( $body , $onedat[ 'girl'.$i ] );
					}
					
					$og_repl_bfr = Array
					(	 "1" => "%%%--girldat_age--%%%"
					,	"11" => "%%--g_".$i."_pp--%%"
					,	"12" => "%%--g_".$i."_p7--%%"
					,	"13" => "%%--g_".$i."_p5--%%"
					,	"14" => "%%--g_".$i."_p3--%%"
					,	"15" => "%%--g_".$i."_p2--%%"
					,	"21" => "%%--g_".$i."_pn--%%"
					,	"22" => "%%--g_".$i."_pa--%%"
					,	"23" => "%%--g_".$i."_bt--%%"
					,	"24" => "%%--g_".$i."_bb--%%"
					,	"25" => "%%--g_".$i."_bc--%%"
					,	"26" => "%%--g_".$i."_bw--%%"
					,	"27" => "%%--g_".$i."_bh--%%"
					,	"28" => "%%--g_".$i."_cc--%%"
					,	"29" => "%%--g_".$i."_sc--%%"
					,	"41" => "%%--g_".$i."_pp1--%%"
					,	"50" => "%%--g_".$i."_pnp--%%"
					,	"51" => "%%--g_".$i."_ppu--%%"
					,	"52" => "%%--g_".$i."_pjd--%%"
					#,	"53" => "%%--g_".$i."_--%%"
					);
					$og_repl_aft = Array
					(	 "1" => $data[ 'age' ]
					,	"11" => $link_tag.$img_tag."</a>"
					,	"12" => $link_tag.$img_tag_70."</a>"
					,	"13" => $link_tag.$img_tag_50."</a>"
					,	"14" => $link_tag.$img_tag_30."</a>"
					,	"15" => $link_tag.$img_tag_20."</a>"
					,	"21" => $link_tag.$data[ 'name' ]."</a>"
					,	"22" => $data[ 'age' ]
					,	"23" => $data[ 'tall' ]
					,	"24" => $data[ 'bust' ]
					,	"25" => $GLOBALS[ 'bustCup_list' ][ $data[ 'bcup' ] ]
					,	"26" => $data[ 'waist' ]
					,	"27" => $data[ 'hip' ]
					,	"28" => $data[ 'catch_copy' ]
					,	"29" => $data[ 'comment' ]
					,	"41" => $data[ 'photo_l' ]		# "%%--g_".$i."_pp1--%%"
					,	"50" => $data[ 'name' ]		# "%%--g_".$i."_pnp--%%"
					,	"51" => $link_url		# "%%--g_".$i."_ppu--%%"
					,	"52" => $data[ 'join_date' ]		# "%%--g_".$i."_pjd--%%"
					);
					$body = Str_Replace( $og_repl_bfr , $og_repl_aft , $body );
					
					$title = Str_Replace( $og_repl_bfr , $og_repl_aft , $title );
					
				}
			}
			$this->rtn_data[ $key ][ 'html' ] = $body;
			$this->rtn_data[ $key ][ 'news_title' ] = $title;
			
		}
		
	}


	function rtnConvertHtml( $dev = "pc" )
	{	global $mysql;
		
		$rtn_list = Array();
		
		foreach ( $this->rtn_data as $key => $onedat )
		{	$body = $onedat[ 'news_content' ];
			$title = $onedat[ 'news_title' ];
			for ( $i = 1;  $i <= 9;  $i++ )
			{	if ( $onedat[ 'girl'.$i ] != 0  &&  isset( $this->girl_data[ $onedat[ 'girl'.$i ] ] ) )
				{	#$girl_data[ $data[ 'girl_id' ] ] = ;
					$data = $this->girl_data[ $onedat[ 'girl'.$i ] ];
					
					if ( $dev == "pc"  ||  $dev == "sp" )
					{	$img_url = $data[ 'photo_l' ];
						$img_width = "175";
					} else
					{	$img_url = $data[ 'photo_s' ];
						$img_width = "100";
					}
					
					$link_tag = "<a href=\"profile.php?girl=".$data[ 'photo_key' ]."\" target=\"_blank\">";
					$img_tag = "<img src=\"".$img_url."\" border=\"0\" width=\"".$img_width."\" />";
					
					if ( $dev == "pc" )
					{	$img_tag_70 = "<img src=\"".$img_url."\" border=\"0\" width=\"122\" />";
						$img_tag_50 = "<img src=\"".$img_url."\" border=\"0\" width=\"88\" />";
						$img_tag_30 = "<img src=\"".$img_url."\" border=\"0\" width=\"55\" />";
						$img_tag_20 = "<img src=\"".$img_url."\" border=\"0\" width=\"35\" />";
					} else
					{	$img_tag_70 = "<img src=\"".$img_url."\" border=\"0\" width=\"70\" />";
						$img_tag_50 = "<img src=\"".$img_url."\" border=\"0\" width=\"50\" />";
						$img_tag_30 = "<img src=\"".$img_url."\" border=\"0\" width=\"30\" />";
						$img_tag_20 = "<img src=\"".$img_url."\" border=\"0\" width=\"20\" />";
					}
					
					if ( $i == 1 )
					{	$head_img = "(".$data[ 'name' ].")<br />".$link_tag.$img_tag."</a>";
						$this->rtn_data[ $key ][ 'head_img' ] = $img_url;
					}
					
					$body = Str_Replace( "%%--g_".$i."_pp--%%" , $link_tag.$img_tag."</a>" , $body );
					$body = Str_Replace( "%%--g_".$i."_p7--%%" , $link_tag.$img_tag_70."</a>" , $body );
					$body = Str_Replace( "%%--g_".$i."_p5--%%" , $link_tag.$img_tag_50."</a>" , $body );
					$body = Str_Replace( "%%--g_".$i."_p3--%%" , $link_tag.$img_tag_30."</a>" , $body );
					$body = Str_Replace( "%%--g_".$i."_p2--%%" , $link_tag.$img_tag_20."</a>" , $body );
					$body = Str_Replace( "%%--g_".$i."_pn--%%" , $link_tag.$data[ 'name' ]."</a>" , $body );
					$body = Str_Replace( "%%--g_".$i."_pa--%%" , $data[ 'age' ] , $body );
					$body = Str_Replace( "%%--g_".$i."_bt--%%" , $data[ 'tall' ] , $body );
					$body = Str_Replace( "%%--g_".$i."_bb--%%" , $data[ 'bust' ] , $body );
					$body = Str_Replace( "%%--g_".$i."_bc--%%" , $GLOBALS[ 'bustCup_list' ][ $data[ 'bcup' ] ] , $body );
					$body = Str_Replace( "%%--g_".$i."_bw--%%" , $data[ 'waist' ] , $body );
					$body = Str_Replace( "%%--g_".$i."_bh--%%" , $data[ 'hip' ] , $body );
					$body = Str_Replace( "%%--g_".$i."_cc--%%" , $data[ 'catch_copy' ] , $body );
					$body = Str_Replace( "%%--g_".$i."_sc--%%" , $data[ 'comment' ] , $body );
					
					$title = Str_Replace( "%%--g_".$i."_pn--%%" , $data[ 'name' ] , $title );
					$title = Str_Replace( "%%--g_".$i."_pa--%%" , $data[ 'age' ] , $title );
					$title = Str_Replace( "%%--g_".$i."_bt--%%" , $data[ 'tall' ] , $title );
					$title = Str_Replace( "%%--g_".$i."_bb--%%" , $data[ 'bust' ] , $title );
					$title = Str_Replace( "%%--g_".$i."_bc--%%" , $GLOBALS[ 'bustCup_list' ][ $data[ 'bcup' ] ] , $title );
					$title = Str_Replace( "%%--g_".$i."_bw--%%" , $data[ 'waist' ] , $title );
					$title = Str_Replace( "%%--g_".$i."_bh--%%" , $data[ 'hip' ] , $title );
					$title = Str_Replace( "%%--g_".$i."_cc--%%" , $data[ 'catch_copy' ] , $title );
					$title = Str_Replace( "%%--g_".$i."_sc--%%" , $data[ 'comment' ] , $title );
					
				}
			}
			$this->rtn_data[ $key ][ 'html' ] = $body;
			$this->rtn_data[ $key ][ 'news_title' ] = $title;
			
		}
		
	}


	
	static function getScheDateArray( $plus_date = 7 )
	{	global $shop_data;
		
		$weekarr = Array();
		
		if ( $shop_data[ 'time_c' ] == 0  ||  $shop_data[ 'time_c' ] == 24 )
		{	$offset = 0;
		#} else if ( (int)Date('H') >= $shop_data[ 'time_o' ] )
		#{	$offset = 0;
		} else if ( $shop_data[ 'time_c' ] > $shop_data[ 'time_o' ] )
		{	
			$offset = 0;
		#} else if ( in_array( $shop_data[ 'shop_id' ] , Array( 18 , 28 ) ) )
		} else if ( in_array( $shop_data[ 'shop_id' ] , Array( 18 ) ) )
		{	
			$offset = 0;
		} else if ( (int)Date('H') >= $shop_data[ 'time_c' ] )
		{	# 沖縄Annex
			$offset = 0;
		} else
		{	$offset = -1;
		}
		
		for ( $i = $offset;  $i < ($offset + $plus_date);  $i++ )
		{	$tmpdate = Date( "Y-m-d_w" , mktime( 0,0,0, (int)Date("m") , ((int)Date('d') +$i) , Date('Y') ) );
			$weekarr[] = explode( "_" , $tmpdate );
		}
		
		
			return $weekarr;
	}


	function getScheGirlList( $date = "today" , $list_only = "no" )
	{	global $mysql;
		global $shop_data;
		
		# 有効な女の子一覧
		$prtGirlAll = Array();
		$where = "open_flag = 1  AND  shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1";
		$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , $where );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$prtGirlAll[] = $data[ 'girl_id' ];
		}
		
		
		if ( $shop_data[ 'time_c' ] == 0  ||  $shop_data[ 'time_c' ] == 24 )
		{	$today = Date( "Y-m-d" );
		} else if ( $shop_data[ 'time_c' ] > $shop_data[ 'time_o' ] )
		{	$today = Date( "Y-m-d" );
		} else if ( (int)Date('H') >= $shop_data[ 'time_c' ] )
		{	$today = Date( "Y-m-d" );
		} else
		{	$today = Date( "Y-m-d" , mktime( 0,0,0, (int)Date("m") , ((int)Date('d') -1) , Date('Y') ) );
		}
		
		if ( $date == "today" )
		{	
			#if ( $shop_data[ 'time_c' ] == 0  ||  $shop_data[ 'time_c' ] == 24 )
			#{	$date = Date( "Y-m-d" );
			#} else if ( (int)Date('H') >= $shop_data[ 'time_c' ] )
			#{	$date = Date( "Y-m-d" );
			#} else
			#{	$date = Date( "Y-m-d" , mktime( 0,0,0, (int)Date("m") , ((int)Date('d') -1) , Date('Y') ) );
			#}
			$date = $today;
		}
		
		$wd = Date( "w" , mktime( 0,0,0, SubStr($date,5,2) , SubStr($date,8,2) , SubStr($date,0,4) ) );
		
		$reg_list = Array();
		$sche_list = Array();
		$gid_li = Array();
		$sche_data = Array();
		
		
				if ( Count( $prtGirlAll ) > 0  &&  Trim( implode( "," , $prtGirlAll ) ) != "" )
				{ 
		
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  sche_date = ".Str_Replace( "-" , "" , $date )."  AND  EFFECTIVE_FLAG = 1";
#		$where .= "  AND  sche_date = '".$date."'"."  AND  EFFECTIVE_FLAG = 1";
	#	$where .= "  AND  girl_id in (".implode( "," , $prtGirlAll ).")";
		$ext = " ORDER BY st_h ASC , st_m ASC";
		$rtn = $mysql->select( "*" , "ScheduleRegist" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	
			if ( in_array( $data[ 'girl_id' ] , $prtGirlAll ) )
			{
				if ( $data[ 'off_flag' ] == 1 )
				{	$reg_list[ $data[ 'girl_id' ] ] = "no";
				} else
				{	$reg_list[ $data[ 'girl_id' ] ] = "yes";
		#			if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
		#			{	$this->girl_list[] = $data[ 'girl_id' ];
		#			}
					$sche_list[ Str_pad( $data[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_pad( $data[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT ) ][] = $data[ 'girl_id' ];
					$gid_li[] = $data[ 'girl_id' ];
					$sche_data[ $data[ 'girl_id' ] ] = $data;
				}
			}
		}
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  weekday = ".$wd;
		$where .= "  AND  EFFECTIVE_FLAG = 1"."  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  girl_id in (".implode( "," , $prtGirlAll ).")";
		$ext = " ORDER BY st_h ASC , st_m ASC";
		$rtn = $mysql->select( "*" , "ScheduleFixed" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	if ( !isset( $reg_list[ $data[ 'girl_id' ] ] ) )
			{	$sche_list[ Str_pad( $data[ 'st_h' ] , 2 , "0" , STR_PAD_LEFT ).Str_pad( $data[ 'st_m' ] , 2 , "0" , STR_PAD_LEFT ) ][] = $data[ 'girl_id' ];
				$gid_li[] = $data[ 'girl_id' ];
				$sche_data[ $data[ 'girl_id' ] ] = $data;
				if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
				{	$this->girl_list[] = $data[ 'girl_id' ];
				}
			}
		}
		
				}
		
		$this->schedule = $sche_data;
		
		if ( Count( $this->girl_order ) == 0 )
		{	$this->getGirlBasicOrder();
		}
					#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
					#{	echo $shop_data[ 'time_o' ]."<br />\n";
					#}
		
				
		# $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249"
		if ( $date == $today )
		{	
			
			$nowh = (int)Date( 'H' );
			$nowm = (int)Date( 'i' );
			
			### ～～時の時の表示、のデバッグ用
			#$nowh = 1;
			
			# 今が営業中かどうか
			# 日の出営業は7時から計算
			if ( $shop_data[ 'time_c' ] == 0  ||  $shop_data[ 'time_c' ] == 24 )
			{	# 店舗型
				$close = "24";
				if ( $shop_data[ 'time_o' ] == 77 )
				{	if ( $nowh >= 7 )
					{	$servicein = "in";
					} else
					{	$servicein = "no";
					}
				} else
				{	if ( $nowh >= $shop_data[ 'time_o' ] )
					{	$servicein = "in";
					} else
					{	$servicein = "no";
					}
				}
			} else
			{	# デリ
				$close = $shop_data[ 'time_c' ];
				if ( $shop_data[ 'time_o' ] == $shop_data[ 'time_c' ] )
				{	# 24時間営業
					$servicein = "in";
				} else
				{	if ( $shop_data[ 'time_o' ] < $shop_data[ 'time_c' ] )
					{	if ( $nowh >= $shop_data[ 'time_o' ]  &&  $nowh < $shop_data[ 'time_c' ] )
						{	$servicein = "in";
						} else
						{	$servicein = "no";
						}
					} else if ( $nowh >= $shop_data[ 'time_c' ]  &&  $nowh < $shop_data[ 'time_o' ] )
					{	# 現在時刻が　閉店時間より大きい　開店時間より小さい
						$servicein = "no";
					} else
					{	$servicein = "in";
					}
				}
			}
			
		} else
		{	$servicein = "no";
		}
		
		if ( $servicein == "no" )
		{
			$st_time_list = Array();
			$st_time_list[] = "7700";
			if ( $shop_data[ 'time_o' ] == 77 )
			{	$start = 1;
				$st_time_list[] = "0000";
				$st_time_list[] = "0030";
			} else
			{	$start = $shop_data[ 'time_o' ];
			}
			
						if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
						{	#echo Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00<br />\n";
					#	var_dump( $start );
					#	echo "<hr />\n";
						}
			
			
			for ( $i = $start;  $i < 24;  $i++ )
			{	$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00";
				$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."30";
						#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
						#{	echo Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00<br />\n";
						#}
			}
			if ( $shop_data[ 'time_c' ] <= $shop_data[ 'time_o' ]  &&  $shop_data[ 'time_c' ] != 0  &&  $shop_data[ 'time_c' ] != 24  &&  $shop_data[ 'time_o' ] != 77 )
			{	for ( $i = 0;  $i < $shop_data[ 'time_c' ];  $i++ )
				{	$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00";
					$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."30";
						#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
						#{	echo Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00<br />\n";
						#}
				}
				
			}
			
			
			$gid_odr = Array();
			foreach ( $st_time_list as $key )
			{	
				#echo $key."<br />\n";
				if ( isset( $sche_list[ $key ] ) )
				{	
					$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."30";
				#		if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
				#		{	#echo Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00<br />\n";
				#		var_dump( $sche_list[ $key ] );
				#		}
					foreach ( $this->girl_order as $one_id )
					{	if ( in_array( $one_id , $sche_list[ $key ] ) )
						{	$gid_odr[] = $one_id;
							if ( !in_array( $one_id , $this->girl_list ) )
							{	$this->girl_list[] = $one_id;
							}
							#echo "/".$key."/".$one_id."<br />\n";
						}
					}
				}
			}
		} else
		{	
			# 1今出勤中 → 2これから出勤 → 3出勤終了
			$tmp_slist[1] = Array();
			$tmp_slist[2] = Array();
			$tmp_slist[3] = Array();
			
			$st_time_list = Array();
			if ( $shop_data[ 'time_o' ] == 77 )
			{	$start = 1;
				$st_time_list[] = "7700";
#				$st_time_list[] = "0000";
				$st_time_list[] = "0030";
			} else
			{	$start = $shop_data[ 'time_o' ];
			}
			
						if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
						{	#echo Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00<br />\n";
					#	var_dump( $start );
					#	echo "<hr />\n";
						}
			
			
			for ( $i = $start;  $i < 24;  $i++ )
			{	$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00";
				$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."30";
						#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
						#{	echo Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00<br />\n";
						#}
			}
			if ( $shop_data[ 'time_c' ] <= $shop_data[ 'time_o' ]  &&  $shop_data[ 'time_c' ] != 0  &&  $shop_data[ 'time_c' ] != 24  &&  $shop_data[ 'time_o' ] != 77 )
			{	for ( $i = 0;  $i < $shop_data[ 'time_c' ];  $i++ )
				{	$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00";
					$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."30";
						#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
						#{	echo Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00<br />\n";
						#}
				}
				
			}
			
			
			$gid_odr = Array();
			foreach ( $st_time_list as $key )
			{	
				if ( isset( $sche_list[ $key ] ) )
				{	
				#	$st_time_list[] = Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."30";
				#		if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
				#		{	#echo Str_Pad( $i , 2 , "0" , STR_PAD_LEFT )."00<br />\n";
				#		var_dump( $sche_list[ $key ] );
				#		}
					foreach ( $this->girl_order as $one_id )
					{	if ( in_array( $one_id , $sche_list[ $key ] )  &&  isset( $this->schedule[ $one_id ] ) )
						{	#$gid_odr[] = $one_id;
							$tsh = $this->schedule[ $one_id ][ 'st_h' ];		$tsm = $this->schedule[ $one_id ][ 'st_m' ];
							$teh = $this->schedule[ $one_id ][ 'ed_h' ];		$tem = $this->schedule[ $one_id ][ 'ed_m' ];
							if ( $nowh >= $shop_data[ 'time_o' ]  ||  $shop_data[ 'time_o' ] == 77 )
							{	# 昼間～夕方夜
								if (	(  ($tsh == 77  ||  $tsh < $nowh  ||  ($tsh==$nowh && $tsm < $nowm) ) && $tsh != 0 ) 
										# 日の出出勤 現在時刻より前の勤務開始 現在時＝勤務開始時&&現在分より前の分から
									 && ( ($shop_data[ 'time_o' ] != 77  &&  $shop_data[ 'time_o' ] <= $tsh)  ||  $shop_data[ 'time_o' ] == 77 )
										# 開店時間よりも、出勤開始時間が後
									)
								{	### 既に出勤！
									if ( $teh == 88  ||  $teh == 0  ||  $teh > $nowh  ||  ($teh==$nowh && $tem>$nowm) )
									{	# LASTまで勤務 0時まで出勤 現在時より後まで勤務 現在時＝勤務終了時&&現在分より後に退勤
										### Now!!!
										$tmp_slist[ 1 ][] = $one_id;
									} else  if (	($shop_data[ 'time_c' ] != 0 && $shop_data[ 'time_c' ] != 24 && $shop_data[ 'time_c' ] <= $shop_data[ 'time_o' ])
												# デリ(0時closeじゃなくて、閉店時間が開店時間より小さい)で、
												 &&  $teh <= $shop_data[ 'time_c' ]
												# 退勤時間が0閉店時間より小さい(午前中退勤)
												)
									{	### Now!!!
										$tmp_slist[ 1 ][] = $one_id;
									} else
									{	### 退勤後
										$tmp_slist[ 3 ][] = $one_id;
									}
								} else
								{	### 出勤前
									$tmp_slist[ 2 ][] = $one_id;
								}
										#if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
										#{	echo $teh."<br />\n";
										#}
							} else
							#if ( $nowh <= $shop_data[ 'time_o' ] )
							{	# 今、深夜帯
								# デリ以外はここの分岐に来ないので日の出は考えない
								if ( $teh > $shop_data[ 'time_c' ]  &&  $teh != 88 )
								{	# 退勤時間が、close時間より後→てっぺん前に退勤済み
									$tmp_slist[ 3 ][] = $one_id;
								} else
								{	# 退勤時間が午前
									if ( $tsh > $shop_data[ 'time_o' ] )
									{	# 開店時間より大きい時間に出勤開始なので、てっぺん前に既に出勤
										if ( $teh > $nowh  ||  ( $teh == $nowh  &&  $tem > $nowm ) )
										{	# 退勤時間が今より後なので、Now!!
											$tmp_slist[ 1 ][] = $one_id;
										} else
										{	# 退勤済み
											$tmp_slist[ 3 ][] = $one_id;
										}
									} else if ( $tsh < $nowh  ||  ( $tsh == $nowh  &&  $tsm < $nowm ) )
									{				# 0時以降で既に出勤
										# 今より前に出勤してるので、出勤済み
										if ( $teh > $nowh  ||  ( $teh == $nowh  &&  $tem > $nowm ) )
										{	# 退勤時間が今より後なので、Now!!
											$tmp_slist[ 1 ][] = $one_id;
										} else
										{	# 退勤済み
											$tmp_slist[ 3 ][] = $one_id;
										}
									} else
									{				# 0時以降からの出勤で、まだ出勤前
										$tmp_slist[ 2 ][] = $one_id;
									}
								}
								
							}
							
							if ( !in_array( $one_id , $this->girl_list ) )
							{	$this->girl_list[] = $one_id;
							}
							#echo "/".$key."/".$one_id."<br />\n";
						}
					}
				}
			}
			
			$gid_odr = Array();
			
			for ( $i = 1;  $i <= 3;  $i++ )
			{	foreach ( $tmp_slist[ $i ] as $oneid )
				{	$gid_odr[] = $oneid;
				}
			}
			
			if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
			{	#var_dump( $tmp_slist[ 2 ] );
				#echo "\n<hr />\n";
				#var_dump( $st_time_list );
			}
			
		}
		
		$this->sche_on = $gid_odr;
		
		
	}

	function getNextScheduleAll( $this_week )
	{	global $mysql;
		
		$next_ok = Array();
		$max_plus = 15;
		
		$tmp_fixed = Array();
		
		# 固定シフトを確認
		$rtn = $mysql->select( "girl_id , weekday" , "ScheduleFixed" , "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	if ( $data[ 'weekday' ] != "9" )
			{	$tmp_fixed[ $data[ 'girl_id' ] ][ $data[ 'weekday' ] ] = "yes";
			}
		}
		
		$tmp_y = (int)SubStr( $this_week[ 0 ][ 0 ] , 0 , 4 );
		$tmp_m = (int)SubStr( $this_week[ 0 ][ 0 ] , 5 , 2 );
#		$tmp_d = (int)SubStr( $this_week[ 0 ][ 0 ] , 8 , 2 );
		$minday = (int)SubStr( $this_week[ 0 ][ 0 ] , 8 , 2 );
		$maxdate = Date( "Ymd" , mktime( 0,0,0, $tmp_m , ($minday+$max_plus) , $tmp_y ) );
		if ( $_SERVER[ 'REMOTE_ADDR' ] == "42.146.13.101" )
		{	
	#		echo "<!- ".$maxdate." -->\n";
		}
		
		$date_array = Array();
		for ( $i = 1;  $i < 7;  $i++ )
		{	$date_array[] = $this_week[ $i ];
		}
		for ( $i = 7;  $i <= $max_plus;  $i++ )
		{	$tmp_d = $minday + $i;
			
			$date_array[] = Array( Date( "Y-m-d" , mktime( 0,0,0, $tmp_m , $tmp_d , $tmp_y ) ) , Date( "w" , mktime( 0,0,0, $tmp_m , $tmp_d , $tmp_y ) ) );
			
		}
		
		# 次の出勤登録日を検索(休日登録は除く)
		$clm = "min(sche_date) as sday , girl_id";
		#$where = "girl_id in (".implode( "," , $this->girl_list ).")";
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  sche_date > ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
		$where .= "  AND  sche_date <= ".$maxdate;
		#$where .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $this_week[ 6 ][ 0 ] );
		$where .= "  AND  off_flag = 0"."  AND  EFFECTIVE_FLAG = 1";
		$rtn = $mysql->select( $clm , "ScheduleRegist" , $where , "GROUP BY girl_id" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$next_ok[] = $data[ 'girl_id' ];
			$next_data[ $data[ 'girl_id' ] ][ $data[ 'sday' ] ] = "yes";
		}
		
		# 出勤NG日を検索。
		$ng_list = Array();
		$clm = "sche_date , girl_id";
		$where = "shop_id = ".$this->shop_id;
#		$where .= "  AND  sche_date > '".$this_week[ 0 ][ 0 ]."'";
		$where .= "  AND  sche_date > ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
		$where .= "  AND  sche_date <= ".$maxdate;
		#$where .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $this_week[ 6 ][ 0 ] );
		$where .= "  AND  off_flag = 1"."  AND  EFFECTIVE_FLAG = 1";
		$rtn = $mysql->select( $clm , "ScheduleRegist" , $where );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$ng_list[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = "yes";
			
		}
		
		# 一人一人確認
		foreach ( $this->girl_list as $oneid )
		{	$breakers = "";
			#foreach ( $this_week as $oneday )
			foreach ( $date_array as $oneday )
			{	if ( isset( $next_data[ $oneid ][ $oneday[ 0 ] ] ) )
				{	$this->girl_data[ $oneid ][ 'next_sche' ] = $oneday;
					$breakers = "1";
				} else if ( isset( $tmp_fixed[ $oneid ][ $oneday[ 1 ] ] )  &&  !isset( $ng_list[ $oneid ][ $oneday[ 0 ] ] ) )
				{	$this->girl_data[ $oneid ][ 'next_sche' ] = $oneday;
					$breakers = "1";
				}
				
				if ( $breakers == "1" )
				{		break 1;
				}
			}
			
		}
		
	}

	function getNextFullScheduleAll( $this_week )
	{	global $mysql;
		
		$next_ok = Array();
		$max_plus = 15;
		
		$tmp_fixed = Array();
		
		# 固定シフトを確認
		$rtn = $mysql->select( "girl_id , weekday , st_h,st_m,ed_h,ed_m" , "ScheduleFixed" , "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	if ( $data[ 'weekday' ] != "9" )
			{	$tmp_fixed[ $data[ 'girl_id' ] ][ $data[ 'weekday' ] ] = Array( $data[ 'st_h' ],$data[ 'st_m' ],$data[ 'ed_h' ],$data[ 'ed_m' ] );
			}
		}
		
		
		$tmp_y = (int)SubStr( $this_week[ 0 ][ 0 ] , 0 , 4 );
		$tmp_m = (int)SubStr( $this_week[ 0 ][ 0 ] , 5 , 2 );
#		$tmp_d = (int)SubStr( $this_week[ 0 ][ 0 ] , 8 , 2 );
		$minday = (int)SubStr( $this_week[ 0 ][ 0 ] , 8 , 2 );
		$maxdate = Date( "Ymd" , mktime( 0,0,0, $tmp_m , ($minday+$max_plus) , $tmp_y ) );
		if ( $_SERVER[ 'REMOTE_ADDR' ] == "42.146.13.101" )
		{	
	#		echo "<!- ".$maxdate." -->\n";
		}
		
		$date_array = Array();
		for ( $i = 1;  $i < 7;  $i++ )
		{	$date_array[] = $this_week[ $i ];
		}
		for ( $i = 7;  $i <= $max_plus;  $i++ )
		{	$tmp_d = $minday + $i;
			
			$date_array[] = Array( Date( "Y-m-d" , mktime( 0,0,0, $tmp_m , $tmp_d , $tmp_y ) ) , Date( "w" , mktime( 0,0,0, $tmp_m , $tmp_d , $tmp_y ) ) );
			
		}
		
		# 次の出勤登録日を検索(休日登録は除く)
		/*
		$clm = "min(sche_date) as sday , girl_id , st_h,st_m,ed_h,ed_m,other_shop";
		#$where = "girl_id in (".implode( "," , $this->girl_list ).")";
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  sche_date >  ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
		$where .= "  AND  sche_date <= ".$maxdate;
		#$where .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $this_week[ 6 ][ 0 ] );
		$where .= "  AND  off_flag = 0"."  AND  EFFECTIVE_FLAG = 1";
		$rtn = $mysql->select( $clm , "ScheduleRegist" , $where , "GROUP BY girl_id" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$next_ok[] = $data[ 'girl_id' ];
			$next_data[ $data[ 'girl_id' ] ][ $data[ 'sday' ] ] = Array( $data[ 'st_h' ],$data[ 'st_m' ],$data[ 'ed_h' ],$data[ 'ed_m' ],$data[ 'other_shop' ] );
		}
		*/
		$where_next = Array();
		$clm = "min(sche_date) as sday , girl_id";
		#$where = "girl_id in (".implode( "," , $this->girl_list ).")";
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  sche_date >  ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
		$where .= "  AND  sche_date <= ".$maxdate;
		#$where .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $this_week[ 6 ][ 0 ] );
		$where .= "  AND  off_flag = 0"."  AND  EFFECTIVE_FLAG = 1";
		$rtn = $mysql->select( $clm , "ScheduleRegist" , $where , "GROUP BY girl_id" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$next_date = Str_replace( "-" , "" , $data[ 'sday' ] );
			
			$where_next[] = "(girl_id = ".$data[ 'girl_id' ]."  AND  sche_date = ".$next_date.")";
			
		}
		
		$dev_str = "";
		if ( Count( $where_next ) > 0 )
		{	
			$where = "shop_id = ".$this->shop_id;
			$where .= "  AND  off_flag = 0"."  AND  EFFECTIVE_FLAG = 1";
			
			$where_next_li = Array();
			if ( Count( $where_next ) > 40 )
			{	
				$where_next_tmp = Array();
				foreach ( $where_next as $one_wn )
				{	$where_next_tmp[] = $one_wn;
					if ( Count( $where_next_tmp ) > 20  ||  $one_wn === end( $where_next ) )
					{	
						$where_next_li[] = "  AND  (".implode( " OR " , $where_next_tmp ).")";
						
						unset( $where_next_tmp );
						$where_next_tmp = Array();
					}
					
				}
			} else
			{	
				$where_next_li[] = "  AND  (".implode( " OR " , $where_next ).")";
			}
			
			#$where .= "  AND  (".implode( " OR " , $where_next ).")";
			$dev_str .= "\nnext_sche\n";
			$time_start = microtime(true);
			
			foreach ( $where_next_li as $one_wn )
			{	
				$dev_str .= $one_wn."\n";
				
				$rtn = $mysql->select( "*" , "ScheduleRegist" , $where.$one_wn );
				while ( $data = mysqli_fetch_assoc( $rtn ) )
				{	$next_ok[] = $data[ 'girl_id' ];
					$next_data[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = Array( $data[ 'st_h' ],$data[ 'st_m' ],$data[ 'ed_h' ],$data[ 'ed_m' ],$data[ 'other_shop' ] );
				}
				
			}
			
			$time_end = microtime(true);
			$time_spend = $time_end - $time_start;
			$dev_str .= "\n".$time_spend."\n";
			
		}
		
		# 出勤NG日を検索。
		$ng_list = Array();
		$clm = "sche_date , girl_id";
		$where = "shop_id = ".$this->shop_id;
#		$where .= "  AND  sche_date > '".$this_week[ 0 ][ 0 ]."'";
		$where .= "  AND  sche_date >  ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
		$where .= "  AND  sche_date <= ".$maxdate;
		#$where .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $this_week[ 6 ][ 0 ] );
		$where .= "  AND  off_flag = 1"."  AND  EFFECTIVE_FLAG = 1";
		$rtn = $mysql->select( $clm , "ScheduleRegist" , $where );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$ng_list[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = "yes";
			
		}
		
		
		$forNextTime = Array();
		
		if ( Count( $next_ok ) > 0 )
		{	$where = "shop_id = ".$this->shop_id;
			$where .= "  AND  sche_date >  ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
			$where .= "  AND  sche_date <= ".$maxdate;
			#$where .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $this_week[ 6 ][ 0 ] );
#			$where .= "  AND  sche_date > '".$this_week[ 0 ][ 0 ]."'";
#			$where .= "  AND  sche_date <= '".$this_week[ 6 ][ 0 ]."'";
			$where .= "  AND  off_flag = 0"."  AND  EFFECTIVE_FLAG = 1";
		#	$where .= "  AND  girl_id in (".implode( "," , $next_ok ).")";
	#		$rtn = $mysql->select( "*" , "ScheduleRegist" , $where );
	#		while ( $data = mysqli_fetch_assoc( $rtn ) )
	#		{
	#			if ( in_array( $data[ 'girl_id' ] , $next_ok ) )
	#			{
	#				$forNextTime[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = $data;
	#			}
	#		}
		}
		
		# 一人一人確認
		foreach ( $this->girl_list as $oneid )
		{	$breakers = "";
			
			#foreach ( $this_week as $oneday )
			foreach ( $date_array as $oneday )
			{	if ( isset( $next_data[ $oneid ][ $oneday[ 0 ] ] ) )
				{	
			#		$next_sche_time_data = Array();
			#		$next_sche_time_data[ 0 ] = $forNextTime[ $oneid ][ $oneday[ 0 ] ][ 'st_h' ];
			#		$next_sche_time_data[ 1 ] = $forNextTime[ $oneid ][ $oneday[ 0 ] ][ 'st_m' ];
			#		$next_sche_time_data[ 2 ] = $forNextTime[ $oneid ][ $oneday[ 0 ] ][ 'ed_h' ];
			#		$next_sche_time_data[ 3 ] = $forNextTime[ $oneid ][ $oneday[ 0 ] ][ 'ed_m' ];
			#		$next_sche_time_data[ 4 ] = $forNextTime[ $oneid ][ $oneday[ 0 ] ][ 'other_shop' ];
			#		$this->girl_data[ $oneid ][ 'next_sche' ] = Array( $oneday[ 0 ] , $next_sche_time_data );
					$this->girl_data[ $oneid ][ 'next_sche' ] = Array( $oneday[ 0 ] , $next_data[ $oneid ][ $oneday[ 0 ] ] );
					
					$breakers = "1";
				} else if ( isset( $tmp_fixed[ $oneid ][ $oneday[ 1 ] ] )  &&  !isset( $ng_list[ $oneid ][ $oneday[ 0 ] ] ) )
				{	$this->girl_data[ $oneid ][ 'next_sche' ] = Array( $oneday[ 0 ] , $tmp_fixed[ $oneid ][ $oneday[ 1 ] ] );
					$breakers = "1";
				}
				
				if ( $breakers == "1" )
				{		break 1;
				}
			}
			
		}
		
	}


	function getNextFullScheduleChoice( $this_week , $choice = Array() )
	{	global $mysql;
		
		if ( Count( $choice ) == 0 )
		{	$choice = $this->girl_list;
		}
		
		if ( Count( $choice ) > 0 )
		{
			$dev_str = "";
			
			$next_ok = Array();
			$max_plus = 15;
			
			$tmp_fixed = Array();
			
			# 固定シフトを確認
			$where = "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1";
			$where .= "  AND  girl_id in (".implode( "," , $choice ).")";
			$rtn = $mysql->select( "girl_id , weekday , st_h,st_m,ed_h,ed_m" , "ScheduleFixed" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	if ( $data[ 'weekday' ] != "9" )
				{	$tmp_fixed[ $data[ 'girl_id' ] ][ $data[ 'weekday' ] ] = Array( $data[ 'st_h' ],$data[ 'st_m' ],$data[ 'ed_h' ],$data[ 'ed_m' ] );
				}
			}
			
			
			$tmp_y = (int)SubStr( $this_week[ 0 ][ 0 ] , 0 , 4 );
			$tmp_m = (int)SubStr( $this_week[ 0 ][ 0 ] , 5 , 2 );
			$minday = (int)SubStr( $this_week[ 0 ][ 0 ] , 8 , 2 );
			$maxdate = Date( "Ymd" , mktime( 0,0,0, $tmp_m , ($minday+$max_plus) , $tmp_y ) );
			
			$date_array = Array();
			for ( $i = 1;  $i < 7;  $i++ )
			{	$date_array[] = $this_week[ $i ];
			}
			for ( $i = 7;  $i <= $max_plus;  $i++ )
			{	$tmp_d = $minday + $i;
				
				$date_array[] = Array( Date( "Y-m-d" , mktime( 0,0,0, $tmp_m , $tmp_d , $tmp_y ) ) , Date( "w" , mktime( 0,0,0, $tmp_m , $tmp_d , $tmp_y ) ) );
				
			}
			
			# 次の出勤登録日を検索(休日登録は除く)
			$where_next = Array();
			$clm = "min(sche_date) as sday , girl_id";
			$where = "shop_id = ".$this->shop_id;
			$where .= "  AND  girl_id in (".implode( "," , $choice ).")";
			$where .= "  AND  sche_date >  ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
			$where .= "  AND  sche_date <= ".$maxdate;
			$where .= "  AND  off_flag = 0"."  AND  EFFECTIVE_FLAG = 1";
			$rtn = $mysql->select( $clm , "ScheduleRegist" , $where , "GROUP BY girl_id" );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$next_date = Str_replace( "-" , "" , $data[ 'sday' ] );
				
				$where_next[] = "(girl_id = ".$data[ 'girl_id' ]."  AND  sche_date = ".$next_date.")";
				
			}
			
			if ( Count( $where_next ) > 0 )
			{	
				$where = "shop_id = ".$this->shop_id;
				$where .= "  AND  off_flag = 0"."  AND  EFFECTIVE_FLAG = 1";
				
				$where_next_li = Array();
				if ( Count( $where_next ) > 40 )
				{	
					$where_next_tmp = Array();
					foreach ( $where_next as $one_wn )
					{	$where_next_tmp[] = $one_wn;
						if ( Count( $where_next_tmp ) > 20  ||  $one_wn === end( $where_next ) )
						{	
							$where_next_li[] = "  AND  (".implode( " OR " , $where_next_tmp ).")";
							
							unset( $where_next_tmp );
							$where_next_tmp = Array();
						}
						
					}
				} else
				{	
					$where_next_li[] = "  AND  (".implode( " OR " , $where_next ).")";
				}
				
				#$where .= "  AND  (".implode( " OR " , $where_next ).")";
				$dev_str .= "\nnext_sche\n";
				$time_start = microtime(true);
				
				foreach ( $where_next_li as $one_wn )
				{	
					$dev_str .= $one_wn."\n";
					
					$rtn = $mysql->select( "*" , "ScheduleRegist" , $where.$one_wn );
					while ( $data = mysqli_fetch_assoc( $rtn ) )
					{	$next_ok[] = $data[ 'girl_id' ];
						$next_data[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = Array( $data[ 'st_h' ],$data[ 'st_m' ],$data[ 'ed_h' ],$data[ 'ed_m' ],$data[ 'other_shop' ] );
					}
					
				}
				
				$time_end = microtime(true);
				$time_spend = $time_end - $time_start;
				$dev_str .= "\n".$time_spend."\n";
				
			}
			
		#	echo "<!-- \n".$dev_str."\n -->\n";
			
			# 出勤NG日を検索。
			$ng_list = Array();
			$clm = "sche_date , girl_id";
			$where = "shop_id = ".$this->shop_id;
			$where .= "  AND  sche_date >  ".Str_Replace( "-" , "" , $this_week[ 0 ][ 0 ] );
			$where .= "  AND  sche_date <= ".$maxdate;
			$where .= "  AND  off_flag = 1"."  AND  EFFECTIVE_FLAG = 1";
			$rtn = $mysql->select( $clm , "ScheduleRegist" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$ng_list[ $data[ 'girl_id' ] ][ $data[ 'sche_date' ] ] = "yes";
				
			}
			
			# 一人一人確認
			foreach ( $this->girl_list as $oneid )
			{	$breakers = "";
				
				#foreach ( $this_week as $oneday )
				foreach ( $date_array as $oneday )
				{	if ( isset( $next_data[ $oneid ][ $oneday[ 0 ] ] ) )
					{	
						$this->girl_data[ $oneid ][ 'next_sche' ] = Array( $oneday[ 0 ] , $next_data[ $oneid ][ $oneday[ 0 ] ] );
						
						$breakers = "1";
					} else if ( isset( $tmp_fixed[ $oneid ][ $oneday[ 1 ] ] )  &&  !isset( $ng_list[ $oneid ][ $oneday[ 0 ] ] ) )
					{	$this->girl_data[ $oneid ][ 'next_sche' ] = Array( $oneday[ 0 ] , $tmp_fixed[ $oneid ][ $oneday[ 1 ] ] );
						$breakers = "1";
					}
					
					if ( $breakers == "1" )
					{		break 1;
					}
				}
				
			}
			
		}
		
	}


	function choiceLiveScheOn( $cnt , $today = "" )
	{	global $shop_data;
		
		$now = explode( "_" , Date( "H_i" ) );
		
		$top_list = Array();
		
		foreach ( $this->sche_on as $gid )
		{	$focus = $this->schedule[ $gid ];
			
			if ( $shop_data[ 'time_c' ] == 0  ||  $shop_data[ 'time_c' ] == 24 )
			{	# 単純に考える
				#if ( $focus[ 'st_h' ] == 77  ||  $focus[ 'st_h' ] <= $now[ 0 ]  ||  $now[ 0 ] < 9 )
				#{	# 日の出から出勤 or 今より前から出勤
					if ( $focus[ 'ed_h' ] == 88  ||  $focus[ 'ed_h' ] == 0  ||  (int)$focus[ 'ed_h' ] >= $now[ 0 ] )
					{	# LASTまで出勤 or 今より後まで出勤
						$top_list[] = $gid;
						
						if ( Count( $top_list ) == $cnt )
						{		break 1;
						}
					}
				#}
			}
		}
		
			return $top_list;
		
		
	}


	function getAllGirlOrder()
	{	
		$oncast = Array();
		$nocast = Array();
		
		foreach ( $this->girl_order as $one_id )
		{	if ( isset( $this->sche_on[ $one_id ] ) )
			{	$oncast[] = $one_id;
			} else
			{	$nocast[] = $one_id;
			}
		}
		
		$rtn_ary = Array();
		foreach ( $nocast as $oneid )
		{	$oncast[] = $oneid;
		}
		
		#	return Array_merge( $oncast , $nocast );
			return $oncast;
		
		
	}

		# fullデータ必要なキャスト
	function addFullFromPhotokey( $pk_list = Array() )
	{	global $mysql;
		
		if ( Count( $pk_list ) > 0 )
		{	
			if ( Count( $pk_list ) == 1 )
			{	$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , "photo_key = '".implode( "','" , $pk_list )."'" );
			} else
			{	$rtn = $mysql->select( "girl_id" , "GirlDataBasic" , "photo_key in ('".implode( "','" , $pk_list )."')" );
			}
			
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	if ( !in_array( $data[ 'girl_id' ] , $this->girl_fli ) )
				{	$this->girl_fli[] = $data[ 'girl_id' ];
				}
				
				if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
				{	$this->girl_list[] = $data[ 'girl_id' ];
				}
			}
		}
		
	}

	function addFullFromAllId()
	{	
		#$this->girl_fli = $this->girl_list;
		if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
		{	#var_dump($this->girl_list);
		}
		foreach ( $this->girl_list as $oneid )
		{	if ( $oneid != "" )
			{	$this->girl_fli[] = $oneid;
			}
		}
		
	}

	function addFullFromIdLi( $idli )
	{	
		#$this->girl_fli = $this->girl_list;
		foreach ( $idli as $oneid )
		{	if ( $oneid != "" )
			{	$this->girl_fli[] = $oneid;
			}
		}
		
	}

	function girlMovieCodeMake( $idli , $pl = Array() )
	{	global $shop_data;
		
		foreach ( $idli as $girl_id )
		{	$flg = $this->girl_data[ $girl_id ][ 'movie_open' ];
			
			$htmlCode = "";
			
			if ( $flg == "2" )
			{	
				$htmlCode = base64_decode( $this->girl_data[ $girl_id ][ 'movieman' ] );
				
			} else if ( $flg == "1" )
			{	
				# player情報default
				if ( !isset( $pl[ 'relation' ] ) )
				{	$pl[ 'relation' ] = "official";
				}
				if ( !isset( $pl[ 'course' ] ) )
				{	$pl[ 'course' ] = "1";
				}
				if ( !isset( $pl[ 'panel' ] ) )
				{	#$pl[ 'panel' ] = "2";
				}
				if ( !isset( $pl[ 'player' ] ) )
				{	#$pl[ 'player' ] = "2";
				}
				if ( !isset( $pl[ 'size' ] ) )
				{	$pl[ 'size' ] = "4";
				}
				if ( !isset( $pl[ 'volume' ] ) )
				{	#$pl[ 'volume' ] = "2";
				}
				#if ( !isset( $pl[ '' ] ) )
				#{	$pl[ '' ] = "";
				#}
				
				$htmlCode = "<script type=\"text/javascript\" src=\"http://api.fmovie.jp/js/movie_new/fmc.js\"></script>";
				$htmlCode .= "<script type=\"text/javascript\" src=\"";
					$htmlCode .= "http://api.fmovie.jp/js/movie_new/movie_new.php?type=js&fmovie_mid=".$this->girl_data[ $girl_id ][ 'movie_code' ];
					foreach ( $pl as $key => $val )
					{	$htmlCode .= "&".$key."=".$val;
					}
					$htmlCode .= "\"></script>";
				
				$htmlCode = "<iframe width='176' height='132' src='http://api.purelovers.com/official/movie/parts/?mode=pc_detail_2&shop_id=".$shop_data[ 'pl_sid' ]."&mci=".$this->girl_data[ $girl_id ][ 'movie_code' ]."&width=176&height=132&panel=2&volume=1&size=4'></iframe>";
				
				
			}
			
			if ( $htmlCode != "" )
			{	$this->girl_full[ $girl_id ][ 'movie' ] = $htmlCode;
			}
			
		}
	}

	function girlMovieLinkMake( $idli )
	{	global $shop_data;
		
		foreach ( $idli as $girl_id )
		{	
			if ( isset( $this->girl_data[ $girl_id ][ 'movie_open' ] )  &&  $this->girl_data[ $girl_id ][ 'movie_open' ] == "1" )
			{	
				#$this->girl_full[ $girl_id ][ 'movie_link' ] = "http://fmovie.jp/official-movie-".$this->girl_data[ $girl_id ][ 'movie_code' ].".html";
				$this->girl_full[ $girl_id ][ 'movie_link' ] = "http://www.purelovers.com/".$shop_data[ 'pl_area' ]."/shop/".$shop_data[ 'pl_sid' ]."/contents/movie/detail/".$this->girl_data[ $girl_id ][ 'movie_code' ].".html/?official=1";
				
				if ( $this->girl_data[ $girl_id ][ 'movie_sp' ] != "" )
				{	
					$spurl = "https://purelovers.com/shop/".$shop_data[ 'pl_sid' ]."/movie/".$this->girl_data[ $girl_id ][ 'movie_sp' ]."/?official=1";
					$this->girl_full[ $girl_id ][ 'movie_2022' ] = $spurl;
					
				}
				
			}
			
		}
		
	}

	function girlFullDataConvert( $convert_list = Array() )
	{	global $mysql;
		global $shop_data;
		
		$get_list = Array();
		
		foreach ( $this->girl_fli as $oneid )
		{	if ( isset( $this->girl_data[ $oneid ] ) )
			{	$gdat = $this->girl_data[ $oneid ];
				
				# GirlTypeGroup
				if ( Count( $convert_list ) == 0  ||  in_array( "g_type_n" , $convert_list )  )
				{	for ( $i = 1;  $i <= 4;  $i++ )
					{	
						if ( isset( $gdat[ 'g_type'.$i ] ) )
						{	if ( (int)$gdat[ 'g_type'.$i ] != 0  &&  ( !isset( $get_list[ 'TypeGroup' ] )  || !in_array( $gdat[ 'g_type'.$i ] , $get_list[ 'TypeGroup' ] ) ) )
							{	$get_list[ 'TypeGroup' ][] = $gdat[ 'g_type'.$i ];
							}
							#echo "{ ".$oneid." }<br />";
							
							
						}
					}
				}
				
				# GirlGaugeName
			#	if ( Count( $convert_list ) == 0  ||  in_array( "GaugeName" , $convert_list )  )
			#	{	for ( $i = 1;  $i <= 5;  $i++ )
			#		{
			#			if ( isset( $gdat[ 'gauge_n'.$i ] ) )
			#			{	if ( (int)$gdat[ 'gauge_n'.$i ] != 0  &&  ( !isset( $get_list[ 'GaugeName' ] )  || !in_array( $gdat[ 'gauge_n'.$i ] , $get_list[ 'GaugeName' ] ) ) )
			#				{	$get_list[ 'GaugeName' ][] = $gdat[ 'gauge_n'.$i ];
			#				}
			#			}
			#		}
			#	}
				
				# GirlCharaGroup
				if ( Count( $convert_list ) == 0  ||  in_array( "CharaGroup" , $convert_list )  )
				{	if ( isset( $gdat[ 'chara_type' ] ) )
					{	if ( (int)$gdat[ 'chara_type' ] != 0  &&  ( !isset( $get_list[ 'CharaGroup' ] )  || !in_array( $gdat[ 'chara_type' ] , $get_list[ 'CharaGroup' ] ) ) )
						{	$get_list[ 'CharaGroup' ][] = $gdat[ 'chara_type' ];
						}
					}
				}
				
				# GirlDataPhoto
				if ( Count( $convert_list ) == 0  ||  in_array( "DataPhoto" , $convert_list )  )
				{	if ( $gdat[ 'girl_id' ] != "" )
					{	$get_list[ 'DataPhoto' ][] = $gdat[ 'girl_id' ];
					}
				}
				
				# GirlSurveyAnswer
				if ( Count( $convert_list ) == 0  ||  in_array( "SurveyAnswer" , $convert_list )  &&  $gdat[ 'girl_id' ] != "" )
				{	if ( $gdat[ 'girl_id' ] != "" )
					{	$get_list[ 'SurveyAnser' ][] = $gdat[ 'girl_id' ];
					}
				}
				
				
				# GirlTypeIcon
				if ( Count( $convert_list ) == 0  ||  in_array( "TypeIcon" , $convert_list )  )
				{	if ( isset( $gdat[ 'girl_id' ] ) )
					{	$get_list[ 'TypeIcon' ][] = $gdat[ 'girl_id' ];
					}
				}
				
				# GirlTypeIcon
				if ( Count( $convert_list ) == 0  ||  in_array( "TypeIconV2" , $convert_list )  )
				{	if ( isset( $gdat[ 'girl_id' ] ) )
					{	$get_list[ 'TypeIconV2' ][] = $gdat[ 'girl_id' ];
					}
				}
				
				
				
				
			}
			
		}
		
		if ( isset( $get_list[ 'TypeGroup' ] ) )
		{	$this->getTypeGroup( $get_list[ 'TypeGroup' ] );
		}
		
		#if ( isset( $get_list[ 'GaugeName' ] ) )
		#{	$this->getGaugeName( $get_list[ 'GaugeName' ] );
		#}
		
		if ( isset( $get_list[ 'CharaGroup' ] ) )
		{	$this->getCharaGroup( $get_list[ 'CharaGroup' ] );
		}
		
		if ( isset( $get_list[ 'DataPhoto' ] ) )
		{	$this->getDataPhoto( $get_list[ 'DataPhoto' ] );
		}
		
		if ( isset( $get_list[ 'SurveyAnser' ] ) )
		{	$this->getSurveyAnser( $get_list[ 'SurveyAnser' ] );
		}
		
		if ( isset( $get_list[ 'TypeIcon' ] ) )
		{	$this->getTypeIcon( $get_list[ 'TypeIcon' ] );
		}
		
		#test
		#if ( in_array( "TypeIconV2" , $convert_list )  )
		if ( isset( $get_list[ 'TypeIconV2' ] ) )
		{	$this->getTypeIconV2( $get_list[ 'TypeIconV2' ] );
		}
	}


	function getTypeIcon( $glist )
	{	global $mysql;
		
		$icode = Array();
		$iname = Array();
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  girl_id in (".implode( "," , $glist ).")";
		$where .= "  AND  ivalue = 1";
		$where .= "";
		
		
#		$rtn = $mysql->select( "*" , "GirlTypeIcon" , $where );
#		while ( $data = mysqli_fetch_assoc( $rtn ) )
#		{
#	#		if ( in_array( $data[ 'girl_id' ] , $glist ) )
#	#		{
#				if ( !isset($this->girl_data[ $data[ 'girl_id' ] ][ 'icon' ])  ||  !in_array( $data[ 'icode' ] , $this->girl_data[ $data[ 'girl_id' ] ][ 'icon' ] ) )
#				{	# 2週してもいいように
#					$this->girl_data[ $data[ 'girl_id' ] ][ 'icon' ][] = $data[ 'icode' ];
#					
#					if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
#					{	#echo "<hr />\n";
#						#var_dump( $this->girl_data[ $data[ 'girl_id' ] ][ 'icon' ] );
#					}
#				
#				}
#				if ( !in_array( $data[ 'icode' ] , $icode ) )
#				{	$icode[] = $data[ 'icode' ];
#				}
#	#		}
#		}
		
#		if ( Count( $icode ) > 0  &&  Count( $this->icon_list ) == 0 )
		#if ( Count( $this->icon_list ) == 0 )
		#{
			$rtn = $mysql->select( "*" , "ShopIconName" ,  "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1" , " ORDER BY order_number ASC" );
		#{	$rtn = $mysql->select( "*" , "ShopIconName" ,  "shop_id = ".$this->shop_id."  AND  icode in (".implode( "," , $icode ).")" , " ORDER BY order_number ASC" );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	#if ( !in_array( $data[ 'iname' ] , $this->icon_name ) )
				if ( !isset( $this->icon_name[ $data[ 'icode' ] ] ) )
				{	#$iname[ $data[ 'icode' ] ] = $data[ 'iname' ];
					$this->icon_name[ $data[ 'icode' ] ] = $data[ 'iname' ];
					
					if ( !in_array( $data[ 'icode' ] , $this->icon_list ) )
					{	$this->icon_list[] = $data[ 'icode' ];
					}
				}
			}
		#}
		
		#$this->icon_name = $iname;
		
	}


	function getTypeIconV2( $glist )
	{	global $mysql;
		
		$icode = Array();
		$iname = Array();
		
		$where = "GirlTypeIcon.girl_id = GirlDataBasic.girl_id";
		$where .= "  AND  GirlDataBasic.open_flag = 1";
		$where .= "  AND  GirlDataBasic.shop_id = ".$this->shop_id;
		#$where .= "  AND  girl_id in (".implode( "," , $glist ).")";
		$where .= "  AND  GirlTypeIcon.ivalue = 1";
		$where .= "  AND  GirlTypeIcon.EFFECTIVE_FLAG = 1";
		
		$clm = "GirlTypeIcon.girl_id as girl_id";
		$clm .= ",GirlTypeIcon.icode as icode";
		$clm .= ",GirlTypeIcon.ivalue as ivalue";
	#	$clm .= ",GirlTypeIcon. as ";
	#	$clm .= ",GirlTypeIcon. as ";
		
#		$rtn = $mysql->select( $clm , "GirlTypeIcon,GirlDataBasic" , $where );
#		while ( $data = mysqli_fetch_assoc( $rtn ) )
#		{
#	#		if ( in_array( $data[ 'girl_id' ] , $glist ) )
#	#		{
#				if ( !isset($this->girl_data[ $data[ 'girl_id' ] ][ 'icon' ])  ||  !in_array( $data[ 'icode' ] , $this->girl_data[ $data[ 'girl_id' ] ][ 'icon' ] ) )
#				{	# 2週してもいいように
#					$this->girl_data[ $data[ 'girl_id' ] ][ 'icon' ][] = $data[ 'icode' ];
#					
#					if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
#					{	#echo "<hr />\n";
#						#var_dump( $this->girl_data[ $data[ 'girl_id' ] ][ 'icon' ] );
#					}
#				
#				}
#				if ( !in_array( $data[ 'icode' ] , $icode ) )
#				{	$icode[] = $data[ 'icode' ];
#				}
#	#		}
#		}
		
		#if ( Count( $icode ) > 0  &&  Count( $this->icon_list ) == 0 )
		#if ( Count( $this->icon_list ) == 0 )
		#{	
			$rtn = $mysql->select( "*" , "ShopIconName" ,  "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1" , " ORDER BY order_number ASC" );
		#{	$rtn = $mysql->select( "*" , "ShopIconName" ,  "shop_id = ".$this->shop_id."  AND  icode in (".implode( "," , $icode ).")" , " ORDER BY order_number ASC" );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	#if ( !in_array( $data[ 'iname' ] , $this->icon_name ) )
				if ( !isset( $this->icon_name[ $data[ 'icode' ] ] ) )
				{	#$iname[ $data[ 'icode' ] ] = $data[ 'iname' ];
					$this->icon_name[ $data[ 'icode' ] ] = $data[ 'iname' ];
					
					if ( !in_array( $data[ 'icode' ] , $this->icon_list ) )
					{	$this->icon_list[] = $data[ 'icode' ];
					}
				}
			}
		#}
		
		#$this->icon_name = $iname;
		
	}



	function getSurveyAnser( $glist )
	{	global $mysql;
		
		if ( Count( $glist ) > 0 )
		{	$clist = Array();
			
			$s_title = Array();
			$s_order = Array();
			$clm = "survey_id,survey_title,order_number";
			$where = "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1";
			$rtn = $mysql->select( "*" , "GirlSurveyTitle" , $where , " ORDER BY order_number ASC" );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$s_title[ $data[ 'survey_id' ] ] = $data[ 'order_number' ];
				$s_order[ $data[ 'survey_id' ] ] = $data[ 'survey_title' ];
			}
			
			if ( Count( $s_title ) > 0 )
			{	
				$tmp_dat = Array();
				
				$clm = "girl_id,survey_id,survey_answer";
				$where = "girl_id in (".implode( "," , $glist ).") AND EFFECTIVE_FLAG = 1";
				$rtn = $mysql->select( $clm , "GirlSurveyAnswer" , $where );
				while ( $data = mysqli_fetch_assoc( $rtn ) )
				{	
					$tmp_dat[ $data[ 'girl_id' ] ][ $data[ 'survey_id' ] ] = $data[ 'survey_answer' ];
					
				#	$this->girl_full[ $data[ 'girl_id' ] ][ 'survey_i' ][ $data[ 'survey_id' ] ] = $data[ 'survey_answer' ];
					
					if ( isset( $s_title[ $data[ 'survey_id' ] ] )  &&  !isset( $this->girl_full[ $data[ 'girl_id' ] ][ 'survey_q' ][ $data[ 'survey_id' ] ] ) )
					{	$this->girl_full[ $data[ 'girl_id' ] ][ 'survey_o' ][ $s_title[ $data[ 'survey_id' ] ] ] = $data[ 'survey_answer' ];
						$this->girl_full[ $data[ 'girl_id' ] ][ 'survey_p' ][ $s_title[ $data[ 'survey_id' ] ] ] = $data[ 'survey_id' ];
						$this->girl_full[ $data[ 'girl_id' ] ][ 'survey_q' ][ $data[ 'survey_id' ] ] = $s_order[ $data[ 'survey_id' ] ];
					}
				}
				
				if ( Count( $tmp_dat ) > 0 )
				{	foreach ( $tmp_dat as $tgid => $tmplist )
					{	foreach ( $s_order as $tsid => $ttl )
						{	if ( isset( $tmp_dat[ $tgid ][ $tsid ] ) )
							{	$this->girl_full[ $tgid ][ 'survey_i' ][ $tsid ] = $tmp_dat[ $tgid ][ $tsid ];
							}
						}
					}
				}
				
			}
		}
		
	}

	function getDataPhoto( $glist )
	{	global $mysql;
		global $shop_data;
		
		if ( Count( $glist ) > 0 )
		{	$clist = Array();
			
			$rtn = $mysql->select( "*" , "GirlDataPhoto" , "girl_id in (".implode( "," , $glist ).")" );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$tmp_ary = Array();
				for ( $i = 1;  $i <= $shop_data[ 'photo_cnt' ];  $i++ )
				{	if ( $data[ 'photo'.$i ] != "" )
					{	$tmp_ary[] = $data[ 'photo'.$i ];
					}
				}
				
				if ( Count( $tmp_ary ) > 0 )
				{	$this->girl_full[ $data[ 'girl_id' ] ][ 'photo' ] = $tmp_ary;
				}
				
				unset( $tmp_ary );
			}
			
			foreach ( $glist as $gid )
			{	if ( isset( $this->girl_data[ $gid ][ 'photo_ary' ] ) )
				{	$this->girl_full[ $gid ][ 'photo' ] = $this->girl_data[ $gid ][ 'photo_ary' ];
				}
			}
			
		}
		
	}


	function getCharaGroup( $glist )
	{	global $mysql;
		global $shop_data;
		
		if ( Count( $glist ) > 0 )
		{	$clist = Array();
			
			$where = "group_id = ".$shop_data[ 'group_id' ]."  AND  order_number in (".implode( "," , $glist ).")";
			$rtn = $mysql->select( "order_number,chara_name" , "GirlCharaGroup" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$clist[ $data[ 'order_number' ] ] = $data[ 'chara_name' ];
			}
			
			foreach ( $this->girl_fli as $oneid )
			{	if ( (int)$this->girl_data[ $oneid ][ 'chara_type' ] != 0  &&  isset( $clist[ $this->girl_data[ $oneid ][ 'chara_type' ] ] ) )
				{	$this->girl_full[ $oneid ][ 'chara_type' ] = $clist[ $this->girl_data[ $oneid ][ 'chara_type' ] ];
				} else
				{	$this->girl_full[ $oneid ][ 'chara_type' ] = "";
				}
			}
			
		}
		
	}

	function getGaugeName( $glist )
	{	global $mysql;
		
		if ( Count( $glist ) > 0 )
		{	$clist = Array();
			
			#$where = "shop_id = ".$this->shop_id."  AND  order_number in (".implode( "," , $glist ).")";
			#$rtn = $mysql->select( "order_number,gauge_name" , "GirlGaugeName" , $where );
			#while ( $data = mysqli_fetch_assoc( $rtn ) )
			#{	$clist[ $data[ 'order_number' ] ] = $data[ 'gauge_name' ];
			#}
			
			#foreach ( $this->girl_fli as $oneid )
			#{	for ( $i = 1;  $i <= 5;  $i++ )
			#	{	if ( (int)$this->girl_data[ $oneid ][ 'gauge_n'.$i ] != 0  &&  isset( $clist[ $this->girl_data[ $oneid ][ 'gauge_n'.$i ] ] ) )
			#		{	$this->girl_full[ $oneid ][ 'gauge_n'.$i ] = $clist[ $this->girl_data[ $oneid ][ 'gauge_n'.$i ] ];
			#		} else
			#		{	$this->girl_full[ $oneid ][ 'gauge_n'.$i ] = "";
			#		}
			#	}
			#}
			
		}
		
	}

	function getTypeGroup( $glist )
	{	global $mysql;
		global $shop_data;
		if ( Count( $glist ) > 0 )
		{	$clist = Array();
			
			$where = "group_id = ".$shop_data[ 'group_id' ]."  AND  order_number in (".implode( "," , $glist ).")";
			$rtn = $mysql->select( "order_number,gtype_name" , "GirlTypeGroup" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$clist[ $data[ 'order_number' ] ] = $data[ 'gtype_name' ];
			}
			
			foreach ( $this->girl_fli as $oneid )
			{	for ( $i = 1;  $i <= 4;  $i++ )
				{	if ( (int)$this->girl_data[ $oneid ][ 'g_type'.$i ] != 0  &&  isset( $clist[ $this->girl_data[ $oneid ][ 'g_type'.$i ] ] ) )
					{	$this->girl_full[ $oneid ][ 'g_type'.$i ] = $clist[ $this->girl_data[ $oneid ][ 'g_type'.$i ] ];
					} else
					{	$this->girl_full[ $oneid ][ 'g_type'.$i ] = "";
					}
				}
			}
			
		}
		
	}

	function getGirlPlayInfo( $gidli = Array() )
	{	global $mysql;
		
		
		if ( Count( $gidli ) > 0 )
		{	$gpi = Array();
			
			$where = "EFFECTIVE_FLAG = 1";
			$where .= "  AND  shop_id = ".$this->shop_id;
			
			$ext = " ORDER BY so ASC";
			
			$rtn = $mysql->select( "*" , "ShopPlayInfo" , $where , $ext );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$gpi[ $data[ 'option_flag' ] ][ $data[ 'play_code' ] ][ $data[ 'order_number' ] ] = $data;
			}
			
			$clm = "girl_id,play_code,course_id,option_flag,order_number,EFFECTIVE_FLAG";
			$where = "girl_id in (".implode( "," , $gidli ).")  AND  EFFECTIVE_FLAG = 1";
			$rtn = $mysql->select( $clm , "GirlPlayInfo" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	
				if ( isset( $gpi[ $data[ 'option_flag' ] ][ $data[ 'play_code' ] ][ $data[ 'order_number' ] ] ) )
				{
					$this->girl_data[ $data[ 'girl_id' ] ][ 'gpi' ][ $data[ 'option_flag' ] ][ $data[ 'play_code' ] ][ $data[ 'order_number' ] ] = $data[ 'EFFECTIVE_FLAG' ];
					$this->girl_data[ $data[ 'girl_id' ] ][ 'gpn' ][ $data[ 'option_flag' ] ][ $data[ 'play_code' ] ][ $data[ 'order_number' ] ] = $gpi[ $data[ 'option_flag' ] ][ $data[ 'play_code' ] ][ $data[ 'order_number' ] ];
				}
			}
			
		}
		
	}

	# profileページ用
	function getWeekScheduleOne( $gid , $week )
	{	global $mysql;
		
		$dtd = 20100101;
		$dtt = 0;
		$ludt = "2010-01-01 00:00:00";
		$max_plus = 15;
		
		$tmp_y = (int)SubStr( $week[ 0 ][ 0 ] , 0 , 4 );
		$tmp_m = (int)SubStr( $week[ 0 ][ 0 ] , 5 , 2 );
#		$tmp_d = (int)SubStr( $week[ 0 ][ 0 ] , 8 , 2 );
		$minday = (int)SubStr( $week[ 0 ][ 0 ] , 8 , 2 );
		$maxdate = Date( "Ymd" , mktime( 0,0,0, $tmp_m , ($minday+$max_plus) , $tmp_y ) );
		
		$fixed = Array();
		$rtn = $mysql->select( "*" , "ScheduleFixed" , "shop_id = ".$this->shop_id."  AND  girl_id = ".$gid."  AND  EFFECTIVE_FLAG = 1" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	foreach ( $week as $oneday )
			{	if ( $oneday[ 1 ] == $data[ 'weekday' ] )
				{	$fixed[ $oneday[ 0 ] ] = $data;
						break 1;
				}
			}
			$dtd = (int)Str_Replace( "-" , "" , SubStr( $data[ 'LAST_UPDATE_TIME' ] , 0 , 10 ) );
			$dtt = (int)Str_Replace( ":" , "" , SubStr( $data[ 'LAST_UPDATE_TIME' ] , 11 , 8 ) );
			$ludt = $data[ 'LAST_UPDATE_TIME' ];
		}
		
		$where = "girl_id = ".$gid."  AND  EFFECTIVE_FLAG = 1  AND  shop_id = ".$this->shop_id;
		$where .= "  AND  sche_date >= ".Str_Replace( "-" , "" , $week[ 0 ][ 0 ] );
		$where .= "  AND  sche_date <= ".$maxdate;
	#	$where .= "  AND  sche_date <= ".Str_Replace( "-" , "" , $week[ 6 ][ 0 ] );
		
if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.133.82.161" )
{	
		#echo "<!-- ".$where." -->\n";
}
		
		$regist = Array();
		$rtn = $mysql->select( "*" , "ScheduleRegist" , $where , " ORDER BY sche_date ASC" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$regist[ $data[ 'sche_date' ] ] = $data;
			
			$tmpdtd = (int)Str_Replace( "-" , "" , SubStr( $data[ 'LAST_UPDATE_TIME' ] , 0 , 10 ) );
			$tmpdtt = (int)Str_Replace( ":" , "" , SubStr( $data[ 'LAST_UPDATE_TIME' ] , 11 , 8 ) );
			if ( $tmpdtd > $dtd )
			{	$dtd = $tmpdtd;
				$dtt = $tmpdtt;
				$ludt = $data[ 'LAST_UPDATE_TIME' ];
			} else if ( $tmpdtd == $dtd  &&  $dtt < $tmpdtt )
			{	$dtd = $tmpdtd;
				$dtt = $tmpdtt;
				$ludt = $data[ 'LAST_UPDATE_TIME' ];
			}
			
			
		}
		
		$this->sche_uptime = $ludt;
		
		$result = Array();
		foreach ( $week as $oneday )
		{	if ( isset( $regist[ $oneday[ 0 ] ] ) )
			{	if ( $regist[ $oneday[ 0 ] ][ 'off_flag' ] != "1" )
				{	$result[ $oneday[ 0 ] ] = $regist[ $oneday[ 0 ] ];
				}
			} else if ( isset( $fixed[ $oneday[ 0 ] ] ) )
			{	$result[ $oneday[ 0 ] ] = $fixed[ $oneday[ 0 ] ];
			}
		}
		
		if ( Count( $result ) == 0 )
		{	foreach ( $regist as $sdate => $data )
			{	if ( $data[ 'off_flag' ] != "1" )
				{	$tmp_next = Array( $data[ 'st_h' ],$data[ 'st_m' ],$data[ 'ed_h' ],$data[ 'ed_m' ],$data[ 'other_shop' ] );
					
					$this->girl_data[ $gid ][ 'next_sche' ] = Array( $data[ 'sche_date' ] , $tmp_next );
					
						break 1;
				}
			}
		}
		
		return $result;
		
	}

	function getTelopInfo( $dev )
	{	global $mysql;
		
		$telop = "";
		$rtn = $mysql->select( "*" , "ShopTelop" , "shop_id = ".$this->shop_id."  AND  ".$dev."_flag = 1" );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$telop = $data[ 'telop_text' ];
		}
		
			return $telop;
	}

	function getEventInfo( $cnt = 1 , $order = "order_number ASC" , $event_disable = "0" )
	{	global $mysql;
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  ev_switch != 9";
		
		if ( $event_disable == "0" )
		{	$where .= "  AND  event_disable = 0";
		}
		
		$now_time = Date( "YmdHis" );
		$where_time = Array();
		$where_time[] = "(ev_switch = 1  AND  event_ppst <= ".$now_time." AND event_pped >  ".$now_time.")";
		$where_time[] = "(ev_switch = 3  AND  event_ppst <= ".$now_time.")";
		$where_time[] = "(ev_switch = 4  AND  event_pped >  ".$now_time.")";
		$where_time[] = "(ev_switch = 6)";
		
		$where .= "  AND  (".implode( "  OR  " , $where_time ).")";
		#$where .= "  AND  event_st <= '".Date( "Y-m-d" )."'";
		#$where .= "  AND  event_ed >= '".Date( "Y-m-d" )."'";
		
		$ext = " ORDER BY ".$order;
		if ( $cnt != 0 )
		{	$ext .= " LIMIT ".$cnt;
		}
		
		$event_info = Array();
		
		$rtn = $mysql->select( "*" , "EventInfo" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$data[ 'event_content' ] = nl2br( $data[ 'event_content' ] );
			$event_info[] = $data;
			
		}
		
		$this->event_data = $event_info;
		
	}

	function getFreeRankingAll( $list_only = "no" )
	{	global $mysql;
		
		$sf_rank = Array();
		
		$where = "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  order_number != 2";
		$ext = " ORDER BY order_number ASC";
		$rtn = $mysql->select( "*" , "ShopFreeRanking" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$sf_rank[ $data[ 'order_number' ] ] = $data;
			for ( $i = 1;  $i <= 10;  $i++ )
			{	if ( (int)$data[ 'ranking_'.$i ] > 0 )
				{	if ( $list_only != "list_only"  &&  !in_array( $data[ 'ranking_'.$i ] , $this->girl_list ) )
					{	$this->girl_list[] = $data[ 'ranking_'.$i ];
					}
				}
			}
		}
		
		$this->free_rank = $sf_rank;
		
		
	}


	# Allとの併用禁止。
	function getFreeRankingTop( $list_only = "no" )
	{	global $mysql;
		
		$sf_rank = Array();
		$topOrder = "";
		
		$where = "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  order_number > 2";
		$ext = " ORDER BY order_number ASC  LIMIT 1";
		$rtn = $mysql->select( "*" , "ShopFreeRanking" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$sf_rank[ $data[ 'order_number' ] ] = $data;
			$topOrder = $data[ 'order_number' ];
			for ( $i = 1;  $i <= 5;  $i++ )
			{	if ( (int)$data[ 'ranking_'.$i ] > 0 )
				{	if ( $list_only != "list_only"  &&  !in_array( $data[ 'ranking_'.$i ] , $this->girl_list ) )
					{	$this->girl_list[] = $data[ 'ranking_'.$i ];
					}
				}
			}
		}
		
		$this->free_rank = $sf_rank;
		
			return $topOrder;
		
	}

	function getGirlImpression( $gid = "all" , $limit = 5 , $offset = 0  )
	{	global $mysql;
		
		$where = "GirlImpression.girl_id = GirlDataBasic.girl_id";
		$where .= "  AND  GirlDataBasic.open_flag = 1";
		$where .= "  AND  GirlImpression.shop_id = ".$this->shop_id;
		$where .= "  AND  GirlImpression.process_flag = 2";
		if ( $gid != "all" )
		{	$where .= "  AND  GirlImpression.girl_id = ".$gid;
		}
		$where .= "  AND  GirlImpression.EFFECTIVE_FLAG = 1";
		
		$ext = " ORDER BY contribution_time DESC ";
		if ( $limit != 0 )
		{	$ext .= " LIMIT ";
			if ( (int)$offset > 0 )
			{	$ext .= $offset.",";
			}
			$ext .= $limit;
		}
		
		$clm_ary = Array();
		$clm_ary[] = "GirlImpression.girl_id as girl_id";
		$clm_ary[] = "GirlImpression.guest_name as guest_name";
		$clm_ary[] = "GirlImpression.impre_title as impre_title";
		$clm_ary[] = "GirlImpression.impre_content as impre_content";
		$clm_ary[] = "GirlImpression.impre_point as impre_point";
		$clm_ary[] = "GirlImpression.contribution_time as ctime";
		
		#	if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
		#	{	echo "SELECT ".implode( "," , $clm_ary )." FROM GirlImpression,GirlDataBasic WHERE";
		#		echo " ".$where.$ext;
		#		echo "<hr />\n";
		#		
		#	}
		$rtn = $mysql->select( implode( "," , $clm_ary ) , "GirlImpression,GirlDataBasic" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$this->impre[] = $data;
			
			if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
			{	$this->girl_list[] = $data[ 'girl_id' ];
			}
		#	if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
		#	{	var_dump( $data );
		#		echo "<hr />\n";
		#		
		#	}
		}
		
		
	}

	function getGirlImpreChoice( $gidli = Array() , $limit = 5 , $offset = 0  )
	{	global $mysql;
		
		if ( Count( $gidli ) > 0 )
		{
			$where = "GirlImpression.girl_id = GirlDataBasic.girl_id";
			$where .= "  AND  GirlDataBasic.open_flag = 1";
			$where .= "  AND  GirlImpression.shop_id = ".$this->shop_id;
			$where .= "  AND  GirlImpression.process_flag = 2";
			$where .= "  AND  GirlImpression.girl_id in (".implode( "," , $gidli ).")";
			$where .= "  AND  GirlImpression.EFFECTIVE_FLAG = 1";
			
			$ext = " ORDER BY contribution_time DESC ";
			if ( $limit != 0 )
			{	$ext .= " LIMIT ";
				if ( (int)$offset > 0 )
				{	$ext .= $offset.",";
				}
				$ext .= $limit;
			}
			
			$clm_ary = Array();
			$clm_ary[] = "GirlImpression.girl_id as girl_id";
			$clm_ary[] = "GirlImpression.guest_name as guest_name";
			$clm_ary[] = "GirlImpression.impre_title as impre_title";
			$clm_ary[] = "GirlImpression.impre_content as impre_content";
			$clm_ary[] = "GirlImpression.impre_point as impre_point";
			$clm_ary[] = "GirlImpression.contribution_time as ctime";
			
			#	if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
			#	{	echo "SELECT ".implode( "," , $clm_ary )." FROM GirlImpression,GirlDataBasic WHERE";
			#		echo " ".$where.$ext;
			#		echo "<hr />\n";
			#		
			#	}
			$rtn = $mysql->select( implode( "," , $clm_ary ) , "GirlImpression,GirlDataBasic" , $where , $ext );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$this->impre[] = $data;
				
				if ( !in_array( $data[ 'girl_id' ] , $this->girl_list ) )
				{	$this->girl_list[] = $data[ 'girl_id' ];
				}
			#	if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
			#	{	var_dump( $data );
			#		echo "<hr />\n";
			#		
			#	}
			}
		}
		
	}


	function getGICount( $gid = "all" )
	{	global $mysql;
		
		$where = "GirlImpression.girl_id = GirlDataBasic.girl_id";
		$where .= "  AND  GirlDataBasic.open_flag = 1";
		$where .= "  AND  GirlImpression.shop_id = ".$this->shop_id;
		$where .= "  AND  GirlImpression.process_flag = 2";
		if ( $gid != "all" )
		{	$where .= "  AND  GirlImpression.girl_id = ".$gid;
		}
		
#		$where = "shop_id = ".$this->shop_id;
#		$where .= "  AND  process_flag = 2";
#		if ( $gid != "all" )
#		{	$where .= "  AND  girl_id = ".$gid;
#		}
		
		$rtn = $mysql->select( "Count(GirlImpression.impre_id) as cnt" , "GirlImpression,GirlDataBasic" , $where );
		$data = mysqli_fetch_assoc( $rtn );
		$row = $data[ 'cnt' ];
		
			return $row;
	}


	function getGICntChoice( $gidli = Array() )
	{	global $mysql;
		
		$row = 0;
		
		if ( Count( $gidli ) > 0 )
		{
			$where = "GirlImpression.girl_id = GirlDataBasic.girl_id";
			$where .= "  AND  GirlDataBasic.open_flag = 1";
			$where .= "  AND  GirlImpression.shop_id = ".$this->shop_id;
			$where .= "  AND  GirlImpression.process_flag = 2";
			$where .= "  AND  GirlImpression.girl_id in (".implode( "," , $gidli ).")";
			
	#		$where = "shop_id = ".$this->shop_id;
	#		$where .= "  AND  process_flag = 2";
	#		if ( $gid != "all" )
	#		{	$where .= "  AND  girl_id = ".$gid;
	#		}
			
			$rtn = $mysql->select( "Count(GirlImpression.impre_id) as cnt" , "GirlImpression,GirlDataBasic" , $where );
			$data = mysqli_fetch_assoc( $rtn );
			$row = $data[ 'cnt' ];
		}
		
			return $row;
	}



	function getPanetBlogBanner( $url )
	{	
		$bloglink = Array();
		error_reporting( E_ERROR );
		$csv = file( $url );
		
		# 整形
		foreach ( $csv as $oneline )
		{	$ary = explode( "," , $oneline );
			$tmp_ary = Array();
			foreach ( $ary as $key => $onedat )
			{	#$onedat = SubStr( $onedat , 1 , -1 );
				$onedat = mb_convert_encoding( $onedat , "SJIS" , "UTF-8, eucjp-win, SJIS" );
				$onedat = SubStr( $onedat , 1 , -1 );
				$tmp_ary[ $key ] = $onedat;
			}
			
			$bloglink[] = $tmp_ary;
		}
		if ( $_SERVER[ 'REMOTE_ADDR' ] == "110.50.110.249" )
		{	#var_dump( $bloglink );
			#echo "<hr />";
			error_reporting( E_ALL );
		}
		
			return $bloglink;
	}

	function getPNGirl( $girl_id )
	{	
		$prev_girl = "";
		$next_girl = "";
		$next_chk = "";
		foreach ( $this->girl_order as $oneid )
		{	
			if ( $oneid == $girl_id )
			{	$next_chk = "yes";
			} else if ( $next_chk == "" )
			{	$prev_girl = $oneid;
			} else if ( $next_chk == "yes" )
			{	$next_girl = $oneid;
				if ( !isset( $this->girl_data[ $next_girl] ) )
				{	$this->getGirlDataList( "choice" , Array( $next_girl ) );
				}
				unset( $next_chk );
					break 1;
			}
		}
		
		if ( $prev_girl != ""  &&  !isset( $this->girl_data[ $prev_girl] ) )
		{	$this->getGirlDataList( "choice" , Array( $prev_girl ) );
		}
			return Array( $prev_girl , $next_girl );
		
		
	}

	# &course=1&panel=2&player=2&size=5&volume=2
	function getPickUpMovie( $mpu_id , $mode = "1" )
	{	global $mysql;
		
		$pum_data = Array();
		
		$rtn = $mysql->select( "*" , "PickUpMovie" , "mpu_id = ".$mpu_id );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$pum_data = $data;
		}
		
		
		if ( isset( $pum_data ) )
		{	
			if ( !in_array( $pum_data[ 'girl_id' ] , $this->girl_list ) )
			{	$this->girl_list[] = $pum_data[ 'girl_id' ];
			}
			
			switch ( $pum_data[ 'movie_type' ] )
			{	case "1":
					# fmovie
					$movie_tag = "<script type=\"text/javascript\" src=\"http://api.fmovie.jp/js/movie_new/fmc.js\"></script>\n";
					
					switch ( $mode )
					{	case "1":
						case "2":
						
							$movie_tag .= "<script type=\"text/javascript\" src=\"";
							$movie_tag .= "http://api.fmovie.jp/js/movie_new/movie_new.php?type=js&fmovie_mid=".$pum_data[ 'movie_code' ];
							$movie_tag .= "&relation=official&course=1&panel=2&player=2&size=5&volume=2";
							$movie_tag .= "\"></script>\n";
							
							$pum_data[ 'movie_tag' ] = $movie_tag;
						
								break 1;
						
						case "3":
							# temp1
							$movie_tag .= "<script type=\"text/javascript\" src=\"";
							$movie_tag .= "http://api.fmovie.jp/js/movie_new/movie_new.php?type=js&fmovie_mid=".$pum_data[ 'movie_code' ];
							$movie_tag .= "&relation=official&course=1&size=3";
							$movie_tag .= "\"></script>\n";
							
							$pum_data[ 'movie_tag' ] = $movie_tag;
								break 1;
					}
					
						break 1;
				
			}
			
		}
		
			return $pum_data;
		
	}


	# &course=1&panel=2&player=2&size=5&volume=2
	function makeFMovieTags( $mov_id , $mode = "1" )
	{	global $mysql;
		
		$pum_data = Array();
		
		# fmovie
		$movie_tag = "<script type=\"text/javascript\" src=\"http://api.fmovie.jp/js/movie_new/fmc.js\"></script>\n";
		
		switch ( $mode )
		{	case "1":
			case "2":
			
				$movie_tag .= "<script type=\"text/javascript\" src=\"";
				$movie_tag .= "http://api.fmovie.jp/js/movie_new/movie_new.php?type=js&fmovie_mid=".$mov_id;
				$movie_tag .= "&relation=official&course=1&panel=2&player=2&size=5&volume=2";
				$movie_tag .= "\"></script>\n";
				
					break 1;
			
			case "3":
				# temp1 profile
				$movie_tag .= "<script type=\"text/javascript\" src=\"";
				$movie_tag .= "http://api.fmovie.jp/js/movie_new/movie_new.php?type=js&fmovie_mid=".$mov_id;
				$movie_tag .= "&relation=official&course=1&size=3";
				$movie_tag .= "\"></script>\n";
				
					break 1;
			
			case "4":
				# temp1 top movie
				$movie_tag .= "<script type=\"text/javascript\" src=\"";
				$movie_tag .= "http://api.fmovie.jp/js/movie_new/movie_new.php?type=js&fmovie_mid=".$mov_id;
				$movie_tag .= "&relation=official&course=1&size=4";
				$movie_tag .= "\"></script>\n";
				
					break 1;
		}
		
		
			return $movie_tag;
		
	}


	function makeFMovieOneTags( $mov_id , $mode = "1" , $crypt_id = "5645bf9af4b94bcf50eba098d9676b4e" )
	{	global $mysql;
		
		$pum_data = Array();
		
		# fmovie
		$movie_tag = "";
		
		switch ( $mode )
		{	case "1":
			case "2":
			
				$movie_tag .= "<script type=\"text/javascript\" src=\"";
				$movie_tag .= "http://api.fmovie.jp/js/movie_new/movie_new.php?type=js&fmovie_mid=".$mov_id;
				$movie_tag .= "&relation=official&course=1&panel=2&player=2&size=5&volume=2";
				$movie_tag .= "\"></script>\n";
				
					break 1;
			
			case "3":
				# temp1 profile
				$movie_tag .= "<script type=\"text/javascript\" src=\"";
				$movie_tag .= "http://api.fmovie.jp/js/movie_new/movie_new.php?type=js&fmovie_mid=".$mov_id;
				$movie_tag .= "&relation=official&course=1&size=3";
				$movie_tag .= "\"></script>\n";
				
					break 1;
			
			case "4":
				# temp1 top movie
				$movie_tag .= "<script type=\"text/javascript\" src=\"";
				$movie_tag .= "http://api.fmovie.jp/js/movie/movie.php?type=js&fmovie_mid=".$mov_id;
				$movie_tag .= "&relation=official&course=1&size=4";
				$movie_tag .= "&shop_crypt_id=".$crypt_id;
				$movie_tag .= "\"></script>\n";
				
					break 1;
		}
		
		
			return $movie_tag;
		
	}


	function getFreeHtmlData( $get_list )
	{	global $mysql;
			$pfh_list = Array();
			
			$rtn = $mysql->select( "pfh_id,html_code" , "PageFreeHtml" , " pfh_id in (".implode( "," , $get_list ).")" );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$pfh_list[ $data[ 'pfh_id' ] ] = $data[ 'html_code' ];
				
			}
			
				return $pfh_list;
	}

	function temp0getFreeTemplete( $device )
	{	global $mysql;
			
			$pft_list = Array();
			
			$where = "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1";
			$where .= "  AND  temp_num = 0";
			$where .= "  AND  device = ".$device;
			$where .= "  AND  page_type = 8";
			#$where .= "  AND  sys_page = '_temp'";
			
			$rtn = $mysql->select( "place_num,html_code" , "PageFreeHtml" , $where );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$pft_list[ $data[ 'place_num' ] ] = $data[ 'html_code' ];
				
			}
			
				return $pft_list;
	}


	function shopPlayInfoGet()
	{	global $mysql;
			
			$playInfo = Array
			(	"0" => Array()
			,	"1" => Array()
			);
			$clm = "play_code,play_name,option_flag,option_price,order_number";
			$where = "shop_id = ".$this->shop_id."  AND  EFFECTIVE_FLAG = 1";
			$ext = " ORDER BY so ASC,option_flag ASC , option_price ASC , order_number ASC ,play_code ASC";
			$rtn = $mysql->select( $clm , "ShopPlayInfo" , $where , $ext );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$playInfo[ $data[ 'option_flag' ] ][] = $data;
				
			}
			
				return $playInfo;
	}


	function getShopOriginalSelect()
	{	global $mysql;
		global $ShopOriginalSelect_count;
		global $ShopOriginalSelect_repl;
			
			$sorg_list = Array();
			
			$where = " shop_id = ".$this->shop_id;
			$where .= "  AND  EFFECTIVE_FLAG = 1";
			
			$ext = " ORDER BY os_num ASC";
			
			$rtn = $mysql->select( "*" , "ShopOriginalSelect" , $where , $ext );
			while ( $data = mysqli_fetch_assoc( $rtn ) )
			{	$repl_xary = explode( "\n-----" , $data[ 'os_repl' ] );
				$nowlist = Array();
				foreach ( $repl_xary as $key => $val )
				{	if ( Trim( $val ) != "" )
					{	$tmp_list = explode( "___" , Trim( $val ) );
						$nowlist[ $key ][ 'label' ] = base64_decode( $tmp_list[ 0 ] );
						for ( $i = 1;  $i < Count( $tmp_list );  $i++ )
						{	if ( $tmp_list[ $i ] != ""  &&  base64_decode( $tmp_list[ $i ] ) != "" )
							{	$nowlist[ $key ][ $i ] = base64_decode( $tmp_list[ $i ] );
							}
						}
					}
				}
				$sorg_list[ $data[ 'os_num' ] ] = $data;
				$sorg_list[ $data[ 'os_num' ] ][ 'rary' ] = $nowlist;
			}
			
			$this->sorg = $sorg_list;
			
	}


	function replaceShopOriginalSelect( $str , $gid )
	{	
		global $ShopOriginalSelect_count;
		global $ShopOriginalSelect_repl;
			
			if ( isset( $this->girl_data[ $gid ] ) )
			{	
				$target = $this->girl_data[ $gid ];
				
				$repl_bfr = Array();
				$repl_aft = Array();
				
				for ( $i = 1;  $i <= $ShopOriginalSelect_count;  $i++ )
				{	for ( $j = 1;  $j <= $ShopOriginalSelect_repl;  $j++ )
					{	$repl_num = (10 * $i) + $j;
						
						$repl_bfr[ $repl_num ] = "%%%--sorg_".$i."_".$j."--%%%";
						
						if ( isset( $this->sorg[ $i ][ 'rary' ][ $target[ 'sorg_'.$i ] ][ $j ] ) )
						{	$repl_aft[ $repl_num ] = $this->sorg[ $i ][ 'rary' ][ $target[ 'sorg_'.$i ] ][ $j ];
						} else
						{	$repl_aft[ $repl_num ] = "";
						}
						
					}
				}
				
					return Str_Replace( $repl_bfr , $repl_aft , $str );
				
			} else
			{		return "";
			}
			
	}


	function getEvecalData()
	{	global $mysql;
		global $shop_data;

		# その店舗の日付を知る。
		if ( $shop_data[ 'time_c' ] == 0  ||  $shop_data[ 'time_c' ] == 24 )
		{	$tmpdate = Date( "Y-m-d-w" );
		} else if ( $shop_data[ 'time_c' ] < (int)Date( "H" ) )
		{	$tmpdate = Date( "Y-m-d-w" , mktime( 0,0,0, Date( 'm' ) , ((int)Date( 'd' ) - 1) , Date( 'Y' ) ) );
		} else
		{	$tmpdate = Date( "Y-m-d-w" );
		}
		list( $tdy , $tdm , $tdd , $tdw )  = explode( "-" , $tmpdate );
		
		#$tdm = "06";
		#$tdd = "16";
		
		$st_date = Date( "Ymd" , mktime( 0,0,0, $tdm , ($tdd - $tdw) , $tdy ) );
		#$st_date = Date( "Y-m-d" , mktime( 0,0,0, $tdm , ($tdd) , $tdy ) );
		$ed_date = Date( "Ymd" , mktime( 0,0,0, $tdm , ($tdd - $tdw + 34) , $tdy ) );
		
		
		$where = "shop_id = ".$this->shop_id;
		$where .= "  AND  EFFECTIVE_FLAG = 1";
		$where .= "  AND  ev_switch != 9";
		
		$where_time = Array();
		# 期間両方
		$where_time[] = "(ev_switch = 1  AND  event_open <= ".$ed_date." AND event_ed >= ".$st_date.")";
		# 開始タイミングだけ
		$where_time[] = "(ev_switch = 3  AND  event_open <= ".$ed_date.")";
		# 終了タイミングだけ
		$where_time[] = "(ev_switch = 4  AND  event_ed >= ".$st_date.")";
		# いつでもOK
		$where_time[] = "(ev_switch = 6)";
		
		$where .= "  AND  (".implode( "  OR  " , $where_time ).")";
		
		#$order = "event_type ASC , order_number ASC , event_st ASC";
		$order = "order_number ASC , event_type ASC , event_st ASC";
		$ext = " ORDER BY ".$order;
		
		$event_info = Array();
		
		#echo $where."<br />\n";
		
		$rtn = $mysql->select( "*" , "EventInfo" , $where , $ext );
		while ( $data = mysqli_fetch_assoc( $rtn ) )
		{	$data[ 'event_content' ] = nl2br( $data[ 'event_content' ] );
			if ( !isset( $event_info[ $data[ 'event_type' ] ] ) )
			{	$event_info[ $data[ 'event_type' ] ] = Array();
			}
			
			$event_info[ $data[ 'event_type' ] ][] = $data;
			
		}
		
		$this->evecal_data = $event_info;
		
		$st_date = Date( "Y-m-d" , mktime( 0,0,0, $tdm , ($tdd - $tdw) , $tdy ) );
		
			return $st_date;
	}


}
/*
			<script type="text/javascript" src="http://api.fmovie.jp/js/movie_new/fmc.js"></script>
			<script type="text/javascript" src="http://api.fmovie.jp/js/movie_new/movie_new.php?type=js&fmovie_mid=<?php echo $_REQUEST[ 'set' ][ $_REQUEST[ 'mpu_id' ] ][ 'movie_code' ]; ?>&relation=official&course=1&panel=2&player=2&size=5&volume=2"></script>
*/


?>