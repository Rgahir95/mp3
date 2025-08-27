<?php
if(isset($output2)){
$id = $output2[2];
$page = $output2[1];
$sort = 'default';
} else {
$id = $output[1];
$page = 1;
$sort = 'default';
}
if($data = $db->where('old_slug',$id)->getOne(TABLE_CAT,'slug')){
Redirect(APP_URL.'/cat/'.$data['slug']);
exit;
}
$category = $db->where('slug',$id)->getOne(TABLE_CAT);
$catThumb = '';
if(!$category){
    if (ERROR_PAGE == true) {
        require __DIR__ . '/ErrorPage.php';
    } else {
        Redirect(APP_URL);
    }
    exit;
    }
$categories = array();
$files = array();
$sort = "category";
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
    $orderby = array('pos','ASC'); 
}

if($category['subcate']==0){
$db->pageLimit = FILES_PER_PAGE; 
$pagelimit = FILES_PER_PAGE;
//
$db->join(TABLE_CAT, '' . TABLE_CAT . '.id=' . TABLE_FILES . '.cid', "INNER");
$db->orderBy(TABLE_FILES .'.'.$orderby[0],$orderby[1]);
$db->orderBy(TABLE_FILES . '.id');
$db->where(TABLE_FILES . '.cid',$category['id']);
$db->where(TABLE_FILES . '.status',1);
$selectData = TABLE_FILES . '.*,' . TABLE_CAT . '.name as category_name,' . TABLE_CAT . '.folder, ' . TABLE_CAT . '.thumb as category_thumb';
$files = $db->paginate(TABLE_FILES,$page,$selectData);

$title = $category['meta_title']?$category['meta_title']:str_replace(array('{{CATEGORY_NAME}}'),array($category['name']),$lang['FILELIST_TITLE']).' - '.APP_NAME;
$metadescription = $category['meta_des']?$category['meta_des']:str_replace(array('{{CATEGORY_NAME}}'),array($category['name']),$lang['FILELIST_META_DESCRIPTION']);
$metakeywords = $category['meta_keyw']?$category['meta_keyw']:str_replace(array('{{CATEGORY_NAME}}'),array($category['name']),$lang['FILELIST_META_KEYWORDS']);
$autotags = str_replace(array('{{CATEGORY_NAME}}'),array($category['name']),$lang['FILELIST_AUTO_TAG']);
$pageLink= APP_URL.'/cat/{{PAGE}}/'.$category['slug'].$endRoute;


}
else{
$db->where('status',1);
$db->where('parentid',$category['id']);
$db->orderBy($orderby[0],$orderby[1]);
$db->pageLimit = CATEGORY_PER_PAGE; 
$pagelimit = CATEGORY_PER_PAGE;
$categories  = $db->paginate(TABLE_CAT,$page);
$pageLink= APP_URL.'/cat/{{PAGE}}/'.$category['slug'].$endRoute;
$title = $category['meta_title']?$category['meta_title']:str_replace(array('{{CATEGORY_NAME}}'),array($category['name']),$lang['CATLIST_TITLE']).' - '.APP_NAME;
$metadescription =$category['meta_des']?$category['meta_des']:str_replace(array('{{CATEGORY_NAME}}'),array($category['name']),$lang['CATLIST_META_DESCRIPTION']);
$metakeywords = $category['meta_keyw']?$category['meta_keyw']:str_replace(array('{{CATEGORY_NAME}}'),array($category['name']),$lang['CATLIST_META_KEYWORDS']);
$autotags = str_replace(array('{{CATEGORY_NAME}}'),array($category['name']),$lang['CATLIST_AUTO_TAG']);
}

if($category['folder']){
$parentids = array_filter(explode('/',$category['folder']));
array_shift($parentids);

$breadcrumbs = $db->where('id',$parentids,'IN')->orderBy('id', 'ASC', $parentids)->get(TABLE_CAT);
$pathc = '';
foreach($breadcrumbs as $bread){
    $pathc .= ' &raquo; <a href="'.APP_URL.'/cat/'.$bread['slug'].$endRoute.'">'.$bread['name'].'</a>';
}
}
$TotalPages = $db->totalPages;

if($category['thumb']) {
    $thumbWH = explode('x',PREVIEW_THUMB);
    $catThumb = APP_URL.'/upload_file/folderthumb/'.PREVIEW_THUMB.'/'.$category['thumb'];
    if(THUMB_OGIMAGE==1)
$metaogimage = APP_URL.'/upload_file/folderthumb/'.META_OG_THUMB.'/'.$category['thumb'];
}
$AmpURL = APP_URL.'/amp/cat/'.$id.$endRoute;;
require_once $Template.'/header.php';
require_once $Template.'/Category.php';
require_once $Template.'/footer.php';