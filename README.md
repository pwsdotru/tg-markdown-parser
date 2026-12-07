# Telegram markdown parser

## Info
Parse a message from Telegram and store in markdown format.

Official documentation about markdown and entities: https://core.telegram.org/api/entities

## PHP

### Instal 

```shell script
composer require pwsdotru/tg-markdown-parser
```

### Usage

```php
use TgMarkdownParser\Parser;

$parser = new Parser($plain_text, $entities);
$parser->parse();
$markdown = $parser->getMarkdown();
```
