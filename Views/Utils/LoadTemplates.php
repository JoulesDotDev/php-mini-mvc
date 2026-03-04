<?php

function Component($path, $data = null)
{
    if (is_array($data)) {
        extract($data);
    }

    $page = _CONTEXT("_page");
    $component = ROOT_DIR . "/Views/Pages/$page/Components/$path.php";

    if (!is_file($component) || $path[0] === "/") {
        if ($path[0] === "/") $path = substr($path, 1);
        $component = ROOT_DIR . "/Views/Components/$path.php";
    }

    require $component;
}

function View($path = null, $data = null)
{
    if (is_array($data)) {
        extract($data);
    }

    if (!$path) $path = _CONTEXT("_controller");
    _CONTEXT_SET("_page", $path);

    $page = ROOT_DIR . "/Views/Pages/$path";
    if (is_dir($page)) {
        $page .= "/index.php";
    } else {
        $page .= ".php";
    }

    require_once ROOT_DIR . "/Views/Components/BaseHeader.php";
    require_once $page;
    require_once ROOT_DIR . "/Views/Components/BaseFooter.php";
}
