<?php
namespace Qithub\Qithub_ORG_Wiki;

/**
 * このスクリプトは Wiki の目次（`_Sidebar.md`）を作成するスクリプトです。
 *
 * ローカルで実行すると以下の動作を行います。
 *
 * 1. 同階層のディレクトリと各ディレクトリ内のファイルを取得する。
 * 2. ディレクトリごとの JSON ファイルにファイルを吐き出す。
 * 3. JSON ファイルを元に各ディレクトリの目次 Markdown ファイルを作成する。
 * 4. `_Sidebar.md` を更新する。
 *
 * 基本仕様
 *
 * - Markdown の一覧の並び順は、各 JSON ファイルの並び順になります。並びを変更し
 *   たい場合は、JSON ファイルを修正してから、再度このスクリプトを実行してくださ
 *   い。
 * - JSON ファイルに存在しないファイルは一覧の最後に追加されます。
 */

set_utf8_ja();

/* [Constants] ============================================================== */

const DIR_SEP      = DIRECTORY_SEPARATOR;
const EXT_JSON     = '.json';
const EXT_MARKDOWN = '.md';
const NAME_SIDEBAR = '_Sidebar.md';

define("PATH_DIR_CURR", dirname(__FILE__));

/* [Settings] =============================================================== */

// ディレクトリ名の説明
// キー = ディレクトリ名、値 = 説明文
$description_dir = [
    'issues'        => '旧リポジトリのIssue',
    'rules-command' => 'Qithub コマンド Wiki',
    'rules-general' => 'Qithub ORG ルール',
];

// すでに一覧と目次があるディレクトリ（issue など）
// キー = ディレクトリ名、値 = ディレクトリ内の目次ファイル名
$indexed = [
    'issues' => 'Issue list of Qithub-API.md',
];

/* [Main] =================================================================== */

$list_dir  = getListNameDir(); // カレントにあるディレクトリ一覧取得
$list_file = [];               // Markdown 化対象の JSON ファイル一覧

// JSON ファイルの更新
foreach ($list_dir as $name_dir) {
    $name_file_json = getNameJsonFromNameDir($name_dir);
    $list_old       = loadJsonAsArray($name_file_json);
    $list_new       = getListNameFile($name_dir);
    $result_array   = compareList($list_old, $list_new);
    $result_json    = convertArrayToJson($result_array);

    echo "Generating JSON file of : ${name_dir} ... ";
    if (file_put_contents($name_file_json, $result_json)) {
        echo 'OK', PHP_EOL;
        $list_file[] = $name_dir;
    }
}

$markdown_sidebar  = '# 目次' . PHP_EOL . PHP_EOL;
$markdown_sidebar .= getIndexedList();

// Markdown ファイルの作成
foreach ($list_file as $name_dir) {
    global $description_dir;

    $name_file_json = getNameJsonFromNameDir($name_dir);
    $list_files     = loadJsonAsArray($name_file_json);
    $title_dir      = getValue($name_dir, $description_dir, $name_dir);

    // タイトルの追加
    $markdown_body  = "# ${title_dir} の一覧" . PHP_EOL . PHP_EOL;
    // 目次の追加
    foreach ($list_files as $name_file) {
        $title_file     = trim($name_file, '.md');
        $markdown_body .= generateLink($title_file, $name_file);
    }
    $markdown_body .= PHP_EOL;

    // 目次ファイルの作成
    echo "Generating Table of contents file ... ";
    $name_file_markdown = getNameMarkdown($title_dir);
    if (file_put_contents($name_file_markdown, $markdown_body)) {
        echo 'OK', PHP_EOL;
        $markdown_sidebar .= generateLink($title_dir, $name_file_markdown);
    }

    echo $markdown_body, PHP_EOL;
}

echo "Generating Index file ... ";

if (file_put_contents(NAME_SIDEBAR, $markdown_sidebar)) {
    echo 'OK', PHP_EOL;
}

echo $markdown_sidebar, PHP_EOL;

die('DONE');

/* [Functions] ============================================================== */

/* ---------------------------------------------------------------------- [C] */

function compareList(array $list_old, array $list_current)
{
    $result = [];

    // 削除済みファイルの更新
    foreach ($list_old as $file) {
        if (in_array($file, $list_current)) {
            $result[] = $file;
        }
    }

    // 新規ファイルの追加
    foreach ($list_current as $file) {
        if (! in_array($file, $result)) {
            $result[] = $file;
        }
    }

    return $result;
}

function convertArrayToJson(array $array)
{
    $options = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT;

    return json_encode($array, $options);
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

function getIndexedList()
{
    global $indexed, $description_dir;

    $result = '';
    foreach ($indexed as $name_dir => $link) {
        $title   = getValue($name_dir, $description_dir, $name_dir);
        $result .= generateLink($title, $link);
    }

    return $result;
}

function getListDirToOmit()
{
    global $indexed;

    $list_name_dir_to_omit   = array_keys($indexed);
    $list_name_dir_to_omit[] = '.';
    $list_name_dir_to_omit[] = '..';
    $list_name_dir_to_omit[] = '.git';

    return $list_name_dir_to_omit;
}

function getListNameFile($path_scan = PATH_DIR_CURR)
{
    $array     = scandir($path_scan);
    $list_omit = [''];

    foreach ($array as $file) {
        if (is_dir($file) || in_array($file, $list_omit)) {
            continue;
        }

        $result[] = $file;
    }

    return $result;
}

function getListNameDir($path_scan = PATH_DIR_CURR)
{
    $array     = scandir($path_scan);
    $list_omit = getListDirToOmit();
    $result    = [];

    foreach ($array as $file) {
        if (is_file($file) || in_array($file, $list_omit)) {
            continue;
        }

        $result[] = $file;
    }

    return $result;
}

function getNameJsonFromNameDir($name_dir)
{
    return $name_dir . EXT_JSON;
}

function getNameMarkdown($name_file)
{
    return $name_file . EXT_MARKDOWN;
}

function getValue($key, array $array, $default = false)
{
    return (isset($array[$key])) ? $array[$key] : $default;
}

/* ---------------------------------------------------------------------- [L] */

function loadJsonAsArray($path_file_json)
{
    if (! file_exists($path_file_json)) {
        return [];
    }

    return json_decode(file_get_contents($path_file_json), JSON_OBJECT_AS_ARRAY);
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
 * Macのファイル名の濁点／半濁点文字が２文字扱いなのを１文字にするクラス
 * （濁点／半濁点をNFD形式⇒NFC形式に変換）
 * Copyright: https://qiita.com/Maranello/items/0638b71621c403cdd8c3
 */
class macFileNameNormalizer
{
    /**
     * Macで作成された日本語ファイル名の濁点／半濁点を吸収するためだけのメソッド
     * ファイル名を渡したらきれいにして返してくれる
     * @param string $string
     * @return string
     */
    public static function normalizeUtf8MacFileName($string)
    {
        $newString  = '';
        $beforeChar = '';
        //基本的に一文字前の文字を一文字ずつ繋げていくので、文字数よりも一回ルー
        //プが多い
        for ($i = 0; $i <= mb_strlen($string, 'UTF-8'); $i++) {
            $nowChar = mb_substr($string, $i, 1, 'UTF-8');
            if ($nowChar == hex2bin('e38299')) { //Macの濁点
                $retChar = self::macConvertKana($beforeChar, false);
                $substituteChar = 'e3829b'; //Windowsの全角濁点
                goto convPoint;
            } elseif ($nowChar == hex2bin('e3829a')) { //Macの半濁点
                $retChar = self::macConvertKana($beforeChar, true);
                $substituteChar = 'e3829c'; //Windowsの全角半濁点

                convPoint: //濁点または半濁点があった場合の処理
                if ($retChar) { //前の文字と合体可能の場合
                    $newString .= $retChar;
                    $beforeChar = '';
                } else { //前の文字と合体不可能の場合
                    $newString .= $beforeChar;
                    $beforeChar = hex2bin($substituteChar); //Windowsの全角濁点
                                                            // ／半濁点に置換
                }
            } else { //濁点／半濁点以外はそのままスルー
                $newString .= $beforeChar;
                $beforeChar = $nowChar;
            }
        }
        return $newString;
    }

    /**
     * 一文字渡された文字に対し、濁点付き、半濁点付きの文字を返す
     * @param string $char
     * @param boolean $half
     * @return string
     */
    public static function macConvertKana($char, $half = false)
    {
        $retChar = '';
        if ($char) {
            //濁点の対応表
            $fullTable = array(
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
            $halfTable = array(
                    'は' => 'ぱ','ひ' => 'ぴ','ふ' => 'ぷ','へ' => 'ぺ','ほ' => 'ぽ',
                    'ハ' => 'パ','ヒ' => 'ピ','フ' => 'プ','ヘ' => 'ペ','ホ' => 'ポ',
            );
            //どちらの対応表を使うか
            if ($half) {
                $targetArray = $halfTable;
            } else {
                $targetArray = $fullTable;
            }
            //対応表に合致するか
            if (isset($targetArray[$char])) {
                $retChar = $targetArray[$char];
            }
        }
        return $retChar;
    }
}
