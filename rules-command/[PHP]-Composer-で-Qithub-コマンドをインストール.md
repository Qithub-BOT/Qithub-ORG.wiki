## Composer を使って Qithub コマンド群をインストールする

「Qithub コマンド」群は Composer でインストールすることができます。

これは Qithub(bot) のように、**Qithub コマンドを実行するアプリケーションを自作する場合に便利**です。

Qithub-CMDのリポジトリをクローンや wget などでダウンロードしてもいいのですが、自作アプリ自体を Git で管理している場合や、最新版の Qithub コマンドを常に利用したい場合などに利用します。

### インストール手順

1. `$ composer --version` で composer が利用できることを確認します。
    - [`composer.phar` をダウンロード](https://getcomposer.org/download/)して `$ /PATH/TO/composer.phar --version` としても結構です。
2. 自分のアプリケーションの`composer.json`に以下を追記します。

    ```
    {
        "repositories": [
            {
                "type": "vcs",
                "url": "https://github.com/Qithub-BOT/Qithub-CMD"
            }
        ],
        "require": {
            "qithub-bot/qithub-cmd": "dev-master"
        }
    }
    ```
3. カレントディレクトリを`composer.json`と同じ階層に移動します。
4. `$ composer install` でインストールします。

以上で、`vendor/qithub-bot/qithub-cmd`下に Qithub コマンドがインストールされます。

### インストールの具体例

Composer でインストール前と後では以下のようにディレクトリ構造が変わります。

#### Composer でインストール前

```
━━ YourApp
    ┗━ composer.json
```

#### `$ composer install`実行後

```
━━ YourApp
    ┣━ composer.json
    ┗━ vendor/
        ┣━ autoload.php
        ┣━ composer/
        ┃    ┗━ ...
        ┗━ qithub-bot/
             ┗━ qithub-cmd/
                 ┣━ roll-dice/
                 ┣━ say-hello-world/
                 ¦

```

### Qithub コマンド利用時の注意

インストールした Qithub コマンド群は PHP であると限りません。また、PHP であってもネームスペースに対応していない可能性もある（ネームスペースの利用を前提としていない）ため、各 Qithub コマンドを呼び出して実行する場合は、パスを指定して実行してください。

#### Composer でインストールした Qithub コマンドの呼び出し（実行）例

自作アプリから各 Qithub コマンドを実行する場合は、以下のように呼び出してください。（各プログラム言語は事前にインストールされている必要があります）

```
# PHP5 の場合
/usr/bin/php ./vendor/qithub-bot/qithub-cmd/HelloWorld/Main.php $QithubEncodedData 2>&1

# PHP7 の場合
/usr/bin/php7 ./vendor/qithub-bot/qithub-cmd/HelloWorld/Main.php $QithubEncodedData 2>&1

# Go lang の場合
/usr/bin/go run ./vendor/qithub-bot/qithub-cmd/HelloWorld/Main.go $QithubEncodedData 2>&1

# Perl の場合
/usr/bin/perl ./vendor/qithub-bot/qithub-cmd/HelloWorld/Main.pl $QithubEncodedData 2>&1

# Ruby の場合
/usr/bin/ruby ./vendor/qithub-bot/qithub-cmd/HelloWorld/Main.rb $QithubEncodedData 2>&1

# Python の場合
/usr/bin/python ./vendor/qithub-bot/qithub-cmd/HelloWorld/Main.py $QithubEncodedData 2>&1
```
