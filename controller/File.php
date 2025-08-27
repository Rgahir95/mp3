<?php
$id = $output[1];
if($data = $db->where('old_slug',$id)->getOne(TABLE_FILES,'slug')){
Redirect(APP_URL.'/'.$data['slug']);
exit;
}
$db->join(TABLE_CAT, '' . TABLE_CAT . '.id=' . TABLE_FILES . '.cid', "INNER");
$db->where(TABLE_FILES . '.slug',$id);
$db->where(TABLE_FILES . '.status',1);
$selectData = TABLE_FILES . '.*,' . TABLE_CAT . '.name as category_name,' . TABLE_CAT . '.folder, ' . TABLE_CAT . '.thumb as category_thumb, ' . TABLE_CAT . '.slug as category_slug';
$file = $db->getOne(TABLE_FILES,$selectData);
if(!$file){
if (ERROR_PAGE == true) {
    require __DIR__ . '/ErrorPage.php';
} else {
    Redirect(APP_URL);
}
exit;
}
$AmpURL = APP_URL . '/amp/' . $file['slug'] . $endRoute;
$parentids = array_filter(explode('/',$file['folder']));
array_shift($parentids);

$breadcrumbs = $db->where('id',$parentids,'IN')->orderBy('id', 'ASC', $parentids)->get(TABLE_CAT);
$pathc = '';
foreach($breadcrumbs as $bread){
    $pathc .= ' &raquo; <a href="'.APP_URL.'/cat/'.$bread['slug'].$endRoute.'">'.$bread['name'].'</a>';
}
$artist = '';
if($file['artist']){
$artists = explode(',',$file['artist']);
array_filter($artists);
foreach($artists as $ar)
$artist .= '<a href="'.APP_URL.'/artist/'.slug($ar).$endRoute.'">'.$ar.'</a> ,';
}
$db->join(TABLE_CAT, '' . TABLE_CAT . '.id=' . TABLE_FILES . '.cid', "INNER");
$db->orderBy('RAND()');
$db->where(TABLE_FILES . '.cid',$file['cid']);
$db->where(TABLE_FILES . '.id',$file['id'],'!=');
$selectData = TABLE_FILES . '.*,' . TABLE_CAT . '.name as category_name,' . TABLE_CAT . '.folder, ' . TABLE_CAT . '.thumb as category_thumb';
$ReletedFiles = $db->get(TABLE_FILES,RELETED_FILES_LIMIT,$selectData);

$extension = pathinfo($file['dname'],PATHINFO_EXTENSION);

if(!in_array($extension,array('mp3','zip','rar'))){
  $extension  = '';
  }
$filename = $extension?$file['dname']:$file['dname'].'.'.$file['ext'];
$media_source = APP_URL.'/'.$file['folder'].$filename;
$thumbWH = explode('x',PREVIEW_THUMB);
if($file['thumb']){
    $thumb = APP_URL.'/'.$file['folder'].PREVIEW_THUMB.'/'.$file['thumb'];
    if(THUMB_OGIMAGE==1)
    $metaogimage = APP_URL.'/'.$file['folder'].META_OG_THUMB.'/'.$file['thumb'];
   } elseif($file['category_thumb']) {
     $thumb = APP_URL.'/upload_file/folderthumb/'.PREVIEW_THUMB.'/'.$file['category_thumb'];
     if(THUMB_OGIMAGE==1)
     $metaogimage = APP_URL.'/upload_file/folderthumb/'.META_OG_THUMB.'/'.$file['thumb'];
   } else{
     $thumb = APP_URL. '/assets/images/music.svg';
   }
$releasedate = date('d M,Y',strtotime($file['created_at']));
$title = $file['meta_title']?$file['meta_title']:str_replace(array('{{FILENAME}}','{{CATEGORY_NAME}}','{{RELEASE_DATE}}'),array($file['name'],$file['category_name'],$releasedate),$lang['FILE_TITLE']).' - '.APP_NAME;
$metadescription = $file['meta_des']?$file['meta_des']:str_replace(array('{{FILENAME}}','{{CATEGORY_NAME}}','{{RELEASE_DATE}}'),array($file['name'],$file['category_name'],$releasedate),$lang['FILE_META_DESCRIPTION']);
$metakeywords = $file['meta_keyw']?$file['meta_keyw']:str_replace(array('{{FILENAME}}','{{CATEGORY_NAME}}','{{RELEASE_DATE}}'),array($file['name'],$file['category_name'],$releasedate),$lang['FILE_META_KEYWORDS']);
$autotags = str_replace(array('{{FILENAME}}','{{CATEGORY_NAME}}','{{RELEASE_DATE}}'),array($file['name'],$file['category_name'],$releasedate),$lang['FILE_AUTO_TAG']);
require_once $Template.'/header.php';
require_once $Template.'/File.php';
require_once $Template.'/footer.php';