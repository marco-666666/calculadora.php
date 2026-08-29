<?php

function calcular($expresion)
{
    if (preg_match('/^[0-9+\-*\/.\s]+$/', $expresion)) {

        try {
            return eval("return $expresion;");
        } catch (Throwable $e) {
            return "Error";
        }

    }

    return "Error";
}
