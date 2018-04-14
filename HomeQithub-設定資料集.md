
[bot, OSS, mastodon, qiitadon, Qithub]

## 目次

   - [要件](#要件)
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
