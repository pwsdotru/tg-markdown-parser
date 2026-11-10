<?php

declare(strict_types=1);

echo("Start\n\n");

global $argv;
global $entities;

require_once(__DIR__ . "/vendor/autoload.php");

use TgMarkdownParser\Parser;

if (array_key_exists(1, $argv)) {
    $example = trim($argv[1]);
} else {
    $example = "00";
}

if (array_key_exists(2, $argv) && "html" === $argv[2]) {
    $type = "html";
} else {
    $type = "markdown";
}

$ent = sprintf(__DIR__ . "/examples/%s/example%s.php", $type, $example);
echo("Including file to entities: " . $ent . "\n");
require_once($ent);

$text = sprintf(__DIR__ . "/examples/%s/example%s.txt", $type, $example);

echo("Reading plain text: " . $text . "\n");
$plain_text = file_get_contents($text);
if (false === $plain_text) {
    echo("Can't read file\n");
    exit(1);
}
$parser = new Parser($plain_text, $entities);

echo("\nParsing\n");
$parser->parse($type);

echo("\nDebug\n");
print_r($parser->getTokens());

echo("\nDone\n\nResult:\n---\n");
echo($parser->getMarkdown());
echo("\n---\n");
