## Qithub コマンド開発 Wiki

Qithub コマンドとは、Qithub BOT がトゥートで受け取り実行するコマンドの総称です。各コマンドは、プログラム言語を問わず CLI 経由で呼び出されるコマンドです。なお、各コマンドは Qithub コマンド専用のリポジトリ「[Qithub-CMD](https://github.com/Qithub-BOT/Qithub-CMD)」で管理されています。

### About

- [Qithub コマンドについて](https://github.com/Qithub-BOT/Qithub-CMD/blob/master/README.md)
- [どんなコマンドを作ればいいの？](%E3%81%A9%E3%82%93%E3%81%AA%E3%82%B3%E3%83%9E%E3%83%B3%E3%83%89%E3%82%92%E4%BD%9C%E3%82%8C%E3%81%B0%E3%81%84%E3%81%84%E3%81%AE%EF%BC%9F)
- [作ったコマンドはどうすればいいの？](%E4%BD%9C%E3%81%A3%E3%81%9F%E3%82%B3%E3%83%9E%E3%83%B3%E3%83%89%E3%81%AF%E3%81%A9%E3%81%86%E3%81%99%E3%82%8C%E3%81%B0%E3%81%84%E3%81%84%E3%81%AE%EF%BC%9F)
- [コマンド開発の基本概要](%E3%82%B3%E3%83%9E%E3%83%B3%E3%83%89%E9%96%8B%E7%99%BA%E3%81%AE%E5%9F%BA%E6%9C%AC%E6%A6%82%E8%A6%81)

### 仕様

- [コマンドの命名規約](%E3%82%B3%E3%83%9E%E3%83%B3%E3%83%89%E3%81%AE%E5%91%BD%E5%90%8D%E8%A6%8F%E7%B4%84)
- [Qithub エンコードとは](Qithub-%E3%82%A8%E3%83%B3%E3%82%B3%E3%83%BC%E3%83%89%E3%81%A8%E3%81%AF)
- [Qithub コマンドのパラメータ（引数の JSON フォーマット）](Qithub-%E3%82%B3%E3%83%9E%E3%83%B3%E3%83%89%E3%81%AE%E5%BC%95%E6%95%B0%EF%BC%88JSON-%E3%83%95%E3%82%A9%E3%83%BC%E3%83%9E%E3%83%83%E3%83%88%EF%BC%89%E3%81%AE%E4%BB%95%E6%A7%98)
- [Qithub コマンドの返り値（出力の JSON フォーマット）](https://github.com/Qithub-BOT/Qithub-CMD/wiki/Qithub-%E3%82%B3%E3%83%9E%E3%83%B3%E3%83%89%E3%81%AE%E8%BF%94%E3%82%8A%E5%80%A4%EF%BC%88%E5%87%BA%E5%8A%9B%EF%BC%89)
- [「info.json」ファイルについて](%E3%80%8Cinfo.json%E3%80%8D%E3%83%95%E3%82%A1%E3%82%A4%E3%83%AB%E3%81%AB%E3%81%A4%E3%81%84%E3%81%A6)
    - [仕様１「コマンドの情報提供」（オプション機能）](%E3%80%8Cinfo.json%E3%80%8D%E3%83%95%E3%82%A1%E3%82%A4%E3%83%AB%E3%81%AE%E4%BB%95%E6%A7%98%EF%BC%91%E3%80%8C%E3%82%B3%E3%83%9E%E3%83%B3%E3%83%89%E3%81%AE%E6%83%85%E5%A0%B1%E6%8F%90%E4%BE%9B%E3%80%8D%EF%BC%88%E3%82%AA%E3%83%97%E3%82%B7%E3%83%A7%E3%83%B3%E6%A9%9F%E8%83%BD%EF%BC%89)
    - [仕様２「ユーザー側の情報を取得する」（リクエスト機能）](%E3%80%8Cinfo.json%E3%80%8D%E3%83%95%E3%82%A1%E3%82%A4%E3%83%AB%E3%81%AE%E4%BB%95%E6%A7%98%EF%BC%92%E3%80%8C%E3%83%A6%E3%83%BC%E3%82%B6%E3%83%BC%E5%81%B4%E3%81%AE%E6%83%85%E5%A0%B1%E3%82%92%E5%8F%96%E5%BE%97%E3%81%99%E3%82%8B%E3%80%8D%EF%BC%88%E3%83%AA%E3%82%AF%E3%82%A8%E3%82%B9%E3%83%88%E6%A9%9F%E8%83%BD%EF%BC%89)
        - [仕様２-１「アクセス・トークンのリクエスト」](%E3%80%8Cinfo.json%E3%80%8D%E3%83%95%E3%82%A1%E3%82%A4%E3%83%AB%E3%81%AE%E4%BB%95%E6%A7%98%EF%BC%92%E3%83%BC%EF%BC%91-%E3%80%8C%E3%82%A2%E3%82%AF%E3%82%BB%E3%82%B9%E3%83%BB%E3%83%88%E3%83%BC%E3%82%AF%E3%83%B3%E3%81%AE%E3%83%AA%E3%82%AF%E3%82%A8%E3%82%B9%E3%83%88%E3%80%8D)
        - [仕様２-２「他コマンドの実行リクエスト」](%E3%80%8Cinfo.json%E3%80%8D%E3%83%95%E3%82%A1%E3%82%A4%E3%83%AB%E3%81%AE%E4%BB%95%E6%A7%98%EF%BC%92%E3%83%BC%EF%BC%92%E3%80%8C%E4%BB%96%E3%82%B3%E3%83%9E%E3%83%B3%E3%83%89%E3%81%AE%E5%AE%9F%E8%A1%8C%E3%83%AA%E3%82%AF%E3%82%A8%E3%82%B9%E3%83%88%E3%80%8D)
- [サーバで使えるプログラム言語やライブラリ一覧](https://qithub.tk/tools/version/)

### 開発TIPS

- [同一コマンドを別のプログラム言語で開発する](https://github.com/Qithub-BOT/Qithub-CMD/wiki/%E5%90%8C%E4%B8%80%E3%82%B3%E3%83%9E%E3%83%B3%E3%83%89%E3%82%92%E5%88%A5%E3%81%AE%E3%83%97%E3%83%AD%E3%82%B0%E3%83%A9%E3%83%A0%E8%A8%80%E8%AA%9E%E3%81%A7%E9%96%8B%E7%99%BA%E3%81%99%E3%82%8B)（デフォルトのプログラム言語指定）
- [[PHP] Composer で Qithub コマンド群をインストールする](https://github.com/Qithub-BOT/Qithub-CMD/wiki/%5BPHP%5D-Composer-%E3%81%A7-Qithub-%E3%82%B3%E3%83%9E%E3%83%B3%E3%83%89%E3%82%92%E3%82%A4%E3%83%B3%E3%82%B9%E3%83%88%E3%83%BC%E3%83%AB)


