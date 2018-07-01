Qithub コマンドでは、コマンドのプログラム内で**アクセス・トークンをハードコーディングする（ソース内に含める）ことを禁止**しています。

そのため、コマンドが特定 Web API のサービスを利用したい場合は、"`require`" の "`access_token`" 要素内に**配列で指定**します。

"`access_token`"の各要素（各リクエスト要素）に含める項目は以下の通りです。

|Key名|型|概要|備考|
|:--|:--:|:---|:---|
|`service`|String|サービス名|必須。<br>ユーザにわかりやすい記載にしてください。|
|`scheme`|String|URL スキーム|**必須ではありません**が、サービスによって知る必要がある場合には記載してください。<br>`http` `https` `ftp` など。|
|`host`|String|利用するサービスのホスト名|必須。<br>サービスによって複数ホストがあるため。|
|`scopes`|String|利用するサービスの**最低限のスコープ**|必須。<br>`read` `write` `follow` `repo` など、スペース区切りでコマンドが利用したい範囲を明記してください。スコープの値はサービスに合わせてください。<br>大は小を兼ねさせず、コマンドの利用者のためにも**必要以上のスコープは指定しない**ようにしてください。|
|`callback`|String|引数に含める際のキー名|必須。<br>この値をキー名にしてコマンドの引数にアクセストークンが含まれて渡されます。|

### 具体例

例えば、Mastodon と GitHub の API を利用するためにアクセス・トークンをリクエストしたい場合は、以下のような `info.json` の内容になります。

```sample.json
{
    "require": {
        "access_token": [
            {
                "service": "mastodon",
                "scheme": "https",
                "host": "qiitadon.com",
                "scopes": "read follow",
                "callback": "access_token_mastodon"
            },
            {
                "service": "github",
                "scheme": "https",
                "host": "github.com",
                "scopes": "read",
                "callback": "access_token_github"
            }
        ]
    }
}
```

上記リクエストを`info.json`で指定した場合、実行時にコマンドが受け取る引数（Qithub エンコード・データ）は以下のようになります。

> %7B%22name_script%22%3A%22YourScript%22%2C%22args%22%3A%22xxxxxx%22%2C%22access_token_mastodon%22%3A%22yyyyyyyyyyy...%22%2C%22access_token_github%22%3A%22zzzzzzzzzzz...%22%7D

受け取ったデータをデコード（URLデコード）した JSON データは以下のようになります。あとは、これらの値を使って各自の処理を行い、結果を出力します。

```json
{
    "name_script": "YourScript",
    "args": "xxxxxx",
    "access_token_mastodon": "yyyyyyyyyyy...",
    "access_token_github": "zzzzzzzzzzz..."
}
```

## 取得したアクセス・トークンの取り扱いについて

リクエストによって得たアクセス・トークンの取り扱いに関しては**１点の禁止次項を除き、特に定められていません**が、推奨している事項はあります。

### 禁止事項

- 取得したアクセス・トークンを**コマンドのディレクトリ以外に保存することを禁止**します。（外部のサイト、サービス、クラウドなどへの保存もNGです）

### 推奨次項

- 都度、リクエストするものとし、コマンド内部で保存しない
- コマンドの性質上、アクセス・トークンの保存が必要な場合はプレーンな状態で保存しない
- アクセス・トークンが保存される場合は、ユーザーにその旨を明示する。README ファイルやヘルプに記載するなど。

---

▶︎ 『[他コマンドの実行リクエスト](https://github.com/Qithub-BOT/Qithub-CMD/wiki/%E3%80%8Cinfo.json%E3%80%8D%E3%83%95%E3%82%A1%E3%82%A4%E3%83%AB%E3%81%AE%E4%BB%95%E6%A7%98%EF%BC%92%E3%83%BC%EF%BC%92%E3%80%8C%E4%BB%96%E3%82%B3%E3%83%9E%E3%83%B3%E3%83%89%E3%81%AE%E5%AE%9F%E8%A1%8C%E3%83%AA%E3%82%AF%E3%82%A8%E3%82%B9%E3%83%88%E3%80%8D)』