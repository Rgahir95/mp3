<?php
$id = $output[1];
$file = $db->where('slug',$id)->getOne(TABLE_FILES);
$category =  $db->where('id',$file['cid'])->getOne(TABLE_CAT);
$extension = pathinfo($file['dname'],PATHINFO_EXTENSION);
if(!in_array($extension,$allowExt)){
    $extension  = '';
}
$filename = $extension?$file['dname']:$file['dname'].'.'.$file['ext'];
$Path = $RootPath.'/'.$category['folder'].$filename;
$dfilename = $file['name'].' - '.APP_NAME.'.'.pathinfo($Path,PATHINFO_EXTENSION);
if(file_exists($Path)){
$db->where('slug',$id)->update(TABLE_FILES,['dl_today'=>$db->inc(1),'download'=>$db->inc(1)]);
fileDownload($Path,$dfilename,strtoupper($file['ext']));
} else {
    if (ERROR_PAGE == true) {
        require __DIR__ . '/ErrorPage.php';
    } else {
        Redirect(APP_URL);
    }
}