# Monobook for PukiWiki

Monobookとは、Wikipedia で使われている MediaWiki のデフォルトスキンの名称です。
[PukiWiki](https://pukiwiki.sourceforge.io/)をMonobookぽくするためのスキンがMonobook for PukiWikiです。

[pukiwiki公式の自作スキンのページ](https://pukiwiki.sourceforge.io/?%E8%87%AA%E4%BD%9C%E3%82%B9%E3%82%AD%E3%83%B3)によると、pukibook.soruceforge.jpで配布されていたようですが、今このサイトは残っていません。

インターネット・アーカイブにpukibook.osdn.jpで配布されていた様子は残っています。
https://web.archive.org/web/20150528233448/http://pukibook.osdn.jp/?Monobook%20for%20PukiWiki

オリジナルは2007.02.24に作成され、2011年頃まではメンテナンスされていたようで、
pukiwiki 1.4.7までは対応していました。

これをpukiwiki 1.5.x系で動作するようにしたのが本リポジトリです。
完全ではないですが、ある程度動作することを、PHP 8.3.8で確認しています。


## インストール

最終的に次のディレクトリ構造になります。

```bash
/path/to/PukiWiki/
├── default.ini.php
├── pukiwiki.ini.php
├── plugin
│   ├── monobook_getlink.inc.php
│   ├── monobook_login.inc.php
│   ├── monobook_navigation.inc.php
│   ├── monobook_popular.inc.php
│   ├── monobook_recent.inc.php
│   ├── monobook_search.inc.php
│   ├── monobook_toolbox.inc.php
│   └── wikinote.inc.php
└── skin
    └── monobook
        ├── bullet.gif
        ├── external.png
        ├── headbg.jpg
        ├── monobook.css
        ├── monobook.print.css
        ├── monobook.threecolumn.css
        ├── pukiwiki.skin.php
        └── user.gif
```

pukiwiki.ini.phpのskin部分を以下のように書き換えます。
```php
// define('SKIN_DIR', 'skin/');
define('SKIN_DIR', 'skin/monobook/');
```

## pukiwiki.ini.phpの設定

### 画像の指定
```php
// Set image
$logo = 'pukiwiki.png';
$favicon = '';
```

### ナビゲーションバー
デフォルトは編集、差分、履歴、新規、一覧の5つにしています。

```php
// Select navigation tabs as follows:
/* add, attachlist, attachlistall, backup, copy, diff, edit, filelist, freeze, help, list, new, rdf,
   recent, refer, related, reload, rename, rss, rss10, rss20, search, source, top, trackback, upload, yetlist */
$tabs = array('edit', 'diff', 'backup', 'new', 'list');
```

### 外部リンクの画像アイコン
```php
// Add an external class to external links
$enable_relink = FALSE;
```

### カウンタの設定
フッタにカウンタを表示するかどうかの設定をします。

```php
// Enable access counter in footer
$enable_footer_counter = FALSE;
```

### プラグインの複数行引数
```php
/////////////////////////////////////////////////
// Experimental features

// Multiline plugin hack (See BugTrack2/84)
// EXAMPLE(with a known BUG):
//   #plugin(args1,args2,...,argsN){{
//   argsN+1
//   argsN+1
//   #memo(foo)
//   argsN+1
//   }}
//   #memo(This makes '#memo(foo)' to this)
define('PKWKEXP_DISABLE_MULTILINE_PLUGIN_HACK', 1); // 1 = Disabled

/////////////////////////////////////////////////
```

## Menubarの作成

動作確認は`#monobook_recent`と`#monobook_popular`しかしていません。

```pukiwiki
//MenuBarで背景色白のボックスの中に何かを書きたい場合
//styleプラグインを使用して <div class="menubox"> を呼び出します。
//ただし、複数行引数を使えるように設定しておく必要があります。

***目次
#style(class=menubox){{
-リスト1
-リスト2
--リスト3
}}

// 検索
#monobook_search

// 最新の50件
#monobook_recent(50)

// 人気の15件
#monobook_popular(15,note,true)

// ツールボックス
#monobook_toolbox(new,backup,related,recent,list,help,freeze,upload,attachlist,rename,rss20)
```

## 3段組にするには
「SideBar」という名前のページを作成すると、自動的に3段組になり、そのページが右サイドバーになります。
MenuBarと同じ要領で編集してください。

2段組で運用したい場合はプラグインsidebar.inc.phpを削除しておくと、
いたずらでSideBarというページを作られても3段組になりません。

例えば以下のようなSideBarがおすすめです。
```pukiwiki
#monobook_recent(50)

#monobook_popular(15,note,true)

&edit(SideBar,noicon){edit};
```

## License

GNU General Public License, version 2
