# Kashiwazaki SEO Canonical

![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![License](https://img.shields.io/badge/license-GPL--2.0-green.svg)
![WordPress](https://img.shields.io/badge/WordPress-5.0%2B-blue.svg)

投稿、固定ページ、カスタム投稿タイプのcanonical URLを完全にコントロールできるSEOプラグインです。

## 機能一覧

- **カスタムcanonical URL設定** - 投稿・固定ページごとに個別のcanonical URLを設定可能
- **ページネーション対応** - アーカイブページのページ送りに自動対応
- **HTTPS正規化** - HTTPからHTTPSへの自動正規化
- **www統一** - www有無の統一設定
- **重複タグ自動削除** - 他プラグインが出力する重複canonical タグを自動削除
- **一括管理画面** - 全ページのcanonical URL設定を一覧表示・管理

## 動作環境

- WordPress 5.0以上
- PHP 7.4以上

## インストール方法

### 手動インストール

1. このリポジトリをダウンロードまたはクローン
2. `wp-plugin-kashiwazaki-seo-canonical` フォルダを `/wp-content/plugins/` にアップロード
3. WordPress管理画面の「プラグイン」からプラグインを有効化

### Git経由

```bash
cd /path/to/wordpress/wp-content/plugins/
git clone https://github.com/TsuyoshiKashiwazaki/wp-plugin-kashiwazaki-seo-canonical.git
```

## 使い方

### 基本設定

1. WordPress管理画面の「設定」→「SEO Canonical」にアクセス
2. HTTPS正規化、www統一などの基本設定を行う
3. 他プラグインのcanonicalタグ削除オプションを必要に応じて有効化

### 個別ページの設定

1. 投稿または固定ページの編集画面を開く
2. 「Canonical URL」メタボックスでカスタムURLを入力
3. 空欄の場合は自動生成されたcanonical URLが使用される

### 一括管理

1. 「設定」→「SEO Canonical」→「Canonical URL一覧」タブ
2. 全ページのcanonical URL設定状況を確認・編集

## ライセンス

GPL v2 or later
