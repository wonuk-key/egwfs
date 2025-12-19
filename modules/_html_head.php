<?
  $basePath = DEFAULT_PATH;
  switch ($page) {
    case 'index' :
      $title = '초등 문법이 쓰기다 스타터';
      $styles = <<<HTML
<link rel="stylesheet" href="{$basePath}/css/base.css" />
    <link rel="stylesheet" href="{$basePath}/css/index.css" />\n
HTML;
    break;
    case 'result' :
      $title = '초등 문법이 쓰기다 스타터';
      $styles = <<<HTML
<link rel="stylesheet" href="{$basePath}/css/base.css" />
    <link rel="stylesheet" href="{$basePath}/css/doc/result.css" />\n
HTML;
    break;
    default :
      $title = '';
      $styles = <<<HTML
<link rel="stylesheet" href="{$basePath}/css/base.css" />
    <link rel="stylesheet" href="{$basePath}/css/doc/quiz.css" />\n
HTML;
    break;
  }
?>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?=$title?></title>
    <?=$styles?>
  </head>
