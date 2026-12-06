<?php

declare(strict_types=1);

namespace Naf\View;

use Naf\View\Core\Asset;
use Naf\View\Core\View;
use Psr\Http\Message\ResponseInterface;

use function Naf\app;
use function Naf\guard;
use function Naf\response;

/** Escape HTML text and quoted attributes; arrays are flat, null becomes an empty string. */
function s(string|int|float|bool|array|null $value): string|array|null
{
    return guard()->safeOutput(is_scalar($value) ? (string) $value : $value);
}

function render(string $template, array $vars = []): ResponseInterface
{
    return response(view($template, $vars));
}

function view(string $tpl, array $vars = []): string
{
    return (new View())->setTemplate($tpl)->setVariables($vars)->render();
}

function asset(): Asset
{
    return app()->container()->get(Asset::class);
}
