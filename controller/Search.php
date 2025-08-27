<?php
if ($amp == true) {
    if (ERROR_PAGE == true) {
        require __DIR__ . '/ErrorPage.php';
    } else {
        Redirect(APP_URL);
    }
    exit;
}
$searchq = filter_input(INPUT_GET, 'q', FILTER_SANITIZE_STRING);
$type = filter_input(INPUT_GET, 'search', FILTER_SANITIZE_STRING);
$page = (isset($_GET['page']))?filter_input(INPUT_GET, 'page', FILTER_SANITIZE_STRING):1;
$artists = array();
$files = array();
$categories = array();
$orderby =['id','DESC'];
if ($type == 'Song') {
    
    $pagelimit = FILES_PER_PAGE;
    $db->pageLimit = FILES_PER_PAGE;
    $db->join(TABLE_CAT, '' . TABLE_CAT . '.id=' . TABLE_FILES . '.cid', "INNER");
    $db->orderBy(TABLE_FILES . '.' . $orderby[0], $orderby[1]);
    $db->orderBy(TABLE_FILES . '.id');
    $db->where(TABLE_FILES . '.name', '%'.$searchq.'%', 'LIKE');
    $db->where(TABLE_FILES . '.status', 1);
    $selectData = TABLE_FILES . '.*,' . TABLE_CAT . '.name as category_name,' . TABLE_CAT . '.folder, ' . TABLE_CAT . '.thumb as category_thumb';
    $files = $db->paginate(TABLE_FILES, $page, $selectData);
    $pageLink = APP_URL . '/search/list?q='.$searchq.'&search='.$type.'&page={{PAGE}}' . $endRoute;
}
if ($type == 'Album') {
    $db->where('status', 1);
    $db->where('name','%'. $searchq.'%', 'LIKE');
    $db->orderBy($orderby[0], $orderby[1]);
    $pagelimit = CATEGORY_PER_PAGE;
    $db->pageLimit = $pagelimit;
    $categories  = $db->paginate(TABLE_CAT, $page);
    $pageLink = APP_URL . '/search/list?q='.$searchq.'&search='.$type.'&page={{PAGE}}' . $endRoute;
}

if ($type == 'Artist') {
    $db->orderBy($orderby[0], $orderby[1]);
    $pagelimit = CATEGORY_PER_PAGE;
    $db->pageLimit = $pagelimit;
    $db->where('name', '%'.$searchq.'%','LIKE');
    $db->where('status', 1);
    $artists = $db->paginate('artist', $page);
    $pageLink = APP_URL . '/search/list?q='.$searchq.'&search='.$type.'&page={{PAGE}}' . $endRoute;
}

$totalPages = $db->totalPages;
$title = $searchq?$searchq.' - Search Result':'Search Result';
$title .= ' - '.APP_NAME;
require_once $Template . '/header.php';
require_once $Template . '/Search.php';
require_once $Template . '/footer.php';
