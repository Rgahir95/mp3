<?php
if($amp==true) {
if (ERROR_PAGE == true) {
    require __DIR__ . '/ErrorPage.php';
} else {
    Redirect($AppProtocol.$request_path);
}
exit;
}
$sort = $output[2];
$page = $output[1];
if($sort!='default')
$title = ' Starting '. strtoupper($sort).' All Artist';
else 
$title = 'A to Z Artist List - '.APP_NAME;
$metadescription = 'A to Z Artist list all artist songs download free. free download hindi bollywood bhojpuri singer mp3 songs';
$metakeywords = 'a to z artist songs, bhojpuri artist songs download, hindi artist singer songs download';
$pageLink= APP_URL.'/artistlist/{{PAGE}}/'.$sort.$endRoute;

$pagelimit = FILES_PER_PAGE;
$db->pageLimit = $pagelimit; 
if($sort!='default'){
$db->where('name',$sort.'%','LIKE');
$db->orderBy('id');
} else {
$db->orderBy('name','ASC');
}
$db->where('status',1);
$artists = $db->paginate('artist',$page);

$totalpage = $db->totalPages;
require_once $Template.'/header.php';
require_once $Template.'/ArtistList.php';
require_once $Template.'/footer.php';