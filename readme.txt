=== Kashiwazaki SEO Canonical ===
Contributors: kashiwazaki
Tags: seo, canonical, url, duplicate content, pagination
Requires at least: 5.0
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

SEO plugin that gives you full control over canonical URLs for posts, pages, and custom post types. Includes pagination support, HTTPS normalization, www unification, and automatic removal of duplicate canonical tags from other plugins.

== Description ==

Kashiwazaki SEO Canonicalは、WordPressサイトのcanonical URL管理を完全にコントロールできるプラグインです。

= 主な機能 =

* **カスタムcanonical URL** - 投稿・固定ページごとに個別設定が可能
* **ページネーション対応** - アーカイブページのページ送りを自動処理
* **HTTPS正規化** - HTTP URLを自動的にHTTPSに変換
* **www統一** - wwwの有無を統一設定
* **重複タグ削除** - 他のSEOプラグインが出力するcanonicalタグを自動削除
* **一括管理** - 全ページの設定を一覧で確認・編集

= 対応コンテンツ =

* 投稿
* 固定ページ
* カスタム投稿タイプ
* カテゴリー・タグアーカイブ
* 日付アーカイブ
* 著者アーカイブ

== Installation ==

= 手動インストール =

1. プラグインファイルを `/wp-content/plugins/wp-plugin-kashiwazaki-seo-canonical` ディレクトリにアップロード
2. WordPress管理画面の「プラグイン」メニューからプラグインを有効化
3. 「設定」→「SEO Canonical」で設定を行う

= Git経由でのインストール =

1. `/wp-content/plugins/` ディレクトリに移動
2. `git clone https://github.com/TsuyoshiKashiwazaki/wp-plugin-kashiwazaki-seo-canonical.git` を実行
3. WordPress管理画面でプラグインを有効化

== Frequently Asked Questions ==

= 他のSEOプラグインと併用できますか？ =

はい、併用可能です。他プラグインのcanonicalタグを自動削除する機能があるため、重複出力を防げます。

= カスタム投稿タイプに対応していますか？ =

はい、すべてのカスタム投稿タイプに対応しています。

= ページネーションはどのように処理されますか？ =

アーカイブページの2ページ目以降は、自動的に `/page/2/` などのページ番号付きcanonical URLが設定されます。

== Changelog ==

= 1.0.0 =
* 初回リリース
* カスタムcanonical URL設定機能
* HTTPS正規化機能
* www統一機能
* 他プラグインのcanonicalタグ削除機能
* ページネーション対応
* 一括管理画面
