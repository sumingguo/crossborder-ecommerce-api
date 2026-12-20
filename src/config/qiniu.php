<?php
// +----------------------------------------------------------------------
// | ShopXO 国内领先企业级B2C免费开源电商系统
// +----------------------------------------------------------------------
// | Copyright (c) 2011~2099 http://shopxo.net All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( https://opensource.org/licenses/mit-license.php )
// +----------------------------------------------------------------------
// | Author: Devil
// +----------------------------------------------------------------------

// +----------------------------------------------------------------------
// | 七牛云存储配置
// +----------------------------------------------------------------------
return array (
  'is_enable' => 1,
  'access_key' => 'O00S8K_bnz-wK_TmzIO_30QDEO4zLJLdhpFzIBwG',
  'secret_key' => 'yz4KGIexTYi7c-4wsixw1V9aA5hVXXBuI9GR5OH4',
  'bucket' => 'suini-shop',
  'zone' => 'as0',
  'domain' => 'http://static.suinix.com',
  'is_https' => 0,
  'upload' => 
  array (
    'image_path_format' => 'images/{yyyy}/{mm}/{dd}/{time}{rand:6}',
    'video_path_format' => 'videos/{yyyy}/{mm}/{dd}/{time}{rand:6}',
    'file_path_format' => 'files/{yyyy}/{mm}/{dd}/{time}{rand:6}',
  ),
  'image_process' => 
  array (
    'is_enable' => 1,
    'thumb_suffix' => '?imageView2/1/w/300/h/300',
    'watermark' => 
    array (
      'is_enable' => 0,
      'image' => '',
      'gravity' => 'SouthEast',
      'dx' => 10,
      'dy' => 10,
    ),
  ),
);
?>