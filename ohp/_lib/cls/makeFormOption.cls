<?php

class makeFormOption
{
	function __construct()
	{
			### 何もしないょ
	}

		### 別にどこでも使えるよfunction
	static function NumberOpt( $start , $end , $default = "" , $indent = "\t" , $foot = Array( "" , "" ) , $head = Array( "" , "" ) )
	{
		$option = "";
		for ( $i = $start;  $i <= $end;  $i++ )
		{
			if ( $i == $default )
			{	$option .= $indent."<option value=\"".$head[ 0 ].$i.$foot[ 0 ]."\" selected>".$head[ 1 ].$i.$foot[ 1 ]."</option>\n";
			} else
			{	$option .= $indent."<option value=\"".$head[ 0 ].$i.$foot[ 0 ]."\">".$head[ 1 ].$i.$foot[ 1 ]."</option>\n";
			}
		}
			return $option;
	}


		### 別にどこでも使えるよfunction
	static function reverseNumberOpt( $start , $end , $default = "" , $indent = "\t" , $foot = Array( "" , "" ) , $head = Array( "" , "" ) )
	{
		$option = "";
		for ( $i = $start;  $i >= $end;  $i-- )
		{
			if ( $i == $default )
			{	$option .= $indent."<option value=\"".$head[ 0 ].$i.$foot[ 0 ]."\" selected>".$head[ 1 ].$i.$foot[ 1 ]."</option>\n";
			} else
			{	$option .= $indent."<option value=\"".$head[ 0 ].$i.$foot[ 0 ]."\">".$head[ 1 ].$i.$foot[ 1 ]."</option>\n";
			}
		}
			return $option;
	}


	static function ZeroFillNumberOpt( $start , $end , $default = "" , $indent = "\t" , $foot = Array( "" , "" ) , $head = Array( "" , "" ) )
	{
		$option = "";
		if ( $start < 10 )
		{	if ( $end < 10 )
			{	$max = $end;
			} else
			{	$max = 9;
			}
			$option .= makeFormOption::NumberOpt( $start , $max , $default , $indent , $foot , Array( $head[ 0 ]."0" , $head[ 1 ]."0" ) );
		}
		
		if ( $end > 9 )
		{	$option .= makeFormOption::NumberOpt( 10 , $end , $default , $indent , $foot , $head );
		}
		
			return $option;
	}

			### Array( "a" => "エー" )みたいな配列から <option value="a">エーのようなタグを作る
	static function fromArray( $ary , $default = "" , $indent = "\t" )
	{
		$option = "";
		foreach ( $ary as $val => $prt )
		{
			if ( $val == $default )
			{	$option .= $indent."<option value=\"".$val."\" selected>".$prt."</option>\n";
			} else
			{	$option .= $indent."<option value=\"".$val."\">".$prt."</option>\n";
			}
		}
		return $option;
	}


	static function from2dimArray( $ary , $keyname , $prtname , $default = "" , $indent = "\t" )
	{
		$option = "";
		foreach ( $ary as $onedat )
		{
			if ( $onedat[ $keyname ] == $default )
			{	$option .= $indent."<option value=\"".$onedat[ $keyname ]."\" selected>".$onedat[ $prtname ]."</option>\n";
			} else
			{	$option .= $indent."<option value=\"".$onedat[ $keyname ]."\">".$onedat[ $prtname ]."</option>\n";
			}
		}
		return $option;
	}


			### Array( "a" => "エー" )みたいな配列から <option value="a">エーのようなタグを作る
	static function fromClassArray( $ary , $default = "" , $indent = "\t" , $class = Array() )
	{
		$option = "";
		foreach ( $ary as $val => $prt )
		{	if ( isset( $class[ $val ] ) )
			{	$cdat = " class=\"".$class[ $val ]."\"";
			} else
			{	$cdat = "";
			}
			
			if ( $val == $default )
			{	$option .= $indent."<option value=\"".$val."\"".$cdat." selected>".$prt."</option>\n";
			} else
			{	$option .= $indent."<option value=\"".$val."\"".$cdat.">".$prt."</option>\n";
			}
			
		}
		return $option;
	}


/*
	function city( &$mysql , $prefecture = "313" , $default = "" )
	{
		$option = "";
		
		$rtn = $mysql->select( "*" , "CityData_tbl" , "prefecture_id = ".$prefecture );
		while ( $data = mysql_fetch_object( $rtn ) )
		{
			$option .= "\t<option value=\"".$data->city_id."\"";
			if ( $default == $data->city_id )
			{	$option .= " selected";
			}
			$option .= ">".$data->city_name."</option>\n";
		}
		
			return $option;
	}

	function prefecture( $default = "313" )
	{
			global $pref_array;
		$pref_opt = "";
		foreach ( $pref_array as $value )
		{
			if ( $value[ 1 ] == $default )
			{	$pref_opt .= "\t<option value=\"".$value[ 1 ]."\" selected>".$value[ 0 ]."</option>\n";
			} else
			{	$pref_opt .= "\t<option value=\"".$value[ 1 ]."\">".$value[ 0 ]."</option>\n";
			}
			
		}
		
			return $pref_opt;
	}
*/

}

?>