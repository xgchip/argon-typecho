<?php
/**
 * 文章归档
 * @package custom
 */
if(!defined('__TYPECHO_ROOT_DIR__'))exit;$this->need('header.php');$db=\Typecho\Db::get();$posts=$db->fetchAll($db->select('cid','title','slug','type','created')->from('table.contents')->where('type = ?','post')->where('status = ?','publish')->order('created',\Typecho\Db::SORT_DESC)); ?>
<article class="post post-full card bg-white shadow-sm border-0"><header class="post-header text-center"><h1 class="post-title"><?php $this->title(); ?></h1></header><div class="post-content" id="post_content"><?php $this->content(); ?>
<?php $month='';foreach($posts as $post):$date=new \Typecho\Date($post['created']);$current=$date->format('Y 年 m 月');if($current!==$month):if($month!=='')echo '</ul>';$month=$current;?><h2 class="archive-month"><?php echo argonEscape($month); ?></h2><ul class="archive-list"><?php endif;?><li><time><?php echo $date->format('m-d'); ?></time><a href="<?php echo argonEscape(argonUrl($post)); ?>"><?php echo argonEscape($post['title']); ?></a></li><?php endforeach;if($month!=='')echo '</ul>'; ?></div></article>
<?php $this->need('footer.php'); ?>
