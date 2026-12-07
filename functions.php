<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

function argonEscape($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function argonOptions() { return \Widget\Options::alloc(); }
function argonAsset(string $path): string { return \Typecho\Common::url($path, argonOptions()->themeUrl); }
function argonUrl(array $row): string {
    $type = $row['type'] === 'page' ? 'page' : ($row['type'] === 'attachment' ? 'attachment' : 'post');
    return \Typecho\Router::url($type, $row, argonOptions()->index);
}
function argonPageUrl(int $cid): string {
    $db=\Typecho\Db::get();
    $row=$db->fetchRow($db->select('cid','type','slug')->from('table.contents')->where('cid = ?', $cid)->where('status = ?', 'publish'));
    return $row ? argonUrl($row) : argonOptions()->siteUrl;
}
function argonFields(int $cid): array {
    static $cache=[];
    if(!isset($cache[$cid])) {
        $db=\Typecho\Db::get(); $cache[$cid]=[];
        foreach($db->fetchAll($db->select()->from('table.fields')->where('cid = ?', $cid)) as $field) $cache[$cid][$field['name']]=$field[$field['type'].'_value'] ?? $field['str_value'];
    }
    return $cache[$cid];
}
function argonShuoshuoIds(): array {
    static $ids;
    if($ids===null) {
        $db=\Typecho\Db::get(); $ids=[];
        foreach($db->fetchAll($db->select('r.cid')->from('table.relationships r')->join('table.metas m','r.mid = m.mid')->where('m.slug = ?', 'shuoshuo')->where('m.type = ?', 'category')) as $r) $ids[(int)$r['cid']]=true;
    }
    return $ids;
}
function argonIsShuoshuo(int $cid): bool { return isset(argonShuoshuoIds()[$cid]); }
function argonCategories(): array {
    static $rows;
    if($rows===null){$db=\Typecho\Db::get();$rows=$db->fetchAll($db->select()->from('table.metas')->where('type = ?', 'category')->order('order',\Typecho\Db::SORT_ASC));}
    return $rows;
}
function argonCategoryUrl(array $row): string { return \Typecho\Router::url('category',$row,argonOptions()->index); }
function argonSummary(string $text,int $length=35): string {
    $text=preg_replace('/<!--.*?-->/s','',$text);
    $plain=trim(preg_replace('/\s+/u',' ',html_entity_decode(strip_tags($text),ENT_QUOTES,'UTF-8')));
    return mb_strlen($plain)>$length ? mb_substr($plain,0,$length).'…' : $plain;
}
function argonReadingStats(string $text): array {
    // Retain the original Argon word-count/read-time convention.
    preg_match_all('/<pre[^>]*>[\s\S]*?<code[^>]*>([\s\S]*?)<\/code>[\s\S]*?<\/pre>/i',$text,$blocks);
    $code=0;foreach($blocks[1] as $block)$code+=count(array_filter(preg_split('/\r\n|\n|\r/',$block),fn($line)=>trim($line)!==''));
    $text=preg_replace('/<(code|pre|style|script)\b[^>]*>[\s\S]*?<\/\1>/i','',$text);
    $text=html_entity_decode(preg_replace('/<[^>]+>/',' ',$text),ENT_QUOTES,'UTF-8');
    preg_match_all('/[\x{4e00}-\x{9fa5}]/u',$text,$cn);
    preg_match_all('/[a-zA-Z0-9_\x{0392}-\x{03c9}\x{0400}-\x{04FF}]+|[\x{4E00}-\x{9FFF}\x{3400}-\x{4dbf}\x{f900}-\x{faff}\x{3040}-\x{309f}\x{ac00}-\x{d7af}\x{0400}-\x{04FF}]+|[\x{00E4}\x{00C4}\x{00E5}\x{00C5}\x{00F6}\x{00D6}]+|\w+/u',$text,$en);
    $minutes=count($cn[0])/300+count($en[0])/160+$code/20;
    $label=$minutes<.3?'几秒读完':($minutes<1?'1 分钟内':($minutes<60?ceil($minutes).' 分钟':round($minutes/60,1).' 小时'));
    return [count($cn[0])+count($en[0])+$code,$label];
}
function argonThumbnail($archive): string {
    $fields=argonFields((int)$archive->cid);
    $thumbnail=(int)($fields['wp:_thumbnail_id']??0);
    if($thumbnail){$db=\Typecho\Db::get();$row=$db->fetchRow($db->select('text')->from('table.contents')->where('cid = ?', $thumbnail)->where('type = ?', 'attachment'));$data=json_decode($row['text']??'',true);if(!empty($data['path']))return \Typecho\Common::url($data['path'],argonOptions()->siteUrl);}
    if(($fields['wp:argon_first_image_as_thumbnail']??'')==='true' && preg_match('/<img[^>]+src=[\'\"]([^\'\"]+)/i',(string)$archive->text,$m)) return str_replace('http://blog.infinitech.top','https://blog.infinitech.top',$m[1]);
    return '';
}
function argonMeta($archive): void {
    $fields=argonFields((int)$archive->cid);
    $views=max(0,(int)($fields['wp:views']??0));
    [$words,$reading]=argonReadingStats((string)$archive->text);
    echo '<div class="post-meta"><span class="post-meta-detail"><i class="fa fa-bookmark-o" aria-hidden="true"></i> ';
    $archive->category(', ',true,'未分类');
    echo '</span><span class="post-meta-devide">|</span><span class="post-meta-detail"><i class="fa fa-eye" aria-hidden="true"></i> '.$views.'</span><span class="post-meta-devide">|</span><a class="post-meta-detail" href="'.argonEscape($archive->permalink).'#comments"><i class="fa fa-comments-o" aria-hidden="true"></i> '.(int)$archive->commentsNum.'</a><br><span class="post-meta-detail"><i class="fa fa-file-word-o" aria-hidden="true"></i> '.$words.' 字</span><span class="post-meta-devide">|</span><span class="post-meta-detail"><i class="fa fa-hourglass-end" aria-hidden="true"></i> '.argonEscape($reading).'</span></div>';
}
function themeConfig(\Typecho\Widget\Helper\Form $form) {
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text('bannerSubtitle',null,'翻书卧看云生处，一卷南华一盏灯','横幅副标题'));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text('sidebarSubtitle',null,'记忆，总会传承下去，无论是用何种方式。','侧栏格言'));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text('authorName',null,'Haley','侧栏作者名称'));
    $form->addInput(new \Typecho\Widget\Helper\Form\Element\Text('authorAvatar',null,'/wp-content/uploads/2025/02/tao.png','作者头像地址'));
}
