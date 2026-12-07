<?php if(!defined('__TYPECHO_ROOT_DIR__'))exit;$this->need('header.php'); ?>
<article class="post post-full card bg-white shadow-sm border-0"><header class="post-header text-center"><h1 class="post-title"><?php $this->title(); ?></h1></header><div class="post-content" id="post_content"><?php $this->content(); ?></div></article>
<?php $this->need('comments.php');$this->need('footer.php'); ?>
