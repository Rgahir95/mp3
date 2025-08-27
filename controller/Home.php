<?php
if($amp==true) {
if (ERROR_PAGE == true) {
    require __DIR__ . '/ErrorPage.php';
} else {
    Redirect(APP_URL);
}
exit;
}
$Route = 'HOME';
$lastupdatest = array();
$homeupdates = '';
$homeCategories = array();
if(HOME_UPDATES_TYPE==1){
    $db->join(TABLE_CAT, '' . TABLE_CAT . '.id=' . TABLE_FILES . '.cid', "INNER");
    $db->orderBy(TABLE_FILES . '.id');
    $db->where(TABLE_FILES . '.status',1);
    $selectData = TABLE_FILES . '.*,' . TABLE_CAT . '.name as category_name,' . TABLE_CAT . '.folder, ' . TABLE_CAT . '.thumb as category_thumb';
    $lastupdatest = $db->get(TABLE_FILES,HOME_UPDATES_LIMIT,$selectData);
}

$db->join(TABLE_CAT, '' . TABLE_CAT . '.id=' . TABLE_FILES . '.cid', "INNER");
$db->where(TABLE_FILES . '.status', 1)->where('newtag',1);
$featuredfiles = $db->orderBy('rand()')->get(TABLE_FILES,4, $selectData);
$homeCategories  = $db->where('status',1)->where('parentid',0)->orderBy('pos','ASC')->orderBy('id')->get(TABLE_CAT);

require_once $Template.'/header.php';
require_once $Template.'/Home.php';
require_once $Template.'/footer.php';