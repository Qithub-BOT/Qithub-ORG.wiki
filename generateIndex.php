<?php
namespace Qithub\Qithub_ORG_Wiki;

/**
 * このスクリプトは Wiki の目次ファイルを作成します.
 *
 * ローカルで実行すると以下の動作を行います。
 *
 * 1. 同階層のディレクトリと各ディレクトリ内のファイルを取得する。
 * 2. ディレクトリ内のファイル一覧を 'index.json.md' に JSON 形式で書き出す。
 * 3. JSON ファイルを元に各ディレクトリの目次 Markdown ファイルを作成する。
 * 4. 各ディレクトリの目次 '.md' ファイルは 'table_of_contents' に保存される。
 * 5. `_Sidebar.md` を更新する。
 *
 * 基本仕様
 *
 * - Markdown の一覧の並び順は、index.json.md' ファイルの並び順になります。並び
 *   を変更したい場合は、JSON ファイルを修正してから、再度このスクリプトを実行し
 *   てください。
 * - JSON ファイルに存在しないファイル（新規ファイル）は、一覧（JSON 配列）の最
 *   後に追加されます。
 */

set_utf8_ja();

/* [Constants] ============================================================== */

define("PATH_DIR_CURR", dirname(__FILE__));

const EXT_MARKDOWN    = '.md';
const NAME_SIDEBAR    = '_Sidebar.md';
const NAME_FILE_INDEX = 'index.json.md';
const NAME_DIR_TOCS   = 'table_of_contents';

// 既存定数のエイリアス
const DIR_SEP = DIRECTORY_SEPARATOR;

// フラグ
const STATUS_OK = 0; // 成功時の exit() ステータス. 失敗の場合は実行行.


/* [Settings] =============================================================== */

// 一覧作成の対象外ディレクトリとファイル
$list_dir_unlist  = [ 'issues', 'table_of_contents', ];
$list_file_unlist = [ '_Sidebar.md', 'Home.md'];

// 手動目次追加（目次付きディレクトリの手動追加）
$list_dir_listed = [
    'issues' => 'Issue-list-of-Qithub-API.md',
];

// 現在の（古い）一覧取得
$list_index_old = loadJsonAsArray(NAME_FILE_INDEX);

// index.json.md に記載するデータ（初期化）
$result = [];

/* [Main] =================================================================== */

/*
 * ルート・ディレクトリのファイル一覧更新
 * --------------------------------------
 */

echo '- ルートにあるファイル一覧を更新しています ... ';
$list_files_old      = getValue('root_file', $list_index_old, array());
$list_files_new      = getListNameFile(PATH_DIR_CURR);
$result['root_file'] = updateList($list_files_old, $list_files_new);
echo 'OK', PHP_EOL;

/*
 * 各ディレクトリ内のファイル一覧更新
 * ----------------------------------
 */

echo '- 各ディレクトリ内のファイルを更新しています .';

// カレントにあるディレクトリ一覧取得
$list_dir = getListNameDir();

// ディレクトリ名の英語-日本語対応表の読み込み
$list_name_map_old = getValue('name_dir_map', $list_index_old, array());

foreach ($list_dir as $name_dir) {
    // 進捗マーカー
    echo '.';

    // ディレクトリ名の EN-JA 対応表の更新
    $name_dir_ja = getValue($name_dir, $list_name_map_old, '');
    $result['name_dir_map'][$name_dir] = $name_dir_ja;

    // ディレクトリ内のファイル一覧の更新
    if (array_key_exists($name_dir, $list_dir_listed)) {
        continue; // 目次付きの手動追加ディレクトリの場合はスルー
    }
    $list_old          = getValue($name_dir, $list_index_old, array());
    $list_new          = getListNameFile($name_dir);
    $result[$name_dir] = updateList($list_old, $list_new);
}
echo ' OK', PHP_EOL;

// index.json.md の保存
echo '- 目次の並び順指定ファイルを作成しています:' . NAME_FILE_INDEX . '... ';
$path_file_index = NAME_FILE_INDEX;
$result_json     = convertArrayToJson($result);

if (! file_put_contents($path_file_index, $result_json)) {
    echo 'NG', PHP_EOL;
    dieMsg('Error: ファイルの保存に失敗しました。', __LINE__);
}
echo 'OK', PHP_EOL;

/*
 * 目次一覧（'_Sidebar.md'）のディレクトリ一覧更新
 * -----------------------------------------------
 */
echo '- 目次一覧を作成しています ... ';
$markdown_sidebar  = '# 目次一覧' . PHP_EOL . PHP_EOL;
$markdown_sidebar .= getIndexedList($result);

if(! file_put_contents(NAME_SIDEBAR, $markdown_sidebar)){
    echo 'NG', PHP_EOL;
    dieMsg(NAME_SIDEBAR . ' の作成に失敗しました。', __LINE__);
}
echo 'OK', PHP_EOL;

/*
 * ディレクトリごとに目次ファイル作成
 * -----------------------------------------------
 */

$list_dir = $result['name_dir_map'];

if(! file_exists(NAME_DIR_TOCS) ){
    echo '- 目次用ディレクトリを作成しています ... ';
    if(! mkdir(NAME_DIR_TOCS)){
        echo 'NG', PHP_EOL;
        dieMsg('Error: ディレクトリの作成に失敗しました。アクセス権を確認してください。', __FILE__);
    }
    echo 'OK', PHP_EOL;
}

foreach ($list_dir as $name_dir_en => $name_dir_ja) {

    $list_file = getValue($name_dir_en, $result);
    
    if(empty($list_file)){
        continue;
    }

    // タイトルの追加
    $markdown_body  = "# ${name_dir_ja}（目次）" . PHP_EOL . PHP_EOL;
    // 目次の追加
    foreach ($list_file as $name_file) {
        $markdown_body .= generateLink(trim($name_file,'.md'), $name_file);
    }
    $markdown_body .= PHP_EOL;

    // 目次ファイルの作成
    echo "- 目次ファイルを作成しています: ${name_dir_ja} ... ";
    $name_file_markdown = getNameMarkdown($name_dir_ja);
    $path_file_markdown = NAME_DIR_TOCS . DIR_SEP . $name_file_markdown;

    if (! file_put_contents($path_file_markdown, $markdown_body)) {
        echo 'NG', PHP_EOL;
        dieMsg('Error: ファイルの作成に失敗しました。アクセス権を確認してください。', __FILE__);
    }
    echo 'OK', PHP_EOL;
}

die('DONE');

/* [Functions] ============================================================== */

/* ---------------------------------------------------------------------- [C] */

function updateList(array $list_old, array $list_current)
{
    $result = [];

    // 削除済みファイルの更新
    foreach ($list_old as $name_file) {
        if (in_array($name_file, $list_current)) {
            $result[] = $name_file;
        }
    }

    // 新規ファイルの追加
    foreach ($list_current as $name_file) {
        if (! in_array($name_file, $result)) {
            $result[] = $name_file;
        }
    }

    return $result;
}

function convertArrayToJson(array $array)
{
    $options = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT;

    return json_encode($array, $options);
}

/* ---------------------------------------------------------------------- [D] */

function dieMsg($msg, $status = STATUS_OK)
{
    echo trim($msg), PHP_EOL;
    if($status !== STATUS_OK){
        echo 'Line: ', $status, PHP_EOL;
    }

    exit($status);
}

/* ---------------------------------------------------------------------- [G] */

function generateLink($title, $link)
{
    $title = str_replace('-', ' ', $title);

    $link  = trim($link, '.md');
    $link  = str_replace(' ', '-', $link);
    $link  = macFileNameNormalizer::normalizeUtf8MacFileName($link);
    $link  = urlencode($link);

    return "- [${title}](${link})" . PHP_EOL;
}

function getIndexedList(array $indexed)
{
    global $list_dir_listed;

    $result       = '';
    $name_dir_map = getValue('name_dir_map', $indexed);

    foreach ($name_dir_map as $name_dir_en => $name_dir_ja) {
        $name_dir_ja    = $name_dir_ja ?: $name_dir_en;
        $name_file_link = $name_dir_ja; //リンク先は通常日本語ディレクトリ名.md
        if (array_key_exists($name_dir_en, $list_dir_listed)) {
            $name_file_link = $list_dir_listed[$name_dir_en];
        }
        $result .= generateLink($name_dir_ja, $name_file_link);
    }

    return $result;
}

function getListFileToOmit()
{
    global $list_file_unlist;

    $list_name_file_to_omit   = $list_file_unlist;
    $list_name_file_to_omit[] = '.DS_Store';

    return $list_name_file_to_omit;
}

function getListDirToAdd()
{
    global $list_dir_listed;

    return array_keys($list_dir_listed);
}

function getListDirToOmit()
{
    global $list_dir_unlist;

    $list_name_dir_to_omit   = $list_dir_unlist;
    $list_name_dir_to_omit[] = '.';
    $list_name_dir_to_omit[] = '..';
    $list_name_dir_to_omit[] = '.git';

    return $list_name_dir_to_omit;
}

function getListNameFile($path_scan = PATH_DIR_CURR)
{
    $list_found = scandir($path_scan);
    $list_omit  = getListFileToOmit();
    $result     = [];

    foreach ($list_found as $name_file) {
        if (is_dir($name_file) || in_array($name_file, $list_omit)) {
            continue;
        }

        if (isFileIndex($name_file)) {
            continue;
        }

        if (! isFileMarkdown($name_file)) {
            continue;
        }

        $result[] = $name_file;
    }

    return $result;
}

function getListNameDir($path_scan = PATH_DIR_CURR)
{
    $array     = scandir($path_scan);
    $list_omit = getListDirToOmit();
    $result    = [];

    foreach ($array as $name_file) {
        if (is_file($name_file) || in_array($name_file, $list_omit)) {
            continue;
        }

        $result[] = $name_file;
    }

    $result = array_merge(getListDirToAdd(), $result);

    return $result;
}

function getNameMarkdown($name_file)
{
    return $name_file . EXT_MARKDOWN;
}

function getValue($key, array $array, $default = false)
{
    return (isset($array[$key])) ? $array[$key] : $default;
}

/* ---------------------------------------------------------------------- [I] */

function isJson($string)
{
    json_decode($string);

    return (json_last_error() == JSON_ERROR_NONE);
}

function isFileIndex($name_file)
{
    return NAME_FILE_INDEX === $name_file;
}

function isFileMarkdown($name_file)
{
    $len = strlen(EXT_MARKDOWN) * -1;
    return EXT_MARKDOWN === substr($name_file, $len);
}

/* ---------------------------------------------------------------------- [L] */

function loadJsonAsArray($path_file_json)
{
    if (! file_exists($path_file_json)) {
        return [];
    }

    $json = file_get_contents($path_file_json);
    if (! isJson($json)) {
        dieMsg('Error: Invalid JSON format.' . $path_file_json, __LINE__);
    }

    return json_decode($json, JSON_OBJECT_AS_ARRAY);
}

/* ---------------------------------------------------------------------- [S] */

function set_utf8_ja($timezone = 'Asia/Tokyo')
{
    if (! function_exists('mb_language')) {
        die('This application requires mb_language.');
    }

    date_default_timezone_set($timezone);
    setlocale(LC_ALL, 'ja_JP');
    mb_language('ja');
    mb_internal_encoding('UTF-8');
    mb_http_output('UTF-8');
    ob_start("mb_output_handler");
}

/* [Classess] =============================================================== */

/* ---------------------------------------------------------------------- [M] */

/**
 * Macのファイル名の濁点／半濁点文字が２文字扱いなのを１文字にするクラス.
 * （濁点／半濁点をNFD形式⇒NFC形式に変換）
 * Copyright: https://qiita.com/Maranello/items/0638b71621c403cdd8c3
 */
class macFileNameNormalizer
{
    /**
     * Macで作成された日本語ファイル名の濁点／半濁点を吸収するためだけのメソッド.
     * ファイル名を渡したらきれいにして返してくれる
     * @param  string $string
     * @return string
     */
    public static function normalizeUtf8MacFileName($string)
    {
        $result      = '';
        $char_before = '';

        // 基本的に一文字前の文字を一文字ずつ繋げていくので、文字数よりも一回
        // ループが多い
        for ($i = 0; $i <= mb_strlen($string, 'UTF-8'); $i++) {
            $char_current = mb_substr($string, $i, 1, 'UTF-8');

            if ($char_current == hex2bin('e38299')) { //Macの濁点
                $char_return     = self::macConvertKana($char_before, false);
                $char_substitute = 'e3829b'; //Windowsの全角濁点
                goto convPoint;
            } elseif ($char_current == hex2bin('e3829a')) { //Macの半濁点
                $char_return     = self::macConvertKana($char_before, true);
                $char_substitute = 'e3829c'; //Windowsの全角半濁点

                convPoint: //濁点または半濁点があった場合の処理
                if ($char_return) { //前の文字と合体可能の場合
                    $result .= $char_return;
                    $char_before = '';
                } else { //前の文字と合体不可能の場合
                    $result .= $char_before;
                    $char_before = hex2bin($char_substitute); //Windowsの全角濁点
                                                             // ／半濁点に置換
                }
            } else { //濁点／半濁点以外はそのままスルー
                $result      .= $char_before;
                $char_before  = $char_current;
            }
        }
        return $result;
    }

    /**
     * 一文字渡された文字に対し、濁点付き、半濁点付きの文字を返す.
     * @param  string  $char
     * @param  boolean $half
     * @return string
     */
    public static function macConvertKana($char, $half = false)
    {
        $char_return = '';
        if ($char) {
            //濁点の対応表
            $table_full = array(
                    'か' => 'が','き' => 'ぎ','く' => 'ぐ','け' => 'げ','こ' => 'ご',
                    'さ' => 'ざ','し' => 'じ','す' => 'ず','せ' => 'ぜ','そ' => 'ぞ',
                    'た' => 'だ','ち' => 'ぢ','つ' => 'づ','て' => 'で','と' => 'ど',
                    'は' => 'ば','ひ' => 'び','ふ' => 'ぶ','へ' => 'べ','ほ' => 'ぼ',
                    'ゝ' => 'ゞ',
                    'カ' => 'ガ','キ' => 'ギ','ク' => 'グ','ケ' => 'ゲ','コ' => 'ゴ',
                    'サ' => 'ザ','シ' => 'ジ','ス' => 'ズ','セ' => 'ゼ','ソ' => 'ゾ',
                    'タ' => 'ダ','チ' => 'ヂ','ツ' => 'ヅ','テ' => 'デ','ト' => 'ド',
                    'ハ' => 'バ','ヒ' => 'ビ','フ' => 'ブ','ヘ' => 'ベ','ホ' => 'ボ',
                    'ウ' => 'ヴ','ヽ' => 'ヾ',
            );
            //半濁点の対応表
            $table_half = array(
                    'は' => 'ぱ','ひ' => 'ぴ','ふ' => 'ぷ','へ' => 'ぺ','ほ' => 'ぽ',
                    'ハ' => 'パ','ヒ' => 'ピ','フ' => 'プ','ヘ' => 'ペ','ホ' => 'ポ',
            );
            //どちらの対応表を使うか
            if ($half) {
                $targetArray = $table_half;
            } else {
                $targetArray = $table_full;
            }
            //対応表に合致するか
            if (isset($targetArray[$char])) {
                $char_return = $targetArray[$char];
            }
        }

        return $char_return;
    }
}
