<?php

/**
 * Configuration item
 * @package EMLOG
 * 
 */

class Option
{
    const EMLOG_VERSION = 'pro 2.6.38';
    const EMLOG_DB_VERSION = 101;
    const EMLOG_VERSION_TIMESTAMP = 1795704460;
    const UPLOADFILE_PATH = '../content/uploadfile/';
    const UPLOADFILE_FULL_PATH = EMLOG_ROOT . '/content/uploadfile/';

    static function get($option)
    {
        $CACHE = Cache::getInstance();
        $options_cache = $CACHE->readCache('options');

        switch ($option) {
            case 'active_plugins':
            case 'widget_title':
            case 'custom_widget':
            case 'widgets1':
                if (!empty($options_cache[$option])) {
                    return @unserialize($options_cache[$option]);
                }
                return [];
            case 'blogurl':
                if ($options_cache['detect_url'] == 'y') {
                    return realUrl();
                }
                return $options_cache['blogurl'];
            case 'favicon':
                if (!empty($options_cache['favicon'])) {
                    return getFileUrl($options_cache['favicon']);
                }
                return '';
            case 'posts_name':
                if (empty($options_cache['posts_name'])) {
                    return '文章';
                }
                return $options_cache['posts_name'];
            case 'twitter_name':
                if (empty($options_cache['twitter_name'])) {
                    return '微语';
                }
                return $options_cache['twitter_name'];
            case 'language':
                if (empty($options_cache['language'])) {
                    return 'zh_CN';
                }
                return $options_cache['language'];
            default:
                return isset($options_cache[$option]) ? $options_cache[$option] : '';
        }
    }

    /**
     * 判断指定菜单项是否在管理面板中隐藏
     *
     * @param string $menu 菜单标识名，如 'twitter'
     * @return bool
     */
    static function isMenuHidden($menu)
    {
        return self::get('hide_menu_' . $menu) === 'y';
    }

    /** 
     * 获取路由表
     * reg_0、reg_1、reg_2、reg_3 分别对应SEO设置中4种文章链接模式
     */
    static function getRoutingTable()
    {
        return [
            [
                'model'  => 'calendar',
                'method' => 'generate',
                'reg_0'  => '|^.*/\?action=cal|',
            ],
            [
                'model'  => 'Log_Controller',
                'method' => 'displayContent',
                'reg_0'  => '|^.*/\?(post)=(\d+)(&(comment-page)=(\d+))?([\?&].*)?$|',
                'reg_1'  => '|^.*/(post)-(\d+)\.html(/(comment-page)-(\d+))?/?([\?&].*)?$|',
                'reg_2'  => '|^.*/(post)/(\d+)(/(comment-page)-(\d+))?/?$|',
                'reg_3'  => '|^/?!/posts([^\./\?=]+)(\.html)?(/(comment-page)-(\d+))?/?([\?&].*)?$|',
            ],
            [
                'model'  => 'Record_Controller',
                'method' => 'display',
                'reg_0'  => '|^.*/\?(record)=(\d{6,8})(&(page)=(\d+))?([\?&].*)?$|',
                'reg'    => '|^.*/(record)/(\d{6,8})/?((page)/(\d+))?/?([\?&].*)?$|',
            ],
            [
                'model'  => 'Sort_Controller',
                'method' => 'display',
                'reg_0'  => '|^.*/\?(sort)=(\d+)(&(page)=(\d+))?([\?&].*)?$|',
                'reg'    => '|^.*/(sort)/([^\./\?=]+)/?((page)/(\d+))?/?([\?&].*)?$|',
            ],
            [
                'model'  => 'Tag_Controller',
                'method' => 'display',
                'reg_0'  => '|^.*/\?(tag)=([^&]+)(&(page)=(\d+))?([\?&].*)?$|',
                'reg'    => '|^.*/(tag)/([^/?]+)/?((page)/(\d+))?/?([\?&].*)?$|',
            ],
            [
                'model'  => 'Author_Controller',
                'method' => 'display',
                'reg_0'  => '|^.*/\?(author)=(\d+)(&(page)=(\d+))?([\?&].*)?$|',
                'reg'    => '|^.*/(author)/(\d+)/?((page)/(\d+))?/?([\?&].*)?$|',
            ],
            [
                'model'  => 'Log_Controller',
                'method' => 'display',
                'reg_0'  => '|^.*/\?(page)=(\d+)([\?&].*)?$|',
                'reg'    => '|^.*/(page)/(\d+)/?([\?&].*)?$|',
            ],
            [
                'model'  => 'Search_Controller',
                'method' => 'display',
                'reg_0'  => '|^.*/\?(keyword)=([^/&]+)(&(page)=(\d+))?([\?&].*)?$|',
            ],
            [
                'model'  => 'Log_Controller',
                'method' => 'index',
                'reg_0'  => '|^.*/\?(action)=([a-z]+)([\?&].*)?$|',
            ],
            [
                'model'  => 'Plugin_Controller',
                'method' => 'loadPluginShow',
                'reg_0'  => '|^.*/\?(plugin)=([\w\-]+).*([\?&].*)?$|',
            ],
            [
                'model'  => 'User_Controller',
                'method' => 'index',
                'reg_0'  => '|\/(user)(?:\/([\w\-]+))?|',
            ],
            [
                'model'  => 'User_Controller',
                'method' => 'index',
                'reg_0'  => '|^.*/\?(uc)=(\w+)([\?&].*)?$|',
            ],
            [
                'model'  => 'Plugin_Controller',
                'method' => 'loadPluginShow',
                'reg_0'  => '|\/(plugin)/([\w\-]+)|',
            ],
            [
                'model'  => 'Log_Controller',
                'method' => 'display',
                'reg_0'  => '|\/posts(\?.*)?|',
            ],
            [
                'model'  => 'Log_Controller',
                'method' => 'displayContent',
                'reg_0'  => '|^.*?/([^/\.=\?]+)(\.html)?(/(comment-page)-(\d+))?/?([\?&].*)?$|',
            ],
            [
                'model'  => 'Api_Controller',
                'method' => 'starter',
                'reg_0'  => '|^.*/\?(rest-api)=(\w+)([\?&].*)?$|',
            ],
            [
                'model'  => 'Download_Controller',
                'method' => 'index',
                'reg_0'  => '|^.*/\?(resource_alias)=(\w+)(&(resource_filename)=([^&]+))?.*$|',
            ],
            [
                'model'  => 'Log_Controller',
                'method' => 'display',
                'reg_0'  => '|^/?([\?&].*)?$|',
            ],
        ];
    }

    static function getAll()
    {
        $CACHE = Cache::getInstance();
        $options_cache = $CACHE->readCache('options');
        $options_cache['site_title'] = $options_cache['site_title'] ?: $options_cache['blogname'];
        $options_cache['site_description'] = $options_cache['site_description'] ?: $options_cache['bloginfo'];
        if (empty($options_cache['emkey'])) {
            $options_cache['site_title'] = _lang('un_licensed') . $options_cache['site_title'];
        }
        return $options_cache;
    }

    static function getAttType()
    {
        return explode(',', self::get('att_type'));
    }

    static function getAttMaxSize()
    {
        return self::get('att_maxsize') * 1024;
    }

    static function getAdminAttType()
    {
        if (defined('UPLOAD_ATT_TYPE')) {
            return explode(',', UPLOAD_ATT_TYPE);
        } else {
            return [
                'rar',
                'zip',
                '7z',
                'gz',
                'gif',
                'jpg',
                'jpeg',
                'png',
                'webp',
                'avif',
                'ico',
                'txt',
                'pdf',
                'docx',
                'doc',
                'xls',
                'xlsx',
                'csv',
                'key',
                'ppt',
                'pptx',
                'mp3',
                'wav',
                'mp4',
                'mkv',
                'mov',
                'wmv',
                'webm',
                'avi',
                'exe',
                'apk',
            ];
        }
    }

    static function getAdminAttMaxSize()
    {
        return (defined('UPLOAD_MAX_SIZE') ? UPLOAD_MAX_SIZE : 2097152) * 1024;
    }

    static function getWidgetTitle()
    {
        return [
            'blogger'     => _lang('widget_blogger'),
            'calendar'    => _lang('widget_calendar'),
            'tag'         => _lang('widget_tag'),
            'twitter'     => _lang('widget_twitter'),
            'sort'        => _lang('widget_sort'),
            'archive'     => _lang('widget_archive'),
            'newcomm'     => _lang('widget_new_comm'),
            'newlog'      => _lang('widget_new_log'),
            'hotlog'      => _lang('widget_hot_log'),
            'link'        => _lang('widget_link'),
            'search'      => _lang('widget_search'),
            'custom_text' => _lang('widget_custom')
        ];
    }

    static function getDefWidget()
    {
        return ['blogger', 'newcomm', 'link', 'search'];
    }

    static function getDefPlugin()
    {
        return ['tips/tips.php', 'tpl_options/tpl_options.php'];
    }

    /**
     * Update configuration options
     * @param $name
     * @param $value
     * @param $isSyntax is the update value is an expression
     */
    static function updateOption($name, $value, $isSyntax = false)
    {
        $DB = Database::getInstance();
        $value = $isSyntax ? $value : "'$value'";
        $sql = 'INSERT INTO ' . DB_PREFIX . "options (option_name, option_value) values ('$name', $value) ON DUPLICATE KEY UPDATE option_value=$value, option_name='$name'";
        $DB->query($sql);
    }
}
