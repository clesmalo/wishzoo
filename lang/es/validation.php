<?php

return [
    'required' => 'Escribe :attribute.',
    'string' => 'El campo :attribute debe contener texto.',
    'max' => ['string' => 'El campo :attribute admite hasta :max caracteres.', 'file' => 'La foto debe pesar como máximo 5 MB.'],
    'min' => ['string' => 'Usa al menos :min caracteres en :attribute.'],
    'mimes' => 'Sube una foto JPG, PNG o WebP.',
    'file' => 'Selecciona un archivo válido.',
    'uploaded' => 'La foto no se pudo subir. Verifica que pese hasta 5 MB.',
    'url' => 'Escribe un enlace que empiece con http:// o https://.',
    'boolean' => 'La opción debe tener un valor válido.',
    'in' => 'Elige una opción de la lista.',
    'regex' => 'Escribe un precio en pesos, con hasta dos decimales.',
    'confirmed' => 'Las contraseñas deben coincidir.',
];
