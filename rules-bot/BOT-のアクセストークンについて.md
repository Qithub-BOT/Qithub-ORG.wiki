Qiita/Qiitadon の API を操作するためのアクセストークンについての仕様です。

## Qithub コマンドがアクセス・トークンを必要とする場合

`info.json` に必要な要素を記述すると、リクエスト時（コマンドが呼び出される際）に引数にアクセストークンが含まれます。

詳しくは [Qithub コマンドの仕様](https://github.com/Qithub-BOT/Qithub-ORG/wiki/%E3%80%8Cinfo.json%E3%80%8D%E3%83%95%E3%82%A1%E3%82%A4%E3%83%AB%E3%81%AE%E4%BB%95%E6%A7%98%EF%BC%92%E3%83%BC%EF%BC%91-%E3%80%8C%E3%82%A2%E3%82%AF%E3%82%BB%E3%82%B9%E3%83%BB%E3%83%88%E3%83%BC%E3%82%AF%E3%83%B3%E3%81%AE%E3%83%AA%E3%82%AF%E3%82%A8%E3%82%B9%E3%83%88%E3%80%8D)をご覧ください。

## 単体 BOT でアクセス・トークンが必要な場合

サーバー側のシェル・コマンド `gettoken` で取得できます。

各プログラム言語から外部コマンドとして以下を呼び出してください。**Qithub コマンドはこのシェル・コマンドの利用は不可**とします。

```
gettoken <サービス名> <トークン名>
```

### ![#f03c15](https://placehold.it/15/f03c15/000000?text=+) 重要事項（必須）

アクセス・トークンを必要とする BOT やプログラムは**事前に issue を立ててメンテナから同意を得てください**。

また、ソースコード内のアクセス・トークンのリクエスト箇所には**コメントで明記し、同意を得た issue 番号も必ず添えてください**。

### シェルコマンドの設置先

`gettoken` コマンドは以下のパスに設置されています。絶対パスでアクセスする場合に参考にしてください。

```shell
/usr/local/bin/gettoken
```

### ヘルプ

```
$ gettoken
Usage: gettoken <service name> <token name>

Service names are:
  - qiitadon
  - qiita

Token names are:
  - qithub	Qithub(bot) 本番用アクセストークン。@qithub@qiitadon.com
  - qithub-dev	Qithub(bot) テスト用アクセストークン。@keinos_bot@qiitadon.com
  - qiitime	Qiitime 用アクセストークン。@QiiTime@qiitadon.com
  - test	取得テストや表示確認のためのダミートークン。
```

### 呼び出し例

#### PHP からの呼び出し例

```php
<?php

$access_token = exec('gettoken qiitadon qithub');
```

#### Python からの呼び出し例

```python
#!/usr/bin/env python

import commands

access_token = commands.getoutput('gettoken qiitadon qithub')
```

### 事前テスト

当然サーバーにアップしないと動作テストできないため毎回 PR を出すのは現実的ではありません。

[自分のリポジトリを `https://dev.qithub.tk/` にマウントできる](https://github.com/Qithub-BOT/Qithub-ORG/issues/109)仕組みがあるので、そちらでテストください。（その際は、**本番トークンを呼び出さないように注意**してね）