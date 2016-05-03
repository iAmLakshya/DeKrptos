jQuery(document).ready(function($){
	setInterval(feeds_loader,1000);
	function remove_old(){
		$('blockquote').remove();
	}
	function feeds_loader(){
		$.get(
			site_url+'controllers/init_feeds.php?numberOfFeeds=all',
			function(response){
				remove_old();
				$("#feeds").append(response);
				// console.log("Refreshing  feeds");
			}
			);
	}
});
