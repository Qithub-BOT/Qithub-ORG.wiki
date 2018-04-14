参考:([scripts #7](https://github.com/Qithub-BOT/scripts/issues/7))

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
