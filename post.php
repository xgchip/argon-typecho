<?php if(!defined('__TYPECHO_ROOT_DIR__'))exit;$this->need('header.php'); ?>
<article class="post post-full card bg-white shadow-sm border-0" id="post-<?php $this->cid(); ?>"><header class="post-header text-center"><h1 class="post-title"><?php $this->title(); ?></h1><?php argonMeta($this); ?></header><div class="post-content" id="post_content"><?php $this->content(); ?></div><div class="additional-content-after-post"><p>文章作者：<?php $this->author(); ?></p><p>文章链接：<a href="<?php $this->permalink(); ?>"><?php $this->permalink(); ?></a></p></div></article>
<?php $this->need('comments.php'); ?>
<nav class="post-neighbors card bg-white shadow-sm border-0" aria-label="相邻文章"><div><?php $this->thePrev('%s','没有更早的文章'); ?></div><div><?php $this->theNext('%s','没有更新的文章'); ?></div></nav>
<?php $this->need('footer.php'); ?>
