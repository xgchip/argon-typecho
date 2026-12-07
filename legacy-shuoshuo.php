<?php
/**
 * 说说
 * @package custom
 */
if(!defined('__TYPECHO_ROOT_DIR__'))exit;$this->need('header.php');$db=\Typecho\Db::get();$posts=$db->fetchAll($db->select('c.*')->from('table.contents c')->join('table.relationships r','c.cid = r.cid')->join('table.metas m','r.mid = m.mid')->where('m.slug = ?','shuoshuo')->where('c.status = ?','publish')->order('c.created',\Typecho\Db::SORT_DESC)); ?>
<article class="post post-full card bg-white shadow-sm border-0"><header class="post-header text-center"><h1 class="post-title"><?php $this->title(); ?></h1></header><div class="post-content shuoshuo-stream" id="post_content"><?php $this->content();foreach($posts as $post):?><section class="shuoshuo-entry"><h2><a href="<?php echo argonEscape(argonUrl($post)); ?>"><?php echo argonEscape($post['title']); ?></a></h2><time><?php echo (new \Typecho\Date($post['created']))->format('Y-m-d H:i'); ?></time><div><?php echo \Typecho\Common::removeXSS($post['text']); ?></div></section><?php endforeach;?></div></article>
<?php $this->need('comments.php');$this->need('footer.php'); ?>
