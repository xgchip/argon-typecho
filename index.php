<?php
/**
 * 原 WordPress Argon 主题的 Typecho 适配版，保留原站视觉与本地资源。
 * @package Argon for Typecho
 * @author solstice23 / 云栖悟适配
 * @version 1.0.0
 * @link https://github.com/solstice23/argon-theme
 */
if(!defined('__TYPECHO_ROOT_DIR__'))exit;
$hasPosts=$this->have();
$this->need('header.php');
if(!$this->is('index')): ?>
<header class="archive-heading card bg-white shadow-sm border-0 feed-item"><h1><?php $this->archiveTitle(['category'=>'分类：%s','search'=>'搜索：%s','tag'=>'标签：%s','author'=>'作者：%s'],'',''); ?></h1></header>
<?php endif; ?>
<?php while($this->next()): ?>
<?php if(argonIsShuoshuo((int)$this->cid)): ?>
<article class="feed-item shuoshuo-preview-container card bg-white shadow-sm border-0" id="post-<?php $this->cid(); ?>">
<?php if(!str_starts_with((string)$this->title,'说说 · ')): ?><a class="shuoshuo-title" href="<?php $this->permalink(); ?>"><?php $this->title(); ?></a><?php endif; ?>
<div class="shuoshuo-content"><?php $this->content(); ?></div>
<div class="shuoshuo-preview-meta"><i class="fa fa-calendar-o" aria-hidden="true"></i> <?php $this->date('n 月 d 日, Y'); ?><span class="post-meta-devide">|</span><i class="fa fa-clock-o" aria-hidden="true"></i> <?php $this->date('H:i'); ?></div>
<a class="shuoshuo-preview-link btn btn-outline-primary btn-icon-only rounded-circle" href="<?php $this->permalink(); ?>" aria-label="阅读这条说说"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></article>
<?php else:$thumbnail=argonThumbnail($this); ?>
<article class="feed-item post card bg-white shadow-sm border-0 post-preview post-preview-layout-2" id="post-<?php $this->cid(); ?>"><header class="post-header <?php echo $thumbnail?'post-header-with-thumbnail':''; ?>"><?php if($thumbnail):?><a href="<?php $this->permalink(); ?>"><img class="post-thumbnail" src="<?php echo argonEscape($thumbnail); ?>" alt="<?php echo argonEscape($this->title); ?>" loading="lazy"></a><?php endif; ?></header><div class="post-content-container"><a class="post-title" href="<?php $this->permalink(); ?>"><?php $this->title(); ?></a><div class="post-content"><?php if($this->hidden): ?>这篇文章受密码保护，输入密码才能阅读。<?php else: echo argonEscape(argonSummary((string)$this->text)); endif; ?></div><?php argonMeta($this); ?></div></article>
<?php endif; endwhile; ?>
<?php if(!$hasPosts): ?><section class="card bg-white shadow-sm border-0 empty-state feed-item"><h2>这里还没有内容</h2><p>换一个关键词试试，或返回首页继续阅读。</p><a href="<?php $this->options->siteUrl(); ?>">返回首页</a></section><?php endif; ?>
<nav class="feed-bottom pagination-container" aria-label="文章分页"><?php $this->pageNav('上一页','下一页',2,'…'); ?></nav>
<?php $this->need('footer.php'); ?>
