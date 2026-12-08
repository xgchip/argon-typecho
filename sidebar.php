<?php if(!defined('__TYPECHO_ROOT_DIR__'))exit;
$db=\Typecho\Db::get(); $shuoshuoIds=argonShuoshuoIds();
$postCount=(int)$db->fetchObject($db->select(['COUNT(*)'=>'n'])->from('table.contents')->where('type = ?','post')->where('status = ?','publish'))->n;
$shuoshuoCount=0;foreach($db->fetchAll($db->select('cid')->from('table.contents')->where('type = ?','post')->where('status = ?','publish'))as $r)if(isset($shuoshuoIds[(int)$r['cid']]))$shuoshuoCount++;
$categories=argonCategories(); $normalCategories=array_filter($categories,fn($c)=>$c['slug']!=='shuoshuo');
$tagCount=(int)$db->fetchObject($db->select(['COUNT(*)'=>'n'])->from('table.metas')->where('type = ?','tag'))->n;
$avatar=$this->options->authorAvatar ?: '/wp-content/uploads/2025/02/tao.png';
if(str_starts_with($avatar,'/'))$avatar=\Typecho\Common::url($avatar,$this->options->siteUrl);
?>
<aside id="leftbar" class="leftbar widget-area" aria-label="博客侧栏">
<div id="leftbar_part1" class="widget card bg-white shadow-sm border-0"><div class="leftbar-banner card-body"><span class="leftbar-banner-title text-white"><?php $this->options->title(); ?></span><span class="leftbar-banner-subtitle text-white"><?php echo argonEscape($this->options->sidebarSubtitle ?: '记忆，总会传承下去，无论是用何种方式。'); ?></span></div>
<ul id="leftbar_part1_menu" class="leftbar-menu"><li class="leftbar-menu-item"><a href="<?php echo argonEscape(argonPageUrl(147)); ?>">胡适过寿，妻训戒酒</a></li><li class="leftbar-menu-item"><details><summary>我的小学</summary><ul class="native-submenu"><li><a href="<?php echo argonEscape(argonPageUrl(60)); ?>">我的小学</a></li><li><a href="<?php echo argonEscape(argonPageUrl(27)); ?>">一个音乐</a></li></ul></details></li><li class="leftbar-menu-item"><a href="<?php echo argonEscape(argonPageUrl(20)); ?>">好看的壁纸</a></li></ul>
<div class="card-body text-center leftbar-search-button"><button class="btn btn-secondary btn-sm btn-block border-0 sidebar-search" aria-controls="search-dialog" aria-haspopup="dialog" aria-expanded="false"><i class="fa fa-search" aria-hidden="true"></i> 搜索</button></div></div>
<div id="leftbar_part2" class="widget card bg-white shadow-sm border-0"><div id="leftbar_part2_inner" class="card-body"><div id="leftbar_tab_overview" class="text-center"><div id="leftbar_overview_author_image" class="rounded-circle shadow-sm" style="background-image:url('<?php echo argonEscape($avatar); ?>')" role="img" aria-label="作者头像"></div><h6 id="leftbar_overview_author_name"><?php echo argonEscape($this->options->authorName ?: 'Haley'); ?></h6>
<nav class="site-state" aria-label="站点统计"><div class="site-state-item"><a href="<?php echo argonEscape(argonPageUrl(79)); ?>"><span class="site-state-item-count"><?php echo $postCount-$shuoshuoCount; ?></span><span class="site-state-item-name">文章</span></a></div><div class="site-state-item"><button data-toggle-categories aria-expanded="false" aria-controls="sidebar-categories"><span class="site-state-item-count"><?php echo count($normalCategories); ?></span><span class="site-state-item-name">分类</span></button></div><div class="site-state-item"><span class="site-state-item-count"><?php echo $tagCount; ?></span><span class="site-state-item-name">标签</span></div></nav>
<ul id="sidebar-categories" hidden><?php foreach($categories as $c):?><li><a href="<?php echo argonEscape(argonCategoryUrl($c)); ?>"><?php echo argonEscape($c['name']); ?></a></li><?php endforeach;?></ul></div>
<section id="article-toc" hidden><h6>文章目录</h6><nav aria-label="文章目录"></nav></section></div></div>
</aside>
