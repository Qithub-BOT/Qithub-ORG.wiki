参考:([scripts #1](https://github.com/Qithub-BOT/scripts/issues/1))

## 対 Qiita の必須機能

- Qiita記事の「作成とID取得」「更新」「削除」
- 新着Qiita記事の取得

## 対 GitHub の必須機能

- GitHubからのWebHookによるトリガー起動
- BOTからのマージの実行

プラグイン名は、テンプレートをドキュメントに指示し、それに沿わせる

例）<動詞>-<対象>

ファイル名として、エントリポイント（main関数的な、プラグインの起点となるファイル）には main.<拡張子> を指定する。

例1）main.php  
例2）main.py

- 「plugins」内のプラグイン名は issue番号 でなく「＜DO＞-＜WHAT＞」

## 対 Qiitadon の必須機能

- トゥートおよびトゥートIDの取得
- トゥートIDに対する返信
- 公開範囲を指定してトゥート or 返信
- フォロワーの情報取得
- フォロワーのQiitaでのユーザー名取得
