<?php

// Mensajes de validación en español para las reglas que usa la aplicación.
// Las reglas que no aparezcan aquí se muestran con el texto en inglés de Laravel.

return [
    'array' => 'El campo :attribute no es válido.',
    'email' => 'El campo :attribute debe ser un email válido.',
    'exists' => 'El valor elegido en :attribute no existe.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'max' => [
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
    ],
    'min' => [
        'numeric' => 'El campo :attribute debe ser como mínimo :min.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'numeric' => 'El campo :attribute debe ser un número.',
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser un texto.',
    'unique' => 'Ya existe un registro con ese :attribute.',

    'attributes' => [
        'nombre' => 'nombre',
        'descripcion' => 'descripción',
        'categoria_id' => 'categoría',
        'precio' => 'precio',
        'stock' => 'stock',
        'stock_minimo' => 'stock mínimo',
        'email' => 'email',
        'password' => 'contraseña',
        'ingredientes.*' => 'cantidad (ml)',
    ],
];
