### <a name="ブランチの命名規則"></a> ブランチの命名規則 ([items #20](https://github.com/Qithub-BOT/items/issues/20))

><コミット単位メモ／記事ID>-<ブランチ作成時のタイムスタンプ YmdHi>
>
>例） AddClosedIssue#20-201709281309
>例） 1a52282f0b132347c2b1-201709281309

#### <a name="PullRequest"></a> Pull Request

##### <a name="PRを立てる基準"></a> PR を建てる基準 ([items #52](https://github.com/Qithub-BOT/items/issues/52))

- マージを希望しない PR は行わない。  
（レビュー等でマージがペンディングになっている場合を除く）
- 平行開発を防ぎたい場合は、 issue を立ててブランチ名を公開しておく。  
（平行開発とは他のメンバーの作業とのバッティングを指すが、同じ機能を別言語やアプローチで開発したい場合はこれを妨げないものとし、同じ issue内で別ブランチを立て、相談により解決するものとする）
- ブランチの進捗（コミット内容）がわかるようにしたい場合は、PR せずにブランチの Push/Publish のみを行う。

##### <a name="マージ"></a> マージ

###### <a name="記事の更新をマージする条件"></a> 記事の更新をマージする条件 ([items #13](https://github.com/Qithub-BOT/items/issues/13))

- BOTのフォロワーと判断したら関係なく更新する
- BOTのフォロワー以外からQiitaコラボ記事のリクエストが来た場合のみ、合議制（:thumbsup:(`:thumbsup:`)or:thumbsdown:(`:thumbsdown:`)を含む返信のカウント）が発動する

###### <a name="マージを行う人items"></a> マージを行う人

マージは、 **「 PR を上げた本人以外のマージ権限保持者」** によってマージされます。

###### <a name="fork先からのマージ手順"></a> fork 先からのマージ手順 ([scripts #60](https://github.com/Qithub-BOT/scripts/issues/60))

Fork 先のブランチは origin (Qithub-BOT/*) の master に直接 PR してよい。
