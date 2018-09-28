## ブランチの命名規則 ([items #20](https://github.com/Qithub-BOT/items/issues/20))

><コミット単位メモ／記事ID>-<ブランチ作成時のタイムスタンプ YmdHi>
>
>例） AddClosedIssue#20-201709281309
>例） 1a52282f0b132347c2b1-201709281309

## PR を建てる基準 ([items #52](https://github.com/Qithub-BOT/items/issues/52))

- マージを希望しない PR は行わない。  
（レビュー等でマージがペンディングになっている場合を除く）
- 平行開発を防ぎたい場合は、Issue を立ててブランチ名を公開しておく。  
（平行開発とは他のメンバーの作業とのバッティングを指すが、同じ機能を別言語やアプローチで開発したい場合はこれを妨げないものとし、同じ Issue内で別ブランチを立て、相談により解決するものとする）
- ブランチの進捗（コミット内容）がわかるようにしたい場合は、PR せずにブランチの Push/Publish のみを行う。

## 記事の更新をマージする条件 ([items #13](https://github.com/Qithub-BOT/items/issues/13))

- BOTのフォロワーと判断したら関係なく更新する
- BOTのフォロワー以外からQiitaコラボ記事のリクエストが来た場合のみ、合議制（:thumbsup:(:thumbsup<wbr>:)or:thumbsdown:(:thumbsdown<wbr>:)を含む返信のカウント）が発動する

## マージを行う人

マージは、「**PR を上げた本人以外のマージ権限保持者**」によってマージされます。

## fork 先からのマージ手順 ([scripts #60](https://github.com/Qithub-BOT/scripts/issues/60))

Fork 先のブランチは origin (Qithub-BOT/*) の master に直接 PR してよい。

## 既存の PR へのコミットは、必ずPR を立てたユーザーの許可を取ってから行うこと。 ([items #157](https://github.com/Qithub-BOT/Qithub-ORG/issues/157))

既存の PR に許可を得ず勝手にコミットしてしまうと、PR を立てたユーザーが修正したかった内容と**異なる内容に改変されてしまう**可能性がある。 既存の PR に「良くない点」や「もっとこうした方がいい点」がある場合には、その内容を PR にコメントして**コミットする許可を取ってからコミットする**こと。