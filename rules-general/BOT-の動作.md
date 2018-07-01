1. ユーザA が Qiitadon から BOT にメンション・トゥート
2. ユーザA の Qiita アカウントID を取得（＠ユーザA）
3. トゥート内容に問題がなければ BOT が Qiita に限定公開で記事を新規作成
4. Qiita 記事 ID を取得
5. items リポジトリに同内容の Markdown ファイルを作成
6. 記事を作成した旨を ユーザ A のトゥートに返信
7. ユーザ A は items リポジトリをローカルにクローンし以降は Git の通常フロー

## BOT の実行間隔 ([scripts #4](https://github.com/Qithub-BOT/items/issues/4))

- cron による5分間隔の起動（定例処理）
- GitHub からの WebHook による起動（随時処理）
- URL 直打ちによる起動（臨時処理）

## BOT による新規Qiita記事の作成と同期 ([scripts #3](https://github.com/Qithub-BOT/items/issues/3))

## Qiitaコラボ記事の新規作成

- Qiita の Qithub アカウントで新規記事を作成、記事IDを取得する
- 同記事IDで items リポジトリ（master）にテキストファイルを作成する
- これらの動作は BOT が行うこととする（それまでは手動。2017/09/27 現在 @KEINOS が担当）

## items リポジトリの同期

- items リポジトリにおけるファイル名は Qiita記事のIDと同じとする（README.mdのみ例外）
- 拡張子は".md"とする（&lt;Qiita記事ID&gt;.md）
- items リポジトリにはQiita側の Qithub のアカウントに存在しない記事は置いてはいけない（README.md 除く）
