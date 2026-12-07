# Argon for Typecho · 云栖悟适配版

基于 [solstice23/argon-theme](https://github.com/solstice23/argon-theme) WordPress Argon 1.3.5 的 Typecho 适配版本。已在 Typecho 1.3.0 / PHP 8.0 上部署验证。

演示：[云栖悟](https://blog.infinitech.top/)。本项目为独立移植版本，与上游官方 Typecho 支持无关。

## 功能

紫色渐变横幅、侧栏、双列瀑布流文章卡片、说说、相册、归档、文章目录、图片查看、搜索、夜间模式和阅读设置。评论使用 Typecho 原生接口；阅读偏好只保存在访客浏览器。

## 安装

1. 下载本仓库 ZIP，解压并将目录重命名为 `argon`。
2. 上传到 Typecho 的 `usr/themes/argon`，确认 `index.php` 直接位于该目录下。
3. 在后台“控制台 → 外观”启用主题，在“设置外观”修改作者、头像和副标题。
4. 需要原演示效果时，将阅读设置中的首页文章数设置为 10。

需要 PHP 8.0 或更新版本、mbstring 扩展及 Typecho 1.3。本仓库仅含主题，不含网站文章、照片、数据库、账户配置或 NAS 部署脚本。

## 当前适配范围

这是云栖悟从 WordPress 迁移后使用的第一版主题，导航保留了原站内容 ID，尚未实现通用菜单编辑器。其他站点安装后，请先按自己的内容调整以下位置：

- `header.php`：说说 140、相册 78、相册子页 65/190/160、归档 79、关于 2。
- `sidebar.php`：侧栏推荐内容 147/60/27/20，以及归档 79。不存在的 ID 会退回首页。
- `sidebar.php` 和 `functions.php`：默认作者名和头像路径来自演示站，可在后台主题设置覆盖。头像文件不随仓库发布。
- 说说按分类 slug `shuoshuo` 识别；为说说页面选择“说说”自定义模板。
- 相册使用“相册”自定义模板，读取自定义字段 `wp:_photos_directories`（逗号分隔目录名，默认 `photos`），图片放在网站根目录 `wp-content/uploads/<目录名>/`。只允许字母、数字、下划线、连字符目录名。
- 归档页选择“归档”自定义模板。对应模板文件保留 `legacy-` 名称以兼容迁移后的页面。
- 缩略图、历史阅读数等兼容字段使用 `wp:_thumbnail_id`、`wp:argon_first_image_as_thumbnail`、`wp:views`。没有这些字段的普通文章仍可显示，但不会自动获得 WordPress 的历史数据。阅读数为迁移记录，不会自动累加。
- `functions.php` 保留演示站图片 HTTP 地址升级到 HTTPS 的兼容规则，其他站点可改为自己的地址。

主题不执行 WordPress 的 PHP 或 AJAX 业务逻辑，也不包含 WordPress 到 Typecho 的迁移工具。原站已失效的“风味鸡汤”工具未移植。

## 验证

部署版本检查了 56 个公开内容地址、搜索、分页、草稿隔离、404 和静态资源，并进行了桌面及手机布局、菜单、夜间模式和相册浏览检查。其他 Typecho/PHP 版本和全新安装站点尚未完整验证。

## 许可与来源

原 Argon 作者：solstice23。原 CSS 与静态资源来自 Argon 1.3.5；Typecho PHP 模板、布局适配和原生交互于 2026-12-07 添加。

主题及适配代码采用 **GPL-3.0**，完整条款见 [LICENSE](LICENSE)。使用与再发布请保留原作者署名。第三方字体和库保持原许可，见 [THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md)。`assets/` 仅保留实际加载的合并样式和它引用的字体、图片；移除了未使用的 WordPress 脚本、编辑器资源和构建报告。
