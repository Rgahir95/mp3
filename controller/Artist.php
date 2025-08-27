<?php
if(isset($output3)){
    $id = $output2[2];
    $page = $output2[1];
    $sort = 'default';
    } else {
    $id = $output[1];
    $page = 1;
    $sort = 'default';
}
switch($sort){
    case "download":
    $orderby = array('download','DESC');
    break;
    case "az":
    $orderby = array('name','ASC');
    break;
    case "new":
        $orderby = array('id','DESC');
        break;
    default:
    $orderby = array('id','DESC'); 
}
$artist = $db->where('slug',$id)->getOne('artist');

$thumbWH = explode('x',PREVIEW_THUMB);
$thumb = APP_URL. '/assets/images/music.svg';
if($artist){
$arname = $artist['name'];
$releasedate = date('d M, Y',strtotime($artist['created_at']));
$slug = $artist['slug'];
if($artist['thumb']) {
$thumb = APP_URL.'/upload_file/artistthumb/'.PREVIEW_THUMB.'/'.$artist['thumb'];
if(THUMB_OGIMAGE==1)
$metaogimage = APP_URL.'/upload_file/artistthumb/'.META_OG_THUMB.'/'.$artist['thumb'];
}
} else {
$arname = ucwords(str_replace('-',' ',$id));
$releasedate = '';
$slug = $id;
}
$AmpURL = APP_URL.'/amp/artist/'.$slug.$endRoute;;
$title = $artist['meta_title']?$artist['meta_title']:str_replace(array('{{ARTIST_NAME}}'),array($arname),$lang['ARTIST_TITLE']).' - '.APP_NAME;
$metadescription = $artist['meta_des']?$artist['meta_des']:str_replace(array('{{ARTIST_NAME}}'),array($arname),$lang['ARTIST_META_DESCRIPTION']);
$metakeywords = $artist['meta_keyw']?$artist['meta_keyw']:str_replace(array('{{ARTIST_NAME}}'),array($arname),$lang['ARTIST_META_KEYWORDS']);
$pageLink= APP_URL.'/artist/{{PAGE}}/'.$slug.$endRoute;
$autotags = str_replace('{{ARTIST_NAME}}',$arname,$lang['ARTIST_AUTO_TAG']);

$db->pageLimit = FILES_PER_PAGE; 
$pagelimit = FILES_PER_PAGE;
$db->join(TABLE_CAT, '' . TABLE_CAT . '.id=' . TABLE_FILES . '.cid', "INNER");
$db->orderBy(TABLE_FILES .'.'.$orderby[0],$orderby[1]);
$db->orderBy(TABLE_FILES . '.id');
$db->where(TABLE_FILES . '.artist','%'.$arname.'%','LIKE');
$db->where(TABLE_FILES . '.status',1);
$selectData = TABLE_FILES . '.*,' . TABLE_CAT . '.name as category_name,' . TABLE_CAT . '.folder, ' . TABLE_CAT . '.thumb as category_thumb';
$files = $db->paginate(TABLE_FILES,$page,$selectData);

$TotalPages = $db->totalPages;
require_once $Template.'/header.php';
require_once $Template.'/Artist.php';
require_once $Template.'/footer.php';