<?php

$tmp_dary = explode( "." , $shop_data[ 'shop_domain' ] );

if ( Count( $tmp_dary ) == 2 )
{	$httpstd = "https://pd.".$shop_data[ 'shop_domain' ];
} else
{	$httpstd = "https://pd-".$shop_data[ 'shop_domain' ];
}

?>