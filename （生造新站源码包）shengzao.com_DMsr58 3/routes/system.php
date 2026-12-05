<?php
# Admin System Routes
Route::group(array('prefix'=>'admin','namespace'=>'Admin\Login'),function(){
    Route::get('logins',                         'LoginController@index')->name('login.index');                           # Show login page
    Route::post('login_verification',           'LoginController@login_verification')->name('login.login_verification');                           # Show login page
    Route::get('login_out',                     'LoginController@login_out')->name('login.login_out');                           # Show login page
});

Route::get('getgptAJF23123883321dADFJAKQKIQZDANM','Admin\System\KeywordsautoController@getgpt')->name('keywords_auto.getgpt');

Route::group(array('prefix' => 'system', 'namespace' => 'Admin\System',"middleware"=>["CheckAdministrator"]), function () {
    # Image Upload
    Route::post('uploadimg',                     'UploadimgController@index')->name('uploadimg.index');                           # Image upload without thumbnail
    Route::post('uploadimg_hasthumb',            'UploadimgController@uploadimg_hasthumb')->name('uploadimg.uploadimg_hasthumb'); # Image upload without thumbnail
    Route::post('uploadimg_richtext',            'UploadimgController@uploadimg_richtext')->name('uploadimg.uploadimg_richtext'); # Rich text editor image upload


    Route::post('uploadvideo',                   'UploadvideoController@create')->name('uploadvideo.create'); # Rich text editor image upload
    Route::post('uploadpdf',                     'UploadpdfController@create')->name('uploadpdf.create'); # 说明书 PDF 上传

    # System Admin --------------------------------------------------------------------------------
    Route::get('admin',                          'AdminController@index')->name('admin.index');
    Route::get('adminformat',                    'AdminController@format')->name('admin.format');
    Route::get('admin_body',                     'AdminController@body')->name('admin.body');
    Route::get('admin_clearcache',               'AdminController@clearcache')->name('admin.clearcache');
    Route::get('admin_makesitemap',              'AdminController@makesitemap')->name('admin.makesitemap');
    Route::get('admin_tsbaidu',                  'AdminController@tsbaidu')->name('admin.tsbaidu');

    # AI Mode
    Route::get('ai',                             'AigptController@index')      ->name('ai.index');
    Route::any('aiask',                          'AigptController@askailist')  ->name('ai.askailist');
    Route::get('aicontent',                      'AigptController@contentai')  ->name('ai.contentai');

    # Region--------------------------------------------------------------------------------
    Route::get('area/{id?}',                     'AreaController@index')->name('area.index');
    Route::post('area_state_update',             'AreaController@area_state_update')->name('area.area_state_update');
    Route::post('area_sort_update',              'AreaController@area_sort_update')->name('area.area_sort_update');
    Route::get('area_open_all',                  'AreaController@area_open_all')->name('area.area_open_all');

    # Region Settings
    Route::get('area_set',                       'AreasetController@index')->name('area_set.index');
    Route::post('area_set_update',               'AreasetController@area_set_update')->name('area_set.area_set_update');

    # Website Settings
    Route::get('webset',                         'WebsetController@index')->name('webset.index');
    Route::post('webset_update',                 'WebsetController@webset_update')->name('webset.webset_update');

    # Other Settings
    Route::get('set',                            'SetController@index')->name('set.index');
    Route::post('set_update',                    'SetController@set_update')->name('set.set_update');

    # Company Settings
    Route::get('company',                        'CompanyController@index')->name('company.index');
    Route::post('company_update',                'CompanyController@company_update')->name('company.company_update');

    # Watermark Settings
    Route::get('watermark',                      'WatermarkController@index')->name('watermark.index');
    Route::post('watermark_update',              'WatermarkController@watermark_update')->name('watermark.watermark_update');

    # Friend Links
    Route::get('friendlinks',                    'FriendlinksController@index')->name('friendlinks.index');
    Route::post('friendlinks_create',            'FriendlinksController@friendlinks_create')->name('friendlinks.friendlinks_create');
    Route::post('friendlinks_sort_update',       'FriendlinksController@friendlinks_sort_update')->name('friendlinks.friendlinks_sort_update');
    Route::post('friendlinks_info_update',       'FriendlinksController@friendlinks_info_update')->name('friendlinks.friendlinks_info_update');
    Route::post('friendlinks_delete',            'FriendlinksController@friendlinks_delete')->name('friendlinks.friendlinks_delete');
    Route::post('friendlinks_delete_one',        'FriendlinksController@friendlinks_delete_one')->name('friendlinks.friendlinks_delete_one');
    Route::any('friendlinks_search',             'FriendlinksController@friendlinks_search')->name('friendlinks.friendlinks_search');

    # Model Fields
    Route::get('moulds',                         'MouldsController@index')->name('moulds.index');
    Route::post('mouldscreate',                  'MouldsController@create')->name('moulds.create');
    Route::get('mouldsdelete',                   'MouldsController@delete')->name('moulds.delete');

    # Field Management
    Route::get('fields/{id}',                    'FieldsController@index')->name('fields.index');
    Route::post('fieldscreate',                  'FieldsController@create')->name('fields.create');
    Route::get('fieldsdelete',                   'FieldsController@delete')->name('fields.delete');

    # Create Column
    Route::get('column',                         'ColumnController@index')->name('column.index');
    Route::get('column_select_moulds',           'ColumnController@selectmoulds')->name('column.selectmoulds');

    Route::get('column_create_view',             'ColumnController@column_create_view')->name('column.column_create_view');
    Route::get('column_update_view/{id}',        'ColumnController@column_update_view')->name('column.column_update_view');
    Route::get('column_move_view/{id}',          'ColumnController@column_move_view')->name('column.column_move_view');
    Route::post('column_move',                   'ColumnController@column_move')->name('column.column_move');
    Route::post('column_update',                 'ColumnController@column_update')->name('column.column_update');
    Route::post('column_create',                 'ColumnController@column_create')->name('column.column_create');
    Route::post('column_delete_one',             'ColumnController@column_delete_one')->name('column.column_delete_one');
    Route::post('column_sort_update',            'ColumnController@column_sort_update')->name('column.column_sort_update');
    Route::post('column_pagination_update',      'ColumnController@column_pagination_update')->name('column.column_pagination_update');

    # Article Management
    Route::get('article',                        'ArticleController@index')->name('article.index');
    Route::get('article_search',                 'ArticleController@article_search')->name('article.article_search');
    Route::get('article_recycle_view',           'ArticleController@article_recycle_view')->name('article.article_recycle_view');
    Route::post('article_recycle_one',           'ArticleController@article_recycle_one')->name('article.article_recycle_one'); # Restore one
    Route::post('article_recycle',               'ArticleController@article_recycle')->name('article.article_recycle');
    Route::get('article_recycle_search',         'ArticleController@article_recycle_search')->name('article.article_recycle_search');
    Route::post('article_destory',               'ArticleController@article_destory')->name('article.article_destory');
    Route::post('article_destory_all',           'ArticleController@article_destory_all')->name('article.article_destory_all');
    Route::post('article_create',                'ArticleController@article_create')->name('article.article_create');
    Route::post('article_delete',                'ArticleController@article_delete')->name('article.article_delete');
    Route::post('article_close',                 'ArticleController@article_close')->name('article.article_close');
    Route::post('article_on',                    'ArticleController@article_on')->name('article.article_on');
    Route::get('article_create_view',            'ArticleController@article_create_view')->name('article.article_create_view');
    Route::post('article_delete_one',            'ArticleController@article_delete_one')->name('article.article_delete_one');
    Route::get('article_update_view/{id}',       'ArticleController@article_update_view')->name('article.article_update_view');
    Route::post('article_update',                'ArticleController@article_update')->name('article.article_update');


    Route::get('images',                         'ImagesController@index')->name('images.index');

    # Image Management
    Route::get('picture',                        'PictureController@index')->name('picture.index');
    Route::get('picture_create_view',            'PictureController@picture_create_view')->name('picture.picture_create_view');
    Route::get('picture_update_view/{id}',       'PictureController@picture_update_view')->name('picture.picture_update_view');
    Route::post('picture_update',                'PictureController@picture_update')->name('picture.picture_update');
    Route::post('picture_delete',                'PictureController@picture_delete')->name('picture.picture_delete');
    Route::get('picture_search',                 'PictureController@picture_search')->name('picture.picture_search');
    Route::post('picture_delete_one',            'PictureController@picture_delete_one')->name('picture.picture_delete_one');
    Route::post('picture_create',                'PictureController@picture_create')->name('picture.picture_create');

    # Single Page Management
    Route::get('page',                           'PageController@index')->name('page.index');
    Route::get('page_create_view',               'PageController@page_create_view')->name('page.page_create_view');
    Route::post('page_create',                   'PageController@page_create')->name('page.page_create');
    Route::post('page_close',                    'PageController@page_close')->name('page.page_close');
    Route::post('page_on',                       'PageController@page_on')->name('page.page_on');
    Route::get('page_search',                    'PageController@page_search')->name('page.page_search');
    Route::get('page_update_view/{id}',          'PageController@page_update_view')->name('page.page_update_view');
    Route::post('page_update',                   'PageController@page_update')->name('page.page_update');
    Route::post('page_delete_one',               'PageController@page_delete_one')->name('page.page_delete_one');
    Route::post('page_delete',                   'PageController@page_delete')->name('page.page_delete');

    # Keywords Management
    Route::get('keywords',                       'KeywordsController@index')->name('keywords.index');
    Route::get('keywords_search',                'KeywordsController@keywords_search')->name('keywords.keywords_search');

    # API Keys
    Route::get('aikeys',                         'AikeysController@index')->name('aikeys.index');
    Route::post('aikeyscreate',                  'AikeysController@create')->name('aikeys.create');
    Route::get('aikeysdelete',                   'AikeysController@delete')->name('aikeys.delete');
    Route::get('aikeysupdatestate',              'AikeysController@updatestate')->name('aikeys.updatestate');

    # Auto Internal Links
    Route::get('keywords_auto',                  'KeywordsautoController@index')->name('keywords_auto.index');
    Route::post('keywords_auto_create',          'KeywordsautoController@keywords_create')->name('keywords_auto.keywords_create');
    Route::post('keywords_update',               'KeywordsautoController@keywords_update')->name('keywords_auto.keywords_update');
    Route::post('keywords_auto_create_list',     'KeywordsautoController@keywords_auto_create_list')->name('keywords_auto.keywords_auto_create_list');
    Route::post('keywords_delete',               'KeywordsautoController@keywords_delete')->name('keywords_auto.keywords_delete');
    Route::post('keywords_delete_one',           'KeywordsautoController@keywords_delete_one')->name('keywords_auto.keywords_delete_one');

    # Keyword Inner Links（自动内链）
    Route::get('keyword_links',                  'KeywordLinkController@index')->name('keyword_links.index');
    Route::post('keyword_links_create',           'KeywordLinkController@create')->name('keyword_links.create');
    Route::post('keyword_links_update',          'KeywordLinkController@update')->name('keyword_links.update');
    Route::post('keyword_links_delete',          'KeywordLinkController@delete')->name('keyword_links.delete');
    Route::post('keyword_links_delete_one',      'KeywordLinkController@deleteOne')->name('keyword_links.delete_one');
    Route::post('keyword_links_updatestate',     'KeywordLinkController@updateState')->name('keyword_links.updatestate');
    Route::get('keyword_links_flush',            'KeywordLinkController@flush')->name('keyword_links.flush');

    # Administrators
    Route::get('administrators',                 'AdministratorsController@index')->name('administrators.index');
    Route::get('administrators_userinfo',        'AdministratorsController@administrators_userinfo')->name('administrators.administrators_userinfo');
    Route::post('administrators_update',         'AdministratorsController@administrators_update')->name('administrators.administrators_update');
    Route::post('administrators_update_pwd',     'AdministratorsController@administrators_update_pwd')->name('administrators.administrators_update_pwd');
    Route::post('administrators_create',         'AdministratorsController@administrators_create')->name('administrators.administrators_create');
    Route::post('administrators_delete_one',     'AdministratorsController@administrators_delete_one')->name('administrators.administrators_delete_one');

    # Website Logs
    Route::get('logs',                           'LogsController@index')->name('logs.index');
    Route::post('logs_destory',                  'LogsController@logs_destory')->name('logs.logs_destory');

    # Member Management
    Route::get('member',                         'MemberController@index')->name('member.index');
    Route::post('member',                        'MemberController@member_create')->name('member.member_create');
    Route::post('member_delete',                 'MemberController@member_delete')->name('member.member_delete');
    Route::post('member_delete_one',             'MemberController@member_delete_one')->name('member.member_delete_one');
    Route::get('member_userinfo',                'MemberController@member_userinfo')->name('member.member_userinfo');
    Route::post('member_update',                 'MemberController@member_update')->name('member.member_update');

    # Message Management
    Route::get('message',                        'MessageController@index')->name('message.index');
    Route::get('message_info',                   'MessageController@message_info')->name('message.message_info');
    Route::get('message_search',                 'MessageController@message_search')->name('message.message_search');
    Route::post('message_delete',                'MessageController@message_delete')->name('message.message_delete');
    Route::post('message_delete_one',            'MessageController@message_delete_one')->name('message.message_delete_one');
    Route::post('message_update',                'MessageController@message_update')->name('message.message_update');
});
