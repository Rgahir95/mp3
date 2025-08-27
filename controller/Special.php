<?php
if($amp==true) {
    if (ERROR_PAGE == true) {
        require __DIR__ . '/ErrorPage.php';
    } else {
        Redirect($AppProtocol.$request_path);
    }
    exit;
}
if(isset($output1)){
$get  = $output1[2];
$page = $output1[1];
} else {
    $get  = $output[1];
    $page =1;
}
if($get=="last-added"){
$db->orderby('id');
$orderby = ['id','DESC'];
$name = "Last Added Files";
$title = "Last Added Files";
$pageLink = APP_URL.'/special/{{PAGE}}/last-added'.$endRoute;
} else {
$name = "Top Downloaded Files";
$title = "Top Downloaded Files";
$orderby = ['download','DESC'];
$pageLink = APP_URL.'/special/{{PAGE}}/download'.$endRoute;
}

$pagelimit = FILES_PER_PAGE;
$db->pageLimit = FILES_PER_PAGE; 
//
$db->join(TABLE_CAT, '' . TABLE_CAT . '.id=' . TABLE_FILES . '.cid', "INNER");
$db->orderBy(TABLE_FILES .'.'.$orderby[0],$orderby[1]);
$db->orderBy(TABLE_FILES . '.id');
$db->where(TABLE_FILES . '.status',1);
$selectData = TABLE_FILES . '.*,' . TABLE_CAT . '.name as category_name,' . TABLE_CAT . '.folder, ' . TABLE_CAT . '.thumb as category_thumb';
$files = $db->paginate(TABLE_FILES,$page,$selectData);
$totalpage = $db->totalPages;
$Route = 'HOME';
require_once $Template.'/header.php';
require_once $Template.'/Special.php';
require_once $Template.'/footer.php';