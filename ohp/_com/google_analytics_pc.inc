<?php
# google-analytics

if ( isset( $ga_gtag_id )  &&  $ga_gtag_id != "" )
{	?>


<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $ga_gtag_id; ?>"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());

gtag('config', '<?php echo $ga_gtag_id; ?>');
</script>
<?php
	
} else
{	if ( $googleAnalyticsAccount != "" )
	{
?>
<?php	/*	?>
<script type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', '<?php echo $googleAnalyticsAccount; ?>']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

</script>
<?php	*/	?>
<?php
	}
		if ( isset( $test_domain_check )  &&  $test_domain_check == "y" )
		{
		
		} else
		{
			if ( isset( $google_g4tag )  &&  $google_g4tag != "" )
			{	
				?>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $google_g4tag; ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', '<?php echo $google_g4tag; ?>');
</script>

<?php
				
			} else if ( isset( $universal_ad )  &&  is_array( $universal_ad )  &&  $universal_ad[ 0 ] != ""  )
			{	?>

	<script>
	  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
	  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
	  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
	  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

	  ga('create', '<?php echo $universal_ad[ 0 ]; ?>', '<?php echo $universal_ad[ 1 ]; ?>');
	  ga('send', 'pageview');

	</script>

<?php		}
		}
}
 ?>

