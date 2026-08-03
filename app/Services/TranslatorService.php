<?php

namespace App\Services;

use Stichoza\GoogleTranslate\GoogleTranslate;

class TranslatorService
{
    // public function translate($text, $target = 'en', $source = 'es')
    // {
    //     try {
    //         $tr = new GoogleTranslate();
    //         $tr->setSource($source); // Idioma origen (null para auto-detect)
    //         $tr->setTarget($target); // Idioma destino

    //         return $tr->translate($text);
    //     } catch (\Exception $e) {
    //         return $text; // Si falla, devuelve el original
    //     }
    // }

    public function translate($text, $target = 'es') // 'es' por defecto
    {
        if (empty($text)) return $text;

        try {
            $tr = new GoogleTranslate();
            $tr->setTarget($target);
            // setSource(null) hace que Google detecte si es inglés, español, etc.
            $tr->setSource(null);

            return $tr->translate($text);
        } catch (\Exception $e) {
            return $text;
        }
    }
}