<?php

namespace RockLobsterInc\Swv;

final class Vocabulary
{
    const VERSION = "2026-09-20";

    const IDENTIFIER =
        "https://raw.githubusercontent.com/rocklobster-in/swv/refs/tags/" .
        self::VERSION .
        "/schema.json";

    const RULES = [
        "all" => "\RockLobsterInc\Swv\Rules\AllRule",
        "any" => "\RockLobsterInc\Swv\Rules\AnyRule",
        "date" => "\RockLobsterInc\Swv\Rules\DateRule",
        "dayofweek" => "\RockLobsterInc\Swv\Rules\DayofweekRule",
        "email" => "\RockLobsterInc\Swv\Rules\EmailRule",
        "enum" => "\RockLobsterInc\Swv\Rules\EnumRule",
        "file" => "\RockLobsterInc\Swv\Rules\FileRule",
        "maxdate" => "\RockLobsterInc\Swv\Rules\MaxDateRule",
        "maxfilesize" => "\RockLobsterInc\Swv\Rules\MaxFilesizeRule",
        "maxitems" => "\RockLobsterInc\Swv\Rules\MaxItemsRule",
        "maxlength" => "\RockLobsterInc\Swv\Rules\MaxLengthRule",
        "maxnumber" => "\RockLobsterInc\Swv\Rules\MaxNumberRule",
        "mindate" => "\RockLobsterInc\Swv\Rules\MinDateRule",
        "minfilesize" => "\RockLobsterInc\Swv\Rules\MinFilesizeRule",
        "minitems" => "\RockLobsterInc\Swv\Rules\MinItemsRule",
        "minlength" => "\RockLobsterInc\Swv\Rules\MinLengthRule",
        "minnumber" => "\RockLobsterInc\Swv\Rules\MinNumberRule",
        "number" => "\RockLobsterInc\Swv\Rules\NumberRule",
        "required" => "\RockLobsterInc\Swv\Rules\RequiredRule",
        "requiredfile" => "\RockLobsterInc\Swv\Rules\RequiredFileRule",
        "stepnumber" => "\RockLobsterInc\Swv\Rules\StepNumberRule",
        "tel" => "\RockLobsterInc\Swv\Rules\TelRule",
        "time" => "\RockLobsterInc\Swv\Rules\TimeRule",
        "url" => "\RockLobsterInc\Swv\Rules\UrlRule",
    ];
}
