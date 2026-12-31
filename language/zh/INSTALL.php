<?php
// 由Ronaddari依据英文版汉化并润色
// 2022年4月开始，2022年6月汉化完毕


//NAVIGATION:
//{IDs_0001} 通用变量
//{IDs_0002} 介绍
//{IDs_0003} 更新
//{IDs_0004} 最低需求测试
//{IDs_0005} 链接数据库
//{IDs_0006} 链接数据库结果
//{IDs_0007} 数据库创建
//{IDs_0008} 创建账户
//{IDs_0009} 完成安装
//{IDs_0010} 安装摘要
//{IDs_0011} 消息
//{IDs_0012} 介绍

//{IDs_0001} 通用变量
$LNG['game_name']                                    = '新星';
$LNG['nav_lang']                                     = '语言';
$LNG['footer_up']                                    = '回到顶部';
$LNG['back']                                         = '返回';
$LNG['continue']                                     = '下一步';
$LNG['login']                                        = '登录到管理员控制面板';
$LNG['title_install']                                = '安装程序';
$LNG['previous']                                     = '';
$LNG['next']                                         = '';
//{IDs_0002} 介绍
$LNG['intro_install']                                = '安装';
$LNG['intro_welcome']                                = '欢迎来到'.$LNG['game_name'].'！';
$LNG['intro_text']                                   = ''.$LNG['game_name'].'开发自2Moons v1.8版，有基于浏览器的最好的引擎之一。'.$LNG['game_name'].'是目前最稳定和最有潜力的引擎。我们希望'.$LNG['game_name'].'的优点会远超您的想象。如果您有任何问题请联系我们。'.$LNG['game_name'].'是一个开源项目，并在GNU GPL v3的许可下进行分发。在安装前将进行一个快速测试，以确保您的服务器环境符合最低要求。';
//{IDs_0003} 更新
$LNG['upgrade_title']                                = '升级';
$LNG['upgrade_header']                               = '数据库升级向导';
$LNG['upgrade_text']                                 = '您已经安装了'.$LNG['game_name'].'仅仅想更新它？在这里你可以仅靠几下点击就更新数据库！';
$LNG['upgrade_success']                              = '数据库已经成功更新到了版本:%s.';
$LNG['upgrade_nothingtodo']                          = '无需任何操作，数据库的版本为:%s.';
$LNG['upgrade_available']                            = '更新可用，当前数据库可从版本%s更新至版本%s。';
$LNG['upgrade_notavailable']                         = '%s是当前最新版的数据库！';
//{IDs_0004} 最低需求测试
$LNG['req_head']                                     = '必须组件';
$LNG['req_text']                                     = '在继续安装之前'.$LNG['game_name'].'将检查服务器的配置环境是否符合'.$LNG['game_name'].'使用的最低需求。请仔细阅读结果，在所有的验证完成前请不要继续安装。如果您想使用下列模块的所有功能，您必须保证验证通过。';
$LNG['req_requirements']                             = '要求';
$LNG['req_status']                                   = '状态';
$LNG['reg_yes']                                      = '是';
$LNG['reg_no']                                       = '否';
$LNG['reg_writable']                                 = '(CHMOD 777)';
$LNG['reg_not_writable']                             = '没有写入权限';
$LNG['reg_file']                                     = '文件"%s"是否可写?';
$LNG['reg_dir']                                      = '文件夹"%s"是否可写?';
$LNG['req_php_need']                                 = '符合要求的PHP版本';
$LNG['req_php_need_desc']                            = 'php是一种web后台语言，'.$LNG['game_name'].'的后台是由php写成的。正常运行需要PHP v5.6-8.0之间的版本。';
$LNG['reg_gd_need']                                  = '符合要求的"gdlib"图形库版本';
$LNG['reg_gd_desc']                                  = '"gdlib"图形库负责动态图像生成。如果没有这个库，一些软件功能就不可能实现。';
$LNG['reg_pdo_active']                               = '"PDO"扩展支持';
$LNG['reg_pdo_desc']                                 = '您的PHP必须支持PDO扩展';
$LNG['reg_json_need']                                = '"JSON"扩展是否支持?';
$LNG['reg_iniset_need']                              = 'PHP的"ini_set"功能是否启用?';
$LNG['reg_global_need']                              = '"register_globals"参数禁用?';
$LNG['reg_global_desc']                              = ''.$LNG['game_name'].'可以在这个参数启用的情况下工作，但是为了安全考虑，推荐禁用register_globals在PHP设置内。';
$LNG['req_ftp_head']                                 = 'FTP';
$LNG['req_ftp_desc']                                 = '请输入FTP详细信息，以便安装程序自动修复错误。此外还可以手动分配权限。';
$LNG['req_ftp_host']                                 = 'FTP服务器';
$LNG['req_ftp_username']                             = 'FTP登录';
$LNG['req_ftp_password']                             = 'FTP密码';
$LNG['req_ftp_dir']                                  = 'FTP内'.$LNG['game_name'].'的路径';
$LNG['req_ftp_send']                                 = '设置权限为CHMOD 777';
$LNG['req_ftp_error_data']                           = '无法使用提供的凭据链接到FTP服务器！';
$LNG['req_ftp_error_dir']                            = '指定的文件夹不正确！';
//{IDs_0005} 链接数据库
$LNG['step1_head']                                   = '设置数据库链接';
$LNG['step1_text']                                   = ''.$LNG['game_name'].'可以安装在服务器上，但是您必须指定数据库的访问设置。如果您不知道数据库的访问设置，请向您的主机提供商资讯，或与'.$LNG['game_name'].'技术支持部门联系得以参考。请在继续之前仔细检查。';
$LNG['step1_mysql_server']                           = '数据库服务器地址';
$LNG['step1_mysql_port']                             = '数据库服务器端口';
$LNG['step1_mysql_dbuser']                           = '数据库用户登录名';
$LNG['step1_mysql_dbpass']                           = '数据库用户密码';
$LNG['step1_mysql_dbname']                           = '数据库名称';
$LNG['step1_mysql_prefix']                           = '表前缀';
//{IDs_0006} 链接数据库结果
$LNG['step2_prefix_invalid']                         = '数据库前缀只能包含字母数字字符和下划线';
$LNG['step2_db_no_dbname']                           = '未指定数据库名称。';
$LNG['step2_db_too_long']                            = '指定的表前缀过长，最长为36字符。';
$LNG['step2_db_con_fail']                            = '未发现数据库链接，详情如下。';
$LNG['step2_config_exists']                          = '文件config.php已存在。';
$LNG['step2_conf_op_fail']                           = '文件config.php未配置写入权限。';
$LNG['step2_db_done']                                = '已建立与数据库的链接。';
//{IDs_0007} 数据库创建
$LNG['step3_head']                                   = '创建数据库表';
$LNG['step3_text']                                   = '创建并填充数据库表。继续完成最后一步即可完成'.$LNG['game_name'].'的安装！';
$LNG['step3_db_error']                               = '未能在数据库中创建以下表:';
//{IDs_0008} 创建账户
$LNG['step4_head']				                     = '管理员账户';
$LNG['step4_text']				                     = '安装向导选择将为您创建一个管理员账户。请在下面填写您的账户名称、密码与邮件地址。';
$LNG['step4_admin_name']		                     = '管理员账户的名称:';
$LNG['step4_admin_name_desc']	                     = '输入一个长度为3-20字符的用户名';
$LNG['step4_admin_pass']		                     = '管理员密码:';
$LNG['step4_admin_pass_desc']	                     = '输入一个长度为6-30字符的密码';
$LNG['step4_admin_mail']		                     = '邮件联系地址:';
//{IDs_0009} 完成安装
$LNG['step6_head']                                   = '祝贺您，已完成'.$LNG['game_name'].'的设置:)';
$LNG['step6_text']                                   = '如果您点击下面的按钮，您将会被重定向至管理员面板。您可以花些时间熟悉可用的设置。在开始游戏前，请删除或重命名文件"includes/ENABLE_INSTALL_TOOL"，只要这个文件存在，您的游戏就有被黑客攻击的潜在风险。';
$LNG['step8_need_fields']                            = '您必须填写所有字段。';
//{IDs_0010} 安装摘要
$LNG['sql_close_reason']                             = '服务器当前不可用';
$LNG['sql_welcome']                                  = '欢迎来到'.$LNG ['game_name'].'！';
//{IDs_0011} 消息
$LNG['locked_upgrade']                               = '数据库需要升级！如需激活升级进程,你必须创建一个名为"ENABLE_INSTALL_TOOL"的文件在 "include" 文件夹。文件内容可以为空但文件名必须大写并且不带扩展名。';
$LNG['locked_install']                               = '安装程序已经锁定！请在"includes"文件夹中创建一个文件名为"ENABLE_INSTALL_TOOL"的文件。文件内容可以为空但文件名必须大写并且不带扩展名。为了安全考虑,强烈建议您在安装完成后重命名或者删除该文件。出于可靠性考虑，您可以删除整个"install"文件夹。';
//{IDs_0012} 介绍
$LNG['carousel_project_head']                        = '计划.';
$LNG['carousel_project_text']                        = '这个游戏基于2Moons v1.8版。我们改进了超过30%的代码！ ';
$LNG['carousel_mods_head']                           = '修改。';
$LNG['carousel_mods_text']                           = '我们已经开发了超过15个新的修改并且重写了超过10个！';
$LNG['carousel_design_head']                         = '响应性设计。';
$LNG['carousel_design_text']                         = '我们使用了广泛的引导。';
$LNG['carousel_support_head']                        = '积极支持。';
$LNG['carousel_support_text']                        = '支持基于2Moons论坛和github的项目。';
$LNG['carousel_version_info_head']                   = '一些新的机制?';
$LNG['carousel_version_info_text']                   = '当然，但是为了体验他，您必须安装游戏！ :) ';