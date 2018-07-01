各 Qithub コマンドは、その**処理結果を Qithub エンコード形式で標準出力**します。

Qithub エンコード前の JSON データは以下のフォーマットになります。

```
{
    "status": "ok",
    "result": "Hello World!"
}
```

|Key名|型|必須|内容|
|:--:|:--:|:--:|:---|
|`status`|String|yes|`ok`か、それ以外。<br>正常に処理が行われた場合は`ok`を返す。エラーの場合などは任意。|
|`result`|String|yes|処理結果。エラーの場合は、そのエラー内容。|

実際の出力（Qithub エンコードされた結果）は以下のようになります。

> %7B%22status%22%3A%22ok%22%2C%22result%22%3A%22Hello+World%21%22%7D

画像などのバイナリ・データを返す場合は `Base64` エンコードした文字列データを返してください。

その際に、`mediatype` など、`status` `result` キー以外のキー（要素）を含めても構いませんが、プラグインのディレクトリに README.md などを設置し、コマンド利用者にわかりやすいように記載してください。

---

▶︎ 次項「[`info.json`ファイルについて](https://github.com/Qithub-BOT/Qithub-CMD/wiki/%E3%80%8Cinfo.json%E3%80%8D%E3%83%95%E3%82%A1%E3%82%A4%E3%83%AB%E3%81%AB%E3%81%A4%E3%81%84%E3%81%A6)」