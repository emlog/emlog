<?php

/**
 * Emlog 扩展常量配置文件
 *
 * 用于单独存放可选系统配置项，默认全部注释，使用时取消对应配置项前的注释并修改值即可。
 *
 * @package EMLOG
 */

defined('EMLOG_ROOT') || exit('access denied!');

// 隐藏管理后台登录页面：替换为 8-16 位字母数字（不得包含特殊字符），启用后需通过 /admin/account.php?action=signin&s=abcd 登录
// const ADMIN_PATH_CODE = 'abcd';

// 禁用后台手动上传安装应用，禁止：true，允许：false
// const APP_UPLOAD_FORBID = true;

// 管理员（包括内容编辑）上传文件最大限制，单位：KB（不配置时默认最大 2G）
// const UPLOAD_MAX_SIZE = 1024000;

// 管理员（包括内容编辑）上传文件类型限制，设置文件名后缀，英文逗号分割
// const UPLOAD_ATT_TYPE = 'rar,zip,gif,jpg,jpeg,png,webp,txt,pdf,docx,doc,xls,xlsx,mp4,mp3';

// 使用 PDO 连接数据库，使用：true，不使用：false（默认使用 mysqli，不推荐使用 PDO）
// const USE_MYSQL_PDO = true;

// 上传图片、文件路径使用相对路径
// const UPLOAD_PATH_RELATIVE = true;

// 关闭文章自动保存，关闭：true，开启：false
// const ARTICLE_AUTOSAVE_OFF = true;

// 开启前台动态切换站点模板主题功能，开启：true，关闭：false（开启后可通过 ?theme=模板ID 切换）
// const SWITCH_TEMPLATE = true;

// 禁止后台导出数据库备份，禁止：true，允许：false
// const BACKUP_FORBID = true;

// 禁止后台导入数据库备份，禁止：true，允许：false
const IMPORT_FORBID = false;

// 开启严格校验 CSRF Token（开启后若服务器 session 异常导致 token 为空也会拦截请求），开启：true，关闭：false
const STRICT_TOKEN_CHECK = false;
