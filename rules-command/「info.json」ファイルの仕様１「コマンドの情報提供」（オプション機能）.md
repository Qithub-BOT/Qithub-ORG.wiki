本項では、`info.json` ファイルを設置した高度なコマンド作成方法のうち **「コマンド側からの情報提供」について記載しています**。

## コマンドの情報を提供する

[「`info.json`」ファイル](Qithub-CMD/wiki/%E3%80%8Cinfo.json%E3%80%8D%E3%83%95%E3%82%A1%E3%82%A4%E3%83%AB%E3%81%AB%E3%81%A4%E3%81%84%E3%81%A6)の簡単な利用例として、「オプション」によるバージョン情報やヘルプの提供があります。

ここで言う「オプション」とは「`@qithub:YourCommand --version`」などの「`--version`」部分を指します。

これは「`info.json`」の第１レベル（JSON 配列の第１階層）のキー名がオプション名と同等になります。（「`--<キー名>`」）

主に、ノン・コーディングでクライアントに**コマンドに関する情報を提供する**ために利用します。


例えば、以下の内容の「`info.json`」を「`YourCommand`」ディレクトリ直下に設置すると「`@qithub:YourCommand --version`」トゥートでバージョン情報を返すことができます。

```info.json
{
    "version": "v0.1.0-beta"
}
```

他にも、下記のような JSON ファイルの場合 `@qithub:YourCommand --help` とトゥートすると「`This is my first command.`」が返信トゥートされます。

```info.json
{
    "help": "This is my first command."
}
```

`--version` や `--help` に限らず、オリジナルのオプションも指定できます。

下記の場合は `@qithub:YourCommand --foo` とトゥートすると「`Bar.`」が返信トゥートされます。

```info.json
{
    "foo": "Bar."
}
```

これらのオプションの表示方法（レイアウトなど）は、BOT などのコマンドの呼び出し側に依存するため、任意の表示方法（フォーマット）で表示したい場合は、「`info.json`」に含めずにコマンド側（プログラム自身）で実装する必要があります。

### オプションの注意点

注意点として、「`info.json`」内の**オプションが使われた場合は BOT はコマンド自体を実行しません**。

---

▶︎ 次項『[「info.json」ファイルの仕様２「ユーザー側の情報を取得する」（リクエスト機能）](https://github.com/Qithub-BOT/Qithub-CMD/wiki/%E3%80%8Cinfo.json%E3%80%8D%E3%83%95%E3%82%A1%E3%82%A4%E3%83%AB%E3%81%AE%E4%BB%95%E6%A7%98%EF%BC%92%E3%80%8C%E3%83%A6%E3%83%BC%E3%82%B6%E3%83%BC%E5%81%B4%E3%81%AE%E6%83%85%E5%A0%B1%E3%82%92%E5%8F%96%E5%BE%97%E3%81%99%E3%82%8B%E3%80%8D%EF%BC%88%E3%83%AA%E3%82%AF%E3%82%A8%E3%82%B9%E3%83%88%E6%A9%9F%E8%83%BD%EF%BC%89)』