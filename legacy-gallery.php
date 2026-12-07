<?php
/**
 * 相册
 * @package custom
 */
if(!defined('__TYPECHO_ROOT_DIR__'))exit;$this->need('header.php');
$fields=argonFields((int)$this->cid);$albums=array_filter(array_map('trim',explode(',',str_replace('，',',',$fields['wp:_photos_directories']??'photos')))); ?>
<article class="post post-full card bg-white shadow-sm border-0"><header class="post-header text-center"><h1 class="post-title"><?php $this->title(); ?></h1></header><div class="post-content" id="post_content"><?php $this->content(); ?>
<?php foreach($albums as $album):if(!preg_match('/^[\pL\pN_-]+$/u',$album))continue;$directory=__TYPECHO_ROOT_DIR__.'/wp-content/uploads/'.$album;if(!is_dir($directory))continue;$images=array_values(array_filter(scandir($directory),fn($name)=>is_file($directory.'/'.$name)&&preg_match('/\.(jpe?g|png|gif|webp|avif)$/i',$name))); ?>
<h2><?php echo argonEscape($album); ?></h2><div class="gallery-grid"><?php foreach($images as $image):$url=\Typecho\Common::url('/wp-content/uploads/'.rawurlencode($album).'/'.rawurlencode($image),$this->options->siteUrl);?><a href="<?php echo argonEscape($url); ?>"><img src="<?php echo argonEscape($url); ?>" alt="<?php echo argonEscape(pathinfo($image,PATHINFO_FILENAME)); ?>" loading="lazy"></a><?php endforeach; ?></div><?php endforeach; ?></div></article>
<?php $this->need('comments.php');$this->need('footer.php'); ?>
