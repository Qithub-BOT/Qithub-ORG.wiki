
[bot, OSS, mastodon, qiitadon, Qithub]

## 目次

- [Qithub とは](#Qithubとは)
- [Qithub の仕様](#Qithubの仕様)
    - [基本ルール](#基本ルール)
        - [BOT開発における主な開発の流れ](#BOT開発における主な開発の流れ)
            - [BOT開発のマージは自動化しない](#BOT開発のマージは自動化しない)
        - [デプロイに関して](#デプロイに関して)
        - [BOT のライセンス](#BOTのライセンス)
    - [リポジトリ管理](#リポジトリ管理)
        - [BOT開発におけるマージの基準とデプロイ](#BOT開発におけるマージの基準とデプロイ)
        - [PR の処理](#PRの処理) 
            - [マージを行う条件](#マージを行う条件)
            - [マージされない例](#マージされない例)
            - [マージを行う人](#マージを行う人scripts)
            - [マージ後のブランチの処理](#マージ後のブランチの処理)
    - [Qithub 用語](#Qithub用語)
   - [要件](#要件)
        - [BOT の必須機能](#BOTの必須機能)
            - [対Qittaの必須機能](#対Qittaの必須機能)
            - [対GitHubの必須機能](#対GitHubの必須機能)
            - [対Qiitadonの必須機能](#対Qiitadonの必須機能)
        - [デプロイ先の必須機能](#デプロイ先の必須機能)
        - ['scripts'リポジトリのディレクトリ構成](#'scripts'リポジトリのディレクトリ構成)
        - [セキュリティ：system/下のスクリプトの直接実行](#セキュリティ：system/下のスクリプトの直接実行)
        - [記事原稿の保管パス](#記事原稿の保管パス)
    - [動作仕様](#動作仕様)
        - [BOTの動作](#BOTの動作)
        - [BOTの実行間隔](#BOTの実行間隔)
        - [BOTによる新規Qiita記事の作成と同期](#BOTによる新規Qiita記事の作成と同期)
            - [Qiitaコラボ記事の新規作成](#Qiitaコラボ記事の新規作成)
            - [items リポジトリの同期](#itemsリポジトリの同期)
        - [トゥートの公開範囲の仕様](#トゥートの公開範囲の仕様)
            - [トゥートの基本公開範囲](#トゥートの基本公開範囲)
            - [新着Qiita記事の公開範囲](#新着Qiita記事の公開範囲)
        - [トゥートに ReToot リンクを埋める](#トゥートにReTootリンクを埋める)
    - [プラグイン仕様](#プラグイン仕様)
        - [範囲](#範囲)
        - [入力（データの受け取り）](#入力（データの受け取り）)
        - [出力（プラグインの処理結果）](#出力（プラグインの処理結果）)



## <a name="Qithubの仕様"></a> Qithub の仕様

### <a name="基本ルール"></a> 基本ルール

#### <a name="BOT開発における主な開発の流れ"></a> BOT 開発における主な開発の流れ ([scripts #6](https://github.com/Qithub-BOT/scripts/issues/6))

1. コーディングする
2. 悩んだら issue or qiitadon でヘルプを求める
3. プルリクする
4. ふさわしくないときは、理由をコメントに書き、プルリクを棄却する
    - コミットがでかすぎる
    - Organization の目的とかけ離れた機能を実装している
    - etc.
5. マージを実行する（同時にデプロイされる）
6. items の仕様ドキュメントに実装した機能と仕様を記入する（以降はitemsのフローに準拠）

##### <a name="BOT開発のマージは自動化しない"></a> BOT 開発のマージは自動化しない

-  PR のマージは **issue に割り当てられた担当者**または**プログラミングチームのメンバー**が行う（割り当て方法は要検討）
- コードレビューは基本的にしない。マージ後の不具合が多いようであれば別途検討する

#### <a name="デプロイに関して"></a> デプロイに関して

- BOTの稼働先は当面 @KEINOS の個人サーバーで行う
- マージされたものは自動的に上記サーバーに反映（デプロイ）されるようにする

### <a name="ライセンス"></a>ライセンス ([items #63](https://github.com/Qithub-BOT/scripts/isssues/31))

Qithub-BOT/items リポジトリ内の記事にはクリエイティブ・コモンズの「表示ー継承 4.0 国際 (CC BY-SA 4.0)」ライセンスを適用します。

ライセンスに関する相談は、issue をたててもらって都度相談することにします。

### <a name="リポジトリ管理"></a> リポジトリ管理

#### <a name="BOT開発におけるマージの基準とデプロイ"></a> BOT 開発におけるマージの基準とデプロイ ([scripts #5](https://github.com/Qithub-BOT/items/issues/5))

#### <a name="PRの処理"></a> PR の処理 ([items #19](https://github.com/Qithub-BOT/items/issues/19))

[CONTRIBUTING.md](https://github.com/Qithub-BOT/items/blob/master/.github/CONTRIBUTING.md) を転記します。

>## pull request を発行する時のルール
>
>1. 追加機能（記事）ごとにブランチを切る。
>2. 機能追加（記事の完成）が達成されていない PR[^1] の場合、ブランチを残し、 PR もクローズしない。\
 PR 時コメントに不足事項を書くことにする。
>3. 機能追加が達成されいる PR の場合、ブランチを削除し、 PR をクローズする。
>
>## こんなときは
>
>### 誤字・脱字の修正だけしたい
>
>自分でブランチを切らずに、修正をしたい記事のブランチを clone して、 PR を上げずに `push` してください。\
>このとき、**コミットメッセージで説明しきれない内容があれば、 PR のスレッドにコメントを残してください。**
>
>### 修正したい記事のブランチがない
>
>「記事が完成した」として、ブランチを削除した可能性があります。新しくブランチを切って PR を作ってください。
>
>### 同一記事に対して複数のブランチがある。どれに push してよいかわからない
>
>「＜記事ID＞.md に対して複数のブランチがある」というタイトルで issue を立ててください。
>
>可能であれば、最初のコメントに同一記事に対するすべてのブランチ名を列挙していただけると、より早く issue が解決し、push していただけます。

##### <a name="マージを行う条件"></a> マージを行う条件

1. **「PR を上げた本人以外のマージ権限保持者」** によって、**「PR のコメントに記述されている変更が達成されており、記述にない変更がない」** PR
2. ダイレクトメッセージで:thumbsup:(`:thumbsup:`)を 10 件以上受けた PR 

##### <a name="マージされない例"></a> マージされない例

>例1）記事 yyyyyyyyyyy.md だけでなく 記事 zzzzzzzzzzz.md も同一ブランチで編集している

>例2） PR のコメントに「投票集計機能を追加しました。」と書かれているのに、同じブランチで定時トゥートも変更されている

##### <a name="マージ後のブランチの処理"></a> マージ後のブランチの処理

ブランチはマージ後、**マージを行った人**が責任をもって破棄します。

何らかの理由で破棄しない場合は、その理由を PR のコメントに残してください。

>例）当該ブランチの範囲で、軽微な修正忘れが発覚した。

### <a name="Qithub用語"></a> Qithub 用語 ([scripts #78](https://github.com/Qithub-BOT/scripts/issues/78))

| ID | 用語 | 説明や用途 | 備考 |
|---|:---|:---|:---|
| 1 | RESTful API | URLアクセス（REST）による Qithub の機能実行とその仕様のこと。| ルート・エンドポイントは `https://api.qithub.tk/` で、プラグインの実行メソッドはクエリの `?name_plugin=` で指定。APIの仕様は準備中 |
| 2 | コマンド | Mastodon のトゥートによる Qithub のプラグイン実行機能のこと | `@qithub:{プラグイン名}␣{引数}`の書式でダイレクト・トゥート。引数はプラグイン名より後の文末までの全トゥート内容がプラグインに渡される。なお、トゥートは`@qithub:`で始まる必要がある。[[実行のオンライン・サンプル](https://paiza.io/projects/GjvECG7S_-wSbc1WdSHyZw)]|
| 3 | プラグイン API | 本体スクリプト（`/index.php`）とプラグインのデータ送受の仕様 | 詳細は [`scripts/plugins/README.md`](https://github.com/Qithub-BOT/scripts/blob/master/plugins/README.md)を参照 |
| ~~4~~ | ~~システム API~~ |~~ 本体スクリプト（`/index.php`）とアクセストークンなどが必要なプラグインとのデータ送受の仕様~~| ~~スクリプトの設置箇所が違うだけでプラグインと同じ~~ |
| 5 | プロシージャー | プラグイン API を組み合わせた処理のこと | `./includes/proc/`下に設置。（旧名：プロセス、[参考](https://github.com/Qithub-BOT/scripts/issues/78#issuecomment-353185545)） |
| 6 | Qithub エンコードデータ | JSON 形式のデータを UTF-8 で URL エンコードした文字列データのこと。| Qithub 内の各スクリプト間のデータ送受は、このフォーマットで行われる。|


### <a name="要件"></a> 要件

#### <a name="BOTの必須機能"></a> BOT の必須機能 ([scripts #1](https://github.com/Qithub-BOT/scripts/issues/1))

##### <a name="対Qiitaの必須機能"></a> 対 Qiita の必須機能

- Qiita記事の「作成とID取得」「更新」「削除」
- 新着Qiita記事の取得

##### <a name="対Githubの必須機能"></a> 対 GitHub の必須機能

- GitHubからのWebHookによるトリガー起動
- BOTからのマージの実行


プラグイン名は、テンプレートをドキュメントに指示し、それに沿わせる

>例）<動詞>-<対象>

ファイル名として、エントリポイント（main関数的な、プラグインの起点となるファイル）には main.<拡張子> を指定する。

>例1）main.php
>例2）main.py

- 「plugins」内のプラグイン名は issue番号 でなく「＜DO＞-＜WHAT＞」

##### <a name="対Qiitadonの必須機能"></a> 対 Qiitadon の必須機能

- トゥートおよびトゥートIDの取得
- トゥートIDに対する返信
- 公開範囲を指定してトゥート or 返信
- フォロワーの情報取得
- フォロワーのQiitaでのユーザー名取得

#### <a name="デプロイ先の必須機能"></a> デプロイ先の必須機能

- git cloneの実行によるアップデート（もしくはwgetなど）
- cronによるWebHook実行（５分間隔）

#### <a name="'scripts'リポジトリのディレクトリ構成"></a> 'scripts'リポジトリのディレクトリ構成 ([scripts #7](https://github.com/Qithub-BOT/scripts/issues/7))

- プラグインには &lt;DO&gt;-&lt;WHAT&gt; という名前を使う。
- テンプレートをドキュメントに指示し、それに沿わせる。
- ファイル名として、エントリポイント（main関数的な、プラグインの起点となるファイル）には main.<拡張子> を指定する。
    - 例）main.php  main.py

```
─ `scripts`リポジトリ /
    ├─ README.md
    ├─ index.php （本体スクリプト）
    ├─ _samples /
    │    └─ qithub.conf.sample
    │
    ├─ system /
    │    ├─ .htaccess
    │    ├─ index.html （ブランクファイル）
    │    ├─ post-toot /
    │    │　    └─ main.php
    │    ├─ reply-toot /
    │    │　    └─ main.py
    │    ├─ get-latest-qiita-articles /
    │    │　    └─ main.php
    │    ├─ ⋯
    │    ⋮
    │
    └─ plugins /
         ├─ .htaccess
         ├─ index.html （ブランクファイル）
         ├─ count-thumbsup /
         │　    └─ main.py
         ├─ say-hello /
         │　    └─ main.php
         ⋮
```

### <a name="セキュリティ：system/下のスクリプトの直接実行"></a> セキュリティ：system/ 下のスクリプトの直接実行 ([scripts #17](https://github.com/Qithub-BOT/scripts/issues/17))

`.htaccess`を作成し以下を設定する。

```
Options -ExecCGI
order deny,allow
deny from all
```

以上のようにガチガチに設定しつつ本体スクリプトの動作も確認できました。

### <a name="記事原稿の保管パス"></a> 記事原稿の保管パス ([items #2](https://github.com/Qithub-BOT/items/issues/2))

`items` リポジトリ直下にQiita記事と同じIDのファイル名で保存する。**ディレクトリの作成は禁止**

- 理由：QiitaのURLが`items/<ドキュメントID>`となっているため

```
Qithub-BOT (Organization)
    ⊢ items (Repository)
    ∣    ⊢ xxxxxxxxxx.md (Raw MD text of Qiita Doc ID xxxxxxxxxx )
    ∣    ⊢ yyyyyyyyyyy.md (Raw MD text of Qiita Doc ID yyyyyyyyyyy )
    ∣    ∟ zzzzzzzzzzz.md (Raw MD text of Qiita Doc ID zzzzzzzzzzz )
    ∟ scripts (Repository)
         ∟ ??（未定）
```

### <a name="動作仕様"></a> 動作仕様

#### <a name="BOTの動作"></a> BOT の動作

1. ユーザA が Qiitadon から BOT にメンション・トゥート
2. ユーザA の Qiita アカウントID を取得（＠ユーザA）
3. トゥート内容に問題がなければ BOT が Qiita に限定公開で記事を新規作成
4. Qiita 記事 ID を取得
5. items リポジトリに同内容の Markdown ファイルを作成
6. 記事を作成した旨を ユーザ A のトゥートに返信
7. ユーザ A は items リポジトリをローカルにクローンし以降は Git の通常フロー

#### <a name="BOTの実行間隔"></a> BOT の実行間隔 ([scripts #4](https://github.com/Qithub-BOT/items/issues/4))

- cron による5分間隔の起動（定例処理）
- GitHub からの WebHook による起動（随時処理）
- URL 直打ちによる起動（臨時処理）

#### <a name="BOTによる新規Qiita記事の作成と同期"></a> BOT による新規Qiita記事の作成と同期 ([scripts #3](https://github.com/Qithub-BOT/items/issues/3))

##### <a name="Qiitaコラボ記事の新規作成"></a> Qiitaコラボ記事の新規作成

- Qiita の Qithub アカウントで新規記事を作成、記事IDを取得する
- 同記事IDで items リポジトリ（master）にテキストファイルを作成する
- これらの動作は BOT が行うこととする（それまでは手動。2017/09/27 現在 @KEINOS が担当）

##### <a name="itemsリポジトリの同期"></a> items リポジトリの同期

- items リポジトリにおけるファイル名は Qiita記事のIDと同じとする（README.mdのみ例外）
- 拡張子は".md"とする（&lt;Qiita記事ID&gt;.md）
- items リポジトリにはQiita側の Qithub のアカウントに存在しない記事は置いてはいけない（README.md 除く）

#### <a name="トゥートの公開範囲の仕様"></a> トゥートの公開範囲の仕様 ([items #11](https://github.com/Qithub-BOT/items/issues/11))

##### <a name="トゥートの基本公開範囲"></a> トゥートの基本公開範囲

- 基本は**非公開**とし、フォロワーのみが閲覧可能とする
- フォロワーに関するものは**未収載**とし、フォロワー意外でも閲覧可能にする
- フォロワーからの一定評価があった内容に関しては**公開**でトゥートする

##### <a name="新着Qiita記事の公開範囲"></a> 新着 Qiita 記事の公開範囲

- 定時（朝、昼、晩）トゥートは開始のアナウンスのみとし、**公開**でトゥート
- cronによる定期チェックにより、新着Qiita記事のお知らせは定時トゥートに**非公開**で返信
- 特例として、新着Qiita記事がフォロワーの記事の場合は**未収載**で返信
- cronの定期チェックで「ブースト数」「お気に入り数」が一定数を超えたものは**公開**で別途トゥート

※ 以下の機能に関しては、基本の実装が出来てからの拡張案件とし、別途 issue を立てることとします。

>「フォロワーから個別にメンションされたタグを含む新着Qiita記事は、個別にフォロワーへダイレクト・トゥートする」機能

##### <a name="トゥートに ReToot リンクを埋める"></a> トゥートに ReToot リンクを埋める

新着投稿記事紹介トゥート内に「Boostoot」というキーワードに続いて、ReToot URL を追記する。

```
【新着Qiita記事】

『<タイトル>』 @<ユーザー>
http://qiita.com/<ユーザー>/items/<記事ID>

[#<タグ1> #<タグ2> #<タグn>]
Boostoot! → https://qiitadon.com/share?text=${URL}
^^^^^^^^^^
```

### <a name="プラグイン仕様"></a> プラグイン仕様 ([scripts #16](https://github.com/Qithub-BOT/scripts/issues/16))

#### <a name="範囲"></a> 範囲

- プラグインは「トゥートの内容のみ」を生成し出力する機能に限定（トゥートの実行はしない）
- トゥートの実行は'system'ディレクトリ内のスクリプトが担当

#### <a name="入力（データの受け取り）"></a> 入力（データの受け取り）

- プラグインは、本体スクリプトより標準入力から**URLエンコードされたJSONの配列データを受け取る**
- プラグインが受け取る配列内容（データ）は、以下の２カ所に明記・定義すること
    - プラグインの"main"スクリプト内のコメント
    - プラグインの"main"と同階層の"README.md"内

#### <a name="出力（プラグインの処理結果）"></a> 出力（プラグインの処理結果）

- プラグインの出力結果はJSON形式
- 本体スクリプトが**出力結果を処理するのに必要なデータを含める**

```
{
    "range":"public",
    "text":"@hidao :sob:",
    "cw_title":"閲覧注意",
    "cw_content":":pile_of_poo:",
    "nfsw": false
}
```
