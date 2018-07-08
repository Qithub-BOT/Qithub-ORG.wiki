自身のコマンドで、他の Qithub コマンドの機能を使いたいケースがあるかもしれません。

Qithub のコマンドは CC-BY-SA であるため、気兼ねなく自身のコマンドに他のコマンドをコピペしても結構です。

しかし、対象のコマンドがバージョンアップのたびにコピーし直すなど、コピペピピックなことにならないように、`info.json` ファイルに実行したいコマンドを "`commands`" 要素の中に**配列**で記述することで、実行結果だけを取得することができます。


|Key名|型|概要|備考|
|:--:|:--:|:---|:---|
|`command`|String|実行したいコマンド名||
|`args`|String|実行したいコマンドに渡す引数||
|`callback`|String|コマンドの処理結果を受け取る際のキー名|同じキー名があると最終結果のみが返されるので一意になるように注意してください。|

### `info.json`ファイルのリクエスト例

以下は "`info.json`" ファイルに「`roll-dice`」コマンドの実行を２回リクエストする記述例です。

```json
{
    "commands": [
        {
            "command": "roll-dice",
            "args": "2d6",
            "callback": "roll-dice-1"
        },
        {
            "command": "roll-dice",
            "args": "3d6",
            "callback": "roll-dice-2"
        }
    ]
}
```

### コマンドが引数で受け取る内容（Qithubエンコード・データ）

以下は上記 `info.json` の記述例を元に、コマンドの引数に渡される Qithub エンコード・データです。

> %7B%22name_script%22%3A%22yourScript%22%2C%22args%22%3A%22xxxxxx%22%2C%22roll-dice-1%22%3A%7B%22status%22%3A%22ok%22%2C%22result%22%3A%228%22%7D%2C%22roll-dice-2%22%3A%7B%22status%22%3A%22ok%22%2C%22result%22%3A%2213%22%7D%7D

### URL デコード済みの JSON データ

以下は、上記 Qithub エンコード・データをデコードした JSON の内容です。

```json
{
    "name_script": "yourScript",
    "args": "xxxxxx",
    "roll-dice-1": {
        "status": "ok",
        "result": "8"
    },
    "roll-dice-2": {
        "status": "ok",
        "result": "13"
    }
}
```
