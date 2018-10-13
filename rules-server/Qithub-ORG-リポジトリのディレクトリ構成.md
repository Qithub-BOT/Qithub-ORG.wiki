- [Qithub-ORG リポジトリ](https://github.com/Qithub-BOT/Qithub-ORG)のディレクトリ構造です。
- [`https://qithub.tk/` のWebサーバー](https://qithub.tk/)の "`DocumentRoot`" と同等です。
- ディレクトリに関する詳細は、基本的に各ディレクトリ直下の README.md をご覧ください。（ない場合は設置を推奨）

```shell
.
│
│   # Webで提供するRESTful系API用途向けのディレクトリ（基本的にHTMLなし）
├── api
│   │
│   │   # 各種API（Qiita/Qiitadonユーザ向け）
│   ├── v1
│   │   │   # 【魚拓API】リクエストされたQiita記事IDのキャッシュをJSONで返すだけのAPI
│   │   ├── qiita-cache
│   │   │   # 【新着Qiita記事API】最新時報トゥートに新着Qiita記事をトゥートし、最新時報にトゥート済みの記事一覧をJSONで返すAPI
│   │   ├── qiita-items
│   │   │   # 【時報API】Qiitadonに時報をトゥートし、最後のトゥート情報をJSONで返すだけのAPI
│   │   └── qiitime
│   │
│   │   # tools/updateのエイリアス（削除予定）
│   ├── update
│   │
│   │   # tools/versionのエイリアス（削除予定）
│   └── version
│
│   # Web表示時の汎用CSS置き場
├── css
│
│   # 各種ドキュメント置き場
├── docs
│   │
│   │   # ドキュメント・アーカイブ（旧リポジトリ情報置き場）
│   └── archives
│       │   # 旧"Scripts"リポジトリのIssue置き場
│       └── issues-Qithub-API
│
│   # マスター画像 置き場（公式ロゴ・バナー・アイコンなど）
├── images
│   │
│   │   # Qithubのトップ・バナー画像置き場
│   ├── Banner_Qithub
│   │
│   │   # Discord向けカスタムEmoji置き場
│   ├── Emoji_QiitadonBar
│   │   ├── Emojis
│   │   └── Master
│   │
│   │   # キータンのアニメGIFのマスター画像置き場
│   ├── Emoji_QiitanHipDance
│   │   ├── AnimeGIF
│   │   ├── Cells
│   │   └── Master
│   │
│   │   # Qiitadon酒場hidao店のアイコン画像置き場
│   ├── Icon_QiitadonBar
│   │
│   │   # QiiTimeのアイコン画像置き場
│   ├── Icon_Qiitime
│   │
│   │   # Qithub-ORG公式アイコン置き場
│   └── Icon_Qithub
│       └── favicons
│
│   # PR/Push時の各種CIテスト時のテスト置き場
├── tests
│
│   # サークル内の開発者やメンテナンス向けのディレクトリ
├── tools
│   │
│   │   # サーバーのcronで叩きたいコマンドの設置先（開発者向け）
│   ├── cron
│   │
│   │   # ファイルの暗号化・復号・署名スクリプト（QiiSipherリポジトリに移動）
│   ├── crypt
│   │   ├── README.md-archive
│   │   └── tmp
│   │
│   │   # Qithub-ORG REPOの変更をWebサーバー側に上書きして結果を表示する（サーバ向け）
│   ├── update
│   │
│   │   # サーバーにインストールされた各種プログラム言語やバージョン情報などを表示する（開発者向け）
│   ├── version
│   │
│   │   # サーバー内のWord2vec動作確認用のディレクトリ（削除 or 移動予定）
│   └── word2vec
│
│   # ローカルにCloneしてComposerを実行した場合に作成されるディレクトリ（PHPユーザーの場合）
│   # Unitテスト, Linterなどをローカルで試す場合に作成される。
└── (vendor)
```

## 関連情報

- 旧リポジトリ Issue #4「['scripts'リポジトリ のディレクトリ構成](https://github.com/Qithub-BOT/Qithub-ORG/blob/master/docs/archives/issues-Qithub-API/Qithub-API%20Issue%207.md)」
