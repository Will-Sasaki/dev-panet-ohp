<?php


function makeDeliveryQuery( $set )
{
	$prm_ary = Array();
	$tag_ary = Array();
	
	foreach ( $set as $key => $val )
	{
		$prm_ary[] = $key."=".$val;
		$tag_ary[] = "<input type=\"hidden\" name=\"".$key."\" value=\"".$val."\">";
	}
	
	$url_prm = implode( "&" , $prm_ary );
	$hid_tag = "\n".implode( "\n" , $tag_ary )."\n";

		return Array( $url_prm , $hid_tag );
}


function makeUrlParameter( $set )
{
	$prm_ary = Array();
	
	foreach ( $set as $key => $val )
	{
		$prm_ary[] = $key."=".$val;
	}
	
		return implode( "&" , $prm_ary );
}

function makeFormHiddenTag( $set )
{
	$tag_ary = Array();
	
	foreach ( $set as $key => $val )
	{
		$tag_ary[] = "<input type=\"hidden\" name=\"".$key."\" value=\"".$val."\">";
	}
	
		return "\n".implode( "\n" , $tag_ary )."\n";
}




?>