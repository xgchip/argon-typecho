<?php if(!defined('__TYPECHO_ROOT_DIR__'))exit; ?>
<!doctype html>
<html lang="zh-CN" class="immersion-color banner-mini toolbar-blur article-header-style-1">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=5">
<meta name="theme-color" content="#5e72e4">
<title><?php $this->archiveTitle(['category'=>'分类 %s','search'=>'搜索 %s','tag'=>'标签 %s','author'=>'%s 的文章'],'',' – '); $this->options->title(); ?></title>
<script>try{var s=JSON.parse(localStorage.getItem('yunqiwu-argon')||'{}');if(s.dark===true||s.dark==='auto'&&matchMedia('(prefers-color-scheme:dark)').matches)document.documentElement.classList.add('darkmode');if(s.color)document.documentElement.style.setProperty('--themecolor',s.color)}catch(e){}</script>
<link rel="stylesheet" href="<?php echo argonEscape(argonAsset('assets/argon_css_merged.css')); ?>">
<link rel="stylesheet" href="<?php echo argonEscape(argonAsset('style.css')); ?>">
<link rel="stylesheet" href="<?php echo argonEscape(argonAsset('typecho.css')); ?>?v=20261208">
<?php $this->header('generator=&template=&pingback=&xmlrpc=&wlw='); ?>
</head>
<body class="<?php echo $this->is('index')?'home blog':'single'; ?> argon-typecho">
<a class="skip-link" href="#main">跳到正文</a>
<dialog id="search-dialog" class="search-dialog" aria-labelledby="search-title">
<div class="search-dialog-heading"><h2 id="search-title">搜索文章</h2><button type="button" data-close-search aria-label="关闭搜索">×</button></div>
<form id="site-search" class="site-search" role="search" method="get" action="<?php $this->options->siteUrl(); ?>"><label class="sr-only" for="search-keyword">搜索关键字</label><input id="search-keyword" type="search" name="s" placeholder="输入关键词…" required><button type="submit"><i class="fa fa-search" aria-hidden="true"></i><span>搜索</span></button></form>
</dialog>
<nav id="navbar-main" class="navbar navbar-main navbar-expand-lg navbar-transparent navbar-light bg-primary headroom--pinned" aria-label="主导航">
<div class="container"><button class="mobile-menu-toggle" aria-label="展开导航" aria-expanded="false" aria-controls="primary-nav"><i class="fa fa-bars" aria-hidden="true"></i></button>
<div id="navbar_global" class="navbar-collapse"><ul id="primary-nav" class="navbar-nav navbar-nav-hover align-items-lg-center">
<li class="nav-item"><a class="nav-link" href="<?php $this->options->siteUrl(); ?>">首页</a></li>
<li class="nav-item"><a class="nav-link" href="<?php echo argonEscape(argonPageUrl(140)); ?>">说说</a></li>
<li class="nav-item argon-dropdown"><a class="nav-link" href="<?php echo argonEscape(argonPageUrl(78)); ?>">相册</a><button class="dropdown-toggle-button" aria-label="展开相册目录" aria-expanded="false"><i class="fa fa-angle-down" aria-hidden="true"></i></button><ul class="argon-submenu shadow-sm">
<?php foreach([65=>'时光叙',190=>'张韶涵',160=>'遥远的记忆'] as $id=>$label): ?><li><a href="<?php echo argonEscape(argonPageUrl($id)); ?>"><?php echo $label; ?></a></li><?php endforeach; ?></ul></li>
<li class="nav-item"><a class="nav-link" href="<?php echo argonEscape(argonPageUrl(79)); ?>">归档</a></li>
<li class="nav-item"><a class="nav-link" href="<?php echo argonEscape(argonPageUrl(2)); ?>">我是我</a></li>
</ul></div>
<button class="nav-search-toggle" aria-label="打开搜索" aria-controls="search-dialog" aria-haspopup="dialog" aria-expanded="false"><i class="fa fa-search" aria-hidden="true"></i></button>

</div></nav>
<section id="banner" class="banner section section-lg section-shaped"><div class="shape shape-primary"><?php for($i=0;$i<9;$i++)echo '<span></span>'; ?></div><div id="banner_container" class="banner-container container text-center"><div class="banner-title text-white"><span class="banner-title-inner"><?php $this->options->title(); ?></span><span class="banner-subtitle d-block"><?php echo argonEscape($this->options->bannerSubtitle ?: '翻书卧看云生处，一卷南华一盏灯'); ?></span></div></div></section>
<div id="content" class="site-content">
<div class="page-information-card-container"></div>
<?php $this->need('sidebar.php'); ?>
<div id="primary" class="content-area"><main id="main" class="site-main <?php echo $this->is('single')||$this->is('404')?'':'article-list article-list-home waterflow'; ?>" role="main">
